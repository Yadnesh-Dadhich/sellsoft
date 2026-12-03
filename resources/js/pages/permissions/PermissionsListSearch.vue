<template>
    <form  @submit.prevent="onSearchFomSubmit">
        <div class="mb-3">
            <div class="row mb-3">
            
                <div class="col">
                    <input 
                        autocomplete="off" 
                        type="text" 
                        class="form-control form-control-md"
                        placeholder="Search by Name" 
                        v-model="searchForm.name" />
                </div>
            </div>
            <div class="row">
                <div class="col-md-auto">
                    <button 
                        type="submit" 
                        class="btn btn-primary btn-md" 
                        style="padding-left: 2.5rem; padding-right: 2.5rem;"
                        @click="search">Search</button>
                </div>
                <div class="col col-lg-2">
                    <button 
                        type="button" 
                        class="btn btn-primary btn-md" 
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
                name: ''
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
                name: ''
            }
            this.$emit("resetSearch", this.searchForm);
        }
    },
};
</script>
