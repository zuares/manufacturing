@extends('layouts.app')

@section('title', 'Inventory • Dashboard Stok')

@push('head')
    <style>
        .card {
            background: var(--card);
            border: 1px solid var(--line);
            border-radius: 14px;
        }

        .mono {
            font-variant-numeric: tabular-nums;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono";
        }

        .table thead th.sticky {
            position: sticky;
            top: 0;
            background: var(--panel, #0f172a);
            z-index: 2;
        }

        .row-hover tbody tr:hover {
            background: #0e1628;
        }

        /* Grid kartu (mobile-first) */
        .grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: .75rem;
        }

        @media (min-width: 480px) {
            .grid {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (min-width: 768px) {
            .grid {
                grid-template-columns: 1fr 1fr 1fr;
            }
        }

        @media (min-width: 1200px) {
            .grid {
                grid-template-columns: 1fr 1fr 1fr 1fr;
            }
        }

        .ik-item {
            padding: .875rem;
            border-radius: 12px;
            border: 1px solid var(--line);
            background: var(--card);
        }

        .ik-title {
            font-weight: 600;
        }

        .ik-sub {
            color: var(--muted);
            font-size: .825rem;
        }

        .ik-row {
            display: flex;
            justify-content: space-between;
            margin-top: .35rem;
        }

        .ik-lbl {
            color: var(--muted);
            font-size: .8rem;
        }

        .ik-val {
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono";
        }

        /* Toggle: sembunyikan tabel di mobile, tampilkan grid */
        .block-desktop {
            display: none;
        }

        .block-mobile {
            display: block;
        }

        @media (min-width: 992px) {
            .block-desktop {
                display: block;
            }

            .block-mobile {
                display: none;
            }
        }

        /* Loader sentinel */
        #sentinel {
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--muted);
        }
    </style>
@endpush

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h1 class="h5 mb-0">Dashboard Stok</h1>
        <a href="{{ route('purchasing.index') }}" class="btn btn-outline-light">
            <i class="bi bi-receipt me-1"></i> Purchasing
        </a>
    </div>

    <div class="card mb-3">
        <div class="card-body">
            <form class="row g-2 align-items-end" method="GET" action="{{ route('inventory.items') }}">
                <div class="col-12 col-md-5">
                    <label class="form-label">Cari Item</label>
                    <input type="text" name="q" value="{{ $q }}" class="form-control"
                        placeholder="Kode / nama item">
                </div>
                <div class="col-6 col-md-3">
                    <label class="form-label">Saldo s/d Tanggal</label>
                    <input type="date" name="as_of" value="{{ $asOf }}" class="form-control">
                </div>
                <div class="col-6 col-md-4 d-flex gap-2">
                    <button class="btn btn-primary"><i class="bi bi-search me-1"></i> Tampilkan</button>
                    <a href="{{ route('inventory.items') }}" class="btn btn-outline-light">Reset</a>
                </div>
            </form>
        </div>
    </div>

    {{-- TABEL untuk desktop --}}
    <div class="card mb-3 block-desktop">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table align-middle mb-0 row-hover">
                    <thead>
                        <tr>
                            <th class="sticky" style="width:40%;">Item</th>
                            <th class="sticky text-center" style="width:8%;">UOM</th>
                            <th class="sticky text-end" style="width:16%;">Stock Qty</th>
                            <th class="sticky text-end" style="width:16%;">Avg Cost</th>
                            <th class="sticky text-end" style="width:18%;">Stock Value</th>
                            <th class="sticky text-center" style="width:1%;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="desktop-body">
                        @include('inventory.partials.rows_cards', ['items' => $items])
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- GRID kartu untuk mobile/tablet --}}
    <div class="block-mobile">
        <div id="mobile-grid" class="grid">
            @foreach ($items as $it)
                @php
                    $qty = (float) ($it->stock_qty ?? 0);
                    $cost = (float) ($it->avg_unit_cost ?? 0);
                    $val = $qty * $cost;
                @endphp
                <div class="ik-item">
                    <div class="ik-title">{{ $it->name }}</div>
                    <div class="ik-sub mono">{{ $it->code }}</div>
                    <div class="ik-row">
                        <div class="ik-lbl">UOM</div>
                        <div class="ik-val">{{ $it->uom ?? 'pcs' }}</div>
                    </div>
                    <div class="ik-row">
                        <div class="ik-lbl">Stock Qty</div>
                        <div class="ik-val">{{ number_format($qty, 2, ',', '.') }}</div>
                    </div>
                    <div class="ik-row">
                        <div class="ik-lbl">Avg Cost</div>
                        <div class="ik-val">{{ number_format($cost, 2, ',', '.') }}</div>
                    </div>
                    <div class="ik-row">
                        <div class="ik-lbl">Stock Value</div>
                        <div class="ik-val">Rp {{ number_format(round($val, 0), 0, ',', '.') }}</div>
                    </div>
                    <div class="mt-2 d-flex">
                        <a class="btn btn-outline-light btn-sm w-100" href="{{ route('inventory.stock.card', $it) }}">
                            <i class="bi bi-journal-text me-1"></i> Kartu
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Sentinel untuk Infinite Scroll --}}
    <div id="sentinel" data-next="{{ $items->nextPageUrl() ?? '' }}">
        <span class="small">Memuat...</span>
    </div>
@endsection

@push('scripts')
    <script>
        (() => {
            const sentinel = document.getElementById('sentinel');
            let nextUrl = sentinel?.dataset?.next || '';
            let loading = false;
            if (!sentinel) return;

            const params = new URLSearchParams(window.location.search); // bawa q & as_of

            async function loadMore() {
                if (!nextUrl || loading) return;
                loading = true;

                try {
                    // build URL chunk (selalu ke itemsChunk agar HTML partial + next url)
                    const url = new URL("{{ route('inventory.items.chunk') }}", window.location.origin);
                    // ambil page dari nextUrl bila ada
                    const nx = new URL(nextUrl, window.location.origin);
                    const nxPage = nx.searchParams.get('page') || '';
                    if (nxPage) params.set('page', nxPage);
                    url.search = params.toString();

                    const res = await fetch(url.toString(), {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    });
                    if (!res.ok) throw new Error('Network error');
                    const data = await res.json();

                    // sisipkan ke desktop table body
                    const tbody = document.getElementById('desktop-body');
                    if (tbody && data.html) {
                        const tmp = document.createElement('tbody');
                        tmp.innerHTML = data.html;
                        // pindahkan <tr> saja
                        tmp.querySelectorAll('tr').forEach(tr => tbody.appendChild(tr));
                    }

                    // sisipkan ke mobile grid
                    const grid = document.getElementById('mobile-grid');
                    if (grid) {
                        // parse dari data.html juga, karena partial berisi <tr>.
                        const tmp2 = document.createElement('tbody');
                        tmp2.innerHTML = data.html;
                        tmp2.querySelectorAll('tr').forEach(tr => {
                            // konversi tiap <tr> ke kartu mini agar konsisten → ambil data dari dataset
                            const card = trToCard(tr);
                            if (card) grid.appendChild(card);
                        });
                    }

                    nextUrl = data.next || '';
                    sentinel.dataset.next = nextUrl || '';
                    if (!nextUrl) {
                        sentinel.innerHTML = '<span class="small text-muted">Semua data sudah dimuat.</span>';
                        io.disconnect?.();
                    }
                } catch (e) {
                    console.error(e);
                    sentinel.innerHTML = '<span class="small text-danger">Gagal memuat data.</span>';
                } finally {
                    loading = false;
                }
            }

            // Konversi <tr> → card mobile (ambil teks tiap sel)
            function trToCard(tr) {
                try {
                    const tds = tr.querySelectorAll('td');
                    if (tds.length < 6) return null;

                    const name = tds[0].querySelector('.fw-semibold')?.textContent?.trim() || '';
                    const code = tds[0].querySelector('.mono')?.textContent?.trim() || '';
                    const uom = tds[1]?.textContent?.trim() || 'pcs';
                    const qty = tds[2]?.textContent?.trim() || '0,00';
                    const cost = tds[3]?.textContent?.trim() || '0,00';
                    const val = tds[4]?.textContent?.trim() || 'Rp 0';

                    const div = document.createElement('div');
                    div.className = 'ik-item';
                    div.innerHTML = `
        <div class="ik-title">${name}</div>
        <div class="ik-sub mono">${code}</div>
        <div class="ik-row"><div class="ik-lbl">UOM</div><div class="ik-val">${uom}</div></div>
        <div class="ik-row"><div class="ik-lbl">Stock Qty</div><div class="ik-val">${qty}</div></div>
        <div class="ik-row"><div class="ik-lbl">Avg Cost</div><div class="ik-val">${cost}</div></div>
        <div class="ik-row"><div class="ik-lbl">Stock Value</div><div class="ik-val">${val}</div></div>
      `;
                    const action = tds[5]?.querySelector('a');
                    if (action) {
                        const btn = document.createElement('a');
                        btn.className = 'btn btn-outline-light btn-sm w-100 mt-2';
                        btn.href = action.href;
                        btn.innerHTML = '<i class="bi bi-journal-text me-1"></i> Kartu';
                        div.appendChild(btn);
                    }
                    return div;
                } catch {
                    return null;
                }
            }

            const io = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) loadMore();
                });
            }, {
                rootMargin: '400px 0px'
            });
            io.observe(sentinel);
        })();
    </script>
@endpush
