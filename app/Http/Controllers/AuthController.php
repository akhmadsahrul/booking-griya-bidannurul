<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // ===========================
    // REGISTER
    // ===========================
    public function showRegister()
    {
        return view('register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
            'role'     => 'required', // admin / pasien
        ]);

        // Simpan user baru
        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'role'     => $request->role,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('login')->with('success', 'Registrasi berhasil, silakan login.');
    }

    // ===========================
    // LOGIN
    // ===========================
    public function showLogin()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {

            $user = Auth::user();

            // Redirect berdasarkan role
            if ($user->role == 'admin') {
                return redirect()->route('admin.dashboard');
            }

            if ($user->role == 'pasien') {
                return redirect()->route('home');
            }

            // Jika role tidak dikenali
            Auth::logout();
            return back()->with('error', 'Role tidak valid.');
        }

        return back()->with('error', 'Email atau password salah.');
    }

    // ===========================
    // LOGOUT
    // ===========================
    public function logout()
    {
        Auth::logout();
        return redirect()->route('login');
    }

   public function updatePasswordPasien(Request $request)
{
    $request->validate([
        'current_password' => 'required',
        'new_password' => 'required|min:8|confirmed',
    ], [
        'current_password.required' => 'Password lama wajib diisi.',
        'new_password.required' => 'Password baru wajib diisi.',
        'new_password.min' => 'Password baru minimal 8 karakter.',
        'new_password.confirmed' => 'Konfirmasi password baru tidak cocok.',
    ]);

    /** @var \App\Models\User $user */
    $user = auth()->user();

    // ❌ cek password lama
    if (!Hash::check($request->current_password, $user->password)) {
        return back()->with('error', 'Password lama tidak sesuai.');
    }

    // ❌ cegah password baru sama dengan lama
    if (Hash::check($request->new_password, $user->password)) {
        return back()->with('error', 'Password baru tidak boleh sama dengan password lama.');
    }

    // ✅ update password
    $user->update([
        'password' => Hash::make($request->new_password),
    ]);

    return back()->with('success', 'Password berhasil diperbarui.');
}


}
