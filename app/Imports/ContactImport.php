<?php

namespace App\Imports;

use App\Http\Controllers\Api\SalesOrderController;
use App\Models\Contact;
use App\Models\ImportHistory;
use App\Models\Vendor;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Validator;

class ContactImport implements ToCollection, WithHeadingRow
{
    /**
     * @param Collection $collection
     */
    public function __construct($uploadfilename)
    {
        $this->uploadfilename = $uploadfilename;
    }

    public function collection(collection $rows)
    {
        try {
            $recordCounter = 0;
            $successful_records = 0;
            $failed_records = 0;
            $errors = [];

            function object_to_array($data)
            {
                $result = [];
                foreach ($data as $key => $value) {
                    $result[$key] = (is_array($value) || is_object($value)) ? object_to_array($value) : $value;
                }
                return $result;
            }

            foreach ($rows as $row) {
                try {
                    $rowArray = object_to_array($row);
                    $recordCounter++;
                    $rules = [
                        'first_name' => 'required|string',
                        'last_name' => 'required|string',
                        'office_phone' => 'nullable',
                        'mobile_no' => 'nullable',
                        'home_phone' => 'nullable',
                        'phone' => 'nullable',
                        'fax' => 'nullable',
                        'vendor_name' => 'nullable|string',
                        'title' => 'nullable|string',
                        'email' => 'nullable|string',
                        'birth_date' => 'nullable|date',
                        'billing_street' => 'nullable|string',
                        'billing_city' => 'nullable|string',
                        'billing_state' => 'nullable|string',
                        'billing_zip' => 'nullable',
                        'billing_country' => 'nullable|string',
                        'shipping_street' => 'nullable|string',
                        'shipping_city' => 'nullable|string',
                        'shipping_state' => 'nullable|string',
                        'shipping_zip' => 'nullable',
                        'shipping_country' => 'nullable|string',
                        'description' => 'nullable|string',
                    ];
                    $validator = Validator::make($rowArray, $rules);
                    if ($validator->fails()) {
                        $validationErrors = $validator->errors()->all();
                        $errorString = implode(',', $validationErrors);
                        $failed_records++;
                        array_push($errors, "Error On Line $recordCounter: $errorString");
                        continue;
                    }

                    $contact = Contact::where('first_name', '=', $row['first_name'])->first();
                    if ($contact) {
                        if ($row['last_name']) {
                            $contact->last_name = $row['last_name'];
                        }
                        if ($row['office_phone']) {
                            $validNumber = SalesOrderController::phoneValidation($row['office_phone']);
                            if ($validNumber) {
                                $contact->office_phone = $row['office_phone'];
                            } else {
                                array_push($errors, "Error On Line $recordCounter: office phone number is not Valid.");
                            }
                        }
                        if ($row['mobile_no']) {
                            $validNumber = SalesOrderController::phoneValidation($row['mobile_no']);
                            if ($validNumber) {
                                $contact->mobile_no = $row['mobile_no'];
                            } else {
                                array_push($errors, "Error On Line $recordCounter: mobile number is not Valid.");
                            }
                        }
                        if ($row['home_phone']) {
                            $validNumber = SalesOrderController::phoneValidation($row['home_phone']);
                            if ($validNumber) {
                                $contact->home_phone = $row['home_phone'];
                            } else {
                                array_push($errors, "Error On Line $recordCounter: home phone number is not Valid.");
                            }
                        }
                        if ($row['phone']) {
                            $validNumber = SalesOrderController::phoneValidation($row['phone']);
                            if ($validNumber) {
                                $contact->phone = $row['phone'];
                            } else {
                                array_push($errors, "Error On Line $recordCounter: phone number is not Valid.");
                            }
                        }
                        if ($row['fax']) {
                            $contact->fax = $row['fax'];
                        }
                        if ($row['vendor_name']) {
                            $vendor = Vendor::where('name', '=', $row['vendor_name'])->first();
                            if ($vendor) {
                                $contact->vendor_name = $vendor->id;
                            } else {
                                array_push($errors, "Error On Line $recordCounter: Vendor not found.");
                            }
                        }
                        if ($row['title']) {
                            $contact->title = $row['title'];
                        }
                        if ($row['email']) {
                            if (filter_var($row['email'], FILTER_VALIDATE_EMAIL)) {
                                $contact->email = $row['email'];
                            } else {
                                array_push($errors, "Error On Line $recordCounter: Email is not Valid.");
                            }
                        }
                        if ($row['birth_date']) {
                            $contact->birth_date = $row['birth_date'];
                        }
                        if ($row['billing_street']) {
                            $contact->billing_street = $row['billing_street'];
                        }
                        if ($row['billing_city']) {
                            $contact->billing_city = $row['billing_city'];
                        }
                        if ($row['billing_state']) {
                            $contact->billing_state = $row['billing_state'];
                        }
                        if ($row['billing_zip']) {
                            $contact->billing_zip = $row['billing_zip'];
                        }
                        if ($row['billing_country']) {
                            $contact->billing_country = $row['billing_country'];
                        }
                        if ($row['shipping_street']) {
                            $contact->shipping_street = $row['shipping_street'];
                        }
                        if ($row['shipping_city']) {
                            $contact->shipping_city = $row['shipping_city'];
                        }
                        if ($row['shipping_state']) {
                            $contact->shipping_state = $row['shipping_state'];
                        }
                        if ($row['shipping_zip']) {
                            $contact->shipping_zip = $row['shipping_zip'];
                        }
                        if ($row['shipping_country']) {
                            $contact->shipping_country = $row['shipping_country'];
                        }
                        if ($row['description']) {
                            $contact->description = $row['description'];
                        }

                        if ($contact->update()) {
                            $successful_records++;
                        } else {
                            $failed_records++;
                        }
                    } else {
                        $newContact = new Contact();
                        $newContact->first_name = $row['first_name'];
                        $newContact->last_name = $row['last_name'];
                        if ($row['office_phone']) {
                            $validNumber = SalesOrderController::phoneValidation($row['office_phone']);
                            if ($validNumber) {
                                $newContact->office_phone = $row['office_phone'];
                            } else {
                                array_push($errors, "Error On Line $recordCounter: office phone number is not Valid.");
                            }
                        }
                        if ($row['mobile_no']) {
                            $validNumber = SalesOrderController::phoneValidation($row['mobile_no']);
                            if ($validNumber) {
                                $newContact->mobile_no = $row['mobile_no'];
                            } else {
                                array_push($errors, "Error On Line $recordCounter: mobile number is not Valid.");
                            }
                        }
                        if ($row['home_phone']) {
                            $validNumber = SalesOrderController::phoneValidation($row['home_phone']);
                            if ($validNumber) {
                                $newContact->home_phone = $row['home_phone'];
                            } else {
                                array_push($errors, "Error On Line $recordCounter: home phone number is not Valid.");
                            }
                        }
                        if ($row['phone']) {
                            $validNumber = SalesOrderController::phoneValidation($row['phone']);
                            if ($validNumber) {
                                $newContact->phone = $row['phone'];
                            } else {
                                array_push($errors, "Error On Line $recordCounter: phone number is not Valid.");
                            }
                        }
                        $newContact->fax = $row['fax'];
                        if ($row['vendor_name']) {
                            $vendor = Vendor::where('name', '=', $row['vendor_name'])->first();
                            if ($vendor) {
                                $newContact->vendor_name = $vendor->id;
                            } else {
                                array_push($errors, "Error On Line $recordCounter: Vendor not found.");
                            }
                        }
                        $newContact->title = $row['title'];
                        if ($row['email']) {
                            if (filter_var($row['email'], FILTER_VALIDATE_EMAIL)) {
                                $newContact->email = $row['email'];
                            } else {
                                array_push($errors, "Error On Line $recordCounter: Email is not Valid.");
                            }
                        }
                        $newContact->birth_date = $row['birth_date'];
                        $newContact->billing_street = $row['billing_street'];
                        $newContact->billing_city = $row['billing_city'];
                        $newContact->billing_state = $row['billing_state'];
                        $newContact->billing_zip = $row['billing_zip'];
                        $newContact->billing_country = $row['billing_country'];
                        $newContact->shipping_street = $row['shipping_street'];
                        $newContact->shipping_city = $row['shipping_city'];
                        $newContact->shipping_state = $row['shipping_state'];
                        $newContact->shipping_zip = $row['shipping_zip'];
                        $newContact->shipping_country = $row['shipping_country'];
                        $newContact->description = $row['description'];

                        if ($newContact->save()) {
                            $successful_records++;
                        } else {
                            $failed_records++;
                        }
                    }
                } catch (\Exception $e) {
                    $failed_records++;
                    $errorMessage = $e->getMessage();
                    array_push($errors, "Error On Line $recordCounter: $errorMessage");
                }
            }

            $errorMessage = implode(',', $errors);
            $importRecord = new ImportHistory();
            $importRecord->file_name = $this->uploadfilename;
            $importRecord->upload_date = date('Y-m-d h:i:s');
            $importRecord->uploaded_by_user_id = auth()->user()->id;
            $importRecord->uploaded_by_user_name = auth()->user()->name;
            $importRecord->module_name = 'Contacts';
            $importRecord->success_records = $successful_records . ' out of ' . $recordCounter . ' records successfully Imported.';
            $importRecord->failed_records = $failed_records;
            $importRecord->error = $errorMessage;
            $importRecord->save();
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }
}
