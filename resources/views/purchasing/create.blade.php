@extends('layouts.app')

@section('title', 'Invoice Pembelian • Buat Baru')

@push('head')
    <style>
        .card {
            background: var(--card);
            border: 1px solid var(--line);
            border-radius: 14px
        }

        .mono {
            font-variant-numeric: tabular-nums;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono"
        }

        .table thead th.sticky {
            position: sticky;
            top: 0;
            background: var(--panel, #0f172a);
            z-index: 2;
            box-shadow: 0 1px 0 0 var(--line) inset
        }

        .row-hover tbody tr:hover {
            background: #0e1628
        }

        .form-label {
            color: var(--muted);
            font-size: .9rem
        }

        .required::after {
            content: '*';
            color: #f87171;
            margin-left: 3px
        }

        .btn-icon {
            padding: .35rem .55rem
        }

        .uom-badge {
            font-size: .75rem
        }
    </style>
@endpush

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h1 class="h5 mb-0">Buat Invoice Pembelian</h1>
        <a href="{{ route('purchasing.index') }}" class="btn btn-outline-light">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <form action="{{ route('purchasing.store') }}" method="POST" class="card" id="invoiceForm">
        @csrf

        <div class="card-body">
            {{-- ===== Header ===== --}}
            <div class="row g-3">
                {{-- Supplier --}}
                <div class="col-md-6">
                    <label class="form-label required">Supplier</label>
                    <select name="supplier_code" class="form-select @error('supplier_code') is-invalid @enderror" required
                        id="supplierSelect">
                        <option value="">— Pilih Supplier —</option>
                        @foreach ($suppliers as $s)
                            <option value="{{ $s->code }}" @selected(old('supplier_code') == $s->code)>
                                {{ $s->name }} ({{ $s->code }})
                            </option>
                        @endforeach
                    </select>
                    @error('supplier_code')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Tanggal --}}
                <div class="col-md-3">
                    <label class="form-label required">Tanggal</label>
                    <input type="date" name="date" value="{{ old('date', now()->toDateString()) }}"
                        class="form-control @error('date') is-invalid @enderror" required>
                    @error('date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Pajak --}}
                <div class="col-md-3">
                    <label class="form-label">Pajak (Rp)</label>
                    <input type="number" name="tax" step="1" min="0" value="{{ old('tax', 0) }}"
                        class="form-control mono @error('tax') is-invalid @enderror" id="taxInput">
                    @error('tax')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Catatan --}}
                <div class="col-12">
                    <label class="form-label">Catatan</label>
                    <textarea name="note" rows="2" class="form-control @error('note') is-invalid @enderror"
                        placeholder="Catatan tambahan (opsional)">{{ old('note') }}</textarea>
                    @error('note')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            {{-- ===== Lines ===== --}}
            <hr class="border-secondary my-4">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <h2 class="h6 mb-0">Detail Barang</h2>
                <div>
                    <button type="button" class="btn btn-outline-light btn-sm" id="btnAddRow">
                        <i class="bi bi-plus-lg me-1"></i> Tambah Baris
                    </button>
                </div>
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
                            <th class="sticky text-center" style="width:4%;"></th>
                        </tr>
                    </thead>
                    <tbody id="linesBody">
                        @php
                            $oldLines = old('lines', [
                                // baris awal default kosong
                                ['item_code' => '', 'qty' => '', 'price' => ''],
                            ]);
                        @endphp

                        @foreach ($oldLines as $i => $row)
                            @php
                                $item = $items->firstWhere('code', $row['item_code'] ?? null);
                                $uom = $item->uom ?? 'pcs';
                            @endphp
                            <tr class="line">
                                <td>
                                    <select name="lines[{{ $i }}][item_code]"
                                        class="form-select item-select @error("lines.$i.item_code") is-invalid @enderror"
                                        required>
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
                                </td>

                                <td class="text-center">
                                    <span class="badge rounded-pill bg-secondary uom-badge">{{ $uom }}</span>
                                </td>

                                <td class="text-end">
                                    <input type="number" name="lines[{{ $i }}][qty]" step="0.001"
                                        min="0.001" value="{{ $row['qty'] ?? '' }}"
                                        class="form-control form-control-sm mono qty-input @error("lines.$i.qty") is-invalid @enderror"
                                        required>
                                    @error("lines.$i.qty")
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </td>

                                <td class="text-end">
                                    <input type="number" name="lines[{{ $i }}][price]" step="1"
                                        min="0" value="{{ $row['price'] ?? '' }}"
                                        class="form-control form-control-sm mono price-input @error("lines.$i.price") is-invalid @enderror"
                                        required>
                                    @error("lines.$i.price")
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text text-muted small">
                                        <span class="last-price d-none"></span>
                                    </div>
                                </td>

                                <td class="text-end mono subtotal-cell">Rp 0</td>

                                <td class="text-center">
                                    <button type="button" class="btn btn-outline-danger btn-sm btn-icon btnRemoveRow"
                                        title="Hapus">
                                        <i class="bi bi-x-lg"></i>
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>

                    <tfoot>
                        <tr>
                            <td colspan="4" class="text-end text-muted">Subtotal</td>
                            <td class="text-end mono" id="tfSubtotal">Rp 0</td>
                            <td></td>
                        </tr>
                        <tr>
                            <td colspan="4" class="text-end text-muted">Pajak</td>
                            <td class="text-end mono" id="tfTax">Rp 0</td>
                            <td></td>
                        </tr>
                        <tr>
                            <td colspan="4" class="text-end fw-semibold">Grand Total</td>
                            <td class="text-end mono fw-semibold" id="tfGrand">Rp 0</td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        {{-- ===== Footer Aksi ===== --}}
        <div class="card-footer d-flex gap-2 justify-content-end">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save me-1"></i> Simpan
            </button>
        </div>
    </form>
@endsection

@push('scripts')
    {{-- Template baris baru --}}
    <template id="rowTemplate">
        <tr class="line">
            <td>
                <select class="form-select item-select" name="__REPLACE_ITEM_NAME__" required>
                    <option value="">— Pilih Item —</option>
                    @foreach ($items as $it)
                        <option value="{{ $it->code }}" data-uom="{{ $it->uom ?? 'pcs' }}">{{ $it->name }}
                            ({{ $it->code }})</option>
                    @endforeach
                </select>
            </td>
            <td class="text-center"><span class="badge rounded-pill bg-secondary uom-badge">pcs</span></td>
            <td class="text-end"><input type="number" step="0.001" min="0.001"
                    class="form-control form-control-sm mono qty-input" name="__REPLACE_QTY_NAME__" required></td>
            <td class="text-end">
                <input type="number" step="1" min="0"
                    class="form-control form-control-sm mono price-input" name="__REPLACE_PRICE_NAME__" required>
                <div class="form-text text-muted small">
                    <span class="last-price d-none"></span>
                </div>
            </td>
            <td class="text-end mono subtotal-cell">Rp 0</td>
            <td class="text-center">
                <button type="button" class="btn btn-outline-danger btn-sm btn-icon btnRemoveRow" title="Hapus">
                    <i class="bi bi-x-lg"></i>
                </button>
            </td>
        </tr>
    </template>

    <script>
        (() => {
            const $linesBody = document.getElementById('linesBody');
            const $tmpl = document.getElementById('rowTemplate');
            const $btnAdd = document.getElementById('btnAddRow');
            const $tax = document.getElementById('taxInput');
            const $supplier = document.getElementById('supplierSelect');

            const fmtRp = n => 'Rp ' + Number(n || 0).toLocaleString('id-ID', {
                maximumFractionDigits: 0
            });

            function reindex() {
                [...$linesBody.querySelectorAll('tr.line')].forEach((tr, i) => {
                    tr.querySelector('.item-select').name = `lines[${i}][item_code]`;
                    tr.querySelector('.qty-input').name = `lines[${i}][qty]`;
                    tr.querySelector('.price-input').name = `lines[${i}][price]`;
                });
                recalc();
            }

            function recalc() {
                let subtotal = 0;
                [...$linesBody.querySelectorAll('tr.line')].forEach(tr => {
                    const qty = parseFloat(tr.querySelector('.qty-input')?.value || 0);
                    const price = parseFloat(tr.querySelector('.price-input')?.value || 0);
                    const sub = qty * price;
                    subtotal += sub;
                    tr.querySelector('.subtotal-cell').textContent = fmtRp(sub);
                });
                const tax = parseFloat($tax?.value || 0);
                document.getElementById('tfSubtotal').textContent = fmtRp(subtotal);
                document.getElementById('tfTax').textContent = fmtRp(tax);
                document.getElementById('tfGrand').textContent = fmtRp(subtotal + tax);
            }

            async function fetchLastPrice(supplierCode, itemCode) {
                if (!supplierCode || !itemCode) return null;
                try {
                    const url = new URL('/api/supplier-price', window.location.origin);
                    url.searchParams.set('supplier', supplierCode);
                    url.searchParams.set('item', itemCode);
                    const res = await fetch(url.toString(), {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    });
                    if (!res.ok) return null;
                    const data = await res.json();
                    return data?.price ?? null;
                } catch {
                    return null;
                }
            }

            function wireRow(tr) {
                const sel = tr.querySelector('.item-select');
                const qty = tr.querySelector('.qty-input');
                const price = tr.querySelector('.price-input');
                const del = tr.querySelector('.btnRemoveRow');
                const lastPriceEl = tr.querySelector('.last-price');

                if (sel) {
                    sel.addEventListener('change', async (e) => {
                        // update UOM
                        const uom = e.target.selectedOptions[0]?.dataset.uom || 'pcs';
                        tr.querySelector('.uom-badge').textContent = uom;

                        // autosuggest harga terakhir (jika price kosong)
                        const supplierCode = $supplier?.value || '';
                        const itemCode = e.target.value || '';
                        if (supplierCode && itemCode) {
                            const lastPrice = await fetchLastPrice(supplierCode, itemCode);
                            if (lastPrice && !price.value) {
                                price.value = lastPrice;
                                lastPriceEl?.classList.remove('d-none');
                                lastPriceEl.textContent =
                                    `Harga terakhir: Rp ${Number(lastPrice).toLocaleString('id-ID')}`;
                                price.dispatchEvent(new Event('input'));
                            } else {
                                if (lastPriceEl) lastPriceEl.classList.add('d-none');
                            }
                        }
                    });
                }
                qty && qty.addEventListener('input', recalc);
                price && price.addEventListener('input', recalc);

                del && del.addEventListener('click', () => {
                    tr.remove();
                    if ($linesBody.children.length === 0) addRow();
                    reindex();
                });
            }

            function addRow() {
                const node = $tmpl.content.cloneNode(true);
                const tr = node.querySelector('tr');
                tr.querySelector('.item-select').name = '__tmp_item__';
                tr.querySelector('.qty-input').name = '__tmp_qty__';
                tr.querySelector('.price-input').name = '__tmp_price__';
                $linesBody.appendChild(node);
                const appended = $linesBody.querySelector('tr.line:last-child');
                wireRow(appended);
                reindex();
            }

            // init
            [...$linesBody.querySelectorAll('tr.line')].forEach(wireRow);
            reindex();
            $btnAdd?.addEventListener('click', addRow);
            $tax?.addEventListener('input', recalc);

            // jika supplier berubah, reset info "harga terakhir" agar tidak misleading
            $supplier?.addEventListener('change', () => {
                [...$linesBody.querySelectorAll('tr.line')].forEach(tr => {
                    const hint = tr.querySelector('.last-price');
                    hint?.classList.add('d-none');
                    if (!tr.querySelector('.price-input')?.value) {
                        // kosongkan harga kalau supplier berubah & user belum isi harga
                        tr.querySelector('.price-input').value = '';
                    }
                });
                recalc();
            });
        })();
    </script>
@endpush
