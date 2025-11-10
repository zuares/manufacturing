<?php
// app/Http/Controllers/Purchasing/PurchaseReturnController.php

namespace App\Http\Controllers\Purchasing;

use App\Http\Controllers\Controller;
use App\Models\InventoryMutation;
use App\Models\Item;
use App\Models\PurchaseInvoice;
use App\Models\PurchaseInvoiceLine;
use App\Models\PurchaseReturn;
use App\Support\Code;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PurchaseReturnController extends Controller
{
    /** List retur */
    public function index(Request $r)
    {
        $q = trim((string) $r->get('q', ''));
        $status = $r->get('status'); // draft|posted

        $rows = PurchaseReturn::query()
            ->with(['invoice:id,code,supplier_code,date', 'item:code,name,uom'])
            ->when($q, fn($w) => $w->q($q))
            ->when($status, fn($w) => $w->where('status', $status))
            ->orderByDesc('date')->orderByDesc('id')
            ->paginate(25)->withQueryString();

        return view('purchasing.returns.index', compact('rows', 'q', 'status'));
    }

    /** Form create: pilih invoice → lines → isi qty */
    public function create(Request $r)
    {
        $q = trim((string) $r->get('q', ''));
        $invoice = null;
        $lines = collect();

        if ($code = $r->get('invoice_code')) {
            $invoice = PurchaseInvoice::with(['supplier:id,code,name'])
                ->where('code', $code)->first();

            if ($invoice) {
                // Ambil lines + sisa qty yang masih bisa diretur
                $lines = PurchaseInvoiceLine::query()
                    ->where('invoice_code', $invoice->code)
                    ->get()
                    ->map(function ($l) {
                        // total retur sebelumnya utk line ini
                        $ret = PurchaseReturn::where('invoice_line_id', $l->id)
                            ->selectRaw('COALESCE(SUM(qty),0) as qty_sum')->value('qty_sum') ?? 0;

                        $available = max(0, (float) $l->qty - (float) $ret);

                        return (object) [
                            'id' => $l->id,
                            'item_code' => $l->item_code,
                            'item_name' => optional($l->item)->name,
                            'unit' => $l->unit,
                            'qty' => (float) $l->qty,
                            'unit_cost' => (float) $l->unit_cost,
                            'returned' => (float) $ret,
                            'available' => (float) $available,
                        ];
                    });
            }
        }

        return view('purchasing.returns.create', compact('invoice', 'lines', 'q'));
    }

    /** Simpan draft retur (satu line per submit, simple) */
    public function store(Request $r)
    {
        $data = $r->validate([
            'date' => 'required|date',
            'invoice_code' => 'required|string|exists:purchase_invoices,code',
            'invoice_line_id' => 'required|integer|exists:purchase_invoice_lines,id',
            'reason' => 'required|string|max:191',
            'qty' => 'required|numeric|min:0.001',
            'note' => 'nullable|string',
        ]);

        $line = PurchaseInvoiceLine::with('item:id,code,name,uom')->findOrFail($data['invoice_line_id']);

        // hitung available untuk retur
        $already = PurchaseReturn::where('invoice_line_id', $line->id)
            ->selectRaw('COALESCE(SUM(qty),0) as qty_sum')->value('qty_sum') ?? 0;
        $available = max(0, (float) $line->qty - (float) $already);

        if ($data['qty'] > $available) {
            return back()->withInput()->with('error', "Qty retur melebihi sisa yang bisa diretur. Sisa: {$available}");
        }

        $dateYmd = \Carbon\Carbon::parse($data['date'])->format('Ymd');
        $code = Code::next('RTN-' . $dateYmd);

        PurchaseReturn::create([
            'code' => $code,
            'date' => $data['date'],
            'invoice_code' => $data['invoice_code'],
            'invoice_line_id' => $line->id,
            'item_code' => $line->item_code,
            'unit' => $line->unit,
            'qty' => (float) $data['qty'],
            'unit_cost' => (float) $line->unit_cost, // snapshot harga dari invoice
            'reason' => $data['reason'],
            'status' => 'draft',
            'note' => $data['note'] ?? null,
        ]);

        return redirect()->route('purchasing.returns.index')->with('ok', 'Draft retur dibuat.');
    }

    /** Posting: tulis mutasi OUT (stok berkurang) */
    public function post(PurchaseReturn $return)
    {
        if ($return->status !== 'draft') {
            return back()->with('error', 'Hanya draft yang bisa diposting.');
        }

        // idempotence
        $exists = InventoryMutation::where('ref_type', 'PURCHASE_RETURN')
            ->where('ref_code', $return->code)->exists();
        if ($exists) {
            return back()->with('error', 'Mutasi untuk retur ini sudah ada.');
        }

        // validasi sisa available lagi saat posting (menghindari race)
        $line = PurchaseInvoiceLine::find($return->invoice_line_id);
        if (!$line) {
            return back()->with('error', 'Line invoice tidak ditemukan.');
        }

        $already = PurchaseReturn::where('invoice_line_id', $line->id)
            ->where('status', 'posted') // hanya yang sudah posted mengurangi sisa
            ->selectRaw('COALESCE(SUM(qty),0) as qty_sum')->value('qty_sum') ?? 0;
        $available = max(0, (float) $line->qty - (float) $already);
        if ($return->qty > $available) {
            return back()->with('error', "Sisa retur untuk line ini tinggal {$available}.");
        }

        DB::transaction(function () use ($return) {
            InventoryMutation::create([
                'date' => $return->date,
                'ref_type' => 'PURCHASE_RETURN',
                'ref_code' => $return->code,
                'item_code' => $return->item_code,
                'unit' => $return->unit,
                'qty_in' => 0,
                'qty_out' => (float) $return->qty, // retur = keluar stok
                'unit_cost' => (float) $return->unit_cost, // gunakan snapshot harga invoice
                'note' => 'Retur pembelian: ' . $return->reason,
            ]);

            $return->update(['status' => 'posted']);
        });

        return back()->with('ok', 'Retur diposting & mutasi OUT dibuat.');
    }

    /** Unposting: hapus mutasi & kembali ke draft */
    public function unpost(PurchaseReturn $return)
    {
        if ($return->status !== 'posted') {
            return back()->with('error', 'Hanya retur posted yang bisa di-unpost.');
        }

        DB::transaction(function () use ($return) {
            InventoryMutation::where('ref_type', 'PURCHASE_RETURN')
                ->where('ref_code', $return->code)
                ->delete();

            $return->update(['status' => 'draft']);
        });

        return back()->with('ok', 'Retur di-unpost & mutasi dibatalkan.');
    }

    /** Hapus draft */
    public function destroy(PurchaseReturn $return)
    {
        if ($return->status !== 'draft') {
            return back()->with('error', 'Hanya draft yang bisa dihapus.');
        }
        $return->delete();
        return back()->with('ok', 'Draft retur dihapus.');
    }
}
