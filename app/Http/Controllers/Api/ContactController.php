<?php

namespace App\Http\Controllers\Api;

use App\Exports\ContactExport;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Api\SalesOrderController;
use Illuminate\Http\Request;
use App\Models\Contact;
use App\Http\Resources\ContactResource;
use App\Http\Resources\ContactsDropdownResource;
use App\Imports\ContactImport;
use App\Models\ItemMaster;
use App\Models\SalesOrder;
use Error;
use Illuminate\Support\Facades\DB;
use Validator;
use Excel;
use Illuminate\Support\Facades\File;
use stdClass;

class ContactController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if (auth()->user()->hasPermission('Contact')) {
            try {
                $whereConditions = [
                    ['is_delete', '=', 0],
                ];

                if (!empty(request('name'))) {
                    array_push($whereConditions, [DB::raw('CONCAT_WS(" ", first_name, last_name)'), 'like', '%' . trim(request('name')) . '%']);
                }
                if (!empty(request('email'))) {
                    $decodedEmail = base64_decode(request('email'));
                    array_push($whereConditions, ['email', 'like', '%' . trim($decodedEmail) . '%']);
                }
                if (!empty($request->get('dropdown'))) {
                    $contactList = Contact::where($whereConditions)->orderBy('first_name', 'ASC')->get();
                } else {
                    $contactList = Contact::where($whereConditions)->orderBy('first_name', 'ASC')->paginate(config('app.row_per_page'));
                }
                return new ContactResource($contactList);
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
        if (auth()->user()->hasPermission('Add Contact')) {
            try {
                DB::beginTransaction();

                //validation rule
                $rules = [
                    'first_name' => 'required|max:1000',
                    'last_name' => 'required|max:1000',
                ];
                $validator = Validator::make($request->all(), $rules);
                if ($validator->fails()) {
                    // print_r($validator->errors());
                    return response()->json($validator->errors(), 400);
                }
                $errObj = new stdClass();
                $contact = new Contact();
                $contact->first_name = request('first_name');
                $contact->last_name = request('last_name');
                if (request('office_phone')) {
                    $num = SalesOrderController::phoneValidation(request('office_phone'));
                    if ($num) {
                        $contact->office_phone = request('office_phone');
                    } else {
                        $errObj->office_phone = ['office phone number is invalid'];
                    }
                }
                if (request('mobile_no')) {
                    $num = SalesOrderController::phoneValidation(request('mobile_no'));
                    if ($num) {
                        $contact->mobile_no = request('mobile_no');
                    } else {
                        $errObj->mobile_no = ['mobile number is invalid'];
                    }
                }
                if (request('home_phone')) {
                    $num = SalesOrderController::phoneValidation(request('home_phone'));
                    if ($num) {
                        $contact->home_phone = request('home_phone');
                    } else {
                        $errObj->home_phone = ['home phone number is invalid'];
                    }
                }
                if (request('phone')) {
                    $num = SalesOrderController::phoneValidation(request('phone'));
                    if ($num) {
                        $contact->phone = request('phone');
                    } else {
                        $errObj->phone = ['phone number is invalid'];
                    }
                }
                if (count((array)$errObj) > 0) {
                    return response()->json($errObj, 400);
                }
                $contact->fax = request('fax');
                $contact->vendor_name = request('vendor_name');
                $contact->title = request('title');
                $contact->email = request('email');
                $contact->birth_date = request('birth_date');
                $contact->billing_street = request('billing_street');
                $contact->billing_city = request('billing_city');
                $contact->billing_state = request('billing_state');
                $contact->billing_zip = request('billing_zip');
                $contact->billing_country = request('billing_country');
                $contact->shipping_street = request('shipping_street');
                $contact->shipping_city = request('shipping_city');
                $contact->shipping_state = request('shipping_state');
                $contact->shipping_zip = request('shipping_zip');
                $contact->shipping_country = request('shipping_country');
                $contact->description = request('description');
                $contact->added_by = auth()->user()->id;
                $contact->is_delete = 0;
                $contact->save();

                DB::commit();

                return response()->json([
                    'success' => true,
                    'contact' => $contact,
                    'message' => "Contact Created"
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
        if (auth()->user()->hasPermission('Contact')) {
            try {
                $whereConditions = [
                    ['is_delete', '=', 0],
                    ['id', '=', $id]
                ];
                $contact = Contact::where($whereConditions)->first();
                return response()->json([
                    'success' => true,
                    'contact' => $contact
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
        if (auth()->user()->hasPermission('Edit Contact')) {
            try {
                DB::beginTransaction();
                //validation rule
                $rules = [
                    'first_name' => 'required|max:1000',
                    'last_name' => 'required|max:1000',
                ];
                $whereConditions = [
                    ['is_delete', '=', 0],
                    ['id', '=', $id]
                ];

                $validator = Validator::make($request->all(), $rules);
                if ($validator->fails()) {
                    return response()->json($validator->errors(), 400);
                }

                $contact = Contact::where($whereConditions)->first();
                $contact->first_name = request('first_name');
                $contact->last_name = request('last_name');
                $errObj = new stdClass();
                if (request('office_phone')) {
                    $num = SalesOrderController::phoneValidation(request('office_phone'));
                    if ($num) {
                        $contact->office_phone = request('office_phone');
                    } else {
                        $errObj->office_phone = ['office phone number is invalid'];
                    }
                } else {
                    $contact->office_phone = request('office_phone');
                }
                if (request('mobile_no')) {
                    $num = SalesOrderController::phoneValidation(request('mobile_no'));
                    if ($num) {
                        $contact->mobile_no = request('mobile_no');
                    } else {
                        $errObj->mobile_no = ['mobile number is invalid'];
                    }
                } else {
                    $contact->mobile_no = request('mobile_no');
                }
                if (request('home_phone')) {
                    $num = SalesOrderController::phoneValidation(request('home_phone'));
                    if ($num) {
                        $contact->home_phone = request('home_phone');
                    } else {
                        $errObj->home_phone = ['home phone number is invalid'];
                    }
                } else {
                    $contact->home_phone = request('home_phone');
                }
                if (request('phone')) {
                    $num = SalesOrderController::phoneValidation(request('phone'));
                    if ($num) {
                        $contact->phone = request('phone');
                    } else {
                        $errObj->phone = ['phone number is invalid'];
                    }
                } else {
                    $contact->phone = request('phone');
                }
                if (count((array)$errObj) > 0) {
                    return response()->json($errObj, 400);
                }
                $contact->fax = request('fax');
                $contact->vendor_name = request('vendor_name');
                $contact->title = request('title');
                $contact->email = request('email');
                $contact->birth_date = request('birth_date');
                $contact->billing_street = request('billing_street');
                $contact->billing_city = request('billing_city');
                $contact->billing_state = request('billing_state');
                $contact->billing_zip = request('billing_zip');
                $contact->billing_country = request('billing_country');
                $contact->shipping_street = request('shipping_street');
                $contact->shipping_city = request('shipping_city');
                $contact->shipping_state = request('shipping_state');
                $contact->shipping_zip = request('shipping_zip');
                $contact->shipping_country = request('shipping_country');
                $contact->description = request('description');
                $contact->is_delete = 0;
                $contact->update();

                DB::commit();

                return response()->json([
                    'success' => true,
                    'contact' => $contact,
                    'message' => "Contact updated"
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
    public function contactUsed($id)
    {
        if (auth()->user()->hasPermission('Contact')) {
            try {
                $item = ItemMaster::where('contact_name', '=', $id)->first();
                $salesOrder = SalesOrder::where('customer_id', '=', $id)->first();
                if (!$item && !$salesOrder) {
                    $contact = false;
                } else {
                    $contact = true;
                }
                return response()->json([
                    'success' => true,
                    'contact' => $contact,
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
        if (auth()->user()->hasPermission('Delete Contact')) {
            try {
                DB::beginTransaction();
                $whereConditions = [
                    ['is_delete', '=', 0],
                    ['id', '=', $id]
                ];
                $contact = Contact::where($whereConditions)->first();
                $contact->is_delete = 1;
                $contact->update();

                DB::commit();

                return response()->json([
                    'success' => true,
                    'message' => "Contact Deleted"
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
    public function allItems()
    {
        if (auth()->user()->hasPermission('Contact')) {
            try {
                $contact = Contact::query()->where('is_delete', '=', 0)->get();
                return new ContactsDropdownResource($contact);
            } catch (\Exception $e) {
                return response()->json([
                    'success' => false,
                    'message' => 'Something went wrong, Please try again after sometime or Contact The Support Team.',
                    'error' => $e->getMessage(),
                ], 400);
            }
        } else {
            return response()->json([
                'success' => true,
                'message' => "Invalid Permissions"
            ], 200);
        }
    }

    public function importContacts(Request $request)
    {
        if (auth()->user()->hasPermission('Import Contact')) {
            $file = $request->file('case_xls_file');
            $uniqueName = time() . $file->getClientOriginalName();
            try {
                $path = public_path();
                if (!File::isDirectory($path . '/ImportFiles/ContactImports')) {
                    File::makeDirectory($path . '/ImportFiles/ContactImports', 0777, true, true);
                }
                Excel::import(new ContactImport($uniqueName), $request->case_xls_file);
                if ($file) {
                    $file->move(public_path('/ImportFiles/ContactImports'), $uniqueName);
                }
            } catch (\Exception $e) {
                return response()->json([
                    'success' => false,
                    'message' => 'Something went wrong, Please try again after sometime or Contact The Support Team.',
                    'error' => $e->getMessage(),
                ], 400);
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
        if (auth()->user()->hasPermission('Export Contacts')) {
            try {
                return Excel::store(new ContactExport(
                    $request->input()
                ), 'public/export_excel/ContactListExport.xlsx');
            } catch (\Exception $e) {
                return response()->json([
                    'success' => false,
                    'message' => 'Something went wrong, Please try again after sometime or Contact The Support Team.',
                    'error' => $e->getMessage(),
                ], 400);
            }
        } else {
            return response()->json([
                'success' => true,
                'message' => "Invalid Permissions"
            ], 200);
        }
    }
}
