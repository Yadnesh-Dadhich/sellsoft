<?php

namespace App\Http\Controllers\Api;

use App\Events\UserCreateEvent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;
use App\Models\User;
use Spatie\Permission\Models\Role;
use App\Http\Resources\User as UserResource;
use JWTAuth;
use Illuminate\Support\Facades\DB;
use App\Notifications\NotifyRegistration;
use Carbon\Carbon;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        try {
            DB::beginTransaction();
            $validator = Validator::make($request->all(), [
                'email' => 'required|email',
                'password' => 'required',
            ]);

            if ($validator->fails()) {
                return response()->json($validator->errors(), 422);
            }

            $userObject = User::where('email', $request->email)->first();
            if (!$userObject->hasVerifiedEmail()) {
                return response()->json(['error' => 'Unauthorized'], 401);
            }

            if (!$token = JWTAuth::attempt($validator->validated())) {
                return response()->json(['error' => 'Unauthorized'], 401);
            }

            $var = $this->createNewToken($token);
            DB::commit();
            return $var;
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong, Please try again after sometime or Contact The Support Team.',
                'error' => $e
            ], 500);
        }
    }

    public function register(Request $request)
    {
        try {
            DB::beginTransaction();
            $validator = Validator::make($request->all(), [
                'name' => 'required|string|between:2,100',
                'email' => 'required|string|email|max:100|unique:users',
                'password' => 'required|confirmed|',
            ]);

            if ($validator->fails()) {
                return response()->json($validator->errors(), 400);
            }

            $token = Str::random(64);
            $user = User::create(array_merge(
                $validator->validated(),
                [
                    'password' => bcrypt($request->password),
                    // 'email_verified_at' => date('Y-m-d H:i:s'),
                ]
            ));
            DB::table('password_resets')->insert(
                ['email' => $request->email, 'token' => $token, 'created_at' => Carbon::now()]
            );
            UserCreateEvent::dispatch($user);

            // $user->reset_password_token = $token;
            // $user->notify(new NotifyRegistration($user));

            if (!empty($request->role)) {
                $role = Role::findByName($request->role);
                $user->assignRole($role);
            }

            if (empty($request->role)) {
                $role = Role::findByName('Application User');
                $user->assignRole($role);
            }

            if (!$token = JWTAuth::attempt($request->only('email', 'password'))) {
                return response()->json(['error' => 'Unauthorized'], 401);
            }
            $var = $this->createNewToken($token);
            DB::commit();
            return $var;
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong, Please try again after sometime or Contact The Support Team.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    protected function createNewToken($token)
    {
        try {
            DB::beginTransaction();
            $loggedInUser = auth()->user();

            // get role name
            $user = DB::table('users')
                ->leftJoin('model_has_roles', 'model_has_roles.model_id', '=', 'users.id')
                ->leftJoin('roles', 'roles.id', '=', 'model_has_roles.role_id')
                ->where('users.id', $loggedInUser->id)
                ->select('users.*', 'roles.name as rolename')->first();

            // get permissions using role name
            $permissions = [];
            if (!empty($user->rolename)) {
                $role = Role::findByName($user->rolename);
                $permissions = $role->permissions->pluck('name');
            }
            DB::commit();
            return response()->json([
                'access_token' => $token,
                'token_type' => 'bearer',
                'user' => $loggedInUser,
                'rolename' => $user->rolename,
                'permissions' => $permissions
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong, Please try again after sometime or Contact The Support Team.',
                'error' => $e
            ], 500);
        }
    }

    public function getUser(Request $request)
    {
        try {
            return response()->json($request->user());
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong, Please try again after sometime or Contact The Support Team.',
                'error' => $e
            ], 500);
        }
    }

    public function refresh()
    {
        try {
            return $this->createNewToken(auth()->refresh());
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong, Please try again after sometime or Contact The Support Team.',
                'error' => $e
            ], 500);
        }
    }

    public function isValidEmail(Request $request)
    {
        try {
            $userObject = User::where('email', $request->email)->first();
            return new UserResource($userObject);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong, Please try again after sometime or Contact The Support Team.',
                'error' => $e
            ], 500);
        }
    }
}
