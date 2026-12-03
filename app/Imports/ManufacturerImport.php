<?php

namespace App\Imports;

use App\Models\ImportHistory;
use App\Models\Manufacturer;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Validator;

class ManufacturerImport implements ToCollection, WithHeadingRow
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
                        'url' => 'nullable|string',
                        'image_name' => 'nullable|string',
                        'seo_title' => 'nullable|string',
                        'seo_description' => 'nullable|string',
                        'seo_keywords' => 'nullable|string',
                    ];
                    $validator = Validator::make($rowArray, $rules);
                    if ($validator->fails()) {
                        $validationErrors = $validator->errors()->all();
                        $errorString = implode(',', $validationErrors);
                        $failed_records++;
                        array_push($errors, "Error On Line $recordCounter: $errorString");
                        continue;
                    }

                    $manufacturer = Manufacturer::where('name', '=', $row['name'])->first();
                    if ($manufacturer) {
                        if ($row['description']) {
                            $manufacturer->description = $row['description'];
                        }
                        if ($row['url']) {
                            $manufacturer->url = $row['url'];
                        }
                        if ($row['image_name']) {
                            $manufacturer->image_name = $row['image_name'];
                        }
                        if ($row['seo_title']) {
                            $manufacturer->SEO_title = $row['seo_title'];
                        }
                        if ($row['seo_description']) {
                            $manufacturer->SEO_description = $row['seo_description'];
                        }
                        if ($row['seo_keywords']) {
                            $manufacturer->SEO_keywords = $row['seo_keywords'];
                        }
                        if ($manufacturer->update()) {
                            $successful_records++;
                        } else {
                            $failed_records++;
                        }
                    } else {
                        $newManufacturer = new Manufacturer();
                        $newManufacturer->name=$row['name'];
                        $newManufacturer->description = $row['description'];
                        $newManufacturer->url = $row['url'];
                        $newManufacturer->image_name = $row['image_name'];
                        $newManufacturer->SEO_title = $row['seo_title'];
                        $newManufacturer->SEO_description = $row['seo_description'];
                        $newManufacturer->SEO_keywords = $row['seo_keywords'];
                        if($newManufacturer->save()){
                            $successful_records++;
                        }else{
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
            $importRecord->module_name = 'Manufacturer';
            $importRecord->success_records = $successful_records . ' out of ' . $recordCounter . ' records successfully Imported.';
            $importRecord->failed_records = $failed_records;
            $importRecord->error = $errorMessage;
            $importRecord->save();
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }
}
