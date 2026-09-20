<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Location;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LocationController extends Controller
{
    /**
     * Display a listing of locations.
     */
    public function index()
    {
        $locations = Location::with('parent')
            ->orderBy('created_at', 'desc')
            ->get();

        $parentLocations = Location::orderBy('name')->get();

        return view(
            'locations.index',
            compact(
                'locations',
                'parentLocations'
            )
        );
    }

    /**
     * Show the form for creating a new location.
     */
    public function create()
    {
        $parentLocations = Location::orderBy('name')->get();

        return view(
            'locations.create',
            compact('parentLocations')
        );
    }

    /**
     * Store a newly created location.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'location_code' => [
                'required',
                'string',
                'max:255',
                'unique:locations,location_code',
            ],

            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'type' => [
                'required',
                'string',
                'max:255',
            ],

            'parent_id' => [
                'nullable',
                'exists:locations,id',
            ],

            'coordinates' => [
                'nullable',
                'string',
                'max:255',
            ],

            'address' => [
                'nullable',
                'string',
            ],

            'status' => [
                'required',
                'string',
                'max:255',
            ],

            'description' => [
                'nullable',
                'string',
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | CREATE LOCATION
        |--------------------------------------------------------------------------
        */

        $location = Location::create($validated);

        /*
        |--------------------------------------------------------------------------
        | RECENT ACTIVITY
        |--------------------------------------------------------------------------
        */

        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'created',
            'module' => 'Location',
            'title' => 'Location created',
            'description' => "Location {$location->name} was created.",
            'type' => 'success',
        ]);

        return redirect()
            ->route('locations.index')
            ->with(
                'success',
                'Location berhasil ditambahkan.'
            );
    }

    /**
     * Display the specified location.
     */
    public function show(Location $location)
    {
        $location->load([
            'parent',
            'children',
            'assets',
        ]);

        return view(
            'locations.show',
            compact('location')
        );
    }

    /**
     * Show the form for editing the specified location.
     */
    public function edit(Location $location)
    {
        $parentLocations = Location::where(
            'id',
            '!=',
            $location->id
        )
            ->orderBy('name')
            ->get();

        return view(
            'locations.edit',
            compact(
                'location',
                'parentLocations'
            )
        );
    }

    /**
     * Update the specified location.
     */
    public function update(
        Request $request,
        Location $location
    ) {
        $validated = $request->validate([
            'location_code' => [
                'required',
                'string',
                'max:255',
                Rule::unique(
                    'locations',
                    'location_code'
                )->ignore($location->id),
            ],

            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'type' => [
                'required',
                'string',
                'max:255',
            ],

            'parent_id' => [
                'nullable',
                'exists:locations,id',
                'not_in:' . $location->id,
            ],

            'coordinates' => [
                'nullable',
                'string',
                'max:255',
            ],

            'address' => [
                'nullable',
                'string',
            ],

            'status' => [
                'required',
                'string',
                'max:255',
            ],

            'description' => [
                'nullable',
                'string',
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | UPDATE LOCATION
        |--------------------------------------------------------------------------
        */

        $location->update($validated);

        /*
        |--------------------------------------------------------------------------
        | RECENT ACTIVITY
        |--------------------------------------------------------------------------
        */

        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'updated',
            'module' => 'Location',
            'title' => 'Location updated',
            'description' => "Location {$location->name} was updated.",
            'type' => 'success',
        ]);

        return redirect()
            ->route('locations.index')
            ->with(
                'success',
                'Location berhasil diperbarui.'
            );
    }

    /**
     * Remove the specified location.
     */
    public function destroy(Location $location)
    {
        /*
        |--------------------------------------------------------------------------
        | STORE NAME BEFORE DELETE
        |--------------------------------------------------------------------------
        */

        $locationName = $location->name;

        /*
        |--------------------------------------------------------------------------
        | DELETE LOCATION
        |--------------------------------------------------------------------------
        */

        $location->delete();

        /*
        |--------------------------------------------------------------------------
        | RECENT ACTIVITY
        |--------------------------------------------------------------------------
        */

        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'deleted',
            'module' => 'Location',
            'title' => 'Location deleted',
            'description' => "Location {$locationName} was deleted.",
            'type' => 'success',
        ]);

        return redirect()
            ->route('locations.index')
            ->with(
                'success',
                'Location berhasil dihapus.'
            );
    }
}
