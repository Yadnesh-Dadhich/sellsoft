<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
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
            $users = [];
            $data = [
                [
                    'name' => 'yadnesh superadmin',
                    'email' => 'yadneshdadhich@gmail.com',
                    'password' => bcrypt('Support@2024'),
                    'email_verified_at' => date("Y-m-d H:i:s"),
                    'created_at' => date("Y-m-d H:i:s"),
                    'updated_at' => date("Y-m-d H:i:s")
                ],
            ];
            for ($i = 0; $i < count($data); $i++) {
                $db = User::where("name", $data[$i]['name'])->first();
                if (!$db) {
                    array_push($users, $data[$i]);
                }
            }
            User::insert($users);

            $user1 = User::where('email', '=', 'yadneshdadhich@gmail.com')->first();
            $role1 = Role::where('name', '=', 'Super Admin')->first();
            $roleUserExists = DB::table('model_has_roles')->where('model_id', '=', $user1->id)->first();
            if ($user1 && $role1 && !$roleUserExists) {
                DB::table('model_has_roles')
                    ->insert(['role_id' => $role1->id, 'model_type' => 'App\Models\User', 'model_id' => $user1->id]);
            }
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw new \Exception($e->getMessage());
        }
    }
}
