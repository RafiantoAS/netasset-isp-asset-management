
@extends('layouts.app')

@section('title', 'Location Inventory | NETASSET')

@section('breadcrumb')
    <span>Reports</span>
    <span class="breadcrumb-separator">/</span>
    <span>Location Inventory</span>
@endsection

@section('topbar_title')
    Location Inventory
@endsection

@section('topbar_subtitle')
    Review all network locations and their hierarchy.
@endsection

@section('topbar_actions')
    <a
        href="{{ route('reports.index') }}"
        class="topbar-action-secondary"
    >
        ← Back to Reports
    </a>

    <a
        href="{{ route('reports.export.excel', ['report' => 'location-inventory']) }}"
        class="topbar-action-primary"
    >
        Export Excel
    </a>

    <a
        href="{{ route('reports.export.pdf', ['report' => 'location-inventory']) }}"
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

            <span class="report-meta-value">
                {{ now()->format('d M Y H:i') }}
            </span>
        </div>

        <div>
            <span class="report-meta-label">
                REPORT TYPE
            </span>

            <span class="report-meta-value">
                Location Inventory
            </span>
        </div>

    </div>


    {{-- =========================
         REPORT STATS
    ========================== --}}
    <div class="report-stats">

        <div class="report-stat">

            <span class="report-stat-label">
                TOTAL LOCATIONS
            </span>

            <span class="report-stat-value">
                {{ $totalLocations ?? 0 }}
            </span>

        </div>


        <div class="report-stat">

            <span class="report-stat-label">
                PARENT LOCATIONS
            </span>

            <span class="report-stat-value">
                {{ $parentLocations ?? 0 }}
            </span>

        </div>


        <div class="report-stat">

            <span class="report-stat-label">
                CHILD LOCATIONS
            </span>

            <span class="report-stat-value">
                {{ $childLocations ?? 0 }}
            </span>

        </div>


        <div class="report-stat">

            <span class="report-stat-label">
                WITH ASSETS
            </span>

            <span class="report-stat-value">
                {{ $locationsWithAssets ?? 0 }}
            </span>

        </div>

    </div>


    {{-- =========================
         REPORT TABLE
    ========================== --}}
    <div class="report-panel">

        <div class="report-panel-header">

            <div>
                <h2>
                    Network Locations
                </h2>

                <p>
                    Registered locations and their hierarchy within NETASSET.
                </p>
            </div>

        </div>


        <div class="report-table-wrapper">

            <table class="report-table">

                <thead>
                    <tr>
                        <th>LOCATION</th>
                        <th>TYPE</th>
                        <th>PARENT</th>
                        <th>ASSETS</th>
                        <th>STATUS</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse(collect($locations ?? []) as $row)

                        @php
                            $status = strtolower(
                                $row->status
                                ?? $row['status']
                                ?? 'unknown'
                            );

                            $statusClass = match ($status) {
                                'active' => 'report-status-active',
                                'maintenance' => 'report-status-maintenance',
                                'retired' => 'report-status-retired',
                                'available' => 'report-status-available',
                                default => 'report-status-unknown',
                            };
                        @endphp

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
                                {{ $row->parent?->name ?? $row['parent'] ?? '-' }}
                            </td>

                            <td>
                                {{ $row->assets_count ?? $row['assets_count'] ?? '-' }}
                            </td>

                            <td>
                                <span class="report-status {{ $statusClass }}">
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
                                No locations found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection
