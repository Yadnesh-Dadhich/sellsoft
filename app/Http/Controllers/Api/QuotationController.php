<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\QuotationResource;
use App\Models\ItemMaster;
use App\Models\KitItems;
use App\Models\Quotation;
use App\Models\QuotationProduct;
use App\Models\Setting;
use App\Traits\StatusTrait;
use Illuminate\Support\Facades\DB;
use Validator;

class QuotationController extends Controller
{
    use StatusTrait;
    public function index(Request $request)
    {
        try {
            if (auth()->user()->hasPermission('Quotation')) {
                $whereConditions = [
                    ['q.is_deleted', '=', 0],
                ];

                if (!empty($request->get('quotationId'))) {
                    array_push($whereConditions, ['q.id', '=', trim(request('quotationId'))]);
                }
                if (!empty($request->get('subject'))) {
                    array_push($whereConditions, ['q.subject', 'like', '%' . trim(request('subject')) . '%']);
                }
                if (!empty($request->get('customer_name'))) {
                    array_push($whereConditions, [DB::raw('CONCAT_WS(" ", contacts.first_name, contacts.last_name)'), 'like', '%' . trim(request('customer_name')) . '%']);
                }
                if (!empty($request->get('valid_date'))) {
                    array_push($whereConditions, ['q.valid_till', '<=', trim(request('valid_date'))]);
                }
                if (!empty($request->get('dropdown'))) {
                    $data = DB::table('quotation as q')->leftJoin('contacts', 'q.contact_id', '=', 'contacts.id')
                        ->select('q.id', 'q.grand_total', 'q.subject', 'q.quote_stage', 'contacts.first_name', 'contacts.last_name')
                        ->where($whereConditions)->orderBy('q.id', 'DESC')->get();
                } else {
                    $data = DB::table('quotation as q')->leftJoin('contacts', 'q.contact_id', '=', 'contacts.id')
                        ->select('q.id', 'q.grand_total', 'q.subject', 'q.quote_stage', 'q.valid_till', 'contacts.first_name', 'contacts.last_name')
                        ->where($whereConditions)->orderBy('q.id', 'DESC')->paginate(config('app.row_per_page'));

                    for($i=0; $i<sizeof($data);$i++){
                        $data[$i]->quote_stage = $this->getStatusAsString((int)$data[$i]->quote_stage, 'qs');
                    }
                }
                return new QuotationResource($data);
            } else {
                return response()->json([
                    'success' => true,
                    'message' => "Invalid Permissions"
                ], 200);
            }
        } catch (\Exception $e) {
            throw $e;
        }
    }

    public function store(Request $request)
    {
        try {
            if (auth()->user()->hasPermission('Quotation Add') || auth()->user()->hasPermission('Quotation Edit')) {
                DB::beginTransaction();

                $id = request('id');

                $rules = [
                    'subject' => 'required',
                    'contact_id' => 'required',
                    'noItems' => 'required',
                    'location_id' => 'required',
                ];
                $attributeNames = [
                    'contact_id' => 'Contact Name',
                    'noItems' => 'Items',
                    'location_id' => 'Delivery Location',
                ];
                $validator = Validator::make($request->all(), $rules);
                $validator->setAttributeNames($attributeNames);
                if ($validator->fails()) {
                    return response()->json($validator->errors(), 400);
                }
                if($id){
                    $quotation = Quotation::where([['is_deleted', '=', 0],['id', '=', $id]])->first();
                }else{
                    $quotation = new Quotation();
                }
                    $quotation->subject = request('subject');
                    $quotation->potential_name = request('potential_name');
                    if (request('quote_stage')) {
                        $quoteStage = request('quote_stage');
                        $quoteStageNum = 1;
                        for ($i = 0; $i < count($quoteStage); $i++) {
                            $quoteStageNum = $this->setStatusChecked($quoteStage[$i], $quoteStageNum, 'qs');
                        }
                        $quotation->quote_stage = $quoteStageNum;
                    }
                    $quotation->customer_no = request('customer_no');
                    $quotation->valid_till = request('valid_till');
                    $quotation->contact_id = request('contact_id');
                    $quotation->team = request('team');
                    $quotation->assigned_to_user_id = request('assigned_to');
                    $quotation->pricebook_id = request('pricebook_id');
                    $quotation->sales_rep = request('sales_rep');
                    $quotation->location_id = request('location_id');
                    $quotation->carrier = request('Carrier');
                    $quotation->shipping_method = request('ship_method');
                    $quotation->bill_to = request('bill_to');
                    $quotation->ship_to = request('ship_to');
                    $quotation->terms_and_conditions = request('terms_and_conditions');
                    $quotation->description = request('description');
                    $quotation->discount = request('discount');
                    $quotation->discount_percent = request('discount_percent');
                    $quotation->sub_total = request('sub_total');
                    $quotation->shipping_cost = request('shipping_cost');
                    $quotation->c_gst = request('c_gst');
                    $quotation->s_gst = request('s_gst');
                    $quotation->grand_total = request('grand_total');
                    if(!$id){
                        $quotation->added_by_user_id = auth()->user()->id;
                    }
                    $quotation->is_deleted = 0;
                    if (request('address')) {
                        $address = request('address');
                        $quotation->billing_street = $address['billing_street'];
                        $quotation->billing_city = $address['billing_city'];
                        $quotation->billing_state = $address['billing_state'];
                        $quotation->billing_zip = $address['billing_zip'];
                        $quotation->billing_country = $address['billing_country'];
                        $quotation->shipping_street = $address['shipping_street'];
                        $quotation->shipping_city = $address['shipping_city'];
                        $quotation->shipping_state = $address['shipping_state'];
                        $quotation->shipping_zip = $address['shipping_zip'];
                        $quotation->shipping_country = $address['shipping_country'];
                    }
                    if($id){
                        $quotation->update();
                    }else{
                        $quotation->save();
                    }
                    if ($quotation->id) {
                        if (request('noItems')) {
                            $items = request('noItems');
                            if($id){
                                QuotationProduct::where('quotation_id', '=', $id)->delete();
                            }
                            $settings = Setting::first();
                            for ($i = 0; $i < count($items); $i++) {
                                if ($items[$i]['item_id'] != 0) {

                                    // code to update item price
                                    // if ($items[$i]['disable'] == false) {
                                    //     $item = ItemMaster::where('id', '=', $items[$i]['item_id'])->first();
                                    //     if (!$item->unit_cost) {
                                    //         $item->unit_cost = $items[$i]['item_price'];
                                    //     }
                                    //     $item->update();
                                    // }

                                    //For Kit Items
                                    if ($items[$i]['product_type'] === 'kit') {
                                        if ($settings->kit_splitting) {
                                            $kitItemsList = KitItems::where('product_id', '=', $items[$i]['item_id'])->get();
                                            for ($kitItemIndex = 0; $kitItemIndex < sizeof($kitItemsList); $kitItemIndex++) {
                                                $kitItem = ItemMaster::where('id', '=', $kitItemsList[$kitItemIndex]['sub_product_id'])->first();
                                                $quotationItem = new QuotationProduct();
                                                $quotationItem->quotation_id = $quotation->id;
                                                $quotationItem->item_id = $kitItemsList[$kitItemIndex]['sub_product_id'];
                                                $quotationItem->parent_item_id = $items[$i]['item_id'];
                                                $quotationItem->order_qty = $kitItemsList[$kitItemIndex]['quantity'] * $items[$i]['order_qty'];
                                                $quotationItem->item_price = $kitItem->unit_cost;
                                                $quotationItem->item_discount = 0;
                                                $quotation->is_deleted = 0;
                                                $quotationItem->save();
                                                $quotationItem->item_total = $quotationItem->order_qty * $quotationItem->item_price;
                                                $quotationItem->cgst = $kitItem->cgst_percent * ($quotationItem->item_total / 100);
                                                $quotationItem->sgst = $kitItem->sgst_percent * ($quotationItem->item_total / 100);
                                                $quotationItem->save();
                                            }
                                        } else {
                                            $quotationItem = new QuotationProduct();
                                            $quotationItem->quotation_id = $quotation->id;
                                            $quotationItem->item_id = $items[$i]['item_id']; //['id'];
                                            $quotationItem->order_qty = $items[$i]['order_qty'];
                                            $quotationItem->item_price = $items[$i]['item_price'];
                                            $quotationItem->item_discount = $items[$i]['item_discount'];
                                            $quotationItem->cgst = $items[$i]['cgst'];
                                            $quotationItem->sgst = $items[$i]['sgst'];
                                            $quotationItem->item_total = $items[$i]['item_total'];
                                            $quotation->is_deleted = 0;
                                            $quotationItem->save();
                                        }
                                    } else if ($items[$i]['product_type'] === 'assembly-product') {
                                        //For Assembly Items
                                        if ($settings->assembly_splitting) {
                                            $kitItemsList = KitItems::where('product_id', '=', $items[$i]['item_id'])->get();
                                            for ($kitItemIndex = 0; $kitItemIndex < sizeof($kitItemsList); $kitItemIndex++) {
                                                $kitItem = ItemMaster::where('id', '=', $kitItemsList[$kitItemIndex]['sub_product_id'])->first();
                                                $quotationItem = new QuotationProduct();
                                                $quotationItem->quotation_id = $quotation->id;
                                                $quotationItem->item_id = $kitItemsList[$kitItemIndex]['sub_product_id'];
                                                $quotationItem->parent_item_id = $items[$i]['item_id'];
                                                $quotationItem->order_qty = $kitItemsList[$kitItemIndex]['quantity'] * $items[$i]['order_qty'];
                                                $quotationItem->item_price = $kitItem->unit_cost;
                                                $quotationItem->item_discount = 0;
                                                $quotation->is_deleted = 0;
                                                $quotationItem->save();
                                                $quotationItem->item_total = $quotationItem->order_qty * $quotationItem->item_price;
                                                $quotationItem->cgst = $kitItem->cgst_percent * ($quotationItem->item_total / 100);
                                                $quotationItem->sgst = $kitItem->sgst_percent * ($quotationItem->item_total / 100);
                                                $quotationItem->save();
                                            }
                                        } else {
                                            $quotationItem = new QuotationProduct();
                                            $quotationItem->quotation_id = $quotation->id;
                                            $quotationItem->item_id = $items[$i]['item_id']; //['id'];
                                            $quotationItem->order_qty = $items[$i]['order_qty'];
                                            $quotationItem->item_price = $items[$i]['item_price'];
                                            $quotationItem->item_discount = $items[$i]['item_discount'];
                                            $quotationItem->cgst = $items[$i]['cgst'];
                                            $quotationItem->sgst = $items[$i]['sgst'];
                                            $quotationItem->item_total = $items[$i]['item_total'];
                                            $quotation->is_deleted = 0;
                                            $quotationItem->save();
                                        }
                                    } else {
                                        $quotationItem = new QuotationProduct();
                                        $quotationItem->quotation_id = $quotation->id;
                                        $quotationItem->item_id = $items[$i]['item_id']; //['id'];
                                        $quotationItem->order_qty = $items[$i]['order_qty'];
                                        $quotationItem->item_price = $items[$i]['item_price'];
                                        $quotationItem->item_discount = $items[$i]['item_discount'];
                                        $quotationItem->cgst = $items[$i]['cgst'];
                                        $quotationItem->sgst = $items[$i]['sgst'];
                                        $quotationItem->item_total = $items[$i]['item_total'];
                                        $quotation->is_deleted = 0;
                                        $quotationItem->save();
                                    }
                                }
                            }
                            $allItems = QuotationProduct::where([['quotation_id', '=', $quotation->id], ['is_deleted', '=', 0]])->get();
                            $CGST = 0;
                            $SGST = 0;
                            $total = 0;
                            for ($si = 0; $si < sizeof($allItems); $si++) {
                                $total = $total + $allItems[$si]['item_total'];
                                $CGST = $CGST + $allItems[$si]['cgst'];
                                $SGST = $SGST + $allItems[$si]['sgst'];
                            }
                            $discount = $total - $quotation->sub_total;
                            $quotation->discount = $discount;
                            $quotation->discount_percent = $discount  / $total * 100;
                            $quotation->c_gst = $CGST;
                            $quotation->s_gst = $SGST;
                            $quotation->grand_total = $quotation->sub_total + $quotation->shipping_cost + $quotation->c_gst + $quotation->s_gst;
                            if($id){
                                $quotation->update();
                            }else{
                                $quotation->save();
                            }
                        }
                    }

                    DB::commit();

                    if($id){
                        return response()->json([
                            'success' => true,
                            'message' => "Quatation Updated"
                        ], 201);
                    }else{
                        return response()->json([
                            'success' => true,
                            'message' => "Quotation Created"
                        ], 201);
                    }
            } else {
                return response()->json([
                    'success' => true,
                    'message' => "Invalid Permissions"
                ], 200);
            }
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong, Please try again after sometime or Contact The Support Team.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function show($id)
    {
        if (auth()->user()->hasPermission('Quotation')) {
            try {
                $whereConditions = [
                    ['quotation.is_deleted', '=', 0],
                    ['quotation.id', '=', $id]
                ];
                $quotation = Quotation::where($whereConditions)
                    ->leftjoin('stock_locations', 'quotation.location_id', '=', 'stock_locations.id')
                    ->leftjoin('carriers', 'quotation.carrier', '=', 'carriers.id')
                    ->leftjoin('shipping_methods', 'quotation.shipping_method', '=', 'shipping_methods.id')
                    ->leftjoin('pricebook', 'quotation.pricebook_id', '=', 'pricebook.id')
                    ->leftjoin('contacts', 'quotation.contact_id', '=', 'contacts.id')
                    ->leftjoin('users', 'quotation.assigned_to_user_id', '=', 'users.id')
                    ->select('quotation.*', DB::raw('CONCAT_WS(" ", contacts.first_name, contacts.last_name) as contact_name'),'stock_locations.location_code as location_name', 'carriers.name as carrier_name', 'shipping_methods.method_name as shipping_method_name', 'pricebook.name as pricebook_name', 'users.name as assigned_to_user_name')->first();

                $orderStatus = $this->getStatusAsString($quotation->quote_stage, 'qs'); // getting this method from trait
                $orderStatusArray = explode(',', $orderStatus);
                for ($i = 0; $i < sizeof($orderStatusArray); $i++) {
                    if (!$orderStatusArray[$i]) {
                        unset($orderStatusArray[$i]);
                    }
                }
                $quotation->quote_stage = $orderStatusArray;
                $quotationItem = QuotationProduct::where([
                    ['quotation_products.quotation_id', '=', $id],
                    ['quotation_products.is_deleted', '=', 0],
                ])->leftjoin('item_masters','quotation_products.item_id','=','item_masters.id')
                ->select('quotation_products.*','item_masters.item_name')->get();

                return response()->json([
                    'success' => true,
                    'data' => $quotation,
                    'item' => $quotationItem,
                ], 200);
            } catch (\Exception $e) {
                return response()->json([
                    'success' => false,
                    'message' => 'Something went wrong, Please try again after sometime or Contact The Support Team.',
                    'error' => $e,
                ], 500);
            }
        } else {
            return response()->json([
                'success' => true,
                'message' => "Invalid Permissions"
            ], 200);
        }
    }

    public function delete($id)
    {
        try {
            if (auth()->user()->hasPermission('Quotation Delete')) {
                DB::beginTransaction();
                $quotation = Quotation::where('id', $id)->update(['is_deleted' =>  1]);

                DB::commit();
                return response()->json([
                    'success' => true,
                    'message' => "Successfully delete"
                ]);
            } else {
                return response()->json([
                    'success' => true,
                    'message' => "Invalid Permissions"
                ], 200);
            }
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong, Please try again after sometime or Contact The Support Team.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
