@extends('layout.main')
@section('title', 'Edit Applicant Form')

@section('main')

    <style>
        .requiredstarcolor {
            color: red;
        }

        .buttondisabled {
            pointer-events: none;
            cursor: default;
        }

        .heading-blue {
            margin-bottom: 0.5rem;
            font-weight: 300;
            color: inherit;
        }

        .wizard-content .wizard>.steps .step {
            background-color: #eee;
            color: #787676;
            display: inline-block;
            position: absolute;
            top: 0;
            left: 50%;
            margin-left: -24px;
            z-index: 10;
            text-align: center;
        }

        .modalbtnstyle,
        .addrowbtn,
        .applychangesbtn,
        .closebtn {
            background: white;
            color: #2962ff;
            border: none;
        }

        .modalbtnstyle:hover {
            text-decoration: underline;
        }

        .addrowbtn:hover,
        .applychangesbtn:hover,
        .closebtn:hover {
            background-color: #fff;
            box-shadow: 0 0 0 1px rgb(0 0 0 / 15%) inset;
        }

        .modal-content {
            position: relative;
            display: flex;
            flex-direction: column;
            width: 1359px !important;
            pointer-events: auto;
            background-color: #fff;
            background-clip: padding-box;
            border: 1px solid rgba(0, 0, 0, .2);
            border-radius: 0.3rem;
            outline: 0;
        }

        .modal {
            padding-right: 870px !important;
        }

        .t-Report-cell,
        .t-Report-colHead {
            border: 1px solid #e6e6e6;
            padding: 8px 12px;
            font-size: 0.8rem;
        }

        .t-Report-colHead {
            border: 1px solid #e6e6e6;
            font-weight: 500;
            /* padding: 8px 52px; */
        }

        .t-Report-colHead2 {
            border: 1px solid #e6e6e6;
            padding: 8px 14px;
            font-weight: 500;
        }

        .t-Button {
            background-color: transparent;
            border: none;
            color: #0076df;
            font-size: 0.8px;
            line-height: 1.6rem;
            padding: 0.1rem 0.6rem;
            font-weight: 500;
        }

        .t-Button:hover {
            box-shadow: 0 0 0 1px rgb(0 0 0 / 15%) inset;
            color: #0076df;
            z-index: 100;
            outline: 0 !important;
            border: none;
        }

        Button:focus {
            outline: 0 !important;
        }

        /* .select2-container{
                                                        width: 250px !important;
                                                    } */
        .t-Button--danger {
            color: #f44336 !important;
        }

        .selectlist {
            -webkit-appearance: none;
            width: 795px;
            -moz-appearance: none;
            border: none;
            text-indent: 0.1rem;
            background-image: url(data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSI0MDAiIGhlaWdodD0iMjAwIiB2aWV3Qm94PSItOTkuNSAwLjUgNDAwIDIwMCIgZW5hYmxlLWJhY2tncm91bmQ9Im5ldyAtOTkuNSAwLjUgNDAwIDIwMCI+PHBhdGggZmlsbD0iIzQ0NCIgZD0iTTE1Ni4yNSA3My43YzAgMS42LS42MTIgMy4yLTEuODI1IDQuNDI1bC01NC40MjUgNTQuNDI1LTU0LjQyNS01NC40MjVjLTIuNDM4LTIuNDM4LTIuNDM4LTYuNCAwLTguODM3czYuNC0yLjQzOCA4LjgzNyAwbDQ1LjU4OCA0NS41NzQgNDUuNTc1LTQ1LjU3NWMyLjQzOC0yLjQzOCA2LjM5OS0yLjQzOCA4LjgzNyAwIDEuMjI2IDEuMjI2IDEuODM4IDIuODI1IDEuODM4IDQuNDEzeiIvPjwvc3ZnPg==);
            background-repeat: no-repeat;
            background-position: 100% 50%;
            background-size: 3.2rem 1.6rem;
            padding-right: 8.2rem;
            color: #202020;
            background-color: #f9f9f9;
            border-color: #c9c4c4 !important;
        }

        /* Style the tab */
        .tab {
            overflow: hidden;
            /* border: 1px solid #ccc; */
            background-color: #f1f1f1;
            line-height: 4.5;
        }

        /* Style the buttons inside the tab */
        .tab button {
            background-color: inherit;
            float: left;
            border: none;
            outline: none;
            cursor: pointer;
            padding: 3px 13px;
            transition: 0.3s;
            font-size: 12px;
        }

        /* Change background color of buttons on hover */
        .tab button:hover {
            color: white;
            background-color: #fb9678;
        }

        /* Create an active/current tablink class */
        .tab button.active {
            border-bottom: 2px solid white;
            background-color: #fb9678;
            color: white;
            box-shadow: 0 0 0 1px #0076df inset;
        }

        .tab button.active2 {
            border: none;
            border-bottom: 2px solid white;
            background-color: #fb9678;
            color: white;
        }

        /* Style the tab content */
        .tabcontent {
            display: none;
            padding: 6px 12px;
            border: 1px solid #ccc;
            border-top: none;
        }

        .t-Region-headerItems--title h2 {
            border-bottom-right-radius: 0 !important;
            border-bottom-left-radius: 0 !important;
            border-bottom: 1px solid rgba(0, 0, 0, .075);
            width: 100%;
            font-size: 1.0rem;
            font-weight: 500;
            line-height: 2.4rem;
            display: flex;
            align-items: center;
        }

        table {
            width: 100%;
        }

        .t-Body-title {
            display: none;
            background: white;
            padding-top: 10px;
            padding-bottom: 2px;
            margin-top: 12px;
        }

        .profiledata {
            /*display: none;*/
        }

        .nostdrecord {
            color: red;
            font-size: 15px;
            padding: 11px;
            margin-left: 44px;
        }

        .btn-circle {
            border-radius: 100%;
            width: 52px;
            height: 43px;
            padding: 1px;
        }
    </style>

    <div class="container-fluid" style="background: white;margin-top: -10px;">
        <div class="row page-titles">
            <div class="col-md-5 align-self-center">
                <h4 class="text-themecolor">Edit Applicant Form</h4>
            </div>
            <div class="col-md-7 align-self-center text-right">
                <div class="d-flex justify-content-end align-items-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admiission-form-list') }}">Online Admissions Forms
                                List</a></li>
                        <li class="breadcrumb-item active">Edit Applicant Form</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <div class="row" style="margin-top: 2rem;">
        <div class="col-12">
            @if (session()->has('success'))
                <div class="alert alert-success">
                    {{ session()->get('success') }}
                </div>
            @endif

            @if (session()->has('errors'))
                <div class="alert alert-danger">
                    {{ session()->get('errors') }}
                </div>
            @endif
        </div>
    </div>







    <div class="card profiledata">
        <div class="card-body" style="background: white">
            <h4 class="card-title"> Online Admissions Forms</h4>
            <h6 style="color: #d22b67;" class="card-subtitle">This page is used to manage all admissions inquiries.</h6>
            <div class="tab">
                <button class="tablinks active2" onclick="openCity(event, 'midterm_admitcard_tab')">General Info</button>
                <button class="tablinks" onclick="openCity(event, 'program_prefrences')">Program Preferences</button>
                <button class="tablinks" onclick="openCity(event, 'qualification_info')">Qualification Info</button>
                <button class="tablinks" onclick="openCity(event, 'voucher_details')">Voucher Detail</button>
                <button class="tablinks" onclick="openCity(event, 'change_password')">Change Password</button>
            </div>


            <div id="midterm_admitcard_tab" class="tabcontent">
                <div class="card">
                    <div class="card-body" style="background: white">
                        <h4 class="card-title">General Info</h4>
                        <hr>
                        <form action="{{ url('acdemia/onlineadmission/update-general-info') }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            @foreach ($admissioan_id as $row)
                                <div class="row">
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label>Student Name</label>
                                            <input type="text" class="form-control" name="student_name" id="student_name"
                                                value="{{ isset($row->student_name) ? $row->student_name : '' }}">
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label>Father Name </label>
                                            <input type="text" class="form-control" name="father_name" id="father_name"
                                                value="{{ isset($row->father_name) ? $row->father_name : '' }}">
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label>Student NIC</label>
                                            <input type="text" class="form-control" name="student_nic" id="student_nic"
                                                value="{{ isset($row->student_nic) ? $row->student_nic : '' }}">
                                        </div>

                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label>Student Date of Birth</label>
                                            <input type="date" class="form-control" name="dob" id="dob"
                                                value="{{ date('Y-m-d', strtotime($row->dob)) }}">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Student Cell No (Value Required)</label>
                                            <input type="text" class="form-control" name="student_cell_no"
                                                id="student_cell_no"
                                                value="{{ isset($row->student_cell_no) ? $row->student_cell_no : '' }}">
                                        </div>

                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label>Student Email</label>
                                            <input type="text" class="form-control" readonly name="student_email"
                                                id="student_email"
                                                value="{{ isset($row->student_email) ? $row->student_email : '' }}">

                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label>Applicant ID</label>
                                            <input type="text" class="form-control" readonly name="inquiry_id"
                                                id="inquiry_id"
                                                value="{{ isset($row->inquiry_id) ? $row->inquiry_id : '' }}">

                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label>Test Center </label>
                                            <select class="form-control" name="test_center" id="test_center">
                                                <option value="Karchi"
                                                    {{ 'Karchi' == $row->test_center ? "selected='true'" : '' }}>Karchi
                                                </option>

                                            </select>

                                        </div>

                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label>Test Time </label>
                                            <input type="text" class="form-control" name="test_time" id="test_time"
                                                value="{{ isset($row->test_time) ? $row->test_time : '' }}">
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label>Law Admission Test</label>
                                            <select class="form-control" name="lat" id="lat" value="">
                                                <option></option>
                                                <option value="No" {{ 'No' == $row->lat ? "selected='true'" : '' }}>No
                                                </option>
                                                <option value="Yes" {{ 'Yes' == $row->lat ? "selected='true'" : '' }}>
                                                    Yes</option>

                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-2">

                                        <div class="form-group">

                                            <label>Offer Type</label>
                                            @php
                                                $offer_type = DB::select("
        SELECT year AS a, year AS b
        FROM offer_types
        WHERE year NOT LIKE 'Summer-%'
        ORDER BY TO_NUMBER(SUBSTR(year, -4)) DESC, sno
        ");
                                            @endphp
                                            {{-- <select readonly="true" class="form-control" name="offer_type" id="offer_type" value=""> --}}
                                            {{-- <option>{{ isset($row->offer_type) ? $row->offer_type : '' }}</option> --}}

                                            {{--                                        </select> --}}
                                            <select name="offer_type" class="form-control" id="offer_type">
                                                @foreach($offer_type as $item)
        <option value="{{ $item->a }}" {{ $row->offer_type == $item->a ? 'selected' : '' }}>
            {{ $item->a }}
        </option>
    @endforeach
                                            </select>
                                            {{-- <input type="text" class="form-control" name="offer_type" id="offer_type"
                                                value="{{ isset($row->offer_type) ? $row->offer_type : '' }}"> --}}

                                        </div>

                                    </div>
                                    <div class=" col-md-2">

                                        <div class="form-group">

                                            <label>Gender</label>

                                            <select class="form-control" name="gender" id="gender">
                                                <option></option>
                                                <option value="Female" {{ 'Female' == $row->gender ? 'selected' : '' }}>
                                                    Female</option>
                                                <option value="Male" {{ 'Male' == $row->gender ? 'selected' : '' }}>Male
                                                </option>

                                            </select>

                                        </div>

                                    </div>
                                    <div class=" col-md-3">

                                        <div class="form-group">

                                            <label> Male How did you hear about us </label>
                                            <select class="form-control" name="how_did_you_haus" id="how_did_you_haus"
                                                value="">
                                                <option></option>
                                                <option value="Friend"
                                                    {{ 'Friend' == $row->how_did_you_haus ? "selected='true'" : '' }}>
                                                    Friend</option>
                                                <option value="Former Student"
                                                    {{ 'Former Student ' == $row->how_did_you_haus ? "selected='true'" : '' }}>
                                                    Former Student</option>
                                                <option value="Family"
                                                    {{ 'Family' == $row->how_did_you_haus ? "selected='true'" : '' }}>
                                                    Family</option>
                                                <option value="Google Search"
                                                    {{ 'Google Search' == $row->how_did_you_haus ? "selected='true'" : '' }}>
                                                    Google Search</option>
                                                <option value="Newspapers"
                                                    {{ 'Newspapers' == $row->how_did_you_haus ? "selected='true'" : '' }}>
                                                    News Paper</option>
                                                <option value="Social Media"
                                                    {{ 'Social Media' == $row->how_did_you_haus ? "selected='true'" : '' }}>
                                                    Social Media</option>
                                                <option value="Poster"
                                                    {{ 'Poster' == $row->how_did_you_haus ? "selected='true'" : '' }}>
                                                    Poster</option>
                                                <option value="Prospectus"
                                                    {{ 'Prospectus' == $row->how_did_you_haus ? "selected='true'" : '' }}>
                                                    Prospectus</option>
                                                <option value="Exhibitions"
                                                    {{ 'Exhibitions' == $row->how_did_you_haus ? "selected='true'" : '' }}>
                                                    Exhibitions</option>
                                                <option value="Others"
                                                    {{ 'Others' == $row->how_did_you_haus ? "selected='true'" : '' }}>
                                                    Others</option>
                                                <option value="Outreach"
                                                    {{ 'Outreach' == $row->how_did_you_haus ? "selected='true'" : '' }}>
                                                    Outreach</option>

                                            </select>

                                        </div>

                                    </div>
                                    <div class="col-md-2">

                                        <div class="form-group">

                                            <label>Student Province</label>

                                            <select class="form-control" name="student_province" id="student_province">
                                                <option value="" selected disabled>Select Province</option>
                                                <option value="1"
                                                    {{ $row->student_province == 1 ? "selected='true'" : '' }}>AJK
                                                </option>
                                                <option value="2"
                                                    {{ $row->student_province == 2 ? "selected='true'" : '' }}>Balochistn
                                                </option>
                                                <option value="3"
                                                    {{ $row->student_province == 3 ? "selected='true'" : '' }}>Gilgit
                                                    Baltistan</option>
                                                <option value="4"
                                                    {{ $row->student_province == 4 ? "selected='true'" : '' }}>KPK</option>
                                                <option value="5"
                                                    {{ $row->student_province == 5 ? "selected='true'" : '' }}>Punjab
                                                </option>
                                                <option value="6"
                                                    {{ $row->student_province == 6 ? "selected='true'" : '' }}>Sindh
                                                </option>
                                                <option value="7"
                                                    {{ $row->student_province == 7 ? "selected='true'" : '' }}>Sindh
                                                </option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-2">

                                        <div class="form-group">

                                            <label>Address</label>

                                            <input type="text" class="form-control" name="current_address"
                                                id="current_address"
                                                value="{{ isset($row->permanent_address) ? $row->permanent_address : '' }}">

                                        </div>
                                    </div>
                            @endforeach

                            <div class="col-md-2" style="margin-top: 2rem;">

                                <div class="form-group">

                                    <button type="submit" name="submitbtn" value="submitbtn"
                                        class="btn btn-primary">submit</button>
                                </div>

                            </div>
                    </div>

                    <div class="col col-6 apex-col-auto">
                        <div class="t-Region t-Region--hideHeader t-Region--hiddenOverflow" id="R150186992963282877">

                            <div class="t-Region-bodyWrap">

                                <div class="t-Region-body">
                                    <table role="presentation" cellspacing="0" cellpadding="0" border="0"
                                        width="100%">
                                        <tbody>
                                            {{--                                                <tr> --}}
                                            {{--                                                    <td align="right"> --}}
                                            {{--                                                        <button class="btn btn-primary" type="submit" --}}
                                            {{--                                                                id="B84250427625103381"> --}}
                                            {{--                                                                <span class="t-Icon t-Icon--left fa fa-plus-square" --}}
                                            {{--                                                                      aria-hidden="true"></span> --}}
                                            {{--                                                            <span class="t-Button-label">Create</span> --}}

                                            {{--                                                        </button> --}}
                                            {{--                                                    </td> --}}
                                            {{--                                                </tr> --}}
                                        </tbody>
                                    </table>
                                    <div class="container">
                                        <div class="row">
                                            <div class="col col-12 apex-col-auto">
                                                {{--                                                        @php --}}
                                                {{--                                                            if (isset($student_id)) { --}}
                                                {{--                                                                        $student_picture = DB::table('students_pictures') --}}
                                                {{--                                                                    ->where('student_id', $student_id) --}}
                                                {{--                                                                    ->first(); --}}
                                                {{--                                                            } --}}
                                                {{--                                                        @endphp --}}
                                                @if (isset($row->pic))
                                                    <img src="data:image/png;base64,{{ chunk_split(base64_encode($row->pic)) }}"
                                                        height="150" width="150"
                                                        style="border: 4px solid #CCC;-webkit-border-radius: 50%;margin-bottom: 13px;">
                                                @else
                                                    <img style="border: 4px solid #CCC; -moz-border-radius: 4px; -webkit-border-radius: 4px;margin-bottom: 13px;"
                                                        src="http://cms.hamdard.edu.pk:8080/apex/r/erasoft/700/files/static/v40/blankpic.png"
                                                        height="150" width="150" alt="Student picture is missing"
                                                        title="Pic">
                                                @endif
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col col-12 apex-col-auto">
                                                <div class="t-Form-fieldContainer t-Form-fieldContainer--hiddenLabel rel-col  apex-item-wrapper apex-item-wrapper--file "
                                                    id="P8530_PIC_CONTAINER">

                                                    <div class="t-Form-inputContainer col col-10">
                                                        <div class="t-Form-itemWrapper">
                                                            <div id="P8530_PIC_GROUP"
                                                                class="apex-item-group apex-item-group--file">
                                                                <input type="file" id="pic" name="pic"
                                                                    class="file apex-item-file" data-caption="Choose file"
                                                                    style="border: none !important;margin-bottom: 16px;"
                                                                    accept="image/*">
                                                            </div>
                                                        </div>
                                                        {{--                                                                @if ($errors->first('pic')) --}}
                                                        {{--                                                                    <span style="color: red;"> {{ $errors->first('pic') }}</span> --}}
                                                        {{--                                                                @endif --}}
                                                    </div>
                                                </div>
                                                @if (isset($row->pic))
                                                    <a href="data:image/png;base64,{{ chunk_split(base64_encode($row->pic)) }}"
                                                        download="{{ $row->pic . '-picture' }}">Download</a>
                                                @else
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    </form>
                    <!-- row -->
                </div>
            </div>
        </div>

        <div id="program_prefrences" class="tabcontent">
            <div class="card-body" style="background: white">
                <h4 class="card-title">Program Preferences</h4>
                <hr>
                <form action="{{ url('acdemia/onlineadmission/update-program-prefrences') }}" method="POST">
                    @csrf
                    <div class="row">
                        @foreach ($admissioan_id as $row)
                            <?php
                            $project = DB::select(
                                "select project,project_id
                                                                                                                                            from projects
                                                                                                                                            where project_id in (select project_id from admission_inquiry_programs group by project_id)
                                                                                                                                            or Project_id='" .
                                    $row->project_id .
                                    "'
                                                                                                                                            order by project_id",
                            );
                            ?>
                            <div class="col-md-3">

                                <div class="form-group">

                                    <label>Campus
                                    </label>

                                    <select class="form-control" name="project_id" id="project_id">
                                        @foreach ($project as $projects)
                                            <option value="{{ $projects->project_id }}"
                                                {{ $projects->project_id == $row->project_id ? 'Selected' : '' }}>
                                                {{ $projects->project }}</option>
                                        @endforeach
                                    </select>

                                </div>

                            </div>
                            <div class="col-md-2">
                                <?php
                                $faculty1 = DB::select(
                                    "select faculty,faculty_id
                                                                                                                                                    from faculties
                                                                                                                                                    where faculty_id in (select faculty_id from admission_inquiry_programs
                                                                                                                                                     where project_id='" .
                                        $row->project_id .
                                        "'
                                                                                                                                                     group by faculty_id)
                                                                                                                                                    or faculty_id='" .
                                        $row->faculty_id .
                                        "'
                                                                                                                                                    order by faculty_id",
                                );
                                ?>
                                <div class="form-group">
                                    <label>Faculty </label>
                                    <select class="form-control" name="faculty_id" id="faculty_id">
                                        <option value="">Select</option>
                                        @foreach ($faculty1 as $faculty)
                                            <option value="{{ $faculty->faculty_id }}"
                                                {{ $faculty->faculty_id == $row->faculty_id ? 'Selected' : '' }}>
                                                {{ $faculty->faculty }}</option>
                                        @endforeach
                                    </select>
                                </div>

                            </div>

                            <div class="col-md-3">
                                <?php
                                $program1 = DB::select("select * from  programs where program_id='" . $row->program_id . "'");
                                $admission_program = DB::table('ADMISSION_INQUIRY_PROGRAMS')->get()->pluck('program_id');
                                $programs = DB::table('programs')->leftjoin('ADMISSION_INQUIRY_PROGRAMS', 'ADMISSION_INQUIRY_PROGRAMS.program_id', '=', 'programs.program_id')->whereIn('programs.program_id', $admission_program)->select('ADMISSION_INQUIRY_PROGRAMS.*', 'programs.program_id as program_id', 'programs.program_name', 'programs.program_short_name')->get();
                                
                                ?>

                                <div class="form-group">

                                    <label>Ist Preference (Value Required)
                                    </label>


                                    <select class="form-control" name="program_id" id="program_id">
                                        <option value="">Select</option>
                                        @foreach ($programs as $program)
                                            <option value="{{ $program->program_id }}"
                                                {{ $program->program_id == $row->program_id ? 'Selected' : '' }}>
                                                {{ $program->program_short_name }}</option>
                                        @endforeach
                                    </select>


                                </div>

                            </div>
                            <div class="col-md-2">
                                <?php
                                $program2 = DB::select("select * from  programs where program_id='" . $row->program_id2 . "'");
                                //                                dd($program);
                                ?>
                                <div class="form-group">
                                    <label>2nd Preference </label>
                                    <select class="form-control" name="program_id2" id="program_id2">
                                        <option value="">Select</option>

                                        @foreach ($programs as $program)
                                            <option value="{{ $program->program_id }}"
                                                {{ $program->program_id == $row->program_id2 ? 'Selected' : '' }}>
                                                {{ $program->program_short_name }}</option>
                                        @endforeach

                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <?php
                                $program3 = DB::select("select * from  programs where program_id='" . $row->program_id3 . "'");
                                ?>
                                <div class="form-group">
                                    <label>3nd Preference </label>
                                    <select class="form-control" name="program_id3" id="program_id3">
                                        <option value="">Select</option>

                                        @foreach ($programs as $program)
                                            <option value="{{ $program->program_id }}"
                                                {{ $program->program_id == $row->program_id3 ? 'Selected' : '' }}>
                                                {{ $program->program_short_name }}</option>
                                        @endforeach>

                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <?php
                                $program4 = DB::select("select * from  programs where program_id='" . $row->program_id4 . "'");
                                ?>
                                <input type="hidden" name="student_email" value="{{ $row->student_email }}">
                                <div class="form-group">
                                    <label>4nd Preference </label>
                                    <select class="form-control" name="program_id4" id="program_id4">
                                        <option value="">Select</option>

                                        @foreach ($programs as $program)
                                            <option value="{{ $program->program_id }}"
                                                {{ $program->program_id == $row->program_id4 ? 'Selected' : '' }}>
                                                {{ $program->program_short_name }}</option>
                                        @endforeach

                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <?php
                                $program5 = DB::select("select * from  programs where program_id='" . $row->program_id5 . "'");
                                ?>
                                <div class="form-group">
                                    <label>5nd Preference </label>
                                    <select class="form-control" name="program_id5 " id="program_id5">
                                        <option value="">Select</option>

                                        @foreach ($programs as $program)
                                            <option value="{{ $program->program_id }}"
                                                {{ $program->program_id == $row->program_id5 ? 'Selected' : '' }}>
                                                {{ $program->program_short_name }}</option>
                                        @endforeach

                                    </select>
                                </div>
                            </div>
                        @endforeach
                        <div class="col-md-2" style="margin-top: 2rem;">

                            <div class="form-group">

                                <button type="submit" name="submitbtn" value="submitbtn"
                                    class="btn btn-primary">submit</button>
                            </div>

                        </div>
                    </div>

                </form>
                <!-- row -->
            </div>
        </div>

        <div id="qualification_info" class="tabcontent">
            <div class="card">
                <div class="card-body" style="background: white">
                    {{--                        <hr> --}}
                    <div class="row">
                        <div class="col-md-9">
                            <h4 style="margin-left: 1.5rem;" class="card-title">Qualification Detail</h4>
                        </div>
                        <div class="col-md-3">
                            <button style="margin-left: 9.5rem;" type="button" class="btn btn-clr"
                                data-toggle="modal" data-target="#extrahostelfeepkgModal">
                                 Edit Qualification
                            </button>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            {{--                                @if ($time_wise != null) --}}
                            <div class="table-responsive">
                                <table style=" width: 100%;" class="table color-table primary-table" id="example32">

                                    <thead>
                                        <tr style="background-color: #fb9678;">
                                            <td style="width: 100px;">Qualification</td>
                                            <td style="width: 200px;">Subject</td>
                                            <td>Obtained Marks</td>
                                            <td>Total Marks</td>
                                            {{-- <td style="width: 120px;">Per</td> --}}
                                            <td>CGPA</td>
                                            <td>Board / University</td>
                                            <td>Passing Year</td>
                                            <td>Status</td>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @foreach ($admissioan_id as $row)
                                            <input type="hidden" name="student_email"
                                                value="{{ $row->student_email }}">
                                            <?php
                                            $qualifications = DB::select(
                                                "select STUDENT_EMAIL,SNO,
                                                                                                                                                                                                                           QUALIFICATION_ID,
                                                                                                                                                                                                                    (select qualification from emp_qualification where qualification_id=a.qualification_id) as qualfification,
                                                                                                                                                                                                                           SUB_ID,
                                                                                                                                                                                                                    (select sub_name from emp_qualification_subject where sub_id=a.sub_id) as subject,
                                                                                                                                                                                                                           OBTAINED_MARKS,
                                                                                                                                                                                                                           TOTAL_MARKS,
                                                                                                                                                                                                                    round(obtained_marks/total_marks*100) as Per,
                                                                                                                                                                                                                    CGPA,
                                                                                                                                                                                                                           BOARD_UNIVERSITY,
                                                                                                                                                                                                                           PASSING_YEAR,
                                                                                                                                                                                                                           RESULT_STATUS
                                                                                                                                                                                                                      from INQUIRY_ACADEMIC_DETAIL a
                                                                                                                                                                                                                    where lower(student_email)=lower('" .
                                                    $row->student_email .
                                                    "')
                                                                                                                                                                                                                    order by sno",
                                            );
                                            ?>
                                            @foreach ($qualifications as $qualification)
                                                <tr>
                                                    {{--                                                    <td> --}}
                                                    {{--                                                        <a onclick="removeRow(this);" title="Remove" style="height:30px" --}}
                                                    {{--                                                           class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a> --}}
                                                    {{--                                                        --}}{{--                                                                                 <a id="btnAddGrid" title="Add" style="height:30px" class="btn btn-xs btn-success" href="javascript:void(0);"><i data-feather="plus"></i></a> --> --}}
                                                    {{--                                                    </td> --}}

                                                    <td>{{ $qualification->qualfification }}
                                                    </td>
                                                    <td>{{ $qualification->subject }}
                                                    </td>
                                                    {{--                                    <td> --}}
                                                    {{--                                        <input style="min-width: 160px;" type="text" --}}
                                                    {{--                                               class="form-control fpDecimal" --}}
                                                    {{--                                               name="student_detail[1][subject]" --}}
                                                    {{--                                               id="subject_1" value="{{$qualification->subject}}"/> --}}
                                                    {{--                                    </td> --}}
                                                    <td>{{ $qualification->obtained_marks }}
                                                    </td>
                                                    <td>{{ $qualification->total_marks }}
                                                    </td>
                                                    {{--                                    <td> --}}
                                                    {{--                                        <input style="min-width: 40px;" type="number" --}}
                                                    {{--                                               class="form-control fpDecimal" --}}
                                                    {{--                                               name="student_detail[1][per]" --}}
                                                    {{--                                               id="per_1" readonly value="{{$qualification->per}}"/> --}}
                                                    {{--                                    </td> --}}
                                                    <td>{{ $qualification->cgpa }}
                                                    </td>
                                                    <td>
                                                        {{ $qualification->board_university }}
                                                    </td>

                                                    <td>{{ $qualification->passing_year }}
                                                    </td>
                                                    <td>{{ $qualification->result_status }}
                                                    </td>



                                                    {{--                                                    <td> --}}
                                                    {{--                                                        <a onclick="removeRow(this);" title="Remove" style="height:30px" --}}
                                                    {{--                                                           class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a> --}}
                                                    {{--                                                        <!-- <a id="btnAddGrid" title="Add" style="height:30px" class="btn btn-xs btn-success" href="javascript:void(0);"><i data-feather="plus"></i></a> --> --}}
                                                    {{--                                                    </td> --}}
                                                </tr>
                                            @endforeach
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            {{--                                                                    @else --}}
                            {{--                                                                        <span style="padding: 21px;color: red;font-weight: 600;">Note: Sorry! no previous registered courses found against your account</span> --}}
                            {{--                                                                    @endif --}}
                        </div>
                        <!-- row -->
                    </div>
                </div>
            </div>
        </div>

        <div id="voucher_details" class="tabcontent">
            <div class="card">
                <div class="card-body" style="background: white">
                    <h4 class="card-title">Voucher Detail</h4>
                    <hr>
                    <div class="row">
                        <div class="col-12">
                            {{--                                @if ($time_wise != null) --}}
                            <div class="table-responsive">
                                <div class="table-responsive">
                                    <table style=" width: 100%;" class="table color-table primary-table" id="example24">

                                        <thead>
                                            <tr style="color: #ffffff;background: #2b2b2b;font-weight: 500;">
                                                {{--                                                        <td colspan="12">{{$projects->project}}</td> --}}
                                            </tr>
                                        </thead>

                                        <thead>
                                            <tr>
                                                <th>Vocher No</th>
                                                <th>Account Title</th>
                                                <th>Account</th>
                                                <th>Amount</th>
                                                <th>Status</th>
                                                <th>Issue Date</th>
                                                <th>Due Date</th>
                                                <th>Edit</th>
                                                <th>Print</th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            @foreach ($admissioan_id as $row)
                                                <?php
                                                $voucher_detail = DB::select(
                                                    "select
                                                                                                                                                                                                                                                                   ISSUE_DATE,
                                                                                                                                                                                                                                                                   DUE_DATE,
                                                                                                                                                                                                                                                                   VOUCHER_NO,
                                                                                                                                                                                                                                                                   SNO,
                                                                                                                                                                                                                                                                   DETAIL_ACCOUNT_ID,
                                                                                                                                                                                                                                                                  (Select detail_account_title from detail_chart_of_accounts where detail_account_id=a.detail_account_id) as Account,
                                                                                                                                                                                                                                                                   AMOUNT,
                                                                                                                                                                                                                                                                   STATUS,
                                                                                                                                                                                                                                                            case
                                                                                                                                                                                                                                                             when sno=1 then
                                                                                                                                                                                                                                                                   'Print'
                                                                                                                                                                                                                                                             else
                                                                                                                                                                                                                                                                   null
                                                                                                                                                                                                                                                            end Print
                                                                                                                                                                                                
                                                                                                                                                                                                                                                              from STUDENT_BANK_VOUCHER_DETAIL a
                                                                                                                                                                                                                                                            where lower(student_email)=lower('" .
                                                        $row->student_email .
                                                        "')",
                                                );
                                                ?>
                                                @foreach ($voucher_detail as $val)
                                                    <?php
                                                    $detail_account = DB::select(
                                                        "select * from detail_chart_of_accounts
                                                                                                                                                                                                                                                                              where detail_account_id='" .
                                                            $val->detail_account_id .
                                                            "'",
                                                    );
                                                    ?>
                                                    @foreach ($detail_account as $detail_accounts)
                                                        <tr>
                                                            <form
                                                                action="{{ url('acdemia/onlineadmission/edit-admiission-form-list') }}"
                                                                method="post">
                                                                @csrf
                                                                <td>{{ $val->voucher_no }}</td>
                                                                <td>{{ $detail_accounts->detail_account_title }}</td>
                                                                <td>{{ $val->account }}</td>
                                                                <td>{{ $val->amount }}</td>
                                                                <td>{{ $val->status }}</td>
                                                                <td>{{ date('Y-m-d', strtotime($val->issue_date)) }}</td>
                                                                <td>{{ date('Y-m-d', strtotime($val->due_date)) }}</td>
                                                                {{--                                                                  <td> <div class='input-group mb-3'> --}}
                                                                {{--                                                                        <input type='text' class="form-control singledate1" name="due_date" value="" /> --}}
                                                                {{--                                                                        <div class="input-group-append"> --}}
                                                                {{--                                                                        <span class="input-group-text"> --}}
                                                                {{--                                                                            <span class="ti-calendar"></span> --}}
                                                                {{--                                                                        </span> --}}
                                                                {{--                                                                        </div> --}}
                                                                {{--                                                                    </div> --}}
                                                                {{--                                                                </td> --}}
                                                                <input type="hidden" name="issue_date"
                                                                    class="form-control"
                                                                    value="{{ date('d-M-Y', time()) }}">
                                                                <input type="hidden" name="due_date"
                                                                    class="form-control"
                                                                    value="{{ date('Y-m-d', strtotime($val->due_date)) }}">
                                                                <input type="hidden" name="status"
                                                                    value="{{ $val->status }}">
                                                                <input type="hidden" name="voucher_no"
                                                                    value="{{ $val->voucher_no }}">
                                                                <td><input
                                                                        style="width:64px;color:white;background-color:#fb9678;"
                                                                        type="submit" class="btn btn-circle"
                                                                        name="submit" value="Update"></td>
                                                            </form>
                                                            <td>
                                                                <a target="_blank" class="btn btn-circle"
                                                                    style="width: 64px;
    color: white;
    background-color: #fb9678;
    padding-top: 10px;
    border: 1px solid black;
}"
                                                                    href="{{ route('edit-applicant-print-voucher', $_GET['applicant_id']) }}">Print</a>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                @endforeach
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                {{--                                                                    @else --}}
                                {{--                                                                        <span style="padding: 21px;color: red;font-weight: 600;">Note: Sorry! no previous registered courses found against your account</span> --}}
                                {{--                                                                    @endif --}}
                            </div>
                        </div>
                        <!-- row -->
                    </div>
                </div>
            </div>
        </div>

        <div id="change_password" class="tabcontent">
            <!-- Shariq -->
            <div class="card">
                <div class="card-body" style="background: white">
                    <h4 class="card-title">Change Password</h4>
                    <hr>
                    <form action="{{ url('acdemia/onlineadmission/update-applicant-password') }}" method="POST">
                        @csrf
                        <div class="row">
                            @foreach ($admissioan_id as $row)
                                <input type="hidden" class="form-control" name="student_email" id="student_email"
                                    value="{{ $row->student_email }}">
                                <input type="hidden" class="form-control" name="inquiry_id" id="inquiry_id"
                                    value="{{ $row->inquiry_id }}">
                            @endforeach
                            <div class="col-md-2">

                                <div class="form-group">

                                    <label>Enter New Password
                                    </label>

                                    <input type="password" class="form-control" name="new_password" id="new_password"
                                        value="">

                                </div>

                            </div>
                            <div class="col-md-2">

                                <div class="form-group">

                                    <label>Retype New Password </label>

                                    <input type="password" class="form-control" name="retype_password"
                                        id="retype_password" value="">

                                </div>

                            </div>

                            <div class="col-md-2" style="margin-top: 2rem;">

                                <div class="form-group">

                                    <button type="submit" name="submitbtn" value="submitbtn"
                                        class="btn btn-primary">submit</button>
                                </div>

                            </div>
                        </div>

                    </form>
                    <!-- row -->
                </div>
            </div>
        </div>
    </div>
    </div>
    {{--        </div> --}}


    {{-- ************Qualification Model************************************************************ --}}
    <div class="modal fade" id="extrahostelfeepkgModal" tabindex="-1" role="dialog"
        aria-labelledby="extrahostelfeepkgModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="extrahostelfeepkgModalLabel"> Academic Information</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="{{ url('acdemia/onlineadmission/update-applicant-qualifications') }}" method='Post'>
                        @csrf
                        <div class="table-responsive form-group col-md-12" style="margin-top: 1rem;">


                            <table id="tblSaleInvoice" class="table table-striped table-bordered table-sm "
                                style="text-align: center;">
                                <thead>
                                    <tr align="center">
                                        <td style="width: 3px;"><a id="btnAddGrid" title="Add"
                                                class="btn btn-xs btn-success" href="javascript:void(0);">Add</a></td>
                                        <td style="width: 300px;">Qualification</td>
                                        <td style="width: 120px;">Subject</td>
                                        <td style="width: 120px;"> Obtained Marks</td>
                                        <td style="width: 120px;">Total Marks</td>
                                        {{--                                    <td style="width: 120px;">Per</td> --}}
                                        <td style="width: 120px;">CGPA</td>
                                        <td style="width: 120px;">Board / University</td>
                                        <td style="width: 120px;">Passing Year</td>
                                        <td style="width: 120px;">Status</td>

                                        <td style="width: 3px;"><a id="btnAddGrid" title="Add"
                                                class="btn btn-xs btn-success" href="javascript:void(0);">
                                                Add</a></td>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($admissioan_id as $row)
                                        <input type="hidden" name="student_email" value="{{ $row->student_email }}">
                                        <?php
                                        $qualifications = DB::select(
                                            "select STUDENT_EMAIL,SNO,
                                                                                                                                                                                                           QUALIFICATION_ID,
                                                                                                                                                                                                    (select qualification from emp_qualification where qualification_id=a.qualification_id) as Qualfification,
                                                                                                                                                                                                           SUB_ID,
                                                                                                                                                                                                    (select sub_name from emp_qualification_subject where sub_id=a.sub_id) as Subject,
                                                                                                                                                                                                           OBTAINED_MARKS,
                                                                                                                                                                                                           TOTAL_MARKS,
                                                                                                                                                                                                    round(obtained_marks/total_marks*100) as Per,
                                                                                                                                                                                                    CGPA,
                                                                                                                                                                                                           BOARD_UNIVERSITY,
                                                                                                                                                                                                           PASSING_YEAR,
                                                                                                                                                                                                           RESULT_STATUS
                                                                                                                                                                                                      from INQUIRY_ACADEMIC_DETAIL a
                                                                                                                                                                                                    where lower(student_email)=lower('" .
                                                $row->student_email .
                                                "')
                                                                                                                                                                                                    order by sno",
                                        );
                                        ?>
                                        @foreach ($qualifications as $qualification)
                                            <tr id="grid_row_1" data-row_id="1">
                                                <td>
                                                    <a onclick="removeRow(this);" title="Remove" style="height:30px"
                                                        class="btn btn-xs btn-danger"
                                                        href="javascript:void(0);">Remove</a>
                                                    {{--                                                                                 <a id="btnAddGrid" title="Add" style="height:30px" class="btn btn-xs btn-success" href="javascript:void(0);"><i data-feather="plus"></i></a> --> --}}
                                                </td>
                                                <?php
                                                $qualif = DB::select("select qualification,qualification_id
                                                                                                                                                                                                from emp_qualification
                                                                                                                                                                                                --where qualification_id in (select qualification_id from program_eligibility_crieteria where QUALIFICATION_ID !=101)
                                                                                                                                                                                                where qualification_id in (select qualification_id from program_eligibility_crieteria where qualification_id not in (101,47))
                                                                                                                                                                                                or qualification_id in (3,89,90,120)
                                                                                                                                                                                                order by decode(qualification_type,'Matric',1,'Intermediate',2,3,'Associate Degree Program',4),upper(qualification)");
                                                ?>
                                                <td>
                                                    <select class="custom-select form-control " required
                                                        id="qualifications_1" name="student_detail[1][qualifications]"->
                                                        <option value="" selected="selected"></option>
                                                        <option>select</option>
                                                        @foreach ($qualif as $accounts)
                                                            {{--                                                <option value="{{$accounts->qualification_id}}">{{$accounts->qualification}}</option> --}}
                                                            <option value="{{ $accounts->qualification_id }}"
                                                                {{ $accounts->qualification_id == $qualification->qualification_id ? 'Selected' : '' }}>
                                                                {{ $accounts->qualification }}</option>
                                                        @endforeach
                                                    </select>

                                                </td>
                                                <td>
                                                    <select class="custom-select form-control " required id="subject_1"
                                                        name="student_detail[1][subject]"->
                                                        <option value="" selected="selected"></option>
                                                        <option>select</option>
                                                        @foreach ($subject as $accounts)
                                                            {{--                                                <option value="{{$accounts->qualification_id}}">{{$accounts->qualification}}</option> --}}
                                                            <option value="{{ $accounts->sub_id }}"
                                                                {{ $accounts->sub_id == $qualification->sub_id ? 'Selected' : '' }}>
                                                                {{ $accounts->sub_name }}</option>
                                                        @endforeach
                                                    </select>

                                                </td>
                                                {{--                                    <td> --}}
                                                {{--                                        <input style="min-width: 160px;" type="text" --}}
                                                {{--                                               class="form-control fpDecimal" --}}
                                                {{--                                               name="student_detail[1][subject]" --}}
                                                {{--                                               id="subject_1" value="{{$qualification->subject}}"/> --}}
                                                {{--                                    </td> --}}
                                                <td>
                                                    <input style="min-width:50px;" type="number"
                                                        class="form-control fpDecimal"
                                                        name="student_detail[1][obtained_marks]" id="obtained_marks_1"
                                                        value="{{ $qualification->obtained_marks }}" />
                                                </td>
                                                <td>
                                                    <input style="min-width: 50px;" type="number"
                                                        class="form-control fpDecimal"
                                                        name="student_detail[1][total_marks]" id="total_marks_1"
                                                        value="{{ $qualification->total_marks }}" />
                                                </td>
                                                {{--                                    <td> --}}
                                                {{--                                        <input style="min-width: 40px;" type="number" --}}
                                                {{--                                               class="form-control fpDecimal" --}}
                                                {{--                                               name="student_detail[1][per]" --}}
                                                {{--                                               id="per_1" readonly value="{{$qualification->per}}"/> --}}
                                                {{--                                    </td> --}}
                                                <td>
                                                    <input style="min-width: 40px;" type="text"
                                                        class="form-control fpDecimal" name="student_detail[1][cgpa]"
                                                        id="cgpa_1" value="{{ $qualification->cgpa }}" />
                                                </td>
                                                <td>
                                                    <input style="min-width: 250px;" type="text"
                                                        class="form-control fpDecimal" name="student_detail[1][board]"
                                                        id="board_1" value="{{ $qualification->board_university }}" />
                                                </td>

                                                <td>
                                                    <input style="min-width: 100px;" type="number"
                                                        class="form-control fpDecimal"
                                                        name="student_detail[1][passing_year]" id="passing_year_1"
                                                        value="{{ $qualification->passing_year }}" />
                                                </td>
                                                <td>
                                                    <input style="min-width: 100px;" type="text"
                                                        class="form-control fpDecimal" name="student_detail[1][status]"
                                                        id="status_1" value="{{ $qualification->result_status }}" />
                                                </td>



                                                <td>
                                                    <a onclick="removeRow(this);" title="Remove" style="height:30px"
                                                        class="btn btn-xs btn-danger"
                                                        href="javascript:void(0);">Remove</a>
                                                    <!-- <a id="btnAddGrid" title="Add" style="height:30px" class="btn btn-xs btn-success" href="javascript:void(0);"><i data-feather="plus"></i></a> -->
                                                </td>
                                            </tr>
                                        @endforeach
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="col-md-4"></div>
                        <div class="col-md-4"></div>
                        <div class="col-md-4" style="margin-left: 76rem;">
                            <div class='input-group' style="margin-top: 3px;">
                                {{--                                        <input type="hidden" name="summerizeReport" value="summerizeReport"> --}}
                                <button type="submit" id="btn_loading" name="submit"
                                    class="btn btn-primary mb-2 d-lg-block m-l-15">
                                    <i class="fa fa-plus-circle"></i>Submit
                                </button>
                            </div>

                        </div>
                    </form>
                </div>

                {{-- <div class="modal-footer">
                <button type="button" class="addrowbtn delete-row">Delete Checked Row</button>
                <button type="button" class="addrowbtn add-row">Add Row</button>
                <div style="margin-left: 890px;">
                <button type="button" class="closebtn" data-dismiss="modal">Close</button>
                <button type="button" class="applychangesbtn">Apply changes</button>
            </div>
        </div> --}}
            </div>
        </div>
    </div>
    {{-- ***************************************************************************** --}}
    {{--    ******************************************************************* --}}




    {{--    ******************************************************* --}}














@endsection


@section('script')

    @if (isset($show_all_view))
        @if ($show_all_view == true)
            <script>
                $('.t-Body-title').show();
                $('.profiledata').show();
            </script>
        @endif
    @endif
    <script src="{{ asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script>

    <!-- start - This is for export functionality only -->
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>
    {{--    <!-- end - This is for export functionality only --> --}}

    <script>
        $(document).ready(function() {
            // responsive table

            $('#example23').DataTable({
                responsive: true,
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass(
                'btn btn-primary mr-1');
        });
    </script>

    <script>
        $(document).ready(function() {
            // responsive table

            $('#example24').DataTable({
                responsive: true,
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass(
                'btn btn-primary mr-1');
        });
    </script>
    <script>
        $(document).ready(function() {
            // responsive table

            $('#example25').DataTable({
                responsive: true,
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass(
                'btn btn-primary mr-1');
        });
    </script>
    <script>
        $(document).ready(function() {
            // responsive table

            $('#example26').DataTable({
                responsive: true,
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass(
                'btn btn-primary mr-1');
        });
    </script>
    <script>
        $(document).ready(function() {
            // responsive table

            $('#example27').DataTable({
                responsive: true,
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass(
                'btn btn-primary mr-1');
        });
    </script>
    <script>
        $(document).ready(function() {
            // responsive table

            $('#example28').DataTable({
                responsive: true,
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass(
                'btn btn-primary mr-1');
        });
    </script>
    <script>
        $(document).ready(function() {
            // responsive table

            $('#example29').DataTable({
                responsive: true,
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass(
                'btn btn-primary mr-1');
        });
    </script>
    <script>
        $(document).ready(function() {
            // responsive table

            $('#example30').DataTable({
                responsive: true,
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass(
                'btn btn-primary mr-1');
        });
    </script>
    <script>
        $(document).ready(function() {
            // responsive table

            $('#example32').DataTable({
                responsive: true,
                dom: 'Bfrtip',
                filter: false,
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass(
                'btn btn-primary mr-1');
        });
    </script>
    <script>
        $(document).ready(function() {

            $('.modalbtnstyle').click(function(e) {

                e.preventDefault();

                var offer_no = $(this).attr('data-id');

                var student_id = $('#search_student').val();


                $.ajax({

                    url: "{{ route('studentcenter-studentexam-obe-detail') }}",

                    type: "GET",

                    data: {

                        offer_no: offer_no,

                        student_id: student_id

                    },

                    success: function(data) {

                        $('.attendance_detail_body').empty().append(data.obe_detail_list);

                        $('#AttendancedetailModal').modal('show');

                    }

                })


            });

        });
    </script>
    <script>
        $('#midterm_admitcard_tab').show();

        function openCity(evt, cityName) {
            var i, tabcontent, tablinks;
            tabcontent = document.getElementsByClassName("tabcontent");
            for (i = 0; i < tabcontent.length; i++) {
                tabcontent[i].style.display = "none";
            }
            tablinks = document.getElementsByClassName("tablinks");
            for (i = 0; i < tablinks.length; i++) {
                tablinks[i].className = tablinks[i].className.replace(" active2", "");
                tablinks[i].className = tablinks[i].className.replace(" active", "");
            }
            document.getElementById(cityName).style.display = "block";
            evt.currentTarget.className += " active";
        }
    </script>
    <script>
        var $grid_row = size = jQuery('#tbl_posts >tbody >tr').length + 2;

        $(document).on('click', '#btnAddGrid', function() {
            $html = '';
            $html += '<tr id="grid_row_' + $grid_row + '" data-row_id="' + $grid_row + '">';
            $html +=
                '<td><a onclick="removeRow(this);" title="Remove" class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a></td>';
            $html += '</td>';
            $html += '<td style="min-width: 150px;">';
            $html += '<div class="">';
            $html +=
                '<select style="min-width: 150px;" onchange="GetFee(this);" class="form-control" id="qualifications_' +
                $grid_row + '"  data-row_id="' + $grid_row + '"    name="student_detail[' + $grid_row +
                '][qualifications]" required>';
            $html += '<option></option>';
            @foreach ($qualif as $qualifs)
                $html +=
                    '<option value="{{ $qualifs->qualification_id }}">{{ $qualifs->qualification }} </option>';
                // });
            @endforeach
            $html += '</select>';
            $html += '</div>';
            $html += '</td>';
            // $html += '<td>';
            // $html += '<input  style="min-width: 100px;" type="text" class="form-control fPDecimal" name="student_detail[' + $grid_row + '][qualifications]" id="qualifications_' + $grid_row + '" value="" />';
            // $html += '</td>';
            $html += '<td style="min-width: 150px;">';
            $html += '<div class="">';
            $html +=
                '<select style="min-width: 150px;" onchange="GetFee(this);" class="form-control" id="subject_' +
                $grid_row + '"  data-row_id="' + $grid_row + '"    name="student_detail[' + $grid_row +
                '][subject]" required>';
            $html += '<option></option>';
            @foreach ($subject as $accounts)
                $html += '<option value="{{ $accounts->sub_id }}">{{ $accounts->sub_name }} </option>';
                // });
            @endforeach
            $html += '</select>';
            $html += '</div>';
            $html += '</td>';
            $html += '<td>';
            $html +=
                '<input  style="min-width: 100px;" type="number" class="form-control fPDecimal" name="student_detail[' +
                $grid_row + '][obtained_marks]" id="obtained_marks_' + $grid_row + '" value="" />';
            $html += '</td>';
            $html += '<td>';
            $html +=
                '<input  style="min-width: 100px;" type="number" class="form-control fPDecimal" name="student_detail[' +
                $grid_row + '][total_marks]" id="total_marks_' + $grid_row + '" value="" />';
            $html += '</td>';
            // $html += '<td>';
            // $html += '<input  style="min-width: 100px;" type="number" class="form-control fPDecimal" name="student_detail[' + $grid_row + '][per]" id="per_' + $grid_row + '" value="" />';
            // $html += '</td>';
            $html += '<td>';
            $html +=
                '<input  style="min-width: 100px;" type="text" class="form-control fPDecimal" name="student_detail[' +
                $grid_row + '][cgpa]" id="cgpa_' + $grid_row + '" value="" />';
            $html += '</td>';
            $html += '<td>';
            $html +=
                '<input  style="min-width: 100px;" type="text" class="form-control fPDecimal" name="student_detail[' +
                $grid_row + '][board]" id="board_' + $grid_row + '" value="" />';
            $html += '</td>';
            $html += '<td>';
            $html +=
                '<input  style="min-width: 100px;" type="number" class="form-control fPDecimal" name="student_detail[' +
                $grid_row + '][passing_year]" id="passing_year_' + $grid_row + '" value="" />';
            $html += '</td>';
            $html += '<td>';
            $html +=
                '<input  style="min-width: 100px;" type="text" class="form-control fPDecimal" name="student_detail[' +
                $grid_row + '][status]" id="status_' + $grid_row + '" value="" />';
            $html += '</td>';

            // $html += '<td>';
            // $html += '<input  style="min-width: 100px;" type="text" class="form-control fPDecimal" name="student_detail[' + $grid_row + '][from_month]" id="from_month_' + $grid_row + '" value="" />';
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
    <script src="{{ asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('/public/assets/node_modules/popper/popper.min.js') }}"></script>
    <script src="{{ asset('/public/assets/node_modules/bootstrap/dist/js/bootstrap.min.js') }}"></script>


    <script src="{{ asset('public/assets/node_modules/popper/popper.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/bootstrap/dist/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/clockpicker/dist/jquery-clockpicker.min.js') }}"></script>

    <script src="{{ asset('public/assets/node_modules/icheck/icheck.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/icheck/icheck.init.js') }}"></script>

    <script src="{{ asset('public/assets/node_modules/moment/moment.js') }}"></script>
    <script
        src="{{ asset('public/assets/node_modules/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js') }}">
    </script>
    <!-- Clock Plugin JavaScript -->
    <script src="{{ asset('public/assets/node_modules/clockpicker/dist/jquery-clockpicker.min.js') }}"></script>

    <!-- Date Picker Plugin JavaScript -->
    <script src="{{ asset('public/assets/node_modules/bootstrap-datepicker/bootstrap-datepicker.min.js') }}"></script>
    <!-- Date range Plugin JavaScript -->
    <script src="{{ asset('public/assets/node_modules/timepicker/bootstrap-timepicker.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/bootstrap-daterangepicker/daterangepicker.js') }}"></script>
    <script>
        // MAterial Date picker
        $('#mdate').bootstrapMaterialDatePicker({
            weekStart: 0,
            time: false
        });
        $('#date-format').bootstrapMaterialDatePicker({
            format: 'dddd DD MMMM YYYY - HH:mm'
        });
        $('#min-date').bootstrapMaterialDatePicker({
            format: 'DD/MM/YYYY HH:mm',
            minDate: new Date()
        });


        $(document).ready(function() {
            {{-- $(".singledate1").datepicker({ --}}
            {{--    dateFormat: 'dd-mm-yy', --}}


            {{-- }).datepicker("setDate", '<?= $prevous ?>'); --}}

            {{-- $( ".singledate2" ).datepicker({ dateFormat: 'dd-mm-yy' }).datepicker("setDate", '<?= date('m-d-Y') ?>'); --}}

            $('.singledate1').daterangepicker({

                singleDatePicker: true,
                showDropdowns: true,
                dateFormat: 'dd-mm-yy'

            });


            $('.singledate2').daterangepicker({

                singleDatePicker: true,
                showDropdowns: true
            });


            $('.clockpicker').clockpicker({
                donetext: 'Done',


            }).find('input').change(function() {
                console.log(this.value);
            });

        });
    </script>
@endsection
