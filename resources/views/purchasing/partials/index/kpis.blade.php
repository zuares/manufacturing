@php
    // hitung cepat dari paginator:
    $sumSubtotal = $invoices->getCollection()->sum('subtotal');
    $sumTax = $invoices->getCollection()->sum('tax');
    $sumGrand = $invoices->getCollection()->sum('grand_total');
    $countDraft = $invoices->getCollection()->where('status', 'draft')->count();
    $countPosted =
        $invoices->getCollection()->where('status', 'posted')->count() +
        $invoices->getCollection()->where('status', 'done')->count();
@endphp

<div class="row g-3 mb-3">
    <div class="col-6 col-lg-3">
        <div class="card h-100">
            <div class="card-body">
                <div class="text-muted small">Total Invoice (halaman ini)</div>
                <div class="h4 mb-0 mono">{{ number_format($invoices->count()) }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card h-100">
            <div class="card-body">
                <div class="text-muted small">Grand Total (halaman ini)</div>
                <div class="h4 mb-0 mono">Rp {{ number_format((int) $sumGrand, 0, ',', '.') }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card h-100">
            <div class="card-body">
                <div class="text-muted small">Draft</div>
                <div class="h4 mb-0 mono">{{ number_format($countDraft) }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card h-100">
            <div class="card-body">
                <div class="text-muted small">Posted/Done</div>
                <div class="h4 mb-0 mono">{{ number_format($countPosted) }}</div>
            </div>
        </div>
    </div>
</div>
