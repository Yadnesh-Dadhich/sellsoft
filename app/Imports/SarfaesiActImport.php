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

//class SarfaesiActImport implements ToModel, WithHeadingRow, WithUpserts
class SarfaesiActImport implements ToCollection, WithHeadingRow
{
    public function __construct($import_cases_id)
    {
        $this->import_cases_id= $import_cases_id;
    }
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    /* public function model(array $row)
    {
        return new SarfaesiAct([
            "ref_no" => $row["ref_no"],
            "case_no" => $row["case_no"],
            "lan_no" => $row["lan_no"],
            "lot_no" => $row["lot_no"],
            "customer_name" => $row["customer_name"],
            "tahshil_location" => $row["tahshil_location"],
            "court_name" => $row["court_name"],
            "region_name" => $row["region"]
        ]);
    }
    */

    public function insert_sarfaesi_act_stages($data,$sarfaesi_act_id){
        //$ref_no = $ref_no;
        //$stage_name = 'Application Not Printed';
        //$stage_status = 'Pending';

        $loggedInUser = auth()->user();

        $ref_no = $data['ref_no'];
        $stage_name = $data['stage_name'];
        $stage_date = ($data['stage_date']?$data['stage_date']:date("Y-m-d"));
        $stage_status = $data['stage_status'];
        $stage_comment = $data['stage_comment'];

        $dbStage = Stages::where('name','=',$stage_name)->select("id")->first();
        $stage_id = $dbStage->id;

        $is_bill_paid = 0;

        $sarfaesi_act_stages_id = DB::table('sarfaesi_act_stages')->insertGetId([
            'sarfaesi_act_id' => $sarfaesi_act_id,
            'sa_sort_order_id' => $stage_id,
            'stage_id' => $stage_id,
            'stage_name' => $stage_name,
            'stage_status' => $stage_status,
            'stage_date' => $stage_date,
            'stage_comment' => $stage_comment,
            'added_by_name' => $loggedInUser->name,
            'is_bill_paid' => $is_bill_paid,
            'created_at' => date("Y-m-d h:i:s"),
            'updated_at' => date("Y-m-d h:i:s"),
        ]);
        
    
        $log_text = 'Ref no: <b>'.$ref_no.'</b> moved into <b>'.$stage_name.'</b> stage and status marked as <b>'.$stage_status.'</b> by <b>System</b> ' . date('Y-m-d H:i:s');
        //  insert log record
        AuditLog::create([
            'sarfaesi_act_id' => $sarfaesi_act_id,
            'log_text' => $log_text,
            'added_by_id' => $loggedInUser->id
        ]);

        return $sarfaesi_act_stages_id;

    }

    public function update_sarfaesi_act_stages($sarfaesi_act_stages_id,$data,$stage_status){
        $loggedInUser = auth()->user();
        if($sarfaesi_act_stages_id){

            $stage_name = $data['stage_name'];
            $stage_date = $data['stage_date'];
            $stage_comment = $data['stage_comment'];
            $propose_date = $data['propose_date'];

            $dbUpdate = SarfaesiActStages::where('id','=',$sarfaesi_act_stages_id)->first();
            if(empty($stage_date) || $stage_date == 'NaN/NaN/NaN'){
                $stage_date = $dbUpdate->stage_date;
            }
            if(!is_null($dbUpdate)){
                if(!empty($stage_status)){
                    $dbUpdate->update([
                        'stage_status' => $stage_status,
                        'stage_date' => $stage_date,
                        'updated_by_name' => $loggedInUser->name,
                    ]);
                }
                if(!empty($stage_comment)){
                    $dbUpdate->update([
                        'stage_comment' => $stage_comment,
                        'updated_by_name' => $loggedInUser->name,
                    ]); 
                }
                if(!empty($propose_date)){
                    $dbUpdate->update([
                        'propose_date' => $propose_date,
                        'updated_by_name' => $loggedInUser->name,
                    ]); 
                }

                if(!empty($stage_name) && !empty($stage_status)){
                    $sarfaesi_act_id = $dbUpdate->sarfaesi_act_id;
                    if($sarfaesi_act_id){
                        $db_SarfaesiAct = SarfaesiAct::find($sarfaesi_act_id);
                        $ref_no = $db_SarfaesiAct->ref_no;

                        $log_text = 'Ref no: <b>'.$ref_no.'</b> moved into <b>'.$stage_name.'</b> stage and status is marked as <b>'.$stage_status.'</b> by <b>System</b> ' . date('Y-m-d H:i:s');
                        //  insert log record
                        AuditLog::create([
                            'sarfaesi_act_id' => $sarfaesi_act_id,
                            'log_text' => $log_text,
                            'added_by_id' => $loggedInUser->id
                        ]);
                    }
                }
            }
        }
    }

    public function update_sarfaesi_act($sarfaesi_act_id,$stage_name,$stage_status){
        if($sarfaesi_act_id){
            $dbUpdate = SarfaesiAct::where('id','=',$sarfaesi_act_id)->first();
            if(!is_null($dbUpdate)){
                $dbUpdate->update([
                    'current_stage' => $stage_name,
                    'current_stage_status' => $stage_status,
                ]);              
            }
        }
    }

    public function transformDate($value, $format = 'Y-m-d')
    {
        $value = (int)$value;
        if(is_int($value) && $value > 0){
            try {
                return \Carbon\Carbon::instance(\PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($value));
            } catch (\ErrorException $e) {
                return \Carbon\Carbon::createFromFormat($format, $value);
            }
        }
    }

    public function collection(Collection $rows)
    {
        try {
            $totalExcelRecords = 0;
            $insertedRecords = 0;
            $added_records = 0;
            $updated_records = 0;
            $import_comment = '';

            $bank_id = 0;
            $uploadfilename = '';

            $loggedInUser = auth()->user();

            $import_cases_id = $this->import_cases_id;
            if($import_cases_id > 0){
                $dbImportCase = ImportCases::where('id','=',$import_cases_id)->select("bank_id","uploadfilename","comment")->first();
                $bank_id = $dbImportCase->bank_id;
                $uploadfilename = $dbImportCase->uploadfilename;
                $import_comment = $dbImportCase->comment;
            }
            
            //print_r($rows);exit;

            $array_stages = array('document_discrepancy','file_ready','filed','office_copy_received','verification','order','execution');

            foreach ($rows as $row)
            {
                $ref_no = $row['ref_no'];
                $customer_name = $row['customer_name'];

                //~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
                //  check ref_no validation
                //~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
                if(empty($ref_no)){

                    $totalExcelRecords++;

                    $dbErrorLog = new ImportCasesErrorLog;
                    $dbErrorLog->import_cases_id = $import_cases_id;
                    $dbErrorLog->uploadfilename = $uploadfilename;
                    $dbErrorLog->ref_no = '';
                    $dbErrorLog->ecel_text = 'ref_no is blank';
                    $dbErrorLog->added_by_id = $loggedInUser->id;
                    $dbErrorLog->save();
                    continue;
                }
                //~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~

                if(!empty($ref_no)){

                    $totalExcelRecords++;

                    //~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
                    // check validations
                    //~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
                    $empty = 0;
                    $filled = 0;
                    $arr_empty_col_name = array();
                    $isBreakFor=0;
                    for($m=0;$m<sizeof($array_stages);$m++){
                        if(empty(trim($row[$array_stages[$m]]))){
                            $empty++;
                            array_push($arr_empty_col_name,$array_stages[$m]);
                        } else {
                            $filled++;
                            if($empty > 0){
                                //do something
                                $dbErrorLog = new ImportCasesErrorLog;
                                $dbErrorLog->import_cases_id = $import_cases_id;
                                $dbErrorLog->uploadfilename = $uploadfilename;
                                $dbErrorLog->ref_no = $ref_no;
                                //$dbErrorLog->ecel_text = $array_stages[$m-1].' is blank';
                                $empty_col_name = implode(", ",$arr_empty_col_name);
                                $dbErrorLog->ecel_text = $empty_col_name.' is blank';
                                $dbErrorLog->added_by_id = $loggedInUser->id;
                                $dbErrorLog->save();
                                $isBreakFor = 1;
                                break;
                            }
                        }
                    }
                    if($isBreakFor){
                        continue;
                    }
                    //~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~

                    $dbUpdate = SarfaesiAct::where('ref_no', $ref_no)->first();
                    if(!is_null($dbUpdate)){
                        $sarfaesi_act_id = $dbUpdate->id;
                        $dbUpdate->update([
                            "bank_id" => $bank_id,
                            "case_no" => $row['case_no'],
                            "lan_no" => $row['lan_no'],
                            "lot_no" => $row['lot_no'],
                            "region_name" => $row['region_name'],
                            "branch_name" => $row['branch_name'],
                            "customer_name" => $customer_name,
                            "tahshil_location" => $row['tahshil_location'],
                            "court_name" => $row['court_name'],
                            //"loan_application" => $row['loan_application'],
                            //"sanction_letter" => $row['sanction_letter'],
                            //"loan_agreement" => $row['loan_agreement'],
                            //"MOE_or_MODT" => $row['moe_or_modt'],
                            //"property_docs" => $row['property_docs'],
                            //"documents_remarks" => $row['documents_remarks'],
                            //"final_status_of_documents" => $row['final_status_of_documents'],
                            //"VSA_remarks" => $row['vsa_remarks'],
                            //"filling_status" => $row['filling_status'],
                            //"remarks" => $row['remarks'],
                            //"filing_date" => $row['filing_date'],
                            //"fling" => $row['fling'],
                            "updated_at" => date("Y-m-d h:i:s"),
                        ]);

                        $updated_records++;

                        // when update delete all existing entries from sarfaesi_act_stages table
                        DB::table('sarfaesi_act_stages')->where('sarfaesi_act_id', $sarfaesi_act_id)->delete();

                    } else {
                        $sarfaesi_act_id = DB::table('sarfaesi_act')->insertGetId([
                            "import_cases_id" => $import_cases_id,
                            "bank_id" => $bank_id,
                            "ref_no" => $ref_no,
                            "case_no" => $row['case_no'],
                            "lan_no" => $row['lan_no'],
                            "lot_no" => $row['lot_no'],
                            "region_name" => $row['region_name'],
                            "branch_name" => $row['branch_name'],
                            "customer_name" => $customer_name,
                            "tahshil_location" => $row['tahshil_location'],
                            "court_name" => $row['court_name'],
                            //"loan_application" => $row['loan_application'],
                            //"sanction_letter" => $row['sanction_letter'],
                            //"loan_agreement" => $row['loan_agreement'],
                            //"MOE_or_MODT" => $row['moe_or_modt'],
                            //"property_docs" => $row['property_docs'],
                            //"documents_remarks" => $row['documents_remarks'],
                            //"final_status_of_documents" => $row['final_status_of_documents'],
                            //"VSA_remarks" => $row['vsa_remarks'],
                            //"filling_status" => $row['filling_status'],
                            //"remarks" => $row['remarks'],
                            //"filing_date" => $row['filing_date'],
                            //"fling" => $row['fling'],
                            "created_at" => date("Y-m-d h:i:s"),
                            "updated_at" => date("Y-m-d h:i:s"),
                        ]);
                        $added_records++;
                    }

                    if((int)$sarfaesi_act_id > 0){
                        //  check which status the file is

                        $data['ref_no'] = $ref_no;

                        /*
                        $data['stage_comment'] = '';
                        $data['stage_name'] = 'Fresh Allocation';
                        $data['stage_status'] = 'Done';
                        $data['stage_date'] = '';
                        $data['propose_date'] = '';
                        $sarfaesi_act_stages_id = $this->insert_sarfaesi_act_stages($data, $sarfaesi_act_id);
                        //  Fresh Allocation done
                        //$this->update_sarfaesi_act_stages($sarfaesi_act_stages_id,$data,'Done');


                        //  insert current step as pending
                        $data['stage_comment'] = '';
                        $data['stage_name'] = 'File Print';
                        $data['stage_status'] = 'Pending';
                        $data['stage_date'] = '';
                        $data['propose_date'] = '';
                        $sarfaesi_act_stages_id = $this->insert_sarfaesi_act_stages($data, $sarfaesi_act_id);
                        */

                        $allocation_stage_date = trim($row['allocation_date']);

                        $data['stage_comment'] = '';
                        $data['stage_name'] = 'Fresh Allocation';
                        $data['stage_status'] = 'Pending';
                        $data['stage_date'] = $this->transformDate($allocation_stage_date);
                        $data['propose_date'] = '';
                        $sarfaesi_act_stages_id = $this->insert_sarfaesi_act_stages($data, $sarfaesi_act_id);

                        $cur_col_value = trim($row['document_discrepancy']);
                        if(!empty($cur_col_value)){

                            //  update last step as done
                            $data['stage_date'] = $this->transformDate($cur_col_value);
                            $this->update_sarfaesi_act_stages($sarfaesi_act_stages_id,$data,'Done');

                            if(strtolower($cur_col_value) == 'yes'){
                                $data['stage_comment'] = '';
                                $data['stage_name'] = 'Document Discrepancy';
                                $data['stage_status'] = 'Pending';
                                $data['stage_date'] = '';
                                $data['propose_date'] = '';
                                $sarfaesi_act_stages_id = $this->insert_sarfaesi_act_stages($data, $sarfaesi_act_id);

                            } else {
                                $data['stage_comment'] = '';
                                $data['stage_name'] = 'Document Discrepancy';
                                $data['stage_status'] = 'Done';
                                $data['stage_date'] = '';
                                $data['propose_date'] = '';
                                $sarfaesi_act_stages_id = $this->insert_sarfaesi_act_stages($data, $sarfaesi_act_id);
                                
                                //  insert next step as pending
                                $data['stage_comment'] = '';
                                $data['stage_name'] = 'File Ready';
                                $data['stage_status'] = 'Pending';
                                $data['stage_date'] = '';
                                $sarfaesi_act_stages_id = $this->insert_sarfaesi_act_stages($data, $sarfaesi_act_id);
                            }
                        }

                        $cur_col_value = trim($row['file_ready']);
                        if(!empty($cur_col_value)){
                            //  update last step as done
                            $data['stage_date'] = $this->transformDate($cur_col_value);
                            $this->update_sarfaesi_act_stages($sarfaesi_act_stages_id,$data,'Done');
                            
                            //  insert next step as pending
                            $data['stage_comment'] = '';
                            $data['stage_name'] = 'Filed';
                            $data['stage_status'] = 'Pending';
                            $data['stage_date'] = '';
                            $sarfaesi_act_stages_id = $this->insert_sarfaesi_act_stages($data, $sarfaesi_act_id);
                        }

                        $cur_col_value = trim($row['filed']);
                        if(!empty($cur_col_value)){
                            //  update last step as done
                            $data['stage_date'] = $this->transformDate($cur_col_value);
                            $this->update_sarfaesi_act_stages($sarfaesi_act_stages_id,$data,'Done');
                            
                            //  insert next step as pending
                            $data['stage_comment'] = '';
                            $data['stage_name'] = 'Office Copy Received';
                            $data['stage_status'] = 'Pending';
                            $data['stage_date'] = '';
                            $sarfaesi_act_stages_id = $this->insert_sarfaesi_act_stages($data, $sarfaesi_act_id);
                        }

                        $cur_col_value = trim($row['office_copy_received']);
                        if(!empty($cur_col_value)){
                            //  update last step as done
                            $data['stage_date'] = $this->transformDate($cur_col_value);
                            $this->update_sarfaesi_act_stages($sarfaesi_act_stages_id,$data,'Done');
                            
                            //  insert next step as pending
                            $data['stage_comment'] = '';
                            $data['stage_name'] = 'Verification';
                            $data['stage_status'] = 'Pending';
                            $data['stage_date'] = '';
                            $sarfaesi_act_stages_id = $this->insert_sarfaesi_act_stages($data, $sarfaesi_act_id);
                        }

                        $cur_col_value = trim($row['verification']);
                        if(!empty($cur_col_value)){
                            //  update last step as done
                            $data['stage_date'] = $this->transformDate($cur_col_value);
                            if(trim(strtolower($row['verfication_status'])) == 'done'){
                                $this->update_sarfaesi_act_stages($sarfaesi_act_stages_id,$data,'Done');

                                //  insert next step as pending
                                $data['stage_comment'] = '';
                                $data['stage_name'] = 'Order';
                                $data['stage_status'] = 'Pending';
                                $data['stage_date'] = '';
                                $sarfaesi_act_stages_id = $this->insert_sarfaesi_act_stages($data, $sarfaesi_act_id);
                            } else {
                                $data['propose_date'] = $this->transformDate($cur_col_value);
                                $this->update_sarfaesi_act_stages($sarfaesi_act_stages_id,$data,'Pending');

                                //~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
                                //  update remarks_final as last stage comment
                                //~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
                                $data['stage_comment'] = trim($row['remarks_final']);
                                if(!empty($data['stage_comment'])){
                                    $this->update_sarfaesi_act_stages($sarfaesi_act_stages_id,$data,'');
                                }

                                //~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
                                //  update to current stage and status to sarfaesi act table
                                //~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
                                $this->update_sarfaesi_act($sarfaesi_act_id,$data['stage_name'],$data['stage_status']);
                                
                                continue;
                            }
                        }

                        $cur_col_value = trim($row['order']);
                        if(!empty($cur_col_value)){
                            //  update last step as done
                            $data['stage_date'] = $this->transformDate($cur_col_value);
                            if(trim(strtolower($row['order_status'])) == 'done'){
                                $this->update_sarfaesi_act_stages($sarfaesi_act_stages_id,$data,'Done');
                            
                                //  insert next step as pending
                                $data['stage_comment'] = '';
                                $data['stage_name'] = 'Execution';
                                $data['stage_status'] = 'Pending';
                                $data['stage_date'] = '';
                                $sarfaesi_act_stages_id = $this->insert_sarfaesi_act_stages($data, $sarfaesi_act_id);
                            } else {
                                $data['propose_date'] = $this->transformDate($cur_col_value);
                                $this->update_sarfaesi_act_stages($sarfaesi_act_stages_id,$data,'Pending');

                                //~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
                                //  update remarks_final as last stage comment
                                //~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
                                $data['stage_comment'] = trim($row['remarks_final']);
                                if(!empty($data['stage_comment'])){
                                    $this->update_sarfaesi_act_stages($sarfaesi_act_stages_id,$data,'');
                                }

                                //~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
                                //  update to current stage and status to sarfaesi act table
                                //~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
                                $this->update_sarfaesi_act($sarfaesi_act_id,$data['stage_name'],$data['stage_status']);
                                
                                continue;
                            }
                            
                        }

                        $cur_col_value = trim($row['execution']);
                        if(!empty($cur_col_value)){
                            //  update last step as done
                            $data['stage_date'] = $this->transformDate($cur_col_value);
                            $this->update_sarfaesi_act_stages($sarfaesi_act_stages_id,$data,'Done');
                            
                            //  insert next step as pending
                            $data['stage_comment'] = '';
                            $data['stage_name'] = 'CASE Billed';
                            $data['stage_status'] = 'Pending';
                            $data['stage_date'] = '';
                            $sarfaesi_act_stages_id = $this->insert_sarfaesi_act_stages($data, $sarfaesi_act_id);
                        }

                        $cur_col_value = trim($row['case_billed']);
                        if(!empty($cur_col_value)){
                            //  update last step as done
                            $data['stage_date'] = $this->transformDate($cur_col_value);
                            $this->update_sarfaesi_act_stages($sarfaesi_act_stages_id,$data,'Done');
                            
                            //  insert next step as pending
                            $data['stage_comment'] = '';
                            $data['stage_name'] = 'CASE CLOSED';
                            $data['stage_status'] = 'Pending';
                            $data['stage_date'] = '';
                            $sarfaesi_act_stages_id = $this->insert_sarfaesi_act_stages($data, $sarfaesi_act_id);
                        }

                        $cur_col_value = trim($row['closed']);
                        if(!empty($cur_col_value)){
                            //  update last step as done
                            $data['stage_date'] = $this->transformDate($cur_col_value);
                            $data['stage_status'] = 'Done';
                            $this->update_sarfaesi_act_stages($sarfaesi_act_stages_id,$data,'Done');
                        }                    

                        //~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
                        //  update remarks_final as last stage comment
                        //~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
                        $data['stage_comment'] = trim($row['remarks_final']);
                        if(!empty($data['stage_comment'])){
                            $this->update_sarfaesi_act_stages($sarfaesi_act_stages_id,$data,'');
                        }

                        //~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
                        //  update to current stage and status to sarfaesi act table
                        //~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
                        $this->update_sarfaesi_act($sarfaesi_act_id,$data['stage_name'],$data['stage_status']);

                    }
                    $insertedRecords++;
                }
            }

            if($insertedRecords > 0){

                //  update status to import case table
                $dbImportCaseUpdate = ImportCases::where('id','=',$import_cases_id)->first();
                if(!is_null($dbImportCaseUpdate)){
                    $dbImportCaseUpdate->update([
                        'istatus' => 'Success'
                    ]);
                }

            }

            // post message to slack channel start
            //$log_text = '*'.$loggedInUser->name . "* uploaded a sarfaesi-act file. *".$insertedRecords." cases* successfuly imported.";
            $log_text = '*'.$loggedInUser->name . "* imported a sarfaesi-act file *".$uploadfilename."*. \n ";
            $log_text .= 'Total cases : *'.$totalExcelRecords."* \n";
            $log_text .= '*'.$added_records." cases* successfuly added \n";
            $log_text .= '*'.$updated_records." cases* successfuly updated \n";
            $error_found = ($totalExcelRecords-$added_records-$updated_records);
            $log_text .= 'Error found in *'.$error_found." cases*\n";
            $log_text .= '*Comment:* '.$import_comment."";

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