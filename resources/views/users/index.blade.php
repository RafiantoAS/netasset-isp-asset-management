@extends('layouts.app')



@section('title', 'Users')



@push('styles')
    @vite('resources/css/users.css')

    <style>
        /* Keep the Users detail modal visually aligned with Customer Details. */
        #userViewModal .netasset-view-modal__detail-grid {
            display: block;
            padding: 0;
        }

        #userViewModal .user-view-identity {
            display: flex;
            align-items: center;
            gap: 18px;
            margin: 0 24px 24px;
            padding: 0 0 22px;
            border-bottom: 1px solid #d4e0ed;
        }

        #userViewModal .user-view-avatar {
            display: flex;
            flex: 0 0 62px;
            width: 62px;
            height: 62px;
            align-items: center;
            justify-content: center;
            border: 1px solid #a7e4e2;
            border-radius: 13px;
            background: #e9f9f8;
            color: #08a9a7;
            font-size: 20px;
            font-weight: 700;
        }

        #userViewModal .user-view-name {
            color: #173f68;
            font-size: 22px;
            font-weight: 700;
            line-height: 1.35;
            overflow-wrap: anywhere;
        }

        #userViewModal .user-view-email {
            margin-top: 3px;
            color: #6684a8;
            font-size: 14px;
            line-height: 1.5;
            overflow-wrap: anywhere;
        }

        #userViewModal .user-detail-section {
            margin: 0 24px 24px;
            padding: 0 0 24px;
            border-bottom: 1px solid #d4e0ed;
        }

        #userViewModal .user-detail-section:last-child {
            margin-bottom: 0;
            padding-bottom: 8px;
            border-bottom: 0;
        }

        #userViewModal .user-section-title {
            margin: 0 0 18px;
            color: #173f68;
            font-size: 14px;
            font-weight: 700;
            line-height: 1.4;
            letter-spacing: .045em;
            text-transform: uppercase;
        }

        #userViewModal .user-detail-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            column-gap: 28px;
            row-gap: 20px;
        }

        #userViewModal .user-detail-item {
            display: flex;
            min-width: 0;
            flex-direction: column;
            gap: 6px;
            padding: 0;
            border: 0;
            border-radius: 0;
            background: transparent;
            box-shadow: none;
        }

        #userViewModal .user-detail-item span {
            color: #6684a8;
            font-size: 13px;
            font-weight: 500;
            line-height: 1.4;
        }

        #userViewModal .user-detail-item strong {
            min-width: 0;
            color: #173f68;
            font-size: 14px;
            font-weight: 650;
            line-height: 1.5;
            overflow-wrap: anywhere;
        }

        #userViewModal #viewUserStatus {
            align-self: flex-start;
            display: inline-flex;
            align-items: center;
            padding: 8px 16px;
            border: 1px solid #8be5e2;
            border-radius: 999px;
            background: #eafaf9;
            color: #009e9c;
            font-size: 12px;
            font-weight: 700;
            line-height: 1.2;
            text-transform: uppercase;
        }

        @media (max-width: 640px) {
            #userViewModal .user-view-identity,
            #userViewModal .user-detail-section {
                margin-right: 16px;
                margin-left: 16px;
            }

            #userViewModal .user-detail-grid {
                grid-template-columns: minmax(0, 1fr);
                row-gap: 18px;
            }
        }
    </style>
@endpush



{{-- =========================================================

    BREADCRUMB

\========================================================= --}}

@section('breadcrumb')



    <span>

       Business Management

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

\========================================================= --}}

@section('topbar_title')



    Users



@endsection





{{-- =========================================================

    TOPBAR SUBTITLE

\========================================================= --}}

@section('topbar_subtitle')



    Manage system users, employee access, roles, and account status in NETASSET.



@endsection





{{-- =========================================================

    TOPBAR ACTION

\========================================================= --}}

@section('topbar_actions')



    @role('Administrator')
<button

        type="button"

        class="topbar-action-primary"

        id="addUserButton"

    >

        + Add User

    </button>
    @endrole



@endsection





{{-- =========================================================

    CONTENT

\========================================================= --}}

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





                                        @role('Administrator')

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





                                    @endrole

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


@role('Administrator')

{{-- =============================================================
    ADD / EDIT USER MODAL — shared form template
============================================================= --}}
<x-modals.form
    id="userFormModal"
    eyebrow="MASTER DATA / USERS"
    title="Add User"
    description="Create a new NETASSET system user."
    formId="userForm"
    submitText="Add User"
>
    @csrf
    <div id="userMethod"></div>

    <div class="form-section">
        <div class="form-section-title">ACCOUNT INFORMATION</div>
        <div class="form-grid">
            <div class="form-group">
                <label for="form_employee_id">Employee ID</label>
                <input type="text" name="employee_id" id="form_employee_id"
                       placeholder="EMP-0011" autocomplete="off" required>
            </div>

            <div class="form-group">
                <label for="form_name">Full Name <span>*</span></label>
                <input type="text" name="name" id="form_name"
                       placeholder="Enter full name" required>
            </div>

            <div class="form-group">
                <label for="form_email">Email <span>*</span></label>
                <input type="email" name="email" id="form_email"
                       placeholder="name@netasset.id" required>
            </div>

            <div class="form-group" id="userPasswordField">
                <label for="form_password">Password</label>
                <input type="password" name="password" id="form_password"
                       placeholder="Enter password" autocomplete="new-password">
            </div>
        </div>
    </div>

    <div class="form-section">
        <div class="form-section-title">ORGANIZATION</div>
        <div class="form-grid">
            <div class="form-group">
                <label for="form_department">Department</label>
                <input type="text" name="department" id="form_department"
                       placeholder="Network Operations" required>
            </div>

            <div class="form-group">
                <label for="form_role">Role</label>
                <select name="role" id="form_role" required>
                    <option value="">Select role</option>
                    <option value="Administrator">Administrator</option>
                    <option value="Asset Manager">Asset Manager</option>
                    <option value="Network Engineer">Network Engineer</option>
                    <option value="Technician">Technician</option>
                    <option value="Viewer">Viewer</option>
                </select>
            </div>

            <div class="form-group">
                <label for="form_status">Status</label>
                <select name="status" id="form_status" required>
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>
            </div>
        </div>
    </div>
</x-modals.form>

{{-- =============================================================
    VIEW USER MODAL — shared view template
============================================================= --}}
<x-modals.view
    id="userViewModal"
    eyebrow="MASTER DATA / USERS"
    title="User Details"
    description="View NETASSET system user information."
>
    <div class="user-view-identity">
        <div class="user-view-avatar" id="viewUserAvatar">--</div>
        <div>
            <div class="user-view-name" id="viewUserName">-</div>
            <div class="user-view-email" id="viewUserEmail">-</div>
        </div>
    </div>

    <section class="user-detail-section">
        <div class="user-section-title">USER INFORMATION</div>
        <div class="user-detail-grid">
            <div class="user-detail-item">
                <span>Employee ID</span>
                <strong id="viewUserEmployeeId">-</strong>
            </div>
            <div class="user-detail-item">
                <span>Department</span>
                <strong id="viewUserDepartment">-</strong>
            </div>
            <div class="user-detail-item">
                <span>Role</span>
                <strong id="viewUserRole">-</strong>
            </div>
            <div class="user-detail-item">
                <span>Status</span>
                <strong id="viewUserStatus">-</strong>
            </div>
        </div>
    </section>
</x-modals.view>

{{-- =============================================================
    DELETE USER MODAL — shared delete template
============================================================= --}}
<x-modals.delete
    id="userDeleteModal"
    title="Delete User"
    description="Permanently remove this NETASSET system user."
    target="selected-user"
    targetLabel="Selected user"
    confirmText="Delete User"
    formId="userDeleteForm"
    formAction=""
    formMethod="DELETE"
/>

@endrole

@endsection
