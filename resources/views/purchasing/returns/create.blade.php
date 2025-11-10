{{-- resources/views/purchasing/returns/create.blade.php --}}
@extends('layouts.app')
@section('title', 'Purchasing • Buat Retur')

@push('head')
    <style>
        .card {
            background: var(--card);
            border: 1px solid var(--line);
            border-radius: 14px
        }

        .form-label {
            color: var(--muted);
            font-size: .9rem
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
    </style>
@endpush

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h1 class="h5 mb-0">Buat Retur Pembelian</h1>
        <a href="{{ route('purchasing.returns.index') }}" class="btn btn-outline-light"><i class="bi bi-arrow-left me-1"></i>
            Kembali</a>
    </div>

    {{-- Step 1: Cari Invoice --}}
    <div class="card mb-3">
        <div class="card-body">
            <form class="row g-2 align-items-end" method="GET" action="{{ route('purchasing.returns.create') }}">
                <div class="col-md-6">
                    <label class="form-label">Kode Invoice</label>
                    <input type="text" name="invoice_code" value="{{ request('invoice_code', '') }}"
                        class="form-control mono" placeholder="Contoh: INV-BKU-20251103-001" required>
                </div>
                <div class="col-md-2 d-grid">
                    <button class="btn btn-outline-light"><i class="bi bi-search me-1"></i> Tampilkan</button>
                </div>
            </form>
        </div>
    </div>

    @if ($invoice)
        <div class="card">
            <div class="card-body">
                <div class="mb-3">
                    <div class="fw-semibold">Invoice: <span class="mono">{{ $invoice->code }}</span></div>
                    <div class="text-muted small">Supplier: {{ $invoice->supplier->name ?? $invoice->supplier_code }} · Tgl:
                        {{ \Illuminate\Support\Carbon::parse($invoice->date)->format('d/m/Y') }}</div>
                </div>

                <div class="table-responsive">
                    <table class="table align-middle mb-0 row-hover">
                        <thead>
                            <tr>
                                <th class="sticky">Item</th>
                                <th class="sticky text-end">Qty Invoice</th>
                                <th class="sticky text-end">Sudah Retur</th>
                                <th class="sticky text-end">Sisa Bisa Retur</th>
                                <th class="sticky text-end">Unit Cost</th>
                                <th class="sticky">Retur</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($lines as $l)
                                <tr>
                                    <td>
                                        <div class="fw-semibold">{{ $l->item_name ?? $l->item_code }}</div>
                                        <div class="text-muted small mono">{{ $l->item_code }}</div>
                                    </td>
                                    <td class="text-end mono">{{ number_format($l->qty, 2, ',', '.') }} {{ $l->unit }}
                                    </td>
                                    <td class="text-end mono">{{ number_format($l->returned, 2, ',', '.') }}</td>
                                    <td class="text-end mono">{{ number_format($l->available, 2, ',', '.') }}</td>
                                    <td class="text-end mono">{{ number_format($l->unit_cost, 2, ',', '.') }}</td>
                                    <td>
                                        @if ($l->available > 0)
                                            <form action="{{ route('purchasing.returns.store') }}" method="POST"
                                                class="row g-2 align-items-end">
                                                @csrf
                                                <input type="hidden" name="invoice_code" value="{{ $invoice->code }}">
                                                <input type="hidden" name="invoice_line_id" value="{{ $l->id }}">
                                                <div class="col-6">
                                                    <label class="form-label">Tanggal</label>
                                                    <input type="date" name="date"
                                                        value="{{ now()->toDateString() }}" class="form-control" required>
                                                </div>
                                                <div class="col-6">
                                                    <label class="form-label">Qty Retur</label>
                                                    <input type="number" name="qty" step="0.001" min="0.001"
                                                        max="{{ $l->available }}" value="{{ $l->available }}"
                                                        class="form-control mono" required>
                                                </div>
                                                <div class="col-12">
                                                    <label class="form-label">Alasan</label>
                                                    <input type="text" name="reason" class="form-control"
                                                        placeholder="Contoh: barang cacat/kurang kirim" required>
                                                </div>
                                                <div class="col-12">
                                                    <label class="form-label">Catatan</label>
                                                    <input type="text" name="note" class="form-control"
                                                        placeholder="Opsional">
                                                </div>
                                                <div class="col-12 d-grid mt-2">
                                                    <button class="btn btn-primary"><i class="bi bi-save me-1"></i> Simpan
                                                        Draft</button>
                                                </div>
                                            </form>
                                        @else
                                            <span class="text-muted small">Sudah habis diretur</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">Tidak ada line invoice.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif
@endsection
