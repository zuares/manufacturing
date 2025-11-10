@extends('layouts.app')

@section('title', 'Produksi • Detail Cutting')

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

        .table thead th.sticky {
            position: sticky;
            top: 0;
            background: var(--panel, #0f172a);
            z-index: 2
        }

        .row-hover tbody tr:hover {
            background: #0e1628
        }
    </style>
@endpush

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-3">
        <div>
            <h1 class="h5 mb-1">Cutting <span class="mono">{{ $cutting->code }}</span></h1>
            <div class="text-muted small">
                PIC: <span class="fw-semibold">{{ $cutting->pic?->name ?? '-' }}</span> •
                Mulai:
                {{ $cutting->date_start ? \Illuminate\Support\Carbon::parse($cutting->date_start)->format('d/m/Y') : '-' }}
                •
                Selesai:
                {{ $cutting->date_end ? \Illuminate\Support\Carbon::parse($cutting->date_end)->format('d/m/Y') : '-' }}
            </div>
        </div>
        <div class="d-flex gap-2">
            <form action="{{ route('cutting.updateStatus', $cutting) }}" method="POST">
                @csrf @method('PATCH')
                <input type="hidden" name="status" value="in_progress">
                <button class="btn btn-outline-info btn-sm" {{ $cutting->status === 'in_progress' ? 'disabled' : '' }}>
                    <i class="bi bi-play-circle me-1"></i> In Progress
                </button>
            </form>
            <form action="{{ route('cutting.updateStatus', $cutting) }}" method="POST">
                @csrf @method('PATCH')
                <input type="hidden" name="status" value="done">
                <button class="btn btn-success btn-sm" {{ $cutting->status === 'done' ? 'disabled' : '' }}>
                    <i class="bi bi-check2-circle me-1"></i> Selesai
                </button>
            </form>
            <a href="{{ route('cutting.index') }}" class="btn btn-outline-light btn-sm">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </div>
    </div>

    {{-- STATUS BADGE --}}
    <div class="mb-3">
        @php $map=['draft'=>'secondary','in_progress'=>'info','done'=>'success']; @endphp
        <span class="badge bg-{{ $map[$cutting->status] ?? 'secondary' }}">
            {{ str_replace('_', ' ', ucfirst($cutting->status)) }}
        </span>
    </div>

    <div class="row g-3">
        {{-- BAHAN DIPAKAI (AGREGAT PER LOT) --}}
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <h2 class="h6 mb-0">Bahan Terpakai</h2>
                    </div>

                    <div class="table-responsive">
                        <table class="table align-middle mb-0 row-hover">
                            <thead>
                                <tr>
                                    <th class="sticky">LOT</th>
                                    <th class="sticky">Item Kain</th>
                                    <th class="sticky text-end">Qty Total</th>
                                    <th class="sticky">UOM</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    // Agregasikan lines per lot_code (1 baris per LOT)
                                    $materials = ($cutting->lines ?? collect())
                                        ->groupBy('lot_code')
                                        ->map(function ($grp, $lot) {
                                            return (object) [
                                                'lot_code' => $lot,
                                                'qty_used_total' => (float) $grp->sum('qty_used'),
                                                // asumsi UOM seragam per LOT; fallback ambil unit baris pertama
                                                'unit' => optional($grp->first())->unit,
                                            ];
                                        })
                                        ->values();

                                    // (opsional) ambil info LOT untuk tampilkan item_code/unit resmi
                                    $lotInfos = \App\Models\Lot::whereIn('code', $materials->pluck('lot_code'))
                                        ->get(['code', 'item_code', 'unit'])
                                        ->keyBy('code');
                                @endphp

                                @forelse ($materials as $m)
                                    @php $lot = $lotInfos[$m->lot_code] ?? null; @endphp
                                    <tr>
                                        <td class="mono">{{ $m->lot_code }}</td>
                                        <td class="mono">{{ $lot->item_code ?? '-' }}</td>
                                        <td class="mono text-end">{{ number_format($m->qty_used_total, 3, ',', '.') }}</td>
                                        <td>{{ $m->unit ?? ($lot->unit ?? '-') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-4">Belum ada bahan terpakai.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>

        {{-- OUTPUT CUTTING --}}
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <h2 class="h6 mb-0">Hasil Cutting</h2>
                    </div>
                    <div class="table-responsive">
                        <table class="table align-middle mb-0 row-hover">
                            <thead>
                                <tr>
                                    <th class="sticky">Item</th>
                                    <th class="sticky">Bundle</th>
                                    <th class="sticky text-end">Qty</th>
                                    <th class="sticky">UOM</th>
                                    <th class="sticky">Tanggal</th>
                                    <th class="sticky">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($cutting->outputs as $o)
                                    <tr>
                                        <td>
                                            <div class="fw-semibold">{{ $o->item?->name ?? $o->item_code }}</div>
                                            <div class="mono small text-muted">{{ $o->item_code }}</div>
                                        </td>
                                        <td class="mono">{{ $o->bundle_code ?? '-' }}</td>
                                        <td class="mono text-end">{{ number_format((float) $o->qty, 2, ',', '.') }}</td>
                                        <td>{{ $o->unit }}</td>
                                        <td>
                                            {{ $o->date ? \Illuminate\Support\Carbon::parse($o->date)->format('d/m/Y') : '-' }}
                                        </td>
                                        <td>
                                            @php $m2=['bundling'=>'warning','in_transfer'=>'info','done'=>'success']; @endphp
                                            <span class="badge bg-{{ $m2[$o->status] ?? 'secondary' }}">
                                                {{ str_replace('_', ' ', ucfirst($o->status)) }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-4">Belum ada output.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection
