<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use DB;

class SarfaesiActBillingExport implements FromCollection, WithHeadings
{
    public function __construct($request)
    {
        $this->request = $request;
    }

    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {  
        // $selectFields = DB::raw("sarfaesi_act.id, sarfaesi_act.ref_no, sarfaesi_act.customer_name, sarfaesi_act.tahshil_location,sarfaesi_act_stages.stage_name, sarfaesi_act_stages.stage_status");
        // return DB::table('sarfaesi_act')
        //         ->join('sarfaesi_act_stages', 'sarfaesi_act_stages.sarfaesi_act_id', '=', 'sarfaesi_act.id')
        //         ->join('stages', 'stages.id', '=', 'sarfaesi_act_stages.sa_sort_order_id')
        //         ->select($selectFields)
        //         ->where('sarfaesi_act.is_delete', '=', 0)
        //         ->where('stages.is_billable', '=', 1)
        //         ->where('sarfaesi_act_stages.bill_no', '=', '')
        //         ->get();
        $whereConditions = [['sarfaesi_act.is_delete', '=', 0],['sarfaesi_act.withdraw_status','=','']];

        if(!empty($this->request['currentStage'])) {
            array_push($whereConditions, ['stage_name', 'like', '%'.$this->request['currentStage'].'%']);
        }
        if(!empty($this->request['currentStatus'])) {
            array_push($whereConditions, ['current_stage_status', 'like', '%'.$this->request['currentStatus'].'%']);
        }
        if(!empty($this->request['courtName'])) {
            array_push($whereConditions, ['court_name', 'like', '%'.$this->request['courtName'].'%']);
        }
        if(!empty($this->request['refNo'])) {
            array_push($whereConditions, ['ref_no', 'like', '%'.$this->request['refNo'].'%']);
        }
        if(!empty($this->request['branchName'])) {
            array_push($whereConditions, ['branch_name', 'like', '%'.$this->request['branchName'].'%']);
        }
        if(!empty($this->request['regionName'])) {
            array_push($whereConditions, ['region_name', 'like', '%'.$this->request['regionName'].'%']);
        }
        if(!empty($this->request['customerName'])) {
            array_push($whereConditions, ['customer_name', 'like', '%'.$this->request['customerName'].'%']);
        }
        if(!empty($this->request['search_by_bank'])) {
            array_push($whereConditions, ['bank_id', 'like', '%'.$this->request['search_by_bank'].'%']);
        }
        if(!empty($this->request['tahshilLocation'])) {
            array_push($whereConditions, ['tahshil_location', 'like', '%'.$this->request['tahshilLocation'].'%']);
        }
        $selectFields = DB::raw("sarfaesi_act.id, sarfaesi_act.ref_no, sarfaesi_act.customer_name, sarfaesi_act.tahshil_location,sarfaesi_act_stages.stage_name, sarfaesi_act_stages.stage_status, sarfaesi_act_stages.bill_no");
        $tableStmt = DB::table('sarfaesi_act');
        $tableStmt->join('sarfaesi_act_stages', 'sarfaesi_act_stages.sarfaesi_act_id', '=', 'sarfaesi_act.id');
        $tableStmt->join('stages', 'stages.id', '=', 'sarfaesi_act_stages.sa_sort_order_id');
        $tableStmt->select($selectFields);
        $tableStmt->where('stages.is_billable', '=', 1);
        $tableStmt->where('sarfaesi_act_stages.bill_no', '=', '');
        $tableStmt->where($whereConditions);
        return $tableStmt->get();
    }
    public function headings(): array
    {
        return [
            'Id',
            'Ref No',
            'Customer Name',
            'Tahshil Location',
            'Stage Name',
            'Stage Status',
            'Bill No'
        ];
    }
}
