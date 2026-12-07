<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

/** Export generik: menerima dataset dari LaporanController::dataset() */
class LaporanExport implements FromArray, WithHeadings, ShouldAutoSize, WithStyles, WithTitle
{
    public function __construct(private array $data)
    {
    }

    public function array(): array
    {
        return $this->data['baris'];
    }

    public function headings(): array
    {
        return $this->data['kolom'];
    }

    public function title(): string
    {
        return mb_substr($this->data['judul'], 0, 30);
    }

    public function styles(Worksheet $sheet)
    {
        return [1 => ['font' => ['bold' => true]]];
    }
}
