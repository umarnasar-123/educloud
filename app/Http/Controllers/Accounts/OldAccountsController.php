<?php

namespace App\Http\Controllers\Accounts;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Pagination\LengthAwarePaginator;

class OldAccountsController extends Controller
{
    public function studentTranUpdateInsert(Request $request){

//       $data=DB::select("SELECT
//    CASE
//        WHEN transaction_date >= TO_DATE('01-Jul-' || EXTRACT(YEAR FROM SYSDATE), 'DD-Mon-YYYY')
//             AND SYSDATE > TO_DATE('30-Jun-' || EXTRACT(YEAR FROM SYSDATE), 'DD-Mon-YYYY')
//        THEN transaction_id  -- Show transaction_id if date conditions are met
//        ELSE NULL
//    END AS transaction_id,
//    ROWIDTOCHAR(rowid) id,
//    transaction_date,
//    student_id,
//    voucher_type,
//    issued_voucher_no AS voucher_no,
//    period_name,
//    (SELECT SUM(NVL(dr, 0))
//     FROM transactions_detail
//     WHERE transaction_id = transactions.transaction_id) AS Debit,
//    (SELECT SUM(NVL(cr, 0))
//     FROM transactions_detail
//     WHERE transaction_id = transactions.transaction_id) AS Credit
//FROM transactions");

//        $data = DB::table('transactions')
//            ->selectRaw("
//        CASE
//            WHEN transaction_date >= TO_DATE('01-Jul-' || EXTRACT(YEAR FROM SYSDATE), 'DD-Mon-YYYY')
//                 AND SYSDATE > TO_DATE('30-Jun-' || EXTRACT(YEAR FROM SYSDATE), 'DD-Mon-YYYY')
//            THEN transaction_id
//            ELSE NULL
//        END AS transaction_id,
//        ROWIDTOCHAR(rowid) AS id,
//        transaction_date,
//        student_id,
//        voucher_type,
//        issued_voucher_no AS voucher_no,
//        period_name,
//        (SELECT SUM(NVL(dr, 0))
//         FROM transactions_detail
//         WHERE transaction_id = transactions.transaction_id) AS Debit,
//        (SELECT SUM(NVL(cr, 0))
//         FROM transactions_detail
//         WHERE transaction_id = transactions.transaction_id) AS Credit
//    ")
//            ->paginate(10); // Paginate with 10 records per page



        /*$sql = "
    SELECT
        CASE
            WHEN transaction_date >= TO_DATE('01-Jul-' || EXTRACT(YEAR FROM SYSDATE), 'DD-Mon-YYYY')
                 AND SYSDATE > TO_DATE('30-Jun-' || EXTRACT(YEAR FROM SYSDATE), 'DD-Mon-YYYY')
            THEN transaction_id
            ELSE NULL
        END AS transaction_id,
        ROWIDTOCHAR(rowid) AS id,
        transaction_date,
        student_id,
        voucher_type,
        issued_voucher_no AS voucher_no,
        period_name,
        (SELECT SUM(NVL(dr, 0))
         FROM transactions_detail
         WHERE transaction_id = transactions.transaction_id) AS Debit,
        (SELECT SUM(NVL(cr, 0))
         FROM transactions_detail
         WHERE transaction_id = transactions.transaction_id) AS Credit
    FROM transactions";

        $transactions = DB::select($sql);*/

// Paginate manually
       /* $perPage = 10;
        $currentPage = request()->get('page', 1); // Get current page from request
        $transactionsPaginated = new \Illuminate\Pagination\LengthAwarePaginator(
            array_slice($transactions, ($currentPage - 1) * $perPage, $perPage),
            count($transactions),
            $perPage,
            $currentPage,
            ['path' => request()->url()]
        );*/

        //return view('accounts.old_accounts.students_transactions_update_insert', compact('transactions'));
//
//       dd($data);
       //return view("accounts.old_accounts.students_transactions_update_insert");


        // Define the page size
        $pageSize = $request->input('page_size', 10); // Default to 10 rows per page
        $currentPage = $request->input('page', 1); // Default to the first page

        // Calculate the starting row for pagination
        $startRow = ($currentPage - 1) * $pageSize + 1;
        $endRow = $currentPage * $pageSize;

        // The raw SQL query with pagination logic
        $query = "
        WITH PaginatedTransactions AS (
            SELECT
                CASE
                    WHEN transaction_date >= TO_DATE('01-Jul-' || EXTRACT(YEAR FROM SYSDATE), 'DD-Mon-YYYY')
                         AND SYSDATE > TO_DATE('30-Jun-' || EXTRACT(YEAR FROM SYSDATE), 'DD-Mon-YYYY')
                    THEN transaction_id
                    ELSE NULL
                END AS transaction_id,
                ROWIDTOCHAR(rowid) AS id,
                transaction_date,
                student_id,
                voucher_type,
                issued_voucher_no AS voucher_no,
                period_name,
                (SELECT SUM(NVL(dr, 0))
                 FROM transactions_detail
                 WHERE transaction_id = transactions.transaction_id) AS Debit,
                (SELECT SUM(NVL(cr, 0))
                 FROM transactions_detail
                 WHERE transaction_id = transactions.transaction_id) AS Credit,
                ROW_NUMBER() OVER (ORDER BY transaction_date DESC) AS row_num
            FROM transactions
        )
        SELECT *
        FROM PaginatedTransactions
        WHERE row_num BETWEEN :start_row AND :end_row
    ";

        // Execute the query with bindings
        $results = DB::select($query, [
            'start_row' => $startRow,
            'end_row' => $endRow,
        ]);
//dd($results);
        // Total count query for pagination
        $countQuery = "
        SELECT COUNT(*) AS total
        FROM transactions
    ";
        $totalCount = DB::selectOne($countQuery)->total;

        // Create a LengthAwarePaginator instance
        $paginator = new LengthAwarePaginator(
            $results, // Items for the current page
            $totalCount, // Total items
            $pageSize, // Items per page
            $currentPage, // Current page
            [
                'path' => $request->url(), // Current URL
                'query' => $request->query(), // Query parameters
            ]
        );

        // Return paginated results as JSON (or view)
        //return response()->json($paginator);

        return view('accounts.old_accounts.students_transactions_update_insert', compact('paginator'));


    }


    public function studentTranVoucherDetails(Request $request){
        $input=$request->all();
      // dd($input['voucher_no']);

       $std_data=DB::select("select
rowidtochar(rowid) id,
student_id,
bank_id,
issue_date,
due_date,
voucher_no,
sno,
detail_account_id,
amount,
status,
class_code_id,
general_remarks,
entry_user,
ledger_type,
instrument_no
from student_bank_voucher_detail
where voucher_no= '".$input['voucher_no']."' ");

//dd($std_data);
       return view("accounts.old_accounts.voucher_open")->with(['std_data'=>$std_data]);

    }






















}
