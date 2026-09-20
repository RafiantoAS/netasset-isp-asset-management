<?php

namespace App\Exports;

use App\Models\Asset;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class AssetInventoryExport implements FromCollection, WithHeadings, WithMapping
{
    /**
     * Data yang akan diekspor.
     */
    public function collection()
    {
        return Asset::with([
            'location',
            'provider',
        ])
            ->orderBy('asset_code')
            ->get();
    }

    /**
     * Header Excel.
     */
    public function headings(): array
    {
        return [
            'Asset Code',
            'Name',
            'Class',
            'Type',
            'Status',
            'Location',
            'Provider',
        ];
    }

    /**
     * Mapping data database ke kolom Excel.
     */
    public function map($asset): array
    {
        return [
            $asset->asset_code,
            $asset->name,
            ucfirst($asset->asset_class ?? '-'),
            $asset->asset_type ?? '-',
            ucfirst($asset->status ?? 'Unknown'),
            $asset->location->name ?? '-',
            $asset->provider->name ?? '-',
        ];
    }
}
