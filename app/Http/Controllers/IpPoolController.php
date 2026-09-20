<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\IpPool;
use Illuminate\Http\Request;

class IpPoolController extends Controller
{
    /**
     * Display a listing of IP pools.
     */
    public function index()
    {
        $ipPools = IpPool::orderBy('id', 'desc')->get();

        $totalIpPools = IpPool::count();

        $activeIpPools = IpPool::where('status', 'active')->count();

        $inactiveIpPools = IpPool::where('status', 'inactive')->count();

        $exhaustedIpPools = IpPool::where('status', 'exhausted')->count();

        return view('ip-pools.index', compact(
            'ipPools',
            'totalIpPools',
            'activeIpPools',
            'inactiveIpPools',
            'exhaustedIpPools'
        ));
    }

    /**
     * Show the form for creating a new IP pool.
     */
    public function create()
    {
        return view('ip-pools.create');
    }

    /**
     * Store a newly created IP pool.
     */
    public function store(Request $request)
    {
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

return redirect()
    ->route('ip-pools.index')
    ->with('success', 'IP Pool created successfully.');
    }

    /**
     * Display the specified IP pool.
     */
    public function show(IpPool $ipPool)
    {
        return response()->json($ipPool);
    }

    /**
     * Show the form for editing the specified IP pool.
     */
    public function edit(IpPool $ipPool)
    {
        return response()->json($ipPool);
    }

    /**
     * Update the specified IP pool.
     */
    public function update(Request $request, IpPool $ipPool)
    {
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

return redirect()
    ->route('ip-pools.index')
    ->with('success', 'IP Pool updated successfully.');
    }

    /**
     * Remove the specified IP pool.
     */
    public function destroy(IpPool $ipPool)
{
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

    return redirect()
        ->route('ip-pools.index')
        ->with('success', 'IP Pool deleted successfully.');
}
}
