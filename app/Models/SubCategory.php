<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class SubCategory extends Model
{
    protected $table = 'sub_categories';
    use SoftDeletes;    
    protected $fillable = [
        'id',
        'name',
        'status', 
        'gst_percentage',
        'created_at',
        'updated_at',
        'deleted_at',
    ];
}
