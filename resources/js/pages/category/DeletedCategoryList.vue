<template>
    <section class="main-wrapper">
        <nav-side-bar></nav-side-bar>
        <div class="main-wrapper__container">
            <Navigation component-name="Categories" route="/category" sub-component-name="Deleted Category" :sub-route="$route.fullPath"></Navigation>
            <div class="main-wrapper__aside">
                <div class="table-wrapp card">
                    <div class="card-ttl">
                        <h5>Deleted Categories</h5>
                        <router-link v-if="can('Category')" to="/category" class="btn btn-primary" style="height: 35px;">
                            Back
                        </router-link>
                    </div>  
                    <div class="table-wrapp__inner">
                        <div class="tbl-top">
                            <div class="tbl-top__search">
                                <i class="bi bi-search"></i>
                                <category-search @onSearchFormSubmit="search" @onSearchFormReset="resetSearch"></category-search>
                            </div>
                        </div>
                        <pagination-nav :pagination-data="paginationData" @paginate="goToPage"></pagination-nav>
                        <div id="errorMessage" style="display: none" class="alert alert-danger">
                            <strong>Error! </strong>Something Went Wrong...
                        </div>
                        <div id="successMessage" style="display: none" class="alert alert-success">
                            <strong>Success! </strong>Record Successfully Restored.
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
                                        <router-link to="" v-if="can('Deleted Category')" @click="restoreModal(item.id)"
                                            class="btn-edit"><i class="bi bi-arrow-counterclockwise"></i>
                                        </router-link>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        <pagination-nav :pagination-data="paginationData" @paginate="goToPage"></pagination-nav>
                    </div> 
                </div>
            </div>
            <restore-modal :restoreId="restoreId" @restore="restore(restoreId)" @onClose="cancel()"></restore-modal>
            <app-footer></app-footer>
        </div>
    </section>
</template>

<script>
import { mapActions } from 'vuex';
import { mapGetters } from 'vuex';
import { mapMutations } from 'vuex';
import { mapState } from 'vuex';
import PaginationNav from '../../components/PaginationNav.vue';
import ImportPage from '../../components/ImportPage.vue'
import AppFooter from '../../components/Footer.vue';
import CategorySearch from './CategorySearch.vue';
import CategoryDelete from './CategoryDelete.vue';
import { useCookies } from "vue3-cookies";
import RestoreModal from '../../components/RestoreModal.vue';
import Navigation from '../../components/Navigation.vue';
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
                deleted: 1,
            },
            restoreId: '',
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
        PaginationNav,
        AppFooter,
        CategorySearch,
        CategoryDelete,
        ImportPage,
        RestoreModal,
        Navigation,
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
        }),
        ...mapMutations({}),
        ...mapGetters({}),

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
                    this.pageUrl = this.paginationData.last_page_url + "&deleted=1";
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

        async search(searchQuery) {
            this.searchQuery.name = searchQuery.name;
            this.searchQuery.deleted = 1;
            if (searchQuery && typeof (this.paginationUrl) === 'object') {
                this.paginationUrl.search = '';
            }
            await this.reloadCategoryList();
        },

        async resetSearch() {
            this.searchQuery.name = '';
            this.searchQuery.deleted = 1;
            if (typeof (this.paginationUrl) === 'object') {
                this.paginationUrl.search = '';
            }
            await this.reloadCategoryList();
        },
        
        async restore(id) {
            try {
                this.gIndicator('start');
                // axios api call
                return await axios.patch(
                    this.$store.getters['getAppApiUrl'] + '/category-restore/' + id,
                    this.restoreId,
                    {
                        headers: {
                            'Authorization': 'Bearer' + cookies.get('access_token')
                        }
                    }
                ).then(res => {
                    window.scroll(0, 0);
                    this.reloadCategoryList();
                    this.cancel();
                    $('#successMessage').show();
                    setTimeout(function () {
                        $('#successMessage').hide();
                    }, 5000);
                }).catch(e => {
                    console.log('here is my error response => ', e);
                    this.cancel();
                    $('#errorMessage').show();
                    setTimeout(function () {
                        $('#errorMessage').hide();
                    }, 5000);
                });
            } catch (error) {
                this.cancel();
                $('#errorMessage').show();
                setTimeout(function () {
                    $('#errorMessage').hide();
                }, 5000);
                console.log('Error', error);
            } finally {
                this.gIndicator('stop');
            }
        },

        restoreModal(id){
            this.restoreId = id;
            $('#restoreModal').modal('show');
        },

        cancel(){
            this.restoreId = '';
            $('#restoreModal').modal('hide');
        }
    },
};
</script>