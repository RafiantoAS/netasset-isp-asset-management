<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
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
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use App\Http\Controllers\AssetTypeController;
use App\Http\Controllers\AssetTypeFieldController;


/*
|--------------------------------------------------------------------------
| AUTHENTICATION
|--------------------------------------------------------------------------
*/

/*
|--------------------------------------------------------------------------
| AUTHENTICATION
|--------------------------------------------------------------------------
*/

Route::get('/login', [AuthController::class, 'showLogin'])
    ->middleware(['main.workspace', 'guest'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->middleware(['main.workspace', 'guest', 'throttle:6,1'])
    ->name('login.submit');

// REGISTRATION ROUTES
Route::get('/register', [AuthController::class, 'showRegister'])
    ->middleware(['main.workspace', 'guest'])
    ->name('register');

Route::post('/register', [AuthController::class, 'register'])
    ->middleware(['main.workspace', 'guest', 'throttle:6,1'])
    ->name('register.submit');

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('main.workspace')
    ->name('logout');


/*
|--------------------------------------------------------------------------
| PROTECTED NETASSET ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware(['demo.access', 'auth'])->group(function () {

    Route::get('/', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard.index');


    Route::resource('customers', CustomerController::class);

    Route::resource('locations', LocationController::class);

    Route::resource('providers', ProviderController::class);

    Route::resource('users', UserController::class);

    Route::resource('departments', DepartmentController::class);




    /*
    |--------------------------------------------------------------------------
    | PHYSICAL ASSETS
    |--------------------------------------------------------------------------
    */

    Route::resource('routers', RouterController::class);

    Route::resource('switches', NetworkSwitchController::class);

    Route::resource('servers', ServerController::class);

    Route::resource('olts', OltController::class);

    Route::resource('equipments', EquipmentController::class);

    Route::resource('racks', RackController::class);


    /*
    |--------------------------------------------------------------------------
    | NETWORK RESOURCES
    |--------------------------------------------------------------------------
    */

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


    /*
    |--------------------------------------------------------------------------
    | VIRTUAL RESOURCES
    |--------------------------------------------------------------------------
    */

    Route::resource('vms', VmController::class);

    Route::resource('vpns', VpnController::class);

    Route::resource('certificates', CertificateController::class);

    Route::resource('licenses', LicenseController::class);


    /*
    |--------------------------------------------------------------------------
    | NETWORK TOPOLOGY
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/network-topology',
        [NetworkTopologyController::class, 'index']
    )->name('network-topology.index');


    /*
    |--------------------------------------------------------------------------
    | LIFECYCLE
    |--------------------------------------------------------------------------
    */

    Route::resource('lifecycle', LifecycleController::class)
        ->only([
            'index',
            'store',
            'update',
            'destroy',
        ]);

        Route::get('/asset-type-fields', [AssetTypeFieldController::class, 'index'])
    ->name('asset-type-fields.index');

Route::post('/asset-type-fields', [AssetTypeFieldController::class, 'store'])
    ->name('asset-type-fields.store');

Route::put('/asset-type-fields/{assetTypeField}', [AssetTypeFieldController::class, 'update'])
    ->name('asset-type-fields.update');

Route::delete('/asset-type-fields/{assetTypeField}', [AssetTypeFieldController::class, 'destroy'])
    ->name('asset-type-fields.destroy');


    /*
    |--------------------------------------------------------------------------
    | SETTINGS
    |--------------------------------------------------------------------------
    */

Route::get('/settings/master-data', [
    SettingsController::class,
    'index',
])->name('settings.master-data');

    Route::get('/settings', [SettingsController::class, 'index'])
    ->name('settings.index');

Route::post('/settings/general', [
    SettingsController::class,
    'updateGeneral',
])->name('settings.general.update');

Route::post('/settings/notifications', [
    SettingsController::class,
    'updateNotifications',
])->name('settings.notifications.update');

Route::get(
    '/settings/system-information',
    [SettingsController::class, 'systemInformation']
)->name('settings.system-information');

// ASSET TYPE MANAGEMENT
Route::get('/asset-types', [AssetTypeController::class, 'index'])
    ->name('asset-types.index');

Route::post('/asset-types', [AssetTypeController::class, 'store'])
    ->name('asset-types.store');

Route::put('/asset-types/{assetType}', [AssetTypeController::class, 'update'])
    ->name('asset-types.update');

Route::delete('/asset-types/{assetType}', [AssetTypeController::class, 'destroy'])
    ->name('asset-types.destroy');


/*
|--------------------------------------------------------------------------
| INTEGRATIONS
|--------------------------------------------------------------------------
*/

Route::get(
    '/settings/integrations/{integration}',
    [SettingsController::class, 'showIntegration']
)->name('settings.integrations.show');

Route::put(
    '/settings/integrations/{integration}',
    [SettingsController::class, 'updateIntegration']
)->name('settings.integrations.update');

Route::post('/settings/asset-configuration', [
    SettingsController::class,
    'updateAssetConfiguration',
])->name('settings.asset-configuration.update');

Route::post('/settings/network-configuration', [
    SettingsController::class,
    'updateNetworkConfiguration',
])->name('settings.network-configuration.update');

Route::post('/settings/location-configuration', [
    SettingsController::class,
    'updateLocationConfiguration',
])->name('settings.location-configuration.update');
    /*
    |--------------------------------------------------------------------------
    | REPORTS
    |--------------------------------------------------------------------------
    */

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

    Route::get(
        '/reports/{report}',
        [ReportsController::class, 'show']
    )->name('reports.show');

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


    /*
    |--------------------------------------------------------------------------
    | SETTINGS
    |--------------------------------------------------------------------------
    */

    Route::get(
    '/settings/audit-retention',
    [SettingsController::class, 'showAuditRetention']
)->name('settings.audit-retention.show');

Route::put(
    '/settings/audit-retention',
    [SettingsController::class, 'updateAuditRetention']
)->name('settings.audit-retention.update');

Route::get(
    '/settings/system-health',
    [SettingsController::class, 'systemHealth']
)->name('settings.system-health');

    /*
    |--------------------------------------------------------------------------
    | STORAGE
    |--------------------------------------------------------------------------
    */

    Route::resource('storage', StorageController::class)
        ->only([
            'index',
            'store',
            'update',
            'destroy',
        ]);

        

});

Route::get('/forgot-password', function () {
    return view('auth.forgot-password');
})->middleware(['main.workspace', 'guest'])->name('password.request');

Route::post('/forgot-password', function (Request $request) {
    $request->validate([
        'email' => ['required', 'email'],
    ]);

    $status = Password::sendResetLink(
        $request->only('email')
    );

    return $status === Password::RESET_LINK_SENT
        ? back()->with(['status' => __($status)])
        : back()->withErrors(['email' => __($status)]);
})->middleware(['main.workspace', 'guest'])->name('password.email');

// =========================================================
// RESET PASSWORD
// =========================================================

Route::get('/reset-password/{token}', function ($token) {
    return view('auth.reset-password', [
        'token' => $token,
    ]);
})->middleware(['main.workspace', 'guest'])->name('password.reset');

// =========================================================
// HANDLE RESET PASSWORD
// =========================================================

Route::post('/reset-password', function (Request $request) {

    $request->validate([
        'token' => ['required'],
        'email' => ['required', 'email'],
        'password' => ['required', 'min:8', 'confirmed'],
    ]);

    $status = Password::reset(
        $request->only(
            'email',
            'password',
            'password_confirmation',
            'token'
        ),

        function ($user, $password) {

            $user->forceFill([
                'password' => \Illuminate\Support\Facades\Hash::make($password),
            ])->save();

            event(new \Illuminate\Auth\Events\PasswordReset($user));
        }
    );

    return $status === Password::PASSWORD_RESET
        ? redirect()
            ->route('login')
            ->with('status', __($status))
        : back()
            ->withErrors([
                'email' => [__($status)],
            ]);

})->middleware(['main.workspace', 'guest'])->name('password.update');



Route::get('/demo', function (Request $request) {

    // Pastikan koneksi awal adalah User Workspace.
    config(['database.default' => 'mysql']);
    DB::setDefaultConnection('mysql');

    // Bersihkan autentikasi workspace sebelumnya.
    Auth::logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    // Pindah ke Demo Workspace.
    $request->session()->put('netasset_demo', true);

    config(['database.default' => 'mysql_demo']);
    DB::setDefaultConnection('mysql_demo');

    $demoUser = User::on('mysql_demo')->firstOrCreate(
        ['email' => 'demo@netasset.local'],
        [
            'employee_id' => 'DEMO-ACCESS',
            'name' => 'Demo Recruiter',
            'department' => 'Demo',
            'role' => 'Administrator',
            'status' => 'active',
            'password' => Hash::make(Str::random(40)),
        ]
    );

    Auth::login($demoUser);

    $request->session()->regenerate();

    return redirect()->route('dashboard');

})->name('demo.access');