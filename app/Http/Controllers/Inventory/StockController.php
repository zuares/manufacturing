<?php
// app/Http/Controllers/Inventory/StockController.php
namespace App\Http\Controllers\Inventory;

use App\Http\Controllers\Controller;
use App\Models\Item;
use Illuminate\Http\Request;

class StockController extends Controller
{
    /** Daftar stok per item (qty & nilai rata-rata) */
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

}
