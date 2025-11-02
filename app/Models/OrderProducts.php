<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class OrderProducts extends Model
{
    use SoftDeletes;

    protected $table = 'order_products';

    protected $fillable = [
        'id',
        'order_id',
        'order_no',
        'product_id',
        'product_name',
        'product_code',
        'product_size',
        'quantity',
        'quantity_type',
        'piece',
        'product_price',
        'quantity_unit',
        'total_price',
        'discount_applicable',
        'total_prodcut_discount',
        'created_at',
        'updated_at',
        'deleted_at'
    ];

    public function order() 
    { 
        return $this->belongsTo(Order::class , 'order_id');
    }

    public function product()
    {
        return $this->belongsTo(ProductMaster::class, 'product_id');
    }
}
