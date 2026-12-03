<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MatrixItemConfig extends Model
{
    use HasFactory;

    protected $table = 'matrix_item_config';

    protected $fillable = [
        'field', 'value',
    ];
}
