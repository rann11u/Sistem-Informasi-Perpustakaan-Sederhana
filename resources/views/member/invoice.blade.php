<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bukti Peminjaman #TRX-{{ str_pad($borrowing->id, 5, '0', STR_PAD_LEFT) }} — Perpustakaan</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Wix+Madefor+Display:wght@500;600;700;800&family=Wix+Madefor+Text:wght@400;500;600&family=JetBrains+Mono:wght@500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/auth/tokens.css') }}">
    <style>
        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        :root {
            /* Dusk Color Alignment */
            --inv-primary: var(--color-accent-deep);          /* Deep Indigo/Periwinkle oklch(44% 0.13 274) */
            --inv-primary-hover: oklch(38% 0.14 274);
            --inv-primary-light: var(--color-accent-soft);     /* Soft Periwinkle oklch(91% 0.038 274) */
            --inv-accent: var(--color-accent);                /* Periwinkle oklch(77% 0.10 274) */
            --inv-accent-apricot: var(--color-accent-2);      /* Apricot oklch(83% 0.095 62) */

            --inv-bg-page: var(--color-well);                 /* Warm slate neutral oklch(95.5% 0.008 75) */
            --inv-surface: #ffffff;
            --inv-surface-subtle: var(--color-card);          /* oklch(99.5% 0.003 75) */
            --inv-surface-card: oklch(97% 0.006 75);

            --inv-ink: var(--color-well-ink);                 /* oklch(21% 0.016 268) */
            --inv-ink-muted: var(--color-well-muted);         /* oklch(47% 0.016 265) */
            --inv-ink-subtle: oklch(62% 0.016 265);
            --inv-border: var(--color-well-rule);             /* oklch(87.5% 0.009 75) */
            --inv-border-light: oklch(92% 0.008 75);

            /* Badges & Status (matching Dusk member & admin palette) */
            --inv-booked-bg: oklch(94% 0.045 62);
            --inv-booked-color: oklch(46% 0.13 55);
            --inv-booked-border: oklch(86% 0.07 62);

            --inv-borrowed-bg: var(--color-accent-soft);
            --inv-borrowed-color: var(--color-accent-deep);
            --inv-borrowed-border: oklch(84% 0.06 274);

            --inv-returned-bg: oklch(93% 0.045 152);
            --inv-returned-color: oklch(36% 0.11 152);
            --inv-returned-border: oklch(83% 0.07 152);

            --inv-overdue-bg: oklch(94% 0.045 25);
            --inv-overdue-color: oklch(44% 0.16 25);
            --inv-overdue-border: oklch(85% 0.08 25);

            --inv-cancelled-bg: var(--color-well-2);
            --inv-cancelled-color: var(--color-well-muted);
            --inv-cancelled-border: var(--color-well-rule);

            --font-mono: 'JetBrains Mono', 'SF Mono', Consolas, monospace;
        }

        body {
            font-family: var(--font-body);
            background-color: var(--inv-bg-page);
            color: var(--inv-ink);
            line-height: 1.5;
            -webkit-font-smoothing: antialiased;
        }

        /* ================= TOOLBAR LAYAR (DUSK TOPBAR STYLE) ================= */
        .screen-toolbar {
            position: sticky;
            top: 0;
            z-index: 50;
            background: var(--color-paper-2);
            border-bottom: 1px solid color-mix(in oklab, var(--color-light) 10%, transparent);
            color: var(--color-ink);
            padding: 12px 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
        }

        .toolbar-info {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 0.9rem;
            font-weight: 500;
        }

        .toolbar-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: color-mix(in oklab, var(--color-accent) 18%, transparent);
            border: 1px solid color-mix(in oklab, var(--color-accent) 30%, transparent);
            padding: 4px 12px;
            border-radius: var(--radius-pill);
            font-size: 0.75rem;
            font-weight: 600;
            color: var(--color-accent);
            letter-spacing: 0.02em;
        }

        .toolbar-code {
            font-family: var(--font-mono);
            font-weight: 600;
            color: var(--color-ink);
        }

        .toolbar-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .btn-toolbar {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-family: var(--font-body);
            font-size: 0.84rem;
            font-weight: 600;
            padding: 8px 16px;
            border-radius: var(--radius-inner);
            text-decoration: none;
            cursor: pointer;
            transition: all 0.18s ease;
            border: none;
        }

        .btn-toolbar-back {
            background: color-mix(in oklab, var(--color-light) 8%, transparent);
            color: var(--color-ink-2);
            border: 1px solid color-mix(in oklab, var(--color-light) 16%, transparent);
        }
        .btn-toolbar-back:hover {
            background: color-mix(in oklab, var(--color-light) 16%, transparent);
            color: var(--color-ink);
        }

        .btn-toolbar-print {
            background: var(--color-accent);
            color: var(--color-accent-ink);
            box-shadow: 0 2px 8px color-mix(in oklab, var(--color-accent) 35%, transparent);
        }
        .btn-toolbar-print:hover {
            background: var(--color-accent-hi);
            transform: translateY(-1px);
        }

        /* ================= INVOICE WRAPPER & PAPER ================= */
        .invoice-container {
            max-width: 820px;
            margin: 36px auto 60px;
            padding: 0 20px;
        }

        .invoice-paper {
            background: var(--inv-surface);
            border: 1px solid var(--inv-border);
            border-radius: var(--radius-card);
            padding: 44px 48px;
            box-shadow: 0 10px 30px -10px rgba(0, 0, 0, 0.07);
            position: relative;
        }

        /* Dusk Gradient Accent Top Bar */
        .invoice-paper::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, var(--inv-primary) 0%, var(--inv-accent) 55%, var(--inv-accent-apricot) 100%);
            border-radius: var(--radius-card) var(--radius-card) 0 0;
        }

        /* ================= KOP SURAT (HEADER) ================= */
        .invoice-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            padding-bottom: 26px;
            border-bottom: 1.5px solid var(--inv-border);
            gap: 24px;
        }

        .brand-block {
            display: flex;
            align-items: flex-start;
            gap: 16px;
        }

        .brand-icon-box {
            width: 48px;
            height: 48px;
            background: linear-gradient(135deg, var(--inv-primary) 0%, oklch(52% 0.14 274) 100%);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            flex-shrink: 0;
            box-shadow: 0 4px 12px color-mix(in oklab, var(--inv-primary) 35%, transparent);
        }

        .brand-text h1 {
            font-family: var(--font-display);
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--inv-primary);
            letter-spacing: -0.015em;
            line-height: 1.25;
            margin-bottom: 3px;
        }

        .brand-text .brand-institution {
            font-size: 0.84rem;
            font-weight: 600;
            color: var(--inv-ink);
            margin-bottom: 2px;
        }

        .brand-text .brand-address {
            font-size: 0.75rem;
            color: var(--inv-ink-muted);
            line-height: 1.45;
        }

        .invoice-badge-block {
            text-align: right;
            flex-shrink: 0;
        }

        .doc-type-tag {
            display: inline-block;
            font-family: var(--font-display);
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: var(--inv-primary);
            background: var(--inv-primary-light);
            border: 1px solid oklch(85% 0.06 274);
            padding: 4px 10px;
            border-radius: 6px;
            margin-bottom: 6px;
        }

        .trx-code {
            font-family: var(--font-mono);
            font-size: 1.35rem;
            font-weight: 600;
            color: var(--inv-ink);
            letter-spacing: -0.01em;
            margin-bottom: 4px;
        }

        .print-date {
            font-size: 0.75rem;
            color: var(--inv-ink-muted);
        }

        /* ================= STATUS BANNER ================= */
        @php
            $isOverdue = $borrowing->status === 'borrowed'
                && $borrowing->due_date
                && $borrowing->due_date->isPast();
            $isLateReturn = $borrowing->return_date
                && $borrowing->due_date
                && $borrowing->return_date->isAfter($borrowing->due_date);
        @endphp

        .status-card {
            margin-top: 24px;
            border-radius: var(--radius-inner);
            padding: 14px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            border: 1px solid transparent;
        }

        .status-card-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .status-icon-badge {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .status-card-text .status-label {
            font-family: var(--font-display);
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            margin-bottom: 1px;
        }

        .status-card-text .status-desc {
            font-size: 0.84rem;
            font-weight: 500;
        }

        .status-pill-badge {
            font-family: var(--font-display);
            font-size: 0.75rem;
            font-weight: 700;
            padding: 4px 14px;
            border-radius: var(--radius-pill);
            letter-spacing: 0.02em;
            white-space: nowrap;
        }

        /* Status Variants matching Dusk Theme */
        .status--booked {
            background-color: var(--inv-booked-bg);
            border-color: var(--inv-booked-border);
            color: var(--inv-booked-color);
        }
        .status--booked .status-icon-badge {
            background-color: oklch(89% 0.06 62);
            color: var(--inv-booked-color);
        }
        .status--booked .status-pill-badge {
            background-color: oklch(88% 0.07 62);
            color: var(--inv-booked-color);
        }

        .status--borrowed {
            background-color: var(--inv-borrowed-bg);
            border-color: var(--inv-borrowed-border);
            color: var(--inv-borrowed-color);
        }
        .status--borrowed .status-icon-badge {
            background-color: oklch(86% 0.06 274);
            color: var(--inv-borrowed-color);
        }
        .status--borrowed .status-pill-badge {
            background-color: oklch(84% 0.07 274);
            color: var(--inv-borrowed-color);
        }

        .status--overdue {
            background-color: var(--inv-overdue-bg);
            border-color: var(--inv-overdue-border);
            color: var(--inv-overdue-color);
        }
        .status--overdue .status-icon-badge {
            background-color: oklch(88% 0.07 25);
            color: var(--inv-overdue-color);
        }
        .status--overdue .status-pill-badge {
            background-color: oklch(86% 0.08 25);
            color: var(--inv-overdue-color);
        }

        .status--returned {
            background-color: var(--inv-returned-bg);
            border-color: var(--inv-returned-border);
            color: var(--inv-returned-color);
        }
        .status--returned .status-icon-badge {
            background-color: oklch(87% 0.06 152);
            color: var(--inv-returned-color);
        }
        .status--returned .status-pill-badge {
            background-color: oklch(85% 0.07 152);
            color: var(--inv-returned-color);
        }

        .status--cancelled {
            background-color: var(--inv-cancelled-bg);
            border-color: var(--inv-cancelled-border);
            color: var(--inv-cancelled-color);
        }
        .status--cancelled .status-icon-badge {
            background-color: oklch(88% 0.010 75);
            color: var(--inv-cancelled-color);
        }
        .status--cancelled .status-pill-badge {
            background-color: oklch(87% 0.010 75);
            color: var(--inv-cancelled-color);
        }

        /* ================= 2-COLUMN INFORMATION GRID ================= */
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-top: 24px;
        }

        .info-card {
            background: var(--inv-surface-card);
            border: 1px solid var(--inv-border);
            border-radius: var(--radius-inner);
            padding: 18px 20px;
        }

        .info-card-header {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 14px;
            padding-bottom: 8px;
            border-bottom: 1px solid var(--inv-border);
        }

        .info-card-header h2 {
            font-family: var(--font-display);
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: var(--inv-ink-muted);
        }

        .info-card-header svg {
            color: var(--inv-primary);
        }

        .info-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            font-size: 0.82rem;
            gap: 12px;
        }

        .info-key {
            color: var(--inv-ink-muted);
            flex-shrink: 0;
            font-weight: 500;
        }

        .info-val {
            font-weight: 600;
            color: var(--inv-ink);
            text-align: right;
            word-break: break-word;
        }

        .code-tag {
            font-family: var(--font-mono);
            font-size: 0.78rem;
            background: var(--inv-primary-light);
            border: 1px solid oklch(85% 0.06 274);
            padding: 2px 7px;
            border-radius: 4px;
            color: var(--inv-primary);
        }

        .text-danger { color: #dc2626 !important; }
        .text-warning { color: var(--inv-booked-color) !important; }
        .text-success { color: var(--inv-returned-color) !important; }

        /* ================= TABEL KOLEKSI BUKU ================= */
        .section-books {
            margin-top: 28px;
        }

        .section-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 12px;
        }

        .section-title {
            font-family: var(--font-display);
            font-size: 0.8rem;
            font-weight: 700;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            color: var(--inv-ink-muted);
        }

        .table-responsive {
            border: 1px solid var(--inv-border);
            border-radius: var(--radius-inner);
            overflow: hidden;
        }

        .invoice-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.84rem;
        }

        .invoice-table thead th {
            background-color: var(--inv-primary);
            color: #ffffff;
            font-family: var(--font-display);
            font-size: 0.74rem;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            padding: 11px 16px;
            text-align: left;
        }

        .invoice-table thead th.th-center,
        .invoice-table tbody td.td-center {
            text-align: center;
        }

        .invoice-table tbody tr {
            border-bottom: 1px solid var(--inv-border-light);
            background: var(--inv-surface);
        }

        .invoice-table tbody tr:last-child {
            border-bottom: none;
        }

        .invoice-table tbody td {
            padding: 12px 16px;
            vertical-align: middle;
            color: var(--inv-ink);
        }

        .book-cell {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .book-thumb {
            width: 36px;
            height: 50px;
            border-radius: 5px;
            object-fit: cover;
            border: 1px solid var(--inv-border);
            flex-shrink: 0;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
        }

        .book-thumb-empty {
            width: 36px;
            height: 50px;
            border-radius: 5px;
            background: var(--inv-surface-card);
            border: 1px solid var(--inv-border);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--inv-ink-subtle);
            flex-shrink: 0;
        }

        .book-meta-title {
            font-weight: 600;
            color: var(--inv-ink);
            font-size: 0.86rem;
            line-height: 1.3;
            margin-bottom: 2px;
        }

        .book-meta-author {
            font-size: 0.74rem;
            color: var(--inv-ink-muted);
        }

        .category-pill {
            display: inline-block;
            font-size: 0.72rem;
            font-weight: 500;
            background: var(--inv-primary-light);
            border: 1px solid oklch(86% 0.05 274);
            padding: 2px 8px;
            border-radius: var(--radius-inner);
            color: var(--inv-primary);
        }

        .isbn-code {
            font-family: var(--font-mono);
            font-size: 0.74rem;
            color: var(--inv-ink-muted);
        }

        .qty-badge {
            font-family: var(--font-mono);
            font-weight: 600;
            font-size: 0.84rem;
            color: var(--inv-primary);
        }

        .invoice-table tfoot {
            background-color: var(--inv-surface-card);
            border-top: 2px solid var(--inv-border);
        }

        .invoice-table tfoot td {
            padding: 12px 16px;
            font-family: var(--font-display);
            font-size: 0.85rem;
            font-weight: 700;
            color: var(--inv-ink);
        }

        /* ================= FOOTER: NOTES & TANDA TANGAN ================= */
        .invoice-bottom-grid {
            display: grid;
            grid-template-columns: 1.4fr 1fr;
            gap: 24px;
            margin-top: 28px;
            padding-top: 24px;
            border-top: 1px dashed var(--inv-border);
            align-items: end;
        }

        .notes-card {
            font-size: 0.76rem;
            color: var(--inv-ink-muted);
            line-height: 1.6;
        }

        .notes-title {
            font-family: var(--font-display);
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            color: var(--inv-ink);
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .notes-title svg {
            color: var(--inv-primary);
        }

        .notes-list {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .notes-list li {
            position: relative;
            padding-left: 14px;
        }

        .notes-list li::before {
            content: "—";
            position: absolute;
            left: 0;
            color: var(--inv-accent);
            font-weight: bold;
        }

        .signature-box {
            text-align: center;
        }

        .sig-city-date {
            font-size: 0.76rem;
            color: var(--inv-ink-muted);
            margin-bottom: 8px;
        }

        .sig-line-area {
            border-bottom: 1px solid var(--inv-ink-subtle);
            width: 170px;
            height: 60px;
            margin: 0 auto 6px;
        }

        .sig-name {
            font-family: var(--font-display);
            font-weight: 700;
            font-size: 0.82rem;
            color: var(--inv-ink);
        }

        .sig-title {
            font-size: 0.7rem;
            color: var(--inv-ink-muted);
        }

        /* Bottom copyright bar */
        .invoice-bottom-bar {
            margin-top: 24px;
            padding-top: 14px;
            border-top: 1px solid var(--inv-border-light);
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.7rem;
            color: var(--inv-ink-subtle);
        }

        /* ================= PRINT MEDIA QUERY ================= */
        @media print {
            body {
                background: #ffffff !important;
                color: #000000 !important;
            }

            .screen-toolbar {
                display: none !important;
            }

            .invoice-container {
                max-width: 100% !important;
                margin: 0 !important;
                padding: 0 !important;
            }

            .invoice-paper {
                box-shadow: none !important;
                border: none !important;
                border-radius: 0 !important;
                padding: 16px 20px !important;
            }

            .invoice-paper::before {
                display: none !important;
            }

            .status-card,
            .info-card,
            .table-responsive,
            .invoice-bottom-grid {
                break-inside: avoid;
            }

            * {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
        }

        @media (max-width: 680px) {
            .invoice-paper {
                padding: 24px 18px;
            }

            .invoice-header {
                flex-direction: column;
                gap: 16px;
            }

            .invoice-badge-block {
                text-align: left;
            }

            .info-grid {
                grid-template-columns: 1fr;
            }

            .invoice-bottom-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .signature-box {
                text-align: left;
            }

            .sig-line-area {
                margin: 0 0 6px 0;
            }
        }
    </style>
</head>
<body>

    {{-- TOOLBAR ATAS (Dusk Theme Style) --}}
    <nav class="screen-toolbar" aria-label="Aksi Bukti Pinjam">
        <div class="toolbar-info">
            <span class="toolbar-pill">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
                Bukti Transaksi
            </span>
            <span class="toolbar-code">#TRX-{{ str_pad($borrowing->id, 5, '0', STR_PAD_LEFT) }}</span>
        </div>

        <div class="toolbar-actions">
            @php
                $isMemberUser = auth()->check() && \App\Models\Member::where('user_id', auth()->id())->orWhere('email', auth()->user()->email)->exists();
                $backUrl = url()->previous() !== url()->current()
                    ? url()->previous()
                    : ($isMemberUser
                        ? route('member.history')
                        : route('borrowings.index'));
            @endphp
            <a href="{{ $backUrl }}" class="btn-toolbar btn-toolbar-back">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
                Kembali
            </a>

            <button type="button" onclick="window.print()" class="btn-toolbar btn-toolbar-print">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
                Cetak / Simpan PDF
            </button>
        </div>
    </nav>

    {{-- WRAPPER KERTAS INVOICE --}}
    <main class="invoice-container">
        <article class="invoice-paper">

            {{-- 1. KOP SURAT RESMI --}}
            <header class="invoice-header">
                <div class="brand-block">
                    <div class="brand-icon-box" aria-hidden="true">
                        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
                            <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>
                        </svg>
                    </div>
                    <div class="brand-text">
                        <h1>Sistem Informasi Perpustakaan</h1>
                        <div class="brand-institution">Universitas Singaperbangsa Karawang</div>
                        <div class="brand-address">
                            Fakultas Ilmu Komputer • Pemrograman Web Framework<br>
                            Jl. HS. Ronggowaluyo, Telukjambe Timur, Karawang 41361
                        </div>
                    </div>
                </div>

                <div class="invoice-badge-block">
                    <span class="doc-type-tag">Tanda Terima Peminjaman</span>
                    <div class="trx-code">#TRX-{{ str_pad($borrowing->id, 5, '0', STR_PAD_LEFT) }}</div>
                    <div class="print-date">Dicetak: {{ now()->translatedFormat('d F Y, H:i') }} WIB</div>
                </div>
            </header>

            {{-- 2. STATUS CARD DUSK THEME --}}
            {{-- STATUS BANNER --}}
            @php
                $isOverdue = $borrowing->status === 'borrowed'
                    && $borrowing->due_date
                    && $borrowing->due_date->copy()->startOfDay()->lt(now()->startOfDay());
                $isReturnedLate = $borrowing->isReturnedLate();
                $lateDays = $borrowing->lateReturnDays();
            @endphp
            @if($borrowing->status === 'booked')
                <div class="status-card status--booked">
                    <div class="status-card-left">
                        <div class="status-icon-badge" aria-hidden="true">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                        </div>
                        <div class="status-card-text">
                            <div class="status-label">Status Transaksi</div>
                            <div class="status-desc">Booking Online — Menunggu pengambilan buku di meja sirkulasi perpustakaan</div>
                        </div>
                    </div>
                    <span class="status-pill-badge">Menunggu Pengambilan</span>
                </div>
            @elseif($borrowing->status === 'borrowed')
                @if($isOverdue)
                    <div class="status-card status--overdue">
                        <div class="status-card-left">
                            <div class="status-icon-badge" aria-hidden="true">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                            </div>
                            <div class="status-card-text">
                                <div class="status-label">Perhatian</div>
                                <div class="status-desc">Peminjaman telah melewati batas jatuh tempo pengembalian</div>
                            </div>
                        </div>
                        <span class="status-pill-badge">Terlambat Dikembalikan</span>
                    </div>
                @else
                    <div class="status-card status--borrowed">
                        <div class="status-card-left">
                            <div class="status-icon-badge" aria-hidden="true">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
                            </div>
                            <div class="status-card-text">
                                <div class="status-label">Status Transaksi</div>
                                <div class="status-desc">Koleksi sedang aktif dipinjam oleh anggota perpustakaan</div>
                            </div>
                        </div>
                        <span class="status-pill-badge">Sedang Dipinjam</span>
                    </div>
                @endif
            @elseif($borrowing->status === 'returned')
                @if($isLateReturn)
                    <div class="status-card status--overdue">
                        <div class="status-card-left">
                            <div class="status-icon-badge" aria-hidden="true">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                            </div>
                            <div class="status-card-text">
                                <div class="status-label">Status Transaksi</div>
                                <div class="status-desc">Buku telah dikembalikan (terlambat dari batas tanggal jatuh tempo)</div>
                            </div>
                        </div>
                        <span class="status-pill-badge">Dikembalikan Terlambat</span>
                    </div>
                @else
                    <div class="status-card status--returned">
                        <div class="status-card-left">
                            <div class="status-icon-badge" aria-hidden="true">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                            </div>
                            <div class="status-card-text">
                                <div class="status-label">Status Transaksi</div>
                                <div class="status-desc">Seluruh koleksi telah berhasil dikembalikan ke perpustakaan</div>
                            </div>
                        </div>
                        <span class="status-pill-badge">Selesai / Dikembalikan</span>
                    </div>
                @endif
            @else
                <div class="status-card status--cancelled">
                    <div class="status-card-left">
                        <div class="status-icon-badge" aria-hidden="true">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
                        </div>
                        <div class="status-card-text">
                            <div class="status-label">Status Transaksi</div>
                            <div class="status-desc">Transaksi peminjaman ini telah dibatalkan</div>
                        </div>
                    </div>
                    <span class="status-pill-badge">Dibatalkan</span>
                </div>
            @endif

            {{-- 3. GRID INFORMASI (PEMINJAM & TRANSAKSI) --}}
            <div class="info-grid">
                {{-- Data Peminjam --}}
                <div class="info-card">
                    <div class="info-card-header">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        <h2>Identitas Peminjam</h2>
                    </div>
                    <div class="info-list">
                        <div class="info-row">
                            <span class="info-key">Nama Lengkap</span>
                            <span class="info-val">{{ $member->name ?? $user->name }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-key">Nomor Anggota</span>
                            <span class="info-val code-tag">{{ $member->member_code ?? '-' }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-key">Email</span>
                            <span class="info-val">{{ $member->email ?? $user->email }}</span>
                        </div>
                        @if(!empty($member->phone))
                            <div class="info-row">
                                <span class="info-key">No. Telepon</span>
                                <span class="info-val">{{ $member->phone }}</span>
                            </div>
                        @endif
                        <div class="info-row">
                            <span class="info-key">Alamat</span>
                            <span class="info-val">{{ $member->address ?? '-' }}</span>
                        </div>
                    </div>
                </div>

                {{-- Detail Transaksi --}}
                <div class="info-card">
                    <div class="info-card-header">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                        <h2>Rincian Transaksi</h2>
                    </div>
                    <div class="info-list">
                        @if($borrowing->status === 'booked')
                            <div class="info-row">
                                <span class="info-key">Tanggal Booking</span>
                                <span class="info-val">{{ $borrowing->borrow_date ? $borrowing->borrow_date->translatedFormat('d F Y') : '-' }}</span>
                            </div>
                            <div class="info-row">
                                <span class="info-key">Batas Pengambilan</span>
                                <span class="info-val text-warning">
                                    {{ $borrowing->pickup_deadline ? $borrowing->pickup_deadline->translatedFormat('d F Y, H:i') . ' WIB' : '-' }}
                                </span>
                            </div>
                            <div class="info-row">
                                <span class="info-key">Pelayanan Petugas</span>
                                <span class="info-val" style="color:var(--inv-ink-muted);">Menunggu pengambilan di meja sirkulasi</span>
                            </div>
                        @else
                            <div class="info-row">
                                <span class="info-key">Tanggal Pinjam</span>
                                <span class="info-val">{{ $borrowing->borrow_date ? $borrowing->borrow_date->translatedFormat('d F Y') : '-' }}</span>
                            </div>
                            <div class="info-row">
                                <span class="info-key">Jatuh Tempo</span>
                                <span class="info-val {{ $isOverdue ? 'text-danger' : '' }}">
                                    {{ $borrowing->due_date ? $borrowing->due_date->translatedFormat('d F Y') : '-' }}
                                    @if($isOverdue)
                                        <small style="font-weight:700;">(Terlambat)</small>
                                    @endif
                                </span>
                            </div>
                            @if($borrowing->status === 'returned' || $borrowing->return_date)
                                <div class="info-row">
                                    <span class="info-key">Tanggal Kembali</span>
                                    <span class="info-val {{ $isLateReturn ? 'text-danger' : 'text-success' }}">
                                        {{ $borrowing->return_date ? $borrowing->return_date->translatedFormat('d F Y') : '-' }}
                                        @if($isLateReturn)
                                            <small style="font-weight:700;">(Terlambat)</small>
                                        @endif
                                    </span>
                                </div>
                            @endif
                            <div class="info-row">
                                <span class="info-key">Petugas Pelayan</span>
                                <span class="info-val">{{ $borrowing->user?->name ?? 'Layanan Mandiri / Otomatis' }}</span>
                        @if($borrowing->status === 'returned')
                            <div class="info-item">
                                <div class="label">Tanggal Kembali</div>
                                <div class="value {{ $isReturnedLate ? 'value-danger' : 'value-ok' }}">
                                    {{ $borrowing->return_date ? $borrowing->return_date->format('d M Y') : '-' }}
                                    @if($isReturnedLate)
                                        (Terlambat {{ $lateDays }} hari)
                                    @endif
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- 4. TABEL KOLEKSI BUKU --}}
            <section class="section-books" aria-labelledby="books-table-heading">
                <div class="section-header">
                    <h2 class="section-title" id="books-table-heading">Daftar Buku yang Dipinjam</h2>
                    <span style="font-size:0.75rem; color:var(--inv-ink-muted);">
                        Total {{ $borrowing->details->count() }} judul buku
                    </span>
                </div>

                <div class="table-responsive">
                    <table class="invoice-table">
                        <thead>
                            <tr>
                                <th class="th-center" style="width: 44px;">No</th>
                                <th>Informasi Buku</th>
                                <th>Kategori</th>
                                <th>ISBN</th>
                                <th class="th-center" style="width: 90px;">Jumlah</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($borrowing->details as $index => $detail)
                                <tr>
                                    <td class="td-center" style="color:var(--inv-ink-subtle); font-family:var(--font-mono); font-size:0.75rem;">
                                        {{ $index + 1 }}
                                    </td>
                                    <td>
                                        <div class="book-cell">
                                            @if($detail->book && $detail->book->cover_image && \Illuminate\Support\Facades\Storage::disk('public')->exists($detail->book->cover_image))
                                                <img class="book-thumb" src="{{ asset('storage/' . $detail->book->cover_image) }}" alt="{{ $detail->book->title }}">
                                            @else
                                                <div class="book-thumb-empty" aria-hidden="true">
                                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                        <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
                                                        <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>
                                                    </svg>
                                                </div>
                                            @endif
                                            <div>
                                                <div class="book-meta-title">{{ $detail->book->title ?? 'Judul Buku Tidak Tersedia' }}</div>
                                                <div class="book-meta-author">{{ $detail->book->author ?? 'Penulis tidak tertera' }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="category-pill">{{ $detail->book?->category?->name ?? 'Umum' }}</span>
                                    </td>
                                    <td>
                                        <span class="isbn-code">{{ $detail->book->isbn ?? '-' }}</span>
                                    </td>
                                    <td class="td-center">
                                        <span class="qty-badge">{{ $detail->quantity }} buku</span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="4" style="text-align: right; padding-right: 20px;">
                                    Total Koleksi Dipinjam:
                                </td>
                                <td class="td-center" style="color: var(--inv-primary); font-size: 0.95rem;">
                                    {{ $borrowing->details->sum('quantity') }} buku
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </section>

            {{-- 5. FOOTER: CATATAN RESMI & TANDA TANGAN PETUGAS --}}
            <footer class="invoice-bottom-grid">
                <div class="notes-card">
                    <div class="notes-title">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
                        Ketentuan & Catatan Perpustakaan
                    </div>
                    <ul class="notes-list">
                        <li>Harap membawa bukti peminjaman ini saat mengambil atau mengembalikan buku.</li>
                        <li>Buku wajib dikembalikan tepat waktu sebelum tanggal jatuh tempo berakhir.</li>
                        <li>Keterlambatan pengembalian buku dikenakan denda sesuai peraturan perpustakaan.</li>
                        <li>Peminjam bertanggung jawab penuh atas keutuhan dan kebersihan koleksi buku.</li>
                    </ul>
                </div>

                <div class="signature-box">
                    <div class="sig-city-date">
                        Karawang, {{ now()->translatedFormat('d F Y') }}
                    </div>
                    <div class="sig-line-area"></div>
                    <div class="sig-name">
                        {{ $borrowing->user?->name ?? '( Petugas Perpustakaan )' }}
                    </div>
                    <div class="sig-title">Layanan Sirkulasi & Koleksi</div>
                </div>
            </footer>

            <div class="invoice-bottom-bar">
                <span>Dokumen ini diterbitkan secara otomatis oleh Sistem Informasi Perpustakaan Sederhana.</span>
                <span>ID: #TRX-{{ str_pad($borrowing->id, 5, '0', STR_PAD_LEFT) }}</span>
            </div>

        </article>
    </main>

    <script>
        @if(request()->boolean('download'))
            window.addEventListener('load', () => window.print());
        @endif
    </script>
</body>
</html>
