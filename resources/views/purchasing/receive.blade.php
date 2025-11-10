@extends('layouts.app')
@section('title', 'Receive • ' . $purchasing->code)

@push('head')
    <style>
        .mono {
            font-variant-numeric: tabular-nums;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono";
        }

        .qty-input {
            width: 120px;
        }

        .uc-cell {
            width: 140px;
        }

        .table thead th.sticky {
            position: sticky;
            top: 0;
            background: #0f172a;
            z-index: 2;
        }

        .row-hover tbody tr:hover {
            background: #0e1628;
        }

        .row-removed {
            opacity: .55;
            text-decoration: line-through;
        }

        .btn-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
        }

        .new-line {
            background: rgba(34, 197, 94, .06);
        }
    </style>
@endpush

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h1 class="h5 mb-0">Receive Invoice {{ $purchasing->code }}</h1>
        <a href="{{ route('purchasing.show', $purchasing->code) }}" class="btn btn-outline-light">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <form method="POST" action="{{ route('purchasing.receive.submit', $purchasing->code) }}" class="card p-3" id="receiveForm">
        @csrf

        <div class="mb-3">
            <div><b>Supplier:</b>
                {{ $purchasing->supplier->name ?? ($purchasing->supplier->code ?? $purchasing->supplier_code) }}</div>
            <div><b>Tanggal Invoice:</b> {{ $purchasing->date }}</div>
        </div>

        <div class="table-responsive">
            <table class="table align-middle table-sm row-hover" id="receiveTable">
                <thead>
                    <tr>
                        <th class="sticky">Item</th>
                        <th class="sticky">Nama</th>
                        <th class="sticky text-end">Qty</th>
                        <th class="sticky">Unit</th>
                        <th class="sticky text-end">Unit Cost</th>
                        <th class="sticky text-end">Subtotal</th>
                        <th class="sticky text-center" style="width:80px;">Aksi</th>
                    </tr>
                </thead>
                <tbody id="linesBody">
                    @php $rowIndex = 0; @endphp
                    @foreach ($purchasing->lines as $ln)
                        @php
                            $idx = $rowIndex++;
                        @endphp
                        <tr data-row="{{ $idx }}" data-line-id="{{ $ln->id }}">
                            <td class="mono">{{ $ln->item_code }}</td>
                            <td>{{ $ln->item->name ?? '' }}</td>

                            <td class="text-end">
                                <input type="hidden" name="lines[{{ $ln->id }}][delete]" value="0"
                                    data-delete-flag>
                                <input type="number" step="0.001" min="0" name="lines[{{ $ln->id }}][qty]"
                                    value="{{ old('lines.' . $ln->id . '.qty', $ln->qty) }}"
                                    class="form-control form-control-sm text-end qty-input" data-idx="{{ $idx }}"
                                    data-role="qty" data-unit-cost="{{ $ln->unit_cost }}"
                                    data-subtotal-target="subtotal-{{ $idx }}">
                            </td>

                            <td class="mono">{{ $ln->unit }}</td>

                            <td class="text-end mono uc-cell">
                                <input type="number" class="form-control form-control-sm text-end"
                                    value="{{ $ln->unit_cost }}" step="0.01" disabled>
                                {{-- Harga existing dikunci. Meski dikirim, controller mengabaikan perubahan harga. --}}
                            </td>

                            <td class="text-end mono" id="subtotal-{{ $idx }}" data-subtotal></td>

                            <td class="text-center">
                                <button type="button" class="btn btn-outline-danger btn-icon" title="Hapus baris"
                                    data-remove>
                                    <i class="bi bi-trash"></i>
                                </button>
                                <button type="button" class="btn btn-outline-secondary btn-icon d-none" title="Undo"
                                    data-undo>
                                    <i class="bi bi-arrow-counterclockwise"></i>
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>

                <tfoot>
                    <tr>
                        <th colspan="5" class="text-end">Subtotal</th>
                        <th class="text-end mono" id="t-subtotal">0</th>
                        <th></th>
                    </tr>
                    <tr>
                        <th colspan="5" class="text-end">Pajak</th>
                        <th class="text-end mono" id="t-tax">{{ number_format($purchasing->tax ?? 0, 0, ',', '.') }}
                        </th>
                        <th></th>
                    </tr>
                    <tr>
                        <th colspan="5" class="text-end">Grand Total</th>
                        <th class="text-end mono" id="t-grand">0</th>
                        <th></th>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="d-flex gap-2 mt-2">
            <button type="button" class="btn btn-outline-success" id="btnAddLine">
                <i class="bi bi-plus-lg me-1"></i> Tambah Baris
            </button>
            <div class="ms-auto">
                <button class="btn btn-success">
                    <i class="bi bi-box-arrow-in-down me-1"></i> Terima Barang
                </button>
            </div>
        </div>
    </form>
@endsection

@push('scripts')
    <script>
        (function() {
            const fmt = (n, dec = 0) => new Intl.NumberFormat('id-ID', {
                minimumFractionDigits: dec,
                maximumFractionDigits: dec
            }).format(isFinite(n) ? Number(n) : 0);

            const form = document.getElementById('receiveForm');
            const body = document.getElementById('linesBody');
            const tSubtotalEl = document.getElementById('t-subtotal');
            const tGrandEl = document.getElementById('t-grand');
            const tTaxEl = document.getElementById('t-tax');

            const getQtyInputs = () =>
                Array.from(body.querySelectorAll('input[data-role="qty"]'))
                .filter(inp => !inp.closest('tr').classList.contains('row-removed'))
                .sort((a, b) => Number(a.dataset.idx) - Number(b.dataset.idx));

            const parseMoneyCell = (el) => Number((el?.textContent || '0').replace(/\./g, '').replace(',', '.'));

            const recalc = () => {
                let total = 0;
                const rows = Array.from(body.querySelectorAll('tr[data-row]'));

                rows.forEach(tr => {
                    const delFlag = tr.querySelector('[data-delete-flag]');
                    const isDeleted = delFlag && delFlag.value === '1';
                    const qtyInp = tr.querySelector('input[data-role="qty"]');
                    const uc = Number(qtyInp?.dataset.unitCost || 0);
                    const qty = isDeleted ? 0 : Number(qtyInp?.value || 0);
                    const sub = qty * uc;
                    const subCell = tr.querySelector(`[id="${qtyInp?.dataset.subtotalTarget}"]`);
                    if (subCell) subCell.textContent = fmt(sub, 0);
                    total += sub;
                });

                const tax = parseMoneyCell(tTaxEl);
                tSubtotalEl.textContent = fmt(total, 0);
                tGrandEl.textContent = fmt(total + tax, 0);
            };

            // Autofocus ke qty pertama
            const firstQty = getQtyInputs()[0];
            if (firstQty) {
                setTimeout(() => {
                    firstQty.focus();
                    firstQty.select();
                }, 0);
            }

            // Enter → next qty atau submit
            form.addEventListener('keydown', (e) => {
                const target = e.target;
                if (target.matches('input[data-role="qty"]') && e.key === 'Enter') {
                    e.preventDefault();
                    const inputs = getQtyInputs();
                    const idx = inputs.indexOf(target);
                    const next = inputs[idx + 1];
                    if (next) {
                        next.focus();
                        next.select();
                    } else {
                        form.requestSubmit();
                    }
                }
            });

            // Input qty → recalc
            form.addEventListener('input', (e) => {
                if (e.target.matches('input[data-role="qty"]')) recalc();
            });

            // Hapus / Undo baris existing
            body.addEventListener('click', (e) => {
                const rmBtn = e.target.closest('[data-remove]');
                const unBtn = e.target.closest('[data-undo]');

                if (rmBtn) {
                    const tr = rmBtn.closest('tr');
                    tr.classList.add('row-removed');
                    tr.querySelector('[data-delete-flag]').value = '1';
                    const qtyInp = tr.querySelector('input[data-role="qty"]');
                    qtyInp.setAttribute('disabled', 'disabled'); // nonaktifkan input
                    rmBtn.classList.add('d-none');
                    tr.querySelector('[data-undo]').classList.remove('d-none');
                    recalc();
                }

                if (unBtn) {
                    const tr = unBtn.closest('tr');
                    tr.classList.remove('row-removed');
                    tr.querySelector('[data-delete-flag]').value = '0';
                    const qtyInp = tr.querySelector('input[data-role="qty"]');
                    qtyInp.removeAttribute('disabled');
                    unBtn.classList.add('d-none');
                    tr.querySelector('[data-remove]').classList.remove('d-none');
                    qtyInp.focus();
                    qtyInp.select();
                    recalc();
                }
            });

            // Tambah baris baru
            const btnAdd = document.getElementById('btnAddLine');
            let newIdx = 0;
            btnAdd.addEventListener('click', () => {
                const nextVisual = Array.from(body.querySelectorAll('tr[data-row]')).length;
                const row = document.createElement('tr');
                row.classList.add('new-line');
                row.setAttribute('data-row', nextVisual);
                const tmpKey = `n${Date.now()}${newIdx++}`;

                // buat options item
                const itemOptions =
                    `@foreach ($items as $it)<option value="{{ $it->code }}" data-uom="{{ $it->uom }}">{{ $it->code }} — {{ $it->name }}</option>@endforeach`;

                row.innerHTML = `
      <td>
        <select name="new_lines[${tmpKey}][item_code]" class="form-select form-select-sm" data-role="item-select">
          <option value="" hidden>Pilih item</option>
          ${itemOptions}
        </select>
      </td>
      <td class="text-muted small"><span data-item-name>—</span></td>
      <td class="text-end">
        <input type="number" step="0.001" min="0.001"
               name="new_lines[${tmpKey}][qty]"
               value="1"
               class="form-control form-control-sm text-end qty-input"
               data-idx="${nextVisual}"
               data-role="qty"
               data-unit-cost="0"
               data-subtotal-target="subtotal-${nextVisual}">
      </td>
      <td>
        <input name="new_lines[${tmpKey}][unit]" class="form-control form-control-sm mono" value="pcs">
      </td>
      <td class="text-end mono uc-cell">
        <input type="number" step="0.01" min="0"
               name="new_lines[${tmpKey}][unit_cost]"
               value="0"
               class="form-control form-control-sm text-end"
               data-role="uc">
      </td>
      <td class="text-end mono" id="subtotal-${nextVisual}" data-subtotal>0</td>
      <td class="text-center">
        <button type="button" class="btn btn-outline-danger btn-icon" title="Hapus baris baru" data-remove-new>
          <i class="bi bi-trash"></i>
        </button>
      </td>
    `;

                body.appendChild(row);

                // Item select → isi UOM & nama
                const sel = row.querySelector('[data-role="item-select"]');
                const nameSpan = row.querySelector('[data-item-name]');
                const unitInput = row.querySelector('input[name^="new_lines"][name$="[unit]"]');
                sel.addEventListener('change', () => {
                    const opt = sel.options[sel.selectedIndex];
                    const uom = opt?.dataset?.uom || 'pcs';
                    unitInput.value = uom;
                    nameSpan.textContent = opt?.textContent?.split(' — ')?.[1] || '—';
                });

                // qty/unit_cost → update subtotal
                const qtyInp = row.querySelector('input[data-role="qty"]');
                const ucInp = row.querySelector('input[data-role="uc"]');
                const syncUCToAttr = () => {
                    qtyInp.dataset.unitCost = ucInp.value || 0;
                    recalc();
                };
                qtyInp.addEventListener('input', recalc);
                ucInp.addEventListener('input', syncUCToAttr);

                // hapus baris baru
                row.addEventListener('click', (e) => {
                    const rmNew = e.target.closest('[data-remove-new]');
                    if (rmNew) {
                        row.remove();
                        recalc();
                    }
                });

                // fokus qty
                setTimeout(() => {
                    qtyInp.focus();
                    qtyInp.select();
                }, 0);

                recalc();
            });

            // Hitung awal
            recalc();
        })();
    </script>
@endpush
