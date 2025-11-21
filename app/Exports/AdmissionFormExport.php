<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\FromCollection;

class AdmissionFormExport implements FromCollection, WithHeadings
{
    /**
    * @return \Illuminate\Support\Collection
    */
    protected $query;

    public function __construct(Collection $query)
    {
        $this->query = $query;
    }

    public function collection()
    {
        return $this->query;
    }

    public function headings(): array
    {
        return [
            'Inquiry Date',
            'Student Name',
            'Father Name',
            'Cell No',
            'Student email',
            'Law Admission Test',
            'Inquiry id',
            'Verification Code',
            'Cnic',
            '',
            'Project',
            'Faculty',
            'Program',
            'Voucher Status',
            'Test Center',
            'Test Time',
            'Offer Type',
            'Last Updated',
            'Student Province',
            'Student Address',
            'Print',

            // Add more column names as needed
        ];
    }
}
