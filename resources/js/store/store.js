import { createStore } from 'vuex'

import mutations from './mutations.js'
import actions from './actions.js'
import getters from './getters.js'

import RolesModule from './roles/index.js'
import CategoryModule from './category/index.js'
import UserModule from './user/index.js'
import ItemMaster from './item_master/index.js'
import VendorsModule from './vendors/index.js'
import ContactsModule from './contacts/index.js'
import ManufacturerModule from './manufacturer/index.js'
import StockLocationModule from './stockLocation/index.js'
import CarriersModule from './carriers/index.js'
import ShipMethodModule from './ship-method/index.js'
import SalesOrdersModule from './sales-orders/index.js'
import InventoryHistoryModule from './inventory-history/index.js'

const store = createStore({
    modules: {
        roles: RolesModule,
        category: CategoryModule,
        user: UserModule,
        item: ItemMaster,
        vendor: VendorsModule,
        contact: ContactsModule,
        manufacturer: ManufacturerModule,
        stockLocation: StockLocationModule,
        carriers: CarriersModule,
        shipMethod: ShipMethodModule,
        salesOrders: SalesOrdersModule,
        inventoryHistory: InventoryHistoryModule,
    },
    state: {
        appApiUrl: process.env.MIX_APP_API_URL,
        appAssetUrl: process.env.MIX_ASSET_URL,
    },
    mutations: mutations,
    actions: actions,
    getters: getters
})

export default store;