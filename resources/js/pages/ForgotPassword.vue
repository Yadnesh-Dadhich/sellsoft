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
                    
                    <div class="alert alert-success alert-dismissible fade show" role="alert" v-if="apiResponse.success">
                        {{ apiResponse.successMessage }}
                    </div>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert" v-if="apiResponse.error">
                        {{ apiResponse.errorMessage }}
                    </div>

                    <form @submit.prevent="forgotPassword">
                        
                        <div class="d-flex flex-row align-items-center justify-content-center justify-content-lg-start">
                            <p class="lead fw-bold mb-0 me-3">Forgot Password</p>
                        </div>

                        <div class="divider d-flex align-items-center my-4">
                            <p class="text-center fw-bold mx-3 mb-0"></p>
                        </div>

                        <!-- Email input -->
                        <div class="form-outline mb-4">
                            <label class="form-label" for="form3Example3">Email address</label>
                            <input type="email" v-model="form.email" id="form3Example3" class="form-control form-control-lg"
                            placeholder="Enter a valid email address" />
                        </div>

                        <div class="text-center text-lg-start mt-4 pt-2">
                            <button type="submit" class="btn btn-primary btn-lg"
                            style="padding-left: 2.5rem; padding-right: 2.5rem;">Submit</button>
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
export default {
    data() {
        return {
            apiResponse: {
                error: false,
                errorMessage: '',
                success: false,
                successMessage: ''
            },
            form: {
                email: ''
            }
        };
    },
    components: {},
    computed: {},
    mounted() {},
    methods: {
        async forgotPassword() {
            try {
                // axios api call
                await axios({
                    method: 'GET',
                    url: this.$store.getters['getAppApiUrl'] + '/forgot-password?email=' + encodeURIComponent(this.form.email)
                }).then((res) => {
                    console.log('I am in response res = ', res.data.data);
                    this.apiResponse.success = false;
                    this.apiResponse.error = false;
                    if(res.data.data.hasOwnProperty('id')) {
                        this.apiResponse.success = true;
                        this.apiResponse.successMessage = 'Email send successfully.';
                    } else {
                        this.apiResponse.error = true;
                        this.apiResponse.errorMessage = 'Email not found.';
                    }
                }).catch(e => {
                    console.log('getLocationsFromServer error', e);
                });
            } catch (error) {
                console.log('Forgot password error', error);
            } finally {
                // this.gIndicator('stop');
            }
        }
    },
};
</script>