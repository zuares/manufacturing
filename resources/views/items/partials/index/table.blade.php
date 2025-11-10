<div class="card">
    <div class="table-responsive">
        <table class="table align-middle mb-0 row-hover" id="itemTable">
            <thead>
                <tr>
                    <th class="sticky">Kode</th>
                    <th class="sticky">Nama</th>
                    <th class="sticky">Kelas</th>
                    <th class="sticky">Kategori</th>
                    <th class="sticky text-center">UOM</th>
                    <th class="sticky text-end">Stock</th>
                    <th class="sticky text-end">Harga</th>
                    <th class="sticky text-center">Aksi</th>
                </tr>
            </thead>
            <tbody id="itemBody">
                @foreach ($items as $it)
                    @include('items.partials.index.row', ['it' => $it])
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- marker untuk JS --}}
    <div id="nextPageUrl" data-url="{{ $items->hasMorePages() ? $items->nextPageUrl() : '' }}"></div>

    <div id="scrollLoader" class="loader">
        @if ($items->hasMorePages())
            <div id="loadTrigger">Memuat data berikutnya...</div>
        @else
            <span class="text-muted small">Semua data sudah ditampilkan.</span>
        @endif
    </div>
</div>
