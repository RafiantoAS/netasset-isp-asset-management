<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Asn;
use Illuminate\Http\Request;

class AsnController extends Controller
{
    private function authorizePermission(string $permission): void
    {
        abort_unless(auth()->user()?->can($permission), 403, 'You do not have permission to perform this action.');
    }

    public function index()
    {
        $this->authorizePermission('asns.view');
        $asns = Asn::orderBy('id', 'desc')->get();
        $totalAsns = Asn::count();
        $activeAsns = Asn::where('status', 'active')->count();
        $inactiveAsns = Asn::where('status', 'inactive')->count();

        return view('asns.index', compact('asns', 'totalAsns', 'activeAsns', 'inactiveAsns'));
    }

    public function create()
    {
        $this->authorizePermission('asns.create');
        return view('asns.create');
    }

    public function store(Request $request)
    {
        $this->authorizePermission('asns.create');
        $validated = $request->validate([
            'asn' => ['required', 'integer', 'min:1', 'max:4294967295', 'unique:asns,asn'],
            'name' => ['required', 'string', 'max:255'],
            'organization' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'in:active,inactive'],
            'notes' => ['nullable', 'string'],
        ]);

        $asn = Asn::create($validated);
        Activity::create([
            'user_id' => auth()->id(), 'action' => 'created', 'module' => 'ASN',
            'title' => 'ASN created',
            'description' => "ASN {$asn->asn} ({$asn->name}) was created.", 'type' => 'success',
        ]);

        return redirect()->route('asns.index')->with('success', 'ASN created successfully.');
    }

    public function show(Asn $asn)
    {
        $this->authorizePermission('asns.view');
        return view('asns.show', compact('asn'));
    }

    public function edit(Asn $asn)
    {
        $this->authorizePermission('asns.edit');
        return view('asns.edit', compact('asn'));
    }

    public function update(Request $request, Asn $asn)
    {
        $this->authorizePermission('asns.edit');
        $validated = $request->validate([
            'asn' => ['required', 'integer', 'min:1', 'max:4294967295', 'unique:asns,asn,' . $asn->id],
            'name' => ['required', 'string', 'max:255'],
            'organization' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'in:active,inactive'],
            'notes' => ['nullable', 'string'],
        ]);

        $asn->update($validated);
        Activity::create([
            'user_id' => auth()->id(), 'action' => 'updated', 'module' => 'ASN',
            'title' => 'ASN updated',
            'description' => "ASN {$asn->asn} ({$asn->name}) was updated.", 'type' => 'info',
        ]);

        return redirect()->route('asns.index')->with('success', 'ASN updated successfully.');
    }

    public function destroy(Asn $asn)
    {
        $this->authorizePermission('asns.delete');
        $asnNumber = $asn->asn;
        $asnName = $asn->name;
        $asn->delete();

        Activity::create([
            'user_id' => auth()->id(), 'action' => 'deleted', 'module' => 'ASN',
            'title' => 'ASN deleted',
            'description' => "ASN {$asnNumber} ({$asnName}) was deleted.", 'type' => 'danger',
        ]);

        return redirect()->route('asns.index')->with('success', 'ASN deleted successfully.');
    }
}
