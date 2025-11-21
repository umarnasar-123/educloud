@extends('layout.main')
@section('title', 'Balance Limit Permission')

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
            border-bottom: none;
            padding-bottom: 5px;
            margin-bottom: 5px;
            color: #020406;
            font-size: 20px;
            font-weight: 300 !important;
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

        input:hover {
            background-color: white !important;
            border: 1px solid #0076df !important;
        }

        input:focus {
            background-color: white !important;
            border: 1px solid #0076df !important;
        }

        .t-Button {
            border: none;
            color: #0076df;
            font-size: 0.8rem;
            line-height: 1.6rem;
            padding: 0.1rem 0.6rem;
            font-weight: 500;
        }

        .t-Button:hover {
            text-decoration: underline;
        }

        Button:focus {
            outline: 0 !important;
        }

        .t-Report-cell,
        .t-Report-colHead {
            border: 1px solid #e6e6e6;
            padding: 8px 12px;
            font-size: 0.8rem;
        }

        .t-Report-colHead {
            border: 1px solid #e6e6e6;
            font-weight: 600;
        }

        .t-Report-colHead2 {
            border: 1px solid #e6e6e6;
            padding: 8px 14px;
            font-weight: 500;
        }

        table {
            width: 100%;
        }

        .select2 .selection {
            font-size: 12px;
            font-weight: 400;
        }

        .select2-results__option {
            font-size: 12px;
            font-weight: 400;
        }

        /* *** WIZARD *** */
        #empForm-t-0 .step,
        #empForm-t-1 .step,
        #empForm-t-2 .step,
        #empForm-t-3 .step,
        #empForm-t-4 .step,
        #empForm-t-5 .step,
        #empForm-t-6 .step {
            text-indent: -9999px;
            line-height: 0;
            /* Collapse the original line */
        }

        #empForm-t-0 .step:after {
            content: 'General Info';
            text-indent: 0;
            display: block;
            line-height: initial;
        }

        #empForm-t-1 .step:after {
            content: 'Other Info';
            text-indent: 0;
            display: block;
            line-height: initial;
        }

        #empForm-t-2 .step:after {
            content: 'Guardian Info';
            text-indent: 0;
            display: block;
            line-height: initial;
        }

        #empForm-t-3 .step:after {
            content: 'Admission Status';
            text-indent: 0;
            display: block;
            line-height: initial;
        }

        #empForm-t-4 .step:after {
            content: 'Academic Detail';
            text-indent: 0;
            display: block;
            line-height: initial;
        }

        #empForm-t-5 .step:after {
            content: 'Student Scanned Documents';
            text-indent: 0;
            display: block;
            line-height: initial;
        }

        .wizard-content .wizard.wizard-circle>.steps .step {
            width: 218px;
            font-weight: 500;
            height: 39px;
            line-height: 7px !important;
            border: 3px solid #F3F3F3;
            font-size: 0.8rem;
            border-radius: unset;
        }

        .steps ul {
            margin-left: -73px !important;
        }

        /* *** WIZARD *** */
        .searchstudentclass {
            margin-bottom: 0px;
            margin-top: 19px;
            margin-left: 21px;
        }

        .t-Body-title {
            display: none;
            background: white;
            padding-top: 10px;
            padding-bottom: 2px;
            margin-top: 12px;
        }

        .profiledata {
            display: none;
        }

        .nostdrecord {
            color: red;
            font-size: 15px;
            padding: 11px;
            margin-left: 44px;
        }

        .std-card {
            color: #01c0c8;
            font-size: 28px;
            font-weight: 400;
        }

        .std-name {
            color: maroon;
            padding: 0px;
            font-size: 16px;
        }
    </style>

    {{--    <div class="row page-titles"> --}}
    {{--        <div class="col-md-6 align-self-center"> --}}
    {{--        </div> --}}
    {{--        <div class="col-md-6 align-self-center text-right"> --}}
    {{--            <div class="d-flex justify-content-end align-items-center"> --}}
    {{--                <ol class="breadcrumb"> --}}
    {{--                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li> --}}
    {{--                    <li class="breadcrumb-item">Balance Limit Permission</li> --}}
    {{--                </ol> --}}
    {{--            </div> --}}
    {{--        </div> --}}
    {{--    </div> --}}

    <div class="container-fluid" style="background-color: white;margin-top: -10px;">
        <div class="row page-titles">
            <div class="col-md-5 align-self-center">
                <h4 class="text-themecolor">@yield('title')</h4>
            </div>
            <div class="col-md-7 align-self-center text-right">
                <div class="d-flex justify-content-end align-items-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">@yield('title')</li>
                    </ol>
                    {{--                    <button type="button" class="btn btn-info d-none d-lg-block m-l-15"><i class="fa fa-plus-circle"></i> Create New</button> --}}
                </div>
            </div>
        </div>
    </div>

    <div class="row">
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

    <div class="row" style="margin-top: 0.5rem;">
        <div class="col-12">
            <div class="card">
                <div class="card-body" style="background: #eeeeee;">
                    <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
                        <tbody>
                            <tr style="border-bottom: 1px solid #CCC;">
                                <td>
                                    <h4 class="card-title heading-blue">Balance Limit Permission</h4>
                                    <span style="text-align: justify;color: maroon;margin-top: -5px;">
                                        This page is used to
                                        allow the student to register courses without clearing previous semester
                                        dues.</span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    {{-- Student Info Form --}}
                    <form action="{{ route('student-grantpermission-offertype') }}" method="GET">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group searchstudentclass">
                                    {{--                                    <input type="text" value="{{$student_id}}"> --}}
                                    <input type="text" class="form-control inquiry_id_check keyupupperinput"
                                        id="search_student" name="search_student" placeholder="Search Student by ID"
                                        value="{{ isset($student_id) ? $student_id : '' }}" autocomplete="off"
                                        pattern="^[0-9-( )]+$">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <button type="submit" name="submitbtn" value="submitbtn" class="btn btn-clr"
                                    style="margin-top: 22px;">Search</button>
                            </div>

                        </div>
                    </form>
                    {{-- Student Info Form --}}

                    {{-- Student Info --}}
                    <div class="t-Body-title" id="t_Body_title" style="top: 88px;">
                        <div class="t-TabsRegion t-TabsRegion-mod--pill apex-tabs-region js-apex-region"
                            id="R1570039132247568055">
                            <table width="100%">
                                <tbody>
                                    <tr>
                                        <td style="width:10%;">
                                            @php
                                                if (isset($student_id)) {
                                                    $student_picture = DB::table('students_pictures')
                                                        ->where('student_id', $student_id)
                                                        ->first();
                                                }
                                            @endphp
                                            @if (isset($student_picture))
                                                <img src="data:image/png;base64,{{ chunk_split(base64_encode($student_picture->pic)) }}"
                                                    height="100" width="100"
                                                    style="border: 4px solid #CCC;-webkit-border-radius: 50%;">
                                            @else
                                                <img style="border: 4px solid #CCC; -moz-border-radius: 4px; -webkit-border-radius: 4px;"
                                                    src="http://cms.hamdard.edu.pk:8080/apex/r/erasoft/700/files/static/v40/blankpic.png"
                                                    height="85" width="85" alt="Student picture is missing"
                                                    title="Pic">
                                            @endif
                                        </td>
                                        <td>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>
                                                            <div class="std-card">
                                                                @if (isset($data->student_name))
                                                                    <b>
                                                                        {{ $data->student_name }}
                                                                        @if ($data->gender == 'Male')
                                                                            S/O {{ $data->father_name }}
                                                                        @elseif($data->gender == 'Female')
                                                                            D/O {{ $data->father_name }}
                                                                        @else
                                                                            S/D O {{ $data->father_name }}
                                                                        @endif
                                                                    </b>
                                                                @endif
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td class="std-name">
                                                            @php
                                                                if (isset($data->class_code_id)) {
                                                                    $get_class_code_data = DB::table('main_class_codes')
                                                                        ->where('class_code_id', $data->class_code_id)
                                                                        ->first();

                                                                    if (isset($get_class_code_data)) {
                                                                        $class_code_id =
                                                                            $get_class_code_data->class_code_id;
                                                                        $class_code = $get_class_code_data->class_code;
                                                                        $semester_id =
                                                                            $get_class_code_data->semester_id;
                                                                        $project_id = $get_class_code_data->project_id;
                                                                    } else {
                                                                        $class_code = '';
                                                                        $semester_id = '';
                                                                        $class_code_id = '';
                                                                    }
                                                                    $get_semester = DB::table('semesters')
                                                                        ->where('semester_id', $semester_id)
                                                                        ->first();
                                                                    $get_project = DB::table('projects')
                                                                        ->where('project_id', $project_id)
                                                                        ->first();
                                                                }
                                                            @endphp
                                                            <div align="left">
                                                                <b>{{ isset($class_code) ? $class_code : '' }}
                                                                    @if (isset($get_semester))
                                                                        ({{ $get_semester->semester_name }})
                                                                    @else
                                                                    @endif

                                                                    @php
                                                                        $get_faculty = DB::table(
                                                                            'all_student_active_vl',
                                                                        )
                                                                            ->where('student_id', $student_id)
                                                                            ->first();
                                                                        if (isset($get_faculty)) {
                                                                            $faculty_id = $get_faculty->faculty_id;
                                                                            $get_faculty_data = DB::table('faculties')
                                                                                ->where('faculty_id', $faculty_id)
                                                                                ->first();
                                                                            $faculty_name = $get_faculty_data->faculty;
                                                                        } else {
                                                                            $faculty_name = '';
                                                                        }

                                                                    @endphp

                                                                    - {{ isset($class_code_id) ? $class_code_id : '' }} -
                                                                    {{ isset($get_project->project) ? $get_project->project : '' }}
                                                                    - {{ $faculty_name }}
                                                                </b>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td class="std-name">
                                                            <div align="left">
                                                                <b>{{ isset($data->admission_status) ? $data->admission_status : '' }}
                                                                    ({{ isset($data->status) ? $data->status : '' }})
                                                                    Hostel
                                                                    ({{ isset($data->hostel_status) ? $data->hostel_status : '' }}
                                                                    {{ isset($data->hostel_dropped_date) ? date('d-M-Y', strtotime($data->hostel_dropped_date)) : '' }})
                                                                    Transport
                                                                    ({{ isset($data->transport_status) ? $data->transport_status : '' }}
                                                                    {{ isset($data->transport_dropped_date) ? date('d-M-Y', strtotime($data->transport_dropped_date)) : '' }})</b>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>

                            <div class="t-TabsRegion-items" style="min-height: 0px;">
                                <div class="apex-rds-slider">
                                    <div class="apex-rds-hover left" style="display: none;"><a> <span
                                                class="a-Icon icon-left-chevron"></span> </a></div>
                                    <div class="apex-rds-hover right" style="display: none;"><a> <span
                                                class="a-Icon icon-right-chevron"></span> </a></div>
                                </div>
                                <ul class="t-Tabs t-Tabs--pill a-Tabs" role="tablist"
                                    style="white-space: nowrap; overflow-x: hidden;"></ul>

                            </div>
                        </div>
                    </div>
                    {{-- Student Info --}}
                </div>
            </div>
        </div>
    </div>
    {{-- No Record Error Message --}}
    @if (isset($show_all_view))
        @if ($show_all_view == false && $search_message == false)
            <div class="nostdrecord">
                Student Not Found
            </div>
        @endif
    @endif
    {{-- No Record Error Message --}}

    <div class="col-md-12 profiledata">
        <div class="card wizard-content">
            <div class="card-body" style="background: #fff;">
                <form action="{{ route('student-grantpermission-blnc-insert') }}" id="empForm"
                    class="validation-wizard wizard-circle" method="post" enctype="multipart/form-data">
                    @csrf
                    @if (isset($student_id))
                        <input type="hidden" name="student_id" value="{{ $student_id }}">
                    @endif
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="wlastName2">Allow Reason<span class="requiredstarcolor">*</span></label>
                                <input type="text" class="form-control required check_validation_upper_inputs"
                                    id="" name="alllow_reason" value="">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="wlastName2" id="type1">Offer Type <span
                                        class="requiredstarcolor">*</span></label>
                                <select name="type1" id=""
                                    class="form-control required check_validation_upper_inputs">
                                    @foreach ($blnc_view as $blnc_views)
                                        <option value="{{ $blnc_views->type1 }}">{{ $blnc_views->type1 }}</option>
                                        {{--                                        <option value="P" {{($val->attendance_status === 'P') ? 'Selected' : ''}}>P</option> --}}
                                        {{--                                                    <input type="text" class="form-control" name="" value="{{$val->attendance_status}}"> --}}
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-md-4" style="margin-top: 1rem;">
                            <div class="form-group">
                                <button type="submit" name="submitbtn" value="submitbtn" class="btn btn-clr m-lg-2">
                                    Give Balance Limit Permission
                                </button>
                                {{--                                <input type="submit" class="btn " style="background: #03a9f3;color: white;" name="submit" value="Give Pre Requisite Limit Permission"> --}}
                            </div>
                        </div>

                    </div>
                </form>
            </div>

        </div>
    </div>
    {{--        </div> --}}
    {{--        ************************************************************* --}}
    <div class="col-md-12 profiledata">
        <div class="card wizard-content">
            <div class="card-body" style="background: #fff;">
                <div class="table-responsive">
                    @if ($existing_limit != null)
                        <table class="table primary-table">

                            <thead class="bg-success text-white">
                                <tr>
                                    <th>Allow Date</th>
                                    {{--                                                    <th>Student Id</th> --}}
                                    <th>Offer Type</th>
                                    {{--                                                    <th>Time</th> --}}
                                    <th>CrHrs</th>
                                    <th>Allow Reason</th>
                                    <th>Allow By</th>
                                    <th>Delete</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($existing_limit as $val)
                                    <tr>
                                        <td>{{ $val->allow_date }}</td>
                                        <td>{{ $val->offer_type }}</td>
                                        <td>{{ $val->reg_crhrs }}</td>
                                        {{--                                                        {{$offer_type}} --}}
                                        <td>{{ $val->allow_reason }}</td>
                                        <td>{{ $val->allow_by }}</td>
                                        <form method="get" action="{{ route('sfc-balance-delete') }}"
                                            enctype='multipart/form-data'>
                                            @csrf
                                            <input type="hidden" name="student_id" value="{{ $student_id }}">
                                            <input type="hidden" name="offer_no" value="{{ $val->offer_type }}">
                                            {{--                                                            <input type="hidden" name="attendance_date" value="{{$val->attendance_date}}"> --}}
                                            <td><input type="submit" style="background-color: #fb9678"
                                                    class="btn btn-flickr" value="Delete"></td>
                                        </form>
                                    </tr>
                                @endforeach
                            @else
                                <h6 style="color:red;">No Record Found</h6>
                    @endif
                    </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>


    {{--    ***************************************************************** --}}
    </div>
    {{-- </form> --}}

@endsection


@section('script')
    <script src="{{ asset('public/assets/node_modules/wizard/jquery.steps.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/wizard/jquery.validate.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/sweetalert2/dist/sweetalert2.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/dropify/dist/js/dropify.min.js') }}"></script>

    <script src="{{ asset('public/assets/node_modules/inputmask/dist/min/jquery.inputmask.bundle.min.js') }}"></script>

    @if (isset($show_all_view))
        @if ($show_all_view == true)
            <script>
                $('.t-Body-title').show();
                $('.profiledata').show();
            </script>
        @endif
    @endif
    <script>
        $(document).ready(function() {

            $(".steps ul li:not(:first-child)").removeClass("disabled");
            $(".steps ul li:not(:first-child)").addClass("done");

            $(".international-inputmask").inputmask("+9(999)999-9999"),

                // Basic
                $('.dropify').dropify();

            //Disable previous days
            var dtToday = new Date();

            var month = dtToday.getMonth() + 1;
            var day = dtToday.getDate();
            var year = dtToday.getFullYear();
            if (month < 10)
                month = '0' + month.toString();
            if (day < 10)
                day = '0' + day.toString();

            var maxDate = year + '-' + month + '-' + day;

            //alert(maxDate);
            $('#startDate').attr('min', maxDate);
            $('#endDate').attr('min', maxDate);

        });

        // var form = $(".validation-wizard").show();
        //
        // $(".validation-wizard").steps({
        //     headerTag: "h6",
        //     bodyTag: "section",
        //     transitionEffect: "fade",
        //     titleTemplate: '<span class="step">#index#</span> #title#',
        //     labels: {
        //         finish: "Submit"
        //     },
        //     onStepChanging: function(event, currentIndex, newIndex) {
        //         return currentIndex > newIndex || !(3 === newIndex && Number($("#age-2").val()) < 18) && (
        //             currentIndex < newIndex && (form.find(".body:eq(" + newIndex + ") label.error")
        //                 .remove(), form.find(".body:eq(" + newIndex + ") .error").removeClass("error")),
        //                 form
        //                     .validate().settings.ignore = ":disabled,:hidden", form.valid())
        //     },
        //     onFinishing: function(event, currentIndex) {
        //         return form.validate().settings.ignore = ":disabled", form.valid()
        //     },
        //     onFinished: function(event, currentIndex) {
        //         //Swal.fire("Form Submitted!", "Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed lorem erat eleifend ex semper, lobortis purus sed.");
        //         $("#empForm").submit();
        //     }
        // }), $(".validation-wizard").validate({
        //     ignore: "input[type=hidden]",
        //     errorClass: "text-danger",
        //     successClass: "text-success",
        //     highlight: function(element, errorClass) {
        //         $(element).removeClass(errorClass)
        //     },
        //     unhighlight: function(element, errorClass) {
        //         $(element).removeClass(errorClass)
        //     },
        //     errorPlacement: function(error, element) {
        //         error.insertAfter(element)
        //     },
        //     rules: {
        //         email: {
        //             email: !0
        //         }
        //     }
        // })

        $("#searchBtn").click(function() {
            var searchInput = $("#search").val();

            if (searchInput.length > 2) {
                $("#searchEmpForm").submit();
            } else {
                $("#searchError").html('Type minimum 3 characters.');
            }
        });

        // Check Validation

        $(document).ready(function() {
            $(".alert-success").delay(2000).slideUp(300);
        });
    </script>
    @if (isset($_GET['academic_detail_tab']))
        <script>
            $(document).ready(function() {

                // setTimeout(function() {
                $("#empForm-t-4").click();
                // }, 100);

            });
        </script>
    @endif
    {{-- Ajax  Start --}}
    <script type="text/javascript">
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $(document).ready(function() {
            //Get Get Program by projectid

            $('.getprogrambyprojectid').on('change', function(e) {
                var project_id = $(this).val();
                $.ajax({
                    url: "{{ route('get-program-by-projectid') }}",
                    type: "POST",
                    data: {
                        project_id: project_id
                    },
                    success: function(data) {
                        $('.getsemesterclassbyprogramid').empty();
                        $('.getclasscodebysemesterclassid').empty();
                        $('.showclasscodes').empty();
                        $('.getsemesterclassbyprogramid').append(
                            '<option value="">Select</option>');
                        $('.getclasscodebysemesterclassid').append(
                            '<option value="">Select</option>');
                        $('.showclasscodes').append('<option value="">Select</option>');
                        $.each(data.programs_list, function(index, programs) {
                            $('.getsemesterclassbyprogramid').append('<option value="' +
                                programs.program_id + '">' + programs
                                .program_short_name + '</option>');
                        })
                    }
                })
            });

            // Get Semester Class By programid
            $('.getsemesterclassbyprogramid').on('change', function(e) {
                var program_id = $(this).val();
                var project_id = $('.getprogrambyprojectid').val();
                $.ajax({
                    url: "{{ route('get-semesterclass-by-programid') }}",
                    type: "POST",
                    data: {
                        project_id: project_id,
                        program_id: program_id
                    },
                    success: function(data) {
                        $('.getclasscodebysemesterclassid').empty();
                        $('.showclasscodes').empty();
                        $('.getclasscodebysemesterclassid').append(
                            '<option value="">Select</option>');
                        $('.showclasscodes').append('<option value="">Select</option>');
                        $.each(data.semesters_list, function(index, semesters) {
                            $('.getclasscodebysemesterclassid').append(
                                '<option value="' + semesters.semester_id + '">' +
                                semesters.semester_name + '</option>');
                        })
                    }
                })
            });

            // Get Class Code By SemesterClass
            $('.getclasscodebysemesterclassid').on('change', function(e) {

                var project_id = $('.getprogrambyprojectid').val();
                var program_id = $('.getsemesterclassbyprogramid').val();
                var semester_id = $(this).val();

                $.ajax({
                    url: "{{ route('get-classcode-by-semesterclass') }}",
                    type: "POST",
                    data: {
                        project_id: project_id,
                        program_id: program_id,
                        semester_id: semester_id
                    },
                    success: function(data) {
                        $('.showclasscodes').empty();
                        $('.showclasscodes').append('<option value="">Select</option>');
                        $.each(data.classcodes_list, function(index, classcodes) {
                            $('.showclasscodes').append('<option value="' + classcodes
                                .class_code_id + '">' + classcodes.class_code +
                                '</option>');
                        })
                    }
                })
            });
        });
    </script>
    {{-- Ajax  End --}}

@endsection
