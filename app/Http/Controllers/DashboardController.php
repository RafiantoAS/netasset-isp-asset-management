<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use App\Models\AppSetting;
use Carbon\Carbon;
use App\Models\Asset;
use App\Models\Customer;
use App\Models\Location;
use App\Models\Provider;
use App\Models\User;
use App\Models\IpAddress;
use App\Models\IpPool;
use App\Models\Vlan;
use App\Models\Asn;
use App\Models\InterfaceModel;
use App\Models\Vm;
use App\Models\Vpn;
use App\Models\License;
use App\Models\Certificate;
use App\Models\Activity;

class DashboardController extends Controller
{
    /**
     * Display the NETASSET dashboard.
     */
    public function index()
    {

            /*
        |--------------------------------------------------------------------------
        | REGIONAL SETTINGS
        |--------------------------------------------------------------------------
        */


            /*
        |--------------------------------------------------------------------------
        | REGIONAL SETTINGS
        |--------------------------------------------------------------------------
        */

        $regionalSettings = AppSetting::query()
    ->whereIn('key', [
        // System Information
        'systemName',
        'organizationName',
        'systemDescription',
        'environment',

        // Regional Settings
        'timezone',
        'dateFormat',
        'timeFormat',
        'firstDay',
    ])
    ->pluck('value', 'key');

        $timezone = $regionalSettings->get(
            'timezone',
            'Asia/Jakarta'
        );

        // System Information
$systemName = $regionalSettings->get(
    'systemName',
    'NETASSET'
);

$organizationName = $regionalSettings->get(
    'organizationName',
    'ISP Network Organization'
);

$systemDescription = $regionalSettings->get(
    'systemDescription',
    'ISP Asset Management System'
);

$environment = $regionalSettings->get(
    'environment',
    'development'
);

        // Validate timezone and use fallback if invalid.
        if (! in_array($timezone, timezone_identifiers_list(), true)) {
            $timezone = 'Asia/Jakarta';
        }

        $dateFormatSetting = $regionalSettings->get(
            'dateFormat',
            'DD MMM YYYY'
        );

        $timeFormatSetting = $regionalSettings->get(
            'timeFormat',
            '24'
        );

        $firstDay = $regionalSettings->get(
            'firstDay',
            'monday'
        );

        $dateFormats = [
            'DD MMM YYYY' => 'd M Y',
            'YYYY-MM-DD' => 'Y-m-d',
            'DD/MM/YYYY' => 'd/m/Y',
            'MM/DD/YYYY' => 'm/d/Y',
        ];

        $phpDateFormat = $dateFormats[$dateFormatSetting]
            ?? 'd M Y';

        $phpTimeFormat = $timeFormatSetting === '12'
            ? 'h:i A'
            : 'H:i';

        $dashboardNow = Carbon::now($timezone);

        $dashboardDate = $dashboardNow->format(
            'l, ' . $phpDateFormat
        );

        $dashboardTime = $dashboardNow->format(
            $phpTimeFormat
        );
        /*
        |--------------------------------------------------------------------------
        | MAIN ASSET STATISTICS
        |--------------------------------------------------------------------------
        */

        $totalAssets = Asset::count();

        $activeAssets = Asset::where('status', 'active')->count();

        $maintenanceAssets = Asset::where('status', 'maintenance')->count();

        $retiredAssets = Asset::where('status', 'retired')->count();


        /*
        |--------------------------------------------------------------------------
        | PHYSICAL ASSET COUNTS
        |--------------------------------------------------------------------------
        */

        $routerCount = DB::table('routers')->count();

        $switchCount = DB::table('switches')->count();

        $serverCount = DB::table('servers')->count();

        $oltCount = DB::table('olts')->count();

        $equipmentCount = DB::table('equipments')->count();

        $rackCount = DB::table('racks')->count();


        /*
        |--------------------------------------------------------------------------
        | ASSET DISTRIBUTION
        |--------------------------------------------------------------------------
        */

        $assetDistribution = [
            [
                'type' => 'Router',
                'count' => $routerCount,
                'percentage' => $totalAssets > 0
                    ? ($routerCount / $totalAssets) * 100
                    : 0,
            ],
            [
                'type' => 'Switch',
                'count' => $switchCount,
                'percentage' => $totalAssets > 0
                    ? ($switchCount / $totalAssets) * 100
                    : 0,
            ],
            [
                'type' => 'Server',
                'count' => $serverCount,
                'percentage' => $totalAssets > 0
                    ? ($serverCount / $totalAssets) * 100
                    : 0,
            ],
            [
                'type' => 'OLT',
                'count' => $oltCount,
                'percentage' => $totalAssets > 0
                    ? ($oltCount / $totalAssets) * 100
                    : 0,
            ],
            [
                'type' => 'Equipment',
                'count' => $equipmentCount,
                'percentage' => $totalAssets > 0
                    ? ($equipmentCount / $totalAssets) * 100
                    : 0,
            ],
            [
                'type' => 'Rack',
                'count' => $rackCount,
                'percentage' => $totalAssets > 0
                    ? ($rackCount / $totalAssets) * 100
                    : 0,
            ],
        ];


        $routerPercentage = $assetDistribution[0]['percentage'];
        $switchPercentage = $assetDistribution[1]['percentage'];
        $serverPercentage = $assetDistribution[2]['percentage'];
        $oltPercentage = $assetDistribution[3]['percentage'];
        $equipmentPercentage = $assetDistribution[4]['percentage'];
        $rackPercentage = $assetDistribution[5]['percentage'];


        /*
        |--------------------------------------------------------------------------
        | ASSET LIFECYCLE
        |--------------------------------------------------------------------------
        */

        $activePercentage = $totalAssets > 0
            ? ($activeAssets / $totalAssets) * 100
            : 0;

        $maintenancePercentage = $totalAssets > 0
            ? ($maintenanceAssets / $totalAssets) * 100
            : 0;

        $retiredPercentage = $totalAssets > 0
            ? ($retiredAssets / $totalAssets) * 100
            : 0;


        $assetLifecycle = [
            [
                'status' => 'Active',
                'count' => $activeAssets,
                'percentage' => $activePercentage,
            ],
            [
                'status' => 'Maintenance',
                'count' => $maintenanceAssets,
                'percentage' => $maintenancePercentage,
            ],
            [
                'status' => 'Retired',
                'count' => $retiredAssets,
                'percentage' => $retiredPercentage,
            ],
        ];


        /*
        |--------------------------------------------------------------------------
        | PHYSICAL RESOURCE SUMMARY
        |--------------------------------------------------------------------------
        */

        $physicalResources = [
            [
                'name' => 'Routers',
                'count' => $routerCount,
                'icon' => '◈',
                'url' => route('routers.index'),
            ],
            [
                'name' => 'Switches',
                'count' => $switchCount,
                'icon' => '▦',
                'url' => route('switches.index'),
            ],
            [
                'name' => 'Servers',
                'count' => $serverCount,
                'icon' => '▤',
                'url' => route('servers.index'),
            ],
            [
                'name' => 'OLTs',
                'count' => $oltCount,
                'icon' => '▣',
                'url' => route('olts.index'),
            ],
            [
                'name' => 'Equipment',
                'count' => $equipmentCount,
                'icon' => '◫',
                'url' => route('equipments.index'),
            ],
            [
                'name' => 'Racks',
                'count' => $rackCount,
                'icon' => '▥',
                'url' => route('racks.index'),
            ],
        ];


        /*
        |--------------------------------------------------------------------------
        | NETWORK RESOURCES
        |--------------------------------------------------------------------------
        */

        $ipAddressCount = IpAddress::count();
        $ipPoolCount = IpPool::count();
        $vlanCount = Vlan::count();
        $asnCount = Asn::count();
        $interfaceCount = InterfaceModel::count();

        $totalNetworkResources =
            $ipAddressCount
            + $ipPoolCount
            + $vlanCount
            + $asnCount
            + $interfaceCount;


        $networkResources = [
            [
                'name' => 'IP Address',
                'count' => $ipAddressCount,
                'icon' => '◉',
                'url' => route('ip-addresses.index'),
            ],
            [
                'name' => 'IP Pools',
                'count' => $ipPoolCount,
                'icon' => '▦',
                'url' => route('ip-pools.index'),
            ],
            [
                'name' => 'VLANs',
                'count' => $vlanCount,
                'icon' => '▥',
                'url' => route('vlans.index'),
            ],
            [
                'name' => 'ASNs',
                'count' => $asnCount,
                'icon' => '◎',
                'url' => route('asns.index'),
            ],
            [
                'name' => 'Interfaces',
                'count' => $interfaceCount,
                'icon' => '⌘',
                'url' => route('interfaces.index'),
            ],
        ];


        /*
        |--------------------------------------------------------------------------
        | VIRTUAL RESOURCES
        |--------------------------------------------------------------------------
        */

        $vmCount = Vm::count();
        $vpnCount = Vpn::count();
        $licenseCount = License::count();
        $certificateCount = Certificate::count();

        $storageCount = DB::table('storage')->count();


        $totalVirtualResources =
            $vmCount
            + $vpnCount
            + $licenseCount
            + $certificateCount
            + $storageCount;


        $virtualResources = [
            [
                'name' => 'VMs',
                'count' => $vmCount,
                'icon' => '▣',
                'url' => route('vms.index'),
            ],
            [
                'name' => 'VPNs',
                'count' => $vpnCount,
                'icon' => '◉',
                'url' => route('vpns.index'),
            ],
            [
                'name' => 'Licenses',
                'count' => $licenseCount,
                'icon' => '⌕',
                'url' => route('licenses.index'),
            ],
            [
                'name' => 'Certificates',
                'count' => $certificateCount,
                'icon' => '◉',
                'url' => route('certificates.index'),
            ],
            [
                'name' => 'Storage',
                'count' => $storageCount,
                'icon' => '▤',
                'url' => route('storage.index'),
            ],
        ];


        /*
        |--------------------------------------------------------------------------
        | SYSTEM HEALTH
        |--------------------------------------------------------------------------
        */

        $systemHealth = [
            [
                'name' => 'Physical Assets',
                'status' => 'Healthy',
            ],
            [
                'name' => 'Network Resources',
                'status' => 'Healthy',
            ],
            [
                'name' => 'Virtual Resources',
                'status' => 'Healthy',
            ],
            [
                'name' => 'Database',
                'status' => 'Healthy',
            ],
            [
                'name' => 'Network Topology',
                'status' => 'Healthy',
            ],
        ];


        /*
        |--------------------------------------------------------------------------
        | IP POOL UTILIZATION
        |--------------------------------------------------------------------------
        */

        $ipPoolUtilization = [];

        $ipPools = IpPool::latest('id')->take(5)->get();

        foreach ($ipPools as $pool) {

            $percentage = 0;

            /*
             * Untuk sementara gunakan 0 jika struktur
             * utilization di IP Pool belum ditentukan.
             *
             * Nanti kita sambungkan ke jumlah IP
             * allocated/available sebenarnya.
             */

            $ipPoolUtilization[] = [
                'name' => $pool->name ?? $pool->prefix ?? 'IP Pool',
                'percentage' => $percentage,
                'level' => 'normal',
            ];
        }


        /*
        |--------------------------------------------------------------------------
        | LOCATION OVERVIEW
        |--------------------------------------------------------------------------
        */

        $locationOverview = [];

        $locations = Location::withCount('assets')
            ->orderByDesc('assets_count')
            ->take(6)
            ->get();

        foreach ($locations as $location) {

            $count = $location->assets_count;

            $percentage = $totalAssets > 0
                ? ($count / $totalAssets) * 100
                : 0;

            $locationOverview[] = [
                'name' => $location->name,
                'count' => $count,
                'percentage' => $percentage,
            ];
        }


        /*
        |--------------------------------------------------------------------------
        | PROVIDER DISTRIBUTION
        |--------------------------------------------------------------------------
        */

        $providerDistribution = [];

        $providers = Provider::withCount('assets')
            ->orderByDesc('assets_count')
            ->take(6)
            ->get();

        foreach ($providers as $provider) {

            $count = $provider->assets_count;

            $percentage = $totalAssets > 0
                ? ($count / $totalAssets) * 100
                : 0;

            $providerDistribution[] = [
                'name' => $provider->name,
                'count' => $count,
                'percentage' => $percentage,
            ];
        }


        /*
        |--------------------------------------------------------------------------
        | ASSIGNMENT OVERVIEW
        |--------------------------------------------------------------------------
        */

        /*
|--------------------------------------------------------------------------
| ASSIGNMENT OVERVIEW
|--------------------------------------------------------------------------
|
| Asset assignments belum memiliki tabel database.
| Untuk sementara dashboard menggunakan 0 assigned assets.
| Setelah modul Asset Assignment dibuat, bagian ini
| akan disambungkan ke tabel asset_assignments.
|
*/

$assignedAssets = 0;

$unassignedAssets = $totalAssets;


        $assignedPercentage = $totalAssets > 0
            ? ($assignedAssets / $totalAssets) * 100
            : 0;

        $unassignedPercentage = $totalAssets > 0
            ? ($unassignedAssets / $totalAssets) * 100
            : 0;


        /*
        |--------------------------------------------------------------------------
        | NETWORK TOPOLOGY
        |--------------------------------------------------------------------------
        */

        $topologyRelationships = DB::table(
            'asset_relationships'
        )->count();

        $topologyInterfaces = $interfaceCount;

        $topologyConnections = DB::table(
            'asset_relationships'
        )->whereNotNull('source_asset_id')
          ->count();


        /*
        |--------------------------------------------------------------------------
        | OPERATIONAL ATTENTION
        |--------------------------------------------------------------------------
        */
/*
|--------------------------------------------------------------------------
| NOTIFICATION SETTINGS
|--------------------------------------------------------------------------
*/

$notificationSettings = AppSetting::query()
    ->whereIn('key', [
        'licenseWarning',
        'certificateWarning',
    ])
    ->pluck('value', 'key');

$licenseWarningDays = (int) $notificationSettings->get(
    'licenseWarning',
    30
);

$certificateWarningDays = (int) $notificationSettings->get(
    'certificateWarning',
    30
);


/*
|--------------------------------------------------------------------------
| OPERATIONAL ATTENTION
|--------------------------------------------------------------------------
*/

$expiringLicenses = License::whereNotNull('expiry_date')
    ->whereBetween(
        'expiry_date',
        [
            $dashboardNow->copy()->startOfDay(),
            $dashboardNow->copy()
                ->addDays($licenseWarningDays)
                ->endOfDay(),
        ]
    )
    ->count();

$expiringCertificates = Certificate::whereNotNull('valid_until')
    ->whereBetween(
        'valid_until',
        [
            $dashboardNow->copy()->startOfDay(),
            $dashboardNow->copy()
                ->addDays($certificateWarningDays)
                ->endOfDay(),
        ]
    )
    ->count();
    
        $operationalAttention = [
            [
                'label' => 'License expiring soon',
                'count' => $expiringLicenses,
                'icon' => '⚠',
            ],
            [
                'label' => 'Certificate expiring soon',
                'count' => $expiringCertificates,
                'icon' => '⚠',
            ],
            [
                'label' => 'IP pool near full',
                'count' => 0,
                'icon' => '⚠',
            ],
            [
                'label' => 'Assets without location',
                'count' => Asset::whereNull('location_id')->count(),
                'icon' => '◉',
            ],
            [
                'label' => 'Assets under maintenance',
                'count' => $maintenanceAssets,
                'icon' => '◉',
            ],
        ];


        $recentActivities = Activity::latest()
    ->take(5)
    ->get()
    ->map(function ($activity) {

        return [
            'title' => $activity->title,

            'description' => $activity->description,

            'time' => $activity->created_at
                ? $activity->created_at->diffForHumans()
                : '',

            'type' => $activity->type,

            'icon' => match ($activity->action) {
                'created' => '+',
                'updated' => '↻',
                'deleted' => '×',
                default => '●',
            },
        ];
    })
    ->toArray();


        /*
        |--------------------------------------------------------------------------
        | EXTRA MASTER DATA
        |--------------------------------------------------------------------------
        */

        $totalCustomers = Customer::count();
        $totalLocations = Location::count();
        $totalProviders = Provider::count();
        $totalUsers = User::count();


        /*
        |--------------------------------------------------------------------------
        | RETURN DASHBOARD
        |--------------------------------------------------------------------------
        */

        return view('dashboard.index', compact(

            // Main
            'totalAssets',
            'activeAssets',
            'maintenanceAssets',
            'retiredAssets',

            // Distribution
            'assetDistribution',
            'routerPercentage',
            'switchPercentage',
            'serverPercentage',
            'oltPercentage',
            'equipmentPercentage',
            'rackPercentage',

            // Lifecycle
            'assetLifecycle',
            'activePercentage',
            'maintenancePercentage',
            'retiredPercentage',

            // System
            'systemHealth',

            // Physical
            'physicalResources',

            // Network
            'networkResources',
            'totalNetworkResources',

            // Virtual
            'virtualResources',
            'totalVirtualResources',

            // Operational
            'ipPoolUtilization',
            'operationalAttention',
            'locationOverview',
            'providerDistribution',

            // Assignment
            'assignedAssets',
            'unassignedAssets',
            'assignedPercentage',
            'unassignedPercentage',

            // Topology
            'topologyRelationships',
            'topologyInterfaces',
            'topologyConnections',

            // Activity
            'recentActivities',

            // Master Data
            'totalCustomers',
            'totalLocations',
            'totalProviders',
              'totalUsers',

            // System Information
'systemName',
'organizationName',
'systemDescription',
'environment',

// Regional Settings
'dashboardDate',
'dashboardTime',
'firstDay',
        ));
    }
}
