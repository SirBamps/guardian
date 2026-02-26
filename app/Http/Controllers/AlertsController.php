<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AlertsController extends Controller
{
    /**
     * Display alerts page with medicines
     */
    public function index()
    {
        // Get all unresolved medicines
        $medicines = Medicine::where('is_resolved', false)->orderBy('expiry_date')->get();

        // Categorize medicines by alert status
        $critical = []; // Expiring in 7 days
        $warning = [];  // Expiring in 8-30 days
        $expired = [];  // Already expired
        $safe = [];     // More than 30 days

        foreach ($medicines as $medicine) {
            $daysUntilExpiry = Carbon::parse($medicine->expiry_date)->diffInDays(now());
            
            if (Carbon::parse($medicine->expiry_date)->isPast()) {
                $expired[] = $medicine;
            } elseif ($daysUntilExpiry <= 7) {
                $critical[] = $medicine;
            } elseif ($daysUntilExpiry <= 30) {
                $warning[] = $medicine;
            } else {
                $safe[] = $medicine;
            }
        }

        // Calculate resolved medicines this month
        $resolved = Medicine::where('is_resolved', true)
            ->whereYear('resolved_date', now()->year)
            ->whereMonth('resolved_date', now()->month)
            ->count();

        // Statistics
        $stats = [
            'critical' => count($critical),
            'warning' => count($warning),
            'expired' => count($expired),
            'resolved' => $resolved,
            'total_unresolved' => count($medicines),
        ];

        return view('alerts', [
            'critical' => $critical,
            'warning' => $warning,
            'expired' => $expired,
            'safe' => $safe,
            'stats' => $stats,
        ]);
    }

    /**
     * Resolve an alert (mark medicine as handled)
     */
    public function resolve(Request $request, $id)
    {
        $medicine = Medicine::findOrFail($id);

        // Support both old format (action) and new format (resolve_reason)
        $validated = $request->validate([
            'action' => 'nullable|in:resolved,removed,disposal',
            'resolve_reason' => 'nullable|string',
            'resolve_notes' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        // Determine the reason: use resolve_reason if provided, otherwise use action
        $reason = $validated['resolve_reason'] ?? $validated['action'] ?? 'Resolved';
        
        // Determine the notes: use resolve_notes if provided, otherwise use notes
        $notes = $validated['resolve_notes'] ?? $validated['notes'] ?? null;

        $medicine->update([
            'is_resolved' => true,
            'resolved_by' => auth()->user()->name,
            'resolved_date' => now(),
            'resolved_user_id' => auth()->id(),
            'resolve_reason' => $reason,
            'resolve_notes' => $notes,
        ]);

        return redirect('/alerts')->with('success', 'Stock resolved successfully!');
    }

    /**
     * Resolve medicine for pharmacist users
     */
    public function resolvePharmacist(Request $request, $id)
    {
        $medicine = Medicine::findOrFail($id);

        // Support both old format (action) and new format (resolve_reason)
        $validated = $request->validate([
            'action' => 'nullable|in:resolved,removed,disposal',
            'resolve_reason' => 'nullable|string',
            'resolve_notes' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        // Determine the reason: use resolve_reason if provided, otherwise use action
        $reason = $validated['resolve_reason'] ?? $validated['action'] ?? 'Resolved';
        
        // Determine the notes: use resolve_notes if provided, otherwise use notes
        $notes = $validated['resolve_notes'] ?? $validated['notes'] ?? null;

        $medicine->update([
            'is_resolved' => true,
            'resolved_by' => auth()->user()->name,
            'resolved_date' => now(),
            'resolved_user_id' => auth()->id(),
            'resolve_reason' => $reason,
            'resolve_notes' => $notes,
        ]);

        return redirect('/user-alerts')->with('success', 'Stock resolved successfully!');
    }

    /**
     * Get medicines by alert type (for AJAX if needed)
     */
    public function getByType($type)
    {
        $medicines = Medicine::where('is_resolved', false)->orderBy('expiry_date')->get();
        
        $now = Carbon::now();
        $filtered = $medicines->filter(function ($medicine) use ($type, $now) {
            $daysUntilExpiry = Carbon::parse($medicine->expiry_date)->diffInDays($now);
            
            switch ($type) {
                case 'critical':
                    return !Carbon::parse($medicine->expiry_date)->isPast() && $daysUntilExpiry <= 7;
                case 'warning':
                    return !Carbon::parse($medicine->expiry_date)->isPast() && $daysUntilExpiry > 7 && $daysUntilExpiry <= 30;
                case 'expired':
                    return Carbon::parse($medicine->expiry_date)->isPast();
                default:
                    return true;
            }
        });

        return response()->json($filtered->values());
    }
}
