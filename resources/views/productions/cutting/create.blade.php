@extends('layouts.app')
@section('title', 'Produksi • Cutting Baru')

@push('head')
    <style>
        .card {
            background: var(--card);
            border: 1px solid var(--line);
            border-radius: 14px
        }

        .mono {
            font-variant-numeric: tabular-nums;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono"
        }

        .help {
            color: var(--muted);
            font-size: .85rem
        }

        .required::after {
            content: '*';
            color: #f87171;
            margin-left: 3px
        }

        .pill {
            border-radius: 999px;
            padding: .18rem .6rem;
            font-size: .75rem;
            border: 1px solid transparent;
            line-height: 1.2
        }

        .pill-sisa {
            background: rgba(59, 130, 246, .12);
            border-color: rgba(59, 130, 246, .28);
            color: #93c5fd
        }

        /* LOT LIST (used by _pick_lot) */
        .lots-container {
            display: grid;
            gap: .75rem;
        }

        .lot-card {
            border: 1px solid var(--line);
            border-radius: 12px;
            background: var(--card);
            padding: .85rem .95rem;
            transition: transform .15s ease, border-color .15s ease;
        }

        .lot-card:active {
            transform: scale(.995);
        }

        .lot-meta .badge {
            border: 1px solid rgba(255, 255, 255, .12);
        }

        @media (min-width: 768px) {
            .lots-container {
                display: flex;
                gap: .75rem;
                overflow-x: auto;
                padding-bottom: .5rem;
                scroll-snap-type: x mandatory;
                -webkit-overflow-scrolling: touch;
            }

            .lots-container::-webkit-scrollbar {
                height: 8px
            }

            .lots-container::-webkit-scrollbar-thumb {
                background: rgba(148, 163, 184, .25);
                border-radius: 999px
            }

            .lot-card {
                scroll-snap-align: start;
                min-width: 280px;
                max-width: 340px;
            }

            .lot-card:hover {
                border-color: rgba(148, 163, 184, .45);
            }
        }

        /* TABLE STICKY */
        .table thead th.sticky {
            position: sticky;
            top: 0;
            background: var(--panel, #0f172a);
            z-index: 2
        }

        /* utilities mobile-only / mobile-hide */
        @media (max-width:640px) {
            .mobile-hide-sm {
                display: none !important;
            }

            .mobile-only-sm {
                display: block !important;
            }
        }

        @media (min-width:641px) {
            .mobile-only-sm {
                display: none !important;
            }
        }

        /* Hasil Cutting: Mobile hanya Item & Qty */
        @media (max-width:640px) {

            .col-uom,
            .col-fabric,
            .col-note,
            .col-actions {
                display: none;
            }

            .lines-table td,
            .lines-table th {
                padding: .5rem .6rem;
            }
        }

        /* Header spacing mobile */
        @media (max-width:640px) {
            .header-wrap {
                padding: .75rem .9rem;
                margin: 0 -.5rem .5rem;
            }

            .header-wrap .icon-badge {
                width: 40px;
                height: 40px;
                border-radius: 12px;
            }

            .header-wrap .crumb {
                margin-top: .1rem;
                font-size: .825rem;
            }

            .header-actions {
                gap: .5rem;
            }
        }

        @media (min-width:641px) {
            .header-wrap {
                padding: 0;
                margin: 0 0 1rem;
            }

            .header-actions {
                gap: .75rem;
            }
        }

        .ac-wrap {
            position: relative;
        }

        /* tetap boleh, tapi panel portal tidak dipakai ini */
        /* Panel portal yang ditempel ke <body> */
        .ac-panel-portal {
            position: fixed;
            /* KUNCI: keluar dari overflow parent */
            background: var(--card);
            border: 1px solid var(--line);
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, .25);
            max-height: 260px;
            overflow: auto;
            z-index: 9999;
            /* KUNCI: di atas table header/modal */
            display: none;
        }

        .ac-item {
            padding: .5rem .65rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: .75rem;
            cursor: pointer;
            border-bottom: 1px solid rgba(255, 255, 255, .06);
            background: transparent;
        }

        .ac-item:last-child {
            border-bottom: 0;
        }

        .ac-item .name {
            font-size: .92rem;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .ac-item .code {
            font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
            font-size: .85rem;
            opacity: .85
        }

        .ac-item .uom {
            font-size: .8rem;
            opacity: .65;
            white-space: nowrap
        }

        .ac-item.active,
        .ac-item:hover {
            background: rgba(148, 163, 184, .10);
        }
    </style>
@endpush

@section('content')
    @php
        $selectedLot = request('lot');
        $mode = $selectedLot ? 'form' : 'pick';
    @endphp

    {{-- HEADER (Modern, with mobile padding) --}}
    <div class="header-wrap d-flex align-items-center justify-content-between mb-2">
        <div class="d-flex align-items-center gap-3">
            {{-- Icon badge --}}
            <div class="icon-badge d-inline-flex align-items-center justify-content-center"
                style="width:42px;height:42px;border-radius:12px;
                background:rgba(59,130,246,.12);border:1px solid rgba(59,130,246,.28);">
                <i class="bi bi-scissors" style="font-size:1.15rem;color:#93c5fd"></i>
            </div>

            <div class="min-w-0">
                {{-- Breadcrumb mini --}}
                <div class="crumb text-truncate" style="color:var(--muted,#94a3b8)">
                    <i class="bi bi-gear-wide-connected me-1"></i>Produksi
                    <span class="mx-1">/</span>
                    <a href="{{ route('cutting.index') }}" class="link-light text-decoration-none">Cutting</a>
                    <span class="mx-1">/</span>
                    <span class="text-white-50">{{ $mode === 'form' ? 'Form' : 'Pilih LOT' }}</span>
                </div>

                {{-- Judul + status pill --}}
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <h1 class="h5 mb-0">Cutting Baru</h1>
                    <span class="badge rounded-pill"
                        style="background:rgba(148,163,184,.10);border:1px solid rgba(148,163,184,.35);color:#e5e7eb;">
                        <i class="bi bi-lightning-charge me-1"></i>Draft
                    </span>
                </div>
            </div>
        </div>

        <div class="header-actions d-flex align-items-center">
            <span class="d-none d-md-inline small" style="color:var(--muted,#94a3b8)">
                <i class="bi bi-slash-square me-1"></i>Tekan <kbd>/</kbd> untuk cari
            </span>
            <a href="{{ route('cutting.index') }}" class="btn btn-outline-light btn-sm">
                <i class="bi bi-arrow-left-short me-1"></i>Kembali
            </a>
        </div>
    </div>
    <div class="mb-3" style="height:1px;background:linear-gradient(90deg,transparent,rgba(255,255,255,.08),transparent)">
    </div>

    {{-- CONTENT --}}
    @if ($mode === 'pick')
        @include('productions.cutting.create._pick_lot', ['lots' => $lots])
    @else
        @include('productions.cutting.create._form', [
            'lots' => $lots,
            'employees' => $employees,
            'items' => $items,
            'selectedLot' => $selectedLot,
        ])
    @endif
@endsection
