@extends('layouts.app')
@section('title', 'Detail • Transfer Jahit')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h5 mb-0">Detail Transfer Jahit</h1>
        <a href="{{ route('production.sewing.transfer.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4">
                    <div class="text-muted small">Kode</div>
                    <div class="mono">{{ $row->code }}</div>
                </div>

                <div class="col-md-4">
                    <div class="text-muted small">Tanggal</div>
                    <div class="mono">{{ \Illuminate\Support\Carbon::parse($row->date)->format('d/m/Y') }}</div>
                </div>

                <div class="col-md-4">
                    <div class="text-muted small">Status</div>
                    @php
                        $badge =
                            $row->status === 'sent'
                                ? 'pill-sent'
                                : ($row->status === 'received'
                                    ? 'pill-received'
                                    : 'pill-done');
                    @endphp
                    <span class="pill {{ $badge }} mono text-uppercase">{{ $row->status }}</span>
                </div>

                <div class="col-md-6">
                    <div class="text-muted small">Operator</div>
                    <div class="mono">{{ $row->employee?->name ?? $row->employee_code }}</div>
                </div>

                <div class="col-md-6">
                    <div class="text-muted small">Bundle</div>
                    <div class="mono">{{ $row->cuttingOutput?->bundle_code ?? $row->cutting_output_code }}</div>
                </div>

                <div class="col-md-4">
                    <div class="text-muted small">Item</div>
                    <div class="mono">{{ $row->cuttingOutput?->item_code ?? '—' }}</div>
                </div>

                <div class="col-md-4">
                    <div class="text-muted small">Qty</div>
                    <div class="mono">{{ number_format($row->qty, 3) }} {{ $row->unit }}</div>
                </div>

                <div class="col-md-4">
                    <div class="text-muted small">Tgl Cutting</div>
                    <div class="mono">
                        {{ $row->cuttingOutput?->date ? \Illuminate\Support\Carbon::parse($row->cuttingOutput->date)->format('d/m/Y') : '—' }}
                    </div>
                </div>

                <div class="col-12">
                    <div class="text-muted small">Catatan</div>
                    <div class="mono">{{ $row->note ?? '—' }}</div>
                </div>

                @if ($row->cuttingOutput?->cutting_code)
                    <div class="col-12">
                        <a class="small" href="{{ route('cutting.preview', $row->cuttingOutput->cutting_code) }}"
                            target="_blank">
                            Lihat detail cutting ({{ $row->cuttingOutput->cutting_code }})
                        </a>
                    </div>
                @endif
            </div>

            <hr>
            <div class="d-flex gap-2">
                @if ($row->status === 'sent')
                    <form method="POST" action="{{ route('production.sewing.transfer.receive', $row->code) }}">
                        @csrf
                        <button class="btn btn-outline-light btn-sm">Tandai Diterima</button>
                    </form>
                @endif
                @if (in_array($row->status, ['sent', 'received']))
                    <form method="POST" action="{{ route('production.sewing.transfer.done', $row->code) }}">
                        @csrf
                        <button class="btn btn-primary btn-sm">Tandai Selesai</button>
                    </form>
                @endif
            </div>
        </div>
    </div>
@endsection
