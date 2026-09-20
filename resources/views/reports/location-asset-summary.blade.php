@extends('layouts.app')

@section('content')

<div class="report-page">

    {{-- =========================
         REPORT HEADER
    ========================== --}}
    <div class="report-header">

        <div>
            <div class="report-eyebrow">
                LOCATIONS
            </div>

            <h1 class="report-title">
                Location Asset Summary
            </h1>

            <p class="report-description">
                Review asset distribution and composition by location.
            </p>
        </div>

        <div class="report-actions">

            <a
                href="{{ route('reports.index') }}"
                class="report-btn report-btn-secondary"
            >
                ← Back to Reports
            </a>

            <a 
    href="{{ route('reports.export.excel', ['report' => 'location-asset-summary']) }}" 
    class="report-btn report-btn-primary" 
>
    Export Excel 
</a> 

<a 
    href="{{ route('reports.export.pdf', ['report' => 'location-asset-summary']) }}" 
    class="topbar-action-pdf" 
>
    Export PDF 
</a>
        </div>

    </div>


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
                Location Asset Summary
            </strong>
        </div>

    </div>


    {{-- =========================
         REPORT STATS
    ========================== --}}
    <div class="report-stats">

        <div class="report-stat">
            <span class="report-stat-label">
                TOTAL ASSETS
            </span>

            <strong class="report-stat-value">
                {{ $totalAssets ?? 0 }}
            </strong>
        </div>

        <div class="report-stat">
            <span class="report-stat-label">
                LOCATIONS
            </span>

            <strong class="report-stat-value">
                {{ $totalLocations ?? 0 }}
            </strong>
        </div>

        <div class="report-stat">
            <span class="report-stat-label">
                ASSIGNED
            </span>

            <strong class="report-stat-value">
                {{ $assignedAssets ?? 0 }}
            </strong>
        </div>

        <div class="report-stat">
            <span class="report-stat-label">
                UNASSIGNED
            </span>

            <strong class="report-stat-value">
                {{ $unassignedAssets ?? 0 }}
            </strong>
        </div>

    </div>


    {{-- =========================
         ASSET COMPOSITION TABLE
    ========================== --}}
    <div class="report-panel">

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

                            <td>
                                <strong>
                                    {{ $row->name ?? $row['name'] ?? '-' }}
                                </strong>
                            </td>

                            <td>
                                {{ $row->assets_count ?? $row['assets_count'] ?? '-' }}
                            </td>

                            <td>
                                {{ $row->physical_count ?? $row['physical_count'] ?? '-' }}
                            </td>

                            <td>
                                {{ $row->logical_count ?? $row['logical_count'] ?? '-' }}
                            </td>

                            <td>
                                {{ $row->percentage ?? $row['percentage'] ?? '-' }}
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td
                                colspan="5"
                                class="report-empty"
                            >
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
