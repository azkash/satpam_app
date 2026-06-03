<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PatrolLog;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $this->validatedFilters($request);

        $patrolLogs = $this->filteredPatrolLogs($filters)
            ->latest('scanned_at')
            ->paginate(15)
            ->withQueryString();

        $satpams = User::query()
            ->where('role', 'satpam')
            ->orderBy('name')
            ->get(['id', 'name']);

        return view('admin.reports.index', compact('patrolLogs', 'satpams', 'filters'));
    }

    public function exportPdf(Request $request): Response
    {
        $filters = $this->validatedFilters($request);

        $patrolLogs = $this->filteredPatrolLogs($filters)
            ->oldest('scanned_at')
            ->get();

        $satpam = null;

        if (! empty($filters['satpam_id'])) {
            $satpam = User::find($filters['satpam_id']);
        }

        $pdf = Pdf::loadView('admin.reports.pdf', [
            'patrolLogs' => $patrolLogs,
            'filters' => $filters,
            'satpam' => $satpam,
            'generatedAt' => now(),
        ])->setPaper('a4', 'landscape');

        $fileName = 'laporan-patroli-'.now()->format('Ymd-His').'.pdf';

        return $pdf->download($fileName);
    }

    private function validatedFilters(Request $request): array
    {
        return $request->validate([
            'tanggal_mulai' => ['nullable', 'date'],
            'tanggal_selesai' => ['nullable', 'date', 'after_or_equal:tanggal_mulai'],
            'satpam_id' => ['nullable', 'exists:users,id'],
        ]);
    }

    private function filteredPatrolLogs(array $filters): Builder
    {
        return PatrolLog::query()
            ->with(['user', 'checkpoint'])
            ->when(! empty($filters['tanggal_mulai']), function (Builder $query) use ($filters) {
                $query->whereDate('scanned_at', '>=', $filters['tanggal_mulai']);
            })
            ->when(! empty($filters['tanggal_selesai']), function (Builder $query) use ($filters) {
                $query->whereDate('scanned_at', '<=', $filters['tanggal_selesai']);
            })
            ->when(! empty($filters['satpam_id']), function (Builder $query) use ($filters) {
                $query->where('user_id', $filters['satpam_id']);
            });
    }
}
