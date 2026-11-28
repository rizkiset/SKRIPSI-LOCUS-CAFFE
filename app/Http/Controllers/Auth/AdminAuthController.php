<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminAuthController extends Controller
{
    /**
     * Menampilkan Halaman Login Admin
     */
    public function index()
    {
        // Jika user sudah login, arahkan ke dashboard masing-masing sesuai role
        if (Auth::check()) {
            if (Auth::user()->role === 'super_admin') {
                return redirect()->route('super_admin.dashboard');
            }
            return redirect()->route('admin.dashboard');
        }
        
        return view('admin.login');
    }

    /**
     * Memproses Autentikasi Login
     */
    public function authenticate(Request $request)
    {
        // Validasi form login TANPA field 'role' karena dropdown sudah dihapus
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Coba melakukan login dengan mencocokkan email dan password saja
        if (Auth::attempt($credentials, $request->filled('remember'))) {
            
            // Keamanan session
            $request->session()->regenerate();

            // Cek role otomatis dari database setelah login berhasil
            if (Auth::user()->role === 'super_admin') {
                return redirect()->intended(route('super_admin.dashboard'));
            }

            return redirect()->intended(route('admin.dashboard'));
        }

        // Jika gagal, kembalikan ke form login dengan pesan error
        return back()->withErrors([
            'email' => 'Email atau Password yang Anda masukkan salah.',
        ])->onlyInput('email');
    }

    /**
     * Memproses Logout
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}