<template>
    <section class="main-wrapper">
        <nav-side-bar></nav-side-bar>
        <div class="main-wrapper__container">
            <Navigation component-name="Users" route="/users" sub-component-name="Create User" :sub-route="$route.fullPath"></Navigation>
            <div class="main-wrapper__aside">
                <div class="table-wrapp card">
                    <div class="card-ttl">
                        <h5>Create User</h5>
                    </div>  
                    <div class="table-wrapp__inner"> 
                        <Alert-error :form="form"><strong>Error! </strong>Something Went Wrong</Alert-error>
                        <div id="successMessage" style="display: none;" class="alert alert-success">
                            <strong>Success! </strong>User Saved Successfully.
                        </div>
                        <form @submit.prevent="register">
                            <div class="row">
                                <div class="col-12 mb-3">
                                    <label for="user" class="form-label">User Roles</label>
                                    <select v-model="form.role" class="form-select form-select" id="selectRole"
                                        @change="form.errors.clear('role')">
                                        <option v-for="(role, index) in roles" :key="index" v-bind:value="role.name">
                                        {{ role.name }}</option>
                                    </select>
                                    <HasError :form="form" field="role" />
                                </div>
                                <div class="col-12 col-sm-6 mb-3 required">
                                    <label for="name" class="form-label">Name</label>
                                    <input v-model="form.name" type="text" ref="name" id="name"
                                        class="form-control form-control-sm" placeholder="Enter Name"
                                        @change="form.errors.clear('name')" />
                                    <HasError :form="form" field="name" />
                                </div>
                                <div class="col-12 col-sm-6 mb-3 required">
                                    <label for="email" class="form-label">Email</label>
                                    <input v-model="form.email" type="email" ref="email" id="email"
                                        class="form-control form-control-sm" placeholder="Enter a valid email address"
                                        @change="form.errors.clear('email')" />
                                    <HasError :form="form" field="email" />
                                </div>
                                <div class="col-12 col-sm-6 mb-3 required">
                                    <label for="password" class="form-label">Password</label>
                                    <input v-model="form.password" type="password" ref="password" id="password"
                                        class="form-control form-control-sm" placeholder="Enter password"
                                        @change="form.errors.clear('password')" />
                                    <HasError :form="form" field="password" />
                                </div>
                                <div class="col-12 col-sm-6 mb-3 required">
                                    <label for="password_confirmation" class="form-label">Confirm Password</label>
                                    <input v-model="form.password_confirmation" type="confirm password" id="password_confirmation"
                                        class="form-control form-control-sm" placeholder="Enter password confirmation"
                                        @change="form.errors.clear('password_confirmation')" />
                                    <HasError :form="form" field="password_confirmation" />
                                </div>
                                <div class="col-12 d-flex justify-content-end"> 
                                    <button type="button" class="btn btn-secondary" @click="prevPage()">Cancel</button>
                                    <button type="submit" class="btn btn-primary ms-3" v-if="can('Add User')">Save</button>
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
            form: new Form({
                name: '',
                email: '',
                password: '',
                password_confirmation: '',
                role: '',
            }),
            roles: [],
            selectedRole: null,
            formSaved: null,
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
    mounted() {
        this.getRolesFromDB()
    },
    beforeRouteLeave(to, from, next) {
        if (!this.formSaved) {
            if (confirm('All Unsaved Data Will Be Lost. Are You Sure You Want To Continue?')) {
                next();
            }
        } else {
            next();
        }
    },
    methods: {
        prevPage() {
            if (!this.formSaved) {
                if (confirm('All Unsaved Data Will Be Lost. Are You Sure You Want To Continue?')) {
                    this.$router.back();
                    this.formSaved = true;
                }
            } else {
                this.$router.back();
            }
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
        async register() {
            try {
                this.gIndicator('start');
                await this.form.post(
                    this.$store.getters['getAppApiUrl'] + '/register',
                    {
                        headers: {
                            'Authorization': 'Bearer ' + cookies.get('access_token')
                        }
                    }
                ).then(res => {
                    this.formSaved = true;
                    window.scroll(0, 0);
                    $('#successMessage').show();
                    setTimeout(function () {
                        $('#successMessage').hide();
                    }, 5000);
                    this.form.reset();
                }).catch(e => {
                    console.log('here is my error response => ', e);
                    this.focusErrorField(this.form);
                    this.formSaved = false;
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