@extends('layouts.member')

@section('title', $book->title . ' — Detail Buku')
@section('main_class', 'member-main--narrow')

@section('content')
    {{-- Breadcrumb & Status Kuota --}}
    <div class="catalog-topbar">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('member.books') }}">Katalog</a>
            @if($book->category)
                <span class="breadcrumb__sep" aria-hidden="true">/</span>
                <a href="{{ route('member.books', ['category_id' => $book->category->id]) }}">{{ $book->category->name }}</a>
            @endif
            <span class="breadcrumb__sep" aria-hidden="true">/</span>
            <span>{{ $book->title }}</span>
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

    <article class="card book-detail-card">
        <div class="book-detail-grid">
            {{-- Sampul Buku --}}
            <div class="book-detail__cover">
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

            {{-- Informasi Detail Buku --}}
            <div>
                <div class="book-detail__pills">
                    <span class="book-detail__cat-pill">{{ $book->category->name ?? 'Umum' }}</span>
                    @if($book->stock > 0)
                        <span class="quota-pill quota-pill--ok">Stok Tersedia ({{ $book->stock }} buku)</span>
                    @else
                        <span class="quota-pill quota-pill--full">Stok Habis</span>
                    @endif
                </div>

                <h1 class="book-detail__title">{{ $book->title }}</h1>

                <table class="book-detail-table" aria-label="Spesifikasi buku">
                    <tr>
                        <th>Judul Buku</th>
                        <td><strong>{{ $book->title }}</strong></td>
                    </tr>
                    <tr>
                        <th>Penulis</th>
                        <td>{{ $book->author }}</td>
                    </tr>
                    <tr>
                        <th>Penerbit</th>
                        <td>{{ $book->publisher ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Kategori</th>
                        <td>{{ $book->category->name ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Tahun Terbit</th>
                        <td>{{ $book->publication_year ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>ISBN</th>
                        <td>{{ $book->isbn ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Stok Tersedia</th>
                        <td>
                            <strong class="{{ $book->stock > 0 ? 'value-ok' : 'value-danger' }}">
                                {{ $book->stock }} buku
                            </strong>
                        </td>
                    </tr>
                </table>

                <div class="book-detail__actions">
                    @if($alreadyBooked)
                        <button type="button" class="btn-book-disabled" disabled>
                            ✓ Sudah Anda Booking (Menunggu Pengambilan)
                        </button>
                        <a href="{{ route('member.history', ['status' => 'booked']) }}" class="btn-member-secondary">
                            Lihat di Riwayat
                        </a>
                    @elseif($book->stock > 0)
                        @if($activeBookingsCount < 5)
                            <form action="{{ route('member.books.book', $book->id) }}" method="POST"
                                  data-book-title="{{ $book->title }}"
                                  onsubmit="openMemberBookingModal(event, this)">
                                @csrf
                                <button type="submit" class="btn-primary">Booking Buku Ini</button>
                            </form>
                        @else
                            <button type="button" class="btn-book-disabled" title="Batas kuota 5 buku tercapai" disabled>
                                Kuota Penuh (5 / 5 buku)
                            </button>
                        @endif
                    @else
                        <button type="button" class="btn-book-disabled" disabled>Stok Habis</button>
                    @endif

                    <a href="{{ url()->previous() !== url()->current() && str_contains(url()->previous(), '/katalog') ? url()->previous() : route('member.books') }}"
                       class="btn-member-secondary">
                        ← Kembali ke Katalog
                    </a>
                </div>

                @if($alreadyBorrowed)
                    <p class="book-detail__note">
                        Catatan: Anda saat ini sedang meminjam eksemplar buku ini.
                    </p>
                @endif
            </div>
        </div>

        {{-- Sinopsis Buku --}}
        <section class="book-detail__synopsis" aria-labelledby="synopsisHeading">
            <h2 id="synopsisHeading">Sinopsis Buku</h2>
            @if($book->synopsis)
                <p>{!! nl2br(e($book->synopsis)) !!}</p>
            @else
                <p class="book-detail__synopsis--empty">Belum ada sinopsis untuk buku ini.</p>
            @endif
        </section>
    </article>
@endsection
