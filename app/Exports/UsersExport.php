<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class UsersExport implements FromCollection, WithHeadings
{
    public function __construct($request)
    {
        $this->request = $request;
    }

    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        $whereConditions = [['is_delete', '=', 0], ['is_active', '=', 1]];
        if(!empty($this->request['name'])) {
            array_push($whereConditions, ['name', 'like', '%'. $this->request['name'] .'%']);
        }
        if(!empty($this->request['email'])) {
            array_push($whereConditions, ['email', 'like', '%'. $this->request['email'] .'%']);
        }
        if(!empty($this->request['role'])) {
            array_push($whereConditions, ['role', 'like', '%'. $this->request['role'] .'%']);
        }
        return User::select(['id', 'name', 'email', 'email_verified_at', 'created_at', 'updated_at'])->where($whereConditions)->get();
    }

    public function headings(): array
    {
        return [
            'Id',
            'Name',
            'Email'
        ];
    }
}
