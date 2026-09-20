@extends('layouts.app')

@section('title', 'Switches | NETASSET')
@section('breadcrumb')
    <span>Network Assets</span>
    <span class="breadcrumb-separator">/</span>
    <span>Switches</span>
@endsection

@section('topbar_title')
    Switches
@endsection

@section('topbar_actions')
    <button
        type="button"
        class="topbar-action-primary"
        id="openAddSwitchModal"
    >
        <span>+</span>
        Add Switch
    </button>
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

        <div class="switch-table-header">

            <div>
                <strong>Switch Inventory</strong>

                <span>
                    Showing
                    <strong id="visibleSwitchesCount">
                        {{ $totalSwitches }}
                    </strong>
                    switch(es)
                </span>
            </div>

        </div>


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

                                <div class="switch-primary-cell">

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

                                    <button
                                        type="button"
                                        class="switch-action-button"
                                        title="View"
                                        data-action="view"
                                        data-id="{{ $switch->id }}"
                                    >
                                        View
                                    </button>

                                    <button
                                        type="button"
                                        class="switch-action-button"
                                        title="Edit"
                                        data-action="edit"
                                        data-id="{{ $switch->id }}"
                                    >
                                        Edit
                                    </button>

      <button
    type="button"
    class="switch-action-button switch-action-delete"
    title="Delete Switch"
    onclick="openDeleteSwitchModal(
        '{{ $switch->id }}',
        '{{ $asset->asset_code }}'
    )"
>
    Delete
</button>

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

    </div>

</div>


{{-- Add Switch Modal --}}
<dialog
    id="addSwitchModal"
    class="switch-modal"
>

    <div class="switch-modal-content">

        <div class="switch-modal-header">

            <div>
    <span>Network Asset</span>
    <h2 id="switchModalTitle">Add Switch</h2>
</div>

            <button
                type="button"
                class="switch-modal-close"
                id="closeAddSwitchModal"
            >
                ×
            </button>

        </div>

          <form
    action="{{ route('switches.store') }}"
    method="POST"
    id="switchForm"
>
    @csrf

    <input
        type="hidden"
        name="_method"
        id="switchFormMethod"
        value=""
    >


            {{-- Core Asset --}}
            <div class="switch-form-section">

                <div class="switch-form-section-title">
                    Asset Information
                </div>


                <div class="switch-form-grid">

                    <label class="switch-form-field">

                        <span>
                            Asset Code
                            <em>*</em>
                        </span>

                        <input
                            type="text"
                            name="asset_code"
                            placeholder="e.g. SW-0001"
                            required
                        >

                    </label>


                    <label class="switch-form-field">

                        <span>
                            Asset Name
                            <em>*</em>
                        </span>

                        <input
                            type="text"
                            name="asset_name"
                            placeholder="e.g. Core Switch Jakarta"
                            required
                        >

                    </label>


                    <label class="switch-form-field">

                        <span>
                            Serial Number
                        </span>

                        <input
                            type="text"
                            name="serial_number"
                            placeholder="Serial number"
                        >

                    </label>


                    <label class="switch-form-field">

                        <span>
                            Lifecycle Status
                            <em>*</em>
                        </span>

                        <select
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

                    </label>


                    <label class="switch-form-field">

                        <span>
                            Location
                        </span>

                        <select name="location_id">

                            <option value="">
                                Select location
                            </option>

                            @foreach ($locations as $location)

                                <option value="{{ $location->id }}">
                                    {{ $location->name }}
                                </option>

                            @endforeach

                        </select>

                    </label>


                    <label class="switch-form-field">

                        <span>
                            Provider
                        </span>

                        <select name="provider_id">

                            <option value="">
                                Select provider
                            </option>

                            @foreach ($providers as $provider)

                                <option value="{{ $provider->id }}">
                                    {{ $provider->name }}
                                </option>

                            @endforeach

                        </select>

                    </label>

                </div>

            </div>


            {{-- Switch Information --}}
            <div class="switch-form-section">

                <div class="switch-form-section-title">
                    Switch Information
                </div>


                <div class="switch-form-grid">

                    <label class="switch-form-field">

                        <span>
                            Hostname
                        </span>

                        <input
                            type="text"
                            name="hostname"
                            placeholder="e.g. SW-JKT-CORE-01"
                        >

                    </label>


                    <label class="switch-form-field">

                        <span>
                            Vendor
                        </span>

                        <input
                            type="text"
                            name="vendor"
                            placeholder="e.g. Cisco"
                        >

                    </label>


                    <label class="switch-form-field">

                        <span>
                            Model
                        </span>

                        <input
                            type="text"
                            name="model"
                            placeholder="e.g. Catalyst 9300"
                        >

                    </label>


                    <label class="switch-form-field">

                        <span>
                            Part Number
                        </span>

                        <input
                            type="text"
                            name="part_number"
                            placeholder="Part number"
                        >

                    </label>


                    <label class="switch-form-field">

                        <span>
                            Management IP
                        </span>

                        <input
                            type="text"
                            name="management_ip"
                            placeholder="e.g. 10.0.0.10"
                        >

                    </label>


                    <label class="switch-form-field">

                        <span>
                            MAC Address
                        </span>

                        <input
                            type="text"
                            name="mac_address"
                            placeholder="00:11:22:33:44:55"
                        >

                    </label>


                    <label class="switch-form-field">

                        <span>
                            Rack
                        </span>

                        <input
                            type="text"
                            name="rack"
                            placeholder="e.g. RACK-JKT-01"
                        >

                    </label>


                    <label class="switch-form-field">

                        <span>
                            Rack U
                        </span>

                        <input
                            type="text"
                            name="rack_u"
                            placeholder="e.g. U20"
                        >

                    </label>


                    <label class="switch-form-field">

                        <span>
                            Switch Role
                        </span>

                        <select name="switch_role">

                            <option value="">
                                Select role
                            </option>

                            <option value="core">
                                Core
                            </option>

                            <option value="distribution">
                                Distribution
                            </option>

                            <option value="access">
                                Access
                            </option>

                            <option value="edge">
                                Edge
                            </option>

                        </select>

                    </label>


                    <label class="switch-form-field">

                        <span>
                            Operational Status
                            <em>*</em>
                        </span>

                        <select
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

                    </label>


                    <label class="switch-form-field">

                        <span>
                            Operating System
                        </span>

                        <input
                            type="text"
                            name="os"
                            placeholder="e.g. IOS-XE"
                        >

                    </label>


                    <label class="switch-form-field">

                        <span>
                            OS Version
                        </span>

                        <input
                            type="text"
                            name="os_version"
                            placeholder="e.g. 17.9.4"
                        >

                    </label>

                </div>

            </div>


            {{-- Physical --}}
            <div class="switch-form-section">

                <div class="switch-form-section-title">
                    Additional Information
                </div>


                <label class="switch-form-field">

                    <span>
                        Description
                    </span>

                    <textarea
                        name="description"
                        rows="3"
                        placeholder="Asset description"
                    ></textarea>

                </label>


                <label class="switch-form-field">

                    <span>
                        Notes
                    </span>

                    <textarea
                        name="notes"
                        rows="3"
                        placeholder="Additional notes"
                    ></textarea>

                </label>

            </div>


            <div class="switch-modal-footer">

                <button
                    type="button"
                    class="switch-button switch-button-secondary"
                    id="cancelAddSwitch"
                >
                    Cancel
                </button>

             <button
    type="submit"
    class="switch-button switch-button-primary"
    id="switchSubmitButton"
>
    Create Switch
</button>

            </div>

        </form>

    </div>

</dialog>

<dialog id="switchDetailModal" class="switch-detail-modal">
    <div class="switch-detail-modal-content">

        <div class="switch-detail-header">
            <div>
                <span>NETWORK ASSET</span>
                <h2 id="switchDetailHostname">—</h2>
                <p id="switchDetailAssetCode">—</p>
            </div>

            <button
                type="button"
                id="closeSwitchDetailModal"
                class="switch-detail-close"
            >
                ×
            </button>
        </div>

        <div class="switch-detail-body">

            {{-- Asset Information --}}
            <section class="switch-detail-section">
                <h3>Asset Information</h3>

                <div class="switch-detail-grid">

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

            {{-- Switch Information --}}
            <section class="switch-detail-section">
                <h3>Switch Information</h3>

                <div class="switch-detail-grid">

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

            {{-- Network --}}
            <section class="switch-detail-section">
                <h3>Network</h3>

                <div class="switch-detail-grid">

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

            {{-- Location & Provider --}}
            <section class="switch-detail-section">
                <h3>Location & Provider</h3>

                <div class="switch-detail-grid">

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

        </div>

        <div class="switch-detail-footer">
            <button
                type="button"
                id="closeSwitchDetailButton"
                class="switch-button switch-button-secondary"
            >
                Close
            </button>
        </div>

    </div>
</dialog>

<!-- DELETE SWITCH MODAL -->
<!-- DELETE SWITCH MODAL -->
<div id="deleteSwitchModal" class="switch-delete-modal">

    <div
        class="switch-delete-overlay"
        onclick="closeDeleteSwitchModal()"
    ></div>


    <div class="switch-delete-dialog">

        {{-- Header --}}
        <div class="switch-delete-header">

            <div>

                <div class="switch-delete-eyebrow">
                    SWITCH MANAGEMENT
                </div>

                <h2>
                    Delete Switch
                </h2>

                <p>
                    This action cannot be undone.
                </p>

            </div>


            <button
                type="button"
                class="switch-delete-close"
                onclick="closeDeleteSwitchModal()"
                aria-label="Close"
            >
                ×
            </button>

        </div>


        {{-- Warning --}}
        <div class="switch-delete-content">

            <div class="switch-delete-warning-icon">
                !
            </div>


            <div>

                <h3>
                    Delete
                    <span id="deleteSwitchCode">
                        Switch
                    </span>?
                </h3>

                <p>
                    Are you sure you want to delete this switch?
                    The switch record will be permanently removed.
                </p>

            </div>

        </div>


        {{-- Footer --}}
        <div class="switch-delete-footer">

            <button
                type="button"
                class="switch-delete-cancel"
                onclick="closeDeleteSwitchModal()"
            >
                Cancel
            </button>


            <form
                id="deleteSwitchForm"
                method="POST"
            >

                @csrf

                @method('DELETE')

                <button
                    type="submit"
                    class="switch-delete-confirm"
                >
                    Delete Switch
                </button>

            </form>

        </div>

    </div>

</div>

<script>
    function openDeleteSwitchModal(switchId, assetCode) {

        const modal = document.getElementById('deleteSwitchModal');
        const code = document.getElementById('deleteSwitchCode');
        const form = document.getElementById('deleteSwitchForm');

        if (!modal || !code || !form) {
            console.error('Delete Switch modal elements not found.');
            return;
        }

        // Tampilkan Asset Code
        code.textContent = assetCode || 'Switch';

        // Set action form
        form.action = `/switches/${switchId}`;

        // Buka modal
        modal.classList.add('is-open');

        // Lock background scroll
        document.body.style.overflow = 'hidden';
    }


    function closeDeleteSwitchModal() {

        const modal = document.getElementById('deleteSwitchModal');

        if (!modal) {
            return;
        }

        modal.classList.remove('is-open');

        // Kembalikan scroll
        document.body.style.overflow = '';
    }


    // ESC untuk menutup modal
    document.addEventListener('keydown', function(event) {

        if (event.key === 'Escape') {
            closeDeleteSwitchModal();
        }

    });
</script>

<script>

function openDeleteSwitchModal(switchId, assetCode) {

    const modal = document.getElementById('deleteSwitchModal');
    const code = document.getElementById('deleteSwitchCode');
    const form = document.getElementById('deleteSwitchForm');

    if (!modal || !form) {
        console.error('Delete Switch modal elements not found.');
        return;
    }

    // Tampilkan asset code
    code.textContent = assetCode || 'Switch';

    // Set form action
    form.action = `/switches/${switchId}`;

    // Open modal
    modal.classList.add('is-open');

    // Prevent background scrolling
    document.body.classList.add('modal-open');
}


function closeDeleteSwitchModal() {

    const modal = document.getElementById('deleteSwitchModal');

    if (!modal) {
        return;
    }

    modal.classList.remove('is-open');

    document.body.classList.remove('modal-open');
}


// Close dengan tombol ESC
document.addEventListener('keydown', function(event) {

    if (event.key === 'Escape') {
        closeDeleteSwitchModal();
    }

});

</script>

@endsection
