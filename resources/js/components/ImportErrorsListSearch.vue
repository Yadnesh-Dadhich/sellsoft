<template>
    <form @submit.prevent="onSearchFomSubmit">
        <div class="row g-3 mb-3">

            <div class="col-md-3">
                <label for="userNameSearch">Search by user name</label>
                <input id="userNameSearch" autocomplete="off" type="text" class="form-control form-control-sm"
                    placeholder="Search by User Name" v-model="searchForm.userName" />
            </div>
            <div class="col-md-3">
                <label for="uploadDateSearch">Search by upload date</label>
                <input id="uploadDateSearch" autocomplete="off" type="date" class="form-control form-control-sm"
                    placeholder="Search by date" v-model="searchForm.uploadDate" />
            </div>
            <div class="row g-3">
                <div class="col-md-6">
                    <button type="submit" class="btn btn-primary btn-sm" style="padding-left: 2.5rem; padding-right: 2.5rem;"
                    @click="onSearchFomSubmit">Search</button>
                    &nbsp;
                    <button type="button" class="btn btn-secondary btn-sm" style="padding-left: 2.5rem; padding-right: 2.5rem;"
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
                userName: '',
                uploadDate: '',
            }
        };
    },
    components: {},
    computed: {},
    mounted() { },
    methods: {
        onSearchFomSubmit() {
            this.$emit("search", this.searchForm);
        },

        onResetSearch() {
            this.searchForm = {
                userName: '',
                uploadDate: '',
            }
            this.$emit("resetSearch", this.searchForm);
        }
    },
};
</script>