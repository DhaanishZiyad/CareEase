<?php

namespace App\Console\Commands;

use App\Models\StruggleEvent;
use App\Models\TaskEvent;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;

/**
 * Exports study data as CSV files for analysis.
 *
 *   php artisan study:export                 -> storage/app/study-export/
 *   php artisan study:export --path=C:\data  -> a folder of your choice
 *
 * Writes three files:
 *   struggle_events.csv   every logged struggle trigger
 *   task_events.csv       every task start and completion marker
 *   task_summary.csv      one row per task attempt: completed or not, duration
 *                         in seconds and the struggle triggers inside it
 */
class ExportStudyData extends Command
{
    protected $signature = 'study:export {--path= : Folder to write the CSV files to}';

    protected $description = 'Export struggle events, task events and a per-attempt task summary as CSV files';

    private const EVENT_TYPES = ['repeated_error', 'idle_timeout', 'back_navigation', 'dead_taps', 'rapid_taps'];

    public function handle(): int
    {
        $dir = $this->option('path') ?: storage_path('app/study-export');

        if (! is_dir($dir) && ! mkdir($dir, 0777, true) && ! is_dir($dir)) {
            $this->error("Could not create folder: {$dir}");
            return self::FAILURE;
        }

        $struggle = StruggleEvent::orderBy('id')->get();
        $tasks    = TaskEvent::orderBy('id')->get();

        $this->writeCsv($dir.DIRECTORY_SEPARATOR.'struggle_events.csv',
            ['id', 'participant_code', 'study_condition', 'user_id', 'screen', 'event_type', 'trigger_value', 'created_at'],
            $struggle->map(fn ($e) => [
                $e->id, $e->participant_code, $e->study_condition, $e->user_id,
                $e->screen, $e->event_type, $e->trigger_value, $e->created_at,
            ])->all());

        $this->writeCsv($dir.DIRECTORY_SEPARATOR.'task_events.csv',
            ['id', 'participant_code', 'study_condition', 'user_id', 'screen', 'event', 'created_at'],
            $tasks->map(fn ($e) => [
                $e->id, $e->participant_code, $e->study_condition, $e->user_id,
                $e->screen, $e->event, $e->created_at,
            ])->all());

        $summary = $this->buildSummary($tasks, $struggle);

        $this->writeCsv($dir.DIRECTORY_SEPARATOR.'task_summary.csv',
            array_merge(
                ['participant_code', 'study_condition', 'screen', 'attempt', 'started_at', 'completed', 'duration_seconds'],
                self::EVENT_TYPES
            ),
            $summary);

        $this->info("Exported to {$dir}");
        $this->line(sprintf('  struggle_events.csv: %d rows', $struggle->count()));
        $this->line(sprintf('  task_events.csv:     %d rows', $tasks->count()));
        $this->line(sprintf('  task_summary.csv:    %d attempts', count($summary)));

        return self::SUCCESS;
    }

    /**
     * One row per task attempt. An attempt starts at a "started" marker and
     * ends at the next "completed" marker for the same participant, condition
     * and screen. A start with no completion before the next start (or before
     * the data ends) is an unfinished attempt with no duration.
     */
    private function buildSummary($tasks, $struggle): array
    {
        $rows = [];

        $groups = $tasks->groupBy(fn ($e) => implode('|', [
            $e->participant_code ?? 'unknown',
            $e->study_condition ?? 'unknown',
            $e->screen,
        ]));

        foreach ($groups as $key => $events) {
            [$participant, $condition, $screen] = explode('|', $key, 3);
            $attempt = 0;
            $start = null;

            $close = function (?Carbon $end, bool $completed) use (&$rows, &$attempt, &$start, $participant, $condition, $screen, $struggle) {
                $attempt++;
                $counts = array_fill_keys(self::EVENT_TYPES, 0);

                foreach ($struggle as $s) {
                    if (($s->participant_code ?? 'unknown') !== $participant) continue;
                    if (($s->study_condition ?? 'unknown') !== $condition) continue;
                    if ($s->screen !== $screen) continue;
                    if ($s->created_at->lt($start)) continue;
                    if ($end !== null && $s->created_at->gt($end)) continue;
                    if (isset($counts[$s->event_type])) $counts[$s->event_type]++;
                }

                $rows[] = array_merge([
                    $participant, $condition, $screen, $attempt, $start->toDateTimeString(),
                    $completed ? 'yes' : 'no',
                    $completed ? (int) round($start->diffInSeconds($end, true)) : '',
                ], array_values($counts));
                $start = null;
            };

            foreach ($events as $e) {
                if ($e->event === 'started') {
                    if ($start !== null) {
                        $close(null, false); // previous attempt never finished
                    }
                    $start = Carbon::parse($e->created_at);
                } elseif ($e->event === 'completed' && $start !== null) {
                    $close(Carbon::parse($e->created_at), true);
                }
            }

            if ($start !== null) {
                $close(null, false);
            }
        }

        return $rows;
    }

    private function writeCsv(string $file, array $header, array $rows): void
    {
        $handle = fopen($file, 'w');
        fputcsv($handle, $header);
        foreach ($rows as $row) {
            fputcsv($handle, $row);
        }
        fclose($handle);
    }
}
