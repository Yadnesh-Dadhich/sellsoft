<template>
    <section class="main-wrapper">
        <nav-side-bar></nav-side-bar>
        <div class="main-wrapper__container">
            <Navigation component-name="Roles List" route="/roles" sub-component-name="Assign Permissions" :sub-route="$route.fullPath"></Navigation>
            <div class="main-wrapper__aside">
                <div class="table-wrapp card">
                    <div class="card-ttl">
                        <h5>Role Name&nbsp;:&nbsp;{{ selectedRole.name }}</h5>
                        <div class="float-right">
                            <router-link v-if="fromList" :to="'/roles?page=' + page" class="btn btn-primary btn-sm"
                                style="height: 35px;">Back</router-link>&nbsp;
                            <button v-else class="btn btn-primary btn-sm" @click="prevPage()"
                                style="height: 35px;">Back</button>&nbsp;
                        </div>
                    </div>  
                    <div class="table-wrapp__inner">
                        <div class="tbl-top">
                            <div class="tbl-top__search">
                                <i class="bi bi-search"></i>
                                <roles-list-search @search="search" @resetSearch="resetList"></roles-list-search>
                            </div>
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
                                <tr v-for="(permission, index) in permissions" v-bind:key="index">
                                    <td>{{ permission.id }}</td>
                                    <td>{{ permission.name }}</td>
                                    <td>
                                        <input type="checkbox" v-model="permission.checked" :checked="permission.checked"
                                            @change="togglePermission(permission)">
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <app-footer></app-footer>
        </div>
    </section>
</template>
<script>
import Navigation from '../../components/Navigation.vue';
import RolesListSearch from './RolesListSearch.vue';
import AppFooter from '../../components/Footer.vue';
import { useCookies } from "vue3-cookies";
import NavSideBar from '../../components/NavSideBar.vue';
const { cookies } = useCookies();

export default {
    data() {
        return {
            selectedRole: {
                id: '',
                name: '',
            },
            permissions: [],
            rolePermissions: [],
            selectedPermission: null,
            pageUrl: '',
            searchParams: {},
            page: '',
        };
    },
    components: {
        Navigation,
        AppFooter,
        RolesListSearch,
        NavSideBar,
    },
    computed: {},
    beforeMount() {
        if (this.$route.query.page) {
            this.fromList = true;
            this.page = this.$route.query.page;
        }
    },
    async mounted() {
        this.selectedRole.id = this.$route.query.id;
        this.selectedRole.name = this.$route.query.name;
        await this.allPermissions();
    },
    methods: {
        togglePermission(permission) {
            try {
                this.selectedPermission = permission.name;
                if (permission.checked) {
                    this.assignPermissionToRole();
                }
                if (!permission.checked) {
                    this.removePermissionFromRole(permission.name)
                }

            } catch (error) {
                console.log('Error', error);
            } finally {
                this.selectedPermission = null;
            }

        },
        async allPermissions() {
            try {
                await this.getListOfAllPermissions();
                await this.getListOfAssignedPermissions();
                for (var i = 0; i < this.permissions.length; i++) {
                    for (var j = 0; j < this.rolePermissions.length; j++) {
                        if (this.permissions[i].name == this.rolePermissions[j]) {
                            this.permissions[i].checked = true;
                            break;
                        } else {
                            this.permissions[i].checked = false;
                        }
                    }
                }
                console.log('Permiissions calls', this.rolePermissions);
                console.log('ALL PERMISSIONS', this.permissions);
            } catch (error) {
                console.log('Error', error);
            }
        },
        async getListOfAllPermissions() {
            this.gIndicator('start');
            try {
                // axios api call
                await axios({
                    method: 'GET',
                    url: this.getPageUrlAndQueryParams(),
                    headers: {
                        'Authorization': 'Bearer ' + cookies.get('access_token')
                    }
                }).then((res) => {
                    this.permissions = res.data.data;
                    console.log('permissions', this.permissions);
                }).catch(e => {
                    console.log('Error in get permissions api call', e);
                });
            } catch (error) {
                console.log('Error in get permissions api call', error);
            } finally {
                this.gIndicator('stop');
            }
        },
        async getListOfAssignedPermissions() {
            this.gIndicator('start');
            try {
                // axios api call
                await axios({
                    method: 'GET',
                    url: this.$store.getters['getAppApiUrl'] + '/permissions-by-role-name/' + this.selectedRole.name,
                    headers: {
                        'Authorization': 'Bearer ' + cookies.get('access_token')
                    }
                }).then((res) => {
                    this.rolePermissions = res.data.data;
                    console.log('rolePermission', this.rolePermissions);
                }).catch(e => {
                    console.log('Error in get permissions api call', e);
                });
            } catch (error) {
                console.log('Error');
            } finally {
                this.gIndicator('stop');
            }
        },
        async assignPermissionToRole() {
            this.gIndicator('start');
            try {
                console.log('selected permission', this.selectedPermission);
                console.log('selected role', this.selectedRole.name);
                const payload = {
                    selected_permission: this.selectedPermission,
                    selected_role: this.selectedRole.name
                }
                await axios.post(
                    this.$store.getters['getAppApiUrl'] + '/roles/assign-permission', payload,
                    {
                        headers: {
                            'Authorization': 'Bearer ' + cookies.get('access_token')
                        }
                    }
                ).then(res => {
                    this.allPermissions();
                }).catch(e => {
                    if (e.response) {
                        let errorRes = JSON.parse(e.response.data.error);
                        console.log('here is my error response => ', errorRes);
                    }
                });
            } catch (error) {
                console.log('Error', error);
            } finally {
                this.gIndicator('stop');
            }
        },
        async removePermissionFromRole(permission) {
            this.gIndicator('start');
            try {
                const payload = {
                    selected_permission: permission,
                    selected_role: this.selectedRole.name
                }
                await axios.post(
                    this.$store.getters['getAppApiUrl'] + '/roles/remove-permission', payload,
                    {
                        headers: {
                            'Authorization': 'Bearer ' + cookies.get('access_token')
                        }
                    }
                ).then(res => {
                    this.allPermissions();
                }).catch(e => {
                    if (e.response) {
                        let errorRes = JSON.parse(e.response.data.error);
                        console.log('here is my error response => ', errorRes);
                    }
                });
            } catch (error) {
                console.log('Error', error);
            } finally {
                this.gIndicator('stop');
            }
        },

        getPageUrl() {
            let returnValue = '';
            if (this.pageUrl === '') {
                let url = this.$store.getters['getAppApiUrl'];
                returnValue = new URL(url + '/permissions/all');
            } else {
                returnValue = this.pageUrl
            }
            return returnValue;
        },

        getPageUrlAndQueryParams() {
            let queryParams = null;
            if (this.searchParams.hasOwnProperty('name')) {
                this.pageUrl = this.getPageUrl();
                queryParams = new URLSearchParams(this.searchParams);
                console.log('this.pageUrl', this.pageUrl);
                if (this.pageUrl.search.includes("?")) {
                    return this.getPageUrl() + '&' + queryParams.toString();
                } else {
                    return this.getPageUrl() + '?' + queryParams.toString();
                }
            } else {
                return this.getPageUrl();
            }
        },

        search(searchParams) {
            console.log('searchParams', searchParams);
            this.pageUrl = '';
            this.searchParams = searchParams;
            this.allPermissions();
        },
        resetList(searchParams) {
            console.log('searchParams', searchParams);
            this.pageUrl = '';
            this.searchParams = '';
            this.allPermissions();
        }
        // search functions end
    },
}
</script>