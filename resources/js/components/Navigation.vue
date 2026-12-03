<template>
    <div id="template_loader_indicator" class="blackground z-50" style="z-index:9999">
        <div class="template-loader-indicator"></div>
    </div>
    <header class="navbar-header d-flex justify-content-between">
        <div class="d-flex">
            <a href="javascript:void(0);" class="sidebar-hamburger"><i class="bi bi-arrow-right"></i></a>
            <nav class="navbar navbar-expand-lg p-0"> 
                <button class="navbar-toggler btn-header-nav" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
                    <i class="bi bi-list"></i>
                    <i class="bi bi-x"></i> 
                </button>
                <div class="collapse navbar-collapse" id="navbarNavDropdown">
                    <ul class="navbar-nav">
                        <li class="nav-item dropdown" v-if="can('Users') || can('Roles') || can('Permissions') || can('Category') || can('Vendor') || can('Contact') || can('Manufacturer')">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Masters
                            </a>
                            <ul class="dropdown-menu">
                                <li v-if="can('Users')"><router-link class="dropdown-item" to="/users">Users</router-link></li>
                                <li v-if="can('Roles')"><router-link class="dropdown-item" to="/roles">Roles</router-link></li>
                                <li v-if="can('Permissions')"><router-link class="dropdown-item" to="/permissions">Permissions</router-link></li>
                                <li v-if="can('Category')"><router-link class="dropdown-item" to="/category">Category</router-link></li>
                                <li v-if="can('Carrier')"><router-link class="dropdown-item" to="/carriers">Carriers</router-link></li>
                                <li v-if="can('Carrier')"><router-link class="dropdown-item" to="/shipping-methods">Shipping Methods</router-link></li>
                                <li v-if="can('Vendor')"><router-link class="dropdown-item" to="/vendors">Vendors</router-link></li>
                                <li v-if="can('Contact')"><router-link class="dropdown-item" to="/contact">Contacts</router-link></li>
                                <li v-if="can('Manufacturer')"><router-link class="dropdown-item" to="/manufacturer">Manufacturers</router-link></li>
                            </ul>
                        </li>
                        <li class="nav-item dropdown" v-if="can('Organization') || can('stock location')">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Organization
                            </a>
                            <ul class="dropdown-menu">
                                <li v-if="can('Organization')"><router-link class="dropdown-item" to="/organization">Organization</router-link></li>
                                <li v-if="can('stock location')"><router-link to="/stock-location" class="dropdown-item" href="#">Stock Location</router-link></li>
                            </ul>
                        </li>
                        <li class="nav-item dropdown" v-if="can('Item Master') || can('Pricebook') || can('Matrix')">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Products
                            </a>
                            <ul class="dropdown-menu">
                                <li v-if="can('Item Master')"><router-link class="dropdown-item" to="/itemmaster">Products</router-link></li>
                                <li v-if="can('Pricebook')"><router-link to="/pricebook" class="dropdown-item" href="#">Pricebook</router-link></li>
                                <li v-if="can('Matrix')"><router-link class="dropdown-item" to="/matrix-config">Matrix</router-link></li>
                            </ul>
                        </li>
                        <li class="nav-item dropdown" v-if="can('Sales Order List') || can('Sales Order Shipping') || can('Invoice List')">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Sales Orders
                            </a>
                            <ul class="dropdown-menu">
                                <li v-if="can('Sales Order List')"><router-link class="dropdown-item" to="/salesorders">Sales Order</router-link></li>
                                <li v-if="can('Sales Order Shipping')"><router-link to="/salesorders/shipping" class="dropdown-item" href="#">Shipping List</router-link></li>
                                <li v-if="can('Invoice List')"><router-link to="/invoices" class="dropdown-item" href="#">Invoices</router-link></li>
                            </ul>
                        </li>
                        <li class="nav-item dropdown" v-if="can('PurchaseOrder') || can('PurchaseOrder Receive')">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Purchase Orders
                            </a>
                            <ul class="dropdown-menu">
                                <li v-if="can('PurchaseOrder')"><router-link class="dropdown-item" to="/purchaseorder">Purchase Order</router-link></li>
                                <li v-if="can('PurchaseOrder Receive')"><router-link to="/purchaseorder/receive" class="dropdown-item" href="#">Purchase Order Receive</router-link></li>
                            </ul>
                        </li>
                        <li class="nav-item dropdown" v-if="can('Quotation')">
                            <router-link class="nav-link" to="/quotations">
                                Quotations
                            </router-link>
                        </li>
                        <li class="nav-item dropdown" v-if="can('Reports')">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Reports
                            </a>
                            <ul class="dropdown-menu">
                                <li v-if="can('Inventory History')"><router-link class="dropdown-item" to="/reports/inventory-history">Inventory History</router-link></li>
                            </ul>
                        </li>
                    </ul>
                </div> 
            </nav>
        </div>
        <div class="d-flex">
            <div class="nav-item dropdown btn-icon user">
                <a class="nav-link dropdown-toggle btn-icon" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <span class="d-none d-sm-block">{{ userName }}</span>
                </a> 
                <ul class="dropdown-menu dropdown-menu-end">
                    <li v-if="can('My Profile')"><router-link to="/my-profile" class="dropdown-item">My Profile</router-link></li>
                    <li v-if="can('Settings')"><router-link to="/settings" class="dropdown-item">Settings</router-link></li>
                    <li><router-link class="dropdown-item" to="#" @click="logout">Logout</router-link></li>
                </ul>
            </div>
        </div>
    </header>
    <section class="breadcrumb">
        <ul class="breadcrumb__list">
            <li><a href="/">Home</a></li>
            <li><a :href="route">{{ componentName }}</a></li>
            <li v-if="subComponentName"><a :href="subRoute">{{ subComponentName }}</a></li>
            <li v-if="subComponentName2"><a :href="subRoute2">{{ subComponentName2 }}</a></li>
            <li v-if="subComponentName3"><a :href="subRoute3">{{ subComponentName3 }}</a></li>
        </ul>
    </section>
</template>

<script>
import { useCookies } from "vue3-cookies";
import { useRouter } from 'vue-router';
const { cookies } = useCookies();

export default {
    data() {
        return {
            router: useRouter()
        };
    },
    props:['componentName', 'route', 'subComponentName', 'subRoute', 'subComponentName2', 'subRoute2', 'subComponentName3', 'subRoute3'],
    components: {},
    computed: {
        userName() {
            return cookies.get('user_first_name');
        }
    },
    mounted() {

    },
    methods: {
        logout() {
            try {
                cookies.remove('access_token');
                cookies.remove('user_first_name');
                this.router.replace('/login');
            } catch (error) {
                console.log('Error in logout', error);
            }
        }
    },
};
</script>
<style scoped>
.template-loader-indicator {
    border: 16px solid #f3f3f3;
    border-top: 16px solid #3498db;
    border-radius: 50%;
    width: 136px;
    height: 136px;
    -webkit-animation: spin 2s linear infinite;
    animation: spin 2s linear infinite;
    position: relative;
    top: 200px;
    margin: auto;
}

@-webkit-keyframes spin {
    0% {
        -webkit-transform: rotate(0deg);
    }

    100% {
        -webkit-transform: rotate(360deg);
    }
}

@keyframes spin {
    0% {
        transform: rotate(0deg);
    }

    100% {
        transform: rotate(360deg);
    }
}

.blackground {
    position: fixed;
    z-index: 50;
    padding-top: 100px;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    overflow: auto;
    background-color: rgba(0, 0, 0, 0.4);
    display: none;
}

.bd-placeholder-img {
    font-size: 1.125rem;
    text-anchor: middle;
    -webkit-user-select: none;
    -moz-user-select: none;
    user-select: none;
}

@media (min-width: 768px) {
    .bd-placeholder-img-lg {
        font-size: 3.5rem;
    }
}

.b-example-divider {
    height: 3rem;
    background-color: rgba(0, 0, 0, .1);
    border: solid rgba(0, 0, 0, .15);
    border-width: 1px 0;
    box-shadow: inset 0 .5em 1.5em rgba(0, 0, 0, .1), inset 0 .125em .5em rgba(0, 0, 0, .15);
}

.b-example-vr {
    flex-shrink: 0;
    width: 1.5rem;
    height: 100vh;
}

.bi {
    vertical-align: -.125em;
    fill: currentColor;
}

.nav-scroller {
    position: relative;
    z-index: 2;
    height: 2.75rem;
    overflow-y: hidden;
}

.nav-scroller .nav {
    display: flex;
    flex-wrap: nowrap;
    padding-bottom: 1rem;
    margin-top: -1px;
    overflow-x: auto;
    text-align: center;
    white-space: nowrap;
    -webkit-overflow-scrolling: touch;
}

.dropdown-menu li {
    position: relative;
}

.dropdown-menu .dropdown-submenu {
    display: none;
    position: absolute;
    left: 100%;
    top: -7px;
}

.dropdown-menu .dropdown-submenu-left {
    right: 100%;
    left: auto;
}

.dropdown-menu>li:hover>.dropdown-submenu {
    display: block;
}
</style>