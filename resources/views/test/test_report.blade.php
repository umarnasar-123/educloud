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
        /* margin: 0 auto 0 -11px; */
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
                            <img src="{{ url('/public/assets/images/std_enroll_hamdard_logo.png') }}"
                                 style="width: 143px;margin-bottom: 15px;" alt="">
                            <h6 class="card-title" style="font-weight: 700;margin-top: -10px;font-size: 15px;">
                                <u>ENROLMENT FORM</u>
                            </h6>
                        </div>
                        <div class="col-md-5" style="text-align: end">

                            <span style="display: block;margin-top: 9px;font-weight: 600;">Date of Provisional
                                    Admission:
                                    <u>sssfsdasas</u>
                            </span>
                        </div>
                    </div>
                    <div class="card-body">

                        <div class="row mt-2">
                            <div class="col-md-12 px-0">
                                <table class="" border="1"
                                       style="width: 100%;max-width: 100%;font-size: 10px;">
                                    <thead>
                                    <tr>
                                        <th style="width: 38px;">Sno</th>
                                        <th>Student ID </th>
                                        <th>Student Name</th>
                                        <th>Seat No</th>
                                        <th>Exam Names</th>
                                        <th>Marks</th>
                                        <th>Obt</th>
                                        <th>Total</th>
                                        <th>Grd</th>
                                        <th>GPA</th>
                                        <th>ResRes</th>
                                        <th>ResRes</th>
                                        <th>ResRes</th>
                                        <th>ResRes</th>
                                        <th>ResResRes</th>
                                        <th>ResResRes</th>
                                        <th>ResResRes</th>
                                        <th>ResResRes</th>
                                        <th>ResResRes</th>
                                        <th>ResResRes</th>
                                        <th>ResResRes</th>
                                        <th>ResResRes</th>
                                        <th>ResResRes</th>
                                        <th>ResResRes</th>
                                        <th>ResResRes</th>
                                        <th>ResResRes</th>
                                        <th>ResResRes</th>
                                        <th>ResRes</th>
                                        <th>Resaaa</th>
                                        <th>ResResRes</th>
                                        <th>ResResRes</th>
                                        <th>ResResRes</th>
                                        <th>ResResRes</th>
                                        <th>ResResRes</th>
                                        <th>ResResRes</th>
                                        <th>ResResRes</th>
                                        <th>ResResRes</th>
                                        <th>ResResRes</th>
                                        <th>ResResRes</th>
                                        <th>ResResRes</th>
                                        <th>ResResRes</th>
                                        <th>ResResRes</th>
                                        <th>ResRes</th>
                                        <th>Resaaa</th>
                                        <th>Res</th>
                                        <th>Res</th>
                                        <th>Res</th>
                                        <th>Res</th>
                                        <th>Res</th>
                                        <th>Res</th>
                                        <th>Res</th>
                                        <th>Res</th>
                                        <th>Res</th>
                                        <th>Res</th>
                                        <th>Res</th>
                                        <th>Res</th>
                                        <th>Res</th>
                                        <th>Res</th>
                                        <th>Res</th>
                                        <th>Res</th>
                                    </tr>
                                    </thead>
                                    <tbody>



                                        <tr>
                                            <td>1</td>
                                            <td>3080-2022</td>
                                            <td>dummy</td>
                                            <td>dummy Father</td>
                                            <td>15555</td>
                                            <td>Midterm (15), Final (25), Internal Evaluation (10)</td>
                                            <td>14.25, 24, 8</td>
                                            <td>46</td>
                                            <td>46</td>
                                            <td>46</td>
                                            <td>46</td>
                                            <td>46</td>
                                            <td>46</td>
                                            <td>46</td>
                                            <td>46</td>
                                            <td>46</td>
                                            <td>46</td>
                                            <td>46</td>
                                            <td>46</td>
                                            <td>46</td>
                                            <td>46</td>
                                            <td>46</td>
                                            <td>46</td>
                                            <td>46</td>
                                            <td>46</td>
                                            <td>46</td>
                                            <td>46</td>
                                            <td>46</td>
                                            <td>46</td>
                                            <td>46</td>
                                            <td>46</td>
                                            <td>46</td>
                                            <td>46</td>
                                            <td>46</td>
                                            <td>46</td>
                                            <td>46</td>
                                            <td>46</td>
                                            <td>46</td>
                                            <td>46</td>
                                            <td>46</td>
                                            <td>46</td>
                                            <td>46</td>
                                            <td>46</td>
                                            <td>46</td>
                                            <td>46</td>
                                            <td>46</td>
                                            <td>46</td>
                                            <td>46</td>
                                            <td>46</td>
                                            <td>46</td>
                                            <td>46</td>
                                            <td>46</td>
                                            <td>46</td>
                                            <td>46</td>
                                            <td>46</td>
                                            <td>46</td>
                                            <td>46</td>
                                            <td>46</td>
                                            <td>46</td>
                                        </tr>



                                    </tbody>
                                </table>
                            </div>






                        </div>


                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Script     --}}
<script type="text/javascript" src="{{ url('/public/assets/printpreview') }}/printThis.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"
        integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>

<script src="{{ url('assets/html2pdf/html2pdf.bundle.min.js') }}"></script>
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
                    orientation: 'landscape'
                    // portrait
                }
            };
            html2pdf().from(invoice).set(opt).save();
        })

    // printdiv
</script>
</body>

</html>
