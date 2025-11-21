<?php

namespace App\Imports;

use App\Models\Accounts\Finance\ActiveTaxPayerListFBRIncomeTax;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\Importable;

class ActiveTaxPayerListFBRIncomeTaxImport implements ToModel, WithHeadingRow, WithChunkReading
{
    use Importable;

    /**
     * @param array $row
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        return new ActiveTaxPayerListFBRIncomeTax([
            'sr_no' => $row['sr_no'],
            'ntn' => $row['ntn'],
            'name' => $row['name'],
            'business_name' => $row['business_name'],
        ]);
    }

    /**
     * Define the size of each chunk for processing
     * @return int
     */
    public function chunkSize(): int
    {
        return 1000; // Adjust based on your memory constraints
    }
}
