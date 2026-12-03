<template>
    <section class="main-wrapper">
        <nav-side-bar></nav-side-bar>
        <div class="main-wrapper__container">
            <Navigation component-name="Pricebook" route="/pricebook" sub-component-name="View Pricebook" :sub-route="$route.fullPath"></Navigation>
            <div class="main-wrapper__aside">
                <div class="table-wrapp card">
                    <div class="card-ttl">
                        <h5>View Pricebook</h5>
                        <div class="float-right">
                            <router-link v-if="fromList" :to="'/pricebook?page=' + page"
                                class="btn btn-primary"
                                style="height: 35px;">Back</router-link>&nbsp;
                            <button v-else class="btn btn-primary" @click="prevPage()"
                                style="height: 35px;">Back</button>&nbsp;
                            <router-link v-if="can('Pricebook Add')"
                                :to="'/pricebook/create' + '?duplicate=' + id"
                                class="btn btn-primary" style="height: 35px;">Duplicate
                            </router-link>&nbsp;
                            <router-link
                                :to="{ name: 'editPricebook', params: { id: id }, query: { page: page } }"
                                class="btn btn-primary" v-if="can('Pricebook Edit')"
                                style="height: 35px;">Edit</router-link>&nbsp;
                        </div>
                    </div>  
                    <div class="table-wrapp__inner">
                        <Alert-error :form="form"><strong>Error! </strong>Problems with your input</Alert-error>
                        <div id="successMessage" style="display: none;" class="alert alert-success">
                            <strong>Success! </strong>Record Saved Successfully.
                        </div>
                        <form @submit.prevent="edit()">
                            <div class="row">
                                <label class="form-label" for="name"><b>Name:-</b> {{ form.name }}</label>
                                <label class="form-label" for="specialPrice"><b>Special Price:-</b> {{ form.special_price ? 'Yes': 'No' }}</label>
                                <label class="form-label" for="vendorOnly"><b>Vendors Only:-</b> {{ form.vendor_only ? 'Yes': 'No' }}</label>
                                <div v-if="form.special_price == '1'" class="row mb-3">
                                    <div class="col-md-4">
                                        <label class="form-label" for="special_price_start"><b>Special price start:-</b> {{ form.special_price_start }}</label>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label" for="special_price_end"><b>Special price end:-</b> {{ form.special_price_end }}</label>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label" for="description"><b>Description:</b></label>
                                    <p>{{ form.description }}</p>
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
                name: '',
                special_price: '',
	            special_price_start: '',
	            special_price_end: '',
	            vendor_only: '',
                description: '',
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
        this.showPricebook(this.id);
    },
    methods: {
        prevPage() {
            this.$router.back();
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
        }
    }
}
</script>