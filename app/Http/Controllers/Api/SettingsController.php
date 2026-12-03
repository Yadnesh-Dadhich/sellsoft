<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\SettingsHistoryResource;
use App\Models\Setting;
use App\Models\SettingsHistory;
use Database\Seeders\SettingsSeeder;
use Illuminate\Support\Facades\DB;

class SettingsController extends Controller
{
    public function index()
    {
        if (auth()->user()->hasPermission('Settings')) {
            try {
                $settings = Setting::first();
                return response()->json([
                    'success' => true,
                    'settings' => $settings
                ], 200);
            } catch (\Exception $e) {
                return response()->json([
                    'success' => false,
                    'message' => 'Something went wrong, Please try again after sometime or Contact The Support Team.',
                ], 500);
            }
        } else {
            return response()->json([
                'success' => true,
                'message' => "Invalid Permissions"
            ], 200);
        }
    }

    public function update(Request $request)
    {
        if (auth()->user()->hasPermission('Settings')) {
            try {
                DB::beginTransaction();
                $oldSettings = Setting::first();
                $oldSettingsString = '';
                $changedSettingsString = '';

                $updatedSettings = [];
                if($oldSettings){
                    $columns = DB::getSchemaBuilder()->getColumnListing('settings');
                    for ($i = 0; $i < sizeof($columns); $i++) {
                        if ($columns[$i] != 'id') {
                            if (request($columns[$i]) != $oldSettings[$columns[$i]]) {
                                $oldSettingsString = $oldSettingsString . $columns[$i] . ' = ' . $oldSettings[$columns[$i]] . ',';
                                $changedSettingsString = $changedSettingsString . $columns[$i] . ' = ' . request($columns[$i]) . ',';
                                array_push($updatedSettings, $columns[$i]);
                            }
                        }
                    }

                    $settings = Setting::first();
                    for ($j = 0; $j < sizeof($updatedSettings); $j++) {
                        $settings[$updatedSettings[$j]] = request($updatedSettings[$j]);
                    }
                    $settings->update();

                    if (sizeof($updatedSettings) > 0) {
                        $settingsHistory = new SettingsHistory();
                        $settingsHistory->changed_by_user_id = auth()->user()->id;
                        $settingsHistory->changed_by_user_name = auth()->user()->name;
                        $settingsHistory->old_settings = $oldSettingsString;
                        $settingsHistory->new_settings = $changedSettingsString;
                        $settingsHistory->date = date('Y-m-d h:i:s');
                        $settingsHistory->save();
                    }
                }else{
                    $settings = Setting::insert([
                        'kit_splitting' => $request->kit_splitting ? 1 : 0,
                        'assembly_splitting' => $request->assembly_splitting ? 1 : 0,
                        'auto_generate_barcode' => $request->auto_generate_barcode ? 1 : 0,
                        'auto_generate_product_code' => $request->auto_generate_product_code ? 1 : 0
                    ]);
                }
                DB::commit();
                return response()->json([
                    'success' => true,
                    'message' => "Settings Updated"
                ], 201);
            } catch (\Exception $e) {
                DB::rollback();
                return response()->json([
                    'success' => false,
                    'message' => 'Something went wrong, Please try again after sometime or Contact The Support Team.',
                ], 500);
            }
        } else {
            return response()->json([
                'success' => true,
                'message' => "Invalid Permissions"
            ], 200);
        }
    }

    public function history(Request $request)
    {
        if (auth()->user()->hasPermission('Settings History')) {
            try {
                $whereConditions = [];

                if (!empty(request('userName'))) {
                    array_push($whereConditions, ['changed_by_user_name', 'like', '%' . trim(request('userName')) . '%']);
                }
                if (!empty(request('date'))) {
                    array_push($whereConditions, ['date', 'like', '%' . trim(request('date')) . '%']);
                }

                $settingsHistory = SettingsHistory::where($whereConditions)->orderBy('id', 'DESC')->paginate(config('app.row_per_page'));

                return new SettingsHistoryResource($settingsHistory);
            } catch (\Exception $e) {
                return response()->json([
                    'success' => false,
                    'message' => 'Something went wrong, Please try again after sometime or Contact The Support Team.',
                    'error' => $e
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
