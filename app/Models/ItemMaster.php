<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ItemMaster extends Model
{
    use HasFactory;
    protected $table = 'item_masters';

    protected $fillable = [
        'item_code', 'item_name', 'sales_start_date', 'sales_end_date', 'support_start_date',
        'support_expiry_date', 'contact_name', 'website', 'manufacturer', 'part_no', 'vendor', 'product_type',
        'unit_cost', 'usage_unit', 'qty_unit', 'ASIN', 'FNSKU', 'volume', 'length', 'width', 'height',
        'weight_minor', 'weight_major', 'shipping_cost', 'product_image', 'product_description',
        'matrix_details', 'SEO_description', 'SEO_keywords', 'SEO_title', 'is_deleted'
    ];
}
