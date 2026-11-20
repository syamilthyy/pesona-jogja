<?php

namespace App\Http\Controllers\Super;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PenggunaController extends Controller
{
    /**
     * Tampilkan daftar seluruh pengguna terdaftar pada platform.
     */
    public function index(Request $request): View
    {
        $query = User::with('umkmProfile');

        // Filter Role
        $role = $request->query('role');
        if ($role && in_array($role, ['pembeli', 'penjual', 'admin', 'super_admin'], true)) {
            $query->where('role', $role);
        }

        // Pencarian Nama, Email, atau Telepon
        $search = $request->query('q');
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $users = $query->latest('id')->paginate(12)->withQueryString();

        return view('super.pengguna.index', compact('users', 'role', 'search'));
    }

    /**
     * Perbarui hak akses (role) pengguna.
     */
    public function updateRole(Request $request, int $id): RedirectResponse
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'role' => ['required', 'in:pembeli,penjual,admin,super_admin'],
        ], [
            'role.required' => 'Pilihan role wajib ditentukan.',
            'role.in' => 'Role yang dipilih tidak valid dalam sistem.',
        ]);

        // Pencegahan penurunan role akun sendiri oleh Super Admin
        if (Auth::id() === $user->id && $validated['role'] !== 'super_admin') {
            return redirect()->back()->with(
                'error',
                'Anda tidak dapat menurunkan role akun Super Admin Anda sendiri untuk mencegah hilangnya hak akses pengelola sistem.'
            );
        }

        $oldRole = $user->role_label;
        $user->role = $validated['role'];
        $user->save();

        return redirect()->back()->with(
            'success',
            "Hak akses pengguna '{$user->name}' berhasil diperbarui dari {$oldRole} menjadi {$user->role_label}."
        );
    }
}
