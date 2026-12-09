<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\IpPool;
use Illuminate\Http\Request;

class IpPoolController extends Controller
{
    private function authorizePermission(string $permission): void
    {
        abort_unless(auth()->user()?->can($permission), 403, 'You do not have permission to perform this action.');
    }

    public function index()
    {
        $this->authorizePermission('ip-pools.view');

        $ipPools = IpPool::orderBy('id', 'desc')->get();
        $totalIpPools = IpPool::count();
        $activeIpPools = IpPool::where('status', 'active')->count();
        $inactiveIpPools = IpPool::where('status', 'inactive')->count();
        $exhaustedIpPools = IpPool::where('status', 'exhausted')->count();

        return view('ip-pools.index', compact(
            'ipPools', 'totalIpPools', 'activeIpPools',
            'inactiveIpPools', 'exhaustedIpPools'
        ));
    }

    public function create()
    {
        $this->authorizePermission('ip-pools.create');
        return view('ip-pools.create');
    }

    public function store(Request $request)
    {
        $this->authorizePermission('ip-pools.create');

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'cidr' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'gateway' => ['nullable', 'string', 'max:255'],
            'dns_servers' => ['nullable', 'string'],
            'vlan_id' => ['nullable', 'integer'],
            'status' => ['required', 'in:active,inactive,exhausted'],
            'notes' => ['nullable', 'string'],
        ]);

        $ipPool = IpPool::create($validated);

        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'created',
            'module' => 'IP Pool',
            'title' => 'IP Pool created',
            'description' => "IP Pool {$ipPool->name} was created.",
            'type' => 'success',
        ]);

        return redirect()->route('ip-pools.index')->with('success', 'IP Pool created successfully.');
    }

    public function show(IpPool $ipPool)
    {
        $this->authorizePermission('ip-pools.view');
        return response()->json($ipPool);
    }

    public function edit(IpPool $ipPool)
    {
        $this->authorizePermission('ip-pools.edit');
        return response()->json($ipPool);
    }

    public function update(Request $request, IpPool $ipPool)
    {
        $this->authorizePermission('ip-pools.edit');

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'cidr' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'gateway' => ['nullable', 'string', 'max:255'],
            'dns_servers' => ['nullable', 'string'],
            'vlan_id' => ['nullable', 'integer'],
            'status' => ['required', 'in:active,inactive,exhausted'],
            'notes' => ['nullable', 'string'],
        ]);

        $ipPool->update($validated);

        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'updated',
            'module' => 'IP Pool',
            'title' => 'IP Pool updated',
            'description' => "IP Pool {$ipPool->name} was updated.",
            'type' => 'info',
        ]);

        return redirect()->route('ip-pools.index')->with('success', 'IP Pool updated successfully.');
    }

    public function destroy(IpPool $ipPool)
    {
        $this->authorizePermission('ip-pools.delete');

        $name = $ipPool->name;
        $ipPool->delete();

        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'deleted',
            'module' => 'IP Pool',
            'title' => 'IP Pool deleted',
            'description' => "IP Pool {$name} was deleted.",
            'type' => 'danger',
        ]);

        return redirect()->route('ip-pools.index')->with('success', 'IP Pool deleted successfully.');
    }
}
