@extends('layouts.app')

@section('title', 'Catat Peminjaman')

@section('content')
    <div class="admin-card" style="max-width: 680px; margin: 0 auto;">
        <div class="page-header-action">
            <h2>Catat Peminjaman Baru</h2>
            <a href="{{ route('borrowings.index') }}" class="btn-ui btn-ui-secondary">← Kembali</a>
        </div>

        <form action="{{ route('borrowings.store') }}" method="POST" id="borrowingForm">
            @csrf

            {{-- 1. PILIH ANGGOTA --}}
            <div class="form-field">
                <label for="memberSearchInput">
                    Pilih Anggota <span style="color:var(--color-error)">*</span>
                </label>

                {{-- Hidden input nilai yang dikirim ke controller --}}
                <input type="hidden" name="member_id" id="member_id" value="{{ old('member_id') }}" required>

                {{-- Input pencarian / pengetikan anggota --}}
                <div class="search-picker-box">
                    <div class="search-picker-input-wrap">
                        <svg class="search-picker-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="11" cy="11" r="8"></circle>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                        </svg>
                        <input
                            type="text"
                            id="memberSearchInput"
                            class="search-picker-input"
                            placeholder="Ketik Nama, ID/Kode Anggota (contoh: M-001 / Budi)..."
                            autocomplete="off"
                        >
                        <button type="button" class="search-picker-clear" id="memberClearBtn" title="Reset pilihan" style="display:none;">&times;</button>
                    </div>

                    {{-- Badges / Status pilihan terpilih --}}
                    <div id="memberSelectedBadge" class="search-picker-badge" style="display:none;">
                        <span class="badge-tag">Terpilih:</span>
                        <strong id="memberSelectedName" class="badge-title"></strong>
                        <span id="memberSelectedCode" class="badge-sub"></span>
                    </div>

                    {{-- Dropdown Rekomendasi Hasil Pencarian --}}
                    <div id="memberDropdown" class="search-picker-dropdown" style="display:none;">
                        <div class="dropdown-header">Pilih dari rekomendasi berikut:</div>
                        <div class="dropdown-list" id="memberList"></div>
                    </div>
                </div>
                <small style="color:var(--color-muted); display:block; margin-top:4px;">
                    Cari berdasarkan <strong>Nama Lengkap</strong> atau <strong>Kode Anggota / ID</strong>.
                </small>
            </div>

            {{-- 2. PILIH BUKU --}}
            <div class="form-field">
                <label for="bookSearchInput">
                    Pilih Buku <span style="color:var(--color-error)">*</span>
                </label>

                {{-- Hidden input nilai buku yang dikirim ke controller --}}
                <input type="hidden" name="book_id" id="book_id" value="{{ old('book_id') }}" required>

                {{-- Input pencarian / pengetikan buku --}}
                <div class="search-picker-box">
                    <div class="search-picker-input-wrap">
                        <svg class="search-picker-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
                            <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>
                        </svg>
                        <input
                            type="text"
                            id="bookSearchInput"
                            class="search-picker-input"
                            placeholder="Ketik Judul Buku, ISBN, atau ID Buku..."
                            autocomplete="off"
                        >
                        <button type="button" class="search-picker-clear" id="bookClearBtn" title="Reset pilihan" style="display:none;">&times;</button>
                    </div>

                    {{-- Badges / Status buku terpilih --}}
                    <div id="bookSelectedBadge" class="search-picker-badge" style="display:none;">
                        <span class="badge-tag">Terpilih:</span>
                        <strong id="bookSelectedTitle" class="badge-title"></strong>
                        <span id="bookSelectedMeta" class="badge-sub"></span>
                    </div>

                    {{-- Dropdown Rekomendasi Hasil Pencarian Buku --}}
                    <div id="bookDropdown" class="search-picker-dropdown" style="display:none;">
                        <div class="dropdown-header">Pilih dari rekomendasi berikut:</div>
                        <div class="dropdown-list" id="bookList"></div>
                    </div>
                </div>
                <small style="color:var(--color-muted); display:block; margin-top:4px;">
                    Cari berdasarkan <strong>Judul Buku</strong>, nomor <strong>ISBN</strong>, atau <strong>ID Buku</strong>.
                </small>
            </div>

            {{-- 3. JUMLAH EKSEMPLAR --}}
            <div class="form-field">
                <label>Jumlah Buku <span style="color:var(--color-error)">*</span></label>
                <input type="number" name="quantity" id="quantity" value="{{ old('quantity', 1) }}" min="1" required>
            </div>

            {{-- 4. TANGGAL PINJAM --}}
            <div class="form-field">
                <label>Tanggal Pinjam <span style="color:var(--color-error)">*</span></label>
                <input type="date" id="borrow_date" name="borrow_date" value="{{ old('borrow_date', date('Y-m-d')) }}" required>
            </div>

            {{-- 5. JATUH TEMPO --}}
            <div class="form-field">
                <label>Jatuh Tempo (Otomatis 1 Minggu)</label>
                <input type="date" id="due_date" name="due_date" value="{{ old('due_date', date('Y-m-d', strtotime('+7 days'))) }}" style="opacity:0.85; cursor:not-allowed;" readonly>
                <small style="color:var(--color-muted);">*Jatuh tempo otomatis dihitung 7 hari ke depan dari tanggal pinjam.</small>
            </div>

            <div style="display:flex; align-items:center; gap:12px; margin-top:24px;">
                <button type="submit" class="btn-ui btn-ui-primary">Simpan Transaksi</button>
                <a href="{{ route('borrowings.index') }}" class="btn-ui btn-ui-secondary">Batal</a>
            </div>
        </form>
    </div>

    {{-- Data Members & Books untuk Client-side Searchable Picker --}}
    <script>
        const membersData = [
            @foreach ($members as $m)
            {
                id: {{ $m->id }},
                code: @json($m->member_code ?? ('ID-' . $m->id)),
                name: @json($m->name),
                email: @json($m->email ?? '')
            },
            @endforeach
        ];

        const booksData = [
            @foreach ($books as $b)
            {
                id: {{ $b->id }},
                title: @json($b->title),
                isbn: @json($b->isbn ?? '-'),
                stock: {{ $b->stock }},
                author: @json($b->author ?? '')
            },
            @endforeach
        ];

        // --- Logika Picker Anggota ---
        const memberIdInput = document.getElementById('member_id');
        const memberSearchInput = document.getElementById('memberSearchInput');
        const memberDropdown = document.getElementById('memberDropdown');
        const memberList = document.getElementById('memberList');
        const memberClearBtn = document.getElementById('memberClearBtn');
        const memberSelectedBadge = document.getElementById('memberSelectedBadge');
        const memberSelectedName = document.getElementById('memberSelectedName');
        const memberSelectedCode = document.getElementById('memberSelectedCode');

        function renderMembers(query = '') {
            const q = query.trim().toLowerCase();
            const filtered = membersData.filter(m => {
                if (!q) return true;
                return m.name.toLowerCase().includes(q) ||
                       m.code.toLowerCase().includes(q) ||
                       String(m.id).includes(q) ||
                       m.email.toLowerCase().includes(q);
            });

            memberList.innerHTML = '';
            if (filtered.length === 0) {
                memberList.innerHTML = '<div class="dropdown-item-empty">Anggota tidak ditemukan. Periksa kata kunci nama atau kode ID.</div>';
                memberDropdown.style.display = 'block';
                return;
            }

            filtered.slice(0, 15).forEach(m => {
                const item = document.createElement('div');
                item.className = 'dropdown-item' + (String(memberIdInput.value) === String(m.id) ? ' selected' : '');
                item.innerHTML = `
                    <div class="item-title">${escapeHtml(m.name)}</div>
                    <div class="item-meta">
                        <span class="pill-code">${escapeHtml(m.code)}</span>
                        ${m.email ? `<span>• ${escapeHtml(m.email)}</span>` : ''}
                    </div>
                `;
                item.addEventListener('click', () => {
                    selectMember(m);
                });
                memberList.appendChild(item);
            });

            memberDropdown.style.display = 'block';
        }

        function selectMember(m) {
            memberIdInput.value = m.id;
            memberSearchInput.value = `${m.name} (${m.code})`;
            memberSelectedName.textContent = m.name;
            memberSelectedCode.textContent = `[${m.code}]`;
            memberSelectedBadge.style.display = 'flex';
            memberClearBtn.style.display = 'inline-flex';
            memberDropdown.style.display = 'none';
        }

        function clearMember() {
            memberIdInput.value = '';
            memberSearchInput.value = '';
            memberSelectedBadge.style.display = 'none';
            memberClearBtn.style.display = 'none';
            memberDropdown.style.display = 'none';
            memberSearchInput.focus();
        }

        memberSearchInput.addEventListener('focus', () => {
            renderMembers(memberSearchInput.value);
        });

        memberSearchInput.addEventListener('input', (e) => {
            memberClearBtn.style.display = e.target.value ? 'inline-flex' : 'none';
            // Jika user mengetik, hapus status id terpilih sampai memilih rekomendasi atau menemukan kecocokan pasti
            if (memberIdInput.value) {
                const cur = membersData.find(m => String(m.id) === String(memberIdInput.value));
                if (!cur || e.target.value !== `${cur.name} (${cur.code})`) {
                    memberIdInput.value = '';
                    memberSelectedBadge.style.display = 'none';
                }
            }
            renderMembers(e.target.value);
        });

        memberClearBtn.addEventListener('click', clearMember);

        // --- Logika Picker Buku ---
        const bookIdInput = document.getElementById('book_id');
        const bookSearchInput = document.getElementById('bookSearchInput');
        const bookDropdown = document.getElementById('bookDropdown');
        const bookList = document.getElementById('bookList');
        const bookClearBtn = document.getElementById('bookClearBtn');
        const bookSelectedBadge = document.getElementById('bookSelectedBadge');
        const bookSelectedTitle = document.getElementById('bookSelectedTitle');
        const bookSelectedMeta = document.getElementById('bookSelectedMeta');

        function renderBooks(query = '') {
            const q = query.trim().toLowerCase();
            const filtered = booksData.filter(b => {
                if (!q) return true;
                return b.title.toLowerCase().includes(q) ||
                       (b.isbn && b.isbn.toLowerCase().includes(q)) ||
                       String(b.id) === q ||
                       (b.author && b.author.toLowerCase().includes(q));
            });

            bookList.innerHTML = '';
            if (filtered.length === 0) {
                bookList.innerHTML = '<div class="dropdown-item-empty">Buku tidak ditemukan. Coba cari judul, ISBN, atau ID buku.</div>';
                bookDropdown.style.display = 'block';
                return;
            }

            filtered.slice(0, 15).forEach(b => {
                const item = document.createElement('div');
                item.className = 'dropdown-item' + (String(bookIdInput.value) === String(b.id) ? ' selected' : '');
                item.innerHTML = `
                    <div class="item-title">${escapeHtml(b.title)}</div>
                    <div class="item-meta">
                        <span class="pill-code">ID: ${b.id}</span>
                        ${b.isbn && b.isbn !== '-' ? `<span class="pill-isbn">ISBN: ${escapeHtml(b.isbn)}</span>` : ''}
                        <span class="stock-tag">Stok: ${b.stock}</span>
                    </div>
                `;
                item.addEventListener('click', () => {
                    selectBook(b);
                });
                bookList.appendChild(item);
            });

            bookDropdown.style.display = 'block';
        }

        function selectBook(b) {
            bookIdInput.value = b.id;
            bookSearchInput.value = b.title;
            bookSelectedTitle.textContent = b.title;
            bookSelectedMeta.textContent = `(ID: ${b.id}${b.isbn && b.isbn !== '-' ? ' | ISBN: ' + b.isbn : ''} | Stok: ${b.stock})`;
            bookSelectedBadge.style.display = 'flex';
            bookClearBtn.style.display = 'inline-flex';
            bookDropdown.style.display = 'none';

            // Batasi input kuantiti agar tidak melampaui stok
            const qtyInput = document.getElementById('quantity');
            qtyInput.max = b.stock;
            if (parseInt(qtyInput.value) > b.stock) {
                qtyInput.value = b.stock;
            }
        }

        function clearBook() {
            bookIdInput.value = '';
            bookSearchInput.value = '';
            bookSelectedBadge.style.display = 'none';
            bookClearBtn.style.display = 'none';
            bookDropdown.style.display = 'none';
            const qtyInput = document.getElementById('quantity');
            qtyInput.removeAttribute('max');
            bookSearchInput.focus();
        }

        bookSearchInput.addEventListener('focus', () => {
            renderBooks(bookSearchInput.value);
        });

        bookSearchInput.addEventListener('input', (e) => {
            bookClearBtn.style.display = e.target.value ? 'inline-flex' : 'none';
            if (bookIdInput.value) {
                const cur = booksData.find(b => String(b.id) === String(bookIdInput.value));
                if (!cur || e.target.value !== cur.title) {
                    bookIdInput.value = '';
                    bookSelectedBadge.style.display = 'none';
                }
            }
            renderBooks(e.target.value);
        });

        bookClearBtn.addEventListener('click', clearBook);

        // Tutup dropdown saat klik di luar
        document.addEventListener('click', (e) => {
            if (!e.target.closest('.search-picker-box')) {
                memberDropdown.style.display = 'none';
                bookDropdown.style.display = 'none';
            }
        });

        // Inisialisasi jika ada old values (misal pas submit gagal validasi)
        const oldMemberId = "{{ old('member_id') }}";
        if (oldMemberId) {
            const m = membersData.find(x => String(x.id) === String(oldMemberId));
            if (m) selectMember(m);
        }

        const oldBookId = "{{ old('book_id') }}";
        if (oldBookId) {
            const b = booksData.find(x => String(x.id) === String(oldBookId));
            if (b) selectBook(b);
        }

        // Hitung otomatis jatuh tempo +7 hari
        document.getElementById('borrow_date').addEventListener('change', function() {
            if (this.value) {
                const borrowDate = new Date(this.value);
                borrowDate.setDate(borrowDate.getDate() + 7);
                const yyyy = borrowDate.getFullYear();
                const mm = String(borrowDate.getMonth() + 1).padStart(2, '0');
                const dd = String(borrowDate.getDate()).padStart(2, '0');
                document.getElementById('due_date').value = `${yyyy}-${mm}-${dd}`;
            }
        });

        // Validasi sebelum submit form
        document.getElementById('borrowingForm').addEventListener('submit', function(e) {
            if (!memberIdInput.value) {
                e.preventDefault();
                alert('Silakan pilih anggota dari rekomendasi yang tersedia.');
                memberSearchInput.focus();
                return false;
            }
            if (!bookIdInput.value) {
                e.preventDefault();
                alert('Silakan pilih buku dari rekomendasi yang tersedia.');
                bookSearchInput.focus();
                return false;
            }
        });

        function escapeHtml(str) {
            if (!str) return '';
            return String(str)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }
    </script>

    {{-- Styling Khusus Search Picker Component (auto light/dark via admin CSS vars) --}}
    <style>
        .search-picker-box {
            position: relative;
            width: 100%;
        }
        .search-picker-input-wrap {
            position: relative;
            display: flex;
            align-items: center;
        }
        .search-picker-icon {
            position: absolute;
            left: 12px;
            width: 18px;
            height: 18px;
            color: var(--color-muted);
            pointer-events: none;
        }
        .search-picker-input {
            width: 100%;
            padding: 10px 38px 10px 38px !important;
            font-size: 0.9rem;
            background-color: var(--input-bg);
            border: 1px solid var(--input-border);
            border-radius: var(--radius-inner, 8px);
            color: var(--color-ink);
            font-family: var(--font-body);
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }
        .search-picker-input:focus {
            border-color: var(--color-accent);
            outline: none;
            box-shadow: 0 0 0 3px color-mix(in oklab, var(--color-accent) 25%, transparent);
        }
        .search-picker-clear {
            position: absolute;
            right: 10px;
            background: none;
            border: none;
            color: var(--color-muted);
            font-size: 1.3rem;
            line-height: 1;
            cursor: pointer;
            padding: 2px 6px;
            border-radius: 4px;
            transition: background-color 0.12s;
        }
        .search-picker-clear:hover {
            color: var(--color-ink);
            background-color: var(--table-row-hover);
        }
        .search-picker-badge {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-top: 8px;
            padding: 6px 12px;
            background-color: var(--nav-link-active-bg);
            border: 1px solid color-mix(in oklab, var(--color-accent) 35%, transparent);
            border-radius: 6px;
            font-size: 0.85rem;
        }
        .search-picker-badge .badge-tag {
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.72rem;
            color: var(--nav-link-active-color);
        }
        .search-picker-badge .badge-title {
            color: var(--color-ink);
            font-weight: 600;
        }
        .search-picker-badge .badge-sub {
            color: var(--color-muted);
            font-size: 0.8rem;
        }
        .search-picker-dropdown {
            position: absolute;
            top: calc(100% + 4px);
            left: 0;
            right: 0;
            z-index: 999;
            background-color: var(--card-bg);
            border: 1px solid var(--card-border);
            border-radius: var(--radius-inner, 8px);
            box-shadow: 0 8px 24px -4px rgba(0, 0, 0, 0.18), 0 2px 8px -2px rgba(0, 0, 0, 0.1);
            max-height: 280px;
            overflow-y: auto;
        }
        .search-picker-dropdown .dropdown-header {
            padding: 7px 12px;
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--color-muted);
            background-color: var(--table-head-bg);
            border-bottom: 1px solid var(--table-border);
            font-weight: 700;
        }
        .dropdown-item {
            padding: 10px 14px;
            cursor: pointer;
            border-bottom: 1px solid var(--table-border);
            transition: background-color 0.12s ease;
        }
        .dropdown-item:last-child {
            border-bottom: none;
        }
        .dropdown-item:hover {
            background-color: var(--nav-link-active-bg);
        }
        .dropdown-item.selected {
            background-color: var(--nav-link-active-bg);
            border-left: 3px solid var(--nav-link-active-color);
        }
        .dropdown-item .item-title {
            font-size: 0.88rem;
            font-weight: 600;
            color: var(--color-ink);
            margin-bottom: 4px;
        }
        .dropdown-item .item-meta {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 0.76rem;
            color: var(--color-muted);
        }
        .dropdown-item .pill-code {
            padding: 2px 7px;
            background-color: var(--nav-link-active-bg);
            color: var(--nav-link-active-color);
            border: 1px solid color-mix(in oklab, var(--color-accent) 30%, transparent);
            border-radius: 4px;
            font-family: monospace;
            font-weight: 700;
            font-size: 0.75rem;
        }
        .dropdown-item .pill-isbn {
            padding: 2px 7px;
            background-color: var(--badge-booked-bg);
            color: var(--badge-booked-color);
            border-radius: 4px;
            font-family: monospace;
            font-size: 0.75rem;
        }
        .dropdown-item .stock-tag {
            font-weight: 700;
            color: var(--badge-returned-color);
            background-color: var(--badge-returned-bg);
            padding: 2px 7px;
            border-radius: 4px;
            font-size: 0.75rem;
        }
        .dropdown-item-empty {
            padding: 16px 14px;
            text-align: center;
            font-size: 0.84rem;
            color: var(--color-muted);
        }
    </style>
@endsection
