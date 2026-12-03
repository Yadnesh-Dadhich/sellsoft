<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InventoryHistory extends Model
{
    use HasFactory;

    protected $table = 'inventory_history';

    protected $fillable = [
        'product_id', 'location_id', 'order_qty', 'total_qty', 'location_qty', 'unitcost', 'userid', 'record_source',
        'notes', 'addedondate',
    ];
}
