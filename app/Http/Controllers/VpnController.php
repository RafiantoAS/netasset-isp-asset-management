<?php

namespace App\Http\Controllers;

use App\Models\Vpn;
use App\Models\Activity;
use Illuminate\Http\Request;

class VpnController extends Controller
{
    /**
     * Ensure the authenticated user has the required VPN permission.
     */
    private function authorizePermission(string $permission): void
    {
        abort_unless(
            auth()->user()?->can($permission),
            403,
            'You do not have permission to perform this action.'
        );
    }

    /** Display a listing of VPNs. */
    public function index(Request $request)
    {
        $this->authorizePermission('vpns.view');

        $vpns = Vpn::latest()->get();
        $totalVpns = Vpn::count();
        $activeVpns = Vpn::where('status', 'active')->count();
        $inactiveVpns = Vpn::where('status', 'inactive')->count();
        $disabledVpns = Vpn::where('status', 'disabled')->count();

        return view('vpns.index', compact(
            'vpns',
            'totalVpns',
            'activeVpns',
            'inactiveVpns',
            'disabledVpns'
        ));
    }

    /** Show the VPN creation entry point. */
    public function create()
    {
        $this->authorizePermission('vpns.create');

        return redirect()->route('vpns.index');
    }

    /** Store a newly created VPN. */
    public function store(Request $request)
    {
        $this->authorizePermission('vpns.create');

        $validated = $request->validate([
            'asset_id' => 'nullable|exists:assets,id',
            'name' => 'required|string|max:255',
            'vpn_type' => 'nullable|string|max:255',
            'endpoint' => 'nullable|string|max:255',
            'peer' => 'nullable|string|max:255',
            'status' => 'required|in:active,inactive,disabled',
            'description' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $vpn = Vpn::create($validated);

        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'created',
            'module' => 'VPN',
            'title' => 'VPN created',
            'description' => "VPN {$vpn->name} was created.",
            'type' => 'success',
        ]);

        return redirect()
            ->route('vpns.index')
            ->with('success', 'VPN created successfully.');
    }

    /** Display the specified VPN. */
    public function show(Vpn $vpn)
    {
        $this->authorizePermission('vpns.view');

        return redirect()->route('vpns.index');
    }

    /** Show the edit entry point (the form is handled in the index modal). */
    public function edit(Vpn $vpn)
    {
        $this->authorizePermission('vpns.edit');

        return redirect()->route('vpns.index');
    }

    /** Update the specified VPN. */
    public function update(Request $request, Vpn $vpn)
    {
        $this->authorizePermission('vpns.edit');

        $validated = $request->validate([
            'asset_id' => 'nullable|exists:assets,id',
            'name' => 'required|string|max:255',
            'vpn_type' => 'nullable|string|max:255',
            'endpoint' => 'nullable|string|max:255',
            'peer' => 'nullable|string|max:255',
            'status' => 'required|in:active,inactive,disabled',
            'description' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $vpn->update($validated);

        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'updated',
            'module' => 'VPN',
            'title' => 'VPN updated',
            'description' => "VPN {$vpn->name} was updated.",
            'type' => 'success',
        ]);

        return redirect()
            ->route('vpns.index')
            ->with('success', 'VPN updated successfully.');
    }

    /** Remove the specified VPN. */
    public function destroy(Vpn $vpn)
    {
        $this->authorizePermission('vpns.delete');

        $vpnName = $vpn->name;
        $vpn->delete();

        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'deleted',
            'module' => 'VPN',
            'title' => 'VPN deleted',
            'description' => "VPN {$vpnName} was deleted.",
            'type' => 'success',
        ]);

        return redirect()
            ->route('vpns.index')
            ->with('success', 'VPN deleted successfully.');
    }
}
