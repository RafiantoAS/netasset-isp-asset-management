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
    @can('vlans.create')
    <button
        type="button"
        class="topbar-action-primary"
        id="openAddVlanModal"
    >
        + Add VLAN
    </button>
    @endcan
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
                                    @can('vlans.edit')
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
                                    @endcan


                                    {{-- DELETE --}}
                            @can('vlans.delete')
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
{{-- ================================================================
     ADD VLAN — MASTER FORM MODAL
================================================================= --}}

@can('vlans.create')
<x-modals.form
    id="addVlanModal"
    eyebrow="NETWORK RESOURCE"
    title="Add VLAN"
    description="Create a new VLAN configuration."
    formId="addVlanForm"
    submitText="Create VLAN"
>
    @csrf

    {{-- CORE INFORMATION --}}
    <div class="vlan-form-section">

        <div class="vlan-form-section-title">
            CORE INFORMATION
        </div>

        <div class="netasset-form-modal__grid">

            <div class="netasset-form-modal__field">

                <label
                    for="add_vlan_id"
                    class="netasset-form-modal__label"
                >
                    VLAN ID
                </label>

                <input
                    type="number"
                    id="add_vlan_id"
                    name="vlan_id"
                    class="netasset-form-modal__input"
                    min="1"
                    max="4094"
                    placeholder="10"
                    required
                >

            </div>


            <div class="netasset-form-modal__field">

                <label
                    for="add_name"
                    class="netasset-form-modal__label"
                >
                    Name
                </label>

                <input
                    type="text"
                    id="add_name"
                    name="name"
                    class="netasset-form-modal__input"
                    placeholder="Customer VLAN"
                    required
                >

            </div>


            <div class="netasset-form-modal__field">

                <label
                    for="add_status"
                    class="netasset-form-modal__label"
                >
                    Status
                </label>

                <select
                    id="add_status"
                    name="status"
                    class="netasset-form-modal__select"
                    required
                >
                    <option value="active" selected>
                        Active
                    </option>

                    <option value="inactive">
                        Inactive
                    </option>
                </select>

            </div>

        </div>

    </div>


    {{-- NETWORK INFORMATION --}}
    <div class="vlan-form-section">

        <div class="vlan-form-section-title">
            NETWORK INFORMATION
        </div>

        <div class="netasset-form-modal__grid">

            <div class="netasset-form-modal__field">

                <label
                    for="add_network"
                    class="netasset-form-modal__label"
                >
                    Network / CIDR
                </label>

                <input
                    type="text"
                    id="add_network"
                    name="network"
                    class="netasset-form-modal__input"
                    placeholder="10.10.10.0/24"
                >

            </div>


            <div class="netasset-form-modal__field">

                <label
                    for="add_gateway"
                    class="netasset-form-modal__label"
                >
                    Gateway
                </label>

                <input
                    type="text"
                    id="add_gateway"
                    name="gateway"
                    class="netasset-form-modal__input"
                    placeholder="10.10.10.1"
                >

            </div>

        </div>

    </div>


    {{-- DESCRIPTION --}}
    <div class="vlan-form-section">

        <div class="vlan-form-section-title">
            DESCRIPTION
        </div>

        <div class="netasset-form-modal__grid">

            <div class="netasset-form-modal__field netasset-form-modal__field--full">

                <label
                    for="add_description"
                    class="netasset-form-modal__label"
                >
                    Description
                </label>

                <textarea
                    id="add_description"
                    name="description"
                    class="netasset-form-modal__textarea"
                    rows="3"
                    placeholder="Describe this VLAN..."
                ></textarea>

            </div>

        </div>

    </div>


    {{-- NOTES --}}
    <div class="vlan-form-section">

        <div class="vlan-form-section-title">
            NOTES
        </div>

        <div class="netasset-form-modal__grid">

            <div class="netasset-form-modal__field netasset-form-modal__field--full">

                <label
                    for="add_notes"
                    class="netasset-form-modal__label"
                >
                    Notes
                </label>

                <textarea
                    id="add_notes"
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


{{-- =============================================================
   VIEW VLAN MODAL
============================================================= --}}
{{-- ================================================================
     VIEW VLAN — MASTER VIEW MODAL
================================================================= --}}

<x-modals.view
    id="viewVlanModal"
    eyebrow="NETWORK RESOURCE"
    title="VLAN Details"
    description="VLAN configuration and network details."
>

    {{-- ========================================================
         CORE INFORMATION
    ========================================================= --}}

    <section class="netasset-view-modal__section">

        <h3 class="netasset-view-modal__section-title">
            CORE INFORMATION
        </h3>

        <div class="netasset-view-modal__section-grid">

            <div class="netasset-view-modal__item">

                <span class="netasset-view-modal__item-label">
                    VLAN ID
                </span>

                <strong
                    id="viewVlanId"
                    class="netasset-view-modal__item-value"
                >
                    —
                </strong>

            </div>


            <div class="netasset-view-modal__item">

                <span class="netasset-view-modal__item-label">
                    Name
                </span>

                <strong
                    id="viewVlanName"
                    class="netasset-view-modal__item-value"
                >
                    —
                </strong>

            </div>


            <div class="netasset-view-modal__item">

                <span class="netasset-view-modal__item-label">
                    Status
                </span>

                <span
                    id="viewVlanStatus"
                    class="status-badge"
                >
                    —
                </span>

            </div>

        </div>

    </section>


    {{-- ========================================================
         NETWORK INFORMATION
    ========================================================= --}}

    <section class="netasset-view-modal__section">

        <h3 class="netasset-view-modal__section-title">
            NETWORK INFORMATION
        </h3>

        <div class="netasset-view-modal__section-grid">

            <div class="netasset-view-modal__item">

                <span class="netasset-view-modal__item-label">
                    Network / CIDR
                </span>

                <strong
                    id="viewVlanNetwork"
                    class="netasset-view-modal__item-value"
                >
                    —
                </strong>

            </div>


            <div class="netasset-view-modal__item">

                <span class="netasset-view-modal__item-label">
                    Gateway
                </span>

                <strong
                    id="viewVlanGateway"
                    class="netasset-view-modal__item-value"
                >
                    —
                </strong>

            </div>

        </div>

    </section>


    {{-- ========================================================
         DESCRIPTION
    ========================================================= --}}

    <section class="netasset-view-modal__section">

        <h3 class="netasset-view-modal__section-title">
            DESCRIPTION
        </h3>

        <p
            id="viewVlanDescription"
            class="netasset-view-modal__item-value"
        >
            —
        </p>

    </section>


    {{-- ========================================================
         NOTES
    ========================================================= --}}

    <section class="netasset-view-modal__section">

        <h3 class="netasset-view-modal__section-title">
            NOTES
        </h3>

        <p
            id="viewVlanNotes"
            class="netasset-view-modal__item-value"
        >
            —
        </p>

    </section>

</x-modals.view>


{{-- =============================================================
   EDIT VLAN MODAL
============================================================= --}}
{{-- ================================================================
     EDIT VLAN — MASTER FORM MODAL
================================================================= --}}
{{-- =========================================================
     EDIT VLAN — MASTER FORM MODAL
========================================================= --}}

@can('vlans.edit')
<x-modals.form
    id="editVlanModal"
    eyebrow="NETWORK RESOURCE"
    title="Edit VLAN"
    description="Update VLAN configuration information."
    formId="editVlanForm"
    submitText="Update VLAN"
>
    @csrf
    @method('PUT')

    {{-- =====================================================
         CORE INFORMATION
    ====================================================== --}}

    <section class="vlan-form-section">

        <div class="vlan-form-section-title">
            CORE INFORMATION
        </div>

        <div class="netasset-form-modal__grid">

            <div class="netasset-form-modal__field">

                <label
                    class="netasset-form-modal__label"
                    for="edit_vlan_id"
                >
                    VLAN ID
                </label>

                <input
                    class="netasset-form-modal__input"
                    type="number"
                    id="edit_vlan_id"
                    name="vlan_id"
                    min="1"
                    max="4094"
                    required
                >

            </div>


            <div class="netasset-form-modal__field">

                <label
                    class="netasset-form-modal__label"
                    for="edit_name"
                >
                    Name
                </label>

                <input
                    class="netasset-form-modal__input"
                    type="text"
                    id="edit_name"
                    name="name"
                    required
                >

            </div>


            <div class="netasset-form-modal__field">

                <label
                    class="netasset-form-modal__label"
                    for="edit_status"
                >
                    Status
                </label>

                <select
                    class="netasset-form-modal__select"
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

            </div>

        </div>

    </section>


    {{-- =====================================================
         NETWORK INFORMATION
    ====================================================== --}}

    <section class="vlan-form-section">

        <div class="vlan-form-section-title">
            NETWORK INFORMATION
        </div>

        <div class="netasset-form-modal__grid">

            <div class="netasset-form-modal__field">

                <label
                    class="netasset-form-modal__label"
                    for="edit_network"
                >
                    Network / CIDR
                </label>

                <input
                    class="netasset-form-modal__input"
                    type="text"
                    id="edit_network"
                    name="network"
                    placeholder="10.10.10.0/24"
                >

            </div>


            <div class="netasset-form-modal__field">

                <label
                    class="netasset-form-modal__label"
                    for="edit_gateway"
                >
                    Gateway
                </label>

                <input
                    class="netasset-form-modal__input"
                    type="text"
                    id="edit_gateway"
                    name="gateway"
                    placeholder="10.10.10.1"
                >

            </div>

        </div>

    </section>


    {{-- =====================================================
         DESCRIPTION
    ====================================================== --}}

    <section class="vlan-form-section">

        <div class="vlan-form-section-title">
            DESCRIPTION
        </div>

        <div class="netasset-form-modal__grid">

            <div class="netasset-form-modal__field netasset-form-modal__field--full">

                <label
                    class="netasset-form-modal__label"
                    for="edit_description"
                >
                    Description
                </label>

                <textarea
                    class="netasset-form-modal__textarea"
                    id="edit_description"
                    name="description"
                    rows="3"
                ></textarea>

            </div>

        </div>

    </section>


    {{-- =====================================================
         NOTES
    ====================================================== --}}

    <section class="vlan-form-section">

        <div class="vlan-form-section-title">
            NOTES
        </div>

        <div class="netasset-form-modal__grid">

            <div class="netasset-form-modal__field netasset-form-modal__field--full">

                <label
                    class="netasset-form-modal__label"
                    for="edit_notes"
                >
                    Notes
                </label>

                <textarea
                    class="netasset-form-modal__textarea"
                    id="edit_notes"
                    name="notes"
                    rows="3"
                ></textarea>

            </div>

        </div>

    </section>

</x-modals.form>
@endcan


{{-- ================================================================
     DELETE VLAN — MASTER DELETE MODAL
================================================================= --}}

@can('vlans.delete')
<x-modals.delete
    id="deleteVlanModal"
    title="Delete VLAN"
    description="This action cannot be undone."
    target="VLAN"
    targetLabel="VLAN"
    confirmText="Delete VLAN"
    formId="deleteVlanForm"
    formMethod="DELETE"
/>
@endcan


@endsection


@push('scripts')
    @vite('resources/js/vlans.js')
@endpush
