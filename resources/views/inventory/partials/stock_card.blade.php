{{-- KPI GRID --}}
<div class="grid mb-3">
    <div class="ik-item">
        <div class="ik-title">Total Item</div>
        <div class="ik-sub">Master aktif</div>
        <div class="ik-val mono">{{ number_format($kpi['totalItems'] ?? 0, 0, ',', '.') }}</div>
    </div>

    <div class="ik-item">
        <div class="ik-title">Total Stok Qty</div>
        <div class="ik-sub">Akumulasi semua item</div>
        <div class="ik-val mono">{{ number_format($kpi['totalQty'] ?? 0, 2, ',', '.') }}</div>
    </div>

    <div class="ik-item">
        <div class="ik-title">Nilai Persediaan</div>
        <div class="ik-sub">Qty × Avg Cost</div>
        <div class="ik-val mono">Rp {{ number_format(round($kpi['totalValue'] ?? 0, 0), 0, ',', '.') }}</div>
    </div>

    <div class="ik-item">
        <div class="ik-title">Avg Cost</div>
        <div class="ik-sub">Rata-rata tertimbang</div>
        <div class="ik-val mono">{{ number_format($kpi['avgCostWeighted'] ?? 0, 2, ',', '.') }}</div>
    </div>

    <div class="ik-item">
        <div class="ik-title">Low Stock</div>
        <div class="ik-sub">≤ {{ number_format($kpi['lowThreshold'] ?? 5, 2, ',', '.') }}</div>
        <div class="ik-val mono">{{ number_format($kpi['lowCount'] ?? 0, 0, ',', '.') }}</div>
    </div>

    <div class="ik-item">
        <div class="ik-title">Mutasi Hari Ini</div>
        <div class="ik-sub">{{ now()->format('d M Y') }}</div>
        <div class="ik-row">
            <div class="ik-lbl">IN</div>
            <div class="ik-val mono">{{ number_format($kpi['todayIn'] ?? 0, 2, ',', '.') }}</div>
        </div>
        <div class="ik-row">
            <div class="ik-lbl">OUT</div>
            <div class="ik-val mono">{{ number_format($kpi['todayOut'] ?? 0, 2, ',', '.') }}</div>
        </div>
    </div>

    <div class="ik-item">
        <div class="ik-title">Stagnan 30 Hari</div>
        <div class="ik-sub">Tanpa mutasi</div>
        <div class="ik-val mono">{{ number_format($kpi['stagnantCount'] ?? 0, 0, ',', '.') }}</div>
    </div>

    <div class="ik-item">
        <div class="ik-title">Top 5 Nilai Tertinggi</div>
        <div class="ik-sub">Value = Qty × Avg Cost</div>
        @forelse (($kpi['topByValue'] ?? []) as $t)
            @php
                $t_qty = (float) ($t->stock_qty ?? 0);
                $t_cost = (float) ($t->avg_unit_cost ?? 0);
                $t_val = $t_qty * $t_cost;
            @endphp
            <div class="ik-row">
                <div class="ik-lbl">{{ $t->name }}</div>
                <div class="ik-val mono">Rp {{ number_format(round($t_val, 0), 0, ',', '.') }}</div>
            </div>
        @empty
            <div class="ik-sub">Belum ada data.</div>
        @endforelse
    </div>
</div>
