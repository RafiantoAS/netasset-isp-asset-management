<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Vlan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\AppSetting;

class VlanController extends Controller
{
    /**
     * Display VLANs.
     */
    public function index()
    {
        $vlans = Vlan::orderBy('id', 'desc')->get();

        $totalVlans = Vlan::count();

        $activeVlans = Vlan::where(
            'status',
            'active'
        )->count();

        $inactiveVlans = Vlan::where(
            'status',
            'inactive'
        )->count();

        return view('vlans.index', compact(
            'vlans',
            'totalVlans',
            'activeVlans',
            'inactiveVlans'
        ));
    }

    /**
     * Store a new VLAN.
     */
    public function store(Request $request)
{
    $validator = Validator::make(
        $request->all(),
        $this->validationRules()
    );

    if ($validator->fails()) {
        return redirect()
            ->route('vlans.index')
            ->withErrors($validator)
            ->withInput()
            ->with('vlan_modal', 'add');
    }

    // Create VLAN terlebih dahulu
    $vlan = Vlan::create($validator->validated());

    // Catat ke Recent Activities
    Activity::create([
        'user_id' => auth()->id(),
        'action' => 'created',
        'module' => 'VLAN',
        'title' => 'VLAN created',
        'description' => "VLAN {$vlan->vlan_id} ({$vlan->name}) was created.",
        'type' => 'success',
    ]);

    return redirect()
        ->route('vlans.index')
        ->with(
            'success',
            'VLAN created successfully.'
        );
}

    /**
     * Update VLAN.
     */
    public function update(
        Request $request,
        Vlan $vlan
    ) {
        $validator = Validator::make(
            $request->all(),
            $this->validationRules($vlan->id)
        );

        if ($validator->fails()) {
            return redirect()
                ->route('vlans.index')
                ->withErrors($validator)
                ->withInput()
                ->with('vlan_modal', 'edit')
                ->with('edit_vlan_id', $vlan->id);
        }

        $vlan->update($validator->validated());

Activity::create([
    'user_id' => auth()->id(),
    'action' => 'updated',
    'module' => 'VLAN',
    'title' => 'VLAN updated',
    'description' => "VLAN {$vlan->vlan_id} ({$vlan->name}) was updated.",
    'type' => 'info',
]);

        return redirect()
            ->route('vlans.index')
            ->with(
                'success',
                'VLAN updated successfully.'
            );
    }

    /**
     * Delete VLAN.
     */
    public function destroy(Vlan $vlan)
{
    $vlanId = $vlan->vlan_id;
    $name = $vlan->name;

    $vlan->delete();

    Activity::create([
        'user_id' => auth()->id(),
        'action' => 'deleted',
        'module' => 'VLAN',
        'title' => 'VLAN deleted',
        'description' => "VLAN {$vlanId} ({$name}) was deleted.",
        'type' => 'danger',
    ]);

    return redirect()
        ->route('vlans.index')
        ->with(
            'success',
            'VLAN deleted successfully.'
        );
}

    /**
     * VLAN validation rules.
     */
    /**
 * VLAN validation rules.
 */
private function validationRules(?int $vlanId = null): array
{
    $minimumVlan = (int) (
        AppSetting::where('key', 'minimumVlan')->value('value') ?? 1
    );

    $maximumVlan = (int) (
        AppSetting::where('key', 'maximumVlan')->value('value') ?? 4094
    );

    $uniqueRule = 'unique:vlans,vlan_id';

    if ($vlanId !== null) {
        $uniqueRule .= ',' . $vlanId;
    }

    return [
        'vlan_id' => [
            'required',
            'integer',
            'min:' . $minimumVlan,
            'max:' . $maximumVlan,
            $uniqueRule,
        ],

        'name' => [
            'required',
            'string',
            'max:255',
        ],

        'description' => [
            'nullable',
            'string',
        ],

        'network' => [
            'nullable',
            'string',
            'max:255',
        ],

        'gateway' => [
            'nullable',
            'string',
            'max:255',
        ],

        'status' => [
            'required',
            'in:active,inactive',
        ],

        'notes' => [
            'nullable',
            'string',
        ],
    ];
}
}
