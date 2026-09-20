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
    <button
        type="button"
        class="topbar-action-primary"
        id="openAddAsnModal"
    >
        + Add ASN
    </button>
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


                                    {{-- DELETE --}}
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
                                            type="submit"
                                            class="action-btn action-delete"
                                        >
                                            Delete
                                        </button>

                                    </form>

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

    <dialog id="addAsnModal" class="asn-modal">

        <div class="modal-card">

            <div class="modal-header">

                <div>
                    <h2>Add ASN</h2>

                    <p>
                        Create a new Autonomous System Number configuration.
                    </p>
                </div>

                <button
                    type="button"
                    class="modal-close"
                    data-close-modal="addAsnModal"
                >
                    ×
                </button>

            </div>


            <form
                action="{{ route('asns.store') }}"
                method="POST"
                class="asn-form"
            >

                @csrf

                <input
                    type="hidden"
                    name="_asn_form"
                    value="add"
                >


                <div class="form-section">

                    <div class="form-section-title">
                        CORE INFORMATION
                    </div>


                    <div class="form-grid">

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

                            @if(old('_asn_form') === 'add')
                                @error('asn')
                                    <div class="form-error">
                                        {{ $message }}
                                    </div>
                                @enderror
                            @endif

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
                                placeholder="ISP Primary ASN"
                                required
                            >

                            @if(old('_asn_form') === 'add')
                                @error('name')
                                    <div class="form-error">
                                        {{ $message }}
                                    </div>
                                @enderror
                            @endif

                        </div>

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

                        @if(old('_asn_form') === 'add')
                            @error('status')
                                <div class="form-error">
                                    {{ $message }}
                                </div>
                            @enderror
                        @endif

                    </div>

                </div>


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

                        @if(old('_asn_form') === 'add')
                            @error('organization')
                                <div class="form-error">
                                    {{ $message }}
                                </div>
                            @enderror
                        @endif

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
                            placeholder="Describe this ASN..."
                        >{{ old('description') }}</textarea>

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

                    </div>

                </div>


                <div class="modal-footer">

                    <button
                        type="button"
                        class="action-btn"
                        data-close-modal="addAsnModal"
                    >
                        Cancel
                    </button>

                    <button
                        type="submit"
                        class="primary-btn"
                    >
                        Create ASN
                    </button>

                </div>

            </form>

        </div>

    </dialog>


    {{-- =====================================================
         VIEW ASN MODAL
    ====================================================== --}}

    <dialog id="viewAsnModal" class="asn-modal">

        <div class="modal-card">

            <div class="modal-header">

                <div>
                    <h2>ASN Details</h2>

                    <p>
                        Autonomous System Number configuration details.
                    </p>
                </div>

                <button
                    type="button"
                    class="modal-close"
                    data-close-modal="viewAsnModal"
                >
                    ×
                </button>

            </div>


            <div class="view-content">

                <div class="detail-section">

                    <div class="detail-section-title">
                        CORE INFORMATION
                    </div>

                    <div class="detail-grid">

                        <div class="detail-item">

                            <div class="detail-label">
                                ASN
                            </div>

                            <div
                                class="detail-value technical-value"
                                id="viewAsnNumber"
                            >
                                -
                            </div>

                        </div>


                        <div class="detail-item">

                            <div class="detail-label">
                                Name
                            </div>

                            <div
                                class="detail-value"
                                id="viewAsnName"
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
                                id="viewAsnStatus"
                            >
                                -
                            </div>

                        </div>

                    </div>

                </div>


                <div class="detail-section">

                    <div class="detail-section-title">
                        ORGANIZATION INFORMATION
                    </div>

                    <div class="detail-grid">

                        <div class="detail-item">

                            <div class="detail-label">
                                Organization
                            </div>

                            <div
                                class="detail-value"
                                id="viewAsnOrganization"
                            >
                                -
                            </div>

                        </div>

                    </div>

                </div>


                <div class="detail-section">

                    <div class="detail-section-title">
                        DESCRIPTION
                    </div>

                    <div
                        class="detail-text"
                        id="viewAsnDescription"
                    >
                        -
                    </div>

                </div>


                <div class="detail-section">

                    <div class="detail-section-title">
                        NOTES
                    </div>

                    <div
                        class="detail-text"
                        id="viewAsnNotes"
                    >
                        -
                    </div>

                </div>

            </div>


            <div class="modal-footer">

                <button
                    type="button"
                    class="action-btn"
                    data-close-modal="viewAsnModal"
                >
                    Close
                </button>

                <button
                    type="button"
                    class="primary-btn"
                    id="viewAsnEditBtn"
                >
                    Edit ASN
                </button>

            </div>

        </div>

    </dialog>


    {{-- =====================================================
         EDIT ASN MODAL
    ====================================================== --}}

    <dialog id="editAsnModal" class="asn-modal">

        <div class="modal-card">

            <div class="modal-header">

                <div>
                    <h2>Edit ASN</h2>

                    <p>
                        Update Autonomous System Number configuration.
                    </p>
                </div>

                <button
                    type="button"
                    class="modal-close"
                    data-close-modal="editAsnModal"
                >
                    ×
                </button>

            </div>


            <form
                id="editAsnForm"
                method="POST"
                class="asn-form"
            >

                @csrf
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

                            @if(old('_asn_form') === 'edit')
                                @error('asn')
                                    <div class="form-error">
                                        {{ $message }}
                                    </div>
                                @enderror
                            @endif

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

                            @if(old('_asn_form') === 'edit')
                                @error('name')
                                    <div class="form-error">
                                        {{ $message }}
                                    </div>
                                @enderror
                            @endif

                        </div>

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

                    </div>

                </div>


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
                        >{{ old('description') }}</textarea>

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
                        >{{ old('notes') }}</textarea>

                    </div>

                </div>


                <div class="modal-footer">

                    <button
                        type="button"
                        class="action-btn"
                        data-close-modal="editAsnModal"
                    >
                        Cancel
                    </button>

                    <button
                        type="submit"
                        class="primary-btn"
                    >
                        Update ASN
                    </button>

                </div>

            </form>

        </div>

    </dialog>

</div>

    {{-- =====================================================
         DELETE ASN MODAL
    ====================================================== --}}

    <dialog id="deleteAsnModal" class="asn-delete-modal">

        <div class="delete-asn-card">

            {{-- HEADER --}}
            <div class="delete-asn-header">

                <div>
                    <h2>Delete ASN</h2>

                    <p>
                        Confirm that you want to delete this ASN.
                    </p>
                </div>

                <button
                    type="button"
                    class="delete-asn-close"
                    data-close-modal="deleteAsnModal"
                >
                    ×
                </button>

            </div>


            {{-- BODY --}}
            <div class="delete-asn-body">

                <div class="delete-confirmation-box">

                    <div class="delete-confirmation-title">
                        DELETE CONFIRMATION
                    </div>

                    <p class="delete-confirmation-text">
                        You are about to permanently delete:
                    </p>

                    <div
                        class="delete-asn-resource"
                        id="deleteAsnResourceName"
                    >
                        -
                    </div>

                    <p class="delete-confirmation-warning">
                        This action cannot be undone. Please make sure this
                        ASN is no longer required before continuing.
                    </p>

                </div>


                <div class="delete-asn-warning">

                    <strong>Warning:</strong>

                    Deleting this ASN may affect related network resources,
                    interfaces, and assignments.

                </div>

            </div>


            {{-- FOOTER --}}
            <div class="delete-asn-footer">

                <button
                    type="button"
                    class="delete-asn-cancel"
                    data-close-modal="deleteAsnModal"
                >
                    Cancel
                </button>

                <form
                    id="deleteAsnForm"
                    method="POST"
                    class="delete-asn-confirm-form"
                >

                    @csrf
                    @method('DELETE')

                    <button
                        type="submit"
                        class="delete-asn-confirm-btn"
                    >
                        Delete ASN
                    </button>

                </form>

            </div>

        </div>

    </dialog>

@endsection


@push('scripts')
    @vite('resources/js/asns.js')
@endpush
