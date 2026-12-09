@extends('layouts.app')



@section('title', 'Switches | NETASSET')

@push('styles')
    @vite('resources/css/switches.css')
@endpush


@section('breadcrumb')
    <span>Physical Assets</span>
    <span class="breadcrumb-separator">/</span>
    <span>Switch</span>
@endsection

@section('topbar_title')
    Switches
@endsection

@section('topbar_subtitle')
    Manage network switches, port configurations, and connectivity across NETASSET.
@endsection




@section('topbar_actions')
    @can('switches.create')

    <button

        type="button"

        class="topbar-action-primary"

        id="openAddSwitchModal"

    >

        <span>+</span>

        Add Switch

    </button>

    @endcan
@endsection



@section('content')



<div class="switches-page">









       {{-- Filters --}}

    <div class="switch-toolbar">



        {{-- Search --}}

        <div class="switch-search-wrapper">



            <span class="switch-search-icon" aria-hidden="true">

                <svg viewBox="0 0 24 24" fill="none">

                    <circle cx="11" cy="11" r="6.5"></circle>

                    <path d="M16 16L21 21"></path>

                </svg>

            </span>



            <input

                type="text"

                id="switchSearch"

                class="switch-search-input"

                placeholder="Search hostname, asset code, IP, vendor..."

            >



        </div>



        {{-- Role Filter --}}

        <select

            id="switchRoleFilter"

            class="switch-filter"

        >

            <option value="all">All Roles</option>

            <option value="core">Core</option>

            <option value="distribution">Distribution</option>

            <option value="access">Access</option>

            <option value="edge">Edge</option>

        </select>



        {{-- Lifecycle Filter --}}

        <select

            id="switchLifecycleFilter"

            class="switch-filter"

        >

            <option value="all">All Lifecycle</option>

            <option value="active">Active</option>

            <option value="maintenance">Maintenance</option>

            <option value="retired">Retired</option>

        </select>



    </div>





    {{-- Summary --}}

    <div class="switch-summary">



        <button

            type="button"

            class="switch-summary-chip active"

            data-filter-type="all"

        >

            <span class="switch-summary-label">

                Total Switches

            </span>



            <strong>

                {{ $totalSwitches }}

            </strong>

        </button>





        <button

            type="button"

            class="switch-summary-chip"

            data-filter-type="active"

        >

            <span class="switch-summary-label">

                Active

            </span>



            <strong>

                {{ $activeSwitches }}

            </strong>

        </button>





        <button

            type="button"

            class="switch-summary-chip"

            data-filter-type="maintenance"

        >

            <span class="switch-summary-label">

                Maintenance

            </span>



            <strong>

                {{ $maintenanceSwitches }}

            </strong>

        </button>





        <button

            type="button"

            class="switch-summary-chip"

            data-filter-type="retired"

        >

            <span class="switch-summary-label">

                Retired

            </span>



            <strong>

                {{ $retiredSwitches }}

            </strong>

        </button>



    </div>









    {{-- Table --}}

    <div class="switch-table-card">





        <div class="switch-table-wrapper">



            <table class="switch-table">



                <thead>

                    <tr>

                        <th>Switch</th>

                        <th>Asset Code</th>

                        <th>Vendor / Model</th>

                        <th>Role</th>

                        <th>Management IP</th>

                        <th>Location</th>

                        <th>Lifecycle</th>

                        <th>Actions</th>

                    </tr>

                </thead>



                <tbody id="switchTableBody">



                    @forelse ($switches as $switch)



                        @php

                            $asset = $switch->asset;

                        @endphp



                        <tr

                            class="switch-row"

                            data-search="{{ strtolower(

                                ($switch->hostname ?? '') . ' ' .

                                ($asset->asset_code ?? '') . ' ' .

                                ($switch->management_ip ?? '') . ' ' .

                                ($switch->vendor ?? '') . ' ' .

                                ($switch->model ?? '')

                            ) }}"

                            data-role="{{ strtolower($switch->switch_role ?? '') }}"

                            data-status="{{ strtolower($asset->status ?? '') }}"

                        >



                            {{-- Switch --}}

                            <td>



                               <div class="switch-identity-text">



                                    <strong>

                                        {{ $switch->hostname ?: '—' }}

                                    </strong>



                                    <span>

                                        {{ $asset->name ?? '—' }}

                                    </span>



                                </div>



                            </td>





                            {{-- Asset Code --}}

                            <td>

                                <span class="switch-mono">

                                    {{ $asset->asset_code ?? '—' }}

                                </span>

                            </td>





                            {{-- Vendor / Model --}}

                            <td>



                                <div class="switch-primary-cell">



                                    <strong>

                                        {{ $switch->vendor ?: '—' }}

                                    </strong>



                                    <span>

                                        {{ $switch->model ?: '—' }}

                                    </span>



                                </div>



                            </td>





                            {{-- Role --}}

                            <td>



                                @if ($switch->switch_role)



                                    <span class="switch-badge switch-badge-role">

                                        {{ ucfirst($switch->switch_role) }}

                                    </span>



                                @else



                                    <span>—</span>



                                @endif



                            </td>





                            {{-- Management IP --}}

                            <td>



                                <span class="switch-mono">

                                    {{ $switch->management_ip ?: '—' }}

                                </span>



                            </td>





                            {{-- Location --}}

                            <td>



                                {{ $asset->location->name ?? '—' }}



                            </td>





                            {{-- Lifecycle --}}

                            <td>



                                @php

                                    $lifecycle = $asset->status ?? 'unknown';

                                @endphp



                                <span

                                    class="switch-status-badge switch-status-{{ $lifecycle }}"

                                >

                                    {{ ucfirst($lifecycle) }}

                                </span>



                            </td>





                            {{-- Actions --}}

                            <td>



                                <div class="switch-actions">



                                    @can('switches.view')
                                    <button
                                        type="button"
                                        class="switch-action-button"
                                        title="View"
                                        data-action="view"
                                        data-id="{{ $switch->id }}"
                                    >
                                        View
                                    </button>
                                    @endcan



                                    @can('switches.edit')
<button

                                        type="button"

                                        class="switch-action-button"

                                        title="Edit"

                                        data-action="edit"

                                        data-id="{{ $switch->id }}"

                                    >

                                        Edit

                                    </button>
@endcan



      @can('switches.delete')
<button
                                            type="button"
                                            class="switch-action-button switch-action-delete"
                                            title="Delete Switch"
                                            data-action="delete"
                                            data-id="{{ $switch->id }}"
                                            data-asset-code="{{ $asset->asset_code ?? '' }}"
                                        >
                                            Delete
                                        </button>
@endcan



                                </div>



                            </td>



                        </tr>



                    @empty



                        <tr id="emptySwitchRow">



                            <td

                                colspan="8"

                                class="switch-empty-state"

                            >



                                <div>



                                    <strong>

                                        No switches found

                                    </strong>



                                    <span>

                                        Add your first network switch

                                        to begin managing switch inventory.

                                    </span>



                                </div>



                            </td>



                        </tr>



                    @endforelse



                </tbody>



            </table>



        </div>


    <div class="switch-table-footer">
    <span class="switch-result-count">
        Showing
        <strong id="visibleSwitchesCount">
            {{ $totalSwitches }}
        </strong>
        switch(es)
    </span>
</div>

    </div>
    



</div>

{{-- =========================================================
     SWITCH CREATE / EDIT MODAL
========================================================= --}}

@if (auth()->user()->can('switches.create') || auth()->user()->can('switches.edit'))

<x-modals.form
    id="addSwitchModal"
    eyebrow="NETWORK ASSET"
    title="Add Switch"
    description="Create a new switch record in NETASSET."
    formId="switchForm"
    submitText="Create Switch"
>
    @csrf

    <input
        type="hidden"
        name="_method"
        id="switchFormMethod"
        value=""
    >

    {{-- Asset Information --}}
    <div class="switch-form-section netasset-form-modal__field--full">
        <div class="switch-form-section-title">
            Asset Information
        </div>

        <div class="switch-form-grid">
            <div class="netasset-form-modal__field">
                <label for="asset_code" class="netasset-form-modal__label">
                    Asset Code <span>*</span>
                </label>
                <input
                    type="text"
                    id="asset_code"
                    name="asset_code"
                    class="netasset-form-modal__input"
                    placeholder="e.g. SW-0001"
                    required
                >
            </div>

            <div class="netasset-form-modal__field">
                <label for="asset_name" class="netasset-form-modal__label">
                    Asset Name <span>*</span>
                </label>
                <input
                    type="text"
                    id="asset_name"
                    name="asset_name"
                    class="netasset-form-modal__input"
                    placeholder="e.g. Core Switch Jakarta"
                    required
                >
            </div>

            <div class="netasset-form-modal__field">
                <label for="serial_number" class="netasset-form-modal__label">
                    Serial Number
                </label>
                <input
                    type="text"
                    id="serial_number"
                    name="serial_number"
                    class="netasset-form-modal__input"
                    placeholder="Serial number"
                >
            </div>

            <div class="netasset-form-modal__field">
                <label for="status" class="netasset-form-modal__label">
                    Lifecycle Status <span>*</span>
                </label>
                <select
                    id="status"
                    name="status"
                    class="netasset-form-modal__select"
                    required
                >
                    <option value="active">Active</option>
                    <option value="maintenance">Maintenance</option>
                    <option value="retired">Retired</option>
                </select>
            </div>

            <div class="netasset-form-modal__field">
                <label for="location_id" class="netasset-form-modal__label">
                    Location
                </label>
                <select
                    id="location_id"
                    name="location_id"
                    class="netasset-form-modal__select"
                >
                    <option value="">Select location</option>
                    @foreach ($locations as $location)
                        <option value="{{ $location->id }}">
                            {{ $location->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="netasset-form-modal__field">
                <label for="provider_id" class="netasset-form-modal__label">
                    Provider
                </label>
                <select
                    id="provider_id"
                    name="provider_id"
                    class="netasset-form-modal__select"
                >
                    <option value="">Select provider</option>
                    @foreach ($providers as $provider)
                        <option value="{{ $provider->id }}">
                            {{ $provider->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>

    {{-- Switch Information --}}
    <div class="switch-form-section netasset-form-modal__field--full">
        <div class="switch-form-section-title">
            Switch Information
        </div>

        <div class="switch-form-grid">
            <div class="netasset-form-modal__field">
                <label for="hostname" class="netasset-form-modal__label">Hostname</label>
                <input
                    type="text"
                    id="hostname"
                    name="hostname"
                    class="netasset-form-modal__input"
                    placeholder="e.g. SW-JKT-CORE-01"
                >
            </div>

            <div class="netasset-form-modal__field">
                <label for="vendor" class="netasset-form-modal__label">Vendor</label>
                <input
                    type="text"
                    id="vendor"
                    name="vendor"
                    class="netasset-form-modal__input"
                    placeholder="e.g. Cisco"
                >
            </div>

            <div class="netasset-form-modal__field">
                <label for="model" class="netasset-form-modal__label">Model</label>
                <input
                    type="text"
                    id="model"
                    name="model"
                    class="netasset-form-modal__input"
                    placeholder="e.g. Catalyst 9300"
                >
            </div>

            <div class="netasset-form-modal__field">
                <label for="part_number" class="netasset-form-modal__label">Part Number</label>
                <input
                    type="text"
                    id="part_number"
                    name="part_number"
                    class="netasset-form-modal__input"
                    placeholder="Part number"
                >
            </div>

            <div class="netasset-form-modal__field">
                <label for="management_ip" class="netasset-form-modal__label">Management IP</label>
                <input
                    type="text"
                    id="management_ip"
                    name="management_ip"
                    class="netasset-form-modal__input"
                    placeholder="e.g. 10.0.0.10"
                >
            </div>

            <div class="netasset-form-modal__field">
                <label for="mac_address" class="netasset-form-modal__label">MAC Address</label>
                <input
                    type="text"
                    id="mac_address"
                    name="mac_address"
                    class="netasset-form-modal__input"
                    placeholder="00:11:22:33:44:55"
                >
            </div>

            <div class="netasset-form-modal__field">
                <label for="rack" class="netasset-form-modal__label">Rack</label>
                <input
                    type="text"
                    id="rack"
                    name="rack"
                    class="netasset-form-modal__input"
                    placeholder="e.g. RACK-JKT-01"
                >
            </div>

            <div class="netasset-form-modal__field">
                <label for="rack_u" class="netasset-form-modal__label">Rack U</label>
                <input
                    type="text"
                    id="rack_u"
                    name="rack_u"
                    class="netasset-form-modal__input"
                    placeholder="e.g. U20"
                >
            </div>

            <div class="netasset-form-modal__field">
                <label for="switch_role" class="netasset-form-modal__label">Switch Role</label>
                <select
                    id="switch_role"
                    name="switch_role"
                    class="netasset-form-modal__select"
                >
                    <option value="">Select role</option>
                    <option value="core">Core</option>
                    <option value="distribution">Distribution</option>
                    <option value="access">Access</option>
                    <option value="edge">Edge</option>
                </select>
            </div>

            <div class="netasset-form-modal__field">
                <label for="operational_status" class="netasset-form-modal__label">
                    Operational Status <span>*</span>
                </label>
                <select
                    id="operational_status"
                    name="operational_status"
                    class="netasset-form-modal__select"
                    required
                >
                    <option value="up">Up</option>
                    <option value="down">Down</option>
                    <option value="maintenance">Maintenance</option>
                </select>
            </div>

            <div class="netasset-form-modal__field">
                <label for="os" class="netasset-form-modal__label">Operating System</label>
                <input
                    type="text"
                    id="os"
                    name="os"
                    class="netasset-form-modal__input"
                    placeholder="e.g. IOS-XE"
                >
            </div>

            <div class="netasset-form-modal__field">
                <label for="os_version" class="netasset-form-modal__label">OS Version</label>
                <input
                    type="text"
                    id="os_version"
                    name="os_version"
                    class="netasset-form-modal__input"
                    placeholder="e.g. 17.9.4"
                >
            </div>
        </div>
    </div>

    {{-- Additional Information --}}
    <div class="switch-form-section netasset-form-modal__field--full">
        <div class="switch-form-section-title">
            Additional Information
        </div>

        <div class="switch-form-grid">
            <div class="netasset-form-modal__field">
                <label for="description" class="netasset-form-modal__label">Description</label>
                <textarea
                    id="description"
                    name="description"
                    class="netasset-form-modal__textarea"
                    rows="3"
                    placeholder="Asset description"
                ></textarea>
            </div>

            <div class="netasset-form-modal__field">
                <label for="notes" class="netasset-form-modal__label">Notes</label>
                <textarea
                    id="notes"
                    name="notes"
                    class="netasset-form-modal__textarea"
                    rows="3"
                    placeholder="Additional notes"
                ></textarea>
            </div>
        </div>
    </div>
</x-modals.form>

@endif


{{-- =========================================================
     SWITCH VIEW MODAL
========================================================= --}}

@can('switches.view')
<x-modals.view
    id="switchDetailModal"
    eyebrow="NETWORK ASSET"
    title="Switch"
    description="View complete switch information."
>
    <section class="switch-view-section">
        <h3>Asset Information</h3>

        <div class="switch-view-grid">
            <div>
                <span>Asset Code</span>
                <strong id="detailAssetCode">—</strong>
            </div>
            <div>
                <span>Asset Name</span>
                <strong id="detailAssetName">—</strong>
            </div>
            <div>
                <span>Serial Number</span>
                <strong id="detailSerialNumber">—</strong>
            </div>
            <div>
                <span>Lifecycle Status</span>
                <strong id="detailLifecycleStatus">—</strong>
            </div>
        </div>
    </section>

    <section class="switch-view-section">
        <h3>Switch Information</h3>

        <div class="switch-view-grid">
            <div>
                <span>Hostname</span>
                <strong id="detailHostname">—</strong>
            </div>
            <div>
                <span>Vendor</span>
                <strong id="detailVendor">—</strong>
            </div>
            <div>
                <span>Model</span>
                <strong id="detailModel">—</strong>
            </div>
            <div>
                <span>Part Number</span>
                <strong id="detailPartNumber">—</strong>
            </div>
            <div>
                <span>Switch Role</span>
                <strong id="detailSwitchRole">—</strong>
            </div>
            <div>
                <span>Operational Status</span>
                <strong id="detailOperationalStatus">—</strong>
            </div>
        </div>
    </section>

    <section class="switch-view-section">
        <h3>Network</h3>

        <div class="switch-view-grid">
            <div>
                <span>Management IP</span>
                <strong id="detailManagementIp">—</strong>
            </div>
            <div>
                <span>MAC Address</span>
                <strong id="detailMacAddress">—</strong>
            </div>
            <div>
                <span>OS</span>
                <strong id="detailOs">—</strong>
            </div>
            <div>
                <span>OS Version</span>
                <strong id="detailOsVersion">—</strong>
            </div>
        </div>
    </section>

    <section class="switch-view-section">
        <h3>Location & Provider</h3>

        <div class="switch-view-grid">
            <div>
                <span>Location</span>
                <strong id="detailLocation">—</strong>
            </div>
            <div>
                <span>Provider</span>
                <strong id="detailProvider">—</strong>
            </div>
            <div>
                <span>Rack</span>
                <strong id="detailRack">—</strong>
            </div>
            <div>
                <span>Rack U</span>
                <strong id="detailRackU">—</strong>
            </div>
        </div>
    </section>
</x-modals.view>
@endcan


{{-- =========================================================
     SWITCH DELETE MODAL
========================================================= --}}

<x-modals.delete
    id="deleteSwitchModal"
    title="Delete Switch"
    description="This action cannot be undone."
    target="Switch"
    targetLabel="Switch"
    confirmText="Delete Switch"
    formId="deleteSwitchForm"
/>

@endsection

@push('scripts')
    @vite('resources/js/switches.js')
@endpush
