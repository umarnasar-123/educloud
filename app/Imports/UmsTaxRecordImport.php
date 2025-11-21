<?php

namespace App\Imports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use App\Models\UmsTaxRecord;

class UmsTaxRecordImport implements ToCollection
{
    /**
     * @param Collection $collection
     */
    public function collection(Collection $collection)
    {

        /*$data = TransactionsDetailsImport::latest('sno')->where('transaction_id', $collection[0][0])->first();
        $sno = $data->sno + 1;*/

        foreach ($collection as $row) {
            UmsTaxRecord::create([
                'EMPLOYEE_NAME' => $row[0],
                'EMP_CODE' => $row[1],
                'DESIGNATION' => $row[2],
                'ADDRESS' => $row[3],
                'YEARS' => $row[4],
                'PROJECT' => $row[5],
                'FACULTY' => $row[6],
                'DEPARTMENT' => $row[7],
                'NTN' => $row[8],
                'CNIC' => $row[9],
                'SECTION' => $row[10],
                'TAX_CODE' => $row[11],
                'ON_ACCOUNT' => $row[12],
                'TAX_SALARY' => $row[13],
                'DEPOSIT_DATE' => $row[14],
                'CHEQUE' => $row[15],
                'BANK' => $row[16],
                'CITY' => $row[17],
                'TAX_AMOUNT' => $row[18],
                'CPR' => $row[19],
                'PSID' => $row[20]
            ]);

            //$sno++;
        }
    }
}
