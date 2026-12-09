@extends('layouts.app')

@section('title', 'Interfaces')

@push('styles')

    @vite('resources/css/interfaces.css')

@endpush


@push('styles')
<style>
    /* Interface CRUD modal: compact form spacing while preserving the shared modal shell. */
    dialog.netasset-form-modal .interface-modal-form-body {
        padding: 16px 24px 0;
    }

    dialog.netasset-form-modal .interface-modal-form {
        display: flex;
        flex: 1 1 auto;
        flex-direction: column;
        min-height: 0;
        overflow: hidden;
    }

    dialog.netasset-form-modal .interface-modal-form-body {
        flex: 1 1 auto;
        min-height: 0;
        overflow-y: auto;
        overflow-x: hidden;
    }

    dialog.netasset-form-modal .interface-modal-form-body .router-form-section {
        padding: 12px 0 14px;
    }

    dialog.netasset-form-modal .interface-modal-form-body .router-form-section-title {
        margin-bottom: 10px;
    }

    dialog.netasset-form-modal .interface-modal-form-body .router-form-grid {
        gap: 12px;
    }

    dialog.netasset-form-modal .interface-modal-form-body .router-form-field textarea {
        min-height: 64px;
        height: 64px;
        resize: vertical;
    }

    dialog.netasset-form-modal .interface-modal-form-body .netasset-form-modal__footer {
        margin: 14px -24px 0;
        padding: 12px 24px;
    }

    @media (max-width: 640px) {
        dialog.netasset-form-modal .interface-modal-form-body {
            padding: 14px 16px 0;
        }

        dialog.netasset-form-modal .interface-modal-form-body .router-form-grid {
            grid-template-columns: minmax(0, 1fr);
        }

        dialog.netasset-form-modal .interface-modal-form-body .netasset-form-modal__footer {
            margin-right: -16px;
            margin-left: -16px;
            padding-right: 16px;
            padding-left: 16px;
        }
    }
</style>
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
    @can('interfaces.create')

    <button

        type="button"

        class="topbar-action-primary"

        id="openAddInterfaceModal"

    >

        + Add Interface

    </button>
    @endcan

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

                                  @can('interfaces.edit')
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
                                  @endcan

                                  @can('interfaces.delete')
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
                                  @endcan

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

{{-- ========================================================= --}}
{{-- ADD INTERFACE MODAL --}}
{{-- ========================================================= --}}
@can('interfaces.create')
<dialog id="addInterfaceModal" class="netasset-form-modal">
    <div class="netasset-form-modal__content">
        <header class="netasset-form-modal__header">
            <div>
                <p class="netasset-form-modal__eyebrow">NETWORK RESOURCES</p>
                <h2 class="netasset-form-modal__title">Add Interface</h2>
                <p class="netasset-form-modal__description">Create a new network interface configuration.</p>
            </div>
            <button type="button" class="netasset-modal__close" data-close-modal="addInterfaceModal" aria-label="Close dialog">×</button>
        </header>

        <form class="interface-modal-form" action="{{ route('interfaces.store') }}" method="POST">
                <div class="netasset-form-modal__body interface-modal-form-body">
                @csrf
                <div class="router-form-grid">
                    <section class="router-form-section">
                        <h3 class="router-form-section-title">Core Information</h3>
                        <div class="router-form-grid">
                            <div class="router-form-field">
                                <label for="add_name">Interface Name</label>
                                <input type="text" id="add_name" name="name" placeholder="e.g. GigabitEthernet0/1" required>
                            </div>
                            <div class="router-form-field">
                                <label for="add_type">Type</label>
                                <input type="text" id="add_type" name="type" placeholder="e.g. Ethernet">
                            </div>
                            <div class="router-form-field">
                                <label for="add_mac_address">MAC Address</label>
                                <input type="text" id="add_mac_address" name="mac_address" placeholder="00:11:22:33:44:55">
                            </div>
                            <div class="router-form-field">
                                <label for="add_mtu">MTU</label>
                                <input type="number" id="add_mtu" name="mtu" value="1500" min="576" max="9216">
                            </div>
                            <div class="router-form-field" style="grid-column: 1 / -1;">
                                <label for="add_status">Status</label>
                                <select id="add_status" name="status" required>
                                    <option value="up">Up</option>
                                    <option value="down">Down</option>
                                    <option value="disabled">Disabled</option>
                                </select>
                            </div>
                        </div>
                    </section>

                    <section class="router-form-section">
                        <h3 class="router-form-section-title">Description</h3>
                        <div class="router-form-field">
                            <label for="add_description">Description</label>
                            <textarea id="add_description" name="description" rows="2" placeholder="Describe this interface..."></textarea>
                        </div>
                    </section>

                    <section class="router-form-section">
                        <h3 class="router-form-section-title">Notes</h3>
                        <div class="router-form-field">
                            <label for="add_notes">Notes</label>
                            <textarea id="add_notes" name="notes" rows="2" placeholder="Additional notes..."></textarea>
                        </div>
                    </section>
                </div>
                </div>
                <footer class="netasset-form-modal__footer">
                    <button type="button" class="netasset-modal__secondary-btn" data-close-modal="addInterfaceModal">Cancel</button>
                    <button type="submit" class="netasset-modal__primary-btn">Create Interface</button>
                </footer>
            </form>
    </div>
</dialog>
@endcan

{{-- ========================================================= --}}
{{-- EDIT INTERFACE MODAL --}}
{{-- ========================================================= --}}
@can('interfaces.edit')
<dialog id="editInterfaceModal" class="netasset-form-modal">
    <div class="netasset-form-modal__content">
        <header class="netasset-form-modal__header">
            <div>
                <p class="netasset-form-modal__eyebrow">NETWORK RESOURCES</p>
                <h2 class="netasset-form-modal__title">Edit Interface</h2>
                <p class="netasset-form-modal__description">Update network interface configuration.</p>
            </div>
            <button type="button" class="netasset-modal__close" data-close-modal="editInterfaceModal" aria-label="Close dialog">×</button>
        </header>

        <form id="editInterfaceForm" class="interface-modal-form" method="POST">
                <div class="netasset-form-modal__body interface-modal-form-body">
                @csrf
                @method('PUT')
                <div class="router-form-grid">
                    <section class="router-form-section">
                        <h3 class="router-form-section-title">Core Information</h3>
                        <div class="router-form-grid">
                            <div class="router-form-field">
                                <label for="edit_name">Interface Name</label>
                                <input type="text" id="edit_name" name="name" required>
                            </div>
                            <div class="router-form-field">
                                <label for="edit_type">Type</label>
                                <input type="text" id="edit_type" name="type">
                            </div>
                            <div class="router-form-field">
                                <label for="edit_mac_address">MAC Address</label>
                                <input type="text" id="edit_mac_address" name="mac_address">
                            </div>
                            <div class="router-form-field">
                                <label for="edit_mtu">MTU</label>
                                <input type="number" id="edit_mtu" name="mtu" min="576" max="9216">
                            </div>
                            <div class="router-form-field" style="grid-column: 1 / -1;">
                                <label for="edit_status">Status</label>
                                <select id="edit_status" name="status" required>
                                    <option value="up">Up</option>
                                    <option value="down">Down</option>
                                    <option value="disabled">Disabled</option>
                                </select>
                            </div>
                        </div>
                    </section>

                    <section class="router-form-section">
                        <h3 class="router-form-section-title">Description</h3>
                        <div class="router-form-field">
                            <label for="edit_description">Description</label>
                            <textarea id="edit_description" name="description" rows="2"></textarea>
                        </div>
                    </section>

                    <section class="router-form-section">
                        <h3 class="router-form-section-title">Notes</h3>
                        <div class="router-form-field">
                            <label for="edit_notes">Notes</label>
                            <textarea id="edit_notes" name="notes" rows="2"></textarea>
                        </div>
                    </section>
                </div>
                </div>
                <footer class="netasset-form-modal__footer">
                    <button type="button" class="netasset-modal__secondary-btn" data-close-modal="editInterfaceModal">Cancel</button>
                    <button type="submit" class="netasset-modal__primary-btn">Update Interface</button>
                </footer>
            </form>
    </div>
</dialog>
@endcan

{{-- ========================================================= --}}
{{-- VIEW INTERFACE MODAL --}}
{{-- ========================================================= --}}
<dialog id="viewInterfaceModal" class="netasset-view-modal">
    <div class="netasset-view-modal__content">
        <header class="netasset-view-modal__header">
            <div>
                <h2 class="netasset-view-modal__title">Interface Details</h2>
                <p class="netasset-view-modal__description">Network interface configuration and connectivity details.</p>
            </div>
            <button type="button" class="netasset-modal__close" data-close-modal="viewInterfaceModal" aria-label="Close dialog">×</button>
        </header>

        <div class="netasset-view-modal__body">
            <div class="netasset-view-modal__detail-grid">
                <section class="router-detail-section">
                    <h3 class="router-detail-section-title">Core Information</h3>
                    <div class="router-detail-grid">
                        <div><span>Interface Name</span><strong id="view_name">-</strong></div>
                        <div><span>Type</span><strong id="view_type">-</strong></div>
                        <div><span>Status</span><strong id="view_status">-</strong></div>
                        <div><span>MTU</span><strong id="view_mtu">-</strong></div>
                    </div>
                </section>
                <section class="router-detail-section">
                    <h3 class="router-detail-section-title">Network Information</h3>
                    <div class="router-detail-grid">
                        <div><span>MAC Address</span><strong id="view_mac">-</strong></div>
                        <div><span>Asset ID</span><strong id="view_asset">-</strong></div>
                    </div>
                </section>
                <section class="router-detail-section">
                    <h3 class="router-detail-section-title">Description</h3>
                    <p id="view_description">-</p>
                </section>
                <section class="router-detail-section">
                    <h3 class="router-detail-section-title">Notes</h3>
                    <p id="view_notes">-</p>
                </section>
            </div>
        </div>

        <footer class="netasset-view-modal__footer">
            <button type="button" class="netasset-modal__secondary-btn" data-close-modal="viewInterfaceModal">Close</button>
        </footer>
    </div>
</dialog>

{{-- ========================================================= --}}
{{-- DELETE INTERFACE MODAL --}}
{{-- ========================================================= --}}
@can('interfaces.delete')
<dialog id="deleteInterfaceModal" class="netasset-delete-modal">
    <div class="netasset-delete-modal__content">
        <header class="netasset-delete-modal__header">
            <div>
                <h2 class="netasset-delete-modal__title">Delete Interface</h2>
                <p class="netasset-delete-modal__description">Confirm that you want to delete this interface.</p>
            </div>
            <button type="button" class="netasset-modal__close" data-close-modal="deleteInterfaceModal" aria-label="Close dialog">×</button>
        </header>

        <div class="netasset-delete-modal__body">
            <div class="netasset-delete-modal__warning">
                <h3 class="netasset-delete-modal__warning-title">Delete Confirmation</h3>
                <p class="netasset-delete-modal__warning-text">You are about to permanently delete this interface:</p>
                <div class="netasset-delete-modal__target" id="deleteInterfaceName">-</div>
                <p class="netasset-delete-modal__warning-description">This action cannot be undone. Make sure this interface is no longer required before continuing.</p>
            </div>
            <div class="netasset-delete-modal__confirm-note">Deleting an interface is permanent. Please verify the selected interface before confirming.</div>
        </div>

        <footer class="netasset-delete-modal__footer">
            <button type="button" class="netasset-delete-modal__cancel" data-close-modal="deleteInterfaceModal">Cancel</button>
            <form id="deleteInterfaceConfirmForm" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit" class="netasset-delete-modal__confirm">Delete Interface</button>
            </form>
        </footer>
    </div>
</dialog>
@endcan

@endsection

@push('scripts')

    @vite('resources/js/interfaces.js')

@endpush
