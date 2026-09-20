<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <title>Asset Inventory | NETASSET</title>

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

        table.inventory {
            width: 100%;
            border-collapse: collapse;
        }

        table.inventory th {
            padding: 8px 6px;
            border: 1px solid #d4dfe9;
            background: #eef3f7;
            color: #536d88;
            font-size: 7px;
            font-weight: bold;
            text-align: left;
        }

        table.inventory td {
            padding: 8px 6px;
            border: 1px solid #dce5ed;
            color: #294662;
            font-size: 8px;
        }

        .code {
            font-family: DejaVu Sans Mono, monospace;
            font-size: 7px;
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
        <div class="brand">NETASSET</div>

        <div class="subtitle">
            ISP Asset Management System
        </div>

        <div class="report-title">
            Asset Inventory
        </div>

        <div class="description">
            Complete inventory of NETASSET physical and logical assets.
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
                Asset Inventory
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
        Asset Inventory
    </div>

    <div class="section-subtitle">
        Showing {{ $totalAssets }} asset(s)
    </div>


    <table class="inventory">

        <thead>
            <tr>
                <th>ASSET CODE</th>
                <th>NAME</th>
                <th>CLASS</th>
                <th>TYPE</th>
                <th>STATUS</th>
                <th>LOCATION</th>
                <th>PROVIDER</th>
            </tr>
        </thead>

        <tbody>

            @forelse ($assets as $asset)

                <tr>

                    <td>
                        <span class="code">
                            {{ $asset->asset_code }}
                        </span>
                    </td>

                    <td>
                        {{ $asset->name }}
                    </td>

                    <td>
                        {{ ucfirst($asset->asset_class ?? '-') }}
                    </td>

                    <td>
                        {{ $asset->asset_type ?? '-' }}
                    </td>

                    <td>
                        <span class="status">
                            {{ ucfirst($asset->status ?? 'Unknown') }}
                        </span>
                    </td>

                    <td>
                        {{ $asset->location->name ?? '-' }}
                    </td>

                    <td>
                        {{ $asset->provider->name ?? '-' }}
                    </td>

                </tr>

            @empty

                <tr>
                    <td colspan="7">
                        No assets found.
                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>


    <div class="footer">
        Generated by NETASSET · Asset Management System
    </div>

</body>
</html>
