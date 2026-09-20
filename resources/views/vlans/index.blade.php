@extends('layouts.app')

@section('title', 'VLANs')

@push('styles')
    @vite('resources/css/vlans.css')
@endpush

@section('breadcrumb')
    <span>Network Resources</span>
    <span class="breadcrumb-separator">/</span>
    <span>VLANs</span>
@endsection

@section('topbar_title')
    VLANs
@endsection

@section('topbar_subtitle')
    Manage VLAN configurations and network segmentation.
@endsection

@section('topbar_actions')
    <button
        type="button"
        class="topbar-action-primary"
        id="openAddVlanModal"
    >
        + Add VLAN
    </button>
@endsection

@section('content')

<div
    class="vlans-page"
    data-open-modal="{{ session('vlan_modal', '') }}"
    data-edit-vlan-id="{{ session('edit_vlan_id', '') }}"
>

    {{-- =========================================================
       SUCCESS MESSAGE
    ========================================================== --}}
    @if(session('success'))
        <div class="success-message">
            {{ session('success') }}
        </div>
    @endif


    {{-- =========================================================
       VALIDATION SUMMARY
    ========================================================== --}}
    @if($errors->any())
        <div class="validation-message">
            Please correct the highlighted fields and try again.
        </div>
    @endif


    {{-- =========================================================
       MAIN TABLE CARD
    ========================================================== --}}
    <div class="vlan-table-card">

        {{-- TOOLBAR --}}
        <div class="vlan-toolbar">

            <input
                type="text"
                id="vlanSearch"
                class="search-input"
                placeholder="Search VLANs..."
            >

            <select
                id="vlanStatusFilter"
                class="filter-select"
            >
                <option value="">All Status</option>
                <option value="active">Active</option>
                <option value="inactive">Inactive</option>
            </select>

        </div>


        {{-- =====================================================
           STAT CARDS
        ====================================================== --}}
        <div class="vlan-stats">

            <div class="stat-card">
                <div class="stat-label">
                    TOTAL VLANs
                </div>

                <div class="stat-value">
                    {{ $totalVlans }}
                </div>
            </div>


            <div class="stat-card">
                <div class="stat-label">
                    ACTIVE VLANs
                </div>

                <div class="stat-value">
                    {{ $activeVlans }}
                </div>
            </div>


            <div class="stat-card">
                <div class="stat-label">
                    INACTIVE VLANs
                </div>

                <div class="stat-value">
                    {{ $inactiveVlans }}
                </div>
            </div>

        </div>


        {{-- =====================================================
           TABLE
        ====================================================== --}}
        <div class="table-wrapper">

            <table class="vlan-table">

                <thead>
                    <tr>
                        <th>VLAN ID</th>
                        <th>NAME</th>
                        <th>NETWORK</th>
                        <th>GATEWAY</th>
                        <th>STATUS</th>
                        <th>ACTIONS</th>
                    </tr>
                </thead>


                <tbody id="vlanTableBody">

                    @forelse($vlans as $vlan)

                        <tr
                            data-status="{{ $vlan->status }}"
                            data-search="{{ strtolower(
                                $vlan->vlan_id . ' ' .
                                $vlan->name . ' ' .
                                ($vlan->network ?? '') . ' ' .
                                ($vlan->gateway ?? '')
                            ) }}"
                        >

                            {{-- VLAN ID --}}
                            <td>
                                <span class="vlan-id">
                                    {{ $vlan->vlan_id }}
                                </span>
                            </td>


                            {{-- NAME --}}
                            <td>

                                <div class="vlan-name">
                                    {{ $vlan->name }}
                                </div>

                                @if($vlan->description)
                                    <div class="vlan-description">
                                        {{ $vlan->description }}
                                    </div>
                                @endif

                            </td>


                            {{-- NETWORK --}}
                            <td>
                                <span class="technical-value">
                                    {{ $vlan->network ?? '-' }}
                                </span>
                            </td>


                            {{-- GATEWAY --}}
                            <td>
                                <span class="technical-value">
                                    {{ $vlan->gateway ?? '-' }}
                                </span>
                            </td>


                            {{-- STATUS --}}
                            <td>
                                <span
                                    class="status-badge status-{{ $vlan->status }}"
                                >
                                    {{ strtoupper($vlan->status) }}
                                </span>
                            </td>


                            {{-- ACTIONS --}}
                            <td>

                                <div class="action-buttons">

                                    {{-- VIEW --}}
                                    <button
                                        type="button"
                                        class="action-btn action-view view-vlan-btn"

                                        data-id="{{ $vlan->id }}"
                                        data-vlan-id="{{ $vlan->vlan_id }}"
                                        data-name="{{ $vlan->name }}"
                                        data-status="{{ $vlan->status }}"
                                        data-network="{{ $vlan->network }}"
                                        data-gateway="{{ $vlan->gateway }}"
                                        data-description="{{ $vlan->description }}"
                                        data-notes="{{ $vlan->notes }}"
                                    >
                                        View
                                    </button>


                                    {{-- EDIT --}}
                                    <button
                                        type="button"
                                        class="action-btn action-edit edit-vlan-btn"

                                        data-id="{{ $vlan->id }}"
                                        data-vlan-id="{{ $vlan->vlan_id }}"
                                        data-name="{{ $vlan->name }}"
                                        data-status="{{ $vlan->status }}"
                                        data-network="{{ $vlan->network }}"
                                        data-gateway="{{ $vlan->gateway }}"
                                        data-description="{{ $vlan->description }}"
                                        data-notes="{{ $vlan->notes }}"
                                        data-update-url="{{ route('vlans.update', $vlan) }}"
                                    >
                                        Edit
                                    </button>


                                    {{-- DELETE --}}
                            <button
    type="button"
    class="delete-vlan-btn"
    data-id="{{ $vlan->id }}"
    data-name="{{ $vlan->name }}"
    data-vlan-id="{{ $vlan->vlan_id }}"
    data-delete-url="{{ route('vlans.destroy', $vlan->id) }}"
>
    Delete
</button>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td
                                colspan="6"
                                class="empty-state"
                            >
                                No VLANs found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- FOOTER --}}
        <div class="table-footer">

            <span id="vlanResultCount">
                Showing {{ $vlans->count() }} VLAN(s)
            </span>

        </div>

    </div>

</div>


{{-- =============================================================
   ADD VLAN MODAL
============================================================= --}}
<dialog
    id="addVlanModal"
    class="vlan-modal"
>

    <div class="vlan-modal-content">

        <div class="vlan-modal-header">

            <div>
                <h2>Add VLAN</h2>

                <p>
                    Create a new VLAN configuration.
                </p>
            </div>

            <button
                type="button"
                class="modal-close-btn"
                data-close-modal="addVlanModal"
            >
                ×
            </button>

        </div>


        <form
            action="{{ route('vlans.store') }}"
            method="POST"
            class="vlan-form"
        >

            @csrf


            <div class="form-section">

                <div class="form-section-title">
                    CORE INFORMATION
                </div>


                <div class="form-grid">

                    <div class="form-group">

                        <label for="add_vlan_id">
                            VLAN ID
                        </label>

                        <input
                            type="number"
                            id="add_vlan_id"
                            name="vlan_id"
                            value="{{ old('vlan_id') }}"
                            placeholder="10"
                            min="1"
                            max="4094"
                            required
                        >

                        @error('vlan_id')
                            <div class="form-error">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>


                    <div class="form-group">

                        <label for="add_name">
                            Name
                        </label>

                        <input
                            type="text"
                            id="add_name"
                            name="name"
                            value="{{ old('name') }}"
                            placeholder="Customer VLAN"
                            required
                        >

                        @error('name')
                            <div class="form-error">
                                {{ $message }}
                            </div>
                        @enderror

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

                        </select>

                        @error('status')
                            <div class="form-error">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                </div>

            </div>


            <div class="form-section">

                <div class="form-section-title">
                    NETWORK INFORMATION
                </div>


                <div class="form-grid">

                    <div class="form-group">

                        <label for="add_network">
                            Network / CIDR
                        </label>

                        <input
                            type="text"
                            id="add_network"
                            name="network"
                            value="{{ old('network') }}"
                            placeholder="10.10.10.0/24"
                        >

                        @error('network')
                            <div class="form-error">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>


                    <div class="form-group">

                        <label for="add_gateway">
                            Gateway
                        </label>

                        <input
                            type="text"
                            id="add_gateway"
                            name="gateway"
                            value="{{ old('gateway') }}"
                            placeholder="10.10.10.1"
                        >

                        @error('gateway')
                            <div class="form-error">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                </div>

            </div>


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
                        placeholder="Describe this VLAN..."
                    >{{ old('description') }}</textarea>

                    @error('description')
                        <div class="form-error">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

            </div>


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

                    @error('notes')
                        <div class="form-error">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

            </div>


            <div class="vlan-modal-footer">

                <button
                    type="button"
                    class="secondary-btn"
                    data-close-modal="addVlanModal"
                >
                    Cancel
                </button>

                <button
                    type="submit"
                    class="primary-btn"
                >
                    Create VLAN
                </button>

            </div>

        </form>

    </div>

</dialog>


{{-- =============================================================
   VIEW VLAN MODAL
============================================================= --}}
<dialog
    id="viewVlanModal"
    class="vlan-modal"
>

    <div class="vlan-modal-content">

        <div class="vlan-modal-header">

            <div>
                <h2>VLAN Details</h2>

                <p>
                    VLAN configuration and network details.
                </p>
            </div>

            <button
                type="button"
                class="modal-close-btn"
                data-close-modal="viewVlanModal"
            >
                ×
            </button>

        </div>


        <div class="vlan-view-content">

            <div class="form-section">

                <div class="form-section-title">
                    CORE INFORMATION
                </div>

                <div class="view-grid">

                    <div class="view-item">

                        <label>
                            VLAN ID
                        </label>

                        <div
                            class="modal-value technical-value"
                            id="viewVlanId"
                        >
                            -
                        </div>

                    </div>


                    <div class="view-item">

                        <label>
                            Name
                        </label>

                        <div
                            class="modal-value"
                            id="viewVlanName"
                        >
                            -
                        </div>

                    </div>


                    <div class="view-item">

                        <label>
                            Status
                        </label>

                        <div
                            class="modal-value"
                            id="viewVlanStatus"
                        >
                            -
                        </div>

                    </div>

                </div>

            </div>


            <div class="form-section">

                <div class="form-section-title">
                    NETWORK INFORMATION
                </div>

                <div class="view-grid">

                    <div class="view-item">

                        <label>
                            Network / CIDR
                        </label>

                        <div
                            class="modal-value technical-value"
                            id="viewVlanNetwork"
                        >
                            -
                        </div>

                    </div>


                    <div class="view-item">

                        <label>
                            Gateway
                        </label>

                        <div
                            class="modal-value technical-value"
                            id="viewVlanGateway"
                        >
                            -
                        </div>

                    </div>

                </div>

            </div>


            <div class="form-section">

                <div class="form-section-title">
                    DESCRIPTION
                </div>

                <div
                    class="modal-text"
                    id="viewVlanDescription"
                >
                    -
                </div>

            </div>


            <div class="form-section">

                <div class="form-section-title">
                    NOTES
                </div>

                <div
                    class="modal-text"
                    id="viewVlanNotes"
                >
                    -
                </div>

            </div>

        </div>


        <div class="vlan-modal-footer">

            <button
                type="button"
                class="secondary-btn"
                data-close-modal="viewVlanModal"
            >
                Close
            </button>

            <button
                type="button"
                class="primary-btn"
                id="viewVlanEditBtn"
            >
                Edit VLAN
            </button>

        </div>

    </div>

</dialog>


{{-- =============================================================
   EDIT VLAN MODAL
============================================================= --}}
<dialog
    id="editVlanModal"
    class="vlan-modal"
>

    <div class="vlan-modal-content">

        <div class="vlan-modal-header">

            <div>
                <h2>Edit VLAN</h2>

                <p>
                    Update VLAN configuration information.
                </p>
            </div>

            <button
                type="button"
                class="modal-close-btn"
                data-close-modal="editVlanModal"
            >
                ×
            </button>

        </div>


        <form
            id="editVlanForm"
            method="POST"
            class="vlan-form"
        >

            @csrf
            @method('PUT')


            <div class="form-section">

                <div class="form-section-title">
                    CORE INFORMATION
                </div>


                <div class="form-grid">

                    <div class="form-group">

                        <label for="edit_vlan_id">
                            VLAN ID
                        </label>

                        <input
                            type="number"
                            id="edit_vlan_id"
                            name="vlan_id"
                            min="1"
                            max="4094"
                            required
                        >

                        @error('vlan_id')
                            <div class="form-error">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>


                    <div class="form-group">

                        <label for="edit_name">
                            Name
                        </label>

                        <input
                            type="text"
                            id="edit_name"
                            name="name"
                            required
                        >

                        @error('name')
                            <div class="form-error">
                                {{ $message }}
                            </div>
                        @enderror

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

                        </select>

                        @error('status')
                            <div class="form-error">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                </div>

            </div>


            <div class="form-section">

                <div class="form-section-title">
                    NETWORK INFORMATION
                </div>


                <div class="form-grid">

                    <div class="form-group">

                        <label for="edit_network">
                            Network / CIDR
                        </label>

                        <input
                            type="text"
                            id="edit_network"
                            name="network"
                            placeholder="10.10.10.0/24"
                        >

                        @error('network')
                            <div class="form-error">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>


                    <div class="form-group">

                        <label for="edit_gateway">
                            Gateway
                        </label>

                        <input
                            type="text"
                            id="edit_gateway"
                            name="gateway"
                            placeholder="10.10.10.1"
                        >

                        @error('gateway')
                            <div class="form-error">
                                {{ $message }}
                            </div>
                        @enderror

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
                        placeholder="Describe this VLAN..."
                    ></textarea>

                    @error('description')
                        <div class="form-error">
                            {{ $message }}
                        </div>
                    @enderror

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

                    @error('notes')
                        <div class="form-error">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

            </div>


            <div class="vlan-modal-footer">

                <button
                    type="button"
                    class="secondary-btn"
                    data-close-modal="editVlanModal"
                >
                    Cancel
                </button>

                <button
                    type="submit"
                    class="primary-btn"
                >
                    Update VLAN
                </button>

            </div>

        </form>

    </div>

</dialog>

<dialog id="deleteVlanModal" class="vlan-modal delete-vlan-modal-dialog">
    <div class="vlan-modal-content delete-vlan-modal">

        <div class="modal-header">
            <div>
                <h2>Delete VLAN</h2>
                <p>Confirm that you want to delete this VLAN.</p>
            </div>

            <button
                type="button"
                class="modal-close"
                data-close-modal="deleteVlanModal"
                aria-label="Close"
            >
                ×
            </button>
        </div>

        <div class="modal-body">

            <div class="delete-confirmation-box">

                <h3>DELETE CONFIRMATION</h3>

                <p>
                    You are about to permanently delete:
                </p>

                <div class="delete-resource-name" id="deleteVlanName">
                    -
                </div>

                <p class="delete-description">
                    This action cannot be undone. Please make sure this VLAN
                    is no longer required before continuing.
                </p>

            </div>

            <div class="delete-warning">
                <strong>Warning:</strong>
                Deleting this VLAN may affect related network resources,
                interfaces, and assignments.
            </div>

        </div>

        <div class="modal-footer delete-modal-footer">

            <button
                type="button"
                class="btn btn-secondary btn-cancel"
                data-close-modal="deleteVlanModal"
            >
                Cancel
            </button>

            <form
                id="deleteVlanForm"
                method="POST"
                class="delete-form"
            >
                @csrf
                @method('DELETE')

                <button
                    type="submit"
                    class="btn btn-danger delete-confirm-btn"
                >
                    Delete VLAN
                </button>
            </form>

        </div>

    </div>
</dialog>


@endsection


@push('scripts')
    @vite('resources/js/vlans.js')
@endpush
