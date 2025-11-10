@php
    // Ambil daftar supplier untuk dropdown (opsional: kirim dari controller kalau mau lebih efisien)
    $supList = \App\Models\Supplier::orderBy('name')->get(['code', 'name']);
@endphp

<form method="GET" action="{{ route('purchasing.index') }}" class="card mb-3">
    <div class="card-body">
        <div class="row g-2 align-items-end">

            <div class="col-12 col-md-4">
                <label class="form-label">Cari Kode</label>
                <input type="search" name="q" value="{{ request('q') }}" class="form-control"
                    placeholder="INV-BKU-20251101-001 …">
            </div>

            <div class="col-6 col-md-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="">— Semua —</option>
                    @foreach (['draft' => 'Draft', 'posted' => 'Posted', 'done' => 'Selesai'] as $val => $label)
                        <option value="{{ $val }}" @selected(request('status') === $val)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-6 col-md-3">
                <label class="form-label">Supplier</label>
                <select name="supplier" class="form-select">
                    <option value="">— Semua —</option>
                    @foreach ($supList as $s)
                        <option value="{{ $s->code }}" @selected(request('supplier') === $s->code)>{{ $s->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-6 col-md-2">
                <label class="form-label">Per Halaman</label>
                <select name="per_page" class="form-select">
                    @foreach ([25, 50, 100] as $p)
                        <option value="{{ $p }}" @selected(request('per_page', 25) == $p)>{{ $p }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-12 mt-2 d-flex gap-2">
                <button class="btn btn-outline-light"><i class="bi bi-search me-1"></i> Terapkan</button>
                <a href="{{ route('purchasing.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>

        </div>
    </div>
</form>
