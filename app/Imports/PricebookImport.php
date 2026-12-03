<?php

namespace App\Imports;

use App\Models\ImportHistory;
use App\Models\Pricebook;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Validator;

class PricebookImport implements ToCollection, WithHeadingRow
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
                        'name' => 'required|string',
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
                    $Pricebook = Pricebook::where('name', '=', $row['name'])->first();
                    if ($Pricebook) {
                        $Pricebook->user_id = auth()->user()->id;
                        if ($row['description']) {
                            $Pricebook->description = $row['description'];
                        }
                        if ($row['active']) {
                            if ($row['active'] == 'Yes' || $row['active'] == 'yes' || $row['active'] == 'YES' || $row['active'] == 1) {
                                $Pricebook->is_active = 1;
                            } else {
                                $Pricebook->is_active = 0;
                            }
                        }
                        if ($Pricebook->update()) {
                            $successful_records++;
                        } else {
                            $failed_records++;
                        }
                    } else {
                        $newPricebook = new Pricebook();
                        $newPricebook->name = $row['name'];
                        $newPricebook->description = $row['description'];
                        if ($row['active']) {
                            if ($row['active'] == 'Yes' || $row['active'] == 'yes' || $row['active'] == 'YES' || $row['active'] == 1) {
                                $newPricebook->is_active = 1;
                            } else {
                                $newPricebook->is_active = 0;
                            }
                        } else {
                            $newPricebook->is_active = 1;
                        }
                        if ($newPricebook->save()) {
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
            $importRecord->module_name = 'Pricebook';
            $importRecord->success_records = $successful_records . ' out of ' . $recordCounter . ' records successfully Imported.';
            $importRecord->failed_records = $failed_records;
            $importRecord->error = $errorMessage;
            $importRecord->save();
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }
}
