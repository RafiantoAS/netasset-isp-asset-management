@extends('layouts.app')

@section('title', 'IP Addresses')

@push('styles')
    @vite('resources/css/ip-addresses.css')
@endpush

@section('breadcrumb')
    <span>Network Resources</span>
    <span class="breadcrumb-separator">/</span>
    <span>IP Addresses</span>
@endsection

@section('topbar_title')
    IP Addresses
@endsection

@section('topbar_subtitle')
    Manage IP addresses and their network assignments.
@endsection

@section('topbar_actions')
    <button
        type="button"
        class="topbar-action-primary"
        id="openAddIpAddressModal"
    >
        + Add IP Address
    </button>
@endsection
@section('content')

<div class="ip-addresses-page">

    {{-- ============================================================
         IP ADDRESS LIST CARD
    ============================================================= --}}

    <div class="ip-address-table-card">

        {{-- ========================================================
             TOOLBAR
        ========================================================= --}}

        <div class="ip-address-toolbar">

            <div class="search-wrapper">

                <input
                    type="search"
                    id="ipAddressSearch"
                    class="search-input"
                    placeholder="Search IP address, hostname..."
                    autocomplete="off"
                >

            </div>


            <select
                id="ipAddressStatusFilter"
                class="filter-select"
            >

                <option value="all">
                    All Status
                </option>

                <option value="available">
                    Available
                </option>

                <option value="assigned">
                    Assigned
                </option>

                <option value="reserved">
                    Reserved
                </option>

                <option value="disabled">
                    Disabled
                </option>

            </select>


            <select
                id="ipAddressPoolFilter"
                class="filter-select"
            >

                <option value="all">
                    All IP Pools
                </option>

                @foreach ($ipPools as $pool)

                    <option value="{{ $pool->id }}">
                        {{ $pool->name }}
                    </option>

                @endforeach

            </select>

        </div>


        {{-- ========================================================
             RESULT BAR
             Kept for existing JS
        ========================================================= --}}

        <div class="ip-address-result-bar">

            <span id="ipAddressResultCount">
                Showing {{ $ipAddresses->count() }} IP address(s)
            </span>

        </div>


        {{-- ========================================================
             STATISTICS
        ========================================================= --}}

        <div class="ip-address-stats">

            {{-- TOTAL --}}

            <div
                class="ip-address-stat-card active-card"
                data-status-filter="all"
                role="button"
                tabindex="0"
            >

                <div class="stat-label">
                    TOTAL IP ADDRESSES
                </div>

                <div class="stat-value">
                    {{ $totalIpAddresses }}
                </div>

            </div>


            {{-- AVAILABLE --}}

            <div
                class="ip-address-stat-card"
                data-status-filter="available"
                role="button"
                tabindex="0"
            >

                <div class="stat-label">
                    AVAILABLE
                </div>

                <div class="stat-value">
                    {{ $availableIpAddresses }}
                </div>

            </div>


            {{-- ASSIGNED --}}

            <div
                class="ip-address-stat-card"
                data-status-filter="assigned"
                role="button"
                tabindex="0"
            >

                <div class="stat-label">
                    ASSIGNED
                </div>

                <div class="stat-value">
                    {{ $assignedIpAddresses }}
                </div>

            </div>


            {{-- RESERVED --}}

            <div
                class="ip-address-stat-card"
                data-status-filter="reserved"
                role="button"
                tabindex="0"
            >

                <div class="stat-label">
                    RESERVED
                </div>

                <div class="stat-value">
                    {{ $reservedIpAddresses }}
                </div>

            </div>


            {{-- DISABLED --}}

            <div
                class="ip-address-stat-card"
                data-status-filter="disabled"
                role="button"
                tabindex="0"
            >

                <div class="stat-label">
                    DISABLED
                </div>

                <div class="stat-value">
                    {{ $disabledIpAddresses }}
                </div>

            </div>

        </div>


        {{-- ========================================================
             TABLE
        ========================================================= --}}

        <div class="table-wrapper">

            <table class="ip-address-table">

                <thead>

                    <tr>

                        <th>
                            IP ADDRESS
                        </th>

                        <th>
                            IP POOL
                        </th>

                        <th>
                            STATUS
                        </th>

                        <th>
                            HOSTNAME
                        </th>

                        <th>
                            ASSIGNED ASSET
                        </th>

                        <th>
                            ACTIONS
                        </th>

                    </tr>

                </thead>


                <tbody>

                    @forelse ($ipAddresses as $ipAddress)

                        <tr
                            class="ip-address-row"

                            data-search="{{ strtolower(
                                $ipAddress->address . ' ' .
                                ($ipAddress->hostname ?? '') . ' ' .
                                ($ipAddress->ipPool->name ?? '')
                            ) }}"

                            data-status="{{ $ipAddress->status }}"

                            data-pool="{{ $ipAddress->ip_pool_id ?? '' }}"
                        >

                            {{-- IP ADDRESS --}}

                            <td>

                                <span class="technical-text">
                                    {{ $ipAddress->address }}
                                </span>

                            </td>


                            {{-- IP POOL --}}

                            <td>

                                <span class="ip-pool-value">
                                    {{ $ipAddress->ipPool->name ?? '—' }}
                                </span>

                            </td>


                            {{-- STATUS --}}

                            <td>

                                <span
                                    class="status-badge status-{{ $ipAddress->status }}"
                                >
                                    {{ ucfirst($ipAddress->status) }}
                                </span>

                            </td>


                            {{-- HOSTNAME --}}

                            <td>

                                <span class="hostname-value">
                                    {{ $ipAddress->hostname ?? '—' }}
                                </span>

                            </td>


                            {{-- ASSIGNED ASSET --}}

                            <td>

                                <span class="assigned-asset-value">
                                    {{ $ipAddress->assigned_asset_id ?? '—' }}
                                </span>

                            </td>


                            {{-- ACTIONS --}}

                            <td>

                                <div class="ip-address-actions">

                                    <button
                                        type="button"
                                        class="action-btn action-view"
                                        data-ip-address-id="{{ $ipAddress->id }}"
                                        title="View IP Address"
                                    >
                                        View
                                    </button>


                                    <button
                                        type="button"
                                        class="action-btn action-edit"
                                        data-ip-address-id="{{ $ipAddress->id }}"
                                        title="Edit IP Address"
                                    >
                                        Edit
                                    </button>


                                    <form
                                        method="POST"
                                        action="{{ route('ip-addresses.destroy', $ipAddress) }}"
                                        class="delete-ip-address-form"
                                    >

                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="action-btn action-delete"
                                            title="Delete IP Address"
                                        >
                                            Delete
                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="6">

                                <div class="empty-state">

                                    No IP addresses found.

                                </div>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>


            {{-- ====================================================
                 TABLE FOOTER
            ===================================================== --}}

            <div class="table-footer">

                <span id="ipAddressFooterCount">
                    Showing {{ $ipAddresses->count() }} IP address(s)
                </span>

            </div>

        </div>

    </div>

</div>




    {{-- ============================================================
         ADD IP ADDRESS MODAL
    ============================================================= --}}

    <dialog
        id="addIpAddressModal"
        class="ip-address-modal"
    >

        <div class="ip-address-modal-content">

            <div class="ip-address-modal-header">

                <div>

                    <h2>
                        Add IP Address
                    </h2>

                    <p>
                        Create a new IP address resource.
                    </p>

                </div>


                <button
                    type="button"
                    id="closeAddIpAddressModal"
                    class="modal-close-btn"
                >
                    ×
                </button>

            </div>


            <form
                method="POST"
                action="{{ route('ip-addresses.store') }}"
                id="addIpAddressForm"
                class="ip-address-form"
            >

                @csrf


                <div class="form-section">

                    <div class="form-section-title">
                        CORE INFORMATION
                    </div>


                    <div class="form-grid">

                        <div class="form-group">

                            <label for="add_ip_pool_id">
                                IP Pool
                            </label>

                            <select
                                id="add_ip_pool_id"
                                name="ip_pool_id"
                            >

                                <option value="">
                                    No IP Pool
                                </option>

                                @foreach ($ipPools as $pool)

                                    <option value="{{ $pool->id }}">
                                        {{ $pool->name }}
                                    </option>

                                @endforeach

                            </select>

                        </div>


                        <div class="form-group">

                            <label for="add_address">
                                IP Address
                            </label>

                            <input
                                type="text"
                                id="add_address"
                                name="address"
                                placeholder="10.0.0.10"
                                required
                            >

                        </div>


                        <div class="form-group">

                            <label for="add_status">
                                Status
                            </label>

                            <select
                                id="add_status"
                                name="status"
                                required
                            >

                                <option value="available">
                                    Available
                                </option>

                                <option value="assigned">
                                    Assigned
                                </option>

                                <option value="reserved">
                                    Reserved
                                </option>

                                <option value="disabled">
                                    Disabled
                                </option>

                            </select>

                        </div>


                        <div class="form-group">

                            <label for="add_hostname">
                                Hostname
                            </label>

                            <input
                                type="text"
                                id="add_hostname"
                                name="hostname"
                                placeholder="router-jkt-01"
                            >

                        </div>


                        <div class="form-group form-group-full">

                            <label for="add_assigned_asset_id">
                                Assigned Asset ID
                            </label>

                            <input
                                type="number"
                                id="add_assigned_asset_id"
                                name="assigned_asset_id"
                                placeholder="Optional"
                            >

                        </div>

                    </div>

                </div>


                <div class="form-section">

                    <div class="form-section-title">
                        DESCRIPTION
                    </div>


                    <div class="form-grid">

                        <div class="form-group form-group-full">

                            <label for="add_description">
                                Description
                            </label>

                            <textarea
                                id="add_description"
                                name="description"
                                placeholder="Describe this IP address..."
                            ></textarea>

                        </div>

                    </div>

                </div>


                <div class="form-section">

                    <div class="form-section-title">
                        NOTES
                    </div>


                    <div class="form-grid">

                        <div class="form-group form-group-full">

                            <label for="add_notes">
                                Notes
                            </label>

                            <textarea
                                id="add_notes"
                                name="notes"
                                placeholder="Additional notes..."
                            ></textarea>

                        </div>

                    </div>

                </div>


                <div class="ip-address-modal-footer">

                    <button
                        type="button"
                        id="cancelAddIpAddress"
                        class="secondary-btn"
                    >
                        Cancel
                    </button>

                    <button
                        type="submit"
                        class="primary-btn"
                    >
                        Create IP Address
                    </button>

                </div>

            </form>

        </div>

    </dialog>

    {{-- ============================================================
     DELETE IP ADDRESS MODAL
============================================================= --}}

<dialog
    id="deleteIpAddressModal"
    class="ip-address-delete-modal"
>
    <div class="ip-address-delete-content">

        <div class="ip-address-delete-header">

            <div>
                <h2>Delete IP Address</h2>

                <p>
                    This action cannot be undone.
                </p>
            </div>

            <button
                type="button"
                id="closeDeleteIpAddressModal"
                class="modal-close-btn"
            >
                ×
            </button>

        </div>


        <div class="ip-address-delete-body">

            <p>
                Are you sure you want to delete
                <strong id="deleteIpAddressValue">this IP address</strong>?
            </p>

        </div>


        <div class="ip-address-delete-footer">

            <button
                type="button"
                id="cancelDeleteIpAddress"
                class="secondary-btn"
            >
                Cancel
            </button>

            <button
                type="button"
                id="confirmDeleteIpAddress"
                class="delete-confirm-btn"
            >
                Delete IP Address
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
            class="ip-address-error-modal"
        >

            <div class="ip-address-error-content">

                <div class="ip-address-error-header">

                    <h2>
                        Validation Error
                    </h2>

                    <button
                        type="button"
                        onclick="this.closest('dialog').close()"
                        class="modal-close-btn"
                    >
                        ×
                    </button>

                </div>


                <div class="ip-address-error-list">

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
    @vite('resources/js/ip-addresses.js')
@endpush


