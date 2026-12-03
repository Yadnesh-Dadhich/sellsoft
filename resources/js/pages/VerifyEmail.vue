<template>
    <section class="vh-100">
        <div class="container-fluid h-custom">

            <div class="divider d-flex align-items-center my-4">
                <p class="text-center fw-bold mx-3 mb-0"></p>
            </div>
            
            <div class="row d-flex justify-content-center align-items-center h-100">
                <div class="col-md-9 col-lg-6 col-xl-5">
                    <div class="row p-3">
                        
                    </div>
                    <div class="row p-3">
                        
                    </div>
                </div>
                <div class="col-md-8 col-lg-6 col-xl-4 offset-xl-1 shadow-lg p-5 mb-5 bg-body rounded">

                    <div class="d-flex flex-row align-items-center justify-content-center justify-content-lg-start">
                        <p class="lead fw-bold mb-0 me-3">Email Verification</p>
                    </div>

                    <div class="alert alert-danger alert-dismissible fade show" role="alert" v-if="apiResponse.error">
                        {{ apiResponse.errorMessage }}
                    </div>
                    <div class="alert alert-success alert-dismissible fade show" role="alert" v-if="apiResponse.success">
                        {{ apiResponse.successMessage }}
                    </div>

                    <div class="divider d-flex align-items-center">
                        <p class="text-center fw-bold mx-3 mb-3"></p>
                    </div>

                    <div class="text-center text-lg-start mt-4 pt-2">
                        <p class="small fw-bold mt-2 pt-1 mb-0">Don't have an account? 
                            <router-link to="/register" class="link-danger">Register</router-link>
                        </p>
                        <p class="small fw-bold mt-2 pt-1 mb-0">Already have an account? 
                            <router-link to="/login" class="link-danger">Login</router-link>
                        </p>
                    </div>

                </div>
            </div>
        </div>
    </section>
</template>
<script>
	import { reactive, inject,ref, onMounted } from 'vue';
    import { useCookies } from "vue3-cookies";
	import axios from 'axios';
    import { useRouter } from 'vue-router';

    export default {
        data() {
            return {
                isPasswordChanged: false,
                apiResponse: {
                    error: false,
                    errorMessage: '',
                    success: false,
                    successMessage: ''
                },
                form: {
                    userPassword: '',
                    userConfirmPassword: '',
                    userEmail: '',
                    resetPasswordToken: ''
                }
            };
        },
        components: {},
        computed: {},
        async mounted() {
            try {
                let queryParams = 'email=' + encodeURI(this.$route.query.email) + '&token=' + encodeURI(this.$route.query.token);
                // axios api call
                await axios({
                    method: 'GET',
                    url: this.$store.getters['getAppApiUrl'] + '/validate-email-token?' + queryParams
                }).then((res) => {
                    this.apiResponse.success = false;
                    this.apiResponse.error = false;
                    if(!res.data.hasOwnProperty('email')) {
                        this.loadError('Invalid Token or Token is Expired');
                    }
                    if(res.data.hasOwnProperty('email')) {
                        this.loadSuccess('Email Verified.');
                    }
                }).catch(e => {
                    console.log('getLocationsFromServer error', e);
                });
            } catch (error) {
                console.log('Forgot password error', error);
            } finally {
                // this.gIndicator('stop');
            }
        },
        methods: {

            loadSuccess(message) {
                this.apiResponse.success = true;
                this.apiResponse.successMessage = message;
                this.apiResponse.error = false;
                this.apiResponse.errorMessage = '';
            },

            loadError(message) {
                this.apiResponse.success = false;
                this.apiResponse.successMessage = '';
                this.apiResponse.error = true;
                this.apiResponse.errorMessage = message;
            }
        },
    };
</script>
