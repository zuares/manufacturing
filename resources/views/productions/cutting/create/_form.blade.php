@php
    $lotObj = optional($lots)->firstWhere('code', $selectedLot ?? '');
    $remainSel = (float) ($lotObj->stock_qty ?? ($lotObj->stock_remain ?? 0));
    $uomSel = $lotObj->unit ?? ($lotObj->item?->uom ?? 'kg');
@endphp

{{-- ====== INFO LOT (MOBILE) ====== --}}
<div class="col-12 d-sm-none">
    <div class="card mb-2">
        <div class="card-body d-flex justify-content-between align-items-center">
            <div>
                <div class="small text-muted">LOT Terpilih</div>
                <div class="mono">{{ $selectedLot ?: '—' }}</div>
            </div>
            <a href="{{ route('cutting.create') }}" class="btn btn-outline-secondary btn-sm">Ganti LOT</a>
        </div>
    </div>
</div>

<form action="{{ route('cutting.store') }}" method="POST" class="card">
    @csrf
    <div class="card-body">
        <div class="row g-3">
            {{-- Selalu tampil --}}
            <div class="col-12 col-md-3">
                <label class="form-label required">PIC</label>
                <select name="pic_code" class="form-select" required>
                    <option value="">— Pilih PIC —</option>
                    @foreach ($employees as $e)
                        <option value="{{ $e->code }}" @selected(old('pic_code') === $e->code)>{{ $e->name }}
                            ({{ $e->code }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-12 col-md-2">
                <label class="form-label required">Tanggal</label>
                <input type="date" name="date_start" value="{{ old('date_start', now()->toDateString()) }}"
                    class="form-control" required>
            </div>

            {{-- Sembunyikan di mobile --}}
            <div class="col-md-3 d-none d-md-block">
                <label class="form-label required">LOT Kain</label>
                <select name="lot_code" id="lotSelect" class="form-select" required>
                    @foreach ($lots as $lot)
                        @php
                            $remain = (float) ($lot->stock_qty ?? ($lot->stock_remain ?? 0));
                            $lotItemCode = $lot->item_code ?? '';
                        @endphp
                        <option value="{{ $lot->code }}" data-qty="{{ $remain }}"
                            data-unit="{{ $lot->unit }}" data-itemcode="{{ $lotItemCode }}"
                            @selected(old('lot_code', $selectedLot) === $lot->code)>
                            {{ \Illuminate\Support\Carbon::parse($lot->date)->format('Y-m-d') }}
                            • {{ $lot->code }} — {{ $lotItemCode }}
                            • Sisa: {{ number_format($remain, 3, ',', '.') }} {{ $lot->unit }}
                        </option>
                    @endforeach
                </select>
                <div class="text-muted small mt-1">Hanya LOT dengan stok &gt; 0 yang ditampilkan.</div>
            </div>

            <div class="col-md-2 d-none d-md-block">
                <label class="form-label required">Qty Kain</label>
                <input type="number" step="0.001" min="0.001" name="qty_used" id="qtyUsed"
                    class="form-control mono" readonly required placeholder="—">
                <div class="text-muted small mt-1">Auto dari LOT terpilih</div>
            </div>

            <div class="col-md-2 d-none d-md-block">
                <label class="form-label required">UOM</label>
                <input type="text" name="unit" id="unitUsed" class="form-control" readonly required
                    placeholder="—">
            </div>

            <div class="col-12 d-none d-md-block">
                <label class="form-label">Catatan</label>
                <textarea name="note" rows="2" class="form-control" placeholder="Keterangan tambahan">{{ old('note') }}</textarea>
            </div>
        </div>

        <hr class="my-4 border-secondary">

        {{-- ======== HASIL CUTTING ======== --}}
        <div class="d-flex align-items-center justify-content-between mb-2">
            <h6 class="mb-0">Hasil Cutting</h6>
            <button type="button" id="addRow" class="btn btn-outline-light btn-sm">
                <i class="bi bi-plus-lg me-1"></i> Tambah Baris
            </button>
        </div>

        <div class="table-responsive">
            <table class="table align-middle lines-table mb-0">
                <thead>
                    <tr>
                        <th class="sticky">Barang Jadi (ketik base, mis. K7BLK)</th>
                        <th class="sticky text-end">Qty Item</th>
                        <th class="sticky col-uom">UOM</th>
                        <th class="sticky text-end col-fabric">Qty Bahan (kg)</th>
                        <th class="sticky col-actions" style="width:1%"></th>
                    </tr>
                </thead>
                <tbody id="linesBody">
                    <tr>
                        <td>
                            <div class="ac-wrap">
                                <input type="text" class="form-control item-input" placeholder="Contoh: K7BLK"
                                    autocomplete="off" required>
                            </div>
                            {{-- DIKIRIM: "BSJ-{baseCode}" --}}
                            <input type="hidden" name="lines[0][item_code]" class="item-code">
                        </td>

                        <td class="text-end">
                            <input type="number" step="0.001" min="0.001" name="lines[0][qty_used]"
                                class="form-control mono qty-item" inputmode="decimal" placeholder="0.000" required>
                        </td>

                        <td class="col-uom">
                            <input type="text" name="lines[0][unit]" class="form-control uom-input" value="pcs"
                                disabled>
                            <input type="hidden" name="lines[0][unit]" class="uom-hidden" value="pcs">
                        </td>

                        <td class="text-end col-fabric">
                            <input type="number" step="0.001" min="0" name="lines[0][fabric_qty_view]"
                                class="form-control mono fabric-qty" value="0" disabled>
                            <input type="hidden" name="lines[0][fabric_qty]" class="fabric-qty-hidden"
                                value="0">
                            <input type="hidden" name="lines[0][fabric_unit]" class="fabric-unit" value="kg">
                        </td>

                        <td class="col-actions">
                            <button type="button" class="btn btn-outline-danger btn-sm btnRemove" title="Hapus">
                                <i class="bi bi-x"></i>
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <small class="text-muted d-block mt-1">
            • Enter pada kolom manapun di area <b>Hasil Cutting</b> = <b>tambah baris baru</b> (tidak memilih item &
            tidak submit form).<br>
            • Pilih item pakai panah kanan (→) atau klik pada daftar.<br>
            • Sugesti hanya Barang Jadi (exclude BKU), unik, mengikuti warna LOT. Input tampil <b>base code</b> (mis.
            <b>K7BLK</b>), server menerima <b>BSJ-K7BLK</b>.
        </small>
    </div>

    <div class="card-footer text-end">
        <button type="submit" class="btn btn-primary">
            <i class="bi bi-save me-1"></i> Simpan Cutting
        </button>
    </div>
</form>

@push('head')
    <style>
        @media (max-width:640px) {

            .col-uom,
            .col-fabric,
            .col-actions {
                display: none !important;
            }

            .lines-table td,
            .lines-table th {
                padding: .5rem .6rem;
            }
        }

        .mono {
            font-variant-numeric: tabular-nums;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono";
        }

        .ac-wrap {
            position: relative;
        }

        /* Portal dropdown (anti overlap) */
        .ac-portal {
            position: fixed;
            background: var(--card);
            border: 1px solid var(--line);
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, .25);
            max-height: 260px;
            overflow: auto;
            z-index: 100000;
            display: none;
        }

        .ac-item {
            padding: .5rem .65rem;
            display: flex;
            align-items: center;
            gap: .5rem;
            cursor: pointer;
            border-bottom: 1px solid rgba(255, 255, 255, .06);
        }

        .ac-item:last-child {
            border-bottom: 0;
        }

        .ac-item .base {
            font-weight: 600;
            letter-spacing: .3px;
        }

        .ac-item.active,
        .ac-item:hover {
            background: rgba(148, 163, 184, .10);
        }
    </style>
@endpush

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // ================= DATASET =================
            // Hanya Barang Jadi (exclude BKU-). Jika code "BSJ-XXXXX", tampilkan base saja di UI.
            const BJD_BASES = (() => {
                const set = new Set(); // untuk jaga tetap unik
                const arr = [];
                @foreach ($items as $it)
                    @php $code = $it->code; @endphp
                    @continue(Str::startsWith($code, 'BKU-'))
                    @php $base = preg_replace('/^BSJ-/', '', $code); @endphp
                    if (!set.has(@json($base))) {
                        set.add(@json($base));
                        arr.push({
                            base: @json($base),
                            uom: @json($it->uom ?? 'pcs')
                        });
                    }
                @endforeach
                return arr;
            })();

            // ================= ELEMENTS =================
            const lotSelect = document.getElementById('lotSelect');
            const qtyHeader = document.getElementById('qtyUsed');
            const unitHeader = document.getElementById('unitUsed');
            const linesBody = document.getElementById('linesBody');
            const addRowBtn = document.getElementById('addRow');

            // ================ FILTER by warna LOT + unik ================
            function extractLotColor() {
                const opt = lotSelect?.selectedOptions?.[0];
                const itemcode = opt?.dataset?.itemcode || '';
                const m = itemcode.match(/([A-Z]{3})$/);
                return m ? m[1] : ''; // contoh: ...BLK
            }

            function filterByColorAndQuery(q) {
                const color = extractLotColor();
                const qq = (q || '').trim().toLowerCase();
                const res = [];
                const seen = new Set();
                for (const it of BJD_BASES) {
                    const m = String(it.base || '').match(/([A-Z]{3})$/);
                    const suf = m ? m[1] : '';
                    if (color && suf !== color) continue; // hanya yang match warna LOT
                    const key = it.base.toUpperCase();
                    if (seen.has(key)) continue;
                    if (!qq || it.base.toLowerCase().startsWith(qq) || it.base.toLowerCase().includes(qq)) {
                        res.push(it);
                        seen.add(key);
                    }
                    if (res.length >= 50) break;
                }
                return res;
            }

            // ============ PORTAL AUTOCOMPLETE ============
            let portal = document.getElementById('ac-portal');
            if (!portal) {
                portal = document.createElement('div');
                portal.id = 'ac-portal';
                portal.className = 'ac-portal';
                document.body.appendChild(portal);
            }
            let active = null; // { input, hidden, uomInput, uomHidden, list, cursor }

            function renderPortal(list) {
                portal.innerHTML = '';
                if (list.length === 0) {
                    const empty = document.createElement('div');
                    empty.className = 'ac-item';
                    empty.style.opacity = .65;
                    empty.textContent = 'Tidak ada Barang Jadi yang cocok';
                    portal.appendChild(empty);
                    return;
                }
                list.forEach((it, idx) => {
                    const div = document.createElement('div');
                    div.className = 'ac-item';
                    div.innerHTML = `<div class="base">${it.base}</div>`;
                    div.addEventListener('mousedown', (e) => {
                        e.preventDefault();
                        choose(idx);
                    });
                    portal.appendChild(div);
                });
            }

            function openPortalFor(input, list) {
                renderPortal(list);
                const rect = input.getBoundingClientRect();
                const gap = 4;
                portal.style.left = `${rect.left}px`;
                portal.style.top = `${rect.bottom + gap}px`;
                portal.style.width = `${rect.width}px`;
                portal.style.display = 'block';
                setActive(-1);
            }

            function closePortal() {
                portal.style.display = 'none';
                if (active) active.cursor = -1;
                active = null;
            }

            function setActive(i) {
                [...portal.querySelectorAll('.ac-item')].forEach((el, idx) => el.classList.toggle('active', idx ===
                    i));
                if (active) active.cursor = i;
            }

            function choose(i) {
                if (!active || i < 0 || i >= active.list.length) return;
                const it = active.list[i];
                // tampilkan base (K7BLK) di input
                active.input.value = it.base;
                // dikirim: BSJ-{base}
                active.hidden.value = `BSJ-${it.base}`;
                // isi UOM (disabled + mirror hidden)
                if (active.uomInput) active.uomInput.value = it.uom || 'pcs';
                if (active.uomHidden) active.uomHidden.value = it.uom || 'pcs';
                closePortal();
                // fokus ke Qty Item
                const qty = active.input.closest('tr')?.querySelector('.qty-item');
                qty?.focus();
            }

            function reposition() {
                if (!active) return;
                const rect = active.input.getBoundingClientRect();
                const gap = 4;
                portal.style.left = `${rect.left}px`;
                portal.style.top = `${rect.bottom + gap}px`;
                portal.style.width = `${rect.width}px`;
            }
            window.addEventListener('scroll', reposition, true);
            window.addEventListener('resize', reposition);

            function buildAutocomplete(row) {
                const input = row.querySelector('.item-input');
                const hidden = row.querySelector('.item-code');
                const uomInput = row.querySelector('.uom-input');
                const uomHidden = row.querySelector('.uom-hidden');
                if (!input || !hidden) return;

                input.addEventListener('input', () => {
                    hidden.value = '';
                    const list = filterByColorAndQuery(input.value);
                    active = {
                        input,
                        hidden,
                        uomInput,
                        uomHidden,
                        list,
                        cursor: -1
                    };
                    openPortalFor(input, list);
                });
                input.addEventListener('focus', () => {
                    const list = filterByColorAndQuery(input.value);
                    active = {
                        input,
                        hidden,
                        uomInput,
                        uomHidden,
                        list,
                        cursor: -1
                    };
                    openPortalFor(input, list);
                });
                input.addEventListener('blur', () => {
                    setTimeout(closePortal, 120);
                });
                input.addEventListener('keydown', (e) => {
                    const isOpen = portal.style.display === 'block';
                    if (e.key === 'Enter') {
                        // ENTER = tambah baris baru (BUKAN memilih item & BUKAN submit)
                        e.preventDefault();
                        addRow();
                        focusLastItemInput();
                        return;
                    }
                    if (e.key === 'ArrowRight') { // → untuk memilih item paling atas / yang di-highlight
                        if (!isOpen) {
                            const list = filterByColorAndQuery(input.value);
                            active = {
                                input,
                                hidden,
                                uomInput,
                                uomHidden,
                                list,
                                cursor: -1
                            };
                            openPortalFor(input, list);
                        }
                        e.preventDefault();
                        if (active.list.length > 0) {
                            if (active.cursor < 0) choose(0);
                            else choose(active.cursor);
                        }
                        return;
                    }
                    if (!isOpen) return;
                    if (!active) return;
                    const max = active.list.length - 1;
                    if (e.key === 'ArrowDown') {
                        e.preventDefault();
                        setActive(active.cursor < max ? active.cursor + 1 : 0);
                    } else if (e.key === 'ArrowUp') {
                        e.preventDefault();
                        setActive(active.cursor > 0 ? active.cursor - 1 : max);
                    } else if (e.key === 'Escape') {
                        closePortal();
                    }
                });
            }

            function focusLastItemInput() {
                const rows = linesBody.querySelectorAll('tr');
                const last = rows[rows.length - 1];
                last?.querySelector('.item-input')?.focus();
            }

            // ============ ENTER di kolom lain juga tambah baris ============
            function wireEnterToAddRow(row) {
                row.querySelectorAll('input').forEach(inp => {
                    inp.addEventListener('keydown', (e) => {
                        if (e.key === 'Enter') {
                            // Enter pada kolom manapun dalam baris hasil cutting = tambah baris
                            e.preventDefault();
                            addRow();
                            focusLastItemInput();
                        }
                    });
                });
            }

            // ============ Distribusi Qty Bahan (disabled + mirror hidden) ============
            function syncFabricHidden(row) {
                const view = row.querySelector('.fabric-qty');
                const hid = row.querySelector('.fabric-qty-hidden');
                if (view && hid) hid.value = view.value || 0;
            }

            function recalcFabricDistribution() {
                const headerKg = parseFloat(qtyHeader?.value || 0);
                const qtyInputs = [...linesBody.querySelectorAll('.qty-item')];
                const fabInputs = [...linesBody.querySelectorAll('.fabric-qty')];
                const total = qtyInputs.reduce((s, el) => s + (parseFloat(el.value || 0) || 0), 0);

                if (!isFinite(headerKg) || headerKg <= 0 || total <= 0) {
                    fabInputs.forEach(x => {
                        x.value = 0;
                        syncFabricHidden(x.closest('tr'));
                    });
                    return;
                }
                qtyInputs.forEach((el, idx) => {
                    const q = parseFloat(el.value || 0) || 0;
                    let share = (q / total) * headerKg;
                    share = Math.round(share * 1000) / 1000;
                    fabInputs[idx].value = share;
                    const tr = fabInputs[idx].closest('tr');
                    const fu = tr.querySelector('.fabric-unit');
                    if (fu) fu.value = (unitHeader?.value || 'kg');
                    syncFabricHidden(tr);
                });
                const sum = fabInputs.reduce((s, x) => s + (parseFloat(x.value || 0) || 0), 0);
                const diff = Math.round((headerKg - sum) * 1000) / 1000;
                if (Math.abs(diff) > 0 && fabInputs.length > 0) {
                    const last = fabInputs[fabInputs.length - 1];
                    last.value = Math.max(0, (parseFloat(last.value || 0) || 0) + diff);
                    syncFabricHidden(last.closest('tr'));
                }
            }

            function applyLotToHeader() {
                const opt = lotSelect?.selectedOptions?.[0];
                if (!opt) return;
                const lotQty = parseFloat(opt.dataset.qty || 0);
                const lotUnit = opt.dataset.unit || '';
                qtyHeader.value = (isFinite(lotQty) && lotQty > 0) ? lotQty : '';
                unitHeader.value = lotUnit || 'kg';
                linesBody.querySelectorAll('.fabric-unit').forEach(h => h.value = unitHeader.value);
                recalcFabricDistribution();
            }

            function wireRow(tr) {
                tr.querySelectorAll('.qty-item').forEach(inp => {
                    inp.addEventListener('input', recalcFabricDistribution, {
                        passive: true
                    });
                });
                tr.querySelector('.btnRemove')?.addEventListener('click', () => {
                    tr.remove();
                    recalcFabricDistribution();
                });
                buildAutocomplete(tr);
                wireEnterToAddRow(tr);
            }

            function addRow() {
                const i = linesBody.querySelectorAll('tr').length;
                const tr = document.createElement('tr');
                tr.innerHTML = `
<td>
  <div class="ac-wrap">
    <input type="text" class="form-control item-input"
           placeholder="Contoh: K7BLK" autocomplete="off" required>
  </div>
  <input type="hidden" name="lines[${i}][item_code]" class="item-code">
</td>

<td class="text-end">
  <input type="number" step="0.001" min="0.001"
         name="lines[${i}][qty_used]" class="form-control mono qty-item"
         inputmode="decimal" placeholder="0.000" required>
</td>

<td class="col-uom">
  <input type="text" name="lines[${i}][unit]" class="form-control uom-input" value="pcs" disabled>
  <input type="hidden" name="lines[${i}][unit]" class="uom-hidden" value="pcs">
</td>

<td class="text-end col-fabric">
  <input type="number" step="0.001" min="0"
         name="lines[${i}][fabric_qty_view]" class="form-control mono fabric-qty" value="0" disabled>
  <input type="hidden" name="lines[${i}][fabric_qty]" class="fabric-qty-hidden" value="0">
  <input type="hidden" name="lines[${i}][fabric_unit]" class="fabric-unit" value="kg">
</td>

<td class="col-actions">
  <button type="button" class="btn btn-outline-danger btn-sm btnRemove" title="Hapus">
    <i class="bi bi-x"></i>
  </button>
</td>`;
                linesBody.appendChild(tr);
                tr.querySelector('.fabric-unit').value = (unitHeader?.value || 'kg');
                wireRow(tr);
                recalcFabricDistribution();
            }

            // inisialisasi baris awal
            [...linesBody.querySelectorAll('tr')].forEach(wireRow);

            // tombol tambah baris
            addRowBtn?.addEventListener('click', () => {
                addRow();
                focusLastItemInput();
            });

            // init header LOT (desktop)
            document.getElementById('qtyUsed')?.addEventListener('input', recalcFabricDistribution);
            document.getElementById('lotSelect')?.addEventListener('change', () => {
                applyLotToHeader();
                // reposisi portal jika aktif
                if (active) {
                    const list = filterByColorAndQuery(active.input.value);
                    active.list = list;
                    renderPortal(list);
                    setTimeout(() => {
                        const r = active.input.getBoundingClientRect();
                        const g = 4;
                        portal.style.left = `${r.left}px`;
                        portal.style.top = `${r.bottom+g}px`;
                        portal.style.width = `${r.width}px`;
                    }, 0);
                }
            });
            if (document.getElementById('lotSelect')?.value) applyLotToHeader();
        });
    </script>
@endpush
