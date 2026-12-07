<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class CalendarExcelExport implements FromArray, WithHeadings
{
    /**
     * @param  array<int, array<int, string>>  $rows
     */
    public function __construct(private readonly array $rows) {}

    public function array(): array
    {
        return $this->rows;
    }

    public function headings(): array
    {
        return ['Tanggal', 'Judul', 'Mata kuliah', 'Tenggat', 'Status'];
    }
}
