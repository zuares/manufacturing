@extends('layouts.app')

@section('title', 'Preview Cutting • ' . $cutting->code)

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

        .toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem
        }

        .toolbar .actions {
            display: flex;
            gap: .5rem;
            flex-wrap: wrap
        }

        .btn-mini {
            --bs-btn-padding-y: .3rem;
            --bs-btn-padding-x: .6rem;
            --bs-btn-font-size: .82rem;
            --bs-btn-border-radius: .5rem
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

        .kcell {
            display: flex;
            align-items: center;
            gap: .35rem;
            justify-content: flex-end
        }

        .kbtn {
            border: 1px solid var(--line);
            background: transparent;
            border-radius: .5rem;
            padding: .15rem .45rem;
            font-size: .8rem;
            line-height: 1
        }

        .kbtn:active {
            transform: scale(.98)
        }

        .hint {
            font-size: .85rem
        }

        .footerbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem
        }
    </style>
@endpush

@section('content')
    {{-- Toolbar atas --}}
    <div class="toolbar mb-3">
        <div>
            <h1 class="h5 mb-1">Preview Hasil Cutting — <b class="mono">{{ $cutting->code }}</b></h1>
            <div class="muted small">Periksa & rapikan qty sebelum menutup sebagai <b>DONE</b>.</div>
        </div>
        <div class="actions">
            <a href="{{ route('cutting.show', $cutting->code) }}" class="btn btn-outline-secondary btn-mini">Kembali</a>
            <button form="formPreview" class="btn btn-primary btn-mini">
                <i class="bi bi-save me-1"></i> Simpan
            </button>
        </div>
    </div>

    {{-- Form --}}
    <form id="formPreview" method="post" action="{{ route('cutting.preview.submit', $cutting->code) }}">
        @csrf
        <div class="card">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="sticky">Bundle</th>
                            <th class="sticky">Item</th>
                            <th class="sticky text-end" style="width:180px;">Qty</th>
                            <th class="sticky" style="width:80px;">Unit</th>
                            <th class="sticky" style="width:30%;">Catatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($outputs as $o)
                            <tr>
                                <input type="hidden" name="outputs[{{ $loop->index }}][id]" value="{{ $o->id }}">
                                <td class="mono">{{ $o->bundle_code }}</td>
                                <td>
                                    <div class="mono">{{ $o->item_code }}</div>
                                    <div class="muted small">{{ $o->item->name ?? '' }}</div>
                                </td>
                                <td>
                                    <div class="kcell">
                                        <button type="button" class="kbtn" data-step="-1"
                                            aria-label="Kurangi 1">−</button>
                                        <input type="number" step="0.001" min="0"
                                            name="outputs[{{ $loop->index }}][qty]" value="{{ $o->qty }}"
                                            class="form-control form-control-sm text-end mono qty-input"
                                            style="max-width:110px" required>
                                        <button type="button" class="kbtn" data-step="1"
                                            aria-label="Tambah 1">+</button>
                                    </div>
                                </td>
                                <td class="mono">{{ $o->unit }}</td>
                                <td>
                                    <input type="text" name="outputs[{{ $loop->index }}][note]"
                                        value="{{ $o->note }}" class="form-control form-control-sm"
                                        placeholder="Catatan (opsional)">
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Footer bar --}}
            <div class="card-footer bg-transparent footerbar">
                <div class="muted hint">
                    Tekan <b>/</b> untuk fokus pencarian browser, <b>Enter</b> pada kolom Qty akan pindah ke baris
                    berikutnya.
                </div>
                <div>
                    <button class="btn btn-primary btn-mini">
                        <i class="bi bi-save me-1"></i> Simpan Perubahan
                    </button>
                </div>
            </div>
        </div>
    </form>

    <div class="alert alert-info mt-3">
        <i class="bi bi-info-circle me-1"></i>
        Setelah menyimpan perubahan, buka halaman detail & ubah status ke <b>DONE</b> untuk menutup proses cutting (mutasi
        IN hasil akan dibuat).
    </div>

    <script>
        // Auto-focus qty pertama
        const qtyInputs = Array.from(document.querySelectorAll('.qty-input'));
        if (qtyInputs.length) {
            qtyInputs[0].focus();
            qtyInputs[0].select();
        }

        // Enter → lompat ke qty berikutnya
        qtyInputs.forEach((el, idx) => {
            el.addEventListener('keydown', (e) => {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    const next = qtyInputs[idx + 1];
                    if (next) {
                        next.focus();
                        next.select();
                    }
                }
            });
        });

        // Tombol +/- 1
        document.querySelectorAll('.kbtn').forEach(btn => {
            btn.addEventListener('click', () => {
                const step = parseFloat(btn.dataset.step || '0');
                const input = btn.closest('.kcell').querySelector('.qty-input');
                const cur = parseFloat(input.value || '0') || 0;
                const next = Math.max(0, cur + step);
                input.value = next.toFixed(3);
                input.dispatchEvent(new Event('change'));
            });
        });
    </script>
@endsection
