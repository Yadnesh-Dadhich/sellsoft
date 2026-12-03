<?php

namespace App\Exports;

use App\Models\Vendor;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class VendorExport implements FromCollection, WithHeadings
{
    /**
     * @return \Illuminate\Support\Collection
     */
    public function __construct($request)
    {
        $this->request = $request;
    }
    public function collection()
    {
        $whereConditions = [
            ['is_delete', '=', 0],
        ];

        if (!empty(request('name'))) {
            array_push($whereConditions, ['name', 'like', '%' . trim(request('name')) . '%']);
        }
        if (!empty(request('country'))) {
            array_push($whereConditions, ['country', 'like', '%' . trim(request('country')) . '%']);
        }
        if (!empty(request('email'))) {
            array_push($whereConditions, ['email', 'like', '%' . trim(request('email')) . '%']);
        }

        $vendor = Vendor::select([
            'name', 'email', 'opt_email', 'fax', 'account_no', 'phone_no', 'opt_phone',
            'website', 'street', 'city', 'state', 'postal_code', 'country', 'description'
        ])->where($whereConditions)->get();
        return $vendor;
    }
    public function headings(): array
    {
        return [
            'name', 'email', 'opt_email', 'fax', 'account_no', 'phone_no', 'opt_phone', 'website', 'street', 'city', 'state',
            'postal_code', 'country', 'description'
        ];
    }
}
