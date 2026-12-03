<template>
    <section>
        <div class="modal fade" id="deleteStockLocationModal" tabindex="-1" aria-labelledby="deleteStockLocationModalLabel"
            aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="deleteStockLocationModalLabel">Delete Stock Location</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <h5 v-if="isUsed">This Location is used in multiple places if you
                            click delete it will be removed everywhere</h5>
                        <h5>Are you sure, you want to <u style="color: red;">DELETE</u> this Location?</h5>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"
                            @click="cancel">Close</button>
                        <button type="button" class="btn btn-danger" @click="deleteStockLocation">Delete</button>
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
    props: ['selectedStockLocation'],
    data() {
        return {
            isUsed: false,
            resetStockLocation: null,
        };
    },
    components: {},
    computed: {},
    watch: {
        selectedStockLocation() {
            if (this.selectedStockLocation == null) {
                this.isUsed = false;
            }
            if (this.selectedStockLocation) {
                this.getUses(this.selectedStockLocation.id);
            }
        }
    },
    mounted() { },
    methods: {

        async getUses(id) {
            try {
                await axios.get(
                    this.$store.getters['getAppApiUrl'] + '/stock-location/use/' + id,
                    {
                        headers: {
                            'Authorization': 'Bearer ' + cookies.get('access_token')
                        }
                    }
                ).then(res => {
                    this.isUsed = res.data.location;
                }).catch(e => {
                    console.log('Error Message', e);
                });
            } catch (error) {
                console.log('Error', error);
            } finally {

            }
        },
        deleteStockLocation() {
            this.$emit("onStockLocationDelete", this.selectedStockLocation);
            this.isUsed = false;
        },
        cancel() {
            this.$emit("onClose", this.resetStockLocation);
        }
    },
};
</script>