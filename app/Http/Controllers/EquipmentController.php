<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Equipment;
use App\Models\Location;
use App\Models\Provider;
use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EquipmentController extends Controller
{

    /**
     * Ensure the authenticated user has the requested equipment permission.
     */
    private function authorizePermission(string $permission): void
    {
        // Demo Workspace may preview all controls; DemoAccess middleware
        // separately blocks every non-read-only HTTP request.
        if (session('netasset_demo', false)) {
            return;
        }

        abort_unless(
            auth()->user()?->can($permission),
            403,
            'You do not have permission to perform this action.'
        );
    }

    /**
     * Display a listing of equipment.
     */
    public function index()
    {
        $this->authorizePermission('equipments.view');
        $equipments = Equipment::with([
            'asset.location',
            'asset.provider',
        ])
            ->latest()
            ->get();

        $totalEquipments = $equipments->count();

        $activeEquipments = $equipments
            ->where('asset.status', 'active')
            ->count();

        $maintenanceEquipments = $equipments
            ->where('asset.status', 'maintenance')
            ->count();

        $retiredEquipments = $equipments
            ->where('asset.status', 'retired')
            ->count();

        $locations = Location::orderBy('name')->get();

        $providers = Provider::orderBy('name')->get();

        return view('equipments.index', compact(
            'equipments',
            'totalEquipments',
            'activeEquipments',
            'maintenanceEquipments',
            'retiredEquipments',
            'locations',
            'providers'
        ));
    }

    /**
     * Store a newly created equipment.
     */
    public function store(Request $request)
    {
        $this->authorizePermission('equipments.create');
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
            | EQUIPMENT INFORMATION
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

            'equipment_type' => [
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
                'asset_type' => 'equipment',
                'serial_number' => $validated['serial_number'] ?? null,
                'status' => $validated['status'],
                'location_id' => $validated['location_id'] ?? null,
                'provider_id' => $validated['provider_id'] ?? null,
                'description' => $validated['description'] ?? null,
            ]);

            /*
            |--------------------------------------------------------------------------
            | CREATE EQUIPMENT DETAILS
            |--------------------------------------------------------------------------
            */

            Equipment::create([
                'asset_id' => $asset->id,

                'hostname' => $validated['hostname'] ?? null,
                'vendor' => $validated['vendor'] ?? null,
                'model' => $validated['model'] ?? null,
                'part_number' => $validated['part_number'] ?? null,

                'management_ip' => $validated['management_ip'] ?? null,
                'mac_address' => $validated['mac_address'] ?? null,

                'equipment_type' => $validated['equipment_type'] ?? null,

                'rack' => $validated['rack'] ?? null,
                'rack_u' => $validated['rack_u'] ?? null,

                'operational_status' =>
                    $validated['operational_status'] ?? null,

                'notes' => $validated['notes'] ?? null,
            ]);

            Activity::create([
    'user_id' => auth()->id(),
    'action' => 'created',
    'module' => 'Equipment',
    'title' => 'Equipment created',
    'description' => 'Equipment "' . $validated['asset_name'] . '" was created.',
    'type' => 'success',
]);
        });

        return redirect()
            ->route('equipments.index')
            ->with('success', 'Equipment successfully created.');
    }

    /**
     * Display the specified equipment.
     */
    public function show(Equipment $equipment)
    {
        $this->authorizePermission('equipments.view');
        $equipment->load([
            'asset.location',
            'asset.provider',
        ]);

        return response()->json($equipment);
    }

    /**
     * Show the form for editing the specified equipment.
     */
    public function edit(Equipment $equipment)
    {
        $this->authorizePermission('equipments.edit');
        $equipment->load([
            'asset.location',
            'asset.provider',
        ]);

        return response()->json($equipment);
    }

    /**
     * Update the specified equipment.
     */
    public function update(Request $request, Equipment $equipment)
    {
        $this->authorizePermission('equipments.edit');
        $validated = $request->validate([
            'asset_code' => [
                'required',
                'string',
                'max:100',
                'unique:assets,asset_code,' . $equipment->asset->id,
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

            'equipment_type' => [
                'nullable',
                'string',
                'max:100',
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

            'operational_status' => [
                'nullable',
                'in:up,down,maintenance',
            ],

            'notes' => [
                'nullable',
                'string',
            ],
        ]);

        DB::transaction(function () use ($equipment, $validated) {

            /*
            |--------------------------------------------------------------------------
            | UPDATE CORE ASSET
            |--------------------------------------------------------------------------
            */

            $equipment->asset->update([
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
            | UPDATE EQUIPMENT DETAILS
            |--------------------------------------------------------------------------
            */

            $equipment->update([
                'hostname' => $validated['hostname'] ?? null,
                'vendor' => $validated['vendor'] ?? null,
                'model' => $validated['model'] ?? null,
                'part_number' => $validated['part_number'] ?? null,

                'management_ip' => $validated['management_ip'] ?? null,
                'mac_address' => $validated['mac_address'] ?? null,

                'equipment_type' =>
                    $validated['equipment_type'] ?? null,

                'rack' => $validated['rack'] ?? null,
                'rack_u' => $validated['rack_u'] ?? null,

                'operational_status' =>
                    $validated['operational_status'] ?? null,

                'notes' => $validated['notes'] ?? null,
            ]);

            Activity::create([
    'user_id' => auth()->id(),
    'action' => 'updated',
    'module' => 'Equipment',
    'title' => 'Equipment updated',
    'description' => 'Equipment "' . $validated['asset_name'] . '" was updated.',
    'type' => 'info',
]);
        });

        return redirect()
            ->route('equipments.index')
            ->with('success', 'Equipment successfully updated.');
    }

    /**
     * Remove the specified equipment.
     */
    public function destroy(Equipment $equipment)
    {
        $this->authorizePermission('equipments.delete');
        DB::transaction(function () use ($equipment) {

            $asset = $equipment->asset;

$assetName = $asset?->name ?? 'Equipment';

$equipment->delete();

if ($asset) {
    $asset->delete();
}

Activity::create([
    'user_id' => auth()->id(),
    'action' => 'deleted',
    'module' => 'Equipment',
    'title' => 'Equipment deleted',
    'description' => 'Equipment "' . $assetName . '" was deleted.',
    'type' => 'danger',
]);
        });

        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Equipment successfully deleted.',
            ]);
        }

        return redirect()
            ->route('equipments.index')
            ->with('success', 'Equipment successfully deleted.');
    }
}
