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

    @can('vpns.create')
    <button

        type="button"

        class="topbar-action-primary"

        id="openAddVpnModal"

    >

        + Add VPN

    </button>
    @endcan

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

                                    @can('vpns.edit')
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
                                    @endcan

                                    {{-- DELETE --}}

                                    @can('vpns.delete')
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
                                    @endcan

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
@can('vpns.create')
<dialog id="addVpnModal" class="netasset-form-modal">
    <div class="netasset-form-modal__content">
        <header class="netasset-form-modal__header">
            <div>
                <div class="netasset-form-modal__eyebrow">Virtual Resources / VPNs / Create</div>
                <h2 class="netasset-form-modal__title">Add Virtual Private Network</h2>
                <p class="netasset-form-modal__description">Create a new VPN configuration and resource allocation.</p>
            </div>
            <button type="button" class="netasset-modal__close" data-close-modal="addVpnModal" aria-label="Close">×</button>
        </header>

        <form action="{{ route('vpns.store') }}" method="POST" id="addVpnForm">
            @csrf
            <div class="netasset-form-modal__body">
                <section class="router-form-section">
                    <h3 class="router-form-section-title">Core Information</h3>
                    <div class="router-form-grid">
                        <div class="router-form-field">
                            <label for="add_name">VPN Name</label>
                            <input class="netasset-form-modal__input" type="text" id="add_name" name="name" value="{{ old('name') }}" placeholder="e.g. VPN-JAKARTA-01" required>
                        </div>
                        <div class="router-form-field">
                            <label for="add_vpn_type">VPN Type</label>
                            <input class="netasset-form-modal__input" type="text" id="add_vpn_type" name="vpn_type" value="{{ old('vpn_type') }}" placeholder="e.g. IPsec">
                        </div>
                        <div class="router-form-field">
                            <label for="add_endpoint">Endpoint</label>
                            <input class="netasset-form-modal__input" type="text" id="add_endpoint" name="endpoint" value="{{ old('endpoint') }}" placeholder="e.g. 203.0.113.10">
                        </div>
                        <div class="router-form-field">
                            <label for="add_peer">Peer</label>
                            <input class="netasset-form-modal__input" type="text" id="add_peer" name="peer" value="{{ old('peer') }}" placeholder="e.g. 198.51.100.10">
                        </div>
                        <div class="router-form-field">
                            <label for="add_status">Status</label>
                            <select class="netasset-form-modal__select" id="add_status" name="status" required>
                                <option value="active" {{ old('status', 'active') === 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                                <option value="disabled" {{ old('status') === 'disabled' ? 'selected' : '' }}>Disabled</option>
                            </select>
                        </div>
                    </div>
                </section>

                <section class="router-form-section">
                    <h3 class="router-form-section-title">Description</h3>
                    <div class="router-form-field">
                        <label for="add_description">Description</label>
                        <textarea class="netasset-form-modal__textarea" id="add_description" name="description" rows="4" placeholder="Describe this VPN...">{{ old('description') }}</textarea>
                    </div>
                </section>

                <section class="router-form-section">
                    <h3 class="router-form-section-title">Notes</h3>
                    <div class="router-form-field">
                        <label for="add_notes">Notes</label>
                        <textarea class="netasset-form-modal__textarea" id="add_notes" name="notes" rows="4" placeholder="Additional notes...">{{ old('notes') }}</textarea>
                    </div>
                </section>
            </div>

            <footer class="netasset-form-modal__footer">
                <button type="button" class="netasset-modal__secondary-btn" data-close-modal="addVpnModal">Cancel</button>
                <button type="submit" class="netasset-modal__primary-btn">Create VPN</button>
            </footer>
        </form>
    </div>
</dialog>
@endcan

{{-- =============================================================
     VIEW VPN MODAL
============================================================= --}}
<dialog id="viewVpnModal" class="netasset-view-modal">
    <div class="netasset-view-modal__content">
        <header class="netasset-view-modal__header">
            <div>
                <div class="netasset-form-modal__eyebrow">Virtual Resources / VPNs / View</div>
                <h2 class="netasset-view-modal__title">Virtual Private Network Details</h2>
                <p class="netasset-view-modal__description">VPN configuration and resource details.</p>
            </div>
            <button type="button" class="netasset-modal__close" data-close-modal="viewVpnModal" aria-label="Close">×</button>
        </header>

        <div class="netasset-view-modal__body">
            <section class="router-detail-section">
                <h3 class="router-detail-section-title">Core Information</h3>
                <div class="router-detail-grid">
                    <div><span>VPN Name</span><strong id="view_vpn_name">-</strong></div>
                    <div><span>VPN Type</span><strong id="view_vpn_type">-</strong></div>
                    <div><span>Status</span><strong id="view_vpn_status">-</strong></div>
                    <div><span>Asset</span><strong id="view_vpn_asset">-</strong></div>
                </div>
            </section>
            <section class="router-detail-section">
                <h3 class="router-detail-section-title">Network Information</h3>
                <div class="router-detail-grid">
                    <div><span>Endpoint</span><strong id="view_vpn_endpoint">-</strong></div>
                    <div><span>Peer</span><strong id="view_vpn_peer">-</strong></div>
                </div>
            </section>
            <section class="router-detail-section">
                <h3 class="router-detail-section-title">Description</h3>
                <p id="view_vpn_description">-</p>
            </section>
            <section class="router-detail-section">
                <h3 class="router-detail-section-title">Notes</h3>
                <p id="view_vpn_notes">-</p>
            </section>
        </div>

        <footer class="netasset-view-modal__footer">
            <button type="button" class="netasset-modal__secondary-btn" data-close-modal="viewVpnModal">Close</button>
        </footer>
    </div>
</dialog>

{{-- =============================================================
     EDIT VPN MODAL
============================================================= --}}
@can('vpns.edit')
<dialog id="editVpnModal" class="netasset-form-modal">
    <div class="netasset-form-modal__content">
        <header class="netasset-form-modal__header">
            <div>
                <div class="netasset-form-modal__eyebrow">Virtual Resources / VPNs / Edit</div>
                <h2 class="netasset-form-modal__title">Edit Virtual Private Network</h2>
                <p class="netasset-form-modal__description">Update VPN configuration and resource details.</p>
            </div>
            <button type="button" class="netasset-modal__close" data-close-modal="editVpnModal" aria-label="Close">×</button>
        </header>

        <form method="POST" id="editVpnForm">
            @csrf
            @method('PUT')
            <div class="netasset-form-modal__body">
                <section class="router-form-section">
                    <h3 class="router-form-section-title">Core Information</h3>
                    <div class="router-form-grid">
                        <div class="router-form-field">
                            <label for="edit_name">VPN Name</label>
                            <input class="netasset-form-modal__input" type="text" id="edit_name" name="name" required>
                        </div>
                        <div class="router-form-field">
                            <label for="edit_vpn_type">VPN Type</label>
                            <input class="netasset-form-modal__input" type="text" id="edit_vpn_type" name="vpn_type" placeholder="e.g. IPsec">
                        </div>
                        <div class="router-form-field">
                            <label for="edit_endpoint">Endpoint</label>
                            <input class="netasset-form-modal__input" type="text" id="edit_endpoint" name="endpoint" placeholder="e.g. 203.0.113.10">
                        </div>
                        <div class="router-form-field">
                            <label for="edit_peer">Peer</label>
                            <input class="netasset-form-modal__input" type="text" id="edit_peer" name="peer" placeholder="e.g. 198.51.100.10">
                        </div>
                        <div class="router-form-field">
                            <label for="edit_status">Status</label>
                            <select class="netasset-form-modal__select" id="edit_status" name="status" required>
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                                <option value="disabled">Disabled</option>
                            </select>
                        </div>
                    </div>
                </section>
                <section class="router-form-section">
                    <h3 class="router-form-section-title">Description</h3>
                    <div class="router-form-field">
                        <label for="edit_description">Description</label>
                        <textarea class="netasset-form-modal__textarea" id="edit_description" name="description" rows="4" placeholder="Describe this VPN..."></textarea>
                    </div>
                </section>
                <section class="router-form-section">
                    <h3 class="router-form-section-title">Notes</h3>
                    <div class="router-form-field">
                        <label for="edit_notes">Notes</label>
                        <textarea class="netasset-form-modal__textarea" id="edit_notes" name="notes" rows="4" placeholder="Additional notes..."></textarea>
                    </div>
                </section>
            </div>
            <footer class="netasset-form-modal__footer">
                <button type="button" class="netasset-modal__secondary-btn" data-close-modal="editVpnModal">Cancel</button>
                <button type="submit" class="netasset-modal__primary-btn">Update VPN</button>
            </footer>
        </form>
    </div>
</dialog>
@endcan

{{-- =============================================================
     DELETE VPN MODAL
============================================================= --}}
@can('vpns.delete')
<dialog id="deleteVpnModal" class="netasset-delete-modal">
    <div class="netasset-delete-modal__content">
        <header class="netasset-delete-modal__header">
            <div>
                <h2 class="netasset-delete-modal__title">Delete Virtual Private Network</h2>
                <p class="netasset-delete-modal__description">Confirm that you want to permanently delete this VPN.</p>
            </div>
            <button type="button" class="netasset-delete-modal__close" data-close-modal="deleteVpnModal" aria-label="Close">×</button>
        </header>
        <div class="netasset-delete-modal__body">
            <div class="netasset-delete-modal__warning">
                <h3 class="netasset-delete-modal__warning-title">Delete Confirmation</h3>
                <p class="netasset-delete-modal__warning-text">You are about to permanently delete this VPN:</p>
                <div class="netasset-delete-modal__target" id="deleteVpnName">-</div>
                <p class="netasset-delete-modal__warning-description">This action cannot be undone. All configuration information associated with this VPN will be permanently removed.</p>
            </div>
            <div class="netasset-delete-modal__confirm-note"><strong>Warning:</strong> Make sure this VPN is no longer required before continuing.</div>
        </div>
        <footer class="netasset-delete-modal__footer">
            <button type="button" class="netasset-delete-modal__cancel" data-close-modal="deleteVpnModal">Cancel</button>
            <form id="deleteVpnConfirmForm" method="POST" class="delete-vpn-confirm-form">
                @csrf
                @method('DELETE')
                <button type="submit" class="netasset-delete-modal__confirm">Delete VPN</button>
            </form>
        </footer>
    </div>
</dialog>
@endcan

@endsection

@push('scripts')
    @vite('resources/js/vpns.js')
@endpush
