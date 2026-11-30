
@extends('layouts.app')

@section('title', 'Network Topology Summary | NETASSET')

@section('breadcrumb')
    <span>Reports</span>
    <span class="breadcrumb-separator">/</span>
    <span>Network Topology Summary</span>
@endsection

@section('topbar_title')
    Network Topology Summary
@endsection

@section('topbar_subtitle')
    Review asset relationships and network connections.
@endsection

@section('topbar_actions')
    <a
        href="{{ route('reports.index') }}"
        class="topbar-action-secondary"
    >
        ← Back to Reports
    </a>

    <a
        href="{{ route('reports.export.excel', 'network-topology-summary') }}"
        class="topbar-action-primary"
    >
        Export Excel
    </a>

    <a
        href="{{ route('reports.export.pdf', 'network-topology-summary') }}"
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
                Network Topology Summary
            </strong>
        </div>

    </div>


    {{-- =========================================
         REPORT STATS
    ========================================== --}}
    <div class="report-stats">

        <div class="report-stat">

            <span class="report-stat-label">
                TOTAL RELATIONSHIPS
            </span>

            <strong class="report-stat-value">
                {{ $totalRelationships ?? 0 }}
            </strong>

        </div>


        <div class="report-stat">

            <span class="report-stat-label">
                ACTIVE CONNECTIONS
            </span>

            <strong class="report-stat-value">
                {{ $activeConnections ?? 0 }}
            </strong>

        </div>


        <div class="report-stat">

            <span class="report-stat-label">
                ASSETS CONNECTED
            </span>

            <strong class="report-stat-value">
                {{ $connectedAssets ?? 0 }}
            </strong>

        </div>


        <div class="report-stat">

            <span class="report-stat-label">
                RELATION TYPES
            </span>

            <strong class="report-stat-value">
                {{ $relationshipTypes ?? 0 }}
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
                    Network Relationships
                </h2>

                <p>
                    Asset-to-asset relationships and network connection information.
                </p>

            </div>

        </div>


        {{-- =====================================
             REPORT TABLE
        ====================================== --}}
        <div class="report-table-wrapper">

            <table class="report-table">

                <thead>

                    <tr>
                        <th>SOURCE ASSET</th>
                        <th>RELATIONSHIP</th>
                        <th>TARGET ASSET</th>
                        <th>INTERFACE</th>
                        <th>STATUS</th>
                    </tr>

                </thead>


                <tbody>

                    @forelse(collect($relationships ?? []) as $row)

                        @php

                            $status = strtolower(
                                trim((string) data_get($row, 'status', 'unknown'))
                            );

                            $statusClass = match ($status) {

                                'active',
                                'connected',
                                'compliant'
                                    => 'report-status-active',

                                'maintenance',
                                'pending',
                                'inactive'
                                    => 'report-status-maintenance',

                                'retired',
                                'disabled'
                                    => 'report-status-retired',

                                'available'
                                    => 'report-status-available',

                                default
                                    => 'report-status-unknown',

                            };

                        @endphp


                        <tr>

                            {{-- SOURCE ASSET --}}
                            <td>

                                <strong>
                                    {{ data_get($row, 'source_asset', '-') }}
                                </strong>

                            </td>


                            {{-- RELATIONSHIP --}}
                            <td>
                                {{ data_get($row, 'relationship_type', '-') }}
                            </td>


                            {{-- TARGET ASSET --}}
                            <td>
                                {{ data_get($row, 'target_asset', '-') }}
                            </td>


                            {{-- INTERFACE --}}
                            <td class="report-code">
                                {{ data_get($row, 'interface_name', '-') }}
                            </td>


                            {{-- STATUS --}}
                            <td>

                                <span class="report-status {{ $statusClass }}">
                                    {{ str_replace('_', ' ', ucfirst($status)) }}
                                </span>

                            </td>

                        </tr>


                    @empty

                        <tr>

                            <td
                                colspan="5"
                                class="report-empty"
                            >
                                No network relationships found.
                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>
@endsection
