<template>
    <form  @submit.prevent="onSearchFomSubmit">
        <div class="row g-3 mb-3">
        
            <div class="col-md-3">
                <input 
                    autocomplete="off" 
                    type="text" 
                    class="form-control form-control-sm"
                    placeholder="Search by Name" 
                    v-model="searchForm.name" />
            </div>
            <div class="col-md-3">
                <input 
                    autocomplete="off" 
                    type="text" 
                    class="form-control form-control-sm"
                    placeholder="Search by Country" 
                    v-model="searchForm.country" />
            </div>
            <div class="col-md-3">
                <input 
                    autocomplete="off" 
                    type="text" 
                    class="form-control form-control-sm"
                    placeholder="Search by email" 
                    v-model="searchForm.email" />
            </div>
        </div>
        <div class="row g-3">
            <div class="col-md-6">
                <button 
                    type="submit" 
                    class="btn btn-primary btn-sm" 
                    style="padding-left: 2.5rem; padding-right: 2.5rem;"
                    @click="onSearchFormSubmit">Search</button>
                    &nbsp;
                <button 
                    type="button" 
                    class="btn btn-secondary btn-sm" 
                    style="padding-left: 2.5rem; padding-right: 2.5rem;"
                    @click="onResetSearch">Reset</button>
            </div>
        </div>
    </form>
</template>

<script>
export default {
    data() {
        return {
            searchForm: {
                name: '',
                country: '',
                email: ''
            }
        };
    },
    components: {},
    computed: {},
    mounted() {},
    methods: {
        onSearchFormSubmit() {
            this.$emit("onSearchFormSubmit", this.searchForm);
        },

        onResetSearch() {
            this.searchForm = {
                name: '',
                country: '',
                email: ''
            }
            this.$emit("onSearchFormReset", this.searchForm);
        }
    },
};
</script>