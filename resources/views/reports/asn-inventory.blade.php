@extends('layouts.app')

@section('content')

<div class="report-page">

    {{-- =========================
         REPORT HEADER
    ========================== --}}
    <div class="report-header">

        <div>
            <div class="report-eyebrow">
                NETWORK RESOURCES
            </div>

            <h1 class="report-title">
                ASN Inventory
            </h1>

            <p class="report-description">
                Review registered autonomous system numbers and ownership.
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
    href="{{ route('reports.export.excel', ['report' => 'asn-inventory']) }}" 
    class="report-btn report-btn-primary" 
>
    Export Excel 
</a> 

<a 
    href="{{ route('reports.export.pdf', ['report' => 'asn-inventory']) }}" 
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
                ASN Inventory
            </strong>
        </div>

    </div>


    {{-- =========================
         REPORT STATS
    ========================== --}}
    <div class="report-stats">

        <div class="report-stat">
            <span class="report-stat-label">
                TOTAL ASNS
            </span>

            <strong class="report-stat-value">
                {{ $totalAsns ?? 0 }}
            </strong>
        </div>

        <div class="report-stat">
            <span class="report-stat-label">
                ACTIVE
            </span>

            <strong class="report-stat-value">
                {{ $activeAsns ?? 0 }}
            </strong>
        </div>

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
                CUSTOMERS
            </span>

            <strong class="report-stat-value">
                {{ $totalCustomers ?? 0 }}
            </strong>
        </div>

    </div>


    {{-- =========================
         ASN TABLE
    ========================== --}}
    <div class="report-panel">

        <div class="report-panel-header">

            <div>
                <h2>
                    Registered Autonomous Systems
                </h2>

                <p>
                    ASN ownership and operational information across the network.
                </p>
            </div>

        </div>


        <div class="report-table-wrapper">

            <table class="report-table">

                <thead>
                    <tr>
                        <th>ASN</th>
                        <th>NAME</th>
                        <th>OWNER</th>
                        <th>REGISTRY</th>
                        <th>STATUS</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse(collect($asns ?? []) as $row)

                        <tr>

                            <td>
                                <strong class="report-code">
                                    {{ $row->asn ?? $row['asn'] ?? '-' }}
                                </strong>
                            </td>

                            <td>
                                {{ $row->name ?? $row['name'] ?? '-' }}
                            </td>

                            <td>
                                {{ $row->owner ?? $row['owner'] ?? '-' }}
                            </td>

                            <td>
                                {{ $row->registry ?? $row['registry'] ?? '-' }}
                            </td>

                            <td>

                                @php
                                    $status = strtolower(
                                        $row->status
                                        ?? $row['status']
                                        ?? 'unknown'
                                    );
                                @endphp

                                <span
                                    class="report-status
                                        {{ match($status) {
                                            'active' => 'report-status-active',
                                            'maintenance' => 'report-status-maintenance',
                                            'retired' => 'report-status-retired',
                                            'available' => 'report-status-available',
                                            default => 'report-status-unknown'
                                        } }}"
                                >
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
                                No ASN records found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection
