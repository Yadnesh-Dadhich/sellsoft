<?php

namespace App\Http\Controllers\Api;

use App\Exports\InventoryHistoryExport;
use App\Http\Controllers\Controller;
use App\Http\Resources\InventoryHistoryResource;
use App\Models\InventoryHistory;
use Illuminate\Http\Request;
use Excel;

class InventoryHistoryController extends Controller
{
    public function index(Request $request)
    {
        if (auth()->user()->hasPermission('Inventory History')) {
            try {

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

                $inventoryHistoryList = InventoryHistory::where($whereConditions)
                ->leftjoin('item_masters as i', 'i.id','=','inventory_history.product_id')
                ->leftjoin('stock_locations as l','l.id','=','inventory_history.location_id')
                ->leftjoin('users as u','u.id','=','inventory_history.userid')
                ->select('inventory_history.*','i.item_name','l.location_code', 'u.name as user_name')->orderBy('inventory_history.id', 'DESC')->paginate(config('app.row_per_page'));

                return new InventoryHistoryResource($inventoryHistoryList);
            } catch (\Exception $e) {
                return response()->json([
                    'success' => false,
                    'message' => 'Something went wrong, Please try again after sometime or Contact The Support Team.',
                    'error' => $e,
                ], 500);
            }
        } else {
            return response()->json([
                'success' => true,
                'message' => "Invalid Permissions"
            ], 200);
        }
    }

    public function export(Request $request)
    {
        if (auth()->user()->hasPermission('Inventory History')) {
            try {
                return Excel::store(new InventoryHistoryExport(
                    $request->input()
                ), 'public/export_excel/InventoryHistoryExport.xlsx');
            } catch (\Exception $e) {
                return response()->json([
                    'success' => false,
                    'message' => 'Something went wrong, Please try again after sometime or Contact The Support Team.',
                    'error' => $e->getMessage(),
                ], 500);
            }
        } else {
            return response()->json([
                'success' => true,
                'message' => "Invalid Permissions"
            ], 200);
        }
    }
}
