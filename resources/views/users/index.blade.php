@extends('layouts.app')

@section('title', 'Users')

@push('styles')
    @vite('resources/css/users.css')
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
        Users
    </span>

@endsection


{{-- =========================================================
    TOPBAR TITLE
========================================================= --}}
@section('topbar_title')

    Users

@endsection


{{-- =========================================================
    TOPBAR SUBTITLE
========================================================= --}}
@section('topbar_subtitle')

    Manage system users, employee access, roles, and account status in NETASSET.

@endsection


{{-- =========================================================
    TOPBAR ACTION
========================================================= --}}
@section('topbar_actions')

    <button
        type="button"
        class="topbar-action-primary"
        id="addUserButton"
    >
        + Add User
    </button>

@endsection


{{-- =========================================================
    CONTENT
========================================================= --}}
@section('content')

<div class="users-page">

    <div class="user-content">


        {{-- =====================================================
            SEARCH / FILTER PANEL
        ====================================================== --}}
        <div class="user-panel">


            {{-- =================================================
                TOOLBAR
            ================================================== --}}
            <div class="user-toolbar">


                {{-- SEARCH --}}
                <div class="user-search">

                    <span class="user-search-icon">
                        ⌕
                    </span>

                    <input
                        type="text"
                        id="userSearch"
                        placeholder="Search by employee ID, name, email, department, or role..."
                        autocomplete="off"
                    >

                </div>


                {{-- STATUS FILTER --}}
                <div class="user-filter">

                    <select id="userStatusFilter">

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

            </div>



            {{-- =================================================
                STATISTICS
            ================================================== --}}
            <div class="user-stats">


                {{-- TOTAL USERS --}}
                <div
                    class="user-stat-card active-stat"
                    data-status=""
                    data-filter="all"
                    role="button"
                    tabindex="0"
                >

                    <div class="stat-label">
                        TOTAL USERS
                    </div>

                    <div class="stat-value">
                        {{ $totalUsers ?? $users->count() }}
                    </div>

                </div>


                {{-- ACTIVE --}}
                <div
                    class="user-stat-card"
                    data-status="active"
                    data-filter="active"
                    role="button"
                    tabindex="0"
                >

                    <div class="stat-label">
                        ACTIVE
                    </div>

                    <div class="stat-value">
                        {{ $activeUsers ?? $users->where('status', 'active')->count() }}
                    </div>

                </div>


                {{-- INACTIVE --}}
                <div
                    class="user-stat-card"
                    data-status="inactive"
                    data-filter="inactive"
                    role="button"
                    tabindex="0"
                >

                    <div class="stat-label">
                        INACTIVE
                    </div>

                    <div class="stat-value">
                        {{ $inactiveUsers ?? $users->where('status', 'inactive')->count() }}
                    </div>

                </div>

            </div>



            {{-- =================================================
                TABLE
            ================================================== --}}
            <div class="user-table-wrapper">

                <table class="user-table">

                    <thead>

                        <tr>

                            <th>
                                USER
                            </th>

                            <th>
                                EMPLOYEE ID
                            </th>

                            <th>
                                DEPARTMENT
                            </th>

                            <th>
                                ROLE
                            </th>

                            <th>
                                STATUS
                            </th>

                            <th>
                                ACTIONS
                            </th>

                        </tr>

                    </thead>


                    <tbody id="usersTableBody">


                        @forelse ($users as $user)

                            @php

                                $userStatus = strtolower(
                                    $user->status ?? ''
                                );

                                $searchData = strtolower(
                                    ($user->employee_id ?? '') . ' ' .
                                    ($user->name ?? '') . ' ' .
                                    ($user->email ?? '') . ' ' .
                                    ($user->department ?? '') . ' ' .
                                    ($user->role ?? '')
                                );

                                $initials = strtoupper(
                                    substr(
                                        trim($user->name ?? ''),
                                        0,
                                        2
                                    )
                                );

                            @endphp


                            <tr
                                class="user-row"

                                data-search="{{ $searchData }}"

                                data-status="{{ $userStatus }}"
                            >


                                {{-- =================================
                                    USER
                                ================================== --}}
                                <td>

                                    <div class="user-identity">


                                        <div class="user-avatar">
                                            {{ $initials ?: '--' }}
                                        </div>


                                        <div class="user-identity-copy">

                                            <div class="user-name">
                                                {{ $user->name ?: '-' }}
                                            </div>

                                            <div class="user-email">
                                                {{ $user->email ?: '-' }}
                                            </div>

                                        </div>

                                    </div>

                                </td>



                                {{-- =================================
                                    EMPLOYEE ID
                                ================================== --}}
                                <td>

                                    <span class="technical-value">
                                        {{ $user->employee_id ?: '-' }}
                                    </span>

                                </td>



                                {{-- =================================
                                    DEPARTMENT
                                ================================== --}}
                                <td>

                                    <span class="user-department">
                                        {{ $user->department ?: '-' }}
                                    </span>

                                </td>



                                {{-- =================================
                                    ROLE
                                ================================== --}}
                                <td>

                                    @if ($user->role)

                                        <span class="user-role-badge">
                                            {{ $user->role }}
                                        </span>

                                    @else

                                        -

                                    @endif

                                </td>



                                {{-- =================================
                                    STATUS
                                ================================== --}}
                                <td>

                                    @if ($user->status)

                                        <span
                                            class="status-badge status-{{ $userStatus }}"
                                        >

                                            <span class="status-dot">
                                            </span>

                                            {{ strtoupper($user->status) }}

                                        </span>

                                    @else

                                        -

                                    @endif

                                </td>



                                {{-- =================================
                                    ACTIONS
                                ================================== --}}
                                <td>

                                    <div class="table-actions">


                                        {{-- VIEW --}}
                                        <button
                                            type="button"
                                            class="action-btn view-btn"
                                            data-user-action="view"

                                            data-user-id="{{ $user->id }}"
                                            data-user-name="{{ $user->name }}"
                                            data-user-email="{{ $user->email }}"
                                            data-user-employee-id="{{ $user->employee_id }}"
                                            data-user-department="{{ $user->department }}"
                                            data-user-role="{{ $user->role }}"
                                            data-user-status="{{ $user->status }}"
                                        >
                                            View
                                        </button>



                                        {{-- EDIT --}}
                                        <button
                                            type="button"
                                            class="action-btn edit-btn"
                                            data-user-action="edit"

                                            data-user-id="{{ $user->id }}"
                                            data-user-name="{{ $user->name }}"
                                            data-user-email="{{ $user->email }}"
                                            data-user-employee-id="{{ $user->employee_id }}"
                                            data-user-department="{{ $user->department }}"
                                            data-user-role="{{ $user->role }}"
                                            data-user-status="{{ $user->status }}"
                                        >
                                            Edit
                                        </button>



                                        {{-- DELETE --}}
                                       {{-- DELETE --}}
<button
    type="button"
    class="action-btn delete-btn"
    data-user-action="delete"

    data-user-id="{{ $user->id }}"
    data-user-name="{{ $user->name }}"
    data-user-email="{{ $user->email }}"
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
                                    class="empty-state"
                                >
                                    No users found.
                                </td>

                            </tr>

                        @endforelse


                    </tbody>

                </table>

            </div>



            {{-- =================================================
                FOOTER
            ================================================== --}}
            <div class="user-table-footer">

                <span>

                    Showing

                    <strong id="userResultCount">
                        {{ $users->count() }}
                    </strong>

                    users

                </span>

            </div>


        </div>

    </div>

</div>



{{-- =============================================================
    ADD USER MODAL
============================================================= --}}
<dialog
    id="userFormModal"
    class="user-modal"
>


    <div class="user-modal-container">


        {{-- =====================================================
            MODAL HEADER
        ====================================================== --}}
        <div class="user-modal-header">

            <div>

                <div class="modal-breadcrumb">
                    Master Data / Users
                </div>

                <h2 id="userFormTitle">
                    Add User
                </h2>

                <p id="userFormDescription">
                    Create a new NETASSET system user.
                </p>

            </div>


            <button
                type="button"
                class="modal-close-btn"
                id="closeUserModal"
            >
                ×
            </button>

        </div>



        {{-- =====================================================
            ADD / EDIT FORM
        ====================================================== --}}
        <form
            id="userForm"
            method="POST"
            action="{{ route('users.store') }}"
        >

            @csrf


            <div id="userMethod">
            </div>



            <div class="user-form-body">


                {{-- =================================================
                    ACCOUNT INFORMATION
                ================================================== --}}
                <div class="form-section">

                    <div class="form-section-title">
                        ACCOUNT INFORMATION
                    </div>


                    <div class="form-grid">


                        {{-- EMPLOYEE ID --}}
                        <div class="form-group">

                            <label for="form_employee_id">
                                Employee ID
                            </label>

                            <input
                                type="text"
                                name="employee_id"
                                id="form_employee_id"
                                placeholder="EMP-0011"
                                autocomplete="off"
                                required
                            >

                        </div>



                        {{-- FULL NAME --}}
                        <div class="form-group">

                            <label for="form_name">
                                Full Name
                                <span>*</span>
                            </label>

                            <input
                                type="text"
                                name="name"
                                id="form_name"
                                placeholder="Enter full name"
                                required
                            >

                        </div>



                        {{-- EMAIL --}}
                        <div class="form-group">

                            <label for="form_email">
                                Email
                                <span>*</span>
                            </label>

                            <input
                                type="email"
                                name="email"
                                id="form_email"
                                placeholder="name@netasset.id"
                                required
                            >

                        </div>



                        {{-- PASSWORD --}}
                        <div
                            class="form-group"
                            id="userPasswordField"
                        >

                            <label for="form_password">
                                Password
                            </label>

                            <input
                                type="password"
                                name="password"
                                id="form_password"
                                placeholder="Enter password"
                                autocomplete="new-password"
                            >

                        </div>


                    </div>

                </div>



                {{-- =================================================
                    ORGANIZATION
                ================================================== --}}
                <div class="form-section">

                    <div class="form-section-title">
                        ORGANIZATION
                    </div>


                    <div class="form-grid">


                        {{-- DEPARTMENT --}}
                        <div class="form-group">

                            <label for="form_department">
                                Department
                            </label>

                            <input
                                type="text"
                                name="department"
                                id="form_department"
                                placeholder="Network Operations"
                                required
                            >

                        </div>



                        {{-- ROLE --}}
                        <div class="form-group">

                            <label for="form_role">
                                Role
                            </label>

                            <select
                                name="role"
                                id="form_role"
                                required
                            >

                                <option value="">
                                    Select role
                                </option>

                                <option value="Administrator">
                                    Administrator
                                </option>

                                <option value="Asset Manager">
                                    Asset Manager
                                </option>

                                <option value="Network Engineer">
                                    Network Engineer
                                </option>

                                <option value="Technician">
                                    Technician
                                </option>

                                <option value="Viewer">
                                    Viewer
                                </option>

                            </select>

                        </div>



                        {{-- STATUS --}}
                        <div class="form-group">

                            <label for="form_status">
                                Status
                            </label>

                            <select
                                name="status"
                                id="form_status"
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



            {{-- =====================================================
                FORM FOOTER
            ====================================================== --}}
            <div class="user-modal-footer">


                <button
                    type="button"
                    class="secondary-btn"
                    id="cancelUserModal"
                >
                    Cancel
                </button>


                <button
                    type="submit"
                    class="primary-btn"
                    id="userSubmitButton"
                >
                    Add User
                </button>


            </div>


        </form>

    </div>

</dialog>



{{-- =============================================================
    VIEW USER MODAL
============================================================= --}}
<dialog
    id="userViewModal"
    class="user-modal"
>


    <div class="user-modal-container user-view-container">


        {{-- HEADER --}}
        <div class="user-modal-header">

            <div>

                <div class="modal-breadcrumb">
                    Master Data / Users
                </div>

                <h2>
                    User Details
                </h2>

                <p>
                    View NETASSET system user information.
                </p>

            </div>


            <button
                type="button"
                class="modal-close-btn"
                id="closeUserViewModal"
            >
                ×
            </button>

        </div>



        {{-- VIEW CONTENT --}}
        <div class="user-view-body">


            {{-- IDENTITY --}}
            <div class="user-view-identity">


                <div
                    class="user-view-avatar"
                    id="viewUserAvatar"
                >
                    --
                </div>


                <div>

                    <div
                        class="user-view-name"
                        id="viewUserName"
                    >
                        -
                    </div>

                    <div
                        class="user-view-email"
                        id="viewUserEmail"
                    >
                        -
                    </div>

                </div>


            </div>



            {{-- DETAILS --}}
            <div class="user-detail-grid">


                <div class="user-detail-item">

                    <span>
                        Employee ID
                    </span>

                    <strong id="viewUserEmployeeId">
                        -
                    </strong>

                </div>



                <div class="user-detail-item">

                    <span>
                        Department
                    </span>

                    <strong id="viewUserDepartment">
                        -
                    </strong>

                </div>



                <div class="user-detail-item">

                    <span>
                        Role
                    </span>

                    <strong id="viewUserRole">
                        -
                    </strong>

                </div>



                <div class="user-detail-item">

                    <span>
                        Status
                    </span>

                    <strong id="viewUserStatus">
                        -
                    </strong>

                </div>


            </div>


        </div>



        {{-- FOOTER --}}
        <div class="user-modal-footer">

            <button
                type="button"
                class="secondary-btn"
                id="closeUserViewButton"
            >
                Close
            </button>

        </div>


    </div>

</dialog>

{{-- =============================================================
    DELETE USER MODAL
============================================================= --}}
<dialog
    id="userDeleteModal"
    class="user-delete-modal"
>

    <div class="user-delete-container">


        {{-- =====================================================
            HEADER
        ====================================================== --}}
        <div class="user-delete-header">

            <div>

                <div class="modal-breadcrumb">
                    Master Data / Users
                </div>

                <h2>
                    Delete User
                </h2>

                <p>
                    Permanently remove this NETASSET system user.
                </p>

            </div>


            <button
                type="button"
                class="modal-close-btn"
                id="closeUserDeleteModal"
            >
                ×
            </button>

        </div>



        {{-- =====================================================
            BODY
        ====================================================== --}}
        <div class="user-delete-body">


            <div class="user-delete-identity">


                {{-- AVATAR --}}
                <div
                    class="user-delete-avatar"
                    id="deleteUserAvatar"
                >
                    --
                </div>


                {{-- USER INFO --}}
                <div class="user-delete-user-info">

                    <div
                        class="user-delete-name"
                        id="deleteUserName"
                    >
                        -
                    </div>

                    <div
                        class="user-delete-email"
                        id="deleteUserEmail"
                    >
                        -
                    </div>

                </div>

            </div>



            {{-- WARNING --}}
            <div class="user-delete-warning">

                <div class="user-delete-warning-title">
                    Are you sure you want to delete this user?
                </div>

                <div class="user-delete-warning-text">
                    This action cannot be undone. The user account
                    and its associated access will be permanently removed.
                </div>

            </div>


        </div>



        {{-- =====================================================
            FOOTER
        ====================================================== --}}
        <div class="user-delete-footer">


            {{-- CANCEL --}}
            <button
                type="button"
                class="secondary-btn"
                id="cancelUserDelete"
            >
                Cancel
            </button>


            {{-- DELETE FORM --}}
            <form
                id="userDeleteForm"
                method="POST"
                action=""
            >

                @csrf

                @method('DELETE')

                <button
                    type="submit"
                    class="delete-confirm-btn"
                >
                    Delete User
                </button>

            </form>


        </div>


    </div>

</dialog>


@endsection
