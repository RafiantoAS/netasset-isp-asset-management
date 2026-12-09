@extends('layouts.app')



@section('title', 'OLTs')

@section('breadcrumb')
    <span>Physical Assets</span>
    <span class="breadcrumb-separator">/</span>
    <span>OLTs</span>
@endsection

@section('topbar_title')
    OLTs
@endsection

@section('topbar_subtitle')
    Manage Optical Line Terminals, PON interfaces, and fiber access infrastructure across NETASSET.
@endsection

@section('topbar_actions')

    @if(session('netasset_demo', false) || auth()->user()?->can('olts.create'))
        <button
            type="button"
            class="topbar-action-primary"
            id="openAddOltModal"
        >
            + Add OLT
        </button>
    @endif

@endsection

@push('styles')
    @vite(['resources/css/olts.css'])
@endpush



@section('content')



<div class="olts-page">



<div class="table-toolbar">



        <div class="search-box">



            <input

                type="search"

                id="oltSearch"

                placeholder="Search hostname, asset code, IP, vendor..."

                autocomplete="off"

            >



        </div>





        <div class="filter-group">



            <select id="oltStatusFilter">



                <option value="all">

                    All Lifecycle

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



    </div>



    {{-- =========================================================

         SUMMARY CARDS

    ========================================================== --}}



    <div class="olts-summary">



        <button

            type="button"

            class="olts-stat active"

            data-filter-type="all"

        >

            <span class="stat-label">

                Total OLTs

            </span>



            <strong class="stat-value">

                {{ $totalOlts }}

            </strong>

        </button>





        <button

            type="button"

            class="olts-stat"

            data-filter-type="active"

        >

            <span class="stat-label">

                Active

            </span>



            <strong class="stat-value">

                {{ $activeOlts }}

            </strong>

        </button>





        <button

            type="button"

            class="olts-stat"

            data-filter-type="maintenance"

        >

            <span class="stat-label">

                Maintenance

            </span>



            <strong class="stat-value">

                {{ $maintenanceOlts }}

            </strong>

        </button>





        <button

            type="button"

            class="olts-stat"

            data-filter-type="retired"

        >

            <span class="stat-label">

                Retired

            </span>



            <strong class="stat-value">

                {{ $retiredOlts }}

            </strong>

        </button>



    </div>





    {{-- =========================================================

         SEARCH & FILTER

    ========================================================== --}}









    {{-- =========================================================

         TABLE

    ========================================================== --}}



    <div class="table-card">



        <div class="table-wrapper">



            <table>



                <thead>



                    <tr>



                        <th>Asset</th>



                        <th>Hostname</th>



                        <th>Vendor / Model</th>



                        <th>Management IP</th>



                        <th>Location</th>



                        <th>OLT Type</th>



                        <th>PON</th>



                        <th>Lifecycle</th>



                        <th>Operational</th>



                        <th>Actions</th>



                    </tr>



                </thead>





                <tbody id="oltTableBody">



                    @forelse ($olts as $olt)



                        @php

                            $asset = $olt->asset;

                        @endphp



                        <tr

                            class="olt-row"



                            data-olt-id="{{ $olt->id }}"



                            data-search="{{ strtolower(

                                ($asset->asset_code ?? '') . ' ' .

                                ($asset->name ?? '') . ' ' .

                                ($olt->hostname ?? '') . ' ' .

                                ($olt->vendor ?? '') . ' ' .

                                ($olt->model ?? '') . ' ' .

                                ($olt->management_ip ?? '')

                            ) }}"



                            data-status="{{ strtolower(

                                $asset->status ?? ''

                            ) }}"

                        >



                            {{-- Asset --}}



                            <td>



                                <div class="asset-cell">



                                    <strong>

                                        {{ $asset->asset_code ?? '-' }}

                                    </strong>



                                    <span>

                                        {{ $asset->name ?? '-' }}

                                    </span>



                                </div>



                            </td>





                            {{-- Hostname --}}



                            <td>



                                <span class="mono">

                                    {{ $olt->hostname ?? '-' }}

                                </span>



                            </td>





                            {{-- Vendor / Model --}}



                            <td>



                                <div class="asset-cell">



                                    <strong>

                                        {{ $olt->vendor ?? '-' }}

                                    </strong>



                                    <span>

                                        {{ $olt->model ?? '-' }}

                                    </span>



                                </div>



                            </td>





                            {{-- Management IP --}}



                            <td>



                                <span class="mono">

                                    {{ $olt->management_ip ?? '-' }}

                                </span>



                            </td>





                            {{-- Location --}}



                            <td>



                                {{ $asset?->location?->name ?? '-' }}



                            </td>





                            {{-- OLT Type --}}



                            <td>



                                {{ $olt->olt_type ?? '-' }}



                            </td>





                            {{-- PON --}}



                            <td>



                                @if ($olt->pon_port_count)

                                    {{ $olt->pon_type ?? '-' }}

                                    ·

                                    {{ $olt->pon_port_count }} ports

                                @else

                                    -

                                @endif



                            </td>





                            {{-- Lifecycle --}}



                            <td>



                                @php

                                    $status = $asset->status ?? '';

                                @endphp



                                <span

                                    class="status-badge status-{{ $status }}"

                                >

                                    {{ ucfirst($status ?: '-') }}

                                </span>



                            </td>





                            {{-- Operational --}}



                            <td>



                                @php
                                    $operationalStatus = strtolower(trim((string) ($olt->operational_status ?? '')));
                                    $allowedOperationalStatuses = ['up', 'down', 'maintenance'];

                                    if (!in_array($operationalStatus, $allowedOperationalStatuses, true)) {
                                        $operationalStatus = 'unknown';
                                    }

                                    $operationalStatusLabel = $operationalStatus === 'unknown'
                                        ? 'Unknown'
                                        : ucfirst($operationalStatus);
                                @endphp

                                <div
                                    class="operational-indicator operational-indicator--{{ $operationalStatus }}"
                                    role="status"
                                    aria-label="Operational status: {{ $operationalStatusLabel }}"
                                >
                                    <span class="operational-indicator__dot" aria-hidden="true"></span>
                                    <span class="operational-indicator__label">{{ $operationalStatusLabel }}</span>
                                </div>



                            </td>





                            {{-- Actions --}}



                            <td>



                                <div class="action-buttons">



                                    <button

                                        type="button"

                                        class="olt-action"

                                        data-action="view"

                                        data-olt-id="{{ $olt->id }}"

                                        title="View"

                                    >

                                        View

                                    </button>





                                    @if(session('netasset_demo', false) || auth()->user()?->can('olts.edit'))
<button

                                        type="button"

                                        class="olt-action"

                                        data-action="edit"

                                        data-olt-id="{{ $olt->id }}"

                                        title="Edit"

                                    >

                                        Edit

                                    </button>
@endif



@if(session('netasset_demo', false) || auth()->user()?->can('olts.delete'))
<button

    type="button"

   class="olt-action olt-action--delete"

    data-action="delete"

    data-olt-id="{{ $olt->id }}"

    data-asset-code="{{ $asset->asset_code ?? 'OLT' }}"

    data-delete-url="{{ route('olts.destroy', $olt) }}"

    title="Delete"

>

    Delete

</button>
@endif



                                </div>



                            </td>



                        </tr>



                    @empty



                        <tr class="empty-row">



                            <td colspan="10">



                                <div class="empty-state">



                                    <strong>

                                        No OLTs found

                                    </strong>



                                    <span>

                                        Add your first OLT to get started.

                                    </span>



                                </div>



                            </td>



                        </tr>



                    @endforelse



                </tbody>



            </table>



        </div>





        {{-- Result count --}}



        <div class="table-footer">



            <span id="oltResultCount">

                Showing {{ $olts->count() }} OLT(s)

            </span>



        </div>



    </div>



</div>





{{-- =========================================================
     ADD OLT MODAL
========================================================== --}}

@if(session('netasset_demo', false) || auth()->user()?->can('olts.create'))
<x-modals.form
    id="addOltModal"
    eyebrow="PHYSICAL ASSET"
    title="Add OLT"
    description="Create a new optical line terminal asset."
    formId="oltForm"
    submitText="Create OLT"
>
    @csrf
    <input type="hidden" name="_method" id="oltFormMethod" value="POST">





        {{-- =====================================================

             CORE ASSET

        ====================================================== --}}



        <div class="form-section">



            <div class="form-section-title">

                Core Asset

            </div>





            <div class="form-grid">



                <div class="form-field">



                    <label for="asset_code">

                        Asset Code

                    </label>



                    <input

                        type="text"

                        id="asset_code"

                        name="asset_code"

                        required

                    >



                </div>





                <div class="form-field">



                    <label for="asset_name">

                        Asset Name

                    </label>



                    <input

                        type="text"

                        id="asset_name"

                        name="asset_name"

                        required

                    >



                </div>





                <div class="form-field">



                    <label for="serial_number">

                        Serial Number

                    </label>



                    <input

                        type="text"

                        id="serial_number"

                        name="serial_number"

                    >



                </div>





                <div class="form-field">



                    <label for="status">

                        Lifecycle Status

                    </label>



                    <select

                        id="status"

                        name="status"

                        required

                    >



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





                <div class="form-field">



                    <label for="location_id">

                        Location

                    </label>



                    <select

                        id="location_id"

                        name="location_id"

                    >



                        <option value="">

                            Select Location

                        </option>



                        @foreach ($locations as $location)



                            <option value="{{ $location->id }}">

                                {{ $location->name }}

                            </option>



                        @endforeach



                    </select>



                </div>





                <div class="form-field">



                    <label for="provider_id">

                        Provider

                    </label>



                    <select

                        id="provider_id"

                        name="provider_id"

                    >



                        <option value="">

                            Select Provider

                        </option>



                        @foreach ($providers as $provider)



                            <option value="{{ $provider->id }}">

                                {{ $provider->name }}

                            </option>



                        @endforeach



                    </select>



                </div>



            </div>



        </div>





        {{-- =====================================================

             OLT INFORMATION

        ====================================================== --}}



        <div class="form-section">



            <div class="form-section-title">

                OLT Information

            </div>





            <div class="form-grid">



                <div class="form-field">



                    <label for="hostname">

                        Hostname

                    </label>



                    <input

                        type="text"

                        id="hostname"

                        name="hostname"

                    >



                </div>





                <div class="form-field">



                    <label for="vendor">

                        Vendor

                    </label>



                    <input

                        type="text"

                        id="vendor"

                        name="vendor"

                    >



                </div>





                <div class="form-field">



                    <label for="model">

                        Model

                    </label>



                    <input

                        type="text"

                        id="model"

                        name="model"

                    >



                </div>





                <div class="form-field">



                    <label for="part_number">

                        Part Number

                    </label>



                    <input

                        type="text"

                        id="part_number"

                        name="part_number"

                    >



                </div>





                <div class="form-field">



                    <label for="management_ip">

                        Management IP

                    </label>



                    <input

                        type="text"

                        id="management_ip"

                        name="management_ip"

                    >



                </div>





                <div class="form-field">



                    <label for="mac_address">

                        MAC Address

                    </label>



                    <input

                        type="text"

                        id="mac_address"

                        name="mac_address"

                    >



                </div>





                <div class="form-field">



                    <label for="olt_type">

                        OLT Type

                    </label>



                    <input

                        type="text"

                        id="olt_type"

                        name="olt_type"

                        placeholder="GPON / EPON / XGS-PON"

                    >



                </div>





                <div class="form-field">



                    <label for="pon_type">

                        PON Type

                    </label>



                    <input

                        type="text"

                        id="pon_type"

                        name="pon_type"

                        placeholder="GPON / XGS-PON"

                    >



                </div>





                <div class="form-field">



                    <label for="pon_port_count">

                        PON Port Count

                    </label>



                    <input

                        type="number"

                        id="pon_port_count"

                        name="pon_port_count"

                        min="1"

                    >



                </div>





                <div class="form-field">



                    <label for="uplink_port_count">

                        Uplink Port Count

                    </label>



                    <input

                        type="number"

                        id="uplink_port_count"

                        name="uplink_port_count"

                        min="1"

                    >



                </div>





                <div class="form-field">



                    <label for="software_version">

                        Software Version

                    </label>



                    <input

                        type="text"

                        id="software_version"

                        name="software_version"

                    >



                </div>





                <div class="form-field">



                    <label for="firmware_version">

                        Firmware Version

                    </label>



                    <input

                        type="text"

                        id="firmware_version"

                        name="firmware_version"

                    >



                </div>



            </div>



        </div>





        {{-- =====================================================

             PHYSICAL LOCATION

        ====================================================== --}}



        <div class="form-section">



            <div class="form-section-title">

                Physical Location

            </div>





            <div class="form-grid">



                <div class="form-field">



                    <label for="rack">

                        Rack

                    </label>



                    <input

                        type="text"

                        id="rack"

                        name="rack"

                    >



                </div>





                <div class="form-field">



                    <label for="rack_u">

                        Rack U

                    </label>



                    <input

                        type="text"

                        id="rack_u"

                        name="rack_u"

                    >



                </div>





                <div class="form-field">



                    <label for="operational_status">

                        Operational Status

                    </label>



                    <select

                        id="operational_status"

                        name="operational_status"

                    >



                        <option value="">

                            Select Status

                        </option>



                        <option value="up">

                            Up

                        </option>



                        <option value="down">

                            Down

                        </option>



                        <option value="maintenance">

                            Maintenance

                        </option>



                    </select>



                </div>



            </div>



        </div>





        {{-- =====================================================

             NOTES

        ====================================================== --}}



        <div class="form-section">



            <div class="form-section-title">

                Notes

            </div>





            <div class="form-field">



                <label for="notes">

                    Notes

                </label>



                <textarea

                    id="notes"

                    name="notes"

                    rows="4"

                ></textarea>



            </div>



        </div>





        {{-- =====================================================

             FORM ACTIONS

        ====================================================== --}}



        <div class="modal-actions">



            <button

                type="button"

                class="secondary-btn"

                id="cancelAddOlt"

            >

                Cancel

            </button>



            <button

                type="submit"

                class="primary-btn"

            >

                Create OLT

            </button>



        </div>
</x-modals.form>
@endif

{{-- =========================================================
     VIEW OLT MODAL
========================================================== --}}

<x-modals.view
    id="viewOltModal"
    eyebrow="PHYSICAL ASSET"
    title="OLT Details"
    description="View optical line terminal asset information."
>
    <div class="view-loading">
        Loading OLT information...
    </div>
</x-modals.view>

{{-- =========================================================
     EDIT OLT MODAL
========================================================== --}}

@if(session('netasset_demo', false) || auth()->user()?->can('olts.edit'))
<x-modals.form
    id="editOltModal"
    eyebrow="PHYSICAL ASSET"
    title="Edit OLT"
    description="Update optical line terminal asset information."
    formId="editOltForm"
    submitText="Save Changes"
>
    @csrf



        <input type="hidden" name="_method" id="editOltFormMethod" value="PUT">





        {{-- =====================================================

             CORE ASSET

        ====================================================== --}}



        <div class="form-section">



            <div class="form-section-title">

                Core Asset

            </div>



            <div class="form-grid">



                <div class="form-field">



                    <label for="edit_asset_code">

                        Asset Code

                    </label>



                    <input

                        type="text"

                        id="edit_asset_code"

                        name="asset_code"

                        required

                    >



                </div>





                <div class="form-field">



                    <label for="edit_asset_name">

                        Asset Name

                    </label>



                    <input

                        type="text"

                        id="edit_asset_name"

                        name="asset_name"

                        required

                    >



                </div>





                <div class="form-field">



                    <label for="edit_serial_number">

                        Serial Number

                    </label>



                    <input

                        type="text"

                        id="edit_serial_number"

                        name="serial_number"

                    >



                </div>





                <div class="form-field">



                    <label for="edit_status">

                        Lifecycle Status

                    </label>



                    <select

                        id="edit_status"

                        name="status"

                        required

                    >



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





                <div class="form-field">



                    <label for="edit_location_id">

                        Location

                    </label>



                    <select

                        id="edit_location_id"

                        name="location_id"

                    >



                        <option value="">

                            Select Location

                        </option>



                        @foreach ($locations as $location)



                            <option value="{{ $location->id }}">

                                {{ $location->name }}

                            </option>



                        @endforeach



                    </select>



                </div>





                <div class="form-field">



                    <label for="edit_provider_id">

                        Provider

                    </label>



                    <select

                        id="edit_provider_id"

                        name="provider_id"

                    >



                        <option value="">

                            Select Provider

                        </option>



                        @foreach ($providers as $provider)



                            <option value="{{ $provider->id }}">

                                {{ $provider->name }}

                            </option>



                        @endforeach



                    </select>



                </div>





                <div class="form-field full-width">



                    <label for="edit_description">

                        Description

                    </label>



                    <textarea

                        id="edit_description"

                        name="description"

                    ></textarea>



                </div>



            </div>



        </div>





        {{-- =====================================================

             OLT INFORMATION

        ====================================================== --}}



        <div class="form-section">



            <div class="form-section-title">

                OLT Information

            </div>



            <div class="form-grid">



                <div class="form-field">



                    <label for="edit_hostname">

                        Hostname

                    </label>



                    <input

                        type="text"

                        id="edit_hostname"

                        name="hostname"

                    >



                </div>





                <div class="form-field">



                    <label for="edit_vendor">

                        Vendor

                    </label>



                    <input

                        type="text"

                        id="edit_vendor"

                        name="vendor"

                    >



                </div>





                <div class="form-field">



                    <label for="edit_model">

                        Model

                    </label>



                    <input

                        type="text"

                        id="edit_model"

                        name="model"

                    >



                </div>





                <div class="form-field">



                    <label for="edit_part_number">

                        Part Number

                    </label>



                    <input

                        type="text"

                        id="edit_part_number"

                        name="part_number"

                    >



                </div>





                <div class="form-field">



                    <label for="edit_management_ip">

                        Management IP

                    </label>



                    <input

                        type="text"

                        id="edit_management_ip"

                        name="management_ip"

                    >



                </div>





                <div class="form-field">



                    <label for="edit_mac_address">

                        MAC Address

                    </label>



                    <input

                        type="text"

                        id="edit_mac_address"

                        name="mac_address"

                    >



                </div>





                <div class="form-field">



                    <label for="edit_olt_type">

                        OLT Type

                    </label>



                    <input

                        type="text"

                        id="edit_olt_type"

                        name="olt_type"

                    >



                </div>





                <div class="form-field">



                    <label for="edit_pon_type">

                        PON Type

                    </label>



                    <input

                        type="text"

                        id="edit_pon_type"

                        name="pon_type"

                    >



                </div>





                <div class="form-field">



                    <label for="edit_pon_port_count">

                        PON Port Count

                    </label>



                    <input

                        type="number"

                        id="edit_pon_port_count"

                        name="pon_port_count"

                        min="1"

                    >



                </div>





                <div class="form-field">



                    <label for="edit_uplink_port_count">

                        Uplink Port Count

                    </label>



                    <input

                        type="number"

                        id="edit_uplink_port_count"

                        name="uplink_port_count"

                        min="1"

                    >



                </div>





                <div class="form-field">



                    <label for="edit_software_version">

                        Software Version

                    </label>



                    <input

                        type="text"

                        id="edit_software_version"

                        name="software_version"

                    >



                </div>





                <div class="form-field">



                    <label for="edit_firmware_version">

                        Firmware Version

                    </label>



                    <input

                        type="text"

                        id="edit_firmware_version"

                        name="firmware_version"

                    >



                </div>



            </div>



        </div>





        {{-- =====================================================

             PHYSICAL LOCATION

        ====================================================== --}}



        <div class="form-section">



            <div class="form-section-title">

                Physical Location

            </div>



            <div class="form-grid">



                <div class="form-field">



                    <label for="edit_rack">

                        Rack

                    </label>



                    <input

                        type="text"

                        id="edit_rack"

                        name="rack"

                    >



                </div>





                <div class="form-field">



                    <label for="edit_rack_u">

                        Rack U

                    </label>



                    <input

                        type="text"

                        id="edit_rack_u"

                        name="rack_u"

                    >



                </div>





                <div class="form-field">



                    <label for="edit_operational_status">

                        Operational Status

                    </label>



                    <select

                        id="edit_operational_status"

                        name="operational_status"

                    >



                        <option value="">

                            Select Status

                        </option>



                        <option value="up">

                            Up

                        </option>



                        <option value="down">

                            Down

                        </option>     



                        <option value="maintenance">

                            Maintenance

                        </option>



                    </select>



                </div>





                <div class="form-field full-width">



                    <label for="edit_notes">

                        Notes

                    </label>



                    <textarea

                        id="edit_notes"

                        name="notes"

                    ></textarea>



                </div>



            </div>



        </div>





        {{-- =====================================================

             ACTIONS

        ====================================================== --}}



        <div class="modal-actions">



            <button

                type="button"

                class="secondary-btn"

                id="cancelEditOlt"

            >

                Cancel

            </button>



            <button

                type="submit"

                class="primary-btn"

            >

                Update OLT

            </button>



        </div>
</x-modals.form>
@endif

{{-- =========================================================
     DELETE OLT MODAL
========================================================== --}}

@if(session('netasset_demo', false) || auth()->user()?->can('olts.delete'))
<x-modals.delete
    id="deleteOltModal"
    title="Delete OLT"
    description="This action cannot be undone."
    target="OLT"
    targetLabel="OLT"
    confirmText="Delete OLT"
    formId="deleteOltForm"
    formMethod="DELETE"
/>
@endif

@endsection
