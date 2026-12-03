<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ImportHistoryResource;
use App\Models\ImportHistory;
use Illuminate\Http\Request;

class ImportHistoryController extends Controller
{
    public function index(Request $request,$module)
    {
        if (auth()->user()->hasPermission('Import')) {
            try {
                $whereConditions = [
                    ['module_name','=',$module]
                ];

                if (!empty(request('userName'))) {
                    array_push($whereConditions, ['uploaded_by_user_name', 'like', '%' . trim(request('userName')) . '%']);
                }
                if (!empty(request('uploadDate'))) {
                    array_push($whereConditions, ['upload_date', 'like', '%' . trim(request('uploadDate')) . '%']);
                }

                $importHistory = ImportHistory::where($whereConditions)->orderBy('id', 'DESC')->paginate(config('app.row_per_page'));

                return new ImportHistoryResource($importHistory);
            } catch (\Exception $e) {
                return response()->json([
                    'success' => false,
                    'message' => 'Something went wrong, Please try again after sometime or Contact The Support Team.',
                    'error'=>$e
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
