<template>
    <section>
        <div class="modal fade" id="deletePricebookModal" tabindex="-1" aria-labelledby="deletePricebookModalLabel"
            aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="deletePricebookModalLabel">Delete Pricebook</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <h5 v-if="isUsed"><b>{{ selectedPricebook.name }}</b> Pricebook is used in multiple tables if you
                            click delete it will be removed everywhere</h5>
                        <h5>Are you sure, you want to <u style="color: red;">DELETE</u> this Pricebook?</h5>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"
                            @click="cancel">Close</button>
                        <button type="button" class="btn btn-danger" @click="deletePricebook">Delete</button>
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
    props: ['selectedPricebook'],
    data() {
        return {
            isUsed: false,
            resetPricebook: null,
        };
    },
    components: {},
    computed: {},
    watch: {
        selectedPricebook() {
            if (this.selectedPricebook == null) {
                this.isUsed = false;
            }
            if (this.selectedPricebook) {
                this.getUses(this.selectedPricebook.id);
            }
        }
    },
    mounted() { },
    methods: {

        async getUses(id) {
            try {
                await axios.get(
                    this.$store.getters['getAppApiUrl'] + '/pricebook/use/' + id,
                    {
                        headers: {
                            'Authorization': 'Bearer ' + cookies.get('access_token')
                        }
                    }
                ).then(res => {
                    this.isUsed = res.data.pricebook;
                }).catch(e => {
                    console.log('Error Message', e);
                });
            } catch (error) {
                console.log('Error', error);
            } finally {

            }
        },
        deletePricebook() {
            this.$emit("onPricebookDelete", this.selectedPricebook);
            this.isUsed = false;
        },
        cancel() {
            this.$emit("onClose", this.resetPricebook);
        }
    },
};
</script>