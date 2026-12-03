<?php

namespace App\Http\Controllers\Api;

use App\Exports\VendorExport;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Api\SalesOrderController;
use Illuminate\Http\Request;
use App\Models\Vendor;
use App\Http\Resources\VendorResource;
use App\Imports\VendorImport;
use App\Models\Contact;
use App\Models\ItemMaster;
use Error;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Validator;
use Excel;
use stdClass;

class VendorController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if (auth()->user()->hasPermission('Vendor')) {
            try {
                $whereConditions = [];

                if (!empty(request('name'))) {
                    array_push($whereConditions, ['name', 'like', '%' . trim(request('name')) . '%']);
                }
                if (!empty(request('country'))) {
                    array_push($whereConditions, ['country', 'like', '%' . trim(request('country')) . '%']);
                }
                if (!empty(request('email'))) {
                    array_push($whereConditions, ['email', 'like', '%' . trim(request('email')) . '%']);
                }
                if(!empty($request->get('deleted'))){
                    array_push($whereConditions, ['is_delete', '=', 1]);
                }else{
                    array_push($whereConditions, ['is_delete', '=', 0]);
                }

                if (!empty($request->get('dropdown'))) {
                    $vendorList = Vendor::where($whereConditions)->orderBy('name', 'ASC')->get();
                } else {
                    $vendorList = Vendor::where($whereConditions)->orderBy('name', 'ASC')->paginate(config('app.row_per_page'));
                }
                return new VendorResource($vendorList);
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
        if (auth()->user()->hasPermission('Add vendor')) {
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

                $vendor = new Vendor();
                $vendor->name = request('name');
                $vendor->email = request('email');
                $vendor->opt_email = request('opt_email');
                $vendor->fax = request('fax');
                $vendor->account_no = request('account_no');
                $errObj = new stdClass();
                if (request('phone_no')) {
                    $num = SalesOrderController::phoneValidation(request('phone_no'));
                    if ($num) {
                        $vendor->phone_no = request('phone_no');
                    } else {
                        $errObj->phone_no = ['phone number is invalid'];
                    }
                }
                if (request('opt_phone')) {
                    $num = SalesOrderController::phoneValidation(request('opt_phone'));
                    if ($num) {
                        $vendor->opt_phone = request('opt_phone');
                    } else {
                        $errObj->opt_phone = ['optional phone number is invalid'];
                    }
                }
                if (count((array)$errObj) > 0) {
                    return response()->json($errObj, 400);
                }
                $vendor->website = request('website');
                $vendor->street = request('street');
                $vendor->city = request('city');
                $vendor->state = request('state');
                $vendor->postal_code = request('postal_code');
                $vendor->country = request('country');
                $vendor->description = request('description');
                $vendor->is_delete = 0;
                $vendor->save();

                DB::commit();

                return response()->json([
                    'success' => true,
                    'vendor' => $vendor,
                    'message' => "Vendor Created"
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
        if (auth()->user()->hasPermission('Vendor')) {
            try {
                $whereConditions = [
                    ['id', '=', $id]
                ];
                $vendor = Vendor::where($whereConditions)->first();
                return response()->json([
                    'success' => true,
                    'vendor' => $vendor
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
        if (auth()->user()->hasPermission('edit vendor')) {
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

                $vendor = Vendor::where($whereConditions)->first();
                $vendor->name = request('name');
                $vendor->email = request('email');
                $vendor->opt_email = request('opt_email');
                $vendor->fax = request('fax');
                $vendor->account_no = request('account_no');
                $errObj = new stdClass();
                if (request('phone_no')) {
                    $num = SalesOrderController::phoneValidation(request('phone_no'));
                    if ($num) {
                        $vendor->phone_no = request('phone_no');
                    } else {
                        $errObj->phone_no = ['phone number is invalid'];
                    }
                } else {
                    $vendor->phone_no = request('phone_no');
                }
                if (request('opt_phone')) {
                    $num = SalesOrderController::phoneValidation(request('opt_phone'));
                    if ($num) {
                        $vendor->opt_phone = request('opt_phone');
                    } else {
                        $errObj->opt_phone = ['optional phone number is invalid'];
                    }
                } else {
                    $vendor->opt_phone = request('opt_phone');
                }
                if (count((array)$errObj) > 0) {
                    return response()->json($errObj, 400);
                }
                $vendor->website = request('website');
                $vendor->street = request('street');
                $vendor->city = request('city');
                $vendor->state = request('state');
                $vendor->postal_code = request('postal_code');
                $vendor->country = request('country');
                $vendor->description = request('description');
                $vendor->is_delete = 0;
                $vendor->update();

                DB::commit();

                return response()->json([
                    'success' => true,
                    'vendor' => $vendor,
                    'message' => "Vendor updated"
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

    public function importVendor(Request $request)
    {
        $file = $request->file('case_xls_file');
        $uniqueName = time() . $file->getClientOriginalName();
        try {
            $path = public_path();
            if (!File::isDirectory($path . '/ImportFiles/VendorImports')) {
                File::makeDirectory($path . '/ImportFiles/VendorImports', 0777, true, true);
            }
            Excel::import(new VendorImport($uniqueName), $request->case_xls_file);
            if ($file) {
                $file->move(public_path('/ImportFiles/VendorImports'), $uniqueName);
            }
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong, Please try again after sometime or Contact The Support Team.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
    public function export(Request $request)
    {
        if (auth()->user()->hasPermission('Export Item')) {
            try {
                return Excel::store(new VendorExport(
                    $request->input()
                ), 'public/export_excel/VendorListExport.xlsx');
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
    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function vendorUsed($id)
    {
        if (auth()->user()->hasPermission('Vendor')) {
            try {
                $item = ItemMaster::where('vendor', '=', $id)->first();
                $contact = Contact::where('vendor_name', '=', $id)->first();
                if (!$item && !$contact) {
                    $vendor = false;
                } else {
                    $vendor = true;
                }
                return response()->json([
                    'success' => true,
                    'vendor' => $vendor,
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
        if (auth()->user()->hasPermission('delete vendor')) {
            try {
                DB::beginTransaction();
                $whereConditions = [
                    ['is_delete', '=', 0],
                    ['id', '=', $id]
                ];
                $vendor = Vendor::where($whereConditions)->first();
                $vendor->is_delete = 1;
                $vendor->update();

                DB::commit();

                return response()->json([
                    'success' => true,
                    'message' => "Vendor Deleted"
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

    public function restoreVendor(Request $request, $id){
        if (auth()->user()->hasPermission('Deleted Vendor')) {
            try {
                DB::beginTransaction();
                $whereConditions = [
                    ['id', '=', $id]
                ];
                $vendor = Vendor::where($whereConditions)->first();
                $vendor->is_delete = 0;
                $vendor->update();

                DB::commit();

                return response()->json([
                    'success' => true,
                    'message' => "Vendor Restored"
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
