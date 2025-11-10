@extends('layouts.app')
@section('title', 'Produksi • Jahit • Transfers')

@push('head')
    <style>
        .card {
            background: var(--card);
            border: 1px solid var(--line);
            border-radius: 14px
        }

        .mono {
            font-variant-numeric: tabular-nums;
            font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, "Liberation Mono"
        }

        .pill {
            border-radius: 999px;
            padding: .18rem .6rem;
            font-size: .75rem;
            border: 1px solid transparent;
            line-height: 1.1
        }

        .pill-sent {
            background: rgba(59, 130, 246, .12);
            border-color: rgba(59, 130, 246, .28);
            color: #93c5fd
        }

        .pill-received {
            background: rgba(234, 179, 8, .12);
            border-color: rgba(234, 179, 8, .28);
            color: #facc15
        }

        .pill-done {
            background: rgba(34, 197, 94, .12);
            border-color: rgba(34, 197, 94, .28);
            color: #86efac
        }

        .help {
            color: var(--muted)
        }

        .table td,
        .table th {
            vertical-align: middle
        }
    </style>
@endpush

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h1 class="h5 mb-0">Transfer Jahit</h1>
        <a href="{{ route('production.sewing.transfer.index') }}" class="btn btn-sm btn-outline-secondary">Refresh</a>
    </div>

    <form method="GET" class="card mb-3">
        <div class="card-body row g-2">
            <div class="col-md-3">
                <label class="form-label">Cari</label>
                <input type="text" class="form-control" name="q" value="{{ $q ?? '' }}"
                    placeholder="Kode/Bundle/Operator/Item">
            </div>
            <div class="col-md-3">
                <label class="form-label">Status</label>
                @php $stat = $status ?? ''; @endphp
                <select name="status" class="form-select">
                    <option value="">— Semua —</option>
                    <option value="sent" {{ $stat === 'sent' ? 'selected' : '' }}>Sent</option>
                    <option value="received" {{ $stat === 'received' ? 'selected' : '' }}>Received</option>
                    <option value="done" {{ $stat === 'done' ? 'selected' : '' }}>Done</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Dari Tanggal</label>
                <input type="date" name="date_from" value="{{ $date_from ?? '' }}" class="form-control">
            </div>
            <div class="col-md-3">
                <label class="form-label">Sampai Tanggal</label>
                <input type="date" name="date_to" value="{{ $date_to ?? '' }}" class="form-control">
            </div>
            <div class="col-12 d-flex gap-2 mt-1">
                <button class="btn btn-primary">Filter</button>
                <a href="{{ route('production.sewing.transfer.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </div>
    </form>

    <div class="card">
        <div class="table-responsive">
            <table class="table align-middle table-sm mb-0">
                <thead>
                    <tr>
                        <th class="text-nowrap">Tanggal</th>
                        <th class="text-nowrap">Kode</th>
                        <th class="text-nowrap">Bundle (BSJ)</th>
                        <th>Item</th>
                        <th class="text-end">Qty</th>
                        <th class="text-nowrap">Unit</th>
                        <th class="text-nowrap">Operator</th>
                        <th class="text-nowrap">Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rows as $row)
                        @php
                            $badge = 'pill-sent';
                            if ($row->status === 'received') {
                                $badge = 'pill-received';
                            }
                            if ($row->status === 'done') {
                                $badge = 'pill-done';
                            }
                        @endphp
                        <tr>
                            <td class="mono text-nowrap">{{ \Illuminate\Support\Carbon::parse($row->date)->toDateString() }}
                            </td>
                            <td class="mono text-nowrap">{{ $row->code }}</td>
                            <td class="mono text-nowrap">{{ $row->cutting_output_code }}</td>
                            <td>{{ $row->cuttingOutput?->item?->name ?? $row->cuttingOutput?->item_code }}</td>
                            <td class="mono text-end">{{ (float) $row->qty }}</td>
                            <td class="mono">{{ $row->unit }}</td>
                            <td>{{ $row->employee?->name ?? $row->employee_code }}</td>
                            <td><span class="pill {{ $badge }}">{{ strtoupper($row->status) }}</span></td>
                            <td class="text-end">
                                <a class="btn btn-sm btn-outline-primary"
                                    href="{{ route('production.sewing.preview', $row->code) }}">
                                    Preview
                                </a>

                                @if ($row->status === 'sent')
                                    <form method="post"
                                        action="{{ route('production.sewing.transfer.receive', $row->code) }}"
                                        class="d-inline">
                                        @csrf
                                        <button class="btn btn-sm btn-outline-warning"
                                            onclick="return confirm('Tandai Received?')">Receive</button>
                                    </form>
                                @endif

                                @if ($row->status !== 'done')
                                    <form method="post"
                                        action="{{ route('production.sewing.transfer.done', $row->code) }}"
                                        class="d-inline">
                                        @csrf
                                        <button class="btn btn-sm btn-outline-success"
                                            onclick="return confirm('Tandai Done?')">Done</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">Belum ada data.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if (method_exists($rows, 'links'))
            <div class="card-body">
                {{ $rows->links() }}
            </div>
        @endif
    </div>
@endsection
