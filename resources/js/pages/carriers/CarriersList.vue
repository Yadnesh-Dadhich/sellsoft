<template>
    <section class="main-wrapper">
        <nav-side-bar></nav-side-bar>
        <div class="main-wrapper__container">
            <Navigation component-name="Carriers" :route="$route.fullPath"></Navigation>
            <div class="main-wrapper__aside">
                <div class="table-wrapp card">
                    <div class="card-ttl">
                        <h5>Carriers</h5>
                        <div class="dotsDD dropdown">
                            <a class="nav-link dropdown-toggle btn-icon no-arrow" href="#exampleInputEmail1" role="button" data-bs-toggle="dropdown" aria-expanded="false"> 
                                <i class="bi bi-three-dots-vertical"></i>
                            </a> 
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <router-link v-if="can('Carrier Add')" to="" class="dropdown-item" @click="openModal('Add')">
                                        <i class="bi bi-plus-circle"></i> Add New
                                    </router-link>
                                </li>
                                <li>
                                    <router-link v-if="can('Deleted Carrier')" :to="{ name:'deletedCarriers' }" class="dropdown-item">
                                        <i class="bi bi-trash"></i> Deleted Carriers
                                    </router-link>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="table-wrapp__inner">
                        <div class="tbl-top">
                            <div class="tbl-top__search">
                                <i class="bi bi-search"></i>
                                <carriers-search @onSearchFormSubmit="search" @onSearchFormReset="resetSearch"></carriers-search>
                            </div>
                        </div>
                        <pagination-nav :pagination-data="paginationData" @paginate="goToPage"></pagination-nav>
                        <div id="SuccessMessageAdd" style="display: none" class="alert alert-success">
                            <strong>Success! </strong>Carrier Successfully Created.
                        </div>
                        <div id="SuccessMessage" style="display: none" class="alert alert-success">
                            <strong>Success! </strong>Record Successfully deleted.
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
                                        <button type="button" v-if="can('Carrier')" class="btn-view" @click="openModal('View', item.id)">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                        <button type="button" v-if="can('Carrier Edit')" class="btn-edit" @click="openModal('Edit', item.id)">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button type="button" v-if="can('Carrier Delete')" @click="openDeletePopup(item)"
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

            <!-- Add Carrier modal -->
            <div class="modal fade" data-bs-keyboard="false" data-bs-backdrop="static" id="addCarrierModal" tabindex="-1"
                aria-labelledby="addCarrierModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="addCarrierModalLabel">Add Carrier</h5>
                            <button type="button" @click="form.reset(), form.errors.clear()" class="btn-close"
                                data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row d-flex justify-content-left align-items-left h-100">
                                <Alert-error :form="form"><strong>Error! </strong>Something went wrong...</Alert-error>
                                <div class="row mb-3">
                                    <form @submit.prevent="addNew()">
                                        <div class="form-outline mb-4 required">
                                            <label class="form-label" for="form3Example3">Name:</label>
                                            <input autocomplete="off" ref="name" v-model.trim="form.name" type="text"
                                                id="form3Example3" class="form-control form-control-md"
                                                placeholder="Enter Name" />
                                            <HasError :form="form" field="name" />
                                        </div>
                                        <div class="form-outline mb-4">
                                            <label class="form-label" for="form3Example3">Minimum Charge:</label>
                                            <input autocomplete="off" ref="min_charge" v-model.trim="form.min_charge"
                                                type="text" id="form3Example3" class="form-control form-control-md"
                                                placeholder="Enter Cost" :onkeypress="keyValidation" />
                                            <HasError :form="form" field="min_charge" />
                                        </div>
                                        <div class="form-outline mb-4">
                                            <label class="form-label" for="form3Example3">Tracking URL:</label>
                                            <input autocomplete="off" ref="name" v-model.trim="form.tracking_url"
                                                type="text" id="form3Example3" class="form-control form-control-md"
                                                placeholder="Enter URL" />
                                            <HasError :form="form" field="tracking_url" />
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

            <!-- Edit Carrier Modal -->
            <div class="modal fade" data-bs-keyboard="false" data-bs-backdrop="static" id="editCarrierModal" tabindex="-1"
                aria-labelledby="editCarrierModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="editCarrierModalLabel">Edit Carrier</h5>
                            <button type="button" @click="form.reset(), form.errors.clear()" class="btn-close"
                                data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row d-flex justify-content-left align-items-left h-100">
                                <div id="SuccessMessageEdit" style="display: none" class="alert alert-success">
                                    <strong>Success! </strong>Carrier Successfully Updated.
                                </div>
                                <Alert-error :form="form"><strong>Error! </strong>Something went wrong...</Alert-error>
                                <div class="row mb-3">
                                    <form @submit.prevent="updateCarrier()">
                                        <div class="form-outline mb-4 required">
                                            <label class="form-label" for="form3Example3">Name:</label>
                                            <input autocomplete="off" ref="name" v-model="form.name" type="text"
                                                id="form3Example3" class="form-control form-control-md"
                                                placeholder="Enter Name" />
                                            <HasError :form="form" field="name" />
                                        </div>
                                        <div class="form-outline mb-4">
                                            <label class="form-label" for="form3Example3">Minimum Charge:</label>
                                            <input autocomplete="off" ref="min_charge" v-model.trim="form.min_charge"
                                                type="text" id="form3Example3" class="form-control form-control-md"
                                                placeholder="Enter Cost" :onkeypress="keyValidation" />
                                            <HasError :form="form" field="min_charge" />
                                        </div>
                                        <div class="form-outline mb-4">
                                            <label class="form-label" for="form3Example3">Tracking URL:</label>
                                            <input autocomplete="off" ref="name" v-model.trim="form.tracking_url"
                                                type="text" id="form3Example3" class="form-control form-control-md"
                                                placeholder="Enter URL" />
                                            <HasError :form="form" field="tracking_url" />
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

            <!-- Delete Modal -->
            <carriers-delete :selected-carrier="selectedCarrier" @onClose="cancelDelete"
                @onCarrierDelete="deleteCarrier"></carriers-delete>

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
            },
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
                    this.paginationUrl.href = this.paginationData.last_page_url;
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
        async updateCarrier() {
            try {
                this.gIndicator('start');
                return await this.form.patch(
                    this.$store.getters['getAppApiUrl'] + '/carriers/edit/' + this.form.id,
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
                        console.log('Error in update carriers api call', e);
                    })
            } catch (error) {
                console.log('Error in update carriers api call', error);
            } finally {
                this.gIndicator('stop');
                this.reloadCarrierList();
            }
        },

        goToPage(url) {
            if (url) {
                this.paginationUrl = url;
                this.reloadCarrierList();
            }
        },

        openModal(modalName, id) {
            if (modalName == 'Add') {
                this.form.reset();
                $('#addCarrierModal').modal('show');
            }
            if (modalName == 'View') {
                this.showCarrier(id);
                $('#viewCarrierModal').modal('show');
            }
            if (modalName == 'Edit') {
                this.showCarrier(id);
                $('#editCarrierModal').modal('show');
            }
        },
        openDeletePopup(selectedCarrier) {
            this.selectedCarrier = selectedCarrier;
            $('#deleteCarrierModal').modal('show');
        },

        cancelDelete(selectedCarrier) {
            this.selectedCarrier = selectedCarrier;
        },

        async addNew() {
            try {
                this.gIndicator('start');
                await this.form.post(
                    this.$store.getters['getAppApiUrl'] + '/carriers/add', {
                    headers: {
                        'Authorization': 'Bearer' + cookies.get('access_token')
                    }
                }).then((res) => {
                    $('#addCarrierModal').modal('hide');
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
                    console.log('Error in Storing Carrier', e);
                })
            } catch (error) {
                console.log('Error in Adding New Carrier', error);
            } finally {
                this.gIndicator('stop');
                this.reloadCarrierList();
            }
        },

        async deleteCarrier(selectedCarrier) {
            try {
                this.gIndicator('start');
                return await axios.delete(
                    this.$store.getters['getAppApiUrl'] + '/carriers/delete/' + selectedCarrier.id,
                    {
                        headers: {
                            'Authorization': 'Bearer' + cookies.get('access_token')
                        }
                    }).then((res) => {
                        this.reloadCarrierList();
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
                $('#deleteCarrierModal').modal('hide');
            }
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
    },
};
</script>