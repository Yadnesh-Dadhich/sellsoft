<template>
    <section class="main-wrapper">
        <nav-side-bar></nav-side-bar>
        <div class="main-wrapper__container">
            <Navigation component-name="Manufacturers" :route="$route.fullPath"></Navigation>
            <div class="main-wrapper__aside">
                <div class="table-wrapp card">
                    <div class="card-ttl">
                        <h5>Manufacturers</h5>
                        <div class="dotsDD dropdown">
                            <a class="nav-link dropdown-toggle btn-icon no-arrow" href="#exampleInputEmail1" role="button" data-bs-toggle="dropdown" aria-expanded="false"> 
                                <i class="bi bi-three-dots-vertical"></i>
                            </a> 
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <router-link v-if="can('Add Manufacturer')" to="/manufacturer/addManufacturer" class="dropdown-item">
                                        <i class="bi bi-plus-circle"></i> Add New
                                    </router-link>
                                </li>
                                <li>
                                    <a v-if="can('Import Manufacturer')" @click="openImportModal" href="#" class="dropdown-item">
                                        <i class="bi bi-file-earmark-arrow-down"></i> Import
                                    </a>
                                </li>
                                <li>
                                    <a v-if="can('Export Manufacturers')" href="#" class="dropdown-item" @click="exportToExcel">
                                        <i class="bi bi-file-earmark-arrow-up"></i> Export
                                    </a>
                                </li>
                                <li>
                                    <router-link v-if="can('Import Manufacturer')" to='/import-error-log/Manufacturer'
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
                                <manufacturer-search @onSearchFormSubmit="search" @onSearchFormReset="resetSearch"></manufacturer-search>
                            </div>
                        </div>
                        <pagination-nav :pagination-data="paginationData" @paginate="goToPage"></pagination-nav>
                        <div id="ErrorMessage" style="display: none" class="alert alert-danger">
                            <strong>Error! </strong>Something Went Wrong...
                        </div>
                        <div id="SuccessMessage" style="display: none" class="alert alert-success">
                            <strong>Success! </strong>Record Successfully deleted.
                        </div>
                        <table id="tbl-manufacturers" class="table table-striped table-bordered" cellspacing="0" width="100%">
                            <colgroup>
                                <col style="width: 5%">
                                <col style="width: 20%">
                                <col style="width: 30%">
                                <col style="width: 10%">
                                <col style="width: 10%">
                            </colgroup>
                            <thead>
                                <tr>
                                    <th scope="col">Sr.No</th>
                                    <th scope="col">Name</th>
                                    <th scope="col">Description</th>
                                    <th scope="col">Image</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(item, index) in dataObject" v-bind:key="index"
                                    :style="[item.withdraw_status ? { 'background-color': '#ffcccc' } : {}]">
                                    <td>{{ paginationData.from + index }}</td>
                                    <td>{{ item.name }}</td>
                                    <td>{{ item.description }}</td>
                                    <td><img :src="$store.getters['getAppAssetUrl'] + /ManufacturerImages/ + item.image_name"
                                        :placeholder="item.image_name" height="100" width="150" /></td>
                                    <td>
                                        <router-link
                                            :to="{ name: 'viewManufacturer', params: { id: item.id }, query: { page: encodedUrl } }"
                                            v-if="can('Manufacturer')" class="btn-view">
                                            <i class="bi bi-eye"></i>
                                        </router-link>
                                        &nbsp;&nbsp;
                                        <router-link :to="{ name: 'editManufacturer', params: { id: item.id }, query: { page: encodedUrl } }"
                                            v-if="can('Edit Manufacturer')" class="btn-edit">
                                            <i class="bi bi-pencil"></i>
                                        </router-link>
                                        &nbsp;&nbsp;
                                        <button type="button" v-if="can('Delete Manufacturer')" @click="openDeletePopup(item)"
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
            <manufacturer-delete :selected-manufacturer="selectedManufacturer" @onClose="cancelDelete"
                @onManufacturerDelete="deleteManufacturer"></manufacturer-delete>
            <!-- Import Modal -->
            <import-page :import-details="importDetails" @reload="reloadManufacturerList()"></import-page>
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
import ManufacturerDelete from './ManufacturerDelete.vue';
import ManufacturerSearch from './ManufacturerSearch.vue';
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
            },
            selectedManufacturer: {},
            pageUrl: '',
            encodedUrl: '',
            appUrl: process.env.MIX_APP_URL,
            importDetails: {
                moduleName: 'Manufacturer',
                url: this.$store.getters['getAppApiUrl'] + '/import-manufacturers',
                templateLink: process.env.MIX_ASSET_URL + '/import_templates/manufacturer_import_template.xlsx'
            }
        };
    },
    components: {
        Navigation,
        PaginationNav,
        AppFooter,
        ManufacturerSearch,
        ManufacturerDelete,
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
        this.paginationUrl = this.$store.getters['getAppApiUrl'] + '/manufacturer';
        this.reloadManufacturerList();
    },
    methods: {
        ...mapActions({
            manufacturerList: 'manufacturer/manufacturerList',
            manufacturerDelete: 'manufacturer/manufacturerDelete',
        }),
        ...mapMutations({}),
        ...mapGetters({}),

        openImportModal() {
            $('#importsModal').modal('show');
        },
        async reloadManufacturerList(edit) {
            if(edit){
                this.pageUrl = atob(this.encodedUrl);
            }
            try {
                this.gIndicator('start');
                let payload = { url: this.pageUrl == '' ? this.getPaginationURL(this.paginationUrl, this.searchQuery) : this.pageUrl };
                const res = await this.manufacturerList(payload);
                this.dataObject = res.data.data;
                this.paginationData = res.data;
                if(this.paginationData.data.length <= 0 && this.paginationData.total != 0){
                    this.pageUrl = this.paginationData.last_page_url;
                    this.reloadManufacturerList();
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
                this.reloadManufacturerList();
            }
        },

        openDeletePopup(selectedManufacturer) {
            this.selectedManufacturer = selectedManufacturer;
            $('#deleteManufacturerModal').modal('show');
        },

        cancelDelete(selectedManufacturer) {
            this.selectedManufacturer = selectedManufacturer;
        },

        async deleteManufacturer(selectedManufacturer) {
            try {
                this.gIndicator('start');
                await this.manufacturerDelete(selectedManufacturer);
                await this.reloadManufacturerList(true);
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
                this.gIndicator('stop');
            } finally {
                this.gIndicator('stop');
                $('#deleteManufacturerModal').modal('hide');
            }
        },

        async search(searchQuery) {
            this.searchQuery.name = searchQuery.name;
            if (searchQuery && typeof (this.paginationUrl) === 'object') {
                this.paginationUrl.search = '';
            }
            await this.reloadManufacturerList();
        },

        async resetSearch() {
            this.searchQuery.name = '';
            if (typeof (this.paginationUrl) === 'object') {
                this.paginationUrl.search = '';
            }
            await this.reloadManufacturerList();
        },
        async exportToExcel() {
            try {
                this.gIndicator('start');
                let fileName = 'ManufacturerListExport.xlsx';
                let formData = new FormData();
                if (this.searchQuery.hasOwnProperty('name')) {
                    formData.append('name', this.searchQuery.name);
                }

                await axios.post(
                    this.$store.getters['getAppApiUrl'] + '/manufacturer-export', formData,
                    {
                        headers: {
                            'Authorization': 'Bearer ' + cookies.get('access_token')
                        }
                    },
                    {
                        responseType: 'blob'
                    }
                ).then(res => {
                    const link = document.createElement('a')
                    link.href = process.env.MIX_ASSET_URL + '/storage/export_excel/' + fileName;
                    link.setAttribute('download', fileName)
                    document.body.appendChild(link)
                    link.click()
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