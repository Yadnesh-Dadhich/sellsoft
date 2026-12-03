<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductStockLocation extends Model
{
    use HasFactory;

    protected $table = 'product_stock_locations';

    protected $fillable = [
        'id', 'product_id', 'location_id', 'qty_in_stock', 're_order_level', 'preferred_stock_level'
    ];
}
