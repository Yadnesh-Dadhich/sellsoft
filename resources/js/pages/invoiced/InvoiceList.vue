<template>
    <section class="main-wrapper">
        <nav-side-bar></nav-side-bar>
        <div class="main-wrapper__container">
            <Navigation component-name="Invoice List" :route="$route.fullPath"></Navigation>
            <div class="main-wrapper__aside">
                <div class="table-wrapp card">
                    <div class="card-ttl">
                        <h5>Invoice List</h5>
                    </div>
                    <div class="table-wrapp__inner">
                        <div class="tbl-top">
                            <div class="tbl-top__search">
                                <i class="bi bi-search"></i>
                                <invoice-search @search="search" @resetSearch="resetSalesOrderList"></invoice-search>
                            </div>
                        </div>
                        <pagination-nav :pagination-data="paginationData" @paginate="goToPage"></pagination-nav>
                        <table id="tbl-invoiceList" class="table table-striped table-bordered" cellspacing="0" width="100%">
                            <colgroup>
                                <col style="width: 10%">
                                <col style="width: 20%">
                                <col style="width: 20%">
                                <col style="width: 20%">
                                <col style="width: 20%">
                                <col style="width: 10%">
                            </colgroup>
                            <thead>
                                <tr>
                                    <th scope="col">Sr.No</th>
                                    <th scope="col">Customer Name</th>
                                    <th scope="col">Customer Email</th>
                                    <th scope="col">Sales Order Id</th>
                                    <th scope="col">Total</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(item, index) in  dataObject " v-bind:key="index">
                                    <td>{{ paginationData.from + index }}</td>
                                    <td>{{ item.first_name + ' ' + item.last_name }}</td>
                                    <td>{{ item.email }}</td>
                                    <td>{{ item.id }}</td>
                                    <td>{{ item.grand_total }}</td>
                                    <td>
                                        <a class="text-dark"
                                            :href="$store.getters['getAppApiUrl'] + '/invoice-download/' + item.id">
                                            <i class="bi bi-download"></i>
                                        </a>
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
import InvoiceSearch from './InvoiceSearch.vue';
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
                salesOrderId: '',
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
        InvoiceSearch,
        PaginationNav,
    },
    computed: {
        ...mapState({
        })
    },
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

        ...mapActions({
        }),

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
        // async downloadPdf() {
        //     this.gIndicator('start');
        //     try {
        //         // axios api call
        //         await axios({
        //             method: 'GET',
        //             url: this.$store.getters['getAppApiUrl'] + '/invoice-download',
        //             headers: {
        //                 'Authorization': 'Bearer ' + cookies.get('access_token')
        //             }
        //         }).then((res) => {
        //             this.gIndicator('stop');
        //         }).catch(e => {
        //             console.log('getLocationsFromServer error', e);
        //         });
        //     } catch (error) {
        //         console.log('Error in get sales order api call', error);
        //     } finally {
        //         this.gIndicator('stop');
        //     }
        // },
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
                returnValue = new URL(url + '/invoice-list');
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