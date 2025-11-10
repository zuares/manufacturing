{{-- resources/views/productions/payroll/preview.blade.php --}}
@extends('layouts.app')
@section('title', 'Payroll • Preview')

@section('content')
    <div class="card p-3 mb-3">
        <div>Proses: <b>{{ strtoupper($filters['process']) }}</b></div>
        <div>Periode: <b>{{ $filters['date_start'] }} → {{ $filters['date_end'] }}</b></div>
        <div>Total: <b class="mono">Rp {{ number_format($total, 0, ',', '.') }}</b></div>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-sm align-middle">
                <thead>
                    <tr>
                        <th>Employee</th>
                        <th>Item</th>
                        <th class="text-end">Qty</th>
                        <th class="text-end">Rate</th>
                        <th class="text-end">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($lines as $ln)
                        <tr>
                            <td class="mono">{{ $ln['employee_code'] }}</td>
                            <td class="mono">{{ $ln['item_code'] }}</td>
                            <td class="text-end mono">{{ number_format($ln['qty'], 3, '.', ',') }}</td>
                            <td class="text-end mono">{{ number_format($ln['rate'], 0, ',', '.') }}</td>
                            <td class="text-end mono">{{ number_format($ln['amount'], 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">Tidak ada data.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <form method="post" action="{{ route('payroll.store') }}" class="mt-3 d-flex gap-2">
        @csrf
        <input type="hidden" name="process" value="{{ $filters['process'] }}">
        <input type="hidden" name="date_start" value="{{ $filters['date_start'] }}">
        <input type="hidden" name="date_end" value="{{ $filters['date_end'] }}">
        <button class="btn btn-success">Simpan Payroll Draft</button>
        <a href="{{ route('payroll.create') }}" class="btn btn-secondary">Ubah Filter</a>
    </form>
@endsection
