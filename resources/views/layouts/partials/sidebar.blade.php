@php
    $is = fn(...$names) => call_user_func_array([request(), 'routeIs'], $names);
    $url = fn($pattern) => request()->is($pattern);

    $openMaster = $is('items.*');
    $openPembelian = $url('purchasing*') || $is('purchasing.*');
    $openInv = $is('inventory.*') || $url('inventory*');

    // subgrup produksi
    $openCutting = $is('cutting.*') || $url('production/cutting*');
    $openJahit = $is('production.sewing.*') || $url('production/sewing*');
    $openPayroll = $is('payroll.*');

    // grup besar Produksi
    $openProd = $openCutting || $openJahit || $openPayroll;
@endphp

<aside class="sidebar desktop-fixed d-none d-lg-flex flex-column">
    <div class="p-3">
        <div class="brand mb-2">ERP • App</div>
        <div class="text-muted small">Navigasi</div>
    </div>

    <div class="px-2 pb-3 scroll-area" tabindex="0">
        <nav class="nav flex-column" role="navigation" aria-label="Sidebar">

            {{-- HOME --}}
            <a href="{{ url('/') }}" class="nav-link mx-1 mb-1">
                <i class="bi bi-house-door me-2"></i>
                <span @if (request()->is('/')) class="is-active" @endif>Home</span>
            </a>

            {{-- MASTER --}}
            <div class="nav-group-title mt-2">Master</div>
            <a class="nav-link mx-1 mb-1" data-bs-toggle="collapse" href="#navMaster"
                aria-expanded="{{ $openMaster ? 'true' : 'false' }}">
                <i class="bi bi-collection me-2"></i> Master
                <i class="bi bi-chevron-down chev"></i>
            </a>
            <div id="navMaster" class="collapse {{ $openMaster ? 'show' : '' }}" data-persist-collapse>
                <a href="{{ route('items.index') }}" class="nav-link mx-1 mb-1">
                    <i class="bi bi-box-seam me-2"></i>
                    <span @if ($is('items.index')) class="is-active" @endif>Items</span>
                </a>
                <a href="{{ route('items.create') }}" class="nav-link mx-1 mb-1">
                    <i class="bi bi-plus-square me-2"></i>
                    <span @if ($is('items.create')) class="is-active" @endif>Tambah Item</span>
                </a>
            </div>

            {{-- PEMBELIAN --}}
            <div class="nav-group-title mt-2">Pembelian</div>
            <a class="nav-link mx-1 mb-1" data-bs-toggle="collapse" href="#navPembelian"
                aria-expanded="{{ $openPembelian ? 'true' : 'false' }}">
                <i class="bi bi-bag-check me-2"></i> Pembelian
                <i class="bi bi-chevron-down chev"></i>
            </a>
            <div id="navPembelian" class="collapse {{ $openPembelian ? 'show' : '' }}" data-persist-collapse>
                <a href="{{ route('purchasing.index') }}" class="nav-link mx-1 mb-1">
                    <i class="bi bi-file-earmark-text me-2"></i>
                    <span @if ($is('purchasing.index')) class="is-active" @endif>Invoice</span>
                </a>
                <a href="{{ route('purchasing.create') }}" class="nav-link mx-1 mb-1">
                    <i class="bi bi-plus-square me-2"></i>
                    <span @if ($is('purchasing.create')) class="is-active" @endif>Buat Invoice</span>
                </a>
                <a href="{{ route('purchasing.returns.index') }}" class="nav-link mx-1 mb-1">
                    <i class="bi bi-arrow-90deg-left me-2"></i>
                    <span @if ($is('purchasing.returns.*')) class="is-active" @endif>Retur Pembelian</span>
                </a>
            </div>

            {{-- INVENTORY --}}
            <div class="nav-group-title mt-2">Inventory</div>
            <a class="nav-link mx-1 mb-1" data-bs-toggle="collapse" href="#navInventory"
                aria-expanded="{{ $openInv ? 'true' : 'false' }}">
                <i class="bi bi-boxes me-2"></i> Inventory
                <i class="bi bi-chevron-down chev"></i>
            </a>
            <div id="navInventory" class="collapse {{ $openInv ? 'show' : '' }}" data-persist-collapse>
                <a href="{{ route('inventory.mutations.index') }}" class="nav-link mx-1 mb-1">
                    <i class="bi bi-arrow-left-right me-2"></i>
                    <span @if ($is('inventory.mutations.index')) class="is-active" @endif>Mutasi</span>
                </a>
                <a href="{{ route('inventory.items') }}" class="nav-link mx-1 mb-1">
                    <i class="bi bi-clipboard2-data me-2"></i>
                    <span @if ($is('inventory.items')) class="is-active" @endif>Stok per Item</span>
                </a>
                <a href="{{ route('inventory.lots.index') }}" class="nav-link mx-1 mb-1">
                    <i class="bi bi-grid-3x3-gap me-2"></i> Stok per LOT
                </a>
                <a href="{{ route('inventory.adjustments.index') }}" class="nav-link mx-1 mb-1">
                    <i class="bi bi-sliders2 me-2"></i>
                    <span @if ($is('inventory.adjustments.*')) class="is-active" @endif>Adjustment</span>
                </a>
            </div>

            {{-- PRODUKSI --}}
            <div class="nav-group-title mt-2">Produksi</div>
            <a class="nav-link mx-1 mb-1" data-bs-toggle="collapse" href="#navProduksi"
                aria-expanded="{{ $openProd ? 'true' : 'false' }}">
                <i class="bi bi-cpu me-2"></i> Produksi
                <i class="bi bi-chevron-down chev"></i>
            </a>
            <div id="navProduksi" class="collapse {{ $openProd ? 'show' : '' }}" data-persist-collapse>

                {{-- Cutting --}}
                <a class="nav-link mx-2 mb-1" data-bs-toggle="collapse" href="#navCutting"
                    aria-expanded="{{ $openCutting ? 'true' : 'false' }}">
                    <i class="bi bi-scissors me-2"></i> Cutting
                    <i class="bi bi-chevron-down chev"></i>
                </a>
                <div id="navCutting" class="collapse {{ $openCutting ? 'show' : '' }}" data-persist-collapse>
                    <a href="{{ route('cutting.index') }}" class="nav-link mx-3 mb-1">
                        <i class="bi bi-list-ul me-2"></i>
                        <span @if ($is('cutting.index') && !request()->has('status')) class="is-active" @endif>Daftar / Transfer</span>
                    </a>
                    <a href="{{ route('cutting.create') }}" class="nav-link mx-3 mb-1">
                        <i class="bi bi-plus-square me-2"></i>
                        <span @if ($is('cutting.create')) class="is-active" @endif>Input Baru</span>
                    </a>
                    <a href="{{ route('cutting.index', ['status' => 'in_progress']) }}" class="nav-link mx-3 mb-1">
                        <i class="bi bi-inboxes me-2"></i>
                        <span @if ($is('cutting.index') && request('status') === 'in_progress') class="is-active" @endif>Terima / Proses</span>
                    </a>
                    <a href="{{ route('cutting.index', ['status' => 'done']) }}" class="nav-link mx-3 mb-1">
                        <i class="bi bi-check2-circle me-2"></i>
                        <span @if ($is('cutting.index') && request('status') === 'done') class="is-active" @endif>Selesai</span>
                    </a>
                    @if (Route::has('cutting.outputs.index'))
                        <a href="{{ route('cutting.outputs.index') }}" class="nav-link mx-3 mb-1">
                            <i class="bi bi-list-check me-2"></i>
                            <span @if ($is('cutting.outputs.*')) class="is-active" @endif>Output Cutting</span>
                        </a>
                    @endif
                </div>

                {{-- Jahit --}}
                <a class="nav-link mx-2 mb-1" data-bs-toggle="collapse" href="#navJahit"
                    aria-expanded="{{ $openJahit ? 'true' : 'false' }}">
                    <i class="bi bi-threads-fill me-2"></i> Jahit
                    <i class="bi bi-chevron-down chev"></i>
                </a>
                <div id="navJahit" class="collapse {{ $openJahit ? 'show' : '' }}" data-persist-collapse>
                    <a href="{{ route('production.sewing.transfer.index') }}" class="nav-link mx-3 mb-1">
                        <i class="bi bi-send-check me-2"></i>
                        <span @if ($is('production.sewing.transfer.index') && !request()->has('status')) class="is-active" @endif>Transfer</span>
                    </a>
                    <a href="{{ route('production.sewing.transfer.create') }}" class="nav-link mx-3 mb-1">
                        <i class="bi bi-plus-square me-2"></i>
                        <span @if ($is('production.sewing.transfer.create')) class="is-active" @endif>Kirim Baru</span>
                    </a>
                    <a href="{{ route('production.sewing.transfer.index', ['status' => 'received']) }}"
                        class="nav-link mx-3 mb-1">
                        <i class="bi bi-inboxes me-2"></i>
                        <span @if ($is('production.sewing.transfer.index') && request('status') === 'received') class="is-active" @endif>Terima / Proses</span>
                    </a>
                    <a href="{{ route('production.sewing.transfer.index', ['status' => 'done']) }}"
                        class="nav-link mx-3 mb-1">
                        <i class="bi bi-check2-circle me-2"></i>
                        <span @if ($is('production.sewing.transfer.index') && request('status') === 'done') class="is-active" @endif>Selesai</span>
                    </a>
                    @if (Route::has('production.sewing.outputs.index'))
                        <a href="{{ route('production.sewing.outputs.index') }}" class="nav-link mx-3 mb-1">
                            <i class="bi bi-list-check me-2"></i>
                            <span @if ($is('production.sewing.outputs.*')) class="is-active" @endif>Output Sewing</span>
                        </a>
                    @endif
                </div>

                {{-- Payroll --}}
                <a class="nav-link mx-2 mb-1" data-bs-toggle="collapse" href="#navPayroll"
                    aria-expanded="{{ $openPayroll ? 'true' : 'false' }}">
                    <i class="bi bi-cash-stack me-2"></i> Payroll
                    <i class="bi bi-chevron-down chev"></i>
                </a>
                <div id="navPayroll" class="collapse {{ $openPayroll ? 'show' : '' }}" data-persist-collapse>
                    <a href="{{ route('payroll.index') }}" class="nav-link mx-3 mb-1">
                        <i class="bi bi-list-ul me-2"></i>
                        <span @if ($is('payroll.index')) class="is-active" @endif>Daftar Payroll</span>
                    </a>
                    @if (Route::has('payroll.settings'))
                        <a href="{{ route('payroll.settings') }}" class="nav-link mx-3 mb-1">
                            <i class="bi bi-gear me-2"></i>
                            <span @if ($is('payroll.settings')) class="is-active" @endif>Pengaturan</span>
                        </a>
                    @endif
                </div>
            </div>

            {{-- LAINNYA --}}
            <div class="nav-group-title mt-2">Lainnya</div>
            <a href="{{ url('/warehouse') }}" class="nav-link mx-1 mb-1">
                <i class="bi bi-building-gear me-2"></i>
                <span @if ($url('warehouse')) class="is-active" @endif>Gudang</span>
            </a>
            <a href="{{ url('/reports') }}" class="nav-link mx-1 mb-1">
                <i class="bi bi-bar-chart-line me-2"></i>
                <span @if ($url('reports')) class="is-active" @endif>Laporan</span>
            </a>

        </nav>
    </div>
</aside>
