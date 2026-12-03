<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Http\Resources\User as UserResource;
use App\Notifications\ForgotPassword;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Str;

class ForgotpasswordController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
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

    public function forgotPassword(Request $request)
    {
        try {
            $user = User::where('email', $request->email)->first();
            if ($user) {
                $token = Str::random(64);
                DB::table('password_resets')->insert(
                    ['email' => $request->email, 'token' => $token, 'created_at' => Carbon::now()]
                );
                $user->reset_password_token = $token;
                $user->notify(new ForgotPassword($user));
            }
            return new UserResource($user);
        } catch (\Exception $e) {
            return $e;
        }
    }

    public function validateResetPasswordToken(Request $request)
    {
        try {
            $result = [];
            $db = DB::table('password_resets');
            $db->select('password_resets.email', 'password_resets.token', 'password_resets.created_at');
            $db->where([
                'password_resets.email' => !empty($request->email) ? base64_decode($request->email) : base64_decode($request->userEmail),
                'password_resets.token' => !empty($request->token) ? $request->token : $request->resetPasswordToken
            ]);
            $db->orderBy('password_resets.created_at', 'DESC');
            $tokenResult = $db->first();
            return $tokenResult ? $tokenResult : $result;
        } catch (\Exception $e) {
            return $e;
        }
    }

    public function resetPassword(Request $request)
    {
        try {
            DB::beginTransaction();
            if ($this->validateResetPasswordToken($request)) {
                $userEmail = base64_decode($request->userEmail);
                $userObject = User::where('email', $userEmail)->first();
                $userObject->password = bcrypt($request->userPassword);
                $userObject->email_verified_at = Carbon::now();
                $userObject->save();

                DB::table('password_resets')->where('email', $userEmail)->delete();
                DB::commit();
                return new UserResource($userObject);
            } else {
                DB::commit();
                return new UserResource(new User);
            }
        } catch (\Exception $e) {
            DB::rollBack();
            return $e;
        }
    }

    public function validateEmailPasswordToken(Request $request)
    {
        try {
            $result = [];
            $db = DB::table('password_resets');
            $db->select('password_resets.email', 'password_resets.token', 'password_resets.created_at');
            $db->where([
                'password_resets.email' => !empty($request->email) ? base64_decode($request->email) : base64_decode($request->userEmail),
                'password_resets.token' => !empty($request->token) ? $request->token : $request->resetPasswordToken
            ]);
            $db->orderBy('password_resets.created_at', 'DESC');
            $tokenResult = $db->first();
            if ($tokenResult) {
                $userObject = User::where('email', base64_decode($request->email))->first();
                $userObject->email_verified_at = date('Y-m-d H:i:s');
                $userObject->save();
            }
            return $tokenResult ? $tokenResult : $result;
        } catch (\Exception $e) {
            return $e;
        }
    }
}
