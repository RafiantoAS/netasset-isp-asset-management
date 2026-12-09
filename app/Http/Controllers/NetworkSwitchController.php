<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Location;
use App\Models\NetworkSwitch;
use App\Models\Provider;
use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class NetworkSwitchController extends Controller
{
    /**
     * Ensure the authenticated user has the required Switch permission.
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
     * Display a listing of switches.
     */
    public function index()
    {
        $this->authorizePermission('switches.view');

        $switches = NetworkSwitch::with([
    'asset.location',
    'asset.provider',
])
    ->orderByDesc('id')
    ->get();

        $totalSwitches = $switches->count();

        $activeSwitches = $switches
            ->where('asset.status', 'active')
            ->count();

        $maintenanceSwitches = $switches
            ->where('asset.status', 'maintenance')
            ->count();

        $retiredSwitches = $switches
            ->where('asset.status', 'retired')
            ->count();

        $locations = Location::orderBy('name')->get();

        $providers = Provider::orderBy('name')->get();

        return view('switches.index', compact(
            'switches',
            'totalSwitches',
            'activeSwitches',
            'maintenanceSwitches',
            'retiredSwitches',
            'locations',
            'providers'
        ));
    }


    /**
     * Show the form for creating a new switch.
     *
     * Switch uses a modal.
     */
    public function create()
    {
        $this->authorizePermission('switches.create');

        return redirect()->route('switches.index');
    }


    /**
     * Store a newly created switch.
     */
    public function store(Request $request)
    {
        $this->authorizePermission('switches.create');

        $validated = $request->validate([

            // ==========================================================
            // ASSET INFORMATION
            // ==========================================================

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


            // ==========================================================
            // SWITCH INFORMATION
            // ==========================================================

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
                'max:50',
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

            'switch_role' => [
                'nullable',
                'in:core,distribution,access,edge',
            ],

            'operational_status' => [
                'nullable',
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


        DB::transaction(function () use ($validated) {

            // ==========================================================
            // CREATE CORE ASSET
            // ==========================================================

            $asset = Asset::create([
                'asset_code' => $validated['asset_code'],
                'name' => $validated['asset_name'],
                'asset_class' => 'physical',
                'asset_type' => 'switch',
                'serial_number' => $validated['serial_number'] ?? null,
                'status' => $validated['status'],
                'location_id' => $validated['location_id'] ?? null,
                'provider_id' => $validated['provider_id'] ?? null,
                'description' => $validated['description'] ?? null,
            ]);


            // ==========================================================
            // CREATE SWITCH DETAILS
            // ==========================================================

            $switch = NetworkSwitch::create([
                'asset_id' => $asset->id,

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

                'switch_role' =>
                    $validated['switch_role'] ?? null,

                'operational_status' =>
                    $validated['operational_status'] ?? null,

                'os' =>
                    $validated['os'] ?? null,

                'os_version' =>
                    $validated['os_version'] ?? null,

                'notes' =>
                    $validated['notes'] ?? null,
            ]);

            Activity::create([
                'user_id' => auth()->id(),
                'action' => 'created',
                'module' => 'switches',
                'title' => 'Switch created',
                'description' => "Switch {$asset->asset_code} ({$asset->name}) was created.",
                'type' => 'success',
            ]);
        });


        return redirect()
            ->route('switches.index')
            ->with('success', 'Switch successfully created.');
    }


    /**
     * Display the specified switch.
     *
     * Switch uses a modal.
     */
   public function show(NetworkSwitch $switch)
{
    $this->authorizePermission('switches.view');

    $switch->load([
        'asset.location',
        'asset.provider',
    ]);

    return response()->json($switch);
}


    /**
     * Show the form for editing the specified switch.
     *
     * Switch uses an edit modal.
     */
    public function edit(NetworkSwitch $switch)
{
    $this->authorizePermission('switches.edit');

    $switch->load([
        'asset.location',
        'asset.provider',
    ]);

    return response()->json($switch);
}

    /**
     * Update the specified switch.
     */
    public function update(Request $request, NetworkSwitch $switch)
    {
        $this->authorizePermission('switches.edit');

        $switch->load('asset');

        $asset = $switch->asset;

        $validated = $request->validate([

            // ==========================================================
            // ASSET INFORMATION
            // ==========================================================

            'asset_code' => [
    'required',
    'string',
    'max:100',
    Rule::unique('assets', 'asset_code')
        ->ignore($switch->asset->id),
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
                Rule::unique('assets', 'serial_number')
                    ->ignore($asset->id),
            ],

            'status' => [
                'required',
                'in:active,maintenance,retired',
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


            // ==========================================================
            // SWITCH INFORMATION
            // ==========================================================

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
                'max:50',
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

            'switch_role' => [
                'nullable',
                'in:core,distribution,access,edge',
            ],

            'operational_status' => [
                'nullable',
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
            $switch,
            $asset
        ) {

            // ==========================================================
            // UPDATE CORE ASSET
            // ==========================================================
$asset->update([
    'asset_code' => $validated['asset_code'],
    'name' => $validated['asset_name'],
    'asset_class' => 'physical',
    'asset_type' => 'switch',
    'serial_number' => $validated['serial_number'] ?? null,
    'status' => $validated['status'],
    'location_id' => $validated['location_id'] ?? null,
    'provider_id' => $validated['provider_id'] ?? null,
    'description' => $validated['description'] ?? null,
]);


            // ==========================================================
            // UPDATE SWITCH DETAILS
            // ==========================================================

            $switch->update([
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

                'switch_role' =>
                    $validated['switch_role'] ?? null,

                'operational_status' =>
                    $validated['operational_status'] ?? null,

                'os' =>
                    $validated['os'] ?? null,

                'os_version' =>
                    $validated['os_version'] ?? null,

                'notes' =>
                    $validated['notes'] ?? null,
            ]);

            Activity::create([
    'user_id' => auth()->id(),
    'action' => 'updated',
    'module' => 'switches',
    'title' => 'Switch updated',
    'description' => "Switch {$asset->asset_code} ({$asset->name}) was updated.",
    'type' => 'info',
]);
        });


        return redirect()
            ->route('switches.index')
            ->with('success', 'Switch successfully updated.');
    }


    /**
     * Remove the specified switch.
     */
    public function destroy(NetworkSwitch $switch)
    {
        $this->authorizePermission('switches.delete');

        DB::transaction(function () use ($switch) {

            $asset = $switch->asset;

            Activity::create([
    'user_id' => auth()->id(),
    'action' => 'deleted',
    'module' => 'switches',
    'title' => 'Switch deleted',
    'description' => "Switch {$asset?->asset_code} ({$asset?->name}) was deleted.",
    'type' => 'danger',
]);

            $switch->delete();

            if ($asset) {
                $asset->delete();
            }
        });


        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Switch successfully deleted.',
            ]);
        }


        return redirect()
            ->route('switches.index')
            ->with('success', 'Switch successfully deleted.');
    }
}
