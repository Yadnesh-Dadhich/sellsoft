<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    use HasFactory;

    protected $table = 'contacts';

    protected $fillable = [
        'first_name', 'last_name', 'office_phone', 'mobile_no', 'home_phone', 'phone,fax', 'vendor_name',
        'title', 'email', 'birth_date', 'billing_street', 'billing_city', 'billing_state', 'billing_zip',
        'billing_country', 'shipping_street', 'shipping_city', 'shipping_state', 'shipping_zip', 'shipping_country',
        'description', 'is_delete'
    ];
}
