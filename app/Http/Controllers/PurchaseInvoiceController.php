<?php

namespace App\Http\Controllers;

use App\Models\InventoryMutation;
use App\Models\Item;
use App\Models\PurchaseInvoice;
use App\Models\PurchaseInvoiceLine;
use App\Models\Supplier;
use App\Services\LotStockService;
use App\Support\Code;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PurchaseInvoiceController extends Controller
{
    /**
     * Daftar invoice pembelian
     */
    public function index(Request $r)
    {
        $q = trim((string) $r->get('q', ''));
        $status = $r->get('status');
        $supplier = $r->get('supplier');

        $invoices = PurchaseInvoice::query()
            ->with('supplier:id,code,name')
            ->when($q, fn($x) => $x->where('code', 'like', "%{$q}%"))
            ->when($status, fn($x) => $x->where('status', $status))
            ->when($supplier, fn($x) => $x->where('supplier_code', $supplier))
            ->orderByDesc('date')
            ->paginate(25)
            ->withQueryString();

        return view('purchasing.index', compact('invoices', 'q', 'status', 'supplier'));
    }

    /**
     * Form create invoice
     */
    public function create()
    {
        $suppliers = Supplier::orderBy('name')->get(['code', 'name']);
        $items = Item::orderBy('name')->get(['code', 'name', 'uom']);
        return view('purchasing.create', compact('suppliers', 'items'));
    }

    /**
     * Simpan invoice baru
     */
    public function store(Request $r)
    {
        $r->validate([
            'supplier_code' => 'required|string|exists:suppliers,code',
            'date' => 'required|date',
            'note' => 'nullable|string',
            'lines' => 'required|array|min:1',
            'lines.*.item_code' => 'required|string|exists:items,code',
            'lines.*.qty' => 'required|numeric|min:0.001',
            'lines.*.price' => 'required|numeric|min:0',
            'tax' => 'nullable|numeric|min:0',
        ]);

        DB::transaction(function () use ($r) {
            $date = \Carbon\Carbon::parse($r->date)->format('Ymd');
            $code = \App\Support\Code::next('INV-BKU-' . $date);

            $subtotal = collect($r->lines)->sum(fn($l) => $l['qty'] * $l['price']);
            $tax = (float) ($r->tax ?? 0);
            $grand = $subtotal + $tax;

            $invoice = \App\Models\PurchaseInvoice::create([
                'code' => $code,
                'supplier_code' => $r->supplier_code,
                'date' => $r->date,
                'subtotal' => $subtotal,
                'tax' => $tax,
                'grand_total' => $grand,
                'status' => 'draft',
                'note' => $r->note,
            ]);

            // Ambil UOM semua item yang dipakai, sekali query
            $itemUoms = \App\Models\Item::whereIn('code', collect($r->lines)->pluck('item_code'))
                ->pluck('uom', 'code');

            foreach ($r->lines as $line) {

                $uom = (string) ($itemUoms[$line['item_code']] ?? 'pcs');
                $qty = (float) $line['qty'];
                $unitCost = (float) $line['price'];
                $sub = $qty * $unitCost;

                \App\Models\PurchaseInvoiceLine::create([
                    'invoice_code' => $invoice->code, // pastikan nama kolomnya cocok
                    'item_code' => $line['item_code'],
                    'unit' => $uom, // <-- SET INI
                    'qty' => $line['qty'],
                    'price' => $line['price'],
                    'subtotal' => $line['qty'] * $line['price'],
                    'unit_cost' => $unitCost, // numeric: harga/ujr
                    'subtotal' => $sub,
                ]);
                // === Simpan ke supplier_item_prices ===
                \App\Models\SupplierItemPrice::updateOrCreate(
                    [
                        'supplier_code' => $r->supplier_code,
                        'item_code' => $line['item_code'],
                        'effective_date' => now()->toDateString(),
                    ],
                    [
                        'price' => $line['price'],
                    ]
                );

            }
        });

        return redirect()->route('purchasing.index')->with('ok', 'Invoice berhasil disimpan');
    }

    /**
     * Detail invoice
     */
    public function show(PurchaseInvoice $purchasing)
    {
        $purchasing->load(['supplier', 'lines.item']);
        return view('purchasing.show', ['invoice' => $purchasing]);
    }

    /**
     * Form edit
     */
    public function edit(PurchaseInvoice $purchasing)
    {
        $purchasing->load('lines.item');
        $suppliers = Supplier::orderBy('name')->get(['code', 'name']);
        $items = Item::orderBy('name')->get(['code', 'name', 'uom']);
        return view('purchasing.edit', [
            'invoice' => $purchasing,
            'suppliers' => $suppliers,
            'items' => $items,
        ]);
    }

    /**
     * Update invoice
     */
    public function update(Request $r, PurchaseInvoice $purchasing)
    {
        $data = $r->validate([
            'supplier_code' => 'required|string|exists:suppliers,code',
            'date' => 'required|date',
            'note' => 'nullable|string',
            'lines' => 'required|array|min:1',
            'lines.*.item_code' => 'required|string|exists:items,code',
            'lines.*.qty' => 'required|numeric|min:0.001',
            'lines.*.price' => 'required|numeric|min:0', // form field 'price'
            'tax' => 'nullable|numeric|min:0',
            'status' => 'nullable|string|in:draft,posted',
        ]);

        DB::transaction(function () use ($data, $purchasing) {

            // Ambil UOM semua item sekaligus
            $itemCodes = collect($data['lines'])->pluck('item_code')->all();
            $uoms = \App\Models\Item::whereIn('code', $itemCodes)->pluck('uom', 'code'); // ['FLC280BLK'=>'kg', ...]

            // Hitung subtotal header
            $subtotal = 0;
            foreach ($data['lines'] as $line) {
                $qty = (float) $line['qty'];
                $unitCost = (float) $line['price']; // map ke unit_cost
                $subtotal += $qty * $unitCost;
            }
            $tax = (float) ($data['tax'] ?? 0);
            $grand = $subtotal + $tax;

            // Update header
            $purchasing->update([
                'supplier_code' => $data['supplier_code'],
                'date' => $data['date'],
                'subtotal' => $subtotal,
                'tax' => $tax,
                'grand_total' => $grand,
                'note' => $data['note'] ?? null,
                'status' => $data['status'] ?? $purchasing->status,
            ]);

            // Reset & tulis ulang lines
            $purchasing->lines()->delete();

            foreach ($data['lines'] as $line) {
                $qty = (float) $line['qty'];
                $unitCost = (float) $line['price']; // ← form 'price' → DB 'unit_cost'
                $uom = (string) ($uoms[$line['item_code']] ?? 'pcs'); // ← wajib isi 'unit'
                $sub = $qty * $unitCost;

                \App\Models\PurchaseInvoiceLine::create([
                    'invoice_code' => $purchasing->code, // pastikan nama kolom ini ada di DB
                    'item_code' => $line['item_code'],
                    'unit' => $uom, // string: kg/pcs/m
                    'qty' => $qty,
                    'unit_cost' => $unitCost, // numeric: harga per unit
                    'subtotal' => $sub,
                ]);
            }
        });

        return redirect()->route('purchasing.index')->with('status', 'Invoice ' . $purchasing->code . ' berhasil diupdate');

    }

    /**
     * Hapus invoice
     */
    public function destroy(PurchaseInvoice $purchasing)
    {
        DB::transaction(function () use ($purchasing) {
            $purchasing->lines()->delete();
            $purchasing->delete();
        });

        return redirect()->route('purchasing.index')->with('ok', 'Invoice dihapus');
    }

    public function post(\App\Models\PurchaseInvoice $purchasing, LotStockService $lotSvc)
    {
        if ($purchasing->status !== 'draft') {
            return back()->with('error', 'Invoice bukan draft.');
        }

        $purchasing->load(['lines.item']);
        if ($purchasing->lines->isEmpty()) {
            return back()->with('error', 'Invoice tidak memiliki detail/barang.');
        }

        $exists = \App\Models\InventoryMutation::where('ref_type', 'PURCHASE')
            ->where('ref_code', $purchasing->code)
            ->exists();
        if ($exists) {
            return back()->with('error', 'Mutasi untuk invoice ini sudah ada. Unpost dulu jika perlu.');
        }

        DB::transaction(function () use ($purchasing, $lotSvc) {
            foreach ($purchasing->lines as $l) {
                $uom = $l->unit ?: ($l->item->uom ?? 'kg');
                $qty = (float) $l->qty;
                $unitCost = (float) ($l->unit_cost ?? 0);

                // kirim ke service
                $lotSvc->createFromPurchaseLine([
                    'item_code' => $l->item_code,
                    'qty' => $qty,
                    'unit' => $uom,
                    'unit_cost' => $unitCost,
                ], $purchasing->code, $purchasing->date);
            }

            $purchasing->update(['status' => 'posted']);
        });
        return redirect()->route('purchasing.index')->with('status', 'Invoice ' . $purchasing->code . ' diposting & stok bertambah (LOT dibuat).');

    }

    public function unpost(\App\Models\PurchaseInvoice $purchasing)
    {
        if ($purchasing->status !== 'posted') {
            return back()->with('error', 'Hanya invoice posted yang bisa di-unpost.');
        }

        DB::transaction(function () use ($purchasing) {
            // 1) Pastikan LOT yang akan dihapus belum dipakai (opsional tapi direkomendasikan)
            $lotCodes = \App\Models\Lot::where('source', 'purchasing')
                ->where('source_code', $purchasing->code)
                ->pluck('code');

            // Cek apakah ada mutasi selain dari invoice ini yang memakai lot tersebut (misal cutting OUT)
            $usedElsewhere = \App\Models\InventoryMutation::whereIn('lot_code', $lotCodes)
                ->where(function ($w) use ($purchasing) {
                    $w->where('ref_type', '!=', 'PURCHASE')
                        ->orWhere('ref_code', '!=', $purchasing->code);
                })
                ->exists();

            if ($usedElsewhere) {
                throw new \RuntimeException('Tidak bisa unpost: LOT sudah dipakai proses lain.');
            }

            // 2) Hapus mutasi untuk invoice ini
            \App\Models\InventoryMutation::where('ref_type', 'PURCHASE')
                ->where('ref_code', $purchasing->code)
                ->delete();

            // 3) Hapus LOT yang dibuat oleh invoice ini
            \App\Models\Lot::whereIn('code', $lotCodes)->delete();

            // 4) Kembalikan status invoice
            $purchasing->update(['status' => 'draft']);
        });

        return back()->with('status', 'Invoice di-unpost, mutasi & LOT dibatalkan.');
    }

    /** Tampilkan form Receive (edit qty, hapus/tambah baris) */
    public function form(PurchaseInvoice $purchasing)
    {
        if ($purchasing->status !== 'draft') {
            return back()->with('error', 'Hanya invoice draft yang bisa di-receive.');
        }

        $purchasing->load(['supplier:id,code,name', 'lines.item:id,code,name,uom']);
        $items = Item::orderBy('name')->get(['code', 'name', 'uom']); // untuk tambah baris
        return view('purchasing.receive', compact('purchasing', 'items'));
    }

    public function submit(Request $r, PurchaseInvoice $purchasing)
    {
        if ($purchasing->status !== 'draft') {
            return back()->with('error', 'Invoice bukan draft.');
        }

        // Struktur:
        // lines[<id>][qty]            // existing line (boleh 0)
        // lines[<id>][delete]         // "1" untuk hapus baris
        //
        // new_lines[<tmpKey>][item_code]
        // new_lines[<tmpKey>][unit]
        // new_lines[<tmpKey>][qty]
        // new_lines[<tmpKey>][unit_cost]  // harga wajib untuk baris baru

        $data = $r->validate([
            'lines' => 'nullable|array',
            'lines.*.qty' => 'nullable|numeric|min:0',
            'lines.*.delete' => 'nullable|in:0,1',

            'new_lines' => 'nullable|array',
            'new_lines.*.item_code' => 'required_with:new_lines|string|exists:items,code',
            'new_lines.*.unit' => 'required_with:new_lines|string|max:16',
            'new_lines.*.qty' => 'required_with:new_lines|numeric|min:0.001',
            'new_lines.*.unit_cost' => 'required_with:new_lines|numeric|min:0', // harga wajib utk baris baru
        ]);

        DB::transaction(function () use ($purchasing, $data) {
            $purchasing->load('lines.item');

            // 1) HAPUS baris existing yang ditandai delete
            if (!empty($data['lines'])) {
                foreach ($data['lines'] as $id => $payload) {
                    if (!empty($payload['delete']) && (int) $payload['delete'] === 1) {
                        PurchaseInvoiceLine::where('id', $id)
                            ->where('invoice_code', $purchasing->code)
                            ->delete();
                    }
                }
            }

            // 2) UPDATE qty utk baris existing (harga/unit_cost tidak boleh berubah)
            if (!empty($data['lines'])) {
                foreach ($data['lines'] as $id => $payload) {
                    $ln = PurchaseInvoiceLine::where('id', $id)
                        ->where('invoice_code', $purchasing->code)
                        ->first();

                    if (!$ln) {
                        continue;
                    }

                    if (!empty($payload['delete']) && (int) $payload['delete'] === 1) {
                        continue;
                    }

                    $newQty = isset($payload['qty']) ? (float) $payload['qty'] : $ln->qty;
                    $newQty = max(0, $newQty); // tidak negatif

                    // Kunci harga: abaikan input harga dari FE (kalau ada), pakai yang lama.
                    $unitCost = (float) $ln->unit_cost;

                    $ln->qty = $newQty;
                    $ln->subtotal = round($newQty * $unitCost, 2);
                    $ln->save();
                }
            }

            // 3) TAMBAH baris baru (wajib isi unit_cost, karena belum ada di invoice lama)
            if (!empty($data['new_lines'])) {
                foreach ($data['new_lines'] as $tmp => $nl) {
                    if (!isset($nl['item_code'])) {
                        continue;
                    }
                    // guard
                    $qty = (float) $nl['qty'];
                    $uc = (float) $nl['unit_cost'];
                    PurchaseInvoiceLine::create([
                        'invoice_code' => $purchasing->code,
                        'item_code' => $nl['item_code'],
                        'unit' => $nl['unit'],
                        'qty' => $qty,
                        'unit_cost' => $uc,
                        'subtotal' => round($qty * $uc, 2),
                        'note' => null,
                    ]);
                }
            }

            // 4) Rehitung header totals dari kondisi TERKINI
            $linesNow = PurchaseInvoiceLine::where('invoice_code', $purchasing->code)->get();
            if ($linesNow->isEmpty()) {
                // Tidak ada line tersisa → tetap draft, tidak buat mutasi
                $purchasing->update([
                    'subtotal' => 0,
                    'grand_total' => (float) ($purchasing->tax ?? 0),
                ]);
                return; // early return: tidak ubah status, tidak mutasi
            }

            $newSubtotal = (float) $linesNow->sum('subtotal');
            $tax = (float) ($purchasing->tax ?? 0);
            $purchasing->update([
                'subtotal' => $newSubtotal,
                'grand_total' => $newSubtotal + $tax,
            ]);

            // 5) Buat Inventory IN berdasar QTY TERBARU per line
            //    (hapus dulu mutasi RECEIVE sebelumnya untuk invoice yang sama agar idempoten)
            InventoryMutation::where([
                'ref_type' => 'RECEIVE',
                'ref_code' => $purchasing->code,
            ])->delete();

            $totalQtyIn = 0;
            foreach ($linesNow as $ln) {
                $qty = (float) $ln->qty;
                if ($qty <= 0) {
                    continue;
                }

                InventoryMutation::create([
                    'date' => now(), // jam aktual
                    'ref_type' => 'RECEIVE',
                    'ref_code' => $purchasing->code,
                    'item_code' => $ln->item_code,
                    'unit' => $ln->unit,
                    'qty_in' => $qty,
                    'qty_out' => 0,
                    'unit_cost' => (float) $ln->unit_cost,
                    'note' => 'Receive pembelian (final)',
                ]);
                $totalQtyIn += $qty;
            }

            // 6) Update status: jika ada qty_in maka received; jika tidak ada, tetap draft
            if ($totalQtyIn > 0) {
                $purchasing->update(['status' => 'received']);
            } else {
                // Tidak ada qty masuk (semua 0) → tetap draft
            }
        });

        return redirect()->route('purchasing.index')->with('status', 'Invoice ' . $purchasing->code . ' Receive diproses. Qty/harga ter-update, baris terhapus/ditambah diterapkan, dan stok masuk.');

    }

}
