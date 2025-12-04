<!DOCTYPE html>
<html lang="en">

<head>
    <title>Manage Student Certificate</title>
     <link rel="icon" type="image/svg+xml" href="data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 120 120' fill='none'><defs><radialGradient id='cloudGlowLogin' cx='50%' cy='50%' r='60%'><stop offset='0%' stop-color='%234cc9f0' stop-opacity='0.7'/><stop offset='100%' stop-color='%234361ee' stop-opacity='0.2'/></radialGradient><linearGradient id='cloudMainLogin' x1='0' y1='0' x2='120' y2='120' gradientUnits='userSpaceOnUse'><stop stop-color='%234cc9f0'/><stop offset='1' stop-color='%234361ee'/></linearGradient><linearGradient id='cloudAccentLogin' x1='0' y1='60' x2='120' y2='60' gradientUnits='userSpaceOnUse'><stop stop-color='%23f72585'/><stop offset='1' stop-color='%234cc9f0'/></linearGradient></defs><ellipse cx='60' cy='70' rx='48' ry='28' fill='url(%23cloudGlowLogin)'/><path d='M30 80 Q20 60 40 55 Q35 35 60 35 Q80 25 90 50 Q110 50 105 75 Q120 80 100 90 Q90 110 60 100 Q40 110 30 90 Q10 90 30 80 Z' fill='url(%23cloudMainLogin)' stroke='url(%23cloudAccentLogin)' stroke-width='2.5'/><text x='68' y='75' text-anchor='middle' font-family='Orbitron, Arial, sans-serif' font-size='22' font-weight='900' fill='%23fff' letter-spacing='2'>EDU</text><text x='68' y='98' text-anchor='middle' font-family='Orbitron, Arial, sans-serif' font-size='14' font-weight='700' fill='%234cc9f0' letter-spacing='1'>Cloud</text></svg>">

    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css"
        crossorigin="anonymous">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.2/html2pdf.bundle.js"></script>

</head>

<body>
    <style>
        body {
            margin: 0;
            /*font-family: Roboto, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol", "Noto Color Emoji";
            font-size: .8125rem;
            font-weight: 400;
            line-height: 1.5385;*/
            font-family: Garamond;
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

        .card-title {
            margin-top: 10px;
            /*font-size: 17px*/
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
            width: 100%;
            margin: 0 auto 0 0px;
            display: none;
        }

        .user_down_pdf {
            width: 100%;
            margin: 0 auto 0 1px;
        }

        .same_height div {
            line-height: 20px;
        }

        .same_height2 div {
            line-height: 20px;
            font-size: 10px;
        }

        /* My */
        /* Print  END*/
        @media print {

            .downloadbtn,
            .printbtn {
                display: none;
            }

            .user_front {
                width: 100%;
                margin: 0 auto 0 -8px;
            }
        }

        /* Print  END*/
        .asdasd {
            height: 100%;
            display: flex;
            align-items: center;
            padding: 0px 30px;
        }

        .myheading {
            font-weight: 800;
        }
    </style>


    <div class="container d-flex justify-content-center mt-50 mb-50">
        <div class="row">

            <div class="col-md-12 text-right mb-3">
                <button class="btn btn-primary downloadbtn" id="download">Download PDF</button>
                {{-- <button class="btn btn-secondary printbtn" onclick="window.print();">Print</button> --}}
            </div>

            <div class="col-md-12">
                @php
                    $data = DB::table('students_enrollment_report')->where('student_id', $student_id)->first();

$data = fetchLowercaseResults($data);

                    $crs_obt_num = DB::select("SELECT
                (SELECT SUM(total_marks) FROM students_pass_exams WHERE student_id = '$student_id')
AS total,
                (SELECT SUM(obtained_marks) FROM students_pass_exams WHERE student_id = '$student_id') AS obt,
                (SELECT SUM(credit_hrs) FROM students_pass_and_fail_exams WHERE student_id = '$student_id') AS hrs
                FROM dual ");
$crs_obt_num = fetchLowercaseResults($crs_obt_num);

                    $cgpa = DB::select(" select 'Your CGPA ('||max(cgpa)||')' as description,max(cgpa) cgpa
            from cgpa_students_excluding_f
            where student_id='$student_id'
            order by cgpa");
$cgpa = fetchLowercaseResults($cgpa);

                @endphp
                <div class="card printdiv user_down_pdf" id="invoice" style="border: none !important;">
                    <div class="asdasd">
                        <div class="card-body" style="margin-top: 150px;">
                            <div class="row mt-2 mt-5">
                                <div class="col-md-4" style="text-align: left">
                                    <div style="font-weight: 900; font-size: 10px;">Ref. No.
                                        EDUCLOUD/COE/{{ date('y') }}/{{ isset($data->student_id) ? $data->student_id : '' }}
                                    </div>
                                    <div style="font-weight: 900; font-size: 10px;"> {{ date('F d, Y') }}</div>
                                </div>
                                <br>
                                <br>
                                <br>
                                <br>
                                <div class="col-md-12">
                                    <h3 style="border-bottom: 2px solid #000; display: inline; font-size: 25px;">
                                        <b>{{ isset($certificate_name) ? $certificate_name : '' }}</b>
                                    </h3>
                                </div>
                                <br>
                                <br>
                                <div class="col-md-12" style="text-align: justify !important; line-height: 35px">
                                    <span style="font-size: 17px; ">
                                        @php
                                           $passing_year = DB::select(
    "SELECT YEAR(MAX(exam_date)) AS passing_year
    FROM students_exams
    WHERE student_id = ?",
    [$student_id]
);
$passing_year = fetchLowercaseResults($passing_year);




                                        @endphp
                                        This is to certify that <span
                                            class="myheading">{{ isset($data->student_name) ? $data->student_name : '' }}</span>
                                        s/d of <span
                                            class="myheading">{{ isset($data->father_name) ? $data->father_name : '' }}</span>,
                                        Enrollment No. <span
                                            class="myheading">{{ isset($data->reg_no) ? $data->reg_no : '' }}</span>,
                                        @if($certificate_id == 6 )
                                            was a bonafide student and
                                        @endif
                                        has passed the <span class="myheading">
                                            @php
                                                if (isset($data->program_id)) {
                                                    $get_degree_name = DB::select(
                                                        "select degree_name from programs where program_id='" .
                                                            $data->program_id .
                                                            "'",
                                                    );
                                                    $degree_name = $get_degree_name[0]->degree_name;
                                                } else {
                                                    $degree_name = '';
                                                }
$get_degree_name = fetchLowercaseResults($get_degree_name);

                                            @endphp
                                            {{ $degree_name }}
                                        </span> degree program from <span
                                            class="myheading">{{ isset($data->faculty) ? $data->faculty : '' }}</span>,
                                        Hamdard University Karachi, in <span class="myheading">{{ isset($passing_year) ? $passing_year[0]->passing_year : '' }}</span>
                                        @if ($certificate_id == 6)
                                            as a regular student.
                                        @endif
                                    </span>
                                </div>

                                <div class="col-md-12" style="margin-top: 10px; ">
                                    <div class="" style="font-size: 17px; text-align: justify !important;">
                                        @if ($certificate_id == 4)
                                            The medium of instructions at the university is English.
                                        @elseif($certificate_id == 2)
                                            The degree of the candidate is under process and it will be issued in due
                                            course.
                                        @elseif($certificate_id == 7)
                                            He/She has completed {{ $crs_obt_num[0]->hrs }} credit hours with CGPA of
                                            {{ $cgpa[0]->cgpa }} out of 4.00 and obtained {{ $crs_obt_num[0]->obt }}
                                            marks out of {{ $crs_obt_num[0]->total }}, which is equivalent to
                                            <?php echo round($Percentage = ($crs_obt_num[0]->obt / $crs_obt_num[0]->total) * 100, 2); ?> %.
                                        @elseif($certificate_id == 8)
                                            He/She obtained {{ $crs_obt_num[0]->obt }} marks out of
                                            {{ $crs_obt_num[0]->total }}, which is equivalent to <?php echo round($Percentage = ($crs_obt_num[0]->obt / $crs_obt_num[0]->total) * 100, 2); ?> %.
                                        @elseif($certificate_id == 6 )
                                        @else
                                            The University has no objection if he/she takes admission in any other
                                            Institute / University.
                                        @endif
                                    </div>
                                </div>

                                {{-- margin-top: 120px --}}
                                <div class="col-md-4 text-left" style="margin-top: 120px;margin-bottom: 120px;">
                                    <span style="font-size: 18px;font-weight: 700;">
                                        <br>
                                        ________________________ <br>
                                        Controller of Examinations
                                    </span>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Script     --}}
    {{-- <script type="text/javascript" src="{{ url('/public/public/assets/printpreview') }}/printThis.js"></script> --}}
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"
        integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>

    {{-- <script src="{{ url('public/assets/html2pdf/html2pdf.bundle.min.js') }}"></script> --}}
    <script type="text/javascript">
        document.getElementById("download")
            .addEventListener("click", () => {
                const invoice = this.document.getElementById("invoice");
                console.log(invoice);
                console.log(window);
                var opt = {
                    margin: [0, 0, 0, 0],
                    filename: 'Student Certificate.pdf',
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
