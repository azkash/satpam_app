<?php

namespace App\Http\Controllers\Satpam;

use App\Http\Controllers\Controller;
use App\Models\PatrolLog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HistoryController extends Controller
{
    public function index(Request $request): View
    {
        $patrolLogs = PatrolLog::query()
            ->with('checkpoint')
            ->where('user_id', $request->user()->id)
            ->latest('scanned_at')
            ->paginate(10);

        return view('satpam.history.index', compact('patrolLogs'));
    }
}
