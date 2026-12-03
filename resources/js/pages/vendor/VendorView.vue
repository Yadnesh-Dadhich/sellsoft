<template>
    <section class="main-wrapper">
        <nav-side-bar></nav-side-bar>
        <div class="main-wrapper__container">
            <Navigation component-name="Vendors" route="/vendors" sub-component-name="View Vendor" :sub-route="$route.fullPath"></Navigation>
            <div class="main-wrapper__aside">
                <div class="table-wrapp card">
                    <div class="card-ttl">
                        <h5>View Vendor</h5>
                        <div class="float-right">
                            <router-link v-if="deleted && fromList" :to="'/vendors/deleted?page=' + page" class="btn btn-secondary" style="height: 35px;">Back</router-link>&nbsp;
                            <router-link v-else-if="fromList && !deleted" :to="'/vendors?page=' + page" class="btn btn-primary"
                                style="height: 35px;" >Back</router-link>&nbsp;
                            <button v-else class="btn btn-primary" @click="prevPage()"
                                style="height: 35px;">Back</button>&nbsp;
                            <router-link :to="{ name: 'editVendor', params: { id: id }, query: { page: page } }"
                                class="btn btn-primary" v-if="can('edit vendor') && !deleted"
                                style="height: 35px;">Edit</router-link>&nbsp;
                            <router-link v-if="can('Add vendor') && !deleted" :to="'/vendors/addVendor' + '?duplicate=' + id"
                                class="btn btn-primary"
                                style="height: 35px;">Duplicate</router-link>&nbsp;
                        </div>
                    </div>  
                    <div class="table-wrapp__inner">
                        <form @submit.prevent>
                            <div class="row">
                                <!-- Name input -->
                                <div class="form-outline mb-4">
                                    <label class="form-label" for="name">Name:</label>
                                    <input autocomplete="off" type="text" id="name" class="form-control form-control-sm"
                                        placeholder="Enter Name" v-model.trim="form.name" disabled />
                                    <HasError :form="form" field="name" />
                                </div>
                                <div class="row g-3 mb-3">
                                    <!-- Email input -->
                                    <div class="col md-6">
                                        <label class="form-label" for="email">Email:</label>
                                        <input autocomplete="off" type="email" id="email" class="form-control form-control-sm"
                                            placeholder="Enter Email" v-model.trim="form.email" disabled />
                                        <HasError :form="form" field="email" />
                                    </div>
                                    <!-- Optional Email input -->
                                    <div class="col md-6">
                                        <label class="form-label" for="OptEmail">Other Email:</label>
                                        <input autocomplete="off" type="email" id="OptEmail"
                                            class="form-control form-control-sm" placeholder="Enter Email"
                                            v-model.trim="form.opt_email" disabled />
                                        <HasError :form="form" field="opt_email" />
                                    </div>
                                </div>
                                <div class="row g-3 mb-3">
                                    <!-- Fax input -->
                                    <div class="col md-8">
                                        <label class="form-label" for="Fax">Fax:</label>
                                        <input autocomplete="off" type="text" id="Fax" class="form-control form-control-sm"
                                            placeholder="Enter Fax No" v-model.trim="form.fax" disabled />
                                        <HasError :form="form" field="fax" />
                                    </div>
                                    <!-- Account Number input -->
                                    <div class="col md-8">
                                        <label class="form-label" for="Account">Account Number:</label>
                                        <input autocomplete="off" type="text" id="Account" class="form-control form-control-sm"
                                            placeholder="Enter Account Number" v-model.trim="form.account_no" disabled />
                                        <HasError :form="form" field="account_no" />
                                    </div>
                                </div>
                                <div class="row g-3 mb-3">
                                    <!-- Phone input -->
                                    <div class="col md-6">
                                        <label class="form-label" for="Phone">Phone:</label>
                                        <input autocomplete="off" type="text" id="Phone" class="form-control form-control-sm"
                                            placeholder="Enter Phone" v-model.trim="form.phone_no" disabled />
                                        <HasError :form="form" field="phone_no" />
                                    </div>
                                    <!-- Optional Phone input -->
                                    <div class="col md-6">
                                        <label class="form-label" for="OptPhone">Other Phone Number:</label>
                                        <input autocomplete="off" type="text" id="OptPhone" class="form-control form-control-sm"
                                            placeholder="Enter Phone" v-model.trim="form.opt_phone" disabled />
                                        <HasError :form="form" field="opt_phone" />
                                    </div>
                                </div>
                                <!-- Website input -->
                                <div class="form-outline mb-4">
                                    <label class="form-label" for="Website">Website:</label>
                                    <input autocomplete="off" type="text" id="Website" class="form-control form-control-sm"
                                        placeholder="Enter Website Name" v-model.trim="form.website" disabled />
                                    <HasError :form="form" field="website" />
                                </div>
                                <div>
                                    <h4 class="mb-4">Address:</h4>
                                </div>
                                <!-- Street Input -->
                                <div class="form-outline mb-4">
                                    <label class="form-label" for="Street">Street:</label>
                                    <textarea autocomplete="off" type="text" id="Street" class="form-control form-control-sm"
                                        placeholder="Enter Street" v-model.trim="form.street" disabled />
                                    <HasError :form="form" field="street" />
                                </div>
                                <div class="row g-3 mb-3">
                                    <!-- City input -->
                                    <div class="col-md-6">
                                        <label class="form-label" for="City">City:</label>
                                        <input autocomplete="off" type="text" id="City" class="form-control form-control-sm"
                                            placeholder="Enter City" v-model.trim="form.city" disabled />
                                        <HasError :form="form" field="city" />
                                    </div>
                                    <!-- State input -->
                                    <div class="col-md-5">
                                        <label class="form-label" for="State">State:</label>
                                        <input autocomplete="off" type="text" id="State" class="form-control form-control-sm"
                                            placeholder="Enter State" v-model.trim="form.state" disabled />
                                        <HasError :form="form" field="state" />
                                    </div>
                                </div>
                                <div class="row g-3 mb-3">
                                    <!-- Postalcode input -->
                                    <div class="col-md-6">
                                        <label class="form-label" for="PostCode">Postal code:</label>
                                        <input autocomplete="off" type="text" id="PostCode" class="form-control form-control-sm"
                                            placeholder="Enter Postal Code" v-model.trim="form.postal_code" disabled />
                                        <HasError :form="form" field="postal_code" />
                                    </div>
                                    <!-- Country input -->
                                    <div class="col-md-5">
                                        <label class="form-label" for="Country">Country:</label>
                                        <input autocomplete="off" type="text" id="Country" class="form-control form-control-sm"
                                            placeholder="Enter Country" v-model.trim="form.country" disabled />
                                        <HasError :form="form" field="country" disabled />
                                    </div>
                                </div>
                                <!-- Description Input -->
                                <div class="form-outline mb-4">
                                    <label class="form-label" for="description">Description:</label>
                                    <textarea autocomplete="off" type="text" id="description"
                                        class="form-control form-control-sm" placeholder="Enter Description"
                                        v-model.trim="form.description" disabled />
                                    <HasError :form="form" field="description" />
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
            id: '',
            page: '',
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
            deleted: this.$route.meta.deleted,
            fromList: false,
        };
    },
    components: {
        Navigation,
        AppFooter,
        NavSideBar,
        HasError,
        AlertError,
        AlertSuccess,
    },
    beforeMount() {
        this.id = this.$route.params.id;
        if (this.$route.query.page) {
            this.fromList = true;
            this.page = this.$route.query.page;
        }
    },
    async mounted() {
        window.scroll(0, 0);
        this.showVendor(this.id);
    },
    methods: {
        prevPage() {
            this.$router.back();
        },
        ...mapActions({
            getVendor: 'vendor/getVendor'
        }),

        async showVendor(id) {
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
        },
    }
}
</script>