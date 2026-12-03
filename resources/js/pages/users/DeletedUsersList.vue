<template>
    <section class="main-wrapper">
        <nav-side-bar></nav-side-bar>
        <div class="main-wrapper__container">
            <Navigation component-name="User" route="/users" sub-component-name="Deleted Users" :sub-route="$route.fullPath"></Navigation>
            <div class="main-wrapper__aside">
                <div class="table-wrapp card">
                    <div class="card-ttl">
                        <h5>Deleted Users</h5>
                        <router-link v-if="can('Users')" to="/users" class="btn btn-primary" style="height: 35px;">
                            Back
                        </router-link>
                    </div>  
                    <div class="table-wrapp__inner">
                        <div class="tbl-top">
                            <div class="tbl-top__search">
                                <i class="bi bi-search"></i>
                                <users-list-search @search="search" @resetSearch="resetUserList"></users-list-search>
                            </div>
                        </div>
                        <pagination-nav :pagination-data="paginationData" @paginate="goToPage"></pagination-nav>
                        <div id="errorMessage" style="display: none" class="alert alert-danger">
                            <strong>Error! </strong>Something Went Wrong...
                        </div>
                        <div id="successMessage" style="display: none" class="alert alert-success">
                            <strong>Success! </strong>Record Successfully Restored.
                        </div>
                        <table id="tbl-users" class="table table-striped table-bordered" cellspacing="0" width="100%">
                            <thead>
                                <tr>
                                    <th scope="col">Name / Email / Role</th>
                                    <th scope="col">Verified At</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(user, index) in users" v-bind:key="index">
                                    <td>
                                        <p class="h6">{{ user.name }}</p>
                                        <div>{{ user.email }}</div>
                                        <div><small>{{ user.rolename }}</small></div>
                                    </td>
                                    <td>{{ user.email_verified_at }}</td>
                                    <td>
                                        <router-link v-if="can('Users')" :to="'/users/deleted/view/' + user.id + '?page=' + encodedPageUrl"
                                            class="btn-view"><i class="bi bi-eye"></i>
                                        </router-link>
                                        &nbsp;&nbsp;
                                        <button v-if="can('Deleted User')" type="button" @click="restoreModal(user.id)"
                                            class="btn-view"><i class="bi bi-arrow-counterclockwise"></i>
                                        </button>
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
import Navigation from '../../components/Navigation.vue';
import PaginationNav from '../../components/PaginationNav.vue';
import UsersListSearch from './UsersListSearch.vue';
import AppFooter from '../../components/Footer.vue';
import RestoreModal from '../../components/RestoreModal.vue';
import { useCookies } from "vue3-cookies";
import NavSideBar from '../../components/NavSideBar.vue';
const { cookies } = useCookies();
export default {
    data() {
        return {
            users: [],
            paginationData: {},
            selectedUser: {},
            paginationUrl: '',
            searchParams: {
                name: '',
                email: '',
                role: '',
                deleted: 1,
            },
            isCheckAll: false,
            checkboxIds: [],
            pageUrl: '',
            encodedPageUrl: '',
            restoreId: '',
            appUrl: process.env.MIX_APP_URL,
        };
    },
    components: {
        Navigation,
        PaginationNav,
        UsersListSearch,
        AppFooter,
        NavSideBar,
        RestoreModal,
    },
    computed: {},
    beforeMount() {
        if (this.$route.query.page) {
            this.pageUrl = atob(this.$route.query.page);
            history.pushState({}, null, this.appUrl + this.$route.path + '#');
        }
    },
    async mounted() {
        this.getUsersList();
    },
    methods: {
        setSelectedUser(user) {
            this.selectedUser = user;
        },
        async getUsersList(edit) {
            this.gIndicator('start');
            try {
                if(edit){
                    this.pageUrl = atob(this.encodedPageUrl);
                }
                // axios api call
                await axios({
                    method: 'GET',
                    url: this.pageUrl == '' ? this.getPaginationUrlAndQueryParams() : this.pageUrl,
                    headers: {
                        'Authorization': 'Bearer ' + cookies.get('access_token')
                    }
                }).then((res) => {
                    this.users = res.data.data;
                    this.paginationData = res.data;
                    if(this.paginationData.data.length <= 0 && this.paginationData.total != 0){
                        this.pageUrl = this.paginationData.last_page_url + "&deleted=1";
                        this.getUsersList();
                    }
                    this.gIndicator('stop');
                }).catch(e => {
                    console.log('getLocationsFromServer error', e);
                });
            } catch (error) {
                console.log('Error in get users api call', error);
            } finally {
                this.encodedPageUrl = btoa(this.pageUrl);
                this.pageUrl = '';
                this.gIndicator('stop');
            }
        },

        async restore(id) {
            try {
                this.gIndicator('start');
                // axios api call
                await axios.patch(
                    this.$store.getters['getAppApiUrl'] + '/user-restore/' + id,
                    this.restoreId,
                    {
                        headers: {
                            'Authorization': 'Bearer' + cookies.get('access_token')
                        }
                    }
                ).then(res => {
                    window.scroll(0, 0);
                    this.getUsersList(true);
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

        goToPage(url) {
            if (url) {
                this.paginationUrl = url;
                this.getUsersList();
            }
        },

        getPaginationUrl() {
            let returnValue = '';
            if (this.paginationUrl === '') {
                let url = this.$store.getters['getAppApiUrl'];
                returnValue = new URL(url + '/users');
            } else {
                returnValue = this.paginationUrl
            }
            return returnValue;
        },

        getPaginationUrlAndQueryParams() {
            let queryParams = null;
            if (this.searchParams.hasOwnProperty('name')) {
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
            this.searchParams.name = searchParams.name;
            this.searchParams.email = searchParams.email;
            this.searchParams.role = searchParams.role;
            this.searchParams.deleted = 1;
            this.getUsersList();
        },

        resetUserList(searchParams) {
            this.paginationUrl = '';
            this.searchParams.name = '';
            this.searchParams.email = '';
            this.searchParams.role = '';
            if (this.isCheckAll) { this.checkAll(); }
            this.getUsersList();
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