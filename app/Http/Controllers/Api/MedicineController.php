<?php

namespace App\Http\Controllers\Api;

use App\Models\Medicine;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Http\Controllers\Controller;

class MedicineController extends Controller
{
    public function index()
    {
        return response()->json(Medicine::where('is_resolved', false)->get());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'type' => 'required|string',
            'batch_number' => 'required|unique:medicines',
            'quantity' => 'required|integer|min:0',
            'unit_price' => 'required|numeric',
            'expiry_date' => 'required|date',
            'manufacturer' => 'required|string',
            'store_number' => 'required|string',
            'shelf_number' => 'required|string'
        ]);

        $medicine = Medicine::create([
            'id' => (string) Str::uuid(),
            ...$validated
        ]);

        return response()->json($medicine, 201);
    }

    public function show(Medicine $medicine)
    {
        return response()->json($medicine);
    }

    public function update(Request $request, Medicine $medicine)
    {
        $medicine->update($request->validate([
            'name' => 'sometimes|string',
            'quantity' => 'sometimes|integer',
            'unit_price' => 'sometimes|numeric',
            'expiry_date' => 'sometimes|date',
            'store_number' => 'sometimes|string',
            'shelf_number' => 'sometimes|string'
        ]));

        return response()->json($medicine);
    }

    public function destroy(Medicine $medicine)
    {
        $medicine->delete();
        return response()->json(['success' => true]);
    }

    public function resolveMedicine(Request $request, $id)
    {
        $medicine = Medicine::findOrFail($id);
        $user = $request->user();

        $medicine->update([
            'is_resolved' => true,
            'resolved_by' => $user->name,
            'resolved_date' => now(),
            'resolve_reason' => $request->resolve_reason,
            'resolve_notes' => $request->resolve_notes,
            'resolved_user_id' => $user->id
        ]);

        return response()->json(['success' => true, 'medicine' => $medicine]);
    }

    public function getExpiringMedicines()
    {
        return response()->json(Medicine::where('is_resolved', false)
            ->whereDate('expiry_date', '<=', now()->addDays(30))
            ->orderBy('expiry_date', 'asc')
            ->get());
    }

    public function search($query)
    {
        return response()->json(Medicine::where('is_resolved', false)
            ->where('name', 'like', "%{$query}%")
            ->orWhere('batch_number', 'like', "%{$query}%")
            ->get());
    }
}
