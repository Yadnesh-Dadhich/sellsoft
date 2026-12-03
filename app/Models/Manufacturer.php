<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Manufacturer extends Model
{
    use HasFactory;

    protected $table = 'manufacturers';

    protected $fillable = [
        'name', 'description', 'url', 'image_name', 'SEO_title',
        'SEO_description', 'SEO_keywords', 'is_delete'
    ];
}
