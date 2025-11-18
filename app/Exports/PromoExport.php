<?php

namespace App\Exports;

use App\Models\Promo;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class PromoExport implements FromCollection, WithHeadings, WithMapping
{
    private $rowNumber = 0;

    /**
     * Ambil data dari model Promo
     */
    public function collection()
    {
        return Promo::select('promo_code', 'type', 'discount')->get();
    }

    /**
     * Atur mapping data per row
     */
    public function map($promo): array
    {
        $this->rowNumber++;

        $potongan = '';
        if ($promo->type === 'rupiah') {
            $potongan = 'Rp. ' . number_format($promo->discount, 0, ',', '.');
        } else {
            $potongan = $promo->discount . '%';
        }

        return [
            $this->rowNumber,
            $promo->promo_code,
            $potongan,
        ];
    }

    /**
     * Header kolom di Excel
     */
    public function headings(): array
    {
        return [
            'No',
            'Kode Promo',
            'Total Potongan',
        ];
    }
}
