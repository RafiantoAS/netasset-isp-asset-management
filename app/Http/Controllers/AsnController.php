<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Asn;
use Illuminate\Http\Request;

class AsnController extends Controller
{
    /**
     * Display a listing of ASNs.
     */
    public function index()
    {
        $asns = Asn::orderBy('id', 'desc')->get();

        $totalAsns = Asn::count();

        $activeAsns = Asn::where(
            'status',
            'active'
        )->count();

        $inactiveAsns = Asn::where(
            'status',
            'inactive'
        )->count();

        return view('asns.index', compact(
            'asns',
            'totalAsns',
            'activeAsns',
            'inactiveAsns'
        ));
    }

    /**
     * Show the form for creating a new ASN.
     */
    public function create()
    {
        return view('asns.create');
    }

    /**
     * Store a newly created ASN.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'asn' => [
                'required',
                'integer',
                'min:1',
                'max:4294967295',
                'unique:asns,asn',
            ],

            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'organization' => [
                'nullable',
                'string',
                'max:255',
            ],

            'description' => [
                'nullable',
                'string',
            ],

            'status' => [
                'required',
                'in:active,inactive',
            ],

            'notes' => [
                'nullable',
                'string',
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | CREATE ASN
        |--------------------------------------------------------------------------
        */

        $asn = Asn::create($validated);

        /*
        |--------------------------------------------------------------------------
        | RECENT ACTIVITY
        |--------------------------------------------------------------------------
        */

        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'created',
            'module' => 'ASN',
            'title' => 'ASN created',
            'description' => "ASN {$asn->asn} ({$asn->name}) was created.",
            'type' => 'success',
        ]);

        return redirect()
            ->route('asns.index')
            ->with(
                'success',
                'ASN created successfully.'
            );
    }

    /**
     * Display the specified ASN.
     */
    public function show(Asn $asn)
    {
        return view('asns.show', compact('asn'));
    }

    /**
     * Show the form for editing the specified ASN.
     */
    public function edit(Asn $asn)
    {
        return view('asns.edit', compact('asn'));
    }

    /**
     * Update the specified ASN.
     */
    public function update(
        Request $request,
        Asn $asn
    ) {
        $validated = $request->validate([
            'asn' => [
                'required',
                'integer',
                'min:1',
                'max:4294967295',
                'unique:asns,asn,' . $asn->id,
            ],

            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'organization' => [
                'nullable',
                'string',
                'max:255',
            ],

            'description' => [
                'nullable',
                'string',
            ],

            'status' => [
                'required',
                'in:active,inactive',
            ],

            'notes' => [
                'nullable',
                'string',
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | UPDATE ASN
        |--------------------------------------------------------------------------
        */

        $asn->update($validated);

        /*
        |--------------------------------------------------------------------------
        | RECENT ACTIVITY
        |--------------------------------------------------------------------------
        */

        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'updated',
            'module' => 'ASN',
            'title' => 'ASN updated',
            'description' => "ASN {$asn->asn} ({$asn->name}) was updated.",
            'type' => 'info',
        ]);

        return redirect()
            ->route('asns.index')
            ->with(
                'success',
                'ASN updated successfully.'
            );
    }

    /**
     * Remove the specified ASN.
     */
    public function destroy(Asn $asn)
    {
        /*
        |--------------------------------------------------------------------------
        | SAVE ASN INFORMATION BEFORE DELETE
        |--------------------------------------------------------------------------
        */

        $asnNumber = $asn->asn;
        $asnName = $asn->name;

        /*
        |--------------------------------------------------------------------------
        | DELETE ASN
        |--------------------------------------------------------------------------
        */

        $asn->delete();

        /*
        |--------------------------------------------------------------------------
        | RECENT ACTIVITY
        |--------------------------------------------------------------------------
        */

        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'deleted',
            'module' => 'ASN',
            'title' => 'ASN deleted',
            'description' => "ASN {$asnNumber} ({$asnName}) was deleted.",
            'type' => 'danger',
        ]);

        return redirect()
            ->route('asns.index')
            ->with(
                'success',
                'ASN deleted successfully.'
            );
    }
}