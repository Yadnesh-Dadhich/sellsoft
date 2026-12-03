<template>
    <section class="main-wrapper">
        <nav-side-bar></nav-side-bar>
        <div class="main-wrapper__container">
            <Navigation component-name="Products List" route="/itemmaster" sub-component-name="View Product" :sub-route="'/itemmaster/view/' + $route.params.id" sub-component-name2="Matrix Items List" :sub-route2="$route.fullPath"></Navigation>
            <div class="main-wrapper__aside">
                <div class="table-wrapp card">
                    <div class="card-ttl">
                        <h5>Matrix Items List</h5>
                        <button class="btn btn-primary" @click="prevPage()" style="height: 35px">Back</button>
                    </div>
                    <div class="table-wrapp__inner">
                        <pagination-nav :pagination-data="paginationData" @paginate="goToPage"></pagination-nav>
                        <table id="tbl-itemLocations" class="table table-striped table-bordered" cellspacing="0" width="100%">
                            <thead>
                                <tr>
                                    <th scope="col">Matrix SKU Code</th>
                                    <th scope="col">Matrix Name</th>
                                    <th scope="col">Barcode</th>
                                    <th scope="col">Location</th>
                                    <th scope="col">Quantity</th>
                                    <th scope="col">Reorder Level</th>
                                    <th scope="col">Preferred Stock Level</th>
                                    <th scope="col">Unit Cost</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(item, index) in matrixItems" v-bind:key="index">
                                    <td>
                                        <div>{{ item.matrix_sku_code }}</div>
                                    </td>
                                    <td>
                                        <div>{{ item.matrix_name }}</div>
                                    </td>
                                    <td>
                                        <div>{{ item.barcode }}</div>
                                    </td>
                                    <td>
                                        <div>{{ item.location_name }}</div>
                                    </td>
                                    <td>
                                        <div>{{ item.quantity }}</div>
                                    </td>
                                    <td>
                                        <div>{{ item.re_order_level }}</div>
                                    </td>
                                    <td>
                                        <div>{{ item.preferred_stock_level }}</div>
                                    </td>
                                    <td>
                                        <div>{{ item.unit_cost }}</div>
                                    </td>
                                    <td>
                                        <router-link v-if="can('Matrix Items Edit')"
                                            :to="'/itemmaster/edit-matrixitem/' + item.id +'?item_id=' + id">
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
import Navigation from '../../components/Navigation.vue';
import PaginationNav from '../../components/PaginationNav.vue';
import AppFooter from '../../components/Footer.vue';
import { useCookies } from "vue3-cookies";
import NavSideBar from '../../components/NavSideBar.vue';
const { cookies } = useCookies();
export default {
    data() {
        return {
            id: '',
            matrixItems: [],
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
                    this.matrixItems = res.data.data;
                    this.paginationData = res.data;
                    this.gIndicator('stop');
                }).catch(e => {
                    console.log('get Matrix Items From Server error', e);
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
                returnValue = new URL(url + '/items/matrix/' + this.id);
            } else {
                returnValue = this.paginationUrl
            }
            return returnValue;
        },
    },
};
</script>