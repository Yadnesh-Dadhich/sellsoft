<?php

namespace App\Http\Controllers\Api;

use App\Models\Organization;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SalesOrder;
use App\Models\SalesOrderItem;
use Illuminate\Support\Facades\DB;
use App\Http\Resources\SalesOrderResource;
use App\Models\Contact;
use App\Models\ItemMaster;
use App\Models\SalesOrderPayments;
use App\Traits\StatusTrait;
use Carbon\Carbon;

class InvoiceController extends Controller
{
    use StatusTrait;
    public function InvoiceList(Request $request)
    {
        if (auth()->user()->hasPermission('Invoice List')) {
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

                $data = DB::table('sales_orders as s')->select('s.id', 'order_status')->where('s.is_deleted', '=', 0)->get();

                $invoicedIdList = [];
                for ($i = 0; $i < sizeof($data); $i++) {
                    $orderStatus = $this->getStatusAsString($data[$i]->order_status,'so'); // getting this method from trait
                    if (str_contains($orderStatus, 'Invoiced')) {
                        array_push($invoicedIdList, $data[$i]->id);
                    }
                }
                $invoicedList = DB::table('sales_orders as s')->leftJoin('contacts', 's.customer_id', '=', 'contacts.id')
                    ->select('s.id', 's.grand_total', 'contacts.id as customer_id', 'contacts.first_name', 'contacts.last_name', 'contacts.email', 'order_status')
                    ->whereIn('s.id', $invoicedIdList)->where($whereConditions)->orderBy('s.id', 'DESC')->paginate(config('app.row_per_page'));

                return new SalesOrderResource($invoicedList);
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

    public function getPdfData($id)
    {
        try {
            //Organization
            $organization = Organization::select('*')->first();
            $OrganizationName = $organization->name;
            $organizationAdd1 = $organization->address_line_1;
            $organizationAdd2 = $organization->address_line_2;
            $organizationAdd3 = $organization->state . ', ' . $organization->country;
            $organizationLogo = '/OrganizationImages/' . $organization->logo;
            $validImage = $organization->logo && file_exists(public_path() . $organizationLogo) ? true : false;
            // print_r($validImage);exit;
            $salesOrder = SalesOrder::where([['sales_orders.is_deleted', '=', 0], ['sales_orders.id', '=', $id]])
            ->leftjoin('stock_locations', 'sales_orders.location_id', '=', 'stock_locations.id')
            ->select('sales_orders.*', 'stock_locations.location_code as location_name')->first();
            $customer = Contact::where('id', '=', $salesOrder->customer_id)->select('*')->first();
            $salesOrderItems = SalesOrderItem::where([
                ['sales_order_id', '=', $id],
                ['is_deleted', '=', 0],
            ])->get();
            $salesOrderPayment = SalesOrderPayments::where([
                ['sales_order_id', '=', $id],
                ['is_deleted', '=', 0],
            ])->get();
            $productsId = SalesOrderItem::where([['sales_order_id', '=', $id], ['is_deleted', '=', 0]])->select('*')
                ->pluck('item_id');
            $products = ItemMaster::whereIn('id', $productsId)->get();
            $customerName = $customer->first_name . ' ' . $customer->last_name;
            $billing_address = $salesOrder->billing_street . ', ' . $salesOrder->billing_city . ', '
                . $salesOrder->billing_state . ', ' . $salesOrder->billing_country . ' -'
                . $salesOrder->billing_zip;

            $shipping_address = $salesOrder->shipping_street . ', ' . $salesOrder->shipping_city . ', '
                . $salesOrder->shipping_state . ', ' . $salesOrder->shipping_country . ' -'
                . $salesOrder->shipping_zip;

            $pdfData = [
                'organizationName' => $OrganizationName,
                'organizationAdd1' => $organizationAdd1,
                'organizationAdd2' => $organizationAdd2,
                'organizationAdd3' => $organizationAdd3,
                'organizationLogo' => $organizationLogo,
                'validImage' => $validImage,
                'salesOrder' => $salesOrder,
                'salesOrderItems' => $salesOrderItems,
                'products' => $products,
                'salesOrderPayments' => $salesOrderPayment,
                'customer' => $customer,
                'customerName' => $customerName,
                'billingAddress' => $billing_address,
                'shippingAddress' => $shipping_address,
            ];
            return $pdfData;
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
                'lineNumber' => $e->getLine()
            ], 400);
        }
    }

    public function invoicePdf($id)
    {
        try {
            $data = $this->getPdfData($id);
            Pdf::setOption(['isHtml5ParserEnabled' => true, 'isRemoteEnabled' => true]);
            $pdf = PDF::loadView('pdf/InvoicePdf', $data)->setPaper('a4');
            $date = date('d-M-Y');
            return $pdf->download("$data[customerName]_$date _reciept.pdf");
            //    return view('pdf/InvoicePdf',$data);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
                'lineNumber' => $e->getLine()
            ], 400);
        }
    }
}
