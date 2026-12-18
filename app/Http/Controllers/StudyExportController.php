<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/**
 * Researcher download of the study CSVs from the live site:
 *
 *   /study/export?key=<STUDY_ADMIN_KEY>             page with download links
 *   /study/export/task_summary?key=<STUDY_ADMIN_KEY> the CSV itself
 *
 * Switched off unless STUDY_ADMIN_KEY is set. Uses the same export as `php artisan study:export`.
 */
class StudyExportController extends Controller
{
    private const FILES = ['struggle_events', 'task_events', 'task_summary'];

    public function index(Request $request): View
    {
        $key = $this->authorise($request);
        $this->export();

        return view('study.export', [
            'key'    => $key,
            'files'  => self::FILES,
            'output' => trim(Artisan::output()),
        ]);
    }

    public function download(Request $request, string $file): BinaryFileResponse
    {
        $this->authorise($request);
        abort_unless(in_array($file, self::FILES, true), 404);

        $this->export();

        return response()->download(
            $this->dir().DIRECTORY_SEPARATOR.$file.'.csv',
            $file.'_'.now()->format('Ymd_His').'.csv',
            ['Content-Type' => 'text/csv']
        );
    }

    private function authorise(Request $request): string
    {
        $adminKey = (string) config('accessibility.study_admin_key', '');
        $given    = (string) $request->query('key', '');

        abort_unless($adminKey !== '' && hash_equals($adminKey, $given), 404);

        return $given;
    }

    private function dir(): string
    {
        return storage_path('app/study-export-web');
    }

    private function export(): void
    {
        Artisan::call('study:export', ['--path' => $this->dir()]);
    }
}
