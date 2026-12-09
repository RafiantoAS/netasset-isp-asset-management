@extends('layouts.app')

@section('title', 'IP Pools')

@push('styles')
    @vite('resources/css/ip-pools.css')
@endpush

@section('breadcrumb')
    <span>Network Resources</span>
    <span class="breadcrumb-separator">/</span>
    <span>IP Pools</span>
@endsection

@section('topbar_title')
    IP Pools
@endsection

@section('topbar_subtitle')
    Manage IP pools and their network ranges.
@endsection

@section('topbar_actions')
    @can('ip-pools.create')
    <button
        type="button"
        class="topbar-action-primary"
        id="openAddIpPoolModal"
    >
        + Add IP Pool
    </button>
    @endcan
@endsection

@section('content')

<div class="ip-pools-page">

    {{-- ============================================================
         TABLE CARD
    ============================================================= --}}

    <div class="content-card">

        {{-- TOOLBAR --}}
        <div class="table-toolbar">

            <div class="search-wrapper">
                <input
                    type="text"
                    id="ipPoolSearch"
                    class="search-input"
                    placeholder="Search IP pools..."
                    autocomplete="off"
                >
            </div>

            <div class="filter-wrapper">
                <select
                    id="ipPoolStatusFilter"
                    class="status-filter"
                >
                    <option value="all">All Status</option>
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                    <option value="exhausted">Exhausted</option>
                </select>
            </div>

        </div>


        {{-- ========================================================
             STATISTICS
        ========================================================= --}}

        <div class="ip-pool-stats">

            <div
                class="ip-pool-stat-card active-card"
                data-status-filter="all"
                role="button"
                tabindex="0"
            >
                <div class="stat-label">
                    TOTAL POOLS
                </div>

                <div class="stat-value">
                    {{ $totalIpPools }}
                </div>
            </div>


            <div
                class="ip-pool-stat-card"
                data-status-filter="active"
                role="button"
                tabindex="0"
            >
                <div class="stat-label">
                    ACTIVE POOLS
                </div>

                <div class="stat-value">
                    {{ $activeIpPools }}
                </div>
            </div>


            <div
                class="ip-pool-stat-card"
                data-status-filter="inactive"
                role="button"
                tabindex="0"
            >
                <div class="stat-label">
                    INACTIVE POOLS
                </div>

                <div class="stat-value">
                    {{ $inactiveIpPools }}
                </div>
            </div>


            <div
                class="ip-pool-stat-card"
                data-status-filter="exhausted"
                role="button"
                tabindex="0"
            >
                <div class="stat-label">
                    EXHAUSTED
                </div>

                <div class="stat-value">
                    {{ $exhaustedIpPools }}
                </div>
            </div>

        </div>


        {{-- ========================================================
             TABLE
        ========================================================= --}}

        <div class="table-wrapper">

            <table class="data-table">

                <thead>
                    <tr>
                        <th>NAME</th>
                        <th>CIDR</th>
                        <th>GATEWAY</th>
                        <th>VLAN</th>
                        <th>STATUS</th>
                        <th>ACTIONS</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($ipPools as $ipPool)

                        <tr
                            class="ip-pool-row"
                            data-status="{{ strtolower($ipPool->status) }}"
                            data-search="{{ strtolower(
                                $ipPool->name . ' ' .
                                $ipPool->cidr . ' ' .
                                $ipPool->gateway . ' ' .
                                $ipPool->vlan_id . ' ' .
                                $ipPool->status
                            ) }}"
                        >

                            {{-- NAME --}}
                            <td>
                                <div class="primary-text">
                                    {{ $ipPool->name }}
                                </div>

                                @if ($ipPool->description)
                                    <div class="secondary-text">
                                        {{ $ipPool->description }}
                                    </div>
                                @endif
                            </td>


                            {{-- CIDR --}}
                            <td>
                                <span class="technical-text">
                                    {{ $ipPool->cidr }}
                                </span>
                            </td>


                            {{-- GATEWAY --}}
                            <td>
                                <span class="technical-text">
                                    {{ $ipPool->gateway ?: '-' }}
                                </span>
                            </td>


                            {{-- VLAN --}}
                            <td>
                                <span class="technical-text">
                                    {{ $ipPool->vlan_id ?: '-' }}
                                </span>
                            </td>


                            {{-- STATUS --}}
                            <td>
                                <span
                                    class="status-badge status-{{ strtolower($ipPool->status) }}"
                                >
                                    {{ ucfirst($ipPool->status) }}
                                </span>
                            </td>


                            {{-- ACTIONS --}}
                            <td>

                                <div class="ip-pool-actions">

                                    {{-- VIEW --}}
                                    <button
                                        type="button"
                                        class="action-btn action-view"
                                        data-ip-pool-id="{{ $ipPool->id }}"
                                        title="View"
                                    >
                                        View
                                    </button>


                                    {{-- EDIT --}}
                                    @can('ip-pools.edit')
                                    <button
                                        type="button"
                                        class="action-btn action-edit"
                                        data-ip-pool-id="{{ $ipPool->id }}"
                                        data-update-url="{{ route('ip-pools.update', $ipPool) }}"
                                        title="Edit"
                                    >
                                        Edit
                                    </button>
                                    @endcan


                                    {{-- DELETE --}}
                                    @can('ip-pools.delete')
                                    <form
                                        method="POST"
                                        action="{{ route('ip-pools.destroy', $ipPool) }}"
                                        class="delete-ip-pool-form"
                                        data-ip-pool-name="{{ $ipPool->name }}"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="button"
                                            class="action-btn action-delete"
                                            title="Delete"
                                            data-delete-ip-pool
                                        >
                                            Delete
                                        </button>
                                    </form>
                                    @endcan

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td
                                colspan="6"
                                class="empty-state"
                            >
                                No IP pools found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- TABLE FOOTER --}}
        <div class="table-footer">

            <span id="ipPoolResultCount">
                Showing {{ $ipPools->count() }} IP pool(s)
            </span>

            <span id="ipPoolFooterCount">
                Showing {{ $ipPools->count() }} IP pool(s)
            </span>

        </div>

    </div>

{{-- =========================================================
     ADD IP POOL — MASTER FORM MODAL
========================================================= --}}

@can('ip-pools.create')
<x-modals.form
    id="addIpPoolModal"
    eyebrow="IP POOL"
    title="Add IP Pool"
    description="Create a new IP address pool."
    formId="addIpPoolForm"
    submitText="Create IP Pool"
>
    @csrf

    {{-- =====================================================
         CORE INFORMATION
    ====================================================== --}}

    <div class="ip-pool-form-section">

        <div class="ip-pool-form-section-title">
            CORE INFORMATION
        </div>

        <div class="ip-pool-form-grid">

            {{-- Pool Name --}}
            <div class="netasset-form-modal__field">

                <label
                    for="name"
                    class="netasset-form-modal__label"
                >
                    Pool Name
                </label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    class="netasset-form-modal__input"
                    value="{{ old('name') }}"
                    placeholder="api.netasset.local"
                    required
                >

            </div>


            {{-- CIDR --}}
            <div class="netasset-form-modal__field">

                <label
                    for="cidr"
                    class="netasset-form-modal__label"
                >
                    CIDR / Network
                </label>

                <input
                    type="text"
                    id="cidr"
                    name="cidr"
                    class="netasset-form-modal__input"
                    value="{{ old('cidr') }}"
                    placeholder="10.0.0.0/24"
                    required
                >

            </div>


            {{-- Description --}}
            <div class="netasset-form-modal__field ip-pool-field-full">

                <label
                    for="description"
                    class="netasset-form-modal__label"
                >
                    Description
                </label>

                <textarea
                    id="description"
                    name="description"
                    class="netasset-form-modal__textarea"
                    rows="3"
                    placeholder="Describe this IP pool..."
                >{{ old('description') }}</textarea>

            </div>


            {{-- Status --}}
            <div class="netasset-form-modal__field">

                <label
                    for="status"
                    class="netasset-form-modal__label"
                >
                    Status
                </label>

                <select
                    id="status"
                    name="status"
                    class="netasset-form-modal__select"
                    required
                >
                    <option value="active">
                        Active
                    </option>

                    <option value="inactive">
                        Inactive
                    </option>

                    <option value="exhausted">
                        Exhausted
                    </option>
                </select>

            </div>

        </div>

    </div>


    {{-- =====================================================
         NETWORK INFORMATION
    ====================================================== --}}

    <div class="ip-pool-form-section">

        <div class="ip-pool-form-section-title">
            NETWORK INFORMATION
        </div>

        <div class="ip-pool-form-grid">

            {{-- Gateway --}}
            <div class="netasset-form-modal__field">

                <label
                    for="gateway"
                    class="netasset-form-modal__label"
                >
                    Gateway
                </label>

                <input
                    type="text"
                    id="gateway"
                    name="gateway"
                    class="netasset-form-modal__input"
                    value="{{ old('gateway') }}"
                    placeholder="10.0.0.1"
                >

            </div>


            {{-- VLAN ID --}}
            <div class="netasset-form-modal__field">

                <label
                    for="vlan_id"
                    class="netasset-form-modal__label"
                >
                    VLAN ID
                </label>

                <input
                    type="number"
                    id="vlan_id"
                    name="vlan_id"
                    class="netasset-form-modal__input"
                    value="{{ old('vlan_id') }}"
                    placeholder="100"
                    min="1"
                >

            </div>


            {{-- DNS Servers --}}
            <div class="netasset-form-modal__field ip-pool-field-full">

                <label
                    for="dns_servers"
                    class="netasset-form-modal__label"
                >
                    DNS Servers
                </label>

                <textarea
                    id="dns_servers"
                    name="dns_servers"
                    class="netasset-form-modal__textarea"
                    rows="2"
                    placeholder="8.8.8.8&#10;1.1.1.1"
                >{{ old('dns_servers') }}</textarea>

            </div>

        </div>

    </div>


    {{-- =====================================================
         NOTES
    ====================================================== --}}

    <div class="ip-pool-form-section ip-pool-form-section--last">

        <div class="ip-pool-form-section-title">
            NOTES
        </div>

        <div class="ip-pool-form-grid">

            <div class="netasset-form-modal__field ip-pool-field-full">

                <label
                    for="notes"
                    class="netasset-form-modal__label"
                >
                    Notes
                </label>

                <textarea
                    id="notes"
                    name="notes"
                    class="netasset-form-modal__textarea"
                    rows="3"
                    placeholder="Additional notes..."
                >{{ old('notes') }}</textarea>

            </div>

        </div>

    </div>

</x-modals.form>
@endcan



{{-- =========================================================
     VIEW IP POOL — MASTER VIEW MODAL
========================================================= --}}

<x-modals.view
    id="viewIpPoolModal"
    eyebrow="IP POOL"
    title="IP Pool"
    description="IP address pool details."
>

    {{-- =====================================================
         CORE INFORMATION
    ====================================================== --}}

    <section class="netasset-view-modal__section">

        <h3 class="netasset-view-modal__section-title">
            CORE INFORMATION
        </h3>

        <div class="netasset-view-modal__section-grid">

            {{-- Pool Name --}}
            <div class="netasset-view-modal__item">

                <span class="netasset-view-modal__item-label">
                    Pool Name
                </span>

                <strong
                    id="viewPoolName"
                    class="netasset-view-modal__item-value"
                >
                    —
                </strong>

            </div>


            {{-- CIDR --}}
            <div class="netasset-view-modal__item">

                <span class="netasset-view-modal__item-label">
                    CIDR / Network
                </span>

                <strong
                    id="viewCidr"
                    class="netasset-view-modal__item-value technical-text"
                >
                    —
                </strong>

            </div>


            {{-- Status --}}
            <div class="netasset-view-modal__item">

                <span class="netasset-view-modal__item-label">
                    Status
                </span>

                <span
                    id="viewStatus"
                    class="status-badge"
                >
                    —
                </span>

            </div>


            {{-- VLAN ID --}}
            <div class="netasset-view-modal__item">

                <span class="netasset-view-modal__item-label">
                    VLAN ID
                </span>

                <strong
                    id="viewVlan"
                    class="netasset-view-modal__item-value technical-text"
                >
                    —
                </strong>

            </div>

        </div>

    </section>


    {{-- =====================================================
         NETWORK INFORMATION
    ====================================================== --}}

    <section class="netasset-view-modal__section">

        <h3 class="netasset-view-modal__section-title">
            NETWORK INFORMATION
        </h3>

        <div class="netasset-view-modal__section-grid">

            {{-- Gateway --}}
            <div class="netasset-view-modal__item">

                <span class="netasset-view-modal__item-label">
                    Gateway
                </span>

                <strong
                    id="viewGateway"
                    class="netasset-view-modal__item-value technical-text"
                >
                    —
                </strong>

            </div>


            {{-- DNS Servers --}}
            <div class="netasset-view-modal__item">

                <span class="netasset-view-modal__item-label">
                    DNS Servers
                </span>

                <strong
                    id="viewDnsServers"
                    class="netasset-view-modal__item-value"
                >
                    —
                </strong>

            </div>

        </div>

    </section>


    {{-- =====================================================
         DESCRIPTION
    ====================================================== --}}

    <section class="netasset-view-modal__section">

        <h3 class="netasset-view-modal__section-title">
            DESCRIPTION
        </h3>

        <p
            id="viewDescription"
            class="netasset-view-modal__item-value netasset-view-modal__text"
        >
            —
        </p>

    </section>


    {{-- =====================================================
         NOTES
    ====================================================== --}}

    <section class="netasset-view-modal__section">

        <h3 class="netasset-view-modal__section-title">
            NOTES
        </h3>

        <p
            id="viewNotes"
            class="netasset-view-modal__item-value netasset-view-modal__text"
        >
            —
        </p>

    </section>

</x-modals.view>



{{-- =========================================================
     EDIT IP POOL — MASTER FORM MODAL
========================================================= --}}

@can('ip-pools.edit')
<x-modals.form
    id="editIpPoolModal"
    eyebrow="IP POOL"
    title="Edit IP Pool"
    description="Update IP address pool information."
    formId="editIpPoolForm"
    submitText="Update IP Pool"
>
    @csrf
    @method('PUT')


    {{-- =====================================================
         CORE INFORMATION
    ====================================================== --}}

    <div class="ip-pool-form-section">

        <div class="ip-pool-form-section-title">
            CORE INFORMATION
        </div>

        <div class="ip-pool-form-grid">

            {{-- Pool Name --}}
            <div class="netasset-form-modal__field">

                <label
                    for="edit_name"
                    class="netasset-form-modal__label"
                >
                    Pool Name
                </label>

                <input
                    type="text"
                    id="edit_name"
                    name="name"
                    class="netasset-form-modal__input"
                    required
                >

            </div>


            {{-- CIDR --}}
            <div class="netasset-form-modal__field">

                <label
                    for="edit_cidr"
                    class="netasset-form-modal__label"
                >
                    CIDR / Network
                </label>

                <input
                    type="text"
                    id="edit_cidr"
                    name="cidr"
                    class="netasset-form-modal__input"
                    placeholder="10.0.0.0/24"
                    required
                >

            </div>


            {{-- Description --}}
            <div class="netasset-form-modal__field ip-pool-field-full">

                <label
                    for="edit_description"
                    class="netasset-form-modal__label"
                >
                    Description
                </label>

                <textarea
                    id="edit_description"
                    name="description"
                    class="netasset-form-modal__textarea"
                    rows="3"
                ></textarea>

            </div>


            {{-- Status --}}
            <div class="netasset-form-modal__field">

                <label
                    for="edit_status"
                    class="netasset-form-modal__label"
                >
                    Status
                </label>

                <select
                    id="edit_status"
                    name="status"
                    class="netasset-form-modal__select"
                    required
                >
                    <option value="active">
                        Active
                    </option>

                    <option value="inactive">
                        Inactive
                    </option>

                    <option value="exhausted">
                        Exhausted
                    </option>
                </select>

            </div>

        </div>

    </div>


    {{-- =====================================================
         NETWORK INFORMATION
    ====================================================== --}}

    <div class="ip-pool-form-section">

        <div class="ip-pool-form-section-title">
            NETWORK INFORMATION
        </div>

        <div class="ip-pool-form-grid">

            {{-- Gateway --}}
            <div class="netasset-form-modal__field">

                <label
                    for="edit_gateway"
                    class="netasset-form-modal__label"
                >
                    Gateway
                </label>

                <input
                    type="text"
                    id="edit_gateway"
                    name="gateway"
                    class="netasset-form-modal__input"
                    placeholder="10.0.0.1"
                >

            </div>


            {{-- VLAN ID --}}
            <div class="netasset-form-modal__field">

                <label
                    for="edit_vlan_id"
                    class="netasset-form-modal__label"
                >
                    VLAN ID
                </label>

                <input
                    type="number"
                    id="edit_vlan_id"
                    name="vlan_id"
                    class="netasset-form-modal__input"
                    placeholder="100"
                    min="1"
                >

            </div>


            {{-- DNS Servers --}}
            <div class="netasset-form-modal__field ip-pool-field-full">

                <label
                    for="edit_dns_servers"
                    class="netasset-form-modal__label"
                >
                    DNS Servers
                </label>

                <textarea
                    id="edit_dns_servers"
                    name="dns_servers"
                    class="netasset-form-modal__textarea"
                    rows="2"
                    placeholder="8.8.8.8&#10;1.1.1.1"
                ></textarea>

            </div>

        </div>

    </div>


    {{-- =====================================================
         NOTES
    ====================================================== --}}

    <div class="ip-pool-form-section ip-pool-form-section--last">

        <div class="ip-pool-form-section-title">
            NOTES
        </div>

        <div class="ip-pool-form-grid">

            <div class="netasset-form-modal__field ip-pool-field-full">

                <label
                    for="edit_notes"
                    class="netasset-form-modal__label"
                >
                    Notes
                </label>

                <textarea
                    id="edit_notes"
                    name="notes"
                    class="netasset-form-modal__textarea"
                    rows="3"
                    placeholder="Additional notes..."
                ></textarea>

            </div>

        </div>

    </div>

</x-modals.form>
@endcan



{{-- =========================================================
     DELETE IP POOL — MASTER DELETE MODAL
========================================================= --}}

@can('ip-pools.delete')
<x-modals.delete
    id="deleteIpPoolModal"
    title="Delete IP Pool"
    description="This action cannot be undone."
    target="IP Pool"
    targetLabel="IP Pool"
    confirmText="Delete IP Pool"
    formId="confirmDeleteIpPoolForm"
    formMethod="DELETE"
/>
@endcan
    

    {{-- ============================================================
         VALIDATION ERRORS
    ============================================================= --}}

    @if ($errors->any())

        <dialog
            open
            class="ip-pool-error-modal"
        >

            <div class="ip-pool-error-content">

                <div class="ip-pool-error-header">

                    <h3>
                        Validation Error
                    </h3>

                    <button
                        type="button"
                        onclick="this.closest('dialog').close()"
                        class="modal-close-btn"
                    >
                        ×
                    </button>

                </div>

                <div class="ip-pool-error-list">

                    @foreach ($errors->all() as $error)
                        <div>
                            {{ $error }}
                        </div>
                    @endforeach

                </div>

            </div>

        </dialog>

    @endif

</div>

@endsection


@push('scripts')
    @vite('resources/js/ip-pools.js')
@endpush