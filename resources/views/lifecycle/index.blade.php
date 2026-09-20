@extends('layouts.app')

@section('title', 'Lifecycle / Status')

@section('body_class', 'lifecycle-page')

@section('shell_class', 'netasset-shell')

@push('styles')
    @vite('resources/css/lifecycle.css')
@endpush

@section('breadcrumb')
    <span>Lifecycle / Status</span>
@endsection

@section('topbar_title')
    Lifecycle / Status
@endsection

@section('topbar_subtitle')
    Manage lifecycle and operational statuses used across NETASSET.
@endsection

@section('topbar_actions')
    <button
        type="button"
        class="topbar-action-secondary"
        id="refreshStatuses"
        aria-label="Refresh statuses"
        title="Refresh"
    >
        ↻ Reset View
    </button>

    <button
        type="button"
        class="topbar-action-primary"
        id="openAddStatus"
    >
        + Add Status
    </button>
@endsection

@push('styles')
    @vite('resources/css/lifecycle.css')
@endpush


@section('content')

    <main class="content lifecycle-content">

        <section class="lifecycle-panel">
        
       

            


          {{-- =====================================================
     TOOLBAR
====================================================== --}}

<form
    method="GET"
    action="{{ route('lifecycle.index') }}"
    class="lifecycle-toolbar"
>

    <div class="lifecycle-search">

        <span
            class="lifecycle-search-icon"
            aria-hidden="true"
        >
            ⌕
        </span>

        <input
            type="search"
            id="statusSearch"
            name="search"
            value="{{ request('search') }}"
            placeholder="Search status..."
            autocomplete="off"
        >

    </div>


    <div class="lifecycle-filters">

        <div class="lifecycle-filter-group">

            <label for="groupFilter">
                Group
            </label>

            <select
                id="groupFilter"
                name="group"
            >

                <option
                    value="all"
                    {{ request('group', 'all') === 'all' ? 'selected' : '' }}
                >
                    All Groups
                </option>

                <option
                    value="lifecycle"
                    {{ request('group') === 'lifecycle' ? 'selected' : '' }}
                >
                    Lifecycle
                </option>

                <option
                    value="operational"
                    {{ request('group') === 'operational' ? 'selected' : '' }}
                >
                    Operational
                </option>

            </select>

        </div>


        <div class="lifecycle-filter-group">

            <label for="activeFilter">
                Status
            </label>

            <select
                id="activeFilter"
                name="active"
            >

                <option
                    value="all"
                    {{ request('active', 'all') === 'all' ? 'selected' : '' }}
                >
                    All Status
                </option>

                <option
                    value="active"
                    {{ request('active') === 'active' ? 'selected' : '' }}
                >
                    Active
                </option>

                <option
                    value="inactive"
                    {{ request('active') === 'inactive' ? 'selected' : '' }}
                >
                    Inactive
                </option>

            </select>

        </div>

    </div>

</form>


            {{-- =====================================================
                 STATISTICS
            ====================================================== --}}

            <div class="lifecycle-stats">

    {{-- TOTAL --}}
    <a href="{{ route('lifecycle.index') }}"
       class="lifecycle-stat-card {{ !request('group') && !request('active') ? 'is-selected' : '' }}">

        <div class="stat-label">
            TOTAL STATUS
        </div>

        <div class="stat-value">
            {{ $totalStatus }}
        </div>

        <div class="stat-description">
            All configured statuses
        </div>

    </a>


    {{-- LIFECYCLE --}}
    <a href="{{ route('lifecycle.index', ['group' => 'lifecycle']) }}"
       class="lifecycle-stat-card {{ request('group') === 'lifecycle' ? 'is-selected' : '' }}">

        <div class="stat-label">
            LIFECYCLE
        </div>

        <div class="stat-value">
            {{ $lifecycleStatus }}
        </div>

        <div class="stat-description">
            Lifecycle statuses
        </div>

    </a>


    {{-- OPERATIONAL --}}
    <a href="{{ route('lifecycle.index', ['group' => 'operational']) }}"
       class="lifecycle-stat-card {{ request('group') === 'operational' ? 'is-selected' : '' }}">

        <div class="stat-label">
            OPERATIONAL
        </div>

        <div class="stat-value">
            {{ $operationalStatus }}
        </div>

        <div class="stat-description">
            Operational statuses
        </div>

    </a>


    {{-- ACTIVE --}}
    <a href="{{ route('lifecycle.index', ['active' => 'active']) }}"
       class="lifecycle-stat-card {{ request('active') === 'active' ? 'is-selected' : '' }}">

        <div class="stat-label">
            ACTIVE
        </div>

        <div class="stat-value">
            {{ $activeStatus }}
        </div>

        <div class="stat-description">
            Currently available
        </div>

    </a>

</div>


            {{-- =====================================================
                 TABLE HEADING
            ====================================================== --}}

            <div class="lifecycle-table-heading">

                <div>

                    <h2>
                        Status Registry
                    </h2>

                    <p>
                        Reference statuses configured for NETASSET.
                    </p>

                </div>


             <span
    class="lifecycle-result-count"
    id="statusResultCount"
>
    {{ $statuses->count() }} statuses
</span>

            </div>


            {{-- =====================================================
                 TABLE
            ====================================================== --}}

            <div class="lifecycle-table-wrapper">

                <table class="lifecycle-table">

                    <thead>

                        <tr>

                            <th class="status-column">
                                Status
                            </th>

                            <th class="group-column">
                                Group
                            </th>

                            <th class="color-column">
                                Color
                            </th>

                            <th class="sort-column">
                                Sort Order
                            </th>

                            <th class="active-column">
                                Active
                            </th>

                            <th class="updated-column">
                                Updated
                            </th>

                            <th class="actions-column">
                                Actions
                            </th>

                        </tr>

                    </thead>


                    <tbody id="statusTableBody">

    @forelse ($statuses as $status)

        <tr>

            {{-- STATUS --}}
            <td class="status-column">

                <div class="lifecycle-status-name">

                    <span
                        class="status-dot"
                        style="background-color: {{ $status->color }}"
                    ></span>

                    <strong>
                        {{ $status->name }}
                    </strong>

                </div>

            </td>


            {{-- GROUP --}}
            <td class="group-column">

                {{ ucfirst($status->group) }}

            </td>


            {{-- COLOR --}}
            <td class="color-column">

                <div class="lifecycle-color-value">

                    <span
                        class="color-swatch"
                        style="background-color: {{ $status->color }}"
                    ></span>

                    <span>
                        {{ $status->color }}
                    </span>

                </div>

            </td>


            {{-- SORT ORDER --}}
            <td class="sort-column">

                {{ $status->sort_order }}

            </td>


            {{-- ACTIVE --}}
            <td class="active-column">

                @if ($status->is_active)

                    <span class="lifecycle-active-badge">
                        <span>•</span>
                        Active
                    </span>

                @else

                    <span class="lifecycle-inactive-badge">
                        Inactive
                    </span>

                @endif

            </td>


            {{-- UPDATED --}}
            <td class="updated-column">

                {{ $status->updated_at->format('d M Y') }}

            </td>


            {{-- ACTIONS --}}
            <td class="actions-column">

                <div class="lifecycle-actions">

                    <button
                        type="button"
                        class="lifecycle-action-btn"
                        onclick="openEditStatus(
                            {{ $status->id }},
                            @js($status->name),
                            @js($status->group),
                            @js($status->color),
                            {{ $status->sort_order }},
                            {{ $status->is_active ? 'true' : 'false' }}
                        )"
                    >
                        Edit
                    </button>


                    <button
    type="button"
    class="lifecycle-action-btn lifecycle-delete-btn"
    data-status-action="delete"
    data-status-id="{{ $status->id }}"
    data-status-name="{{ $status->name }}"
    data-status-url="{{ route('lifecycle.destroy', $status) }}"
>
    Delete
</button>

                </div>

            </td>

        </tr>

    @empty

        <tr>

            <td colspan="7">

                <div class="lifecycle-empty-state">

                    <div class="lifecycle-empty-icon">
                        ◌
                    </div>

                    <h3>
                        No statuses found
                    </h3>

                    <p>
                        No status matches the current search or filter.
                    </p>

                </div>

            </td>

        </tr>

    @endforelse

</tbody>

                </table>

            </div>


            {{-- =====================================================
                 FOOTER
            ====================================================== --}}

            <footer class="lifecycle-table-footer">

                <span>

                    Showing

                   <strong id="showingStatusCount">
    {{ $statuses->count() }}
</strong>

                    statuses

                </span>

            </footer>

        </section>

    </main>


    {{-- =========================================================
         ADD STATUS MODAL
    ========================================================== --}}

    <dialog
        id="addStatusModal"
        class="lifecycle-modal"
    >

        <div class="lifecycle-modal-inner">

            <header class="lifecycle-modal-header">

                <div>

                    <div class="lifecycle-modal-eyebrow">
                        REFERENCE / LOOKUP DATA
                    </div>

                    <h2>
                        Add Status
                    </h2>

                    <p>
                        Create a lifecycle or operational status.
                    </p>

                </div>


                <button
                    type="button"
                    class="lifecycle-modal-close"
                    id="closeAddStatus"
                    aria-label="Close"
                >
                    ×
                </button>

            </header>


            <form
    id="addStatusForm"
    method="POST"
    action="{{ route('lifecycle.store') }}"
>
    @csrf

                <div class="lifecycle-form-grid">

                    <div class="lifecycle-form-group full">

                        <label for="addStatusName">
                            Status Name
                            <span>*</span>
                        </label>

                        <input
    type="text"
    id="addStatusName"
    name="name"
    required
>

                    </div>


                    <div class="lifecycle-form-group">

                        <label for="addStatusGroup">
                            Status Group
                            <span>*</span>
                        </label>

                       <select
    id="addStatusGroup"
    name="group"
    required
>

                            <option value="">
                                Select group
                            </option>

                            <option value="lifecycle">
                                Lifecycle
                            </option>

                            <option value="operational">
                                Operational
                            </option>

                        </select>

                    </div>


                    <div class="lifecycle-form-group">

                        <label for="addStatusSortOrder">
                            Sort Order
                        </label>

                        <input
    type="number"
    id="addStatusSortOrder"
    name="sort_order"
    min="1"
    value="1"
    required
>

                    </div>


                    <div class="lifecycle-form-group">

                        <label for="addStatusColor">
                            Color
                        </label>

                        <input
    type="color"
    id="addStatusColor"
    name="color"
    value="#14B8A6"
    required
>

                    </div>


                    <div class="lifecycle-form-group">

                        <label>
                            Status
                        </label>

                        <label class="lifecycle-toggle">

                          <input
    type="checkbox"
    id="addStatusActive"
    name="is_active"
    value="1"
    checked
>

                            <span></span>

                            Active

                        </label>

                    </div>

                </div>


                <footer class="lifecycle-modal-footer">

                    <button
                        type="button"
                        class="lifecycle-modal-secondary"
                        id="cancelAddStatus"
                    >
                        Cancel
                    </button>


                    <button
                        type="submit"
                        class="lifecycle-modal-primary"
                    >
                        Save Status
                    </button>

                </footer>

            </form>

        </div>

    </dialog>


    {{-- =========================================================
         EDIT STATUS MODAL
    ========================================================== --}}

    <dialog
        id="editStatusModal"
        class="lifecycle-modal"
    >

        <div class="lifecycle-modal-inner">

            <header class="lifecycle-modal-header">

                <div>

                    <div class="lifecycle-modal-eyebrow">
                        REFERENCE / LOOKUP DATA
                    </div>

                    <h2>
                        Edit Status
                    </h2>

                    <p>
                        Update the selected status configuration.
                    </p>

                </div>


                <button
                    type="button"
                    class="lifecycle-modal-close"
                    id="closeEditStatus"
                    aria-label="Close"
                >
                    ×
                </button>

            </header>


          <form
    id="editStatusForm"
    method="POST"
>
    @csrf
    @method('PUT')

                <input
                    type="hidden"
                    id="editStatusId"
                >


                <div class="lifecycle-form-grid">

                    <div class="lifecycle-form-group full">

                        <label for="editStatusCode">
                            Status ID
                        </label>

                        <input
                            type="text"
                            id="editStatusCode"
                            readonly
                            class="technical-field"
                        >

                    </div>


                    <div class="lifecycle-form-group full">

                        <label for="editStatusName">
                            Status Name
                            <span>*</span>
                        </label>

                        <input
    type="text"
    id="editStatusName"
    name="name"
    required
>

                    </div>


                    <div class="lifecycle-form-group">

                        <label for="editStatusGroup">
                            Status Group
                        </label>

                        <select
    id="editStatusGroup"
    name="group"
    required
>

                            <option value="lifecycle">
                                Lifecycle
                            </option>

                            <option value="operational">
                                Operational
                            </option>

                        </select>

                    </div>


                    <div class="lifecycle-form-group">

                        <label for="editStatusSortOrder">
                            Sort Order
                        </label>

                        <input
    type="number"
    id="editStatusSortOrder"
    name="sort_order"
    min="1"
    required
>

                    </div>


                    <div class="lifecycle-form-group">

                        <label for="editStatusColor">
                            Color
                        </label>

                        <input
    type="color"
    id="editStatusColor"
    name="color"
    required
>

                    </div>


                    <div class="lifecycle-form-group">

                        <label>
                            Status
                        </label>

                        <label class="lifecycle-toggle">

                            <input
    type="checkbox"
    id="editStatusActive"
    name="is_active"
    value="1"
>

                            <span></span>

                            Active

                        </label>

                    </div>

                </div>


                <footer class="lifecycle-modal-footer">

                    <button
                        type="button"
                        class="lifecycle-modal-secondary"
                        id="cancelEditStatus"
                    >
                        Cancel
                    </button>


                    <button
                        type="submit"
                        class="lifecycle-modal-primary"
                    >
                        Save Changes
                    </button>

                </footer>

            </form>

        </div>

    </dialog>


{{-- =========================================================
     DELETE STATUS MODAL
========================================================== --}}

<dialog
    id="deleteStatusModal"
    class="lifecycle-modal lifecycle-delete-modal"
>

    <div class="lifecycle-modal-inner lifecycle-delete-modal-inner">

        {{-- HEADER --}}
        <header class="lifecycle-modal-header">

            <div>

                <div class="lifecycle-modal-eyebrow">
                    REFERENCE / LOOKUP DATA
                </div>

                <h2>
                    Delete Status
                </h2>

                <p>
                    Permanently remove this NETASSET status.
                </p>

            </div>


            <button
                type="button"
                class="lifecycle-modal-close"
                id="closeDeleteStatus"
                aria-label="Close"
            >
                ×
            </button>

        </header>


        {{-- BODY --}}
        <div class="lifecycle-delete-body">

            {{-- STATUS INFORMATION CARD --}}
            <div class="lifecycle-delete-object-card">

                <div class="lifecycle-delete-object-icon">
                    S
                </div>

                <div class="lifecycle-delete-object-info">

                    <strong id="deleteStatusName">
                        Processing
                    </strong>

                    <span>
                        STATUS
                    </span>

                </div>

            </div>


            {{-- WARNING --}}
            <div class="lifecycle-delete-warning">

                <strong>
                    Are you sure you want to delete this status?
                </strong>

                <p>
                    This action cannot be undone. The status and its
                    associated configuration will be permanently removed.
                </p>

            </div>

        </div>


        {{-- DELETE FORM --}}
        <form
            id="deleteStatusForm"
            method="POST"
        >

            @csrf
            @method('DELETE')


            {{-- FOOTER --}}
            <footer class="lifecycle-modal-footer">

                <button
                    type="button"
                    class="lifecycle-modal-secondary"
                    id="cancelDeleteStatus"
                >
                    Cancel
                </button>


                <button
                    type="submit"
                    class="lifecycle-delete-confirm-btn"
                >
                    Delete Status
                </button>

            </footer>

        </form>

    </div>

</dialog>

@endsection


@push('scripts')
    @vite('resources/js/lifecycle.js')
@endpush
