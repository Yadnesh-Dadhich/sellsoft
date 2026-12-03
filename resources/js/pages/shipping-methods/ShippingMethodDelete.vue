<template>
    <section>
        <div class="modal fade" id="deleteShippingMethodModal" tabindex="-1"
            aria-labelledby="deleteShippingMethodModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="deleteShippingMethodModalLabel">Delete Shipping Method</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <h5 v-if="isUsed"><b>{{ selectedShippingMethod.name }}</b> Shipping Method is used in multiple
                            tables if
                            you
                            click delete it will be removed everywhere</h5>
                        <h5>Are you sure, you want to <u style="color: red;">DELETE</u> this Shipping Method?</h5>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"
                            @click="cancel">Close</button>
                        <button type="button" class="btn btn-danger" @click="deleteShippingMethod">Delete</button>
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
    props: ['selectedShippingMethod'],
    data() {
        return {
            isUsed: false,
            resetShippingMethod: null,
        };
    },
    components: {},
    computed: {},
    watch: {
        selectedShippingMethod() {
            if (this.selectedShippingMethod == null) {
                this.isUsed = false;
            }
            if (this.selectedShippingMethod) {
                this.getUses(this.selectedShippingMethod.id);
            }
        }
    },
    mounted() { },
    methods: {

        async getUses(id) {
            try {
                await axios.get(
                    this.$store.getters['getAppApiUrl'] + '/shipping-methods/use/' + id,
                    {
                        headers: {
                            'Authorization': 'Bearer ' + cookies.get('access_token')
                        }
                    }
                ).then(res => {
                    this.isUsed = res.data.ShippingMethod;
                }).catch(e => {
                    console.log('Error Message', e);
                });
            } catch (error) {
                console.log('Error', error);
            } finally {

            }
        },
        deleteShippingMethod() {
            this.$emit("onShippingMethodDelete", this.selectedShippingMethod);
            this.isUsed = false;
        },
        cancel() {
            this.$emit("onClose", this.resetShippingMethod);
        }
    },
};
</script>