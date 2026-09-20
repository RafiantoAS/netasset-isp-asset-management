<?php

namespace App\Http\Controllers;

use App\Models\Vpn;
use App\Models\Activity;
use Illuminate\Http\Request;

class VpnController extends Controller
{
    /**
     * Display a listing of VPNs.
     */
    public function index(Request $request)
    {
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

    /**
     * Show the form for creating a new VPN.
     *
     * Form is handled inside vpns.index.
     */
    public function create()
    {
        return redirect()->route('vpns.index');
    }

    /**
     * Store a newly created VPN.
     */
    public function store(Request $request)
    {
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

        /*
        |--------------------------------------------------------------------------
        | CREATE VPN
        |--------------------------------------------------------------------------
        */

        $vpn = Vpn::create($validated);

        /*
        |--------------------------------------------------------------------------
        | RECENT ACTIVITY
        |--------------------------------------------------------------------------
        */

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
            ->with(
                'success',
                'VPN created successfully.'
            );
    }

    /**
     * Display the specified VPN.
     *
     * Not used because VPN details are handled inside index.
     */
    public function show(Vpn $vpn)
    {
        return redirect()->route('vpns.index');
    }

    /**
     * Show the form for editing the specified VPN.
     *
     * Form is handled inside vpns.index.
     */
    public function edit(Vpn $vpn)
    {
        return redirect()->route('vpns.index');
    }

    /**
     * Update the specified VPN.
     */
    public function update(Request $request, Vpn $vpn)
    {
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

        /*
        |--------------------------------------------------------------------------
        | UPDATE VPN
        |--------------------------------------------------------------------------
        */

        $vpn->update($validated);

        /*
        |--------------------------------------------------------------------------
        | RECENT ACTIVITY
        |--------------------------------------------------------------------------
        */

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
            ->with(
                'success',
                'VPN updated successfully.'
            );
    }

    /**
     * Remove the specified VPN.
     */
    public function destroy(Vpn $vpn)
    {
        /*
        |--------------------------------------------------------------------------
        | STORE NAME BEFORE DELETE
        |--------------------------------------------------------------------------
        */

        $vpnName = $vpn->name;

        /*
        |--------------------------------------------------------------------------
        | DELETE VPN
        |--------------------------------------------------------------------------
        */

        $vpn->delete();

        /*
        |--------------------------------------------------------------------------
        | RECENT ACTIVITY
        |--------------------------------------------------------------------------
        */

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
            ->with(
                'success',
                'VPN deleted successfully.'
            );
    }
}