<template>
    <section class="main-wrapper">
        <nav-side-bar></nav-side-bar>
        <div class="main-wrapper__container">
            <Navigation component-name="Pricebook List" :route="$route.fullPath"></Navigation>
            <div class="main-wrapper__aside">
                <div class="table-wrapp card">
                    <div class="card-ttl">
                        <h5>Pricebook List</h5>
                        <div class="dotsDD dropdown">
                            <a class="nav-link dropdown-toggle btn-icon no-arrow" href="#exampleInputEmail1" role="button" data-bs-toggle="dropdown" aria-expanded="false"> 
                                <i class="bi bi-three-dots-vertical"></i>
                            </a> 
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <router-link v-if="can('Pricebook Add')" to="/pricebook/create" class="dropdown-item">
                                        <i class="bi bi-plus-circle"></i> Add New
                                    </router-link>
                                </li>
                                <li>
                                    <a v-if="can('Pricebook Import')" @click="openImportModal" href="#" class="dropdown-item">
                                        <i class="bi bi-file-earmark-arrow-down"></i> Import
                                    </a>
                                </li>
                                <li>
                                    <a v-if="can('Pricebook Export')" href="#" class="dropdown-item" @click="exportToExcel">
                                        <i class="bi bi-file-earmark-arrow-up"></i> Export
                                    </a>
                                </li>
                                <li>
                                    <router-link v-if="can('Pricebook Import')" to='/import-error-log/Pricebook'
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
                                <pricebook-search @onSearchFormSubmit="search" @onSearchFormReset="resetSearch"></pricebook-search>
                            </div>
                        </div>
                        <pagination-nav :pagination-data="paginationData" @paginate="goToPage"></pagination-nav>
                        <div id="SuccessMessageAdd" style="display: none" class="alert alert-success">
                            <strong>Success! </strong>Pricebook Successfully Created.
                        </div>
                        <div id="SuccessMessage" style="display: none" class="alert alert-success">
                            <strong>Success! </strong>Record Successfully deleted.
                        </div>
                        <table id="tbl-pricebook" class="table table-striped table-bordered" cellspacing="0" width="100%">
                            <colgroup>
                                <col style="width: 5%">
                                <col style="width: 20%">
                                <col style="width: 65%">
                                <col style="width: 10%">
                            </colgroup>
                            <thead>
                                <tr>
                                    <th scope="col">Sr.No</th>
                                    <th scope="col">Name</th>
                                    <th scope="col">Description</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(item, index) in dataObject" v-bind:key="index"
                                    :style="[item.withdraw_status ? { 'background-color': '#ffcccc' } : {}]">
                                    <td>{{ paginationData.from + index }}</td>
                                    <td>{{ item.name }}</td>
                                    <td>{{ item.description }}</td>
                                    <td>
                                        <router-link :to="{ name: 'viewPricebook', params: { id: item.id }, query: { page: encodedUrl } }" v-if="can('Pricebook')" class="btn-view">
                                            <i class="bi bi-eye"></i>
                                        </router-link>
                                        &nbsp;&nbsp;
                                        <router-link :to="{ name: 'editPricebook', params: { id: item.id }, query: { page: encodedUrl } }" v-if="can('Pricebook Edit')" class="btn-edit">
                                            <i class="bi bi-pencil"></i>
                                        </router-link>
                                        &nbsp;&nbsp;
                                        <button type="button" v-if="can('Pricebook Delete')" @click="openDeletePopup(item)"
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
            <pricebook-delete :selected-pricebook="selectedPricebook" @onClose="cancelDelete"
                @onPricebookDelete="deletePricebook"></pricebook-delete>

            <!-- Import Modal -->
            <import-page :import-details="importDetails" @reload="reloadPricebookList()"></import-page>

            <app-footer></app-footer>
        </div>
    </section>
</template>

<script>
import axios from 'axios';
import Form from 'vform';
import Navigation from '../../../components/Navigation.vue';
import NavSideBar from '../../../components/NavSideBar.vue';
import PaginationNav from '../../../components/PaginationNav.vue';
import ImportPage from '../../../components/ImportPage.vue';
import AppFooter from '../../../components/Footer.vue';
import PricebookDelete from './PricebookDelete.vue';
import PricebookSearch from './PricebookSearch.vue';
import { HasError, AlertError } from 'vform/src/components/bootstrap5'
import { useCookies } from "vue3-cookies";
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
            selectedPricebook: {},
            appUrl: process.env.MIX_APP_URL,
            pageUrl: '',
            encodedUrl: '',
            importDetails: {
                moduleName: 'Pricebook',
                url: this.$store.getters['getAppApiUrl'] + '/pricebook/import',
                templateLink: process.env.MIX_ASSET_URL + '/import_templates/pricebook_import_template.xlsx'
            }
        };
    },
    components: {
        Navigation,
        NavSideBar,
        PaginationNav,
        AppFooter,
        PricebookSearch,
        PricebookDelete,
        HasError,
        AlertError,
        ImportPage,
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
        this.paginationUrl = this.$store.getters['getAppApiUrl'] + '/pricebook';
        this.reloadPricebookList();
    },
    methods: {

        openImportModal() {
            $('#importsModal').modal('show');
        },
        async reloadPricebookList(edit) {
            if(edit){
                this.pageUrl = atob(this.encodedUrl);
            }
            try {
                this.gIndicator('start');
                let payload = { url: this.pageUrl == '' ? this.getPaginationURL(this.paginationUrl, this.searchQuery) :  this.pageUrl };
                const res = await this.pricebookList(payload);
                this.dataObject = res.data.data;
                this.paginationData = res.data;
                if(this.paginationData.data.length <= 0 && this.paginationData.total != 0){
                    this.pageUrl = this.paginationData.last_page_url;
                    this.reloadPricebookList();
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
        async pricebookList(payload) {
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
                        console.log('Error in Pricebook List Api Call', e);
                    })
            } catch (error) {
                console.log('Error', error);
            }
        },

        goToPage(url) {
            if (url) {
                this.paginationUrl = url;
                this.reloadPricebookList();
            }
        },

        openDeletePopup(selectedPricebook) {
            this.selectedPricebook = selectedPricebook;
            $('#deletePricebookModal').modal('show');
        },

        cancelDelete(selectedPricebook) {
            this.selectedPricebook = selectedPricebook;
        },

        async deletePricebook(selectedPricebook) {
            try {
                this.gIndicator('start');
                return await axios.delete(
                    this.$store.getters['getAppApiUrl'] + '/pricebook/delete/' + selectedPricebook.id,
                    {
                        headers: {
                            'Authorization': 'Bearer' + cookies.get('access_token')
                        }
                    }).then((res) => {
                        this.reloadPricebookList(true);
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
                $('#deletePricebookModal').modal('hide');
            }
        },

        async search(searchQuery) {
            this.searchQuery.name = searchQuery.name;
            if (searchQuery && typeof (this.paginationUrl) === 'object') {
                this.paginationUrl.search = '';
            }
            await this.reloadPricebookList();
        },

        async resetSearch() {
            this.searchQuery.name = '';
            if (typeof (this.paginationUrl) === 'object') {
                this.paginationUrl.search = '';
            }
            await this.reloadPricebookList();
        },
        async exportToExcel() {
            try {
                this.gIndicator('start');
                let fileName = 'PricebookListExport.xlsx';
                let formData = new FormData();
                if (this.searchQuery.hasOwnProperty('name')) {
                    formData.append('name', this.searchQuery.name);
                }

                await axios.post(
                    this.$store.getters['getAppApiUrl'] + '/pricebook/export', formData,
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