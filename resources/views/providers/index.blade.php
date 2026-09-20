@extends('layouts.app')

@section('title', 'Providers')

@push('styles')
    @vite('resources/css/providers.css')
@endpush

@section('breadcrumb')
    <span>Master Data</span>
    <span class="breadcrumb-separator">/</span>
    <span>Providers</span>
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


                                        {{-- VIEW --}}

                                        <button
                                            type="button"
                                            class="provider-row-action"
                                            title="View Provider"

                                            data-provider-view
                                            data-provider-id="{{ $provider->id }}"
                                        >
                                            View
                                        </button>


                                        {{-- EDIT --}}

                                        <button
                                            type="button"
                                            class="provider-row-action"
                                            title="Edit Provider"

                                            data-provider-edit
                                            data-provider-id="{{ $provider->id }}"
                                        >
                                            Edit
                                        </button>


                                        {{-- DELETE --}}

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

<dialog
    class="provider-dialog"
    id="providerModal"
>

    <div class="provider-dialog-header">

        <div>

            <div class="provider-dialog-eyebrow">
                PROVIDER MANAGEMENT
            </div>

            <h2 id="providerModalTitle">
                Add Provider
            </h2>

            <p id="providerModalDescription">
                Create a new provider record.
            </p>

        </div>


        <button
            type="button"
            class="provider-dialog-close"
            id="closeProviderModal"
            aria-label="Close"
        >
            ×
        </button>

    </div>


    <form
        id="providerForm"
        method="POST"
        action="{{ route('providers.store') }}"
    >

        @csrf

        <input
            type="hidden"
            name="_method"
            id="providerMethod"
            value="POST"
        >

        <input
            type="hidden"
            id="providerFormMode"
            value="add"
        >

        <input
            type="hidden"
            id="editingProviderId"
            value=""
        >


        <div class="provider-form-section">

            <div class="provider-form-grid">


                {{-- PROVIDER NAME --}}

                <div class="provider-field">

                    <label for="providerName">
                        Provider Name
                    </label>

                    <input
                        type="text"
                        id="providerName"
                        name="name"
                        placeholder="e.g. PT Telkom Indonesia"
                        required
                    >

                </div>


                {{-- PROVIDER TYPE --}}

                <div class="provider-field">

                    <label for="providerType">
                        Provider Type
                    </label>

                    <select
                        id="providerType"
                        name="provider_type"
                        required
                    >

                        <option value="">
                            Select provider type
                        </option>

                        <option value="ISP">
                            ISP
                        </option>

                        <option value="NAP">
                            NAP
                        </option>

                        <option value="Vendor">
                            Vendor
                        </option>

                        <option value="Datacenter">
                            Datacenter
                        </option>

                        <option value="Cloud">
                            Cloud
                        </option>

                    </select>

                </div>


                {{-- ASN --}}

                <div class="provider-field">

                    <label for="providerASN">
                        ASN
                    </label>

                    <input
                        type="text"
                        id="providerASN"
                        name="asn"
                        placeholder="e.g. AS7713"
                    >

                </div>


                {{-- CONTACT --}}

                <div class="provider-field">

                    <label for="providerContact">
                        Contact
                    </label>

                    <input
                        type="text"
                        id="providerContact"
                        name="contact"
                        placeholder="e.g. Network Operations"
                    >

                </div>


                {{-- EMAIL --}}

                <div class="provider-field">

                    <label for="providerEmail">
                        Email
                    </label>

                    <input
                        type="email"
                        id="providerEmail"
                        name="email"
                        placeholder="noc@example.com"
                    >

                </div>


                {{-- PHONE --}}

                <div class="provider-field">

                    <label for="providerPhone">
                        Phone
                    </label>

                    <input
                        type="text"
                        id="providerPhone"
                        name="phone"
                        placeholder="+62 21 123456"
                    >

                </div>


                {{-- ADDRESS --}}

                <div class="provider-field provider-field-wide">

                    <label for="providerAddress">
                        Address
                    </label>

                    <textarea
                        id="providerAddress"
                        name="address"
                        rows="3"
                        placeholder="Provider address"
                    ></textarea>

                </div>


                {{-- STATUS --}}

                <div class="provider-field provider-field-status">

                    <label for="providerStatus">
                        Status
                    </label>

                    <select
                        id="providerStatus"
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

        </div>


        {{-- FORM ACTIONS --}}

        <div class="provider-form-actions">

            <button
                type="button"
                class="provider-button provider-button-secondary"
                id="cancelProviderForm"
            >
                Cancel
            </button>

            <button
                type="submit"
                class="provider-button provider-button-primary"
                id="saveProviderButton"
            >
                Save Provider
            </button>

        </div>

    </form>

</dialog>



{{-- =========================================================
     PROVIDER DETAILS MODAL
========================================================= --}}

<dialog
    class="provider-details-dialog"
    id="providerDetailsModal"
>

    <div class="provider-details-header">

        <div>

            <div class="provider-dialog-eyebrow">
                PROVIDER DETAILS
            </div>

            <h2 id="detailsProviderName">
                Provider
            </h2>

        </div>


        <button
            type="button"
            class="provider-dialog-close"
            id="closeProviderDetails"
            aria-label="Close"
        >
            ×
        </button>

    </div>


    <div class="provider-details-section">

        <div class="provider-details-grid">


            {{-- PROVIDER TYPE --}}

            <div class="provider-detail-item">

                <span class="provider-detail-label">
                    Provider Type
                </span>

                <strong id="detailsProviderType">
                    —
                </strong>

            </div>


            {{-- ASN --}}

            <div class="provider-detail-item">

                <span class="provider-detail-label">
                    ASN
                </span>

                <strong
                    id="detailsProviderASN"
                    class="provider-asn"
                >
                    —
                </strong>

            </div>


            {{-- CONTACT --}}

            <div class="provider-detail-item">

                <span class="provider-detail-label">
                    Contact
                </span>

                <strong id="detailsProviderContact">
                    —
                </strong>

            </div>


            {{-- EMAIL --}}

            <div class="provider-detail-item">

                <span class="provider-detail-label">
                    Email
                </span>

                <strong id="detailsProviderEmail">
                    —
                </strong>

            </div>


            {{-- PHONE --}}

            <div class="provider-detail-item">

                <span class="provider-detail-label">
                    Phone
                </span>

                <strong id="detailsProviderPhone">
                    —
                </strong>

            </div>


            {{-- ADDRESS --}}

            <div class="provider-detail-item provider-detail-item-wide">

                <span class="provider-detail-label">
                    Address
                </span>

                <strong id="detailsProviderAddress">
                    —
                </strong>

            </div>


            {{-- STATUS --}}

            <div class="provider-detail-item">

                <span class="provider-detail-label">
                    Status
                </span>

                <strong id="detailsProviderStatus">
                    —
                </strong>

            </div>


        </div>

    </div>


    <div class="provider-details-actions">

        <button
            type="button"
            class="provider-button provider-button-secondary"
            id="closeProviderDetailsButton"
        >
            Close
        </button>

        <button
            type="button"
            class="provider-button provider-button-primary"
            id="editProviderFromDetails"
        >
            Edit Provider
        </button>

    </div>

</dialog>

{{-- =========================================================
     DELETE PROVIDER MODAL
========================================================= --}}

<dialog
    class="provider-delete-dialog"
    id="providerDeleteModal"
>

    {{-- HEADER --}}

    <div class="provider-delete-header">

        <div class="provider-delete-header-content">

            <div class="provider-delete-eyebrow">
                Master Data / Providers
            </div>

            <h2>
                Delete Provider
            </h2>

            <p>
                Permanently remove this NETASSET provider.
            </p>

        </div>


        <button
            type="button"
            class="provider-delete-close"
            id="closeProviderDelete"
            aria-label="Close"
        >
            ×
        </button>

    </div>


    {{-- BODY --}}

    <div class="provider-delete-body">

        {{-- PROVIDER IDENTITY --}}

        <div class="provider-delete-identity">

            <div
                class="provider-delete-avatar"
                id="deleteProviderAvatar"
            >
                P
            </div>


            <div class="provider-delete-identity-copy">

                <strong id="deleteProviderName">
                    Provider
                </strong>

                <span id="deleteProviderCode">
                    PRV-0000
                </span>

            </div>

        </div>


        {{-- WARNING --}}

        <div class="provider-delete-warning">

            <strong>
                Are you sure you want to delete this provider?
            </strong>

            <p>
                This action cannot be undone. The provider and its
                associated information will be permanently removed.
            </p>

        </div>

    </div>


    {{-- FOOTER --}}

    <div class="provider-delete-footer">

        <button
            type="button"
            class="provider-delete-button provider-delete-button-cancel"
            id="cancelProviderDelete"
        >
            Cancel
        </button>


        <form
            id="providerDeleteForm"
            method="POST"
            action=""
            class="provider-delete-confirm-form"
        >

            @csrf

            @method('DELETE')

            <button
                type="submit"
                class="provider-delete-button provider-delete-button-danger"
            >
                Delete Provider
            </button>

        </form>

    </div>

</dialog>


<script>
    window.providers = @json($providers);
</script>

@vite('resources/js/providers.js')

@endsection
