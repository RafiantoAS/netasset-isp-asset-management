
@extends('layouts.app')

@section('title', 'Location Asset Summary | NETASSET')

{{-- =========================================================
     REPORT HEADER
========================================================= --}}

@section('breadcrumb')
    <span>Reports</span>
    <span class="breadcrumb-separator">/</span>
    <span>Location Asset Summary</span>
@endsection

@section('topbar_title')
    Location Asset Summary
@endsection

@section('topbar_subtitle')
    Review asset distribution and composition by location.
@endsection

@section('topbar_actions')
    <a
        href="{{ route('reports.index') }}"
        class="topbar-action-secondary"
    >
        ← Back to Reports
    </a>

    <a
        href="{{ route('reports.export.excel', ['report' => 'location-asset-summary']) }}"
        class="topbar-action-primary"
    >
        Export Excel
    </a>

    <a
        href="{{ route('reports.export.pdf', ['report' => 'location-asset-summary']) }}"
        class="topbar-action-primary topbar-action-pdf"
    >
        Export PDF
    </a>
@endsection


{{-- =========================================================
     REPORT CONTENT
========================================================= --}}

@section('content')

<div class="report-page">

    {{-- =====================================================
         REPORT META
    ====================================================== --}}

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
                Location Asset Summary
            </strong>
        </div>

    </div>


    {{-- =====================================================
         REPORT STATISTICS
    ====================================================== --}}

    <div class="report-stats">

        {{-- TOTAL ASSETS --}}
        <div class="report-stat">

            <span class="report-stat-label">
                TOTAL ASSETS
            </span>

            <strong class="report-stat-value">
                {{ $totalAssets ?? 0 }}
            </strong>

        </div>


        {{-- LOCATIONS --}}
        <div class="report-stat">

            <span class="report-stat-label">
                LOCATIONS
            </span>

            <strong class="report-stat-value">
                {{ $totalLocations ?? 0 }}
            </strong>

        </div>


        {{-- ASSIGNED --}}
        <div class="report-stat">

            <span class="report-stat-label">
                ASSIGNED
            </span>

            <strong class="report-stat-value">
                {{ $assignedAssets ?? 0 }}
            </strong>

        </div>


        {{-- UNASSIGNED --}}
        <div class="report-stat">

            <span class="report-stat-label">
                UNASSIGNED
            </span>

            <strong class="report-stat-value">
                {{ $unassignedAssets ?? 0 }}
            </strong>

        </div>

    </div>


    {{-- =====================================================
         ASSET COMPOSITION BY LOCATION
    ====================================================== --}}

    <div class="report-panel">

        {{-- PANEL HEADER --}}
        <div class="report-panel-header">

            <div>

                <h2>
                    Asset Composition by Location
                </h2>

                <p>
                    Summary of assets registered against each network location.
                </p>

            </div>

        </div>


        {{-- TABLE --}}
        <div class="report-table-wrapper">

            <table class="report-table">

                <thead>

                    <tr>
                        <th>LOCATION</th>
                        <th>TOTAL ASSETS</th>
                        <th>PHYSICAL</th>
                        <th>LOGICAL</th>
                        <th>PERCENTAGE</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse(collect($locations ?? []) as $row)

                        <tr>

                            {{-- LOCATION --}}
                            <td>
                                <strong>
                                    {{ $row->name ?? $row['name'] ?? '-' }}
                                </strong>
                            </td>

                            {{-- TOTAL ASSETS --}}
                            <td>
                                {{ $row->assets_count ?? $row['assets_count'] ?? '-' }}
                            </td>

                            {{-- PHYSICAL --}}
                            <td>
                                {{ $row->physical_count ?? $row['physical_count'] ?? '-' }}
                            </td>

                            {{-- LOGICAL --}}
                            <td>
                                {{ $row->logical_count ?? $row['logical_count'] ?? '-' }}
                            </td>

                            {{-- PERCENTAGE --}}
                            <td>
                                {{ $row->percentage ?? $row['percentage'] ?? '-' }}
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="report-empty">
                                No location asset data found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection
