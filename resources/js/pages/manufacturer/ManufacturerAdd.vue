<template>
    <section class="main-wrapper">
        <nav-side-bar></nav-side-bar>
        <div class="main-wrapper__container">
            <Navigation component-name="Manufacturers" route="/manufacturer" sub-component-name="Create Manufacturer" :sub-route="$route.fullPath"></Navigation>
            <div class="main-wrapper__aside">
                <div class="table-wrapp card">
                    <div class="card-ttl">
                        <h5>Create Manufacturer</h5>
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
                                <div class="form-outline mb-4 required">
                                    <label class="form-label" for="name">Name:</label>
                                    <input autocomplete="off" ref="name" type="text" id="name"
                                        class="form-control form-control-sm" placeholder="Enter Name"
                                        v-model.trim="form.name" @change="form.errors.clear('name')" />
                                    <HasError :form="form" field="name" />
                                </div>
                                <!-- Description Input -->
                                <div class="form-outline mb-4">
                                    <label class="form-label" for="description">Description:</label>
                                    <textarea autocomplete="off" ref="description" type="text" id="description"
                                        class="form-control form-control-sm" placeholder="Enter Description"
                                        v-model.trim="form.description" />
                                    <HasError :form="form" field="description" />
                                </div>
                                <!-- URL input -->
                                <div class="form-outline mb-4">
                                    <label class="form-label" for="url">Website:</label>
                                    <input autocomplete="off" ref="url" type="text" id="url"
                                        class="form-control form-control-sm" placeholder="Enter URL"
                                        v-model.trim="form.url" />
                                    <HasError :form="form" field="url" />
                                </div>
                                <div class="form-outline mb-4">
                                    <label class="form-label" for="image">Upload Image:</label>
                                    <div class="d-flex form-group">
                                        <input autocomplete="off" type="file" id="image"
                                            class="form-control form-control-sm" placeholder="Enter Name" accept="image/*"
                                            @change="handleFileUpload" ref="image_name"
                                            style="width: 110px; color: transparent;" />&nbsp;&nbsp;
                                        <label v-if="form.image_name" for="image">{{ form.image_name }}</label>&nbsp;&nbsp;
                                        <label v-else for="image">upload a file</label>&nbsp;&nbsp;
                                        <button type="button" class="text-dark" @click="deleteImage()">
                                            <fa icon="trash" />
                                        </button>
                                    </div>
                                    <br>
                                    <img v-if="!form.newImage" id="image"
                                        :src="$store.getters['getAppAssetUrl'] + /ManufacturerImages/ + form.image_name"
                                        alt="Select An Image To Display" height="300" width="500" />
                                    <img v-else id="image" :src="form.newImage" alt="Select An Image To Display"
                                        height="300" width="500" />
                                    <HasError :form="form" field="image_name" />
                                </div>
                                <!-- SEO Fields -->
                                <div class="form-outline mb-4">
                                    <label class="form-label" for="SEO_title">SEO Title:</label>
                                    <input autocomplete="off" type="text" id="SEO_title"
                                        class="form-control form-control-sm" placeholder="Enter Title" ref="SEO_title"
                                        v-model.trim="form.SEO_title" />
                                    <HasError :form="form" field="SEO_title" />
                                </div>
                                <div class="form-outline mb-4">
                                    <label class="form-label" for="SEO_description">SEO Description:</label>
                                    <textarea autocomplete="off" type="text" ref="SEO_description" id="SEO_description"
                                        class="form-control form-control-sm" placeholder="Enter Description"
                                        v-model.trim="form.SEO_description" />
                                    <HasError :form="form" field="SEO_description" />
                                </div>
                                <div class="form-outline mb-4">
                                    <label class="form-label" for="SEO_keywords">SEO Keywords:</label>
                                    <input autocomplete="off" ref="SEO_keywords" type="text" id="SEO_keywords"
                                        class="form-control form-control-sm" placeholder="Enter Keywords"
                                        v-model.trim="form.SEO_keywords" />
                                    <HasError :form="form" field="SEO_keywords" />
                                </div>
                                <div class="col-12 d-flex justify-content-end"> 
                                    <button type="submit" v-if="can('Add Manufacturer')" class="btn btn-primary ms-3">Save</button>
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
import { mapActions } from 'vuex';
const { cookies } = useCookies();
import Navigation from '../../components/Navigation.vue';
import AppFooter from '../../components/Footer.vue';
import NavSideBar from '../../components/NavSideBar.vue';
export default {
    data() {
        return {
            form: new Form({
                name: '',
                description: '',
                url: '',
                image_name: '',
                image_data: '',
                SEO_title: '',
                SEO_description: '',
                SEO_keywords: '',
                newImage: true,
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
    async mounted() {
        window.scroll(0, 0);
        this.$refs.name.focus();
        if (this.$route.query.duplicate) {
            await this.getData(this.$route.query.duplicate);
            this.form.newImage = false;
        }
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
    methods: {
        ...mapActions({
            getManufacturer: 'manufacturer/getManufacturer'
        }),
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
        deleteImage() {
            if (this.form.image_name) {
                if (confirm('Are You Sure You Want To Delete Manufacturer Image?')) {
                    this.form.image_name = '';
                    this.form.image_data = '';
                    this.form.newImage = '';
                    image.src = '#';
                    fileInput.value = '';
                }
            }
        },
        handleFileUpload(e) {
            const selectedImage = e.target.files[0];
            this.form.image_name = selectedImage.name;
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
        resetForm() {
            this.form.reset();
            image.src = '';
            this.$refs.image_name.value = ''
        },
        async addNew() {
            this.gIndicator('start');
            try {
                return await this.form.post(
                    this.$store.getters['getAppApiUrl'] + '/manufacturer',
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
                        console.log('Error in Save Manufacturer API call', e);
                        this.focusErrorField(this.form);
                        this.formSaved = false;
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