<?php
// app/Http/Controllers/Inventory/InventoryAdjustmentController.php

namespace App\Http\Controllers\Inventory;

use App\Http\Controllers\Controller;
use App\Models\InventoryAdjustment;
use App\Models\InventoryMutation;
use App\Models\Item;
use App\Support\Code;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InventoryAdjustmentController extends Controller
{
    /** List */
    public function index(Request $r)
    {
        $q = trim((string) $r->get('q', ''));
        $status = $r->get('status'); // draft|posted
        $type = $r->get('type'); // IN|OUT

        $rows = InventoryAdjustment::query()
            ->with('item:id,code,name,uom')
            ->when($q, fn($w) => $w->q($q))
            ->when($status, fn($w) => $w->where('status', $status))
            ->when($type, fn($w) => $w->where('type', $type))
            ->orderByDesc('date')->orderByDesc('id')
            ->paginate(25)->withQueryString();

        return view('inventory.adjustments.index', compact('rows', 'q', 'status', 'type'));
    }

    /** Form create */
    public function create()
    {
        $items = Item::orderBy('name')->get(['code', 'name', 'uom']);
        return view('inventory.adjustments.create', compact('items'));
    }

    /** Simpan draft */
    public function store(Request $r)
    {
        $data = $r->validate([
            'date' => 'required|date',
            'reason' => 'required|string|max:191',
            'type' => 'required|in:IN,OUT',
            'item_code' => 'required|string|exists:items,code',
            'unit' => 'nullable|string|max:16',
            'qty' => 'required|numeric|min:0.001',
            'unit_cost' => 'nullable|numeric|min:0',
            'note' => 'nullable|string',
        ]);

        // jika IN wajib ada unit_cost, OUT bisa 0
        if ($data['type'] === 'IN' && ($data['unit_cost'] ?? 0) <= 0) {
            return back()->withInput()->with('error', 'Untuk ADJ IN, unit cost wajib > 0.');
        }

        $dateYmd = \Carbon\Carbon::parse($data['date'])->format('Ymd');
        $code = Code::next('ADJ-' . $dateYmd);

        $item = Item::where('code', $data['item_code'])->first();
        $data['code'] = $code;
        $data['unit'] = $data['unit'] ?: ($item->uom ?? 'pcs');
        $data['status'] = 'draft';
        $data['unit_cost'] = (float) ($data['unit_cost'] ?? 0);

        InventoryAdjustment::create($data);

        return redirect()->route('inventory.adjustments.index')->with('ok', 'Draft adjustment dibuat.');
    }

    /** Posting -> tulis ke inventory_mutations */
    public function post(InventoryAdjustment $adj)
    {
        if ($adj->status !== 'draft') {
            return back()->with('error', 'Hanya draft yang bisa diposting.');
        }

        // idempotency: cek sudah ada mutasi?
        $exists = InventoryMutation::where('ref_type', 'ADJUSTMENT')
            ->where('ref_code', $adj->code)->exists();
        if ($exists) {
            return back()->with('error', 'Mutasi untuk dokumen ini sudah ada.');
        }

        // Validasi OUT tidak membuat stok negatif (opsional, bisa skip jika belum punya helper saldo)
        // Kamu bisa menambahkan pengecekan saldo by item di sini bila diperlukan.

        DB::transaction(function () use ($adj) {
            $qtyIn = $adj->type === 'IN' ? (float) $adj->qty : 0;
            $qtyOut = $adj->type === 'OUT' ? (float) $adj->qty : 0;
            $unitCost = $adj->type === 'IN' ? (float) $adj->unit_cost : 0;

            InventoryMutation::create([
                'date' => $adj->date,
                'ref_type' => 'ADJUSTMENT',
                'ref_code' => $adj->code,
                'item_code' => $adj->item_code,
                'unit' => $adj->unit,
                'qty_in' => $qtyIn,
                'qty_out' => $qtyOut,
                'unit_cost' => $unitCost,
                'note' => 'Inventory Adjustment ' . $adj->type,
            ]);

            $adj->update(['status' => 'posted']);
        });

        return back()->with('ok', 'Adjustment diposting & mutasi dibuat.');
    }

    /** Unposting -> hapus mutasi & kembali draft */
    public function unpost(InventoryAdjustment $adj)
    {
        if ($adj->status !== 'posted') {
            return back()->with('error', 'Hanya yang posted bisa di-unpost.');
        }

        DB::transaction(function () use ($adj) {
            InventoryMutation::where('ref_type', 'ADJUSTMENT')
                ->where('ref_code', $adj->code)->delete();

            $adj->update(['status' => 'draft']);
        });

        return back()->with('ok', 'Adjustment di-unpost & mutasi dibatalkan.');
    }

    /** Hapus (hanya draft) */
    public function destroy(InventoryAdjustment $adj)
    {
        if ($adj->status !== 'draft') {
            return back()->with('error', 'Hanya draft yang bisa dihapus.');
        }
        $adj->delete();
        return back()->with('ok', 'Draft adjustment dihapus.');
    }
}
