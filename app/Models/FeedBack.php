<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class FeedBack extends Model
{
    use softDeletes;

    protected $table =  "feed_backs";
    protected $fillable = [
        'id',
        'sales_man_id',
        'feed_back_type', 
        'subject',
        'company_name',
        'city',
        'state',
        'detailed_feedback',
        'created_at',
        'updated_at',
        'deleted_at',
    ];
}
