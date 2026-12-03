<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ShippingMethodsResource;
use App\Models\SalesOrder;
use App\Models\ShippingMethod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use Validator;

class ShippingMethodsController extends Controller
{
    public function index(Request $request)
    {
        if (auth()->user()->hasPermission('Carrier')) {
            try {
                $whereConditions = [];

                if (!empty(request('name'))) {
                    array_push($whereConditions, ['method_name', 'like', '%' . trim(request('name')) . '%']);
                }

                if (!empty(request('carrier'))) {
                    array_push($whereConditions, ['carriers.name', 'like', '%' . trim(request('carrier')) . '%']);
                }
                if(!empty($request->get('deleted'))){
                    array_push($whereConditions, ['shipping_methods.is_deleted', '=', 1]);
                }else{
                    array_push($whereConditions, ['shipping_methods.is_deleted', '=', 0]);
                }

                $shippingMethodsList = ShippingMethod::where($whereConditions)->leftjoin('carriers', 'shipping_methods.carrier', '=', 'carriers.id')
                    ->select('shipping_methods.*', 'carriers.name as carrier_name')->orderBy('method_name', 'ASC')->paginate(config('app.row_per_page'));

                return new ShippingMethodsResource($shippingMethodsList);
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

    public function store(Request $request)
    {
        if (auth()->user()->hasPermission('Carrier Add')) {
            try {
                DB::beginTransaction();

                //validation rule
                $rules = [
                    'method_name' => 'required',
                    'carrier' => 'required'
                ];
                $validator = Validator::make($request->all(), $rules);
                if ($validator->fails()) {
                    return response()->json($validator->errors(), 400);
                }

                $shippingMethod = new ShippingMethod();
                $shippingMethod->method_name = request('method_name');
                $shippingMethod->shipping = request('shipping');
                $shippingMethod->carrier = request('carrier');
                $shippingMethod->description = request('description');
                $shippingMethod->is_deleted = 0;
                $shippingMethod->save();

                DB::commit();

                return response()->json([
                    'success' => true,
                    'ShippingMethod' => $shippingMethod,
                    'message' => "Shipping Method Created"
                ], 201);
            } catch (\Exception $e) {
                DB::rollback();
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

    public function show($id)
    {
        if (auth()->user()->hasPermission('Carrier')) {
            try {
                $whereConditions = [
                    ['shipping_methods.id', '=', $id]
                ];
                $shippingMethod = ShippingMethod::where($whereConditions)
                    ->leftjoin('carriers', 'carriers.id', '=', 'shipping_methods.carrier')
                    ->select('shipping_methods.*', 'carriers.name as carrier_name')->first();
                return response()->json([
                    'success' => true,
                    'ShippingMethod' => $shippingMethod
                ], 200);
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

    public function update(Request $request, $id)
    {
        if (auth()->user()->hasPermission('Carrier Edit')) {
            try {
                DB::beginTransaction();
                //validation rule
                $rules = [
                    'method_name' => 'required',
                    'carrier' => 'required',
                ];
                $whereConditions = [
                    ['shipping_methods.is_deleted', '=', 0],
                    ['shipping_methods.id', '=', $id]
                ];

                $validator = Validator::make($request->all(), $rules);
                if ($validator->fails()) {
                    return response()->json($validator->errors(), 400);
                }

                $shippingMethod = ShippingMethod::where($whereConditions)->first();
                $shippingMethod->method_name = request('method_name');
                $shippingMethod->shipping = request('shipping');
                $shippingMethod->carrier = request('carrier');
                $shippingMethod->description = request('description');
                $shippingMethod->is_deleted = 0;
                $shippingMethod->update();

                DB::commit();

                return response()->json([
                    'success' => true,
                    'ShippingMethod' => $shippingMethod,
                    'message' => "Shipping Method updated"
                ], 201);
            } catch (\Exception $e) {
                DB::rollback();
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

    public function shippingMethodUsed($id)
    {
        try {
            $salesOrder = SalesOrder::where('shipping_method', '=', $id)->first();

            if ($salesOrder) {
                $shippingMethod = true;
            } else {
                $shippingMethod = false;
            }
            return response()->json([
                'success' => true,
                'ShippingMethod' => $shippingMethod,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong, Please try again after sometime or Contact The Support Team.',
                'error' => $e,
            ], 500);
        }
    }

    public function destroy($id)
    {
        if (auth()->user()->hasPermission('Carrier Delete')) {
            try {
                DB::beginTransaction();
                $whereConditions = [
                    ['shipping_methods.is_deleted', '=', 0],
                    ['shipping_methods.id', '=', $id]
                ];
                $shippingMethod = ShippingMethod::where($whereConditions)->first();
                $shippingMethod->is_deleted = 1;
                $shippingMethod->update();

                DB::commit();

                return response()->json([
                    'success' => true,
                    'message' => "Shipping Method Deleted"
                ], 204);
            } catch (\Exception $e) {
                DB::rollback();
                return response()->json([
                    'success' => false,
                    'message' => 'Something went wrong, Please try again after sometime or Contact The Support Team.',
                ], 500);
            }
        } else {
            return response()->json([
                'success' => true,
                'message' => "Invalid Permissions"
            ], 200);
        }
    }

    public function shipMethodsList(Request $request)
    {
        if (auth()->user()->hasPermission('Carrier')) {
            try {
                $whereConditions = [
                    ['shipping_methods.is_deleted', '=', 0],
                ];

                if (!empty(request('carrier'))) {
                    array_push($whereConditions, ['carriers.id', '=', trim(request('carrier'))]);
                }

                $shippingMethodsList = ShippingMethod::where($whereConditions)->leftjoin('carriers', 'shipping_methods.carrier', '=', 'carriers.id')
                    ->select('shipping_methods.*', 'carriers.name as carrier_name')->orderBy('method_name', 'ASC')->get();

                return response()->json([
                    'success' => true,
                    'ShippingMethods' => $shippingMethodsList,
                ], 200);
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

    public function restoreShippingMethod(Request $request, $id){
        if (auth()->user()->hasPermission('Deleted Shipping Method')) {
            try {
                DB::beginTransaction();
                $whereConditions = [
                    ['id', '=', $id]
                ];
                $shippingMethod = ShippingMethod::where($whereConditions)->first();
                $shippingMethod->is_deleted = 0;
                $shippingMethod->update();

                DB::commit();

                return response()->json([
                    'success' => true,
                    'message' => "Shipping Method Restored"
                ], 204);
            } catch (\Exception $e) {
                DB::rollback();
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
