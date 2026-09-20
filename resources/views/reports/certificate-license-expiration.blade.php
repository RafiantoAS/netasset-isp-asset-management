@extends('layouts.app')

@section('content')
<div class="report-page">

    {{-- REPORT HEADER --}}
    <div class="report-header">

        <div>
            <div class="report-eyebrow">
                Reports / Certificate & License Expiration
            </div>

            <h1 class="report-title">
                Certificate & License Expiration
            </h1>

            <p class="report-description">
                Monitor certificates and licenses approaching expiration.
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
    href="{{ route('reports.export.excel', ['report' => 'certificate-license-expiration']) }}" 
    class="report-btn report-btn-primary" 
> 
    Export Excel 
</a> 

<a 
    href="{{ route('reports.export.pdf', ['report' => 'certificate-license-expiration']) }}" 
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

            <strong class="report-meta-value">
                {{ now()->format('d M Y H:i') }}
            </strong>
        </div>

        <div>
            <span class="report-meta-label">
                REPORT TYPE
            </span>

            <strong class="report-meta-value">
                Certificate & License Expiration
            </strong>
        </div>

    </div>


    {{-- REPORT STATS --}}
    <div class="report-stats">

        <div class="report-stat">
            <span class="report-stat-label">
                TOTAL ITEMS
            </span>

            <strong class="report-stat-value">
                {{ $totalItems ?? 0 }}
            </strong>
        </div>


        <div class="report-stat">
            <span class="report-stat-label">
                EXPIRING SOON
            </span>

            <strong class="report-stat-value">
                {{ $expiringSoon ?? 0 }}
            </strong>
        </div>


        <div class="report-stat">
            <span class="report-stat-label">
                EXPIRED
            </span>

            <strong class="report-stat-value">
                {{ $expired ?? 0 }}
            </strong>
        </div>


        <div class="report-stat">
            <span class="report-stat-label">
                COMPLIANT
            </span>

            <strong class="report-stat-value">
                {{ $compliant ?? 0 }}
            </strong>
        </div>

    </div>


    {{-- REPORT TABLE PANEL --}}
    <div class="report-panel">

        <div class="report-panel-header">
            <div>
                <h2>
                    Expiration Monitoring
                </h2>

                <p>
                    Certificates and licenses requiring attention based on expiration date.
                </p>
            </div>
        </div>


        <div class="report-table-wrapper">

            <table class="report-table">

                <thead>
                    <tr>
                        <th>RESOURCE</th>
                        <th>TYPE</th>
                        <th>ISSUER / PROVIDER</th>
                        <th>EXPIRATION</th>
                        <th>STATUS</th>
                    </tr>
                </thead>


                <tbody>

                    @forelse(collect($items ?? []) as $row)

                        @php
                            $status = strtolower(
                                (string) data_get($row, 'status', 'unknown')
                            );

                            $statusClass = match ($status) {
                                'active', 'compliant' => 'report-status-active',
                                'expiring_soon', 'expiring soon', 'maintenance' => 'report-status-maintenance',
                                'expired', 'retired' => 'report-status-retired',
                                'available' => 'report-status-available',
                                default => 'report-status-unknown',
                            };
                        @endphp

                        <tr>

                            <td>
                                <strong>
                                    {{ data_get($row, 'name', '-') }}
                                </strong>
                            </td>

                            <td>
                                {{ data_get($row, 'type', '-') }}
                            </td>

                            <td>
                                {{ data_get($row, 'issuer', '-') }}
                            </td>

                            <td class="report-code">
                                {{ data_get($row, 'expires_at', '-') }}
                            </td>

                            <td>
                                <span class="report-status {{ $statusClass }}">
                                    {{ str_replace('_', ' ', ucfirst($status)) }}
                                </span>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td
                                colspan="5"
                                class="report-empty"
                            >
                                No expiration records found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>
@endsection
