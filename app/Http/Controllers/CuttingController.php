<?php

namespace App\Http\Controllers;

use App\Cutting;

class CuttingController extends Controller
{
    public function index()
    {
        $cuttings = Cutting::with('pic')
            ->latest('date_start')
            ->paginate(30);
        return view('cutting.index', compact('cuttings'));
    }

    public function show(Cutting $cutting)
    {

        $cutting->load(['lines.lot.item', 'outputs.item']);
        return view('cutting.show', compact('cutting'));
    }
}
