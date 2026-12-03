<?php

namespace Database\Seeders;

use App\Models\StockLocation;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StockLocationSeeder extends Seeder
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
            $stockLocation = [];
            $data = [
                [
                    'address'=>'3rd Floor, New Ashoka building, New City',
                    'location_code'=>'DEF',
                    'stock_location'=>'Nashik',
                    'city'=>'Nashik',
                    'state'=>'Maharashtra',
                    'postal_code'=>'422010',
                    'country'=>'India',
                    'phone'=>'+789-123-456',
                    'is_active'=>1,
                    'is_delete'=>0,
                ]
            ];
            for ($i = 0; $i < count($data); $i++) {
                $db = StockLocation::where("stock_location", $data[$i]['location_code'])->first();
                if (!$db) {
                    array_push($stockLocation, $data[$i]);
                }
            }
            $locations = StockLocation::where('is_delete',0)->first();
            if(!$locations){
                StockLocation::insert($stockLocation);
            }
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw new \Exception($e->getMessage());
        }
    }
}
