@extends('layouts.app')

@section('title', 'Certificates')

@push('styles')
    @vite('resources/css/certificates.css')
@endpush

@section('breadcrumb')
    <span>Virtual Resources</span>
    <span class="breadcrumb-separator">/</span>
    <span>Certificates</span>
@endsection

@section('topbar_title')
    Certificates
@endsection

@section('topbar_subtitle')
    Manage SSL/TLS certificates and certificate lifecycle information.
@endsection

@section('topbar_actions')
    <button
        type="button"
        class="topbar-action-primary"
        id="openAddCertificateModal"
    >
        + Add Certificate
    </button>
@endsection


@section('content')

<div class="certificates-page">

    <div class="certificate-content">

        {{-- =====================================================
            SEARCH / FILTER PANEL
        ====================================================== --}}
        <div class="certificate-panel">

            <div class="certificate-filter-row">

                {{-- SEARCH --}}
                <div class="certificate-search">

                    <input
                        type="text"
                        id="certificateSearch"
                        placeholder="Search certificates..."
                        autocomplete="off"
                    >

                </div>


                {{-- TYPE FILTER --}}
                <div class="certificate-filter">

                    <select id="certificateTypeFilter">

                        <option value="">
                            All Types
                        </option>

                        <option value="SSL/TLS">
                            SSL/TLS
                        </option>

                        <option value="Wildcard">
                            Wildcard
                        </option>

                        <option value="Multi-Domain">
                            Multi-Domain
                        </option>

                        <option value="Self-Signed">
                            Self-Signed
                        </option>

                        <option value="Other">
                            Other
                        </option>

                    </select>

                </div>


                {{-- STATUS FILTER --}}
                <div class="certificate-filter">

                    <select id="certificateStatusFilter">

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

            </div>


            {{-- =================================================
                STATISTICS
            ================================================== --}}
            <div class="certificate-stats">

                {{-- TOTAL --}}
                <div
    class="certificate-stat-card active-stat"
    data-status=""
    data-filter="all"
    data-filter-type="status"
>

                    <div class="stat-label">
                        TOTAL CERTIFICATES
                    </div>

                    <div class="stat-value">
                        {{ $certificates->count() }}
                    </div>

                </div>


                {{-- ACTIVE --}}
                <div
    class="certificate-stat-card"
    data-status="active"
    data-filter="active"
    data-filter-type="status"
>

                    <div class="stat-label">
                        ACTIVE
                    </div>

                    <div class="stat-value">
                        {{ $certificates->where('operational_status', 'active')->count() }}
                    </div>

                </div>


                {{-- INACTIVE --}}
                <div
                    class="certificate-stat-card"
                    data-status="inactive"
                    data-filter="inactive"
                    data-filter-type="status"
                >

                    <div class="stat-label">
                        INACTIVE
                    </div>

                    <div class="stat-value">
                        {{ $certificates->where('operational_status', 'inactive')->count() }}
                    </div>

                </div>


                {{-- EXPIRING SOON --}}
               <div
    class="certificate-stat-card"
    data-status="expiring_soon"
    data-filter="expiring_soon"
    data-filter-type="expiry"
>

                    <div class="stat-label">
                        EXPIRING SOON
                    </div>

                    <div class="stat-value">

                        {{
                            $certificates->filter(function ($certificate) {

                                if (!$certificate->valid_until) {
                                    return false;
                                }

                                $days = now()->diffInDays(
                                    \Carbon\Carbon::parse($certificate->valid_until),
                                    false
                                );

                                return $days >= 0 && $days <= 30;

                            })->count()
                        }}

                    </div>

                </div>


                {{-- EXPIRED --}}
               <div
    class="certificate-stat-card"
    data-status="expired"
    data-filter="expired"
    data-filter-type="expiry"
>

                    <div class="stat-label">
                        EXPIRED
                    </div>

                    <div class="stat-value">

                        {{
                            $certificates->filter(function ($certificate) {

                                if (!$certificate->valid_until) {
                                    return false;
                                }

                                return \Carbon\Carbon::parse(
                                    $certificate->valid_until
                                )->isPast();

                            })->count()
                        }}

                    </div>

                </div>

            </div>


            {{-- =================================================
                TABLE
            ================================================== --}}
            <div class="certificate-table-wrapper">

                <table class="certificate-table">

                    <thead>

                        <tr>

                            <th>
                                CERTIFICATE
                            </th>

                            <th>
                                TYPE
                            </th>

                            <th>
                                ISSUER
                            </th>

                            <th>
                                VALID UNTIL
                            </th>

                            <th>
                                LIFECYCLE
                            </th>

                            <th>
                                STATUS
                            </th>

                            <th>
                                ACTIONS
                            </th>

                        </tr>

                    </thead>


                    <tbody id="certificateTableBody">

                        @forelse ($certificates as $certificate)

                            @php

                                $validUntil = $certificate->valid_until
                                    ? \Carbon\Carbon::parse($certificate->valid_until)
                                    : null;

                                $isExpired = $validUntil
                                    ? $validUntil->isPast()
                                    : false;

                                $isExpiringSoon = $validUntil
                                    ? !$isExpired &&
                                      now()->diffInDays($validUntil, false) >= 0 &&
                                      now()->diffInDays($validUntil, false) <= 30
                                    : false;

                            @endphp


                            <tr
                                class="certificate-row"
                                data-search="{{ strtolower(
                                    ($certificate->certificate_code ?? '') . ' ' .
                                    ($certificate->name ?? '') . ' ' .
                                    ($certificate->domain ?? '') . ' ' .
                                    ($certificate->issuer ?? '')
                                ) }}"
                                data-type="{{ strtolower($certificate->type ?? '') }}"
                                data-status="{{ strtolower($certificate->operational_status ?? '') }}"
                                data-expiry="{{ $isExpired ? 'expired' : ($isExpiringSoon ? 'expiring_soon' : '') }}"
                            >

                                {{-- =================================================
                                    CERTIFICATE
                                ================================================== --}}
                                <td>

                                    <div class="certificate-primary">
                                        {{ $certificate->certificate_code ?: '-' }}
                                    </div>

                                    <div class="certificate-secondary">
                                        {{ $certificate->name ?: '-' }}
                                    </div>

                                    @if($certificate->domain)

                                        <div class="certificate-domain">
                                            {{ $certificate->domain }}
                                        </div>

                                    @endif

                                </td>


                                {{-- TYPE --}}
                                <td>

                                    <span class="technical-value">
                                        {{ $certificate->type ?: '-' }}
                                    </span>

                                </td>


                                {{-- ISSUER --}}
                                <td>
                                    {{ $certificate->issuer ?: '-' }}
                                </td>


                                {{-- VALID UNTIL --}}
                                <td>

                                    @if($validUntil)

                                        <span class="technical-value">
                                            {{ $validUntil->format('d M Y') }}
                                        </span>

                                    @else

                                        -

                                    @endif

                                </td>


                                {{-- LIFECYCLE --}}
                                <td>

                                    @if($certificate->lifecycle_status)

                                        <span
                                            class="lifecycle-badge lifecycle-{{ strtolower(str_replace(' ', '-', $certificate->lifecycle_status)) }}"
                                        >
                                            {{ strtoupper($certificate->lifecycle_status) }}
                                        </span>

                                    @else

                                        -

                                    @endif

                                </td>


                                {{-- STATUS --}}
                                <td>

                                    @if($certificate->operational_status)

                                        <span
                                            class="status-badge status-{{ strtolower($certificate->operational_status) }}"
                                        >
                                            {{ strtoupper($certificate->operational_status) }}
                                        </span>

                                    @else

                                        -

                                    @endif

                                </td>


                                {{-- ACTIONS --}}
                                <td>
<div class="table-actions">

    {{-- VIEW --}}
    <button
        type="button"
        class="action-btn view-btn"
        data-certificate-id="{{ $certificate->id }}"
    >
        View
    </button>


    {{-- EDIT --}}
    <button
        type="button"
        class="action-btn edit-btn"
        data-certificate-id="{{ $certificate->id }}"
    >
        Edit
    </button>


    {{-- DELETE --}}
    <form
    action="{{ route('certificates.destroy', $certificate) }}"
    method="POST"
    class="delete-certificate-form"
    data-certificate-code="{{ $certificate->certificate_code }}"
    data-certificate-name="{{ $certificate->name }}"
>

        @csrf
        @method('DELETE')

        <button
            type="submit"
            class="action-btn delete-btn"
        >
            Delete
        </button>

    </form>

</div>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td
                                    colspan="7"
                                    class="empty-state"
                                >
                                    No certificates found.
                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

<script id="certificateData" type="application/json">
    @json($certificates->keyBy('id'))
</script>


{{-- =============================================================
    ADD / EDIT MODAL
============================================================= --}}
<dialog
    id="certificateFormModal"
    class="certificate-modal"
>

    <div class="certificate-modal-container">

        {{-- HEADER --}}
        <div class="certificate-modal-header">

            <div>

                <div class="modal-breadcrumb">
                    Virtual Resources / Certificates
                </div>

                <h2 id="certificateFormTitle">
                    Add Certificate
                </h2>

                <p id="certificateFormDescription">
                    Create a new SSL/TLS certificate record.
                </p>

            </div>


            <button
                type="button"
                class="modal-close-btn"
                onclick="closeCertificateModal()"
                aria-label="Close"
            >
                ×
            </button>

        </div>


        {{-- FORM --}}
        <form
            id="certificateForm"
            method="POST"
            action="{{ route('certificates.store') }}"
        >

            @csrf

            <div id="certificateMethod"></div>


            <div class="certificate-form-body">

                {{-- =================================================
                    CORE INFORMATION
                ================================================== --}}
                <div class="form-section">

                    <div class="form-section-title">
                        CORE INFORMATION
                    </div>


                    <div class="form-grid">

                        {{-- CERTIFICATE CODE --}}
                        <div class="form-group">

                            <label for="form_certificate_code">
                                Certificate Code
                            </label>

                            <input
                                type="text"
                                name="certificate_code"
                                id="form_certificate_code"
                                placeholder="CERT-0001"
                            >

                        </div>


                        {{-- NAME --}}
                        <div class="form-group">

                            <label for="form_name">
                                Certificate Name
                                <span>*</span>
                            </label>

                            <input
                                type="text"
                                name="name"
                                id="form_name"
                                required
                                placeholder="Main Web SSL Certificate"
                            >

                        </div>


                        {{-- TYPE --}}
                        <div class="form-group">

                            <label for="form_type">
                                Certificate Type
                            </label>

                            <select
                                name="type"
                                id="form_type"
                            >

                                <option value="">
                                    Select type
                                </option>

                                <option value="SSL/TLS">
                                    SSL/TLS
                                </option>

                                <option value="Wildcard">
                                    Wildcard
                                </option>

                                <option value="Multi-Domain">
                                    Multi-Domain
                                </option>

                                <option value="Self-Signed">
                                    Self-Signed
                                </option>

                                <option value="Other">
                                    Other
                                </option>

                            </select>

                        </div>


                        {{-- ISSUER --}}
                        <div class="form-group">

                            <label for="form_issuer">
                                Issuer
                            </label>

                            <input
                                type="text"
                                name="issuer"
                                id="form_issuer"
                                placeholder="Let's Encrypt"
                            >

                        </div>


                        {{-- SERIAL NUMBER --}}
                        <div class="form-group">

                            <label for="form_serial_number">
                                Serial Number
                            </label>

                            <input
                                type="text"
                                name="serial_number"
                                id="form_serial_number"
                            >

                        </div>


                        {{-- OPERATIONAL STATUS --}}
                        <div class="form-group">

                            <label for="form_operational_status">
                                Operational Status
                            </label>

                            <select
                                name="operational_status"
                                id="form_operational_status"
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


                {{-- =================================================
                    DOMAIN INFORMATION
                ================================================== --}}
                <div class="form-section">

                    <div class="form-section-title">
                        DOMAIN INFORMATION
                    </div>


                    <div class="form-grid">

                        {{-- DOMAIN --}}
                        <div class="form-group">

                            <label for="form_domain">
                                Domain
                            </label>

                            <input
                                type="text"
                                name="domain"
                                id="form_domain"
                                placeholder="api.netasset.local"
                            >

                        </div>


                        {{-- SAN --}}
                        <div class="form-group">

                            <label for="form_san">
                                Subject Alternative Names
                            </label>

                            <input
                                type="text"
                                name="san"
                                id="form_san"
                                placeholder="api.example.com, www.example.com"
                            >

                        </div>

                    </div>

                </div>


                {{-- =================================================
                    VALIDITY
                ================================================== --}}
                <div class="form-section">

                    <div class="form-section-title">
                        VALIDITY
                    </div>


                    <div class="form-grid">

                        {{-- VALID FROM --}}
                        <div class="form-group">

                            <label for="form_valid_from">
                                Valid From
                            </label>

                            <input
                                type="date"
                                name="valid_from"
                                id="form_valid_from"
                            >

                        </div>


                        {{-- VALID UNTIL --}}
                        <div class="form-group">

                            <label for="form_valid_until">
                                Valid Until
                            </label>

                            <input
                                type="date"
                                name="valid_until"
                                id="form_valid_until"
                            >

                        </div>


                        {{-- LIFECYCLE --}}
                        <div class="form-group">

                            <label for="form_lifecycle_status">
                                Lifecycle Status
                            </label>

                            <select
                                name="lifecycle_status"
                                id="form_lifecycle_status"
                            >

                                <option value="">
                                    Select lifecycle
                                </option>

                                <option value="provisioned">
                                    Provisioned
                                </option>

                                <option value="active">
                                    Active
                                </option>

                                <option value="maintenance">
                                    Maintenance
                                </option>

                                <option value="expiring soon">
                                    Expiring Soon
                                </option>

                                <option value="expired">
                                    Expired
                                </option>

                            </select>

                        </div>

                    </div>

                </div>


                {{-- =================================================
                    RELATIONSHIPS
                ================================================== --}}
                <div class="form-section">

                    <div class="form-section-title">
                        RELATIONSHIPS
                    </div>


                    <div class="form-grid">

                        {{-- CUSTOMER --}}
                        <div class="form-group">

                            <label for="form_customer">
                                Customer
                            </label>

                            <input
                                type="text"
                                name="customer"
                                id="form_customer"
                            >

                        </div>


                        {{-- PROVIDER --}}
                        <div class="form-group">

                            <label for="form_provider">
                                Provider
                            </label>

                            <input
                                type="text"
                                name="provider"
                                id="form_provider"
                            >

                        </div>


                        {{-- LOCATION --}}
                        <div class="form-group">

                            <label for="form_location">
                                Location
                            </label>

                            <input
                                type="text"
                                name="location"
                                id="form_location"
                            >

                        </div>


                        {{-- RELATED ASSET --}}
                        <div class="form-group">

                            <label for="form_related_asset">
                                Related Asset
                            </label>

                            <input
                                type="text"
                                name="related_asset"
                                id="form_related_asset"
                            >

                        </div>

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

                        <label for="form_description">
                            Description
                        </label>

                        <textarea
                            name="description"
                            id="form_description"
                            rows="4"
                        ></textarea>

                    </div>

                </div>

            </div>


            {{-- =================================================
                FORM FOOTER
            ================================================== --}}
            <div class="certificate-modal-footer">

                <button
                    type="button"
                    class="secondary-btn"
                    onclick="closeCertificateModal()"
                >
                    Back
                </button>


                <button
                    type="submit"
                    class="primary-btn"
                    id="certificateSubmitButton"
                >
                    Add Certificate
                </button>

            </div>

        </form>

    </div>

</dialog>



{{-- =============================================================
    VIEW MODAL
============================================================= --}}
<dialog
    id="certificateViewModal"
    class="certificate-modal"
>

    <div class="certificate-modal-container">

        {{-- HEADER --}}
        <div class="certificate-modal-header">

            <div>

                <div class="modal-breadcrumb">
                    Virtual Resources / Certificates / View
                </div>

                <h2>
                    Certificate Details
                </h2>

                <p>
                    SSL/TLS certificate configuration and lifecycle details.
                </p>

            </div>


            <button
                type="button"
                class="modal-close-btn"
                onclick="closeCertificateView()"
                aria-label="Close"
            >
                ×
            </button>

        </div>


        {{-- =====================================================
            VIEW BODY
        ====================================================== --}}
        <div class="certificate-detail-body">

            {{-- =================================================
                CORE INFORMATION
            ================================================== --}}
            <section class="certificate-detail-section">

                <div class="certificate-section-title">
                    CORE INFORMATION
                </div>


                <div class="certificate-detail-grid">

                    <div class="detail-item">

                        <div class="detail-label">
                            Certificate Code
                        </div>

                        <div
                            class="detail-value technical-value"
                            id="view_certificate_code"
                        >
                            -
                        </div>

                    </div>


                    <div class="detail-item">

                        <div class="detail-label">
                            Certificate Name
                        </div>

                        <div
                            class="detail-value"
                            id="view_name"
                        >
                            -
                        </div>

                    </div>


                    <div class="detail-item">

                        <div class="detail-label">
                            Certificate Type
                        </div>

                        <div
                            class="detail-value"
                            id="view_type"
                        >
                            -
                        </div>

                    </div>


                    <div class="detail-item">

                        <div class="detail-label">
                            Issuer
                        </div>

                        <div
                            class="detail-value"
                            id="view_issuer"
                        >
                            -
                        </div>

                    </div>


                    <div class="detail-item">

                        <div class="detail-label">
                            Serial Number
                        </div>

                        <div
                            class="detail-value technical-value"
                            id="view_serial_number"
                        >
                            -
                        </div>

                    </div>


                    <div class="detail-item">

                        <div class="detail-label">
                            Operational Status
                        </div>

                        <div
                            class="detail-value"
                            id="view_operational_status"
                        >
                            -
                        </div>

                    </div>

                </div>

            </section>


            {{-- =================================================
                DOMAIN INFORMATION
            ================================================== --}}
            <section class="certificate-detail-section">

                <div class="certificate-section-title">
                    DOMAIN INFORMATION
                </div>


                <div class="certificate-detail-grid">

                    <div class="detail-item">

                        <div class="detail-label">
                            Domain
                        </div>

                        <div
                            class="detail-value technical-value"
                            id="view_domain"
                        >
                            -
                        </div>

                    </div>


                    <div class="detail-item">

                        <div class="detail-label">
                            Subject Alternative Names
                        </div>

                        <div
                            class="detail-value technical-value"
                            id="view_san"
                        >
                            -
                        </div>

                    </div>

                </div>

            </section>


            {{-- =================================================
                VALIDITY
            ================================================== --}}
            <section class="certificate-detail-section">

                <div class="certificate-section-title">
                    VALIDITY
                </div>


                <div class="certificate-detail-grid">

                    <div class="detail-item">

                        <div class="detail-label">
                            Valid From
                        </div>

                        <div
                            class="detail-value technical-value"
                            id="view_valid_from"
                        >
                            -
                        </div>

                    </div>


                    <div class="detail-item">

                        <div class="detail-label">
                            Valid Until
                        </div>

                        <div
                            class="detail-value technical-value"
                            id="view_valid_until"
                        >
                            -
                        </div>

                    </div>


                    <div class="detail-item">

                        <div class="detail-label">
                            Lifecycle Status
                        </div>

                        <div
                            class="detail-value"
                            id="view_lifecycle_status"
                        >
                            -
                        </div>

                    </div>

                </div>

            </section>


            {{-- =================================================
                RELATIONSHIPS
            ================================================== --}}
            <section class="certificate-detail-section">

                <div class="certificate-section-title">
                    RELATIONSHIPS
                </div>


                <div class="certificate-detail-grid">

                    <div class="detail-item">

                        <div class="detail-label">
                            Customer
                        </div>

                        <div
                            class="detail-value"
                            id="view_customer"
                        >
                            -
                        </div>

                    </div>


                    <div class="detail-item">

                        <div class="detail-label">
                            Provider
                        </div>

                        <div
                            class="detail-value"
                            id="view_provider"
                        >
                            -
                        </div>

                    </div>


                    <div class="detail-item">

                        <div class="detail-label">
                            Location
                        </div>

                        <div
                            class="detail-value"
                            id="view_location"
                        >
                            -
                        </div>

                    </div>


                    <div class="detail-item">

                        <div class="detail-label">
                            Related Asset
                        </div>

                        <div
                            class="detail-value technical-value"
                            id="view_related_asset"
                        >
                            -
                        </div>

                    </div>

                </div>

            </section>


            {{-- =================================================
                DESCRIPTION
            ================================================== --}}
            <section class="certificate-detail-section">

                <div class="certificate-section-title">
                    DESCRIPTION
                </div>


                <div
                    class="certificate-detail-text"
                    id="view_description"
                >
                    -
                </div>

            </section>

        </div>


        {{-- =====================================================
            VIEW FOOTER
        ====================================================== --}}
        <div class="certificate-modal-footer">

            <button
                type="button"
                class="secondary-btn"
                onclick="closeCertificateView()"
            >
                Back
            </button>


            <button
                type="button"
                class="primary-btn"
                id="viewEditCertificateButton"
            >
                Edit Certificate
            </button>

        </div>

    </div>

</dialog>

{{-- =============================================================
    DELETE CERTIFICATE MODAL
============================================================= --}}
<dialog
    id="certificateDeleteModal"
    class="certificate-delete-modal"
>
    <div class="certificate-delete-container">

        {{-- HEADER --}}
        <div class="certificate-delete-header">

            <div>
                <div class="certificate-delete-breadcrumb">
                    Virtual Resources / Certificates / Delete
                </div>

                <h2>
                    Delete Certificate
                </h2>

                <p>
                    Confirm that you want to permanently delete this certificate.
                </p>
            </div>

            <button
                type="button"
                class="certificate-delete-close"
                id="closeCertificateDeleteModal"
                aria-label="Close"
            >
                ×
            </button>

        </div>


        {{-- BODY --}}
        <div class="certificate-delete-body">

            <div class="certificate-delete-section-title">
                DELETE CONFIRMATION
            </div>

            <div class="certificate-delete-card">

                <div class="certificate-delete-label">
                    CERTIFICATE
                </div>

                <div
                    class="certificate-delete-code"
                    id="deleteCertificateCode"
                >
                    -
                </div>

                <div
                    class="certificate-delete-name"
                    id="deleteCertificateName"
                >
                    -
                </div>

            </div>


            <div class="certificate-delete-warning">

                <div class="certificate-delete-warning-title">
                    Warning
                </div>

                <div class="certificate-delete-warning-text">
                    This action will permanently delete this certificate
                    record and cannot be undone.
                </div>

            </div>

        </div>


        {{-- FOOTER --}}
        <div class="certificate-delete-footer">

            <button
                type="button"
                class="certificate-delete-cancel"
                id="cancelCertificateDelete"
            >
                Cancel
            </button>

            <button
                type="button"
                class="certificate-delete-confirm"
                id="confirmCertificateDelete"
            >
                Delete Certificate
            </button>

        </div>

    </div>
</dialog>


{{-- =============================================================
    EXTERNAL JAVASCRIPT
============================================================= --}}
@push('scripts')
    @vite('resources/js/certificates.js')
@endpush

@endsection
