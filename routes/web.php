<?php

use App\Mail\UserNotification;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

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

Route::get('/', function () {
	if (Auth::check()) {
        return redirect('/home');
    }
    return view('auth/login');
});

Route::get('/home', 'App\Http\Controllers\HomeController@index')->name('home')->middleware('auth');

Auth::routes();

Route::group(['middleware' => 'auth'], function () {
	Route::get('icons', ['as' => 'pages.icons', 'uses' => 'App\Http\Controllers\PageController@icons']);
	Route::get('maps', ['as' => 'pages.maps', 'uses' => 'App\Http\Controllers\PageController@maps']);
	Route::get('notifications', ['as' => 'pages.notifications', 'uses' => 'App\Http\Controllers\PageController@notifications']);
	Route::get('rtl', ['as' => 'pages.rtl', 'uses' => 'App\Http\Controllers\PageController@rtl']);
	Route::get('tables', ['as' => 'pages.tables', 'uses' => 'App\Http\Controllers\PageController@tables']);
	Route::get('typography', ['as' => 'pages.typography', 'uses' => 'App\Http\Controllers\PageController@typography']);
	Route::get('upgrade', ['as' => 'pages.upgrade', 'uses' => 'App\Http\Controllers\PageController@upgrade']);
});

Route::group(['middleware' => 'auth'], function () {
	//Route::resource('user', 'App\Http\Controllers\UserController', ['except' => ['show']]);
	Route::get('profile', ['as' => 'profile.edit', 'uses' => 'App\Http\Controllers\ProfileController@edit']);
	Route::put('profile', ['as' => 'profile.update', 'uses' => 'App\Http\Controllers\ProfileController@update']);
	Route::put('profile/password', ['as' => 'profile.password', 'uses' => 'App\Http\Controllers\ProfileController@password']);
});

Route::group(['middleware' => 'auth'], function () {

	Route::prefix('registration')->group(function () {

		Route::prefix('entities')->group(function () {
			/* Start Agencies Routes */
			Route::get('agencies', ['as' => 'agencies', 'uses' => 'App\Http\Controllers\AgencyController@manage']);
			Route::get('agencies/add', 'App\Http\Controllers\AgencyController@add')->name('agencies.add');
			Route::get('agencies/edit/{id?}', ['as' => 'agencies.edit', 'uses' => 'App\Http\Controllers\AgencyController@edit']);
			Route::post('agencies/store', 'App\Http\Controllers\AgencyController@store')->name('agencies.store');
			Route::put('agencies/update-status/{id}', 'App\Http\Controllers\AgencyController@update_status')->name('agencies.update.status');
			Route::put('agencies/update/{id}', 'App\Http\Controllers\AgencyController@update')->name('agencies.update');
			Route::get('agencies/remove/{id?}', 'App\Http\Controllers\AgencyController@remove')->name('agencies.remove');
			Route::post('agencies/restore', 'App\Http\Controllers\AgencyController@restore')->name('agencies.restore');
			Route::get('agencies/all-active', 'App\Http\Controllers\AgencyController@all_active')->name('agencies.all.active');
			Route::get('agencies/inactive', 'App\Http\Controllers\AgencyController@inactive')->name('agencies.manage.inactive');
			Route::get('agencies/all-inactive', 'App\Http\Controllers\AgencyController@all_inactive')->name('agencies.all.inactive');
			Route::post('agencies/import', 'App\Http\Controllers\AgencyController@import')->name('agencies.import');
			/*End Agencies Routes */

			/* Start Suppliers Routes */
			Route::get('suppliers', ['as' => 'suppliers', 'uses' => 'App\Http\Controllers\SupplierController@manage']);
			Route::get('suppliers/add', 'App\Http\Controllers\SupplierController@add')->name('suppliers.add');
			Route::get('suppliers/edit/{id?}', ['as' => 'suppliers.edit', 'uses' => 'App\Http\Controllers\SupplierController@edit']);
			Route::post('suppliers/store', 'App\Http\Controllers\SupplierController@store')->name('suppliers.store');
			Route::put('suppliers/update-status/{id}', 'App\Http\Controllers\SupplierController@update_status')->name('suppliers.update.status');
			Route::put('suppliers/update/{id}', 'App\Http\Controllers\SupplierController@update')->name('suppliers.update');
			Route::get('suppliers/remove/{id?}', 'App\Http\Controllers\SupplierController@remove')->name('suppliers.remove');
			Route::post('suppliers/restore', 'App\Http\Controllers\SupplierController@restore')->name('suppliers.restore');
			Route::get('suppliers/all-active', 'App\Http\Controllers\SupplierController@all_active')->name('suppliers.all.active');
			Route::get('suppliers/inactive', 'App\Http\Controllers\SupplierController@inactive')->name('suppliers.manage.inactive');
			Route::get('suppliers/all-inactive', 'App\Http\Controllers\SupplierController@all_inactive')->name('suppliers.all.inactive');
			Route::post('suppliers/import', 'App\Http\Controllers\SupplierController@import')->name('suppliers.import');
			/*End Suppliers Routes */
		});

	});

	Route::prefix('systems')->group(function () {

		Route::prefix('programs')->group(function () {
			
			/* Start Milk Feedings Routes */
			Route::get('milk-feedings', ['as' => 'milk-feedings', 'uses' => 'App\Http\Controllers\MilkFeedingController@manage']);
			Route::get('milk-feedings/add/{agency_code?}', 'App\Http\Controllers\MilkFeedingController@add')->name('milk-feedings.add');
			Route::get('milk-feedings/edit/{id?}', ['as' => 'milk-feedings.edit', 'uses' => 'App\Http\Controllers\MilkFeedingController@edit']);
			Route::post('milk-feedings/store', 'App\Http\Controllers\MilkFeedingController@store')->name('milk-feedings.store');
			Route::put('milk-feedings/update-status/{id}', 'App\Http\Controllers\MilkFeedingController@update_status')->name('milk-feedings.update.status');
			Route::put('milk-feedings/update/{id}', 'App\Http\Controllers\MilkFeedingController@update')->name('milk-feedings.update');
			Route::get('milk-feedings/remove/{id?}', 'App\Http\Controllers\MilkFeedingController@remove')->name('milk-feedings.remove');
			Route::post('milk-feedings/restore', 'App\Http\Controllers\MilkFeedingController@restore')->name('milk-feedings.restore');
			Route::get('milk-feedings/all-active', 'App\Http\Controllers\MilkFeedingController@all_active')->name('milk-feedings.all.active');
			Route::get('milk-feedings/inactive', 'App\Http\Controllers\MilkFeedingController@inactive')->name('milk-feedings.manage.inactive');
			Route::get('milk-feedings/all-inactive', 'App\Http\Controllers\MilkFeedingController@all_inactive')->name('milk-feedings.all.inactive');
			Route::post('milk-feedings/import', 'App\Http\Controllers\MilkFeedingController@import')->name('milk-feedings.import');
			Route::get('milk-feedings/reload-province/{id}', 'App\Http\Controllers\MilkFeedingController@reload_province')->name('milk-feedings.province.reload');
			Route::get('milk-feedings/reload-municipality/{id}', 'App\Http\Controllers\MilkFeedingController@reload_municipality')->name('milk-feedings.municipality.reload');
			Route::get('milk-feedings/reload-barangay/{id}', 'App\Http\Controllers\MilkFeedingController@reload_barangay')->name('milk-feedings.barangay.reload');
			/*End Milk Feedings Routes */
			
		});

		Route::prefix('systems-reports')->group(function () {
			/* Start Systems Reports Routes */
			Route::get('systems-reports', ['as' => 'systems-reports', 'uses' => 'App\Http\Controllers\SystemReportController@generator']);
			Route::get('systems-reports/download-report/{report_id?}/{area_id?}', 'App\Http\Controllers\SystemReportController@download_report')->name('reports.download-report');
			Route::get('systems-reports/preview-report/{report_id?}/{area_id?}', 'App\Http\Controllers\SystemReportController@preview_report')->name('reports.preview-report');
			/* End Systems Reports Routes */
		});
		
	});

	Route::prefix('memberships')->group(function () {
		
		Route::prefix('users')->group(function () {
			/* Start Accounts Routes */
			Route::get('accounts', ['as' => 'accounts', 'uses' => 'App\Http\Controllers\UserController@manage']);
			Route::get('accounts/add', 'App\Http\Controllers\UserController@add')->name('users.add');
			Route::get('accounts/edit/{id?}', ['as' => 'accounts.edit', 'uses' => 'App\Http\Controllers\UserController@edit']);
			Route::post('accounts/store', 'App\Http\Controllers\UserController@store')->name('users.store');
			Route::put('accounts/update-status/{id}', 'App\Http\Controllers\UserController@update_status')->name('users.update.status');
			Route::put('accounts/update/{id}', 'App\Http\Controllers\UserController@update')->name('users.update');
			Route::get('accounts/remove/{id?}', 'App\Http\Controllers\UserController@remove')->name('users.remove');
			Route::post('accounts/restore', 'App\Http\Controllers\UserController@restore')->name('users.restore');
			Route::get('accounts/all-active', 'App\Http\Controllers\UserController@all_active')->name('users.all.active');
			Route::get('accounts/inactive', 'App\Http\Controllers\UserController@inactive')->name('users.manage.inactive');
			Route::get('accounts/all-inactive', 'App\Http\Controllers\UserController@all_inactive')->name('users.all.inactive');
			Route::post('accounts/import', 'App\Http\Controllers\UserController@import')->name('users.import');
			Route::get('accounts/reload-province/{id}', 'App\Http\Controllers\UserController@reload_province')->name('accounts.province.reload');
			Route::get('accounts/reload-municipality/{id}', 'App\Http\Controllers\UserController@reload_municipality')->name('accounts.municipality.reload');
			Route::get('accounts/reload-barangay/{id}', 'App\Http\Controllers\UserController@reload_barangay')->name('accounts.barangay.reload');
			Route::get('accounts/user-code/{id}', 'App\Http\Controllers\UserController@get_user_code')->name('accounts.get.user.code');
			/* End Accounts Routes */

			/* Start Roles Routes */
			Route::get('roles', ['as' => 'roles', 'uses' => 'App\Http\Controllers\UserRoleController@manage']);
			Route::get('roles/add', 'App\Http\Controllers\UserRoleController@add')->name('users.roles.add');
			Route::get('roles/edit/{id?}', ['as' => 'roles.edit', 'uses' => 'App\Http\Controllers\UserRoleController@edit']);
			Route::post('roles/store', 'App\Http\Controllers\UserRoleController@store')->name('users.roles.store');
			Route::put('roles/update-status/{id}', 'App\Http\Controllers\UserRoleController@update_status')->name('users.roles.update.status');
			Route::put('roles/update/{id}', 'App\Http\Controllers\UserRoleController@update')->name('users.roles.update');
			Route::get('roles/remove/{id?}', 'App\Http\Controllers\UserRoleController@remove')->name('users.roles.remove');
			Route::post('roles/restore', 'App\Http\Controllers\UserRoleController@restore')->name('users.roles.restore');
			Route::get('roles/all-active', 'App\Http\Controllers\UserRoleController@all_active')->name('users.roles.all.active');
			Route::get('roles/inactive', 'App\Http\Controllers\UserRoleController@inactive')->name('users.roles.manage.inactive');
			Route::get('roles/all-inactive', 'App\Http\Controllers\UserRoleController@all_inactive')->name('users.roles.all.inactive');
			/* End Roles Routes */
		});
	});

	Route::prefix('settings')->group(function () {

		Route::prefix('administrations')->group(function () {

			/* Start Classifications Routes */
			Route::get('classifications', ['as' => 'classifications', 'uses' => 'App\Http\Controllers\ClassificationController@manage']);
			Route::get('classifications/add', 'App\Http\Controllers\ClassificationController@add')->name('classifications.add');
			Route::get('classifications/edit/{id?}', ['as' => 'classifications.edit', 'uses' => 'App\Http\Controllers\ClassificationController@edit']);
			Route::post('classifications/store', 'App\Http\Controllers\ClassificationController@store')->name('classifications.store');
			Route::put('classifications/update-status/{id}', 'App\Http\Controllers\ClassificationController@update_status')->name('classifications.update.status');
			Route::put('classifications/update/{id}', 'App\Http\Controllers\ClassificationController@update')->name('classifications.update');
			Route::get('classifications/remove/{id?}', 'App\Http\Controllers\ClassificationController@remove')->name('classifications.remove');
			Route::post('classifications/restore', 'App\Http\Controllers\ClassificationController@restore')->name('classifications.restore');
			Route::get('classifications/all-active', 'App\Http\Controllers\ClassificationController@all_active')->name('classifications.all.active');
			Route::get('classifications/inactive', 'App\Http\Controllers\ClassificationController@inactive')->name('classifications.manage.inactive');
			Route::get('classifications/all-inactive', 'App\Http\Controllers\ClassificationController@all_inactive')->name('classifications.all.inactive');
			/* End Classifications Routes */
			
			/* Start Production Types Routes */
			Route::get('production-types', ['as' => 'production-types', 'uses' => 'App\Http\Controllers\ProductionTypeController@manage']);
			Route::get('production-types/add', 'App\Http\Controllers\ProductionTypeController@add')->name('production.types.add');
			Route::get('production-types/edit/{id?}', ['as' => 'production-types.edit', 'uses' => 'App\Http\Controllers\ProductionTypeController@edit']);
			Route::post('production-types/store', 'App\Http\Controllers\ProductionTypeController@store')->name('production.types.store');
			Route::put('production-types/update-status/{id}', 'App\Http\Controllers\ProductionTypeController@update_status')->name('production.types.update.status');
			Route::put('production-types/update/{id}', 'App\Http\Controllers\ProductionTypeController@update')->name('production.types.update');
			Route::get('production-types/remove/{id?}', 'App\Http\Controllers\ProductionTypeController@remove')->name('production.types.remove');
			Route::post('production-types/restore', 'App\Http\Controllers\ProductionTypeController@restore')->name('production.types.restore');
			Route::get('production-types/all-active', 'App\Http\Controllers\ProductionTypeController@all_active')->name('production.types.all.active');
			Route::get('production-types/inactive', 'App\Http\Controllers\ProductionTypeController@inactive')->name('production.types.manage.inactive');
			Route::get('production-types/all-inactive', 'App\Http\Controllers\ProductionTypeController@all_inactive')->name('production.types.all.inactive');
			/* End Production Types Routes */

			/* Start Pasteurizer Types Routes */
			Route::get('pasteurizer-types', ['as' => 'pasteurizer-types', 'uses' => 'App\Http\Controllers\PasteurizerTypeController@manage']);
			Route::get('pasteurizer-types/add', 'App\Http\Controllers\PasteurizerTypeController@add')->name('pasteurizer.types.add');
			Route::get('pasteurizer-types/edit/{id?}', ['as' => 'pasteurizer-types.edit', 'uses' => 'App\Http\Controllers\PasteurizerTypeController@edit']);
			Route::post('pasteurizer-types/store', 'App\Http\Controllers\PasteurizerTypeController@store')->name('pasteurizer.types.store');
			Route::put('pasteurizer-types/update-status/{id}', 'App\Http\Controllers\PasteurizerTypeController@update_status')->name('pasteurizer.types.update.status');
			Route::put('pasteurizer-types/update/{id}', 'App\Http\Controllers\PasteurizerTypeController@update')->name('pasteurizer.types.update');
			Route::get('pasteurizer-types/remove/{id?}', 'App\Http\Controllers\PasteurizerTypeController@remove')->name('pasteurizer.types.remove');
			Route::post('pasteurizer-types/restore', 'App\Http\Controllers\PasteurizerTypeController@restore')->name('pasteurizer.types.restore');
			Route::get('pasteurizer-types/all-active', 'App\Http\Controllers\PasteurizerTypeController@all_active')->name('pasteurizer.types.all.active');
			Route::get('pasteurizer-types/inactive', 'App\Http\Controllers\PasteurizerTypeController@inactive')->name('pasteurizer.types.manage.inactive');
			Route::get('pasteurizer-types/all-inactive', 'App\Http\Controllers\PasteurizerTypeController@all_inactive')->name('pasteurizer.types.all.inactive');
			/* End Pasteurizer Types Routes */

			/* Start Unit Types Routes */
			Route::get('unit-types', ['as' => 'unit-types', 'uses' => 'App\Http\Controllers\UnitTypeController@manage']);
			Route::get('unit-types/add', 'App\Http\Controllers\UnitTypeController@add')->name('unit.types.add');
			Route::get('unit-types/edit/{id?}', ['as' => 'unit-types.edit', 'uses' => 'App\Http\Controllers\UnitTypeController@edit']);
			Route::post('unit-types/store', 'App\Http\Controllers\UnitTypeController@store')->name('unit.types.store');
			Route::put('unit-types/update-status/{id}', 'App\Http\Controllers\UnitTypeController@update_status')->name('unit.types.update.status');
			Route::put('unit-types/update/{id}', 'App\Http\Controllers\UnitTypeController@update')->name('unit.types.update');
			Route::get('unit-types/remove/{id?}', 'App\Http\Controllers\UnitTypeController@remove')->name('unit.types.remove');
			Route::post('unit-types/restore', 'App\Http\Controllers\UnitTypeController@restore')->name('unit.types.restore');
			Route::get('unit-types/all-active', 'App\Http\Controllers\UnitTypeController@all_active')->name('unit.types.all.active');
			Route::get('unit-types/inactive', 'App\Http\Controllers\UnitTypeController@inactive')->name('unit.types.manage.inactive');
			Route::get('unit-types/all-inactive', 'App\Http\Controllers\UnitTypeController@all_inactive')->name('unit.types.all.inactive');
			/* End Unit Types Routes */

			/* Start Delivery Vehicles Routes */
			Route::get('delivery-vehicles', ['as' => 'delivery-vehicles', 'uses' => 'App\Http\Controllers\DeliveryVehicleController@manage']);
			Route::get('delivery-vehicles/add', 'App\Http\Controllers\DeliveryVehicleController@add')->name('delivery.vehicles.add');
			Route::get('delivery-vehicles/edit/{id?}', ['as' => 'delivery-vehicles.edit', 'uses' => 'App\Http\Controllers\DeliveryVehicleController@edit']);
			Route::post('delivery-vehicles/store', 'App\Http\Controllers\DeliveryVehicleController@store')->name('delivery.vehicles.store');
			Route::put('delivery-vehicles/update-status/{id}', 'App\Http\Controllers\DeliveryVehicleController@update_status')->name('delivery.vehicles.update.status');
			Route::put('delivery-vehicles/update/{id}', 'App\Http\Controllers\DeliveryVehicleController@update')->name('delivery.vehicles.update');
			Route::get('delivery-vehicles/remove/{id?}', 'App\Http\Controllers\DeliveryVehicleController@remove')->name('delivery.vehicles.remove');
			Route::post('delivery-vehicles/restore', 'App\Http\Controllers\DeliveryVehicleController@restore')->name('delivery.vehicles.restore');
			Route::get('delivery-vehicles/all-active', 'App\Http\Controllers\DeliveryVehicleController@all_active')->name('delivery.vehicles.all.active');
			Route::get('delivery-vehicles/inactive', 'App\Http\Controllers\DeliveryVehicleController@inactive')->name('delivery.vehicles.manage.inactive');
			Route::get('delivery-vehicles/all-inactive', 'App\Http\Controllers\DeliveryVehicleController@all_inactive')->name('delivery.vehicles.all.inactive');
			/* End Delivery Vehicles Routes */

		});
		
	});

	Route::prefix('developers')->group(function () {

		Route::prefix('menus')->group(function () {
			/* Start Headers Routes */
			Route::get('headers', ['as' => 'headers', 'uses' => 'App\Http\Controllers\HeaderController@manage']);
			Route::get('headers/add', 'App\Http\Controllers\HeaderController@add')->name('headers.add');
			Route::get('headers/edit/{id?}', ['as' => 'headers.edit', 'uses' => 'App\Http\Controllers\HeaderController@edit']);
			Route::post('headers/store', 'App\Http\Controllers\HeaderController@store')->name('headers.store');
			Route::put('headers/update-status/{id}', 'App\Http\Controllers\HeaderController@update_status')->name('headers.update.status');
			Route::put('headers/update/{id}', 'App\Http\Controllers\HeaderController@update')->name('headers.update');
			Route::get('headers/remove/{id?}', 'App\Http\Controllers\HeaderController@remove')->name('headers.remove');
			Route::post('headers/restore', 'App\Http\Controllers\HeaderController@restore')->name('headers.restore');
			Route::get('headers/all-active', 'App\Http\Controllers\HeaderController@all_active')->name('headers.all.active');
			Route::get('headers/inactive', 'App\Http\Controllers\HeaderController@inactive')->name('headers.manage.inactive');
			Route::get('headers/all-inactive', 'App\Http\Controllers\HeaderController@all_inactive')->name('headers.all.inactive');
			/* End Headers Routes */

			/* Start Modules Routes */
			Route::get('modules', ['as' => 'modules', 'uses' => 'App\Http\Controllers\ModuleController@manage']);
			Route::get('modules/add', 'App\Http\Controllers\ModuleController@add')->name('modules.add');
			Route::get('modules/edit/{id?}', ['as' => 'modules.edit', 'uses' => 'App\Http\Controllers\ModuleController@edit']);
			Route::post('modules/store', 'App\Http\Controllers\ModuleController@store')->name('modules.store');
			Route::put('modules/update-status/{id}', 'App\Http\Controllers\ModuleController@update_status')->name('modules.update.status');
			Route::put('modules/update/{id}', 'App\Http\Controllers\ModuleController@update')->name('modules.update');
			Route::get('modules/remove/{id?}', 'App\Http\Controllers\ModuleController@remove')->name('modules.remove');
			Route::post('modules/restore', 'App\Http\Controllers\ModuleController@restore')->name('modules.restore');
			Route::get('modules/all-active', 'App\Http\Controllers\ModuleController@all_active')->name('modules.all.active');
			Route::get('modules/inactive', 'App\Http\Controllers\ModuleController@inactive')->name('modules.manage.inactive');
			Route::get('modules/all-inactive', 'App\Http\Controllers\ModuleController@all_inactive')->name('modules.all.inactive');
			/* End Modules Routes */

			/* Start Submodules Routes */
			Route::get('sub-modules', ['as' => 'sub-modules', 'uses' => 'App\Http\Controllers\SubModuleController@manage']);
			Route::get('sub-modules/add', 'App\Http\Controllers\SubModuleController@add')->name('sub-modules.add');
			Route::get('sub-modules/edit/{id?}', ['as' => 'sub-modules.edit', 'uses' => 'App\Http\Controllers\SubModuleController@edit']);
			Route::post('sub-modules/store', 'App\Http\Controllers\SubModuleController@store')->name('sub-modules.store');
			Route::put('sub-modules/update-status/{id}', 'App\Http\Controllers\SubModuleController@update_status')->name('sub-modules.update.status');
			Route::put('sub-modules/update/{id}', 'App\Http\Controllers\SubModuleController@update')->name('sub-modules.update');
			Route::get('sub-modules/remove/{id?}', 'App\Http\Controllers\SubModuleController@remove')->name('sub-modules.remove');
			Route::post('sub-modules/restore', 'App\Http\Controllers\SubModuleController@restore')->name('sub-modules.restore');
			Route::get('sub-modules/all-active', 'App\Http\Controllers\SubModuleController@all_active')->name('sub-modules.all.active');
			Route::get('sub-modules/inactive', 'App\Http\Controllers\SubModuleController@inactive')->name('sub-modules.manage.inactive');
			Route::get('sub-modules/all-inactive', 'App\Http\Controllers\SubModuleController@all_inactive')->name('sub-modules.all.inactive');
			/* End Submodules Routes */
		});

		Route::prefix('audit-logs')->group(function () {
			/* Start System Histories Routes */
			Route::get('system-histories', ['as' => 'system-histories', 'uses' => 'App\Http\Controllers\SystemHistoryController@manage']);
			Route::get('system-histories/add', 'App\Http\Controllers\SystemHistoryController@add')->name('systems.histories.add');
			Route::get('system-histories/edit/{id?}', ['as' => 'system-histories.edit', 'uses' => 'App\Http\Controllers\SystemHistoryController@edit']);
			Route::post('system-histories/store', 'App\Http\Controllers\SystemHistoryController@store')->name('systems.histories.store');
			Route::put('system-histories/update-status/{id}', 'App\Http\Controllers\SystemHistoryController@update_status')->name('systems.histories.update.status');
			Route::put('system-histories/update/{id}', 'App\Http\Controllers\SystemHistoryController@update')->name('systems.histories.update');
			Route::get('system-histories/remove/{id?}', 'App\Http\Controllers\SystemHistoryController@remove')->name('systems.histories.remove');
			Route::post('system-histories/restore', 'App\Http\Controllers\SystemHistoryController@restore')->name('systems.histories.restore');
			Route::get('system-histories/all-active', 'App\Http\Controllers\SystemHistoryController@all_active')->name('systems.histories.all.active');
			Route::get('system-histories/inactive', 'App\Http\Controllers\SystemHistoryController@inactive')->name('systems.histories.manage.inactive');
			Route::get('system-histories/all-inactive', 'App\Http\Controllers\SystemHistoryController@all_inactive')->name('systems.histories.all.inactive');
			/* End System Histories Routes */
		});
	});
});
	