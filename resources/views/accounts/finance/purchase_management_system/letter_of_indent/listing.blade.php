@extends('layout.finance_main')
@section('title', 'LETTER OF INDENT LISTING')

@section('main')

    <style>
        div#ui-datepicker-div {
            width: 350px;
        }

        .modal-content {
            width: 150% !important
        }

        .live-icon {
            display: inline-block;
            position: relative;
            top: calc(50% - 5px);
            background-color: red;
            width: 10px;
            height: 10px;
            margin-left: 20px;
            border: 1px solid rgba(black, 0.1);
            border-radius: 50%;
            z-index: 1;

            &:before {
                content: "";
                display: block;
                position: absolute;
                background-color: rgba(red, 0.6);
                width: 100%;
                height: 100%;
                border-radius: 50%;
                animation: live 2s ease-in-out infinite;
                z-index: -1;
            }
        }

        @keyframes live {
            0% {
                transform: scale(1, 1);
            }

            100% {
                transform: scale(3.5, 3.5);
                background-color: rgba(red, 0);
            }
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
        th {
            background-color: #333f4f !important;

        }

        .th {
            font-weight: 600 !important;
        }

        .td {
            font-weight: 600 !important;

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

        .button-57 {
            position: relative;
            overflow: hidden;
            border: 1px solid #18181a;
            color: #18181a;
            display: inline-block;
            font-size: 15px;
            line-height: 15px;
            padding: 18px 18px 17px;
            text-decoration: none;
            cursor: pointer;
            background: #fff;
            user-select: none;
            -webkit-user-select: none;
            touch-action: manipulation;
        }

        .button-57 span:first-child {
            position: relative;
            transition: color 600ms cubic-bezier(0.48, 0, 0.12, 1);
            z-index: 10;
        }

        .button-57 span:last-child {
            color: white;
            display: block;
            position: absolute;
            bottom: 0;
            transition: all 500ms cubic-bezier(0.48, 0, 0.12, 1);
            z-index: 100;
            opacity: 0;
            top: 50%;
            left: 50%;
            transform: translateY(225%) translateX(-50%);
            height: 14px;
            line-height: 13px;
        }

        .button-57:after {
            content: "";
            position: absolute;
            bottom: -50%;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgb(228, 7, 7);
            transform-origin: bottom center;
            transition: transform 600ms cubic-bezier(0.48, 0, 0.12, 1);
            transform: skewY(9.3deg) scaleY(0);
            z-index: 50;
        }

        .button-57:hover:after {
            transform-origin: bottom center;
            transform: skewY(9.3deg) scaleY(2);
        }

        .button-57:hover span:last-child {
            transform: translateX(-50%) translateY(-100%);
            opacity: 1;
            transition: all 900ms cubic-bezier(0.48, 0, 0.12, 1);
        }

        .text-danger{
    font-weight: 600 !important;
}

.text-success{
    font-weight: 600 !important;
}
        
    </style>

    <div class="card">

        <div class="card-body">
            <div>
                <div class="form-head mb-2 text-center">
                    <div class="white-box p-1">
                        <h4>PURCHASE MANAGEMENT SYSTEM</h4>
                        <h4>HAMDARD UNIVERSITY</h4>
                        <h4>LETTER OF INDENT</h4>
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

                    @if (session()->has('success'))
                        <div class="alert alert-success d-flex align-items-center" role="alert">
                            <svg class="bi flex-shrink-0 me-2" style="width: 30px; height: 19px;" role="img"
                                aria-label="Success:">
                                <use xlink:href="#check-circle-fill" />
                            </svg>
                            {{ session()->get('success') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger d-flex align-items-center" role="alert">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li><svg class="bi flex-shrink-0 me-2" style="margin-top: -2px;" width="23px"
                                            height="16px" role="img" aria-label="Danger:">
                                            <use xlink:href="#exclamation-triangle-fill" />
                                        </svg>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>
    <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLongTitle">LIVE LOI TRACKING</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="table-container">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>Request for Purchase</th>
                                    <th>Quotation for LOI</th>
                                    <th>Comparative Statement</th>
                                    <th>Purchase Order</th>
                                    <th>Parcel Received</th>
                                    <th>Message</th>
                                </tr>
                            </thead>
                            <tbody id="tracking">
                                <tr>
                                    <td id="rfp_no"></td>
                                    <td id="rfq_no"></td>
                                    <td id="cs_no"></td>
                                    <td id="po_no"></td>
                                    <td id="grn_no"></td>
                                    <td id="message"></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <div class="card show_table">
  

        <div class="card-body">
            <h4 class="card-title"></h4>
            <h6 class="card-subtitle"></h6>
            <a href="{{ route('pur-letter-ofIndent') }}" type="button" class="btn btn-dropbox Btn">Back</a>
            <div class="table-responsive  scrollitm-t-40">
                <table id="example23" class="display nowrap text-center table table-hover table-striped table-bordered"
                    cellspacing="0" width="100%">

                    <thead>
                        <tr>
                            <th></th>
                            {{-- <th>Indent Status</th> --}}
                            <th>Admin Approval Status</th>
                            <th>HOD Approval </th>
                            @if (collect($loiDataList)->contains(function ($item) {
                                    return $item->hod_approval === 'reverted';
                                }))

                                <th>Edit Reverted Loi</th>
                                @if (collect($loiDataList)->contains(function ($item) {
                                        return $item->hod_approval === 'reverted' && $item->admin_approval === 'Reverted';
                                    }))
                                    <th>Admin Reason To To Revet Loi</th>
                                    <th>Admin Reverted By</th>
                                @endif
                                <th>HOD Reason To Revet Loi</th>
                                <th>HOD Reverted By</th>
                            @endif
                            {{-- @if (collect($loiDataList)->contains(function ($item) {
        return $item->hod_approval === 'reverted';
    }))
                                <th>Edit Reverted Loi</th>
                                <th>HOD Reason To Revet Loi</th>
                                <th>HOD Reverted By</th>
                            @endif --}}
                            <th>S.No.</th>
                            <th>Loi No.</th>
                            <th>Posting Date</th>
                            <th>Budget Year</th>
                            {{-- <th>Budget Status by Total Cost</th>
                            <th>Budget Short by Rs.</th> --}}
                            <th>Company</th>
                            <th>Project</th>
                            <th>Institute</th>
                            <th>Faculty</th>
                            {{-- <th>Expense Account</th> --}}
                            <th>Detail Expense Account</th>
                            {{-- <th>Budget Status by Total Cost</th>
                            <th>Budget Short by RS.</th> --}}
                            {{-- <th>Remarks of Store</th>
                            <th>Remarks of Tech.Department</th>
                            <th>Remarks of Admin</th> --}}
                            <th>Total of Required Qty</th>
                            {{-- <th>Total of Qty Available in Store</th>
                            <th>Total of Price of Last Item Purchased</th>
                            <th>Total of Total Cost by Last Item Purchased</th>
                            <th>Total of Budget Available</th> --}}
                            <th>Description</th>
                            <th>Remarks Of Admin</th>
                            <th>Remarks Of HOD</th>
                            {{-- <th>Action</th> --}}
                        </tr>
                    </thead>

                    <tbody>

                        @php
                            $hideColumns = collect($loiDataList)->contains(function ($item) {
                                return isset($item->admin_approval) &&
                                    isset($item->hod_approval) &&
                                    $item->admin_approval === 'Reverted' &&
                                    $item->hod_approval === 'reverted';
                            });
                            $hideColumnsHOD = collect($loiDataList)->contains(function ($item) {
                                return isset($item->hod_approval) && $item->hod_approval === 'reverted';
                            });
                        @endphp

                        @foreach ($loiDataList as $item)
                            <tr>
                              
                                <td>

                                    <form action="{{ route('tracking-live') }}" method="POST" target="_blank">
                                        @csrf
                                        <input type="hidden" name="loi_no" value="{{ $item->loi_no }}">
                                        <button type="submit" class="btn btn-dark">
                                            <span class="text">Tracking</span>
                                        </button>
                                    </form>
                                
                                </td>
                                {{-- <td>
                                    @if (isset($item->closed_status))
                                        <span style="font-size: 13px; font-weight: 600; background: #333f4f;"
                                            class="badge badge-danger">
                                            {{ $item->closed_status }}
                                        </span>
                                    @elseif(isset($item->indent_status))
                                        <span style="font-size: 13px; font-weight: 600; background: #333f4f;"
                                            class="badge badge-danger">
                                            {{ $item->indent_status }}
                                        </span>
                                    @else
                                    <span style="font-size: 13px; font-weight: 600; background: #333f4f;"
                                    class="badge badge-danger">
                                    @if (!is_null($item->indent_status && $item->closed_status))
                                  
                                    Processing
                                @endif
                                </span>
                                    @endif
                                </td> --}}
                                <td>
                                    @if (isset($item->admin_approval) && $item->admin_approval == 'Approved')
                                        <span style="font-size: 13px; font-weight: 600;"
                                            class="badge badge-success">{{ $item->admin_approval }}</span>
                                    @elseif(isset($item->admin_approval) && $item->admin_approval == 'Rejected')
                                        <span style="font-size: 13px; font-weight: 600;"
                                            class="badge badge-danger">{{ $item->admin_approval }}</span>
                                    @elseif (isset($item->admin_approval) && $item->admin_approval == 'Pending')
                                        <span style="font-size: 13px; font-weight: 600;"
                                            class="badge badge-danger">{{ $item->admin_approval }}</span>
                                    @else
                                        <a style="font-size: 13px; font-weight: 600;"
                                            class="badge badge-info">{{ $item->admin_approval }}</a>
                                    @endif
                                </td>
                                <td>
                                    @if (isset($item->hod_approval))
                                        @if ($item->hod_approval == 'approved')
                                            <span style="font-size: 13px; font-weight: 600;"
                                                class="badge badge-success">{{ $item->hod_approval }}</span>
                                        @elseif ($item->hod_approval == 'reject')
                                            <span style="font-size: 13px; font-weight: 600;"
                                                class="badge badge-danger">{{ $item->hod_approval }}</span>
                                        @elseif ($item->hod_approval == 'pending')
                                            <span style="font-size: 13px; font-weight: 600;"
                                                class="badge badge-danger">{{ $item->hod_approval }}</span>
                                        @elseif ($item->hod_approval == 'reverted')
                                            <span
                                                style="font-size: 13px; font-weight: 600; color: #856404; background-color: #fdf3c4; border-radius: 4px; padding: 2px 8px; border: 1px solid #ffeeba; box-shadow: 0px 1px 3px rgba(0,0,0,0.1);"
                                                class="badge">{{ $item->hod_approval }}</span>
                                        @else
                                            <a style="font-size: 13px; font-weight: 600;"
                                                class="badge badge-info">{{ $item->hod_approval }}</a>
                                        @endif
                                    @endif
                                </td>

                                @if ($hideColumnsHOD)
                                    <td>
                                        @if (isset($item->hod_approval) && $item->hod_approval === 'reverted')
                                            <a href="{{ route('loi-edit') }}?id={{ $item->loi_no }}" target="_blank"
                                                class="btn btn-primary">Edit</a>
                                        @endif
                                    </td>
                                    @if ($hideColumns)
                                        <td>
                                            @if (isset($item->admin_approval) &&
                                                    isset($item->hod_approval) &&
                                                    $item->admin_approval === 'Reverted' &&
                                                    $item->hod_approval === 'reverted')
                                                {{ $item->admin_revert_reason }}
                                            @endif
                                        </td>
                                        <td>
                                            @if (isset($item->admin_approval) &&
                                                    isset($item->hod_approval) &&
                                                    $item->admin_approval === 'Reverted' &&
                                                    $item->hod_approval === 'reverted')
                                                {{ $item->admin_revert_by }} - {{ $item->revert_emp_name }}
                                            @endif
                                        </td>
                                    @endif
                                    <td>
                                        @if (isset($item->hod_approval) && $item->hod_approval === 'reverted')
                                            {{ $item->hod_approval_reason }}
                                        @endif
                                    </td>
                                    <td>
                                        @if (isset($item->hod_approval) && $item->hod_approval === 'reverted')
                                            {{ $item->hod_approval_by }} - {{ $item->hod_emp_name }}
                                        @endif
                                    </td>
                                @endif

                                <td>
                                    <a target="_blank" href="/letter/indent/pdf/{{ $item->loi_no }}">
                                        <i style="color: #3a825f;" class="fas fa-print mr-4"></i>
                                    </a>{{ $loop->iteration }}
                                </td>
                                <td>{{ $item->loi_no }}</td>
                                <td>{{ \Carbon\Carbon::parse($item->created_at)->format('d-m-Y') }}</td>
                                <td>{{ $item->year_name }}</td>
                                <td>{{ $item->company_code }} -({{ $item->company_name }})</td>
                                <td>{{ $item->project_id }} -({{ $item->project_name }})</td>
                                <td>{{ $item->institute_id }} -({{ $item->institute_name }})</td>
                                <td>{{ $item->faculty_id }} -({{ $item->faculty_name }})</td>
                                <td>
                                    {{ $item->gl_acc_id }}
                                    {{ $item->gl_acc_id ? '- (' . $item->gl_name . ')' : 'null' }}
                                </td>
                                <td>{{ $item->total_of_required_qty }}</td>
                                <td>{{ $item->description }}</td>
                                <td>{{ $item->remarks_of_admin }}</td>
                                <td>
                                    @if ((isset($item->hod_approval) && $item->hod_approval === 'approved') || $item->hod_approval === 'reject')
                                        {{ $item->hod_approval_reason }}
                                    @endif
                                </td>
                            </tr>
                        @endforeach


                    </tbody>

                </table>
            </div>
        </div>
    </div>
    <script>
 function gettracking($loi) {
    $('#exampleModalLongTitle').html('');
    
    // Show 'Loading...' in each cell while waiting for data
    $('#rfp_no').html('<span class="text-primary">Loading...</span>');
    $('#rfq_no').html('<span class="text-primary">Loading...</span>');
    $('#cs_no').html('<span class="text-primary">Loading...</span>');
    $('#po_no').html('<span class="text-primary">Loading...</span>');
    $('#grn_no').html('<span class="text-primary">Loading...</span>');
    $('#message').html('<span class="text-primary">Loading...</span>');

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $.ajax({
        url: '/tracking/live',
        type: 'POST',
        data: { loi: $loi },
        success: function(response) {
            console.log(response);

            if (response.status) {
                $('#exampleModalLongTitle').html('LOI NO: ' + response.data.loi_no + ' TRACKING');
                
                $('#rfp_no').html(response.data.rfp_no ? '<span class="text-success">YES</span>' : '<span class="text-danger">NO</span>');
                $('#rfq_no').html(response.data.rfq_no ? '<span class="text-success">YES</span>' : '<span class="text-danger">NO</span>');
                $('#cs_no').html(response.data.cs_no ? '<span class="text-success">YES</span>' : '<span class="text-danger">NO</span>');
                $('#po_no').html(response.data.po_no ? '<span class="text-success">YES</span>' : '<span class="text-danger">NO</span>');
                $('#grn_no').html(response.data.grn_no ? '<span class="text-success">YES</span>' : '<span class="text-danger">NO</span>');
                $('#message').html(response.message);
            }
            
            // Ensure the modal is shown after data is loaded
            $('#exampleModal').modal('show');
        },
        error: function(xhr, status, error) {
            console.error('Error:', error);
            $('#message').html('<span class="text-danger">Failed to load data.</span>');
        }
    });
}

  </script>
@endsection


@section('script')
    {{-- <script src="{{ asset('assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script> --}}
    <!-- start - This is for export functionality only -->
    {{-- <script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script> --}}

    <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- select2 -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0/js/select2.min.js"></script>


    <script>
        $(document).ready(function() {

            $('#example23').DataTable({
                responsive: false,
                order: [
                    [0, 'desc']
                ], // Change the 0 to the index of the column you want to sort by
                // Uncomment and configure buttons if needed
                // dom: 'Bfrtip',
                // buttons: [
                //     'copy', 'csv', 'excel', 'pdf', 'print'
                // ]
            });

        });
    </script>


@endsection
