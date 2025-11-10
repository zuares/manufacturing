{{-- resources/views/inventory/stock_card_show.blade.php --}}
@extends('layouts.app')
@section('title', 'Stock Card • ' . $item->code)

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h5 mb-0">Stock Card: <b>{{ $item->code }}</b> — {{ $item->name }}</h1>
        <a href="{{ route('inventory.items') }}" class="btn btn-sm btn-outline-secondary">Kembali</a>
    </div>

    <form method="get" class="card p-3 mb-3">
        <div class="row g-2">
            <div class="col-md-3">
                <label class="form-label">Dari</label>
                <input type="date" name="date_from" class="form-control" value="{{ $dateFrom }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">Sampai</label>
                <input type="date" name="date_to" class="form-control" value="{{ $dateTo }}">
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button class="btn btn-primary w-100">Filter</button>
            </div>
        </div>
    </form>

    <div class="card mb-3">
        <div class="table-responsive">
            <table class="table table-sm align-middle">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Ref</th>
                        <th>LOT</th>
                        <th class="text-end">IN</th>
                        <th class="text-end">OUT</th>
                        <th class="text-end">Saldo</th>
                        <th class="text-end">Unit Cost</th>
                        <th>Catatan</th>
                    </tr>
                </thead>
                <tbody>
                    @php $last = 0; @endphp
                    @foreach ($mutations as $m)
                        <tr>
                            <td class="mono">{{ \Illuminate\Support\Carbon::parse($m->date)->format('Y-m-d H:i') }}</td>
                            <td class="mono">{{ $m->ref_type }} — {{ $m->ref_code }}</td>
                            <td class="mono">{{ $m->lot_code ?? '-' }}</td>
                            <td class="text-end mono">{{ number_format($m->qty_in, 3, '.', ',') }}</td>
                            <td class="text-end mono">{{ number_format($m->qty_out, 3, '.', ',') }}</td>
                            <td class="text-end mono">{{ number_format($m->running, 3, '.', ',') }}</td>
                            <td class="text-end mono">
                                {{ $m->unit_cost !== null ? number_format($m->unit_cost, 0, ',', '.') : '-' }}</td>
                            <td>{{ $m->note }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="p-2 px-3 small text-muted">Stok per LOT aktif</div>
        <div class="table-responsive">
            <table class="table table-sm align-middle">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>LOT</th>
                        <th class="text-end">Sisa</th>
                        <th>UOM</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($lots as $lot)
                        <tr>
                            <td class="mono">{{ \Illuminate\Support\Carbon::parse($lot->date)->format('Y-m-d') }}</td>
                            <td class="mono">{{ $lot->code }}</td>
                            <td class="text-end mono">{{ number_format($lot->stock_qty ?? 0, 3, '.', ',') }}</td>
                            <td class="mono">{{ $lot->unit }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted">Tidak ada LOT aktif.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
