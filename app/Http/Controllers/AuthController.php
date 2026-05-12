<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Mahasiswa;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required'
        ]);

        $user = User::where('email', $request->email)->first();

        if (! $user || ! Hash::check($request->password, $user->password)) {
            return response()->json([
                'status'  => 0,
                'message' => 'Invalid credentials'
            ], 401);
        }

        // ambil mahasiswa berdasarkan nim user
        $mahasiswa = Mahasiswa::where('nim', $user->nim)->first();

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'status'    => 1,
            'message'   => 'Login success',
            'token'     => $token,
            'user'      => $user,
            'mahasiswa' => $mahasiswa
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->tokens()->delete();
        return response()->json([
            'status'  => 1,
            'message' => 'Logged out'
        ]);
    }
}
