<?php

namespace App\Http\Controllers\Production;

use App\Http\Controllers\Controller;
use App\Models\CuttingOutput;
use App\Models\Employee;
use App\Models\InventoryMutation;
use App\Models\Item;
use App\Models\SewingTransfer;
use Illuminate\Http\Request; // sumber bundle BSJ (bundle_code)
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

// header transfer jahit

class SewingController extends Controller
{
    // === INDEX: Ringkasan jahit (ready to send, in-progress, done) ===
    // public function index(Request $r)
    // {
    //     $q = trim((string) $r->get('q', ''));
    //     $status = $r->get('status');

    //     // Bundle BSJ siap dikirim (belum pernah ditransfer atau sisa qty > 0)
    //     $readyBundles = CuttingOutput::query()
    //         ->with(['item:code,name,uom'])
    //         ->when($q, function ($x) use ($q) {
    //             $x->where(function ($w) use ($q) {
    //                 $w->where('bundle_code', 'like', "%{$q}%")
    //                     ->orWhere('item_code', 'like', "%{$q}%");
    //             });
    //         })
    //         ->orderByDesc('date')
    //         ->limit(30)
    //         ->get();

    //     // Transfer jahit (list)
    //     $transfers = SewingTransfer::query()
    //         ->with([
    //             'employee:code,name',
    //             'cuttingOutput:bundle_code,item_code,qty,unit,date',
    //             'cuttingOutput.item:code,name',
    //         ])
    //         ->when($q, function ($x) use ($q) {
    //             $x->where(function ($w) use ($q) {
    //                 $w->where('code', 'like', "%{$q}%")
    //                     ->orWhere('employee_code', 'like', "%{$q}%")
    //                     ->orWhere('cutting_output_code', 'like', "%{$q}%");
    //             });
    //         })
    //         ->when($status, fn($x) => $x->where('status', $status))
    //         ->orderByDesc('date')
    //         ->paginate(30)
    //         ->withQueryString();

    //     return view('productions.sewing.index', compact('readyBundles', 'transfers', 'q', 'status'));
    // }
    public function index(Request $r)
    {
        $q = trim((string) $r->get('q', ''));
        $status = $r->get('status'); // sent|received|done
        $dFrom = $r->get('date_from'); // yyyy-mm-dd
        $dTo = $r->get('date_to'); // yyyy-mm-dd

        $rows = SewingTransfer::query()
            ->with([
                'employee:code,name',
                'cuttingOutput:bundle_code,item_code,qty,unit,date',
                'cuttingOutput.item:code,name',
            ])
            ->when($q, function ($x) use ($q) {
                $x->where(function ($w) use ($q) {
                    $w->where('code', 'like', "%{$q}%")
                        ->orWhere('cutting_output_code', 'like', "%{$q}%")
                        ->orWhere('employee_code', 'like', "%{$q}%")
                        ->orWhereHas('employee', fn($p) => $p->where('name', 'like', "%{$q}%"))
                        ->orWhereHas('cuttingOutput.item', fn($p) => $p->where('name', 'like', "%{$q}%"))
                        ->orWhereHas('cuttingOutput', fn($p) => $p->where('item_code', 'like', "%{$q}%"));
                });
            })
            ->when($status, fn($x) => $x->where('status', $status))
            ->when($dFrom, fn($x) => $x->whereDate('date', '>=', $dFrom))
            ->when($dTo, fn($x) => $x->whereDate('date', '<=', $dTo))
            ->orderByDesc('date')
            ->orderByDesc('code')
            ->paginate(30)
            ->withQueryString();

        return view('productions.sewing.transfers', [
            'rows' => $rows,
            'q' => $q,
            'status' => $status,
            'date_from' => $dFrom,
            'date_to' => $dTo,
        ]);
    }

    // === CREATE: sama pattern-nya dengan Cutting Baru (pick or form) ===
    // public function create(Request $r)
    // {
    //     $selectedBundle = $r->get('bundle'); // bundle_code (BSJ-...)
    //     $mode = $selectedBundle ? 'form' : 'pick';

    //     // list bundle siap dikirim (ambil dari CuttingOutput)
    //     $bundles = CuttingOutput::query()
    //         ->with(['item:code,name,uom'])
    //         ->orderByDesc('date')
    //         ->limit(60)
    //         ->get();

    //     // data form (operator & master items jika perlu)
    //     $employees = Employee::query()->orderBy('name')->get(['code', 'name']);
    //     $items = Item::query()->orderBy('name')->get(['code', 'name', 'uom']);

    //     return view('productions.sewing.create', [
    //         'bundles' => $bundles,
    //         'employees' => $employees,
    //         'items' => $items,
    //         'selectedBundle' => $selectedBundle,
    //         'mode' => $mode,
    //     ]);
    // }

    // public function create(\Illuminate\Http\Request $r)
    // {
    //     $selectedBundle = $r->get('bundle');
    //     $mode = $selectedBundle ? 'form' : 'pick';

    //     // Ambil bundle BSJ (silakan tambahkan where status/stock jika perlu)
    //     $bundles = \App\Models\CuttingOutput::query()
    //         ->with(['item:code,name,uom'])
    //         ->orderByDesc('date')
    //         ->get();

    //     // === GROUPING BY ITEM NAME (e.g., "K7 Putih") ===
    //     // Key grup: nama item (trim) atau item_code
    //     $grouped = $bundles->groupBy(function ($b) {
    //         $name = trim((string) ($b->item->name ?? ''));
    //         return $name !== '' ? $name : $b->item_code;
    //     })->sortKeys(); // biar alfabetis

    //     $employees = \App\Models\Employee::query()->orderBy('name')->get(['code', 'name']);
    //     $items = \App\Models\Item::query()->orderBy('name')->get(['code', 'name', 'uom']);

    //     return view('productions.sewing.create', [
    //         'groupedBundles' => $grouped, // <— pass grouped
    //         'bundles' => $bundles,
    //         'employees' => $employees,
    //         'items' => $items,
    //         'selectedBundle' => $selectedBundle,
    //         'mode' => $mode,
    //     ]);
    // }

    public function create(Request $r)
    {
        $selectedBundle = $r->get('bundle');
        $mode = $selectedBundle ? 'form' : 'pick';

        // Ambil bundle dari CuttingOutput (silakan filter "siap dikirim" sesuai logika kamu)
        $bundles = CuttingOutput::query()
            ->with(['item:code,name,uom'])
            ->where('status', 'ready_sewing')
            ->orderByDesc('date')
            ->get();

        // Grouping berdasarkan nama item, fallback ke item_code
        $groupedBundles = $bundles->groupBy(function ($b) {
            $name = trim((string) ($b->item->name ?? ''));
            return $name !== '' ? $name : $b->item_code;
        })->sortKeys();

        // (opsional) buka default grup "J7 Abu Misty (M71)" → ditangani di Blade dengan class 'show'

        $employees = Employee::query()
            ->where('role', 'sewing') // hanya ambil operator jahit
            ->orderBy('name')
            ->get(['code', 'name']);
        $items = Item::query()->orderBy('name')->get(['code', 'name', 'uom']);

        return view('productions.sewing.create', [
            'groupedBundles' => $groupedBundles,
            'bundles' => $bundles,
            'employees' => $employees,
            'items' => $items,
            'selectedBundle' => $selectedBundle,
            'mode' => $mode,
        ]);
    }

    // === STORE: buat transfer bundling ke operator (status awal: bundling/sent) ===
    public function store(Request $r)
    {
        $data = $r->validate([
            'employee_code' => ['required', 'string', Rule::exists('employees', 'code')],
            'bundle_code' => ['required', 'string', Rule::exists('cutting_outputs', 'bundle_code')],
            'date' => ['required', 'date'],
            'qty' => ['required', 'numeric', 'min:0.001'],
            'unit' => ['required', 'string', 'max:16'],
            'note' => ['nullable', 'string'],
        ]);

        $prefixEmp = strtoupper(substr($data['employee_code'], 0, 3)); // MRF → MRF
        $seqPrefix = 'SJH-' . $prefixEmp . '-' . date('ymd'); // SJH-MRF-251108
        $nextSeq = $this->nextSeq($seqPrefix); // 001, 002, ...
        $code = $seqPrefix . '-' . $nextSeq; // SJH-MRF-251108-001

        DB::transaction(function () use ($data, $code) {
            // === Simpan header transfer jahit ===
            $transfer = SewingTransfer::create([
                'code' => $code,
                'cutting_output_code' => $data['bundle_code'], // FK ke CuttingOutput.bundle_code
                'employee_code' => $data['employee_code'],
                'date' => $data['date'],
                'qty' => $data['qty'],
                'unit' => $data['unit'],
                'status' => 'sent', // awal dikirim ke operator
                'note' => $data['note'] ?? null,
            ]);

            // === Ambil detail dari CuttingOutput (referensi bundle) ===
            $cutOut = CuttingOutput::where('bundle_code', $data['bundle_code'])->first();

            // === Buat mutasi keluar (OUT) dari stok hasil cutting ===
            InventoryMutation::create([
                'date' => $data['date'],
                'ref_type' => 'SEWING_TRANSFER',
                'ref_code' => $code,
                'item_code' => $cutOut->item_code,
                'lot_code' => null,
                'unit' => $data['unit'],
                'qty_in' => 0,
                'qty_out' => (float) $data['qty'],
                'unit_cost' => $cutOut->unit_cost ?? 0, // bisa null kalau belum dihitung
                'note' => 'OUT kirim ke operator jahit',
            ]);

            // === Opsional: update status bundle cutting jadi "in_sewing" ===
            $cutOut->update(['status' => 'done']);
        });

        return redirect()->route('production.sewing.transfer.index')
            ->with('status', "Transfer jahit <b>{$code}</b> berhasil dibuat & stok BSJ dikurangi.");
    }

    // === TRANSFERS list ===
    public function transfers(Request $r)
    {
        $q = trim((string) $r->get('q', ''));
        $status = $r->get('status');

        $rows = SewingTransfer::query()
            ->with(['employee:code,name', 'cuttingOutput:bundle_code,item_code,qty,unit,date', 'cuttingOutput.item:code,name'])
            ->when($q, function ($x) use ($q) {
                $x->where(function ($w) use ($q) {
                    $w->where('code', 'like', "%{$q}%")
                        ->orWhere('employee_code', 'like', "%{$q}%")
                        ->orWhere('cutting_output_code', 'like', "%{$q}%");
                });
            })
            ->when($status, fn($x) => $x->where('status', $status))
            ->orderByDesc('date')
            ->paginate(40)
            ->withQueryString();

        return view('productions.sewing.transfers', compact('rows', 'q', 'status'));
    }

    // === Ubah status: received ===
    public function receive(Request $r, string $code)
    {
        $row = SewingTransfer::findOrFail($code);
        $row->update(['status' => 'received']);
        return back()->with('ok', "Transfer <b>{$code}</b> ditandai sebagai <b>diterima</b>.");
    }

    // === Ubah status: done (selesai jahit) ===
    public function done(Request $r, string $code)
    {
        DB::transaction(function () use ($code) {
            $transfer = SewingTransfer::with('cuttingOutput')->lockForUpdate()->findOrFail($code);
            $cutOut = $transfer->cuttingOutput;

            // Tandai selesai
            $transfer->update(['status' => 'done']);

            // Tentukan finishedCode: BSJ-... → SJH-..., fallback prefix SJH-
            $srcItem = (string) ($cutOut->item_code ?? '');
            if (preg_match('/^BSJ-/i', $srcItem)) {
                $finishedCode = preg_replace('/^BSJ-/i', 'SJH-', $srcItem);
            } else {
                $finishedCode = 'SJH-' . ltrim($srcItem, '-');
            }

            // PASTIKAN item SJH-* tersedia di master items (kalau belum ada, buat/abort)
            if (!\App\Models\Item::where('code', $finishedCode)->exists()) {
                // opsi A: otomatis buat (minimal field)
                \App\Models\Item::create([
                    'code' => $finishedCode,
                    'name' => $finishedCode . ' (Hasil Jahit)',
                    'uom' => $transfer->unit ?? 'pcs',
                ]);
                // opsi B: jika tidak ingin auto-create, pakai abort(422, 'Item ... belum ada');
            }

            // === FIX 1: gunakan kolom yang benar -> transfer_code
            // === FIX 2: gunakan status yang valid -> in_sewing
            \App\Models\SewingOutput::create([
                'transfer_code' => $transfer->code, // <— kolom benar
                'item_code' => $finishedCode,
                'qty' => (float) $transfer->qty,
                'unit' => $transfer->unit,
                'date' => now()->toDateString(),
                'status' => 'in_sewing', // <— enum valid
                'note' => 'Hasil jahit dari ' . ($cutOut->bundle_code ?? $transfer->cutting_output_code),
            ]);

            // Mutasi stok:
            // OUT dari BSJ (bahan setengah jadi)
            InventoryMutation::create([
                'date' => now(),
                'ref_type' => 'SEWING_OUT',
                'ref_code' => $transfer->code,
                'item_code' => $srcItem, // BSJ-...
                'qty_in' => 0,
                'qty_out' => (float) $transfer->qty,
                'unit' => $transfer->unit,
                'note' => 'Keluar dari BSJ untuk hasil jahit',
            ]);

            // IN ke SJH (hasil jahit)
            InventoryMutation::create([
                'date' => now(),
                'ref_type' => 'SEWING_OUT',
                'ref_code' => $transfer->code,
                'item_code' => $finishedCode, // SJH-...
                'qty_in' => (float) $transfer->qty,
                'qty_out' => 0,
                'unit' => $transfer->unit,
                'note' => 'Masuk hasil jahit (SJH)',
            ]);
        });

        return back()->with('status', "Transfer <b>{$code}</b> selesai. BSJ → SJH, output & mutasi dicatat.");
    }

    private function nextSeq(string $prefix): string
    {
        $last = SewingTransfer::query()
            ->where('code', 'like', $prefix . '-%')
            ->orderByDesc('code')
            ->value('code');

        $n = 1;
        if ($last && preg_match('/-(\d{3})$/', $last, $m)) {
            $n = (int) $m[1] + 1;
        }
        return str_pad((string) $n, 3, '0', STR_PAD_LEFT);
    }

    public function preview(string $code)
    {
        // Ambil header transfer + relasi
        $transfer = SewingTransfer::with([
            'employee:code,name',
            'cuttingOutput:bundle_code,item_code,qty,unit,date,status,unit_cost',
            'cuttingOutput.item:code,name,uom',
        ])->findOrFail($code);

        // Siapkan ringkasan mutasi yang sudah tercatat (jika ada)
        $mutations = InventoryMutation::query()
            ->where('ref_type', 'SEWING_TRANSFER')
            ->where('ref_code', $transfer->code)
            ->orderBy('date')
            ->get(['date', 'ref_type', 'ref_code', 'item_code', 'qty_in', 'qty_out', 'unit', 'note']);

        // Form model: izinkan revisi qty/unit/note sebelum FINISH
        // (date & employee biasanya tidak diubah di tahap preview, tapi bisa jika dibutuhkan)
        return view('productions.sewing.preview-approval', [
            'transfer' => $transfer,
            'mutations' => $mutations,
        ]);
    }

    /**
     * SIMPAN PERUBAHAN DARI PREVIEW (BELUM DONE)
     * Update qty/unit/note + sinkronkan mutasi OUT agar sesuai (refactor aman untuk SQLite).
     */
    public function previewSubmit(Request $r, string $code)
    {
        $data = $r->validate([
            'qty' => ['required', 'numeric', 'min:0.001'],
            'unit' => ['required', 'string', 'max:16'],
            'note' => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($code, $data) {
            /** @var SewingTransfer $transfer */
            $transfer = SewingTransfer::with('cuttingOutput')->lockForUpdate()->findOrFail($code);

            // Update header transfer (belum mengubah status)
            $transfer->update([
                'qty' => (float) $data['qty'],
                'unit' => $data['unit'],
                'note' => $data['note'] ?? null,
            ]);

            // Sinkronkan mutasi OUT sesuai qty terbaru
            // (hapus lalu buat ulang untuk aman di berbagai DB)
            InventoryMutation::where('ref_type', 'SEWING_TRANSFER')
                ->where('ref_code', $transfer->code)
                ->delete();

            $cutOut = $transfer->cuttingOutput; // sumber item_code/unit_cost
            InventoryMutation::create([
                'date' => $transfer->date,
                'ref_type' => 'SEWING_TRANSFER',
                'ref_code' => $transfer->code,
                'item_code' => $cutOut->item_code,
                'lot_code' => null,
                'unit' => $transfer->unit,
                'qty_in' => 0,
                'qty_out' => (float) $transfer->qty,
                'unit_cost' => $cutOut->unit_cost ?? 0,
                'note' => 'OUT kirim ke operator jahit (sync from preview)',
            ]);
        });

        return back()->with('ok', 'Perubahan disimpan. Mutasi OUT disesuaikan.');
    }

}
