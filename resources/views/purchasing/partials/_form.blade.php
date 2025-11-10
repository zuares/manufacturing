<div class="row g-3">

    {{-- Kode --}}
    <div class="col-md-4">
        <label class="form-label required">Kode Item</label>
        <input type="text" name="code" value="{{ old('code', $item->code ?? '') }}"
            class="form-control @error('code') is-invalid @enderror" placeholder="Contoh: FLC280BLK">
        @error('code')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Nama --}}
    <div class="col-md-8">
        <label class="form-label required">Nama Item</label>
        <input type="text" name="name" value="{{ old('name', $item->name ?? '') }}"
            class="form-control @error('name') is-invalid @enderror" placeholder="Contoh: Fleece 280 Black">
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Kelas Item --}}
    <div class="col-md-6 col-lg-4">
        <label class="form-label required">Kelas Item</label>
        <select name="item_class_code" class="form-select @error('item_class_code') is-invalid @enderror">
            <option value="">— Pilih —</option>
            @foreach ($itemClasses ?? [] as $cls)
                <option value="{{ $cls->code }}" @selected(old('item_class_code', $item->item_class_code ?? '') == $cls->code)>
                    {{ $cls->code }} — {{ $cls->name }}
                </option>
            @endforeach
        </select>
        @error('item_class_code')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Kategori Produk --}}
    <div class="col-md-6 col-lg-4">
        <label class="form-label">Kategori Produk</label>
        <select name="product_category_code" class="form-select @error('product_category_code') is-invalid @enderror">
            <option value="">— Tidak ada —</option>
            @foreach ($productCategories ?? [] as $cat)
                <option value="{{ $cat->code }}" @selected(old('product_category_code', $item->product_category_code ?? '') == $cat->code)>
                    {{ $cat->code }} — {{ $cat->name }}
                </option>
            @endforeach
        </select>
        @error('product_category_code')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Satuan (UOM) --}}
    <div class="col-md-6 col-lg-4">
        <label class="form-label required">Satuan (UOM)</label>
        <input type="text" name="uom" value="{{ old('uom', $item->uom ?? '') }}"
            class="form-control @error('uom') is-invalid @enderror" placeholder="Contoh: kg, m, pcs">
        @error('uom')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

</div>
