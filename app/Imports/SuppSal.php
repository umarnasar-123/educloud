<?php

namespace App\Imports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use App\Models\SuppSalary;


class SuppSal implements ToCollection
{
    /**
    * @param Collection $collection
    */
    public function collection(Collection $collection)
    {
        foreach ($collection as $key => $row) {
            // Skip the first row (headers)
            if ($key == 0) {
                continue;
            }
           // dd($row, date('d-M-Y',strtotime($row[1])));
            SuppSalary::create([
                'EMP_CODE' => $row[0],
                'SAL_FOR' => $row[1],
                'SAL_PAID_MNTH' =>$row[2],
                'FRDATE' => $row[3],
                'TODATE' => $row[4],
                'GRSAL' => $row[5],
                'SUPAMT' => $row[6],
                'REMARKS' => $row[7],
                'TYPE' => $row[8]
            ]);
        }

    }


}
