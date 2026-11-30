
@extends('layouts.app')

@section('title', 'Customer Resource Summary | NETASSET')

@section('breadcrumb')
    <span>Reports</span>
    <span class="breadcrumb-separator">/</span>
    <span>Customer Resource Summary</span>
@endsection

@section('topbar_title')
    Customer Resource Summary
@endsection

@section('topbar_subtitle')
    Review resources assigned to customers.
@endsection

@section('topbar_actions')
    <a
        href="{{ route('reports.index') }}"
        class="topbar-action-secondary"
    >
        ← Back to Reports
    </a>

    <a
        href="{{ route('reports.export.excel', ['report' => 'customer-resource-summary']) }}"
        class="topbar-action-primary"
    >
        Export Excel
    </a>

    <a
        href="{{ route('reports.export.pdf', ['report' => 'customer-resource-summary']) }}"
        class="topbar-action-primary topbar-action-pdf"
    >
        Export PDF
    </a>
@endsection

@section('content')

<div class="report-page">

    {{-- =========================================
         REPORT META
    ========================================== --}}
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
                Customer Resource Summary
            </strong>
        </div>

    </div>


    {{-- =========================================
         REPORT STATS
    ========================================== --}}
    <div class="report-stats">

        <div class="report-stat">
            <span class="report-stat-label">
                CUSTOMERS
            </span>

            <strong class="report-stat-value">
                {{ $totalCustomers ?? 0 }}
            </strong>
        </div>


        <div class="report-stat">
            <span class="report-stat-label">
                ASSIGNED ASSETS
            </span>

            <strong class="report-stat-value">
                {{ $assignedAssets ?? 0 }}
            </strong>
        </div>


        <div class="report-stat">
            <span class="report-stat-label">
                NETWORK RESOURCES
            </span>

            <strong class="report-stat-value">
                {{ $networkResources ?? 0 }}
            </strong>
        </div>


        <div class="report-stat">
            <span class="report-stat-label">
                UNASSIGNED
            </span>

            <strong class="report-stat-value">
                {{ $unassignedResources ?? 0 }}
            </strong>
        </div>

    </div>


    {{-- =========================================
         REPORT TABLE PANEL
    ========================================== --}}
    <div class="report-panel">

        <div class="report-panel-header">

            <div>
                <h2>
                    Customer Resource Distribution
                </h2>

                <p>
                    Resources currently associated with registered customers.
                </p>
            </div>

        </div>


        <div class="report-table-wrapper">

            <table class="report-table">

                <thead>
                    <tr>
                        <th>CUSTOMER</th>
                        <th>ASSETS</th>
                        <th>IP ADDRESSES</th>
                        <th>VLANS</th>
                        <th>TOTAL RESOURCES</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse(collect($customers ?? []) as $row)

                        <tr>

                            <td>
                                <strong>
                                    {{ $row->name ?? $row['name'] ?? '-' }}
                                </strong>
                            </td>

                            <td>
                                {{ $row->assets_count ?? $row['assets_count'] ?? '-' }}
                            </td>

                            <td>
                                {{ $row->ip_addresses_count ?? $row['ip_addresses_count'] ?? '-' }}
                            </td>

                            <td>
                                {{ $row->vlans_count ?? $row['vlans_count'] ?? '-' }}
                            </td>

                            <td>
                                {{ $row->resources_count ?? $row['resources_count'] ?? '-' }}
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="report-empty">
                                No customer resource data found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection
