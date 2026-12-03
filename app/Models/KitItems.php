<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KitItems extends Model
{
    use HasFactory;

    protected $table = 'kit_items';

    protected $fillable = [
        'id', 'product_id', 'sub_product_id', 'quantity', 'type'
    ];
}
