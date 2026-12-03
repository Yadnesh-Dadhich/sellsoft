<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pricebook extends Model
{
    use HasFactory;

    protected $table = 'pricebook';

    protected $fillable = [
        'name', 'special_price', 'special_price_start', 'special_price_end', 'vendor_only',
        'description', 'is_active', 'is_delete'
    ];
}
