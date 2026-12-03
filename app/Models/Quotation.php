<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Quotation extends Model
{
    use HasFactory;

    protected $table = 'quotation';

    protected $fillable = [
        'subject', 'potential_name', 'quote_stage', 'customer_no', 'valid_till', 'contact_id',
        'team', 'assigned_to_user_id', 'pricebook_id', 'sales_order_id', 'sales_rep', 'location_id',
        'carrier', 'shipping_method', 'bill_to', 'billing_street', 'billing_city', 'billing_state',
        'billing_zip', 'billing_country', 'ship_to', 'shipping_street', 'shipping_city', 'shipping_state',
        'shipping_zip', 'shipping_country', 'discount', 'discount_percent', 'sub_total', 'shipping_cost',
        'c_gst', 's_gst', 'grand_total', 'terms_and_conditions', 'description', 'added_by_user_id',
        'is_deleted',
    ];
}
