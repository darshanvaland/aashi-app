<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use SoftDeletes;
    protected $table = 'orders';

    protected $fillable = [
        'id',
        'salesman_id',
        'products', 
        'discount_applicable',
        'total_discount',
        'total_amount',
        'saler_type',
        'full_name',
        'company_name', 
        'company_address',
        'company_state',
        'company_city',
        'other_address',
        'other_state',
        'other_city',
        'contact_no',
        'email',
        'pan_number',
        'gst_number',
        'expected_delivery_time',
        'transportation_name',
        'other_working_brand_name',
        'volume',
        'birth_date',
        'anniversary_date',
        'status',
        'created_at',
        'updated_at',
        'deleted_at'
    ];

    public function orderProducts()
    {
        return $this->hasMany(OrderProducts::class, 'order_id');
    }
    public function salesman()
    {
        return $this->belongsTo(User::class, 'salesman_id');
    }

}
