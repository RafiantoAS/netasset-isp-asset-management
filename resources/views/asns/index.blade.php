@extends('layouts.app')

@section('title', 'ASNs')

@push('styles')
    @vite('resources/css/asns.css')
@endpush

@section('breadcrumb')
    <span>Network Resources</span>
    <span class="breadcrumb-separator">/</span>
    <span>ASNs</span>
@endsection

@section('topbar_title')
    ASNs
@endsection

@section('topbar_subtitle')
    Manage Autonomous System Number configurations.
@endsection

@section('topbar_actions')
    @can('asns.create')
    <button
        type="button"
        class="topbar-action-primary"
        id="openAddAsnModal"
    >
        + Add ASN
    </button>
    @endcan
@endsection

@section('content')

<div
    class="asns-page"
    @if($errors->any())
        data-open-modal="{{ old('_asn_form') === 'edit' ? 'edit' : 'add' }}"
        @if(old('_asn_id'))
            data-edit-asn-id="{{ old('_asn_id') }}"
        @endif
    @endif
>

    {{-- SUCCESS MESSAGE --}}
    @if(session('success'))
        <div class="success-message">
            {{ session('success') }}
        </div>
    @endif


    {{-- MAIN CARD --}}
    <div class="asn-table-card">

        {{-- TOOLBAR --}}
        <div class="asn-toolbar">

            <input
                type="text"
                id="asnSearch"
                class="search-input"
                placeholder="Search ASNs..."
            >

            <select
                id="asnStatusFilter"
                class="filter-select"
            >
                <option value="">All Status</option>
                <option value="active">Active</option>
                <option value="inactive">Inactive</option>
            </select>

        </div>


        {{-- STAT CARDS --}}
        <div class="asn-stats">

            <div class="stat-card">

                <div class="stat-label">
                    TOTAL ASNs
                </div>

                <div class="stat-value">
                    {{ $totalAsns }}
                </div>

            </div>


            <div class="stat-card">

                <div class="stat-label">
                    ACTIVE ASNs
                </div>

                <div class="stat-value">
                    {{ $activeAsns }}
                </div>

            </div>


            <div class="stat-card">

                <div class="stat-label">
                    INACTIVE ASNs
                </div>

                <div class="stat-value">
                    {{ $inactiveAsns }}
                </div>

            </div>

        </div>


        {{-- TABLE --}}
        <div class="table-wrapper">

            <table class="asn-table">

                <thead>
                    <tr>
                        <th>ASN</th>
                        <th>NAME</th>
                        <th>ORGANIZATION</th>
                        <th>STATUS</th>
                        <th>ACTIONS</th>
                    </tr>
                </thead>


                <tbody id="asnTableBody">

                    @forelse($asns as $asn)

                        <tr
                            data-id="{{ $asn->id }}"
                            data-status="{{ $asn->status }}"
                            data-search="{{ strtolower(
                                $asn->asn . ' ' .
                                $asn->name . ' ' .
                                ($asn->organization ?? '') . ' ' .
                                ($asn->description ?? '')
                            ) }}"
                        >

                            {{-- ASN --}}
                            <td>
                                <span class="technical-value asn-number">
                                    {{ $asn->asn }}
                                </span>
                            </td>


                            {{-- NAME --}}
                            <td>

                                <div class="asn-name">
                                    {{ $asn->name }}
                                </div>

                                @if($asn->description)
                                    <div class="asn-description">
                                        {{ $asn->description }}
                                    </div>
                                @endif

                            </td>


                            {{-- ORGANIZATION --}}
                            <td>
                                <span class="asn-organization">
                                    {{ $asn->organization ?: '-' }}
                                </span>
                            </td>


                            {{-- STATUS --}}
                            <td>

                                <span
                                    class="status-badge status-{{ $asn->status }}"
                                >
                                    {{ strtoupper($asn->status) }}
                                </span>

                            </td>


                            {{-- ACTIONS --}}
                            <td>

                                <div class="action-buttons">

                                    {{-- VIEW --}}
                                    <button
                                        type="button"
                                        class="action-btn view-asn-btn"
                                        data-id="{{ $asn->id }}"
                                        data-asn="{{ $asn->asn }}"
                                        data-name="{{ $asn->name }}"
                                        data-organization="{{ $asn->organization }}"
                                        data-description="{{ $asn->description }}"
                                        data-notes="{{ $asn->notes }}"
                                        data-status="{{ $asn->status }}"
                                    >
                                        View
                                    </button>


                                    {{-- EDIT --}}
                                    @can('asns.edit')
                                    <button
                                        type="button"
                                        class="action-btn action-edit edit-asn-btn"
                                        data-id="{{ $asn->id }}"
                                        data-asn="{{ $asn->asn }}"
                                        data-name="{{ $asn->name }}"
                                        data-organization="{{ $asn->organization }}"
                                        data-description="{{ $asn->description }}"
                                        data-notes="{{ $asn->notes }}"
                                        data-status="{{ $asn->status }}"
                                        data-update-url="{{ route('asns.update', $asn) }}"
                                    >
                                        Edit
                                    </button>
                                    @endcan

                                    {{-- DELETE --}}
                                    @can('asns.delete')
                                    <form
    action="{{ route('asns.destroy', $asn) }}"
    method="POST"
    class="delete-asn-form"
    data-asn-name="{{ $asn->name }}"
    data-asn-number="{{ $asn->asn }}"
>
    @csrf
    @method('DELETE')

    <button
        type="button"
        class="action-btn action-delete"
        data-delete-asn
    >
        Delete
    </button>
</form>
                                    @endcan

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr id="emptyAsnRow">

                            <td
                                colspan="5"
                                class="empty-state"
                            >
                                No ASNs found.
                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- FOOTER --}}
        <div class="table-footer">

            <span id="asnResultCount">
                Showing {{ $asns->count() }} ASN(s)
            </span>

        </div>

    </div>


    {{-- =====================================================
         ADD ASN MODAL
    ====================================================== --}}
{{-- =========================================================
   ADD ASN MODAL
========================================================= --}}

{{-- =====================================================
     ADD ASN MODAL
====================================================== --}}

@can('asns.create')
<x-modals.form
    id="addAsnModal"
    eyebrow="NETWORK RESOURCE"
    title="Add ASN"
    description="Create a new Autonomous System Number configuration."
    formId="asnForm"
    formAction="{{ route('asns.store') }}"
    submitText="Add ASN"
>

    <input
        type="hidden"
        name="_asn_form"
        value="add"
    >

    {{-- =================================================
         CORE INFORMATION
    ================================================== --}}

    <div class="form-section">

        <div class="form-section-title">
            CORE INFORMATION
        </div>

        <div class="form-grid">

            {{-- ASN --}}
            <div class="form-group">

                <label for="add_asn">
                    ASN
                </label>

                <input
                    type="number"
                    id="add_asn"
                    name="asn"
                    value="{{ old('asn') }}"
                    placeholder="17974"
                    min="1"
                    max="4294967295"
                    required
                >

                @error('asn')
                    <div class="form-error">
                        {{ $message }}
                    </div>
                @enderror

            </div>


            {{-- NAME --}}
            <div class="form-group">

                <label for="add_name">
                    Name
                </label>

                <input
                    type="text"
                    id="add_name"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="ISP Primary ASN"
                    required
                >

                @error('name')
                    <div class="form-error">
                        {{ $message }}
                    </div>
                @enderror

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


    {{-- =================================================
         ORGANIZATION INFORMATION
    ================================================== --}}

    <div class="form-section">

        <div class="form-section-title">
            ORGANIZATION INFORMATION
        </div>

        <div class="form-group">

            <label for="add_organization">
                Organization
            </label>

            <input
                type="text"
                id="add_organization"
                name="organization"
                value="{{ old('organization') }}"
                placeholder="PT Example Network"
            >

            @error('organization')
                <div class="form-error">
                    {{ $message }}
                </div>
            @enderror

        </div>

    </div>


    {{-- =================================================
         DESCRIPTION
    ================================================== --}}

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
                placeholder="Describe this ASN..."
            >{{ old('description') }}</textarea>

            @error('description')
                <div class="form-error">
                    {{ $message }}
                </div>
            @enderror

        </div>

    </div>


    {{-- =================================================
         NOTES
    ================================================== --}}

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

</x-modals.form>
@endcan
    


    {{-- =====================================================
         VIEW ASN MODAL
    ====================================================== --}}
{{-- =========================================================
     VIEW ASN — MASTER VIEW
========================================================= --}}

<x-modals.view
    id="viewAsnModal"
    eyebrow="NETWORK RESOURCE"
    title="ASN Details"
    description="Autonomous System Number configuration details."
>

    <section class="netasset-view-modal__section">

        <h3 class="netasset-view-modal__section-title">
            Core Information
        </h3>

        <div class="netasset-view-modal__section-grid">

            <div class="netasset-view-modal__item">

                <span class="netasset-view-modal__item-label">
                    ASN
                </span>

                <strong
                    id="viewAsnNumber"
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
                    id="viewAsnName"
                    class="netasset-view-modal__item-value"
                >
                    —
                </strong>

            </div>


            <div class="netasset-view-modal__item">

                <span class="netasset-view-modal__item-label">
                    Status
                </span>

                <strong
                    id="viewAsnStatus"
                    class="netasset-view-modal__item-value"
                >
                    —
                </strong>

            </div>

        </div>

    </section>


    <section class="netasset-view-modal__section">

        <h3 class="netasset-view-modal__section-title">
            Organization Information
        </h3>

        <div class="netasset-view-modal__section-grid">

            <div class="netasset-view-modal__item">

                <span class="netasset-view-modal__item-label">
                    Organization
                </span>

                <strong
                    id="viewAsnOrganization"
                    class="netasset-view-modal__item-value"
                >
                    —
                </strong>

            </div>

        </div>

    </section>


    <section class="netasset-view-modal__section">

        <h3 class="netasset-view-modal__section-title">
            Description
        </h3>

        <p
            id="viewAsnDescription"
            class="netasset-view-modal__item-value"
        >
            —
        </p>

    </section>


    <section class="netasset-view-modal__section">

        <h3 class="netasset-view-modal__section-title">
            Notes
        </h3>

        <p
            id="viewAsnNotes"
            class="netasset-view-modal__item-value"
        >
            —
        </p>

    </section>

</x-modals.view>
    


    {{-- =====================================================
         EDIT ASN MODAL
    ====================================================== --}}
{{-- =====================================================
     EDIT ASN MODAL
====================================================== --}}

@can('asns.edit')
<x-modals.form
    id="editAsnModal"
    eyebrow="NETWORK RESOURCE"
    title="Edit ASN"
    description="Update Autonomous System Number configuration."
    formId="editAsnForm"
    submitText="Update ASN"
>

    @method('PUT')

    <input
        type="hidden"
        name="_asn_form"
        value="edit"
    >

    <input
        type="hidden"
        name="_asn_id"
        id="edit_asn_id"
        value="{{ old('_asn_id') }}"
    >


    {{-- =================================================
         CORE INFORMATION
    ================================================== --}}

    <div class="form-section">

        <div class="form-section-title">
            CORE INFORMATION
        </div>

        <div class="form-grid">

            <div class="form-group">

                <label for="edit_asn">
                    ASN
                </label>

                <input
                    type="number"
                    id="edit_asn"
                    name="asn"
                    value="{{ old('asn') }}"
                    min="1"
                    max="4294967295"
                    required
                >

                @error('asn')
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
                    value="{{ old('name') }}"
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
                    <option
                        value="active"
                        {{ old('status') === 'active' ? 'selected' : '' }}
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


    {{-- =================================================
         ORGANIZATION INFORMATION
    ================================================== --}}

    <div class="form-section">

        <div class="form-section-title">
            ORGANIZATION INFORMATION
        </div>

        <div class="form-group">

            <label for="edit_organization">
                Organization
            </label>

            <input
                type="text"
                id="edit_organization"
                name="organization"
                value="{{ old('organization') }}"
            >

            @error('organization')
                <div class="form-error">
                    {{ $message }}
                </div>
            @enderror

        </div>

    </div>


    {{-- =================================================
         DESCRIPTION
    ================================================== --}}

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
            >{{ old('description') }}</textarea>

            @error('description')
                <div class="form-error">
                    {{ $message }}
                </div>
            @enderror

        </div>

    </div>


    {{-- =================================================
         NOTES
    ================================================== --}}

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
            >{{ old('notes') }}</textarea>

            @error('notes')
                <div class="form-error">
                    {{ $message }}
                </div>
            @enderror

        </div>

    </div>

</x-modals.form>
@endcan
   

    {{-- =====================================================
         DELETE ASN MODAL
    ====================================================== --}}
{{-- =========================================================
     DELETE ASN — MASTER DELETE
========================================================= --}}

@can('asns.delete')
<x-modals.delete
    id="deleteAsnModal"
    title="Delete ASN"
    description="This action cannot be undone."
    target="ASN"
    targetLabel="ASN"
    confirmText="Delete ASN"
    formId="deleteAsnForm"
    formMethod="DELETE"
/>
@endcan
    

@endsection


@push('scripts')
    @vite('resources/js/asns.js')
@endpush
