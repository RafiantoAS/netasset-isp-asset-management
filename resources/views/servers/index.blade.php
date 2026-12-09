@extends('layouts.app')

@section('content')

@section('breadcrumb')
    <span>Physical Assets</span>
    <span class="breadcrumb-separator">/</span>
    <span>Server</span>
@endsection

@section('topbar_title')
    Servers
@endsection

@section('topbar_subtitle')
    Manage server infrastructure, hardware resources, and server configurations across NETASSET.
@endsection

@section('topbar_actions')

    @if(session('netasset_demo', false) || auth()->user()?->can('servers.create'))
    <button

        type="button"

        class="topbar-action-primary"

        id="openAddServerModal"

    >

        + Add Server

    </button>
    @endcan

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

                                    @if(session('netasset_demo', false) || auth()->user()?->can('servers.edit'))
                                    <button

                                        type="button"

                                        class="server-action"

                                        data-server-id="{{ $server->id }}"

                                        data-action="edit"

                                        title="Edit"

                                    >

                                        ✎

                                    </button>
                                    @endcan

                                    @if(session('netasset_demo', false) || auth()->user()?->can('servers.delete'))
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
                                    @endcan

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
     ADD / EDIT SERVER MODAL — MASTER
     ========================================================= --}}

@if(session('netasset_demo', false) || auth()->user()?->canAny(['servers.create', 'servers.edit']))
<x-modals.form
    id="addServerModal"
    eyebrow="PHYSICAL ASSET"
    title="Add Server"
    description="Register a new physical server asset."
    formId="serverForm"
    submitText="Create Server"
>
    @csrf

    <input
        type="hidden"
        name="_method"
        id="serverFormMethod"
        value="POST"
    >

<div class="server-form-section">

                <div class="server-form-section-title">

                    Asset Information

                </div>

                <div class="server-form-grid">

                    {{-- Asset Code --}}

                    <div class="netasset-form-modal__field">

                        <label class="netasset-form-modal__label" for="asset_code">

                            Asset Code <span>*</span>

                        </label>

                        <input class="netasset-form-modal__input"

                            type="text"

                            id="asset_code"

                            name="asset_code"

                            placeholder="SVR-JKT-001"

                            required

                        >

                    </div>

                    {{-- Asset Name --}}

                    <div class="netasset-form-modal__field">

                        <label class="netasset-form-modal__label" for="asset_name">

                            Asset Name <span>*</span>

                        </label>

                        <input class="netasset-form-modal__input"

                            type="text"

                            id="asset_name"

                            name="asset_name"

                            placeholder="Production Server Jakarta"

                            required

                        >

                    </div>

                    {{-- Serial Number --}}

                    <div class="netasset-form-modal__field">

                        <label class="netasset-form-modal__label" for="serial_number">

                            Serial Number

                        </label>

                        <input class="netasset-form-modal__input"

                            type="text"

                            id="serial_number"

                            name="serial_number"

                            placeholder="SN-XXXXXXXX"

                        >

                    </div>

                    {{-- Lifecycle --}}

                    <div class="netasset-form-modal__field">

                        <label class="netasset-form-modal__label" for="status">

                            Lifecycle Status <span>*</span>

                        </label>

                        <select class="netasset-form-modal__select"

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

                    <div class="netasset-form-modal__field">

                        <label class="netasset-form-modal__label" for="location_id">

                            Location

                        </label>

                        <select class="netasset-form-modal__select"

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

                    <div class="netasset-form-modal__field">

                        <label class="netasset-form-modal__label" for="provider_id">

                            Provider

                        </label>

                        <select class="netasset-form-modal__select"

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

                    <div class="netasset-form-modal__field netasset-form-modal__field--full">

                        <label class="netasset-form-modal__label" for="description">

                            Description

                        </label>

                        <textarea class="netasset-form-modal__textarea"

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

                    <div class="netasset-form-modal__field">

                        <label class="netasset-form-modal__label" for="hostname">

                            Hostname

                        </label>

                        <input class="netasset-form-modal__input"

                            type="text"

                            id="hostname"

                            name="hostname"

                            placeholder="SRV-JKT-PROD-01"

                        >

                    </div>

                    <div class="netasset-form-modal__field">

                        <label class="netasset-form-modal__label" for="vendor">

                            Vendor

                        </label>

                        <input class="netasset-form-modal__input"

                            type="text"

                            id="vendor"

                            name="vendor"

                            placeholder="Dell / HPE / Lenovo"

                        >

                    </div>

                    <div class="netasset-form-modal__field">

                        <label class="netasset-form-modal__label" for="model">

                            Model

                        </label>

                        <input class="netasset-form-modal__input"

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

                    <div class="netasset-form-modal__field">

                        <label class="netasset-form-modal__label" for="cpu">

                            CPU

                        </label>

                        <input class="netasset-form-modal__input"

                            type="text"

                            id="cpu"

                            name="cpu"

                            placeholder="Intel Xeon Gold 6430"

                        >

                    </div>

                    <div class="netasset-form-modal__field">

                        <label class="netasset-form-modal__label" for="cpu_cores">

                            CPU Cores

                        </label>

                        <input class="netasset-form-modal__input"

                            type="number"

                            id="cpu_cores"

                            name="cpu_cores"

                            min="1"

                            placeholder="32"

                        >

                    </div>

                    <div class="netasset-form-modal__field">

                        <label class="netasset-form-modal__label" for="ram">

                            RAM

                        </label>

                        <input class="netasset-form-modal__input"

                            type="text"

                            id="ram"

                            name="ram"

                            placeholder="128 GB"

                        >

                    </div>

                    <div class="netasset-form-modal__field">

                        <label class="netasset-form-modal__label" for="storage">

                            Storage

                        </label>

                        <input class="netasset-form-modal__input"

                            type="text"

                            id="storage"

                            name="storage"

                            placeholder="4 × 1.92 TB SSD"

                        >

                    </div>

                    <div class="netasset-form-modal__field">

                        <label class="netasset-form-modal__label" for="raid">

                            RAID

                        </label>

                        <input class="netasset-form-modal__input"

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

                    <div class="netasset-form-modal__field">

                        <label class="netasset-form-modal__label" for="os">

                            Operating System

                        </label>

                        <input class="netasset-form-modal__input"

                            type="text"

                            id="os"

                            name="os"

                            placeholder="Ubuntu Server"

                        >

                    </div>

                    <div class="netasset-form-modal__field">

                        <label class="netasset-form-modal__label" for="os_version">

                            OS Version

                        </label>

                        <input class="netasset-form-modal__input"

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

                    <div class="netasset-form-modal__field">

                        <label class="netasset-form-modal__label" for="management_ip">

                            Management IP

                        </label>

                        <input class="netasset-form-modal__input"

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

                    <div class="netasset-form-modal__field">

                        <label class="netasset-form-modal__label" for="rack">

                            Rack

                        </label>

                        <input class="netasset-form-modal__input"

                            type="text"

                            id="rack"

                            name="rack"

                            placeholder="RACK-JKT-01"

                        >

                    </div>

                    <div class="netasset-form-modal__field">

                        <label class="netasset-form-modal__label" for="rack_u">

                            Rack U

                        </label>

                        <input class="netasset-form-modal__input"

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

                    <div class="netasset-form-modal__field">

                        <label class="netasset-form-modal__label" for="operational_status">

                            Operational Status

                        </label>

                        <select class="netasset-form-modal__select"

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

                    <div class="netasset-form-modal__field netasset-form-modal__field--full">

                        <label class="netasset-form-modal__label" for="notes">

                            Notes

                        </label>

                        <textarea class="netasset-form-modal__textarea"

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

</x-modals.form>
@endcanany

{{-- =========================================================
     VIEW SERVER MODAL — MASTER
     ========================================================= --}}

<x-modals.view
    id="viewServerModal"
    eyebrow="PHYSICAL ASSET"
    title="Server"
    description="Server asset details."
>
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

                <div class="server-view-text netasset-view-modal__detail-block">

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

</x-modals.view>

{{-- =========================================================
     DELETE SERVER MODAL — MASTER
     ========================================================= --}}

@if(session('netasset_demo', false) || auth()->user()?->can('servers.delete'))
<x-modals.delete
    id="deleteServerModal"
    title="Delete Server"
    description="This action cannot be undone."
    target="Server"
    targetLabel="Server"
    confirmText="Delete Server"
    formId="deleteServerForm"
/>
@endif

@vite('resources/js/servers.js')


@endsection
