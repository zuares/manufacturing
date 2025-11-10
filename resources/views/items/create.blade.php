@extends('layouts.app')

@section('title', 'Tambah Item • ERP')

@push('head')
    <style>
        .card {
            background: var(--card);
            border: 1px solid var(--line);
            border-radius: 14px;
        }

        .form-label {
            color: var(--muted);
            font-size: 0.875rem;
        }

        .required::after {
            content: '*';
            color: #f87171;
            margin-left: 3px;
        }
    </style>
@endpush

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h1 class="h5 mb-0">Tambah Item Baru</h1>
        <a href="{{ route('items.index') }}" class="btn btn-outline-light">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <form action="{{ route('items.store') }}" method="POST" class="card">
        @csrf
        <div class="card-body">
            @include('items.partials._form')
        </div>

        <div class="card-footer text-end">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save me-1"></i> Simpan Item
            </button>
        </div>
    </form>
@endsection

@push('scripts')
    {{-- resources/views/layouts/partials/auto-uppercase.blade.php --}}
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Ambil semua input yang punya atribut data-uppercase atau name="code"
            document.querySelectorAll('[data-uppercase], [name="code"]').forEach(input => {
                input.addEventListener('input', e => {
                    e.target.value = e.target.value.toUpperCase();
                });
            });
        });
    </script>
@endpush
