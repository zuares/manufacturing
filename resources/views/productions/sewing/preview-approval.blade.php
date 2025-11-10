@extends('layouts.app')
@section('title', 'Preview Transfer Jahit • ' . $transfer->code)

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
    </style>
@endpush

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h5 mb-0">Preview Transfer Jahit — <b class="mono">{{ $transfer->code }}</b></h1>
        <div>
            <a href="{{ route('production.sewing.transfer.index') }}" class="btn btn-sm btn-outline-secondary">Kembali</a>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-7">
            <div class="card mb-3">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div class="small text-muted">Status</div>
                        @php
                            $statusClass =
                                [
                                    'sent' => 'pill-sent',
                                    'received' => 'pill-received',
                                    'done' => 'pill-done',
                                ][$transfer->status] ?? 'pill-sent';
                        @endphp
                        <span class="pill {{ $statusClass }}">{{ strtoupper($transfer->status) }}</span>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-2">
                            <div class="small text-muted">Tanggal</div>
                            <div class="mono">{{ \Illuminate\Support\Carbon::parse($transfer->date)->toDateString() }}
                            </div>
                        </div>
                        <div class="col-md-6 mb-2">
                            <div class="small text-muted">Operator</div>
                            <div>{{ $transfer->employee?->name ?? $transfer->employee_code }}</div>
                        </div>
                    </div>

                    <hr class="my-3">

                    <div class="row">
                        <div class="col-md-6 mb-2">
                            <div class="small text-muted">Bundle (BSJ)</div>
                            <div class="mono">{{ $transfer->cutting_output_code }}</div>
                        </div>
                        <div class="col-md-6 mb-2">
                            <div class="small text-muted">Item</div>
                            <div>{{ $transfer->cuttingOutput?->item?->name ?? $transfer->cuttingOutput?->item_code }}</div>
                        </div>
                    </div>

                    <div class="row align-items-end">
                        <div class="col-md-4 mb-2">
                            <div class="small text-muted">Qty Bundle</div>
                            <div class="mono">{{ (float) ($transfer->cuttingOutput?->qty ?? 0) }}</div>
                        </div>
                        <div class="col-md-3 mb-2">
                            <div class="small text-muted">Unit Bundle</div>
                            <div class="mono">{{ $transfer->cuttingOutput?->unit ?? 'pcs' }}</div>
                        </div>
                        <div class="col-md-5 mb-2">
                            <div class="small text-muted">Status Bundle</div>
                            <div class="mono">{{ $transfer->cuttingOutput?->status ?? '-' }}</div>
                        </div>
                    </div>

                    <div class="mt-3">
                        <div class="small text-muted">Catatan</div>
                        <div class="mono">{{ $transfer->note ?? '—' }}</div>
                    </div>
                </div>
            </div>

            @if (isset($mutations) && $mutations->count())
                <div class="card">
                    <div class="card-body">
                        <div class="fw-semibold mb-2">Mutasi Terkait</div>
                        <div class="table-responsive">
                            <table class="table table-sm align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th class="text-nowrap">Tanggal</th>
                                        <th>Item</th>
                                        <th class="text-end">IN</th>
                                        <th class="text-end">OUT</th>
                                        <th>Unit</th>
                                        <th>Note</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($mutations as $m)
                                        <tr>
                                            <td class="mono text-nowrap">
                                                {{ \Illuminate\Support\Carbon::parse($m->date)->toDateString() }}</td>
                                            <td class="mono">{{ $m->item_code }}</td>
                                            <td class="mono text-end">{{ (float) $m->qty_in }}</td>
                                            <td class="mono text-end">{{ (float) $m->qty_out }}</td>
                                            <td class="mono">{{ $m->unit }}</td>
                                            <td class="small">{{ $m->note }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="help mt-2">Mutasi di atas otomatis disinkron saat kamu menyimpan perubahan.</div>
                    </div>
                </div>
            @endif
        </div>

        <div class="col-lg-5">
            {{-- Form revisi ringan sebelum DONE --}}
            <form method="post" action="{{ route('production.sewing.preview.submit', $transfer->code) }}" class="card">
                @csrf
                <div class="card-body">
                    <div class="fw-semibold mb-2">Revisi Cepat</div>
                    <div class="row g-2">
                        <div class="col-md-6">
                            <label class="form-label">Qty Transfer</label>
                            <input type="number" step="0.001" min="0.001" name="qty"
                                value="{{ old('qty', (float) $transfer->qty) }}"
                                class="form-control @error('qty') is-invalid @enderror">
                            @error('qty')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Unit</label>
                            <input type="text" name="unit" value="{{ old('unit', $transfer->unit) }}"
                                class="form-control @error('unit') is-invalid @enderror">
                            @error('unit')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label">Catatan</label>
                            <textarea name="note" class="form-control" rows="2" placeholder="Opsional...">{{ old('note', $transfer->note) }}</textarea>
                        </div>
                    </div>

                    <div class="d-flex gap-2 mt-3">
                        <button class="btn btn-primary">Simpan Perubahan</button>
                        <a href="{{ route('production.sewing.transfer.receive', $transfer->code) }}"
                            class="btn btn-outline-warning"
                            onclick="return confirm('Tandai DITERIMA oleh operator?')">Tandai Received</a>

                        @if ($transfer->status !== 'done')
                            <a href="{{ route('production.sewing.transfer.done', $transfer->code) }}"
                                class="btn btn-outline-success" onclick="return confirm('Tandai SELESAI JAHIT?')">Tandai
                                Done</a>
                        @endif
                    </div>

                    <div class="help mt-2">Gunakan "Simpan Perubahan" untuk update angka tanpa menutup dokumen.</div>
                </div>
            </form>
        </div>
    </div>
@endsection
