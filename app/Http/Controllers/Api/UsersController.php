<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Config;
use Illuminate\Http\Request;
use App\Models\User;
use Spatie\Permission\Models\Role;
use App\Http\Resources\User as UserResource;
use JWTAuth;
use Illuminate\Support\Facades\DB;
use Excel;
use App\Exports\UsersExport;
use Validator;

class UsersController extends Controller
{
    public function getAllUsers(Request $request)
    {
        if (auth()->user()->hasPermission('Users')) {
            try {
                $whereConditions = [];
                if (!empty($request->get('name'))) {
                    array_push($whereConditions, ['users.name', 'like', '%' . $request->get('name') . '%']);
                }
                if (!empty($request->get('email'))) {
                    array_push($whereConditions, ['users.email', 'like', '%' . $request->get('email') . '%']);
                }
                if (!empty($request->get('role'))) {
                    array_push($whereConditions, ['roles.name', 'like', '%' . $request->get('role') . '%']);
                }
                if(!empty($request->get('deleted'))){
                    array_push($whereConditions, ['users.is_delete', '=', 1]);
                }else{
                    array_push($whereConditions, ['users.is_delete', '=', 0]);
                }

                $users = DB::table('users')
                    ->leftJoin('model_has_roles', 'model_has_roles.model_id', '=', 'users.id')
                    ->leftJoin('roles', 'roles.id', '=', 'model_has_roles.role_id')
                    ->select('users.*', 'roles.name as rolename')
                    ->where($whereConditions)
                    ->paginate(config('app.row_per_page'));
                return new UserResource($users);
            } catch (\Exception $e) {
                return response()->json([
                    'success' => false,
                    'message' => 'Something went wrong, Please try again after sometime or Contact The Support Team.',
                    'error' => $e->getMessage(),
                ], 500);
            }
        } else {
            return response()->json([
                'success' => true,
                'message' => "Invalid Permissions"
            ], 200);
        }
    }

    public function getUserById(Request $request, $id)
    {
        if (auth()->user()->hasPermission('Users')) {
            try {
                $user = User::where('users.id', $id)->leftJoin('model_has_roles', 'model_has_roles.model_id', '=', 'users.id')
                    ->leftJoin('roles', 'roles.id', '=', 'model_has_roles.role_id')
                    ->select('users.*', 'roles.name as rolename')->first();
                return new UserResource($user);
            } catch (\Exception $e) {
                return response()->json([
                    'success' => false,
                    'message' => 'Something went wrong, Please try again after sometime or Contact The Support Team.',
                    'error' => $e->getMessage(),
                ], 500);
            }
        } else {
            return response()->json([
                'success' => true,
                'message' => "Invalid Permissions"
            ], 200);
        }
    }

    public function updateUser(Request $request, $id)
    {
        if (auth()->user()->hasPermission('Edit User')) {
            try {
                DB::beginTransaction();

                $rules = [
                    'name' => 'required|string|between:2,100',
                    'email' => 'required|string|email|max:100',
                    'role' => 'required'
                ];
                $validator = Validator::make($request->all(), $rules);
                if ($validator->fails()) {
                    return response()->json($validator->errors(), 400);
                }

                $duplicateEmail = User::where([['email', '=', $request->email], ['id', '!=', $id]])->first();
                if ($duplicateEmail) {
                    return response()->json(['email' => ['The email is already taken']], 400);
                }

                User::where('id', $id)->update([
                    'name' => $request->name,
                    'email' => $request->email
                ]);
                $user = User::where('id', $id)->first();

                $roleNames = $user->getRoleNames();
                if (!empty($roleNames)) {
                    foreach ($roleNames as $key => $roleName) {
                        $user->removeRole($roleName);
                    }
                }

                if (!empty($request->role)) {
                    $role = Role::findByName($request->role);
                    $user->assignRole($role);
                }
                DB::commit();
                return new UserResource($user);
            } catch (\Exception $e) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Something went wrong, Please try again after sometime or Contact The Support Team.',
                    'error' => $e->getMessage(),
                ], 500);
            }
        } else {
            return response()->json([
                'success' => true,
                'message' => "Invalid Permissions"
            ], 200);
        }
    }

    public function deleteUser(Request $request, $id)
    {
        if (auth()->user()->hasPermission('Delete User')) {
            try {
                DB::beginTransaction();
                User::where('id', $id)->update([
                    'is_active' => 0,
                    'is_delete' => 1
                ]);
                $user = User::where('id', $id)->first();
                DB::commit();
                return new UserResource($user);
            } catch (\Exception $e) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Something went wrong, Please try again after sometime or Contact The Support Team.',
                    'error' => $e->getMessage(),
                ], 500);
            }
        } else {
            return response()->json([
                'success' => true,
                'message' => "Invalid Permissions"
            ], 200);
        }
    }

    public function deleteAll(Request $request)
    {
        if (auth()->user()->hasPermission('Delete User')) {
            try {
                DB::beginTransaction();
                if (!empty($request->source)) {
                    DB::table('users')->whereIn('id', $request->source)->update(array(
                        "is_active" => 0,
                        "is_delete" => 1
                    ));
                    DB::commit();
                    return response()->json([
                        "success" => true,
                        "message" => "Record successfully deleted",
                    ]);
                } else {
                    return response()->json([
                        "success" => false,
                        "message" => "Id not found",
                    ]);
                }
            } catch (\Exception $e) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Something went wrong, Please try again after sometime or Contact The Support Team.',
                    'error' => $e->getMessage(),
                ], 500);
            }
        } else {
            return response()->json([
                'success' => true,
                'message' => "Invalid Permissions"
            ], 200);
        }
    }

    public function export(Request $request)
    {
        try {
            return Excel::store(new UsersExport(
                $request->post('name'),
                $request->post('email'),
                $request->post('role')
            ), 'public/export_excel/UsersExport.xlsx');
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong, Please try again after sometime or Contact The Support Team.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function myProfile(Request $request)
    {
        if (auth()->user()->hasPermission('My Profile')) {
            try {
                $user = User::where('id', auth()->user()->id)->first();
                return new UserResource($user);
            } catch (\Exception $e) {
                return response()->json([
                    'success' => false,
                    'message' => 'Something went wrong, Please try again after sometime or Contact The Support Team.',
                    'error' => $e->getMessage(),
                ], 500);
            }
        } else {
            return response()->json([
                'success' => true,
                'message' => "Invalid Permissions"
            ], 200);
        }
    }

    public function restoreUser(Request $request, $id)
    {
        if (auth()->user()->hasPermission('Deleted User')) {
            try {
                DB::beginTransaction();
                User::where('id', $id)->update([
                    'is_delete' => 0
                ]);

                DB::commit();
                return response()->json([
                    'success' => true,
                    'message' => 'Record Succesfully Restored.',
                ], 200);
            } catch (\Exception $e) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Something went wrong, Please try again after sometime or Contact The Support Team.',
                    'error' => $e->getMessage(),
                ], 500);
            }
        } else {
            return response()->json([
                'success' => true,
                'message' => "Invalid Permissions"
            ], 200);
        }
    }

    public function changePassword(Request $request)
    {
        if (auth()->user()->hasPermission('My Profile')) {
            try {
                DB::beginTransaction();
                //validation rule
                $rules = [
                    'password' => 'required|max:20'
                ];
                $validator = Validator::make($request->all(), $rules);
                if ($validator->fails()) {
                    return response()->json($validator->errors(), 400);
                }

                $user = User::where('id', auth()->user()->id)->first();
                $user->password = bcrypt($request->password);
                $user->save();

                DB::commit();

                return response()->json([
                    'success' => true,
                    'category' => $user,
                    'message' => "Password updated"
                ], 200);
            } catch (\Exception $e) {
                DB::rollback();
                return response()->json([
                    'success' => false,
                    'message' => 'Something went wrong, Please try again after sometime or Contact The Support Team.',
                    'error' => $e,
                ], 500);
            }
        } else {
            return response()->json([
                'success' => true,
                'message' => "Invalid Permissions"
            ], 200);
        }
    }

    public function usersList()
    {
        try {
            $whereConditions = [['is_delete', '=', 0]];
            $users = DB::table('users')->select('*')->where($whereConditions)->get();
            return new UserResource($users);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong, Please try again after sometime or Contact The Support Team.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
