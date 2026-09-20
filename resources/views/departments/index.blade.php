@extends('layouts.app')

@section('title', 'Departments')

@push('styles')
    @vite('resources/css/departments.css')
@endpush


{{-- =========================================================
    BREADCRUMB
========================================================= --}}
@section('breadcrumb')

    <span>
        Master Data
    </span>

    <span class="breadcrumb-separator">
        /
    </span>

    <span>
        Departments
    </span>

@endsection


{{-- =========================================================
    TOPBAR TITLE
========================================================= --}}
@section('topbar_title')

    Departments

@endsection


{{-- =========================================================
    TOPBAR SUBTITLE
========================================================= --}}
@section('topbar_subtitle')

    Manage organizational departments and their system status in NETASSET.

@endsection


{{-- =========================================================
    TOPBAR ACTION
========================================================= --}}
@section('topbar_actions')

    <button
        type="button"
        class="topbar-action-primary"
        id="addDepartmentButton"
    >
        + Add Department
    </button>

@endsection


{{-- =========================================================
    CONTENT
========================================================= --}}
@section('content')

<div class="departments-page">

    <div class="department-content">


        {{-- =====================================================
            MAIN PANEL
        ====================================================== --}}
        <div class="department-panel">


            {{-- =================================================
                TOOLBAR
            ================================================== --}}
            <div class="department-toolbar">


                {{-- SEARCH --}}
                <div class="department-search">

                    <span class="department-search-icon">
                        ⌕
                    </span>

                    <input
                        type="text"
                        id="departmentSearch"
                        placeholder="Search by code, name, or description..."
                        autocomplete="off"
                    >

                </div>


                {{-- STATUS FILTER --}}
                <div class="department-filter">

                    <label for="departmentStatusFilter">
                        Status
                    </label>

                    <select id="departmentStatusFilter">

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
                STATISTICS
            ================================================== --}}
            <div class="department-stats">


                {{-- TOTAL DEPARTMENTS --}}
                <div
                    class="department-stat-card active-stat"
                    data-status=""
                    data-filter="all"
                    role="button"
                    tabindex="0"
                >

                    <div class="stat-label">
                        TOTAL DEPARTMENTS
                    </div>

                    <div class="stat-value">
                        {{ $totalDepartments ?? $departments->count() }}
                    </div>

                </div>


                {{-- ACTIVE --}}
                <div
                    class="department-stat-card"
                    data-status="active"
                    data-filter="active"
                    role="button"
                    tabindex="0"
                >

                    <div class="stat-label">
                        ACTIVE
                    </div>

                    <div class="stat-value">
                        {{ $activeDepartments ?? $departments->where('status', 'active')->count() }}
                    </div>

                </div>


                {{-- INACTIVE --}}
                <div
                    class="department-stat-card"
                    data-status="inactive"
                    data-filter="inactive"
                    role="button"
                    tabindex="0"
                >

                    <div class="stat-label">
                        INACTIVE
                    </div>

                    <div class="stat-value">
                        {{ $inactiveDepartments ?? $departments->where('status', 'inactive')->count() }}
                    </div>

                </div>

            </div>


            {{-- =================================================
                TABLE
            ================================================== --}}
            <div class="department-table-wrapper">

                <table class="department-table">

                    <thead>

                        <tr>

                            <th>
                                CODE
                            </th>

                            <th>
                                DEPARTMENT
                            </th>

                            <th>
                                DESCRIPTION
                            </th>

                            <th>
                                STATUS
                            </th>

                            <th>
                                ACTIONS
                            </th>

                        </tr>

                    </thead>


                    <tbody>

                        @forelse ($departments as $department)

                            <tr
                                class="department-row"
                                data-status="{{ $department->status }}"
                                data-search="{{ strtolower(
                                    $department->code . ' ' .
                                    $department->name . ' ' .
                                    ($department->description ?? '')
                                ) }}"
                            >


                                {{-- =================================================
                                    CODE
                                ================================================== --}}
                                <td>

                                    <span class="department-code">
                                        {{ $department->code }}
                                    </span>

                                </td>


                                {{-- =================================================
                                    DEPARTMENT
                                ================================================== --}}
                                <td>

                                    <div class="department-identity">

                                        <div class="department-avatar">
                                            {{ strtoupper(substr($department->name, 0, 1)) }}
                                        </div>

                                        <div class="department-identity-copy">

                                            <span class="department-name">
                                                {{ $department->name }}
                                            </span>

                                        </div>

                                    </div>

                                </td>


                                {{-- =================================================
                                    DESCRIPTION
                                ================================================== --}}
                                <td>

                                    <span class="department-description">
                                        {{ $department->description ?: '—' }}
                                    </span>

                                </td>


                                {{-- =================================================
                                    STATUS
                                ================================================== --}}
                                <td>

                                    @if ($department->status === 'active')

                                        <span class="department-status-badge department-status-active">

                                            <span class="department-status-dot"></span>

                                            Active

                                        </span>

                                    @else

                                        <span class="department-status-badge department-status-inactive">

                                            <span class="department-status-dot"></span>

                                            Inactive

                                        </span>

                                    @endif

                                </td>


                                {{-- =================================================
                                    ACTIONS
                                ================================================== --}}
                                <td>

                                    <div class="department-table-actions">


                                        {{-- VIEW --}}
                                        <button
                                            type="button"
                                            class="department-action-btn"
                                            title="View"
                                            data-department-view

                                            data-department-id="{{ $department->id }}"
                                            data-department-code="{{ $department->code }}"
                                            data-department-name="{{ $department->name }}"
                                            data-department-description="{{ $department->description ?? '' }}"
                                            data-department-status="{{ $department->status }}"
                                        >
                                            View
                                        </button>


                                        {{-- EDIT --}}
                                        <button
                                            type="button"
                                            class="department-action-btn department-action-edit"
                                            title="Edit"
                                            data-department-edit

                                            data-department-id="{{ $department->id }}"
                                            data-department-code="{{ $department->code }}"
                                            data-department-name="{{ $department->name }}"
                                            data-department-description="{{ $department->description ?? '' }}"
                                            data-department-status="{{ $department->status }}"
                                        >
                                            Edit
                                        </button>


                                        {{-- DELETE --}}
<button
    type="button"
    class="department-action-btn department-action-delete"
    title="Delete"
    data-department-delete
    data-department-id="{{ $department->id }}"
    data-department-code="{{ $department->code }}"
    data-department-name="{{ $department->name }}"
>
    Delete
</button>


                                    </div>

                                </td>

                            </tr>


                        @empty

                            <tr>

                                <td
                                    colspan="5"
                                    class="department-empty-state"
                                >
                                    No departments found.
                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>


            {{-- =================================================
                TABLE FOOTER
            ================================================== --}}
            <div class="department-table-footer">

                <span>
                    Showing
                    <strong id="visibleDepartmentsCount">
                        {{ $totalDepartments ?? $departments->count() }}
                    </strong>
                    departments
                </span>

            </div>


        </div>

    </div>

</div>


{{-- =========================================================
    ADD DEPARTMENT MODAL
========================================================= --}}
<div
    class="department-modal"
    id="departmentModal"
    aria-hidden="true"
>

    <div
        class="department-modal-overlay"
        id="departmentModalOverlay"
    ></div>


    <div
        class="department-modal-dialog"
        role="dialog"
        aria-modal="true"
        aria-labelledby="departmentModalTitle"
    >


        {{-- =================================================
            MODAL HEADER
        ================================================== --}}
        <div class="department-modal-header">

            <div>

                <div class="modal-breadcrumb">
                    Master Data / Departments
                </div>

                <h2 id="departmentModalTitle">
                    Add Department
                </h2>

                <p>
                    Create a new organizational department in NETASSET.
                </p>

            </div>


            <button
                type="button"
                class="department-modal-close"
                id="closeDepartmentModal"
                aria-label="Close"
            >
                ×
            </button>

        </div>


        {{-- =================================================
            FORM
        ================================================== --}}
        <form
            id="departmentForm"
            method="POST"
            action="{{ route('departments.store') }}"
        >

            @csrf


            <div class="department-form-body">


                {{-- =================================================
                    DEPARTMENT INFORMATION
                ================================================== --}}
                <div class="form-section">

                    <div class="form-section-title">
                        DEPARTMENT INFORMATION
                    </div>


                    <div class="department-form-grid">


                        {{-- CODE --}}
                        <div class="form-group">

                            <label for="department_code">
                                Department Code
                                <span>*</span>
                            </label>

                            <input
                                type="text"
                                id="department_code"
                                name="code"
                                placeholder="DPT-001"
                                autocomplete="off"
                                required
                            >

                        </div>


                        {{-- NAME --}}
                        <div class="form-group">

                            <label for="department_name">
                                Department Name
                                <span>*</span>
                            </label>

                            <input
                                type="text"
                                id="department_name"
                                name="name"
                                placeholder="Network Operations"
                                required
                            >

                        </div>


                        {{-- DESCRIPTION --}}
                        <div class="form-group form-group-full">

                            <label for="department_description">
                                Description
                            </label>

                            <textarea
                                id="department_description"
                                name="description"
                                rows="4"
                                placeholder="Describe the department..."
                            ></textarea>

                        </div>


                        {{-- STATUS --}}
                        <div class="form-group">

                            <label for="department_status">
                                Status
                                <span>*</span>
                            </label>

                            <select
                                id="department_status"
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


            </div>


            {{-- =================================================
                MODAL FOOTER
            ================================================== --}}
            <div class="department-modal-footer">

                <button
                    type="button"
                    class="secondary-btn"
                    id="cancelDepartmentModal"
                >
                    Cancel
                </button>

                <button
                    type="submit"
                    class="primary-btn"
                >
                    Add Department
                </button>

            </div>


        </form>

    </div>

</div>


{{-- =========================================================
    VIEW DEPARTMENT MODAL
========================================================= --}}
<div
    class="department-modal"
    id="viewDepartmentModal"
    aria-hidden="true"
>

    <div
        class="department-modal-overlay"
        id="viewDepartmentModalOverlay"
    ></div>


    <div
        class="department-modal-dialog department-view-dialog"
        role="dialog"
        aria-modal="true"
        aria-labelledby="viewDepartmentTitle"
    >


        {{-- HEADER --}}
        <div class="department-modal-header">

            <div>

                <div class="modal-breadcrumb">
                    Master Data / Departments
                </div>

                <h2 id="viewDepartmentTitle">
                    Department Details
                </h2>

                <p>
                    View department information.
                </p>

            </div>


            <button
                type="button"
                class="department-modal-close"
                id="closeViewDepartmentModal"
                aria-label="Close"
            >
                ×
            </button>

        </div>


        {{-- BODY --}}
        <div class="department-view-body">


            {{-- IDENTITY --}}
            <div class="department-view-identity">

                <div
                    class="department-view-avatar"
                    id="viewDepartmentIcon"
                >
                    D
                </div>


                <div class="department-view-identity-copy">

                    <h3 id="viewDepartmentName">
                        —
                    </h3>

                    <span id="viewDepartmentCode">
                        —
                    </span>

                </div>

            </div>


            {{-- DETAILS --}}
            <div class="department-detail-grid">


                {{-- CODE --}}
                <div class="department-detail-item">

                    <span>
                        Department Code
                    </span>

                    <strong id="viewDepartmentCodeDetail">
                        —
                    </strong>

                </div>


                {{-- STATUS --}}
                <div class="department-detail-item">

                    <span>
                        Status
                    </span>

                    <strong id="viewDepartmentStatus">
                        —
                    </strong>

                </div>


                {{-- DESCRIPTION --}}
                <div class="department-detail-item department-detail-full">

                    <span>
                        Description
                    </span>

                    <strong id="viewDepartmentDescription">
                        —
                    </strong>

                </div>


            </div>


        </div>


        {{-- FOOTER --}}
        <div class="department-modal-footer">

            <button
                type="button"
                class="secondary-btn"
                id="closeViewDepartmentButton"
            >
                Close
            </button>

        </div>


    </div>

</div>


{{-- =========================================================
    EDIT DEPARTMENT MODAL
========================================================= --}}
<div
    class="department-modal"
    id="editDepartmentModal"
    aria-hidden="true"
>

    <div
        class="department-modal-overlay"
        id="editDepartmentModalOverlay"
    ></div>


    <div
        class="department-modal-dialog"
        role="dialog"
        aria-modal="true"
        aria-labelledby="editDepartmentTitle"
    >


        {{-- HEADER --}}
        <div class="department-modal-header">

            <div>

                <div class="modal-breadcrumb">
                    Master Data / Departments
                </div>

                <h2 id="editDepartmentTitle">
                    Edit Department
                </h2>

                <p>
                    Update department information.
                </p>

            </div>


            <button
                type="button"
                class="department-modal-close"
                id="closeEditDepartmentModal"
                aria-label="Close"
            >
                ×
            </button>

        </div>


        {{-- FORM --}}
        <form
            method="POST"
            id="editDepartmentForm"
        >

            @csrf

            @method('PUT')


            <div class="department-form-body">


                {{-- =================================================
                    DEPARTMENT INFORMATION
                ================================================== --}}
                <div class="form-section">

                    <div class="form-section-title">
                        DEPARTMENT INFORMATION
                    </div>


                    <div class="department-form-grid">


                        {{-- CODE --}}
                        <div class="form-group">

                            <label for="edit_department_code">
                                Department Code
                                <span>*</span>
                            </label>

                            <input
                                type="text"
                                id="edit_department_code"
                                name="code"
                                autocomplete="off"
                                required
                            >

                        </div>


                        {{-- NAME --}}
                        <div class="form-group">

                            <label for="edit_department_name">
                                Department Name
                                <span>*</span>
                            </label>

                            <input
                                type="text"
                                id="edit_department_name"
                                name="name"
                                required
                            >

                        </div>


                        {{-- DESCRIPTION --}}
                        <div class="form-group form-group-full">

                            <label for="edit_department_description">
                                Description
                            </label>

                            <textarea
                                id="edit_department_description"
                                name="description"
                                rows="4"
                            ></textarea>

                        </div>


                        {{-- STATUS --}}
                        <div class="form-group">

                            <label for="edit_department_status">
                                Status
                                <span>*</span>
                            </label>

                            <select
                                id="edit_department_status"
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


            </div>


            {{-- =================================================
                FOOTER
            ================================================== --}}
            <div class="department-modal-footer">

                <button
                    type="button"
                    class="secondary-btn"
                    id="cancelEditDepartment"
                >
                    Cancel
                </button>

                <button
                    type="submit"
                    class="primary-btn"
                >
                    Save Changes
                </button>

            </div>


        </form>

    </div>

</div>

{{-- =========================================================
    DELETE DEPARTMENT MODAL
========================================================= --}}

<div
    class="department-modal"
    id="deleteDepartmentModal"
    aria-hidden="true"
>

    <div
        class="department-modal-overlay"
        id="deleteDepartmentModalOverlay"
    ></div>


    <div
        class="department-modal-dialog department-delete-dialog"
        role="dialog"
        aria-modal="true"
        aria-labelledby="deleteDepartmentTitle"
    >

        {{-- HEADER --}}
        <div class="department-modal-header">

            <div>

                <div class="modal-breadcrumb">
                    Master Data / Departments
                </div>

                <h2 id="deleteDepartmentTitle">
                    Delete
                </h2>

                <p>
                    Permanently remove this NETASSET department.
                </p>

            </div>


            <button
                type="button"
                class="department-modal-close"
                id="closeDeleteDepartmentModal"
                aria-label="Close"
            >
                ×
            </button>

        </div>


        {{-- BODY --}}
        <div class="department-delete-body">

            {{-- DEPARTMENT IDENTITY --}}
            <div class="department-delete-identity">

                <div
                    class="department-delete-avatar"
                    id="deleteDepartmentAvatar"
                >
                    D
                </div>


                <div class="department-delete-identity-copy">

                    <strong id="deleteDepartmentName">
                        —
                    </strong>

                    <span id="deleteDepartmentCode">
                        —
                    </span>

                </div>

            </div>


            {{-- WARNING --}}
            <div class="department-delete-warning">

                <strong>
                    Are you sure you want to delete this department?
                </strong>

                <p>
                    This action cannot be undone. The department
                    and its associated information will be permanently removed.
                </p>

            </div>

        </div>


        {{-- FOOTER --}}
        <div class="department-modal-footer">

            <button
                type="button"
                class="secondary-btn"
                id="cancelDeleteDepartment"
            >
                Cancel
            </button>


            <form
                method="POST"
                id="deleteDepartmentForm"
                action=""
                class="department-delete-form"
            >

                @csrf

                @method('DELETE')

                <button
                    type="submit"
                    class="primary-btn department-delete-confirm-btn"
                >
                    Delete Department
                </button>

            </form>

        </div>

    </div>

</div>

{{-- =========================================================
    DELETE DEPARTMENT MODAL
========================================================= --}}
<div
    class="department-modal"
    id="deleteDepartmentModal"
    aria-hidden="true"
>

    <div
        class="department-modal-overlay"
        id="deleteDepartmentModalOverlay"
    ></div>


    <div
        class="department-modal-dialog department-delete-dialog"
        role="dialog"
        aria-modal="true"
        aria-labelledby="deleteDepartmentTitle"
    >

        {{-- HEADER --}}
        <div class="department-modal-header">

            <div>

                <div class="modal-breadcrumb">
                    Master Data / Departments
                </div>

                <h2 id="deleteDepartmentTitle">
                    Delete 
                </h2>

                <p>
                    Permanently remove this NETASSET department.
                </p>

            </div>


            <button
                type="button"
                class="department-modal-close"
                id="closeDeleteDepartmentModal"
                aria-label="Close"
            >
                ×
            </button>

        </div>


        {{-- DELETE FORM --}}
        <form
            id="deleteDepartmentForm"
            method="POST"
            action=""
        >

            @csrf

            @method('DELETE')


            {{-- BODY --}}
            <div class="department-delete-body">

                {{-- DEPARTMENT IDENTITY --}}
                <div class="department-delete-identity">

                    <div
                        class="department-delete-avatar"
                        id="deleteDepartmentAvatar"
                    >
                        D
                    </div>


                    <div class="department-delete-identity-copy">

                        <strong id="deleteDepartmentName">
                            —
                        </strong>

                        <span id="deleteDepartmentCode">
                            —
                        </span>

                    </div>

                </div>


                {{-- WARNING --}}
                <div class="department-delete-warning">

                    <strong>
                        Are you sure you want to delete this department?
                    </strong>

                    <p>
                        This action cannot be undone. The department
                        and its associated information will be permanently removed.
                    </p>

                </div>

            </div>


            {{-- FOOTER --}}
            <div class="department-modal-footer">

                <button
                    type="button"
                    class="secondary-btn department-delete-cancel"
                    id="cancelDeleteDepartment"
                >
                    Cancel
                </button>


                <button
                    type="submit"
                    class="primary-btn department-delete-confirm"
                >
                    Delete Department
                </button>

            </div>

        </form>

    </div>

</div>

@endsection
