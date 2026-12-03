<?php

namespace App\Http\Controllers\Api;

use App\Exports\ManufacturerExport;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;
use App\Models\Manufacturer;
use App\Http\Resources\ManufacturerResource;
use App\Imports\ManufacturerImport;
use App\Models\ItemMaster;
use Illuminate\Support\Facades\DB;
use Validator;
use Excel;

class ManufacturerController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if (auth()->user()->hasPermission('Manufacturer')) {
            try {
                $whereConditions = [
                    ['is_delete', '=', 0],
                ];

                if (!empty(request('name'))) {
                    array_push($whereConditions, ['name', 'like', '%' . trim(request('name')) . '%']);
                }
                if (!empty($request->get('dropdown'))) {
                    $manufacturerList = Manufacturer::where($whereConditions)->orderBy('name', 'ASC')->get();
                } else {
                    $manufacturerList = Manufacturer::where($whereConditions)->orderBy('name', 'ASC')->paginate(config('app.row_per_page'));
                }
                return new ManufacturerResource($manufacturerList);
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

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        if (auth()->user()->hasPermission('Add Manufacturer')) {
            try {
                DB::beginTransaction();

                //validation rule
                $rules = [
                    'name' => 'required|max:1000',
                ];
                $validator = Validator::make($request->all(), $rules);
                if ($validator->fails()) {
                    return response()->json($validator->errors(), 400);
                }

                $path = public_path();


                $codedImage = request('image_data');
                $image = base64_decode($codedImage);
                $name = request('image_name');
                $uniqueName = time() . $name;
                if (!File::isDirectory($path . '/ManufacturerImages')) {
                    File::makeDirectory($path . '/ManufacturerImages/', 0777, true, true);
                }
                if ($image) {
                    file_put_contents($path . '/ManufacturerImages/' . $uniqueName, $image);
                }
                $manufacturer = new Manufacturer();
                $manufacturer->name = request('name');
                $manufacturer->description = request('description');
                $manufacturer->url = request('url');
                if ($image) {
                    $manufacturer->image_name = $uniqueName;
                }
                if (file_exists($path . '/ManufacturerImages/' . $name) && !$image && $name) {
                    $file = $path . '/ManufacturerImages/' . $name;
                    $newFile = $path . '/ManufacturerImages/' . $uniqueName;
                    if (copy($file, $newFile)) {
                        $manufacturer->image_name = $uniqueName;
                    }
                }
                $manufacturer->SEO_title = request('SEO_title');
                $manufacturer->SEO_description = request('SEO_description');
                $manufacturer->SEO_keywords = request('SEO_keywords');
                $manufacturer->is_delete = 0;
                $manufacturer->save();

                DB::commit();

                return response()->json([
                    'success' => true,
                    'manufacturer' => $manufacturer,
                    'message' => "Manufacturer Created"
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

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        if (auth()->user()->hasPermission('Manufacturer')) {
            try {
                $whereConditions = [
                    ['is_delete', '=', 0],
                    ['id', '=', $id]
                ];
                $manufacturer = Manufacturer::where($whereConditions)->first();
                return response()->json([
                    'success' => true,
                    'manufacturer' => $manufacturer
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

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        if (auth()->user()->hasPermission('Edit Manufacturer')) {
            try {
                DB::beginTransaction();
                //validation rule
                $rules = [
                    'name' => 'required|max:1000',
                ];
                $whereConditions = [
                    ['is_delete', '=', 0],
                    ['id', '=', $id]
                ];

                $validator = Validator::make($request->all(), $rules);
                if ($validator->fails()) {
                    return response()->json($validator->errors(), 400);
                }

                $path = public_path();

                $codedImage = request('image_data');         // Code for converting the image file
                $image = base64_decode($codedImage, $strict = true);
                if ($image) {
                    $name = request('image_name');
                    $uniqueName = time() . $name;
                    if (!File::isDirectory($path . '/ManufacturerImages')) {
                        File::makeDirectory($path . '/ManufacturerImages/', 0777, true, true);
                    }
                    file_put_contents($path . '/ManufacturerImages/' . $uniqueName, $image);
                }

                $manufacturer = Manufacturer::where($whereConditions)->first();
                $manufacturer->name = request('name');
                $manufacturer->description = request('description');
                $manufacturer->url = request('url');
                $delete = request('deleteImage');
                if ($delete) {
                    $oldImage = $manufacturer->image_name;
                    if ($oldImage) {
                        if (file_exists($path . '/ManufacturerImages/' . $oldImage)) {
                            unlink($path . '/ManufacturerImages/' . $oldImage);
                        }
                    }
                    $manufacturer->image_name = null;
                }
                if ($image) {
                    $oldImage = $manufacturer->image_name;
                    if ($oldImage) {
                        if (file_exists($path . '/ManufacturerImages/' . $oldImage)) {
                            unlink($path . '/ManufacturerImages/' . $oldImage);
                        }
                    }
                    $manufacturer->image_name = $uniqueName;
                }
                $manufacturer->SEO_title = request('SEO_title');
                $manufacturer->SEO_description = request('SEO_description');
                $manufacturer->SEO_keywords = request('SEO_keywords');
                $manufacturer->is_delete = 0;
                $manufacturer->update();

                DB::commit();

                return response()->json([
                    'success' => true,
                    'manufacturer' => $manufacturer,
                    'message' => "Manufacturer updated"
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

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function manufacturerUsed($id)
    {
        if (auth()->user()->hasPermission('Manufacturer')) {
            try {
                $item = ItemMaster::where('manufacturer', '=', $id)->first();
                if (!$item) {
                    $manufacturer = false;
                } else {
                    $manufacturer = true;
                }
                return response()->json([
                    'success' => true,
                    'manufacturer' => $manufacturer,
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
        if (auth()->user()->hasPermission('Delete Manufacturer')) {
            try {
                DB::beginTransaction();
                $whereConditions = [
                    ['is_delete', '=', 0],
                    ['id', '=', $id]
                ];
                $manufacturer = Manufacturer::where($whereConditions)->first();
                $manufacturer->is_delete = 1;
                $manufacturer->update();

                DB::commit();

                return response()->json([
                    'success' => true,
                    'message' => "Manufacturer Deleted"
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

    public function importManufacturer(Request $request)
    {
        if (auth()->user()->hasPermission('Import Manufacturer')) {
            $file = $request->file('case_xls_file');
            $uniqueName = time() . $file->getClientOriginalName();
            try {
                $path = public_path();
                if (!File::isDirectory($path . '/ImportFiles/ManufacturerImports')) {
                    File::makeDirectory($path . '/ImportFiles/ManufacturerImports', 0777, true, true);
                }
                Excel::import(new ManufacturerImport($uniqueName), $request->case_xls_file);
                if ($file) {
                    $file->move(public_path('/ImportFiles/ManufacturerImports'), $uniqueName);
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
        if (auth()->user()->hasPermission('Export Manufacturers')) {
            try {
                return Excel::store(new ManufacturerExport(
                    $request->input()
                ), 'public/export_excel/ManufacturerListExport.xlsx');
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
