@extends('layouts.member')

@section('title', 'Riwayat Peminjaman — Portal Anggota')
@section('main_class', 'member-main--narrow')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Riwayat Peminjaman Saya</h1>
            <p class="page-subtitle">Daftar seluruh transaksi peminjaman dan booking buku Anda.</p>
        </div>
    </div>

    {{-- TAB FILTER --}}
    <div class="tabs" role="tablist" aria-label="Filter status peminjaman">
        <a href="{{ route('member.history') }}"
           class="tab {{ !request('status') ? 'tab--active' : '' }}">
            Semua ({{ $countBooked + $countBorrowed + $countReturned }})
        </a>
        <a href="{{ route('member.history', ['status' => 'booked']) }}"
           class="tab {{ request('status') === 'booked' ? 'tab--active-apricot' : '' }}">
            Menunggu / Booking ({{ $countBooked }})
        </a>
        <a href="{{ route('member.history', ['status' => 'borrowed']) }}"
           class="tab {{ request('status') === 'borrowed' ? 'tab--active' : '' }}">
            Sedang Dipinjam ({{ $countBorrowed }})
        </a>
        <a href="{{ route('member.history', ['status' => 'returned']) }}"
           class="tab {{ request('status') === 'returned' ? 'tab--active-success' : '' }}">
            Selesai ({{ $countReturned }})
        </a>
    </div>

    {{-- DAFTAR TRANSAKSI --}}
    @if($borrowings->isEmpty())
        <div class="empty-state">
            <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M20 2H4c-1.1 0-2 .9-2 2v18l4-4h14c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zm0 14H6l-2 2V4h16v12z"/></svg>
            <h3>Belum ada transaksi</h3>
            <p>Anda belum pernah melakukan peminjaman atau booking buku.</p>
        </div>
    @else
        <div class="card-list">
            @foreach($borrowings as $borrowing)
                @php
                    $isOverdue = $borrowing->status === 'borrowed'
                        && $borrowing->due_date
                        && $borrowing->due_date->isPast();
                    $isDeadlineNear = $borrowing->status === 'booked'
                        && $borrowing->pickup_deadline
                        && $borrowing->pickup_deadline->diffInHours(now()) < 3
                        && $borrowing->pickup_deadline->isFuture();
                @endphp

                <article class="txn-card">
                    {{-- Header kartu --}}
                    <div class="txn-header">
                        <div>
                            <span class="txn-id">#TRX-{{ str_pad($borrowing->id, 5, '0', STR_PAD_LEFT) }}</span>
                            @if($isOverdue)
                                <span class="badge badge-overdue">Terlambat</span>
                            @endif
                        </div>
                        <div style="display:flex;align-items:center;gap:10px;">
                            <span class="txn-date">
                                {{ $borrowing->created_at ? $borrowing->created_at->format('d M Y, H:i') : '-' }}
                            </span>
                            @if($borrowing->status === 'booked')
                                <span class="badge badge-booked">Booking Online</span>
                            @elseif($borrowing->status === 'borrowed')
                                <span class="badge badge-borrowed">Sedang Dipinjam</span>
                            @elseif($borrowing->status === 'returned')
                                <span class="badge badge-returned">Selesai</span>
                            @elseif($borrowing->status === 'cancelled')
                                <span class="badge badge-cancelled">Dibatalkan</span>
                            @endif
                        </div>
                    </div>

                    {{-- Daftar Buku --}}
                    <div class="txn-body">
                        <div class="books-list">
                            @foreach($borrowing->details as $detail)
                                <div class="book-row">
                                    {{-- Cover buku --}}
                                    @if($detail->book && $detail->book->cover_image && \Illuminate\Support\Facades\Storage::disk('public')->exists($detail->book->cover_image))
                                        <img class="book-cover" src="{{ asset('storage/' . $detail->book->cover_image) }}" alt="{{ $detail->book->title }}">
                                    @else
                                        <div class="book-cover-placeholder" aria-hidden="true">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
                                        </div>
                                    @endif
                                    <div class="book-info">
                                        <div class="book-title">{{ $detail->book->title ?? 'Judul tidak tersedia' }}</div>
                                        <div class="book-meta--muted">
                                            {{ $detail->book->author ?? '-' }}
                                            @if($detail->book?->category)
                                                — {{ $detail->book->category->name }}
                                            @endif
                                        </div>
                                    </div>
                                    <div class="book-qty">{{ $detail->quantity }} buku</div>
                                </div>
                            @endforeach
                        </div>

                        {{-- Info tanggal/deadline --}}
                        <div class="txn-dates">
                            @if($borrowing->status === 'booked')
                                <div class="txn-date-item">
                                    <label>Waktu Booking</label>
                                    <span class="value">{{ $borrowing->borrow_date ? $borrowing->borrow_date->format('d M Y') : '-' }}</span>
                                </div>
                                <div class="txn-date-item">
                                    <label>Batas Ambil</label>
                                    <span class="value {{ $isDeadlineNear ? 'value-warning' : 'value-warning' }}">
                                        {{ $borrowing->pickup_deadline ? $borrowing->pickup_deadline->format('d M Y, H:i') . ' WIB' : '-' }}
                                    </span>
                                </div>
                            @else
                                <div class="txn-date-item">
                                    <label>Tanggal Pinjam</label>
                                    <span class="value">{{ $borrowing->borrow_date ? $borrowing->borrow_date->format('d M Y') : '-' }}</span>
                                </div>
                                @if($borrowing->status !== 'cancelled')
                                    <div class="txn-date-item">
                                        <label>Jatuh Tempo</label>
                                        <span class="value {{ $isOverdue ? 'value-danger' : '' }}">
                                            {{ $borrowing->due_date ? $borrowing->due_date->format('d M Y') : '-' }}
                                        </span>
                                    </div>
                                @endif
                                @if($borrowing->status === 'returned')
                                    <div class="txn-date-item">
                                        <label>Tanggal Kembali</label>
                                        <span class="value value-ok">{{ $borrowing->return_date ? $borrowing->return_date->format('d M Y') : '-' }}</span>
                                    </div>
                                @endif
                                @if($borrowing->user)
                                    <div class="txn-date-item">
                                        <label>Petugas</label>
                                        <span class="value">{{ $borrowing->user->name }}</span>
                                    </div>
                                @endif
                            @endif
                        </div>

                        {{-- Footer: Tombol Aksi --}}
                        @if(in_array($borrowing->status, ['booked', 'borrowed', 'returned']))
                            <div class="txn-footer" style="display:flex; gap:8px; align-items:center; flex-wrap:wrap; margin-top:12px; padding-top:12px; border-top:1px solid #e5e7eb;">

                                {{-- 1. Batalkan Booking (hanya status booked) --}}
                                @if($borrowing->status === 'booked')
                                    <form action="{{ route('member.history.cancel', $borrowing->id) }}" method="POST" style="margin:0;"
                                          onsubmit="openMemberCancelModal(event, '#TRX-{{ str_pad($borrowing->id, 5, '0', STR_PAD_LEFT) }}')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" style="display:inline-flex; align-items:center; gap:6px; padding:9px 16px; background:#fef2f2; color:#dc2626; border:1px solid #fecaca; border-radius:8px; font-size:13px; font-weight:600; cursor:pointer; transition:background 0.15s;">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
                                            Batalkan Booking
                                        </button>
                                    </form>
                                @endif

                                {{-- 2. Perpanjang (hanya status borrowed) --}}
                                @if($borrowing->status === 'borrowed')
                                    @if($borrowing->extension_requested)
                                        <span style="display:inline-flex; align-items:center; gap:6px; padding:9px 14px; background:#fef9c3; color:#854d0e; border:1px solid #fde68a; border-radius:8px; font-size:12px; font-weight:600;">
                                            ⏳ Menunggu Persetujuan Petugas
                                        </span>
                                    @elseif($borrowing->is_extended)
                                        <span style="display:inline-flex; align-items:center; gap:6px; padding:9px 14px; background:#e0f2fe; color:#0369a1; border-radius:8px; font-size:12px; font-weight:600;">
                                            ✓ Sudah Diperpanjang (+3 Hari)
                                        </span>
                                    @elseif($isOverdue)
                                        <span style="display:inline-flex; align-items:center; gap:6px; padding:9px 14px; background:#fde8e7; color:#a12222; border-radius:8px; font-size:12px; font-weight:600;">
                                            ⚠ Terlambat — Tidak Bisa Perpanjang
                                        </span>
                                    @else
                                        <form action="{{ route('member.history.request-extension', $borrowing->id) }}" method="POST" style="margin:0;"
                                              onsubmit="return confirm('Ajukan permohonan perpanjangan 3 hari ke petugas perpustakaan?\n\nPermohonan akan diproses oleh petugas sebelum berlaku.')">
                                            @csrf
                                            <button type="submit" style="display:inline-flex; align-items:center; gap:6px; padding:9px 16px; background:#eff6ff; color:#2563eb; border:1px solid #bfdbfe; border-radius:8px; font-size:13px; font-weight:600; cursor:pointer;">
                                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M23 4v6h-6"/><path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"/></svg>
                                                Ajukan Perpanjangan
                                            </button>
                                        </form>
                                    @endif
                                @endif

                                {{-- 3. Lihat Invoice (buka tab baru) --}}
                                <a href="{{ route('member.history.invoice', $borrowing->id) }}" target="_blank"
                                   style="display:inline-flex; align-items:center; gap:6px; padding:9px 16px; background:#f9fafb; color:#374151; border:1px solid #e5e7eb; border-radius:8px; font-size:13px; font-weight:600; text-decoration:none; transition:background 0.15s;">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                    Lihat Invoice
                                </a>

                                {{-- 4. Download Invoice (print PDF) --}}
                                <a href="{{ route('member.history.invoice', $borrowing->id) }}?print=1" target="_blank"
                                   style="display:inline-flex; align-items:center; gap:6px; padding:9px 16px; background:#1e40af; color:#fff; border:none; border-radius:8px; font-size:13px; font-weight:600; text-decoration:none; transition:background 0.15s;">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-6-6zm-1 2l5 5h-5V4zm-5 14v-2h8v2H8zm0-4v-2h8v2H8zm0-4V8h3v2H8z"/></svg>
                                    Download Invoice
                                </a>

                            </div>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    @endif
@endsection

@push('scripts')
{{-- Modal Konfirmasi Batalkan Booking --}}
<div id="memberCancelModal" style="display:none; position:fixed; inset:0; background:rgba(15,23,42,0.55); backdrop-filter:blur(4px); z-index:99999; align-items:center; justify-content:center; padding:16px;">
    <div style="background:#fff; border-radius:16px; max-width:380px; width:100%; padding:28px 24px; text-align:center; box-shadow:0 20px 40px rgba(0,0,0,0.2); animation:modalPop 0.2s ease;">
        <div style="width:54px; height:54px; border-radius:50%; background:#fee2e2; border:4px solid #fef2f2; display:flex; align-items:center; justify-content:center; margin:0 auto 16px;">
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#dc2626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/>
            </svg>
        </div>
        <h3 style="margin:0 0 8px; font-size:17px; font-weight:700; color:#1f2937;">Batalkan Booking?</h3>
        <p id="memberCancelModalMsg" style="margin:0 0 6px; font-size:14px; color:#374151; line-height:1.5;"></p>
        <p style="font-size:12px; color:#6b7280; margin:0 0 22px;">Stok buku akan otomatis dikembalikan ke katalog dan Anda dapat melakukan booking ulang kapan saja.</p>
        <div style="display:flex; gap:10px;">
            <button onclick="closeMemberCancelModal()" style="flex:1; padding:10px; background:#f3f4f6; border:1px solid #d1d5db; border-radius:8px; font-size:14px; font-weight:600; cursor:pointer; color:#374151;">Tidak, Tetap Booking</button>
            <button id="memberCancelConfirmBtn" onclick="submitMemberCancelForm()" style="flex:1; padding:10px; background:#dc2626; color:#fff; border:none; border-radius:8px; font-size:14px; font-weight:600; cursor:pointer;">Ya, Batalkan</button>
        </div>
    </div>
</div>
<style>
@keyframes modalPop {
    from { opacity:0; transform:scale(0.92) translateY(-8px); }
    to   { opacity:1; transform:scale(1) translateY(0); }
}
</style>
<script>
let _memberCancelForm = null;

function openMemberCancelModal(event, trxId) {
    event.preventDefault();
    _memberCancelForm = event.target.closest('form');
    document.getElementById('memberCancelModalMsg').textContent =
        'Apakah Anda yakin ingin membatalkan booking ' + trxId + '?';
    const modal = document.getElementById('memberCancelModal');
    modal.style.display = 'flex';
    document.body.style.overflow = 'hidden';
}

function closeMemberCancelModal() {
    document.getElementById('memberCancelModal').style.display = 'none';
    document.body.style.overflow = '';
    _memberCancelForm = null;
}

function submitMemberCancelForm() {
    if (!_memberCancelForm) return;
    const btn = document.getElementById('memberCancelConfirmBtn');
    btn.disabled = true;
    btn.textContent = 'Membatalkan...';
    _memberCancelForm.submit();
}

document.getElementById('memberCancelModal').addEventListener('click', function(e) {
    if (e.target === this) closeMemberCancelModal();
});

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeMemberCancelModal();
});
</script>
@endpush
