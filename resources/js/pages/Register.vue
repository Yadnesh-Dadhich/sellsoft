<template>
    <section class="vh-100">
        <div class="container-fluid h-custom">

            <div class="divider d-flex align-items-center my-4">
                <p class="text-center fw-bold mx-3 mb-0"></p>
            </div>

            <div class="row d-flex justify-content-center align-items-center h-100">
                <div class="col-md-9 col-lg-6 col-xl-5">

                </div>
                <div class="col-md-8 col-lg-6 col-xl-4 offset-xl-1 shadow-lg p-5 mb-5 bg-body rounded">
                    <form @submit.prevent="register">

                        <div class="d-flex flex-row align-items-center justify-content-center justify-content-lg-start">
                            <p class="lead fw-bold mb-0 me-3">Register</p>
                        </div>

                        <div class="divider d-flex align-items-center my-4">
                            <p class="text-center fw-bold mx-3 mb-0"></p>
                        </div>

                        <!-- Name input -->
                        <div class="form-outline mb-4">
                            <label class="form-label" for="form3Example3">Name</label>
                            <input v-model.trim="form.name" type="text" class="form-control form-control-lg"
                                placeholder="Enter Name" @blur="validateForm" />
                            <div class="alert alert-danger alert-dismissible fade show" role="alert"
                                v-if="!formValidation.name.isValid">
                                {{ formValidation.name.errorMessage }}
                            </div>
                        </div>

                        <!-- Email input -->
                        <div class="form-outline mb-4">
                            <label class="form-label" for="form3Example3">Email address</label>
                            <input v-model.trim="form.email" type="email" class="form-control form-control-lg"
                                placeholder="Enter a valid email address" @blur="validateForm" />
                            <div class="alert alert-danger alert-dismissible fade show" role="alert"
                                v-if="!formValidation.email.isValid">
                                {{ formValidation.email.errorMessage }}
                            </div>
                        </div>

                        <!-- Password input -->
                        <div class="form-outline mb-3">
                            <label class="form-label" for="form3Example4">Password</label>
                            <input v-model.trim="form.password" type="password" class="form-control form-control-lg"
                                placeholder="Enter password" @blur="validateForm" />
                            <div class="alert alert-danger alert-dismissible fade show" role="alert"
                                v-if="!formValidation.password.isValid">
                                {{ formValidation.password.errorMessage }}
                            </div>
                        </div>

                        <!-- Password Confirmation input -->
                        <div class="form-outline mb-3">
                            <label class="form-label" for="form3Example4">Confirm Password</label>
                            <input v-model.trim="form.password_confirmation" type="password"
                                class="form-control form-control-lg" placeholder="Enter password confirmation"
                                @blur="validateForm" />
                            <div class="alert alert-danger alert-dismissible fade show" role="alert"
                                v-if="!formValidation.password_confirmation.isValid">
                                {{ formValidation.password_confirmation.errorMessage }}
                            </div>
                        </div>

                        <div class="text-center text-lg-start mt-4 pt-2">
                            <button type="submit" class="btn btn-primary btn-lg"
                                style="padding-left: 2.5rem; padding-right: 2.5rem;">Register</button>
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
import { useCookies } from "vue3-cookies";
const { cookies } = useCookies();
export default {
    data() {
        return {
            form: {
                name: '',
                email: '',
                password: '',
                password_confirmation: ''
            },
            formValidation: {
                name: {
                    isValid: true,
                    errorMessage: "Please enter valid Name."
                },
                email: {
                    isValid: true,
                    errorMessage: "Please enter valid Email."
                },
                password: {
                    isValid: true,
                    errorMessage: "Please enter valid Password."
                },
                password_confirmation: {
                    isValid: true,
                    errorMessage: "Please enter valid Confirm Password."
                },
            }
        };
    },
    components: {},
    computed: {},
    mounted() { },
    methods: {
        async resetErrorMessages() {
            this.formValidation.name.isValid = true;
            this.formValidation.email.isValid = true;
            this.formValidation.password.isValid = true;
            this.formValidation.password_confirmation.isValid = true;
        },

        validateForm() {
            let isValidForm = true;
            if (this.form.name === '') {
                this.formValidation.name.isValid = false;
                this.formValidation.name.errorMessage = "Please enter Valid Name.";
                isValidForm = false;
            } else {
                this.formValidation.name.isValid = true;
                this.formValidation.name.errorMessage = "";
            }

            if (this.form.email === '') {
                this.formValidation.email.isValid = false;
                this.formValidation.email.errorMessage = "Please enter Valid Email.";
                isValidForm = false;
            } else {
                this.formValidation.email.isValid = true;
                this.formValidation.email.errorMessage = "";
            }

            if (this.form.password === '') {
                this.formValidation.password.isValid = false;
                this.formValidation.password.errorMessage = "Please enter Valid Password.";
                isValidForm = false;
            } else {
                this.formValidation.password.isValid = true;
                this.formValidation.password.errorMessage = "";
            }

            if (this.form.password !== '' && this.form.password.length < 8) {
                this.formValidation.password.isValid = false;
                this.formValidation.password.errorMessage = "Minimum 8 characters required.";
                isValidForm = false;
            } else {
                this.formValidation.password_confirmation.isValid = true;
                this.formValidation.password_confirmation.errorMessage = "";
            }

            if (this.form.password !== this.form.password_confirmation) {
                this.formValidation.password_confirmation.isValid = false;
                this.formValidation.password_confirmation.errorMessage = "Password and Confirm Password not matching.";
                isValidForm = false;
            } else {
                this.formValidation.password_confirmation.isValid = true;
                this.formValidation.password_confirmation.errorMessage = "";
            }

            return isValidForm;
        },

        async register() {
            if (this.validateForm()) {
                await axios.post(
                    this.$store.getters['getAppApiUrl'] + '/register', this.form,
                    {
                        headers: {
                            'Authorization': 'Bearer' + cookies.get('access_token')
                        }
                    }
                ).then(res => {
                    console.log('User is registered successfully => ', res);
                }).catch(e => {
                    if (e.response) {
                        this.resetErrorMessages();
                        let errorRes = JSON.parse(e.response.data.error);
                        if (errorRes.hasOwnProperty('email') && errorRes.email[0].length) {
                            this.formValidation.email.isValid = false;
                            this.formValidation.email.errorMessage = errorRes.email[0];
                        }
                        if (errorRes.hasOwnProperty('name') && errorRes.name[0].length) {
                            this.formValidation.name.isValid = false;
                        }
                        if (errorRes.hasOwnProperty('password') && errorRes.password[0].length) {
                            this.formValidation.password.isValid = false;
                        }
                        if (this.form.password.length < 1 && this.form.password_confirmation.length < 1) {
                            this.formValidation.password_confirmation.isValid = false;
                        }
                        if (this.form.password !== this.form.password_confirmation) {
                            this.formValidation.password_confirmation.isValid = false;
                        }
                    }
                });
            } else {
                console.log('I am in else register');
            }
        }
    },
};
</script>