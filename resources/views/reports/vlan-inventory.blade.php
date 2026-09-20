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
                VLAN Inventory
            </h1>

            <p class="report-description">
                Review VLAN allocation, purpose, VRF and operational status.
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
        href="{{ route('reports.export.excel', ['report' => 'vlan-inventory']) }}" 
        class="report-btn report-btn-primary" 
    > 
        Export Excel 
    </a> 

    <a 
        href="{{ route('reports.export.pdf', ['report' => 'vlan-inventory']) }}" 
        class="report-btn report-btn-pdf" 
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
                VLAN Inventory
            </strong>
        </div>

    </div>


    {{-- =========================
         REPORT STATS
    ========================== --}}
    <div class="report-stats">

        <div class="report-stat">
            <span class="report-stat-label">
                TOTAL VLANS
            </span>

            <strong class="report-stat-value">
                {{ $totalVlans ?? 0 }}
            </strong>
        </div>

        <div class="report-stat">
            <span class="report-stat-label">
                ACTIVE
            </span>

            <strong class="report-stat-value">
                {{ $activeVlans ?? 0 }}
            </strong>
        </div>

        <div class="report-stat">
            <span class="report-stat-label">
                INACTIVE
            </span>

            <strong class="report-stat-value">
                {{ $inactiveVlans ?? 0 }}
            </strong>
        </div>

        <div class="report-stat">
            <span class="report-stat-label">
                VRFS
            </span>

            <strong class="report-stat-value">
                {{ $totalVrfs ?? 0 }}
            </strong>
        </div>

    </div>


    {{-- =========================
         VLAN TABLE
    ========================== --}}
    <div class="report-panel">

        <div class="report-panel-header">

            <div>
                <h2>
                    VLAN Inventory
                </h2>

                <p>
                    Registered VLANs and their operational configuration.
                </p>
            </div>

        </div>


        <div class="report-table-wrapper">

            <table class="report-table">

                <thead>
                    <tr>
                        <th>VLAN ID</th>
                        <th>NAME</th>
                        <th>PURPOSE</th>
                        <th>VRF</th>
                        <th>STATUS</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse(collect($vlans ?? []) as $row)

                        <tr>

                            <td>
                                <strong class="report-code">
                                    {{ $row->vlan_id ?? $row['vlan_id'] ?? '-' }}
                                </strong>
                            </td>

                            <td>
                                {{ $row->name ?? $row['name'] ?? '-' }}
                            </td>

                            <td>
                                {{ $row->purpose ?? $row['purpose'] ?? '-' }}
                            </td>

                            <td>
                                {{ $row->vrf ?? $row['vrf'] ?? '-' }}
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
                                No VLAN records found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection
