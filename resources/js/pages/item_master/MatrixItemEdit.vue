<template>
    <section class="main-wrapper">
        <nav-side-bar></nav-side-bar>
        <div class="main-wrapper__container">
            <Navigation component-name="Products List" route="/itemmaster" sub-component-name="View Product" :sub-route="'/itemmaster/view/' + $route.query.item_id" sub-component-name2="Matrix Items List" :sub-route2="'/itemmaster/matrix/' + $route.query.item_id" sub-component-name3="Edit Matrix Item" :sub-route3="$route.fullPath"></Navigation>
            <div class="main-wrapper__aside">
                <div class="table-wrapp card">
                    <div class="card-ttl">
                        <h5>Edit Matrix Item</h5>
                        <button type="button" class="btn btn-primary" @click="prevPage()" style="height: 35px;">Back</button>
                    </div>  
                    <div class="table-wrapp__inner">
                        <div id="successMessage" style="display: none;" class="alert alert-success">
                            <strong>Success! </strong>Matrix Item Saved Successfully.
                        </div>
                        <div id="errorMessage" style="display: none;" class="alert alert-danger">
                            <strong>Error! </strong>Something Went Wrong!
                        </div>
                        <form @submit.prevent="Save()">
                            <div class="row">
                                <div id="successMessage" style="display: none;" class="alert alert-success">
                                    <strong>Success! </strong>Location Saved Successfully.
                                </div>
                                <div id="errorMessage" style="display: none;" class="alert alert-danger">
                                    <strong>Error! </strong>Something Went Wrong!
                                </div>
                                <h5 class="mb-4"><b>Location Name:</b> {{ form.location_name }}</h5>
                                <div class="row">
                                    <div class="form-outline mb-4 col-md-4">
                                        <label class="form-label" for="matrix_sku_code">Matrix SKU Code:</label>
                                        <input autocomplete="off" ref="matrix_sku_code" type="text" id="matrix_sku_code"
                                            class="form-control form-control-sm" placeholder="Enter Matrix SKU Code"
                                            v-model.trim="form.matrix_sku_code" :disabled="form.disableSkuCode" />
                                        <HasError :form="form" field="matrix_sku_code" />
                                    </div>
                                    <div class="form-outline mb-4 col-md-4">
                                        <label class="form-label" for="matrix_name">Matrix Name:</label>
                                        <input autocomplete="off" ref="matrix_name" type="text" id="matrix_name"
                                            class="form-control form-control-sm" placeholder="Enter Matrix Name"
                                            v-model.trim="form.matrix_name" />
                                        <HasError :form="form" field="matrix_name" />
                                    </div>
                                    <div class="form-outline mb-4 col-md-4">
                                        <label class="form-label" for="barcode">Barcode:</label>
                                        <input autocomplete="off" ref="barcode" type="text" id="barcode"
                                            class="form-control form-control-sm" placeholder="Enter Barcode"
                                            v-model.trim="form.barcode" :disabled="form.disableBarcode" />
                                        <HasError :form="form" field="barcode" />
                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="form-outline mb-4 col-md-4">
                                        <label class="form-label" for="quantity">Quantity:</label>
                                        <input autocomplete="off" ref="quantity" type="text" id="quantity"
                                            class="form-control form-control-sm" placeholder="Enter Quantity"
                                            v-model.trim="form.quantity" :onkeypress="keyValidation" />
                                        <HasError :form="form" field="quantity" />
                                    </div>
                                    <div class="form-outline mb-4 col-md-4">
                                        <label class="form-label" for="unit_cost">Unit Cost:</label>
                                        <input autocomplete="off" type="text" ref="unit_cost" id="unit_cost"
                                            class="form-control form-control-sm" placeholder="Enter Unit Cost"
                                            v-model.trim="form.unit_cost" :onkeypress="keyValidation" />
                                        <HasError :form="form" field="unit_cost" />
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
                                            placeholder="Enter Preferred Stock Level"
                                            v-model.trim="form.preferred_stock_level" :onkeypress="keyValidation" />
                                        <HasError :form="form" field="preferred_stock_level" />
                                    </div>
                                </div>
                                <div class="col-12 d-flex justify-content-end"> 
                                    <button type="submit" v-if="can('Item Master') && can('Matrix Items Edit')" class="btn btn-primary ms-3">Save</button>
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
import Navigation from '../../components/Navigation.vue';
import AppFooter from '../../components/Footer.vue';
import { HasError } from 'vform/src/components/bootstrap5';
import NavSideBar from '../../components/NavSideBar.vue';
export default {
    data() {
        return {
            id: '',
            form: new Form({
                matrix_sku_code: '',
                matrix_name: '',
                barcode: '',
                location: '',
                location_name: '',
                quantity: 0,
                re_order_level: 0,
                preferred_stock_level: 0,
                unit_cost: 0,
                disableSkuCode: false,
                disableBarcode: false,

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
                    this.$store.getters['getAppApiUrl'] + '/items/matrix-item/' + id,
                    {
                        headers: {
                            'Authorization': 'Bearer' + cookies.get('access_token')
                        }
                    }).then((res) => {
                        for (var key in this.form) {
                            if (res.data.matrixItem[key]) {
                                this.form[key] = res.data.matrixItem[key];
                            }
                            if (this.form.matrix_sku_code) {
                                this.form.disableSkuCode = true;
                            }
                            if (this.form.barcode) {
                                this.form.disableBarcode = true;
                            }
                        }
                    }).catch(e => {
                        console.log('Error in get Matrix Item API call');
                    })
            } catch (error) {
                console.log('Error in getting Matrix Item');
            } finally {
                this.gIndicator('stop');
            }
        },
        async Save() {
            this.gIndicator('start');
            try {
                return await this.form.patch(
                    this.$store.getters['getAppApiUrl'] + '/items/matrix-item/edit/' + parseInt(this.id),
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
                        console.log('Error in Update Matrix Item API call', e);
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