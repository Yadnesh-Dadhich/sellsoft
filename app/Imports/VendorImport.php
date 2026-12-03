<?php

namespace App\Imports;

use App\Http\Controllers\Api\SalesOrderController;
use App\Models\ImportHistory;
use App\Models\Vendor;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Validator;

class VendorImport implements ToCollection, WithHeadingRow
{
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
                        'name' => 'required|string',
                        'email' => 'nullable|string',
                        'opt_email' => 'nullable|string',
                        'fax' => 'nullable',
                        'account_no' => 'nullable|alpha_num',
                        'phone_no' => 'nullable',
                        'opt_phone' => 'nullable',
                        'website' => 'nullable|string',
                        'street' => 'nullable|string',
                        'city' => 'nullable|string',
                        'state' => 'nullable|string',
                        'postal_code' => 'nullable',
                        'country' => 'nullable|string',
                        'description' => 'nullable|string'
                    ];
                    $validator = Validator::make($rowArray, $rules);
                    if ($validator->fails()) {
                        $validationErrors = $validator->errors()->all();
                        $errorString = implode(',', $validationErrors);
                        $failed_records++;
                        array_push($errors, "Error On Line $recordCounter: $errorString");
                        continue;
                    }

                    $vendor = Vendor::where('name', '=', $row['name'])->first();
                    if ($vendor) {
                        if ($row['email']) {
                            if (filter_var($row['email'], FILTER_VALIDATE_EMAIL)) {
                                $vendor->email = $row['email'];
                            } else {
                                array_push($errors, "Error On Line $recordCounter: Email is not Valid.");
                            }
                        }
                        if ($row['opt_email']) {
                            if (filter_var($row['opt_email'], FILTER_VALIDATE_EMAIL)) {
                                $vendor->opt_email = $row['opt_email'];
                            } else {
                                array_push($errors, "Error On Line $recordCounter: Optional Email is not Valid.");
                            }
                        }
                        // for saving optional email as main email if not availible
                        $reqEmail = $vendor->email;
                        if (!$reqEmail && $row['opt_email']) {
                            if (filter_var($row['opt_email'], FILTER_VALIDATE_EMAIL)) {
                                $vendor->email = $row['opt_email'];
                            } else {
                                array_push($errors, "Error On Line $recordCounter: Optional Email is not Valid.");
                            }
                        }
                        if ($row['fax']) {
                            $vendor->fax = $row['fax'];
                        }
                        if ($row['account_no']) {
                            $vendor->account_no = $row['account_no'];
                        }
                        if ($row['phone_no']) {
                            $validNumber = SalesOrderController::phoneValidation($row['phone_no']);
                            if ($validNumber) {
                                $vendor->phone_no = $row['phone_no'];
                            } else {
                                array_push($errors, "Error On Line $recordCounter: phone number is not Valid.");
                            }
                        }
                        if ($row['opt_phone']) {
                            $validNumber = SalesOrderController::phoneValidation($row['opt_phone']);
                            if ($validNumber) {
                                $vendor->opt_phone = $row['opt_phone'];
                            } else {
                                array_push($errors, "Error On Line $recordCounter: optional phone number is not Valid.");
                            }
                        }
                        // for saving optional phone as main phone if not availible
                        $reqNumber = $vendor->phone_no;
                        if (!$reqNumber && $row['opt_phone']) {
                            $validNumber = SalesOrderController::phoneValidation($row['opt_phone']);
                            if ($validNumber) {
                                $vendor->phone_no = $row['opt_phone'];
                            } else {
                                array_push($errors, "Error On Line $recordCounter: optional phone number is not Valid.");
                            }
                        }
                        if ($row['website']) {
                            $vendor->website = $row['website'];
                        }
                        if ($row['street']) {
                            $vendor->street = $row['street'];
                        }
                        if ($row['city']) {
                            $vendor->city = $row['city'];
                        }
                        if ($row['state']) {
                            $vendor->state = $row['state'];
                        }
                        if ($row['postal_code']) {
                            $vendor->postal_code = $row['postal_code'];
                        }
                        if ($row['country']) {
                            $vendor->country = $row['country'];
                        }
                        if ($row['description']) {
                            $vendor->description = $row['description'];
                        }
                        if ($vendor->update()) {
                            $successful_records++;
                        } else {
                            $failed_records++;
                        }
                    } else {
                        $newVendor = new Vendor();
                        $newVendor->name = $row['name'];
                        if ($row['email']) {
                            if (filter_var($row['email'], FILTER_VALIDATE_EMAIL)) {
                                $newVendor->email = $row['email'];
                            } else {
                                array_push($errors, "Error On Line $recordCounter: Email is not Valid.");
                            }
                        }
                        if ($row['opt_email']) {
                            if (filter_var($row['opt_email'], FILTER_VALIDATE_EMAIL)) {
                                $newVendor->opt_email = $row['opt_email'];
                            } else {
                                array_push($errors, "Error On Line $recordCounter: Optional Email is not Valid.");
                            }
                        }
                        if (!$row['email'] && $row['opt_email']) {
                            if (filter_var($row['opt_email'], FILTER_VALIDATE_EMAIL)) {
                                $newVendor->email = $row['opt_email'];
                            } else {
                                array_push($errors, "Error On Line $recordCounter: Optional Email is not Valid.");
                            }
                        }
                        $newVendor->fax = $row['fax'];
                        $newVendor->account_no = $row['account_no'];
                        if ($row['phone_no']) {
                            $validNumber = SalesOrderController::phoneValidation($row['phone_no']);
                            if ($validNumber) {
                                $newVendor->phone_no = $row['phone_no'];
                            } else {
                                array_push($errors, "Error On Line $recordCounter: phone number is not Valid.");
                            }
                        }
                        if ($row['opt_phone']) {
                            $validNumber = SalesOrderController::phoneValidation($row['opt_phone']);
                            if ($validNumber) {
                                $newVendor->opt_phone = $row['opt_phone'];
                            } else {
                                array_push($errors, "Error On Line $recordCounter: optional phone number is not Valid.");
                            }
                        }
                        // for saving optional phone as main phone if not availible
                        if (!$row['phone_no'] && $row['opt_phone']) {
                            $validNumber = SalesOrderController::phoneValidation($row['opt_phone']);
                            if ($validNumber) {
                                $newVendor->phone_no = $row['opt_phone'];
                            } else {
                                array_push($errors, "Error On Line $recordCounter: optional phone number is not Valid.");
                            }
                        }
                        $newVendor->website = $row['website'];
                        $newVendor->street = $row['street'];
                        $newVendor->city = $row['city'];
                        $newVendor->state = $row['state'];
                        $newVendor->postal_code = $row['postal_code'];
                        $newVendor->country = $row['country'];
                        $newVendor->description = $row['description'];
                        if ($newVendor->save()) {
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
            $importRecord->module_name = 'Vendors';
            $importRecord->success_records = $successful_records . ' out of ' . $recordCounter . ' records successfully Imported.';
            $importRecord->failed_records = $failed_records;
            $importRecord->error = $errorMessage;
            $importRecord->save();
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }
}
