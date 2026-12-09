@extends('layouts.app')

@section('title', 'Providers')

@push('styles')

    @vite('resources/css/providers.css')

@endpush

@section('breadcrumb')

    <span>Providers</span>

    <span class="breadcrumb-separator">/</span>

    <span>All Providers</span>

@endsection

@section('shell_class', 'providers-shell')

@section('topbar_title')

    Providers

@endsection

@section('topbar_subtitle')

    Manage network providers and vendors used across NETASSET infrastructure.

@endsection

@section('topbar_actions')

    <button

        type="button"

        class="topbar-action-primary"

        id="addProviderButton"

    >

        + Add Provider

    </button>

@endsection

@section('content')

<div class="providers-page">

    <section class="page-content">

        {{-- =====================================================

             SUCCESS MESSAGE

        ====================================================== --}}

        @if (session('success'))

            <div class="provider-success-message">

                {{ session('success') }}

            </div>

        @endif

        {{-- =====================================================

             MAIN CARD

        ====================================================== --}}

        <div class="provider-list-card">

            {{-- =================================================

                 TOOLBAR

            ================================================== --}}

            <div class="provider-toolbar">

                {{-- SEARCH --}}

                <div class="provider-search">

                    <span class="provider-search-icon">

                        ⌕

                    </span>

                    <input

                        type="text"

                        id="providerSearch"

                        placeholder="Search provider name, type, or ASN..."

                        autocomplete="off"

                    >

                </div>

                {{-- STATUS FILTER --}}

                <div class="provider-filter">

                    <label for="providerStatusFilter">

                        Status

                    </label>

                    <select

                        id="providerStatusFilter"

                    >

                        <option value="all">

                            All Status

                        </option>

                        <option value="active">

                            Active

                        </option>

                        <option value="inactive">

                            Inactive

                        </option>

                    </select>

                </div>

            </div>

            {{-- =================================================

                 SUMMARY

            ================================================== --}}

            <div class="provider-summary">

                {{-- TOTAL --}}

                <button

                    type="button"

                    class="provider-summary-chip active"

                    data-filter-type="all"

                >

                    <span>

                        Total Providers

                    </span>

                    <strong>

                        {{ $totalProviders }}

                    </strong>

                </button>

                {{-- ACTIVE --}}

                <button

                    type="button"

                    class="provider-summary-chip"

                    data-filter-type="active"

                >

                    <span>

                        Active

                    </span>

                    <strong>

                        {{ $activeProviders }}

                    </strong>

                </button>

                {{-- INACTIVE --}}

                <button

                    type="button"

                    class="provider-summary-chip"

                    data-filter-type="inactive"

                >

                    <span>

                        Inactive

                    </span>

                    <strong>

                        {{ $inactiveProviders }}

                    </strong>

                </button>

            </div>

            {{-- =================================================

                 PROVIDER TABLE

            ================================================== --}}

            <div class="provider-table-wrapper">

                <table class="provider-table">

                    <thead>

                        <tr>

                            <th>

                                PROVIDER

                            </th>

                            <th>

                                TYPE

                            </th>

                            <th>

                                ASN

                            </th>

                            <th>

                                CONTACT

                            </th>

                            <th>

                                STATUS

                            </th>

                            <th class="provider-actions-heading">

                                ACTIONS

                            </th>

                        </tr>

                    </thead>

                    <tbody id="providerTableBody">

                        @forelse ($providers as $provider)

                            <tr

                                class="provider-row"

                                data-status="{{ $provider->status }}"

                                data-search="{{ strtolower(

                                    $provider->name . ' ' .

                                    ($provider->provider_type ?? '') . ' ' .

                                    ($provider->asn ?? '') . ' ' .

                                    ($provider->provider_code ?? '')

                                ) }}"

                            >

                                {{-- =================================

                                     PROVIDER

                                ================================== --}}

                                <td>

                                    <div class="provider-identity">

                                        <div class="provider-avatar">

                                            {{ strtoupper(substr($provider->name, 0, 2)) }}

                                        </div>

                                        <div class="provider-identity-copy">

                                            <span class="provider-name">

                                                {{ $provider->name }}

                                            </span>

                                            <span class="provider-contact-secondary">

                                                {{ $provider->provider_code }}

                                            </span>

                                        </div>

                                    </div>

                                </td>

                                {{-- =================================

                                     TYPE

                                ================================== --}}

                                <td>

                                    <span class="provider-type-badge">

                                        {{ $provider->provider_type ?? '—' }}

                                    </span>

                                </td>

                                {{-- =================================

                                     ASN

                                ================================== --}}

                                <td>

                                    <span class="provider-asn">

                                        {{ $provider->asn ?? '—' }}

                                    </span>

                                </td>

                                {{-- =================================

                                     CONTACT

                                ================================== --}}

                                <td>

                                    <div class="provider-contact">

                                        <span class="provider-contact-name">

                                            {{ $provider->contact ?? '—' }}

                                        </span>

                                        @if ($provider->email)

                                            <span class="provider-contact-email">

                                                {{ $provider->email }}

                                            </span>

                                        @endif

                                    </div>

                                </td>

                                {{-- =================================

                                     STATUS

                                ================================== --}}

                                <td>

                                    @if ($provider->status === 'active')

                                        <span class="provider-status-badge provider-status-active">

                                            <span class="provider-status-dot"></span>

                                            Active

                                        </span>

                                    @else

                                        <span class="provider-status-badge provider-status-inactive">

                                            <span class="provider-status-dot"></span>

                                            Inactive

                                        </span>

                                    @endif

                                </td>

                                {{-- =================================

                                     ACTIONS

                                ================================== --}}

                         <td class="provider-actions-cell">
    <div class="provider-row-actions">

        {{-- VIEW: tersedia untuk pengguna dengan permission view --}}
        @can('providers.view')
            <button
                type="button"
                class="provider-row-action provider-row-action-view"
                title="View Provider"
                data-provider-view
                data-provider-id="{{ $provider->id }}"
            >
                View
            </button>
        @endcan

        {{-- EDIT: hanya pengguna dengan permission edit --}}
        @can('providers.edit')
            <button
                type="button"
                class="provider-row-action provider-row-action-edit"
                title="Edit Provider"
                data-provider-edit
                data-provider-id="{{ $provider->id }}"
            >
                Edit
            </button>
        @endcan

        {{-- DELETE: hanya pengguna dengan permission delete --}}
        @can('providers.delete')
            <button
                type="button"
                class="provider-row-action provider-row-action-danger"
                title="Delete Provider"
                data-provider-delete
                data-provider-id="{{ $provider->id }}"
                data-provider-name="{{ $provider->name }}"
                data-provider-code="{{ $provider->provider_code }}"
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

                                    class="provider-empty-state"

                                >

                                    <div class="provider-empty-icon">

                                        ⌕

                                    </div>

                                    <h3>

                                        No providers found

                                    </h3>

                                    <p>

                                        No provider data is currently registered in NETASSET.

                                    </p>

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- =================================================

                 FOOTER

            ================================================== --}}

            <div class="provider-list-footer">

                <span>

                    Showing

                    <strong id="visibleProvidersCount">

                        {{ $providers->count() }}

                    </strong>

                    providers

                </span>

                <div class="provider-pagination">

                    <button

                        type="button"

                        class="pagination-button"

                        disabled

                    >

                        ←

                    </button>

                    <div class="pagination-pages">

                        <button

                            type="button"

                            class="pagination-page active"

                        >

                            1

                        </button>

                    </div>

                    <button

                        type="button"

                        class="pagination-button"

                        disabled

                    >

                        →

                    </button>

                </div>

            </div>

        </div>

    </section>

</div>

{{-- =========================================================
     ADD / EDIT PROVIDER MODAL
========================================================= --}}

<x-modals.form
    id="providerModal"
    eyebrow="PROVIDERS / MASTER DATA"
    title="Add Provider"
    description="Create a new provider record in NETASSET."
    formId="providerForm"
    submitText="Add Provider"
>
    @csrf

    <input type="hidden" name="_method" id="providerMethod" value="POST">
    <input type="hidden" id="providerFormMode" value="add">
    <input type="hidden" id="editingProviderId" value="">

    {{-- PROVIDER INFORMATION --}}
    <section class="form-section">
        <div class="form-section-title">PROVIDER INFORMATION</div>

        <div class="form-grid">
            <div class="form-group">
                <label for="providerName">Provider Name <span>*</span></label>
                <input
                    type="text"
                    id="providerName"
                    name="name"
                    placeholder="PT Example Indonesia"
                    required
                >
            </div>

            <div class="form-group">
                <label for="providerType">Provider Type <span>*</span></label>
                <select id="providerType" name="provider_type" required>
                    <option value="">Select provider type</option>
                    <option value="ISP">ISP</option>
                    <option value="NAP">NAP</option>
                    <option value="Vendor">Vendor</option>
                    <option value="Datacenter">Datacenter</option>
                    <option value="Cloud">Cloud</option>
                </select>
            </div>

            <div class="form-group">
                <label for="providerASN">ASN</label>
                <input
                    type="text"
                    id="providerASN"
                    name="asn"
                    placeholder="AS7713"
                >
            </div>

            <div class="form-group">
                <label for="providerStatus">Status <span>*</span></label>
                <select id="providerStatus" name="status" required>
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>
            </div>
        </div>
    </section>

    {{-- CONTACT INFORMATION --}}
    <section class="form-section">
        <div class="form-section-title">CONTACT INFORMATION</div>

        <div class="form-grid">
            <div class="form-group">
                <label for="providerContact">Contact Person</label>
                <input
                    type="text"
                    id="providerContact"
                    name="contact"
                    placeholder="Network Operations"
                >
            </div>

            <div class="form-group">
                <label for="providerEmail">Email</label>
                <input
                    type="email"
                    id="providerEmail"
                    name="email"
                    placeholder="contact@example.com"
                >
            </div>

            <div class="form-group">
                <label for="providerPhone">Phone</label>
                <input
                    type="text"
                    id="providerPhone"
                    name="phone"
                    placeholder="+62 21 123456"
                >
            </div>

            <div class="form-group">
                <label for="providerAddress">Address</label>
                <textarea
                    id="providerAddress"
                    name="address"
                    rows="4"
                    placeholder="Provider address..."
                ></textarea>
            </div>
        </div>
    </section>
</x-modals.form>




{{-- =========================================================
     PROVIDER DETAILS MODAL
========================================================= --}}


<x-modals.view
    id="providerDetailsModal"
    eyebrow="PROVIDERS / MASTER DATA / VIEW"
    title="Provider Details"
    description="Provider information, network identification, and contact details."
>
    {{-- PROVIDER INFORMATION --}}
    <section class="netasset-view-modal__section">
        <div class="netasset-view-modal__section-title">
            PROVIDER INFORMATION
        </div>

        <div class="netasset-view-modal__section-grid">
            <div class="netasset-view-modal__item">
                <div class="netasset-view-modal__label">Provider Name</div>
                <div class="netasset-view-modal__value" id="detailsProviderName">—</div>
            </div>

            <div class="netasset-view-modal__item">
                <div class="netasset-view-modal__label">Provider Type</div>
                <div class="netasset-view-modal__value" id="detailsProviderType">—</div>
            </div>

            <div class="netasset-view-modal__item">
                <div class="netasset-view-modal__label">ASN</div>
                <div class="netasset-view-modal__value technical-value" id="detailsProviderASN">—</div>
            </div>

            <div class="netasset-view-modal__item">
                <div class="netasset-view-modal__label">Status</div>
                <div class="netasset-view-modal__value" id="detailsProviderStatus">—</div>
            </div>
        </div>
    </section>

    {{-- CONTACT INFORMATION --}}
    <section class="netasset-view-modal__section">
        <div class="netasset-view-modal__section-title">
            CONTACT INFORMATION
        </div>

        <div class="netasset-view-modal__section-grid">
            <div class="netasset-view-modal__item">
                <div class="netasset-view-modal__label">Contact Person</div>
                <div class="netasset-view-modal__value" id="detailsProviderContact">—</div>
            </div>

            <div class="netasset-view-modal__item">
                <div class="netasset-view-modal__label">Email</div>
                <div class="netasset-view-modal__value" id="detailsProviderEmail">—</div>
            </div>

            <div class="netasset-view-modal__item">
                <div class="netasset-view-modal__label">Phone</div>
                <div class="netasset-view-modal__value technical-value" id="detailsProviderPhone">—</div>
            </div>

            <div class="netasset-view-modal__item">
                <div class="netasset-view-modal__label">Address</div>
                <div class="netasset-view-modal__value" id="detailsProviderAddress">—</div>
            </div>
        </div>
    </section>
</x-modals.view>



{{-- =========================================================
     DELETE PROVIDER MODAL
========================================================= --}}

<x-modals.delete
    id="providerDeleteModal"
    title="Delete Provider"
    description="Permanently remove this NETASSET provider."
    target="Provider"
    targetLabel="Provider"
    confirmText="Delete Provider"
    formId="providerDeleteForm"
    formAction=""
    formMethod="DELETE"
/>


<script>

    window.providers = @json($providers);

</script>

@vite('resources/js/providers.js')

@endsection
