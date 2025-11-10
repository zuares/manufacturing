@extends('layouts.app')

@section('title', 'Invoice Pembelian • Edit')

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

        .mono {
            font-variant-numeric: tabular-nums;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono"
        }

        .table thead th.sticky {
            position: sticky;
            top: 0;
            background: #0f172a;
            z-index: 2
        }

        .row-hover tbody tr:hover {
            background: #0e1628
        }

        .required::after {
            content: "*";
            color: #f87171;
            margin-left: 3px
        }

        .btn-icon {
            padding: .35rem .55rem
        }
    </style>
@endpush

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h1 class="h5 mb-0">Edit Invoice: <span class="mono">{{ $invoice->code }}</span></h1>
        <a href="{{ route('purchasing.index') }}" class="btn btn-outline-light">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <form action="{{ route('purchasing.update', $invoice) }}" method="POST" id="invoiceForm" class="card">
        @csrf
        @method('PUT')

        <div class="card-body">
            {{-- ===== Header ===== --}}
            <div class="row g-3">
                {{-- Supplier --}}
                <div class="col-md-6">
                    <label class="form-label required">Supplier</label>
                    <select name="supplier_code" class="form-select @error('supplier_code') is-invalid @enderror" required
                        {{ $invoice->status === 'posted' ? 'disabled' : '' }}>
                        @foreach ($suppliers as $s)
                            <option value="{{ $s->code }}" @selected(old('supplier_code', $invoice->supplier_code) == $s->code)>
                                {{ $s->name }} ({{ $s->code }})
                            </option>
                        @endforeach
                    </select>
                    @error('supplier_code')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    @if ($invoice->status === 'posted')
                        <input type="hidden" name="supplier_code"
                            value="{{ old('supplier_code', $invoice->supplier_code) }}">
                    @endif
                </div>

                {{-- Tanggal --}}
                <div class="col-md-3">
                    <label class="form-label required">Tanggal</label>
                    <input type="date" name="date"
                        value="{{ old('date', \Illuminate\Support\Carbon::parse($invoice->date)->toDateString()) }}"
                        class="form-control @error('date') is-invalid @enderror" required
                        {{ $invoice->status === 'posted' ? 'readonly' : '' }}>
                    @error('date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Status --}}
                @php $STAT_POSTED = 'posted'; @endphp
                <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select" {{ $invoice->status === $STAT_POSTED ? 'disabled' : '' }}>
                        <option value="draft" @selected(old('status', $invoice->status) === 'draft')>Draft</option>
                        <option value="posted" @selected(old('status', $invoice->status) === 'posted')>Posted</option>
                    </select>
                    @if ($invoice->status === $STAT_POSTED)
                        {{-- agar nilai status tetap terkirim walau select disabled --}}
                        <input type="hidden" name="status" value="{{ $STAT_POSTED }}">
                    @endif
                </div>
                {{-- Pajak --}}
                <div class="col-md-3">
                    <label class="form-label">Pajak (Rp)</label>
                    <input type="number" name="tax" step="1" min="0"
                        value="{{ old('tax', (int) $invoice->tax) }}"
                        class="form-control mono @error('tax') is-invalid @enderror"
                        {{ $invoice->status === 'posted' ? 'readonly' : '' }}>
                    @error('tax')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Catatan --}}
                <div class="col-12">
                    <label class="form-label">Catatan</label>
                    <textarea name="note" rows="2" class="form-control @error('note') is-invalid @enderror"
                        placeholder="Catatan tambahan (opsional)" {{ $invoice->status === 'posted' ? 'readonly' : '' }}>{{ old('note', $invoice->note) }}</textarea>
                    @error('note')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            {{-- ===== Lines ===== --}}
            <hr class="border-secondary my-4">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <h2 class="h6 mb-0">Detail Barang</h2>
                @if ($invoice->status !== 'posted')
                    <div>
                        <button type="button" class="btn btn-outline-light btn-sm" id="btnAddRow">
                            <i class="bi bi-plus-lg me-1"></i> Tambah Baris
                        </button>
                    </div>
                @endif
            </div>

            <div class="table-responsive">
                <table class="table align-middle mb-0 row-hover">
                    <thead>
                        <tr>
                            <th class="sticky" style="width:36%;">Item</th>
                            <th class="sticky text-center" style="width:10%;">UOM</th>
                            <th class="sticky text-end" style="width:14%;">Qty</th>
                            <th class="sticky text-end" style="width:20%;">Harga (Rp)</th>
                            <th class="sticky text-end" style="width:16%;">Subtotal</th>
                            <th class="sticky text-center" style="width:6%;"></th>
                        </tr>
                    </thead>
                    <tbody id="linesBody">
                        @php
                            $oldLines = old('lines');
                            $rows =
                                $oldLines ??
                                $invoice->lines
                                    ->map(
                                        fn($l) => [
                                            'item_code' => $l->item_code,
                                            'unit' => $l->unit,
                                            'qty' => (float) $l->qty,
                                            'price' => (float) $l->unit_cost, // form pakai 'price', DB simpan ke unit_cost
                                        ],
                                    )
                                    ->toArray();
                        @endphp

                        @foreach ($rows as $i => $row)
                            @php
                                $item = $items->firstWhere('code', $row['item_code'] ?? null);
                                $uom = $row['unit'] ?? ($item->uom ?? 'pcs');
                            @endphp
                            <tr class="line">
                                <td>
                                    <select name="lines[{{ $i }}][item_code]"
                                        class="form-select item-select @error("lines.$i.item_code") is-invalid @enderror"
                                        {{ $invoice->status === 'posted' ? 'disabled' : '' }} required>
                                        <option value="">— Pilih Item —</option>
                                        @foreach ($items as $it)
                                            <option value="{{ $it->code }}" data-uom="{{ $it->uom ?? 'pcs' }}"
                                                @selected(($row['item_code'] ?? null) === $it->code)>
                                                {{ $it->name }} ({{ $it->code }})
                                            </option>
                                        @endforeach
                                    </select>
                                    @error("lines.$i.item_code")
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    @if ($invoice->status === 'posted')
                                        <input type="hidden" name="lines[{{ $i }}][item_code]"
                                            value="{{ $row['item_code'] ?? '' }}">
                                    @endif
                                </td>

                                <td class="text-center">
                                    <span class="badge rounded-pill bg-secondary uom-badge">{{ $uom }}</span>
                                </td>

                                <td class="text-end">
                                    <input type="number" name="lines[{{ $i }}][qty]" step="0.001"
                                        min="0.001" value="{{ $row['qty'] ?? '' }}"
                                        class="form-control form-control-sm mono qty-input @error("lines.$i.qty") is-invalid @enderror"
                                        {{ $invoice->status === 'posted' ? 'readonly' : '' }} required>
                                    @error("lines.$i.qty")
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </td>

                                <td class="text-end">
                                    <input type="number" name="lines[{{ $i }}][price]" step="1"
                                        min="0" value="{{ $row['price'] ?? '' }}"
                                        class="form-control form-control-sm mono price-input @error("lines.$i.price") is-invalid @enderror"
                                        {{ $invoice->status === 'posted' ? 'readonly' : '' }} required>
                                    @error("lines.$i.price")
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </td>

                                <td class="text-end mono subtotal-cell">0</td>

                                <td class="text-center">
                                    @if ($invoice->status !== 'posted')
                                        <button type="button" class="btn btn-outline-danger btn-sm btn-icon btnRemoveRow"
                                            title="Hapus">
                                            <i class="bi bi-x-lg"></i>
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>

                    <tfoot>
                        <tr>
                            <td colspan="4" class="text-end text-muted">Subtotal</td>
                            <td class="text-end mono" id="tfSubtotal">0</td>
                            <td></td>
                        </tr>
                        <tr>
                            <td colspan="4" class="text-end text-muted">Pajak</td>
                            <td class="text-end mono" id="tfTax">0</td>
                            <td></td>
                        </tr>
                        <tr>
                            <td colspan="4" class="text-end fw-semibold">Grand Total</td>
                            <td class="text-end mono fw-semibold" id="tfGrand">0</td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>


        <div class="card-footer d-flex gap-2 justify-content-end">
            {{-- Simpan (PUT ke purchasing.update) --}}
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save me-1"></i> Simpan Perubahan
            </button>

        </div>
    </form>



@endsection

@push('scripts')
    {{-- Template baris baru (untuk tambah baris) --}}
    <template id="rowTemplate">
        <tr class="line">
            <td>
                <select class="form-select item-select" name="__REPLACE_ITEM_NAME__" required>
                    <option value="">— Pilih Item —</option>
                    @foreach ($items as $it)
                        <option value="{{ $it->code }}" data-uom="{{ $it->uom ?? 'pcs' }}">{{ $it->name }}
                            ({{ $it->code }})
                        </option>
                    @endforeach
                </select>
            </td>
            <td class="text-center"><span class="badge rounded-pill bg-secondary uom-badge">pcs</span></td>
            <td class="text-end"><input type="number" step="0.001" min="0.001"
                    class="form-control form-control-sm mono qty-input" name="__REPLACE_QTY_NAME__" required></td>
            <td class="text-end"><input type="number" step="1" min="0"
                    class="form-control form-control-sm mono price-input" name="__REPLACE_PRICE_NAME__" required></td>
            <td class="text-end mono subtotal-cell">0</td>
            <td class="text-center">
                <button type="button" class="btn btn-outline-danger btn-sm btn-icon btnRemoveRow" title="Hapus">
                    <i class="bi bi-x-lg"></i>
                </button>
            </td>
        </tr>
    </template>

    <script>
        (function() {
            const isPosted = {{ $invoice->status === 'posted' ? 'true' : 'false' }};
            const $linesBody = document.getElementById('linesBody');
            const $btnAdd = document.getElementById('btnAddRow');
            const $tmpl = document.getElementById('rowTemplate');

            const fmt = n => 'Rp ' + Number(n || 0).toLocaleString('id-ID', {
                maximumFractionDigits: 0
            });

            // Reindex name attributes
            function reindex() {
                [...$linesBody.querySelectorAll('tr.line')].forEach((tr, i) => {
                    const sel = tr.querySelector('.item-select');
                    const qty = tr.querySelector('.qty-input');
                    const price = tr.querySelector('.price-input');
                    sel.name = `lines[${i}][item_code]`;
                    qty.name = `lines[${i}][qty]`;
                    price.name = `lines[${i}][price]`;
                });
                recalc();
            }

            // Recalculate totals
            function recalc() {
                let subtotal = 0;
                [...$linesBody.querySelectorAll('tr.line')].forEach(tr => {
                    const qty = parseFloat(tr.querySelector('.qty-input')?.value || 0);
                    const price = parseFloat(tr.querySelector('.price-input')?.value || 0);
                    const sub = qty * price;
                    subtotal += sub;
                    tr.querySelector('.subtotal-cell').textContent = fmt(sub);
                });
                const tax = parseFloat(document.querySelector('[name="tax"]')?.value ||
                    {{ (int) old('tax', (int) $invoice->tax) }});
                document.getElementById('tfSubtotal').textContent = fmt(subtotal);
                document.getElementById('tfTax').textContent = fmt(tax);
                document.getElementById('tfGrand').textContent = fmt(subtotal + tax);
            }

            function wireRow(tr) {
                const itemSel = tr.querySelector('.item-select');
                if (itemSel) {
                    itemSel.addEventListener('change', e => {
                        const uom = e.target.selectedOptions[0]?.dataset.uom || 'pcs';
                        tr.querySelector('.uom-badge').textContent = uom;
                    });
                }
                const q = tr.querySelector('.qty-input');
                const p = tr.querySelector('.price-input');
                if (q) q.addEventListener('input', recalc);
                if (p) p.addEventListener('input', recalc);
                const del = tr.querySelector('.btnRemoveRow');
                if (del) del.addEventListener('click', () => {
                    tr.remove();
                    if ($linesBody.children.length === 0) {
                        addRow();
                    }
                    reindex();
                });
            }

            function addRow() {
                const html = $tmpl.content.cloneNode(true);
                const tr = html.querySelector('tr');
                // temp names, will be replaced by reindex
                tr.querySelector('.item-select').name = '__tmp_item__';
                tr.querySelector('.qty-input').name = '__tmp_qty__';
                tr.querySelector('.price-input').name = '__tmp_price__';
                $linesBody.appendChild(html);
                const appended = $linesBody.querySelector('tr.line:last-child');
                wireRow(appended);
                reindex();
            }

            // Init existing rows
            [...$linesBody.querySelectorAll('tr.line')].forEach(wireRow);
            reindex();

            if (!isPosted && $btnAdd) {
                $btnAdd.addEventListener('click', addRow);
            }
            const taxInput = document.querySelector('[name="tax"]');
            if (taxInput) taxInput.addEventListener('input', recalc);
        })();
    </script>
@endpush
