<template>
    <section class="main-wrapper">
        <NavSideBar></NavSideBar>
        <div class="main-wrapper__container">
            <Navigation :component-name="moduleName" :route="$router.options.history.state.back" sub-component-name="Import Errors List" :sub-route="$route.fullPath"></Navigation>
            <div class="main-wrapper__aside">
                <div class="table-wrapp card">
                    <div class="card-ttl">
                        <h5>Import Errors List - {{ moduleName }}</h5>
                        <button class="btn btn-primary" @click="prevPage()" style="height: 35px;">Back</button>
                    </div>
                    <div class="table-wrapp__inner">
                        <div class="tbl-top">
                            <div class="tbl-top__search">
                                <import-error-list-search @search="search" @resetSearch="resetItemList"></import-error-list-search>
                            </div>
                        </div>
                        <pagination-nav :pagination-data="paginationData" @paginate="goToPage"></pagination-nav>
                        <table id="tbl-importErrors" class="table table-striped table-bordered" cellspacing="0">
                            <colgroup>
                                <col style="width: 5%">
                                <col style="width: 30%">
                                <col style="width: 30%">
                                <col style="width: 30%">
                            </colgroup>
                            <thead>
                                <tr>
                                    <th scope="col">Id</th>
                                    <th scope="col">Uploaded By</th>
                                    <th scope="col">Successful/Failed Records</th>
                                    <th scope="col">Errors</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(item, index) in items" v-bind:key="index">
                                    <td>
                                        <p class="h6">{{ item.id }}</p>
                                    </td>
                                    <td>
                                        <div>{{ item.uploaded_by_user_name }}</div>
                                        <div>File Name: {{ item.file_name }}</div>
                                        <div>Upload Date: {{ item.upload_date }}</div>
                                    </td>
                                    <td>
                                        <div>{{ item.success_records }}</div>
                                        <div>Failed Records: {{ item.failed_records }}</div>
                                    </td>
                                    <td>
                                        <div v-if="splitError(item.error).length">
                                            <li v-for="(i, index) in splitError(item.error)" :key="index">{{ i }}</li>{{ }}
                                        </div>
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
import Navigation from './Navigation.vue';
import PaginationNav from './PaginationNav.vue';
import AppFooter from './Footer.vue';
import ImportErrorListSearch from './ImportErrorsListSearch.vue'

import { useCookies } from "vue3-cookies";
import NavSideBar from './NavSideBar.vue';
const { cookies } = useCookies();
export default {
    data() {
        return {
            items: [],
            paginationData: {},
            paginationUrl: '',
            searchParams: {
                userName: '',
                uploadDate: '',
            },
            moduleName: '',
        };
    },
    components: {
        Navigation,
        NavSideBar,
        PaginationNav,
        ImportErrorListSearch,
        AppFooter,
    },
    computed: {},
    beforeMount() {
        this.moduleName = this.$route.params.moduleName
    },
    async mounted() {
        window.scroll(0, 0);
        this.getItemList();
    },
    methods: {
        prevPage() {
            this.$router.back();
        },
        async getItemList() {
            this.gIndicator('start');
            try {
                // axios api call
                await axios({
                    method: 'GET',
                    url: this.getPaginationUrlAndQueryParams(),
                    headers: {
                        'Authorization': 'Bearer ' + cookies.get('access_token')
                    }
                }).then((res) => {
                    this.items = res.data.data;
                    this.paginationData = res.data;
                    this.gIndicator('stop');
                }).catch(e => {
                    console.log('getLocationsFromServer error', e);
                });
            } catch (error) {
                console.log('Error in get items api call', error);
            } finally {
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
                returnValue = new URL(url + '/import-errorlist/' + this.moduleName);
            } else {
                returnValue = this.paginationUrl
            }
            return returnValue;
        },
        getPaginationUrlAndQueryParams() {
            let queryParams = null;
            if (this.searchParams.hasOwnProperty('userName')) {
                this.paginationUrl = this.getPaginationUrl();
                queryParams = new URLSearchParams(this.searchParams);
                if (this.paginationUrl.search.includes("?")) {
                    return this.getPaginationUrl() + '&' + queryParams.toString();
                } else {
                    return this.getPaginationUrl() + '?' + queryParams.toString();
                }
            } else {
                return this.getPaginationUrl();
            }
        },
        splitError(errors) {
            return errors.split('.,');
        },
        search(searchParams) {
            this.paginationUrl = '';
            this.searchParams.userName = searchParams.userName;
            this.searchParams.uploadDate = searchParams.uploadDate;
            this.getItemList();
        },

        resetItemList(searchParams) {
            this.paginationUrl = '';
            this.searchParams.userName = '';
            this.searchParams.uploadDate = '';
            this.getItemList();
        },
    },
};
</script>