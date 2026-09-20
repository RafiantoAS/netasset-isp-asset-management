@extends('layouts.app')

@section('title', 'Customers')

@push('styles')
    @vite('resources/css/customers.css')
@endpush


{{-- =============================================================
    BREADCRUMB
============================================================= --}}
@section('breadcrumb')

    <span>Customers / Users</span>

    <span class="breadcrumb-separator">/</span>

    <span>Customers</span>

@endsection


{{-- =============================================================
    TOPBAR TITLE
============================================================= --}}
@section('topbar_title')

    Customers

@endsection


{{-- =============================================================
    TOPBAR SUBTITLE
============================================================= --}}
@section('topbar_subtitle')

    Manage customer records, contacts, classification, and account status.

@endsection


{{-- =============================================================
    TOPBAR ACTIONS
============================================================= --}}
@section('topbar_actions')

    <button
        type="button"
        class="topbar-action-primary"
        id="openAddCustomerModal"
    >
        + Add Customer
    </button>

@endsection


{{-- =============================================================
    MAIN CONTENT
============================================================= --}}
@section('content')

<div class="customers-page">

    <div class="customer-content">


        {{-- =====================================================
            CUSTOMER PANEL
        ====================================================== --}}
        <div class="customer-panel">


            {{-- =================================================
                SEARCH / FILTER
            ================================================== --}}
            <div class="customer-filter-row">


                {{-- SEARCH --}}
                <div class="customer-search">

                    <input
                        type="text"
                        id="customerSearch"
                        placeholder="Search customers..."
                        autocomplete="off"
                    >

                </div>


                {{-- STATUS FILTER --}}
                <div class="customer-filter">

                    <select id="customerStatusFilter">

                        <option value="">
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


                {{-- TYPE FILTER --}}
                <div class="customer-filter">

                    <select id="customerTypeFilter">

                        <option value="">
                            All Types
                        </option>

                        <option value="corporate">
                            Corporate
                        </option>

                        <option value="sme">
                            SME
                        </option>

                        <option value="retail">
                            Retail
                        </option>

                        <option value="government">
                            Government
                        </option>

                    </select>

                </div>

            </div>


            {{-- =================================================
                STATISTICS
            ================================================== --}}
            <div class="customer-stats">


                {{-- TOTAL --}}
                <div
                    class="customer-stat-card active-stat"
                    data-filter=""
                    data-filter-type="all"
                >

                    <div class="stat-label">
                        TOTAL CUSTOMERS
                    </div>

                    <div class="stat-value">
                        {{ $totalCustomers ?? $customers->count() }}
                    </div>

                </div>


                {{-- CORPORATE --}}
                <div
                    class="customer-stat-card"
                    data-filter="corporate"
                    data-filter-type="type"
                >

                    <div class="stat-label">
                        CORPORATE
                    </div>

                    <div class="stat-value">
                        {{ $corporateCount ?? $customers->where('customer_type', 'corporate')->count() }}
                    </div>

                </div>


                {{-- SME --}}
                <div
                    class="customer-stat-card"
                    data-filter="sme"
                    data-filter-type="type"
                >

                    <div class="stat-label">
                        SME
                    </div>

                    <div class="stat-value">
                        {{ $smeCount ?? $customers->where('customer_type', 'sme')->count() }}
                    </div>

                </div>


                {{-- RETAIL --}}
                <div
                    class="customer-stat-card"
                    data-filter="retail"
                    data-filter-type="type"
                >

                    <div class="stat-label">
                        RETAIL
                    </div>

                    <div class="stat-value">
                        {{ $retailCount ?? $customers->where('customer_type', 'retail')->count() }}
                    </div>

                </div>


                {{-- GOVERNMENT --}}
                <div
                    class="customer-stat-card"
                    data-filter="government"
                    data-filter-type="type"
                >

                    <div class="stat-label">
                        GOVERNMENT
                    </div>

                    <div class="stat-value">
                        {{ $governmentCount ?? $customers->where('customer_type', 'government')->count() }}
                    </div>

                </div>

            </div>


            {{-- =================================================
                TABLE
            ================================================== --}}
            <div class="customer-table-wrapper">

                <table class="customer-table">

                    <thead>

                        <tr>

                            <th>
                                CUSTOMER
                            </th>

                            <th>
                                TYPE
                            </th>

                            <th>
                                CONTACT
                            </th>

                            <th>
                                STATUS
                            </th>

                            <th>
                                ACTIONS
                            </th>

                        </tr>

                    </thead>


                    <tbody id="customerTableBody">

                        @forelse ($customers as $customer)

                            <tr
                                class="customer-row"

                                data-search="{{ strtolower(
                                    ($customer->name ?? '') . ' ' .
                                    ($customer->customer_code ?? '') . ' ' .
                                    ($customer->contact ?? '') . ' ' .
                                    ($customer->email ?? '') . ' ' .
                                    ($customer->phone ?? '')
                                ) }}"

                                data-type="{{ strtolower($customer->customer_type ?? '') }}"

                                data-status="{{ strtolower($customer->status ?? '') }}"
                            >


                                {{-- =================================================
                                    CUSTOMER
                                ================================================== --}}
                                <td>

                                    <div class="customer-identity">


                                        <span class="customer-avatar">

                                            {{ strtoupper(substr($customer->name ?? 'CU', 0, 2)) }}

                                        </span>


                                        <div class="customer-identity-copy">

                                            <div class="customer-primary">

                                                {{ $customer->name ?: '-' }}

                                            </div>


                                            <div class="customer-secondary technical-value">

                                                {{ $customer->customer_code ?: '-' }}

                                            </div>

                                        </div>

                                    </div>

                                </td>


                                {{-- =================================================
                                    TYPE
                                ================================================== --}}
                                <td>

                                    @if ($customer->customer_type)

                                        <span
                                            class="customer-type-badge customer-type-{{ strtolower($customer->customer_type) }}"
                                        >

                                            {{ strtoupper($customer->customer_type) }}

                                        </span>

                                    @else

                                        -

                                    @endif

                                </td>


                                {{-- =================================================
                                    CONTACT
                                ================================================== --}}
                                <td>

                                    <div class="customer-contact">


                                        <div class="customer-contact-name">

                                            {{ $customer->contact ?: '-' }}

                                        </div>


                                        @if ($customer->email)

                                            <div class="customer-contact-detail">

                                                {{ $customer->email }}

                                            </div>

                                        @endif


                                        @if ($customer->phone)

                                            <div class="customer-contact-phone technical-value">

                                                {{ $customer->phone }}

                                            </div>

                                        @endif

                                    </div>

                                </td>


                                {{-- =================================================
                                    STATUS
                                ================================================== --}}
                                <td>

                                    @if ($customer->status)

                                        <span
                                            class="customer-status-badge status-{{ strtolower($customer->status) }}"
                                        >

                                            <i class="customer-status-dot"></i>

                                            {{ strtoupper($customer->status) }}

                                        </span>

                                    @else

                                        -

                                    @endif

                                </td>


                                {{-- =================================================
                                    ACTIONS
                                ================================================== --}}
                                <td>

                                    <div class="table-actions">


                                        {{-- VIEW --}}
                                        <button
                                            type="button"
                                            class="action-btn view-btn"
                                            data-customer-id="{{ $customer->id }}"
                                        >

                                            View

                                        </button>


                                        {{-- EDIT --}}
                                        <button
                                            type="button"
                                            class="action-btn edit-btn"
                                            data-customer-id="{{ $customer->id }}"
                                        >

                                            Edit

                                        </button>


                                        {{-- DELETE --}}
                                        <form
    action="{{ route('customers.destroy', $customer) }}"
    method="POST"
    class="customer-delete-form"
    data-customer-id="{{ $customer->id }}"
    data-customer-name="{{ $customer->name }}"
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
                                    colspan="5"
                                    class="empty-state"
                                >

                                    No customers found.

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>


            {{-- =================================================
                TABLE FOOTER
            ================================================== --}}
            <div class="customer-table-footer">

                <div class="customer-result-summary">

                    Showing
                    <span id="customerVisibleCount">
                        {{ $customers->count() }}
                    </span>
                    customer(s)

                </div>

            </div>

        </div>

    </div>

</div>


{{-- =============================================================
    CUSTOMER DATA FOR JAVASCRIPT
============================================================= --}}
<script id="customerData" type="application/json">
@json($customers->keyBy('id')->values())
</script>


{{-- =============================================================
    ADD / EDIT CUSTOMER MODAL
============================================================= --}}
<dialog
    id="customerFormModal"
    class="customer-modal"
>

    <div class="customer-modal-container">


        {{-- =====================================================
            MODAL HEADER
        ====================================================== --}}
        <div class="customer-modal-header">

            <div>

                <div class="modal-breadcrumb">
                    Customers / Users / Customers
                </div>

                <h2 id="customerFormTitle">
                    Add Customer
                </h2>

                <p id="customerFormDescription">
                    Create a new customer record in NETASSET.
                </p>

            </div>


            <button
                type="button"
                class="modal-close-btn"
                onclick="closeCustomerFormModal()"
                aria-label="Close"
            >

                ×

            </button>

        </div>


        {{-- =====================================================
            FORM
        ====================================================== --}}
        <form
            id="customerForm"
            method="POST"
            action="{{ route('customers.store') }}"
        >

            @csrf


            {{-- PUT METHOD FOR EDIT --}}
            <div id="customerMethod"></div>


            <div class="customer-form-body">


                {{-- =================================================
                    CUSTOMER INFORMATION
                ================================================== --}}
                <div class="form-section">

                    <div class="form-section-title">
                        CUSTOMER INFORMATION
                    </div>


                    <div class="form-grid">


                        {{-- CUSTOMER NAME --}}
                        <div class="form-group">

                            <label for="form_customer_name">

                                Customer Name
                                <span>*</span>

                            </label>

                            <input
                                type="text"
                                name="name"
                                id="form_customer_name"
                                required
                                placeholder="PT Example Indonesia"
                            >

                        </div>


                        {{-- CUSTOMER CODE --}}
                        <div class="form-group">

                            <label for="form_customer_code">

                                Customer Code
                                <span>*</span>

                            </label>

                            <input
                                type="text"
                                name="customer_code"
                                id="form_customer_code"
                                required
                                placeholder="CUST-001"
                            >

                        </div>


                        {{-- CUSTOMER TYPE --}}
                        <div class="form-group">

                            <label for="form_customer_type">

                                Customer Type

                            </label>

                            <select
                                name="customer_type"
                                id="form_customer_type"
                            >

                                <option value="">
                                    Select customer type
                                </option>

                                <option value="corporate">
                                    Corporate
                                </option>

                                <option value="sme">
                                    SME
                                </option>

                                <option value="retail">
                                    Retail
                                </option>

                                <option value="government">
                                    Government
                                </option>

                            </select>

                        </div>


                        {{-- STATUS --}}
                        <div class="form-group">

                            <label for="form_customer_status">

                                Status
                                <span>*</span>

                            </label>

                            <select
                                name="status"
                                id="form_customer_status"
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


                {{-- =================================================
                    CONTACT INFORMATION
                ================================================== --}}
                <div class="form-section">

                    <div class="form-section-title">
                        CONTACT INFORMATION
                    </div>


                    <div class="form-grid">


                        {{-- CONTACT --}}
                        <div class="form-group">

                            <label for="form_customer_contact">

                                Contact Person

                            </label>

                            <input
                                type="text"
                                name="contact"
                                id="form_customer_contact"
                                placeholder="John Doe"
                            >

                        </div>


                        {{-- EMAIL --}}
                        <div class="form-group">

                            <label for="form_customer_email">

                                Email

                            </label>

                            <input
                                type="email"
                                name="email"
                                id="form_customer_email"
                                placeholder="contact@example.com"
                            >

                        </div>


                        {{-- PHONE --}}
                        <div class="form-group">

                            <label for="form_customer_phone">

                                Phone

                            </label>

                            <input
                                type="text"
                                name="phone"
                                id="form_customer_phone"
                                placeholder="+62 812 3456 7890"
                            >

                        </div>


                        {{-- ADDRESS --}}
                        <div class="form-group">

                            <label for="form_customer_address">

                                Address

                            </label>

                            <textarea
                                name="address"
                                id="form_customer_address"
                                rows="4"
                                placeholder="Customer address..."
                            ></textarea>

                        </div>


                        {{-- NOTES --}}
                        <div class="form-group">

                            <label for="form_customer_notes">

                                Notes

                            </label>

                            <textarea
                                name="notes"
                                id="form_customer_notes"
                                rows="4"
                                placeholder="Additional notes..."
                            ></textarea>

                        </div>

                    </div>

                </div>

            </div>


            {{-- =================================================
                FORM FOOTER
            ================================================== --}}
            <div class="customer-modal-footer">

                <button
                    type="button"
                    class="secondary-btn"
                    onclick="closeCustomerFormModal()"
                >

                    Back

                </button>


                <button
                    type="submit"
                    class="primary-btn"
                    id="customerSubmitButton"
                >

                    Add Customer

                </button>

            </div>

        </form>

    </div>

</dialog>


{{-- =============================================================
    VIEW CUSTOMER MODAL
============================================================= --}}
<dialog
    id="customerViewModal"
    class="customer-modal"
>

    <div class="customer-modal-container">


        {{-- =====================================================
            VIEW HEADER
        ====================================================== --}}
        <div class="customer-modal-header">

            <div>

                <div class="modal-breadcrumb">

                    Customers / Users / Customers / View

                </div>

                <h2>

                    Customer Details

                </h2>

                <p>

                    Customer information, contact details, classification, and account status.

                </p>

            </div>


            <button
                type="button"
                class="modal-close-btn"
                onclick="closeCustomerViewModal()"
                aria-label="Close"
            >

                ×

            </button>

        </div>


        {{-- =====================================================
            VIEW BODY
        ====================================================== --}}
        <div class="customer-detail-body">


            {{-- =================================================
                CUSTOMER INFORMATION
            ================================================== --}}
            <section class="customer-detail-section">

                <div class="customer-section-title">

                    CUSTOMER INFORMATION

                </div>


                <div class="customer-detail-grid">


                    {{-- NAME --}}
                    <div class="detail-item">

                        <div class="detail-label">

                            Customer Name

                        </div>

                        <div
                            class="detail-value"
                            id="view_customer_name"
                        >

                            -

                        </div>

                    </div>


                    {{-- CODE --}}
                    <div class="detail-item">

                        <div class="detail-label">

                            Customer Code

                        </div>

                        <div
                            class="detail-value technical-value"
                            id="view_customer_code"
                        >

                            -

                        </div>

                    </div>


                    {{-- TYPE --}}
                    <div class="detail-item">

                        <div class="detail-label">

                            Customer Type

                        </div>

                        <div
                            class="detail-value"
                            id="view_customer_type"
                        >

                            -

                        </div>

                    </div>


                    {{-- STATUS --}}
                    <div class="detail-item">

                        <div class="detail-label">

                            Status

                        </div>

                        <div
                            class="detail-value"
                            id="view_customer_status"
                        >

                            -

                        </div>

                    </div>

                </div>

            </section>


            {{-- =================================================
                CONTACT INFORMATION
            ================================================== --}}
            <section class="customer-detail-section">

                <div class="customer-section-title">

                    CONTACT INFORMATION

                </div>


                <div class="customer-detail-grid">


                    {{-- CONTACT --}}
                    <div class="detail-item">

                        <div class="detail-label">

                            Contact Person

                        </div>

                        <div
                            class="detail-value"
                            id="view_customer_contact"
                        >

                            -

                        </div>

                    </div>


                    {{-- EMAIL --}}
                    <div class="detail-item">

                        <div class="detail-label">

                            Email

                        </div>

                        <div
                            class="detail-value"
                            id="view_customer_email"
                        >

                            -

                        </div>

                    </div>


                    {{-- PHONE --}}
                    <div class="detail-item">

                        <div class="detail-label">

                            Phone

                        </div>

                        <div
                            class="detail-value technical-value"
                            id="view_customer_phone"
                        >

                            -

                        </div>

                    </div>


                    {{-- ADDRESS --}}
                    <div class="detail-item detail-item-wide">

                        <div class="detail-label">

                            Address

                        </div>

                        <div
                            class="detail-value"
                            id="view_customer_address"
                        >

                            -

                        </div>

                    </div>


                    {{-- NOTES --}}
                    <div class="detail-item detail-item-wide">

                        <div class="detail-label">

                            Notes

                        </div>

                        <div
                            class="detail-value"
                            id="view_customer_notes"
                        >

                            -

                        </div>

                    </div>

                </div>

            </section>

        </div>


        {{-- =====================================================
            VIEW FOOTER
        ====================================================== --}}
        <div class="customer-modal-footer">

            <button
                type="button"
                class="secondary-btn"
                onclick="closeCustomerViewModal()"
            >

                Back

            </button>


            <button
                type="button"
                class="primary-btn"
                id="viewEditCustomerButton"
            >

                Edit Customer

            </button>

        </div>

    </div>

</dialog>

{{-- =============================================================
    DELETE CUSTOMER MODAL
============================================================= --}}
<dialog
    id="customerDeleteModal"
    class="customer-modal customer-delete-modal"
>

    <div class="customer-modal-container customer-delete-container">

        {{-- HEADER --}}
        <div class="customer-modal-header">

            <div>

                <div class="modal-breadcrumb">
                    Customers / Users / Customers / Delete
                </div>

                <h2>
                    Delete Customer
                </h2>

                <p>
                    This action cannot be undone.
                </p>

            </div>

            <button
                type="button"
                class="modal-close-btn"
                id="closeCustomerDeleteModal"
                aria-label="Close"
            >
                ×
            </button>

        </div>


        {{-- BODY --}}
        <div class="customer-delete-body">

            <div class="customer-delete-icon">
                !
            </div>

            <div class="customer-delete-message">

                <p>
                    Are you sure you want to delete
                    <strong id="deleteCustomerName">
                        this customer
                    </strong>?
                </p>

                <span>
                    Deleting this customer will permanently remove
                    the customer record from NETASSET.
                </span>

            </div>

        </div>


        {{-- FOOTER --}}
        <div class="customer-modal-footer">

            <button
                type="button"
                class="secondary-btn"
                id="cancelCustomerDelete"
            >
                Cancel
            </button>

            <button
                type="button"
                class="delete-confirm-btn"
                id="confirmCustomerDelete"
            >
                Delete Customer
            </button>

        </div>

    </div>

</dialog>


{{-- =============================================================
    CUSTOMER MODAL / FILTER JAVASCRIPT
============================================================= --}}
<script>

document.addEventListener('DOMContentLoaded', function () {


    /* =========================================================
       CUSTOMER DATA
    ========================================================== */

    const customerDataElement =
        document.getElementById('customerData');

    let customers = [];

    if (customerDataElement) {

        try {

            customers = JSON.parse(
                customerDataElement.textContent
            );

        } catch (error) {

            console.error(
                'Unable to parse customer data.',
                error
            );

            customers = [];

        }

    }


    /* =========================================================
       ELEMENTS
    ========================================================== */

    const formModal =
        document.getElementById('customerFormModal');

    const viewModal =
        document.getElementById('customerViewModal');

    const customerForm =
        document.getElementById('customerForm');

    const searchInput =
        document.getElementById('customerSearch');

    const typeFilter =
        document.getElementById('customerTypeFilter');

    const statusFilter =
        document.getElementById('customerStatusFilter');

    const visibleCount =
        document.getElementById('customerVisibleCount');

    const deleteModal =
    document.getElementById('customerDeleteModal');

const deleteCustomerName =
    document.getElementById('deleteCustomerName');

const confirmCustomerDelete =
    document.getElementById('confirmCustomerDelete');

const cancelCustomerDelete =
    document.getElementById('cancelCustomerDelete');

const closeCustomerDeleteModal =
    document.getElementById('closeCustomerDeleteModal');

let selectedDeleteForm = null;    


    /* =========================================================
       FORM ELEMENTS
    ========================================================== */

    const formTitle =
        document.getElementById('customerFormTitle');

    const formDescription =
        document.getElementById('customerFormDescription');

    const submitButton =
        document.getElementById('customerSubmitButton');

    const methodContainer =
        document.getElementById('customerMethod');


    /* =========================================================
       FORM INPUTS
    ========================================================== */

    const formName =
        document.getElementById('form_customer_name');

    const formCode =
        document.getElementById('form_customer_code');

    const formType =
        document.getElementById('form_customer_type');

    const formStatus =
        document.getElementById('form_customer_status');

    const formContact =
        document.getElementById('form_customer_contact');

    const formEmail =
        document.getElementById('form_customer_email');

    const formPhone =
        document.getElementById('form_customer_phone');

    const formAddress =
        document.getElementById('form_customer_address');

    const formNotes =
        document.getElementById('form_customer_notes');


    /* =========================================================
       OPEN ADD CUSTOMER
    ========================================================== */

    const openAddButton =
        document.getElementById('openAddCustomerModal');

    if (openAddButton) {

        openAddButton.addEventListener(
            'click',
            function () {

                openAddCustomerModal();

            }
        );

    }


    /* =========================================================
       OPEN ADD MODAL
    ========================================================== */

    window.openAddCustomerModal = function () {

        if (!formModal) {
            return;
        }


        customerForm.reset();


        customerForm.action =
            "{{ route('customers.store') }}";


        methodContainer.innerHTML = '';


        formTitle.textContent =
            'Add Customer';


        formDescription.textContent =
            'Create a new customer record in NETASSET.';


        submitButton.textContent =
            'Add Customer';


        formStatus.value =
            'active';


        formModal.showModal();

    };


    /* =========================================================
       CLOSE FORM MODAL
    ========================================================== */

    window.closeCustomerFormModal = function () {

        if (formModal) {

            formModal.close();

        }

    };


    /* =========================================================
       OPEN EDIT MODAL
    ========================================================== */

    window.openEditCustomerModal = function (customer) {

        if (!customer || !formModal) {
            return;
        }


        customerForm.action =
            "{{ url('/customers') }}/" +
            customer.id;


        methodContainer.innerHTML =
            '<input type="hidden" name="_method" value="PUT">';


        formTitle.textContent =
            'Edit Customer';


        formDescription.textContent =
            'Update the customer information stored in NETASSET.';


        submitButton.textContent =
            'Save Changes';


        formName.value =
            customer.name ?? '';


        formCode.value =
            customer.customer_code ?? '';


        formType.value =
            customer.customer_type ?? '';


        formStatus.value =
            customer.status ?? 'active';


        formContact.value =
            customer.contact ?? '';


        formEmail.value =
            customer.email ?? '';


        formPhone.value =
            customer.phone ?? '';


        formAddress.value =
            customer.address ?? '';


        formNotes.value =
            customer.notes ?? '';


        formModal.showModal();

    };


    /* =========================================================
       OPEN VIEW MODAL
    ========================================================== */

    window.openCustomerViewModal = function (customer) {

        if (!customer || !viewModal) {
            return;
        }


        document.getElementById(
            'view_customer_name'
        ).textContent =
            customer.name || '-';


        document.getElementById(
            'view_customer_code'
        ).textContent =
            customer.customer_code || '-';


        document.getElementById(
            'view_customer_type'
        ).innerHTML =
            customerTypeBadge(customer.customer_type);


        document.getElementById(
            'view_customer_status'
        ).innerHTML =
            customerStatusBadge(customer.status);


        document.getElementById(
            'view_customer_contact'
        ).textContent =
            customer.contact || '-';


        document.getElementById(
            'view_customer_email'
        ).textContent =
            customer.email || '-';


        document.getElementById(
            'view_customer_phone'
        ).textContent =
            customer.phone || '-';


        document.getElementById(
            'view_customer_address'
        ).textContent =
            customer.address || '-';


        document.getElementById(
            'view_customer_notes'
        ).textContent =
            customer.notes || '-';


        const editButton =
            document.getElementById(
                'viewEditCustomerButton'
            );


        if (editButton) {

            editButton.onclick = function () {

                closeCustomerViewModal();

                openEditCustomerModal(customer);

            };

        }


        viewModal.showModal();

    };


    /* =========================================================
       CLOSE VIEW MODAL
    ========================================================== */

    window.closeCustomerViewModal = function () {

        if (viewModal) {

            viewModal.close();

        }

    };


    /* =========================================================
       TYPE BADGE
    ========================================================== */

    function customerTypeBadge(type) {

        if (!type) {

            return '-';

        }


        const normalized =
            String(type).toLowerCase();


        const label =
            String(type).toUpperCase();


        return `
            <span
                class="customer-type-badge customer-type-${normalized}"
            >
                ${escapeHtml(label)}
            </span>
        `;

    }


    /* =========================================================
       STATUS BADGE
    ========================================================== */

    function customerStatusBadge(status) {

        if (!status) {

            return '-';

        }


        const normalized =
            String(status).toLowerCase();


        return `
            <span
                class="customer-status-badge status-${normalized}"
            >
                <i class="customer-status-dot"></i>
                ${escapeHtml(normalized.toUpperCase())}
            </span>
        `;

    }


    /* =========================================================
       ESCAPE HTML
    ========================================================== */

    function escapeHtml(value) {

        return String(value)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');

    }


    /* =========================================================
       ROW ACTIONS
    ========================================================== */

    document.querySelectorAll(
        '.customer-row .view-btn'
    ).forEach(function (button) {

        button.addEventListener(
            'click',
            function () {

                const customerId =
                    String(
                        button.dataset.customerId
                    );


                const customer =
                    customers.find(function (item) {

                        return String(item.id) === customerId;

                    });


                if (customer) {

                    openCustomerViewModal(customer);

                }

            }
        );

    });


    document.querySelectorAll(
        '.customer-row .edit-btn'
    ).forEach(function (button) {

        button.addEventListener(
            'click',
            function () {

                const customerId =
                    String(
                        button.dataset.customerId
                    );


                const customer =
                    customers.find(function (item) {

                        return String(item.id) === customerId;

                    });


                if (customer) {

                    openEditCustomerModal(customer);

                }

            }
        );

    });

    /* =========================================================
   DELETE CUSTOMER MODAL
========================================================= */

document.querySelectorAll(
    '.customer-delete-form'
).forEach(function (form) {

    form.addEventListener(
        'submit',
        function (event) {

            event.preventDefault();

            selectedDeleteForm = form;

            const customerName =
                form.dataset.customerName || 'this customer';

            if (deleteCustomerName) {
                deleteCustomerName.textContent =
                    customerName;
            }

            if (deleteModal) {
                deleteModal.showModal();
            }

        }
    );

});


/* CONFIRM DELETE */

if (confirmCustomerDelete) {

    confirmCustomerDelete.addEventListener(
        'click',
        function () {

            if (selectedDeleteForm) {

                selectedDeleteForm.submit();

            }

        }
    );

}


/* CANCEL */

if (cancelCustomerDelete) {

    cancelCustomerDelete.addEventListener(
        'click',
        function () {

            if (deleteModal) {
                deleteModal.close();
            }

            selectedDeleteForm = null;

        }
    );

}


/* CLOSE BUTTON */

if (closeCustomerDeleteModal) {

    closeCustomerDeleteModal.addEventListener(
        'click',
        function () {

            if (deleteModal) {
                deleteModal.close();
            }

            selectedDeleteForm = null;

        }
    );

}


/* BACKDROP CLICK */

if (deleteModal) {

    deleteModal.addEventListener(
        'click',
        function (event) {

            if (event.target === deleteModal) {

                deleteModal.close();

                selectedDeleteForm = null;

            }

        }
    );

}


    /* =========================================================
       SEARCH + FILTER
    ========================================================== */

    function applyCustomerFilters() {

        const search =
            (searchInput?.value || '')
                .trim()
                .toLowerCase();


        const selectedType =
            (typeFilter?.value || '')
                .toLowerCase();


        const selectedStatus =
            (statusFilter?.value || '')
                .toLowerCase();


        const rows =
            document.querySelectorAll(
                '#customerTableBody .customer-row'
            );


        let count = 0;


        rows.forEach(function (row) {

            const rowSearch =
                row.dataset.search || '';


            const rowType =
                row.dataset.type || '';


            const rowStatus =
                row.dataset.status || '';


            const matchesSearch =
                !search ||
                rowSearch.includes(search);


            const matchesType =
                !selectedType ||
                rowType === selectedType;


            const matchesStatus =
                !selectedStatus ||
                rowStatus === selectedStatus;


            const visible =
                matchesSearch &&
                matchesType &&
                matchesStatus;


            row.style.display =
                visible ? '' : 'none';


            if (visible) {

                count++;

            }

        });


        if (visibleCount) {

            visibleCount.textContent =
                count;

        }

    }


    if (searchInput) {

        searchInput.addEventListener(
            'input',
            applyCustomerFilters
        );

    }


    if (typeFilter) {

        typeFilter.addEventListener(
            'change',
            applyCustomerFilters
        );

    }


    if (statusFilter) {

        statusFilter.addEventListener(
            'change',
            applyCustomerFilters
        );

    }


    /* =========================================================
       STATISTIC FILTERS
    ========================================================== */

    document.querySelectorAll(
        '.customer-stat-card'
    ).forEach(function (card) {

        card.addEventListener(
            'click',
            function () {

                const filter =
                    card.dataset.filter || '';

                const filterType =
                    card.dataset.filterType || '';


                if (filterType === 'type') {

                    if (typeFilter) {

                        typeFilter.value =
                            filter;

                    }

                    if (statusFilter) {

                        statusFilter.value =
                            '';

                    }

                } else {

                    if (typeFilter) {

                        typeFilter.value =
                            '';

                    }

                    if (statusFilter) {

                        statusFilter.value =
                            '';

                    }

                }


                document.querySelectorAll(
                    '.customer-stat-card'
                ).forEach(function (item) {

                    item.classList.remove(
                        'active-stat'
                    );

                });


                card.classList.add(
                    'active-stat'
                );


                applyCustomerFilters();

            }
        );

    });


    /* =========================================================
       MODAL BACKDROP CLICK
    ========================================================== */

    if (formModal) {

        formModal.addEventListener(
            'click',
            function (event) {

                if (
                    event.target === formModal
                ) {

                    closeCustomerFormModal();

                }

            }
        );

    }


    if (viewModal) {

        viewModal.addEventListener(
            'click',
            function (event) {

                if (
                    event.target === viewModal
                ) {

                    closeCustomerViewModal();

                }

            }
        );

    }


});

</script>



@endsection
