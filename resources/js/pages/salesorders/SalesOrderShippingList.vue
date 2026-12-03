<template>
    <section class="main-wrapper">
        <nav-side-bar></nav-side-bar>
        <div class="main-wrapper__container">
            <Navigation component-name="Shipping Sales Orders List" :route="$route.fullPath"></Navigation>
            <div class="main-wrapper__aside">
                <div class="table-wrapp card">
                    <div class="card-ttl">
                        <h5>Shipping Sales Orders List</h5>
                        <div class="dotsDD dropdown">
                            <a class="nav-link dropdown-toggle btn-icon no-arrow" href="#exampleInputEmail1" role="button" data-bs-toggle="dropdown" aria-expanded="false"> 
                                <i class="bi bi-three-dots-vertical"></i>
                            </a> 
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <router-link to="" v-if="can('Sales Order Shipping')" @click="getShipOrdersPage()" class="dropdown-item">Ship</router-link>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="table-wrapp__inner">
                        <div class="tbl-top">
                            <div class="tbl-top__search">
                                <i class="bi bi-search"></i>
                                <customer-search @search="search" @resetSearch="resetSalesOrderList"></customer-search>
                            </div>
                        </div>
                        <pagination-nav :pagination-data="paginationData" @paginate="goToPage"></pagination-nav>
                        <table id="tbl-shippingTable" class="table table-striped table-bordered" cellspacing="0" width="100%">
                            <colgroup>
                                <col style="width: 5%;">
                                <col style="width: 10%">
                                <col style="width: 20%">
                                <col style="width: 20%">
                                <col style="width: 20%">
                                <col style="width: 20%">
                                <col style="width: 5%">
                            </colgroup>
                            <thead>
                                <tr>
                                    <th>
                                        <input type="checkbox" @click="checkAllId()">
                                    </th>
                                    <th scope="col">Sr.No</th>
                                    <th scope="col">Customer Name</th>
                                    <th scope="col">Customer Email</th>
                                    <th scope="col">Sales Order Id</th>
                                    <th scope="col">Total</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(item, index) in dataObject" v-bind:key="index">
                                    <td><input type="checkbox" v-bind:value="item.id" v-model="checkedIds"></td>
                                    <td>{{ paginationData.from + index }}</td>
                                    <td>{{ item.first_name ? item.first_name: '' }} &nbsp; {{ item.last_name ? item.last_name : '' }}</td>
                                    <td>{{ item.email }}</td>
                                    <td>{{ item.id }}</td>
                                    <td>{{ item.grand_total }}</td>
                                    <td>
                                        <router-link
                                            :to="'/salesorders/shipping/' + item.id + '?page=' + encodedPageUrl"
                                            v-if="can('Sales Order List')" class="btn-view">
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
import CustomerSearch from './CustomerSearch.vue';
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
                salesOrderId: '',
            },
            checkall: false,
            checkedIds: [],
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
        CustomerSearch,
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
        this.getSalesOrderList();
    },
    methods: {

        checkAllId() {
            this.checkall = !this.checkall;
            if (this.checkall) {
                for (var i = 0; i < this.dataObject.length; i++) {
                    if (!this.checkedIds.includes(this.dataObject[i].id)) {
                        this.checkedIds.push(this.dataObject[i].id);
                    }
                }
            }
            else if (!this.checkall) {
                this.checkedIds = [];
            }
        },
        getShipOrdersPage() {
            if (this.checkedIds.length) {
                this.$store.commit('salesOrders/setShipOrders', this.checkedIds);
                this.$router.push({
                    name: 'shippingPage',
                });
            } else {
                alert("Please select some sales orders to continue");
            }
        },
        async getSalesOrderList() {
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
                console.log('Error in get sales order api call', error);
            } finally {
                this.gIndicator('stop');
                this.encodedPageUrl = btoa(this.pageUrl);
                this.pageUrl = ''
            }
        },
        goToPage(url) {
            if (url) {
                this.paginationUrl = url;
                this.getSalesOrderList();
            }
        },

        getPaginationUrl() {
            let returnValue = '';
            if (this.paginationUrl === '') {
                let url = this.$store.getters['getAppApiUrl'];
                returnValue = new URL(url + '/sales-orders/shipping');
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
            this.searchParams.salesOrderId = searchParams.salesOrderId;
            this.getSalesOrderList();
        },

        resetSalesOrderList(searchParams) {
            this.paginationUrl = '';
            this.searchParams.customerName = '';
            this.searchParams.salesOrderId = '';
            this.getSalesOrderList();
        },
    },
};
</script>