<?php

namespace App\Exports;

use App\Models\SarfaesiAct;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use DB;

class SarfaesiActExport implements FromCollection, WithHeadings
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
        $whereConditions = [['sarfaesi_act.is_delete', '=', 0]];

        $search_by_refno = trim($this->request['search_by_refno']);
        $search_by_cn = trim($this->request['search_by_cn']);
        $search_by_region = trim($this->request['search_by_region']);
        $search_by_branch = trim($this->request['search_by_branch']);
        $search_by_tl = trim($this->request['search_by_tl']);
        $search_by_court_name = trim($this->request['search_by_court_name']);
        $search_by_current_stage = trim($this->request['search_by_current_stage']);
        $search_by_current_status = trim($this->request['search_by_current_status']);
        $search_by_bank = trim($this->request['search_by_bank']);
        $search_by_withdraw_only = trim($this->request['search_by_withdraw_only']);

        if(!empty($search_by_refno)) {
            array_push($whereConditions, ['sarfaesi_act.ref_no', 'like', '%'. $search_by_refno .'%']);
        }
        if(!empty($search_by_cn)) {
            array_push($whereConditions, ['sarfaesi_act.customer_name', 'like', '%'. $search_by_cn .'%']);
        }
        if(!empty($search_by_region)) {
            array_push($whereConditions, ['sarfaesi_act.region_name', 'like', '%'. $search_by_region .'%']);
        }
        if(!empty($search_by_branch)) {
            array_push($whereConditions, ['sarfaesi_act.branch_name', 'like', '%'. $search_by_branch .'%']);
        }
        if(!empty($search_by_tl)) {
            array_push($whereConditions, ['sarfaesi_act.tahshil_location', 'like', '%'. $search_by_tl .'%']);
        }
        if(!empty($search_by_court_name)) {
            array_push($whereConditions, ['sarfaesi_act.court_name', 'like', '%'. $search_by_court_name .'%']);
        }
        if(!empty($search_by_current_stage)) {
            array_push($whereConditions, ['sarfaesi_act.current_stage', 'like', '%'. $search_by_current_stage .'%']);
        }
        if(!empty($search_by_current_status)) {
            array_push($whereConditions, ['sarfaesi_act.current_stage_status', 'like', '%'. $search_by_current_status .'%']);
        }
        if(!empty($search_by_bank)) {
            array_push($whereConditions, ['banks.name', 'like', '%'. $search_by_bank .'%']);
        }
        if($search_by_withdraw_only === 'true') {
            array_push($whereConditions, ['sarfaesi_act.withdraw_status', '!=', '']);
        }

        return DB::table('sarfaesi_act')->select('sarfaesi_act.id','banks.name as bank_name','sarfaesi_act.ref_no','sarfaesi_act.case_no','sarfaesi_act.lan_no',
        'sarfaesi_act.lot_no','sarfaesi_act.region_name','sarfaesi_act.branch_name','sarfaesi_act.customer_name','sarfaesi_act.tahshil_location','sarfaesi_act.court_name',
        'sarfaesi_act.loan_application','sarfaesi_act.sanction_letter','sarfaesi_act.loan_agreement','sarfaesi_act.MOE_or_MODT','sarfaesi_act.property_docs','sarfaesi_act.documents_remarks',
        'sarfaesi_act.final_status_of_documents','sarfaesi_act.VSA_remarks','sarfaesi_act.filling_status','sarfaesi_act.remarks','sarfaesi_act.filing_date','sarfaesi_act.fling','sarfaesi_act.current_stage',
        'sarfaesi_act.current_stage_status','sarfaesi_act.withdraw_status','sarfaesi_act.withdraw_status_comment','sarfaesi_act_stages.propose_date','sarfaesi_act.created_at','sarfaesi_act.updated_at')
        ->leftJoin('banks', 'sarfaesi_act.bank_id', '=', 'banks.id')->leftJoin('sarfaesi_act_stages','sarfaesi_act_stages.sarfaesi_act_id','sarfaesi_act.id')->where($whereConditions)->groupBy('sarfaesi_act.id')->get();
        //return SarfaesiAct::all();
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
            'Created',
            'Updated',
        ];
    }
}
