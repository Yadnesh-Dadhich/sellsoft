<template>
    <section class="main-wrapper">
        <nav-side-bar></nav-side-bar>
        <div class="main-wrapper__container">
            <Navigation component-name="Products List" :route="$route.fullPath"></Navigation>
            <div class="main-wrapper__aside">
                <div class="table-wrapp card">
                    <div class="card-ttl">
                        <h5>Products List</h5>
                        <div class="dotsDD dropdown">
                            <a class="nav-link dropdown-toggle btn-icon no-arrow" href="#exampleInputEmail1" role="button" data-bs-toggle="dropdown" aria-expanded="false"> 
                                <i class="bi bi-three-dots-vertical"></i>
                            </a> 
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <router-link v-if="can('Add Item')" to="/itemmaster/add" class="dropdown-item">
                                        <i class="bi bi-plus-circle"></i> Add New
                                    </router-link>
                                </li>
                                <li>
                                    <a v-if="can('Import Item')" @click="openImportModal" href="#" class="dropdown-item">
                                        <i class="bi bi-file-earmark-arrow-down"></i> Import
                                    </a>
                                </li>
                                <li>
                                    <a v-if="can('Export Item')" href="#" class="dropdown-item" @click="exportToExcel">
                                        <i class="bi bi-file-earmark-arrow-up"></i> Export
                                    </a>
                                </li>
                                <li>
                                    <router-link v-if="can('Import Item')" to='/import-error-log/Products'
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
                                <item-list-search @search="search" @resetSearch="resetItemList"></item-list-search>
                            </div>
                        </div>
                        <pagination-nav :pagination-data="paginationData" @paginate="goToPage"></pagination-nav>
                        <div id="ErrorMessage" style="display: none" class="alert alert-danger">
                            <strong>Error! </strong>Something Went Wrong...
                        </div>
                        <div id="SuccessMessage" style="display: none" class="alert alert-success">
                            <strong>Success! </strong>Record Successfully deleted.
                        </div>
                        <table id="tbl-products" class="table table-striped table-bordered" cellspacing="0" width="100%">
                            <thead>
                                <tr>
                                    <th scope="col">Sr.No</th>
                                    <th scope="col">Product Code</th>
                                    <th scope="col">Product Name</th>
                                    <th scope="col">Product Image</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(item, index) in items" v-bind:key="index">
                                    <td>
                                        <p class="h6">{{ paginationData.from + index }}</p>
                                    </td>
                                    <td>
                                        <div>{{ item.item_code }}</div>
                                    </td>
                                    <td>
                                        <div>{{ item.item_name }}</div>
                                    </td>
                                    <td>
                                        <div><img :src="$store.getters['getAppAssetUrl'] + /ProductImages/ + item.product_image"
                                            width="150" height="100" /></div>
                                    </td>
                                    <td>
                                        <router-link
                                            :to="'/itemmaster/view/' + item.id + '?page=' + encodedPageUrl"
                                            v-if="can('Item Master')" class="btn-view">
                                            <i class="bi bi-eye"></i>
                                        </router-link>
                                        &nbsp;&nbsp;
                                        <router-link :to="'/itemmaster/edit/' + item.id + '?page=' + encodedPageUrl"
                                            v-if="can('Edit Item')" class="btn-edit">
                                            <i class="bi bi-pencil"></i>
                                        </router-link>
                                        &nbsp;&nbsp;
                                        <button type="button" v-if="can('Delete Item')" @click="openDeletePopup(item.id, item.item_name)"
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
            <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="deleteModalLabel">DELETE {{ itemName }}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <h5 v-if="isUsed"><b>{{ itemName }}</b> is used in multiple tables if you
                                click delete it will be removed everywhere</h5>
                            <h5>Are you sure, you want to <u style="color: red;">DELETE</u> this Product?</h5>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"
                                @click="selectedItem = null">Close</button>
                            <button type="button" class="btn btn-danger" v-if="can('Delete Item')"
                                @click="deleteItem(selectedItem)">Delete</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Import Modal -->
            <import-page :import-details="importDetails" @reload="resetItemList()"></import-page>
            <app-footer></app-footer>
        </div>
    </section>
</template>

<script>
import Navigation from '../../components/Navigation.vue';
import PaginationNav from '../../components/PaginationNav.vue';
import ImportPage from '../../components/ImportPage.vue';
import AppFooter from '../../components/Footer.vue';
import ItemListSearch from './ItemListSearch.vue';
import { useCookies } from "vue3-cookies";
import NavSideBar from '../../components/NavSideBar.vue';
const { cookies } = useCookies();
export default {
    data() {
        return {
            items: [],
            isUsed: false,
            paginationData: {},
            selectedItem: '',
            paginationUrl: '',
            searchParams: {
                item_name: '',
                item_code: '',
                item_type: '',
            },
            isCheckAll: false,
            checkboxIds: [],
            itemName: '',
            pageUrl: '',
            encodedPageUrl: '',
            appUrl: process.env.MIX_APP_URL,
            importDetails: {
                moduleName: 'Products',
                url: this.$store.getters['getAppApiUrl'] + '/import-products',
                templateLink: process.env.MIX_ASSET_URL + '/import_templates/items_import_template.xlsx'
            }
        };
    },
    components: {
        Navigation,
        PaginationNav,
        ItemListSearch,
        AppFooter,
        ImportPage,
        NavSideBar,
    },
    computed: {},
    watch: {
        selectedItem() {
            if (this.selectedItem == null) {
                this.isUsed = false;
            }
            if (this.selectedItem) {
                this.getUses(this.selectedItem);
            }
        }
    },
    beforeMount() {
        if (this.$route.query.page) {
            this.pageUrl = atob(this.$route.query.page);
            history.pushState({}, null, this.appUrl + this.$route.path + '#');
        }
    },
    async mounted() {
        window.scroll(0, 0);
        this.getItemList();
    },
    methods: {

        openImportModal() {
            $('#importsModal').modal('show');
        },
        async getItemList(edit) {
            this.gIndicator('start');
            if(edit){
                this.pageUrl = atob(this.encodedPageUrl);
            }
            try {
                // axios api call
                await axios({
                    method: 'GET',
                    url: this.pageUrl == '' ? this.getPaginationUrlAndQueryParams() : this.pageUrl,
                    headers: {
                        'Authorization': 'Bearer ' + cookies.get('access_token')
                    }
                }).then((res) => {
                    this.items = res.data.data;
                    this.paginationData = res.data;
                    if(this.paginationData.data.length <= 0 && this.paginationData.total != 0){
                        this.pageUrl = this.paginationData.last_page_url;
                        this.getItemList();
                    }
                    this.gIndicator('stop');
                }).catch(e => {
                    console.log('getLocationsFromServer error', e);
                });
            } catch (error) {
                console.log('Error in get items api call', error);
            } finally {
                this.encodedPageUrl = btoa(this.pageUrl);
                this.pageUrl = '';
                this.gIndicator('stop');
            }
        },
        goToPage(url) {
            if (url) {
                this.paginationUrl = url;
                this.getItemList();
            }
        },

        getPaginationUrl() {
            let returnValue = '';
            if (this.paginationUrl === '') {
                let url = this.$store.getters['getAppApiUrl'];
                returnValue = new URL(url + '/items');
            } else {
                returnValue = this.paginationUrl
            }
            return returnValue;
        },
        getPaginationUrlAndQueryParams() {
            let queryParams = null;
            if (this.searchParams.hasOwnProperty('item_code')) {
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
            this.searchParams.item_name = searchParams.item_name;
            this.searchParams.item_code = searchParams.item_code;
            this.searchParams.item_type = searchParams.item_type;
            this.getItemList();
        },

        resetItemList(searchParams) {
            this.paginationUrl = '';
            this.searchParams.item_name = '';
            this.searchParams.item_code = '';
            this.searchParams.item_type = '';
            this.getItemList();
        },

        openDeletePopup(selectedItem, itemName) {
            this.selectedItem = selectedItem;
            this.itemName = itemName;
            $('#deleteModal').modal('show');
        },
        async getUses(id) {
            try {
                await axios.get(
                    this.$store.getters['getAppApiUrl'] + '/item/use/' + id,
                    {
                        headers: {
                            'Authorization': 'Bearer ' + cookies.get('access_token')
                        }
                    }
                ).then(res => {
                    this.isUsed = res.data.item;
                }).catch(e => {
                    console.log('Error Message', e);
                });
            } catch (error) {
                console.log('Error', error);
            } finally {

            }
        },
        async deleteItem(selecteditem) {
            try {
                this.gIndicator('start');
                await axios({
                    method: 'Delete',
                    url: this.$store.getters['getAppApiUrl'] + '/items/' + selecteditem,
                    headers: {
                        'Authorization': 'Bearer ' + cookies.get('access_token')
                    }
                }).then((res) => {
                    this.paginationData = res.data;
                    this.gIndicator('stop');
                    $('#SuccessMessage').show();
                    window.scroll({
                        top: 100,
                        left: 100,
                        behavior: "smooth",
                    });
                    setTimeout(function () {
                        $('#SuccessMessage').hide();
                    }, 4000);
                }).catch(e => {
                    console.log('delete', e);
                    $('#ErrorMessage').show();
                    window.scroll({
                        top: 100,
                        left: 100,
                        behavior: "smooth",
                    });
                    setTimeout(function () {
                        $('#ErrorMessage').hide();
                    }, 4000);
                });
                await this.getItemList(true);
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
                $('#deleteModal').modal('hide');
            }
        },
        async exportToExcel() {
            try {
                this.gIndicator('start');
                let fileName = 'ItemListExport.xlsx';
                let formData = new FormData();
                if (this.searchParams.hasOwnProperty('item_code')) {
                    formData.append('item_code', this.searchParams.item_code);
                }
                if (this.searchParams.hasOwnProperty('item_name')) {
                    formData.append('item_name', this.searchParams.item_name);
                }
                if (this.searchParams.hasOwnProperty('item_type')) {
                    formData.append('item_type', this.searchParams.item_type);
                }

                await axios.post(
                    this.$store.getters['getAppApiUrl'] + '/items-export', formData,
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