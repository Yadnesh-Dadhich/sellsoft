<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SalesOrder extends Model
{
    use HasFactory;
    protected $table = 'sales_orders';

    protected $fillable = [
        'customer_id', 'added_by_user_id', 'discount', 'discount_percent', 'sub_total', 'shipping_cost',
        'c_gst', 's_gst', 'grand_total', 'amount_received', 'balance_due',
        'change_due', 'order_status', 'added_on_date', 'updated_on_date'
    ];
}
