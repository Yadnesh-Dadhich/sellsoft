<template>
    <section class="main-wrapper">
        <nav-side-bar></nav-side-bar>
        <div class="main-wrapper__container">
            <Navigation component-name="Categories" route="/category" sub-component-name="Edit Category" :sub-route="$route.fullPath"></Navigation>
            <div class="main-wrapper__aside">
                <div class="table-wrapp card">
                    <div class="card-ttl">
                        <h5>Edit Category</h5>
                        <div class="float-right">
                            <router-link v-if="fromList" :to="'/category?page=' + page"
                                class="btn btn-primary btn-sm" style="height: 35px;">Back</router-link>&nbsp;
                            <button v-else class="btn btn-primary btn-sm" @click="prevPage()"
                                style="height: 35px;">Back</button>&nbsp;
                        </div>
                    </div>  
                    <div class="table-wrapp__inner">
                        <Alert-Error :form="form"><strong>Error! </strong>There were some problems with your
                            input.</Alert-Error>
                        <div id="successMessage" style="display: none;" class="alert alert-success">
                            <strong>Success! </strong>Record Saved Successfully.
                        </div>
                        <form @submit.prevent="save()">
                            <div class="row">
                                <!-- Name input -->
                                <div class="form-outline mb-4 required">
                                    <label class="form-label" for="form3Example3">Name:</label>
                                    <input autocomplete="off" ref="name" type="text" id="form3Example3"
                                        class="form-control form-control-sm" placeholder="Enter Name"
                                        v-model.trim="form.name" @change="form.errors.clear('name')" />
                                    <HasError :form="form" field="name" />
                                </div>
                                <!-- File Input -->
                                <div class="form-outline mb-4">
                                    <label class="form-label" for="file-input">Product Image:</label><br>
                                    <div class="d-flex form-group">
                                        <input type="file" id="file-input" ref="image_name"
                                            class="form-control form-control-sm" accept="image/*" @change="handleFileUpload"
                                            style="width: 115px; color: transparent;"
                                            @focus="form.errors.clear('image_path')" />&nbsp;&nbsp;
                                        <label v-if="form.image_name" id="file-input-label" for="file-input">{{
                                        form.image_name
                                    }}</label>&nbsp;&nbsp;
                                        <label v-else for="file-input">Please Select a file</label>&nbsp;&nbsp;
                                        <button type="button" class="text-dark" @click="deleteImage()">
                                            <fa icon="trash" />
                                        </button>
                                    </div>
                                    <br>
                                    <img v-if="!form.newImage" id="image"
                                        :src="$store.getters['getAppAssetUrl'] + /CategoryImages/ + form.image_name"
                                        alt="Image Not Availible" height="300" width="500" />
                                    <img v-else id="image" :src="form.newImage" alt="Image Not Availible" height="300"
                                        width="500" />
                                </div>
                                <!-- Description Input -->
                                <div class="form-outline mb-4 required">
                                    <label class="form-label" for="form3Example3">Description:</label>
                                    <textarea autocomplete="off" type="text" ref="description" id="form3Example3"
                                        class="form-control form-control-sm" placeholder="Enter Description"
                                        v-model.trim="form.description" @change="form.errors.clear('description')" />
                                    <HasError :form="form" field="description" />
                                </div>
                                <!-- Category Dropdown -->
                                <div class="form-outline mb-4">
                                    <label class="form-label" for="selectCategory">Parent Category</label>
                                    <select v-model="form.parentCategoryId" ref="parentCategoryId"
                                        class="form-select form-select" id="selectCategory"
                                        @change="setSelectedCategory">
                                        <option value="">Select</option>
                                        <option v-for="(category, index) in parentCategory" :key="index"
                                            :value="category.id">
                                            {{ category.name }}</option>
                                    </select>
                                </div>
                                <div class="col-12 d-flex justify-content-end"> 
                                    <button type="submit" class="btn btn-primary ms-3" v-if="can('Add User')">Save</button>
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
                image_name: '',
                image_path: '',
                description: '',
                parentCategoryId: '',
                newImage: '',
                deleteImage: false
            }),
            parentCategory: [],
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
    computed: {},
    beforeMount() {
        if (this.$route.query.page) {
            this.fromList = true;
            this.page = this.$route.query.page;
        }
    },
    async mounted() {
        window.scroll(0, 0);
        this.$refs.name.focus();
        this.id = this.$route.params.id;
        this.showCategory(this.id);
        this.parentCategoryList();
    },
    methods: {
        prevPage() {
            this.$router.back();
        },
        ...mapActions({
            getCategory: 'category/getCategory',
            categorySave: 'category/categorySave',
            getParentCategory: 'category/getParentCategory'
        }),
        async showCategory(id) {
            this.gIndicator('start');
            try {
                const res = await this.getCategory(id)
                this.form.name = res.data.category.name,
                    this.form.description = res.data.category.description,
                    this.form.image_name = res.data.category.image_path,
                    this.form.parentCategoryId = res.data.category.parent_category_id
            } catch (error) {
                console.log('Error in get category api call', error);
            }
            finally {
                this.gIndicator('stop');
                this.resetId
            }
        },
        async parentCategoryList() {
            this.gIndicator('start');
            try {
                const res = await this.getParentCategory(this.id);
                this.parentCategory = res.data.data;
            } catch (error) {
                console.log('Error in getting parent categories API call')
            } finally {
                this.gIndicator('stop')
            }
        },

        handleFileUpload(e) {
            if (e.target.files[0]) {                                 //Getting the image
                const selectedImage = e.target.files[0];
                this.form.image_name = selectedImage.name;
                this.createBase64Image(selectedImage);
                if (selectedImage) {
                    this.form.newImage = URL.createObjectURL(selectedImage);
                }
            }
        },
        deleteImage() {
            if (this.form.image_name) {
                if (confirm('Are You Sure You Want To Delete Category Image?')) {
                    this.form.deleteImage = true;
                    this.form.newImage = '';
                    this.form.image_name = '';
                    this.form.image_path = '';
                }
            }
        },
        createBase64Image(uploadedImage) {                   // converting the image to base 64 string
            const reader = new FileReader();
            reader.onload = (e) => {

                this.form.image_path = e.target.result.replace("data:", "")
                    .replace(/^.+,/, "");
            };
            reader.readAsDataURL(uploadedImage);
        },

        resetId() {
            this.id = '';
        },
        async save() {
            this.gIndicator('start');
            try {
                return await this.form.patch(
                    this.$store.getters['getAppApiUrl'] + '/category/' + parseInt(this.id),
                    {
                        headers: {
                            'Authorization': 'Bearer ' + cookies.get('access_token')
                        }
                    }
                ).then((res) => {
                    window.scroll(0, 0);
                    $('#successMessage').show();
                    setTimeout(function () {
                        $('#successMessage').hide();
                    }, 5000);
                    return res;
                }).catch(e => {
                    console.log('Error in save category api call', e);
                    this.focusErrorField(this.form);
                });
            } catch (error) {
                console.log('Error', error);
            } finally {
                this.gIndicator('stop');
            }
        },

    },
};
</script>