<template>
    <div id="printable-content">
        <section class="vh-100">
            <table style="width:100%; border:0cm !important; text-align:left !important;">
                <tr style="font-size: 0.8rem; border:0cm !important;">
                    <td style="border:0cm !important; text-align:bottom; text-align:left !important;">
                        {{ organization.name }}<br>{{ organization.address_line_1 }}&nbsp;{{ organization.address_line_2
                        }}<br>{{ organization.state + ', ' + organization.country }}
                    </td>
                    <td style="width:10%; border:0cm !important; text-align:left !important;">
                        <img v-if="validImage"
                            :src="$store.getters['getAppAssetUrl'] + /OrganizationImages/ + organization.logo"
                            width="150" height="75" id="sample" @loadstart="checkImage" @error="checkImage">
                    </td>
                </tr>
            </table>
            <hr>
            <div>
                <h3 class="mb-1" style="font-size:1.5rem;"><b>Tax Invoice/Bill of Supply/Cash Memo</b></h3>
            </div>
            <h6 style="font-size:1rem;"><b>Customer Details:</b></h6>
            <table style="width: 100%; border: 0cm !important; text-align:left !important;">
                <tr style="border: 0cm !important; font-size:0.8rem; text-align:left !important;">
                    <td style="border: 0cm !important; text-align:left !important;">Customer Name: {{
                            customer.first_name +
                            ' ' + customer.last_name }}</td>
                </tr>
                <tr style="border: 0cm !important; font-size:0.8rem;">
                    <td style="border: 0cm !important; text-align:left !important;">email: {{ customer.email }}</td>
                </tr>
                <tr style="border: 0cm !important; font-size:0.8rem;">
                    <td style="border: 0cm !important; text-align:left !important;">Office
                        phone:{{ customer.office_phone }}</td>
                </tr>
                <tr style="border: 0cm !important; font-size:0.8rem;">
                    <td style="border: 0cm !important; text-align:left !important;">Mobile:{{ customer.mobile_no }}</td>
                </tr>
                <tr style="border: 0cm !important; font-size:0.8rem;">
                    <td style="border: 0cm !important; text-align:left !important;">Home phone: {{ customer.home_phone
                        }}
                    </td>
                </tr>
                <tr style="border: 0cm !important; font-size:0.8rem;">
                    <td style="border: 0cm !important; text-align:left !important;">Phone number: {{ customer.phone }}
                    </td>
                </tr>
                <tr style="border: 0cm !important; font-size:0.8rem;">
                    <td style="border: 0cm !important; text-align:left !important;">Fax: {{ customer.fax }}</td>
                </tr>
                <tr style="border: 0cm !important; font-size:0.8rem;">
                    <td style="border: 0cm !important; text-align:left !important;">Location: {{ form.location_name }}
                    </td>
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
                                <div>{{ form.billing_street }},&nbsp;{{ form.billing_city }},&nbsp;{{ form.billing_state
                                    }},&nbsp;{{ form.billing_country }}&nbsp;- {{ form.billing_zip }}
                                </div>
                            </td>
                            <td>
                                <div>{{ form.shipping_street }},&nbsp;{{ form.shipping_city }},&nbsp;{{
                            form.shipping_state
                        }},&nbsp;{{ form.shipping_country }}&nbsp;- {{ form.shipping_zip }}
                                </div>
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
                        <tr v-for="(item, index) in form.noItems" :key="index" style="font-size:0.8rem !important;">
                            <td>{{ index + 1 }}</td>
                            <td>
                                <div disabled v-bind="item.item_id">
                                    <div v-for='(product, index) in items' :key="index" :value="product.id">
                                        <div type="text" v-if="item.item_id == product.id">{{ product.item_name }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div v-for='(product, index) in items' :key="index" :value="product.id">
                                    <div type="text" v-if="item.item_id == product.id">{{ product.hsn_no }}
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
                                <div type="text">{{ item.cgst }}</div>
                            </td>
                            <td>
                                <div type="text">{{ item.sgst }}</div>
                            </td>
                            <td>
                                <div type="text" id="form3Example3">{{ item.item_total }}</div>
                            </td>
                        </tr>
                        <tr style="font-size:0.8rem;">
                            <td colspan="7" rowspan="7"></td>
                            <td>&nbsp;<b>Discount:</b>&nbsp;</td>
                            <td>
                                &nbsp;{{ form.discount ? form.discount : 0 }}&nbsp;</td>
                        </tr>
                        <tr style="font-size:0.8rem;">
                            <td>&nbsp;<b>Discount Percent:</b>&nbsp;</td>
                            <td>
                                &nbsp;{{ form.discount_percent ? form.discount_percent : 0 }}&nbsp;</td>
                        </tr>
                        <tr style="font-size:0.8rem;">
                            <td>&nbsp;<b>Sub Total:</b>&nbsp;</td>
                            <td>
                                &nbsp;{{ form.sub_total ? form.sub_total : 0 }}&nbsp;</td>
                        </tr>
                        <tr style="font-size:0.8rem;">
                            <td>&nbsp;<b>Shipping Cost:</b>&nbsp;</td>
                            <td>
                                &nbsp;{{ form.shipping_cost ? form.shipping_cost : 0 }}&nbsp;
                            </td>
                        </tr>
                        <tr style="font-size:0.8rem;">
                            <td>&nbsp;<b>CGST Total:</b>&nbsp;</td>
                            <td>
                                &nbsp;{{ form.c_gst ? form.c_gst : 0 }}&nbsp;
                            </td>
                        </tr>
                        <tr style="font-size:0.8rem;">
                            <td>&nbsp;<b>SGST Total:</b>&nbsp;</td>
                            <td>
                                &nbsp;{{ form.s_gst ? form.s_gst : 0 }}&nbsp;
                            </td>
                        </tr>
                        <tr style="font-size:0.8rem;">
                            <td>&nbsp;<b>Grand Total:</b>&nbsp;</td>
                            <td>
                                &nbsp;{{ form.grand_total ? form.grand_total : 0 }}&nbsp;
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
                        <col style="width: auto">
                        <col style="width: auto">
                        <col style="width: auto">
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
                        <tr v-for="(item, index) in form.payments" :key="index" style="font-size:0.8rem !important;">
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
                        <tr style="font-size:0.8rem;">
                            <td colspan="2" rowspan="3"></td>
                            <td>&nbsp;<b>Amount Received:</b>&nbsp;</td>
                            <td>
                                &nbsp;{{ form.payments.amount_received ? form.payments.amount_received : 0 }}&nbsp;</td>
                        </tr>
                        <tr style="font-size:0.8rem;">
                            <td>&nbsp;<b>Balance Due:</b>&nbsp;</td>
                            <td>
                                &nbsp;{{ form.payments.balance_due ? form.payments.balance_due : 0 }}&nbsp;
                            </td>
                        </tr>
                        <tr style="font-size:0.8rem;">
                            <td>&nbsp;<b>Change Due:</b>&nbsp;</td>
                            <td>
                                &nbsp;{{ form.payments.change_due ? form.payments.change_due : 0 }}&nbsp;
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</template>

<script>
import Form from 'vform';
import Navigation from '../../components/Navigation.vue';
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
                customer_id: '',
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
                location_name: '',
                discount: 0,
                discount_percent: 0,
                sub_total: 0,
                shipping_cost: 0,
                c_gst: 0,
                s_gst: 0,
                grand_total: 0,
                amount_received: 0,
                order_status: [],
                balance_due: 0,
                change_due: '',
            }),
            vendorName: '',
            items: [],
            customer: {},
            organization: {},
            index: '',
            formSaved: null,
            page: '',
            validImage: true,
        };
    },
    components: {
        Navigation,
        AppFooter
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
        await this.getData(this.id);
        await this.itemList();
        this.printContent();
    },
    methods: {
        checkImage() {
            document.getElementById('sample').addEventListener("load", () => {
                this.validImage = true;
            })
            document.getElementById('sample').addEventListener("error", () => {
                document.getElementById('sample').style.display = "none";
                this.validImage = false;
            })
        },
        async itemList() {
            // this.gIndicator('start');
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
                // this.gIndicator('stop');
            }
        },
        async getData(id) {
            // this.gIndicator('start');
            try {
                // axios api call
                await axios({
                    method: 'GET',
                    url: this.$store.getters['getAppApiUrl'] + '/sales-orders/' + parseInt(id),
                    headers: {
                        'Authorization': 'Bearer ' + cookies.get('access_token')
                    }
                }).then((res) => {
                    for (var i = 0; i < res.data.item.length; i++) {
                        var tempItem = {
                            item_id: '',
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
                    for (var i = 0; i < res.data.payments.length; i++) {
                        var tempPayment = {
                            payment_recieved_date: '',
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
                    }
                    this.customer = res.data.customer;
                    this.organization = res.data.organization;
                }).catch(e => {
                    console.log('Error in get items api call', e);
                });
            } catch (error) {
                console.log('Error in get items api call', error);
            } finally {
                // this.gIndicator('stop');
            }
        },
        printContent() {
            try {
                // Get HTML to print from element
                const prtHtml = document.getElementById('printable-content').innerHTML;

                // Get all stylesheets HTML
                let stylesHtml = '';
                for (const node of [...document.querySelectorAll('link[rel="stylesheet"], style')]) {
                    stylesHtml += node.outerHTML;
                }

                // Open the print window
                const WinPrint = window.open('', '', 'left=0,top=0,toolbar=0,scrollbars=0,status=0');

                WinPrint.document.write(`
                
                       ${stylesHtml}
                
                
                       ${prtHtml}
                
                
            `);
                WinPrint.document.close();
                WinPrint.focus();
                WinPrint.print();
                WinPrint.close();
            } catch (error) {
                console.log('Error', error)
            } finally {
                this.$router.push('/salesorders/view/' + this.id + '?page=' + this.page);
            }
        }
    },
};
</script>
<style scoped>
table,
th,
td {
    border: 1px solid black;
    border-collapse: collapse;
    text-align: center;
}

hr {
    height: 3px;
    border-top: 2px solid black !important;
}
</style>