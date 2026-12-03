<template>
    <section>
        <div class="modal fade" id="changePasswordModal" tabindex="-1" aria-labelledby="changePasswordModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="changePasswordModalLabel">Change Password</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="form-outline mb-4" v-if="!apiCallResponse.isOk">
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                {{apiCallResponse.message}}
                            </div>
                        </div>
                        
                        <form @submit.prevent="save">
                            <!-- Name input -->
                            <div class="form-outline mb-4">
                                <label class="form-label" for="userPassword">Password:</label>
                                <input autocomplete="off" type="password" id="userPassword" class="form-control form-control-sm"
                                placeholder="Password" v-model.trim="form.password.value" />
                            </div>

                            <div class="form-outline mb-4">
                                <label class="form-label" for="userConfirmPassword">Confirm Password:</label>
                                <input autocomplete="off" type="password" id="userConfirmPassword" class="form-control form-control-sm"
                                placeholder="Confirm Password" v-model.trim="form.confirmPassword.value" />
                            </div>

                            <div class="text-center text-sm-start mt-4 pt-2">
                                <button type="submit" class="btn btn-primary btn-sm"
                                style="padding-left: 2.5rem; padding-right: 2.5rem;">Save</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>

<script>
import { mapActions } from 'vuex';
import { mapGetters } from 'vuex';
import { mapMutations } from 'vuex';

export default {
    props: ['selectedCategory'],
    data() {
        return {
            form: {
                password: {
                    value: '',
                    isValid: true
                },
                confirmPassword: {
                    value: '',
                    isValid: true
                }
            },
            isValid: true,
            apiCallResponse: {
                isOk: true,
                message: ''
            }
        };
    },
    components: {},
    computed: {},
    mounted() {},
    methods: {
        ...mapActions({
            changePassword: 'user/changePassword'
        }),
        ...mapMutations({}),
        ...mapGetters({}),

        beforeApiCall() {
            this.apiCallResponse.isOk = false;
            this.apiCallResponse.message = 'Something went wrong';
        },

        onSuccessApiCall() {
            this.apiCallResponse.isOk = true;
            this.apiCallResponse.message = '';
        },

        onErrorApiCall(errorMessage) {
            this.apiCallResponse.isOk = false;
            this.apiCallResponse.message = errorMessage;
        },

        async save() {
            try {
                let payload = {
                    password: this.form.password.value
                };
                let result = await this.changePassword(payload);
                this.beforeApiCall();
                if(result.data.hasOwnProperty('password')) {
                    this.onErrorApiCall(result.data.password[0]);
                }
                if(result.data.success) {
                    this.onSuccessApiCall();
                }
            } catch (error) {
                console.log('Error: ', error);
            } finally {
                if(this.apiCallResponse.isOk) {
                    $('#changePasswordModal').modal('hide');
                }
            }
        }
    },
};
</script>