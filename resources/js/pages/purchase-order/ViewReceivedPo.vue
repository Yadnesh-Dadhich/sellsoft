<template>
    <section class="main-wrapper">
        <nav-side-bar></nav-side-bar>
        <div class="main-wrapper__container">
            <Navigation component-name="Receiving Purchase Orders List" route="/purchaseorder/receive" sub-component-name="View Purchase Order" :sub-route="$route.fullPath"></Navigation>
            <div class="main-wrapper__aside">
                <div class="table-wrapp card">
                    <div class="card-ttl">
                        <h5>View Purchase Order</h5>
                        <div class="float-right">
                            <router-link v-if="fromList" :to="'/purchaseorder/receive?page=' + page"
                                class="btn btn-primary" style="height: 35px;">Back</router-link>&nbsp;
                            <button v-else class="btn btn-primary" @click="prevPage()"
                                style="height: 35px;">Back</button>&nbsp;
                        </div>
                    </div>  
                    <div class="table-wrapp__inner">
                        <form @submit.prevent>
                            <div class="row">
                                <div>
                                    <h5 class="mb-4">Customer Information</h5>
                                </div>
                                <div>
                                    <h5 class="mb-4">Personal Details:</h5>
                                </div>
                                <div class="row py-2">
                                    <div class="col"><b>Contact Name:</b> {{ form.first_name }}&nbsp;{{ form.last_name }} </div>
                                    <div class="col"><b>Phone:</b> {{ form.phone }}</div>
                                    <div class="col"><b>Fax:</b> {{ form.fax }}</div>
                                    <div class="col"><b>Requisition Number:</b> {{ form.requisition_no }}</div>
                                </div>
                                <div class="row py-2 mb-4">
                                    <div class="col-3"><b>Vendor Name:</b> {{ form.vendor_label }}</div>
                                    <div class="col-3"><b>Due Date:</b> {{ form.due_date }}</div>
                                    <div class="col-6"><b>Subject:</b> {{ form.subject }}</div>
                                </div>
                                <div>
                                    <h5 class="mb-4">Address Details:</h5>
                                </div>
                                <div class="row py-2">
                                    <div class="col">
                                        <h6 class="mb-6"><b>Billing Address:</b></h6>
                                    </div>
                                    <div class="col">
                                        <h6 class="mb-6"><b>Shipping Address:</b></h6>
                                    </div>
                                </div>
                                <div class="row py-2">
                                    <div class="col"><b>Bill To:</b> {{ form.billto }}</div>
                                    <div class="col"><b>Deliver To:</b> {{ form.deliver_to }}</div>
                                </div>
                                <div class="row py-2">
                                    <div class="col"><b>Street:</b> {{ form.billing_street }}</div>
                                    <div class="col"><b>Street:</b> {{ form.shipping_street }}</div>
                                </div>
                                <div class="row py-2">
                                    <div class="col"><b>City:</b> {{ form.billing_city }}</div>
                                    <div class="col"><b>City:</b> {{ form.shipping_city }}</div>
                                </div>
                                <div class="row py-2">
                                    <div class="col"><b>State:</b> {{ form.billing_state }}</div>
                                    <div class="col"><b>State:</b> {{ form.shipping_state }}</div>
                                </div>
                                <div class="row py-2">
                                    <div class="col"><b>Zip code:</b> {{ form.billing_zip }}</div>
                                    <div class="col"><b>Zip code:</b> {{ form.shipping_zip }}</div>
                                </div>
                                <div class="row py-2">
                                    <div class="col"><b>Country:</b> {{ form.billing_country }}</div>
                                    <div class="col"><b>Country:</b> {{ form.shipping_country }}</div>
                                </div>
                                <div>
                                    <h5 class="mb-4 mt-4">Order Details:</h5>
                                </div>
                                <div class="row py-2">
                                    <div class="col"><b>Delivery Location:</b> {{ form.location_label }}</div>
                                    <div class="col"><b>Assigned To:</b> {{ form.user_label }}</div>
                                    <div class="col"><b>Carrier:</b> {{ form.carrier_name }}</div>
                                    <div class="col-3"><b>Ship Method:</b> {{ form.ship_method_name }}</div>
                                </div>
                                <div class="row py-2">
                                    <div class="col-3"><b>Sales Order Number:</b> {{ form.related_so_number }}</div>
                                    <div class="col">
                                        <div class="row">
                                            <b class="col-md-3">Order Status:</b>
                                            <div class="col-md-9">
                                                <div class="col-md-3" v-for="(item, index) in form.orderStatus" :key="index">
                                                    <input type="checkbox" :value="item" disabled checked /> {{ item }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row py-2 mt-1">
                                    <div class="col-12">
                                        <div class="col-12"><b>Terms And Conditions:</b></div>
                                        {{ form.terms_and_conditions }}
                                    </div>
                                    <div class="col-12 mt-2">
                                        <div class="col-12"><b>Description:</b></div>
                                        {{ form.description }}
                                    </div>
                                </div>
                                <div>
                                    <h5 class="mb-4">Purchase order items</h5>
                                </div>
                                <table id="categoryTable" class="table table-striped mb-5" style="width:100%">
                                    <colgroup>
                                        <col style="width: 5%">
                                        <col style="width: 20%">
                                        <col style="width: 20%">
                                        <col style="width: 20%">
                                        <col style="width: 20%">
                                        <col style="width: 10%">
                                    </colgroup>
                                    <thead>
                                        <tr>
                                            <th scope="col">ID</th>
                                            <th scope="col">Item master</th>
                                            <th scope="col">Order Qty</th>
                                            <th scope="col">Item Price</th>
                                            <th scope="col">Item Discount</th>
                                            <th scope="col">Item total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="(item, index) in form.noItems" :key="index">
                                            <td>{{ index + 1 }}</td>
                                            <td>
                                                <div disabled v-bind="item.item_id">
                                                    <div v-for='(product, index) in items' :key="index" :value="product.id">
                                                        <div type="text" v-if="item.item_id == product.id">{{
                                                product.item_name
                                            }}
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <div type="text" id="form3Example3">{{ item.order_qty }}</div>
                                            </td>
                                            <td>
                                                <div type="text" id="form3Example3">{{ item.item_price }}</div>
                                            </td>
                                            <td>
                                                <div type="text" id="form3Example3">{{ item.item_discount }}</div>
                                            </td>
                                            <td>
                                                <div type="text" id="form3Example3">{{ item.item_total }}</div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                                <div class="row ">
                                    <!-- Discount input -->
                                    <div class="col-3" style="margin-right: 0%; margin-left: auto;">
                                        <div class="col"><b>Discount:</b> {{ form.discount }}</div>
                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <!-- Discount Percent input -->
                                    <div class="col-md-3" style="margin-right: 0%; margin-left: auto;">
                                        <div class="col"><b>Discount Percent:</b> {{ form.discount_percent }}</div>
                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <!-- Sub Total input -->
                                    <div class="col-md-3" style="margin-right: 0%; margin-left: auto;">
                                        <div class="col"><b>Sub Total:</b> {{ form.sub_total }}</div>
                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <!-- Shipping Cost input -->
                                    <div class="col-md-3" style="margin-right: 0%; margin-left: auto;">
                                        <div class="col"><b>Shipping Cost:</b> {{ form.shipping_cost }}</div>
                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <!-- CGST input -->
                                    <div class="col-md-3" style="margin-right: 0%; margin-left: auto;">
                                        <div class="col"><b>CGST:</b> {{ form.c_gst }}</div>
                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <!-- SGST input -->
                                    <div class="col-md-3" style="margin-right: 0%; margin-left: auto;">
                                        <div class="col"><b>SGST:</b> {{ form.s_gst }}</div>
                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <!-- Grand Total input -->
                                    <div class="col-md-3" style="margin-right: 0%; margin-left: auto;">
                                        <div class="col"><b>Grand Total:</b> {{ form.grand_total }}</div>
                                    </div>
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
                                        </colgroup>
                                        <thead>
                                            <tr>
                                                <th scope="col">ID</th>
                                                <th scope="col">Payment Method</th>
                                                <th scope="col">Payment Date</th>
                                                <th scope="col">Amount</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="(item, index) in form.payments" :key="index">
                                                <td>{{ index + 1 }}</td>
                                                <td>
                                                    <div type="text">{{ item.payment_method }}</div>
                                                </td>
                                                <td>
                                                    <div type="date">{{ item.payment_recieved_date }}</div>
                                                </td>
                                                <td>
                                                    <div type="text">{{ item.amount }}</div>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-2" style="margin-left: auto; margin-right: 0%;">
                                        <div class="col"><b>Amount Received:</b> {{ form.amount_received }}</div>
                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <!-- Balance Due input -->
                                    <div class="col-md-2" style="margin-left: auto; margin-right: 0%;">
                                        <div class="col"><b>Balance Due:</b> {{ form.balance_due }}</div>
                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <!-- Change Due input -->
                                    <div class="col-md-2" style="margin-left: auto; margin-right: 0%;">
                                        <div class="col"><b>Change Due:</b> {{ form.change_due }}</div>
                                    </div>
                                </div>
                                <div class="text-center text-sm-start mt-4 pt-2" v-if="can('PurchaseOrder Receive')">
                                    <button class="btn btn-primary ms-3" type="button" @click="receivePo(id)">Receive</button>
                                </div>
                            </div>
                        </form>
                    </div> 
                </div>
            </div>
            <app-footer></app-footer>
        </div>
    </section>
</template>

<script>
import Form from 'vform';
import Navigation from '../../components/Navigation.vue';
import NavSideBar from '../../components/NavSideBar.vue';
import AppFooter from '../../components/Footer.vue';
import { useCookies } from "vue3-cookies";
import axios from 'axios';
const { cookies } = useCookies();

export default {
    data() {
        return {
            id: '',
            form: new Form({
                noItems: [],
                payments: [],
            }),
            items: [],
            index: '',
            formSaved: null,
            page: '',
            fromList: false,
        };
    },
    components: {
        Navigation,
        NavSideBar,
        AppFooter,
    },
    computed: {},

    beforeMount() {
        this.id = this.$route.params.id;
        if (this.$route.query.page) {
            this.fromList = true;
            this.page = this.$route.query.page;
        }
    },
    async mounted() {
        window.scroll(0, 0);
        this.getData(this.id);
        this.itemList();
    },
    methods: {
        async itemList() {
            this.gIndicator('start');
            try {
                // axios api call
                await axios({
                    method: 'GET',
                    url: this.$store.getters['getAppApiUrl'] + '/items' + '?dropdown=true',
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
                            item_id: 0,
                            order_qty: 0,
                            item_price: 0,
                            item_discount: 0,
                            item_total: 0,
                            disable: false,
                        }
                        for (var key in tempItem) {
                            if (res.data.item[i][key]) {
                                tempItem[key] = res.data.item[i][key];
                            }
                        }
                        this.form.noItems.push(tempItem);
                    }
                    for (var i = 0; i < res.data.payments.length; i++) {
                        var tempPayment = {
                            payment_recieved_date: new Date().toJSON().slice(0, 10),
                            amount: 0,
                            payment_method: '',
                        }
                        for (var key in tempPayment) {
                            tempPayment[key] = res.data.payments[i][key];
                        }
                        this.form.payments.push(tempPayment);
                    }
                    for (var key in res.data.data) {
                        this.form[key] = res.data.data[key];
                    }
                    this.form.orderStatus = res.data.orderStatus;
                    for (var key in this.form.address) {
                        this.form.address[key] = res.data.data[key];
                    }
                }).catch(e => {
                    console.log('Error in get items api call', e);
                });
            } catch (error) {
                console.log('Error in get items api call', error);
            } finally {
                this.gIndicator('stop');
            }
        },

        async receivePo(id) {
            try {
                if (confirm('After Receiving The Purchase Order The Order Status Can\'t Be Changed. Are You Sure You Want To Continue?')) {            
                this.gIndicator('start');
                await axios({
                    method: 'PATCH',
                    url: this.$store.getters['getAppApiUrl'] + '/purchase-order/receive/' + id,
                    headers: {
                        'Authorization': 'Bearer ' + cookies.get('access_token')
                    }
                }).then((res) => {
                    this.gIndicator('stop');
                    if(res.status==201){
                        this.$router.push('/purchaseorder/receive');
                    }
                }).catch(e => {
                    console.log('Error in get items api call', e);
                });
            }
            } catch (error) {
                console.log("Error in Receive purchase order");
            } finally {
                this.gIndicator('stop');
            }
        }
    }
}
</script>
<style scoped>
table,
th,
td {
    border: 1px solid black;
    border-collapse: collapse;
}
</style>