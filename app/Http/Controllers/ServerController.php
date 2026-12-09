<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Location;
use App\Models\Provider;
use App\Models\Server;
use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ServerController extends Controller
{
    /**
     * Ensure the authenticated user has the required Server permission.
     */
    private function authorizePermission(
        string $permission,
        bool $allowDemoPreview = false
    ): void {
        // Demo Workspace may preview read-only pages and open the edit form.
        // All write actions are separately blocked in store/update/destroy
        // and by the DemoAccess middleware.
        if ($allowDemoPreview && session('netasset_demo', false)) {
            return;
        }

        abort_unless(
            auth()->user()?->can($permission),
            403,
            'You do not have permission to perform this action.'
        );
    }

    /**
     * Display a listing of servers.
     */
    public function index()
    {
        $this->authorizePermission('servers.view', true);

        $servers = Server::with([
            'asset.location',
            'asset.provider',
        ])
            ->latest()
            ->get();

        $totalServers = $servers->count();

        $activeServers = $servers
            ->where('asset.status', 'active')
            ->count();

        $maintenanceServers = $servers
            ->where('asset.status', 'maintenance')
            ->count();

        $retiredServers = $servers
            ->where('asset.status', 'retired')
            ->count();

        $locations = Location::orderBy('name')->get();

        $providers = Provider::orderBy('name')->get();

        return view('servers.index', compact(
            'servers',
            'totalServers',
            'activeServers',
            'maintenanceServers',
            'retiredServers',
            'locations',
            'providers'
        ));
    }

    /**
     * Store a newly created server.
     */
    public function store(Request $request)
    {
        abort_if(session('netasset_demo', false), 403, 'Demo Workspace is read-only.');
        $this->authorizePermission('servers.create');

        $validated = $request->validate([
            /*
            |--------------------------------------------------------------------------
            | CORE ASSET
            |--------------------------------------------------------------------------
            */

            'asset_code' => [
                'required',
                'string',
                'max:100',
                'unique:assets,asset_code',
            ],

            'asset_name' => [
                'required',
                'string',
                'max:255',
            ],

'serial_number' => [
    'nullable',
    'string',
    'max:255',
    'unique:assets,serial_number',
],
            'status' => [
                'required',
                'in:active,maintenance,retired',
            ],

            'location_id' => [
                'nullable',
                'exists:locations,id',
            ],

            'provider_id' => [
                'nullable',
                'exists:providers,id',
            ],

            'description' => [
                'nullable',
                'string',
            ],

            /*
            |--------------------------------------------------------------------------
            | SERVER INFORMATION
            |--------------------------------------------------------------------------
            */

            'hostname' => [
                'nullable',
                'string',
                'max:255',
            ],

            'vendor' => [
                'nullable',
                'string',
                'max:255',
            ],

            'model' => [
                'nullable',
                'string',
                'max:255',
            ],

            /*
            |--------------------------------------------------------------------------
            | COMPUTE
            |--------------------------------------------------------------------------
            */

            'cpu' => [
                'nullable',
                'string',
                'max:255',
            ],

            'cpu_cores' => [
                'nullable',
                'integer',
                'min:1',
            ],

            'ram' => [
                'nullable',
                'string',
                'max:100',
            ],

            'storage' => [
                'nullable',
                'string',
                'max:255',
            ],

            'raid' => [
                'nullable',
                'string',
                'max:100',
            ],

            /*
            |--------------------------------------------------------------------------
            | OPERATING SYSTEM
            |--------------------------------------------------------------------------
            */

            'os' => [
                'nullable',
                'string',
                'max:100',
            ],

            'os_version' => [
                'nullable',
                'string',
                'max:100',
            ],

            /*
            |--------------------------------------------------------------------------
            | NETWORK
            |--------------------------------------------------------------------------
            */

            'management_ip' => [
                'nullable',
                'ip',
            ],

            /*
            |--------------------------------------------------------------------------
            | PHYSICAL LOCATION
            |--------------------------------------------------------------------------
            */

            'rack' => [
                'nullable',
                'string',
                'max:100',
            ],

            'rack_u' => [
                'nullable',
                'string',
                'max:50',
            ],

            /*
            |--------------------------------------------------------------------------
            | OPERATIONAL STATUS
            |--------------------------------------------------------------------------
            */

            'operational_status' => [
                'nullable',
                'in:up,degraded,down',
            ],

            /*
            |--------------------------------------------------------------------------
            | NOTES
            |--------------------------------------------------------------------------
            */

            'notes' => [
                'nullable',
                'string',
            ],
        ]);

        DB::transaction(function () use ($validated) {

            /*
            |--------------------------------------------------------------------------
            | CREATE CORE ASSET
            |--------------------------------------------------------------------------
            */

            $asset = Asset::create([
                'asset_code' => $validated['asset_code'],
                'name' => $validated['asset_name'],
                'asset_class' => 'physical',
                'asset_type' => 'server',
                'serial_number' => $validated['serial_number'] ?? null,
                'status' => $validated['status'],
                'location_id' => $validated['location_id'] ?? null,
                'provider_id' => $validated['provider_id'] ?? null,
                'description' => $validated['description'] ?? null,
            ]);

            /*
            |--------------------------------------------------------------------------
            | CREATE SERVER DETAILS
            |--------------------------------------------------------------------------
            */

            Server::create([
                'asset_id' => $asset->id,

                'hostname' => $validated['hostname'] ?? null,
                'vendor' => $validated['vendor'] ?? null,
                'model' => $validated['model'] ?? null,

                'cpu' => $validated['cpu'] ?? null,
                'cpu_cores' => $validated['cpu_cores'] ?? null,
                'ram' => $validated['ram'] ?? null,
                'storage' => $validated['storage'] ?? null,
                'raid' => $validated['raid'] ?? null,

                'os' => $validated['os'] ?? null,
                'os_version' => $validated['os_version'] ?? null,

                'management_ip' => $validated['management_ip'] ?? null,

                'rack' => $validated['rack'] ?? null,
                'rack_u' => $validated['rack_u'] ?? null,

                'operational_status' =>
                    $validated['operational_status'] ?? null,

                'notes' => $validated['notes'] ?? null,
            ]);

            Activity::create([
    'user_id' => auth()->id(),
    'action' => 'created',
    'module' => 'servers',
    'title' => 'Server created',
    'description' => "Server {$asset->asset_code} ({$asset->name}) was created.",
    'type' => 'success',
]);
        });

        return redirect()
            ->route('servers.index')
            ->with('success', 'Server successfully created.');
    }

    /**
     * Display the specified server.
     */
    public function show(Server $server)
    {
        $this->authorizePermission('servers.view', true);

        $server->load([
            'asset.location',
            'asset.provider',
        ]);

        return response()->json($server);
    }

    /**
     * Show the form for editing the specified server.
     */
    public function edit(Server $server)
    {
        $this->authorizePermission('servers.edit', true);

        $server->load([
            'asset.location',
            'asset.provider',
        ]);

        return response()->json($server);
    }

    /**
     * Update the specified server.
     */
   public function update(Request $request, Server $server)
{
        $this->authorizePermission('servers.edit');

    $validated = $request->validate([
        /*
        |--------------------------------------------------------------------------
        | CORE ASSET
        |--------------------------------------------------------------------------
        */

        'asset_code' => [
            'required',
            'string',
            'max:100',
            Rule::unique('assets', 'asset_code')
    ->ignore($server->asset->id),
        ],

        'asset_name' => [
            'required',
            'string',
            'max:255',
        ],

        'serial_number' => [
    'nullable',
    'string',
    'max:255',
    'unique:assets,serial_number,' . $server->asset->id,
],

        'status' => [
            'required',
            'in:active,maintenance,retired',
        ],

        'location_id' => [
            'nullable',
            'exists:locations,id',
        ],

        'provider_id' => [
            'nullable',
            'exists:providers,id',
        ],

        'description' => [
            'nullable',
            'string',
        ],

        /*
        |--------------------------------------------------------------------------
        | SERVER INFORMATION
        |--------------------------------------------------------------------------
        */

        'hostname' => [
            'nullable',
            'string',
            'max:255',
        ],

        'vendor' => [
            'nullable',
            'string',
            'max:255',
        ],

        'model' => [
            'nullable',
            'string',
            'max:255',
        ],

        /*
        |--------------------------------------------------------------------------
        | COMPUTE
        |--------------------------------------------------------------------------
        */

        'cpu' => [
            'nullable',
            'string',
            'max:255',
        ],

        'cpu_cores' => [
            'nullable',
            'integer',
            'min:1',
        ],

        'ram' => [
            'nullable',
            'string',
            'max:100',
        ],

        'storage' => [
            'nullable',
            'string',
            'max:255',
        ],

        'raid' => [
            'nullable',
            'string',
            'max:100',
        ],

        /*
        |--------------------------------------------------------------------------
        | OPERATING SYSTEM
        |--------------------------------------------------------------------------
        */

        'os' => [
            'nullable',
            'string',
            'max:100',
        ],

        'os_version' => [
            'nullable',
            'string',
            'max:100',
        ],

        /*
        |--------------------------------------------------------------------------
        | NETWORK
        |--------------------------------------------------------------------------
        */

        'management_ip' => [
            'nullable',
            'ip',
        ],

        /*
        |--------------------------------------------------------------------------
        | PHYSICAL LOCATION
        |--------------------------------------------------------------------------
        */

        'rack' => [
            'nullable',
            'string',
            'max:100',
        ],

        'rack_u' => [
            'nullable',
            'string',
            'max:50',
        ],

        /*
        |--------------------------------------------------------------------------
        | OPERATIONAL
        |--------------------------------------------------------------------------
        */

        'operational_status' => [
            'nullable',
            'in:up,degraded,down',
        ],

        /*
        |--------------------------------------------------------------------------
        | NOTES
        |--------------------------------------------------------------------------
        */

        'notes' => [
            'nullable',
            'string',
        ],
    ]);

    DB::transaction(function () use ($validated, $server) {

        /*
        |--------------------------------------------------------------------------
        | UPDATE CORE ASSET
        |--------------------------------------------------------------------------
        */

        $asset = $server->asset;

        $asset->update([
            'asset_code' => $validated['asset_code'],
            'name' => $validated['asset_name'],
            'serial_number' => $validated['serial_number'] ?? null,
            'status' => $validated['status'],
            'location_id' => $validated['location_id'] ?? null,
            'provider_id' => $validated['provider_id'] ?? null,
            'description' => $validated['description'] ?? null,
        ]);

        /*
        |--------------------------------------------------------------------------
        | UPDATE SERVER DETAILS
        |--------------------------------------------------------------------------
        */

        $server->update([
            'hostname' => $validated['hostname'] ?? null,
            'vendor' => $validated['vendor'] ?? null,
            'model' => $validated['model'] ?? null,

            'cpu' => $validated['cpu'] ?? null,
            'cpu_cores' => $validated['cpu_cores'] ?? null,
            'ram' => $validated['ram'] ?? null,
            'storage' => $validated['storage'] ?? null,
            'raid' => $validated['raid'] ?? null,

            'os' => $validated['os'] ?? null,
            'os_version' => $validated['os_version'] ?? null,

            'management_ip' => $validated['management_ip'] ?? null,

            'rack' => $validated['rack'] ?? null,
            'rack_u' => $validated['rack_u'] ?? null,

            'operational_status' =>
                $validated['operational_status'] ?? null,

            'notes' => $validated['notes'] ?? null,
        ]);

        Activity::create([
    'user_id' => auth()->id(),
    'action' => 'updated',
    'module' => 'servers',
    'title' => 'Server updated',
    'description' => "Server {$asset->asset_code} ({$asset->name}) was updated.",
    'type' => 'info',
]);
    });

    return redirect()
        ->route('servers.index')
        ->with('success', 'Server successfully updated.');
}

    /**
     * Remove the specified server.
     */
    public function destroy(Server $server)
    {
        abort_if(session('netasset_demo', false), 403, 'Demo Workspace is read-only.');
        $this->authorizePermission('servers.delete');

        DB::transaction(function () use ($server) {

    $asset = $server->asset;

    Activity::create([
        'user_id' => auth()->id(),
        'action' => 'deleted',
        'module' => 'servers',
        'title' => 'Server deleted',
        'description' => "Server {$asset?->asset_code} ({$asset?->name}) was deleted.",
        'type' => 'danger',
    ]);

    $server->delete();

    if ($asset) {
        $asset->delete();
    }
});

        return redirect()
            ->route('servers.index')
            ->with('success', 'Server successfully deleted.');
    }
}
