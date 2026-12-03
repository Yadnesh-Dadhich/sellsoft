<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\OrganizationResource;
use App\Models\Organization;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Validator;

class OrganizationController extends Controller
{
    public function index(Request $request)
    {
        if (auth()->user()->hasPermission('Organization')) {
            try {
                $whereConditions = [
                    ['is_deleted', '=', 0],
                ];
                $OrganizationList = Organization::where($whereConditions)->orderBy('name', 'ASC')->get();

                return new OrganizationResource($OrganizationList);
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
        if (auth()->user()->hasPermission('Organization')) {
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
                if (!File::isDirectory($path . '/OrganizationImages')) {
                    File::makeDirectory($path . '/OrganizationImages/', 0777, true, true);
                }
                if ($image) {
                    file_put_contents($path . '/OrganizationImages/' . $uniqueName, $image);
                }
                $organization = new Organization();
                $organization->name = request('name');
                if ($image) {
                    $organization->logo = $uniqueName;
                }
                $organization->address_line_1 = request('address1');
                $organization->address_line_2 = request('address2');
                $organization->state = request('state');
                $organization->country = request('country');
                $organization->added_on_date = date('Y-m-d H-i-s');
                $organization->updated_on_date = date('Y-m-d H-i-s');
                $organization->save();

                DB::commit();

                return response()->json([
                    'success' => true,
                    'organization' => $organization,
                    'message' => "Organization Created"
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

    public function update(Request $request, $id)
    {
        if (auth()->user()->hasPermission('Organization')) {
            try {
                DB::beginTransaction();
                //validation rule
                $rules = [
                    'name' => 'required|max:1000',
                ];
                $whereConditions = [
                    ['is_deleted', '=', 0],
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
                    if (!File::isDirectory($path . '/OrganizationImages')) {
                        File::makeDirectory($path . '/OrganizationImages/', 0777, true, true);
                    }
                    file_put_contents($path . '/OrganizationImages/' . $uniqueName, $image);
                }

                $organization = Organization::where($whereConditions)->first();
                $organization->name = request('name');
                $delete = request('deleteImage');
                if ($delete) {
                    $oldImage = $organization->logo;
                    if ($oldImage) {
                        if (file_exists($path . '/OrganizationImages/' . $oldImage)) {
                            unlink($path . '/OrganizationImages/' . $oldImage);
                        }
                    }
                    $organization->logo = null;
                }
                if ($image) {
                    $oldImage = $organization->logo;
                    if ($oldImage) {
                        if (file_exists($path . '/OrganizationImages/' . $oldImage)) {
                            unlink($path . '/OrganizationImages/' . $oldImage);
                        }
                    }
                    $organization->logo = $uniqueName;
                }
                $organization->address_line_1 = request('address1');
                $organization->address_line_2 = request('address2');
                $organization->state = request('state');
                $organization->country = request('country');
                $organization->updated_on_date = date('Y-m-d H-i-s');
                $organization->update();

                DB::commit();

                return response()->json([
                    'success' => true,
                    'organization' => $organization,
                    'message' => "Organization updated"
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
}
