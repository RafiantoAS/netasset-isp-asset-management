<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <title>Asset Lifecycle | NETASSET</title>

    <style>
        @page {
            margin: 28px 30px;
        }

        body {
            margin: 0;
            color: #1f3b5b;
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
        }

        .header {
            border-bottom: 2px solid #173b61;
            padding-bottom: 14px;
            margin-bottom: 18px;
        }

        .brand {
            color: #0d2d50;
            font-size: 19px;
            font-weight: bold;
        }

        .subtitle {
            margin-top: 4px;
            color: #70859c;
            font-size: 9px;
        }

        .report-title {
            margin-top: 18px;
            color: #102f51;
            font-size: 17px;
            font-weight: bold;
        }

        .description {
            margin-top: 5px;
            color: #70859c;
            font-size: 9px;
        }

        .meta {
            margin: 15px 0;
            padding: 10px;
            border: 1px solid #d8e2ec;
            background: #f7f9fb;
        }

        .meta-item {
            display: inline-block;
            width: 48%;
        }

        .meta-label {
            color: #70859c;
            font-size: 8px;
            text-transform: uppercase;
        }

        .meta-value {
            margin-top: 3px;
            color: #203f60;
            font-size: 9px;
        }

        .stats {
            width: 100%;
            margin-bottom: 20px;
            border-collapse: collapse;
        }

        .stats td {
            width: 25%;
            padding: 11px;
            border: 1px solid #d8e2ec;
            background: #ffffff;
        }

        .stat-label {
            color: #71869c;
            font-size: 8px;
            font-weight: bold;
        }

        .stat-value {
            margin-top: 5px;
            color: #102f51;
            font-size: 17px;
            font-weight: bold;
        }

        .section-title {
            margin-bottom: 8px;
            color: #102f51;
            font-size: 12px;
            font-weight: bold;
        }

        .section-subtitle {
            margin-bottom: 10px;
            color: #71869c;
            font-size: 8px;
        }

        table.lifecycle {
            width: 100%;
            border-collapse: collapse;
        }

        table.lifecycle th {
            padding: 8px 6px;
            border: 1px solid #d4dfe9;
            background: #eef3f7;
            color: #536d88;
            font-size: 7px;
            font-weight: bold;
            text-align: left;
        }

        table.lifecycle td {
            padding: 9px 6px;
            border: 1px solid #dce5ed;
            color: #294662;
            font-size: 8px;
        }

        .status {
            font-weight: bold;
        }

        .footer {
            margin-top: 20px;
            padding-top: 8px;
            border-top: 1px solid #d8e2ec;
            color: #8192a4;
            font-size: 7px;
        }
    </style>
</head>

<body>

    <div class="header">

        <div class="brand">
            NETASSET
        </div>

        <div class="subtitle">
            ISP Asset Management System
        </div>

        <div class="report-title">
            Asset Lifecycle
        </div>

        <div class="description">
            Review asset distribution across lifecycle and operational statuses.
        </div>

    </div>


    <div class="meta">

        <div class="meta-item">

            <div class="meta-label">
                Generated
            </div>

            <div class="meta-value">
                {{ now()->format('d M Y H:i') }}
            </div>

        </div>

        <div class="meta-item">

            <div class="meta-label">
                Report Type
            </div>

            <div class="meta-value">
                Asset Lifecycle
            </div>

        </div>

    </div>


    <table class="stats">

        <tr>

            <td>
                <div class="stat-label">
                    TOTAL ASSETS
                </div>

                <div class="stat-value">
                    {{ $totalAssets }}
                </div>
            </td>

            <td>
                <div class="stat-label">
                    ACTIVE
                </div>

                <div class="stat-value">
                    {{ $activeAssets }}
                </div>
            </td>

            <td>
                <div class="stat-label">
                    MAINTENANCE
                </div>

                <div class="stat-value">
                    {{ $maintenanceAssets }}
                </div>
            </td>

            <td>
                <div class="stat-label">
                    RETIRED
                </div>

                <div class="stat-value">
                    {{ $retiredAssets }}
                </div>
            </td>

        </tr>

    </table>


    <div class="section-title">
        Lifecycle Distribution
    </div>

    <div class="section-subtitle">
        Distribution of assets across lifecycle and operational statuses.
    </div>


    <table class="lifecycle">

        <thead>

            <tr>
                <th>STATUS</th>
                <th>ASSET COUNT</th>
                <th>PERCENTAGE</th>
            </tr>

        </thead>

        <tbody>

            <tr>
                <td class="status">
                    ACTIVE
                </td>

                <td>
                    {{ $activeAssets }}
                </td>

                <td>
                    {{ $totalAssets > 0
                        ? round(($activeAssets / $totalAssets) * 100, 1)
                        : 0
                    }}%
                </td>
            </tr>


            <tr>
                <td class="status">
                    MAINTENANCE
                </td>

                <td>
                    {{ $maintenanceAssets }}
                </td>

                <td>
                    {{ $totalAssets > 0
                        ? round(($maintenanceAssets / $totalAssets) * 100, 1)
                        : 0
                    }}%
                </td>
            </tr>


            <tr>
                <td class="status">
                    RETIRED
                </td>

                <td>
                    {{ $retiredAssets }}
                </td>

                <td>
                    {{ $totalAssets > 0
                        ? round(($retiredAssets / $totalAssets) * 100, 1)
                        : 0
                    }}%
                </td>
            </tr>

        </tbody>

    </table>


    <div class="footer">
        Generated by NETASSET · Asset Management System
    </div>

</body>

</html>