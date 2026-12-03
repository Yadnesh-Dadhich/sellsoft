require('./bootstrap');

import { createApp } from 'vue';
import App from './App.vue';
import Vuex from 'vuex';
import { useCookies } from "vue3-cookies";
import VueApexCharts from "vue3-apexcharts";


import store from './store/store.js';
import router from './router/routes.js';

// window.$ = window.jQuery = require('jquery');

// import "bootstrap/dist/css/bootstrap.min.css";
// import "bootstrap/dist/js/bootstrap.js";
// import "bootstrap/dist/js/bootstrap.js";
import VCalendar from 'v-calendar';
import { library } from "@fortawesome/fontawesome-svg-core";
import { fas } from "@fortawesome/free-solid-svg-icons";
import { faCoffee } from '@fortawesome/free-solid-svg-icons/faCoffee'
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
library.add(fas, faCoffee);

const app = createApp(App);
app.use(Vuex);
app.use(store);
app.use(router);
app.use(VCalendar, {});
app.use(VueApexCharts);
app.component("fa", FontAwesomeIcon);

app.mixin({
    methods: {
        gFormatedDate(date) {
            let today = (date ? new Date(date) : new Date());
            let dd = String(today.getDate()).padStart(2, '0');
            let mm = String(today.getMonth() + 1).padStart(2, '0'); //January is 0!
            let yyyy = today.getFullYear();
            return today = dd + '/' + mm + '/' + yyyy;
        },
        gFormatDateYMD(date) {
            var d = (date ? new Date(date) : new Date()),
                month = '' + (d.getMonth() + 1),
                day = '' + d.getDate(),
                year = d.getFullYear();

            if (month.length < 2)
                month = '0' + month;
            if (day.length < 2)
                day = '0' + day;

            return [year, month, day].join('-');
        },
        gIndicator(status) {
            if (status == 'start') {
                document.getElementById("template_loader_indicator").style.display = "block";
            }
            if (status == 'stop') {
                document.getElementById("template_loader_indicator").style.display = "none";
            }
        },
        getPaginationURL(paginationUrl, searchQuery) {
            let separator = '?';
            var queryString = Object.keys(searchQuery).map(function (key) {
                return key + '=' + searchQuery[key]
            }).join('&');
            if (typeof paginationUrl === 'object') {
                separator = paginationUrl.search.includes("?") ? '&' : '?';
                paginationUrl = paginationUrl + separator + queryString;
            } else if (typeof paginationUrl === 'string') {
                separator = paginationUrl.includes("?") ? '&' : '?';
                paginationUrl = paginationUrl + separator + queryString;
            }
            return paginationUrl;
        },
        can(permission) {
            let permissions = JSON.parse(cookies.get('permissions'));
            // console.log('permissions list', permissions);
            // console.log('permission', permission);
            let haspermission = false;
            if (permissions && permissions.length) {
                haspermission = permissions.includes(permission) ? true : false;
            }
            // console.log('haspermission', haspermission);
            return haspermission;
        },
        focusErrorField(form) {
            var errors = form.errors.all(); // scrolls and sets focus to error field
            for (var key in errors) {
                if (this.$refs[key]) {
                    this.$refs[key].focus();
                    break;
                }
            }
        },
    }
})

const vm = app.mount("#app");

const { cookies } = useCookies();
router.beforeEach((to, from, next) => {
    if (to.meta.requiresAuth && (cookies.get('access_token') === null || cookies.get('access_token') === '')) {
        next('/login');
    } else {
        if (to.meta.menuName === '' || vm.can(to.meta.menuName)) {
            next();
        } else {
            next('/login');
        }
    }
})