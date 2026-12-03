<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // \App\Models\User::factory(10)->create();
        $category = DB::table('category')->select('parent_category_id')->where('parent_category_id', '=', 0)->pluck('parent_category_id');
        if (!sizeof($category)) {
            $this->call(ParentCategorySeeder::class);
        }

        $permissions = DB::table('permissions')->select('name')->pluck('name');
        if (!sizeof($permissions)) {
            $this->call(PermissionSeeder::class);
            $permissions = DB::table('permissions')->select('name')->pluck('name');
        }

        $roles = DB::table('roles')->select('name')->pluck('name');
        if (!sizeof($roles) && sizeof($permissions)) {
            $this->call(RolesSeeder::class);
            $roles = DB::table('roles')->select('name')->pluck('name');
        }

        $users = DB::table('users')->select('name')->pluck('name');
        if (sizeof($permissions) && sizeof($roles) && !sizeof($users)) {
            $this->call(UserSeeder::class);
        }

        //Stock Locations Seeder
        $this->call(StockLocationSeeder::class);

        //Setting Seeder
        $this->call(SettingsSeeder::class);
    }
}
