<template>
    <section class="main-wrapper">
        <nav-side-bar></nav-side-bar>
        <div class="main-wrapper__container">
            <Navigation component-name="Manufacturers" route="/manufacturer" sub-component-name="View Manufacturer" :sub-route="$route.fullPath"></Navigation>
            <div class="main-wrapper__aside">
                <div class="table-wrapp card">
                    <div class="card-ttl">
                        <h5>View Manufacturer</h5>
                        <div class="float-right">
                            <router-link v-if="fromList" :to="'/manufacturer?page=' + page"
                                class="btn btn-primary" style="height: 35px;">Back</router-link>&nbsp;
                            <button v-else class="btn btn-primary" @click="prevPage()"
                                style="height: 35px;">Back</button>&nbsp;
                            <router-link :to="{ name: 'editManufacturer', params: { id: id }, query: { page: page } }"
                                v-if="can('Edit Manufacturer')" class="btn btn-primary"
                                style="height: 35px;">Edit</router-link>&nbsp;
                            <router-link v-if="can('Add Manufacturer')"
                                :to="'/manufacturer/addManufacturer' + '?duplicate=' + id"
                                class="btn btn-primary" style="height: 35px;">Duplicate</router-link>&nbsp;
                        </div>
                    </div>  
                    <div class="table-wrapp__inner">
                        <form @submit.prevent>
                            <div class="row">
                                <!-- Name input -->
                                <div class="form-outline mb-4">
                                    <label class="form-label" for="name">Name:</label>
                                    <input type="text" id="name" class="form-control form-control-sm" v-model.trim="form.name"
                                        disabled />
                                    <HasError :form="form" field="name" />
                                </div>
                                <!-- Description Input -->
                                <div class="form-outline mb-4">
                                    <label class="form-label" for="description">Description:</label>
                                    <textarea type="text" id="description" class="form-control form-control-sm"
                                        v-model.trim="form.description" disabled />
                                    <HasError :form="form" field="description" />
                                </div>
                                <!-- URL input -->
                                <div class="form-outline mb-4">
                                    <label class="form-label" for="url">Website:</label>
                                    <input type="text" id="url" class="form-control form-control-sm" v-model.trim="form.url"
                                        disabled />
                                    <HasError :form="form" field="url" />
                                </div>
                                <div class="form-outline mb-2">
                                    <label class="form-label" for="image">Image:</label>
                                </div>
                                <div class="form-outline mb-4">
                                    <img id="image"
                                        :src="$store.getters['getAppAssetUrl'] + /ManufacturerImages/ + form.image_name"
                                        height="300" width="500" />
                                    <HasError :form="form" field="image_name" />
                                </div>
                                <!-- SEO Fields -->
                                <div class="form-outline mb-4">
                                    <label class="form-label" for="SEO_title">SEO Title:</label>
                                    <input type="text" id="SEO_title" class="form-control form-control-sm"
                                        v-model.trim="form.SEO_title" disabled />
                                    <HasError :form="form" field="SEO_title" />
                                </div>
                                <div class="form-outline mb-4">
                                    <label class="form-label" for="SEO_description">SEO Description:</label>
                                    <textarea type="text" id="SEO_description" class="form-control form-control-sm"
                                        v-model.trim="form.SEO_description" disabled />
                                    <HasError :form="form" field="SEO_description" />
                                </div>
                                <div class="form-outline mb-4">
                                    <label class="form-label" for="SEO_keywords">SEO Keywords:</label>
                                    <input type="text" id="SEO_keywords" class="form-control form-control-sm"
                                        v-model.trim="form.SEO_keywords" disabled />
                                    <HasError :form="form" field="SEO_keywords" />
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
import { mapActions } from 'vuex';
import Navigation from '../../components/Navigation.vue';
import AppFooter from '../../components/Footer.vue';
import NavSideBar from '../../components/NavSideBar.vue';
export default {
    data() {
        return {
            id: '',
            form: new Form({
                name: '',
                description: '',
                url: '',
                image_name: '',
                SEO_title: '',
                SEO_description: '',
                SEO_keywords: '',
            }),
            page: '',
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
        await this.getData(this.id)
    },
    methods: {
        prevPage() {
            this.$router.back();
        },
        ...mapActions({
            getManufacturer: 'manufacturer/getManufacturer'
        }),
        async getData(id) {
            const res = await this.getManufacturer(id);
            for (var key in this.form) {
                if (res.data.manufacturer[key]) {
                    this.form[key] = res.data.manufacturer[key];
                }
            }
        },
    }
}
</script>