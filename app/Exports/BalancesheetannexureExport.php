<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithStyles;

class ExcelExport implements FromView, WithStyles
{
    protected $viewData;

    public function __construct($viewData)
    {
        $this->viewData = $viewData;
    }

    public function view(): View
    {
        return view('export', $this->viewData);
    }

    public function styles(Worksheet $sheet)
    {
        // Customize styles if needed
    }
}
