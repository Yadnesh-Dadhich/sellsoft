<template>
    <form @submit.prevent="onSearchFormSubmit">
        <div class="row g-3 mb-3">
            <div class="col-md-3">
                <label for="quotationId">Quotation Id:</label>
                <input autocomplete="off" id="quotationId" type="text" class="form-control form-control-sm"
                    placeholder="Search by Quotation Id" v-model="searchForm.quotationId" />
            </div>
            <div class="col-md-3">
                <label for="subject">Subject:</label>
                <input autocomplete="off" id="subject" type="text" class="form-control form-control-sm"
                    placeholder="Search by Subject" v-model="searchForm.subject" />
            </div>
            <div class="col-md-3">
                <label for="customer_name">Customer Name:</label>
                <input autocomplete="off" id="customer_name" type="text" class="form-control form-control-sm"
                    placeholder="Search by Customer name" v-model="searchForm.customer_name" />
            </div>
            <div class="col-md-3">
                <label for="valid_date">Valid Till:</label>
                <input autocomplete="off" id="valid_date" type="date" class="form-control form-control-sm"
                    v-model="searchForm.valid_date"/>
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
                quotationId: '',
                subject: '',
                customer_name: '',
                valid_date: '',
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
                quotationId: '',
                subject: '',
                customer_name: '',
                valid_date: '',
            }
            this.$emit("resetSearch", this.searchForm);
        }
    },
};
</script>