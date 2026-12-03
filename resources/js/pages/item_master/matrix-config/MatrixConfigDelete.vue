<template>
    <section>
        <div class="modal fade" id="deleteMatrixConfigModal" tabindex="-1"
            aria-labelledby="deleteMatrixConfigModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="deleteMatrixConfigModalLabel">Delete Martix Configuration</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <h5 v-if="isUsed"><b>{{ selectedMatrixConfig.name }}</b> Matrix Configuration is used in
                            multiple
                            tables if you click delete it will be removed everywhere</h5>
                        <h5>Are you sure, you want to <u style="color: red;">DELETE</u> this Matrix Configuration?</h5>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"
                            @click="cancel">Close</button>
                        <button type="button" class="btn btn-danger" @click="deleteMatrixConfig">Delete</button>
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
    props: ['selectedMatrixConfig'],
    data() {
        return {
            isUsed: false,
            resetMatrixConfig: null,
        };
    },
    components: {},
    computed: {},
    watch: {
        selectedMatrixConfig() {
            if (this.selectedMatrixConfig == null) {
                this.isUsed = false;
            }
            if (this.selectedMatrixConfig) {
                this.getUses(this.selectedMatrixConfig.id);
            }
        }
    },
    mounted() { },
    methods: {

        async getUses(id) {
            try {
                await axios.get(
                    this.$store.getters['getAppApiUrl'] + '/matrix-config/use/' + id,
                    {
                        headers: {
                            'Authorization': 'Bearer ' + cookies.get('access_token')
                        }
                    }
                ).then(res => {
                    this.isUsed = res.data.matrixConfig;
                }).catch(e => {
                    console.log('Error Message', e);
                });
            } catch (error) {
                console.log('Error', error);
            } finally {

            }
        },
        deleteMatrixConfig() {
            this.$emit("onMatrixConfigDelete", this.selectedMatrixConfig);
            this.isUsed = false;
        },
        cancel() {
            this.$emit("onClose", this.resetMatrixConfig);
        }
    },
};
</script>