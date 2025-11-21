<!DOCTYPE html>
<html lang="en">

<head>
    <title>Admit Card-MidTerm</title>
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
            font-size: 10px;
            font-weight: 800;
        }

        table tbody tr td {
            font-size: 9px;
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
                <div class="card printdiv user_down_pdf" id="invoice" style="border: none;">
                    <div class="asdasd">
                        @php
                            $get_offer_data_forheading = DB::select("SELECT offer_type FROM course_offering WHERE offer_id='".$base_offer_id."'");
                            $get_offer_data_forheading2 = DB::select("SELECT exam_type FROM examtimetable_header WHERE exam_id='".$exam_id."'");
                        @endphp
                        <div class="col-md-12 text-center"><b>Admit Card {{ '(' }}{{ isset($get_offer_data_forheading2[0]->exam_type) ? $get_offer_data_forheading2[0]->exam_type : '' }} {{ isset($get_offer_data_forheading[0]->offer_type) ? $get_offer_data_forheading[0]->offer_type : '' }} {{ ')' }}</b></div>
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
                            <div class="col-md-5" style="text-align: left;padding: 0px">
                                <img src="{{ url('/payslip-logo.jpg') }}"
                                    style="width: 134px;float: left" alt="">
                                    <h6 style="margin-top: 41px;font-size: 12px">
                                        <b>HAMDARD UNIVERSITY</b> <br>
                                        {{ isset($data->project) ? $data->project : '' }} <br>
                                        {{ isset($data->faculty) ? $data->faculty : '' }} <br>
                                        {{ isset($data->program) ? $data->program : '' }}
                                    </h6>
                            </div>
                           <div class="col-md-4 text-left" style="padding: 0px;font-size: 12px">
                            <span><b>Enrollment No:</b> {{ isset($data->reg_no) ? $data->reg_no : '' }}</span> <br>
                            <span><b>Student ID:</b> {{ isset($data->student_id) ? $data->student_id : '' }}</span> <br>
                            <span><b>Student Name:</b> {{ isset($data->student_name) ? $data->student_name : '' }}</span> <br>
                            <span><b>Father Name:</b> {{ isset($data->father_name) ? $data->father_name : '' }}</span> <br>
                            {{-- <span><b>{{ isset($data->student_name) ? $data->student_name : '' }} D/O {{ isset($data->father_name) ? $data->father_name : '' }}</b></span> <br> --}}
                            <span><b>Sem/Year::</b> {{ isset($data->semester) ? $data->semester : '' }}</span> <br>
                            <span><b>ClassCode::</b> {{ isset($data->class_code) ? $data->class_code : '' }}</span> <br>

                           </div>
                            <div class="col-md-3" style="text-align: end;font-size: 12px">
                                @if (isset($image_blob))
                                    <img src="data:image/png;base64,{{ chunk_split(base64_encode($image_blob->pic)) }}"
                                        height="100" width="100" style="width: auto;height: 100px;">
                                @else
                                    {{-- <img src="{{ url('public/assets/images/icon/user-avatar.png') }}" alt="user-img"
                                        class="img-circle" title="Pic"> --}}
                                @endif


                                {{-- <span style="display: block;margin-top: 9px;text-align: right">From the Desk of  <span style="font-weight: 600;"><u>{{ isset($data->student_name) ? $data->student_name : '' }}</u></span></span> --}}
                            </div>
                        </div>
                        <div class="card-body cbodypadding">

                            @php
                                $get_semester_list=DB::table('students_pass_and_fail_exams')
                                ->where('student_id',$student_id)
                                ->get()->unique('semester_id');
                                // dd($get_semester_list);
                                $midterm_exam_list=DB::select("select a.student_id,a.offer_no,a.course_id,a.course_title,b.exam_Date,to_char(b.exam_date,'Day') Day,
                                a.student_exam_room room_no,
                                b.exam_time,
                                case
                                when std_teacher_evaluation_status(a.student_id,a.offer_no)='Y' then
                                    'Y'
                                else
                                    'N'
                                end TE,
                                case
                                when std_course_evaluation_status(a.student_id,a.offer_no)='Y' then
                                    'Y'
                                else
                                    'N'
                                end CE
                                from student_course_reg_Report a,examtimetable b
                                where a.offer_no=b.offer_no(+)
                                and (b.exam_id='".$exam_id."' or b.offer_no is null)
                                and a.base_offer_id='".$base_offer_id."'
                                and a.student_id ='".$student_id."'
                                order by base_offer_id desc,exam_date");

                                // dd($midterm_exam_list);
// dd($midterm_exam_list);
// dd($data);
                            @endphp
                            <div class="row">

                                <div class="col-md-12 mt-2" style="padding: 0px 12px 0px 0px;">
                                    <table class="" border="1" style="width: 100%;max-width: 100%;font-size: 10px;">

                                        <thead>
                                            <tr>
                                                <th class="text-left">Subject Title</th>
                                                <th class="text-center">Att</th>
                                                <th class="text-center">TE</th>
                                                <th class="text-center">CE</th>
                                                <th>Exam Date</th>
                                                <th>Exam Day</th>
                                                <th>Time</th>
                                                <th>Room</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($midterm_exam_list as $data)
                                            <tr>
                                                <td class="text-left">
                                                    {{ $data->course_title }}
                                                </td>
                                                <td class="text-center">
                                                    @php
                                                    if ($data->offer_no) {
                                                        $std_att=DB::table('individual_std_attendance_per')->where('student_id',$data->student_id)->where('offer_no',$data->offer_no)->first();
                                                        $std_attendance="Y";
                                                    } else {
                                                        $std_attendance="N";
                                                    }

                                                    @endphp
                                                   {{ $std_attendance }}
                                                </td>
                                                <td class="text-center">{{ $data->te }}</td>
                                                <td class="text-center">{{ $data->ce }}</td>
                                                <td>{{isset($data->exam_date)?date('d-M-Y',strtotime($data->exam_date)):'-'}}</td>
                                                <td>{{$data->day}}</td>
                                                <td>{{ $data->exam_time }}</td>
                                                <td>{{ $data->room_no }}</td>
                                            </tr>
                                            @empty

                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>

                                <div class="col-md-12" style="text-align: left;margin-top: 20px;">
                                    <span style="color:red;font-weight: 600">Note: Please bring your Admit Card to the hall positively, otherwise a fine of Rs 500/- will be levied for issuance of a duplicate. <br> Student are not allowed in paper if Att,TE,CE not meet Att: Attendance Criteria TE: Teacher Evaluation CE: Course Evaluation
                                    </span>
                                </div>

                                <div class="col-md-3 offset-9" style="margin-top: 70px;">
                                    _____________________________ <br>
                                   <b>Controller of Examinations</b>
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
                    filename: 'Admit Card-MidTerm.pdf',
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
