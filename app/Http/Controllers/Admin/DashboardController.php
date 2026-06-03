<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Checkpoint;
use App\Models\PatrolLog;
use App\Models\User;
use Carbon\CarbonPeriod;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $today = now()->toDateString();
        $chartStartDate = now()->subDays(6)->startOfDay();
        $chartEndDate = now()->endOfDay();

        $totalCheckpoint = Checkpoint::count();
        $totalSatpam = User::where('role', 'satpam')->count();
        $totalScanToday = PatrolLog::whereDate('scanned_at', $today)->count();

        $visitedCheckpointToday = PatrolLog::query()
            ->whereDate('scanned_at', $today)
            ->distinct('checkpoint_id')
            ->count('checkpoint_id');

        $unvisitedCheckpointToday = max($totalCheckpoint - $visitedCheckpointToday, 0);

        $dailyPatrols = PatrolLog::query()
            ->selectRaw('DATE(scanned_at) as patrol_date, COUNT(*) as total')
            ->whereBetween('scanned_at', [$chartStartDate, $chartEndDate])
            ->groupBy(DB::raw('DATE(scanned_at)'))
            ->orderBy('patrol_date')
            ->pluck('total', 'patrol_date');

        $chartLabels = [];
        $chartData = [];

        foreach (CarbonPeriod::create($chartStartDate, $chartEndDate) as $date) {
            $dateKey = $date->toDateString();
            $chartLabels[] = Carbon::parse($dateKey)->translatedFormat('d M');
            $chartData[] = (int) ($dailyPatrols[$dateKey] ?? 0);
        }

        $latestPatrolLogs = PatrolLog::query()
            ->with(['user', 'checkpoint'])
            ->latest('scanned_at')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalCheckpoint',
            'totalSatpam',
            'totalScanToday',
            'visitedCheckpointToday',
            'unvisitedCheckpointToday',
            'chartLabels',
            'chartData',
            'latestPatrolLogs'
        ));
    }
}
