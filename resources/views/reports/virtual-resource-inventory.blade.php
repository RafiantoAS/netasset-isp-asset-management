
@extends('layouts.app')

@section('title', 'Virtual Resource Inventory | NETASSET')

@section('breadcrumb')
    <span>Reports</span>
    <span class="breadcrumb-separator">/</span>
    <span>Virtual Resource Inventory</span>
@endsection

@section('topbar_title')
    Virtual Resource Inventory
@endsection

@section('topbar_subtitle')
    Review VM, VPN, certificate, license and storage resources.
@endsection

@section('topbar_actions')
    <a
        href="{{ route('reports.index') }}"
        class="topbar-action-secondary"
    >
        ← Back to Reports
    </a>

    <a
        href="{{ route('reports.export.excel', ['report' => 'virtual-resource-inventory']) }}"
        class="topbar-action-primary"
    >
        Export Excel
    </a>

    <a
        href="{{ route('reports.export.pdf', ['report' => 'virtual-resource-inventory']) }}"
        class="topbar-action-primary topbar-action-pdf"
    >
        Export PDF
    </a>
@endsection

@section('content')

<div class="report-page">

    {{-- =========================
         REPORT META
    ========================== --}}
    <div class="report-meta">

        <div>
            <span class="report-meta-label">
                GENERATED
            </span>

            <strong class="report-meta-value">
                {{ now()->format('d M Y H:i') }}
            </strong>
        </div>

        <div>
            <span class="report-meta-label">
                REPORT TYPE
            </span>

            <strong class="report-meta-value">
                Virtual Resource Inventory
            </strong>
        </div>

    </div>


    {{-- =========================
         REPORT STATS
    ========================== --}}
    <div class="report-stats">

        <div class="report-stat">
            <span class="report-stat-label">
                VMS
            </span>

            <strong class="report-stat-value">
                {{ $totalVms ?? 0 }}
            </strong>
        </div>

        <div class="report-stat">
            <span class="report-stat-label">
                VPNS
            </span>

            <strong class="report-stat-value">
                {{ $totalVpns ?? 0 }}
            </strong>
        </div>

        <div class="report-stat">
            <span class="report-stat-label">
                CERTIFICATES
            </span>

            <strong class="report-stat-value">
                {{ $totalCertificates ?? 0 }}
            </strong>
        </div>

        <div class="report-stat">
            <span class="report-stat-label">
                LICENSES
            </span>

            <strong class="report-stat-value">
                {{ $totalLicenses ?? 0 }}
            </strong>
        </div>

    </div>


    {{-- =========================
         VIRTUAL RESOURCE TABLE
    ========================== --}}
    <div class="report-panel">

        <div class="report-panel-header">

            <div>
                <h2>
                    Virtual Resources
                </h2>

                <p>
                    Registered virtual and software-based resources across NETASSET.
                </p>
            </div>

        </div>


        <div class="report-table-wrapper">

            <table class="report-table">

                <thead>
                    <tr>
                        <th>RESOURCE</th>
                        <th>TYPE</th>
                        <th>HOST / LOCATION</th>
                        <th>OWNER</th>
                        <th>STATUS</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse(collect($resources ?? []) as $row)

                        <tr>

                            <td>
                                <strong>
                                    {{ $row->name ?? $row['name'] ?? '-' }}
                                </strong>
                            </td>

                            <td>
                                {{ $row->type ?? $row['type'] ?? '-' }}
                            </td>

                            <td>
                                {{ $row->host ?? $row['host'] ?? '-' }}
                            </td>

                            <td>
                                {{ $row->owner ?? $row['owner'] ?? '-' }}
                            </td>

                            <td>

                                @php
                                    $status = strtolower(
                                        $row->status
                                        ?? $row['status']
                                        ?? 'unknown'
                                    );
                                @endphp

                                <span
                                    class="report-status
                                        {{ match($status) {
                                            'active' => 'report-status-active',
                                            'maintenance' => 'report-status-maintenance',
                                            'retired' => 'report-status-retired',
                                            'available' => 'report-status-available',
                                            default => 'report-status-unknown'
                                        } }}"
                                >
                                    {{ ucfirst($status) }}
                                </span>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td
                                colspan="5"
                                class="report-empty"
                            >
                                No virtual resources found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection
