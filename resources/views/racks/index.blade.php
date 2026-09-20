@extends('layouts.app')

@section('title', 'Racks')

@push('styles')
    @vite('resources/css/racks.css')
@endpush

@push('scripts')
    @vite('resources/js/racks.js')
@endpush


@section('breadcrumb')
    <span>Physical Assets</span>
    <span class="breadcrumb-separator">/</span>
    <span>Racks</span>
@endsection


@section('topbar_title')
    Racks
@endsection


@section('topbar_subtitle')
    Manage rack infrastructure, physical placement, and rack locations across NETASSET.
@endsection


@section('topbar_actions')
    <button
        type="button"
        class="topbar-action-primary"
        id="openAddRackModal"
    >
        + Add Rack
    </button>
@endsection


@section('content')

<div class="racks-page">

    {{-- =========================================================
         DEMO / FALLBACK DATA
    ========================================================== --}}

    @php

        $rackRows = $racks ?? collect([

            (object) [
                'rack_id' => 1,
                'rack_code' => 'RACK-JKT-001',
                'location_name' => 'Jakarta Main Data Center',
                'rack_type' => '42U',
                'row' => 'A',
                'created_at' => '2026-08-01',
            ],

            (object) [
                'rack_id' => 2,
                'rack_code' => 'RACK-JKT-002',
                'location_name' => 'Jakarta Main Data Center',
                'rack_type' => '42U',
                'row' => 'A',
                'created_at' => '2026-08-02',
            ],

            (object) [
                'rack_id' => 3,
                'rack_code' => 'RACK-JKT-003',
                'location_name' => 'Jakarta Main Data Center',
                'rack_type' => '24U',
                'row' => 'B',
                'created_at' => '2026-08-03',
            ],

            (object) [
                'rack_id' => 4,
                'rack_code' => 'RACK-BDG-001',
                'location_name' => 'Bandung Main Data Center',
                'rack_type' => '42U',
                'row' => 'A',
                'created_at' => '2026-08-04',
            ],

        ]);

    @endphp


    {{-- =========================================================
         MAIN INVENTORY CARD
    ========================================================== --}}

    <div class="rack-main-card">

        {{-- =====================================================
             TOOLBAR
        ====================================================== --}}

        <div class="rack-toolbar">

            <div class="rack-search-wrap">

                <span class="rack-search-icon">
                    ⌕
                </span>

                <input
                    type="text"
                    id="rackSearch"
                    class="rack-search-input"
                    placeholder="Search rack, location, type, or row..."
                    autocomplete="off"
                >

            </div>


            <div class="rack-filter-wrap">

                <select
                    id="rackTypeFilter"
                    class="rack-filter-select"
                >

                    <option value="">
                        All Rack Types
                    </option>

                    <option value="42U">
                        42U
                    </option>

                    <option value="24U">
                        24U
                    </option>

                    <option value="12U">
                        12U
                    </option>

                    <option value="Other">
                        Other
                    </option>

                </select>

            </div>


            <div class="rack-filter-wrap">

                <select
                    id="rackLocationFilter"
                    class="rack-filter-select"
                >

                    <option value="">
                        All Locations
                    </option>

                    @foreach ($locations as $location)

                        <option value="{{ strtolower($location->name) }}">
                            {{ $location->name }}
                        </option>

                    @endforeach

                </select>

            </div>

        </div>


        {{-- =====================================================
             STATISTICS
        ====================================================== --}}

        <div class="rack-stats">

            {{-- TOTAL RACKS --}}

            <button
                type="button"
                class="rack-stat active"
                id="rackStatTotal"
                data-stat-filter=""
            >

                <span class="stat-label">
                    Total Racks
                </span>

                <strong
                    class="stat-value"
                    id="rackStatTotalValue"
                >
                    {{ $rackRows->count() }}
                </strong>

            </button>


            {{-- LOCATIONS --}}

            <button
                type="button"
                class="rack-stat"
                id="rackStatLocations"
            >

                <span class="stat-label">
                    Locations
                </span>

                <strong
                    class="stat-value"
                    id="rackStatLocationsValue"
                >
                    {{ $rackRows->pluck('location.name')->filter()->unique()->count() }}
                </strong>

            </button>


            {{-- 42U --}}

            <button
                type="button"
                class="rack-stat"
                id="rackStat42U"
                data-stat-filter="42u"
            >

                <span class="stat-label">
                    42U Racks
                </span>

                <strong
                    class="stat-value"
                    id="rackStat42UValue"
                >
                    {{ $rackRows->where('rack_type', '42U')->count() }}
                </strong>

            </button>


            {{-- 24U --}}

            <button
                type="button"
                class="rack-stat"
                id="rackStat24U"
                data-stat-filter="24u"
            >

                <span class="stat-label">
                    24U Racks
                </span>

                <strong
                    class="stat-value"
                    id="rackStat24UValue"
                >
                    {{ $rackRows->where('rack_type', '24U')->count() }}
                </strong>

            </button>

        </div>


        {{-- =====================================================
             TABLE
        ====================================================== --}}

        <div class="rack-table-wrap">

            <table
                class="rack-table"
                id="rackTable"
            >

                <thead>

                    <tr>

                        <th>
                            RACK
                        </th>

                        <th>
                            LOCATION
                        </th>

                        <th>
                            RACK TYPE
                        </th>

                        <th>
                            ROW
                        </th>

                        <th>
                            CREATED
                        </th>

                        <th class="rack-actions-heading">
                            ACTIONS
                        </th>

                    </tr>

                </thead>


                <tbody id="rackTableBody">

                    @forelse ($rackRows as $rack)

                        <tr
                            class="rack-row"
                            data-rack-type="{{ strtolower($rack->rack_type ?? '') }}"
                            data-location="{{ strtolower($rack->location->name ?? '') }}"
                        >

                            {{-- RACK --}}

                            <td>
                                <div class="rack-identity">

    <div class="rack-identity-text">

        <strong>
            {{ $rack->rack_name ?? 'RACK-' . str_pad($rack->rack_id, 3, '0', STR_PAD_LEFT) }}
        </strong>

        <span>
            Rack ID #{{ $rack->rack_id }}
        </span>

    </div>

</div>
                               

                            </td>


                            {{-- LOCATION --}}

                            <td>

                                <div class="rack-location">

                                    <strong>
                                        {{ $rack->location->name ?? '—' }}
                                    </strong>

                                    <span>
                                        Physical location
                                    </span>

                                </div>

                            </td>


                            {{-- RACK TYPE --}}

                            <td>

                                <span class="rack-type-badge">
                                    {{ $rack->rack_type ?? '—' }}
                                </span>

                            </td>


                            {{-- ROW --}}

                            <td>

                                <span class="rack-row-value">
                                    {{ $rack->row ?? '—' }}
                                </span>

                            </td>


                            {{-- CREATED --}}

                            <td>

                                <span class="rack-date">
                                    {{ $rack->created_at ?? '—' }}
                                </span>

                            </td>


                            {{-- ACTIONS --}}

                            <td>

                                <div class="rack-actions">

                                    <button
                                        type="button"
                                        class="rack-action rack-action-view"
                                        data-rack-id="{{ $rack->rack_id }}"
                                        data-rack-name="{{ $rack->rack_name }}"
                                        data-location="{{ $rack->location->name ?? '—' }}"
                                        data-rack-type="{{ $rack->rack_type }}"
                                        data-row="{{ $rack->row ?? '—' }}"
                                        data-created="{{ $rack->created_at }}"
                                    >
                                        View
                                    </button>


                                    <button
                                        type="button"
                                        class="rack-action rack-action-edit"
                                        data-rack-id="{{ $rack->rack_id }}"
                                        data-rack-name="{{ $rack->rack_name }}"
                                        data-location-id="{{ $rack->location_id }}"
                                        data-rack-type="{{ $rack->rack_type }}"
                                        data-row="{{ $rack->row }}"
                                    >
                                        Edit
                                    </button>


                                    <button
                                        type="button"
                                        class="rack-action rack-action-delete"
                                        data-rack-id="{{ $rack->rack_id }}"
                                        data-rack-name="{{ $rack->rack_name }}"
                                    >
                                        Delete
                                    </button>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td
                                colspan="6"
                                class="rack-empty-cell"
                            >

                                <div class="rack-empty">

                                    <strong>
                                        No racks found
                                    </strong>

                                    <span>
                                        Add a rack to begin managing physical rack infrastructure.
                                    </span>

                                </div>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- =====================================================
             TABLE FOOTER
        ====================================================== --}}

        <div class="rack-table-footer">

            <span id="rackResultCount">
                Showing {{ $rackRows->count() }} rack(s)
            </span>

        </div>

    </div>

</div>


{{-- =============================================================
     ADD / EDIT RACK MODAL
============================================================= --}}

<dialog
    class="rack-modal"
    id="rackModal"
>

    <div class="rack-modal-container">

        {{-- HEADER --}}

        <div class="rack-modal-header">

            <div>

                <div class="rack-modal-eyebrow">
                    RACK MANAGEMENT
                </div>

                <h2 id="rackModalTitle">
                    Add Rack
                </h2>

                <p id="rackModalDescription">
                    Create a new rack record in NETASSET.
                </p>

            </div>


            <button
                type="button"
                class="rack-modal-close"
                id="closeRackModal"
            >
                ×
            </button>

        </div>


        {{-- FORM --}}

        <form
            method="POST"
            action="{{ route('racks.store') }}"
            id="rackForm"
        >

            @csrf

            <div id="rackMethodContainer"></div>


            <div class="rack-form-body">

                {{-- RACK NAME --}}

                <div class="rack-form-field">

                    <label for="rack_name">
                        Rack Name
                        <span>*</span>
                    </label>

                    <input
                        type="text"
                        id="rack_name"
                        name="rack_name"
                        placeholder="RACK-JKT-001"
                        required
                    >

                </div>


                {{-- LOCATION --}}

                <div class="rack-form-field">

                    <label for="location_id">
                        Location
                        <span>*</span>
                    </label>

                    <select
                        id="location_id"
                        name="location_id"
                        required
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


                {{-- RACK TYPE --}}

                <div class="rack-form-field">

                    <label for="rack_type">
                        Rack Type
                        <span>*</span>
                    </label>

                    <select
                        id="rack_type"
                        name="rack_type"
                        required
                    >

                        <option value="">
                            Select rack type
                        </option>

                        <option value="42U">
                            42U
                        </option>

                        <option value="24U">
                            24U
                        </option>

                        <option value="12U">
                            12U
                        </option>

                        <option value="Other">
                            Other
                        </option>

                    </select>

                </div>


                {{-- ROW --}}

                <div class="rack-form-field">

                    <label for="row">
                        Row
                    </label>

                    <input
                        type="text"
                        id="row"
                        name="row"
                        placeholder="A"
                    >

                </div>

            </div>


            {{-- FOOTER --}}

            <div class="rack-modal-footer">

                <button
                    type="button"
                    class="secondary-btn"
                    id="cancelRackModal"
                >
                    Cancel
                </button>

                <button
                    type="submit"
                    class="primary-btn"
                    id="rackSubmitButton"
                >
                    Add Rack
                </button>

            </div>

        </form>

    </div>

</dialog>


{{-- =============================================================
     VIEW RACK MODAL
============================================================= --}}

<dialog
    class="rack-modal"
    id="rackViewModal"
>

    <div class="rack-modal-container">

        <div class="rack-modal-header">

            <div>

                <div class="rack-modal-eyebrow">
                    RACK MANAGEMENT
                </div>

                <h2>
                    Rack Details
                </h2>

                <p>
                    View rack information and physical placement.
                </p>

            </div>


            <button
                type="button"
                class="rack-modal-close"
                id="closeRackViewModal"
            >
                ×
            </button>

        </div>


        <div class="rack-view-body">

            <div class="rack-view-item">
                <span>Rack Name</span>
                <strong id="viewRackName">—</strong>
            </div>

            <div class="rack-view-item">
                <span>Location</span>
                <strong id="viewRackLocation">—</strong>
            </div>

            <div class="rack-view-item">
                <span>Rack Type</span>
                <strong id="viewRackType">—</strong>
            </div>

            <div class="rack-view-item">
                <span>Row</span>
                <strong id="viewRackRow">—</strong>
            </div>

            <div class="rack-view-item">
                <span>Rack ID</span>
                <strong id="viewRackId">—</strong>
            </div>

            <div class="rack-view-item">
                <span>Created</span>
                <strong id="viewRackCreated">—</strong>
            </div>

        </div>


        <div class="rack-modal-footer">

            <button
                type="button"
                class="secondary-btn"
                id="closeRackViewButton"
            >
                Close
            </button>

        </div>

    </div>

</dialog>


{{-- =============================================================
     DELETE RACK MODAL
============================================================= --}}

<dialog
    class="rack-modal rack-delete-modal"
    id="rackDeleteModal"
>

    <div class="rack-modal-container">

        <div class="rack-modal-header">

            <div>

                <div class="rack-modal-eyebrow">
                    RACK MANAGEMENT
                </div>

                <h2>
                    Delete Rack
                </h2>

                <p>
                    This action cannot be undone.
                </p>

            </div>


            <button
                type="button"
                class="rack-modal-close"
                id="closeRackDeleteModal"
            >
                ×
            </button>

        </div>


        <div class="rack-delete-body">

            <div class="rack-delete-icon">
                !
            </div>

            <div>

                <strong>
                    Delete <span id="deleteRackName">Rack</span>?
                </strong>

                <p>
                    Are you sure you want to delete this rack?
                    The rack record will be permanently removed.
                </p>

            </div>

        </div>


        <form
            method="POST"
            id="rackDeleteForm"
        >

            @csrf

            @method('DELETE')

            <div class="rack-modal-footer">

                <button
                    type="button"
                    class="secondary-btn"
                    id="cancelRackDelete"
                >
                    Cancel
                </button>

                <button
                    type="submit"
                    class="rack-delete-confirm-btn"
                >
                    Delete Rack
                </button>

            </div>

        </form>

    </div>

</dialog>

@endsection