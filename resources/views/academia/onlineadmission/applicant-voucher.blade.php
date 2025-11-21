
<!DOCTYPE html>
<html>
<head>
    <title>HU Voucher</title>
    <link rel="icon" type="image/x-icon" href="{{asset('img/favicon.png')}}">
    {{--    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.3/html2pdf.bundle.js"></script>--}}
    <script src="{{asset('public/assets/js/js_html2pdf.bundle.js')}}"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <style>

    </style>
</head>
<body style="margin: 40px">

<button class="btn btn-secondary printbtn mt-3" onclick="downloadPDF()">Download as PDF</button>
<div class="row" id="content">
    <div class="col-md-3" style="border-right: 1px dotted black ">
        <div>
            <h5 class="text-right">Bank Copy</h5>
        </div>
        <div class="d-flex">
            <img src="{{asset('public/assets/images/voucher_logo.jpg')}}"  alt="Logo" style="width: 80px">
            <div>
                <h6 class="mt-3">Hamdard University</h6>
                <p style="line-height: 0; font-size: 12px">In Pursuit of Excellence</p>
                <p style="line-height: 0">{{$project_name}} ({{$faculty_name}}) - GV </p>
            </div>
        </div>
        <h6>Voucher #: {{$voucher->voucher_no}}</h6>
        <h6>Acc # : {{$bank_details->account_no}}</h6>
        <h6>{{$bank_details->branch_name}}</h6>
        @php
            $givenDate = $voucher->issue_date; // Assuming $voucher->issue_date contains the given date in Y-m-d format
$nextDate = date('d-m-Y', strtotime($givenDate . ' +5 days'));


        @endphp
        <div class="mt-2">
            <p style="font-size: 12px;">Issued Date: <strong>{{date('d-m-Y',strtotime($voucher->issue_date))}}</strong></p>
            <p style="line-height: 0;font-size: 12px;">Due Date: <strong>{{$nextDate}}</strong></p>
        </div>
        <p style="font-size: 12px;">Payment Method: <strong>Cash by Voucher Payment</strong></p>
        {{--        <p class="mt-2" style="line-height: 0;font-size: 12px;">Batch ID: </p>--}}
        {{--        <p style="line-height: 0;font-size: 12px;">Std ID: </p>--}}
        <p style="line-height: 0;font-size: 12px;">Name: <strong>{{$voucher->student_name}}</strong></p>
        <p style="line-height: 0;font-size: 12px;">Applicant ID: <strong>{{$voucher->inquiry_id}}</strong></p>

        <table border="1" style="border-collapse: collapse; width: 100%">
            <tr>
                <th style="background-color: #ececec;padding-left: 5px;padding-right: 5px;font-size: 12px;">Description</th>
                <th style="background-color: #ececec;padding: 5px;font-size: 12px;">Amount</th>
            </tr>
            <tr>
                <td style="padding-left: 5px;padding-right: 5px;font-size: 12px;">
                    Admission Processing Fee
                </td>
                <td style="padding-left: 5px;padding-right: 5px;font-size: 12px;">{{number_format($voucher->amount)}}/=</td>
            </tr>
        </table>
        <p class="pb-5 mt-3">
            {{$amount_in_words}}
        </p>

        <div class="row mt-2">
            <div class="col-md-6">
                <div style="border-bottom: 1px solid black; width: 100%"></div>
                <p class="text-center mt-3 font-weight-bold" style="font-size: 12px;">Cashier`s <br> Sign</p>
            </div>
            <div class="col-md-6">
                <div style="border-bottom: 1px solid black; width: 100%"></div>
                <p class="text-center mt-3 font-weight-bold" style="font-size: 12px;">Depositer`s <br> Sign</p>
            </div>
        </div>

        <p class="mt-4" style="font-size: 12px;">Inquiry ID: {{$voucher->inquiry_id}}</p>
        <p class="font-weight-bold" style="font-size: 12px;">For Bank related query / issue contact:</p>
        {{--        <p class="" style="font-size: 12px;">Aqueel Khan (Cash Management UBL)</p>--}}
        {{--        <p class="" style="font-size: 12px;" style="line-height: 0">Email: aqueel.khan@ubl.com.pk </p>--}}
    </div>
    <div class="col-md-3" style="border-right: 1px dotted black ">
        <div>
            <h5 class="text-right">Office Copy</h5>
        </div>
        <div class="d-flex">
            <img src="{{asset('public/assets/images/voucher_logo.jpg')}}"  alt="Logo" style="width: 80px">
            <div>
                <h6 class="mt-3">Hamdard University</h6>
                <p style="line-height: 0; font-size: 12px">In Pursuit of Excellence</p>
                <p style="line-height: 0">{{$project_name}} ({{$faculty_name}}) - GV </p>
            </div>
        </div>
        <h6>Voucher #: {{$voucher->voucher_no}}</h6>
        <h6>Acc # : {{$bank_details->account_no}}</h6>
        <h6>{{$bank_details->branch_name}}</h6>
        <div class="mt-2">
            <p style="font-size: 12px;">Issued Date: <strong>{{date('d-m-Y',strtotime($voucher->issue_date))}}</strong></p>
            <p style="line-height: 0;font-size: 12px;">Due Date: <strong>{{$nextDate}}</strong></p>
        </div>
        <p style="font-size: 12px;">Payment Method: <strong>Cash by Voucher Payment</strong></p>
        {{--        <p class="mt-2" style="line-height: 0;font-size: 12px;">Batch ID: </p>--}}
        {{--        <p style="line-height: 0;font-size: 12px;">Std ID: </p>--}}
        <p style="line-height: 0;font-size: 12px;">Name: <strong>{{$voucher->student_name}}</strong></p>
        <p style="line-height: 0;font-size: 12px;">Applicant ID: <strong>{{$voucher->inquiry_id}}</strong></p>

        <table border="1" style="border-collapse: collapse; width: 100%">
            <tr>
                <th style="background-color: #ececec;padding-left: 5px;padding-right: 5px;font-size: 12px;">Description</th>
                <th style="background-color: #ececec;padding: 5px;font-size: 12px;">Amount</th>
            </tr>
            <tr>
                <td style="padding-left: 5px;padding-right: 5px;font-size: 12px;">
                    Admission Processing Fee
                </td>
                <td style="padding-left: 5px;padding-right: 5px;font-size: 12px;">{{number_format($voucher->amount)}}/=</td>
            </tr>
        </table>
        <p class="pb-5 mt-3">
            {{$amount_in_words}}
        </p>

        <div class="row mt-2">
            <div class="col-md-6">
                <div style="border-bottom: 1px solid black; width: 100%"></div>
                <p class="text-center mt-3 font-weight-bold" style="font-size: 12px;">Cashier`s <br> Sign</p>
            </div>
            <div class="col-md-6">
                <div style="border-bottom: 1px solid black; width: 100%"></div>
                <p class="text-center mt-3 font-weight-bold" style="font-size: 12px;">Depositer`s <br> Sign</p>
            </div>
        </div>

        <p class="mt-4" style="font-size: 12px;">By: {{$voucher->student_email}}</p>
        <p class="font-weight-bold" style="font-size: 12px;">For Bank related query / issue contact:</p>
        {{--        <p class="" style="font-size: 12px;">Aqueel Khan (Cash Management UBL)</p>--}}
        {{--        <p class="" style="font-size: 12px;" style="line-height: 0">Email: aqueel.khan@ubl.com.pk </p>--}}
    </div>
    <div class="col-md-3" style="border-right: 1px dotted black ">
        <div>
            <h5 class="text-right">Student/Cust File Copy</h5>
        </div>
        <div class="d-flex">
            <img src="{{asset('public/assets/images/voucher_logo.jpg')}}"  alt="Logo" style="width: 80px">
            <div>
                <h6 class="mt-3">Hamdard University</h6>
                <p style="line-height: 0; font-size: 12px">In Pursuit of Excellence</p>
                <p style="line-height: 0">{{$project_name}} ({{$faculty_name}}) - GV </p>
            </div>
        </div>
        <h6>Voucher #: {{$voucher->voucher_no}}</h6>
        <h6>Acc # : {{$bank_details->account_no}}</h6>
        <h6>{{$bank_details->branch_name}}</h6>
        <div class="mt-2">
            <p style="font-size: 12px;">Issued Date: <strong>{{date('d-m-Y',strtotime($voucher->issue_date))}}</strong></p>
            <p style="line-height: 0;font-size: 12px;">Due Date: <strong>{{$nextDate}}</strong></p>
        </div>
        <p style="font-size: 12px;">Payment Method: <strong>Cash by Voucher Payment</strong></p>
        {{--        <p class="mt-2" style="line-height: 0;font-size: 12px;">Batch ID: </p>--}}
        {{--        <p style="line-height: 0;font-size: 12px;">Std ID: </p>--}}
        <p style="line-height: 0;font-size: 12px;">Name: <strong>{{$voucher->student_name}}</strong></p>
        <p style="line-height: 0;font-size: 12px;">Applicant ID: <strong>{{$voucher->inquiry_id}}</strong></p>

        <table border="1" style="border-collapse: collapse; width: 100%">
            <tr>
                <th style="background-color: #ececec;padding-left: 5px;padding-right: 5px;font-size: 12px;">Description</th>
                <th style="background-color: #ececec;padding: 5px;font-size: 12px;">Amount</th>
            </tr>
            <tr>
                <td style="padding-left: 5px;padding-right: 5px;font-size: 12px;">
                    Admission Processing Fee
                </td>
                <td style="padding-left: 5px;padding-right: 5px;font-size: 12px;">{{number_format($voucher->amount)}}/=</td>
            </tr>
        </table>
        <p class="pb-5 mt-3">
            {{$amount_in_words}}
        </p>

        <div class="row mt-2">
            <div class="col-md-6">
                <div style="border-bottom: 1px solid black; width: 100%"></div>
                <p class="text-center mt-3 font-weight-bold" style="font-size: 12px;">Cashier`s <br> Sign</p>
            </div>
            <div class="col-md-6">
                <div style="border-bottom: 1px solid black; width: 100%"></div>
                <p class="text-center mt-3 font-weight-bold" style="font-size: 12px;">Depositer`s <br> Sign</p>
            </div>
        </div>

        <p class="mt-4" style="font-size: 12px;">By: {{$voucher->student_email}}</p>
        <p class="font-weight-bold" style="font-size: 12px;">For Bank related query / issue contact:</p>
        {{--        <p class="" style="font-size: 12px;">Aqueel Khan (Cash Management UBL)</p>--}}
        {{--        <p class="" style="font-size: 12px;" style="line-height: 0">Email: aqueel.khan@ubl.com.pk </p>--}}
    </div>
    <div class="col-md-3" style="">
        <div>
            <h5 class="text-right">Student/Customer Copy</h5>
        </div>
        <div class="d-flex">
            <img src="{{asset('public/assets/images/voucher_logo.jpg')}}"  alt="Logo" style="width: 80px">
            <div>
                <h6 class="mt-3">Hamdard University</h6>
                <p style="line-height: 0; font-size: 12px">In Pursuit of Excellence</p>
                <p style="line-height: 0">{{$project_name}} ({{$faculty_name}}) - GV </p>
            </div>
        </div>
        <h6>Voucher #: {{$voucher->voucher_no}}</h6>
        <h6>Acc # : {{$bank_details->account_no}}</h6>
        <h6>{{$bank_details->branch_name}}</h6>

        <div class="mt-2">
            <p style="font-size: 12px;">Issued Date: <strong>{{date('d-m-Y',strtotime($voucher->issue_date))}}</strong></p>
            <p style="line-height: 0;font-size: 12px;">Due Date: <strong>{{$nextDate}}</strong></p>
        </div>
        <p style="font-size: 12px;">Payment Method: <strong>Cash by Voucher Payment</strong></p>
        {{--        <p class="mt-2" style="line-height: 0;font-size: 12px;">Batch ID: </p>--}}
        {{--        <p style="line-height: 0;font-size: 12px;">Std ID: </p>--}}
        <p style="line-height: 0;font-size: 12px;">Name: <strong>{{$voucher->student_name}}</strong></p>
        <p style="line-height: 0;font-size: 12px;">Applicant ID: <strong>{{$voucher->inquiry_id}}</strong></p>

        <table border="1" style="border-collapse: collapse; width: 100%">
            <tr>
                <th style="background-color: #ececec;padding-left: 5px;padding-right: 5px;font-size: 12px;">Description</th>
                <th style="background-color: #ececec;padding: 5px;font-size: 12px;">Amount</th>
            </tr>
            <tr>
                <td style="padding-left: 5px;padding-right: 5px;font-size: 12px;">
                    Admission Processing Fee
                </td>
                <td style="padding-left: 5px;padding-right: 5px;font-size: 12px;">{{number_format($voucher->amount)}}/=</td>
            </tr>
        </table>
        <p class="pb-5 mt-3">
            {{$amount_in_words}}
        </p>

        <div class="row mt-2">
            <div class="col-md-6">
                <div style="border-bottom: 1px solid black; width: 100%"></div>
                <p class="text-center mt-3 font-weight-bold" style="font-size: 12px;">Cashier`s <br> Sign</p>
            </div>
            <div class="col-md-6">
                <div style="border-bottom: 1px solid black; width: 100%"></div>
                <p class="text-center mt-3 font-weight-bold" style="font-size: 12px;">Depositer`s <br> Sign</p>
            </div>
        </div>

        <p class="mt-4" style="font-size: 12px;">By: {{$voucher->student_email}}</p>
        <p class="font-weight-bold" style="font-size: 12px;">For Bank related query / issue contact:</p>
        {{--        <p class="" style="font-size: 12px;">Aqueel Khan (Cash Management UBL)</p>--}}
        {{--        <p class="" style="font-size: 12px;" style="line-height: 0">Email: aqueel.khan@ubl.com.pk </p>--}}
    </div>

</div>
<script>
    function downloadPDF() {
        const element = document.getElementById('content');
        const opt = {
            margin: [0.2, 0.2, 0.2, 0.2], // Margin values in inches [top, right, bottom, left]
            filename: 'voucher.pdf',
            image: { type: 'jpeg', quality: 0.98 },
            // html2canvas: { scale: 2 },
            jsPDF: { unit: 'in', format: 'letter', orientation: 'landscape' }
        };
        html2pdf().set(opt).from(element).save();
    }
</script>
<script>

</script>

</body>
</html>
