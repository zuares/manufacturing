{{-- resources/views/production/sewing/transfer/index.blade.php --}}
@extends('layouts.app')
@section('title', request('mode') === 'create' ? 'Jahit • Transfer (Form)' : 'Jahit • Transfer (Kode)')

@push('head')
    <style>
        .mono {
            font-variant-numeric: tabular-nums;
            font-family: ui-monospace, SFMono-Regular, Consolas, Monaco, Menlo, "Liberation Mono", monospace
        }

        .card {
            background: var(--card);
            border: 1px solid var(--line);
            border-radius: 14px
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
            color: #fde68a
        }

        .pill-done {
            background: rgba(16, 185, 129, .12);
            border-color: rgba(16, 185, 129, .28);
            color: #6ee7b7
        }

        .ready-chip {
            border: 1px solid var(--line);
            border-radius: 14px;
            padding: .75rem .8rem;
            background: var(--card)
        }

        .ready-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: .75rem
        }

        .ready-bundle {
            display: flex;
            flex-direction: column;
            min-width: 0
        }

        .ready-bundle .label {
            font-size: .78rem;
            color: var(--muted)
        }

        .ready-bundle .code {
            font-weight: 600
        }

        .ready-qty {
            display: flex;
            flex-direction: column;
            align-items: flex-end
        }

        .ready-qty .pill {
            font-weight: 600
        }

        .ready-meta {
            display: flex;
            gap: .5rem;
            flex-wrap: wrap
        }

        .ready-meta .meta {
            font-size: .76rem;
            background: rgba(148, 163, 184, .08);
            border: 1px dashed rgba(148, 163, 184, .16);
            border-radius: 8px;
            padding: .2rem .45rem
        }

        .ready-actions {
            display: flex;
            gap: .5rem
        }

        .btn-mini {
            --bs-btn-padding-y: .3rem;
            --bs-btn-padding-x: .55rem;
            --bs-btn-font-size: .82rem;
            border-radius: .5rem
        }

        /* table -> cards mobile */
        .table thead th.sticky {
            position: sticky;
            top: 0;
            background: var(--panel, #0f172a);
            z-index: 2;
            box-shadow: 0 1px 0 0 var(--line, rgba(255, 255, 255, .08)) inset
        }

        @media (max-width:640px) {
            .table thead {
                display: none
            }

            .table {
                width: 100%
            }

            .table tbody {
                display: grid;
                gap: .6rem;
                padding: .6rem
            }

            .table tbody tr {
                display: flex;
                flex-direction: column;
                gap: .4rem;
                border: 1px solid var(--line);
                border-radius: 14px;
                background: var(--card);
                padding: .75rem .8rem
            }

            .td-row {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: .75rem
            }

            .td-label {
                font-size: .78rem;
                color: var(--muted)
            }

            .td-value {
                font-size: .92rem
            }

            .td-actions {
                margin-top: .25rem;
                display: flex;
                gap: .5rem;
                justify-content: flex-end
            }

            .card-head {
                display: flex;
                align-items: flex-start;
                justify-content: space-between;
                gap: .75rem;
                margin-bottom: .25rem
            }

            .card-head .left {
                min-width: 0
            }

            .card-head .bundle-label {
                font-size: .78rem;
                color: var(--muted);
                display: block
            }

            .card-head .bundle-code {
                font-weight: 700
            }

            .card-head .right {
                text-align: right
            }

            .card-head .qty {
                font-weight: 700
            }

            .card-sub {
                display: flex;
                gap: .5rem;
                flex-wrap: wrap;
                margin-top: .25rem
            }

            .card-sub .chip {
                border: 1px solid var(--line);
                border-radius: 999px;
                padding: .15rem .5rem;
                font-size: .75rem;
                color: var(--muted)
            }
        }

        /* form */
        .form-note {
            color: var(--muted);
            font-size: .85rem
        }

        .form-section-title {
            font-weight: 600;
            margin-bottom: .5rem
        }
    </style>
@endpush

@section('content')
    @php $isCreate = request('mode') === 'create'; @endphp

    <div class="d-flex align-items-center justify-content-between mb-3">
        <h1 class="h5 mb-0">
            {{ $isCreate ? 'Transfer Jahit • Form' : 'Transfer Jahit' }}
        </h1>
        <div class="d-flex gap-2">
            @if ($isCreate)
                <a href="{{ route('production.sewing.transfer.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            @else
                <a href="{{ route('production.sewing.transfer.index', ['mode' => 'create']) }}"
                    class="btn btn-primary btn-sm">
                    <i class="bi bi-send me-1"></i> Kirim Baru
                </a>
            @endif
        </div>
    </div>

    @if (!$isCreate)
        {{-- ======================
         MODE: INDEX (DAFTAR)
         ====================== --}}
        @if (isset($readyGroups) && $readyGroups->count())
            <div class="card mb-3">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <div class="fw-semibold">Group Bundle per Item</div>
                        <small class="text-muted">Klik grup untuk melihat daftar bundle</small>
                    </div>

                    <div class="row g-2 g-md-3">
                        @foreach ($readyGroups as $g)
                            @php $cid = 'grp_' . preg_replace('/[^A-Za-z0-9]+/', '_', $g->item_code); @endphp
                            <div class="col-12 col-sm-6 col-lg-4">
                                <div class="ready-chip">
                                    <div class="ready-head">
                                        <div class="ready-bundle">
                                            <span class="label">Item</span>
                                            <span class="code text-truncate"
                                                title="{{ $g->item_name }}">{{ $g->item_name }}</span>
                                        </div>
                                        <div class="ready-qty">
                                            <span class="label">Total Sisa</span>
                                            <span class="pill pill-received mono">{{ number_format($g->remain_total, 3) }}
                                                {{ $g->unit }}</span>
                                        </div>
                                    </div>

                                    <div class="ready-meta mt-2">
                                        <div class="meta">Bundle: {{ $g->bundle_count }}</div>
                                        <div class="meta mono">{{ $g->item_code }}</div>
                                    </div>

                                    <div class="ready-actions mt-2">
                                        <button class="btn btn-outline-light btn-sm w-100" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#{{ $cid }}">
                                            Lihat Bundle
                                        </button>
                                    </div>

                                    <div id="{{ $cid }}" class="collapse mt-2">
                                        {{-- MOBILE --}}
                                        <div class="d-grid gap-2 d-sm-none">
                                            @forelse ($g->bundles as $b)
                                                @php
                                                    $itemCode = $g->item_code;
                                                    if (!$itemCode && isset($b->bundle_code)) {
                                                        if (
                                                            preg_match(
                                                                '/^BSJ\-([A-Z0-9]+)\-\d{6}\-\d+$/',
                                                                $b->bundle_code,
                                                                $m,
                                                            )
                                                        ) {
                                                            $itemCode = $m[1];
                                                        }
                                                    }
                                                    $tgl =
                                                        $b->date ?? null
                                                            ? \Illuminate\Support\Carbon::parse($b->date)->format(
                                                                'd/m/Y',
                                                            )
                                                            : '—';
                                                    $linkCreate = route('production.sewing.transfer.index', [
                                                        'mode' => 'create',
                                                        'bundle' => $b->bundle_code,
                                                    ]);
                                                @endphp
                                                <div class="border rounded-3 p-2">
                                                    <div class="d-flex justify-content-between align-items-start">
                                                        <div class="me-2">
                                                            <div class="text-muted small">Tgl Cutting</div>
                                                            <div class="mono fw-semibold">{{ $tgl }}</div>
                                                            <div class="mt-1 d-flex flex-wrap gap-1">
                                                                <span class="badge bg-dark-subtle text-light mono"
                                                                    title="Item">{{ $itemCode ?? '—' }}</span>
                                                                @if ($b->bundle_code ?? false)
                                                                    <span class="badge bg-dark-subtle text-light mono"
                                                                        title="Bundle">{{ $b->bundle_code }}</span>
                                                                @endif
                                                                @if ($b->cutting_code ?? false)
                                                                    <span class="badge bg-dark-subtle text-light mono"
                                                                        title="Cutting Code">{{ $b->cutting_code }}</span>
                                                                @endif
                                                            </div>
                                                        </div>
                                                        <div class="text-end" style="min-width: 110px;">
                                                            <div class="pill pill-received mono mb-2">
                                                                {{ number_format($b->remain, 3) }} {{ $b->unit }}
                                                            </div>
                                                            <a class="btn btn-primary btn-sm w-100 mb-1"
                                                                href="{{ $linkCreate }}">Kirim</a>
                                                            <a class="btn btn-outline-light btn-sm w-100"
                                                                href="{{ isset($b->cutting_code) ? route('cutting.preview', $b->cutting_code) : '#' }}">
                                                                Detail
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            @empty
                                                <div class="text-muted small">Belum ada bundle siap dikirim untuk item ini.
                                                </div>
                                            @endforelse
                                        </div>

                                        {{-- DESKTOP --}}
                                        <div class="table-responsive d-none d-sm-block">
                                            <table class="table table-sm align-middle mb-0">
                                                <thead>
                                                    <tr>
                                                        <th>Tgl Cutting</th>
                                                        <th>Item</th>
                                                        <th class="text-end">Sisa</th>
                                                        <th class="text-end" style="width:1%;">Aksi</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @forelse ($g->bundles as $b)
                                                        @php
                                                            $itemCode = $g->item_code;
                                                            if (!$itemCode && isset($b->bundle_code)) {
                                                                if (
                                                                    preg_match(
                                                                        '/^BSJ\-([A-Z0-9]+)\-\d{6}\-\d+$/',
                                                                        $b->bundle_code,
                                                                        $m,
                                                                    )
                                                                ) {
                                                                    $itemCode = $m[1];
                                                                }
                                                            }
                                                            $tgl =
                                                                $b->date ?? null
                                                                    ? \Illuminate\Support\Carbon::parse(
                                                                        $b->date,
                                                                    )->format('d/m/Y')
                                                                    : '—';
                                                            $linkCreate = route('production.sewing.transfer.index', [
                                                                'mode' => 'create',
                                                                'bundle' => $b->bundle_code,
                                                            ]);
                                                        @endphp
                                                        <tr>
                                                            <td class="mono">{{ $tgl }}</td>
                                                            <td class="mono">{{ $itemCode ?? '—' }}</td>
                                                            <td class="text-end mono">{{ number_format($b->remain, 3) }}
                                                                {{ $b->unit }}</td>
                                                            <td class="text-end">
                                                                <div class="d-inline-flex align-items-center gap-2">
                                                                    @if ($b->bundle_code ?? false)
                                                                        <small
                                                                            class="text-muted mono">{{ $b->bundle_code }}</small>
                                                                    @endif
                                                                    <a class="btn btn-primary btn-mini"
                                                                        href="{{ $linkCreate }}">Kirim</a>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    @empty
                                                        <tr>
                                                            <td colspan="4" class="text-muted small">Belum ada bundle
                                                                siap dikirim untuk item ini.</td>
                                                        </tr>
                                                    @endforelse
                                                </tbody>
                                            </table>
                                        </div>

                                        <div class="d-grid mt-2">
                                            <button class="btn btn-outline-secondary btn-sm" data-bs-toggle="collapse"
                                                data-bs-target="#{{ $cid }}">Tutup</button>
                                        </div>
                                    </div> {{-- /collapse --}}
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @else
            <div class="alert alert-secondary">Belum ada bundle siap dikirim.</div>
        @endif
    @else
        {{-- ======================
         MODE: CREATE (FORM)
         ====================== --}}
        <form action="{{ route('production.sewing.transfer.store') }}" method="POST" class="card">
            @csrf
            <div class="card-body">
                {{-- Ringkasan bundle (jika prefill) --}}
                @if (!empty($prefillBundle))
                    <div class="mb-3">
                        <div class="form-section-title">Bundle Terpilih</div>
                        <div class="row g-2">
                            <div class="col-12 col-md-4">
                                <label class="form-label">Bundle Code</label>
                                <input type="text" class="form-control mono" name="cutting_output_code"
                                    value="{{ $prefillBundle->bundle_code ?? '' }}" readonly>
                            </div>
                            <div class="col-6 col-md-2">
                                <label class="form-label">Item</label>
                                <input type="text" class="form-control mono"
                                    value="{{ $prefillBundle->item_code ?? '' }}" readonly>
                            </div>
                            <div class="col-6 col-md-3">
                                <label class="form-label">Sisa Siap</label>
                                <input type="text" class="form-control mono"
                                    value="{{ isset($prefillBundle->remain) ? number_format($prefillBundle->remain, 3) : '' }} {{ $prefillBundle->unit ?? '' }}"
                                    readonly>
                            </div>
                            <div class="col-6 col-md-3">
                                <label class="form-label">Tgl Cutting</label>
                                <input type="text" class="form-control mono"
                                    value="{{ isset($prefillBundle->date) ? \Illuminate\Support\Carbon::parse($prefillBundle->date)->format('d/m/Y') : '' }}"
                                    readonly>
                            </div>
                            @if (!empty($prefillBundle->cutting_code))
                                <div class="col-12">
                                    <a class="small" href="{{ route('cutting.preview', $prefillBundle->cutting_code) }}"
                                        target="_blank">Lihat detail cutting ({{ $prefillBundle->cutting_code }})</a>
                                </div>
                            @endif
                        </div>
                    </div>
                @endif

                {{-- Field utama --}}
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">Tgl Kirim</label>
                        <input type="date" class="form-control" name="date"
                            value="{{ old('date', now()->toDateString()) }}" required>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Operator (Kode)</label>
                        <input type="text" class="form-control mono" name="employee_code"
                            value="{{ old('employee_code') }}" placeholder="MRF" required>
                        <div class="form-note">Wajib ada di tabel employees (kolom code).</div>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Qty Dikirim</label>
                        @php $maxRemain = isset($prefillBundle->remain) ? (float)$prefillBundle->remain : null; @endphp
                        <input type="number" step="0.001" min="0.001"
                            @if ($maxRemain) max="{{ $maxRemain }}" @endif class="form-control mono"
                            name="qty" value="{{ old('qty') }}" required>
                        <div class="form-note">Tidak boleh melebihi sisa bundle.</div>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Unit</label>
                        <input type="text" class="form-control mono" name="unit"
                            value="{{ old('unit', $prefillBundle->unit ?? 'pcs') }}" required>
                    </div>

                    {{-- Hidden cutting_output_code jika belum ada dari prefill --}}
                    @if (empty($prefillBundle))
                        <div class="col-md-6">
                            <label class="form-label">Bundle Code (cutting_output_code)</label>
                            <input type="text" class="form-control mono" name="cutting_output_code"
                                value="{{ old('cutting_output_code', request('bundle')) }}" required>
                        </div>
                    @endif

                    <div class="col-12">
                        <label class="form-label">Catatan</label>
                        <textarea class="form-control" name="note" rows="2" placeholder="Opsional">{{ old('note') }}</textarea>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Status</label>
                        <select class="form-select" name="status" required>
                            @foreach (['sent' => 'Terkirim (ke operator)', 'received' => 'Diterima operator'] as $val => $label)
                                <option value="{{ $val }}" @selected(old('status') === $val)>{{ $label }}
                                </option>
                            @endforeach
                        </select>
                        <div class="form-note">Gunakan <b>sent</b> saat serah-terima dibuat, <b>received</b> saat operator
                            sudah terima.</div>
                    </div>
                </div>
            </div>
            <div class="card-footer d-flex justify-content-between">
                <a href="{{ route('production.sewing.transfer.index') }}" class="btn btn-outline-secondary">Batal</a>
                <button class="btn btn-primary" type="submit">
                    <i class="bi bi-send-check me-1"></i> Simpan & Buat Serah Terima
                </button>
            </div>
        </form>
    @endif
@endsection
