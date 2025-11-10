{{-- resources/views/purchasing/returns/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Purchasing • Returns')

@push('head')
    <style>
        .card {
            background: var(--card);
            border: 1px solid var(--line);
            border-radius: 14px
        }

        .table thead th.sticky {
            position: sticky;
            top: 0;
            background: #0f172a;
            z-index: 2
        }

        .mono {
            font-variant-numeric: tabular-nums;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono"
        }

        .row-hover tbody tr:hover {
            background: #0e1628
        }
    </style>
@endpush

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h1 class="h5 mb-0">Retur Pembelian</h1>
        <a href="{{ route('purchasing.returns.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Buat
            Retur</a>
    </div>

    <div class="card mb-3">
        <div class="card-body">
            <form class="row g-2 align-items-end" method="GET" action="{{ route('purchasing.returns.index') }}">
                <div class="col-md-5">
                    <label class="form-label">Cari</label>
                    <input type="text" name="q" value="{{ $q }}" class="form-control"
                        placeholder="Kode retur / invoice / item / alasan">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="">Semua</option>
                        <option value="draft" @selected($status === 'draft')>Draft</option>
                        <option value="posted" @selected($status === 'posted')>Posted</option>
                    </select>
                </div>
                <div class="col-md-2 d-flex gap-2">
                    <button class="btn btn-outline-light w-100"><i class="bi bi-search me-1"></i> Tampil</button>
                    <a href="{{ route('purchasing.returns.index') }}" class="btn btn-outline-light">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table align-middle mb-0 row-hover">
                    <thead>
                        <tr>
                            <th class="sticky">Kode</th>
                            <th class="sticky">Tanggal</th>
                            <th class="sticky">Invoice</th>
                            <th class="sticky">Item</th>
                            <th class="sticky text-end">Qty</th>
                            <th class="sticky text-end">Unit Cost</th>
                            <th class="sticky">Status</th>
                            <th class="sticky text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($rows as $r)
                            <tr>
                                <td class="mono">{{ $r->code }}</td>
                                <td class="mono">{{ \Illuminate\Support\Carbon::parse($r->date)->format('d/m/Y') }}</td>
                                <td class="mono">{{ $r->invoice_code }}</td>
                                <td>
                                    <div class="fw-semibold">{{ $r->item->name ?? $r->item_code }}</div>
                                    <div class="text-muted mono small">{{ $r->item_code }}</div>
                                </td>
                                <td class="text-end mono">{{ number_format($r->qty, 2, ',', '.') }} {{ $r->unit }}
                                </td>
                                <td class="text-end mono">{{ number_format($r->unit_cost, 2, ',', '.') }}</td>
                                <td><span
                                        class="badge {{ $r->status === 'posted' ? 'bg-success' : 'bg-warning' }}">{{ ucfirst($r->status) }}</span>
                                </td>
                                <td class="text-center">
                                    @if ($r->status === 'draft')
                                        <form action="{{ route('purchasing.returns.post', $r) }}" method="POST"
                                            class="d-inline">@csrf
                                            <button class="btn btn-success btn-sm"><i class="bi bi-check2-circle me-1"></i>
                                                Post</button>
                                        </form>
                                        <form action="{{ route('purchasing.returns.destroy', $r) }}" method="POST"
                                            class="d-inline" onsubmit="return confirm('Hapus draft retur ini?')">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-outline-danger btn-sm"><i
                                                    class="bi bi-trash"></i></button>
                                        </form>
                                    @else
                                        <form action="{{ route('purchasing.returns.unpost', $r) }}" method="POST"
                                            class="d-inline"
                                            onsubmit="return confirm('Unpost retur ini? Mutasi stok akan dibatalkan.')">
                                            @csrf
                                            <button class="btn btn-warning btn-sm"><i
                                                    class="bi bi-arrow-counterclockwise me-1"></i> Unpost</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">Tidak ada data.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">{{ $rows->links() }}</div>
        </div>
    </div>
@endsection
