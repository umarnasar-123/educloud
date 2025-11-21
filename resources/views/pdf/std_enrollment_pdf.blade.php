<!DOCTYPE html>
<html lang="en">

<head>
    <title>Enrollment Form</title>
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('/public/assets/images/favicon.png') }}">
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
        /* Print  */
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


        /* Print  */



    </style>
    <div class="container d-flex justify-content-center mt-50 mb-50">
        <div class="row">
            <div class="col-md-12 text-right mb-3">
                <button class="btn btn-primary downloadbtn" id="download">Download PDF</button>
                <button class="btn btn-secondary printbtn" onclick="window.print();">Print</button>
            </div>
            <div class="col-md-12">
                <div class="card printdiv user_down_pdf" id="invoice">
                    <div class="asdasd">
                        <div class="card-header bg-transparent header-elements-inline">
                            <div class="col-md-3 offset-4" style="text-align: center;">
                                <img src="{{ url('/public/public/assets/images/std_enroll_hamdard_logo.png') }}"
                                    style="width: 143px;margin-bottom: 15px;" alt="">
                                <h6 class="card-title" style="font-weight: 700;margin-top: -10px;font-size: 15px;">
                                    <u>ENROLMENT FORM</u>
                                </h6>
                            </div>
                            <div class="col-md-5" style="text-align: end">
                                @php
                                    $image_blob = \Illuminate\Support\Facades\DB::table('students_pictures')
                                        ->where('student_id', $student_id)
                                        ->first();
                                    // ->where('student_id', '23-2023')
                                @endphp
                                @if (isset($image_blob))
                                    <img src="data:image/png;base64,{{ chunk_split(base64_encode($image_blob->pic)) }}"
                                        height="100" width="100" style="width: 115px;height: 129px;">
                                @else
                                    <img src="{{ url('public/assets/images/icon/user-avatar.png') }}" alt="user-img"
                                        class="img-circle" title="Pic">
                                @endif

                                @php
                                    $data = DB::table('students_enrollment_report')
                                        ->where('student_id', $student_id)
                                        ->first();
                                @endphp
                                <span style="display: block;margin-top: 9px;font-weight: 600;">Date of Provisional
                                    Admission:
                                    <u>{{ isset($data->batch_enrollment_date) ? date('d-M-Y', strtotime($data->batch_enrollment_date)) : '------' }}</u>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col d-flex mb-3">
                                    <span style="font-size: 10px;font-weight: 600;text-align: left">(APPLICATION FOR
                                        ENROLMENT SUPPORTED BY THE NECESSARY CERTIFICATES MUST BE SUBMITTED TO THE
                                        REGISTRAR
                                        WITHIN 1ST SEMESTER OF THE DEGREE PROGRAM IN THE CASE OF NORMAL ADMISSION AND 3
                                        WEEKS IN THE CASE OF ADMISSION BY TRANSFER)
                                    </span>
                                </div>
                                <div class="col-md-12" style="text-align: start;font-weight: 600;">
                                    <span>I may please be enrolled in the University. My particular are as
                                        follows:-</span>
                                </div>
                                <div class="col-md-2 border-right-0"
                                    style="text-align: start;font-weight: 700;border:1px solid black;font-size: 10px;line-height: 20px;">
                                    Faculty:
                                </div>
                                <div class="col-md-10"
                                    style="text-align: start;font-weight: 500;border:1px solid black;line-height: 20px;font-size: 10px">
                                    {{ isset($data->faculty) ? $data->faculty : '' }}
                                </div>
                            </div>

                            <div class="row mt-2 align-items-center same_height">
                                <div class="col-md-2 border-right-0"
                                    style="text-align: start;font-weight: 700;border:1px solid black;font-size: 10px;">
                                    Degree Program:
                                </div>
                                <div class="col-md-4 border-right-0"
                                    style="text-align: start;font-weight: 500;border:1px solid black;font-size: 10px;">
                                    {{ isset($data->program) ? $data->program : '' }}
                                </div>
                                <div class="col-md-1 border-right-0"
                                    style="text-align: start;font-weight: 700;border:1px solid black;font-size: 10px;">
                                    Field:
                                </div>
                                <div class="col-md-3 border-right-0"
                                    style="text-align: start;font-weight: 500;border:1px solid black;font-size: 10px">
                                    {{ isset($data->program_short_name) ? $data->program_short_name : '' }}
                                </div>
                                <div class="col-md-1 border-right-0"
                                    style="text-align: start;font-weight: 700;border:1px solid black;font-size: 10px;">
                                    Batch:
                                </div>
                                <div class="col-md-1"
                                    style="text-align: start;font-weight: 500;border:1px solid black;font-size: 10px;">
                                    @php
                                        $year = explode('-', $data->student_id);
                                    @endphp
                                    {{ $year[1] }}
                                </div>
                            </div>

                            <div class="row mt-2 same_height2">
                                <div class="col-md-2"
                                    style="text-align: start;font-weight: 700;border:1px solid black;border-right: none;">
                                    Name:
                                </div>
                                <div class="col-md-10"
                                    style="text-align: start;font-weight: 500;border:1px solid black">
                                    {{ isset($data->student_name) ? $data->student_name : '' }}
                                </div>
                                <div class="col-md-2"
                                    style="text-align: start;font-weight: 700;border-left: 1px solid black;border-bottom: 1px solid black;border-right: 1px solid black;border-right: none;">
                                    Father's Name:
                                </div>
                                <div class="col-md-10"
                                    style="text-align: start;font-weight: 500;border-left: 1px solid black;border-bottom: 1px solid black;border-right: 1px solid black;">
                                    {{ isset($data->father_name) ? $data->father_name : '' }}
                                </div>
                            </div>

                            <div class="row mt-2 same_height2">
                                <div class="col-md-2 border-right-0"
                                    style="text-align: start;font-weight: 700;border:1px solid black">
                                    Date of Birth:
                                </div>
                                <div class="col-md-3" style="text-align: start;font-weight: 500;border:1px solid black">
                                    {{ isset($data->dob) ? date('d-M-Y', strtotime($data->dob)) : '' }}
                                </div>

                                <div class="col-md-2 border-right-0 offset-3"
                                    style="text-align: start;font-weight: 700;border:1px solid black">
                                    Gender:
                                </div>
                                <div class="col-md-2" style="text-align: start;font-weight: 500;border:1px solid black">
                                    {{ isset($data->gender) ? $data->gender : '' }}
                                </div>
                            </div>

                            <div class="row mt-2 same_height2">
                                <div class="col-md-2 border-right-0"
                                    style="text-align: start;font-weight: 700;border:1px solid black">
                                    Religion:
                                </div>
                                <div class="col-md-2 border-right-0"
                                    style="text-align: start;font-weight: 500;border:1px solid black">
                                    {{ isset($data->religion) ? $data->religion : '' }}
                                </div>
                                <div class="col-md-2 border-right-0"
                                    style="text-align: start;font-weight: 700;border:1px solid black">
                                    Nationality:
                                </div>
                                <div class="col-md-2 border-right-0"
                                    style="text-align: start;font-weight: 500;border:1px solid black">
                                    {{ isset($data->nationality) ? $data->nationality : '' }}
                                </div>
                                <div class="col-md-2 border-right-0"
                                    style="text-align: start;font-weight: 700;border:1px solid black">
                                    C.N.I.C:
                                </div>
                                <div class="col-md-2" style="text-align: start;font-weight: 500;border:1px solid black">
                                    {{ isset($data->student_nic) ? $data->student_nic : '' }}
                                </div>
                            </div>

                            <div class="row mt-2 same_height2">
                                <div class="col-md-2"
                                    style="text-align: start;font-weight: 700;border:1px solid black;border-right: none;">
                                    Present Address:
                                </div>
                                <div class="col-md-10"
                                    style="text-align: start;font-weight: 500;border:1px solid black">
                                    {{ isset($data->current_address) ? $data->current_address : '' }}
                                </div>
                                <div class="col-md-2"
                                    style="text-align: start;font-weight: 700;border-left: 1px solid black;border-bottom: 1px solid black;border-right: 1px solid black;border-right: none;">
                                    Permanent Address:
                                </div>
                                <div class="col-md-10"
                                    style="text-align: start;font-weight: 500;border-left: 1px solid black;border-bottom: 1px solid black;border-right: 1px solid black;">
                                    {{ isset($data->permanent_address) ? $data->permanent_address : '' }}
                                </div>
                                <div class="col-md-2"
                                    style="text-align: start;font-weight: 700;border-left: 1px solid black;border-bottom: 1px solid black;border-right: 1px solid black;border-right: none;">
                                    Phone / Cell:
                                </div>
                                <div class="col-md-4 border-right-0"
                                    style="text-align: start;font-weight: 500;border-left: 1px solid black;border-bottom: 1px solid black;border-right: 1px solid black;">
                                    {{ isset($data->student_cell_no) ? $data->student_cell_no : '' }}
                                </div>
                                <div class="col-md-2"
                                    style="text-align: start;font-weight: 700;border-left: 1px solid black;border-bottom: 1px solid black;border-right: 1px solid black;border-right: none;">
                                    Email:
                                </div>
                                <div class="col-md-4"
                                    style="text-align: start;font-weight: 500;border-left: 1px solid black;border-bottom: 1px solid black;border-right: 1px solid black;">
                                    {{ isset($data->student_email) ? $data->student_email : '' }}
                                </div>
                            </div>

                            <div class="row mt-2">
                                <div class="col-md-12 px-0">
                                    <table class="" border="1"
                                        style="width: 100%;max-width: 100%;font-size: 10px;">
                                        <thead>
                                            <tr>
                                                <th style="width: 38px;">Sno</th>
                                                <th>Qualification</th>
                                                <th>Board / University</th>
                                                <th>Year</th>
                                                <th>Per / CGPA</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php
                                                $std_academic_detail = DB::table('student_academic_detail')
                                                    ->where('student_id', $student_id)
                                                    ->orderby('sno','asc')
                                                    ->get();
                                            @endphp

                                            @forelse ($std_academic_detail as $item)
                                                <tr>
                                                    <td>{{ $item->sno }}</td>
                                                    <td>
                                                        @php
                                                            if (isset($item->eligibility_id)) {
                                                                $get_qualification = DB::table('eligibility_crieteria')
                                                                    ->where('eligibility_id', $item->eligibility_id)
                                                                    ->first();
                                                                $qualification = $get_qualification->eligibility;
                                                            } else {
                                                                $qualification = '';
                                                            }
                                                        @endphp
                                                        {{ $qualification }}
                                                    </td>
                                                    <td>{{ $item->board }}</td>
                                                    <td>{{ $item->passing_year }}</td>
                                                    @php
                                                        $std_per = $item->obtained_marks != 0 && $item->total_marks != 0 ? ($item->obtained_marks / $item->total_marks) * 100 : null;
                                                    @endphp
                                                    <td>
                                                        {{ $std_per != 0 ? number_format($std_per, 2) : '' }}
                                                        {{-- {{ number_format(($item->obtained_marks / $item->total_marks) * 100, 2) }} --}}
                                                    </td>
                                                </tr>
                                            @empty
                                            @endforelse


                                        </tbody>
                                    </table>
                                </div>

                                <div class="col-md-12 text-left mt-2">
                                    <span style="font-size: 12px;font-weight: 600;text-align: left">The above
                                        information
                                        is correct. I understand that submission of incorrect information may result in
                                        cancellation of my enrolment and / or
                                        admission.</span>
                                </div>
                                <div class="col-md-12 text-right mt-5">
                                    <span style="font-size: 14px;font-weight: 700;text-align: left">Applicant's
                                        Signature</span>
                                    <div style="border-bottom: 2px solid black"></div>
                                </div>

                                <div class="col-md-12" style="margin-top: 10px;">
                                    <h6><u>Certificate of Institute</u></h6>
                                </div>
                                <div class="col-md-12 text-left">
                                    <span style="font-size: 12px;font-weight: 600;">It is certified that the above
                                        entries
                                        and attached documents have been checked and found correct and in order.</span>
                                </div>
                                <div class="col-md-6 text-left mt-2">
                                    <span style="font-size: 14px;font-weight: 700;text-align: left">(Checked & Signed
                                        with
                                        Date)</span>
                                </div>
                                <div class="col-md-6 text-right mt-2">
                                    <span style="font-size: 14px;font-weight: 700;text-align: left">Applicant's
                                        Signature</span>
                                </div>
                                <div class="col-md-12 text-right">
                                    <div style="border-bottom: 2px solid black"></div>
                                </div>

                                <div class="col-md-12">
                                    <h6><u>Approval of Head of the Institute</u></h6>
                                </div>
                                <div class="col-md-12 text-left">
                                    <span style="font-size: 12px;font-weight: 600;">Mr. / Ms. ______________________
                                        s/o,
                                        d/o, Mr. _____________________ had provisionally admitted to
                                        _____________________
                                        He / She bears good moral charater, now he/she has been approved for enrolment /
                                        regular admission.
                                    </span>
                                </div>

                                <div class="col-md-12 text-right" style="margin-top: 80px;">
                                    <span style="font-size: 14px;font-weight: 700;text-align: left">Head of the
                                        Institution</span>
                                    <div style="border-bottom: 2px solid black"></div>
                                </div>
                                <div class="col-md-12 text-left">
                                    <span style="font-size: 12px;font-weight: 600;">On the basis of the information
                                        supplied by the applicant and verified by the Head of Institution the student
                                        stands
                                        for enrolment in Hamdard
                                        University. His / Her enrolment number is :-
                                    </span>
                                </div>


                            </div>

                            <div class="row mt-2">
                                <div class="col-md-7 text-center">
                                    <span style="font-size: 12px;font-weight:700;"> Enrolment No. </span>
                                    <span style="font-size: 12px;font-weight: 600;">
                                        <u>{{ isset($data->reg_no) ? $data->reg_no : '' }}</u></span>
                                </div>
                                <div class="col-md-3 text-left">
                                    <span style="font-size: 12px;font-weight:700;"> Year</span>
                                    <span style="font-size: 12px;font-weight: 600;"> <u>{{ $year[1] }}</u></span>
                                </div>
                            </div>

                            <div class="row mt-2 mt-5">
                                <div class="col-md-12 text-left">
                                    <h6><u>Approval of Head of the Institute</u></h6><span
                                        class="font-weight-bold">(Academics)</span>
                                </div>

                                <div class="col-md-12">
                                    <h5 style="text-decoration: underline"><b>REGULATIONS</b></h5>
                                    <span style="font-size: 12px;font-weight: 600;">
                                        <ol>
                                            <li class="text-left">No student shall be eligible to appear at any
                                                University
                                                examinations unless he/she is enrolled with the University on payment
                                                of the necessary fee.</li>
                                            <li class="text-left">Applications for enrolment on prescribed Form
                                                supported
                                                by the necessary certificates shall be submitted to the Deputy
                                                Registrar through the Principal/Director of the college/institute, as
                                                the
                                                case may be, in first semester of the degree program.
                                            </li>
                                            <li class="text-left">If a student remains unenrolled at the above period,
                                                his/her name shall be removed from the college or from the University
                                                class, as the case may be, and shall not be re-enrolled unless he/she
                                                produces the necessary certificates required for
                                                enrolment and pays the fee.</li>
                                            <li class="text-left">Each student shall receive an Enrolment Card giving
                                                his/her Enrolment number, if card is lost or destroyed, a duplicate copy
                                                of
                                                it will be issued on payment of prescribed fee.</li>
                                            <li class="text-left">No application for admission to a University
                                                examination
                                                or for any other purpose shall be received from an enrolled student
                                                unless the Enrolment number is quoted in the application.</li>
                                        </ol>
                                    </span>
                                </div>

                                <div class="col-md-12">
                                    <h5><u><b>IMPORTANT INSTRUCTIONS</b></u></h5>
                                    <div class="text-left">
                                        <b>INCOMPLETE FORMS SHOULD NOT BE ENTERTAINED BY THE COLLEGES CONCERNED
                                            PROCEDURE
                                            FOR
                                            SUBMISSION OF FORMS: </b>
                                    </div>
                                    <span style="font-size: 12px;font-weight: 600;">
                                        <ol>
                                            <li class="text-left">These forms should be invariably filled in by the
                                                candidates concerned. After which these Enrolment forms will be
                                                submitted
                                                by the candidates concerned in their respective
                                                college/schools/institute
                                                along with the prescribed fee.</li>
                                            <li class="text-left">After receipt and due scrutiny of this form by the
                                                college concerned, the forms will be signed by the prescribed College to
                                                the
                                                University in advance. Signatures of unauthorized persons or signature
                                                stamps will not be accepted at all.
                                            </li>
                                        </ol>
                                    </span>
                                </div>

                                <div class="col-md-12">
                                    <h5><u><b>DOCUMENTS TO BE SUBMITTED</b></u></h5>
                                    <span style="font-size: 12px;font-weight: 600;">
                                        <ol>
                                            <li class="text-left">Matric certificate or diploma certificate.(Original)
                                            </li>
                                            <li class="text-left">Four recent photographs of 1" X 1" size. </li>
                                            <li class="text-left">Marks sheet of pre-requisite examinations. (Original)
                                            </li>
                                            <li class="text-left">Migration certificate, issued by the University /
                                                Board
                                                for those students who are willing for admission on transfer basis from
                                                other Universities / Boards. (Original)</li>
                                            <li class="text-left">A copy of student's I.D. card or father's I.D. card,
                                                in
                                                case the student is less than 18 years of age.</li>
                                            <li class="text-left">Original documents will be returned after attestation
                                                of
                                                the copies by the respective heads of the institution. </li>

                                        </ol>
                                    </span>
                                </div>

                                <div class="col-md-4 offset-8">
                                    <span style="font-size: 14px;font-weight: 700;text-align: left"><u>Signature of
                                            Candidate</u></span>
                                </div>
                                <div class="col-md-4 offset-8">
                                    <span style="font-size: 12px;font-weight: 600;">
                                        <br>
                                        ___________________________
                                    </span>
                                </div>
                                <div class="col-md-4 offset-8">
                                    <span style="font-size: 12px;font-weight: 600;">
                                        DD-MM-YEAR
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
                    filename: 'Enrollment Form.pdf',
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
