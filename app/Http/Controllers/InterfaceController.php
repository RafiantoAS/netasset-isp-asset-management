<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\InterfaceModel;
use Illuminate\Http\Request;

class InterfaceController extends Controller
{
    /**
     * Display a listing of interfaces.
     */
    public function index()
    {
        $interfaces = InterfaceModel::latest()->get();

        $totalInterfaces = InterfaceModel::count();

        $upInterfaces = InterfaceModel::where(
            'status',
            'up'
        )->count();

        $downInterfaces = InterfaceModel::where(
            'status',
            'down'
        )->count();

        $disabledInterfaces = InterfaceModel::where(
            'status',
            'disabled'
        )->count();

        return view('interfaces.index', compact(
            'interfaces',
            'totalInterfaces',
            'upInterfaces',
            'downInterfaces',
            'disabledInterfaces'
        ));
    }

    /**
     * Show the form for creating a new interface.
     */
    public function create()
    {
        return view('interfaces.create');
    }

    /**
     * Store a newly created interface.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'asset_id' => [
                'nullable',
                'exists:assets,id',
            ],

            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'type' => [
                'nullable',
                'string',
                'max:100',
            ],

            'mac_address' => [
                'nullable',
                'string',
                'max:17',
                'regex:/^([0-9A-Fa-f]{2}:){5}[0-9A-Fa-f]{2}$/',
            ],

            'mtu' => [
                'nullable',
                'integer',
                'min:576',
                'max:9216',
            ],

            'status' => [
                'required',
                'in:up,down,disabled',
            ],

            'description' => [
                'nullable',
                'string',
            ],

            'notes' => [
                'nullable',
                'string',
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | CREATE INTERFACE
        |--------------------------------------------------------------------------
        */

        $interface = InterfaceModel::create($validated);

        /*
        |--------------------------------------------------------------------------
        | RECENT ACTIVITY
        |--------------------------------------------------------------------------
        */

        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'created',
            'module' => 'Interface',
            'title' => 'Interface created',
            'description' => "Interface {$interface->name} was created.",
            'type' => 'success',
        ]);

        return redirect()
            ->route('interfaces.index')
            ->with(
                'success',
                'Interface created successfully.'
            );
    }

    /**
     * Display the specified interface.
     */
    public function show(InterfaceModel $interface)
    {
        return view(
            'interfaces.show',
            compact('interface')
        );
    }

    /**
     * Show the form for editing the specified interface.
     */
    public function edit(InterfaceModel $interface)
    {
        return view(
            'interfaces.edit',
            compact('interface')
        );
    }

    /**
     * Update the specified interface.
     */
    public function update(
        Request $request,
        InterfaceModel $interface
    ) {
        $validated = $request->validate([
            'asset_id' => [
                'nullable',
                'exists:assets,id',
            ],

            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'type' => [
                'nullable',
                'string',
                'max:100',
            ],

            'mac_address' => [
                'nullable',
                'string',
                'max:17',
                'regex:/^([0-9A-Fa-f]{2}:){5}[0-9A-Fa-f]{2}$/',
            ],

            'mtu' => [
                'nullable',
                'integer',
                'min:576',
                'max:9216',
            ],

            'status' => [
                'required',
                'in:up,down,disabled',
            ],

            'description' => [
                'nullable',
                'string',
            ],

            'notes' => [
                'nullable',
                'string',
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | UPDATE INTERFACE
        |--------------------------------------------------------------------------
        */

        $interface->update($validated);

        /*
        |--------------------------------------------------------------------------
        | RECENT ACTIVITY
        |--------------------------------------------------------------------------
        */

        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'updated',
            'module' => 'Interface',
            'title' => 'Interface updated',
            'description' => "Interface {$interface->name} was updated.",
            'type' => 'info',
        ]);

        return redirect()
            ->route('interfaces.index')
            ->with(
                'success',
                'Interface updated successfully.'
            );
    }

    /**
     * Remove the specified interface.
     */
    public function destroy(InterfaceModel $interface)
    {
        /*
        |--------------------------------------------------------------------------
        | SAVE INFORMATION BEFORE DELETE
        |--------------------------------------------------------------------------
        */

        $interfaceName = $interface->name;

        /*
        |--------------------------------------------------------------------------
        | DELETE INTERFACE
        |--------------------------------------------------------------------------
        */

        $interface->delete();

        /*
        |--------------------------------------------------------------------------
        | RECENT ACTIVITY
        |--------------------------------------------------------------------------
        */

        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'deleted',
            'module' => 'Interface',
            'title' => 'Interface deleted',
            'description' => "Interface {$interfaceName} was deleted.",
            'type' => 'danger',
        ]);

        return redirect()
            ->route('interfaces.index')
            ->with(
                'success',
                'Interface deleted successfully.'
            );
    }
}