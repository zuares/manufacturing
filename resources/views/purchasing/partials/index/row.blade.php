@php
    $statusMap = [
        'draft' => ['label' => 'Draft', 'class' => 'bg-secondary text-light'],
        'received' => ['label' => 'Received', 'class' => 'bg-info text-dark'],
        'paid' => ['label' => 'Paid', 'class' => 'bg-success text-light'],
        'done' => ['label' => 'Selesai', 'class' => 'bg-success text-light'],
    ];
    $s = $statusMap[$inv->status] ?? ['label' => ucfirst($inv->status), 'class' => 'bg-dark text-light'];
@endphp

<tr>
    <td class="mono align-middle">
        <a href="{{ route('purchasing.show', $inv->code) }}" class="text-decoration-none fw-semibold link-light">
            {{ $inv->code }}
        </a>
    </td>
    <td class="mono align-middle text-muted">{{ \Carbon\Carbon::parse($inv->date)->format('Y-m-d') }}</td>
    <td class="align-middle">{{ $inv->supplier->name ?? '—' }}</td>

    <td class="text-end mono align-middle">Rp {{ number_format($inv->subtotal, 0, ',', '.') }}</td>
    <td class="text-end mono align-middle">Rp {{ number_format($inv->tax, 0, ',', '.') }}</td>
    <td class="text-end mono align-middle">Rp {{ number_format($inv->grand_total, 0, ',', '.') }}</td>

    <td class="text-center align-middle">
        <span class="badge rounded-pill px-3 py-1 fw-normal {{ $s['class'] }}">
            {{ $s['label'] }}
        </span>
    </td>

    <td class="text-center align-middle">
        <div class="d-flex justify-content-center gap-2">
            {{-- Detail --}}
            <a href="{{ route('purchasing.show', $inv->code) }}" class="btn btn-sm btn-outline-light border-0 px-2 py-1"
                title="Lihat Detail">
                <i class="bi bi-eye fs-6"></i>
            </a>

            {{-- Receive (hanya draft) --}}
            @if ($inv->status === 'draft')
                <a href="{{ route('purchasing.receive.form', $inv->code) }}"
                    class="btn btn-sm btn-outline-success border-0 px-2 py-1" title="Receive Barang">
                    <i class="bi bi-box-arrow-in-down fs-6"></i>
                </a>
            @endif

            {{-- Paid (hanya received) --}}
            @if ($inv->status === 'received')
                <form action="{{ route('purchasing.paid', $inv->code) }}" method="POST" class="d-inline"
                    onsubmit="return confirm('Tandai invoice ini sudah dibayar?')">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-primary border-0 px-2 py-1"
                        title="Tandai sebagai Paid">
                        <i class="bi bi-cash-coin fs-6"></i>
                    </button>
                </form>
            @endif
        </div>
    </td>
</tr>
