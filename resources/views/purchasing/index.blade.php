@extends('layouts.app')

@section('title', 'ERP • Pembelian')

@push('head')
    <style>
        .btn-outline-light,
        .btn-outline-success,
        .btn-outline-primary {
            transition: all .15s ease;
            border: 1px solid transparent;
            border-radius: 8px;
        }

        .btn-outline-light:hover {
            background: rgba(255, 255, 255, .1);
        }

        .btn-outline-success:hover {
            background: rgba(16, 185, 129, .12);
            border-color: rgba(16, 185, 129, .4);
        }

        .btn-outline-primary:hover {
            background: rgba(59, 130, 246, .12);
            border-color: rgba(59, 130, 246, .4);
        }

        .badge {
            font-size: .75rem;
            letter-spacing: .3px;
        }

        .mono {
            font-variant-numeric: tabular-nums;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono";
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

        .badge-soft {
            background: rgba(96, 165, 250, .12);
            border: 1px solid rgba(96, 165, 250, .28);
            color: #cfe4ff;
        }
    </style>
@endpush

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-2">
        <h1 class="h5 mb-0">Pembelian • Invoice</h1>
        <a href="{{ route('purchasing.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> Invoice Baru
        </a>
    </div>

    {{-- KPI (partial) --}}
    @include('purchasing.partials.index.kpis')

    {{-- Filter (partial) --}}
    @include('purchasing.partials.index.filter', [
        'q' => $q ?? null,
        'status' => $status ?? null,
        'supplier' => $supplier ?? null,
    ])

    <div class="card">
        <div class="table-responsive">
            <table class="table align-middle mb-0 row-hover">
                <thead>
                    <tr>
                        <th class="sticky">Kode</th>
                        <th class="sticky">Tanggal</th>
                        <th class="sticky">Supplier</th>
                        <th class="sticky text-end">Subtotal</th>
                        <th class="sticky text-end">Pajak</th>
                        <th class="sticky text-end">Grand Total</th>
                        <th class="sticky text-center">Status</th>
                        <th class="sticky text-center" style="width:130px;">Aksi</th>
                    </tr>
                </thead>
                <tbody id="invoiceBody">
                    @forelse($invoices as $inv)
                        @include('purchasing.partials.index.row', ['inv' => $inv])
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">Belum ada data invoice.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($invoices->hasPages())
            <div class="card-footer bg-transparent d-flex justify-content-between align-items-center">
                <small class="text-muted">
                    Menampilkan {{ $invoices->firstItem() }}–{{ $invoices->lastItem() }} dari {{ $invoices->total() }}
                </small>
                {{ $invoices->appends(request()->query())->links() }}
            </div>
        @endif
    </div>
@endsection
