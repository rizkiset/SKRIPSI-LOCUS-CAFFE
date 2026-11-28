<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Activity;
use Illuminate\Support\Facades\Hash;

class AccountController extends Controller
{
    // Hapus method index() karena tabelnya sudah numpang di DashboardController

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'role'     => 'required|in:admin,super_admin'
        ]);

        $newUser = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => $request->role,
        ]);

        // Catat log aktivitas penambahan akun (menggunakan ID super admin yang sedang login)
        Activity::create([
            'user_id'     => auth()->id(),
            'description' => 'Menambahkan akun admin baru: ' . $newUser->name . ' (' . $newUser->email . ')'
        ]);

        // Arahkan kembali ke dasbor
        return redirect()->route('super_admin.dashboard')->with('success', 'Akun admin berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $id,
            'role'  => 'required|in:admin,super_admin'
        ]);

        $oldName = $user->name;
        $user->name = $request->name;
        $user->email = $request->email;
        $user->role = $request->role;

        // Jika password diisi, maka update password
        if ($request->filled('password')) {
            $request->validate(['password' => 'string|min:8']);
            $user->password = Hash::make($request->password);
        }

        $user->save();

        // Catat log aktivitas pembaruan akun (menggunakan ID super admin yang sedang login)
        Activity::create([
            'user_id'     => auth()->id(),
            'description' => 'Memperbarui data akun admin: ' . $oldName . ' menjadi ' . $user->name
        ]);

        return redirect()->route('super_admin.dashboard')->with('success', 'Data akun berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        
        if (auth()->id() === $user->id) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }
        
        $userName = $user->name;
        $user->delete();

        // Catat log aktivitas penghapusan akun (menggunakan ID super admin yang sedang login)
        Activity::create([
            'user_id'     => auth()->id(),
            'description' => 'Menghapus akun admin bernama: ' . $userName
        ]);

        return redirect()->route('super_admin.dashboard')->with('success', 'Akun admin berhasil dihapus.');
    }
}