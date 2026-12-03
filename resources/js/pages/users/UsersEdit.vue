<template>
    <section class="main-wrapper">
        <nav-side-bar></nav-side-bar>
        <div class="main-wrapper__container">
            <Navigation component-name="Users" route="/users" sub-component-name="Edit User" :sub-route="$route.fullPath"></Navigation>
            <div class="main-wrapper__aside">
                <div class="table-wrapp card">
                    <div class="card-ttl">
                        <h5>Edit User</h5>
                        <div class="float-right">
                            <router-link v-if="fromList" :to="'/users?page=' + page" class="btn btn-secondary" style="height: 35px;">Back</router-link>&nbsp;
                            <button v-else class="btn btn-primary" type="button" @click="prevPage()" style="height: 35px;">Back</button>&nbsp;
                            <router-link v-if="can('Users')" :to="'/users/view/' + userId + '?page=' + page"
                                class="btn btn-primary" style="height: 35px;">View</router-link>&nbsp;
                        </div>
                    </div>  
                    <div class="table-wrapp__inner"> 
                        <form @submit.prevent="save">
                            <Alert-error :form="form"><strong>Error! </strong>Problems with your input</Alert-error>
                            <div id="successMessage" style="display: none;" class="alert alert-success">
                                <strong>Success! </strong>User Saved Successfully.
                            </div>
                            <div class="row">
                                <div class="col-12 mb-3 required">
                                    <label for="name" class="form-label">Name</label>
                                    <input v-model="form.name" type="text" ref="name" id="name"
                                        class="form-control form-control" placeholder="Enter Name"
                                        @change="form.errors.clear('name')" />
                                    <HasError :form="form" field="name" />
                                </div>
                                <div class="col-12 mb-3 required">
                                    <label for="email" class="form-label">Email</label>
                                    <input v-model="form.email" type="email" ref="email" id="email"
                                        class="form-control form-control" placeholder="Enter a valid email address"
                                        @change="form.errors.clear('email')" />
                                    <HasError :form="form" field="email" />
                                </div>
                                <div class="col-12 mb-3">
                                    <label for="user" class="form-label">User Roles</label>
                                    <select v-model="form.role" class="form-select form-select" id="selectRole"
                                        @change="form.errors.clear('role')">
                                        <option v-for="(role, index) in roles" :key="index" v-bind:value="role.name">
                                            {{ role.name }}</option>
                                    </select>
                                    <HasError :form="form" field="role" />
                                </div>
                                <div class="col-12 d-flex justify-content-end"> 
                                    <button type="submit" class="btn btn-primary ms-3" v-if="can('Edit User')">Save</button>
                                </div>
                            </div>
                        </form>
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
import Form from 'vform';
import { HasError, AlertError } from 'vform/src/components/bootstrap5';
import { useCookies } from "vue3-cookies";
import NavSideBar from '../../components/NavSideBar.vue';
const { cookies } = useCookies();
export default {
    data() {
        return {
            userId: this.$route.params.id,
            form: new Form({
                name: '',
                email: '',
                role: null
            }),
            page: '',
            roles: [],
            fromList: false,
        };
    },
    components: {
        Navigation,
        AppFooter,
        HasError,
        AlertError,
        NavSideBar,
    },
    computed: {},
    beforeMount() {
        this.id = this.$route.params.id;
        if (this.$route.query.page) {
            this.fromList = true;
            this.page = this.$route.query.page;
        }
    },
    async mounted() {
        try {
            this.gIndicator('start');
            // axios api call
            await axios({
                method: 'GET',
                url: this.$store.getters['getAppApiUrl'] + '/user/' + this.$route.params.id,
                headers: {
                    'Authorization': 'Bearer ' + cookies.get('access_token')
                }
            }).then((res) => {
                this.form.name = res.data.data.name;
                this.form.email = res.data.data.email;
                this.form.role = res.data.data.rolename;
                this.getRolesFromDB();
                this.gIndicator('stop');
            }).catch(e => {
                console.log('Get user error', e);
            });
        } catch (error) {
            console.log('Users edit error', error);
        } finally {
            this.gIndicator('stop');
        }
    },
    methods: {
        prevPage() {
            this.$router.back();
        },
        async getRolesFromDB() {
            this.gIndicator('start');
            try {
                // axios api call
                await axios({
                    method: 'GET',
                    url: this.$store.getters['getAppApiUrl'] + '/roles' + '?dropdown=true',
                    headers: {
                        'Authorization': 'Bearer ' + cookies.get('access_token')
                    }
                }).then((res) => {
                    this.roles = res.data.data;
                    this.gIndicator('stop');
                }).catch(e => {
                    console.log('Error in get roles api call', e);
                });
            } catch (error) {
                console.log('Error in get roles api call', error);
            } finally {
                this.gIndicator('stop');
            }
        },
        async save() {
            try {
                this.gIndicator('start');
                // axios api call
                await this.form.patch(
                    this.$store.getters['getAppApiUrl'] + '/user/' + this.$route.params.id,
                    {
                        headers: {
                            'Authorization': 'Bearer ' + cookies.get('access_token')
                        }
                    }
                ).then(res => {
                    window.scroll(0, 0);
                    $('#successMessage').show();
                    setTimeout(function () {
                        $('#successMessage').hide();
                    }, 5000);
                }).catch(e => {
                    console.log('here is my error response => ', e);
                    this.focusErrorField(this.form);
                });
            } catch (error) {
                console.log('Error', error);
            } finally {
                this.gIndicator('stop');
            }
        }
    },
};
</script>