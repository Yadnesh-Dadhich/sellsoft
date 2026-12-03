<template>
    <form @submit.prevent="onSearchFormSubmit">
        <div class="row g-3 mb-3">
            <div class="col-md-2">
                <label for="record_source">Source</label>
                <select id="record_source" class="form-select form-select-lg" v-model="searchForm.record_source">
                    <option value="" selected>All</option>
                    <option value="so">Sales Order</option>
                    <option value="po">Purchase Order</option>
                    <option value="item_master">Products</option>
                    <option value="stock_location">Locations</option>
                </select>
            </div>
            <div class="col-md-2">
                <label for="item_name">Product Name</label>
                <input id="item_name" autocomplete="off" type="text" class="form-control form-control-sm" placeholder="Product Name"
                    v-model="searchForm.item_name" />
            </div>
            <div class="col-md-3">
                <label for="location_code">Location Code</label>
                <input id="location_code" autocomplete="off" type="text" class="form-control form-control-sm" placeholder="Location Code"
                    v-model="searchForm.location_code" />
            </div>
            <div class="col-md-2">
                <label for="unitcost">Price</label>
                <input id="unitcost" autocomplete="off" type="text" class="form-control form-control-sm" placeholder="Price"
                    v-model="searchForm.unitcost" />
            </div>
            <div class="col-md-2">
                <label for="user_name">User Name</label>
                <input id="user_name" autocomplete="off" type="text" class="form-control form-control-sm" placeholder="User Name"
                    v-model="searchForm.user_name" />
            </div>
            <div class="col-md-3">
                <label for="addedondate">Date</label>
                <input id="addedondate" autocomplete="off" type="date" class="form-control form-control-sm"
                    placeholder="Search by date" v-model="searchForm.addedondate" />
            </div>
            <div class="row g-3">
                <div class="col-md-6">
                    <button type="submit" class="btn btn-primary btn-sm"
                    style="padding-left: 2.5rem; padding-right: 2.5rem;" @click="onSearchFormSubmit">Search</button>
                    &nbsp;
                    <button type="button" class="btn btn-secondary btn-sm"
                    style="padding-left: 2.5rem; padding-right: 2.5rem;" @click="onSearchFormReset">Reset</button>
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
                record_source: '',
                item_name: '',
                location_code: '',
                unitcost: '',
                user_name: '',
                addedondate: '',
            }
        };
    },
    components: {},
    computed: {},
    mounted() { },
    methods: {
        onSearchFormSubmit() {
            this.$emit("onSearchFormSubmit", this.searchForm);
        },

        onSearchFormReset() {
            this.searchForm = {
                record_source: '',
                item_name: '',
                location_code: '',
                unitcost: '',
                user_name: '',
                addedondate: '',
            }
            this.$emit("onSearchFormReset", this.searchForm);
        }
    },
};
</script>