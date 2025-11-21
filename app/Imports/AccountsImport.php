<?php

namespace App\Imports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use App\Models\Accounts\AccountImport;
use App\Models\Accounts\TransactionsDetailsImport;

class AccountsImport implements ToCollection
{
    /**
     * @param Collection $collection
     */
    public function collection(Collection $rows)
    {
        $data = AccountImport::latest('transaction_id')->first();
        $TID = $data->transaction_id + 1;

        $data2 = AccountImport::latest('voucher_type_sno')->wherenotnull('voucher_type_sno')->first();
        $issued_voucher_no = $data2->voucher_type_sno + 1;
        //dd($data2,$issued_voucher_no);

        foreach ($rows as $row)
        {
            //dd($row);

            $transaction =  AccountImport::create([
                'EMP_ID' => $row[19],
                'PROJECT_ID' => $row[1],
                'TRANSACTION_ID' => $TID,
                'TRANSACTION_DATE' => $row[0],
                'VOUCHER_TYPE' => $row[2],
                'INVOICE_NO' => $row[3],
                'INVOICE_DATE' => $row[4],
                'VOUCHER_TYPE_SNO'=>$issued_voucher_no,
                'EXPORT_FLAG' => 2
            ]);

            TransactionsDetailsImport::create([
                'TRANSACTION_ID' => $TID,
                'DETAIL_ACCOUNT_ID' => $row[5],
                'DETAIL_NARRATION' => $row[8],
                'FACULTY_ID' => $row[6],
                'DEPARTMENT_ID' => $row[7],
                'DR' => $row[11],
                'CR' => '',
                'PAY_TO' => $row[9],
                'WITHHOLDING_TAX_ID' => $row[10],
                'CREATED_BY',
                'CREATION_DATE' => date('y-M-d')
            ]);

            TransactionsDetailsImport::create([
                'TRANSACTION_ID' => $TID,
                'DETAIL_ACCOUNT_ID' => $row[12],
                'DETAIL_NARRATION' => $row[15],
                'FACULTY_ID' => $row[13],
                'DEPARTMENT_ID' => $row[14],
                'DR' => '',
                'CR' => $row[18],
                'PAY_TO' => $row[16],
                'WITHHOLDING_TAX_ID' => $row[17],
                'CREATED_BY',
                'CREATION_DATE' => date('y-M-d')
            ]);

            $TID++;
            $issued_voucher_no++;
        }

        //return $rows;

    }

}
