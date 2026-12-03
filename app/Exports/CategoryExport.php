<?php

namespace App\Exports;

use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class CategoryExport implements FromCollection,WithHeadings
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
            ['c.is_active', '=', 1],
        ];

        if (!empty(request('name'))) {
            array_push($whereConditions, ['c.name', 'like', '%' . trim(request('name')) . '%']);
        }

        $category=DB::table('category as c')->leftJoin('category as pc','c.parent_category_id','=','pc.id')
        ->select(['c.name as name','c.description','c.image_path','c.is_active','pc.name as parent'])->where($whereConditions)->get();

        // print_r($category);exit;
        return $category;
    }
    public function headings(): array
    {
        return [
            'name','description','image_path','active','parent'
        ];
    }
}
