<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use App\Models\User;
use App\Models\Member;

class AuthController extends Controller
{
    /**
     * Menampilkan form login
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Memproses login & membedakan arah redirect:
     * 1. Cek di guard 'member' (tabel members) -> jika cocok, login sebagai member
     * 2. Cek di guard 'web' (tabel users) -> jika cocok, periksa role (admin / petugas)
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ], [
            'email.required'    => 'Email wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $remember = $request->boolean('remember');

        // 1. Coba login sebagai Member (tabel members)
        if (Auth::guard('member')->attempt($credentials, $remember)) {
            $request->session()->regenerate();
            $member = Auth::guard('member')->user();
            return redirect()->route('member.books')->with('success', 'Selamat datang, ' . $member->name . '!');
        }

        // 2. Coba login sebagai Petugas / Admin (tabel users)
        if (Auth::guard('web')->attempt($credentials, $remember)) {
            $request->session()->regenerate();
            $user = Auth::guard('web')->user();

            if (in_array($user->role, ['admin', 'petugas'])) {
                return redirect()->intended(route('dashboard'))->with('success', 'Selamat datang kembali, ' . $user->name . '!');
            }

            return redirect()->intended(route('dashboard'));
        }

        return back()->withErrors([
            'loginError' => 'Email atau password yang Anda masukkan salah.',
        ])->onlyInput('email');
    }

    /**
     * Menampilkan form registrasi khusus member
     */
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    /**
     * Memproses registrasi member:
     * Murni hanya menyimpan data ke tabel 'members' (tanpa menyentuh tabel 'users')
     */
    public function register(Request $request)
    {
        // 1. Validasi input (email unik di tabel members dan users agar tidak bentrok)
        $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'email', 'max:255', 'unique:members,email', 'unique:users,email'],
            'phone'    => ['nullable', 'string', 'max:20'],
            'address'  => ['nullable', 'string', 'max:1000'],
            'password' => [
                'required',
                'string',
                'confirmed',
                Password::min(8)
                    ->mixedCase()   // wajib ada huruf besar & kecil
                    ->letters()     // wajib ada huruf
                    ->numbers()     // wajib ada angka
                    ->symbols(),    // wajib ada simbol (@$!%*#?&)
            ],
        ], [
            'name.required'      => 'Nama lengkap wajib diisi.',
            'email.required'     => 'Email wajib diisi.',
            'email.unique'       => 'Email ini sudah terdaftar. Silakan gunakan email lain.',
            'password.required'  => 'Password wajib diisi.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        // 2. Pembuatan Kode Anggota Otomatis (Format: MBR-YYYYMM-001)
        $prefix = 'MBR-' . date('Ym') . '-';
        $lastMember = Member::where('member_code', 'like', $prefix . '%')
                            ->orderBy('member_code', 'desc')
                            ->first();

        if ($lastMember) {
            $lastNumber = (int) substr($lastMember->member_code, -3);
            $newNumber = str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT);
        } else {
            $newNumber = '001';
        }
        $memberCode = $prefix . $newNumber;

        // 3. Simpan data murni HANYA ke tabel members
        $member = Member::create([
            'user_id'     => null,
            'member_code' => $memberCode,
            'name'        => $request->name,
            'email'       => $request->email,
            'password'    => Hash::make($request->password),
            'phone'       => $request->phone,
            'address'     => $request->address,
            'joined_at'   => now()->toDateString(),
        ]);

        // 4. Auto-login member menggunakan guard 'member' dan arahkan ke katalog buku
        Auth::guard('member')->login($member);
        $request->session()->regenerate();

        return redirect()->route('member.books')->with('success', "Pendaftaran berhasil! Kode Anggota Anda: {$memberCode}");
    }

    /**
     * Logout untuk semua guard (member & web)
     */
    public function logout(Request $request)
    {
        if (Auth::guard('member')->check()) {
            Auth::guard('member')->logout();
        }

        if (Auth::guard('web')->check()) {
            Auth::guard('web')->logout();
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah berhasil keluar.');
    }
}
