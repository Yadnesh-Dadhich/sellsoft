<?php

namespace App\Http\Controllers\Api;

use App\Exports\StockLocationExport;
use App\Http\Controllers\Controller;
use App\Http\Resources\StockLocationResource;
use App\Imports\StockLocationsImport;
use App\Models\ProductStockLocation;
use App\Models\StockLocation;
use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Validator;
use Excel;

class StockLocationController extends Controller
{
    public function index(Request $request)
    {
        if (auth()->user()->hasPermission('stock location')) {
            try {
                $whereConditions = [
                    ['is_delete', '=', 0],
                    ['is_active', '=', 1],
                ];

                if (!empty(request('country'))) {
                    array_push($whereConditions, ['country', 'like', '%' . trim(request('country')) . '%']);
                }

                if (!empty(request('city'))) {
                    array_push($whereConditions, ['city', 'like', '%' . trim(request('city')) . '%']);
                }

                if (!empty(request('location_code'))) {
                    array_push($whereConditions, ['location_code', 'like', '%' . trim(request('location_code')) . '%']);
                }

                if (!empty($request->get('dropdown'))) {
                    $stockLocationsList = StockLocation::where($whereConditions)->orderBy('id', 'ASC')->get();
                } else {
                    $stockLocationsList = StockLocation::where($whereConditions)->orderBy('id', 'ASC')->paginate(config('app.row_per_page'));
                }
                return new StockLocationResource($stockLocationsList);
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
        if (auth()->user()->hasPermission('stock location add')) {
            try {
                DB::beginTransaction();

                //validation rule
                $rules = [
                    'address' => 'required',
                    'location_code' => 'required',
                    'stock_location' => 'required',
                    'phone' => 'required',
                    'city' => 'required',
                    'state' => 'required',
                    'country' => 'required'
                ];
                $validator = Validator::make($request->all(), $rules);
                if ($validator->fails()) {
                    return response()->json($validator->errors(), 400);
                }

                $stockLocation = new StockLocation();
                $stockLocation->address = request('address');
                $stockLocation->location_code = request('location_code');
                $stockLocation->stock_location = request('stock_location');
                $stockLocation->city = request('city');
                $stockLocation->state = request('state');
                $stockLocation->postal_code = request('postal_code');
                $stockLocation->country = request('country');
                if (request('phone')) {
                    $num = SalesOrderController::phoneValidation(request('phone'));
                    if ($num) {
                        $stockLocation->phone = request('phone');
                    } else {
                        return response()->json(['phone' => ['Phone number is not valid']], 400);
                    }
                }
                $stockLocation->is_active = 1;
                $stockLocation->is_delete = 0;
                $stockLocation->save();

                DB::commit();

                return response()->json([
                    'success' => true,
                    'stockLocation' => $stockLocation,
                    'message' => "Stock Location Created"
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
        if (auth()->user()->hasPermission('stock location')) {
            try {
                $whereConditions = [
                    ['is_delete', '=', 0],
                    ['id', '=', $id]
                ];
                $stockLocation = StockLocation::where($whereConditions)->first();
                return response()->json([
                    'success' => true,
                    'stockLocation' => $stockLocation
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
        if (auth()->user()->hasPermission('stock location edit')) {
            try {
                DB::beginTransaction();
                //validation rule
                $rules = [
                    'address' => 'required',
                    'location_code' => 'required',
                    'stock_location' => 'required',
                    'phone' => 'required',
                    'city' => 'required',
                    'state' => 'required',
                    'country' => 'required'

                ];

                $whereConditions = [
                    ['is_delete', '=', 0],
                    ['id', '=', $id]
                ];

                $validator = Validator::make($request->all(), $rules);
                if ($validator->fails()) {
                    return response()->json($validator->errors(), 400);
                }

                $stockLocation = StockLocation::where($whereConditions)->first();
                $stockLocation->address = request('address');
                $stockLocation->location_code = request('location_code');
                $stockLocation->stock_location = request('stock_location');
                $stockLocation->city = request('city');
                $stockLocation->state = request('state');
                $stockLocation->postal_code = request('postal_code');
                $stockLocation->country = request('country');
                if (request('phone')) {
                    $num = SalesOrderController::phoneValidation(request('phone'));
                    if ($num) {
                        $stockLocation->phone = request('phone');
                    } else {
                        return response()->json(['phone' => ['Phone number is not valid']], 400);
                    }
                }
                $stockLocation->is_active = 1;
                $stockLocation->is_delete = 0;
                $stockLocation->update();

                DB::commit();

                return response()->json([
                    'success' => true,
                    'stockLocation' => $stockLocation,
                    'message' => "Stock location updated"
                ], 201);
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

    public function destroy($id)
    {
        if (auth()->user()->hasPermission('stock location delete')) {
            try {
                DB::beginTransaction();
                $whereConditions = [
                    ['is_delete', '=', 0],
                    ['id', '=', $id]
                ];
                $stockLocation = StockLocation::where($whereConditions)->first();
                $stockLocation->is_delete = 1;
                $stockLocation->update();

                DB::commit();

                return response()->json([
                    'success' => true,
                    'message' => "Stock Location Deleted"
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

    public function import(Request $request)
    {
        if (auth()->user()->hasPermission('stock location import')) {
            $file = $request->file('case_xls_file');
            $uniqueName = time() . $file->getClientOriginalName();
            try {
                $path = public_path();
                if (!File::isDirectory($path . '/ImportFiles/StockLocationImports')) {
                    File::makeDirectory($path . '/ImportFiles/StockLocationImports', 0777, true, true);
                }
                Excel::import(new StockLocationsImport($uniqueName), $request->case_xls_file);
                if ($file) {
                    $file->move(public_path('/ImportFiles/StockLocationImports'), $uniqueName);
                }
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

    public function export(Request $request)
    {
        if (auth()->user()->hasPermission('stock location export')) {
            try {
                return Excel::store(new StockLocationExport(
                    $request->input()
                ), 'public/export_excel/StockLocationExport.xlsx');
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

    public function locationProductsList(Request $request, $id)
    {
        if (auth()->user()->hasPermission('Item Master') && auth()->user()->hasPermission('stock location edit')) {
            try {
                DB::beginTransaction();

                $productList = ProductStockLocation::leftjoin('item_masters as i', 'i.id', '=', 'product_stock_locations.product_id')
                    ->where([['product_stock_locations.location_id', '=',$id],['i.is_deleted','=',0]])->select('product_stock_locations.*', 'i.item_code', 'i.item_name')->orderBy('i.item_name', 'ASC')->paginate(config('app.row_per_page'));

                DB::commit();
                return new StockLocationResource($productList);

            } catch (\Exception $e) {
                DB::rollBack();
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

    public function getItemLocation($id)
    {
        if (auth()->user()->hasPermission('Item Master') && auth()->user()->hasPermission('stock location')) {
            try {

                $whereConditions = [
                    ['product_stock_locations.id', '=', $id],
                ];

                $product = ProductStockLocation::where($whereConditions)->leftjoin('stock_locations as l', 'l.id', '=', 'product_stock_locations.location_id')
                    ->leftjoin('item_masters as item', 'item.id', '=', 'product_stock_locations.product_id')->select('product_stock_locations.*', 'l.location_code as location_name', 'item.item_name as product_name','item.item_code as product_code')->first();

                return response()->json([
                    'success' => true,
                    'product' => $product,
                ], 200);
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

    public function locationUsed($id)
    {
        if (auth()->user()->hasPermission('stock location')) {
            try {
                $item = ProductStockLocation::where('location_id', '=', $id)->first();
                if (!$item) {
                    $location = false;
                } else {
                    $location = true;
                }
                return response()->json([
                    'success' => true,
                    'location' => $location,
                ], 200);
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
}
