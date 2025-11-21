<?php

namespace App\Http\Controllers\Accounts;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransactionVouchersController extends Controller
{
    public function transactionVouchers(){
        return view("accounts.transactions_vouchers.transactions_vouchers");
    }

    public function postinggg()
    {
        dd('test');
    }

    public function jvVouchers(){
        $projects = DB::table('projects')->select('*')->orderBy('project','ASC')->get();

        return view("accounts.jv.jv");
    }



    public function listVehicles(){
        $listVehicles = DB::table('university_vehicles')->select('*')->get();
        $listMaintenance = DB::table('university_vehicles_maintenance')->select('*')->get();

        return view("accounts.transactions_vouchers.vehicles_list")
            ->with(['listVehicles'=>$listVehicles,'listMaintenance'=>$listMaintenance]);
    }

    public function addVehicle(){
        return view("accounts.transactions_vouchers.add_vehicle");
    }

    public function saveVehicle(Request $request){
        $post['vehicle_reg_no'] = $request->vehicle_reg_no;
        $post['model'] = $request->model;
        $post['make'] = $request->make;
        $post['color'] = $request->color;
        $post['chassis_no'] = $request->chassis_no;
        $post['tax_paid_upto'] = $request->tax_paid_upto;
        $post['km_driven'] = $request->km_driven;

        DB::table('university_vehicles')->insert($post);

        return redirect('/list/vehicles')->with('status', 'Vehicle added successfully');
    }

    public function addVehicleMaintenance(){
        return view("accounts.transactions_vouchers.add_vehicle_maintenance");
    }

    public function saveVehicleMaintenance(Request $request){
        $post['vehicle_reg_no'] = $request->vehicle_reg_no;
        $post['transaction_date'] = $request->tdate;
        $post['type'] = $request->type;
        $post['maintenace_detail'] = $request->mdetail;
        $post['vender'] = $request->vendor;
        $post['driver_name'] = $request->driver;
        $post['amount'] = $request->amount;

        DB::table('university_vehicles_maintenance')->insert($post);

        return redirect('/list/vehicles')->with('status', 'Vehicle Maintenance added successfully');
    }

    public function vehicleMaintenanceReport(Request $request){
        $fDate = date('Y-M-d', strtotime($request->fDate));
        $tDate = date('Y-M-d', strtotime($request->tDate));
        $result = '';

        $query = DB::table('university_vehicles_maintenance')
            ->select('vehicle_reg_no','amount')
            ->whereBetween('transaction_date', [$fDate, $tDate])
            ->get();

        foreach ($query as $item) {
            $result .= '<tr>
                            <td>'.$item->vehicle_reg_no.'</td>
                            <td>'.$item->amount.'</td>
                        </tr>';
        }

        return $result;
    }

    public function vehicleMaintenanceDetailReport(Request $request){
        $f_Date = date('Y-M-d', strtotime($request->f_Date));
        $t_Date = date('Y-M-d', strtotime($request->t_Date));
        $result = '';
        $tAmount = 0;

        $query = DB::table('university_vehicles_maintenance')
            ->select('vehicle_reg_no')
            ->whereBetween('transaction_date', [$f_Date, $t_Date])
            ->groupBy('vehicle_reg_no')
            ->orderBy('vehicle_reg_no','Asc')
            ->get();


        foreach ($query as $table){
            $result .= '<h4 class="card-title">Vehicle Reg # '.$table->vehicle_reg_no.'</h4>
                            <table class="table color-bordered-table success-bordered-table">
                                <thead>
                                <tr>
                                    <th>Transaction Date</th>
                                    <th>Type</th>
                                    <th>Maintenance Detail</th>
                                    <th>Vendor</th>
                                    <th>Driver Name</th>
                                    <th>Amount</th>
                                </tr>
                                </thead>
                                <tbody>';

            $records = DB::table('university_vehicles_maintenance')
                ->select('*')
                ->where('vehicle_reg_no',$table->vehicle_reg_no)
                ->whereBetween('transaction_date', [$f_Date, $t_Date])
                ->get();
            $tAmount = 0;
            foreach ($records as $row) {

                $result .= '<tr>
                                <td>'.date('d-M-Y', strtotime($row->transaction_date)).'</td>
                                <td>'.$row->type.'</td>
                                <td>'.$row->maintenace_detail.'</td>
                                <td>'.$row->vender.'</td>
                                <td>'.$row->driver_name.'</td>
                                <td>'.$row->amount.'</td>
                            </tr>';

                $tAmount += $row->amount;
        }

            $result .=          '<tr>
                                    <td style="font-weight: 600;">Total Expense</td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td style="font-weight: 600;">'.$tAmount.'</td>
                                </tr>
                            </tbody>
                            </table>';
        }

        return $result;
    }

    public function linkPaymentVoucher(){
        $transactions_detail = DB::table('transactions_detail')
            ->select('transaction_id','pay_to')
            ->groupBy('transaction_id','pay_to')
            ->whereNotNull('pay_to')
            ->whereNotNull('dr')
            ->get();

        return view("accounts.transactions_vouchers.link_payment_voucher")->with(['transactions_detail'=>$transactions_detail]);
    }

    public function partyList(Request $request){
        /*$transactions_detail = DB::table('transactions_detail')
            ->select('transaction_id','pay_to')
            ->groupBy('transaction_id','pay_to')
            ->whereNotNull('pay_to')
            ->whereNotNull('dr')
            ->get();*/

        /*$transactions_detail = DB::table('transactions_detail')
            ->select('*')
            ->where('pay_to', 'LIKE', '%'.$request->input('term', '').'%')
            ->whereNotNull('pay_to')
            ->whereNotNull('dr')
            ->get();*/
        //DB::enableQueryLog();
        $transactions_detail = DB::table('transactions_detail')
            ->join('transactions', 'transactions_detail.transaction_id', '=', 'transactions.transaction_id')
            ->select('transactions_detail.transaction_id', 'transactions_detail.pay_to','transactions_detail.detail_account_id')
            ->where('transactions_detail.pay_to', 'LIKE', '%'.$request->input('term', '').'%')
            ->whereNotNull('transactions_detail.pay_to')
            ->whereNotNull('transactions_detail.dr')
            ->limit(10)
            ->get();


        //dd(DB::getQueryLog());
        $data = '';
        foreach ($transactions_detail as $td){
            $data .= '<li onclick="selectedParty(\''.$td->detail_account_id.'\',\''.$td->pay_to.'\');" style="cursor:pointer;">'.$td->pay_to.'</li>';
        }

       return $data;

        //return json_encode($transactions_detail);
    }

}
