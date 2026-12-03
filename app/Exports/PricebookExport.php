<?php

namespace App\Exports;

use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class PricebookExport implements FromCollection, WithHeadings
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
            ['is_active', '=', 1],
        ];

        if (!empty(request('name'))) {
            array_push($whereConditions, ['name', 'like', '%' . trim(request('name')) . '%']);
        }

        $Pricebook = DB::table('pricebook')->select(['name', 'description', 'is_active'])->where($whereConditions)->get();

        return $Pricebook;
    }
    public function headings(): array
    {
        return [
            'name', 'description', 'active'
        ];
    }
}
