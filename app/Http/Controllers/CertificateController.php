<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use Carbon\Carbon;
use Illuminate\Http\Request;

class CertificateController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | INDEX
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | GET ALL CERTIFICATES
        |--------------------------------------------------------------------------
        |
        | We calculate the display status in PHP because:
        |
        | - Active / Inactive / Disabled are stored in operational_status
        | - Expiring Soon / Expired are calculated from valid_until
        |
        */

        $allCertificates = Certificate::query()
            ->latest()
            ->get();

        $allCertificates->each(function ($certificate) {
    $certificate->display_status =
        $this->getDisplayStatus($certificate);
});


        /*
        |--------------------------------------------------------------------------
        | FILTER CERTIFICATES
        |--------------------------------------------------------------------------
        */

        $certificates = $allCertificates->filter(function ($certificate) use ($request) {

            /*
            |--------------------------------------------------------------------------
            | SEARCH
            |--------------------------------------------------------------------------
            */

            if ($request->filled('search')) {

                $search = strtolower(trim($request->search));

                $searchableData = strtolower(
                    implode(' ', [
                        $certificate->certificate_code,
                        $certificate->name,
                        $certificate->description,
                        $certificate->type,
                        $certificate->issuer,
                        $certificate->serial_number,
                        $certificate->domain,
                        $certificate->san,
                        $certificate->customer,
                        $certificate->provider,
                        $certificate->location,
                        $certificate->related_asset,
                    ])
                );

                if (!str_contains($searchableData, $search)) {
                    return false;
                }
            }


            /*
            |--------------------------------------------------------------------------
            | TYPE FILTER
            |--------------------------------------------------------------------------
            */

            if ($request->filled('type')) {

                if (
                    strtolower((string) $certificate->type) !==
                    strtolower((string) $request->type)
                ) {
                    return false;
                }
            }


            /*
            |--------------------------------------------------------------------------
            | STATUS FILTER
            |--------------------------------------------------------------------------
            |
            | Status is the final display status.
            |
            | Possible values:
            |
            | - active
            | - inactive
            | - disabled
            | - expiring_soon
            | - expired
            |
            */

            if ($request->filled('status')) {

                $displayStatus = $this->getDisplayStatus($certificate);

                if ($displayStatus !== $request->status) {
                    return false;
                }
            }


            return true;
        });


        /*
        |--------------------------------------------------------------------------
        | DASHBOARD STATISTICS
        |--------------------------------------------------------------------------
        */

        $totalCertificates = $allCertificates->count();


        /*
        |--------------------------------------------------------------------------
        | ACTIVE
        |--------------------------------------------------------------------------
        */

        $activeCertificates = $allCertificates
            ->filter(function ($certificate) {

                return $this->getDisplayStatus($certificate) === 'active';

            })
            ->count();


        /*
        |--------------------------------------------------------------------------
        | INACTIVE
        |--------------------------------------------------------------------------
        */

        $inactiveCertificates = $allCertificates
            ->filter(function ($certificate) {

                return $this->getDisplayStatus($certificate) === 'inactive';

            })
            ->count();


        /*
        |--------------------------------------------------------------------------
        | EXPIRING SOON
        |--------------------------------------------------------------------------
        |
        | Expiring Soon:
        |
        | - valid_until exists
        | - certificate is not expired
        | - expires within 30 days
        |
        */

        $expiringSoonCertificates = $allCertificates
            ->filter(function ($certificate) {

                return $this->getDisplayStatus($certificate) === 'expiring_soon';

            })
            ->count();


        /*
        |--------------------------------------------------------------------------
        | EXPIRED
        |--------------------------------------------------------------------------
        |
        | Expired:
        |
        | - valid_until exists
        | - valid_until is before today
        |
        */

        $expiredCertificates = $allCertificates
            ->filter(function ($certificate) {

                return $this->getDisplayStatus($certificate) === 'expired';

            })
            ->count();


        /*
        |--------------------------------------------------------------------------
        | FILTER OPTIONS
        |--------------------------------------------------------------------------
        */

        $certificateTypes = Certificate::query()
            ->whereNotNull('type')
            ->where('type', '!=', '')
            ->distinct()
            ->orderBy('type')
            ->pluck('type');


        /*
        |--------------------------------------------------------------------------
        | VIEW
        |--------------------------------------------------------------------------
        */

        return view(
            'certificates.index',
            compact(
                'certificates',
                'totalCertificates',
                'activeCertificates',
                'inactiveCertificates',
                'expiringSoonCertificates',
                'expiredCertificates',
                'certificateTypes'
            )
        );
    }


    /*
    |--------------------------------------------------------------------------
    | DISPLAY STATUS
    |--------------------------------------------------------------------------
    |
    | This is the most important part of the Certificate module.
    |
    | Priority:
    |
    | 1. EXPIRED
    | 2. EXPIRING SOON
    | 3. OPERATIONAL STATUS
    |
    */

    private function getDisplayStatus(Certificate $certificate)
    {
        /*
        |--------------------------------------------------------------------------
        | NO VALID UNTIL DATE
        |--------------------------------------------------------------------------
        |
        | If there is no expiration date, use the actual
        | operational_status stored in the database.
        |
        */

        if (!$certificate->valid_until) {

            return $certificate->operational_status ?: 'inactive';
        }


        /*
        |--------------------------------------------------------------------------
        | VALID UNTIL
        |--------------------------------------------------------------------------
        */

        $validUntil = Carbon::parse($certificate->valid_until)->startOfDay();

        $today = Carbon::today();


        /*
        |--------------------------------------------------------------------------
        | EXPIRED
        |--------------------------------------------------------------------------
        |
        | Expired takes priority over every other status.
        |
        */

        if ($validUntil->lt($today)) {

            return 'expired';
        }


        /*
        |--------------------------------------------------------------------------
        | EXPIRING SOON
        |--------------------------------------------------------------------------
        |
        | Certificate expires today through the next 30 days.
        |
        */

        $daysRemaining = $today->diffInDays(
            $validUntil,
            false
        );

        if ($daysRemaining >= 0 && $daysRemaining <= 30) {

            return 'expiring_soon';
        }


        /*
        |--------------------------------------------------------------------------
        | NORMAL OPERATIONAL STATUS
        |--------------------------------------------------------------------------
        */

        return $certificate->operational_status ?: 'inactive';
    }


    /*
    |--------------------------------------------------------------------------
    | CREATE
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        return view(
            'certificates.create'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | STORE
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | VALIDATION
        |--------------------------------------------------------------------------
        */

        $validated = $request->validate([

            /*
            |--------------------------------------------------------------------------
            | ASSET
            |--------------------------------------------------------------------------
            */

            'asset_id' =>
                'nullable|exists:assets,id',


            /*
            |--------------------------------------------------------------------------
            | CERTIFICATE CODE
            |--------------------------------------------------------------------------
            */

            'certificate_code' =>
                'required|string|max:255|unique:certificates,certificate_code',


            /*
            |--------------------------------------------------------------------------
            | NAME
            |--------------------------------------------------------------------------
            */

            'name' =>
                'required|string|max:255',


            /*
            |--------------------------------------------------------------------------
            | DESCRIPTION
            |--------------------------------------------------------------------------
            */

            'description' =>
                'nullable|string',


            /*
            |--------------------------------------------------------------------------
            | TYPE
            |--------------------------------------------------------------------------
            */

            'type' =>
                'nullable|string|max:255',


            /*
            |--------------------------------------------------------------------------
            | ISSUER
            |--------------------------------------------------------------------------
            */

            'issuer' =>
                'nullable|string|max:255',


            /*
            |--------------------------------------------------------------------------
            | SERIAL NUMBER
            |--------------------------------------------------------------------------
            */

            'serial_number' =>
                'nullable|string|max:255|unique:certificates,serial_number',


            /*
            |--------------------------------------------------------------------------
            | DOMAIN
            |--------------------------------------------------------------------------
            */

            'domain' =>
                'nullable|string|max:255',


            /*
            |--------------------------------------------------------------------------
            | SAN
            |--------------------------------------------------------------------------
            */

            'san' =>
                'nullable|string',


            /*
            |--------------------------------------------------------------------------
            | VALID FROM
            |--------------------------------------------------------------------------
            */

            'valid_from' =>
                'nullable|date',


            /*
            |--------------------------------------------------------------------------
            | VALID UNTIL
            |--------------------------------------------------------------------------
            */

            'valid_until' =>
                'nullable|date|after_or_equal:valid_from',


            /*
            |--------------------------------------------------------------------------
            | LIFECYCLE STATUS
            |--------------------------------------------------------------------------
            |
            | Retired is intentionally NOT allowed.
            |
            */

            'lifecycle_status' =>
                'required|in:provisioned,active,maintenance',


            /*
            |--------------------------------------------------------------------------
            | OPERATIONAL STATUS
            |--------------------------------------------------------------------------
            |
            | Expiring Soon and Expired are NOT stored here.
            | They are calculated automatically from valid_until.
            |
            */

            'operational_status' =>
                'required|in:active,inactive,disabled',


            /*
            |--------------------------------------------------------------------------
            | CUSTOMER
            |--------------------------------------------------------------------------
            */

            'customer' =>
                'nullable|string|max:255',


            /*
            |--------------------------------------------------------------------------
            | PROVIDER
            |--------------------------------------------------------------------------
            */

            'provider' =>
                'nullable|string|max:255',


            /*
            |--------------------------------------------------------------------------
            | LOCATION
            |--------------------------------------------------------------------------
            */

            'location' =>
                'nullable|string|max:255',


            /*
            |--------------------------------------------------------------------------
            | RELATED ASSET
            |--------------------------------------------------------------------------
            */

            'related_asset' =>
                'nullable|string|max:255',
        ]);


        /*
        |--------------------------------------------------------------------------
        | CREATE CERTIFICATE
        |--------------------------------------------------------------------------
        */

        Certificate::create(
            $validated
        );


        /*
        |--------------------------------------------------------------------------
        | REDIRECT
        |--------------------------------------------------------------------------
        */

        return redirect()
            ->route(
                'certificates.index'
            )
            ->with(
                'success',
                'Certificate created successfully.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | SHOW
    |--------------------------------------------------------------------------
    */

    public function show(
        Certificate $certificate
    ) {
        return view(
            'certificates.show',
            compact('certificate')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | EDIT
    |--------------------------------------------------------------------------
    */

    public function edit(
        Certificate $certificate
    ) {
        return view(
            'certificates.edit',
            compact('certificate')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | UPDATE
    |--------------------------------------------------------------------------
    */

    public function update(
        Request $request,
        Certificate $certificate
    ) {

        /*
        |--------------------------------------------------------------------------
        | VALIDATION
        |--------------------------------------------------------------------------
        */

        $validated = $request->validate([

            /*
            |--------------------------------------------------------------------------
            | ASSET
            |--------------------------------------------------------------------------
            */

            'asset_id' =>
                'nullable|exists:assets,id',


            /*
            |--------------------------------------------------------------------------
            | CERTIFICATE CODE
            |--------------------------------------------------------------------------
            */

            'certificate_code' =>
                'required|string|max:255|unique:certificates,certificate_code,' .
                $certificate->id,


            /*
            |--------------------------------------------------------------------------
            | NAME
            |--------------------------------------------------------------------------
            */

            'name' =>
                'required|string|max:255',


            /*
            |--------------------------------------------------------------------------
            | DESCRIPTION
            |--------------------------------------------------------------------------
            */

            'description' =>
                'nullable|string',


            /*
            |--------------------------------------------------------------------------
            | TYPE
            |--------------------------------------------------------------------------
            */

            'type' =>
                'nullable|string|max:255',


            /*
            |--------------------------------------------------------------------------
            | ISSUER
            |--------------------------------------------------------------------------
            */

            'issuer' =>
                'nullable|string|max:255',


            /*
            |--------------------------------------------------------------------------
            | SERIAL NUMBER
            |--------------------------------------------------------------------------
            */

            'serial_number' =>
                'nullable|string|max:255|unique:certificates,serial_number,' .
                $certificate->id,


            /*
            |--------------------------------------------------------------------------
            | DOMAIN
            |--------------------------------------------------------------------------
            */

            'domain' =>
                'nullable|string|max:255',


            /*
            |--------------------------------------------------------------------------
            | SAN
            |--------------------------------------------------------------------------
            */

            'san' =>
                'nullable|string',


            /*
            |--------------------------------------------------------------------------
            | VALID FROM
            |--------------------------------------------------------------------------
            */

            'valid_from' =>
                'nullable|date',


            /*
            |--------------------------------------------------------------------------
            | VALID UNTIL
            |--------------------------------------------------------------------------
            */

            'valid_until' =>
                'nullable|date|after_or_equal:valid_from',


            /*
            |--------------------------------------------------------------------------
            | LIFECYCLE STATUS
            |--------------------------------------------------------------------------
            |
            | Retired is NOT allowed.
            |
            */

            'lifecycle_status' =>
                'required|in:provisioned,active,maintenance',


            /*
            |--------------------------------------------------------------------------
            | OPERATIONAL STATUS
            |--------------------------------------------------------------------------
            |
            | Expiring Soon and Expired are calculated automatically.
            |
            */

            'operational_status' =>
                'required|in:active,inactive,disabled',


            /*
            |--------------------------------------------------------------------------
            | CUSTOMER
            |--------------------------------------------------------------------------
            */

            'customer' =>
                'nullable|string|max:255',


            /*
            |--------------------------------------------------------------------------
            | PROVIDER
            |--------------------------------------------------------------------------
            */

            'provider' =>
                'nullable|string|max:255',


            /*
            |--------------------------------------------------------------------------
            | LOCATION
            |--------------------------------------------------------------------------
            */

            'location' =>
                'nullable|string|max:255',


            /*
            |--------------------------------------------------------------------------
            | RELATED ASSET
            |--------------------------------------------------------------------------
            */

            'related_asset' =>
                'nullable|string|max:255',
        ]);


        /*
        |--------------------------------------------------------------------------
        | UPDATE CERTIFICATE
        |--------------------------------------------------------------------------
        */

        $certificate->update(
            $validated
        );


        /*
        |--------------------------------------------------------------------------
        | REDIRECT
        |--------------------------------------------------------------------------
        */

        return redirect()
            ->route(
                'certificates.index',
        
            )
            ->with(
                'success',
                'Certificate updated successfully.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | DESTROY
    |--------------------------------------------------------------------------
    */

    public function destroy(
        Certificate $certificate
    ) {

        $certificate->delete();


        /*
        |--------------------------------------------------------------------------
        | REDIRECT
        |--------------------------------------------------------------------------
        */

        return redirect()
            ->route(
                'certificates.index'
            )
            ->with(
                'success',
                'Certificate deleted successfully.'
            );
    }
}
