<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class Banner extends Model
{
    use SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $table = 'banners';
    protected $fillable = [
        'banner_title',
        'banner_subtitle',
        'banner_status',
        'banner_image',
        'banner_button_text',
        'banner_offer_text',
        'created_at',
        'updated_at',
        'deleted_at'
    ];

    /**
     * Get the banner's status as a human-readable string.
     */
    
}
 