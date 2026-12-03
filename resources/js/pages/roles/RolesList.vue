<template>
    <section class="main-wrapper">
        <nav-side-bar></nav-side-bar>
        <div class="main-wrapper__container">
            <Navigation component-name="Roles List" :route="$route.fullPath"></Navigation>
            <div class="main-wrapper__aside">
                <div class="table-wrapp card">
                    <div class="card-ttl">
                        <h5>Roles List</h5>
                        <div class="dotsDD dropdown">
                            <a class="nav-link dropdown-toggle btn-icon no-arrow" href="#exampleInputEmail1" role="button" data-bs-toggle="dropdown" aria-expanded="false"> 
                                <i class="bi bi-three-dots-vertical"></i>
                            </a> 
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <router-link to="" v-if="can('Add Role')" class="dropdown-item" data-bs-toggle="modal"
                                        data-bs-target="#addRoleModal">
                                        <i class="bi bi-plus-circle"></i> Add New
                                    </router-link>
                                </li>
                            </ul>
                        </div>
                    </div>  
                    <div class="table-wrapp__inner">
                        <div class="tbl-top">
                            <div class="tbl-top__search">
                                <i class="bi bi-search"></i>
                                <roles-list-search @search="search" @resetSearch="resetList"></roles-list-search>
                            </div>
                        </div>
                        <pagination-nav :pagination-data="paginationData" @paginate="goToPage"></pagination-nav>
                        <div id="SuccessMessageEdit" style="display: none" class="alert alert-success">
                            <strong>Success! </strong>Role Successfully Updated.
                        </div>
                        <div id="ErrorMessageEdit" style="display: none" class="alert alert-danger">
                            <strong>Error! </strong>Something Went Wrong... Role not Updated.
                        </div>
                        <table id="tbl-roles" class="table table-striped table-bordered" cellspacing="0" width="100%">
                            <colgroup>
                                <col style="width: 10%" />
                                <col style="width: 70%" />
                                <col style="width: 20%" />
                            </colgroup>
                            <thead>
                                <tr>
                                    <th scope="col">ID</th>
                                    <th scope="col">Name</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(role, index) in roles" v-bind:key="index">
                                    <td>{{ role.id }}</td>
                                    <td>{{ role.name }}</td>
                                    <td>
                                        <router-link
                                        :to="{ name: 'assignPermissions', query: { id: role.id, name: role.name, page: encodedUrl } }"
                                        class="link-danger" v-if="can('Permissions')">Assign Permissions&nbsp;|</router-link>&nbsp;
                                        <button type="button" @click="openEditPopup(role)" class="link-danger"
                                        v-if="can('Edit Role')">Edit</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        <pagination-nav :pagination-data="paginationData" @paginate="goToPage"></pagination-nav>
                    </div>
                </div>
            </div>
            <!-- Edit Modal -->
            <div class="modal fade" id="editRoleModal" tabindex="-1" aria-labelledby="editRoleModalLabel"
                aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="editRoleModalLabel">Update Role</h5>
                        </div>
                        <div class="modal-body">
                            <form @submit.prevent="save">
                                <!-- Name input -->
                                <div class="form-outline mb-4 required">
                                    <label class="form-label" for="editName">Name:</label>
                                    <input autocomplete="off" type="text" id="editName" class="form-control form-control-sm"
                                    placeholder="Enter Name" v-model="selectedRole.name" />
                                </div>
                                <div id="invalidEditName" style="display: none;" class="invalid-feedback">Name is invalid</div>
                                <div class="text-center text-sm-start mt-4 pt-2">
                                    <button type="button" class="btn btn-danger btn-sm" @click="this.selectedRole = {}"
                                        style="padding-left: 2.5rem; padding-right: 2.5rem;"
                                        data-bs-dismiss="modal">Cancel</button> &nbsp;
                                    <button v-if="can('Edit Role')" type="submit" class="btn btn-primary btn-sm"
                                        style="padding-left: 2.5rem; padding-right: 2.5rem;">Save</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div> 

            <!-- Add Modal -->
            <div class="modal fade" id="addRoleModal" tabindex="-1" aria-labelledby="addRoleModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="addRoleModalLabel">Add New Role</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <RolesAdd @success="reloadRolesList(true)"></RolesAdd>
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
import NavSideBar from '../../components/NavSideBar.vue';
import PaginationNav from '../../components/PaginationNav.vue';
import AppFooter from '../../components/Footer.vue';
import RolesAdd from './RolesAdd.vue';
import RolesListSearch from './RolesListSearch.vue';
import { useCookies } from "vue3-cookies";
const { cookies } = useCookies();

export default {
    data() {
        return {
            selectedRole: {
                id: '',
                name: '',
            },
            roles: [],
            paginationUrl: '',
            paginationData: {},
            searchParams: {
                name: '',
            },
            pageUrl: '',
            encodedUrl: '',
            appUrl: process.env.MIX_APP_URL,
            validEditForm: true,
        };
    },
    components: {
        Navigation,
        NavSideBar,
        PaginationNav,
        RolesAdd,
        RolesListSearch,
        AppFooter
    },
    computed: {},
    beforeMount() {
        if (this.$route.query.page) {
            this.pageUrl = atob(this.$route.query.page);
            history.pushState({}, null, this.appUrl + this.$route.path + '#');
        }
    },
    mounted() {
        this.reloadRolesList();
    },
    methods: {
        validate() {
            this.validEditForm = this.selectedRole.name ? true : false;

            if (!this.validEditForm) {
                $('#invalidEditName').show();
            }
            return this.validEditForm;
        },

        async deleteRole() {
            this.gIndicator('start');
            try {
                // axios api call
                await axios({
                    method: 'DELETE',
                    url: this.$store.getters['getAppApiUrl'] + '/roles/' + this.selectedRole.id,
                    headers: {
                        'Authorization': 'Bearer ' + cookies.get('access_token')
                    }
                }).then((res) => {
                    this.users = res.data.data;
                    this.gIndicator('stop');
                }).catch(e => {
                    console.log('Error in deleteRole', e);
                });
            } catch (error) {
                console.log('Error in deleteRole api call', error);
            } finally {
                this.gIndicator('stop');
            }
        },
        goToPage(url) {
            if (url) {
                this.paginationUrl = url;
                this.reloadRolesList();
            }
        },
        async reloadRolesList(edit) {
            if(edit){
                this.pageUrl = atob(this.encodedUrl);
            }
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
                    this.roles = res.data.data;
                    this.paginationData = res.data;
                    this.gIndicator('stop');
                }).catch(e => {
                    console.log('Error in get roles api call', e);
                });
            } catch (error) {
                console.log('Error in get roles api call', error);
            } finally {
                this.gIndicator('stop');
                this.encodedUrl = btoa(this.pageUrl);
                this.pageUrl = '';
            }
        },
        openEditPopup(role) {
            this.selectedRole.id = role.id;
            this.selectedRole.name = role.name;
            $('#editRoleModal').modal('show');
        },
        async save() {
            if (this.validate()) {
                this.gIndicator('start');
                try {
                    // axios api call
                    await axios.patch(
                        this.$store.getters['getAppApiUrl'] + '/roles/' + this.selectedRole.id,
                        this.selectedRole,
                        {
                            headers: {
                                'Authorization': 'Bearer ' + cookies.get('access_token')
                            }
                        }
                    ).then(res => {
                        console.log('Role is updated successfully => ', res);
                        this.selectedRole = {};
                        $('#SuccessMessageEdit').show();
                        window.scroll({
                            top: 100,
                            left: 100,
                            behavior: "smooth",
                        });
                        setTimeout(function () {
                            $('#SuccessMessageEdit').hide();
                        }, 4000);
                    }).catch(e => {
                        if (e.response) {
                            let errorRes = JSON.parse(e.response.data.error);
                            console.log('here is my error response => ', errorRes);
                        }
                        $('#ErrorMessageEdit').show();
                        window.scroll({
                            top: 100,
                            left: 100,
                            behavior: "smooth",
                        });
                        setTimeout(function () {
                            $('#ErrorMessageEdit').hide();
                        }, 4000);
                    });
                } catch (error) {
                    console.log('Error in patch roles api call', error);
                    $('#ErrorMessageEdit').show();
                    window.scroll({
                        top: 100,
                        left: 100,
                        behavior: "smooth",
                    });
                    setTimeout(function () {
                        $('#ErrorMessageEdit').hide();
                    }, 4000);
                } finally {
                    this.reloadRolesList(true);
                    $('#editRoleModal').modal('hide');
                    this.gIndicator('stop');
                }
            } else {
                setTimeout(function () {
                    $('#invalidEditName').hide();
                }, 4000);
            }
        },

        // search functions start
        getPaginationUrl() {
            let returnValue = '';
            if (this.paginationUrl === '') {
                let url = this.$store.getters['getAppApiUrl'];
                returnValue = new URL(url + '/roles');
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
            this.reloadRolesList();
        },
        resetList(searchParams) {
            this.paginationUrl = '';
            this.searchParams.name = '';
            this.reloadRolesList();
        }
        // search functions end
    },
};
</script>
