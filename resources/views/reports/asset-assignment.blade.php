@extends('layouts.app')

@section('content')
<div class="report-page">

    {{-- =========================================
         REPORT HEADER
    ========================================== --}}
    <div class="report-header">

        <div>
            <div class="report-eyebrow">
                Reports / Asset Assignment
            </div>

            <h1 class="report-title">
                Asset Assignment
            </h1>

            <p class="report-description">
                Review current and historical asset assignments.
            </p>
        </div>

        <div class="report-actions">

            <a href="{{ route('reports.index') }}"
               class="topbar-action-secondary">
                ← Back to Reports
            </a>

           <a 
    href="{{ route('reports.export.excel', ['report' => 'asset-assignment']) }}" 
    class="topbar-action-primary"
> 
    Export Excel 
</a> 

<a 
    href="{{ route('reports.export.pdf', ['report' => 'asset-assignment']) }}" 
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
                Asset Assignment
            </strong>
        </div>

    </div>


    {{-- =========================================
         REPORT STATS
    ========================================== --}}
    <div class="report-stats">

        <div class="report-stat">
            <span class="report-stat-label">
                TOTAL ASSIGNMENTS
            </span>

            <strong class="report-stat-value">
                {{ $totalAssignments ?? 0 }}
            </strong>
        </div>


        <div class="report-stat">
            <span class="report-stat-label">
                ACTIVE
            </span>

            <strong class="report-stat-value">
                {{ $activeAssignments ?? 0 }}
            </strong>
        </div>


        <div class="report-stat">
            <span class="report-stat-label">
                HISTORICAL
            </span>

            <strong class="report-stat-value">
                {{ $historicalAssignments ?? 0 }}
            </strong>
        </div>


        <div class="report-stat">
            <span class="report-stat-label">
                UNASSIGNED ASSETS
            </span>

            <strong class="report-stat-value">
                {{ $unassignedAssets ?? 0 }}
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
                    Asset Assignment History
                </h2>

                <p>
                    Current and historical relationships between assets and assigned resources.
                </p>
            </div>

        </div>


        <div class="report-table-wrapper">

            <table class="report-table">

                <thead>
                    <tr>
                        <th>ASSET</th>
                        <th>ASSIGNED TO</th>
                        <th>TYPE</th>
                        <th>START DATE</th>
                        <th>END DATE</th>
                        <th>STATUS</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse(collect($assignments ?? []) as $row)

                        <tr>

                            <td>
                                <strong>
                                    {{ $row->asset_code ?? $row['asset_code'] ?? '-' }}
                                </strong>
                            </td>

                            <td>
                                {{ $row->assignee ?? $row['assignee'] ?? '-' }}
                            </td>

                            <td>
                                {{ $row->type ?? $row['type'] ?? '-' }}
                            </td>

                            <td>
                                {{ $row->start_date ?? $row['start_date'] ?? '-' }}
                            </td>

                            <td>
                                {{ $row->end_date ?? $row['end_date'] ?? '-' }}
                            </td>

                            <td>
                                {{ ucfirst($row->status ?? $row['status'] ?? '-') }}
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="report-empty">
                                No asset assignments found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>
@endsection