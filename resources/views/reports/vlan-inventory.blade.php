
@extends('layouts.app')

@section('title', 'VLAN Inventory | NETASSET')

{{-- =========================================================
     REPORT HEADER
========================================================= --}}

@section('breadcrumb')
    <span>Reports</span>
    <span class="breadcrumb-separator">/</span>
    <span>VLAN Inventory</span>
@endsection

@section('topbar_title')
    VLAN Inventory
@endsection

@section('topbar_subtitle')
    Review VLAN allocation, purpose, VRF and operational status.
@endsection

@section('topbar_actions')
    <a
        href="{{ route('reports.index') }}"
        class="topbar-action-secondary"
    >
        ← Back to Reports
    </a>

    <a
        href="{{ route('reports.export.excel', ['report' => 'vlan-inventory']) }}"
        class="topbar-action-primary"
    >
        Export Excel
    </a>

    <a
        href="{{ route('reports.export.pdf', ['report' => 'vlan-inventory']) }}"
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


    {{-- =====================================================
         REPORT STATISTICS
    ====================================================== --}}

    <div class="report-stats">

        {{-- TOTAL VLANS --}}
        <div class="report-stat">

            <span class="report-stat-label">
                TOTAL VLANS
            </span>

            <strong class="report-stat-value">
                {{ $totalVlans ?? 0 }}
            </strong>

        </div>


        {{-- ACTIVE --}}
        <div class="report-stat">

            <span class="report-stat-label">
                ACTIVE
            </span>

            <strong class="report-stat-value">
                {{ $activeVlans ?? 0 }}
            </strong>

        </div>


        {{-- INACTIVE --}}
        <div class="report-stat">

            <span class="report-stat-label">
                INACTIVE
            </span>

            <strong class="report-stat-value">
                {{ $inactiveVlans ?? 0 }}
            </strong>

        </div>


        {{-- VRFS --}}
        <div class="report-stat">

            <span class="report-stat-label">
                VRFS
            </span>

            <strong class="report-stat-value">
                {{ $totalVrfs ?? 0 }}
            </strong>

        </div>

    </div>


    {{-- =====================================================
         VLAN INVENTORY TABLE
    ====================================================== --}}

    <div class="report-panel">

        {{-- PANEL HEADER --}}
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


        {{-- TABLE --}}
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

                            {{-- VLAN ID --}}
                            <td>
                                <strong class="report-code">
                                    {{ $row->vlan_id ?? $row['vlan_id'] ?? '-' }}
                                </strong>
                            </td>

                            {{-- NAME --}}
                            <td>
                                {{ $row->name ?? $row['name'] ?? '-' }}
                            </td>

                            {{-- PURPOSE --}}
                            <td>
                                {{ $row->purpose ?? $row['purpose'] ?? '-' }}
                            </td>

                            {{-- VRF --}}
                            <td>
                                {{ $row->vrf ?? $row['vrf'] ?? '-' }}
                            </td>

                            {{-- STATUS --}}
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
                            <td colspan="5" class="report-empty">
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
