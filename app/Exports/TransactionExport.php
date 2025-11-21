<?php

namespace App\Exports;

use App\Models\Accounts\TransactionsDetailsImport;
use Maatwebsite\Excel\Concerns\FromCollection;

class TransactionExport implements FromCollection
{
    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return TransactionsDetailsImport::where('export_flag', '=', '2')->get();
    }
}
