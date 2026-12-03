<template>
    <section class="main-wrapper">
        <nav-side-bar></nav-side-bar>
        <div class="main-wrapper__container">
            <Navigation component-name="Organization" :route="$route.fullPath"></Navigation>
            <div class="main-wrapper__aside">
                <div class="table-wrapp card">
                    <div class="card-ttl">
                        <h5>{{ newOrganization ? 'Add New Organization' : 'Update Organization' }}</h5>
                        <button type="button" class="btn btn-primary" @click="prevPage()" style="height: 35px;">Back</button>
                    </div>  
                    <div class="table-wrapp__inner">
                        <Alert-error :form="form"><strong>Error! </strong>Problems with your input</Alert-error>
                        <div id="successMessage" style="display: none;" class="alert alert-success">
                            <strong>Success! </strong>Record Saved Successfully.
                        </div>
                        <form @submit.prevent="submit()">
                            <div class="row">
                                <!-- Name input -->
                                <div class="col-md-6">
                                    <div class="form-outline mb-4 required">
                                        <label class="form-label" for="name">Name:</label>
                                        <input autocomplete="off" ref="name" type="text" id="name"
                                            class="form-control form-control-sm" placeholder="Enter Name"
                                            v-model.trim="form.name" @change="form.errors.clear('name')" />
                                        <HasError :form="form" field="name" />
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-5">
                                        <img v-if="newOrganization == false && !newImage" id="image"
                                            :src="$store.getters['getAppAssetUrl'] + /OrganizationImages/ + form.image_name"
                                            alt="" height="150" width="250" />
                                        <img v-else id="image" :src="newImage" alt="" height="150" width="250" />
                                        <br>
                                        <label class="form-label" for="image">Upload Image:</label>
                                        <div class="d-flex form-group">
                                            <input autocomplete="off" type="file" id="image"
                                                class="form-control form-control-sm" placeholder="Enter Name" accept="image/*"
                                                @change="handleFileUpload" ref="image_name"
                                                style="width: 110px; color: transparent;" />&nbsp;&nbsp;
                                            <label v-if="form.image_name" for="image">{{ form.image_name }}</label>&nbsp;&nbsp;
                                            <label v-else for="image">Please upload a file</label>&nbsp;&nbsp;
                                            <button type="button" class="text-dark" @click="deleteImage()">
                                                <fa icon="trash" />
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="row g-3 mb-3">
                                    <div class="col md-5">
                                        <div class="row g-3">
                                            <!-- Address Input -->
                                            <div class="col md-3">
                                                <label class="form-label" for="address1">Address line 1:</label>
                                                <textarea autocomplete="off" ref="address1" type="text" id="address1"
                                                    class="form-control form-control-sm" placeholder="Enter Address"
                                                    v-model.trim="form.address1" />
                                                <HasError :form="form" field="address1" />
                                            </div>
                                            <div class="col md-3">
                                                <label class="form-label" for="address2">Address line 2:</label>
                                                <textarea autocomplete="off" ref="address2" type="text" id="address2"
                                                    class="form-control form-control-sm" placeholder="Enter Address"
                                                    v-model.trim="form.address2" />
                                                <HasError :form="form" field="address2" />
                                            </div>
                                        </div>
                                        <div class="row g-3">
                                            <div class="col md-3">
                                                <label class="form-label" for="state">State:</label>
                                                <input autocomplete="off" ref="state" type="text" id="state"
                                                    class="form-control form-control-sm" placeholder="Enter State"
                                                    v-model.trim="form.state" />
                                                <HasError :form="form" field="state" />
                                            </div>
                                            <div class="col md-3">
                                                <label class="form-label" for="country">Country:</label>
                                                <input autocomplete="off" ref="country" type="text" id="country"
                                                    class="form-control form-control-sm" placeholder="Enter Country"
                                                    v-model.trim="form.country" />
                                                <HasError :form="form" field="country" />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 d-flex justify-content-end"> 
                                    <button type="submit" v-if="can('Organization')" 
                                        class="btn btn-primary ms-3">{{ newOrganization ? 'Save' : 'Update' }}</button>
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
import Navigation from '../../components/Navigation.vue';
import NavSideBar from '../../components/NavSideBar.vue';
import AppFooter from '../../components/Footer.vue';
import axios from 'axios';
export default {
    data() {
        return {
            id: '',
            newOrganization: null,
            form: new Form({
                name: '',
                image_name: '',
                image_data: '',
                address1: '',
                address2: '',
                state: '',
                country: '',
                deleteImage: false,
            }),
            newImage: '',
        };
    },
    components: {
        Navigation,
        NavSideBar,
        AppFooter,
        HasError,
        AlertError,
        AlertSuccess,
    },
    async mounted() {
        await this.getOrganization();
        window.scroll(0, 0);
        this.$refs.name.focus();
    },
    methods: {
        prevPage() {
            history.back();
        },
        submit() {
            if (this.id) {
                this.organizationUpdate();
            } else {
                this.organizationAddNew();
            }
        },
        deleteImage() {
            if (this.form.image_name) {
                if (confirm('Are You Sure You Want To Delete Organization Image?')) {
                    this.form.deleteImage = true;
                    this.form.image_name = '';
                    this.form.image_data = '';
                    this.newImage = '';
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
                this.newImage = URL.createObjectURL(selectedImage);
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

        async getOrganization() {
            this.gIndicator('start');
            try {
                return await axios.get(
                    this.$store.getters['getAppApiUrl'] + '/organization',
                    {
                        headers: {
                            'Authorization': 'Bearer' + cookies.get('access_token')
                        }
                    }).then((res) => {
                        if (res.data.data.length > 0) {
                            this.newOrganization = false
                            this.id = res.data.data[0].id;
                            this.form.name = res.data.data[0].name;
                            this.form.image_name = res.data.data[0].logo;
                            this.form.address1 = res.data.data[0].address_line_1;
                            this.form.address2 = res.data.data[0].address_line_2;
                            this.form.state = res.data.data[0].state;
                            this.form.country = res.data.data[0].country;
                        } else {
                            this.newOrganization = true;
                        }
                        return res
                    }).catch(e => {
                        console.log('Error in get Organization API call', e);
                        window.scroll(0, 0);
                    })
            } catch (error) {
                console.log('Error', error);
            } finally {
                this.gIndicator('stop');
            }
        },
        async organizationAddNew() {
            this.gIndicator('start');
            try {
                return await this.form.post(
                    this.$store.getters['getAppApiUrl'] + '/organization-add',
                    {
                        headers: {
                            'Authorization': 'Bearer' + cookies.get('access_token')
                        }
                    }).then((res) => {
                        if (res.status === 201) {
                            window.scroll(0, 0);
                            $('#successMessage').show();
                            setTimeout(function () {
                                $('#successMessage').hide();
                            }, 5000);
                        }
                        this.getOrganization();
                        return res
                    }).catch(e => {
                        console.log('Error in add Organization API call', e);
                        window.scroll(0, 0);
                        this.focusErrorField(this.form);
                    })
            } catch (error) {
                console.log('Error', error);
            } finally {
                this.gIndicator('stop');
            }
        },
        async organizationUpdate() {
            this.gIndicator('start');
            try {
                return await this.form.patch(
                    this.$store.getters['getAppApiUrl'] + '/organization/' + parseInt(this.id),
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
                        console.log('Error in Update Manufacturer API call', e);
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