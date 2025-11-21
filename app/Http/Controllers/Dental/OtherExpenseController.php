<?php

namespace App\Http\Controllers\Dental;

use App\Http\Controllers\Controller;

use App\Models\Dental\HospitalPatient;
use App\Models\Dental\HospitalTreatmentsList;
use App\Models\Dental\Transaction;
use App\Models\Dental\HospitalOtherExpense;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class OtherExpenseController extends Controller
{
    public function create()
    {
        return view("dental.other_expense.create_other_expense");
    }

    public function store(Request $request)
    {
        $userprofile = $request->session()->get('userinfo');
        $todayDate = Carbon::now()->format('Y-m-d');

        //GET EMPLOYEE CODE
        $data = Transaction::latest('transaction_id')->first();
        $tesla = $data->transaction_id + 1;
        $validator = Validator::make($request->all(), [
            //            'name' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            dd("error");
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        } else {

            $dob    = Carbon::parse($request->dob)->format('Y-m-d');
            $hospital_other_expenses = HospitalOtherExpense::create(
                [
                    'expense_amount' => $request->expense_amount,
                    'expense_name' => $request->expense_name,
                    'expense_description' => $request->expense_description,
                    'ttransaction_status' => 'Paid',
                    'transaction_date' => $request->transaction_date,
                    'tranaction_id' => $tesla,
                    'entry_user' => $userprofile->emp_id
                ]
            );

            return redirect()->back()->with('success', 'Other Expense Created Successfully');
        }
    }
}
