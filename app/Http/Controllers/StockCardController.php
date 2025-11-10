<?php

// app/Http/Controllers/Inventory/StockCardController.php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\InventoryMutation;
use App\Models\Item;
use Illuminate\Http\Request;

class StockCardController extends Controller
{
    public function show(Item $item, Request $r)
    {
        $from = $r->get('from');
        $to = $r->get('to');

        $q = InventoryMutation::query()
            ->where('item_code', $item->code)
            ->when($from, fn($x) => $x->whereDate('date', '>=', $from))
            ->when($to, fn($x) => $x->whereDate('date', '<=', $to))
            ->orderBy('date')
            ->orderBy('id');

        $rows = $q->get();

        // saldo awal (sebelum $from)
        $opening = 0;
        if ($from) {
            $opening = InventoryMutation::where('item_code', $item->code)
                ->whereDate('date', '<', $from)
                ->selectRaw('COALESCE(SUM(qty_in),0) - COALESCE(SUM(qty_out),0) as saldo')
                ->value('saldo') ?? 0;
        }

        return view('inventory.stock_card', compact('item', 'rows', 'opening', 'from', 'to'));
    }

    public function items(Request $r)
    {
        $q = trim((string) $r->get('q', ''));
        $asOf = $r->get('as_of');

        $items = \App\Models\Item::query()
            ->when($q, function ($w) use ($q) {
                $w->where(function ($x) use ($q) {
                    $x->where('code', 'like', "%{$q}%")
                        ->orWhere('name', 'like', "%{$q}%");
                });
            })
            ->withStock($asOf)
            ->orderBy('name')
            ->paginate(24) // kecilkan per page untuk infinite scroll
            ->withQueryString();

        // view utama
        return view('inventory.stock_dashboard', compact('items', 'q', 'asOf'));
    }

/**
 * Endpoint untuk infinite scroll (mengembalikan HTML row/card + next URL)
 */
    public function itemsChunk(Request $r)
    {
        $q = trim((string) $r->get('q', ''));
        $asOf = $r->get('as_of');

        $items = \App\Models\Item::query()
            ->when($q, function ($w) use ($q) {
                $w->where(function ($x) use ($q) {
                    $x->where('code', 'like', "%{$q}%")
                        ->orWhere('name', 'like', "%{$q}%");
                });
            })
            ->withStock($asOf)
            ->orderBy('name')
            ->paginate(24)
            ->withQueryString();

        // Render partial (baris tabel + kartu mobile) lalu kirim sebagai HTML string
        $html = view('inventory.partials.stock_rows_cards', [
            'items' => $items,
        ])->render();

        return response()->json([
            'html' => $html,
            'next' => $items->nextPageUrl(), // null jika habis
        ]);
    }
}
