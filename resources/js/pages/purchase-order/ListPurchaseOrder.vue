<template>
    <section class="main-wrapper">
        <nav-side-bar></nav-side-bar>
        <div class="main-wrapper__container">
            <Navigation component-name="Purchase Orders" :route="$route.fullPath"></Navigation>
            <div class="main-wrapper__aside">
                <div class="table-wrapp card">
                    <div class="card-ttl">
                        <h5>Purchase Orders</h5>
                        <div class="dotsDD dropdown">
                            <a class="nav-link dropdown-toggle btn-icon no-arrow" href="#exampleInputEmail1" role="button" data-bs-toggle="dropdown" aria-expanded="false"> 
                                <i class="bi bi-three-dots-vertical"></i>
                            </a> 
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <router-link v-if="can('PurchaseOrder Add')" to="/purchaseorder/add" class="dropdown-item">
                                        <i class="bi bi-plus-circle"></i> Add New
                                    </router-link>
                                </li>
                                <li>
                                    <a href="#" class="dropdown-item">
                                        <i class="bi bi-file-earmark-arrow-down"></i> Import
                                    </a>
                                </li>
                                <li>
                                    <a href="#" class="dropdown-item">
                                        <i class="bi bi-file-earmark-arrow-up"></i> Export
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="table-wrapp__inner">
                        <div class="tbl-top">
                            <div class="tbl-top__search">
                                <i class="bi bi-search"></i>
                                <search-modal @search="search" @resetSearch="resetPurchaseOrderList"></search-modal>
                            </div>
                        </div>
                        <pagination-nav :pagination-data="paginationData" @paginate="goToPage"></pagination-nav>
                        <div id="ErrorMessage" style="display: none" class="alert alert-danger">
                            <strong>Error! </strong>Something Went Wrong...
                        </div>
                        <div id="SuccessMessage" style="display: none" class="alert alert-success">
                            <strong>Success! </strong>Record Successfully deleted.
                        </div>
                        <table id="tbl-purchaseOrders" class="table table-striped table-bordered" cellspacing="0" width="100%">
                            <colgroup>
                                <col style="width: 10%">
                                <col style="width: 20%">
                                <col style="width: 20%">
                                <col style="width: 20%">
                                <col style="width: 10%">
                            </colgroup>
                            <thead>
                                <tr>
                                    <th scope="col">Sr.No</th>
                                    <th scope="col">Customer Name</th>
                                    <th scope="col">Purchase Order Id</th>
                                    <th scope="col">Total</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(item, index) in dataObject" v-bind:key="index">
                                    <td>{{ paginationData.from + index }}</td>
                                    <td>{{ item.first_name ? item.first_name: '' }} &nbsp; {{ item.last_name ? item.last_name : '' }}</td>
                                    <td>{{ item.id }}</td>
                                    <td>{{ item.grand_total }}</td>
                                    <td>
                                        <router-link
                                            :to="'/purchaseorder/view/' + item.id + '?page=' + encodedPageUrl"
                                            v-if="can('PurchaseOrder')" class="btn-view">
                                            <i class="bi bi-eye"></i>
                                        </router-link>
                                        &nbsp;&nbsp;
                                        <router-link :to="'/purchaseorder/edit/' + item.id + '?page=' + encodedPageUrl"
                                            v-if="can('PurchaseOrder Edit')" class="btn-edit">
                                            <i class="bi bi-pencil"></i>
                                        </router-link>
                                        &nbsp;&nbsp;
                                        <router-link
                                            :to="'/order-history/purchase-order/' + item.id + '?page=' + encodedPageUrl"
                                            v-if="can('Order History')" class="btn-view">
                                            <i class="bi bi-clock"></i>
                                        </router-link>
                                        &nbsp;&nbsp;
                                        <button type="button" v-if="can('PurchaseOrder Delete')" @click="openDeletePopup(index, item.id)"
                                            data-bs-toggle="modal" data-bs-target="#deleteItemModal"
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
            <!-- Delete Modal -->
            <div class="modal fade" id="deleteItemModal" tabindex="-1" aria-labelledby="deleteItemModalLabel"
                aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="deleteItemModal">Delete Purchase Order</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <h6>Are you sure you want to delete purchase order {{ index + 1 }}?</h6>
                            <div class="text-center text-sm-start mt-4 pt-2">
                                <button type="submit" class="btn btn-danger btn-sm" data-bs-dismiss="modal"
                                    aria-label="Close" style="padding-left: 2.5rem; padding-right: 2.5rem;">No</button>

                                <button type="submit" class="btn btn-primary btn-sm" @click="deleteItem(itemId)"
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
import SearchModal from './SearchPurchaseOrder.vue';
import PaginationNav from '../../components/PaginationNav.vue';
import { mapActions } from 'vuex';
import { mapGetters } from 'vuex';
import { mapMutations } from 'vuex';
import { mapState } from 'vuex';

import 'v-calendar/dist/style.css';
import { useCookies } from "vue3-cookies";
const { cookies } = useCookies();
export default {
    props: [],
    data() {
        return {
            dataObject: [],
            searchParams: {
                customerName: '',
                purchaseOrderId: '',
            },
            paginationUrl: '',
            index: '',
            itemId: '',
            paginationData: {},
            pageUrl: '',
            encodedPageUrl: '',
            appUrl: process.env.MIX_APP_URL,
        }
    },
    components: {
        Navigation,
        NavSideBar,
        AppFooter,
        SearchModal,
        PaginationNav,
    },
    computed: {},
    watch: {},
    beforeMount() {
        if (this.$route.query.page) {
            this.pageUrl = atob(this.$route.query.page);
            history.pushState({}, null, this.appUrl + this.$route.path + '#');
        }
    },
    mounted() {
        window.scroll(0, 0);
        this.getPurchaseOrderList();
    },
    methods: {

        async getPurchaseOrderList(edit) {
            if(edit){
                this.pageUrl = atob(this.encodedPageUrl);
            }
            this.gIndicator('start');
            try {
                // axios api call
                await axios({
                    method: 'GET',
                    url: this.pageUrl == '' ? this.getPaginationUrlAndQueryParams() : this.pageUrl,
                    headers: {
                        'Authorization': 'Bearer ' + cookies.get('access_token')
                    }
                }).then((res) => {
                    this.dataObject = res.data.data;
                    this.paginationData = res.data;
                    if(this.paginationData.data.length <= 0 && this.paginationData.total != 0){
                        this.pageUrl = this.paginationData.last_page_url;
                        this.getPurchaseOrderList();
                    }
                    this.gIndicator('stop');
                }).catch(e => {
                    console.log('getLocationsFromServer error', e);
                });
            } catch (error) {
                console.log('Error in get purchase order api call', error);
            } finally {
                this.gIndicator('stop');
                this.encodedPageUrl = btoa(this.pageUrl);
                this.pageUrl = ''
            }
        },
        goToPage(url) {
            if (url) {
                this.paginationUrl = url;
                this.getPurchaseOrderList();
            }
        },

        getPaginationUrl() {
            let returnValue = '';
            if (this.paginationUrl === '') {
                let url = this.$store.getters['getAppApiUrl'];
                returnValue = new URL(url + '/purchase-order-list');
            } else {
                returnValue = this.paginationUrl
            }
            return returnValue;
        },
        getPaginationUrlAndQueryParams() {
            let queryParams = null;
            if (this.searchParams.hasOwnProperty('customerName')) {
                this.paginationUrl = this.getPaginationUrl();
                queryParams = new URLSearchParams(this.searchParams);
                if (this.paginationUrl.search.includes("?")) {
                    return this.pageUrl = this.getPaginationUrl() + '&' + queryParams.toString();
                } else {
                    return this.pageUrl = this.getPaginationUrl() + '?' + queryParams.toString();
                }
            } else {
                return this.pageUrl = this.getPaginationUrl();
            }
        },

        search(searchParams) {
            this.paginationUrl = '';
            this.searchParams.customerName = searchParams.customerName;
            this.searchParams.purchaseOrderId = searchParams.purchaseOrderId;
            this.getPurchaseOrderList();
        },

        resetPurchaseOrderList(searchParams) {
            this.paginationUrl = '';
            this.searchParams.customerName = '';
            this.searchParams.purchaseOrderId = '';
            this.getPurchaseOrderList();
        },
        openDeletePopup(index, id) {
            this.index = index;
            this.itemId = id;
        },
        async deleteItem(id) {
            try {
                await axios({
                    method: 'Delete',
                    url: this.$store.getters['getAppApiUrl'] + '/purchase-orders/' + id,
                    headers: {
                        'Authorization': 'Bearer ' + cookies.get('access_token')
                    }
                }).then((res) => {
                    this.getPurchaseOrderList(true);
                    this.paginationData = res.data;
                    $('#SuccessMessage').show();
                    window.scroll({
                        top: 100,
                        left: 100,
                        behavior: "smooth",
                    });
                    setTimeout(function () {
                        $('#SuccessMessage').hide();
                    }, 4000);
                    this.gIndicator('stop');
                }).catch(e => {
                    $('#ErrorMessage').show();
                    window.scroll({
                        top: 100,
                        left: 100,
                        behavior: "smooth",
                    });
                    setTimeout(function () {
                        $('#ErrorMessage').hide();
                    }, 4000);
                    console.log('getLocationsFromServer error', e);
                });
            } catch (error) {
                console.log('Error When Deleting the Item');
            }
        }
    },
};
</script>