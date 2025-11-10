@php
    // gunakan flag yang sama agar state awal konsisten
    $is = fn(...$names) => call_user_func_array([request(), 'routeIs'], $names);
    $url = fn($pattern) => request()->is($pattern);

    $openMaster = $is('items.*');
    $openPembelian = $url('purchasing*') || $is('purchasing.*');
    $openInv = $is('inventory.*') || $url('inventory*');

    $openCutting = $is('cutting.*') || $url('production/cutting*');
    $openJahit = $is('production.sewing.*') || $url('production/sewing*');
    $openPayroll = $is('payroll.*');
    $openProd = $openCutting || $openJahit || $openPayroll;
@endphp

<div class="offcanvas offcanvas-start sidebar d-lg-none" tabindex="-1" id="offSidebar" aria-labelledby="offSidebarLabel">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title brand" id="offSidebarLabel">ERP • App</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
    </div>

    <div class="offcanvas-body px-2">
        <nav class="nav flex-column" role="navigation" aria-label="Mobile Sidebar">
            {{-- HOME --}}
            <a href="{{ url('/') }}" class="nav-link mx-1 mb-1 {{ request()->is('/') ? 'active-soft' : '' }}"
                data-bs-dismiss="offcanvas">
                <i class="bi bi-house-door me-2"></i> Home
            </a>

            {{-- MASTER --}}
            <div class="nav-group-title mt-2">Master</div>
            <a class="nav-link mx-1 mb-1" data-bs-toggle="collapse" href="#mMaster"
                aria-expanded="{{ $openMaster ? 'true' : 'false' }}" aria-controls="mMaster">
                <i class="bi bi-collection me-2"></i> Master
                <i class="bi bi-chevron-down chev"></i>
            </a>
            <div id="mMaster" class="collapse {{ $openMaster ? 'show' : '' }}" data-persist-collapse>
                <a href="{{ route('items.index') }}"
                    class="nav-link mx-1 mb-1 {{ $is('items.index') ? 'active-soft' : '' }}"
                    data-bs-dismiss="offcanvas">
                    <i class="bi bi-box-seam me-2"></i> Items
                </a>
                <a href="{{ route('items.create') }}"
                    class="nav-link mx-1 mb-1 {{ $is('items.create') ? 'active-soft' : '' }}"
                    data-bs-dismiss="offcanvas">
                    <i class="bi bi-plus-square me-2"></i> Tambah Item
                </a>
            </div>

            {{-- PEMBELIAN --}}
            <div class="nav-group-title mt-2">Pembelian</div>
            <a class="nav-link mx-1 mb-1" data-bs-toggle="collapse" href="#mPembelian"
                aria-expanded="{{ $openPembelian ? 'true' : 'false' }}" aria-controls="mPembelian">
                <i class="bi bi-bag-check me-2"></i> Pembelian
                <i class="bi bi-chevron-down chev"></i>
            </a>
            <div id="mPembelian" class="collapse {{ $openPembelian ? 'show' : '' }}" data-persist-collapse>
                <a href="{{ route('purchasing.index') }}"
                    class="nav-link mx-1 mb-1 {{ $is('purchasing.index') ? 'active-soft' : '' }}"
                    data-bs-dismiss="offcanvas">
                    <i class="bi bi-file-earmark-text me-2"></i> Invoice
                </a>
                <a href="{{ route('purchasing.create') }}"
                    class="nav-link mx-1 mb-1 {{ $is('purchasing.create') ? 'active-soft' : '' }}"
                    data-bs-dismiss="offcanvas">
                    <i class="bi bi-plus-square me-2"></i> Buat Invoice
                </a>
                <a href="{{ route('purchasing.returns.index') }}"
                    class="nav-link mx-1 mb-1 {{ $is('purchasing.returns.*') ? 'active-soft' : '' }}"
                    data-bs-dismiss="offcanvas">
                    <i class="bi bi-arrow-90deg-left me-2"></i> Retur Pembelian
                </a>
            </div>

            {{-- INVENTORY --}}
            <div class="nav-group-title mt-2">Inventory</div>
            <a class="nav-link mx-1 mb-1" data-bs-toggle="collapse" href="#mInventory"
                aria-expanded="{{ $openInv ? 'true' : 'false' }}" aria-controls="mInventory">
                <i class="bi bi-boxes me-2"></i> Inventory
                <i class="bi bi-chevron-down chev"></i>
            </a>
            <div id="mInventory" class="collapse {{ $openInv ? 'show' : 'hide' }}" data-persist-collapse>
                <a href="{{ route('inventory.mutations.index') }}"
                    class="nav-link mx-1 mb-1 {{ $is('inventory.mutations.index') ? 'active-soft' : '' }}"
                    data-bs-dismiss="offcanvas">
                    <i class="bi bi-arrow-left-right me-2"></i> Mutasi
                </a>
                <a href="{{ route('inventory.items') }}"
                    class="nav-link mx-1 mb-1 {{ $is('inventory.items') ? 'active-soft' : '' }}"
                    data-bs-dismiss="offcanvas">
                    <i class="bi bi-clipboard2-data me-2"></i> Stok per Item
                </a>
                <a href="{{ route('inventory.lots.index') }}"
                    class="nav-link mx-1 mb-1 {{ $is('inventory.lots.index') ? 'active-soft' : '' }}"
                    data-bs-dismiss="offcanvas">
                    <i class="bi bi-grid-3x3-gap me-2"></i> Stok per LOT
                </a>
                <a href="{{ route('inventory.adjustments.index') }}"
                    class="nav-link mx-1 mb-1 {{ $is('inventory.adjustments.*') ? 'active-soft' : '' }}"
                    data-bs-dismiss="offcanvas">
                    <i class="bi bi-sliders2 me-2"></i> Adjustment
                </a>
            </div>

            {{-- PRODUKSI --}}
            <div class="nav-group-title mt-2">Produksi</div>
            <a class="nav-link mx-1 mb-1" data-bs-toggle="collapse" href="#mProduksi"
                aria-expanded="{{ $openProd ? 'true' : 'false' }}" aria-controls="mProduksi">
                <i class="bi bi-cpu me-2"></i> Produksi
                <i class="bi bi-chevron-down chev"></i>
            </a>
            <div id="mProduksi" class="collapse {{ $openProd ? 'show' : '' }}" data-persist-collapse>
                {{-- Cutting --}}
                <a class="nav-link mx-2 mb-1" data-bs-toggle="collapse" href="#mCutting"
                    aria-expanded="{{ $openCutting ? 'true' : 'false' }}" aria-controls="mCutting">
                    <i class="bi bi-scissors me-2"></i> Cutting
                    <i class="bi bi-chevron-down chev"></i>
                </a>
                <div id="mCutting" class="collapse {{ $openCutting ? 'show' : '' }}" data-persist-collapse>
                    <a href="{{ route('cutting.index') }}"
                        class="nav-link mx-3 mb-1 {{ $is('cutting.index') && !request()->has('status') ? 'active-soft' : '' }}"
                        data-bs-dismiss="offcanvas">
                        <i class="bi bi-list-ul me-2"></i> Daftar / Transfer
                    </a>
                    <a href="{{ route('cutting.create') }}"
                        class="nav-link mx-3 mb-1 {{ $is('cutting.create') ? 'active-soft' : '' }}"
                        data-bs-dismiss="offcanvas">
                        <i class="bi bi-plus-square me-2"></i> Input Baru
                    </a>
                    <a href="{{ route('cutting.index', ['status' => 'in_progress']) }}"
                        class="nav-link mx-3 mb-1 {{ $is('cutting.index') && request('status') === 'in_progress' ? 'active-soft' : '' }}"
                        data-bs-dismiss="offcanvas">
                        <i class="bi bi-inboxes me-2"></i> Terima / Proses
                    </a>
                    <a href="{{ route('cutting.index', ['status' => 'done']) }}"
                        class="nav-link mx-3 mb-1 {{ $is('cutting.index') && request('status') === 'done' ? 'active-soft' : '' }}"
                        data-bs-dismiss="offcanvas">
                        <i class="bi bi-check2-circle me-2"></i> Selesai
                    </a>
                    @if (Route::has('cutting.outputs.index'))
                        <a href="{{ route('cutting.outputs.index') }}"
                            class="nav-link mx-3 mb-1 {{ $is('cutting.outputs.*') ? 'active-soft' : '' }}"
                            data-bs-dismiss="offcanvas">
                            <i class="bi bi-list-check me-2"></i> Output Cutting
                        </a>
                    @endif
                </div>

                {{-- Jahit --}}
                <a class="nav-link mx-2 mb-1" data-bs-toggle="collapse" href="#mJahit"
                    aria-expanded="{{ $openJahit ? 'true' : 'false' }}" aria-controls="mJahit">
                    <i class="bi bi-threads-fill me-2"></i> Jahit
                    <i class="bi bi-chevron-down chev"></i>
                </a>
                <div id="mJahit" class="collapse {{ $openJahit ? 'show' : '' }}" data-persist-collapse>
                    <a href="{{ route('production.sewing.transfer.index') }}"
                        class="nav-link mx-3 mb-1 {{ $is('production.sewing.transfer.index') && !request()->has('status') ? 'active-soft' : '' }}"
                        data-bs-dismiss="offcanvas">
                        <i class="bi bi-send-check me-2"></i> Transfer
                    </a>
                    <a href="{{ route('production.sewing.transfer.create') }}"
                        class="nav-link mx-3 mb-1 {{ $is('production.sewing.transfer.create') ? 'active-soft' : '' }}"
                        data-bs-dismiss="offcanvas">
                        <i class="bi bi-plus-square me-2"></i> Kirim Baru
                    </a>
                    <a href="{{ route('production.sewing.transfer.index', ['status' => 'received']) }}"
                        class="nav-link mx-3 mb-1 {{ $is('production.sewing.transfer.index') && request('status') === 'received' ? 'active-soft' : '' }}"
                        data-bs-dismiss="offcanvas">
                        <i class="bi bi-inboxes me-2"></i> Terima / Proses
                    </a>
                    <a href="{{ route('production.sewing.transfer.index', ['status' => 'done']) }}"
                        class="nav-link mx-3 mb-1 {{ $is('production.sewing.transfer.index') && request('status') === 'done' ? 'active-soft' : '' }}"
                        data-bs-dismiss="offcanvas">
                        <i class="bi bi-check2-circle me-2"></i> Selesai
                    </a>
                    @if (Route::has('production.sewing.outputs.index'))
                        <a href="{{ route('production.sewing.outputs.index') }}"
                            class="nav-link mx-3 mb-1 {{ $is('production.sewing.outputs.*') ? 'active-soft' : '' }}"
                            data-bs-dismiss="offcanvas">
                            <i class="bi bi-list-check me-2"></i> Output Sewing
                        </a>
                    @endif
                </div>

                {{-- Payroll --}}
                <a class="nav-link mx-2 mb-1" data-bs-toggle="collapse" href="#mPayroll"
                    aria-expanded="{{ $openPayroll ? 'true' : 'false' }}" aria-controls="mPayroll">
                    <i class="bi bi-cash-stack me-2"></i> Payroll
                    <i class="bi bi-chevron-down chev"></i>
                </a>
                <div id="mPayroll" class="collapse {{ $openPayroll ? 'show' : '' }}" data-persist-collapse>
                    <a href="{{ route('payroll.index') }}"
                        class="nav-link mx-3 mb-1 {{ $is('payroll.index') ? 'active-soft' : '' }}"
                        data-bs-dismiss="offcanvas">
                        <i class="bi bi-list-ul me-2"></i> Daftar Payroll
                    </a>
                    @if (Route::has('payroll.settings'))
                        <a href="{{ route('payroll.settings') }}"
                            class="nav-link mx-3 mb-1 {{ $is('payroll.settings') ? 'active-soft' : '' }}"
                            data-bs-dismiss="offcanvas">
                            <i class="bi bi-gear me-2"></i> Pengaturan
                        </a>
                    @endif
                </div>
            </div>

            {{-- LAINNYA --}}
            <div class="nav-group-title mt-2">Lainnya</div>
            <a href="{{ url('/warehouse') }}"
                class="nav-link mx-1 mb-1 {{ $url('warehouse') ? 'active-soft' : '' }}" data-bs-dismiss="offcanvas">
                <i class="bi bi-building-gear me-2"></i> Gudang
            </a>
            <a href="{{ url('/reports') }}" class="nav-link mx-1 mb-1 {{ $url('reports') ? 'active-soft' : '' }}"
                data-bs-dismiss="offcanvas">
                <i class="bi bi-bar-chart-line me-2"></i> Laporan
            </a>
        </nav>
    </div>
</div>
