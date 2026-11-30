
@extends('layouts.app')

@section('title', 'Asset Lifecycle | NETASSET')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/report-detail.css') }}">
@endpush

@section('breadcrumb')
    <span>Reports</span>
    <span class="breadcrumb-separator">/</span>
    <span>Asset Lifecycle</span>
@endsection

@section('topbar_title')
    Asset Lifecycle
@endsection

@section('topbar_subtitle')
    Review asset distribution across lifecycle and operational statuses.
@endsection

@section('topbar_actions')

    <a
        href="{{ route('reports.index') }}"
        class="topbar-action-secondary"
    >
        ← Back to Reports
    </a>

    <a
        href="{{ route('reports.assets.lifecycle.export.excel') }}"
        class="topbar-action-primary"
    >
        Export Excel
    </a>

    <a
        href="{{ route('reports.assets.lifecycle.export.pdf') }}"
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
                Asset Lifecycle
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
                ACTIVE
            </span>

            <strong class="report-stat-value">
                {{ $activeAssets }}
            </strong>

        </div>


        <div class="report-stat">

            <span class="report-stat-label">
                MAINTENANCE
            </span>

            <strong class="report-stat-value">
                {{ $maintenanceAssets }}
            </strong>

        </div>


        <div class="report-stat">

            <span class="report-stat-label">
                RETIRED
            </span>

            <strong class="report-stat-value">
                {{ $retiredAssets }}
            </strong>

        </div>

    </div>


    {{-- =========================================
         LIFECYCLE DISTRIBUTION
    ========================================== --}}
    <div class="report-panel">

        <div class="report-panel-header">

            <div>

                <h2>
                    Lifecycle Distribution
                </h2>

                <p>
                    Distribution of assets across lifecycle and operational statuses.
                </p>

            </div>

        </div>


        <div class="report-table-wrapper">

            <table class="report-table">

                <thead>

                    <tr>
                        <th>STATUS</th>
                        <th>ASSET COUNT</th>
                        <th>PERCENTAGE</th>
                    </tr>

                </thead>


                <tbody>

                    <tr>

                        <td>
                            <span class="report-status report-status-active">
                                ACTIVE
                            </span>
                        </td>

                        <td>
                            <strong>
                                {{ $activeAssets }}
                            </strong>
                        </td>

                        <td>
                            {{ $activePercentage }}%
                        </td>

                    </tr>


                    <tr>

                        <td>
                            <span class="report-status report-status-maintenance">
                                MAINTENANCE
                            </span>
                        </td>

                        <td>
                            <strong>
                                {{ $maintenanceAssets }}
                            </strong>
                        </td>

                        <td>
                            {{ $maintenancePercentage }}%
                        </td>

                    </tr>


                    <tr>

                        <td>
                            <span class="report-status report-status-retired">
                                RETIRED
                            </span>
                        </td>

                        <td>
                            <strong>
                                {{ $retiredAssets }}
                            </strong>
                        </td>

                        <td>
                            {{ $retiredPercentage }}%
                        </td>

                    </tr>

                </tbody>

            </table>

        </div>

    </div>


    {{-- =========================================
         ASSET LIFECYCLE DETAILS
    ========================================== --}}
    <div class="report-panel" style="margin-top: 24px;">

        <div class="report-panel-header">

            <div>

                <h2>
                    Asset Lifecycle Details
                </h2>

                <p>
                    Showing {{ $totalAssets }} asset(s)
                </p>

            </div>

        </div>


        <div class="report-table-wrapper">

            <table class="report-table">

                <thead>

                    <tr>
                        <th>ASSET CODE</th>
                        <th>NAME</th>
                        <th>TYPE</th>
                        <th>STATUS</th>
                        <th>LOCATION</th>
                        <th>PROVIDER</th>
                    </tr>

                </thead>


                <tbody>

                    @forelse ($assets as $asset)

                        <tr>

                            {{-- ASSET CODE --}}
                            <td>

                                <span class="report-code">
                                    {{ $asset->asset_code }}
                                </span>

                            </td>


                            {{-- NAME --}}
                            <td>

                                <strong>
                                    {{ $asset->name }}
                                </strong>

                            </td>


                            {{-- TYPE --}}
                            <td>
                                {{ $asset->asset_type ?? '—' }}
                            </td>


                            {{-- STATUS --}}
                            <td>

                                <span
                                    class="report-status report-status-{{ strtolower($asset->status ?? 'unknown') }}"
                                >
                                    {{ ucfirst($asset->status ?? 'Unknown') }}
                                </span>

                            </td>


                            {{-- LOCATION --}}
                            <td>
                                {{ $asset->location->name ?? '—' }}
                            </td>


                            {{-- PROVIDER --}}
                            <td>
                                {{ $asset->provider->name ?? '—' }}
                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td
                                colspan="6"
                                class="report-empty"
                            >
                                No assets found.
                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection
