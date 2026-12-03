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

                    <div class="alert alert-danger alert-dismissible fade show" role="alert" v-if="apiResponse.error">
                        {{ apiResponse.errorMessage }}
                    </div>
                    <div class="alert alert-success alert-dismissible fade show" role="alert" v-if="apiResponse.success">
                        {{ apiResponse.successMessage }}
                    </div>

                    <form @submit.prevent="resetPasswordSubmit">

                        <div class="d-flex flex-row align-items-center justify-content-center justify-content-lg-start">
                            <p class="lead fw-bold mb-0 me-3">Reset Password</p>
                        </div>

                        <div class="divider d-flex align-items-center">
                            <p class="text-center fw-bold mx-3 mb-3"></p>
                        </div>

                        <!-- New Password input -->
                        <div class="form-outline mb-4">
                            <label class="form-label" for="form3Example3">New Password</label>
                            <input v-model="form.userPassword" type="password" id="newPassword"
                                class="form-control form-control-lg" />
                        </div>

                        <!-- New Confirm Password input -->
                        <div class="form-outline mb-3">
                            <label class="form-label" for="newConfirmPassword">Confirm Password</label>
                            <input v-model="form.userConfirmPassword" type="password" id="newConfirmPassword"
                                class="form-control form-control-lg" />
                        </div>

                        <div class="text-center text-lg-start mt-4 pt-2">
                            <button type="submit" class="btn btn-primary btn-lg"
                                style="padding-left: 2.5rem; padding-right: 2.5rem;">Submit</button>

                            <p class="small fw-bold mt-2 pt-1 mb-0">Don't have an account?
                                <router-link to="/register" class="link-danger">Register</router-link>
                            </p>
                            <p class="small fw-bold mt-2 pt-1 mb-0">Already have an account?
                                <router-link to="/login" class="link-danger">Login</router-link>
                            </p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</template>
<script>
import { reactive, inject, ref, onMounted } from 'vue';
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
                url: '/validate-password-token?' + queryParams
            }).then((res) => {
                this.apiResponse.success = false;
                this.apiResponse.error = false;
                if (!res.data.hasOwnProperty('email')) {
                    this.loadError('Invalid Token or Token is Expired');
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
        isValidPassword() {
            let returnValue = false;
            this.apiResponse.error = false;
            this.apiResponse.errorMessage = '';

            if (this.form.userPassword.length < 6 || this.form.userConfirmPassword.length < 6) {
                this.apiResponse.error = true;
                this.loadError("Password must be 6 characters long");
            } else if (this.form.userPassword !== this.form.userConfirmPassword) {
                this.loadError("Password field and Confirm Password is not matching.");
            } else {
                returnValue = true;
            }
            return returnValue;
        },

        async resetPasswordSubmit() {
            try {
                if (this.isValidPassword() && !this.isPasswordChanged) {
                    this.form.userEmail = encodeURI(this.$route.query.email);
                    this.form.resetPasswordToken = encodeURI(this.$route.query.token);
                    // axios api call
                    await axios.patch(
                        this.$store.getters['getAppApiUrl'] + '/reset-password',
                        this.form,
                        {
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json'
                            }
                        }
                    ).then(res => {
                        if (res.data.data && res.data.data.hasOwnProperty('email')) {
                            this.isPasswordChanged = true;
                            this.loadSuccess('Password changed Successfully.');
                        } else {
                            this.isPasswordChanged = false;
                            this.loadError('Invalid Token or Token is Expired.');
                        }
                    }).catch(e => {
                        if (e.response) {
                            let errorRes = JSON.parse(e.response.data.error);
                            console.log('here is my error response => ', errorRes);
                        }
                    });
                } else if (this.isPasswordChanged) {
                    this.loadSuccess('Password is already changed.');
                }
            } catch (error) {
                console.log('Reset password error', error);
            } finally {
                // this.gIndicator('stop');
            }
        },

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
