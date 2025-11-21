<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\FromCollection;

class allStudentsExport implements FromCollection, WithHeadings
{
    /**
     * @return \Illuminate\Support\Collection
     */
    protected $std_list;

    public function __construct(Collection $std_list)
    {
        //dd('check1');
        //dd($std_list);
        $this->std_list = $std_list;
    }

    public function collection()
    {
        //dd('check');
        return $this->std_list;
    }

    public function headings(): array
    {
        return [

            'Student Id',
            'Student Name',
            'Father Name',
            'Father Cell No',
            'Email',
            'Cell No',
            'Section',
            'Dob',
            'Admission Date',
            'Gender',
            'Nationality',
            'Father Nic',
            'Guardian Nic',
            'Reg No',
            'Class Code',
            'Balance',
            'Permanent Address',
            'Student Nic',
            'Project',
            'Faculty',
            'Program',
            'Status',

            // Add more column names as needed
        ];
    }
}
