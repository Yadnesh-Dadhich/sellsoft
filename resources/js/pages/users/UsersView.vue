<template>
    <section class="main-wrapper">
        <nav-side-bar></nav-side-bar>
        <div class="main-wrapper__container">
            <Navigation component-name="Users" route="/users" sub-component-name="View User" :sub-route="$route.fullPath"></Navigation>
            <div class="main-wrapper__aside">
                <div class="table-wrapp card">
                    <div class="card-ttl">
                        <h5>View User</h5>
                        <div class="float-right">
                            <router-link v-if="deleted && fromList" :to="'/users/deleted?page=' + page" class="btn btn-secondary" style="height: 35px;">Back</router-link>&nbsp;
                            <router-link v-else-if="fromList" :to="'/users?page=' + page" class="btn btn-secondary" style="height: 35px;">Back</router-link>&nbsp;
                            <button v-else class="btn btn-secondary" type="button" @click="prevPage()" style="height: 35px;">Back</button>&nbsp;
                            <router-link v-if="can('Edit User') && !deleted" :to="'/users/edit/' + userId + '?page=' + page" style="height: 35px;"
                                class="btn btn-primary">Edit</router-link>&nbsp;
                        </div>
                    </div>  
                    <div class="table-wrapp__inner"> 
                        <form>
                            <div class="row">
                                <div class="col-12 mb-3 required">
                                    <label for="name" class="form-label">Name</label>
                                    <input v-model="form.name" type="text" id="form3Example3"
                                        class="form-control form-control" placeholder="Enter Name" disabled />
                                </div>
                                <div class="col-12 mb-3 required">
                                    <label for="email" class="form-label">Email</label>
                                    <input v-model="form.email" type="email" id="form3Example3"
                                        class="form-control form-control" placeholder="Enter a valid email address"
                                    disabled />
                                </div>
                                <div class="col-12 mb-3">
                                    <label for="user" class="form-label">User Roles</label>
                                    <select v-model="form.role" class="form-select form-select" id="selectRole" disabled>
                                        <option v-for="(role, index) in roles" :key="index" v-bind:value="role.name">
                                            {{ role.name }}</option>
                                    </select>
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
import { useCookies } from "vue3-cookies";
import NavSideBar from '../../components/NavSideBar.vue';
const { cookies } = useCookies();
export default {
    data() {
        return {
            userId: this.$route.params.id,
            form: {
                name: '',
                email: '',
                role: null
            },
            page: '',
            roles: [],
            deleted: this.$route.meta.deleted,
            fromList: false,
        };
    },
    components: {
        Navigation,
        AppFooter,
        NavSideBar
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
                this.getRolesFromDB();
                this.form.name = res.data.data.name;
                this.form.email = res.data.data.email;
                this.form.role = res.data.data.rolename;
                this.gIndicator('stop');
            }).catch(e => {
                console.log('getLocationsFromServer error', e);
            });
        } catch (error) {
            console.log('Users view error', error);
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
    },
};
</script>