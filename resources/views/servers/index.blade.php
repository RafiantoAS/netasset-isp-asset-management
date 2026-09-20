@extends('layouts.app')

@section('content')

@section('breadcrumb')
    <span>Asset Management</span>
    /
    <span>Physical Assets</span>
    /
    <strong>Server</strong>
@endsection

@section('topbar_title')
    Servers
@endsection

@section('topbar_actions')
    <button
        type="button"
        class="topbar-action-primary"
        id="openAddServerModal"
    >
        + Add Server
    </button>
@endsection

<div class="page-content servers-page">

    {{-- =========================================================
         PAGE HEADER
         ========================================================= --}}

    


    {{-- =========================================================
         INVENTORY
         ========================================================= --}}

    <div class="servers-inventory">

        {{-- =====================================================
             TOOLBAR
             ===================================================== --}}

        <div class="servers-toolbar">

            <div class="servers-search">

                <span class="servers-search-icon">
                    ⌕
                </span>

                <input
                    id="serverSearch"
                    type="text"
                    placeholder="Cari asset code, hostname, IP, vendor..."
                >

            </div>

            <select
                id="serverStatusFilter"
                class="servers-status-filter"
            >
                <option value="all">
                    Semua Status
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


        {{-- =====================================================
             STATISTICS
             ===================================================== --}}

        <div class="servers-statistics">

            <div
                class="servers-stat active"
                data-filter-type="all"
            >
                <div class="servers-stat-label">
                    Total Server
                </div>

                <div
                    class="servers-stat-value"
                    id="serverTotalCount"
                >
                    {{ $totalServers }}
                </div>
            </div>


            <div
                class="servers-stat"
                data-filter-type="active"
            >
                <div class="servers-stat-label">
                    Active
                </div>

                <div
                    class="servers-stat-value"
                    id="serverActiveCount"
                >
                    {{ $activeServers }}
                </div>
            </div>


            <div
                class="servers-stat"
                data-filter-type="maintenance"
            >
                <div class="servers-stat-label">
                    Maintenance
                </div>

                <div
                    class="servers-stat-value"
                    id="serverMaintenanceCount"
                >
                    {{ $maintenanceServers }}
                </div>
            </div>


            <div
                class="servers-stat"
                data-filter-type="retired"
            >
                <div class="servers-stat-label">
                    Retired
                </div>

                <div
                    class="servers-stat-value"
                    id="serverRetiredCount"
                >
                    {{ $retiredServers }}
                </div>
            </div>

        </div>


        {{-- =====================================================
             TABLE
             ===================================================== --}}

        <div class="servers-table-wrapper">

            <table class="servers-table">

                <thead>
                    <tr>

                        <th>Server</th>

                        <th>Host / Hardware</th>

                        <th>Management IP</th>

                        <th>Location</th>

                        <th>Compute</th>

                        <th>Status</th>

                        <th>Operational</th>

                        <th>Actions</th>

                    </tr>
                </thead>


                <tbody>

                    @forelse ($servers as $server)

                        @php
                            $status = $server->asset->status ?? null;
                        @endphp

                        <tr
                            class="server-row"

                            data-search="{{ strtolower(
                                ($server->asset->asset_code ?? '') . ' ' .
                                ($server->asset->name ?? '') . ' ' .
                                ($server->hostname ?? '') . ' ' .
                                ($server->management_ip ?? '') . ' ' .
                                ($server->vendor ?? '') . ' ' .
                                ($server->model ?? '')
                            ) }}"

                            data-status="{{ strtolower($status ?? '') }}"
                        >

                            {{-- SERVER --}}

                            <td>

                                <div class="server-identity">

                                    <div class="server-icon">
                                        SV
                                    </div>

                                    <div>

                                        <div class="server-name">
                                            {{ $server->asset->name ?? '—' }}
                                        </div>

                                        <div class="server-subname">
                                            {{ $server->asset->asset_code ?? '—' }}
                                        </div>

                                    </div>

                                </div>

                            </td>


                            {{-- HARDWARE --}}

                            <td>

                                <div class="server-hardware">

                                    <span class="server-hardware-vendor">
                                        {{ $server->vendor ?? '—' }}
                                    </span>

                                    <span class="server-hardware-model">
                                        {{ $server->model ?? '—' }}
                                    </span>

                                </div>

                                <div class="server-subname">
                                    {{ $server->hostname ?? '—' }}
                                </div>

                            </td>


                            {{-- MANAGEMENT IP --}}

                            <td>

                                <span class="server-mono">
                                    {{ $server->management_ip ?? '—' }}
                                </span>

                            </td>


                            {{-- LOCATION --}}

                            <td>

                                {{ $server->asset->location->name ?? '—' }}

                            </td>


                            {{-- COMPUTE --}}

                            <td>

                                <div>
                                    {{ $server->cpu ?? '—' }}
                                </div>

                                <div class="server-subname">

                                    {{ $server->cpu_cores ?? '—' }}
                                    cores

                                    ·

                                    {{ $server->ram ?? '—' }}

                                </div>

                            </td>


                            {{-- STATUS --}}

                            <td>

                                @if ($status === 'active')

                                    <span class="server-status active">
                                        Active
                                    </span>

                                @elseif ($status === 'maintenance')

                                    <span class="server-status maintenance">
                                        Maintenance
                                    </span>

                                @elseif ($status === 'retired')

                                    <span class="server-status retired">
                                        Retired
                                    </span>

                                @else

                                    <span class="server-status">
                                        {{ ucfirst($status ?? 'Unknown') }}
                                    </span>

                                @endif

                            </td>


                            {{-- OPERATIONAL --}}

                            <td>

                                @if ($server->operational_status === 'up')

                                    <span class="server-operational up">
                                        UP
                                    </span>

                                @elseif ($server->operational_status === 'down')

                                    <span class="server-operational down">
                                        DOWN
                                    </span>

                                @else

                                    <span class="server-operational">
                                        {{ $server->operational_status ?? '—' }}
                                    </span>

                                @endif

                            </td>


                            {{-- ACTIONS --}}

                            <td>

                                <div class="server-actions">

                                    <button
                                        type="button"
                                        class="server-action"
                                        data-server-id="{{ $server->id }}"
                                        data-action="view"
                                        title="View"
                                    >
                                        👁
                                    </button>

                                    <button
                                        type="button"
                                        class="server-action"
                                        data-server-id="{{ $server->id }}"
                                        data-action="edit"
                                        title="Edit"
                                    >
                                        ✎
                                    </button>

                                    <button
    type="button"
    class="server-action server-action-delete"
    data-server-id="{{ $server->id }}"
    data-delete-url="{{ route('servers.destroy', $server) }}"
    data-server-code="{{ $server->asset->asset_code ?? 'Server' }}"
    data-action="delete"
    title="Delete"
>
    Delete
</button>


                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="8">

                                <div class="servers-empty">

                                    <div class="servers-empty-icon">
                                        SV
                                    </div>

                                    <h3 class="servers-empty-title">
                                        Tidak ada server ditemukan
                                    </h3>

                                    <p class="servers-empty-text">
                                        Belum ada server yang terdaftar.
                                    </p>

                                </div>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- =====================================================
             FOOTER
             ===================================================== --}}

        <div class="servers-footer">

            <span
                class="servers-result-count"
                id="serverResultCount"
            >
                Showing {{ $servers->count() }} server(s)
            </span>

        </div>

    </div>

</div>

{{-- =========================================================
     ADD SERVER MODAL
     ========================================================= --}}

<dialog id="addServerModal" class="server-modal">

    <div class="server-modal-content">

        {{-- MODAL HEADER --}}
        <div class="server-modal-header">

            <div>
                <div class="server-modal-eyebrow">
                    PHYSICAL ASSET
                </div>

                <h2 id="serverModalTitle">
    Add Server
</h2>

<p id="serverModalSubtitle">
    Register a new physical server asset.
</p>
            </div>

            <button
                type="button"
                class="server-modal-close"
                id="closeAddServerModal"
            >
                ×
            </button>

        </div>


        {{-- FORM --}}
 <form
    id="serverForm"
    method="POST"
    action="{{ route('servers.store') }}"
    class="server-form"
>
    @csrf

    <input
        type="hidden"
        name="_method"
        id="serverFormMethod"
        value="POST"
    >



            {{-- =====================================================
                 ASSET INFORMATION
                 ===================================================== --}}

            <div class="server-form-section">

                <div class="server-form-section-title">
                    Asset Information
                </div>

                <div class="server-form-grid">

                    {{-- Asset Code --}}
                    <div class="server-form-field">

                        <label for="asset_code">
                            Asset Code <span>*</span>
                        </label>

                        <input
                            type="text"
                            id="asset_code"
                            name="asset_code"
                            placeholder="SVR-JKT-001"
                            required
                        >

                    </div>


                    {{-- Asset Name --}}
                    <div class="server-form-field">

                        <label for="asset_name">
                            Asset Name <span>*</span>
                        </label>

                        <input
                            type="text"
                            id="asset_name"
                            name="asset_name"
                            placeholder="Production Server Jakarta"
                            required
                        >

                    </div>


                    {{-- Serial Number --}}
                    <div class="server-form-field">

                        <label for="serial_number">
                            Serial Number
                        </label>

                        <input
                            type="text"
                            id="serial_number"
                            name="serial_number"
                            placeholder="SN-XXXXXXXX"
                        >

                    </div>


                    {{-- Lifecycle --}}
                    <div class="server-form-field">

                        <label for="status">
                            Lifecycle Status <span>*</span>
                        </label>

                        <select
                            id="status"
                            name="status"
                            required
                        >

                            <option value="">
                                Select status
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


                    {{-- Location --}}
                    <div class="server-form-field">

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


                    {{-- Provider --}}
                    <div class="server-form-field">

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


                    {{-- Description --}}
                    <div class="server-form-field full">

                        <label for="description">
                            Description
                        </label>

                        <textarea
                            id="description"
                            name="description"
                            rows="3"
                            placeholder="Server description..."
                        ></textarea>

                    </div>

                </div>

            </div>


            {{-- =====================================================
                 SERVER INFORMATION
                 ===================================================== --}}

            <div class="server-form-section">

                <div class="server-form-section-title">
                    Server Information
                </div>

                <div class="server-form-grid">

                    <div class="server-form-field">

                        <label for="hostname">
                            Hostname
                        </label>

                        <input
                            type="text"
                            id="hostname"
                            name="hostname"
                            placeholder="SRV-JKT-PROD-01"
                        >

                    </div>


                    <div class="server-form-field">

                        <label for="vendor">
                            Vendor
                        </label>

                        <input
                            type="text"
                            id="vendor"
                            name="vendor"
                            placeholder="Dell / HPE / Lenovo"
                        >

                    </div>


                    <div class="server-form-field">

                        <label for="model">
                            Model
                        </label>

                        <input
                            type="text"
                            id="model"
                            name="model"
                            placeholder="PowerEdge R760"
                        >

                    </div>

                </div>

            </div>


            {{-- =====================================================
                 COMPUTE
                 ===================================================== --}}

            <div class="server-form-section">

                <div class="server-form-section-title">
                    Compute
                </div>

                <div class="server-form-grid">

                    <div class="server-form-field">

                        <label for="cpu">
                            CPU
                        </label>

                        <input
                            type="text"
                            id="cpu"
                            name="cpu"
                            placeholder="Intel Xeon Gold 6430"
                        >

                    </div>


                    <div class="server-form-field">

                        <label for="cpu_cores">
                            CPU Cores
                        </label>

                        <input
                            type="number"
                            id="cpu_cores"
                            name="cpu_cores"
                            min="1"
                            placeholder="32"
                        >

                    </div>


                    <div class="server-form-field">

                        <label for="ram">
                            RAM
                        </label>

                        <input
                            type="text"
                            id="ram"
                            name="ram"
                            placeholder="128 GB"
                        >

                    </div>


                    <div class="server-form-field">

                        <label for="storage">
                            Storage
                        </label>

                        <input
                            type="text"
                            id="storage"
                            name="storage"
                            placeholder="4 × 1.92 TB SSD"
                        >

                    </div>


                    <div class="server-form-field">

                        <label for="raid">
                            RAID
                        </label>

                        <input
                            type="text"
                            id="raid"
                            name="raid"
                            placeholder="RAID 10"
                        >

                    </div>

                </div>

            </div>


            {{-- =====================================================
                 OPERATING SYSTEM
                 ===================================================== --}}

            <div class="server-form-section">

                <div class="server-form-section-title">
                    Operating System
                </div>

                <div class="server-form-grid">

                    <div class="server-form-field">

                        <label for="os">
                            Operating System
                        </label>

                        <input
                            type="text"
                            id="os"
                            name="os"
                            placeholder="Ubuntu Server"
                        >

                    </div>


                    <div class="server-form-field">

                        <label for="os_version">
                            OS Version
                        </label>

                        <input
                            type="text"
                            id="os_version"
                            name="os_version"
                            placeholder="24.04 LTS"
                        >

                    </div>

                </div>

            </div>


            {{-- =====================================================
                 NETWORK
                 ===================================================== --}}

            <div class="server-form-section">

                <div class="server-form-section-title">
                    Network
                </div>

                <div class="server-form-grid">

                    <div class="server-form-field">

                        <label for="management_ip">
                            Management IP
                        </label>

                        <input
                            type="text"
                            id="management_ip"
                            name="management_ip"
                            placeholder="10.0.0.20"
                        >

                    </div>

                </div>

            </div>


            {{-- =====================================================
                 PHYSICAL LOCATION
                 ===================================================== --}}

            <div class="server-form-section">

                <div class="server-form-section-title">
                    Physical Location
                </div>

                <div class="server-form-grid">

                    <div class="server-form-field">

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


                    <div class="server-form-field">

                        <label for="rack_u">
                            Rack U
                        </label>

                        <input
                            type="text"
                            id="rack_u"
                            name="rack_u"
                            placeholder="U18"
                        >

                    </div>

                </div>

            </div>


            {{-- =====================================================
                 OPERATIONAL
                 ===================================================== --}}

            <div class="server-form-section">

                <div class="server-form-section-title">
                    Operational
                </div>

                <div class="server-form-grid">

                    <div class="server-form-field">

                        <label for="operational_status">
                            Operational Status
                        </label>

                        <select
                            id="operational_status"
                            name="operational_status"
                        >

                            <option value="">
                                Select status
                            </option>

                            <option value="up">
                                Up
                            </option>

                            <option value="degraded">
                                Degraded
                            </option>

                            <option value="down">
                                Down
                            </option>

                        </select>

                    </div>


                    <div class="server-form-field full">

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

            </div>


            {{-- =====================================================
                 FOOTER
                 ===================================================== --}}

            <div class="server-form-footer">

                <button
                    type="button"
                    class="server-form-cancel"
                    id="cancelAddServer"
                >
                    Cancel
                </button>

               <button
    type="submit"
    class="server-form-submit"
    id="serverFormSubmit"
>
    Create Server
</button>

            </div>

        </form>

    </div>

</dialog>

{{-- =========================================================
     VIEW SERVER MODAL
     ========================================================= --}}

<dialog id="viewServerModal" class="server-modal server-view-modal">

    <div class="server-modal-content">

        {{-- HEADER --}}
        <div class="server-modal-header">

            <div>
                <div class="server-modal-eyebrow">
                    PHYSICAL ASSET
                </div>

                <h2 id="viewServerTitle">
                    Server
                </h2>

                <p id="viewServerSubtitle">
                    Server asset details.
                </p>
            </div>

            <button
                type="button"
                class="server-modal-close"
                id="closeViewServerModal"
            >
                ×
            </button>

        </div>


        {{-- BODY --}}
        <div class="server-view-body">

            {{-- ASSET INFORMATION --}}
            <section class="server-view-section">

                <div class="server-view-section-title">
                    Asset Information
                </div>

                <div class="server-view-grid">

                    <div class="server-view-item">
                        <span>Asset Code</span>
                        <strong id="viewAssetCode">—</strong>
                    </div>

                    <div class="server-view-item">
                        <span>Asset Name</span>
                        <strong id="viewAssetName">—</strong>
                    </div>

                    <div class="server-view-item">
                        <span>Serial Number</span>
                        <strong id="viewSerialNumber">—</strong>
                    </div>

                    <div class="server-view-item">
                        <span>Lifecycle</span>
                        <strong id="viewLifecycle">—</strong>
                    </div>

                    <div class="server-view-item">
                        <span>Location</span>
                        <strong id="viewLocation">—</strong>
                    </div>

                    <div class="server-view-item">
                        <span>Provider</span>
                        <strong id="viewProvider">—</strong>
                    </div>

                </div>

            </section>


            {{-- SERVER INFORMATION --}}
            <section class="server-view-section">

                <div class="server-view-section-title">
                    Server Information
                </div>

                <div class="server-view-grid">

                    <div class="server-view-item">
                        <span>Hostname</span>
                        <strong id="viewHostname">—</strong>
                    </div>

                    <div class="server-view-item">
                        <span>Vendor</span>
                        <strong id="viewVendor">—</strong>
                    </div>

                    <div class="server-view-item">
                        <span>Model</span>
                        <strong id="viewModel">—</strong>
                    </div>

                </div>

            </section>


            {{-- COMPUTE --}}
            <section class="server-view-section">

                <div class="server-view-section-title">
                    Compute
                </div>

                <div class="server-view-grid">

                    <div class="server-view-item">
                        <span>CPU</span>
                        <strong id="viewCpu">—</strong>
                    </div>

                    <div class="server-view-item">
                        <span>CPU Cores</span>
                        <strong id="viewCpuCores">—</strong>
                    </div>

                    <div class="server-view-item">
                        <span>RAM</span>
                        <strong id="viewRam">—</strong>
                    </div>

                    <div class="server-view-item">
                        <span>Storage</span>
                        <strong id="viewStorage">—</strong>
                    </div>

                    <div class="server-view-item">
                        <span>RAID</span>
                        <strong id="viewRaid">—</strong>
                    </div>

                </div>

            </section>


            {{-- OPERATING SYSTEM --}}
            <section class="server-view-section">

                <div class="server-view-section-title">
                    Operating System
                </div>

                <div class="server-view-grid">

                    <div class="server-view-item">
                        <span>Operating System</span>
                        <strong id="viewOs">—</strong>
                    </div>

                    <div class="server-view-item">
                        <span>OS Version</span>
                        <strong id="viewOsVersion">—</strong>
                    </div>

                </div>

            </section>


            {{-- NETWORK --}}
            <section class="server-view-section">

                <div class="server-view-section-title">
                    Network
                </div>

                <div class="server-view-grid">

                    <div class="server-view-item">
                        <span>Management IP</span>
                        <strong
                            id="viewManagementIp"
                            class="server-mono"
                        >
                            —
                        </strong>
                    </div>

                </div>

            </section>


            {{-- PHYSICAL LOCATION --}}
            <section class="server-view-section">

                <div class="server-view-section-title">
                    Physical Location
                </div>

                <div class="server-view-grid">

                    <div class="server-view-item">
                        <span>Rack</span>
                        <strong id="viewRack">—</strong>
                    </div>

                    <div class="server-view-item">
                        <span>Rack U</span>
                        <strong id="viewRackU">—</strong>
                    </div>

                </div>

            </section>


            {{-- OPERATIONAL --}}
            <section class="server-view-section">

                <div class="server-view-section-title">
                    Operational
                </div>

                <div class="server-view-grid">

                    <div class="server-view-item">
                        <span>Operational Status</span>
                        <strong id="viewOperationalStatus">—</strong>
                    </div>

                </div>

            </section>


            {{-- DESCRIPTION / NOTES --}}
            <section class="server-view-section">

                <div class="server-view-section-title">
                    Additional Information
                </div>

                <div class="server-view-text">

                    <div>
                        <span>Description</span>
                        <p id="viewDescription">—</p>
                    </div>

                    <div>
                        <span>Notes</span>
                        <p id="viewNotes">—</p>
                    </div>

                </div>

            </section>

        </div>


        {{-- FOOTER --}}
        <div class="server-view-footer">

            <button
                type="button"
                class="server-form-cancel"
                id="closeViewServerModalFooter"
            >
                Close
            </button>

        </div>

    </div>

</dialog>

{{-- =========================================================
     DELETE SERVER MODAL
     ========================================================= --}}

<div
    id="deleteServerModal"
    class="server-delete-modal"
    aria-hidden="true"
>

    <div
        class="server-delete-overlay"
        id="deleteServerOverlay"
    ></div>


    <div
        class="server-delete-dialog"
        role="dialog"
        aria-modal="true"
        aria-labelledby="deleteServerTitle"
    >

        {{-- HEADER --}}
        <div class="server-delete-header">

            <div>

                <div class="server-delete-eyebrow">
                    SERVER MANAGEMENT
                </div>

                <h2 id="deleteServerTitle">
                    Delete Server
                </h2>

                <p>
                    This action cannot be undone.
                </p>

            </div>


            <button
                type="button"
                class="server-delete-close"
                id="closeDeleteServerModal"
                aria-label="Close"
            >
                ×
            </button>

        </div>


        {{-- CONTENT --}}
        <div class="server-delete-content">

            <div class="server-delete-warning-icon">
                !
            </div>


            <div>

                <h3>
                    Delete
                    <span id="deleteServerCode">
                        Server
                    </span>?
                </h3>

                <p>
                    Are you sure you want to delete this server?
                    The server record will be permanently removed.
                </p>

            </div>

        </div>


        {{-- FOOTER --}}
        <div class="server-delete-footer">

            <button
                type="button"
                class="server-delete-cancel"
                id="cancelDeleteServer"
            >
                Cancel
            </button>


            <form
                id="deleteServerForm"
                method="POST"
            >

                @csrf

                @method('DELETE')

                <button
                    type="submit"
                    class="server-delete-confirm"
                >
                    Delete Server
                </button>

            </form>

        </div>

    </div>

</div>

@endsection
