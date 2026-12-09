@extends('layouts.app')

@section('title', 'Routers')


@section('breadcrumb')
    <span>Physical Assets</span>
    <span class="breadcrumb-separator">/</span>
    <span>Router</span>
@endsection

@section('topbar_title')
    Routers
@endsection

@section('topbar_subtitle')
    Manage router infrastructure, network connectivity, and router configurations across NETASSET.
@endsection

@section('topbar_actions')

    @can('routers.create')

    <button

        type="button"

        class="topbar-action-primary"

        id="addRouterButton"

    >

        <span>+</span>

        Add Router

    </button>


    @endcan
@endsection



@section('shell_class', 'routers-shell')



@section('content')



<div class="routers-page">



    <div class="container">



        {{-- =====================================================

             PAGE HEADER

        ====================================================== --}}









        {{-- =====================================================

             SUCCESS MESSAGE

        ====================================================== --}}



        @if (session('success'))



            <div class="router-success-message">

                {{ session('success') }}

            </div>



        @endif





        {{-- =====================================================

             VALIDATION ERRORS

        ====================================================== --}}



        @if ($errors->any())



            <div class="router-error-message">



                <strong>

                    Please fix the following:

                </strong>



                <ul>



                    @foreach ($errors->all() as $error)



                        <li>

                            {{ $error }}

                        </li>



                    @endforeach



                </ul>



            </div>



        @endif





        {{-- =====================================================

             LIST CARD

        ====================================================== --}}



        <div class="router-list-card">





            {{-- =================================================

                 TOOLBAR

            ================================================== --}}



            <div class="router-toolbar">





                {{-- SEARCH --}}



                <div class="router-search-wrapper">



                    <span class="router-search-icon">

                        ⌕

                    </span>



                    <input

                        type="text"

                        id="routerSearch"

                        class="router-search-input"

                        placeholder="Search by asset code, hostname, IP, vendor, or model..."

                    >



                </div>





                {{-- ROLE FILTER --}}



                <div class="router-filter-wrapper">



                    <select

                        id="routerRoleFilter"

                        class="router-filter"

                    >



                        <option value="all">

                            All Roles

                        </option>



                        <option value="core">

                            Core

                        </option>



                        <option value="edge">

                            Edge

                        </option>



                        <option value="distribution">

                            Distribution

                        </option>



                        <option value="access">

                            Access

                        </option>



                    </select>



                </div>





                {{-- LIFECYCLE FILTER --}}



                <div class="router-filter-wrapper">



                    <select

                        id="routerLifecycleFilter"

                        class="router-filter"

                    >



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





            {{-- =================================================

                 SUMMARY

            ================================================== --}}



            <div class="router-summary">





                <button

                    type="button"

                    class="router-summary-chip active"

                    data-filter-type="all"

                >



                    <span class="router-summary-label">

                        Total Routers

                    </span>



                    <strong>

                        {{ $totalRouters }}

                    </strong>



                </button>





                <button

                    type="button"

                    class="router-summary-chip"

                    data-filter-type="active"

                >



                    <span class="router-summary-label">

                        Active

                    </span>



                    <strong>

                        {{ $activeRouters }}

                    </strong>



                </button>





                <button

                    type="button"

                    class="router-summary-chip"

                    data-filter-type="maintenance"

                >



                    <span class="router-summary-label">

                        Maintenance

                    </span>



                    <strong>

                        {{ $maintenanceRouters }}

                    </strong>



                </button>





                <button

                    type="button"

                    class="router-summary-chip"

                    data-filter-type="retired"

                >



                    <span class="router-summary-label">

                        Retired

                    </span>



                    <strong>

                        {{ $retiredRouters }}

                    </strong>



                </button>



            </div>





            {{-- =================================================

                 TABLE

            ================================================== --}}



           <div class="routers-table-wrapper">

    <table class="routers-table">



        <thead>

            <tr>

                <th>Router</th>

                <th>Hostname / Role</th>

                <th>Management IP</th>

                <th>Location</th>

                <th>Provider</th>

                <th>Lifecycle</th>

                <th>Operation</th>

                <th>Actions</th>

            </tr>

        </thead>



        <tbody>



            @forelse ($routers as $router)



                @php

                    $asset = $router->asset;



                    $lifecycleStatus =

                        strtolower($asset?->status ?? 'active');



                    $operationalStatus =

                        strtolower($router->operational_status ?? 'up');



                    $searchText = strtolower(

                        implode(' ', [

                            $asset?->asset_code ?? '',

                            $asset?->name ?? '',

                            $router->hostname ?? '',

                            $router->management_ip ?? '',

                            $router->vendor ?? '',

                            $router->model ?? '',

                            $router->router_role ?? '',

                            $asset?->location?->name ?? '',

                            $asset?->provider?->name ?? '',

                        ])

                    );

                @endphp



                <tr

                    class="router-row"

                    data-search="{{ $searchText }}"

                    data-role="{{ strtolower($router->router_role ?? '') }}"

                    data-status="{{ $lifecycleStatus }}"

                >



                    {{-- ROUTER --}}

                    <td>

                        <div class="router-identity">



                            <div class="router-identity-info">



                                <strong>

                                    {{ $router->hostname ?: ($asset?->name ?? 'Unnamed Router') }}

                                </strong>



                                <span class="router-code-inline">

                                    {{ $asset?->asset_code ?? '—' }}

                                </span>



                            </div>



                        </div>

                    </td>





                    {{-- HOSTNAME / ROLE --}}

                    <td>



                        <div class="router-hostname-cell">



                            <strong>

                                {{ $router->hostname ?? '—' }}

                            </strong>



                            <span class="router-role-badge">

                                {{ ucfirst($router->router_role ?? '—') }}

                            </span>



                        </div>



                    </td>





                    {{-- MANAGEMENT IP --}}

                    <td>

                        <span class="router-ip">

                            {{ $router->management_ip ?? '—' }}

                        </span>

                    </td>





                    {{-- LOCATION --}}

                    <td>



                        @if ($asset?->location)



                            <div class="router-location">



                                <strong>

                                    {{ $asset->location->name }}

                                </strong>



                                @if ($asset->location->code)

                                    <span>

                                        {{ $asset->location->code }}

                                    </span>

                                @endif



                            </div>



                        @else



                            <span>—</span>



                        @endif



                    </td>





                    {{-- PROVIDER --}}

                    <td>



                        @if ($asset?->provider)



                            <span class="router-provider">

                                {{ $asset->provider->name }}

                            </span>



                        @else



                            <span>—</span>



                        @endif



                    </td>





                    {{-- LIFECYCLE --}}

                    <td>



                        <span

                            class="router-status-badge router-status-{{ $lifecycleStatus }}"

                        >

                            {{ ucfirst($lifecycleStatus) }}

                        </span>



                    </td>





                    {{-- OPERATIONAL --}}

                    <td>



                        <span

                            class="router-operational router-operational-{{ $operationalStatus }}"

                        >

                            {{ ucfirst($operationalStatus) }}

                        </span>



                    </td>





                    {{-- ACTIONS --}}

                    <td>



                        <div class="router-actions">



                            {{-- VIEW --}}

                            <button

                                type="button"

                                class="router-action-button router-action-view"

                                title="View Router"



                                data-router-view

                                data-router-id="{{ $router->id }}"



                                data-router-asset-code="{{ $asset?->asset_code ?? '' }}"

                                data-router-name="{{ $asset?->name ?? '' }}"

                                data-router-hostname="{{ $router->hostname ?? '' }}"

                                data-router-vendor="{{ $router->vendor ?? '' }}"

                                data-router-model="{{ $router->model ?? '' }}"

                                data-router-part-number="{{ $router->part_number ?? '' }}"

                                data-router-serial-number="{{ $asset?->serial_number ?? '' }}"

                                data-router-management-ip="{{ $router->management_ip ?? '' }}"

                                data-router-mac-address="{{ $router->mac_address ?? '' }}"

                                data-router-role="{{ $router->router_role ?? '' }}"

                                data-router-os="{{ $router->os ?? '' }}"

                                data-router-os-version="{{ $router->os_version ?? '' }}"

                                data-router-rack="{{ $router->rack ?? '' }}"

                                data-router-rack-u="{{ $router->rack_u ?? '' }}"

                                data-router-operational-status="{{ $operationalStatus }}"

                                data-router-status="{{ $lifecycleStatus }}"

                                data-router-location="{{ $asset?->location?->name ?? '' }}"

                                data-router-provider="{{ $asset?->provider?->name ?? '' }}"

                                data-router-description="{{ $asset?->description ?? '' }}"

                                data-router-notes="{{ $router->notes ?? '' }}"

                            >

                                View

                            </button>





                            {{-- EDIT --}}

                            @can('routers.edit')
<button

                                type="button"

                                class="router-action-button router-action-edit"

                                title="Edit Router"



                                data-router-edit

                                data-router-id="{{ $router->id }}"



                                data-router-asset-code="{{ $asset?->asset_code ?? '' }}"

                                data-router-name="{{ $asset?->name ?? '' }}"

                                data-router-hostname="{{ $router->hostname ?? '' }}"

                                data-router-vendor="{{ $router->vendor ?? '' }}"

                                data-router-model="{{ $router->model ?? '' }}"

                                data-router-part-number="{{ $router->part_number ?? '' }}"

                                data-router-serial-number="{{ $asset?->serial_number ?? '' }}"

                                data-router-management-ip="{{ $router->management_ip ?? '' }}"

                                data-router-mac-address="{{ $router->mac_address ?? '' }}"

                                data-router-role="{{ $router->router_role ?? '' }}"

                                data-router-os="{{ $router->os ?? '' }}"

                                data-router-os-version="{{ $router->os_version ?? '' }}"

                                data-router-rack="{{ $router->rack ?? '' }}"

                                data-router-rack-u="{{ $router->rack_u ?? '' }}"

                                data-router-operational-status="{{ $operationalStatus }}"

                                data-router-status="{{ $lifecycleStatus }}"

                                data-router-location-id="{{ $asset?->location_id ?? '' }}"

                                data-router-provider-id="{{ $asset?->provider_id ?? '' }}"

                                data-router-description="{{ $asset?->description ?? '' }}"

                                data-router-notes="{{ $router->notes ?? '' }}"

                            >

                                Edit

                            </button>
@endcan





                            {{-- DELETE --}}

                            @can('routers.delete')
<form

                                method="POST"

                                action="{{ route('routers.destroy', $router) }}"

                                class="router-delete-form"

                            >

                                @csrf

                                @method('DELETE')



                            <button&#x20;

    type="button"&#x20;

    class="router-action-button router-action-delete"&#x20;

    title="Delete Router"

    data-delete-router

    data-router-code="{{ $asset?->asset_code ?? $router->asset_code ?? '' }}"
                                    data-router-name="{{ $asset?->name ?? '' }}"

    data-delete-url="{{ route('routers.destroy', $router->id) }}"

>

</button>

                            </form>
@endcan



                        </div>



                    </td>



                </tr>



            @empty



                <tr>

                    <td colspan="8">



                        <div class="router-empty-state">



                            <div class="router-empty-icon">

                                RT

                            </div>



                            <strong>

                                No routers found

                            </strong>



                            <span>

                                Add your first router to start managing physical router assets.

                            </span>



                        </div>



                    </td>

                </tr>



            @endforelse



        </tbody>



    </table>

</div>





            {{-- =================================================

                 VISIBLE COUNT

            ================================================== --}}

<div class="router-list-footer">
    <span class="router-list-footer__text">
        Showing
        <strong id="visibleRoutersCount">{{ $totalRouters }}</strong>
        router(s)
    </span>
</div>



           



        </div>



    </div>



</div>





{{-- =========================================================

     ADD ROUTER MODAL — MASTER FORM MODAL

========================================================= --}}



@can('routers.create')

<x-modals.form

    id="routerModal"

    eyebrow="PHYSICAL ASSET"

    title="Add Router"

    description="Register a new router asset in NETASSET."

    formId="routerForm"

    submitText="Create Router"

>

@csrf





            {{-- BASIC INFORMATION --}}



            <div class="router-form-section">



                <div class="router-form-section-title">

                    Basic Information

                </div>





                <div class="router-form-grid">





                    <div class="router-form-field">



                        <label for="asset_code">

                            Asset Code

                        </label>



                        <input

                            type="text"

                            id="asset_code"

                            name="asset_code"

                            placeholder="RTR-0001"

                            required

                        >



                    </div>





                    <div class="router-form-field">



                        <label for="name">

                            Asset Name

                        </label>



                        <input

                            type="text"

                            id="name"

                            name="name"

                            placeholder="Core Router Jakarta"

                            required

                        >



                    </div>





                    <div class="router-form-field">



                        <label for="hostname">

                            Hostname

                        </label>



                        <input

                            type="text"

                            id="hostname"

                            name="hostname"

                            placeholder="RTR-JKT-CORE-01"

                        >



                    </div>





                    <div class="router-form-field">



                        <label for="serial_number">

                            Serial Number

                        </label>



                        <input

                            type="text"

                            id="serial_number"

                            name="serial_number"

                            placeholder="Serial number"

                        >



                    </div>





                    <div class="router-form-field">



                        <label for="vendor">

                            Vendor

                        </label>



                        <input

                            type="text"

                            id="vendor"

                            name="vendor"

                            placeholder="Cisco"

                        >



                    </div>





                    <div class="router-form-field">



                        <label for="model">

                            Model

                        </label>



                        <input

                            type="text"

                            id="model"

                            name="model"

                            placeholder="ASR 1001-X"

                        >



                    </div>





                    <div class="router-form-field">



                        <label for="part_number">

                            Part Number

                        </label>



                        <input

                            type="text"

                            id="part_number"

                            name="part_number"

                            placeholder="Part number"

                        >



                    </div>



                </div>



            </div>





            {{-- NETWORK --}}



            <div class="router-form-section">



                <div class="router-form-section-title">

                    Network

                </div>





                <div class="router-form-grid">





                    <div class="router-form-field">



                        <label for="management_ip">

                            Management IP

                        </label>



                        <input

                            type="text"

                            id="management_ip"

                            name="management_ip"

                            placeholder="10.0.0.1"

                        >



                    </div>





                    <div class="router-form-field">



                        <label for="mac_address">

                            MAC Address

                        </label>



                        <input

                            type="text"

                            id="mac_address"

                            name="mac_address"

                            placeholder="00:11:22:33:44:55"

                        >



                    </div>





                    <div class="router-form-field">



                        <label for="router_role">

                            Router Role

                        </label>



                        <select

                            id="router_role"

                            name="router_role"

                            required

                        >



                            <option value="">

                                Select role

                            </option>



                            <option value="core">

                                Core

                            </option>



                            <option value="edge">

                                Edge

                            </option>



                            <option value="distribution">

                                Distribution

                            </option>



                            <option value="access">

                                Access

                            </option>



                        </select>



                    </div>





                    <div class="router-form-field">



                        <label for="os">

                            OS

                        </label>



                        <input

                            type="text"

                            id="os"

                            name="os"

                            placeholder="IOS-XE"

                        >



                    </div>





                    <div class="router-form-field">



                        <label for="os_version">

                            OS Version

                        </label>



                        <input

                            type="text"

                            id="os_version"

                            name="os_version"

                            placeholder="17.9.4"

                        >



                    </div>



                </div>



            </div>





            {{-- LOCATION --}}



            <div class="router-form-section">



                <div class="router-form-section-title">

                    Location

                </div>





                <div class="router-form-grid">





                    <div class="router-form-field">



                        <label for="location_id">

                            Location

                        </label>



                        <select

                            id="location_id"

                            name="location_id"

                        >



                            <option value="">

                                Select location

                            </option>



                            @foreach ($locations as $location)



                                <option value="{{ $location->id }}">

                                    {{ $location->name }}

                                </option>



                            @endforeach



                        </select>



                    </div>





                    <div class="router-form-field">



                        <label for="rack">

                            Rack

                        </label>



                        <input

                            type="text"

                            id="rack"

                            name="rack"

                            placeholder="RACK-JKT-01"

                        >



                    </div>





                    <div class="router-form-field">



                        <label for="rack_u">

                            Rack U

                        </label>



                        <input

                            type="text"

                            id="rack_u"

                            name="rack_u"

                            placeholder="U20"

                        >



                    </div>



                </div>



            </div>





            {{-- PROVIDER --}}



            <div class="router-form-section">



                <div class="router-form-section-title">

                    Provider

                </div>





                <div class="router-form-grid">





                    <div class="router-form-field">



                        <label for="provider_id">

                            Provider

                        </label>



                        <select

                            id="provider_id"

                            name="provider_id"

                        >



                            <option value="">

                                Select provider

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





            {{-- STATUS --}}



            <div class="router-form-section">



                <div class="router-form-section-title">

                    Status

                </div>





                <div class="router-form-grid">





                    <div class="router-form-field">



                        <label for="status">

                            Lifecycle Status

                        </label>



                        <select

                            id="status"

                            name="status"

                            required

                        >



                            <option value="planned">

                                Planned

                            </option>



                            <option value="active" selected>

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





                    <div class="router-form-field">



                        <label for="operational_status">

                            Operational Status

                        </label>



                        <select

                            id="operational_status"

                            name="operational_status"

                            required

                        >



                            <option value="up" selected>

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





            {{-- DESCRIPTION --}}



            <div class="router-form-section">



                <div class="router-form-section-title">

                    Additional Information

                </div>





                <div class="router-form-field">



                    <label for="description">

                        Description

                    </label>



                    <textarea

                        id="description"

                        name="description"

                        rows="3"

                        placeholder="Router description..."

                    ></textarea>



                </div>





                <div class="router-form-field">



                    <label for="notes">

                        Notes

                    </label>



                    <textarea

                        id="notes"

                        name="notes"

                        rows="3"

                        placeholder="Additional notes..."

                    ></textarea>



                </div>



            </div>





            {{-- ACTIONS --}}

</x-modals.form>

@endcan



{{-- =========================================================

     VIEW ROUTER MODAL — MASTER VIEW MODAL

========================================================= --}}



<x-modals.view

    id="viewRouterModal"

    eyebrow="ROUTER DETAILS"

    title="Router"

    description="View complete router information."

>

<div class="router-detail-section">



                <div class="router-detail-section-title">

                    Basic Information

                </div>





                <div class="router-detail-grid">



                    <div>

                        <span>Asset Code</span>

                        <strong id="viewRouterAssetCode">—</strong>

                    </div>



                    <div>

                        <span>Serial Number</span>

                        <strong id="viewRouterSerialNumber">—</strong>

                    </div>



                    <div>

                        <span>Vendor</span>

                        <strong id="viewRouterVendor">—</strong>

                    </div>



                    <div>

                        <span>Model</span>

                        <strong id="viewRouterModel">—</strong>

                    </div>



                    <div>

                        <span>Part Number</span>

                        <strong id="viewRouterPartNumber">—</strong>

                    </div>



                    <div>

                        <span>Router Role</span>

                        <strong id="viewRouterRole">—</strong>

                    </div>



                </div>



            </div>





            <div class="router-detail-section">



                <div class="router-detail-section-title">

                    Network

                </div>





                <div class="router-detail-grid">



                    <div>

                        <span>Management IP</span>

                        <strong id="viewRouterManagementIp">—</strong>

                    </div>



                    <div>

                        <span>MAC Address</span>

                        <strong id="viewRouterMacAddress">—</strong>

                    </div>



                    <div>

                        <span>OS</span>

                        <strong id="viewRouterOs">—</strong>

                    </div>



                    <div>

                        <span>OS Version</span>

                        <strong id="viewRouterOsVersion">—</strong>

                    </div>



                </div>



            </div>





            <div class="router-detail-section">



                <div class="router-detail-section-title">

                    Location & Provider

                </div>





                <div class="router-detail-grid">



                    <div>

                        <span>Location</span>

                        <strong id="viewRouterLocation">—</strong>

                    </div>



                    <div>

                        <span>Rack</span>

                        <strong id="viewRouterRack">—</strong>

                    </div>



                    <div>

                        <span>Rack U</span>

                        <strong id="viewRouterRackU">—</strong>

                    </div>



                    <div>

                        <span>Provider</span>

                        <strong id="viewRouterProvider">—</strong>

                    </div>



                </div>



            </div>





            <div class="router-detail-section">



                <div class="router-detail-section-title">

                    Status

                </div>





                <div class="router-detail-grid">



                    <div>

                        <span>Lifecycle Status</span>

                        <strong id="viewRouterStatus">—</strong>

                    </div>



                    <div>

                        <span>Operational Status</span>

                        <strong id="viewRouterOperationalStatus">—</strong>

                    </div>



                </div>



            </div>





            <div class="router-detail-section">



                <div class="router-detail-section-title">

                    Description

                </div>



                <p id="viewRouterDescription">

                    —

                </p>



            </div>





            <div class="router-detail-section">



                <div class="router-detail-section-title">

                    Notes

                </div>



                <p id="viewRouterNotes">

                    —

                </p>



            </div>



        </div>

</x-modals.view>



{{-- =========================================================

     EDIT ROUTER MODAL — MASTER FORM MODAL

========================================================= --}}



@can('routers.edit')

<x-modals.form

    id="editRouterModal"

    eyebrow="PHYSICAL ASSET"

    title="Edit Router"

    description="Update router asset information."

    formId="editRouterForm"

    submitText="Save Changes"

>

@csrf



            @method('PUT')





            <div class="router-form-section">



                <div class="router-form-section-title">

                    Basic Information

                </div>





                <div class="router-form-grid">



                    <div class="router-form-field">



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





                    <div class="router-form-field">



                        <label for="edit_name">

                            Asset Name

                        </label>



                        <input

                            type="text"

                            id="edit_name"

                            name="name"

                            required

                        >



                    </div>





                    <div class="router-form-field">



                        <label for="edit_hostname">

                            Hostname

                        </label>



                        <input

                            type="text"

                            id="edit_hostname"

                            name="hostname"

                        >



                    </div>





                    <div class="router-form-field">



                        <label for="edit_serial_number">

                            Serial Number

                        </label>



                        <input

                            type="text"

                            id="edit_serial_number"

                            name="serial_number"

                        >



                    </div>





                    <div class="router-form-field">



                        <label for="edit_vendor">

                            Vendor

                        </label>



                        <input

                            type="text"

                            id="edit_vendor"

                            name="vendor"

                        >



                    </div>





                    <div class="router-form-field">



                        <label for="edit_model">

                            Model

                        </label>



                        <input

                            type="text"

                            id="edit_model"

                            name="model"

                        >



                    </div>





                    <div class="router-form-field">



                        <label for="edit_part_number">

                            Part Number

                        </label>



                        <input

                            type="text"

                            id="edit_part_number"

                            name="part_number"

                        >



                    </div>



                </div>



            </div>





            <div class="router-form-section">



                <div class="router-form-section-title">

                    Network

                </div>





                <div class="router-form-grid">



                    <div class="router-form-field">



                        <label for="edit_management_ip">

                            Management IP

                        </label>



                        <input

                            type="text"

                            id="edit_management_ip"

                            name="management_ip"

                        >



                    </div>





                    <div class="router-form-field">



                        <label for="edit_mac_address">

                            MAC Address

                        </label>



                        <input

                            type="text"

                            id="edit_mac_address"

                            name="mac_address"

                        >



                    </div>





                    <div class="router-form-field">



                        <label for="edit_router_role">

                            Router Role

                        </label>



                        <select

                            id="edit_router_role"

                            name="router_role"

                            required

                        >



                            <option value="core">

                                Core

                            </option>



                            <option value="edge">

                                Edge

                            </option>



                            <option value="distribution">

                                Distribution

                            </option>



                            <option value="access">

                                Access

                            </option>



                        </select>



                    </div>





                    <div class="router-form-field">



                        <label for="edit_os">

                            OS

                        </label>



                        <input

                            type="text"

                            id="edit_os"

                            name="os"

                        >



                    </div>





                    <div class="router-form-field">



                        <label for="edit_os_version">

                            OS Version

                        </label>



                        <input

                            type="text"

                            id="edit_os_version"

                            name="os_version"

                        >



                    </div>



                </div>



            </div>





            <div class="router-form-section">



                <div class="router-form-section-title">

                    Location

                </div>





                <div class="router-form-grid">



                    <div class="router-form-field">



                        <label for="edit_location_id">

                            Location

                        </label>



                        <select

                            id="edit_location_id"

                            name="location_id"

                        >



                            <option value="">

                                Select location

                            </option>



                            @foreach ($locations as $location)



                                <option value="{{ $location->id }}">

                                    {{ $location->name }}

                                </option>



                            @endforeach



                        </select>



                    </div>





                    <div class="router-form-field">



                        <label for="edit_rack">

                            Rack

                        </label>



                        <input

                            type="text"

                            id="edit_rack"

                            name="rack"

                        >



                    </div>





                    <div class="router-form-field">



                        <label for="edit_rack_u">

                            Rack U

                        </label>



                        <input

                            type="text"

                            id="edit_rack_u"

                            name="rack_u"

                        >



                    </div>



                </div>



            </div>





            <div class="router-form-section">



                <div class="router-form-section-title">

                    Provider

                </div>





                <div class="router-form-field">



                    <label for="edit_provider_id">

                        Provider

                    </label>



                    <select

                        id="edit_provider_id"

                        name="provider_id"

                    >



                        <option value="">

                            Select provider

                        </option>



                        @foreach ($providers as $provider)



                            <option value="{{ $provider->id }}">

                                {{ $provider->name }}

                            </option>



                        @endforeach



                    </select>



                </div>



            </div>





            <div class="router-form-section">



                <div class="router-form-section-title">

                    Status

                </div>





                <div class="router-form-grid">



                    <div class="router-form-field">



                        <label for="edit_status">

                            Lifecycle Status

                        </label>



                        <select

                            id="edit_status"

                            name="status"

                            required

                        >



                            <option value="planned">

                                Planned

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





                    <div class="router-form-field">



                        <label for="edit_operational_status">

                            Operational Status

                        </label>



                        <select

                            id="edit_operational_status"

                            name="operational_status"

                            required

                        >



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





            <div class="router-form-section">



                <div class="router-form-section-title">

                    Additional Information

                </div>





                <div class="router-form-field">



                    <label for="edit_description">

                        Description

                    </label>



                    <textarea

                        id="edit_description"

                        name="description"

                        rows="3"

                    ></textarea>



                </div>





                <div class="router-form-field">



                    <label for="edit_notes">

                        Notes

                    </label>



                    <textarea

                        id="edit_notes"

                        name="notes"

                        rows="3"

                    ></textarea>



                </div>



            </div>

</x-modals.form>

@endcan



{{-- =========================================================

     DELETE ROUTER MODAL — MASTER DELETE MODAL

========================================================= --}}



@can('routers.delete')

<x-modals.delete

    id="routerDeleteModal"

    title="Delete Router"

    description="This action cannot be undone."

    target="Router"

    targetLabel="Router"

    confirmText="Delete Router"

/>

@endcan



<script>

document.addEventListener('DOMContentLoaded', function () {



    /* =========================================================

       ROUTER MODALS — MASTER DIALOG SYSTEM

    ========================================================= */



    const routerModal = document.getElementById('routerModal');

    const viewRouterModal = document.getElementById('viewRouterModal');

    const editRouterModal = document.getElementById('editRouterModal');

    const deleteRouterModal = document.getElementById('routerDeleteModal');



    const routerForm = document.getElementById('routerForm');

    const editRouterForm = document.getElementById('editRouterForm');



    function openDialog(modal) {

        if (!modal) return;



        if (typeof modal.showModal === 'function') {

            if (!modal.open) {

                modal.showModal();

            }

        } else {

            modal.setAttribute('open', '');

        }

    }



    function closeDialog(modal) {

        if (!modal) return;



        if (typeof modal.close === 'function' && modal.open) {

            modal.close();

        } else {

            modal.removeAttribute('open');

        }

    }



    /* ---------------------------------------------------------

       CLOSE BUTTONS

    --------------------------------------------------------- */



    document.querySelectorAll('[data-modal-close]').forEach(function (button) {

        button.addEventListener('click', function () {

            const modalId = button.dataset.modalClose;

            closeDialog(document.getElementById(modalId));

        });

    });



    /* ---------------------------------------------------------

       CLICK OUTSIDE DIALOG

    --------------------------------------------------------- */



    document.querySelectorAll(

        '.netasset-view-modal, .netasset-form-modal, .netasset-delete-modal'

    ).forEach(function (modal) {



        modal.addEventListener('click', function (event) {

            const rect = modal.getBoundingClientRect();



            const clickedInside =

                event.clientX >= rect.left &&

                event.clientX <= rect.right &&

                event.clientY >= rect.top &&

                event.clientY <= rect.bottom;



            if (!clickedInside) {

                closeDialog(modal);

            }

        });



    });



    /* =========================================================

       ADD ROUTER

    ========================================================= */



    const addRouterButton = document.getElementById('addRouterButton');



    if (addRouterButton) {

        addRouterButton.addEventListener('click', function () {



            if (routerForm) {

                routerForm.reset();

                routerForm.action = "{{ route('routers.store') }}";

                routerForm.method = 'POST';

            }



            openDialog(routerModal);

        });

    }



    /* =========================================================

       VIEW ROUTER

    ========================================================= */



    document.querySelectorAll('[data-router-view]').forEach(function (button) {



        button.addEventListener('click', function () {



            const data = this.dataset;



            function setText(id, value) {

                const element = document.getElementById(id);



                if (element) {

                    element.textContent = value || '—';

                }

            }



            const viewTitle = viewRouterModal?.querySelector('.netasset-view-modal__title');

            const viewDescription = viewRouterModal?.querySelector('.netasset-view-modal__description');



            if (viewTitle) {

                viewTitle.textContent = data.routerName || 'Router';

            }



            if (viewDescription) {

                viewDescription.textContent = data.routerHostname || 'View complete router information.';

            }



            setText('viewRouterAssetCode', data.routerAssetCode);

            setText('viewRouterSerialNumber', data.routerSerialNumber);

            setText('viewRouterVendor', data.routerVendor);

            setText('viewRouterModel', data.routerModel);

            setText('viewRouterPartNumber', data.routerPartNumber);

            setText('viewRouterRole', data.routerRole);



            setText('viewRouterManagementIp', data.routerManagementIp);

            setText('viewRouterMacAddress', data.routerMacAddress);

            setText('viewRouterOs', data.routerOs);

            setText('viewRouterOsVersion', data.routerOsVersion);



            setText('viewRouterLocation', data.routerLocation);

            setText('viewRouterRack', data.routerRack);

            setText('viewRouterRackU', data.routerRackU);

            setText('viewRouterProvider', data.routerProvider);



            setText('viewRouterStatus', data.routerStatus);

            setText(

                'viewRouterOperationalStatus',

                data.routerOperationalStatus

            );



            setText('viewRouterDescription', data.routerDescription);

            setText('viewRouterNotes', data.routerNotes);



            openDialog(viewRouterModal);

        });



    });



    /* =========================================================

       EDIT ROUTER

    ========================================================= */



    document.querySelectorAll('[data-router-edit]').forEach(function (button) {



        button.addEventListener('click', function () {



            const data = this.dataset;



            if (editRouterForm && data.routerId) {

                editRouterForm.action = `/routers/${data.routerId}`;

                editRouterForm.method = 'POST';

            }



            function setValue(id, value) {

                const element = document.getElementById(id);



                if (element) {

                    element.value = value || '';

                }

            }



            setValue('edit_asset_code', data.routerAssetCode);

            setValue('edit_name', data.routerName);

            setValue('edit_hostname', data.routerHostname);

            setValue('edit_serial_number', data.routerSerialNumber);

            setValue('edit_vendor', data.routerVendor);

            setValue('edit_model', data.routerModel);

            setValue('edit_part_number', data.routerPartNumber);



            setValue('edit_management_ip', data.routerManagementIp);

            setValue('edit_mac_address', data.routerMacAddress);

            setValue('edit_router_role', data.routerRole);

            setValue('edit_os', data.routerOs);

            setValue('edit_os_version', data.routerOsVersion);



            setValue('edit_location_id', data.routerLocationId);

            setValue('edit_rack', data.routerRack);

            setValue('edit_rack_u', data.routerRackU);



            setValue('edit_provider_id', data.routerProviderId);



            setValue('edit_status', data.routerStatus);

            setValue(

                'edit_operational_status',

                data.routerOperationalStatus

            );



            setValue('edit_description', data.routerDescription);

            setValue('edit_notes', data.routerNotes);



            openDialog(editRouterModal);

        });



    });



    /* =========================================================

       DELETE ROUTER

    ========================================================= */



    let deleteUrl = null;



    const deleteCode =

        document.getElementById('deleteRouterCode');



    const confirmDelete =

        document.querySelector(

            '#routerDeleteModal .netasset-delete-modal__confirm'

        );



    document.querySelectorAll('[data-delete-router]').forEach(function (button) {



        button.addEventListener('click', function () {



            deleteUrl = button.dataset.deleteUrl || null;



            const routerCode =

                button.dataset.routerCode || 'Unknown Router';



            const routerName =

                button.dataset.routerName || '';



            const deleteTargetText = routerName

                ? `${routerCode} — ${routerName}`

                : routerCode;



            if (deleteCode) {

                deleteCode.textContent = deleteTargetText;

            }



            const deleteTargetElement =

                deleteRouterModal?.querySelector(

                    '.netasset-delete-modal__target'

                );



            if (deleteTargetElement) {

                deleteTargetElement.textContent = deleteTargetText;

            }



            openDialog(deleteRouterModal);

        });



    });



    if (confirmDelete) {



        confirmDelete.addEventListener('click', function () {



            if (!deleteUrl) {

                return;

            }



            const form = document.createElement('form');



            form.method = 'POST';

            form.action = deleteUrl;



            form.innerHTML = `

                @csrf

                @method('DELETE')

            `;



            document.body.appendChild(form);

            form.submit();

        });



    }



    /* =========================================================

       ESCAPE KEY

    ========================================================= */



    document.addEventListener('keydown', function (event) {



        if (event.key !== 'Escape') {

            return;

        }



        closeDialog(routerModal);

        closeDialog(viewRouterModal);

        closeDialog(editRouterModal);

        closeDialog(deleteRouterModal);



    });



});

</script>

@endsection


