<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\MatrixItemConfigResource;
use App\Models\ItemMaster;
use App\Models\MatrixItemConfig;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Validator;

class MatrixConfigController extends Controller
{
    public function index(Request $request)
    {
        if (auth()->user()->hasPermission('Matrix')) {
            try {
                $whereConditions = [
                    ['is_delete', '=', 0],
                ];

                if (!empty($request->get('dropdown'))) {
                    $matrixConfigList = MatrixItemConfig::where($whereConditions)->orderBy('field', 'ASC')->get();
                } else {
                    $matrixConfigList = MatrixItemConfig::where($whereConditions)->orderBy('field', 'ASC')->paginate(config('app.row_per_page'));
                }

                return new MatrixItemConfigResource($matrixConfigList);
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
        if (auth()->user()->hasPermission('Matrix Add')) {
            try {
                DB::beginTransaction();

                //validation rule
                $rules = [
                    'field' => 'required',
                    'value' => 'required',
                ];
                $attributeNames = [
                    'field' => 'Field Name',
                ];
                $validator = Validator::make($request->all(), $rules);
                $validator->setAttributeNames($attributeNames);
                if ($validator->fails()) {
                    return response()->json($validator->errors(), 400);
                }

                $matrixItemConfig = new MatrixItemConfig();
                $matrixItemConfig->field = request('field');
                $matrixItemConfig->value = request('value');
                $matrixItemConfig->is_delete = 0;
                $matrixItemConfig->save();

                DB::commit();

                return response()->json([
                    'success' => true,
                    'message' => "Matrix Config Created"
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
        if (auth()->user()->hasPermission('Matrix')) {
            try {
                $whereConditions = [
                    ['is_delete', '=', 0],
                    ['id', '=', $id]
                ];
                $matrixItemConfig = MatrixItemConfig::where($whereConditions)->first();
                return response()->json([
                    'success' => true,
                    'MatrixConfig' => $matrixItemConfig,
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
        if (auth()->user()->hasPermission('Matrix Edit')) {
            try {
                DB::beginTransaction();
                //validation rule
                $rules = [
                    'field' => 'required',
                    'value' => 'required',
                ];
                $whereConditions = [
                    ['is_delete', '=', 0],
                    ['id', '=', $id]
                ];
                $attributeNames = [
                    'field' => 'Field Name',
                ];
                $validator = Validator::make($request->all(), $rules);
                $validator->setAttributeNames($attributeNames);
                if ($validator->fails()) {
                    return response()->json($validator->errors(), 400);
                }

                $matrixItemConfig = MatrixItemConfig::where($whereConditions)->first();
                $matrixItemConfig->field = request('field');
                $matrixItemConfig->value = request('value');
                $matrixItemConfig->is_delete = 0;
                $matrixItemConfig->update();

                DB::commit();

                return response()->json([
                    'success' => true,
                    'message' => "Matrix Config Updated"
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

    // public function matrixUsed($id)
    // {
    //     try {
    //         $item = ItemMaster::where('matrix', '=', $id)->first();
    //         if ($item) {
    //             $matrixConfig = true;
    //         } else {
    //             $matrixConfig = false;
    //         }
    //         return response()->json([
    //             'success' => true,
    //             'matrixConfig' => $matrixConfig,
    //         ], 200);
    //     } catch (\Exception $e) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Something went wrong, Please try again after sometime or Contact The Support Team.',
    //             'error' => $e,
    //         ], 500);
    //     }
    // }

    public function destroy($id)
    {
        if (auth()->user()->hasPermission('Matrix Delete')) {
            try {
                DB::beginTransaction();
                $whereConditions = [
                    ['is_delete', '=', 0],
                    ['id', '=', $id]
                ];
                $matrixItemConfig = MatrixItemConfig::where($whereConditions)->first();
                $matrixItemConfig->is_delete = 1;
                $matrixItemConfig->update();

                DB::commit();

                return response()->json([
                    'success' => true,
                    'message' => "Matrix Config Deleted"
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
}
