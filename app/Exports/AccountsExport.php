<?php

namespace App\Exports;

use App\Models\Accounts\AccountImport;
use Maatwebsite\Excel\Concerns\FromCollection;
use Illuminate\Support\Facades\DB;

class AccountsExport implements FromCollection
{
    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        //return AccountImport::where('CREATION_DATE',date('d-M-y'))->get();
        //$ss = AccountImport::where('CREATION_DATE',date('d-M-y'))->get();

        //$datetoday=date('y-m-d');
        //        $ss = AccountImport::where('CREATION_DATE', 'like', '%'.$datetoday.'%')->where('export_flag','=','1')->limit(2)->get();
        //        $ss = DB::select("select * from transactions where  CREATION_DATE like '%$datetoday%'");

        return AccountImport::where('export_flag', '=', '2')->get();
    }
}
