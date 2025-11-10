<?php

namespace App\Http\Controllers\Production;

use App\Http\Controllers\Controller;
use App\Models\CuttingOutput;
use App\Models\Employee;
use App\Models\SewingTransfer;
use App\Support\Code;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SewingTransferController extends Controller
{
    public function index(Request $r)
    {
        $q = trim((string) $r->get('q', ''));
        $status = $r->get('status');

        // ===== List transfer (tetap) =====
        $rows = SewingTransfer::query()
            ->with([
                'employee:code,name',
                'cuttingOutput:bundle_code,item_code,qty,unit,date',
                'cuttingOutput.item:code,name',
            ])
            ->when($q, function ($x) use ($q) {
                $x->where(function ($w) use ($q) {
                    $w->where('code', 'like', "%$q%")
                        ->orWhere('cutting_output_code', 'like', "%$q%")
                        ->orWhere('employee_code', 'like', "%$q%");
                });
            })
            ->when($status, fn($x) => $x->where('status', $status))
            ->orderByDesc('date')
            ->paginate(30)
            ->withQueryString();

        $employees = Employee::orderBy('name')->get(['code', 'name']);

        // ===== Output terbaru (opsional) =====
        $outputs = CuttingOutput::orderByDesc('date')
            ->limit(30)
            ->get(['bundle_code', 'item_code', 'qty', 'unit', 'date']);

        // ===== Ready to send (sisa > 0) =====
        $readyOutputs = DB::table('cutting_outputs as co')
            ->leftJoin('sewing_transfers as st', 'st.cutting_output_code', '=', 'co.bundle_code')
            ->selectRaw('
            co.bundle_code,
            co.item_code,
            co.qty as bundle_qty,
            co.unit,
            co.date,
            COALESCE(SUM(st.qty), 0) as sent_qty,
            (co.qty - COALESCE(SUM(st.qty),0)) as remain_qty
        ')
            ->groupBy('co.bundle_code', 'co.item_code', 'co.qty', 'co.unit', 'co.date')
            ->havingRaw('(co.qty - COALESCE(SUM(st.qty),0)) > 0')
            ->orderByDesc('co.date')
            ->limit(200) // dinaikkan agar grup dapat cukup anak bundle
            ->get();

        // peta nama item
        $itemNames = DB::table('items')
            ->whereIn('code', $readyOutputs->pluck('item_code')->unique()->values())
            ->pluck('name', 'code');

        // koleksi untuk kartu "Siap Dikirim" (per bundle) — tetap, agar kompatibel dengan Blade-mu sekarang
        $ready = $readyOutputs->map(function ($r) use ($itemNames) {
            return (object) [
                'bundle_code' => $r->bundle_code,
                'item_code' => $r->item_code,
                'item_name' => $itemNames[$r->item_code] ?? $r->item_code,
                'date' => $r->date,
                'unit' => $r->unit,
                'remain' => (float) $r->remain_qty,
                'bundle_qty' => (float) $r->bundle_qty,
                'cutting_code' => null, // isi jika kamu punya kolom ini; atau join tambahan bila perlu
            ];
        });

        // ===== Grup per item: "Bundle J7 Hitam" → klik → daftar BSJ-... =====
        // hitung agregat total sisa per item
        $aggPerItem = $readyOutputs
            ->groupBy('item_code')
            ->map(function ($rows) {
                $remainTotal = $rows->sum('remain_qty');
                $unitAny = optional($rows->first())->unit; // ambil salah satu untuk tampilan
                return (object) [
                    'remain_total' => (float) $remainTotal,
                    'unit' => $unitAny,
                    'bundle_count' => $rows->count(),
                ];
            });

        // susun objek grup + children bundles
        $readyGroups = collect();
        foreach ($aggPerItem as $itemCode => $agg) {
            $children = $ready->where('item_code', $itemCode) // pakai yang sudah dipetakan di atas (bawa item_name dkk)
                ->sortByDesc('date')
                ->values();

            $readyGroups->push((object) [
                'item_code' => $itemCode,
                'item_name' => $itemNames[$itemCode] ?? $itemCode,
                'remain_total' => $agg->remain_total,
                'unit' => $agg->unit,
                'bundle_count' => $agg->bundle_count,
                'bundles' => $children,
            ]);
        }

        // opsional: urutkan grup biar rapi (nama item)
        $readyGroups = $readyGroups->sortBy('item_name', SORT_NATURAL | SORT_FLAG_CASE)->values();

        return view('productions.sewing.index', compact(
            'rows', 'q', 'status', 'employees', 'outputs', 'ready', 'readyGroups'
        ));
    }

    public function create(Request $r)
    {
        $q = trim((string) $r->get('q', ''));
        $status = $r->get('status');

        // ===== List transfer (tetap) =====
        $rows = SewingTransfer::query()
            ->with([
                'employee:code,name',
                'cuttingOutput:bundle_code,item_code,qty,unit,date',
                'cuttingOutput.item:code,name',
            ])
            ->when($q, function ($x) use ($q) {
                $x->where(function ($w) use ($q) {
                    $w->where('code', 'like', "%$q%")
                        ->orWhere('cutting_output_code', 'like', "%$q%")
                        ->orWhere('employee_code', 'like', "%$q%");
                });
            })
            ->when($status, fn($x) => $x->where('status', $status))
            ->orderByDesc('date')
            ->paginate(30)
            ->withQueryString();

        $employees = Employee::orderBy('name')->get(['code', 'name']);

        // ===== Output terbaru (opsional) =====
        $outputs = CuttingOutput::orderByDesc('date')
            ->limit(30)
            ->get(['bundle_code', 'item_code', 'qty', 'unit', 'date']);

        // ===== Ready to send (sisa > 0) =====
        $readyOutputs = DB::table('cutting_outputs as co')
            ->leftJoin('sewing_transfers as st', 'st.cutting_output_code', '=', 'co.bundle_code')
            ->selectRaw('
            co.bundle_code,
            co.item_code,
            co.qty as bundle_qty,
            co.unit,
            co.date,
            COALESCE(SUM(st.qty), 0) as sent_qty,
            (co.qty - COALESCE(SUM(st.qty),0)) as remain_qty
        ')
            ->groupBy('co.bundle_code', 'co.item_code', 'co.qty', 'co.unit', 'co.date')
            ->havingRaw('(co.qty - COALESCE(SUM(st.qty),0)) > 0')
            ->orderByDesc('co.date')
            ->limit(200) // dinaikkan agar grup dapat cukup anak bundle
            ->get();

        // peta nama item
        $itemNames = DB::table('items')
            ->whereIn('code', $readyOutputs->pluck('item_code')->unique()->values())
            ->pluck('name', 'code');

        // koleksi untuk kartu "Siap Dikirim" (per bundle) — tetap, agar kompatibel dengan Blade-mu sekarang
        $ready = $readyOutputs->map(function ($r) use ($itemNames) {
            return (object) [
                'bundle_code' => $r->bundle_code,
                'item_code' => $r->item_code,
                'item_name' => $itemNames[$r->item_code] ?? $r->item_code,
                'date' => $r->date,
                'unit' => $r->unit,
                'remain' => (float) $r->remain_qty,
                'bundle_qty' => (float) $r->bundle_qty,
                'cutting_code' => null, // isi jika kamu punya kolom ini; atau join tambahan bila perlu
            ];
        });

        // ===== Grup per item: "Bundle J7 Hitam" → klik → daftar BSJ-... =====
        // hitung agregat total sisa per item
        $aggPerItem = $readyOutputs
            ->groupBy('item_code')
            ->map(function ($rows) {
                $remainTotal = $rows->sum('remain_qty');
                $unitAny = optional($rows->first())->unit; // ambil salah satu untuk tampilan
                return (object) [
                    'remain_total' => (float) $remainTotal,
                    'unit' => $unitAny,
                    'bundle_count' => $rows->count(),
                ];
            });

        // susun objek grup + children bundles
        $readyGroups = collect();
        foreach ($aggPerItem as $itemCode => $agg) {
            $children = $ready->where('item_code', $itemCode) // pakai yang sudah dipetakan di atas (bawa item_name dkk)
                ->sortByDesc('date')
                ->values();

            $readyGroups->push((object) [
                'item_code' => $itemCode,
                'item_name' => $itemNames[$itemCode] ?? $itemCode,
                'remain_total' => $agg->remain_total,
                'unit' => $agg->unit,
                'bundle_count' => $agg->bundle_count,
                'bundles' => $children,
            ]);
        }

        // opsional: urutkan grup biar rapi (nama item)
        $readyGroups = $readyGroups->sortBy('item_name', SORT_NATURAL | SORT_FLAG_CASE)->values();

        return view('productions.sewing.create', compact(
            'rows', 'q', 'status', 'employees', 'outputs', 'ready', 'readyGroups'
        ));
    }

    /** STORE (kirim ke jahit) */
    public function store(Request $r)
    {
        $d = $r->validate([
            'cutting_output_code' => 'required|string|exists:cutting_outputs,bundle_code',
            'employee_code' => 'required|string|exists:employees,code',
            'date' => 'required|date',
            'qty' => 'required|numeric|min:0.001',
            'unit' => 'required|string|max:16',
            'note' => 'nullable|string',
        ]);

        return DB::transaction(function () use ($d) {
            $co = CuttingOutput::select(['bundle_code', 'qty', 'unit', 'item_code', 'date', 'status'])
                ->where('bundle_code', $d['cutting_output_code'])->lockForUpdate()->firstOrFail();

            // cek sisa (anti over-allocate)
            $sent = DB::table('sewing_transfers')
                ->where('cutting_output_code', $co->bundle_code)
                ->sum('qty');
            $remain = (float) $co->qty - (float) $sent;
            if ((float) $d['qty'] > max(0, $remain)) {
                return back()->with('error', 'Qty melebihi sisa bundle (sisa: ' . number_format(max(0, $remain), 3) . ').')->withInput();
            }

            // nomor dokumen
            $emp = strtoupper(substr($d['employee_code'], 0, 3));
            $item = strtoupper(substr($co->item_code ?? 'ITM', 0, 6));
            $seqPrefix = 'SJH-' . $emp . '-' . $item . '-' . now('Asia/Jakarta')->format('ymd');
            $code = Code::next($seqPrefix, 3);

            SewingTransfer::create([
                'code' => $code,
                'cutting_output_code' => $d['cutting_output_code'],
                'employee_code' => $d['employee_code'],
                'date' => $d['date'],
                'qty' => $d['qty'],
                'unit' => $d['unit'],
                'status' => 'sent',
                'note' => $d['note'] ?? null,
            ]);

            // update status cutting output → in_transfer (kalau sebelumnya bundling)
            if ($co->status === 'bundling') {
                $co->update(['status' => 'in_transfer']);
            }

            return redirect()->route('production.sewing.transfer.index')->with('status', 'Dikirim ke jahit: ' . $code);
        });
    }

    /**
     * UPDATE STATUS
     * - sent -> received
     * - received/sent -> done  (otomatis membuat sewing_outputs jika belum ada)
     */

    public function updateStatus(\Illuminate\Http\Request $r, \App\Models\SewingTransfer $transfer)
    {
        $data = $r->validate([
            'status' => 'required|in:received,done',
            'output_qty' => 'nullable|numeric|min:0',
            'output_unit' => 'nullable|string|max:16',
            'output_note' => 'nullable|string',
            'finished_item_code' => 'nullable|string',
        ]);

        return \DB::transaction(function () use ($transfer, $data) {
            $transferCode = trim((string) $transfer->code);
            $procDate = ($transfer->date instanceof \Carbon\Carbon)
            ? $transfer->date->toDateString()
            : (is_string($transfer->date) ? $transfer->date : now()->toDateString());

            /** =========================
             *  STATUS: RECEIVED
             *  ========================= */
            if ($data['status'] === 'received') {
                if ($transfer->status !== 'sent') {
                    return back()->with('error', 'Hanya bisa menerima transfer dari status "sent".');
                }

                // Ambil item BSJ sumber dari CuttingOutput
                $srcItemCode = trim((string) optional($transfer->cuttingOutput)->item_code ?? '');
                if ($srcItemCode === '') {
                    $srcItemCode = (string) \DB::table('cutting_outputs')
                        ->where('bundle_code', $transfer->cutting_output_code)
                        ->value('item_code');
                    $srcItemCode = trim($srcItemCode);
                }

                // Update status transfer
                $transfer->update(['status' => 'received']);

                // Jika ada item sumber, catat mutasi internal Transit -> WIP Sewing
                if ($srcItemCode !== '') {
                    $qty = (float) $transfer->qty;
                    $unit = $transfer->unit ?? 'pcs';

                    // --- cost BSJ (pakai 0 kalau belum ada costing)
                    $unitCost = 0;
                    if (class_exists(\App\Support\Cost::class)) {
                        $unitCost = \App\Support\Cost::avgUnitCost($srcItemCode);
                    }

                    // OUT dari Transit
                    \App\Models\InventoryMutation::create([
                        'date' => $procDate,
                        'ref_type' => 'SEWING_RECEIVE_OUT',
                        'ref_code' => $transferCode,
                        'item_code' => $srcItemCode,
                        'lot_code' => null,
                        'unit' => $unit,
                        'qty_in' => 0,
                        'qty_out' => $qty,
                        'unit_cost' => $unitCost,
                        'note' => 'Move BSJ: Transit → WIP Sewing',
                    ]);

                    // IN ke WIP Sewing
                    \App\Models\InventoryMutation::create([
                        'date' => $procDate,
                        'ref_type' => 'SEWING_RECEIVE_IN',
                        'ref_code' => $transferCode,
                        'item_code' => $srcItemCode,
                        'lot_code' => null,
                        'unit' => $unit,
                        'qty_in' => $qty,
                        'qty_out' => 0,
                        'unit_cost' => $unitCost,
                        'note' => 'Move BSJ: Transit → WIP Sewing',
                    ]);
                }

                return back()->with('ok', 'Status diubah ke received & mutasi WIP dibuat.');
            }

            /** =========================
             *  STATUS: DONE
             *  ========================= */
            if ($data['status'] === 'done') {
                if (!in_array($transfer->status, ['sent', 'received'], true)) {
                    return back()->with('error', 'Transfer sudah selesai atau status tidak valid.');
                }

                // --- Kuantitas & Unit keluaran
                $outQty = isset($data['output_qty']) ? (float) $data['output_qty'] : (float) $transfer->qty;
                $outUnit = $data['output_unit'] ?? ($transfer->unit ?? 'pcs');
                if ($outQty > (float) $transfer->qty) {
                    return back()->with('error', 'Qty output melebihi qty transfer.')->withInput();
                }

                // --- Ambil item BSJ sumber dari CuttingOutput
                $srcItemCode = trim((string) optional($transfer->cuttingOutput)->item_code ?? '');
                if ($srcItemCode === '') {
                    $srcItemCode = (string) \DB::table('cutting_outputs')
                        ->where('bundle_code', $transfer->cutting_output_code)
                        ->value('item_code');
                    $srcItemCode = trim($srcItemCode);
                }
                if ($srcItemCode === '') {
                    return back()->with('error', 'Item sumber (BSJ) tidak ditemukan untuk transfer ini.');
                }

                // --- 1) PASTIKAN PARENT: SewingOutput (UNIQUE transfer_code) ada & done
                $sewingOutput = \App\Models\SewingOutput::where('transfer_code', $transferCode)->lockForUpdate()->first();
                if (!$sewingOutput) {
                    $sewingOutput = \App\Models\SewingOutput::create([
                        'transfer_code' => $transferCode,
                        'item_code' => $srcItemCode,
                        'qty' => $outQty,
                        'unit' => $outUnit,
                        'date' => $procDate,
                        'status' => 'done',
                        'note' => $data['output_note'] ?? null,
                    ]);
                } else {
                    $sewingOutput->update([
                        'qty' => $outQty,
                        'unit' => $outUnit,
                        'status' => 'done',
                    ]);
                }

                // --- 2) Tentukan Item Jadi (BJD)
                $finishedCode = $data['finished_item_code'] ?? null;
                if (!is_string($finishedCode) || trim($finishedCode) === '') {
                    if (class_exists(\App\Support\ItemCode::class)) {
                        $finishedCode = \App\Support\ItemCode::toFinished($srcItemCode);
                    } else {
                        $finishedCode = preg_replace('/^(BSJ-|SJH-)/i', '', $srcItemCode);
                    }
                }
                $finishedCode = strtoupper(trim($finishedCode ?? ''));
                if ($finishedCode === '') {
                    return back()->with('error', 'Kode item Barang Jadi tidak valid.');
                }
                $finishedExists = \DB::table('items')->where('code', $finishedCode)->exists();
                if (!$finishedExists) {
                    return back()->with('error', "Item BJD '{$finishedCode}' belum ada di master items. Buat dulu.")->withInput();
                }

                // --- 3) FinishingOutput (child) – idempotent
                \App\Models\FinishingOutput::updateOrCreate(
                    [
                        'sewing_output_code' => $sewingOutput->transfer_code,
                        'item_code' => $finishedCode,
                        'date' => $procDate,
                    ],
                    [
                        'qty' => $outQty,
                        'unit' => $outUnit,
                        'status' => 'process', // ganti 'done' jika finishing 1 langkah
                        'note' => $data['output_note'] ?? null,
                    ]
                );

                // --- 4) [MUTASI] BSJ (WIP Sewing) → BJD (Barang Jadi)
                // Cost BSJ (pakai 0 jika belum costing)
                $bsjCost = 0;
                if (class_exists(\App\Support\Cost::class)) {
                    $bsjCost = \App\Support\Cost::avgUnitCost($srcItemCode);
                }

                // (opsional) tambah biaya jahit/pcs:
                // $sewingCost = 0; // isi dari tabel rates jika ada
                // $finalCost = max(0, $bsjCost + $sewingCost);
                $finalCost = $bsjCost;

                // 4a) Keluarkan BSJ dari WIP Sewing
                \App\Models\InventoryMutation::create([
                    'date' => $procDate,
                    'ref_type' => 'SEWING_DONE_OUT',
                    'ref_code' => $transferCode,
                    'item_code' => $srcItemCode,
                    'lot_code' => null,
                    'unit' => $outUnit,
                    'qty_in' => 0,
                    'qty_out' => $outQty,
                    'unit_cost' => $bsjCost,
                    'note' => 'BSJ → BJD (sewing done)',
                ]);

                // 4b) Masukkan BJD
                \App\Models\InventoryMutation::create([
                    'date' => $procDate,
                    'ref_type' => 'SEWING_DONE_IN',
                    'ref_code' => $transferCode,
                    'item_code' => $finishedCode,
                    'lot_code' => null,
                    'unit' => $outUnit,
                    'qty_in' => $outQty,
                    'qty_out' => 0,
                    'unit_cost' => $finalCost,
                    'note' => 'BSJ → BJD (sewing done)',
                ]);

                // --- 5) Update transfer → done
                $transfer->update(['status' => 'done']);

                // --- 6) Opsional: Update CuttingOutput bila semua transfer bundle selesai
                if ($co = \App\Models\CuttingOutput::where('bundle_code', $transfer->cutting_output_code)->lockForUpdate()->first()) {
                    $left = \App\Models\SewingTransfer::where('cutting_output_code', $co->bundle_code)
                        ->whereIn('status', ['sent', 'received'])
                        ->exists();
                    if (!$left) {
                        $co->update(['status' => 'done']);
                    }
                }

                return back()->with('ok', 'Transfer diselesaikan. Mutasi BSJ→BJD tercatat.');
            }

            return back()->with('error', 'Status tidak dikenali.');
        });
    }

}
