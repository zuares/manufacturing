<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Lot extends Model
{
    protected $primaryKey = 'code';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'code', 'item_code', 'qty', 'unit', 'date', 'source', 'source_code', 'unit_cost', 'total_cost', 'note',
    ];

    protected $casts = [
        'date' => 'date',
        'qty' => 'decimal:3',
        'unit_cost' => 'decimal:2',
        'total_cost' => 'decimal:2',
    ];

    public function item()
    {return $this->belongsTo(Item::class, 'item_code', 'code');}
    public function mutations()
    {return $this->hasMany(InventoryMutation::class, 'lot_code', 'code');}
    public function cuttingLines()
    {return $this->hasMany(CuttingLine::class, 'lot_code', 'code');}
    public function cuttingOutputs()
    {return $this->hasMany(CuttingOutput::class, 'lot_code', 'code');}
    // public function scopeWithLotStock(Builder $q): Builder
    // {
    //     $mutSub = DB::table('inventory_mutations as im')
    //         ->selectRaw('COALESCE(SUM(im.qty_in),0) - COALESCE(SUM(im.qty_out),0)')
    //         ->whereColumn('im.lot_code', 'lots.code');

    //     // suntik alias stock_qty + tetap ambil lots.*
    //     return $q->select('lots.*')
    //         ->selectSub($mutSub, 'mut_balance')
    //         ->selectRaw('COALESCE((' . $mutSub->toSql() . '), lots.qty) as stock_qty')
    //         ->addBinding($mutSub->getBindings());
    // }

    // public function scopeWhereLotHasStock(Builder $q): Builder
    // {
    //     $mutSub = DB::table('inventory_mutations as im')
    //         ->selectRaw('COALESCE(SUM(im.qty_in),0) - COALESCE(SUM(im.qty_out),0)')
    //         ->whereColumn('im.lot_code', 'lots.code');

    //     return $q->whereRaw('COALESCE((' . $mutSub->toSql() . '), lots.qty) > 0', $mutSub->getBindings());
    // }

    public function scopeWithLotStock(Builder $q): Builder
    {
        $mutSub = DB::table('inventory_mutations as im')
            ->selectRaw('COALESCE(SUM(im.qty_in),0) - COALESCE(SUM(im.qty_out),0)')
            ->whereColumn('im.lot_code', 'lots.code');

        return $q->select('lots.*')
            ->selectSub($mutSub, 'mut_balance')
            ->selectRaw('COALESCE((' . $mutSub->toSql() . '), lots.qty) as stock_qty')
            ->addBinding($mutSub->getBindings());
    }

    public function scopeWhereLotHasStock(Builder $q): Builder
    {
        $mutSub = DB::table('inventory_mutations as im')
            ->selectRaw('COALESCE(SUM(im.qty_in),0) - COALESCE(SUM(im.qty_out),0)')
            ->whereColumn('im.lot_code', 'lots.code');

        return $q->whereRaw('COALESCE((' . $mutSub->toSql() . '), lots.qty) > 0', $mutSub->getBindings());
    }

}
