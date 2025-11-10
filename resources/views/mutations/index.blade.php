@extends('layouts.app')
@section('title', 'Inventory • Mutasi')
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h5 mb-0">Inventory Mutasi</h1>
    </div>

    <form method="GET" class="card mb-3">
        <div class="card-body row g-2">
            <div class="col-md-3"><label class="form-label">Item</label>
                <input class="form-control" name="item" value="{{ $qItem ?? '' }}" placeholder="FLC280BLK">
            </div>
            <div class="col-md-3"><label class="form-label">Ref Code</label>
                <input class="form-control" name="ref" value="{{ $qRef ?? '' }}" placeholder="INV-BKU-...">
            </div>
            <div class="col-md-3"><label class="form-label">Type</label>
                <select name="type" class="form-select">
                    <option value="">— Semua —</option>
                    @foreach (['PURCHASE', 'CUTTING_OUT', 'SEWING_OUT', 'ADJUSTMENT'] as $t)
                        <option value="{{ $t }}" @selected(($type ?? '') === $t)>{{ $t }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex align-items-end gap-2">
                <button class="btn btn-outline-light">Cari</button>
                <a class="btn btn-outline-secondary" href="{{ route('inventory.mutations.index') }}">Reset</a>
            </div>
        </div>
    </form>

    <div class="card">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Ref</th>
                        <th>Item</th>
                        <th class="text-center">Unit</th>
                        <th class="text-end">Qty In</th>
                        <th class="text-end">Qty Out</th>
                        <th class="text-end">Unit Cost</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($mutations as $m)
                        <tr>
                            <td class="mono">{{ $m->date }}</td>
                            <td class="mono">{{ $m->ref_type }} • {{ $m->ref_code }}</td>
                            <td class="mono">{{ $m->item_code }}</td>
                            <td class="text-center">{{ $m->unit }}</td>
                            <td class="text-end mono">{{ number_format($m->qty_in, 3, '.', '') + 0 }}</td>
                            <td class="text-end mono">{{ number_format($m->qty_out, 3, '.', '') + 0 }}</td>
                            <td class="text-end mono">
                                {{ $m->unit_cost > 0 ? 'Rp ' . number_format($m->unit_cost, 0, ',', '.') : '—' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Belum ada mutasi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($mutations->hasPages())
            <div class="card-footer">{{ $mutations->links() }}</div>
        @endif
    </div>
@endsection
