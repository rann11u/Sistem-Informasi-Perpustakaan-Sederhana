<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\Member;
use App\Models\User;

class MemberProfileController extends Controller
{
    /**
     * Helper untuk mengambil member yang sedang aktif
     */
    protected function getActiveMember()
    {
        if (Auth::guard('member')->check()) {
            return Auth::guard('member')->user();
        }
        $webUser = Auth::guard('web')->user();
        if ($webUser) {
            return $webUser->member ?? Member::where('email', $webUser->email)->first();
        }
        return null;
    }

    /**
     * Menampilkan halaman profil member
     */
    public function show()
    {
        $member = $this->getActiveMember();
        $user = $member;

        return view('member.profile', compact('user', 'member'));
    }

    /**
     * Memperbarui foto profil, nomor telepon, alamat, nama, dan email
     */
    public function update(Request $request)
    {
        $member = $this->getActiveMember();

        if (! $member) {
            return back()->with('error', 'Data profil tidak ditemukan.');
        }

        $request->validate([
            'name'    => ['required', 'string', 'max:255'],
            'email'   => ['required', 'email', 'max:255', 'unique:members,email,' . $member->id],
        $user   = Auth::user();
        $member = $user->member ?? Member::where('email', $user->email)->firstOrFail();

        $request->validate([
            'name'    => ['required', 'string', 'max:255'],
            'email'   => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'phone'   => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:1000'],
            'photo'   => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ], [
            'name.required'  => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.unique'   => 'Email ini sudah digunakan oleh akun lain.',
            'photo.image'    => 'File harus berupa gambar.',
            'photo.mimes'    => 'Format gambar yang didukung: JPG, PNG, WEBP.',
            'photo.max'      => 'Ukuran foto maksimal 2MB.',
        ]);

        $data = [
            'name'    => $request->name,
            'email'   => $request->email,
            'phone'   => $request->phone,
            'address' => $request->address,
        ];

        // Upload foto baru jika ada
            'photo.mimes'    => 'Format gambar yang diizinkan: jpeg, png, jpg, atau webp.',
            'photo.max'      => 'Ukuran foto maksimal adalah 2MB.',
        ]);

        // Perbarui nama & email di tabel users
        $user->name  = $request->name;
        $user->email = $request->email;
        $user->save();

        // Sinkronkan nama di tabel members jika berbeda
        if ($member->name !== $request->name) {
            $member->name = $request->name;
        }
        // Sinkronkan email di tabel members jika berbeda
        if ($member->email !== $request->email) {
            $member->email = $request->email;
        }

        // Proses unggah foto profil baru
        if ($request->hasFile('photo')) {
            if ($member->photo && Storage::disk('public')->exists($member->photo)) {
                Storage::disk('public')->delete($member->photo);
            }
            $data['photo'] = $request->file('photo')->store('members/photos', 'public');
            $path = $request->file('photo')->store('members', 'public');
            $member->photo = $path;
        }

        $member->update($data);

        return back()->with('success', 'Profil Anda berhasil diperbarui!');
    }
}
