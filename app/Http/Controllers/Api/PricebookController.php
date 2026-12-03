<?php

namespace App\Http\Controllers\Api;

use App\Exports\PricebookExport;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;
use App\Http\Resources\PricebookResource;
use App\Imports\PricebookImport;
use App\Models\Pricebook;
use App\Models\ProductPricebook;
use Illuminate\Support\Facades\DB;
use Validator;
use Excel;

use function PHPUnit\Framework\isType;

class PricebookController extends Controller
{
    public function index(Request $request)
    {
        if (auth()->user()->hasPermission('Pricebook')) {
            try {
                $whereConditions = [
                    ['is_delete', '=', 0],
                    ['is_active', '=', 1],
                ];

                if (!empty(request('name'))) {
                    array_push($whereConditions, ['name', 'like', '%' . trim(request('name')) . '%']);
                }

                if (!empty($request->get('dropdown'))) {
                    $pricebookList = Pricebook::where($whereConditions)->orderBy('name', 'ASC')->get();
                } else {
                    $pricebookList = Pricebook::where($whereConditions)->orderBy('name', 'ASC')->paginate(config('app.row_per_page'));
                }
                return new PricebookResource($pricebookList);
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
        if (auth()->user()->hasPermission('Pricebook Add')) {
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

                $Pricebook = new Pricebook();
                $Pricebook->name = request('name');
                $Pricebook->special_price = request('special_price');
                $Pricebook->special_price_start = request('special_price_start');
                $Pricebook->special_price_end = request('special_price_end');
                $Pricebook->vendor_only = request('vendor_only');
                $Pricebook->description = request('description');
                $Pricebook->is_active = 1;
                $Pricebook->is_delete = 0;
                $Pricebook->save();

                DB::commit();

                return response()->json([
                    'success' => true,
                    'pricebook' => $Pricebook,
                    'message' => "Pricebook Created"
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
        if (auth()->user()->hasPermission('Pricebook')) {
            try {
                $whereConditions = [
                    ['is_delete', '=', 0],
                    ['id', '=', $id]
                ];
                $Pricebook = Pricebook::where($whereConditions)->first();
                $productsList = ProductPricebook::where('product_pricebook.pricebook_id',$id)->get();
                return response()->json([
                    'success' => true,
                    'pricebook' => $Pricebook,
                    'productsList' => $productsList,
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
        if (auth()->user()->hasPermission('Pricebook Edit')) {
            try {
                DB::beginTransaction();
                //validation rule
                $rules = [
                    'name' => 'required',
                ];
                $whereConditions = [
                    ['is_delete', '=', 0],
                    ['id', '=', $id]
                ];

                $validator = Validator::make($request->all(), $rules);
                if ($validator->fails()) {
                    return response()->json($validator->errors(), 400);
                }

                $Pricebook = Pricebook::where($whereConditions)->first();
                $Pricebook->name = request('name');
                $Pricebook->special_price = request('special_price');
                $Pricebook->special_price_start = request('special_price_start');
                $Pricebook->special_price_end = request('special_price_end');
                $Pricebook->vendor_only = request('vendor_only');
                $Pricebook->description = request('description');
                $Pricebook->is_delete = 0;
                $Pricebook->is_active = 1;
                $Pricebook->update();

                DB::commit();

                return response()->json([
                    'success' => true,
                    'pricebook' => $Pricebook,
                    'message' => "Pricebook updated"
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

    public function storeProducts(Request $request, $id){
        if (auth()->user()->hasPermission('Pricebook Edit')) {
            try {
                DB::beginTransaction();

                $products = $request->input();

                ProductPricebook::where([['pricebook_id', '=', $id]])->delete();
                for($i = 0; $i < sizeof($products); $i++){
                    $productPricebook = new ProductPricebook();
                    $productPricebook->pricebook_id = $id;
                    $productPricebook->product_id = $products[$i]['item_id'];
                    $productPricebook->unit_cost = $products[$i]['unit_cost'];
                    $productPricebook->listprice = $products[$i]['list_price'];
                    $productPricebook->save();
                }

                DB::commit();

                return response()->json([
                    'success' => true,
                    'message' => "Pricebook updated"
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

    public function destroy($id)
    {
        if (auth()->user()->hasPermission('Pricebook Delete')) {
            try {
                DB::beginTransaction();
                $whereConditions = [
                    ['is_delete', '=', 0],
                    ['id', '=', $id]
                ];
                $Pricebook = Pricebook::where($whereConditions)->first();
                $Pricebook->is_delete = 1;
                $Pricebook->update();

                DB::commit();

                return response()->json([
                    'success' => true,
                    'message' => "Pricebook Deleted"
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
        if (auth()->user()->hasPermission('Pricebook Import')) {
            $file = $request->file('case_xls_file');
            $uniqueName = time() . $file->getClientOriginalName();
            try {
                $path = public_path();
                if (!File::isDirectory($path . '/ImportFiles/PricebookImports')) {
                    File::makeDirectory($path . '/ImportFiles/PricebookImports', 0777, true, true);
                }
                Excel::import(new PricebookImport($uniqueName), $request->case_xls_file);
                if ($file) {
                    $file->move(public_path('/ImportFiles/PricebookImports'), $uniqueName);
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
        if (auth()->user()->hasPermission('Pricebook Export')) {
            try {
                return Excel::store(new PricebookExport(
                    $request->input()
                ), 'public/export_excel/PricebookListExport.xlsx');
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
