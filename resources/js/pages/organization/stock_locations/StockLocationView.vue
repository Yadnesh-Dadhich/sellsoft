<template>
    <section class="main-wrapper">
        <nav-side-bar></nav-side-bar>
        <div class="main-wrapper__container">
            <Navigation component-name="Stock Location" route="/stock-location" sub-component-name="View Stock Location" :sub-route="$route.fullPath"></Navigation>
            <div class="main-wrapper__aside">
                <div class="table-wrapp card">
                    <div class="card-ttl">
                        <h5>View Stock Location</h5>
                        <div class="float-right">
                            <router-link v-if="fromList" :to="'/stock-location?page=' + page"
                                class="btn btn-primary"
                                style="height: 35px;">Back</router-link>&nbsp;
                            <button v-else class="btn btn-primary" @click="prevPage()"
                                style="height: 35px;">Back</button>&nbsp;
                            <div class="dotsDD dropdown">
                                <a class="nav-link dropdown-toggle btn-icon no-arrow" href="#exampleInputEmail1" role="button" data-bs-toggle="dropdown" aria-expanded="false"> 
                                    <i class="bi bi-three-dots-vertical"></i>
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li>
                                        <router-link
                                        :to="{ name: 'editStockLocation', params: { id: id }, query: { page: page } }"
                                        class="dropdown-item" v-if="can('stock location edit')">Edit</router-link>
                                    </li>
                                    <li>
                                        <router-link v-if="can('stock location add')"
                                        :to="'/stock-location/add' + '?duplicate=' + id"
                                        class="dropdown-item">Duplicate</router-link>
                                    </li>
                                    <li>
                                        <router-link v-if="can('Item Master')" :to="'/stock-location/products/' + id"
                                            class="dropdown-item">Products
                                        </router-link>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>  
                    <div class="table-wrapp__inner">
                        <form @submit.prevent>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label" for="address">Address:</label>
                                    <textarea autocomplete="off" type="text" ref="address" id="address"
                                        class="form-control form-control-sm" placeholder="Enter Address"
                                        v-model.trim="form.address" @change="form.errors.clear('address')" disabled />
                                    <HasError :form="form" field="address" />
                                </div>
                                <div class="row g-3 mb-3">
                                    <!-- location code input -->
                                    <div class="col-md-3">
                                        <label class="form-label" for="loc_code">Location Code:</label>
                                        <input autocomplete="off" type="text" ref="location_code" id="loc_code"
                                            class="form-control form-control-sm" placeholder="Enter location code"
                                            v-model.trim="form.location_code" @change="form.errors.clear('location_code')" disabled />
                                        <HasError :form="form" field="location_code" />
                                    </div>
                                    <!-- stock location code input -->
                                    <div class="col-md-3">
                                        <label class="form-label" for="stockloc_code">Stock Location Code:</label>
                                        <input autocomplete="off" type="text" id="stockloc_code"
                                            class="form-control form-control-sm" placeholder="Enter Stock Location"
                                            v-model.trim="form.stock_location" @change="form.errors.clear('stock_location')"
                                            disabled />
                                        <HasError :form="form" field="stock_location" />
                                    </div>
                                </div>
                                <div class="row g-3 mb-3">
                                    <!-- Phone input -->
                                    <div class="col-md-3">
                                        <label class="form-label" for="Phone">Phone:</label>
                                        <input autocomplete="off" type="text" id="Phone"
                                            class="form-control form-control-sm" placeholder="Enter Phone"
                                            v-model.trim="form.phone" @change="this.form.errors.clear('phone')" disabled />
                                        <HasError :form="form" field="phone" />
                                    </div>
                                </div>
                                <div class="row g-3 mb-3">
                                    <!-- City input -->
                                    <div class="col-md-3">
                                        <label class="form-label" for="City">City:</label>
                                        <input autocomplete="off" type="text" id="City" class="form-control form-control-sm"
                                            placeholder="Enter City" v-model.trim="form.city"
                                            @change="this.form.errors.clear('city')" disabled />
                                        <HasError :form="form" field="city" />
                                    </div>
                                    <!-- State input -->
                                    <div class="col-md-3">
                                        <label class="form-label" for="State">State:</label>
                                        <input autocomplete="off" type="text" id="State"
                                            class="form-control form-control-sm" placeholder="Enter State"
                                            v-model.trim="form.state" @change="this.form.errors.clear('state')" disabled />
                                        <HasError :form="form" field="state" />
                                    </div>
                                </div>
                                <div class="row g-3 mb-3">
                                    <!-- Postalcode input -->
                                    <div class="col-md-3">
                                        <label class="form-label" for="PostCode">Postal code:</label>
                                        <input autocomplete="off" ref="postal_code" type="text" id="PostCode"
                                            class="form-control form-control-sm" placeholder="Enter Postal Code"
                                            v-model.trim="form.postal_code" @change="this.form.errors.clear('code')"
                                            disabled />
                                        <HasError :form="form" field="code" />
                                    </div>
                                    <!-- Country input -->
                                    <div class="col-md-3">
                                        <label class="form-label" for="Country">Country:</label>
                                        <input autocomplete="off" type="text" ref="country" id="Country"
                                            class="form-control form-control-sm" placeholder="Enter Country"
                                            v-model.trim="form.country" @change="this.form.errors.clear('country')"
                                            disabled />
                                        <HasError :form="form" field="country" />
                                    </div>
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
            id: '',
            page: '',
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
            fromList: false,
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
    beforeMount() {
        this.id = this.$route.params.id;
        if (this.$route.query.page) {
            this.fromList = true;
            this.page = this.$route.query.page;
        }
    },
    async mounted() {
        window.scroll(0, 0);
        this.showStockLocation(this.id);
    },
    methods: {
        prevPage() {
            this.$router.back();
        },
        ...mapActions({
            getStockLocation: 'stockLocation/getStockLocation'
        }),

        async showStockLocation(id) {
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
        },
    }
}
</script>