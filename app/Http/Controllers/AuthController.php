<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    // Menampilkan halaman login
    public function showLogin()
    {
        return view('auth.login');
    }

    // Proses login menggunakan email atau NIP
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'identity' => 'required|string',
            'password' => 'required|string',
            'remember' => 'nullable|boolean',
        ]);

        $identity = trim($credentials['identity']);

        $user = User::where('email', $identity)
            ->orWhere(function ($query) use ($identity) {
                $query->whereNotNull('nip')
                    ->where('nip', $identity);
            })
            ->first();

        if (
            $user &&
            Auth::attempt([
                'email' => $user->email,
                'password' => $credentials['password'],
            ], $request->boolean('remember'))
        ) {
            $request->session()->regenerate();

            if (Auth::user()->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }

            return redirect()->route('pegawai.dashboard');
        }

        return back()
            ->withErrors([
                'identity' => 'Email/NIP atau password salah.',
            ])
            ->onlyInput('identity');
    }

    // Menampilkan halaman registrasi
    public function showRegister()
    {
        return view('auth.register');
    }

    // Proses registrasi pegawai
    public function register(Request $request)
    {
$data = $request->validate([
    'name' => 'required|string|max:255',
    'email' => 'required|email|max:255|unique:users,email',
    'nip' => ['nullable', 'digits:18', 'unique:users,nip'],
    'nrp' => [
        'nullable',
        'string',
        'max:50',
        Rule::unique('users', 'nrp'),
    ],
    'bidang' => ['required', 'string', Rule::in(config('bidang'))],
    'password' => 'required|string|min:8|confirmed',
], [
    'password.min' => 'Password minimal 8 karakter.',
    'password.confirmed' => 'Konfirmasi password tidak sama.',
    'nip.digits' => 'NIP harus terdiri dari 18 angka.',
]);

        User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'nip' => $data['nip'] ?? null,
            'nrp' => $data['nrp'] ?? null,
            'bidang' => $data['bidang'],
            'password' => $data['password'],
        ]);

        return redirect()
            ->route('login')
            ->with('success', 'Registrasi berhasil! Silakan login.');
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}