import { createRouter, createWebHistory } from 'vue-router'

import HelloWorld from '../pages/Welcome'
import Home from '../pages/Home'
import Register from '../pages/Register'
import Login from '../pages/Login'
import ResetPassword from '../pages/ResetPassword'
import VerifyEmail from '../pages/VerifyEmail'
import ForgotPassword from '../pages/ForgotPassword'
import Users from '../pages/users/Users'
import UsersList from '../pages/users/UsersList'
import UsersAddNew from '../pages/users/UsersAddNew'
import UsersEdit from '../pages/users/UsersEdit'
import UsersView from '../pages/users/UsersView'
import MyProfile from '../pages/users/MyProfile'
import Roles from '../pages/roles/Roles'
import RolesList from '../pages/roles/RolesList'
import AddRolePermission from '../pages/roles/AddRolePermission'
import Permissions from '../pages/permissions/Permissions'
import PermissionsList from '../pages/permissions/PermissionsList'
import ImportErrorsList from '../components/ImportErrorsList'
import OrderHistoryPage from '../components/OrderHistoryPage'

import Category from '../pages/category/Category'
import CategoryList from '../pages/category/CategoryList'
import CategoryAddNew from '../pages/category/CategoryAddNew'
import CategorySave from '../pages/category/CategorySave'

import Vendor from '../pages/vendor/Vendor'
import VendorAdd from '../pages/vendor/VendorAdd'
import VendorList from '../pages/vendor/VendorList'
import VendorEdit from '../pages/vendor/VendorEdit'
import VendorView from '../pages/vendor/VendorView'

import Contact from '../pages/contacts/Contact'
import ContactAdd from '../pages/contacts/ContactAdd'
import ContactList from '../pages/contacts/ContactList'
import ContactEdit from '../pages/contacts/ContactEdit'
import ContactView from '../pages/contacts/ContactView'

import Manufacturer from '../pages/manufacturer/Manufacturer'
import ManufacturerAdd from '../pages/manufacturer/ManufacturerAdd'
import ManufacturerEdit from '../pages/manufacturer/ManufacturerEdit'
import ManufacturerList from '../pages/manufacturer/ManufacturerList'
import ManufacturerView from '../pages/manufacturer/ManufacturerView'

import StockLocation from '../pages/organization/stock_locations/StockLocation'
import StockLocationAdd from '../pages/organization/stock_locations/StockLocationAdd'
import StockLocationEdit from '../pages/organization/stock_locations/StockLocationEdit'
import StockLocationList from '../pages/organization/stock_locations/StockLocationList'
import StockLocationView from '../pages/organization/stock_locations/StockLocationView'
import StockLocationProductList from '../pages/organization/stock_locations/StockLocationProductList'
import LocationProductEdit from '../pages/organization/stock_locations/LocationProductEdit'

import OrganizationAdd from '../pages/organization/OrganizationAdd'

import SalesOrders from '../pages/salesorders/SalesOrders'
import SalesOrderList from '../pages/salesorders/SalesOrderList'
import AddSalesOrder from '../pages/salesorders/AddSalesOrder'
import SalesOrderEdit from '../pages/salesorders/SalesOrderEdit'
import SalesOrderView from '../pages/salesorders/SalesOrderView'
import SalesOrderPrint from '../pages/salesorders/SalesOrderPrint'
import SalesOrderShippingList from '../pages/salesorders/SalesOrderShippingList'
import ViewShippingSO from '../pages/salesorders/ViewShippingSO'
import SalesOrderShipPage from '../pages/salesorders/SalesOrderShipPage'

import InvoiceList from '../pages/invoiced/InvoiceList'

import PurchaseOrder from '../pages/purchase-order/PurchaseOrder'
import AddPurchaseOrder from '../pages/purchase-order/AddPurchaseOrder'
import ListPurchaseOrder from '../pages/purchase-order/ListPurchaseOrder'
import EditPurchaseOrder from '../pages/purchase-order/EditPurchaseOrder'
import ViewPurchaseOrder from '../pages/purchase-order/ViewPurchaseOrder'
import PurchaseOrderReceivedList from '../pages/purchase-order/PurchaseOrderReceivedList'
import ViewReceivedPo from '../pages/purchase-order/ViewReceivedPo'

import ItemList from '../pages/item_master/ItemList'
import ItemAdd from '../pages/item_master/AddNewItem'
import ItemEdit from '../pages/item_master/EditItem'
import ItemView from '../pages/item_master/ViewItem'
import ItemLocationList from '../pages/item_master/ItemLocationList'
import ItemLocationEdit from '../pages/item_master/ItemLocationEdit'
import ItemMatrixList from '../pages/item_master/ItemMatrixList'
import MatrixItemEdit from '../pages/item_master/MatrixItemEdit'

import Pricebook from '../pages/item_master/pricebooks/Pricebook'
import PricebookList from '../pages/item_master/pricebooks/PricebookList'
import PricebookAdd from '../pages/item_master/pricebooks/PricebookAdd'
import PricebookEdit from '../pages/item_master/pricebooks/PricebookEdit'
import PricebookView from '../pages/item_master/pricebooks/PricebookView'

import Carriers from '../pages/carriers/Carriers'
import CarriersList from '../pages/carriers/CarriersList'

import MatrixConfig from '../pages/item_master/matrix-config/MatrixConfig'
import MatrixConfigList from '../pages/item_master/matrix-config/MatrixConfigList'

import ShippingMethod from '../pages/shipping-methods/ShippingMethod'
import ShippingMethodList from '../pages/shipping-methods/ShippingMethodList.vue'

import Settings from '../pages/settings/Settings'
import SettingsList from '../pages/settings/SettingsList'
import SettingsHistory from '../pages/settings/SettingsHistory'
import InventoryHistory from '../pages/reports/inventory/InventoryHistory'

import DeletedUsersList from '../pages/users/DeletedUsersList.vue'
import DeletedCategoryList from '../pages/category/DeletedCategoryList.vue'
import DeletedCarriersList from '../pages/carriers/DeletedCarriersList.vue'
import DeletedShippingMethodList from '../pages/shipping-methods/DeletedShippingMethodList.vue'
import DeletedVendorsList from '../pages/vendor/DeletedVendorsList.vue'
import Quotation from '../pages/quotations/Quotation.vue'
import QuotationList from '../pages/quotations/QuotationList.vue'
import QuotationAdd from '../pages/quotations/QuotationAdd.vue'
import QuotationView from '../pages/quotations/QuotationView.vue'
import QuotationEdit from '../pages/quotations/QuotationEdit.vue'

const routes = [
    {
        path: '/',
        component: Home,
        redirect: '/',
        meta: { requiresAuth: true, menuName: 'Dashboard' },
        children: [{
            path: '/',
            component: Home,
        }]
    },
    {
        path: '/home',
        component: Home,
        redirect: '/home',
        meta: { requiresAuth: true, menuName: 'Dashboard' },
        children: [{
            path: '/home',
            component: Home,
        }]
    },
    {
        path: '/login',
        component: Login,
        redirect: '/login',
        meta: { requiresAuth: false, menuName: '' },
        children: [{
            path: '/login',
            component: Login,
        }]
    },
    {
        path: '/register',
        component: Register,
        redirect: '/register',
        meta: { requiresAuth: false, menuName: '' },
        children: [{
            path: '/register',
            component: Register,
        }]
    },
    {
        path: '/forgot-password',
        component: ForgotPassword,
        redirect: '/forgot-password',
        meta: { requiresAuth: false, menuName: '' },
        children: [{
            path: '/forgot-password',
            component: ForgotPassword,
        }]
    },
    {
        path: '/reset-password',
        component: ResetPassword,
        redirect: '/reset-password',
        meta: { requiresAuth: false, menuName: '' },
        children: [{
            path: '/reset-password',
            component: ResetPassword,
        }]
    },
    {
        path: '/verify-email',
        component: VerifyEmail,
        redirect: '/verify-email',
        meta: { requiresAuth: false, menuName: '' },
        children: [{
            path: '/verify-email',
            component: VerifyEmail,
        }]
    },
    {
        path: '/users',
        component: Users,
        redirect: '/users',
        meta: { requiresAuth: true, menuName: 'Users' },
        children: [
            {
                path: '',
                component: UsersList,
            },
            {
                path: 'add',
                component: UsersAddNew,
                meta: { requiresAuth: true, menuName: 'Add User' },
            },
            {
                path: 'edit/:id',
                component: UsersEdit,
                meta: { requiresAuth: true, menuName: 'Edit User' },
            },
            {
                path: 'view/:id',
                component: UsersView,
                meta: { requiresAuth: true, menuName: 'Users' },
            },
            {
                path: 'my-profile',
                component: MyProfile,
                meta: { requiresAuth: true, menuName: 'My Profile' },
            },
            {
                name: 'deletedUsers',
                path: 'deleted',
                component: DeletedUsersList,
                meta: { requiresAuth: true, menuName: 'Deleted User' },
            },
            {
                path: 'deleted/view/:id',
                component: UsersView,
                meta: {
                    deleted : true,
                    requiresAuth: true,
                    menuName: 'Deleted User',
                }
            }
        ]
    },
    {
        path: '/my-profile',
        component: MyProfile,
        redirect: '/my-profile',
        meta: { requiresAuth: true, menuName: 'My Profile' },
        children: [
            {
                path: '',
                component: MyProfile,
            }
        ]
    },
    {
        path: '/import-error-log/:moduleName',
        component: ImportErrorsList,
        redirect: '/import-error-log/:moduleName',
        meta: { requiresAuth: true, menuName: '' },
        children: [
            {
                path: '',
                component: ImportErrorsList
            }
        ]
    },
    {
        path: '/order-history/:orderType/:order_id',
        component: OrderHistoryPage,
        redirect: '/order-history/:orderType/:order_id',
        meta: { requiresAuth: true, menuName: 'Order History' },
        children: [
            {
                path: '',
                component: OrderHistoryPage
            }
        ]
    },
    {
        path: '/organization',
        component: OrganizationAdd,
        meta: { requiresAuth: true, menuName: 'Organization' },
    },
    {
        path: '/category',
        component: Category,
        redirect: '/category',
        meta: { requiresAuth: true, menuName: 'Category' },
        children: [
            {
                path: '',
                component: CategoryList,
            },
            {
                path: 'addCategory',
                component: CategoryAddNew,
                meta: { requiresAuth: true, menuName: 'Add Category' },
            },
            {
                name: 'editCategory',
                path: 'updateCategory/:id',
                component: CategorySave,
                meta: { requiresAuth: true, menuName: 'Edit Category' },
            },
            {
                name: 'deletedCategory',
                path: 'deleted',
                component: DeletedCategoryList,
                meta: { requiresAuth: true, menuName: 'Deleted Category' },
            },
        ]
    },
    {
        path: '/vendors',
        component: Vendor,
        redirect: '/vendors',
        meta: { requiresAuth: true, menuName: 'Vendor' },
        children: [
            {
                path: '',
                component: VendorList
            },
            {
                name: 'viewVendor',
                path: 'vendors/:id',
                component: VendorView,
                meta: { requiresAuth: true, menuName: 'Vendor' },
            },
            {
                path: 'addVendor',
                component: VendorAdd,
                meta: { requiresAuth: true, menuName: 'Add vendor' },
            },
            {
                name: 'editVendor',
                path: 'updateVendor/:id',
                component: VendorEdit,
                meta: { requiresAuth: true, menuName: 'edit vendor' },
            },
            {
                name: 'deletedVendors',
                path: 'deleted',
                component: DeletedVendorsList,
                meta: { requiresAuth: true, menuName: 'Deleted Vendor' },
            },
            {
                path: 'deleted/view/:id',
                component: VendorView,
                meta: {
                    deleted : true,
                    requiresAuth: true,
                    menuName: 'Deleted Vendor',
                }
            }
        ]
    },
    {
        path: '/contact',
        component: Contact,
        redirect: '/contact',
        meta: { requiresAuth: true, menuName: 'Contact' },
        children: [
            {
                path: '',
                component: ContactList
            },
            {
                name: 'viewContact',
                path: 'contact/:id',
                component: ContactView,
                meta: { requiresAuth: true, menuName: 'Contact' },
            },
            {
                path: 'addContact',
                component: ContactAdd,
                meta: { requiresAuth: true, menuName: 'Add Contact' },
            },
            {
                name: 'editContact',
                path: 'updateContact/:id',
                component: ContactEdit,
                meta: { requiresAuth: true, menuName: 'Edit Contact' },
            },
        ]
    },
    {
        path: '/roles',
        component: Roles,
        redirect: '/roles',
        meta: { requiresAuth: true, menuName: 'Roles' },
        children: [
            {
                path: '',
                component: RolesList,
            },
            {
                name: 'assignPermissions',
                path: 'assign-permissions',
                component: AddRolePermission,
                meta: { requiresAuth: true, menuName: 'Permissions' },
            }
        ]
    },
    {
        path: '/permissions',
        component: Permissions,
        redirect: '/permissions',
        meta: { requiresAuth: true, menuName: 'Permissions' },
        children: [
            {
                path: '',
                component: PermissionsList,
            }
        ]
    },
    {
        path: '/salesorders',
        component: SalesOrders,
        redirect: '/salesorders',
        meta: { requiresAuth: true, menuName: 'Sales Order List' },
        children:
            [
                {
                    path: '',
                    component: SalesOrderList,
                },
                {
                    name: 'addSalesOrder',
                    path: 'add',
                    component: AddSalesOrder,
                    meta: { requiresAuth: true, menuName: 'Add Sales Order' }
                },
                {
                    name: 'editSalesOrder',
                    path: 'edit/:id',
                    component: SalesOrderEdit,
                    meta: { requiresAuth: true, menuName: 'Edit Sales Order' }
                },
                {
                    name: 'viewSalesOrder',
                    path: 'view/:id',
                    component: SalesOrderView,
                    meta: { requiresAuth: true, menuName: 'Sales Order List'}
                },
                {
                    name: 'printSalesOrder',
                    path: 'print/:id',
                    component: SalesOrderPrint,
                    meta: { requiresAuth: true, menuName: 'Sales Order List' }
                },
                {
                    name: 'shippingSalesOrder',
                    path: 'shipping',
                    component: SalesOrderShippingList,
                    meta: { requiresAuth: true, menuName: 'Sales Order Shipping' }
                },
                {
                    name: 'viewShippingSalesOrder',
                    path: 'shipping/:id',
                    component: ViewShippingSO,
                    meta: { requiresAuth: true, menuName: 'Sales Order Shipping' }
                },
                {
                    name: 'shippingPage',
                    path: 'shipping/shipping-page',
                    component: SalesOrderShipPage,
                    meta: { requiresAuth: true, menuName: 'Sales Order Shipping' },
                }
            ]
    },
    {
        path: '/invoices',
        component: InvoiceList,
        meta: { requiresAuth: true, menuName: 'Invoice List' },
    },
    {
        path: '/purchaseorder',
        component: PurchaseOrder,
        redirect: '/purchaseorder',
        meta: { requiresAuth: true, menuName: 'PurchaseOrder' },
        children: [
            {
                path: '',
                component: ListPurchaseOrder,
            },
            {
                name: 'viewPurchaseOrder',
                path: 'view/:id',
                component: ViewPurchaseOrder,
                meta: { requiresAuth: true, menuName: 'PurchaseOrder' }
            },
            {
                path: 'add',
                component: AddPurchaseOrder,
                meta: { requiresAuth: true, menuName: 'PurchaseOrder Add' }
            },
            {
                name: 'editPurchaseOrder',
                path: 'edit/:id',
                component: EditPurchaseOrder,
                meta: { requiresAuth: true, menuName: 'PurchaseOrder Edit' }
            },
            {
                name: 'receivePurchaseOrder',
                path: 'receive',
                component: PurchaseOrderReceivedList,
                meta: { requiresAuth: true, menuName: 'PurchaseOrder Receive' }
            },
            {
                name: 'viewReceivePurchaseOrder',
                path: 'receive/:id',
                component: ViewReceivedPo,
                meta: { requiresAuth: true, menuName: 'PurchaseOrder Receive' }
            }
        ]
    },
    {
        path: '/itemmaster',
        component: ItemList,
        redirect: '/itemmaster',
        meta: { requiresAuth: true, menuName: 'Item Master' },
        children: [
            {
                path: '',
                component: ItemList,
            },

        ]
    },
    {
        path: '/itemmaster/add',
        component: ItemAdd,
        redirect: '/itemmaster/add',
        meta: { requiresAuth: true, menuName: 'Add Item' },
        children: [
            {
                path: '',
                component: ItemAdd,
            },

        ]
    },
    {
        name: 'editItem',
        path: '/itemmaster/edit/:id',
        component: ItemEdit,
        meta: { requiresAuth: true, menuName: 'Edit Item' },
    },
    {
        name: 'viewItem',
        path: '/itemmaster/view/:id',
        component: ItemView,
        meta: { requiresAuth: true, menuName: 'Item Master' },
    },
    {
        name: 'itemLocations',
        path: '/itemmaster/location/:id',
        component: ItemLocationList,
        meta: { requiresAuth: true, menuName: 'stock location' },
    },
    {
        name: 'editItemLocation',
        path: '/itemmaster/edit-location/:id',
        component: ItemLocationEdit,
        meta: { requiresAuth: true, menuName: 'stock location' },
    },
    {
        name: 'itemMatrix',
        path: '/itemmaster/matrix/:id',
        component: ItemMatrixList,
        meta: { requiresAuth: true, menuName: 'Matrix Items' },
    },
    {
        name: 'editMatrixItem',
        path: '/itemmaster/edit-matrixitem/:id',
        component: MatrixItemEdit,
        meta: { requiresAuth: true, menuName: 'stock location' },
    },
    {
        path: '/manufacturer',
        component: Manufacturer,
        redirect: '/manufacturer',
        meta: { requiresAuth: true, menuName: 'Manufacturer' },
        children: [
            {
                path: '',
                component: ManufacturerList
            },
            {
                name: 'viewManufacturer',
                path: 'manufacturer/:id',
                component: ManufacturerView,
                meta: { requiresAuth: true, menuName: 'Manufacturer' },
            },
            {
                path: 'addManufacturer',
                component: ManufacturerAdd,
                meta: { requiresAuth: true, menuName: 'Add Manufacturer' },
            },
            {
                name: 'editManufacturer',
                path: 'updateManufacturer/:id',
                component: ManufacturerEdit,
                meta: { requiresAuth: true, menuName: 'Edit Manufacturer' },
            },
        ]
    },
    {
        path: '/stock-location',
        component: StockLocation,
        redirect: '/stock-location',
        meta: { requiresAuth: true, menuName: 'stock location' },
        children: [
            {
                path: '',
                component: StockLocationList,
            },
            {
                name: 'viewStockLocation',
                path: 'view/:id',
                component: StockLocationView,
                meta: { requiresAuth: true, menuName: 'stock location' },
            },
            {
                path: 'add',
                component: StockLocationAdd,
                meta: { requiresAuth: true, menuName: 'stock location add' },
            },
            {
                name: 'editStockLocation',
                path: 'edit/:id',
                component: StockLocationEdit,
                meta: { requiresAuth: true, menuName: 'stock location edit' },
            },
            {
                path: 'products-edit/:id',
                component: LocationProductEdit,
                meta: { requiresAuth: true, menuName: 'stock location edit' },
            },
            {
                path: 'products/:id',
                component: StockLocationProductList,
                meta: { requiresAuth: true, menuName: 'stock location' },
            },
        ]
    },
    {
        path: '/pricebook',
        component: Pricebook,
        redirect: '/pricebook',
        meta: { requiresAuth: true, menuName: 'Pricebook' },
        children: [
            {
                path: '',
                component: PricebookList,
            },
            {
                path: 'create',
                component: PricebookAdd,
                meta: { requiresAuth: true, menuName: 'Pricebook Add' },
            },
            {
                name: 'editPricebook',
                path: 'edit/:id',
                component: PricebookEdit,
                meta: { requiresAuth: true, menuName: 'Pricebook Edit' },
            },
            {
                name: 'viewPricebook',
                path: 'view/:id',
                component: PricebookView,
                meta: { requiresAuth: true, menuName: 'Pricebook' },
            }
        ]
    },
    {
        path: '/carriers',
        component: Carriers,
        redirect: '/carriers',
        meta: { requiresAuth: true, menuName: 'Carrier' },
        children: [
            {
                path: '',
                component: CarriersList,
            },
            {
                name: 'deletedCarriers',
                path: 'deleted',
                component: DeletedCarriersList,
                meta: { requiresAuth: true, menuName: 'Deleted Carrier' },
            },
        ]
    },
    {
        path: '/shipping-methods',
        component: ShippingMethod,
        redirect: '/shipping-methods',
        meta: { requiresAuth: true, menuName: 'Carrier' },
        children: [
            {
                path: '',
                component: ShippingMethodList,
            },
            {
                name: 'deletedShippingMethods',
                path: 'deleted',
                component: DeletedShippingMethodList,
                meta: { requiresAuth: true, menuName: 'Deleted Shipping Method' },
            },
        ]
    },
    {
        path: '/matrix-config',
        component: MatrixConfig,
        redirect: '/matrix-config',
        meta: { requiresAuth: true, menuName: 'Matrix' },
        children: [
            {
                path: '',
                component: MatrixConfigList,
            },
        ]
    },
    {
        path: '/settings',
        component: Settings,
        redirect: '/settings',
        meta: { requiresAuth: true, menuName: 'Settings' },
        children: [
            {
                path: '',
                component: SettingsList,
            },
            {
                name: 'settingsHistory',
                path: 'history',
                component: SettingsHistory,
                meta: { requiresAuth: true, menuName: 'Settings History' },
            },
        ]
    },
    {
        path: '/reports/inventory-history',
        component: InventoryHistory,
        meta: { requiresAuth: true, menuName: 'Inventory History' },
    },
    {
        path: '/quotations',
        component: Quotation,
        redirect: '/quotations',
        meta: { requiresAuth: true, menuName: 'Quotation' },
        children:[
            {
                path: '',
                component: QuotationList,
            },
            {
                path: 'add',
                component: QuotationAdd,
                meta: { requiresAuth: true, menuName: 'Quotation Add' },
            },
            {
                path: 'view/:id',
                name: 'viewQuotation',
                component: QuotationView,
                meta: { requiresAuth: true, menuName: 'Quotation' },
            },
            {
                path: 'edit/:id',
                name: 'editQuotations',
                component: QuotationEdit,
                meta: { requiresAuth: true, menuName: 'Quotation' },
            },
        ]
    },
];

const router = createRouter({ history: createWebHistory(process.env.MIX_APP_BASE_ROUTE), routes })
export default router