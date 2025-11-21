@extends('layout.main')
@section('title', 'Employee Appraisal')

@section('main')
    <?php

    use Illuminate\Support\Facades\DB;

    $userinfo = Session::get('userinfo');

    $emp_id = $userinfo->emp_id;
    $emp_name = $userinfo->emp_name;
    $emp_dept = $userinfo->department_name;
    $emp_desg = $userinfo->designation;
    $emp_project = $userinfo->project;
    $faculty = $userinfo->faculty;
    $nature_employment = $userinfo->appointment_nature;
    $qualification = DB::table('employees')
        ->where('emp_id', $emp_id)
        ->value('last_qualification');
    $current_designationName = DB::table('employees as e')
        ->join('emp_designation as d', 'e.designation_id', '=', 'd.designation_id')
        ->where('e.emp_id', $emp_id)
        ->value('d.designation');
    // ->get();
    // dd($qualification);

    //$date = \Carbon\Carbon::parse($emp->initial_joining_date);
    $now = \Carbon\Carbon::now();

    //    $diffDays = $date->diffInDays($now);
    //    $diffMonth = $date->diffInMonths($now);
    //    $diffYear = $date->diffInYears($now);

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    ?>

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">New Submission</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>

                    <li class="breadcrumb-item active">Employee Appraisal</li>

                </ol>
            </div>
        </div>
    </div>

    <div class="row">

        <div class="col-md-12">
            @if (session()->has('status'))
                <div class="alert alert-success">
                    {{ session()->get('status') }}
                </div>
            @endif

            @if (session()->has('errors'))
                <div class="alert alert-danger">
                    {{ session()->get('errors') }}
                </div>
            @endif
            <div class="card wizard-content">
                <div class="card-body" style="background: #f8f9fa;">
                    <form id="empForm" class="validation-wizard wizard-circle"
                        action="{{ route('employee-appraisal-post') }}" method="post" enctype="multipart/form-data">
                        <!-- Step 1 -->
                        @csrf()

                        <input type="hidden" value="{{ $emp_id }}" name="emp_id">
                        <h6>Select Article Type</h6>
                        <section>
                            <div class="container-fluid">
                                <h3
                                    style="text-align: center;margin-top:1rem;font-style: italic;background: rgb(0 0 0 / 20%);color: white;">
                                    Instructions for Filling-up Staff PAR</h3>
                                {{-- ************************************************************************** --}}
                                <br>
                                <!-- <pre style="font-size: 94.5%;font-style: italic;">   1. PAR is the most significant record of assessment of the staff members. At the same time, the quality of PAR is a measure of the competence of the<br>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      Reporting Authority and countersigning authority. It is therefore essential that all reporting and countersigning authorities exercise utmost care.<br>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                   2. The reporting and countersigning authorities should <br>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        a. be as objective as possible
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        b. be clear and direct, not ambiguous or evasive in their remarks and
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        c. avoid vague impression based on inadequate knowledge or isolated incidents<br>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                   3. The staff will fill Part I &amp; II  (Part II will be counter-signed by the Reporting Authority as well).<br>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                   4. The staff may also be required to fill the Disclosure of Conflict of Interests and Statement of Ethics &amp; Work Practices.<br>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                   5. Documents as evidence for targets/achievements/accomplishments.<br>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                   6. The Reporting Authority and Countersigning Authorities will fill Part III.<br>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                   7. Depending upon the JD, deployment, targets of the period under report, employee skills and qualifications, the Reporting Authority is to take a decision regarding
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                   <br>     'Not Applicable' (NA) components/factors of Assessment Sheet of Part III.<br>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                   8. The PAR is to be raised once a year i.e., at the end of the year (Annual Review).<br>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                   9. Each staff member will fill out his/her PAR and submit the completed PAR (Part I &amp; II) to his/her Reporting Authority by 15th of June.<br>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                   10. The Reporting Authority will send all the PARS (duly completed) to the Next Superior of the concerned staff by 31<sup>st</sup> June.<br>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                   11. On receipt of PAR from the Reporting Authority, the Next Superior will overview the PARS in the prescribed manner.<br>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                   12. Assessment in the PAR should be confined to the performance of the staff reported upon during the period covered by the report.<br>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                   13. The Reporting Authority is expected to counsel the staff (employee being reported upon) about the weak areas and suggest ways and means to improve. Adverse remarks should
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                       be recorded and only when the staff fails to improve despite counseling.<br> -->
                                <ol>
                                    <li>
                                        PAR is the most significant record of assessment of the staff members. At the same
                                        time, the quality of PAR is a
                                        measure of the competence of the Reporting Authority and Countersigning Authority.
                                        It is therefore essential
                                        that all reporting and countersigning authorities exercise utmost care.
                                    </li>
                                    <li>
                                        The reporting and countersigning authorities should:
                                        <ol type="a">
                                            <li>Be as objective as possible.</li>
                                            <li>Be clear and direct, not ambiguous or evasive in their remarks.</li>
                                            <li>Avoid vague impressions based on inadequate knowledge or isolated incidents.
                                            </li>
                                        </ol>
                                    </li>
                                    <li>The staff will fill Part I &amp; II along with signature at the end of each part
                                        (Part II will be counter-signed
                                        by the Reporting Authority as well).</li>
                                    <li>The staff may also be required to fill the <strong>Disclosure of Conflict of
                                            Interests</strong> and
                                        <strong>Statement of Ethics &amp; Work Practices (Acknowledgement)</strong> as given
                                        in Appendix ‘D’.
                                    </li>
                                    <li>Attach documents as evidence for targets/achievements/accomplishments.</li>
                                    <li>The Reporting Authority and Countersigning Authorities will fill Part III.</li>
                                    <li>Depending upon the JD, deployment, targets of the period under report, employee
                                        skills, and qualifications, the
                                        Reporting Authority is to take a decision regarding <strong>‘Not Applicable
                                            (NA)’</strong> components/factors of
                                        Assessment Sheet of Part III.</li>
                                    <li>The PAR is to be raised once a year i.e., at the end of the year (Annual Review).
                                    </li>
                                    <li>Each staff member will fill out his/her PAR and submit the completed PAR (Part I
                                        &amp; II) to his/her Reporting
                                        Authority by <strong>15th of January</strong>.</li>
                                    <li>The Reporting Authority will send all the PARs (duly completed) to the Next Superior
                                        of the concerned staff by
                                        <strong>31st January</strong>.
                                    </li>
                                    <li>On receipt of PAR from the Reporting Authority, the Next Superior will countersign
                                        the PARs in the prescribed
                                        manner.</li>
                                    <li>Assessment in the PAR should be confined to the performance of the staff reported
                                        upon during the period covered
                                        by the report.</li>
                                    <li>The PAR should be filled in a neat and tidy manner. Cuttings/Erasers should be
                                        avoided and must be initialed
                                        where made.</li>
                                    <li>The Reporting Authority is expected to counsel the staff (employee being reported
                                        upon) about weak areas and
                                        suggest ways and means to improve. Adverse remarks should be recorded only when the
                                        staff fails to improve
                                        despite counseling.</li>
                                    <li>The Countersigning Authority should underline remarks (in red ink), which in his/her
                                        opinion are adverse and
                                        should be communicated to the staff member reported upon.</li>
                                    <li>If the Countersigning Authority disagrees with the adverse remarks given by the
                                        Reporting Authority, he/she
                                        should strike off these remarks.</li>
                                    <li>If the tenure of the Reporting Authority is less than three months, then he/she is
                                        not competent to write the
                                        PAR of any staff member.</li>
                                    <li>In addition to regular (Annual) PARs, the University/Faculty/Department may ask for
                                        a special PAR to be raised
                                        in respect of some staff members.</li>
                                </ol>
                                {{-- ***************************************************************************** --}}
                            </div>

                        </section>
                        <!-- Step 2 -->
                        <h6>Title</h6>
                        <section>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="table-responsive">
                                        <table class="table" border="1">
                                            <thead>
                                                <tr>
                                                    <th
                                                        style="text-align: center;background: rgb(0 0 0 / 20%);color: black;">
                                                        DISCLOSURE OF CONFLICTS OF INTEREST
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>
                                                        <div class="row">
                                                            <p class="text-justify">
                                                                <span style="font-weight: 700;text:bold;">
                                                                    {{ $userprofile->emp_name }}
                                                                </span>
                                                                bearing Employee ID
                                                                <span style="font-weight: 700;text:bold;">
                                                                    {{ $emp_id }}
                                                                </span>working as
                                                                <span style="font-weight: 700;text:bold;">
                                                                    {{ $current_designationName }}</span>,
                                                                {{ $userprofile->department_name }}</span>
                                                                ,
                                                                <span style="font-weight: 700;text:bold;">
                                                                    {{ $userprofile->faculty }}</span>
                                                                ,Hamdard University have read and fully understood the
                                                                contents of HU Policies and Procedures Manual Dated
                                                                21st-July-2022 regarding the Disclosure of Conflict of
                                                                Interests and wherever necessary to avoid the conflict of
                                                                interests, and do solemnly undertake that I shall not under
                                                                any circumstances to disclose the official information to
                                                                any other department/organization/person/ media without the
                                                                prior and I shall not allow my personal interest to
                                                                influence my official conduct.
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        <ul class="icheck-list">
                                                            <li>
                                                                <input type="radio" class="check" required id="flat-radio-1"
                                                                    name="hereby"
                                                                    value="I hearby declare NIL Conflict of Interest"
                                                                    data-radio="iradio_flat-red">
                                                                <label for="flat-radio-1">I hearby declare NIL Conflict of
                                                                    Interest </label>
                                                            </li>
                                                            <p style="margin-left: 8rem;">OR</p>
                                                            <li>
                                                                <input type="radio" class="check" id="flat-radio-2"
                                                                    name="hereby" data-radio="iradio_flat-red"
                                                                    value="I would like disclose the following facts for Managements information and guidance in this regard">
                                                                <label for="flat-radio-2">I would like disclose the
                                                                    following facts for Management's information and
                                                                    guidance in this regard:</label>
                                                            </li>
                                                        </ul>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        <div class="row">

                                                            <div class="col-md-6" style="font-weight: 700">
                                                                <label>Name :</label>
                                                                {{ $userprofile->emp_name }}
                                                            </div>
                                                            <div class="col-md-6" style="font-weight: 700">
                                                                <label>Designation :</label>&nbsp;
                                                                {{ $current_designationName }}
                                                            </div>
                                                        </div>
                                                        <div class="row">

                                                            <div class="col-md-6" style="font-weight: 700">
                                                                <label>Location :</label>
                                                                {{ $userprofile->current_address }}
                                                            </div>

                                                            <div class="col-md-6" style="font-weight: 700">
                                                                <label>Department :</label>
                                                                {{ $userprofile->department_name }}

                                                            </div>

                                                        </div>


                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            {{-- *********************************************** --}}
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="table-responsive">
                                        <table class="table" border="1">
                                            <thead>
                                                <tr>
                                                    <th
                                                        style=" text-align: center;background: rgb(0 0 0 / 20%);color: black;">
                                                        STATEMENT OF ETHICS & WORK PRACTICES<br>(Acknowledgement)
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>


                                                        <p class="text-justify">I
                                                            <span style="font-weight: 700;text:bold;">
                                                                {{ $userprofile->emp_name }}
                                                            </span>
                                                            Employee ID
                                                            <span style="font-weight: 700;text:bold;">
                                                                {{ $userprofile->emp_id }}
                                                            </span>
                                                            Designation
                                                            <span style="font-weight: 700;text:bold;">
                                                                {{ $current_designationName }}
                                                            </span>
                                                            working in
                                                            <span style="font-weight: 700;text:bold;">
                                                                {{ $userprofile->department_name }}
                                                            </span>
                                                            of Hamadrd Univeristy have read and fully understood the
                                                            contents of HU Policies and Procedures Manual Dated
                                                            <span style="font-weight: 700;text:bold;">
                                                                21st-July-2022
                                                            </span>
                                                            regarding the Statement of Ethics and Work Practice of
                                                            the University and have signed
                                                            hereunder in acceptance and acknowledgement
                                                            of the standards of the conduct formulated by the
                                                            University.
                                                        </p>

                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>






                                                        <div class="row">
                                                            <div class="col-md-6" style="font-weight: 700">
                                                                <label>Name :</label>
                                                                {{ $userprofile->emp_name }}

                                                            </div>
                                                            <div class="col-md-6" style="font-weight: 700">
                                                                <label>Designation :</label>
                                                                {{ $current_designationName }}
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-md-6" style="font-weight: 700">
                                                                <label>CNIC :</label>&nbsp;
                                                                {{ $userprofile->nic }}

                                                            </div>
                                                            <div class="col-md-6" style="font-weight: 700">
                                                                <label>Department :</label>&nbsp;
                                                                {{ $userprofile->department_name }}
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-md-6" style="font-weight: 700">
                                                                <label>Date :</label>
                                                                {{ date('d-m-Y', time()) }}


                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                        </section>
                        <!-- Step 3 -->
                        <!-- <h6>Performance Appraisal Report (PAR4):Staff</h6> -->
                        <h6>Personal Data, Employee Self-Assessment</h6>

                        <section>

                            <h3 style="text-align: center;margin-top:1rem; font-weight: 700;"><b>Hamdard University</b>
                            </h3>
                            <center style="margin-top: 1rem;">Performance Appraisal Report (PAR): Staff</center>
                            <div class="col-md-12 text-center">
                                <span style="font-weight: 700;font-size: 35px;text-align: center;">Annual</span>
                            </div>
                            <!-- <div class="row">
                                                                                                                                                                                                                    <div class="col-md-12 text-center">
                                                                                                                                                                                                                        <span style="font-weight: 700;font-size: 20px;text-align: center;">Reporting Period:
                                                                                                                                                                                                                            From July 1st till June 30</span>
                                                                                                                                                                                                                    </div>
                                                                                                                                                                                                                </div> -->
                            <div class="row justify-content-center">
                                <div class="col-md-6 col-sm-12 form-group text-center">
                                    <!-- <label>Report Period:</label> -->
                                    <p id="periodText" style="margin-top: 0.5rem; font-weight: bold;"></p>

                                    <input type="hidden" name="appraisal_date_from" id="appraisal_date_from">
                                    <input type="hidden" name="appraisal_date_to" id="appraisal_date_to">
                                </div>
                            </div>
                            <div class="row">

                                <div class="col-md-12 col-lg-12 col-sm-12 mt-2">

                                    <p class="text-justify text-center">(The document has significant importance for your
                                        professional as well as personal development in your career as a
                                        Staff member at Hamdard University. It has been designed to measure acheivements and
                                        the improvements you are required to make, both in qualitative ana quantitative
                                        terms. You are advised to fill this document carefully with your valid data and
                                        enable the superiors to review the performance and to provide you with the feedback
                                        for improvements.)</p>

                                </div>
                            </div>
                            <div class="row mt-3">

                                <div class="col-md-12" style="text-align: center; ">
                                    <h4 style="font-weight: 600;"><b>Part I: Personal Data, Employee Self-Assessment<br>(Job
                                            Description and Targets of Reporting Period)</b><br>
                                        (To be filled-in by the staff)</h4>
                                </div>
                            </div>
                            <div class="row" style="margin-top: 1rem;">
                                <div class="col-md-1 col-lg-1 col-sm-1">
                                </div>
                                <div class="col-md-11 col-lg-11 col-sm-12">
                                    <ol>
                                        <li>
                                            <div class="form-group col-md-6"><label>Name:</label> <input
                                                    class="form-control col-md-6" readonly name="emp_name"
                                                    value="{{ $userprofile->emp_name }}" type="text"></div>
                                        </li>
                                        <li>
                                            <div class="form-group col-md-4"><label>Employee ID </label><input
                                                    class="form-control col-md-4" readonly name=""
                                                    value="{{ $userprofile->emp_id }}" type="text"></div>
                                        </li>
                                        <li>
                                            <div class="form-group col-md-6"><label>Post(s) held during the reporting
                                                    period: </label><input class="form-control col-md-4" readonly
                                                    name="desig" value="{{ $current_designationName }}" type="text"></div>
                                        </li>
                                        <!-- <li><div class="form-group col-md-7"><label>Date of Appointment in the present position </label><input class="form-control col-md-4" readonly name="appoint_date" value="{{ \Carbon\Carbon::parse($userprofile->appointment_date)->format('d-m-Y') ?? '' }}" type="date"></div></li> -->
                                        <li>
                                            <div class="form-group col-md-4"><label>Date of Employment</label><input
                                                    class="form-control col-md-4" name="employment_date" readonly
                                                    value="{{ \Carbon\Carbon::parse($userprofile->initial_joining_date)->format('Y-m-d') ?? '' }}"
                                                    type="date"></div>
                                        </li>
                                        {{-- <li><label>Nature of Appoinment: </label> --}}
                                            {{-- --}}
                                            {{-- <div class="form-group"> --}}
                                                {{-- <input type="radio" clas s="check" id="flat-radio-1"
                                                    name="appointment_nature"
                                                    value="{{$userprofile->appointment_nature}} - Permenant (Full Time)"
                                                    data-radio="iradio_flat-red"> --}}
                                                {{-- <label for="flat-radio-1">Permenant (Full
                                                    Time)</label>&nbsp;&nbsp;&nbsp; --}}
                                                {{-- <input type="radio" class="check" id="flat-radio-2"
                                                    name="appointment_nature"
                                                    value="{{$userprofile->appointment_nature}} - contract(Full Time)"
                                                    data-radio="iradio_flat-red"> --}}
                                                {{-- <label for="flat-radio-2">contract(Full Time)</label> --}}
                                                {{-- </div> --}}

                                            {{-- </li> --}}
                                        <li>
                                            <div class="form-group col-md-4"><label>Nature of Employment:</label><input
                                                    class="form-control col-md-4" readonly name="nature_emp" readonly
                                                    value="{{ $nature_employment }}" type="text"></div>
                                        </li>

                                        <li>
                                            <div class="form-group col-md-6"><label>Department/Section:</label><input
                                                    class="form-control col-md-4" readonly name="dept"
                                                    value="{{ $userprofile->department_name }}" type="text"></div>
                                        </li>
                                        <li>
                                            <div class="form-group col-md-6"><label>Faculty:</label><input
                                                    class="form-control col-md-7" readonly name=""
                                                    value="{{ $userprofile->faculty }}" type="text"></div>
                                        </li>
                                        <li>
                                            <div class="form-group col-md-11"><label>Academic Qualification(highest
                                                    qualification)</label><input class="form-control col-md-4" readonly
                                                    name="last_academic_qualification" type="text"
                                                    value="{{ $qualification }}"></div>
                                        </li>
                                        <li>
                                            <div class="form-group col-md-4"><label>Salary Grade</label><input
                                                    class="form-control col-md-4" name="grade" readonly
                                                    value="{{ $userprofile->grade }}" type="text"></div>
                                        </li>
                                        </li>
                                        <li>
                                            <div class="form-group col-md-4"><label>Salary PayScale</label><input
                                                    class="form-control col-md-4" name="payscale" readonly
                                                    value="{{ $userprofile->payscale }}" type="text"></div>
                                        </li>
                                        </li>

                                        <li>
                                            <label>Staff Development Training received during the reporting period:(Give
                                                details of training)</label>
                                            <div class="table-responsive form-group col-md-12" style="margin-top: 1rem;">


                                                <table id="tblSaleInvoice"
                                                    class="table table-striped table-bordered table-sm "
                                                    style="text-align: center;">
                                                    <thead>
                                                        <tr align="center">
                                                            <td style="width: 3px;"><a id="btnAddGrid" title="Add"
                                                                    class="btn btn-xs btn-success"
                                                                    href="javascript:void(0);">Add</a>
                                                            </td>
                                                            <td style="width: 120px;">Course/Training Details</td>
                                                            <td style="width: 300px;">Name of the Institute & its location
                                                            </td>
                                                            <td style="width: 120px;">From Date</td>
                                                            <td style="width: 120px;">Till Date</td>
                                                            <td style="width: 3px;"><a id="btnAddGrid" title="Add"
                                                                    class="btn btn-xs btn-success"
                                                                    href="javascript:void(0);">
                                                                    Add</a></td>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr id="grid_row_1" data-row_id="1">
                                                            <td>
                                                                <!-- <a onclick="removeRow(this);" title="Remove"
                                                                                                                                                                                                style="height:30px" class="btn btn-xs btn-danger"
                                                                                                                                                                                                href="javascript:void(0);">Remove</a> -->
                                                            </td>
                                                            <td>
                                                                <input style="min-width: 100px;" type="text" required
                                                                    class="form-control fpDecimal"
                                                                    name="training[1][courses]" value="" />
                                                            </td>
                                                            <td>
                                                                <input style="min-width: 300px;" type="text" required
                                                                    class="form-control " name="training[1][institute]" />
                                                            </td>
                                                            <td>
                                                                <input style="min-width: 100px;" type="date"
                                                                    class="form-control fpDecimal"
                                                                    name="training[1][from_date]" id="d_date_1" value="" />
                                                            </td>
                                                            <td>
                                                                <input style="min-width: 100px;" type="date"
                                                                    class="form-control fpDecimal"
                                                                    name="training[1][till_date]" id="d_date_2" value="" />
                                                            </td>
                                                            <td>
                                                                <!-- <a onclick="removeRow(this);" title="Remove"
                                                                                                                                                                                                style="height:30px" class="btn btn-xs btn-danger"
                                                                                                                                                                                                href="javascript:void(0);">Remove</a> -->
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>

                                        </li>
                                    </ol>
                                </div>

                            </div>
                            <div class="row">
                                <div class="col-md-1"></div>
                                <div class="col-md-11">
                                    <p style="margin-top: 1rem;"><b>1. Target</b>(Completion actual performance against
                                        targets during the report period)</p>
                                    <div class="table-responsive form-group col-md-12" style="margin-top: 2rem;">


                                        <table id="tblSaleInvoice1" class="table table-striped table-bordered table-sm "
                                            style="text-align: center;">
                                            <thead>
                                                <tr align="center">
                                                    <td style="width: 3px;"><a id="btnAddGrid1" title="Add"
                                                            class="btn btn-xs btn-success"
                                                            href="javascript:void(0);">Add</a></td>

                                                    <td>Targets</td>
                                                    <td>Resource</td>
                                                    <td>Target Completion Date/Completion(%)</td>
                                                    <td>Impact on work center/Department</td>
                                                    <td>Reason for short all(if any)
                                                        (e.g Non availability of resources/ administrative support)</td>


                                                    <td style="width: 3px;"><a id="btnAddGrid1" title="Add"
                                                            class="btn btn-xs btn-success" href="javascript:void(0);">
                                                            Add</a></td>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr id="grid_row_1" data-row_id="1">
                                                    <td>
                                                        <!-- <a onclick="removeRow(this);" title="Remove" style="height:30px"
                                                                                                                                                                            class="btn btn-xs btn-danger"
                                                                                                                                                                            href="javascript:void(0);">Remove</a> -->
                                                    </td>
                                                    <td>
                                                        <input style="min-width: 100px;" type="text" required
                                                            class="form-control fpDecimal" name="targets[1][target]"
                                                            id="targets_1" value="" />
                                                    </td>
                                                    <td>
                                                        <input style="min-width: 300px;" required type="text"
                                                            class="form-control " name="targets[1][resources]"
                                                            id="resources_1" pattern="[a-zA-Z'-'\s]*" />
                                                    </td>

                                                    <td>
                                                        <input style="min-width: 100px;" type="date"
                                                            class="form-control fpDecimal" name="targets[1][completion]"
                                                            id="target_date_1" value="" />
                                                    </td>
                                                    <td>
                                                        <input style="min-width: 100px;" required type="text"
                                                            class="form-control fpDecimal" name="targets[1][impact]"
                                                            id="work_center_1" value="" />
                                                    </td>
                                                    <td>
                                                        <input style="min-width: 100px;" required type="text"
                                                            class="form-control fpDecimal" name="targets[1][reason]"
                                                            id="reason_1" value="" />
                                                    </td>

                                                    <td>
                                                        <!-- <a onclick="removeRow(this);" title="Remove" style="height:30px"
                                                                                                                                                                            class="btn btn-xs btn-danger"
                                                                                                                                                                            href="javascript:void(0);">Remove</a> -->

                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>

                                    <p style="margin-top: 1rem;"> <b>1. Job Description</b>(Set out in order of
                                        importance,key responsibilities assigned/performed)</p>


                                    <div class="table-responsive form-group col-md-12" style="margin-top: 2rem;">


                                        <table id="tblSaleInvoice2" class="table table-striped table-bordered table-sm "
                                            style="text-align: center;">
                                            <thead>
                                                <tr align="center">
                                                    <td style="width: 3px;"><a id="btnAddGrid2" title="Add"
                                                            class="btn btn-xs btn-success"
                                                            href="javascript:void(0);">Add</a></td>
                                                    <td>Job Description</td>


                                                    <td style="width: 3px;"><a id="btnAddGrid2" title="Add"
                                                            class="btn btn-xs btn-success" href="javascript:void(0);">
                                                            Add</a></td>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr id="grid_row_1" data-row_id="1">
                                                    <td>
                                                        <!-- <a onclick="removeRow(this);" title="Remove" style="height:30px"
                                                                                                                                                                    class="btn btn-xs btn-danger"
                                                                                                                                                                    href="javascript:void(0);">Remove</a> -->
                                                    </td>
                                                    <td>
                                                        <input style="min-width: 100px;" type="text" required
                                                            class="form-control fpDecimal" name="job[1][description]"
                                                            value="" />
                                                    </td>
                                                    <td>
                                                        <!-- <a onclick="removeRow(this);" title="Remove" style="height:30px"
                                                                                                                                                                    class="btn btn-xs btn-danger"
                                                                                                                                                                    href="javascript:void(0);">Remove</a> -->
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="row" style="margin-top: 1rem;">
                                        <label>Date</label>
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <input type="date" class="form-control" name="date_sub" readonly
                                                    value="{{ date('Y-m-d', time()) }}">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">

                                        <p>Targets should be SMART:S=Specific, M=Measurable, A=Achievable, R=Realistic,
                                            t=Time-bound</p>

                                    </div>
                                </div>
                            </div>

                        </section>
                        <!-- Step 4 -->
                        <h6>Employee Development Plan</h6>
                        <section>
                            <div class="row">
                                <div class="col-md-1"></div>
                                <div class="col-md-11">
                                    <p style="margin-top: 1rem;"><b>1. Target</b></p>
                                    <div class="table-responsive form-group col-md-12" style="margin-top: 2rem;">


                                        <table id="tblSaleInvoice3" class="table table-striped table-bordered table-sm "
                                            style="text-align: center;">
                                            <thead>
                                                <tr align="center">
                                                    <td style="width: 3px;"><a id="btnAddGrid3" title="Add"
                                                            class="btn btn-xs btn-success"
                                                            href="javascript:void(0);">Add</a></td>

                                                    <td>Targets for Next Year<br>
                                                        <span style="font-size: 12px; color: #666;">(with date of
                                                            completion)</span>
                                                    </td>
                                                    <td>Strengths</td>
                                                    <td>Areas of
                                                        Improvement</td>
                                                    <td>Employee Commitment for self-development</td>

                                                    <td>Proposed Trainings<br>
                                                        <span style="font-size: 12px; color: #666;">(if essential)</span>
                                                    </td>


                                                    <td style="width: 3px;"><a id="btnAddGrid3" title="Add"
                                                            class="btn btn-xs btn-success" href="javascript:void(0);">
                                                            Add</a></td>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr id="grid_row_1" data-row_id="1">
                                                    <td>
                                                        <!-- <a onclick="removeRow(this);" title="Remove" style="height:30px"
                                                                                                                                                        class="btn btn-xs btn-danger"
                                                                                                                                                        href="javascript:void(0);">Remove</a> -->

                                                    </td>
                                                    <td>
                                                        <input style="min-width: 100px;" type="text" required
                                                            class="form-control fpDecimal"
                                                            name="future_targets[1][future_target]" id="targets_3"
                                                            value="" />
                                                    </td>
                                                    <td>
                                                        <input style="min-width: 300px;" required type="text"
                                                            class="form-control " name="future_targets[1][strength]"
                                                            id="resources_3" pattern="[a-zA-Z'-'\s]*" />
                                                    </td>

                                                    <td>
                                                        <input style="min-width: 100px;" required type="text"
                                                            class="form-control fpDecimal"
                                                            name="future_targets[1][future_impact]" id="target_date_3"
                                                            value="" />
                                                    </td>
                                                    <td>
                                                        <input style="min-width: 100px;" required type="text"
                                                            class="form-control fpDecimal"
                                                            name="future_targets[1][future_commitment]" id="work_center_3"
                                                            value="" />
                                                    </td>
                                                    <td>
                                                        <input style="min-width: 100px;" required type="text"
                                                            class="form-control fpDecimal"
                                                            name="future_targets[1][future_training]" id="reason_3"
                                                            value="" />
                                                    </td>

                                                    <td>
                                                        <!-- <a onclick="removeRow(this);" title="Remove" style="height:30px"
                                                                                                                                                        class="btn btn-xs btn-danger"
                                                                                                                                                        href="javascript:void(0);">Remove</a> -->

                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>

                                    <p style="margin-top: 1rem;"> <b>1. Job Description</b>(Set out in order of importance,
                                        key responsibilities assigned)</p>


                                    <div class="table-responsive form-group col-md-12" style="margin-top: 2rem;">


                                        <table id="tblSaleInvoice4" class="table table-striped table-bordered table-sm "
                                            style="text-align: center;">
                                            <thead>
                                                <tr align="center">
                                                    <td style="width: 3px;"><a id="btnAddGrid4" title="Add"
                                                            class="btn btn-xs btn-success"
                                                            href="javascript:void(0);">Add</a></td>
                                                    <td>Job Description</td>


                                                    <td style="width: 3px;"><a id="btnAddGrid4" title="Add"
                                                            class="btn btn-xs btn-success" href="javascript:void(0);">
                                                            Add</a></td>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr id="grid_row_1" data-row_id="1">
                                                    <td>
                                                        <!-- <a onclick="removeRow(this);" title="Remove" style="height:30px"
                                                                                                                                                class="btn btn-xs btn-danger"
                                                                                                                                                href="javascript:void(0);">Remove</a> -->
                                                    </td>
                                                    <td>
                                                        <input style="min-width: 100px;" type="text" required
                                                            class="form-control fpDecimal" name="future_job[1][description]"
                                                            value="" />
                                                    </td>
                                                    <td>
                                                        <!-- <a onclick="removeRow(this);" title="Remove" style="height:30px"
                                                                                                                                                class="btn btn-xs btn-danger"
                                                                                                                                                href="javascript:void(0);">Remove</a> -->
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="row" style="margin-top: 1rem;">
                                        <label>Date</label>
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <input type="date" class="form-control" name="date_sub" readonly
                                                    value="{{ date('Y-m-d', time()) }}">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">

                                        <p>Targets should be SMART:S=Specific, M=Measurable, A=Achievable, R=Realistic,
                                            t=Time-bound</p>

                                    </div>
                                </div>
                            </div>
                        </section>
                        <!-- Step 5 -->

                    </form>
                </div>
            </div>
        </div>

    </div>

@endsection


@section('script')
    <script src="{{ asset('public/assets/node_modules/wizard/jquery.steps.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/wizard/jquery.validate.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/sweetalert2/dist/sweetalert2.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/dropify/dist/js/dropify.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/tinymce/tinymce.min.js') }}"></script>


    <script>
        var form = $(".validation-wizard").show();

        $(".validation-wizard").steps({
            headerTag: "h6",
            bodyTag: "section",
            transitionEffect: "fade",
            titleTemplate: '<span class="step">#index#</span> #title#',
            enableAllSteps: 'true',
            labels: {
                finish: "Submit"
            },
            onStepChanging: function (event, currentIndex, newIndex) {
                return currentIndex > newIndex || !(3 === newIndex && Number($("#age-2").val()) < 18) && (
                    currentIndex < newIndex && (form.find(".body:eq(" + newIndex + ") label.error")
                        .remove(), form.find(".body:eq(" + newIndex + ") .error").removeClass("error")), form
                            .validate().settings.ignore = ":disabled,:hidden", form.valid())
            },
            onFinishing: function (event, currentIndex) {
                return form.validate().settings.ignore = ":disabled", form.valid()
            },
            onFinished: function (event, currentIndex) {
                $("#empForm").submit();
            }
        }), $(".validation-wizard").validate({
            ignore: "input[type=hidden]",
            errorClass: "text-danger",
            successClass: "text-success",
            highlight: function (element, errorClass) {
                $(element).removeClass(errorClass)
            },
            unhighlight: function (element, errorClass) {
                $(element).removeClass(errorClass)
            },
            errorPlacement: function (error, element) {
                error.insertAfter(element)
            },
            rules: {
                email: {
                    email: !0
                }
            }
        });


        $(document).ready(function () {

            if ($("#mymce").length > 0) {
                tinymce.init({
                    selector: "textarea#mymce",
                    theme: "modern",
                    height: 300,
                    plugins: [
                        "advlist autolink link image lists charmap print preview hr anchor pagebreak spellchecker",
                        "searchreplace wordcount visualblocks visualchars code fullscreen insertdatetime media nonbreaking",
                        "save table contextmenu directionality emoticons template paste textcolor"
                    ],
                    toolbar: "insertfile undo redo | styleselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | l      ink image | print preview media fullpage | forecolor backcolor emoticons",

                });
            }
        });
    </script>
    <script>
        var $grid_row = size = jQuery('#tbl_posts >tbody >tr').length + 2;

        $(document).on('click', '#btnAddGrid', function () {
            $html = '';
            $html += '<tr id="grid_row_' + $grid_row + '" data-row_id="' + $grid_row + '">';
            $html +=
                '<td><a onclick="removeRow(this);" title="Remove" class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a></td>';
            $html += '</td>';
            $html += '<td>';
            $html +=
                '<input style="min-width: 100px;" required type="text" class="form-control fpDecimal" name="training[' +
                $grid_row + '][courses]" id="course_' + $grid_row + '" value="" />';
            $html += '</td>';
            $html += '<td>';
            $html += '<input type="text" style="min-width: 300px;" required class="form-control" name="training[' +
                $grid_row + '][institute]" id="institute_' + $grid_row + '" />';
            $html += '</td>';
            $html += '<td>';
            $html +=
                '<input style="min-width: 100px;" required type="date" class="form-control fPDecimal" name="training[' +
                $grid_row + '][from_date]" id="d_date_' + $grid_row + '" value="" />';
            $html += '</td>';
            $html += '<td>';
            $html +=
                '<input style="min-width: 100px;" required type="date" class="form-control fPDecimal" name="training[' +
                $grid_row + '][till_date]" id="d_date_' + $grid_row + '" value="" />';
            $html += '</td>';
            // $html += '<td>';
            // $html += '<input style="min-width: 100px;" type="text" class="form-control fPDecimal" name="student_detail[' + $grid_row + '][from_month]" id="from_month_' + $grid_row + '" value="" />';
            // $html += '</td>';

            $html +=
                '<td><a onclick="removeRow(this);" title="Remove" class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a></td>';
            $html += '</tr>';

            $('#tblSaleInvoice tbody').append($html);
            // setFieldFormat();
            // $('#student_work_' + $grid_row).select2({width: 'resolve'});
            $grid_row++;
        });

        function removeRow($obj) {
            //console.log($obj);
            var $row_id = $($obj).parent().parent().data('row_id');
            $('#grid_row_' + $row_id).remove();
            // calculateTotal();
        }
    </script>
    {{-- **************************************************************** --}}
    <script>
        //var $grid_row = jQuery('#tbl_posts1 >tbody >tr').length + 2;

        //var rowNo = $('#btnAddGrid1_count').val();

        // var $grid_row = $('#btnAddGrid1_count').val();

        $(document).on('click', '#btnAddGrid1', function () {

            $html = '';
            $html += '<tr id="grid_row_' + $grid_row + '" data-row_id="' + $grid_row + '">';
            $html +=
                '<td><a onclick="removeRow(this);" title="Remove" class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a></td>';
            $html += '</td>';
            $html += '<td>';
            $html +=
                '<input style="min-width: 100px;" required  type="text" class="form-control fpDecimal" name="targets[' +
                $grid_row + '][target]" id="targets_' + $grid_row + '" value="" />';
            $html += '</td>';
            $html += '<td>';
            $html += '<input type="text" style="min-width: 300px;" required class="form-control" name="targets[' +
                $grid_row + '][resources]" id="resources_' + $grid_row + '"/>';
            $html += '</td>';
            $html += '<td>';
            $html +=
                '<input  style="min-width: 100px;" required type="date" class="form-control fPDecimal" name="targets[' +
                $grid_row + '][completion]" id="target_date_' + $grid_row + '" value="" />';
            $html += '</td>';
            $html += '<td>';
            $html +=
                '<input  style="min-width: 100px;" required type="text" class="form-control fPDecimal" name="targets[' +
                $grid_row + '][impact]" id="work_center_' + $grid_row + '" value="" />';
            $html += '</td>';
            $html += '<td>';
            $html +=
                '<input  style="min-width: 100px;" required type="text" class="form-control fPDecimal" name="targets[' +
                $grid_row + '][reason]" id="reason_' + $grid_row + '" value="" />';
            $html += '</td>';
            $html +=
                '<td><a onclick="removeRow(this);" title="Remove" class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a></td>';
            $html += '</tr>';

            $('#tblSaleInvoice1 tbody').append($html);
            // $('#btnAddGrid1_count').val(eval(rowNo)+ 1);
            // setFieldFormat();
            //$('#student_work1_' + $grid_row).select2({width: 'resolve'});
            $grid_row++;
        });

        $(document).on('click', '#btnAddGrid3', function () {

            $html = '';
            $html += '<tr id="grid_row_' + $grid_row + '" data-row_id="' + $grid_row + '">';
            $html +=
                '<td><a onclick="removeRow(this);" title="Remove" class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a></td>';
            $html += '</td>';
            $html += '<td>';
            $html +=
                '<input style="min-width: 100px;" required  type="text" class="form-control fpDecimal" name="future_targets[' +
                $grid_row + '][future_target]" id="targets_' + $grid_row + '" value="" />';
            $html += '</td>';
            $html += '<td>';
            $html += '<input type="text" style="min-width: 300px;" required class="form-control" name="future_targets[' +
                $grid_row + '][strength]" id="resources_' + $grid_row + '"/>';
            $html += '</td>';
            $html += '<td>';
            $html +=
                '<input  style="min-width: 100px;" required type="text" class="form-control fPDecimal" name="future_targets[' +
                $grid_row + '][future_impact]" id="target_date_' + $grid_row + '" value="" />';
            $html += '</td>';
            $html += '<td>';
            $html +=
                '<input  style="min-width: 100px;" required type="text" class="form-control fPDecimal" name="future_targets[' +
                $grid_row + '][future_commitment]" id="work_center_' + $grid_row + '" value="" />';
            $html += '</td>';
            $html += '<td>';
            $html +=
                '<input  style="min-width: 100px;" required type="text" class="form-control fPDecimal" name="future_targets[' +
                $grid_row + '][future_training]" id="reason_' + $grid_row + '" value="" />';
            $html += '</td>';
            $html +=
                '<td><a onclick="removeRow(this);" title="Remove" class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a></td>';
            $html += '</tr>';

            $('#tblSaleInvoice3 tbody').append($html);
            // $('#btnAddGrid1_count').val(eval(rowNo)+ 1);
            // setFieldFormat();
            //$('#student_work1_' + $grid_row).select2({width: 'resolve'});
            $grid_row++;
        });

        $(document).on('click', '#btnAddGrid2', function () {

            $html = '';
            $html += '<tr id="grid_row_' + $grid_row + '" data-row_id="' + $grid_row + '">';
            $html +=
                '<td><a onclick="removeRow(this);" title="Remove" class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a></td>';
            $html += '</td>';
            $html += '<td>';
            $html +=
                '<input style="min-width: 100px;" required  type="text" class="form-control fpDecimal" name="job[' +
                $grid_row + '][description]" id="targets_' + $grid_row + '" value="" />';
            $html += '</td>';
            $html +=
                '<td><a onclick="removeRow(this);" title="Remove" class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a></td>';
            $html += '</tr>';

            $('#tblSaleInvoice2 tbody').append($html);
            // $('#btnAddGrid1_count').val(eval(rowNo)+ 1);
            // setFieldFormat();
            //$('#student_work1_' + $grid_row).select2({width: 'resolve'});
            $grid_row++;
        });

        $(document).on('click', '#btnAddGrid4', function () {

            $html = '';
            $html += '<tr id="grid_row_' + $grid_row + '" data-row_id="' + $grid_row + '">';
            $html +=
                '<td><a onclick="removeRow(this);" title="Remove" class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a></td>';
            $html += '</td>';
            $html += '<td>';
            $html +=
                '<input style="min-width: 100px;" required  type="text" class="form-control fpDecimal" name="future_job[' +
                $grid_row + '][description]" id="targets_' + $grid_row + '" value="" />';
            $html += '</td>';
            $html +=
                '<td><a onclick="removeRow(this);" title="Remove" class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a></td>';
            $html += '</tr>';

            $('#tblSaleInvoice4 tbody').append($html);
            // $('#btnAddGrid1_count').val(eval(rowNo)+ 1);
            // setFieldFormat();
            //$('#student_work1_' + $grid_row).select2({width: 'resolve'});
            $grid_row++;
        });
        function removeRow($obj) {
            //console.log($obj);
            var $row_id = $($obj).parent().parent().data('row_id');
            console.log($row_id);
            $('#grid_row_' + $row_id).remove();
            // calculateTotal();
        }
    </script>
    <script>
        // Get current year and compute from & to dates
        let currentYear = new Date().getFullYear();
        let fromYear = currentYear - 1;
        let fromDate = fromYear + '-07-01';
        let toDate = currentYear + '-06-30';

        // Set values in hidden inputs
        document.getElementById('appraisal_date_from').value = fromDate;
        document.getElementById('appraisal_date_to').value = toDate;

        // Display formatted period to user
        document.getElementById('periodText').innerText = `Report Period: From 1 July ${fromYear} to 30 June ${currentYear}`;
    </script>
@endsection