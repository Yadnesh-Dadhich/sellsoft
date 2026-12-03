<?php

namespace App\Http\Controllers\Api;

use App\Exports\CategoryExport;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Config;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Imports\CategoryImport;
use App\Http\Resources\CategoryResource;
use App\Models\ProductCategory;
use Error;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use PhpParser\Node\Stmt\TryCatch;
use Validator;
use Excel;

use function PHPUnit\Framework\fileExists;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if (auth()->user()->hasPermission('Category') || auth()->user()->hasPermission('Deleted Category')) {
            try {
                $whereConditions = [
                    ['is_active', '=', 1],
                ];

                if (!empty(request('name'))) {
                    array_push($whereConditions, ['name', 'like', '%' . trim(request('name')) . '%']);
                }
                if(!empty($request->get('deleted'))){
                    array_push($whereConditions, ['is_delete', '=', 1]);
                }else{
                    array_push($whereConditions, ['is_delete', '=', 0]);
                }
                if (!empty($request->get('dropdown'))) {
                    $categoryList = Category::where($whereConditions)->orderBy('name', 'ASC')->get();
                } else {
                    $categoryList = Category::where($whereConditions)->orderBy('name', 'ASC')->paginate(config('app.row_per_page'));
                }
                return new CategoryResource($categoryList);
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
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        if (auth()->user()->hasPermission('Add Category')) {
            try {
                DB::beginTransaction();
                //validation rule
                $rules = [
                    'name' => 'required|max:1000',
                    'description' => 'required',
                ];
                $validator = Validator::make($request->all(), $rules);
                if ($validator->fails()) {
                    return response()->json($validator->errors(), 400);
                }

                $parentId = request('parentCategoryId');
                $path = public_path();


                $codedImage = request('image_path');
                $image = base64_decode($codedImage);
                $name = request('image_name');
                $uniqueName = time() . $name;
                if (!File::isDirectory($path . '/CategoryImages')) {
                    File::makeDirectory($path . '/CategoryImages/', 0777, true, true);
                }
                if ($image) {
                    file_put_contents($path . '/CategoryImages/' . $uniqueName, $image);
                }

                $category = new Category();
                $category->user_id = auth()->user()->id;
                $category->name = request('name');
                $category->description = request('description');
                if ($image) {
                    $category->image_path = $uniqueName;
                }
                if ($parentId != '') {
                    $category->parent_category_id = $parentId;
                }
                $category->is_active = 1;
                $category->is_delete = 0;
                $category->save();

                DB::commit();

                return response()->json([
                    'success' => true,
                    'category' => $category,
                    'message' => "Category Created"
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
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        if (auth()->user()->hasPermission('Category')) {
            try {
                $whereConditions = [
                    ['is_delete', '=', 0],
                    ['is_active', '=', 1],
                    ['id', '=', $id]
                ];
                $category = Category::where($whereConditions)->first();
                return response()->json([
                    'success' => true,
                    'category' => $category
                ], 200);
            } catch (\Exception $e) {
                return response()->json([
                    'success' => false,
                    'message' => 'Something went wrong, Please try again after sometime or Contact The Support Team.',
                ], 500);
            }
            $category = Category::where('id', $id)->first();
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
        if (auth()->user()->hasPermission('Edit Category')) {
            try {
                DB::beginTransaction();
                //validation rule
                $rules = [
                    'name' => 'required|max:1000',
                    'description' => 'required',
                ];
                $validator = Validator::make($request->all(), $rules);
                if ($validator->fails()) {
                    return response()->json($validator->errors(), 400);
                }
                $whereConditions = [
                    ['is_delete', '=', 0],
                    ['is_active', '=', 1],
                    ['id', '=', $id]
                ];
                $parentId = request('parentCategoryId');
                $path = public_path();

                $codedImage = request('image_path');         // Code for convwrting the image file
                $image = base64_decode($codedImage, $strict = true);
                if ($image) {
                    $name = request('image_name');
                    $uniqueName = time() . $name;
                    if (!File::isDirectory($path . '/CategoryImages')) {
                        File::makeDirectory($path . '/CategoryImages/', 0777, true, true);
                    }
                    file_put_contents($path . '/CategoryImages/' . $uniqueName, $image);
                }
                $category = Category::where($whereConditions)->first();
                $category->name = request('name');
                $category->description = request('description');
                if ($parentId != '') {
                    $category->parent_category_id = $parentId;
                }
                $delete = request('deleteImage');
                if ($delete) {
                    $oldImage = $category->image_path;
                    if ($oldImage) {
                        if (file_exists($path . '/CategoryImages/' . $oldImage)) {
                            unlink($path . '/CategoryImages/' . $oldImage);
                        }
                    }
                    $category->image_path = null;
                }
                if ($image) {
                    $oldImage = $category->image_path;
                    if ($oldImage) {
                        if (file_exists($path . '/CategoryImages/' . $oldImage)) {
                            unlink($path . '/CategoryImages/' . $oldImage);
                        }
                    }
                    $category->image_path = $uniqueName;
                }
                $category->is_active = 1;
                $category->is_delete = 0;
                $category->update();

                DB::commit();

                return response()->json([
                    'success' => true,
                    'message' => "Category Updated"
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
    public function categoryUsed($id)
    {
        if (auth()->user()->hasPermission('Category')) {
            try {
                $item = ProductCategory::where('category_id', '=', $id)->first();
                $cat = Category::where('parent_category_id', '=', $id)->first();
                if (!$item && !$cat) {
                    $category = false;
                } else {
                    $category = true;
                }
                return response()->json([
                    'success' => true,
                    'category' => $category,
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
        if (auth()->user()->hasPermission('Delete Category')) {
            try {
                DB::beginTransaction();
                $whereConditions = [
                    ['is_delete', '=', 0],
                    ['is_active', '=', 1],
                    ['id', '=', $id]
                ];
                $category = Category::where($whereConditions)->first();
                $category->is_active = 0;
                $category->is_delete = 1;
                $category->update();

                DB::commit();

                return response()->json([
                    'success' => true,
                    'message' => "Category Updated"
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

    public function importCategory(Request $request)
    {
        if (auth()->user()->hasPermission('Import Category')) {
            $file = $request->file('case_xls_file');
            $uniqueName = time() . $file->getClientOriginalName();
            try {
                $path = public_path();
                if (!File::isDirectory($path . '/ImportFiles/CategoryImports')) {
                    File::makeDirectory($path . '/ImportFiles/CategoryImports', 0777, true, true);
                }
                Excel::import(new CategoryImport($uniqueName), $request->case_xls_file);
                if ($file) {
                    $file->move(public_path('/ImportFiles/CategoryImports'), $uniqueName);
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
        if (auth()->user()->hasPermission('Export Category')) {
            try {
                return Excel::store(new CategoryExport(
                    $request->input()
                ), 'public/export_excel/CategoryListExport.xlsx');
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

    public function getCategory(Request $request)
    {
        if (auth()->user()->hasPermission('Category')) {
            try {
                $whereConditions = [
                    ['is_delete', '=', 0],
                    ['is_active', '=', 1],
                    ['parent_category_id', '=', 0],
                ];
                if (!empty($request->get('catId'))) {
                    array_push($whereConditions, ['id', '!=', trim(request('catId'))]);
                }
                if (!empty($request->get('dropdown'))) {
                    $categoryList = Category::where($whereConditions)->orderBy('name', 'ASC')->get();
                } else {
                    $categoryList = Category::where($whereConditions)->orderBy('name', 'ASC')->paginate(config('app.row_per_page'));
                }
                return new CategoryResource($categoryList);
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
    public function restoreCategory(Request $request, $id){
        if (auth()->user()->hasPermission('Deleted Category')) {
            try {
                DB::beginTransaction();
                $whereConditions = [
                    ['id', '=', $id]
                ];
                $category = Category::where($whereConditions)->first();
                $category->is_delete = 0;
                $category->update();

                DB::commit();

                return response()->json([
                    'success' => true,
                    'message' => "Category Restored"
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
