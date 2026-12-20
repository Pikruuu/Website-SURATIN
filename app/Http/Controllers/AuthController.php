<?php

namespace App\Http\Controllers;

use App\Models\AktivitasLog;
use App\Models\ArsipSurat;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect(Auth::user()->dashboardRoute());
        }

        $totalArsip = ArsipSurat::count();

        return view('auth.login', [
            'demoMode' => (bool) config('suratin.demo_mode', true),
            'demoAccounts' => config('suratin.demo_accounts', []),
            'totalArsip' => $totalArsip,
        ]);
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'nik' => ['required', 'digits:16'],
            'password' => ['required', 'string'],
        ], [
            'nik.required' => 'NIK wajib diisi.',
            'nik.digits' => 'NIK harus terdiri dari 16 digit angka.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $remember = $request->boolean('remember');

        if (! Auth::attempt(['nik' => $credentials['nik'], 'password' => $credentials['password']], $remember)) {
            return back()
                ->withInput($request->only('nik', 'remember'))
                ->withErrors(['nik' => 'NIK atau kata sandi tidak sesuai.']);
        }

        $request->session()->regenerate();
        $user = Auth::user();

        return redirect()->intended($user->dashboardRoute());
    }

    public function demoLogin(Request $request): RedirectResponse
    {
        abort_unless((bool) config('suratin.demo_mode', false), 403, 'Mode demo tidak aktif.');

        $validated = $request->validate([
            'nik' => ['required', 'digits:16'],
        ]);

        $allowed = array_map('strval', array_keys(config('suratin.demo_accounts', [])));
        abort_unless(in_array((string) $validated['nik'], $allowed, true), 403, 'Akun demo tidak diizinkan.');

        $user = User::where('nik', $validated['nik'])->first();
        if (! $user) {
            return redirect()->route('login')->with('error', 'Akun demo belum tersedia. Jalankan php artisan db:seed.');
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect($user->dashboardRoute());
    }

    public function showRegister(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect(Auth::user()->dashboardRoute());
        }

        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:255'],
            'nik' => ['required', 'digits:16', 'unique:users,nik'],
            'phone' => ['required', 'string', 'min:8', 'max:30'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'address' => ['required', 'string', 'min:5', 'max:500'],
            'password' => ['required', 'confirmed', Password::min(8)],
            'agree_terms' => ['accepted'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.min' => 'Nama lengkap minimal 3 karakter.',
            'nik.required' => 'NIK wajib diisi.',
            'nik.digits' => 'NIK harus terdiri dari 16 digit angka.',
            'nik.unique' => 'NIK sudah terdaftar.',
            'phone.required' => 'No. Handphone wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'address.required' => 'Alamat domisili wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'agree_terms.accepted' => 'Anda harus menyetujui ketentuan layanan.',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'nik' => $validated['nik'],
            'phone' => $validated['phone'],
            'email' => $validated['email'],
            'address' => $validated['address'],
            'role' => User::ROLE_WARGA,
            'password' => Hash::make($validated['password']),
        ]);

        AktivitasLog::record($user, 'Mendaftarkan akun warga baru', null, 'user');

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('warga.dashboard')->with('success', 'Akun warga berhasil dibuat. Selamat datang di SURATIN!');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah keluar dari sistem.');
    }
}
