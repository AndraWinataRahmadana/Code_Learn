<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Kreait\Laravel\Firebase\Facades\Firebase;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * Menampilkan halaman Login
     */
    public function loginView()
    {
        return view('auth.login');
    }

    /**
     * Menampilkan halaman Register
     */
    public function registerView()
    {
        return view('auth.register');
    }

    /**
     * Verifikasi Token Firebase dan Login ke Laravel Session
     */
    public function verifyFirebaseToken(Request $request)
    {
        // Mendukung input 'idToken' (dari register/edit) atau 'token' (dari login)
        $idTokenString = $request->input('idToken') ?? $request->input('token');
        $inputName = $request->input('name'); 

        if (!$idTokenString) {
            return response()->json(['status' => 'error', 'message' => 'Token tidak ditemukan'], 400);
        }

        try {
            $auth = Firebase::auth();
            $verifiedIdToken = $auth->verifyIdToken($idTokenString);
            
            // Ambil data unik dari token Google/Firebase
            $uid = $verifiedIdToken->claims()->get('sub');
            $email = $verifiedIdToken->claims()->get('email');
            
            /** * LOGIKA PENENTUAN NAMA:
             * Kita cek dulu apakah ada nama yang dikirim dari Form Input.
             * Jika tidak ada, baru kita cari dari Token Firebase (Google Account).
             * Jika benar-benar kosong, baru pakai fallback terakhir.
             */
            $nameFromToken = $verifiedIdToken->claims()->get('name');
            $name = $inputName ?: ($nameFromToken ?: 'User');

            $picture = $verifiedIdToken->claims()->get('picture') ?? null;

            // Update database lokal agar Auth::user() di Blade bisa menampilkan nama yang benar
            $user = User::updateOrCreate(
                ['email' => $email],
                [
                    'name' => $name,
                    'firebase_uid' => $uid,
                    'avatar' => $picture,
                ]
            );

            // Buat sesi login Laravel
            Auth::login($user);

            return response()->json([
                'status' => 'success', 
                'redirect' => route('profile'),
                'user' => $user
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error', 
                'message' => 'Gagal verifikasi: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Logout Akun
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect('/login');
    }

    /**
     * Update Nama (Digunakan oleh Edit Profile)
     */
    public function updateFirebaseName(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $user = Auth::user();
        if ($user) {
            // Update nama di database lokal
            $user->update([
                'name' => $request->input('name')
            ]);

            return response()->json(['status' => 'success', 'name' => $user->name]);
        }

        return response()->json(['status' => 'error', 'message' => 'Unauthorized'], 401);
    }
}