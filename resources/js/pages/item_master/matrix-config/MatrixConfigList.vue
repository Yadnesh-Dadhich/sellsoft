<template>
    <section class="main-wrapper">
        <nav-side-bar></nav-side-bar>
        <div class="main-wrapper__container">
            <Navigation component-name="Matrix Configuration List" :route="$route.fullPath"></Navigation>
            <div class="main-wrapper__aside">
                <div class="table-wrapp card">
                    <div class="card-ttl">
                        <h5>Matrix Configuration List</h5>
                        <div class="dotsDD dropdown">
                            <a class="nav-link dropdown-toggle btn-icon no-arrow" href="#exampleInputEmail1" role="button" data-bs-toggle="dropdown" aria-expanded="false"> 
                                <i class="bi bi-three-dots-vertical"></i>
                            </a> 
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <router-link v-if="can('Matrix Add')" to="" @click="openModal('Add')" class="dropdown-item">
                                        <i class="bi bi-plus-circle"></i> Add New
                                    </router-link>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="table-wrapp__inner">
                        <pagination-nav :pagination-data="paginationData" @paginate="goToPage"></pagination-nav>
                        <div id="SuccessMessageAdd" style="display: none" class="alert alert-success">
                            <strong>Success! </strong>Matrix Configuration Successfully Created.
                        </div>
                        <div id="SuccessMessage" style="display: none" class="alert alert-success">
                            <strong>Success! </strong>Record Successfully deleted.
                        </div>
                        <table id="tbl-matrixConfig" class="table table-striped table-bordered" cellspacing="0" width="100%">
                            <colgroup>
                                <col style="width: 5%">
                                <col style="width: 85%">
                                <col style="width: 10%">
                            </colgroup>
                            <thead>
                                <tr>
                                    <th scope="col">Sr.No</th>
                                    <th scope="col">Field Name</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(item, index) in dataObject" v-bind:key="index"
                                    :style="[item.withdraw_status ? { 'background-color': '#ffcccc' } : {}]">
                                    <td>{{ paginationData.from + index }}</td>
                                    <td>{{ item.field }}</td>
                                    <td>
                                        <router-link to="" v-if="can('Matrix Edit')" @click="openModal('Edit', item.id)" class="btn-edit">
                                            <i class="bi bi-pencil"></i>
                                        </router-link>
                                        &nbsp;&nbsp;
                                        <router-link to="" v-if="can('Matrix Delete')" @click="openDeletePopup(item)"
                                            class="btn-delete"><i class="bi bi-trash"></i>
                                        </router-link>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        <pagination-nav :pagination-data="paginationData" @paginate="goToPage"></pagination-nav>
                    </div> 
                </div>
            </div>
            <!-- Add Matrix Configuration modal -->
            <div class="modal fade" data-bs-keyboard="false" data-bs-backdrop="static" id="addMatrixConfigModal"
                tabindex="-1" aria-labelledby="addMatrixConfigModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="addMatrixConfigModalLabel">Add Matrix Configuration</h5>
                            <button type="button" @click="form.reset(), form.errors.clear()" class="btn-close"
                                data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row d-flex justify-content-left align-items-left h-100">
                                <Alert-error :form="form"><strong>Error! </strong>Something went wrong...</Alert-error>
                                <div class="row mb-3">
                                    <form @submit.prevent="addNew()">
                                        <div class="form-outline mb-4 required">
                                            <label class="form-label" for="form3Example3">Field Name:</label>
                                            <input autocomplete="off" ref="field" v-model.trim="form.field" type="text"
                                                id="form3Example3" class="form-control form-control-md"
                                                placeholder="Enter Field Name" />
                                            <HasError :form="form" field="field" />
                                        </div>
                                        <div class="col-md-12 mt-2 required">
                                            <label class="form-label" for="form3Example3">Value:</label>
                                            <textarea autocomplete="off" ref="value" v-model.trim="form.value" type="text"
                                                id="form3Example3" class="form-control form-control-md"
                                                placeholder="Enter Values e.g., Red,Blue,Green" />
                                            <HasError :form="form" field="value" />
                                            <br>
                                            <div v-if="form.value == ''" class="alert alert-warning">
                                                <fa icon="lightbulb" /> Add the values with comma separation
                                                e.g.,Red,Blue,Green
                                            </div>
                                        </div>
                                        <div class="text-center text-lg-start mt-4 pt-2">
                                            <button type="submit" class="btn btn-primary btn-sm"
                                                style="padding-left: 2.5rem; padding-right: 2.5rem;">Save</button>&nbsp;
                                            <button type="button" class="btn btn-danger btn-sm"
                                                style="padding-left: 2.5rem; padding-right: 2.5rem;" data-bs-dismiss="modal"
                                                @click="form.reset(), form.errors.clear()">Close</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Edit Matrix Configuration Modal -->
            <div class="modal fade" data-bs-keyboard="false" data-bs-backdrop="static" id="editMatrixConfigModal"
                tabindex="-1" aria-labelledby="editMatrixConfigModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="editMatrixConfigModalLabel">Edit Matrix Configuration</h5>
                            <button type="button" @click="form.reset(), form.errors.clear()" class="btn-close"
                                data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row d-flex justify-content-left align-items-left h-100">
                                <div id="SuccessMessageEdit" style="display: none" class="alert alert-success">
                                    <strong>Success! </strong>Matrix Configuration Successfully Updated.
                                </div>
                                <Alert-error :form="form"><strong>Error! </strong>Something went wrong...</Alert-error>
                                <div class="row mb-3">
                                    <form @submit.prevent="updateMatrixConfig()">
                                        <div class="form-outline mb-4 required">
                                            <label class="form-label" for="form3Example3">Field Name:</label>
                                            <input autocomplete="off" ref="field" v-model.trim="form.field" type="text"
                                                id="form3Example3" class="form-control form-control-md"
                                                placeholder="Enter Field Name" />
                                            <HasError :form="form" field="field" />
                                        </div>
                                        <div class="col-md-12 mt-2 required">
                                            <label class="form-label" for="form3Example3">Value:</label>
                                            <textarea autocomplete="off" ref="value" v-model.trim="form.value" type="text"
                                                id="form3Example3" class="form-control form-control-md"
                                                placeholder="Enter Values e.g., Red,Blue,Green" />
                                            <HasError :form="form" field="value" />
                                            <br>
                                            <div v-if="form.value == ''" class="alert alert-warning">
                                                <fa icon="lightbulb" /> Add the values with comma separation
                                                e.g.,Red,Blue,Green
                                            </div>
                                        </div>
                                        <div class="text-center text-lg-start mt-4 pt-2">
                                            <button type="submit" class="btn btn-primary btn-sm"
                                                style="padding-left: 2.5rem; padding-right: 2.5rem;">Update</button>&nbsp;
                                            <button type="button" class="btn btn-danger btn-sm"
                                                style="padding-left: 2.5rem; padding-right: 2.5rem;" data-bs-dismiss="modal"
                                                @click="form.reset(), form.errors.clear()">Close</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Delete Modal -->
            <matrix-config-delete :selected-matrix-config="selectedMatrixConfig" @onClose="cancelDelete"
                @onMatrixConfigDelete="deleteMatrixConfig"></matrix-config-delete>

            <app-footer></app-footer>
        </div>
    </section>
</template>

<script>
import axios from 'axios';
import Form from 'vform';
import Navigation from '../../../components/Navigation.vue';
import NavSideBar from '../../../components/NavSideBar.vue';
import PaginationNav from '../../../components/PaginationNav.vue';
import AppFooter from '../../../components/Footer.vue';
import MatrixConfigDelete from './MatrixConfigDelete.vue';
import { HasError, AlertError } from 'vform/src/components/bootstrap5'
import { useCookies } from "vue3-cookies";
const { cookies } = useCookies();

export default {
    data() {
        return {
            form: new Form({
                id: '',
                field: '',
                value: '',
            }),
            dataObject: [],
            paginationData: {},
            paginationUrl: '',
            selectedMatrixConfig: {},
        };
    },
    components: {
        Navigation,
        NavSideBar,
        PaginationNav,
        AppFooter,
        MatrixConfigDelete,
        HasError,
        AlertError,
    },
    computed: {},

    async mounted() {
        window.scroll(0, 0);
        this.paginationUrl = this.$store.getters['getAppApiUrl'] + '/matrix-config';
        this.reloadMatrixConfigList();
    },
    methods: {

        keyValidation() {
            return (event.charCode != 8 && event.charCode == 0 || (event.charCode == 46 || (event.charCode >= 48 && event.charCode <= 57)))
        },
        async reloadMatrixConfigList() {
            try {
                this.gIndicator('start');
                let payload = { url: this.paginationUrl };
                const res = await this.matrixConfigList(payload);
                this.dataObject = res.data.data;
                this.paginationData = res.data;
                if(this.paginationData.data.length <= 0 && this.paginationData.total != 0){
                    this.paginationUrl.href = this.paginationData.last_page_url;
                    this.reloadMatrixConfigList();
                }
            } catch (error) {
                console.log('Error', error);
            } finally {
                this.gIndicator('stop');
            }
        },
        async matrixConfigList(payload) {
            try {
                return await axios.get(
                    payload.url,
                    {
                        headers: {
                            'Authorization': 'Bearer' + cookies.get('access_token')
                        }
                    }).then((res) => {
                        return res;
                    }).catch(e => {
                        console.log('Error in Matrix Configuration List Api Call', e);
                    })
            } catch (error) {
                console.log('Error', error);
            }
        },
        async showMatrixConfig(id) {
            try {
                this.gIndicator('start');
                return await axios.get(
                    this.$store.getters['getAppApiUrl'] + '/matrix-config/' + id,
                    {
                        headers: {
                            'Authorization': 'bearer' + cookies.get('access_token')
                        }
                    }).then((res) => {
                        for (var key in this.form) {
                            if (res.data.MatrixConfig[key]) {
                                this.form[key] = res.data.MatrixConfig[key];
                            }
                        }
                        return res;
                    }).catch(e => {
                        console.log('Error in getiing Matrix Config details', e);
                    })
            } catch (error) {
                console.log('Error in show getting matrix configuration details', error);
            } finally {
                this.gIndicator('stop');
            }
        },
        async updateMatrixConfig() {
            try {
                this.gIndicator('start');
                return await this.form.patch(
                    this.$store.getters['getAppApiUrl'] + '/matrix-config/edit/' + this.form.id,
                    {
                        headers: {
                            'Authorization': 'bearer' + cookies.get('access_token')
                        }
                    }).then((res) => {
                        $('#SuccessMessageEdit').show();
                        window.scroll({
                            top: 100,
                            left: 100,
                            behavior: "smooth",
                        });
                        setTimeout(function () {
                            $('#SuccessMessageEdit').hide();
                        }, 4000);
                        return res;
                    }).catch(e => {
                        console.log('Error in update matrix configuration api call', e);
                    })
            } catch (error) {
                console.log('Error in update matrix configuration api call', error);
            } finally {
                this.gIndicator('stop');
                this.reloadMatrixConfigList();
            }
        },

        goToPage(url) {
            if (url) {
                this.paginationUrl = url;
                this.reloadMatrixConfigList();
            }
        },

        openModal(modalName, id) {
            if (modalName == 'Add') {
                this.form.reset();
                $('#addMatrixConfigModal').modal('show');
            }
            if (modalName == 'Edit') {
                this.showMatrixConfig(id);
                $('#editMatrixConfigModal').modal('show');
            }
        },
        openDeletePopup(selectedMatrixConfig) {
            this.selectedMatrixConfig = selectedMatrixConfig;
            $('#deleteMatrixConfigModal').modal('show');
        },

        cancelDelete(selectedMatrixConfig) {
            this.selectedMatrixConfig = selectedMatrixConfig;
        },

        async addNew() {
            try {
                this.gIndicator('start');
                await this.form.post(
                    this.$store.getters['getAppApiUrl'] + '/matrix-config/add', {
                    headers: {
                        'Authorization': 'Bearer' + cookies.get('access_token')
                    }
                }).then((res) => {
                    $('#addMatrixConfigModal').modal('hide');
                    $('#SuccessMessageAdd').show();
                    this.form.reset();
                    window.scroll({
                        top: 100,
                        left: 100,
                        behavior: "smooth",
                    });
                    setTimeout(function () {
                        $('#SuccessMessageAdd').hide();
                    }, 4000);
                    return res;
                }).catch(e => {
                    console.log('Error in Creating Matrix Configuration', e);
                })
            } catch (error) {
                console.log('Error in Adding New Matrix Configuration', error);
            } finally {
                this.gIndicator('stop');
                this.reloadMatrixConfigList();
            }
        },

        async deleteMatrixConfig(selectedMatrixConfig) {
            try {
                this.gIndicator('start');
                return await axios.delete(
                    this.$store.getters['getAppApiUrl'] + '/matrix-config/delete/' + selectedMatrixConfig.id,
                    {
                        headers: {
                            'Authorization': 'Bearer' + cookies.get('access_token')
                        }
                    }).then((res) => {
                        this.reloadMatrixConfigList();
                        $('#SuccessMessage').show();
                        window.scroll({
                            top: 100,
                            left: 100,
                            behavior: "smooth",
                        });
                        setTimeout(function () {
                            $('#SuccessMessage').hide();
                        }, 4000);
                        return res;
                    }).catch(e => {
                        console.log('Error', e);
                        $('#ErrorMessage').show();
                        window.scroll({
                            top: 100,
                            left: 100,
                            behavior: "smooth",
                        });
                        setTimeout(function () {
                            $('#ErrorMessage').hide();
                        }, 4000);
                    })
            } catch (error) {
                console.log('Error', error);
                $('#ErrorMessage').show();
                window.scroll({
                    top: 100,
                    left: 100,
                    behavior: "smooth",
                });
                setTimeout(function () {
                    $('#ErrorMessage').hide();
                }, 4000);
            } finally {
                this.gIndicator('stop');
                $('#deleteMatrixConfigModal').modal('hide');
            }
        },
    },
};
</script>