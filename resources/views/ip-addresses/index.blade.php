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
    @if(session('netasset_demo', false) || auth()->user()?->can('ip-addresses.create'))
    <button
        type="button"
        class="topbar-action-primary"
        id="openAddIpAddressModal"
    >
        + Add IP Address
    </button>
    @endif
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


                                    @if(session('netasset_demo', false) || auth()->user()?->can('ip-addresses.edit'))
                                    <button
                                        type="button"
                                        class="action-btn action-edit"
                                        data-ip-address-id="{{ $ipAddress->id }}"
                                        title="Edit IP Address"
                                    >
                                        Edit
                                    </button>
                                    @endif


                                    @if(session('netasset_demo', false) || auth()->user()?->can('ip-addresses.delete'))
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
                                    @endif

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

    {{-- ============================================================
     ADD / EDIT IP ADDRESS MODAL — MASTER FORM
============================================================= --}}

{{-- ============================================================
     ADD / EDIT IP ADDRESS MODAL — MASTER FORM
============================================================= --}}

@if(session('netasset_demo', false) || auth()->user()?->can('ip-addresses.create') || auth()->user()?->can('ip-addresses.edit'))
<x-modals.form
    id="ipAddressModal"
    eyebrow="IP ADDRESS"
    title="Add IP Address"
    description="Create a new IP address resource."
    formId="ipAddressForm"
    submitText="Create IP Address"
>

    @csrf

    {{-- ========================================================
         CORE INFORMATION
    ========================================================= --}}

    <div class="ip-address-form-section">

        <div class="ip-address-form-section-title">
            CORE INFORMATION
        </div>

        <div class="netasset-form-modal__grid">

            {{-- IP POOL --}}
            <div class="netasset-form-modal__field">

                <label
                    for="ip_pool_id"
                    class="netasset-form-modal__label"
                >
                    IP Pool
                </label>

                <select
                    id="ip_pool_id"
                    name="ip_pool_id"
                    class="netasset-form-modal__select"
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


            {{-- IP ADDRESS --}}
            <div class="netasset-form-modal__field">

                <label
                    for="address"
                    class="netasset-form-modal__label"
                >
                    IP Address <span>*</span>
                </label>

                <input
                    type="text"
                    id="address"
                    name="address"
                    class="netasset-form-modal__input"
                    placeholder="10.0.0.10"
                    required
                >

            </div>


            {{-- STATUS --}}
            <div class="netasset-form-modal__field">

                <label
                    for="status"
                    class="netasset-form-modal__label"
                >
                    Status <span>*</span>
                </label>

                <select
                    id="status"
                    name="status"
                    class="netasset-form-modal__select"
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


            {{-- HOSTNAME --}}
            <div class="netasset-form-modal__field">

                <label
                    for="hostname"
                    class="netasset-form-modal__label"
                >
                    Hostname
                </label>

                <input
                    type="text"
                    id="hostname"
                    name="hostname"
                    class="netasset-form-modal__input"
                    placeholder="router-jkt-01"
                >

            </div>


            {{-- ASSIGNED ASSET ID --}}
            <div class="netasset-form-modal__field netasset-form-modal__field--full">

                <label
                    for="assigned_asset_id"
                    class="netasset-form-modal__label"
                >
                    Assigned Asset ID
                </label>

                <input
                    type="number"
                    id="assigned_asset_id"
                    name="assigned_asset_id"
                    class="netasset-form-modal__input"
                    placeholder="Optional"
                >

            </div>

        </div>

    </div>


    {{-- ========================================================
         DESCRIPTION
    ========================================================= --}}

    <div class="ip-address-form-section">

        <div class="ip-address-form-section-title">
            DESCRIPTION
        </div>

        <div class="netasset-form-modal__grid">

            <div class="netasset-form-modal__field netasset-form-modal__field--full">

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
                    placeholder="Describe this IP address..."
                ></textarea>

            </div>

        </div>

    </div>


    {{-- ========================================================
         NOTES
    ========================================================= --}}

    <div class="ip-address-form-section">

        <div class="ip-address-form-section-title">
            NOTES
        </div>

        <div class="netasset-form-modal__grid">

            <div class="netasset-form-modal__field netasset-form-modal__field--full">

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
                    placeholder="Additional notes..."
                ></textarea>

            </div>

        </div>

    </div>

</x-modals.form>
@endif

{{-- ============================================================
     VIEW IP ADDRESS MODAL — MASTER VIEW
============================================================= --}}

<x-modals.view
    id="viewIpAddressModal"
    eyebrow="IP ADDRESS"
    title="IP Address"
    description="IP address resource details."
>

    <section class="netasset-view-modal__section">

        <h3 class="netasset-view-modal__section-title">
            Core Information
        </h3>

        <div class="netasset-view-modal__section-grid">

            <div class="netasset-view-modal__item">
                <span class="netasset-view-modal__item-label">
                    IP Address
                </span>

                <strong
                    id="viewIpAddress"
                    class="netasset-view-modal__item-value"
                >—</strong>
            </div>


            <div class="netasset-view-modal__item">
                <span class="netasset-view-modal__item-label">
                    IP Pool
                </span>

                <strong
                    id="viewIpPool"
                    class="netasset-view-modal__item-value"
                >—</strong>
            </div>


            <div class="netasset-view-modal__item">
                <span class="netasset-view-modal__item-label">
                    Status
                </span>

                <strong
                    id="viewIpStatus"
                    class="netasset-view-modal__item-value"
                >—</strong>
            </div>


            <div class="netasset-view-modal__item">
                <span class="netasset-view-modal__item-label">
                    Hostname
                </span>

                <strong
                    id="viewIpHostname"
                    class="netasset-view-modal__item-value"
                >—</strong>
            </div>


            <div class="netasset-view-modal__item">
                <span class="netasset-view-modal__item-label">
                    Assigned Asset ID
                </span>

                <strong
                    id="viewIpAssignedAsset"
                    class="netasset-view-modal__item-value"
                >—</strong>
            </div>

        </div>

    </section>


    <section class="netasset-view-modal__section">

        <h3 class="netasset-view-modal__section-title">
            Description
        </h3>

        <p
            id="viewIpDescription"
            class="netasset-view-modal__item-value"
        >—</p>

    </section>


    <section class="netasset-view-modal__section">

        <h3 class="netasset-view-modal__section-title">
            Notes
        </h3>

        <p
            id="viewIpNotes"
            class="netasset-view-modal__item-value"
        >—</p>

    </section>

</x-modals.view>

    {{-- ============================================================
     DELETE IP ADDRESS MODAL
============================================================= --}}

{{-- ============================================================
     DELETE IP ADDRESS MODAL — MASTER DELETE
============================================================= --}}

@if(session('netasset_demo', false) || auth()->user()?->can('ip-addresses.delete'))
<x-modals.delete
    id="ipAddressDeleteModal"
    title="Delete IP Address"
    description="This action cannot be undone."
    target="—"
    targetLabel="IP ADDRESS"
    confirmText="Delete IP Address"
    formId="ipAddressDeleteForm"
    formMethod="DELETE"
/>
@endif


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


