<?php

namespace App\Exports;

use App\Models\Asset;
use App\Models\Location;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class AssetsByLocationExport implements FromCollection, WithHeadings
{
    protected $locations;
    protected $totalAssets;
    protected $unassignedAssets;

    public function __construct()
    {
        $this->totalAssets = Asset::count();

        $this->unassignedAssets = Asset::whereNull('location_id')->count();

        $this->locations = Location::query()
            ->withCount('assets')
            ->orderBy('name')
            ->get();
    }

    public function collection()
    {
        return $this->locations->map(function ($location) {
            $percentage = $this->totalAssets > 0
                ? round(
                    ($location->assets_count / $this->totalAssets) * 100,
                    1
                ) . '%'
                : '0%';

            return [
                $location->name,
                $location->assets_count,
                $percentage,
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Location',
            'Asset Count',
            'Percentage',
        ];
    }
}
