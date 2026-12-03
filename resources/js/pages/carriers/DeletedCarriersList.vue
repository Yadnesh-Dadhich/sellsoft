<template>
    <section class="main-wrapper">
        <nav-side-bar></nav-side-bar>
        <div class="main-wrapper__container">
            <Navigation component-name="Carriers" route="/carriers" sub-component-name="Deleted Carrier" :sub-route="$route.fullPath"></Navigation>
            <div class="main-wrapper__aside">
                <div class="table-wrapp card">
                    <div class="card-ttl">
                        <h5>Deleted Carriers</h5>
                        <router-link v-if="can('Carrier')" to="/carriers" class="btn btn-primary" style="height: 35px;">
                            Back
                        </router-link>
                    </div>
                    <div class="table-wrapp__inner">
                        <div class="tbl-top">
                            <div class="tbl-top__search">
                                <i class="bi bi-search"></i>
                                <carriers-search @onSearchFormSubmit="search" @onSearchFormReset="resetSearch"></carriers-search>
                            </div>
                        </div>
                        <pagination-nav :pagination-data="paginationData" @paginate="goToPage"></pagination-nav>
                        <div id="errorMessage" style="display: none" class="alert alert-danger">
                            <strong>Error! </strong>Something Went Wrong...
                        </div>
                        <div id="successMessage" style="display: none" class="alert alert-success">
                            <strong>Success! </strong>Record Successfully Restored.
                        </div>
                        <table id="tbl-carriers" class="table table-striped table-bordered" cellspacing="0" width="100%">
                            <colgroup>
                                <col style="width: 5%">
                                <col style="width: 20%">
                                <col style="width: 10%">
                                <col style="width: 55%">
                                <col style="width: 10%">
                            </colgroup>
                            <thead>
                                <tr>
                                    <th scope="col">Sr.No</th>
                                    <th scope="col">Name</th>
                                    <th scope="col">Price</th>
                                    <th scope="col">Tracking URL</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(item, index) in dataObject" v-bind:key="index"
                                    :style="[item.withdraw_status ? { 'background-color': '#ffcccc' } : {}]">
                                    <td>{{ paginationData.from + index }}</td>
                                    <td>{{ item.name }}</td>
                                    <td>{{ item.min_charge }}</td>
                                    <td>{{ item.tracking_url }}</td>
                                    <td>
                                        <button type="button" v-if="can('Carrier')" class="btn-view" @click="openModal(item.id)">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                        <router-link to="" v-if="can('Deleted Carrier')" @click="restoreModal(item.id)"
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

            <!-- View Carrier Modal -->
            <div class="modal fade" data-bs-keyboard="false" data-bs-backdrop="static" id="viewCarrierModal" tabindex="-1"
                aria-labelledby="viewCarrierModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="viewCarrierModalLabel">View Carrier</h5>
                            <button type="button" @click="form.reset()" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row d-flex justify-content-left align-items-left h-100">
                                <div class="row mb-3">
                                    <form>
                                        <div class="form-outline mb-4">
                                            <label class="form-label" for="form3Example3">Name:</label>
                                            <input autocomplete="off" v-model="form.name" type="text" id="form3Example3"
                                                class="form-control form-control-md" disabled />
                                        </div>
                                        <div class="form-outline mb-4">
                                            <label class="form-label" for="form3Example3">Minimum Charge:</label>
                                            <input v-model="form.min_charge" type="text" id="form3Example3"
                                                class="form-control form-control-md" disabled />
                                        </div>
                                        <div class="form-outline mb-4">
                                            <label class="form-label" for="form3Example3">Tracking URL:</label>
                                            <input v-model="form.tracking_url" type="text" id="form3Example3"
                                                class="form-control form-control-md" disabled />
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
            <restore-modal :restoreId="restoreId" @restore="restore(restoreId)" @onClose="cancel()"></restore-modal>
            <app-footer></app-footer>
        </div>
    </section>
</template>

<script>
import axios from 'axios';
import Form from 'vform';
import Navigation from '../../components/Navigation.vue';
import NavSideBar from '../../components/NavSideBar.vue';
import PaginationNav from '../../components/PaginationNav.vue';
import AppFooter from '../../components/Footer.vue';
import CarriersDelete from './CarriersDelete.vue';
import CarriersSearch from './CarriersSearch.vue';
import RestoreModal from '../../components/RestoreModal.vue';
import { HasError, AlertError } from 'vform/src/components/bootstrap5'
import { useCookies } from "vue3-cookies";
const { cookies } = useCookies();

export default {
    data() {
        return {
            form: new Form({
                id: '',
                name: '',
                min_charge: 0,
                tracking_url: '',
            }),
            dataObject: [],
            paginationData: {},
            paginationUrl: '',
            searchQuery: {
                name: '',
                deleted: 1,
            },
            restoreId: '',
            selectedCarrier: {},
        };
    },
    components: {
        Navigation,
        NavSideBar,
        PaginationNav,
        AppFooter,
        CarriersSearch,
        CarriersDelete,
        RestoreModal,
        HasError,
        AlertError,
    },
    computed: {},

    async mounted() {
        window.scroll(0, 0);
        this.paginationUrl = this.$store.getters['getAppApiUrl'] + '/carriers';
        this.reloadCarrierList();
    },
    methods: {

        keyValidation() {
            return (event.charCode != 8 && event.charCode == 0 || (event.charCode == 46 || (event.charCode >= 48 && event.charCode <= 57)))
        },
        async reloadCarrierList() {
            try {
                this.gIndicator('start');
                let payload = { url: this.getPaginationURL(this.paginationUrl, this.searchQuery) };
                const res = await this.carrierList(payload);
                this.dataObject = res.data.data;
                this.paginationData = res.data;
                if(this.paginationData.data.length <= 0 && this.paginationData.total != 0){
                    this.paginationUrl.href = this.paginationData.last_page_url + "&deleted=1";
                    this.reloadCarrierList();
                }
            } catch (error) {
                console.log('Error', error);
            } finally {
                this.gIndicator('stop');
            }
        },
        async carrierList(payload) {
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
                        console.log('Error in Carrier List Api Call', e);
                    })
            } catch (error) {
                console.log('Error', error);
            }
        },
        async showCarrier(id) {
            try {
                this.gIndicator('start');
                return await axios.get(
                    this.$store.getters['getAppApiUrl'] + '/carriers/' + id,
                    {
                        headers: {
                            'Authorization': 'bearer' + cookies.get('access_token')
                        }
                    }).then((res) => {
                        for (var key in this.form) {
                            if (res.data.Carrier[key]) {
                                this.form[key] = res.data.Carrier[key];
                            }
                        }
                        return res;
                    }).catch(e => {
                        console.log('Error in getiing Carrier details', e);
                    })
            } catch (error) {
                console.log('Error in show getting carriers details', error);
            } finally {
                this.gIndicator('stop');
            }
        },

        goToPage(url) {
            if (url) {
                this.paginationUrl = url;
                this.reloadCarrierList();
            }
        },

        openModal(id) {
            this.showCarrier(id);
            $('#viewCarrierModal').modal('show');
        },

        async search(searchQuery) {
            this.searchQuery.name = searchQuery.name;
            if (searchQuery && typeof (this.paginationUrl) === 'object') {
                this.paginationUrl.search = '';
            }
            await this.reloadCarrierList();
        },

        async resetSearch() {
            this.searchQuery.name = '';
            if (typeof (this.paginationUrl) === 'object') {
                this.paginationUrl.search = '';
            }
            await this.reloadCarrierList();
        },

        async restore(id) {
            try {
                this.gIndicator('start');
                // axios api call
                return await axios.patch(
                    this.$store.getters['getAppApiUrl'] + '/carrier-restore/' + id,
                    this.restoreId,
                    {
                        headers: {
                            'Authorization': 'Bearer' + cookies.get('access_token')
                        }
                    }
                ).then(res => {
                    window.scroll(0, 0);
                    this.reloadCarrierList();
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