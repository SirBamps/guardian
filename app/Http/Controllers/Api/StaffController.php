<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\Controller;

class StaffController extends Controller
{
    public function index()
    {
        return response()->json(User::where('role', 'staff')->get());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6'
        ]);

        $staff = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'staff'
        ]);

        return response()->json($staff, 201);
    }

    public function show(User $staff)
    {
        return response()->json($staff);
    }

    public function update(Request $request, User $staff)
    {
        $staff->update($request->validate([
            'name' => 'sometimes|string',
            'email' => 'sometimes|email|unique:users,email,'.$staff->id
        ]));

        return response()->json($staff);
    }

    public function destroy(User $staff)
    {
        $staff->delete();
        return response()->json(['success' => true]);
    }

    public function toggleStatus(Request $request, User $staff)
    {
        $staff->is_logged_in = !$staff->is_logged_in;
        $staff->save();

        return response()->json(['success' => true, 'staff' => $staff]);
    }
}
