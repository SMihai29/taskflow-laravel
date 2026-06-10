<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    private function getReportData()
    {
        $user  = Auth::user();
        $tasks = $user->tasks()->orderBy('created_at')->get();

        $stats = [
            'total'           => $tasks->count(),
            'pending'         => $tasks->where('status', 'pending')->count(),
            'in_progress'     => $tasks->where('status', 'in_progress')->count(),
            'done'            => $tasks->where('status', 'done')->count(),
            'completion_rate' => 0,
        ];
        $stats['completion_rate'] = $stats['total'] > 0
            ? round(($stats['done'] / $stats['total']) * 100)
            : 0;

        $completedWithTime = $tasks->filter(fn($t) =>
            $t->status === 'done' && $t->started_at && $t->completed_at
        );

        $avgCompletionMinutes = $completedWithTime->count() > 0
            ? round($completedWithTime->avg(fn($t) => $t->started_at->diffInMinutes($t->completed_at)))
            : null;

        $last14Days = collect();
        for ($i = 13; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $last14Days[$date->format('d.m')] = [
                'date'    => $date->format('d.m'),
                'created' => $tasks->filter(fn($t) => $t->created_at->isSameDay($date))->count(),
                'done'    => $tasks->filter(fn($t) =>
                    $t->completed_at && Carbon::parse($t->completed_at)->isSameDay($date)
                )->count(),
            ];
        }

        $durationDist = [
            'sub30'  => $tasks->where('duration_minutes', '>', 0)->where('duration_minutes', '<=', 30)->count(),
            '30_60'  => $tasks->whereBetween('duration_minutes', [31, 60])->count(),
            '1_3h'   => $tasks->whereBetween('duration_minutes', [61, 180])->count(),
            'peste3' => $tasks->where('duration_minutes', '>', 180)->count(),
            'neset'  => $tasks->whereNull('duration_minutes')->count(),
        ];

        $overdue = $tasks->filter(fn($t) =>
            $t->status !== 'done' && $t->deadline && $t->deadline->isPast()
        );

        $onTime = $completedWithTime->filter(fn($t) =>
            $t->started_at->diffInMinutes($t->completed_at) <= $t->duration_minutes
        )->count();

        $late = $completedWithTime->filter(fn($t) =>
            $t->started_at->diffInMinutes($t->completed_at) > $t->duration_minutes
        )->count();

        $recentDone = $tasks->where('status', 'done')
            ->sortByDesc('completed_at')
            ->take(5);

        $allTasks = $tasks->sortByDesc('created_at');

        return compact(
            'stats', 'last14Days', 'durationDist',
            'overdue', 'avgCompletionMinutes',
            'onTime', 'late', 'recentDone',
            'completedWithTime', 'allTasks', 'user'
        );
    }

    public function index()
    {
        $data = $this->getReportData();
        return view('reports.index', $data);
    }

    public function exportPdf()
    {
        $data = $this->getReportData();
        $data['generatedAt'] = now()->format('d.m.Y H:i');

        $pdf = Pdf::loadView('reports.pdf', $data)
            ->setPaper('a4', 'portrait')
            ->setOptions([
                'defaultFont'     => 'sans-serif',
                'isHtml5ParserEnabled' => true,
                'isRemoteEnabled' => false,
                'dpi'             => 150,
            ]);

        $filename = 'raport-taskflow-' . now()->format('Y-m-d') . '.pdf';
        return $pdf->download($filename);
    }
}