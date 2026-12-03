<?php

namespace App\Imports;

use App\Models\Category;
use App\Models\Contact;
use App\Models\ImportHistory;
use App\Models\ItemMaster;
use App\Models\Manufacturer;
use App\Models\ProductCategory;
use App\Models\Vendor;
use Validator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class ProductsImport implements ToCollection, WithHeadingRow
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
                        'item_code' => 'required',
                        'item_name' => 'required|string',
                        'sales_start_date' => 'nullable|date',
                        'sales_end_date' => 'nullable|date',
                        'support_start_date' => 'nullable|date',
                        'support_expiry_date' => 'nullable|date',
                        'contact_name' => 'nullable|string',
                        'website' => 'nullable|string',
                        'manufacturer' => 'nullable|string',
                        'part_no' => 'nullable',
                        'vendor' => 'nullable|string',
                        'product_type' => 'nullable|string',
                        'unit_cost' => 'nullable|numeric',
                        'usage_unit' => 'nullable|string',
                        'qty_unit' => 'nullable|numeric',
                        'barcode' => 'nullable|alpha_num',
                        'ASIN' => 'nullable|alpha_num',
                        'FNSKU' => 'nullable|alpha_num',
                        'volume' => 'nullable|numeric',
                        'length' => 'nullable|numeric',
                        'width' => 'nullable|numeric',
                        'height' => 'nullable|numeric',
                        'weight_minor' => 'nullable|numeric',
                        'weight_major' => 'nullable|numeric',
                        'shipping_cost' => 'nullable|numeric',
                        'product_image' => 'nullable|string',
                        'product_description' => 'nullable|string',
                        'SEO_description' => 'nullable|string',
                        'SEO_keywords' => 'nullable|string',
                        'SEO_title' => 'nullable|string',
                    ];
                    $validator = Validator::make($rowArray, $rules);
                    if ($validator->fails()) {
                        $validationErrors = $validator->errors()->all();
                        $errorString = implode(',', $validationErrors);
                        $failed_records++;
                        array_push($errors, "Error On Line $recordCounter: $errorString");
                        continue;
                    }
                    $product = ItemMaster::where('item_code', '=', $row['item_code'])->first();
                    if ($product) {
                        if ($row['item_name']) {
                            $product->item_name = $row['item_name'];
                        }
                        if ($row['sales_start_date']) {
                            $product->sales_start_date = $row['sales_start_date'];
                        }
                        if ($row['sales_end_date']) {
                            $product->sales_end_date = $row['sales_end_date'];
                        }
                        if ($row['support_start_date']) {
                            $product->support_start_date = $row['support_start_date'];
                        }
                        if ($row['support_expiry_date']) {
                            $product->support_expiry_date = $row['support_expiry_date'];
                        }
                        if ($row['contact_name']) {
                            $contact = Contact::where('first_name', '=', $row['contact_name'])->first();
                            if (!$contact) {
                                $contact = Contact::where('last_name', '=', $row['contact_name'])->first();
                            } 
                            if(!$contact) {
                                $contact = Contact::where(DB::raw('CONCAT_WS(" ", first_name, last_name)'), '=', $row['contact_name'])->first();
                            }
                            if ($contact) {
                                $product->contact_name = $contact->id;
                            } else {
                                $failed_records++;
                                array_push($errors, "Error On Line $recordCounter: contact not found.");
                            }
                        }
                        if ($row['category']) {
                            $categoryArray = explode(',', $row['category']);
                            ProductCategory::where('product_id', '=', $product->id)->delete();
                            for ($i = 0; $i < sizeof($categoryArray); $i++) {
                                $category = Category::where('name', '=', $categoryArray[$i])->first();
                                if ($category) {
                                    $categoryItem = new ProductCategory();
                                    $categoryItem->product_id = $product->id;
                                    $categoryItem->category_id = $category->id;
                                    $categoryItem->save();
                                } else {
                                    array_push($errors, "Error On Line $recordCounter: $categoryArray[$i] Category not found.");
                                }
                            }
                        }
                        if ($row['website']) {
                            $product->website = $row['website'];
                        }
                        if ($row['manufacturer']) {
                            $manufacturer = Manufacturer::where('name', '=', $row['manufacturer'])->first();
                            if ($manufacturer) {
                                $product->manufacturer = $manufacturer->id;
                            } else {
                                $failed_records++;
                                array_push($errors, "Error On Line $recordCounter: Manufacturer not found.");
                            }
                        }
                        if ($row['part_no']) {
                            $product->part_no = $row['part_no'];
                        }
                        if ($row['vendor']) {
                            $vendor = Vendor::where('name', '=', $row['vendor'])->first();
                            if ($vendor) {
                                $product->vendor = $vendor->id;
                            } else {
                                $failed_records++;
                                array_push($errors, "Error On Line $recordCounter: Vendor not found.");
                            }
                        }
                        if ($row['product_type']) {
                            $product->product_type = $row['product_type'];
                        }
                        if ($row['unit_cost']) {
                            $product->unit_cost = $row['unit_cost'];
                        }
                        if ($row['usage_unit']) {
                            $product->usage_unit = $row['usage_unit'];
                        }
                        if ($row['qty_unit']) {
                            $product->qty_unit = $row['qty_unit'];
                        }
                        if ($row['barcode']) {
                            $product->barcode = $row['barcode'];
                        }
                        if ($row['asin']) {
                            $product->ASIN = $row['asin'];
                        }
                        if ($row['fnsku']) {
                            $product->FNSKU = $row['fnsku'];
                        }
                        if ($row['volume']) {
                            $product->volume = $row['volume'];
                        }
                        if ($row['length']) {
                            $product->length = $row['length'];
                        }
                        if ($row['width']) {
                            $product->width = $row['width'];
                        }
                        if ($row['height']) {
                            $product->height = $row['height'];
                        }
                        if ($row['weight_minor']) {
                            $product->weight_minor = $row['weight_minor'];
                        }
                        if ($row['weight_major']) {
                            $product->weight_major = $row['weight_major'];
                        }
                        if ($row['shipping_cost']) {
                            $product->shipping_cost = $row['shipping_cost'];
                        }
                        if ($row['product_image']) {
                            $product->product_image = $row['product_image'];
                        }
                        if ($row['product_description']) {
                            $product->product_description = $row['product_description'];
                        }
                        if ($row['seo_description']) {
                            $product->SEO_description = $row['seo_description'];
                        }
                        if ($row['seo_keywords']) {
                            $product->SEO_keywords = $row['seo_keywords'];
                        }
                        if ($row['seo_title']) {
                            $product->SEO_title = $row['seo_title'];
                        }
                        if ($row['item_name']) {
                            $product->update();
                            $successful_records++;
                        } else {
                            $failed_records++;
                        }
                    } else {
                        $newProduct = new ItemMaster();
                        $newProduct->item_code = $row['item_code'];
                        $newProduct->item_name = $row['item_name'];
                        $newProduct->sales_start_date = $row['sales_start_date'];
                        $newProduct->sales_end_date = $row['sales_end_date'];
                        $newProduct->support_start_date = $row['support_start_date'];
                        $newProduct->support_expiry_date = $row['support_expiry_date'];
                        if ($row['contact_name']) {
                            $contact = Contact::where('first_name', '=', $row['contact_name'])->first();
                            if (!$contact) {
                                $contact = Contact::where('last_name', '=', $row['contact_name'])->first();
                            }
                            if(!$contact) {
                                $contact = Contact::where(DB::raw('CONCAT_WS(" ", first_name, last_name)'), '=', $row['contact_name'])->first();
                            }
                            if ($contact) {
                                $newProduct->contact_name = $contact->id;
                            } else {
                                $failed_records++;
                                array_push($errors, "Error On Line $recordCounter: contact not found.");
                            }
                        }
                        $newProduct->website = $row['website'];
                        if ($row['manufacturer']) {
                            $manufacturer = Manufacturer::where('name', '=', $row['manufacturer'])->first();
                            if ($manufacturer) {
                                $newProduct->manufacturer = $manufacturer->id;
                            } else {
                                $failed_records++;
                                array_push($errors, "Error On Line $recordCounter: Manufacturer not found.");
                            }
                        }
                        $newProduct->part_no = $row['part_no'];
                        if ($row['vendor']) {
                            $vendor = Vendor::where('name', '=', $row['vendor'])->first();
                            if ($vendor) {
                                $newProduct->vendor = $vendor->id;
                            } else {
                                $failed_records++;
                                array_push($errors, "Error On Line $recordCounter: Vendor not found.");
                            }
                        }
                        $newProduct->product_type = $row['product_type'];
                        $newProduct->unit_cost = $row['unit_cost'];
                        $newProduct->usage_unit = $row['usage_unit'];
                        $newProduct->qty_unit = $row['qty_unit'];
                        $newProduct->barcode = $row['barcode'];
                        $newProduct->ASIN = $row['asin'];
                        $newProduct->FNSKU = $row['fnsku'];
                        $newProduct->volume = $row['volume'];
                        $newProduct->length = $row['length'];
                        $newProduct->width = $row['width'];
                        $newProduct->height = $row['height'];
                        $newProduct->weight_minor = $row['weight_minor'];
                        $newProduct->weight_major = $row['weight_major'];
                        $newProduct->shipping_cost = $row['shipping_cost'];
                        $newProduct->product_image = $row['product_image'];
                        $newProduct->product_description = $row['product_description'];
                        $newProduct->SEO_description = $row['seo_description'];
                        $newProduct->SEO_keywords = $row['seo_keywords'];
                        $newProduct->SEO_title = $row['seo_title'];
                        if ($row['item_name'] && $row['item_code']) {
                            $newProduct->save();
                            if ($row['category']) {
                                $categoryArray = explode(',', $row['category']);
                                for ($i = 0; $i < sizeof($categoryArray); $i++) {
                                    $category = Category::where('name', '=', $categoryArray[$i])->first();
                                    if ($category) {
                                        $categoryItem = new ProductCategory();
                                        $categoryItem->product_id = $newProduct->id;
                                        $categoryItem->category_id = $category->id;
                                        $categoryItem->save();
                                    } else {
                                        array_push($errors, "Error On Line $recordCounter: $categoryArray[$i] Category not found.");
                                    }
                                }
                            }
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
            $importRecord->module_name = 'Products';
            $importRecord->success_records = $successful_records . ' out of ' . $recordCounter . ' records successfully Imported';
            $importRecord->failed_records = $failed_records;
            $importRecord->error = $errorMessage;
            $importRecord->save();
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }
}
