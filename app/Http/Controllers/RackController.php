<?php

namespace App\Http\Controllers;

use App\Models\Rack;
use App\Models\Location;
use App\Models\Activity;
use Illuminate\Http\Request;

class RackController extends Controller
{
    public function index()
    {
        $racks = Rack::with('location')
            ->orderBy('rack_id', 'desc')
            ->get();

        $locations = Location::orderBy('name')
            ->get();

        return view('racks.index', compact(
            'racks',
            'locations'
        ));
    }

    public function create()
    {
        $locations = Location::orderBy('name')
            ->get();

        return view('racks.index', compact('locations'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'rack_name'   => 'required|string|max:100',
            'location_id' => 'required|exists:locations,id',
            'rack_type'   => 'required|string|max:100',
            'row'         => 'nullable|string|max:50',
        ]);

        $rack = Rack::create($validated);

Activity::create([
    'user_id' => auth()->id(),
    'action' => 'created',
    'module' => 'Rack',
    'title' => 'Rack created',
    'description' => 'Rack "' . $rack->rack_name . '" was created.',
    'type' => 'success',
]);

        return redirect()
            ->route('racks.index')
            ->with('success', 'Rack berhasil ditambahkan.');
    }

    public function show(Rack $rack)
    {
        $rack->load('location');

        return view('racks.index', compact('rack'));
    }

    public function edit(Rack $rack)
    {
        $locations = Location::orderBy('name')
            ->get();

        return view('racks.index', compact(
            'rack',
            'locations'
        ));
    }

    public function update(Request $request, Rack $rack)
    {
        $validated = $request->validate([
            'rack_name'   => 'required|string|max:100',
            'location_id' => 'required|exists:locations,id',
            'rack_type'   => 'required|string|max:100',
            'row'         => 'nullable|string|max:50',
        ]);

        $rack->update($validated);

Activity::create([
    'user_id' => auth()->id(),
    'action' => 'updated',
    'module' => 'Rack',
    'title' => 'Rack updated',
    'description' => 'Rack "' . $rack->rack_name . '" was updated.',
    'type' => 'info',
]);

        return redirect()
            ->route('racks.index')
            ->with('success', 'Rack berhasil diperbarui.');
    }

    public function destroy(Rack $rack)
    {
        $rackName = $rack->rack_name;

$rack->delete();

Activity::create([
    'user_id' => auth()->id(),
    'action' => 'deleted',
    'module' => 'Rack',
    'title' => 'Rack deleted',
    'description' => 'Rack "' . $rackName . '" was deleted.',
    'type' => 'danger',
]);

        return redirect()
            ->route('racks.index')
            ->with('success', 'Rack berhasil dihapus.');
    }
}