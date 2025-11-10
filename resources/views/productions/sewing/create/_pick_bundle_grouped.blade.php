@php
    $slug = fn($s) => \Illuminate\Support\Str::slug($s);
@endphp

<div class="card mb-3">
    <div class="card-body">
        <div class="d-flex align-items-center justify-content-between mb-2">
            <div class="fw-semibold">Pilih BSJ (per Grup)</div>
            <div class="lots-help">Klik nama grup untuk membuka daftar</div>
        </div>

        @forelse($groupedBundles as $groupName => $list)
            @php
                $collapseId = 'grp-' . $slug($groupName);
                $count = $list->count();
                $isDefaultOpen = \Illuminate\Support\Str::lower($groupName) === 'j7 abu misty (m71)';

                // versi singkat untuk label kanan
                $short = preg_replace('/[^A-Z0-9]/', '', strtoupper($groupName)); // contoh: J7 Abu Misty (M71) → J7ABUMISTYM71 → J7MST
                $short = \Illuminate\Support\Str::limit($short, 6, ''); // potong max 6 huruf
            @endphp

            {{-- HEADER GRUP --}}
            <button class="btn w-100 d-flex align-items-center justify-content-between text-start group-toggle mb-2"
                type="button" data-bs-toggle="collapse" data-bs-target="#{{ $collapseId }}"
                aria-expanded="{{ $isDefaultOpen ? 'true' : 'false' }}" aria-controls="{{ $collapseId }}">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-folder2-open"></i>
                    {{-- tampilkan nama asli grup --}}
                    <span class="fw-semibold">{{ $groupName }}</span>
                    <span class="badge text-bg-dark mono">{{ $short }}</span>
                </div>
                <span class="badge bg-secondary-subtle text-light border mono">{{ $count }}</span>
            </button>

            {{-- ISI GRUP --}}
            <div class="collapse mb-3 {{ $isDefaultOpen ? 'show' : '' }}" id="{{ $collapseId }}"
                data-bs-parent="#bundleAccordion">
                <div class="lots-container">
                    @foreach ($list as $b)
                        @php
                            $nm = $b->item?->name ?? $b->item_code;
                            $date = \Illuminate\Support\Carbon::parse($b->date)->format('d/m/Y');
                            $qty = number_format((float) $b->qty, 3, ',', '.');
                            $unit = $b->unit ?? 'pcs';
                        @endphp

                        <div class="lot-card">
                            <div class="lot-headline text-truncate" title="{{ $nm }}">{{ $nm }}
                            </div>

                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <div class="small text-muted">
                                    <span class="mono">{{ $b->bundle_code }}</span>
                                    <span
                                        class="badge bg-secondary-subtle text-light border ms-2 mono">{{ $b->item_code }}</span>
                                </div>
                                <div class="pill pill-sisa mono" title="Qty bundle">
                                    {{ $qty }} {{ $unit }}
                                </div>
                            </div>

                            <div class="lot-meta d-flex flex-wrap gap-2 mb-3">
                                <span class="badge text-bg-dark">
                                    <i class="bi bi-calendar2-week me-1"></i>{{ $date }}
                                </span>
                                <span class="badge text-bg-dark">
                                    <i class="bi bi-scissors me-1"></i>CUTTING
                                </span>
                                @if (!empty($b->note))
                                    <span class="badge text-bg-dark mono" title="Catatan">
                                        {{ \Illuminate\Support\Str::limit($b->note, 24) }}
                                    </span>
                                @endif
                            </div>

                            <a class="btn btn-primary w-100 btn-sm"
                                href="{{ route('production.sewing.transfer.create', ['bundle' => $b->bundle_code]) }}">
                                Gunakan BSJ Ini
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        @empty
            <div class="text-muted">Belum ada BSJ siap kirim.</div>
        @endforelse
    </div>
</div>
