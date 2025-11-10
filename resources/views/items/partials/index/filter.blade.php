<form method="GET" class="card mb-3">
    <div class="card-body row g-2 align-items-end">
        <div class="col-12 col-md-4">
            <label class="form-label text-muted small">Cari</label>
            <input type="text" name="q" value="{{ $q }}" class="form-control"
                placeholder="Kode / Nama item…">
        </div>

        <div class="col-6 col-md-3">
            <label class="form-label text-muted small">Kelas</label>
            <select name="item_class" class="form-select">
                <option value="">Semua kelas</option>
                @foreach ($itemClasses as $c)
                    <option value="{{ $c->code }}" @selected(request('item_class') == $c->code || request('item_class') == $c->id)>
                        {{ $c->name }} ({{ $c->code }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-6 col-md-3">
            <label class="form-label text-muted small">Kategori</label>
            <select name="product_category" class="form-select">
                <option value="">Semua kategori</option>
                @foreach ($productCategories as $c)
                    <option value="{{ $c->code }}" @selected(request('product_category') == $c->code || request('product_category') == $c->id)>
                        {{ $c->name }} ({{ $c->code }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-6 col-md-2">
            <label class="form-label text-muted small">Per halaman</label>
            <select name="per_page" class="form-select">
                @foreach ([25, 50, 100, 200] as $pp)
                    <option value="{{ $pp }}" @selected((int) request('per_page', 50) === $pp)>{{ $pp }}</option>
                @endforeach
            </select>
        </div>

        <div class="col-12 col-md-auto">
            <button class="btn btn-outline-light">
                <i class="bi bi-search me-1"></i> Tampilkan
            </button>
        </div>
    </div>
</form>
