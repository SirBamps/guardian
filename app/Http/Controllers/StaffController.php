<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class StaffController extends Controller
{
    /**
     * Show staff management page with all staff members
     */
    public function index()
    {
        $staff = User::whereIn('role', ['admin', 'pharmacist', 'staff'])->get();
        $stats = [
            'total' => $staff->count(),
            'active' => $staff->where('is_logged_in', 1)->count(),
            'inactive' => $staff->where('is_logged_in', 0)->count(),
        ];
        
        return view('staff', ['staff' => $staff, 'stats' => $stats]);
    }

    /**
     * Store a newly created staff member
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            'phone' => 'nullable|string|max:20',
            'role' => 'required|in:admin,pharmacist',
        ]);

        $validated['password'] = Hash::make($validated['password']);
        $validated['is_logged_in'] = 0;

        User::create($validated);

        $roleLabel = $validated['role'] === 'admin' ? 'Administrator' : 'Pharmacist';
        return redirect('/staff')->with('success', "Staff member ({$roleLabel}) created successfully!");
    }

    /**
     * Update staff member
     */
    public function update(Request $request, $id)
    {
        $staff = User::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'phone' => 'nullable|string|max:20',
            'role' => 'required|in:admin,pharmacist',
            'password' => 'nullable|string|min:6|confirmed',
        ]);

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $staff->update($validated);

        $roleLabel = $validated['role'] === 'admin' ? 'Administrator' : 'Pharmacist';
        return redirect('/staff')->with('success', "Staff member updated to {$roleLabel} successfully!");
    }

    /**
     * Delete staff member
     */
    public function destroy($id)
    {
        $staff = User::findOrFail($id);
        
        // Prevent deleting yourself
        if ($staff->id === auth()->id()) {
            return redirect('/staff')->with('error', 'You cannot delete your own account!');
        }

        $staff->delete();

        return redirect('/staff')->with('success', 'Staff member deleted successfully!');
    }

    /**
     * Toggle staff member status (lock/unlock)
     */
    public function toggleStatus($id)
    {
        $staff = User::findOrFail($id);
        
        // Prevent toggling your own status
        if ($staff->id === auth()->id()) {
            return redirect('/staff')->with('error', 'You cannot lock your own account!');
        }

        $staff->is_logged_in = !$staff->is_logged_in;
        $staff->save();

        $status = $staff->is_logged_in ? 'unlocked' : 'locked';
        
        return redirect('/staff')->with('success', "Staff member {$status} successfully!");
    }
}
