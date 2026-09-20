@extends('layouts.app')

@section('title', 'Settings / Master Data · NETASSET')

@section('body_class', 'master-data-page')

@section('shell_class', 'netasset-shell')

@section('breadcrumb')
    Settings / Master Data
@endsection

@push('styles')
    @vite('resources/css/settings-master-data.css')
@endpush

@section('content')

<main class="content master-data-content">

    {{-- =========================================================
         PAGE HEADER
    ========================================================== --}}

    <section class="master-data-page-header">

        <div class="master-data-heading">

            <div class="master-data-breadcrumb">
                Settings / Master Data
            </div>

            <h1>
                Settings / Master Data
            </h1>

            <p>
                Manage reference and lookup data used throughout NETASSET.
            </p>

        </div>

        <div class="master-data-header-actions">

            <button
                type="button"
                class="master-data-refresh-btn"
                id="refreshMasterData"
                title="Refresh"
                aria-label="Refresh"
            >
                ↻
            </button>

        </div>

    </section>


    {{-- =========================================================
         SUMMARY
    ========================================================== --}}

    <section class="master-data-summary">

        <div class="master-data-stat">

            <span class="master-data-stat-label">
                DATA GROUPS
            </span>

            <strong
                class="master-data-stat-value"
                id="groupCount"
            >
                4
            </strong>

            <span class="master-data-stat-description">
                Reference categories
            </span>

        </div>


        <div class="master-data-stat">

            <span class="master-data-stat-label">
                CONFIGURATIONS
            </span>

            <strong
                class="master-data-stat-value"
                id="configurationCount"
            >
                9
            </strong>

            <span class="master-data-stat-description">
                Configurable references
            </span>

        </div>


        <div class="master-data-stat">

            <span class="master-data-stat-label">
                ACTIVE
            </span>

            <strong
                class="master-data-stat-value"
                id="activeCount"
            >
                9
            </strong>

            <span class="master-data-stat-description">
                Active configurations
            </span>

        </div>


        <div class="master-data-stat">

            <span class="master-data-stat-label">
                SYSTEM
            </span>

            <strong class="master-data-stat-value">
                READY
            </strong>

            <span class="master-data-stat-description">
                Configuration registry
            </span>

        </div>

    </section>


    {{-- =========================================================
         MAIN MASTER DATA PANEL
    ========================================================== --}}

    <section class="master-data-panel">

        {{-- TOOLBAR --}}

        <div class="master-data-toolbar">

            <div class="master-data-search">

                <span
                    class="master-data-search-icon"
                    aria-hidden="true"
                >
                    ⌕
                </span>

                <input
                    type="search"
                    id="masterDataSearch"
                    placeholder="Search master data..."
                    autocomplete="off"
                >

            </div>

            <form method="GET"
      action="{{ route('lifecycle.index') }}"
      class="lifecycle-filter-form">

    <div class="search-wrapper">
        <span class="search-icon">⌕</span>

        <input
            type="text"
            name="search"
            value="{{ request('search') }}"
            placeholder="Search status..."
            autocomplete="off"
        >
    </div>


    <div class="filter-group">

        <div class="filter-field">
            <label for="group">Group</label>

            <select name="group" id="group">
                <option value="all"
                    {{ request('group', 'all') === 'all' ? 'selected' : '' }}>
                    All Groups
                </option>

                <option value="lifecycle"
                    {{ request('group') === 'lifecycle' ? 'selected' : '' }}>
                    Lifecycle
                </option>

                <option value="operational"
                    {{ request('group') === 'operational' ? 'selected' : '' }}>
                    Operational
                </option>
            </select>
        </div>


        <div class="filter-field">
            <label for="active">Status</label>

            <select name="active" id="active">
                <option value="all"
                    {{ request('active', 'all') === 'all' ? 'selected' : '' }}>
                    All Status
                </option>

                <option value="active"
                    {{ request('active') === 'active' ? 'selected' : '' }}>
                    Active
                </option>

                <option value="inactive"
                    {{ request('active') === 'inactive' ? 'selected' : '' }}>
                    Inactive
                </option>
            </select>
        </div>

    </div>

</form>


            <div class="master-data-filter">

                <label for="masterDataCategory">
                    Category
                </label>

                <select id="masterDataCategory">

                    <option value="all">
                        All Categories
                    </option>

                    <option value="asset">
                        Asset Configuration
                    </option>

                    <option value="network">
                        Network Reference
                    </option>

                    <option value="system">
                        System Reference
                    </option>

                </select>

            </div>

        </div>


        {{-- =====================================================
             ASSET CONFIGURATION
        ====================================================== --}}

        <div
            class="master-data-section"
            data-category="asset"
        >

            <div class="master-data-section-heading">

                <div>

                    <span class="master-data-section-kicker">
                        ASSET CONFIGURATION
                    </span>

                    <h2>
                        Asset Reference Data
                    </h2>

                    <p>
                        Configure asset classifications and dynamic fields.
                    </p>

                </div>

            </div>


            <div class="master-data-grid">

                {{-- ASSET TYPES --}}

                <article
                    class="master-data-card"
                    data-name="asset types"
                    data-category="asset"
                >

                    <div class="master-data-card-top">

                        <div class="master-data-card-icon asset">
                            ◈
                        </div>

                        <span class="master-data-card-status">
                            Active
                        </span>

                    </div>

                    <div class="master-data-card-body">

                        <h3>
                            Asset Types
                        </h3>

                        <p>
                            Configure classifications such as Router,
                            Switch, Server, OLT and Equipment.
                        </p>

                        <div class="master-data-card-meta">

                            <span>
                                5 configured
                            </span>

                            <span class="technical-value">
                                asset_types
                            </span>

                        </div>

                    </div>

                    <button
                        type="button"
                        class="master-data-manage"
                        data-master-data="asset-types"
                    >
                        Manage
                        <span>→</span>
                    </button>

                </article>


                {{-- ASSET TYPE FIELDS --}}

                <article
                    class="master-data-card"
                    data-name="asset type fields"
                    data-category="asset"
                >

                    <div class="master-data-card-top">

                        <div class="master-data-card-icon asset">
                            ▦
                        </div>

                        <span class="master-data-card-status">
                            Active
                        </span>

                    </div>

                    <div class="master-data-card-body">

                        <h3>
                            Asset Type Fields
                        </h3>

                        <p>
                            Configure dynamic fields available for
                            individual asset types.
                        </p>

                        <div class="master-data-card-meta">

                            <span>
                                24 configured
                            </span>

                            <span class="technical-value">
                                asset_type_fields
                            </span>

                        </div>

                    </div>

                    <button
                        type="button"
                        class="master-data-manage"
                        data-master-data="asset-type-fields"
                    >
                        Manage
                        <span>→</span>
                    </button>

                </article>

            </div>

        </div>


        {{-- =====================================================
             NETWORK REFERENCE
        ====================================================== --}}

        <div
            class="master-data-section"
            data-category="network"
        >

            <div class="master-data-section-heading">

                <div>

                    <span class="master-data-section-kicker">
                        NETWORK REFERENCE
                    </span>

                    <h2>
                        Network Lookup Values
                    </h2>

                    <p>
                        Configure reference values used by network resources.
                    </p>

                </div>

            </div>


            <div class="master-data-grid">

                {{-- IP TYPES --}}

                <article
                    class="master-data-card"
                    data-name="ip types"
                    data-category="network"
                >

                    <div class="master-data-card-top">

                        <div class="master-data-card-icon network">
                            #
                        </div>

                        <span class="master-data-card-status">
                            Active
                        </span>

                    </div>

                    <div class="master-data-card-body">

                        <h3>
                            IP Types
                        </h3>

                        <p>
                            Configure IP address classifications used
                            throughout the network inventory.
                        </p>

                        <div class="master-data-card-meta">

                            <span>
                                2 configured
                            </span>

                            <span class="technical-value">
                                ip_allocation_types
                            </span>

                        </div>

                    </div>

                    <button
                        type="button"
                        class="master-data-manage"
                        data-master-data="ip-types"
                    >
                        Manage
                        <span>→</span>
                    </button>

                </article>


                {{-- VLAN TYPES --}}

                <article
                    class="master-data-card"
                    data-name="vlan types"
                    data-category="network"
                >

                    <div class="master-data-card-top">

                        <div class="master-data-card-icon network">
                            ≋
                        </div>

                        <span class="master-data-card-status">
                            Active
                        </span>

                    </div>

                    <div class="master-data-card-body">

                        <h3>
                            VLAN Types
                        </h3>

                        <p>
                            Configure VLAN classification values used
                            by network resources.
                        </p>

                        <div class="master-data-card-meta">

                            <span>
                                3 configured
                            </span>

                            <span class="technical-value">
                                vlan_types
                            </span>

                        </div>

                    </div>

                    <button
                        type="button"
                        class="master-data-manage"
                        data-master-data="vlan-types"
                    >
                        Manage
                        <span>→</span>
                    </button>

                </article>


                {{-- INTERFACE TYPES --}}

                <article
                    class="master-data-card"
                    data-name="interface types"
                    data-category="network"
                >

                    <div class="master-data-card-top">

                        <div class="master-data-card-icon network">
                            ⇄
                        </div>

                        <span class="master-data-card-status">
                            Active
                        </span>

                    </div>

                    <div class="master-data-card-body">

                        <h3>
                            Interface Types
                        </h3>

                        <p>
                            Configure network interface classifications
                            used by infrastructure assets.
                        </p>

                        <div class="master-data-card-meta">

                            <span>
                                6 configured
                            </span>

                            <span class="technical-value">
                                interface_types
                            </span>

                        </div>

                    </div>

                    <button
                        type="button"
                        class="master-data-manage"
                        data-master-data="interface-types"
                    >
                        Manage
                        <span>→</span>
                    </button>

                </article>


                {{-- RELATIONSHIP TYPES --}}

                <article
                    class="master-data-card"
                    data-name="relationship types"
                    data-category="network"
                >

                    <div class="master-data-card-top">

                        <div class="master-data-card-icon network">
                            ⛓
                        </div>

                        <span class="master-data-card-status">
                            Active
                        </span>

                    </div>

                    <div class="master-data-card-body">

                        <h3>
                            Relationship Types
                        </h3>

                        <p>
                            Configure relationships used by topology
                            and asset dependencies.
                        </p>

                        <div class="master-data-card-meta">

                            <span>
                                5 configured
                            </span>

                            <span class="technical-value">
                                relationship_types
                            </span>

                        </div>

                    </div>

                    <button
                        type="button"
                        class="master-data-manage"
                        data-master-data="relationship-types"
                    >
                        Manage
                        <span>→</span>
                    </button>

                </article>

            </div>

        </div>


        {{-- =====================================================
             SYSTEM REFERENCE
        ====================================================== --}}

        <div
            class="master-data-section"
            data-category="system"
        >

            <div class="master-data-section-heading">

                <div>

                    <span class="master-data-section-kicker">
                        SYSTEM REFERENCE
                    </span>

                    <h2>
                        System Lookup Values
                    </h2>

                    <p>
                        Configure common reference values shared by NETASSET.
                    </p>

                </div>

            </div>


            <div class="master-data-grid">

                {{-- LOCATION TYPES --}}

                <article
                    class="master-data-card"
                    data-name="location types"
                    data-category="system"
                >

                    <div class="master-data-card-top">

                        <div class="master-data-card-icon system">
                            ⌖
                        </div>

                        <span class="master-data-card-status">
                            Active
                        </span>

                    </div>

                    <div class="master-data-card-body">

                        <h3>
                            Location Types
                        </h3>

                        <p>
                            Configure classifications for buildings,
                            floors, rooms and other locations.
                        </p>

                        <div class="master-data-card-meta">

                            <span>
                                6 configured
                            </span>

                            <span class="technical-value">
                                location_types
                            </span>

                        </div>

                    </div>

                    <button
                        type="button"
                        class="master-data-manage"
                        data-master-data="location-types"
                    >
                        Manage
                        <span>→</span>
                    </button>

                </article>


                {{-- PURPOSES --}}

                <article
                    class="master-data-card"
                    data-name="purposes"
                    data-category="system"
                >

                    <div class="master-data-card-top">

                        <div class="master-data-card-icon system">
                            ◎
                        </div>

                        <span class="master-data-card-status">
                            Active
                        </span>

                    </div>

                    <div class="master-data-card-body">

                        <h3>
                            Purposes
                        </h3>

                        <p>
                            Configure purpose classifications used
                            by network resources and assignments.
                        </p>

                        <div class="master-data-card-meta">

                            <span>
                                4 configured
                            </span>

                            <span class="technical-value">
                                purposes
                            </span>

                        </div>

                    </div>

                    <button
                        type="button"
                        class="master-data-manage"
                        data-master-data="purposes"
                    >
                        Manage
                        <span>→</span>
                    </button>

                </article>


                {{-- DEPARTMENTS --}}

                <article
                    class="master-data-card"
                    data-name="departments"
                    data-category="system"
                >

                    <div class="master-data-card-top">

                        <div class="master-data-card-icon system">
                            ◉
                        </div>

                        <span class="master-data-card-status">
                            Linked
                        </span>

                    </div>

                    <div class="master-data-card-body">

                        <h3>
                            Departments
                        </h3>

                        <p>
                            Organizational reference data used for
                            users and asset ownership.
                        </p>

                        <div class="master-data-card-meta">

                            <span>
                                Managed separately
                            </span>

                            <span class="technical-value">
                                departments
                            </span>

                        </div>

                    </div>

                    <a
                        href="{{ route('departments.index') }}"
                        class="master-data-manage"
                    >
                        Open
                        <span>→</span>
                    </a>

                </article>


                {{-- PROVIDERS --}}

                <article
                    class="master-data-card"
                    data-name="providers vendors"
                    data-category="system"
                >

                    <div class="master-data-card-top">

                        <div class="master-data-card-icon system">
                            ◇
                        </div>

                        <span class="master-data-card-status">
                            Linked
                        </span>

                    </div>

                    <div class="master-data-card-body">

                        <h3>
                            Providers / Vendors
                        </h3>

                        <p>
                            Provider and vendor reference data used
                            by infrastructure records.
                        </p>

                        <div class="master-data-card-meta">

                            <span>
                                Managed separately
                            </span>

                            <span class="technical-value">
                                providers
                            </span>

                        </div>

                    </div>

                    <a
                        href="{{ route('providers.index') }}"
                        class="master-data-manage"
                    >
                        Open
                        <span>→</span>
                    </a>

                </article>

            </div>

        </div>


        {{-- NO RESULTS --}}

        <div
            class="master-data-no-results"
            id="masterDataNoResults"
            hidden
        >

            <div class="master-data-no-results-icon">
                ⌕
            </div>

            <h3>
                No master data found
            </h3>

            <p>
                Try another search term or category.
            </p>

        </div>

    </section>

</main>


{{-- =========================================================
     MASTER DATA MODAL
========================================================== --}}

<dialog
    id="masterDataDialog"
    class="master-data-dialog"
>

    <div class="master-data-dialog-inner">

        <header class="master-data-dialog-header">

            <div>

                <span
                    class="master-data-dialog-eyebrow"
                    id="masterDataDialogEyebrow"
                >
                    MASTER DATA
                </span>

                <h2 id="masterDataDialogTitle">
                    Asset Types
                </h2>

                <p id="masterDataDialogDescription">
                    Manage configuration values.
                </p>

            </div>


            <button
                type="button"
                class="master-data-dialog-close"
                id="closeMasterDataDialog"
                aria-label="Close"
            >
                ×
            </button>

        </header>


        <div
            class="master-data-dialog-body"
            id="masterDataDialogBody"
        >

            <div class="master-data-dialog-placeholder">

                <div class="master-data-dialog-placeholder-icon">
                    ◈
                </div>

                <h3>
                    Configuration Manager
                </h3>

                <p>
                    This master data manager is ready for backend
                    integration.
                </p>

            </div>

        </div>


        <footer class="master-data-dialog-footer">

            <button
                type="button"
                class="master-data-dialog-secondary"
                id="cancelMasterDataDialog"
            >
                Close
            </button>

            <button
                type="button"
                class="master-data-dialog-primary"
                id="saveMasterData"
            >
                Save Changes
            </button>

        </footer>

    </div>

</dialog>

@endsection


@push('scripts')

    @vite('resources/js/settings-master-data.js')

@endpush
