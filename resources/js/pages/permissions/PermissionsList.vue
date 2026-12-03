<template>
    <section class="main-wrapper">
        <nav-side-bar></nav-side-bar>
        <div class="main-wrapper__container">
            <Navigation component-name="Permissions List" :route="$route.fullPath"></Navigation>
            <div class="main-wrapper__aside">
                <div class="table-wrapp card">
                    <div class="card-ttl">
                        <h5>Permissions List</h5>
                        <div class="dotsDD dropdown">
                            <a class="nav-link dropdown-toggle btn-icon no-arrow" href="#exampleInputEmail1" role="button" data-bs-toggle="dropdown" aria-expanded="false"> 
                                <i class="bi bi-three-dots-vertical"></i>
                            </a> 
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <router-link class="dropdown-item" to="" data-bs-toggle="modal"
                                        data-bs-target="#addPermissionsModal" v-if="can('Permissions')">
                                        <i class="bi bi-plus-circle"></i>Add New
                                    </router-link>
                                </li>
                                <li>
                                    <router-link class="dropdown-item" to="" data-bs-toggle="modal"
                                        data-bs-target="#multiDeleteModal" v-if="can('Permissions')">
                                        <i class="bi bi-trash3"></i>Multiple Delete
                                    </router-link>
                                </li>
                            </ul>
                        </div>
                    </div>  
                    <div class="table-wrapp__inner">
                        <div class="tbl-top">
                            <div class="tbl-top__search">
                                <i class="bi bi-search"></i>
                                <permissions-list-search @search="search" @resetSearch="resetPermissionsList"></permissions-list-search>
                            </div>
                        </div>
                        <pagination-nav :pagination-data="paginationData" @paginate="goToPage"></pagination-nav>
                        <div id="SuccessMessageEdit" style="display: none" class="alert alert-success">
                            <strong>Success! </strong>Permission Successfully Updated.
                        </div>
                        <div id="ErrorMessageEdit" style="display: none" class="alert alert-danger">
                            <strong>Error! </strong>Something Went Wrong... Permission not Updated.
                        </div>
                        <div id="SuccessMessageDelete" style="display: none" class="alert alert-success">
                            <strong>Success! </strong>Permission Successfully Deleted.
                        </div>
                        <div id="ErrorMessageDelete" style="display: none" class="alert alert-danger">
                            <strong>Error! </strong>Something Went Wrong... Permission not Deleted.
                        </div>
                        <table id="tbl-permissions" class="table table-striped table-bordered" cellspacing="0" width="100%">
                            <thead>
                                <tr>
                                    <th><input type="checkbox" name="checkAll" v-model="isCheckAll" @click="checkAll"></th>
                                    <th>ID</th>
                                    <th width="80%">Name</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(permission, index) in permissions" v-bind:key="index">
                                    <td>
                                        <input type='checkbox' v-bind:value="permission.id" v-model="checkboxIds"
                                        @change="updateCheckall" />
                                    </td>
                                    <td>{{ permission.id }}</td>
                                    <td>{{ permission.name }}</td>
                                    <td>
                                        <router-link to="" class="btn-view" v-if="can('Permissions')"
                                            @click="openModal(permission.id, permission.name, 'edit')">
                                            <i class="bi bi-pencil"></i>
                                        </router-link>&nbsp;&nbsp;
                                        <router-link to="" class="btn-view" v-if="can('Permissions')"
                                            @click="openModal(permission.id, permission.name, 'delete')">
                                            <i class="bi bi-trash3"></i>
                                        </router-link>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        <pagination-nav :pagination-data="paginationData" @paginate="goToPage"></pagination-nav>
                    </div>
                </div>
            </div>
            <!--Permission Add Modal -->
            <div class="modal fade" id="addPermissionsModal" tabindex="-1" aria-labelledby="addPermissionsModalLabel"
                aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="addPermissionsModalLabel">Add New Permissions</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <PermissionsAdd @success="reloadPermissionsList"></PermissionsAdd>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Permission Edit Modal -->
            <div class="modal fade" id="editPermissionsModal" tabindex="-1" aria-labelledby="editPermissionsModalLabel"
                aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="editPermissionsModalLabel">Edit Permissions</h5>
                        </div>
                        <div class="modal-body">
                            <div class="row d-flex justify-content-left align-items-left h-100">
                                <div class="row mb-3">
                                    <form @submit.prevent="update(editForm.permissionId)">
                                        <!-- Name input -->
                                        <div class="form-outline mb-4 required">
                                            <label class="form-label" for="form3Example3">Name:</label>
                                            <input autocomplete="off" v-model="editForm.permissionName" type="text"
                                            id="form3Example3" class="form-control form-control-lg"
                                            placeholder="Enter Name" />
                                        </div>
                                        <div id="invalidEditName" style="display: none;" class="invalid-feedback">Name is
                                            invalid
                                        </div>
                                        <div class="text-center text-lg-start mt-4 pt-2">
                                            <button type="submit" class="btn btn-primary btn-sm"
                                            style="padding-left: 2.5rem; padding-right: 2.5rem;">Update</button>&nbsp;
                                            <button type="button" class="btn btn-danger btn-sm"
                                            style="padding-left: 2.5rem; padding-right: 2.5rem;" data-bs-dismiss="modal"
                                            @click="editForm = {}">Close</button>
                                        </div> 
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Permissions Delete Modal -->
            <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="deleteModalLabel">DELETE Permission</h5>
                        </div>
                        <div class="modal-body">
                            <h5>Are you sure, you want to <u style="color: red;">DELETE</u> <b>"{{ editForm.permissionName
                                    }}"</b> Permission?</h5>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"
                            @click="editForm = {}">Close</button>
                            <button type="button" class="btn btn-danger"
                                @click="deletePermission(editForm.permissionId)">Delete</button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Permissions Multiple Delete Modal -->
            <div class="modal fade" id="multiDeleteModal" tabindex="-1" aria-labelledby="multiDeleteModalLabel"
                aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="multiDeleteModalLabel">DELETE Permissions</h5>
                        </div>
                        <div class="modal-body">
                            <h5 v-if="checkboxIds.length > 0">Are you sure, you want to <u style="color: red;">DELETE</u> Following Permission?</h5>
                            <h5 v-else>Please select one or more permissions to delete?</h5>
                            <div v-for="(id, index) in checkboxIds" v-bind:key="index">
                                <div v-for="(permission, index2) in permissions" v-bind:key="index2">
                                    <ul v-if="id == permission.id">
                                        <li>
                                            <h6>{{ permission.name }}</h6>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"
                                @click="editForm = {}">Close</button>
                            <button type="button" v-if="checkboxIds.length > 0" class="btn btn-danger" @click="multiDelete()">Delete</button>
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
import AppFooter from '../../components/Footer.vue'
import PaginationNav from '../../components/PaginationNav.vue';
import PermissionsAdd from './PermissionsAdd.vue';
import PermissionsListSearch from './PermissionsListSearch.vue';
import { useCookies } from "vue3-cookies";
import NavSideBar from '../../components/NavSideBar.vue';
const { cookies } = useCookies();
export default {
    data() {
        return {
            selectedPermission: {},
            permissions: [],
            paginationUrl: '',
            searchParams: {
                name: '',
            },
            isCheckAll: false,
            paginationData: {},
            checkboxIds: [],
            editForm: {
                permissionId: '',
                permissionName: ''
            },
            validEditForm: true,
        };
    },
    components: {
        Navigation,
        AppFooter,
        PaginationNav,
        PermissionsAdd,
        PermissionsListSearch,
        NavSideBar
    },
    computed: {},
    mounted() {
        this.reloadPermissionsList();
    },
    methods: {
        validate() {
            this.validEditForm = this.editForm.permissionName ? true : false;

            if (!this.validEditForm) {
                $('#invalidEditName').show();
            }
            return this.validEditForm;
        },
        openModal(id, name, modal) {
            this.editForm.permissionId = id;
            this.editForm.permissionName = name;
            if (modal === 'edit') {
                $('#editPermissionsModal').modal('show');
            }
            if (modal === 'delete') {
                $('#deleteModal').modal('show');
            }
        },
        async update(id) {
            if (this.validate()) {
                this.gIndicator('start');
                try {
                    await axios.patch(
                        this.$store.getters['getAppApiUrl'] + '/permissions/' + id, this.editForm,
                        {
                            headers: {
                                'Authorization': 'Bearer ' + cookies.get('access_token')
                            }
                        }
                    ).then(res => {
                        this.editForm = {};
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
                        console.log('Error in edit api call', e);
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
                    console.log('Error', error);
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
                    this.reloadPermissionsList();
                    this.gIndicator('stop');
                    $('#editPermissionsModal').modal('hide');
                }
            } else {
                setTimeout(function () {
                    $('#invalidEditName').hide();
                }, 4000);
            }
        },
        async deletePermission(id) {
            this.gIndicator('start');
            try {
                await axios.delete(
                    this.$store.getters['getAppApiUrl'] + '/permissions/' + id,
                    {
                        headers: {
                            'Authorization': 'Bearer ' + cookies.get('access_token')
                        }
                    }
                ).then(res => {
                    this.editForm = {};
                    $('#SuccessMessageDelete').show();
                    window.scroll({
                        top: 100,
                        left: 100,
                        behavior: "smooth",
                    });
                    setTimeout(function () {
                        $('#SuccessMessageDelete').hide();
                    }, 4000);
                }).catch(e => {
                    console.log('Error in delete api call', e);
                    $('#ErrorMessageDelete').show();
                    window.scroll({
                        top: 100,
                        left: 100,
                        behavior: "smooth",
                    });
                    setTimeout(function () {
                        $('#ErrorMessageDelete').hide();
                    }, 4000);
                });
            } catch (error) {
                console.log('Error', error);
                $('#ErrorMessageDelete').show();
                window.scroll({
                    top: 100,
                    left: 100,
                    behavior: "smooth",
                });
                setTimeout(function () {
                    $('#ErrorMessageDelete').hide();
                }, 4000);
            } finally {
                this.reloadPermissionsList();
                this.gIndicator('stop');
                $('#deleteModal').modal('hide');
            }
        },

        async multiDelete() {
            this.gIndicator('start');
            try {
                await axios.post(
                    this.$store.getters['getAppApiUrl'] + '/permissions/multi-delete', this.checkboxIds,
                    {
                        headers: {
                            'Authorization': 'Bearer ' + cookies.get('access_token')
                        }
                    }
                ).then(res => {
                    this.checkboxIds = [];
                    $('#SuccessMessageDelete').show();
                    window.scroll({
                        top: 100,
                        left: 100,
                        behavior: "smooth",
                    });
                    setTimeout(function () {
                        $('#SuccessMessageDelete').hide();
                    }, 4000);
                }).catch(e => {
                    console.log('Error in delete api call', e);
                    $('#ErrorMessageDelete').show();
                    window.scroll({
                        top: 100,
                        left: 100,
                        behavior: "smooth",
                    });
                    setTimeout(function () {
                        $('#ErrorMessageDelete').hide();
                    }, 4000);
                });
            } catch (error) {
                console.log('Error', error);
                $('#ErrorMessageDelete').show();
                window.scroll({
                    top: 100,
                    left: 100,
                    behavior: "smooth",
                });
                setTimeout(function () {
                    $('#ErrorMessageDelete').hide();
                }, 4000);
            } finally {
                this.reloadPermissionsList();
                this.gIndicator('stop');
                $('#multiDeleteModal').modal('hide');
            }
        },

        goToPage(url) {
            if (url) {
                this.paginationUrl = url;
                this.reloadPermissionsList();
            }
        },

        async reloadPermissionsList() {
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
                    this.permissions = res.data.data;
                    this.paginationData = res.data;
                    if(this.paginationData.data.length <= 0 && this.paginationData.total != 0){
                        this.paginationUrl.href = this.paginationData.last_page_url;
                        this.reloadPermissionsList();
                    }
                    this.gIndicator('stop');
                }).catch(e => {
                    console.log('Error in get permissions api call', e);
                });
            } catch (error) {
                console.log('Error in get permissions api call', error);
            } finally {
                this.gIndicator('stop');
            }
        },

        getPaginationUrl() {
            let returnValue = '';
            if (this.paginationUrl === '') {
                let url = this.$store.getters['getAppApiUrl'];
                returnValue = new URL(url + '/permissions');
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
                    return this.getPaginationUrl() + '&' + queryParams.toString();
                } else {
                    return this.getPaginationUrl() + '?' + queryParams.toString();
                }
            } else {
                return this.getPaginationUrl();
            }
        },

        search(searchParams) {
            this.paginationUrl = '';
            this.searchParams.name = searchParams.name;
            this.reloadPermissionsList();
        },

        resetPermissionsList(searchParams) {
            this.paginationUrl = '';
            this.searchParams.name = '';
            if (this.isCheckAll) { this.checkAll(); }
            this.reloadPermissionsList();
        },

        checkAll() {
            this.checkboxIds = [];
            this.isCheckAll = !this.isCheckAll;
            if (this.isCheckAll) {
                for (let i = 0; i < this.permissions.length; i++) {
                    this.checkboxIds.push(this.permissions[i].id);
                }
            }
        },

        updateCheckall() {
            this.isCheckAll = this.permissions.length == this.checkboxIds.length ? true : false;
        }
    },
};
</script>
