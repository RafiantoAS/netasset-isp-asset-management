@extends('layouts.app')

@section('title', 'Asset Inventory | NETASSET')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/report-detail.css') }}">
@endpush

@section('breadcrumb')
    <span>Reports</span>
    <span class="breadcrumb-separator">/</span>
    <span>Asset Inventory</span>
@endsection

@section('topbar_title')
    Asset Inventory
@endsection

@section('topbar_subtitle')
    Complete inventory of NETASSET physical and logical assets.
@endsection

@section('topbar_actions')
    <a
        href="{{ route('reports.index') }}"
        class="topbar-action-secondary"
    >
        ← Back to Reports
    </a>

    <a
        href="{{ route('reports.assets.inventory.export.excel') }}"
        class="topbar-action-primary"
    >
        Export Excel
    </a>

    <a 
    href="{{ route('reports.assets.inventory.export.pdf') }}" 
    class="topbar-action-primary topbar-action-pdf" 
> 
    Export PDF 
</a>
@endsection

@section('content')

<div class="report-page">

   

    {{-- META --}}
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
                Asset Inventory
            </span>
        </div>

    </div>


    {{-- STATISTICS --}}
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


    {{-- TABLE --}}
    <div class="report-panel">

        <div class="report-panel-header">

            <div>
                <h2>
                    Asset Inventory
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
                        <th>CLASS</th>
                        <th>TYPE</th>
                        <th>STATUS</th>
                        <th>LOCATION</th>
                        <th>PROVIDER</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($assets as $asset)

                        <tr>

                            <td>
                                <span class="report-code">
                                    {{ $asset->asset_code }}
                                </span>
                            </td>

                            <td>
                                <strong>
                                    {{ $asset->name }}
                                </strong>
                            </td>

                            <td>
                                {{ ucfirst($asset->asset_class ?? '-') }}
                            </td>

                            <td>
                                {{ $asset->asset_type ?? '-' }}
                            </td>

                            <td>

                                <span
                                    class="report-status
                                    report-status-{{ strtolower($asset->status ?? 'unknown') }}"
                                >
                                    {{ ucfirst($asset->status ?? 'Unknown') }}
                                </span>

                            </td>

                            <td>
                                {{ $asset->location->name ?? '—' }}
                            </td>

                            <td>
                                {{ $asset->provider->name ?? '—' }}
                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td
                                colspan="7"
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
