<?php

namespace Database\Seeders;

use App\Models\Role as userRole;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RolesSeeder extends Seeder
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
            $roles = [];
            $data = [
                [
                    'name' => 'Super Admin',
                    'guard_name' => 'web',
                    'created_at' => date("Y-m-d H:i:s"),
                    'updated_at' => date("Y-m-d H:i:s")
                ],
                [
                    'name' => 'Admin',
                    'guard_name' => 'web',
                    'created_at' => date("Y-m-d H:i:s"),
                    'updated_at' => date("Y-m-d H:i:s")
                ],
                [
                    'name' => 'Finance',
                    'guard_name' => 'web',
                    'created_at' => date("Y-m-d H:i:s"),
                    'updated_at' => date("Y-m-d H:i:s")
                ],
                [
                    'name' => 'HR',
                    'guard_name' => 'web',
                    'created_at' => date("Y-m-d H:i:s"),
                    'updated_at' => date("Y-m-d H:i:s")
                ],
                [
                    'name' => 'Application User',
                    'guard_name' => 'web',
                    'created_at' => date("Y-m-d H:i:s"),
                    'updated_at' => date("Y-m-d H:i:s")
                ]
            ];
            for ($i = 0; $i < count($data); $i++) {
                $db = userRole::where("name", $data[$i]['name'])->first();
                if (!$db) {
                    array_push($roles, $data[$i]);
                }
            }
            userRole::insert($roles);

            $superAdminPermissionslist =
                [
                    'Add User','Edit User','Delete User','Add Role','Edit Role','Delete Role','Dashboard','Masters','Category','Users',
                    'Roles','Add Category','Edit Category','Delete Category','Permissions','Import User','Export User','My Profile','Order History','Add Sales Order',
                    'Edit Sales Order','Delete Sales Order','Sales Order List','Sales Order Shipping','Add Item','Item Master','Edit Item','Import Item','Export Item','Delete Item','Vendor','Add vendor',
                    'edit vendor','delete vendor','Contact','Add Contact','Edit Contact','Delete Contact','Manufacturer','Add Manufacturer','Edit Manufacturer','Delete Manufacturer','Import',
                    'Import Contact','Import Vendor','Import Manufacturer','Import Category','Export','Export Contacts','Export Vendors','Export Manufacturers','Export Category','Organization','Invoice List',
                    'stock location','stock location add','stock location edit','stock location delete','stock location import','stock location export','Pricebook','Pricebook Add','Pricebook Edit','Pricebook Delete','Pricebook Import',
                    'Pricebook Export','PurchaseOrder','PurchaseOrder Add','PurchaseOrder Edit','PurchaseOrder Delete','PurchaseOrder Import','PurchaseOrder Export','PurchaseOrder Receive','Carrier','Carrier Add','Carrier Edit',
                    'Carrier Delete','Settings','Settings History','Quotation','Quotation Add','Quotation Edit','Quotation Delete','Matrix','Matrix Add','Matrix Edit','Matrix Delete',
                    'Matrix Items','Matrix Items Edit','Reports','Inventory History','Deleted User','Deleted Category','Deleted Carrier','Deleted Shipping Method','Deleted Vendor','Deleted Contact','Deleted Manufacturer',
                    'Deleted Stock Location','Deleted Products','Deleted Pricebook','Deleted Matrix','Deleted Sales Order','Deleted Purchase Order',
                ];
            $roleSuperAdmin = Role::where('name', '=', 'Super Admin')->first();
            $roleSuperAdmin->givePermissionTo($superAdminPermissionslist);

            $adminPermissionList =
                [
                    "Add User", "Edit User", "Delete User", "Dashboard", "Masters", "Category", "Users", "Add Category", "Edit Category", "Delete Category",
                    "Permissions", "Import User", "Export User"
                ];
            $roleAdmin = Role::where('name', '=', 'Admin')->first();
            $roleAdmin->givePermissionTo($adminPermissionList);

            $financePermissionList =
                [
                    "Edit Role", "Delete Role", "Dashboard", "Masters", "Category", "Users"
                ];

            $roleFinance = Role::where('name', '=', 'Finance')->first();
            $roleFinance->givePermissionTo($financePermissionList);

            $hrPermissionList =
                [
                    "Dashboard", "Masters", "Category", "My Profile"
                ];
            $roleHR = Role::where('name', '=', 'HR')->first();
            $roleHR->givePermissionTo($hrPermissionList);

            $applicationUserPermissionsList =
                [
                    "Dashboard", "Masters", "Category", "Add Category", "Edit Category", "Delete Category", "My Profile"
                ];
            $roleApplicationUser = Role::where('name', '=', 'Application User')->first();
            $roleApplicationUser->givePermissionTo($applicationUserPermissionsList);
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw new \Exception($e->getMessage());
        }
    }
}
