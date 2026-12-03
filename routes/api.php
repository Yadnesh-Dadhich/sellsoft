<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::namespace('App\Http\Controllers\Api')->group(function () {

    Route::post('register', 'AuthController@register');
    Route::post('login', 'AuthController@login');
    Route::get('validate-email', 'AuthController@isValidEmail');
    Route::get('forgot-password', 'ForgotpasswordController@forgotPassword');
    Route::patch('reset-password', 'ForgotpasswordController@resetPassword');
    Route::get('validate-password-token', 'ForgotpasswordController@validateResetPasswordToken');
    Route::get('validate-email-token', 'ForgotpasswordController@validateEmailPasswordToken');

    Route::group(['middleware' => ['jwt.verify']], function () {
        Route::get('user', 'AuthController@getUser');
        Route::get('users', 'UsersController@getAllUsers');
        Route::get('users/list', 'UsersController@usersList');
        Route::get('user/my-profile', 'UsersController@myProfile');
        Route::patch('user/change-password', 'UsersController@changePassword');
        Route::get('user/{id}', 'UsersController@getUserById');
        Route::patch('user/{id}', 'UsersController@updateUser');
        Route::delete('user/{id}', 'UsersController@deleteUser');
        Route::delete('user', 'UsersController@deleteAll');
        Route::post('users/export', 'UsersController@export');
        Route::post('users-export', 'UsersController@exportCase');
        Route::patch('user-restore/{id}', 'UsersController@restoreUser');

        Route::post('roles', 'RolesController@create');
        Route::post('roles/assign-permission', 'RolesController@assignPermission');
        Route::post('roles/remove-permission', 'RolesController@removePermission');
        Route::get('permissions-by-role-name/{rolename}', 'RolesController@permissionsByRoleName');
        Route::get('roles', 'RolesController@index');
        Route::patch('roles/{id}', 'RolesController@edit');
        Route::delete('roles/{id}', 'RolesController@deleteRole');

        Route::post('permissions', 'PermissionsController@create');
        Route::get('permissions', 'PermissionsController@index');
        Route::get('permissions/all', 'PermissionsController@allPermissions');
        Route::patch('permissions/{id}', 'PermissionsController@update');
        Route::delete('permissions/{id}', 'PermissionsController@delete');
        Route::post('permissions/multi-delete', 'PermissionsController@deleteMultiple');

        //Import Errors
        Route::get('import-errorlist/{module}', 'ImportHistoryController@index');

        //Orders History
        Route::get('order-history/{orderType}/{order_id}', 'OrderHistoryController@index');

        // category
        Route::get('category', 'CategoryController@index');
        Route::get('category/getParentCategory', 'CategoryController@getCategory');
        Route::get('category/use/{id}', 'CategoryController@categoryUsed');
        Route::post('category', 'CategoryController@store');
        Route::patch('category/{id}', 'CategoryController@update');
        Route::delete('category/{id}', 'CategoryController@destroy');
        Route::get('category/{id}', 'CategoryController@show');
        Route::post('import-category', 'CategoryController@importCategory');
        Route::post('category-export', 'CategoryController@export');
        Route::patch('category-restore/{id}', 'CategoryController@restoreCategory');

        // vendor
        Route::get('vendor', 'VendorController@index');
        Route::get('vendor/use/{id}', 'VendorController@vendorUsed');
        Route::post('vendor', 'VendorController@store');
        Route::patch('vendor/{id}', 'VendorController@update');
        Route::delete('vendor/{id}', 'VendorController@destroy');
        Route::get('vendor/{id}', 'VendorController@show');
        Route::post('import-vendors', 'VendorController@importVendor');
        Route::post('vendor-export', 'VendorController@export');
        Route::patch('vendor-restore/{id}', 'VendorController@restoreVendor');

        // contact
        Route::get('contact', 'ContactController@index');
        Route::get('contact/all', 'ContactController@allItems');
        Route::get('contact/use/{id}', 'ContactController@contactUsed');
        Route::post('contact', 'ContactController@store');
        Route::patch('contact/{id}', 'ContactController@update');
        Route::delete('contact/{id}', 'ContactController@destroy');
        Route::get('contact/{id}', 'ContactController@show');
        Route::post('import-contacts', 'ContactController@importContacts');
        Route::post('contact-export', 'ContactController@export');

        // Item Master

        Route::get('items', 'ItemMasterController@getAllItems');
        Route::post('items', 'ItemMasterController@store');
        Route::get('items/all', 'ItemMasterController@allItems');
        Route::get('items/{id}', 'ItemMasterController@show');
        Route::get('items/locations/{id}', 'ItemMasterController@itemLocationsList');
        Route::get('items/matrix/{id}', 'ItemMasterController@itemMatrixList');
        Route::get('items/matrix-item/{id}', 'ItemMasterController@getMatrixItem');
        Route::patch('items/matrix-item/edit/{id}', 'ItemMasterController@matrixItemUpdate');
        Route::get('items/locations/view/{id}', 'ItemMasterController@getItemLocation');
        Route::patch('items/locations/edit/{id}', 'ItemMasterController@itemLocationUpdate');
        Route::get('item/use/{id}', 'ItemMasterController@itemUsed');
        Route::patch('items/{id}', 'ItemMasterController@update');
        Route::delete('items/{id}', 'ItemMasterController@destroy');
        Route::post('items-export', 'ItemMasterController@export');
        Route::post('import-products', 'ItemMasterController@importProducts');

        // Pricebook
        Route::get('pricebook', 'PricebookController@index');
        Route::post('pricebook/add', 'PricebookController@store');
        Route::post('pricebook/add-products/{id}', 'PricebookController@storeProducts');
        Route::get('pricebook/{id}', 'PricebookController@show');
        Route::patch('pricebook/edit/{id}', 'PricebookController@update');
        Route::delete('pricebook/delete/{id}', 'PricebookController@destroy');
        Route::post('pricebook/export', 'PricebookController@export');
        Route::post('pricebook/import', 'PricebookController@import');

        //Sales order
        Route::post('sales-order/add', 'SalesOrderController@store');
        Route::post('sales-orders/ship', 'SalesOrderController@selectedSoOrders');
        Route::get('sales-order-list', 'SalesOrderController@index');
        Route::get('sales-orders/address/{id}/{cust_id}', 'SalesOrderController@address');
        Route::get('sales-orders/shipping', 'SalesOrderController@shippingSOList');
        Route::delete('sales-orders/{id}', 'SalesOrderController@delete');
        Route::get('sales-orders/{id}', 'SalesOrderController@show');
        Route::patch('sales-orders/edit/{id}', 'SalesOrderController@update');
        Route::post('sales-orders/ship-orders', 'SalesOrderController@shippingSOUpdate');

        //invoiced
        Route::get('invoice-list', 'InvoiceController@InvoiceList');

        Route::post('purchase-order/add', 'PurchaseOrderController@store');
        Route::get('purchase-order-list', 'PurchaseOrderController@index');
        Route::get('purchase-orders/receive', 'PurchaseOrderController@ReceivedPOList');
        Route::delete('purchase-orders/{id}', 'PurchaseOrderController@delete');
        Route::get('purchase-orders/{id}', 'PurchaseOrderController@show');
        Route::patch('purchase-orders/edit/{id}', 'PurchaseOrderController@update');
        Route::patch('purchase-order/receive/{id}', 'PurchaseOrderController@receivedPoUpdate');

        //Manufacturers
        Route::get('manufacturer', 'ManufacturerController@index');
        Route::get('manufacturer/use/{id}', 'ManufacturerController@manufacturerUsed');
        Route::post('manufacturer', 'ManufacturerController@store');
        Route::patch('manufacturer/{id}', 'ManufacturerController@update');
        Route::delete('manufacturer/{id}', 'ManufacturerController@destroy');
        Route::get('manufacturer/{id}', 'ManufacturerController@show');
        Route::post('import-manufacturers', 'ManufacturerController@importManufacturer');
        Route::post('manufacturer-export', 'ManufacturerController@export');

        //Stock Location
        Route::get('stock-location', 'StockLocationController@index');
        Route::get('stock-location/use/{id}', 'StockLocationController@locationUsed');
        Route::get('stock-location/show/{id}', 'StockLocationController@show');
        Route::get('stock-location/products/{id}', 'StockLocationController@locationProductsList');
        Route::get('stock-location/products/view/{id}', 'StockLocationController@getItemLocation');
        Route::post('stock-location', 'StockLocationController@store');
        Route::patch('stock-location/edit/{id}', 'StockLocationController@update');
        Route::delete('stock-location/delete/{id}', 'StockLocationController@destroy');
        Route::post('stock-location/import', 'StockLocationController@import');
        Route::post('stock-location/export', 'StockLocationController@export');

        // Inventory History
        Route::get('inventory-history', 'InventoryHistoryController@index');
        Route::post('inventory-history/report-export', 'InventoryHistoryController@export');

        //organization
        Route::get('organization', 'OrganizationController@index');
        Route::post('organization-add', 'OrganizationController@store');
        Route::patch('organization/{id}', 'OrganizationController@update');

        // Carriers
        Route::get('carriers', 'CarriersController@index');
        Route::get('carriers/use/{id}', 'CarriersController@carrierUsed');
        Route::post('carriers/add', 'CarriersController@store');
        Route::get('carriers/{id}', 'CarriersController@show');
        Route::patch('carriers/edit/{id}', 'CarriersController@update');
        Route::delete('carriers/delete/{id}', 'CarriersController@destroy');
        Route::patch('carrier-restore/{id}', 'CarriersController@restoreCarrier');

        // Shipping Methods
        Route::get('shipping-methods', 'ShippingMethodsController@index');
        Route::get('shipping-methods/list', 'ShippingMethodsController@shipMethodsList');
        Route::get('shipping-methods/use/{id}', 'ShippingMethodsController@shippingMethodUsed');
        Route::post('shipping-methods/add', 'ShippingMethodsController@store');
        Route::get('shipping-methods/{id}', 'ShippingMethodsController@show');
        Route::patch('shipping-methods/edit/{id}', 'ShippingMethodsController@update');
        Route::delete('shipping-methods/delete/{id}', 'ShippingMethodsController@destroy');
        Route::patch('shipping-methods-restore/{id}', 'ShippingMethodsController@restoreShippingMethod');

        // Matrix Config
        Route::get('matrix-config', 'MatrixConfigController@index');
        Route::get('matrix-config/use/{id}', 'MatrixConfigController@matrixUsed');
        Route::post('matrix-config/add', 'MatrixConfigController@store');
        Route::get('matrix-config/{id}', 'MatrixConfigController@show');
        Route::patch('matrix-config/edit/{id}', 'MatrixConfigController@update');
        Route::delete('matrix-config/delete/{id}', 'MatrixConfigController@destroy');

        //Settings
        Route::get('settings', 'SettingsController@index');
        Route::get('settings/history', 'SettingsController@history');
        Route::patch('settings/update', 'SettingsController@update');

        // Quotation
        Route::get('quotation/{id}', 'QuotationController@show');
        Route::get('quotation', 'QuotationController@index');
        Route::post('quotation/add', 'QuotationController@store');
        Route::delete('quotation/{id}', 'QuotationController@delete');

    });
    Route::get('invoice-download/{id}', 'InvoiceController@invoicePdf');
});
