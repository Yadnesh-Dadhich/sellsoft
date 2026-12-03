<template>
    <div class="row mb-3">
        <div class="d-flex justify-content-between">
            <span>Showing {{ paginationData.from ? paginationData.from : 0 }} to {{ paginationData.to ? paginationData.to :
                0 }} of {{ paginationData.total }} records.</span>
            <div>&nbsp;</div>
            <div>
                <nav aria-label="...">
                    <ul class="pagination">
                        <li class="paginate_button" :class="[link.label == currentPage ? 'page-item active' : 'page-item']"
                            v-for="(link, index) in paginationData.links" :key="index">
                            <a class="page-link" href="javascript:void(0);" @click="callPage(link.url)">
                                <span v-html="link.label"></span>
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    props: ['paginationData'],
    data() {
        return {
            currentPage: "1"
        };
    },
    watch: {
        paginationData() {
            if (this.paginationData.current_page > 0) {
                this.currentPage = this.paginationData.current_page;
            }
        }
    },
    mounted() { },
    methods: {
        linkGen(pageNum) {
            return pageNum === 1 ? '?' : `?page=${pageNum}`;
        },
        callPage(paginationUrl) {
            try {
                if (paginationUrl) {
                    let url = new URL(paginationUrl);
                    const urlParams = new URLSearchParams(url.search);
                    this.currentPage = urlParams.get('page');
                    this.$emit("paginate", url);
                }
            } catch (error) {
                console.log('Error in get users api call', error);
            } finally { }
        }
    }
}
</script>
