<?php

namespace App\Imports;

use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithUpserts;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;

use App\Models\Stages;
use App\Models\SarfaesiAct;
use App\Models\SarfaesiActStages;
use App\Models\AuditLog;
use App\Models\ImportCases;
use App\Models\ImportCasesErrorLog;

class PendingBillsImport implements ToCollection, WithHeadingRow
{
    public function __construct($uploadfilename)
    {
        $this->uploadfilename = $uploadfilename;
    }

    public function collection(Collection $rows)
    {
        try {
            $totalExcelRecords = 0;
            $updated_records = 0;
            
            $loggedInUser = auth()->user();
            $uploadfilename = $this->uploadfilename;

            foreach ($rows as $row)
            {
                $ref_no = $row['ref_no'];
                $bill_no = $row['bill_no'];
                $stage_name = $row['stage_name'];

                $added_by_name = $loggedInUser->name;
                $added_by_id = $loggedInUser->id;;
                $sarfaesi_act_id = 0;
                $is_bill_paid_checked = 1;

                if(!empty($ref_no) && !empty($stage_name)){
                    $totalExcelRecords++;
                }

                if(!empty($ref_no) && !empty($bill_no) && !empty($stage_name)){
                    $dbSA = SarfaesiAct::where('ref_no', $ref_no)->select("id")->first();
                    $sarfaesi_act_id = $dbSA->id;
                    if($sarfaesi_act_id){
                        $dbUpdate = SarfaesiActStages::where('sarfaesi_act_id', $sarfaesi_act_id)->where('stage_name','=',$stage_name)->first();
                        if(!is_null($dbUpdate)){
                            $dbUpdate->update([
                                'is_bill_paid' => $is_bill_paid_checked,
                                'bill_no' => $bill_no
                            ]);
                        }
                        $billing_status = (!empty($bill_no)?'Billed':'Unpaid');

                        //~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
                        $log_text = "Ref no: <b>".$ref_no."</b> of stage <b>".$stage_name."</b> has been <b>".$billing_status."</b> with bill no <b>".$bill_no."</b> by <b>".$added_by_name."</b> " . date('Y-m-d H:i:s');
                        //  insert log record
                        AuditLog::create([
                            'sarfaesi_act_id' => $sarfaesi_act_id,
                            'log_text' => $log_text,
                            'added_by_id' => $added_by_id
                        ]);
                        //~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
                        
                        $updated_records++;

                    }
                }

            }

            // post message to slack channel start
            //$log_text = '*'.$loggedInUser->name . "* uploaded a sarfaesi-act file. *".$insertedRecords." cases* successfuly imported.";
            $log_text = '*'.$loggedInUser->name . "* imported a pending bill file *".$uploadfilename."*. \n ";
            $log_text .= 'Total records : *'.$totalExcelRecords."* \n";
            $log_text .= '*'.$updated_records." cases* successfuly updated \n";
            $error_found = ($totalExcelRecords-$updated_records);
            $log_text .= 'Not updated records *'.$error_found."*";

            $curl = curl_init();
            curl_setopt_array($curl, array(
                CURLOPT_URL => env('SLACK_SARFAESI_ACT_WEBHOOK_URL'),
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => "",
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 30,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => "POST",
                CURLOPT_POSTFIELDS => "{\"text\":\"". strip_tags($log_text) ."\"}",
                CURLOPT_HTTPHEADER => array(
                    "cache-control: no-cache",
                    "content-type: application/json",
                    "postman-token: 61c86e15-7ca4-7299-a633-bd4c3f8b2e99"
                ),
            ));

            $response = curl_exec($curl);
            $err = curl_error($curl);
            
            curl_close($curl);
            // post message to slack channel end
            
            
        } catch (\Exception $e) {
            return $e->getMessage();
        }
        return;
    }

}