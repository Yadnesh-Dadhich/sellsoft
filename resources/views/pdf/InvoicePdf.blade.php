<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css"
        integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">
    <title>InvoicePDF</title>
</head>

<body>
    <section class="vh-100">
        <table style="width:100%; border:0cm !important; text-align:left !important;">
            <tr style="font-size: 0.8rem; border:0cm !important;">
                <td style="border:0cm !important; text-align:bottom; text-align:left !important;">
                    {{ $organizationName }}<br>{{ $organizationAdd1 }}&nbsp;{{ $organizationAdd2 }}<br>{{ $organizationAdd3 }}
                </td>
                <td style="width:10%; border:0cm !important; text-align:left !important;">
                    @if ($validImage)
                        <img src="{{ asset($organizationLogo) }}" width="150" height="75" id="image" />
                    @endif
                </td>
            </tr>
        </table>
        <hr>
        <div>
            <h3 class="mb-1" style="font-size:1.5rem;"><b>Invoice Memo</b></h3>
        </div>
        <h6 style="font-size:1rem;"><b>Customer Details:</b></h6>
        <table style="width: 100%; border: 0cm !important; text-align:left !important;">
            <tr style="border: 0cm !important; font-size:0.8rem; text-align:left !important;">
                <td style="border: 0cm !important; text-align:left !important;">Customer Name: {{ $customerName }}</td>
            </tr>
            <tr style="border: 0cm !important; font-size:0.8rem;">
                <td style="border: 0cm !important; text-align:left !important;">email: {{ $customer->email }}</td>
            </tr>
            <tr style="border: 0cm !important; font-size:0.8rem;">
                <td style="border: 0cm !important; text-align:left !important;">Office
                    phone:{{ $customer->office_phone }}</td>
            </tr>
            <tr style="border: 0cm !important; font-size:0.8rem;">
                <td style="border: 0cm !important; text-align:left !important;">Mobile:{{ $customer->mobile_no }}</td>
            </tr>
            <tr style="border: 0cm !important; font-size:0.8rem;">
                <td style="border: 0cm !important; text-align:left !important;">Home phone: {{ $customer->home_phone }}
                </td>
            </tr>
            <tr style="border: 0cm !important; font-size:0.8rem;">
                <td style="border: 0cm !important; text-align:left !important;">Phone number: {{ $customer->phone }}
                </td>
            </tr>
            <tr style="border: 0cm !important; font-size:0.8rem;">
                <td style="border: 0cm !important; text-align:left !important;">Fax: {{ $customer->fax }}</td>
            </tr>
            <tr style="border: 0cm !important; font-size:0.8rem;">
                <td style="border: 0cm !important; text-align:left !important;">Location:
                    {{ $salesOrder->location_name }}</td>
            </tr>
        </table>
        <div style="margin-bottom:1rem; margin-top:1rem;">
            <table style="width:100%;">
                <colgroup>
                    <col style="width: 50%; font-size:0.8rem;">
                    <col style="width: 50%; font-size:0.8rem;">
                </colgroup>
                <thead>
                    <tr>
                        <th scope="col" style="font-size:0.8rem;">Billing Address</th>
                        <th scope="col" style="font-size:0.8rem;">Shipping Address</th>
                    </tr>
                </thead>
                <tbody>
                    <tr style="font-size:0.8rem;">
                        <td>
                            <div>{{ $billingAddress }}</div>
                        </td>
                        <td>
                            <div>{{ $shippingAddress }}</div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div style="margin-bottom:1rem; margin-top:1rem;">
            <h6 style="font-size:1rem;"><b>Item Details:</b></h6>
            <table style="width:100%;">
                <colgroup>
                    <col style="width: 5%">
                    <col style="width: 20%">
                    <col style="width: 10%">
                    <col style="width: 7%">
                    <col style="width: 15%">
                    <col style="width: 7%">
                    <col style="width: 7%">
                    <col style="width: 7%">
                    <col style="width: 15%">
                </colgroup>
                <thead>
                    <tr>
                        <th scope="col">Sr.No</th>
                        <th scope="col">Item master</th>
                        <th scope="col">HSN No</th>
                        <th scope="col">Order Qty</th>
                        <th scope="col">Item Price</th>
                        <th scope="col">Item Discount</th>
                        <th scope="col">CGST</th>
                        <th scope="col">SGST</th>
                        <th scope="col">Item total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($salesOrderItems as $item)
                        <tr style="font-size:0.8rem;">
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                @foreach ($products as $product)
                                    @if ($item->item_id == $product->id)
                                        <div type="text">
                                            {{ $product->item_name }}
                                        </div>
                                    @endif
                                @endforeach
                            </td>
                            <td>
                                @foreach ($products as $product)
                                    @if ($item->item_id == $product->id)
                                        <div type="text">
                                            {{ $product->hsn_no }}
                                        </div>
                                    @endif
                                @endforeach
                            </td>
                            <td style="font-size:0.8rem;">
                                <div type="text" id="form3Example3">{{ $item->order_qty ? $item->order_qty : 0 }}
                                </div>
                            </td>
                            <td style="font-size:0.8rem;">
                                <div type="text" id="form3Example3">{{ $item->item_price ? $item->item_price : 0 }}
                                </div>
                            </td>
                            <td style="font-size:0.8rem;">
                                <div type="text" id="form3Example3">
                                    {{ $item->item_discount ? $item->item_discount : 0 }}</div>
                            </td>
                            <td style="font-size:0.8rem;">
                                <div type="text" id="form3Example3">{{ $item->cgst ? $item->cgst : 0 }}</div>
                            </td>
                            <td style="font-size:0.8rem;">
                                <div type="text" id="form3Example3">{{ $item->sgst ? $item->sgst : 0 }}</div>
                            </td>
                            <td style="font-size:0.8rem;">
                                <div type="text" id="form3Example3">{{ $item->item_total ? $item->item_total : 0 }}
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    <tr style="font-size:0.8rem;">
                        <td colspan="7" rowspan="7"></td>
                        <td>&nbsp;<b>Discount:</b>&nbsp;</td>
                        <td>
                            &nbsp;{{ $salesOrder->discount ? $salesOrder->discount : 0 }}&nbsp;</td>
                    </tr>
                    <tr style="font-size:0.8rem;">
                        <td>&nbsp;<b>Discount Percent:</b>&nbsp;</td>
                        <td>
                            &nbsp;{{ $salesOrder->discount_percent ? $salesOrder->discount_percent : 0 }}&nbsp;</td>
                    </tr>
                    <tr style="font-size:0.8rem;">
                        <td>&nbsp;<b>Sub Total:</b>&nbsp;</td>
                        <td>
                            &nbsp;{{ $salesOrder->sub_total ? $salesOrder->sub_total : 0 }}&nbsp;</td>
                    </tr>
                    <tr style="font-size:0.8rem;">
                        <td>&nbsp;<b>Shipping Cost:</b>&nbsp;</td>
                        <td>
                            &nbsp;{{ $salesOrder->shipping_cost ? $salesOrder->shipping_cost : 0 }}&nbsp;
                        </td>
                    </tr>
                    <tr style="font-size:0.8rem;">
                        <td>&nbsp;<b>CGST Total:</b>&nbsp;</td>
                        <td>
                            &nbsp;{{ $salesOrder->c_gst ? $salesOrder->c_gst : 0 }}&nbsp;
                        </td>
                    </tr>
                    <tr style="font-size:0.8rem;">
                        <td>&nbsp;<b>SGST Total:</b>&nbsp;</td>
                        <td>
                            &nbsp;{{ $salesOrder->s_gst ? $salesOrder->s_gst : 0 }}&nbsp;
                        </td>
                    </tr>
                    <tr style="font-size:0.8rem;">
                        <td>&nbsp;<b>Grand Total:</b>&nbsp;</td>
                        <td>
                            &nbsp;{{ $salesOrder->grand_total ? $salesOrder->grand_total : 0 }}&nbsp;
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div style="margin-bottom:1rem; margin-top:1rem;">
            <h6 style="font-size:1rem;"><b>Payment Details:</b></h6>
            <table style="width:100%">
                <colgroup>
                    <col style="width: 5%">
                    <col style="width: 20%">
                    <col style="width: 20%">
                    <col style="width: 20%">
                </colgroup>
                <thead>
                    <tr style="font-size:0.8rem;">
                        <th scope="col">Sr.No</th>
                        <th scope="col">Payment Method</th>
                        <th scope="col">Payment Date</th>
                        <th scope="col">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($salesOrderPayments as $payment)
                        <tr style="font-size:0.8rem;">
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <div type="text">{{ $payment->payment_method }}</div>
                            </td>
                            <td>
                                <div type="date">{{ $payment->payment_recieved_date }}</div>
                            </td>
                            <td>
                                <div type="text">{{ $payment->amount }}</div>
                            </td>
                        </tr>
                    @endforeach
                    <tr style="font-size:0.8rem;">
                        <td colspan="2" rowspan="3"></td>
                        <td>&nbsp;<b>Amount Received:</b>&nbsp;</td>
                        <td>
                            &nbsp;{{ $salesOrder->amount_received ? $salesOrder->amount_received : 0 }}&nbsp;</td>
                    </tr>
                    <tr style="font-size:0.8rem;">
                        <td>&nbsp;<b>Balance Due:</b>&nbsp;</td>
                        <td>
                            &nbsp;{{ $salesOrder->balance_due ? $salesOrder->balance_due : 0 }}&nbsp;
                        </td>
                    </tr>
                    <tr style="font-size:0.8rem;">
                        <td>&nbsp;<b>Change Due:</b>&nbsp;</td>
                        <td>
                            &nbsp;{{ $salesOrder->change_due ? $salesOrder->change_due : 0 }}&nbsp;
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>
</body>
<style>
    table,
    th,
    td {
        border: 1px solid black !important;
        border-collapse: collapse;
        text-align: center;
    }

    hr {
        height: 3px;
        border-top: 2px solid black !important;
    }
</style>

</html>
