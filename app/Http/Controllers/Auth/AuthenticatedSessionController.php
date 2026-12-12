<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $loginInput = trim($request->input('username'));

        $user = User::where('username', $loginInput)
            ->orWhere('email', $loginInput)
            ->first();

        // Jika user belum terdaftar, arahkan ke halaman/tab register untuk membuat akun
        if (!$user) {
            return redirect()
                ->route('register')
                ->withInput($request->only('username'))
                ->with('buka_register', true)
                ->with('info', 'Akun belum terdaftar. Silakan buat akun terlebih dahulu.');
        }

        // Cek kecocokan password
        if (!Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'username' => 'Username atau password salah.',
            ]);
        }

        // Login manual pakai object user
        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        // Hapus intended URL lama agar selalu masuk ke dashboard role masing-masing
        $request->session()->forget('url.intended');

        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        if ($user->role === 'siswa') {
            return redirect()->route('siswa.dashboard');
        }

        return redirect()->route('dashboard');
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}