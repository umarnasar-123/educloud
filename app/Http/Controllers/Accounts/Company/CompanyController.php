<?php

namespace App\Http\Controllers\Accounts\Company;

use App\Http\Controllers\Controller;
use App\Http\Requests\companyNaturePost;
use App\Http\Requests\createCompanyCurrencyPost;
use App\Http\Requests\createCompanyPost;
use App\Http\Requests\createCompanyTypePost;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Accounts\CompanyCreation;
use App\Models\Accounts\Finance\AssignNoRangeVtAutoVoucherId;
use App\Models\Accounts\Finance\CreateAuthorizationForVoucherSigning;
use App\Models\Accounts\Finance\CreateDocumentProcessingandSigningProcedure;
use App\Models\Accounts\Finance\CreateVoucher;
use App\Models\Accounts\Finance\AssignSigningCriteriaToVoucher;
use Illuminate\Support\Facades\Schema;
use Validator;
use PDF;
use Redirect;
use setasign\Fpdi\Fpdi; // Like this



class CompanyController extends Controller
{
    public function companyList()
    {

        $record = DB::table('companies')->select('*')->get();
        //dd($record[0]->company_incorporate_certificate1);
        return view("accounts.company.main_company.company_listing")->with(['record' => $record]);
    }


    public function companyForm()
    {

        $province = DB::table('province')->select('*')->get();
        $city = DB::table('city')->select('*')->orderBy('city', 'ASC')->get();
        $country = DB::table('acl_country')->select('*')->orderBy('country', 'ASC')->get();
        $currency = DB::table('currency')->select('*')->get();
        $company_nature = DB::table('company_nature')->select('*')->get();
        $company_type = DB::table('company_type')->select('*')->get();

        $company_code = DB::select("select * from acc_companies");

        return view("accounts.company.main_company.add_company")->with([
            'province' => $province,
            'city' => $city,
            'country' => $country,
            'currency' => $currency,
            'company_nature' => $company_nature,
            'company_type' => $company_type,
            'company_code' => $company_code
        ]);
    }

    public function createCompany(Request $request)
    {

        $post['company_code'] = $request->input('company_code');
        $post['company_name'] = $request->input('company_name');
        $post['company_reg_status'] = $request->input('company_reg_status');
        $post['company_nature'] = $request->input('company_nature');
        $post['company_type'] = $request->input('company_type');

        $post['company_ntn'] = $request->input('company_ntn');

        $post['company_gst'] = $request->input('company_gst');
        $post['company_sst'] = $request->input('company_sst');
        $post['company_psw'] = $request->input('company_psw');
        $post['company_address'] = $request->input('company_address');
        $post['company_phone_1'] = $request->input('company_phone_1');
        $post['company_phone_2'] = $request->input('company_phone_2');
        $post['company_fax'] = $request->input('company_fax');
        $post['company_email_1'] = $request->input('company_email_1');
        $post['company_email_2'] = $request->input('company_email_2');
        $post['company_website'] = $request->input('company_website');
        $post['company_currency'] = $request->input('company_currency');
        $post['company_country'] = $request->input('company_country');
        $post['company_state'] = $request->input('company_state');
        $post['company_city'] = $request->input('company_city');
        /*$post['company_project'] = $request->input('company_project');
        $post['company_faculty'] = $request->input('company_faculty');*/

        $created_date = date("Y-m-d h:i:s");

        $mytime = \Carbon\Carbon::now();
        $current_date = $mytime->format('n-d-Y');
        $current_time = $mytime->format('n/d/Y H-i-s A');

        //company_incorporate_certificate
        //$files_company_incorporate_certificate = [];
        if ($request->file('company_incorporate_certificate') !== null) {

            $files_company_incorporate_certificate = $request->file('company_incorporate_certificate');
            $file_extension = $files_company_incorporate_certificate->extension();
            $filename = str_replace(' ', '_', $current_date . '-' . time() . '-' . rand(1, 999) . '-' . 'incorporate' . '-' . $request->input('company_code') . '-' . $request->input('company_name') . '.' . $file_extension);
            $destinationPath = public_path('/accounts/acc_company_incorporate_certificate');
            //dd($destinationPath);
            $files_company_incorporate_certificate->move($destinationPath, $filename);
            $files = $filename;
        } else {
            $filename = '';
            $file_extension = '';
        }
        if (!empty($files)) {

            $filepath = $files_company_incorporate_certificate->filename = $files;
        } else {

            $filepath = '';
        }

        $post['company_incorporate_certificate1'] = $filepath;

        //company_ntn_certificate
        //$files_company_ntn_certificate = [];
        if ($request->file('company_ntn_certificate') !== null) {

            $files_company_ntn_certificate = $request->file('company_ntn_certificate');
            $file_extension = $files_company_ntn_certificate->extension();
            $filename1 = str_replace(' ', '_', $current_date . '-' . time() . '-' . rand(1, 999) . '-' . 'NTN' . '-' . $request->input('company_code') . '-' . $request->input('company_name') . '.' . $file_extension);
            $destinationPath = public_path('/accounts/acc_company_ntn_certificate');
            $files_company_ntn_certificate->move($destinationPath, $filename1);
            $files1 = $filename1;
        } else {
            $filename1 = '';
            $file_extension1 = '';
        }
        if (!empty($files1)) {

            $filepath1 = $files_company_ntn_certificate->filename = $files1;
        } else {

            $filepath1 = '';
        }

        $post['company_ntn_certificate1'] = $filepath1;
        // dd($filepath);
        /*$data = new CompanyCreation();
        $path = $request->file('company_incorporate_certificate')->getRealPath();
        $cic = file_get_contents($path);

        $data->company_code = $request->input('company_code');
        $data->company_name = $request->input('company_name');
        $data->company_reg_status = $request->input('company_reg_status');
        $data->company_nature = $request->input('company_nature');
        $data->company_type = $request->input('company_type');
        $data->company_incorporate_certificate = $cic;
        $data->save();
        dd($data->id);*/


        /* $account  = new User1();
        $path = $request->file('file')->getRealPath();
        $logo = file_get_contents($path);
//$base64 = base64_encode($logo);
        $account->id = '1';
        $account->picture = $logo;
        $account->save();*/

        $company = DB::table('companies')->insertGetId($post);

        return redirect('/company/list')->with('status', 'Company created successfully');
    }

    public function editCompany(Request $request)
    {
        $recId = $request->id;

        $record = DB::table('companies')->select('*')->where('id', $recId)->first();

        return view("accounts.company.main_company.edit_company")->with(['record' => $record]);
    }

    public function updateCompany(Request $request)
    {

        $recId = $request->input('id');

        $post['company_reg_status'] = $request->input('company_reg_status');
        $post['company_ntn'] = $request->input('company_ntn');
        $post['company_gst'] = $request->input('company_gst');
        $post['company_sst'] = $request->input('company_sst');
        $post['company_psw'] = $request->input('company_psw');
        $post['company_address'] = $request->input('company_address');
        $post['company_phone_1'] = $request->input('company_phone_1');
        $post['company_phone_2'] = $request->input('company_phone_2');
        $post['company_fax'] = $request->input('company_fax');
        $post['company_email_1'] = $request->input('company_email_1');
        $post['company_email_2'] = $request->input('company_email_2');
        $post['company_website'] = $request->input('company_website');

        $created_date = date("Y-m-d h:i:s");

        $mytime = \Carbon\Carbon::now();
        $current_date = $mytime->format('n-d-Y');
        $current_time = $mytime->format('n/d/Y H-i-s A');

        if ($request->file('company_incorporate_certificate') != null) {

            //company_incorporate_certificate
            if ($request->file('company_incorporate_certificate') !== null) {

                $files_company_incorporate_certificate = $request->file('company_incorporate_certificate');
                $file_extension = $files_company_incorporate_certificate->extension();
                $filename = str_replace(' ', '_', $current_date . '-' . time() . '-' . rand(1, 999) . '-' . 'incorporate' . '-' . $request->input('company_code') . '-' . $request->input('company_name') . '.' . $file_extension);
                $destinationPath = public_path('/accounts/acc_company_incorporate_certificate');
                //dd($destinationPath);
                $files_company_incorporate_certificate->move($destinationPath, $filename);
                $files = $filename;
            } else {
                $filename = '';
                $file_extension = '';
            }
            if (!empty($files)) {

                $filepath = $files_company_incorporate_certificate->filename = $files;
            } else {

                $filepath = '';
            }

            $post['company_incorporate_certificate1'] = $filepath;
        }

        if ($request->file('company_ntn_certificate') != null) {

            //company_ntn_certificate
            if ($request->file('company_ntn_certificate') !== null) {

                $files_company_ntn_certificate = $request->file('company_ntn_certificate');
                $file_extension = $files_company_ntn_certificate->extension();
                $filename1 = str_replace(' ', '_', $current_date . '-' . time() . '-' . rand(1, 999) . '-' . 'NTN' . '-' . $request->input('company_code') . '-' . $request->input('company_name') . '.' . $file_extension);
                $destinationPath = public_path('/accounts/acc_company_ntn_certificate');
                $files_company_ntn_certificate->move($destinationPath, $filename1);
                $files1 = $filename1;
            } else {
                $filename1 = '';
                $file_extension1 = '';
            }
            if (!empty($files1)) {

                $filepath1 = $files_company_ntn_certificate->filename = $files1;
            } else {

                $filepath1 = '';
            }

            $post['company_ntn_certificate1'] = $filepath1;
        }

        DB::table('companies')->where('id', $recId)->update($post);

        return redirect('/company/list')->with('status', 'Company updated successfully');
    }


    public function companyProfile(Request $request)
    {

        $recId = $request->id;

        $fetchCompany = DB::table('companies')->select('*')->where('id', $recId)->first();

        $facultyList = DB::table('acc_faculties')->select('*')->where('company_code', $fetchCompany->company_code)->get();

        $departmentList = DB::table('acc_department')->select('*')->where('company_code', $fetchCompany->company_code)->get();


        /*$test = DB::select("select f.id, f.company_code, f.company_name, f.faculty_code, f.faculty_name, i.institute_code, i.institute_name, i.faculty_code
from acc_faculties f
join acc_institute i on (i.faculty_code = f.faculty_code )
where i.faculty_code = f.faculty_code
group by f.faculty_code, f.id, f.company_code, f.company_name, f.faculty_name, i.institute_code, i.institute_name, i.faculty_code");*/

        $facultyInProject = DB::select("select f.faculty_name,f.faculty_code,f.company_code,i.institute_name from acc_institute i inner join acc_faculties f on
f.faculty_code = i.faculty_code where f.faculty_code = i.faculty_code and f.company_code = '" . $fetchCompany->company_code . "'");


        //dd($test);

        // set document information
        PDF::SetAuthor('HAMDARD UNIVERSITY');
        PDF::SetTitle('Company Profile');
        PDF::SetSubject('Company Profile');
        PDF::SetKeywords('TCPDF, PDF, example, test, guide');

        // remove default header/footer
        PDF::setPrintHeader(false);
        PDF::setPrintFooter(false);

        // set default monospaced font
        // PDF::SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

        // set margins
        PDF::SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);

        // set auto page breaks
        PDF::SetAutoPageBreak(FALSE, PDF_MARGIN_BOTTOM);

        // set image scale factor
        PDF::setImageScale(PDF_IMAGE_SCALE_RATIO);

        // ---------------------------------------------------------

        // add a page
        PDF::AddPage();

        // set some text to print

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(2, 3, "Emp No: HU/CP/" . $fetchCompany->id);
        PDF::Text(2, 8, "Date: " . date('d-M-y'));

        $localImagePath = public_path('/assets/images/hu_emp_profile.jpg');

        PDF::Image($localImagePath, 45, 1, 15, 15, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);
        // PDF::Output($fetchCompany->company_name . '.pdf', 'I');

        // get the current page break margin
        $bMargin = PDF::getBreakMargin();

        $auto_page_break = PDF::getAutoPageBreak();

        PDF::SetAutoPageBreak(false, 0);

        $img_file = public_path("/assets/images/logo-hu-20.jpg");
        //PDF::Image($img_file, 25, 70, 150, 150, 'PNG', '', 'T', false, 300, '', false, false, 0);
        PDF::Image($img_file, 18, 90, 170, 170, '', '', 'T', false, 0, '', false, false, 0, false, false, false);

        PDF::SetAutoPageBreak($auto_page_break, $bMargin);

        PDF::setPageMark();

        //PDF::Rect(0, 0, PDF::getPageWidth(),    PDF::getPageHeight(), 'DF', "",  array(220, 220, 200));
        PDF::Rect(0, 29, PDF::getPageWidth(), 15, 'DF', "", array(209, 226, 216));

        PDF::SetFont('helvetica', 'B', 23);
        PDF::Text(58, 3, "HAMDARD UNIVERSITY");

        // PDF::setCellHeightRatio(0.1);
        PDF::SetFont('helvetica', '', 19);
        PDF::Text(73, 11, "In Pursuit of Excellence");


        PDF::SetFont('helvetica', '', 12);
        PDF::Text(88, 20, "Company Profile");


        PDF::SetFont('helvetica', 'B', 20);
        PDF::Text(5, 32, $fetchCompany->company_name);


        PDF::SetFont('helvetica', 'B', 14);
        PDF::Text(5, 49, "COMPANY DETAILS");


        $details = '';

        $details = '<table border="1" cellpadding="3" >
                        <tr style="font-size: 12px;">
                            <td width="180"><strong>Company Code</strong></td>
                            <td width="500" style="font-weight: normal">' . $fetchCompany->company_code . '</td>
                        </tr>
                        <tr style="font-size: 12px;">
                            <td width="180"><strong>Company Name</strong></td>
                            <td style="font-weight: normal">' . $fetchCompany->company_name . '</td>
                        </tr>
                        <tr style="font-size: 12px;">
                            <td width="180"><strong>Company Reg. Status</strong></td>
                            <td style="font-weight: normal">' . $fetchCompany->company_reg_status . '</td>
                        </tr>
                        <tr style="font-size: 12px;">
                            <td width="180"><strong>Company Nature</strong></td>
                            <td style="font-weight: normal">' . $fetchCompany->company_nature . '</td>
                        </tr>
                        <tr style="font-size: 12px;">
                            <td width="180"><strong>Company Type</strong></td>
                            <td style="font-weight: normal">' . $fetchCompany->company_type . '</td>
                        </tr>
                        <tr style="font-size: 12px;">
                            <td width="180"><strong>Company NTN</strong></td>
                            <td style="font-weight: normal">' . $fetchCompany->company_ntn . '</td>
                        </tr>
                        <tr style="font-size: 12px;">
                            <td width="180"><strong>Company GST</strong></td>
                            <td style="font-weight: normal">' . $fetchCompany->company_gst . '</td>
                        </tr>
                        <tr style="font-size: 12px;">
                            <td width="180"><strong>Company SST</strong></td>
                            <td style="font-weight: normal">' . $fetchCompany->company_sst . '</td>
                        </tr>
                        <tr style="font-size: 12px;">
                            <td width="180"><strong>Company PSW</strong></td>
                            <td style="font-weight: normal">' . $fetchCompany->company_psw . '</td>
                        </tr>
                        <tr style="font-size: 12px;">
                            <td width="180"><strong>Company Phone 1</strong></td>
                            <td style="font-weight: normal">' . $fetchCompany->company_phone_1 . '</td>
                        </tr>
                        <tr style="font-size: 12px;">
                            <td width="180"><strong>Company Phone 2</strong></td>
                            <td style="font-weight: normal">' . $fetchCompany->company_phone_2 . '</td>
                        </tr><tr style="font-size: 12px;">
                            <td width="180"><strong>Company Fax</strong></td>
                            <td style="font-weight: normal">' . $fetchCompany->company_fax . '</td>
                        </tr>
                        <tr style="font-size: 12px;">
                            <td width="180"><strong>Company Currency</strong></td>
                            <td style="font-weight: normal">' . $fetchCompany->company_currency . '</td>
                        </tr>
                        <tr style="font-size: 12px;">
                            <td width="180"><strong>Company Country</strong></td>
                            <td style="font-weight: normal">' . $fetchCompany->company_country . '</td>
                        </tr>
                        <tr style="font-size: 12px;">
                            <td width="180"><strong>Company State</strong></td>
                            <td style="font-weight: normal">' . $fetchCompany->company_state . '</td>
                        </tr>
                        <tr style="font-size: 12px;">
                            <td width="180"><strong>Company City</strong></td>
                            <td style="font-weight: normal">' . $fetchCompany->company_city . '</td>
                        </tr>
                        <tr style="font-size: 12px;">
                            <td width="180"><strong>Company Email 1</strong></td>
                            <td style="font-weight: normal">' . $fetchCompany->company_email_1 . '</td>
                        </tr>
                        <tr style="font-size: 12px;">
                            <td width="180"><strong>Company Email 2</strong></td>
                            <td style="font-weight: normal">' . $fetchCompany->company_email_2 . '</td>
                        </tr>
                        <tr style="font-size: 12px;">
                            <td width="180"><strong>Company Website</strong></td>
                            <td style="font-weight: normal">' . $fetchCompany->company_website . '</td>
                        </tr>
                        <tr style="font-size: 12px;">
                            <td width="180"><strong>Company Incorporate Certificate</strong></td>
                            <td style="font-weight: normal">
                            <a href="' . public_path("/accounts/acc_company_incorporate_certificate/" . $fetchCompany->company_incorporate_certificate1) . '" target="_blank">' . $fetchCompany->company_incorporate_certificate1 . '</a>
                            </td>
                        </tr>
                        <tr style="font-size: 12px;">
                            <td width="180"><strong>Company NTN Certificate</strong></td>
                            <td style="font-weight: normal">
                            <a href="' . public_path("/accounts/acc_company_ntn_certificate/" . $fetchCompany->company_ntn_certificate1) . '" target="_blank">' . $fetchCompany->company_ntn_certificate1 . '</a>
                            </td>
                        </tr>
                        <tr style="font-size: 12px;">
                            <td width="180"><strong>Company Address</strong></td>
                            <td style="font-weight: normal">' . $fetchCompany->company_address . '</td>
                        </tr>
                    </table>';



        PDF::writeHTMLCell(200, 85, 5, 58, $details, 0, 0, 0, true, '', true);
        //PDF::writeHTMLCell($w, $h, $x, $y, $html='', $border=0, $ln=0, $fill=0, $reseth=true, $align='', $autopadding=true)


        /*PDF::SetFont('helvetica','B', 14);
        PDF::Text(5, 200, "FACULTIES");


        $facultiesDetails = '';

        $facultiesDetails .= '<table border="1" cellpadding="3" >
                                <tr style="font-size: 10px;">
                                    <td width="80"><strong>SHORT CODE</strong></td>
                                    <td width="300"><strong>FACULTY NAME</strong></td>
                                    <td width="300"><strong>INSTITUTE NAME</strong></td>
                                </tr>';

        foreach ($facultyInProject as $fRow) {
            $facultiesDetails .= '<tr style="font-size: 10px;">
                                    <td width="80"><strong>' . $fRow->faculty_code . '</strong></td>
                                    <td width="300" style="font-weight: normal">' . $fRow->faculty_name . '</td>
                                    <td width="300" style="font-weight: normal">' . $fRow->institute_name . '</td>
                                </tr>';
        }

        $facultiesDetails .= '</table>';

        PDF::writeHTMLCell(200, 85, 5, 208, $facultiesDetails, 0, 0, 0, true, '', true);
        //PDF::writeHTMLCell($w, $h, $x, $y, $html='', $border=0, $ln=0, $fill=0, $reseth=true, $align='', $autopadding=true)
*/

        PDF::SetFont('helvetica', 'R', 10);
        PDF::MultiCell(200, 65, "Note: This is a system generated company profile, for internal use only in Hamdard University", 0, 'C', 0, 1, 10, 280, true, 0, false, true, 0);




        /* Following code is to Add Page */
        PDF::AddPage();

        // get the current page break margin
        $bMargin = PDF::getBreakMargin();

        $auto_page_break = PDF::getAutoPageBreak();

        PDF::SetAutoPageBreak(false, 0);

        $img_file = public_path("/assets/images/logo-hu-20.jpg");
        PDF::Image($img_file, 25, 70, 150, 150, '', '', 'T', false, 0, '', false, false, 0, false, false, false);

        PDF::SetAutoPageBreak($auto_page_break, $bMargin);

        PDF::setPageMark();

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(2, 3, "Emp No: HU/CP/" . $fetchCompany->id);
        PDF::Text(2, 8, "Date: " . date('d-M-y'));

        $logo = public_path("/assets/images/hu_emp_profile.jpg");
        PDF::Image($logo, 45, 1, 15, 15, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);


        PDF::SetFont('helvetica', 'B', 23);
        PDF::Text(58, 3, "HAMDARD UNIVERSITY");

        // PDF::setCellHeightRatio(0.1);
        PDF::SetFont('helvetica', '', 19);
        PDF::Text(73, 11, "In Pursuit of Excellence");


        PDF::SetFont('helvetica', '', 12);
        //PDF::line(85,25,125,25);
        PDF::Text(88, 20, "Company Profile");


        $style7 = array('width' => 0.2, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(229, 229, 229));
        PDF::line(0, 28, 210, 28, $style7);


        PDF::Rect(0, 27, PDF::getPageWidth(), 15, 'DF', "", array(209, 226, 216));


        PDF::SetFont('helvetica', 'B', 20);
        PDF::Text(5, 30, $fetchCompany->company_name);


        /*PDF::SetFont('helvetica','B', 14);
        PDF::Text(5, 49, "DEPARTMENTS");


        $departmentDetails = '';

        $departmentDetails .= '<table border="1" cellpadding="3" >
                                <tr style="font-size: 12px;">
                                    <td width="180"><strong>SHORT CODE</strong></td>
                                    <td width="500"><strong>DEPARTMENT NAME</strong></td>
                                </tr>';

        foreach ($departmentList as $dRow) {
            $departmentDetails .= '<tr style="font-size: 12px;">
                            <td width="180"><strong>' . $dRow->department_code . '</strong></td>
                            <td width="500" style="font-weight: normal">' . $dRow->department_name . '</td>
                        </tr>';
        }

        $departmentDetails .= '</table>';

        PDF::writeHTMLCell(200, 85, 5, 58, $departmentDetails, 0, 0, 0, true, '', true);
        //PDF::writeHTMLCell($w, $h, $x, $y, $html='', $border=0, $ln=0, $fill=0, $reseth=true, $align='', $autopadding=true)*/



        PDF::SetFont('helvetica', 'B', 14);
        PDF::Text(5, 49, "FACULTIES");


        $facultiesDetails = '';

        $facultiesDetails .= '<table border="1" cellpadding="3" >
                                <tr style="font-size: 10px;">
                                    <td width="80"><strong>SHORT CODE</strong></td>
                                    <td width="300"><strong>FACULTY NAME</strong></td>
                                    <td width="300"><strong>INSTITUTE NAME</strong></td>
                                </tr>';

        foreach ($facultyInProject as $fRow) {
            $facultiesDetails .= '<tr style="font-size: 10px;">
                                    <td width="80"><strong>' . $fRow->faculty_code . '</strong></td>
                                    <td width="300" style="font-weight: normal">' . $fRow->faculty_name . '</td>
                                    <td width="300" style="font-weight: normal">' . $fRow->institute_name . '</td>
                                </tr>';
        }

        $facultiesDetails .= '</table>';

        PDF::writeHTMLCell(200, 85, 5, 58, $facultiesDetails, 0, 0, 0, true, '', true);
        //PDF::writeHTMLCell($w, $h, $x, $y, $html='', $border=0, $ln=0, $fill=0, $reseth=true, $align='', $autopadding=true)


        PDF::SetFont('helvetica', 'R', 10);
        PDF::MultiCell(200, 65, "Note: This is a system generated company profile, for internal use only in Hamdard University", 0, 'C', 0, 1, 10, 280, true, 0, false, true, 0);

        /* Following code is to Add Page */


        // ---------------------------------------------------------

        //Close and output PDF document
        PDF::Output($fetchCompany->company_name . '.pdf', 'I');

        //============================================================+
        // END OF FILE
        //============================================================+


    }

    public function companiesForm()
    {
        return view("accounts.company.companies.companies_form");
    }

    public function createCompanies(createCompanyPost $request)
    {
        $post['company_code'] = strtoupper($request->input('company_code'));
        $post['company_name'] = strtoupper($request->input('company_name'));
        //$post['created_at'] = date('Y-m-d H:i:s');

        DB::table('acc_companies')->insert($post);

        return redirect('/companies/list')->with('status', 'Company created successfully');
    }

    public function companiesList()
    {
        $record = DB::table('acc_companies')->select('*')->get();

        return view("accounts.company.companies.companies_listing")->with(['record' => $record]);
    }

    public function companiesEdit(Request $request)
    {
        $recId = $request->id;

        $record = DB::table('acc_companies')->select('*')->where('id', $recId)->first();

        return view("accounts.company.companies.companies_edit_form")->with(['record' => $record]);
    }

    public function updateCompanies(Request $request)
    {
        $post['company_code'] = strtoupper($request->input('company_code'));
        $post['company_name'] = strtoupper($request->input('company_name'));
        $recId = $request->input('id');

        DB::table('acc_companies')->where('id', $recId)->update($post);

        return redirect('/companies/list')->with('status', 'Company updated successfully');
    }

    public function companyTypeList()
    {

        $record = DB::table('acc_company_types')->select('*')->get();

        return view("accounts.company.types.type_listing")->with(['record' => $record]);
    }

    public function companyTypeForm()
    {
        $company_code = DB::select("select * from acc_companies ");

        return view("accounts.company.types.type_form")->with(['company_code' => $company_code]);
    }

    public function createCompanyType(createCompanyTypePost $request)
    {
        $post['company_code'] = strtoupper($request->input('company_code'));
        $post['company_name'] = strtoupper($request->input('company_name'));
        $post['company_type_code'] = strtoupper($request->input('company_type_code'));
        $post['company_type_name'] = strtoupper($request->input('company_type_name'));

        DB::table('acc_company_types')->insert($post);

        return redirect('/company/type/list')->with('status', 'Company Type created successfully');
    }

    public function companyTypeEdit(Request $request)
    {
        $recId = $request->id;

        $company_code = DB::select("select * from acc_companies");

        $record = DB::table('acc_company_types')->select('*')->where('id', $recId)->first();

        return view("accounts.company.types.type_edit_form")->with(['record' => $record, 'company_code' => $company_code]);
    }

    public function updateCompanyType(Request $request)
    {
        $post['company_code'] = strtoupper($request->input('company_code'));
        $post['company_name'] = strtoupper($request->input('company_name'));
        $post['company_type_code'] = strtoupper($request->input('company_type_code'));
        $post['company_type_name'] = strtoupper($request->input('company_type_name'));
        $recId = $request->input('id');

        DB::table('acc_company_types')->where('id', $recId)->update($post);

        return redirect('/company/type/list')->with('status', 'Company type updated successfully');
    }


    public function companyNature()
    {

        $company_code = DB::select("select * from acc_companies");

        //dd($company_code);

        return view("accounts.company.company_nature.nature")->with(['company_code' => $company_code]);
    }

    public function companyName(Request $request)
    {

        $input = $request->all();

        $company_name = DB::select("select * from acc_companies where company_code='" . $input['companyAccId'] . "'");


        $oUint = DB::table('acc_operating_units')->select('*')->where('company_code', $input['companyAccId'])->get();

        $ou_dropdown = '';
        $ou_dropdown .= '<option value="">Select Operating Unit</option>';
        foreach ($oUint as $row) {
            $ou_dropdown .= '<option value="' . $row->old_project_id . '">' . $row->project_name . ' - (' . $row->project_code . ')</option>';
        }


        $faculty = DB::table('acc_faculties')->select('*')->where('company_code', $input['companyAccId'])->get();

        $faculty_dropdown = '';
        $faculty_dropdown .= '<option value="">Select Faculty</option>';
        foreach ($faculty as $row) {
            $faculty_dropdown .= '<option value="' . $row->old_faculty_id1 . '">' . $row->faculty_name . ' - (' . $row->faculty_code . ')</option>';
        }


        $dg = DB::table('acc_dept_group')->where('company_code', $input['companyAccId'])->get();

        $dg_dropdown = '';
        $dg_dropdown .= '<option value="">Select Department Group Code</option>';
        foreach ($dg as $row) {
            $dg_dropdown .= '<option value="' . $row->dept_group_code . '">' . $row->dept_group_name . ' - (' . $row->dept_group_code . ')</option>';
        }


        $institute = DB::table('acc_institute')->where('company_code', $input['companyAccId'])->get();

        $institute_dropdown = '';
        $institute_dropdown .= '<option value="">Select Institute</option>';
        foreach ($institute as $row) {
            $institute_dropdown .= '<option value="' . $row->institute_code . '">' . $row->institute_name . ' - (' . $row->institute_code . ')</option>';
        }


        $dept = DB::table('acc_department')->where('company_code', $input['companyAccId'])->get();

        $dept_dropdown = '';
        $dept_dropdown .= '<option value="">Select Department</option>';
        foreach ($dept as $row) {
            $dept_dropdown .= '<option value="' . $row->old_departments_id1 . '">' . $row->department_name . ' - (' . $row->department_code . ')</option>';
        }

        $gl_accounts_list = DB::table('acc_gl_accounts')->where('company', $input['companyAccId'])->where('status', 'Active')->get();

        $gl_accounts_dropdown = '';
        $gl_accounts_dropdown .= '<option value="">Select GL</option>';
        foreach ($gl_accounts_list as $row) {
            $gl_accounts_dropdown .= '<option value="' . $row->gl_acc_code . '">' . $row->gl_acc . ' - (' . $row->gl_acc_code . ')</option>';
        }

        $vendor_profile_list = DB::table('acc_vendor_profile')->where('assign_company', $input['companyAccId'])->where('status', 'Active')->get();

        $vendor_profile_dropdown = '';
        $vendor_profile_dropdown .= '<option value="">Select Vendor</option>';
        foreach ($vendor_profile_list as $row) {
            $vendor_profile_dropdown .= '<option value="' . $row->id . '">' . $row->vendor_company_name . ' - (' . $row->id . ')</option>';
        }

        $bank_branch_list = DB::table('acc_banks_branches')->where('assign_company', $input['companyAccId'])->where('status', 'Active')->get();

        $bank_branch_dropdown = '';
        $bank_branch_dropdown .= '<option value="">Select Bank Branch</option>';
        foreach ($bank_branch_list as $row) {
            $bank_branch_dropdown .= '<option value="' . $row->bank_branch_code . '">' . $row->bank_branch_title . ' - (' . $row->bank_branch_code . ')</option>';
        }

        $html = $company_name[0];
        return response()->json([
            'html' => $html,
            'status' => true,
            'code' => 201,
            'oUnit' => $ou_dropdown,
            'faculty' => $faculty_dropdown,
            'dept_group' => $dg_dropdown,
            'institute' => $institute_dropdown,
            'gl_accounts' => $gl_accounts_dropdown,
            'dept' => $dept_dropdown,
            'bank_branch_dropdown' => $bank_branch_dropdown,
            'vendor_profile_dropdown' => $vendor_profile_dropdown
        ]);
    }

    public function companyNaturePost(companyNaturePost $request)
    {
        //        $validator = Validator::make($request->all(), [
        //            'company_name' => 'required|unique:company_code',
        //        ]);
        //
        //        if($validator->fails()){
        //            return redirect()->back('error','Duplicate Enrty');
        //        }
        $post['company_code'] = $request->input('company_code');
        $post['company_name'] = $request->input('company_name');
        $post['company_nature_code'] = strtoupper($request->input('company_nature_code'));
        $post['company_nature_name'] = strtoupper($request->input('company_nature_name'));
        $company_nature = DB::table('acc_company_natures')->insert($post);
        return redirect('/acc/company/nature/list')->with('status', 'Company Nature created successfully');
    }

    public function companyNatureList()
    {
        $nature_list = DB::select("select * from acc_company_natures");
        return view('accounts.company.company_nature.nature_list')->with(['nature_list' => $nature_list]);
    }
    public function companyNatureEdit(Request $request)
    {
        $input = $request->all();
        $id = base64_decode($input['id']);
        $nature_edit_data = DB::table('acc_company_natures')->select('*')->where('id', $id)->first();
        //dd($nature_edit_data);

        return view('accounts.company.company_nature.nature_edit')->with(['nature_edit_data' => $nature_edit_data]);
    }

    public function companyNatureEditPost(Request $request)
    {

        $input = $request->all();
        $nature_edit = DB::statement("update acc_company_natures set company_nature_code='" . strtoupper($input['nature_code']) . "',company_nature_name='" . strtoupper($input['nature_name']) . "' where id='" . $input['id'] . "' ");
        return redirect('/acc/company/nature/list');
    }


    public function companyCodeNaturePost(Request $request)
    {


        $input = $request->all();
        //dd($input);
        $comp_code = strtoupper($input['comp_code']);
        $company_check_code = DB::select("select * from acc_company_natures where company_code='" . $comp_code . "' ");
        if ($company_check_code) {
            //dd($input['currencyId']);

            $code = 200;
            $output = [
                'response' =>
                [
                    'code' => $code,
                    'messages' => 'Duplicate data',
                    'data' => $company_check_code[0],
                ],
            ];

            //return response()->json($output);
        } else {
            $code = 201;
            $output = [
                'response' =>
                [
                    'code' => $code,
                    'messages' => "Data not found",
                ],
            ];
        }

        return response()->json($output, $code);
    }




    //CURRENCY
    public function currencyCreate()
    {

        $company_code = DB::select("select * from acc_companies");
        return view('accounts.company.currency.add_currency')->with(['company_code' => $company_code]);
    }

    public function currencyCreatePost(createCompanyCurrencyPost $request)
    {

        $post['company_code'] = strtoupper($request->input('comp_code'));
        $post['company_name'] = strtoupper($request->input('comp_name'));
        $post['company_currency_code'] = strtoupper($request->input('company_currency_code'));
        $post['company_currency_name'] = strtoupper($request->input('company_currency_name'));
        $post['status'] = $request->input('status');
        $company_currency = DB::table('acc_company_currencies')->insert($post);
        return redirect('/acc/currency/list')->with('status', 'Currency created successfully');
    }
    public function currencyList()
    {

        $currency_list = DB::select("select * from acc_company_currencies");
        //dd($currency_list);
        return view('accounts.company.currency.currency_list')->with(['currency_list' => $currency_list]);
    }

    public function currencyEdit(Request $request)
    {

        $input = $request->all();
        $id = base64_decode($input['id']);

        $currency_edit = DB::table('acc_company_currencies')->select('*')->where('id', $id)->first();

        return view("accounts.company.currency.edit_currency")->with(['currency_edit' => $currency_edit]);
    }

    public function currencyEditPost(Request $request)
    {
        // dd($request);
        $post['company_currency_code'] = strtoupper($request->input('currency_code'));
        $post['company_currency_name'] = strtoupper($request->input('currency_name'));

        $post['status'] = $request->input('status');
        $recId = $request->input('id');
        DB::update("UPDATE acc_company_currencies SET status='o' WHERE company_code = '" . $request->input('comp_code') . "' ");
        DB::table('acc_company_currencies')->where('id', $recId)->update($post);

        return redirect('/acc/currency/list')->with('status', 'Currency updated successfully');
    }
    public function currencyCheckCode(Request $request)
    {


        $input = $request->all();
        $currency_code = strtoupper($input['currencyId']);
        $comp_code = strtoupper($input['comp_code']);
        $currency_check_code = DB::select("select * from acc_company_currencies where company_code='" . $comp_code . "' and company_currency_code = '" . $currency_code . "'");
        if ($currency_check_code) {
            //dd($input['currencyId']);

            $code = 200;
            $output = [
                'response' =>
                [
                    'code' => $code,
                    'messages' => 'Duplicate data',
                    'data' => $currency_check_code[0],
                ],
            ];

            //return response()->json($output);
        } else {
            $code = 201;
            $output = [
                'response' =>
                [
                    'code' => $code,
                    'messages' => "Data not found",
                ],
            ];
        }

        return response()->json($output, $code);
    }


    public function currencyCheckName(Request $request)
    {


        $input = $request->all();
        $currencyName = strtoupper($input['currencyName']);
        $comp_code = strtoupper($input['comp_code']);
        $currency_check_name = DB::select("select * from acc_company_currencies where company_code='" . $comp_code . "' and company_currency_name = '" . $currencyName . "'");
        if ($currency_check_name) {
            //dd($input['currencyId']);

            $code = 200;
            $output = [
                'response' =>
                [
                    'code' => $code,
                    'messages' => 'Duplicate data',
                    'data' => $currency_check_name[0],
                ],
            ];

            //return response()->json($output);
        } else {
            $code = 201;
            $output = [
                'response' =>
                [
                    'code' => $code,
                    'messages' => "Data not found",
                ],
            ];
        }

        return response()->json($output, $code);
    }

    public function countryCheckCode(Request $request)
    {


        $input = $request->all();
        $country_code = strtoupper($input['country_code']);
        $comp_code = strtoupper($input['comp_code']);
        $country_check_code = DB::select("select * from acc_company_countries where company_code='" . $comp_code . "' and country_code = '" . $country_code . "'");
        if ($country_check_code) {
            //dd($input['currencyId']);

            $code = 200;
            $output = [
                'response' =>
                [
                    'code' => $code,
                    'messages' => 'Duplicate data',
                    'data' => $country_check_code[0],
                ],
            ];

            //return response()->json($output);
        } else {
            $code = 201;
            $output = [
                'response' =>
                [
                    'code' => $code,
                    'messages' => "Data not found",
                ],
            ];
        }

        return response()->json($output, $code);
    }

    public function countryCheckName(Request $request)
    {


        $input = $request->all();
        $country_name = strtoupper($input['country_name']);
        $comp_code = strtoupper($input['comp_code']);
        $country_check_name = DB::select("select * from acc_company_countries where company_code='" . $comp_code . "' and country_name = '" . $country_name . "'");

        if ($country_check_name) {
            //dd($input['currencyId']);

            $code = 200;
            $output = [
                'response' =>
                [
                    'code' => $code,
                    'messages' => 'Duplicate data',
                    'data' => $country_check_name[0],
                ],
            ];

            //return response()->json($output);
        } else {
            $code = 201;
            $output = [
                'response' =>
                [
                    'code' => $code,
                    'messages' => "Data not found",
                ],
            ];
        }

        return response()->json($output, $code);
    }


    public function companyCountryName(Request $request)
    {

        $input = $request->all();
        $companyAccId = strtoupper($input['companyAccId']);

        $company_name = DB::table('acc_companies')
            ->leftJoin('acc_company_countries', 'acc_company_countries.company_code', 'like', 'acc_companies.company_code')
            ->where('acc_companies.company_code', $companyAccId)
            ->where('acc_company_countries.status', 'd')
            ->get();

        if ($company_name) {

            $code = 200;
            $output = [
                'response' =>
                [
                    'code' => $code,
                    'messages' => 'Duplicate data',
                    'data' => $company_name[0],
                ],
            ];

            //return response()->json($output);
        } else {
            $code = 201;
            $output = [
                'response' =>
                [
                    'code' => $code,
                    'messages' => "Data not found",
                ],
            ];
        }

        return response()->json($output, $code);
    }


    public function companyProvinceCode(Request $request)
    {

        $input = $request->all();
        $province_code = strtoupper($input['province_code']);
        $comp_code = strtoupper($input['comp_code']);
        $province_check_code = DB::select("select * from acc_provinces where company_code='" . $comp_code . "' and province_code = '" . $province_code . "'");
        if ($province_check_code) {
            //dd($input['currencyId']);

            $code = 200;
            $output = [
                'response' =>
                [
                    'code' => $code,
                    'messages' => 'Duplicate data',
                    'data' => $province_check_code[0],
                ],
            ];

            //return response()->json($output);
        } else {
            $code = 201;
            $output = [
                'response' =>
                [
                    'code' => $code,
                    'messages' => "Data not found",
                ],
            ];
        }

        return response()->json($output, $code);
    }


    public function companyProvinceName(Request $request)
    {


        $input = $request->all();
        $province_name = strtoupper($input['province_name']);
        $comp_code = strtoupper($input['comp_code']);
        $province_check_name = DB::select("select * from acc_provinces where company_code='" . $comp_code . "' and province_name = '" . $province_name . "'");

        if ($province_check_name) {
            //dd($input['currencyId']);

            $code = 200;
            $output = [
                'response' =>
                [
                    'code' => $code,
                    'messages' => 'Duplicate data',
                    'data' => $province_check_name[0],
                ],
            ];

            //return response()->json($output);
        } else {
            $code = 201;
            $output = [
                'response' =>
                [
                    'code' => $code,
                    'messages' => "Data not found",
                ],
            ];
        }

        return response()->json($output, $code);
    }


    public function companyCityName(Request $request)
    {
        $input = $request->all();
        $companyAccId = strtoupper($input['companyAccId']);

        $company_name = DB::table('acc_companies')
            ->leftJoin('acc_company_countries', 'acc_company_countries.company_code', 'like', 'acc_companies.company_code')
            ->leftJoin('acc_provinces', 'acc_provinces.company_code', 'like', 'acc_companies.company_code')
            ->where('acc_companies.company_code', $companyAccId)
            ->where('acc_company_countries.status', 'd')
            ->get();

        $province_list = DB::table('acc_provinces')->where('company_code', $companyAccId)->where('country_code', $company_name[0]->country_code)->get();

        $province_dropdown = '';
        $province_dropdown .= '<option value="">Select Province</option>';
        foreach ($province_list as $row) {
            $province_dropdown .= '<option value="' . $row->province_code . '">' . $row->province_name . ' - (' . $row->province_code . ')</option>';
        }




        if ($company_name) {

            $code = 200;
            $output = [
                'response' =>
                [
                    'code' => $code,
                    'messages' => 'Duplicate data',
                    'data' => $company_name[0],
                    'province_dropdown' => $province_dropdown,
                ],
            ];
        } else {
            $code = 201;
            $output = [
                'response' =>
                [
                    'code' => $code,
                    'messages' => "Data not found",
                ],
            ];
        }

        return response()->json($output, $code);
    }


    public function companyCityCode(Request $request)
    {

        $input = $request->all();
        $city_code = strtoupper($input['city_code']);
        $comp_code = strtoupper($input['comp_code']);
        $city_check_code = DB::select("select * from acc_cities where company_code='" . $comp_code . "' and city_code = '" . $city_code . "'");
        if ($city_check_code) {
            //dd($input['currencyId']);

            $code = 200;
            $output = [
                'response' =>
                [
                    'code' => $code,
                    'messages' => 'Duplicate data',
                    'data' => $city_check_code[0],
                ],
            ];

            //return response()->json($output);
        } else {
            $code = 201;
            $output = [
                'response' =>
                [
                    'code' => $code,
                    'messages' => "Data not found",
                ],
            ];
        }

        return response()->json($output, $code);
    }


    public function companyCityNameCheck(Request $request)
    {
        $input = $request->all();
        $city_name = strtoupper($input['city_name']);
        $comp_code = strtoupper($input['comp_code']);
        $city_check_name = DB::select("select * from acc_cities where company_code='" . $comp_code . "' and city_name = '" . $city_name . "'");

        if ($city_check_name) {
            //dd($input['currencyId']);

            $code = 200;
            $output = [
                'response' =>
                [
                    'code' => $code,
                    'messages' => 'Duplicate data',
                    'data' => $city_check_name[0],
                ],
            ];

            //return response()->json($output);
        } else {
            $code = 201;
            $output = [
                'response' =>
                [
                    'code' => $code,
                    'messages' => "Data not found",
                ],
            ];
        }

        return response()->json($output, $code);
    }


    public function companyOunitCode(Request $request)
    {

        $input = $request->all();
        $project_code = strtoupper($input['project_code']);
        $comp_code = strtoupper($input['comp_code']);
        $ou_check_code = DB::select("select * from acc_operating_units where company_code='" . $comp_code . "' and project_code = '" . $project_code . "'");
        if ($ou_check_code) {
            //dd($input['currencyId']);

            $code = 200;
            $output = [
                'response' =>
                [
                    'code' => $code,
                    'messages' => 'Duplicate data',
                    'data' => $ou_check_code[0],
                ],
            ];

            //return response()->json($output);
        } else {
            $code = 201;
            $output = [
                'response' =>
                [
                    'code' => $code,
                    'messages' => "Data not found",
                ],
            ];
        }

        return response()->json($output, $code);
    }


    public function companyOunitName(Request $request)
    {

        $input = $request->all();
        $project_name = strtoupper($input['project_name']);
        $comp_code = strtoupper($input['comp_code']);
        $ou_check_name = DB::select("select * from acc_operating_units where company_code='" . $comp_code . "' and project_name = '" . $project_name . "' ");

        if ($ou_check_name) {
            //dd($input['currencyId']);

            $code = 200;
            $output = [
                'response' =>
                [
                    'code' => $code,
                    'messages' => 'Duplicate data',
                    'data' => $ou_check_name[0],
                ],
            ];

            //return response()->json($output);
        } else {
            $code = 201;
            $output = [
                'response' =>
                [
                    'code' => $code,
                    'messages' => "Data not found",
                ],
            ];
        }

        return response()->json($output, $code);
    }


    public function companyInstituteName(Request $request)
    {

        $input = $request->all();
        $companyAccId = strtoupper($input['companyAccId']);

        /*$company_name = DB::table('acc_companies')
            ->leftJoin('acc_operating_units', 'acc_operating_units.company_code', 'like', 'acc_companies.company_code')
            ->leftJoin('acc_faculties', 'acc_faculties.company_code', 'like', 'acc_companies.company_code')
            ->where('acc_companies.company_code',$companyAccId)
            ->get();*/
        $company_name = DB::table('acc_companies')->select('*')->where('acc_companies.company_code', $companyAccId)->first();

        $oUint = DB::table('acc_operating_units')->select('*')->where('company_code', $companyAccId)->get();

        $ou_dropdown = '';
        $ou_dropdown .= '<option value="">Select Operating Unit</option>';
        foreach ($oUint as $row) {
            $ou_dropdown .= '<option value="' . $row->project_code . '">' . $row->project_name . ' - (' . $row->project_code . ')</option>';
        }


        $faculty = DB::table('acc_faculties')->select('*')->where('company_code', $companyAccId)->get();

        $faculty_dropdown = '';
        $faculty_dropdown .= '<option value="">Select Faculty</option>';
        foreach ($faculty as $row) {
            $faculty_dropdown .= '<option value="' . $row->faculty_code . '">' . $row->faculty_name . ' - (' . $row->faculty_code . ')</option>';
        }


        if ($company_name) {

            $code = 200;
            $output = [
                'response' =>
                [
                    'code' => $code,
                    'messages' => 'Duplicate data',
                    'data' => $company_name,
                    'ou' => $ou_dropdown,
                    'faculty' => $faculty_dropdown
                ],
            ];

            //return response()->json($output);
        } else {
            $code = 201;
            $output = [
                'response' =>
                [
                    'code' => $code,
                    'messages' => "Data not found",
                    'ou' => $ou_dropdown,
                    'faculty' => $faculty_dropdown
                ],
            ];
        }

        return response()->json($output, $code);
    }


    public function companyInstituteCode(Request $request)
    {

        $input = $request->all();
        $institute_code = strtoupper($input['institute_code']);
        $comp_code = strtoupper($input['comp_code']);
        $ou_check_code = DB::select("select * from acc_institute where company_code='" . $comp_code . "' and institute_code = '" . $institute_code . "'");
        if ($ou_check_code) {
            //dd($input['currencyId']);

            $code = 200;
            $output = [
                'response' =>
                [
                    'code' => $code,
                    'messages' => 'Duplicate data',
                    'data' => $ou_check_code[0],
                ],
            ];

            //return response()->json($output);
        } else {
            $code = 201;
            $output = [
                'response' =>
                [
                    'code' => $code,
                    'messages' => "Data not found",
                ],
            ];
        }

        return response()->json($output, $code);
    }


    public function companyInstituteNameCheck(Request $request)
    {

        $input = $request->all();
        $institute_name = strtoupper($input['institute_name']);
        $comp_code = strtoupper($input['comp_code']);
        $ou_check_name = DB::select("select * from acc_institute where company_code='" . $comp_code . "' and institute_name = '" . $institute_name . "' ");

        if ($ou_check_name) {
            //dd($input['currencyId']);

            $code = 200;
            $output = [
                'response' =>
                [
                    'code' => $code,
                    'messages' => 'Duplicate data',
                    'data' => $ou_check_name[0],
                ],
            ];

            //return response()->json($output);
        } else {
            $code = 201;
            $output = [
                'response' =>
                [
                    'code' => $code,
                    'messages' => "Data not found",
                ],
            ];
        }

        return response()->json($output, $code);
    }


    public function companiesName(Request $request)
    {

        $input = $request->all();
        $companyAccId = strtoupper($input['companyAccId']);

        $company_name = DB::table('acc_companies')
            ->leftJoin('acc_company_countries', 'acc_company_countries.company_code', 'like', 'acc_companies.company_code')
            ->leftJoin('acc_provinces', 'acc_provinces.company_code', 'like', 'acc_companies.company_code')
            ->leftJoin('acc_company_natures', 'acc_company_natures.company_code', 'like', 'acc_companies.company_code')
            ->leftJoin('acc_company_types', 'acc_company_types.company_code', 'like', 'acc_companies.company_code')
            ->leftJoin('acc_company_currencies', 'acc_company_currencies.company_code', 'like', 'acc_companies.company_code')
            ->leftJoin('acc_cities', 'acc_cities.company_code', 'like', 'acc_companies.company_code')
            ->select(
                'acc_companies.*',
                'acc_company_countries.*',
                'acc_provinces.*',
                'acc_company_natures.*',
                'acc_company_types.*',
                'acc_company_currencies.*',
                'acc_cities.*'
            )
            ->where('acc_companies.company_code', $companyAccId)
            ->where('acc_company_countries.status', 'd')
            ->get();

        if ($company_name) {

            $code = 200;
            $output = [
                'response' =>
                [
                    'code' => $code,
                    'messages' => 'Duplicate data',
                    'data' => $company_name[0],
                ],
            ];

            //return response()->json($output);
        } else {
            $code = 201;
            $output = [
                'response' =>
                [
                    'code' => $code,
                    'messages' => "Data not found",
                ],
            ];
        }

        return response()->json($output, $code);
    }


    public function companyFacultyName(Request $request)
    {

        $input = $request->all();
        $companyAccId = strtoupper($input['companyAccId']);

        /*$company_name = DB::table('acc_companies')
            ->leftJoin('acc_faculties', 'acc_faculties.company_code', 'like', 'acc_companies.company_code')
            ->where('acc_companies.company_code',$companyAccId)
            ->get();*/

        $company_name = DB::table('acc_companies')->where('company_code', $companyAccId)->first();

        $faculty = DB::table('acc_faculties')->select('*')->where('company_code', $companyAccId)->get();

        $faculty_dropdown = '';
        $faculty_dropdown .= '<option value="">Select Faculty</option>';
        foreach ($faculty as $row) {
            $faculty_dropdown .= '<option value="' . $row->faculty_code . '">' . $row->faculty_name . ' - (' . $row->faculty_code . ')</option>';
        }

        if ($company_name) {

            $code = 200;
            $output = [
                'response' =>
                [
                    'code' => $code,
                    'messages' => 'Duplicate data',
                    'data' => $company_name,
                    'faculty' => $faculty_dropdown
                ],
            ];

            //return response()->json($output);
        } else {
            $code = 201;
            $output = [
                'response' =>
                [
                    'code' => $code,
                    'messages' => "Data not found",
                    'faculty' => $faculty_dropdown
                ],
            ];
        }

        return response()->json($output, $code);
    }


    public function companyDgCode(Request $request)
    {

        $input = $request->all();
        $dg_code = strtoupper($input['dg_code']);
        $comp_code = strtoupper($input['comp_code']);
        $ou_check_code = DB::select("select * from acc_dept_group where company_code='" . $comp_code . "' and dept_group_code = '" . $dg_code . "'");
        if ($ou_check_code) {
            //dd($input['currencyId']);

            $code = 200;
            $output = [
                'response' =>
                [
                    'code' => $code,
                    'messages' => 'Duplicate data',
                    'data' => $ou_check_code[0],
                ],
            ];

            //return response()->json($output);
        } else {
            $code = 201;
            $output = [
                'response' =>
                [
                    'code' => $code,
                    'messages' => "Data not found",
                ],
            ];
        }

        return response()->json($output, $code);
    }

    public function companyDgName(Request $request)
    {

        $input = $request->all();
        $dg_name = strtoupper($input['dg_name']);
        $comp_code = strtoupper($input['comp_code']);
        $ou_check_name = DB::select("select * from acc_dept_group where company_code='" . $comp_code . "' and dept_group_name = '" . $dg_name . "' ");

        if ($ou_check_name) {
            //dd($input['currencyId']);

            $code = 200;
            $output = [
                'response' =>
                [
                    'code' => $code,
                    'messages' => 'Duplicate data',
                    'data' => $ou_check_name[0],
                ],
            ];

            //return response()->json($output);
        } else {
            $code = 201;
            $output = [
                'response' =>
                [
                    'code' => $code,
                    'messages' => "Data not found",
                ],
            ];
        }

        return response()->json($output, $code);
    }


    public function companyDgNames(Request $request)
    {

        $input = $request->all();
        $companyAccId = strtoupper($input['companyAccId']);

        /*$company_name = DB::table('acc_companies')
            ->leftJoin('acc_dept_group', 'acc_dept_group.company_code', 'like', 'acc_companies.company_code')
            ->leftJoin('acc_faculties', 'acc_faculties.company_code', 'like', 'acc_companies.company_code')
            ->select('acc_companies.*','acc_faculties.*','acc_dept_group.*')
            ->where('acc_companies.company_code',$companyAccId)
            ->get();*/


        $company_name = DB::table('acc_companies')->where('company_code', $companyAccId)->first();

        $dg = DB::table('acc_dept_group')->where('company_code', $companyAccId)->get();

        $dg_dropdown = '';
        $dg_dropdown .= '<option value="">Department Group Code</option>';
        foreach ($dg as $row) {
            $dg_dropdown .= '<option value="' . $row->dept_group_code . '">' . $row->dept_group_name . ' - (' . $row->dept_group_code . ')</option>';
        }


        $faculty = DB::table('acc_faculties')->select('*')->where('company_code', $companyAccId)->get();

        $faculty_dropdown = '';
        $faculty_dropdown .= '<option value="">Select Faculty</option>';
        foreach ($faculty as $row) {
            $faculty_dropdown .= '<option value="' . $row->faculty_code . '">' . $row->faculty_name . ' - (' . $row->faculty_code . ')</option>';
        }


        if ($company_name) {

            $code = 200;
            $output = [
                'response' =>
                [
                    'code' => $code,
                    'messages' => 'Duplicate data',
                    'data' => $company_name,
                    'faculty' => $faculty_dropdown,
                    'dept_group' => $dg_dropdown
                ],
            ];

            //return response()->json($output);
        } else {
            $code = 201;
            $output = [
                'response' =>
                [
                    'code' => $code,
                    'messages' => "Data not found",
                    'faculty' => $faculty_dropdown,
                    'dept_group' => $dg_dropdown
                ],
            ];
        }

        return response()->json($output, $code);
    }


    public function companyDeptCheckCode(Request $request)
    {

        $input = $request->all();
        $dept_code = strtoupper($input['dept_code']);
        $comp_code = strtoupper($input['comp_code']);
        $ou_check_code = DB::select("select * from acc_department where company_code='" . $comp_code . "' and department_code = '" . $dept_code . "'");
        if ($ou_check_code) {
            //dd($input['currencyId']);

            $code = 200;
            $output = [
                'response' =>
                [
                    'code' => $code,
                    'messages' => 'Duplicate data',
                    'data' => $ou_check_code[0],
                ],
            ];

            //return response()->json($output);
        } else {
            $code = 201;
            $output = [
                'response' =>
                [
                    'code' => $code,
                    'messages' => "Data not found",
                ],
            ];
        }

        return response()->json($output, $code);
    }


    public function companyTypeCheckCode(Request $request)
    {

        $input = $request->all();
        $company_type_code = strtoupper($input['company_type_code']);
        $comp_code = strtoupper($input['comp_code']);
        $ou_check_code = DB::select("select * from acc_company_types where company_code='" . $comp_code . "' and company_type_code = '" . $company_type_code . "'");
        if ($ou_check_code) {
            //dd($input['currencyId']);

            $code = 200;
            $output = [
                'response' =>
                [
                    'code' => $code,
                    'messages' => 'Duplicate data',
                    'data' => $ou_check_code[0],
                ],
            ];

            //return response()->json($output);
        } else {
            $code = 201;
            $output = [
                'response' =>
                [
                    'code' => $code,
                    'messages' => "Data not found",
                ],
            ];
        }

        return response()->json($output, $code);
    }


    public function companyTypeCheckName(Request $request)
    {

        $input = $request->all();
        $company_type_name = strtoupper($input['company_type_name']);
        $comp_code = strtoupper($input['comp_code']);
        $ou_check_name = DB::select("select * from acc_company_types where company_code='" . $comp_code . "' and company_type_name = '" . $company_type_name . "' ");

        if ($ou_check_name) {
            //dd($input['currencyId']);

            $code = 200;
            $output = [
                'response' =>
                [
                    'code' => $code,
                    'messages' => 'Duplicate data',
                    'data' => $ou_check_name[0],
                ],
            ];

            //return response()->json($output);
        } else {
            $code = 201;
            $output = [
                'response' =>
                [
                    'code' => $code,
                    'messages' => "Data not found",
                ],
            ];
        }

        return response()->json($output, $code);
    }


    public function companyInstituteProjectCheckCode(Request $request)
    {

        $input = $request->all();
        $projectCode = strtoupper($input['projectCode']);

        $ou_check_name = DB::select("select * from acc_operating_units where project_code = '" . $projectCode . "' ");

        if ($ou_check_name) {
            //dd($input['currencyId']);

            $code = 200;
            $output = [
                'response' =>
                [
                    'code' => $code,
                    'messages' => 'Duplicate data',
                    'data' => $ou_check_name[0],
                ],
            ];

            //return response()->json($output);
        } else {
            $code = 201;
            $output = [
                'response' =>
                [
                    'code' => $code,
                    'messages' => "Data not found",
                ],
            ];
        }

        return response()->json($output, $code);
    }


    public function companyInstituteFacultyCheckCode(Request $request)
    {

        $input = $request->all();
        $facultyCode = strtoupper($input['facultyCode']);

        $ou_check_name = DB::select("select * from acc_faculties where faculty_code = '" . $facultyCode . "' ");
        // GET Faculty Group Dept by Faculty Code
        $get_faculty_gdept_by_fcode = DB::table('acc_dept_group')->select('*')->where('faculty_code', $facultyCode)->get();
        $dept_group_dropdown = '';
        $dept_group_dropdown .= '<option value="">Select</option>';
        foreach ($get_faculty_gdept_by_fcode as $row) {
            $dept_group_dropdown .= '<option value="' . $row->dept_group_code . '">' . $row->dept_group_name . ' - (' . $row->dept_group_code . ')</option>';
        }
        // GET Faculty Group Dept by Faculty Code
        if ($ou_check_name) {
            //dd($input['currencyId']);

            $code = 200;
            $output = [
                'response' =>
                [
                    'code' => $code,
                    'messages' => 'Duplicate data',
                    'data' => $ou_check_name[0],
                    'faculty_groupdeptcode_dropdown' => $dept_group_dropdown,
                ],
            ];

            //return response()->json($output);
        } else {
            $code = 201;
            $output = [
                'response' =>
                [
                    'code' => $code,
                    'messages' => "Data not found",
                ],
            ];
        }

        return response()->json($output, $code);
    }


    public function companyDepartmentCheckCode(Request $request)
    {

        $input = $request->all();
        $dgCode = strtoupper($input['dgCode']);

        $ou_check_code = DB::select("select * from acc_dept_group where dept_group_code = '" . $dgCode . "'");
        if ($ou_check_code) {
            //dd($input['currencyId']);

            $code = 200;
            $output = [
                'response' =>
                [
                    'code' => $code,
                    'messages' => 'Duplicate data',
                    'data' => $ou_check_code[0],
                ],
            ];

            //return response()->json($output);
        } else {
            $code = 201;
            $output = [
                'response' =>
                [
                    'code' => $code,
                    'messages' => "Data not found",
                ],
            ];
        }

        return response()->json($output, $code);
    }


    public function companyProgramCheckCode(Request $request)
    {

        $input = $request->all();
        $program_code = strtoupper($input['program_code']);
        $comp_code = strtoupper($input['comp_code']);
        $ou_check_code = DB::select("select * from acc_program where company_code='" . $comp_code . "' and program_code = '" . $program_code . "'");
        if ($ou_check_code) {
            //dd($input['currencyId']);

            $code = 200;
            $output = [
                'response' =>
                [
                    'code' => $code,
                    'messages' => 'Duplicate data',
                    'data' => $ou_check_code[0],
                ],
            ];

            //return response()->json($output);
        } else {
            $code = 201;
            $output = [
                'response' =>
                [
                    'code' => $code,
                    'messages' => "Data not found",
                ],
            ];
        }

        return response()->json($output, $code);
    }


    public function companyProgramCheckName(Request $request)
    {

        $input = $request->all();
        $program_name = strtoupper($input['program_name']);
        $comp_code = strtoupper($input['comp_code']);
        $ou_check_name = DB::select("select * from acc_program where company_code='" . $comp_code . "' and program_name = '" . $program_name . "' ");

        if ($ou_check_name) {
            //dd($input['currencyId']);

            $code = 200;
            $output = [
                'response' =>
                [
                    'code' => $code,
                    'messages' => 'Duplicate data',
                    'data' => $ou_check_name[0],
                ],
            ];

            //return response()->json($output);
        } else {
            $code = 201;
            $output = [
                'response' =>
                [
                    'code' => $code,
                    'messages' => "Data not found",
                ],
            ];
        }

        return response()->json($output, $code);
    }



    //COUNTRY
    public function countryCreate()
    {
        $company_code = DB::select("select * from acc_companies");
        //$country_code=DB::select("select * from acc_company_countries");
        return view('accounts.company.country.add_country')->with(['company_code' => $company_code]);
    }

    public function countryCreatePost(Request $request)
    {

        $post['company_code'] = $request->input('comp_code');
        $post['company_name'] = $request->input('comp_name');
        $post['country_code'] = strtoupper($request->input('country_code'));
        $post['country_name'] = strtoupper($request->input('country_name'));
        $post['status'] = $request->input('status');
        $company_country = DB::table('acc_company_countries')->insert($post);
        return redirect('/acc/country/list')->with('status', 'country created successfully');
    }
    public function countryList()
    {

        $country_list = DB::select("select * from acc_company_countries");
        //dd($currency_list);
        return view('accounts.company.country.country_list')->with(['country_list' => $country_list]);
    }

    public function countryEdit(Request $request)
    {

        $input = $request->all();
        $id = base64_decode($input['id']);

        $country_edit = DB::table('acc_company_countries')->select('*')->where('id', $id)->first();

        return view("accounts.company.country.edit_country")->with(['country_edit' => $country_edit]);
    }

    public function countryEditPost(Request $request)
    {
        //dd($request);
        $post['country_code'] = strtoupper($request->input('country_code'));
        $post['country_name'] = strtoupper($request->input('country_name'));
        $post['company_code'] = strtoupper($request->input('comp_code'));
        $post['status'] = $request->input('status');
        $recId = $request->input('id');
        //DB::table('acc_company_countries')->where('company_code', '=', $post['company_code'])->update(['status','o']);

        DB::update("UPDATE acc_company_countries SET status='o' WHERE company_code = '" . $post['company_code'] . "' ");

        DB::table('acc_company_countries')->where('id', $recId)->update($post);

        return redirect('/acc/country/list')->with('status', 'Country updated successfully');
    }

    //PROVINCE
    public function provinceCreate()
    {
        $company_code = DB::select("select * from acc_companies");

        return view('accounts.company.province.add_province')->with(['company_code' => $company_code]);
    }

    public function provinceCreatePost(Request $request)
    {

        $post['company_code'] = $request->input('comp_code');
        $post['company_name'] = $request->input('comp_name');

        $post['status'] = $request->input('status');

        $post['country_code'] = strtoupper($request->input('country_code'));
        $post['country_name'] = strtoupper($request->input('country_name'));

        $post['province_code'] = strtoupper($request->input('province_code'));
        $post['province_name'] = strtoupper($request->input('province_name'));

        $company_province = DB::table('acc_provinces')->insert($post);

        return redirect('/acc/province/list')->with('status', 'Province created successfully');
    }

    public function provinceList()
    {

        $province_list = DB::select("select * from acc_provinces");
        //dd($currency_list);
        return view('accounts.company.province.province_list')->with(['province_list' => $province_list]);
    }

    public function provinceEdit(Request $request)
    {

        $input = $request->all();
        $id = base64_decode($input['id']);

        $country_edit = DB::table('acc_provinces')->select('*')->where('id', $id)->first();

        return view("accounts.company.province.edit_province")->with(['country_edit' => $country_edit]);
    }

    public function provinceEditPost(Request $request)
    {
        //dd($request);
        $post['country_code'] = strtoupper($request->input('country_code'));
        $post['country_name'] = strtoupper($request->input('country_name'));
        $post['company_code'] = strtoupper($request->input('comp_code'));
        $post['status'] = $request->input('status');
        $recId = $request->input('id');

        DB::update("UPDATE acc_provinces SET status='o' WHERE company_code = '" . $post['company_code'] . "' ");

        DB::table('acc_provinces')->where('id', $recId)->update($post);

        return redirect('/acc/province/list')->with('status', 'Province updated successfully');
    }

    //CITIES
    public function cityList()
    {
        $city_list = DB::select("select * from acc_cities");

        return view('accounts.company.cities.city_list')->with(['city_list' => $city_list]);
    }

    public function cityCreate()
    {
        $company_code = DB::select("select * from acc_companies");

        return view('accounts.company.cities.add_city')->with(['company_code' => $company_code]);
    }

    public function cityCreatePost(Request $request)
    {

        $post['company_code'] = $request->input('comp_code');
        $post['company_name'] = $request->input('comp_name');

        $post['status'] = $request->input('status');

        $post['country_code'] = strtoupper($request->input('country_code'));
        $post['country_name'] = strtoupper($request->input('country_name'));

        $post['province_code'] = strtoupper($request->input('province_code'));
        $post['province_name'] = strtoupper($request->input('province_name'));

        $post['city_code'] = strtoupper($request->input('city_code'));
        $post['city_name'] = strtoupper($request->input('city_name'));

        $company_city = DB::table('acc_cities')->insert($post);

        return redirect('/acc/city/list')->with('status', 'City created successfully');
    }

    public function cityEdit(Request $request)
    {

        $input = $request->all();
        $id = base64_decode($input['id']);

        $country_edit = DB::table('acc_cities')->select('*')->where('id', $id)->first();

        return view("accounts.company.cities.edit_city")->with(['country_edit' => $country_edit]);
    }

    public function cityEditPost(Request $request)
    {
        $post['country_code'] = strtoupper($request->input('country_code'));
        $post['country_name'] = strtoupper($request->input('country_name'));
        $post['company_code'] = strtoupper($request->input('comp_code'));
        $post['status'] = $request->input('status');
        $recId = $request->input('id');

        DB::update("UPDATE acc_cities SET status='o' WHERE company_code = '" . $post['company_code'] . "' ");

        DB::table('acc_cities')->where('id', $recId)->update($post);

        return redirect('/acc/city/list')->with('status', 'City updated successfully');
    }


    public function ListOperatingUnit()
    {

        $unit = DB::table('acc_operating_units')->select('*')->get();

        return view("accounts.company.operating_unit.operating_unit_list")->with(['operating_unit' => $unit]);
    }


    public function createOperatingUnit()
    {
        $old_project = DB::table('projects')->select('*')->where('enable_flag', 'Y')->get();
        $company_code = DB::select("select * from acc_companies");
        return view("accounts.company.operating_unit.operating_unit_form")->with(['company_code' => $company_code, 'old_project' => $old_project]);
    }


    public function saveOperatingUnit(Request $request)
    {

        //dd($request);
        $post['company_code'] = strtoupper($request->input('company_code'));
        $post['company_name'] = strtoupper($request->input('company_name'));
        $post['project_name'] = strtoupper($request->input('project_name'));
        $post['project_code'] = strtoupper($request->input('project_code'));
        $post['old_project_id'] = strtoupper($request->input('old_project_id'));


        DB::table('acc_operating_units')->insert($post);

        return redirect('/list/operating/unit/');
    }


    public function editOperatingUnit(Request $request)
    {
        $recId = $request->id;
        $company_code = DB::select("select * from acc_companies");

        $project = DB::table('acc_operating_units')->select('*')->where('id', $recId)->first();

        $old_project = DB::table('projects')->select('*')->where('enable_flag', 'Y')->get();
        //dd($old_project);
        return view("accounts.company.operating_unit.operating_unit_edit")->with(['project' => $project, 'company_code' => $company_code, 'old_project' => $old_project]);
    }


    public function updateOperatingUnit(Request $request)
    {
        $recId = $request->input('id');



        $post['company_code'] = strtoupper($request->input('company_code'));
        $post['company_name'] = strtoupper($request->input('company_name'));
        $post['project_name'] = strtoupper($request->input('project_name'));
        $post['project_code'] = strtoupper($request->input('project_code'));
        $post['old_project_id'] = strtoupper($request->input('old_project_id'));

        DB::table('acc_operating_units')->where('id', $recId)->update($post);

        return redirect('/list/operating/unit/');
    }

    public function operatingUnitCheckCode(Request $request)
    {

        $input = $request->all();
        //dd($input);
        $project_code = strtoupper($input['projectCode']);
        $comp_code = strtoupper($input['comp_code']);
        $project_check_code = DB::select("select * from acc_operating_units where company_code='" . $comp_code . "' and project_code like '%" . $project_code . "%'");
        if ($project_check_code) {
            //dd($input['currencyId']);

            $code = 200;
            $output = [
                'response' =>
                [
                    'code' => $code,
                    'messages' => 'Duplicate data',
                    'data' => $project_check_code[0],
                ],
            ];

            //return response()->json($output);
        } else {
            $code = 201;
            $output = [
                'response' =>
                [
                    'code' => $code,
                    'messages' => "Data not found",
                ],
            ];
        }

        return response()->json($output, $code);
    }


    public function operatingUnitCheckName(Request $request)
    {

        $input = $request->all();
        //dd($input);
        $project_name = strtoupper($input['projectName']);
        $comp_code = strtoupper($input['comp_code']);
        $project_check_name = DB::select("select * from acc_operating_units where company_code='" . $comp_code . "' and project_name like '%" . $project_name . "%'");
        if ($project_check_name) {
            //dd($input['currencyId']);

            $code = 200;
            $output = [
                'response' =>
                [
                    'code' => $code,
                    'messages' => 'Duplicate data',
                    'data' => $project_check_name[0],
                ],
            ];

            //return response()->json($output);
        } else {
            $code = 201;
            $output = [
                'response' =>
                [
                    'code' => $code,
                    'messages' => "Data not found",
                ],
            ];
        }

        return response()->json($output, $code);
    }

    public function deptGroupList()
    {
        $dg_list = DB::table('acc_dept_group')->select('*')->get();

        return view('accounts.company.dept_group.dg_list')->with(['dg_list' => $dg_list]);
    }

    public function deptGroupForm()
    {
        $company_code = DB::select("select * from acc_companies");
        $dg_list = DB::table('acc_dept_group')->select('*')->orderby('id', 'DESC')->get();

        return view('accounts.company.dept_group.add_dg')->with(['company_code' => $company_code, 'dg_list' => $dg_list]);
    }

    public function deptGroupPost(Request $request)
    {
        //Trial
        // dd($request);
        //Check and Validate
        $check_and_validate = DB::table('acc_assign_no_range_group_dept_acodec')->where('company', $request->comp_code)->where('faculty_functionalarea', $request->faculty_code)->where('status', 'Active')->first();
        $get_last_id = DB::table('acc_dept_group')->where('company_code', $request->comp_code)->where('faculty_code', $request->faculty_code)->latest('id')->first();
        if (isset($get_last_id)) {
            $last_id = $get_last_id->dept_group_code;
            $new_id = $get_last_id->dept_group_code + 1;
        } else {
            $last_id = 0;
        }

        if ($check_and_validate) {
            if ($last_id == 0) {
                $gd_acc_code = $check_and_validate->range_from;
            } elseif ($new_id >= $check_and_validate->range_from && $new_id <= $check_and_validate->range_to) {
                $gd_acc_code = $new_id;
            } elseif ($check_and_validate->range_from > $last_id) {
                $gd_acc_code = $check_and_validate->range_from;
            } elseif ($new_id > $check_and_validate->range_to) {

                return back()->with('errors_show2', 'Range Completed Create New Department Group Coding Range For Auto Code Creation');
            } else {
                return back()->with('errors_show', 'First Create Department Group Coding Range For Auto Code Creation');
            }
        } else {
            return back()->with('errors_show', 'First Create Department Group Coding Range For Auto Code Creation');
        }

        //Check and Validate
        //Trial
        // dd($gd_acc_code);

        $post['company_code'] = $request->input('comp_code');
        $post['company_name'] = $request->input('comp_name');
        $post['faculty_code'] = strtoupper($request->input('faculty_code'));
        $post['faculty_name'] = strtoupper($request->input('faculty_name'));
        $post['dept_group_code'] = strtoupper($gd_acc_code);
        $post['dept_group_name'] = strtoupper($request->input('dg_name'));
        $post['created_at'] = date('Y-m-d');

        $company_city = DB::table('acc_dept_group')->insert($post);

        return redirect('/dept/group/form')->with('status', 'Department Group created successfully');
    }

    public function deptGroupEdit(Request $request)
    {

        $input = $request->all();
        $id = base64_decode($input['id']);

        $country_edit = DB::table('acc_dept_group')->select('*')->where('id', $id)->first();

        return view("accounts.company.dept_group.edit_dg")->with(['country_edit' => $country_edit]);
    }

    public function deptGroupEditPost(Request $request)
    {
        $post['dept_group_code'] = strtoupper($request->input('dg_code'));
        $post['dept_group_name'] = strtoupper($request->input('dg_name'));
        $recId = $request->input('id');

        DB::table('acc_dept_group')->where('id', $recId)->update($post);

        return redirect('/dept/group/list')->with('status', 'Department Group updated successfully');
    }

    public function deptList()
    {
        $d_list = DB::table('acc_department')->select('*')->get();
        return view('accounts.company.department.d_list')->with(['d_list' => $d_list]);
    }

    public function deptForm()
    {
        $company_code = DB::select("select * from acc_companies");
        $d_list = DB::table('acc_department')->select('*')->orderby('created_at', 'desc')->get();
        return view('accounts.company.department.add_d')->with(['company_code' => $company_code, 'd_list' => $d_list]);
    }

    public function deptPost(Request $request)
    {

        //Trial
        //Check and Validate
        $check_and_validate = DB::table('acc_assign_no_range_dept_acodec')->where('company', $request->comp_code)->where('faculty_functionalarea', $request->faculty_code)->where('status', 'Active')->first();
        $get_last_id = DB::table('acc_department')->where('company_code', $request->comp_code)->where('faculty_code', $request->faculty_code)->latest('id')->first();
        if (isset($get_last_id)) {
            $last_id = $get_last_id->department_code;
            $new_id = $get_last_id->department_code + 1;
        } else {
            $last_id = 0;
        }

        if ($check_and_validate) {
            if ($last_id == 0) {
                $d_acc_code = $check_and_validate->range_from;
            } elseif ($new_id >= $check_and_validate->range_from && $new_id <= $check_and_validate->range_to) {
                $d_acc_code = $new_id;
            } elseif ($check_and_validate->range_from > $last_id) {
                $d_acc_code = $check_and_validate->range_from;
            } elseif ($new_id > $check_and_validate->range_to) {

                return back()->with('errors_show2', 'Range Completed Create New Department Coding Range For Auto Code Creation');
            } else {
                return back()->with('errors_show', 'First Create Department Coding Range For Auto Code Creation');
            }
        } else {
            return back()->with('errors_show', 'First Create Department Coding Range For Auto Code Creation');
        }

        //Check and Validate
        //Trial
        // dd($d_acc_code);


        $post['company_code'] = $request->input('comp_code');
        $post['company_name'] = $request->input('comp_name');

        $post['dept_group_code'] = strtoupper($request->input('dg_code'));
        $post['dept_group_name'] = strtoupper($request->input('dg_name'));

        $post['faculty_code'] = strtoupper($request->input('faculty_code'));
        $post['faculty_name'] = strtoupper($request->input('faculty_name'));

        $post['department_code'] = $d_acc_code;
        $post['department_name'] = strtoupper($request->input('dept_name'));
        $post['old_departments_id1'] = strtoupper($request->input('old_departments_id1'));
        $post['old_departments_id2'] = strtoupper($request->input('old_departments_id2'));
        $post['old_departments_id3'] = strtoupper($request->input('old_departments_id3'));
        $post['old_departments_id4'] = strtoupper($request->input('old_departments_id4'));
        $post['old_departments_id5'] = strtoupper($request->input('old_departments_id5'));
        $post['old_departments_id6'] = strtoupper($request->input('old_departments_id6'));
        $post['old_departments_id7'] = strtoupper($request->input('old_departments_id7'));
        $post['old_departments_id8'] = strtoupper($request->input('old_departments_id8'));
        $post['old_departments_id9'] = strtoupper($request->input('old_departments_id9'));
        $post['created_at'] = date('Y-m-d');

        $company_city = DB::table('acc_department')->insert($post);

        return redirect('/dept/form')->with('status', 'Department created successfully');
    }

    public function deptEdit(Request $request)
    {

        $input = $request->all();
        $id = base64_decode($input['id']);

        $country_edit = DB::table('acc_department')->select('*')->where('id', $id)->first();

        return view("accounts.company.department.edit_d")->with(['country_edit' => $country_edit]);
    }

    public function deptEditPost(Request $request)
    {
        // $post['department_code'] = strtoupper($request->input('dept_code'));
        $post['department_name'] = strtoupper($request->input('dept_name'));
        $post['old_departments_id1'] = strtoupper($request->input('old_departments_id1'));
        $post['old_departments_id2'] = strtoupper($request->input('old_departments_id2'));
        $post['old_departments_id3'] = strtoupper($request->input('old_departments_id3'));
        $post['old_departments_id4'] = strtoupper($request->input('old_departments_id4'));
        $post['old_departments_id5'] = strtoupper($request->input('old_departments_id5'));
        $post['old_departments_id6'] = strtoupper($request->input('old_departments_id6'));
        $post['old_departments_id7'] = strtoupper($request->input('old_departments_id7'));
        $post['old_departments_id8'] = strtoupper($request->input('old_departments_id8'));
        $post['old_departments_id9'] = strtoupper($request->input('old_departments_id9'));
        $recId = $request->input('id');

        DB::table('acc_department')->where('id', $recId)->update($post);

        return redirect('/dept/list')->with('status', 'Department updated successfully');
    }


    public function deptNameCheck(Request $request)
    {

        $input = $request->all();
        //dd($input);
        $dept_name = strtoupper($input['dept_name']);
        $comp_code = strtoupper($input['comp_code']);
        $department_check_code = DB::select("select * from acc_department where company_code='" . $comp_code . "' and department_name like '%" . $dept_name . "%'");
        if ($department_check_code) {
            //dd($input['currencyId']);

            $code = 200;
            $output = [
                'response' =>
                [
                    'code' => $code,
                    'messages' => 'Duplicate data',
                    'data' => $department_check_code[0],
                ],
            ];

            //return response()->json($output);
        } else {
            $code = 201;
            $output = [
                'response' =>
                [
                    'code' => $code,
                    'messages' => "Data not found",
                ],
            ];
        }

        return response()->json($output, $code);
    }




    public function programList()
    {
        $program_list = DB::table('acc_program')->select('*')->get();

        return view('accounts.company.program.program_list')->with(['program_list' => $program_list]);
    }

    public function programForm()
    {
        $company_code = DB::select("select * from acc_companies");

        return view('accounts.company.program.add_program')->with(['company_code' => $company_code]);
    }

    public function programPost(Request $request)
    {
        $post['company_code'] = $request->input('comp_code');
        $post['company_name'] = $request->input('comp_name');
        $post['project_code'] = strtoupper($request->input('ou_code'));
        $post['project_name'] = strtoupper($request->input('ou_name'));
        $post['faculty_code'] = strtoupper($request->input('faculty_code'));
        $post['faculty_name'] = strtoupper($request->input('faculty_name'));
        $post['institute_code'] = strtoupper($request->input('i_code'));
        $post['institute_name'] = strtoupper($request->input('i_name'));
        $post['dept_group_code'] = strtoupper($request->input('dg_code'));
        $post['dept_group_name'] = strtoupper($request->input('dg_name'));
        $post['department_code'] = strtoupper($request->input('dept_code'));
        $post['department_name'] = strtoupper($request->input('dept_name'));
        $post['program_code'] = strtoupper($request->input('program_code'));
        $post['program_name'] = strtoupper($request->input('program_name'));

        $company_city = DB::table('acc_program')->insert($post);

        return redirect('/program/list')->with('status', 'Program created successfully');
    }

    public function programEdit(Request $request)
    {

        $input = $request->all();
        $id = base64_decode($input['id']);

        $country_edit = DB::table('acc_program')->select('*')->where('id', $id)->first();

        return view("accounts.company.program.edit_program")->with(['country_edit' => $country_edit]);
    }

    public function programEditPost(Request $request)
    {
        $post['program_code'] = strtoupper($request->input('program_code'));
        $post['program_name'] = strtoupper($request->input('program_name'));
        $recId = $request->input('id');

        DB::table('acc_program')->where('id', $recId)->update($post);

        return redirect('/program/list')->with('status', 'Program updated successfully');
    }

    public function vtList()
    {
        $program_list = DB::table('acc_voucher_type')->select('*')->get();

        return view('accounts.company.voucher_type.vt_list')->with(['program_list' => $program_list]);
    }

    public function vtForm()
    {
        $company_code = DB::select("select * from acc_companies");
        $voucher_list = DB::table('acc_voucher_type')->select('*')->get();

        return view('accounts.company.voucher_type.add_vt')->with(['company_code' => $company_code, 'voucher_list' => $voucher_list]);
    }

    public function vtPost(Request $request)
    {
        $post['company_code'] = $request->input('comp_code');
        $post['company_name'] = $request->input('comp_name');
        $post['vt_code'] = strtoupper($request->input('vt_code'));
        $post['vt_name'] = strtoupper($request->input('vt_name'));

        $company_city = DB::table('acc_voucher_type')->insert($post);

        return redirect('/vt/list')->with('status', 'Voucher Type created successfully');
    }

    public function get_companyName(Request $request)
    {
        $input = $request->all();
        $company = DB::select("select * from acc_companies where company_code='" . $input['companyAccId'] . "'");
        $company_name = $company[0]->company_name;
        return response()->json([
            'company_name' => $company_name,
        ]);
    }

    public function vtEdit(Request $request)
    {

        $input = $request->all();
        $id = base64_decode($input['id']);

        $country_edit = DB::table('acc_voucher_type')->select('*')->where('id', $id)->first();

        return view("accounts.company.voucher_type.edit_vt")->with(['country_edit' => $country_edit]);
    }

    public function vtEditPost(Request $request)
    {
        $post['vt_code'] = strtoupper($request->input('vt_code'));
        $post['vt_name'] = strtoupper($request->input('vt_name'));
        $recId = $request->input('id');

        DB::table('acc_voucher_type')->where('id', $recId)->update($post);

        return redirect('/vt/list')->with('status', 'Voucher Type updated successfully');
    }


    public function instituteList()
    {
        $institute = DB::table('acc_institute')->select('*')->get();

        return view("accounts.company.institute.institute_list")->with(['institute' => $institute]);
    }


    public function createInstitute()
    {
        $company_code = DB::select("select * from acc_companies");

        return view("accounts.company.institute.institute_create")->with(['company_code' => $company_code]);
    }


    public function createInstitutePost(Request $request)
    {

        $post['company_code'] = $request->input('company_code');
        $post['company_name'] = $request->input('company_name');
        $post['project_code'] = $request->input('project_code');
        $post['project_name'] = $request->input('project_name');
        $post['faculty_name'] = $request->input('faculty_name');
        $post['faculty_code'] = $request->input('faculty_code');
        $post['institute_code'] = strtoupper($request->input('institute_code'));
        $post['institute_name'] = strtoupper($request->input('institute_name'));

        DB::table('acc_institute')->insert($post);

        return redirect('/list/institutes');
    }

    public function ListFaculty()
    {
        $faculties = DB::table('acc_faculties')->select('*')->get();

        return view("accounts.company.faculty.faculties_list")->with(['faculties' => $faculties]);
    }

    public function createFaculty()
    {
        $company_code = DB::select("select * from acc_companies");
        $old_faculty = DB::select("select * from faculties where enable_flag='Y'");
        //dd($company_code);
        return view("accounts.company.faculty.faculties_create")->with(['company_code' => $company_code, 'old_faculty' => $old_faculty]);
    }

    public function createFacultyPost(Request $request)
    {

        $post['company_code'] = strtoupper($request->input('company_code'));
        $post['company_name'] = strtoupper($request->input('company_name'));
        $post['faculty_name'] = strtoupper($request->input('faculty_name'));
        $post['faculty_code'] = strtoupper($request->input('faculty_code'));
        $post['old_faculty_id1'] = strtoupper($request->input('old_faculty_id1'));
        $post['old_faculty_id2'] = strtoupper($request->input('old_faculty_id2'));
        $post['old_faculty_id3'] = strtoupper($request->input('old_faculty_id3'));
        $post['old_faculty_id4'] = strtoupper($request->input('old_faculty_id4'));
        $post['old_faculty_id5'] = strtoupper($request->input('old_faculty_id5'));
        $post['old_faculty_id6'] = strtoupper($request->input('old_faculty_id6'));

        DB::table('acc_faculties')->insert($post);

        return redirect('/list/faculty');
    }



    //    public function editFaculty(Request $request){
    //
    //        $input=$request->all();
    //        $id=base64_decode($input['id']);
    //
    //        $company_code=DB::select("select * from acc_companies");
    //
    //
    //        $edit_data = DB::table('acc_institute')->select('*')->where('id',$id)->first();
    //
    //        return view("accounts.company.institute.institute_edit")->with(['edit_data'=>$edit_data,'company_code'=>$company_code]);
    //    }


    public function editInstitute(Request $request)
    {
        $input = $request->all();
        $id = base64_decode($input['id']);

        $company_code = DB::select("select * from acc_companies");

        $edit_data = DB::table('acc_institute')->select('*')->where('id', $id)->first();

        return view("accounts.company.institute.institute_edit")->with(['edit_data' => $edit_data, 'company_code' => $company_code]);
    }
    public function editInstitutePost(Request $request)
    {

        $recId = base64_decode($request->input('id'));

        $post['company_code'] = $request->input('company_code');
        $post['company_name'] = $request->input('company_name');
        $post['project_code'] = $request->input('project_code');
        $post['project_name'] = $request->input('project_name');
        $post['faculty_name'] = $request->input('faculty_name');
        $post['faculty_code'] = $request->input('faculty_code');
        $post['institute_code'] = strtoupper($request->input('institute_code'));
        $post['institute_name'] = strtoupper($request->input('institute_name'));

        DB::table('acc_institute')->where('id', $recId)->update($post);

        return redirect('/list/institutes');
    }



    public function editFaculty(Request $request)
    {
        $input = $request->all();
        $id = base64_decode($input['id']);

        $company_code = DB::select("select * from acc_companies");
        $old_faculty = DB::select("select * from faculties where enable_flag='Y'");
        $edit_data = DB::table('acc_faculties')->select('*')->where('id', $id)->first();

        return view("accounts.company.faculty.faculties_edit")->with(['edit_data' => $edit_data, 'company_code' => $company_code, 'old_faculty' => $old_faculty]);
    }


    public function editFacultyPost(Request $request)
    {

        $recId = base64_decode($request->input('id'));

        $post['company_code'] = strtoupper($request->input('company_code'));
        $post['company_name'] = strtoupper($request->input('company_name'));
        $post['faculty_name'] = strtoupper($request->input('faculty_name'));
        $post['faculty_code'] = strtoupper($request->input('faculty_code'));
        $post['old_faculty_id1'] = $request->input('old_faculty_id1');
        $post['old_faculty_id2'] = $request->input('old_faculty_id2');
        $post['old_faculty_id3'] = $request->input('old_faculty_id3');
        $post['old_faculty_id4'] = $request->input('old_faculty_id4');
        $post['old_faculty_id5'] = $request->input('old_faculty_id5');
        $post['old_faculty_id6'] = $request->input('old_faculty_id6');

        DB::table('acc_faculties')->where('id', $recId)->update($post);

        return redirect('/list/faculty');
    }

    public function facultyCheckCode(Request $request)
    {


        $input = $request->all();
        //dd($input);
        $faculty_code = strtoupper($input['facultyId']);
        $comp_code = strtoupper($input['comp_code']);
        $faculty_check_code = DB::select("select * from acc_faculties where company_code='" . $comp_code . "' and faculty_code like '%" . $faculty_code . "%'");
        if ($faculty_check_code) {
            //dd($input['currencyId']);

            $code = 200;
            $output = [
                'response' =>
                [
                    'code' => $code,
                    'messages' => 'Duplicate data',
                    'data' => $faculty_check_code[0],
                ],
            ];

            //return response()->json($output);
        } else {
            $code = 201;
            $output = [
                'response' =>
                [
                    'code' => $code,
                    'messages' => "Data not found",
                ],
            ];
        }

        return response()->json($output, $code);
    }

    public function facultyCheckName(Request $request)
    {


        $input = $request->all();
        //dd($input);
        $faculty_name = strtoupper($input['facultyName']);
        $comp_code = strtoupper($input['comp_code']);
        $faculty_check_name = DB::select("select * from acc_faculties where company_code='" . $comp_code . "' and faculty_name like '%" . $faculty_name . "%'");
        if ($faculty_check_name) {
            //dd($input['currencyId']);

            $code = 200;
            $output = [
                'response' =>
                [
                    'code' => $code,
                    'messages' => 'Duplicate data',
                    'data' => $faculty_check_name[0],
                ],
            ];

            //return response()->json($output);
        } else {
            $code = 201;
            $output = [
                'response' =>
                [
                    'code' => $code,
                    'messages' => "Data not found",
                ],
            ];
        }

        return response()->json($output, $code);
    }


    //////////////      Assign Number Range to Voucher Type For Auto Creation Voucher ID      \\\\\\\\\\\\\\\\


    public function vt_assignnumberrangeList()
    {
        $data_list = DB::table('acc_assign_no_range_vt_auto_voucherid')
            ->join('acc_financial_year', 'acc_assign_no_range_vt_auto_voucherid.financial_year_code', '=', 'acc_financial_year.financial_year_code')
            ->join('acc_voucher_type', 'acc_assign_no_range_vt_auto_voucherid.voucher_code', '=', 'acc_voucher_type.vt_code')
            ->select('acc_assign_no_range_vt_auto_voucherid.*', 'acc_financial_year.financial_year as financial_year', 'acc_voucher_type.vt_name as vt_name')
            // ->where('acc_assign_no_range_vt_auto_voucherid.status', 'Active')
            ->orderBy('acc_assign_no_range_vt_auto_voucherid.id', 'DESC')
            ->get();

        return view('accounts.company.assign_number_range_voucher_type_auto_create_voucher_id.list', compact('data_list'));
    }

    public function vt_assignnumberrangeCreate()
    {
        $data_list = DB::table('acc_assign_no_range_vt_auto_voucherid')
            ->join('acc_financial_year', 'acc_assign_no_range_vt_auto_voucherid.financial_year_code', '=', 'acc_financial_year.financial_year_code')
            ->join('acc_voucher_type', 'acc_assign_no_range_vt_auto_voucherid.voucher_code', '=', 'acc_voucher_type.vt_code')
            ->select('acc_assign_no_range_vt_auto_voucherid.*', 'acc_financial_year.financial_year as financial_year', 'acc_voucher_type.vt_name as vt_name')
            // ->where('acc_assign_no_range_vt_auto_voucherid.status', 'Active')
            ->orderBy('acc_assign_no_range_vt_auto_voucherid.id', 'DESC')
            ->get();

        return view('accounts.company.assign_number_range_voucher_type_auto_create_voucher_id.create', compact('data_list'));
    }

    public function vt_assignnumberrangeStore(Request $request)
    {
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'company_code' => 'required',
                'financial_year_code' => 'required',
                'range_from' => 'required',
                'range_to' => 'required',
                'voucher_code' => 'required',
            ],
            [
                'company_code.required' => 'This Field is Required',
                'financial_year_code.required' => 'This Field is Required',
                'range_from.required' => 'This Field is Required',
                'range_to.required' => 'This Field is Required',
                'voucher_code.required' => 'This Field is Required',
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $userprofile = $request->session()->get('userinfo');
        $data = $request->all();
        //    if (!isset($data['status'])) {
        //     $status="Not Active";
        //     }else {
        //     $status="Active";
        //     }

        $save_data = AssignNoRangeVtAutoVoucherId::create(
            [
                'company_code' => strtoupper($data['company_code']),
                'financial_year_code' => strtoupper($data['financial_year_code']),
                'voucher_code' => strtoupper($data['voucher_code']),
                'range_from' => $data['range_from'],
                'range_to' => $data['range_to'],
                'created_by' => $userprofile->emp_id
            ]
        );

        return redirect('/acc/vt/assignnumberrange/create')->with('status', 'Record Added Successfully');
    }

    public function getcompanytitlebyid_forvt_assignnumberrange(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $financial_year_code = strtoupper($input['financial_year_code']);
        $range_from = $input['range_from'];
        $range_to = $input['range_to'];
        $voucher_code = $input['voucher_code'];
        $get_company_title = DB::select("select * from acc_companies where company_code='" . $company_code . "'");
        if ($get_company_title) {
            $company_title = $get_company_title[0]->company_name;
        } else {
            $company_title = "";
        }

        $financial_year_list = DB::table('acc_financial_year')->where('company_code', $company_code)->where('status', 'Active')->orderby('id', 'desc')->get();

        $financial_year_dropdown = '';
        $financial_year_dropdown .= '<option value="">Select Financial Year</option>';
        foreach ($financial_year_list as $row) {
            $financial_year_dropdown .= '<option value="' . $row->financial_year_code . '">' . $row->financial_year_code . ' - (' . $row->financial_year . ')</option>';
        }

        $voucher_type_list = DB::table('acc_voucher_type')->where('company_code', $company_code)->get();

        $voucher_type_dropdown = '';
        $voucher_type_dropdown .= '<option value="">Select Voucher Type</option>';
        foreach ($voucher_type_list as $row) {
            $voucher_type_dropdown .= '<option value="' . $row->vt_code . '">' . $row->vt_code . ' - (' . $row->vt_name . ')</option>';
        }
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_assign_no_range_vt_auto_voucherid where company_code='" . $company_code . "' and financial_year_code='" . $financial_year_code . "' and range_from='" . $range_from . "' and range_to='" . $range_to . "' and voucher_code='" . $voucher_code . "'");
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'company_title' => $company_title,
                'financial_year_dropdown' => $financial_year_dropdown,
                'voucher_type_dropdown' => $voucher_type_dropdown,
                'duplicate_error' => $duplicate_error,
            ],
        ];


        return response()->json($output);
    }


    public function getvouchertypetitlebyid_forvt_assignnumberrange(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $financial_year_code = strtoupper($input['financial_year_code']);
        $range_from = $input['range_from'];
        $range_to = $input['range_to'];
        $voucher_code = $input['voucher_code'];

        $get_voucher_title = DB::select("select * from acc_voucher_type where vt_code='" . $voucher_code . "'");
        if ($get_voucher_title) {
            $voucher_title = $get_voucher_title[0]->vt_name;
        } else {
            $voucher_title = "";
        }

        //  check duplicate
        $check_duplicate = DB::select("select * from acc_assign_no_range_vt_auto_voucherid where company_code='" . $company_code . "' and financial_year_code='" . $financial_year_code . "' and range_from='" . $range_from . "' and range_to='" . $range_to . "' and voucher_code='" . $voucher_code . "'");
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'voucher_title' => $voucher_title,
                'duplicate_error' => $duplicate_error,
            ],
        ];


        return response()->json($output);
    }

    public function getfinancialyeartitlebyid_forvt_assignnumberrange(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $financial_year_code = strtoupper($input['financial_year_code']);
        $range_from = $input['range_from'];
        $range_to = $input['range_to'];
        $voucher_code = $input['voucher_code'];
        $get_financial_year_title = DB::select("select * from acc_financial_year where financial_year_code='" . $financial_year_code . "'");
        if ($get_financial_year_title) {
            $financial_year_title = $get_financial_year_title[0]->financial_year;
        } else {
            $financial_year_title = "";
        }

        //  check duplicate
        $check_duplicate = DB::select("select * from acc_assign_no_range_vt_auto_voucherid where company_code='" . $company_code . "' and financial_year_code='" . $financial_year_code . "' and range_from='" . $range_from . "' and range_to='" . $range_to . "' and voucher_code='" . $voucher_code . "'");
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'financial_year_title' => $financial_year_title,
                'duplicate_error' => $duplicate_error,
            ],
        ];


        return response()->json($output);
    }

    public function checkduplicatedata_forvt_assignnumberrange(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $financial_year_code = strtoupper($input['financial_year_code']);
        $range_from = $input['range_from'];
        $range_to = $input['range_to'];
        $voucher_code = $input['voucher_code'];
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_assign_no_range_vt_auto_voucherid where company_code='" . $company_code . "' and financial_year_code='" . $financial_year_code . "' and range_from='" . $range_from . "' and range_to='" . $range_to . "' and voucher_code='" . $voucher_code . "'");
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'duplicate_error' => $duplicate_error,
            ],
        ];
        return response()->json($output);
    }


    public function vt_assignnumberrangeEdit(Request $request)
    {

        $input = $request->all();
        $id = base64_decode($input['id']);

        $data = DB::table('acc_assign_no_range_vt_auto_voucherid')->select('*')->where('id', $id)->first();

        return view("accounts.company.assign_number_range_voucher_type_auto_create_voucher_id.edit")->with(['data' => $data]);
    }

    public function vt_assignnumberrangeUpdate(Request $request)
    {
        // dd($request);
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'company_code' => 'required',
                'financial_year_code' => 'required',
                'range_from' => 'required',
                'range_to' => 'required',
                'voucher_code' => 'required',
            ],
            [
                'company_code.required' => 'This Field is Required',
                'financial_year_code.required' => 'This Field is Required',
                'range_from.required' => 'This Field is Required',
                'range_to.required' => 'This Field is Required',
                'voucher_code.required' => 'This Field is Required',
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $input = $request->all();
        $id = base64_decode($input['id']);
        $userprofile = $request->session()->get('userinfo');

        $edit_data = AssignNoRangeVtAutoVoucherId::find($id);
        $edit_data->company_code = strtoupper($input['company_code']);
        $edit_data->financial_year_code = strtoupper($input['financial_year_code']);
        $edit_data->updated_by = $userprofile->emp_id;
        $edit_data->range_from = $input['range_from'];
        $edit_data->range_to = $input['range_to'];
        $edit_data->voucher_code = $input['voucher_code'];
        if (!isset($input['status'])) {
            $edit_data->status = "Not Active";
        } else {
            $edit_data->status = "Active";
        }
        $edit_data->save();

        return redirect('/acc/vt/assignnumberrange/list')->with('status', 'Record Updated Successfully');
    }

    ///////////////   CREATE AUTHORIZATION FOR VOUCHER SIGNING   \\\\\\\\\\\\\\\\\\\\

    public function authorizationforvouchersigningCreate()
    {
        $data_acc = DB::table('acc_authorization_vt_signing')->where('status', 'Active')->orderby('id', 'DESC')->get();
        return view('accounts.company.create_authorization_for_voucher_signing.create', compact('data_acc'));
    }

    public function authorizationforvouchersigningList()
    {
        $data_acc = DB::table('acc_authorization_vt_signing')->where('status', 'Active')->orderby('id', 'DESC')->get();
        return view('accounts.company.create_authorization_for_voucher_signing.list', compact('data_acc'));
    }


    public function authorizationforvouchersigningStore(Request $request)
    {
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'assign_company' => 'required',
                'authorization_code' => 'required',
                'authorization' => 'required'
            ],
            [
                'assign_company.required' => 'This Field is Required',
                'authorization_code.required' => 'This Field is Required',
                'authorization.required' => 'This Field is Required'
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $userprofile = $request->session()->get('userinfo');

        $data = $request->all();

        $save_data = CreateAuthorizationForVoucherSigning::create(
            [
                'assign_company' => strtoupper($data['assign_company']),
                'authorization_code' => strtoupper($data['authorization_code']),
                'authorization' => strtoupper($data['authorization']),
                'created_by' => $userprofile->emp_id,
            ]
        );

        return redirect('/acc/authorizationforvouchersigning/create')->with('success', 'Record Added Successfully');
    }


    public function authorizationforvouchersigningEdit(Request $request)
    {

        $input = $request->all();
        $id = base64_decode($input['id']);

        $data = DB::table('acc_authorization_vt_signing')->select('*')->where('id', $id)->first();

        return view("accounts.company.create_authorization_for_voucher_signing.edit")->with(['data' => $data]);
    }


    public function authorizationforvouchersigningUpdate(Request $request)
    {
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'assign_company' => 'required',
                // 'authorization_code' => 'required',
                'authorization' => 'required'
            ],
            [
                'assign_company.required' => 'This Field is Required',
                // 'authorization_code.required'=>'This Field is Required',
                'authorization.required' => 'This Field is Required'
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $input = $request->all();
        $id = base64_decode($input['id']);
        $userprofile = $request->session()->get('userinfo');

        $edit_data = CreateAuthorizationForVoucherSigning::find($id);
        $edit_data->assign_company = strtoupper($input['assign_company']);
        // $edit_data->authorization_code=strtoupper($input['authorization_code']);
        $edit_data->authorization = strtoupper($input['authorization']);
        $edit_data->updated_by = $userprofile->emp_id;
        if (!isset($input['status'])) {
            $edit_data->status = "Not Active";
        } else {
            $edit_data->status = "Active";
        }
        $edit_data->save();

        return redirect('/acc/authorizationforvouchersigning/list')->with('success', 'Record Updated Successfully');
    }


    public function get_companytitlebyid_forauthorizationforvouchersigning(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $authorization_code = strtoupper($input['authorization_code']);
        $authorization = strtoupper($input['authorization']);
        $get_company_title = DB::select("select * from acc_companies where company_code='" . $company_code . "'");
        if ($get_company_title) {
            $company_title = $get_company_title[0]->company_name;
        } else {
            $company_title = "";
        }

        //  check duplicate
        $check_duplicate = DB::select("select * from acc_authorization_vt_signing where assign_company='" . $company_code . "' and authorization_code='" . $authorization_code . "' and authorization='" . $authorization . "'");
        $check_duplicate_1 = DB::select("select * from acc_authorization_vt_signing where authorization_code='" . $authorization_code . "'");
        $check_duplicate_2 = DB::select("select * from acc_authorization_vt_signing where authorization='" . $authorization . "'");
        if ($check_duplicate || $check_duplicate_1 || $check_duplicate_2) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'company_title' => $company_title,
                'duplicate_error' => $duplicate_error
            ],
        ];


        return response()->json($output);
    }

    public function checkduplicate_forauthorizationforvouchersigning(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $authorization_code = strtoupper($input['authorization_code']);
        $authorization = strtoupper($input['authorization']);
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_authorization_vt_signing where assign_company='" . $company_code . "' and authorization_code='" . $authorization_code . "' and authorization='" . $authorization . "'");
        $check_duplicate_1 = DB::select("select * from acc_authorization_vt_signing where authorization_code='" . $authorization_code . "'");
        $check_duplicate_2 = DB::select("select * from acc_authorization_vt_signing where authorization='" . $authorization . "'");
        if ($check_duplicate || $check_duplicate_1 || $check_duplicate_2) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'duplicate_error' => $duplicate_error,
            ],
        ];
        return response()->json($output);
    }


    ///////////////   CREATE Document Processing and Signing Procedure   \\\\\\\\\\\\\\\\\\\\

    public function documentprocessingandsigningprocedureCreate()
    {
        $data_acc = DB::table('acc_signing_criteria')
            ->select('acc_signing_criteria.*', 'acc_authorization_vt_signing.authorization as authorization')
            ->join('acc_authorization_vt_signing', 'acc_signing_criteria.authorization_code', '=', 'acc_authorization_vt_signing.authorization_code')
            ->where('acc_signing_criteria.status', 'Active')
            ->orderby('acc_signing_criteria.id', 'DESC')
            ->get();

        return view('accounts.company.create_document_processing_and_signing_procedure.create', compact('data_acc'));
    }

    public function documentprocessingandsigningprocedureList()
    {
        $data_acc = DB::table('acc_signing_criteria')
            ->select('acc_signing_criteria.*', 'acc_authorization_vt_signing.authorization as authorization')
            ->join('acc_authorization_vt_signing', 'acc_signing_criteria.authorization_code', '=', 'acc_authorization_vt_signing.authorization_code')
            ->where('acc_signing_criteria.status', 'Active')
            ->orderby('acc_signing_criteria.id', 'DESC')
            ->get();
        return view('accounts.company.create_document_processing_and_signing_procedure.list', compact('data_acc'));
    }


    public function documentprocessingandsigningprocedureStore(Request $request)
    {
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'assign_company' => 'required',
                'authorization_code' => 'required',
                'signing_criteria_code' => 'required',
                'signing_criteria' => 'required'
            ],
            [
                'assign_company.required' => 'This Field is Required',
                'authorization_code.required' => 'This Field is Required',
                'signing_criteria_code.required' => 'This Field is Required',
                'signing_criteria.required' => 'This Field is Required'
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $userprofile = $request->session()->get('userinfo');

        $data = $request->all();

        $save_data = CreateDocumentProcessingandSigningProcedure::create(
            [
                'assign_company' => strtoupper($data['assign_company']),
                'authorization_code' => strtoupper($data['authorization_code']),
                'signing_criteria_code' => strtoupper($data['signing_criteria_code']),
                'signing_criteria' => strtoupper($data['signing_criteria']),
                'created_by' => $userprofile->emp_id,
            ]
        );

        return redirect('/acc/documentprocessingandsigningprocedure/create')->with('success', 'Record Added Successfully');
    }





    public function getcompanytitlebyid_fordocumentprocessingandsigningprocedure(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $authorization_code = strtoupper($input['authorization_code']);
        $signing_criteria_code = strtoupper($input['signing_criteria_code']);
        $signing_criteria = strtoupper($input['signing_criteria']);
        $get_company_title = DB::select("select * from acc_companies where company_code='" . $company_code . "'");
        if ($get_company_title) {
            $company_title = $get_company_title[0]->company_name;
        } else {
            $company_title = "";
        }

        $authorization_list = DB::table('acc_authorization_vt_signing')->where('assign_company', $company_code)->get();

        $authorization_dropdown = '';
        $authorization_dropdown .= '<option value="">Select Authorization</option>';
        foreach ($authorization_list as $row) {
            $authorization_dropdown .= '<option value="' . $row->authorization_code . '">' . $row->authorization_code . ' - (' . $row->authorization . ')</option>';
        }

        //  check duplicate
        $check_duplicate = DB::select("select * from acc_signing_criteria where assign_company='" . $company_code . "' and authorization_code='" . $authorization_code . "' and signing_criteria_code='" . $signing_criteria_code . "' and signing_criteria='" . $signing_criteria . "'");

        $check_duplicate_1 = DB::select("select * from acc_signing_criteria where signing_criteria_code='" . $signing_criteria_code . "'");
        $check_duplicate_2 = DB::select("select * from acc_signing_criteria where signing_criteria='" . $signing_criteria . "'");
        if ($check_duplicate || $check_duplicate_1 || $check_duplicate_2) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'company_title' => $company_title,
                'authorization_dropdown' => $authorization_dropdown,
                'duplicate_error' => $duplicate_error
            ],
        ];


        return response()->json($output);
    }


    public function authorizationtitlebyid_fordocumentprocessingandsigningprocedure(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $authorization_code = strtoupper($input['authorization_code']);
        $signing_criteria_code = strtoupper($input['signing_criteria_code']);
        $signing_criteria = strtoupper($input['signing_criteria']);

        $get_authorization_title = DB::select("select * from acc_authorization_vt_signing where authorization_code='" . $authorization_code . "'");
        if ($get_authorization_title) {
            $authorization_title = $get_authorization_title[0]->authorization;
        } else {
            $authorization_title = "";
        }

        //  check duplicate
        $check_duplicate = DB::select("select * from acc_signing_criteria where assign_company='" . $company_code . "' and authorization_code='" . $authorization_code . "' and signing_criteria_code='" . $signing_criteria_code . "' and signing_criteria='" . $signing_criteria . "'");
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'authorization_title' => $authorization_title,
                'duplicate_error' => $duplicate_error,
            ],
        ];


        return response()->json($output);
    }

    public function check_documentprocessingandsigningproceduredata(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $authorization_code = strtoupper($input['authorization_code']);
        $signing_criteria_code = strtoupper($input['signing_criteria_code']);
        $signing_criteria = strtoupper($input['signing_criteria']);
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_signing_criteria where assign_company='" . $company_code . "' and authorization_code='" . $authorization_code . "' and signing_criteria_code='" . $signing_criteria_code . "' and signing_criteria='" . $signing_criteria . "'");
        $check_duplicate_1 = DB::select("select * from acc_signing_criteria where signing_criteria_code='" . $signing_criteria_code . "'");
        $check_duplicate_2 = DB::select("select * from acc_signing_criteria where signing_criteria='" . $signing_criteria . "'");
        if ($check_duplicate || $check_duplicate_1 || $check_duplicate_2) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'duplicate_error' => $duplicate_error,
            ],
        ];
        return response()->json($output);
    }





    ///////////////   CREATE VOUCHER   \\\\\\\\\\\\\\\\\\\\

    public function createvoucherCreate()
    {
        $data_acc = DB::table('acc_voucher')
            ->select('acc_voucher.*', 'acc_voucher_type.vt_name as vt_name')
            ->join('acc_voucher_type', 'acc_voucher.vt_code', '=', 'acc_voucher_type.vt_code')
            ->where('acc_voucher.status', 'Active')
            ->orderby('acc_voucher.id', 'DESC')
            ->get();
        return view('accounts.company.create_voucher.create', compact('data_acc'));
    }

    public function createvoucherList()
    {
        $data_acc = DB::table('acc_voucher')
            ->select('acc_voucher.*', 'acc_voucher_type.vt_name as vt_name')
            ->join('acc_voucher_type', 'acc_voucher.vt_code', '=', 'acc_voucher_type.vt_code')
            ->where('acc_voucher.status', 'Active')
            ->orderby('acc_voucher.id', 'DESC')
            ->get();
        return view('accounts.company.create_voucher.list', compact('data_acc'));
    }


    public function createvoucherStore(Request $request)
    {
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'assign_company' => 'required',
                'vt_code' => 'required',
                'voucher_code' => 'required',
                'voucher_name' => 'required',
                'slug' => 'required',
            ],
            [
                'assign_company.required' => 'This Field is Required',
                'vt_code.required' => 'This Field is Required',
                'voucher_code.required' => 'This Field is Required',
                'voucher_name.required' => 'This Field is Required',
                'slug.required' => 'This Field is Required',
            ]
        );
        //  dd($request);
        if (Schema::hasTable($request->slug)) {
            $exist = CreateVoucher::where('slug', $request->slug)->first();
            if (!isset($exist)) {
                $columns = Schema::getColumnListing($request->slug);

                $exclude_columns = ['created_by', 'created_at'];
                $get_columns = array_diff_assoc(array_fill_keys($columns, 1), array_fill_keys($exclude_columns, 1));

                $columnsJson = json_encode($get_columns);

                $userprofile = $request->session()->get('userinfo');

                $exist_ref = CreateVoucher::where('ref_slug', $request->ref_slug)->first();

                if (
                    isset($request->ref_slug) && (!isset($exist_ref))
                ) {
                    // dd($request->ref_slug);
                    $child_table = json_decode($request->ref_slug);
                    // dd($child_table);
                    foreach ($child_table as $item) {
                        //    $abc = Schema::hasTable($item);
                        if (!preg_match('/^' . preg_quote($request->slug, '/') . '_/', $item)) {
                            return back()->withInput()->with('error', $request->slug . ' Does Not Match For ' . $item);
                        }
                        if (isset($item) && Schema::hasTable($item)) {
                            $refSlugColumns = Schema::getColumnListing($item);
                            //   dd($refSlugColumns);


                            if ($refSlugColumns) {

                                $col_columns = array_fill_keys($refSlugColumns, 1);

                                $name = explode($request->slug . '_', $item);
                                $get_columns[strtolower($name[1])] = $col_columns;
                                $columnsJson = json_encode($get_columns);

                                //  dd($columnsJson);
                            }
                        } else {
                            return back()->withInput()->with('error', 'Voucher Not Found! Enter Correct Child Table Name Or Check Table');
                        }
                    }
                } else {
                    return back()->withInput()->with('error', 'Already Created Voucher! Try Another Child Table Name');
                }
                //   dd($columnsJson);


                $save_data = CreateVoucher::create([
                    'assign_company' => strtoupper($request->assign_company),
                    'vt_code' => strtoupper($request->vt_code),
                    'voucher_code' => strtoupper($request->voucher_code),
                    'voucher_name' => strtoupper($request->voucher_name),
                    'slug' => strtoupper($request->slug),
                    'ref_slug' => json_encode($request->ref_slug),
                    'columns' => $columnsJson,
                    'created_by' => $userprofile->emp_id,
                ]);

                // Return the message
                if ($validator->fails()) {
                    return Redirect::back()->withErrors($validator);
                }

                return redirect('/acc/createvoucher/create')->with('success', 'Record Added Successfully');
            } else {
                return back()->withInput()->with('error', 'Already Created Voucher! Try Another Parent Table Name');
            }
        } else {
            return back()->withInput()->with('error', 'Voucher Not Found! Enter Correct Parent Table Name Or Check Table');
        }
    }




    public function getcompanytitlebyid_forcreatevoucher(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $vt_code = strtoupper($input['vt_code']);
        $voucher_code = strtoupper($input['voucher_code']);
        $voucher_name = strtoupper($input['voucher_name']);
        $slug = strtoupper($input['slug']);
        $get_company_title = DB::select("select * from acc_companies where company_code='" . $company_code . "'");
        if ($get_company_title) {
            $company_title = $get_company_title[0]->company_name;
        } else {
            $company_title = "";
        }

        $voucher_type_list = DB::table('acc_voucher_type')->where('company_code', $company_code)->get();

        $voucher_type_dropdown = '';
        $voucher_type_dropdown .= '<option value="">Select Voucher Type</option>';
        foreach ($voucher_type_list as $row) {
            $voucher_type_dropdown .= '<option value="' . $row->vt_code . '">' . $row->vt_code . ' - (' . $row->vt_name . ')</option>';
        }
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_voucher where assign_company='" . $company_code . "' and vt_code='" . $vt_code . "' and voucher_code='" . $voucher_code . "' and voucher_name='" . $voucher_name . "'and slug='" . $slug . "'");

        $check_duplicate_1 = DB::select("select * from acc_voucher where voucher_code='" . $voucher_code . "'");
        $check_duplicate_2 = DB::select("select * from acc_voucher where voucher_name='" . $voucher_name . "'");
        $check_duplicate_3 = DB::select("select * from acc_voucher where slug='" . $slug . "'");
        if ($check_duplicate || $check_duplicate_1 || $check_duplicate_2 || $check_duplicate_3) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'company_title' => $company_title,
                'voucher_type_dropdown' => $voucher_type_dropdown,
                'duplicate_error' => $duplicate_error
            ],
        ];


        return response()->json($output);
    }


    public function vttitlebyid_forcreatevoucher(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $vt_code = strtoupper($input['vt_code']);
        $voucher_code = strtoupper($input['voucher_code']);
        $voucher_name = strtoupper($input['voucher_name']);
        $slug = strtoupper($input['slug']);


        $get_voucher_title = DB::select("select * from acc_voucher_type where vt_code='" . $vt_code . "'");
        if ($get_voucher_title) {
            $voucher_title = $get_voucher_title[0]->vt_name;
        } else {
            $voucher_title = "";
        }

        //  check duplicate
        $check_duplicate = DB::select("select * from acc_voucher where assign_company='" . $company_code . "' and vt_code='" . $vt_code . "' and voucher_code='" . $voucher_code . "' and voucher_name='" . $voucher_name . "'and slug='" . $slug . "'");

        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'voucher_title' => $voucher_title,
                'duplicate_error' => $duplicate_error,
            ],
        ];


        return response()->json($output);
    }


    public function check_createvoucherdata(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $vt_code = strtoupper($input['vt_code']);
        $voucher_code = strtoupper($input['voucher_code']);
        $voucher_name = strtoupper($input['voucher_name']);
        $slug = strtoupper($input['slug']);

        //  check duplicate
        $check_duplicate = DB::select("select * from acc_voucher where assign_company='" . $company_code . "' and vt_code='" . $vt_code . "' and voucher_code='" . $voucher_code . "' and voucher_name='" . $voucher_name . "' and slug='" . $slug . "'");


        $check_duplicate_1 = DB::select("select * from acc_voucher where voucher_code='" . $voucher_code . "'");
        $check_duplicate_2 = DB::select("select * from acc_voucher where voucher_name='" . $voucher_name . "'");
        $check_duplicate_3 = DB::select("select * from acc_voucher where slug='" . $slug . "'");
        if ($check_duplicate || $check_duplicate_1 || $check_duplicate_2 || $check_duplicate_3) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'duplicate_error' => $duplicate_error,
            ],
        ];
        return response()->json($output);
    }






    ///////////////   Assign Signing Criteria To Voucher/Document   \\\\\\\\\\\\\\\\\\\\

    public function assignsigningcriteriatovoucherCreate()
    {
        $data_acc = DB::table('acc_assign_signing_criteria_to_voucher')
            ->select('acc_assign_signing_criteria_to_voucher.*', 'acc_voucher.voucher_name as voucher_name', 'acc_signing_criteria.signing_criteria as signing_criteria')
            ->join('acc_voucher', 'acc_assign_signing_criteria_to_voucher.voucher_code', '=', 'acc_voucher.voucher_code')
            ->join('acc_signing_criteria', 'acc_assign_signing_criteria_to_voucher.signing_criteria_code', '=', 'acc_signing_criteria.signing_criteria_code')
            ->where('acc_assign_signing_criteria_to_voucher.status', 'Active')
            ->orderby('acc_assign_signing_criteria_to_voucher.id', 'DESC')
            ->get();
        return view('accounts.company.assign_signing_criteria_to_voucher.create', compact('data_acc'));
    }

    public function assignsigningcriteriatovoucherList()
    {
        $data_acc = DB::table('acc_assign_signing_criteria_to_voucher')
            ->select('acc_assign_signing_criteria_to_voucher.*', 'acc_voucher.voucher_name as voucher_name', 'acc_signing_criteria.signing_criteria as signing_criteria')
            ->join('acc_voucher', 'acc_assign_signing_criteria_to_voucher.voucher_code', '=', 'acc_voucher.voucher_code')
            ->join('acc_signing_criteria', 'acc_assign_signing_criteria_to_voucher.signing_criteria_code', '=', 'acc_signing_criteria.signing_criteria_code')
            ->where('acc_assign_signing_criteria_to_voucher.status', 'Active')
            ->orderby('acc_assign_signing_criteria_to_voucher.id', 'DESC')
            ->get();
        return view('accounts.company.assign_signing_criteria_to_voucher.list', compact('data_acc'));
    }


    public function assignsigningcriteriatovoucherStore(Request $request)
    {
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'assign_company' => 'required',
                'voucher_code' => 'required',
                'signing_criteria_code' => 'required',
                'signing_step' => 'required'
            ],
            [
                'assign_company.required' => 'This Field is Required',
                'voucher_code.required' => 'This Field is Required',
                'signing_criteria_code.required' => 'This Field is Required',
                'signing_step.required' => 'This Field is Required'
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $userprofile = $request->session()->get('userinfo');

        $data = $request->all();

        $save_data = AssignSigningCriteriaToVoucher::create(
            [
                'assign_company' => strtoupper($data['assign_company']),
                'voucher_code' => strtoupper($data['voucher_code']),
                'signing_criteria_code' => strtoupper($data['signing_criteria_code']),
                'signing_step' => strtoupper($data['signing_step']),
                'created_by' => $userprofile->emp_id,
            ]
        );

        return redirect('/acc/assignsigningcriteriatovoucher/create')->with('success', 'Record Added Successfully');
    }





    public function getcompanytitlebyid_forassignsigningcriteriatovoucher(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $voucher_code = strtoupper($input['voucher_code']);
        $signing_criteria_code = strtoupper($input['signing_criteria_code']);
        $signing_step = strtoupper($input['signing_step']);
        $get_company_title = DB::select("select * from acc_companies where company_code='" . $company_code . "'");
        if ($get_company_title) {
            $company_title = $get_company_title[0]->company_name;
        } else {
            $company_title = "";
        }

        $voucher_list = DB::table('acc_voucher')->where('assign_company', $company_code)->get();

        $voucher_dropdown = '';
        $voucher_dropdown .= '<option value="">Select Voucher</option>';
        foreach ($voucher_list as $row) {
            $voucher_dropdown .= '<option value="' . $row->voucher_code . '">' . $row->voucher_code . ' - (' . $row->voucher_name . ')</option>';
        }

        $signing_criteria_list = DB::table('acc_signing_criteria')->where('assign_company', $company_code)->get();

        $signing_criteria_dropdown = '';
        $signing_criteria_dropdown .= '<option value="">Select Signing Criteria</option>';
        foreach ($signing_criteria_list as $row) {
            $signing_criteria_dropdown .= '<option value="' . $row->signing_criteria_code . '">' . $row->signing_criteria_code . ' - (' . $row->signing_criteria . ')</option>';
        }

        //  check duplicate
        $check_duplicate = DB::select("select * from acc_assign_signing_criteria_to_voucher where assign_company='" . $company_code . "' and voucher_code='" . $voucher_code . "' and signing_criteria_code='" . $signing_criteria_code . "' and signing_step='" . $signing_step . "'");

        $check_duplicate_1 = DB::select("select * from acc_assign_signing_criteria_to_voucher where signing_criteria_code='" . $signing_criteria_code . "'");
        $check_duplicate_2 = DB::select("select * from acc_assign_signing_criteria_to_voucher where signing_step='" . $signing_step . "'");
        if ($check_duplicate || $check_duplicate_1 || $check_duplicate_2) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'company_title' => $company_title,
                'voucher_dropdown' => $voucher_dropdown,
                'signing_criteria_dropdown' => $signing_criteria_dropdown,
                'duplicate_error' => $duplicate_error
            ],
        ];


        return response()->json($output);
    }


    public function vttitlebyid_forassignsigningcriteriatovoucher(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $voucher_code = strtoupper($input['voucher_code']);
        $signing_criteria_code = strtoupper($input['signing_criteria_code']);
        $signing_step = strtoupper($input['signing_step']);

        $get_voucher_title = DB::select("select * from acc_voucher where voucher_code='" . $voucher_code . "'");
        if ($get_voucher_title) {
            $voucher_title = $get_voucher_title[0]->voucher_name;
        } else {
            $voucher_title = "";
        }

        //  check duplicate
        $check_duplicate = DB::select("select * from acc_assign_signing_criteria_to_voucher where assign_company='" . $company_code . "' and voucher_code='" . $voucher_code . "' and signing_criteria_code='" . $signing_criteria_code . "' and signing_step='" . $signing_step . "'");

        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'voucher_title' => $voucher_title,
                'duplicate_error' => $duplicate_error,
            ],
        ];


        return response()->json($output);
    }


    public function signingcriteriatitlebyid_forassignsigningcriteriatovoucher(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $voucher_code = strtoupper($input['voucher_code']);
        $signing_criteria_code = strtoupper($input['signing_criteria_code']);
        $signing_step = strtoupper($input['signing_step']);

        $get_sc_title = DB::select("select * from acc_signing_criteria where signing_criteria_code='" . $signing_criteria_code . "'");
        if ($get_sc_title) {
            $signing_criteria_title = $get_sc_title[0]->signing_criteria;
        } else {
            $signing_criteria_title = "";
        }

        //  check duplicate
        $check_duplicate = DB::select("select * from acc_assign_signing_criteria_to_voucher where assign_company='" . $company_code . "' and voucher_code='" . $voucher_code . "' and signing_criteria_code='" . $signing_criteria_code . "' and signing_step='" . $signing_step . "'");

        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'signing_criteria_title' => $signing_criteria_title,
                'duplicate_error' => $duplicate_error,
            ],
        ];


        return response()->json($output);
    }

    public function check_assignsigningcriteriatovoucherdata(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $voucher_code = strtoupper($input['voucher_code']);
        $signing_criteria_code = strtoupper($input['signing_criteria_code']);
        $signing_step = strtoupper($input['signing_step']);
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_assign_signing_criteria_to_voucher where assign_company='" . $company_code . "' and voucher_code='" . $voucher_code . "' and signing_criteria_code='" . $signing_criteria_code . "' and signing_step='" . $signing_step . "'");
        //    $check_duplicate_1=DB::select("select * from acc_assign_signing_criteria_to_voucher where signing_criteria_code='".$signing_criteria_code."'");
        //    $check_duplicate_2=DB::select("select * from acc_assign_signing_criteria_to_voucher where signing_step='".$signing_step."'");
        if (
            $check_duplicate
            //    || $check_duplicate_1 || $check_duplicate_2
        ) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'duplicate_error' => $duplicate_error,
            ],
        ];
        return response()->json($output);
    }
}
