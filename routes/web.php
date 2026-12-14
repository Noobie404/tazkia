<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

use PhpOffice\PhpSpreadsheet\Calculation\TextData\Replace;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

include_once('install_r.php');

Route::get('/clear', 'HomeController@clear')->name('clear');
Route::get('/map', 'HomeController@map');
Route::middleware(['setData'])->group(function () {
    Route::get('/', 'HomeController@welcome')->name('home');

    Auth::routes();
    Route::post('login', 'Auth\LoginController@login')->name('login');

    Route::get('/business/register', 'BusinessController@getRegister')->name('business.getRegister');
    Route::post('/business/register', 'BusinessController@postRegister')->name('business.postRegister');
    Route::post('/business/register/check-username', 'BusinessController@postCheckUsername')->name('business.postCheckUsername');
    Route::post('/business/register/check-email', 'BusinessController@postCheckEmail')->name('business.postCheckEmail');

    Route::get('/invoice/{token}', 'SellPosController@showInvoice')
        ->name('show_invoice');
    Route::get('/quote/{token}', 'SellPosController@showInvoice')
        ->name('show_quote');

    Route::get('/pay/{token}', 'SellPosController@invoicePayment')
        ->name('invoice_payment');
    Route::post('/confirm-payment/{id}', 'SellPosController@confirmPayment')
        ->name('confirm_payment');
});

//Routes for authenticated users only
Route::middleware(['setData', 'auth', 'SetSessionData', 'language', 'timezone', 'AdminSidebarMenu', 'CheckUserLogin'])->group(function () {
    Route::get('/home', 'HomeController@index')->name('home');
    Route::get('/home/get-totals', 'HomeController@getTotals');
    Route::get('/home/product-stock-alert', 'HomeController@getProductStockAlert');
    Route::get('/home/purchase-payment-dues', 'HomeController@getPurchasePaymentDues');
    Route::get('/home/sales-payment-dues', 'HomeController@getSalesPaymentDues');
    Route::get('/home/sales-payment-limit-dues', 'HomeController@getSalesPaymentLimitDues');
    Route::post('/attach-medias-to-model', 'HomeController@attachMediasToGivenModel')->name('attach.medias.to.model');
    Route::get('/calendar', 'HomeController@getCalendar')->name('calendar');
    
    Route::post('/test-email', 'BusinessController@testEmailConfiguration');
    Route::post('/test-sms', 'BusinessController@testSmsConfiguration');
    Route::get('/business/settings', 'BusinessController@getBusinessSettings')->name('business.getBusinessSettings');
    Route::post('/business/update', 'BusinessController@postBusinessSettings')->name('business.postBusinessSettings');
    Route::get('/user/profile', 'UserController@getProfile')->name('user.getProfile');
    Route::post('/user/update', 'UserController@updateProfile')->name('user.updateProfile');
    Route::post('/user/update-password', 'UserController@updatePassword')->name('user.updatePassword');

    Route::resource('brands', 'BrandController');
    Route::resource('sizes', 'SizeController');
    Route::resource('packs', 'PackController');
    Route::resource('product-models', 'ProductModelController');
    Route::resource('product-scheme-offer', 'OfferController');
    
    // Route::resource('payment-account', 'PaymentAccountController');

    Route::resource('vat-rates', 'TaxRateController');

    Route::resource('units', 'UnitController');

    Route::get('/get-contact-due/{contact_id}', 'ContactController@getContactDue');
    Route::get('/get-contact-due-transactions/{contact_id}', 'ContactController@getContactDueTransactions');
    Route::get('/contacts/payments/{contact_id}', 'ContactController@getContactPayments');
    Route::get('/contacts/map', 'ContactController@contactMap');
    Route::get('/contacts/update-status/{id}', 'ContactController@updateStatus');
    Route::get('/contacts/stock-report/{supplier_id}', 'ContactController@getSupplierStockReport');
    Route::get('/contacts/ledger', 'ContactController@getLedger');
    Route::get('/contacts/{id}/due-invoices-pdf', 'ContactController@getDueInvoicesPdf');
    Route::post('/contacts/send-ledger', 'ContactController@sendLedger');
    Route::get('/contacts/import', 'ContactController@getImportContacts')->name('contacts.import');
    Route::post('/contacts/import', 'ContactController@postImportContacts');
    Route::post('/contacts/check-contacts-id', 'ContactController@checkContactId');
    Route::get('/contacts/customers', 'ContactController@getCustomers');
    Route::get('/get-area-employee-by-region/{region_id}', 'ContactController@getAreaEmployeeByRegion');
    Route::resource('contacts', 'ContactController');

    Route::get('taxonomies-ajax-index-page', 'TaxonomyController@getTaxonomyIndexPage');
    Route::resource('taxonomies', 'TaxonomyController');

    Route::resource('variation-templates', 'VariationTemplateController');

    Route::get('/products/stock-history/{id}', 'ProductController@productStockHistory');
    Route::get('/delete-media/{media_id}', 'ProductController@deleteMedia');
    Route::post('/products/mass-deactivate', 'ProductController@massDeactivate');
    Route::get('/products/activate/{id}', 'ProductController@activate');
    Route::get('/products/view-product-group-price/{id}', 'ProductController@viewGroupPrice');
    Route::get('/products/add-selling-prices/{id}', 'ProductController@addSellingPrices');
    Route::post('/products/save-selling-prices', 'ProductController@saveSellingPrices');
    Route::post('/products/mass-delete', 'ProductController@massDestroy');
    Route::get('/products/view/{id}', 'ProductController@view');
    Route::get('/products/list', 'ProductController@getProducts');
    Route::get('/products/all-pro-list', 'ProductController@getProducts')->name('searchProduct');
    Route::get('/products/list-no-variation', 'ProductController@getProductsWithoutVariations');
    Route::post('/products/bulk-edit', 'ProductController@bulkEdit');
    Route::post('/products/bulk-update', 'ProductController@bulkUpdate');
    Route::post('/products/bulk-update-location', 'ProductController@updateProductLocation');
    Route::get('/products/get-product-to-edit/{product_id}', 'ProductController@getProductToEdit');
    
    Route::post('/products/get_sub_categories', 'ProductController@getSubCategories');
    Route::get('/products/get_sub_units', 'ProductController@getSubUnits');
    Route::post('/products/product_form_part', 'ProductController@getProductVariationFormPart');
    Route::post('/products/get_product_variation_row', 'ProductController@getProductVariationRow');
    Route::post('/products/get_variation_template', 'ProductController@getVariationTemplate');
    Route::get('/products/get_variation_value_row', 'ProductController@getVariationValueRow');
    Route::post('/products/check_product_sku', 'ProductController@checkProductSku');
    Route::get('/products/quick_add', 'ProductController@quickAdd');
    Route::post('/products/save_quick_product', 'ProductController@saveQuickProduct');
    Route::get('/products/get-combo-product-entry-row', 'ProductController@getComboProductEntryRow');
    Route::post('/products/toggle-woocommerce-sync', 'ProductController@toggleWooCommerceSync');
    
    Route::resource('products', 'ProductController');

    Route::post('/purchases/update-status', 'PurchaseController@updateStatus');
    Route::get('/purchases/get_products', 'PurchaseController@getProducts');
    Route::get('/purchases/get_suppliers', 'PurchaseController@getSuppliers');
    Route::post('/purchases/get_purchase_entry_row', 'PurchaseController@getPurchaseEntryRow');
    Route::post('/purchases/check_ref_number', 'PurchaseController@checkRefNumber');

    Route::resource('purchases', 'PurchaseController')->except(['show']);

    Route::get('/toggle-subscription/{id}', 'SellPosController@toggleRecurringInvoices');
    Route::post('/sells/pos/get-types-of-service-details', 'SellPosController@getTypesOfServiceDetails');
    Route::get('/sells/subscriptions', 'SellPosController@listSubscriptions');
    Route::get('/sells/delete-shipment/{id}', 'SellController@deleteShipment')->name('delete-shipment');
    Route::get('/sells/duplicate/{id}', 'SellController@duplicateSell');
    Route::get('/sells/drafts', 'SellController@getDrafts');
    Route::get('/sells/convert-to-draft/{id}', 'SellPosController@convertToInvoice');
    Route::get('/sells/convert-to-proforma/{id}', 'SellPosController@convertToProforma');
    Route::get('/sells/quotations', 'SellController@getQuotations');
    Route::get('/sells/draft-dt', 'SellController@getDraftDatables');
    Route::get('/sells/recovered', 'SellController@index_recovered');
    Route::get('/sells/picking-sorting', 'SellController@getPickingSorting');
    Route::resource('sells', 'SellController')->except(['show']);

    Route::get('/import-sales', 'ImportSalesController@index');
    Route::post('/import-sales/preview', 'ImportSalesController@preview');
    Route::post('/import-sales', 'ImportSalesController@import');
    Route::get('/revert-sale-import/{batch}', 'ImportSalesController@revertSaleImport');

    Route::get('/sells/pos/get_product_row/{variation_id}/{location_id}', 'SellPosController@getProductRow');
    Route::post('/sells/check-offer-for-product', 'SellPosController@postCheckProductOffer');
    Route::post('/sells/pos/get_payment_row', 'SellPosController@getPaymentRow');
    Route::post('/sells/pos/get-reward-details', 'SellPosController@getRewardDetails');
    Route::get('/sells/pos/get-recent-transactions', 'SellPosController@getRecentTransactions');
    Route::get('/sells/pos/get-product-suggestion', 'SellPosController@getProductSuggestion');
    Route::get('/sells/pos/get-featured-products/{location_id}', 'SellPosController@getFeaturedProducts');
    Route::delete('/sells/update-shipment/{id}', 'SellPosController@updateShipment');
    Route::put('/pos/update/{id}', 'SellPosController@update')->name('sell.update');
    Route::resource('pos', 'SellPosController');

    Route::resource('roles', 'RoleController');

    Route::resource('users', 'ManageUserController');

    Route::resource('group-taxes', 'GroupTaxController');

    Route::get('/barcodes/set_default/{id}', 'BarcodeController@setDefault');
    Route::resource('barcodes', 'BarcodeController');

    //Invoice schemes..
    Route::get('/invoice-schemes/set_default/{id}', 'InvoiceSchemeController@setDefault');
    Route::resource('invoice-schemes', 'InvoiceSchemeController');

    //Print Labels
    Route::get('/labels/show', 'LabelsController@show');
    Route::get('/labels/add-product-row', 'LabelsController@addProductRow');
    Route::get('/labels/preview', 'LabelsController@preview');

    //Reports...
    Route::get('/reports/get-stock-by-sell-price', 'ReportController@getStockBySellingPrice');
    Route::get('/reports/purchase-report', 'ReportController@purchaseReport');
    Route::get('/reports/sale-report', 'ReportController@saleReport');
    Route::get('/reports/service-staff-report', 'ReportController@getServiceStaffReport');
    Route::get('/reports/service-staff-line-orders', 'ReportController@serviceStaffLineOrders');
    Route::get('/reports/table-report', 'ReportController@getTableReport');
    Route::get('/reports/profit-loss', 'ReportController@getProfitLoss');
    Route::get('/reports/get-opening-stock', 'ReportController@getOpeningStock');
    Route::get('/reports/purchase-sell', 'ReportController@getPurchaseSell');
    Route::get('/reports/customer-supplier', 'ReportController@getCustomerSuppliers');
    Route::get('/reports/stock-report', 'ReportController@getStockReport');
    Route::get('/reports/estimated-stock-report', 'ReportController@getEstimatedStockReport');
    Route::get('/reports/stock-details', 'ReportController@getStockDetails');
    Route::get('/reports/tax-report', 'ReportController@getTaxReport');
    Route::get('/reports/tax-details', 'ReportController@getTaxDetails');
    Route::get('/reports/trending-products', 'ReportController@getTrendingProducts');
    Route::get('/reports/expense-report', 'ReportController@getExpenseReport');
    Route::get('/reports/expense-details-report', 'ReportController@getExpenseDetailsReport');
    Route::get('/reports/recovered-expenses-report', 'ReportController@getRecoveredExpenseReport');
    Route::get('/reports/stock-adjustment-report', 'ReportController@getStockAdjustmentReport');
    Route::get('/reports/register-report', 'ReportController@getRegisterReport');
    Route::get('/reports/sales-representative-report', 'ReportController@getSalesRepresentativeReport');
    Route::get('/reports/sales-representative-total-expense', 'ReportController@getSalesRepresentativeTotalExpense');
    Route::get('/reports/sales-representative-total-sell', 'ReportController@getSalesRepresentativeTotalSell');
    Route::get('/reports/sales-representative-total-commission', 'ReportController@getSalesRepresentativeTotalCommission');
    Route::get('/reports/stock-expiry', 'ReportController@getStockExpiryReport');
    Route::get('/reports/stock-expiry-edit-modal/{purchase_line_id}', 'ReportController@getStockExpiryReportEditModal');
    Route::post('/reports/stock-expiry-update', 'ReportController@updateStockExpiryReport')->name('updateStockExpiryReport');
    Route::get('/reports/customer-group', 'ReportController@getCustomerGroup');
    Route::get('/reports/product-purchase-report', 'ReportController@getproductPurchaseReport');
    Route::get('/reports/product-sell-grouped-by', 'ReportController@productSellReportBy');
    Route::get('/reports/product-sell-report', 'ReportController@getproductSellReport');
    Route::get('/reports/product-return-report', 'ReportController@getproductReturnReport');
    Route::get('/reports/product-sell-report-with-purchase', 'ReportController@getproductSellReportWithPurchase');
    Route::get('/reports/product-sell-grouped-report', 'ReportController@getproductSellGroupedReport');
    Route::get('/reports/lot-report', 'ReportController@getLotReport');
    Route::get('/reports/purchase-payment-report', 'ReportController@purchasePaymentReport');
    Route::get('/reports/sell-payment-report', 'ReportController@sellPaymentReport');
    Route::get('/reports/sell-payment-report-detailed', 'ReportController@sellPaymentReportDetailed');
    Route::get('/reports/product-stock-details', 'ReportController@productStockDetails');
    Route::get('/reports/adjust-product-stock', 'ReportController@adjustProductStock');
    Route::get('/reports/get-profit/{by?}', 'ReportController@getProfit');
    Route::get('/reports/items-report', 'ReportController@itemsReport');
    Route::get('/reports/get-stock-value', 'ReportController@getStockValue');
    Route::get('/reports/credit-report', 'ReportController@creditReport');
    
    Route::get('business-location/activate-deactivate/{location_id}', 'BusinessLocationController@activateDeactivateLocation');

    //Business Location Settings...
    Route::prefix('business-location/{location_id}')->name('location.')->group(function () {
        Route::get('settings', 'LocationSettingsController@index')->name('settings');
        Route::post('settings', 'LocationSettingsController@updateSettings')->name('settings_update');
    });

    //Business Locations...
    Route::post('business-location/check-location-id', 'BusinessLocationController@checkLocationId');
    Route::get('working-days', 'BusinessLocationController@getWorkingDays');
    Route::post('working-days/update', 'BusinessLocationController@updateWorkingDays');
    Route::resource('business-location', 'BusinessLocationController');

    //Invoice layouts..
    Route::resource('invoice-layouts', 'InvoiceLayoutController');

    //Expense Categories...
    Route::resource('expense-categories', 'ExpenseCategoryController');

    //Expense Sub Categories...
    Route::resource('expense-sub-categories', 'ExpenseSubCategoryController');

    //Expenses...
    Route::resource('expenses', 'ExpenseController');
    Route::get('get_expense_sub_category', 'ExpenseController@getSubcategories');

    Route::get('get-user-list-with-type/{type}', 'ExpenseController@get_user_list_with_type');

    //Transaction payments...
    // Route::get('/payments/opening-balance/{contact_id}', 'TransactionPaymentController@getOpeningBalancePayments');
    Route::get('/payments/show-child-payments/{payment_id}', 'TransactionPaymentController@showChildPayments');
    Route::get('/payments/view-payment/{payment_id}', 'TransactionPaymentController@viewPayment');
    Route::get('/payments/add_payment/{transaction_id}', 'TransactionPaymentController@addPayment');
    Route::get('/payments/pay-contact-due/{contact_id}', 'TransactionPaymentController@getPayContactDue');
    Route::post('/payments/pay-contact-due', 'TransactionPaymentController@postPayContactDue');
    Route::get('/payment-list', 'TransactionPaymentController@sellPaymentList');
    Route::get('/employee-payment-view/{id}', 'TransactionPaymentController@employeePaymentView');
    Route::put('/employee-payment-update/{id}', 'TransactionPaymentController@employeePaymentUpdate');
    Route::delete('/employee-payment-delete/{id}', 'TransactionPaymentController@employeePaymentDestroy');
    Route::resource('payments', 'TransactionPaymentController');

    Route::get('/payments/pay-employee-due/{employee_id}', 'TransactionPaymentController@getPayEmployeePay');
    Route::post('/payments/pay-employee-due', 'TransactionPaymentController@postPayEmployeePay');
    //Printers...
    Route::resource('printers', 'PrinterController');

    Route::get('/stock-adjustments/remove-expired-stock/{purchase_line_id}', 'StockAdjustmentController@removeExpiredStock');
    Route::post('/stock-adjustments/get_product_row', 'StockAdjustmentController@getProductRow');
    Route::resource('stock-adjustments', 'StockAdjustmentController');

    Route::get('/cash-register/register-details', 'CashRegisterController@getRegisterDetails');
    Route::get('/cash-register/close-register/{id?}', 'CashRegisterController@getCloseRegister');
    Route::post('/cash-register/close-register', 'CashRegisterController@postCloseRegister');
    Route::resource('cash-register', 'CashRegisterController');

    //Import products
    Route::get('/import-products', 'ImportProductsController@index');
    Route::post('/import-products/store', 'ImportProductsController@store');

    //Sales Commission Agent
    Route::resource('sales-commission-agents', 'SalesCommissionAgentController');

    //Vehicle Management
    Route::resource('vehicle-management', 'VehicleController');
    Route::post('/vehicles/check-number-plate', 'VehicleController@checkNumberPlate');
    Route::get('vehicle/activate-deactivate/{vehicle_id}', 'VehicleController@activateDeactivateVehicle');

    //Shipment Charge Management
    Route::resource('shipment-charge-management', 'ShipmentChargeController');
    Route::get('shipment-charge/activate-deactivate/{shipment_charge_id}', 'ShipmentChargeController@activateDeactivateShipmentCharge');
    Route::get('shipment-charge/get-charge-for-distance/{distance}', 'ShipmentChargeController@getChargeforDistance')->name('get-shipment-charge');
    Route::get('get-shipment-schedule/{total_qty}/{shipment_count}/{vehicle_id}/{old_qty?}/{assigned_qty_sum?}', 'ShipmentChargeController@shipmentSchedule')->name('get-shipment-schedule');
    Route::get('get-partial-shipment-schedule/{qty}/{date}/{vehicle_id}', 'ShipmentChargeController@partialShipmentSchedule');
    Route::get('get-schedule-by-type/{type}/{total_qty}/{shipment_qty}', 'ShipmentChargeController@vehiclesbyType');
    Route::get('get-schedule-by-vehicle/{total_qty}/{shipment_qty}/{vehicle_id}', 'ShipmentChargeController@shipmentSchedule');
    Route::get('get-distances-by-vehicle/{vehicle_id}', 'ShipmentChargeController@distancebyVehicle');

    // route for edit page
    Route::post('edit-schedule-by-type', 'ShipmentChargeController@postVehiclesbyType');
    Route::post('edit-schedule-by-vehicle', 'ShipmentChargeController@editShipmentSchedule');
    
    //Office Inventory Management
    Route::get('office-inventory', 'InventoryController@index');


    //Driver Management
    Route::resource('drivers-list', 'DriverController');
    Route::post('/drivers-list/{id}', 'DriverController@update');

    //Designation Management
    Route::resource('designation', 'DesignationController');
    Route::post('designation/{id}', 'DesignationController@update');

    //Region Management
    Route::resource('region', 'RegionController');
    Route::post('region/{id}', 'RegionController@update');

    //Deposite Bank Management
    Route::resource('deposite-bank', 'DepositeBankController');
    Route::post('deposite-bank/{id}', 'DepositeBankController@update');

    //Territory Management
    Route::resource('territory', 'TerritoryController');
    Route::post('territory/{id}', 'TerritoryController@update');

    //Area Management
    Route::resource('area', 'AreaController');
    Route::post('area/{id}', 'AreaController@update');

    //Employee Management
    Route::resource('employee-list', 'EmployeeController');
    Route::post('/employee-list/{id}', 'EmployeeController@update');
    Route::get('/employee-payments-list', 'EmployeeController@getPaymentList');
    Route::get('employee-target-report', 'EmployeeController@getTarget');
    Route::post('post-target-report', 'EmployeeController@postReport');
    Route::get('add-target', 'EmployeeController@addTarget');
    Route::post('store-target', 'EmployeeController@storeTarget');
    Route::get('edit-target/{id}', 'EmployeeController@editTarget');
    Route::post('update-target/{id}', 'EmployeeController@updateTarget');


    
    //Fuel Management
    Route::resource('fuel-info', 'FuelController');
    Route::post('/fuel-info/{id}', 'FuelController@update');
    
    //Assign product Management
    Route::resource('assigned-products', 'AssignProductController');
    Route::post('/assigned-products/{id}', 'AssignProductController@update');
    
    //Requisition Management
    Route::resource('requisitions-management', 'RequisitionController');
    Route::get('my-requisitions', 'RequisitionController@myRequisitions')->name('my-requisitions');
    Route::get('store-stock-reduce', 'RequisitionController@createStoreStockReduce');
    Route::post('post-store-stock-reduce', 'RequisitionController@postStoreStockReduce');
    Route::get('approved-requisitions', 'RequisitionController@approvedRequisitions');
    Route::post('/requisitions-management/{id}', 'RequisitionController@update');
    Route::get('requisition/activate-deactivate/{id}', 'RequisitionController@activateDeactivateRequisition');
    Route::get('requisition/update-noti-view/{id}/{requisition_id}', 'RequisitionController@updateNotiViewRequisition')->name('update-noti-view');
    Route::get('requisition/receive/info/{id}', 'RequisitionController@getReceiveRequisition');
    Route::post('requisition/receive/{id}', 'RequisitionController@postReceiveRequisition')->name('receive-requisition');
    
    //Requisition Management
    Route::get('/production-rate-management/update-rate/{value}/{type}', 'ProductionRateController@updateRate');
    Route::get('/production-rate-management/update-actual-production/{id}/{value}', 'ProductionRateController@updateActualProduction');
    Route::post('production-rate-management/store-stock', 'ProductionRateController@storeStock')->name('storeStock');
    Route::resource('production-rate-management', 'ProductionRateController');
    
    //Attendance Management
    Route::resource('attendance-management', 'AttendanceController');
    Route::post('get-punch-data', 'AttendanceController@getPunchData');
    Route::post('update-leave', 'AttendanceController@updateLeave');
    Route::post('time/set', 'AttendanceController@postTimeSet');
    Route::get('get-attendance-report', 'AttendanceController@getReport');
    Route::post('post-attendance-report', 'AttendanceController@postReport');
    Route::get('get-attendance-statement', 'AttendanceController@getStatement');
    Route::post('post-attendance-statement', 'AttendanceController@postStatement');
    Route::get('holidays', 'AttendanceController@getHolidays');
    Route::get('create-holiday', 'AttendanceController@createHoliday');
    Route::get('edit-holiday/{id}', 'AttendanceController@editHoliday');
    Route::delete('delete-holiday/{id}', 'AttendanceController@deleteHoliday');
    Route::post('holiday-store', 'AttendanceController@storeHoliday');
    Route::post('holiday-update/{id}', 'AttendanceController@updateHoliday');
    Route::get('leave-category', 'AttendanceController@getLeaveCategory');
    Route::get('create-leave-category', 'AttendanceController@createLeaveCategory');
    Route::post('leave-category-store', 'AttendanceController@storeLeaveCategory');
    Route::get('edit-leave-category/{id}', 'AttendanceController@editLeaveCategory');
    Route::post('leave-category-update/{id}', 'AttendanceController@updateLeaveCategory');
    Route::delete('delete-leave-category/{id}', 'AttendanceController@deleteLeaveCategory');
    
    //Production Per Day Management
    Route::resource('production-per-day', 'ProductionPerDayController');
    
    
    //Vehicle Parts Cost Management
    Route::resource('vehicle-parts-info', 'VehiclePartsController');
    Route::post('/vehicle-parts-info/{id}', 'VehiclePartsController@update');
    
    //Stock Transfer
    Route::get('stock-transfers/print/{id}', 'StockTransferController@printInvoice');
    Route::post('stock-transfers/update-status/{id}', 'StockTransferController@updateStatus');
    Route::resource('stock-transfers', 'StockTransferController');
    
    Route::get('/opening-stock/add/{product_id}', 'OpeningStockController@add');
    Route::post('/opening-stock/save', 'OpeningStockController@save');

    //Customer Groups
    Route::resource('customer-group', 'CustomerGroupController');

    //Import opening stock
    Route::get('/import-opening-stock', 'ImportOpeningStockController@index');
    Route::post('/import-opening-stock/store', 'ImportOpeningStockController@store');

    //Import collection
    Route::get('/import-collection', 'ImportCollectionController@index');
    Route::post('/import-collection/store', 'ImportCollectionController@store');

    //Sell Replace
    Route::resource('sell-replace', 'SellReplaceController');
    Route::get('sell-replace/get-product-row', 'SellReplaceController@getProductRow');
    Route::get('/sell-replace/print/{id}', 'SellReplaceController@printInvoice');
    Route::get('/sell-replace/add/{id}', 'SellReplaceController@add');

    //Defective Product
    Route::resource('defective-product', 'DefectiveController');

    //Sell return
    Route::resource('sell-return', 'SellReturnController');
    Route::get('sell-return/get-product-row', 'SellReturnController@getProductRow');
    Route::get('/sell-return/print/{id}', 'SellReturnController@printInvoice');
    Route::get('/sell-return/add/{id}', 'SellReturnController@add');
    
    //Backup
    Route::get('backup/download/{file_name}', 'BackUpController@download');
    Route::get('backup/delete/{file_name}', 'BackUpController@delete');
    Route::resource('backup', 'BackUpController', ['only' => [
        'index', 'create', 'store'
    ]]);

    Route::get('selling-price-group/activate-deactivate/{id}', 'SellingPriceGroupController@activateDeactivate');
    Route::get('export-selling-price-group', 'SellingPriceGroupController@export');
    Route::post('import-selling-price-group', 'SellingPriceGroupController@import');

    Route::resource('selling-price-group', 'SellingPriceGroupController');

    Route::resource('notification-templates', 'NotificationTemplateController')->only(['index', 'store']);
    Route::get('notification/get-template/{transaction_id}/{template_for}', 'NotificationController@getTemplate');
    Route::post('notification/send', 'NotificationController@send');

    Route::post('/purchase-return/update', 'CombinedPurchaseReturnController@update');
    Route::get('/purchase-return/edit/{id}', 'CombinedPurchaseReturnController@edit');
    Route::post('/purchase-return/save', 'CombinedPurchaseReturnController@save');
    Route::post('/purchase-return/get_product_row', 'CombinedPurchaseReturnController@getProductRow');
    Route::get('/purchase-return/create', 'CombinedPurchaseReturnController@create');
    Route::get('/purchase-return/add/{id}', 'PurchaseReturnController@add');
    Route::resource('/purchase-return', 'PurchaseReturnController', ['except' => ['create']]);

    Route::get('/discount/activate/{id}', 'DiscountController@activate');
    Route::post('/discount/mass-deactivate', 'DiscountController@massDeactivate');
    Route::resource('discount', 'DiscountController');

    Route::group(['prefix' => 'account'], function () {
        Route::resource('/account', 'AccountController');
        Route::get('/fund-transfer/{id}', 'AccountController@getFundTransfer');
        Route::post('/fund-transfer', 'AccountController@postFundTransfer');
        Route::get('/deposit/{id}', 'AccountController@getDeposit');
        Route::post('/deposit', 'AccountController@postDeposit');
        Route::get('/close/{id}', 'AccountController@close');
        Route::get('/activate/{id}', 'AccountController@activate');
        Route::get('/delete-account-transaction/{id}', 'AccountController@destroyAccountTransaction');
        Route::get('/edit-account-transaction/{id}', 'AccountController@editAccountTransaction');
        Route::post('/update-account-transaction/{id}', 'AccountController@updateAccountTransaction');
        Route::get('/get-account-balance/{id}', 'AccountController@getAccountBalance');
        Route::get('/balance-sheet', 'AccountReportsController@balanceSheet');
        Route::get('/trial-balance', 'AccountReportsController@trialBalance');
        Route::get('/payment-account-report', 'AccountReportsController@paymentAccountReport');
        Route::get('/link-account/{id}', 'AccountReportsController@getLinkAccount');
        Route::post('/link-account', 'AccountReportsController@postLinkAccount');
        Route::get('/cash-flow', 'AccountController@cashFlow');
    });

    Route::resource('account-types', 'AccountTypeController');

    //Restaurant module
    Route::group(['prefix' => 'modules'], function () {
        Route::resource('tables', 'Restaurant\TableController');
        Route::resource('modifiers', 'Restaurant\ModifierSetsController');

        //Map modifier to products
        Route::get('/product-modifiers/{id}/edit', 'Restaurant\ProductModifierSetController@edit');
        Route::post('/product-modifiers/{id}/update', 'Restaurant\ProductModifierSetController@update');
        Route::get('/product-modifiers/product-row/{product_id}', 'Restaurant\ProductModifierSetController@product_row');

        Route::get('/add-selected-modifiers', 'Restaurant\ProductModifierSetController@add_selected_modifiers');

        Route::get('/kitchen', 'Restaurant\KitchenController@index');
        Route::get('/kitchen/mark-as-cooked/{id}', 'Restaurant\KitchenController@markAsCooked');
        Route::post('/refresh-orders-list', 'Restaurant\KitchenController@refreshOrdersList');
        Route::post('/refresh-line-orders-list', 'Restaurant\KitchenController@refreshLineOrdersList');

        Route::get('/orders', 'Restaurant\OrderController@index');
        Route::get('/orders/mark-as-served/{id}', 'Restaurant\OrderController@markAsServed');
        Route::get('/data/get-pos-details', 'Restaurant\DataController@getPosDetails');
        Route::get('/orders/mark-line-order-as-served/{id}', 'Restaurant\OrderController@markLineOrderAsServed');
        Route::get('/print-line-order', 'Restaurant\OrderController@printLineOrder');
    });

    Route::get('bookings/get-todays-bookings', 'Restaurant\BookingController@getTodaysBookings');
    Route::resource('bookings', 'Restaurant\BookingController');
    
    Route::resource('types-of-service', 'TypesOfServiceController');
    Route::get('sells/edit-shipping/{id}', 'SellController@editShipping');
    Route::put('sells/update-shipping/{id}', 'SellController@updateShipping');
    Route::put('sells/update-single-shipping/{id}', 'SellController@updateSingleShipping');
    Route::get('shipments', 'SellController@shipments');
    Route::get('edit-single-shipment/{id}', 'SellController@editShipment');
    Route::get('all-shipment-vehicle', 'SellController@all_shipment_vehicles');
    Route::get('show-vehicle-schedule', 'SellController@show_vehicle_schedule');

    Route::post('upload-module', 'Install\ModulesController@uploadModule');
    Route::resource('manage-modules', 'Install\ModulesController')
        ->only(['index', 'destroy', 'update']);
    Route::resource('warranties', 'WarrantyController');

    Route::resource('dashboard-configurator', 'DashboardConfiguratorController')
    ->only(['edit', 'update']);

    Route::get('view-media/{model_id}', 'SellController@viewMedia');

    //common controller for document & note
    Route::get('get-document-note-page', 'DocumentAndNoteController@getDocAndNoteIndexPage');
    Route::post('post-document-upload', 'DocumentAndNoteController@postMedia');
    Route::resource('note-documents', 'DocumentAndNoteController');
    Route::resource('purchase-order', 'PurchaseOrderController');
    Route::get('get-purchase-orders/{contact_id}', 'PurchaseOrderController@getPurchaseOrders');
    Route::get('get-purchase-order-lines/{purchase_order_id}', 'PurchaseController@getPurchaseOrderLines');
    Route::get('edit-purchase-orders/{id}/status', 'PurchaseOrderController@getEditPurchaseOrderStatus');
    Route::put('update-purchase-orders/{id}/status', 'PurchaseOrderController@postEditPurchaseOrderStatus');
    Route::resource('sales-order', 'SalesOrderController')->only(['index']);
    Route::get('get-sales-orders/{customer_id}', 'SalesOrderController@getSalesOrders');
    Route::get('get-sales-order-lines', 'SellPosController@getSalesOrderLines');
    Route::get('edit-sales-orders/{id}/status', 'SalesOrderController@getEditSalesOrderStatus');
    Route::put('update-sales-orders/{id}/status', 'SalesOrderController@postEditSalesOrderStatus');
    Route::get('reports/activity-log', 'ReportController@activityLog');
});


Route::middleware(['EcomApi'])->prefix('api/ecom')->group(function () {
    Route::get('products/{id?}', 'ProductController@getProductsApi');
    // Route::get('categories', 'CategoryController@getCategoriesApi');
    Route::get('brands', 'BrandController@getBrandsApi');
    Route::post('customers', 'ContactController@postCustomersApi');
    Route::get('settings', 'BusinessController@getEcomSettings');
    Route::get('variations', 'ProductController@getVariationsApi');
    Route::post('orders', 'SellPosController@placeOrdersApi');
});

//common route
Route::middleware(['auth'])->group(function () {
    Route::get('/logout', 'Auth\LoginController@logout')->name('logout');
});

Route::middleware(['setData', 'auth', 'SetSessionData', 'language', 'timezone'])->group(function () {
    Route::get('/load-more-notifications', 'HomeController@loadMoreNotifications');
    Route::get('/get-total-unread', 'HomeController@getTotalUnreadNotifications');
    Route::get('/delete-notification/{id}', 'HomeController@deleteNotification')->name('delete-notification');
    Route::get('/delete-all-notification', 'HomeController@deleteAllNotification')->name('delete-all-notification');
    Route::get('/mark-all-notification', 'HomeController@markAllNotification')->name('mark-all-notification');
    Route::get('/purchases/print/{id}', 'PurchaseController@printInvoice');
    Route::get('/purchases/{id}', 'PurchaseController@show');
    Route::get('/download-purchase-order/{id}/pdf', 'PurchaseOrderController@downloadPdf')->name('purchaseOrder.downloadPdf');
    Route::get('/sells/{id}', 'SellController@show');
    Route::get('/sells/{transaction_id}/print', 'SellPosController@printInvoice')->name('sell.printInvoice');
    Route::get('/download-sells/{transaction_id}/pdf', 'SellPosController@downloadPdf')->name('sell.downloadPdf');
    Route::get('/download-quotation/{id}/pdf', 'SellPosController@downloadQuotationPdf')
        ->name('quotation.downloadPdf');
    Route::get('/download-packing-list/{id}/pdf', 'SellPosController@downloadPackingListPdf')
        ->name('packing.downloadPdf');
    Route::get('/sells/invoice-url/{id}', 'SellPosController@showInvoiceUrl');
    Route::get('/show-notification/{id}', 'HomeController@showNotification');
});