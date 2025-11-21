<?php

namespace App\Imports;

use Maatwebsite\Excel\Concerns\ToModel;
use App\Models\Accounts\Finance\AccountBanksStatement;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class AccountBankStatementImport  implements ToModel, WithHeadingRow
{
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        return new AccountBanksStatement([
            'assign_company' => $row['assign_company'],
            'assign_bank_branch' => $row['assign_bank_branch'],
            'assign_bank_account' => $row['assign_bank_account'],
            'transaction_date' => $row['transaction_date'],
            'value_date' => $row['value_date'],
            'instrument_no' => $row['instrument_no'],
            'document_no' => $row['document_no'],
            'pv_no' => $row['pv_no'],
            'post_instrument_no' => $row['post_instrument_no'],
            'dr' => $row['dr'],
            'cr' => $row['cr'],
            'descriptions' => $row['descriptions']
        ]);
    }
}
