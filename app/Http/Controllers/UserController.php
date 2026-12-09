<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

/** Fitur #3 — CRUD master Pengguna (khusus owner). */
class UserController extends Controller
{
    private const MESSAGES = [
        'name.required' => 'Nama wajib diisi.',
        'email.required' => 'Email wajib diisi.',
        'email.email' => 'Format email tidak valid.',
        'email.unique' => 'Email sudah dipakai pengguna lain.',
        'role.required' => 'Peran wajib dipilih.',
        'role.in' => 'Peran tidak valid.',
        'password.required' => 'Password wajib diisi.',
        'password.min' => 'Password minimal 8 karakter.',
        'password.confirmed' => 'Konfirmasi password tidak sama.',
    ];

    public function index(Request $request)
    {
        $users = User::query()
            ->when($request->filled('q'), fn ($q) => $q->where(function ($w) use ($request) {
                $w->where('name', 'like', '%' . $request->q . '%')
                  ->orWhere('email', 'like', '%' . $request->q . '%');
            }))
            ->when(in_array($request->role, ['owner', 'staf'], true), fn ($q) => $q->where('role', $request->role))
            ->orderBy('name')
            ->get();

        return view('users.index', compact('users'));
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', Rule::in(['owner', 'staf'])],
            'password' => ['required', 'confirmed', Password::min(8)],
        ], self::MESSAGES);

        $data['is_active'] = $request->boolean('is_active');

        User::create($data); // password di-hash otomatis oleh cast 'hashed' di model

        return redirect()->route('users.index')->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        // Field peran di form dikunci saat mengubah akun sendiri, jadi isi dari data lama.
        if ($user->id === $request->user()->id) {
            $request->merge(['role' => $user->role]);
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'role' => ['required', Rule::in(['owner', 'staf'])],
            'password' => ['nullable', 'confirmed', Password::min(8)],
        ], self::MESSAGES);

        $data['is_active'] = $request->boolean('is_active');

        // Owner tidak boleh menurunkan peran atau menonaktifkan akunnya sendiri (supaya tidak terkunci).
        if ($user->id === $request->user()->id) {
            $data['role'] = $user->role;
            $data['is_active'] = true;
        }

        if (empty($data['password'])) {
            unset($data['password']); // kosong = password tidak diubah
        }

        $user->update($data);

        return redirect()->route('users.index')->with('success', 'Pengguna berhasil diperbarui.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return redirect()->route('users.index')->with('error', 'Anda tidak bisa menghapus akun sendiri.');
        }

        // Pengguna yang sudah punya riwayat pesanan tidak dihapus, cukup dinonaktifkan.
        if ($user->orders()->exists()) {
            return redirect()->route('users.index')
                ->with('error', "{$user->name} sudah punya riwayat pesanan, tidak bisa dihapus. Nonaktifkan saja lewat menu Ubah.");
        }

        $user->delete();

        return redirect()->route('users.index')->with('success', 'Pengguna berhasil dihapus.');
    }
}
