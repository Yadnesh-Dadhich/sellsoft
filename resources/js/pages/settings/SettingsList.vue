<template>
    <section class="main-wrapper">
        <nav-side-bar></nav-side-bar>
        <div class="main-wrapper__container">
            <Navigation component-name="Settings" :route="$route.fullPath"></Navigation>
            <div class="main-wrapper__aside">
                <div class="table-wrapp card">
                    <div class="card-ttl">
                        <h5>Settings</h5>
                        <div class="dotsDD dropdown">
                            <a class="nav-link dropdown-toggle btn-icon no-arrow" href="#exampleInputEmail1" role="button" data-bs-toggle="dropdown" aria-expanded="false"> 
                                <i class="bi bi-three-dots-vertical"></i>
                            </a> 
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <router-link v-if="can('Settings History')" to="/settings/history" class="dropdown-item">
                                        <i class="bi bi-clock"></i> History
                                    </router-link>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="table-wrapp__inner">
                        <div id="ErrorMessage" style="display: none" class="alert alert-danger">
                            <strong>Error! </strong>Something Went Wrong...
                        </div>
                        <div id="SuccessMessage" style="display: none" class="alert alert-success">
                            <strong>Success! </strong>Settings Saved Successfully.
                        </div>
                        <div class="d-flex justify-content-between">
                            <div>
                                <h5 class="mb-4">Product Settings</h5>
                            </div>
                            <div>
                                <button type="button" class="btn btn-primary btn-sm" @click="update()"
                                    style="padding-left: 2.5rem; padding-right: 2.5rem;">Save</button>
                            </div>
                        </div>
                        <hr class="hr">
                        <div class="row g-3">
                            <div class="col-3">
                                <input type='checkbox' :checked="form.kit_splitting" value="1"
                                    v-model="form.kit_splitting" />&nbsp;Kit Splitting
                            </div>
                            <div class="col-3">
                                <input type='checkbox' :checked="form.assembly_splitting" value="1"
                                    v-model="form.assembly_splitting" />&nbsp;Assembly Splitting
                            </div>
                            <div class="col-3">
                                <input type='checkbox' :checked="form.auto_generate_barcode" value="1"
                                    v-model="form.auto_generate_barcode" />&nbsp;Auto Generate Barcode
                            </div>
                            <div class="col-3">
                                <input type='checkbox' :checked="form.auto_generate_product_code" value="1"
                                    v-model="form.auto_generate_product_code" />&nbsp;Auto Generate Product Code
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
import Navigation from '../../components/Navigation.vue';
import AppFooter from '../../components/Footer.vue';
import Form from 'vform';
import { useCookies } from "vue3-cookies";
import NavSideBar from '../../components/NavSideBar.vue';
const { cookies } = useCookies();
export default {
    data() {
        return {
            form: new Form({
                kit_splitting: '',
                assembly_splitting: '',
                auto_generate_barcode: '',
                auto_generate_product_code: '',
                product_code: '',
                product_barcode: '',
            }),
        }
    },
    components: {
        Navigation,
        AppFooter,
        NavSideBar,
    },
    computed: {},
    watch: {},
    mounted() {
        window.scroll(0, 0);
        this.getSettingsList();
    },
    methods: {

        async getSettingsList() {
            this.gIndicator('start');
            try {
                // axios api call
                await axios({
                    method: 'GET',
                    url: this.$store.getters['getAppApiUrl'] + '/settings',
                    headers: {
                        'Authorization': 'Bearer' + cookies.get('access_token')
                    }
                }).then((res) => {
                    for (var key in this.form) {
                        if (res.data.settings[key]) {
                            this.form[key] = res.data.settings[key];
                        }
                    }
                    this.gIndicator('stop');
                }).catch(e => {
                    this.gIndicator('stop');
                    console.log('getLocationsFromServer error', e);
                });
            } catch (error) {
                this.gIndicator('stop');
                console.log('Error in get settings api call', error);
            }
        },

        async update() {
            if (confirm("Are You Sure? You Want To Save Changed Settings.")) {
                try {
                    this.gIndicator('start');
                    return await this.form.patch(
                        this.$store.getters['getAppApiUrl'] + '/settings/update',
                        {
                            headers: {
                                'Authorization': 'bearer' + cookies.get('access_token')
                            }
                        }).then((res) => {
                            $('#SuccessMessage').show();
                            window.scroll({
                                top: 100,
                                left: 100,
                                behavior: "smooth",
                            });
                            setTimeout(function () {
                                $('#SuccessMessage').hide();
                            }, 4000);
                            this.form.reset();
                            return res;
                        }).catch(e => {
                            console.log('Error in update settings methods api call', e);
                        })
                } catch (error) {
                    console.log('Error in update settings api call', error);
                } finally {
                    this.gIndicator('stop');
                    this.getSettingsList();
                }
            }
        }
    },
};
</script>