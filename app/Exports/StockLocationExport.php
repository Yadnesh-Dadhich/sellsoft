<?php

namespace App\Exports;

use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class StockLocationExport implements FromCollection, WithHeadings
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

        if (!empty(request('city'))) {
            array_push($whereConditions, ['city', 'like', '%' . trim(request('city')) . '%']);
        }

        if (!empty(request('country'))) {
            array_push($whereConditions, ['country', 'like', '%' . trim(request('country')) . '%']);
        }

        if (!empty(request('location_code'))) {
            array_push($whereConditions, ['location_code', 'like', '%' . trim(request('location_code')) . '%']);
        }

        $stockLocationExport = DB::table('stock_locations')
            ->select([
                'address', 'location_code', 'stock_location', 'city', 'state', 'postal_code', 'country', 'phone'
            ])->where($whereConditions)->get();
        return $stockLocationExport;
    }

    public function headings(): array
    {
        return [
            'address', 'location_code', 'stock_location', 'city', 'state', 'postal_code', 'country', 'phone'
        ];
    }
}
