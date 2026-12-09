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
    @can('racks.create')
        <button
            type="button"
            class="topbar-action-primary"
            id="openAddRackModal"
        >
            + Add Rack
        </button>
    @endcan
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
                'rack_name' => 'RACK-JKT-001',
                'location_id' => 1,
                'location' => (object) [
                    'name' => 'Jakarta Main Data Center',
                ],
                'rack_type' => '42U',
                'row' => 'A',
                'created_at' => '2026-08-01',
            ],

            (object) [
                'rack_id' => 2,
                'rack_name' => 'RACK-JKT-002',
                'location_id' => 1,
                'location' => (object) [
                    'name' => 'Jakarta Main Data Center',
                ],
                'rack_type' => '42U',
                'row' => 'A',
                'created_at' => '2026-08-02',
            ],

            (object) [
                'rack_id' => 3,
                'rack_name' => 'RACK-JKT-003',
                'location_id' => 1,
                'location' => (object) [
                    'name' => 'Jakarta Main Data Center',
                ],
                'rack_type' => '24U',
                'row' => 'B',
                'created_at' => '2026-08-03',
            ],

            (object) [
                'rack_id' => 4,
                'rack_name' => 'RACK-BDG-001',
                'location_id' => 2,
                'location' => (object) [
                    'name' => 'Bandung Main Data Center',
                ],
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

        {{-- TOOLBAR --}}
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

                    @foreach ($locations ?? collect() as $location)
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
                                        data-rack-name="{{ $rack->rack_name ?? 'RACK-' . str_pad($rack->rack_id, 3, '0', STR_PAD_LEFT) }}"
                                        data-location="{{ $rack->location->name ?? '—' }}"
                                        data-rack-type="{{ $rack->rack_type ?? '—' }}"
                                        data-row="{{ $rack->row ?? '—' }}"
                                        data-created="{{ $rack->created_at ?? '—' }}"
                                    >
                                        View
                                    </button>


                                    @can('racks.edit')
                                        <button
                                            type="button"
                                            class="rack-action rack-action-edit"
                                            data-rack-id="{{ $rack->rack_id }}"
                                            data-rack-name="{{ $rack->rack_name ?? '' }}"
                                            data-location-id="{{ $rack->location_id ?? '' }}"
                                            data-rack-type="{{ $rack->rack_type ?? '' }}"
                                            data-row="{{ $rack->row ?? '' }}"
                                        >
                                            Edit
                                        </button>
                                    @endcan

                                    @can('racks.delete')
                                        <button
                                            type="button"
                                            class="rack-action rack-action-delete"
                                            data-rack-id="{{ $rack->rack_id }}"
                                            data-rack-name="{{ $rack->rack_name ?? 'Rack' }}"
                                        >
                                            Delete
                                        </button>
                                    @endcan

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


        {{-- TABLE FOOTER --}}
        <div class="rack-table-footer">

            <span id="rackResultCount">
                Showing {{ $rackRows->count() }} rack(s)
            </span>

        </div>

    </div>

</div>


{{-- =============================================================
     ADD / EDIT RACK MODAL — MASTER FORM
============================================================= --}}

@canany(['racks.create', 'racks.edit'])
<x-modals.form
    id="rackModal"
    eyebrow="PHYSICAL ASSET"
    title="Add Rack"
    description="Create a new rack record in NETASSET."
    formId="rackForm"
    submitText="Add Rack"
>

    <div class="rack-form-section">

        <h3 class="rack-form-section-title">
            Basic Information
        </h3>

        <div class="rack-form-grid">

            {{-- Rack Name --}}
            <div class="netasset-form-modal__field">
                <label
                    for="rack_name"
                    class="netasset-form-modal__label"
                >
                    Rack Name <span>*</span>
                </label>

                <input
                    type="text"
                    id="rack_name"
                    name="rack_name"
                    class="netasset-form-modal__input"
                    placeholder="RACK-JKT-001"
                    required
                >
            </div>


            {{-- Location --}}
            <div class="netasset-form-modal__field">
                <label
                    for="location_id"
                    class="netasset-form-modal__label"
                >
                    Location <span>*</span>
                </label>

                <select
                    id="location_id"
                    name="location_id"
                    class="netasset-form-modal__select"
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


            {{-- Rack Type --}}
            <div class="netasset-form-modal__field">
                <label
                    for="rack_type"
                    class="netasset-form-modal__label"
                >
                    Rack Type <span>*</span>
                </label>

                <select
                    id="rack_type"
                    name="rack_type"
                    class="netasset-form-modal__select"
                    required
                >
                    <option value="">
                        Select rack type
                    </option>

                    <option value="42U">42U</option>
                    <option value="24U">24U</option>
                    <option value="12U">12U</option>
                    <option value="Other">Other</option>
                </select>
            </div>


            {{-- Row --}}
            <div class="netasset-form-modal__field">
                <label
                    for="row"
                    class="netasset-form-modal__label"
                >
                    Row
                </label>

                <input
                    type="text"
                    id="row"
                    name="row"
                    class="netasset-form-modal__input"
                    placeholder="A"
                >
            </div>

        </div>

    </div>

</x-modals.form>
@endcanany


{{-- =============================================================
     VIEW RACK MODAL — MASTER VIEW
============================================================= --}}

<x-modals.view
    id="rackViewModal"
    eyebrow="RACK MANAGEMENT"
    title="Rack Details"
    description="View rack information and physical placement."
>
    {{-- BASIC INFORMATION --}}
    <section class="rack-view-section">

        <h3 class="rack-view-section-title">
            Basic Information
        </h3>

        <div class="rack-view-grid">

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

        </div>

    </section>


    {{-- SYSTEM INFORMATION --}}
    <section class="rack-view-section">

        <h3 class="rack-view-section-title">
            System Information
        </h3>

        <div class="rack-view-grid">

            <div class="rack-view-item">
                <span>Rack ID</span>
                <strong id="viewRackId">—</strong>
            </div>

            <div class="rack-view-item">
                <span>Created</span>
                <strong id="viewRackCreated">—</strong>
            </div>

        </div>

    </section>
</x-modals.view>


{{-- =============================================================
     DELETE RACK MODAL — MASTER DELETE
============================================================= --}}

@can('racks.delete')
<x-modals.delete
    id="rackDeleteModal"
    title="Delete Rack"
    description="This action cannot be undone."
    target="Rack"
    targetLabel="Rack"
    confirmText="Delete Rack"
    formId="rackDeleteForm"
/>
@endcan


@endsection
