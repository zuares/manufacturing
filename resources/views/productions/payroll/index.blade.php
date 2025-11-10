{{-- resources/views/productions/payroll/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Payroll • Index')

@push('head')
    <style>
        .mono {
            font-variant-numeric: tabular-nums;
            font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, "Liberation Mono", monospace;
        }

        .card {
            background: var(--card, #0f172a);
            border: 1px solid var(--line, rgba(255, 255, 255, .08));
            border-radius: 14px;
        }

        .table thead th.sticky {
            position: sticky;
            top: 0;
            background: var(--card, #0f172a);
            z-index: 2;
        }

        .badge-soft {
            border: 1px solid rgba(255, 255, 255, .12);
            padding: .15rem .5rem;
            border-radius: 999px;
            font-size: .75rem;
            opacity: .9;
        }

        .badge-draft {
            color: #e5e7eb;
        }

        .badge-posted {
            color: #bbf7d0;
            border-color: rgba(34, 197, 94, .35);
        }

        .toolbar .form-control,
        .toolbar .form-select {
            background: var(--panel, #0b1220);
            border: 1px solid var(--line, rgba(255, 255, 255, .08));
            color: #e5e7eb;
        }

        .toolbar .btn {
            border-radius: 10px;
        }
    </style>
@endpush

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h1 class="h5 mb-0">Payroll</h1>
        <div class="d-flex gap-2">
            <a href="{{ route('payroll.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-square me-1"></i> Buat Payroll
            </a>
        </div>
    </div>

    {{-- Filter / Toolbar --}}
    <form method="get" class="card p-3 mb-3 toolbar">
        <div class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label">Proses</label>
                <select class="form-select" name="process">
                    <option value="">Semua</option>
                    <option value="cutting" {{ request('process') === 'cutting' ? 'selected' : '' }}>Cutting</option>
                    <option value="sewing" {{ request('process') === 'sewing' ? 'selected' : '' }}>Sewing</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Cari Kode / Catatan</label>
                <input type="text" class="form-control" name="q" value="{{ request('q') }}"
                    placeholder="Contoh: PAY-2025…">
            </div>
            <div class="col-md-3">
                <label class="form-label">Status</label>
                <select class="form-select" name="status">
                    <option value="">Semua</option>
                    <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="posted" {{ request('status') === 'posted' ? 'selected' : '' }}>Posted</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button class="btn btn-outline-light w-100"><i class="bi bi-funnel me-1"></i> Filter</button>
                @if (request()->hasAny(['q', 'process', 'status']))
                    <a href="{{ route('payroll.index') }}" class="btn btn-outline-secondary" title="Reset">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                @endif
            </div>
        </div>
    </form>

    {{-- Tabel --}}
    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="sticky">Kode</th>
                        <th class="sticky">Periode</th>
                        <th class="sticky">Proses</th>
                        <th class="sticky text-end">Lines</th>
                        <th class="sticky text-end">Total</th>
                        <th class="sticky">Status</th>
                        <th class="sticky text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($runs as $r)
                        @php
                            // hitung singkat (bisa eager-load di controller kalau mau)
                            $linesCount = $r->lines_count ?? $r->lines()->count();
                            $totalAmount = $r->total_amount ?? $r->lines()->sum('amount');
                        @endphp
                        <tr>
                            <td class="mono">
                                <a href="{{ route('payroll.show', $r) }}"
                                    class="text-decoration-none">{{ $r->code }}</a>
                            </td>
                            <td class="mono">{{ $r->date_start->toDateString() }} – {{ $r->date_end->toDateString() }}
                            </td>
                            <td class="text-capitalize">{{ $r->process }}</td>
                            <td class="text-end mono">{{ number_format($linesCount, 0, ',', '.') }}</td>
                            <td class="text-end mono">Rp {{ number_format($totalAmount, 0, ',', '.') }}</td>
                            <td>
                                @if ($r->status === 'posted')
                                    <span class="badge-soft badge-posted">posted</span>
                                @else
                                    <span class="badge-soft badge-draft">draft</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <div class="btn-group btn-group-sm">
                                    <a class="btn btn-outline-light" href="{{ route('payroll.show', $r) }}">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    @if ($r->status === 'draft')
                                        <form action="{{ route('payroll.post', $r) }}" method="post"
                                            onsubmit="return confirm('Post payroll ini?');">
                                            @csrf
                                            <button class="btn btn-success"><i class="bi bi-check2-circle"></i></button>
                                        </form>
                                    @else
                                        <form action="{{ route('payroll.unpost', $r) }}" method="post"
                                            onsubmit="return confirm('Unpost payroll ini?');">
                                            @csrf
                                            <button class="btn btn-warning"><i
                                                    class="bi bi-arrow-counterclockwise"></i></button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Belum ada payroll.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination & ringkasan --}}
        <div class="d-flex align-items-center justify-content-between p-3">
            <div class="small text-muted">
                Menampilkan <span class="mono">{{ $runs->firstItem() ?? 0 }}</span>–<span
                    class="mono">{{ $runs->lastItem() ?? 0 }}</span>
                dari <span class="mono">{{ $runs->total() }}</span> data
            </div>
            <div>{{ $runs->withQueryString()->links() }}</div>
        </div>
    </div>
@endsection
