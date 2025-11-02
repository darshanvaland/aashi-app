<?php

namespace App\Models;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;

class ProductColor extends Model
{   
    use SoftDeletes; 
     protected $table = 'product_color';
     protected $fillable = ['product_master_id', 'color_name', 'color_code'];

    public function product()
    { 
        return $this->belongsTo(ProductMaster::class, 'product_master_id');
    }
    public function images()
    {
        return $this->hasMany(ProductImages::class, 'color_id');
    }
}
 