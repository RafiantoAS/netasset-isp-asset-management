@extends('layouts.app')
@section('title', 'Routers')

@section('breadcrumb')
    <span>Asset Management</span>
    <span class="breadcrumb-separator">/</span>
    <span>Physical Assets</span>
    <span class="breadcrumb-separator">/</span>
    <span>Router</span>
@endsection

@section('topbar_title')
    Routers
@endsection

@section('topbar_actions')
    <button
        type="button"
        class="topbar-action-primary"
        id="addRouterButton"
    >
        <span>+</span>
        Add Router
    </button>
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


                            {{-- DELETE --}}
                            <form
                                method="POST"
                                action="{{ route('routers.destroy', $router) }}"
                                class="router-delete-form"
                            >
                                @csrf
                                @method('DELETE')

                            <button 
    type="button" 
    class="router-action-button router-action-delete" 
    title="Delete Router"
    data-delete-router
    data-router-code="{{ $router->asset_code }}"
    data-delete-url="{{ route('routers.destroy', $router->id) }}"
>
</button>
                            </form>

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

                Showing

                <strong id="visibleRoutersCount">
                    {{ $totalRouters }}
                </strong>

                router(s)

            </div>

        </div>

    </div>

</div>


{{-- =========================================================
     ADD ROUTER MODAL
========================================================= --}}

<div
    id="routerModal"
    class="router-modal"
    aria-hidden="true"
>

    <div
        id="routerModalOverlay"
        class="router-modal-overlay"
    ></div>


    <div
        class="router-modal-dialog"
        role="dialog"
        aria-modal="true"
        aria-labelledby="routerModalTitle"
    >

        <div class="router-modal-header">

            <div>

                <div class="router-modal-eyebrow">
                    PHYSICAL ASSET
                </div>

                <h2 id="routerModalTitle">
                    Add Router
                </h2>

                <p>
                    Register a new router asset in NETASSET.
                </p>

            </div>

            <button
                type="button"
                class="router-modal-close"
                id="closeRouterModal"
            >
                ×
            </button>

        </div>


        <form
            action="{{ route('routers.store') }}"
            method="POST"
            id="routerForm"
            class="router-form"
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

            <div class="router-modal-footer">

                <button
                    type="button"
                    class="router-button router-button-secondary"
                    id="cancelRouterModal"
                >
                    Cancel
                </button>

                <button
                    type="submit"
                    class="router-button router-button-primary"
                >
                    Create Router
                </button>

            </div>

        </form>

    </div>

</div>


{{-- =========================================================
     VIEW ROUTER MODAL
========================================================= --}}

<div
    id="viewRouterModal"
    class="router-modal"
    aria-hidden="true"
>

    <div
        id="viewRouterModalOverlay"
        class="router-modal-overlay"
    ></div>


    <div
        class="router-modal-dialog router-view-dialog"
        role="dialog"
        aria-modal="true"
    >

        <div class="router-modal-header">

            <div>

                <div class="router-modal-eyebrow">
                    ROUTER DETAILS
                </div>

                <h2 id="viewRouterName">
                    Router
                </h2>

                <p id="viewRouterHostname">
                    —
                </p>

            </div>

            <button
                type="button"
                class="router-modal-close"
                id="closeViewRouterModal"
            >
                ×
            </button>

        </div>


        <div class="router-details">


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


        <div class="router-modal-footer">

            <button
                type="button"
                class="router-button router-button-secondary"
                id="closeViewRouterButton"
            >
                Close
            </button>

        </div>

    </div>

</div>


{{-- =========================================================
     EDIT ROUTER MODAL
========================================================= --}}

<div
    id="editRouterModal"
    class="router-modal"
    aria-hidden="true"
>

    <div
        id="editRouterModalOverlay"
        class="router-modal-overlay"
    ></div>


    <div
        class="router-modal-dialog"
        role="dialog"
        aria-modal="true"
    >

        <div class="router-modal-header">

            <div>

                <div class="router-modal-eyebrow">
                    PHYSICAL ASSET
                </div>

                <h2>
                    Edit Router
                </h2>

                <p>
                    Update router asset information.
                </p>

            </div>

            <button
                type="button"
                class="router-modal-close"
                id="closeEditRouterModal"
            >
              ×
            </button>

        </div>


        <form
            method="POST"
            id="editRouterForm"
            class="router-form"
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


            <div class="router-modal-footer">

                <button
                    type="button"
                    class="router-button router-button-secondary"
                    id="cancelEditRouter"
                >
                    Cancel
                </button>

                <button
                    type="submit"
                    class="router-button router-button-primary"
                >
                    Save Changes
                </button>

            </div>

        </form>

    </div>

</div>

{{-- =========================================================
     DELETE ROUTER MODAL
     ========================================================= --}}
<div class="router-delete-modal"
     id="routerDeleteModal"
     aria-hidden="true">

    <div class="router-delete-overlay"
         data-close-delete-modal></div>

    <div class="router-delete-dialog"
         role="dialog"
         aria-modal="true"
         aria-labelledby="routerDeleteTitle">

        {{-- HEADER --}}
        <div class="router-delete-header">

            <div>
                <div class="router-delete-eyebrow">
                    PHYSICAL ASSET
                </div>

                <h2 id="routerDeleteTitle">
                    Delete Router
                </h2>

                <p>
                    This action cannot be undone.
                </p>
            </div>

            <button type="button"
                    class="router-delete-close"
                    data-close-delete-modal
                    aria-label="Close">
                ×
            </button>

        </div>

        {{-- CONTENT --}}
        <div class="router-delete-content">

            <div class="router-delete-warning-icon">
                !
            </div>

            <div class="router-delete-message">

                <strong>
                    Delete <span id="deleteRouterCode">ROUTER-001</span>?
                </strong>

                <p>
                    Are you sure you want to delete this router?
                    The router record will be permanently removed.
                </p>

            </div>

        </div>

        {{-- FOOTER --}}
        <div class="router-delete-footer">

            <button type="button"
                    class="router-delete-cancel"
                    data-close-delete-modal>
                Cancel
            </button>

            <button type="button"
                    class="router-delete-confirm"
                    id="confirmRouterDelete">
                Delete Router
            </button>

        </div>

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const deleteModal = document.getElementById('routerDeleteModal');
    const deleteCode = document.getElementById('deleteRouterCode');
    const confirmDelete = document.getElementById('confirmRouterDelete');

    if (!deleteModal || !confirmDelete) {
        return;
    }

    let deleteUrl = null;

    /* --------------------------------------------------------------
       OPEN DELETE MODAL
       -------------------------------------------------------------- */

    document.querySelectorAll('[data-delete-router]').forEach(function (button) {

        button.addEventListener('click', function () {

            deleteUrl = button.dataset.deleteUrl;

            const routerCode = button.dataset.routerCode || 'this router';

            deleteCode.textContent = routerCode;

            deleteModal.classList.add('is-open');
            deleteModal.setAttribute('aria-hidden', 'false');

        });

    });

    /* --------------------------------------------------------------
       CLOSE DELETE MODAL
       -------------------------------------------------------------- */

    function closeDeleteModal() {

        deleteModal.classList.remove('is-open');
        deleteModal.setAttribute('aria-hidden', 'true');

        deleteUrl = null;
    }

    document.querySelectorAll('[data-close-delete-modal]').forEach(function (element) {

        element.addEventListener('click', function () {
            closeDeleteModal();
        });

    });

    /* --------------------------------------------------------------
       CONFIRM DELETE
       -------------------------------------------------------------- */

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

    /* --------------------------------------------------------------
       ESCAPE KEY
       -------------------------------------------------------------- */

    document.addEventListener('keydown', function (event) {

        if (
            event.key === 'Escape' &&
            deleteModal.classList.contains('is-open')
        ) {
            closeDeleteModal();
        }

    });

});
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    /* =========================================================
       HELPER MODAL
    ========================================================= */

    function openModal(modal) {
        if (!modal) return;

        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');

        document.body.classList.add('modal-open');
    }

    function closeModal(modal) {
        if (!modal) return;

        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');

        document.body.classList.remove('modal-open');
    }


    /* =========================================================
       ADD ROUTER
    ========================================================= */

    const addRouterButton = document.getElementById('addRouterButton');
    const routerModal = document.getElementById('routerModal');
    const closeRouterModal = document.getElementById('closeRouterModal');
    const cancelRouterModal = document.getElementById('cancelRouterModal');
    const routerModalOverlay = document.getElementById('routerModalOverlay');

    if (addRouterButton) {
        addRouterButton.addEventListener('click', function () {

            const form = document.getElementById('routerForm');

            if (form) {
                form.reset();
            }

            openModal(routerModal);
        });
    }

    if (closeRouterModal) {
        closeRouterModal.addEventListener('click', function () {
            closeModal(routerModal);
        });
    }

    if (cancelRouterModal) {
        cancelRouterModal.addEventListener('click', function () {
            closeModal(routerModal);
        });
    }

    if (routerModalOverlay) {
        routerModalOverlay.addEventListener('click', function () {
            closeModal(routerModal);
        });
    }


    /* =========================================================
       VIEW ROUTER
    ========================================================= */

    const viewRouterModal = document.getElementById('viewRouterModal');
    const closeViewRouterModal =
        document.getElementById('closeViewRouterModal');

    const closeViewRouterButton =
        document.getElementById('closeViewRouterButton');

    const viewOverlay =
        document.getElementById('viewRouterModalOverlay');


    document.querySelectorAll('[data-router-view]').forEach(function (button) {

        button.addEventListener('click', function () {

            const data = this.dataset;

            const setText = function (id, value) {
                const element = document.getElementById(id);

                if (element) {
                    element.textContent = value || '—';
                }
            };


            setText('viewRouterName', data.routerName);
            setText('viewRouterHostname', data.routerHostname);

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

            openModal(viewRouterModal);
        });

    });


    if (closeViewRouterModal) {
        closeViewRouterModal.addEventListener('click', function () {
            closeModal(viewRouterModal);
        });
    }

    if (closeViewRouterButton) {
        closeViewRouterButton.addEventListener('click', function () {
            closeModal(viewRouterModal);
        });
    }

    if (viewOverlay) {
        viewOverlay.addEventListener('click', function () {
            closeModal(viewRouterModal);
        });
    }


    /* =========================================================
       EDIT ROUTER
    ========================================================= */

    const editRouterModal =
        document.getElementById('editRouterModal');

    const closeEditRouterModal =
        document.getElementById('closeEditRouterModal');

    const cancelEditRouter =
        document.getElementById('cancelEditRouter');

    const editOverlay =
        document.getElementById('editRouterModalOverlay');

    const editRouterForm =
        document.getElementById('editRouterForm');


    document.querySelectorAll('[data-router-edit]').forEach(function (button) {

        button.addEventListener('click', function () {

            const data = this.dataset;


            /* =============================================
               FORM ACTION
            ============================================= */

            if (editRouterForm && data.routerId) {

                editRouterForm.action =
                    `/routers/${data.routerId}`;
            }


            /* =============================================
               HELPER SET VALUE
            ============================================= */

            const setValue = function (id, value) {

                const element = document.getElementById(id);

                if (element) {
                    element.value = value || '';
                }
            };


            /* =============================================
               BASIC INFORMATION
            ============================================= */

            setValue(
                'edit_asset_code',
                data.routerAssetCode
            );

            setValue(
                'edit_name',
                data.routerName
            );

            setValue(
                'edit_hostname',
                data.routerHostname
            );

            setValue(
                'edit_serial_number',
                data.routerSerialNumber
            );

            setValue(
                'edit_vendor',
                data.routerVendor
            );

            setValue(
                'edit_model',
                data.routerModel
            );

            setValue(
                'edit_part_number',
                data.routerPartNumber
            );


            /* =============================================
               NETWORK
            ============================================= */

            setValue(
                'edit_management_ip',
                data.routerManagementIp
            );

            setValue(
                'edit_mac_address',
                data.routerMacAddress
            );

            setValue(
                'edit_router_role',
                data.routerRole
            );

            setValue(
                'edit_os',
                data.routerOs
            );

            setValue(
                'edit_os_version',
                data.routerOsVersion
            );


            /* =============================================
               LOCATION
            ============================================= */

            setValue(
                'edit_location_id',
                data.routerLocationId
            );

            setValue(
                'edit_rack',
                data.routerRack
            );

            setValue(
                'edit_rack_u',
                data.routerRackU
            );


            /* =============================================
               PROVIDER
            ============================================= */

            setValue(
                'edit_provider_id',
                data.routerProviderId
            );


            /* =============================================
               STATUS
            ============================================= */

            setValue(
                'edit_status',
                data.routerStatus
            );

            setValue(
                'edit_operational_status',
                data.routerOperationalStatus
            );


            /* =============================================
               ADDITIONAL INFORMATION
            ============================================= */

            setValue(
                'edit_description',
                data.routerDescription
            );

            setValue(
                'edit_notes',
                data.routerNotes
            );


            /* =============================================
               OPEN MODAL
            ============================================= */

            openModal(editRouterModal);

        });

    });


    /* =========================================================
       CLOSE EDIT MODAL
    ========================================================= */

    if (closeEditRouterModal) {

        closeEditRouterModal.addEventListener('click', function () {
            closeModal(editRouterModal);
        });

    }

    if (cancelEditRouter) {

        cancelEditRouter.addEventListener('click', function () {
            closeModal(editRouterModal);
        });

    }

    if (editOverlay) {

        editOverlay.addEventListener('click', function () {
            closeModal(editRouterModal);
        });

    }


    /* =========================================================
       ESC KEY
    ========================================================= */

    document.addEventListener('keydown', function (event) {

        if (event.key !== 'Escape') return;

        closeModal(routerModal);
        closeModal(viewRouterModal);
        closeModal(editRouterModal);

    });

});
</script>

@endsection
