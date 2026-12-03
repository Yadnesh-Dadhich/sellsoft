<template>
    <section class="main-wrapper">
        <nav-side-bar></nav-side-bar>
        <div class="main-wrapper__container">
            <Navigation component-name="Categories" :route="$route.fullPath"></Navigation>
            <div class="main-wrapper__aside">
                <div class="table-wrapp card">
                    <div class="card-ttl">
                        <h5>Categories</h5>
                        <div class="dotsDD dropdown">
                            <a class="nav-link dropdown-toggle btn-icon no-arrow" href="#exampleInputEmail1" role="button" data-bs-toggle="dropdown" aria-expanded="false"> 
                                <i class="bi bi-three-dots-vertical"></i>
                            </a> 
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <router-link v-if="can('Add Category')" to="/category/addCategory" class="dropdown-item">
                                        <i class="bi bi-plus-circle"></i> Add New
                                    </router-link>
                                </li>
                                <li>
                                    <router-link v-if="can('Deleted Category')" :to="{ name:'deletedCategory' }" class="dropdown-item">
                                        <i class="bi bi-trash"></i> Deleted Category
                                    </router-link>
                                </li>
                                <li>
                                    <a v-if="can('Import Category')" @click="openImportModal" href="#" class="dropdown-item">
                                        <i class="bi bi-file-earmark-arrow-down"></i> Import
                                    </a>
                                </li>
                                <li>
                                    <a v-if="can('Export Category')" href="#" class="dropdown-item" @click="exportToExcel">
                                        <i class="bi bi-file-earmark-arrow-up"></i> Export
                                    </a>
                                </li>
                                <li>
                                    <router-link v-if="can('Import Category')" to='/import-error-log/Category'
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
                                <category-search @onSearchFormSubmit="search" @onSearchFormReset="resetSearch"></category-search>
                            </div>
                        </div>
                        <pagination-nav :pagination-data="paginationData" @paginate="goToPage"></pagination-nav>
                        <div id="ErrorMessage" style="display: none" class="alert alert-danger">
                            <strong>Error! </strong>Something Went Wrong...
                        </div>
                        <div id="SuccessMessage" style="display: none" class="alert alert-success">
                            <strong>Success! </strong>Record Successfully deleted.
                        </div>
                        <table id="tbl-category" class="table table-striped table-bordered" cellspacing="0" width="100%">
                            <colgroup>
                                <col style="width: 10%">
                                <col style="width: 30%">
                                <col style="width: 40%">
                                <col style="width: 20%">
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
                                    <td><img :src="$store.getters['getAppAssetUrl'] + /CategoryImages/ + item.image_path"
                                        :placeholder="item.image_path" height="100" width="150">
                                    </td>
                                    <td>
                                        <router-link :to="{ name: 'editCategory', params: { id: item.id }, query: { page: encodedUrl } }"
                                            v-if="can('Edit Category')"
                                            class="btn-edit"><i class="bi bi-pencil"></i>
                                        </router-link>
                                        &nbsp;&nbsp;
                                        <button type="button" v-if="can('Delete Category')" @click="openDeletePopup(item)"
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
            <category-delete :selected-category="selectedCategory" @onClose="cancelDelete"
                @onCategoryDelete="deleteCategory"></category-delete>
            <!-- Import Modal -->
            <import-page :import-details="importDetails" @reload="reloadCategoryList()"></import-page>
            <app-footer></app-footer>
        </div>
    </section>
</template>

<script>
import { mapActions } from 'vuex';
import { mapGetters } from 'vuex';
import { mapMutations } from 'vuex';
import { mapState } from 'vuex';
import Navigation from '../../components/Navigation.vue';
import PaginationNav from '../../components/PaginationNav.vue';
import ImportPage from '../../components/ImportPage.vue'
import AppFooter from '../../components/Footer.vue';
import CategorySearch from './CategorySearch.vue';
import CategoryDelete from './CategoryDelete.vue';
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
                name: ''
            },
            selectedCategory: {},
            pageUrl: '',
            encodedUrl: '',
            appUrl: process.env.MIX_APP_URL,
            importDetails: {
                moduleName: 'Category',
                url: this.$store.getters['getAppApiUrl'] + '/import-category',
                templateLink: process.env.MIX_ASSET_URL + '/import_templates/category_import_template.xlsx'
            }
        };
    },
    components: {
        Navigation,
        PaginationNav,
        AppFooter,
        CategorySearch,
        CategoryDelete,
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
        this.paginationUrl = this.$store.getters['getAppApiUrl'] + '/category';
        this.reloadCategoryList();
    },
    methods: {
        ...mapState({
            Category: 'Category'
        }),
        ...mapActions({
            categoryList: 'category/categoryList',
            categorySave: 'category/categorySave',
            categoryDelete: 'category/categoryDelete',
        }),
        ...mapMutations({}),
        ...mapGetters({}),

        openImportModal() {
            $('#importsModal').modal('show');
        },
        async reloadCategoryList(edit) {
            if(edit){
                this.pageUrl = atob(this.encodedUrl);
            }
            try {
                this.gIndicator('start');
                let payload = { url: this.pageUrl == '' ? this.getPaginationURL(this.paginationUrl, this.searchQuery) : this.pageUrl };
                const res = await this.categoryList(payload);
                this.dataObject = res.data.data;
                this.paginationData = res.data;
                if(this.paginationData.data.length <= 0 && this.paginationData.total != 0){
                    this.pageUrl = this.paginationData.last_page_url;
                    this.reloadCategoryList();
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
                this.reloadCategoryList();
            }
        },
        openDeletePopup(selectedCategory) {
            this.selectedCategory = selectedCategory;
            $('#deleteCategoryModal').modal('show');
        },

        async deleteCategory(selectedCategory) {
            try {
                this.gIndicator('start');
                await this.categoryDelete(selectedCategory);
                await this.reloadCategoryList(true);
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
                $('#deleteCategoryModal').modal('hide');
            }
        },

        cancelDelete(selectedCategory) {
            this.selectedCategory = selectedCategory;
        },

        async search(searchQuery) {
            this.searchQuery.name = searchQuery.name;
            if (searchQuery && typeof (this.paginationUrl) === 'object') {
                this.paginationUrl.search = '';
            }
            await this.reloadCategoryList();
        },

        async resetSearch() {
            this.searchQuery.name = '';
            if (typeof (this.paginationUrl) === 'object') {
                this.paginationUrl.search = '';
            }
            await this.reloadCategoryList();
        },
        async exportToExcel() {
            try {
                this.gIndicator('start');
                let fileName = 'CategoryListExport.xlsx';
                let formData = new FormData();
                if (this.searchQuery.hasOwnProperty('name')) {
                    formData.append('name', this.searchQuery.name);
                }
                await axios.post(
                    this.$store.getters['getAppApiUrl'] + '/category-export', formData,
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