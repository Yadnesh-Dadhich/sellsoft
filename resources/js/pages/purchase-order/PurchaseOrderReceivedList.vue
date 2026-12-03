<template>
    <section class="main-wrapper">
        <nav-side-bar></nav-side-bar>
        <div class="main-wrapper__container">
            <Navigation component-name="Receiving Purchase Orders List" :route="$route.fullPath"></Navigation>
            <div class="main-wrapper__aside">
                <div class="table-wrapp card">
                    <div class="card-ttl">
                        <h5>Receiving Purchase Orders List</h5>
                    </div>
                    <div class="table-wrapp__inner">
                        <div class="tbl-top">
                            <div class="tbl-top__search">
                                <i class="bi bi-search"></i>
                                <search-modal @search="search" @resetSearch="resetPurchaseOrderList"></search-modal>
                            </div>
                        </div>
                        <pagination-nav :pagination-data="paginationData" @paginate="goToPage"></pagination-nav>
                        <table id="tbl-purchaseOrdersReceived" class="table table-striped table-bordered" cellspacing="0" width="100%">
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
                                            :to="'/purchaseorder/receive/' + item.id + '?page=' + encodedPageUrl"
                                            v-if="can('PurchaseOrder Receive')" class="btn-view">
                                            <i class="bi bi-eye"></i>
                                        </router-link>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        <pagination-nav :pagination-data="paginationData" @paginate="goToPage"></pagination-nav>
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

        async getPurchaseOrderList() {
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
                returnValue = new URL(url + '/purchase-orders/receive');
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

    },
};
</script>