<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class LoginController extends Controller
{
   public function store(Request $request)
      {
         $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string|min:8',
         ]);

         if (!Auth::attempt($credentials)) {
            return response()->json([
               'message' => 'Email atau password salah!',  
            ], 401);
         }

         $user = Auth::user();

         $user->tokens()->delete();

         return response()->json([
            'message' => 'Login berhasil!',
            'user' => $user,
            'token' => $user->createToken('auth_token')->plainTextToken,
         ]);
    }
    
    public function destroy(Request $request)
    {
      //   Auth::logout();

      //   $request->session()->invalidate();
      //   $request->session()->regenerateToken();

      //   return redirect('/login')->with('success', 'Anda telah logout!');
      $request->user()->currentAccessToken()->delete();

      return response()->json([
         'message' => 'Logout berhasil!',
      ],200);
    }
}
