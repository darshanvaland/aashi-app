<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class StockManage extends Model
{
    protected $table = 'stock_manages';
    use SoftDeletes;
    protected $fillable = [
        'id',
        'product_master_id',
        'product_quantity',
        'created_at',
        'updated_at',
        'deleted_at'
    ];
}
