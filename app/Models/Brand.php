<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class Brand extends Model
{
    protected $table = 'brands';
    use SoftDeletes;    
    protected $fillable = [
        'id',
        'name',
        'status', 
        'created_at',
        'updated_at',
        'deleted_at',
    ];
}
