<?php

namespace App\Http\Controllers\Satpam;

use App\Http\Controllers\Controller;
use App\Models\Checkpoint;
use App\Models\PatrolLog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $today = now()->toDateString();

        $totalScanToday = PatrolLog::query()
            ->where('user_id', $user->id)
            ->whereDate('scanned_at', $today)
            ->count();

        $validScanToday = PatrolLog::query()
            ->where('user_id', $user->id)
            ->whereDate('scanned_at', $today)
            ->where('is_location_valid', true)
            ->count();

        $invalidScanToday = PatrolLog::query()
            ->where('user_id', $user->id)
            ->whereDate('scanned_at', $today)
            ->where('is_location_valid', false)
            ->count();

        $totalActiveCheckpoint = Checkpoint::query()
            ->where('status', 'active')
            ->count();

        $latestPatrolLogs = PatrolLog::query()
            ->with('checkpoint')
            ->where('user_id', $user->id)
            ->latest('scanned_at')
            ->limit(5)
            ->get();

        return view('satpam.dashboard', compact(
            'totalScanToday',
            'validScanToday',
            'invalidScanToday',
            'totalActiveCheckpoint',
            'latestPatrolLogs'
        ));
    }
}
