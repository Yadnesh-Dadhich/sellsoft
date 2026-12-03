<?php

namespace App\Exports;

use App\Models\Stages;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class StagesExport implements FromCollection, WithHeadings
{
    public function __construct($name)
    {
        $this->name = $name;
    }


    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        $whereConditions = [['is_delete', '=', 0]];
        if(!empty($this->name)) {
            array_push($whereConditions, ['name', 'like', '%'. $this->name .'%']);
        }
        return Stages::select(['id', 'name', 'sort_order', 'created_at', 'updated_at'])->where($whereConditions)->get();
    }

    public function headings(): array
    {
        return [
            'Id',
            'Name',
            'Sort Order',
            'Created Date',
            'Updated Date'
        ];
    }
}
