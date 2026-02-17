<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\File;

class ErrorLogViewerController extends Controller
{
    private string $logDirectory;

    public function __construct()
    {
        $this->logDirectory = storage_path('logs/errors');
    }

    public function index(Request $request): mixed
    {
        $availableDates = $this->getAvailableDates();
        $selectedDate = $request->get('date', $availableDates->first());
        $entries = collect();

        if ($selectedDate) {
            $entries = $this->readLogFile($selectedDate);
            $entries = $this->applyFilters($entries, $request);
        }

        $perPage = 25;
        $currentPage = $request->get('page', 1);
        $total = $entries->count();
        $levelCounts = $entries->countBy(fn ($e) => $e['level'] ?? 'ERROR');
        $paginatedEntries = $entries->slice(($currentPage - 1) * $perPage, $perPage)->values();

        $entries = new LengthAwarePaginator(
            $paginatedEntries,
            $total,
            $perPage,
            $currentPage,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        $levels = ['ERROR', 'CRITICAL', 'ALERT', 'EMERGENCY'];
        $tableNames = $this->getUniqueTableNames($selectedDate);

        return view('templates.crm.admin.error-log-viewer.index', compact(
            'entries',
            'availableDates',
            'selectedDate',
            'levels',
            'tableNames',
            'levelCounts',
            'total',
            'request'
        ));
    }

    public function show(string $date, ?string $index = null): mixed
    {
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            abort(404);
        }

        $index = (int) ($index ?? 0);
        $entries = $this->readLogFile($date);
        $entry = $entries->get($index);

        if (!$entry) {
            abort(404);
        }

        return view('templates.crm.admin.error-log-viewer.show', compact('entry', 'date', 'index'));
    }

    /**
     * @return Collection<int, string>
     */
    private function getAvailableDates(): Collection
    {
        if (!File::isDirectory($this->logDirectory)) {
            return collect();
        }

        return collect(File::files($this->logDirectory))
            ->filter(fn ($file) => str_ends_with($file->getFilename(), '.log'))
            ->map(function ($file) {
                $name = $file->getFilename();
                preg_match('/errors-(\d{4}-\d{2}-\d{2})\.log/', $name, $matches);

                return $matches[1] ?? null;
            })
            ->filter()
            ->sortDesc()
            ->values();
    }

    /**
     * @return Collection<int, array<string, mixed>>
     */
    private function readLogFile(string $date): Collection
    {
        $filePath = $this->logDirectory . '/errors-' . $date . '.log';

        if (!File::exists($filePath)) {
            return collect();
        }

        $content = File::get($filePath);
        $lines = array_filter(explode("\n", trim($content)));

        return collect($lines)
            ->map(function ($line) {
                $decoded = json_decode($line, true);

                return is_array($decoded) ? $decoded : null;
            })
            ->filter()
            ->values()
            ->reverse()
            ->values();
    }

    /**
     * @param Collection<int, array<string, mixed>> $entries
     * @return Collection<int, array<string, mixed>>
     */
    private function applyFilters(Collection $entries, Request $request): Collection
    {
        if ($request->filled('level')) {
            $entries = $entries->filter(fn ($e) => ($e['level'] ?? '') === $request->get('level'));
        }

        if ($request->filled('table_name')) {
            $entries = $entries->filter(fn ($e) => ($e['table_name'] ?? '') === $request->get('table_name'));
        }

        if ($request->filled('user_id')) {
            $userId = (int) $request->get('user_id');
            $entries = $entries->filter(fn ($e) => ($e['user_id'] ?? null) === $userId);
        }

        if ($request->filled('search')) {
            $search = strtolower($request->get('search'));
            $entries = $entries->filter(fn ($e) => str_contains(strtolower($e['message'] ?? ''), $search));
        }

        return $entries->values();
    }

    /**
     * @return Collection<int, string>
     */
    private function getUniqueTableNames(?string $date): Collection
    {
        if (!$date) {
            return collect();
        }

        return $this->readLogFile($date)
            ->pluck('table_name')
            ->filter()
            ->unique()
            ->sort()
            ->values();
    }
}
