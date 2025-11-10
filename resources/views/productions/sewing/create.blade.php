@extends('layouts.app')
@section('title', 'Produksi • Jahit • Transfer Baru')

@push('head')
    <style>
        /* === SAMAKAN DENGAN CUTTING === */
        .card {
            background: var(--card);
            border: 1px solid var(--line);
            border-radius: 14px;
            transition: border-color .15s, transform .15s
        }

        .card:hover {
            border-color: rgba(148, 163, 184, .35)
        }

        .mono {
            font-variant-numeric: tabular-nums;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono"
        }

        .lots-help {
            color: var(--muted);
            font-size: .85rem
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

        .lots-container {
            display: grid;
            gap: .75rem
        }

        .lot-card {
            border: 1px solid var(--line);
            border-radius: 12px;
            background: var(--card);
            padding: .85rem .95rem;
            transition: transform .15s, border-color .15s
        }

        .lot-card:hover {
            border-color: rgba(148, 163, 184, .45)
        }

        .lot-card:active {
            transform: scale(.995)
        }

        .lot-headline {
            font-weight: 600;
            margin-bottom: .35rem
        }

        .icon-badge {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: rgba(59, 130, 246, .12);
            border: 1px solid rgba(59, 130, 246, .28);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #93c5fd
        }

        .table thead th.sticky {
            position: sticky;
            top: 0;
            background: var(--panel, #0f172a);
            z-index: 2;
            box-shadow: 0 1px 0 0 var(--line, rgba(255, 255, 255, .08)) inset
        }

        @media (min-width:768px) {
            .lots-container {
                display: flex;
                gap: .75rem;
                overflow-x: auto;
                padding-bottom: .5rem;
                scroll-snap-type: x mandatory;
                -webkit-overflow-scrolling: touch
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
                max-width: 340px
            }
        }

        @media (max-width:640px) {
            .mobile-only-sm {
                display: block !important
            }

            .mobile-hide-sm {
                display: none !important
            }

            .header-wrap {
                padding: .75rem .9rem;
                margin: 0 -.5rem .5rem
            }

            .header-wrap .crumb {
                margin-top: .1rem;
                font-size: .825rem
            }

            .header-actions {
                gap: .5rem
            }
        }

        @media (min-width:641px) {
            .mobile-only-sm {
                display: none !important
            }

            .header-wrap {
                padding: 0;
                margin: 0 0 1rem
            }

            .header-actions {
                gap: .75rem
            }
        }

        .group-toggle {
            background: rgba(59, 130, 246, .10);
            border: 1px solid rgba(59, 130, 246, .25);
            border-radius: 12px;
            padding: .65rem .9rem
        }
    </style>
@endpush

@section('content')
    @php
        $selectedBundle = $selectedBundle ?? request('bundle');
        $mode = $selectedBundle ? 'form' : 'pick';
    @endphp

    {{-- HEADER (mirip Cutting) --}}
    <div class="header-wrap d-flex align-items-center justify-content-between mb-2">
        <div class="d-flex align-items-center gap-3">
            <div class="icon-badge"><i class="bi bi-threads" style="font-size:1.15rem"></i></div>
            <div class="min-w-0">
                <div class="crumb" style="color:var(--muted,#94a3b8)">
                    <i class="bi bi-gear-wide-connected me-1"></i>Produksi
                    <span class="mx-1">/</span>
                    <a href="{{ route('production.sewing.index') }}" class="link-light text-decoration-none">Jahit</a>
                    <span class="mx-1">/</span>
                    <span class="text-white-50">{{ $mode === 'form' ? 'Form' : 'Pilih Bundle' }}</span>
                </div>
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <h1 class="h5 mb-0">Transfer Baru</h1>
                    <span class="badge rounded-pill"
                        style="background:rgba(148,163,184,.10);border:1px solid rgba(148,163,184,.35);color:#e5e7eb;">
                        <i class="bi bi-lightning-charge me-1"></i>Draft
                    </span>
                </div>
            </div>
        </div>
        <div class="header-actions d-flex align-items-center">
            <a href="{{ route('production.sewing.index') }}" class="btn btn-outline-light btn-sm">
                <i class="bi bi-arrow-left-short me-1"></i>Kembali
            </a>
        </div>
    </div>
    <div class="mb-3" style="height:1px;background:linear-gradient(90deg,transparent,rgba(255,255,255,.08),transparent)">
    </div>

    {{-- CONTENT --}}
    @if ($mode === 'pick')
        <div id="bundleAccordion">
            @include('productions.sewing.create._pick_bundle_grouped', [
                'groupedBundles' => $groupedBundles,
            ])
        </div>
    @else
        @include('productions.sewing.create._form', [
            'bundles' => $bundles,
            'employees' => $employees,
            'items' => $items,
            'selectedBundle' => $selectedBundle,
        ])
    @endif
@endsection
