{{-- resources/views/inventory/lot_stock_index.blade.php --}}
@extends('layouts.app')
@section('title', 'Inventory • Stok per LOT')

@push('head')
    <style>
        .card {
            background: var(--card, #0d1629);
            border: 1px solid var(--line, rgba(255, 255, 255, .08));
            border-radius: 14px
        }

        .mono {
            font-variant-numeric: tabular-nums;
            font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace
        }

        .muted {
            color: var(--muted, #89a3c7)
        }

        .table thead th.sticky {
            position: sticky;
            top: 0;
            background: var(--panel, #0b1220);
            z-index: 2;
            box-shadow: 0 1px 0 0 var(--line, rgba(255, 255, 255, .08)) inset
        }
    </style>
@endpush

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h1 class="h5 mb-0">Stok per LOT</h1>
        <a href="{{ route('inventory.items') }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-list-ul me-1"></i> Stok per Item
        </a>
    </div>

    <form method="get" class="card p-3 mb-3">
        <div class="row g-2">
            <div class="col-md-3">
                <label class="form-label">Cari</label>
                <input type="text" name="q" value="{{ $q }}" class="form-control"
                    placeholder="Kode LOT / Item / Nama">
            </div>
            <div class="col-md-3">
                <label class="form-label">Item</label>
                <select name="item_code" class="form-select">
                    <option value="">— Semua —</option>
                    @foreach ($items as $it)
                        <option value="{{ $it->code }}" @selected($itemCode === $it->code)>
                            {{ $it->code }} — {{ $it->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Dari</label>
                <input type="date" name="date_from" value="{{ $dateFrom }}" class="form-control">
            </div>
            <div class="col-md-2">
                <label class="form-label">Sampai</label>
                <input type="date" name="date_to" value="{{ $dateTo }}" class="form-control">
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button class="btn btn-primary w-100"><i class="bi bi-search me-1"></i> Filter</button>
            </div>
        </div>
    </form>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-sm align-middle">
                <thead>
                    <tr>
                        <th class="sticky">Tanggal</th>
                        <th class="sticky">LOT</th>
                        <th class="sticky">Item</th>
                        <th class="sticky">Nama Item</th>
                        <th class="sticky text-end">Stok Tersisa</th>
                        <th class="sticky">UOM</th>
                        <th class="sticky text-end">Qty Awal (LOT)</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($lots as $lot)
                        <tr>
                            <td class="mono">{{ \Illuminate\Support\Carbon::parse($lot->date)->format('Y-m-d') }}</td>
                            <td class="mono">{{ $lot->code }}</td>
                            <td class="mono">{{ $lot->item_code }}</td>
                            <td>{{ $lot->item->name ?? '-' }}</td>
                            <td class="text-end mono">{{ number_format($lot->stock_qty ?? 0, 3, '.', ',') }}</td>
                            <td class="mono">{{ $lot->unit }}</td>
                            <td class="text-end mono">{{ number_format($lot->qty ?? 0, 3, '.', ',') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">Tidak ada LOT dengan stok tersisa.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-3">
            {{ $lots->links() }}
        </div>
    </div>
@endsection
