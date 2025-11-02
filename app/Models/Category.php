<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class Category extends Model
{
    protected $table = 'categories';
    use SoftDeletes;    
    protected $fillable = [
        'id',
        'name',
        'status',
        'category_image',
        'bg_color',
        'created_at',
        'updated_at',
        'deleted_at',
    ];
}
 