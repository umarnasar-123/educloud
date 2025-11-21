<?php

namespace App\Imports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use App\Models\Accounts\TransactionsDetailsImport;

class TransactionImport implements ToCollection
{
    /**
     * @param Collection $collection
     */
    public function collection(Collection $collection)
    {

        $data = TransactionsDetailsImport::latest('sno')->where('transaction_id', $collection[0][0])->first();
        $sno = $data->sno + 1;

        foreach ($collection as $row) {

            TransactionsDetailsImport::create([
                'TRANSACTION_ID' => $row[0],
                'DETAIL_ACCOUNT_ID' => $row[1],
                'DETAIL_NARRATION' => $row[4],
                'FACULTY_ID' => $row[2],
                'DEPARTMENT_ID' => $row[3],
                'DR' => $row[7],
                'CR' => $row[8],
                'PAY_TO' => $row[5],
                'WITHHOLDING_TAX_ID' => $row[6],
                'CREATED_BY',
                'CREATION_DATE' => date('y-M-d'),
                'EXPORT_FLAG' => 2,
                'SNO' => $sno
            ]);

            $sno++;
        }
    }
}
