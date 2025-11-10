@extends('layouts.app')
@section('title', 'Approval • Cutting ' . $cutting->code)

@push('head')
    <style>
        :root {
            --radius: 16px;
        }

        .card {
            background: var(--card);
            border: 1px solid var(--line);
            border-radius: var(--radius)
        }

        .mono {
            font-variant-numeric: tabular-nums;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono"
        }

        .muted {
            color: var(--muted, #94a3b8)
        }

        .pill {
            border-radius: 999px;
            padding: .18rem .6rem;
            font-size: .75rem;
            border: 1px solid transparent;
            line-height: 1.2
        }

        .pill-inp {
            background: rgba(59, 130, 246, .12);
            border-color: rgba(59, 130, 246, .28);
            color: #93c5fd
        }

        .pill-done {
            background: rgba(16, 185, 129, .12);
            border-color: rgba(16, 185, 129, .28);
            color: #6ee7b7
        }

        .table thead th.sticky {
            position: sticky;
            top: 0;
            background: var(--panel, #0f172a);
            z-index: 2;
            box-shadow: 0 1px 0 0 var(--line, rgba(255, 255, 255, .08)) inset
        }

        .table tbody tr {
            border-bottom: 1px solid rgba(255, 255, 255, .06)
        }

        .mini {
            --bs-btn-padding-y: .25rem;
            --bs-btn-padding-x: .5rem;
            --bs-btn-font-size: .82rem;
            border-radius: .5rem
        }

        .hint {
            font-size: .85rem;
            color: var(--muted)
        }
    </style>
@endpush

@section('content')
    <div class="d-flex justify-content-between align-items-start mb-3">
        <div>
            <h1 class="h5 mb-1">Approval Cutting — <span class="mono">{{ $cutting->code }}</span></h1>
            <div class="small muted">
                PIC: <b>{{ $cutting->pic->name ?? $cutting->pic_code }}</b> •
                Mulai: {{ $cutting->date_start?->format('Y-m-d') ?: '—' }}
            </div>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span>Status:</span>
            @if ($cutting->status === 'done')
                <span class="pill pill-done">done</span>
            @else
                <span class="pill pill-inp">in_progress</span>
            @endif
            <a href="{{ route('cutting.show', $cutting->code) }}" class="btn btn-outline-secondary btn-sm">Detail</a>
        </div>
    </div>

    {{-- MATERIAL RINGKAS --}}
    <div class="card mb-3">
        <div class="card-body">
            <div class="fw-semibold mb-2">Ringkasan Pemakaian Kain (per LOT)</div>
            <div class="table-responsive">
                <table class="table table-sm align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="sticky">LOT</th>
                            <th class="sticky">Item</th>
                            <th class="sticky text-end">Qty Pakai</th>
                            <th class="sticky">UOM</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($materials as $m)
                            @php $lot = $lots[$m->lot_code] ?? null; @endphp
                            <tr>
                                <td class="mono">{{ $m->lot_code }}</td>
                                <td>{{ $lot?->item_code ?? '—' }}</td>
                                <td class="text-end mono">
                                    {{ rtrim(rtrim(number_format($m->qty_used_total, 3, '.', ''), '0'), '.') }}
                                </td>
                                <td>{{ $m->unit ?? ($lot?->unit ?? 'kg') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center muted py-3">Tidak ada data pemakaian kain.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="hint mt-2">
                * OUT kain sudah dipost saat status <b>in_progress</b>. Periksa kuantitas & LOT bila diperlukan pada halaman
                detail cutting.
            </div>
        </div>
    </div>

    {{-- FORM REVIEW OUTPUT --}}
    <form method="post" action="{{ route('cutting.preview.submit', $cutting->code) }}" class="card mb-3">
        @csrf
        <div class="card-body d-flex justify-content-between align-items-center">
            <div>
                <div class="fw-semibold">Review Hasil Bundling</div>
                <div class="hint">Koreksi qty atau catatan jika diperlukan sebelum diset <b>DONE</b>.</div>
            </div>
            <button class="btn btn-primary btn-sm">
                <i class="bi bi-save me-1"></i> Simpan Perubahan
            </button>
        </div>

        <div class="table-responsive">
            <table class="table table-sm align-middle mb-0">
                <thead>
                    <tr>
                        <th class="sticky">Bundle</th>
                        <th class="sticky">Item</th>
                        <th class="sticky text-end" style="width:160px;">Qty</th>
                        <th class="sticky" style="width:100px;">UOM</th>
                        <th class="sticky">Catatan</th>
                    </tr>
                </thead>
                <tbody>
                    @php $totalQty = 0; @endphp
                    @forelse($outputs as $o)
                        @php $totalQty += (float)$o->qty; @endphp
                        <tr>
                            <td class="mono">
                                <input type="hidden" name="outputs[{{ $o->id }}][id]" value="{{ $o->id }}">
                                {{ $o->bundle_code }}
                            </td>
                            <td>{{ $o->item?->name ?? $o->item_code }}</td>
                            <td>
                                <input type="number" step="0.001" min="0"
                                    name="outputs[{{ $o->id }}][qty]" value="{{ (float) $o->qty }}"
                                    class="form-control text-end">
                            </td>
                            <td>{{ $o->unit ?? 'pcs' }}</td>
                            <td><input type="text" name="outputs[{{ $o->id }}][note]"
                                    value="{{ $o->note }}" class="form-control" placeholder="Opsional"></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center muted py-4">Belum ada output.</td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="2" class="text-end fw-semibold">Total Qty</td>
                        <td class="text-end mono">{{ rtrim(rtrim(number_format($totalQty, 3, '.', ''), '0'), '.') }}</td>
                        <td colspan="2"></td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="card-body border-top d-flex justify-content-between align-items-center">
            <div class="hint">
                * Setelah diset <b>DONE</b>, sistem akan membuat <b>IN stok</b> untuk total output yang tersimpan.
            </div>
            <button class="btn btn-primary btn-sm">
                <i class="bi bi-save me-1"></i> Simpan Perubahan
            </button>
        </div>
    </form>

    {{-- APPROVAL ACTIONS --}}
    <div class="card">
        <div class="card-body d-flex flex-wrap gap-2 justify-content-between align-items-center">
            <div class="hint">
                Pastikan kuantitas akhir sudah benar. Klik <b>Approve & Selesai</b> untuk menutup cutting ini.
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('cutting.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>

                {{-- tetap in_progress (tidak mengubah status) --}}
                <a href="{{ route('cutting.show', $cutting->code) }}" class="btn btn-outline-warning btn-sm">
                    Tetap In Progress
                </a>

                {{-- approve → DONE --}}
                @if ($cutting->status !== 'done')
                    <form action="{{ route('cutting.updateStatus', $cutting->code) }}" method="post"
                        onsubmit="return confirm('Setujui & selesai? IN stok akan dibuat berdasarkan qty di atas.')"
                        class="d-inline">
                        @csrf @method('PUT')
                        <input type="hidden" name="status" value="done">
                        <button class="btn btn-success btn-sm">
                            <i class="bi bi-check2-circle me-1"></i> Approve & Selesai
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
@endsection
