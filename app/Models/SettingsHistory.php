<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SettingsHistory extends Model
{
    use HasFactory;

    protected $table = 'settings_history';

    protected $fillable = [
        'changed_by_user_id', 'changed_by_user_name', 'old_settings', 'new_settings', 'date'
    ];
}
