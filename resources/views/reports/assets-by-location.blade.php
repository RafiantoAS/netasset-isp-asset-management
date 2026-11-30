
@extends('layouts.app')

@section('title', 'Assets by Location | NETASSET')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/report-detail.css') }}">
@endpush

@section('breadcrumb')
    <span>Reports</span>
    <span class="breadcrumb-separator">/</span>
    <span>Assets by Location</span>
@endsection

@section('topbar_title')
    Assets by Location
@endsection

@section('topbar_subtitle')
    Review asset distribution across registered network locations.
@endsection

@section('topbar_actions')

    <a
        href="{{ route('reports.index') }}"
        class="topbar-action-secondary"
    >
        ← Back to Reports
    </a>

    <a
        href="{{ route('reports.assets.location.export.excel') }}"
        class="topbar-action-primary"
    >
        Export Excel
    </a>

    <a
        href="{{ route('reports.assets.location.export.pdf') }}"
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
                Generated
            </span>

            <span class="report-meta-value">
                {{ now()->format('d M Y H:i') }}
            </span>
        </div>

        <div>
            <span class="report-meta-label">
                Report Type
            </span>

            <span class="report-meta-value">
                Assets by Location
            </span>
        </div>

    </div>


    {{-- =========================================
         REPORT STATISTICS
    ========================================== --}}
    <div class="report-stats">

        <div class="report-stat">

            <span class="report-stat-label">
                TOTAL ASSETS
            </span>

            <strong class="report-stat-value">
                {{ $totalAssets }}
            </strong>

        </div>


        <div class="report-stat">

            <span class="report-stat-label">
                LOCATIONS
            </span>

            <strong class="report-stat-value">
                {{ $totalLocations }}
            </strong>

        </div>


        <div class="report-stat">

            <span class="report-stat-label">
                ASSIGNED
            </span>

            <strong class="report-stat-value">
                {{ $assignedAssets }}
            </strong>

        </div>


        <div class="report-stat">

            <span class="report-stat-label">
                UNASSIGNED
            </span>

            <strong class="report-stat-value">
                {{ $unassignedAssets }}
            </strong>

        </div>

    </div>


    {{-- =========================================
         LOCATION DISTRIBUTION
    ========================================== --}}
    <div class="report-panel">

        <div class="report-panel-header">

            <div>

                <h2>
                    Asset Distribution by Location
                </h2>

                <p>
                    Distribution of assets across registered network locations.
                </p>

            </div>

        </div>


        <div class="report-table-wrapper">

            <table class="report-table">

                <thead>

                    <tr>
                        <th>LOCATION</th>
                        <th>ASSET COUNT</th>
                        <th>PERCENTAGE</th>
                    </tr>

                </thead>


                <tbody>

                    @forelse ($locations as $location)

                        @php
                            $percentage = $totalAssets > 0
                                ? ($location->assets_count / $totalAssets) * 100
                                : 0;
                        @endphp

                        <tr>

                            <td>
                                <strong>
                                    {{ $location->name }}
                                </strong>
                            </td>

                            <td>
                                {{ $location->assets_count }}
                            </td>

                            <td>
                                {{ number_format($percentage, 1) }}%
                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td
                                colspan="3"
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


    {{-- =========================================
         UNASSIGNED ASSETS
    ========================================== --}}
    <div
        class="report-panel"
        style="margin-top: 24px;"
    >

        <div class="report-panel-header">

            <div>

                <h2>
                    Unassigned Assets
                </h2>

                <p>
                    Assets that are currently not associated with a network location.
                </p>

            </div>

        </div>


        <div class="report-table-wrapper">

            <div class="report-summary">

                <div class="summary-value">
                    {{ $unassignedAssets }}
                </div>

                <div class="summary-label">
                    asset(s) without a location
                </div>

            </div>

        </div>

    </div>

</div>

@endsection
