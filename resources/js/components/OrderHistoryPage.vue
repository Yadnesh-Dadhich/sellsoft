<template>
    <section class="main-wrapper">
        <NavSideBar></NavSideBar>
        <div class="main-wrapper__container">
            <Navigation :component-name="orderType == 'sales-order' ? 'Sales Orders' : 'Purchase Orders'" :route="orderType == 'sales-order' ? '/salesorders' : '/purchaseorder'" sub-component-name="Order History" :sub-route="$route.fullPath"></Navigation>
            <div class="main-wrapper__aside">
                <div class="table-wrapp card">
                    <div class="card-ttl">
                        <h5>Order History</h5>
                        <div class="float-right">
                            <router-link v-if="fromList && orderType == 'sales-order'" :to="'/salesorders?page=' + page"
                                class="btn btn-primary btn-sm"
                                style="height: 35px;">Back</router-link>&nbsp;
                            <router-link v-if="fromList && orderType == 'purchase-order'"
                                :to="'/purchaseorder?page=' + page" class="btn btn-primary btn-sm"
                                style="height: 35px;">Back</router-link>&nbsp;
                            <button v-if="!fromList" class="btn btn-primary btn-sm" @click="prevPage()"
                                style="height: 35px;">Back</button>&nbsp;
                        </div>
                    </div>
                    <div class="table-wrapp__inner">
                        <pagination-nav :pagination-data="paginationData" @paginate="goToPage"></pagination-nav>
                        <table id="tbl-orderHistory" class="table table-striped table-bordered" cellspacing="0">
                            <thead>
                                <tr>
                                    <th scope="col">Sr.No</th>
                                    <th scope="col">Changed By</th>
                                    <th scope="col">Action</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Description</th>
                                    <th scope="col">Related To</th>
                                    <th scope="col">Last Modified</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(item, index) in items" v-bind:key="index">
                                    <td>{{ index + 1 }}</td>
                                    <td>
                                        <div>{{ item.user_name }}</div>
                                    </td>
                                    <td>
                                        <div>{{ item.action }}</div>
                                    </td>
                                    <td>
                                        <div>{{ item.status }}</div>
                                    </td>
                                    <td>
                                        <a class="link-success" @click="openViewModal(item)">View
                                            Request</a>
                                    </td>
                                    <td>
                                        <div>{{ item.related_to }}</div>
                                    </td>
                                    <td>
                                        <div>{{ item.last_modified }}</div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        <pagination-nav :pagination-data="paginationData" @paginate="goToPage"></pagination-nav>
                    </div> 
                </div>
            </div>
            <!-- View Order modal -->
            <div class="modal fade" data-bs-keyboard="false" data-bs-backdrop="static" id="viewOrderModal" tabindex="-1"
                aria-labelledby="viewOrderModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="viewOrderModalLabel">View Order</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row d-flex justify-content-left align-items-left h-100">
                                <div class="row mb-3">
                                    <div class="form-outline mb-4">
                                        <h6 class="mb-2">Order {{ orderObj.action }}</h6>
                                        <div class="col-md-12 mt-2" v-if="orderObj.descType == 'string'">
                                            <label class="form-label" for="description">Details:</label>
                                            <textarea :value="orderObj.description" type="text" id="description"
                                                class="form-control form-control-md" placeholder="description" disabled />
                                        </div>
                                        <div class="col-md-12 mt-2" v-if="orderObj.descType == 'object'">
                                            <label class="form-label" for="description">Details:</label>
                                            <pre><code>{{ orderObj.description }}</code></pre>
                                        </div>
                                    </div>
                                    <div class="text-center text-lg-start mt-4 pt-2">
                                        <button type="button" class="btn btn-danger btn-sm"
                                            style="padding-left: 2.5rem; padding-right: 2.5rem;"
                                            data-bs-dismiss="modal">Close</button>
                                    </div>
                                </div>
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
import Navigation from './Navigation.vue';
import NavSideBar from './NavSideBar.vue';
import AppFooter from './Footer.vue';
import PaginationNav from './PaginationNav.vue';
import { useCookies } from "vue3-cookies";
const { cookies } = useCookies();
export default {
    data() {
        return {
            items: [],
            order_id: '',
            orderType: '',
            orderObj: {},
            paginationData: {},
            paginationUrl: '',
            page: '',
            fromList: false,
        };
    },
    components: {
        Navigation,
        NavSideBar,
        AppFooter,
        PaginationNav,
    },
    computed: {},
    async beforeMount() {
        if (this.$route.query.page) {
            this.fromList = true;
            this.page = this.$route.query.page;
        }
        this.order_id = this.$route.params.order_id;
        this.orderType = this.$route.params.orderType;
    },
    async mounted() {
        window.scroll(0, 0);
        this.getOrderHistory();
    },
    methods: {
        prevPage() {
            this.$router.back();
        },
        openViewModal(order) {
            this.orderObj = order;
            if (typeof (this.orderObj.description) == 'object') {
                this.orderObj.descType = 'object';
            }
            if (typeof (this.orderObj.description) == 'string') {
                this.orderObj.descType = 'string';
            }
            $('#viewOrderModal').modal('show');
        },
        goToPage(url) {
            if (url) {
                this.paginationUrl = url;
                this.getOrderHistory();
            }
        },
        getPaginationUrl() {
            let returnValue = '';
            if (this.paginationUrl === '') {
                let url = this.$store.getters['getAppApiUrl'];
                returnValue = new URL(url + '/order-history/' + this.orderType + '/' + this.order_id);
            } else {
                returnValue = this.paginationUrl
            }
            return returnValue;
        },

        async getOrderHistory() {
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
                    this.items = res.data.data;
                    this.paginationData = res.data;
                    this.gIndicator('stop');
                }).catch(e => {
                    console.log('Error in get order history api call', e);
                });
            } catch (error) {
                console.log('Error in get order history api call', error);
            } finally {
                this.gIndicator('stop');
            }
        },
    },
};
</script>