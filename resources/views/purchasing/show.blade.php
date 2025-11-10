@extends('layouts.app')

@section('title', 'Detail Invoice Pembelian')

@push('head')
    <style>
        .card {
            background: var(--card);
            border: 1px solid var(--line);
            border-radius: 14px;
        }

        .table thead th.sticky {
            position: sticky;
            top: 0;
            background: #0f172a;
            z-index: 2;
        }

        .mono {
            font-variant-numeric: tabular-nums;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono";
        }

        .badge-status {
            border-radius: 8px;
            font-size: 0.8rem;
            padding: 0.3rem 0.6rem;
        }

        .badge-status.draft {
            background: rgba(255, 255, 255, .08);
            color: #ccc;
        }

        .badge-status.posted {
            background: rgba(16, 185, 129, .15);
            color: #4ade80;
        }

        .table tbody tr:hover {
            background: #0e1628;
        }
    </style>
@endpush

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h1 class="h5 mb-0">
            Detail Invoice • <span class="mono">{{ $invoice->code }}</span>
        </h1>
        <a href="{{ route('purchasing.index') }}" class="btn btn-outline-light">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    {{-- ===== Header ===== --}}
    <div class="card mb-4">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4">
                    <div class="text-muted small">Supplier</div>
                    <div>{{ $invoice->supplier->name ?? '-' }} <span
                            class="text-muted">({{ $invoice->supplier_code }})</span></div>
                </div>

                <div class="col-md-3">
                    <div class="text-muted small">Tanggal</div>
                    <div>{{ \Carbon\Carbon::parse($invoice->date)->format('d M Y') }}</div>
                </div>

                <div class="col-md-3">
                    <div class="text-muted small">Status</div>
                    <span class="badge-status {{ $invoice->status }}">{{ ucfirst($invoice->status) }}</span>
                </div>

                <div class="col-12">
                    <div class="text-muted small">Catatan</div>
                    <div>{{ $invoice->note ?: '—' }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- ===== Detail Barang ===== --}}
    <div class="card mb-4">
        <div class="card-body p-0">
            <table class="table table-sm align-middle mb-0">
                <thead>
                    <tr>
                        <th class="sticky text-center" style="width: 4%;">No</th>
                        <th class="sticky">Item</th>
                        <th class="sticky text-center" style="width: 10%;">UOM</th>
                        <th class="sticky text-end" style="width: 12%;">Qty</th>
                        <th class="sticky text-end" style="width: 18%;">Harga (Rp)</th>
                        <th class="sticky text-end" style="width: 18%;">Subtotal (Rp)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($invoice->lines as $i => $l)
                        <tr>
                            <td class="text-center mono">{{ $i + 1 }}</td>
                            <td>
                                {{ $l->item->name ?? $l->item_code }}
                                <div class="text-muted small mono">{{ $l->item_code }}</div>
                            </td>
                            <td class="text-center">{{ $l->unit ?? ($l->item->uom ?? 'pcs') }}</td>
                            <td class="text-end mono">{{ number_format($l->qty, 3, ',', '.') }}</td>
                            <td class="text-end mono">{{ number_format($l->unit_cost, 0, ',', '.') }}</td>
                            <td class="text-end mono">{{ number_format($l->subtotal, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="5" class="text-end text-muted">Subtotal</td>
                        <td class="text-end mono">{{ number_format($invoice->subtotal, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td colspan="5" class="text-end text-muted">Pajak</td>
                        <td class="text-end mono">{{ number_format($invoice->tax, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td colspan="5" class="text-end fw-semibold">Grand Total</td>
                        <td class="text-end mono fw-semibold">{{ number_format($invoice->grand_total, 0, ',', '.') }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    {{-- ===== Aksi ===== --}}
    <div class="card">
        <div class="card-body d-flex justify-content-end gap-2">
            @if ($invoice->status === 'draft')
                <form action="{{ route('purchasing.post', $invoice) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-check2-circle me-1"></i> Posting
                    </button>
                </form>
            @elseif ($invoice->status === 'posted')
                <form action="{{ route('purchasing.unpost', $invoice) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-warning">
                        <i class="bi bi-arrow-counterclockwise me-1"></i> Unpost
                    </button>
                </form>
            @endif
        </div>
    </div>
@endsection
