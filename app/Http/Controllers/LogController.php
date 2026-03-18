<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\File;

class LogController extends Controller
{
    public function showLogs(Request $request)
    {
        $logPath = storage_path('logs/laravel.log');

        if (!file_exists($logPath)) {
            return view('admin.settings.logs', ['logs' => [], 'search' => '']);
        }

        $lines = file($logPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        $logs = [];
        $index = 0;

        foreach ($lines as $line) {
            if (preg_match('/^#\d+ /', $line)) {
                continue;
            }

            if (preg_match('/^\[(.*?)\].*?(\w+): (.*)/', $line, $matches)) {
                $logs[] = [
                    'date' => $matches[1],
                    'type' => strtoupper($matches[2]),
                    'message' => $matches[3],
                    'index' => $index,
                ];
            }
            $index++;
        }

        // 🔍 Search
        $search = $request->input('search');
        if ($search) {
            $logs = array_filter($logs, function ($log) use ($search) {
                return stripos($log['message'], $search) !== false
                    || stripos($log['type'], $search) !== false
                    || stripos($log['date'], $search) !== false;
            });
        }

        // Filters
        $type = $request->input('type');
        $date = $request->input('date'); // partial match (e.g. '2025-04-18')

        $logs = array_filter($logs, function ($log) use ($search, $type, $date) {
            $match = true;
            if ($search) {
                $match &= stripos($log['message'], $search) !== false
                    || stripos($log['type'], $search) !== false
                    || stripos($log['date'], $search) !== false;
            }
            if ($type) {
                $match &= strtoupper($log['type']) === strtoupper($type);
            }
            if ($date) {
                $match &= stripos($log['date'], $date) !== false;
            }
            return $match;
        });

        // 📄 Pagination
        $perPage = 100;
        $page = $request->input('page', 1);
        $offset = ($page - 1) * $perPage;
        $paginated = array_slice(array_values($logs), $offset, $perPage);

        $logsPaginated = new LengthAwarePaginator(
            $paginated,
            count($logs),
            $perPage,
            $page,
            ['path' => url()->current(), 'query' => $request->query()]
        );

        return view('admin.settings.logs', [
            'logs' => $logsPaginated,
            'search' => $search,
            'type' => $type,
            'date' => $date
        ]);
    }
    
    public function deleteLogLine(Request $request)
    {
        $indexToDelete = $request->input('index');
        $logPath = storage_path('logs/laravel.log');
    
        if (File::exists($logPath)) {
            $lines = File::lines($logPath)->toArray();
            unset($lines[$indexToDelete]);
    
            File::put($logPath, implode("", $lines));
        }
    
        return redirect()->route('admin.setting.logs')->with('status', 'Log entry deleted.');
    }
}
