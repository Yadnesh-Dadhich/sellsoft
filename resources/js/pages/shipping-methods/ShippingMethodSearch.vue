<template>
    <section>
        <form @submit.prevent="search">
            <div class="row">
                <div class="col">
                    <input autocomplete="off" type="text" class="form-control form-control-sm"
                        placeholder="Search by Name" v-model.trim="searchQuery.name" />
                </div>
                <div class="col">
                    <input autocomplete="off" type="text" class="form-control form-control-sm"
                        placeholder="Search by Carrier Name" v-model.trim="searchQuery.carrier" />
                </div>
                <div class="col-md-auto">
                    <button type="submit" class="btn btn-primary btn-sm"
                        style="padding-left: 2.5rem; padding-right: 2.5rem;">Search</button>
                </div>
                <div class="col col-sm-2">
                    <button type="button" class="btn btn-secondary btn-sm"
                        style="padding-left: 2.5rem; padding-right: 2.5rem;" @click="resetSearch">Reset</button>
                </div>
            </div>
        </form>
    </section>
</template>

<script>
export default {
    data() {
        return {
            searchQuery: {
                name: '',
                carrier: '',
            }
        };
    },
    components: {},
    computed: {},
    mounted() { },
    methods: {
        search() {
            this.$emit("onSearchFormSubmit", this.searchQuery);
        },

        resetSearch() {
            this.searchQuery = {
                name: '',
                carrier: '',
            }
            this.$emit("onSearchFormReset", this.searchQuery);
        }
    },
};
</script>