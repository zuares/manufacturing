<?php
// app/Http/Controllers/Inventory/LotStockController.php
namespace App\Http\Controllers\Inventory;

use App\Http\Controllers\Controller;
use App\Models\Lot;
use Illuminate\Http\Request;

class LotStockController extends Controller
{
    public function index(Request $r)
    {
        $q = trim((string) $r->get('q', ''));
        $itemCode = trim((string) $r->get('item_code', ''));
        $dateFrom = $r->get('date_from');
        $dateTo = $r->get('date_to');

        $lots = Lot::query()
            ->with(['item:code,name,uom'])
            ->withLotStock() // hitung stock_qty
            ->whereLotHasStock()
            ->when($q, function ($x) use ($q) {
                $x->where(function ($y) use ($q) {
                    $y->where('lots.code', 'like', "%$q%")
                        ->orWhere('lots.item_code', 'like', "%$q%")
                        ->orWhereHas('item', fn($i) => $i->where('name', 'like', "%$q%"));
                });
            })
            ->when($itemCode, fn($x) => $x->where('lots.item_code', $itemCode))
            ->when($dateFrom, fn($x) => $x->whereDate('lots.date', '>=', $dateFrom))
            ->when($dateTo, fn($x) => $x->whereDate('lots.date', '<=', $dateTo))
            ->orderByDesc('lots.date')
            ->orderBy('lots.code')
            ->paginate(50)
            ->withQueryString();

        // untuk dropdown item
        $items = \App\Models\Item::orderBy('name')->get(['code', 'name']);
        // dd($lots);
        return view('inventory.lots.index', compact(
            'lots', 'q', 'itemCode', 'dateFrom', 'dateTo', 'items'
        ));
    }
}
