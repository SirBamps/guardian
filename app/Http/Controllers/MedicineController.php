<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class MedicineController extends Controller
{
    /**
     * Show inventory management page with all medicines
     */
    public function index()
    {
        $medicines = Medicine::where('is_resolved', false)->orderBy('expiry_date')->get();
        $stats = [
            'total' => $medicines->count(),
            'low_stock' => $medicines->where('quantity', '<', 10)->count(),
            'expiring_soon' => $medicines->where('expiry_date', '<=', now()->addDays(30)->toDateString())->count(),
            'total_value' => $medicines->sum(function($m) { return $m->quantity * ($m->unit_price ?? 0); }),
        ];
        
        return view('inventory', ['medicines' => $medicines, 'stats' => $stats]);
    }

    /**
     * Store a newly created medicine
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'nullable|string|max:255',
            'batch_number' => 'required|string|unique:medicines,batch_number',
            'quantity' => 'required|integer|min:1',
            'unit_price' => 'nullable|numeric|min:0',
            'expiry_date' => 'required|date|after_or_equal:today',
            'manufacturer' => 'nullable|string|max:255',
            'store_number' => 'nullable|string|max:255',
            'shelf_number' => 'nullable|string|max:255',
        ]);

        $validated['id'] = 'MED-' . Str::random(12);
        $validated['is_resolved'] = false;

        Medicine::create($validated);

        return redirect('/inventory')->with('success', 'Medicine added to inventory successfully!');
    }

    /**
     * Update medicine record
     */
    public function update(Request $request, $id)
    {
        $medicine = Medicine::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'nullable|string|max:255',
            'batch_number' => 'required|string|unique:medicines,batch_number,' . $id . ',id',
            'quantity' => 'required|integer|min:0',
            'unit_price' => 'nullable|numeric|min:0',
            'expiry_date' => 'required|date',
            'manufacturer' => 'nullable|string|max:255',
            'store_number' => 'nullable|string|max:255',
            'shelf_number' => 'nullable|string|max:255',
        ]);

        $medicine->update($validated);

        return redirect('/inventory')->with('success', 'Medicine updated successfully!');
    }

    /**
     * Delete medicine record
     */
    public function destroy($id)
    {
        $medicine = Medicine::findOrFail($id);
        $medicineName = $medicine->name;
        
        $medicine->delete();

        return redirect('/inventory')->with('success', "Medicine ($medicineName) deleted successfully!");
    }

    /**
     * Mark medicine as resolved/disposed
     */
    public function resolve(Request $request, $id)
    {
        $medicine = Medicine::findOrFail($id);

        $validated = $request->validate([
            'resolve_reason' => 'required|string',
            'resolve_notes' => 'nullable|string',
        ]);

        $medicine->update([
            'is_resolved' => true,
            'resolved_by' => auth()->user()->name,
            'resolved_date' => now(),
            'resolved_user_id' => auth()->id(),
            'resolve_reason' => $validated['resolve_reason'],
            'resolve_notes' => $validated['resolve_notes'],
        ]);

        return redirect('/inventory')->with('success', 'Medicine marked as resolved!');
    }

    /**
     * Resolve medicine for pharmacist users
     */
    public function resolvePharmacist(Request $request, $id)
    {
        $medicine = Medicine::findOrFail($id);

        $validated = $request->validate([
            'resolve_reason' => 'required|string',
            'resolve_notes' => 'nullable|string',
        ]);

        $medicine->update([
            'is_resolved' => true,
            'resolved_by' => auth()->user()->name,
            'resolved_date' => now(),
            'resolved_user_id' => auth()->id(),
            'resolve_reason' => $validated['resolve_reason'],
            'resolve_notes' => $validated['resolve_notes'],
        ]);

        return redirect('/user-inventory')->with('success', 'Medicine marked as resolved!');
    }

    /**
     * Adjust medicine stock quantity
     */
    public function adjustStock(Request $request, $id)
    {
        $medicine = Medicine::findOrFail($id);

        $validated = $request->validate([
            'quantity_change' => 'required|integer',
            'reason' => 'nullable|string',
        ]);

        $newQuantity = $medicine->quantity + $validated['quantity_change'];

        if ($newQuantity < 0) {
            return redirect('/inventory')->with('error', 'Stock adjustment would result in negative quantity!');
        }

        $medicine->update(['quantity' => $newQuantity]);

        return redirect('/inventory')->with('success', 'Stock adjusted successfully!');
    }

    /**
     * Import medicines from CSV/Excel file
     */
    public function import(Request $request)
    {
        try {
            $request->validate([
                'file' => 'required|file|mimes:csv,txt|max:5120',
            ]);

            $file = $request->file('file');
            $filename = $file->getClientOriginalName();
            $ext = pathinfo($filename, PATHINFO_EXTENSION);

            // Parse CSV file
            if (!in_array($ext, ['csv', 'txt'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Only CSV files are supported'
                ], 400);
            }

            // Read file
            $fileContent = file($file->getPathname());
            if (!$fileContent || count($fileContent) < 2) {
                return response()->json([
                    'success' => false,
                    'message' => 'CSV file is empty or invalid'
                ], 400);
            }

            // Parse rows
            $rows = array_map('str_getcsv', $fileContent);
            $header = array_shift($rows);

            $imported = 0;
            $errors = [];
            $createdMedicines = [];

            foreach ($rows as $index => $row) {
                // Skip empty rows
                if (empty(array_filter($row))) {
                    continue;
                }

                try {
                    // Ensure row has enough columns
                    while (count($row) < 7) {
                        $row[] = null;
                    }

                    // Map CSV columns to database fields
                    $medicineData = [
                        'name' => trim($row[0] ?? ''),
                        'batch_number' => trim($row[1] ?? ''),
                        'quantity' => intval($row[2] ?? 0),
                        'expiry_date' => trim($row[3] ?? ''),
                        'store_number' => trim($row[4] ?? ''),
                        'shelf_number' => trim($row[5] ?? ''),
                        'unit_price' => floatval($row[6] ?? 0),
                        'type' => 'General',
                        'manufacturer' => trim($row[7] ?? ''),
                        'id' => 'MED-' . Str::random(12),
                        'is_resolved' => false,
                    ];

                    // Validate required fields
                    if (empty($medicineData['name'])) {
                        $errors[] = "Row " . ($index + 2) . ": Medicine name is required";
                        continue;
                    }

                    if (empty($medicineData['batch_number'])) {
                        $errors[] = "Row " . ($index + 2) . ": Batch number is required";
                        continue;
                    }

                    if (empty($medicineData['expiry_date'])) {
                        $errors[] = "Row " . ($index + 2) . ": Expiry date is required";
                        continue;
                    }

                    if ($medicineData['quantity'] <= 0) {
                        $errors[] = "Row " . ($index + 2) . ": Quantity must be greater than 0";
                        continue;
                    }

                    // Validate date format
                    try {
                        \Carbon\Carbon::createFromFormat('Y-m-d', $medicineData['expiry_date']);
                    } catch (\Exception $e) {
                        // Try other formats
                        try {
                            $date = \Carbon\Carbon::createFromFormat('m/d/Y', $medicineData['expiry_date']);
                            $medicineData['expiry_date'] = $date->format('Y-m-d');
                        } catch (\Exception $e2) {
                            $errors[] = "Row " . ($index + 2) . ": Invalid date format. Use YYYY-MM-DD or MM/DD/YYYY";
                            continue;
                        }
                    }

                    // Check if batch number already exists
                    if (Medicine::where('batch_number', $medicineData['batch_number'])->exists()) {
                        $errors[] = "Row " . ($index + 2) . ": Batch '{$medicineData['batch_number']}' already exists";
                        continue;
                    }

                    // Create medicine record
                    $medicine = Medicine::create($medicineData);
                    $imported++;
                    $createdMedicines[] = $medicine->name . " (Batch: {$medicine->batch_number})";

                } catch (\Exception $e) {
                    $errors[] = "Row " . ($index + 2) . ": " . $e->getMessage();
                }
            }

            // Build response message
            $message = "Successfully imported $imported medicines.";
            if (!empty($errors)) {
                $errorCount = count($errors);
                $message .= " With $errorCount errors.";
            }

            return response()->json([
                'success' => true,
                'imported' => $imported,
                'errors' => $errors,
                'message' => $message,
                'medicines' => $createdMedicines
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error: ' . implode(', ', $e->errors()['file'] ?? ['Invalid file'])
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Import error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Download CSV template for import
     */
    public function downloadTemplate()
    {
        $csv = "Medicine Name,Batch Number,Quantity,Expiry Date,Store Number,Shelf Number,Unit Price\n";
        $csv .= "Panadol 500mg,BATCH-001,100,2025-12-31,STORE-001,SHELF-A1,1500\n";
        $csv .= "Ampicillin 250mg,BATCH-002,150,2025-06-30,STORE-001,SHELF-A2,2000\n";

        return response()->streamDownload(function () use ($csv) {
            echo $csv;
        }, 'medicine-import-template.csv', [
            'Content-Type' => 'text/csv',
        ]);
    }
}
