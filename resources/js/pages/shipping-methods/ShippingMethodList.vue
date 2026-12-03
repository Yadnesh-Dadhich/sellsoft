<template>
    <section class="main-wrapper">
        <nav-side-bar></nav-side-bar>
        <div class="main-wrapper__container">
            <Navigation component-name="Shipping Methods" :route="$route.fullPath"></Navigation>
            <div class="main-wrapper__aside">
                <div class="table-wrapp card">
                    <div class="card-ttl">
                        <h5>Shipping Methods</h5>
                        <div class="dotsDD dropdown">
                            <a class="nav-link dropdown-toggle btn-icon no-arrow" href="#exampleInputEmail1" role="button" data-bs-toggle="dropdown" aria-expanded="false"> 
                                <i class="bi bi-three-dots-vertical"></i>
                            </a> 
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <router-link v-if="can('Carrier')" to="" class="dropdown-item" @click="openModal('Add')">
                                        <i class="bi bi-plus-circle"></i> Add New
                                    </router-link>
                                </li>
                                <li>
                                    <router-link v-if="can('Deleted Shipping Method')" :to="{ name:'deletedShippingMethods' }" class="dropdown-item">
                                        <i class="bi bi-trash"></i> Deleted Shipping Methods
                                    </router-link>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="table-wrapp__inner">
                        <div class="tbl-top">
                            <div class="tbl-top__search">
                                <i class="bi bi-search"></i>
                                <shipping-method-search @onSearchFormSubmit="search" @onSearchFormReset="resetSearch"></shipping-method-search>
                            </div>
                        </div>
                        <pagination-nav :pagination-data="paginationData" @paginate="goToPage"></pagination-nav>
                        <div id="SuccessMessageAdd" style="display: none" class="alert alert-success">
                            <strong>Success! </strong>Shipping Method Successfully Created.
                        </div>
                        <div id="SuccessMessage" style="display: none" class="alert alert-success">
                            <strong>Success! </strong>Record Successfully deleted.
                        </div>
                        <table id="tbl-shipmethod" class="table table-striped table-bordered" cellspacing="0" width="100%">
                            <colgroup>
                                <col style="width: 5%">
                                <col style="width: 20%">
                                <col style="width: 10%">
                                <col style="width: 10%">
                                <col style="width: 45%">
                                <col style="width: 10%">
                            </colgroup>
                            <thead>
                                <tr>
                                    <th scope="col">Sr.No</th>
                                    <th scope="col">Method Name</th>
                                    <th scope="col">Shipping</th>
                                    <th scope="col">Carrier</th>
                                    <th scope="col">Description</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(item, index) in dataObject" v-bind:key="index"
                                    :style="[item.withdraw_status ? { 'background-color': '#ffcccc' } : {}]">
                                    <td>{{ paginationData.from + index }}</td>
                                    <td>{{ item.method_name }}</td>
                                    <td>{{ item.shipping }}</td>
                                    <td>{{ item.carrier_name }}</td>
                                    <td>{{ item.description }}</td>
                                    <td>
                                        <button type="button" v-if="can('Carrier')" class="btn-view" @click="openModal('View', item.id)">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                        <button type="button" v-if="can('Carrier')" class="btn-edit" @click="openModal('Edit', item.id)">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button type="button" v-if="can('Carrier')" @click="openDeletePopup(item)"
                                            class="btn-delete"><i class="bi bi-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        <pagination-nav :pagination-data="paginationData" @paginate="goToPage"></pagination-nav>
                    </div> 
                </div>
            </div>

            <!-- Add Shipping Method modal -->
            <div class="modal fade" data-bs-keyboard="false" data-bs-backdrop="static" id="addShippingMethodModal"
                tabindex="-1" aria-labelledby="addShippingMethodModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="addShippingMethodModalLabel">Add Shipping Method</h5>
                            <button type="button" @click="form.reset(), form.errors.clear()" class="btn-close"
                                data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row d-flex justify-content-left align-items-left h-100">
                                <Alert-error :form="form"><strong>Error! </strong>Something went wrong...</Alert-error>
                                <div class="row mb-3">
                                    <form @submit.prevent="addNew()">
                                        <div class="row">
                                            <div class="col required">
                                                <label class="form-label" for="form3Example3">Method Name:</label>
                                                <input autocomplete="off" ref="method_name" v-model.trim="form.method_name"
                                                    type="text" id="form3Example3" class="form-control form-control-md"
                                                    placeholder="Enter Name" />
                                                <HasError :form="form" field="method_name" />
                                            </div>
                                            <div class="col">
                                                <label class="form-label" for="form3Example3">Shipping:</label>
                                                <input autocomplete="off" ref="shipping" v-model.trim="form.shipping"
                                                    type="text" id="form3Example3" class="form-control form-control-md"
                                                    placeholder="Enter Shipping" />
                                                <HasError :form="form" field="shipping" />
                                            </div>
                                        </div>
                                        <div class="col-md-6 mt-2 required">
                                            <label class="form-label" for="form3Example3">Carrier:</label>
                                            <multiselect v-model="form.carrierObj" :options="carriers" ref="carrier"
                                                @select="selectCarrier" label="name" track-by="id"
                                                placeholder="Select Carrier" searchable="true" @remove="deselectCarrier">
                                            </multiselect>
                                            <HasError :form="form" field="carrier" />
                                        </div>
                                        <div class="col-md-12 mt-2">
                                            <label class="form-label" for="form3Example3">Description:</label>
                                            <textarea autocomplete="off" ref="description" v-model.trim="form.description"
                                                type="text" id="form3Example3" class="form-control form-control-md"
                                                placeholder="description" />
                                            <HasError :form="form" field="description" />
                                        </div>
                                        <div class="text-center text-lg-start mt-4 pt-2">
                                            <button type="submit" class="btn btn-primary btn-sm"
                                                style="padding-left: 2.5rem; padding-right: 2.5rem;">Save</button>&nbsp;
                                            <button type="button" class="btn btn-danger btn-sm"
                                                style="padding-left: 2.5rem; padding-right: 2.5rem;" data-bs-dismiss="modal"
                                                @click="form.reset(), form.errors.clear()">Close</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Edit Shipping Method Modal -->
            <div class="modal fade" data-bs-keyboard="false" data-bs-backdrop="static" id="editShippingMethodModal"
                tabindex="-1" aria-labelledby="editShippingMethodModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="editShippingMethodModalLabel">Edit Shipping Method</h5>
                            <button type="button" @click="form.reset(), form.errors.clear()" class="btn-close"
                                data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row d-flex justify-content-left align-items-left h-100">
                                <div id="SuccessMessageEdit" style="display: none" class="alert alert-success">
                                    <strong>Success! </strong>Shipping Method Successfully Updated.
                                </div>
                                <Alert-error :form="form"><strong>Error! </strong>Something went wrong...</Alert-error>
                                <div class="row mb-3">
                                    <form @submit.prevent="updateShippingMethod()">
                                        <div class="row">
                                            <div class="col required">
                                                <label class="form-label" for="form3Example3">Method Name:</label>
                                                <input autocomplete="off" ref="method_name" v-model.trim="form.method_name"
                                                    type="text" id="form3Example3" class="form-control form-control-md"
                                                    placeholder="Enter Name" />
                                                <HasError :form="form" field="method_name" />
                                            </div>
                                            <div class="col">
                                                <label class="form-label" for="form3Example3">Shipping:</label>
                                                <input autocomplete="off" ref="shipping" v-model.trim="form.shipping"
                                                    type="text" id="form3Example3" class="form-control form-control-md"
                                                    placeholder="Enter Shipping" />
                                                <HasError :form="form" field="shipping" />
                                            </div>
                                        </div>
                                        <div class="col-md-6 mt-2 required">
                                            <label class="form-label" for="form3Example3">Carrier:</label>
                                            <multiselect v-model="form.carrierObj" :options="carriers" ref="carrier"
                                                @select="selectCarrier" label="name" track-by="id"
                                                placeholder="Select Carrier" searchable="true" @remove="deselectCarrier">
                                            </multiselect>
                                            <HasError :form="form" field="carrier" />
                                        </div>
                                        <div class="col-md-12 mt-2">
                                            <label class="form-label" for="form3Example3">Description:</label>
                                            <textarea autocomplete="off" ref="description" v-model.trim="form.description"
                                                type="text" id="form3Example3" class="form-control form-control-md"
                                                placeholder="description" />
                                            <HasError :form="form" field="description" />
                                        </div>
                                        <div class="text-center text-lg-start mt-4 pt-2">
                                            <button type="submit" class="btn btn-primary btn-sm"
                                                style="padding-left: 2.5rem; padding-right: 2.5rem;">Update</button>&nbsp;
                                            <button type="button" class="btn btn-danger btn-sm"
                                                style="padding-left: 2.5rem; padding-right: 2.5rem;" data-bs-dismiss="modal"
                                                @click="form.reset(), form.errors.clear()">Close</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- View Shipping Method Modal -->
            <div class="modal fade" data-bs-keyboard="false" data-bs-backdrop="static" id="viewShippingMethodModal"
                tabindex="-1" aria-labelledby="viewShippingMethodModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="viewShippingMethodModalLabel">View Shipping Method</h5>
                            <button type="button" @click="form.reset()" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row d-flex justify-content-left align-items-left h-100">
                                <div class="row mb-3">
                                    <form>
                                        <div class="row">
                                            <div class="col"><b>Method Name:</b> {{ form.method_name }}</div>
                                            <div class="col"><b>Shipping:</b> {{ form.shipping }}</div>
                                        </div>
                                        <div class="row mt-2">
                                            <div class="col"><b>Carrier:</b> {{ form.carrier_name }}</div>
                                        </div>
                                        <div class="row mt-3">
                                            <div class="col"><b>Description:</b> {{ form.description }}</div>
                                        </div>
                                        <div class="text-center text-lg-start mt-4 pt-2">
                                            <button type="button" class="btn btn-danger btn-sm"
                                                style="padding-left: 2.5rem; padding-right: 2.5rem;" data-bs-dismiss="modal"
                                                @click="form.reset()">Close</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Delete Modal -->
            <shipping-method-delete :selected-shipping-method="selectedShippingMethod" @onClose="cancelDelete"
                @onShippingMethodDelete="deleteShippingMethod"></shipping-method-delete>

            <app-footer></app-footer>
        </div>
    </section>
</template>

<script>
import Multiselect from 'vue-multiselect'
import 'vue-multiselect/dist/vue-multiselect.css'
import axios from 'axios';
import Form from 'vform';
import Navigation from '../../components/Navigation.vue';
import NavSideBar from '../../components/NavSideBar.vue';
import PaginationNav from '../../components/PaginationNav.vue';
import AppFooter from '../../components/Footer.vue';
import ShippingMethodDelete from './ShippingMethodDelete.vue';
import ShippingMethodSearch from './ShippingMethodSearch.vue';
import { HasError, AlertError } from 'vform/src/components/bootstrap5'
import { mapActions } from "vuex";
import { useCookies } from "vue3-cookies";
const { cookies } = useCookies();

export default {
    data() {
        return {
            form: new Form({
                id: '',
                method_name: '',
                shipping: '',
                carrier: '',
                description: '',
                carrier_name: '',
                carrierObj: {
                    id: '',
                    name: ''
                }
            }),
            carriers: [],
            dataObject: [],
            paginationData: {},
            paginationUrl: '',
            searchQuery: {
                name: '',
                carrier: '',
            },
            selectedShippingMethod: {},
        };
    },
    components: {
        Navigation,
        NavSideBar,
        PaginationNav,
        AppFooter,
        ShippingMethodSearch,
        ShippingMethodDelete,
        HasError,
        AlertError,
        Multiselect,
    },
    computed: {},

    async mounted() {
        window.scroll(0, 0);
        this.paginationUrl = this.$store.getters['getAppApiUrl'] + '/shipping-methods';
        this.reloadShippingMethodList();
        this.carriersData();
    },
    methods: {

        ...mapActions({
            getCarriersList: 'carriers/getCarriersList',
        }),

        async carriersData() {
            this.gIndicator('start')
            try {
                const res = await this.getCarriersList(); //gets the data for Category dropdown
                this.carriers = res.data.data;
            } catch (error) {
                console.log('Error in getting dowpdown data', error);
            } finally {
                this.gIndicator('stop')
            }
        },

        selectCarrier() {
            var arr = this.form.carrierObj;
            this.form.carrier = arr.id,
                this.form.errors.clear('carrier')
        },
        deselectCarrier() {
            this.form.carrier = null;
            this.form.carrierObj.id = null;
            this.form.carrierObj.name = null;
        },
        async reloadShippingMethodList() {
            try {
                this.gIndicator('start');
                let payload = { url: this.getPaginationURL(this.paginationUrl, this.searchQuery) };
                const res = await this.shippingMethodList(payload);
                this.dataObject = res.data.data;
                this.paginationData = res.data;
                if(this.paginationData.data.length <= 0 && this.paginationData.total != 0){
                    this.paginationUrl.href = this.paginationData.last_page_url;
                    this.reloadShippingMethodList();
                }
            } catch (error) {
                console.log('Error', error);
            } finally {
                this.gIndicator('stop');
            }
        },
        async shippingMethodList(payload) {
            try {
                return await axios.get(
                    payload.url,
                    {
                        headers: {
                            'Authorization': 'Bearer' + cookies.get('access_token')
                        }
                    }).then((res) => {
                        return res;
                    }).catch(e => {
                        console.log('Error in Shipping Method List Api Call', e);
                    })
            } catch (error) {
                console.log('Error', error);
            }
        },
        async showShippingMethod(id) {
            try {
                this.gIndicator('start');
                return await axios.get(
                    this.$store.getters['getAppApiUrl'] + '/shipping-methods/' + id,
                    {
                        headers: {
                            'Authorization': 'bearer' + cookies.get('access_token')
                        }
                    }).then((res) => {
                        for (var key in this.form) {
                            if (res.data.ShippingMethod[key]) {
                                this.form[key] = res.data.ShippingMethod[key];
                            }
                        }
                        this.form.carrierObj.id = this.form.carrier;
                        this.form.carrierObj.name = res.data.ShippingMethod['carrier_name']
                        return res;
                    }).catch(e => {
                        console.log('Error in getiing Shipping Method details', e);
                    })
            } catch (error) {
                console.log('Error in show getting shipping method details', error);
            } finally {
                this.gIndicator('stop');
            }
        },
        async updateShippingMethod() {
            try {
                this.gIndicator('start');
                return await this.form.patch(
                    this.$store.getters['getAppApiUrl'] + '/shipping-methods/edit/' + this.form.id,
                    {
                        headers: {
                            'Authorization': 'bearer' + cookies.get('access_token')
                        }
                    }).then((res) => {
                        $('#SuccessMessageEdit').show();
                        window.scroll({
                            top: 100,
                            left: 100,
                            behavior: "smooth",
                        });
                        setTimeout(function () {
                            $('#SuccessMessageEdit').hide();
                        }, 4000);
                        return res;
                    }).catch(e => {
                        console.log('Error in update shipping methods api call', e);
                    })
            } catch (error) {
                console.log('Error in update shipping methods api call', error);
            } finally {
                this.gIndicator('stop');
                this.reloadShippingMethodList();
            }
        },

        goToPage(url) {
            if (url) {
                this.paginationUrl = url;
                this.reloadShippingMethodList();
            }
        },

        openModal(modalName, id) {
            if (modalName == 'Add') {
                this.form.reset();
                $('#addShippingMethodModal').modal('show');
            }
            if (modalName == 'View') {
                this.showShippingMethod(id);
                $('#viewShippingMethodModal').modal('show');
            }
            if (modalName == 'Edit') {
                this.showShippingMethod(id);
                $('#editShippingMethodModal').modal('show');
            }
        },
        openDeletePopup(selectedShippingMethod) {
            this.selectedShippingMethod = selectedShippingMethod;
            $('#deleteShippingMethodModal').modal('show');
        },

        cancelDelete(selectedShippingMethod) {
            this.selectedShippingMethod = selectedShippingMethod;
        },

        async addNew() {
            try {
                this.gIndicator('start');
                await this.form.post(
                    this.$store.getters['getAppApiUrl'] + '/shipping-methods/add', {
                    headers: {
                        'Authorization': 'Bearer' + cookies.get('access_token')
                    }
                }).then((res) => {
                    $('#addShippingMethodModal').modal('hide');
                    $('#SuccessMessageAdd').show();
                    this.form.reset();
                    window.scroll({
                        top: 100,
                        left: 100,
                        behavior: "smooth",
                    });
                    setTimeout(function () {
                        $('#SuccessMessageAdd').hide();
                    }, 4000);
                    return res;
                }).catch(e => {
                    console.log('Error in Storing Shipping Method', e);
                })
            } catch (error) {
                console.log('Error in Adding New Shipping Method', error);
            } finally {
                this.gIndicator('stop');
                this.reloadShippingMethodList();
            }
        },

        async deleteShippingMethod(selectedShippingMethod) {
            try {
                this.gIndicator('start');
                return await axios.delete(
                    this.$store.getters['getAppApiUrl'] + '/shipping-methods/delete/' + selectedShippingMethod.id,
                    {
                        headers: {
                            'Authorization': 'Bearer' + cookies.get('access_token')
                        }
                    }).then((res) => {
                        this.reloadShippingMethodList();
                        $('#SuccessMessage').show();
                        window.scroll({
                            top: 100,
                            left: 100,
                            behavior: "smooth",
                        });
                        setTimeout(function () {
                            $('#SuccessMessage').hide();
                        }, 4000);
                        return res;
                    }).catch(e => {
                        console.log('Error', e);
                        $('#ErrorMessage').show();
                        window.scroll({
                            top: 100,
                            left: 100,
                            behavior: "smooth",
                        });
                        setTimeout(function () {
                            $('#ErrorMessage').hide();
                        }, 4000);
                    })
            } catch (error) {
                console.log('Error', error);
                $('#ErrorMessage').show();
                window.scroll({
                    top: 100,
                    left: 100,
                    behavior: "smooth",
                });
                setTimeout(function () {
                    $('#ErrorMessage').hide();
                }, 4000);
            } finally {
                this.gIndicator('stop');
                $('#deleteShippingMethodModal').modal('hide');
            }
        },

        async search(searchQuery) {
            this.searchQuery.name = searchQuery.name;
            this.searchQuery.carrier = searchQuery.carrier;
            if (searchQuery && typeof (this.paginationUrl) === 'object') {
                this.paginationUrl.search = '';
            }
            await this.reloadShippingMethodList();
        },

        async resetSearch() {
            this.searchQuery.name = '';
            this.searchQuery.carrier = '';
            if (typeof (this.paginationUrl) === 'object') {
                this.paginationUrl.search = '';
            }
            await this.reloadShippingMethodList();
        },
    },
};
</script>