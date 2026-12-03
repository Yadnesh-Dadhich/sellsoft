<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SalesOrderItem extends Model
{
    use HasFactory;
    protected $table = 'sales_order_items';

    protected $fillable = [
        'sales_order_id','item_id','order_qty','item_price','item_discount','item_total',
        'added_on_date', 'updated_on_date'
    ];
}
