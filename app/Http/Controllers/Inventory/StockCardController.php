<?php

// app/Http/Controllers/Inventory/StockCardController.php
namespace App\Http\Controllers\Inventory;

use App\Http\Controllers\Controller;
use App\Models\Item;
use App\Models\Lot;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockCardController extends Controller
{
    /** Dashboard stok (table + grid) */
    public function items(Request $r)
    {
        $q = trim((string) $r->get('q', ''));
        $asOf = $r->get('as_of'); // YYYY-MM-DD atau null

        $items = Item::query()
            ->withStockAsOf($asOf)
            ->when($q, fn($x) => $x->where(fn($y) => $y
                    ->where('items.code', 'like', "%$q%")
                    ->orWhere('items.name', 'like', "%$q%")))
            ->orderBy('items.name')
            ->paginate(50)
            ->withQueryString();

        // view yang kamu kirimkan di pesan sudah dipakai langsung
        return view('inventory.stock_items', compact('items', 'q', 'asOf'));
    }

    /** Endpoint infinite scroll: balas JSON {html,next} untuk append baris */
    public function itemsChunk(Request $r)
    {
        // ambil param sama persis
        $q = trim((string) $r->get('q', ''));
        $asOf = $r->get('as_of');

        $items = Item::query()
            ->withStockAsOf($asOf)
            ->when($q, fn($x) => $x->where(fn($y) => $y
                    ->where('items.code', 'like', "%$q%")
                    ->orWhere('items.name', 'like', "%$q%")))
            ->orderBy('items.name')
            ->paginate(50)
            ->withQueryString();

        // render partial <tr> untuk desktop (nanti JS kamu konversi ke kartu mobile)
        $html = view('inventory.partials.rows_cards', ['items' => $items])->render();

        return response()->json([
            'html' => $html,
            'next' => $items->nextPageUrl(),
        ]);
    }
    public function show(Item $item, Request $r)
    {
        $dateFrom = $r->get('date_from');
        $dateTo = $r->get('date_to');

        // Mutasi item ini
        $mutations = DB::table('inventory_mutations')
            ->where('item_code', $item->code)
            ->when($dateFrom, fn($x) => $x->where('date', '>=', $dateFrom . ' 00:00:00'))
            ->when($dateTo, fn($x) => $x->where('date', '<=', $dateTo . ' 23:59:59'))
            ->orderBy('date')
            ->orderBy('id')
            ->get([
                'date', 'ref_type', 'ref_code', 'lot_code', 'unit', 'qty_in', 'qty_out', 'unit_cost', 'note',
            ]);

        // Hitung saldo berjalan (di controller biar simpel; bisa dipindah ke view juga)
        $running = 0.0;
        $mutations = $mutations->map(function ($m) use (&$running) {
            $running += (float) $m->qty_in - (float) $m->qty_out;
            $m->running = $running;
            return $m;
        });

        // Stok per LOT aktif utk item ini
        $lots = Lot::query()
            ->where('item_code', $item->code)
            ->withLotStock()
            ->whereLotHasStock()
            ->orderByDesc('date')
            ->orderBy('code')
            ->get(['lots.code', 'lots.item_code', 'lots.unit', 'lots.date']); // stock_qty ikut sebagai alias

        return view('inventory.stock_card_show', [
            'item' => $item,
            'mutations' => $mutations,
            'lots' => $lots,
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
        ]);
    }
}
