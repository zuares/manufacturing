@push('head')
    <style>
        .lots-container {
            display: grid;
            gap: .9rem;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
        }

        .lot-card {
            border: 1px solid var(--line);
            background: var(--card);
            border-radius: 14px;
            padding: .9rem .95rem;
            transition: transform .12s ease, border-color .12s ease, box-shadow .12s ease;
        }

        .lot-card:hover {
            transform: translateY(-1px);
            border-color: rgba(148, 163, 184, .35);
            box-shadow: 0 6px 18px rgba(0, 0, 0, .18);
        }

        .lot-headline {
            font-size: 1rem;
            font-weight: 700;
            letter-spacing: .2px;
            margin-bottom: .35rem;
            line-height: 1.25;
        }

        .pill-sisa {
            background: rgba(16, 185, 129, .12);
            border: 1px solid rgba(16, 185, 129, .28);
            color: #6ee7b7;
            border-radius: 999px;
            padding: .2rem .55rem;
            font-size: .82rem;
        }

        .mono {
            font-variant-numeric: tabular-nums;
            font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, "Liberation Mono", monospace;
        }

        .bg-secondary-subtle {
            background: rgba(148, 163, 184, .10);
            border: 1px solid rgba(148, 163, 184, .25) !important;
        }

        .lots-help {
            color: var(--muted);
            font-size: .85rem;
        }

        @media (max-width:480px) {
            .lot-headline {
                font-size: .98rem
            }
        }
    </style>
@endpush

<div class="card mb-3">
    <div class="card-body">
        <div class="d-flex align-items-center justify-content-between mb-2">
            <div class="fw-semibold">Pilih LOT Kain</div>
            <div class="lots-help">Klik salah satu untuk lanjut ke form</div>
        </div>

        @if (isset($lots) && $lots->count())
            <div class="lots-container">
                @foreach ($lots as $lot)
                    @php
                        $itemName = $lot->item?->name ?? ($lot->item_code ?? 'Item');
                        // ⬇⬇⬇ Bagian ini yang bisa kamu ubah:
                        $headline = mb_convert_case($itemName, MB_CASE_TITLE, 'UTF-8');
                        // hasilnya: "Fleece Hitam Gramasi 280" bukan "fleece hitam gramasi 280"

                        $itemCode = $lot->item_code ?? '';
                        $uom = $lot->item?->uom ?? ($lot->unit ?? 'kg');
                        $remain = (float) ($lot->stock_qty ?? ($lot->stock_remain ?? 0));
                    @endphp

                    <div class="lot-card">
                        {{-- HEADLINE UTAMA --}}
                        <div class="lot-headline text-truncate" title="{{ $headline }}">
                            {{ $headline }}
                        </div>

                        {{-- META: Kode LOT + Item Code + Sisa --}}
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <div class="small text-muted">
                                <span class="mono">{{ $lot->code }}</span>
                                @if ($itemCode)
                                    <span
                                        class="badge bg-secondary-subtle text-light border ms-2 mono">{{ $itemCode }}</span>
                                @endif
                            </div>
                            <div class="pill pill-sisa mono" title="Sisa stok LOT">
                                {{ number_format($remain, 3, ',', '.') }} {{ $uom }}
                            </div>
                        </div>

                        {{-- META: tanggal / sumber --}}
                        <div class="lot-meta d-flex flex-wrap gap-2 mb-3">
                            @if ($lot->date ?? false)
                                <span class="badge text-bg-dark">
                                    <i class="bi bi-calendar2-week me-1"></i>
                                    {{ \Illuminate\Support\Carbon::parse($lot->date)->format('d/m/Y') }}
                                </span>
                            @endif
                            @if ($lot->source ?? false)
                                <span class="badge text-bg-dark">
                                    <i class="bi bi-truck me-1"></i>{{ strtoupper($lot->source) }}
                                </span>
                            @endif
                            @if ($lot->source_code ?? false)
                                <span class="badge text-bg-dark mono">{{ $lot->source_code }}</span>
                            @endif
                        </div>

                        <a class="btn btn-primary w-100 btn-sm"
                            href="{{ route('cutting.create', ['lot' => $lot->code]) }}">
                            Gunakan LOT Ini
                        </a>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center text-muted py-4">Tidak ada LOT dengan stok tersisa.</div>
        @endif
    </div>
</div>
