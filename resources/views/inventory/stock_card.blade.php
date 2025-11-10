@extends('layouts.app')

@section('title', 'Kartu Stok • ' . $item->name)

@push('head')
    <style>
        .card {
            background: var(--card);
            border: 1px solid var(--line);
            border-radius: 14px;
        }

        .mono {
            font-variant-numeric: tabular-nums;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono"
        }

        .table thead th.sticky {
            position: sticky;
            top: 0;
            background: #0f172a;
            z-index: 2;
        }

        .row-hover tbody tr:hover {
            background: #0e1628;
        }

        .badge-draft {
            background: rgba(253, 224, 71, .1);
            border: 1px solid rgba(253, 224, 71, .2);
            color: #fef08a;
        }

        .badge-posted {
            background: rgba(34, 197, 94, .1);
            border: 1px solid rgba(34, 197, 94, .2);
            color: #86efac;
        }
    </style>
@endpush

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h1 class="h5 mb-0">Kartu Stok: {{ $item->name }} <span class="mono text-muted">({{ $item->code }})</span></h1>
        <a href="{{ route('inventory.items') }}" class="btn btn-outline-light">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            {{-- Filter --}}
            <form class="row g-2 align-items-end mb-3" method="GET">
                <div class="col-md-3">
                    <label class="form-label">Dari</label>
                    <input type="date" name="date_from" value="{{ $dateFrom ?? '' }}" class="form-control">

                </div>
                <div class="col-md-3">
                    <label class="form-label">Sampai</label>
                    <input type="date" name="date_to" value="{{ $dateTo ?? '' }}" class="form-control">

                </div>
                <div class="col-md-4 d-flex gap-2">
                    <button class="btn btn-primary"><i class="bi bi-search me-1"></i> Tampilkan</button>
                    <a href="{{ route('inventory.stock.card', $item) }}" class="btn btn-outline-light">Reset</a>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table align-middle row-hover mb-0">
                    <thead>
                        <tr>
                            <th class="sticky" style="width:12%;">Tanggal</th>
                            <th class="sticky" style="width:12%;">Ref</th>
                            <th class="sticky">Keterangan</th>
                            <th class="sticky text-end" style="width:12%;">Qty In</th>
                            <th class="sticky text-end" style="width:12%;">Qty Out</th>
                            <th class="sticky text-end" style="width:12%;">Saldo</th>
                        </tr>
                    </thead>
                    <tbody>
                        {{-- Saldo Awal --}}
                        <tr>
                            <td colspan="5" class="text-end text-muted">Saldo Awal</td>
                            <td class="text-end mono text-info fw-semibold">
                                {{ number_format($opening, 3, ',', '.') }}
                            </td>
                        </tr>

                        @php $saldo = $opening; @endphp
                        @forelse ($rows as $r)
                            @php
                                $saldo += (float) $r->qty_in - (float) $r->qty_out;
                            @endphp
                            <tr>
                                <td class="mono">{{ \Carbon\Carbon::parse($r->date)->format('d/m/Y') }}</td>
                                <td class="mono">{{ $r->ref_code }}</td>
                                <td class="text-muted small">{{ $r->note ?? '-' }}</td>
                                <td class="text-end mono text-success">
                                    {{ $r->qty_in > 0 ? number_format($r->qty_in, 3, ',', '.') : '' }}
                                </td>
                                <td class="text-end mono text-danger">
                                    {{ $r->qty_out > 0 ? number_format($r->qty_out, 3, ',', '.') : '' }}
                                </td>
                                <td class="text-end mono fw-semibold">
                                    {{ number_format($saldo, 3, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-3">
                                    Tidak ada mutasi pada periode ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
