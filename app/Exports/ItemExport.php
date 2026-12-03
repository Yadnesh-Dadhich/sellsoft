<?php

namespace App\Exports;

use App\Models\ItemMaster;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ItemExport implements FromCollection, WithHeadings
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
        $whereConditions = [['is_deleted', '=', 0]];
        if (!empty($this->request['item_name'])) {
            array_push($whereConditions, ['item_name', 'like', '%' . $this->request['item_name'] . '%']);
        }
        if (!empty($this->request['item_code'])) {
            array_push($whereConditions, ['item_code', 'like', '%' . $this->request['item_code'] . '%']);
        }
        $items = DB::table('item_masters as item')->leftJoin('vendors as v', 'item.vendor', '=', 'v.id')
            ->leftJoin('contacts as c', 'item.contact_name', '=', 'c.id')->leftJoin('manufacturers as m', 'item.manufacturer', '=', 'm.id')
            ->leftJoin('product_category as pc', 'item.id', '=', 'pc.product_id')
            ->select([
                'Item_Code', 'Item_Name', 'sales_start_date', 'sales_end_date', 'support_start_date', 'support_expiry_date',
                DB::raw('CONCAT_WS(" ", c.first_name, c.last_name) as contact_name'), 'item.website', 'm.name as manufacturer', 'part_no', 'v.name as vendor', 'product_type', 'unit_cost', 'usage_unit', 'qty_unit',
                'barcode', 'ASIN', 'FNSKU', 'volume', 'length', 'width', 'height', 'weight_minor', 'weight_major', 'shipping_cost',
                'product_image', 'product_description', 'item.SEO_description', 'item.SEO_keywords', 'item.SEO_title',
            ])
            ->where($whereConditions)->groupby('item.id')->get();
        // return ItemMaster::where($whereConditions)->get(); //working
        for ($i = 0; $i < sizeof($items); $i++) {
            foreach ($items[$i] as $key => $value) {
                $id = ItemMaster::where('item_code', '=', $items[$i]->Item_Code)->first();
                $category = DB::table('product_category as pc')->where('product_id', '=', $id->id)->leftJoin('category as c', 'pc.category_id', '=', 'c.id')->pluck('c.name');
                $items[$i]->category = implode(",", $category->toArray());
            }
        }
        return $items;
    }
    public function headings(): array
    {
        return [
            'item_code', 'item_name', 'sales_start_date', 'sales_end_date', 'support_start_date', 'support_expiry_date', 'contact_name',
            'website', 'manufacturer', 'part_no', 'vendor', 'product_type', 'unit_cost', 'usage_unit', 'qty_unit', 'barcode', 'asin',
            'fnsku', 'volume', 'length', 'width', 'height', 'weight_minor', 'weight_major', 'shipping_cost', 'product_image', 'product_description',
            'seo_description', 'seo_keywords', 'seo_title', 'category',
        ];
    }
}
