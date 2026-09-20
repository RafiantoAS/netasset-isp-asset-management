<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <title>Assets by Location | NETASSET</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #10233f;
            margin: 0;
            padding: 28px;
        }

        .header {
            margin-bottom: 24px;
        }

        .brand {
            font-size: 20px;
            font-weight: bold;
            letter-spacing: 0.5px;
        }

        .subtitle {
            font-size: 10px;
            color: #60758f;
            margin-top: 4px;
        }

        .report-title {
            margin-top: 24px;
            font-size: 22px;
            font-weight: bold;
        }

        .description {
            margin-top: 6px;
            color: #60758f;
        }

        .meta {
            margin-top: 20px;
            border: 1px solid #d7e1ec;
            padding: 12px 14px;
        }

        .meta-row {
            display: inline-block;
            margin-right: 40px;
        }

        .meta-label {
            font-size: 8px;
            color: #71849a;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .meta-value {
            font-weight: bold;
            margin-left: 6px;
        }

        .stats {
            width: 100%;
            margin-top: 18px;
            border: 1px solid #d7e1ec;
        }

        .stat {
            width: 25%;
            display: inline-block;
            padding: 14px;
            vertical-align: top;
        }

        .stat-label {
            font-size: 8px;
            color: #71849a;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .stat-value {
            display: block;
            margin-top: 5px;
            font-size: 20px;
            font-weight: bold;
        }

        .section {
            margin-top: 26px;
        }

        .section-title {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .section-description {
            color: #60758f;
            margin-bottom: 14px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            text-align: left;
            background: #f3f6f9;
            border-top: 1px solid #d7e1ec;
            border-bottom: 1px solid #d7e1ec;
            padding: 10px;
            font-size: 8px;
            color: #60758f;
            text-transform: uppercase;
        }

        td {
            padding: 11px 10px;
            border-bottom: 1px solid #e1e7ee;
        }

        .number {
            font-weight: bold;
        }

        .percentage {
            font-weight: bold;
        }

        .summary {
            border: 1px solid #d7e1ec;
            padding: 16px;
            margin-top: 10px;
        }

        .summary-value {
            font-size: 22px;
            font-weight: bold;
        }

        .summary-label {
            margin-top: 4px;
            color: #60758f;
        }

        .footer {
            margin-top: 30px;
            padding-top: 10px;
            border-top: 1px solid #d7e1ec;
            font-size: 8px;
            color: #71849a;
            text-align: right;
        }
    </style>
</head>

<body>

    {{-- HEADER --}}

    <div class="header">

        <div class="brand">
            NETASSET
        </div>

        <div class="subtitle">
            ISP ASSET MANAGEMENT
        </div>

        <div class="report-title">
            Assets by Location
        </div>

        <div class="description">
            Review asset distribution across registered network locations.
        </div>

    </div>


    {{-- META --}}

    <div class="meta">

        <div class="meta-row">

            <span class="meta-label">
                Generated
            </span>

            <span class="meta-value">
                {{ now()->format('d M Y H:i') }}
            </span>

        </div>


        <div class="meta-row">

            <span class="meta-label">
                Report Type
            </span>

            <span class="meta-value">
                Assets by Location
            </span>

        </div>

    </div>


    {{-- STATISTICS --}}

    <div class="stats">

        <div class="stat">

            <span class="stat-label">
                Total Assets
            </span>

            <span class="stat-value">
                {{ $totalAssets }}
            </span>

        </div>


        <div class="stat">

            <span class="stat-label">
                Locations
            </span>

            <span class="stat-value">
                {{ $totalLocations }}
            </span>

        </div>


        <div class="stat">

            <span class="stat-label">
                Assigned
            </span>

            <span class="stat-value">
                {{ $assignedAssets }}
            </span>

        </div>


        <div class="stat">

            <span class="stat-label">
                Unassigned
            </span>

            <span class="stat-value">
                {{ $unassignedAssets }}
            </span>

        </div>

    </div>


    {{-- LOCATION DISTRIBUTION --}}

    <div class="section">

        <div class="section-title">
            Asset Distribution by Location
        </div>

        <div class="section-description">
            Distribution of assets across registered network locations.
        </div>


        <table>

            <thead>

                <tr>
                    <th>Location</th>
                    <th>Asset Count</th>
                    <th>Percentage</th>
                </tr>

            </thead>


            <tbody>

                @forelse ($locations as $location)

                    @php
                        $percentage = $totalAssets > 0
                            ? round(
                                ($location->assets_count / $totalAssets) * 100,
                                1
                            )
                            : 0;
                    @endphp

                    <tr>

                        <td>
                            {{ $location->name }}
                        </td>

                        <td class="number">
                            {{ $location->assets_count }}
                        </td>

                        <td class="percentage">
                            {{ $percentage }}%
                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="3">
                            No locations found.
                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>


    {{-- UNASSIGNED --}}

    <div class="section">

        <div class="section-title">
            Unassigned Assets
        </div>

        <div class="section-description">
            Assets that are currently not associated with a network location.
        </div>


        <div class="summary">

            <div class="summary-value">
                {{ $unassignedAssets }}
            </div>

            <div class="summary-label">
                asset(s) without a location
            </div>

        </div>

    </div>


    <div class="footer">
        NETASSET — ISP Asset Management System
    </div>

</body>

</html>