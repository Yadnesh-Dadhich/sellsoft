<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SalesOrderPayments extends Model
{
    use HasFactory;
    protected $table = 'salesorder_payment';

    protected $fillable = [
        'sales_order_id','payment_recieved_date','amount','payment_method'
    ];
}
