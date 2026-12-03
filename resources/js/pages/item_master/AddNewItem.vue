<template>
    <section class="main-wrapper">
        <nav-side-bar></nav-side-bar>
        <div class="main-wrapper__container">
            <Navigation component-name="Products List" route="/itemmaster" sub-component-name="Create Product" :sub-route="$route.fullPath"></Navigation>
            <div class="main-wrapper__aside">
                <div class="table-wrapp card">
                    <div class="card-ttl">
                        <h5>Create Product</h5>
                        <button type="button" class="btn btn-primary" @click="prevPage()" style="height: 35px;">Back</button>
                    </div>  
                    <div class="table-wrapp__inner">
                        <Alert-error :form="form"><strong>Error! </strong>Problems with your input</Alert-error>
                        <div id="successMessage" style="display: none;" class="alert alert-success">
                            <strong>Success! </strong>Record Saved Successfully.
                        </div>
                        <form @submit.prevent="register">
                            <div class="row">
                                <div>
                                    <h5 class="mb-5">Product Info:</h5>
                                </div>
                                <div class="row g-3 mb-3">
                                    <!-- item code input -->
                                    <div class="col md-6 required">
                                        <label class="form-label" for="item_code">Item Code:</label>
                                        <input autocomplete="off" ref="item_code" type="text" id="item_code"
                                            class="form-control form-control-sm" placeholder="Enter Item Code"
                                            v-model.trim="form.item_code" @change="form.errors.clear('item_code')"
                                            :disabled="disableItemCode" />
                                        <HasError :form="form" field="item_code" />
                                        <div class="mt-1 alert alert-warning" v-if="disableItemCode && !form.item_code">
                                            <fa icon="lightbulb" /> Auto Generation Of Item Code Is On
                                        </div>
                                    </div>
                                    <!-- item Name input -->
                                    <div class="col md-6 required">
                                        <label class="form-label" for="item_name">Item Name:</label>
                                        <input autocomplete="off" ref="item_name" type="text" id="item_name"
                                            class="form-control form-control-sm" placeholder="Enter Item Name"
                                            v-model.trim="form.item_name" @change="form.errors.clear('item_name')" />
                                        <HasError :form="form" field="item_name" />
                                    </div>
                                </div>
                                <div class="row g-3 mb-3">
                                    <!--Website -->
                                    <div class="col md-3">
                                        <label class="form-label" for="website">Website:</label>
                                        <input autocomplete="off" ref="website" type="text" id="website"
                                            class="form-control form-control-sm" placeholder="Enter Website"
                                            v-model.trim="form.website" />
                                        <HasError :form="form" field="website" />
                                    </div>
                                    <!-- Part No -->
                                    <div class="col-md-3">
                                        <label class="form-label" for="part">Part No:</label>
                                        <input autocomplete="off" ref="part_no" type="text" id="part"
                                            class="form-control form-control-sm" placeholder="Enter Part No"
                                            v-model.trim="form.part_no" />
                                        <HasError :form="form" field="part_no" />
                                    </div>
                                    <!-- Product Type -->
                                    <div class="col-md-3">
                                        <label class="form-label" for="productType">Product Type:</label>
                                        <select v-model="form.product_type" ref="product_type" id="productType"
                                            class="form-select form-select-sm">
                                            <option value="basic">Basic</option>
                                            <option value="matrix">Matrix</option>
                                            <option value="kit">Kit</option>
                                            <option value="assembly-product">Assembly Product</option>
                                        </select>
                                        <HasError :form="form" field="product_type" />
                                    </div>
                                </div>
                                <div class="row g-3 mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label" for="productDescription">Product Description:</label>
                                        <textarea autocomplete="off" ref="product_description" type="text"
                                            id="productDescription" class="form-control form-control-sm"
                                            placeholder="Enter Product Description"
                                            v-model.trim="form.product_description" />
                                        <HasError :form="form" field="product_description" />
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
                                                <col style="width: 5%">
                                            </colgroup>
                                            <thead>
                                                <tr>
                                                    <th scope="col">Sr.No</th>
                                                    <th scope="col">Product</th>
                                                    <th scope="col">Quantity</th>
                                                    <th scope="col">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr v-for="(item, index) in form.subItems" :key="index">
                                                    <td>
                                                        <div :id="'itemList' + index">{{ index + 1 }}</div>
                                                    </td>
                                                    <td>
                                                        <multiselect ref="multiselect" v-model="form.subItems[index]"
                                                            :options="items" label="item_name" track-by="item_id"
                                                            searchable="true" @select="selectItem(index)"
                                                            @remove="deselectItem(index)" tag-placeholder="add as new item"
                                                            tag-position="bottom">
                                                        </multiselect>
                                                        <span class="invalid-feedback d-block"
                                                            v-if="validItem === index">Please
                                                            Select
                                                            at least one item</span>
                                                    </td>
                                                    <td>
                                                        <input v-model="item.order_qty" type="text" id="form3Example3"
                                                            class="form-control form-control-sm"
                                                            placeholder="Enter Order Qty" :onkeypress="keyValidation" />
                                                        <span class="invalid-feedback d-block"
                                                            v-if="validItemQty === index">Invalid Quantity</span>
                                                    </td>
                                                    <td>
                                                        &nbsp;
                                                        <button type="button" class="text-dark"
                                                            @click="openDeleteModal(index)">
                                                            <fa icon="trash" />
                                                        </button>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                        <div class="text-center text-sm-start mt-4 pt-2">
                                            <button type="button" class="btn btn-primary btn-sm" @click="addItem"
                                                style="padding-left: 2.5rem; padding-right: 2.5rem;"
                                                @focus="form.errors.clear('subItems')">Add More</button>
                                            <HasError :form="form" field="subItems" />
                                            <span class="invalid-feedback d-block"
                                                v-if="(form.product_type == 'assembly-product' || form.product_type == 'kit') && form.subItems.length <= 0">Please
                                                Select
                                                at least one item</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="row g-3 mb-3">
                                    <div v-if="form.product_type == 'matrix'" class="col-md-12">
                                        <label class="form-label" id="matrixTableLabel">Matrix Configuration List:</label>
                                        <table id="matrixTable" class="table table-striped mb-5" style="width:100%">
                                            <thead>
                                                <tr>
                                                    <th v-for="(matrixItem, index) in matrixConfigList" :key="index"
                                                        scope="col">{{ matrixItem.field }}</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td v-for="(matrixItem, index) in matrixConfigList" :key="index">
                                                        <select v-model="form.matrix_details[matrixItem.field]"
                                                            class="form-select form-select-sm" multiple>
                                                            <option v-for="(item, i) in splitValues(matrixItem.value)"
                                                                :key="i" :value="item">{{ item }}</option>
                                                        </select>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                        <HasError :form="form" field="matrix_details" />
                                    </div>
                                </div>
                                <div class="row g-3 mb-3">
                                    <div class="col-md-3">
                                        <label class="form-label" for="hsn_no">HSN No:</label>
                                        <input autocomplete="off" ref="hsn_no" type="text" id="hsn_no"
                                            class="form-control form-control-sm" placeholder="Enter HSN number"
                                            v-model.trim="form.hsn_no" />
                                        <HasError :form="form" field="hsn_no" />
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label" for="ASIN">ASIN:</label>
                                        <input autocomplete="off" ref="ASIN" type="text" id="ASIN"
                                            class="form-control form-control-sm" placeholder="Enter ASIN number"
                                            v-model.trim="form.ASIN" />
                                        <HasError :form="form" field="ASIN" />
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label" for="FNSKU">FNSKU:</label>
                                        <input autocomplete="off" ref="FNSKU" type="text" id="FNSKU"
                                            class="form-control form-control-sm" placeholder="Enter FNSKU number"
                                            v-model.trim="form.FNSKU" />
                                        <HasError :form="form" field="FNSKU" />
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label" for="barcode">Barcode:</label>
                                        <input autocomplete="off" ref="barcode" type="text" id="barcode"
                                            class="form-control form-control-sm" placeholder="Enter Barcode number"
                                            v-model.trim="form.barcode" :disabled="disableBarcode" />
                                        <HasError :form="form" field="barcode" />
                                        <div class="mt-1 alert alert-warning" v-if="disableBarcode && !form.barcode">
                                            <fa icon="lightbulb" /> Auto Generation Of Barcode Is On
                                        </div>
                                    </div>
                                </div>
                                <div class="row g-3 mb-3">
                                    <div class="col-md-7">
                                        <label class="form-label" for="productImage">Product Image:</label><br>
                                        <img v-if="!form.newImage" id="image"
                                            :src="$store.getters['getAppAssetUrl'] + /ProductImages/ + form.product_image"
                                            alt="Select Image To Display" height="300" width="500" />
                                        <img v-else id="image" :src="form.newImage" alt="Select Image To Display"
                                            height="300" width="500" />
                                        <br>
                                        <br>
                                        <div class="d-flex form-group">
                                            <input autocomplete="off" type="file" accept="image/*" id="fileInput"
                                                class="form-control form-control-sm" ref="product_image"
                                                @change="handleFileUpload"
                                                style="width: 110px; color: transparent;" />&nbsp;&nbsp;
                                            <label v-if="form.product_image" for="productImage">{{ form.product_image
                                                }}</label>&nbsp;&nbsp;
                                            <label v-else for="productImage">Please upload a file</label>&nbsp;&nbsp;
                                            <button type="button" class="text-dark" @click="deleteImage()">
                                                <fa icon="trash" />
                                            </button>
                                        </div>
                                        <HasError :form="form" field="product_image" />
                                    </div>
                                </div>
                                <div class="row g-3 mb-3">
                                    <div class="col-md-2">
                                        <label class="form-label" for="volume">Volume:</label>
                                        <input autocomplete="off" ref="volume" type="text" id="volume"
                                            class="form-control form-control-sm" placeholder="Enter volume"
                                            v-model.trim="form.volume" :onkeypress="keyValidation" />
                                        <HasError :form="form" field="volume" />
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label" for="length">Length:</label>
                                        <input autocomplete="off" ref="length" type="text" id="length"
                                            class="form-control form-control-sm" placeholder="Enter length"
                                            v-model.trim="form.length" :onkeypress="keyValidation" />
                                        <HasError :form="form" field="length" />
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label" for="width">Width:</label>
                                        <input autocomplete="off" ref="width" type="text" id="width"
                                            class="form-control form-control-sm" placeholder="Enter width"
                                            v-model.trim="form.width" :onkeypress="keyValidation" />
                                        <HasError :form="form" field="width" />
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label" for="height">Height:</label>
                                        <input autocomplete="off" ref="height" type="text" id="height"
                                            class="form-control form-control-sm" placeholder="Enter height"
                                            v-model.trim="form.height" :onkeypress="keyValidation" />
                                        <HasError :form="form" field="length" />
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label" for="weightMinor">Weight(Min):</label>
                                        <input autocomplete="off" type="text" ref="weight_minor" id="width"
                                            class="form-control form-control-sm" placeholder="Enter Minimum Weight"
                                            v-model.trim="form.weight_minor" :onkeypress="keyValidation" />
                                        <HasError :form="form" field="weight_minor" />
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label" for="weightMajor">Weight(Max):</label>
                                        <input autocomplete="off" ref="weight_major" type="text" id="weightMajor"
                                            class="form-control form-control-sm" placeholder="Enter Maximum Weight"
                                            v-model.trim="form.weight_major" :onkeypress="keyValidation" />
                                        <HasError :form="form" field="length" />
                                    </div>
                                </div>
                                <div class="row g-3 mb-3">
                                    <!-- Cost -->
                                    <div class="col-md-3 required">
                                        <label class="form-label" for="unitCost">Unit Cost:</label>
                                        <input autocomplete="off" ref="unit_cost" type="text" id="unitCost"
                                            class="form-control form-control-sm" placeholder="Enter Cost"
                                            v-model.trim="form.unit_cost" :onkeypress="keyValidation"
                                            @change="form.errors.clear('unit_cost')" />
                                        <HasError :form="form" field="unit_cost" />
                                    </div>
                                    <div class="col-md-1">
                                        <label class="form-label" for="usageUnit">Unit:</label>
                                        <select v-model="form.usage_unit" ref="usage_unit" id="usageUnit"
                                            class="form-select form-select-sm">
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
                                        <input autocomplete="off" ref="qty_unit" type="text" id="QTY"
                                            class="form-control form-control-sm" placeholder="Enter Product Quantity"
                                            v-model.trim="form.qty_unit" :onkeypress="keyValidation" />
                                        <HasError :form="form" field="qty_unit" />
                                    </div>
                                    <!-- Shipping Cost -->
                                    <div class="col-md-2">
                                        <label class="form-label" for="shippingCost">Shipping Cost:</label>
                                        <input autocomplete="off" ref="shipping_cost" type="text" id="shippingCost"
                                            class="form-control form-control-sm" placeholder="Enter Shipping Cost"
                                            v-model.trim="form.shipping_cost" :onkeypress="keyValidation" />
                                        <HasError :form="form" field="shipping_cost" />
                                    </div>
                                    <!-- CGST -->
                                    <div class="col-md-2">
                                        <label class="form-label" for="cgst">CGST Percentage:</label>
                                        <input autocomplete="off" ref="cgst_percent" type="text" id="cgst"
                                            class="form-control form-control-sm" placeholder="Enter CGST Percentage"
                                            v-model.trim="form.cgst_percent" :onkeypress="keyValidation" />
                                        <HasError :form="form" field="cgst_percent" />
                                    </div>
                                    <!-- SGST -->
                                    <div class="col-md-2">
                                        <label class="form-label" for="sgst">SGST Percentage:</label>
                                        <input autocomplete="off" ref="sgst_percent" type="text" id="sgst"
                                            class="form-control form-control-sm" placeholder="Enter SGST Percentage"
                                            v-model.trim="form.sgst_percent" :onkeypress="keyValidation" />
                                        <HasError :form="form" field="sgst_percent" />
                                    </div>
                                </div>
                                <div class="row g-3 mb-3">
                                    <!-- Category Dropdown -->
                                    <div class="col md-3">
                                        <label class="form-label" for="selectCategory">Product Category:</label>
                                        <select v-model="form.selectedCategory" ref="selectedCategory"
                                            class="form-select form-select-sm" id="selectCategory"
                                            @change="setSelectedCategory" multiple>
                                            <option v-for="(category, index) in categoryList" :key="index"
                                                :value="category.id">
                                                {{ category.name }}</option>
                                            <option v-if="can('Add Category')"
                                                @click="addNewItem('category'), setStateData(form)">Add New</option>
                                        </select>
                                    </div>
                                    <!-- Contact Dropdown -->
                                    <div class="col md-3">
                                        <label class="form-label" for="selectContact">Contact Name:</label>
                                        <select v-model="form.contact_name" ref="contact_name"
                                            class="form-select form-select-sm" id="selectContact"
                                            @change="setSelectedContact">
                                            <option v-for="(contact, index) in contactsList" :key="index"
                                                :value="contact.id">
                                                {{ contact.first_name }}&nbsp;{{ contact.last_name }}</option>
                                            <option v-if="can('Add Contact')"
                                                @click="addNewItem('contact'), setStateData(form)">
                                                Add New</option>
                                        </select>
                                    </div>
                                    <!-- Vendor Name Dropdown -->
                                    <div class="col md-3">
                                        <label class="form-label" for="selectVendor">Preferred Vendor:</label>
                                        <select v-model="form.vendor" ref="vendor" class="form-select form-select-sm"
                                            id="selectVendor" @change="setSelectedVendor">
                                            <option v-for="(vendor, index) in vendorsList" :key="index" :value="vendor.id">
                                                {{ vendor.name }}</option>
                                            <option v-if="can('Add vendor')"
                                                @click="addNewItem('vendor'), setStateData(form)">
                                                Add New</option>
                                        </select>
                                    </div>
                                    <!-- Manufacturer Dropdown -->
                                    <div class="col md-3">
                                        <label class="form-label" for="selectManufacturer">Manufacturer:</label>
                                        <select v-model="form.manufacturer" ref="manufacturer"
                                            class="form-select form-select-sm" id="selectManufacturer"
                                            @change="setSelectedManufacturer">
                                            <option v-for="(manufacturer, index) in manufacturerList" :key="index"
                                                :value="manufacturer.id">
                                                {{ manufacturer.name }}</option>
                                            <option v-if="can('Add Manufacturer')"
                                                @click="addNewItem('manufacturer'), setStateData(form)">Add New
                                            </option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row g-3 mb-3">
                                    <div class="col md-3">
                                        <label class="form-label" for="sales_start_date">Sales Start Date:</label>
                                        <input autocomplete="off" ref="sales_start_date" type="date" id="sales_start_date"
                                            class="form-control form-control-sm" v-model.trim="form.sales_start_date" />
                                        <HasError :form="form" field="sales_start_date" />
                                    </div>
                                    <div class="col md-3">
                                        <label class="form-label" for="sales_end_date">Sales End Date:</label>
                                        <input autocomplete="off" ref="sales_end_date" type="date" id="sales_end_date"
                                            class="form-control form-control-sm" v-model.trim="form.sales_end_date" />
                                        <HasError :form="form" field="sales_end_date" />
                                    </div>
                                    <div class="col md-3">
                                        <label class="form-label" for="support_start_date">Support Start Date:</label>
                                        <input autocomplete="off" ref="support_start_date" type="date"
                                            id="support_start_date" class="form-control form-control-sm"
                                            v-model.trim="form.support_start_date" />
                                        <HasError :form="form" field="support_start_date" />
                                    </div>
                                    <div class="col md-3">
                                        <label class="form-label" for="support_end_date">Support End Date:</label>
                                        <input autocomplete="off" ref="support_expiry_date" type="date"
                                            id="support_end_date" class="form-control form-control-sm"
                                            v-model.trim="form.support_expiry_date" />
                                        <HasError :form="form" field="support_end_date" />
                                    </div>
                                </div>
                                <div>
                                    <h5 class="mb-5">SEO Info:</h5>
                                </div>
                                <div class="row g-3 mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label" for="SEO_title">SEO Title:</label>
                                        <input autocomplete="off" ref="SEO_title" type="text" id="SEO_title"
                                            class="form-control form-control-sm" placeholder="Enter SEO Title"
                                            v-model.trim="form.SEO_title" />
                                        <HasError :form="form" field="SEO_title" />
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label" for="SEO_keywords">SEO Keywords:</label>
                                        <input autocomplete="off" ref="SEO_keywords" type="text" id="SEO_keywords"
                                            class="form-control form-control-sm" placeholder="Enter SEO Keywords"
                                            v-model.trim="form.SEO_keywords" />
                                        <HasError :form="form" field="SEO_keywords" />
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label" for="SEO_description">SEO Description:</label>
                                        <textarea autocomplete="off" ref="SEO_description" type="text" id="SEO_description"
                                            class="form-control form-control-sm" placeholder="Enter SEO Description"
                                            v-model.trim="form.SEO_description" />
                                        <HasError :form="form" field="SEO_description" />
                                    </div>
                                </div>
                                <div class="col-12 d-flex justify-content-end"> 
                                    <button type="submit" v-if="can('Add Item')" class="btn btn-primary ms-3">Save</button>
                                </div>
                            </div>
                        </form>
                    </div> 
                </div>
            </div>
            <!-- Delete SubItems Modal -->
            <div class="modal fade" id="deleteItemModal" tabindex="-1" aria-labelledby="deleteItemModalLabel"
                aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="deleteItemModal">Delete Item</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <h6>Are you sure you want to delete item {{ deleteIndex + 1 }}?</h6>
                            <div class="text-center text-sm-start mt-4 pt-2">
                                <button type="submit" class="btn btn-danger btn-sm" data-bs-dismiss="modal"
                                aria-label="Close" style="padding-left: 2.5rem; padding-right: 2.5rem;">No</button>
                                
                                <button type="submit" class="btn btn-primary btn-sm" @click="deleteItem(deleteIndex)"
                                data-bs-toggle="modal" data-bs-target="#deleteItemModal"
                                style="padding-left: 2.5rem; padding-right: 2.5rem; margin-left:2rem;">Yes</button>
                            </div>
                        </div>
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
import { mapMutations } from 'vuex';
import { mapGetters } from 'vuex';
import { HasError, AlertError, AlertSuccess } from 'vform/src/components/bootstrap5'
import Multiselect from 'vue-multiselect'
import 'vue-multiselect/dist/vue-multiselect.css'
import Navigation from '../../components/Navigation.vue';
import AppFooter from '../../components/Footer.vue';
import { useCookies } from "vue3-cookies";
import NavSideBar from '../../components/NavSideBar.vue';
const { cookies } = useCookies();
export default {
    data() {
        return {
            deleteIndex: '',
            form: new Form({
                item_code: '',
                item_name: '',
                website: '',
                part_no: '',
                product_type: 'basic',
                image_data: '',
                product_description: '',
                barcode: '',
                hsn_no: '',
                ASIN: '',
                FNSKU: '',
                product_image: '',
                volume: '',
                length: '',
                width: '',
                height: '',
                weight_minor: '',
                weight_major: '',
                unit_cost: '',
                usage_unit: '',
                qty_unit: '',
                cgst_percent: 0,
                sgst_percent: 0,
                shipping_cost: '',
                selectedCategory: [],
                contact_name: '',
                vendor: '',
                manufacturer: '',
                sales_start_date: '',
                sales_end_date: '',
                support_start_date: '',
                support_expiry_date: '',
                SEO_title: '',
                SEO_keywords: '',
                SEO_description: '',
                newImage: true,
                matrix_details: {},
                subItems: [
                    {
                        item_id: '',
                        item_name: '',
                        order_qty: 1,
                    }
                ],
            }),
            validItem: null,
            validItemQty: null,
            disableItemCode: false,
            disableBarcode: false,
            vendorsList: [],
            manufacturerList: [],
            contactsList: [],
            categoryList: [],
            matrixConfigList: [],
            items: [],
            settings: {},
            selectedItemObj: [
                {
                    item_id: '',
                    item_name: '',
                    order_qty: 1,
                }
            ],
            formSaved: null,
            addNew: false,
        };
    },
    components: {
        Navigation,
        AppFooter,
        HasError,
        AlertError,
        AlertSuccess,
        Multiselect,
        NavSideBar,
    },
    computed: {
        ...mapGetters({
            getState: 'item/getFormData',
        }),
        productType() {
            return this.form.product_type;
        },
    },
    watch: {
        productType() {
            if (this.productType == 'matrix') {
                this.getMatrixConfig();
            }
        },
        settings() {
            this.disableFields();
        }
    },
    async mounted() {
        window.scroll(0, 0);
        this.addNew = false;
        await this.dropdownData();
        await this.itemList();
        this.getSettings();
        if (this.$route.query.duplicate) {
            await this.getFormData(this.$route.query.duplicate);
            this.form.newImage = false;
        }
        if (Object.keys(this.getState).length != 0 && !this.$route.query.duplicate && !this.getState.hasOwnProperty('ItemId')) {
            this.getStateData();
        }
        this.disableFields();
    },
    beforeRouteLeave(to, from, next) {
        if (this.addNew) {
            next();
        } else if (!this.formSaved) {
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
                    this.setStateData({});
                    this.formSaved = true;
                }
            } else {
                this.$router.back();
            }
        },
        ...mapMutations({
            setStateData: 'item/setFormData',
        }),
        ...mapActions({
            CategoryData: 'category/getCategoryList',
            VendorData: 'vendor/getVendorsList',
            ManufacturerData: 'manufacturer/getManufacturersList',
            ContactData: 'contact/getContactsList',
        }),
        disableFields() {
            if (this.settings.auto_generate_barcode && !this.form.barcode) {
                this.disableBarcode = true;
            } else if (this.form.barcode) {
                this.disableBarcode = true;
            }

            if (this.settings.auto_generate_product_code && !this.form.item_code) {
                this.disableItemCode = true;
            } else if (this.form.item_code) {
                this.disableItemCode = true;
            }
        },
        splitValues(values) {
            var filteredArr = values.split(',');
            filteredArr = filteredArr.filter(function (el) {
                return el != "";
            });
            return filteredArr;
        },
        getStateData() {
            this.gIndicator('start')
            try {
                var stateData = this.getState;
                for (var key in this.form) {
                    if (stateData[key]) {
                        this.form[key] = stateData[key];
                    }
                }
                return;
            } catch (error) {
                console.log('Error', error);
            } finally {
                this.gIndicator('stop');
            }
        },
        deleteImage() {
            if (this.form.product_image) {
                if (confirm('Are You Sure You Want To Delete Item Image?')) {
                    this.form.product_image = '';
                    this.form.image_data = '';
                    image.src = '#';
                    fileInput.value = '';
                }
            }
        },
        handleFileUpload(e) {
            const selectedImage = e.target.files[0];
            this.form.product_image = selectedImage.name;
            this.createBase64Image(selectedImage);
            if (selectedImage) {
                this.form.newImage = URL.createObjectURL(selectedImage);
            }
        },
        createBase64Image(uploadedImage) {                   // converting the image to base 64 string
            const reader = new FileReader();
            reader.onload = (e) => {

                this.form.image_data = e.target.result.replace("data:", "")
                    .replace(/^.+,/, "");
            };
            reader.readAsDataURL(uploadedImage);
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
            } catch (error) {
                console.log('Error in getting dropdown data', error);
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
        async getSettings() {
            this.gIndicator('start');
            try {
                // axios api call
                await axios({
                    method: 'GET',
                    url: this.$store.getters['getAppApiUrl'] + '/settings',
                    headers: {
                        'Authorization': 'Bearer ' + cookies.get('access_token')
                    }
                }).then((res) => {
                    this.settings = res.data.settings;
                }).catch(e => {
                    console.log('Error in get settings api call', e);
                });
            } catch (error) {
                console.log('Error in get settings api call', error);
            } finally {
                this.gIndicator('stop');
            }
        },
        async getMatrixConfig() {
            this.gIndicator('start');
            try {
                // axios api call
                await axios({
                    method: 'GET',
                    url: this.$store.getters['getAppApiUrl'] + '/matrix-config?dropdown=true',
                    headers: {
                        'Authorization': 'Bearer ' + cookies.get('access_token')
                    }
                }).then((res) => {
                    this.matrixConfigList = res.data.data;
                    for (var i = 0; i < this.matrixConfigList.length; i++) {
                        this.form.matrix_details[this.matrixConfigList[i].field] = [];
                    }
                }).catch(e => {
                    console.log('Error in get items api call', e);
                });
            } catch (error) {
                console.log('Error in get items api call', error);
            } finally {
                this.gIndicator('stop');
            }
        },
        resetForm() {
            this.form.reset();
            this.$refs.product_image.value = '';
            image.src = '';
            this.selectedItemObj = [{
                item_id: null,
                item_name: '',
                order_qty: 1,
            }];
        },
        keyValidation() {
            return (event.charCode != 8 && event.charCode == 0 || (event.charCode == 46 || (event.charCode >= 48 && event.charCode <= 57)))
        },
        addItem() {
            const Item = {
                item_id: '',
                item_name: '',
                order_qty: 1,
            }

            this.form.subItems.push(Item);
            this.selectedItemObj.push(Item);
        },
        selectItem(index) {
            if (this.selectedItemObj.length) {
                let newItem = false;
                for (var i = 0; i < this.selectedItemObj.length; i++) {
                    if (this.form.subItems[index].item_id == this.selectedItemObj[i].item_id) {
                        const Item = {
                            item_id: null,
                            item_name: '',
                            order_qty: 1,
                        }
                        alert('Option is selected already');
                        this.form.subItems.splice(index, 1, Item);
                        this.selectedItemObj.splice(index, 1, Item);
                        break;
                    } else {
                        if (!newItem && i == this.selectedItemObj.length - 1) {
                            this.selectedItemObj.splice(index, 1, this.form.subItems[index]);
                            newItem = true;
                            break;
                        }
                    }
                }
            } else {
                this.selectedItemObj.splice(index, 0, this.form.subItems[index]);
            }
        },
        deselectItem(index) {
            const Item = {
                item_id: null,
                item_name: '',
                order_qty: 1,
            }
            this.selectedItemObj.splice(index, 1, Item);
            this.form.subItems.splice(index, 1, Item);
        },
        openDeleteModal(index) {
            this.deleteIndex = index;
            $('#deleteItemModal').modal('show')
        },
        deleteItem(deleteIndex) {
            this.form.subItems.splice(deleteIndex, 1);
            this.selectedItemObj.splice(deleteIndex, 1);
            this.deleteIndex = '';
        },
        addNewItem(item) {
            this.addNew = true;
            if (item === 'contact') {
                this.$router.push({ path: '/contact/addContact' })
            }
            if (item === 'vendor') {
                this.$router.push({ path: '/vendors/addVendor' })
            }
            if (item === 'category') {
                this.$router.push({ path: '/category/addCategory' })
            }
            if (item === 'manufacturer') {
                this.$router.push({ path: '/manufacturer/addManufacturer' })
            }
        },
        async validate() {
            for (let i = 0; i < this.form.subItems.length; i++) {
                if (this.form.subItems[i].item_id && this.form.subItems[i].order_qty > 0) {
                    this.validItem = null;
                    this.validItemQty = null;
                } else {
                    if (!this.form.subItems[i].item_id) {
                        this.validItem = i;
                    } else {
                        this.validItem = null
                    }
                    if (this.form.subItems[i].order_qty <= 0) {
                        this.validItemQty = i;
                    } else {
                        this.validItemQty = null;
                    }
                    var items = document.getElementById('itemList' + i);
                    items.scrollIntoView({ behavior: 'smooth' });
                    break;
                }
            }
        },
        async register() {
            this.validate();
            var validForm = false;
            if ((this.form.product_type == 'assembly-product' || this.form.product_type == 'kit') && this.form.subItems.length <= 0) {
                document.getElementById('subItemsLabel').scrollIntoView('true');
            }
            else if ((this.form.product_type == 'assembly-product' || this.form.product_type == 'kit') && this.validItem == null && this.validItemQty == null) {
                validForm = true;
            }
            if (this.form.product_type == 'basic' || this.form.product_type == 'matrix') {
                validForm = true;
            }

            if (validForm) {
                this.gIndicator('start');
                try {
                    return await this.form.post(
                        this.$store.getters['getAppApiUrl'] + '/items',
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
                            console.log('Error in Save Item API call', e)
                            window.scroll(0, 0);
                            this.focusErrorField(this.form);
                            if (this.form.errors.has('matrix_details')) {
                                document.getElementById('matrixTableLabel').scrollIntoView('true');
                            }
                            if (this.form.errors.has('subItems')) {
                                document.getElementById('subItemsLabel').scrollIntoView('true');
                            }
                            this.formSaved = false;
                        })
                } catch (error) {
                    console.log('Error', error);
                    this.formSaved = false;
                } finally {
                    this.gIndicator('stop');
                    if (this.formSaved) {
                        this.resetForm();
                        this.setStateData({});
                    }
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
                            if (key == 'barcode' || key == 'item_code') {
                                this.form[key] = '';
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
                            this.selectedItemObj.push(tempItem);
                        }
                        this.form.selectedCategory = res.data.category;
                        this.getSelectedValues();
                        return;
                    }).catch(e => {
                        console.log('Error in get product API call', e);
                    })
            } catch (error) {
                console.log('Error', error);
            } finally {
                this.gIndicator('stop');
                this.disableFields();
            }
        },
        getSelectedValues() {
            for (var i = 0; i < this.form.subItems.length; i++) {
                for (var j = 0; j < this.items.length; j++) {
                    if (this.form.subItems[i].item_id == this.items[j].item_id) {
                        this.form.subItems[i].item_name = this.items[j].item_name;
                    }
                }
            }
        },
    }
};
</script>