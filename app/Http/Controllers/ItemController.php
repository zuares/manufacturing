<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\ItemClass;
use App\Models\ProductCategory;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ItemController extends Controller
{
    public function index(Request $r)
    {
        $q = trim((string) $r->get('q', ''));
        $perPage = (int) $r->get('per_page', 50);
        $clsParam = $r->get('item_class'); // bisa code atau id
        $catParam = $r->get('product_category'); // bisa code atau id

        // === Query dasar (relasi: itemClass & category sesuai model) ===
        $base = Item::query()
            ->with(['itemClass', 'category'])
            ->withStock() // <— tambahkan ini supaya field stock_qty tersedia di view
            ->q($q)
            ->when($clsParam, function ($x) use ($clsParam) {
                $x->where('item_class_code', $clsParam)
                    ->orWhere('item_class_code', function ($sub) use ($clsParam) {
                        $sub->select('code')->from('item_classes')->where('id', $clsParam)->limit(1);
                    });
            })
            ->when($catParam, function ($x) use ($catParam) {
                $x->where('product_category_code', $catParam)
                    ->orWhere('product_category_code', function ($sub) use ($catParam) {
                        $sub->select('code')->from('product_categories')->where('id', $catParam)->limit(1);
                    });
            })
            ->orderBy('code');

        $items = (clone $base)
            ->paginate($perPage)
            ->withQueryString();

        // === KPI ===
        // Total item (setelah filter)
        $totalItems = (clone $base)->toBase()->count();

        // Item aktif (kolom: active -> boolean)
        $activeItems = (clone $base)->where('active', true)->toBase()->count();

        // Stok total per item dari inventory_mutations (qty bisa + / -)
        // Sum semua stok dari item hasil filter:
        $stockSum = \App\Models\InventoryMutation::query()
            ->selectRaw('COALESCE(SUM(qty_in - qty_out), 0) as s')
            ->value('s');

        // Nilai persediaan ~ stok × harga_terakhir
        // Jika punya tabel harga terakhir per item (mis: supplier_item_price_histories / supplier_item_prices):
        // Contoh sederhana: ambil last_price dari tabel items (kalau ada), jika tidak, set 0.

        // Ganti bagian ini dengan subquery harga historis milikmu bila tersedia.
        // $inventoryValue = DB::table('inventory_mutations as im')
        //     ->joinSub((clone $base)->select('code'), 'it', 'it.code', '=', 'im.item_code')
        //     ->leftJoin('items as i', 'i.code', '=', 'im.item_code')
        //     ->selectRaw('COALESCE(SUM(im.qty * COALESCE(i.last_price,0)),0) as v')
        //     ->value('v') ?? 0;
        $inventoryValue = 0;

        $kpi = [
            'total_items' => (int) $totalItems,
            'active_items' => (int) $activeItems,
            'stock_sum' => (float) $stockSum,
            'inventory_value' => (int) $inventoryValue,
        ];

        // Data filter (pakai code & id agar fleksibel)
        $itemClasses = ItemClass::orderBy('code')->get(['id', 'code', 'name']);
        $productCategories = ProductCategory::orderBy('code')->get(['id', 'code', 'name']);

        return view('items.index', compact('items', 'kpi', 'itemClasses', 'productCategories', 'q'));
    }

    public function create()
    {
        $itemClasses = \App\Models\ItemClass::orderBy('code')->get(['code', 'name']);
        $productCategories = \App\Models\ProductCategory::orderBy('code')->get(['code', 'name']);

        return view('items.create', compact('itemClasses', 'productCategories'));
    }

    public function store(Request $r)
    {
        $data = $r->validate([
            'code' => 'required|unique:items,code',
            'name' => 'required|string',
            'item_class_code' => 'required|string|exists:item_classes,code',
            'product_category_code' => 'nullable|string|exists:product_categories,code',
            'uom' => 'required|string|max:16',
        ]);

        Item::create($data);
        return redirect()->route('items.index')->with('status', 'Item berhasil ditambahkan');
    }

    public function edit(Item $item)
    {

        $item = Item::where('code', $item->code)->firstOrFail();

        // Data dropdown
        $itemClasses = ItemClass::orderBy('code')->get(['code', 'name']);
        $productCategories = ProductCategory::orderBy('code')->get(['code', 'name']);

        return view('items.edit', compact('item', 'itemClasses', 'productCategories'));
    }

    public function update(Request $r, Item $item)
    {
        $item = Item::where('code', $item->code)->firstOrFail();

        $data = $r->validate([
            'code' => [
                'required',
                'string',
                'max:64',
                // unique tapi abaikan dirinya sendiri (berdasarkan kolom code)
                Rule::unique('items', 'code')->ignore($item->code, 'code'),
            ],
            'name' => 'required|string|max:150',
            'item_class_code' => 'required|string|exists:item_classes,code',
            'product_category_code' => 'nullable|string|exists:product_categories,code',
            'uom' => 'required|string|max:16',
        ]);

        // jika code berubah, pastikan tidak bentrok
        $item->fill($data)->save();
        return redirect()->route('items.index')->with('status', 'Item ' . $item->code . ' berhasil diupdate');
    }

    public function destroy(Item $item)
    {
        $item->delete();
        return back()->with('ok', 'Item dihapus');
    }
}
