<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchaseOrderItems extends Model
{
    use HasFactory;
    protected $table = 'purchase_order_items';

    protected $fillable = [
        'purchase_order_id', 'item_id', 'order_qty', 'item_price', 'item_discount', 'item_total'
    ];
}
