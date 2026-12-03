<template>
    <section class="main-wrapper">
        <nav-side-bar></nav-side-bar>
        <div class="main-wrapper__container">
            <Navigation component-name="Contacts" route="/contact" sub-component-name="Create Contact" :sub-route="$route.fullPath"></Navigation>
            <div class="main-wrapper__aside">
                <div class="table-wrapp card">
                    <div class="card-ttl">
                        <h5>Create Contact</h5>
                        <button type="button" class="btn btn-primary" @click="prevPage()" style="height: 35px;">Back</button>
                    </div>  
                    <div class="table-wrapp__inner">
                        <Alert-error :form="form"><strong>Error! </strong>Problems with your input</Alert-error>
                        <div id="successMessage" style="display: none;" class="alert alert-success">
                            <strong>Success! </strong>Record Saved Successfully.
                        </div>
                        <form @submit.prevent="addNew()">
                            <div class="row">
                                <div>
                                    <h5 class="mb-5">Pesonal Details</h5>
                                </div>
                                <div class="row g-3 mb-3">
                                    <!-- Name input -->
                                    <div class="col md-6 required">
                                        <label class="form-label" for="first_name">First Name:</label>
                                        <input autocomplete="off" ref="first_name" type="text" id="first_name"
                                            class="form-control form-control-sm" placeholder="Enter First Name"
                                            v-model.trim="form.first_name" @change="form.errors.clear('first_name')" />
                                        <HasError :form="form" field="first_name" />
                                    </div>
                                    <div class="col md-6 required">
                                        <label class="form-label" for="last_name">Last Name:</label>
                                        <input autocomplete="off" ref="last_name" type="text" id="last_name"
                                            class="form-control form-control-sm" placeholder="Enter Last Name"
                                            v-model.trim="form.last_name" @change="form.errors.clear('last_name')" />
                                        <HasError :form="form" field="last_name" />
                                    </div>
                                    <!-- Title Input -->
                                    <div class="col md-3">
                                        <label class="form-label" for="title">Title:</label>
                                        <input autocomplete="off" type="text" ref="title" id="title"
                                            class="form-control form-control-sm" placeholder="Enter Title"
                                            v-model.trim="form.title" />
                                        <HasError :form="form" field="title" />
                                    </div>
                                </div>
                                <div class="row g-3 mb-3">
                                    <!-- Phone input -->
                                    <div class="col md-3">
                                        <label class="form-label" for="office_phone">Office Phone:</label>
                                        <input autocomplete="off" ref="office_phone" type="text" id="office_phone"
                                            class="form-control form-control-sm" placeholder="Enter Phone"
                                            v-model.trim="form.office_phone" @change="form.errors.clear('office_phone')" />
                                        <HasError :form="form" field="office_phone" />
                                    </div>
                                    <div class="col md-3">
                                        <label class="form-label" for="mobile">Mobile:</label>
                                        <input autocomplete="off" ref="mobile_no" type="text" id="mobile"
                                            class="form-control form-control-sm" placeholder="Enter Phone"
                                            v-model.trim="form.mobile_no" @change="form.errors.clear('mobile_no')" />
                                        <HasError :form="form" field="mobile_no" />
                                    </div>
                                    <div class="col md-3">
                                        <label class="form-label" for="home_phone">Home Phone:</label>
                                        <input autocomplete="off" ref="home_phone" type="text" id="home_phone"
                                            class="form-control form-control-sm" placeholder="Enter Phone"
                                            v-model.trim="form.home_phone" @change="form.errors.clear('home_phone')" />
                                        <HasError :form="form" field="home_phone" />
                                    </div>
                                    <div class="col md-3">
                                        <label class="form-label" for="phone">Phone Number:</label>
                                        <input autocomplete="off" ref="phone" type="text" id="phone"
                                            class="form-control form-control-sm" placeholder="Enter Phone"
                                            v-model.trim="form.phone" @change="form.errors.clear('phone')" />
                                        <HasError :form="form" field="phone" />
                                    </div>
                                </div>
                                <div class="row g-3 mb-3">
                                    <!-- DOB input -->
                                    <div class="col md-3">
                                        <label class="form-label" for="DOB">DOB:</label>
                                        <input autocomplete="off" ref="birth_date" type="date" id="DOB"
                                            class="form-control form-control-sm" placeholder="Enter Fax No"
                                            v-model.trim="form.birth_date" />
                                        <HasError :form="form" field="birth_date" />
                                    </div>
                                    <!-- Email input -->
                                    <div class="col md-3">
                                        <label class="form-label" for="email">Email:</label>
                                        <input autocomplete="off" ref="email" type="email" id="email"
                                            class="form-control form-control-sm" placeholder="Enter Email"
                                            v-model.trim="form.email" @change="form.errors.clear('email')" />
                                        <HasError :form="form" field="email" />
                                    </div>
                                    <!-- Fax input -->
                                    <div class="col md-3">
                                        <label class="form-label" for="Fax">Fax:</label>
                                        <input autocomplete="off" ref="fax" type="text" id="Fax"
                                            class="form-control form-control-sm" placeholder="Enter Fax No"
                                            v-model.trim="form.fax" />
                                        <HasError :form="form" field="fax" />
                                    </div>
                                    <!-- Vendor Name Dropdown -->
                                    <div class="col md-3">
                                        <label class="form-label" for="selectVendor">Vendor Name</label>
                                        <select v-model="form.vendor_name" ref="vendor_name"
                                            class="form-select form-select-sm" id="selectVendor"
                                            @change="setSelectedVendor">
                                            <option v-for="(vendor, index) in vendorsList" :key="index" :value="vendor.id">
                                                {{ vendor.name }}</option>
                                        </select>
                                    </div>
                                </div>
                                <div>
                                    <h5 class="mb-5">Billing Address:</h5>
                                </div>
                                <!-- Street Input -->
                                <div class="form-outline mb-4">
                                    <label class="form-label" for="billing_street">Street:</label>
                                    <textarea autocomplete="off" ref="billing_street" type="text" id="billing_street"
                                        class="form-control form-control-sm" placeholder="Enter Street"
                                        v-model.trim="form.billing_street" />
                                    <HasError :form="form" field="billing_street" />
                                </div>
                                <div class="row g-3 mb-3">
                                    <!-- City input -->
                                    <div class="col-md-6">
                                        <label class="form-label" for="billing_city">City:</label>
                                        <input autocomplete="off" ref="billing_city" type="text" id="billing_city"
                                            class="form-control form-control-sm" placeholder="Enter City"
                                            v-model.trim="form.billing_city" />
                                        <HasError :form="form" field="billing_city" />
                                    </div>
                                    <!-- State input -->
                                    <div class="col-md-5">
                                        <label class="form-label" for="billing_state">State:</label>
                                        <input autocomplete="off" ref="billing_state" type="text" id="billing_state"
                                            class="form-control form-control-sm" placeholder="Enter State"
                                            v-model.trim="form.billing_state" />
                                        <HasError :form="form" field="billing_state" />
                                    </div>
                                </div>
                                <div class="row g-3 mb-3">
                                    <!-- Zip Code input -->
                                    <div class="col-md-6">
                                        <label class="form-label" for="billing_zip">Zip code:</label>
                                        <input autocomplete="off" ref="billing_zip" type="text" id="billing_zip"
                                            class="form-control form-control-sm" placeholder="Enter Postal Code"
                                            v-model.trim="form.billing_zip" />
                                        <HasError :form="form" field="billing_zip" />
                                    </div>
                                    <!-- Country input -->
                                    <div class="col-md-5">
                                        <label class="form-label" for="billing_country">Country:</label>
                                        <input autocomplete="off" ref="billing_country" type="text" id="billing_country"
                                            class="form-control form-control-sm" placeholder="Enter Country"
                                            v-model.trim="form.billing_country" />
                                        <HasError :form="form" field="billing_country" />
                                    </div>
                                </div>
                                <div>
                                    <h5 class="mb-5">Shipping Address:</h5>
                                </div>
                                <!-- Street Input -->
                                <div class="form-outline mb-4">
                                    <label class="form-label" for="shipping_street">Street:</label>
                                    <textarea autocomplete="off" ref="shipping_street" type="text" id="shipping_street"
                                        class="form-control form-control-sm" placeholder="Enter Street"
                                        v-model.trim="form.shipping_street" />
                                    <HasError :form="form" field="shipping_street" />
                                </div>
                                <div class="row g-3 mb-3">
                                    <!-- City input -->
                                    <div class="col-md-6">
                                        <label class="form-label" for="shipping_city">City:</label>
                                        <input autocomplete="off" ref="shipping_city" type="text" id="shipping_city"
                                            class="form-control form-control-sm" placeholder="Enter City"
                                            v-model.trim="form.shipping_city" />
                                        <HasError :form="form" field="shipping_city" />
                                    </div>
                                    <!-- State input -->
                                    <div class="col-md-5">
                                        <label class="form-label" for="shipping_state">State:</label>
                                        <input autocomplete="off" ref="shipping_state" type="text" id="shipping_state"
                                            class="form-control form-control-sm" placeholder="Enter State"
                                            v-model.trim="form.shipping_state" />
                                        <HasError :form="form" field="shipping_state" />
                                    </div>
                                </div>
                                <div class="row g-3 mb-3">
                                    <!-- Zip Code input -->
                                    <div class="col-md-6">
                                        <label class="form-label" for="shipping_zip">Zip code:</label>
                                        <input autocomplete="off" ref="shipping_zip" type="text" id="shipping_zip"
                                            class="form-control form-control-sm" placeholder="Enter Postal Code"
                                            v-model.trim="form.shipping_zip" />
                                        <HasError :form="form" field="shipping_zip" />
                                    </div>
                                    <!-- Country input -->
                                    <div class="col-md-5">
                                        <label class="form-label" for="shipping_country">Country:</label>
                                        <input autocomplete="off" ref="shipping_country" type="text" id="shipping_country"
                                            class="form-control form-control-sm" placeholder="Enter Country"
                                            v-model.trim="form.shipping_country" />
                                        <HasError :form="form" field="shipping_country" />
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
                                    <button type="submit" v-if="can('Add Contact')" class="btn btn-primary ms-3">Save</button>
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
                first_name: '',
                last_name: '',
                title: '',
                office_phone: '',
                mobile_no: '',
                home_phone: '',
                phone: '',
                birth_date: '',
                email: '',
                fax: '',
                vendor_name: '',
                billing_street: '',
                billing_city: '',
                billing_state: '',
                billing_zip: '',
                billing_country: '',
                shipping_street: '',
                shipping_city: '',
                shipping_state: '',
                shipping_zip: '',
                shipping_country: '',
                description: '',
            }),
            vendorsList: [],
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
    async mounted() {
        window.scroll(0, 0);
        this.$refs.first_name.focus();
        this.getVendors();
        if (this.$route.query.duplicate) {
            await this.showContact(this.$route.query.duplicate);
        }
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
        ...mapActions({
            getVendorsList: 'vendor/getVendorsList',
            getContact: 'contact/getContact',
        }),
        async getVendors() {
            try {
                const res = await this.getVendorsList();
                this.vendorsList = res.data.data;
            } catch (error) {
                console.log('Error in getting vendor name api call');
            }
        },
        resetForm() {
            this.form.reset();
        },

        async addNew() {
            this.gIndicator('start');
            try {
                return await this.form.post(
                    this.$store.getters['getAppApiUrl'] + '/contact',
                    {
                        headers: {
                            'Authorization': 'Bearer' + cookies.get('access_token')
                        }
                    }).then((res) => {
                        if (res.status === 201) {
                            window.scroll(0, 0);
                            this.formSaved = true;
                            $('#successMessage').show();
                            setTimeout(function () {
                                $('#successMessage').hide();
                            }, 5000);
                        }
                        return res
                    }).catch(e => {
                        console.log('Error in Save Contact API call', e)
                        window.scroll(0, 0);
                        this.formSaved = false;
                        this.focusErrorField(this.form);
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
        async showContact(id) {
            this.gIndicator('start');
            try {
                const res = await this.getContact(id);
                for (var key in this.form) {
                    if (res.data.contact[key]) {
                        this.form[key] = res.data.contact[key];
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