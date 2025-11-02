<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pattern extends Model
{
   protected $table = 'patterns';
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
