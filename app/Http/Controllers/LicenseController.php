<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\License;
use Illuminate\Http\Request;

class LicenseController extends Controller
{
    /**
     * Display a listing of licenses.
     */
    public function index(Request $request)
    {
        $query = License::query();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('license_code', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('type', 'like', "%{$search}%")
                    ->orWhere('vendor', 'like', "%{$search}%")
                    ->orWhere('product', 'like', "%{$search}%")
                    ->orWhere('license_id', 'like', "%{$search}%")
                    ->orWhere('customer', 'like', "%{$search}%")
                    ->orWhere('provider', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%")
                    ->orWhere('related_asset', 'like', "%{$search}%");
            });
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('operational_status')) {
            $query->where(
                'operational_status',
                $request->operational_status
            );
        }

        $licenses = $query
            ->latest()
            ->get();

        $totalLicenses = License::count();

        $activeLicenses = License::where(
            'operational_status',
            'active'
        )->count();

        $inactiveLicenses = License::where(
            'operational_status',
            'inactive'
        )->count();

        $expiringSoonLicenses = License::where(
            'operational_status',
            'expiring_soon'
        )->count();

        $expiredLicenses = License::where(
            'operational_status',
            'expired'
        )->count();

        $licenseTypes = License::query()
            ->whereNotNull('type')
            ->where('type', '!=', '')
            ->distinct()
            ->orderBy('type')
            ->pluck('type');

        return view(
            'licenses.index',
            compact(
                'licenses',
                'totalLicenses',
                'activeLicenses',
                'inactiveLicenses',
                'expiringSoonLicenses',
                'expiredLicenses',
                'licenseTypes'
            )
        );
    }

    /**
     * Show the form for creating a new license.
     */
    public function create()
    {
        return view('licenses.create');
    }

    /**
     * Store a newly created license.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'license_code' =>
                'required|string|max:255|unique:licenses,license_code',

            'name' =>
                'required|string|max:255',

            'description' =>
                'nullable|string',

            'type' =>
                'nullable|string|max:255',

            'vendor' =>
                'nullable|string|max:255',

            'product' =>
                'nullable|string|max:255',

            'license_id' =>
                'nullable|string|max:255|unique:licenses,license_id',

            'seats' =>
                'nullable|integer|min:0',

            'used_seats' =>
                'nullable|integer|min:0',

            'start_date' =>
                'nullable|date',

            'expiry_date' =>
                'nullable|date|after_or_equal:start_date',

            'lifecycle_status' =>
                'required|in:provisioned,active,maintenance,retired',

            'operational_status' =>
                'required|in:active,inactive,expiring_soon,expired',

            'customer' =>
                'nullable|string|max:255',

            'provider' =>
                'nullable|string|max:255',

            'location' =>
                'nullable|string|max:255',

            'related_asset' =>
                'nullable|string|max:255',
        ]);

        /*
        |--------------------------------------------------------------------------
        | CREATE LICENSE
        |--------------------------------------------------------------------------
        */

        $license = License::create($validated);

        /*
        |--------------------------------------------------------------------------
        | RECENT ACTIVITY
        |--------------------------------------------------------------------------
        */

        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'created',
            'module' => 'License',
            'title' => 'License created',
            'description' => "License {$license->name} was created.",
            'type' => 'success',
        ]);

        return redirect()
            ->route('licenses.index')
            ->with(
                'success',
                'License created successfully.'
            );
    }

    /**
     * Display the specified license.
     */
    public function show(License $license)
    {
        return view(
            'licenses.show',
            compact('license')
        );
    }

    /**
     * Show the form for editing the specified license.
     */
    public function edit(License $license)
    {
        return view(
            'licenses.edit',
            compact('license')
        );
    }

    /**
     * Update the specified license.
     */
    public function update(
        Request $request,
        License $license
    ) {
        $validated = $request->validate([
            'license_code' =>
                'required|string|max:255|unique:licenses,license_code,' . $license->id,

            'name' =>
                'required|string|max:255',

            'description' =>
                'nullable|string',

            'type' =>
                'nullable|string|max:255',

            'vendor' =>
                'nullable|string|max:255',

            'product' =>
                'nullable|string|max:255',

            'license_id' =>
                'nullable|string|max:255|unique:licenses,license_id,' . $license->id,

            'seats' =>
                'nullable|integer|min:0',

            'used_seats' =>
                'nullable|integer|min:0',

            'start_date' =>
                'nullable|date',

            'expiry_date' =>
                'nullable|date|after_or_equal:start_date',

            'lifecycle_status' =>
                'required|in:provisioned,active,maintenance,retired',

            'operational_status' =>
                'required|in:active,inactive,expiring_soon,expired',

            'customer' =>
                'nullable|string|max:255',

            'provider' =>
                'nullable|string|max:255',

            'location' =>
                'nullable|string|max:255',

            'related_asset' =>
                'nullable|string|max:255',
        ]);

        /*
        |--------------------------------------------------------------------------
        | UPDATE LICENSE
        |--------------------------------------------------------------------------
        */

        $license->update($validated);

        /*
        |--------------------------------------------------------------------------
        | RECENT ACTIVITY
        |--------------------------------------------------------------------------
        */

        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'updated',
            'module' => 'License',
            'title' => 'License updated',
            'description' => "License {$license->name} was updated.",
            'type' => 'success',
        ]);

        return redirect()
            ->route('licenses.index')
            ->with(
                'success',
                'License updated successfully.'
            );
    }

    /**
     * Remove the specified license.
     */
    public function destroy(License $license)
    {
        /*
        |--------------------------------------------------------------------------
        | STORE NAME BEFORE DELETE
        |--------------------------------------------------------------------------
        */

        $licenseName = $license->name;

        /*
        |--------------------------------------------------------------------------
        | DELETE LICENSE
        |--------------------------------------------------------------------------
        */

        $license->delete();

        /*
        |--------------------------------------------------------------------------
        | RECENT ACTIVITY
        |--------------------------------------------------------------------------
        */

        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'deleted',
            'module' => 'License',
            'title' => 'License deleted',
            'description' => "License {$licenseName} was deleted.",
            'type' => 'success',
        ]);

        return redirect()
            ->route('licenses.index')
            ->with(
                'success',
                'License deleted successfully.'
            );
    }
}