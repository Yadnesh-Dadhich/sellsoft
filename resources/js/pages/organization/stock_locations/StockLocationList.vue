<template>
    <section class="main-wrapper">
        <nav-side-bar></nav-side-bar>
        <div class="main-wrapper__container">
            <Navigation component-name="Stock Location" :route="$route.fullPath"></Navigation>
            <div class="main-wrapper__aside">
                <div class="table-wrapp card">
                    <div class="card-ttl">
                        <h5> Stock Location</h5>
                        <div class="dotsDD dropdown">
                            <a class="nav-link dropdown-toggle btn-icon no-arrow" href="#exampleInputEmail1" role="button" data-bs-toggle="dropdown" aria-expanded="false"> 
                                <i class="bi bi-three-dots-vertical"></i>
                            </a> 
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <router-link v-if="can('stock location add')" to="/stock-location/add" class="dropdown-item">
                                        <i class="bi bi-plus-circle"></i> Add New
                                    </router-link>
                                </li>
                                <li>
                                    <a v-if="can('stock location import')" @click="openImportModal" href="#" class="dropdown-item">
                                        <i class="bi bi-file-earmark-arrow-down"></i> Import
                                    </a>
                                </li>
                                <li>
                                    <a v-if="can('stock location export')" href="#" class="dropdown-item" @click="exportToExcel">
                                        <i class="bi bi-file-earmark-arrow-up"></i> Export
                                    </a>
                                </li>
                                <li>
                                    <router-link v-if="can('stock location import')" to='/import-error-log/StockLocation'
                                        class="dropdown-item"><i class="bi bi-list"></i>Import Errors list
                                    </router-link>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="table-wrapp__inner">
                        <div class="tbl-top">
                            <div class="tbl-top__search">
                                <i class="bi bi-search"></i>
                                <stock-location-search @onSearchFormSubmit="search" @onSearchFormReset="resetSearch"></stock-location-search>
                            </div>
                        </div>
                        <pagination-nav :pagination-data="paginationData" @paginate="goToPage"></pagination-nav>
                        <div id="ErrorMessage" style="display: none" class="alert alert-danger">
                            <strong>Error! </strong>Something Went Wrong...
                        </div>
                        <div id="SuccessMessage" style="display: none" class="alert alert-success">
                            <strong>Success! </strong>Record Successfully deleted.
                        </div>
                        <table id="tbl-stockLocations" class="table table-striped table-bordered" cellspacing="0" width="100%">
                            <colgroup>
                                <col style="width: 5%">
                                <col style="width: 30%">
                                <col style="width: 10%">
                                <col style="width: 10%">
                                <col style="width: 10%">
                                <col style="width: 10%">
                                <col style="width: 10%">
                                <col style="width: 10%">
                            </colgroup>
                            <thead>
                                <tr>
                                    <th scope="col">Sr.No</th>
                                    <th scope="col">Address</th>
                                    <th scope="col">Location code</th>
                                    <th scope="col">Stock location</th>
                                    <th scope="col">City</th>
                                    <th scope="col">State</th>
                                    <th scope="col">Country</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(item, index) in dataObject" v-bind:key="index"
                                    :style="[item.withdraw_status ? { 'background-color': '#ffcccc' } : {}]">
                                    <td>{{ paginationData.from + index }}</td>
                                    <td>{{ item.address }}</td>
                                    <td>{{ item.location_code }}</td>
                                    <td>{{ item.stock_location }}</td>
                                    <td>{{ item.city }}</td>
                                    <td>{{ item.state }}</td>
                                    <td>{{ item.country }}</td>
                                    <td>
                                        <router-link
                                            :to="{ name: 'viewStockLocation', params: { id: item.id }, query: { page: encodedUrl } }"
                                            v-if="can('stock location')" class="btn-view">
                                            <i class="bi bi-eye"></i>
                                        </router-link>
                                        &nbsp;&nbsp;
                                        <router-link :to="{ name: 'editStockLocation', params: { id: item.id }, query: { page: encodedUrl } }"
                                            v-if="can('stock location edit')" class="btn-edit">
                                            <i class="bi bi-pencil"></i>
                                        </router-link>
                                        &nbsp;&nbsp;
                                        <button type="button" v-if="can('stock location delete')" @click="openDeletePopup(item)"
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
            <stock-location-delete :selected-stockLocation="selectedStockLocation" @onClose="cancelDelete"
                @onStockLocationDelete="deleteStockLocation"></stock-location-delete>
            <!-- Import Modal -->
            <import-page :import-details="importDetails" @reload="reloadStockLocationList()"></import-page>
            <app-footer></app-footer>
        </div>
    </section>
</template>

<script>
import { mapActions } from 'vuex';
import Navigation from '../../../components/Navigation.vue';
import PaginationNav from '../../../components/PaginationNav.vue';
import ImportPage from '../../../components/ImportPage.vue';
import AppFooter from '../../../components/Footer.vue';
import StockLocationSearch from './StockLocationSearch.vue';
import StockLocationDelete from './StockLocationDelete.vue';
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
                city: '',
                country: '',
                location_code: '',
            },
            selectedStockLocation: {},
            pageUrl: '',
            encodedUrl: '',
            appUrl: process.env.MIX_APP_URL,
            importDetails: {
                moduleName: 'Stock Location',
                url: this.$store.getters['getAppApiUrl'] + '/stock-location/import',
                templateLink: process.env.MIX_ASSET_URL + '/import_templates/stock_location_import_template.xlsx'
            }
        };
    },
    components: {
        Navigation,
        PaginationNav,
        AppFooter,
        StockLocationSearch,
        StockLocationDelete,
        ImportPage,
        NavSideBar,
    },
    computed: {},

    beforeMount() {
        if (this.$route.query.page) {
            this.pageUrl = atob(this.$route.query.page);
            history.pushState({}, null, this.appUrl + this.$route.path + '#');
        }
    },
    async mounted() {
        window.scroll(0, 0);
        this.paginationUrl = this.$store.getters['getAppApiUrl'] + '/stock-location';
        this.reloadStockLocationList();
    },
    methods: {
        ...mapActions({
            stockLocationList: 'stockLocation/stockLocationList',
            stockLocationDelete: 'stockLocation/stockLocationDelete',
        }),

        openImportModal() {
            $('#importsModal').modal('show');
        },
        async reloadStockLocationList(edit) {
            if(edit){
                this.pageUrl = atob(this.encodedUrl);
            }
            try {
                this.gIndicator('start');
                let payload = { url: this.pageUrl == '' ? this.getPaginationURL(this.paginationUrl, this.searchQuery) : this.pageUrl };
                const res = await this.stockLocationList(payload);
                this.dataObject = res.data.data;
                this.paginationData = res.data;
                if(this.paginationData.data.length <= 0 && this.paginationData.total != 0){
                    this.pageUrl = this.paginationData.last_page_url;
                    this.reloadStockLocationList();
                }
                this.pageUrl = res.config.url;
            } catch (error) {
                console.log('Error', error);
            } finally {
                this.gIndicator('stop');
                this.encodedUrl = btoa(this.pageUrl);
                this.pageUrl = '';
            }
        },

        goToPage(url) {
            if (url) {
                this.paginationUrl = url;
                this.reloadStockLocationList();
            }
        },
        openDeletePopup(selectedStockLocation) {
            this.selectedStockLocation = selectedStockLocation;
            $('#deleteStockLocationModal').modal('show');
        },

        async deleteStockLocation(selectedStockLocation) {
            try {
                this.gIndicator('start');
                await this.stockLocationDelete(selectedStockLocation);
                await this.reloadStockLocationList(true);
                $('#SuccessMessage').show();
                window.scroll({
                    top: 100,
                    left: 100,
                    behavior: "smooth",
                });
                setTimeout(function () {
                    $('#SuccessMessage').hide();
                }, 4000);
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
                $('#deleteStockLocationModal').modal('hide');
            }
        },

        cancelDelete(selectedStockLocation) {
            this.selectedStockLocation = selectedStockLocation;
        },

        async search(searchQuery) {
            this.searchQuery.city = searchQuery.city;
            this.searchQuery.country = searchQuery.country;
            this.searchQuery.location_code = searchQuery.location_code;
            if (searchQuery && typeof (this.paginationUrl) === 'object') {
                this.paginationUrl.search = '';
            }
            await this.reloadStockLocationList();
        },

        async resetSearch() {
            this.searchQuery.city = '';
            this.searchQuery.country = '';
            this.searchQuery.location_code = '';
            if (typeof (this.paginationUrl) === 'object') {
                this.paginationUrl.search = '';
            }
            await this.reloadStockLocationList();
        },
        async exportToExcel() {
            try {
                this.gIndicator('start');
                let fileName = 'StockLocationExport.xlsx';
                let formData = new FormData();
                if (this.searchQuery.hasOwnProperty('city')) {
                    formData.append('city', this.searchQuery.city);
                }
                if (this.searchQuery.hasOwnProperty('country')) {
                    formData.append('country', this.searchQuery.country);
                }
                if (this.searchQuery.hasOwnProperty('location_code')) {
                    formData.append('country', this.searchQuery.location_code);
                }
                await axios.post(
                    this.$store.getters['getAppApiUrl'] + '/stock-location/export', formData,
                    {
                        headers: {
                            'Authorization': 'Bearer ' + cookies.get('access_token')
                        }
                    },
                    {
                        responseType: 'blob'
                    }
                ).then(res => {
                    const link = document.createElement('a');
                    link.href = process.env.MIX_ASSET_URL + '/storage/export_excel/' + fileName;
                    link.setAttribute('download', fileName);
                    document.body.appendChild(link);
                    link.click();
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