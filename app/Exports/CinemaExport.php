<?php

namespace App\Exports;

use App\Models\Cinema;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class CinemaExport implements FromCollection, WithHeadings, WithMapping
{
    private int $rowNumber = 0;

    /**
     * Ambil data bioskop dari database
     */
    public function collection()
    {
        return Cinema::select('name', 'location')->get();
    }

    /**
     * Mapping tiap row sebelum diexport
     */
    public function map($cinema): array
    {
        $this->rowNumber++;

        return [
            $this->rowNumber,
            $cinema->name,
            $cinema->location,
        ];
    }

    /**
     * Judul kolom
     */
    public function headings(): array
    {
        return [
            'No',
            'Nama Bioskop',
            'Lokasi',
        ];
    }
}
