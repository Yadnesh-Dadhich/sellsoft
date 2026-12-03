<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchaseOrder extends Model
{
    use HasFactory;
    protected $table = 'purchase_order';

    protected $fillable = [
        'subject', 'vendor_name', 'requisition_no', 'contact_name', 'phone', 'due_date', 'fax', 'Carrier',
        'ship_method', 'deliver_to_location', 'assigned_to', 'status', 'related_so_number', 'billto',
        'billing_address', 'billing_city', 'billing_state', 'billing_code', 'billing_country', 'deliver_to',
        'shipping_address', 'shipping_city', 'shipping_state', 'shipping_code', 'shipping_country',
        'terms_and_conditions', 'description', 'discount', 'discount_percent', 'sub_total', 'shipping_cost',
        'c_gst', 's_gst', 'grand_total', 'amount_received', 'balance_due', 'change_due', 'is_delete'
    ];
}
