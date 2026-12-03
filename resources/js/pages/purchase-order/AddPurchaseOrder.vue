<template>
    <section class="main-wrapper">
        <nav-side-bar></nav-side-bar>
        <div class="main-wrapper__container">
            <Navigation component-name="Purchase Orders" route="/purchaseorder" sub-component-name="Create Purchase Order" :sub-route="$route.fullPath"></Navigation>
            <div class="main-wrapper__aside">
                <div class="table-wrapp card">
                    <div class="card-ttl">
                        <h5>Create Purchase Order</h5>
                        <button type="button" class="btn btn-primary" @click="prevPage()" style="height: 35px;">Back</button>
                    </div>  
                    <div class="table-wrapp__inner">
                        <Alert-error :form="form"><strong>Error! </strong>Problems with your input</Alert-error>
                        <div id="successMessage" style="display: none;" class="alert alert-success">
                            <strong>Success! </strong>Record Saved Successfully.
                        </div>
                        <form @submit.prevent="register">
                            <div class="row">
                                <div>
                                    <h5 class="mb-4">Customer Information</h5>
                                </div>
                                <div class="row mb-3 mb-3">
                                    <!-- Contact Dropdown -->
                                    <div class="col-sm-3 required">
                                        <label class="form-label" for="selectContact">Contact Name</label>
                                        <multiselect v-model="customerObj" :options="customer" ref="customerId"
                                            @select="selectCustomer" label="label" track-by="id" placeholder="select customer"
                                            searchable="true" @remove="deselectCustomer">
                                        </multiselect>
                                        <HasError :form="form" field="customer_id" />
                                    </div>
                                    <!-- phone -->
                                    <div class="col-md-3 mb-3">
                                        <label class="form-label" for="phone">Phone:</label>
                                        <input autocomplete="off" ref="phone" type="text" id="phone"
                                            class="form-control form-control-sm" placeholder="Enter phone number"
                                            v-model.trim="form.phone" />
                                        <HasError :form="form" field="phone" />
                                    </div>
                                    <!-- Fax -->
                                    <div class="col-md-3 mb-3">
                                        <label class="form-label" for="fax">Fax:</label>
                                        <input autocomplete="off" ref="fax" type="text" id="fax"
                                            class="form-control form-control-sm" placeholder="Enter fax number"
                                            v-model.trim="form.fax" />
                                        <HasError :form="form" field="fax" />
                                    </div>
                                    <!-- Requisition no -->
                                    <div class="col-md-3 mb-3">
                                        <label class="form-label" for="requisition_no">Requisition number:</label>
                                        <input autocomplete="off" ref="requisition_no" type="text" id="requisition_no"
                                            class="form-control form-control-sm" placeholder="Enter requisition number"
                                            v-model.trim="form.requisition_no" />
                                        <HasError :form="form" field="requisition_no" />
                                    </div>
                                    <!-- Vendor Dropdown -->
                                    <div class="col-sm-3">
                                        <label class="form-label" for="selectVendor">Vendor Name</label>
                                        <multiselect v-model="vendorObj" :options="vendors" ref="vendor_name"
                                            @select="selectVendor" label="name" track-by="id" placeholder="select vendor"
                                            searchable="true" @remove="deselectVendor">
                                        </multiselect>
                                        <HasError :form="form" field="vendor_name" />
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <label class="form-label" for="due_date">Due Date</label>
                                        <input v-model="form.due_date" type="date" id="form3Example3"
                                            class="form-control form-date-sm" placeholder="Enter Date" />
                                    </div>
                                    <!-- Subject -->
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label" for="subject">Subject:</label>
                                        <input autocomplete="off" ref="subject" type="text" id="subject"
                                            class="form-control form-control-sm" placeholder="Enter subject"
                                            v-model.trim="form.subject" />
                                        <HasError :form="form" field="subject" />
                                    </div>
                                </div>
                                <div class="row g-3 mb-3">
                                    <div class="col-md-5">
                                        <div>
                                            <h5 class="mb-4">Billing Address:</h5>
                                        </div>
                                        <!-- Bill to -->
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label" for="billto">Bill To:</label>
                                            <input autocomplete="off" ref="billto" type="text" id="billto"
                                                class="form-control form-control-sm" placeholder="Enter Name"
                                                v-model.trim="form.billto" />
                                            <HasError :form="form" field="billto" />
                                        </div>
                                        <!-- Street Input -->
                                        <div class="form-outline mb-4">
                                            <label class="form-label" for="billing_street">Street:</label>
                                            <textarea autocomplete="off" ref="billing_street" type="text" id="billing_street"
                                                class="form-control form-control-sm" placeholder="Enter Street"
                                                v-model.trim="form.address.billing_street" />
                                            <HasError :form="form" field="billing_street" />
                                        </div>
                                        <div class="row g-3 mb-3">
                                            <!-- City input -->
                                            <div class="col-md-6">
                                                <label class="form-label" for="billing_city">City:</label>
                                                <input autocomplete="off" ref="billing_city" type="text" id="billing_city"
                                                    class="form-control form-control-sm" placeholder="Enter City"
                                                    v-model.trim="form.address.billing_city" />
                                                <HasError :form="form" field="billing_city" />
                                            </div>
                                            <!-- State input -->
                                            <div class="col-md-5">
                                                <label class="form-label" for="billing_state">State:</label>
                                                <input autocomplete="off" ref="billing_state" type="text" id="billing_state"
                                                    class="form-control form-control-sm" placeholder="Enter State"
                                                    v-model.trim="form.address.billing_state" />
                                                <HasError :form="form" field="billing_state" />
                                            </div>
                                        </div>
                                        <div class="row g-3 mb-3">
                                            <!-- Zip Code input -->
                                            <div class="col-md-6">
                                                <label class="form-label" for="billing_zip">Zip code:</label>
                                                <input autocomplete="off" ref="billing_zip" type="text" id="billing_zip"
                                                    class="form-control form-control-sm" placeholder="Enter Postal Code"
                                                    v-model.trim="form.address.billing_zip" />
                                                <HasError :form="form" field="billing_zip" />
                                            </div>
                                            <!-- Country input -->
                                            <div class="col-md-5">
                                                <label class="form-label" for="billing_country">Country:</label>
                                                <input autocomplete="off" ref="billing_country" type="text" id="billing_country"
                                                    class="form-control form-control-sm" placeholder="Enter Country"
                                                    v-model.trim="form.address.billing_country" />
                                                <HasError :form="form" field="billing_country" />
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-2"></div>
                                    <div class="col-md-5">
                                        <div>
                                            <h5 class="mb-4">Shipping Address:</h5>
                                        </div>
                                        <!-- Deliver to -->
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label" for="deliver_to">Deliver To:</label>
                                            <input autocomplete="off" ref="deliver_to" type="text" id="deliver_to"
                                                class="form-control form-control-sm" placeholder="Enter Name"
                                                v-model.trim="form.deliver_to" />
                                            <HasError :form="form" field="deliver_to" />
                                        </div>
                                        <!-- Street Input -->
                                        <div class="form-outline mb-4">
                                            <label class="form-label" for="shipping_street">Street:</label>
                                            <textarea autocomplete="off" ref="shipping_street" type="text" id="shipping_street"
                                                class="form-control form-control-sm" placeholder="Enter Street"
                                                v-model.trim="form.address.shipping_street" />
                                            <HasError :form="form" field="shipping_street" />
                                        </div>
                                        <div class="row g-3 mb-3">
                                            <!-- City input -->
                                            <div class="col-md-6">
                                                <label class="form-label" for="shipping_city">City:</label>
                                                <input autocomplete="off" ref="shipping_city" type="text" id="shipping_city"
                                                    class="form-control form-control-sm" placeholder="Enter City"
                                                    v-model.trim="form.address.shipping_city" />
                                                <HasError :form="form" field="shipping_city" />
                                            </div>
                                            <!-- State input -->
                                            <div class="col-md-5">
                                                <label class="form-label" for="shipping_state">State:</label>
                                                <input autocomplete="off" ref="shipping_state" type="text" id="shipping_state"
                                                    class="form-control form-control-sm" placeholder="Enter State"
                                                    v-model.trim="form.address.shipping_state" />
                                                <HasError :form="form" field="shipping_state" />
                                            </div>
                                        </div>
                                        <div class="row g-3 mb-3">
                                            <!-- Zip Code input -->
                                            <div class="col-md-6">
                                                <label class="form-label" for="shipping_zip">Zip code:</label>
                                                <input autocomplete="off" ref="shipping_zip" type="text" id="shipping_zip"
                                                    class="form-control form-control-sm" placeholder="Enter Postal Code"
                                                    v-model.trim="form.address.shipping_zip" />
                                                <HasError :form="form" field="shipping_zip" />
                                            </div>
                                            <!-- Country input -->
                                            <div class="col-md-5">
                                                <label class="form-label" for="shipping_country">Country:</label>
                                                <input autocomplete="off" ref="shipping_country" type="text"
                                                    id="shipping_country" class="form-control form-control-sm"
                                                    placeholder="Enter Country" v-model.trim="form.address.shipping_country" />
                                                <HasError :form="form" field="shipping_country" />
                                            </div>
                                        </div>
                                    </div>
                                    <div>
                                        <h5 class="mb-4">Order Information</h5>
                                    </div>
                                    <div class="row g-3 mb-3">
                                        <!-- Order Status input -->
                                        <div class="col-md-3">
                                            <label class="form-label" for="selectStatus">Order Status:</label>
                                            <select v-model="form.status" ref="selectStatus" class="form-select form-select-sm"
                                                id="selectStatus" multiple>
                                                <option value="Created">Created</option>
                                                <option value="Ordered">Ordered</option>
                                                <option value="Shipped">Shipped</option>
                                                <option value="Invoiced">Invoiced</option>
                                                <option value="Paid">Paid</option>
                                                <option value="Completed">Completed</option>
                                            </select>
                                        </div>
                                        <!-- Location Dropdown -->
                                        <div class="col-sm-3 required">
                                            <label class="form-label" for="selectlocation">Deliver location</label>
                                            <multiselect v-model="locationObj" :options="locations" ref="deliver_to_location"
                                                @select="selectLocation" label="location_code" track-by="id"
                                                placeholder="select location" searchable="true" @remove="deselectLocation">
                                            </multiselect>
                                            <HasError :form="form" field="deliver_to_location" />
                                        </div>
                                        <!-- Users Dropdown -->
                                        <div class="col-sm-3">
                                            <label class="form-label" for="selectUser">Assigned to:</label>
                                            <multiselect v-model="userObj" :options="users" ref="assigned_to"
                                                @select="selectUser" label="name" track-by="id" placeholder="select user"
                                                searchable="true" @remove="deselectUser">
                                            </multiselect>
                                            <HasError :form="form" field="assigned_to" />
                                        </div>
                                        <!-- Carrier -->
                                        <div class="col-md-3 mb-3">
                                            <label class="form-label" for="Carrier">Carrier:</label>
                                            <multiselect v-model="carrierObj" :options="carriers" ref="carrier"
                                                @select="selectCarrier" label="name" track-by="id" placeholder="select user"
                                                searchable="true" @remove="deselectCarrier">
                                            </multiselect>
                                            <HasError :form="form" field="Carrier" />
                                        </div>
                                        <!-- ship method -->
                                        <div class="col-md-3 mb-3">
                                            <label class="form-label" for="ship_method">Ship Method:</label>
                                            <multiselect v-model="shipMethodObj" :options="shipmethods" ref="ship_method"
                                                @select="selectShipMethod" label="method_name" track-by="id"
                                                placeholder="select ship method" searchable="true" @remove="deselectShipMethod"
                                                :disabled="is_carrierSelected == false ? '' : false" :key="is_carrierSelected">
                                            </multiselect>
                                            <HasError :form="form" field="ship_method" />
                                        </div>
                                        <!-- sales order number -->
                                        <div class="col-md-3 mb-3">
                                            <label class="form-label" for="related_so_number">Sales order Number:</label>
                                            <input autocomplete="off" ref="related_so_number" type="text" id="related_so_number"
                                                class="form-control form-control-sm" placeholder="Enter sales order number"
                                                v-model.trim="form.related_so_number" :onkeypress="keyValidation" />
                                            <HasError :form="form" field="related_so_number" />
                                        </div>
                                    </div>
                                    <div class="row g-3">
                                        <div class="col-md-12">
                                            <label class="form-label" for="terms_and_conditions">Terms And Conditions:</label>
                                            <textarea autocomplete="off" ref="terms_and_conditions" type="text"
                                                id="terms_and_conditions" class="form-control form-control-sm"
                                                placeholder="Enter terms and conditions"
                                                v-model.trim="form.terms_and_conditions" />
                                            <HasError :form="form" field="terms_and_condition" />
                                        </div>
                                        <div class="col-md-12">
                                            <label class="form-label" for="description">Description:</label>
                                            <textarea autocomplete="off" ref="description" type="text" id="description"
                                                class="form-control form-control-sm" placeholder="Enter Description"
                                                v-model.trim="form.description" />
                                            <HasError :form="form" field="description" />
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div>
                                <h5 class="mb-4">Purchase order items</h5>
                            </div>
                            <div class="row g-3 mb-3">
                                <table id="itemsTable" class="table table-striped mb-5" style="width:100%">
                                    <colgroup>
                                        <col style="width: 5%">
                                        <col style="width: 20%">
                                        <col style="width: 7%">
                                        <col style="width: 15%">
                                        <col style="width: 7%">
                                        <col style="width: 20%">
                                        <col style="width: 5%">
                                    </colgroup>
                                    <thead>
                                        <tr>
                                            <th scope="col">Sr.No</th>
                                            <th scope="col">Item master</th>
                                            <th scope="col">Order Qty</th>
                                            <th scope="col">Item Price</th>
                                            <th scope="col">Item Discount</th>
                                            <th scope="col">Item total</th>
                                            <th scope="col">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="(item, index) in form.noItems" :key="index">
                                            <td>
                                                <div :id="'itemList' + index">{{ index + 1 }}</div>
                                            </td>
                                            <td>
                                                <multiselect ref="multiselect" v-model="form.noItems[index]"
                                                    :options="items" label="item_name" track-by="item_id" searchable="true"
                                                    @select="selectItem(index)" @remove="deselectItem(index)"
                                                    @close="setItemDetails(index, form.noItems[index].item_price, form.noItems[index].item_id, form.noItems[index].order_qty, form.noItems[index].item_discount)">
                                                </multiselect>
                                                <span class="invalid-feedback d-block" v-if="validItem === index">Please
                                                    Select
                                                    at least one item</span>
                                            </td>
                                            <td>
                                                <input v-model="item.order_qty" type="text" id="form3Example3"
                                                    class="form-control form-control-sm" placeholder="Enter Order Qty"
                                                    @change="setItemDetails(index, item.item_price, item.item_id, item.order_qty, item.item_discount)"
                                                    :onkeypress="keyValidation" />
                                                <span class="invalid-feedback d-block" v-if="validQty === index">Invalid
                                                    Quantity</span>
                                            </td>
                                            <td>
                                                <input :disabled="item.disable ? '' : disabled" v-model="item.item_price"
                                                    type="text" id="form3Example3" class="form-control form-control-sm"
                                                    placeholder="Enter Item Price" :onkeypress="keyValidation"
                                                    @change="setItemDetails(index, item.item_price, item.item_id, item.order_qty, item.item_discount)" />
                                                <span class="invalid-feedback d-block" v-if="validItemPrice === index">Enter
                                                    Valid
                                                    Amount</span>
                                            </td>
                                            <td>
                                                <input v-model="item.item_discount" type="text" id="form3Example3"
                                                    class="form-control form-control-sm" placeholder="Enter Item Discount"
                                                    :onkeypress="keyValidation"
                                                    @change="setItemDetails(index, item.item_price, item.item_id, item.order_qty, item.item_discount)" />
                                            </td>
                                            <td>
                                                <input v-model="item.item_total" type="text" id="form3Example3"
                                                    class="form-control form-control-sm" placeholder="Enter Item total"
                                                    disabled />
                                            </td>
                                            <td>
                                                &nbsp;
                                                <router-link to="" class="text-dark" data-bs-toggle="modal"
                                                    data-bs-target="#deleteItemModal" @click="removeItem(index, 'item')">
                                                    <fa icon="trash" />
                                                </router-link>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="text-center text-sm-start mt-4 pt-2">
                                <button type="button" class="btn btn-primary btn-sm" @click="addItem"
                                    style="padding-left: 2.5rem; padding-right: 2.5rem;"
                                    @focus="form.errors.clear('noItems')">Add More</button>
                                <HasError :form="form" field="noItems" />
                            </div>
                            <div class="row ">
                                <!-- Discount input -->
                                <div class="col-3" style="margin-right: 0%; margin-left: auto;">
                                    <div class="d-flex form-group">
                                        <label class="form-label " for="form3Example3">Discount(₹):&nbsp;&nbsp;</label>
                                        <input v-model="form.discount" ref="discount" type="text" id="form3Example3"
                                            class="form-control form-control-sm" placeholder="Enter Discount"
                                            @change="finalCalculations(false)" :onkeypress="keyValidation" />
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <!-- Discount Percent input -->
                                <div class="col-md-3" style="margin-right: 0%; margin-left: auto;">
                                    <div class="d-flex form-group">
                                        <label class="form-label" for="form3Example3">Discount(%):&nbsp;&nbsp;</label>
                                        <input v-model="form.discount_percent" ref="discount_percent" type="text"
                                            id="form3Example3" class="form-control form-control-sm"
                                            placeholder="Enter Discount Percent" :onkeypress="keyValidation"
                                            @change="finalCalculations(true)" />
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <!-- Sub Total input -->
                                <div class="col-md-3" style="margin-right: 0%; margin-left: auto;"><b>Sub Total:</b>
                                    {{
                form.sub_total }}</div>
                            </div>
                            <div class="row mt-2">
                                <!-- Shipping Cost input -->
                                <div class="col-md-3" style="margin-right: 0%; margin-left: auto;">
                                    <div class="d-flex form-group">
                                        <label class="form-label" for="form3Example3">Shipping Cost:</label>
                                        <input v-model="form.shipping_cost" ref="shipping_cost" type="text"
                                            id="form3Example3" class="form-control form-control-sm"
                                            :onkeypress="keyValidation" placeholder="Enter Shipping Cost"
                                            @change="finalCalculations()" />
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <!-- CGST input -->
                                <div class="col-md-3" style="margin-right: 0%; margin-left: auto;">
                                    <div class="d-flex form-group">
                                        <label class="form-label" for="form3Example3">CGST:&nbsp;&nbsp;</label>
                                        <input v-model="form.c_gst" ref="c_gst" type="text" id="form3Example3"
                                            class="form-control form-control-sm" placeholder="Enter CGST"
                                            @change="finalCalculations()" :onkeypress="keyValidation" />
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <!-- SGST input -->
                                <div class="col-md-3" style="margin-right: 0%; margin-left: auto;">
                                    <div class="d-flex form-group">
                                        <label class="form-label" for="form3Example3">SGST:&nbsp;&nbsp;</label>
                                        <input v-model="form.s_gst" ref="s_gst" type="text" id="form3Example3"
                                            class="form-control form-control-sm" placeholder="Enter SGST"
                                            @change="finalCalculations()" :onkeypress="keyValidation" />
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <!-- Grand Total input -->
                                <div class="col-md-3" style="margin-right: 0%; margin-left: auto;"><b>Grand
                                        Total:</b>
                                    {{ form.grand_total }}</div>
                            </div>
                            <div>
                                <h5 class="mb-4">Payment Details</h5>
                            </div>
                            <div class="row g-3 mb-3">
                                <table id="paymentTable" class="table table-striped mb-5" style="width:100%">
                                    <colgroup>
                                        <col style="width: 5%">
                                        <col style="width: 20%">
                                        <col style="width: 20%">
                                        <col style="width: 20%">
                                        <col style="width: 5%">
                                    </colgroup>
                                    <thead>
                                        <tr>
                                            <th scope="col">ID</th>
                                            <th scope="col">Payment Method</th>
                                            <th scope="col">Payment Date</th>
                                            <th scope="col">Amount</th>
                                            <th scope="col">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="(item, index) in form.payments" :key="index">
                                            <td>
                                                <div :id="'paymentList' + index">{{ index + 1 }}</div>
                                            </td>
                                            <td>
                                                <select v-model="item.payment_method" class="form-control form-control-sm">
                                                    <option value='' disabled>Select...</option>
                                                    <option value="cash">Cash</option>
                                                    <option value="Credit Card">Credit Card</option>
                                                    <option value="Debit Card">Debit Card</option>
                                                    <option value="Cheque">Cheque</option>
                                                    <option value="Gpay">Gpay</option>
                                                    <option value="PhonePe">PhonePe</option>
                                                </select>
                                                <span class="invalid-feedback d-block" v-if="validPayment === index">Please
                                                    Select
                                                    Payment
                                                    Method</span>
                                            </td>
                                            <td>
                                                <input v-model="item.payment_recieved_date" type="date" id="form3Example3"
                                                    class="form-control form-control-sm" placeholder="Enter Date" />
                                            </td>
                                            <td>
                                                <input v-model="item.amount" type="text" id="form3Example3"
                                                    class="form-control form-control-sm"
                                                    @blur="setPaymentDetails(index, item.payment_method, item.payment_recieved_date, item.amount)"
                                                    placeholder="Enter Payment Amount" :onkeypress="keyValidation" />
                                                <span class="invalid-feedback d-block"
                                                    v-if="validPaymentAmount === index">Enter
                                                    Valid Amount</span>
                                            </td>
                                            <td>
                                                &nbsp;
                                                <router-link to="" class="text-dark" data-bs-toggle="modal"
                                                    data-bs-target="#deleteItemModal" @click="removeItem(index, 'payment')">
                                                    <fa icon="trash" />
                                                </router-link>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                                <div class="text-center text-sm-start mt-4 pt-2">
                                    <button type="button" class="btn btn-primary btn-sm" @click="addPayments"
                                        style="padding-left: 2.5rem; padding-right: 2.5rem;"
                                        @focus="form.errors.clear('payments')">Add More</button>
                                    <HasError :form="form" field="payments" />
                                </div>
                                <!-- Amount Received input -->
                                <div class="row mt-2">
                                    <div class="col-md-2" style="margin-left: auto; margin-right: 0%;"><b>Amount
                                            Received:</b> {{ form.amount_received }}</div>
                                </div>
                                <div class="row mt-2">
                                    <!-- Balance Due input -->
                                    <div class="col-md-2" style="margin-left: auto; margin-right: 0%;"><b>Balance
                                            Due:</b> {{ form.balance_due }}</div>
                                </div>
                                <div class="row mt-2">
                                    <!-- Change Due input -->
                                    <div class="col-md-2" style="margin-left: auto; margin-right: 0%;"><b>Change
                                            Due:</b> {{ form.change_due }}</div>
                                </div>
                                <div class="text-center text-sm-start mt-4 pt-2" v-if="can('PurchaseOrder Add')">
                                    <button type="submit" class="btn btn-primary ms-3">Save</button>
                                </div>
                            </div>
                        </form>
                    </div> 
                </div>
            </div>
            <!-- Delete SubItems Modal -->
            <div class="modal fade" id="deleteItemModal" tabindex="-1" aria-labelledby="deleteItemModalLabel"
                aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="deleteItemModal">Delete Item</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <h6 v-if="paymentOrItem == 'item'">Are you sure you want to delete item {{ index + 1 }}?</h6>
                            <h6 v-if="paymentOrItem == 'payment'">Are you sure you want to delete payment {{ index + 1 }}?
                            </h6>
                            <div class="text-center text-sm-start mt-4 pt-2">
                                <button type="submit" class="btn btn-danger btn-sm" data-bs-dismiss="modal"
                                    aria-label="Close" style="padding-left: 2.5rem; padding-right: 2.5rem;">No</button>

                                <button type="submit" class="btn btn-primary btn-sm"
                                    @click="deleteItem(index, paymentOrItem)" data-bs-toggle="modal"
                                    data-bs-target="#deleteItemModal"
                                    style="padding-left: 2.5rem; padding-right: 2.5rem; margin-left:2rem;">Yes</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <app-footer></app-footer>
        </div>
    </section>
</template>

<script>
import Multiselect from 'vue-multiselect'
import 'vue-multiselect/dist/vue-multiselect.css'
import Form from 'vform';
import { HasError, AlertError, AlertSuccess } from 'vform/src/components/bootstrap5';
import { mapActions } from 'vuex';
import Navigation from '../../components/Navigation.vue';
import NavSideBar from '../../components/NavSideBar.vue';
import AppFooter from '../../components/Footer.vue';
import { useCookies } from "vue3-cookies";
const { cookies } = useCookies();

export default {
    data() {
        return {
            form: new Form({
                noItems: [{
                    item_id: '',
                    item_name: '',
                    product_type: 'basic',
                    order_qty: 1,
                    item_price: 0,
                    item_discount: 0,
                    item_total: 0,
                    // shipping_cost: 0,
                }],
                payments: [{
                    payment_recieved_date: new Date().toJSON().slice(0, 10),
                    amount: 0,
                    payment_method: '',
                }],
                address: {
                    billing_street: '',
                    billing_city: '',
                    billing_state: '',
                    billing_zip: '',
                    billing_country: '',
                    shipping_street: '',
                    shipping_city: '',
                    shipping_state: '',
                    shipping_zip: '',
                    shipping_country: '',
                },
                billto: '',
                deliver_to: '',
                customer_id: null,
                phone: '',
                fax: '',
                subject: '',
                requisition_no: '',
                vendor_name: '',
                Carrier: '',
                ship_method: '',
                assigned_to: '',
                deliver_to_location: '',
                related_so_number: '',
                due_date: '',
                terms_and_conditions: '',
                description: '',
                discount: 0,
                discount_percent: 0,
                sub_total: 0,
                shipping_cost: 0,
                c_gst: 0,
                s_gst: 0,
                grand_total: 0,
                amount_received: 0,
                status: [],
                balance_due: 0,
                change_due: 0,
            }),
            customerObj: {
                id: "",
                label: "",
            },
            vendorObj: {
                id: "",
                label: "",
            },
            locationObj: {
                id: "",
                label: ""
            },
            userObj: {
                id: "",
                label: ""
            },
            carrierObj: {
                id: "",
                label: "",
            },
            shipMethodObj: {
                id: "",
                label: "",
            },
            is_carrierSelected: false,
            items: [],
            customer: [],
            vendors: [],
            locations: [],
            carriers: [],
            shipmethods: [],
            users: [],
            index: '',
            paymentOrItem: null,
            validItem: null,
            validItemPrice: null,
            validQty: null,
            validPayment: null,
            validPaymentAmount: null,
            formSaved: null,
            selectedItemObj: [{
                item_id: null,
                item_name: '',
                product_type: 'basic',
                order_qty: 1,
                item_price: 0,
                item_discount: 0,
                item_total: 0,
            }],
        };
    },
    components: {
        Navigation,
        NavSideBar,
        AppFooter,
        HasError,
        AlertError,
        AlertSuccess,
        Multiselect,
    },
    computed: {
        customer_id() {
            return this.form.customer_id;
        }
    },
    async mounted() {
        this.form.due_date = new Date().toJSON().slice(0, 10);
        window.scroll(0, 0);
        this.itemList();
        this.getCustomer();
        this.getVendors();
        this.getlocations();
        this.getCarriers();
        this.getUsers();
        if (this.$route.query.duplicate) {
            await this.getData(this.$route.query.duplicate);
            // this.$refs.customerId.toggle();
        }
    },
    beforeRouteLeave(to, from, next) {
        if (!this.formSaved) {
            if (confirm('All Unsaved Data Will Be Lost. Are You Sure You Want To Continue?')) {
                next();
            }
        } else {
            next();
        }
    },
    methods: {
        prevPage() {
            if (!this.formSaved) {
                if (confirm('All Unsaved Data Will Be Lost. Are You Sure You Want To Continue?')) {
                    this.$router.back();
                    this.formSaved = true;
                }
            } else {
                this.$router.back();
            }
        },
        ...mapActions({
            getContactAddress: 'contact/getContact',
            getVendorsList: 'vendor/getVendorsList',
            getlocationsList: 'stockLocation/getStockLocationDropdown',
            getUsersList: 'user/usersList',
            getCarriersList: 'carriers/getCarriersList',
            getShipMethodsList: 'shipMethod/getshipMethodList',
        }),
        selectItem(index) {
            if (this.selectedItemObj.length) {
                let newItem = false;
                for (var i = 0; i < this.selectedItemObj.length; i++) {
                    if (this.form.noItems[index].item_id == this.selectedItemObj[i].item_id) {
                        const Item = {
                            item_id: null,
                            item_name: '',
                            product_type: 'basic',
                            order_qty: 1,
                            item_price: 0,
                            item_discount: 0,
                            item_total: 0,
                        }
                        alert('Option is selected already');
                        this.form.noItems.splice(index, 1, Item);
                        this.selectedItemObj.splice(index, 1, Item);
                        break;
                    } else {
                        if (!newItem && i == this.selectedItemObj.length - 1) {
                            this.selectedItemObj.splice(index, 1, this.form.noItems[index]);
                            newItem = true;
                            break;
                        }
                    }
                }
            } else {
                this.selectedItemObj.splice(index, 0, this.form.noItems[index]);
            }
            console.log('noItems', this.form.noItems);
            console.log('selectedItemObj', this.selectedItemObj);
        },
        deselectItem(index) {
            const Item = {
                item_id: null,
                item_name: '',
                product_type: 'basic',
                order_qty: 1,
                item_price: 0,
                item_discount: 0,
                item_total: 0,
                // shipping_cost: 0,
            }
            this.selectedItemObj.splice(index, 1, Item);
            this.form.noItems.splice(index, 1, Item);
        },
        addPayments() {
            this.form.payments.push({
                payment_recieved_date: new Date().toJSON().slice(0, 10),
                amount: 0,
                payment_method: '',
            })
        },
        keyValidation() {
            return (event.charCode != 8 && event.charCode == 0 || (event.charCode == 46 || (event.charCode >= 48 && event.charCode <= 57)))
        },
        addItem() {
            const Item = {
                item_id: null,
                item_name: '',
                product_type: 'basic',
                order_qty: 1,
                item_price: 0,
                item_discount: 0,
                item_total: 0,
                // shipping_cost: 0,
            }
            this.form.noItems.push(Item);
            this.selectedItemObj.push(Item);
        },
        selectCustomer() {
            var arr = this.customerObj;
            this.form.customer_id = arr.id;
            this.form.billto = arr.label;
            this.form.deliver_to = arr.label;
            this.form.errors.clear('customer_id');
            this.getCustomerAddress(this.form.customer_id);
        },
        selectVendor() {
            var arr = this.vendorObj;
            this.form.vendor_name = arr.id;
            this.form.errors.clear('vendor_name');
        },
        selectLocation() {
            var arr = this.locationObj;
            this.form.deliver_to_location = arr.id;
            this.form.errors.clear('deliver_to_location');
        },
        selectUser() {
            var arr = this.userObj;
            this.form.assigned_to = arr.id;
            this.form.errors.clear('assigned_to')
        },
        selectCarrier() {
            var arr = this.carrierObj;
            this.form.Carrier = arr.id;
            this.form.errors.clear('Carrier');
            this.shipMethodObj = null;
            this.form.ship_method = '';
            this.getShipMethods(arr.id);
            this.is_carrierSelected = true;
        },
        selectShipMethod() {
            var arr = this.shipMethodObj;
            this.form.ship_method = arr.id;
            this.form.errors.clear('ship_method');
        },
        deselectCustomer() {
            this.form.customer_id = null;
            this.form.billto = '';
            this.form.deliver_to = '';
            this.customerObj.id = null;
            this.customerObj.label = null;
        },
        deselectVendor() {
            this.form.vendor_name = null;
            this.vendorObj = null;
        },
        deselectLocation() {
            this.form.deliver_to_location = null;
            this.locationObj = null;
        },
        deselectUser() {
            this.form.assigned_to = null;
            this.userObj = null;
        },
        deselectCarrier() {
            this.form.Carrier = null;
            this.carrierObj = null;
            this.is_carrierSelected = false;
            this.form.ship_method = null;
            this.shipMethodObj = null;
        },
        deselectShipMethod() {
            this.form.ship_method = null;
            this.shipMethodObj = null;
        },
        resetForm() {
            this.form.reset();
            this.customerObj = {
                id: null,
                label: null,
            };
            this.vendorObj = {
                id: '',
                label: '',
            };
            this.locationObj = {
                id: '',
                label: '',
            };
            this.userObj = {
                id: '',
                label: '',
            };
            this.carrierObj = {
                id: '',
                label: '',
            };
            this.shipMethodObj = {
                id: '',
                label: '',
            }
            this.is_carrierSelected = false;
            this.index = '';
            this.paymentOrItem = null;
            this.validItem = null;
            this.validItemPrice = null;
            this.validPayment = null;
            this.validPaymentAmount = null;
            this.selectedItemObj = [{
                item_id: null,
                item_name: '',
                product_type: 'basic',
                order_qty: 1,
                item_price: 0,
                item_discount: 0,
                item_total: 0,
            }];
            this.itemList();
        },
        async validate() {
            for (let i = 0; i < this.form.payments.length; i++) {
                if (this.form.payments[i].payment_method && this.form.payments[i].amount > 0) {
                    this.validPayment = null;
                    this.validPaymentAmount = null;
                } else {
                    if (!this.form.payments[i].payment_method) {
                        this.validPayment = i;
                    } else {
                        this.validPayment = null;
                    }
                    if (!this.form.payments[i].amount > 0) {
                        this.validPaymentAmount = i;
                    } else {
                        this.validPaymentAmount = null;
                    }
                    var payments = document.getElementById('paymentList' + i);
                    payments.scrollIntoView({ behavior: 'smooth' });
                    break;
                }
            }
            for (let i = 0; i < this.form.noItems.length; i++) {
                if (this.form.noItems[i].item_id && this.form.noItems[i].item_price > 0 && this.form.noItems[i].order_qty > 0) {
                    this.validItem = null;
                    this.validItemPrice = null;
                    this.validQty = null;
                } else {
                    if (!this.form.noItems[i].item_id) {
                        this.validItem = i;
                    } else {
                        this.validItem = null
                    }
                    if (this.form.noItems[i].item_price <= 0) {
                        this.validItemPrice = i;
                    } else {
                        this.validItemPrice = null;
                    }
                    if (this.form.noItems[i].order_qty <= 0) {
                        this.validQty = i;
                    } else {
                        this.validQty = null;
                    }
                    var items = document.getElementById('itemList' + i);
                    items.scrollIntoView({ behavior: 'smooth' });
                    break;
                }
            }
        },
        removeItem(index, from) {
            this.index = index;
            this.paymentOrItem = from;
        },
        deleteItem(index, from) {
            if (from == 'item') {
                this.form.noItems.splice(index, 1);
                this.selectedItemObj.splice(index, 1)
                console.log('in delete noitems', this.form.noItems);
                console.log('seleceted item obj', this.selectedItemObj);
            }
            else if (from == 'payment') {
                this.form.payments.splice(index, 1);
            }
            this.finalCalculations();
            this.paymentCalculations();
        },
        async getCustomerAddress(id) {
            this.gIndicator('start');
            try {
                const res = await this.getContactAddress(id);
                for (var key in this.form.address) {
                    this.form.address[key] = res.data.contact[key];
                }
            } catch (error) {
                console.log('Error in getting Customer Address api call');
                for (var key in this.form.address) {
                    this.form.address[key] = '';
                }
            } finally {
                this.gIndicator('stop');
            }
        },
        async register() {
            await this.validate();
            if (this.validItem == null && this.validPayment == null && this.validItemPrice == null && this.validPaymentAmount == null && this.validQty == null) {
                if (this.form.balance_due != 0 && this.form.status.includes('Paid')) {
                    if (!confirm('Order Status is Paid but the Payment value is less than Amount Do You Still Want Proceed ?')) {
                        return;
                    }
                } else if (this.form.balance_due == 0 && !this.form.status.includes('Paid')) {
                    this.form.status.push('Paid');
                }
                this.gIndicator('start');
                // axios api call
                try {
                    await this.form.post(
                        this.$store.getters['getAppApiUrl'] + '/purchase-order/add',
                        {
                            headers: {
                                'Authorization': 'Bearer ' + cookies.get('access_token')
                            }
                        }
                    ).then(res => {
                        if (res.status === 201) {
                            this.formSaved = true;
                        }
                        this.gIndicator('stop');
                    }).catch(e => {
                        console.log('here is my error response => ', e);
                        window.scroll(0, 0);
                        if (this.form.errors.has('customer_id')) {
                            this.$refs.customerId.toggle();
                        } else if (this.form.errors.has('deliver_to_location')) {
                            this.$refs.deliver_to_location.toggle();
                        }
                        this.formSaved = false;
                    });
                } catch (error) {
                    console.log('Error in saving purchase order')
                } finally {
                    this.gIndicator('stop');
                    if (this.formSaved) {
                        this.resetForm();
                        window.scroll(0, 0);
                        $('#successMessage').show();
                        setTimeout(function () {
                            $('#successMessage').hide();
                        }, 5000);
                    }
                    this.getCustomer();
                }
            }
        },
        async itemList() {
            this.gIndicator('start');
            try {
                // axios api call
                await axios({
                    method: 'GET',
                    url: this.$store.getters['getAppApiUrl'] + '/items/all',
                    headers: {
                        'Authorization': 'Bearer ' + cookies.get('access_token')
                    }
                }).then((res) => {
                    this.items = res.data.data;
                }).catch(e => {
                    console.log('Error in get items api call', e);
                });
            } catch (error) {
                console.log('Error in get items api call', error);
            } finally {
                this.gIndicator('stop');
            }
        },
        async getCustomer() {
            try {
                // axios api call
                await axios({
                    method: 'GET',
                    url: this.$store.getters['getAppApiUrl'] + '/contact/all',
                    headers: {
                        'Authorization': 'Bearer ' + cookies.get('access_token')
                    }
                }).then((res) => {
                    this.customer = res.data.data;
                }).catch(e => {
                    console.log('Error in get customer api call', e);
                });
            } catch (error) {
                console.log('Error in get customer api call', error);
            } finally {
                this.gIndicator('stop');
            }
        },
        async getVendors() {
            try {
                const res = await this.getVendorsList();
                this.vendors = res.data.data;
            } catch (error) {
                console.log("Error in get vendors list")
            }
        },
        async getlocations() {
            try {
                const res = await this.getlocationsList();
                this.locations = res.data.data;
            } catch (error) {
                console.log("Error in get locations list")
            }
        },
        async getCarriers() {
            try {
                const res = await this.getCarriersList();
                this.carriers = res.data.data;
            } catch (error) {
                console.log("Error in get carriers list")
            }
        },
        async getShipMethods(carrier) {
            try {
                const res = await this.getShipMethodsList(carrier ? carrier : '');
                this.shipmethods = res.data.ShippingMethods;
            } catch (error) {
                console.log("Error in get ship methods list")
            }
        },
        async getUsers() {
            try {
                const res = await this.getUsersList();
                this.users = res.data.data;
            } catch (error) {
                console.log("Error in get users list")
            }
        },
        setItemDetails(index, price, item, qty, discount) {
            this.form.noItems[index].item_price = price;
            this.form.noItems[index].order_qty = qty;
            this.form.noItems[index].item_discount = discount;
            this.form.noItems[index].item_total = (price * qty) - (discount ? discount : 0);
            // this.form.noItems[index].shipping_cost = shipping_cost;
            this.finalCalculations();
        },
        setPaymentDetails(index, payment_method, payment_recieved_date, amount) {
            this.form.payments[index].payment_method = payment_method;
            this.form.payments[index].payment_recieved_date = payment_recieved_date;
            this.form.payments[index].amount = amount;
            this.paymentCalculations();
        },
        finalCalculations(discType) {
            let total = 0;
            let discount = 0;
            // let shipping_cost = 0;
            for (let i = 0; i < this.form.noItems.length; i++) {
                total = total + this.form.noItems[i].item_total;
                // shipping_cost = shipping_cost + this.form.noItems[i].shipping_cost * this.form.noItems[i].order_qty;
            }

            if (discType) {
                if (this.form.discount_percent) {
                    this.form.sub_total = (total - (total * (this.form.discount_percent / 100))).toFixed(2);
                    this.form.discount = (total - this.form.sub_total).toFixed(2);
                }
            } else {
                if (this.form.discount) {
                    this.form.sub_total = (total - this.form.discount).toFixed(2);
                    this.form.discount_percent = ((total - this.form.sub_total) / total * 100).toFixed(2);
                }
            }
            if (!this.form.discount && !this.form.discount_percent) {
                this.form.sub_total = total;
            }

            // this.form.shipping_cost = parseFloat(shipping_cost) ? parseFloat(shipping_cost) : 0;
            let shipping_cost = parseFloat(this.form.shipping_cost) ? parseFloat(this.form.shipping_cost) : 0;
            let c_gst = parseFloat(this.form.c_gst) ? parseFloat(this.form.c_gst) : 0;
            let s_gst = parseFloat(this.form.s_gst) ? parseFloat(this.form.s_gst) : 0;

            this.form.grand_total = (parseFloat(this.form.sub_total) + shipping_cost + c_gst + s_gst).toFixed(2);
            this.form.balance_due = (parseFloat(this.form.grand_total)).toFixed(2);
            this.paymentCalculations();
        },
        paymentCalculations() {
            let total = 0;
            this.form.change_due = 0;
            for (let i = 0; i < this.form.payments.length; i++) {
                total = total + parseFloat(this.form.payments[i].amount);
            }

            this.form.amount_received = (total).toFixed(2);
            this.form.balance_due = (this.form.grand_total - total).toFixed(2);
            if (this.form.balance_due < 0) {
                this.form.change_due = this.form.balance_due * -1;
                this.form.balance_due = 0;
            }
        },
        async getSelectedValues(id) {
            for (var i = 0; i < this.customer.length; i++) {
                if (this.customer[i].id == this.form.customer_id) {
                    this.customerObj.id = this.customer[i].id;
                    this.customerObj.label = this.customer[i].label;
                }
            }
            for (var i = 0; i < this.vendors.length; i++) {
                if (this.vendors[i].id == this.form.vendor_name) {
                    this.vendorObj = this.vendors[i];
                }
            }
            for (var i = 0; i < this.locations.length; i++) {
                if (this.locations[i].id == this.form.deliver_to_location) {
                    this.locationObj = this.locations[i];
                }
            }
            for (var i = 0; i < this.users.length; i++) {
                if (this.users[i].id == this.form.assigned_to) {
                    this.userObj = this.users[i];
                }
            }
            for (var i = 0; i < this.carriers.length; i++) {
                if (this.carriers[i].id == this.form.Carrier) {
                    this.carrierObj = this.carriers[i];
                    this.is_carrierSelected = true;
                }
            }
            await this.getShipMethods(this.form.Carrier);
            for (var i = 0; i < this.shipmethods.length; i++) {
                if (this.shipmethods[i].id == this.form.ship_method) {
                    this.shipMethodObj = this.shipmethods[i];
                }
            }
            for (var i = 0; i < this.form.noItems.length; i++) {
                for (var j = 0; j < this.items.length; j++) {
                    if (this.form.noItems[i].item_id == this.items[j].item_id) {
                        this.form.noItems[i].item_name = this.items[j].item_name;
                        this.form.noItems[i].product_type = this.items[j].product_type;
                        // this.form.noItems[i].shipping_cost = this.items[j].shipping_cost;
                    }
                }
            }
        },
        async getData(id) {
            this.gIndicator('start');
            try {
                // axios api call
                await axios({
                    method: 'GET',
                    url: this.$store.getters['getAppApiUrl'] + '/purchase-orders/' + parseInt(id),
                    headers: {
                        'Authorization': 'Bearer ' + cookies.get('access_token')
                    }
                }).then((res) => {
                    for (var i = 0; i < res.data.item.length; i++) {
                        var tempItem = {
                            item_id: '',
                            order_qty: '',
                            item_price: '',
                            item_discount: '',
                            item_total: '',
                            disable: false,
                        }
                        for (var key in tempItem) {
                            if (res.data.item[i][key]) {
                                tempItem[key] = res.data.item[i][key];
                            }
                        }
                        // code to keep item cost field disabled if its already filled
                        // if (tempItem.item_price <= 0) {
                        //     tempItem.disable = false;
                        // } else {
                        //     tempItem.disable = true;
                        // }
                        this.form.noItems.push(tempItem);
                        this.selectedItemObj.push(tempItem);
                    }
                    for (var i = 0; i < res.data.payments.length; i++) {
                        var tempPayment = {
                            payment_recieved_date: new Date().toJSON().slice(0, 10),
                            amount: '',
                            payment_method: '',
                        }
                        for (var key in tempPayment) {
                            tempPayment[key] = res.data.payments[i][key];
                        }
                        this.form.payments.push(tempPayment);
                    }
                    for (var key in this.form) {
                        if (res.data.data[key]) {
                            this.form[key] = res.data.data[key];
                        }
                        if (key == 'customer_id') {
                            this.form.customer_id = res.data.data['contact_name'];
                        }
                    }
                    if (this.form.status.includes("Received")) {
                        var index = this.form.status.indexOf("Received");
                        if (index >= 0) {
                            this.form.status.splice(index, 1)
                        }
                    }
                    if (this.form.status.includes("Completed")) {
                        var index = this.form.status.indexOf("Completed");
                        if (index >= 0) {
                            this.form.status.splice(index, 1)
                        }
                    }
                    for (var key in this.form.address) {
                        this.form.address[key] = res.data.data[key];
                    }
                }).catch(e => {
                    console.log('Error in get items api call', e);
                });
                await this.getCustomer();
                this.getSelectedValues(this.form.customer_id);
            } catch (error) {
                console.log('Error in get items api call', error);
            } finally {
                this.gIndicator('stop');
            }
        },
    },
};
</script>