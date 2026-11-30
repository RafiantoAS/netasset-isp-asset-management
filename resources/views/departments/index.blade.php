@extends('layouts.app')



@section('title', 'Departments')



@push('styles')

    @vite('resources/css/departments.css')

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

        Departments

    </span>



@endsection





{{-- =========================================================

    TOPBAR TITLE

\========================================================= --}}

@section('topbar_title')



    Departments



@endsection





{{-- =========================================================

    TOPBAR SUBTITLE

\========================================================= --}}

@section('topbar_subtitle')



    Manage organizational departments and their system status in NETASSET.



@endsection





{{-- =========================================================

    TOPBAR ACTION

\========================================================= --}}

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

\========================================================= --}}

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
    DEPARTMENT MODALS — SHARED NETASSET TEMPLATES
========================================================= --}}

{{-- ADD DEPARTMENT --}}
<x-modals.form
    id="departmentModal"
    eyebrow="Master Data / Departments"
    title="Add Department"
    description="Create a new organizational department in NETASSET."
    formId="departmentForm"
    submitText="Add Department"
>
    @csrf

    <div class="department-form-section-title">DEPARTMENT INFORMATION</div>

    <div class="department-form-group">
        <label for="department_code">Department Code <span>*</span></label>
        <input
            type="text"
            id="department_code"
            name="code"
            placeholder="DPT-001"
            autocomplete="off"
            required
        >
    </div>

    <div class="department-form-group">
        <label for="department_name">Department Name <span>*</span></label>
        <input
            type="text"
            id="department_name"
            name="name"
            placeholder="Network Operations"
            required
        >
    </div>

    <div class="department-form-group department-form-group--full">
        <label for="department_description">Description</label>
        <textarea
            id="department_description"
            name="description"
            rows="4"
            placeholder="Describe the department..."
        ></textarea>
    </div>

    <div class="department-form-group">
        <label for="department_status">Status <span>*</span></label>
        <select id="department_status" name="status" required>
            <option value="active">Active</option>
            <option value="inactive">Inactive</option>
        </select>
    </div>
</x-modals.form>

{{-- VIEW DEPARTMENT --}}

{{-- VIEW DEPARTMENT --}}

{{-- VIEW DEPARTMENT --}}
<x-modals.view
    id="viewDepartmentModal"
    eyebrow="MASTER DATA / DEPARTMENTS"
    title="Department Details"
    description="View department information."
>
    

        <div class="department-view-identity">
            <div class="department-view-avatar" id="viewDepartmentIcon">D</div>

            <div class="department-view-identity-copy">
                <h3 id="viewDepartmentName">—</h3>
                <span id="viewDepartmentCode">—</span>
            </div>
        </div>

        <div class="department-detail-section-title">
            DEPARTMENT INFORMATION
        </div>

        <div class="department-detail-item">
            <span>Department Code</span>
            <strong id="viewDepartmentCodeDetail">—</strong>
        </div>

        <div class="department-detail-item">
            <span>Status</span>
            <strong id="viewDepartmentStatus" class="department-view-status">—</strong>
        </div>

        <div class="department-detail-item department-detail-item--full">
            <span>Description</span>
            <strong id="viewDepartmentDescription">—</strong>
        </div>

</x-modals.view>


{{-- EDIT DEPARTMENT --}}
<x-modals.form
    id="editDepartmentModal"
    eyebrow="Master Data / Departments"
    title="Edit Department"
    description="Update department information."
    formId="editDepartmentForm"
    submitText="Save Changes"
>
    @csrf
    @method('PUT')

    <div class="department-form-section-title">DEPARTMENT INFORMATION</div>

    <div class="department-form-group">
        <label for="edit_department_code">Department Code <span>*</span></label>
        <input
            type="text"
            id="edit_department_code"
            name="code"
            placeholder="DPT-001"
            autocomplete="off"
            required
        >
    </div>

    <div class="department-form-group">
        <label for="edit_department_name">Department Name <span>*</span></label>
        <input
            type="text"
            id="edit_department_name"
            name="name"
            placeholder="Network Operations"
            required
        >
    </div>

    <div class="department-form-group department-form-group--full">
        <label for="edit_department_description">Description</label>
        <textarea
            id="edit_department_description"
            name="description"
            rows="4"
            placeholder="Describe the department..."
        ></textarea>
    </div>

    <div class="department-form-group">
        <label for="edit_department_status">Status <span>*</span></label>
        <select id="edit_department_status" name="status" required>
            <option value="active">Active</option>
            <option value="inactive">Inactive</option>
        </select>
    </div>
</x-modals.form>

{{-- DELETE DEPARTMENT --}}
<x-modals.delete
    id="deleteDepartmentModal"
    title="Delete Department"
    description="Permanently remove this NETASSET department."
    target="Department"
    targetLabel="Department to delete"
    confirmText="Delete Department"
    formId="deleteDepartmentForm"
    formAction=""
    formMethod="DELETE"
/>

@endsection
