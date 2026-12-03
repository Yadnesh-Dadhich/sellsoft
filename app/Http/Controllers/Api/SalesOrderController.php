<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SalesOrder;
use App\Models\SalesOrderItem;
use Illuminate\Support\Facades\DB;
use Validator;
use App\Http\Resources\SalesOrderResource;
use App\Models\Contact;
use App\Models\InventoryHistory;
use App\Models\ItemMaster;
use App\Models\KitItems;
use App\Models\OrderHistory;
use App\Models\Organization;
use App\Models\ProductStockLocation;
use App\Models\SalesOrderPayments;
use App\Models\Setting;
use App\Models\StockLocation;
use App\Traits\StatusTrait;

class SalesOrderController extends Controller
{
    use StatusTrait;
    public function phoneValidation($string)
    {
        return preg_match('/^\+?\(?(\d{3})\)?[- ]?(\d{3})[- ]?(\d{1,6})$/', $string);
    }

    public function index(Request $request)
    {
        if (auth()->user()->hasPermission('Sales Order List')) {
            try {
                $whereConditions = [
                    ['s.is_deleted', '=', 0],
                ];
                if (!empty($request->get('customerName'))) {
                    array_push($whereConditions, [DB::raw('CONCAT_WS(" ", contacts.first_name, contacts.last_name)'), 'like', '%' . trim(request('customerName')) . '%']);
                }
                if (!empty($request->get('salesOrderId'))) {
                    array_push($whereConditions, ['s.id', 'like', '%' . trim(request('salesOrderId')) . '%']);
                }
                if (!empty($request->get('dropdown'))) {
                    $data = DB::table('sales_orders as s')->leftJoin('contacts', 's.customer_id', '=', 'contacts.id')
                        ->select('s.id', 's.grand_total', 'contacts.id as customer_id', 'contacts.first_name', 'contacts.last_name', 'contacts.email')
                        ->where($whereConditions)->orderBy('s.id', 'DESC')->get();
                } else {
                    $data = DB::table('sales_orders as s')->leftJoin('contacts', 's.customer_id', '=', 'contacts.id')
                        ->select('s.id', 's.grand_total', 'contacts.id as customer_id', 'contacts.first_name', 'contacts.last_name', 'contacts.email')
                        ->where($whereConditions)->orderBy('s.id', 'DESC')->paginate(config('app.row_per_page'));
                }
                return new SalesOrderResource($data);
            } catch (\Exception $e) {
                throw $e;
            }
        } else {
            return response()->json([
                'success' => true,
                'message' => "Invalid Permissions"
            ], 200);
        }
    }
    public function store(Request $request)
    {
        if (auth()->user()->hasPermission('Add Sales Order')) {
            DB::beginTransaction();
            try {
                if ($request->newContact) {
                    $rules = [
                        'first_name' => 'required|string',
                    ];
                    $validator = Validator::make($request->all(), $rules);
                    if ($validator->fails()) {
                        return response()->json($validator->errors(), 400);
                    }
                    $customer = new Contact();
                    $customer->first_name = request('first_name');
                    $customer->last_name = request('last_name');
                    $address = request('address');
                    $customer->billing_street = $address['billing_street'];
                    $customer->billing_city = $address['billing_city'];
                    $customer->billing_state = $address['billing_state'];
                    $customer->billing_zip = $address['billing_zip'];
                    $customer->billing_country = $address['billing_country'];
                    $customer->shipping_street = $address['shipping_street'];
                    $customer->shipping_city = $address['shipping_city'];
                    $customer->shipping_state = $address['shipping_state'];
                    $customer->shipping_zip = $address['shipping_zip'];
                    $customer->shipping_country = $address['shipping_country'];
                    $customer->added_by = auth()->user()->id;
                    $customer->save();
                    $id = $customer->id;
                } else {
                    $id = request('customer_id');
                }
                $rules = [
                    'customer_id' => 'required',
                    'noItems' => 'required',
                    'payments' => 'required',
                    'location_id' => 'required',
                ];

                $validator = Validator::make($request->all(), $rules);
                if ($validator->fails()) {
                    return response()->json($validator->errors(), 400);
                }
                if ($id) {
                    $salesOrder = new SalesOrder();
                    $salesOrder->customer_id = $id;

                    //contact Number and address update if not availible
                    $contact = Contact::where([['is_delete', '=', 0], ['id', '=', $id]])->first();
                    $address = request('address');
                    if (!$contact->billing_street) {
                        $contact->billing_street = $address['billing_street'];
                    }
                    if (!$contact->billing_city) {
                        $contact->billing_city = $address['billing_city'];
                    }
                    if (!$contact->billing_state) {
                        $contact->billing_state = $address['billing_state'];
                    }
                    if (!$contact->billing_zip) {
                        $contact->billing_zip = $address['billing_zip'];
                    }
                    if (!$contact->billing_country) {
                        $contact->billing_country = $address['billing_country'];
                    }
                    if (!$contact->shipping_street) {
                        $contact->shipping_street = $address['shipping_street'];
                    }
                    if (!$contact->shipping_city) {
                        $contact->shipping_city = $address['shipping_city'];
                    }
                    if (!$contact->shipping_state) {
                        $contact->shipping_state = $address['shipping_state'];
                    }
                    if (!$contact->shipping_zip) {
                        $contact->shipping_zip = $address['shipping_zip'];
                    }
                    if (!$contact->shipping_country) {
                        $contact->shipping_country = $address['shipping_country'];
                    }
                    $contactNum = $contact->office_phone;
                    if (!$contactNum && request('contactNum')) {
                        $validNumber = $this->phoneValidation(request('contactNum'));
                        if ($validNumber) {
                            $contact->office_phone = request('contactNum');
                            $contact->update();
                        } else {
                            return response()->json([
                                'contactNum' => "contact number invalid"
                            ], 400);
                        }
                    }
                    $contact->update();
                    //Contact End

                    $salesOrder->added_by_user_id = auth()->user()->id;
                    $salesOrder->location_id = request('location_id');
                    $salesOrder->carrier = request('carrier');
                    $salesOrder->shipping_method = request('shipping_method');
                    $salesOrder->pricebook_id = request('pricebook_id');
                    $salesOrder->discount = request('discount');
                    $salesOrder->discount_percent = request('discount_percent');
                    $salesOrder->shipping_cost = request('shipping_cost');
                    $salesOrder->sub_total = request('sub_total');
                    $salesOrder->c_gst = request('c_gst');
                    $salesOrder->s_gst = request('s_gst');
                    $salesOrder->grand_total = request('grand_total');
                    $salesOrder->amount_received = request('amount_received');
                    $salesOrder->balance_due = request('balance_due');
                    $salesOrder->change_due = request('change_due');
                    $salesOrder->added_on_date = date("Y-m-d");
                    $salesOrder->updated_on_date = date("Y-m-d");
                    if (request('order_status')) {
                        $orderStatus = request('order_status');
                        $orderStatusNum = 1;
                        for ($i = 0; $i < count($orderStatus); $i++) {
                            $orderStatusNum = $this->setStatusChecked($orderStatus[$i], $orderStatusNum, 'so');
                        }
                        $salesOrder->order_status = $orderStatusNum;
                    }
                    if (request('address')) {
                        $address = request('address');
                        $salesOrder->billing_street = $address['billing_street'];
                        $salesOrder->billing_city = $address['billing_city'];
                        $salesOrder->billing_state = $address['billing_state'];
                        $salesOrder->billing_zip = $address['billing_zip'];
                        $salesOrder->billing_country = $address['billing_country'];
                        $salesOrder->shipping_street = $address['shipping_street'];
                        $salesOrder->shipping_city = $address['shipping_city'];
                        $salesOrder->shipping_state = $address['shipping_state'];
                        $salesOrder->shipping_zip = $address['shipping_zip'];
                        $salesOrder->shipping_country = $address['shipping_country'];
                    }
                    if ($salesOrder->save()) {
                        if (request('payments')) {
                            $payments = request('payments');
                            for ($i = 0; $i < count($payments); $i++) {
                                if ($payments[$i]['payment_method']) {
                                    $salesOrderPayment = new SalesOrderPayments();
                                    $salesOrderPayment->sales_order_id = $salesOrder->id;
                                    $salesOrderPayment->payment_recieved_date = $payments[$i]['payment_recieved_date'];
                                    $salesOrderPayment->amount = $payments[$i]['amount'];
                                    $salesOrderPayment->payment_method = $payments[$i]['payment_method'];
                                    $salesOrderPayment->save();
                                } else {
                                    return response()->json([
                                        'success' => false,
                                        'message' => "Payment is required."
                                    ], 400);
                                }
                            }
                        }
                    }
                    if ($salesOrder->save()) {
                        if (request('noItems')) {
                            $items = request('noItems');
                            $settings = Setting::first();
                            for ($i = 0; $i < count($items); $i++) {
                                if ($items[$i]['item_id'] == 0) {
                                    $newItem = new ItemMaster();
                                    $newItem->item_name = $items[$i]['item_name'];
                                    $newItem->unit_cost = $items[$i]['item_price'];
                                    if ($settings->auto_generate_product_code) {
                                        $newItem->item_code = $settings->product_code;
                                        $settings->product_code = $settings->product_code + 1;
                                        $settings->save();
                                    } else {
                                        $itemCodeString = str_replace(" ", "-", $items[$i]['item_name']);
                                        $newItem->item_code = preg_replace('/[^a-zA-Z0-9 -]/s', '', $itemCodeString);
                                    }
                                    if ($settings->auto_generate_barcode) {
                                        $newItem->barcode = $settings->product_barcode;
                                        $settings->product_barcode = $settings->product_barcode + 1;
                                        $settings->save();
                                    }
                                    $newItem->product_type = 'basic';
                                    $itemSaved = $newItem->save();
                                    if ($itemSaved) {
                                        $stockLocations = StockLocation::where('is_delete', '=', 0)->pluck('id');
                                        for ($j = 0; $j < sizeof($stockLocations); $j++) {
                                            $productStockLocation = ProductStockLocation::where(
                                                [
                                                    ['product_id', '=', $newItem->id],
                                                    ['location_id', '=', $stockLocations[$j]]
                                                ]
                                            )->first();
                                            if (!$productStockLocation) {
                                                $newProductStockLocation = new ProductStockLocation();
                                                $newProductStockLocation->product_id = $newItem->id;
                                                $newProductStockLocation->location_id = $stockLocations[$j];
                                                $newProductStockLocation->qty_in_stock = 0;
                                                $newProductStockLocation->re_order_level = 0;
                                                $newProductStockLocation->preferred_stock_level = 0;
                                                $newProductStockLocation->save();
                                            }
                                        }
                                    }
                                    if ($itemSaved) {
                                        $salesOrderItem = new SalesOrderItem();
                                        $salesOrderItem->sales_order_id = $salesOrder->id;
                                        $salesOrderItem->item_id = $newItem->id; //['id'];
                                        $salesOrderItem->order_qty = $items[$i]['order_qty'];
                                        $salesOrderItem->item_price = $items[$i]['item_price'];
                                        $salesOrderItem->item_discount = $items[$i]['item_discount'];
                                        $salesOrderItem->cgst = $items[$i]['cgst'];
                                        $salesOrderItem->sgst = $items[$i]['sgst'];
                                        $salesOrderItem->item_total = $items[$i]['item_total'];
                                        $salesOrderItem->added_on_date = date("Y-m-d");
                                        $salesOrderItem->updated_on_date = date("Y-m-d");
                                        $salesOrderItem->save();
                                    }
                                } else if ($items[$i]['item_id'] != 0) {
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
                                                $salesOrderItem = new SalesOrderItem();
                                                $salesOrderItem->sales_order_id = $salesOrder->id;
                                                $salesOrderItem->item_id = $kitItemsList[$kitItemIndex]['sub_product_id'];
                                                $salesOrderItem->parent_item_id = $items[$i]['item_id'];
                                                $salesOrderItem->order_qty = $kitItemsList[$kitItemIndex]['quantity'] * $items[$i]['order_qty'];
                                                $salesOrderItem->item_price = $kitItem->unit_cost;
                                                $salesOrderItem->item_discount = 0;
                                                $salesOrderItem->added_on_date = date("Y-m-d");
                                                $salesOrderItem->updated_on_date = date("Y-m-d");
                                                $salesOrderItem->save();
                                                $salesOrderItem->item_total = $salesOrderItem->order_qty * $salesOrderItem->item_price;
                                                $salesOrderItem->cgst = $kitItem->cgst_percent * ($salesOrderItem->item_total / 100);
                                                $salesOrderItem->sgst = $kitItem->sgst_percent * ($salesOrderItem->item_total / 100);
                                                $salesOrderItem->save();
                                            }
                                        } else {
                                            $salesOrderItem = new SalesOrderItem();
                                            $salesOrderItem->sales_order_id = $salesOrder->id;
                                            $salesOrderItem->item_id = $items[$i]['item_id']; //['id'];
                                            $salesOrderItem->order_qty = $items[$i]['order_qty'];
                                            $salesOrderItem->item_price = $items[$i]['item_price'];
                                            $salesOrderItem->item_discount = $items[$i]['item_discount'];
                                            $salesOrderItem->cgst = $items[$i]['cgst'];
                                            $salesOrderItem->sgst = $items[$i]['sgst'];
                                            $salesOrderItem->item_total = $items[$i]['item_total'];
                                            $salesOrderItem->added_on_date = date("Y-m-d");
                                            $salesOrderItem->updated_on_date = date("Y-m-d");
                                            $salesOrderItem->save();
                                        }
                                    } else if ($items[$i]['product_type'] === 'assembly-product') {
                                        //For Assembly Items
                                        if ($settings->assembly_splitting) {
                                            $kitItemsList = KitItems::where('product_id', '=', $items[$i]['item_id'])->get();
                                            for ($kitItemIndex = 0; $kitItemIndex < sizeof($kitItemsList); $kitItemIndex++) {
                                                $kitItem = ItemMaster::where('id', '=', $kitItemsList[$kitItemIndex]['sub_product_id'])->first();
                                                $salesOrderItem = new SalesOrderItem();
                                                $salesOrderItem->sales_order_id = $salesOrder->id;
                                                $salesOrderItem->item_id = $kitItemsList[$kitItemIndex]['sub_product_id'];
                                                $salesOrderItem->parent_item_id = $items[$i]['item_id'];
                                                $salesOrderItem->order_qty = $kitItemsList[$kitItemIndex]['quantity'] * $items[$i]['order_qty'];
                                                $salesOrderItem->item_price = $kitItem->unit_cost;
                                                $salesOrderItem->item_discount = 0;
                                                $salesOrderItem->added_on_date = date("Y-m-d");
                                                $salesOrderItem->updated_on_date = date("Y-m-d");
                                                $salesOrderItem->save();
                                                $salesOrderItem->item_total = $salesOrderItem->order_qty * $salesOrderItem->item_price;
                                                $salesOrderItem->cgst = $kitItem->cgst_percent * ($salesOrderItem->item_total / 100);
                                                $salesOrderItem->sgst = $kitItem->sgst_percent * ($salesOrderItem->item_total / 100);
                                                $salesOrderItem->save();
                                            }
                                        } else {
                                            $salesOrderItem = new SalesOrderItem();
                                            $salesOrderItem->sales_order_id = $salesOrder->id;
                                            $salesOrderItem->item_id = $items[$i]['item_id']; //['id'];
                                            $salesOrderItem->order_qty = $items[$i]['order_qty'];
                                            $salesOrderItem->item_price = $items[$i]['item_price'];
                                            $salesOrderItem->item_discount = $items[$i]['item_discount'];
                                            $salesOrderItem->cgst = $items[$i]['cgst'];
                                            $salesOrderItem->sgst = $items[$i]['sgst'];
                                            $salesOrderItem->item_total = $items[$i]['item_total'];
                                            $salesOrderItem->added_on_date = date("Y-m-d");
                                            $salesOrderItem->updated_on_date = date("Y-m-d");
                                            $salesOrderItem->save();
                                        }
                                    } else {
                                        $salesOrderItem = new SalesOrderItem();
                                        $salesOrderItem->sales_order_id = $salesOrder->id;
                                        $salesOrderItem->item_id = $items[$i]['item_id']; //['id'];
                                        $salesOrderItem->order_qty = $items[$i]['order_qty'];
                                        $salesOrderItem->item_price = $items[$i]['item_price'];
                                        $salesOrderItem->item_discount = $items[$i]['item_discount'];
                                        $salesOrderItem->cgst = $items[$i]['cgst'];
                                        $salesOrderItem->sgst = $items[$i]['sgst'];
                                        $salesOrderItem->item_total = $items[$i]['item_total'];
                                        $salesOrderItem->added_on_date = date("Y-m-d");
                                        $salesOrderItem->updated_on_date = date("Y-m-d");
                                        $salesOrderItem->save();
                                    }
                                }
                            }
                            $allItems = SalesOrderItem::where([['sales_order_id', '=', $salesOrder->id], ['is_deleted', '=', 0]])->get();
                            $CGST = 0;
                            $SGST = 0;
                            $total = 0;
                            for ($si = 0; $si < sizeof($allItems); $si++) {
                                $total = $total + $allItems[$si]['item_total'];
                                $CGST = $CGST + $allItems[$si]['cgst'];
                                $SGST = $SGST + $allItems[$si]['sgst'];
                            }
                            $discount = $total - $salesOrder->sub_total;
                            $salesOrder->discount = $discount;
                            $salesOrder->discount_percent = $discount  / $total * 100;
                            $salesOrder->c_gst = $CGST;
                            $salesOrder->s_gst = $SGST;
                            $salesOrder->grand_total = $salesOrder->sub_total + $salesOrder->shipping_cost + $salesOrder->c_gst + $salesOrder->s_gst;
                            $salesOrder->save();
                        }
                    }

                    $encString = json_encode($request->input());

                    $orderHistory = new OrderHistory();
                    $orderHistory->order_id = $salesOrder->id;
                    $orderHistory->user_id = auth()->user()->id;
                    $orderHistory->user_name = auth()->user()->name;
                    $orderHistory->action = 'Created';
                    $orderHistory->type = 'sales-order';
                    $orderStatus = $this->getStatusAsString($salesOrder->order_status, 'so');
                    $orderHistory->status = $orderStatus;
                    $orderHistory->description = $encString;
                    $orderHistory->related_to = '-';
                    $orderHistory->last_modified = date('Y-m-d H:i:s');
                    $orderHistory->save();

                    DB::commit();

                    return response()->json([
                        'success' => true,
                        'message' => "Sales Order Created"
                    ], 201);
                } else {
                    return response()->json([
                        'customer_id' => ["Please select a customer"]
                    ], 400);
                }
            } catch (\Exception $e) {
                DB::rollback();
                return response()->json([
                    'success' => false,
                    'message' => 'Something went wrong, Please try again after sometime or Contact The Support Team.',
                    'error' => $e->getMessage(),
                ], 500);
            }
        } else {
            return response()->json([
                'success' => true,
                'message' => "Invalid Permissions"
            ], 200);
        }
    }
    public function show($id)
    {
        if (auth()->user()->hasPermission('Sales Order List')) {
            try {
                $whereConditions = [
                    ['sales_orders.is_deleted', '=', 0],
                    ['sales_orders.id', '=', $id]
                ];
                $salesOrder = SalesOrder::where($whereConditions)
                    ->leftjoin('stock_locations', 'sales_orders.location_id', '=', 'stock_locations.id')
                    ->leftjoin('carriers', 'sales_orders.carrier', '=', 'carriers.id')
                    ->leftjoin('shipping_methods', 'sales_orders.shipping_method', '=', 'shipping_methods.id')
                    ->leftjoin('pricebook', 'sales_orders.pricebook_id', '=', 'pricebook.id')
                    ->select('sales_orders.*', 'stock_locations.location_code as location_name', 'carriers.name as carrier_name', 'shipping_methods.method_name as shipping_method_name', 'pricebook.name as pricebook_name')->first();

                $orderStatus = $this->getStatusAsString($salesOrder->order_status, 'so'); // getting this method from trait
                $orderStatusArray = explode(',', $orderStatus);
                for ($i = 0; $i < sizeof($orderStatusArray); $i++) {
                    if (!$orderStatusArray[$i]) {
                        unset($orderStatusArray[$i]);
                    }
                }
                $salesOrder->order_status = $orderStatusArray;
                $cust_id = $salesOrder->customer_id;
                $customer = Contact::where([
                    ['contacts.id', '=', $cust_id],
                    ['contacts.is_delete', '=', 0],
                ])->leftjoin('vendors', 'contacts.vendor_name', '=', 'vendors.id')->select('contacts.*', 'vendors.name as ven_name')->first();
                $salesOrderItem = SalesOrderItem::where([
                    ['sales_order_id', '=', $id],
                    ['is_deleted', '=', 0],
                ])->get();
                $salesOrderPayment = SalesOrderPayments::where([
                    ['sales_order_id', '=', $id],
                    ['is_deleted', '=', 0],
                ])->get();
                $organization = Organization::select('*')->first();
                return response()->json([
                    'success' => true,
                    'data' => $salesOrder,
                    'orderStatus' => $orderStatusArray,
                    'item' => $salesOrderItem,
                    'organization' => $organization,
                    'customer' => $customer,
                    'payments' => $salesOrderPayment,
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
    public function update(Request $request, $id)
    {
        if (auth()->user()->hasPermission('Edit Sales Order')) {
            try {
                DB::beginTransaction();
                $Custid = request('customer_id');
                //validation rule
                $rules = [
                    'location_id' => 'required',
                    'customer_id' => 'required',
                    'noItems' => 'required',
                    'payments' => 'required'
                ];
                $validator = Validator::make($request->all(), $rules);
                if ($validator->fails()) {
                    return response()->json($validator->errors(), 400);
                }
                $whereConditions = [
                    ['is_deleted', '=', 0],
                    ['id', '=', $id]
                ];

                $salesOrder = SalesOrder::where($whereConditions)->first();
                $salesOrder->customer_id = $Custid;

                //contact Number and address update if not availible
                $contact = Contact::where([['is_delete', '=', 0], ['id', '=', $Custid]])->first();
                $address = request('address');
                if (!$contact->billing_street) {
                    $contact->billing_street = $address['billing_street'];
                }
                if (!$contact->billing_city) {
                    $contact->billing_city = $address['billing_city'];
                }
                if (!$contact->billing_state) {
                    $contact->billing_state = $address['billing_state'];
                }
                if (!$contact->billing_zip) {
                    $contact->billing_zip = $address['billing_zip'];
                }
                if (!$contact->billing_country) {
                    $contact->billing_country = $address['billing_country'];
                }
                if (!$contact->shipping_street) {
                    $contact->shipping_street = $address['shipping_street'];
                }
                if (!$contact->shipping_city) {
                    $contact->shipping_city = $address['shipping_city'];
                }
                if (!$contact->shipping_state) {
                    $contact->shipping_state = $address['shipping_state'];
                }
                if (!$contact->shipping_zip) {
                    $contact->shipping_zip = $address['shipping_zip'];
                }
                if (!$contact->shipping_country) {
                    $contact->shipping_country = $address['shipping_country'];
                }
                $contactNum = $contact->office_phone;
                if (!$contactNum && request('contactNum')) {
                    $validNumber = $this->phoneValidation(request('contactNum'));
                    if ($validNumber) {
                        $contact->office_phone = request('contactNum');
                        $contact->update();
                    } else {
                        return response()->json([
                            'contactNum' => "contact number invalid"
                        ], 400);
                    }
                }
                $contact->update();
                //Contact End
                $salesOrder->added_by_user_id = auth()->user()->id;
                $salesOrder->location_id = request('location_id');
                $salesOrder->carrier = request('carrier');
                $salesOrder->shipping_method = request('shipping_method');
                $salesOrder->pricebook_id = request('pricebook_id');
                $salesOrder->discount = request('discount');
                $salesOrder->discount_percent = request('discount_percent');
                $salesOrder->shipping_cost = request('shipping_cost');
                $salesOrder->sub_total = request('sub_total');
                $salesOrder->c_gst = request('c_gst');
                $salesOrder->s_gst = request('s_gst');
                $salesOrder->grand_total = request('grand_total');
                $salesOrder->amount_received = request('amount_received');
                $salesOrder->balance_due = request('balance_due');
                $salesOrder->change_due = request('change_due');
                $salesOrder->added_on_date = date("Y-m-d");
                $salesOrder->updated_on_date = date("Y-m-d");
                if (request('order_status')) {
                    $orderStatus = request('order_status');
                    $orderStatusNum = 1;
                    for ($i = 0; $i < count($orderStatus); $i++) {
                        $orderStatusNum = $this->setStatusChecked($orderStatus[$i], $orderStatusNum, 'so');
                    }
                    $salesOrder->order_status = $orderStatusNum;
                }
                if (request('address')) {
                    $address = request('address');
                    $salesOrder->billing_street = $address['billing_street'];
                    $salesOrder->billing_city = $address['billing_city'];
                    $salesOrder->billing_state = $address['billing_state'];
                    $salesOrder->billing_zip = $address['billing_zip'];
                    $salesOrder->billing_country = $address['billing_country'];
                    $salesOrder->shipping_street = $address['shipping_street'];
                    $salesOrder->shipping_city = $address['shipping_city'];
                    $salesOrder->shipping_state = $address['shipping_state'];
                    $salesOrder->shipping_zip = $address['shipping_zip'];
                    $salesOrder->shipping_country = $address['shipping_country'];
                }
                if ($salesOrder->update()) {
                    if (request('payments')) {
                        if (sizeof(request('payments'))) {
                            SalesOrderPayments::where('sales_order_id', '=', $id)->delete();
                            $payments = request('payments');
                            for ($i = 0; $i < count($payments); $i++) {
                                if ($payments[$i]['payment_method']) {
                                    $salesOrderPayment = new SalesOrderPayments();
                                    $salesOrderPayment->sales_order_id = $salesOrder->id;
                                    $salesOrderPayment->payment_recieved_date = $payments[$i]['payment_recieved_date'];
                                    $salesOrderPayment->amount = $payments[$i]['amount'];
                                    $salesOrderPayment->payment_method = $payments[$i]['payment_method'];
                                    $salesOrderPayment->save();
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
                if ($salesOrder->update()) {
                    if (sizeof(request('noItems'))) {
                        $settings = Setting::first();
                        SalesOrderItem::where('sales_order_id', '=', $id)->delete();
                        $items = request('noItems');
                        for ($i = 0; $i < count($items); $i++) {
                            if ($items[$i]['item_id'] == 0) {
                                $newItem = new ItemMaster();
                                $newItem->item_name = $items[$i]['item_name'];
                                $newItem->unit_cost = $items[$i]['item_price'];
                                if ($settings->auto_generate_product_code) {
                                    $newItem->item_code = $settings->product_code;
                                    $settings->product_code = $settings->product_code + 1;
                                    $settings->save();
                                } else {
                                    $itemCodeString = str_replace(" ", "-", $items[$i]['item_name']);
                                    $newItem->item_code = preg_replace('/[^a-zA-Z0-9 -]/s', '', $itemCodeString);
                                }
                                if ($settings->auto_generate_barcode) {
                                    $newItem->barcode = $settings->product_barcode;
                                    $settings->product_barcode = $settings->product_barcode + 1;
                                    $settings->save();
                                }
                                $newItem->product_type = 'basic';
                                $itemSaved = $newItem->save();
                                if ($itemSaved) {
                                    $stockLocations = StockLocation::where('is_delete', '=', 0)->pluck('id');
                                    for ($j = 0; $j < sizeof($stockLocations); $j++) {
                                        $productStockLocation = ProductStockLocation::where(
                                            [
                                                ['product_id', '=', $newItem->id],
                                                ['location_id', '=', $stockLocations[$j]]
                                            ]
                                        )->first();
                                        if (!$productStockLocation) {
                                            $newProductStockLocation = new ProductStockLocation();
                                            $newProductStockLocation->product_id = $newItem->id;
                                            $newProductStockLocation->location_id = $stockLocations[$j];
                                            $newProductStockLocation->qty_in_stock = 0;
                                            $newProductStockLocation->re_order_level = 0;
                                            $newProductStockLocation->preferred_stock_level = 0;
                                            $newProductStockLocation->save();
                                        }
                                    }
                                }
                                if ($itemSaved) {
                                    $salesOrderItem = new SalesOrderItem();
                                    $salesOrderItem->sales_order_id = $salesOrder->id;
                                    $salesOrderItem->item_id = $newItem->id; //['id'];
                                    $salesOrderItem->order_qty = $items[$i]['order_qty'];
                                    $salesOrderItem->item_price = $items[$i]['item_price'];
                                    $salesOrderItem->item_discount = $items[$i]['item_discount'];
                                    $salesOrderItem->cgst = $items[$i]['cgst'];
                                    $salesOrderItem->sgst = $items[$i]['sgst'];
                                    $salesOrderItem->item_total = $items[$i]['item_total'];
                                    $salesOrderItem->added_on_date = date("Y-m-d");
                                    $salesOrderItem->updated_on_date = date("Y-m-d");
                                    $salesOrderItem->save();
                                }
                            } elseif ($items[$i]['item_id'] != 0) {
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
                                            $salesOrderItem = new SalesOrderItem();
                                            $salesOrderItem->sales_order_id = $salesOrder->id;
                                            $salesOrderItem->item_id = $kitItemsList[$kitItemIndex]['sub_product_id'];
                                            $salesOrderItem->parent_item_id = $items[$i]['item_id'];
                                            $salesOrderItem->order_qty = $kitItemsList[$kitItemIndex]['quantity'] * $items[$i]['order_qty'];
                                            $salesOrderItem->item_price = $kitItem->unit_cost;
                                            $salesOrderItem->item_discount = 0;
                                            $salesOrderItem->added_on_date = date("Y-m-d");
                                            $salesOrderItem->updated_on_date = date("Y-m-d");
                                            $salesOrderItem->save();
                                            $salesOrderItem->item_total = $salesOrderItem->order_qty * $salesOrderItem->item_price;
                                            $salesOrderItem->cgst = $kitItem->cgst_percent * ($salesOrderItem->item_total / 100);
                                            $salesOrderItem->sgst = $kitItem->sgst_percent * ($salesOrderItem->item_total / 100);
                                            $salesOrderItem->save();
                                        }
                                    } else {
                                        $salesOrderItem = new SalesOrderItem();
                                        $salesOrderItem->sales_order_id = $salesOrder->id;
                                        $salesOrderItem->item_id = $items[$i]['item_id']; //['id'];
                                        $salesOrderItem->order_qty = $items[$i]['order_qty'];
                                        $salesOrderItem->item_price = $items[$i]['item_price'];
                                        $salesOrderItem->item_discount = $items[$i]['item_discount'];
                                        $salesOrderItem->cgst = $items[$i]['cgst'];
                                        $salesOrderItem->sgst = $items[$i]['sgst'];
                                        $salesOrderItem->item_total = $items[$i]['item_total'];
                                        $salesOrderItem->added_on_date = date("Y-m-d");
                                        $salesOrderItem->updated_on_date = date("Y-m-d");
                                        $salesOrderItem->save();
                                    }
                                } else if ($items[$i]['product_type'] === 'assembly-product') {
                                    //For Assembly Items
                                    if ($settings->assembly_splitting) {
                                        $kitItemsList = KitItems::where('product_id', '=', $items[$i]['item_id'])->get();
                                        for ($kitItemIndex = 0; $kitItemIndex < sizeof($kitItemsList); $kitItemIndex++) {
                                            $kitItem = ItemMaster::where('id', '=', $kitItemsList[$kitItemIndex]['sub_product_id'])->first();
                                            $salesOrderItem = new SalesOrderItem();
                                            $salesOrderItem->sales_order_id = $salesOrder->id;
                                            $salesOrderItem->item_id = $kitItemsList[$kitItemIndex]['sub_product_id'];
                                            $salesOrderItem->parent_item_id = $items[$i]['item_id'];
                                            $salesOrderItem->order_qty = $kitItemsList[$kitItemIndex]['quantity'] * $items[$i]['order_qty'];
                                            $salesOrderItem->item_price = $kitItem->unit_cost;
                                            $salesOrderItem->item_discount = 0;
                                            $salesOrderItem->added_on_date = date("Y-m-d");
                                            $salesOrderItem->updated_on_date = date("Y-m-d");
                                            $salesOrderItem->save();
                                            $salesOrderItem->item_total = $salesOrderItem->order_qty * $salesOrderItem->item_price;
                                            $salesOrderItem->cgst = $kitItem->cgst_percent * ($salesOrderItem->item_total / 100);
                                            $salesOrderItem->sgst = $kitItem->sgst_percent * ($salesOrderItem->item_total / 100);
                                            $salesOrderItem->save();
                                        }
                                    } else {
                                        $salesOrderItem = new SalesOrderItem();
                                        $salesOrderItem->sales_order_id = $salesOrder->id;
                                        $salesOrderItem->item_id = $items[$i]['item_id']; //['id'];
                                        $salesOrderItem->order_qty = $items[$i]['order_qty'];
                                        $salesOrderItem->item_price = $items[$i]['item_price'];
                                        $salesOrderItem->item_discount = $items[$i]['item_discount'];
                                        $salesOrderItem->cgst = $items[$i]['cgst'];
                                        $salesOrderItem->sgst = $items[$i]['sgst'];
                                        $salesOrderItem->item_total = $items[$i]['item_total'];
                                        $salesOrderItem->added_on_date = date("Y-m-d");
                                        $salesOrderItem->updated_on_date = date("Y-m-d");
                                        $salesOrderItem->save();
                                    }
                                } else {
                                    $salesOrderItem = new SalesOrderItem();
                                    $salesOrderItem->sales_order_id = $salesOrder->id;
                                    $salesOrderItem->item_id = $items[$i]['item_id']; //['id'];
                                    $salesOrderItem->order_qty = $items[$i]['order_qty'];
                                    $salesOrderItem->item_price = $items[$i]['item_price'];
                                    $salesOrderItem->item_discount = $items[$i]['item_discount'];
                                    $salesOrderItem->cgst = $items[$i]['cgst'];
                                    $salesOrderItem->sgst = $items[$i]['sgst'];
                                    $salesOrderItem->item_total = $items[$i]['item_total'];
                                    $salesOrderItem->added_on_date = date("Y-m-d");
                                    $salesOrderItem->updated_on_date = date("Y-m-d");
                                    $salesOrderItem->save();
                                }
                            }
                        }
                        $allItems = SalesOrderItem::where([['sales_order_id', '=', $salesOrder->id], ['is_deleted', '=', 0]])->get();
                        $CGST = 0;
                        $SGST = 0;
                        $total = 0;
                        for ($si = 0; $si < sizeof($allItems); $si++) {
                            $total = $total + $allItems[$si]['item_total'];
                            $CGST = $CGST + $allItems[$si]['cgst'];
                            $SGST = $SGST + $allItems[$si]['sgst'];
                        }
                        $discount = $total - $salesOrder->sub_total;
                        $salesOrder->discount = $discount;
                        $salesOrder->discount_percent = $discount  / $total * 100;
                        $salesOrder->c_gst = $CGST;
                        $salesOrder->s_gst = $SGST;
                        $salesOrder->grand_total = $salesOrder->sub_total + $salesOrder->shipping_cost + $salesOrder->c_gst + $salesOrder->s_gst;
                        $salesOrder->save();
                    }
                }

                $encString = json_encode($request->input());
                $orderHistory = new OrderHistory();
                $orderHistory->order_id = $salesOrder->id;
                $orderHistory->user_id = auth()->user()->id;
                $orderHistory->user_name = auth()->user()->name;
                $orderHistory->action = 'Edited';
                $orderHistory->type = 'sales-order';
                $orderStatus = $this->getStatusAsString($salesOrder->order_status, 'so');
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
            } catch (\Exception $e) {
                DB::rollback();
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
        if (auth()->user()->hasPermission('Delete Sales Order')) {
            try {
                DB::beginTransaction();
                $salesOrder = SalesOrder::where('id', $id)->update(['is_deleted' =>  1]);
                $salesOrderItems = SalesOrderItem::where('sales_order_id', $id)->update(['is_deleted' =>  1]);
                DB::commit();
                return response()->json([
                    'success' => true,
                    'message' => "Successfully delete"
                ]);
            } catch (\Exception $e) {
                DB::rollback();
                return response()->json([
                    'success' => false,
                    'message' => 'Something went wrong, Please try again after sometime or Contact The Support Team.',
                    'error' => $e->getMessage(),
                ], 500);
            }
        } else {
            return response()->json([
                'success' => true,
                'message' => "Invalid Permissions"
            ], 200);
        }
    }
    public function address($id, $cust_id)
    {
        if (auth()->user()->hasPermission('Sales Order List')) {
            try {
                $whereConditions = [
                    ['is_deleted', '=', 0],
                    ['id', '=', $id]
                ];
                $salesOrder = SalesOrder::where($whereConditions)->first();
                $customerId = $salesOrder->customer_id;
                if (
                    $customerId == $cust_id &&
                    ($salesOrder->billing_street != null || $salesOrder->billing_city != null ||
                        $salesOrder->billing_country != null || $salesOrder->billing_state != null ||
                        $salesOrder->billing_zip != null || $salesOrder->shipping_street != null ||
                        $salesOrder->shipping_city != null || $salesOrder->shipping_country != null ||
                        $salesOrder->shipping_state != null || $salesOrder->shipping_zip != null
                    )
                ) {
                    return response()->json([
                        'success' => true,
                        'data' => $salesOrder,
                    ], 200);
                } else {
                    $customer = Contact::where([['is_delete', '=', 0], ['id', '=', $cust_id]])->first();
                    return response()->json([
                        'success' => true,
                        'data' => $customer,
                    ], 200);
                }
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

    public function shippingSOList(Request $request)
    {
        if (auth()->user()->hasPermission('Sales Order Shipping')) {
            try {
                $whereConditions = [
                    ['so.is_deleted', '=', 0],
                ];
                if (!empty($request->get('customerName'))) {
                    array_push($whereConditions, [DB::raw('CONCAT_WS(" ", contacts.first_name, contacts.last_name)'), 'like', '%' . trim(request('customerName')) . '%']);
                }
                if (!empty($request->get('salesOrderId'))) {
                    array_push($whereConditions, ['so.id', 'like', '%' . trim(request('salesOrderId')) . '%']);
                }

                $data = DB::table('sales_orders as so')->select('so.id', 'order_status')->where('so.is_deleted', '=', 0)->get();

                $shippingIdList = [];
                for ($i = 0; $i < sizeof($data); $i++) {
                    $orderStatus = $this->getStatusAsString($data[$i]->order_status, 'so'); // getting this method from trait
                    if (str_contains($orderStatus, 'Shipped')) {
                        continue;
                    } else {
                        array_push($shippingIdList, $data[$i]->id);
                    }
                }

                $shippingList = DB::table('sales_orders as so')->leftJoin('contacts', 'so.customer_id', '=', 'contacts.id')
                    ->select('so.id', 'so.grand_total', 'contacts.id as customer_id', 'contacts.first_name', 'contacts.last_name', 'contacts.email')
                    ->where($whereConditions)->whereIn('so.id', $shippingIdList)->orderBy('so.id', 'DESC')->paginate(config('app.row_per_page'));

                return new SalesOrderResource($shippingList);
            } catch (\Exception $e) {
                throw $e;
            }
        } else {
            return response()->json([
                'success' => true,
                'message' => "Invalid Permissions"
            ], 200);
        }
    }

    public function selectedSoOrders(Request $request)
    {
        if (auth()->user()->hasPermission('Sales Order Shipping')) {
            try {
                $whereConditions = [
                    ['so.is_deleted', '=', 0],
                ];

                $data = DB::table('sales_orders as so')->select('so.id', 'order_status')->where('so.is_deleted', '=', 0)
                    ->whereIn('so.id', $request->shipOrders)->get();

                $shippingIdList = [];
                for ($i = 0; $i < sizeof($data); $i++) {
                    $orderStatus = $this->getStatusAsString($data[$i]->order_status, 'so'); // getting this method from trait
                    if (str_contains($orderStatus, 'Shipped')) {
                        continue;
                    } else {
                        array_push($shippingIdList, $data[$i]->id);
                    }
                }

                $shippingList = DB::table('sales_orders as so')
                    ->leftJoin('contacts', 'so.customer_id', '=', 'contacts.id')
                    ->leftjoin('stock_locations', 'so.location_id', '=', 'stock_locations.id')
                    ->leftjoin('carriers', 'so.carrier', '=', 'carriers.id')
                    ->leftjoin('shipping_methods', 'so.shipping_method', '=', 'shipping_methods.id')
                    ->select('so.id', 'so.shipping_cost', 'contacts.first_name', 'contacts.last_name', 'stock_locations.id as locationId', 'carriers.id as carrierId', 'shipping_methods.id as shipMethodId')
                    ->where($whereConditions)->whereIn('so.id', $shippingIdList)->orderBy('so.id', 'DESC')->get();

                return new SalesOrderResource($shippingList);
            } catch (\Exception $e) {
                throw $e;
            }
        } else {
            return response()->json([
                'success' => true,
                'message' => "Invalid Permissions"
            ], 200);
        }
    }

    public function shippingSOUpdate(Request $request)
    {
        try {
            if (auth()->user()->hasPermission('Sales Order Shipping')) {
                DB::beginTransaction();

                $data = $request->dataObject;
                for ($index = 0; $index < sizeof($data); $index++) {
                    $soUpdate = SalesOrder::where('id', $data[$index]['id'])
                        ->select('id', 'carrier', 'location_id', 'shipping_method', 'shipping_date', 'tracking_number', 'shipping_cost', 'grand_total', 'sub_total', 'c_gst', 's_gst')->first();

                    $soUpdate->shipping_date = $data[$index]['shipping_date'];
                    $soUpdate->tracking_number = $data[$index]['tracking_number'];
                    $soUpdate->shipping_cost = $data[$index]['shipping_cost'];
                    $soUpdate->carrier = $data[$index]['carrierId'];
                    $soUpdate->shipping_method = $data[$index]['shipMethodId'];
                    $soUpdate->location_id = $data[$index]['locationId'];
                    $soUpdate->grand_total = $soUpdate->sub_total + $soUpdate->c_gst + $soUpdate->s_gst + $data[$index]['shipping_cost'];

                    if ($soUpdate->update()) {
                        $salesOrder = SalesOrder::select('sales_orders.id', 'sales_orders.order_status', 'sales_orders.location_id', 'l.location_code')
                            ->leftjoin('stock_locations as l', 'l.id', '=', 'sales_orders.location_id')
                            ->where('sales_orders.id', $soUpdate->id)->first();
                        $salesOrderItems = SalesOrderItem::select('sales_order_items.item_id', 'sales_order_items.order_qty', 'sales_order_items.item_price', 'item.item_name')
                            ->leftjoin('item_masters as item', 'item.id', '=', 'sales_order_items.item_id')
                            ->where([['sales_order_id', '=', $data[$index]['id']], ['sales_order_items.is_deleted', '=', 0]])->get();

                        $orderStatus = $this->getStatusAsString($salesOrder->order_status, 'so'); // getting this method from trait
                        if (str_contains($orderStatus, 'Shipped')) {
                            return response()->json([
                                'success' => true,
                                'message' => "Order Already Shipped"
                            ], 201);
                        } else {
                            $orderStatus = explode(',', $orderStatus);
                            array_push($orderStatus, 'Shipped');
                            array_push($orderStatus, 'Completed');
                            $orderStatusNum = 1;
                            for ($j = 0; $j < sizeof($orderStatus); $j++) {
                                $orderStatusNum = $this->setStatusChecked($orderStatus[$j], $orderStatusNum, 'so');
                            }
                            $salesOrder->order_status = $orderStatusNum;
                            $salesOrder->update();

                            $encString = json_encode($data[$index]);
                            // Order History table
                            $orderHistory = new OrderHistory();
                            $orderHistory->order_id = $salesOrder->id;
                            $orderHistory->user_id = auth()->user()->id;
                            $orderHistory->user_name = auth()->user()->name;
                            $orderHistory->action = 'Shipped';
                            $orderHistory->type = 'sales-order';
                            $orderStatus = $this->getStatusAsString($salesOrder->order_status, 'so');
                            $orderHistory->status = $orderStatus;
                            $orderHistory->description = $encString;
                            $orderHistory->related_to = '-';
                            $orderHistory->last_modified = date('Y-m-d H:i:s');
                            $orderHistory->save();

                            for ($i = 0; $i < sizeof($salesOrderItems); $i++) {
                                $inventory = ProductStockLocation::where([
                                    ['product_id', '=', $salesOrderItems[$i]->item_id],
                                    ['location_id', '=', $salesOrder->location_id]
                                ])->first();

                                if ($inventory) {
                                    $locationQty = $inventory->qty_in_stock;
                                    $inventory->qty_in_stock = $inventory->qty_in_stock - $salesOrderItems[$i]->order_qty;
                                    $inventory->update();
                                } else {
                                    $locationQty = 0;
                                    $newInventory = new ProductStockLocation();
                                    $newInventory->product_id = $salesOrderItems[$i]->item_id;
                                    $newInventory->location_id = $salesOrder->location_id;
                                    $newInventory->qty_in_stock = 0 - $salesOrderItems[$i]->order_qty;
                                    $newInventory->re_order_level = 0;
                                    $newInventory->preferred_stock_level = 0;
                                    $newInventory->save();
                                }

                                $inventoryHistory = new InventoryHistory();
                                $inventoryHistory->product_id = $salesOrderItems[$i]->item_id;
                                $inventoryHistory->location_id = $salesOrder->location_id;
                                $inventoryHistory->order_qty = $salesOrderItems[$i]->order_qty;
                                $inventoryHistory->location_qty = $locationQty;
                                $inventoryHistory->total_qty = $locationQty - $salesOrderItems[$i]->order_qty;
                                $inventoryHistory->unitcost = $salesOrderItems[$i]->item_price;
                                $inventoryHistory->userid = auth()->user()->id;
                                $inventoryHistory->record_source = 'so';
                                $inventoryHistory->addedondate = date("Y-m-d");
                                $inventoryHistory->save();
                                $inventoryHistory->notes = "The Sales Order No: " . $salesOrder->id . " Sold Item: " . $salesOrderItems[$i]->item_name . " Qty: " . $salesOrderItems[$i]->order_qty . " For Location: " . $salesOrder->location_code . " Total Quantity is: " . $inventoryHistory->total_qty;
                                $inventoryHistory->save();
                            }
                        }
                    }
                }
                DB::commit();

                return response()->json([
                    'success' => true,
                    'message' => "Order Shipped"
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
