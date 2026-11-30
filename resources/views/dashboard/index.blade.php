@extends('layouts.app')

@section('title', 'Dashboard')

@push('styles')
    @vite('resources/css/dashboard.css')
@endpush


{{-- =========================================================
    DASHBOARD TOPBAR
========================================================= --}}

@section('topbar_title')
    Dashboard
@endsection

@section('topbar_subtitle')
    {{ $systemDescription ?? 'ISP Asset Management System' }}
@endsection


{{-- =========================================================
    DASHBOARD TOPBAR DATE
========================================================= --}}

@section('topbar_actions')

    <div class="dashboard-topbar-date">

        <div class="dashboard-topbar-date-content">

            <span>
                Environment:
                {{ ucfirst($environment ?? 'development') }}
            </span>

        </div>

        <div class="dashboard-topbar-date-icon">
            ◷
        </div>

        <div class="dashboard-topbar-date-content">

            <strong>
                {{ $dashboardDate ?? now()->format('l, d M Y') }}
            </strong>

            <span>
                Last updated: {{ $dashboardTime ?? now()->format('H:i') }}
            </span>

        </div>

    </div>

@endsection

@section('content')

<div class="dashboard-page">


    {{-- =====================================================
        DASHBOARD HEADER
    ====================================================== --}}

    



    {{-- =====================================================
        KPI CARDS
    ====================================================== --}}

    <section class="dashboard-kpis">


        {{-- TOTAL ASSETS --}}

        <div class="dashboard-kpi-card kpi-total">

            <div class="kpi-icon">
                ◇
            </div>

            <div class="kpi-content">

                <span class="kpi-label">
                    Total Assets
                </span>

                <div class="kpi-value-row">

                    <strong>
                        {{ number_format($totalAssets ?? 0) }}
                    </strong>

                    @if(isset($assetGrowth))
                        <span class="kpi-trend positive">
                            ↗ {{ $assetGrowth }}%
                        </span>
                    @endif

                </div>

                <small>
                    All registered assets
                </small>

            </div>

        </div>


        {{-- ACTIVE --}}

        <div class="dashboard-kpi-card kpi-active">

            <div class="kpi-icon">
                ▶
            </div>

            <div class="kpi-content">

                <span class="kpi-label">
                    Active Assets
                </span>

                <div class="kpi-value-row">

                    <strong>
                        {{ number_format($activeAssets ?? 0) }}
                    </strong>

                    @if(isset($activeGrowth))
                        <span class="kpi-trend positive">
                            ↗ {{ $activeGrowth }}%
                        </span>
                    @endif

                </div>

                <small>
                    Currently in operation
                </small>

            </div>

        </div>


        {{-- MAINTENANCE --}}

        <div class="dashboard-kpi-card kpi-maintenance">

            <div class="kpi-icon">
                ⚒
            </div>

            <div class="kpi-content">

                <span class="kpi-label">
                    Under Maintenance
                </span>

                <div class="kpi-value-row">

                    <strong>
                        {{ number_format($maintenanceAssets ?? 0) }}
                    </strong>

                    @if(isset($maintenanceGrowth))
                        <span class="kpi-trend negative">
                            ↗ {{ $maintenanceGrowth }}%
                        </span>
                    @endif

                </div>

                <small>
                    Assets in maintenance
                </small>

            </div>

        </div>


        {{-- RETIRED --}}

        <div class="dashboard-kpi-card kpi-retired">

            <div class="kpi-icon">
                ⏻
            </div>

            <div class="kpi-content">

                <span class="kpi-label">
                    Retired Assets
                </span>

                <div class="kpi-value-row">

                    <strong>
                        {{ number_format($retiredAssets ?? 0) }}
                    </strong>

                    @if(isset($retiredGrowth))
                        <span class="kpi-trend negative">
                            ↘ {{ $retiredGrowth }}%
                        </span>
                    @endif

                </div>

                <small>
                    Decommissioned assets
                </small>

            </div>

        </div>

    </section>



    {{-- =====================================================
        CHART ROW
    ====================================================== --}}

    <section class="dashboard-chart-grid">


        {{-- =================================================
            ASSET DISTRIBUTION
        ================================================== --}}

        <div class="dashboard-card asset-distribution-card">

            <div class="dashboard-card-header">

                <div>

                    <h2>
                        Asset Distribution
                    </h2>

                    <span>
                        Total assets by type
                    </span>

                </div>

                <button
                    type="button"
                    class="dashboard-select"
                >
                    By Type
                    <span>⌄</span>
                </button>

            </div>


            <div class="distribution-content">

                <div
                    class="dashboard-donut asset-donut"
                    style="
                        --router: {{ $routerPercentage ?? 0 }}%;
                        --switch: {{ $switchPercentage ?? 0 }}%;
                        --server: {{ $serverPercentage ?? 0 }}%;
                        --olt: {{ $oltPercentage ?? 0 }}%;
                        --equipment: {{ $equipmentPercentage ?? 0 }}%;
                        --rack: {{ $rackPercentage ?? 0 }}%;
                    "
                >

                    <div class="donut-center">

                        <strong>
                            {{ number_format($totalAssets ?? 0) }}
                        </strong>

                        <span>
                            Assets
                        </span>

                    </div>

                </div>


                <div class="chart-legend">

                    @foreach(($assetDistribution ?? []) as $item)

                        <div class="legend-row">

                            <div class="legend-name">

                                <span
                                    class="legend-dot {{ strtolower($item['type'] ?? '') }}"
                                ></span>

                                <span>
                                    {{ $item['type'] ?? '-' }}
                                </span>

                            </div>

                            <strong>
                                {{ number_format($item['count'] ?? 0) }}
                            </strong>

                            <small>
                                {{ number_format($item['percentage'] ?? 0, 1) }}%
                            </small>

                        </div>

                    @endforeach

                </div>

            </div>

        </div>



        {{-- =================================================
            ASSET LIFECYCLE
        ================================================== --}}

        <div class="dashboard-card lifecycle-card">

            <div class="dashboard-card-header">

                <div>

                    <h2>
                        Asset Lifecycle
                    </h2>

                    <span>
                        Assets by status
                    </span>

                </div>

                <button
                    type="button"
                    class="dashboard-select"
                >
                    By Status
                    <span>⌄</span>
                </button>

            </div>


            <div class="distribution-content">

                <div
                    class="dashboard-donut lifecycle-donut"
                    style="
                        --active: {{ $activePercentage ?? 0 }}%;
                        --maintenance: {{ $maintenancePercentage ?? 0 }}%;
                        --retired: {{ $retiredPercentage ?? 0 }}%;
                    "
                >

                    <div class="donut-center">

                        <strong>
                            {{ number_format($totalAssets ?? 0) }}
                        </strong>

                        <span>
                            Assets
                        </span>

                    </div>

                </div>


                <div class="chart-legend">

                    @foreach(($assetLifecycle ?? []) as $item)

                        <div class="legend-row">

                            <div class="legend-name">

                                <span
                                    class="legend-dot {{ strtolower($item['status'] ?? '') }}"
                                ></span>

                                <span>
                                    {{ $item['status'] ?? '-' }}
                                </span>

                            </div>

                            <strong>
                                {{ number_format($item['count'] ?? 0) }}
                            </strong>

                            <small>
                                {{ number_format($item['percentage'] ?? 0, 1) }}%
                            </small>

                        </div>

                    @endforeach

                </div>

            </div>

        </div>



        {{-- =================================================
            SYSTEM HEALTH
        ================================================== --}}

        <div class="dashboard-card system-health-card">

            <div class="dashboard-card-header">

                <div>

                    <h2>
                        System Health
                    </h2>

                    <span>
                        Overall system status
                    </span>

                </div>

                <span class="health-indicator"></span>

            </div>


            <div class="health-list">

                @foreach(($systemHealth ?? []) as $health)

                    <div class="health-row">

                        <div class="health-name">

                            <span class="health-dot">
                                ✓
                            </span>

                            <span>
                                {{ $health['name'] ?? '-' }}
                            </span>

                        </div>

                        <span class="health-status">
                            {{ $health['status'] ?? 'Healthy' }}
                        </span>

                    </div>

                @endforeach

            </div>

        </div>

    </section>



    {{-- =====================================================
        RESOURCE SUMMARY
    ====================================================== --}}

    <section class="resource-grid">


        {{-- PHYSICAL ASSETS --}}

        <div class="dashboard-card resource-card">

            <div class="resource-header">

                <div class="resource-title">

                    <div class="resource-icon physical">
                        ◈
                    </div>

                    <div>

                        <h2>
                            Physical Assets
                        </h2>

                        <span>
                            Total {{ number_format($totalAssets ?? 0) }} assets
                        </span>

                    </div>

                </div>

                <a
                    href="{{ route('routers.index') }}"
                    class="view-all"
                >
                    View All →
                </a>

            </div>


            <div class="resource-items">

                @foreach(($physicalResources ?? []) as $resource)

                    <a
                        href="{{ $resource['url'] ?? '#' }}"
                        class="resource-item"
                    >

                        <span class="resource-item-icon">
                            {{ $resource['icon'] ?? '◈' }}
                        </span>

                        <span class="resource-item-name">
                            {{ $resource['name'] ?? '-' }}
                        </span>

                        <strong>
                            {{ number_format($resource['count'] ?? 0) }}
                        </strong>

                    </a>

                @endforeach

            </div>

        </div>



        {{-- NETWORK RESOURCES --}}

        <div class="dashboard-card resource-card">

            <div class="resource-header">

                <div class="resource-title">

                    <div class="resource-icon network">
                        ◉
                    </div>

                    <div>

                        <h2>
                            Network Resources
                        </h2>

                        <span>
                            Total {{ number_format($totalNetworkResources ?? 0) }} resources
                        </span>

                    </div>

                </div>

                <a
                    href="{{ route('ip-addresses.index') }}"
                    class="view-all"
                >
                    View All →
                </a>

            </div>


            <div class="resource-items">

                @foreach(($networkResources ?? []) as $resource)

                    <a
                        href="{{ $resource['url'] ?? '#' }}"
                        class="resource-item"
                    >

                        <span class="resource-item-icon">
                            {{ $resource['icon'] ?? '◉' }}
                        </span>

                        <span class="resource-item-name">
                            {{ $resource['name'] ?? '-' }}
                        </span>

                        <strong>
                            {{ number_format($resource['count'] ?? 0) }}
                        </strong>

                    </a>

                @endforeach

            </div>

        </div>



        {{-- VIRTUAL RESOURCES --}}

        <div class="dashboard-card resource-card">

            <div class="resource-header">

                <div class="resource-title">

                    <div class="resource-icon virtual">
                        ◇
                    </div>

                    <div>

                        <h2>
                            Virtual Resources
                        </h2>

                        <span>
                            Total {{ number_format($totalVirtualResources ?? 0) }} resources
                        </span>

                    </div>

                </div>

                <a
                    href="{{ route('vms.index') }}"
                    class="view-all"
                >
                    View All →
                </a>

            </div>


            <div class="resource-items">

                @foreach(($virtualResources ?? []) as $resource)

                    <a
                        href="{{ $resource['url'] ?? '#' }}"
                        class="resource-item"
                    >

                        <span class="resource-item-icon">
                            {{ $resource['icon'] ?? '◇' }}
                        </span>

                        <span class="resource-item-name">
                            {{ $resource['name'] ?? '-' }}
                        </span>

                        <strong>
                            {{ number_format($resource['count'] ?? 0) }}
                        </strong>

                    </a>

                @endforeach

            </div>

        </div>

    </section>



    {{-- =====================================================
        OPERATIONAL ROW
    ====================================================== --}}

    <section class="dashboard-three-grid">


        {{-- =================================================
            IP POOL UTILIZATION
        ================================================== --}}

        <div class="dashboard-card">

            <div class="dashboard-card-header">

                <div>

                    <h2>
                        IP Pool Utilization
                    </h2>

                    <span>
                        Top IP pools by usage
                    </span>

                </div>

                <a
                    href="{{ route('ip-pools.index') }}"
                    class="view-all"
                >
                    View All →
                </a>

            </div>


            <div class="utilization-list">

                @foreach(($ipPoolUtilization ?? []) as $pool)

                    <div class="utilization-row">

                        <div class="utilization-label">

                            <span>
                                {{ $pool['name'] ?? '-' }}
                            </span>

                            <strong>
                                {{ $pool['percentage'] ?? 0 }}%
                            </strong>

                        </div>

                        <div class="progress-track">

                            <div
                                class="progress-fill {{ $pool['level'] ?? 'normal' }}"
                                style="width: {{ $pool['percentage'] ?? 0 }}%"
                            ></div>

                        </div>

                    </div>

                @endforeach

            </div>

        </div>



        {{-- =================================================
            OPERATIONAL ATTENTION
        ================================================== --}}

        <div class="dashboard-card">

            <div class="dashboard-card-header">

                <div>

                    <h2>
                        Operational Attention
                    </h2>

                    <span>
                        Items that need attention
                    </span>

                </div>

                <a
                    href="{{ route('reports.index') }}"
                    class="view-all"
                >
                    View All →
                </a>

            </div>


            <div class="attention-list">

                @foreach(($operationalAttention ?? []) as $item)

                    <div class="attention-row">

                        <span class="attention-icon">
                            {{ $item['icon'] ?? '!' }}
                        </span>

                        <span class="attention-label">
                            {{ $item['label'] ?? '-' }}
                        </span>

                        <strong>
                            {{ number_format($item['count'] ?? 0) }}
                        </strong>

                    </div>

                @endforeach

            </div>

        </div>



        {{-- =================================================
            LOCATION OVERVIEW
        ================================================== --}}

        <div class="dashboard-card">

            <div class="dashboard-card-header">

                <div>

                    <h2>
                        Location Overview
                    </h2>

                    <span>
                        Assets by location
                    </span>

                </div>

                <a
                    href="{{ route('locations.index') }}"
                    class="view-all"
                >
                    View All →
                </a>

            </div>


            <div class="location-list">

                @foreach(($locationOverview ?? []) as $location)

                    <div class="location-row">

                        <div class="location-label">

                            <span>
                                {{ $location['name'] ?? '-' }}
                            </span>

                            <strong>
                                {{ number_format($location['count'] ?? 0) }}
                            </strong>

                        </div>

                        <div class="location-progress">

                            <div
                                style="width: {{ $location['percentage'] ?? 0 }}%"
                            ></div>

                        </div>

                        <small>
                            {{ number_format($location['percentage'] ?? 0, 1) }}%
                        </small>

                    </div>

                @endforeach

            </div>

        </div>

    </section>



    {{-- =====================================================
        PROVIDER / ASSIGNMENT / TOPOLOGY
    ====================================================== --}}

    <section class="dashboard-three-grid">


        {{-- =================================================
            PROVIDER DISTRIBUTION
        ================================================== --}}

        <div class="dashboard-card">

            <div class="dashboard-card-header">

                <div>

                    <h2>
                        Provider Distribution
                    </h2>

                    <span>
                        Assets by provider
                    </span>

                </div>

                <a
                    href="{{ route('providers.index') }}"
                    class="view-all"
                >
                    View All →
                </a>

            </div>


            <div class="provider-list">

                @foreach(($providerDistribution ?? []) as $provider)

                    <div class="provider-row">

                        <div class="provider-name">
                            {{ $provider['name'] ?? '-' }}
                        </div>

                        <div class="provider-bar">

                            <div
                                style="width: {{ $provider['percentage'] ?? 0 }}%"
                            ></div>

                        </div>

                        <strong>
                            {{ number_format($provider['count'] ?? 0) }}
                        </strong>

                        <small>
                            {{ number_format($provider['percentage'] ?? 0, 1) }}%
                        </small>

                    </div>

                @endforeach

            </div>

        </div>



        {{-- =================================================
            ASSIGNMENT OVERVIEW
        ================================================== --}}

        <div class="dashboard-card assignment-card">

            <div class="dashboard-card-header">

                <div>

                    <h2>
                        Assignment Overview
                    </h2>

                    <span>
                        Asset assignment status
                    </span>

                </div>

                <span class="view-all">
    View All →
</span>

            </div>


            <div class="assignment-content">

                <div
                    class="dashboard-donut assignment-donut"
                    style="
                        --assigned: {{ $assignedPercentage ?? 0 }}%;
                    "
                >

                    <div class="donut-center">

                        <strong>
                            {{ number_format($totalAssets ?? 0) }}
                        </strong>

                        <span>
                            Assets
                        </span>

                    </div>

                </div>


                <div class="chart-legend">

                    <div class="legend-row">

                        <div class="legend-name">

                            <span class="legend-dot active"></span>

                            <span>
                                Assigned
                            </span>

                        </div>

                        <strong>
                            {{ number_format($assignedAssets ?? 0) }}
                        </strong>

                        <small>
                            {{ number_format($assignedPercentage ?? 0, 1) }}%
                        </small>

                    </div>


                    <div class="legend-row">

                        <div class="legend-name">

                            <span class="legend-dot unassigned"></span>

                            <span>
                                Unassigned
                            </span>

                        </div>

                        <strong>
                            {{ number_format($unassignedAssets ?? 0) }}
                        </strong>

                        <small>
                            {{ number_format($unassignedPercentage ?? 0, 1) }}%
                        </small>

                    </div>

                </div>

            </div>

        </div>



        {{-- =================================================
            NETWORK TOPOLOGY
        ================================================== --}}

        <div class="dashboard-card topology-card">

            <div class="dashboard-card-header">

                <div>

                    <h2>
                        Network Topology
                    </h2>

                    <span>
                        Infrastructure overview
                    </span>

                </div>

            </div>


            <div class="topology-stats">

                <div class="topology-stat">

                    <span>
                        Relationships
                    </span>

                    <strong>
                        {{ number_format($topologyRelationships ?? 0) }}
                    </strong>

                </div>


                <div class="topology-stat">

                    <span>
                        Interfaces
                    </span>

                    <strong>
                        {{ number_format($topologyInterfaces ?? 0) }}
                    </strong>

                </div>


                <div class="topology-stat">

                    <span>
                        Connections
                    </span>

                    <strong>
                        {{ number_format($topologyConnections ?? 0) }}
                    </strong>

                </div>

            </div>


            <a
                href="{{ route('network-topology.index') }}"
                class="topology-button"
            >
                View Topology →
            </a>

        </div>

    </section>



    {{-- =====================================================
        RECENT ACTIVITY + QUICK ACCESS
    ====================================================== --}}

    <section class="dashboard-bottom-grid">


        {{-- =================================================
            RECENT ACTIVITY
        ================================================== --}}

        <div class="dashboard-card activity-card">

            <div class="dashboard-card-header">

                <div>

                    <h2>
                        Recent Activity
                    </h2>

                    <span>
                        Latest system activities
                    </span>

                </div>

                <a
                    href="{{ route('reports.index') }}"
                    class="view-all"
                >
                    View All →
                </a>

            </div>


            <div class="activity-list">

                @foreach(($recentActivities ?? []) as $activity)

                    <div class="activity-row">

                        <span
                            class="activity-icon {{ $activity['type'] ?? 'default' }}"
                        >
                            {{ $activity['icon'] ?? '●' }}
                        </span>

                        <div class="activity-main">

                            <strong>
                                {{ $activity['title'] ?? '-' }}
                            </strong>

                            <span>
                                {{ $activity['description'] ?? '' }}
                            </span>

                        </div>

                        <time>
                            {{ $activity['time'] ?? '' }}
                        </time>

                    </div>

                @endforeach

            </div>

        </div>



        {{-- =================================================
            QUICK ACCESS
        ================================================== --}}

        <div class="dashboard-card quick-access-card">

            <div class="dashboard-card-header">

                <div>

                    <h2>
                        Quick Access
                    </h2>

                    <span>
                        Common actions
                    </span>

                </div>

            </div>


            <div class="quick-access-grid">


                {{-- ASSET --}}

                <a
                    href="{{ route('routers.index') }}"
                    class="quick-action quick-asset"
                >

                    <span class="quick-action-icon">
                        +
                    </span>

                    <strong>
                        Asset
                    </strong>

                    <small>
                        Add new asset
                    </small>

                </a>


                {{-- IP --}}

                <a
                    href="{{ route('ip-addresses.index') }}"
                    class="quick-action quick-ip"
                >

                    <span class="quick-action-icon">
                        +
                    </span>

                    <strong>
                        IP
                    </strong>

                    <small>
                        Add IP address
                    </small>

                </a>


                {{-- LOCATION --}}

                <a
                    href="{{ route('locations.index') }}"
                    class="quick-action quick-location"
                >

                    <span class="quick-action-icon">
                        ●
                    </span>

                    <strong>
                        Location
                    </strong>

                    <small>
                        Add new location
                    </small>

                </a>


                {{-- PROVIDER --}}

                <a
                    href="{{ route('providers.index') }}"
                    class="quick-action quick-provider"
                >

                    <span class="quick-action-icon">
                        +
                    </span>

                    <strong>
                        Provider
                    </strong>

                    <small>
                        Add new provider
                    </small>

                </a>


                {{-- CUSTOMER --}}

                <a
                    href="{{ route('customers.index') }}"
                    class="quick-action quick-customer"
                >

                    <span class="quick-action-icon">
                        +
                    </span>

                    <strong>
                        Customer
                    </strong>

                    <small>
                        Add new customer
                    </small>

                </a>

            </div>

        </div>

    </section>



    {{-- =====================================================
        FOOTER
    ====================================================== --}}

    <footer class="dashboard-footer">

        <span>
            © {{ date('Y') }} NETASSET. ISP Asset Management System.
        </span>

        <span>
            Manage Today, Build for Tomorrow.
        </span>

    </footer>


</div>

@endsection