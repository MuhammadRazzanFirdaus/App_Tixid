<?php

namespace App\Exports;

use App\Models\Schedule;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;

class ScheduleExport implements FromCollection, WithHeadings, WithMapping
{
    private int $rowNumber = 0;
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Schedule::all();
    }

    public function headings() : array
    {
        return ['No', 'Nama Bioskop', 'Nama Film', 'Durasi', 'Harga Tiket'];
    }

    public function map($schedule) : array
    {
        $this->rowNumber++;

        return[
            $this->rowNumber,
            $schedule->cinema->name,
            $schedule->movie->title,
            $schedule->hours,
            'Rp ' . number_format($schedule->price, 0, ',', '.'),
        ];
    }
}
