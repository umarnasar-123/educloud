<?php

namespace App\Http\Controllers\Accounts;

use App\Exports\AccountsExport;
use App\Exports\TransactionExport;
use App\Http\Controllers\Controller;
use App\Models\Accounts\AccountImport;
use App\Models\Accounts\TransactionsDetailsImport;
use Illuminate\Http\Request;
use App\Imports\AccountsImport;
use App\Imports\TransactionImport;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class ExcelController extends Controller
{
    public function importExportView()
    {
        return view('accounts.excel.importing');
    }

    public function importView()
    {

        return view('accounts.excel.importtransaction');
    }

    public function import()
    {

        //Excel::import(new UsersImport,request()->file('file'));

        $ss = AccountImport::where('export_flag','=','2')->get();
        //dd($ss);
        foreach ($ss as $row) {
            //DB::statement("update transactions set export_flag = 0 where export_flag = 2 ");
        }

        Excel::import(new AccountsImport,request()->file('file'));

        //dd(request()->file('file'));

        return back();
    }

    public function importTransaction()
    {

        $ss = TransactionsDetailsImport::where('export_flag','=','2')->get();
//
//        foreach ($ss as $row) {
//            dd($row);
//            DB::statement("update transactions_detail set export_flag = 0 where export_flag = 2 ");
//        }
//dd('sd');
        Excel::import(new TransactionImport,request()->file('file'));

        return back();
    }

    public function export()
    {
        /*$ss = AccountImport::where('CREATION_DATE',date('y-M-d'))->get();

        dd($ss);*/

        /*$ss = AccountImport::where('export_flag','=','2')->get();
        foreach ($ss as $row) {
            DB::statement("update transactions set export_flag = 0 where export_flag = 2 ");
        }*/

        return Excel::download(new AccountsExport, 'entries.xlsx');

    }

    public function exportTransaction()
    {
        //dd('exportTransaction');
        return Excel::download(new TransactionExport, 'TransactionDetailEntries.xlsx');

    }

}
