<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\OrderHistoryResource;
use App\Models\OrderHistory;
use Illuminate\Http\Request;

class OrderHistoryController extends Controller
{
    public function index(Request $request, $orderType, $order_id)
    {
        if (auth()->user()->hasPermission('Sales Order List') || auth()->user()->hasPermission('PurchaseOrder')) {
            try {
                $whereConditions = [
                    ['order_id', '=', $order_id],
                    ['type', '=', $orderType],
                    ['is_delete', '=', 0],
                ];

                $orderHistory = OrderHistory::where($whereConditions)->orderBy('id', 'DESC')->paginate(config('app.row_per_page'));
                for ($i = 0; $i < sizeof($orderHistory); $i++) {
                    if (json_decode($orderHistory[$i]['description'])) {
                        $orderHistory[$i]['description'] = json_decode($orderHistory[$i]['description']);
                    }
                }
                return new OrderHistoryResource($orderHistory);
            } catch (\Exception $e) {
                return response()->json([
                    'success' => false,
                    'message' => 'Something went wrong, Please try again after sometime or Contact The Support Team.',
                    'error' => $e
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
