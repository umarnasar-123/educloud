<!DOCTYPE html>
<html lang="en">

<head>
    <title>EXAM ASSESSMENT REPORT</title>
<link rel="icon" type="image/png" sizes="16x16" href="{{asset('/public/public/assets/images/favicon.png')}}">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css"
        crossorigin="anonymous">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.2/html2pdf.bundle.js"></script>

</head>

<body>
    <style>
        body {
            margin: 0;
            font-family: Roboto, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol", "Noto Color Emoji";
            font-size: .8125rem;
            font-weight: 400;
            line-height: 1.5385;
            color: #333;
            text-align: left;
            background-color: #eee;
            border: none;
        }

        .mt-50 {
            margin-top: 50px
        }

        .mb-50 {
            margin-bottom: 50px
        }

        .card {
            position: relative;
            display: -ms-flexbox;
            display: flex;
            -ms-flex-direction: column;
            flex-direction: column;
            min-width: 0;
            word-wrap: break-word;
            background-color: #fff;
            background-clip: border-box;
            /* border: 1px solid rgba(0, 0, 0, .125); */
            /* border-radius: .1875rem */
        }

        .card-img-actions {
            position: relative
        }

        .card-body {
            -ms-flex: 1 1 auto;
            flex: 1 1 auto;
            padding: 1.25rem;
            text-align: center
        }

        .cbodypadding{
            padding: 1px 15px 23px 26px;
        }

        .card-title {
            margin-top: 10px;
            font-size: 17px
        }

        .invoice-color {
            color: red !important
        }

        .card-header {
            padding: .9375rem 1.25rem;
            margin-bottom: 0;
            background-color: rgba(0, 0, 0, .02);
            /* border-bottom: 1px solid rgba(0, 0, 0, .125) */
        }

        a {
            text-decoration: none !important
        }

        .btn-light {
            color: #333;
            background-color: #fafafa;
            /* border-color: #ddd */
        }

        .header-elements-inline {
            display: -ms-flexbox;
            display: flex;
            -ms-flex-align: center;
            align-items: center;
            -ms-flex-pack: justify;
            justify-content: space-between;
            -ms-flex-wrap: nowrap;
            flex-wrap: nowrap
        }

        @media (min-width: 768px) {
            .wmin-md-400 {
                min-width: 400px !important
            }
        }

        @media (min-width: 600px){

            .cbodypadding{
                padding: 1px 4px 23px 30px;

            }
        }
        .btn-primary {
            color: #fff;
            background-color: #2196f3
        }

        .btn-labeled>b {
            position: absolute;
            top: -1px;
            background-color: blue;
            display: block;
            line-height: 1;
            padding: .62503rem
        }

        /* My */
        .dateboxstyle {
            border: 1px solid black;
            padding-left: 4px;
            padding-right: 4px;
        }

        .user_front {
            width: 100%;margin: 0 auto 0 0px;
            display: none;
        }

        .user_down_pdf {
            width: 100%;margin: 0 auto 0 -11px;
        }
        .same_height div {
        line-height: 20px;
        }

        .same_height2 div {
        line-height: 20px;
        font-size: 10px;
        }

        /* My */
        /* Print  */
        @media print {

            .downloadbtn,
            .printbtn {
                display: none;
            }
            /* .user_front {
                width: 100%;margin: 0 auto 0 -8px;
            } */
        }

        table thead tr th {
            font-size: 9px;
        }

        table tbody tr td {
            font-size: 7px;
            font-weight: 700;
        }




        /* Print  */
    </style>
    <div class="container d-flex justify-content-center mt-50 mb-50">
        <div class="row">
            <div class="col-md-12 text-right mb-3">
                <button class="btn btn-primary downloadbtn" id="download">Download PDF</button>
                {{-- <button class="btn btn-secondary printbtn" onclick="window.print();">Print</button> --}}
            </div>
            <div class="col-md-12">
                <div class="card printdiv user_down_pdf" id="invoice">
                    <div class="asdasd">
                        <div class="col-md-12 text-center"><b><u>EXAM ASSESSMENT REPORT</u></b></div>
                        @php
                        $userinfo = session()->get('std_info');
                        $image_blob = \Illuminate\Support\Facades\DB::table('students_pictures')
                            ->where('student_id', $student_id)
                            ->first();
                        $data=DB::table('students_enrollment_report')->where('student_id',$student_id)->first();
                        @endphp
                        <div class="card-header bg-transparent header-elements-inline px-0 pt-0 pb-0">
                                {{-- <h6 class="card-title" style="font-weight: 700;margin-top: -31px;font-size: 15px;">
                                    <u>UNOFFICIAL ASSESSMENT REPORT</u>
                                    </h6> --}}
                            <div class="col-md-6" style="text-align: left;padding: 0px">
                                <img src="{{ url('/public/public/assets/images/payslip-logo.jpg') }}"
                                    style="width: 134px;float: left" alt="">
                                    <h6 style="margin-top: 41px;font-size: 12px">
                                        <b>HAMDARD UNIVERSITY</b> <br>
                                        {{ isset($data->project) ? $data->project : '' }} <br>
                                        {{ isset($data->faculty) ? $data->faculty : '' }} <br>
                                        {{ isset($data->program) ? $data->program : '' }}
                                    </h6>
                            </div>
                           <div class="col-md-3 text-left" style="padding: 0px;font-size: 12px">
                            <span><b>Enrollment No:</b> {{ isset($data->reg_no) ? $data->reg_no : '' }}</span> <br>
                            <span><b>Student ID:</b> {{ isset($data->student_id) ? $data->student_id : '' }}</span> <br>
                            <span><b>{{ isset($data->student_name) ? $data->student_name : '' }} D/O {{ isset($data->father_name) ? $data->father_name : '' }}</b></span>
                           </div>
                            <div class="col-md-3" style="text-align: end;font-size: 12px">
                                @if (isset($image_blob))
                                    <img src="data:image/png;base64,{{ chunk_split(base64_encode($image_blob->pic)) }}"
                                        height="100" width="100" style="width: auto;height: 100px;">
                                @else
                                    <img src="{{ url('public/assets/images/icon/user-avatar.png') }}" alt="user-img"
                                        class="img-circle" title="Pic">
                                @endif


                                <span style="display: block;margin-top: 9px;text-align: right">From the Desk of  <span style="font-weight: 600;"><u>{{ isset($data->student_name) ? $data->student_name : '' }}</u></span></span>
                            </div>
                        </div>
                        <div class="card-body cbodypadding">

                            @php
                                // $get_semester_list=DB::table('students_pass_and_fail_exams')->where('student_id',$student_id)->get()->unique('offer_type');
                                // dd($get_semester_list);
                                $get_semester_list=DB::select("select offer_type
                                from students_exams_history a
                                where student_id='".$student_id."'
                                and offer_type not in (select offer_type from temporary_not_showing_result where (project_id,faculty_id) in (select project_id,faculty_id from students_enrollment_report where student_id='".$student_id."')) group by offer_type order by offer_type asc");

                            @endphp
                            <div class="row">

                                @forelse ($get_semester_list as $data)
                                <div class="col-md-6 mt-2" style="padding: 0px 12px 0px 0px;">
                                    <table class="" border="1" style="width: 100%;max-width: 100%;font-size: 10px;">
                                        <thead>
                                            <tr style="background-color: #cccccc;height: 18px;">
                                                @php
                                                if (isset($data->offer_type)) {
                                                    $offer_type=$data->offer_type;
                                                } else {
                                                    $offer_type="";
                                                }
                                                @endphp
                                                <th colspan="6"><b>{{ isset($offer_type) ? $offer_type : '' }}</b></th>
                                            </tr>
                                        </thead>
                                        <thead>
                                            <tr>
                                                <th class="text-left" style="width: 46px;">CCode</th>
                                                <th class="text-left">Course Title</th>
                                                <th>Cr Hrs</th>
                                                <th>Marks Obt</th>
                                                <th>Grade Obt</th>
                                                <th>Grd Points</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php
                                           $std_exam_detail=DB::table('students_pass_and_fail_exams')
                                            ->join('courses', 'students_pass_and_fail_exams.course_id', '=', 'courses.course_id')
                                            ->select('students_pass_and_fail_exams.*')
                                            ->where('students_pass_and_fail_exams.student_id',$student_id)
                                            ->where('students_pass_and_fail_exams.semester_id',$data->semester_id)
                                            ->orderby('courses.course_title','ASC')
                                            ->get();
                                            $credit_hrs_total=0;
                                            $obtained_marks_total=0;
                                            $grd_points_total=0;
                                            @endphp

                                            @forelse ($std_exam_detail as $item)

                                            <tr>
                                                    @php
                                                    if ($item->course_id) {
                                                        $get_course_code=DB::table('courses')->where('course_id',$item->course_id)->first();
                                                        $course_code=$get_course_code->course_code;
                                                        $course_title=$get_course_code->course_title;
                                                    } else {
                                                        $course_code="";
                                                        $course_title="";
                                                    }

                                                    @endphp
                                                <td class="text-left">
                                                    {{ $course_code }}
                                                </td>
                                                <td class="text-left">
                                                    {{ $course_title }}
                                                </td>
                                                <td>{{ $item->credit_hrs }}</td>


                                                <td>{{ $item->obtained_marks }}</td>


                                                @php
                                                    $obtained_marks_total+=$item->obtained_marks;
                                                    $credit_hrs_total+=$item->credit_hrs;
                                                    $grd_points_total+=$item->gpa*$item->credit_hrs;
                                                @endphp


                                                <td>{{ $item->grade }}</td>
                                                <td>{{ number_format($item->gpa*$item->credit_hrs,2) }}</td>
                                            </tr>
                                            @empty

                                            @endforelse
                                            <tr>
                                                <td><b>Total</b></td>
                                                <td></td>
                                                <td><b>{{ $credit_hrs_total }}</b></td>
                                                <td><b>{{ $obtained_marks_total }}</b></td>
                                                <td></td>
                                                <td><b>{{ number_format($grd_points_total,2) }}</b></td>
                                            </tr>

                                            <tr>
                                                <td colspan="5" class="text-center"><b>Semester GPA</b></td>
                                                <td><b>{{ ($grd_points_total != 0 && $credit_hrs_total!=0 ) ? number_format($grd_points_total/$credit_hrs_total,2) : '' }}</b></td>
                                            </tr>

                                        </tbody>
                                    </table>
                                </div>
                                @empty

                                @endforelse

                                <div class="col-md-12">
                                    <span style="color:red;font-weight: 600">Note: 1- This is a computer generated document and it does not require signature.
                                        2- If however, any clarification/error is observed must be brought to the notice of originator.</span>
                                </div>



                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Script     --}}
    <script type="text/javascript" src="{{ url('/public/public/assets/printpreview') }}/printThis.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"
        integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>

    <script src="{{ url('public/assets/html2pdf/html2pdf.bundle.min.js') }}"></script>
    <script type="text/javascript">
        document.getElementById("download")
            .addEventListener("click", () => {
                const invoice = this.document.getElementById("invoice");
                console.log(invoice);
                console.log(window);
                var opt = {
                    margin: [0, 0, 0, 0],
                    filename: 'EXAM ASSESSMENT REPORT.pdf',
                    image: {
                        type: 'jpeg',
                        quality: 0.98
                    },
                    html2canvas: {
                        scale: 2
                    },
                    jsPDF: {
                        unit: 'in',
                        format: 'letter',
                        orientation: 'portrait'
                        // portrait
                    }
                };
                html2pdf().from(invoice).set(opt).save();
            })

        // printdiv
    </script>
</body>

</html>
