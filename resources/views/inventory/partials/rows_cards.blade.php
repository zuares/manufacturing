@foreach ($items as $it)
    @php
        $qty = (float) ($it->stock_qty ?? 0);
        $cost = (float) ($it->avg_unit_cost ?? 0);
        $val = $qty * $cost;
    @endphp

    {{-- ROW untuk tabel desktop --}}
    <tr>
        <td>
            <div class="fw-semibold">{{ $it->name }}</div>
            <div class="text-muted small mono">{{ $it->code }}</div>
        </td>
        <td class="text-center text-muted">{{ $it->uom ?? 'pcs' }}</td>
        <td class="text-end mono">{{ number_format($qty, 2, ',', '.') }}</td>
        <td class="text-end mono">{{ number_format($cost, 2, ',', '.') }}</td>
        <td class="text-end mono fw-semibold">Rp {{ number_format(round($val, 0), 0, ',', '.') }}</td>
        <td class="text-center">
            <a class="btn btn-outline-light btn-sm" href="{{ route('inventory.stock.card', $it) }}">
                <i class="bi bi-journal-text me-1"></i> Kartu
            </a>
        </td>
    </tr>
@endforeach
