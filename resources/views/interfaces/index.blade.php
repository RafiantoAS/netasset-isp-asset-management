@extends('layouts.app')

@section('title', 'Interfaces')

@push('styles')
    @vite('resources/css/interfaces.css')
@endpush

@section('breadcrumb')
    <span>Network Resources</span>
    <span class="breadcrumb-separator">/</span>
    <span>Interfaces</span>
@endsection

@section('topbar_title')
    Interfaces
@endsection

@section('topbar_subtitle')
    Manage network interface configurations and connectivity.
@endsection

@section('topbar_actions')
    <button
        type="button"
        class="topbar-action-primary"
        id="openAddInterfaceModal"
    >
        + Add Interface
    </button>
@endsection


@section('content')

<div class="interfaces-page">

    {{-- MAIN CARD --}}
    <div class="interface-main-card">

        {{-- TOOLBAR --}}
        <div class="interface-toolbar">

            <input
                type="text"
                id="interfaceSearch"
                class="search-input"
                placeholder="Search interfaces..."
            >

            <select
                id="interfaceStatusFilter"
                class="filter-select"
            >
                <option value="">All Status</option>
                <option value="up">Up</option>
                <option value="down">Down</option>
                <option value="disabled">Disabled</option>
            </select>

        </div>


        {{-- STAT CARDS --}}
        <div class="interface-stats">

            <div class="stat-card">
                <div class="stat-label">
                    TOTAL INTERFACES
                </div>

                <div class="stat-value">
                    {{ $totalInterfaces }}
                </div>
            </div>


            <div class="stat-card">
                <div class="stat-label">
                    UP INTERFACES
                </div>

                <div class="stat-value">
                    {{ $upInterfaces }}
                </div>
            </div>


            <div class="stat-card">
                <div class="stat-label">
                    DOWN INTERFACES
                </div>

                <div class="stat-value">
                    {{ $downInterfaces }}
                </div>
            </div>


            <div class="stat-card">
                <div class="stat-label">
                    DISABLED INTERFACES
                </div>

                <div class="stat-value">
                    {{ $disabledInterfaces }}
                </div>
            </div>

        </div>


        {{-- TABLE --}}
        <div class="table-wrapper">

            <table class="interface-table">

                <thead>
                    <tr>
                        <th>NAME</th>
                        <th>TYPE</th>
                        <th>MAC ADDRESS</th>
                        <th>MTU</th>
                        <th>STATUS</th>
                        <th>ACTIONS</th>
                    </tr>
                </thead>

                <tbody id="interfaceTableBody">

                    @forelse($interfaces as $interface)

                        <tr
                            data-status="{{ $interface->status }}"
                            data-search="{{ strtolower(
                                $interface->name . ' ' .
                                ($interface->type ?? '') . ' ' .
                                ($interface->mac_address ?? '') . ' ' .
                                ($interface->description ?? '')
                            ) }}"
                        >

                            <td>
                                <div class="interface-name">
                                    {{ $interface->name }}
                                </div>

                                @if($interface->description)
                                    <div class="interface-description">
                                        {{ $interface->description }}
                                    </div>
                                @endif
                            </td>


                            <td>
                                <span class="technical-value">
                                    {{ $interface->type ?? '-' }}
                                </span>
                            </td>


                            <td>
                                <span class="technical-value">
                                    {{ $interface->mac_address ?? '-' }}
                                </span>
                            </td>


                            <td>
                                <span class="technical-value">
                                    {{ $interface->mtu ?? '-' }}
                                </span>
                            </td>


                            <td>
                                <span
                                    class="status-badge status-{{ $interface->status }}"
                                >
                                    {{ strtoupper($interface->status) }}
                                </span>
                            </td>


                            <td>
                                <div class="action-buttons">

                                  <button
    type="button"
    class="action-btn action-view"
    data-action="view"
    data-id="{{ $interface->id }}"
    data-name="{{ $interface->name }}"
    data-type="{{ $interface->type ?? '' }}"
    data-mac="{{ $interface->mac_address ?? '' }}"
    data-mtu="{{ $interface->mtu ?? '' }}"
    data-status="{{ $interface->status }}"
    data-description="{{ $interface->description ?? '' }}"
    data-notes="{{ $interface->notes ?? '' }}"
    data-asset="{{ $interface->asset_id ?? '' }}"
>
    View
</button>

                                  <button
    type="button"
    class="action-btn action-edit"
    data-action="edit"
    data-id="{{ $interface->id }}"
    data-name="{{ $interface->name }}"
    data-type="{{ $interface->type ?? '' }}"
    data-mac="{{ $interface->mac_address ?? '' }}"
    data-mtu="{{ $interface->mtu ?? '' }}"
    data-status="{{ $interface->status }}"
    data-description="{{ $interface->description ?? '' }}"
    data-notes="{{ $interface->notes ?? '' }}"
>
    Edit
</button>

                                    <form
                                        action="{{ route('interfaces.destroy', $interface) }}"
                                        method="POST"
                                        class="delete-interface-form"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
    type="submit"
    class="action-btn action-delete"
    data-name="{{ $interface->name }}"
>
    Delete
</button>
                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr id="emptyInterfaceRow">
                            <td colspan="6">
                                <div class="interface-empty-state">
                                    No Interfaces found.
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- FOOTER --}}
        <div class="table-footer">

            <span id="interfaceResultCount">
                Showing {{ $interfaces->count() }} Interface(s)
            </span>

        </div>

    </div>

</div>

{{-- ========================================================= --}}
{{-- ADD INTERFACE MODAL --}}
{{-- ========================================================= --}}

<dialog
    id="addInterfaceModal"
    class="interface-modal"
>

    <div class="interface-modal-content">

        <div class="interface-modal-header">

            <div>
                <h2>Add Interface</h2>

                <p>
                    Create a new network interface configuration.
                </p>
            </div>

            <button
                type="button"
                class="modal-close"
                data-close-modal="addInterfaceModal"
            >
                ×
            </button>

        </div>


        <form
            action="{{ route('interfaces.store') }}"
            method="POST"
        >

            @csrf


            {{-- CORE INFORMATION --}}
            <div class="modal-form-section">

                <div class="modal-section-title">
                    CORE INFORMATION
                </div>


                <div class="modal-form-grid">

                    <div class="modal-form-group">

                        <label for="add_name">
                            Interface Name
                        </label>

                        <input
                            type="text"
                            id="add_name"
                            name="name"
                            placeholder="e.g. GigabitEthernet0/1"
                            required
                        >

                    </div>


                    <div class="modal-form-group">

                        <label for="add_type">
                            Type
                        </label>

                        <input
                            type="text"
                            id="add_type"
                            name="type"
                            placeholder="e.g. Ethernet"
                        >

                    </div>


                    <div class="modal-form-group">

                        <label for="add_mac_address">
                            MAC Address
                        </label>

                        <input
                            type="text"
                            id="add_mac_address"
                            name="mac_address"
                            placeholder="00:11:22:33:44:55"
                        >

                    </div>


                    <div class="modal-form-group">

                        <label for="add_mtu">
                            MTU
                        </label>

                        <input
                            type="number"
                            id="add_mtu"
                            name="mtu"
                            value="1500"
                            min="576"
                            max="9216"
                        >

                    </div>


                    <div class="modal-form-group modal-full-width">

                        <label for="add_status">
                            Status
                        </label>

                        <select
                            id="add_status"
                            name="status"
                            required
                        >
                            <option value="up">
                                Up
                            </option>

                            <option value="down">
                                Down
                            </option>

                            <option value="disabled">
                                Disabled
                            </option>
                        </select>

                    </div>

                </div>

            </div>


            {{-- DESCRIPTION --}}
            <div class="modal-form-section">

                <div class="modal-section-title">
                    DESCRIPTION
                </div>

                <div class="modal-form-group">

                    <label for="add_description">
                        Description
                    </label>

                    <textarea
                        id="add_description"
                        name="description"
                        rows="4"
                        placeholder="Describe this interface..."
                    ></textarea>

                </div>

            </div>


            {{-- NOTES --}}
            <div class="modal-form-section">

                <div class="modal-section-title">
                    NOTES
                </div>

                <div class="modal-form-group">

                    <label for="add_notes">
                        Notes
                    </label>

                    <textarea
                        id="add_notes"
                        name="notes"
                        rows="4"
                        placeholder="Additional notes..."
                    ></textarea>

                </div>

            </div>


            {{-- FOOTER --}}
            <div class="interface-modal-footer">

                <button
                    type="button"
                    class="action-btn"
                    data-close-modal="addInterfaceModal"
                >
                    Cancel
                </button>

                <button
                    type="submit"
                    class="primary-btn"
                >
                    Create Interface
                </button>

            </div>

        </form>

    </div>

</dialog>



{{-- ========================================================= --}}
{{-- EDIT INTERFACE MODAL --}}
{{-- ========================================================= --}}

<dialog
    id="editInterfaceModal"
    class="interface-modal"
>

    <div class="interface-modal-content">

        <div class="interface-modal-header">

            <div>
                <h2>Edit Interface</h2>

                <p>
                    Update network interface configuration.
                </p>
            </div>

            <button
                type="button"
                class="modal-close"
                data-close-modal="editInterfaceModal"
            >
                ×
            </button>

        </div>


        <form
            id="editInterfaceForm"
            method="POST"
        >

            @csrf
            @method('PUT')


            <div class="modal-form-section">

                <div class="modal-section-title">
                    CORE INFORMATION
                </div>


                <div class="modal-form-grid">

                    <div class="modal-form-group">

                        <label for="edit_name">
                            Interface Name
                        </label>

                        <input
                            type="text"
                            id="edit_name"
                            name="name"
                            required
                        >

                    </div>


                    <div class="modal-form-group">

                        <label for="edit_type">
                            Type
                        </label>

                        <input
                            type="text"
                            id="edit_type"
                            name="type"
                        >

                    </div>


                    <div class="modal-form-group">

                        <label for="edit_mac_address">
                            MAC Address
                        </label>

                        <input
                            type="text"
                            id="edit_mac_address"
                            name="mac_address"
                        >

                    </div>


                    <div class="modal-form-group">

                        <label for="edit_mtu">
                            MTU
                        </label>

                        <input
                            type="number"
                            id="edit_mtu"
                            name="mtu"
                            min="576"
                            max="9216"
                        >

                    </div>


                    <div class="modal-form-group modal-full-width">

                        <label for="edit_status">
                            Status
                        </label>

                        <select
                            id="edit_status"
                            name="status"
                            required
                        >
                            <option value="up">
                                Up
                            </option>

                            <option value="down">
                                Down
                            </option>

                            <option value="disabled">
                                Disabled
                            </option>
                        </select>

                    </div>

                </div>

            </div>


            <div class="modal-form-section">

                <div class="modal-section-title">
                    DESCRIPTION
                </div>

                <div class="modal-form-group">

                    <label for="edit_description">
                        Description
                    </label>

                    <textarea
                        id="edit_description"
                        name="description"
                        rows="4"
                    ></textarea>

                </div>

            </div>


            <div class="modal-form-section">

                <div class="modal-section-title">
                    NOTES
                </div>

                <div class="modal-form-group">

                    <label for="edit_notes">
                        Notes
                    </label>

                    <textarea
                        id="edit_notes"
                        name="notes"
                        rows="4"
                    ></textarea>

                </div>

            </div>


            <div class="interface-modal-footer">

                <button
                    type="button"
                    class="action-btn"
                    data-close-modal="editInterfaceModal"
                >
                    Cancel
                </button>

                <button
                    type="submit"
                    class="primary-btn"
                >
                    Update Interface
                </button>

            </div>

        </form>

    </div>

</dialog>



{{-- ========================================================= --}}
{{-- VIEW INTERFACE MODAL --}}
{{-- ========================================================= --}}

<dialog
    id="viewInterfaceModal"
    class="interface-modal"
>

    <div class="interface-modal-content">

        {{-- HEADER --}}
        <div class="interface-modal-header">

            <div>
                <h2>Interface Details</h2>

                <p>
                    Network interface configuration and connectivity details.
                </p>
            </div>

            <button
                type="button"
                class="modal-close"
                data-close-modal="viewInterfaceModal"
            >
                ×
            </button>

        </div>


        {{-- ================================================= --}}
        {{-- SCROLLABLE BODY --}}
        {{-- ================================================= --}}

        <div class="interface-view-body">

            {{-- CORE INFORMATION --}}
            <div class="modal-detail-section">

                <div class="modal-section-title">
                    CORE INFORMATION
                </div>

                <div class="modal-detail-grid">

                    <div class="modal-detail-item">

                        <div class="modal-detail-label">
                            Interface Name
                        </div>

                        <div
                            class="modal-detail-value"
                            id="view_name"
                        >
                            -
                        </div>

                    </div>


                    <div class="modal-detail-item">

                        <div class="modal-detail-label">
                            Type
                        </div>

                        <div
                            class="modal-detail-value"
                            id="view_type"
                        >
                            -
                        </div>

                    </div>


                    <div class="modal-detail-item">

                        <div class="modal-detail-label">
                            Status
                        </div>

                        <div
                            class="modal-detail-value"
                            id="view_status"
                        >
                            -
                        </div>

                    </div>


                    <div class="modal-detail-item">

                        <div class="modal-detail-label">
                            MTU
                        </div>

                        <div
                            class="modal-detail-value technical-value"
                            id="view_mtu"
                        >
                            -
                        </div>

                    </div>

                </div>

            </div>


            {{-- NETWORK INFORMATION --}}
            <div class="modal-detail-section">

                <div class="modal-section-title">
                    NETWORK INFORMATION
                </div>

                <div class="modal-detail-grid">

                    <div class="modal-detail-item">

                        <div class="modal-detail-label">
                            MAC Address
                        </div>

                        <div
                            class="modal-detail-value technical-value"
                            id="view_mac"
                        >
                            -
                        </div>

                    </div>


                    <div class="modal-detail-item">

                        <div class="modal-detail-label">
                            Asset ID
                        </div>

                        <div
                            class="modal-detail-value technical-value"
                            id="view_asset"
                        >
                            -
                        </div>

                    </div>

                </div>

            </div>


            {{-- DESCRIPTION --}}
            <div class="modal-detail-section">

                <div class="modal-section-title">
                    DESCRIPTION
                </div>

                <div
                    class="modal-detail-text"
                    id="view_description"
                >
                    -
                </div>

            </div>


            {{-- NOTES --}}
            <div class="modal-detail-section">

                <div class="modal-section-title">
                    NOTES
                </div>

                <div
                    class="modal-detail-text"
                    id="view_notes"
                >
                    -
                </div>

            </div>

        </div>


        {{-- ================================================= --}}
        {{-- FOOTER --}}
        {{-- ================================================= --}}

        <div class="interface-modal-footer">

            <button
                type="button"
                class="action-btn"
                data-close-modal="viewInterfaceModal"
            >
                Close
            </button>

        </div>

    </div>

</dialog>


{{-- ========================================================= --}}
{{-- DELETE INTERFACE MODAL --}}
{{-- ========================================================= --}}

<dialog
    id="deleteInterfaceModal"
    class="delete-interface-modal"
>

    <div class="delete-interface-card">

        {{-- HEADER --}}
        <div class="delete-interface-header">

            <div>
                <h2>Delete Interface</h2>

                <p>
                    Confirm that you want to delete this interface.
                </p>
            </div>

            <button
                type="button"
                class="delete-interface-close"
                data-close-modal="deleteInterfaceModal"
                aria-label="Close"
            >
                ×
            </button>

        </div>


        {{-- BODY --}}
        <div class="delete-interface-body">

            <div class="delete-confirmation-box">

                <div class="delete-confirmation-title">
                    DELETE CONFIRMATION
                </div>

                <p class="delete-confirmation-text">
                    You are about to permanently delete:
                </p>

                <div
                    class="delete-interface-resource"
                    id="deleteInterfaceName"
                >
                    -
                </div>

                <p class="delete-confirmation-warning">
                    This action cannot be undone. Please make sure this
                    interface is no longer required before continuing.
                </p>

            </div>


            <div class="delete-interface-warning">
                <strong>Warning:</strong>
                Deleting this interface is a permanent action.
            </div>

        </div>


        {{-- FOOTER --}}
        <div class="delete-interface-footer">

            <button
                type="button"
                class="delete-interface-cancel"
                data-close-modal="deleteInterfaceModal"
            >
                Cancel
            </button>


            <form
                id="deleteInterfaceConfirmForm"
                method="POST"
                class="delete-interface-confirm-form"
            >
                @csrf
                @method('DELETE')

                <button
                    type="submit"
                    class="delete-interface-confirm-btn"
                >
                    Delete Interface
                </button>
            </form>

        </div>

    </div>

</dialog>



@endsection


@push('scripts')
    @vite('resources/js/interfaces.js')
@endpush
