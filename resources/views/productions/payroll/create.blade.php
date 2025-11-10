{{-- resources/views/productions/payroll/create.blade.php --}}
@extends('layouts.app')
@section('title', 'Payroll • Create')

@section('content')
    <form method="post" action="{{ route('payroll.preview') }}" class="card p-3">
        @csrf
        <div class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Proses</label>
                <select name="process" class="form-select" required>
                    <option value="cutting">Cutting</option>
                    <option value="sewing">Sewing</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Dari</label>
                <input type="date" name="date_start" class="form-control" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Sampai</label>
                <input type="date" name="date_end" class="form-control" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Catatan</label>
                <input type="text" name="note" class="form-control" placeholder="Opsional">
            </div>
        </div>
        <div class="mt-3 d-flex gap-2">
            <button class="btn btn-primary">Preview</button>
        </div>
    </form>
@endsection
