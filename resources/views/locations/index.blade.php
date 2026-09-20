@extends('layouts.app')

@section('title', 'Locations')

@push('styles')
    @vite('resources/css/locations.css')
@endpush

@section('breadcrumb')
    <span>Locations</span>
    <span class="breadcrumb-separator">/</span>
    <span>All Locations</span>
@endsection

@section('topbar_title')
    Locations
@endsection

@section('topbar_subtitle')
    Manage network locations, sites, facilities, and location hierarchy in NETASSET.
@endsection

@section('topbar_actions')
    <button
        type="button"
        class="topbar-action-primary"
        id="openAddLocationModal"
    >
        + Add Location
    </button>
@endsection

@section('content')

@php
    /*
    |--------------------------------------------------------------------------
    | Safe fallback
    |--------------------------------------------------------------------------
    | The controller should ideally provide $parentLocations.
    | This fallback prevents the Blade from crashing when the variable
    | has not been passed yet.
    */
    $parentLocations = $parentLocations ?? collect();

    $totalLocations = $locations->count();

    $activeLocations = $locations->where('status', 'active')->count();

    $inactiveLocations = $locations->where('status', 'inactive')->count();

    $topLevelLocations = $locations->whereNull('parent_id')->count();

    $childLocations = $locations->whereNotNull('parent_id')->count();
@endphp


<div class="locations-page">

    <div class="locations-container">


        {{-- =========================================================
             VALIDATION / SESSION ALERT
        ========================================================== --}}

        @if ($errors->any())

            <div class="locations-alert locations-alert-error">

                <strong>
                    Please fix the following errors:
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


        @if (session('success'))

            <div class="locations-alert locations-alert-success">

                {{ session('success') }}

            </div>

        @endif


        {{-- =========================================================
             FILTER CONTAINER
        ========================================================== --}}

        <section class="locations-list-card">

            <div class="locations-filter-container">

                <div class="locations-search-wrapper">

                    <span class="locations-search-icon">
                        ⌕
                    </span>

                    <input
                        type="search"
                        id="locationSearch"
                        class="locations-search-input"
                        placeholder="Search locations..."
                        autocomplete="off"
                    >

                </div>


                <select
                    id="locationTypeFilter"
                    class="locations-filter-select"
                >

                    <option value="">
                        All Types
                    </option>

                    <option value="POP">
                        POP
                    </option>

                    <option value="Data Center">
                        Data Center
                    </option>

                    <option value="Building">
                        Building
                    </option>

                    <option value="Floor">
                        Floor
                    </option>

                    <option value="Room">
                        Room
                    </option>

                    <option value="Rack">
                        Rack
                    </option>

                    <option value="Other">
                        Other
                    </option>

                </select>


                <select
                    id="locationStatusFilter"
                    class="locations-filter-select"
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

                </select>

            </div>


            {{-- =====================================================
                 STATISTICS
            ====================================================== --}}

            <div class="locations-statistics">

                <div
                    class="locations-stat-item is-active"
                    data-stat-filter=""
                >

                    <span class="locations-stat-label">
                        TOTAL LOCATIONS
                    </span>

                    <strong
                        class="locations-stat-value"
                        id="totalLocationsCount"
                    >
                        {{ $totalLocations }}
                    </strong>

                </div>


                <div
                    class="locations-stat-item"
                    data-stat-filter="active"
                >

                    <span class="locations-stat-label">
                        ACTIVE
                    </span>

                    <strong
                        class="locations-stat-value"
                        id="activeLocationsCount"
                    >
                        {{ $activeLocations }}
                    </strong>

                </div>


                <div
                    class="locations-stat-item"
                    data-stat-filter="inactive"
                >

                    <span class="locations-stat-label">
                        INACTIVE
                    </span>

                    <strong
                        class="locations-stat-value"
                        id="inactiveLocationsCount"
                    >
                        {{ $inactiveLocations }}
                    </strong>

                </div>

                <div
    class="locations-stat-item"
    data-stat-filter="top-level"
>
    <span class="locations-stat-label">
        TOP LEVEL
    </span>

    <strong
        class="locations-stat-value"
        id="topLevelLocationsCount"
    >
        {{ $topLevelLocations }}
    </strong>
</div>


<div
    class="locations-stat-item"
    data-stat-filter="child"
>
    <span class="locations-stat-label">
        CHILD LOCATIONS
    </span>

    <strong
        class="locations-stat-value"
        id="childLocationsCount"
    >
        {{ $childLocations }}
    </strong>
</div>
                

            </div>


            {{-- =====================================================
                 TABLE
            ====================================================== --}}

            <div class="locations-table-wrapper">

                <table class="locations-table">

                    <thead>

                        <tr>

                            <th>
                                LOCATION
                            </th>

                            <th>
                                TYPE
                            </th>

                            <th>
                                PARENT LOCATION
                            </th>

                            <th>
                                COORDINATES
                            </th>

                            <th>
                                ADDRESS
                            </th>

                            <th>
                                STATUS
                            </th>

                            <th>
                                ACTIONS
                            </th>

                        </tr>

                    </thead>


                    <tbody id="locationsTableBody">

                        @forelse ($locations as $location)

                            <tr
                                class="location-row"
                                data-location-id="{{ $location->id }}"
                                data-location-name="{{ strtolower($location->name ?? '') }}"
                                data-location-code="{{ strtolower($location->location_code ?? '') }}"
                                data-location-type="{{ strtolower($location->type ?? '') }}"
                                data-location-status="{{ strtolower($location->status ?? '') }}"
                            >

                                {{-- LOCATION --}}

                                <td>

                                    <div class="location-identity">

    <div class="location-identity-content">
        <strong>
            {{ $location->name }}
        </strong>

        <span class="location-code">
            {{ $location->location_code }}
        </span>
    </div>

</div>


                                </td>


                                {{-- TYPE --}}

                                <td>

                                    <span class="location-type-badge">

                                        {{ $location->type }}

                                    </span>

                                </td>


                                {{-- PARENT LOCATION --}}

                                <td>

                                    @if ($location->parent)

                                        <a
                                            href="{{ route('locations.show', $location->parent) }}"
                                            class="location-parent-link"
                                        >

                                            {{ $location->parent->name }}

                                        </a>

                                    @else

                                        <span class="location-muted">
                                            No Parent
                                        </span>

                                    @endif

                                </td>


                                {{-- COORDINATES --}}

                                <td>

                                    @if ($location->coordinates)

                                        <span class="location-coordinates">

                                            {{ $location->coordinates }}

                                        </span>

                                    @else

                                        <span class="location-muted">
                                            —
                                        </span>

                                    @endif

                                </td>


                                {{-- ADDRESS --}}

                                <td>

                                    <div class="location-address">

                                        {{ $location->address ?? '—' }}

                                    </div>

                                </td>


                                {{-- STATUS --}}

                                <td>

                                    @if ($location->status === 'active')

                                        <span class="location-status-badge location-status-active">

                                            <span class="location-status-dot"></span>

                                            Active

                                        </span>

                                    @else

                                        <span class="location-status-badge location-status-inactive">

                                            <span class="location-status-dot"></span>

                                            Inactive

                                        </span>

                                    @endif

                                </td>


                                {{-- ACTIONS --}}

                                <td>

                                    <div class="location-actions">

                                        {{-- VIEW --}}

                                        <button
                                            type="button"
                                            class="locations-button locations-button-view js-view-location"
                                            data-location-id="{{ $location->id }}"
                                        >
                                            View
                                        </button>


                                        {{-- EDIT --}}

                                        <button
                                            type="button"
                                            class="locations-button locations-button-edit js-edit-location"
                                            data-location-id="{{ $location->id }}"
                                        >
                                            Edit
                                        </button>


                                        {{-- DELETE --}}

                                        <button
                                            type="button"
                                            class="locations-button locations-button-delete js-delete-location"
                                            data-location-id="{{ $location->id }}"
                                            data-location-name="{{ $location->name }}"
                                        >
                                            Delete
                                        </button>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr id="locationsEmptyRow">

                                <td
                                    colspan="7"
                                    class="locations-empty-state"
                                >

                                    <div class="locations-empty-icon">
                                        —
                                    </div>

                                    <strong>
                                        No locations found
                                    </strong>

                                    <p>
                                        Add your first network location to get started.
                                    </p>

                                    <button
                                        type="button"
                                        class="topbar-action-primary"
                                        id="openAddLocationModalEmpty"
                                    >
                                        + Add Location
                                    </button>

                                </td>

                            </tr>

                        @endforelse


                        <tr
                            id="locationsNoSearchResults"
                            class="locations-no-search-results"
                            style="display:none;"
                        >

                            <td
                                colspan="7"
                                class="locations-empty-state"
                            >

                                <strong>
                                    No matching locations
                                </strong>

                                <p>
                                    Try changing your search or filters.
                                </p>

                            </td>

                        </tr>

                    </tbody>

                </table>

            </div>


            {{-- =====================================================
                 TABLE FOOTER
            ====================================================== --}}

            <div class="locations-table-footer">

                <span id="locationsResultCount">

                    Menampilkan
                    {{ $totalLocations }}
                    location

                </span>

            </div>

        </section>

    </div>

</div>



{{-- =================================================================
     ADD LOCATION MODAL
================================================================== --}}

<dialog
    id="addLocationModal"
    class="locations-modal"
>

    <div class="locations-modal-container">


        <div class="locations-modal-header">

            <div>

                <div class="locations-modal-eyebrow">
                    LOCATION MANAGEMENT
                </div>

                <h2>
                    Add Location
                </h2>

                <p>
                    Create a new network location in NETASSET.
                </p>

            </div>


            <button
                type="button"
                class="locations-modal-close"
                id="closeAddLocationModal"
                aria-label="Close"
            >
                ×
            </button>

        </div>



        <form
            action="{{ route('locations.store') }}"
            method="POST"
            id="addLocationForm"
        >

            @csrf


            {{-- BASIC INFORMATION --}}

            <section class="locations-form-section">

                <div class="locations-form-section-header">

                    <h3>
                        Basic Information
                    </h3>

                    <p>
                        Add the primary information for this location.
                    </p>

                </div>


                <div class="locations-form-grid">


                    {{-- LOCATION CODE --}}

                    <div class="locations-form-group">

                        <label for="add_location_code">

                            Location Code

                            <span class="required">
                                *
                            </span>

                        </label>

                        <input
                            type="text"
                            id="add_location_code"
                            name="location_code"
                            value="{{ old('location_code') }}"
                            placeholder="LOC-JKT-001"
                            required
                        >

                        <small>
                            Location code must be unique.
                        </small>

                    </div>


                    {{-- NAME --}}

                    <div class="locations-form-group">

                        <label for="add_location_name">

                            Location Name

                            <span class="required">
                                *
                            </span>

                        </label>

                        <input
                            type="text"
                            id="add_location_name"
                            name="name"
                            value="{{ old('name') }}"
                            placeholder="Jakarta Main Data Center"
                            required
                        >

                    </div>


                    {{-- TYPE --}}

                    <div class="locations-form-group">

                        <label for="add_location_type">

                            Location Type

                            <span class="required">
                                *
                            </span>

                        </label>

                        <select
                            id="add_location_type"
                            name="type"
                            required
                        >

                            <option value="">
                                Select location type
                            </option>

                            <option value="POP">
                                POP
                            </option>

                            <option value="Data Center">
                                Data Center
                            </option>

                            <option value="Building">
                                Building
                            </option>

                            <option value="Floor">
                                Floor
                            </option>

                            <option value="Room">
                                Room
                            </option>

                            <option value="Rack">
                                Rack
                            </option>

                            <option value="Other">
                                Other
                            </option>

                        </select>

                    </div>


                    {{-- STATUS --}}

                    <div class="locations-form-group">

                        <label for="add_location_status">

                            Status

                            <span class="required">
                                *
                            </span>

                        </label>

                        <select
                            id="add_location_status"
                            name="status"
                            required
                        >

                            <option value="active">
                                Active
                            </option>

                            <option value="inactive">
                                Inactive
                            </option>

                        </select>

                    </div>

                </div>

            </section>



            {{-- LOCATION HIERARCHY --}}

            <section class="locations-form-section">

                <div class="locations-form-section-header">

                    <h3>
                        Location Hierarchy
                    </h3>

                    <p>
                        Define where this location belongs in the network hierarchy.
                    </p>

                </div>


                <div class="locations-form-grid">

                    <div class="locations-form-group">

                        <label for="add_location_parent">

                            Parent Location

                        </label>

                        <select
                            id="add_location_parent"
                            name="parent_id"
                        >

                            <option value="">
                                No Parent
                            </option>

                            @foreach ($parentLocations as $parentLocation)

                                <option
                                    value="{{ $parentLocation->id }}"
                                    {{ old('parent_id') == $parentLocation->id ? 'selected' : '' }}
                                >

                                    {{ $parentLocation->name }}
                                    ({{ $parentLocation->location_code }})

                                </option>

                            @endforeach

                        </select>

                        <small>
                            Leave empty if this is a top-level location.
                        </small>

                    </div>

                </div>

            </section>



            {{-- LOCATION DETAILS --}}

            <section class="locations-form-section">

                <div class="locations-form-section-header">

                    <h3>
                        Location Details
                    </h3>

                    <p>
                        Add physical and address information for this location.
                    </p>

                </div>


                <div class="locations-form-grid">


                    {{-- COORDINATES --}}

                    <div class="locations-form-group">

                        <label for="add_location_coordinates">

                            Coordinates

                        </label>

                        <input
                            type="text"
                            id="add_location_coordinates"
                            name="coordinates"
                            value="{{ old('coordinates') }}"
                            placeholder="-6.2088, 106.8456"
                        >

                        <small>
                            Example: latitude, longitude.
                        </small>

                    </div>


                    {{-- ADDRESS --}}

                    <div class="locations-form-group locations-form-group-full">

                        <label for="add_location_address">
                            Address
                        </label>

                        <textarea
                            id="add_location_address"
                            name="address"
                            rows="4"
                            placeholder="Jl. Gatot Subroto, Jakarta Selatan"
                        >{{ old('address') }}</textarea>

                    </div>


                    {{-- DESCRIPTION --}}

                    <div class="locations-form-group locations-form-group-full">

                        <label for="add_location_description">
                            Description
                        </label>

                        <textarea
                            id="add_location_description"
                            name="description"
                            rows="4"
                            placeholder="Additional information about this location..."
                        >{{ old('description') }}</textarea>

                    </div>

                </div>

            </section>



            {{-- FORM FOOTER --}}

            <div class="locations-form-footer">

                <button
                    type="button"
                    class="locations-button locations-button-secondary"
                    id="cancelAddLocation"
                >
                    Cancel
                </button>

                <button
                    type="submit"
                    class="locations-button locations-button-primary"
                >
                    Save Location
                </button>

            </div>

        </form>

    </div>

</dialog>



{{-- =================================================================
     VIEW LOCATION MODAL
================================================================== --}}

<dialog
    id="viewLocationModal"
    class="locations-modal"
>

    <div class="locations-modal-container locations-view-modal-container">


        <div class="locations-modal-header">

            <div>

                <div class="locations-modal-eyebrow">
                    LOCATION DETAILS
                </div>

                <h2 id="viewLocationTitle">
                    Location Details
                </h2>

                <p id="viewLocationSubtitle">
                    Network location information.
                </p>

            </div>


            <button
                type="button"
                class="locations-modal-close"
                id="closeViewLocationModal"
                aria-label="Close"
            >
                ×
            </button>

        </div>



        <div class="location-detail-content">


            {{-- OVERVIEW --}}

            <section class="location-detail-section">

                <div class="location-detail-section-header">

                    <div>

                        <div class="locations-page-eyebrow">
                            OVERVIEW
                        </div>

                        <h3>
                            Location Information
                        </h3>

                        <p>
                            Primary information for this network location.
                        </p>

                    </div>

                </div>


                <div class="location-detail-grid">


                    <div class="location-detail-field">

                        <span class="location-detail-field-label">
                            Location Code
                        </span>

                        <span
                            class="location-detail-field-value location-detail-mono"
                            id="viewLocationCode"
                        >
                            —
                        </span>

                    </div>


                    <div class="location-detail-field">

                        <span class="location-detail-field-label">
                            Location Name
                        </span>

                        <span
                            class="location-detail-field-value"
                            id="viewLocationName"
                        >
                            —
                        </span>

                    </div>


                    <div class="location-detail-field">

                        <span class="location-detail-field-label">
                            Location Type
                        </span>

                        <span
                            class="location-detail-field-value"
                            id="viewLocationType"
                        >
                            —
                        </span>

                    </div>


                    <div class="location-detail-field">

                        <span class="location-detail-field-label">
                            Status
                        </span>

                        <span
                            class="location-detail-field-value"
                            id="viewLocationStatus"
                        >
                            —
                        </span>

                    </div>


                    <div class="location-detail-field">

                        <span class="location-detail-field-label">
                            Parent Location
                        </span>

                        <span
                            class="location-detail-field-value"
                            id="viewLocationParent"
                        >
                            —
                        </span>

                    </div>


                    <div class="location-detail-field">

                        <span class="location-detail-field-label">
                            Coordinates
                        </span>

                        <span
                            class="location-detail-field-value location-detail-mono"
                            id="viewLocationCoordinates"
                        >
                            —
                        </span>

                    </div>


                    <div class="location-detail-field location-detail-field-full">

                        <span class="location-detail-field-label">
                            Address
                        </span>

                        <span
                            class="location-detail-field-value"
                            id="viewLocationAddress"
                        >
                            —
                        </span>

                    </div>


                    <div class="location-detail-field location-detail-field-full">

                        <span class="location-detail-field-label">
                            Description
                        </span>

                        <span
                            class="location-detail-field-value location-detail-description"
                            id="viewLocationDescription"
                        >
                            —
                        </span>

                    </div>

                </div>

            </section>



            {{-- VIEW FOOTER --}}

            <div class="locations-form-footer">

                <button
                    type="button"
                    class="locations-button locations-button-secondary"
                    id="closeViewLocationFooter"
                >
                    Close
                </button>

                <button
                    type="button"
                    class="locations-button locations-button-primary"
                    id="viewLocationEditButton"
                >
                    Edit Location
                </button>

            </div>

        </div>

    </div>

</dialog>



{{-- =================================================================
     EDIT LOCATION MODAL
================================================================== --}}

<dialog
    id="editLocationModal"
    class="locations-modal"
>

    <div class="locations-modal-container">


        <div class="locations-modal-header">

            <div>

                <div class="locations-modal-eyebrow">
                    LOCATION MANAGEMENT
                </div>

                <h2>
                    Edit Location
                </h2>

                <p>
                    Update network location information in NETASSET.
                </p>

            </div>


            <button
                type="button"
                class="locations-modal-close"
                id="closeEditLocationModal"
                aria-label="Close"
            >
                ×
            </button>

        </div>



        <form
            method="POST"
            id="editLocationForm"
        >

            @csrf

            @method('PUT')


            {{-- BASIC INFORMATION --}}

            <section class="locations-form-section">

                <div class="locations-form-section-header">

                    <h3>
                        Basic Information
                    </h3>

                    <p>
                        Update the primary information for this location.
                    </p>

                </div>


                <div class="locations-form-grid">


                    {{-- CODE --}}

                    <div class="locations-form-group">

                        <label for="edit_location_code">

                            Location Code

                            <span class="required">
                                *
                            </span>

                        </label>

                        <input
                            type="text"
                            id="edit_location_code"
                            name="location_code"
                            required
                        >

                        <small>
                            Location code must be unique.
                        </small>

                    </div>


                    {{-- NAME --}}

                    <div class="locations-form-group">

                        <label for="edit_location_name">

                            Location Name

                            <span class="required">
                                *
                            </span>

                        </label>

                        <input
                            type="text"
                            id="edit_location_name"
                            name="name"
                            required
                        >

                    </div>


                    {{-- TYPE --}}

                    <div class="locations-form-group">

                        <label for="edit_location_type">

                            Location Type

                            <span class="required">
                                *
                            </span>

                        </label>

                        <select
                            id="edit_location_type"
                            name="type"
                            required
                        >

                            <option value="">
                                Select location type
                            </option>

                            <option value="POP">
                                POP
                            </option>

                            <option value="Data Center">
                                Data Center
                            </option>

                            <option value="Building">
                                Building
                            </option>

                            <option value="Floor">
                                Floor
                            </option>

                            <option value="Room">
                                Room
                            </option>

                            <option value="Rack">
                                Rack
                            </option>

                            <option value="Other">
                                Other
                            </option>

                        </select>

                    </div>


                    {{-- STATUS --}}

                    <div class="locations-form-group">

                        <label for="edit_location_status">

                            Status

                            <span class="required">
                                *
                            </span>

                        </label>

                        <select
                            id="edit_location_status"
                            name="status"
                            required
                        >

                            <option value="active">
                                Active
                            </option>

                            <option value="inactive">
                                Inactive
                            </option>

                        </select>

                    </div>

                </div>

            </section>



            {{-- HIERARCHY --}}

            <section class="locations-form-section">

                <div class="locations-form-section-header">

                    <h3>
                        Location Hierarchy
                    </h3>

                    <p>
                        Define where this location belongs in the network hierarchy.
                    </p>

                </div>


                <div class="locations-form-grid">

                    <div class="locations-form-group">

                        <label for="edit_location_parent">
                            Parent Location
                        </label>

                        <select
                            id="edit_location_parent"
                            name="parent_id"
                        >

                            <option value="">
                                No Parent
                            </option>

                            @foreach ($parentLocations as $parentLocation)

                                <option
                                    value="{{ $parentLocation->id }}"
                                >

                                    {{ $parentLocation->name }}
                                    ({{ $parentLocation->location_code }})

                                </option>

                            @endforeach

                        </select>

                        <small>
                            Leave empty if this is a top-level location.
                        </small>

                    </div>

                </div>

            </section>



            {{-- DETAILS --}}

            <section class="locations-form-section">

                <div class="locations-form-section-header">

                    <h3>
                        Location Details
                    </h3>

                    <p>
                        Update physical and address information for this location.
                    </p>

                </div>


                <div class="locations-form-grid">


                    <div class="locations-form-group">

                        <label for="edit_location_coordinates">
                            Coordinates
                        </label>

                        <input
                            type="text"
                            id="edit_location_coordinates"
                            name="coordinates"
                            placeholder="-6.2088, 106.8456"
                        >

                        <small>
                            Example: latitude, longitude.
                        </small>

                    </div>


                    <div class="locations-form-group locations-form-group-full">

                        <label for="edit_location_address">
                            Address
                        </label>

                        <textarea
                            id="edit_location_address"
                            name="address"
                            rows="4"
                            placeholder="Jl. Gatot Subroto, Jakarta Selatan"
                        ></textarea>

                    </div>


                    <div class="locations-form-group locations-form-group-full">

                        <label for="edit_location_description">
                            Description
                        </label>

                        <textarea
                            id="edit_location_description"
                            name="description"
                            rows="4"
                            placeholder="Additional information about this location..."
                        ></textarea>

                    </div>

                </div>

            </section>



            {{-- FOOTER --}}

            <div class="locations-form-footer">

                <button
                    type="button"
                    class="locations-button locations-button-secondary"
                    id="cancelEditLocation"
                >
                    Cancel
                </button>

                <button
                    type="submit"
                    class="locations-button locations-button-primary"
                >
                    Update Location
                </button>

            </div>

        </form>

    </div>

</dialog>



{{-- =================================================================
     DELETE LOCATION MODAL
================================================================== --}}

<dialog
    id="deleteLocationModal"
    class="locations-modal locations-delete-modal"
>

    <div class="locations-modal-container locations-delete-container">


        <div class="locations-modal-header">

            <div>

                <div class="locations-modal-eyebrow">
                    LOCATION MANAGEMENT
                </div>

                <h2>
                    Delete Location
                </h2>

                <p>
                    This action cannot be undone.
                </p>

            </div>


            <button
                type="button"
                class="locations-modal-close"
                id="closeDeleteLocationModal"
                aria-label="Close"
            >
                ×
            </button>

        </div>


        <div class="locations-delete-content">

            <div class="locations-delete-icon">
                !
            </div>


            <p>
                Are you sure you want to delete
                <strong id="deleteLocationName">
                    this location
                </strong>
                ?
            </p>

            <small>
                Deleting a location may affect assets or resources assigned to it.
            </small>

        </div>


        <form
            method="POST"
            id="deleteLocationForm"
        >

            @csrf

            @method('DELETE')


            <div class="locations-form-footer">

                <button
                    type="button"
                    class="locations-button locations-button-secondary"
                    id="cancelDeleteLocation"
                >
                    Cancel
                </button>

                <button
                    type="submit"
                    class="locations-button locations-button-delete"
                >
                    Delete Location
                </button>

            </div>

        </form>

    </div>

</dialog>



{{-- =================================================================
     LOCATION DATA FOR JAVASCRIPT
================================================================== --}}

@php
    $locationData = $locations->map(function ($location) {
        return [
            'id' => $location->id,
            'location_code' => $location->location_code,
            'name' => $location->name,
            'type' => $location->type,
            'status' => $location->status,
            'parent_id' => $location->parent_id,
            'parent_name' => optional($location->parent)->name,
            'coordinates' => $location->coordinates,
            'address' => $location->address,
            'description' => $location->description,
        ];
    })->values()->all();
@endphp

<script>
    window.NETASSET_LOCATIONS = @json($locationData);
</script>

@push('scripts')
    @vite('resources/js/locations.js')
@endpush
@endsection
