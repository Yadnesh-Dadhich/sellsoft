<template>
    <div class="sidebar">
        <a v-if="logo" href="#" class="logo"><img :src="$store.getters['getAppAssetUrl'] + /OrganizationImages/ + logo" alt="logo"></a>
        <div v-else class="m-4 ">
            <a href="/" class="h4"><strong>Billing Management</strong></a>
        </div>
        <div class="navbar-menu"  data-simplebar>
            <ul class="navbar-nav" id="nav_accordion" > 
                <li class="nav-item has-submenu" v-if="can('Users') || can('Roles') || can('Permissions') || can('Category') || can('Vendor') || can('Contact') || can('Manufacturer')"> 
                    <a class="nav-link" href="#"><span><i class="bi bi-mortarboard"></i> Masters</span> <i class="bi bi-chevron-down"></i> </a>
                    <ul class="submenu collapse">
                        <li v-if="can('Users')"><router-link class="nav-link" to="/users">Users</router-link></li>
                        <li v-if="can('Roles')"><router-link class="nav-link" to="/roles">Roles</router-link></li>
                        <li v-if="can('Permissions')"><router-link class="nav-link" to="/permissions">Permissions</router-link></li>
                        <li v-if="can('Category')"><router-link class="nav-link" to="/category">Category</router-link></li>
                        <li v-if="can('Carrier')"><router-link class="nav-link" to="/carriers">Carriers</router-link></li>
                        <li v-if="can('Carrier')"><router-link class="nav-link" to="/shipping-methods">Shipping Methods</router-link></li>
                        <li v-if="can('Vendor')"><router-link class="nav-link" to="/vendors">Vendors</router-link></li>
                        <li v-if="can('Contact')"><router-link class="nav-link" to="/contact">Contacts</router-link></li>
                        <li v-if="can('Manufacturer')"><router-link class="nav-link" to="/manufacturer">Manufacturers</router-link></li>
                    </ul>
                </li>
                <li class="nav-item has-submenu" v-if="can('Organization') || can('stock location')">
                    <a class="nav-link" href="#"><span><i class="bi bi-people"></i> Organization</span> <i class="bi bi-chevron-down"></i> </a>
                    <ul class="submenu collapse">
                        <li v-if="can('Organization')"><router-link class="dropdown-item" to="/organization">Organization</router-link></li>
                        <li v-if="can('stock location')"><router-link to="/stock-location" class="dropdown-item" href="#">Stock Location</router-link></li>
                    </ul>
                </li>
                <li class="nav-item has-submenu" v-if="can('Item Master') || can('Pricebook') || can('Matrix')">
                    <a class="nav-link" href="#"><span><i class="bi bi-list-check"></i> Products</span>  <i class="bi bi-chevron-down"></i> </a>
                    <ul class="submenu collapse">
                        <li v-if="can('Item Master')"><router-link class="dropdown-item" to="/itemmaster">Products</router-link></li>
                        <li v-if="can('Pricebook')"><router-link to="/pricebook" class="dropdown-item">Pricebook</router-link></li>
                        <li v-if="can('Matrix')"><router-link class="dropdown-item" to="/matrix-config">Matrix</router-link></li>
                    </ul>
                </li>
                <li class="nav-item has-submenu" v-if="can('Sales Order List')">
                    <a class="nav-link" href="#"><span><i class="icon-sales-order"></i> Sales Orders</span>  <i class="bi bi-chevron-down"></i> </a>
                    <ul class="submenu collapse">
                        <li v-if="can('Sales Order List')"><router-link class="dropdown-item" to="/salesorders">Sales Order</router-link></li>
                        <li v-if="can('Sales Order Shipping')"><router-link to="/salesorders/shipping" class="dropdown-item" href="#">Shipping List</router-link></li>
                        <li v-if="can('Invoice List')"><router-link to="/invoices" class="dropdown-item" href="#">Invoices</router-link></li>
                    </ul>
                </li>
                <li class="nav-item has-submenu" v-if="can('PurchaseOrder')">
                    <a class="nav-link" href="#"><span><i class="icon-purchase-order"></i> Purchase Orders</span>  <i class="bi bi-chevron-down"></i> </a>
                    <ul class="submenu collapse">
                        <li v-if="can('PurchaseOrder')"><router-link class="dropdown-item" to="/purchaseorder">Purchase Order</router-link></li>
                        <li v-if="can('PurchaseOrder Receive')"><router-link to="/purchaseorder/receive" class="dropdown-item" href="#">Purchase Order Receive</router-link></li>
                    </ul>
                </li>
                <li class="nav-item has-submenu" v-if="can('Quotation')">
                    <router-link class="nav-link" to="/quotations"><span><i class="bi bi-chat-square-quote"></i> Quotations</span></router-link>
                </li>
                <li class="nav-item has-submenu" v-if="can('Reports')">
                    <a class="nav-link" href="#"><span><i class="bi bi-clipboard-data"></i> Reports</span> <i class="bi bi-chevron-down"></i> </a>
                    <ul class="submenu collapse">
                        <li v-if="can('Inventory History')"><router-link class="dropdown-item" to="/reports/inventory-history">Inventory History</router-link></li>
                    </ul>
                </li>
            </ul> 
        </div>
    </div>
</template>
<script>
import { useCookies } from "vue3-cookies";
import { useRouter } from 'vue-router';
const { cookies } = useCookies();

export default {
    data() {
        return {
            logo: '',
        };
    },
    components: {},
    computed: {},
    mounted() {
        this.getOrganization();
        document.querySelectorAll('.sidebar .nav-link').forEach(function(element){    
            element.addEventListener('click', function (e) {
                let nextEl = element.nextElementSibling;
                let parentEl = element.parentElement;
                if(nextEl) {
                    e.preventDefault();	
                    let mycollapse = new bootstrap.Collapse(nextEl);
                    // element.classList.remove("active"); 
                    if(nextEl.classList.contains('show')){ 
                            mycollapse.hide(); 
                        } else {
                            mycollapse.show();  
                            // find other submenus with class=show
                            var opened_submenu = parentEl.parentElement.querySelector('.submenu.show');
                            element.classList.toggle("active");
                            // if it exists, then close all of them
                        if(opened_submenu){ 
                            // element.classList.toggle("active"); 
                            new bootstrap.Collapse(opened_submenu);  
                        } 
                    }
                }

            });
        })

        var element = document.querySelector('.sidebar-hamburger');
        element.addEventListener('click', function (e) {
            element.classList.toggle("active");
            var sideBar = document.querySelector('.sidebar');
            sideBar.classList.toggle('active')
        });
    },
    methods: {
        async getOrganization() {
            this.gIndicator('start');
            try {
                return await axios.get(
                    this.$store.getters['getAppApiUrl'] + '/organization',
                    {
                        headers: {
                            'Authorization': 'Bearer' + cookies.get('access_token')
                        }
                    }).then((res) => {
                        if (res.data.data.length > 0) {
                            this.logo = res.data.data[0].logo;
                        }
                        return res
                    }).catch(e => {
                        console.log('Error in get Organization API call', e);
                        window.scroll(0, 0);
                    })
            } catch (error) {
                console.log('Error', error);
            } finally {
                this.gIndicator('stop');
            }
        },
    },
};
</script>