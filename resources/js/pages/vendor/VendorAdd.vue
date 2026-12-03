<template>
    <section class="main-wrapper">
        <nav-side-bar></nav-side-bar>
        <div class="main-wrapper__container">
            <Navigation component-name="Vendors" route="/vendors" sub-component-name="Create Vendor" :sub-route="$route.fullPath"></Navigation>
            <div class="main-wrapper__aside">
                <div class="table-wrapp card">
                    <div class="card-ttl">
                        <h5>Create Vendor</h5>
                        <button type="button" class="btn btn-primary" @click="prevPage()" style="height: 35px;">Back</button>
                    </div>  
                    <div class="table-wrapp__inner">
                        <Alert-error :form="form"><strong>Error! </strong>Problems with your input</Alert-error>
                        <div id="successMessage" style="display: none;" class="alert alert-success">
                            <strong>Success! </strong>Record Saved Successfully.
                        </div>
                        <form @submit.prevent="addNew()">
                            <div class="row">
                                <!-- Name input -->
                                <div class="form-outline mb-4 required">
                                    <label class="form-label" for="name">Name:</label>
                                    <input autocomplete="off" ref="name" type="text" id="name"
                                        class="form-control form-control-sm" placeholder="Enter Name" v-model.trim="form.name"
                                        @change="form.errors.clear('name')"/>
                                    <HasError :form="form" field="name" />
                                </div>
                                <div class="row g-3 mb-3">
                                    <!-- Email input -->
                                    <div class="col md-6">
                                        <label class="form-label" for="email">Email:</label>
                                        <input autocomplete="off" ref="email" type="email" id="email"
                                            class="form-control form-control-sm" placeholder="Enter Email"
                                            v-model.trim="form.email" @change="form.errors.clear('email')"/>
                                        <HasError :form="form" field="email" />
                                    </div>
                                    <!-- Optional Email input -->
                                    <div class="col md-6">
                                        <label class="form-label" for="OptEmail">Other Email:</label>
                                        <input autocomplete="off" ref="opt_email" type="email" id="OptEmail"
                                            class="form-control form-control-sm" placeholder="Enter Email"
                                            v-model.trim="form.opt_email" />
                                        <HasError :form="form" field="opt_email" />
                                    </div>
                                </div>
                                <div class="row g-3 mb-3">
                                    <!-- Fax input -->
                                    <div class="col md-8">
                                        <label class="form-label" for="Fax">Fax:</label>
                                        <input autocomplete="off" ref="fax" type="text" id="Fax"
                                            class="form-control form-control-sm" placeholder="Enter Fax No"
                                            v-model.trim="form.fax" />
                                        <HasError :form="form" field="fax" />
                                    </div>
                                    <!-- Account Number input -->
                                    <div class="col md-8">
                                        <label class="form-label" for="Account">Account Number:</label>
                                        <input autocomplete="off" ref="account_no" type="text" id="Account"
                                            class="form-control form-control-sm" placeholder="Enter Account Number"
                                            v-model.trim="form.account_no" />
                                        <HasError :form="form" field="account_no" />
                                    </div>
                                </div>
                                <div class="row g-3 mb-3">
                                    <!-- Phone input -->
                                    <div class="col md-6">
                                        <label class="form-label" for="Phone">Phone:</label>
                                        <input autocomplete="off" ref="phone_no" type="text" id="Phone"
                                            class="form-control form-control-sm" placeholder="Enter Phone"
                                            v-model.trim="form.phone_no" @change="this.form.errors.clear('phone_no')" />
                                        <HasError :form="form" field="phone_no" />
                                    </div>
                                    <!-- Optional Phone input -->
                                    <div class="col md-6">
                                        <label class="form-label" for="OptPhone">Other Phone Number:</label>
                                        <input autocomplete="off" ref="opt_phone" type="text" id="OptPhone"
                                            class="form-control form-control-sm" placeholder="Enter Phone"
                                            v-model.trim="form.opt_phone" @change="this.form.errors.clear('opt_phone')" />
                                        <HasError :form="form" field="opt_phone" />
                                    </div>
                                </div>
                                <!-- Website input -->
                                <div class="form-outline mb-4">
                                    <label class="form-label" for="Website">Website:</label>
                                    <input autocomplete="off" ref="website" type="text" id="Website"
                                        class="form-control form-control-sm" placeholder="Enter Website Name"
                                        v-model.trim="form.website" />
                                    <HasError :form="form" field="website" />
                                </div>
                                <div>
                                    <h4 class="mb-4">Address:</h4>
                                </div>
                                <!-- Street Input -->
                                <div class="form-outline mb-4">
                                    <label class="form-label" for="Street">Street:</label>
                                    <textarea autocomplete="off" ref="street" type="text" id="Street"
                                        class="form-control form-control-sm" placeholder="Enter Street"
                                        v-model.trim="form.street" />
                                    <HasError :form="form" field="street" />
                                </div>
                                <div class="row g-3 mb-3">
                                    <!-- City input -->
                                    <div class="col-md-6">
                                        <label class="form-label" for="City">City:</label>
                                        <input autocomplete="off" ref="city" type="text" id="City"
                                            class="form-control form-control-sm" placeholder="Enter City"
                                            v-model.trim="form.city" />
                                        <HasError :form="form" field="city" />
                                    </div>
                                    <!-- State input -->
                                    <div class="col-md-5">
                                        <label class="form-label" for="State">State:</label>
                                        <input autocomplete="off" ref="state" type="text" id="State"
                                            class="form-control form-control-sm" placeholder="Enter State"
                                            v-model.trim="form.state" />
                                        <HasError :form="form" field="state" />
                                    </div>
                                </div>
                                <div class="row g-3 mb-3">
                                    <!-- Postalcode input -->
                                    <div class="col-md-6">
                                        <label class="form-label" for="PostCode">Postal code:</label>
                                        <input autocomplete="off" ref="postal_code" type="text" id="PostCode"
                                            class="form-control form-control-sm" placeholder="Enter Postal Code"
                                            v-model.trim="form.postal_code" />
                                        <HasError :form="form" field="postal_code" />
                                    </div>
                                    <!-- Country input -->
                                    <div class="col-md-5">
                                        <label class="form-label" for="Country">Country:</label>
                                        <input autocomplete="off" type="text" ref="country" id="Country"
                                            class="form-control form-control-sm" placeholder="Enter Country"
                                            v-model.trim="form.country" />
                                        <HasError :form="form" field="country" />
                                    </div>
                                </div>
                                <!-- Description Input -->
                                <div class="form-outline mb-4">
                                    <label class="form-label" for="description">Description:</label>
                                    <textarea autocomplete="off" ref="description" type="text" id="description"
                                        class="form-control form-control-sm" placeholder="Enter Description"
                                        v-model.trim="form.description" />
                                    <HasError :form="form" field="description" />
                                </div>
                                <div class="col-12 d-flex justify-content-end"> 
                                    <button type="submit" v-if="can('Add vendor')" class="btn btn-primary ms-3">Save</button>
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
import Form from 'vform'
import { HasError, AlertError, AlertSuccess } from 'vform/src/components/bootstrap5'
import { useCookies } from "vue3-cookies";
const { cookies } = useCookies();
import Navigation from '../../components/Navigation.vue';
import AppFooter from '../../components/Footer.vue';
import { mapActions } from 'vuex';
import NavSideBar from '../../components/NavSideBar.vue';
export default {
    data() {
        return {
            form: new Form({
                name: '',
                email: '',
                opt_email: '',
                fax: '',
                account_no: '',
                phone_no: '',
                opt_phone: '',
                website: '',
                street: '',
                city: '',
                state: '',
                postal_code: '',
                country: '',
                description: ''
            }),
            formSaved: null,
        };
    },
    components: {
        Navigation,
        AppFooter,
        HasError,
        AlertError,
        AlertSuccess,
        NavSideBar,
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
    mounted() {
        window.scroll(0, 0);
        this.$refs.name.focus();
        if (this.$route.query.duplicate) {
            this.getData(this.$route.query.duplicate);
        }
    },
    methods: {
        ...mapActions({
            getVendor: 'vendor/getVendor'
        }),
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
        resetForm() {
            this.form.reset();
        },
        async addNew() {
            this.gIndicator('start');
            try {
                return await this.form.post(
                    this.$store.getters['getAppApiUrl'] + '/vendor',
                    {
                        headers: {
                            'Authorization': 'Bearer' + cookies.get('access_token')
                        }
                    }).then((res) => {
                        if (res.status === 201) {
                            this.formSaved = true;
                            window.scroll(0, 0);
                            $('#successMessage').show();
                            setTimeout(function () {
                                $('#successMessage').hide();
                            }, 5000);
                        }
                        return res
                    }).catch(e => {
                        console.log('Error in Save Vendor API call', e)
                        window.scroll(0, 0);
                        this.focusErrorField(this.form);
                        this.formSaved = false;
                    })
            } catch (error) {
                console.log('Error', error);
            } finally {
                this.gIndicator('stop');
                if (this.formSaved) {
                    this.resetForm();
                }
            }
        },
        async getData(id) {
            this.gIndicator('start');
            try {
                const res = await this.getVendor(id);
                for (var key in this.form) {
                    if (res.data.vendor[key]) {
                        this.form[key] = res.data.vendor[key];
                    }
                }
            } catch (error) {
                console.log('Error in get Vendor api call', error);
            }
            finally {
                this.gIndicator('stop');
            }
        }
    }
}
</script>