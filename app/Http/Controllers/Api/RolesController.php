<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Config;
use Illuminate\Http\Request;
use App\Models\Role as UserRole;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Http\Resources\Role as RoleResource;
use Validator;
use Illuminate\Support\Facades\DB;

class RolesController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if (auth()->user()->hasPermission('Roles')) {
            try {
                $whereConditions = [['guard_name', '=', 'web']];
                if (!empty($request->get('name'))) {
                    array_push($whereConditions, ['roles.name', 'like', '%' . $request->get('name') . '%']);
                }
                if (!empty($request->get('dropdown'))) {
                    $roles = DB::table('roles')->select('roles.*')->where($whereConditions)->get();
                } else {
                    $roles = DB::table('roles')->select('roles.*')->where($whereConditions)->paginate(config('app.row_per_page'));
                }
                return new RoleResource($roles);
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
                'message' => "Invalid Role Permissions"
            ], 200);
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        if (auth()->user()->hasPermission('Add Role')) {
            try {
                DB::beginTransaction();
                $role = Role::create(['name' => $request->post('name')]);
                DB::commit();
                return new RoleResource($role);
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

    /**
     * List all permissions by role name
     *
     * @return \Illuminate\Http\Response
     */
    public function permissionsByRoleName(Request $request, $rolename)
    {
        if (auth()->user()->hasPermission('Roles') && auth()->user()->hasPermission('Permissions')) {
            try {
                $role = Role::findByName($rolename);
                $permissions = $role->permissions->pluck('name');
                return new RoleResource($permissions);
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

    /**
     * assign permission to role
     *
     * @return \Illuminate\Http\Response
     */
    public function assignPermission(Request $request)
    {
        if (auth()->user()->hasPermission('Roles') && auth()->user()->hasPermission('Permissions')) {
            try {
                DB::beginTransaction();
                $role = Role::findByName($request->post('selected_role'));
                $permission = Permission::findByName($request->post('selected_permission'));
                $role->givePermissionTo($permission);
                DB::commit();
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

    /**
     * remove permission from role
     *
     * @return \Illuminate\Http\Response
     */
    public function removePermission(Request $request)
    {
        if (auth()->user()->hasPermission('Roles') && auth()->user()->hasPermission('Permissions')) {
            try {
                DB::beginTransaction();
                $role = Role::findByName($request->post('selected_role'));
                $permission = Permission::findByName($request->post('selected_permission'));
                $role->revokePermissionTo($permission);
                DB::commit();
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

    public function edit(Request $request, $id)
    {
        if (auth()->user()->hasPermission('Edit Role')) {
            try {
                DB::beginTransaction();
                $rules = [
                    'name' => 'required'
                ];

                $validator = Validator::make($request->all(), $rules);
                if ($validator->fails()) {
                    return response()->json($validator->errors(), 400);
                }

                $token = UserRole::find($id);
                if (is_null($token)) {
                    return response()->json('Record not found!', 404);
                }
                if ($token) {
                    $token->update([
                        'name' => $request->post('name')
                    ]);
                    DB::commit();
                    return response()->json([
                        "success" => true,
                        "message" => "Record successfully updated",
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

    public function delete(Request $request, $id)
    {
        if (auth()->user()->hasPermission('Delete Role')) {
            try {
                DB::beginTransaction();
                $token = UserRole::find($id);
                if (is_null($token)) {
                    return response()->json('Record not found!', 404);
                }

                if ($token) {
                    $token->is_delete = 1;
                    $token->save();
                    DB::commit();
                    return response()->json([
                        "success" => true,
                        "message" => "Record successfully deleted",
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
}
