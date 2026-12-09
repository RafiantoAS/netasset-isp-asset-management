<?php
namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\AppSetting;
use App\Models\License;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class LicenseController extends Controller
{
    /**
     * Ensure the authenticated user has permission to perform the action.
     */
    private function authorizePermission(string $permission): void
    {
        abort_unless(
            auth()->user()?->can($permission),
            403,
            'You do not have permission to perform this action.'
        );
    }

    private function getDisplayStatus(
        License $license,
        Carbon $today,
        int $warningDays
    ): string {
        // Preserve manually assigned inactive status.
        if ($license->operational_status === 'inactive') {
            return 'inactive';
        }

        // Licenses without an expiry date cannot be evaluated.
        if (!$license->expiry_date) {
            return 'active';
        }

        $expiryDate = Carbon::parse($license->expiry_date)->startOfDay();

        // Expiry date has already passed.
        if ($expiryDate->lt($today)) {
            return 'expired';
        }

        // Expiry date falls within the configured warning period.
        $daysRemaining = $today->diffInDays($expiryDate);

        if ($daysRemaining <= $warningDays) {
            return 'expiring_soon';
        }

        return 'active';
    }

    /**
     * Display a listing of licenses.
     */
    public function index(Request $request)
    {
        $this->authorizePermission('licenses.view');

        /*
        |--------------------------------------------------------------------------
        | EXPIRATION WARNING SETTING
        |--------------------------------------------------------------------------
        */

        $configuredWarning = AppSetting::where(
            'key',
            'licenseWarning'
        )->value('value');

        $allowedWarningDays = [7, 30, 60, 90];

        $warningDays = in_array(
            (int) $configuredWarning,
            $allowedWarningDays,
            true
        )
            ? (int) $configuredWarning
            : 30;

        $today = Carbon::today();

        /*
        |--------------------------------------------------------------------------
        | BASE LICENSE QUERY
        |--------------------------------------------------------------------------
        */

        $query = License::query();

        /*
        |--------------------------------------------------------------------------
        | SEARCH FILTER
        |--------------------------------------------------------------------------
        */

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

        /*
        |--------------------------------------------------------------------------
        | TYPE FILTER
        |--------------------------------------------------------------------------
        */

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        /*
        |--------------------------------------------------------------------------
        | GET LICENSES
        |--------------------------------------------------------------------------
        */

        $licenses = $query
            ->latest()
            ->get();

        /*
        |--------------------------------------------------------------------------
        | CALCULATE DISPLAY STATUS
        |--------------------------------------------------------------------------
        |
        | The calculated status is temporarily attached to each model.
        | The database operational_status value remains unchanged.
        |
        */

        $licenses->each(function ($license) use ($today, $warningDays) {
            $license->setAttribute(
                'display_operational_status',
                $this->getDisplayStatus(
                    $license,
                    $today,
                    $warningDays
                )
            );
        });

        /*
        |--------------------------------------------------------------------------
        | STATUS FILTER
        |--------------------------------------------------------------------------
        */

        if ($request->filled('operational_status')) {
            $selectedStatus = $request->operational_status;

            $licenses = $licenses
                ->filter(function ($license) use ($selectedStatus) {
                    return $license->display_operational_status
                        === $selectedStatus;
                })
                ->values();
        }

        /*
        |--------------------------------------------------------------------------
        | LICENSE STATISTICS
        |--------------------------------------------------------------------------
        |
        | Statistics are calculated from all licenses, independently
        | of the search, type, and status filters.
        |
        */

        $allLicenses = License::query()->get();

        $statusCounts = [
            'active' => 0,
            'inactive' => 0,
            'expiring_soon' => 0,
            'expired' => 0,
        ];

        foreach ($allLicenses as $license) {
            $status = $this->getDisplayStatus(
                $license,
                $today,
                $warningDays
            );

            $statusCounts[$status]++;
        }

        $totalLicenses = $allLicenses->count();

        $activeLicenses = $statusCounts['active'];

        $inactiveLicenses = $statusCounts['inactive'];

        $expiringSoonLicenses = $statusCounts['expiring_soon'];

        $expiredLicenses = $statusCounts['expired'];

        /*
        |--------------------------------------------------------------------------
        | LICENSE TYPES
        |--------------------------------------------------------------------------
        */

        $licenseTypes = License::query()
            ->whereNotNull('type')
            ->where('type', '!=', '')
            ->distinct()
            ->orderBy('type')
            ->pluck('type');

        /*
        |--------------------------------------------------------------------------
        | RETURN VIEW
        |--------------------------------------------------------------------------
        */

        return view(
            'licenses.index',
            compact(
                'licenses',
                'totalLicenses',
                'activeLicenses',
                'inactiveLicenses',
                'expiringSoonLicenses',
                'expiredLicenses',
                'licenseTypes',
                'warningDays'
            )
        );
    }

    /**
     * Show the form for creating a new license.
     */
    public function create()
    {
        $this->authorizePermission('licenses.create');

        return view('licenses.create');
    }

    /**
     * Store a newly created license.
     */
    public function store(Request $request)
    {
        $this->authorizePermission('licenses.create');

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
        $this->authorizePermission('licenses.view');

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
        $this->authorizePermission('licenses.edit');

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
        $this->authorizePermission('licenses.edit');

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
        $this->authorizePermission('licenses.delete');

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
