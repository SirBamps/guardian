<?php

namespace App\Http\Controllers\Api;

use App\Models\Medicine;
use App\Models\DisposalLog;
use App\Models\Alert;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ReportController extends Controller
{
    public function getDashboard()
    {
        $totalMedicines = Medicine::where('is_resolved', false)->count();
        $expiringMedicines = Medicine::where('is_resolved', false)
            ->whereDate('expiry_date', '<=', now()->addDays(30))
            ->count();
        $expiredMedicines = Medicine::where('is_resolved', false)
            ->whereDate('expiry_date', '<', now())
            ->count();
        $activeAlerts = Alert::where('status', 'active')->count();
        $totalStaff = User::where('role', 'staff')->count();
        $disposedAmount = DisposalLog::sum('quantity_disposed');

        return response()->json([
            'totalMedicines' => $totalMedicines,
            'expiringMedicines' => $expiringMedicines,
            'expiredMedicines' => $expiredMedicines,
            'activeAlerts' => $activeAlerts,
            'totalStaff' => $totalStaff,
            'totalDisposed' => $disposedAmount ?? 0
        ]);
    }

    public function getAnalytics()
    {
        $medicinesByType = Medicine::where('is_resolved', false)
            ->selectRaw('type, count(*) as count, sum(quantity) as total_quantity')
            ->groupBy('type')
            ->get();

        $alertsByType = Alert::selectRaw('alert_type, count(*) as count')
            ->groupBy('alert_type')
            ->get();

        $disposalByReason = DisposalLog::selectRaw('reason, count(*) as count, sum(quantity_disposed) as total')
            ->groupBy('reason')
            ->get();

        return response()->json([
            'medicinesByType' => $medicinesByType,
            'alertsByType' => $alertsByType,
            'disposalByReason' => $disposalByReason
        ]);
    }

    public function getDisposalReport()
    {
        $disposals = DisposalLog::with('medicine')
            ->orderBy('disposed_at', 'desc')
            ->get();

        $totalQuantity = $disposals->sum('quantity_disposed');
        $disposalsByReason = DisposalLog::selectRaw('reason, count(*) as count, sum(quantity_disposed) as total')
            ->groupBy('reason')
            ->get();

        return response()->json([
            'disposals' => $disposals,
            'totalQuantity' => $totalQuantity,
            'byReason' => $disposalsByReason
        ]);
    }
}
