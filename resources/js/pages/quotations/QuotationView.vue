<template>
    <section class="main-wrapper">
        <nav-side-bar></nav-side-bar>
        <div class="main-wrapper__container">
            <Navigation component-name="Quotations" route="/quotations" sub-component-name="View Quotation" :sub-route="$route.fullPath"></Navigation>
            <div class="main-wrapper__aside">
                <div class="table-wrapp card">
                    <div class="card-ttl">
                        <h5>View Quotation</h5>
                        <div class="float-right">
                            <router-link v-if="fromList" :to="'/quotations?page=' + page"
                                class="btn btn-primary"
                                style="height: 35px;">Back</router-link>&nbsp;
                            <button v-else class="btn btn-primary" @click="prevPage()"
                                style="height: 35px;">Back</button>&nbsp;

                            <div class="dotsDD dropdown">
                                <a class="nav-link dropdown-toggle btn-icon no-arrow" href="#exampleInputEmail1" role="button" data-bs-toggle="dropdown" aria-expanded="false"> 
                                    <i class="bi bi-three-dots-vertical"></i>
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li>
                                        <router-link :to="{ name: 'editQuotations', params: { id: id }, query: { page: page } }"
                                            class="dropdown-item" v-if="can('Quotation Edit')">Edit
                                        </router-link>
                                    </li>
                                    <li>
                                        <router-link v-if="can('Quotation Add')" :to="'/quotations/add' + '?duplicate=' + id"
                                            class="dropdown-item">Duplicate
                                        </router-link>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>  
                    <div class="table-wrapp__inner">
                        <form @submit.prevent>
                            <div class="row">
                                <div class="row py-2" v-if="form.sales_order_id">
                                    <div class="col-12"><b>Sales Order No:</b> {{ form.sales_order_id }}</div>
                                </div>
                                <div class="row py-2">
                                    <div class="col-12 mb-2"><b>Subject:</b> {{ form.subject }}</div>
                                    <div class="col-12 mb-2"><b>Potential Name:</b> {{ form.potential_name }}</div>
                                    <!-- Order Status Details -->
                                    <div class="col-12 mb-2">
                                        <b class="col-md-3">Quote Stage:</b>
                                        <div class="col-md-9">
                                            <div class="col" v-for="(item, index) in form.quote_stage" :key="index">
                                                <input type="checkbox" :value="item" disabled checked /> {{ item }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div>
                                    <h5 class="mb-2">Customer Information</h5>
                                </div>
                                <div class="row py-2 mb-3">
                                    <div class="col-12 mb-2"><b>Customer No:</b> {{ form.customer_no }}</div>
                                    <div class="col-12 mb-2"><b>Customer Name:</b> {{ form.contact_name }}</div>
                                    <div class="col-3"><b>Valid Till:</b> {{ form.valid_till }}</div>
                                    <div class="col-3"><b>Team:</b> {{ form.team }}</div>
                                    <div class="col-3"><b>Assigned To:</b> {{ form.assigned_to_user_name }}</div>
                                    <div class="col-3"><b>Pricebook:</b> {{ form.pricebook_name }}</div>
                                    <div class="col-3"><b>Pricebook:</b> {{ form.pricebook_name }}</div>
                                    <div class="col"><b>Sales Representative:</b> {{ form.sales_rep }}</div>
                                </div>
                                <div>
                                    <h5 class="mb-2">Shipping Information</h5>
                                </div>
                                <div class="row py-2 mb-3">
                                    <div class="col-3"><b>Delivery Location:</b> {{ form.location_name }}</div>
                                    <div class="col-3"><b>Carrier:</b> {{ form.carrier_name }}</div>
                                    <div class="col"><b>Shipping Method:</b> {{ form.shipping_method_name }}</div>
                                </div>
                                <div>
                                    <h5 class="mb-2">Address Details:</h5>
                                </div>
                                <div class="row py-2">
                                    <div class="col">
                                        <h6 class="mb-2"><b>Billing Address:</b></h6>
                                    </div>
                                    <div class="col">
                                        <h6 class="mb-2"><b>Shipping Address:</b></h6>
                                    </div>
                                </div>
                                <!-- Street Input -->
                                <div class="row">
                                    <div class="col"><b>Street:</b> {{ form.billing_street }}</div>
                                    <div class="col"><b>Street:</b> {{ form.shipping_street }}</div>
                                </div>
                                <div class="row">
                                    <!-- City input -->
                                    <div class="col"><b>City:</b> {{ form.billing_city }}</div>
                                    <div class="col"><b>City:</b> {{ form.shipping_city }}</div>
                                </div>
                                <div class="row">
                                    <!-- State input -->
                                    <div class="col"><b>State:</b> {{ form.billing_state }}</div>
                                    <div class="col"><b>State:</b> {{ form.shipping_state }}</div>
                                </div>
                                <div class="row">
                                    <!-- Zip Code input -->
                                    <div class="col"><b>Zip code:</b> {{ form.billing_zip }}</div>
                                    <div class="col"><b>Zip code:</b> {{ form.shipping_zip }}</div>
                                </div>
                                <div class="row">
                                    <!-- Country input -->
                                    <div class="col"><b>Country:</b> {{ form.billing_country }}</div>
                                    <div class="col"><b>Country:</b> {{ form.shipping_country }}</div>
                                </div>
                                <div class="row py-2">
                                    <!-- Description -->
                                    <div class="col-12"><b>Description:</b><p>{{ form.description }}</p></div>

                                    <!-- T&C -->
                                    <div class="col-12"><b>Terms and conditions:</b><p>{{ form.terms_and_conditions }}</p></div>
                                </div>
                                <div>
                                    <h5 class="mb-4">Prouct Details</h5>
                                </div>
                                <table id="categoryTable" class="table table-striped mb-5" style="width:100%">
                                    <colgroup>
                                        <col style="width: 5%">
                                        <col style="width: 20%">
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
                                            <th scope="col">Order Qty</th>
                                            <th scope="col">Item Price</th>
                                            <th scope="col">Item Discount</th>
                                            <th scope="col">CGST</th>
                                            <th scope="col">SGST</th>
                                            <th scope="col">Item total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="(item, index) in form.noItems" :key="index">
                                            <td>{{ index + 1 }}</td>
                                            <td>
                                                <div type="text" id="form3Example3">{{ item.item_name }}</div>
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
                                                <div type="text">{{ item.cgst }}</div>
                                            </td>
                                            <td>
                                                <div type="text">{{ item.sgst }}</div>
                                            </td>
                                            <td>
                                                <div type="text" id="form3Example3">{{ item.item_total }}</div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                                <div class="row">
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
                subject: '',
                potential_name: '',
                quote_stage: '',
                customer_no: '',
                valid_till: '',
                contact_name: '',
                team: '',
                assigned_to_user_name: '',
                pricebook_id: '',
                sales_order_id: '',
                sales_rep: '',
                location_id: '',
                carrier: '',
                shipping_method: '',
                bill_to: '',
                billing_street: '',
                billing_city: '',
                billing_state: '',
                billing_zip: '',
                billing_country: '',
                ship_to: '',
                shipping_street: '',
                shipping_city: '',
                shipping_state: '',
                shipping_zip: '',
                shipping_country: '',
                discount: '',
                discount_percent: '',
                sub_total: '',
                shipping_cost: '',
                c_gst: '',
                s_gst: '',
                grand_total: '',
                terms_and_conditions: '',
                description: '',
                location_name: '',
                carrier_name: '',
                shipping_method_name: '',
                pricebook_name: '',
            }),
            index: '',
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
    },
    methods: {
        prevPage() {
            this.$router.back();
        },
        async getData(id) {
            this.gIndicator('start');
            try {
                // axios api call
                await axios({
                    method: 'GET',
                    url: this.$store.getters['getAppApiUrl'] + '/quotation/' + parseInt(id),
                    headers: {
                        'Authorization': 'Bearer ' + cookies.get('access_token')
                    }
                }).then((res) => {
                    for (var i = 0; i < res.data.item.length; i++) {
                        var tempItem = {
                            item_id: '',
                            item_name: '',
                            order_qty: 0,
                            item_price: 0,
                            item_discount: 0,
                            item_total: 0,
                            cgst: 0,
                            sgst: 0,
                        }
                        for (var key in tempItem) {
                            if (res.data.item[i][key]) {
                                tempItem[key] = res.data.item[i][key];
                            }
                        }
                        this.form.noItems.push(tempItem);
                    }
                    for (var key in this.form) {
                        if (res.data.data[key]) {
                            this.form[key] = res.data.data[key];
                        }
                    }
                    this.customer = res.data.customer;
                }).catch(e => {
                    console.log('Error in get quotation data api call', e);
                });
            } catch (error) {
                console.log('Error in get quotation data api call', error);
            } finally {
                this.gIndicator('stop');
            }
        },
    },
};
</script>
<style scoped>
table,
th,
td {
    border: 1px solid black;
    border-collapse: collapse;
}
</style>