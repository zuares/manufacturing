<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Item extends Model
{
    protected $primaryKey = 'code';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'code', 'name', 'item_class_code', 'product_category_code', 'uom', 'active',
    ];

    protected $casts = [
        'active' => 'boolean',
    ];

    // Relasi
    public function itemClass()
    {return $this->belongsTo(ItemClass::class, 'item_class_code', 'code');}
    public function category()
    {return $this->belongsTo(ProductCategory::class, 'product_category_code', 'code');}
    public function lots()
    {return $this->hasMany(Lot::class, 'item_code', 'code');}

    // Scope pencarian cepat
    public function scopeQ($q, $term)
    {
        $term = trim((string) $term);
        if ($term === '') {
            return $q;
        }

        return $q->where(function ($x) use ($term) {
            $x->where('code', 'like', "%$term%")
                ->orWhere('name', 'like', "%$term%");
        });
    }

    public function mutations()
    {
        return $this->hasMany(InventoryMutation::class, 'item_code', 'code');
    }

    //
    public function scopeWithStock(Builder $q): Builder
    {
        // Agregat per item: total IN, total OUT, total nilai IN
        $agg = DB::table('inventory_mutations as im')
            ->selectRaw('im.item_code')
            ->selectRaw('COALESCE(SUM(im.qty_in),0)  as qty_in_total')
            ->selectRaw('COALESCE(SUM(im.qty_out),0) as qty_out_total')
            ->selectRaw('COALESCE(SUM(im.qty_in * im.unit_cost),0) as value_in_total')
            ->groupBy('im.item_code');

        // Join subquery agregat → dapat 3 kolom sekaligus
        return $q->leftJoinSub($agg, 'm', function ($join) {
            $join->on('m.item_code', '=', 'items.code');
        })
            ->select('items.*')
        // stok = IN - OUT
            ->selectRaw('COALESCE(m.qty_in_total,0) - COALESCE(m.qty_out_total,0) as stock_qty')
        // avg cost = total nilai IN / total qty IN
            ->selectRaw('CASE WHEN COALESCE(m.qty_in_total,0) > 0
                        THEN COALESCE(m.value_in_total,0) / NULLIF(m.qty_in_total,0)
                        ELSE 0 END as avg_unit_cost');
    }

    public function scopeWithStockAsOf(Builder $q, ?string $asOf): Builder
    {
        // batas waktu
        $end = $asOf ? ($asOf . ' 23:59:59') : null;

        // subquery agregat as-of
        $agg = DB::table('inventory_mutations as im')
            ->selectRaw('im.item_code')
            ->selectRaw('COALESCE(SUM(CASE WHEN ' . ($end ? 'im.date <= ?' : '1=1') . ' THEN im.qty_in ELSE 0 END),0)  as qty_in_total', $end ? [$end] : [])
            ->selectRaw('COALESCE(SUM(CASE WHEN ' . ($end ? 'im.date <= ?' : '1=1') . ' THEN im.qty_out ELSE 0 END),0) as qty_out_total', $end ? [$end] : [])
            ->selectRaw('COALESCE(SUM(CASE WHEN ' . ($end ? 'im.date <= ?' : '1=1') . ' THEN (im.qty_in * im.unit_cost) ELSE 0 END),0) as value_in_total', $end ? [$end] : [])
            ->groupBy('im.item_code');

        return $q->leftJoinSub($agg, 'm', function ($join) {
            $join->on('m.item_code', '=', 'items.code');
        })
            ->select('items.*')
            ->selectRaw('COALESCE(m.qty_in_total,0) - COALESCE(m.qty_out_total,0) as stock_qty')
            ->selectRaw('CASE WHEN COALESCE(m.qty_in_total,0) > 0
                             THEN COALESCE(m.value_in_total,0) / NULLIF(m.qty_in_total,0)
                             ELSE 0 END as avg_unit_cost');
    }

}
