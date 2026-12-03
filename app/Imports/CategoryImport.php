<?php

namespace App\Imports;

use App\Models\Category;
use App\Models\ImportHistory;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Validator;

class CategoryImport implements ToCollection, WithHeadingRow
{
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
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
                        'image_path' => 'nullable|string',
                        'active' => 'nullable',
                        'parent' => 'nullable|string',
                    ];
                    $validator = Validator::make($rowArray, $rules);
                    if ($validator->fails()) {
                        $validationErrors = $validator->errors()->all();
                        $errorString = implode(',', $validationErrors);
                        $failed_records++;
                        array_push($errors, "Error On Line $recordCounter: $errorString");
                        continue;
                    }
                    $category = Category::where('name', '=', $row['name'])->first();
                    if ($category) {
                        $category->user_id = auth()->user()->id;
                        // print_r($->id);exit;
                        if ($row['description']) {
                            $category->description = $row['description'];
                        }
                        if ($row['image_path']) {
                            $category->image_path = $row['image_path'];
                        }
                        if ($row['active']) {
                            if ($row['active'] == 'Yes' || $row['active'] == 'yes' || $row['active'] == 'YES' || $row['active'] == 1) {
                                $category->is_active = 1;
                            } else {
                                $category->is_active = 0;
                            }
                        }
                        if ($row['parent']) {
                            $whereConditions = [
                                ['name', '=', $row['parent']],
                                ['parent_category_id', '=', 0]
                            ];
                            $parentCategory = Category::where($whereConditions)->first();
                            if ($parentCategory) {
                                $category->parent_category_id = $parentCategory->id;
                            } else {
                                array_push($errors, "Error On Line $recordCounter: Parent Category not found.");
                            }
                        }
                        if ($category->update()) {
                            $successful_records++;
                        } else {
                            $failed_records++;
                        }
                    } else {
                        $newCategory = new Category();
                        $newCategory->user_id = auth()->user()->id;
                        $newCategory->name = $row['name'];
                        $newCategory->description = $row['description'];
                        if ($row['image_path']) {
                            $newCategory->image_path = $row['image_path'];
                        }
                        if ($row['active']) {
                            if ($row['active'] == 'Yes' || $row['active'] == 'yes' || $row['active'] == 'YES' || $row['active'] == 1) {
                                $newCategory->is_active = 1;
                            } else {
                                $newCategory->is_active = 0;
                            }
                        }
                        if ($row['parent']) {
                            $whereConditions = [
                                ['name', '=', $row['parent']],
                                ['parent_category_id', '=', 0]
                            ];
                            $parentCategory = Category::where($whereConditions)->first();
                            if ($parentCategory) {
                                $newCategory->parent_category_id = $parentCategory->id;
                            } else {
                                array_push($errors, "Error On Line $recordCounter: Parent Category not found.");
                            }
                        } else if (!$row['parent']) {
                            $newCategory->parent_category_id = 0;
                        }
                        if ($newCategory->save()) {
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
            $importRecord->module_name = 'Category';
            $importRecord->success_records = $successful_records . ' out of ' . $recordCounter . ' records successfully Imported.';
            $importRecord->failed_records = $failed_records;
            $importRecord->error = $errorMessage;
            $importRecord->save();
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }
}
