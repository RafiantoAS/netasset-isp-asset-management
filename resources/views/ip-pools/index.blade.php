@extends('layouts.app')

@section('title', 'IP Addresses')

@push('styles')
    @vite('resources/css/ip-pools.css')
@endpush

@section('breadcrumb')
    <span>Network Resources</span>
    <span class="breadcrumb-separator">/</span>
    <span>   IP Pools</span>
@endsection

@section('topbar_title')
    IP Pools
@endsection

@section('topbar_subtitle')
    Manage IP pools and their network ranges.
@endsection

@section('topbar_actions')
    <button
        type="button"
        class="topbar-action-primary"
        id="openAddIpPoolModal"
    >
        + Add IP Pool
    </button>
@endsection

@section('content')

<div class="ip-pools-page">

    {{-- ============================================================
         PAGE HEADER
    ============================================================= --}}

   

    {{-- ============================================================
         STAT CARDS
    ============================================================= --}}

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
                    <option value="all">
                        All Status
                    </option>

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


    {{-- STATISTICS --}}
    <div class="ip-pool-stats">

        {{-- TOTAL --}}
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


        {{-- ACTIVE --}}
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


        {{-- INACTIVE --}}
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


        {{-- EXHAUSTED --}}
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

        {{-- TABLE --}}
        <div class="table-wrapper">

            <table class="data-table">

                <thead>

                    <tr>

                        <th>
                            NAME
                        </th>

                        <th>
                            CIDR
                        </th>

                        <th>
                            GATEWAY
                        </th>

                        <th>
                            VLAN
                        </th>

                        <th>
                            STATUS
                        </th>

                        <th>
                            ACTIONS
                        </th>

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

                                    <button
                                        type="button"
                                        class="action-btn action-view"
                                        data-ip-pool-id="{{ $ipPool->id }}"
                                        title="View"
                                    >
                                        View
                                    </button>


                                    <button
    type="button"
    class="action-btn action-edit"
    data-ip-pool-id="{{ $ipPool->id }}"
    data-update-url="{{ route('ip-pools.update', $ipPool) }}"
    title="Edit"
>
    Edit
</button>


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


    {{-- ============================================================
         ADD IP POOL MODAL
    ============================================================= --}}

    <dialog
        id="addIpPoolModal"
        class="ip-pool-modal"
    >

        <div class="ip-pool-modal-content">

            <div class="ip-pool-modal-header">

                <div>

                    <h2>
                        Add IP Pool
                    </h2>

                    <p>
                        Create a new IP address pool.
                    </p>

                </div>

                <button
                    type="button"
                    id="closeAddIpPoolModal"
                    class="modal-close-btn"
                >
                    ×
                </button>

            </div>


            <form
                method="POST"
                action="{{ route('ip-pools.store') }}"
                class="ip-pool-form"
            >

                @csrf


                <div class="form-section">

                    <div class="form-section-title">
                        CORE INFORMATION
                    </div>


                    <div class="form-grid">

                        <div class="form-group">

                            <label for="name">
                                Pool Name
                            </label>

                            <input
                                type="text"
                                id="name"
                                name="name"
                                value="{{ old('name') }}"
                                required
                            >

                        </div>


                        <div class="form-group">

                            <label for="cidr">
                                CIDR / Network
                            </label>

                            <input
                                type="text"
                                id="cidr"
                                name="cidr"
                                value="{{ old('cidr') }}"
                                placeholder="10.0.0.0/24"
                                required
                            >

                        </div>


                        <div class="form-group form-group-full">

                            <label for="description">
                                Description
                            </label>

                            <textarea
                                id="description"
                                name="description"
                                rows="3"
                            >{{ old('description') }}</textarea>

                        </div>


                        <div class="form-group">

                            <label for="status">
                                Status
                            </label>

                            <select
                                id="status"
                                name="status"
                                required
                            >

                                <option
                                    value="active"
                                    @selected(old('status', 'active') === 'active')
                                >
                                    Active
                                </option>

                                <option
                                    value="inactive"
                                    @selected(old('status') === 'inactive')
                                >
                                    Inactive
                                </option>

                                <option
                                    value="exhausted"
                                    @selected(old('status') === 'exhausted')
                                >
                                    Exhausted
                                </option>

                            </select>

                        </div>

                    </div>

                </div>


                <div class="form-section">

                    <div class="form-section-title">
                        NETWORK INFORMATION
                    </div>


                    <div class="form-grid">

                        <div class="form-group">

                            <label for="gateway">
                                Gateway
                            </label>

                            <input
                                type="text"
                                id="gateway"
                                name="gateway"
                                value="{{ old('gateway') }}"
                                placeholder="10.0.0.1"
                            >

                        </div>


                        <div class="form-group">

                            <label for="vlan_id">
                                VLAN ID
                            </label>

                            <input
                                type="number"
                                id="vlan_id"
                                name="vlan_id"
                                value="{{ old('vlan_id') }}"
                                min="1"
                            >

                        </div>


                        <div class="form-group form-group-full">

                            <label for="dns_servers">
                                DNS Servers
                            </label>

                            <textarea
                                id="dns_servers"
                                name="dns_servers"
                                rows="2"
                                placeholder="8.8.8.8&#10;1.1.1.1"
                            >{{ old('dns_servers') }}</textarea>

                        </div>

                    </div>

                </div>


                <div class="form-section">

                    <div class="form-section-title">
                        NOTES
                    </div>


                    <div class="form-group">

                        <label for="notes">
                            Notes
                        </label>

                        <textarea
                            id="notes"
                            name="notes"
                            rows="3"
                        >{{ old('notes') }}</textarea>

                    </div>

                </div>


                <div class="ip-pool-modal-footer">

                    <button
                        type="button"
                        id="cancelAddIpPool"
                        class="secondary-btn"
                    >
                        Cancel
                    </button>

                    <button
                        type="submit"
                        class="primary-btn"
                    >
                        Create IP Pool
                    </button>

                </div>

            </form>

        </div>

    </dialog>

    {{-- ============================================================
     VIEW IP POOL MODAL
============================================================= --}}

<dialog
    id="viewIpPoolModal"
    class="ip-pool-modal"
>

    <div class="ip-pool-modal-content">

        {{-- HEADER --}}
        <div class="ip-pool-modal-header">

            <div>
                <h2 id="viewIpPoolName">
                    IP Pool
                </h2>

                <p id="viewIpPoolSubtitle">
                    IP address pool details.
                </p>
            </div>

            <button
                type="button"
                id="closeViewIpPoolModal"
                class="modal-close-btn"
            >
                ×
            </button>

        </div>


        {{-- CONTENT --}}
        <div class="ip-pool-view-content">

            {{-- CORE INFORMATION --}}
            <div class="form-section">

                <div class="form-section-title">
                    CORE INFORMATION
                </div>

                <div class="view-grid">

                    <div class="view-item">
                        <span class="view-label">
                            Pool Name
                        </span>

                        <strong
                            id="viewPoolName"
                            class="view-value"
                        >
                            -
                        </strong>
                    </div>


                    <div class="view-item">
                        <span class="view-label">
                            CIDR / Network
                        </span>

                        <strong
                            id="viewCidr"
                            class="view-value technical-text"
                        >
                            -
                        </strong>
                    </div>


                    <div class="view-item view-item-full">
                        <span class="view-label">
                            Description
                        </span>

                        <div
                            id="viewDescription"
                            class="view-value"
                        >
                            -
                        </div>
                    </div>


                    <div class="view-item">
                        <span class="view-label">
                            Status
                        </span>

                        <span
                            id="viewStatus"
                            class="status-badge"
                        >
                            -
                        </span>
                    </div>

                </div>

            </div>


            {{-- NETWORK INFORMATION --}}
            <div class="form-section">

                <div class="form-section-title">
                    NETWORK INFORMATION
                </div>

                <div class="view-grid">

                    <div class="view-item">
                        <span class="view-label">
                            Gateway
                        </span>

                        <strong
                            id="viewGateway"
                            class="view-value technical-text"
                        >
                            -
                        </strong>
                    </div>


                    <div class="view-item">
                        <span class="view-label">
                            VLAN ID
                        </span>

                        <strong
                            id="viewVlan"
                            class="view-value technical-text"
                        >
                            -
                        </strong>
                    </div>


                    <div class="view-item view-item-full">
                        <span class="view-label">
                            DNS Servers
                        </span>

                        <div
                            id="viewDnsServers"
                            class="view-value"
                        >
                            -
                        </div>
                    </div>

                </div>

            </div>


            {{-- NOTES --}}
            <div class="form-section">

                <div class="form-section-title">
                    NOTES
                </div>

                <div class="view-item view-item-full">

                    <span class="view-label">
                        Notes
                    </span>

                    <div
                        id="viewNotes"
                        class="view-value"
                    >
                        -
                    </div>

                </div>

            </div>

        </div>


        {{-- FOOTER --}}
        <div class="ip-pool-modal-footer">

            <button
                type="button"
                id="closeViewIpPool"
                class="secondary-btn"
            >
                Close
            </button>

        </div>

    </div>

</dialog>

{{-- ============================================================
     EDIT IP POOL MODAL
============================================================= --}}

<dialog
    id="editIpPoolModal"
    class="ip-pool-modal"
>

    <div class="ip-pool-modal-content">

        {{-- HEADER --}}
        <div class="ip-pool-modal-header">

            <div>
                <h2>
                    Edit IP Pool
                </h2>

                <p>
                    Update IP address pool information.
                </p>
            </div>

            <button
                type="button"
                id="closeEditIpPoolModal"
                class="modal-close-btn"
            >
                ×
            </button>

        </div>


        {{-- FORM --}}
        <form
            method="POST"
            id="editIpPoolForm"
            class="ip-pool-form"
        >

            @csrf
            @method('PUT')


            {{-- CORE INFORMATION --}}
            <div class="form-section">

                <div class="form-section-title">
                    CORE INFORMATION
                </div>


                <div class="form-grid">

                    <div class="form-group">

                        <label for="edit_name">
                            Pool Name
                        </label>

                        <input
                            type="text"
                            id="edit_name"
                            name="name"
                            required
                        >

                    </div>


                    <div class="form-group">

                        <label for="edit_cidr">
                            CIDR / Network
                        </label>

                        <input
                            type="text"
                            id="edit_cidr"
                            name="cidr"
                            placeholder="10.0.0.0/24"
                            required
                        >

                    </div>


                    <div class="form-group form-group-full">

                        <label for="edit_description">
                            Description
                        </label>

                        <textarea
                            id="edit_description"
                            name="description"
                            rows="3"
                        ></textarea>

                    </div>


                    <div class="form-group">

                        <label for="edit_status">
                            Status
                        </label>

                        <select
                            id="edit_status"
                            name="status"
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


            {{-- NETWORK INFORMATION --}}
            <div class="form-section">

                <div class="form-section-title">
                    NETWORK INFORMATION
                </div>


                <div class="form-grid">

                    <div class="form-group">

                        <label for="edit_gateway">
                            Gateway
                        </label>

                        <input
                            type="text"
                            id="edit_gateway"
                            name="gateway"
                            placeholder="10.0.0.1"
                        >

                    </div>


                    <div class="form-group">

                        <label for="edit_vlan_id">
                            VLAN ID
                        </label>

                        <input
                            type="number"
                            id="edit_vlan_id"
                            name="vlan_id"
                            min="1"
                        >

                    </div>


                    <div class="form-group form-group-full">

                        <label for="edit_dns_servers">
                            DNS Servers
                        </label>

                        <textarea
                            id="edit_dns_servers"
                            name="dns_servers"
                            rows="2"
                            placeholder="8.8.8.8&#10;1.1.1.1"
                        ></textarea>

                    </div>

                </div>

            </div>


            {{-- NOTES --}}
            <div class="form-section">

                <div class="form-section-title">
                    NOTES
                </div>


                <div class="form-group">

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


            {{-- FOOTER --}}
            <div class="ip-pool-modal-footer">

                <button
                    type="button"
                    id="cancelEditIpPool"
                    class="secondary-btn"
                >
                    Cancel
                </button>

                <button
                    type="submit"
                    class="primary-btn"
                >
                    Update IP Pool
                </button>

            </div>

        </form>

    </div>

</dialog>

{{-- ============================================================
     DELETE IP POOL MODAL
============================================================= --}}

<dialog
    id="deleteIpPoolModal"
    class="ip-pool-delete-modal"
>

    <div class="ip-pool-delete-modal-content">

        {{-- HEADER --}}
        <div class="ip-pool-delete-modal-header">

            <div>

                <h2>
                    Delete IP Pool
                </h2>

                <p>
                    Confirm that you want to delete this IP pool.
                </p>

            </div>

            <button
                type="button"
                id="closeDeleteIpPoolModal"
                class="delete-modal-close-btn"
            >
                ×
            </button>

        </div>


        {{-- BODY --}}
        <div class="ip-pool-delete-modal-body">

            <div class="delete-warning-box">

                <div class="delete-warning-title">
                    Delete Confirmation
                </div>

                <div class="delete-warning-text">
                    You are about to permanently delete:
                </div>

                <div
                    id="deleteIpPoolName"
                    class="delete-ip-pool-name"
                >
                    -
                </div>

                <div class="delete-warning-description">
                    This action cannot be undone. Please make sure this
                    IP pool is no longer required before continuing.
                </div>

            </div>


            {{-- DELETE FORM --}}
            <form
                method="POST"
                id="confirmDeleteIpPoolForm"
                class="delete-confirm-form"
            >

                @csrf
                @method('DELETE')

                <div class="delete-confirm-note">

                    <strong>Warning:</strong>

                    Deleting this IP pool may affect related IP
                    address resources and assignments.

                </div>

            </form>

        </div>


        {{-- FOOTER --}}
        <div class="ip-pool-delete-modal-footer">

            <button
                type="button"
                id="cancelDeleteIpPool"
                class="delete-secondary-btn"
            >
                Cancel
            </button>

            <button
                type="submit"
                form="confirmDeleteIpPoolForm"
                class="delete-confirm-btn"
            >
                Delete IP Pool
            </button>

        </div>

    </div>

</dialog>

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


@push('styles')
    @vite('resources/css/ip-pools.css')
@endpush


@push('scripts')
    @vite('resources/js/ip-pools.js')
@endpush
