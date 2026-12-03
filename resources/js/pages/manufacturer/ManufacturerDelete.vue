<template>
    <section>
        <div class="modal fade" id="deleteManufacturerModal" tabindex="-1" aria-labelledby="deleteManufacturerModalLabel"
            aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="deleteManufacturerModalLabel">Delete Manufacturer</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <h5 v-if="isUsed"><b>{{ selectedManufacturer.name }}</b> is used in multiple tables if you click
                            delete it will be removed everywhere</h5>
                        <h5>Are you sure, you want to <u style="color: red;">DELETE</u> this Manufacturer?</h5>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"
                            @click="cancel">Close</button>
                        <button type="button" class="btn btn-danger" v-if="can('Delete Manufacturer')"
                            @click="deleteManufacturer">Delete</button>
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
    props: ['selectedManufacturer'],
    data() {
        return {
            isUsed: false,
            resetManufacturer: null,
        };
    },
    components: {},
    computed: {},
    watch: {
        selectedManufacturer() {
            if (this.selectedManufacturer == null) {
                this.isUsed = false;
            }
            if (this.selectedManufacturer) {
                this.getUses(this.selectedManufacturer.id);
            }
        }
    },
    mounted() { },
    methods: {

        async getUses(id) {
            try {
                await axios.get(
                    this.$store.getters['getAppApiUrl'] + '/manufacturer/use/' + id,
                    {
                        headers: {
                            'Authorization': 'Bearer ' + cookies.get('access_token')
                        }
                    }
                ).then(res => {
                    this.isUsed = res.data.manufacturer;
                }).catch(e => {
                    console.log('Error Message', e);
                });
            } catch (error) {
                console.log('Error', error);
            } finally {

            }
        },
        deleteManufacturer() {
            this.$emit("onManufacturerDelete", this.selectedManufacturer);
        },
        cancel() {
            this.$emit("onClose", this.resetManufacturer);
        }
    },
};
</script>