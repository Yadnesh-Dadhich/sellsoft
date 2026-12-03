<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MatrixItem extends Model
{
    use HasFactory;

    protected $table = 'matrix_items';

    protected $fillable = [
        'parent_item_id', 'matrix_sku_code', 'matrix_name', 'barcode', 'location', 'quantity',
        're_order_level', 'preferred_stock_level', 'unit_cost',
    ];
}
