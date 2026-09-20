<?php

namespace App\Exports;

use App\Models\Asset;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class AssetLifecycleExport implements FromCollection, WithHeadings
{
    protected $assets;

    public function __construct()
    {
        $this->assets = Asset::query()
            ->get();
    }

    public function collection()
    {
        $total = $this->assets->count();

        return collect([
            [
                'Active',
                $this->assets->where('status', 'active')->count(),
                $total > 0
                    ? round(
                        ($this->assets->where('status', 'active')->count() / $total) * 100,
                        1
                    ) . '%'
                    : '0%',
            ],
            [
                'Maintenance',
                $this->assets->where('status', 'maintenance')->count(),
                $total > 0
                    ? round(
                        ($this->assets->where('status', 'maintenance')->count() / $total) * 100,
                        1
                    ) . '%'
                    : '0%',
            ],
            [
                'Retired',
                $this->assets->where('status', 'retired')->count(),
                $total > 0
                    ? round(
                        ($this->assets->where('status', 'retired')->count() / $total) * 100,
                        1
                    ) . '%'
                    : '0%',
            ],
        ]);
    }

    public function headings(): array
    {
        return [
            'Status',
            'Asset Count',
            'Percentage',
        ];
    }
}
