<?php

namespace App\Http\Controllers\Accounts\Transport;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Validator;
use App\Models\Accounts\Transport\RouteNumber;
use App\Models\Accounts\Transport\MaintainRoute;
use App\Models\Accounts\Transport\TransportType;
use App\Models\Accounts\Transport\HeadOfTransport;
use App\Models\Accounts\Transport\MaintainVehicle;
use App\Models\Accounts\Transport\TransportNature;
use App\Models\Accounts\Transport\TransportAgreement;
use App\Models\Accounts\Transport\AssignRouteNumberTo;
use App\Models\Accounts\Transport\SetStaffVehiclePickDrop;
use App\Models\Accounts\Transport\AssignEmployeesGradeVehicle;
use PDF;
use Webklex\PDFMerger\Facades\PDFMergerFacade as PDFMerger;

class TransportController extends Controller
{

    //*************************************** Create Head Of Transport *************************************** //


    public function headofTransportList()
    {
        $data_list = DB::table('tr_head_of_transport')->where('status', 'Active')->orderby('id', 'DESC')->get();

        return view('accounts.transport.head_of_transport.headofTransportList', compact('data_list'));
    }


    public function headofTransportForm(Request $request)
    {
        $companies = DB::table('acc_companies')->select('*')->get();
        $data_list = DB::table('tr_head_of_transport')->where('status', 'Active')->orderby('id', 'DESC')->get();

        return view('accounts.transport.head_of_transport.headofTransportForm', compact('data_list', 'companies'));
    }

    public function headofTransportPDF(Request $request)
    {
        $userprofile = $request->session()->get('userinfo');
        $companies = DB::table('acc_companies')->select('*')->get();

        $data_list = DB::table('tr_head_of_transport')->where('status', 'Active')->orderBy('id', 'DESC')->take(1)->get();

        $data = [
            'data_list' => $data_list,
            'userprofile' => $userprofile,
            'companies' => $companies
        ];

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('accounts.transport.head_of_transport.headofTransportPDF', $data)->setPaper('a4', 'landscape');

        return $pdf->download('headoftransport.pdf');
    }

    // public function headofTransportPDF(Request $request)
    // {
    //     $data_list = DB::table('tr_head_of_transport')->where('status', 'Active')->orderBy('id', 'DESC')->take(1)->get();

    //     //AR
    //     //***SET HEADER***
    //     $userprofile = session()->get('userinfo');
    //     $login_username = $userprofile->emp_name;
    //     $data = [];

    //     $project_name_title = "HAMDARD UNIVERSITY";


    //     PDF::setHeaderCallback(function ($pdf) use ($login_username) {

    //         PDF::SetFont('times', '', 9);
    //         PDF::Text(226, 20, "From the Desk of");
    //         PDF::SetFont('times', 'B', 9);
    //         PDF::Text(250, 20, $login_username);

    //         // Set font
    //         $userutl = url("/public/assets/images/payslip-logo.jpg");
    //         PDF::Image($userutl, 85, 0, 25, 25, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);
    //         PDF::SetXY(0, 0);

    //         PDF::SetFont('times', 'B', 15);
    //         PDF::Text(136, 31, "HOT Report");
    //         // PDF::line(130, 36, 150, 36);

    //         PDF::SetFont('times', 'B', 10);
    //         // PDF::Text(109, 28, "Period From " . date('d-M-Y', strtotime($from_date)) . " To " . date('d-M-Y', strtotime($to_date)) . "");

    //         PDF::SetFont('times', '', 9);
    //         PDF::Text(265, 6, " " . date('D d M Y') . "");

    //         PDF::SetFont('times', '', 9);
    //         PDF::Text(270, 10, "(" . date('h:m a') . ")");

    //         PDF::SetFont('times', 'B', 8);
    //         $tbl = '<table border="1">
    //         <tr>
    //             <th align="center" bgcolor="#CCCCCC" width="110px"><br><br>Company</th>
    //             <th align="center" bgcolor="#CCCCCC" width="110px"><br><br>Head Of Transport Cdoe</th>
    //             <th align="center" bgcolor="#CCCCCC" width="110px"><br><br>Head Of Transport Title</th>
    //         </tr>';
    //         $tbl .= '</table>';
    //         $pdf->SetXY(5, 60);
    //         $pdf->writeHTMLCell(295, 0, 9.5, 40, $tbl, 0, 0, 0, true, 'C', true);

    //         $pdf->SetY(-500);
    //         $pdf->SetFont('helvetica', 'I', 8);
    //         PDF::Cell(560, 8, 'Page ' . $pdf->getAliasNumPage() . '/' . $pdf->getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');
    //     });

    //     //***SET Footer***
    //     PDF::setFooterCallback(function ($pdf) {

    //         // Position at 15 mm from bottom
    //         $pdf->SetY(-15);
    //         // Set font
    //         $pdf->SetFont('helvetica', 'I', 8);
    //         // Page number
    //         $style28 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
    //         PDF::line(5, 285, 40, 285, $style28);

    //         PDF::SetFont('helvetica', 'R', 9);
    //         PDF::Text(11, 287, "Checked By");

    //         $style29 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
    //         PDF::line(65, 285, 100, 285, $style29);

    //         PDF::SetFont('helvetica', 'R', 9);
    //         PDF::Text(73, 287, "Prepared By");

    //         $style31 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
    //         PDF::line(125, 285, 160, 285, $style31);

    //         PDF::SetFont('helvetica', 'R', 9);
    //         PDF::Text(135, 287, "Verified By");

    //         $style16 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
    //         PDF::line(175, 285, 209, 285, $style16);

    //         PDF::SetFont('helvetica', 'R', 9);
    //         PDF::Text(190, 287, "Auditor");
    //     });

    //     PDF::SetAuthor('HAMDARD UNIVERSITY');
    //     PDF::SetTitle('List Report');
    //     PDF::SetSubject('List Report');
    //     PDF::SetKeywords('TCPDF, PDF, example, test, guide');

    //     PDF::setPageOrientation('L');

    //     // Set Margins
    //     PDF::SetMargins(0, 48, 0);

    //     // Set Auto Page Breaks
    //     PDF::SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

    //     // Set Image Scale Factor
    //     PDF::setImageScale(PDF_IMAGE_SCALE_RATIO);
    //     PDF::AddPage();

    //     PDF::SetFont('times', '', 9);

    //     $tbl = '<table border="1">';

    //     // For Fee Ledger
    //     foreach ($data_list as $key => $item) {
    //         $tbl .= '<tr>';
    //         $tbl .= '<td align="center" width="110px">&nbsp;' . $item->assign_company . '</td>';
    //         $tbl .= '<td align="center" width="110px">&nbsp;' . $item->head_of_transport_code . '</td>';
    //         $tbl .= '<td align="center" width="110px">&nbsp;' . $item->head_of_transport_title . '</td>';
    //         $tbl .= '</tr>';
    //     }

    //     // Report Total
    //     $tbl .= '</table>';

    //     // PDF::SetXY(5, 50);
    //     PDF::writeHTMLCell(309, 0, 8.5, 48, $tbl, 0, 0, 0, true, 'C', true);

    //     PDF::Output('Head-Of-Transport-Report.pdf', 'I');
    //     // Trial
    // }

    public function headofTransportSubmit(Request $request)
    {
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'assign_company' => 'required',
                'head_of_transport_code' => 'required',
                'head_of_transport_title' => 'required',
            ],
            [
                'assign_company.required' => 'This Field is Required',
                'head_of_transport_code.required' => 'This Field is Required',
                'head_of_transport_title.required' => 'This Field is Required'
            ]
        );

        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator)->withInput();
        }

        $request->session()->flash('form_submitted', true);

        $companies = DB::table('acc_companies')->select('*')->get();
        $data_list = DB::table('tr_head_of_transport')->where('status', 'Active')->get();

        $userprofile = $request->session()->get('userinfo');

        $data = $request->all();

        $save_data = HeadOfTransport::create(
            [
                'assign_company' => strtoupper($data['assign_company']),
                'head_of_transport_code' => strtoupper($data['head_of_transport_code']),
                'head_of_transport_title' => strtoupper($data['head_of_transport_title']),
                'created_by' => $userprofile->emp_id,
            ]
        );

        // return redirect()->back()->withInput()->with('data_list', $data_list)->with('companies', $companies)->with('record_submit' ,1 );
        return redirect()->back()->withInput()->with('data_list', $data_list)->with('companies', $companies);
    }

    public function getcompanytitlebyid_forheadofTransport(Request $request)
    {
        $input = $request->all();
        $assign_company = strtoupper($input['assign_company']);
        $head_of_transport_code = strtoupper($input['head_of_transport_code']);
        $head_of_transport_title = strtoupper($input['head_of_transport_title']);

        $get_company_title = DB::select("select * from acc_companies where company_code='" . $assign_company . "'");

        if ($get_company_title) {

            $company_title = $get_company_title[0]->company_name;
        } else {

            $company_title = "";
        }

        $check_duplicate = DB::select("select * from tr_head_of_transport where assign_company='" . $assign_company . "' and head_of_transport_code='" . $head_of_transport_code . "' and head_of_transport_title='" . $head_of_transport_title . "'");


        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  Check Duplicate
        $output = [
            'response' =>
            [
                'company_title' => $company_title,
                'duplicate_error' => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }

    public function checkduplicatedata_forheadofTransport(Request $request)
    {

        $input = $request->all();
        $assign_company = strtoupper($input['assign_company']);
        $head_of_transport_code = strtoupper($input['head_of_transport_code']);
        $head_of_transport_title = strtoupper($input['head_of_transport_title']);

        $check_duplicate = DB::select("select * from tr_head_of_transport where assign_company='" . $assign_company . "' and head_of_transport_code='" . $head_of_transport_code . "' and head_of_transport_title='" . $head_of_transport_title . "'");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  Check Duplicate
        $output = [
            'response' =>
            [
                'duplicate_error' => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }


    //*************************************** Create Head Of Transport *************************************** //






    //*************************************** Create Transport Type *************************************** //





    public function transportTypeList()
    {
        $data_list = DB::table('tr_transport_type')

            ->join('tr_head_of_transport', 'tr_transport_type.assign_head_of_transport', '=', 'tr_head_of_transport.head_of_transport_code')

            ->where('tr_transport_type.status', 'Active')

            ->orderBy('tr_transport_type.id', 'DESC')

            ->select('tr_transport_type.*', 'tr_head_of_transport.head_of_transport_title')->get();

        return view('accounts.transport.transport_type.transportTypeList', compact('data_list'));
    }


    public function transportTypeForm()
    {
        $companies = DB::table('acc_companies')->select('*')->get();
        $head_of_transport = DB::table('tr_head_of_transport')->select('*')->get();

        $data_list = DB::table('tr_transport_type')

            ->join('tr_head_of_transport', 'tr_transport_type.assign_head_of_transport', '=', 'tr_head_of_transport.head_of_transport_code')

            ->where('tr_transport_type.status', 'Active')

            ->orderBy('tr_transport_type.id', 'DESC')

            ->select('tr_transport_type.*', 'tr_head_of_transport.head_of_transport_title')->get();

        return view('accounts.transport.transport_type.transportTypeForm', compact('data_list', 'companies', 'head_of_transport'));
    }

    public function transportTypePDF(Request $request)
    {
        $userprofile = $request->session()->get('userinfo');
        $companies = DB::table('acc_companies')->select('*')->get();

        $data_list = DB::table('tr_transport_type')->where('status', 'Active')->orderBy('id', 'DESC')->take(1)->get();

        $data = [
            'userprofile' => $userprofile,
            'companies' => $companies,
            'data_list' => $data_list
        ];

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('accounts.transport.transport_type.transportTypePDF', $data)->setPaper('a4', 'landscape');

        return $pdf->download('transporttype.pdf');
    }

    public function getcompanytitlebyid_fortransportType(Request $request)
    {
        $input = $request->all();
        $assign_company = strtoupper($input['assign_company']);
        $assign_head_of_transport = strtoupper($input['assign_head_of_transport']);
        $transport_type_code = strtoupper($input['transport_type_code']);
        $transport_type_title = strtoupper($input['transport_type_title']);

        $get_company_title = DB::select("select * from acc_companies where company_code='" . $assign_company . "'");

        if ($get_company_title) {

            $company_title = $get_company_title[0]->company_name;
        } else {

            $company_title = "";
        }

        /////////
        $head_of_transport_dropdown_data = DB::table('tr_head_of_transport')->select('*')->where('assign_company', $assign_company)->get();

        $head_of_transport_dropdown = '';
        $head_of_transport_dropdown .= '<option value="">Select</option>';
        foreach ($head_of_transport_dropdown_data as $row) {
            $head_of_transport_dropdown .= '<option value="' . $row->head_of_transport_code . '">' . $row->head_of_transport_title . ' - (' . $row->head_of_transport_code . ')</option>';
        }

        ///////

        $check_duplicate = DB::select("select * from tr_transport_type where assign_company='" . $assign_company . "' and assign_head_of_transport='" . $assign_head_of_transport . "' and transport_type_code='" . $transport_type_code . "' and transport_type_title='" . $transport_type_title . "'");


        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  Check Duplicate
        $output = [
            'response' =>
            [
                'company_title' => $company_title,
                'head_of_transport_dropdown_data' => $head_of_transport_dropdown,
                'duplicate_error' => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }

    public function gethead_of_transporttitlebyid_fortransportType(Request $request)
    {
        $input = $request->all();
        $assign_company = strtoupper($input['assign_company']);
        $assign_head_of_transport = strtoupper($input['assign_head_of_transport']);
        $transport_type_code = strtoupper($input['transport_type_code']);
        $transport_type_title = strtoupper($input['transport_type_title']);

        $get_head_of_transport_title = DB::select("select * from tr_head_of_transport where assign_company='" . $assign_company . "' and head_of_transport_code='" . $assign_head_of_transport . "'");

        if ($get_head_of_transport_title) {

            $head_of_transport_title = $get_head_of_transport_title[0]->head_of_transport_title;
        } else {

            $head_of_transport_title = "";
        }

        //  Check Duplicate
        $check_duplicate = DB::select("select * from tr_transport_type where assign_company='" . $assign_company . "' and assign_head_of_transport='" . $assign_head_of_transport . "' and transport_type_code='" . $transport_type_code . "' and transport_type_title='" . $transport_type_title . "'");


        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  Check Duplicate
        $output = [
            'response' =>
            [
                'head_of_transport_title' => $head_of_transport_title,
                'duplicate_error' => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }

    public function transportTypeSubmit(Request $request)
    {
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'assign_company' => 'required',
                'assign_head_of_transport' => 'required',
                'transport_type_code' => 'required',
                'transport_type_title' => 'required',
            ],
            [
                'assign_company.required' => 'This Field is Required',
                'assign_head_of_transport.required' => 'This Field is Required',
                'transport_type_code.required' => 'This Field is Required',
                'transport_type_title.required' => 'This Field is Required'
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator)->withInput();
        }

        $request->session()->flash('form_submitted', true);
        $companies = DB::table('acc_companies')->select('*')->get();
        $head_of_transport = DB::table('tr_head_of_transport')->select('*')->get();
        $data_list = DB::table('tr_head_of_transport')->where('status', 'Active')->get();

        $userprofile = $request->session()->get('userinfo');

        $data = $request->all();

        $save_data = TransportType::create(
            [
                'assign_company' => strtoupper($data['assign_company']),
                'assign_head_of_transport' => strtoupper($data['assign_head_of_transport']),
                'transport_type_code' => strtoupper($data['transport_type_code']),
                'transport_type_title' => strtoupper($data['transport_type_title']),
                'created_by' => $userprofile->emp_id,
            ]
        );

        return redirect()->back()->withInput()->with('data_list', $data_list)->with('companies', $companies)->with('head_of_transport', $head_of_transport);
        // return redirect('/form/transport/type')->with('success', 'Record Added Successfully');
    }

    public function checkduplicatedata_fortransportType(Request $request)
    {

        $input = $request->all();
        $assign_company = strtoupper($input['assign_company']);
        $assign_head_of_transport = strtoupper($input['assign_head_of_transport']);
        $transport_type_code = strtoupper($input['transport_type_code']);
        $transport_type_title = strtoupper($input['transport_type_title']);

        $check_duplicate = DB::select("select * from tr_transport_type where assign_company='" . $assign_company . "' and assign_head_of_transport='" . $assign_head_of_transport . "' and transport_type_code='" . $transport_type_code . "' and transport_type_title='" . $transport_type_title . "'");


        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  Check Duplicate
        $output = [
            'response' =>
            [
                'duplicate_error' => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }





    //*************************************** Create Transport Type *************************************** //






    //*************************************** Create Transport Nature *************************************** //





    public function transportNatureList()
    {
        $data_list = DB::table('tr_transport_nature')

            ->join('tr_head_of_transport', 'tr_transport_nature.assign_head_of_transport', '=', 'tr_head_of_transport.head_of_transport_code')

            ->where('tr_transport_nature.status', 'Active')

            ->orderBy('tr_transport_nature.id', 'DESC')

            ->select('tr_transport_nature.*', 'tr_head_of_transport.head_of_transport_title')->get();

        return view('accounts.transport.transport_nature.transportNatureList', compact('data_list'));
    }


    public function transportNatureForm()
    {
        $companies = DB::table('acc_companies')->select('*')->get();

        $data_list = DB::table('tr_transport_nature')

            ->join('tr_head_of_transport', 'tr_transport_nature.assign_head_of_transport', '=', 'tr_head_of_transport.head_of_transport_code')

            ->where('tr_transport_nature.status', 'Active')

            ->orderBy('tr_transport_nature.id', 'DESC')

            ->select('tr_transport_nature.*', 'tr_head_of_transport.head_of_transport_title')->get();

        return view('accounts.transport.transport_nature.transportNatureForm', compact('data_list', 'companies'));
    }


    public function getcompanytitlebyid_fortransportNature(Request $request)
    {
        $input = $request->all();
        $assign_company = strtoupper($input['assign_company']);
        $assign_head_of_transport = strtoupper($input['assign_head_of_transport']);
        $transport_nature_code = strtoupper($input['transport_nature_code']);
        $transport_nature_title = strtoupper($input['transport_nature_title']);

        $get_company_title = DB::select("select * from acc_companies where company_code='" . $assign_company . "'");

        if ($get_company_title) {

            $company_title = $get_company_title[0]->company_name;
        } else {

            $company_title = "";
        }

        /////////
        $head_of_transport_dropdown_data = DB::table('tr_head_of_transport')->select('*')->where('assign_company', $assign_company)->get();

        $head_of_transport_dropdown = '';
        $head_of_transport_dropdown .= '<option value="">Select</option>';
        foreach ($head_of_transport_dropdown_data as $row) {
            $head_of_transport_dropdown .= '<option value="' . $row->head_of_transport_code . '">' . $row->head_of_transport_title . ' - (' . $row->head_of_transport_code . ')</option>';
        }

        ///////

        $check_duplicate = DB::select("select * from tr_transport_nature where assign_company='" . $assign_company . "' and assign_head_of_transport='" . $assign_head_of_transport . "' and transport_nature_code='" . $transport_nature_code . "' and transport_nature_title='" . $transport_nature_title . "'");


        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  Check Duplicate
        $output = [
            'response' =>
            [
                'company_title' => $company_title,
                'head_of_transport_dropdown_data' => $head_of_transport_dropdown,
                'duplicate_error' => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }

    public function gethead_of_transporttitlebyid_fortransportNature(Request $request)
    {
        $input = $request->all();
        $assign_company = strtoupper($input['assign_company']);
        $assign_head_of_transport = strtoupper($input['assign_head_of_transport']);
        $transport_nature_code = strtoupper($input['transport_nature_code']);
        $transport_nature_title = strtoupper($input['transport_nature_title']);

        $get_head_of_transport_title = DB::select("select * from tr_head_of_transport where assign_company='" . $assign_company . "' and head_of_transport_code='" . $assign_head_of_transport . "'");

        if ($get_head_of_transport_title) {

            $head_of_transport_title = $get_head_of_transport_title[0]->head_of_transport_title;
        } else {

            $head_of_transport_title = "";
        }

        //  Check Duplicate
        $check_duplicate = DB::select("select * from tr_transport_nature where assign_company='" . $assign_company . "' and assign_head_of_transport='" . $assign_head_of_transport . "' and transport_nature_code='" . $transport_nature_code . "' and transport_nature_title='" . $transport_nature_title . "'");


        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  Check Duplicate
        $output = [
            'response' =>
            [
                'head_of_transport_title' => $head_of_transport_title,
                'duplicate_error' => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }

    public function transportNatureSubmit(Request $request)
    {
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'assign_company' => 'required',
                'assign_head_of_transport' => 'required',
                'transport_nature_code' => 'required',
                'transport_nature_title' => 'required',
            ],
            [
                'assign_company.required' => 'This Field is Required',
                'assign_head_of_transport.required' => 'This Field is Required',
                'transport_nature_code.required' => 'This Field is Required',
                'transport_nature_title.required' => 'This Field is Required'
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $userprofile = $request->session()->get('userinfo');

        $data = $request->all();

        $save_data = TransportNature::create(
            [
                'assign_company' => strtoupper($data['assign_company']),
                'assign_head_of_transport' => strtoupper($data['assign_head_of_transport']),
                'transport_nature_code' => strtoupper($data['transport_nature_code']),
                'transport_nature_title' => strtoupper($data['transport_nature_title']),
                'created_by' => $userprofile->emp_id,
            ]
        );

        return redirect('/form/transport/nature')->with('success', 'Record Added Successfully');
    }

    public function checkduplicatedata_fortransportNature(Request $request)
    {
        $input = $request->all();
        $assign_company = strtoupper($input['assign_company']);
        $assign_head_of_transport = strtoupper($input['assign_head_of_transport']);
        $transport_nature_code = strtoupper($input['transport_nature_code']);
        $transport_nature_title = strtoupper($input['transport_nature_title']);

        $check_duplicate = DB::select("select * from tr_transport_nature where assign_company='" . $assign_company . "' and assign_head_of_transport='" . $assign_head_of_transport . "' and transport_nature_code='" . $transport_nature_code . "' and transport_nature_title='" . $transport_nature_title . "'");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  Check Duplicate
        $output = [
            'response' =>
            [
                'duplicate_error' => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }




    //*************************************** Create Transport Nature *************************************** //








    //*************************************** Create Route Number *************************************** //



    public function routeNumberList()
    {
        $data_list = DB::table('tr_route_number')

            ->join('tr_head_of_transport', 'tr_route_number.assign_head_of_transport', '=', 'tr_head_of_transport.head_of_transport_code')
            ->join('tr_transport_type', 'tr_route_number.assign_transport_type', '=', 'tr_transport_type.transport_type_code')

            ->where('tr_route_number.status', 'Active')

            ->orderBy('tr_route_number.id', 'DESC')

            ->select('tr_route_number.*', 'tr_head_of_transport.head_of_transport_title', 'tr_transport_type.transport_type_title')->get();

        return view('accounts.transport.route_number.routeNumberList', compact('data_list'));
    }


    public function routeNumberForm()
    {
        $companies = DB::table('acc_companies')->select('*')->get();

        $data_list = DB::table('tr_route_number')

            ->join('tr_head_of_transport', 'tr_route_number.assign_head_of_transport', '=', 'tr_head_of_transport.head_of_transport_code')
            ->join('tr_transport_type', 'tr_route_number.assign_transport_type', '=', 'tr_transport_type.transport_type_code')

            ->where('tr_route_number.status', 'Active')

            ->orderBy('tr_route_number.id', 'DESC')

            ->select('tr_route_number.*', 'tr_head_of_transport.head_of_transport_title', 'tr_transport_type.transport_type_title')->get();

        return view('accounts.transport.route_number.routeNumberForm', compact('data_list', 'companies'));
    }


    public function getcompanytitlebyid_forroutetNumber(Request $request)
    {
        $input = $request->all();
        $assign_company = strtoupper($input['assign_company']);
        $assign_head_of_transport = strtoupper($input['assign_head_of_transport']);
        $assign_transport_type = strtoupper($input['assign_transport_type']);
        $route_code = strtoupper($input['route_code']);
        $route_title = strtoupper($input['route_title']);

        $get_company_title = DB::select("select * from acc_companies where company_code='" . $assign_company . "'");

        if ($get_company_title) {

            $company_title = $get_company_title[0]->company_name;
        } else {

            $company_title = "";
        }

        /////////
        $head_of_transport_dropdown_data = DB::table('tr_head_of_transport')->select('*')->where('assign_company', $assign_company)->get();

        $head_of_transport_dropdown = '';
        $head_of_transport_dropdown .= '<option value="">Select</option>';
        foreach ($head_of_transport_dropdown_data as $row) {
            $head_of_transport_dropdown .= '<option value="' . $row->head_of_transport_code . '">' . $row->head_of_transport_title . ' - (' . $row->head_of_transport_code . ')</option>';
        }

        $transport_type_dropdown_data = DB::table('tr_transport_type')->select('*')->where('assign_company', $assign_company)->get();

        $transport_type_dropdown = '';
        $transport_type_dropdown .= '<option value="">Select</option>';
        foreach ($transport_type_dropdown_data as $row) {
            $transport_type_dropdown .= '<option value="' . $row->transport_type_code . '">' . $row->transport_type_title . ' - (' . $row->transport_type_code . ')</option>';
        }

        ///////

        $check_duplicate = DB::select("select * from tr_route_number where assign_company='" . $assign_company . "' and assign_head_of_transport='" . $assign_head_of_transport . "' and assign_transport_type='" . $assign_transport_type . "' and route_code='" . $route_code . "' and route_title='" . $route_title . "'");


        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  Check Duplicate
        $output = [
            'response' =>
            [
                'company_title' => $company_title,
                'head_of_transport_dropdown_data' => $head_of_transport_dropdown,
                'transport_type_dropdown' => $transport_type_dropdown,
                'duplicate_error' => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }

    public function gethead_of_transporttitlebyid_forrouteNumber(Request $request)
    {
        $input = $request->all();
        $assign_company = strtoupper($input['assign_company']);
        $assign_head_of_transport = strtoupper($input['assign_head_of_transport']);
        $assign_transport_type = strtoupper($input['assign_transport_type']);
        $route_code = strtoupper($input['route_code']);
        $route_title = strtoupper($input['route_title']);

        $get_head_of_transport_title = DB::select("select * from tr_head_of_transport where assign_company='" . $assign_company . "' and head_of_transport_code='" . $assign_head_of_transport . "'");

        if ($get_head_of_transport_title) {

            $head_of_transport_title = $get_head_of_transport_title[0]->head_of_transport_title;
        } else {

            $head_of_transport_title = "";
        }

        //  Check Duplicate
        $check_duplicate = DB::select("select * from tr_route_number where assign_company='" . $assign_company . "' and assign_head_of_transport='" . $assign_head_of_transport . "' and assign_transport_type='" . $assign_transport_type . "' and route_code='" . $route_code . "' and route_title='" . $route_title . "'");


        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  Check Duplicate
        $output = [
            'response' =>
            [
                'head_of_transport_title' => $head_of_transport_title,
                'duplicate_error' => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }

    public function gettransporttypetitlebyid_forrouteNumber(Request $request)
    {
        $input = $request->all();
        $assign_company = strtoupper($input['assign_company']);
        $assign_head_of_transport = strtoupper($input['assign_head_of_transport']);
        $assign_transport_type = strtoupper($input['assign_transport_type']);
        $route_code = strtoupper($input['route_code']);
        $route_title = strtoupper($input['route_title']);

        $get_transport_type_title = DB::select("select * from tr_transport_type where assign_company='" . $assign_company . "'");

        if ($get_transport_type_title) {

            $transport_type_title = $get_transport_type_title[0]->transport_type_title;
        } else {

            $transport_type_title = "";
        }

        //  Check Duplicate
        $check_duplicate = DB::select("select * from tr_route_number where assign_company='" . $assign_company . "' and assign_head_of_transport='" . $assign_head_of_transport . "' and assign_transport_type='" . $assign_transport_type . "' and route_code='" . $route_code . "' and route_title='" . $route_title . "'");


        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  Check Duplicate
        $output = [
            'response' =>
            [
                'transport_type_title' => $transport_type_title,
                'duplicate_error' => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }

    public function routeNumberSubmit(Request $request)
    {
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'assign_company' => 'required',
                'assign_head_of_transport' => 'required',
                'assign_transport_type' => 'required',
                'route_code' => 'required',
                'route_title' => 'required',
            ],
            [
                'assign_company.required' => 'This Field is Required',
                'assign_head_of_transport.required' => 'This Field is Required',
                'assign_transport_type.required' => 'This Field is Required',
                'route_code.required' => 'This Field is Required',
                'route_title.required' => 'This Field is Required'
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $userprofile = $request->session()->get('userinfo');

        $data = $request->all();

        $save_data = RouteNumber::create(
            [
                'assign_company' => strtoupper($data['assign_company']),
                'assign_head_of_transport' => strtoupper($data['assign_head_of_transport']),
                'assign_transport_type' => strtoupper($data['assign_transport_type']),
                'route_code' => strtoupper($data['route_code']),
                'route_title' => strtoupper($data['route_title']),
                'created_by' => $userprofile->emp_id,
            ]
        );

        return redirect('/form/route/number')->with('success', 'Record Added Successfully');
    }

    public function checkduplicatedata_forrouteNumber(Request $request)
    {
        $input = $request->all();
        $assign_company = strtoupper($input['assign_company']);
        $assign_head_of_transport = strtoupper($input['assign_head_of_transport']);
        $assign_transport_type = strtoupper($input['assign_transport_type']);
        $route_code = strtoupper($input['route_code']);
        $route_title = strtoupper($input['route_title']);

        $check_duplicate = DB::select("select * from tr_route_number where assign_company='" . $assign_company . "' and assign_head_of_transport='" . $assign_head_of_transport . "' and assign_transport_type='" . $assign_transport_type . "' and route_code='" . $route_code . "' and route_title='" . $route_title . "'");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  Check Duplicate
        $output = [
            'response' =>
            [
                'duplicate_error' => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }



    //*************************************** Create Route Number *************************************** //







    //*************************************** Create Maintain Route Details *************************************** //




    public function maintainRouteList()
    {
        $data_list = DB::table('tr_maintain_route')

            ->join('tr_head_of_transport', 'tr_maintain_route.assign_head_of_transport', '=', 'tr_head_of_transport.head_of_transport_code')

            ->where('tr_maintain_route.status', 'Active')

            ->orderBy('tr_maintain_route.id', 'DESC')

            ->select('tr_maintain_route.*', 'tr_head_of_transport.head_of_transport_title')->get();

        return view('accounts.transport.maintain_route.maintainRouteList', compact('data_list'));
    }


    public function maintainRouteForm()
    {
        $companies = DB::table('acc_companies')->select('*')->get();

        $data_list = DB::table('tr_maintain_route')

            ->join('tr_head_of_transport', 'tr_maintain_route.assign_head_of_transport', '=', 'tr_head_of_transport.head_of_transport_code')

            ->where('tr_maintain_route.status', 'Active')

            ->orderBy('tr_maintain_route.id', 'DESC')

            ->select('tr_maintain_route.*', 'tr_head_of_transport.head_of_transport_title')->get();

        return view('accounts.transport.maintain_route.maintainRouteForm', compact('data_list', 'companies'));
    }


    public function getcompanytitlebyid_formaintainRoute(Request $request)
    {
        $input = $request->all();
        $assign_company = strtoupper($input['assign_company']);
        $assign_head_of_transport = strtoupper($input['assign_head_of_transport']);
        $route_address = strtoupper($input['route_address']);
        $route_distance_km = strtoupper($input['route_distance_km']);

        $get_company_title = DB::select("select * from acc_companies where company_code='" . $assign_company . "'");

        if ($get_company_title) {

            $company_title = $get_company_title[0]->company_name;
        } else {

            $company_title = "";
        }

        /////////
        $head_of_transport_dropdown_data = DB::table('tr_head_of_transport')->select('*')->where('assign_company', $assign_company)->get();

        $head_of_transport_dropdown = '';
        $head_of_transport_dropdown .= '<option value="">Select</option>';
        foreach ($head_of_transport_dropdown_data as $row) {
            $head_of_transport_dropdown .= '<option value="' . $row->head_of_transport_code . '">' . $row->head_of_transport_title . ' - (' . $row->head_of_transport_code . ')</option>';
        }

        ///////

        $check_duplicate = DB::select("select * from tr_maintain_route where assign_company='" . $assign_company . "' and assign_head_of_transport='" . $assign_head_of_transport . "' and route_address='" . $route_address . "' and route_distance_km='" . $route_distance_km . "'");


        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  Check Duplicate
        $output = [
            'response' =>
            [
                'company_title' => $company_title,
                'head_of_transport_dropdown_data' => $head_of_transport_dropdown,
                'duplicate_error' => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }

    public function gethead_of_transporttitlebyid_formaintainRoute(Request $request)
    {
        $input = $request->all();
        $assign_company = strtoupper($input['assign_company']);
        $assign_head_of_transport = strtoupper($input['assign_head_of_transport']);
        $route_address = strtoupper($input['route_address']);
        $route_distance_km = strtoupper($input['route_distance_km']);

        $get_head_of_transport_title = DB::select("select * from tr_head_of_transport where assign_company='" . $assign_company . "' and head_of_transport_code='" . $assign_head_of_transport . "'");

        if ($get_head_of_transport_title) {

            $head_of_transport_title = $get_head_of_transport_title[0]->head_of_transport_title;
        } else {

            $head_of_transport_title = "";
        }

        //  Check Duplicate
        $check_duplicate = DB::select("select * from tr_maintain_route where assign_company='" . $assign_company . "' and assign_head_of_transport='" . $assign_head_of_transport . "' and route_address='" . $route_address . "' and route_distance_km='" . $route_distance_km . "'");


        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  Check Duplicate
        $output = [
            'response' =>
            [
                'head_of_transport_title' => $head_of_transport_title,
                'duplicate_error' => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }

    public function maintainRouteSubmit(Request $request)
    {
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'assign_company' => 'required',
                'assign_head_of_transport' => 'required',
                'route_address' => 'required',
                'route_distance_km' => 'required',
            ],
            [
                'assign_company.required' => 'This Field is Required',
                'assign_head_of_transport.required' => 'This Field is Required',
                'route_address.required' => 'This Field is Required',
                'route_distance_km.required' => 'This Field is Required'
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $userprofile = $request->session()->get('userinfo');

        $data = $request->all();

        // dd($data);


        $save_data = MaintainRoute::create(
            [
                'assign_company' => strtoupper($data['assign_company']),
                'assign_head_of_transport' => strtoupper($data['assign_head_of_transport']),
                'route_address' => strtoupper($data['route_address']),
                'route_distance_km' => strtoupper($data['route_distance_km']),
                'created_by' => $userprofile->emp_id,
            ]
        );

        return redirect('/form/maintain/route')->with('success', 'Record Added Successfully');
    }

    public function checkduplicatedata_formaintainRoute(Request $request)
    {
        $input = $request->all();
        $assign_company = strtoupper($input['assign_company']);
        $assign_head_of_transport = strtoupper($input['assign_head_of_transport']);
        $route_address = strtoupper($input['route_address']);
        $route_distance_km = strtoupper($input['route_distance_km']);

        $check_duplicate = DB::select("select * from tr_maintain_route where assign_company='" . $assign_company . "' and assign_head_of_transport='" . $assign_head_of_transport . "' and route_address='" . $route_address . "' and route_distance_km='" . $route_distance_km . "'");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  Check Duplicate
        $output = [
            'response' =>
            [
                'duplicate_error' => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }



    //*************************************** Create Maintain Route Details *************************************** //






    //*************************************** Create Assign Route Number To *************************************** //




    public function assignRouteNumberList()
    {
        $data_list = DB::table('tr_assign_route_number_to')

            ->join('tr_head_of_transport', 'tr_assign_route_number_to.assign_head_of_transport', '=', 'tr_head_of_transport.head_of_transport_code')
            ->join('tr_route_number', 'tr_assign_route_number_to.assign_route_number', '=', 'tr_route_number.route_code')
            ->join('tr_transport_type', 'tr_assign_route_number_to.assign_transport_type', '=', 'tr_transport_type.transport_type_code')
            ->join('tr_transport_nature', 'tr_assign_route_number_to.assign_transport_nature', '=', 'tr_transport_nature.transport_nature_code')

            ->where('tr_assign_route_number_to.status', 'Active')

            ->orderBy('tr_assign_route_number_to.id', 'DESC')

            ->select('tr_assign_route_number_to.*', 'tr_head_of_transport.head_of_transport_title', 'tr_route_number.route_title', 'tr_transport_type.transport_type_title', 'tr_transport_nature.transport_nature_title')->get();

        return view('accounts.transport.assign_route_number.assignRouteNumberList', compact('data_list'));
    }


    public function assignRouteNumberForm()
    {
        $companies = DB::table('acc_companies')->select('*')->get();

        $data_list = DB::table('tr_assign_route_number_to')

            ->join('tr_head_of_transport', 'tr_assign_route_number_to.assign_head_of_transport', '=', 'tr_head_of_transport.head_of_transport_code')
            ->join('tr_route_number', 'tr_assign_route_number_to.assign_route_number', '=', 'tr_route_number.route_code')
            ->join('tr_transport_type', 'tr_assign_route_number_to.assign_transport_type', '=', 'tr_transport_type.transport_type_code')
            ->join('tr_transport_nature', 'tr_assign_route_number_to.assign_transport_nature', '=', 'tr_transport_nature.transport_nature_code')

            ->where('tr_assign_route_number_to.status', 'Active')

            ->orderBy('tr_assign_route_number_to.id', 'DESC')

            ->select('tr_assign_route_number_to.*', 'tr_head_of_transport.head_of_transport_title', 'tr_route_number.route_title', 'tr_transport_type.transport_type_title', 'tr_transport_nature.transport_nature_title')->get();

        return view('accounts.transport.assign_route_number.assignRouteNumberForm', compact('data_list', 'companies'));
    }


    public function getcompanytitlebyid_forassignRouteNumber(Request $request)
    {
        $input = $request->all();
        $assign_company = strtoupper($input['assign_company']);
        $assign_head_of_transport = strtoupper($input['assign_head_of_transport']);
        $assign_route_number = strtoupper($input['assign_route_number']);
        $assign_transport_type = strtoupper($input['assign_transport_type']);
        $assign_transport_nature = strtoupper($input['assign_transport_nature']);
        $route_details = strtoupper($input['route_details']);
        $route_distance_km = strtoupper($input['route_distance_km']);

        $get_company_title = DB::select("select * from acc_companies where company_code='" . $assign_company . "'");

        if ($get_company_title) {

            $company_title = $get_company_title[0]->company_name;
        } else {

            $company_title = "";
        }

        /////////

        $head_of_transport_dropdown_data = DB::table('tr_head_of_transport')->select('*')->where('assign_company', $assign_company)->get();

        $head_of_transport_dropdown = '';
        $head_of_transport_dropdown .= '<option value="">Select</option>';
        foreach ($head_of_transport_dropdown_data as $row) {
            $head_of_transport_dropdown .= '<option value="' . $row->head_of_transport_code . '">' . $row->head_of_transport_title . ' - (' . $row->head_of_transport_code . ')</option>';
        }

        /////////


        /////////

        $route_number_dropdown_data = DB::table('tr_route_number')->select('*')->where('assign_company', $assign_company)->get();

        $route_number_dropdown = '';
        $route_number_dropdown .= '<option value="">Select</option>';
        foreach ($route_number_dropdown_data as $row) {
            $route_number_dropdown .= '<option value="' . $row->route_code . '">' . $row->route_title . ' - (' . $row->route_code . ')</option>';
        }

        /////////


        /////////

        $transport_type_dropdown_data = DB::table('tr_transport_type')->select('*')->where('assign_company', $assign_company)->get();

        $transport_type_dropdown = '';
        $transport_type_dropdown .= '<option value="">Select</option>';
        foreach ($transport_type_dropdown_data as $row) {
            $transport_type_dropdown .= '<option value="' . $row->transport_type_code . '">' . $row->transport_type_title . ' - (' . $row->transport_type_code . ')</option>';
        }

        /////////


        /////////

        $transport_nature_dropdown_data = DB::table('tr_transport_nature')->select('*')->where('assign_company', $assign_company)->get();

        $transport_nature_dropdown = '';
        $transport_nature_dropdown .= '<option value="">Select</option>';
        foreach ($transport_nature_dropdown_data as $row) {
            $transport_nature_dropdown .= '<option value="' . $row->transport_nature_code . '">' . $row->transport_nature_title . ' - (' . $row->transport_nature_code . ')</option>';
        }

        /////////


        $check_duplicate = DB::select("select * from tr_assign_route_number_to where assign_company='" . $assign_company . "' and assign_head_of_transport='" . $assign_head_of_transport . "' and assign_route_number='" . $assign_route_number . "' and assign_transport_type='" . $assign_transport_type . "' and assign_transport_nature='" . $assign_transport_nature . "' and route_details='" . $route_details . "' and route_distance_km='" . $route_distance_km . "'");


        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  Check Duplicate
        $output = [
            'response' =>
            [
                'company_title' => $company_title,
                'head_of_transport_dropdown' => $head_of_transport_dropdown,
                'route_number_dropdown' => $route_number_dropdown,
                'transport_type_dropdown' => $transport_type_dropdown,
                'transport_nature_dropdown' => $transport_nature_dropdown,
                'duplicate_error' => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }

    public function gethead_of_transporttitlebyid_forassignRouteNumber(Request $request)
    {
        $input = $request->all();
        $assign_company = strtoupper($input['assign_company']);
        $assign_head_of_transport = strtoupper($input['assign_head_of_transport']);
        $assign_route_number = strtoupper($input['assign_route_number']);
        $assign_transport_type = strtoupper($input['assign_transport_type']);
        $assign_transport_nature = strtoupper($input['assign_transport_nature']);
        $route_details = strtoupper($input['route_details']);
        $route_distance_km = strtoupper($input['route_distance_km']);

        $get_head_of_transport_title = DB::select("select * from tr_head_of_transport where assign_company='" . $assign_company . "' and head_of_transport_code='" . $assign_head_of_transport . "'");

        if ($get_head_of_transport_title) {

            $head_of_transport_title = $get_head_of_transport_title[0]->head_of_transport_title;
        } else {

            $head_of_transport_title = "";
        }

        //  Check Duplicate
        $check_duplicate = DB::select("select * from tr_assign_route_number_to where assign_company='" . $assign_company . "' and assign_head_of_transport='" . $assign_head_of_transport . "' and assign_route_number='" . $assign_route_number . "' and assign_transport_type='" . $assign_transport_type . "' and assign_transport_nature='" . $assign_transport_nature . "' and route_details='" . $route_details . "' and route_distance_km='" . $route_distance_km . "'");


        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  Check Duplicate
        $output = [
            'response' =>
            [
                'head_of_transport_title' => $head_of_transport_title,
                'duplicate_error' => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }

    public function getroute_numbertitlebyid_forassignRouteNumber(Request $request)
    {
        $input = $request->all();
        $assign_company = strtoupper($input['assign_company']);
        $assign_head_of_transport = strtoupper($input['assign_head_of_transport']);
        $assign_route_number = strtoupper($input['assign_route_number']);
        $assign_transport_type = strtoupper($input['assign_transport_type']);
        $assign_transport_nature = strtoupper($input['assign_transport_nature']);
        $route_details = strtoupper($input['route_details']);
        $route_distance_km = strtoupper($input['route_distance_km']);

        $get_route_number_title = DB::select("select * from tr_route_number where assign_company='" . $assign_company . "' and route_code='" . $assign_route_number . "'");

        if ($get_route_number_title) {

            $route_number_title = $get_route_number_title[0]->route_title;
        } else {

            $route_number_title = "";
        }

        //  Check Duplicate
        $check_duplicate = DB::select("select * from tr_assign_route_number_to where assign_company='" . $assign_company . "' and assign_head_of_transport='" . $assign_head_of_transport . "' and assign_route_number='" . $assign_route_number . "' and assign_transport_type='" . $assign_transport_type . "' and assign_transport_nature='" . $assign_transport_nature . "' and route_details='" . $route_details . "' and route_distance_km='" . $route_distance_km . "'");


        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  Check Duplicate
        $output = [
            'response' =>
            [
                'route_number_title' => $route_number_title,
                'duplicate_error' => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }

    public function gettransport_typetitlebyid_forassignRouteNumber(Request $request)
    {
        $input = $request->all();
        $assign_company = strtoupper($input['assign_company']);
        $assign_head_of_transport = strtoupper($input['assign_head_of_transport']);
        $assign_route_number = strtoupper($input['assign_route_number']);
        $assign_transport_type = strtoupper($input['assign_transport_type']);
        $assign_transport_nature = strtoupper($input['assign_transport_nature']);
        $route_details = strtoupper($input['route_details']);
        $route_distance_km = strtoupper($input['route_distance_km']);

        $get_transport_type_title = DB::select("select * from tr_transport_type where assign_company='" . $assign_company . "' and transport_type_code='" . $assign_transport_type . "'");

        if ($get_transport_type_title) {

            $transport_type_title = $get_transport_type_title[0]->transport_type_title;
        } else {

            $transport_type_title = "";
        }

        //  Check Duplicate
        $check_duplicate = DB::select("select * from tr_assign_route_number_to where assign_company='" . $assign_company . "' and assign_head_of_transport='" . $assign_head_of_transport . "' and assign_route_number='" . $assign_route_number . "' and assign_transport_type='" . $assign_transport_type . "' and assign_transport_nature='" . $assign_transport_nature . "' and route_details='" . $route_details . "' and route_distance_km='" . $route_distance_km . "'");


        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  Check Duplicate
        $output = [
            'response' =>
            [
                'transport_type_title' => $transport_type_title,
                'duplicate_error' => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }


    public function gettransport_naturetitlebyid_forassignRouteNumber(Request $request)
    {
        $input = $request->all();
        $assign_company = strtoupper($input['assign_company']);
        $assign_head_of_transport = strtoupper($input['assign_head_of_transport']);
        $assign_route_number = strtoupper($input['assign_route_number']);
        $assign_transport_type = strtoupper($input['assign_transport_type']);
        $assign_transport_nature = strtoupper($input['assign_transport_nature']);
        $route_details = strtoupper($input['route_details']);
        $route_distance_km = strtoupper($input['route_distance_km']);

        $get_transport_nature_title = DB::select("select * from tr_transport_nature where assign_company='" . $assign_company . "' and transport_nature_code='" . $assign_transport_nature . "'");

        if ($get_transport_nature_title) {

            $transport_nature_title = $get_transport_nature_title[0]->transport_nature_title;
        } else {

            $transport_nature_title = "";
        }

        //  Check Duplicate
        $check_duplicate = DB::select("select * from tr_assign_route_number_to where assign_company='" . $assign_company . "' and assign_head_of_transport='" . $assign_head_of_transport . "' and assign_route_number='" . $assign_route_number . "' and assign_transport_type='" . $assign_transport_type . "' and assign_transport_nature='" . $assign_transport_nature . "' and route_details='" . $route_details . "' and route_distance_km='" . $route_distance_km . "'");


        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  Check Duplicate
        $output = [
            'response' =>
            [
                'transport_nature_title' => $transport_nature_title,
                'duplicate_error' => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }


    public function assignRouteNumberSubmit(Request $request)
    {
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'assign_company' => 'required',
                'assign_head_of_transport' => 'required',
                'assign_route_number' => 'required',
                'assign_transport_type' => 'required',
                'assign_transport_nature' => 'required',
                'route_details' => 'required',
                'route_distance_km' => 'required',
            ],
            [
                'assign_company.required' => 'This Field is Required',
                'assign_head_of_transport.required' => 'This Field is Required',
                'assign_route_number.required' => 'This Field is Required',
                'assign_transport_type.required' => 'This Field is Required',
                'assign_transport_nature.required' => 'This Field is Required',
                'route_details.required' => 'This Field is Required',
                'route_distance_km.required' => 'This Field is Required'
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $userprofile = $request->session()->get('userinfo');

        $data = $request->all();

        $save_data = AssignRouteNumberTo::create(
            [
                'assign_company' => strtoupper($data['assign_company']),
                'assign_head_of_transport' => strtoupper($data['assign_head_of_transport']),
                'assign_route_number' => strtoupper($data['assign_route_number']),
                'assign_transport_type' => strtoupper($data['assign_transport_type']),
                'assign_transport_nature' => strtoupper($data['assign_transport_nature']),
                'route_details' => strtoupper($data['route_details']),
                'route_distance_km' => strtoupper($data['route_distance_km']),
                'created_by' => $userprofile->emp_id,
            ]
        );

        return redirect('/form/assign_route_number/to')->with('success', 'Record Added Successfully');
    }

    public function checkduplicatedata_forassignRouteNumber(Request $request)
    {
        $input = $request->all();
        $assign_company = strtoupper($input['assign_company']);
        $assign_head_of_transport = strtoupper($input['assign_head_of_transport']);
        $assign_route_number = strtoupper($input['assign_route_number']);
        $assign_transport_type = strtoupper($input['assign_transport_type']);
        $assign_transport_nature = strtoupper($input['assign_transport_nature']);
        $route_details = strtoupper($input['route_details']);
        $route_distance_km = strtoupper($input['route_distance_km']);

        $check_duplicate = DB::select("select * from tr_assign_route_number_to where assign_company='" . $assign_company . "' and assign_head_of_transport='" . $assign_head_of_transport . "' and assign_route_number='" . $assign_route_number . "' and assign_transport_type='" . $assign_transport_type . "' and assign_transport_nature='" . $assign_transport_nature . "' and route_details='" . $route_details . "' and route_distance_km='" . $route_distance_km . "'");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  Check Duplicate
        $output = [
            'response' =>
            [
                'duplicate_error' => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }




    //*************************************** Create Assign Route Number To *************************************** //








    //*************************************** Create Maintain Vehicle List With Vehicle Details *************************************** //




    public function maintainVehicleList()
    {
        $data_list = DB::table('tr_maintain_vehicle')

            ->join('tr_head_of_transport', 'tr_maintain_vehicle.assign_head_of_transport', '=', 'tr_head_of_transport.head_of_transport_code')
            ->join('tr_route_number', 'tr_maintain_vehicle.assign_route_number', '=', 'tr_route_number.route_code')
            ->join('tr_transport_type', 'tr_maintain_vehicle.assign_transport_type', '=', 'tr_transport_type.transport_type_code')
            ->join('tr_transport_nature', 'tr_maintain_vehicle.assign_transport_nature', '=', 'tr_transport_nature.transport_nature_code')

            ->where('tr_maintain_vehicle.status', 'Active')

            ->orderBy('tr_maintain_vehicle.id', 'DESC')

            ->select('tr_maintain_vehicle.*', 'tr_head_of_transport.head_of_transport_title', 'tr_route_number.route_title', 'tr_transport_type.transport_type_title', 'tr_transport_nature.transport_nature_title')->get();


        return view('accounts.transport.maintain_vehicle.maintainVehicleList', compact('data_list'));
    }


    public function maintainVehicleForm()
    {
        $companies = DB::table('acc_companies')->select('*')->get();

        $data_list = DB::table('tr_maintain_vehicle')

            ->join('tr_head_of_transport', 'tr_maintain_vehicle.assign_head_of_transport', '=', 'tr_head_of_transport.head_of_transport_code')
            ->join('tr_route_number', 'tr_maintain_vehicle.assign_route_number', '=', 'tr_route_number.route_code')
            ->join('tr_transport_type', 'tr_maintain_vehicle.assign_transport_type', '=', 'tr_transport_type.transport_type_code')
            ->join('tr_transport_nature', 'tr_maintain_vehicle.assign_transport_nature', '=', 'tr_transport_nature.transport_nature_code')

            ->where('tr_maintain_vehicle.status', 'Active')

            ->orderBy('tr_maintain_vehicle.id', 'DESC')

            ->select('tr_maintain_vehicle.*', 'tr_head_of_transport.head_of_transport_title', 'tr_route_number.route_title', 'tr_transport_type.transport_type_title', 'tr_transport_nature.transport_nature_title')->get();

        return view('accounts.transport.maintain_vehicle.maintainVehicleForm', compact('data_list', 'companies'));
    }


    public function getcompanytitlebyid_formaintainVehicle(Request $request)
    {
        $input = $request->all();
        $assign_company = strtoupper($input['assign_company']);
        $assign_head_of_transport = strtoupper($input['assign_head_of_transport']);
        $assign_transport_type = strtoupper($input['assign_transport_type']);
        $assign_transport_nature = strtoupper($input['assign_transport_nature']);
        $route_details = strtoupper($input['route_details']);
        $route_distance_km = strtoupper($input['route_distance_km']);
        $title_of_vehicle = strtoupper($input['title_of_vehicle']);
        $no_of_seats = strtoupper($input['no_of_seats']);
        $make = strtoupper($input['make']);
        $model = strtoupper($input['model']);
        $chasis_no = strtoupper($input['chasis_no']);
        $engine_no = strtoupper($input['engine_no']);
        $vehicle_no = strtoupper($input['vehicle_no']);
        $assign_route_number = strtoupper($input['assign_route_number']);
        $seat_no_range_from = strtoupper($input['seat_no_range_from']);
        $seat_no_range_to = strtoupper($input['seat_no_range_to']);

        $get_company_title = DB::select("select * from acc_companies where company_code='" . $assign_company . "'");

        if ($get_company_title) {

            $company_title = $get_company_title[0]->company_name;
        } else {

            $company_title = "";
        }

        /////////

        $head_of_transport_dropdown_data = DB::table('tr_head_of_transport')->select('*')->where('assign_company', $assign_company)->get();

        $head_of_transport_dropdown = '';
        $head_of_transport_dropdown .= '<option value="">Select</option>';
        foreach ($head_of_transport_dropdown_data as $row) {
            $head_of_transport_dropdown .= '<option value="' . $row->head_of_transport_code . '">' . $row->head_of_transport_title . ' - (' . $row->head_of_transport_code . ')</option>';
        }

        /////////


        /////////

        $route_number_dropdown_data = DB::table('tr_route_number')->select('*')->where('assign_company', $assign_company)->get();

        $route_number_dropdown = '';
        $route_number_dropdown .= '<option value="">Select</option>';
        foreach ($route_number_dropdown_data as $row) {
            $route_number_dropdown .= '<option value="' . $row->route_code . '">' . $row->route_title . ' - (' . $row->route_code . ')</option>';
        }

        /////////


        /////////

        $transport_type_dropdown_data = DB::table('tr_transport_type')->select('*')->where('assign_company', $assign_company)->get();

        $transport_type_dropdown = '';
        $transport_type_dropdown .= '<option value="">Select</option>';
        foreach ($transport_type_dropdown_data as $row) {
            $transport_type_dropdown .= '<option value="' . $row->transport_type_code . '">' . $row->transport_type_title . ' - (' . $row->transport_type_code . ')</option>';
        }

        /////////


        /////////

        $transport_nature_dropdown_data = DB::table('tr_transport_nature')->select('*')->where('assign_company', $assign_company)->get();

        $transport_nature_dropdown = '';
        $transport_nature_dropdown .= '<option value="">Select</option>';
        foreach ($transport_nature_dropdown_data as $row) {
            $transport_nature_dropdown .= '<option value="' . $row->transport_nature_code . '">' . $row->transport_nature_title . ' - (' . $row->transport_nature_code . ')</option>';
        }

        /////////

        $check_duplicate = DB::select("select * from tr_maintain_vehicle where assign_company='" . $assign_company . "' and assign_head_of_transport='" . $assign_head_of_transport . "'  and make ='" . $make  . "' and model ='" . $model  . "' and chasis_no ='" . $chasis_no  . "' and engine_no ='" . $engine_no  . "' and vehicle_no ='" . $vehicle_no  . "'");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  Check Duplicate
        $output = [
            'response' =>
            [
                'company_title' => $company_title,
                'head_of_transport_dropdown' => $head_of_transport_dropdown,
                'route_number_dropdown' => $route_number_dropdown,
                'transport_type_dropdown' => $transport_type_dropdown,
                'transport_nature_dropdown' => $transport_nature_dropdown,
                'duplicate_error' => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }

    public function gethead_of_transporttitlebyid_formaintainVehicle(Request $request)
    {
        $input = $request->all();
        $assign_company = strtoupper($input['assign_company']);
        $assign_head_of_transport = strtoupper($input['assign_head_of_transport']);
        $assign_transport_type = strtoupper($input['assign_transport_type']);
        $assign_transport_nature = strtoupper($input['assign_transport_nature']);
        $route_details = strtoupper($input['route_details']);
        $route_distance_km = strtoupper($input['route_distance_km']);
        $title_of_vehicle = strtoupper($input['title_of_vehicle']);
        $no_of_seats = strtoupper($input['no_of_seats']);
        $make = strtoupper($input['make']);
        $model = strtoupper($input['model']);
        $chasis_no = strtoupper($input['chasis_no']);
        $engine_no = strtoupper($input['engine_no']);
        $vehicle_no = strtoupper($input['vehicle_no']);
        $assign_route_number = strtoupper($input['assign_route_number']);
        $seat_no_range_from = strtoupper($input['seat_no_range_from']);
        $seat_no_range_to = strtoupper($input['seat_no_range_to']);

        $get_head_of_transport_title = DB::select("select * from tr_head_of_transport where assign_company='" . $assign_company . "' and head_of_transport_code='" . $assign_head_of_transport . "'");

        if ($get_head_of_transport_title) {

            $head_of_transport_title = $get_head_of_transport_title[0]->head_of_transport_title;
        } else {

            $head_of_transport_title = "";
        }

        //  Check Duplicate
        $check_duplicate = DB::select("select * from tr_maintain_vehicle where assign_company='" . $assign_company . "' and assign_head_of_transport='" . $assign_head_of_transport . "'  and make ='" . $make  . "' and model ='" . $model  . "' and chasis_no ='" . $chasis_no  . "' and engine_no ='" . $engine_no  . "' and vehicle_no ='" . $vehicle_no  . "'");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  Check Duplicate
        $output = [
            'response' =>
            [
                'head_of_transport_title' => $head_of_transport_title,
                'duplicate_error' => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }

    public function getroute_numbertitlebyid_formaintainVehicle(Request $request)
    {
        $input = $request->all();
        $assign_company = strtoupper($input['assign_company']);
        $assign_head_of_transport = strtoupper($input['assign_head_of_transport']);
        $assign_transport_type = strtoupper($input['assign_transport_type']);
        $assign_transport_nature = strtoupper($input['assign_transport_nature']);
        $route_details = strtoupper($input['route_details']);
        $route_distance_km = strtoupper($input['route_distance_km']);
        $title_of_vehicle = strtoupper($input['title_of_vehicle']);
        $no_of_seats = strtoupper($input['no_of_seats']);
        $make = strtoupper($input['make']);
        $model = strtoupper($input['model']);
        $chasis_no = strtoupper($input['chasis_no']);
        $engine_no = strtoupper($input['engine_no']);
        $vehicle_no = strtoupper($input['vehicle_no']);
        $assign_route_number = strtoupper($input['assign_route_number']);
        $seat_no_range_from = strtoupper($input['seat_no_range_from']);
        $seat_no_range_to = strtoupper($input['seat_no_range_to']);

        $get_route_number_title = DB::select("select * from tr_route_number where assign_company='" . $assign_company . "' and route_code='" . $assign_route_number . "'");

        if ($get_route_number_title) {

            $route_number_title = $get_route_number_title[0]->route_title;
        } else {

            $route_number_title = "";
        }

        //  Check Duplicate
        $check_duplicate = DB::select("select * from tr_maintain_vehicle where assign_company='" . $assign_company . "' and assign_head_of_transport='" . $assign_head_of_transport . "'  and make ='" . $make  . "' and model ='" . $model  . "' and chasis_no ='" . $chasis_no  . "' and engine_no ='" . $engine_no  . "' and vehicle_no ='" . $vehicle_no  . "'");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  Check Duplicate
        $output = [
            'response' =>
            [
                'route_number_title' => $route_number_title,
                'duplicate_error' => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }

    public function gettransport_typetitlebyid_formaintainVehicle(Request $request)
    {
        $input = $request->all();
        $assign_company = strtoupper($input['assign_company']);
        $assign_head_of_transport = strtoupper($input['assign_head_of_transport']);
        $assign_transport_type = strtoupper($input['assign_transport_type']);
        $assign_transport_nature = strtoupper($input['assign_transport_nature']);
        $route_details = strtoupper($input['route_details']);
        $route_distance_km = strtoupper($input['route_distance_km']);
        $title_of_vehicle = strtoupper($input['title_of_vehicle']);
        $no_of_seats = strtoupper($input['no_of_seats']);
        $make = strtoupper($input['make']);
        $model = strtoupper($input['model']);
        $chasis_no = strtoupper($input['chasis_no']);
        $engine_no = strtoupper($input['engine_no']);
        $vehicle_no = strtoupper($input['vehicle_no']);
        $assign_route_number = strtoupper($input['assign_route_number']);
        $seat_no_range_from = strtoupper($input['seat_no_range_from']);
        $seat_no_range_to = strtoupper($input['seat_no_range_to']);

        $get_transport_type_title = DB::select("select * from tr_transport_type where assign_company='" . $assign_company . "' and transport_type_code='" . $assign_transport_type . "'");

        if ($get_transport_type_title) {

            $transport_type_title = $get_transport_type_title[0]->transport_type_title;
        } else {

            $transport_type_title = "";
        }

        //  Check Duplicate
        $check_duplicate = DB::select("select * from tr_maintain_vehicle where assign_company='" . $assign_company . "' and assign_head_of_transport='" . $assign_head_of_transport . "'  and make ='" . $make  . "' and model ='" . $model  . "' and chasis_no ='" . $chasis_no  . "' and engine_no ='" . $engine_no  . "' and vehicle_no ='" . $vehicle_no  . "'");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  Check Duplicate
        $output = [
            'response' =>
            [
                'transport_type_title' => $transport_type_title,
                'duplicate_error' => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }


    public function gettransport_naturetitlebyid_formaintainVehicle(Request $request)
    {
        $input = $request->all();
        $assign_company = strtoupper($input['assign_company']);
        $assign_head_of_transport = strtoupper($input['assign_head_of_transport']);
        $assign_transport_type = strtoupper($input['assign_transport_type']);
        $assign_transport_nature = strtoupper($input['assign_transport_nature']);
        $route_details = strtoupper($input['route_details']);
        $route_distance_km = strtoupper($input['route_distance_km']);
        $title_of_vehicle = strtoupper($input['title_of_vehicle']);
        $no_of_seats = strtoupper($input['no_of_seats']);
        $make = strtoupper($input['make']);
        $model = strtoupper($input['model']);
        $chasis_no = strtoupper($input['chasis_no']);
        $engine_no = strtoupper($input['engine_no']);
        $vehicle_no = strtoupper($input['vehicle_no']);
        $assign_route_number = strtoupper($input['assign_route_number']);
        $seat_no_range_from = strtoupper($input['seat_no_range_from']);
        $seat_no_range_to = strtoupper($input['seat_no_range_to']);

        $get_transport_nature_title = DB::select("select * from tr_transport_nature where assign_company='" . $assign_company . "' and transport_nature_code='" . $assign_transport_nature . "'");

        if ($get_transport_nature_title) {

            $transport_nature_title = $get_transport_nature_title[0]->transport_nature_title;
        } else {

            $transport_nature_title = "";
        }

        //  Check Duplicate
        $check_duplicate = DB::select("select * from tr_maintain_vehicle where assign_company='" . $assign_company . "' and assign_head_of_transport='" . $assign_head_of_transport . "'  and make ='" . $make  . "' and model ='" . $model  . "' and chasis_no ='" . $chasis_no  . "' and engine_no ='" . $engine_no  . "' and vehicle_no ='" . $vehicle_no  . "'");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  Check Duplicate
        $output = [
            'response' =>
            [
                'transport_nature_title' => $transport_nature_title,
                'duplicate_error' => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }


    public function maintainVehicleSubmit(Request $request)
    {
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'assign_company' => 'required',
                'assign_head_of_transport' => 'required',
                'assign_transport_type' => 'required',
                'assign_transport_nature' => 'required',
                'route_details' => 'required',
                'route_distance_km' => 'required',
                'title_of_vehicle' => 'required',
                'no_of_seats' => 'required',
                'make' => 'required',
                'model' => 'required',
                'chasis_no' => 'required',
                'engine_no' => 'required',
                'vehicle_no' => 'required',
                'assign_route_number' => 'required',
                'seat_no_range_from' => 'required',
                'seat_no_range_to' => 'required',
            ],
            [
                'assign_company.required' => 'This Field is Required',
                'assign_head_of_transport.required' => 'This Field is Required',
                'assign_transport_type.required' => 'This Field is Required',
                'assign_transport_nature.required' => 'This Field is Required',
                'route_details.required' => 'This Field is Required',
                'route_distance_km.required' => 'This Field is Required',
                'title_of_vehicle.required' => 'This Field is Required',
                'no_of_seats.required' => 'This Field is Required',
                'make.required' => 'This Field is Required',
                'model.required' => 'This Field is Required',
                'chasis_no.required' => 'This Field is Required',
                'engine_no.required' => 'This Field is Required',
                'vehicle_no.required' => 'This Field is Required',
                'assign_route_number.required' => 'This Field is Required',
                'seat_no_range_from.required' => 'This Field is Required',
                'seat_no_range_to.required' => 'This Field is Required',
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $userprofile = $request->session()->get('userinfo');

        $data = $request->all();

        $save_data = MaintainVehicle::create(
            [
                'assign_company' => strtoupper($data['assign_company']),
                'assign_head_of_transport' => strtoupper($data['assign_head_of_transport']),
                'assign_transport_type' => strtoupper($data['assign_transport_type']),
                'assign_transport_nature' => strtoupper($data['assign_transport_nature']),
                'route_details' => strtoupper($data['route_details']),
                'route_distance_km' => strtoupper($data['route_distance_km']),
                'title_of_vehicle' => strtoupper($data['title_of_vehicle']),
                'no_of_seats' => strtoupper($data['no_of_seats']),
                'make' => strtoupper($data['make']),
                'model' => strtoupper($data['model']),
                'chasis_no' => strtoupper($data['chasis_no']),
                'engine_no' => strtoupper($data['engine_no']),
                'vehicle_no' => strtoupper($data['vehicle_no']),
                'assign_route_number' => strtoupper($data['assign_route_number']),
                'seat_no_range_from' => strtoupper($data['seat_no_range_from']),
                'created_by' => $userprofile->emp_id,
            ]
        );

        return redirect('/form/maintain_vehicle')->with('success', 'Record Added Successfully');
    }

    public function checkduplicatedata_formaintainVehicle(Request $request)
    {
        $input = $request->all();
        $assign_company = strtoupper($input['assign_company']);
        $assign_head_of_transport = strtoupper($input['assign_head_of_transport']);
        $assign_transport_type = strtoupper($input['assign_transport_type']);
        $assign_transport_nature = strtoupper($input['assign_transport_nature']);
        $route_details = strtoupper($input['route_details']);
        $route_distance_km = strtoupper($input['route_distance_km']);
        $title_of_vehicle = strtoupper($input['title_of_vehicle']);
        $no_of_seats = strtoupper($input['no_of_seats']);
        $make = strtoupper($input['make']);
        $model = strtoupper($input['model']);
        $chasis_no = strtoupper($input['chasis_no']);
        $engine_no = strtoupper($input['engine_no']);
        $vehicle_no = strtoupper($input['vehicle_no']);
        $assign_route_number = strtoupper($input['assign_route_number']);
        $seat_no_range_from = strtoupper($input['seat_no_range_from']);
        $seat_no_range_to = strtoupper($input['seat_no_range_to']);

        // $check_duplicate = DB::select("select * from tr_maintain_vehicle where assign_company='" . $assign_company . "' and assign_head_of_transport='" . $assign_head_of_transport . "' and assign_route_number='" . $assign_route_number . "' and assign_transport_type='" . $assign_transport_type . "' and assign_transport_nature='" . $assign_transport_nature . "' and route_details='" . $route_details . "' and route_distance_km='" . $route_distance_km . "' and title_of_vehicle ='" . $title_of_vehicle  . "' and no_of_seats ='" . $no_of_seats  . "' and make ='" . $make  . "' and model ='" . $model  . "'  and chasis_no ='" . $chasis_no  . "' and engine_no ='" . $engine_no  . "' and vehicle_no ='" . $vehicle_no  . "' and seat_no_range_from ='" . $seat_no_range_from  . "' and seat_no_range_to ='" . $seat_no_range_to  . "'");

        $check_duplicate = DB::select("select * from tr_maintain_vehicle where assign_company='" . $assign_company . "' and assign_head_of_transport='" . $assign_head_of_transport . "'  and make ='" . $make  . "' and model ='" . $model  . "' and chasis_no ='" . $chasis_no  . "' and engine_no ='" . $engine_no  . "' and vehicle_no ='" . $vehicle_no  . "'");


        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  Check Duplicate
        $output = [
            'response' =>
            [
                'duplicate_error' => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }




    //*************************************** Create Maintain Vehicle List With Vehicle Details *************************************** //







    //*************************************** Assign Employees Grade To Allow Vehicles *************************************** //




    public function assignEmployeesGradeVehicleList()
    {
        $data_list = DB::table('tr_assign_employees_grade_vehicle')

            ->join('tr_head_of_transport', 'tr_assign_employees_grade_vehicle.assign_head_of_transport', '=', 'tr_head_of_transport.head_of_transport_code')
            ->join('tr_route_number', 'tr_assign_employees_grade_vehicle.assign_route_number', '=', 'tr_route_number.route_code')
            ->join('tr_transport_type', 'tr_assign_employees_grade_vehicle.assign_transport_type', '=', 'tr_transport_type.transport_type_code')
            ->join('tr_transport_nature', 'tr_assign_employees_grade_vehicle.assign_transport_nature', '=', 'tr_transport_nature.transport_nature_code')

            ->where('tr_assign_employees_grade_vehicle.status', 'Active')

            ->orderBy('tr_assign_employees_grade_vehicle.id', 'DESC')

            ->select('tr_assign_employees_grade_vehicle.*', 'tr_head_of_transport.head_of_transport_title', 'tr_route_number.route_title', 'tr_transport_type.transport_type_title', 'tr_transport_nature.transport_nature_title')->get();

        return view('accounts.transport.assign_employees_grade_vehicle.assignEmployeesGradeVehicleList', compact('data_list'));
    }


    public function assignEmployeesGradeVehicleForm()
    {
        $companies = DB::table('acc_companies')->select('*')->get();

        $data_list = DB::table('tr_assign_employees_grade_vehicle')

            ->join('tr_head_of_transport', 'tr_assign_employees_grade_vehicle.assign_head_of_transport', '=', 'tr_head_of_transport.head_of_transport_code')
            ->join('tr_route_number', 'tr_assign_employees_grade_vehicle.assign_route_number', '=', 'tr_route_number.route_code')
            ->join('tr_transport_type', 'tr_assign_employees_grade_vehicle.assign_transport_type', '=', 'tr_transport_type.transport_type_code')
            ->join('tr_transport_nature', 'tr_assign_employees_grade_vehicle.assign_transport_nature', '=', 'tr_transport_nature.transport_nature_code')

            ->where('tr_assign_employees_grade_vehicle.status', 'Active')

            ->orderBy('tr_assign_employees_grade_vehicle.id', 'DESC')

            ->select('tr_assign_employees_grade_vehicle.*', 'tr_head_of_transport.head_of_transport_title', 'tr_route_number.route_title', 'tr_transport_type.transport_type_title', 'tr_transport_nature.transport_nature_title')->get();

        return view('accounts.transport.assign_employees_grade_vehicle.assignEmployeesGradeVehicleForm', compact('data_list', 'companies'));
    }


    public function getcompanytitlebyid_forassignEmployeesGradeVehicle(Request $request)
    {
        $input = $request->all();
        $assign_company = strtoupper($input['assign_company']);
        $assign_head_of_transport = strtoupper($input['assign_head_of_transport']);
        $assign_transport_type = strtoupper($input['assign_transport_type']);
        $assign_transport_nature = strtoupper($input['assign_transport_nature']);
        $route_details = strtoupper($input['route_details']);
        $route_distance_km = strtoupper($input['route_distance_km']);
        $title_of_vehicle = strtoupper($input['title_of_vehicle']);
        $no_of_seats = strtoupper($input['no_of_seats']);
        $make = strtoupper($input['make']);
        $model = strtoupper($input['model']);
        $chasis_no = strtoupper($input['chasis_no']);
        $engine_no = strtoupper($input['engine_no']);
        $vehicle_no = strtoupper($input['vehicle_no']);
        $assign_route_number = strtoupper($input['assign_route_number']);
        $assign_grade_from = strtoupper($input['assign_grade_from']);
        $assign_grade_to = strtoupper($input['assign_grade_to']);

        $get_company_title = DB::select("select * from acc_companies where company_code='" . $assign_company . "'");

        if ($get_company_title) {

            $company_title = $get_company_title[0]->company_name;
        } else {

            $company_title = "";
        }

        /////////

        $head_of_transport_dropdown_data = DB::table('tr_head_of_transport')->select('*')->where('assign_company', $assign_company)->get();

        $head_of_transport_dropdown = '';
        $head_of_transport_dropdown .= '<option value="">Select</option>';
        foreach ($head_of_transport_dropdown_data as $row) {
            $head_of_transport_dropdown .= '<option value="' . $row->head_of_transport_code . '">' . $row->head_of_transport_title . ' - (' . $row->head_of_transport_code . ')</option>';
        }

        /////////


        /////////

        $route_number_dropdown_data = DB::table('tr_route_number')->select('*')->where('assign_company', $assign_company)->get();

        $route_number_dropdown = '';
        $route_number_dropdown .= '<option value="">Select</option>';
        foreach ($route_number_dropdown_data as $row) {
            $route_number_dropdown .= '<option value="' . $row->route_code . '">' . $row->route_title . ' - (' . $row->route_code . ')</option>';
        }

        /////////


        /////////

        $transport_type_dropdown_data = DB::table('tr_transport_type')->select('*')->where('assign_company', $assign_company)->get();

        $transport_type_dropdown = '';
        $transport_type_dropdown .= '<option value="">Select</option>';
        foreach ($transport_type_dropdown_data as $row) {
            $transport_type_dropdown .= '<option value="' . $row->transport_type_code . '">' . $row->transport_type_title . ' - (' . $row->transport_type_code . ')</option>';
        }

        /////////


        /////////

        $transport_nature_dropdown_data = DB::table('tr_transport_nature')->select('*')->where('assign_company', $assign_company)->get();

        $transport_nature_dropdown = '';
        $transport_nature_dropdown .= '<option value="">Select</option>';
        foreach ($transport_nature_dropdown_data as $row) {
            $transport_nature_dropdown .= '<option value="' . $row->transport_nature_code . '">' . $row->transport_nature_title . ' - (' . $row->transport_nature_code . ')</option>';
        }

        /////////

        $grade_dropdown_data = DB::table('employees')->select('grade')->distinct()->orderBy('grade', 'asc')->get();

        $grade_dropdown = '';
        $grade_dropdown .= '<option value="">Select</option>';
        foreach ($grade_dropdown_data as $row) {
            $grade_dropdown .= '<option value="' . $row->grade . '">' . $row->grade . ' </option>';
        }

        /////////

        $check_duplicate = DB::select("select * from tr_assign_employees_grade_vehicle where assign_company='" . $assign_company . "' and assign_head_of_transport='" . $assign_head_of_transport . "'  and make ='" . $make  . "' and model ='" . $model  . "' and chasis_no ='" . $chasis_no  . "' and engine_no ='" . $engine_no  . "' and vehicle_no ='" . $vehicle_no  . "'");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  Check Duplicate
        $output = [
            'response' =>
            [
                'company_title' => $company_title,
                'head_of_transport_dropdown' => $head_of_transport_dropdown,
                'route_number_dropdown' => $route_number_dropdown,
                'transport_type_dropdown' => $transport_type_dropdown,
                'transport_nature_dropdown' => $transport_nature_dropdown,
                'grade_dropdown' => $grade_dropdown,
                'duplicate_error' => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }

    public function gethead_of_transporttitlebyid_forassignEmployeesGradeVehicle(Request $request)
    {
        $input = $request->all();
        $assign_company = strtoupper($input['assign_company']);
        $assign_head_of_transport = strtoupper($input['assign_head_of_transport']);
        $assign_transport_type = strtoupper($input['assign_transport_type']);
        $assign_transport_nature = strtoupper($input['assign_transport_nature']);
        $route_details = strtoupper($input['route_details']);
        $route_distance_km = strtoupper($input['route_distance_km']);
        $title_of_vehicle = strtoupper($input['title_of_vehicle']);
        $no_of_seats = strtoupper($input['no_of_seats']);
        $make = strtoupper($input['make']);
        $model = strtoupper($input['model']);
        $chasis_no = strtoupper($input['chasis_no']);
        $engine_no = strtoupper($input['engine_no']);
        $vehicle_no = strtoupper($input['vehicle_no']);
        $assign_route_number = strtoupper($input['assign_route_number']);
        $assign_grade_from = strtoupper($input['assign_grade_from']);
        $assign_grade_to = strtoupper($input['assign_grade_to']);

        $get_head_of_transport_title = DB::select("select * from tr_head_of_transport where assign_company='" . $assign_company . "' and head_of_transport_code='" . $assign_head_of_transport . "'");

        if ($get_head_of_transport_title) {

            $head_of_transport_title = $get_head_of_transport_title[0]->head_of_transport_title;
        } else {

            $head_of_transport_title = "";
        }

        //  Check Duplicate
        $check_duplicate = DB::select("select * from tr_assign_employees_grade_vehicle where assign_company='" . $assign_company . "' and assign_head_of_transport='" . $assign_head_of_transport . "'  and make ='" . $make  . "' and model ='" . $model  . "' and chasis_no ='" . $chasis_no  . "' and engine_no ='" . $engine_no  . "' and vehicle_no ='" . $vehicle_no  . "'");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  Check Duplicate
        $output = [
            'response' =>
            [
                'head_of_transport_title' => $head_of_transport_title,
                'duplicate_error' => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }

    public function getroute_numbertitlebyid_forassignEmployeesGradeVehicle(Request $request)
    {
        $input = $request->all();
        $assign_company = strtoupper($input['assign_company']);
        $assign_head_of_transport = strtoupper($input['assign_head_of_transport']);
        $assign_transport_type = strtoupper($input['assign_transport_type']);
        $assign_transport_nature = strtoupper($input['assign_transport_nature']);
        $route_details = strtoupper($input['route_details']);
        $route_distance_km = strtoupper($input['route_distance_km']);
        $title_of_vehicle = strtoupper($input['title_of_vehicle']);
        $no_of_seats = strtoupper($input['no_of_seats']);
        $make = strtoupper($input['make']);
        $model = strtoupper($input['model']);
        $chasis_no = strtoupper($input['chasis_no']);
        $engine_no = strtoupper($input['engine_no']);
        $vehicle_no = strtoupper($input['vehicle_no']);
        $assign_route_number = strtoupper($input['assign_route_number']);
        $assign_grade_from = strtoupper($input['assign_grade_from']);
        $assign_grade_to = strtoupper($input['assign_grade_to']);

        $get_route_number_title = DB::select("select * from tr_route_number where assign_company='" . $assign_company . "' and route_code='" . $assign_route_number . "'");

        if ($get_route_number_title) {

            $route_number_title = $get_route_number_title[0]->route_title;
        } else {

            $route_number_title = "";
        }

        //  Check Duplicate
        $check_duplicate = DB::select("select * from tr_assign_employees_grade_vehicle where assign_company='" . $assign_company . "' and assign_head_of_transport='" . $assign_head_of_transport . "'  and make ='" . $make  . "' and model ='" . $model  . "' and chasis_no ='" . $chasis_no  . "' and engine_no ='" . $engine_no  . "' and vehicle_no ='" . $vehicle_no  . "'");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  Check Duplicate
        $output = [
            'response' =>
            [
                'route_number_title' => $route_number_title,
                'duplicate_error' => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }

    public function gettransport_typetitlebyid_forassignEmployeesGradeVehicle(Request $request)
    {
        $input = $request->all();
        $assign_company = strtoupper($input['assign_company']);
        $assign_head_of_transport = strtoupper($input['assign_head_of_transport']);
        $assign_transport_type = strtoupper($input['assign_transport_type']);
        $assign_transport_nature = strtoupper($input['assign_transport_nature']);
        $route_details = strtoupper($input['route_details']);
        $route_distance_km = strtoupper($input['route_distance_km']);
        $title_of_vehicle = strtoupper($input['title_of_vehicle']);
        $no_of_seats = strtoupper($input['no_of_seats']);
        $make = strtoupper($input['make']);
        $model = strtoupper($input['model']);
        $chasis_no = strtoupper($input['chasis_no']);
        $engine_no = strtoupper($input['engine_no']);
        $vehicle_no = strtoupper($input['vehicle_no']);
        $assign_route_number = strtoupper($input['assign_route_number']);
        $assign_grade_from = strtoupper($input['assign_grade_from']);
        $assign_grade_to = strtoupper($input['assign_grade_to']);

        $get_transport_type_title = DB::select("select * from tr_transport_type where assign_company='" . $assign_company . "' and transport_type_code='" . $assign_transport_type . "'");

        if ($get_transport_type_title) {

            $transport_type_title = $get_transport_type_title[0]->transport_type_title;
        } else {

            $transport_type_title = "";
        }

        //  Check Duplicate
        $check_duplicate = DB::select("select * from tr_assign_employees_grade_vehicle where assign_company='" . $assign_company . "' and assign_head_of_transport='" . $assign_head_of_transport . "'  and make ='" . $make  . "' and model ='" . $model  . "' and chasis_no ='" . $chasis_no  . "' and engine_no ='" . $engine_no  . "' and vehicle_no ='" . $vehicle_no  . "'");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  Check Duplicate
        $output = [
            'response' =>
            [
                'transport_type_title' => $transport_type_title,
                'duplicate_error' => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }


    public function gettransport_naturetitlebyid_forassignEmployeesGradeVehicle(Request $request)
    {
        $input = $request->all();
        $assign_company = strtoupper($input['assign_company']);
        $assign_head_of_transport = strtoupper($input['assign_head_of_transport']);
        $assign_transport_type = strtoupper($input['assign_transport_type']);
        $assign_transport_nature = strtoupper($input['assign_transport_nature']);
        $route_details = strtoupper($input['route_details']);
        $route_distance_km = strtoupper($input['route_distance_km']);
        $title_of_vehicle = strtoupper($input['title_of_vehicle']);
        $no_of_seats = strtoupper($input['no_of_seats']);
        $make = strtoupper($input['make']);
        $model = strtoupper($input['model']);
        $chasis_no = strtoupper($input['chasis_no']);
        $engine_no = strtoupper($input['engine_no']);
        $vehicle_no = strtoupper($input['vehicle_no']);
        $assign_route_number = strtoupper($input['assign_route_number']);
        $assign_grade_from = strtoupper($input['assign_grade_from']);
        $assign_grade_to = strtoupper($input['assign_grade_to']);

        $get_transport_nature_title = DB::select("select * from tr_transport_nature where assign_company='" . $assign_company . "' and transport_nature_code='" . $assign_transport_nature . "'");

        if ($get_transport_nature_title) {

            $transport_nature_title = $get_transport_nature_title[0]->transport_nature_title;
        } else {

            $transport_nature_title = "";
        }

        //  Check Duplicate
        $check_duplicate = DB::select("select * from tr_assign_employees_grade_vehicle where assign_company='" . $assign_company . "' and assign_head_of_transport='" . $assign_head_of_transport . "'  and make ='" . $make  . "' and model ='" . $model  . "' and chasis_no ='" . $chasis_no  . "' and engine_no ='" . $engine_no  . "' and vehicle_no ='" . $vehicle_no  . "'");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  Check Duplicate
        $output = [
            'response' =>
            [
                'transport_nature_title' => $transport_nature_title,
                'duplicate_error' => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }


    public function assignEmployeesGradeVehicleSubmit(Request $request)
    {
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'assign_company' => 'required',
                'assign_head_of_transport' => 'required',
                'assign_transport_type' => 'required',
                'assign_transport_nature' => 'required',
                'route_details' => 'required',
                'route_distance_km' => 'required',
                'title_of_vehicle' => 'required',
                'no_of_seats' => 'required',
                'make' => 'required',
                'model' => 'required',
                'chasis_no' => 'required',
                'engine_no' => 'required',
                'vehicle_no' => 'required',
                'assign_route_number' => 'required',
                'assign_grade_from' => 'required',
                'assign_grade_to' => 'required',
            ],
            [
                'assign_company.required' => 'This Field is Required',
                'assign_head_of_transport.required' => 'This Field is Required',
                'assign_transport_type.required' => 'This Field is Required',
                'assign_transport_nature.required' => 'This Field is Required',
                'route_details.required' => 'This Field is Required',
                'route_distance_km.required' => 'This Field is Required',
                'title_of_vehicle.required' => 'This Field is Required',
                'no_of_seats.required' => 'This Field is Required',
                'make.required' => 'This Field is Required',
                'model.required' => 'This Field is Required',
                'chasis_no.required' => 'This Field is Required',
                'engine_no.required' => 'This Field is Required',
                'vehicle_no.required' => 'This Field is Required',
                'assign_route_number.required' => 'This Field is Required',
                'assign_grade_from.required' => 'This Field is Required',
                'assign_grade_to.required' => 'This Field is Required',
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $userprofile = $request->session()->get('userinfo');

        $data = $request->all();

        $save_data = AssignEmployeesGradeVehicle::create(
            [
                'assign_company' => strtoupper($data['assign_company']),
                'assign_head_of_transport' => strtoupper($data['assign_head_of_transport']),
                'assign_transport_type' => strtoupper($data['assign_transport_type']),
                'assign_transport_nature' => strtoupper($data['assign_transport_nature']),
                'route_details' => strtoupper($data['route_details']),
                'route_distance_km' => strtoupper($data['route_distance_km']),
                'title_of_vehicle' => strtoupper($data['title_of_vehicle']),
                'no_of_seats' => strtoupper($data['no_of_seats']),
                'make' => strtoupper($data['make']),
                'model' => strtoupper($data['model']),
                'chasis_no' => strtoupper($data['chasis_no']),
                'engine_no' => strtoupper($data['engine_no']),
                'vehicle_no' => strtoupper($data['vehicle_no']),
                'assign_route_number' => strtoupper($data['assign_route_number']),
                'assign_grade_from' => strtoupper($data['assign_grade_from']),
                'assign_grade_to' => strtoupper($data['assign_grade_to']),
                'created_by' => $userprofile->emp_id,
            ]
        );

        return redirect('/form/assign_employees_grade_vehicle')->with('success', 'Record Added Successfully');
    }

    public function checkduplicatedata_forassignEmployeesGradeVehicle(Request $request)
    {
        $input = $request->all();
        $assign_company = strtoupper($input['assign_company']);
        $assign_head_of_transport = strtoupper($input['assign_head_of_transport']);
        $assign_transport_type = strtoupper($input['assign_transport_type']);
        $assign_transport_nature = strtoupper($input['assign_transport_nature']);
        $route_details = strtoupper($input['route_details']);
        $route_distance_km = strtoupper($input['route_distance_km']);
        $title_of_vehicle = strtoupper($input['title_of_vehicle']);
        $no_of_seats = strtoupper($input['no_of_seats']);
        $make = strtoupper($input['make']);
        $model = strtoupper($input['model']);
        $chasis_no = strtoupper($input['chasis_no']);
        $engine_no = strtoupper($input['engine_no']);
        $vehicle_no = strtoupper($input['vehicle_no']);
        $assign_route_number = strtoupper($input['assign_route_number']);
        $assign_grade_from = strtoupper($input['assign_grade_from']);
        $assign_grade_to = strtoupper($input['assign_grade_to']);

        $check_duplicate = DB::select("select * from tr_assign_employees_grade_vehicle where assign_company='" . $assign_company . "' and assign_head_of_transport='" . $assign_head_of_transport . "'  and make ='" . $make  . "' and model ='" . $model  . "' and chasis_no ='" . $chasis_no  . "' and engine_no ='" . $engine_no  . "' and vehicle_no ='" . $vehicle_no  . "'");


        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  Check Duplicate
        $output = [
            'response' =>
            [
                'duplicate_error' => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }




    //*************************************** Assign Employees Grade To Allow Vehicles *************************************** //







    //*************************************** Set Staff In Vehicles For Pick & Drop *************************************** //




    public function setStaffVehicleList()
    {
        $data_list = DB::table('tr_set_staff_vehicle_pick_and_drop')->where('status', 'Active')->orderby('id', 'DESC')->get();

        return view('accounts.transport.set_staff_vehicle_pick_drop.setStaffVehicleList', compact('data_list'));
    }


    public function setStaffVehicleForm()
    {
        $companies = DB::table('acc_companies')->select('*')->get();

        $data_list = DB::table('tr_set_staff_vehicle_pick_and_drop')

            ->join('tr_transport_type', 'tr_set_staff_vehicle_pick_and_drop.assign_transport_type', '=', 'tr_transport_type.transport_type_code')
            ->join('tr_transport_nature', 'tr_set_staff_vehicle_pick_and_drop.assign_transport_nature', '=', 'tr_transport_nature.transport_nature_code')
            ->join('tr_route_number', 'tr_set_staff_vehicle_pick_and_drop.assign_route_number', '=', 'tr_route_number.route_code')
            ->join('employees', 'tr_set_staff_vehicle_pick_and_drop.assign_employee_number', '=', 'employees.emp_id')

            ->where('tr_set_staff_vehicle_pick_and_drop.status', 'Active')

            ->orderBy('tr_set_staff_vehicle_pick_and_drop.id', 'DESC')

            ->select('tr_set_staff_vehicle_pick_and_drop.*', 'tr_route_number.route_title', 'tr_transport_type.transport_type_title', 'tr_transport_nature.transport_nature_title', 'employees.emp_name', 'employees.grade')->get();

        return view('accounts.transport.set_staff_vehicle_pick_drop.setStaffVehicleForm', compact('data_list', 'companies'));
    }


    public function getcompanytitlebyid_forsetStaffVehicle(Request $request)
    {
        $input = $request->all();
        $assign_company = strtoupper($input['assign_company']);
        $assign_transport_type = strtoupper($input['assign_transport_type']);
        $assign_transport_nature = strtoupper($input['assign_transport_nature']);
        $assign_route_number = strtoupper($input['assign_route_number']);
        $assign_employee_number = strtoupper($input['assign_employee_number']);

        $get_company_title = DB::select("select * from acc_companies where company_code='" . $assign_company . "'");

        if ($get_company_title) {

            $company_title = $get_company_title[0]->company_name;
        } else {

            $company_title = "";
        }


        /////////

        $transport_type_dropdown_data = DB::table('tr_transport_type')->select('*')->where('assign_company', $assign_company)->get();

        $transport_type_dropdown = '';
        $transport_type_dropdown .= '<option value="">Select</option>';
        foreach ($transport_type_dropdown_data as $row) {
            $transport_type_dropdown .= '<option value="' . $row->transport_type_code . '">' . $row->transport_type_title . ' - (' . $row->transport_type_code . ')</option>';
        }

        /////////


        /////////

        $transport_nature_dropdown_data = DB::table('tr_transport_nature')->select('*')->where('assign_company', $assign_company)->get();

        $transport_nature_dropdown = '';
        $transport_nature_dropdown .= '<option value="">Select</option>';
        foreach ($transport_nature_dropdown_data as $row) {
            $transport_nature_dropdown .= '<option value="' . $row->transport_nature_code . '">' . $row->transport_nature_title . ' - (' . $row->transport_nature_code . ')</option>';
        }

        /////////


        /////////

        $route_number_dropdown_data = DB::table('tr_route_number')->select('*')->where('assign_company', $assign_company)->get();

        $route_number_dropdown = '';
        $route_number_dropdown .= '<option value="">Select</option>';
        foreach ($route_number_dropdown_data as $row) {
            $route_number_dropdown .= '<option value="' . $row->route_code . '">' . $row->route_title . ' - (' . $row->route_code . ')</option>';
        }

        /////////


        $employee_dropdown_data = DB::table('employees')->select('*')->distinct()->get();

        $employee_dropdown = '';
        $employee_dropdown .= '<option value="">Select</option>';
        foreach ($employee_dropdown_data as $row) {
            $employee_dropdown .= '<option value="' . $row->emp_id . '">' . $row->emp_name . ' - (' . $row->emp_id . ')</option>';
        }

        /////////

        $check_duplicate = DB::select("select * from tr_set_staff_vehicle_pick_and_drop where assign_company='" . $assign_company . "' and assign_transport_type='" . $assign_transport_type . "'  and assign_transport_nature ='" . $assign_transport_nature  . "' and assign_route_number ='" . $assign_route_number  . "' and assign_employee_number ='" . $assign_employee_number  . "'");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  Check Duplicate
        $output = [
            'response' =>
            [
                'company_title' => $company_title,
                'route_number_dropdown' => $route_number_dropdown,
                'transport_type_dropdown' => $transport_type_dropdown,
                'transport_nature_dropdown' => $transport_nature_dropdown,
                'employee_dropdown' => $employee_dropdown,
                'duplicate_error' => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }

    public function getemployee_numbertitlebyid_forsetStaffVehicle(Request $request)
    {
        $input = $request->all();
        $assign_company = strtoupper($input['assign_company']);
        $assign_transport_type = strtoupper($input['assign_transport_type']);
        $assign_transport_nature = strtoupper($input['assign_transport_nature']);
        $assign_route_number = strtoupper($input['assign_route_number']);
        $assign_employee_number = strtoupper($input['assign_employee_number']);

        $get_employee_title = DB::select("select * from employees where emp_id='" . $assign_employee_number . "'");

        if ($get_employee_title) {

            $employee_number_title = $get_employee_title[0]->emp_name;
        } else {

            $employee_number_title = "";
        }

        if ($get_employee_title) {

            $employee_grade_title = $get_employee_title[0]->grade;
        } else {

            $employee_grade_title = "";
        }

        //  Check Duplicate
        $check_duplicate = DB::select("select * from tr_set_staff_vehicle_pick_and_drop where assign_company='" . $assign_company . "' and assign_transport_type='" . $assign_transport_type . "'  and assign_transport_nature ='" . $assign_transport_nature  . "' and assign_route_number ='" . $assign_route_number  . "' and assign_employee_number ='" . $assign_employee_number  . "'");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  Check Duplicate
        $output = [
            'response' =>
            [
                'employee_number_title' => $employee_number_title,
                'employee_grade_title' => $employee_grade_title,
                'duplicate_error' => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }

    public function getroute_numbertitlebyid_forsetStaffVehicle(Request $request)
    {
        $input = $request->all();
        $assign_company = strtoupper($input['assign_company']);
        $assign_transport_type = strtoupper($input['assign_transport_type']);
        $assign_transport_nature = strtoupper($input['assign_transport_nature']);
        $assign_route_number = strtoupper($input['assign_route_number']);
        $assign_employee_number = strtoupper($input['assign_employee_number']);

        $get_route_number_title = DB::select("select * from tr_route_number where assign_company='" . $assign_company . "' and route_code='" . $assign_route_number . "'");

        if ($get_route_number_title) {

            $route_number_title = $get_route_number_title[0]->route_title;
        } else {

            $route_number_title = "";
        }

        //  Check Duplicate
        $check_duplicate = DB::select("select * from tr_set_staff_vehicle_pick_and_drop where assign_company='" . $assign_company . "' and assign_transport_type='" . $assign_transport_type . "'  and assign_transport_nature ='" . $assign_transport_nature  . "' and assign_route_number ='" . $assign_route_number  . "' and assign_employee_number ='" . $assign_employee_number  . "'");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  Check Duplicate
        $output = [
            'response' =>
            [
                'route_number_title' => $route_number_title,
                'duplicate_error' => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }

    public function gettransport_typetitlebyid_forsetStaffVehicle(Request $request)
    {
        $input = $request->all();
        $assign_company = strtoupper($input['assign_company']);
        $assign_transport_type = strtoupper($input['assign_transport_type']);
        $assign_transport_nature = strtoupper($input['assign_transport_nature']);
        $assign_route_number = strtoupper($input['assign_route_number']);
        $assign_employee_number = strtoupper($input['assign_employee_number']);

        $get_transport_type_title = DB::select("select * from tr_transport_type where assign_company='" . $assign_company . "' and transport_type_code='" . $assign_transport_type . "'");

        if ($get_transport_type_title) {

            $transport_type_title = $get_transport_type_title[0]->transport_type_title;
        } else {

            $transport_type_title = "";
        }

        //  Check Duplicate
        $check_duplicate = DB::select("select * from tr_set_staff_vehicle_pick_and_drop where assign_company='" . $assign_company . "' and assign_transport_type='" . $assign_transport_type . "'  and assign_transport_nature ='" . $assign_transport_nature  . "' and assign_route_number ='" . $assign_route_number  . "' and assign_employee_number ='" . $assign_employee_number  . "'");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  Check Duplicate
        $output = [
            'response' =>
            [
                'transport_type_title' => $transport_type_title,
                'duplicate_error' => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }


    public function gettransport_naturetitlebyid_forsetStaffVehicle(Request $request)
    {
        $input = $request->all();
        $assign_company = strtoupper($input['assign_company']);
        $assign_transport_type = strtoupper($input['assign_transport_type']);
        $assign_transport_nature = strtoupper($input['assign_transport_nature']);
        $assign_route_number = strtoupper($input['assign_route_number']);
        $assign_employee_number = strtoupper($input['assign_employee_number']);

        $get_transport_nature_title = DB::select("select * from tr_transport_nature where assign_company='" . $assign_company . "' and transport_nature_code='" . $assign_transport_nature . "'");

        if ($get_transport_nature_title) {

            $transport_nature_title = $get_transport_nature_title[0]->transport_nature_title;
        } else {

            $transport_nature_title = "";
        }

        //  Check Duplicate
        $check_duplicate = DB::select("select * from tr_set_staff_vehicle_pick_and_drop where assign_company='" . $assign_company . "' and assign_transport_type='" . $assign_transport_type . "'  and assign_transport_nature ='" . $assign_transport_nature  . "' and assign_route_number ='" . $assign_route_number  . "' and assign_employee_number ='" . $assign_employee_number  . "'");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  Check Duplicate
        $output = [
            'response' =>
            [
                'transport_nature_title' => $transport_nature_title,
                'duplicate_error' => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }


    public function setStaffVehicleSubmit(Request $request)
    {
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'assign_company' => 'required',
                'assign_transport_type' => 'required',
                'assign_transport_nature' => 'required',
                'assign_route_number' => 'required',
                'assign_employee_number' => 'required',
            ],
            [
                'assign_company.required' => 'This Field is Required',
                'assign_transport_type.required' => 'This Field is Required',
                'assign_transport_nature.required' => 'This Field is Required',
                'assign_route_number.required' => 'This Field is Required',
                'assign_employee_number.required' => 'This Field is Required',
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $userprofile = $request->session()->get('userinfo');

        $data = $request->all();

        // dd($data);
        $save_data = SetStaffVehiclePickDrop::create(
            [
                'assign_company' => strtoupper($data['assign_company']),
                'assign_transport_type' => strtoupper($data['assign_transport_type']),
                'assign_transport_nature' => strtoupper($data['assign_transport_nature']),
                'assign_route_number' => strtoupper($data['assign_route_number']),
                'assign_employee_number' => strtoupper($data['assign_employee_number']),
                'created_by' => $userprofile->emp_id,
            ]
        );

        return redirect('/form/set_staff_vehicle_pick_drop')->with('success', 'Record Added Successfully');
    }

    public function checkduplicatedata_forsetStaffVehicle(Request $request)
    {
        $input = $request->all();
        $assign_company = strtoupper($input['assign_company']);
        $assign_transport_type = strtoupper($input['assign_transport_type']);
        $assign_transport_nature = strtoupper($input['assign_transport_nature']);
        $assign_route_number = strtoupper($input['assign_route_number']);
        $assign_employee_number = strtoupper($input['assign_employee_number']);

        $check_duplicate = DB::select("select * from tr_set_staff_vehicle_pick_and_drop where assign_company='" . $assign_company . "' and assign_transport_type='" . $assign_transport_type . "'  and assign_transport_nature ='" . $assign_transport_nature  . "' and assign_route_number ='" . $assign_route_number  . "' and assign_employee_number ='" . $assign_employee_number  . "'");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  Check Duplicate
        $output = [
            'response' =>
            [
                'duplicate_error' => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }




    //*************************************** Set Staff In Vehicles For Pick & Drop *************************************** //








    //*************************************** Create Transport Agreement *************************************** //




    public function transportAgreementList()
    {
        $data_list = DB::table('tr_transport_agreement')

            ->join('tr_head_of_transport', 'tr_transport_agreement.assign_head_of_transport', '=', 'tr_head_of_transport.head_of_transport_code')
            // ->join('tr_route_number', 'tr_transport_agreement.assign_route_number', '=', 'tr_route_number.route_code')
            ->join('tr_transport_type', 'tr_transport_agreement.assign_transport_type', '=', 'tr_transport_type.transport_type_code')
            ->join('tr_transport_nature', 'tr_transport_agreement.assign_transport_nature', '=', 'tr_transport_nature.transport_nature_code')

            ->where('tr_transport_agreement.status', 'Active')

            ->orderBy('tr_transport_agreement.id', 'DESC')

            ->select('tr_transport_agreement.*', 'tr_head_of_transport.head_of_transport_title', 'tr_transport_type.transport_type_title', 'tr_transport_nature.transport_nature_title')->get();

        return view('accounts.transport.transport_agreement.transportAgreementList', compact('data_list'));
    }


    public function transportAgreementForm()
    {
        $companies = DB::table('acc_companies')->select('*')->get();

        $data_list = DB::table('tr_transport_agreement')

            ->join('tr_head_of_transport', 'tr_transport_agreement.assign_head_of_transport', '=', 'tr_head_of_transport.head_of_transport_code')
            // ->join('tr_route_number', 'tr_transport_agreement.assign_route_number', '=', 'tr_route_number.route_code')
            ->join('tr_transport_type', 'tr_transport_agreement.assign_transport_type', '=', 'tr_transport_type.transport_type_code')
            ->join('tr_transport_nature', 'tr_transport_agreement.assign_transport_nature', '=', 'tr_transport_nature.transport_nature_code')

            ->where('tr_transport_agreement.status', 'Active')

            ->orderBy('tr_transport_agreement.id', 'DESC')

            ->select('tr_transport_agreement.*', 'tr_head_of_transport.head_of_transport_title', 'tr_transport_type.transport_type_title', 'tr_transport_nature.transport_nature_title')->get();

        return view('accounts.transport.transport_agreement.transportAgreementForm', compact('data_list', 'companies'));
    }


    public function getcompanytitlebyid_fortransportAgreement(Request $request)
    {
        $input = $request->all();
        $assign_company = strtoupper($input['assign_company']);
        $assign_head_of_transport = strtoupper($input['assign_head_of_transport']);
        $assign_transport_type = strtoupper($input['assign_transport_type']);
        $assign_transport_nature = strtoupper($input['assign_transport_nature']);
        $start_date_agreement = strtoupper($input['start_date_agreement']);
        $expiry_date_agreement = strtoupper($input['expiry_date_agreement']);
        $assign_sub_gl_expense = strtoupper($input['assign_sub_gl_expense']);
        $assign_vendor_account = strtoupper($input['assign_vendor_account']);
        $upload_agreement = strtoupper($input['upload_agreement']);

        $get_company_title = DB::select("select * from acc_companies where company_code='" . $assign_company . "'");

        if ($get_company_title) {

            $company_title = $get_company_title[0]->company_name;
        } else {

            $company_title = "";
        }

        /////////

        $head_of_transport_dropdown_data = DB::table('tr_head_of_transport')->select('*')->where('assign_company', $assign_company)->get();

        $head_of_transport_dropdown = '';
        $head_of_transport_dropdown .= '<option value="">Select</option>';
        foreach ($head_of_transport_dropdown_data as $row) {
            $head_of_transport_dropdown .= '<option value="' . $row->head_of_transport_code . '">' . $row->head_of_transport_title . ' - (' . $row->head_of_transport_code . ')</option>';
        }

        /////////

        /////////

        $transport_type_dropdown_data = DB::table('tr_transport_type')->select('*')->where('assign_company', $assign_company)->get();

        $transport_type_dropdown = '';
        $transport_type_dropdown .= '<option value="">Select</option>';
        foreach ($transport_type_dropdown_data as $row) {
            $transport_type_dropdown .= '<option value="' . $row->transport_type_code . '">' . $row->transport_type_title . ' - (' . $row->transport_type_code . ')</option>';
        }

        /////////


        /////////

        $transport_nature_dropdown_data = DB::table('tr_transport_nature')->select('*')->where('assign_company', $assign_company)->get();

        $transport_nature_dropdown = '';
        $transport_nature_dropdown .= '<option value="">Select</option>';
        foreach ($transport_nature_dropdown_data as $row) {
            $transport_nature_dropdown .= '<option value="' . $row->transport_nature_code . '">' . $row->transport_nature_title . ' - (' . $row->transport_nature_code . ')</option>';
        }

        /////////

        $check_duplicate = DB::select("select * from tr_transport_agreement where assign_company='" . $assign_company . "' and assign_head_of_transport='" . $assign_head_of_transport . "'  and assign_transport_type ='" . $assign_transport_type  . "' and assign_transport_nature ='" . $assign_transport_nature  . "' and start_date_agreement ='" . $start_date_agreement  . "' and expiry_date_agreement ='" . $expiry_date_agreement  . "' and assign_sub_gl_expense ='" . $assign_sub_gl_expense  . "' and assign_vendor_account ='" . $assign_vendor_account  . "' and upload_agreement ='" . $upload_agreement  . "'");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  Check Duplicate
        $output = [
            'response' =>
            [
                'company_title' => $company_title,
                'head_of_transport_dropdown' => $head_of_transport_dropdown,
                'transport_type_dropdown' => $transport_type_dropdown,
                'transport_nature_dropdown' => $transport_nature_dropdown,
                'duplicate_error' => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }

    public function gethead_of_transporttitlebyid_fortransportAgreement(Request $request)
    {
        $input = $request->all();
        $assign_company = strtoupper($input['assign_company']);
        $assign_head_of_transport = strtoupper($input['assign_head_of_transport']);
        $assign_transport_type = strtoupper($input['assign_transport_type']);
        $assign_transport_nature = strtoupper($input['assign_transport_nature']);
        $start_date_agreement = strtoupper($input['start_date_agreement']);
        $expiry_date_agreement = strtoupper($input['expiry_date_agreement']);
        $assign_sub_gl_expense = strtoupper($input['assign_sub_gl_expense']);
        $assign_vendor_account = strtoupper($input['assign_vendor_account']);
        $upload_agreement = strtoupper($input['upload_agreement']);


        $get_head_of_transport_title = DB::select("select * from tr_head_of_transport where assign_company='" . $assign_company . "' and head_of_transport_code='" . $assign_head_of_transport . "'");

        if ($get_head_of_transport_title) {

            $head_of_transport_title = $get_head_of_transport_title[0]->head_of_transport_title;
        } else {

            $head_of_transport_title = "";
        }

        //  Check Duplicate
        $check_duplicate = DB::select("select * from tr_transport_agreement where assign_company='" . $assign_company . "' and assign_head_of_transport='" . $assign_head_of_transport . "'  and assign_transport_type ='" . $assign_transport_type  . "' and assign_transport_nature ='" . $assign_transport_nature  . "' and start_date_agreement ='" . $start_date_agreement  . "' and expiry_date_agreement ='" . $expiry_date_agreement  . "' and assign_sub_gl_expense ='" . $assign_sub_gl_expense  . "' and assign_vendor_account ='" . $assign_vendor_account  . "' and upload_agreement ='" . $upload_agreement  . "'");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  Check Duplicate
        $output = [
            'response' =>
            [
                'head_of_transport_title' => $head_of_transport_title,
                'duplicate_error' => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }

    public function gettransport_typetitlebyid_fortransportAgreement(Request $request)
    {
        $input = $request->all();
        $assign_company = strtoupper($input['assign_company']);
        $assign_head_of_transport = strtoupper($input['assign_head_of_transport']);
        $assign_transport_type = strtoupper($input['assign_transport_type']);
        $assign_transport_nature = strtoupper($input['assign_transport_nature']);
        $start_date_agreement = strtoupper($input['start_date_agreement']);
        $expiry_date_agreement = strtoupper($input['expiry_date_agreement']);
        $assign_sub_gl_expense = strtoupper($input['assign_sub_gl_expense']);
        $assign_vendor_account = strtoupper($input['assign_vendor_account']);
        $upload_agreement = strtoupper($input['upload_agreement']);

        $get_transport_type_title = DB::select("select * from tr_transport_type where assign_company='" . $assign_company . "' and transport_type_code='" . $assign_transport_type . "'");

        if ($get_transport_type_title) {

            $transport_type_title = $get_transport_type_title[0]->transport_type_title;
        } else {

            $transport_type_title = "";
        }

        //  Check Duplicate
        $check_duplicate = DB::select("select * from tr_transport_agreement where assign_company='" . $assign_company . "' and assign_head_of_transport='" . $assign_head_of_transport . "'  and assign_transport_type ='" . $assign_transport_type  . "' and assign_transport_nature ='" . $assign_transport_nature  . "' and start_date_agreement ='" . $start_date_agreement  . "' and expiry_date_agreement ='" . $expiry_date_agreement  . "' and assign_sub_gl_expense ='" . $assign_sub_gl_expense  . "' and assign_vendor_account ='" . $assign_vendor_account  . "' and upload_agreement ='" . $upload_agreement  . "'");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  Check Duplicate
        $output = [
            'response' =>
            [
                'transport_type_title' => $transport_type_title,
                'duplicate_error' => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }


    public function gettransport_naturetitlebyid_fortransportAgreement(Request $request)
    {
        $input = $request->all();
        $assign_company = strtoupper($input['assign_company']);
        $assign_head_of_transport = strtoupper($input['assign_head_of_transport']);
        $assign_transport_type = strtoupper($input['assign_transport_type']);
        $assign_transport_nature = strtoupper($input['assign_transport_nature']);
        $start_date_agreement = strtoupper($input['start_date_agreement']);
        $expiry_date_agreement = strtoupper($input['expiry_date_agreement']);
        $assign_sub_gl_expense = strtoupper($input['assign_sub_gl_expense']);
        $assign_vendor_account = strtoupper($input['assign_vendor_account']);
        $upload_agreement = strtoupper($input['upload_agreement']);

        $get_transport_nature_title = DB::select("select * from tr_transport_nature where assign_company='" . $assign_company . "' and transport_nature_code='" . $assign_transport_nature . "'");

        if ($get_transport_nature_title) {

            $transport_nature_title = $get_transport_nature_title[0]->transport_nature_title;
        } else {

            $transport_nature_title = "";
        }

        //  Check Duplicate
        $check_duplicate = DB::select("select * from tr_transport_agreement where assign_company='" . $assign_company . "' and assign_head_of_transport='" . $assign_head_of_transport . "'  and assign_transport_type ='" . $assign_transport_type  . "' and assign_transport_nature ='" . $assign_transport_nature  . "' and start_date_agreement ='" . $start_date_agreement  . "' and expiry_date_agreement ='" . $expiry_date_agreement  . "' and assign_sub_gl_expense ='" . $assign_sub_gl_expense  . "' and assign_vendor_account ='" . $assign_vendor_account  . "' and upload_agreement ='" . $upload_agreement  . "'");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  Check Duplicate
        $output = [
            'response' =>
            [
                'transport_nature_title' => $transport_nature_title,
                'duplicate_error' => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }


    public function transportAgreementSubmit(Request $request)
    {
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'assign_company' => 'required',
                'assign_head_of_transport' => 'required',
                'assign_transport_type' => 'required',
                'assign_transport_nature' => 'required',
                'start_date_agreement' => 'required',
                'expiry_date_agreement' => 'required',
                'assign_sub_gl_expense' => 'required',
                'assign_vendor_account' => 'required',
                'upload_agreement' => 'required|mimes:pdf|max:2048',
            ],
            [
                'assign_company.required' => 'This Field is Required',
                'assign_head_of_transport.required' => 'This Field is Required',
                'assign_transport_type.required' => 'This Field is Required',
                'assign_transport_nature.required' => 'This Field is Required',
                'start_date_agreement.required' => 'This Field is Required',
                'expiry_date_agreement.required' => 'This Field is Required',
                'assign_sub_gl_expense.required' => 'This Field is Required',
                'assign_vendor_account.required' => 'This Field is Required',
                'upload_agreement.required' => 'This Field is Required',
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $userprofile = $request->session()->get('userinfo');

        $data = $request->all();

        // if ($request->hasfile('upload_agreement')) {
        //     $image = $request->file('upload_agreement');
        //     $file_extension = $image->extension();
        //     $filename = str_replace(' ', '_', date('Y-m-d') . rand(1, 999) . '-' . $file_extension);
        //     $image->move(public_path() . '/transport/transport_agreement/' . '/', $filename);
        //     $upload_agreement = $filename;
        // } else {
        //     // Handle the case when no file is uploaded
        //     $upload_agreement = null; // or any default value you prefer
        // }

        if ($request->hasfile('upload_agreement')) {
            $image = $request->file('upload_agreement');
            $file_extension = $image->getClientOriginalExtension();
            $filename = date('Y-m-d') . '-' . rand(1, 999) . '-' . time() . '.' . $file_extension;
            $image->move(public_path('/transport/transport_agreement/'), $filename);
            $upload_agreement = $filename;
        }

        if (isset($upload_agreement)) {
            $input_upload_agreement = $upload_agreement;
        } else {
            $input_upload_agreement = null;
        }

        $save_data = TransportAgreement::create(
            [
                'assign_company' => strtoupper($data['assign_company']),
                'assign_head_of_transport' => strtoupper($data['assign_head_of_transport']),
                'assign_transport_type' => strtoupper($data['assign_transport_type']),
                'assign_transport_nature' => strtoupper($data['assign_transport_nature']),
                'start_date_agreement' => strtoupper($data['start_date_agreement']),
                'expiry_date_agreement' => strtoupper($data['expiry_date_agreement']),
                'assign_sub_gl_expense' => strtoupper($data['assign_sub_gl_expense']),
                'assign_vendor_account' => strtoupper($data['assign_vendor_account']),
                'upload_agreement' => $input_upload_agreement,
                'created_by' => $userprofile->emp_id,
            ]
        );

        return redirect('/form/transport_agreement')->with('success', 'Record Added Successfully');
    }

    public function checkduplicatedata_fortransportAgreement(Request $request)
    {
        $input = $request->all();
        $assign_company = strtoupper($input['assign_company']);
        $assign_head_of_transport = strtoupper($input['assign_head_of_transport']);
        $assign_transport_type = strtoupper($input['assign_transport_type']);
        $assign_transport_nature = strtoupper($input['assign_transport_nature']);
        $start_date_agreement = strtoupper($input['start_date_agreement']);
        $expiry_date_agreement = strtoupper($input['expiry_date_agreement']);
        $assign_sub_gl_expense = strtoupper($input['assign_sub_gl_expense']);
        $assign_vendor_account = strtoupper($input['assign_vendor_account']);
        $upload_agreement = strtoupper($input['upload_agreement']);

        $check_duplicate = DB::select("select * from tr_transport_agreement where assign_company='" . $assign_company . "' and assign_head_of_transport='" . $assign_head_of_transport . "'  and assign_transport_type ='" . $assign_transport_type  . "' and assign_transport_nature ='" . $assign_transport_nature  . "' and start_date_agreement ='" . $start_date_agreement  . "' and expiry_date_agreement ='" . $expiry_date_agreement  . "' and assign_sub_gl_expense ='" . $assign_sub_gl_expense  . "' and assign_vendor_account ='" . $assign_vendor_account  . "' and upload_agreement ='" . $upload_agreement  . "'");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  Check Duplicate
        $output = [
            'response' =>
            [
                'duplicate_error' => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }




    //*************************************** Create Transport Agreement *************************************** //







    //*************************************** Add Vehicle Into Agreement *************************************** //




    public function vehicleAgreementList()
    {
        $data_list = DB::table('tr_transport_agreement')

            ->join('tr_head_of_transport', 'tr_transport_agreement.assign_head_of_transport', '=', 'tr_head_of_transport.head_of_transport_code')
            ->join('tr_transport_type', 'tr_transport_agreement.assign_transport_type', '=', 'tr_transport_type.transport_type_code')
            ->join('tr_transport_nature', 'tr_transport_agreement.assign_transport_nature', '=', 'tr_transport_nature.transport_nature_code')

            ->where('tr_transport_agreement.status', 'Active')

            ->orderBy('tr_transport_agreement.id', 'DESC')

            ->select('tr_transport_agreement.*', 'tr_head_of_transport.head_of_transport_title', 'tr_transport_type.transport_type_title', 'tr_transport_nature.transport_nature_title')->get();

        return view('accounts.transport.vehicle_agreement.vehicleAgreementList', compact('data_list'));
    }


    public function vehicleAgreementForm()
    {
        $companies = DB::table('acc_companies')->select('*')->get();

        $data_list = DB::table('tr_transport_agreement')

            ->join('tr_head_of_transport', 'tr_transport_agreement.assign_head_of_transport', '=', 'tr_head_of_transport.head_of_transport_code')
            ->join('tr_transport_type', 'tr_transport_agreement.assign_transport_type', '=', 'tr_transport_type.transport_type_code')
            ->join('tr_transport_nature', 'tr_transport_agreement.assign_transport_nature', '=', 'tr_transport_nature.transport_nature_code')

            ->where('tr_transport_agreement.status', 'Active')

            ->orderBy('tr_transport_agreement.id', 'DESC')

            ->select('tr_transport_agreement.*', 'tr_head_of_transport.head_of_transport_title', 'tr_transport_type.transport_type_title', 'tr_transport_nature.transport_nature_title')->get();

        return view('accounts.transport.vehicle_agreement.vehicleAgreementForm', compact('data_list', 'companies'));
    }


    public function getcompanytitlebyid_forvehicleAgreement(Request $request)
    {
        $input = $request->all();
        $assign_company = strtoupper($input['assign_company']);
        $assign_head_of_transport = strtoupper($input['assign_head_of_transport']);
        $assign_transport_type = strtoupper($input['assign_transport_type']);
        $assign_transport_nature = strtoupper($input['assign_transport_nature']);
        $start_date_agreement = strtoupper($input['start_date_agreement']);
        $expiry_date_agreement = strtoupper($input['expiry_date_agreement']);
        $assign_sub_gl_expense = strtoupper($input['assign_sub_gl_expense']);
        $assign_vendor_account = strtoupper($input['assign_vendor_account']);
        $upload_agreement = strtoupper($input['upload_agreement']);

        $get_company_title = DB::select("select * from acc_companies where company_code='" . $assign_company . "'");

        if ($get_company_title) {

            $company_title = $get_company_title[0]->company_name;
        } else {

            $company_title = "";
        }

        /////////

        $head_of_transport_dropdown_data = DB::table('tr_head_of_transport')->select('*')->where('assign_company', $assign_company)->get();

        $head_of_transport_dropdown = '';
        $head_of_transport_dropdown .= '<option value="">Select</option>';
        foreach ($head_of_transport_dropdown_data as $row) {
            $head_of_transport_dropdown .= '<option value="' . $row->head_of_transport_code . '">' . $row->head_of_transport_title . ' - (' . $row->head_of_transport_code . ')</option>';
        }

        /////////

        /////////

        $transport_type_dropdown_data = DB::table('tr_transport_type')->select('*')->where('assign_company', $assign_company)->get();

        $transport_type_dropdown = '';
        $transport_type_dropdown .= '<option value="">Select</option>';
        foreach ($transport_type_dropdown_data as $row) {
            $transport_type_dropdown .= '<option value="' . $row->transport_type_code . '">' . $row->transport_type_title . ' - (' . $row->transport_type_code . ')</option>';
        }

        /////////


        /////////

        $transport_nature_dropdown_data = DB::table('tr_transport_nature')->select('*')->where('assign_company', $assign_company)->get();

        $transport_nature_dropdown = '';
        $transport_nature_dropdown .= '<option value="">Select</option>';
        foreach ($transport_nature_dropdown_data as $row) {
            $transport_nature_dropdown .= '<option value="' . $row->transport_nature_code . '">' . $row->transport_nature_title . ' - (' . $row->transport_nature_code . ')</option>';
        }

        /////////

        $check_duplicate = DB::select("select * from tr_transport_agreement where assign_company='" . $assign_company . "' and assign_head_of_transport='" . $assign_head_of_transport . "'  and assign_transport_type ='" . $assign_transport_type  . "' and assign_transport_nature ='" . $assign_transport_nature  . "' and start_date_agreement ='" . $start_date_agreement  . "' and expiry_date_agreement ='" . $expiry_date_agreement  . "' and assign_sub_gl_expense ='" . $assign_sub_gl_expense  . "' and assign_vendor_account ='" . $assign_vendor_account  . "' and upload_agreement ='" . $upload_agreement  . "'");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  Check Duplicate
        $output = [
            'response' =>
            [
                'company_title' => $company_title,
                'head_of_transport_dropdown' => $head_of_transport_dropdown,
                'transport_type_dropdown' => $transport_type_dropdown,
                'transport_nature_dropdown' => $transport_nature_dropdown,
                'duplicate_error' => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }

    public function gethead_of_transporttitlebyid_forvehicleAgreement(Request $request)
    {
        $input = $request->all();
        $assign_company = strtoupper($input['assign_company']);
        $assign_head_of_transport = strtoupper($input['assign_head_of_transport']);
        $assign_transport_type = strtoupper($input['assign_transport_type']);
        $assign_transport_nature = strtoupper($input['assign_transport_nature']);
        $start_date_agreement = strtoupper($input['start_date_agreement']);
        $expiry_date_agreement = strtoupper($input['expiry_date_agreement']);
        $assign_sub_gl_expense = strtoupper($input['assign_sub_gl_expense']);
        $assign_vendor_account = strtoupper($input['assign_vendor_account']);
        $upload_agreement = strtoupper($input['upload_agreement']);


        $get_head_of_transport_title = DB::select("select * from tr_head_of_transport where assign_company='" . $assign_company . "' and head_of_transport_code='" . $assign_head_of_transport . "'");

        if ($get_head_of_transport_title) {

            $head_of_transport_title = $get_head_of_transport_title[0]->head_of_transport_title;
        } else {

            $head_of_transport_title = "";
        }

        //  Check Duplicate
        $check_duplicate = DB::select("select * from tr_transport_agreement where assign_company='" . $assign_company . "' and assign_head_of_transport='" . $assign_head_of_transport . "'  and assign_transport_type ='" . $assign_transport_type  . "' and assign_transport_nature ='" . $assign_transport_nature  . "' and start_date_agreement ='" . $start_date_agreement  . "' and expiry_date_agreement ='" . $expiry_date_agreement  . "' and assign_sub_gl_expense ='" . $assign_sub_gl_expense  . "' and assign_vendor_account ='" . $assign_vendor_account  . "' and upload_agreement ='" . $upload_agreement  . "'");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  Check Duplicate
        $output = [
            'response' =>
            [
                'head_of_transport_title' => $head_of_transport_title,
                'duplicate_error' => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }

    public function gettransport_typetitlebyid_forvehicleAgreement(Request $request)
    {
        $input = $request->all();
        $assign_company = strtoupper($input['assign_company']);
        $assign_head_of_transport = strtoupper($input['assign_head_of_transport']);
        $assign_transport_type = strtoupper($input['assign_transport_type']);
        $assign_transport_nature = strtoupper($input['assign_transport_nature']);
        $start_date_agreement = strtoupper($input['start_date_agreement']);
        $expiry_date_agreement = strtoupper($input['expiry_date_agreement']);
        $assign_sub_gl_expense = strtoupper($input['assign_sub_gl_expense']);
        $assign_vendor_account = strtoupper($input['assign_vendor_account']);
        $upload_agreement = strtoupper($input['upload_agreement']);

        $get_transport_type_title = DB::select("select * from tr_transport_type where assign_company='" . $assign_company . "' and transport_type_code='" . $assign_transport_type . "'");

        if ($get_transport_type_title) {

            $transport_type_title = $get_transport_type_title[0]->transport_type_title;
        } else {

            $transport_type_title = "";
        }

        //  Check Duplicate
        $check_duplicate = DB::select("select * from tr_transport_agreement where assign_company='" . $assign_company . "' and assign_head_of_transport='" . $assign_head_of_transport . "'  and assign_transport_type ='" . $assign_transport_type  . "' and assign_transport_nature ='" . $assign_transport_nature  . "' and start_date_agreement ='" . $start_date_agreement  . "' and expiry_date_agreement ='" . $expiry_date_agreement  . "' and assign_sub_gl_expense ='" . $assign_sub_gl_expense  . "' and assign_vendor_account ='" . $assign_vendor_account  . "' and upload_agreement ='" . $upload_agreement  . "'");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  Check Duplicate
        $output = [
            'response' =>
            [
                'transport_type_title' => $transport_type_title,
                'duplicate_error' => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }


    public function gettransport_naturetitlebyid_forvehicleAgreement(Request $request)
    {
        $input = $request->all();
        $assign_company = strtoupper($input['assign_company']);
        $assign_head_of_transport = strtoupper($input['assign_head_of_transport']);
        $assign_transport_type = strtoupper($input['assign_transport_type']);
        $assign_transport_nature = strtoupper($input['assign_transport_nature']);
        $start_date_agreement = strtoupper($input['start_date_agreement']);
        $expiry_date_agreement = strtoupper($input['expiry_date_agreement']);
        $assign_sub_gl_expense = strtoupper($input['assign_sub_gl_expense']);
        $assign_vendor_account = strtoupper($input['assign_vendor_account']);
        $upload_agreement = strtoupper($input['upload_agreement']);

        $get_transport_nature_title = DB::select("select * from tr_transport_nature where assign_company='" . $assign_company . "' and transport_nature_code='" . $assign_transport_nature . "'");

        if ($get_transport_nature_title) {

            $transport_nature_title = $get_transport_nature_title[0]->transport_nature_title;
        } else {

            $transport_nature_title = "";
        }

        //  Check Duplicate
        $check_duplicate = DB::select("select * from tr_transport_agreement where assign_company='" . $assign_company . "' and assign_head_of_transport='" . $assign_head_of_transport . "'  and assign_transport_type ='" . $assign_transport_type  . "' and assign_transport_nature ='" . $assign_transport_nature  . "' and start_date_agreement ='" . $start_date_agreement  . "' and expiry_date_agreement ='" . $expiry_date_agreement  . "' and assign_sub_gl_expense ='" . $assign_sub_gl_expense  . "' and assign_vendor_account ='" . $assign_vendor_account  . "' and upload_agreement ='" . $upload_agreement  . "'");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  Check Duplicate
        $output = [
            'response' =>
            [
                'transport_nature_title' => $transport_nature_title,
                'duplicate_error' => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }


    public function vehicleAgreemenSubmit(Request $request)
    {
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'assign_company' => 'required',
                'assign_head_of_transport' => 'required',
                'assign_transport_type' => 'required',
                'assign_transport_nature' => 'required',
                'start_date_agreement' => 'required',
                'expiry_date_agreement' => 'required',
                'assign_sub_gl_expense' => 'required',
                'assign_vendor_account' => 'required',
                'upload_agreement' => 'required|mimes:pdf|max:2048',
            ],
            [
                'assign_company.required' => 'This Field is Required',
                'assign_head_of_transport.required' => 'This Field is Required',
                'assign_transport_type.required' => 'This Field is Required',
                'assign_transport_nature.required' => 'This Field is Required',
                'start_date_agreement.required' => 'This Field is Required',
                'expiry_date_agreement.required' => 'This Field is Required',
                'assign_sub_gl_expense.required' => 'This Field is Required',
                'assign_vendor_account.required' => 'This Field is Required',
                'upload_agreement.required' => 'This Field is Required',
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $userprofile = $request->session()->get('userinfo');

        $data = $request->all();

        if ($request->hasfile('upload_agreement')) {
            $image = $request->file('upload_agreement');
            $file_extension = $image->getClientOriginalExtension();
            $filename = date('Y-m-d') . '-' . rand(1, 999) . '-' . time() . '.' . $file_extension;
            $image->move(public_path('/transport/transport_agreement/'), $filename);
            $upload_agreement = $filename;
        }

        if (isset($upload_agreement)) {
            $input_upload_agreement = $upload_agreement;
        } else {
            $input_upload_agreement = null;
        }

        $save_data = TransportAgreement::create(
            [
                'assign_company' => strtoupper($data['assign_company']),
                'assign_head_of_transport' => strtoupper($data['assign_head_of_transport']),
                'assign_transport_type' => strtoupper($data['assign_transport_type']),
                'assign_transport_nature' => strtoupper($data['assign_transport_nature']),
                'start_date_agreement' => strtoupper($data['start_date_agreement']),
                'expiry_date_agreement' => strtoupper($data['expiry_date_agreement']),
                'assign_sub_gl_expense' => strtoupper($data['assign_sub_gl_expense']),
                'assign_vendor_account' => strtoupper($data['assign_vendor_account']),
                'upload_agreement' => $input_upload_agreement,
                'created_by' => $userprofile->emp_id,
            ]
        );

        return redirect('/form/transport_agreement')->with('success', 'Record Added Successfully');
    }

    public function checkduplicatedata_forvehicleAgreement(Request $request)
    {
        $input = $request->all();
        $assign_company = strtoupper($input['assign_company']);
        $assign_head_of_transport = strtoupper($input['assign_head_of_transport']);
        $assign_transport_type = strtoupper($input['assign_transport_type']);
        $assign_transport_nature = strtoupper($input['assign_transport_nature']);
        $start_date_agreement = strtoupper($input['start_date_agreement']);
        $expiry_date_agreement = strtoupper($input['expiry_date_agreement']);
        $assign_sub_gl_expense = strtoupper($input['assign_sub_gl_expense']);
        $assign_vendor_account = strtoupper($input['assign_vendor_account']);
        $upload_agreement = strtoupper($input['upload_agreement']);

        $check_duplicate = DB::select("select * from tr_transport_agreement where assign_company='" . $assign_company . "' and assign_head_of_transport='" . $assign_head_of_transport . "'  and assign_transport_type ='" . $assign_transport_type  . "' and assign_transport_nature ='" . $assign_transport_nature  . "' and start_date_agreement ='" . $start_date_agreement  . "' and expiry_date_agreement ='" . $expiry_date_agreement  . "' and assign_sub_gl_expense ='" . $assign_sub_gl_expense  . "' and assign_vendor_account ='" . $assign_vendor_account  . "' and upload_agreement ='" . $upload_agreement  . "'");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  Check Duplicate
        $output = [
            'response' =>
            [
                'duplicate_error' => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }





    //*************************************** Add Vehicle Into Agreement *************************************** //







}
