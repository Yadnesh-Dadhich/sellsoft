<template>
    <section class="main-wrapper">
        <nav-side-bar></nav-side-bar>
        <div class="main-wrapper__container">
            <Navigation component-name="Vendors" :route="$route.fullPath"></Navigation>
            <div class="main-wrapper__aside">
                <div class="table-wrapp card">
                    <div class="card-ttl">
                        <h5>Vendors</h5>
                        <div class="dotsDD dropdown">
                            <a class="nav-link dropdown-toggle btn-icon no-arrow" href="#exampleInputEmail1" role="button" data-bs-toggle="dropdown" aria-expanded="false"> 
                                <i class="bi bi-three-dots-vertical"></i>
                            </a> 
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <router-link v-if="can('Add vendor')" to="/vendors/addVendor" class="dropdown-item">
                                        <i class="bi bi-plus-circle"></i> Add New
                                    </router-link>
                                </li>
                                <li>
                                    <router-link v-if="can('Deleted Vendor')" :to="{ name:'deletedVendors' }" class="dropdown-item">
                                        <i class="bi bi-trash"></i> Deleted Vendors
                                    </router-link>
                                </li>
                                <li>
                                    <a v-if="can('Import Vendor')" @click="openImportModal" href="#" class="dropdown-item">
                                        <i class="bi bi-file-earmark-arrow-down"></i> Import
                                    </a>
                                </li>
                                <li>
                                    <a v-if="can('Export Vendors')" href="#" class="dropdown-item" @click="exportToExcel">
                                        <i class="bi bi-file-earmark-arrow-up"></i> Export
                                    </a>
                                </li>
                                <li>
                                    <router-link v-if="can('Import Vendor')" to='/import-error-log/Vendors'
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
                                <vendor-search @onSearchFormSubmit="search" @onSearchFormReset="resetSearch"></vendor-search>
                            </div>
                        </div>
                        <pagination-nav :pagination-data="paginationData" @paginate="goToPage"></pagination-nav>
                        <div id="ErrorMessage" style="display: none" class="alert alert-danger">
                            <strong>Error! </strong>Something Went Wrong...
                        </div>
                        <div id="SuccessMessage" style="display: none" class="alert alert-success">
                            <strong>Success! </strong>Record Successfully deleted.
                        </div>
                        <table id="tbl-vendors" class="table table-striped table-bordered" cellspacing="0" width="100%">
                            <colgroup>
                                <col style="width: 5%">
                                <col style="width: 20%">
                                <col style="width: 25%">
                                <col style="width: 20%">
                                <col style="width: 20%">
                                <col style="width: 10%">
                            </colgroup>
                            <thead>
                                <tr>
                                    <th scope="col">Sr.No</th>
                                    <th scope="col">Name/Email/Phone</th>
                                    <th scope="col">Description</th>
                                    <th scope="col">Website</th>
                                    <th scope="col">Country</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(item, index) in dataObject" v-bind:key="index"
                                    :style="[item.withdraw_status ? { 'background-color': '#ffcccc' } : {}]">
                                    <td>{{ paginationData.from + index }}</td>
                                    <td>
                                        <p class="h6">{{ item.name }}</p>
                                        <div>{{ item.email }}</div>
                                        <div><small>{{ item.phone_no }}</small></div>
                                    </td>
                                    <td>{{ item.description }}</td>
                                    <td>{{ item.website }}</td>
                                    <td>{{ item.country }}</td>
                                    <td>
                                        <router-link
                                            :to="{ name: 'viewVendor', params: { id: item.id }, query: { page: encodedUrl } }"
                                            v-if="can('Vendor')" class="btn-view">
                                            <i class="bi bi-eye"></i>
                                        </router-link>
                                        &nbsp;&nbsp;
                                        <router-link :to="{ name: 'editVendor', params: { id: item.id }, query: { page: encodedUrl } }"
                                            v-if="can('edit vendor')" class="btn-edit">
                                            <i class="bi bi-pencil"></i>
                                        </router-link>
                                        &nbsp;&nbsp;
                                        <button type="button" v-if="can('delete vendor')" @click="openDeletePopup(item)"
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
            <vendor-delete :selected-vendor="selectedVendor" @onClose="cancelDelete"
                @onVendorDelete="deleteVendor"></vendor-delete>
            <!-- Import Modal -->
            <import-page :import-details="importDetails" @reload="reloadVendorList()"></import-page>
            <app-footer></app-footer>
        </div>
    </section>
</template>

<script>
import { mapActions } from 'vuex';
import { mapGetters } from 'vuex';
import { mapMutations } from 'vuex';
import Navigation from '../../components/Navigation.vue';
import PaginationNav from '../../components/PaginationNav.vue';
import ImportPage from '../../components/ImportPage.vue';
import AppFooter from '../../components/Footer.vue';
import VendorDelete from './VendorDelete.vue';
import VendorSearch from './VendorSearch.vue';
import { useCookies } from "vue3-cookies";
import NavSideBar from '../../components/NavSideBar.vue';
const { cookies } = useCookies();

export default {
    data() {
        return {
            dataObject: [],
            paginationData: {},
            paginationUrl: '',
            searchQuery: {
                name: '',
                country: '',
                email: ''
            },
            selectedVendor: {},
            pageUrl: '',
            encodedUrl: '',
            appUrl: process.env.MIX_APP_URL,
            importDetails: {
                moduleName: 'Vendor',
                url: this.$store.getters['getAppApiUrl'] + '/import-vendors',
                templateLink: process.env.MIX_ASSET_URL + '/import_templates/vendor_import_template.xlsx'
            }
        };
    },
    components: {
        Navigation,
        PaginationNav,
        AppFooter,
        VendorSearch,
        VendorDelete,
        ImportPage,
        NavSideBar,
    },
    computed: {},

    async mounted() {
        window.scroll(0, 0);
        this.paginationUrl = this.$store.getters['getAppApiUrl'] + '/vendor';
        this.reloadVendorList();
    },
    beforeMount() {
        if (this.$route.query.page) {
            this.pageUrl = atob(this.$route.query.page);
            history.pushState({}, null, this.appUrl + this.$route.path + '#');
        }
    },
    methods: {
        ...mapActions({
            vendorsList: 'vendor/vendorsList',
            vendorDelete: 'vendor/vendorDelete',
        }),
        ...mapMutations({}),
        ...mapGetters({}),

        openImportModal() {
            $('#importsModal').modal('show');
        },
        async reloadVendorList(edit) {
            if(edit){
                this.pageUrl = atob(this.encodedUrl);
            }
            try {
                this.gIndicator('start');
                let payload = { url: this.pageUrl == '' ? this.getPaginationURL(this.paginationUrl, this.searchQuery) : this.pageUrl };
                const res = await this.vendorsList(payload);
                this.dataObject = res.data.data;
                this.paginationData = res.data;
                if(this.paginationData.data.length <= 0 && this.paginationData.total != 0){
                    this.pageUrl = this.paginationData.last_page_url;
                    this.reloadVendorList();
                }
                this.pageUrl = res.config.url;
            } catch (error) {
                console.log('Error', error);
            } finally {
                this.encodedUrl = btoa(this.pageUrl);
                this.pageUrl = '';
                this.gIndicator('stop');
            }
        },

        goToPage(url) {
            if (url) {
                this.paginationUrl = url;
                this.reloadVendorList();
            }
        },

        openDeletePopup(selectedVendor) {
            this.selectedVendor = selectedVendor;
            $('#deleteVendorModal').modal('show');
        },

        cancelDelete(selectedVendor) {
            this.selectedVendor = selectedVendor;
        },

        async deleteVendor(selectedVendor) {
            try {
                this.gIndicator('start');
                await this.vendorDelete(selectedVendor);
                await this.reloadVendorList(true);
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
            } catch (error) {
                this.gIndicator('stop');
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
                $('#deleteVendorModal').modal('hide');
            }
        },

        async search(searchQuery) {
            this.searchQuery.name = searchQuery.name;
            this.searchQuery.email = searchQuery.email;
            this.searchQuery.country = searchQuery.country;
            if (searchQuery && typeof (this.paginationUrl) === 'object') {
                this.paginationUrl.search = '';
            }
            await this.reloadVendorList();
        },

        async resetSearch() {
            this.searchQuery.name = '';
            this.searchQuery.email = '';
            this.searchQuery.country = '';
            if (typeof (this.paginationUrl) === 'object') {
                this.paginationUrl.search = '';
            }
            await this.reloadVendorList();
        },
        async exportToExcel() {
            try {
                this.gIndicator('start');
                let fileName = 'VendorListExport.xlsx';
                let formData = new FormData();
                if (this.searchQuery.hasOwnProperty('name')) {
                    formData.append('name', this.searchQuery.name);
                }
                if (this.searchQuery.hasOwnProperty('country')) {
                    formData.append('country', this.searchQuery.country);
                }
                if (this.searchQuery.hasOwnProperty('email')) {
                    formData.append('email', this.searchQuery.email);
                }

                await axios.post(
                    this.$store.getters['getAppApiUrl'] + '/vendor-export', formData,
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