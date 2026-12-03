<template>
    <section class="main-wrapper">
        <nav-side-bar></nav-side-bar>
        <div class="main-wrapper__container">
            <Navigation component-name="Shipping List" :route="$route.fullPath"></Navigation>
            <div class="main-wrapper__aside">
                <div class="table-wrapp card">
                    <div class="card-ttl">
                        <h5>Shipping List</h5>
                        <button class="btn btn-primary btn-sm" @click="prevPage()" style="height: 35px;">Back</button>
                    </div>
                    <div class="table-wrapp__inner">
                        <div class="d-flex justify-content-center">
                            <button class="btn btn-primary btn-md" @click="shipSo()"
                                style="padding-left: 2.5rem; padding-right: 2.5rem;">Mark
                                Below Orders As Shipped</button>
                        </div>
                        <table id="tbl-soShippingTable" class="table table-striped table-bordered single-line-data mt-3" cellspacing="0" width="100%">
                            <colgroup>
                                <col style="width: 5%;">
                                <col style="width: 10%">
                                <col style="width: 20%">
                                <col style="width: 5%">
                                <col style="width: 10%">
                                <col style="width: 10%">
                                <col style="width: 10%">
                                <col style="width: 13%">
                                <col style="width: 15%">
                                <col style="width: 2%">
                            </colgroup>
                            <thead>
                                <tr>
                                    <th scope="col">Sr.No</th>
                                    <th scope="col">Sales Order Id</th>
                                    <th scope="col">Customer Name</th>
                                    <th scope="col">Shipping Date</th>
                                    <th scope="col">Tracking Number</th>
                                    <th scope="col">Shipping Cost</th>
                                    <th scope="col">Carrier</th>
                                    <th scope="col">Shipping Method</th>
                                    <th scope="col">Deliver From</th>
                                    <th scope="col">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(item, index) in form.dataObject" v-bind:key="index">
                                    <td>{{ index + 1 }}</td>
                                    <td>{{ item.id }}</td>
                                    <td>{{ item.first_name + ' ' + item.last_name }}</td>
                                    <td>
                                        <input v-model="item.shipping_date" type="date" id="form3Example3"
                                            class="form-control form-control-sm" placeholder="Enter Date" />
                                    </td>
                                    <td>
                                        <input v-model="item.tracking_number" type="text" id="form3Example3"
                                            class="form-control form-control-sm" placeholder="Enter Tracking Number" />
                                    </td>
                                    <td>
                                        <input v-model="item.shipping_cost" type="text" id="form3Example3"
                                            class="form-control form-control-sm" placeholder="Enter Shipping Cost"
                                            :onkeypress="keyValidation" />
                                    </td>
                                    <td>
                                        <select v-model="item.carrierId" ref="carrierId" class="form-select form-select-sm"
                                            id="selectCarrier" @change="selectCarrier(item.carrierId, index)">
                                            <option v-for="(carrier, index) in carriers" :key="index" :value="carrier.id">
                                                {{ carrier.name }}</option>
                                        </select>
                                        <span class="invalid-feedback d-block"
                                            v-if="!item.carrierId && !item.validRecord">Please
                                            Select
                                            Valid Carrier</span>
                                    </td>
                                    <td>
                                        <select v-model="item.shipMethodId" ref="shipMethodId"
                                            class="form-select form-select-sm" id="selectShipMethod"
                                            :disabled="item.is_carrierSelected == false ? '' : false"
                                            :key="item.is_carrierSelected">
                                            <option v-for="(shipMethod, index) in item.shipmethods" :key="index"
                                                :value="shipMethod.id">
                                                {{ shipMethod.method_name }}</option>
                                        </select>
                                        <span class="invalid-feedback d-block"
                                            v-if="!item.shipMethodId && !item.validRecord">Please
                                            Select
                                            Ship Method</span>
                                    </td>
                                    <td>
                                        <select v-model="item.locationId" ref="locationId"
                                            class="form-select form-select-sm" id="selectLocation">
                                            <option v-for="(location, index) in locations" :key="index"
                                                :value="location.id">
                                                {{ location.location_code }}</option>
                                        </select>
                                        <span class="invalid-feedback d-block"
                                            v-if="!item.locationId && !item.validRecord">Please
                                            Select
                                            Location</span>
                                    </td>
                                    <td>
                                        <router-link to="" v-if="can('Sales Order List')" @click="deleteModal(index)" class="btn-view">
                                            <i class="bi bi-trash"></i>
                                        </router-link>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div> 
                </div>
            </div>
            <!-- Delete Modal -->
            <div class="modal fade" id="deleteItemModal" data-bs-keyboard="false" data-bs-backdrop="static" tabindex="-1"
                aria-labelledby="deleteItemModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="deleteItemModal">Delete Item</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                                @click="cancelDelete()"></button>
                        </div>
                        <div class="modal-body">
                            <h6>Are you sure you want to remove <b>Item No: {{ deleteIndex + 1 }}</b> from the list ?</h6>
                            <div class="text-center text-sm-start mt-4 pt-2">
                                <button type="button" class="btn btn-danger btn-sm" data-bs-dismiss="modal"
                                    aria-label="Close" style="padding-left: 2.5rem; padding-right: 2.5rem;"
                                    @click="cancelDelete()">No</button>

                                <button type="button" class="btn btn-primary btn-sm" @click="deleteItem(deleteIndex)"
                                    data-bs-toggle="modal" data-bs-target="#deleteItemModal"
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
import Navigation from '../../components/Navigation.vue';
import NavSideBar from '../../components/NavSideBar.vue';
import AppFooter from '../../components/Footer.vue';
import Multiselect from 'vue-multiselect';
import 'vue-multiselect/dist/vue-multiselect.css';
import Form from 'vform';
import { HasError } from 'vform/src/components/bootstrap5';
import { mapGetters } from 'vuex';
import { mapActions } from 'vuex';
import 'v-calendar/dist/style.css';
import axios from 'axios';
import { useCookies } from "vue3-cookies";
const { cookies } = useCookies();
export default {
    props: [],
    data() {
        return {
            form: new Form({
                dataObject: [
                    {
                        carrierId: '',
                        first_name: '',
                        id: '',
                        last_name: '',
                        locationId: '',
                        shipMethodId: '',
                        shipping_date: new Date().toJSON().slice(0, 10),
                        tracking_number: '',
                        shipping_cost: 0,
                        is_carrierSelected: false,
                        shipmethods: [],
                        validRecord: true,
                    }
                ],
            }),
            deleteIndex: '',
            locations: [],
            carriers: [],
        }
    },
    components: {
        Navigation,
        NavSideBar,
        AppFooter,
        HasError,
        Multiselect
    },
    computed: {
        ...mapGetters({
            shipOrders: 'salesOrders/getShipOrders'
        }),
    },
    watch: {},
    mounted() {
        window.scroll(0, 0);
        this.getShipOrderList();
        this.getCarriers();
        this.getlocations();
    },
    beforeRouteEnter(to, from, next) {
        if (from.fullPath == '/salesorders/shipping') {
            next();
        } else {
            next('/salesorders/shipping');
        }
    },
    beforeRouteLeave() {
        const a = [];
        this.$store.commit('salesOrders/setShipOrders', a);
    },
    methods: {

        ...mapActions({
            getlocationsList: 'stockLocation/getStockLocationDropdown',
            getCarriersList: 'carriers/getCarriersList',
            getShipMethodsList: 'shipMethod/getshipMethodList',
        }),

        prevPage() {
            const a = [];
            this.$store.commit('salesOrders/setShipOrders', a);
            this.$router.back();
        },

        keyValidation() {
            return (event.charCode != 8 && event.charCode == 0 || (event.charCode == 46 || (event.charCode >= 48 && event.charCode <= 57)))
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

        async getShipMethods(carrier, index) {
            try {
                const res = await this.getShipMethodsList(carrier ? carrier : '');
                this.form.dataObject[index].shipmethods = res.data.ShippingMethods;
                if (this.form.dataObject[index].carrierId) {
                    this.form.dataObject[index].is_carrierSelected = true;
                }
            } catch (error) {
                console.log("Error in get ship methods list")
            }
        },

        selectCarrier(carrier, index) {
            this.getShipMethods(carrier, index)
            this.form.dataObject[index].is_carrierSelected = true;
            this.form.dataObject[index].shipMethodId = '';
        },

        deleteModal(index) {
            this.deleteIndex = index;
            $('#deleteItemModal').modal('show');
        },

        cancelDelete() {
            this.deleteIndex = '';
            $('#deleteItemModal').modal('hide');
        },

        deleteItem(index) {
            this.form.dataObject.splice(index, 1);
            $('#deleteItemModal').modal('hide');
            this.deleteIndex = '';
        },

        async getShipOrderList() {
            try {
                this.gIndicator('start');
                await axios.post(
                    this.$store.getters['getAppApiUrl'] + '/sales-orders/ship',
                    {
                        shipOrders: this.shipOrders
                    },
                    {
                        headers: {
                            'Authorization': 'Bearer' + cookies.get('access_token')
                        }
                    }).then((res) => {
                        for (var i = 0; i < res.data.data.length; i++) {
                            var tempObj = {
                                carrierId: '',
                                first_name: '',
                                id: '',
                                last_name: '',
                                locationId: '',
                                shipMethodId: '',
                                shipping_date: new Date().toJSON().slice(0, 10),
                                tracking_number: '',
                                shipping_cost: 0,
                                is_carrierSelected: false,
                                shipmethods: [],
                                validRecord: true,
                            }
                            for (var key in tempObj) {
                                if (res.data.data[i][key]) {
                                    tempObj[key] = res.data.data[i][key];
                                }
                            }

                            this.getShipMethods(tempObj.carrierId, i);
                            this.form.dataObject.splice(i, 1, tempObj);
                        }
                        return res;
                    }).catch(e => {
                        console.log('Error in getting sales order list', e);
                    })
            } catch (error) {
                console.log('Error in getting sales order list', error);
            } finally {
                this.gIndicator('stop');
            }
        },

        validate() {
            var validData = true;
            for (var i = 0; i < this.form.dataObject.length; i++) {
                if (!this.form.dataObject[i].id || !this.form.dataObject[i].carrierId || !this.form.dataObject[i].shipMethodId || !this.form.dataObject[i].locationId) {
                    this.form.dataObject[i].validRecord = false;
                }
                if (this.form.dataObject[i].id && this.form.dataObject[i].carrierId && this.form.dataObject[i].shipMethodId && this.form.dataObject[i].locationId) {
                    this.form.dataObject[i].validRecord = true;
                }
                if (!this.form.dataObject[i].validRecord) {
                    validData = false;
                }
            }
            return validData;
        },

        async shipSo() {
            if (this.validate()) {
                try {
                    if (confirm('After Shipping The Sales Order The Order Status Can\'t Be Changed. Are You Sure You Want To Continue?')) {
                        this.gIndicator('start');
                        await this.form.post(
                            this.$store.getters['getAppApiUrl'] + '/sales-orders/ship-orders',
                            {
                                headers: {
                                    'Authorization': 'Bearer ' + cookies.get('access_token')
                                }
                            }
                        ).then((res) => {
                            this.gIndicator('stop');
                            if (res.status == 201) {
                                this.$router.push('/salesorders/shipping');
                            }
                        }).catch(e => {
                            console.log('Error in get items api call', e);
                        });
                    }
                } catch (error) {
                    console.log("Error in ship sales order");
                } finally {
                    this.gIndicator('stop');
                }
            }
        },
    },
};
</script>