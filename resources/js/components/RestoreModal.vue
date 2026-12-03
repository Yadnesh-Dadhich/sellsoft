<template>
    <!-- Restore modal -->
    <div class="modal fade" id="restoreModal" tabindex="-1" aria-labelledby="restoreModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="restoreModalLabel">Restore</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <h5>Are you sure, you want to restore this record?</h5>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"
                        @click="cancel">Close</button>
                    <button type="button" class="btn btn-primary" v-if="can('Deleted User')" @click="restoreItem(restoreId)">Restore</button>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    props: ['restoreId'],
    data() {
        return {};
    },
    components: {},
    computed: {},
    watch: {},
    mounted() { },
    methods: {
        restoreItem() {
            this.$emit("restore", this.restoreId);
        },
        cancel() {
            this.$emit("onClose");
        }
    },
};
</script>