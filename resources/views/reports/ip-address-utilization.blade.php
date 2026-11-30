
@extends('layouts.app')

@section('title', 'IP Address Utilization | NETASSET')

{{-- =========================================================
     REPORT HEADER
========================================================= --}}

@section('breadcrumb')
    <span>Reports</span>
    <span class="breadcrumb-separator">/</span>
    <span>IP Address Utilization</span>
@endsection

@section('topbar_title')
    IP Address Utilization
@endsection

@section('topbar_subtitle')
    Review IP allocation and utilization across registered IP pools.
@endsection

@section('topbar_actions')
    <a
        href="{{ route('reports.index') }}"
        class="topbar-action-secondary"
    >
        ← Back to Reports
    </a>

    <a
        href="{{ route('reports.export.excel', ['report' => 'ip-address-utilization']) }}"
        class="topbar-action-primary"
    >
        Export Excel
    </a>

    <a
        href="{{ route('reports.export.pdf', ['report' => 'ip-address-utilization']) }}"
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

            <span class="report-meta-value">
                {{ now()->format('d M Y H:i') }}
            </span>
        </div>

        <div>
            <span class="report-meta-label">
                REPORT TYPE
            </span>

            <span class="report-meta-value">
                IP Address Utilization
            </span>
        </div>

    </div>


    {{-- =====================================================
         REPORT STATISTICS
    ====================================================== --}}

    <div class="report-stats">

        {{-- TOTAL IP ADDRESSES --}}
        <div class="report-stat">

            <span class="report-stat-label">
                TOTAL IP ADDRESSES
            </span>

            <span class="report-stat-value">
                {{ $totalAddresses ?? 0 }}
            </span>

        </div>


        {{-- ALLOCATED --}}
        <div class="report-stat">

            <span class="report-stat-label">
                ALLOCATED
            </span>

            <span class="report-stat-value">
                {{ $allocatedAddresses ?? 0 }}
            </span>

        </div>


        {{-- AVAILABLE --}}
        <div class="report-stat">

            <span class="report-stat-label">
                AVAILABLE
            </span>

            <span class="report-stat-value">
                {{ $availableAddresses ?? 0 }}
            </span>

        </div>


        {{-- UTILIZATION --}}
        <div class="report-stat">

            <span class="report-stat-label">
                UTILIZATION
            </span>

            <span class="report-stat-value">
                {{ $utilizationPercentage ?? 0 }}
            </span>

        </div>

    </div>


    {{-- =====================================================
         IP POOL UTILIZATION TABLE
    ====================================================== --}}

    <div class="report-panel">

        {{-- PANEL HEADER --}}
        <div class="report-panel-header">

            <div>

                <h2>
                    IP Pool Utilization
                </h2>

                <p>
                    Allocation and utilization across registered IP address pools.
                </p>

            </div>

        </div>


        {{-- TABLE --}}
        <div class="report-table-wrapper">

            <table class="report-table">

                <thead>

                    <tr>
                        <th>IP POOL</th>
                        <th>NETWORK</th>
                        <th>TOTAL</th>
                        <th>ALLOCATED</th>
                        <th>AVAILABLE</th>
                        <th>UTILIZATION</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse(collect($ipPools ?? []) as $row)

                        <tr>

                            {{-- IP POOL --}}
                            <td>
                                <strong>
                                    {{ $row->name ?? $row['name'] ?? '-' }}
                                </strong>
                            </td>

                            {{-- NETWORK --}}
                            <td>
                                <span class="report-code">
                                    {{ $row->network ?? $row['network'] ?? '-' }}
                                </span>
                            </td>

                            {{-- TOTAL --}}
                            <td>
                                {{ $row->total ?? $row['total'] ?? '-' }}
                            </td>

                            {{-- ALLOCATED --}}
                            <td>
                                {{ $row->allocated ?? $row['allocated'] ?? '-' }}
                            </td>

                            {{-- AVAILABLE --}}
                            <td>
                                {{ $row->available ?? $row['available'] ?? '-' }}
                            </td>

                            {{-- UTILIZATION --}}
                            <td>
                                {{ $row->utilization ?? $row['utilization'] ?? '-' }}
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="report-empty">
                                No IP pool data found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection
