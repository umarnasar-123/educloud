<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Imports\UmsTaxRecordImport;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use NumberFormatter;


class UmsTaxRecordController extends Controller
{
    public function umsTaxRecordListing(Request $request){
        $record = DB::table('UMS_TAX_RECORD')->get();
        $project = DB::table('UMS_TAX_RECORD')->select('project')->distinct()->get();

        return view('ums_tax.tax_listing')->with(['record'=>$record, 'project'=>$project]);
    }

    public function editTaxRecord(Request $request){
        $id = $request->id;
        $record = DB::table('UMS_TAX_RECORD')->where('id',$id)->first();

        return view('ums_tax.edit_tax')->with(['record'=>$record]);
    }

    public function importTaxUpdate(Request $request){
        $id = $request->input('id');

        $post['emp_code'] = $request->input('emp_code');
        $post['employee_name'] = $request->input('employee_name');
        $post['designation'] = $request->input('designation');
        $post['cnic'] = $request->input('cnic');
        $post['city'] = $request->input('city');
        $post['project'] = $request->input('project');
        $post['faculty'] = $request->input('faculty');
        $post['department'] = $request->input('department');
        $post['ntn'] = $request->input('ntn');
        $post['tax_code'] = $request->input('tax_code');
        $post['years'] = $request->input('years');
        $post['on_account'] = $request->input('on_account');
        $post['tax_salary'] = $request->input('tax_salary');
        $post['deposit_Date'] = $request->input('deposit_Date');
        $post['cheque'] = $request->input('cheque');
        $post['bank'] = $request->input('bank');
        $post['tax_amount'] = $request->input('tax_amount');
        $post['cpr'] = $request->input('cpr');
        $post['psid'] = $request->input('psid');


        DB::table('UMS_TAX_RECORD')->where('id',$id)->update($post);

        return redirect('/umsTaxRecordListing')->with('status', 'Data Updated Successfully');
    }

    public function importExportTaxView()
    {
        return view('accounts.excel.import_tax');
    }

    public function importTax()
    {
        Excel::import(new UmsTaxRecordImport, request()->file('file'));

        return redirect()->back()->with('success', 'Data Imported Successfully');
    }

    public function viewTaxCertificate(Request $request)
    {
        $id = $request->id;
        $taxSum = 0;
        $tax_salary = 0;

        $query = DB::table('ums_tax_record')->select('*')->where('id',$id)->first();

        $date = date('d-M-Y');
        $sno = $query->years.' - '.$id;
        $name = $query->employee_name;
        $designation = $query->designation;
        $address = $query->address;
        $cnic = $query->cnic;
        $period = '01-Jul-' .date('Y', strtotime('-1 year')). ' to 30-Jun-'. date('Y');
        $section = $query->section;
        $onAccount = $query->on_account;
        $emp_code = $query->emp_code;
        $project = $query->project;
        $faculty = $query->faculty;
        $department = $query->department;


        $otherRec = DB::table('ums_tax_record')
            ->select('*')
            ->where('emp_code',$query->emp_code)
            ->orderByDesc('id')
            ->get();

        $rec = '<table border="0" width="100%" cellpadding="5">
                <tr>
                    <td style="border: 1px solid grey"><strong>Date of Deposit</strong></td>
                    <td style="border: 1px solid grey"><strong>SBP / NBP / Treasury</strong></td>
                    <td style="border: 1px solid grey"><strong>Branch / City</strong></td>
                    <td style="border: 1px solid grey"><strong>Tax Amount</strong></td>
                    <td style="border: 1px solid grey"><strong>Challan / Treasury No / CPR No</strong></td>
                </tr>';
        foreach ($otherRec as $row){

            $taxSum += $row->tax_amount;
            $tax_salary += $row->tax_salary;
            $rec .= '<tr>
                        <td style="border: 1px solid grey">'.date('d-M-Y', strtotime($row->deposit_date)).'</td>
                        <td style="border: 1px solid grey">'.$row->bank.'</td>
                        <td style="border: 1px solid grey">'.$row->city.'</td>
                        <td style="border: 1px solid grey">'.$row->tax_amount.'</td>
                        <td style="border: 1px solid grey">'.$row->cpr.'</td>
                    </tr>';
        }

        $rec .= '</table>';

        $data = [
            'date' => $date,
            'sno' => $sno,
            'taxSum' => number_format($taxSum),
            'taxSumInWords' => '',
            'name' => $name,
            'designation' => $designation,
            'address' => $address,
            'cnic' => $cnic,
            'period' => $period,
            'section' => $section,
            'onAccount' => $onAccount,
            'tax_salary' => number_format($tax_salary),
            'rec' => $rec,
            'emp_code' => $emp_code,
            'project' => $project,
            'faculty' => $faculty,
            'department' => $department

        ];

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('examination.templates.taxCertificate',$data)->setPaper('A4', 'portrait');

        return $pdf->stream('UMS-TAX-CERTIFICATE.pdf');
    }


    public function getFacultyTax(Request $request){
        $project = $request->input('project');

        $faculty = DB::table('UMS_TAX_RECORD')->select('faculty')->distinct()->where('project',$project)->get();

        $code = '<option value="">Select Faculty</option>';
        foreach ($faculty as $fac){
            $code .= '<option value="'.$fac->faculty.'">'.$fac->faculty.'</option>';
        }
        return $code;
    }

    public function getDepartmentTax(Request $request){
        $faculty = $request->input('faculty');

        $department = DB::table('UMS_TAX_RECORD')->select('department')->distinct()->where('faculty',$faculty)->get();

        $code = '<option value="">Select Department</option>';
        foreach ($department as $depart){
            $code .= '<option value="'.$depart->department.'">'.$depart->department.'</option>';
        }
        return $code;
    }


}
