<?php

namespace App\Http\Controllers;

use App\Models\AppSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use App\Models\User;
use Illuminate\Support\Facades\Crypt;

class SettingsController extends Controller
{

    /**
     * Ensure the authenticated user has the required Settings permission.
     */
    private function authorizePermission(string $permission): void
    {
        abort_unless(
            auth()->user()?->can($permission),
            403,
            'You do not have permission to perform this action.'
        );
    }
    /**
     * Display the NETASSET General Settings page.
     */

    /**
 * Display the NETASSET Settings page.
 */
public function index()
{
    $this->authorizePermission('settings.view');

    $defaults = [
        'systemName' => 'NETASSET',
        'organizationName' => 'ISP Network',
        'systemDescription' => 'ISP Asset Management System',
        'environment' => 'development',
        'timezone' => 'Asia/Jakarta',
        'dateFormat' => 'DD MMM YYYY',
        'timeFormat' => '24',
        'firstDay' => 'monday',
        'certificateWarning' => '30',
        'licenseWarning' => '30',
        'requireUniqueAssetCode' => '1',
'enableAssetAudit' => '1',
// Network Configuration
'minimumVlan' => '1',
'maximumVlan' => '4094',
// Location Configuration
'allowHierarchicalLocations' => '1',
'requireLocationCode' => '1',
'requireLocationAddress' => '0',
    ];

    $storedSettings = AppSetting::query()
        ->whereIn('key', array_keys($defaults))
        ->pluck('value', 'key')
        ->all();

    $settings = array_merge($defaults, $storedSettings);

    // Access Control statistics
    $userCount = User::count();

    $roleCount = DB::table('roles')->count();

    $permissionCount = DB::table('permissions')->count();

    return view('settings.index', compact(
    'settings',
    'userCount',
    'roleCount',
    'permissionCount'
));
}

/**
 * Update NETASSET General Settings.
 */
public function updateGeneral(Request $request)
{
    $this->authorizePermission('settings.general.edit');

    $validated = $request->validate([
        'settings' => ['required', 'array'],
        'settings.systemName' => ['required', 'string', 'max:255'],
        'settings.organizationName' => ['required', 'string', 'max:255'],
        'settings.systemDescription' => ['nullable', 'string', 'max:1000'],
        'settings.environment' => ['required', Rule::in(['development', 'staging', 'production'])],
        'settings.timezone' => ['required', 'timezone'],
        'settings.dateFormat' => ['required', Rule::in(['DD MMM YYYY', 'YYYY-MM-DD'])],
        'settings.timeFormat' => ['required', Rule::in(['12', '24'])],
        'settings.firstDay' => ['required', Rule::in(['monday', 'sunday'])],
    ]);

    $settings = $validated['settings'];

    DB::transaction(function () use ($settings) {
        foreach ($settings as $key => $value) {
            AppSetting::updateOrCreate(
                ['key' => $key],
                ['value' => (string) ($value ?? '')]
            );
        }
    });

    return response()->json([
        'success' => true,
        'message' => 'General Settings saved successfully.',
        'settings' => $settings,
    ]);
}

/**
 * Update NETASSET Notification Settings.
 */
public function updateNotifications(Request $request)
{
    $this->authorizePermission('settings.notifications.edit');

    $validated = $request->validate([
        'settings' => ['required', 'array'],
        'settings.certificateWarning' => [
            'required',
            'integer',
            Rule::in([7, 30, 60, 90]),
        ],
        'settings.licenseWarning' => [
            'required',
            'integer',
            Rule::in([7, 30, 60, 90]),
        ],
    ]);

    $settings = $validated['settings'];

    DB::transaction(function () use ($settings) {
        foreach ($settings as $key => $value) {
            AppSetting::updateOrCreate(
                ['key' => $key],
                ['value' => (string) $value]
            );
        }
    });

    return response()->json([
        'success' => true,
        'message' => 'Notification Settings saved successfully.',
        'settings' => $settings,
    ]);
}

/**
 * Update NETASSET Asset Configuration.
 */
public function updateAssetConfiguration(Request $request)
{
    $this->authorizePermission('settings.asset-configuration.edit');

    $validated = $request->validate([
        'settings' => ['required', 'array'],

        'settings.requireUniqueAssetCode' => [
            'required',
            'boolean',
        ],

        'settings.enableAssetAudit' => [
            'required',
            'boolean',
        ],
    ]);

    $settings = $validated['settings'];

    DB::transaction(function () use ($settings) {
        foreach ($settings as $key => $value) {
            AppSetting::updateOrCreate(
                ['key' => $key],
                ['value' => $value ? '1' : '0']
            );
        }
    });

    return response()->json([
        'success' => true,
        'message' => 'Asset Configuration saved successfully.',
        'settings' => $settings,
    ]);
}

/**
 * Update NETASSET Network Configuration.
 */
public function updateNetworkConfiguration(Request $request)
{
    $this->authorizePermission('settings.network-configuration.edit');

    $validated = $request->validate([
        'settings' => ['required', 'array'],

        'settings.minimumVlan' => [
            'required',
            'integer',
            'min:1',
            'max:4094',
        ],

        'settings.maximumVlan' => [
            'required',
            'integer',
            'min:1',
            'max:4094',
            'gte:settings.minimumVlan',
        ],
    ]);

    $settings = $validated['settings'];

    DB::transaction(function () use ($settings) {
        foreach ($settings as $key => $value) {
            AppSetting::updateOrCreate(
                ['key' => $key],
                ['value' => (string) $value]
            );
        }
    });

    return response()->json([
        'success' => true,
        'message' => 'Network Configuration saved successfully.',
        'settings' => $settings,
    ]);
}

/**
 * Update NETASSET Location Configuration.
 */
public function updateLocationConfiguration(Request $request)
{
    $this->authorizePermission('settings.location-configuration.edit');

    $validated = $request->validate([
        'settings' => ['required', 'array'],

        'settings.allowHierarchicalLocations' => [
            'required',
            'boolean',
        ],

        'settings.requireLocationCode' => [
            'required',
            'boolean',
        ],

        'settings.requireLocationAddress' => [
            'required',
            'boolean',
        ],
    ]);

    $settings = $validated['settings'];

    DB::transaction(function () use ($settings) {
        foreach ($settings as $key => $value) {
            AppSetting::updateOrCreate(
                ['key' => $key],
                ['value' => $value ? '1' : '0']
            );
        }
    });

    return response()->json([
        'success' => true,
        'message' => 'Location Configuration saved successfully.',
        'settings' => $settings,
    ]);
}

/**
 * Retrieve an integration configuration.
 */
public function showIntegration(string $integration)
{
    $this->authorizePermission('settings.integrations.view');

    $allowedIntegrations = [
        'rest-api',
        'ldap',
        'external-system',
    ];

    abort_unless(
        in_array($integration, $allowedIntegrations, true),
        404
    );

    $stored = AppSetting::where(
        'key',
        'integration_' . str_replace('-', '_', $integration)
    )->value('value');

    $config = [];

    if ($stored) {
        try {
            $config = json_decode(
                Crypt::decryptString($stored),
                true
            ) ?? [];
        } catch (\Throwable $exception) {
            return response()->json([
                'success' => false,
                'message' => 'Unable to decrypt integration configuration.',
            ], 500);
        }
    }

    // Never return credentials to the browser.
    $secretFields = [
        'api_secret',
        'bind_password',
        'password',
        'api_key',
    ];

    $safeConfig = $config;

    foreach ($secretFields as $field) {
        if (array_key_exists($field, $safeConfig)) {
            $safeConfig[$field . '_configured'] =
                filled($safeConfig[$field]);

            unset($safeConfig[$field]);
        }
    }

    return response()->json([
        'success' => true,
        'integration' => $integration,
        'configured' => !empty($config),
        'config' => $safeConfig,
    ]);
}


/**
 * Store an integration configuration securely.
 */
public function updateIntegration(
    Request $request,
    string $integration
) {
    $this->authorizePermission('settings.integrations.edit');

    $rules = match ($integration) {
        'rest-api' => [
            'settings' => ['required', 'array'],
            'settings.endpoint' => ['nullable', 'url', 'max:2048'],
            'settings.api_key' => ['nullable', 'string', 'max:500'],
            'settings.api_secret' => ['nullable', 'string', 'max:500'],
        ],

        'ldap' => [
            'settings' => ['required', 'array'],
            'settings.host' => ['required', 'string', 'max:255'],
            'settings.port' => ['required', 'integer', 'min:1', 'max:65535'],
            'settings.base_dn' => ['required', 'string', 'max:1000'],
            'settings.bind_username' => ['nullable', 'string', 'max:255'],
            'settings.bind_password' => ['nullable', 'string', 'max:500'],
            'settings.use_ssl' => ['nullable', 'boolean'],
        ],

        'external-system' => [
            'settings' => ['required', 'array'],
            'settings.name' => ['required', 'string', 'max:255'],
            'settings.endpoint' => ['required', 'url', 'max:2048'],
            'settings.auth_type' => [
                'required',
                'in:none,api_key,bearer,basic',
            ],
            'settings.api_key' => ['nullable', 'string', 'max:500'],
            'settings.username' => ['nullable', 'string', 'max:255'],
            'settings.password' => ['nullable', 'string', 'max:500'],
        ],

        default => null,
    };

    abort_if($rules === null, 404);

    $validated = $request->validate($rules);

$key = 'integration_' . str_replace('-', '_', $integration);

$existingEncrypted = AppSetting::where('key', $key)
    ->value('value');

$existing = [];

if ($existingEncrypted) {
    try {
        $existing = json_decode(
            Crypt::decryptString($existingEncrypted),
            true
        ) ?? [];
    } catch (\Throwable $exception) {
        return response()->json([
            'success' => false,
            'message' => 'Existing integration configuration could not be read.',
        ], 500);
    }
}

// Preserve existing non-secret configuration when a field is omitted.
$settings = array_merge(
    $existing,
    $validated['settings']
);

    

    // Preserve previously saved credentials if the password/key field is left blank.
    $secretFields = [
        'api_key',
        'api_secret',
        'bind_password',
        'password',
    ];

    foreach ($secretFields as $field) {
        if (
            array_key_exists($field, $settings) &&
            blank($settings[$field]) &&
            !empty($existing[$field])
        ) {
            $settings[$field] = $existing[$field];
        }
    }

    if (isset($settings['use_ssl'])) {
        $settings['use_ssl'] = (bool) $settings['use_ssl'];
    }

    $encrypted = Crypt::encryptString(
        json_encode($settings, JSON_THROW_ON_ERROR)
    );

    AppSetting::updateOrCreate(
        ['key' => $key],
        ['value' => $encrypted]
    );

    return response()->json([
        'success' => true,
        'message' => 'Integration configuration saved successfully.',
        'integration' => $integration,
    ]);
}

/**
 * Retrieve audit log retention configuration.
 */
public function showAuditRetention()
{
    $this->authorizePermission('settings.audit-retention.view');

    $retention = AppSetting::where(
        'key',
        'audit_retention'
    )->value('value');

    return response()->json([
        'success' => true,
        'retention' => $retention ?? '365',
    ]);
}

/**
 * Update audit log retention configuration.
 */
public function updateAuditRetention(Request $request)
{
    $this->authorizePermission('settings.audit-retention.edit');

    $validated = $request->validate([
        'retention' => [
            'required',
            'integer',
            Rule::in([30, 90, 365, 730]),
        ],
    ]);

    AppSetting::updateOrCreate(
        ['key' => 'audit_retention'],
        ['value' => (string) $validated['retention']]
    );

    return response()->json([
        'success' => true,
        'message' => 'Audit retention settings saved successfully.',
        'retention' => (string) $validated['retention'],
    ]);
}

/**
 * Retrieve current NETASSET system information.
 */
public function systemInformation()
{
    $this->authorizePermission('settings.system-information.view');

    $databaseConnected = false;

    try {
        \Illuminate\Support\Facades\DB::connection()->getPdo();
        $databaseConnected = true;
    } catch (\Throwable $exception) {
        report($exception);
    }

    return response()->json([
        'success' => true,

        'application' => [
            'name' => config('app.name', 'NETASSET'),
            'description' => 'ISP Asset Management',
        ],

        'environment' => [
            'name' => app()->environment(),
            'framework' => 'Laravel ' . app()->version(),
        ],

        'database' => [
            'name' => config('database.default'),
            'driver' => config(
                'database.connections.' . config('database.default') . '.driver'
            ),
            'connected' => $databaseConnected,
        ],

        'status' => $databaseConnected
            ? 'Operational'
            : 'Degraded',
    ]);
}


/**
 * Check current NETASSET system health.
 */
public function systemHealth()
{
    $this->authorizePermission('settings.system-health.view');

    $checks = [];

    // Database connection
    try {
        DB::connection()->getPdo();

        $checks['database'] = [
            'label' => 'Database',
            'status' => 'healthy',
            'message' => 'Database connection available.',
        ];
    } catch (\Throwable $exception) {
        report($exception);

        $checks['database'] = [
            'label' => 'Database',
            'status' => 'unhealthy',
            'message' => 'Database connection unavailable.',
        ];
    }

    // Storage directory
    $storageWritable = is_writable(storage_path('app'));

    $checks['storage'] = [
        'label' => 'Storage',
        'status' => $storageWritable ? 'healthy' : 'unhealthy',
        'message' => $storageWritable
            ? 'Application storage is writable.'
            : 'Application storage is not writable.',
    ];

    // Application configuration
    $appConfigured = filled(config('app.key'));

    $checks['application'] = [
        'label' => 'Application',
        'status' => $appConfigured ? 'healthy' : 'unhealthy',
        'message' => $appConfigured
            ? 'Application configuration is available.'
            : 'Application encryption key is missing.',
    ];

    $healthy = collect($checks)->every(
        fn ($check) => $check['status'] === 'healthy'
    );

    return response()->json([
        'success' => true,
        'status' => $healthy ? 'healthy' : 'degraded',
        'label' => $healthy ? 'System Operational' : 'System Degraded',
        'message' => $healthy
            ? 'All system checks passed.'
            : 'One or more system checks require attention.',
        'checks' => array_values($checks),
    ]);
}


    
}

