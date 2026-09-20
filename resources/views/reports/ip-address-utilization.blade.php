@extends('layouts.app')

@section('content')

<div class="report-page">

    {{-- REPORT HEADER --}}
    <div class="report-header">

        <div>
            <div class="report-eyebrow">
                REPORTS / IP ADDRESS UTILIZATION
            </div>

            <h1 class="report-title">
                IP Address Utilization
            </h1>

            <p class="report-description">
                Review IP allocation and utilization across registered IP pools.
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
        href="{{ route('reports.export.excel', ['report' => 'ip-address-utilization']) }}"
        class="report-btn report-btn-primary"
    >
        Export Excel
    </a>

    <a
        href="{{ route('reports.export.pdf', ['report' => 'ip-address-utilization']) }}"
        class="report-btn report-btn-pdf"
    >
        Export PDF
    </a>

</div>

    </div>


    {{-- REPORT META --}}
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


    {{-- REPORT STATS --}}
    <div class="report-stats">

        <div class="report-stat">

            <span class="report-stat-label">
                TOTAL IP ADDRESSES
            </span>

            <span class="report-stat-value">
                {{ $totalAddresses ?? 0 }}
            </span>

        </div>


        <div class="report-stat">

            <span class="report-stat-label">
                ALLOCATED
            </span>

            <span class="report-stat-value">
                {{ $allocatedAddresses ?? 0 }}
            </span>

        </div>


        <div class="report-stat">

            <span class="report-stat-label">
                AVAILABLE
            </span>

            <span class="report-stat-value">
                {{ $availableAddresses ?? 0 }}
            </span>

        </div>


        <div class="report-stat">

            <span class="report-stat-label">
                UTILIZATION
            </span>

            <span class="report-stat-value">
                {{ $utilizationPercentage ?? 0 }}
            </span>

        </div>

    </div>


    {{-- REPORT TABLE --}}
    <div class="report-panel">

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

                            <td>
                                <strong>
                                    {{ $row->name ?? $row['name'] ?? '-' }}
                                </strong>
                            </td>

                            <td>
                                <span class="report-code">
                                    {{ $row->network ?? $row['network'] ?? '-' }}
                                </span>
                            </td>

                            <td>
                                {{ $row->total ?? $row['total'] ?? '-' }}
                            </td>

                            <td>
                                {{ $row->allocated ?? $row['allocated'] ?? '-' }}
                            </td>

                            <td>
                                {{ $row->available ?? $row['available'] ?? '-' }}
                            </td>

                            <td>
                                {{ $row->utilization ?? $row['utilization'] ?? '-' }}
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td
                                colspan="6"
                                class="report-empty"
                            >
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