<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class ReportExport implements
    FromArray,
    WithHeadings,
    WithTitle,
    ShouldAutoSize
{
    protected array $headings;
    protected array $rows;
    protected string $title;

    public function __construct(
        array $headings,
        array $rows,
        string $title
    ) {
        $this->headings = $headings;
        $this->rows = $rows;
        $this->title = $title;
    }

    public function array(): array
    {
        return $this->rows;
    }

    public function headings(): array
    {
        return $this->headings;
    }

    public function title(): string
    {
        return $this->title;
    }
}
