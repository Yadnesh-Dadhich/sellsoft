<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;
use App\Http\Resources\ItemMasterResource;
use App\Models\ItemMaster;
use Validator;
use Excel;
use App\Exports\ItemExport;
use App\Http\Resources\ItemsDropdownResource;
use App\Http\Resources\MatrixItemsResource;
use App\Http\Resources\PricebookItemsResource;
use App\Http\Resources\StockLocationResource;
use App\Imports\ProductsImport;
use App\Models\InventoryHistory;
use App\Models\KitItems;
use App\Models\MatrixItem;
use App\Models\ProductPricebook;
use App\Models\ProductStockLocation;
use App\Models\SalesOrderItem;
use App\Models\Setting;
use App\Models\StockLocation;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ItemMasterController extends Controller
{
    public function combinations($arrays, $i = 0)
    {
        if (!isset($arrays[$i])) {
            return array();
        }
        if ($i == count($arrays) - 1) {
            return $arrays[$i];
        }

        // get combinations from subsequent arrays
        $tmp = $this->combinations($arrays, $i + 1);

        $result = array();

        // concat each array from tmp with each element from $arrays[$i]
        foreach ($arrays[$i] as $v) {
            foreach ($tmp as $t) {
                $result[] = is_array($t) ?
                    array_merge(array($v), $t) :
                    array($v, $t);
            }
        }
        return $result;
    }
    public function getAllItems(Request $request)
    {
        if (auth()->user()->hasPermission('Item Master')) {
            try {
                $whereConditions = [['is_deleted', '=', 0]];
                if (!empty($request->get('item_code'))) {
                    array_push($whereConditions, ['item_masters.item_code', 'like', '%' . $request->get('item_code') . '%']);
                }
                if (!empty($request->get('item_name'))) {
                    array_push($whereConditions, ['item_masters.item_name', 'like', '%' . $request->get('item_name') . '%']);
                }
                if (!empty($request->get('item_type'))) {
                    array_push($whereConditions, ['item_masters.product_type', '=', $request->get('item_type')]);
                }
                if (!empty($request->get('dropdown'))) {
                    $items = DB::table('item_masters')
                        ->where($whereConditions)->orderBy('item_name', 'ASC')
                        ->get();
                } else {
                    $items = DB::table('item_masters')
                        ->where($whereConditions)->orderBy('item_name', 'ASC')
                        ->paginate(config('app.row_per_page'));
                }

                return new ItemMasterResource($items);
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
    public function store(Request $request)
    {
        if (auth()->user()->hasPermission('Add Item')) {
            try {
                DB::beginTransaction();
                //validation rule
                $settings = Setting::first();
                $rules = [
                    'item_name' => 'required',
                    'unit_cost' => 'required',
                ];
                if (!$settings->auto_generate_product_code) {
                    $rules['item_code'] = 'required';
                }
                $validator = Validator::make($request->all(), $rules);
                if ($validator->fails()) {
                    return response()->json($validator->errors(), 400);
                }

                if (request('product_type') == 'matrix') {
                    if (!request('matrix_details')) {
                        return response()->json([
                            'matrix_details' => 'Please Select Matrix Details'
                        ], 400);
                    } else {
                        $emptyArray = true;
                        $matrixItemsArray = request('matrix_details');
                        foreach ($matrixItemsArray as $key => $value) {
                            if ($matrixItemsArray[$key]) {
                                $emptyArray = false;
                            }
                        }
                        if ($emptyArray) {
                            return response()->json([
                                'matrix_details' => 'Please Select Matrix Details'
                            ], 400);
                        }
                    }
                }
                $path = public_path();

                $codedImage = request('image_data');
                $image = base64_decode($codedImage, $strict = true);
                $name = request('product_image');
                $uniqueName = time() . $name;
                if (!File::isDirectory($path . '/ProductImages')) {
                    File::makeDirectory($path . '/ProductImages/', 0777, true, true);
                }
                if ($image) {
                    file_put_contents($path . '/ProductImages/' . $uniqueName, $image);
                }

                $item = new ItemMaster();

                if ($settings->auto_generate_product_code) {
                    $item->item_code = $settings->product_code;
                    $settings->product_code = $settings->product_code + 1;
                    $settings->save();
                } else {
                    $item->item_code = request('item_code');
                }

                if ($settings->auto_generate_barcode) {
                    $item->barcode = $settings->product_barcode;
                    $settings->product_barcode = $settings->product_barcode + 1;
                    $settings->save();
                } else {
                    $item->barcode = request('barcode');
                }

                $item->item_name = request('item_name');
                $item->sales_start_date = request('sales_start_date');
                $item->sales_end_date = request('sales_end_date');
                $item->support_start_date = request('support_start_date');
                $item->support_expiry_date = request('support_expiry_date');
                $item->contact_name = request('contact_name');
                $item->website = request('website');
                $item->manufacturer = request('manufacturer');
                $item->part_no = request('part_no');
                $item->hsn_no = request('hsn_no');
                $item->vendor = request('vendor');
                $item->product_type = request('product_type');
                if ($item->product_type == 'matrix') {
                    $userMatrixArr = request('matrix_details');
                    $matrixDetails = [];
                    foreach ($userMatrixArr as $key => $value) {
                        if ($userMatrixArr[$key]) {
                            $matrixDetails[$key] = $userMatrixArr[$key];
                        }
                    }
                    $item->matrix_details = json_encode($matrixDetails);
                }
                $item->unit_cost = request('unit_cost');
                $item->cgst_percent = request('cgst_percent');
                $item->sgst_percent = request('sgst_percent');
                $item->usage_unit = request('usage_unit');
                $item->qty_unit = request('qty_unit');
                $item->ASIN = request('ASIN');
                $item->FNSKU = request('FNSKU');
                $item->volume = request('volume');
                $item->length = request('length');
                $item->width = request('width');
                $item->height = request('height');
                $item->weight_minor = request('weight_minor');
                $item->weight_major = request('weight_major');
                $item->shipping_cost = request('shipping_cost');
                if ($image) {
                    $item->product_image = $uniqueName;
                }
                if (file_exists($path . '/ProductImages/' . $name) && !$image && $name) {
                    $file = $path . '/ProductImages/' . $name;
                    $newFile = $path . '/ProductImages/' . $uniqueName;
                    if (copy($file, $newFile)) {
                        $item->product_image = $uniqueName;
                    }
                }
                $item->product_description = request('product_description');
                $item->SEO_description = request('SEO_description');
                $item->SEO_keywords = request('SEO_keywords');
                $item->SEO_title = request('SEO_title');
                $item->is_deleted = 0;
                $itemSave = $item->save();
                if ($itemSave && $item->product_type == 'kit' || $item->product_type == 'assembly-product' && sizeof(request('subItems'))) {
                    $subItems = request('subItems');
                    if ($subItems) {
                        for ($i = 0; $i < sizeof($subItems); $i++) {
                            $kitItem = new KitItems();
                            $kitItem->product_id = $item->id;
                            $kitItem->sub_product_id = $subItems[$i]['item_id'];
                            $kitItem->quantity = $subItems[$i]['order_qty'];
                            $kitItem->type = $item->product_type;
                            $kitItem->save();
                        }
                    } else {
                        return response()->json([
                            'subItems' => "Select Valid Items"
                        ], 400);
                    }
                }
                if ($itemSave) {
                    if (sizeof($request->selectedCategory)) {
                        $cat = $request->selectedCategory;
                        $data = [];
                        $date = date('Y-m-d H:i:s');
                        for ($i = 0; $i < count($cat); $i++) {
                            array_push($data, ['product_id' => $item->id, 'category_id' => $cat[$i], 'created_at' => $date, 'updated_at' => $date]);
                        }
                        DB::table('product_category')->insert($data);
                    }
                }

                if ($itemSave) {
                    $stockLocations = StockLocation::where('is_delete', '=', 0)->pluck('id');
                    for ($i = 0; $i < sizeof($stockLocations); $i++) {
                        $productStockLocation = ProductStockLocation::where(
                            [
                                ['product_id', '=', $item->id],
                                ['location_id', '=', $stockLocations[$i]]
                            ]
                        )->first();
                        if (!$productStockLocation) {
                            $newProductStockLocation = new ProductStockLocation();
                            $newProductStockLocation->product_id = $item->id;
                            $newProductStockLocation->location_id = $stockLocations[$i];
                            $newProductStockLocation->qty_in_stock = 0;
                            $newProductStockLocation->re_order_level = 0;
                            $newProductStockLocation->preferred_stock_level = 0;
                            $newProductStockLocation->save();
                        }

                        if ($item->product_type == 'matrix') {
                            //MatrixItem
                            $arrays = [];
                            $matrixItems = request('matrix_details');
                            $keys = array_keys($matrixItems);
                            for ($arrIndex = 0; $arrIndex < sizeof($keys); $arrIndex++) {
                                if ($matrixItems[$keys[$arrIndex]]) {
                                    array_push($arrays, $matrixItems[$keys[$arrIndex]]);
                                }
                            }
                            $combinations = $this->combinations($arrays);

                            for ($ci = 0; $ci < sizeof($combinations); $ci++) {
                                $matrixNameString = '';
                                if (is_array($combinations[$ci]) && $combinations[$ci]) {
                                    for ($index = 0; $index < sizeof($combinations[$ci]); $index++) {
                                        $matrixNameString = $matrixNameString ? $matrixNameString . ':' . $combinations[$ci][$index] : $combinations[$ci][$index];
                                    }
                                } else if (is_string($combinations[$ci])) {
                                    $matrixNameString = $combinations[$ci];
                                }

                                $matrixItem = new MatrixItem();
                                $matrixItem->parent_item_id = $item->id;
                                if ($settings->auto_generate_product_code) {
                                    $matrixItem->matrix_sku_code = $settings->product_code;
                                    $settings->product_code = $settings->product_code + 1;
                                    $settings->save();
                                }
                                $matrixItem->matrix_name = $matrixNameString;
                                if ($settings->auto_generate_barcode) {
                                    $matrixItem->barcode = $settings->product_barcode;
                                    $settings->product_barcode = $settings->product_barcode + 1;
                                    $settings->save();
                                }
                                $matrixItem->location = $stockLocations[$i];
                                $matrixItem->quantity = 0;
                                $matrixItem->re_order_level = 0;
                                $matrixItem->preferred_stock_level = 0;
                                $matrixItem->unit_cost = 0;
                                $matrixItem->save();
                            }
                        }
                    }
                }

                DB::commit();

                return response()->json([
                    'success' => true,
                    'item' => $item,
                    'message' => "Item Created"
                ], 201);
            } catch (\Exception $e) {
                DB::rollback();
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
    public function show($id)
    {
        if (auth()->user()->hasPermission('Item Master')) {
            try {
                $whereConditions = [
                    ['is_deleted', '=', 0],
                    ['id', '=', $id]
                ];
                $category = DB::table('product_category')->select('category_id')->where('product_id', '=', $id)->pluck('category_id');
                $item = ItemMaster::where($whereConditions)->first();
                $subItems = KitItems::where('product_id', '=', $id)->get();
                $item['matrix_details'] = json_decode($item['matrix_details']);
                return response()->json([
                    'success' => true,
                    'data' => $item,
                    'category' => $category,
                    'subItems' => $subItems,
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
    public function update(Request $request, $id)
    {
        if (auth()->user()->hasPermission('Edit Item')) {
            try {
                DB::beginTransaction();
                //validation rule
                $settings = Setting::first();
                $rules = [
                    'item_name' => 'required',
                    'unit_cost' => 'required',
                ];
                if (!$settings->auto_generate_product_code) {
                    $rules['item_code'] = 'required';
                }
                $validator = Validator::make($request->all(), $rules);
                if ($validator->fails()) {
                    return response()->json($validator->errors(), 400);
                }
                $whereConditions = [
                    ['is_deleted', '=', 0],
                    ['id', '=', $id]
                ];

                // Matrix details validation enable when storing matrix items through item edit page
                // if (request('product_type') == 'matrix') {
                //     if (!request('matrix_details')) {
                //         return response()->json([
                //             'matrix_details' => 'Please Select Matrix Details'
                //         ], 400);
                //     } else {
                //         $emptyArray = true;
                //         $matrixItemsArray = request('matrix_details');
                //         foreach ($matrixItemsArray as $key => $value) {
                //             if ($matrixItemsArray[$key]) {
                //                 $emptyArray = false;
                //             }
                //         }
                //         if ($emptyArray) {
                //             return response()->json([
                //                 'matrix_details' => 'Please Select Matrix Details'
                //             ], 400);
                //         }
                //     }
                // }

                $path = public_path();

                $codedImage = request('image_data');
                $image = base64_decode($codedImage, $strict = true);
                $name = request('product_image');
                $uniqueName = time() . $name;
                if (!File::isDirectory($path . '/ProductImages')) {
                    File::makeDirectory($path . '/ProductImages/', 0777, true, true);
                }
                if ($image) {
                    file_put_contents($path . '/ProductImages/' . $uniqueName, $image);
                }
                $item = ItemMaster::where($whereConditions)->first();

                if ($settings->auto_generate_product_code && !request('item_code')) {
                    $item->item_code = $settings->product_code;
                    $settings->product_code = $settings->product_code + 1;
                    $settings->save();
                } else {
                    $item->item_code = request('item_code');
                }
                if ($settings->auto_generate_barcode && !request('barcode')) {
                    $item->barcode = $settings->product_barcode;
                    $settings->product_barcode = $settings->product_barcode + 1;
                    $settings->save();
                } else {
                    $item->barcode = request('barcode');
                }

                $item->item_name = request('item_name');
                $item->sales_start_date = request('sales_start_date');
                $item->sales_end_date = request('sales_end_date');
                $item->support_start_date = request('support_start_date');
                $item->support_expiry_date = request('support_expiry_date');
                $item->contact_name = request('contact_name');
                $item->website = request('website');
                $item->manufacturer = request('manufacturer');
                $item->part_no = request('part_no');
                $item->hsn_no = request('hsn_no');
                $item->vendor = request('vendor');
                // $item->product_type = request('product_type');
                // if ($item->product_type == 'matrix') {
                //     $item->matrix_details = json_encode(request('matrix_details'));
                // }
                $item->unit_cost = request('unit_cost');
                $item->cgst_percent = request('cgst_percent');
                $item->sgst_percent = request('sgst_percent');
                $item->usage_unit = request('usage_unit');
                $item->qty_unit = request('qty_unit');
                $item->ASIN = request('ASIN');
                $item->FNSKU = request('FNSKU');
                $item->volume = request('volume');
                $item->length = request('length');
                $item->width = request('width');
                $item->height = request('height');
                $item->weight_minor = request('weight_minor');
                $item->weight_major = request('weight_major');
                $item->shipping_cost = request('shipping_cost');
                $delete = request('deleteImage');
                if ($delete) {
                    $oldImage = $item->product_image;
                    if ($oldImage) {
                        if (file_exists($path . '/ProductImages/' . $oldImage)) {
                            unlink($path . '/ProductImages/' . $oldImage);
                        }
                    }
                    $item->product_image = null;
                }
                if ($image) {
                    $oldImage = $item->product_image;
                    if ($oldImage) {
                        if (file_exists($path . '/ProductImages/' . $oldImage)) {
                            unlink($path . '/ProductImages/' . $oldImage);
                        }
                    }
                    $item->product_image = $uniqueName;
                }
                $item->product_description = request('product_description');
                $item->SEO_description = request('SEO_description');
                $item->SEO_keywords = request('SEO_keywords');
                $item->SEO_title = request('SEO_title');
                $item->is_deleted = 0;
                $item->update();
                if ($item->product_type == 'kit' || $item->product_type == 'assembly-product' && sizeof(request('subItems'))) {
                    $subItems = request('subItems');
                    if ($subItems) {
                        KitItems::where('product_id', '=', $item->id)->delete();
                        for ($i = 0; $i < sizeof($subItems); $i++) {
                            $kitItem = new KitItems();
                            $kitItem->product_id = $item->id;
                            $kitItem->sub_product_id = $subItems[$i]['item_id'];
                            $kitItem->quantity = $subItems[$i]['order_qty'];
                            $kitItem->type = $item->product_type;
                            $kitItem->save();
                        }
                    } else {
                        return response()->json([
                            'subItems' => "Select Valid Items"
                        ], 400);
                    }
                }
                if (sizeof($request->selectedCategory)) {
                    $cat = $request->selectedCategory;
                    $data = [];
                    DB::table('product_category')->where('product_id', '=', $id)->delete();
                    $date = date('Y-m-d H:i:s');
                    for ($i = 0; $i < count($cat); $i++) {
                        array_push($data, ['product_id' => $item->id, 'category_id' => $cat[$i], 'updated_at' => $date, 'updated_at' => $date]);
                    }
                    DB::table('product_category')->insert($data);
                }

                if ($item->id) {
                    $stockLocations = StockLocation::where('is_delete', '=', 0)->pluck('id');
                    // MatrixItem::where('parent_item_id', '=', $item->id)->delete();
                    for ($i = 0; $i < sizeof($stockLocations); $i++) {
                        $productStockLocation = ProductStockLocation::where(
                            [
                                ['product_id', '=', $item->id],
                                ['location_id', '=', $stockLocations[$i]]
                            ]
                        )->first();
                        if (!$productStockLocation) {
                            $newProductStockLocation = new ProductStockLocation();
                            $newProductStockLocation->product_id = $item->id;
                            $newProductStockLocation->location_id = $stockLocations[$i];
                            $newProductStockLocation->qty_in_stock = 0;
                            $newProductStockLocation->re_order_level = 0;
                            $newProductStockLocation->preferred_stock_level = 0;
                            $newProductStockLocation->save();
                        }

                        // Enable when need to record matrix items from edit item page

                        // if ($item->product_type == 'matrix') {
                        //     //MatrixItem
                        //     $arrays = [];
                        //     $matrixItems = request('matrix_details');
                        //     $keys = array_keys($matrixItems);
                        //     for ($arrIndex = 0; $arrIndex < sizeof($keys); $arrIndex++) {
                        //         array_push($arrays, $matrixItems[$keys[$arrIndex]]);
                        //     }
                        //     $combinations = $this->combinations($arrays);
                        //     for ($ci = 0; $ci < sizeof($combinations); $ci++) {
                        //         $matrixNameString = '';
                        //         for ($index = 0; $index < sizeof($combinations[$ci]); $index++) {
                        //             $matrixNameString = $matrixNameString ? $matrixNameString . ':' . $combinations[$ci][$index] : $combinations[$ci][$index];
                        //         }

                        //         $matrixItem = new MatrixItem();
                        //         $matrixItem->parent_item_id = $item->id;
                        //         if ($settings->auto_generate_product_code) {
                        //             $matrixItem->matrix_sku_code = $settings->product_code;
                        //             $settings->product_code = $settings->product_code + 1;
                        //             $settings->save();
                        //         }
                        //         $matrixItem->matrix_name = $matrixNameString;
                        //         if ($settings->auto_generate_barcode) {
                        //             $matrixItem->barcode = $settings->product_barcode;
                        //             $settings->product_barcode = $settings->product_barcode + 1;
                        //             $settings->save();
                        //         }
                        //         $matrixItem->location = $stockLocations[$i];
                        //         $matrixItem->quantity = 0;
                        //         $matrixItem->re_order_level = 0;
                        //         $matrixItem->preferred_stock_level = 0;
                        //         $matrixItem->unit_cost = 0;
                        //         $matrixItem->save();
                        //     }
                        // }
                    }
                }

                DB::commit();

                return response()->json([
                    'success' => true,
                    'message' => "Item Updated"
                ], 200);
            } catch (\Exception $e) {
                DB::rollback();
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

    public function itemUsed($id)
    {
        if (auth()->user()->hasPermission('Item Master')) {
            try {
                $salesOrder = SalesOrderItem::where('item_id', '=', $id)->first();
                if (!$salesOrder) {
                    $item = false;
                } else {
                    $item = true;
                }
                return response()->json([
                    'success' => true,
                    'item' => $item,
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

    public function destroy($id)
    {
        if (auth()->user()->hasPermission('Delete Item')) {
            try {
                DB::beginTransaction();
                $whereConditions = [
                    ['is_deleted', '=', 0],
                    ['id', '=', $id]
                ];
                $item = ItemMaster::where($whereConditions)->first();
                $item->is_deleted = 1;
                $item->update();

                DB::commit();

                return response()->json([
                    'success' => true,
                    'message' => "item Deleted successfully."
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
    public function export(Request $request)
    {
        if (auth()->user()->hasPermission('Export Item')) {
            try {
                return Excel::store(new ItemExport(
                    $request->input()
                ), 'public/export_excel/ItemListExport.xlsx');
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

    public function importProducts(Request $request)
    {
        if (auth()->user()->hasPermission('Import Item')) {
            // $import_filename = $request->file('case_xls_file')->getClientOriginalName();
            $file = $request->file('case_xls_file');
            $uniqueName = time() . $file->getClientOriginalName();
            try {
                $path = public_path();
                if (!File::isDirectory($path . '/ImportFiles/ProductImports')) {
                    File::makeDirectory($path . '/ImportFiles/ProductImports', 0777, true, true);
                }
                Excel::import(new ProductsImport($uniqueName), $request->case_xls_file);
                if ($file) {
                    // $file=$request->file('case_xls_file');
                    $file->move(public_path('/ImportFiles/ProductImports'), $uniqueName);
                    // $file->storeAs($path,$uniqueName);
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

    public function allItems()
    {
        if (auth()->user()->hasPermission('Item Master')) {
            try {

                if(request('pricebook') != null && request('pricebook')){
                    $items = DB::table('item_masters')->where('item_masters.is_deleted', '=',0)
                    ->leftJoin('product_stock_locations', 'item_masters.id', '=', 'product_stock_locations.product_id')
                    ->select('item_masters.id as id', 'item_masters.item_name', 'item_masters.item_code', DB::raw('SUM(product_stock_locations.qty_in_stock) as total_qty'), 'item_masters.unit_cost')
                    ->groupBy('item_masters.id')
                    ->get();

                    return new PricebookItemsResource($items);
                }else if(request('pid') != null && request('pid')){
                    $items = ItemMaster::query()->where('is_deleted', '=', 0)->get();
                    for($i=0; $i< sizeof($items); $i++){
                        $productPricebook = ProductPricebook::where([['pricebook_id', '=', request('pid')],['product_id', '=', $items[$i]['id']]])
                        ->select('listprice')->first();
                        if($productPricebook){
                            $items[$i]['unit_cost'] = $productPricebook->listprice;
                        }
                    }
                    return new ItemsDropdownResource($items);
                }else{
                    $items = ItemMaster::where('is_deleted', '=', 0)->get();
                    return new ItemsDropdownResource($items);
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

    public function itemLocationsList(Request $request, $id)
    {
        if (auth()->user()->hasPermission('Item Master') && auth()->user()->hasPermission('stock location')) {
            try {
                DB::beginTransaction();
                $locations = [];
                $stockLocations = StockLocation::where('is_delete', '=', 0)->orderBy('location_code', 'ASC')->get();
                for ($i = 0; $i < sizeof($stockLocations); $i++) {
                    $location = ProductStockLocation::where([['product_id', '=', $id], ['location_id', '=', $stockLocations[$i]->id]])->first();

                    if (!$location) {
                        $location = new ProductStockLocation();
                        $location->product_id = $id;
                        $location->location_id = $stockLocations[$i]->id;
                        $location->qty_in_stock = 0;
                        $location->re_order_level = 0;
                        $location->preferred_stock_level = 0;
                        $location->save();
                    }

                    array_push($locations, $location->id);
                }

                $locationsList = ProductStockLocation::leftjoin('stock_locations as l', 'l.id', '=', 'product_stock_locations.location_id')
                    ->whereIn('product_stock_locations.id', $locations)->select('product_stock_locations.*', 'l.location_code')->orderBy('l.location_code', 'ASC')->paginate(config('app.row_per_page'));

                DB::commit();
                return new StockLocationResource($locationsList);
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

                $location = ProductStockLocation::where($whereConditions)->leftjoin('stock_locations as l', 'l.id', '=', 'product_stock_locations.location_id')
                    ->leftjoin('item_masters as item', 'item.id', '=', 'product_stock_locations.product_id')->select('product_stock_locations.*', 'l.location_code as location_name', 'item.item_name as product_name')->first();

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

    public function itemLocationUpdate(Request $request, $id)
    {
        if (auth()->user()->hasPermission('Item Master') && auth()->user()->hasPermission('stock location')) {
            try {
                DB::beginTransaction();
                //validation rule
                $rules = [
                    'qty_in_stock' => 'numeric',
                    're_order_level' => 'numeric',
                    'preferred_stock_level' => 'numeric',
                ];
                $whereConditions = [
                    ['product_stock_locations.id', '=', $id]
                ];

                $validator = Validator::make($request->all(), $rules);
                if ($validator->fails()) {
                    return response()->json($validator->errors(), 400);
                }

                $location = ProductStockLocation::where($whereConditions)->leftjoin('stock_locations as l', 'l.id', '=', 'product_stock_locations.location_id')
                    ->leftjoin('item_masters as item', 'item.id', '=', 'product_stock_locations.product_id')
                    ->select('product_stock_locations.*', 'l.location_code as location_name', 'item.item_name as product_name', 'item.unit_cost as item_price')->first();

                $oldQuantity = $location->qty_in_stock;
                $location->qty_in_stock = request('qty_in_stock');
                $location->re_order_level = request('re_order_level');
                $location->preferred_stock_level = request('preferred_stock_level');

                if ($location->update() && $oldQuantity != $location->qty_in_stock) {

                    $inventoryHistory = new InventoryHistory();
                    $inventoryHistory->product_id = $location->product_id;
                    $inventoryHistory->location_id = $location->location_id;
                    $inventoryHistory->order_qty = $location->qty_in_stock;
                    $inventoryHistory->location_qty = $oldQuantity;
                    $inventoryHistory->total_qty = $location->qty_in_stock;
                    $inventoryHistory->unitcost = $location->item_price;
                    $inventoryHistory->userid = auth()->user()->id;
                    if(isset($request->location) && $request->location){
                        $inventoryHistory->record_source = 'stock_location';
                    }else{
                        $inventoryHistory->record_source = 'item_master';
                    }
                    $inventoryHistory->addedondate = date("Y-m-d");
                    $inventoryHistory->save();
                    $inventoryHistory->notes = "Inventory For Location: " . $location->location_name . " And Item: " . $location->product_name . " Updated And Quantity Is Changed From: " . $oldQuantity . " To " . $location->qty_in_stock;
                    $inventoryHistory->save();
                }

                DB::commit();

                return response()->json([
                    'success' => true,
                    'message' => "Loction updated"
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

    public function itemMatrixList(Request $request, $id)
    {
        if (auth()->user()->hasPermission('Item Master') && auth()->user()->hasPermission('Matrix Items')) {
            try {
                DB::beginTransaction();
                $matrixItems = MatrixItem::where([['matrix_items.is_delete', '=', 0], ['matrix_items.parent_item_id', '=', $id]])
                    ->leftjoin('stock_locations', 'matrix_items.location', '=', 'stock_locations.id')
                    ->orderBy('matrix_items.id', 'DESC')->select('matrix_items.*', 'location_code as location_name')
                    ->paginate(config('app.row_per_page'));

                DB::commit();
                return new MatrixItemsResource($matrixItems);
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
    public function getMatrixItem($id)
    {
        if (auth()->user()->hasPermission('Item Master') && auth()->user()->hasPermission('Matrix Items')) {
            try {
                $whereConditions = [
                    ['matrix_items.id', '=', $id],
                ];

                $matrixItem = MatrixItem::where($whereConditions)->leftjoin('stock_locations as l', 'l.id', '=', 'matrix_items.location')
                    ->select('matrix_items.*', 'l.location_code as location_name')->first();

                return response()->json([
                    'success' => true,
                    'matrixItem' => $matrixItem,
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
    public function matrixItemUpdate(Request $request, $id)
    {
        if (auth()->user()->hasPermission('Matrix Items Edit')) {
            try {
                DB::beginTransaction();
                //validation rule

                $whereConditions = [
                    ['matrix_items.id', '=', $id]
                ];

                $matrixItem = MatrixItem::where($whereConditions)->leftjoin('stock_locations as l', 'l.id', '=', 'matrix_items.location')
                    ->select('matrix_items.*', 'l.location_code as location_name')->first();

                $rules = [
                    'matrix_sku_code' => 'required|unique:matrix_items,matrix_sku_code,' . $matrixItem->id,
                    'location' => 'required',
                    'barcode' => 'required|unique:matrix_items,barcode,' .  $matrixItem->id,
                    'quantity' => 'numeric',
                    're_order_level' => 'numeric',
                    'preferred_stock_level' => 'numeric',
                    'unit_cost' => 'numeric'
                ];

                $validator = Validator::make($request->all(), $rules);
                if ($validator->fails()) {
                    return response()->json($validator->errors(), 400);
                }

                $matrixItem->matrix_sku_code = request('matrix_sku_code');
                $matrixItem->matrix_name = request('matrix_name');
                $matrixItem->barcode = request('barcode');
                $matrixItem->quantity = request('quantity');
                $matrixItem->re_order_level = request('re_order_level');
                $matrixItem->preferred_stock_level = request('preferred_stock_level');
                $matrixItem->unit_cost = request('unit_cost');
                $matrixItem->update();

                DB::commit();

                return response()->json([
                    'success' => true,
                    'message' => "Matrix Item updated"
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
}
