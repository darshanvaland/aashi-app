<?php

namespace App\Models;
use Illuminate\Database\Eloquent\SoftDeletes;

use Illuminate\Database\Eloquent\Model;

class ProductMaster extends Model
{
    protected $table = 'product_masters';
    use SoftDeletes;
    protected $fillable = [
        'id',
        'category_id',
        'sub_category_id',
        'product_name',
        'product_code',
        'product_brands',
        'product_material',
        'product_feature',
        'package_bundle',
        'product_type',
        'w_s_price',
        'm_r_price',
        'package_parcel',
        'product_pattern',
        'product_short_desc',
        'product_desc',
        'product_color',
        'product_size',
        'size_chart',
        'product_status',
        'has_discount',
        'discount_type',
        'discount_value',
        'min_order_amount',
        'created_at',
        'updated_at',
        'deleted_at'
    ];
     protected $casts = [
        'product_size' => 'array',
    ];
    public function productColors()
    {
        return $this->hasMany(ProductColor::class, 'product_master_id');
    }
    public function images() 
    {
        return $this->hasMany(ProductImages::class, 'product_master_id'); // assuming `product_color_id` is the foreign key
    }
}
 