<?php

namespace App\Exports;

use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ManufacturerExport implements FromCollection, WithHeadings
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

        $manufacturer = DB::table('manufacturers')
            ->select([
                'name', 'description', 'url', 'image_name', 'SEO_title', 'SEO_description', 'SEO_keywords'
            ])->where($whereConditions)->get();
        return $manufacturer;
    }
    public function headings(): array
    {
        return [
            'name', 'description', 'url', 'image_name', 'seo_title', 'seo_description', 'seo_keywords',
        ];
    }
}
