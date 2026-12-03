<template>
    <section class="main-wrapper">
        <nav-side-bar></nav-side-bar>
        <div class="main-wrapper__container">
            <Navigation component-name="User" :route="$route.fullPath"></Navigation>
            <div class="main-wrapper__aside">
                <div class="table-wrapp card">
                    <div class="card-ttl">
                        <h5>User</h5>
                        <div class="dotsDD dropdown">
                            <a class="nav-link dropdown-toggle btn-icon no-arrow" href="#exampleInputEmail1" role="button" data-bs-toggle="dropdown" aria-expanded="false"> 
                                <i class="bi bi-three-dots-vertical"></i>
                            </a> 
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <router-link v-if="can('Add User')" to="/users/add" class="dropdown-item">
                                        <i class="bi bi-plus-circle"></i> Add New
                                    </router-link>
                                </li>
                                <li>
                                    <router-link v-if="can('Deleted User')" :to="{ name:'deletedUsers' }" class="dropdown-item">
                                        <i class="bi bi-trash"></i> Deleted Users
                                    </router-link>
                                </li>
                                <li>
                                    <a v-if="can('Import User')" href="#" class="dropdown-item">
                                        <i class="bi bi-file-earmark-arrow-down"></i> Import
                                    </a>
                                </li>
                                <li>
                                    <a v-if="can('Export User')" href="#" class="dropdown-item" @click="exportToExcel">
                                        <i class="bi bi-file-earmark-arrow-up"></i> Export
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>  
                    <div class="table-wrapp__inner">
                        <div class="tbl-top">
                            <div class="tbl-top__search">
                                <i class="bi bi-search"></i>
                                <users-list-search @search="search" @resetSearch="resetUserList"></users-list-search>
                            </div>
                        </div>
                        <pagination-nav :pagination-data="paginationData" @paginate="goToPage"></pagination-nav>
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
                                        <router-link v-if="can('Users')" :to="'/users/view/' + user.id + '?page=' + encodedPageUrl"
                                            class="btn-view"><i class="bi bi-eye"></i>
                                        </router-link>
                                        &nbsp;&nbsp;
                                        <router-link v-if="can('Edit User')"
                                            :to="'/users/edit/' + user.id + '?page=' + encodedPageUrl" class="btn-edit">
                                            <i class="bi bi-pencil"></i>
                                        </router-link>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        <pagination-nav :pagination-data="paginationData" @paginate="goToPage"></pagination-nav>
                    </div> 
                </div>
            </div>
            <!-- Delete User Modal -->
            <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="deleteModalLabel">DELETE {{ selectedUser.email }}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            Are you sure, you want to <strong>DELETE</strong> this record ?
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button v-if="selectedUser.length" type="button" class="btn btn-danger"
                                @click="deleteUser">Delete</button>
                            <button v-else-if="checkboxIds" type="button" class="btn btn-danger" @click="deleteBulk">Delete
                                All</button>
                        </div>
                    </div>
                </div>
            </div>
            <app-footer></app-footer>
        </div>
    </section>
</template>

<script>
import Navigation from '../../components/Navigation.vue';
import PaginationNav from '../../components/PaginationNav.vue';
import UsersListSearch from './UsersListSearch.vue';
import AppFooter from '../../components/Footer.vue';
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
            },
            isCheckAll: false,
            checkboxIds: [],
            pageUrl: '',
            encodedPageUrl: '',
            appUrl: process.env.MIX_APP_URL,
        };
    },
    components: {
        Navigation,
        PaginationNav,
        UsersListSearch,
        AppFooter,
        NavSideBar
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
        async getUsersList() {
            this.gIndicator('start');
            try {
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
        async deleteUser() {
            this.gIndicator('start');
            try {
                // axios api call
                await axios({
                    method: 'DELETE',
                    url: this.$store.getters['getAppApiUrl'] + '/user/' + this.selectedUser.id,
                    headers: {
                        'Authorization': 'Bearer ' + cookies.get('access_token')
                    }
                }).then((res) => {
                    this.users = res.data.data;
                    this.gIndicator('stop');
                }).catch(e => {
                    console.log('getLocationsFromServer error', e);
                });
            } catch (error) {
                console.log('Error in get users api call', error);
            } finally {
                this.gIndicator('stop');
                if ($('.modal.show').length) {
                    $('#deleteModal').modal('hide');
                    this.getUsersList();
                }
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

        checkAll() {
            this.checkboxIds = [];
            this.isCheckAll = !this.isCheckAll;
            if (this.isCheckAll) {
                for (let i = 0; i < this.users.length; i++) {
                    this.checkboxIds.push(this.users[i].id);
                }
            }
        },

        updateCheckall() {
            this.isCheckAll = this.users.length == this.checkboxIds.length ? true : false;
        },

        openDeletePopup() {
            $('#deleteModal').modal('show');
        },

        async deleteBulk() {
            this.gIndicator('start');
            try {
                // axios api call
                await axios.delete(
                    this.$store.getters['getAppApiUrl'] + '/user',
                    {
                        headers: {
                            'Authorization': 'Bearer ' + cookies.get('access_token')
                        },
                        data: {
                            source: this.checkboxIds
                        }
                    },
                ).then(res => {
                    this.resetUserList();
                    this.gIndicator('stop');
                }).catch(e => {
                    if (e.response) {
                        let errorRes = JSON.parse(e.response.data.error);
                        console.log('here is my error response => ', errorRes);
                    }
                });
            } catch (error) {
                console.log('Error in get stages api call', error);
            } finally {
                if ($('.modal.show').length) {
                    $('#deleteModal').modal('hide');
                }
            }
        },

        async exportToExcel() {
            this.gIndicator('start');
            try {
                let fileName = 'UserListExport.xlsx';
                let formData = new FormData();
                if (this.searchParams.hasOwnProperty('name')) {
                    formData.append('name', this.searchParams.name);
                }
                if (this.searchParams.hasOwnProperty('email')) {
                    formData.append('email', this.searchParams.email);
                }

                if (this.searchParams.hasOwnProperty('role')) {
                    formData.append('role', this.searchParams.role);
                }

                await axios.post(
                    this.$store.getters['getAppApiUrl'] + '/users-export', formData,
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
                    link.href = process.env.MIX_ASSET_URL + 'storage/export_excel/' + fileName;
                    link.setAttribute('download', fileName)
                    document.body.appendChild(link)
                    link.click()
                    this.gIndicator('stop');
                }).catch(e => {
                    console.log('Error in export users API call', e)
                })
            } catch (error) {
                console.log('Error', error);
            } finally {
                this.gIndicator('stop');
            }
        },
    },
};
</script>