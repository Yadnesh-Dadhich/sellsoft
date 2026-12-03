<template>
    <section class="main-wrapper">
        <nav-side-bar></nav-side-bar>
        <div class="main-wrapper__container">
            <Navigation component-name="My Profile" :route="$route.fullPath"></Navigation>
            <div class="main-wrapper__aside">
                <div class="table-wrapp card">
                    <div class="card-ttl">
                        <h5>My Profile</h5>
                        <button class="btn btn-primary btn-sm" @click="prevPage()" style="height: 35px;">Back</button>
                    </div>  
                    <div class="table-wrapp__inner"> 
                        <div class="row d-flex justify-content-left align-items-left h-100">
                            <div class="row mb-3">
                                <div class="col-sm-4 themed-grid-col">
                                    <p class="h5">Name:</p>
                                </div>
                                <div class="col-sm-4 themed-grid-col">
                                    <p class="h5">{{ myProfile.name }}</p>
                                </div>
                                <div class="col-sm-4 themed-grid-col"></div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-sm-4 themed-grid-col">
                                    <p class="h5">Email:</p>
                                </div>
                                <div class="col-sm-4 themed-grid-col">
                                    <p class="h5">{{ myProfile.email }}</p>
                                </div>
                                <div class="col-sm-4 themed-grid-col"></div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-sm-4 themed-grid-col">
                                    <p class="h5">Password:</p>
                                </div>
                                <div class="col-sm-4 themed-grid-col">
                                    <button type="button" class="btn btn-success" @click="openChangePasswordPopup">Change
                                        Password</button>
                                </div>
                                <div class="col-sm-4 themed-grid-col"></div>
                            </div>
                        </div>
                    </div> 
                </div>
            </div>
            <change-password></change-password>
            <app-footer></app-footer>
        </div>
    </section>
</template>

<script>
import Navigation from '../../components/Navigation.vue';
import AppFooter from '../../components/Footer.vue';
import ChangePassword from './ChangePassword.vue';
import { useCookies } from "vue3-cookies";
import NavSideBar from '../../components/NavSideBar.vue';
const { cookies } = useCookies();
export default {
    data() {
        return {
            myProfile: {}
        };
    },
    components: {
        Navigation,
        AppFooter,
        ChangePassword,
        NavSideBar
    },
    computed: {},
    async mounted() {
        try {
            this.gIndicator('start');
            // axios api call
            await axios({
                method: 'GET',
                url: this.$store.getters['getAppApiUrl'] + '/user/my-profile',
                headers: {
                    'Authorization': 'Bearer ' + cookies.get('access_token')
                }
            }).then((res) => {
                this.myProfile = res.data.data;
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
        openChangePasswordPopup() {
            $('#changePasswordModal').modal('show');
        }
    },
};
</script>