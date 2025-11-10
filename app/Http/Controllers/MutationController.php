<?php
// app/Http/Controllers/Inventory/MutationController.php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\InventoryMutation;
use Illuminate\Http\Request;

class MutationController extends Controller
{
    public function index(Request $r)
    {
        $qItem = trim((string) $r->get('item'));
        $qRef = trim((string) $r->get('ref'));
        $type = $r->get('type'); // PURCHASE/...

        $mut = InventoryMutation::query()
            ->when($qItem, fn($x) => $x->where('item_code', 'like', "%$qItem%"))
            ->when($qRef, fn($x) => $x->where('ref_code', 'like', "%$qRef%"))
            ->when($type, fn($x) => $x->where('ref_type', $type))
            ->orderByDesc('created_at')->orderByDesc('id')
            ->paginate(50)->withQueryString();

        return view('mutations.index', ['mutations' => $mut, 'qItem' => $qItem, 'qRef' => $qRef, 'type' => $type]);
    }
}
