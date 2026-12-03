<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockLocation extends Model
{
    use HasFactory;
    protected $table = 'stock_locations';

    protected $fillable = [
        'address_line_1', 'location_code', 'stock_location', 'city', 'state', 'code', 'country', 'phone'
    ];
}
