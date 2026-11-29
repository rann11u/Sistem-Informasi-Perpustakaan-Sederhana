@extends('layouts.app')

@section('title', 'Tambah Anggota')

@section('content')
    <div class="admin-card" style="max-width: 620px; margin: 0 auto;">
        <div class="page-header-action">
            <h2>Tambah Anggota Baru</h2>
            <a href="{{ route('members.index') }}" class="btn-ui btn-ui-secondary">← Kembali</a>
        </div>

        <form id="memberForm" action="{{ route('members.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-field">
                <label>Kode Anggota <span style="color:var(--color-error)">*</span></label>
                <input type="text" id="member_code" name="member_code" value="{{ old('member_code') }}" placeholder="Contoh: MBR-001" required>
                <div id="warning-member_code" style="color:var(--color-error); font-size:12px; font-weight:600; margin-top:5px; display:none;"></div>
            </div>

            <div class="form-field">
                <label>Nama Lengkap <span style="color:var(--color-error)">*</span></label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Masukkan nama lengkap anggota" required>
            </div>

            <div class="form-field">
                <label>Foto Profil</label>
                <input type="file" id="photoInput" name="photo" accept="image/jpeg,image/png,image/jpg,image/webp" onchange="previewProfilePhoto(event)">
                <small>Format: JPG, JPEG, PNG, WEBP (Maks. 2MB)</small>

                <div id="photoPreviewContainer" style="display:none; margin-top:12px; align-items:center; gap:12px;">
                    <img id="photoPreview" src="" alt="Pratinjau Foto" style="width:64px; height:64px; border-radius:50%; object-fit:cover; border:2px solid var(--color-accent);">
                    <span style="font-size:13px; color:var(--color-success); font-weight:600;">✓ Foto siap di-upload</span>
                </div>
            </div>

            <div class="form-field">
                <label>Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="Contoh: anggota@email.com">
                <div id="warning-email" style="color:var(--color-error); font-size:12px; font-weight:600; margin-top:5px; display:none;"></div>
            </div>

            {{-- Password Login Member --}}
            <div class="form-field">
                <label>Password Login <span style="color:var(--color-error)">*</span></label>
                <div style="position:relative;">
                    <input type="password" id="password" name="password"
                           placeholder="Minimal 8 karakter"
                           style="padding-right:44px;"
                           required>
                    <button type="button" onclick="togglePw('password', 'eyeIcon1')"
                            style="position:absolute; right:12px; top:50%; transform:translateY(-50%); background:none; border:none; cursor:pointer; color:var(--color-muted); padding:0; display:flex; align-items:center;">
                        <svg id="eyeIcon1" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>
                        </svg>
                    </button>
                </div>
                @error('password')
                    <div style="color:var(--color-error); font-size:12px; font-weight:600; margin-top:5px;">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-field">
                <label>Konfirmasi Password <span style="color:var(--color-error)">*</span></label>
                <div style="position:relative;">
                    <input type="password" id="password_confirmation" name="password_confirmation"
                           placeholder="Ulangi password di atas"
                           style="padding-right:44px;"
                           required>
                    <button type="button" onclick="togglePw('password_confirmation', 'eyeIcon2')"
                            style="position:absolute; right:12px; top:50%; transform:translateY(-50%); background:none; border:none; cursor:pointer; color:var(--color-muted); padding:0; display:flex; align-items:center;">
                        <svg id="eyeIcon2" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>
                        </svg>
                    </button>
                </div>
                <div id="pwMatchHint" style="font-size:12px; margin-top:5px; display:none;"></div>
                <small style="color:var(--color-muted);">Password digunakan anggota untuk login ke portal perpustakaan.</small>
            </div>

            <div class="form-field">
                <label>Alamat Domisili</label>
                <textarea id="address" name="address" rows="3" placeholder="Masukkan alamat domisili saat ini">{{ old('address') }}</textarea>
                <div id="warning-address" style="color:var(--badge-booked-color); font-size:12px; font-weight:600; margin-top:5px; display:none;"></div>
            </div>

            <div class="form-field">
                <label>Tanggal Bergabung</label>
                <input type="date" name="joined_at" value="{{ old('joined_at', date('Y-m-d')) }}">
            </div>

            <div style="display:flex; align-items:center; gap:12px; margin-top:24px;">
                <button type="submit" id="submitBtn" class="btn-ui btn-ui-primary">Simpan Anggota</button>
                <a href="{{ route('members.index') }}" class="btn-ui btn-ui-secondary">Batal</a>
            </div>
        </form>
    </div>

    <script>
        function previewProfilePhoto(event) {
            const input = event.target;
            const container = document.getElementById('photoPreviewContainer');
            const preview = document.getElementById('photoPreview');

            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    container.style.display = 'flex';
                };
                reader.readAsDataURL(input.files[0]);
            } else {
                container.style.display = 'none';
            }
        }

        function togglePw(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon  = document.getElementById(iconId);
            if (input.type === 'password') {
                input.type = 'text';
                icon.innerHTML = '<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/>';
            } else {
                input.type = 'password';
                icon.innerHTML = '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>';
            }
        }

        // Real-time password match check
        const pwInput    = document.getElementById('password');
        const pwConfirm  = document.getElementById('password_confirmation');
        const pwHint     = document.getElementById('pwMatchHint');

        function checkPwMatch() {
            if (!pwConfirm.value) { pwHint.style.display = 'none'; return; }
            if (pwInput.value === pwConfirm.value) {
                pwHint.style.display = 'block';
                pwHint.style.color   = 'var(--color-success, #16a34a)';
                pwHint.textContent   = '✓ Password cocok';
            } else {
                pwHint.style.display = 'block';
                pwHint.style.color   = 'var(--color-error, #dc2626)';
                pwHint.textContent   = '✗ Password tidak cocok';
            }
        }

        pwInput.addEventListener('input', checkPwMatch);
        pwConfirm.addEventListener('input', checkPwMatch);
    </script>
@endsection
