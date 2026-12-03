<template>
    <section class="main-wrapper">
        <nav-side-bar></nav-side-bar>
        <div class="main-wrapper__container">
            <Navigation component-name="Pricebook" route="/pricebook" sub-component-name="Edit Pricebook" :sub-route="$route.fullPath"></Navigation>
            <div class="main-wrapper__aside">
                <div class="table-wrapp card">
                    <div class="card-ttl">
                        <h5>Edit Pricebook</h5>
                        <div class="float-right">
                            <router-link v-if="fromList" :to="'/pricebook?page=' + page"
                                class="btn btn-primary"
                                style="height: 35px;">Back</router-link>&nbsp;
                            <button v-else class="btn btn-primary" @click="prevPage()"
                                style="height: 35px;">Back</button>&nbsp;
                            <router-link
                                :to="{ name: 'viewPricebook', params: { id: id }, query: { page: page } }"
                                class="btn btn-primary" v-if="can('Pricebook')"
                                style="height: 35px;">View</router-link>&nbsp;
                        </div>
                    </div>  
                    <div class="table-wrapp__inner">
                        <Alert-error :form="form"><strong>Error! </strong>Problems with your input</Alert-error>
                        <div id="successMessage" style="display: none;" class="alert alert-success">
                            <strong>Success! </strong>Record Saved Successfully.
                        </div>
                        <form @submit.prevent="edit()">
                            <div class="row">
                                <!-- Name input -->
                                <div class="col-md-6 mb-3 required">
                                    <label class="form-label" for="name">Name:</label>
                                    <input autocomplete="off" ref="name" v-model="form.name" type="text"
                                        id="name" class="form-control form-control-sm"
                                        placeholder="Enter Name" />
                                    <HasError :form="form" field="name" />
                                </div>
                                <div class="row g-3 mb-3">
                                    <div class="col-md-4">
                                        <label class="checkbox-inline" for="specialPrice"> 
                                            <input v-model="form.special_price" type="checkbox"
                                            id="specialPrice" class="form-check-input" true-value="1" false-value="0"/>
                                        Special Price ?</label>
                                        <HasError :form="form" field="special_price" />
                                    </div>
                                    <div class="col-md-4">
                                        <label class="checkbox-inline" for="vendorOnly"> 
                                        <input v-model="form.vendor_only" type="checkbox"
                                            id="vendorOnly" class="form-check-input" true-value="1" false-value="0"/>
                                        Vendors Only ?</label>
                                        <HasError :form="form" field="vendor_only" />
                                    </div>
                                </div>
                                <div v-if="form.special_price == '1'" class="row g-3 mb-3">
                                    <div class="col-md-4">
                                        <label class="form-label" for="special_price_start">Special price start:</label>
                                        <input autocomplete="off" v-model="form.special_price_start" type="date"
                                            id="special_price_start" class="form-control form-control-sm"/>
                                        <HasError :form="form" field="special_price_start" />
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label" for="special_price_end">Special price end:</label>
                                        <input autocomplete="off" v-model="form.special_price_end" type="date"
                                            id="special_price_end" class="form-control form-control-sm"/>
                                        <HasError :form="form" field="special_price_end" />
                                    </div>
                                </div>
                                <!-- Description Input -->
                                <div class="col-md-12 mb-4">
                                    <label class="form-label" for="description">Description:</label>
                                    <textarea autocomplete="off" v-model="form.description" type="text"
                                        id="description" class="form-control form-control-sm"
                                        placeholder="Enter Description" />
                                </div>
                                <div class="col-12 d-flex justify-content-end"> 
                                    <button type="submit" v-if="can('Pricebook Edit')" class="btn btn-primary ms-3">Update</button>
                                </div>
                            </div>
                        </form>
                    </div> 
                </div>
                <div class="table-wrapp card mt-3">
                    <div class="card-ttl">
                        <h5>Products List</h5>
                        <div class="float-right">
                            <button type="button" class="btn btn-primary"
                                v-if="can('Item Master')" @click="addProduct()"
                                style="height: 35px;">Add Product
                            </button>
                            <button type="button" style="height: 35px;" v-if="can('Pricebook Edit')" class="btn btn-primary ms-3" @click="saveProducts()">Store</button>
                        </div>
                    </div>  
                    <div class="table-wrapp__inner">
                        <div id="successMessageProduct" style="display: none;" class="alert alert-success">
                            <strong>Success! </strong>Record Saved Successfully.
                        </div>
                        <div id="errorMessageProduct" style="display: none;" class="alert alert-danger"></div>
                        <form @submit.prevent="">
                            <div class="row g-3">
                                <div class="row g-3 mb-3">
                                <table id="itemsTable" class="table table-striped table-bordered mb-5" style="width:100%">
                                    <colgroup>
                                        <col style="width: 5%">
                                        <col style="width: 20%">
                                        <col style="width: 20%">
                                        <col style="width: 5%">
                                        <col style="width: 10%">
                                        <col style="width: 10%">
                                        <col style="width: 10%">
                                    </colgroup>
                                    <thead>
                                        <tr>
                                            <th scope="col">Sr.No</th>
                                            <th scope="col">Product Name</th>
                                            <th scope="col">Product Code</th>
                                            <th scope="col">Qty</th>
                                            <th scope="col">Unit Cost</th>
                                            <th scope="col">List Price</th>
                                            <th scope="col">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="(item, index) in form.productsList" :key="index">
                                            <td>
                                                <div :id="'itemList' + index">{{ index + 1 }}</div>
                                            </td>
                                            <td>
                                                <multiselect ref="multiselect" v-model="form.productsList[index]"
                                                    :options="products" label="item_name" track-by="item_id"
                                                    searchable="true" @select="setItemDetails(index, form.productsList[index].item_id, form.productsList[index].item_name, form.productsList[index].item_code, form.productsList[index].unit_cost, form.productsList[index].total_qty, form.productsList[index].list_price, true)"
                                                    @remove="deselectItem(index)">
                                                </multiselect>
                                                <span class="invalid-feedback d-block" v-if="!form.productsList[index].item_id && !item.validRecord">Please
                                                    Select
                                                    at least one item</span>
                                            </td>
                                            <td>{{ item.item_code }}</td>
                                            <td>
                                                {{ item.total_qty }}
                                            </td>
                                            <td>
                                                {{ item.unit_cost }}
                                            </td>
                                            <td>
                                                <input v-model="item.list_price" type="text" id="form3Example3"
                                                    class="form-control form-control-sm" placeholder="Enter Item Discount"
                                                    @change="setItemDetails(index, item.item_id, item.item_name, item.item_code, item.unit_cost, item.total_qty, item.list_price)"
                                                    :onkeypress="keyValidation" />
                                                <span class="invalid-feedback d-block" v-if="!form.productsList[index].list_price && !item.validRecord">
                                                    List Price is required</span>
                                            </td>
                                            <td>
                                                <router-link to="" class="text-dark" data-bs-toggle="modal"
                                                    data-bs-target="#deleteItemModal" @click="openDeleteModal(index)">
                                                    <fa icon="trash" />
                                                </router-link>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            </div>
                        </form>
                    </div> 
                </div>
            </div>
            <!-- Delete Modal -->
            <div class="modal fade" id="deleteItemModal" data-bs-keyboard="false" data-bs-backdrop="static" tabindex="-1"
                aria-labelledby="deleteItemModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="deleteItemModal">Delete Item</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                                @click="cancelDelete()"></button>
                        </div>
                        <div class="modal-body">
                            <h6>Are you sure you want to remove <b>Product No: {{ deleteIndex + 1 }}</b> from the list ?</h6>
                            <div class="text-center text-sm-start mt-4 pt-2">
                                <button type="button" class="btn btn-danger btn-sm" data-bs-dismiss="modal"
                                    aria-label="Close" style="padding-left: 2.5rem; padding-right: 2.5rem;"
                                    @click="cancelDelete()">No</button>

                                <button type="button" class="btn btn-primary btn-sm" @click="deleteItem(deleteIndex)"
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
import Form from 'vform'
import { HasError, AlertError, AlertSuccess } from 'vform/src/components/bootstrap5'
import { useCookies } from "vue3-cookies";
const { cookies } = useCookies();
import Navigation from '../../../components/Navigation.vue';
import AppFooter from '../../../components/Footer.vue';
import { mapActions } from 'vuex';
import NavSideBar from '../../../components/NavSideBar.vue';
import Multiselect from 'vue-multiselect'
import 'vue-multiselect/dist/vue-multiselect.css'
import axios from 'axios';

export default {
    data() {
        return {
            id: '',
            page: '',
            form: new Form({
                name: '',
                special_price: '',
	            special_price_start: '',
	            special_price_end: '',
	            vendor_only: '',
                description: '',
                productsList: [],
            }),
            deleteIndex:'',
            products: [],
            selectedProductIds: [],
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
        Multiselect,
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
        await this.getProductList();
        this.showPricebook(this.id);
    },
    methods: {
        prevPage() {
            this.$router.back();
        },

        openDeleteModal(index){
            $('#deleteItemModal').show();
            this.deleteIndex = index;
        },

        cancelDelete(){
            this.deleteIndex = '';
        },

        deleteItem(index){
            this.form.productsList.splice(index, 1);
            this.selectedProductIds.splice(index, 1);
            $('#deleteItemModal').hide();
            this.deleteIndex = '';
        },

        async showPricebook(id) {
            try {
                this.gIndicator('start');
                return await axios.get(
                    this.$store.getters['getAppApiUrl'] + '/pricebook/' + id,
                    {
                        headers: {
                            'Authorization': 'bearer' + cookies.get('access_token')
                        }
                    }).then((res) => {
                        this.form.name = res.data.pricebook.name;
                        this.form.special_price = res.data.pricebook.special_price;
                        this.form.special_price_start = res.data.pricebook.special_price_start;
                        this.form.special_price_end = res.data.pricebook.special_price_end;
                        this.form.vendor_only = res.data.pricebook.vendor_only;
                        this.form.description = res.data.pricebook.description;

                        for(var i=0; i<res.data.productsList.length; i++){
                            const Item ={
                                item_id: res.data.productsList[i].product_id,
                                unit_cost: res.data.productsList[i].unit_cost,
                                list_price: res.data.productsList[i].listprice,
                                validRecord: true,
                            }
                            
                            for(var j=0; j<this.products.length; j++){
                                if(Item.item_id == this.products[j].item_id){
                                    Item.item_name = this.products[j].item_name;
                                    Item.item_code = this.products[j].item_code;
                                    Item.total_qty = this.products[j].total_qty;
                                }
                            }
                            this.form.productsList.splice(i, 1, Item);
                            this.selectedProductIds.splice(i, 1, res.data.productsList[i].product_id);
                        }
                        return res;
                    }).catch(e => {
                        console.log('Error in getiing Pricebook details', e);
                    })
            } catch (error) {
                console.log('Error in show getting pricebook details', error);
            } finally {
                this.gIndicator('stop');
            }
        },

        async edit() {
            this.gIndicator('start');
            try {
                return await this.form.patch(
                    this.$store.getters['getAppApiUrl'] + '/pricebook/edit/' + this.id,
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
                        console.log('Error in Save Pricebook API call', e)
                        window.scroll(0, 0);
                        this.focusErrorField(this.form);
                    })
            } catch (error) {
                console.log('Error', error);
            } finally {
                this.gIndicator('stop');
            }
        },

        addProduct(){
            const product = {
                item_id: '',
                item_name: '',
                item_code: '',
                unit_cost: '',
                total_qty: '',
                list_price: '',
                validRecord: true,
            };

            this.form.productsList.push(product);
        },

        setItemDetails(index, item_id, item_name, item_code, unit_cost, total_qty, list_price, select=false){
            if(!select){
                this.form.productsList[index].item_id = item_id;
                this.form.productsList[index].item_name = item_name;
                this.form.productsList[index].item_code = item_code;
                this.form.productsList[index].unit_cost = unit_cost;
                this.form.productsList[index].total_qty = total_qty;
                this.form.productsList[index].list_price = list_price;
                this.form.productsList[index].validRecord = true;
            }else{
                if(!this.selectedProductIds.includes(item_id)){
                    this.selectedProductIds.splice(index, 1, item_id);
                    this.form.productsList[index].item_id = item_id;
                    this.form.productsList[index].item_name = item_name;
                    this.form.productsList[index].item_code = item_code;
                    this.form.productsList[index].unit_cost = unit_cost;
                    this.form.productsList[index].total_qty = total_qty;
                    this.form.productsList[index].list_price = list_price;
                    this.form.productsList[index].validRecord = true;
                }else{
                    alert('Option is already selected');
                    const Item = {
                        item_id: '',
                        item_name: '',
                        item_code: '',
                        unit_cost: '',
                        total_qty: '',
                        list_price: '',
                        validRecord: true,
                    }
                    this.form.productsList.splice(index, 1, Item);
                    this.selectedProductIds.splice(index, 1, 0)
                }
            }
        },

        deselectItem(index){
            const Item = {
                item_id: '',
                item_name: '',
                item_code: '',
                unit_cost: '',
                total_qty: '',
                list_price: '',
                validRecord: '',
            }
            this.form.productsList.splice(index, 1, Item);
            this.selectedProductIds.splice(index, 1, 0)
        },

        keyValidation() {
            return (event.charCode != 8 && event.charCode == 0 || (event.charCode == 46 || (event.charCode >= 48 && event.charCode <= 57)))
        },

        async getProductList() {
            this.gIndicator('start');
            try {
                // axios api call
                await axios({
                    method: 'GET',
                    url: this.$store.getters['getAppApiUrl'] + '/items/all?pricebook=true',
                    headers: {
                        'Authorization': 'Bearer ' + cookies.get('access_token')
                    }
                }).then((res) => {
                    this.products = res.data.data;
                }).catch(e => {
                    console.log('Error in get products api call', e);
                });
            } catch (error) {
                console.log('Error in get products api call', error);
            } finally {
                this.gIndicator('stop');
            }
        },

        async saveProducts() {
            if(this.form.productsList.length){
                for(var i=0; i<this.form.productsList.length; i++){
                    if(!this.form.productsList[i].item_id || !this.form.productsList[i].list_price){
                        this.form.productsList[i].validRecord = false;
                    }else{
                        this.form.productsList[i].validRecord = true;
                    }
                }

                try {
                    this.gIndicator('start');
                    return await axios.post(
                        this.$store.getters['getAppApiUrl'] + '/pricebook/add-products/' + this.id,
                        this.form.productsList,
                        {
                            headers: {
                                'Authorization': 'Bearer' + cookies.get('access_token')
                            }
                        }).then((res) => {
                            $('#successMessageProduct').show();
                            setTimeout(function () {
                                $('#successMessageProduct').hide();
                            }, 3000);
                            return res
                        }).catch(e => {
                            console.log('Error in Save product API call', e)
                            $('#errorMessageProduct').show();
                            $('#errorMessageProduct').text('Record Save Unsuccessful');
                            setTimeout(function () {
                                $('#errorMessageProduct').hide();
                            }, 3000);
                        })
                } catch (error) {
                    $('#errorMessageProduct').show();
                    $('#errorMessageProduct').text('Record Save Unsuccessful');
                    setTimeout(function () {
                        $('#errorMessageProduct').hide();
                    }, 3000);
                    console.log('Error', error);
                } finally {
                    this.gIndicator('stop');
                }
            }else{
                $('#errorMessageProduct').show();
                $('#errorMessageProduct').text('Please Add Atleast 1 Item');
                setTimeout(function () {
                    $('#errorMessageProduct').hide();
                }, 3000);
            }
        },
    }
}
</script>