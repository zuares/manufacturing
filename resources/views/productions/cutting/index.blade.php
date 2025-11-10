@extends('layouts.app')

@section('title', 'Produksi • Cutting')

@push('head')
    <style>
        :root {
            --radius: 16px;
        }

        .card {
            background: var(--card);
            border: 1px solid var(--line);
            border-radius: var(--radius)
        }

        .mono {
            font-variant-numeric: tabular-nums;
            font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, "Liberation Mono"
        }

        .muted {
            color: var(--muted, #94a3b8)
        }

        /* Toolbar */
        .toolbar {
            display: flex;
            gap: .75rem;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between
        }

        .toolbar .btn {
            white-space: nowrap
        }

        /* Tabs & chips */
        .tabs {
            display: flex;
            gap: .5rem;
            flex-wrap: wrap
        }

        .tab {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            padding: .38rem .75rem;
            border: 1px solid var(--line);
            border-radius: 999px;
            color: inherit;
            text-decoration: none;
            font-size: .9rem
        }

        .tab.active {
            background: rgba(148, 163, 184, .10);
            border-color: rgba(148, 163, 184, .35)
        }

        .chip {
            border: 1px solid var(--line);
            border-radius: 10px;
            padding: .4rem .6rem;
            font-size: .8rem
        }

        .pill {
            border-radius: 999px;
            padding: .18rem .6rem;
            font-size: .75rem;
            border: 1px solid transparent;
            line-height: 1.2
        }

        .pill-draft {
            background: rgba(156, 163, 175, .12);
            border-color: rgba(156, 163, 175, .28);
            color: #e5e7eb
        }

        .pill-inp {
            background: rgba(59, 130, 246, .12);
            border-color: rgba(59, 130, 246, .28);
            color: #93c5fd
        }

        .pill-done {
            background: rgba(16, 185, 129, .12);
            border-color: rgba(16, 185, 129, .28);
            color: #6ee7b7
        }

        .btn-mini {
            --bs-btn-padding-y: .25rem;
            --bs-btn-padding-x: .45rem;
            --bs-btn-font-size: .78rem;
            --bs-btn-border-radius: .5rem
        }

        /* Table */
        .table thead th.sticky {
            position: sticky;
            top: 0;
            background: var(--panel, #0f172a);
            z-index: 2;
            box-shadow: 0 1px 0 0 var(--line, rgba(255, 255, 255, .08)) inset
        }

        .table tbody tr {
            border-bottom: 1px solid rgba(255, 255, 255, .06)
        }

        /* Empty */
        .empty {
            padding: 2.25rem;
            text-align: center;
            color: var(--muted)
        }

        .empty .cta {
            margin-top: .75rem
        }

        /* Table → Cards on small screens */
        @media (max-width:640px) {
            .table thead {
                display: none
            }

            .table tbody {
                display: grid;
                gap: .6rem;
                padding: .6rem
            }

            .table tbody tr {
                display: grid;
                gap: .4rem;
                border: 1px solid var(--line);
                border-radius: 12px;
                padding: .6rem .7rem;
                background: var(--card)
            }

            .table tbody td {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: .75rem;
                border: 0 !important;
                padding: .25rem 0 !important
            }

            .td-label {
                font-size: .78rem;
                color: var(--muted)
            }

            .td-value {
                font-size: .9rem
            }

            .td-actions {
                justify-content: flex-end
            }
        }

        .card-footer small {
            white-space: nowrap
        }
    </style>
@endpush

@section('content')

    {{-- HEADER --}}
    <div class="mb-3">
        <div class="toolbar mb-2">
            <h1 class="h5 mb-0">Cutting</h1>
            <div class="d-flex gap-2">
                <a href="{{ route('cutting.create') }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-plus-lg me-1"></i> Cutting Baru
                </a>
                {{-- LOT strip (disabled) --}}
                {{-- <a href="#" class="btn btn-outline-secondary btn-sm">Semua LOT</a> --}}
            </div>
        </div>

        {{-- LOT TERSEDIA — DIHILANGKAN SESUAI PERMINTAAN --}}
        {{-- (blok lot-wrap/lot-strip dan JS drag-to-scroll dihapus) --}}
    </div>

    {{-- TABS + FILTER --}}
    @php
        $statusNow = $status ?? '';
        $qs = request()->all();
        $link = function ($label, $value) use ($qs, $statusNow) {
            $url = route('cutting.index', array_filter(array_merge($qs, ['status' => $value ?: null])));
            $active = $statusNow === $value ? 'active' : '';
            return '<a class="tab ' . $active . '" href="' . $url . '">' . $label . '</a>';
        };
    @endphp

    <div class="card mb-3">
        <div class="card-body d-flex flex-column gap-3">
            <div class="tabs">
                {!! $link('Semua', '') !!}
                {!! $link('Draft', 'draft') !!}
                {!! $link('In Progress', 'in_progress') !!}
                {!! $link('Selesai', 'done') !!}
            </div>

            <div class="d-flex gap-2 flex-wrap">
                <div class="chip">Total (halaman ini): <span class="mono"><b>{{ $cuttings->count() }}</b></span></div>
                <div class="chip">Filter: <b>{{ $status ? ucfirst(str_replace('_', ' ', $status)) : 'Semua' }}</b></div>
            </div>

            <form class="search-wrap" method="GET" action="{{ route('cutting.index') }}">
                <div class="flex-grow-1" style="min-width:260px;">
                    <label class="form-label muted small">Cari <span class="muted">(/)</span></label>
                    <input id="qInput" type="text" name="q" value="{{ $q }}" class="form-control"
                        placeholder="Kode cutting / nama PIC / kode LOT" inputmode="search" autocomplete="off">
                </div>
                <div style="min-width:180px;">
                    <label class="form-label muted small">Status</label>
                    <select name="status" class="form-select">
                        <option value="">— Semua —</option>
                        @foreach (['draft' => 'Draft', 'in_progress' => 'In Progress', 'done' => 'Selesai'] as $val => $lbl)
                            <option value="{{ $val }}" @selected($status === $val)>{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label d-block invisible">Aksi</label>
                    <div class="d-flex gap-2">
                        <button class="btn btn-outline-light btn-sm"><i class="bi bi-search me-1"></i> Filter</button>
                        <a href="{{ route('cutting.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- TABEL / CARDS --}}
    <div class="card">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th class="sticky">Kode</th>
                        <th class="sticky">LOT Kain</th>
                        <th class="sticky">Item Kain</th>
                        <th class="sticky text-end">Qty Kain Terpakai</th>
                        <th class="sticky">Mulai</th>
                        <th class="sticky">Selesai</th>
                        <th class="sticky text-center">Status</th>
                        <th class="sticky text-end" style="width:1%;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        // helper ringkas per cutting
                        $fmtQty = fn($n) => rtrim(rtrim(number_format($n, 3, '.', ''), '0'), '.');
                    @endphp

                    @forelse ($cuttings as $c)
                        @php
                            $badge = match ($c->status) {
                                'draft' => 'pill-draft',
                                'in_progress' => 'pill-inp',
                                'done' => 'pill-done',
                                default => 'pill-draft',
                            };

                            $lines = \App\Models\CuttingLine::where('cutting_code', $c->code)
                                ->selectRaw('lot_code, SUM(qty_used) as qty_used_total, MIN(unit) as unit')
                                ->groupBy('lot_code')
                                ->get();

                            $lotCount = $lines->count();
                            $firstLotCode = $lines->first()->lot_code ?? null;
                            $firstLot = $firstLotCode
                                ? \App\Models\Lot::select(['code', 'item_code', 'unit'])
                                    ->where('code', $firstLotCode)
                                    ->first()
                                : null;

                            $lotLabel = $lotCount > 1 ? $firstLotCode . ' +' . ($lotCount - 1) : $firstLotCode ?? '—';

                            $itemKain = $firstLot?->item_code ?? '—';
                            $totalFabric = (float) ($lines->sum('qty_used_total') ?? 0);
                            $uomFabric = $lines->first()->unit ?? ($firstLot?->unit ?? 'kg');
                        @endphp

                        <tr>
                            <td>
                                <span class="td-label d-sm-none">Kode</span>
                                <span class="td-value mono">
                                    <a href="{{ route('cutting.show', $c) }}"
                                        class="link-light text-decoration-none">{{ $c->code }}</a>
                                </span>
                            </td>
                            <td class="mono">
                                <span class="td-label d-sm-none">LOT Kain</span>
                                <span class="td-value">{{ $lotLabel }}</span>
                            </td>
                            <td class="mono">
                                <span class="td-label d-sm-none">Item Kain</span>
                                <span class="td-value">{{ $itemKain }}</span>
                            </td>
                            <td class="text-end mono">
                                <span class="td-label d-sm-none">Qty Kain Terpakai</span>
                                <span class="td-value">{{ $fmtQty($totalFabric) }} {{ $uomFabric }}</span>
                            </td>
                            <td class="mono">
                                <span class="td-label d-sm-none">Mulai</span>
                                <span
                                    class="td-value">{{ $c->date_start ? \Illuminate\Support\Carbon::parse($c->date_start)->format('d/m/Y') : '—' }}</span>
                            </td>
                            <td class="mono">
                                <span class="td-label d-sm-none">Selesai</span>
                                <span
                                    class="td-value">{{ $c->date_end ? \Illuminate\Support\Carbon::parse($c->date_end)->format('d/m/Y') : '—' }}</span>
                            </td>
                            <td class="text-center">
                                <span class="td-label d-sm-none">Status</span>
                                <span class="pill {{ $badge }}">
                                    {{ $c->status === 'in_progress' ? 'In Progress' : ucfirst(str_replace('_', ' ', $c->status)) }}
                                </span>
                            </td>
                            <td class="text-end td-actions">
                                <div class="d-inline-flex gap-1">
                                    <a class="btn btn-outline-light btn-mini" href="{{ route('cutting.show', $c) }}"
                                        title="Detail" aria-label="Detail {{ $c->code }}">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a class="btn btn-outline-warning btn-mini" href="{{ route('cutting.preview', $c) }}"
                                        title="Preview" aria-label="Preview {{ $c->code }}">
                                        <i class="bi bi-clipboard-check"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9">
                                <div class="empty">
                                    Belum ada data cutting.
                                    <div class="cta">
                                        <a href="{{ route('cutting.create') }}" class="btn btn-sm btn-primary">
                                            <i class="bi bi-plus-lg me-1"></i> Buat Cutting
                                        </a>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($cuttings->hasPages())
            <div class="card-footer bg-transparent d-flex justify-content-between align-items-center">
                <small class="muted">Menampilkan {{ $cuttings->firstItem() }}–{{ $cuttings->lastItem() }} dari
                    {{ $cuttings->total() }}</small>
                {{ $cuttings->appends(request()->query())->links() }}
            </div>
        @endif
    </div>

    <script>
        // Shortcut: "/" fokus ke pencarian
        document.addEventListener('keydown', (e) => {
            if (e.key === '/' && !e.target.closest('input, textarea')) {
                e.preventDefault();
                const q = document.querySelector('#qInput');
                if (q) {
                    q.focus();
                    q.select();
                }
            }
        });
        // LOT strip JS dihapus
    </script>
@endsection
