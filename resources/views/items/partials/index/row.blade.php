@php
    $stock = (float) ($it->stock_qty ?? 0); // dari scope withStock()
    $price = (float) ($it->avg_unit_cost ?? 0); // pakai avg dari scope; ganti ke last_price jika ada
@endphp

<tr>
    <td class="mono">{{ $it->code }}</td>
    <td>{{ $it->name }}</td>
    <td>{{ $it->itemClass->name ?? $it->item_class_code }}</td>
    <td>{{ $it->category->name ?? $it->product_category_code }}</td>
    <td class="text-center">{{ $it->uom }}</td>
    <td class="text-end mono">{{ number_format($stock, 3, ',', '.') }}</td>
    <td class="text-end mono">{{ $price > 0 ? number_format($price, 0, ',', '.') : '—' }}</td>
    <td class="text-center">
        <a class="btn btn-outline-light btn-sm" href="{{ route('items.show', $it) }}">
            Detail
        </a>
    </td>
</tr>
