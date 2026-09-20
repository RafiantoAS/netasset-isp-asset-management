@extends('layouts.app')

@section('title', 'VPNs')

@push('styles')
    @vite('resources/css/vpns.css')
@endpush

@section('breadcrumb')
    <span>Virtual Resources</span>
    <span class="breadcrumb-separator">/</span>
    <span>VPNs</span>
@endsection

@section('topbar_title')
    VPNs
@endsection

@section('topbar_subtitle')
    Manage virtual private network configurations and resources.
@endsection

@section('topbar_actions')
    <button
        type="button"
        class="topbar-action-primary"
        id="openAddVpnModal"
    >
        + Add VPN
    </button>
@endsection

@section('content')

<div class="vpns-page">

    {{-- =========================================================
         SUCCESS MESSAGE
    ========================================================== --}}

    @if(session('success'))
        <div class="success-message" id="successMessage">
            {{ session('success') }}
        </div>

        <script>
            setTimeout(() => {
                const message = document.getElementById('successMessage');

                if (message) {
                    message.style.transition = 'opacity 0.4s ease';
                    message.style.opacity = '0';

                    setTimeout(() => {
                        message.remove();
                    }, 400);
                }
            }, 2500);
        </script>
    @endif


    {{-- =========================================================
         VALIDATION ERROR SUMMARY
    ========================================================== --}}

    @if($errors->any())
        <div class="form-error-summary">

            <strong>Please correct the following errors:</strong>

            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

        </div>
    @endif


    {{-- =========================================================
         MAIN VPN CARD
         Same structural pattern as VM page
         TOOLBAR → STATS → TABLE → FOOTER
    ========================================================== --}}

    <div class="vpn-main-card">


        {{-- =====================================================
             TOOLBAR
        ====================================================== --}}

        <div class="vpn-toolbar">

            <input
                type="text"
                id="vpnSearch"
                class="search-input"
                placeholder="Search VPNs..."
                autocomplete="off"
            >

            <select
                id="vpnStatusFilter"
                class="filter-select"
            >

                <option value="">
                    All Status
                </option>

                <option value="active">
                    Active
                </option>

                <option value="inactive">
                    Inactive
                </option>

                <option value="disabled">
                    Disabled
                </option>

            </select>

        </div>


        {{-- =====================================================
             STAT CARDS
        ====================================================== --}}

        <div class="vpn-stats">

            {{-- TOTAL --}}

            <div
                class="stat-card"
                data-status=""
                role="button"
                tabindex="0"
            >

                <div class="stat-label">
                    TOTAL VPNs
                </div>

                <div class="stat-value">
                    {{ $totalVpns }}
                </div>

            </div>


            {{-- ACTIVE --}}

            <div
                class="stat-card"
                data-status="active"
                role="button"
                tabindex="0"
            >

                <div class="stat-label">
                    ACTIVE VPNs
                </div>

                <div class="stat-value">
                    {{ $activeVpns }}
                </div>

            </div>


            {{-- INACTIVE --}}

            <div
                class="stat-card"
                data-status="inactive"
                role="button"
                tabindex="0"
            >

                <div class="stat-label">
                    INACTIVE VPNs
                </div>

                <div class="stat-value">
                    {{ $inactiveVpns }}
                </div>

            </div>


            {{-- DISABLED --}}

            <div
                class="stat-card"
                data-status="disabled"
                role="button"
                tabindex="0"
            >

                <div class="stat-label">
                    DISABLED VPNs
                </div>

                <div class="stat-value">
                    {{ $disabledVpns }}
                </div>

            </div>

        </div>


        {{-- =====================================================
             TABLE
        ====================================================== --}}

        <div class="vpn-table-wrapper">

            <table class="vpn-table">

                <thead>

                    <tr>
                        <th>NAME</th>
                        <th>TYPE</th>
                        <th>ENDPOINT</th>
                        <th>PEER</th>
                        <th>STATUS</th>
                        <th>ACTIONS</th>
                    </tr>

                </thead>


                <tbody id="vpnTableBody">

                    @forelse($vpns as $vpn)

                        <tr
                            data-status="{{ $vpn->status }}"
                            data-search="{{ strtolower(
                                $vpn->name . ' ' .
                                ($vpn->vpn_type ?? '') . ' ' .
                                ($vpn->endpoint ?? '') . ' ' .
                                ($vpn->peer ?? '') . ' ' .
                                ($vpn->status ?? '')
                            ) }}"
                        >

                            {{-- =================================================
                                 NAME
                            ================================================== --}}

                            <td>

                                <div class="vpn-name">
                                    {{ $vpn->name }}
                                </div>

                                @if($vpn->description)

                                    <div class="vpn-description">
                                        {{ $vpn->description }}
                                    </div>

                                @endif

                            </td>


                            {{-- =================================================
                                 TYPE
                            ================================================== --}}

                            <td>

                                <span class="technical-value">
                                    {{ $vpn->vpn_type ?? '-' }}
                                </span>

                            </td>


                            {{-- =================================================
                                 ENDPOINT
                            ================================================== --}}

                            <td>

                                <span class="technical-value">
                                    {{ $vpn->endpoint ?? '-' }}
                                </span>

                            </td>


                            {{-- =================================================
                                 PEER
                            ================================================== --}}

                            <td>

                                <span class="technical-value">
                                    {{ $vpn->peer ?? '-' }}
                                </span>

                            </td>


                            {{-- =================================================
                                 STATUS
                            ================================================== --}}

                            <td>

                                <span
                                    class="status-badge status-{{ $vpn->status }}"
                                >
                                    {{ strtoupper($vpn->status) }}
                                </span>

                            </td>


                            {{-- =================================================
                                 ACTIONS
                            ================================================== --}}

                            <td>

                                <div class="action-buttons">


                                    {{-- VIEW --}}

                                    <button
                                        type="button"
                                        class="action-btn"
                                        data-action="view"

                                        data-id="{{ $vpn->id }}"

                                        data-name="{{ $vpn->name }}"

                                        data-vpn-type="{{ $vpn->vpn_type }}"

                                        data-endpoint="{{ $vpn->endpoint }}"

                                        data-peer="{{ $vpn->peer }}"

                                        data-status="{{ $vpn->status }}"

                                        data-description="{{ $vpn->description }}"

                                        data-notes="{{ $vpn->notes }}"
                                    >
                                        View
                                    </button>


                                    {{-- EDIT --}}

                                    <button
                                        type="button"
                                        class="action-btn action-edit"
                                        data-action="edit"

                                        data-id="{{ $vpn->id }}"

                                        data-update-url="{{ route('vpns.update', $vpn) }}"

                                        data-name="{{ $vpn->name }}"

                                        data-vpn-type="{{ $vpn->vpn_type }}"

                                        data-endpoint="{{ $vpn->endpoint }}"

                                        data-peer="{{ $vpn->peer }}"

                                        data-status="{{ $vpn->status }}"

                                        data-description="{{ $vpn->description }}"

                                        data-notes="{{ $vpn->notes }}"
                                    >
                                        Edit
                                    </button>


                                    {{-- DELETE --}}

                                    <form
    action="{{ route('vpns.destroy', $vpn) }}"
    method="POST"
    class="delete-vpn-form"
>

    @csrf

    @method('DELETE')

    <button
        type="submit"
        class="action-btn action-delete"
        data-name="{{ $vpn->name }}"
    >
        Delete
    </button>

</form>

                                </div>

                            </td>

                        </tr>


                    @empty

                        <tr id="emptyVpnRow">

                            <td
                                colspan="6"
                                class="empty-state"
                            >
                                No VPNs found.
                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- =====================================================
             TABLE FOOTER
        ====================================================== --}}

        <div class="vpn-table-footer">

            <span id="vpnResultCount">
                Showing {{ $vpns->count() }} VPN(s)
            </span>

        </div>

    </div>

</div>



{{-- =============================================================
     ADD VPN MODAL
============================================================= --}}

<dialog
    id="addVpnModal"
    class="vpn-modal"
>

    <div class="vpn-modal-header">

        <div>

            <div class="breadcrumb">
                Virtual Resources / VPNs
            </div>

            <h2>
                Add Virtual Private Network
            </h2>

            <p>
                Create a new VPN configuration and resource allocation.
            </p>

        </div>


        <button
            type="button"
            class="modal-close"
            data-close-modal="addVpnModal"
        >
            ×
        </button>

    </div>


    <form
        action="{{ route('vpns.store') }}"
        method="POST"
        id="addVpnForm"
    >

        @csrf


        {{-- =====================================================
             CORE INFORMATION
        ====================================================== --}}

        <div class="form-section">

            <div class="form-section-title">
                CORE INFORMATION
            </div>


            <div class="form-grid">


                {{-- VPN NAME --}}

                <div class="form-group">

                    <label for="add_name">
                        VPN Name
                    </label>

                    <input
                        type="text"
                        id="add_name"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="e.g. VPN-JAKARTA-01"
                        required
                    >

                </div>


                {{-- VPN TYPE --}}

                <div class="form-group">

                    <label for="add_vpn_type">
                        VPN Type
                    </label>

                    <input
                        type="text"
                        id="add_vpn_type"
                        name="vpn_type"
                        value="{{ old('vpn_type') }}"
                        placeholder="e.g. IPsec"
                    >

                </div>


                {{-- ENDPOINT --}}

                <div class="form-group">

                    <label for="add_endpoint">
                        Endpoint
                    </label>

                    <input
                        type="text"
                        id="add_endpoint"
                        name="endpoint"
                        value="{{ old('endpoint') }}"
                        placeholder="e.g. 203.0.113.10"
                    >

                </div>


                {{-- PEER --}}

                <div class="form-group">

                    <label for="add_peer">
                        Peer
                    </label>

                    <input
                        type="text"
                        id="add_peer"
                        name="peer"
                        value="{{ old('peer') }}"
                        placeholder="e.g. 198.51.100.10"
                    >

                </div>


                {{-- STATUS --}}

                <div class="form-group">

                    <label for="add_status">
                        Status
                    </label>

                    <select
                        id="add_status"
                        name="status"
                        required
                    >

                        <option
                            value="active"
                            {{ old('status', 'active') === 'active' ? 'selected' : '' }}
                        >
                            Active
                        </option>

                        <option
                            value="inactive"
                            {{ old('status') === 'inactive' ? 'selected' : '' }}
                        >
                            Inactive
                        </option>

                        <option
                            value="disabled"
                            {{ old('status') === 'disabled' ? 'selected' : '' }}
                        >
                            Disabled
                        </option>

                    </select>

                </div>

            </div>

        </div>


        {{-- =====================================================
             DESCRIPTION
        ====================================================== --}}

        <div class="form-section">

            <div class="form-section-title">
                DESCRIPTION
            </div>


            <div class="form-group">

                <label for="add_description">
                    Description
                </label>

                <textarea
                    id="add_description"
                    name="description"
                    rows="4"
                    placeholder="Describe this VPN..."
                >{{ old('description') }}</textarea>

            </div>

        </div>


        {{-- =====================================================
             NOTES
        ====================================================== --}}

        <div class="form-section">

            <div class="form-section-title">
                NOTES
            </div>


            <div class="form-group">

                <label for="add_notes">
                    Notes
                </label>

                <textarea
                    id="add_notes"
                    name="notes"
                    rows="4"
                    placeholder="Additional notes..."
                >{{ old('notes') }}</textarea>

            </div>

        </div>


        {{-- =====================================================
             FOOTER
        ====================================================== --}}

        <div class="form-footer">

            <button
                type="button"
                class="action-btn"
                data-close-modal="addVpnModal"
            >
                Cancel
            </button>

            <button
                type="submit"
                class="primary-btn"
            >
                Create VPN
            </button>

        </div>

    </form>

</dialog>



{{-- =============================================================
     VIEW VPN MODAL
============================================================= --}}

<dialog
    id="viewVpnModal"
    class="vpn-modal"
>

    {{-- MODAL HEADER --}}
    <div class="vpn-modal-header">

        <div>

            <div class="breadcrumb">
                Virtual Resources / VPNs / View
            </div>

            <h2>
                Virtual Private Network Details
            </h2>

            <p>
                VPN configuration and resource details.
            </p>

        </div>

        <button
            type="button"
            class="modal-close"
            data-close-modal="viewVpnModal"
        >
            ×
        </button>

    </div>


    {{-- MODAL BODY --}}
    <div class="vpn-modal-body">


        {{-- CORE INFORMATION --}}

        <div class="detail-section">

            <div class="detail-section-title">
                CORE INFORMATION
            </div>

            <div class="detail-grid">

                <div class="detail-item">

                    <div class="detail-label">
                        VPN Name
                    </div>

                    <div
                        class="detail-value"
                        id="view_vpn_name"
                    >
                        -
                    </div>

                </div>


                <div class="detail-item">

                    <div class="detail-label">
                        VPN Type
                    </div>

                    <div
                        class="detail-value technical-value"
                        id="view_vpn_type"
                    >
                        -
                    </div>

                </div>


                <div class="detail-item">

                    <div class="detail-label">
                        Status
                    </div>

                    <div
                        class="detail-value"
                        id="view_vpn_status"
                    >
                        -
                    </div>

                </div>


                <div class="detail-item">

                    <div class="detail-label">
                        Asset
                    </div>

                    <div
                        class="detail-value technical-value"
                        id="view_vpn_asset"
                    >
                        -
                    </div>

                </div>

            </div>

        </div>


        {{-- NETWORK INFORMATION --}}

        <div class="detail-section">

            <div class="detail-section-title">
                NETWORK INFORMATION
            </div>

            <div class="detail-grid">

                <div class="detail-item">

                    <div class="detail-label">
                        Endpoint
                    </div>

                    <div
                        class="detail-value technical-value"
                        id="view_vpn_endpoint"
                    >
                        -
                    </div>

                </div>


                <div class="detail-item">

                    <div class="detail-label">
                        Peer
                    </div>

                    <div
                        class="detail-value technical-value"
                        id="view_vpn_peer"
                    >
                        -
                    </div>

                </div>

            </div>

        </div>


        {{-- DESCRIPTION --}}

        <div class="detail-section">

            <div class="detail-section-title">
                DESCRIPTION
            </div>

            <div
                class="detail-text"
                id="view_vpn_description"
            >
                -
            </div>

        </div>


        {{-- NOTES --}}

        <div class="detail-section">

            <div class="detail-section-title">
                NOTES
            </div>

            <div
                class="detail-text"
                id="view_vpn_notes"
            >
                -
            </div>

        </div>


    </div>


    {{-- MODAL FOOTER --}}

    <div class="detail-footer">

        <button
            type="button"
            class="action-btn"
            data-close-modal="viewVpnModal"
        >
            Close
        </button>

    </div>

</dialog>


{{-- =============================================================
     EDIT VPN MODAL
============================================================= --}}

<dialog
    id="editVpnModal"
    class="vpn-modal"
>

    <div class="vpn-modal-header">

        <div>

            <div class="breadcrumb">
                Virtual Resources / VPNs / Edit
            </div>

            <h2>
                Edit Virtual Private Network
            </h2>

            <p>
                Update VPN configuration and resource details.
            </p>

        </div>

        <button
            type="button"
            class="modal-close"
            data-close-modal="editVpnModal"
        >
            ×
        </button>

    </div>


    <form
        method="POST"
        id="editVpnForm"
    >

        @csrf
        @method('PUT')


        <div class="form-section">

            <div class="form-section-title">
                CORE INFORMATION
            </div>

            <div class="form-grid">

                <div class="form-group">

                    <label for="edit_name">
                        VPN Name
                    </label>

                    <input
                        type="text"
                        id="edit_name"
                        name="name"
                        required
                    >

                </div>


                <div class="form-group">

                    <label for="edit_vpn_type">
                        VPN Type
                    </label>

                    <input
                        type="text"
                        id="edit_vpn_type"
                        name="vpn_type"
                        placeholder="e.g. IPsec"
                    >

                </div>


                <div class="form-group">

                    <label for="edit_endpoint">
                        Endpoint
                    </label>

                    <input
                        type="text"
                        id="edit_endpoint"
                        name="endpoint"
                        placeholder="e.g. 203.0.113.10"
                    >

                </div>


                <div class="form-group">

                    <label for="edit_peer">
                        Peer
                    </label>

                    <input
                        type="text"
                        id="edit_peer"
                        name="peer"
                        placeholder="e.g. 198.51.100.10"
                    >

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

                        <option value="disabled">
                            Disabled
                        </option>

                    </select>

                </div>

            </div>

        </div>


        <div class="form-section">

            <div class="form-section-title">
                DESCRIPTION
            </div>

            <div class="form-group">

                <label for="edit_description">
                    Description
                </label>

                <textarea
                    id="edit_description"
                    name="description"
                    rows="4"
                    placeholder="Describe this VPN..."
                ></textarea>

            </div>

        </div>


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
                    rows="4"
                    placeholder="Additional notes..."
                ></textarea>

            </div>

        </div>


        <div class="form-footer">

            <button
                type="button"
                class="action-btn"
                data-close-modal="editVpnModal"
            >
                Cancel
            </button>

            <button
                type="submit"
                class="primary-btn"
            >
                Update VPN
            </button>

        </div>

    </form>

</dialog>

{{-- =============================================================
     DELETE VPN MODAL
============================================================= --}}

<dialog
    id="deleteVpnModal"
    class="delete-vpn-modal"
>

    <div class="delete-vpn-card">

        {{-- HEADER --}}
        <div class="delete-vpn-header">

            <div>

                <div class="delete-vpn-breadcrumb">
                    Virtual Resources / VPNs / Delete
                </div>

                <h2>
                    Delete Virtual Private Network
                </h2>

                <p>
                    Confirm that you want to permanently delete this VPN.
                </p>

            </div>

            <button
                type="button"
                class="delete-vpn-close"
                data-close-modal="deleteVpnModal"
                aria-label="Close"
            >
                ×
            </button>

        </div>


        {{-- BODY --}}
        <div class="delete-vpn-body">

            <div class="delete-confirmation-box">

                <div class="delete-confirmation-title">
                    DELETE CONFIRMATION
                </div>

                <p class="delete-confirmation-text">
                    You are about to permanently delete:
                </p>

                <div
                    class="delete-vpn-resource"
                    id="deleteVpnName"
                >
                    -
                </div>

                <p class="delete-confirmation-warning">
                    This action cannot be undone. All configuration information
                    associated with this VPN will be permanently removed.
                </p>

            </div>


            <div class="delete-vpn-warning">

                <strong>Warning:</strong>

                Make sure this VPN is no longer required before
                continuing.

            </div>

        </div>


        {{-- FOOTER --}}
        <div class="delete-vpn-footer">

            <button
                type="button"
                class="delete-vpn-cancel"
                data-close-modal="deleteVpnModal"
            >
                Cancel
            </button>


            <form
                id="deleteVpnConfirmForm"
                method="POST"
                class="delete-vpn-confirm-form"
            >

                @csrf
                @method('DELETE')

                <button
                    type="submit"
                    class="delete-vpn-confirm-btn"
                >
                    Delete VPN
                </button>

            </form>

        </div>

    </div>

</dialog>

@endsection


@push('scripts')

    @vite('resources/js/vpns.js')

@endpush
