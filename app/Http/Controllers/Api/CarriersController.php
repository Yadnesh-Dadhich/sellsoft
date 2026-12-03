<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CarriersResource;
use App\Models\Carrier;
use App\Models\SalesOrder;
use App\Models\ShippingMethod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Validator;

class CarriersController extends Controller
{
    public function index(Request $request)
    {
        if (auth()->user()->hasPermission('Carrier')) {
            try {
                $whereConditions = [];

                if (!empty(request('name'))) {
                    array_push($whereConditions, ['name', 'like', '%' . trim(request('name')) . '%']);
                }
                if(!empty($request->get('deleted'))){
                    array_push($whereConditions, ['is_deleted', '=', 1]);
                }else{
                    array_push($whereConditions, ['is_deleted', '=', 0]);
                }
                if (!empty($request->get('dropdown'))) {
                    $carrierList = Carrier::where($whereConditions)->orderBy('name', 'ASC')->select('id', 'name')->get();
                } else {
                    $carrierList = Carrier::where($whereConditions)->orderBy('name', 'ASC')->paginate(config('app.row_per_page'));
                }
                return new CarriersResource($carrierList);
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
                    'name' => 'required',
                ];
                $validator = Validator::make($request->all(), $rules);
                if ($validator->fails()) {
                    return response()->json($validator->errors(), 400);
                }

                $Carrier = new Carrier();
                $Carrier->name = request('name');
                $Carrier->min_charge = request('min_charge');
                $Carrier->tracking_url = request('tracking_url');
                $Carrier->is_deleted = 0;
                $Carrier->save();

                DB::commit();

                return response()->json([
                    'success' => true,
                    'carrier' => $Carrier,
                    'message' => "Carrier Created"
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
                    ['id', '=', $id]
                ];
                $Carrier = Carrier::where($whereConditions)->first();
                return response()->json([
                    'success' => true,
                    'Carrier' => $Carrier
                ], 200);
            } catch (\Exception $e) {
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

    public function update(Request $request, $id)
    {
        if (auth()->user()->hasPermission('Carrier Edit')) {
            try {
                DB::beginTransaction();
                //validation rule
                $rules = [
                    'name' => 'required',
                ];
                $whereConditions = [
                    ['is_deleted', '=', 0],
                    ['id', '=', $id]
                ];

                $validator = Validator::make($request->all(), $rules);
                if ($validator->fails()) {
                    return response()->json($validator->errors(), 400);
                }

                $Carrier = Carrier::where($whereConditions)->first();
                $Carrier->name = request('name');
                $Carrier->min_charge = request('min_charge');
                $Carrier->tracking_url = request('tracking_url');
                $Carrier->is_deleted = 0;
                $Carrier->update();

                DB::commit();

                return response()->json([
                    'success' => true,
                    'Carrier' => $Carrier,
                    'message' => "Carrier updated"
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

    public function carrierUsed($id)
    {
        try {
            $salesOrder = SalesOrder::where('carrier', '=', $id)->first();
            $shippingMethod = ShippingMethod::where('carrier', '=', $id)->first();
            if ($salesOrder || $shippingMethod) {
                $carrier = true;
            } else {
                $carrier = false;
            }
            return response()->json([
                'success' => true,
                'carrier' => $carrier,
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
                    ['is_deleted', '=', 0],
                    ['id', '=', $id]
                ];
                $Carrier = Carrier::where($whereConditions)->first();
                $Carrier->is_deleted = 1;
                $Carrier->update();

                DB::commit();

                return response()->json([
                    'success' => true,
                    'message' => "Carrier Deleted"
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

    public function restoreCarrier(Request $request, $id){
        if (auth()->user()->hasPermission('Deleted Carrier')) {
            try {
                DB::beginTransaction();
                $whereConditions = [
                    ['id', '=', $id]
                ];
                $carrier = Carrier::where($whereConditions)->first();
                $carrier->is_deleted = 0;
                $carrier->update();

                DB::commit();

                return response()->json([
                    'success' => true,
                    'message' => "Carrier Restored"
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
