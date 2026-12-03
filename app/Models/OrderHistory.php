<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderHistory extends Model
{
    use HasFactory;

    protected $table = 'orders_history';

    protected $fillable = [
        'order_id', 'user_id', 'user_name', 'action', 'type', 'status', 'description', 'related_to', 'last_modified'
    ];
}
