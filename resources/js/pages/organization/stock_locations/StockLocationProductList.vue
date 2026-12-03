<template>
    <section class="main-wrapper">
        <nav-side-bar></nav-side-bar>
        <div class="main-wrapper__container">
            <Navigation component-name="Stock Location" route="/stock-location" sub-component-name="View Stock Location" :sub-route="'/stock-location/view/' + $route.params.id" sub-component-name2="Product List" :sub-route2="$route.fullPath"></Navigation>
            <div class="main-wrapper__aside">
                <div class="table-wrapp card">
                    <div class="card-ttl">
                        <h5>Product List</h5>
                        <button class="btn btn-primary" @click="prevPage()" style="height: 35px">Back</button>
                    </div>
                    <div class="table-wrapp__inner">
                        <pagination-nav :pagination-data="paginationData" @paginate="goToPage"></pagination-nav>
                        <table id="tbl-itemLocations" class="table table-striped table-bordered" cellspacing="0" width="100%">
                            <thead>
                                <tr>
                                    <th scope="col">Sr.No</th>
                                    <th scope="col">Item Code</th>
                                    <th scope="col">Item Name</th>
                                    <th scope="col">Quantity</th>
                                    <th scope="col">Reorder Level</th>
                                    <th scope="col">Preferred Stock Level</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(product, index) in products" :key="index">
                                    <td>
                                        <p class="h6">{{ paginationData.from + index }}</p>
                                    </td>
                                    <td>
                                        <div>{{ product.item_code }}</div>
                                    </td>
                                    <td>
                                        <div>{{ product.item_name }}</div>
                                    </td>
                                    <td>
                                        <div>{{ product.qty_in_stock }}</div>
                                    </td>
                                    <td>
                                        <div>{{ product.re_order_level }}</div>
                                    </td>
                                    <td>
                                        <div>{{ product.preferred_stock_level }}</div>
                                    </td>
                                    <td>
                                        <router-link v-if="can('stock location edit')" :to="'/stock-location/products-edit/' + product.id">
                                            <i class="bi bi-pencil"></i>
                                        </router-link>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        <pagination-nav :pagination-data="paginationData" @paginate="goToPage"></pagination-nav>
                    </div> 
                </div>
            </div>
            <app-footer></app-footer>
        </div>
    </section>
</template>

<script>
import Navigation from '../../../components/Navigation.vue';
import PaginationNav from '../../../components/PaginationNav.vue';
import AppFooter from '../../../components/Footer.vue';
import { useCookies } from "vue3-cookies";
import NavSideBar from '../../../components/NavSideBar.vue';
const { cookies } = useCookies();
export default {
    data() {
        return {
            id: '',
            products: {},
            paginationData: {},
            paginationUrl: '',
        };
    },
    components: {
        Navigation,
        PaginationNav,
        AppFooter,
        NavSideBar,
    },
    computed: {},
    watch: {},
    async mounted() {
        window.scroll(0, 0);
        this.id = this.$route.params.id;
        this.getItemList();
    },
    methods: {

        prevPage() {
            this.$router.back();
        },

        async getItemList() {
            this.gIndicator('start');
            try {
                // axios api call
                await axios({
                    method: 'GET',
                    url: this.getPaginationUrl(),
                    headers: {
                        'Authorization': 'Bearer ' + cookies.get('access_token')
                    }
                }).then((res) => {
                    this.products = res.data.data;
                    this.paginationData = res.data;
                    this.gIndicator('stop');
                }).catch(e => {
                    console.log('get Products From Server error', e);
                });
            } catch (error) {
                console.log('Error in get items api call', error);
            } finally {
                this.gIndicator('stop');
            }
        },
        goToPage(url) {
            if (url) {
                this.paginationUrl = url;
                this.getItemList();
            }
        },

        getPaginationUrl() {
            let returnValue = '';
            if (this.paginationUrl === '') {
                let url = this.$store.getters['getAppApiUrl'];
                returnValue = new URL(url + '/stock-location/products/' + this.id);
            } else {
                returnValue = this.paginationUrl
            }
            return returnValue;
        },
    },
};
</script>