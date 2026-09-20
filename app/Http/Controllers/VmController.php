<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Vm;
use Illuminate\Http\Request;

class VmController extends Controller
{
    /**
     * Display a listing of VMs.
     */
    public function index(Request $request)
    {
        $vms = Vm::latest()->get();

        $totalVms = Vm::count();

        $runningVms = Vm::where(
            'status',
            'running'
        )->count();

        $stoppedVms = Vm::where(
            'status',
            'stopped'
        )->count();

        $suspendedVms = Vm::where(
            'status',
            'suspended'
        )->count();

        $disabledVms = Vm::where(
            'status',
            'disabled'
        )->count();

        return view('vms.index', compact(
            'vms',
            'totalVms',
            'runningVms',
            'stoppedVms',
            'suspendedVms',
            'disabledVms'
        ));
    }

    /**
     * Show the form for creating a new VM.
     */
    public function create()
    {
        return view('vms.create');
    }

    /**
     * Store a newly created VM.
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

            'hostname' => [
                'nullable',
                'string',
                'max:255',
            ],

            'ip_address' => [
                'nullable',
                'ip',
            ],

            'operating_system' => [
                'nullable',
                'string',
                'max:255',
            ],

            'vcpus' => [
                'nullable',
                'integer',
                'min:1',
            ],

            'memory_mb' => [
                'nullable',
                'integer',
                'min:1',
            ],

            'storage_gb' => [
                'nullable',
                'integer',
                'min:1',
            ],

            'status' => [
                'required',
                'in:running,stopped,suspended,disabled',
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
        | CREATE VM
        |--------------------------------------------------------------------------
        */

        $vm = Vm::create($validated);

        /*
        |--------------------------------------------------------------------------
        | RECENT ACTIVITY
        |--------------------------------------------------------------------------
        */

        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'created',
            'module' => 'VM',
            'title' => 'VM created',
            'description' => "VM {$vm->name} was created.",
            'type' => 'success',
        ]);

        return redirect()
            ->route('vms.index')
            ->with(
                'success',
                'VM created successfully.'
            );
    }

    /**
     * Display the specified VM.
     */
    public function show(Vm $vm)
    {
        return view(
            'vms.show',
            compact('vm')
        );
    }

    /**
     * Show the form for editing the specified VM.
     */
    public function edit(Vm $vm)
    {
        return view(
            'vms.edit',
            compact('vm')
        );
    }

    /**
     * Update the specified VM.
     */
    public function update(
        Request $request,
        Vm $vm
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

            'hostname' => [
                'nullable',
                'string',
                'max:255',
            ],

            'ip_address' => [
                'nullable',
                'ip',
            ],

            'operating_system' => [
                'nullable',
                'string',
                'max:255',
            ],

            'vcpus' => [
                'nullable',
                'integer',
                'min:1',
            ],

            'memory_mb' => [
                'nullable',
                'integer',
                'min:1',
            ],

            'storage_gb' => [
                'nullable',
                'integer',
                'min:1',
            ],

            'status' => [
                'required',
                'in:running,stopped,suspended,disabled',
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
        | UPDATE VM
        |--------------------------------------------------------------------------
        */

        $vm->update($validated);

        /*
        |--------------------------------------------------------------------------
        | RECENT ACTIVITY
        |--------------------------------------------------------------------------
        */

        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'updated',
            'module' => 'VM',
            'title' => 'VM updated',
            'description' => "VM {$vm->name} was updated.",
            'type' => 'info',
        ]);

        return redirect()
            ->route('vms.index')
            ->with(
                'success',
                'VM updated successfully.'
            );
    }

    /**
     * Remove the specified VM.
     */
    public function destroy(Vm $vm)
    {
        /*
        |--------------------------------------------------------------------------
        | SAVE INFORMATION BEFORE DELETE
        |--------------------------------------------------------------------------
        */

        $vmName = $vm->name;

        /*
        |--------------------------------------------------------------------------
        | DELETE VM
        |--------------------------------------------------------------------------
        */

        $vm->delete();

        /*
        |--------------------------------------------------------------------------
        | RECENT ACTIVITY
        |--------------------------------------------------------------------------
        */

        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'deleted',
            'module' => 'VM',
            'title' => 'VM deleted',
            'description' => "VM {$vmName} was deleted.",
            'type' => 'danger',
        ]);

        return redirect()
            ->route('vms.index')
            ->with(
                'success',
                'VM deleted successfully.'
            );
    }
}