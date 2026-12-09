<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Location;
use App\Models\Olt;
use App\Models\Provider;
use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OltController extends Controller
{
    /**
     * Display a listing of OLTs.
     */
    public function index()
    {
        $olts = Olt::with([
            'asset.location',
            'asset.provider',
        ])
            ->latest()
            ->get();

        $totalOlts = $olts->count();

        $activeOlts = $olts
            ->where('asset.status', 'active')
            ->count();

        $maintenanceOlts = $olts
            ->where('asset.status', 'maintenance')
            ->count();

        $retiredOlts = $olts
            ->where('asset.status', 'retired')
            ->count();

        $locations = Location::orderBy('name')->get();

        $providers = Provider::orderBy('name')->get();

        return view('olts.index', compact(
            'olts',
            'totalOlts',
            'activeOlts',
            'maintenanceOlts',
            'retiredOlts',
            'locations',
            'providers'
        ));
    }

    /**
     * Store a newly created OLT.
     */
    public function store(Request $request)
    {
        $this->authorizePermission('olts.create');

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
            | OLT INFORMATION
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

            'olt_type' => [
                'nullable',
                'string',
                'max:100',
            ],

            'pon_type' => [
                'nullable',
                'string',
                'max:100',
            ],

            'pon_port_count' => [
                'nullable',
                'integer',
                'min:1',
            ],

            'uplink_port_count' => [
                'nullable',
                'integer',
                'min:1',
            ],

            'software_version' => [
                'nullable',
                'string',
                'max:100',
            ],

            'firmware_version' => [
                'nullable',
                'string',
                'max:100',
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
                'in:up,down,maintenance',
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
                'asset_type' => 'olt',
                'serial_number' => $validated['serial_number'] ?? null,
                'status' => $validated['status'],
                'location_id' => $validated['location_id'] ?? null,
                'provider_id' => $validated['provider_id'] ?? null,
                'description' => $validated['description'] ?? null,
            ]);

            /*
            |--------------------------------------------------------------------------
            | CREATE OLT DETAILS
            |--------------------------------------------------------------------------
            */

            Olt::create([
                'asset_id' => $asset->id,

                'hostname' => $validated['hostname'] ?? null,
                'vendor' => $validated['vendor'] ?? null,
                'model' => $validated['model'] ?? null,
                'part_number' => $validated['part_number'] ?? null,

                'management_ip' => $validated['management_ip'] ?? null,
                'mac_address' => $validated['mac_address'] ?? null,

                'olt_type' => $validated['olt_type'] ?? null,
                'pon_type' => $validated['pon_type'] ?? null,

                'pon_port_count' =>
                    $validated['pon_port_count'] ?? null,

                'uplink_port_count' =>
                    $validated['uplink_port_count'] ?? null,

                'software_version' =>
                    $validated['software_version'] ?? null,

                'firmware_version' =>
                    $validated['firmware_version'] ?? null,

                'rack' => $validated['rack'] ?? null,
                'rack_u' => $validated['rack_u'] ?? null,

                'operational_status' =>
                    $validated['operational_status'] ?? null,

                'notes' => $validated['notes'] ?? null,
            ]);

            Activity::create([
    'user_id' => auth()->id(),
    'action' => 'created',
    'module' => 'OLT',
    'title' => 'OLT created',
    'description' => 'OLT "' . $validated['asset_name'] . '" was created.',
    'type' => 'success',
]);
        });

        return redirect()
            ->route('olts.index')
            ->with('success', 'OLT successfully created.');
    }

    /**
     * Display the specified OLT.
     */
    public function show(Olt $olt)
    {
        $olt->load([
            'asset.location',
            'asset.provider',
        ]);

        return response()->json($olt);
    }

    /**
     * Show the form for editing the specified OLT.
     */
    public function edit(Olt $olt)
    {
        $this->authorizePermission('olts.edit');

        $olt->load([
            'asset.location',
            'asset.provider',
        ]);

        return response()->json($olt);
    }

    /**
     * Update the specified OLT.
     */
    public function update(Request $request, Olt $olt)
    {
        $this->authorizePermission('olts.edit');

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
                'unique:assets,asset_code,' . $olt->asset->id,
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
    'unique:assets,serial_number,' . $olt->asset->id,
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
            | OLT INFORMATION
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

            'olt_type' => [
                'nullable',
                'string',
                'max:100',
            ],

            'pon_type' => [
                'nullable',
                'string',
                'max:100',
            ],

            'pon_port_count' => [
                'nullable',
                'integer',
                'min:1',
            ],

            'uplink_port_count' => [
                'nullable',
                'integer',
                'min:1',
            ],

            'software_version' => [
                'nullable',
                'string',
                'max:100',
            ],

            'firmware_version' => [
                'nullable',
                'string',
                'max:100',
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
                'in:up,down,maintenance',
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

        DB::transaction(function () use ($olt, $validated) {

            /*
            |--------------------------------------------------------------------------
            | UPDATE CORE ASSET
            |--------------------------------------------------------------------------
            */

            $olt->asset->update([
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
            | UPDATE OLT DETAILS
            |--------------------------------------------------------------------------
            */

            $olt->update([
                'hostname' => $validated['hostname'] ?? null,
                'vendor' => $validated['vendor'] ?? null,
                'model' => $validated['model'] ?? null,
                'part_number' => $validated['part_number'] ?? null,

                'management_ip' => $validated['management_ip'] ?? null,
                'mac_address' => $validated['mac_address'] ?? null,

                'olt_type' => $validated['olt_type'] ?? null,
                'pon_type' => $validated['pon_type'] ?? null,

                'pon_port_count' =>
                    $validated['pon_port_count'] ?? null,

                'uplink_port_count' =>
                    $validated['uplink_port_count'] ?? null,

                'software_version' =>
                    $validated['software_version'] ?? null,

                'firmware_version' =>
                    $validated['firmware_version'] ?? null,

                'rack' => $validated['rack'] ?? null,
                'rack_u' => $validated['rack_u'] ?? null,

                'operational_status' =>
                    $validated['operational_status'] ?? null,

                'notes' => $validated['notes'] ?? null,
            ]);

            Activity::create([
    'user_id' => auth()->id(),
    'action' => 'updated',
    'module' => 'OLT',
    'title' => 'OLT updated',
    'description' => 'OLT "' . $validated['asset_name'] . '" was updated.',
    'type' => 'info',
]);
        });

        return redirect()
            ->route('olts.index')
            ->with('success', 'OLT successfully updated.');
    }

    /**
     * Remove the specified OLT.
     */
    public function destroy(Olt $olt)
    {
        $this->authorizePermission('olts.delete');

        DB::transaction(function () use ($olt) {

            $asset = $olt->asset;

$assetName = $asset?->name ?? 'OLT';

$olt->delete();

if ($asset) {
    $asset->delete();
}

Activity::create([
    'user_id' => auth()->id(),
    'action' => 'deleted',
    'module' => 'OLT',
    'title' => 'OLT deleted',
    'description' => 'OLT "' . $assetName . '" was deleted.',
    'type' => 'danger',
]);
        });

        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'OLT successfully deleted.',
            ]);
        }

        return redirect()
            ->route('olts.index')
            ->with('success', 'OLT successfully deleted.');
    }

    /**
     * Enforce OLT permissions.
     *
     * Demo Workspace may preview protected controls and GET edit data,
     * while DemoAccess middleware blocks all write requests.
     */
    private function authorizePermission(string $permission): void
    {
        if (session('netasset_demo', false)) {
            return;
        }

        abort_unless(
            auth()->user()?->can($permission),
            403,
            'You do not have permission to perform this action.'
        );
    }

}
