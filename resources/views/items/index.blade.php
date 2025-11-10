@extends('layouts.app')

@section('title', 'ERP • Items')

@push('head')
    <style>
        .mono {
            font-variant-numeric: tabular-nums;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;
        }

        .chip {
            background: rgba(96, 165, 250, .12);
            border: 1px solid rgba(96, 165, 250, .28);
            color: #cfe4ff;
            border-radius: 999px;
            padding: .15rem .5rem;
            font-size: .75rem;
        }

        .table thead th.sticky {
            position: sticky;
            top: 0;
            background: var(--panel, #0f172a);
            z-index: 2;
            box-shadow: 0 1px 0 0 var(--line, rgba(255, 255, 255, .08)) inset;
        }

        .loader {
            text-align: center;
            color: var(--muted);
            padding: 1rem;
        }

        .row-hover tbody tr:hover {
            background: #0e1628;
        }
    </style>
@endpush

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h1 class="h5 mb-0">Master • Items</h1>
        <a href="{{ route('items.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> Item Baru
        </a>
    </div>

    @include('items.partials.index.kpis')
    @include('items.partials.index.filter')
    @include('items.partials.index.table')
@endsection

@push('scripts')
    @include('items.partials.index.scripts')
@endpush
