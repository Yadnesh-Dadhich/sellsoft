<template>
    <section class="vh-100">
        <div class="container-fluid h-custom">

            <div class="divider d-flex align-items-center my-4">
                <p class="text-center fw-bold mx-3 mb-0"></p>
            </div>
            
            <div class="row d-flex justify-content-center align-items-center h-100">
                <div class="col-md-9 col-lg-6 col-xl-5">
                    <div class="row p-3">
                        
                    </div>
                    <div class="row p-3">
                        
                    </div>
                </div>
                <div class="col-md-8 col-lg-6 col-xl-4 offset-xl-1 shadow-lg p-5 mb-5 bg-body rounded">
                    <div class="alert alert-danger alert-dismissible fade show" role="alert" v-if="form.flashMessageType === 'error'">
                        {{ form.flashMessage }}
                    </div>
                    <div class="alert alert-success alert-dismissible fade show" role="alert" v-if="form.flashMessageType === 'success'">
                        {{ form.flashMessage }}
                    </div>
                    <form @submit.prevent="login">

                        <div class="d-flex flex-row align-items-center justify-content-center justify-content-lg-start">
                            <p class="lead fw-bold mb-0 me-3">Sign in</p>
                        </div>

                        <div class="divider d-flex align-items-center my-4">
                            <p class="text-center fw-bold mx-3 mb-0"></p>
                        </div>

                        <!-- Email input -->
                        <div class="form-outline mb-4">
                            <label class="form-label" for="form3Example3">Email address</label>
                            <input v-model="form.email" type="email" id="form3Example3" class="form-control form-control-lg"
                            placeholder="Enter a valid email address" />
                        </div>

                        <!-- Password input -->
                        <div class="form-outline mb-3">
                            <label class="form-label" for="form3Example4">Password</label>
                            <input v-model="form.password" type="password" id="form3Example4" class="form-control form-control-lg"
                            placeholder="Enter password" />
                        </div>

                        <div class="d-flex justify-content-between align-items-center">
                            <!-- Checkbox -->
                            <div class="form-check mb-0">
                                <input v-model="form.rememberme" class="form-check-input me-2" type="checkbox" value="" id="chkrememberme" />
                                <label class="form-check-label" for="chkrememberme">
                                    Remember me
                                </label>
                            </div>
                            <router-link to="/forgot-password" class="text-body">Forgot password?</router-link>
                        </div>

                        <div class="text-center text-lg-start mt-4 pt-2">
                            <button 
                                type="submit" 
                                class="btn btn-primary btn-lg" 
                                style="padding-left: 2.5rem; padding-right: 2.5rem;"
                                v-if="!form.isRequestLoading">Login</button>
                            <button 
                                type="button" 
                                class="btn btn-primary btn-lg" 
                                style="padding-left: 2.5rem; padding-right: 2.5rem;"
                                v-if="form.isRequestLoading">Loading Please Wait ...</button>
                            <p class="small fw-bold mt-2 pt-1 mb-0">Don't have an account? 
                                <router-link to="/register" class="link-danger">Register</router-link>
                            </p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</template>
<script>
	import { reactive, inject,ref, onMounted } from 'vue';
    import { useCookies } from "vue3-cookies";
	import axios from 'axios';
    import { useRouter } from 'vue-router';
    import { useStore } from 'vuex';

	export default{
        components: {
        },
		setup(){
            const { cookies } = useCookies();
            const router = useRouter();
            const store = useStore();

            let isAuthenticated = ref(false)
			const form = reactive({
				email:'',
				password:'',
                rememberme: true,
                isRequestLoading: false,
                flashMessageType: '',
                flashMessage: ''
			});
			const login = async()=>{
                try {
                    form.isRequestLoading = true;
                    let res = await axios.post(
                        store.getters['getAppApiUrl']+'/login',form)
                    if(res.data.access_token){
                        form.flashMessageType = 'success';
                        form.flashMessage = 'Login Successful, Redirecting.';
                        // Remember me functionality
                        if(form.rememberme) {
                            localStorage.setItem("useremail", form.email);
                            localStorage.setItem("userpassword", form.password);
                        } else {
                            localStorage.setItem("useremail", "");
                            localStorage.setItem("userpassword", "");
                        }
                        cookies.set('access_token',res.data.access_token, "7D");
                        cookies.set('user_first_name',res.data.user.name, "7D");
                        cookies.set('user_id',res.data.user.id, "7D");
                        cookies.set('permissions',JSON.stringify(res.data.permissions), "7D");
                        cookies.set('rolename',res.data.rolename, "7D");
                        isAuthenticated.value = true;
                        form.isRequestLoading = false;
                        router.replace('/home');
                    } else {
                        form.flashMessageType = 'error';
                        form.flashMessage = 'Invalid Email or Password.';
                    }
                } catch (error) {
                    form.flashMessageType = 'error';
                    form.flashMessage = 'Invalid Email or Password.';
                    form.isRequestLoading = false;
                    console.log('Error in login', error);
                }
			}
			const checkLogin = ()=>{
				if(cookies.get('access_token')){
					isAuthenticated.value = true;
                    router.replace('/home');
				} else {
                    form.email = localStorage.getItem("useremail");
                    form.password = localStorage.getItem("userpassword");
                }
			}
			onMounted(checkLogin)
			return {
				form,
				login,
				isAuthenticated,
                cookies
			}
		}
	}
</script>
