<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\IpAddress;
use App\Models\IpPool;
use Illuminate\Http\Request;

class IpAddressController extends Controller
{
    private function authorizePermission(string $permission): void
    {
        // Demo Workspace may preview read-only forms and controls.
        // Actual write requests are blocked by DemoAccess middleware.
        if (session('netasset_demo', false)) {
            return;
        }

        abort_unless(
            auth()->user()?->can($permission),
            403,
            'You do not have permission to perform this action.'
        );
    }

    public function index()
    {
        $this->authorizePermission('ip-addresses.view');

        $ipAddresses = IpAddress::with('ipPool')->orderBy('id', 'desc')->get();
        $ipPools = IpPool::orderBy('name')->get();
        $totalIpAddresses = IpAddress::count();
        $availableIpAddresses = IpAddress::where('status', 'available')->count();
        $assignedIpAddresses = IpAddress::where('status', 'assigned')->count();
        $reservedIpAddresses = IpAddress::where('status', 'reserved')->count();
        $disabledIpAddresses = IpAddress::where('status', 'disabled')->count();

        return view('ip-addresses.index', compact(
            'ipAddresses', 'ipPools', 'totalIpAddresses',
            'availableIpAddresses', 'assignedIpAddresses',
            'reservedIpAddresses', 'disabledIpAddresses'
        ));
    }

    public function create()
    {
        $this->authorizePermission('ip-addresses.create');

        $ipPools = IpPool::orderBy('name')->get();
        return view('ip-addresses.create', compact('ipPools'));
    }

    public function store(Request $request)
    {
        $this->authorizePermission('ip-addresses.create');

        $validated = $request->validate([
            'ip_pool_id' => ['nullable', 'integer', 'exists:ip_pools,id'],
            'address' => ['required', 'string', 'max:45', 'unique:ip_addresses,address'],
            'status' => ['required', 'in:available,assigned,reserved,disabled'],
            'assigned_asset_id' => ['nullable', 'integer'],
            'hostname' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'notes' => ['nullable', 'string'],
        ]);

        $ipAddress = IpAddress::create($validated);

        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'created',
            'module' => 'IP Address',
            'title' => 'IP Address created',
            'description' => "IP Address {$ipAddress->address} was created.",
            'type' => 'success',
        ]);

        return redirect()->route('ip-addresses.index')->with('success', 'IP Address created successfully.');
    }

    public function show(IpAddress $ipAddress)
    {
        $this->authorizePermission('ip-addresses.view');
        $ipAddress->load('ipPool');
        return response()->json($ipAddress);
    }

    public function edit(IpAddress $ipAddress)
    {
        $this->authorizePermission('ip-addresses.edit');

        $ipAddress->load('ipPool');
        $ipPools = IpPool::orderBy('name')->get();

        return response()->json([
            'ipAddress' => $ipAddress,
            'ipPools' => $ipPools,
        ]);
    }

    public function update(Request $request, IpAddress $ipAddress)
    {
        $this->authorizePermission('ip-addresses.edit');

        $validated = $request->validate([
            'ip_pool_id' => ['nullable', 'integer', 'exists:ip_pools,id'],
            'address' => ['required', 'string', 'max:45', 'unique:ip_addresses,address,' . $ipAddress->id],
            'status' => ['required', 'in:available,assigned,reserved,disabled'],
            'assigned_asset_id' => ['nullable', 'integer'],
            'hostname' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'notes' => ['nullable', 'string'],
        ]);

        $ipAddress->update($validated);

        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'updated',
            'module' => 'IP Address',
            'title' => 'IP Address updated',
            'description' => "IP Address {$ipAddress->address} was updated.",
            'type' => 'info',
        ]);

        return redirect()->route('ip-addresses.index')->with('success', 'IP Address updated successfully.');
    }

    public function destroy(IpAddress $ipAddress)
    {
        $this->authorizePermission('ip-addresses.delete');

        $address = $ipAddress->address;
        $ipAddress->delete();

        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'deleted',
            'module' => 'IP Address',
            'title' => 'IP Address deleted',
            'description' => "IP Address {$address} was deleted.",
            'type' => 'danger',
        ]);

        return redirect()->route('ip-addresses.index')->with('success', 'IP Address deleted successfully.');
    }
}
