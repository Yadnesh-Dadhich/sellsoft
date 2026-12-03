<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\PurchaseOrderResource;
use App\Models\Contact;
use App\Models\InventoryHistory;
use App\Models\ItemMaster;
use App\Models\KitItems;
use App\Models\OrderHistory;
use App\Models\Organization;
use App\Models\ProductStockLocation;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItems;
use App\Models\PurchaseOrderPayments;
use App\Models\Setting;
use App\Traits\StatusTrait;
use Illuminate\Support\Facades\DB;
use Validator;

class PurchaseOrderController extends Controller
{
    use StatusTrait;
    public function index(Request $request)
    {
        try {
            if (auth()->user()->hasPermission('PurchaseOrder')) {
                $whereConditions = [
                    ['po.is_delete', '=', 0],
                ];
                if (!empty($request->get('customerName'))) {
                    array_push($whereConditions, [DB::raw('CONCAT_WS(" ", contacts.first_name, contacts.last_name)'), 'like', '%' . trim(request('customerName')) . '%']);
                }
                if (!empty($request->get('purchaseOrderId'))) {
                    array_push($whereConditions, ['po.id', 'like', '%' . trim(request('purchaseOrderId')) . '%']);
                }
                if (!empty($request->get('dropdown'))) {
                    $data = DB::table('purchase_order as po')->leftJoin('contacts', 'po.contact_name', '=', 'contacts.id')
                        ->select('po.id', 'po.grand_total', 'contacts.id as customer_id', 'contacts.first_name', 'contacts.last_name')
                        ->where($whereConditions)->orderBy('po.id', 'DESC')->get();
                } else {
                    $data = DB::table('purchase_order as po')->leftJoin('contacts', 'po.contact_name', '=', 'contacts.id')
                        ->select('po.id', 'po.grand_total', 'contacts.id as customer_id', 'contacts.first_name', 'contacts.last_name')
                        ->where($whereConditions)->orderBy('po.id', 'DESC')->paginate(config('app.row_per_page'));
                }
                return new PurchaseOrderResource($data);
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
            if (auth()->user()->hasPermission('PurchaseOrder Add')) {
                DB::beginTransaction();

                $id = request('customer_id');

                $rules = [
                    'customer_id' => 'required',
                    'noItems' => 'required',
                    'payments' => 'required',
                    'deliver_to_location' => 'required',
                ];
                $attributeNames = [
                    'customer_id' => 'Customer Name',
                    'noItems' => 'Items',
                    'deliver_to_location' => 'Delivery Location',
                ];
                $validator = Validator::make($request->all(), $rules);
                $validator->setAttributeNames($attributeNames);
                if ($validator->fails()) {
                    return response()->json($validator->errors(), 400);
                }
                if ($id) {
                    $purchaseOrder = new PurchaseOrder();

                    $purchaseOrder->contact_name = $id;
                    $purchaseOrder->subject = request('subject');
                    $purchaseOrder->vendor_name = request('vendor_name');
                    $purchaseOrder->requisition_no = request('requisition_no');
                    if (request('phone')) {
                        $num = SalesOrderController::phoneValidation(request('phone'));
                        if ($num) {
                            $purchaseOrder->phone = request('phone');
                        } else {
                            return response()->json(['phone' => ['phone number is invalid']], 400);
                        }
                    }
                    $purchaseOrder->due_date = request('due_date');
                    $purchaseOrder->fax = request('fax');
                    $purchaseOrder->Carrier = request('Carrier');
                    $purchaseOrder->ship_method = request('ship_method');
                    $purchaseOrder->deliver_to_location = request('deliver_to_location');
                    $purchaseOrder->assigned_to = request('assigned_to');
                    if (request('status')) {
                        $orderStatus = request('status');
                        $orderStatusNum = 1;
                        for ($i = 0; $i < count($orderStatus); $i++) {
                            $orderStatusNum = $this->setStatusChecked($orderStatus[$i], $orderStatusNum, 'po');
                        }
                        $purchaseOrder->status = $orderStatusNum;
                    }
                    $purchaseOrder->related_so_number = request('related_so_number');
                    $purchaseOrder->billto = request('billto');
                    $purchaseOrder->deliver_to = request('deliver_to');
                    $purchaseOrder->terms_and_conditions = request('terms_and_conditions');
                    $purchaseOrder->description = request('description');
                    $purchaseOrder->discount = request('discount');
                    $purchaseOrder->discount_percent = request('discount_percent');
                    $purchaseOrder->sub_total = request('sub_total');
                    $purchaseOrder->shipping_cost = request('shipping_cost');
                    $purchaseOrder->c_gst = request('c_gst');
                    $purchaseOrder->s_gst = request('s_gst');
                    $purchaseOrder->grand_total = request('grand_total');
                    $purchaseOrder->amount_received = request('amount_received');
                    $purchaseOrder->balance_due = request('balance_due');
                    $purchaseOrder->change_due = request('change_due');
                    $purchaseOrder->is_delete = 0;
                    if (request('address')) {
                        $address = request('address');
                        $purchaseOrder->billing_street = $address['billing_street'];
                        $purchaseOrder->billing_city = $address['billing_city'];
                        $purchaseOrder->billing_state = $address['billing_state'];
                        $purchaseOrder->billing_zip = $address['billing_zip'];
                        $purchaseOrder->billing_country = $address['billing_country'];
                        $purchaseOrder->shipping_street = $address['shipping_street'];
                        $purchaseOrder->shipping_city = $address['shipping_city'];
                        $purchaseOrder->shipping_state = $address['shipping_state'];
                        $purchaseOrder->shipping_zip = $address['shipping_zip'];
                        $purchaseOrder->shipping_country = $address['shipping_country'];
                    }
                    if ($purchaseOrder->save()) {
                        if (request('payments')) {
                            $payments = request('payments');
                            for ($i = 0; $i < count($payments); $i++) {
                                if ($payments[$i]['payment_method']) {
                                    $purchaseOrderPayment = new PurchaseOrderPayments();
                                    $purchaseOrderPayment->purchase_order_id = $purchaseOrder->id;
                                    $purchaseOrderPayment->payment_recieved_date = $payments[$i]['payment_recieved_date'];
                                    $purchaseOrderPayment->amount = $payments[$i]['amount'];
                                    $purchaseOrderPayment->payment_method = $payments[$i]['payment_method'];
                                    $purchaseOrderPayment->save();
                                } else {
                                    return response()->json([
                                        'success' => false,
                                        'message' => "Payment is required."
                                    ], 400);
                                }
                            }
                        }
                    }
                    if ($purchaseOrder->save()) {
                        if (request('noItems')) {
                            $items = request('noItems');
                            $settings = Setting::first();
                            for ($i = 0; $i < count($items); $i++) {
                                if ($items[$i]['item_id'] != 0) {
                                    if ($items[$i]['disable'] == false) {
                                        $item = ItemMaster::where('id', '=', $items[$i]['item_id'])->first();
                                        if (!$item->unit_cost) {
                                            $item->unit_cost = $items[$i]['item_price'];
                                        }
                                        $item->update();
                                    }
                                    //For Kit Items
                                    if ($items[$i]['product_type'] === 'kit') {
                                        if ($settings->kit_splitting) {
                                            $kitItemsList = KitItems::where('product_id', '=', $items[$i]['item_id'])->get();
                                            for ($kitItemIndex = 0; $kitItemIndex < sizeof($kitItemsList); $kitItemIndex++) {
                                                $kitItem = ItemMaster::where('id', '=', $kitItemsList[$kitItemIndex]['sub_product_id'])->first();
                                                $purchaseOrderItem = new PurchaseOrderItems();
                                                $purchaseOrderItem->purchase_order_id = $purchaseOrder->id;
                                                $purchaseOrderItem->item_id = $kitItemsList[$kitItemIndex]['sub_product_id'];
                                                $purchaseOrderItem->parent_item_id = $items[$i]['item_id'];
                                                $purchaseOrderItem->order_qty = $kitItemsList[$kitItemIndex]['quantity'] * $items[$i]['order_qty'];
                                                $purchaseOrderItem->item_price = $kitItem->unit_cost;
                                                $purchaseOrderItem->item_discount = 0;
                                                $purchaseOrderItem->save();
                                                $purchaseOrderItem->item_total = $purchaseOrderItem->order_qty * $purchaseOrderItem->item_price;
                                                $purchaseOrderItem->save();
                                            }
                                        } else {
                                            $purchaseOrderItem = new PurchaseOrderItems();
                                            $purchaseOrderItem->purchase_order_id = $purchaseOrder->id;
                                            $purchaseOrderItem->item_id = $items[$i]['item_id']; //['id'];
                                            $purchaseOrderItem->order_qty = $items[$i]['order_qty'];
                                            $purchaseOrderItem->item_price = $items[$i]['item_price'];
                                            $purchaseOrderItem->item_discount = $items[$i]['item_discount'];
                                            $purchaseOrderItem->item_total = $items[$i]['item_total'];
                                            $purchaseOrderItem->save();
                                        }
                                    } else if ($items[$i]['product_type'] === 'assembly-product') {
                                        //For Assembly Items
                                        if ($settings->assembly_splitting) {
                                            $kitItemsList = KitItems::where('product_id', '=', $items[$i]['item_id'])->get();
                                            for ($kitItemIndex = 0; $kitItemIndex < sizeof($kitItemsList); $kitItemIndex++) {
                                                $kitItem = ItemMaster::where('id', '=', $kitItemsList[$kitItemIndex]['sub_product_id'])->first();
                                                $purchaseOrderItem = new PurchaseOrderItems();
                                                $purchaseOrderItem->purchase_order_id = $purchaseOrder->id;
                                                $purchaseOrderItem->item_id = $kitItemsList[$kitItemIndex]['sub_product_id'];
                                                $purchaseOrderItem->parent_item_id = $items[$i]['item_id'];
                                                $purchaseOrderItem->order_qty = $kitItemsList[$kitItemIndex]['quantity'] * $items[$i]['order_qty'];
                                                $purchaseOrderItem->item_price = $kitItem->unit_cost;
                                                $purchaseOrderItem->item_discount = 0;
                                                $purchaseOrderItem->save();
                                                $purchaseOrderItem->item_total = $purchaseOrderItem->order_qty * $purchaseOrderItem->item_price;
                                                $purchaseOrderItem->save();
                                            }
                                        } else {
                                            $purchaseOrderItem = new PurchaseOrderItems();
                                            $purchaseOrderItem->purchase_order_id = $purchaseOrder->id;
                                            $purchaseOrderItem->item_id = $items[$i]['item_id']; //['id'];
                                            $purchaseOrderItem->order_qty = $items[$i]['order_qty'];
                                            $purchaseOrderItem->item_price = $items[$i]['item_price'];
                                            $purchaseOrderItem->item_discount = $items[$i]['item_discount'];
                                            $purchaseOrderItem->item_total = $items[$i]['item_total'];
                                            $purchaseOrderItem->save();
                                        }
                                    } else {
                                        $purchaseOrderItem = new PurchaseOrderItems();
                                        $purchaseOrderItem->purchase_order_id = $purchaseOrder->id;
                                        $purchaseOrderItem->item_id = $items[$i]['item_id']; //['id'];
                                        $purchaseOrderItem->order_qty = $items[$i]['order_qty'];
                                        $purchaseOrderItem->item_price = $items[$i]['item_price'];
                                        $purchaseOrderItem->item_discount = $items[$i]['item_discount'];
                                        $purchaseOrderItem->item_total = $items[$i]['item_total'];
                                        $purchaseOrderItem->save();
                                    }
                                }
                            }
                            $allItems = PurchaseOrderItems::where([['purchase_order_id', '=', $purchaseOrder->id], ['is_delete', '=', 0]])->get();
                            $total = 0;
                            for ($si = 0; $si < sizeof($allItems); $si++) {
                                $total = $total + $allItems[$si]['item_total'];
                            }
                            $discount = $total - $purchaseOrder->sub_total;
                            $purchaseOrder->discount = $discount;
                            $purchaseOrder->discount_percent = $discount  / $total * 100;
                            $purchaseOrder->save();
                        }
                    }

                    $encString = json_encode($request->input());

                    $orderHistory = new OrderHistory();
                    $orderHistory->order_id = $purchaseOrder->id;
                    $orderHistory->user_id = auth()->user()->id;
                    $orderHistory->user_name = auth()->user()->name;
                    $orderHistory->action = 'Created';
                    $orderHistory->type = 'purchase-order';
                    $orderStatus = $this->getStatusAsString($purchaseOrder->status, 'po');
                    $orderHistory->status = $orderStatus;
                    $orderHistory->description = $encString;
                    $orderHistory->related_to = '-';
                    $orderHistory->last_modified = date('Y-m-d H:i:s');
                    $orderHistory->save();

                    DB::commit();

                    return response()->json([
                        'success' => true,
                        'message' => "Purchase Order Created"
                    ], 201);
                } else {
                    return response()->json([
                        'customer_id' => ["Please select a customer"]
                    ], 400);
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
        try {
            if (auth()->user()->hasPermission('PurchaseOrder')) {

                $purchaseOrder = PurchaseOrder::where([
                    ['purchase_order.is_delete', '=', 0],
                    ['purchase_order.id', '=', $id]
                ])->leftjoin('vendors', 'purchase_order.vendor_name', '=', 'vendors.id')
                    ->leftjoin('contacts', 'purchase_order.contact_name', '=', 'contacts.id')
                    ->leftjoin('stock_locations', 'purchase_order.deliver_to_location', '=', 'stock_locations.id')
                    ->leftjoin('users', 'purchase_order.assigned_to', '=', 'users.id')
                    ->leftjoin('carriers', 'purchase_order.Carrier', '=', 'carriers.id')
                    ->leftjoin('shipping_methods', 'purchase_order.ship_method', '=', 'shipping_methods.id')
                    ->select('purchase_order.*', 'users.name as user_label', 'vendors.name as vendor_label', 'contacts.first_name', 'contacts.last_name', 'stock_locations.location_code as location_label', 'carriers.name as carrier_name', 'shipping_methods.method_name as ship_method_name')->first();

                $orderStatus = $this->getStatusAsString($purchaseOrder->status, 'po'); // getting this method from trait
                $orderStatusArray = explode(',', $orderStatus);
                for ($i = 0; $i < sizeof($orderStatusArray); $i++) {
                    if (!$orderStatusArray[$i]) {
                        unset($orderStatusArray[$i]);
                    }
                }
                $purchaseOrder->status = $orderStatusArray;
                $cust_id = $purchaseOrder->contact_name;

                $purchaseOrderItem = PurchaseOrderItems::where([
                    ['purchase_order_id', '=', $id],
                    ['is_delete', '=', 0],
                ])->get();
                $purchaseOrderPayment = PurchaseOrderPayments::where([
                    ['purchase_order_id', '=', $id],
                    ['is_delete', '=', 0],
                ])->get();
                $organization = Organization::select('*')->first();
                return response()->json([
                    'success' => true,
                    'data' => $purchaseOrder,
                    'orderStatus' => $orderStatusArray,
                    'item' => $purchaseOrderItem,
                    'organization' => $organization,
                    // 'customer' => $customer,
                    'payments' => $purchaseOrderPayment,
                ], 200);
            } else {
                return response()->json([
                    'success' => true,
                    'message' => "Invalid Permissions"
                ], 200);
            }
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong, Please try again after sometime or Contact The Support Team.',
                'error' => $e,
            ], 500);
        }
    }
    public function update(Request $request, $id)
    {
        try {
            if (auth()->user()->hasPermission('PurchaseOrder Edit')) {
                DB::beginTransaction();
                $Custid = request('customer_id');
                //validation rule
                $rules = [
                    'customer_id' => 'required',
                    'noItems' => 'required',
                    'payments' => 'required',
                    'deliver_to_location' => 'required',
                ];
                $attributeNames = [
                    'customer_id' => 'Customer Name',
                    'noItems' => 'Items',
                    'deliver_to_location' => 'Delivery Location',
                ];
                $validator = Validator::make($request->all(), $rules);
                $validator->setAttributeNames($attributeNames);
                if ($validator->fails()) {
                    return response()->json($validator->errors(), 400);
                }
                $whereConditions = [
                    ['is_delete', '=', 0],
                    ['id', '=', $id]
                ];

                $purchaseOrder = PurchaseOrder::where($whereConditions)->first();
                $purchaseOrder->contact_name = $Custid;

                $purchaseOrder->subject = request('subject');
                $purchaseOrder->vendor_name = request('vendor_name');
                $purchaseOrder->requisition_no = request('requisition_no');
                if (request('phone')) {
                    $num = SalesOrderController::phoneValidation(request('phone'));
                    if ($num) {
                        $purchaseOrder->phone = request('phone');
                    } else {
                        return response()->json(['phone' => ['phone number is invalid']], 400);
                    }
                }
                $purchaseOrder->due_date = request('due_date');
                $purchaseOrder->fax = request('fax');
                $purchaseOrder->Carrier = request('Carrier');
                $purchaseOrder->ship_method = request('ship_method');
                $purchaseOrder->deliver_to_location = request('deliver_to_location');
                $purchaseOrder->assigned_to = request('assigned_to');
                if (request('status')) {
                    $orderStatus = request('status');
                    $orderStatusNum = 1;
                    for ($i = 0; $i < count($orderStatus); $i++) {
                        $orderStatusNum = $this->setStatusChecked($orderStatus[$i], $orderStatusNum, 'po');
                    }
                    $purchaseOrder->status = $orderStatusNum;
                }
                $purchaseOrder->related_so_number = request('related_so_number');
                $purchaseOrder->billto = request('billto');
                $purchaseOrder->deliver_to = request('deliver_to');
                $purchaseOrder->terms_and_conditions = request('terms_and_conditions');
                $purchaseOrder->description = request('description');
                $purchaseOrder->discount = request('discount');
                $purchaseOrder->discount_percent = request('discount_percent');
                $purchaseOrder->sub_total = request('sub_total');
                $purchaseOrder->shipping_cost = request('shipping_cost');
                $purchaseOrder->c_gst = request('c_gst');
                $purchaseOrder->s_gst = request('s_gst');
                $purchaseOrder->grand_total = request('grand_total');
                $purchaseOrder->amount_received = request('amount_received');
                $purchaseOrder->balance_due = request('balance_due');
                $purchaseOrder->change_due = request('change_due');
                $purchaseOrder->is_delete = 0;
                if (request('address')) {
                    $address = request('address');
                    $purchaseOrder->billing_street = $address['billing_street'];
                    $purchaseOrder->billing_city = $address['billing_city'];
                    $purchaseOrder->billing_state = $address['billing_state'];
                    $purchaseOrder->billing_zip = $address['billing_zip'];
                    $purchaseOrder->billing_country = $address['billing_country'];
                    $purchaseOrder->shipping_street = $address['shipping_street'];
                    $purchaseOrder->shipping_city = $address['shipping_city'];
                    $purchaseOrder->shipping_state = $address['shipping_state'];
                    $purchaseOrder->shipping_zip = $address['shipping_zip'];
                    $purchaseOrder->shipping_country = $address['shipping_country'];
                }
                if ($purchaseOrder->update()) {
                    if (request('payments')) {
                        if (sizeof(request('payments'))) {
                            PurchaseOrderPayments::where('purchase_order_id', '=', $id)->delete();
                            $payments = request('payments');
                            for ($i = 0; $i < count($payments); $i++) {
                                if ($payments[$i]['payment_method']) {
                                    $purchaseOrderPayment = new PurchaseOrderPayments();
                                    $purchaseOrderPayment->purchase_order_id = $purchaseOrder->id;
                                    $purchaseOrderPayment->payment_recieved_date = $payments[$i]['payment_recieved_date'];
                                    $purchaseOrderPayment->amount = $payments[$i]['amount'];
                                    $purchaseOrderPayment->payment_method = $payments[$i]['payment_method'];
                                    $purchaseOrderPayment->save();
                                } else {
                                    return response()->json([
                                        'success' => false,
                                        'message' => "Payment is required."
                                    ], 400);
                                }
                            }
                        }
                    }
                }
                if ($purchaseOrder->update()) {
                    if (sizeof(request('noItems'))) {
                        PurchaseOrderItems::where('purchase_order_id', '=', $id)->delete();
                        $items = request('noItems');
                        $settings = Setting::first();
                        for ($i = 0; $i < count($items); $i++) {
                            if ($items[$i]['item_id'] != 0) {
                                if ($items[$i]['disable'] == false) {
                                    $item = ItemMaster::where('id', '=', $items[$i]['item_id'])->first();
                                    if (!$item->unit_cost) {
                                        $item->unit_cost = $items[$i]['item_price'];
                                    }
                                    $item->update();
                                }

                                //For Kit Items
                                if ($items[$i]['product_type'] === 'kit') {
                                    if ($settings->kit_splitting) {
                                        $kitItemsList = KitItems::where('product_id', '=', $items[$i]['item_id'])->get();
                                        for ($kitItemIndex = 0; $kitItemIndex < sizeof($kitItemsList); $kitItemIndex++) {
                                            $kitItem = ItemMaster::where('id', '=', $kitItemsList[$kitItemIndex]['sub_product_id'])->first();
                                            $purchaseOrderItem = new PurchaseOrderItems();
                                            $purchaseOrderItem->purchase_order_id = $purchaseOrder->id;
                                            $purchaseOrderItem->item_id = $kitItemsList[$kitItemIndex]['sub_product_id'];
                                            $purchaseOrderItem->parent_item_id = $items[$i]['item_id'];
                                            $purchaseOrderItem->order_qty = $kitItemsList[$kitItemIndex]['quantity'] * $items[$i]['order_qty'];
                                            $purchaseOrderItem->item_price = $kitItem->unit_cost;
                                            $purchaseOrderItem->item_discount = 0;
                                            $purchaseOrderItem->save();
                                            $purchaseOrderItem->item_total = $purchaseOrderItem->order_qty * $purchaseOrderItem->item_price;
                                            $purchaseOrderItem->save();
                                        }
                                    } else {
                                        $purchaseOrderItem = new PurchaseOrderItems();
                                        $purchaseOrderItem->purchase_order_id = $purchaseOrder->id;
                                        $purchaseOrderItem->item_id = $items[$i]['item_id']; //['id'];
                                        $purchaseOrderItem->order_qty = $items[$i]['order_qty'];
                                        $purchaseOrderItem->item_price = $items[$i]['item_price'];
                                        $purchaseOrderItem->item_discount = $items[$i]['item_discount'];
                                        $purchaseOrderItem->item_total = $items[$i]['item_total'];
                                        $purchaseOrderItem->save();
                                    }
                                } else if ($items[$i]['product_type'] === 'assembly-product') {
                                    //For Assembly Items
                                    if ($settings->assembly_splitting) {
                                        $kitItemsList = KitItems::where('product_id', '=', $items[$i]['item_id'])->get();
                                        for ($kitItemIndex = 0; $kitItemIndex < sizeof($kitItemsList); $kitItemIndex++) {
                                            $kitItem = ItemMaster::where('id', '=', $kitItemsList[$kitItemIndex]['sub_product_id'])->first();
                                            $purchaseOrderItem = new PurchaseOrderItems();
                                            $purchaseOrderItem->purchase_order_id = $purchaseOrder->id;
                                            $purchaseOrderItem->item_id = $kitItemsList[$kitItemIndex]['sub_product_id'];
                                            $purchaseOrderItem->parent_item_id = $items[$i]['item_id'];
                                            $purchaseOrderItem->order_qty = $kitItemsList[$kitItemIndex]['quantity'] * $items[$i]['order_qty'];
                                            $purchaseOrderItem->item_price = $kitItem->unit_cost;
                                            $purchaseOrderItem->item_discount = 0;
                                            $purchaseOrderItem->save();
                                            $purchaseOrderItem->item_total = $purchaseOrderItem->order_qty * $purchaseOrderItem->item_price;
                                            $purchaseOrderItem->save();
                                        }
                                    } else {
                                        $purchaseOrderItem = new PurchaseOrderItems();
                                        $purchaseOrderItem->purchase_order_id = $purchaseOrder->id;
                                        $purchaseOrderItem->item_id = $items[$i]['item_id']; //['id'];
                                        $purchaseOrderItem->order_qty = $items[$i]['order_qty'];
                                        $purchaseOrderItem->item_price = $items[$i]['item_price'];
                                        $purchaseOrderItem->item_discount = $items[$i]['item_discount'];
                                        $purchaseOrderItem->item_total = $items[$i]['item_total'];
                                        $purchaseOrderItem->save();
                                    }
                                } else {
                                    $purchaseOrderItem = new PurchaseOrderItems();
                                    $purchaseOrderItem->purchase_order_id = $purchaseOrder->id;
                                    $purchaseOrderItem->item_id = $items[$i]['item_id']; //['id'];
                                    $purchaseOrderItem->order_qty = $items[$i]['order_qty'];
                                    $purchaseOrderItem->item_price = $items[$i]['item_price'];
                                    $purchaseOrderItem->item_discount = $items[$i]['item_discount'];
                                    $purchaseOrderItem->item_total = $items[$i]['item_total'];
                                    $purchaseOrderItem->save();
                                }
                            }
                        }
                        $allItems = PurchaseOrderItems::where([['purchase_order_id', '=', $purchaseOrder->id], ['is_delete', '=', 0]])->get();
                        $total = 0;
                        for ($si = 0; $si < sizeof($allItems); $si++) {
                            $total = $total + $allItems[$si]['item_total'];
                        }
                        $discount = $total - $purchaseOrder->sub_total;
                        $purchaseOrder->discount = $discount;
                        $purchaseOrder->discount_percent = $discount  / $total * 100;
                        $purchaseOrder->save();
                    }
                }

                $encString = json_encode($request->input());
                $orderHistory = new OrderHistory();
                $orderHistory->order_id = $purchaseOrder->id;
                $orderHistory->user_id = auth()->user()->id;
                $orderHistory->user_name = auth()->user()->name;
                $orderHistory->action = 'Edited';
                $orderHistory->type = 'purchase-order';
                $orderStatus = $this->getStatusAsString($purchaseOrder->status, 'po');
                $orderHistory->status = $orderStatus;
                $orderHistory->description = $encString;
                $orderHistory->related_to = '-';
                $orderHistory->last_modified = date('Y-m-d H:i:s');
                $orderHistory->save();

                DB::commit();

                return response()->json([
                    'success' => true,
                    'message' => "Order Updated"
                ], 200);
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
                'error' => $e,
            ], 500);
        }
    }
    public function delete($id)
    {
        try {
            if (auth()->user()->hasPermission('PurchaseOrder Delete')) {
                DB::beginTransaction();
                $purchaseOrder = PurchaseOrder::where('id', $id)->update(['is_delete' =>  1]);
                $purchaseOrderItems = PurchaseOrderItems::where('purchase_order_id', $id)->update(['is_delete' =>  1]);
                $purchaseOrderPayments = PurchaseOrderPayments::where('purchase_order_id')->update(['is_delete' =>  1]);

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

    public function ReceivedPOList(Request $request)
    {
        try {
            if (auth()->user()->hasPermission('PurchaseOrder Receive')) {
                $whereConditions = [
                    ['po.is_delete', '=', 0],
                ];
                if (!empty($request->get('customerName'))) {
                    array_push($whereConditions, [DB::raw('CONCAT_WS(" ", contacts.first_name, contacts.last_name)'), 'like', '%' . trim(request('customerName')) . '%']);
                }
                if (!empty($request->get('purchaseOrderId'))) {
                    array_push($whereConditions, ['po.id', 'like', '%' . trim(request('purchaseOrderId')) . '%']);
                }

                $data = DB::table('purchase_order as po')->select('po.id', 'status')->where('po.is_delete', '=', 0)->get();

                $receiveIdList = [];
                for ($i = 0; $i < sizeof($data); $i++) {
                    $orderStatus = $this->getStatusAsString($data[$i]->status, 'po'); // getting this method from trait
                    if (str_contains($orderStatus, 'Received')) {
                        continue;
                    } else {
                        array_push($receiveIdList, $data[$i]->id);
                    }
                }

                $receiveList = DB::table('purchase_order as po')->leftJoin('contacts', 'po.contact_name', '=', 'contacts.id')
                    ->select('po.id', 'po.grand_total', 'contacts.id as customer_id', 'contacts.first_name', 'contacts.last_name')
                    ->whereIn('po.id', $receiveIdList)->where($whereConditions)->orderBy('po.id', 'DESC')->paginate(config('app.row_per_page'));

                return new PurchaseOrderResource($receiveList);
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

    public function receivedPoUpdate(Request $request, $id)
    {
        try {
            if (auth()->user()->hasPermission('PurchaseOrder Receive')) {
                DB::beginTransaction();
                $purchaseOrder = PurchaseOrder::select('purchase_order.id', 'purchase_order.status', 'purchase_order.deliver_to_location', 'l.location_code')
                    ->leftjoin('stock_locations as l', 'l.id', '=', 'purchase_order.deliver_to_location')
                    ->where('purchase_order.id', $id)->first();

                $purchaseOrderItems = PurchaseOrderItems::select('purchase_order_items.item_id', 'purchase_order_items.order_qty', 'purchase_order_items.item_price', 'item.item_name')
                    ->leftjoin('item_masters as item', 'item.id', '=', 'purchase_order_items.item_id')
                    ->where([['purchase_order_items.purchase_order_id', '=', $id], ['purchase_order_items.is_delete', '=', 0]])->get();

                $orderStatus = $this->getStatusAsString($purchaseOrder->status, 'po'); // getting this method from trait
                if (str_contains($orderStatus, 'Received')) {
                    return response()->json([
                        'success' => true,
                        'message' => "Order Already Received"
                    ], 201);
                } else {
                    $orderStatus = explode(',', $orderStatus);
                    array_push($orderStatus, 'Received');
                    array_push($orderStatus, 'Completed');
                    $orderStatusNum = 1;
                    for ($j = 0; $j < sizeof($orderStatus); $j++) {
                        $orderStatusNum = $this->setStatusChecked($orderStatus[$j], $orderStatusNum, 'po');
                    }
                    $purchaseOrder->status = $orderStatusNum;
                    $purchaseOrder->update();

                    $encString = json_encode($request->input());

                    // Order History table
                    $orderHistory = new OrderHistory();
                    $orderHistory->order_id = $purchaseOrder->id;
                    $orderHistory->user_id = auth()->user()->id;
                    $orderHistory->user_name = auth()->user()->name;
                    $orderHistory->action = 'Received';
                    $orderHistory->type = 'purchase-order';
                    $orderStatus = $this->getStatusAsString($purchaseOrder->status, 'po');
                    $orderHistory->status = $orderStatus;
                    $orderHistory->description = $encString;
                    $orderHistory->related_to = '-';
                    $orderHistory->last_modified = date('Y-m-d H:i:s');
                    $orderHistory->save();

                    for ($i = 0; $i < sizeof($purchaseOrderItems); $i++) {
                        $inventory = ProductStockLocation::where([
                            ['product_id', '=', $purchaseOrderItems[$i]->item_id],
                            ['location_id', '=', $purchaseOrder->deliver_to_location]
                        ])->first();

                        if ($inventory) {
                            $locationQty = $inventory->qty_in_stock;
                            $inventory->qty_in_stock = $inventory->qty_in_stock + $purchaseOrderItems[$i]->order_qty;
                            $inventory->update();
                        } else {
                            $locationQty = 0;
                            $newInventory = new ProductStockLocation();
                            $newInventory->product_id = $purchaseOrderItems[$i]->item_id;
                            $newInventory->location_id = $purchaseOrder->deliver_to_location;
                            $newInventory->qty_in_stock = $purchaseOrderItems[$i]->order_qty;
                            $newInventory->re_order_level = 0;
                            $newInventory->preferred_stock_level = 0;
                            $newInventory->save();
                        }

                        $inventoryHistory = new InventoryHistory();
                        $inventoryHistory->product_id = $purchaseOrderItems[$i]->item_id;
                        $inventoryHistory->location_id = $purchaseOrder->deliver_to_location;
                        $inventoryHistory->order_qty = $purchaseOrderItems[$i]->order_qty;
                        $inventoryHistory->location_qty = $locationQty;
                        $inventoryHistory->total_qty = $locationQty + $purchaseOrderItems[$i]->order_qty;
                        $inventoryHistory->unitcost = $purchaseOrderItems[$i]->item_price;
                        $inventoryHistory->userid = auth()->user()->id;
                        $inventoryHistory->record_source = 'po';
                        $inventoryHistory->addedondate = date("Y-m-d");
                        $inventoryHistory->save();
                        $inventoryHistory->notes = "The Purchase Order No: " . $purchaseOrder->id . " Purchased Item: " . $purchaseOrderItems[$i]->item_name . " Qty: " . $purchaseOrderItems[$i]->order_qty . " For Location: " . $purchaseOrder->location_code . " Total Quantity is: " . $inventoryHistory->total_qty;
                        $inventoryHistory->save();
                    }
                }
                DB::commit();

                return response()->json([
                    'success' => true,
                    'message' => "Order Received"
                ], 201);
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
                'error' => $e,
            ], 500);
        }
    }
}
