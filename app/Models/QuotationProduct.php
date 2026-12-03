<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuotationProduct extends Model
{
    use HasFactory;

    protected $table = 'quotation_products';

    protected $fillable = [
        'quotation_id', 'item_id', 'parent_item_id', 'order_qty', 'item_price', 'cgst', 'sgst',
        'item_discount', 'item_total', 'is_deleted',
    ];
}
