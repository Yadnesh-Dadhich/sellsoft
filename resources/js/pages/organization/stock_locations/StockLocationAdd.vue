<template>
    <section class="main-wrapper">
        <nav-side-bar></nav-side-bar>
        <div class="main-wrapper__container">
            <Navigation component-name="Stock Location" route="/stock-location" sub-component-name="Create Stock Location" :sub-route="$route.fullPath"></Navigation>
            <div class="main-wrapper__aside">
                <div class="table-wrapp card">
                    <div class="card-ttl">
                        <h5>Create Stock Location</h5>
                        <button type="button" class="btn btn-primary" @click="prevPage()" style="height: 35px;">Back</button>
                    </div>  
                    <div class="table-wrapp__inner">
                        <Alert-error :form="form"><strong>Error! </strong>Problems with your input</Alert-error>
                        <div id="successMessage" style="display: none;" class="alert alert-success">
                            <strong>Success! </strong>Record Saved Successfully.
                        </div>
                        <form @submit.prevent="addNew()">
                            <div class="row">
                                <div class="col-md-6 mb-3 required">
                                    <label class="form-label" for="address">Address:</label>
                                    <textarea autocomplete="off" type="text" ref="address" id="address"
                                        class="form-control form-control-sm" placeholder="Enter Address"
                                        v-model.trim="form.address" @change="form.errors.clear('address')" />
                                    <HasError :form="form" field="address" />
                                </div>
                                <div class="row g-3 mb-3">
                                    <!-- location code input -->
                                    <div class="col-md-3 required">
                                        <label class="form-label" for="loc_code">Location Code:</label>
                                        <input autocomplete="off" type="text" ref="location_code" id="loc_code"
                                            class="form-control form-control-sm" placeholder="Enter location code"
                                            v-model.trim="form.location_code"
                                            @change="form.errors.clear('location_code')" />
                                        <HasError :form="form" field="location_code" />
                                    </div>
                                    <!-- stock location code input -->
                                    <div class="col-md-3 required">
                                        <label class="form-label" for="stockloc_code">Stock Location Code:</label>
                                        <input autocomplete="off" type="text" id="stockloc_code" ref="stock_location"
                                            class="form-control form-control-sm" placeholder="Enter Stock Location"
                                            v-model.trim="form.stock_location"
                                            @change="form.errors.clear('stock_location')" />
                                        <HasError :form="form" field="stock_location" />
                                    </div>
                                </div>
                                <div class="row g-3 mb-3">
                                    <!-- Phone input -->
                                    <div class="col-md-3 required">
                                        <label class="form-label" for="Phone">Phone:</label>
                                        <input autocomplete="off" type="text" id="Phone" ref="phone"
                                            class="form-control form-control-sm" placeholder="Enter Phone"
                                            v-model.trim="form.phone" @change="this.form.errors.clear('phone')" />
                                        <HasError :form="form" field="phone" />
                                    </div>
                                </div>
                                <div class="row g-3 mb-3">
                                    <!-- City input -->
                                    <div class="col-md-3 required">
                                        <label class="form-label" for="City">City:</label>
                                        <input autocomplete="off" type="text" id="City" class="form-control form-control-sm"
                                            placeholder="Enter City" ref="city" v-model.trim="form.city"
                                            @change="this.form.errors.clear('city')" />
                                        <HasError :form="form" field="city" />
                                    </div>
                                    <!-- State input -->
                                    <div class="col-md-3 required">
                                        <label class="form-label" for="State">State:</label>
                                        <input autocomplete="off" type="text" id="State" ref="state"
                                            class="form-control form-control-sm" placeholder="Enter State"
                                            v-model.trim="form.state" @change="this.form.errors.clear('state')" />
                                        <HasError :form="form" field="state" />
                                    </div>
                                </div>
                                <div class="row g-3 mb-3">
                                    <!-- Postalcode input -->
                                    <div class="col-md-3">
                                        <label class="form-label" for="PostCode">Postal code:</label>
                                        <input autocomplete="off" ref="postal_code" type="text" id="PostCode"
                                            class="form-control form-control-sm" placeholder="Enter Postal Code"
                                            v-model.trim="form.postal_code" @change="this.form.errors.clear('code')" />
                                        <HasError :form="form" field="code" />
                                    </div>
                                    <!-- Country input -->
                                    <div class="col-md-3 required">
                                        <label class="form-label" for="Country">Country:</label>
                                        <input autocomplete="off" type="text" ref="country" id="Country"
                                            class="form-control form-control-sm" placeholder="Enter Country"
                                            v-model.trim="form.country" @change="this.form.errors.clear('country')" />
                                        <HasError :form="form" field="country" />
                                    </div>
                                </div>
                                <div class="col-12 d-flex justify-content-end"> 
                                    <button type="submit" v-if="can('stock location add')" class="btn btn-primary ms-3">Save</button>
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
import Navigation from '../../../components/Navigation.vue';
import AppFooter from '../../../components/Footer.vue';
import { mapActions } from 'vuex';
import NavSideBar from '../../../components/NavSideBar.vue';
export default {
    data() {
        return {
            form: new Form({
                address: '',
                location_code: '',
                stock_location: '',
                phone: '',
                city: '',
                state: '',
                postal_code: '',
                country: '',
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
        this.$refs.address.focus();
        if (this.$route.query.duplicate) {
            this.getData(this.$route.query.duplicate);
        }
    },
    methods: {
        ...mapActions({
            getStockLocation: 'stockLocation/getStockLocation'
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
                    this.$store.getters['getAppApiUrl'] + '/stock-location',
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
                        console.log('Error in Save Stock location API call', e)
                        window.scroll(0, 0);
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
        async getData(id) {
            this.gIndicator('start');
            try {
                const res = await this.getStockLocation(id);
                for (var key in this.form) {
                    if (res.data.stockLocation[key]) {
                        this.form[key] = res.data.stockLocation[key];
                    }
                }
            } catch (error) {
                console.log('Error in get stock location api call', error);
            }
            finally {
                this.gIndicator('stop');
            }
        }
    }
}
</script>