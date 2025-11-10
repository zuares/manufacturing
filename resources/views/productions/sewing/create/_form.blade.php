@php
    $bundle = optional($bundles)->firstWhere('bundle_code', $selectedBundle ?? '');
    $qtyAvail = (float) ($bundle->qty ?? 0);
    $unitAvail = $bundle->unit ?? 'pcs';
    $itemName = $bundle?->item?->name ?? $bundle?->item_code;
    $qtyDefault = $qtyAvail > 0 ? number_format($qtyAvail, 3, '.', '') : '0.001';
    $today = now()->toDateString(); // format YYYY-MM-DD
@endphp

<form action="{{ route('production.sewing.transfer.store') }}" method="POST" class="card" id="sewingForm">
    @csrf

    <div class="card-body">
        <div class="row g-3">
            {{-- Operator --}}
            <div class="col-md-4">
                <label class="form-label required">Operator</label>
                <select id="employeeSelect" name="employee_code"
                    class="form-select @error('employee_code') is-invalid @enderror" required>
                    <option value="">— Pilih —</option>
                    @foreach ($employees as $e)
                        <option value="{{ $e->code }}" @selected(old('employee_code') === $e->code)>
                            {{ $e->name }} ({{ $e->code }})
                        </option>
                    @endforeach
                </select>
                @error('employee_code')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Tanggal (auto hari ini) --}}
            <div class="col-md-3">
                <label class="form-label required">Tanggal</label>
                <input type="date" name="date" id="dateInput"
                    class="form-control @error('date') is-invalid @enderror" value="{{ old('date', $today) }}" required>
                @error('date')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            {{-- Bundle (disabled visual + hidden) --}}
            <div class="col-md-3">
                <label class="form-label required">Bundle</label>
                <input class="form-control mono" value="{{ $selectedBundle }}" disabled>
                <input type="hidden" name="bundle_code" value="{{ old('bundle_code', $selectedBundle) }}">
                <div class="help">Item: {{ $itemName }}</div>
                @error('bundle_code')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            {{-- Unit (disabled visual + hidden) --}}
            <div class="col-md-2">
                <label class="form-label required">Unit</label>
                <input class="form-control mono" value="{{ $unitAvail }}" disabled>
                <input type="hidden" name="unit" value="{{ old('unit', $unitAvail) }}">
            </div>

            {{-- Qty (UX nyaman) --}}
            <div class="col-md-2">
                <label class="form-label required d-flex justify-content-between align-items-center">
                    <span>Qty</span>
                    <button type="button" class="btn btn-link p-0 small" id="btnAll">Pakai semua</button>
                </label>
                <div class="input-group">
                    <button class="btn btn-outline-secondary" type="button" id="btnDec">–</button>
                    <input type="number" step="0.001" min="0.001" max="{{ $qtyAvail }}"
                        class="form-control text-end @error('qty') is-invalid @enderror" name="qty" id="qty"
                        value="{{ old('qty', $qtyDefault) }}" required>
                    <button class="btn btn-outline-secondary" type="button" id="btnInc">+</button>
                </div>
                <div class="form-text mono">
                    Maks: {{ number_format($qtyAvail, 3, ',', '.') }} {{ $unitAvail }}
                </div>
            </div>

            {{-- Catatan --}}
            <div class="col-12">
                <label class="form-label">Catatan</label>
                <textarea class="form-control @error('note') is-invalid @enderror" name="note" rows="2" placeholder="Opsional">{{ old('note') }}</textarea>
                @error('note')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>
        </div>
    </div>

    <div class="card-footer d-flex justify-content-between align-items-center">
        <a class="btn btn-outline-secondary" href="{{ route('production.sewing.transfer.create') }}">Ganti Bundle</a>
        <button class="btn btn-primary"><i class="bi bi-send me-1"></i>Kirim ke Operator</button>
    </div>
</form>

@push('head')
    <style>
        .input-group>.btn {
            width: 42px;
        }

        #btnAll {
            color: #93c5fd;
            text-decoration: none;
        }

        #btnAll:hover {
            text-decoration: underline;
        }
    </style>
@endpush

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const qty = document.getElementById('qty');
            const dec = document.getElementById('btnDec');
            const inc = document.getElementById('btnInc');
            const all = document.getElementById('btnAll');
            const emp = document.getElementById('employeeSelect');

            if (!qty) return;

            const toNum = v => {
                const n = parseFloat(v);
                return isNaN(n) ? 0 : n;
            };
            const min = toNum(qty.min) || 0.001;
            const max = toNum(qty.max) || 0.001;
            const step = 0.001;
            const clamp = v => {
                if (v > max) v = max;
                if (v < min) v = min;
                return Math.round(v * 1000) / 1000;
            };
            const setVal = v => qty.value = clamp(v).toFixed(3);

            inc?.addEventListener('click', () => setVal(toNum(qty.value) + step));
            dec?.addEventListener('click', () => setVal(toNum(qty.value) - step));
            all?.addEventListener('click', () => setVal(max));

            qty.addEventListener('input', () => setVal(toNum(qty.value)));
            qty.addEventListener('blur', () => setVal(toNum(qty.value)));

            if (toNum(qty.value) <= 0) setVal(max > 0 ? max : min);

            // Fokus otomatis ke Qty setelah pilih operator
            emp?.addEventListener('change', () => {
                setTimeout(() => {
                    qty.focus();
                    qty.select();
                }, 100);
            });
        });
    </script>
@endpush
