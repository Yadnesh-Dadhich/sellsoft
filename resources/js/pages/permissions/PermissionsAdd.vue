<template>
    <div class="row d-flex justify-content-left align-items-left h-100">
        <div id="SuccessMessage" style="display: none" class="alert alert-success">
            <strong>Success! </strong>Permission Successfully added.
        </div>
        <div id="ErrorMessage" style="display: none" class="alert alert-danger">
            <strong>Error! </strong>Something Went Wrong...
        </div>
        <div class="row mb-3">
            <form @submit.prevent="save">
                <!-- Name input -->
                <div class="form-outline mb-4 required">
                    <label class="form-label" for="name">Name:</label>
                    <input autocomplete="off" v-model="form.name" type="text" id="name"
                        class="form-control form-control-lg" placeholder="Enter Name" />
                </div>
                <div id="invalidName" style="display: none;" class="invalid-feedback">Name is invalid</div>
                <div class="text-center text-lg-start mt-4 pt-2">
                    <button type="submit" class="btn btn-primary btn-lg"
                        style="padding-left: 2.5rem; padding-right: 2.5rem;">Save</button>
                </div>
            </form>
        </div>
    </div>
</template>
<script>
import { useCookies } from "vue3-cookies";
const { cookies } = useCookies();
export default {
    data() {
        return {
            form: {
                name: ''
            },
            validform: true,
        };
    },
    components: {},
    computed: {},
    mounted() { },
    methods: {
        validate() {
            this.validform = this.form.name ? true : false;

            if (!this.validform) {
                $('#invalidName').show();
            }
            return this.validform;
        },
        async save() {
            if (this.validate()) {
                try {
                    this.gIndicator('start');
                    await axios.post(
                        this.$store.getters['getAppApiUrl'] + '/permissions', this.form,
                        {
                            headers: {
                                'Authorization': 'Bearer ' + cookies.get('access_token')
                            }
                        }
                    ).then(res => {
                        this.$emit("success");
                        this.form.name = '';
                        $('#SuccessMessage').show();
                        window.scroll({
                            top: 100,
                            left: 100,
                            behavior: "smooth",
                        });
                        setTimeout(function () {
                            $('#SuccessMessage').hide();
                        }, 4000);
                    }).catch(e => {
                        if (e.response) {
                            let errorRes = JSON.parse(e.response.data.error);
                            console.log('here is my error response => ', errorRes);
                        }
                        $('#ErrorMessage').show();
                        window.scroll({
                            top: 100,
                            left: 100,
                            behavior: "smooth",
                        });
                        setTimeout(function () {
                            $('#ErrorMessage').hide();
                        }, 4000);
                    });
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
                }
            } else {
                setTimeout(function () {
                    $('#invalidName').hide();
                }, 4000);
            }
        }
    },
};
</script>