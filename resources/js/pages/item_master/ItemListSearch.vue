<template>
    <form  @submit.prevent="onSearchFomSubmit">
        <div class="row g-3 mb-3">
            <div class="col-md-3">
                <input 
                    autocomplete="off" 
                    type="text" 
                    class="form-control form-control-sm"
                    placeholder="Search by Item code" 
                    v-model="searchForm.item_code" />
            </div>
            <div class="col-md-3">
                <input 
                    autocomplete="off" 
                    type="text" 
                    class="form-control form-control-sm"
                    placeholder="Search by Item Name" 
                    v-model="searchForm.item_name" />
            </div>
            <div class="col-md-3">
                <select autocomplete="off" class="form-select form-select-lg" 
                    v-model="searchForm.item_type">
                    <option value="">All</option>
                    <option value="basic">Basic</option>
                    <option value="kit">Kit</option>
                    <option value="matrix">Matrix</option>
                    <option value="assembly-product">Assembly Product</option>
                </select>
            </div>
            <div class="row g-3">
                <div class="col-md-6">
                    <button 
                    type="submit" 
                    class="btn btn-primary btn-sm" 
                    style="padding-left: 2.5rem; padding-right: 2.5rem;"
                    @click="search">Search</button>
                    &nbsp;
                    <button 
                    type="button" 
                    class="btn btn-secondary btn-sm" 
                    style="padding-left: 2.5rem; padding-right: 2.5rem;"
                    @click="onResetSearch">Reset</button>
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
                item_name: '',
                item_code: '',
                item_type: '',
            }
        };
    },
    components: {},
    computed: {},
    mounted() {},
    methods: {
        onSearchFomSubmit() {
            this.$emit("search", this.searchForm);
        },

        onResetSearch() {
            this.searchForm = {
                item_name: '',
                item_code: '',
                item_type: '',
            }
            this.$emit("resetSearch", this.searchForm);
        }
    },
};
</script>