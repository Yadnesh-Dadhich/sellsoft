<?php

namespace App\Exports;

use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ContactExport implements FromCollection, WithHeadings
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
            ['c.is_delete', '=', 0],
        ];

        if (!empty(request('name'))) {
            array_push($whereConditions, [DB::raw('CONCAT_WS(" ", first_name, last_name)'), 'like', '%' . trim(request('name')) . '%']);
        }
        if (!empty(request('email'))) {
            $decodedEmail = base64_decode(request('email'));
            array_push($whereConditions, ['c.email', 'like', '%' . trim($decodedEmail) . '%']);
        }

        $contact = DB::table('contacts as c')->leftJoin('vendors as v', 'c.vendor_name', '=', 'v.id')
            ->select([
                'first_name', 'last_name', 'office_phone', 'mobile_no', 'home_phone', 'phone', 'c.fax', 'v.name as vendor_name', 'title',
                'c.email', 'birth_date', 'billing_street', 'billing_city', 'billing_state', 'billing_zip', 'billing_country',
                'shipping_street', 'shipping_city', 'shipping_state', 'shipping_zip', 'shipping_country', 'c.description',
            ])->where($whereConditions)->get();
        return $contact;
    }
    public function headings(): array
    {
        return [
            'first_name', 'last_name', 'office_phone', 'mobile_no', 'home_phone', 'phone', 'fax', 'vendor_name', 'title',
            'email', 'birth_date', 'billing_street', 'billing_city', 'billing_state', 'billing_zip', 'billing_country',
            'shipping_street', 'shipping_city', 'shipping_state', 'shipping_zip', 'shipping_country', 'description',
        ];
    }
}
