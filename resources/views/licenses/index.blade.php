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

    @can('licenses.create')

    <button

        type="button"

        class="topbar-action-primary"

        id="openAddLicenseModal"

    >

        + Add License

    </button>

    @endcan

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



                           data-status="{{ $license->display_operational_status }}"



                            data-type="{{ strtolower($license->type ?? '') }}"



                            data-search="{{ strtolower(

                                $license->license_code . ' ' .

                                $license->name . ' ' .

                                ($license->type ?? '') . ' ' .

                                ($license->vendor ?? '') . ' ' .

                                ($license->product ?? '') . ' ' .

                                ($license->lifecycle_status ?? '') . ' ' .

                                ($license->display_operational_status ?? '')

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

                                    class="status-badge status-{{ $license->display_operational_status }}"

                                >

                                    {{ strtoupper(

                                        str_replace(

                                            '_',

                                            ' ',

                                           $license->display_operational_status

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



                                        data-operational-status="{{ $license->display_operational_status }}"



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



                                    @can('licenses.edit')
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



                                        data-operational-status="{{ $license->display_operational_status }}"



                                        data-customer="{{ $license->customer }}"



                                        data-provider="{{ $license->provider }}"



                                        data-location="{{ $license->location }}"



                                        data-related-asset="{{ $license->related_asset }}"



                                        data-description="{{ $license->description }}"



                                    >



                                        Edit



                                    </button>





                                    @endcan

                                    {{-- DELETE --}}



                                                                        @can('licenses.delete')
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
                                    @endcan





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



@can('licenses.create')
<x-modals.form
    id="addLicenseModal"
    eyebrow="VIRTUAL RESOURCES"
    title="Add License"
    description="Add a new software license, entitlement, and lifecycle information."
    formId="addLicenseForm"
    submitText="Create License"
>
    @csrf
    <input type="hidden" name="_method" id="addLicenseFormMethod" value="POST">
    <input type="hidden" id="addLicenseFormAction" data-license-store-url="{{ route('licenses.store') }}">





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

</x-modals.form>
@endcan







{{-- =============================================================

     VIEW LICENSE MODAL

============================================================= --}}

<x-modals.view
    id="viewLicenseModal"
    eyebrow="VIRTUAL RESOURCES"
    title="License Details"
    description="Software license, entitlement, lifecycle, and assignment details."
>
{{-- =====================================================

         LICENSE INFORMATION

    ====================================================== --}}



    <div class="netasset-view-modal__section">



        <div class="netasset-view-modal__section-title">

            LICENSE INFORMATION

        </div>





        <div class="netasset-view-modal__section-grid">





            <div class="netasset-view-modal__item">



                <div class="netasset-view-modal__item-label">

                    License Code

                </div>



                <div

                    class="netasset-view-modal__item-value technical-value"

                    id="view_license_code"

                >

                    -

                </div>



            </div>





            <div class="netasset-view-modal__item">



                <div class="netasset-view-modal__item-label">

                    License Name

                </div>



                <div

                    class="netasset-view-modal__item-value"

                    id="view_license_name"

                >

                    -

                </div>



            </div>





            <div class="netasset-view-modal__item">



                <div class="netasset-view-modal__item-label">

                    License Type

                </div>



                <div

                    class="netasset-view-modal__item-value"

                    id="view_license_type"

                >

                    -

                </div>



            </div>





            <div class="netasset-view-modal__item">



                <div class="netasset-view-modal__item-label">

                    Vendor

                </div>



                <div

                    class="netasset-view-modal__item-value"

                    id="view_license_vendor"

                >

                    -

                </div>



            </div>





            <div class="netasset-view-modal__item">



                <div class="netasset-view-modal__item-label">

                    Product

                </div>



                <div

                    class="netasset-view-modal__item-value"

                    id="view_license_product"

                >

                    -

                </div>



            </div>





            <div class="netasset-view-modal__item">



                <div class="netasset-view-modal__item-label">

                    License ID / Key

                </div>



                <div

                    class="netasset-view-modal__item-value technical-value"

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



    <div class="netasset-view-modal__section">



        <div class="netasset-view-modal__section-title">

            LICENSE CAPACITY

        </div>





        <div class="netasset-view-modal__section-grid">





            <div class="netasset-view-modal__item">



                <div class="netasset-view-modal__item-label">

                    Seats

                </div>



                <div

                    class="netasset-view-modal__item-value technical-value"

                    id="view_license_seats"

                >

                    -

                </div>



            </div>





            <div class="netasset-view-modal__item">



                <div class="netasset-view-modal__item-label">

                    Used Seats

                </div>



                <div

                    class="netasset-view-modal__item-value technical-value"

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



    <div class="netasset-view-modal__section">



        <div class="netasset-view-modal__section-title">

            VALIDITY

        </div>





        <div class="netasset-view-modal__section-grid">





            <div class="netasset-view-modal__item">



                <div class="netasset-view-modal__item-label">

                    Start Date

                </div>



                <div

                    class="netasset-view-modal__item-value technical-value"

                    id="view_license_start_date"

                >

                    -

                </div>



            </div>





            <div class="netasset-view-modal__item">



                <div class="netasset-view-modal__item-label">

                    Expiry Date

                </div>



                <div

                    class="netasset-view-modal__item-value technical-value"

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



    <div class="netasset-view-modal__section">



        <div class="netasset-view-modal__section-title">

            STATUS

        </div>





        <div class="netasset-view-modal__section-grid">





            <div class="netasset-view-modal__item">



                <div class="netasset-view-modal__item-label">

                    Lifecycle Status

                </div>



                <div

                    class="netasset-view-modal__item-value"

                    id="view_license_lifecycle_status"

                >

                    -

                </div>



            </div>





            <div class="netasset-view-modal__item">



                <div class="netasset-view-modal__item-label">

                    Operational Status

                </div>



                <div

                    class="netasset-view-modal__item-value"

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



    <div class="netasset-view-modal__section">



        <div class="netasset-view-modal__section-title">

            ASSIGNMENT

        </div>





        <div class="netasset-view-modal__section-grid">





            <div class="netasset-view-modal__item">



                <div class="netasset-view-modal__item-label">

                    Customer

                </div>



                <div

                    class="netasset-view-modal__item-value"

                    id="view_license_customer"

                >

                    -

                </div>



            </div>





            <div class="netasset-view-modal__item">



                <div class="netasset-view-modal__item-label">

                    Provider

                </div>



                <div

                    class="netasset-view-modal__item-value"

                    id="view_license_provider"

                >

                    -

                </div>



            </div>





            <div class="netasset-view-modal__item">



                <div class="netasset-view-modal__item-label">

                    Location

                </div>



                <div

                    class="netasset-view-modal__item-value"

                    id="view_license_location"

                >

                    -

                </div>



            </div>





            <div class="netasset-view-modal__item">



                <div class="netasset-view-modal__item-label">

                    Related Asset

                </div>



                <div

                    class="netasset-view-modal__item-value technical-value"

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



    <div class="netasset-view-modal__section">



        <div class="netasset-view-modal__section-title">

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



    <div class="netasset-view-modal__section">



        <div class="netasset-view-modal__section-title">

            RECORD INFORMATION

        </div>





        <div class="netasset-view-modal__section-grid">





            <div class="netasset-view-modal__item">



                <div class="netasset-view-modal__item-label">

                    Created At

                </div>



                <div

                    class="netasset-view-modal__item-value"

                    id="view_license_created_at"

                >

                    -

                </div>



            </div>





            <div class="netasset-view-modal__item">



                <div class="netasset-view-modal__item-label">

                    Last Updated

                </div>



                <div

                    class="netasset-view-modal__item-value"

                    id="view_license_updated_at"

                >

                    -

                </div>



            </div>





        </div>



    </div>

</x-modals.view>







{{-- =============================================================

     EDIT LICENSE MODAL

============================================================= --}}



@can('licenses.edit')
<x-modals.form
    id="editLicenseModal"
    eyebrow="VIRTUAL RESOURCES"
    title="Edit License"
    description="Update software license, entitlement, lifecycle, and assignment details."
    formId="editLicenseForm"
    submitText="Update License"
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

</x-modals.form>
@endcan



{{-- =============================================================

     DELETE LICENSE MODAL

============================================================= --}}

@can('licenses.delete')
<x-modals.delete
    id="deleteLicenseModal"
    title="Delete License"
    description="Confirm that you want to permanently delete this license."
    target="License"
    targetLabel="License"
    confirmText="Delete License"
    formId="deleteLicenseConfirmForm"
    formMethod="DELETE"
/>
@endcan



@endsection







@push('scripts')



    @vite('resources/js/licenses.js')



@endpush
