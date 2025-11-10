<!doctype html>
<html lang="id" data-bs-theme="dark">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Produksi • Jahit • Transfer Baru</title>
    <!-- Bootstrap CSS & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <style>
        :root {
            --card: #0b1220;
            --line: rgba(148, 163, 184, .18);
            --panel: #0f172a;
            --muted: #94a3b8;
        }

        /* === SAMAKAN DENGAN CUTTING === */
        .card {
            background: var(--card);
            border: 1px solid var(--line);
            border-radius: 14px;
            transition: border-color .15s, transform .15s
        }

        .card:hover {
            border-color: rgba(148, 163, 184, .35)
        }

        .mono {
            font-variant-numeric: tabular-nums;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono"
        }

        .lots-help {
            color: var(--muted);
            font-size: .85rem
        }

        .pill {
            border-radius: 999px;
            padding: .18rem .6rem;
            font-size: .75rem;
            border: 1px solid transparent;
            line-height: 1.2
        }

        .pill-sisa {
            background: rgba(59, 130, 246, .12);
            border-color: rgba(59, 130, 246, .28);
            color: #93c5fd
        }

        .lots-container {
            display: grid;
            gap: .75rem
        }

        .lot-card {
            border: 1px solid var(--line);
            border-radius: 12px;
            background: var(--card);
            padding: .85rem .95rem;
            transition: transform .15s, border-color .15s
        }

        .lot-card:hover {
            border-color: rgba(148, 163, 184, .45)
        }

        .lot-card:active {
            transform: scale(.995)
        }

        .lot-headline {
            font-weight: 600;
            margin-bottom: .35rem
        }

        .icon-badge {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: rgba(59, 130, 246, .12);
            border: 1px solid rgba(59, 130, 246, .28);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #93c5fd
        }

        .table thead th.sticky {
            position: sticky;
            top: 0;
            background: var(--panel);
            z-index: 2;
            box-shadow: 0 1px 0 0 var(--line) inset
        }

        @media (min-width:768px) {
            .lots-container {
                display: flex;
                gap: .75rem;
                overflow-x: auto;
                padding-bottom: .5rem;
                scroll-snap-type: x mandatory;
                -webkit-overflow-scrolling: touch
            }

            .lots-container::-webkit-scrollbar {
                height: 8px
            }

            .lots-container::-webkit-scrollbar-thumb {
                background: rgba(148, 163, 184, .25);
                border-radius: 999px
            }

            .lot-card {
                scroll-snap-align: start;
                min-width: 280px;
                max-width: 340px
            }
        }

        @media (max-width:640px) {
            .mobile-only-sm {
                display: block !important
            }

            .mobile-hide-sm {
                display: none !important
            }

            .header-wrap {
                padding: .75rem .9rem;
                margin: 0 -.5rem .5rem
            }

            .header-wrap .crumb {
                margin-top: .1rem;
                font-size: .825rem
            }

            .header-actions {
                gap: .5rem
            }
        }

        @media (min-width:641px) {
            .mobile-only-sm {
                display: none !important
            }

            .header-wrap {
                padding: 0;
                margin: 0 0 1rem
            }

            .header-actions {
                gap: .75rem
            }
        }

        .group-toggle {
            background: rgba(59, 130, 246, .10);
            border: 1px solid rgba(59, 130, 246, .25);
            border-radius: 12px;
            padding: .65rem .9rem
        }

        .fade-smooth {
            transition: opacity .15s ease, transform .15s ease
        }

        .btn-ghost {
            background: transparent;
            border: 1px solid var(--line);
            color: #e5e7eb
        }

        .btn-ghost:hover {
            border-color: rgba(148, 163, 184, .45);
            background: rgba(148, 163, 184, .06)
        }

        a.link-light {
            color: #e5e7eb
        }

        a.link-light:hover {
            color: white
        }
    </style>
</head>

<body class="with-topbar">

    <div class="container py-3">
        <!-- HEADER -->
        <div class="header-wrap d-flex align-items-center justify-content-between mb-2">
            <div class="d-flex align-items-center gap-3">
                <div class="icon-badge"><i class="bi bi-threads" style="font-size:1.15rem"></i></div>
                <div class="min-w-0">
                    <div class="crumb" style="color:var(--muted)">
                        <i class="bi bi-gear-wide-connected me-1"></i>Produksi
                        <span class="mx-1">/</span>
                        <a href="#" class="link-light text-decoration-none">Jahit</a>
                        <span class="mx-1">/</span>
                        <span id="crumb-mode" class="text-white-50">Pilih Bundle</span>
                    </div>
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <h1 class="h5 mb-0">Transfer Baru</h1>
                        <span class="badge rounded-pill"
                            style="background:rgba(148,163,184,.10);border:1px solid rgba(148,163,184,.35);color:#e5e7eb;">
                            <i class="bi bi-lightning-charge me-1"></i>Draft
                        </span>
                    </div>
                </div>
            </div>
            <div class="header-actions d-flex align-items-center">
                <button id="btnBack" class="btn btn-outline-light btn-sm">
                    <i class="bi bi-arrow-left-short me-1"></i>Kembali
                </button>
            </div>
        </div>
        <div class="mb-3"
            style="height:1px;background:linear-gradient(90deg,transparent,rgba(255,255,255,.08),transparent)"></div>

        <!-- TOOLS -->
        <div class="d-flex align-items-center justify-content-between mb-3">
            <div class="group-toggle d-flex align-items-center gap-2">
                <span class="text-muted small">Mode:</span>
                <div class="btn-group btn-group-sm" role="group">
                    <a id="btnModePick" href="?mode=pick" class="btn btn-ghost active">Pilih Bundle</a>
                    <a id="btnModeForm" href="?mode=form" class="btn btn-ghost">Form</a>
                </div>
            </div>
            <div class="d-flex gap-2">
                <input id="searchInput" class="form-control form-control-sm"
                    placeholder="Cari bundle / item / operator…">
                <button id="btnClear" class="btn btn-outline-secondary btn-sm"><i class="bi bi-x"></i></button>
            </div>
        </div>

        <!-- PICK MODE -->
        <div id="section-pick" class="fade-smooth">
            <div id="bundleAccordion" class="accordion">
                <!-- Group template will be injected by JS -->
            </div>
        </div>

        <!-- FORM MODE -->
        <div id="section-form" class="fade-smooth" style="display:none; opacity:0; transform: translateY(6px);">
            <div class="row g-3">
                <!-- Ringkasan bundle terpilih (mobile) -->
                <div class="col-12 mobile-only-sm">
                    <div class="card mb-2">
                        <div class="card-body d-flex justify-content-between align-items-center">
                            <div>
                                <div class="small text-muted">Bundle Terpilih</div>
                                <div id="selectedBundle" class="mono">—</div>
                            </div>
                            <button id="btnChangeBundle" class="btn btn-outline-secondary btn-sm">Ganti Bundle</button>
                        </div>
                    </div>
                </div>

                <!-- Form -->
                <div class="col-12">
                    <form id="transferForm" class="card">
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label">Bundle Code</label>
                                    <input name="bundle_code" id="bundle_code" class="form-control mono"
                                        placeholder="BSJ-J7-251108-001" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Operator</label>
                                    <select name="employee_code" id="employee_code" class="form-select" required>
                                        <option value="">— Pilih Operator —</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Tanggal</label>
                                    <input type="date" name="date" id="date" class="form-control" required>
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label">Qty</label>
                                    <input type="number" step="0.001" min="0.001" name="qty" id="qty"
                                        class="form-control" placeholder="40.000" required>
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label">Unit</label>
                                    <input name="unit" id="unit" class="form-control" value="pcs"
                                        maxlength="16" required>
                                </div>
                                <div class="col-md-7">
                                    <label class="form-label">Catatan</label>
                                    <input name="note" id="note" class="form-control"
                                        placeholder="Catatan (opsional)">
                                </div>
                            </div>
                        </div>
                        <div class="card-footer d-flex justify-content-between align-items-center">
                            <div class="text-muted small">Kode otomatis: <span id="autoCode"
                                    class="mono">SJH-XXX-YYMMDD-001</span></div>
                            <div class="d-flex gap-2">
                                <button type="button" id="btnPreview" class="btn btn-outline-secondary"><i
                                        class="bi bi-eye me-1"></i>Preview</button>
                                <button type="submit" class="btn btn-primary"><i
                                        class="bi bi-send-check me-1"></i>Kirim</button>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- List transfer (dummy) -->
                <div class="col-12">
                    <div class="card">
                        <div class="table-responsive">
                            <table class="table align-middle table-sm mb-0">
                                <thead>
                                    <tr>
                                        <th class="sticky">Kode</th>
                                        <th class="sticky">Bundle</th>
                                        <th class="sticky">Item</th>
                                        <th class="sticky text-end">Qty</th>
                                        <th class="sticky">Unit</th>
                                        <th class="sticky">Operator</th>
                                        <th class="sticky">Tanggal</th>
                                        <th class="sticky">Status</th>
                                    </tr>
                                </thead>
                                <tbody id="transferTableBody">
                                    <!-- rows injected by JS -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="mt-2 text-muted small">*Data contoh untuk simulasi tampilan.</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // ===== Dummy Data =====
        const employees = [{
                code: 'MRF',
                name: 'Marfuah'
            },
            {
                code: 'MYD',
                name: 'Mayda'
            },
            {
                code: 'RDN',
                name: 'Raden'
            },
            {
                code: 'BBI',
                name: 'Bobi'
            },
        ];

        const groupedBundles = [{
                groupTitle: 'J7BLK — Jogger Hitam',
                bundles: [{
                        bundle: 'BSJ-J7-251108-001',
                        item: 'J7BLK',
                        remain: 40,
                        unit: 'pcs',
                        lot: 'LOT-FLC280BLK-20251101-001'
                    },
                    {
                        bundle: 'BSJ-J7-251108-002',
                        item: 'J7BLK',
                        remain: 36,
                        unit: 'pcs',
                        lot: 'LOT-FLC280BLK-20251101-001'
                    },
                ]
            },
            {
                groupTitle: 'K5BLK — Jogger Anak',
                bundles: [{
                    bundle: 'BSJ-K5-251108-001',
                    item: 'K5BLK',
                    remain: 50,
                    unit: 'pcs',
                    lot: 'LOT-FLC260BLK-20251103-002'
                }, ]
            }
        ];

        const transfersDummy = [{
                code: 'SJH-MRF-251108-001',
                bundle: 'BSJ-J7-251108-001',
                item: 'J7BLK',
                qty: 40,
                unit: 'pcs',
                operator: 'MRF',
                date: '2025-11-08',
                status: 'sent'
            },
            {
                code: 'SJH-MRF-251108-002',
                bundle: 'BSJ-J7-251108-002',
                item: 'J7BLK',
                qty: 36,
                unit: 'pcs',
                operator: 'MRF',
                date: '2025-11-08',
                status: 'received'
            },
        ];

        // ===== Helpers =====
        const $ = (sel, root = document) => root.querySelector(sel);
        const $$ = (sel, root = document) => Array.from(root.querySelectorAll(sel));
        const qs = new URLSearchParams(location.search);
        const modeQS = qs.get('mode') || 'pick';

        function setMode(next) {
            const pick = $('#section-pick');
            const form = $('#section-form');
            const crumb = $('#crumb-mode');
            const btnPick = $('#btnModePick');
            const btnForm = $('#btnModeForm');

            if (next === 'form') {
                pick.style.display = 'none';
                form.style.display = 'block';
                // small fade-in
                requestAnimationFrame(() => {
                    form.style.opacity = '1';
                    form.style.transform = 'translateY(0)';
                });
                crumb.textContent = 'Form';
                btnPick.classList.remove('active');
                btnForm.classList.add('active');
            } else {
                form.style.display = 'none';
                form.style.opacity = '0';
                form.style.transform = 'translateY(6px)';
                pick.style.display = 'block';
                crumb.textContent = 'Pilih Bundle';
                btnForm.classList.remove('active');
                btnPick.classList.add('active');
            }
        }

        function renderEmployees() {
            const sel = $('#employee_code');
            employees.forEach(e => {
                const opt = document.createElement('option');
                opt.value = e.code;
                opt.textContent = `${e.code} — ${e.name}`;
                sel.appendChild(opt);
            });
        }

        function renderGroupedBundles(filterText = '') {
            const acc = $('#bundleAccordion');
            acc.innerHTML = '';
            let id = 0;

            groupedBundles.forEach(group => {
                const groupId = `grp-${++id}`;
                const filtered = group.bundles.filter(b => {
                    const t = (filterText || '').toLowerCase();
                    return !t || Object.values(b).join(' ').toLowerCase().includes(t);
                });
                if (filtered.length === 0) return;

                const card = document.createElement('div');
                card.className = 'accordion-item mb-2';
                card.innerHTML = `
          <h2 class="accordion-header">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#${groupId}">
              <div class="d-flex align-items-center justify-content-between w-100">
                <div class="fw-semibold">${group.groupTitle}</div>
                <span class="badge pill pill-sisa">${filtered.length} bundle</span>
              </div>
            </button>
          </h2>
          <div id="${groupId}" class="accordion-collapse collapse" data-bs-parent="#bundleAccordion">
            <div class="accordion-body">
              <div class="lots-container"></div>
            </div>
          </div>
        `;
                acc.appendChild(card);

                const container = $('.lots-container', card);
                filtered.forEach(b => {
                    const el = document.createElement('div');
                    el.className = 'lot-card';
                    el.innerHTML = `
            <div class="d-flex justify-content-between align-items-start mb-1">
              <div>
                <div class="small text-muted">Bundle</div>
                <div class="lot-headline mono">${b.bundle}</div>
              </div>
              <span class="pill pill-sisa mono">${b.remain} ${b.unit}</span>
            </div>
            <div class="d-flex flex-wrap gap-3 small">
              <div><span class="text-muted">Item:</span> <span class="mono">${b.item}</span></div>
              <div><span class="text-muted">LOT:</span> <span class="mono">${b.lot}</span></div>
            </div>
            <div class="mt-2 d-flex justify-content-end">
              <button class="btn btn-primary btn-sm" data-pick="${b.bundle}">
                <i class="bi bi-box-arrow-in-right me-1"></i>Pilih
              </button>
            </div>
          `;
                    container.appendChild(el);
                });
            });

            // bind pick buttons
            $$('button[data-pick]').forEach(btn => {
                btn.addEventListener('click', (e) => {
                    const bundle = e.currentTarget.getAttribute('data-pick');
                    gotoFormWithBundle(bundle);
                });
            });
        }

        function gotoFormWithBundle(bundle) {
            $('#bundle_code').value = bundle || '';
            $('#selectedBundle').textContent = bundle || '—';
            // sync query string
            const q = new URLSearchParams(location.search);
            q.set('mode', 'form');
            q.set('bundle', bundle || '');
            history.replaceState(null, '', '?' + q.toString());
            setMode('form');
            updateAutoCode();
        }

        function updateAutoCode() {
            const emp = ($('#employee_code').value || 'XXX').toUpperCase().slice(0, 3);
            const date = ($('#date').value || new Date().toISOString().slice(2, 10).replaceAll('-', '')).slice(2); // yymmdd
            // seq dummy
            const seq = '001';
            $('#autoCode').textContent = `SJH-${emp}-${date}-${seq}`;
        }

        function renderTransfers() {
            const tb = $('#transferTableBody');
            tb.innerHTML = '';
            transfersDummy.forEach(row => {
                const tr = document.createElement('tr');
                const statusBadge = row.status === 'received' ?
                    `<span class="pill" style="background:rgba(234,179,8,.12);border-color:rgba(234,179,8,.32);color:#fde68a">Received</span>` :
                    `<span class="pill pill-sisa">Sent</span>`;
                tr.innerHTML = `
          <td class="mono">${row.code}</td>
          <td class="mono">${row.bundle}</td>
          <td class="mono">${row.item}</td>
          <td class="text-end mono">${row.qty.toFixed(0)}</td>
          <td class="mono">${row.unit}</td>
          <td class="mono">${row.operator}</td>
          <td class="mono">${row.date}</td>
          <td>${statusBadge}</td>
        `;
                tb.appendChild(tr);
            });
        }

        // ===== Events =====
        document.addEventListener('DOMContentLoaded', () => {
            renderEmployees();
            renderGroupedBundles();
            renderTransfers();

            // init mode
            setMode(modeQS === 'form' ? 'form' : 'pick');

            // prefill from QS
            const bundleQS = qs.get('bundle');
            if (bundleQS) {
                gotoFormWithBundle(bundleQS);
            }

            // search
            $('#searchInput').addEventListener('input', (e) => {
                renderGroupedBundles(e.target.value);
            });
            $('#btnClear').addEventListener('click', () => {
                $('#searchInput').value = '';
                renderGroupedBundles('');
            });

            // change bundle button
            $('#btnChangeBundle').addEventListener('click', () => {
                const q = new URLSearchParams(location.search);
                q.set('mode', 'pick');
                q.delete('bundle');
                history.replaceState(null, '', '?' + q.toString());
                setMode('pick');
            });

            // form bits
            $('#employee_code').addEventListener('change', updateAutoCode);
            $('#date').addEventListener('change', updateAutoCode);

            // default date = today
            const today = new Date().toISOString().slice(0, 10);
            $('#date').value = today;
            updateAutoCode();

            // submit (simulate)
            $('#transferForm').addEventListener('submit', (e) => {
                e.preventDefault();
                const data = Object.fromEntries(new FormData(e.currentTarget).entries());
                // simple validation feedback
                if (!data.employee_code || !data.bundle_code) {
                    alert('Lengkapi operator & bundle.');
                    return;
                }
                const code = $('#autoCode').textContent;
                transfersDummy.unshift({
                    code,
                    bundle: data.bundle_code,
                    item: inferItemFromBundle(data.bundle_code),
                    qty: Number(data.qty || 0),
                    unit: data.unit || 'pcs',
                    operator: data.employee_code,
                    date: data.date,
                    status: 'sent'
                });
                renderTransfers();
                // toast
                showToast('Transfer tersimpan sebagai "Sent".');
                // reset minimal
                $('#qty').value = '';
                $('#note').value = '';
                updateAutoCode();
            });

            // preview
            $('#btnPreview').addEventListener('click', () => {
                const msg = `
Bundle : ${$('#bundle_code').value}
Operator: ${$('#employee_code').value}
Tanggal: ${$('#date').value}
Qty/Unit: ${$('#qty').value} ${$('#unit').value}
Catatan : ${$('#note').value || '-'}
Kode Otomatis: ${$('#autoCode').textContent}
        `.trim();
                showToast(msg, 5000);
            });

            // back button
            $('#btnBack').addEventListener('click', () => {
                history.length > 1 ? history.back() : location.href = '#';
            });
        });

        function inferItemFromBundle(bundle = '') {
            // contoh: BSJ-J7-251108-001 => J7 (kasus real bisa map ke J7BLK)
            const parts = bundle.split('-');
            return (parts[1] || 'ITEM');
        }

        // Simple toast
        function showToast(message, delay = 2000) {
            let holder = $('#toastHolder');
            if (!holder) {
                holder = document.createElement('div');
                holder.id = 'toastHolder';
                holder.className = 'position-fixed bottom-0 end-0 p-3';
                document.body.appendChild(holder);
            }
            const el = document.createElement('div');
            el.className = 'toast align-items-center text-bg-dark border-0 show';
            el.setAttribute('role', 'alert');
            el.innerHTML = `
        <div class="d-flex">
          <div class="toast-body">${message.replace(/\n/g,'<br>')}</div>
          <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
      `;
            holder.appendChild(el);
            setTimeout(() => el.remove(), delay);
        }
    </script>
</body>

</html>
