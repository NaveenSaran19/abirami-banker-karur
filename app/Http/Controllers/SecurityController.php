<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class SecurityController extends Controller
{
    public function index()
    {
        return view('admin.security');
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'email' => 'required|email|unique:users,email,' . $user->id,
            'current_password' => 'required',
            'new_password' => 'nullable|min:8|confirmed',
        ]);

        // Verify current password
        if (!Hash::check($request->current_password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'தற்போதைய கடவுச்சொல் தவறானது (Current password is incorrect).'
            ], 422);
        }

        // Update email
        $user->email = $request->email;

        // Update password if provided
        if ($request->new_password) {
            $user->password = Hash::make($request->new_password);
            $user->password_changed_at = now();
        }

        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'பாதுகாப்பு விவரங்கள் புதுப்பிக்கப்பட்டன (Security details updated).'
        ]);
    }
}
