@extends('layouts.app')

@section('content')
<div class="report-page">

    {{-- =========================================
         REPORT HEADER
    ========================================== --}}
    <div class="report-header">

        <div>
            <div class="report-eyebrow">
                Reports / Provider Resource Summary
            </div>

            <h1 class="report-title">
                Provider Resource Summary
            </h1>

            <p class="report-description">
                Review assets and network resources associated with providers.
            </p>
        </div>

        <div class="report-actions">

            <a href="{{ route('reports.index') }}"
               class="topbar-action-secondary">
                ← Back to Reports
            </a>

            <a 
    href="{{ route('reports.export.excel', ['report' => 'provider-resource-summary']) }}" 
    class="topbar-action-primary"
> 
    Export Excel 
</a> 

<a 
    href="{{ route('reports.export.pdf', ['report' => 'provider-resource-summary']) }}" 
    class="topbar-action-pdf"
> 
    Export PDF 
</a>
        </div>

    </div>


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
                Provider Resource Summary
            </strong>
        </div>

    </div>


    {{-- =========================================
         REPORT STATS
    ========================================== --}}
    <div class="report-stats">

        <div class="report-stat">
            <span class="report-stat-label">
                PROVIDERS
            </span>

            <strong class="report-stat-value">
                {{ $totalProviders ?? 0 }}
            </strong>
        </div>


        <div class="report-stat">
            <span class="report-stat-label">
                ASSETS
            </span>

            <strong class="report-stat-value">
                {{ $totalAssets ?? 0 }}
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
                    Provider Resource Distribution
                </h2>

                <p>
                    Assets and network resources associated with each provider.
                </p>
            </div>

        </div>


        <div class="report-table-wrapper">

            <table class="report-table">

                <thead>
                    <tr>
                        <th>PROVIDER</th>
                        <th>ASSETS</th>
                        <th>IP ADDRESSES</th>
                        <th>VLANS</th>
                        <th>TOTAL RESOURCES</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse(collect($providers ?? []) as $row)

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
                                No provider resource data found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>
@endsection
