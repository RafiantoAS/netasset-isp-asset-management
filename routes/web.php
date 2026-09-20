<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\ProviderController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\RouterController;
use App\Http\Controllers\NetworkSwitchController;
use App\Http\Controllers\ServerController;
use App\Http\Controllers\OltController;
use App\Http\Controllers\EquipmentController;
use App\Http\Controllers\RackController;
use App\Http\Controllers\IpPoolController;
use App\Http\Controllers\IpAddressController;
use App\Http\Controllers\VlanController;
use App\Http\Controllers\AsnController;
use App\Http\Controllers\InterfaceController;
use App\Http\Controllers\VmController;
use App\Http\Controllers\VpnController;
use App\Http\Controllers\CertificateController;
use App\Http\Controllers\LicenseController;
use App\Http\Controllers\NetworkTopologyController;
use App\Http\Controllers\LifecycleController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReportsController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\StorageController;


Route::get('/', [DashboardController::class, 'index'])
    ->name('dashboard');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard.index');

Route::resource('customers', CustomerController::class);

Route::resource('locations', LocationController::class);

Route::resource('providers', ProviderController::class);

Route::resource('users', UserController::class);

Route::resource('departments', DepartmentController::class);

Route::resource('routers', RouterController::class);

Route::resource('switches', NetworkSwitchController::class);

Route::resource('servers', ServerController::class);

Route::resource('olts', OltController::class);

Route::resource('equipments', EquipmentController::class);

Route::resource('racks', RackController::class);

Route::resource('ip-pools', IpPoolController::class);

Route::resource('ip-addresses', IpAddressController::class);

Route::resource('vlans', VlanController::class)->only([
    'index',
    'store',
    'update',
    'destroy',
]);

Route::resource('asns', AsnController::class);

Route::resource('interfaces', InterfaceController::class);

Route::resource('vms', VmController::class);

Route::resource('vpns', VpnController::class);

Route::resource('certificates', CertificateController::class);

Route::resource('licenses', LicenseController::class);

Route::get('/network-topology', [NetworkTopologyController::class, 'index'])
    ->name('network-topology.index');

Route::resource('lifecycle', LifecycleController::class)
    ->only([
        'index',
        'store',
        'update',
        'destroy',
    ]);

Route::get('/settings/master-data', function () {
    return view('settings.master-data.index');
})->name('settings.master-data');

Route::get('/reports', [ReportsController::class, 'index'])
    ->name('reports.index');

Route::get(
    '/reports/{report}/export/excel',
    [ReportsController::class, 'exportExcel']
)->name('reports.export.excel');

Route::get(
    '/reports/{report}/export/pdf',
    [ReportsController::class, 'exportPdf']
)->name('reports.export.pdf');

Route::get('/reports/{report}', [ReportsController::class, 'show'])
    ->name('reports.show');

Route::get(
    '/reports/assets/inventory/export/excel',
    [ReportsController::class, 'exportAssetInventory']
)->name('reports.assets.inventory.export.excel');

Route::get(
    '/reports/assets/inventory/export/pdf',
    [ReportsController::class, 'exportAssetInventoryPdf']
)->name('reports.assets.inventory.export.pdf');

Route::get(
    '/reports/assets/lifecycle/export/excel',
    [ReportsController::class, 'exportAssetLifecycle']
)->name('reports.assets.lifecycle.export.excel');

Route::get(
    '/reports/assets/lifecycle/export/pdf',
    [ReportsController::class, 'exportAssetLifecyclePdf']
)->name('reports.assets.lifecycle.export.pdf');

Route::get(
    '/reports/assets/location/export/excel',
    [ReportsController::class, 'exportAssetsByLocation']
)->name('reports.assets.location.export.excel');

Route::get(
    '/reports/assets/location/export/pdf',
    [ReportsController::class, 'exportAssetsByLocationPdf']
)->name('reports.assets.location.export.pdf');


Route::get('/settings', [SettingsController::class, 'index'])
    ->name('settings.index');

Route::resource('storage', StorageController::class)
    ->only([
        'index',
        'store',
        'update',
        'destroy'
    ]);