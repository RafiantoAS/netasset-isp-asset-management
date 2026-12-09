@extends('layouts.app')

@section('title', 'Settings / Master Data')

@section('body_class', 'settings-page')

@push('styles')
    @vite('resources/css/settings-master-data.css')
@endpush

@push('scripts')
    @vite('resources/js/settings-master-data.js')
@endpush

@section('breadcrumb')
    <span>Settings</span>
   
@endsection

@section('shell_class', 'settings-shell')

@section('topbar_title')
    Settings
@endsection

@section('topbar_subtitle')
    Configure NETASSET system preferences, master data, administration and operational rules.
@endsection

@section('topbar_actions')
@endsection

@section('content')


    {{-- =====================================================
         PAGE CONTENT
    ====================================================== --}}
    <main class="page-content"
        data-can-edit-general="{{ auth()->user()?->can('settings.general.edit') ? '1' : '0' }}"
        data-can-edit-master-data="{{ auth()->user()?->can('settings.master-data.edit') ? '1' : '0' }}"
        data-can-edit-integrations="{{ auth()->user()?->can('settings.integrations.edit') ? '1' : '0' }}"
        data-can-view-audit-retention="{{ auth()->user()?->can('settings.audit-retention.view') ? '1' : '0' }}"
        data-can-view-system-health="{{ auth()->user()?->can('settings.system-health.view') ? '1' : '0' }}">

        {{-- =================================================
             PAGE HEADER
        ================================================== --}}



        {{-- =================================================
             SETTINGS LAYOUT
        ================================================== --}}
        <div class="settings-layout">


            {{-- =================================================
                 SETTINGS NAVIGATION
            ================================================== --}}
            <aside class="settings-navigation">

                <div class="settings-nav-title">
                    SETTINGS
                </div>


                <button
                    type="button"
                    class="settings-nav-item active"
                    data-settings-section="general"
                >
                    <span class="settings-nav-icon">◉</span>

                    <span class="settings-nav-copy">
                        <strong>General</strong>
                        <small>System preferences</small>
                    </span>
                </button>


                <button
                    type="button"
                    class="settings-nav-item"
                    data-settings-section="appearance"
                >
                    <span class="settings-nav-icon">◐</span>

                    <span class="settings-nav-copy">
                        <strong>Appearance</strong>
                        <small>Interface preferences</small>
                    </span>
                </button>


                <button
                    type="button"
                    class="settings-nav-item"
                    data-settings-section="notifications"
                >
                    <span class="settings-nav-icon">◇</span>

                    <span class="settings-nav-copy">
                        <strong>Notifications</strong>
                        <small>Alerts and warnings</small>
                    </span>
                </button>


                <button
                    type="button"
                    class="settings-nav-item"
                    data-settings-section="master-data"
                >
                    <span class="settings-nav-icon">▦</span>

                    <span class="settings-nav-copy">
                        <strong>Master Data</strong>
                        <small>Reference data</small>
                    </span>
                </button>


                <button
                    type="button"
                    class="settings-nav-item"
                    data-settings-section="users-roles"
                >
                    <span class="settings-nav-icon">◎</span>

                    <span class="settings-nav-copy">
                        <strong>Users & Roles</strong>
                        <small>Access control</small>
                    </span>
                </button>


                <button
                    type="button"
                    class="settings-nav-item"
                    data-settings-section="asset-configuration"
                >
                    <span class="settings-nav-icon">◇</span>

                    <span class="settings-nav-copy">
                        <strong>Asset Configuration</strong>
                        <small>Asset rules</small>
                    </span>
                </button>


                <button
                    type="button"
                    class="settings-nav-item"
                    data-settings-section="network-configuration"
                >
                    <span class="settings-nav-icon">◎</span>

                    <span class="settings-nav-copy">
                        <strong>Network Configuration</strong>
                        <small>Network rules</small>
                    </span>
                </button>


                <button
                    type="button"
                    class="settings-nav-item"
                    data-settings-section="location-configuration"
                >
                    <span class="settings-nav-icon">◉</span>

                    <span class="settings-nav-copy">
                        <strong>Location Configuration</strong>
                        <small>Location rules</small>
                    </span>
                </button>


                <button
                    type="button"
                    class="settings-nav-item"
                    data-settings-section="integrations"
                >
                    <span class="settings-nav-icon">⌘</span>

                    <span class="settings-nav-copy">
                        <strong>Integrations</strong>
                        <small>External systems</small>
                    </span>
                </button>


                <button
                    type="button"
                    class="settings-nav-item"
                    data-settings-section="audit-logs"
                >
                    <span class="settings-nav-icon">▤</span>

                    <span class="settings-nav-copy">
                        <strong>Audit & Logs</strong>
                        <small>System activity</small>
                    </span>
                </button>


                <button
                    type="button"
                    class="settings-nav-item"
                    data-settings-section="system"
                >
                    <span class="settings-nav-icon">⚙</span>

                    <span class="settings-nav-copy">
                        <strong>System</strong>
                        <small>Application status</small>
                    </span>
                </button>

            </aside>


            {{-- =================================================
                 SETTINGS CONTENT
            ================================================== --}}
            <section class="settings-content">


                {{-- =================================================
                     GENERAL
                ================================================== --}}
                <section
                    class="settings-panel active"
                    data-settings-panel="general"
                >

                    <div class="settings-panel-header">

                        <div class="settings-panel-eyebrow">
                            GENERAL
                        </div>

                        <h2>
                            General Settings
                        </h2>

                        <p>
                            Manage system identity and regional preferences
                            used throughout NETASSET.
                        </p>

                    </div>


                    {{-- SYSTEM INFORMATION --}}
                    <div class="settings-card">

                        <div class="settings-card-header">

                            <h3>
                                System Information
                            </h3>

                            <p>
                                Basic information displayed by the NETASSET application.
                            </p>

                        </div>


                        <div class="settings-form-grid">

                            <div class="form-field">

                                <label for="systemName">
                                    System Name
                                </label>

                                <input
                                    type="text"
                                    id="systemName"
                                    value="NETASSET"
                                >

                            </div>


                            <div class="form-field">

                                <label for="organizationName">
                                    Organization
                                </label>

                                <input
                                    type="text"
                                    id="organizationName"
                                    value="ISP Network"
                                >

                            </div>


                            <div class="form-field form-field-full">

                                <label for="systemDescription">
                                    System Description
                                </label>

                                <textarea
                                    id="systemDescription"
                                >ISP Asset Management System</textarea>

                            </div>


                            <div class="form-field">

                                <label for="environment">
                                    Environment
                                </label>

                                <select id="environment">

                                    <option value="development">
                                        Development
                                    </option>

                                    <option value="staging" selected>
                                        Staging
                                    </option>

                                    <option value="production">
                                        Production
                                    </option>

                                </select>

                            </div>

                        </div>


                        @can('settings.general.edit')
<div class="settings-actions">

                            <button
                                type="button"
                                class="button button-secondary"
                                data-settings-action="reset"
                            >
                                Reset
                            </button>

                            <button
                                type="button"
                                class="button button-primary"
                                data-settings-action="save"
                            >
                                Save Changes
                            </button>

                        </div>
@endcan

                    </div>


                    {{-- REGIONAL SETTINGS --}}
                    <div class="settings-card">

                        <div class="settings-card-header">

                            <h3>
                                Regional Settings
                            </h3>

                            <p>
                                Configure regional formatting used throughout NETASSET.
                            </p>

                        </div>


                        <div class="settings-form-grid">

                            <div class="form-field">

                                <label for="timezone">
                                    Timezone
                                </label>

                                <select id="timezone">

                                    <option value="Asia/Jakarta">
                                        Asia/Jakarta
                                    </option>

                                    <option value="Asia/Makassar">
                                        Asia/Makassar
                                    </option>

                                    <option value="Asia/Jayapura">
                                        Asia/Jayapura
                                    </option>

                                </select>

                            </div>


                            <div class="form-field">

                                <label for="dateFormat">
                                    Date Format
                                </label>

                                <select id="dateFormat">

                                    <option value="DD MMM YYYY">
                                        DD MMM YYYY
                                    </option>

                                    <option value="YYYY-MM-DD">
                                        YYYY-MM-DD
                                    </option>

                                </select>

                            </div>


                            <div class="form-field">

                                <label for="timeFormat">
                                    Time Format
                                </label>

                                <select id="timeFormat">

                                    <option value="24">
                                        24 Hour
                                    </option>

                                    <option value="12">
                                        12 Hour
                                    </option>

                                </select>

                            </div>


                            <div class="form-field">

                                <label for="firstDay">
                                    First Day of Week
                                </label>

                                <select id="firstDay">

                                    <option value="monday">
                                        Monday
                                    </option>

                                    <option value="sunday">
                                        Sunday
                                    </option>

                                </select>

                            </div>

                        </div>

                    </div>

                </section>


                {{-- =================================================
                     APPEARANCE
                ================================================== --}}
                <section
                    class="settings-panel"
                    data-settings-panel="appearance"
                    hidden
                >

                    <div class="settings-panel-header">

                        <div class="settings-panel-eyebrow">
                            APPEARANCE
                        </div>

                        <h2>
                            Appearance
                        </h2>

                        <p>
                            Configure the NETASSET interface presentation.
                        </p>

                    </div>


                    <div class="settings-card">

                        <div class="settings-card-header">

                            <h3>
                                Theme
                            </h3>

                            <p>
                                Choose the interface theme used by the application.
                            </p>

                        </div>


                        <div class="settings-option-list">

                            <label class="settings-radio-option">

                                <input
                                    type="radio"
                                    name="theme"
                                    value="light"
                                    checked
                                >

                                <span>
                                    <strong>Light</strong>
                                    <small>Use the standard light interface.</small>
                                </span>

                            </label>


                            <label class="settings-radio-option">

                                <input
                                    type="radio"
                                    name="theme"
                                    value="dark"
                                >

                                <span>
                                    <strong>Dark</strong>
                                    <small>Use a dark interface theme.</small>
                                </span>

                            </label>

                        </div>

                    </div>


                    <div class="settings-card">

                        <div class="settings-card-header">

                            <h3>
                                Interface Preferences
                            </h3>

                            <p>
                                Configure sidebar and table presentation.
                            </p>

                        </div>


                        <div class="settings-toggle-list">

                            <label class="settings-toggle-row">

                                <span>
                                    <strong>Expanded Sidebar</strong>
                                    <small>Keep the navigation sidebar expanded.</small>
                                </span>

                                <input
                                    type="checkbox"
                                    id="expandedSidebar"
                                    checked
                                >

                            </label>


                            <label class="settings-toggle-row">

                                <span>
                                    <strong>Compact Tables</strong>
                                    <small>Use reduced table row spacing.</small>
                                </span>

                                <input
                                    type="checkbox"
                                    id="compactTables"
                                >

                            </label>

                        </div>


                        <div class="settings-actions">

                            <button
                                type="button"
                                class="button button-secondary"
                                data-settings-action="reset"
                            >
                                Reset
                            </button>

                            <button
                                type="button"
                                class="button button-primary"
                                data-settings-action="save"
                            >
                                Save Changes
                            </button>

                        </div>

                    </div>

                </section>


                {{-- =================================================
                     NOTIFICATIONS
                ================================================== --}}
                <section
                    class="settings-panel"
                    data-settings-panel="notifications"
                    hidden
                >

                    <div class="settings-panel-header">

                        <div class="settings-panel-eyebrow">
                            NOTIFICATIONS
                        </div>

                        <h2>
                            Notifications
                        </h2>

                        <p>
                            Configure operational alerts and expiration warnings.
                        </p>

                    </div>


                    <div class="settings-card">

                        <div class="settings-card-header">

                            <h3>
                                Expiration Warnings
                            </h3>

                            <p>
                                Configure when NETASSET should warn about expiring resources.
                            </p>

                        </div>


                        <div class="settings-form-grid">

                            <div class="form-field">

                                <label for="certificateWarning">
                                    Certificate Warning
                                </label>

                                <select id="certificateWarning">

    <option value="7"
        @selected((string) ($settings['certificateWarning'] ?? '30') === '7')>
        7 days
    </option>

    <option value="30"
        @selected((string) ($settings['certificateWarning'] ?? '30') === '30')>
        30 days
    </option>

    <option value="60"
        @selected((string) ($settings['certificateWarning'] ?? '30') === '60')>
        60 days
    </option>

    <option value="90"
        @selected((string) ($settings['certificateWarning'] ?? '30') === '90')>
        90 days
    </option>

</select>

                            </div>


                            <div class="form-field">

                                <label for="licenseWarning">
                                    License Warning
                                </label>

                                <select id="licenseWarning">

    <option value="7"
        @selected((string) ($settings['licenseWarning'] ?? '30') === '7')>
        7 days
    </option>

    <option value="30"
        @selected((string) ($settings['licenseWarning'] ?? '30') === '30')>
        30 days
    </option>

    <option value="60"
        @selected((string) ($settings['licenseWarning'] ?? '30') === '60')>
        60 days
    </option>

    <option value="90"
        @selected((string) ($settings['licenseWarning'] ?? '30') === '90')>
        90 days
    </option>

</select>

                            </div>

                        </div>


                        <div class="settings-actions">

                            <button
                                type="button"
                                class="button button-primary"
                                data-settings-action="save"
                            >
                                Save Changes
                            </button>

                        </div>

                    </div>

                </section>


                {{-- =================================================
                     MASTER DATA
                ================================================== --}}
                <section
                    class="settings-panel"
                    data-settings-panel="master-data"
                    hidden
                >

                    <div class="settings-panel-header">

                        <div class="settings-panel-eyebrow">
                            MASTER DATA
                        </div>

                        <h2>
                            Master Data
                        </h2>

                        <p>
                            Manage reference data used throughout NETASSET.
                        </p>

                    </div>


                    <div class="settings-section-block">

                        <div class="settings-section-heading">

                            <span class="settings-section-kicker">
                                REFERENCE DATA
                            </span>

                            <h3>
                                Core Master Data
                            </h3>

                        </div>


                        <div class="master-data-grid">


                            <div class="master-data-card">

                                <span class="master-data-card-icon">
                                    AT
                                </span>

                                <div class="master-data-card-body">

                                    <h4>
                                        Asset Types
                                    </h4>

                                    <p>
                                        Manage physical and logical asset classifications.
                                    </p>

                                    <div class="master-data-card-meta">
                                        <span>5 records</span>
                                    </div>

                                </div>

                                <button
                                    type="button"
                                    class="master-data-open"
                                    data-master-data="asset-types"
                                >
                                    @can('settings.master-data.edit')
                                        Manage
                                    @else
                                        View
                                    @endcan
                                </button>

                            </div>


                            <div class="master-data-card">

                                <span class="master-data-card-icon">
                                    AF
                                </span>

                                <div class="master-data-card-body">

                                    <h4>
                                        Asset Type Fields
                                    </h4>

                                    <p>
                                        Configure dynamic fields associated with asset types.
                                    </p>

                                    <div class="master-data-card-meta">
                                        <span>15 records</span>
                                    </div>

                                </div>

                                <button
                                    type="button"
                                    class="master-data-open"
                                    data-master-data="asset-type-fields"
                                >
                                    @can('settings.master-data.edit')
                                        Manage
                                    @else
                                        View
                                    @endcan
                                </button>

                            </div>


                            <div class="master-data-card">

                                <span class="master-data-card-icon">
                                    AS
                                </span>

                                <div class="master-data-card-body">

                                    <h4>
                                        Asset Status
                                    </h4>

                                    <p>
                                        Manage lifecycle values used by asset records.
                                    </p>

                                    <div class="master-data-card-meta">
                                        <span>5 records</span>
                                    </div>

                                </div>

                                <button
                                    type="button"
                                    class="master-data-open"
                                    data-master-data="asset-status"
                                >
                                    @can('settings.master-data.edit')
                                        Manage
                                    @else
                                        View
                                    @endcan
                                </button>

                            </div>


                            <div class="master-data-card">

                                <span class="master-data-card-icon">
                                    OS
                                </span>

                                <div class="master-data-card-body">

                                    <h4>
                                        Operational Status
                                    </h4>

                                    <p>
                                        Manage operational condition values for assets.
                                    </p>

                                    <div class="master-data-card-meta">
                                        <span>5 records</span>
                                    </div>

                                </div>

                                <button
                                    type="button"
                                    class="master-data-open"
                                    data-master-data="operational-status"
                                >
                                    @can('settings.master-data.edit')
                                        Manage
                                    @else
                                        View
                                    @endcan
                                </button>

                            </div>


                            <div class="master-data-card">

                                <span class="master-data-card-icon">
                                    LT
                                </span>

                                <div class="master-data-card-body">

                                    <h4>
                                        Location Types
                                    </h4>

                                    <p>
                                        Manage classifications used by network locations.
                                    </p>

                                    <div class="master-data-card-meta">
                                        <span>6 records</span>
                                    </div>

                                </div>

                                <button
                                    type="button"
                                    class="master-data-open"
                                    data-master-data="location-types"
                                >
                                    @can('settings.master-data.edit')
                                        Manage
                                    @else
                                        View
                                    @endcan
                                </button>

                            </div>


                            <div class="master-data-card">

                                <span class="master-data-card-icon">
                                    RT
                                </span>

                                <div class="master-data-card-body">

                                    <h4>
                                        Relationship Types
                                    </h4>

                                    <p>
                                        Manage asset and topology relationship types.
                                    </p>

                                    <div class="master-data-card-meta">
                                        <span>5 records</span>
                                    </div>

                                </div>

                                <button
                                    type="button"
                                    class="master-data-open"
                                    data-master-data="relationship-types"
                                >
                                    @can('settings.master-data.edit')
                                        Manage
                                    @else
                                        View
                                    @endcan
                                </button>

                            </div>


                            <div class="master-data-card">

                                <span class="master-data-card-icon">
                                    IP
                                </span>

                                <div class="master-data-card-body">

                                    <h4>
                                        IP Types
                                    </h4>

                                    <p>
                                        Manage IP address classifications.
                                    </p>

                                    <div class="master-data-card-meta">
                                        <span>2 records</span>
                                    </div>

                                </div>

                                <button
                                    type="button"
                                    class="master-data-open"
                                    data-master-data="ip-types"
                                >
                                    @can('settings.master-data.edit')
                                        Manage
                                    @else
                                        View
                                    @endcan
                                </button>

                            </div>


                            <div class="master-data-card">

                                <span class="master-data-card-icon">
                                    VL
                                </span>

                                <div class="master-data-card-body">

                                    <h4>
                                        VLAN Types
                                    </h4>

                                    <p>
                                        Manage VLAN classification values.
                                    </p>

                                    <div class="master-data-card-meta">
                                        <span>3 records</span>
                                    </div>

                                </div>

                                <button
                                    type="button"
                                    class="master-data-open"
                                    data-master-data="vlan-types"
                                >
                                    @can('settings.master-data.edit')
                                        Manage
                                    @else
                                        View
                                    @endcan
                                </button>

                            </div>


                            <div class="master-data-card">

                                <span class="master-data-card-icon">
                                    IF
                                </span>

                                <div class="master-data-card-body">

                                    <h4>
                                        Interface Types
                                    </h4>

                                    <p>
                                        Manage network interface classifications.
                                    </p>

                                    <div class="master-data-card-meta">
                                        <span>6 records</span>
                                    </div>

                                </div>

                                <button
                                    type="button"
                                    class="master-data-open"
                                    data-master-data="interface-types"
                                >
                                    @can('settings.master-data.edit')
                                        Manage
                                    @else
                                        View
                                    @endcan
                                </button>

                            </div>

                        </div>

                    </div>

                </section>


                {{-- =================================================
                     USERS & ROLES
                ================================================== --}}
                <section
                    class="settings-panel"
                    data-settings-panel="users-roles"
                    hidden
                >
                    @can('users.view')


                    <div class="settings-panel-header">

                        <div class="settings-panel-eyebrow">
                            ACCESS CONTROL
                        </div>

                        <h2>
                            Users & Roles
                        </h2>

                        <p>
                            Manage application access and authorization rules.
                        </p>

                    </div>


                    <div class="settings-card">

                        <div class="settings-card-header">

                            <h3>
                                Access Control
                            </h3>

                            <p>
                                User accounts, access roles, and authorization permissions
currently registered in NETASSET.
                            </p>

                        </div>
<div class="admin-summary-grid">

    {{-- USERS --}}
    <div class="admin-summary-card">
        <span class="admin-summary-label">
            USERS
        </span>
        <strong>{{ number_format($userCount ?? 0) }}</strong>
        <small>System users</small>
    </div>

    {{-- ROLES --}}
    <div class="admin-summary-card">
        <span class="admin-summary-label">
            ROLES
        </span>
        <strong>{{ number_format($roleCount ?? 0) }}</strong>
        <small>Access roles</small>
    </div>

    {{-- PERMISSIONS --}}
    <div class="admin-summary-card">
        <span class="admin-summary-label">
            PERMISSIONS
        </span>
        <strong>{{ number_format($permissionCount ?? 0) }}</strong>
        <small>Authorization rules</small>
    </div>

</div>
                        


                    </div>

                
                    @else
                        <div class="settings-card"><p class="settings-access-note">Access restricted. Users &amp; Roles is available to Administrators only.</p></div>
                    @endcan
</section>


                {{-- =================================================
                     ASSET CONFIGURATION
                ================================================== --}}
                <section
                    class="settings-panel"
                    data-settings-panel="asset-configuration"
                    hidden
                >

                    <div class="settings-panel-header">

                        <div class="settings-panel-eyebrow">
                            ASSET CONFIGURATION
                        </div>

                        <h2>
                            Asset Configuration
                        </h2>

                        <p>
                            Configure asset-related operational rules.
                        </p>

                    </div>


                    <div class="settings-card">

                        <div class="settings-card-header">

                            <h3>
                                Asset Rules
                            </h3>

                            <p>
                                Configuration for asset lifecycle and validation rules.
                            </p>

                        </div>

                       <div class="settings-toggle-list">

    {{-- REQUIRE UNIQUE ASSET CODE --}}
    <label class="settings-toggle-row">
        <span>
            <strong>Require Unique Asset Code</strong>
            <small>
                Asset codes must remain unique across NETASSET.
            </small>
        </span>

        <input
            type="checkbox"
            id="requireUniqueAssetCode"
            @checked(($settings['requireUniqueAssetCode'] ?? '1') === '1')
        >
    </label>

    {{-- ENABLE ASSET AUDIT --}}
    <label class="settings-toggle-row">
        <span>
            <strong>Enable Asset Audit</strong>
            <small>
                Record changes made to asset records.
            </small>
        </span>

        <input
            type="checkbox"
            id="enableAssetAudit"
            @checked(($settings['enableAssetAudit'] ?? '1') === '1')
        >
    </label>

</div>

@can('settings.asset-configuration.edit')
<div class="settings-actions">
    <button
        type="button"
        class="button button-primary"
        data-settings-action="save"
    >
        Save Changes
    </button>
</div>
@endcan

                    </div>

                </section>


                {{-- =================================================
                     NETWORK CONFIGURATION
                ================================================== --}}
                <section
                    class="settings-panel"
                    data-settings-panel="network-configuration"
                    hidden
                >

                    <div class="settings-panel-header">

                        <div class="settings-panel-eyebrow">
                            NETWORK CONFIGURATION
                        </div>

                        <h2>
                            Network Configuration
                        </h2>

                        <p>
                            Configure network resource validation rules.
                        </p>

                    </div>


                    <div class="settings-card">

                        <div class="settings-card-header">

                            <h3>
                                VLAN Range
                            </h3>

                            <p>
                                Define the valid VLAN allocation range.
                            </p>

                        </div>


                        <div class="settings-form-grid">

                            <div class="form-field">

                                <label for="vlanMinimum">
                                    Minimum VLAN
                                </label>

                              <input
    type="number"
    id="vlanMinimum"
    value="{{ $settings['minimumVlan'] ?? '1' }}"
    min="1"
    max="4094"
>

                            </div>


                            <div class="form-field">

                                <label for="vlanMaximum">
                                    Maximum VLAN
                                </label>

                              <input
    type="number"
    id="vlanMaximum"
    value="{{ $settings['maximumVlan'] ?? '4094' }}"
    min="1"
    max="4094"
>

                            </div>

                        </div>


                        @can('settings.network-configuration.edit')
<div class="settings-actions">

                            <button
                                type="button"
                                class="button button-primary"
                                data-settings-action="save"
                            >
                                Save Changes
                            </button>

                        </div>
@endcan

                    </div>

                </section>


                {{-- =================================================
                     LOCATION CONFIGURATION
                ================================================== --}}
                <section
                    class="settings-panel"
                    data-settings-panel="location-configuration"
                    hidden
                >

                    <div class="settings-panel-header">

                        <div class="settings-panel-eyebrow">
                            LOCATION CONFIGURATION
                        </div>

                        <h2>
                            Location Configuration
                        </h2>

                        <p>
                            Configure network location behavior and rules.
                        </p>

                    </div>


                    
<div class="settings-card">

    <div class="settings-card-header">

        <h3>
            Location Rules
        </h3>

        <p>
            Configure location hierarchy and required location information.
        </p>

    </div>

    <div class="settings-toggle-list">

        {{-- ALLOW HIERARCHICAL LOCATIONS --}}
        <label class="settings-toggle-row">
            <span>
                <strong>Allow Hierarchical Locations</strong>
                <small>
                    Allow locations to be organized using parent and child relationships.
                </small>
            </span>

            <input
                type="checkbox"
                id="allowHierarchicalLocations"
                @checked(($settings['allowHierarchicalLocations'] ?? '1') === '1')
            >
        </label>

        {{-- REQUIRE LOCATION CODE --}}
        <label class="settings-toggle-row">
            <span>
                <strong>Require Location Code</strong>
                <small>
                    Require every location to have a unique location code.
                </small>
            </span>

            <input
                type="checkbox"
                id="requireLocationCode"
                @checked(($settings['requireLocationCode'] ?? '1') === '1')
            >
        </label>

        {{-- REQUIRE LOCATION ADDRESS --}}
        <label class="settings-toggle-row">
            <span>
                <strong>Require Location Address</strong>
                <small>
                    Require an address when creating or updating a location.
                </small>
            </span>

            <input
                type="checkbox"
                id="requireLocationAddress"
                @checked(($settings['requireLocationAddress'] ?? '0') === '1')
            >
        </label>

    </div>

    @can('settings.location-configuration.edit')
<div class="settings-actions">
        <button
            type="button"
            class="button button-primary"
            data-settings-action="save"
        >
            Save Changes
        </button>
    </div>
@endcan

</div>


                </section>


                {{-- =================================================
                     INTEGRATIONS
                ================================================== --}}
                <section
                    class="settings-panel"
                    data-settings-panel="integrations"
                    hidden
                >

                    <div class="settings-panel-header">

                        <div class="settings-panel-eyebrow">
                            INTEGRATIONS
                        </div>

                        <h2>
                            Integrations
                        </h2>

                        <p>
                            Manage connections with external systems.
                        </p>

                    </div>


                    @unless(auth()->user()?->can('settings.integrations.edit'))
                        <p class="settings-access-note">Read-only access. Integration settings can be viewed but not modified.</p>
                    @endunless

                    <div class="integration-grid">

                        <div class="integration-card">

                            <div class="integration-card-header">

                               
<span class="integration-icon" aria-hidden="true">
    <svg viewBox="0 0 24 24" fill="none">
        <path d="M10 13.5a4 4 0 0 0 5.7 0l3-3a4 4 0 0 0-5.7-5.7l-1.7 1.7"
              stroke="currentColor" stroke-width="1.8"
              stroke-linecap="round" stroke-linejoin="round"/>
        <path d="M14 10.5a4 4 0 0 0-5.7 0l-3 3a4 4 0 0 0 5.7 5.7l1.7-1.7"
              stroke="currentColor" stroke-width="1.8"
              stroke-linecap="round" stroke-linejoin="round"/>
    </svg>
</span>


                                <span class="integration-status">
                                    Not Connected
                                </span>

                            </div>

                            <h3>
                                REST API
                            </h3>

                            <p>
                                External API integration for NETASSET resources.
                            </p>

                            <div class="integration-meta">
                                API endpoint
                            </div>

                          <button
    type="button"
    class="button button-secondary"
    data-integration-config="rest-api"
>
    Configure
</button>

                        </div>


                        <div class="integration-card">

                            <div class="integration-card-header">

                                
<span class="integration-icon" aria-hidden="true">
    <svg viewBox="0 0 24 24" fill="none">
        <rect x="3.5" y="4" width="17" height="6" rx="1.5"
              stroke="currentColor" stroke-width="1.8"/>
        <rect x="3.5" y="14" width="17" height="6" rx="1.5"
              stroke="currentColor" stroke-width="1.8"/>
        <path d="M7 7h.01M7 17h.01M11 7h5M11 17h5"
              stroke="currentColor" stroke-width="2"
              stroke-linecap="round"/>
    </svg>
</span>


                                <span class="integration-status">
                                    Not Connected
                                </span>

                            </div>

                            <h3>
                                LDAP
                            </h3>

                            <p>
                                Directory-based authentication integration.
                            </p>

                            <div class="integration-meta">
                                Directory service
                            </div>

                            <button
    type="button"
    class="button button-secondary"
    data-integration-config="ldap"
>
    Configure
</button>

                        </div>


                        <div class="integration-card">

                            <div class="integration-card-header">

                              
<span class="integration-icon" aria-hidden="true">
    <svg viewBox="0 0 24 24" fill="none">
        <circle cx="18" cy="5" r="3"
                stroke="currentColor" stroke-width="1.8"/>
        <circle cx="6" cy="12" r="3"
                stroke="currentColor" stroke-width="1.8"/>
        <circle cx="18" cy="19" r="3"
                stroke="currentColor" stroke-width="1.8"/>
        <path d="m8.7 10.5 6.6-4M8.7 13.5l6.6 4"
              stroke="currentColor" stroke-width="1.8"
              stroke-linecap="round"/>
    </svg>
</span>


                                <span class="integration-status">
                                    Not Connected
                                </span>

                            </div>

                            <h3>
                                External System
                            </h3>

                            <p>
                                Connect NETASSET with external infrastructure systems.
                            </p>

                            <div class="integration-meta">
                                External service
                            </div>

                            <button
    type="button"
    class="button button-secondary"
    data-integration-config="external-system"
>
    Configure
</button>

                        </div>

                    </div>

                </section>


                {{-- =================================================
                     AUDIT & LOGS
                ================================================== --}}
                <section
                    class="settings-panel"
                    data-settings-panel="audit-logs"
                    hidden
                >
                    @can('settings.audit-retention.view')


                    <div class="settings-panel-header">

                        <div class="settings-panel-eyebrow">
                            SYSTEM ACTIVITY
                        </div>

                        <h2>
                            Audit & Logs
                        </h2>

                        <p>
                            Configure audit history and system activity retention.
                        </p>

                    </div>


                    <div class="settings-card">

                        <div class="settings-card-header">

                            <h3>
                                Audit Retention
                            </h3>

                            <p>
                                Define how long audit records should be retained.
                            </p>

                        </div>


                        <div class="settings-form-grid">

                            <div class="form-field">

                                <label for="auditRetention">
                                    Retention Period
                                </label>

                                <select id="auditRetention">

                                    <option value="30">
                                        30 days
                                    </option>

                                    <option value="90">
                                        90 days
                                    </option>

                                    <option value="365" selected>
                                        365 days
                                    </option>

                                    <option value="730">
                                        730 days
                                    </option>

                                </select>

                            </div>

                        </div>


                        <div class="settings-actions">

                            <button
                                type="button"
                                class="button button-primary"
                                data-settings-action="save"
                            >
                                Save Changes
                            </button>

                        </div>

                    </div>

                
                    @else
                        <div class="settings-card"><p class="settings-access-note">Access restricted. Audit Retention is available to Administrators only.</p></div>
                    @endcan
</section>


                {{-- =================================================
                     SYSTEM
                ================================================== --}}
                
{{-- =================================================
     SYSTEM
================================================== --}}
<section
    class="settings-panel"
    data-settings-panel="system"
    hidden
>

    {{-- PAGE HEADER --}}
    <div class="settings-panel-header">

        <div class="settings-panel-eyebrow">
            APPLICATION STATUS
        </div>

        <h2>
            System
        </h2>

        <p>
            Review NETASSET application status and system information.
        </p>

    </div>


    {{-- SYSTEM INFORMATION --}}
    <div class="settings-card">

        <div class="settings-card-header">

            <h3>
                System Information
            </h3>

            <p>
                Current NETASSET application environment.
            </p>

        </div>


        <div class="system-info-grid">

            {{-- APPLICATION --}}
            <div class="system-info-card">

                <span>APPLICATION</span>

                <strong id="systemApplicationName">
                    NETASSET
                </strong>

                <small id="systemApplicationDescription">
                    ISP Asset Management
                </small>

            </div>


            {{-- ENVIRONMENT --}}
            <div class="system-info-card">

                <span>ENVIRONMENT</span>

                <strong id="systemEnvironment">
                    Loading...
                </strong>

                <small id="systemFramework">
                    Checking application framework
                </small>

            </div>


            {{-- DATABASE --}}
            <div class="system-info-card">

                <span>DATABASE</span>

                <strong id="systemDatabase">
                    Loading...
                </strong>

                <small id="systemDatabaseStatus">
                    Checking database connection
                </small>

            </div>


            {{-- APPLICATION STATUS --}}
            <div class="system-info-card">

                <span>STATUS</span>

                <strong id="systemApplicationStatus">
                    Checking...
                </strong>

                <small>
                    Application status
                </small>

            </div>

        </div>

    </div>


    {{-- SYSTEM HEALTH --}}
    @can('settings.system-health.view')
<div class="settings-card">

        <div class="settings-card-header">

            <h3>
                System Health
            </h3>

            <p>
                Current application health status.
            </p>

        </div>

        
<div class="system-health-row">

    <div class="system-health-status">

        <span
            class="system-health-dot"
            id="systemHealthDot"
        ></span>

        <span>

            <strong id="systemHealthTitle">
                Checking System...
            </strong>

            <small id="systemHealthMessage">
                Running system health checks.
            </small>

        </span>

    </div>

    <span
        class="system-health-badge"
        id="systemHealthBadge"
    >
        CHECKING
    </span>

</div>

<div
    class="system-health-checks"
    id="systemHealthChecks"
>
    <div class="system-health-check">
        <span>Waiting for health checks...</span>
    </div>
</div>

    </div>

    


    {{-- DANGER ZONE --}}
    @else
    <div class="settings-card"><p class="settings-access-note">Access restricted. You do not have permission to view System Health.</p></div>
@endcan

@can('settings.edit')
<div class="settings-card danger-zone">

        <div class="settings-card-header">

            <h3>
                Danger Zone
            </h3>

            <p>
                Destructive prototype configuration actions.
            </p>

        </div>


        <div class="danger-zone-row">

            <div>

                <strong>
                    Reset All Configuration
                </strong>

                <small>
                    Restore all prototype settings and master data
                    to their default values.
                </small>

            </div>


            <button
                type="button"
                class="button button-danger"
                data-settings-action="reset-all"
            >
                Reset All
            </button>

        </div>

    </div>


@endcan
</section>


    {{-- =====================================================
         REFRESH BUTTON
    ====================================================== --}}



    {{-- =====================================================
         TOAST
    ====================================================== --}}
    <div
        id="settingsToast"
        class="settings-toast"
        hidden
    ></div>


    {{-- =====================================================
         MASTER DATA DIALOG
    ====================================================== --}}
    <dialog
        id="masterDataDialog"
        class="master-data-dialog"
    >

        <div class="master-data-dialog-header">

            <div>

                <h2 id="masterDataDialogTitle">
                    Master Data
                </h2>

                <p id="masterDataDialogDescription">
                    Manage reference data.
                </p>

            </div>


            <button
                type="button"
                id="closeMasterDataDialog"
                class="dialog-close"
                aria-label="Close"
            >
                ×
            </button>

        </div>


        <div
            id="masterDataDialogBody"
            class="master-data-dialog-body"
        ></div>


        <div class="master-data-dialog-footer">

            <button
                type="button"
                id="cancelMasterDataDialog"
                class="button button-secondary"
            >
                Close
            </button>

            @can('settings.master-data.edit')
                <button type="button" id="saveMasterData" class="button button-primary">Save</button>
            @endcan

        </div>

    </dialog>

    {{-- =====================================================
     INTEGRATION CONFIGURATION DIALOG
====================================================== --}}
<dialog
    id="integrationDialog"
    class="master-data-dialog"
>
    <div class="master-data-dialog-header">
        <div>
            <h2 id="integrationDialogTitle">
                Integration Configuration
            </h2>

            <p id="integrationDialogDescription">
                Configure external system connection.
            </p>
        </div>

        <button
            type="button"
            id="closeIntegrationDialog"
            class="dialog-close"
            aria-label="Close"
        >
            ×
        </button>
    </div>

    <form id="integrationForm">
        <div
            id="integrationDialogBody"
            class="master-data-dialog-body"
        ></div>

        <div class="master-data-dialog-footer">
            <button
                type="button"
                id="cancelIntegrationDialog"
                class="button button-secondary"
            >
                Cancel
            </button>

            @can('settings.integrations.edit')
                <button type="submit" id="saveIntegration" class="button button-primary">Save Configuration</button>
            @endcan
        </div>
    </form>
</dialog>
@endsection