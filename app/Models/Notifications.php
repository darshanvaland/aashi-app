<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class Notifications extends Model
{
    use SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $table = 'notification_log';
    protected $fillable = [
        'id',
        'sales_man_id',
        'role',
        'action',
        'type',
        'message',
        'created_at',
        'updated_at',
        'deleted_at'
    ];

    /**
     * Get the banner's status as a human-readable string.
     */
    
}
 