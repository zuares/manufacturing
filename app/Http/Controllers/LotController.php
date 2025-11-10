<?php

namespace App\Http\Controllers;

use App\Lot;
use Illuminate\Http\Request;

class LotController extends Controller
{
    public function index(Request $r)
    {
        $q = $r->get('q');
        $lots = Lot::with('item')
            ->when($q, fn($x) => $x->where('code', 'like', "%$q%")->orWhereHas('item', fn($i) => $i->where('name', 'like', "%$q%")))
            ->orderByDesc('date')
            ->paginate(50);
        return view('inventory.lots_index', compact('lots', 'q'));
    }

    public function show(Lot $lot)
    {
        $lot->load(['item', 'mutations']);
        return view('inventory.lots_show', compact('lot'));
    }
}
