<template>
    <section class="main-wrapper">
        <nav-side-bar></nav-side-bar>
        <div class="main-wrapper__container">
            <Navigation component-name="Shipping Methods" route="/shipping-methods" sub-component-name="Deleted Shipping Methods" :sub-route="$route.fullPath"></Navigation>
            <div class="main-wrapper__aside">
                <div class="table-wrapp card">
                    <div class="card-ttl">
                        <h5>Deleted Shipping Methods</h5>
                        <router-link v-if="can('Carrier')" to="/shipping-methods" class="btn btn-primary" style="height: 35px;">
                            Back
                        </router-link>
                    </div>
                    <div class="table-wrapp__inner">
                        <div class="tbl-top">
                            <div class="tbl-top__search">
                                <i class="bi bi-search"></i>
                                <shipping-method-search @onSearchFormSubmit="search" @onSearchFormReset="resetSearch"></shipping-method-search>
                            </div>
                        </div>
                        <pagination-nav :pagination-data="paginationData" @paginate="goToPage"></pagination-nav>
                        <div id="errorMessage" style="display: none" class="alert alert-danger">
                            <strong>Error! </strong>Something Went Wrong...
                        </div>
                        <div id="successMessage" style="display: none" class="alert alert-success">
                            <strong>Success! </strong>Record Successfully Restored.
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
                                        <button type="button" v-if="can('Carrier')" class="btn-view" @click="openModal(item.id)">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                        <router-link to="" v-if="can('Deleted Shipping Method')" @click="restoreModal(item.id)"
                                                class="btn-edit"><i class="bi bi-arrow-counterclockwise"></i>
                                        </router-link>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        <pagination-nav :pagination-data="paginationData" @paginate="goToPage"></pagination-nav>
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
                                                @click="form.reset()">Close
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <restore-modal :restoreId="restoreId" @restore="restore(restoreId)" @onClose="cancel()"></restore-modal>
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
import RestoreModal from '../../components/RestoreModal.vue';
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
            restoreId: '',
            carriers: [],
            dataObject: [],
            paginationData: {},
            paginationUrl: '',
            searchQuery: {
                name: '',
                carrier: '',
                deleted: 1,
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
        RestoreModal,
    },
    computed: {},

    async mounted() {
        window.scroll(0, 0);
        this.paginationUrl = this.$store.getters['getAppApiUrl'] + '/shipping-methods';
        this.reloadShippingMethodList();
    },
    methods: {
        async reloadShippingMethodList() {
            try {
                this.gIndicator('start');
                let payload = { url: this.getPaginationURL(this.paginationUrl, this.searchQuery) };
                const res = await this.shippingMethodList(payload);
                this.dataObject = res.data.data;
                this.paginationData = res.data;
                if(this.paginationData.data.length <= 0 && this.paginationData.total != 0){
                    this.paginationUrl.href = this.paginationData.last_page_url + "&deleted=1";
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

        goToPage(url) {
            if (url) {
                this.paginationUrl = url;
                this.reloadShippingMethodList();
            }
        },

        openModal(id) {
            this.showShippingMethod(id);
            $('#viewShippingMethodModal').modal('show');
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

        async restore(id) {
            try {
                this.gIndicator('start');
                // axios api call
                return await axios.patch(
                    this.$store.getters['getAppApiUrl'] + '/shipping-methods-restore/' + id,
                    this.restoreId,
                    {
                        headers: {
                            'Authorization': 'Bearer' + cookies.get('access_token')
                        }
                    }
                ).then(res => {
                    window.scroll(0, 0);
                    this.reloadShippingMethodList();
                    this.cancel();
                    $('#successMessage').show();
                    setTimeout(function () {
                        $('#successMessage').hide();
                    }, 5000);
                }).catch(e => {
                    console.log('here is my error response => ', e);
                    this.cancel();
                    $('#errorMessage').show();
                    setTimeout(function () {
                        $('#errorMessage').hide();
                    }, 5000);
                });
            } catch (error) {
                this.cancel();
                $('#errorMessage').show();
                setTimeout(function () {
                    $('#errorMessage').hide();
                }, 5000);
                console.log('Error', error);
            } finally {
                this.gIndicator('stop');
            }
        },

        restoreModal(id){
            this.restoreId = id;
            $('#restoreModal').modal('show');
        },

        cancel(){
            this.restoreId = '';
            $('#restoreModal').modal('hide');
        }
    },
};
</script>