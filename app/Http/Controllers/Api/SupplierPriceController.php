<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SupplierItemPrice;
use Illuminate\Http\Request;

class SupplierPriceController extends Controller
{
    public function latest(Request $r)
    {
        $supplier = $r->get('supplier');
        $item = $r->get('item');
        if (!$supplier || !$item) {
            return response()->json(['error' => 'invalid params'], 400);
        }

        $price = SupplierItemPrice::latestPrice($supplier, $item);
        return response()->json(['price' => $price]);
    }
}
