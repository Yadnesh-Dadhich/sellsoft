<template>
    <section>
        <div class="modal fade" id="deleteCarrierModal" tabindex="-1" aria-labelledby="deleteCarrierModalLabel"
            aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="deleteCarrierModalLabel">Delete Carrier</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <h5 v-if="isUsed"><b>{{ selectedCarrier.name }}</b> Carrier is used in multiple tables if
                            you
                            click delete it will be removed everywhere</h5>
                        <h5>Are you sure, you want to <u style="color: red;">DELETE</u> this Carrier?</h5>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"
                            @click="cancel">Close</button>
                        <button type="button" class="btn btn-danger" @click="deleteCarrier">Delete</button>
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
    props: ['selectedCarrier'],
    data() {
        return {
            isUsed: false,
            resetCarrier: null,
        };
    },
    components: {},
    computed: {},
    watch: {
        selectedCarrier() {
            if (this.selectedCarrier == null) {
                this.isUsed = false;
            }
            if (this.selectedCarrier) {
                this.getUses(this.selectedCarrier.id);
            }
        }
    },
    mounted() { },
    methods: {

        async getUses(id) {
            try {
                await axios.get(
                    this.$store.getters['getAppApiUrl'] + '/carriers/use/' + id,
                    {
                        headers: {
                            'Authorization': 'Bearer ' + cookies.get('access_token')
                        }
                    }
                ).then(res => {
                    this.isUsed = res.data.carrier;
                }).catch(e => {
                    console.log('Error Message', e);
                });
            } catch (error) {
                console.log('Error', error);
            } finally {

            }
        },
        deleteCarrier() {
            this.$emit("onCarrierDelete", this.selectedCarrier);
            this.isUsed = false;
        },
        cancel() {
            this.$emit("onClose", this.resetCarrier);
        }
    },
};
</script>