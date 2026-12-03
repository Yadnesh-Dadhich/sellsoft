<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use Illuminate\Support\Facades\DB;

class ParentCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        try {
            DB::beginTransaction();
            $category = [];
            $data = [
                [
                    'user_id' => 1,
                    'name' => 'Education',
                    'description' => 'Education',
                    'created_at' => date("Y-m-d H:i:s"),
                    'updated_at' => date("Y-m-d H:i:s"),
                    'is_active' => 1,
                    'parent_category_id' => 0,
                    'is_delete' => 0
                ],
                [
                    'user_id' => 1,
                    'name' => 'Food',
                    'description' => 'Food',
                    'created_at' => date("Y-m-d H:i:s"),
                    'updated_at' => date("Y-m-d H:i:s"),
                    'is_active' => 1,
                    'parent_category_id' => 0,
                    'is_delete' => 0
                ],
                [
                    'user_id' => 1,
                    'name' => 'Fruits',
                    'description' => 'Fruits',
                    'created_at' => date("Y-m-d H:i:s"),
                    'updated_at' => date("Y-m-d H:i:s"),
                    'is_active' => 1,
                    'parent_category_id' => 0,
                    'is_delete' => 0
                ],
                [
                    'user_id' => 1,
                    'name' => 'Electronics',
                    'description' => 'Electronics',
                    'created_at' => date("Y-m-d H:i:s"),
                    'updated_at' => date("Y-m-d H:i:s"),
                    'is_active' => 1,
                    'parent_category_id' => 0,
                    'is_delete' => 0
                ],
                [
                    'user_id' => 1,
                    'name' => 'Clothes',
                    'description' => 'Clothes',
                    'created_at' => date("Y-m-d H:i:s"),
                    'updated_at' => date("Y-m-d H:i:s"),
                    'is_active' => 1,
                    'parent_category_id' => 0,
                    'is_delete' => 0
                ]
            ];
            for ($i = 0; $i < count($data); $i++) {
                $db = Category::where("name", $data[$i]['name'])->first();
                if (!$db) {
                    array_push($category, $data[$i]);
                }
            }
            Category::insert($category);
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw new \Exception($e->getMessage());
        }
    }
}
