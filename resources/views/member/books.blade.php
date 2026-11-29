@extends('layouts.member')

@section('title', 'Katalog Koleksi Buku — Portal Anggota')

@section('content')
    @php
        $activeCategory = request('category_id') ? $categories->find(request('category_id')) : null;
        $hasFilters = request('search') || request('category_id') || request('in_stock');
    @endphp

    {{-- Breadcrumb & Status Kuota --}}
    <div class="catalog-topbar">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('member.books') }}">Katalog</a>
            <span class="breadcrumb__sep" aria-hidden="true">/</span>
            <span>{{ $activeCategory ? $activeCategory->name : 'Semua Koleksi' }}</span>
        </nav>

        <div class="quota-inline">
            <span class="quota-inline__text">
                Kuota Aktif: <strong>{{ $activeBookingsCount }} / 5 buku</strong>
            </span>
            @if($activeBookingsCount >= 5)
                <span class="quota-pill quota-pill--full">Kuota Penuh</span>
            @else
                <span class="quota-pill quota-pill--ok">Sisa {{ 5 - $activeBookingsCount }}</span>
            @endif
        </div>
    </div>

    <div class="catalog-layout">
        {{-- Sidebar Filter Kiri --}}
        <aside class="catalog-sidebar" aria-label="Filter katalog buku">
            <h2 class="sidebar-heading">Filter</h2>

            <div class="filter-section">
                <h3 class="filter-section__title">Kategori</h3>
                <ul class="category-list">
                    <li>
                        <a
                            href="{{ route('member.books', request()->except('category_id', 'page')) }}"
                            class="category-link {{ !request('category_id') ? 'is-active' : '' }}"
                        >
                            <span>Semua Kategori</span>
                        </a>
                    </li>
                    @foreach($categories as $category)
                        <li>
                            <a
                                href="{{ route('member.books', array_merge(request()->except('page'), ['category_id' => $category->id])) }}"
                                class="category-link {{ (string) request('category_id') === (string) $category->id ? 'is-active' : '' }}"
                            >
                                <span>{{ $category->name }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="filter-section">
                <h3 class="filter-section__title">Stok</h3>
                <a
                    href="{{ route('member.books', request('in_stock') ? request()->except('in_stock', 'page') : array_merge(request()->except('page'), ['in_stock' => 1])) }}"
                    class="stock-toggle {{ request('in_stock') ? 'is-on' : '' }}"
                    role="switch"
                    aria-checked="{{ request('in_stock') ? 'true' : 'false' }}"
                >
                    <span class="stock-toggle__track" aria-hidden="true">
                        <span class="stock-toggle__thumb"></span>
                    </span>
                    <span class="stock-toggle__label">Hanya yang tersedia</span>
                </a>
            </div>
        </aside>

        {{-- Area Konten Utama Kanan --}}
        <section class="catalog-content" aria-label="Daftar koleksi buku">
            <div class="catalog-head">
                <div>
                    <h1 class="catalog-title">{{ $activeCategory ? $activeCategory->name : 'Semua Koleksi Buku' }}</h1>
                    <p class="catalog-count">{{ $books->total() }} buku ditemukan</p>
                </div>

                <form action="{{ route('member.books') }}" method="GET" class="sort-form">
                    @if(request('search'))
                        <input type="hidden" name="search" value="{{ request('search') }}">
                    @endif
                    @if(request('category_id'))
                        <input type="hidden" name="category_id" value="{{ request('category_id') }}">
                    @endif
                    @if(request('in_stock'))
                        <input type="hidden" name="in_stock" value="{{ request('in_stock') }}">
                    @endif

                    <label for="sortSelect" class="sort-label">Urutkan</label>
                    <select id="sortSelect" name="sort" class="form-control sort-select" onchange="this.form.submit()">
                        <option value="latest" {{ request('sort', 'latest') === 'latest' ? 'selected' : '' }}>Terbaru</option>
                        <option value="title_asc" {{ request('sort') === 'title_asc' ? 'selected' : '' }}>Judul (A–Z)</option>
                        <option value="stock_desc" {{ request('sort') === 'stock_desc' ? 'selected' : '' }}>Stok Terbanyak</option>
                    </select>
                </form>
            </div>

            {{-- Grid 5 Kolom Kartu Buku --}}
            <div class="book-grid">
                @forelse($books as $book)
                    <article class="book-card">
                        <a href="{{ route('member.books.show', $book->id) }}" class="book-card__link" title="Lihat detail buku {{ $book->title }}">
                            <div class="book-card__top">
                                <div class="book-card__cover">
                                    @if($book->cover_image && \Illuminate\Support\Facades\Storage::disk('public')->exists($book->cover_image))
                                        <img src="{{ asset('storage/' . $book->cover_image) }}" alt="{{ $book->title }}">
                                    @else
                                        <div class="book-cover-fallback">
                                            <span class="book-cover-fallback__cat">{{ $book->category->name ?? 'Umum' }}</span>
                                            <span class="book-cover-fallback__title">{{ $book->title }}</span>
                                            <span class="book-cover-fallback__author">{{ $book->author }}</span>
                                        </div>
                                    @endif
                                </div>

                                <div class="book-card__body">
                                    <div class="book-card__meta-row">
                                        <span class="book-category">{{ $book->category->name ?? 'Umum' }}</span>
                                        @if($book->stock > 0)
                                            <span class="stock-dot stock-dot--ok">Stok {{ $book->stock }}</span>
                                        @else
                                            <span class="stock-dot stock-dot--empty">Habis</span>
                                        @endif
                                    </div>

                                    <div class="book-author">{{ $book->author }}</div>
                                    <h2 class="book-title" title="{{ $book->title }}">{{ $book->title }}</h2>
                                    <div class="book-publisher">{{ $book->publisher ?? '-' }} · {{ $book->publication_year ?? '-' }}</div>
                                </div>
                            </div>
                        </a>

                        <div class="book-card__action">
                            @if($book->stock > 0)
                                @if($activeBookingsCount < 5)
                                    <form action="{{ route('member.books.book', $book->id) }}" method="POST"
                                          data-book-title="{{ $book->title }}"
                                          onsubmit="openMemberBookingModal(event, this)">
                                        @csrf
                                        <button type="submit" class="btn-primary btn-book">Booking</button>
                                    </form>
                                @else
                                    <button type="button" class="btn-book-disabled" title="Batas kuota 5 buku tercapai" disabled>Kuota Penuh</button>
                                @endif
                            @else
                                <button type="button" class="btn-book-disabled" disabled>Stok Habis</button>
                            @endif
                        </div>
                    </article>
                @empty
                    <div class="empty-state">
                        <h3>Buku tidak ditemukan</h3>
                        <p>Silakan coba kata kunci pencarian atau pilih kategori lain.</p>
                    </div>
                @endforelse
            </div>

            {{-- Paginasi --}}
            @if($books->hasPages())
                <div class="pagination-wrapper">
                    {{ $books->links() }}
                </div>
            @endif
        </section>
    </div>
@endsection

@push('scripts')
{{-- Modal Konfirmasi Booking Buku --}}
<div id="memberBookingModal" style="display:none; position:fixed; inset:0; background:rgba(15,23,42,0.55); backdrop-filter:blur(4px); z-index:99999; align-items:center; justify-content:center; padding:16px;">
    <div style="background:#fff; border-radius:16px; max-width:380px; width:100%; padding:28px 24px; text-align:center; box-shadow:0 20px 40px rgba(0,0,0,0.2); animation:modalPop 0.2s ease;">
        <div style="width:54px; height:54px; border-radius:50%; background:#dbeafe; border:4px solid #eff6ff; display:flex; align-items:center; justify-content:center; margin:0 auto 16px;">
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#2563eb" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>
            </svg>
        </div>
        <h3 style="margin:0 0 8px; font-size:17px; font-weight:700; color:#1f2937;">Konfirmasi Booking Buku</h3>
        <p id="memberBookingModalMsg" style="margin:0 0 6px; font-size:14px; color:#374151; line-height:1.5;"></p>
        <p style="font-size:12px; color:#6b7280; margin:0 0 22px;">Batas pengambilan adalah <strong>1 hari (24 jam)</strong> di perpustakaan. Pastikan Anda bisa datang tepat waktu.</p>
        <div style="display:flex; gap:10px;">
            <button onclick="closeMemberBookingModal()" style="flex:1; padding:10px; background:#f3f4f6; border:1px solid #d1d5db; border-radius:8px; font-size:14px; font-weight:600; cursor:pointer; color:#374151;">Batal</button>
            <button id="memberBookingConfirmBtn" onclick="submitMemberBookingForm()" style="flex:1; padding:10px; background:#2563eb; color:#fff; border:none; border-radius:8px; font-size:14px; font-weight:600; cursor:pointer;">Ya, Booking</button>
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
let _memberBookingForm = null;

function openMemberBookingModal(event, bookTitle) {
    event.preventDefault();
    _memberBookingForm = event.target.closest('form');
    document.getElementById('memberBookingModalMsg').textContent =
        'Apakah Anda yakin ingin membooking buku "' + bookTitle + '"?';
    const modal = document.getElementById('memberBookingModal');
    modal.style.display = 'flex';
    document.body.style.overflow = 'hidden';
}

function closeMemberBookingModal() {
    document.getElementById('memberBookingModal').style.display = 'none';
    document.body.style.overflow = '';
    _memberBookingForm = null;
}

function submitMemberBookingForm() {
    if (!_memberBookingForm) return;
    const btn = document.getElementById('memberBookingConfirmBtn');
    btn.disabled = true;
    btn.textContent = 'Memproses...';
    _memberBookingForm.submit();
}

document.getElementById('memberBookingModal').addEventListener('click', function(e) {
    if (e.target === this) closeMemberBookingModal();
});

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeMemberBookingModal();
});
</script>
@endpush
