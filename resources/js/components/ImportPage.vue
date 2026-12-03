<template>
    <section>
        <div class="modal fade modal-lg" id="importsModal" tabindex="-1" aria-labelledby="importsModalLabel"
            aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="importsModalLabel">Import {{ importDetails.moduleName }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="container-fluid p-5 h-custom">
                            <div class="row d-flex justify-content-left align-items-left h-100">
                                <div class="row mb-3">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <h2 class="mb-4">Import</h2>
                                        </div>
                                        <div>
                                            <a :href="importDetails.templateLink">Download Template</a>
                                            &nbsp;
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div v-if="errorMessage" class="alert alert-danger" role="alert">Add a file to import</div>
                            <div id="successMessage" style="display: none;" class="alert alert-success" role="alert">Import
                                Successful</div>
                            <div class="row d-flex justify-content-left align-items-left h-100">
                                <div class="row mb-3">
                                    <form @submit.prevent="uploadXlsFile">
                                        <div class="form-outline mb-4">
                                            <label class="form-label" for="form3Example3">Please upload csv file</label>
                                            <input type="file" :key="form" v-on:change="selectedXlsFile"
                                                accept=".csv,.xls,.xlsx" class="form-control" />
                                        </div>

                                        <div class="text-center text-lg-start mt-4 pt-2">
                                            <button type="submit" class="btn btn-primary btn-md"
                                                style="padding-left: 2.5rem; padding-right: 2.5rem;">Start Import</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>

<script>
import { useCookies } from "vue3-cookies";
const { cookies } = useCookies();
export default {
    data() {
        return {
            form: {
                case_xls_file: '',
            },
            errorMessage: false,
            successMessage: false,
        }
    },
    props: [
        'importDetails'
    ],
    components: {},
    computed: {},
    async mounted() {
        window.scroll(0, 0);
        this.moduleName = this.$route.params.moduleName;
    },
    methods: {
        selectedXlsFile(event) {
            this.case_xls_file = event.target.files[0];
        },
        async uploadXlsFile() {
            this.gIndicator('start');
            try {
                let isFormValid = true;
                this.errorMessage = false;
                if (!this.case_xls_file) {
                    this.errorMessage = true;
                    isFormValid = false;
                }

                if (isFormValid) {
                    let formData = new FormData();
                    formData.append("case_xls_file", this.case_xls_file);
                    await axios.post(
                        this.importDetails.url, formData,
                        {
                            headers: {
                                'Authorization': 'Bearer ' + cookies.get('access_token')
                            }
                        }
                    ).then(res => {
                        console.log('=> ', res);
                        this.form = {};
                        $('#successMessage').show();
                        setTimeout(function () {
                            $('#successMessage').hide();
                        }, 4000);
                    }).catch(e => {
                        if (e.response) {
                            let errorRes = JSON.parse(e.response.data.error);
                            console.log('here is my error response => ', errorRes);
                        }
                    });
                }
            } catch (error) {
                console.log('Error in API call');
            } finally {
                this.$emit('reload');
                this.gIndicator('stop');
            }
        },
    },
};
</script>