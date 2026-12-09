<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Router;
use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class RouterController extends Controller
{
    /**
     * Stop requests from users who do not have the required permission.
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
     * Display a listing of routers.
     */
    public function index()
    {
        $this->authorizePermission('routers.view');

        $routers = Router::with([
            'asset.location',
            'asset.provider',
        ])
            ->orderByDesc('routers.id')
            ->get();

        $totalRouters = $routers->count();

        $activeRouters = $routers
    ->where('asset.status', 'active')
    ->count();

$maintenanceRouters = $routers
    ->where('asset.status', 'maintenance')
    ->count();

$retiredRouters = $routers
    ->where('asset.status', 'retired')
    ->count();

        $locations = \App\Models\Location::orderBy('name')->get();

        $providers = \App\Models\Provider::orderBy('name')->get();

        return view('routers.index', compact(
            'routers',
            'totalRouters',
            'activeRouters',
            'maintenanceRouters',
            'retiredRouters',
            'locations',
            'providers'
        ));
    }

    /**
     * Show the form for creating a new router.
     *
     * Router uses a modal.
     */
    public function create()
    {
        $this->authorizePermission('routers.create');

        return redirect()->route('routers.index');
    }

    /**
     * Store a newly created router.
     */
    public function store(Request $request)
    {
        $this->authorizePermission('routers.create');


    $requireUniqueAssetCode = $this->settingEnabled('requireUniqueAssetCode');
        $validated = $request->validate([
            // =========================
            // ASSET INFORMATION
            // =========================

            'asset_code' => [
    'required',
    'string',
    'max:50',
    ...($requireUniqueAssetCode ? ['unique:assets,asset_code'] : []),
],

            'name' => [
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
                'in:planned,active,maintenance,retired',
            ],

            'location_id' => [
                'nullable',
                'integer',
                'exists:locations,id',
            ],

            'provider_id' => [
                'nullable',
                'integer',
                'exists:providers,id',
            ],

            'description' => [
                'nullable',
                'string',
            ],

            // =========================
            // ROUTER INFORMATION
            // =========================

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

            'part_number' => [
                'nullable',
                'string',
                'max:255',
            ],

            'management_ip' => [
                'nullable',
                'ip',
            ],

            'mac_address' => [
                'nullable',
                'string',
                'max:17',
            ],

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

            'router_role' => [
                'required',
                'string',
                'max:100',
            ],

            'operational_status' => [
                'required',
                'in:up,down,maintenance',
            ],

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

            'notes' => [
                'nullable',
                'string',
            ],
        ]);

        $asset = DB::transaction(function () use ($validated) {

    $asset = Asset::create([
        'asset_code' => $validated['asset_code'],
        'name' => $validated['name'],
        'asset_class' => 'physical',
        'asset_type' => 'router',
        'serial_number' => $validated['serial_number'] ?? null,
        'status' => $validated['status'],
        'location_id' => $validated['location_id'] ?? null,
        'provider_id' => $validated['provider_id'] ?? null,
        'description' => $validated['description'] ?? null,
    ]);

    Router::create([
        'asset_id' => $asset->id,

        'hostname' => $validated['hostname'] ?? null,
        'vendor' => $validated['vendor'] ?? null,
        'model' => $validated['model'] ?? null,
        'part_number' => $validated['part_number'] ?? null,

        'management_ip' =>
            $validated['management_ip'] ?? null,

        'mac_address' =>
            $validated['mac_address'] ?? null,

        'rack' => $validated['rack'] ?? null,
        'rack_u' => $validated['rack_u'] ?? null,

        'router_role' => $validated['router_role'],

        'operational_status' =>
            $validated['operational_status'],

        'os' => $validated['os'] ?? null,
        'os_version' => $validated['os_version'] ?? null,

        'notes' => $validated['notes'] ?? null,
    ]);

    return $asset;
});

        if ($this->settingEnabled('enableAssetAudit')) {
            Activity::create([
                'user_id' => auth()->id(),
                'action' => 'created',
                'module' => 'Router',
                'title' => 'Router Created',
                'description' => "Router {$asset->asset_code} was created.",
                'type' => 'created',
            ]);
        }

        return redirect()
            ->route('routers.index')
            ->with('success', 'Router successfully created.');
    }

    /**
     * Display the specified router.
     *
     * Router uses a modal.
     */
    public function show(string $id)
    {
        $this->authorizePermission('routers.view');

        return redirect()->route('routers.index');
    }

    /**
     * Show the form for editing the specified router.
     *
     * Router uses an edit modal.
     */
    public function edit(string $id)
    {
        $this->authorizePermission('routers.edit');

        return redirect()->route('routers.index');
    }

    /**
     * Update the specified router.
     */
    public function update(Request $request, string $id)
    {
        $this->authorizePermission('routers.edit');

        $router = Router::with('asset')->findOrFail($id);

        $asset = $router->asset;
        $requireUniqueAssetCode = $this->settingEnabled('requireUniqueAssetCode');

        $validated = $request->validate([
            // =========================
            // ASSET INFORMATION
            // =========================

            'asset_code' => [
    'required',
    'string',
    'max:50',
    ...($requireUniqueAssetCode
        ? [Rule::unique('assets', 'asset_code')->ignore($asset->id)]
        : []),
],

            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'serial_number' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('assets', 'serial_number')
                    ->ignore($asset->id),
            ],

            'status' => [
                'required',
                'in:planned,active,maintenance,retired',
            ],

            'location_id' => [
                'nullable',
                'integer',
                'exists:locations,id',
            ],

            'provider_id' => [
                'nullable',
                'integer',
                'exists:providers,id',
            ],

            'description' => [
                'nullable',
                'string',
            ],

            // =========================
            // ROUTER INFORMATION
            // =========================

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

            'part_number' => [
                'nullable',
                'string',
                'max:255',
            ],

            'management_ip' => [
                'nullable',
                'ip',
            ],

            'mac_address' => [
                'nullable',
                'string',
                'max:17',
            ],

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

            'router_role' => [
                'required',
                'string',
                'max:100',
            ],

            'operational_status' => [
                'required',
                'in:up,down,maintenance',
            ],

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

            'notes' => [
                'nullable',
                'string',
            ],
        ]);

        DB::transaction(function () use (
            $validated,
            $router,
            $asset
        ) {
            $asset->update([
                'asset_code' => $validated['asset_code'],
                'name' => $validated['name'],
                'asset_class' => 'physical',
                'asset_type' => 'router',
                'serial_number' =>
                    $validated['serial_number'] ?? null,
                'status' => $validated['status'],
                'location_id' =>
                    $validated['location_id'] ?? null,
                'provider_id' =>
                    $validated['provider_id'] ?? null,
                'description' =>
                    $validated['description'] ?? null,
            ]);

            $router->update([
                'hostname' =>
                    $validated['hostname'] ?? null,

                'vendor' =>
                    $validated['vendor'] ?? null,

                'model' =>
                    $validated['model'] ?? null,

                'part_number' =>
                    $validated['part_number'] ?? null,

                'management_ip' =>
                    $validated['management_ip'] ?? null,

                'mac_address' =>
                    $validated['mac_address'] ?? null,

                'rack' =>
                    $validated['rack'] ?? null,

                'rack_u' =>
                    $validated['rack_u'] ?? null,

                'router_role' =>
                    $validated['router_role'],

                'operational_status' =>
                    $validated['operational_status'],

                'os' =>
                    $validated['os'] ?? null,

                'os_version' =>
                    $validated['os_version'] ?? null,

                'notes' =>
                    $validated['notes'] ?? null,
            ]);
        });

             if ($this->settingEnabled('enableAssetAudit')) {
            Activity::create([
                'user_id' => auth()->id(),
                'action' => 'updated',
                'module' => 'Router',
                'title' => 'Router Updated',
                'description' => "Router {$asset->asset_code} was updated.",
                'type' => 'updated',
            ]);
        }

        return redirect()
            ->route('routers.index')
            ->with('success', 'Router successfully updated.');
    }

    /**
     * Remove the specified router.
     */
    public function destroy(string $id)
{
    $this->authorizePermission('routers.delete');


    $router = Router::with('asset')->findOrFail($id);

    $asset = $router->asset;

    $assetCode = $asset?->asset_code ?? "Router #{$id}";

    DB::transaction(function () use ($router, $asset) {

        $router->delete();

        if ($asset) {
            $asset->delete();
        }
    });

       if ($this->settingEnabled('enableAssetAudit')) {
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'deleted',
            'module' => 'Router',
            'title' => 'Router Deleted',
            'description' => "Router {$assetCode} was deleted.",
            'type' => 'deleted',
        ]);
    }

    return redirect()
        ->route('routers.index')
        ->with('success', 'Router successfully deleted.');
}

private function settingEnabled(string $key, bool $default = true): bool
{
    $value = DB::table('app_settings')
        ->where('key', $key)
        ->value('value');

    return filter_var(
        $value ?? ($default ? '1' : '0'),
        FILTER_VALIDATE_BOOLEAN
    );
}
}
