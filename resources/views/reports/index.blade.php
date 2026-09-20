@extends('layouts.app')

@section('title', 'Reports')

@push('styles')
    @vite('resources/css/reports.css')
@endpush

@section('breadcrumb')
    <span>Reports</span>
@endsection

@section('shell_class', 'reports-shell')

@section('topbar_title')
    Reports
@endsection

@section('topbar_subtitle')
    Generate and review NETASSET operational and asset reports.
@endsection

@section('topbar_actions')
    <button type="button" class="topbar-action-secondary">
        ↻
    </button>
@endsection

@section('content')

<div class="reports-main">

    <main class="content reports-content">

        <section class="reports-panel">

            {{-- SYSTEM OVERVIEW --}}
            <section class="reports-overview">

                <div class="reports-section-heading">
                    <div>
                        <span class="reports-eyebrow">
                            REPORT CENTER
                        </span>

                        <h2>System Overview</h2>

                        <p>
                            Current resource summary available across NETASSET.
                        </p>
                    </div>
                </div>


                <div class="reports-overview-grid">

                    <article class="reports-overview-card">
                        <span class="reports-stat-label">
                            Total Assets
                        </span>

                        <strong class="reports-stat-value">
                            {{ $totalAssets }}
                        </strong>

                        <span class="reports-stat-description">
                            Physical and logical assets
                        </span>
                    </article>


                    <article class="reports-overview-card">
                        <span class="reports-stat-label">
                            Network Resources
                        </span>

                        <strong class="reports-stat-value">
                            {{ $networkResources }}
                        </strong>

                        <span class="reports-stat-description">
                            IP, VLAN, ASN and interfaces
                        </span>
                    </article>


                    <article class="reports-overview-card">
                        <span class="reports-stat-label">
                            Locations
                        </span>

                        <strong class="reports-stat-value">
                            {{ $totalLocations }}
                        </strong>

                        <span class="reports-stat-description">
                            Registered network locations
                        </span>
                    </article>


                    <article class="reports-overview-card">
                        <span class="reports-stat-label">
                            Virtual Resources
                        </span>

                        <strong class="reports-stat-value">
                            {{ $virtualResources }}
                        </strong>

                        <span class="reports-stat-description">
                            VM, VPN, license and certificate
                        </span>
                    </article>

                </div>

            </section>


            {{-- REPORT CATALOG --}}
            <section class="reports-catalog">

                <div class="reports-section-heading reports-catalog-heading">

                    <div>
                        <span class="reports-eyebrow">
                            REPORT CATALOG
                        </span>

                        <h2>Available Reports</h2>

                        <p>
                            Select a report to review operational data
                            and resource information.
                        </p>
                    </div>

                    <span class="reports-catalog-count">
                        {{ $reportCount }} reports
                    </span>

                </div>


                {{-- ASSET REPORTS --}}
                <section class="report-category">

                    <div class="report-category-header">
                        <div>
                            <h3>Asset Reports</h3>

                            <p>
                                Inventory, lifecycle and location-based
                                asset reporting.
                            </p>
                        </div>
                    </div>


                    <div class="report-card-grid">

                        <article
                            class="report-card"
                            data-report="asset-inventory"
                        >

                            <div class="report-card-content">

                                <span class="report-card-eyebrow">
                                    ASSET
                                </span>

                                <h4>Asset Inventory</h4>

                                <p>
                                    Complete inventory of NETASSET
                                    physical and logical assets.
                                </p>

                                <div class="report-card-meta">
                                    <span>Assets</span>
                                    <span>Inventory</span>
                                </div>

                            </div>

                            <a
                                href="{{ url('/reports/asset-inventory') }}"
                                class="report-card-action"
                            >
                                <span>Open Report</span>
                                <span>→</span>
                            </a>

                        </article>


                        <article
                            class="report-card"
                            data-report="asset-lifecycle"
                        >

                            <div class="report-card-content">

                                <span class="report-card-eyebrow">
                                    ASSET
                                </span>

                                <h4>Asset Lifecycle</h4>

                                <p>
                                    Review asset distribution across
                                    lifecycle and operational statuses.
                                </p>

                                <div class="report-card-meta">
                                    <span>Lifecycle</span>
                                    <span>Status</span>
                                </div>

                            </div>

                            <div class="report-card-footer">
                                <a
                                    href="{{ route('reports.show', 'asset-lifecycle') }}"
                                    class="report-card-action"
                                >
                                    Open Report
                                    <span>→</span>
                                </a>
                            </div>

                        </article>


                        <article
                            class="report-card"
                            data-report="assets-by-location"
                        >

                            <div class="report-card-content">

                                <span class="report-card-eyebrow">
                                    ASSET
                                </span>

                                <h4>Assets by Location</h4>

                                <p>
                                    Review asset distribution across
                                    registered network locations.
                                </p>

                                <div class="report-card-meta">
                                    <span>Assets</span>
                                    <span>Location</span>
                                </div>

                            </div>

                            <a
                                href="{{ route('reports.show', ['report' => 'assets-by-location']) }}"
                                class="report-card-action"
                            >
                                <span>Open Report</span>
                                <span>→</span>
                            </a>

                        </article>

                    </div>

                </section>


                {{-- NETWORK REPORTS --}}
                <section class="report-category">

                    <div class="report-category-header">
                        <div>
                            <h3>Network Reports</h3>

                            <p>
                                IP, VLAN and ASN resource reporting
                                across the network.
                            </p>
                        </div>
                    </div>


                    <div class="report-card-grid">

                        <article class="report-card">

                            <div class="report-card-content">

                                <span class="report-card-eyebrow">
                                    NETWORK
                                </span>

                                <h4>IP Address Utilization</h4>

                                <p>
                                    Review IP allocation and utilization
                                    across IP pools.
                                </p>

                                <div class="report-card-meta">
                                    <span>IP Address</span>
                                    <span>Utilization</span>
                                </div>

                            </div>

                            <a
                                href="{{ route('reports.show', 'ip-address-utilization') }}"
                                class="report-open-btn"
                            >
                                Open Report
                                <span aria-hidden="true">→</span>
                            </a>

                        </article>


                        <article class="report-card">

                            <div class="report-card-content">

                                <span class="report-card-eyebrow">
                                    NETWORK
                                </span>

                                <h4>VLAN Inventory</h4>

                                <p>
                                    Review VLAN allocation, purpose,
                                    VRF and operational status.
                                </p>

                                <div class="report-card-meta">
                                    <span>VLAN</span>
                                    <span>Inventory</span>
                                </div>

                            </div>

                            <a
                                href="{{ route('reports.show', 'vlan-inventory') }}"
                                class="report-open-btn"
                            >
                                Open Report
                                <span aria-hidden="true">→</span>
                            </a>

                        </article>


                        <article class="report-card">

                            <div class="report-card-content">

                                <span class="report-card-eyebrow">
                                    NETWORK
                                </span>

                                <h4>ASN Inventory</h4>

                                <p>
                                    Review registered autonomous system
                                    numbers and ownership.
                                </p>

                                <div class="report-card-meta">
                                    <span>ASN</span>
                                    <span>Registry</span>
                                </div>

                            </div>

                            <a
                                href="{{ route('reports.show', 'asn-inventory') }}"
                                class="report-open-btn"
                            >
                                Open Report
                                <span aria-hidden="true">→</span>
                            </a>

                        </article>

                    </div>

                </section>


                {{-- LOCATION REPORTS --}}
                <section class="report-category">

                    <div class="report-category-header">
                        <div>
                            <h3>Location Reports</h3>

                            <p>
                                Network location inventory and
                                asset distribution.
                            </p>
                        </div>
                    </div>


                    <div class="report-card-grid">

                        <article class="report-card">

                            <div class="report-card-content">

                                <span class="report-card-eyebrow">
                                    LOCATION
                                </span>

                                <h4>Location Inventory</h4>

                                <p>
                                    Review all network locations
                                    and their hierarchy.
                                </p>

                                <div class="report-card-meta">
                                    <span>Locations</span>
                                    <span>Hierarchy</span>
                                </div>

                            </div>

                            <a
                                href="{{ route('reports.show', 'location-inventory') }}"
                                class="report-open-btn"
                            >
                                Open Report
                                <span aria-hidden="true">→</span>
                            </a>

                        </article>


                        <article class="report-card">

                            <div class="report-card-content">

                                <span class="report-card-eyebrow">
                                    LOCATION
                                </span>

                                <h4>Location Asset Summary</h4>

                                <p>
                                    Review asset distribution and
                                    composition by location.
                                </p>

                                <div class="report-card-meta">
                                    <span>Location</span>
                                    <span>Assets</span>
                                </div>

                            </div>

                            <a
                                href="{{ route('reports.show', 'location-asset-summary') }}"
                                class="report-open-btn"
                            >
                                Open Report
                                <span aria-hidden="true">→</span>
                            </a>

                        </article>

                    </div>

                </section>


                {{-- VIRTUAL REPORTS --}}
                <section class="report-category">

                    <div class="report-category-header">
                        <div>
                            <h3>Virtual Resource Reports</h3>

                            <p>
                                Virtual resources, certificates and
                                license monitoring.
                            </p>
                        </div>
                    </div>


                    <div class="report-card-grid">

                        <article class="report-card">

                            <div class="report-card-content">

                                <span class="report-card-eyebrow">
                                    VIRTUAL
                                </span>

                                <h4>Virtual Resource Inventory</h4>

                                <p>
                                    Review VM, VPN, certificate,
                                    license and storage resources.
                                </p>

                                <div class="report-card-meta">
                                    <span>Virtual</span>
                                    <span>Inventory</span>
                                </div>

                            </div>

                            <a
                                href="{{ route('reports.show', 'virtual-resource-inventory') }}"
                                class="report-open-btn"
                            >
                                Open Report
                                <span aria-hidden="true">→</span>
                            </a>

                        </article>


                        <article class="report-card">

                            <div class="report-card-content">

                                <span class="report-card-eyebrow">
                                    VIRTUAL
                                </span>

                                <h4>Certificate &amp; License Expiration</h4>

                                <p>
                                    Monitor certificates and licenses
                                    approaching expiration.
                                </p>

                                <div class="report-card-meta">
                                    <span>Expiration</span>
                                    <span>Compliance</span>
                                </div>

                            </div>

                            <a
                                href="{{ route('reports.show', 'certificate-license-expiration') }}"
                                class="report-open-btn"
                            >
                                Open Report
                                <span aria-hidden="true">→</span>
                            </a>

                        </article>

                    </div>

                </section>


                {{-- BUSINESS REPORTS --}}
                <section class="report-category">

                    <div class="report-category-header">
                        <div>
                            <h3>Business Reports</h3>

                            <p>
                                Provider and customer resource
                                relationships.
                            </p>
                        </div>
                    </div>


                    <div class="report-card-grid">

                        <article class="report-card">

                            <div class="report-card-content">

                                <span class="report-card-eyebrow">
                                    BUSINESS
                                </span>

                                <h4>Provider Resource Summary</h4>

                                <p>
                                    Review assets and network resources
                                    associated with providers.
                                </p>

                                <div class="report-card-meta">
                                    <span>Provider</span>
                                    <span>Resources</span>
                                </div>

                            </div>

                            <a
                                href="{{ route('reports.show', 'provider-resource-summary') }}"
                                class="report-open-btn"
                            >
                                Open Report
                                <span aria-hidden="true">→</span>
                            </a>

                        </article>


                        <article class="report-card">

                            <div class="report-card-content">

                                <span class="report-card-eyebrow">
                                    BUSINESS
                                </span>

                                <h4>Customer Resource Summary</h4>

                                <p>
                                    Review resources assigned
                                    to customers.
                                </p>

                                <div class="report-card-meta">
                                    <span>Customer</span>
                                    <span>Assignments</span>
                                </div>

                            </div>

                            <a
                                href="{{ route('reports.show', 'customer-resource-summary') }}"
                                class="report-open-btn"
                            >
                                Open Report
                                <span aria-hidden="true">→</span>
                            </a>

                        </article>

                    </div>

                </section>


                {{-- INFRASTRUCTURE REPORTS --}}
                <section class="report-category">

                    <div class="report-category-header">
                        <div>
                            <h3>Infrastructure Reports</h3>

                            <p>
                                Asset assignments and network
                                topology relationships.
                            </p>
                        </div>
                    </div>


                    <div class="report-card-grid">

                        <article class="report-card">

                            <div class="report-card-content">

                                <span class="report-card-eyebrow">
                                    INFRASTRUCTURE
                                </span>

                                <h4>Asset Assignment</h4>

                                <p>
                                    Review current and historical
                                    asset assignments.
                                </p>

                                <div class="report-card-meta">
                                    <span>Assignment</span>
                                    <span>History</span>
                                </div>

                            </div>

                            <a
                                href="{{ route('reports.show', 'asset-assignment') }}"
                                class="report-open-btn"
                            >
                                Open Report
                                <span aria-hidden="true">→</span>
                            </a>

                        </article>


                        <article class="report-card">

                            <div class="report-card-content">

                                <span class="report-card-eyebrow">
                                    INFRASTRUCTURE
                                </span>

                                <h4>Network Topology Summary</h4>

                                <p>
                                    Review asset relationships
                                    and network connections.
                                </p>

                                <div class="report-card-meta">
                                    <span>Topology</span>
                                    <span>Connections</span>
                                </div>

                            </div>

                            <a
                                href="{{ route('reports.show', 'network-topology-summary') }}"
                                class="report-open-btn"
                            >
                                Open Report
                                <span aria-hidden="true">→</span>
                            </a>

                        </article>

                    </div>

                </section>

            </section>


            {{-- REPORT WORKSPACE --}}
            <section
                class="report-workspace"
                id="reportWorkspace"
                hidden
            >

                <div class="report-workspace-header">

                    <div>
                        <span
                            class="reports-eyebrow"
                            id="workspaceEyebrow"
                        >
                            REPORT
                        </span>

                        <h2 id="workspaceTitle">
                            Report
                        </h2>

                        <p id="workspaceDescription">
                            Report result and operational data.
                        </p>
                    </div>


                    <div class="report-workspace-actions">

                        <button
                            type="button"
                            class="report-secondary-btn"
                            id="backToReports"
                        >
                            ← Back
                        </button>

                        <button
                            type="button"
                            class="report-secondary-btn"
                            id="printReport"
                        >
                            Print
                        </button>

                        <button
                            type="button"
                            class="report-primary-btn"
                            id="exportReport"
                        >
                            Export CSV
                        </button>

                    </div>

                </div>


                {{-- FILTER --}}
                <div class="report-workspace-toolbar">

                    <div class="report-search">

                        <input
                            type="search"
                            id="reportSearch"
                            autocomplete="off"
                            placeholder="Search report data..."
                        />

                    </div>


                    <div class="report-filters">

                        <select
                            id="reportLocationFilter"
                            class="report-filter"
                        >

                            <option value="all">
                                All Locations
                            </option>

                            @foreach($locations as $location)
                                <option value="{{ $location->id }}">
                                    {{ $location->name }}
                                </option>
                            @endforeach

                        </select>


                        <select
                            id="reportStatusFilter"
                            class="report-filter"
                        >

                            <option value="all">
                                All Status
                            </option>

                            @foreach($statuses as $status)
                                <option value="{{ $status }}">
                                    {{ ucfirst($status) }}
                                </option>
                            @endforeach

                        </select>

                    </div>

                </div>


                {{-- STATISTICS --}}
                <div class="report-workspace-stats">

                    <div class="report-workspace-stat">
                        <span>Total Results</span>
                        <strong id="workspaceTotal">
                            {{ $workspaceTotal }}
                        </strong>
                    </div>

                    <div class="report-workspace-stat">
                        <span>Active</span>
                        <strong id="workspaceActive">
                            {{ $workspaceActive }}
                        </strong>
                    </div>

                    <div class="report-workspace-stat">
                        <span>Available</span>
                        <strong id="workspaceAvailable">
                            {{ $workspaceAvailable }}
                        </strong>
                    </div>

                    <div class="report-workspace-stat">
                        <span>Updated</span>
                        <strong id="workspaceUpdated">
                            {{ $workspaceUpdated
                                ? \Carbon\Carbon::parse($workspaceUpdated)->format('d M Y')
                                : '—'
                            }}
                        </strong>
                    </div>

                </div>


                {{-- TABLE --}}
                <div class="report-result-table-wrapper">

                    <table class="report-result-table">

                        <thead id="reportTableHead">
                            <tr>
                                <th>Resource</th>
                                <th>Type</th>
                                <th>Location</th>
                                <th>Status</th>
                                <th>Updated</th>
                            </tr>
                        </thead>

                        <tbody id="reportTableBody">

                            @forelse($assets as $asset)

                                <tr>

                                    <td>
                                        {{ $asset->asset_code }}
                                        <small>
                                            {{ $asset->name }}
                                        </small>
                                    </td>

                                    <td>
                                        {{ $asset->asset_type ?? 'Asset' }}
                                    </td>

                                    <td>
                                        {{ $asset->location?->name ?? '—' }}
                                    </td>

                                    <td>
                                        {{ ucfirst($asset->status ?? '—') }}
                                    </td>

                                    <td>
                                        {{ $asset->updated_at
                                            ? $asset->updated_at->format('d M Y')
                                            : '—'
                                        }}
                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="5">

                                        <div class="report-empty-state">

                                            <div class="report-empty-icon">
                                                ◌
                                            </div>

                                            <h3>
                                                No report generated
                                            </h3>

                                            <p>
                                                Select a report from the
                                                catalog to generate results.
                                            </p>

                                        </div>

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>


                <footer class="report-workspace-footer">

                    <span id="reportResultCount">
                        {{ $workspaceTotal }} results
                    </span>

                    <div class="report-pagination">

                        <button
                            type="button"
                            class="report-pagination-btn"
                            disabled
                        >
                            ‹
                        </button>

                        <button
                            type="button"
                            class="report-pagination-btn active"
                        >
                            1
                        </button>

                        <button
                            type="button"
                            class="report-pagination-btn"
                            disabled
                        >
                            ›
                        </button>

                    </div>

                </footer>

            </section>

        </section>

    </main>

</div>

@endsection
