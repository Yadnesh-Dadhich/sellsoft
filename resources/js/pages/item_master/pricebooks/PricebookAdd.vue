<template>
    <section class="main-wrapper">
        <nav-side-bar></nav-side-bar>
        <div class="main-wrapper__container">
            <Navigation component-name="Pricebook List" route="/pricebook" sub-component-name="Create Pricebook" :sub-route="$route.fullPath"></Navigation>
            <div class="main-wrapper__aside">
                <div class="table-wrapp card">
                    <div class="card-ttl">
                        <h5>Create Pricebook</h5>
                        <button type="button" class="btn btn-primary" @click="prevPage()" style="height: 35px;">Back</button>
                    </div>  
                    <div class="table-wrapp__inner">
                        <Alert-error :form="form"><strong>Error! </strong>Problems with your input</Alert-error>
                        <div id="successMessage" style="display: none;" class="alert alert-success">
                            <strong>Success! </strong>Record Saved Successfully.
                        </div>
                        <form @submit.prevent="addNew()">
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
                                    <button type="submit" v-if="can('Pricebook Add')" class="btn btn-primary ms-3">Save</button>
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
            form: new Form({
                name: '',
                special_price: '',
	            special_price_start: '',
	            special_price_end: '',
	            vendor_only: '',
                description: '',
            }),
            formSaved: null,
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
    beforeRouteLeave(to, from, next) {
        if (!this.formSaved) {
            if (confirm('All Unsaved Data Will Be Lost. Are You Sure You Want To Continue?')) {
                next();
            }
        } else {
            next();
        }
    },
    mounted() {
        window.scroll(0, 0);
        this.$refs.name.focus();
        if (this.$route.query.duplicate) {
            this.getData(this.$route.query.duplicate);
        }
    },
    methods: {
        prevPage() {
            if (!this.formSaved) {
                if (confirm('All Unsaved Data Will Be Lost. Are You Sure You Want To Continue?')) {
                    this.$router.back();
                    this.formSaved = true;
                }
            } else {
                this.$router.back();
            }
        },
        resetForm() {
            this.form.reset();
        },
        async addNew() {
            this.gIndicator('start');
            try {
                return await this.form.post(
                    this.$store.getters['getAppApiUrl'] + '/pricebook/add',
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
                        console.log('Error in Save pricebook API call', e)
                        window.scroll(0, 0);
                        this.focusErrorField(this.form);
                    })
            } catch (error) {
                console.log('Error', error);
            } finally {
                this.gIndicator('stop');
                if (this.formSaved) {
                    this.resetForm();
                }
            }
        },

        async getData(id) {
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
    }
}
</script>