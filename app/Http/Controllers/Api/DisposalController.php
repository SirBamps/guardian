<?php

namespace App\Http\Controllers\Api;

use App\Models\DisposalLog;
use App\Models\Medicine;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Http\Controllers\Controller;

class DisposalController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'medicine_id' => 'required|exists:medicines,id',
            'quantity_disposed' => 'required|integer|min:1',
            'reason' => 'required|string',
            'notes' => 'nullable|string'
        ]);

        $medicine = Medicine::findOrFail($validated['medicine_id']);

        $disposalLog = DisposalLog::create([
            'id' => 'DISPOSAL-' . Str::uuid(),
            'medicine_id' => $validated['medicine_id'],
            'medicine_name' => $medicine->name,
            'batch_number' => $medicine->batch_number,
            'quantity_disposed' => $validated['quantity_disposed'],
            'reason' => $validated['reason'],
            'notes' => $validated['notes'] ?? null,
            'expiry_date' => $medicine->expiry_date,
            'disposed_by' => $request->user()->name
        ]);

        // Update medicine quantity
        $medicine->quantity -= $validated['quantity_disposed'];
        if ($medicine->quantity <= 0) {
            $medicine->is_resolved = true;
        }
        $medicine->save();

        return response()->json(['success' => true, 'log' => $disposalLog], 201);
    }

    public function index()
    {
        return response()->json(DisposalLog::orderBy('disposed_at', 'desc')->get());
    }
}
