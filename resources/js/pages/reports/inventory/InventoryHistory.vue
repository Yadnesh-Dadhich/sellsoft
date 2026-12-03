<template>
    <section class="main-wrapper">
        <nav-side-bar></nav-side-bar>
        <div class="main-wrapper__container">
            <Navigation component-name="Inventory History" route="/reports/inventory-history"></Navigation>
            <div class="main-wrapper__aside">
                <div class="table-wrapp card">
                    <div class="card-ttl">
                        <h5>Inventory History</h5>
                        <div class="dotsDD dropdown">
                            <a class="nav-link dropdown-toggle btn-icon no-arrow" href="#exampleInputEmail1" role="button" data-bs-toggle="dropdown" aria-expanded="false"> 
                                <i class="bi bi-three-dots-vertical"></i>
                            </a> 
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <a v-if="can('Inventory History')" href="#" class="dropdown-item" @click="exportToExcel">
                                        <i class="bi bi-file-earmark-arrow-up"></i> Export
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="table-wrapp__inner">
                        <div class="tbl-top">
                            <div class="tbl-top__search">
                                <inventory-history-search @onSearchFormSubmit="search" @onSearchFormReset="resetSearch"></inventory-history-search>
                            </div>
                        </div>
                        <pagination-nav :pagination-data="paginationData" @paginate="goToPage"></pagination-nav>
                        <div id="ErrorExport" style="display: none" class="alert alert-danger">
                            <strong>Error! </strong>Record Export Unsuccessful
                        </div>
                        <div id="SuccessExport" style="display: none" class="alert alert-success">
                            <strong>Success! </strong>Records Successfully Exported.
                        </div>
                        <table id="tbl-inventory" class="table table-striped table-bordered" cellspacing="0" width="100%">
                            <colgroup>
                                <col style="width: 5%">
                                <col style="width: 10%">
                                <col style="width: 10%">
                                <col style="width: 3%">
                                <col style="width: 3%">
                                <col style="width: 4%">
                                <col style="width: 4%">
                                <col style="width: 10%">
                                <col style="width: 10%">
                                <col style="width: 15%">
                                <col style="width: 10%">
                            </colgroup>
                            <thead>
                                <tr>
                                    <th scope="col">Sr.No</th>
                                    <th scope="col">Product Name</th>
                                    <th scope="col">Location Name</th>
                                    <th scope="col">Order Qty</th>
                                    <th scope="col">Location Qty</th>
                                    <th scope="col">Total Qty</th>
                                    <th scope="col">Price</th>
                                    <th scope="col">Added By</th>
                                    <th scope="col">Source</th>
                                    <th scope="col">Notes</th>
                                    <th scope="col">Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(item, index) in dataObject" v-bind:key="index"
                                    :style="[item.withdraw_status ? { 'background-color': '#ffcccc' } : {}]">
                                    <td>{{ paginationData.from + index }}</td>
                                    <td>{{ item.item_name }}</td>
                                    <td>{{ item.location_code }}</td>
                                    <td>{{ item.order_qty }}</td>
                                    <td>{{ item.location_qty }}</td>
                                    <td>{{ item.total_qty }}</td>
                                    <td>{{ item.unitcost }}</td>
                                    <td>{{ item.user_name }}</td>
                                    <td>
                                        <h6 v-if="item.record_source == 'so'">Sales Order</h6>
                                        <h6 v-if="item.record_source == 'po'">Purchase Order</h6>
                                        <h6 v-if="item.record_source == 'item_master'">Products</h6>
                                        <h6 v-if="item.record_source == 'stock_location'">Locations</h6>
                                    </td>
                                    <td>{{ item.notes }}</td>
                                    <td>{{ item.addedondate }}</td>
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
import { mapActions } from 'vuex';
import { mapGetters } from 'vuex';
import { mapMutations } from 'vuex';
import Navigation from '../../../components/Navigation.vue';
import PaginationNav from '../../../components/PaginationNav.vue';
import AppFooter from '../../../components/Footer.vue';
import InventoryHistorySearch from './InventoryHistorySearch.vue';
import { useCookies } from "vue3-cookies";
import NavSideBar from '../../../components/NavSideBar.vue';
const { cookies } = useCookies();

export default {
    data() {
        return {
            dataObject: [],
            paginationData: {},
            paginationUrl: '',
            searchQuery: {
                record_source: '',
                item_name: '',
                location_code: '',
                unitcost: '',
                user_name: '',
                addedondate: '',
            },
            appUrl: process.env.MIX_APP_URL,
        };
    },
    components: {
        Navigation,
        PaginationNav,
        AppFooter,
        InventoryHistorySearch,
        NavSideBar,
    },
    computed: {},

    async mounted() {
        window.scroll(0, 0);
        this.paginationUrl = this.$store.getters['getAppApiUrl'] + '/inventory-history';
        this.reloadTransactionList();
    },
    methods: {
        ...mapActions({
            inventoryHistoryList: 'inventoryHistory/inventoryHistoryList',
        }),
        ...mapMutations({}),
        ...mapGetters({}),

        prevPage() {
            this.$router.back();
        },

        async reloadTransactionList() {
            try {
                this.gIndicator('start');
                let payload = { url: this.getPaginationURL(this.paginationUrl, this.searchQuery) };
                const res = await this.inventoryHistoryList(payload);
                this.dataObject = res.data.data;
                this.paginationData = res.data;
            } catch (error) {
                console.log('Error', error);
            } finally {
                this.gIndicator('stop');
            }
        },

        goToPage(url) {
            if (url) {
                this.paginationUrl = url;
                this.reloadTransactionList();
            }
        },

        async search(searchQuery) {
            this.searchQuery.record_source = searchQuery.record_source;
            this.searchQuery.item_name = searchQuery.item_name;
            this.searchQuery.location_code = searchQuery.location_code;
            this.searchQuery.unitcost = searchQuery.unitcost;
            this.searchQuery.user_name = searchQuery.user_name;
            this.searchQuery.addedondate = searchQuery.addedondate;
            if (searchQuery && typeof (this.paginationUrl) === 'object') {
                this.paginationUrl.search = '';
            }
            await this.reloadTransactionList();
        },

        async resetSearch() {
            this.searchQuery.record_source = '';
            this.searchQuery.item_name = '';
            this.searchQuery.location_code = '';
            this.searchQuery.unitcost = '';
            this.searchQuery.user_name = '';
            this.searchQuery.addedondate = '';
            if (typeof (this.paginationUrl) === 'object') {
                this.paginationUrl.search = '';
            }
            await this.reloadTransactionList();
        },

        async exportToExcel() {
            try {
                this.gIndicator('start');
                let fileName = 'InventoryHistoryExport.xlsx';
                let formData = new FormData();
                if (this.searchQuery.hasOwnProperty('record_source')) {
                    formData.append('record_source', this.searchQuery.record_source);
                }
                if (this.searchQuery.hasOwnProperty('item_name')) {
                    formData.append('item_name', this.searchQuery.item_name);
                }
                if (this.searchQuery.hasOwnProperty('location_code')) {
                    formData.append('location_code', this.searchQuery.location_code);
                }
                if (this.searchQuery.hasOwnProperty('unitcost')) {
                    formData.append('unitcost', this.searchQuery.unitcost);
                }
                if (this.searchQuery.hasOwnProperty('user_name')) {
                    formData.append('user_name', this.searchQuery.user_name);
                }
                if (this.searchQuery.hasOwnProperty('addedondate')) {
                    formData.append('addedondate', this.searchQuery.addedondate);
                }

                await axios.post(
                    this.$store.getters['getAppApiUrl'] + '/inventory-history/report-export', formData,
                    {
                        headers: {
                            'Authorization': 'Bearer ' + cookies.get('access_token')
                        }
                    },
                    {
                        responseType: 'blob'
                    }
                ).then(res => {
                    if(res.data){
                        const link = document.createElement('a');
                        link.href = process.env.MIX_ASSET_URL + '/storage/export_excel/' + fileName;
                        link.setAttribute('download', fileName);
                        document.body.appendChild(link);
                        link.click();
                        $('#SuccessExport').show();
                        setTimeout(function () {
                            $('#SuccessExport').hide();
                        }, 4000);
                    }else{
                        $('#ErrorExport').show();
                        setTimeout(function () {
                            $('#ErrorExport').hide();
                        }, 4000);
                    }
                }).catch(e => {
                    console.log('Error Message', e);
                });
            } catch (error) {
                console.log('Error', error);
            } finally {
                this.gIndicator('stop');
            }
        },
    },
};
</script>