<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductPricebook extends Model
{
    use HasFactory;

    protected $table = 'product_pricebook';

    protected $fillable = [
        'pricebook_id', 'product_id', 'unit_cost', 'listprice', 'is_delete'
    ];
}
