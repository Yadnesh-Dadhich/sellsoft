<template>
    <section class="main-wrapper">
        <nav-side-bar></nav-side-bar>
        <div class="main-wrapper__container">
            <Navigation component-name="Products List" route="/itemmaster" sub-component-name="View Product" :sub-route="$route.fullPath"></Navigation>
            <div class="main-wrapper__aside">
                <div class="table-wrapp card">
                    <div class="card-ttl">
                        <h5>View Product</h5>
                        <div class="float-right">
                            <router-link v-if="fromList" :to="'/itemmaster?page=' + page"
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
                                        <router-link :to="{ name: 'editItem', params: { id: id }, query: { page: page } }"
                                            class="dropdown-item" v-if="can('Edit Item')">Edit
                                        </router-link>
                                    </li>
                                    <li>
                                        <router-link v-if="can('Add Item')" :to="'/itemmaster/add' + '?duplicate=' + id"
                                            class="dropdown-item">Duplicate
                                        </router-link>
                                    </li>
                                    <li>
                                        <router-link v-if="can('stock location')" :to="'/itemmaster/location/' + id"
                                            class="dropdown-item">Locations
                                        </router-link>
                                    </li>
                                    <li>
                                        <router-link v-if="can('Matrix Items') && form.product_type == 'matrix'"
                                            :to="'/itemmaster/matrix/' + id" class="dropdown-item">Matrix
                                        </router-link>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>  
                    <div class="table-wrapp__inner">
                        <form @submit.prevent>
                            <div class="row">
                                <div>
                                    <h5 class="mb-5">Product Info:</h5>
                                </div>
                                <div class="row g-3 mb-3">
                                    <!-- item code input -->
                                    <div class="col md-6">
                                        <label class="form-label" for="item_code">Item Code:</label>
                                        <input type="text" id="item_code" class="form-control form-control-sm"
                                            v-model.trim="form.item_code" disabled />
                                    </div>
                                    <!-- item Name input -->
                                    <div class="col md-6">
                                        <label class="form-label" for="item_name">Item Name:</label>
                                        <input type="text" id="item_name" class="form-control form-control-sm"
                                            v-model.trim="form.item_name" disabled />
                                    </div>
                                </div>
                                <div class="row g-3 mb-3">
                                    <!--Website -->
                                    <div class="col md-3">
                                        <label class="form-label" for="website">Website:</label>
                                        <input type="text" id="website" class="form-control form-control-sm"
                                            v-model.trim="form.website" disabled />
                                    </div>
                                    <!-- Part No -->
                                    <div class="col-md-3">
                                        <label class="form-label" for="part">Part No:</label>
                                        <input type="text" id="part" class="form-control form-control-sm"
                                            v-model.trim="form.part_no" disabled />
                                    </div>
                                    <!-- Product Type -->
                                    <div class="col-md-3">
                                        <label class="form-label" for="productType">Product Type:</label>
                                        <select v-model="form.product_type" ref="product_type" id="productType"
                                            class="form-select form-select-sm" disabled>
                                            <option value="basic">Basic</option>
                                            <option value="matrix">Matrix</option>
                                            <option value="kit">Kit</option>
                                            <option value="assembly-product">Assembly Product</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row g-3 mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label" for="productDescription">Product Description:</label>
                                        <textarea type="text" id="productDescription" class="form-control form-control-sm"
                                            v-model.trim="form.product_description" disabled />
                                    </div>
                                    <div v-if="form.product_type == 'assembly-product' || form.product_type == 'kit'"
                                        class="col-md-6">
                                        <label class="form-label" id="subItemsLabel" for="selectSubItem">Sub-Items
                                            List:</label>
                                        <table id="subItemTable" class="table table-striped mb-5" style="width:100%">
                                            <colgroup>
                                                <col style="width: 5%">
                                                <col style="width: 70%">
                                                <col style="width: 20%">
                                            </colgroup>
                                            <thead>
                                                <tr>
                                                    <th scope="col">Sr.No</th>
                                                    <th scope="col">Product</th>
                                                    <th scope="col">Quantity</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr v-for="(item, index) in form.subItems" :key="index">
                                                    <td>
                                                        <div :id="'itemList' + index">{{ index + 1 }}</div>
                                                    </td>
                                                    <td>
                                                        <div disabled v-bind="item.item_id">
                                                            <div v-for='(product, index) in items' :key="index"
                                                                :value="product.item_id">
                                                                <div type="text" v-if="item.item_id == product.item_id">{{
                                        product.item_name
                                    }}
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div type="text">{{ item.order_qty }}</div>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="row g-3 mb-3">
                                    <div v-if="form.product_type == 'matrix'" class="col-md-12">
                                        <label class="form-label">Matrix Configuration List:</label>
                                        <table id="matrixTable" class="table table-striped mb-5" style="width:100%">
                                            <thead>
                                                <tr>
                                                    <th v-for="(matrixItem, index) in form.matrix_details" :key="index"
                                                        scope="col">{{ index }}</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td v-for="(matrixItem, index) in form.matrix_details" :key="index">
                                                        <div class="text" v-for="(item, i) in matrixItem" :key="i"
                                                            :value="item">{{ item }}</div>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="row g-3 mb-3">
                                    <div class="col-md-3">
                                        <label class="form-label" for="ASIN">ASIN:</label>
                                        <input type="text" id="ASIN" class="form-control form-control-sm"
                                            v-model.trim="form.ASIN" disabled />
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label" for="FNSKU">FNSKU:</label>
                                        <input type="text" id="FNSKU" class="form-control form-control-sm"
                                            v-model.trim="form.FNSKU" disabled />
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label" for="barcode">Barcode:</label>
                                        <input type="text" id="barcode" class="form-control form-control-sm"
                                            v-model.trim="form.barcode" disabled />
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label" for="hsn_no">HSN No:</label>
                                        <input type="text" id="hsn_no" class="form-control form-control-sm"
                                            v-model.trim="form.hsn_no" disabled />
                                    </div>
                                </div>
                                <div class="form-outline mb-2">
                                    <label class="form-label" for="image">Image:</label>
                                </div>
                                <div class="form-outline mb-4">
                                    <img id="image"
                                        :src="$store.getters['getAppAssetUrl'] + /ProductImages/ + form.product_image"
                                        height="300" width="500" />
                                </div>
                                <div class="row g-3 mb-3">
                                    <div class="col-md-2">
                                        <label class="form-label" for="volume">Volume:</label>
                                        <input type="text" id="volume" class="form-control form-control-sm"
                                            v-model.trim="form.volume" disabled />
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label" for="length">Length:</label>
                                        <input type="text" id="length" class="form-control form-control-sm"
                                            v-model.trim="form.length" disabled />
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label" for="width">Width:</label>
                                        <input type="text" id="width" class="form-control form-control-sm"
                                            v-model.trim="form.width" disabled />
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label" for="height">Height:</label>
                                        <input type="text" id="height" class="form-control form-control-sm"
                                            v-model.trim="form.height" disabled />
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label" for="weightMinor">Weight(Min):</label>
                                        <input type="text" id="width" class="form-control form-control-sm"
                                            v-model.trim="form.weight_minor" disabled />
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label" for="weightMajor">Weight(Max):</label>
                                        <input type="text" id="weightMajor" class="form-control form-control-sm"
                                            v-model.trim="form.weight_major" disabled />
                                    </div>
                                </div>
                                <div class="row g-3 mb-3">
                                    <!-- Cost -->
                                    <div class="col-md-3">
                                        <label class="form-label" for="unitCost">Unit Cost:</label>
                                        <input type="text" id="unitCost" class="form-control form-control-sm"
                                            v-model.trim="form.unit_cost" disabled />
                                    </div>
                                    <div class="col-md-1">
                                        <label class="form-label" for="usageUnit">Unit:</label>
                                        <select v-model="form.usage_unit" id="usageUnit" class="form-select form-select-sm"
                                            disabled>
                                            <option value="Inch">Inch</option>
                                            <option value="Kilogram">Kilogram</option>
                                            <option value="Length">Length</option>
                                            <option value="Liter">Liter</option>
                                            <option value="Meter">Meter</option>
                                            <option value="Ounce">Ounce</option>
                                            <option value="Pack">Pack</option>
                                            <option value="Pound">Pound</option>
                                        </select>
                                    </div>
                                    <!-- QTY/Unit -->
                                    <div class="col-md-2">
                                        <label class="form-label" for="QTY">QTY/Unit:</label>
                                        <input type="text" id="QTY" class="form-control form-control-sm"
                                            v-model.trim="form.qty_unit" disabled />
                                    </div>
                                    <!-- Shipping Cost -->
                                    <div class="col-md-2">
                                        <label class="form-label" for="shippingCost">Shipping Cost:</label>
                                        <input type="text" id="shippingCost" class="form-control form-control-sm"
                                            v-model.trim="form.shipping_cost" disabled />
                                    </div>
                                    <!-- CGST -->
                                    <div class="col-md-2">
                                        <label class="form-label" for="cgst">CGST:</label>
                                        <input type="text" id="cgst" class="form-control form-control-sm"
                                            v-model.trim="form.cgst_percent" disabled />
                                    </div>
                                    <!-- SGST -->
                                    <div class="col-md-2">
                                        <label class="form-label" for="sgst">SGST:</label>
                                        <input type="text" id="sgst" class="form-control form-control-sm"
                                            v-model.trim="form.sgst_percent" disabled />
                                    </div>
                                </div>
                                <div class="row g-3 mb-3">
                                    <!-- Category Dropdown -->
                                    <div class="col md-3">
                                        <label class="form-label" for="selectCategory">Product Category:</label>
                                        <select v-model="form.selectedCategory" class="form-select form-select-sm"
                                            id="selectCategory" @change="setSelectedCategory" multiple disabled>
                                            <option v-for="(category, index) in categoryDropDown" :key="index"
                                                :value="category.id">
                                                {{ category.name }}</option>
                                        </select>
                                    </div>
                                    <!-- Contact Dropdown -->
                                    <div class="col md-3">
                                        <label class="form-label" for="selectContact">Contact Name:</label>
                                        <select v-model="form.contact_name" class="form-select form-select-sm"
                                            id="selectContact" @change="setSelectedContact" disabled>
                                            <option v-for="(contact, index) in contactsList" :key="index"
                                                :value="contact.id">
                                                {{ contact.first_name }}&nbsp;{{ contact.last_name }}</option>
                                        </select>
                                    </div>
                                    <!-- Vendor Name Dropdown -->
                                    <div class="col md-3">
                                        <label class="form-label" for="selectVendor">Preferred Vendor:</label>
                                        <select v-model="form.vendor" class="form-select form-select-sm" id="selectVendor"
                                            @change="setSelectedVendor" disabled>
                                            <option v-for="(vendor, index) in vendorsList" :key="index" :value="vendor.id">
                                                {{ vendor.name }}</option>
                                        </select>
                                    </div>
                                    <!-- Manufacturer Dropdown -->
                                    <div class="col md-3">
                                        <label class="form-label" for="selectManufacturer">Manufacturer:</label>
                                        <select v-model="form.manufacturer" class="form-select form-select-sm"
                                            id="selectManufacturer" @change="setSelectedManufacturer" disabled>
                                            <option v-for="(manufacturer, index) in manufacturerList" :key="index"
                                                :value="manufacturer.id">
                                                {{ manufacturer.name }}</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row g-3 mb-3">
                                    <div class="col-md-3">
                                        <label class="form-label" for="sales_start_date">Sales Start Date:</label>
                                        <input type="date" id="sales_start_date" class="form-control form-control-sm"
                                            v-model.trim="form.sales_start_date" disabled />
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label" for="sales_end_date">Sales End Date:</label>
                                        <input type="date" id="sales_end_date" class="form-control form-control-sm"
                                            v-model.trim="form.sales_end_date" disabled />
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label" for="support_start_date">Support Start Date:</label>
                                        <input type="date" id="support_start_date" class="form-control form-control-sm"
                                            v-model.trim="form.support_start_date" disabled />
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label" for="support_end_date">Support End Date:</label>
                                        <input type="date" id="support_end_date" class="form-control form-control-sm"
                                            v-model.trim="form.support_expiry_date" disabled />
                                    </div>
                                </div>
                                <div>
                                    <h5 class="mb-5">SEO Info:</h5>
                                </div>
                                <div class="row g-3 mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label" for="SEO_title">SEO Title:</label>
                                        <input type="text" id="SEO_title" class="form-control form-control-sm"
                                            v-model.trim="form.SEO_title" disabled />
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label" for="SEO_keywords">SEO Keywords:</label>
                                        <input type="text" id="SEO_keywords" class="form-control form-control-sm"
                                            v-model.trim="form.SEO_keywords" disabled />
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label" for="SEO_description">SEO Description:</label>
                                        <textarea type="text" id="SEO_description" class="form-control form-control-sm"
                                            v-model.trim="form.SEO_description" disabled />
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
import Form from 'vform';
import { mapActions } from 'vuex'
import Navigation from '../../components/Navigation.vue';
import AppFooter from '../../components/Footer.vue';
import { useCookies } from "vue3-cookies";
import axios from 'axios';
import NavSideBar from '../../components/NavSideBar.vue';
const { cookies } = useCookies();
export default {
    data() {
        return {
            id: '',
            form: new Form({
                item_code: '',
                item_name: '',
                sales_start_date: '',
                sales_end_date: '',
                support_start_date: '',
                support_expiry_date: '',
                contact_name: '',
                website: '',
                manufacturer: '',
                part_no: '',
                hsn_no: '',
                vendor: '',
                product_type: '',
                unit_cost: '',
                cgst_percent: 0,
                sgst_percent: 0,
                usage_unit: '',
                qty_unit: '',
                barcode: '',
                ASIN: '',
                FNSKU: '',
                volume: '',
                length: '',
                width: '',
                height: '',
                weight_minor: '',
                weight_major: '',
                shipping_cost: '',
                product_image: '',
                image_data: '',
                product_description: '',
                SEO_description: '',
                SEO_keywords: '',
                SEO_title: '',
                selectedCategory: [],
                subItems: [],
                matrix_details: {},
            }),
            vendorsList: [],
            items: [],
            manufacturerList: [],
            contactsList: [],
            categoryList: [],
            categoryDropDown: [],
            matrixConfigList: [],
            page: '',
            fromList: false,
        };
    },
    components: {
        Navigation,
        AppFooter,
        NavSideBar,
    },
    computed: {},
    beforeMount() {
        this.id = this.$route.params.id;
        if (this.$route.query.page) {
            this.fromList = true;
            this.page = this.$route.query.page;
        }
    },
    async mounted() {
        window.scroll(0, 0);
        await this.dropdownData();
        await this.getFormData(this.id);
        this.displayCategory();
    },
    methods: {
        prevPage() {
            this.$router.back();
        },
        ...mapActions({
            CategoryData: 'category/getCategoryList',
            VendorData: 'vendor/getVendorsList',
            ManufacturerData: 'manufacturer/getManufacturersList',
            ContactData: 'contact/getContactsList'
        }),
        displayCategory() {
            for (var key in this.categoryList) {
                if (this.form.selectedCategory.includes(this.categoryList[key].id)) {
                    this.categoryDropDown.push(this.categoryList[key])
                }
            }
        },
        async getFormData(id) {
            this.gIndicator('start')
            try {
                return await axios.get(
                    this.$store.getters['getAppApiUrl'] + '/items/' + parseInt(id),
                    {
                        headers: {
                            'Authorization': 'Bearer' + cookies.get('access_token')
                        }
                    }).then((res) => {
                        for (var key in this.form) {
                            if (res.data.data[key]) {
                                this.form[key] = res.data.data[key];
                            }
                        }
                        for (var i = 0; i < res.data.subItems.length; i++) {
                            var tempItem = {
                                item_id: '',
                                item_name: '',
                                order_qty: '',
                            }
                            tempItem.item_id = res.data.subItems[i]['sub_product_id'];
                            tempItem.order_qty = res.data.subItems[i]['quantity'];
                            this.form.subItems.push(tempItem);
                        }
                        this.form.selectedCategory = res.data.category;
                        return;
                    }).catch(e => {
                        console.log('Error in get product API call', e);
                    })
            } catch (error) {
                console.log('Error', error);
            } finally {
                this.gIndicator('stop');
            }
        },
        async dropdownData() {
            this.gIndicator('start')
            try {
                const catRes = await this.CategoryData(); //gets the data for Category dropdown
                const venRes = await this.VendorData();   //gets the data for Vendor dropdown
                const manRes = await this.ManufacturerData(); //gets the data for Manufacturer dropdown
                const contRes = await this.ContactData(); //gets the data for Contact dropdown
                this.categoryList = catRes.data.data;
                this.vendorsList = venRes.data.data;
                this.manufacturerList = manRes.data.data;
                this.contactsList = contRes.data.data;
                this.itemList();
            } catch (error) {
                console.log('Error in getting dowpdown data', error);
            } finally {
                this.gIndicator('stop')
            }
        },
        async itemList() {
            this.gIndicator('start');
            try {
                // axios api call
                await axios({
                    method: 'GET',
                    url: this.$store.getters['getAppApiUrl'] + '/items/all',
                    headers: {
                        'Authorization': 'Bearer ' + cookies.get('access_token')
                    }
                }).then((res) => {
                    this.items = res.data.data;
                }).catch(e => {
                    console.log('Error in get items api call', e);
                });
            } catch (error) {
                console.log('Error in get items api call', error);
            } finally {
                this.gIndicator('stop');
            }
        },
    }
};
</script>
<style scoped>
table,
th,
td {
    border: 1px solid black;
    border-collapse: collapse;
}
</style>