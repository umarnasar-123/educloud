@extends('layout.finance_main')
@section('title', 'APPROVAL BPV ')

@section('main')

    <style>
        div#ui-datepicker-div {
            width: 350px;
        }

        ::-webkit-scrollbar {
            width: 15px;
        }

        ::-webkit-scrollbar-track {
            box-shadow: inset 0 0 5px grey;
        }

        ::-webkit-scrollbar-thumb {
            background: #333f4f;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #333F4F;
        }

        .form-head {
            background: #333f4f;
            color: #fff;
            padding: 10px;
            border-radius: 10px;
        }

        .Btn {
            background: #333F4F;
        }

        .form-head h4 {
            font-weight: 500;
            line-height: 1;
        }

        .form-box {
            border: 3px solid #333F4F;
            padding: 15px;
            border-radius: 10px;
        }

        form.form-box.form.pt-3:hover {
            box-shadow: 5px 5px 5px #333F4F;
            transition: all 0.9s ease;
        }

        .white-box {
            border: 2px solid #fff;
            border-radius: 10px;
        }

        table thead tr th {
            background: #333f4f;
            color: #fff;
            position: sticky;
            top: 0;
            z-index: 1;
        }

        tbody tr td {
            border: 2px solid #333F4F !important;
        }

        .form-box input:hover {
            box-shadow: 0 3px 12px 0 #333F4F;
            transition: all 0.9s ease;
            font-weight: 500;
            background: #fff;
            color: #333F4F;
        }

        .form-box input {
            border: 2px solid #333F4F !important;
            border-radius: 5px !important;
            background: #fff !important;
        }

        .select2-container {
            border: 2px solid #333F4F !important;
            border-radius: 5px !important;
        }

        .select2-container:hover {
            box-shadow: 0 3px 12px 0 #333F4F;
            transition: all 0.9s ease;
            font-weight: 500;
            background: #fff;
            border-radius: 5px;
            color: #333F4F;
        }

        #submitBtn:hover {
            box-shadow: 0 3px 12px 0 #333F4F;
            transition: all 0.9s ease;
            font-weight: 600;
            background: #fff;
            color: #333F4F;
        }

        #submitBtn {
            background: #333F4F;
        }

        div#ui-datepicker-div {
            width: 350px;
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

        .font-weight-bold {
            font-weight: 600 !important;
        }

        label.mb-0.font-weight-bold {
            font-size: 16px;
        }

        .col-md-1 {
            padding-bottom: 6px;
            border-bottom: 1px solid #edf1f5;
        }

        .col-sm-1 {
            padding-bottom: 6px;
            border-bottom: 1px solid #edf1f5;
        }

        .col-md-3 {
            padding-bottom: 4px;
        }

        .col-sm-3 {
            padding-bottom: 4px;
        }

        .col-md-8 {
            margin-left: -9px;
            padding-left: 0px;
            padding-bottom: 4.3px;
        }

        .col-md-5 {
            margin-left: -9px;
            padding-left: 0px;
            padding-bottom: 4.3px;
        }

        .row-with-shadow {
            box-shadow: 6px 12px 6px rgba(0, 0, 0, 0.1);
        }

        .form-input {
            width: 85%;
        }

        .form-control:disabled,
        .form-control[readonly] {
            opacity: 1 !important;
            padding-bottom: 6px !important;
            text-align: left;

        }

        .select2 {
            text-align: center;
            width: 100% !important;
            min-width: 200px;
            max-width: 100% !important;
        }

        .button {
            display: inline-block;
            text-align: center;
            vertical-align: middle;
            user-select: none;
            background-color: transparent;
            border: 1px solid transparent;
            padding: 0.375rem 0.75rem;
            font-size: .875rem;
            line-height: 1.5;
            border-radius: 0.25rem;
            transition: color .15s ease-in-out, background-color .15s ease-in-out, border-color .15s ease-in-out, box-shadow .15s ease-in-out;
            color: #fff;
            background-color: #03a9f3;
            border-color: #03a9f3;
        }

        th {
            background-color: #333f4f !important;

        }

        .th {
            font-weight: 600 !important;
        }

        .td {
            font-weight: 600 !important;

        }

        input#selectAllCheckbox {
            background: white;
        }

        input#input20 {
            width: 100px !important;
        }

        input#result0 {
            width: 100px !important;
        }

        /* Image styles */
        #fileViewer img {
            width: 100%;
            height: auto;
            max-height: 80vh;
            object-fit: contain;
        }

        .form-head {
            background: #333f4f;
            color: #fff;
            padding: 10px;
            border-radius: 10px;
        }

        .form-head h4 {
            font-weight: 500;
            line-height: 1;
        }

        .white-box {
            border: 2px solid #fff;
            border-radius: 10px;
        }

        .fixed-header .page-wrapper,
        .fixed-layout .page-wrapper {
            padding-top: 17px !important;
        }

        .expened-text {
            min-width: 200px;
            display: block;
            width: 100%;
            padding: 0.375rem 0.75rem;
            font-size: 1rem;
            line-height: 1.5;
            color: #495057;
            background-color: #fff;
            background-clip: padding-box;
            border: 1px solid #ced4da;
            border-radius: 0.25rem;
            transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
        }

        .expened-text:focus {
            border-color: #80bdff;
            outline: 0;
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
        }

        .fileItem {
            display: grid;
            grid-template-columns: auto auto;
            align-items: center;
            border: 1px solid #ccc;
            border-radius: 5px;
            padding: 5px 10px;
            margin-bottom: 5px;
        }

        .form-control:disabled,
        .form-control[readonly] {
            opacity: 1 !important;
            padding-bottom: 6px !important;
            text-align: center;

        }

        table thead tr th {
            background: #333f4f;
            color: #fff;
            position: sticky;
            top: 0;
            z-index: 1;
        }

        tbody tr td {
            border: 2px solid #333F4F !important;
        }

        .table thead tr th {
            font-size: 12px;
        }

        tbody tr td {
            font-size: 12px;
        }

        .btn-clr {
            background-color: #333f4f;
        }

        .btn-clr:hover {
            color: #333f4f;
            background: #fff;
            border: 1px solid #333f4f;
            transition: 0.8s;
            -webkit-transition-duration: 0.4s;
            transition-duration: 0.4s;
            box-shadow: 0 12px 16px 0 rgba(0, 0, 0, 0.24), 0 17px 50px 0 rgba(0, 0, 0, 0.19);
        }
    </style>

    <div class="card">

        <div class="card-body">
            <div>
                <div class="form-head mb-2 text-center">
                    <div class="white-box p-1">
                        <h4>PURCHASE MANAGEMENT SYSTEM</h4>
                        <h4>HAMDARD UNIVERSITY</h4>
                        <h4>APPROVAL FOR BANK PAYMENT VOUCHER</h4>
                    </div>
                </div>
            </div>

            {{-- container --}}
            <div class="row">
                <div class="col-md-12">
                    <svg xmlns="http://www.w3.org/2000/svg" style="display: none;">
                        <symbol id="check-circle-fill" fill="currentColor" viewBox="0 0 16 16">
                            <path
                                d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z" />
                        </symbol>
                        <symbol id="info-fill" fill="currentColor" viewBox="0 0 16 16">
                            <path
                                d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16zm.93-9.412-1 4.705c-.07.34.029.533.304.533.194 0 .487-.07.686-.246l-.088.416c-.287.346-.92.598-1.465.598-.703 0-1.002-.422-.808-1.319l.738-3.468c.064-.293.006-.399-.287-.47l-.451-.081.082-.381 2.29-.287zM8 5.5a1 1 0 1 1 0-2 1 1 0 0 1 0 2z" />
                        </symbol>
                        <symbol id="exclamation-triangle-fill" fill="currentColor" viewBox="0 0 16 16">
                            <path
                                d="M8.982 1.566a1.13 1.13 0 0 0-1.96 0L.165 13.233c-.457.778.091 1.767.98 1.767h13.713c.889 0 1.438-.99.98-1.767L8.982 1.566zM8 5c.535 0 .954.462.9.995l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 5.995A.905.905 0 0 1 8 5zm.002 6a1 1 0 1 1 0 2 1 1 0 0 1 0-2z" />
                        </symbol>
                    </svg>


                </div>
            </div>

        </div>
    </div>

    <div class="card show_table">

        <div class="card-body">
            <h4 class="card-title"></h4>
            <h6 class="card-subtitle"></h6>
            <div class="table-responsive  scrollitm-t-40">
                <button onclick="approval('approved')" class="btn btn-success">Approved</button>
                <button onclick="approval('reject')" class="btn btn-danger">Reject</button>

                <div class="modal fade" id="exampleModalCenter" tabindex="-1" role="dialog"
                    aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLongTitle">All Documents</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">

                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                {{-- <button type="button" class="btn btn-primary">Save changes</button> --}}
                            </div>
                        </div>
                    </div>
                </div>
                <table id="example23" class="display nowrap text-center table table-hover table-striped table-bordered"
                    cellspacing="0" width="100%">

                    <thead>
                        <tr>
                            <th></th>
                            <th>Transaction ID</th>
                            <th>std ledger</th>
                            <th>Type</th>

                            <th>Beneficriary</th>
                            <th>Company Code</th>
                            <th>Previous Step</th>
                            <th>Step</th>
                            <th>Amount</th>
                            <th>Current Employee Name</th>
                            <th>Status</th>
                            <th>Action</th>


                        </tr>
                    </thead>

                    <tbody>

                        @foreach ($results as $statement)
                            <tr>
                                <th style="text-align:center;"> <input type="checkbox" class="checkbox"
                                        value="{{ $statement->transaction_id }}" data-step="{{ $statement->step }}"></th>
                                <td>{{ $statement->transaction_id }} <a target="_blank"
                                        href="/acc/bankpayment/pdf/{{ $statement->transaction_id }}">
                                        <i style="color: #3a825f;" class="fas fa-print mr-4"></i>
                                    </a></td>
                                <td>


                                    @php
                                        $get_student_id = DB::table('transactions_detail')
                                            ->where('transaction_id', $statement->transaction_id)
                                            ->whereNotNull('student_id')
                                            ->first();
                                    @endphp
                                    {{-- @foreach ($statement->student_ids as $std)
                                    @if ($statement->return_type == 7)
                                    <a target="_blank" style="color: blue"
                                    href="{{ url('studentcenter/accounts/ledger/fee-ledger-pdf/sd/' . encrypt( $std->student_id)) }}">
                                    {{$std->student_id}}
                                </a>
                                <hr>
                                    @elseif ($statement->return_type == 21)
                                    <a target="_blank" style="color: blue"
                                    href="{{ url('studentcenter/accounts/ledger/hostel/fee-ledger-pdf/sd/' . encrypt( $std->student_id)) }}">
                                    {{$std->student_id}}
                                </a>
                                <hr>
                                    @endif
                                  
                              
                                
                                  
                                    @endforeach --}}
                                    @if (isset($get_student_id))
                                        @if ($statement->return_type == 7)
                                            <a target="_blank" style="color: blue"
                                                href="{{ url('studentcenter/accounts/ledger/fee-ledger-pdf/sd/' . encrypt($get_student_id->student_id)) }}">
                                                {{ $std->student_id }}
                                            </a>
                                            <hr>
                                        @elseif ($statement->return_type == 21)
                                            <a target="_blank" style="color: blue"
                                                href="{{ url('studentcenter/accounts/ledger/hostel/fee-ledger-pdf/sd/' . encrypt($get_student_id->student_id)) }}">
                                                {{ $std->student_id }}
                                            </a>
                                            <hr>
                                        @endif
                                    @endif





                                </td>
                                <td>{{ $statement->type }}</td>
                                <td>{{ isset($statement->beneficiary) ? $statement->beneficiary : $statement->pay_to }}</td>

                                <td>{{ $statement->company_code }}</td>
                                {{-- <td>{{ $statement->voucher_type }}</td> --}}
                                <td>
                                    @if ($statement->previous_step_status != 'N/A')
                                        <a style="background-color: #00c292" class="btn btn-success"
                                            href="">{{ $statement->previous_step_status }} by
                                            {{ $statement->previous_step_emp_name }}</a>
                                    @else
                                        N/A
                                    @endif
                                </td> <!-- Displayed as "Employee Name" -->
                                <td>{{ $statement->step }}</td>
                                <td>{{ $statement->amount }}</td>
                                <td>{{ $statement->current_step_emp_name }} </td>
                                <td><a class="btn btn-warning">{{ $statement->status }} </a>
                                </td>
                                <td><button type="button" class="btn btn-primary" data-toggle="modal"
                                        data-target="#exampleModalCenter"
                                        onclick="getdocs({{ $statement->transaction_id }})" class="btn btn-primary">All
                                        docs</button></td>

                            </tr>
                        @endforeach




                    </tbody>

                </table>
            </div>
        </div>
    </div>
    <script>
        function getdocs(id) {
            $('.modal-body').html('')
            var baseUrl = "{{ asset('public/petty_cash/voucher') }}";
            var baseUrl1 = "{{ asset('public/bank_payment/docs') }}";


            // alert(1)
            // Get the value of data-jv
            var transactionId = id;
            // AJAX request
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $.ajax({
                url: '/bankpayment/getdocs', // Replace with your actual endpoint
                type: 'POST', // Use the appropriate HTTP method (GET, POST, etc.)
                data: {
                    id: transactionId, // Pass the transaction ID
                    // Add any other data you want to send
                },
                success: function(response) {
                    if (response.status) {
                        if (response.type == 'jv') {

                            html = ''
                            for (let index = 0; index < response.pcra.length; index++) {

                                html +=
                                    `<a target="_blank" href="/acc/pettycash/reimbursementadvice/pdf/${response.pcra[index]}"><h5>Petty cash Reimburement No ${response.pcra[index]}</h5> <br></a>`

                                html += '<h4>Bills :</h4><br>'



                                for (let index1 = 0; index1 < response.data[index].length; index1++) {

                                    html +=
                                        `<a target="_blank" href="${baseUrl}/${response.data[index][index1].bill}"><h5>Bill: ${index1}</h5> </a>`;

                                    // $html += '<p>Bills no '++'</p>'
                                    console.log(response.data[index][index1])

                                }
                                html += '<hr>'
                            }

                            for (let index = 0; index < response.jv_s.length; index++) {
                                html +=
                                    `<a target="_blank" href="/acc/pettycash/journalvoucher/pdf/${response.jv_s[index]}"><br>Journal Voucher: ${response.jv_s[index]}</a>`;

                            }
                            html += '<hr>'

                            if (response.add.length > 0) {


                                html += '<h4>Additional Documents</h4>'

                                for (let index1 = 0; index1 < response.add.length; index1++) {

                                    html +=
                                        `<a target="_blank" href="${baseUrl1}/${response.add[index1]}"><h5>Docs: ${index1}</h5> </a>`;

                                    // $html += '<p>Bills no '++'</p>'


                                }
                                html += '<hr>'
                            }
                            if (response.fbr_doc) {
                                url1 = "{{ asset('public/vendor/invoice') }}"

                                html +=
                                    `<a target="_blank" href="${url1}/${response.fbr_doc}"><h5>FBR docs </h5> </a>`
                                html += '<hr>'
                            }
                            html +=
                                `<a target="_blank" href="/acc/bankpayment/pdf/${transactionId}"><h5>Bank Payment ${transactionId}</h5> </a>`
                            $('.modal-body').html('')
                            $('.modal-body').html(html)





                        } else if (response.type == 'rapv') {
                            url1 = "{{ asset('public/vendor/invoice') }}"
                            html = ''
                            for (let index = 0; index < response.loi.length; index++) {
                                html +=
                                    `<a target="_blank" href="/letter/indent/pdf/${response.loi[index]}"><br>Loi No: ${response.loi[index]}</a>`;

                            }
                            html += '<hr>'


                            for (let index = 0; index < response.vend_doc.length; index++) {
                                url = "{{ asset('public/vendor/quotations') }}"
                                html +=
                                    `<a target="_blank" href="${url}/${response.vend_doc[index]}"><br>vendor document</a>`;

                            }
                            html += '<hr>'
                            for (let index = 0; index < response.cs.length; index++) {
                                html +=
                                    `<a target="_blank" href="/comparative/statement/print/${response.cs[index]}"><br>CS No: ${response.cs[index]}</a>`;

                            }
                            html += '<hr>'

                            for (let index = 0; index < response.po.length; index++) {

                                html +=
                                    `<a target="_blank" href="/purchase_order/print/${response.po[index]}/single"><br>Po No: ${response.po[index]}</a>`;

                            }
                            html += '<hr>'

                            for (let index = 0; index < response.jv_s.length; index++) {
                                html +=
                                    `<a target="_blank" href="/acc/pettycash/journalvoucher/pdf/${response.jv_s[index]}"><br>Journal Voucher: ${response.jv_s[index]}</a>`;

                            }
                            html += '<hr>'

                            html +=
                                `<a target="_blank" href="${url1}/${response.fbr_doc}"><h5>FBR docs </h5> </a>`
                            html += '<hr>'
                            if (response.add.length > 0) {


                                html += '<h4>Additional Documents</h4>'

                                for (let index1 = 0; index1 < response.add.length; index1++) {

                                    html +=
                                        `<a target="_blank" href="${baseUrl1}/${response.add[index1]}"><h5>Docs: ${index1}</h5> </a>`;

                                    // $html += '<p>Bills no '++'</p>'


                                }
                                html += '<hr>'
                            }

                            html +=
                                `<a target="_blank" href="/acc/bankpayment/pdf/${transactionId}"><h5>Bank Payment ${transactionId}</h5> </a>`
                            $('.modal-body').html('')
                            $('.modal-body').html(html)
                        } else if (response.type == 'INV') {

                            url2 = "{{ asset('public/vendor/invoice') }}"
                            var url4 = '/public/financial_advice';
                            var url3 = '/public/goods_received_note';


                            html = ''
                            for (let index = 0; index < response.loi.length; index++) {
                                html +=
                                    `<a target="_blank" href="/letter/indent/pdf/${response.loi[index]}"><br>Loi No: ${response.loi[index]}</a>`;

                            }


                            html += '<hr>'
                            for (let index = 0; index < response.vend_doc.length; index++) {
                                url = "{{ asset('public/vendor/quotations') }}"
                                html +=
                                    `<a target="_blank" href="${url}/${response.vend_doc[index]}"><br>vendor document</a>`;

                            }
                            html += '<hr>'
                            for (let index = 0; index < response.fa_file.length; index++) {
                                if (index == 0) {
                                    html += '<h6>vendor invoice by vendor:</h6>'
                                }
                                if (response.fa_file[index] != null) {
                                    html +=
                                        `<a target="_blank" href="${url4}/${response.fa_file[index]}" ><br>Vendor docs</a>`;
                                }


                            }
                            for (let index = 0; index < response.grn_file.length; index++) {
                                if (index == 0) {
                                    html += '<h6>DC Challan:</h6>'
                                }
                                if (response.grn_file[index] != null) {
                                    html +=
                                        `<a target="_blank" href="${url3}/${response.grn_file[index]}" ><br>DC docs</a>`;
                                }


                            }
                            for (let index = 0; index < response.cs.length; index++) {
                                html +=
                                    `<a target="_blank" href="/comparative/statement/print/${response.cs[index]}"><br>CS No: ${response.cs[index]}</a>`;

                            }
                            html += '<hr>'

                            for (let index = 0; index < response.po.length; index++) {

                                html +=
                                    `<a target="_blank" href="/purchase_order/print/${response.po[index]}/single"><br>Po No: ${response.po[index]}</a>`;

                            }
                            html += '<hr>'
                            for (let index = 0; index < response.grn.length; index++) {
                                html +=
                                    `<a target="_blank" href="/goods/received/notes/pdf/${response.grn[index]}"><br>Grn No: ${response.grn[index]}</a>`;

                            }
                            html += '<hr>'


                            for (let index = 0; index < response.fa.length; index++) {
                                html +=
                                    `<a target="_blank" href="/pdf/financialadvice/${response.fa[index]}"><br>FA No: ${response.fa[index]}</a>`;

                            }
                            html += '<hr>'

                            for (let index = 0; index < response.vi_s.length; index++) {
                                html +=
                                    `<a target="_blank" href="/pdf/vendorinvoice/${response.vi_s[index]}"><br>Vendor Invoice: ${response.vi_s[index]}</a>`;

                            }
                            html += '<hr>'
                            html +=
                                `<a target="_blank" href="${url2}/${response.fbr_doc}"><h5>FBR docs </h5> </a>`

                            html += '<hr>'
                            html += '<h4>Additional Documents</h4>'

                            if (response.add.length > 0) {


                                html += '<h4>Additional Documents</h4>'

                                for (let index1 = 0; index1 < response.add.length; index1++) {

                                    html +=
                                        `<a target="_blank" href="${baseUrl1}/${response.add[index1]}"><h5>Docs: ${index1}</h5> </a>`;

                                    // $html += '<p>Bills no '++'</p>'


                                }
                                html += '<hr>'
                            }
                            html +=
                                `<a target="_blank" href="/acc/bankpayment/pdf/${transactionId}"><h5>Bank Payment ${transactionId}</h5> </a>`

                            $('.modal-body').html('')
                            $('.modal-body').html(html)
                        } else {
                            url2 = "{{ asset('public/vendor/invoice') }}"

                            console.log('hi')
                            html = ''
                            html += '<h4>Additional Documents</h4>'

                            for (let index1 = 0; index1 < response.add.length; index1++) {

                                html +=
                                    `<a target="_blank" href="${baseUrl1}/${response.add[index1]}"><h5>Docs: ${index1}</h5> </a>`;

                                // $html += '<p>Bills no '++'</p>'


                            }
                            html += '<hr>'
                            html += '<hr>'
                            html +=
                                `<a target="_blank" href="${url2}/${response.fbr_doc}"><h5>FBR docs </h5> </a>`
                            html +=
                                `<a target="_blank" href="/acc/bankpayment/pdf/${transactionId}"><h5>Bank Payment ${transactionId}</h5> </a>`
                            $('.modal-body').html('')
                            $('.modal-body').html(html)
                        }
                        // $('#exampleModalCenter').show()

                    }
                    // Handle the success response
                    console.log('Success:', response);
                    // You can update the modal content here if needed
                },
                error: function(xhr, status, error) {
                    // Handle any errors
                    console.error('Error:', error);
                }
            })

        }

        function approval(action) {
            // alert('hi')
            var checkedItems = [];
            $('.checkbox:checked').each(function() {
                checkedItems.push({
                    value: $(this).val(),
                    step: $(this).data('step')
                });
            });
            console.log(checkedItems.length)
            if (checkedItems.length > 0) {
                // alert('hi')
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                $.ajax({
                    type: 'POST',
                    url: '/acc/bankpayment/change/multiple/status',
                    data: {
                        item: checkedItems,
                        action: action
                    },

                    beforeSend: function() {
                        $('.loader').show();
                    },

                    complete: function() {
                        $('.loader').hide();
                    },

                    success: function(data) {


                        window.location.reload(true);


                    }
                })
            } else {
                alert('Please select atleast one record to approve');
            }
            // console.log('Action:', action);
            // console.log('Checked Values:', checkedValues);
        }
    </script>
@endsection


@section('script')
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- select2 -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0/js/select2.min.js"></script>

    <script src="https://cdn.datatables.net/datetime/1.5.4/js/dataTables.dateTime.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.2/moment.min.js"></script>




    <script>
        $(document).ready(function() {

            $('#example23').DataTable({
                responsive: false,
                order: [
                    [0, 'desc']
                ], // Change the 0 to the index of the column you want to sort by
                // Uncomment and configure buttons if needed
                dom: 'Bfrtip',
                buttons: [
                    'csv', 'excel'
                ]
            });

        });
    </script>


@endsection
