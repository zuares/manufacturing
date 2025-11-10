<div class="row g-2 mb-3">
    <div class="col-6 col-lg-3">
        <div class="p-3 rounded-3" style="background:var(--card);border:1px solid var(--line);">
            <div class="text-muted small">Total Items</div>
            <div class="mono fs-6">{{ number_format($kpi['total_items'] ?? 0, 0, ',', '.') }}</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="p-3 rounded-3" style="background:var(--card);border:1px solid var(--line);">
            <div class="text-muted small">Active Items</div>
            <div class="mono fs-6">{{ number_format($kpi['active_items'] ?? 0, 0, ',', '.') }}</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="p-3 rounded-3" style="background:var(--card);border:1px solid var(--line);">
            <div class="text-muted small">Total Stock (qty)</div>
            <div class="mono fs-6">{{ number_format($kpi['stock_sum'] ?? 0, 3, ',', '.') }}</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="p-3 rounded-3" style="background:var(--card);border:1px solid var(--line);">
            <div class="text-muted small">Nilai Persediaan</div>
            <div class="mono fs-6">Rp {{ number_format($kpi['inventory_value'] ?? 0, 0, ',', '.') }}</div>
        </div>
    </div>
</div>
