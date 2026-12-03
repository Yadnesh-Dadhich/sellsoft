<?php

namespace App\Exports;

use App\Models\InventoryHistory;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class InventoryHistoryExport implements FromCollection, WithHeadings
{
    protected $request;
    /**
    * @return \Illuminate\Support\Collection
    */
    public function __construct($request)
    {
        $this->request = $request;
    }

    public function collection()
    {
        $whereConditions = [];

        if (!empty(request('record_source'))) {
            array_push($whereConditions, ['inventory_history.record_source', '=', trim(request('record_source'))]);
        }
        if (!empty(request('item_name'))) {
            array_push($whereConditions, ['i.item_name', 'like', '%' . trim(request('item_name')) . '%']);
        }
        if (!empty(request('location_code'))) {
            array_push($whereConditions, ['l.location_code', 'like', '%' .trim(request('location_code')) . '%']);
        }
        if (!empty(request('unitcost'))) {
            array_push($whereConditions, ['inventory_history.unitcost', '=', trim(request('unitcost'))]);
        }
        if (!empty(request('user_name'))) {
            array_push($whereConditions, ['u.name', 'like', '%' . trim(request('user_name')) . '%']);
        }
        if (!empty(request('addedondate'))) {
            array_push($whereConditions, ['inventory_history.addedondate', 'like', '%' . trim(request('addedondate')) . '%']);
        }

        $inventoryHistory = InventoryHistory::where($whereConditions)
        ->leftjoin('item_masters as i', 'i.id','=','inventory_history.product_id')
        ->leftjoin('stock_locations as l','l.id','=','inventory_history.location_id')
        ->leftjoin('users as u','u.id','=','inventory_history.userid')
        ->select('i.item_name', 'l.location_code','inventory_history.order_qty', 'inventory_history.location_qty',
        'inventory_history.total_qty', 'inventory_history.unitcost','u.name as user_name','inventory_history.record_source','inventory_history.notes','inventory_history.addedondate')->orderBy('inventory_history.id', 'DESC')->get();

        for($i=0; $i<sizeof($inventoryHistory); $i++){
            if($inventoryHistory[$i]->record_source == 'so'){
                $inventoryHistory[$i]->record_source = 'Sales Order';
            }elseif($inventoryHistory[$i]->record_source == 'po'){
                $inventoryHistory[$i]->record_source = 'Purchase Order';
            }elseif($inventoryHistory[$i]->record_source == 'item_master'){
                $inventoryHistory[$i]->record_source = 'Products';
            }elseif($inventoryHistory[$i]->record_source == 'stock_location'){
                $inventoryHistory[$i]->record_source = 'Locations';
            }
        }

        return $inventoryHistory;
    }
    public function headings(): array
    {
        return [
            'Product Name', 'Location Name', 'Order Qty', 'Location Qty', 'Total Qty', 'Price', 
            'Added By', 'Source', 'Notes', 'Date'
        ];
    }
}
