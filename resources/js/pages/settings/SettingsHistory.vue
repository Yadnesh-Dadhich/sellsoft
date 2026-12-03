<template>
    <section class="main-wrapper">
        <nav-side-bar></nav-side-bar>
        <div class="main-wrapper__container">
            <Navigation component-name="Settings" route="/settings" sub-component-name="Settings History" :sub-route="$route.fullPath"></Navigation>
            <div class="main-wrapper__aside">
                <div class="table-wrapp card">
                    <div class="card-ttl">
                        <h5>Settings History</h5>
                        <button class="btn btn-primary" @click="prevPage()" style="height: 35px;">Back</button>
                    </div>
                    <div class="table-wrapp__inner">
                        <div class="tbl-top">
                            <div class="tbl-top__search">
                                <settings-history-search @search="search" @resetSearch="resetItemList"></settings-history-search>
                            </div>
                        </div>
                        <pagination-nav :pagination-data="paginationData" @paginate="goToPage"></pagination-nav>
                        <table id="tbl-settingsHistory" class="table table-striped table-bordered" cellspacing="0" width="100%">
                            <thead>
                                <tr>
                                    <th scope="col">Id</th>
                                    <th scope="col">Change By</th>
                                    <th scope="col">Old Settings</th>
                                    <th scope="col">New Settings</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(item, index) in items" v-bind:key="index">
                                    <td>
                                        <p class="h6">{{ item.id }}</p>
                                    </td>
                                    <td>
                                        <div>{{ item.changed_by_user_name }}</div>
                                        <div>Date: {{ item.date }}</div>
                                    </td>
                                    <td>
                                        <div v-if="splitField(item.old_settings).length">
                                            <li v-for="(i, index) in splitField(item.old_settings)" :key="index">{{ i }}</li>{{
                                            }}
                                        </div>
                                    </td>
                                    <td>
                                        <div v-if="splitField(item.new_settings).length">
                                            <li v-for="(i, index) in splitField(item.new_settings)" :key="index">{{ i }}</li>{{
                                            }}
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
import Navigation from '../../components/Navigation.vue';
import AppFooter from '../../components/Footer.vue';
import PaginationNav from '../../components/PaginationNav.vue';
import SettingsHistorySearch from './SettingsHistorySearch.vue';

import { useCookies } from "vue3-cookies";
import NavSideBar from '../../components/NavSideBar.vue';
const { cookies } = useCookies();
export default {
    data() {
        return {
            items: [],
            paginationData: {},
            paginationUrl: '',
            searchParams: {
                userName: '',
                date: '',
            },
        };
    },
    components: {
        Navigation,
        PaginationNav,
        AppFooter,
        SettingsHistorySearch,
        NavSideBar,
    },
    computed: {},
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
                returnValue = new URL(url + '/settings/history');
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
        splitField(fields) {
            var filteredArr = fields.split(',');
            filteredArr = filteredArr.filter(function (el) {
                return el != "";
            });

            return filteredArr;
            // return fields.split(',');
        },
        search(searchParams) {
            this.paginationUrl = '';
            this.searchParams.userName = searchParams.userName;
            this.searchParams.date = searchParams.date;
            this.getItemList();
        },

        resetItemList(searchParams) {
            this.paginationUrl = '';
            this.searchParams.userName = '';
            this.searchParams.date = '';
            this.getItemList();
        },
    },
};
</script>