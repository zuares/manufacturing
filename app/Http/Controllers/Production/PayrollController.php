<?php

namespace App\Http\Controllers\Production;

use App\Http\Controllers\Controller;
use App\Models\PayrollRun;
use Illuminate\Http\Request;

class PayrollController extends Controller
{
    /** FORM pilih rentang & proses */
    public function create()
    {
        return view('productions.payroll.create');
    }

    /** PREVIEW: hitung qty per employee per item untuk rentang tanggal */
    public function preview(Request $r)
    {
        $data = $r->validate([
            'process' => 'required|in:cutting,sewing',
            'date_start' => 'required|date',
            'date_end' => 'required|date|after_or_equal:date_start',
        ]);

        $lines = $this->getPreviewData($data);

        return view('productions.payroll.preview', [
            'filters' => $data,
            'lines' => $lines,
            'total' => $lines->sum('amount'),
        ]);
    }

    /** STORE: generate code, simpan run + lines dari preview */
    public function store(Request $r)
    {
        $data = $r->validate([
            'process' => 'required|in:cutting,sewing',
            'date_start' => 'required|date',
            'date_end' => 'required|date|after_or_equal:date_start',
            'note' => 'nullable|string',
        ]);

        $lines = $this->getPreviewData($data);

        if ($lines->isEmpty()) {
            return back()->with('error', 'Tidak ada data produksi dalam rentang tanggal.');
        }

        \DB::transaction(function () use ($data, $lines) {
            $seqPrefix = 'PAY-' . now()->format('Ymd');
            $code = \App\Support\Code::next($seqPrefix);

            $run = \App\Models\PayrollRun::create([
                'code' => $code,
                'process' => $data['process'],
                'date_start' => $data['date_start'],
                'date_end' => $data['date_end'],
                'note' => $data['note'] ?? null,
                'status' => 'draft',
            ]);

            foreach ($lines as $ln) {
                \App\Models\PayrollLine::create([
                    'payroll_run_id' => $run->id,
                    'employee_code' => $ln['employee_code'],
                    'item_code' => $ln['item_code'],
                    'qty' => $ln['qty'],
                    'rate' => $ln['rate'],
                    'amount' => $ln['amount'],
                ]);
            }
        });

        return redirect()->route('payroll.index')->with('ok', 'Payroll berhasil dibuat.');
    }

    /** INDEX */
    public function index(Request $r)
    {
        $q = trim((string) $r->get('q', ''));
        $process = $r->get('process');

        $runs = PayrollRun::query()
            ->when($q, fn($x) => $x->where('code', 'like', "%$q%"))
            ->when($process, fn($x) => $x->where('process', $process))
            ->orderByDesc('id')
            ->paginate(30)
            ->withQueryString();

        return view('productions.payroll.index', compact('runs', 'q', 'process'));
    }

    /** SHOW */
    public function show(\App\Models\PayrollRun $payroll)
    {
        $payroll->loadMissing('lines');

        $employeeNames = \DB::table('employees')
            ->whereIn('code', $payroll->lines->pluck('employee_code')->unique()->values())
            ->pluck('name', 'code');

        $itemNames = \DB::table('items')
            ->whereIn('code', $payroll->lines->pluck('item_code')->filter()->unique()->values())
            ->pluck('name', 'code');

        $lines = $payroll->lines->map(function ($l) use ($employeeNames, $itemNames) {
            $l->employee_name = $employeeNames[$l->employee_code] ?? $l->employee_code;
            $l->item_name = $l->item_code ? ($itemNames[$l->item_code] ?? $l->item_code) : '-';
            $l->qty = (float) $l->qty;
            $l->rate = (float) $l->rate;
            $l->amount = (float) $l->amount;
            return $l;
        });

        $byEmployee = $lines->groupBy('employee_code')->map(function ($rows) {
            return [
                'employee_code' => $rows->first()->employee_code,
                'employee_name' => $rows->first()->employee_name,
                'qty' => round($rows->sum('qty'), 3),
                'amount' => round($rows->sum('amount'), 2),
                'lines' => $rows->sortBy(['item_name', 'item_code'])->values(),
            ];
        })->sortBy('employee_name')->values();

        $summary = [
            'total_qty' => round($lines->sum('qty'), 3),
            'total_amount' => round($lines->sum('amount'), 2),
            'employees' => $byEmployee->count(),
            'rows' => $lines->count(),
        ];

        return view('productions.payroll.show', [
            'payroll' => $payroll,
            'lines' => $lines->sortBy(['employee_name', 'item_name'])->values(),
            'byEmployee' => $byEmployee,
            'summary' => $summary,
        ]);
    }

    /** POST/UNPOST (lock) */
    public function post(\App\Models\PayrollRun $payroll)
    {
        if ($payroll->status !== 'draft') {
            return back()->with('error', 'Sudah diposting.');
        }
        $payroll->update(['status' => 'posted']);
        return back()->with('ok', 'Payroll diposting (terkunci).');
    }

    public function unpost(\App\Models\PayrollRun $payroll)
    {
        if ($payroll->status !== 'posted') {
            return back()->with('error', 'Belum posted.');
        }
        $payroll->update(['status' => 'draft']);
        return back()->with('ok', 'Payroll dibuka kembali.');
    }

    /** Core agregasi + resolve rate berbasis category → umum */
    private function getPreviewData(array $data)
    {
        if ($data['process'] === 'cutting') {
            $rows = \DB::table('cutting_outputs')
                ->selectRaw('operator_code as employee_code, item_code, SUM(qty) as qty, MIN(date) as min_date')
                ->whereDate('date', '>=', $data['date_start'])
                ->whereDate('date', '<=', $data['date_end'])
                ->whereIn('status', ['bundling', 'done'])
                ->groupBy('operator_code', 'item_code')
                ->get();
        } else {
            $rows = \DB::table('sewing_transfers')
                ->selectRaw('employee_id, item_code, SUM(qty) as qty, MIN(date) as min_date')
                ->whereDate('date', '>=', $data['date_start'])
                ->whereDate('date', '<=', $data['date_end'])
                ->whereIn('status', ['received', 'done'])
                ->groupBy('employee_id', 'item_code')
                ->get()
                ->map(function ($r) {
                    $r->employee_code = \DB::table('employees')->where('id', $r->employee_id)->value('code');
                    return $r;
                });
        }

        return collect($rows)->map(function ($r) use ($data) {
            $rate = \App\Support\PieceRate::resolve(
                $r->employee_code,
                $data['process'],
                $r->item_code,
                $r->min_date ?? $data['date_start']
            );
            $amount = round(((float) $r->qty) * $rate, 2);

            return [
                'employee_code' => $r->employee_code,
                'item_code' => $r->item_code,
                'qty' => (float) $r->qty,
                'rate' => (float) $rate,
                'amount' => (float) $amount,
            ];
        })->filter(fn($x) => $x['qty'] > 0);
    }
}
