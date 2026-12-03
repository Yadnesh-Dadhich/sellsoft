<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ImportHistory extends Model
{
    use HasFactory;
    protected $table = 'import_history';

    protected $fillable = [
        'file_name','upload_date','uploaded_by_user_id','uploaded_by_user_name','module_name','success_records','failed_records'
    ];
}
