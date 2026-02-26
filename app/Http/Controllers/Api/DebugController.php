<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DebugController extends Controller
{
    public function testLogin(Request $request)
    {
        $email = $request->input('email', 'admin@pharmacy.com');
        $password = $request->input('password', 'password123');
        
        error_log('[DEBUG] Testing login with email: ' . $email);
        
        $user = User::where('email', $email)->first();
        
        if (!$user) {
            error_log('[DEBUG] User not found');
            return response()->json([
                'debug' => 'user_not_found',
                'email' => $email,
                'error' => 'User not found'
            ]);
        }
        
        error_log('[DEBUG] User found: ' . $user->name);
        
        $passwordMatch = Hash::check($password, $user->password);
        error_log('[DEBUG] Password check: ' . ($passwordMatch ? 'MATCH' : 'NO MATCH'));
        
        if (!$passwordMatch) {
            return response()->json([
                'debug' => 'password_mismatch',
                'error' => 'Password mismatch'
            ]);
        }
        
        error_log('[DEBUG] Creating token');
        $token = $user->createToken('api-token')->plainTextToken;
        
        error_log('[DEBUG] Token created: ' . substr($token, 0, 20) . '...');
        
        $response = [
            'success' => true,
            'user' => $user,
            'token' => $token,
            'debug' => 'success',
            'message' => 'Login successful'
        ];
        
        error_log('[DEBUG] Returning response: ' . json_encode(['success' => true, 'token' => substr($token, 0, 20)]));
        
        return response()->json($response);
    }

    public function checkToken(Request $request)
    {
        return response()->json([
            'message' => 'Token is valid',
            'user' => $request->user()
        ]);
    }

    public function echo(Request $request)
    {
        return response()->json([
            'method' => $request->method(),
            'path' => $request->path(),
            'input' => $request->all(),
            'headers' => $request->headers->all()
        ]);
    }
}
