<template>
    <form @submit.prevent="onSearchFormSubmit">
        <div class="row g-3 mb-3">
            <div class="col-md-5">
                <input autocomplete="off" type="text" class="form-control form-control-sm"
                    placeholder="Search by Customer Name" v-model="searchForm.customerName" />
            </div>
            <div class="col-md-5">
                <input autocomplete="off" type="text" class="form-control form-control-sm"
                    placeholder="Search by Purchase Order Id" v-model="searchForm.purchaseOrderId" />
            </div>
            <div class="row g-3">
                <div class="col-md-6">
                    <button type="submit" class="btn btn-primary btn-sm"
                    style="padding-left: 2.5rem; padding-right: 2.5rem;" @click="search">Search</button>
                    &nbsp;
                    <button type="button" class="btn btn-secondary btn-sm"
                    style="padding-left: 2.5rem; padding-right: 2.5rem;" @click="onResetSearch">Reset</button>
                </div>
            </div>
        </div>
    </form>
</template>

<script>
export default {
    data() {
        return {
            searchForm: {
                customerName: '',
                purchaseOrderId: '',
            }
        };
    },
    components: {},
    computed: {},
    mounted() { },
    methods: {
        onSearchFormSubmit() {
            this.$emit("search", this.searchForm);
        },

        onResetSearch() {
            this.searchForm = {
                customerName: '',
                purchaseOrderId: '',
            }
            this.$emit("resetSearch", this.searchForm);
        }
    },
};
</script>