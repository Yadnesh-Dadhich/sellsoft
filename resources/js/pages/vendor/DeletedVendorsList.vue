<template>
    <section class="main-wrapper">
        <nav-side-bar></nav-side-bar>
        <div class="main-wrapper__container">
            <Navigation component-name="Vendors" route="/vendors" sub-component-name="Deleted Vendors" :sub-route="$route.fullPath"></Navigation>
            <div class="main-wrapper__aside">
                <div class="table-wrapp card">
                    <div class="card-ttl">
                        <h5>Deleted Vendors</h5>
                        <router-link v-if="can('Vendor')" to="/vendors" class="btn btn-primary" style="height: 35px;">
                            Back
                        </router-link>
                    </div>  
                    <div class="table-wrapp__inner">
                        <div class="tbl-top">
                            <div class="tbl-top__search">
                                <i class="bi bi-search"></i>
                                <vendor-search @onSearchFormSubmit="search" @onSearchFormReset="resetSearch"></vendor-search>
                            </div>
                        </div>
                        <pagination-nav :pagination-data="paginationData" @paginate="goToPage"></pagination-nav>
                        <div id="errorMessage" style="display: none" class="alert alert-danger">
                            <strong>Error! </strong>Something Went Wrong...
                        </div>
                        <div id="successMessage" style="display: none" class="alert alert-success">
                            <strong>Success! </strong>Record Successfully Restored.
                        </div>
                        <table id="tbl-vendors" class="table table-striped table-bordered" cellspacing="0" width="100%">
                            <colgroup>
                                <col style="width: 5%">
                                <col style="width: 20%">
                                <col style="width: 25%">
                                <col style="width: 20%">
                                <col style="width: 20%">
                                <col style="width: 10%">
                            </colgroup>
                            <thead>
                                <tr>
                                    <th scope="col">Sr.No</th>
                                    <th scope="col">Name/Email/Phone</th>
                                    <th scope="col">Description</th>
                                    <th scope="col">Website</th>
                                    <th scope="col">Country</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(item, index) in dataObject" v-bind:key="index"
                                    :style="[item.withdraw_status ? { 'background-color': '#ffcccc' } : {}]">
                                    <td>{{ paginationData.from + index }}</td>
                                    <td>
                                        <p class="h6">{{ item.name }}</p>
                                        <div>{{ item.email }}</div>
                                        <div><small>{{ item.phone_no }}</small></div>
                                    </td>
                                    <td>{{ item.description }}</td>
                                    <td>{{ item.website }}</td>
                                    <td>{{ item.country }}</td>
                                    <td>
                                        <router-link v-if="can('Vendor')" :to="'/vendors/deleted/view/' + item.id + '?page=' + encodedUrl"
                                            class="btn-view"><i class="bi bi-eye"></i>
                                        </router-link>
                                        &nbsp;&nbsp;
                                        <button v-if="can('Deleted Vendor')" type="button" @click="restoreModal(item.id)"
                                            class="btn-view"><i class="bi bi-arrow-counterclockwise"></i>
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        <pagination-nav :pagination-data="paginationData" @paginate="goToPage"></pagination-nav>
                    </div> 
                </div>
            </div>
            <restore-modal :restoreId="restoreId" @restore="restore(restoreId)" @onClose="cancel()"></restore-modal>
            <app-footer></app-footer>
        </div>
    </section>
</template>

<script>
import { mapActions } from 'vuex';
import { mapGetters } from 'vuex';
import { mapMutations } from 'vuex';
import Navigation from '../../components/Navigation.vue';
import PaginationNav from '../../components/PaginationNav.vue';
import ImportPage from '../../components/ImportPage.vue';
import AppFooter from '../../components/Footer.vue';
import VendorSearch from './VendorSearch.vue';
import { useCookies } from "vue3-cookies";
import NavSideBar from '../../components/NavSideBar.vue';
import RestoreModal from '../../components/RestoreModal.vue';
const { cookies } = useCookies();

export default {
    data() {
        return {
            dataObject: [],
            paginationData: {},
            paginationUrl: '',
            searchQuery: {
                name: '',
                country: '',
                email: '',
                deleted: 1,
            },
            restoreId: '',
            selectedVendor: {},
            pageUrl: '',
            encodedUrl: '',
            appUrl: process.env.MIX_APP_URL,
        };
    },
    components: {
        Navigation,
        PaginationNav,
        AppFooter,
        VendorSearch,
        ImportPage,
        NavSideBar,
        RestoreModal,
    },
    computed: {},

    async mounted() {
        window.scroll(0, 0);
        this.paginationUrl = this.$store.getters['getAppApiUrl'] + '/vendor';
        this.reloadVendorList();
    },
    beforeMount() {
        if (this.$route.query.page) {
            this.pageUrl = atob(this.$route.query.page);
            history.pushState({}, null, this.appUrl + this.$route.path + '#');
        }
    },
    methods: {
        ...mapActions({
            vendorsList: 'vendor/vendorsList',
        }),
        ...mapMutations({}),
        ...mapGetters({}),

        openImportModal() {
            $('#importsModal').modal('show');
        },
        async reloadVendorList(edit) {
            if(edit){
                this.pageUrl = atob(this.encodedUrl);
            }
            try {
                this.gIndicator('start');
                let payload = { url: this.pageUrl == '' ? this.getPaginationURL(this.paginationUrl, this.searchQuery) : this.pageUrl };
                const res = await this.vendorsList(payload);
                this.dataObject = res.data.data;
                this.paginationData = res.data;
                if(this.paginationData.data.length <= 0 && this.paginationData.total != 0){
                    this.pageUrl = this.paginationData.last_page_url + "&deleted=1";
                    this.reloadVendorList();
                }
                this.pageUrl = res.config.url;
            } catch (error) {
                console.log('Error', error);
            } finally {
                this.encodedUrl = btoa(this.pageUrl);
                this.pageUrl = '';
                this.gIndicator('stop');
            }
        },

        goToPage(url) {
            if (url) {
                this.paginationUrl = url;
                this.reloadVendorList();
            }
        },

        async search(searchQuery) {
            this.searchQuery.name = searchQuery.name;
            this.searchQuery.email = searchQuery.email;
            this.searchQuery.country = searchQuery.country;
            if (searchQuery && typeof (this.paginationUrl) === 'object') {
                this.paginationUrl.search = '';
            }
            await this.reloadVendorList();
        },

        async resetSearch() {
            this.searchQuery.name = '';
            this.searchQuery.email = '';
            this.searchQuery.country = '';
            if (typeof (this.paginationUrl) === 'object') {
                this.paginationUrl.search = '';
            }
            await this.reloadVendorList();
        },

        async restore(id) {
            try {
                this.gIndicator('start');
                // axios api call
                return await axios.patch(
                    this.$store.getters['getAppApiUrl'] + '/vendor-restore/' + id,
                    this.restoreId,
                    {
                        headers: {
                            'Authorization': 'Bearer' + cookies.get('access_token')
                        }
                    }
                ).then(res => {
                    window.scroll(0, 0);
                    this.reloadVendorList();
                    this.cancel();
                    $('#successMessage').show();
                    setTimeout(function () {
                        $('#successMessage').hide();
                    }, 5000);
                }).catch(e => {
                    console.log('here is my error response => ', e);
                    this.cancel();
                    $('#errorMessage').show();
                    setTimeout(function () {
                        $('#errorMessage').hide();
                    }, 5000);
                });
            } catch (error) {
                this.cancel();
                $('#errorMessage').show();
                setTimeout(function () {
                    $('#errorMessage').hide();
                }, 5000);
                console.log('Error', error);
            } finally {
                this.gIndicator('stop');
            }
        },

        restoreModal(id){
            this.restoreId = id;
            $('#restoreModal').modal('show');
        },

        cancel(){
            this.restoreId = '';
            $('#restoreModal').modal('hide');
        }
    },
};
</script>