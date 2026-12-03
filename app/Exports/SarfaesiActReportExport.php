<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use DB;

class SarfaesiActReportExport implements FromCollection, WithHeadings
{
    public function __construct($request)
    {
        $this->request = $request;
    }

    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {  //print_r($this->request['currentStage']);exit;
        $whereConditions = [['sarfaesi_act_list_view.is_delete', '=', 0],['sarfaesi_act_list_view.withdraw_status','=','']];
        if(!empty($this->request['currentStage']) && $this->request['currentStage'] != 'undefined') {
            array_push($whereConditions, ['sarfaesi_act_list_view.current_stage', 'like', '%'. $this->request['currentStage'] .'%']);
        }
        if(!empty($this->request['currentStatus']) && $this->request['currentStatus'] != 'undefined' ) {
            array_push($whereConditions, ['sarfaesi_act_list_view.current_stage_status', 'like', '%'. $this->request['currentStatus'] .'%']);
        }
        if(!empty($this->request['search_by_bank']) && $this->request['search_by_bank'] != 'undefined' ) {
            array_push($whereConditions, ['sarfaesi_act_list_view.bank_id', 'like', '%'. $this->request['search_by_bank'] .'%']);
        }
        if(!empty($this->request['tahshilLocation']) && $this->request['tahshilLocation'] != 'undefined') {
            array_push($whereConditions, ['sarfaesi_act_list_view.tahshil_location', 'like', '%'. $this->request['tahshilLocation'] .'%']);
        }
        if(!empty($this->request['regionName']) && $this->request['regionName'] != 'undefined') {
            array_push($whereConditions, ['sarfaesi_act_list_view.region_name', 'like', '%'. $this->request['regionName'] .'%']);
        }
        if(!empty($this->request['courtName']) && $this->request['courtName'] != 'undefined') {
            array_push($whereConditions, ['sarfaesi_act_list_view.court_name', 'like', '%'. $this->request['courtName'] .'%']);
        }
        if(!empty($this->request['customerName']) && $this->request['customerName'] != 'undefined') {
            array_push($whereConditions, ['sarfaesi_act_list_view.customer_name', 'like', '%'. $this->request['customerName'] .'%']);
        }
        if(!empty($this->request['branchName']) && $this->request['branchName'] != 'undefined') {
            array_push($whereConditions, ['sarfaesi_act_list_view.branch_name', 'like', '%'. $this->request['branchName'] .'%']);
        }
        
        return DB::table('sarfaesi_act_list_view')->leftJoin('banks','banks.id','sarfaesi_act_list_view.bank_id')->leftJoin('sarfaesi_act_stages','sarfaesi_act_stages.sarfaesi_act_id','sarfaesi_act_list_view.id')
        ->select('sarfaesi_act_list_view.id','banks.name','sarfaesi_act_list_view.ref_no','sarfaesi_act_list_view.case_no','sarfaesi_act_list_view.lan_no','sarfaesi_act_list_view.lot_no',
        'sarfaesi_act_list_view.region_name','sarfaesi_act_list_view.branch_name','sarfaesi_act_list_view.customer_name','sarfaesi_act_list_view.tahshil_location','sarfaesi_act_list_view.court_name','sarfaesi_act_list_view.loan_application',
        'sarfaesi_act_list_view.sanction_letter','sarfaesi_act_list_view.loan_agreement','sarfaesi_act_list_view.MOE_or_MODT','sarfaesi_act_list_view.property_docs','sarfaesi_act_list_view.documents_remarks','sarfaesi_act_list_view.final_status_of_documents',
        'sarfaesi_act_list_view.VSA_remarks','sarfaesi_act_list_view.filling_status','sarfaesi_act_list_view.remarks','sarfaesi_act_list_view.filing_date','sarfaesi_act_list_view.fling','sarfaesi_act_list_view.current_stage','sarfaesi_act_list_view.current_stage_status',
        'sarfaesi_act_list_view.withdraw_status','sarfaesi_act_list_view.withdraw_status_comment','sarfaesi_act_stages.propose_date','sarfaesi_act_list_view.stage_name','sarfaesi_act_list_view.created_at','sarfaesi_act_list_view.updated_at')
        ->where($whereConditions)->groupBy('sarfaesi_act_list_view.id')->get();
    }
    public function headings(): array
    {
        return [
            'Id',
            'Bank Name',
            'Ref No',
            'Case No',
            'Lan No',
            'Lot_No',
            'Region Name',
            'Branch Name',
            'Customer Name',
            'Tahshil Location',
            'Court Name',
            'Loan Application',
            'Sanction Letter',
            'Loan Agreement',
            'MOE or MODT',
            'Property Docs',
            'Documents Remarks',
            'Final Status Of Documents',
            'VSA Remarks',
            'Filling Status',
            'Remarks',
            'Filing Date',
            'Fling',
            'Current Stage',
            'Current Stage Status',
            'Withdraw Status',
            'Withdraw Status Comment',
            'Propose Date',
            'Stage Name',
            'Created',
            'Updated',
        ];
    }
}
