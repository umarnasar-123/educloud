<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class BPVTemplate implements FromArray, WithHeadings
{
    /**
     * @return array
     */
    public function array(): array
    {
        // This method should return your data as an array
        return [

            // Add more data rows as needed
        ];
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        // This method defines the headings for your Excel sheet
        return [
            't_id',
            'payment_date',
        ];
    }
}
