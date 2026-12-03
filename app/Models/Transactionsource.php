<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transactionsource extends Model
{
    use HasFactory;
    
    protected $table = 'transaction_source';

    protected $fillable = [
        'user_id','name','is_delete', 'is_active'
    ];
}
