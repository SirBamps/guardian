<?php

namespace App\Http\Controllers\Api;

use App\Models\Alert;
use App\Models\Medicine;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Http\Controllers\Controller;

class AlertController extends Controller
{
    public function index()
    {
        $medicines = Medicine::where('is_resolved', false)->get();
        $alerts = [];

        foreach ($medicines as $medicine) {
            $expiryDate = new Carbon($medicine->expiry_date);
            $daysUntilExpiry = $expiryDate->diffInDays(now());

            if ($expiryDate <= now()) {
                $alert = $this->createAlert($medicine, 'expired', 'critical', $daysUntilExpiry);
            } elseif ($daysUntilExpiry <= 7) {
                $alert = $this->createAlert($medicine, 'critical', 'high', $daysUntilExpiry);
            } elseif ($daysUntilExpiry <= 30) {
                $alert = $this->createAlert($medicine, 'warning', 'medium', $daysUntilExpiry);
            } else {
                continue;
            }

            // Check if alert already exists
            $existing = Alert::where('medicine_id', $medicine->id)
                ->where('status', 'active')
                ->first();
            
            if (!$existing) {
                Alert::create($alert);
            }
            
            $alerts[] = $alert;
        }

        return response()->json($alerts);
    }

    public function refreshAlerts()
    {
        Alert::where('status', 'active')->delete();
        return $this->index();
    }

    public function snoozeAlert(Request $request, $id)
    {
        $alert = Alert::findOrFail($id);
        $days = $request->days ?? 7;

        $alert->update([
            'status' => 'snoozed',
            'snooze_until' => now()->addDays($days),
            'snooze_reason' => $request->snooze_reason ?? "Snoozed for {$days} days"
        ]);

        return response()->json(['success' => true]);
    }

    public function resolveAlert(Request $request, $id)
    {
        $alert = Alert::findOrFail($id);
        $user = $request->user();

        $alert->update([
            'status' => 'resolved',
            'processed_at' => now(),
            'processed_by' => $user->name
        ]);

        return response()->json(['success' => true]);
    }

    public function showDisposalModal(Request $request, $id)
    {
        $alert = Alert::findOrFail($id);
        $medicine = $alert->medicine;

        return response()->json([
            'alert' => $alert,
            'medicine' => $medicine
        ]);
    }

    private function createAlert($medicine, $alertType, $priority, $daysUntilExpiry)
    {
        return [
            'id' => 'ALERT-' . $medicine->id . '-' . time(),
            'medicine_id' => $medicine->id,
            'medicine_name' => $medicine->name,
            'batch_number' => $medicine->batch_number,
            'expiry_date' => $medicine->expiry_date,
            'days_until_expiry' => $daysUntilExpiry,
            'quantity' => $medicine->quantity,
            'store_number' => $medicine->store_number,
            'shelf_number' => $medicine->shelf_number,
            'unit_price' => $medicine->unit_price,
            'manufacturer' => $medicine->manufacturer,
            'medicine_type' => $medicine->type,
            'alert_type' => $alertType,
            'priority' => $priority,
            'status' => 'active',
            'created_at' => now()->toIso8601String()
        ];
    }
}
