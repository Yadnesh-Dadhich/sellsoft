<template>
    <section>
        <router-view :key="$route.fullPath"></router-view>
    </section>
</template>
<script>
	import { reactive, inject,ref, onMounted } from 'vue';
    import { useRouter } from 'vue-router'
    import { useCookies } from "vue3-cookies";
	import axios from 'axios';
	const { cookies } = useCookies();

	export default {
		data() {
			return {
				isAuthenticated: false
			};
		},
		components: {},
		computed: {},
		created() {},
		mounted() {
			const router = useRouter();
			this.isAuthenticated = ref(false);
			this.initComponent();
		},
		methods: {
			initComponent() {
			}
		},
	};
</script>
<style>
.required .form-label:after {
    content: "*";
    color: red;
}
table button{
	background-color: inherit;
}
</style>