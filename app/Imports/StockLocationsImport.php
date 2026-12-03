<?php

namespace App\Imports;

use App\Http\Controllers\Api\SalesOrderController;
use App\Models\ImportHistory;
use App\Models\StockLocation;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Validator;

class StockLocationsImport implements ToCollection, WithHeadingRow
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
                        'address' => 'required|string',
                        'location_code' => 'required',
                        'stock_location' => 'required',
                        'city' => 'required|string',
                        'state' => 'required|string',
                        'postal_code' => 'nullable',
                        'country' => 'required|string',
                        'phone' => 'required',
                    ];
                    $validator = Validator::make($rowArray, $rules);
                    if ($validator->fails()) {
                        $validationErrors = $validator->errors()->all();
                        $errorString = implode(',', $validationErrors);
                        $failed_records++;
                        array_push($errors, "Error On Line $recordCounter: $errorString");
                        continue;
                    }

                    $stockLocation = StockLocation::where('location_code', '=', $row['location_code'])->first();
                    if ($stockLocation) {
                        if ($row['address']) {
                            $stockLocation->address = $row['address'];
                        }
                        if ($row['location_code']) {
                            $stockLocation->location_code = $row['location_code'];
                        }
                        if ($row['stock_location']) {
                            $stockLocation->stock_location = $row['stock_location'];
                        }
                        if ($row['city']) {
                            $stockLocation->city = $row['city'];
                        }
                        if ($row['state']) {
                            $stockLocation->state = $row['state'];
                        }
                        if ($row['postal_code']) {
                            $stockLocation->postal_code = $row['postal_code'];
                        }
                        if ($row['country']) {
                            $stockLocation->country = $row['country'];
                        }
                        if ($row['phone']) {
                            $validNumber = SalesOrderController::phoneValidation($row['phone']);
                            if ($validNumber) {
                                $stockLocation->phone = $row['phone'];
                            } else {
                                array_push($errors, "Error On Line $recordCounter: phone number is not Valid.");
                            }
                        }
                        if ($stockLocation->update()) {
                            $successful_records++;
                        } else {
                            $failed_records++;
                        }
                    } else {
                        $newStockLocation = new StockLocation();
                        $newStockLocation->address = $row['address'];
                        $newStockLocation->location_code = $row['location_code'];
                        $newStockLocation->stock_location = $row['stock_location'];
                        $newStockLocation->city = $row['city'];
                        $newStockLocation->state = $row['state'];
                        $newStockLocation->postal_code = $row['postal_code'];
                        $newStockLocation->country = $row['country'];
                        if ($row['phone']) {
                            $validNumber = SalesOrderController::phoneValidation($row['phone']);
                            if ($validNumber) {
                                $newStockLocation->phone = $row['phone'];
                            } else {
                                array_push($errors, "Error On Line $recordCounter: phone number is not Valid.");
                            }
                        }
                        if ($newStockLocation->save()) {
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
            $importRecord->module_name = 'StockLocation';
            $importRecord->success_records = $successful_records . ' out of ' . $recordCounter . ' records successfully Imported.';
            $importRecord->failed_records = $failed_records;
            $importRecord->error = $errorMessage;
            $importRecord->save();
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }
}
