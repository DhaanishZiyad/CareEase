<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ExportStudyDataTest extends TestCase
{
    use RefreshDatabase;

    private string $dir;

    protected function setUp(): void
    {
        parent::setUp();
        $this->dir = sys_get_temp_dir().DIRECTORY_SEPARATOR.'study-export-test-'.uniqid();
    }

    protected function tearDown(): void
    {
        foreach (glob($this->dir.DIRECTORY_SEPARATOR.'*') ?: [] as $file) {
            @unlink($file);
        }
        @rmdir($this->dir);
        parent::tearDown();
    }

    private function task(string $p, string $c, string $event, string $at, string $screen = 'appointments.book'): void
    {
        DB::table('task_events')->insert([
            'participant_code' => $p, 'study_condition' => $c, 'screen' => $screen,
            'event' => $event, 'created_at' => $at, 'updated_at' => $at,
        ]);
    }

    private function struggle(string $p, string $c, string $type, string $at, string $screen = 'appointments.book'): void
    {
        DB::table('struggle_events')->insert([
            'participant_code' => $p, 'study_condition' => $c, 'screen' => $screen,
            'event_type' => $type, 'trigger_value' => 1, 'created_at' => $at, 'updated_at' => $at,
        ]);
    }

    private function readCsv(string $name): array
    {
        $rows = array_map('str_getcsv', file($this->dir.DIRECTORY_SEPARATOR.$name, FILE_IGNORE_NEW_LINES));
        $header = array_shift($rows);

        return array_map(fn ($r) => array_combine($header, $r), $rows);
    }

    public function test_export_writes_three_csv_files_with_task_durations_and_struggle_counts(): void
    {
        // P01 finishes in 90 s with two struggle triggers inside the attempt
        $this->task('P01', 'adaptive', 'started',   '2026-12-18 10:00:00');
        $this->struggle('P01', 'adaptive', 'dead_taps',  '2026-12-18 10:00:20');
        $this->struggle('P01', 'adaptive', 'rapid_taps', '2026-12-18 10:00:40');
        $this->task('P01', 'adaptive', 'completed', '2026-12-18 10:01:30');

        // P02 starts but never completes
        $this->task('P02', 'static', 'started', '2026-12-18 11:00:00');
        $this->struggle('P02', 'static', 'idle_timeout', '2026-12-18 11:00:30');

        // A trigger outside P01's attempt must not be counted in it
        $this->struggle('P01', 'adaptive', 'dead_taps', '2026-12-18 12:00:00');

        $this->artisan('study:export', ['--path' => $this->dir])->assertSuccessful();

        $this->assertFileExists($this->dir.'/struggle_events.csv');
        $this->assertFileExists($this->dir.'/task_events.csv');
        $this->assertCount(4, $this->readCsv('struggle_events.csv'));
        $this->assertCount(3, $this->readCsv('task_events.csv'));

        $summary = collect($this->readCsv('task_summary.csv'))->keyBy('participant_code');

        $this->assertSame('yes', $summary['P01']['completed']);
        $this->assertSame('90', $summary['P01']['duration_seconds']);
        $this->assertSame('1', $summary['P01']['dead_taps']);
        $this->assertSame('1', $summary['P01']['rapid_taps']);
        $this->assertSame('adaptive', $summary['P01']['study_condition']);

        $this->assertSame('no', $summary['P02']['completed']);
        $this->assertSame('', $summary['P02']['duration_seconds']);
        $this->assertSame('1', $summary['P02']['idle_timeout']);
    }

    public function test_export_with_no_data_still_writes_header_only_files(): void
    {
        $this->artisan('study:export', ['--path' => $this->dir])->assertSuccessful();

        $this->assertCount(0, $this->readCsv('task_summary.csv'));
        $this->assertCount(0, $this->readCsv('struggle_events.csv'));
    }
}
