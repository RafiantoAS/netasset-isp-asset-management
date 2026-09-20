@extends('layouts.app')

@section('title', 'Licenses')

@push('styles')
    @vite('resources/css/licenses.css')
@endpush

@section('breadcrumb')
    <span>Virtual Resources</span>
    <span class="breadcrumb-separator">/</span>
    <span>Licenses</span>
@endsection

@section('topbar_title')
    Licenses
@endsection

@section('topbar_subtitle')
    Manage software licenses, entitlements, and lifecycle information.
@endsection

@section('topbar_actions')
    <button
        type="button"
        class="topbar-action-primary"
        id="openAddLicenseModal"
    >
        + Add License
    </button>
@endsection


@section('content')

<div class="licenses-page">

    {{-- =========================================================
         SUCCESS MESSAGE
    ========================================================== --}}

    @if(session('success'))

        <div
            class="success-message"
            id="successMessage"
        >
            {{ session('success') }}
        </div>

        <script>
            setTimeout(() => {

                const message =
                    document.getElementById('successMessage');

                if (message) {

                    message.style.transition =
                        'opacity 0.4s ease';

                    message.style.opacity = '0';

                    setTimeout(() => {
                        message.remove();
                    }, 400);

                }

            }, 2500);
        </script>

    @endif


    {{-- =========================================================
         VALIDATION ERROR SUMMARY
    ========================================================== --}}

    @if($errors->any())

        <div class="form-error-summary">

            <strong>
                Please correct the following errors:
            </strong>

            <ul>

                @foreach($errors->all() as $error)

                    <li>
                        {{ $error }}
                    </li>

                @endforeach

            </ul>

        </div>

    @endif


    {{-- =========================================================
         LICENSE MAIN CARD
         TOOLBAR → STATS → TABLE → FOOTER
    ========================================================== --}}

    <div class="license-main-card">


        {{-- =====================================================
             TOOLBAR
        ====================================================== --}}

        <div class="license-toolbar">

            <input
                type="text"
                id="licenseSearch"
                class="search-input"
                placeholder="Search licenses..."
                autocomplete="off"
            >


            <select
                id="licenseTypeFilter"
                class="filter-select"
            >

                <option value="">
                    All Types
                </option>

                @foreach($licenseTypes as $type)

                    <option value="{{ $type }}">
                        {{ $type }}
                    </option>

                @endforeach

            </select>


            <select
                id="licenseStatusFilter"
                class="filter-select"
            >

                <option value="">
                    All Status
                </option>

                <option value="active">
                    Active
                </option>

                <option value="inactive">
                    Inactive
                </option>

                <option value="expiring_soon">
                    Expiring Soon
                </option>

                <option value="expired">
                    Expired
                </option>

            </select>

        </div>


        {{-- =====================================================
             STAT CARDS
        ====================================================== --}}

        <div class="license-stats">


            {{-- TOTAL --}}

            <div
                class="stat-card active"
                data-status=""
                role="button"
                tabindex="0"
            >

                <div class="stat-label">
                    TOTAL LICENSES
                </div>

                <div class="stat-value">
                    {{ $totalLicenses }}
                </div>

            </div>


            {{-- ACTIVE --}}

            <div
                class="stat-card"
                data-status="active"
                role="button"
                tabindex="0"
            >

                <div class="stat-label">
                    ACTIVE
                </div>

                <div class="stat-value">
                    {{ $activeLicenses }}
                </div>

            </div>


            {{-- INACTIVE --}}

            <div
                class="stat-card"
                data-status="inactive"
                role="button"
                tabindex="0"
            >

                <div class="stat-label">
                    INACTIVE
                </div>

                <div class="stat-value">
                    {{ $inactiveLicenses }}
                </div>

            </div>


            {{-- EXPIRING SOON --}}

            <div
                class="stat-card"
                data-status="expiring_soon"
                role="button"
                tabindex="0"
            >

                <div class="stat-label">
                    EXPIRING SOON
                </div>

                <div class="stat-value">
                    {{ $expiringSoonLicenses }}
                </div>

            </div>


            {{-- EXPIRED --}}

            <div
                class="stat-card"
                data-status="expired"
                role="button"
                tabindex="0"
            >

                <div class="stat-label">
                    EXPIRED
                </div>

                <div class="stat-value">
                    {{ $expiredLicenses }}
                </div>

            </div>

        </div>


        {{-- =====================================================
             TABLE
        ====================================================== --}}

        <div class="license-table-wrapper">

            <table class="license-table">

                <thead>

                    <tr>

                        <th>
                            LICENSE
                        </th>

                        <th>
                            TYPE
                        </th>

                        <th>
                            VENDOR
                        </th>

                        <th>
                            PRODUCT
                        </th>

                        <th>
                            LIFECYCLE
                        </th>

                        <th>
                            STATUS
                        </th>

                        <th>
                            SEATS
                        </th>

                        <th>
                            EXPIRY
                        </th>

                        <th>
                            ACTIONS
                        </th>

                    </tr>

                </thead>


                <tbody id="licenseTableBody">

                    @forelse($licenses as $license)

                        <tr

                            data-status="{{ $license->operational_status }}"

                            data-type="{{ strtolower($license->type ?? '') }}"

                            data-search="{{ strtolower(
                                $license->license_code . ' ' .
                                $license->name . ' ' .
                                ($license->type ?? '') . ' ' .
                                ($license->vendor ?? '') . ' ' .
                                ($license->product ?? '') . ' ' .
                                ($license->lifecycle_status ?? '') . ' ' .
                                ($license->operational_status ?? '')
                            ) }}"

                        >


                            {{-- LICENSE --}}

                            <td>

                                <div class="primary-text">
                                    {{ $license->license_code }}
                                </div>

                                <div class="secondary-text">
                                    {{ $license->name }}
                                </div>

                            </td>


                            {{-- TYPE --}}

                            <td>

                                <span class="technical-value">
                                    {{ $license->type ?: '-' }}
                                </span>

                            </td>


                            {{-- VENDOR --}}

                            <td>
                                {{ $license->vendor ?: '-' }}
                            </td>


                            {{-- PRODUCT --}}

                            <td>
                                {{ $license->product ?: '-' }}
                            </td>


                            {{-- LIFECYCLE --}}

                            <td>

                                <span
                                    class="status-badge lifecycle-{{ $license->lifecycle_status }}"
                                >
                                    {{ strtoupper(
                                        str_replace(
                                            '_',
                                            ' ',
                                            $license->lifecycle_status
                                        )
                                    ) }}
                                </span>

                            </td>


                            {{-- OPERATIONAL STATUS --}}

                            <td>

                                <span
                                    class="status-badge status-{{ $license->operational_status }}"
                                >
                                    {{ strtoupper(
                                        str_replace(
                                            '_',
                                            ' ',
                                            $license->operational_status
                                        )
                                    ) }}
                                </span>

                            </td>


                            {{-- SEATS --}}

                            <td>

                                @if($license->seats !== null)

                                    <span class="technical-value">

                                        {{ $license->used_seats ?? 0 }}

                                        /

                                        {{ $license->seats }}

                                    </span>

                                @else

                                    -

                                @endif

                            </td>


                            {{-- EXPIRY --}}

                            <td>

                                @if($license->expiry_date)

                                    <span class="technical-value">
                                        {{ $license->expiry_date->format('d M Y') }}
                                    </span>

                                @else

                                    -

                                @endif

                            </td>


                            {{-- ACTIONS --}}

                            <td>

                                <div class="action-buttons">


                                    {{-- VIEW --}}

                                    <button
                                        type="button"
                                        class="action-btn"
                                        data-action="view"

                                        data-id="{{ $license->id }}"

                                        data-license-code="{{ $license->license_code }}"

                                        data-name="{{ $license->name }}"

                                        data-type="{{ $license->type }}"

                                        data-vendor="{{ $license->vendor }}"

                                        data-product="{{ $license->product }}"

                                        data-license-id="{{ $license->license_id }}"

                                        data-seats="{{ $license->seats }}"

                                        data-used-seats="{{ $license->used_seats }}"

                                        data-start-date="{{ $license->start_date }}"

                                        data-expiry-date="{{ $license->expiry_date }}"

                                        data-lifecycle-status="{{ $license->lifecycle_status }}"

                                        data-operational-status="{{ $license->operational_status }}"

                                        data-customer="{{ $license->customer }}"

                                        data-provider="{{ $license->provider }}"

                                        data-location="{{ $license->location }}"

                                        data-related-asset="{{ $license->related_asset }}"

                                        data-description="{{ $license->description }}"

                                        data-created-at="{{ $license->created_at?->format('d M Y, H:i') }}"

                                        data-updated-at="{{ $license->updated_at?->format('d M Y, H:i') }}"

                                    >

                                        View

                                    </button>


                                    {{-- EDIT --}}

                                    <button
                                        type="button"
                                        class="action-btn action-edit"
                                        data-action="edit"

                                        data-id="{{ $license->id }}"

                                        data-update-url="{{ route('licenses.update', $license) }}"

                                        data-license-code="{{ $license->license_code }}"

                                        data-name="{{ $license->name }}"

                                        data-type="{{ $license->type }}"

                                        data-vendor="{{ $license->vendor }}"

                                        data-product="{{ $license->product }}"

                                        data-license-id="{{ $license->license_id }}"

                                        data-seats="{{ $license->seats }}"

                                        data-used-seats="{{ $license->used_seats }}"

                                        data-start-date="{{ $license->start_date }}"

                                        data-expiry-date="{{ $license->expiry_date }}"

                                        data-lifecycle-status="{{ $license->lifecycle_status }}"

                                        data-operational-status="{{ $license->operational_status }}"

                                        data-customer="{{ $license->customer }}"

                                        data-provider="{{ $license->provider }}"

                                        data-location="{{ $license->location }}"

                                        data-related-asset="{{ $license->related_asset }}"

                                        data-description="{{ $license->description }}"

                                    >

                                        Edit

                                    </button>


                                    {{-- DELETE --}}

                                    <form
    action="{{ route('licenses.destroy', $license) }}"
    method="POST"
    class="delete-license-form"
>

    @csrf

    @method('DELETE')

    <button
        type="submit"
        class="action-btn action-delete"
        data-license-code="{{ $license->license_code }}"
        data-name="{{ $license->name }}"
    >
        Delete
    </button>

</form>


                                </div>

                            </td>


                        </tr>


                    @empty

                        <tr id="emptyLicenseRow">

                            <td
                                colspan="9"
                                class="empty-state"
                            >
                                No licenses found.
                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- =====================================================
             TABLE FOOTER
        ====================================================== --}}

        <div class="license-table-footer">

            <span id="licenseResultCount">

                Showing {{ $licenses->count() }}
                License(s)

            </span>

        </div>


    </div>

</div>



{{-- =============================================================
     ADD LICENSE MODAL
============================================================= --}}

<dialog
    id="addLicenseModal"
    class="license-modal"
>


    <div class="license-modal-header">

        <div>

            <div class="breadcrumb">
                Virtual Resources / Licenses
            </div>

            <h2>
                Add License
            </h2>

            <p>
                Add a new software license, entitlement, and lifecycle information.
            </p>

        </div>


        <button
            type="button"
            class="modal-close"
            data-close-modal="addLicenseModal"
        >
            ×
        </button>

    </div>



    <form
        action="{{ route('licenses.store') }}"
        method="POST"
        id="addLicenseForm"
    >

        @csrf


        {{-- =====================================================
             LICENSE INFORMATION
        ====================================================== --}}

        <div class="form-section">

            <div class="form-section-title">
                LICENSE INFORMATION
            </div>


            <div class="form-grid">


                {{-- LICENSE CODE --}}

                <div class="form-group">

                    <label for="add_license_code">
                        License Code
                    </label>

                    <input
                        type="text"
                        id="add_license_code"
                        name="license_code"
                        value="{{ old('license_code') }}"
                        placeholder="e.g. LIC-0001"
                        required
                    >

                </div>


                {{-- LICENSE NAME --}}

                <div class="form-group">

                    <label for="add_name">
                        License Name
                    </label>

                    <input
                        type="text"
                        id="add_name"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="e.g. Microsoft Windows Server License"
                        required
                    >

                </div>


                {{-- TYPE --}}

                <div class="form-group">

                    <label for="add_type">
                        License Type
                    </label>

                    <input
                        type="text"
                        id="add_type"
                        name="type"
                        value="{{ old('type') }}"
                        placeholder="e.g. Software"
                    >

                </div>


                {{-- VENDOR --}}

                <div class="form-group">

                    <label for="add_vendor">
                        Vendor
                    </label>

                    <input
                        type="text"
                        id="add_vendor"
                        name="vendor"
                        value="{{ old('vendor') }}"
                        placeholder="e.g. Microsoft"
                    >

                </div>


                {{-- PRODUCT --}}

                <div class="form-group">

                    <label for="add_product">
                        Product
                    </label>

                    <input
                        type="text"
                        id="add_product"
                        name="product"
                        value="{{ old('product') }}"
                        placeholder="e.g. Windows Server 2022"
                    >

                </div>


                {{-- LICENSE ID --}}

                <div class="form-group">

                    <label for="add_license_id">
                        License ID / Key
                    </label>

                    <input
                        type="text"
                        id="add_license_id"
                        name="license_id"
                        value="{{ old('license_id') }}"
                        placeholder="e.g. XXXXX-XXXXX-XXXXX"
                    >

                </div>


                {{-- DESCRIPTION --}}

                <div class="form-group form-group-full">

                    <label for="add_description">
                        Description
                    </label>

                    <textarea
                        id="add_description"
                        name="description"
                        rows="4"
                        placeholder="Describe this license..."
                    >{{ old('description') }}</textarea>

                </div>

            </div>

        </div>



        {{-- =====================================================
             LICENSE CAPACITY
        ====================================================== --}}

        <div class="form-section">

            <div class="form-section-title">
                LICENSE CAPACITY
            </div>


            <div class="form-grid">


                {{-- SEATS --}}

                <div class="form-group">

                    <label for="add_seats">
                        Seats
                    </label>

                    <input
                        type="number"
                        id="add_seats"
                        name="seats"
                        value="{{ old('seats') }}"
                        min="0"
                        placeholder="e.g. 10"
                    >

                </div>


                {{-- USED SEATS --}}

                <div class="form-group">

                    <label for="add_used_seats">
                        Used Seats
                    </label>

                    <input
                        type="number"
                        id="add_used_seats"
                        name="used_seats"
                        value="{{ old('used_seats') }}"
                        min="0"
                        placeholder="e.g. 3"
                    >

                </div>

            </div>

        </div>



        {{-- =====================================================
             VALIDITY
        ====================================================== --}}

        <div class="form-section">

            <div class="form-section-title">
                VALIDITY
            </div>


            <div class="form-grid">


                {{-- START DATE --}}

                <div class="form-group">

                    <label for="add_start_date">
                        Start Date
                    </label>

                    <input
                        type="date"
                        id="add_start_date"
                        name="start_date"
                        value="{{ old('start_date') }}"
                    >

                </div>


                {{-- EXPIRY DATE --}}

                <div class="form-group">

                    <label for="add_expiry_date">
                        Expiry Date
                    </label>

                    <input
                        type="date"
                        id="add_expiry_date"
                        name="expiry_date"
                        value="{{ old('expiry_date') }}"
                    >

                </div>

            </div>

        </div>



        {{-- =====================================================
             STATUS
        ====================================================== --}}

        <div class="form-section">

            <div class="form-section-title">
                STATUS
            </div>


            <div class="form-grid">


                {{-- LIFECYCLE --}}

                <div class="form-group">

                    <label for="add_lifecycle_status">
                        Lifecycle Status
                    </label>

                    <select
                        id="add_lifecycle_status"
                        name="lifecycle_status"
                        required
                    >

                        <option value="provisioned">
                            Provisioned
                        </option>

                        <option
                            value="active"
                            selected
                        >
                            Active
                        </option>

                        <option value="maintenance">
                            Maintenance
                        </option>

                        <option value="retired">
                            Retired
                        </option>

                    </select>

                </div>


                {{-- OPERATIONAL STATUS --}}

                <div class="form-group">

                    <label for="add_operational_status">
                        Operational Status
                    </label>

                    <select
                        id="add_operational_status"
                        name="operational_status"
                        required
                    >

                        <option
                            value="active"
                            selected
                        >
                            Active
                        </option>

                        <option value="inactive">
                            Inactive
                        </option>

                        <option value="expiring_soon">
                            Expiring Soon
                        </option>

                        <option value="expired">
                            Expired
                        </option>

                    </select>

                </div>

            </div>

        </div>



        {{-- =====================================================
             ASSIGNMENT
        ====================================================== --}}

        <div class="form-section">

            <div class="form-section-title">
                ASSIGNMENT
            </div>


            <div class="form-grid">


                {{-- CUSTOMER --}}

                <div class="form-group">

                    <label for="add_customer">
                        Customer
                    </label>

                    <input
                        type="text"
                        id="add_customer"
                        name="customer"
                        value="{{ old('customer') }}"
                        placeholder="e.g. PT Example Indonesia"
                    >

                </div>


                {{-- PROVIDER --}}

                <div class="form-group">

                    <label for="add_provider">
                        Provider
                    </label>

                    <input
                        type="text"
                        id="add_provider"
                        name="provider"
                        value="{{ old('provider') }}"
                        placeholder="e.g. Microsoft"
                    >

                </div>


                {{-- LOCATION --}}

                <div class="form-group">

                    <label for="add_location">
                        Location
                    </label>

                    <input
                        type="text"
                        id="add_location"
                        name="location"
                        value="{{ old('location') }}"
                        placeholder="e.g. Jakarta Core Site"
                    >

                </div>


                {{-- RELATED ASSET --}}

                <div class="form-group">

                    <label for="add_related_asset">
                        Related Asset
                    </label>

                    <input
                        type="text"
                        id="add_related_asset"
                        name="related_asset"
                        value="{{ old('related_asset') }}"
                        placeholder="e.g. SRV-JKT-PROD-01"
                    >

                </div>

            </div>

        </div>



        {{-- =====================================================
             FORM FOOTER
        ====================================================== --}}

        <div class="form-footer">

            <button
                type="button"
                class="action-btn"
                data-close-modal="addLicenseModal"
            >
                Cancel
            </button>

            <button
                type="submit"
                class="primary-btn"
            >
                Create License
            </button>

        </div>


    </form>

</dialog>



{{-- =============================================================
     VIEW LICENSE MODAL
============================================================= --}}

<dialog
    id="viewLicenseModal"
    class="license-modal"
>


    <div class="license-modal-header">

        <div>

            <div class="breadcrumb">
                Virtual Resources / Licenses / View
            </div>

            <h2>
                License Details
            </h2>

            <p>
                Software license, entitlement, lifecycle, and assignment details.
            </p>

        </div>


        <button
            type="button"
            class="modal-close"
            data-close-modal="viewLicenseModal"
        >
            ×
        </button>

    </div>



    {{-- =====================================================
         LICENSE INFORMATION
    ====================================================== --}}

    <div class="detail-section">

        <div class="detail-section-title">
            LICENSE INFORMATION
        </div>


        <div class="detail-grid">


            <div class="detail-item">

                <div class="detail-label">
                    License Code
                </div>

                <div
                    class="detail-value technical-value"
                    id="view_license_code"
                >
                    -
                </div>

            </div>


            <div class="detail-item">

                <div class="detail-label">
                    License Name
                </div>

                <div
                    class="detail-value"
                    id="view_license_name"
                >
                    -
                </div>

            </div>


            <div class="detail-item">

                <div class="detail-label">
                    License Type
                </div>

                <div
                    class="detail-value"
                    id="view_license_type"
                >
                    -
                </div>

            </div>


            <div class="detail-item">

                <div class="detail-label">
                    Vendor
                </div>

                <div
                    class="detail-value"
                    id="view_license_vendor"
                >
                    -
                </div>

            </div>


            <div class="detail-item">

                <div class="detail-label">
                    Product
                </div>

                <div
                    class="detail-value"
                    id="view_license_product"
                >
                    -
                </div>

            </div>


            <div class="detail-item">

                <div class="detail-label">
                    License ID / Key
                </div>

                <div
                    class="detail-value technical-value"
                    id="view_license_id"
                >
                    -
                </div>

            </div>


        </div>


    </div>



    {{-- =====================================================
         LICENSE CAPACITY
    ====================================================== --}}

    <div class="detail-section">

        <div class="detail-section-title">
            LICENSE CAPACITY
        </div>


        <div class="detail-grid">


            <div class="detail-item">

                <div class="detail-label">
                    Seats
                </div>

                <div
                    class="detail-value technical-value"
                    id="view_license_seats"
                >
                    -
                </div>

            </div>


            <div class="detail-item">

                <div class="detail-label">
                    Used Seats
                </div>

                <div
                    class="detail-value technical-value"
                    id="view_license_used_seats"
                >
                    -
                </div>

            </div>


        </div>

    </div>



    {{-- =====================================================
         VALIDITY
    ====================================================== --}}

    <div class="detail-section">

        <div class="detail-section-title">
            VALIDITY
        </div>


        <div class="detail-grid">


            <div class="detail-item">

                <div class="detail-label">
                    Start Date
                </div>

                <div
                    class="detail-value technical-value"
                    id="view_license_start_date"
                >
                    -
                </div>

            </div>


            <div class="detail-item">

                <div class="detail-label">
                    Expiry Date
                </div>

                <div
                    class="detail-value technical-value"
                    id="view_license_expiry_date"
                >
                    -
                </div>

            </div>


        </div>

    </div>



    {{-- =====================================================
         STATUS
    ====================================================== --}}

    <div class="detail-section">

        <div class="detail-section-title">
            STATUS
        </div>


        <div class="detail-grid">


            <div class="detail-item">

                <div class="detail-label">
                    Lifecycle Status
                </div>

                <div
                    class="detail-value"
                    id="view_license_lifecycle_status"
                >
                    -
                </div>

            </div>


            <div class="detail-item">

                <div class="detail-label">
                    Operational Status
                </div>

                <div
                    class="detail-value"
                    id="view_license_operational_status"
                >
                    -
                </div>

            </div>


        </div>

    </div>



    {{-- =====================================================
         ASSIGNMENT
    ====================================================== --}}

    <div class="detail-section">

        <div class="detail-section-title">
            ASSIGNMENT
        </div>


        <div class="detail-grid">


            <div class="detail-item">

                <div class="detail-label">
                    Customer
                </div>

                <div
                    class="detail-value"
                    id="view_license_customer"
                >
                    -
                </div>

            </div>


            <div class="detail-item">

                <div class="detail-label">
                    Provider
                </div>

                <div
                    class="detail-value"
                    id="view_license_provider"
                >
                    -
                </div>

            </div>


            <div class="detail-item">

                <div class="detail-label">
                    Location
                </div>

                <div
                    class="detail-value"
                    id="view_license_location"
                >
                    -
                </div>

            </div>


            <div class="detail-item">

                <div class="detail-label">
                    Related Asset
                </div>

                <div
                    class="detail-value technical-value"
                    id="view_license_related_asset"
                >
                    -
                </div>

            </div>


        </div>

    </div>



    {{-- =====================================================
         DESCRIPTION
    ====================================================== --}}

    <div class="detail-section">

        <div class="detail-section-title">
            DESCRIPTION
        </div>

        <div
            class="detail-text"
            id="view_license_description"
        >
            -
        </div>

    </div>



    {{-- =====================================================
         RECORD INFORMATION
    ====================================================== --}}

    <div class="detail-section">

        <div class="detail-section-title">
            RECORD INFORMATION
        </div>


        <div class="detail-grid">


            <div class="detail-item">

                <div class="detail-label">
                    Created At
                </div>

                <div
                    class="detail-value"
                    id="view_license_created_at"
                >
                    -
                </div>

            </div>


            <div class="detail-item">

                <div class="detail-label">
                    Last Updated
                </div>

                <div
                    class="detail-value"
                    id="view_license_updated_at"
                >
                    -
                </div>

            </div>


        </div>

    </div>



    <div class="detail-footer">

        <button
            type="button"
            class="action-btn"
            data-close-modal="viewLicenseModal"
        >
            Close
        </button>

    </div>


</dialog>



{{-- =============================================================
     EDIT LICENSE MODAL
============================================================= --}}

<dialog
    id="editLicenseModal"
    class="license-modal"
>


    <div class="license-modal-header">

        <div>

            <div class="breadcrumb">
                Virtual Resources / Licenses / Edit
            </div>

            <h2>
                Edit License
            </h2>

            <p>
                Update software license, entitlement, lifecycle, and assignment details.
            </p>

        </div>


        <button
            type="button"
            class="modal-close"
            data-close-modal="editLicenseModal"
        >
            ×
        </button>

    </div>



    <form
        method="POST"
        id="editLicenseForm"
    >

        @csrf

        @method('PUT')


        {{-- =====================================================
             LICENSE INFORMATION
        ====================================================== --}}

        <div class="form-section">

            <div class="form-section-title">
                LICENSE INFORMATION
            </div>


            <div class="form-grid">


                <div class="form-group">

                    <label for="edit_license_code">
                        License Code
                    </label>

                    <input
                        type="text"
                        id="edit_license_code"
                        name="license_code"
                        required
                    >

                </div>


                <div class="form-group">

                    <label for="edit_name">
                        License Name
                    </label>

                    <input
                        type="text"
                        id="edit_name"
                        name="name"
                        required
                    >

                </div>


                <div class="form-group">

                    <label for="edit_type">
                        License Type
                    </label>

                    <input
                        type="text"
                        id="edit_type"
                        name="type"
                    >

                </div>


                <div class="form-group">

                    <label for="edit_vendor">
                        Vendor
                    </label>

                    <input
                        type="text"
                        id="edit_vendor"
                        name="vendor"
                    >

                </div>


                <div class="form-group">

                    <label for="edit_product">
                        Product
                    </label>

                    <input
                        type="text"
                        id="edit_product"
                        name="product"
                    >

                </div>


                <div class="form-group">

                    <label for="edit_license_id">
                        License ID / Key
                    </label>

                    <input
                        type="text"
                        id="edit_license_id"
                        name="license_id"
                    >

                </div>


                <div class="form-group form-group-full">

                    <label for="edit_description">
                        Description
                    </label>

                    <textarea
                        id="edit_description"
                        name="description"
                        rows="4"
                    ></textarea>

                </div>


            </div>

        </div>



        {{-- =====================================================
             LICENSE CAPACITY
        ====================================================== --}}

        <div class="form-section">

            <div class="form-section-title">
                LICENSE CAPACITY
            </div>


            <div class="form-grid">


                <div class="form-group">

                    <label for="edit_seats">
                        Seats
                    </label>

                    <input
                        type="number"
                        id="edit_seats"
                        name="seats"
                        min="0"
                    >

                </div>


                <div class="form-group">

                    <label for="edit_used_seats">
                        Used Seats
                    </label>

                    <input
                        type="number"
                        id="edit_used_seats"
                        name="used_seats"
                        min="0"
                    >

                </div>


            </div>

        </div>



        {{-- =====================================================
             VALIDITY
        ====================================================== --}}

        <div class="form-section">

            <div class="form-section-title">
                VALIDITY
            </div>


            <div class="form-grid">


                <div class="form-group">

                    <label for="edit_start_date">
                        Start Date
                    </label>

                    <input
                        type="date"
                        id="edit_start_date"
                        name="start_date"
                    >

                </div>


                <div class="form-group">

                    <label for="edit_expiry_date">
                        Expiry Date
                    </label>

                    <input
                        type="date"
                        id="edit_expiry_date"
                        name="expiry_date"
                    >

                </div>


            </div>

        </div>



        {{-- =====================================================
             STATUS
        ====================================================== --}}

        <div class="form-section">

            <div class="form-section-title">
                STATUS
            </div>


            <div class="form-grid">


                <div class="form-group">

                    <label for="edit_lifecycle_status">
                        Lifecycle Status
                    </label>

                    <select
                        id="edit_lifecycle_status"
                        name="lifecycle_status"
                        required
                    >

                        <option value="provisioned">
                            Provisioned
                        </option>

                        <option value="active">
                            Active
                        </option>

                        <option value="maintenance">
                            Maintenance
                        </option>

                        <option value="retired">
                            Retired
                        </option>

                    </select>

                </div>


                <div class="form-group">

                    <label for="edit_operational_status">
                        Operational Status
                    </label>

                    <select
                        id="edit_operational_status"
                        name="operational_status"
                        required
                    >

                        <option value="active">
                            Active
                        </option>

                        <option value="inactive">
                            Inactive
                        </option>

                        <option value="expiring_soon">
                            Expiring Soon
                        </option>

                        <option value="expired">
                            Expired
                        </option>

                    </select>

                </div>


            </div>

        </div>



        {{-- =====================================================
             ASSIGNMENT
        ====================================================== --}}

        <div class="form-section">

            <div class="form-section-title">
                ASSIGNMENT
            </div>


            <div class="form-grid">


                <div class="form-group">

                    <label for="edit_customer">
                        Customer
                    </label>

                    <input
                        type="text"
                        id="edit_customer"
                        name="customer"
                    >

                </div>


                <div class="form-group">

                    <label for="edit_provider">
                        Provider
                    </label>

                    <input
                        type="text"
                        id="edit_provider"
                        name="provider"
                    >

                </div>


                <div class="form-group">

                    <label for="edit_location">
                        Location
                    </label>

                    <input
                        type="text"
                        id="edit_location"
                        name="location"
                    >

                </div>


                <div class="form-group">

                    <label for="edit_related_asset">
                        Related Asset
                    </label>

                    <input
                        type="text"
                        id="edit_related_asset"
                        name="related_asset"
                    >

                </div>


            </div>

        </div>



        {{-- =====================================================
             FORM FOOTER
        ====================================================== --}}

        <div class="form-footer">

            <button
                type="button"
                class="action-btn"
                data-close-modal="editLicenseModal"
            >
                Cancel
            </button>

            <button
                type="submit"
                class="primary-btn"
            >
                Update License
            </button>

        </div>


    </form>

</dialog>

{{-- =============================================================
     DELETE LICENSE MODAL
============================================================= --}}

<dialog
    id="deleteLicenseModal"
    class="delete-license-modal"
>

    <div class="delete-license-card">

        {{-- HEADER --}}
        <div class="delete-license-header">

            <div>

                <div class="delete-license-breadcrumb">
                    Virtual Resources / Licenses / Delete
                </div>

                <h2>
                    Delete License
                </h2>

                <p>
                    Confirm that you want to permanently delete this license.
                </p>

            </div>

            <button
                type="button"
                class="delete-license-close"
                data-close-modal="deleteLicenseModal"
                aria-label="Close"
            >
                ×
            </button>

        </div>


        {{-- BODY --}}
        <div class="delete-license-body">

            <div class="delete-confirmation-box">

                <div class="delete-confirmation-title">
                    DELETE CONFIRMATION
                </div>

                <p class="delete-confirmation-text">
                    You are about to permanently delete:
                </p>

                <div
                    class="delete-license-code"
                    id="deleteLicenseCode"
                >
                    -
                </div>

                <div
                    class="delete-license-name"
                    id="deleteLicenseName"
                >
                    -
                </div>

                <p class="delete-confirmation-warning">
                    This action cannot be undone. All information associated
                    with this license will be permanently removed.
                </p>

            </div>


            <div class="delete-license-warning">

                <strong>Warning:</strong>

                Make sure this license is no longer required before
                continuing.

            </div>

        </div>


        {{-- FOOTER --}}
        <div class="delete-license-footer">

            <button
                type="button"
                class="delete-license-cancel"
                data-close-modal="deleteLicenseModal"
            >
                Cancel
            </button>


            <form
                id="deleteLicenseConfirmForm"
                method="POST"
                class="delete-license-confirm-form"
            >

                @csrf
                @method('DELETE')

                <button
                    type="submit"
                    class="delete-license-confirm-btn"
                >
                    Delete License
                </button>

            </form>

        </div>

    </div>

</dialog>

@endsection



@push('scripts')

    @vite('resources/js/licenses.js')

@endpush
