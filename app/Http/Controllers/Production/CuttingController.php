<?php

namespace App\Http\Controllers\Production;

use App\Http\Controllers\Controller;
use App\Models\Cutting;
use App\Models\CuttingLine;
use App\Models\CuttingOutput;
use App\Models\InventoryMutation;
use App\Models\Lot;
use App\Services\LotStockService;
use App\Support\Code;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CuttingController extends Controller
{
    /** LIST */
    // app/Http/Controllers/Production/CuttingController.php

    public function index(\Illuminate\Http\Request $r)
    {
        $q = trim((string) $r->get('q', ''));
        $status = $r->get('status');

        // --- daftar cutting ---
        $cuttings = \App\Models\Cutting::query()
            ->with('pic:code,name')
            ->when($q, function ($x) use ($q) {
                $x->where(function ($w) use ($q) {
                    $w->where('code', 'like', "%{$q}%")
                        ->orWhereHas('pic', fn($p) => $p->where('name', 'like', "%{$q}%"));
                });
            })
            ->when($status, fn($x) => $x->where('status', $status))
            ->orderByDesc('date_start')
            ->paginate(30)
            ->withQueryString();

        // --- LOT kain tersedia (stok sisa > 0) ---
        $availableLots = Lot::query()
            ->with(['item:id,code,name,uom'])
            ->addSelect([
                'stock_remain' => DB::query()
                    ->from('inventory_mutations as im')
                    ->selectRaw('COALESCE(SUM(im.qty_in - im.qty_out),0)')
                    ->whereColumn('im.lot_code', 'lots.code'),
            ])
            ->where('qty', '>', 0)
            ->whereRaw('(SELECT COALESCE(SUM(im.qty_in - im.qty_out),0) FROM inventory_mutations im WHERE im.lot_code = lots.code) > 0')
            ->orderByDesc('date')
            ->limit(12)
            ->get();

        return view('productions.cutting.index', compact('cuttings', 'q', 'status', 'availableLots'));
    }

    /** CREATE FORM */
    public function create(\Illuminate\Http\Request $r)
    {
        $selectedLot = (string) $r->get('lot', '');

        // LOT kain aktif (saldo > 0) — tetap pakai scopes milikmu
        $lotsQuery = \App\Models\Lot::query()
            ->with(['item:code,name,uom'])
            ->withLotStock()
            ->whereLotHasStock()
            ->orderByDesc('lots.date')
            ->orderBy('lots.code');

        // untuk halaman pilih LOT, cukup batasi 100 agar cepat
        $lots = (clone $lotsQuery)->limit(100)->get(['code', 'item_code', 'date', 'unit']);

        // Jika user sudah memilih LOT (?lot=...), siapkan data tambahan untuk form
        if ($selectedLot !== '') {
            // PIC khusus role cutting
            $employees = \App\Models\Employee::query()
                ->where('role', 'cutting')
                ->orderBy('name')
                ->get(['code', 'name']);

            // Items untuk hasil cutting
            $items = \App\Models\Item::query()
                ->orderBy('name')
                ->get(['code', 'name', 'uom']);

            // Opsional: kalau LOT yang dipilih tidak ada di daftar stok > 0, kembalikan ke pick
            $lotExists = $lots->contains('code', $selectedLot);
            if (!$lotExists) {
                return redirect()
                    ->route('cutting.create')
                    ->with('error', 'LOT yang dipilih sudah tidak tersedia/kehabisan stok.');
            }

            // NB: sesuaikan path view dengan struktur folder-mu:
            return view('productions.cutting.create', [
                'employees' => $employees,
                'lots' => $lots,
                'items' => $items,
                'selectedLot' => $selectedLot,
            ]);
        }

        // Mode pilih LOT (tanpa ?lot=)
        return view('productions.cutting.create', [
            'lots' => $lots,
            // untuk view yang sama, employees/items bisa tidak di-pass agar tidak load berat
            // tapi kalau view butuh variabel, kirim array kosong saja:
            'employees' => collect(),
            'items' => collect(),
            'selectedLot' => '',
        ]);
    }

    /** STORE (DRAFT SAJA, TANPA MUTASI) */
    // public function store(Request $r)
    // {
    //     $data = $r->validate([
    //         'pic_code' => 'required|string|exists:employees,code',
    //         'lot_code' => 'required|string|exists:lots,code',
    //         'date_start' => 'required|date',
    //         'note' => 'nullable|string',

    //         'lines' => 'required|array|min:1',
    //         'lines.*.item_code' => 'required|string|exists:items,code',
    //         'lines.*.qty_used' => 'required|numeric|min:0.001', // pcs hasil
    //         'lines.*.unit' => 'required|string|max:16', // uom hasil
    //         'lines.*.note' => 'nullable|string',
    //         'lines.*.fabric_qty' => 'required|numeric|min:0', // kg kain dipakai
    //         'lines.*.fabric_unit' => 'required|string|max:16',
    //     ]);

    //     DB::transaction(function () use ($data) {

    //         $prefixPic = strtoupper(substr($data['pic_code'], 0, 3));
    //         $seqPrefix = 'CUT-' . $prefixPic . '-' . now('Asia/Jakarta')->format('ymd'); // pastikan TZ konsisten
    //         $cutCode = \App\Support\Code::next($seqPrefix, 3);

    //         $cutting = Cutting::create([
    //             'code' => $cutCode,
    //             'pic_code' => $data['pic_code'],
    //             'date_start' => $data['date_start'],
    //             'status' => 'draft',
    //             'note' => $data['note'] ?? null,
    //         ]);

    //         $lot = Lot::select(['code', 'item_code', 'unit'])->where('code', $data['lot_code'])->firstOrFail();
    //         $uomFabricDefault = $lot->unit ?? 'kg';

    //         foreach ($data['lines'] as $l) {
    //             $itemCode = $l['item_code'];
    //             $qtyOut = (float) $l['qty_used']; // pcs
    //             $uomOut = $l['unit'];
    //             $note = $l['note'] ?? null;

    //             $qtyFabric = (float) ($l['fabric_qty'] ?? 0);
    //             $uomFabric = $l['fabric_unit'] ?? $uomFabricDefault;

    //             // catat pemakaian kain per LOT (dipakai saat in_progress untuk OUT)
    //             CuttingLine::create([
    //                 'cutting_code' => $cutting->code,
    //                 'lot_code' => $data['lot_code'],
    //                 'qty_used' => $qtyFabric,
    //                 'unit' => $uomFabric,
    //                 'date' => $data['date_start'],
    //                 'note' => $note,
    //             ]);

    //             // hasil bundle (belum masuk stok sampai done)
    //             $bundlePrefix = $itemCode . '-' . now('Asia/Jakarta')->format('ymd'); // pastikan TZ konsisten
    //             $bundleCode = \App\Support\Code::next($bundlePrefix, 3);

    //             CuttingOutput::create([
    //                 'cutting_code' => $cutting->code,
    //                 'lot_code' => $data['lot_code'],
    //                 'item_code' => $itemCode,
    //                 'bundle_code' => $bundleCode,
    //                 'qty' => $qtyOut,
    //                 'unit' => $uomOut,
    //                 'date' => $data['date_start'],
    //                 'operator_code' => $data['pic_code'],
    //                 'status' => 'bundling',
    //                 'note' => $note,
    //             ]);
    //         }

    //         // Tidak ada mutasi di tahap DRAFT.
    //     });

    //     return redirect()->route('cutting.index')
    //         ->with('status', 'Cutting tersimpan (in_porgress). Belum ada mutasi.');
    // }

    /** STORE (LANGSUNG IN_PROGRESS + POST OUT KAIN) */
    public function store(Request $r, LotStockService $lotOut)
    {
        $data = $r->validate([
            'pic_code' => 'required|string|exists:employees,code',
            'lot_code' => 'required|string|exists:lots,code',
            'date_start' => 'required|date',
            'note' => 'nullable|string',

            'lines' => 'required|array|min:1',
            'lines.*.qty_used' => 'required|numeric|min:0.001', // pcs hasil
            'lines.*.unit' => 'required|string|max:16', // uom hasil (pcs)
            'lines.*.note' => 'nullable|string',
            'lines.*.fabric_qty' => 'required|numeric|min:0', // kg kain dipakai
            'lines.*.fabric_unit' => 'required|string|max:16',
            'lines.*.item_code' => ['required', 'string', 'regex:/^BSJ\-[A-Z0-9\-]+$/', 'exists:items,code'],
        ]);

        DB::transaction(function () use ($data, $lotOut) {
            $prefixPic = strtoupper(substr($data['pic_code'], 0, 3));
            $seqPrefix = 'CUT-' . $prefixPic . '-' . now('Asia/Jakarta')->format('ymd');
            $cutCode = Code::next($seqPrefix, 3);

            // 1) Header langsung IN_PROGRESS
            $cutting = Cutting::create([
                'code' => $cutCode,
                'pic_code' => $data['pic_code'],
                'date_start' => $data['date_start'],
                'status' => 'in_progress',
                'note' => $data['note'] ?? null,
            ]);

            $lot = Lot::select(['code', 'item_code', 'unit'])
                ->where('code', $data['lot_code'])->firstOrFail();
            $uomFabricDefault = $lot->unit ?? 'kg';

            // 2) Simpan lines (pemakaian kain per LOT) + hasil bundle
            $sumOutPerLot = []; // untuk rekap OUT kain per LOT

            foreach ($data['lines'] as $l) {
                $itemCode = $l['item_code'];
                $qtyOut = (float) $l['qty_used']; // pcs hasil
                $uomOut = $l['unit'];
                $note = $l['note'] ?? null;

                $qtyFabric = (float) ($l['fabric_qty'] ?? 0);
                $uomFabric = $l['fabric_unit'] ?? $uomFabricDefault;

                // catat pemakaian kain (basis OUT)
                CuttingLine::create([
                    'cutting_code' => $cutting->code,
                    'lot_code' => $data['lot_code'],
                    'qty_used' => $qtyFabric,
                    'unit' => $uomFabric,
                    'date' => $data['date_start'],
                    'note' => $note,
                ]);

                // akumulasikan per LOT untuk sekali tembak OUT
                $key = $data['lot_code'] . '|' . $uomFabric;
                if (!isset($sumOutPerLot[$key])) {
                    $sumOutPerLot[$key] = 0.0;
                }
                $sumOutPerLot[$key] += $qtyFabric;

                // hasil bundle (belum IN stok sampai DONE)
                $bundlePrefix = $itemCode . '-' . now('Asia/Jakarta')->format('ymd');
                $bundleCode = Code::next($bundlePrefix, 3);

                CuttingOutput::create([
                    'cutting_code' => $cutting->code,
                    'lot_code' => $data['lot_code'],
                    'item_code' => $itemCode,
                    'bundle_code' => $bundleCode,
                    'qty' => $qtyOut,
                    'unit' => $uomOut,
                    'date' => $data['date_start'],
                    'operator_code' => $data['pic_code'],
                    'status' => 'bundle',
                    'note' => $note,
                ]);
            }

            // 3) POST mutasi OUT kain per LOT (ref_type = CUTTING_PROGRESS)
            foreach ($sumOutPerLot as $key => $totalQty) {
                if ($totalQty <= 0) {
                    continue;
                }

                [$lotCode, $lotUom] = explode('|', $key);

                $lotOut->out(
                    refType: 'CUTTING_PROGRESS',
                    refCode: $cutting->code,
                    itemCode: $lot->item_code,
                    lotCode: $lotCode,
                    qty: (float) $totalQty,
                    unit: $lotUom ?: ($lot->unit ?? 'kg'),
                    note: 'OUT kain saat cutting in_progress (auto POST di store)',
                    at: now()
                );
            }
        });

        return redirect()->route('cutting.index')
            ->with('ok', 'Cutting dibuat dan langsung IN_PROGRESS. Pemakaian kain sudah dipost.');
    }

    /** DETAIL */
    public function show(Cutting $cutting)
    {
        $cutting->load([
            'pic:id,code,name',
            'outputs.item:id,code,name,uom',
        ]);

        $materials = CuttingLine::query()
            ->selectRaw('lot_code, SUM(qty_used) AS qty_used_total, MIN(unit) AS unit')
            ->where('cutting_code', $cutting->code)
            ->groupBy('lot_code')
            ->orderBy('lot_code')
            ->get();

        $lots = Lot::whereIn('code', $materials->pluck('lot_code'))
            ->get(['code', 'item_code', 'unit'])
            ->keyBy('code');

        return view('productions.cutting.show', compact('cutting', 'materials', 'lots'));
    }

    /** PREVIEW (EDIT HASIL) SEBELUM DONE */
    public function preview(Cutting $cutting)
    {
        $cutting->load(['pic:id,code,name']);

        $outputs = CuttingOutput::where('cutting_code', $cutting->code)
            ->with('item:id,code,name,uom')
            ->orderBy('bundle_code')
            ->get();

        $materials = CuttingLine::query()
            ->selectRaw('lot_code, SUM(qty_used) AS qty_used_total, MIN(unit) AS unit')
            ->where('cutting_code', $cutting->code)
            ->groupBy('lot_code')
            ->orderBy('lot_code')
            ->get();

        $lots = Lot::whereIn('code', $materials->pluck('lot_code'))
            ->get(['code', 'item_code', 'unit'])
            ->keyBy('code');

        return view('productions.cutting.preview-approval', compact('cutting', 'outputs', 'materials', 'lots'));
    }

    /** SIMPAN PERUBAHAN DARI PREVIEW (BELUM DONE) */
    public function previewSubmit(Request $r, Cutting $cutting)
    {
        $data = $r->validate([
            'outputs' => 'required|array|min:1',
            'outputs.*.id' => 'required|exists:cutting_outputs,id',
            'outputs.*.qty' => 'required|numeric|min:0',
            'outputs.*.note' => 'nullable|string',
        ]);

        DB::transaction(function () use ($data, $cutting) {
            foreach ($data['outputs'] as $row) {
                $o = CuttingOutput::where('id', $row['id'])
                    ->where('cutting_code', $cutting->code)->first();
                if (!$o) {
                    continue;
                }

                $o->update([
                    'qty' => (float) $row['qty'],
                    'note' => $row['note'] ?? null,
                ]);
            }
            // optional: kalau mau tandai sudah dicek, tambahkan kolom checked_at di cutting_outputs (OPSIONAL)
        });

        return redirect()->route('cutting.show', $cutting->code)
            ->with('ok', 'Hasil cutting diperbarui. Silakan set status DONE jika sudah final.');
    }

    /**
     * UPDATE STATUS (draft | in_progress | done)
     * - in_progress: keluarkan kain per LOT
     * - done: masukkan hasil bundle
     * - jika user minta done tapi belum review, arahkan dulu ke preview
     */
    // public function updateStatus(Request $r, Cutting $cutting, LotStockService $lotOut)
    // {
    //     $status = $r->validate([
    //         'status' => 'required|in:draft,in_progress,done',
    //     ])['status'];

    //     // Jika target DONE, arahkan dulu ke preview bila perlu (tanpa schema baru)
    //     if ($status === 'done') {
    //         // Contoh heuristik sederhana: kalau tidak ada output atau semua qty = 0 → wajib preview
    //         $needPreview = !CuttingOutput::where('cutting_code', $cutting->code)->where('qty', '>', 0)->exists();
    //         if ($needPreview) {
    //             return redirect()->route('cutting.preview', $cutting->code)
    //                 ->with('info', 'Periksa & edit hasil cutting dulu di Preview sebelum menutup (DONE).');
    //         }
    //     }

    //     if ($cutting->status === $status) {
    //         return back()->with('status', "Status tetap {$status}");
    //     }

    //     DB::transaction(function () use ($status, $cutting, $lotOut) {

    //         // ===== KE IN_PROGRESS: Mutasi OUT kain per LOT =====
    //         if ($cutting->status !== 'in_progress' && $status === 'in_progress') {

    //             // Guard: jangan double-posting
    //             $alreadyPosted = InventoryMutation::where('ref_type', 'CUTTING_PROGRESS')
    //                 ->where('ref_code', $cutting->code)
    //                 ->exists();

    //             if (!$alreadyPosted) {
    //                 $lines = CuttingLine::query()
    //                     ->where('cutting_code', $cutting->code)
    //                     ->selectRaw('lot_code, MIN(unit) AS unit, SUM(qty_used) AS qty_used_total')
    //                     ->groupBy('lot_code')
    //                     ->get();

    //                 foreach ($lines as $l) {
    //                     if (!$l->lot_code || $l->qty_used_total <= 0) {
    //                         continue;
    //                     }

    //                     $lot = Lot::select(['code', 'item_code', 'unit'])
    //                         ->where('code', $l->lot_code)->first();
    //                     if (!$lot) {
    //                         continue;
    //                     }

    //                     $lotOut->out(
    //                         refType: 'CUTTING_PROGRESS',
    //                         refCode: $cutting->code,
    //                         itemCode: $lot->item_code,
    //                         lotCode: $lot->code,
    //                         qty: (float) $l->qty_used_total,
    //                         unit: $l->unit ?: ($lot->unit ?? 'kg'),
    //                         note: 'OUT kain saat cutting in_progress',
    //                         at: now()
    //                     );
    //                 }
    //             }
    //         }

    //         // ===== KE DONE: Mutasi IN hasil bundling =====
    //         if ($cutting->status !== 'done' && $status === 'done') {

    //             // Guard: jangan double IN
    //             $alreadyIn = InventoryMutation::where('ref_type', 'CUTTING_OUTPUT')
    //                 ->where('ref_code', $cutting->code)
    //                 ->exists();

    //             if (!$alreadyIn) {
    //                 $outputs = CuttingOutput::where('cutting_code', $cutting->code)->get();
    //                 foreach ($outputs as $o) {
    //                     if ($o->qty <= 0) {
    //                         continue;
    //                     }

    //                     InventoryMutation::create([
    //                         'date' => now(), // atau pakai $o->date
    //                         'ref_type' => 'CUTTING_OUTPUT',
    //                         'ref_code' => $cutting->code,
    //                         'item_code' => $o->item_code,
    //                         'lot_code' => null, // hasil tidak pakai lot kain
    //                         'unit' => $o->unit ?? 'pcs',
    //                         'qty_in' => (float) $o->qty,
    //                         'qty_out' => 0,
    //                         'unit_cost' => 0, // isi kalau sudah ada costing
    //                         'note' => 'IN hasil cutting (DONE)',
    //                     ]);
    //                 }
    //             }

    //             if (!$cutting->date_end) {
    //                 $cutting->update(['date_end' => now()->toDateString()]);
    //             }
    //         }

    //         // Update status akhir
    //         $cutting->update(['status' => $status]);
    //     });

    //     return back()->with('ok', "Status diubah ke {$status}");
    // }

    public function updateStatus(Request $r, Cutting $cutting)
    {
        $status = $r->validate([
            'status' => 'required|in:in_progress,done',
        ])['status'];

        if ($status === 'done') {
            $needPreview = !CuttingOutput::where('cutting_code', $cutting->code)
                ->where('qty', '>', 0)->exists();
            if ($needPreview) {
                return redirect()->route('cutting.preview', $cutting->code)
                    ->with('info', 'Periksa & edit hasil cutting dulu di Preview sebelum DONE.');
            }
        }

        if ($cutting->status === $status) {
            return back()->with('status', "Status tetap {$status}");
        }

        DB::transaction(function () use ($status, $cutting) {

            // === KE DONE: IN hasil bundling + set status ready_sewing ===
            if ($cutting->status !== 'done' && $status === 'done') {
                $alreadyIn = InventoryMutation::where('ref_type', 'CUTTING_OUTPUT')
                    ->where('ref_code', $cutting->code)
                    ->exists();

                if (!$alreadyIn) {
                    $outputs = CuttingOutput::where('cutting_code', $cutting->code)->get();
                    foreach ($outputs as $o) {
                        if ($o->qty <= 0) {
                            continue;
                        }

                        InventoryMutation::create([
                            'date' => now(), // atau gunakan $o->date jika mau
                            'ref_type' => 'CUTTING_OUTPUT',
                            'ref_code' => $cutting->code,
                            'item_code' => $o->item_code,
                            'lot_code' => null,
                            'unit' => $o->unit ?? 'pcs',
                            'qty_in' => (float) $o->qty,
                            'qty_out' => 0,
                            'unit_cost' => 0,
                            'note' => 'IN hasil cutting (DONE)',
                        ]);
                    }
                }

                // === tambahan: set status output -> ready_sewing ===
                CuttingOutput::where('cutting_code', $cutting->code)
                    ->where('qty', '>', 0)
                    ->where(function ($q) {
                        // opsional: hanya update jika belum ready
                        $q->whereNull('status')->orWhere('status', '!=', 'ready_sewing');
                    })
                    ->update(['status' => 'ready_sewing']);

                if (!$cutting->date_end) {
                    $cutting->update(['date_end' => now()->toDateString()]);
                }
            }

            // update status akhir cutting
            $cutting->update(['status' => $status]);
        });

        return back()->with('status', "Status diubah ke {$status}");
    }

}
