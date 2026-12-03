<template>
    <section>
        <router-view :key="$route.fullPath"></router-view>
    </section>
</template>

<script>
export default {
    data() {
        return {};
    },
    components: {},
    computed: {},
    mounted() { },
    methods: {
    },
};
</script>