<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class StockCreditDebit extends Model
{
    protected $table = 'stock_credit_debits';
    use SoftDeletes;
    protected $fillable = [
        'id',
        'product_master_id',
        'creditDebit',
        'quantity',
        'created_at',
        'updated_at',
        'deleted_at'
    ];
}
