<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use App\Models\Permissions as UserPermissions;
use Spatie\Permission\Models\Permission;
use App\Http\Resources\Permissions as PermissionsResource;
use App\Http\Resources\PermissionsDropdown as PermissionsDropdownResource;
use Illuminate\Support\Facades\DB;

class PermissionsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if (auth()->user()->hasPermission('Permissions')) {
            try {
                $whereConditions = [];

                if (!empty($request->get('name'))) {
                    array_push($whereConditions, ['permissions.name', 'like', '%' . $request->get('name') . '%']);
                }
                // $permissions = UserPermissions::query()->paginate(env("ROW_PER_PAGE"));
                $permissions = DB::table('permissions')
                    ->select('permissions.*')
                    ->where($whereConditions)
                    ->paginate(config('app.row_per_page'));
                return new PermissionsResource($permissions);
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
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function allPermissions(Request $request)
    {
        if (auth()->user()->hasPermission('Permissions')) {
            try {
                $whereConditions = [];

                if (!empty($request->get('name'))) {
                    array_push($whereConditions, ['permissions.name', 'like', '%' . $request->get('name') . '%']);
                }
                $permissions = DB::table('permissions')
                    ->select('permissions.*')
                    ->where($whereConditions)
                    ->get();
                return new PermissionsResource($permissions);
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
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        if (auth()->user()->hasPermission('Permissions')) {
            try {
                DB::beginTransaction();
                $permissions = Permission::create(['name' => $request->post('name')]);
                DB::commit();
                return $permissions;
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

    public function update(Request $request, $id)
    {
        if (auth()->user()->hasPermission('Permissions')) {
            try {
                DB::beginTransaction();
                $permission = Permission::where('id', '=', $id)->first();
                $permission->name = request('permissionName');
                $permission->update();
                DB::commit();
                return response()->json([
                    'success' => true,
                    'message' => 'Permission Updated',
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

    public function delete($id)
    {
        if (auth()->user()->hasPermission('Permissions')) {
            try {
                DB::beginTransaction();
                $permission = Permission::where('id', '=', $id)->first();
                $permission->delete();
                DB::commit();
                return response()->json([
                    'success' => true,
                    'message' => 'Permission deleted',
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

    public function deleteMultiple(Request $request)
    {
        if (auth()->user()->hasPermission('Permissions')) {
            try {
                DB::beginTransaction();
                $permission = Permission::whereIn('id', $request)->delete();
                DB::commit();
                return response()->json([
                    'success' => true,
                    'message' => 'Permissions deleted',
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
}
