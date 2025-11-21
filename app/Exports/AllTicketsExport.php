<?php
namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class AllTicketsExport implements FromArray, WithHeadings
{
    protected $tickets;

    public function __construct(array $tickets)
    {
        $this->tickets = $tickets;
    }

    public function array(): array
    {
        return $this->tickets;
    }

    public function headings(): array
    {
        return [
            'ticket_no',
            'Student ID',
            'Student Name',
            'Description',
            'Department',
            'Ticket Date',
            'Ticket Time',
            'Ticket Status',
        ];
    }
}
