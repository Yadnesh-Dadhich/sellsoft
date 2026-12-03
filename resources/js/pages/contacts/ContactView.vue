<template>
    <section class="main-wrapper">
        <nav-side-bar></nav-side-bar>
        <div class="main-wrapper__container">
            <Navigation component-name="Contacts" route="/contact" sub-component-name="View Contact" :sub-route="$route.fullPath"></Navigation>
            <div class="main-wrapper__aside">
                <div class="table-wrapp card">
                    <div class="card-ttl">
                        <h5>View Contact</h5>
                        <div class="float-right">
                            <router-link v-if="fromList" :to="'/contact?page=' + page" class="btn btn-primary"
                                style="height: 35px;">Back</router-link>&nbsp;
                            <button v-else class="btn btn-primary" @click="prevPage()"
                                style="height: 35px;">Back</button>&nbsp;
                            <router-link :to="{ name: 'editContact', params: { id: id }, query: { page: page } }"
                                class="btn btn-primary" v-if="can('Edit Contact')"
                                style="height: 35px;">Edit</router-link>&nbsp;
                            <router-link v-if="can('Add Contact')" :to="'/contact/addContact' + '?duplicate=' + id"
                                class="btn btn-primary"
                                style="height: 35px;">Duplicate</router-link>&nbsp;
                        </div>
                    </div>  
                    <div class="table-wrapp__inner">
                        <form @submit.prevent>
                            <div class="row">
                                <div>
                                    <h4 class="mb-4">Pesonal Details</h4>
                                </div>
                                <div class="row g-3 mb-3">
                                    <!-- Name input -->
                                    <div class="col md-6">
                                        <label class="form-label" for="first_name">First Name:</label>
                                        <input disabled type="text" id="first_name" class="form-control form-control-sm"
                                            v-model.trim="form.first_name" />
                                    </div>
                                    <div class="col md-6">
                                        <label class="form-label" for="last_name">Last Name:</label>
                                        <input disabled type="text" id="last_name" class="form-control form-control-sm"
                                            v-model.trim="form.last_name" />
                                    </div>
                                    <!-- Title Input -->
                                    <div class="col md-3">
                                        <label class="form-label" for="title">Title:</label>
                                        <input disabled type="text" id="title" class="form-control form-control-sm"
                                            v-model.trim="form.title" />
                                    </div>
                                </div>
                                <div class="row g-3 mb-3">
                                    <!-- Phone input -->
                                    <div class="col md-3">
                                        <label class="form-label" for="office_phone">Office Phone:</label>
                                        <input disabled type="text" id="office_phone" class="form-control form-control-sm"
                                            v-model.trim="form.office_phone" />
                                    </div>
                                    <div class="col md-3">
                                        <label class="form-label" for="mobile">Mobile:</label>
                                        <input disabled type="text" id="mobile" class="form-control form-control-sm"
                                            v-model.trim="form.mobile_no" />
                                    </div>
                                    <div class="col md-3">
                                        <label class="form-label" for="home_phone">Home Phone:</label>
                                        <input disabled type="text" id="home_phone" class="form-control form-control-sm"
                                            v-model.trim="form.home_phone" />
                                    </div>
                                    <div class="col md-3">
                                        <label class="form-label" for="phone">Phone Number:</label>
                                        <input disabled type="text" id="phone" class="form-control form-control-sm"
                                            v-model.trim="form.phone" />
                                    </div>
                                </div>
                                <div class="row g-3 mb-3">
                                    <!-- DOB input -->
                                    <div class="col md-3">
                                        <label class="form-label" for="DOB">DOB:</label>
                                        <input disabled type="date" id="DOB" class="form-control form-control-sm"
                                            v-model.trim="form.birth_date" />
                                    </div>
                                    <!-- Email input -->
                                    <div class="col md-3">
                                        <label class="form-label" for="email">Email:</label>
                                        <input disabled type="email" id="email" class="form-control form-control-sm"
                                            v-model.trim="form.email" />
                                    </div>
                                    <!-- Fax input -->
                                    <div class="col md-3">
                                        <label class="form-label" for="Fax">Fax:</label>
                                        <input disabled type="text" id="Fax" class="form-control form-control-sm"
                                            v-model.trim="form.fax" />
                                    </div>
                                    <!-- Vendor Name Dropdown -->
                                    <div class="col md-3">
                                        <label class="form-label" for="vendorName">Vendor Name</label>
                                        <input disabled type="text" id="vendor_name" class="form-control form-control-sm"
                                            v-model.trim="vendorName" />
                                    </div>
                                </div>
                                <div>
                                    <h4 class="mb-4">Billing Address:</h4>
                                </div>
                                <!-- Street Input -->
                                <div class="form-outline mb-4">
                                    <label class="form-label" for="billing_street">Street:</label>
                                    <textarea disabled type="text" id="billing_street" class="form-control form-control-sm"
                                        v-model.trim="form.billing_street" />
                                </div>
                                <div class="row g-3 mb-3">
                                    <!-- City input -->
                                    <div class="col-md-6">
                                        <label class="form-label" for="billing_city">City:</label>
                                        <input disabled type="text" id="billing_city" class="form-control form-control-sm"
                                            v-model.trim="form.billing_city" />
                                    </div>
                                    <!-- State input -->
                                    <div class="col-md-5">
                                        <label class="form-label" for="billing_state">State:</label>
                                        <input disabled type="text" id="billing_state" class="form-control form-control-sm"
                                            v-model.trim="form.billing_state" />
                                    </div>
                                </div>
                                <div class="row g-3 mb-3">
                                    <!-- Zip Code input -->
                                    <div class="col-md-6">
                                        <label class="form-label" for="billing_zip">Zip code:</label>
                                        <input disabled type="text" id="billing_zip" class="form-control form-control-sm"
                                            v-model.trim="form.billing_zip" />
                                    </div>
                                    <!-- Country input -->
                                    <div class="col-md-5">
                                        <label class="form-label" for="billing_country">Country:</label>
                                        <input disabled type="text" id="billing_country" class="form-control form-control-sm"
                                            v-model.trim="form.billing_country" />
                                    </div>
                                </div>
                                <div>
                                    <h4 class="mb-4">Shipping Address:</h4>
                                </div>
                                <!-- Street Input -->
                                <div class="form-outline mb-4">
                                    <label class="form-label" for="shipping_street">Street:</label>
                                    <textarea disabled type="text" id="shipping_street" class="form-control form-control-sm"
                                        v-model.trim="form.shipping_street" />
                                </div>
                                <div class="row g-3 mb-3">
                                    <!-- City input -->
                                    <div class="col-md-6">
                                        <label class="form-label" for="shipping_city">City:</label>
                                        <input disabled type="text" id="shipping_city" class="form-control form-control-sm"
                                            v-model.trim="form.shipping_city" />
                                    </div>
                                    <!-- State input -->
                                    <div class="col-md-5">
                                        <label class="form-label" for="shipping_state">State:</label>
                                        <input disabled type="text" id="shipping_state" class="form-control form-control-sm"
                                            v-model.trim="form.shipping_state" />
                                    </div>
                                </div>
                                <div class="row g-3 mb-3">
                                    <!-- Zip Code input -->
                                    <div class="col-md-6">
                                        <label class="form-label" for="shipping_zip">Zip code:</label>
                                        <input disabled type="text" id="shipping_zip" class="form-control form-control-sm"
                                            v-model.trim="form.shipping_zip" />
                                    </div>
                                    <!-- Country input -->
                                    <div class="col-md-5">
                                        <label class="form-label" for="shipping_country">Country:</label>
                                        <input disabled type="text" id="shipping_country" class="form-control form-control-sm"
                                            v-model.trim="form.shipping_country" />
                                    </div>
                                </div>
                                <!-- Description Input -->
                                <div class="form-outline mb-4">
                                    <label class="form-label" for="description">Description:</label>
                                    <textarea disabled type="text" id="description" class="form-control form-control-sm"
                                        v-model.trim="form.description" />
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
                first_name: '',
                last_name: '',
                office_phone: '',
                mobile_no: '',
                home_phone: '',
                phone: '',
                fax: '',
                vendor_name: '',
                title: '',
                email: '',
                birth_date: '',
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
            vendorName: '',
            fromList: false,
        };
    },
    components: {
        Navigation,
        AppFooter,
        NavSideBar,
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
        await this.showContact(this.id);
        this.setVendor(this.form.vendor_name);
    },
    methods: {
        prevPage() {
            this.$router.back();
        },
        ...mapActions({
            getContact: 'contact/getContact',
            getVendor: 'vendor/getVendor'
        }),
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
        async setVendor(id) {
            this.gIndicator('start');
            try {
                const res = await this.getVendor(id);
                this.vendorName = res.data.vendor.name;
            } catch (error) {
                console.log('Error in getting vendor name');
            } finally {
                this.gIndicator('stop');
            }
        }
    }
}
</script>