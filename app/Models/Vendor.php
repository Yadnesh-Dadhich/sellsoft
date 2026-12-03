<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vendor extends Model
{
    use HasFactory;

    protected $table = 'vendors';

    protected $fillable = [
        'name', 'email', 'opt_email', 'fax', 'account_no', 'phone_no', 'opt_phone', 'website', 'street',
        'city', 'state', 'postal_code', 'country', 'description', 'is_delete'
    ];
}
