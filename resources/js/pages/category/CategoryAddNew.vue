<template>
    <section class="main-wrapper">
        <nav-side-bar></nav-side-bar>
        <div class="main-wrapper__container">
            <Navigation component-name="Categories" route="/category" sub-component-name="Create Category" :sub-route="$route.fullPath"></Navigation>
            <div class="main-wrapper__aside">
                <div class="table-wrapp card">
                    <div class="card-ttl">
                        <h5>Create Category</h5>
                        <button type="button" class="btn btn-primary" @click="prevPage()" style="height: 35px;">Back</button>
                    </div>  
                    <div class="table-wrapp__inner">
                        <Alert-Error :form="form"><strong>Error! </strong>There were some problems with your
                            input.</Alert-Error>
                        <div id="successMessage" style="display: none;" class="alert alert-success">
                            <strong>Success! </strong>Record Saved Successfully.
                        </div>
                        <form @submit.prevent="addnew()">
                            <div class="row">
                                <!-- Name input -->
                                <div class="form-outline mb-4 required">
                                    <label class="form-label" for="name">Name:</label>
                                    <input autocomplete="off" ref="name" type="text" id="name"
                                        class="form-control form-control-sm" placeholder="Enter Name"
                                        v-model.trim="form.name" @change="form.errors.clear('name')" />
                                    <HasError :form="form" field="name" />
                                </div>
                                <!-- File Input -->
                                <div class="form-outline mb-4">
                                    <label class="form-label" for="fileInput">Product Image:</label><br>
                                    <div class="d-flex form-group">
                                        <input type="file" id="fileInput" class="form-control form-control-sm"
                                            ref="image_name" accept="image/*" @change="handleFileUpload"
                                            @focus="form.errors.clear('image_path')" />&nbsp;&nbsp;
                                        <button type="button" class="text-dark" @click="deleteImage()">
                                            <fa icon="trash" />
                                        </button>
                                    </div>
                                    <br>
                                    <img id="image" src="#" alt="Select an Image to display" height="300" width="500" />
                                    <HasError :form="form" field="image_path" />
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
            form: new Form({
                name: '',
                image_name: '',
                image_path: '',
                description: '',
                parentCategoryId: '',
            }),
            formSaved: null,
            parentCategory: [],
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
        this.getCategory()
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
        ...mapActions({
            categoryAddNew: 'category/categoryAddNew',
            getParentCategory: 'category/getParentCategory'
        }),
        deleteImage() {
            if (this.form.image_name) {
                if (confirm('Are You Sure You Want To Delete Category Image?')) {
                    this.form.image_name = '';
                    this.form.image_path = '';
                    image.src = '#';
                    fileInput.value = '';
                }
            }
        },
        handleFileUpload(e) {                                 //Getting the image
            const selectedImage = e.target.files[0];
            this.form.image_name = selectedImage.name;
            this.createBase64Image(selectedImage);
            if (selectedImage) {
                image.src = URL.createObjectURL(selectedImage);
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

        resetForm() {
            this.form.reset();
            image.src = '#';
            this.$refs.image_name.value = '';
        },

        async addnew() {
            this.gIndicator('start');
            try {
                return await this.form.post(
                    this.$store.getters['getAppApiUrl'] + '/category',
                    {
                        headers: {
                            'Authorization': 'Bearer ' + cookies.get('access_token')
                        }
                    }
                ).then((res) => {
                    if (res.status === 201) {
                        this.formSaved = true
                        $('#successMessage').show();
                        setTimeout(function () {
                            $('#successMessage').hide();
                        }, 5000);
                    }
                    return res;
                }).catch(e => {
                    console.log('Error in addnew category api call', e);
                    this.focusErrorField(this.form);
                    this.formSaved = false
                });
            } catch (error) {
                console.log('Error', error);
                this.formSaved = false
            } finally {
                this.gIndicator('stop');
                if (this.formSaved) {
                    this.getCategory();
                    this.resetForm();
                }
            }
        },
        async getCategory() {
            this.gIndicator('start');
            try {
                const res = await this.getParentCategory();
                this.parentCategory = res.data.data;
            } catch (error) {
                console.log('Error in getting parent categories API call')
            } finally {
                this.gIndicator('stop')
            }
        }
    },


}

</script>