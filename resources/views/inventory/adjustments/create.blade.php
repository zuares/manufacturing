{{-- resources/views/inventory/adjustments/create.blade.php --}}
@extends('layouts.app')

@section('title', 'Inventory • New Adjustment')

@push('head')
    <style>
        .card {
            background: var(--card);
            border: 1px solid var(--line);
            border-radius: 14px
        }

        .form-label {
            color: var(--muted);
            font-size: .9rem
        }

        .mono {
            font-variant-numeric: tabular-nums;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono"
        }
    </style>
@endpush

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h1 class="h5 mb-0">Buat Inventory Adjustment</h1>
        <a href="{{ route('inventory.adjustments.index') }}" class="btn btn-outline-light">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <form action="{{ route('inventory.adjustments.store') }}" method="POST" class="card">
        @csrf
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Tanggal</label>
                    <input type="date" name="date" value="{{ old('date', now()->toDateString()) }}"
                        class="form-control" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Tipe</label>
                    <select name="type" class="form-select" required>
                        <option value="IN" @selected(old('type') === 'IN')>IN (Tambah Stok)</option>
                        <option value="OUT" @selected(old('type') === 'OUT')>OUT (Kurangi Stok)</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Alasan</label>
                    <input type="text" name="reason" value="{{ old('reason') }}" class="form-control"
                        placeholder="Contoh: Koreksi fisik, rusak, hilang..." required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Item</label>
                    <select name="item_code" class="form-select" required>
                        <option value="">— Pilih Item —</option>
                        @foreach ($items as $it)
                            <option value="{{ $it->code }}" @selected(old('item_code') === $it->code)>
                                {{ $it->name }} ({{ $it->code }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">UOM</label>
                    <input type="text" name="unit" value="{{ old('unit') }}" class="form-control"
                        placeholder="pcs/kg/m">
                    <div class="form-text">Kosongkan untuk auto (ikut UOM item)</div>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Qty</label>
                    <input type="number" step="0.001" min="0.001" name="qty" value="{{ old('qty') }}"
                        class="form-control mono" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Unit Cost</label>
                    <input type="number" step="0.01" min="0" name="unit_cost" value="{{ old('unit_cost', 0) }}"
                        class="form-control mono">
                    <div class="form-text">Wajib &gt; 0 bila IN</div>
                </div>

                <div class="col-12">
                    <label class="form-label">Catatan</label>
                    <textarea name="note" rows="2" class="form-control" placeholder="Opsional">{{ old('note') }}</textarea>
                </div>
            </div>
        </div>
        <div class="card-footer d-flex justify-content-end gap-2">
            <button class="btn btn-primary"><i class="bi bi-save me-1"></i> Simpan Draft</button>
        </div>
    </form>
@endsection
