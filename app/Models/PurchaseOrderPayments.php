<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchaseOrderPayments extends Model
{
    use HasFactory;
    protected $table = 'purchase_order_payments';

    protected $fillable = [
        'purchase_order_id', 'payment_recieved_date', 'amount', 'payment_method'
    ];
}
