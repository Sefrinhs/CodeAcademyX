<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Tampilkan daftar user (user management page).
     */
    public function index(Request $request)
    {
        $query = User::query();

        // Filter by search (name or email)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Filter by role
        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        $users = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('superadmin.users.index', compact('users'));
    }

    /**
     * Simpan user baru dari modal "Create User".
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'max:255', 'unique:users,email'],
            'role'     => ['required', 'in:student,instructor,admin,superadmin'],
            'password' => ['required', 'string', 'min:6'],
        ]);

        $data['password']  = Hash::make($data['password']);
        $data['is_active'] = true; // kalau di tabel kamu ada kolom ini

        User::create($data);

        return redirect()
            ->route('superadmin.users.index')
            ->with('ok', 'User berhasil dibuat.');
    }

    /**
     * Update data user (dari modal edit).
     */
    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name'  => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'role'  => ['required', 'in:student,instructor,admin,superadmin'],
        ]);

        // Opsional: kalau mau ganti password juga
        if ($request->filled('password')) {
            $request->validate([
                'password' => ['string', 'min:6'],
            ]);
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()
            ->route('superadmin.users.index')
            ->with('ok', 'User berhasil diperbarui.');
    }

    /**
     * Hapus user.
     */
    public function destroy(User $user)
    {
        $user->delete();

        return redirect()
            ->route('superadmin.users.index')
            ->with('ok', 'User berhasil dihapus.');
    }

    /**
     * Aktif / nonaktifkan user (toggle).
     */
    public function toggleActive(User $user)
    {
        // pastikan tabel users punya kolom is_active (boolean/tinyint)
        $user->is_active = ! $user->is_active;
        $user->save();

        return back()->with('ok', 'Status user diperbarui.');
    }

    /**
     * Reset password user ke default.
     */
    public function resetPassword(User $user)
    {
        // contoh: reset ke 'password123'
        $user->password = Hash::make('password123');
        $user->save();

        return back()->with('ok', 'Password user sudah di-reset (password123).');
    }
}
