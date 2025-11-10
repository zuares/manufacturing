@extends('layouts.app')

@section('title', 'Payroll • ' . $payroll->code)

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

        .smallcaps {
            font-size: .75rem;
            letter-spacing: .06em;
            text-transform: uppercase;
            color: var(--muted, #89a3c7)
        }

        .table thead th.sticky {
            position: sticky;
            top: 0;
            background: var(--panel, #0b1220);
            z-index: 2;
            box-shadow: 0 1px 0 0 var(--line, rgba(255, 255, 255, .08)) inset
        }

        .btn-soft {
            background: rgba(255, 255, 255, .04);
            border: 1px solid var(--line, rgba(255, 255, 255, .08));
            color: #dbe8ff
        }

        .btn-soft:hover {
            background: rgba(255, 255, 255, .06)
        }

        .accordion-button {
            background: transparent;
            color: inherit
        }

        .accordion-button:not(.collapsed) {
            box-shadow: none
        }

        .accordion-button:focus {
            box-shadow: none
        }

        .accordion-item {
            background: transparent;
            border-color: var(--line, rgba(255, 255, 255, .08))
        }

        .divider {
            height: 1px;
            background: var(--line, rgba(255, 255, 255, .08));
            margin: .75rem 0
        }
    </style>
@endpush

@section('content')
    <div class="d-flex align-items-start justify-content-between mb-3">
        <div>
            <h1 class="h5 mb-1">{{ $payroll->code }}</h1>
            <div class="muted">
                <span class="smallcaps">Proses</span> <b>{{ strtoupper($payroll->process) }}</b>
                <span class="mx-2">•</span>
                <span class="smallcaps">Periode</span> <b>{{ $payroll->date_start->format('Y-m-d') }} →
                    {{ $payroll->date_end->format('Y-m-d') }}</b>
                <span class="mx-2">•</span>
                <span class="smallcaps">Status</span> <b>{{ strtoupper($payroll->status) }}</b>
            </div>
        </div>
        <div class="d-flex gap-2">
            @if ($payroll->status === 'draft')
                <form method="post" action="{{ route('payroll.post', $payroll) }}">
                    @csrf
                    <button class="btn btn-soft btn-sm"><i class="bi bi-lock-fill me-1"></i> Post</button>
                </form>
            @else
                <form method="post" action="{{ route('payroll.unpost', $payroll) }}">
                    @csrf
                    <button class="btn btn-soft btn-sm"><i class="bi bi-unlock-fill me-1"></i> Unpost</button>
                </form>
            @endif
            <a href="{{ route('payroll.index') }}" class="btn btn-soft btn-sm"><i class="bi bi-arrow-left me-1"></i>
                Kembali</a>
        </div>
    </div>

    {{-- Ringkasan --}}
    <div class="card p-3 mb-3">
        <div class="row g-3">
            <div class="col-6 col-md-3">
                <div class="smallcaps">Total Qty</div>
                <div class="mono h5 mb-0">{{ number_format($summary['total_qty'], 3, '.', ',') }}</div>
            </div>
            <div class="col-6 col-md-3">
                <div class="smallcaps">Total Amount</div>
                <div class="mono h5 mb-0">Rp {{ number_format($summary['total_amount'], 0, ',', '.') }}</div>
            </div>
            <div class="col-6 col-md-3">
                <div class="smallcaps">Karyawan</div>
                <div class="h5 mb-0">{{ $summary['employees'] }}</div>
            </div>
            <div class="col-6 col-md-3">
                <div class="smallcaps">Baris</div>
                <div class="h5 mb-0">{{ $summary['rows'] }}</div>
            </div>
        </div>
        @if ($payroll->note)
            <div class="divider"></div>
            <div class="muted">Catatan: <span class="text-light">{{ $payroll->note }}</span></div>
        @endif
    </div>

    {{-- Akordeon ringkasan per karyawan --}}
    <div class="accordion mb-3" id="accByEmployee">
        @foreach ($byEmployee as $i => $grp)
            <div class="accordion-item">
                <h2 class="accordion-header" id="heading-emp-{{ $i }}">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#collapse-emp-{{ $i }}" aria-expanded="false"
                        aria-controls="collapse-emp-{{ $i }}">
                        <div class="w-100 d-flex align-items-center">
                            <div class="flex-grow-1">
                                <b>{{ $grp['employee_name'] }}</b>
                                <span class="muted mono ms-2">{{ $grp['employee_code'] }}</span>
                            </div>
                            <div class="text-end mono me-3">{{ number_format($grp['qty'], 3, '.', ',') }} pcs</div>
                            <div class="text-end mono">Rp {{ number_format($grp['amount'], 0, ',', '.') }}</div>
                        </div>
                    </button>
                </h2>
                <div id="collapse-emp-{{ $i }}" class="accordion-collapse collapse"
                    aria-labelledby="heading-emp-{{ $i }}" data-bs-parent="#accByEmployee">
                    <div class="accordion-body p-0">
                        <div class="table-responsive">
                            <table class="table table-sm align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th class="sticky">Item</th>
                                        <th class="sticky">Kode</th>
                                        <th class="sticky text-end">Qty</th>
                                        <th class="sticky text-end">Rate</th>
                                        <th class="sticky text-end">Amount</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($grp['lines'] as $ln)
                                        <tr>
                                            <td>{{ $ln->item_name }}</td>
                                            <td class="mono">{{ $ln->item_code ?: '-' }}</td>
                                            <td class="text-end mono">{{ number_format($ln->qty, 3, '.', ',') }}</td>
                                            <td class="text-end mono">{{ number_format($ln->rate, 0, ',', '.') }}</td>
                                            <td class="text-end mono">{{ number_format($ln->amount, 0, ',', '.') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan="2" class="text-end">Subtotal</th>
                                        <th class="text-end mono">{{ number_format($grp['qty'], 3, '.', ',') }}</th>
                                        <th></th>
                                        <th class="text-end mono">Rp {{ number_format($grp['amount'], 0, ',', '.') }}</th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Detail semua baris (flat) --}}
    <div class="card">
        <div class="d-flex align-items-center justify-content-between p-3">
            <div class="smallcaps">Detail Baris</div>
            <div class="muted">Diurutkan: <b>Nama Karyawan, Item</b></div>
        </div>
        <div class="table-responsive">
            <table class="table table-sm align-middle">
                <thead>
                    <tr>
                        <th class="sticky">Employee</th>
                        <th class="sticky">Kode</th>
                        <th class="sticky">Item</th>
                        <th class="sticky">Item Kode</th>
                        <th class="sticky text-end">Qty</th>
                        <th class="sticky text-end">Rate</th>
                        <th class="sticky text-end">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($lines as $ln)
                        <tr>
                            <td>{{ $ln->employee_name }}</td>
                            <td class="mono">{{ $ln->employee_code }}</td>
                            <td>{{ $ln->item_name }}</td>
                            <td class="mono">{{ $ln->item_code ?: '-' }}</td>
                            <td class="text-end mono">{{ number_format($ln->qty, 3, '.', ',') }}</td>
                            <td class="text-end mono">{{ number_format($ln->rate, 0, ',', '.') }}</td>
                            <td class="text-end mono">{{ number_format($ln->amount, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center muted">Tidak ada data.</td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="4" class="text-end">Grand Total</th>
                        <th class="text-end mono">{{ number_format($summary['total_qty'], 3, '.', ',') }}</th>
                        <th></th>
                        <th class="text-end mono">Rp {{ number_format($summary['total_amount'], 0, ',', '.') }}</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
@endsection
