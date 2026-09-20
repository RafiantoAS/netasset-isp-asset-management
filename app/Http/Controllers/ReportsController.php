<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Customer;
use App\Models\Location;
use App\Models\Provider;
use App\Models\IpAddress;
use App\Models\IpPool;
use App\Models\Vlan;
use App\Models\Asn;
use App\Models\InterfaceModel;
use App\Models\Vm;
use App\Models\Vpn;
use App\Models\License;
use App\Models\Certificate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\Exports\AssetInventoryExport;
use App\Exports\AssetLifecycleExport;
use App\Exports\AssetsByLocationExport;
use App\Exports\ReportExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;


class ReportsController extends Controller
{
    /**
     * Display NETASSET Reports.
     */
    public function index(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | OVERVIEW
        |--------------------------------------------------------------------------
        */

        $totalAssets = Asset::count();

        $networkResources =
            IpAddress::count()
            + IpPool::count()
            + Vlan::count()
            + Asn::count()
            + InterfaceModel::count();

        $totalLocations = Location::count();

        $virtualResources =
            Vm::count()
            + Vpn::count()
            + License::count()
            + Certificate::count();


        /*
        |--------------------------------------------------------------------------
        | FILTER OPTIONS
        |--------------------------------------------------------------------------
        */

        $locations = Location::query()
            ->orderBy('name')
            ->get();

        $statuses = Asset::query()
            ->whereNotNull('status')
            ->select('status')
            ->distinct()
            ->orderBy('status')
            ->pluck('status');


        /*
        |--------------------------------------------------------------------------
        | ASSET REPORT DATA
        |--------------------------------------------------------------------------
        */

        $assetQuery = Asset::query()
            ->with([
                'location',
                'provider',
            ]);


        /*
        |--------------------------------------------------------------------------
        | SEARCH
        |--------------------------------------------------------------------------
        */

        if ($request->filled('search')) {

            $search = $request->search;

            $assetQuery->where(function ($query) use ($search) {

                $query
                    ->where('asset_code', 'like', '%' . $search . '%')
                    ->orWhere('name', 'like', '%' . $search . '%')
                    ->orWhere('asset_type', 'like', '%' . $search . '%')
                    ->orWhere('status', 'like', '%' . $search . '%');

            });
        }


        /*
        |--------------------------------------------------------------------------
        | LOCATION FILTER
        |--------------------------------------------------------------------------
        */

        if ($request->filled('location') && $request->location !== 'all') {

            $assetQuery->where(
                'location_id',
                $request->location
            );
        }


        /*
        |--------------------------------------------------------------------------
        | STATUS FILTER
        |--------------------------------------------------------------------------
        */

        if ($request->filled('status') && $request->status !== 'all') {

            $assetQuery->where(
                'status',
                $request->status
            );
        }


        /*
        |--------------------------------------------------------------------------
        | ASSETS
        |--------------------------------------------------------------------------
        */

        $assets = $assetQuery
            ->orderBy('asset_code')
            ->get();


        /*
        |--------------------------------------------------------------------------
        | WORKSPACE STATISTICS
        |--------------------------------------------------------------------------
        */

        $workspaceTotal = $assets->count();

        $workspaceActive = $assets
            ->where('status', 'active')
            ->count();

        $workspaceAvailable = $assets
            ->where('status', 'available')
            ->count();

        $workspaceUpdated = $assets->max('updated_at');


        /*
        |--------------------------------------------------------------------------
        | REPORT CATALOG
        |--------------------------------------------------------------------------
        */

        $reportCount = 14;


        /*
        |--------------------------------------------------------------------------
        | VIEW
        |--------------------------------------------------------------------------
        */

        return view('reports.index', compact(
            'totalAssets',
            'networkResources',
            'totalLocations',
            'virtualResources',
            'locations',
            'statuses',
            'assets',
            'workspaceTotal',
            'workspaceActive',
            'workspaceAvailable',
            'workspaceUpdated',
            'reportCount'
        ));
    }


    /**
     * Export Asset Inventory to Excel.
     */
    public function exportAssetInventory()
    {
        return Excel::download(
            new AssetInventoryExport,
            'asset-inventory.xlsx'
        );
    }


    /**
     * Export Asset Lifecycle to Excel.
     */
    public function exportAssetLifecycle()
    {
        return Excel::download(
            new AssetLifecycleExport,
            'asset-lifecycle.xlsx'
        );
    }


    /**
     * Display a specific report.
     */
    public function show(string $report)
    {
        switch ($report) {

            /*
            |--------------------------------------------------------------------------
            | ASSET INVENTORY
            |--------------------------------------------------------------------------
            */

            case 'asset-inventory':

                $assets = Asset::query()
                    ->with([
                        'location',
                        'provider',
                    ])
                    ->orderBy('asset_code')
                    ->get();

                $totalAssets = $assets->count();

                $activeAssets = $assets
                    ->where('status', 'active')
                    ->count();

                $maintenanceAssets = $assets
                    ->where('status', 'maintenance')
                    ->count();

                $retiredAssets = $assets
                    ->where('status', 'retired')
                    ->count();

                return view('reports.show', compact(
                    'assets',
                    'totalAssets',
                    'activeAssets',
                    'maintenanceAssets',
                    'retiredAssets'
                ));


            /*
            |--------------------------------------------------------------------------
            | ASSET LIFECYCLE
            |--------------------------------------------------------------------------
            */

            case 'asset-lifecycle':

                $assets = Asset::query()
                    ->with([
                        'location',
                        'provider',
                    ])
                    ->orderBy('status')
                    ->orderBy('asset_code')
                    ->get();

                $totalAssets = $assets->count();

                $activeAssets = $assets
                    ->where('status', 'active')
                    ->count();

                $maintenanceAssets = $assets
                    ->where('status', 'maintenance')
                    ->count();

                $retiredAssets = $assets
                    ->where('status', 'retired')
                    ->count();

                $activePercentage = $totalAssets > 0
                    ? round(($activeAssets / $totalAssets) * 100, 1)
                    : 0;

                $maintenancePercentage = $totalAssets > 0
                    ? round(($maintenanceAssets / $totalAssets) * 100, 1)
                    : 0;

                $retiredPercentage = $totalAssets > 0
                    ? round(($retiredAssets / $totalAssets) * 100, 1)
                    : 0;

                return view('reports.asset-lifecycle', compact(
                    'assets',
                    'totalAssets',
                    'activeAssets',
                    'maintenanceAssets',
                    'retiredAssets',
                    'activePercentage',
                    'maintenancePercentage',
                    'retiredPercentage'
                ));


            /*
            |--------------------------------------------------------------------------
            | ASSETS BY LOCATION
            |--------------------------------------------------------------------------
            */

            case 'assets-by-location':

                $locations = Location::query()
                    ->withCount('assets')
                    ->orderBy('name')
                    ->get();

                $totalAssets = Asset::count();

                $assignedAssets = Asset::whereNotNull('location_id')
                    ->count();

                $unassignedAssets = Asset::whereNull('location_id')
                    ->count();

                $totalLocations = $locations->count();

                return view('reports.assets-by-location', compact(
                    'locations',
                    'totalAssets',
                    'assignedAssets',
                    'unassignedAssets',
                    'totalLocations'
                ));


            /*
            |--------------------------------------------------------------------------
            | IP ADDRESS UTILIZATION
            |--------------------------------------------------------------------------
            */

                       /*
            |--------------------------------------------------------------------------
            | IP ADDRESS UTILIZATION
            |--------------------------------------------------------------------------
            */

            case 'ip-address-utilization':

                /*
                |--------------------------------------------------------------------------
                | OVERALL IP ADDRESS STATISTICS
                |--------------------------------------------------------------------------
                */

                $totalAddresses = IpAddress::count();

                $allocatedAddresses = IpAddress::query()
                    ->where(function ($query) {
                        $query
                            ->whereNotNull('assigned_asset_id')
                            ->orWhere('status', 'assigned');
                    })
                    ->count();

                $availableAddresses = max(
                    $totalAddresses - $allocatedAddresses,
                    0
                );

                $utilizationPercentage = $totalAddresses > 0
                    ? round(
                        ($allocatedAddresses / $totalAddresses) * 100,
                        1
                    )
                    : 0;


                /*
                |--------------------------------------------------------------------------
                | IP POOL UTILIZATION
                |--------------------------------------------------------------------------
                |
                | IpPool does not currently define an ipAddresses()
                | Eloquent relationship, so do not use withCount().
                |
                */

                $ipPools = IpPool::query()
                    ->orderBy('name')
                    ->get()
                    ->map(function ($pool) {

                        $total = IpAddress::query()
                            ->where('ip_pool_id', $pool->id)
                            ->count();

                        $allocated = IpAddress::query()
                            ->where('ip_pool_id', $pool->id)
                            ->where(function ($query) {
                                $query
                                    ->whereNotNull('assigned_asset_id')
                                    ->orWhere('status', 'assigned');
                            })
                            ->count();

                        $available = max(
                            $total - $allocated,
                            0
                        );

                        $utilization = $total > 0
                            ? round(
                                ($allocated / $total) * 100,
                                1
                            ) . '%'
                            : '0%';

                        return (object) [
                            'name' => $pool->name ?? '-',

                            'network' => $pool->cidr ?? '-',

                            'total' => $total,

                            'allocated' => $allocated,

                            'available' => $available,

                            'utilization' => $utilization,
                        ];
                    });


                /*
                |--------------------------------------------------------------------------
                | VIEW
                |--------------------------------------------------------------------------
                */

                return view(
                    'reports.ip-address-utilization',
                    compact(
                        'ipPools',
                        'totalAddresses',
                        'allocatedAddresses',
                        'availableAddresses',
                        'utilizationPercentage'
                    )
                );
            /*
            |--------------------------------------------------------------------------
            | VLAN INVENTORY
            |--------------------------------------------------------------------------
            */

            case 'vlan-inventory':

                $vlans = Vlan::query()
                    ->orderBy('vlan_id')
                    ->get();

                $totalVlans = $vlans->count();

                $activeVlans = $vlans
                    ->where('status', 'active')
                    ->count();

                $inactiveVlans = $totalVlans - $activeVlans;

                $totalVrfs = $vlans
                    ->pluck('vrf')
                    ->filter()
                    ->unique()
                    ->count();

                return view(
                    'reports.vlan-inventory',
                    compact(
                        'vlans',
                        'totalVlans',
                        'activeVlans',
                        'inactiveVlans',
                        'totalVrfs'
                    )
                );


            /*
            |--------------------------------------------------------------------------
            | ASN INVENTORY
            |--------------------------------------------------------------------------
            */

            case 'asn-inventory':

                $asns = Asn::query()
                    ->orderBy('asn')
                    ->get();

                $totalAsns = $asns->count();

                $activeAsns = $asns
                    ->where('status', 'active')
                    ->count();

                $totalProviders = Provider::count();

                $totalCustomers = Customer::count();

                return view(
                    'reports.asn-inventory',
                    compact(
                        'asns',
                        'totalAsns',
                        'activeAsns',
                        'totalProviders',
                        'totalCustomers'
                    )
                );


            /*
            |--------------------------------------------------------------------------
            | LOCATION INVENTORY
            |--------------------------------------------------------------------------
            */

            case 'location-inventory':

                $locations = Location::query()
                    ->with('parent')
                    ->withCount('assets')
                    ->orderBy('name')
                    ->get();

                $totalLocations = $locations->count();

                $parentLocations = $locations
                    ->whereNull('parent_id')
                    ->count();

                $childLocations = $locations
                    ->whereNotNull('parent_id')
                    ->count();

                $locationsWithAssets = $locations
                    ->where('assets_count', '>', 0)
                    ->count();

                return view(
                    'reports.location-inventory',
                    compact(
                        'locations',
                        'totalLocations',
                        'parentLocations',
                        'childLocations',
                        'locationsWithAssets'
                    )
                );


            /*
            |--------------------------------------------------------------------------
            | LOCATION ASSET SUMMARY
            |--------------------------------------------------------------------------
            */

            case 'location-asset-summary':

                $totalAssets = Asset::count();

                $assignedAssets = Asset::whereNotNull('location_id')
                    ->count();

                $unassignedAssets = Asset::whereNull('location_id')
                    ->count();

                $locations = Location::query()
                    ->withCount('assets')
                    ->orderBy('name')
                    ->get()
                    ->map(function ($location) use ($totalAssets) {

                        $physicalCount = $location->assets()
                            ->where('asset_class', 'physical')
                            ->count();

                        $logicalCount = $location->assets()
                            ->where('asset_class', 'logical')
                            ->count();

                        $percentage = $totalAssets > 0
                            ? round(
                                ($location->assets_count / $totalAssets) * 100,
                                1
                            ) . '%'
                            : '0%';

                        return (object) [
                            'name' => $location->name,
                            'assets_count' => $location->assets_count,
                            'physical_count' => $physicalCount,
                            'logical_count' => $logicalCount,
                            'percentage' => $percentage,
                        ];
                    });

                $totalLocations = $locations->count();

                return view(
                    'reports.location-asset-summary',
                    compact(
                        'locations',
                        'totalAssets',
                        'totalLocations',
                        'assignedAssets',
                        'unassignedAssets'
                    )
                );


            /*
            |--------------------------------------------------------------------------
            | VIRTUAL RESOURCE INVENTORY
            |--------------------------------------------------------------------------
            */

            case 'virtual-resource-inventory':

                $totalVms = Vm::count();
                $totalVpns = Vpn::count();
                $totalCertificates = Certificate::count();
                $totalLicenses = License::count();

                $resources = collect();

                $resources = $resources
                    ->concat(
                        Vm::query()
                            ->orderBy('name')
                            ->get()
                            ->map(function ($vm) {
                                return (object) [
                                    'name' => $vm->name ?? '-',
                                    'type' => 'VM',
                                    'host' => $vm->host
                                        ?? $vm->hostname
                                        ?? '-',
                                    'owner' => $vm->owner ?? '-',
                                    'status' => $vm->status ?? '-',
                                ];
                            })
                    )
                    ->concat(
                        Vpn::query()
                            ->orderBy('name')
                            ->get()
                            ->map(function ($vpn) {
                                return (object) [
                                    'name' => $vpn->name ?? '-',
                                    'type' => 'VPN',
                                    'host' => $vpn->host
                                        ?? $vpn->location
                                        ?? '-',
                                    'owner' => $vpn->owner ?? '-',
                                    'status' => $vpn->status ?? '-',
                                ];
                            })
                    )
                    ->concat(
                        Certificate::query()
                            ->orderBy('name')
                            ->get()
                            ->map(function ($certificate) {
                                return (object) [
                                    'name' => $certificate->name ?? '-',
                                    'type' => 'Certificate',
                                    'host' => $certificate->location ?? '-',
                                    'owner' => $certificate->owner ?? '-',
                                    'status' => $certificate->status ?? '-',
                                ];
                            })
                    )
                    ->concat(
                        License::query()
                            ->orderBy('name')
                            ->get()
                            ->map(function ($license) {
                                return (object) [
                                    'name' => $license->name ?? '-',
                                    'type' => 'License',
                                    'host' => $license->location ?? '-',
                                    'owner' => $license->owner ?? '-',
                                    'status' => $license->status ?? '-',
                                ];
                            })
                    );

                return view(
                    'reports.virtual-resource-inventory',
                    compact(
                        'resources',
                        'totalVms',
                        'totalVpns',
                        'totalCertificates',
                        'totalLicenses'
                    )
                );


            /*
            |--------------------------------------------------------------------------
            | CERTIFICATE & LICENSE EXPIRATION
            |--------------------------------------------------------------------------
            */

                      /*
            |--------------------------------------------------------------------------
            | CERTIFICATE & LICENSE EXPIRATION
            |--------------------------------------------------------------------------
            */

            case 'certificate-license-expiration':

                $today = now()->startOfDay();

                $expiryThreshold = now()
                    ->addDays(30)
                    ->endOfDay();


                /*
                |--------------------------------------------------------------------------
                | CERTIFICATES
                |--------------------------------------------------------------------------
                |
                | Certificate schema uses:
                |
                | valid_from
                | valid_until
                | lifecycle_status
                | operational_status
                |
                */

                $certificates = Certificate::query()
                    ->orderBy('valid_until')
                    ->get()
                    ->map(function ($certificate) use ($today, $expiryThreshold) {

                        $validUntil = $certificate->valid_until
                            ? \Carbon\Carbon::parse(
                                $certificate->valid_until
                            )
                            : null;


                        /*
                        |--------------------------------------------------------------------------
                        | DERIVED EXPIRATION STATUS
                        |--------------------------------------------------------------------------
                        */

                        if (!$validUntil) {

                            $displayStatus =
                                $certificate->operational_status
                                ?: 'inactive';

                        } elseif ($validUntil->lt($today)) {

                            $displayStatus = 'expired';

                        } elseif ($validUntil->lte($expiryThreshold)) {

                            $displayStatus = 'expiring_soon';

                        } else {

                            $displayStatus =
                                $certificate->operational_status
                                ?: 'active';
                        }


                        return (object) [

                            'name' =>
                                $certificate->name ?? '-',

                            'type' =>
                                'Certificate',

                            'issuer' =>
                                $certificate->issuer ?? '-',

                            'expires_at' =>
                                $validUntil
                                    ? $validUntil->format('d M Y')
                                    : '-',

                            'status' =>
                                $displayStatus,
                        ];
                    });


                /*
                |--------------------------------------------------------------------------
                | LICENSES
                |--------------------------------------------------------------------------
                |
                | License schema uses:
                |
                | start_date
                | expiry_date
                | lifecycle_status
                | operational_status
                |
                */

                $licenses = License::query()
                    ->orderBy('expiry_date')
                    ->get()
                    ->map(function ($license) use ($today, $expiryThreshold) {

                        $expiryDate = $license->expiry_date
                            ? \Carbon\Carbon::parse(
                                $license->expiry_date
                            )
                            : null;


                        /*
                        |--------------------------------------------------------------------------
                        | DERIVED EXPIRATION STATUS
                        |--------------------------------------------------------------------------
                        */

                        if (!$expiryDate) {

                            $displayStatus =
                                $license->operational_status
                                ?: 'inactive';

                        } elseif ($expiryDate->lt($today)) {

                            $displayStatus = 'expired';

                        } elseif ($expiryDate->lte($expiryThreshold)) {

                            $displayStatus = 'expiring_soon';

                        } else {

                            $displayStatus =
                                $license->operational_status
                                ?: 'active';
                        }


                        return (object) [

                            'name' =>
                                $license->name ?? '-',

                            'type' =>
                                'License',

                            'issuer' =>
                                $license->vendor ?? '-',

                            'expires_at' =>
                                $expiryDate
                                    ? $expiryDate->format('d M Y')
                                    : '-',

                            'status' =>
                                $displayStatus,
                        ];
                    });


                /*
                |--------------------------------------------------------------------------
                | COMBINE CERTIFICATES + LICENSES
                |--------------------------------------------------------------------------
                */

                $items = $certificates
                    ->concat($licenses);


                /*
                |--------------------------------------------------------------------------
                | SUMMARY COUNTERS
                |--------------------------------------------------------------------------
                */

                $totalItems = $items->count();

                $expired = 0;

                $expiringSoon = 0;

                $compliant = 0;


                foreach ($items as $item) {

                    if ($item->status === 'expired') {

                        $expired++;

                    } elseif ($item->status === 'expiring_soon') {

                        $expiringSoon++;

                    } else {

                        $compliant++;
                    }
                }


                /*
                |--------------------------------------------------------------------------
                | VIEW
                |--------------------------------------------------------------------------
                */

                return view(
                    'reports.certificate-license-expiration',
                    compact(
                        'items',
                        'totalItems',
                        'expiringSoon',
                        'expired',
                        'compliant'
                    )
                );


            /*
            |--------------------------------------------------------------------------
            | PROVIDER RESOURCE SUMMARY
            |--------------------------------------------------------------------------
            */

            case 'provider-resource-summary':

                $totalProviders = Provider::count();

                $totalAssets = Asset::count();

                $networkResources =
                    IpAddress::count()
                    + IpPool::count()
                    + Vlan::count()
                    + Asn::count()
                    + InterfaceModel::count();

                $providers = Provider::query()
                    ->orderBy('name')
                    ->get()
                    ->map(function ($provider) {

                        $assetsCount = Asset::where(
                            'provider_id',
                            $provider->id
                        )->count();

                        $ipAddressesCount = Schema::hasColumn(
                            'ip_addresses',
                            'provider_id'
                        )
                            ? IpAddress::where(
                                'provider_id',
                                $provider->id
                            )->count()
                            : 0;

                        $vlansCount = Schema::hasColumn(
                            'vlans',
                            'provider_id'
                        )
                            ? Vlan::where(
                                'provider_id',
                                $provider->id
                            )->count()
                            : 0;

                        $resourcesCount =
                            $assetsCount
                            + $ipAddressesCount
                            + $vlansCount;

                        return (object) [
                            'name' => $provider->name ?? '-',
                            'assets_count' => $assetsCount,
                            'ip_addresses_count' => $ipAddressesCount,
                            'vlans_count' => $vlansCount,
                            'resources_count' => $resourcesCount,
                        ];
                    });

                $unassignedResources =
                    (
                        Schema::hasColumn(
                            'assets',
                            'provider_id'
                        )
                            ? Asset::whereNull(
                                'provider_id'
                            )->count()
                            : 0
                    )
                    +
                    (
                        Schema::hasColumn(
                            'ip_addresses',
                            'provider_id'
                        )
                            ? IpAddress::whereNull(
                                'provider_id'
                            )->count()
                            : 0
                    )
                    +
                    (
                        Schema::hasColumn(
                            'vlans',
                            'provider_id'
                        )
                            ? Vlan::whereNull(
                                'provider_id'
                            )->count()
                            : 0
                    );

                return view(
                    'reports.provider-resource-summary',
                    compact(
                        'providers',
                        'totalProviders',
                        'totalAssets',
                        'networkResources',
                        'unassignedResources'
                    )
                );


            /*
            |--------------------------------------------------------------------------
            | CUSTOMER RESOURCE SUMMARY
            |--------------------------------------------------------------------------
            */

            case 'customer-resource-summary':

                $totalCustomers = Customer::count();

                $assignedAssets = Schema::hasColumn(
                    'assets',
                    'customer_id'
                )
                    ? Asset::whereNotNull(
                        'customer_id'
                    )->count()
                    : 0;

                $networkResources =
                    IpAddress::count()
                    + IpPool::count()
                    + Vlan::count()
                    + Asn::count()
                    + InterfaceModel::count();

                $customers = Customer::query()
                    ->orderBy('name')
                    ->get()
                    ->map(function ($customer) {

                        $assetsCount = Schema::hasColumn(
                            'assets',
                            'customer_id'
                        )
                            ? Asset::where(
                                'customer_id',
                                $customer->id
                            )->count()
                            : 0;

                        $ipAddressesCount = Schema::hasColumn(
                            'ip_addresses',
                            'customer_id'
                        )
                            ? IpAddress::where(
                                'customer_id',
                                $customer->id
                            )->count()
                            : 0;

                        $vlansCount = Schema::hasColumn(
                            'vlans',
                            'customer_id'
                        )
                            ? Vlan::where(
                                'customer_id',
                                $customer->id
                            )->count()
                            : 0;

                        $resourcesCount =
                            $assetsCount
                            + $ipAddressesCount
                            + $vlansCount;

                        return (object) [
                            'name' => $customer->name ?? '-',
                            'assets_count' => $assetsCount,
                            'ip_addresses_count' => $ipAddressesCount,
                            'vlans_count' => $vlansCount,
                            'resources_count' => $resourcesCount,
                        ];
                    });

                $unassignedResources =
                    (
                        Schema::hasColumn(
                            'assets',
                            'customer_id'
                        )
                            ? Asset::whereNull(
                                'customer_id'
                            )->count()
                            : 0
                    )
                    +
                    (
                        Schema::hasColumn(
                            'ip_addresses',
                            'customer_id'
                        )
                            ? IpAddress::whereNull(
                                'customer_id'
                            )->count()
                            : 0
                    )
                    +
                    (
                        Schema::hasColumn(
                            'vlans',
                            'customer_id'
                        )
                            ? Vlan::whereNull(
                                'customer_id'
                            )->count()
                            : 0
                    );

                return view(
                    'reports.customer-resource-summary',
                    compact(
                        'customers',
                        'totalCustomers',
                        'assignedAssets',
                        'networkResources',
                        'unassignedResources'
                    )
                );


            /*
            |--------------------------------------------------------------------------
            | ASSET ASSIGNMENT
            |--------------------------------------------------------------------------
            */

            case 'asset-assignment':

                /*
                 * Gunakan asset_assignments jika tabel tersedia.
                 * Jika belum ada data assignment, report tetap
                 * dapat dirender menggunakan collection kosong.
                 */

                $assignments = collect();

                if (Schema::hasTable('asset_assignments')) {

                    $assignments = DB::table('asset_assignments')
                        ->leftJoin(
                            'assets',
                            'asset_assignments.asset_id',
                            '=',
                            'assets.id'
                        )
                        ->select(
                            'asset_assignments.*',
                            'assets.asset_code'
                        )
                        ->orderByDesc(
                            'asset_assignments.created_at'
                        )
                        ->get()
                        ->map(function ($assignment) {

                            return (object) [
                                'asset_code' =>
                                    $assignment->asset_code
                                    ?? '-',

                                'assignee' =>
                                    $assignment->assignee
                                    ?? $assignment->assigned_to
                                    ?? '-',

                                'type' =>
                                    $assignment->type
                                    ?? $assignment->assignment_type
                                    ?? '-',

                                'start_date' =>
                                    $assignment->start_date
                                    ?? $assignment->assigned_at
                                    ?? '-',

                                'end_date' =>
                                    $assignment->end_date
                                    ?? $assignment->released_at
                                    ?? '-',

                                'status' =>
                                    $assignment->status
                                    ?? 'active',
                            ];
                        });
                }

                $totalAssignments = $assignments->count();

                $activeAssignments = $assignments
                    ->filter(function ($assignment) {
                        return strtolower(
                            $assignment->status ?? ''
                        ) === 'active';
                    })
                    ->count();

                $historicalAssignments =
                    $totalAssignments - $activeAssignments;

                $unassignedAssets = Asset::whereNull('location_id')
                    ->count();

                return view(
                    'reports.asset-assignment',
                    compact(
                        'assignments',
                        'totalAssignments',
                        'activeAssignments',
                        'historicalAssignments',
                        'unassignedAssets'
                    )
                );


            /*
            |--------------------------------------------------------------------------
            | NETWORK TOPOLOGY SUMMARY
            |--------------------------------------------------------------------------
            */

            case 'network-topology-summary':

                $relationships = collect();

                if (Schema::hasTable('asset_relationships')) {

                    $relationships = DB::table(
                        'asset_relationships'
                    )
                        ->leftJoin(
                            'assets as source_assets',
                            'asset_relationships.source_asset_id',
                            '=',
                            'source_assets.id'
                        )
                        ->leftJoin(
                            'assets as target_assets',
                            'asset_relationships.target_asset_id',
                            '=',
                            'target_assets.id'
                        )
                        ->select(
                            'asset_relationships.*',
                            'source_assets.asset_code as source_asset',
                            'target_assets.asset_code as target_asset'
                        )
                        ->orderByDesc(
                            'asset_relationships.created_at'
                        )
                        ->get()
                        ->map(function ($relationship) {

                            return (object) [
                                'source_asset' =>
                                    $relationship->source_asset
                                    ?? '-',

                                'relationship_type' =>
                                    $relationship->relationship_type
                                    ?? $relationship->type
                                    ?? '-',

                                'target_asset' =>
                                    $relationship->target_asset
                                    ?? '-',

                                'interface_name' =>
                                    $relationship->interface_name
                                    ?? '-',

                                'status' =>
                                    $relationship->status
                                    ?? 'active',
                            ];
                        });
                }

                $totalRelationships =
                    $relationships->count();

                $activeConnections = $relationships
                    ->filter(function ($relationship) {
                        return strtolower(
                            $relationship->status ?? ''
                        ) === 'active';
                    })
                    ->count();

                $connectedAssets = $relationships
                    ->flatMap(function ($relationship) {

                        return [
                            $relationship->source_asset ?? null,
                            $relationship->target_asset ?? null,
                        ];
                    })
                    ->filter()
                    ->unique()
                    ->count();

                $relationshipTypes = $relationships
                    ->pluck('relationship_type')
                    ->filter()
                    ->unique()
                    ->count();

                return view(
                    'reports.network-topology-summary',
                    compact(
                        'relationships',
                        'totalRelationships',
                        'activeConnections',
                        'connectedAssets',
                        'relationshipTypes'
                    )
                );


            /*
            |--------------------------------------------------------------------------
            | UNKNOWN REPORT
            |--------------------------------------------------------------------------
            */

            default:

                abort(404);
        }
    }


    /**
     * Export Asset Inventory to PDF.
     */
    public function exportAssetInventoryPdf()
    {
        $assets = Asset::with([
            'location',
            'provider',
        ])
            ->orderBy('asset_code')
            ->get();

        $totalAssets = $assets->count();

        $activeAssets = $assets
            ->where('status', 'active')
            ->count();

        $maintenanceAssets = $assets
            ->where('status', 'maintenance')
            ->count();

        $retiredAssets = $assets
            ->where('status', 'retired')
            ->count();

        $pdf = Pdf::loadView(
            'reports.pdf.asset-inventory',
            compact(
                'assets',
                'totalAssets',
                'activeAssets',
                'maintenanceAssets',
                'retiredAssets'
            )
        );

        return $pdf->download('asset-inventory.pdf');
    }


    /**
     * Export Asset Lifecycle to PDF.
     */
    public function exportAssetLifecyclePdf()
    {
        $assets = Asset::query()->get();

        $totalAssets = $assets->count();

        $activeAssets = $assets
            ->where('status', 'active')
            ->count();

        $maintenanceAssets = $assets
            ->where('status', 'maintenance')
            ->count();

        $retiredAssets = $assets
            ->where('status', 'retired')
            ->count();

        $pdf = Pdf::loadView(
            'reports.pdf.asset-lifecycle',
            compact(
                'totalAssets',
                'activeAssets',
                'maintenanceAssets',
                'retiredAssets'
            )
        );

        return $pdf->download('asset-lifecycle.pdf');
    }


    /**
     * Export Assets by Location to Excel.
     */
    public function exportAssetsByLocation()
    {
        return Excel::download(
            new AssetsByLocationExport(),
            'assets-by-location.xlsx'
        );
    }


    /**
     * Export Assets by Location to PDF.
     */
    public function exportAssetsByLocationPdf()
    {
        $locations = Location::query()
            ->withCount('assets')
            ->orderBy('name')
            ->get();

        $totalAssets = Asset::count();

        $totalLocations = $locations->count();

        $assignedAssets = Asset::whereNotNull('location_id')
            ->count();

        $unassignedAssets = Asset::whereNull('location_id')
            ->count();

        $pdf = Pdf::loadView(
            'reports.pdf.assets-by-location',
            compact(
                'locations',
                'totalAssets',
                'totalLocations',
                'assignedAssets',
                'unassignedAssets'
            )
        );

        return $pdf->download('assets-by-location.pdf');
    }

    public function exportExcel(string $report)
{
    $data = $this->getExportData($report);

    return Excel::download(
        new ReportExport(
            $data['headings'],
            $data['rows'],
            $data['title']
        ),
        $data['filename'] . '.xlsx'
    );
}

public function exportPdf(string $report)
{
    $data = $this->getExportData($report);

    $pdf = Pdf::loadView(
        'reports.pdf.generic',
        $data
    );

    return $pdf->download(
        $data['filename'] . '.pdf'
    );
}

private function getExportData(string $report)
{
    switch ($report) {

        /*
        |--------------------------------------------------------------------------
        | ASSET INVENTORY
        |--------------------------------------------------------------------------
        */

        case 'asset-inventory':

            $assets = Asset::query()
                ->with([
                    'location',
                    'provider',
                ])
                ->orderBy('asset_code')
                ->get();

            $headings = [
                'ASSET CODE',
                'NAME',
                'TYPE',
                'LOCATION',
                'PROVIDER',
                'STATUS',
            ];

            $rows = $assets->map(function ($asset) {

                return [
                    $asset->asset_code ?? '-',
                    $asset->name ?? '-',
                    $asset->asset_type ?? '-',
                    optional($asset->location)->name ?? '-',
                    optional($asset->provider)->name ?? '-',
                    ucfirst($asset->status ?? '-'),
                ];

            })->values()->all();

            return [
                'title' => 'Asset Inventory',
                'filename' => 'asset-inventory',
                'headings' => $headings,
                'rows' => $rows,
            ];


        /*
        |--------------------------------------------------------------------------
        | ASSET LIFECYCLE
        |--------------------------------------------------------------------------
        */

        case 'asset-lifecycle':

            $assets = Asset::query()
                ->with([
                    'location',
                    'provider',
                ])
                ->orderBy('status')
                ->orderBy('asset_code')
                ->get();

            $headings = [
                'ASSET CODE',
                'NAME',
                'TYPE',
                'LOCATION',
                'PROVIDER',
                'STATUS',
            ];

            $rows = $assets->map(function ($asset) {

                return [
                    $asset->asset_code ?? '-',
                    $asset->name ?? '-',
                    $asset->asset_type ?? '-',
                    optional($asset->location)->name ?? '-',
                    optional($asset->provider)->name ?? '-',
                    ucfirst($asset->status ?? '-'),
                ];

            })->values()->all();

            return [
                'title' => 'Asset Lifecycle',
                'filename' => 'asset-lifecycle',
                'headings' => $headings,
                'rows' => $rows,
            ];


        /*
        |--------------------------------------------------------------------------
        | ASSETS BY LOCATION
        |--------------------------------------------------------------------------
        */

        case 'assets-by-location':

            $locations = Location::query()
                ->withCount('assets')
                ->orderBy('name')
                ->get();

            $headings = [
                'LOCATION',
                'ASSETS',
            ];

            $rows = $locations->map(function ($location) {

                return [
                    $location->name ?? '-',
                    $location->assets_count ?? 0,
                ];

            })->values()->all();

            return [
                'title' => 'Assets by Location',
                'filename' => 'assets-by-location',
                'headings' => $headings,
                'rows' => $rows,
            ];


        /*
        |--------------------------------------------------------------------------
        | IP ADDRESS UTILIZATION
        |--------------------------------------------------------------------------
        */

        case 'ip-address-utilization':

            $ipPools = IpPool::query()
                ->orderBy('name')
                ->get()
                ->map(function ($pool) {

                    $total = IpAddress::query()
                        ->where('ip_pool_id', $pool->id)
                        ->count();

                    $allocated = IpAddress::query()
                        ->where('ip_pool_id', $pool->id)
                        ->where(function ($query) {

                            $query
                                ->whereNotNull('assigned_asset_id')
                                ->orWhere('status', 'assigned');

                        })
                        ->count();

                    $available = max(
                        $total - $allocated,
                        0
                    );

                    $utilization = $total > 0
                        ? round(
                            ($allocated / $total) * 100,
                            1
                        ) . '%'
                        : '0%';

                    return (object) [
                        'name' => $pool->name ?? '-',
                        'network' => $pool->cidr ?? '-',
                        'total' => $total,
                        'allocated' => $allocated,
                        'available' => $available,
                        'utilization' => $utilization,
                    ];
                });

            $headings = [
                'IP POOL',
                'NETWORK',
                'TOTAL',
                'ALLOCATED',
                'AVAILABLE',
                'UTILIZATION',
            ];

            $rows = $ipPools->map(function ($pool) {

                return [
                    $pool->name,
                    $pool->network,
                    $pool->total,
                    $pool->allocated,
                    $pool->available,
                    $pool->utilization,
                ];

            })->values()->all();

            return [
                'title' => 'IP Address Utilization',
                'filename' => 'ip-address-utilization',
                'headings' => $headings,
                'rows' => $rows,
            ];


        /*
        |--------------------------------------------------------------------------
        | VLAN INVENTORY
        |--------------------------------------------------------------------------
        */

        case 'vlan-inventory':

            $vlans = Vlan::query()
                ->orderBy('vlan_id')
                ->get();

            $headings = [
                'VLAN ID',
                'NAME',
                'PURPOSE',
                'VRF',
                'STATUS',
            ];

            $rows = $vlans->map(function ($vlan) {

                return [
                    $vlan->vlan_id ?? '-',
                    $vlan->name ?? '-',
                    $vlan->purpose ?? '-',
                    $vlan->vrf ?? '-',
                    ucfirst($vlan->status ?? '-'),
                ];

            })->values()->all();

            return [
                'title' => 'VLAN Inventory',
                'filename' => 'vlan-inventory',
                'headings' => $headings,
                'rows' => $rows,
            ];


        /*
        |--------------------------------------------------------------------------
        | ASN INVENTORY
        |--------------------------------------------------------------------------
        */

        case 'asn-inventory':

            $asns = Asn::query()
                ->orderBy('asn')
                ->get();

            $headings = [
                'ASN',
                'NAME',
                'TYPE',
                'IP PREFIX',
                'LOCATION',
                'PROVIDER',
                'STATUS',
            ];

            $rows = $asns->map(function ($asn) {

                return [
                    $asn->asn ?? '-',
                    $asn->name
                        ?? $asn->organization
                        ?? '-',
                    ucfirst($asn->type ?? '-'),
                    $asn->prefix ?? '-',
                    $asn->location ?? '-',
                    $asn->provider ?? '-',
                    ucfirst($asn->status ?? '-'),
                ];

            })->values()->all();

            return [
                'title' => 'ASN Inventory',
                'filename' => 'asn-inventory',
                'headings' => $headings,
                'rows' => $rows,
            ];


        /*
        |--------------------------------------------------------------------------
        | LOCATION INVENTORY
        |--------------------------------------------------------------------------
        */

        case 'location-inventory':

            $locations = Location::query()
                ->with('parent')
                ->withCount('assets')
                ->orderBy('name')
                ->get();

            $headings = [
                'LOCATION',
                'TYPE',
                'PARENT LOCATION',
                'ASSETS',
            ];

            $rows = $locations->map(function ($location) {

                return [
                    $location->name ?? '-',
                    $location->type ?? '-',
                    optional($location->parent)->name ?? '-',
                    $location->assets_count ?? 0,
                ];

            })->values()->all();

            return [
                'title' => 'Location Inventory',
                'filename' => 'location-inventory',
                'headings' => $headings,
                'rows' => $rows,
            ];


        /*
        |--------------------------------------------------------------------------
        | LOCATION ASSET SUMMARY
        |--------------------------------------------------------------------------
        */

        case 'location-asset-summary':

            $totalAssets = Asset::count();

            $locations = Location::query()
                ->withCount('assets')
                ->orderBy('name')
                ->get()
                ->map(function ($location) use ($totalAssets) {

                    $physicalCount = $location->assets()
                        ->where('asset_class', 'physical')
                        ->count();

                    $logicalCount = $location->assets()
                        ->where('asset_class', 'logical')
                        ->count();

                    $percentage = $totalAssets > 0
                        ? round(
                            ($location->assets_count / $totalAssets) * 100,
                            1
                        ) . '%'
                        : '0%';

                    return (object) [
                        'name' => $location->name ?? '-',
                        'assets_count' => $location->assets_count ?? 0,
                        'physical_count' => $physicalCount,
                        'logical_count' => $logicalCount,
                        'percentage' => $percentage,
                    ];
                });

            $headings = [
                'LOCATION',
                'TOTAL ASSETS',
                'PHYSICAL',
                'LOGICAL',
                'PERCENTAGE',
            ];

            $rows = $locations->map(function ($location) {

                return [
                    $location->name,
                    $location->assets_count,
                    $location->physical_count,
                    $location->logical_count,
                    $location->percentage,
                ];

            })->values()->all();

            return [
                'title' => 'Location Asset Summary',
                'filename' => 'location-asset-summary',
                'headings' => $headings,
                'rows' => $rows,
            ];


        /*
        |--------------------------------------------------------------------------
        | VIRTUAL RESOURCE INVENTORY
        |--------------------------------------------------------------------------
        */

        case 'virtual-resource-inventory':

            $resources = collect();

            $resources = $resources
                ->concat(
                    Vm::query()
                        ->orderBy('name')
                        ->get()
                        ->map(function ($vm) {

                            return (object) [
                                'name' => $vm->name ?? '-',
                                'type' => 'VM',
                                'host' => $vm->host
                                    ?? $vm->hostname
                                    ?? '-',
                                'owner' => $vm->owner ?? '-',
                                'status' => $vm->status ?? '-',
                            ];

                        })
                )
                ->concat(
                    Vpn::query()
                        ->orderBy('name')
                        ->get()
                        ->map(function ($vpn) {

                            return (object) [
                                'name' => $vpn->name ?? '-',
                                'type' => 'VPN',
                                'host' => $vpn->host
                                    ?? $vpn->location
                                    ?? '-',
                                'owner' => $vpn->owner ?? '-',
                                'status' => $vpn->status ?? '-',
                            ];

                        })
                )
                ->concat(
                    Certificate::query()
                        ->orderBy('name')
                        ->get()
                        ->map(function ($certificate) {

                            return (object) [
                                'name' => $certificate->name ?? '-',
                                'type' => 'Certificate',
                                'host' => $certificate->location ?? '-',
                                'owner' => $certificate->owner ?? '-',
                                'status' => $certificate->status ?? '-',
                            ];

                        })
                )
                ->concat(
                    License::query()
                        ->orderBy('name')
                        ->get()
                        ->map(function ($license) {

                            return (object) [
                                'name' => $license->name ?? '-',
                                'type' => 'License',
                                'host' => $license->location ?? '-',
                                'owner' => $license->owner ?? '-',
                                'status' => $license->status ?? '-',
                            ];

                        })
                );

            $headings = [
                'RESOURCE',
                'TYPE',
                'HOST / LOCATION',
                'OWNER',
                'STATUS',
            ];

            $rows = $resources->map(function ($resource) {

                return [
                    $resource->name,
                    $resource->type,
                    $resource->host,
                    $resource->owner,
                    ucfirst($resource->status),
                ];

            })->values()->all();

            return [
                'title' => 'Virtual Resource Inventory',
                'filename' => 'virtual-resource-inventory',
                'headings' => $headings,
                'rows' => $rows,
            ];


        /*
        |--------------------------------------------------------------------------
        | CERTIFICATE & LICENSE EXPIRATION
        |--------------------------------------------------------------------------
        */

        case 'certificate-license-expiration':

            $today = now()->startOfDay();

            $expiryThreshold = now()
                ->addDays(30)
                ->endOfDay();

            $certificates = Certificate::query()
                ->orderBy('valid_until')
                ->get()
                ->map(function ($certificate) use (
                    $today,
                    $expiryThreshold
                ) {

                    $validUntil = $certificate->valid_until
                        ? \Carbon\Carbon::parse(
                            $certificate->valid_until
                        )
                        : null;

                    if (!$validUntil) {

                        $displayStatus =
                            $certificate->operational_status
                            ?: 'inactive';

                    } elseif ($validUntil->lt($today)) {

                        $displayStatus = 'expired';

                    } elseif ($validUntil->lte($expiryThreshold)) {

                        $displayStatus = 'expiring_soon';

                    } else {

                        $displayStatus =
                            $certificate->operational_status
                            ?: 'active';
                    }

                    return (object) [
                        'name' => $certificate->name ?? '-',
                        'type' => 'Certificate',
                        'issuer' => $certificate->issuer ?? '-',
                        'expires_at' => $validUntil
                            ? $validUntil->format('d M Y')
                            : '-',
                        'status' => $displayStatus,
                    ];
                });

            $licenses = License::query()
                ->orderBy('expiry_date')
                ->get()
                ->map(function ($license) use (
                    $today,
                    $expiryThreshold
                ) {

                    $expiryDate = $license->expiry_date
                        ? \Carbon\Carbon::parse(
                            $license->expiry_date
                        )
                        : null;

                    if (!$expiryDate) {

                        $displayStatus =
                            $license->operational_status
                            ?: 'inactive';

                    } elseif ($expiryDate->lt($today)) {

                        $displayStatus = 'expired';

                    } elseif ($expiryDate->lte($expiryThreshold)) {

                        $displayStatus = 'expiring_soon';

                    } else {

                        $displayStatus =
                            $license->operational_status
                            ?: 'active';
                    }

                    return (object) [
                        'name' => $license->name ?? '-',
                        'type' => 'License',
                        'issuer' => $license->vendor ?? '-',
                        'expires_at' => $expiryDate
                            ? $expiryDate->format('d M Y')
                            : '-',
                        'status' => $displayStatus,
                    ];
                });

            $items = $certificates->concat($licenses);

            $headings = [
                'RESOURCE',
                'TYPE',
                'ISSUER / PROVIDER',
                'EXPIRATION',
                'STATUS',
            ];

            $rows = $items->map(function ($item) {

                return [
                    $item->name,
                    $item->type,
                    $item->issuer,
                    $item->expires_at,
                    str_replace(
                        '_',
                        ' ',
                        ucfirst($item->status)
                    ),
                ];

            })->values()->all();

            return [
                'title' => 'Certificate & License Expiration',
                'filename' => 'certificate-license-expiration',
                'headings' => $headings,
                'rows' => $rows,
            ];


        /*
        |--------------------------------------------------------------------------
        | PROVIDER RESOURCE SUMMARY
        |--------------------------------------------------------------------------
        */

        case 'provider-resource-summary':

            $providers = Provider::query()
                ->orderBy('name')
                ->get()
                ->map(function ($provider) {

                    $assetsCount = Asset::where(
                        'provider_id',
                        $provider->id
                    )->count();

                    $ipAddressesCount = Schema::hasColumn(
                        'ip_addresses',
                        'provider_id'
                    )
                        ? IpAddress::where(
                            'provider_id',
                            $provider->id
                        )->count()
                        : 0;

                    $vlansCount = Schema::hasColumn(
                        'vlans',
                        'provider_id'
                    )
                        ? Vlan::where(
                            'provider_id',
                            $provider->id
                        )->count()
                        : 0;

                    $resourcesCount =
                        $assetsCount
                        + $ipAddressesCount
                        + $vlansCount;

                    return (object) [
                        'name' => $provider->name ?? '-',
                        'assets_count' => $assetsCount,
                        'ip_addresses_count' => $ipAddressesCount,
                        'vlans_count' => $vlansCount,
                        'resources_count' => $resourcesCount,
                    ];
                });

            $headings = [
                'PROVIDER',
                'ASSETS',
                'IP ADDRESSES',
                'VLANS',
                'TOTAL RESOURCES',
            ];

            $rows = $providers->map(function ($provider) {

                return [
                    $provider->name,
                    $provider->assets_count,
                    $provider->ip_addresses_count,
                    $provider->vlans_count,
                    $provider->resources_count,
                ];

            })->values()->all();

            return [
                'title' => 'Provider Resource Summary',
                'filename' => 'provider-resource-summary',
                'headings' => $headings,
                'rows' => $rows,
            ];


        /*
        |--------------------------------------------------------------------------
        | CUSTOMER RESOURCE SUMMARY
        |--------------------------------------------------------------------------
        */

        case 'customer-resource-summary':

            $customers = Customer::query()
                ->orderBy('name')
                ->get()
                ->map(function ($customer) {

                    $assetsCount = Schema::hasColumn(
                        'assets',
                        'customer_id'
                    )
                        ? Asset::where(
                            'customer_id',
                            $customer->id
                        )->count()
                        : 0;

                    $ipAddressesCount = Schema::hasColumn(
                        'ip_addresses',
                        'customer_id'
                    )
                        ? IpAddress::where(
                            'customer_id',
                            $customer->id
                        )->count()
                        : 0;

                    $vlansCount = Schema::hasColumn(
                        'vlans',
                        'customer_id'
                    )
                        ? Vlan::where(
                            'customer_id',
                            $customer->id
                        )->count()
                        : 0;

                    $resourcesCount =
                        $assetsCount
                        + $ipAddressesCount
                        + $vlansCount;

                    return (object) [
                        'name' => $customer->name ?? '-',
                        'assets_count' => $assetsCount,
                        'ip_addresses_count' => $ipAddressesCount,
                        'vlans_count' => $vlansCount,
                        'resources_count' => $resourcesCount,
                    ];
                });

            $headings = [
                'CUSTOMER',
                'ASSETS',
                'IP ADDRESSES',
                'VLANS',
                'TOTAL RESOURCES',
            ];

            $rows = $customers->map(function ($customer) {

                return [
                    $customer->name,
                    $customer->assets_count,
                    $customer->ip_addresses_count,
                    $customer->vlans_count,
                    $customer->resources_count,
                ];

            })->values()->all();

            return [
                'title' => 'Customer Resource Summary',
                'filename' => 'customer-resource-summary',
                'headings' => $headings,
                'rows' => $rows,
            ];


        /*
        |--------------------------------------------------------------------------
        | ASSET ASSIGNMENT
        |--------------------------------------------------------------------------
        */

        case 'asset-assignment':

            $assignments = collect();

            if (Schema::hasTable('asset_assignments')) {

                $assignments = DB::table('asset_assignments')
                    ->leftJoin(
                        'assets',
                        'asset_assignments.asset_id',
                        '=',
                        'assets.id'
                    )
                    ->select(
                        'asset_assignments.*',
                        'assets.asset_code'
                    )
                    ->orderByDesc(
                        'asset_assignments.created_at'
                    )
                    ->get()
                    ->map(function ($assignment) {

                        return (object) [

                            'asset_code' =>
                                $assignment->asset_code
                                ?? '-',

                            'assignee' =>
                                $assignment->assignee
                                ?? $assignment->assigned_to
                                ?? '-',

                            'type' =>
                                $assignment->type
                                ?? $assignment->assignment_type
                                ?? '-',

                            'start_date' =>
                                $assignment->start_date
                                ?? $assignment->assigned_at
                                ?? '-',

                            'end_date' =>
                                $assignment->end_date
                                ?? $assignment->released_at
                                ?? '-',

                            'status' =>
                                $assignment->status
                                ?? 'active',
                        ];
                    });
            }

            $headings = [
                'ASSET',
                'ASSIGNED TO',
                'TYPE',
                'START DATE',
                'END DATE',
                'STATUS',
            ];

            $rows = $assignments->map(function ($assignment) {

                return [
                    $assignment->asset_code,
                    $assignment->assignee,
                    $assignment->type,
                    $assignment->start_date,
                    $assignment->end_date,
                    ucfirst($assignment->status),
                ];

            })->values()->all();

            return [
                'title' => 'Asset Assignment',
                'filename' => 'asset-assignment',
                'headings' => $headings,
                'rows' => $rows,
            ];


        /*
        |--------------------------------------------------------------------------
        | NETWORK TOPOLOGY SUMMARY
        |--------------------------------------------------------------------------
        */

        case 'network-topology-summary':

            $relationships = collect();

            if (Schema::hasTable('asset_relationships')) {

                $relationships = DB::table(
                    'asset_relationships'
                )
                    ->leftJoin(
                        'assets as source_assets',
                        'asset_relationships.source_asset_id',
                        '=',
                        'source_assets.id'
                    )
                    ->leftJoin(
                        'assets as target_assets',
                        'asset_relationships.target_asset_id',
                        '=',
                        'target_assets.id'
                    )
                    ->select(
                        'asset_relationships.*',
                        'source_assets.asset_code as source_asset',
                        'target_assets.asset_code as target_asset'
                    )
                    ->orderByDesc(
                        'asset_relationships.created_at'
                    )
                    ->get()
                    ->map(function ($relationship) {

                        return (object) [

                            'source_asset' =>
                                $relationship->source_asset
                                ?? '-',

                            'relationship_type' =>
                                $relationship->relationship_type
                                ?? $relationship->type
                                ?? '-',

                            'target_asset' =>
                                $relationship->target_asset
                                ?? '-',

                            'interface_name' =>
                                $relationship->interface_name
                                ?? '-',

                            'status' =>
                                $relationship->status
                                ?? 'active',
                        ];
                    });
            }

            $headings = [
                'SOURCE ASSET',
                'RELATIONSHIP',
                'TARGET ASSET',
                'INTERFACE',
                'STATUS',
            ];

            $rows = $relationships->map(function ($relationship) {

                return [
                    $relationship->source_asset,
                    $relationship->relationship_type,
                    $relationship->target_asset,
                    $relationship->interface_name,
                    ucfirst($relationship->status),
                ];

            })->values()->all();

            return [
                'title' => 'Network Topology Summary',
                'filename' => 'network-topology-summary',
                'headings' => $headings,
                'rows' => $rows,
            ];


        /*
        |--------------------------------------------------------------------------
        | UNKNOWN REPORT
        |--------------------------------------------------------------------------
        */

        default:

            abort(404);
    }
}
}
