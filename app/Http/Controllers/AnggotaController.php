<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AnggotaController extends Controller
{
    public function index()
    {
        $anggota = User::where('role', 'siswa')
            ->orderBy('nama')
            ->paginate(10);

        return view('admin.anggota.index', compact('anggota'));
    }

    public function create()
    {
        return view('admin.anggota.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', 'unique:users,username'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
            'nisn' => ['nullable', 'string', 'max:50'],
            'telepon' => ['nullable', 'string', 'max:20'],
        ]);

        User::create([
            'nama' => $validated['nama'],
            'username' => $validated['username'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'nisn' => $validated['nisn'] ?? null,
            'telepon' => $validated['telepon'] ?? null,
            'role' => 'siswa',
        ]);

        return redirect()
            ->route('admin.anggota.index')
            ->with('success', 'Anggota baru berhasil ditambahkan!');
    }

    public function edit(User $anggota)
    {
        abort_unless($anggota->role === 'siswa', 404);

        return view('admin.anggota.edit', compact('anggota'));
    }

    public function update(Request $request, User $anggota)
    {
        abort_unless($anggota->role === 'siswa', 404);

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', Rule::unique('users', 'username')->ignore($anggota->id)],
            'nisn' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255', Rule::unique('users', 'email')->ignore($anggota->id)],
            'telepon' => ['nullable', 'string', 'max:20'],
        ]);

        $anggota->update([
            'nama' => $validated['nama'],
            'username' => $validated['username'],
            'nisn' => $validated['nisn'] ?? null,
            'email' => $validated['email'] ?? null,
            'telepon' => $validated['telepon'] ?? null,
        ]);

        return redirect()
            ->route('admin.anggota.index')
            ->with('success', 'Data anggota berhasil diperbarui!');
    }

    public function destroy(User $anggota)
    {
        abort_unless($anggota->role === 'siswa', 404);

        $anggota->delete();

        return redirect()
            ->route('admin.anggota.index')
            ->with('success', 'Anggota berhasil dihapus!');
    }
}