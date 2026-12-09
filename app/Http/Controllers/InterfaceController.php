<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\InterfaceModel;
use Illuminate\Http\Request;

class InterfaceController extends Controller
{
    private function authorizePermission(string $permission): void
    {
        abort_unless(auth()->user()?->can($permission), 403, 'You do not have permission to perform this action.');
    }

    public function index()
    {
        $this->authorizePermission('interfaces.view');
        $interfaces = InterfaceModel::latest()->get();
        $totalInterfaces = InterfaceModel::count();
        $upInterfaces = InterfaceModel::where('status', 'up')->count();
        $downInterfaces = InterfaceModel::where('status', 'down')->count();
        $disabledInterfaces = InterfaceModel::where('status', 'disabled')->count();

        return view('interfaces.index', compact('interfaces', 'totalInterfaces', 'upInterfaces', 'downInterfaces', 'disabledInterfaces'));
    }

    public function create()
    {
        $this->authorizePermission('interfaces.create');
        return view('interfaces.create');
    }

    public function store(Request $request)
    {
        $this->authorizePermission('interfaces.create');
        $validated = $request->validate([
            'asset_id' => ['nullable', 'exists:assets,id'],
            'name' => ['required', 'string', 'max:255'],
            'type' => ['nullable', 'string', 'max:100'],
            'mac_address' => ['nullable', 'string', 'max:17', 'regex:/^([0-9A-Fa-f]{2}:){5}[0-9A-Fa-f]{2}$/'],
            'mtu' => ['nullable', 'integer', 'min:576', 'max:9216'],
            'status' => ['required', 'in:up,down,disabled'],
            'description' => ['nullable', 'string'],
            'notes' => ['nullable', 'string'],
        ]);

        $interface = InterfaceModel::create($validated);
        Activity::create([
            'user_id' => auth()->id(), 'action' => 'created', 'module' => 'Interface',
            'title' => 'Interface created',
            'description' => "Interface {$interface->name} was created.", 'type' => 'success',
        ]);

        return redirect()->route('interfaces.index')->with('success', 'Interface created successfully.');
    }

    public function show(InterfaceModel $interface)
    {
        $this->authorizePermission('interfaces.view');
        return view('interfaces.show', compact('interface'));
    }

    public function edit(InterfaceModel $interface)
    {
        $this->authorizePermission('interfaces.edit');
        return view('interfaces.edit', compact('interface'));
    }

    public function update(Request $request, InterfaceModel $interface)
    {
        $this->authorizePermission('interfaces.edit');
        $validated = $request->validate([
            'asset_id' => ['nullable', 'exists:assets,id'],
            'name' => ['required', 'string', 'max:255'],
            'type' => ['nullable', 'string', 'max:100'],
            'mac_address' => ['nullable', 'string', 'max:17', 'regex:/^([0-9A-Fa-f]{2}:){5}[0-9A-Fa-f]{2}$/'],
            'mtu' => ['nullable', 'integer', 'min:576', 'max:9216'],
            'status' => ['required', 'in:up,down,disabled'],
            'description' => ['nullable', 'string'],
            'notes' => ['nullable', 'string'],
        ]);

        $interface->update($validated);
        Activity::create([
            'user_id' => auth()->id(), 'action' => 'updated', 'module' => 'Interface',
            'title' => 'Interface updated',
            'description' => "Interface {$interface->name} was updated.", 'type' => 'info',
        ]);

        return redirect()->route('interfaces.index')->with('success', 'Interface updated successfully.');
    }

    public function destroy(InterfaceModel $interface)
    {
        $this->authorizePermission('interfaces.delete');
        $interfaceName = $interface->name;
        $interface->delete();

        Activity::create([
            'user_id' => auth()->id(), 'action' => 'deleted', 'module' => 'Interface',
            'title' => 'Interface deleted',
            'description' => "Interface {$interfaceName} was deleted.", 'type' => 'danger',
        ]);

        return redirect()->route('interfaces.index')->with('success', 'Interface deleted successfully.');
    }
}
