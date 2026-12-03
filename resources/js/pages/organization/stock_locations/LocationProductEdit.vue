<template>
    <section class="main-wrapper">
        <nav-side-bar></nav-side-bar>
        <div class="main-wrapper__container">
            <Navigation component-name="Stock Locations" route="/stock-location" sub-component-name="View Stock Location" :sub-route="'/stock-location/view/' + form.location_id" sub-component-name2="Product List" :sub-route2="'/stock-location/products/' + form.location_id" sub-component-name3="Edit Product Location" :sub-route3="$route.fullPath"></Navigation>
            <div class="main-wrapper__aside">
                <div class="table-wrapp card">
                    <div class="card-ttl">
                        <h5>Edit Product Location</h5>
                        <button type="button" class="btn btn-primary" @click="prevPage()" style="height: 35px;">Back</button>
                    </div>  
                    <div class="table-wrapp__inner">
                        <div id="successMessage" style="display: none;" class="alert alert-success">
                            <strong>Success! </strong>Location Saved Successfully.
                        </div>
                        <div id="errorMessage" style="display: none;" class="alert alert-danger">
                            <strong>Error! </strong>Something Went Wrong!
                        </div>
                        <form @submit.prevent="Save()">
                            <div class="row">
                                <div class="row">
                                    <div class="col-4"><b>Location Name:</b> {{ form.location_name }}</div>
                                    <div class="col-4"><b>Product Name:</b> {{ form.product_name }}</div>
                                    <div class="col-4"><b>Product Code:</b> {{ form.product_code }}</div>
                                </div>
                                <div class="row mt-2">
                                    <div class="form-outline mb-4 col-md-4">
                                        <label class="form-label" for="qty_in_stock">Quantity:</label>
                                        <input autocomplete="off" ref="qty_in_stock" type="text" id="qty_in_stock"
                                            class="form-control form-control-sm" placeholder="Enter Quantity"
                                            v-model.trim="form.qty_in_stock" :onkeypress="keyValidation" />
                                        <HasError :form="form" field="qty_in_stock" />
                                    </div>
                                    <div class="form-outline mb-4 col-md-4">
                                        <label class="form-label" for="re_order_level">Reorder Level:</label>
                                        <input autocomplete="off" type="text" ref="re_order_level" id="re_order_level"
                                            class="form-control form-control-sm" placeholder="Enter Reorder level"
                                            v-model.trim="form.re_order_level" :onkeypress="keyValidation" />
                                        <HasError :form="form" field="re_order_level" />
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-outline mb-4 col-md-4">
                                        <label class="form-label" for="preferred_stock_level">Preferred Stock Level:</label>
                                        <input autocomplete="off" ref="preferred_stock_level" type="text"
                                            id="preferred_stock_level" class="form-control form-control-sm"
                                            placeholder="Enter preferred stock level"
                                            v-model.trim="form.preferred_stock_level" :onkeypress="keyValidation" />
                                        <HasError :form="form" field="preferred_stock_level" />
                                    </div>
                                </div>
                                <div class="col-12 d-flex justify-content-end"> 
                                    <button type="submit" v-if="can('Item Master') && can('stock location')" class="btn btn-primary ms-3">Save</button>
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
import { useCookies } from "vue3-cookies";
const { cookies } = useCookies();
import Navigation from '../../../components/Navigation.vue';
import AppFooter from '../../../components/Footer.vue';
import { HasError } from 'vform/src/components/bootstrap5';
import NavSideBar from '../../../components/NavSideBar.vue';
export default {
    data() {
        return {
            id: '',
            form: new Form({
                location: true,
                product_id: '',
                location_id: '',
                location_name: '',
                product_name: '',
                product_code: '',
                qty_in_stock: 0,
                re_order_level: 0,
                preferred_stock_level: 0,
            }),
        };
    },
    components: {
        Navigation,
        AppFooter,
        HasError,
        NavSideBar,
    },
    beforeMount() {
        this.id = this.$route.params.id;
    },
    async mounted() {
        window.scroll(0, 0);
        await this.getData(this.id)
    },
    methods: {
        prevPage() {
            this.$router.back();
        },

        keyValidation() {
            return (event.charCode != 8 && event.charCode == 0 || (event.charCode == 46 || (event.charCode >= 48 && event.charCode <= 57)))
        },

        async getData(id) {
            try {
                this.gIndicator('start');
                await axios.get(
                    this.$store.getters['getAppApiUrl'] + '/stock-location/products/view/' + id,
                    {
                        headers: {
                            'Authorization': 'Bearer' + cookies.get('access_token')
                        }
                    }).then((res) => {
                        for (var key in this.form) {
                            if (res.data.product[key]) {
                                this.form[key] = res.data.product[key];
                            }
                        }
                    }).catch(e => {
                        console.log('Error in get products API call');
                    })
            } catch (error) {
                console.log('Error in getting products');
            } finally {
                this.gIndicator('stop');
            }
        },

        async Save() {
            this.gIndicator('start');
            try {
                return await this.form.patch(
                    this.$store.getters['getAppApiUrl'] + '/items/locations/edit/' + parseInt(this.id),
                    {
                        headers: {
                            'Authorization': 'Bearer' + cookies.get('access_token')
                        }
                    }).then((res) => {
                        window.scroll(0, 0);
                        $('#successMessage').show();
                        setTimeout(function () {
                            $('#successMessage').hide();
                        }, 5000);
                        return res
                    }).catch(e => {
                        console.log('Error in Update Location Product API call', e);
                        $('#errorMessage').show();
                        setTimeout(function () {
                            $('#errorMessage').hide();
                        }, 5000);
                        window.scroll(0, 0);
                    })
            } catch (error) {
                console.log('Error', error);
                $('#errorMessage').show();
                setTimeout(function () {
                    $('#errorMessage').hide();
                }, 5000);
                this.getData(this.id);
            } finally {
                this.gIndicator('stop');
            }
        }
    }
}
</script>