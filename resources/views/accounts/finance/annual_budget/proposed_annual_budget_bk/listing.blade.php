{{-- @extends('layout.main') --}}

@extends('layout.finance_main')
@section('title', 'Proposed Annual Budget')

@section('main')

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
<link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">

<link href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css" rel="stylesheet">
</head>
</head>

<style>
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

    .dataTables_scrollHeadInner table {
        width: 100% !important;
        max-width: 100% !important;
    }

    #example23_filter input.form-control.form-control-sm {
        border: 1px solid black;
    }

    table#example23 {
        width: 100% !important;
    }

    .dataTables_scrollHeadInner {
        width: 100% !important;
    }

    button.btn.btn-info {

        /* padding-left: 9.2px;
                                                                                                                                                                                                                                                                                                        padding-right: 9px; */
    }

    label.mb-0.font-weight-bold {
        font-size: 16px;
    }

    .col-md-1 {
        padding-bottom: 6px;
        border-bottom: 1px solid #edf1f5;
        /* max-width: 8.5%; */
    }

    .col-sm-1 {
        padding-bottom: 6px;
        border-bottom: 1px solid #edf1f5;
        /* max-width: 8%; */
    }

    .col-sm-2 {
        padding-bottom: 6px;
        border-bottom: 1px solid #edf1f5;
        /* max-width: 8%; */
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

    .col-md-11 {
        max-width: 91%;
    }

    .row-with-shadow {
        box-shadow: 6px 12px 6px rgba(0, 0, 0, 0.1);
    }

    .checkbox-th {
        display: flex;
        align-items: center;
    }

    .checkbox-th .line {
        flex-grow: 1;
        border-bottom: 1px solid #ccc;
        margin: 0 10px;
    }

    .checkbox-th input[type="checkbox"] {
        margin-right: 5px;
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
        text-align: left;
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

    .checkbox-wrapper {
        --borderColor: #16365c;
        --borderWidth: 0.1em !important;
        margin-block-end: 0.3em !important;
        margin-inline-start: 0.1em !important;
    }

    input#selectAllCheckbox {
        background: white;
    }

    .checkbox-wrapper input[type=checkbox] {
        -webkit-appearance: none;
        appearance: none;
        vertical-align: middle;
        background: transparent;
        font-size: 1.8em;
        border-radius: 0.125em;
        display: inline-block;
        border: var(--borderWidth) solid var(--borderColor);
        width: 0.75em;
        aspect-ratio: 1;
        position: relative;
    }

    .checkbox-wrapper input[type=checkbox]:before,
    .checkbox-wrapper input[type=checkbox]:after {
        content: "";
        position: absolute;
        background: var(--borderColor);
        width: calc(var(--borderWidth) * 3);
        height: var(--borderWidth);
        top: 50%;
        left: 10%;
        transform-origin: left center;
    }

    .checkbox-wrapper input[type=checkbox]:before {
        transform: rotate(45deg) translate(calc(var(--borderWidth) / -2), calc(var(--borderWidth) / -2)) scaleX(0);
        transition: transform 200ms ease-in 200ms;
    }

    .checkbox-wrapper input[type=checkbox]:after {
        width: calc(var(--borderWidth) * 5);
        transform: rotate(-45deg) translateY(calc(var(--borderWidth) * 2)) scaleX(0);
        transform-origin: left center;
        transition: transform 200ms ease-in;
    }

    .checkbox-wrapper input[type=checkbox]:checked:before {
        transform: rotate(45deg) translate(calc(var(--borderWidth) / -2), calc(var(--borderWidth) / -2)) scaleX(1);
        transition: transform 200ms ease-in;
    }

    .checkbox-wrapper input[type=checkbox]:checked:after {
        width: calc(var(--borderWidth) * 5);
        transform: rotate(-45deg) translateY(calc(var(--borderWidth) * 2)) scaleX(1);
        transition: transform 200ms ease-out 200ms;
    }

    .checkbox-wrapper input[type=checkbox]:focus {
        outline: calc(var(--borderWidth) / 2) dotted rgba(0, 0, 0, 0.25);
    }

    .quantity {
        display: inline-flex;
        border: 2px solid #3498db;
        border-radius: 4px;
        overflow: hidden;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .quantity button {
        background-color: #333f4f;
        color: #fff;
        border: none;
        cursor: pointer;
        font-size: 20px;
        width: 30px;
        height: 30px;
        text-align: center;
        transition: background-color 0.2s;
    }

    .quantity button:hover {
        background-color: #2980b9;
    }

    .input-box {
        width: 45px;
        text-align: left;
        border: none;
        padding: 8px 10px;
        font-size: 16px;
        outline: none;
        height: 30px;
        padding: 0px;

    }

    /* Hide the number input spin buttons */
    .input-box::-webkit-inner-spin-button,
    .input-box::-webkit-outer-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }

    .input-box[type="number"] {
        -moz-appearance: textfield;
        text-align: center !important;
    }

    .expened-text {
        min-width: 17px;
        display: block;
        width: 100%;
        padding: 5px 5px;
        font-size: 10px;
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

    input#input20 {
        width: 100px !important;
    }

    input#result0 {
        width: 100px !important;
    }

    .formbold-btn {
        text-align: left;
        font-size: 16px;
        border-radius: 6px;
        padding: 14px 32px;
        border: none;
        font-weight: 600;
        background-color: #6a64f1;
        color: white;
        cursor: pointer;
        width: 45%;
    }

    .formbold-btn:hover {
        box-shadow: 0px 3px 8px rgba(0, 0, 0, 0.05);
    }

    .table thead tr th {

        font-size: 10px;

    }



    tbody tr td {

        font-size: 10px;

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

        .form-box {
            border: 3px solid #333F4F;
            padding: 15px;
            border-radius: 10px;
            /* box-shadow: 10px 10px 5px #333F4F; */
        }

        form.form-box.form.pt-3:hover {
            box-shadow: 5px 5px 5px #333F4F;
            transition: all 0.9s ease;
        }

        .white-box {
            border: 2px solid #fff;
            border-radius: 10px;
        }

        .dept_selectopt,.groupofitemcls,.requirement_selectopt{
            display: none;
        }
        span.select2.select2-container.select2-container--default{

            width: 240px !important;

        }

        th.sorting {
    color: white;
}
.btn-primary.focus, .btn-primary:focus, .btn-primary:hover {
    background-color: #ffffff !important;
    border-color: #000000 !important;
    color: black !important;
}
td {
    font-size: 13px !important;
    font-weight: 500;
}
</style>





        <div class="card mt-lg-n5">

    <div class="card-body">
        {{-- <div class="p-3">
            <h2 class="text-center title" style="font-weight: 700;">BUDGET MANAGEMENT SYSTEM</h2>
            <h3 class="text-center title font-weight-bold">Proposed Annual budget</h3>
        </div> --}}

        <div class="form-head mb-2 text-center">
            <div class="white-box p-1">
                <h4>BUDGET MANAGEMENT SYSTEM</h4>
                <h4>Hamdard University</h4>
                <h4>@yield('title')</h4>
            </div>
        </div>
        {{-- container --}}
        @if (session()->has('status'))
        <div class="row" style="margin-top: 8px !important;">
            <div class="col-md-12">
                <div class="alert alert-success">
                    {{ session()->get('status') }}
                </div>
            </div>
            </div>
                @endif


                @if (session()->has('error'))
                <div class="row" style="margin-top: 8px !important;">
                    <div class="col-md-12">
                        <div class="alert alert-danger">
                            {{ session()->get('error') }}
                        </div>
                    </div>
                    </div>
                        @endif
                
        


            <div class="nav nav-tabs" id="nav-tab" role="tablist"
                style="gap: 3px; display: grid !important; grid-template-columns: 1fr 1fr 1fr 1fr 1fr 1fr 1fr !important;  border-block-start: 2px solid #343a40; padding-top: 10px; padding-bottom: 2%;">
                
                <a href="{{ url('acc/proposedannualbudget/create') }}" class="button nav-link button" style="background-color: #333f4f;">Create New</a>

                    {{-- <button type="button" class="button nav-link button" id="view" style="background-color: #333f4f;">Listing</button> --}}
                    {{-- <button class="nav-item nav-link button" id="nav-veiw-tab" data-toggle="tab" href="#nav-veiw" role="tab"
                    aria-controls="nav-veiw" aria-selected="true" style="background-color: #333f4f;">Save as Draft</button> --}}
                    
                    {{-- <button class="button nav-link button">View</button>
                    <button class="button nav-link button">Edit</button>
                    <button class="button nav-link button">Delete</button>
                    <button class="button nav-link button">Print</button>
                    <button class="button nav-link button">Prepaid By</button>
                    <button class="button nav-link button">Verified By</button>
                    <button class="button nav-link button">Budget Proposed By</button> --}}
                    {{-- <button id="submit_form" class="button nav-link button" style="background-color: #333f4f;">Save</button> --}}
                    <a href="#" class="button nav-link button" style="background-color: #ffffff;color: black;font-weight: 600;border:1px solid black;">Listing</a>
                
                </div>
                <div class="table-responsive  scrollitm-t-40">
                    <table id="example23" class="table table-striped">
    
                        <thead class="bg-blue text-white fw-normal">
                            <tr>
                                <th>S.No.</th>
                                <th style="color: white;">PAB NO</th>
                                <th>Date</th>
                                <th>Budget Year</th>
                                <th>Company</th>
                                <th>Project</th>
                                <th>Faculty</th>
                                <th>Department</th>
                                <th>Institute</th>
                                <th>Budget Type</th>
                                <th>Budget Group Account</th>
                                <th>Items</th>
                                <th>Total Amount</th>
                                <th>View</th>
                            </tr>
                        </thead>
    
                        <tbody>
    
                            @foreach ($proposed_annual_budget_list as $key => $item)
                                <tr>
                                    <td>
                                        <a href="{{ url('/acc') }}/proposedannualbudget/pdf/{{ $item->id }}" target="_blank">
                                            <i style="color: #3a825f;" class="fas fa-print mr-4"></i>
                                        </a>{{ ++$key }}
                                    </td>
                                    <td>{{ $item->pab_no }}</td>
                                    @php
                                        $get_date=DB::table('proposed_annual_budget')->where('id',$item->id)->first();
                                        $formattedDate = date('d-F-Y',strtotime($get_date->date));
                                    @endphp
                                    <td>{{ date('d-F-Y',strtotime($formattedDate)) }}</td>
                                    <td>{{ $item->budget_year }}</td>
                                    <td>{{ $item->company_name }} - {{ $item->company_code }}</td>
                                    <td>{{ $item->project }} - {{ $item->project_code }}</td>
                                    <td>{{ $item->faculty }} - {{ $item->faculty_code }}</td>
                                    <td>{{ $item->department }} - {{ $item->department_code }}</td>
                                    <td>{{ $item->institute }} - {{ $item->institute_code }}</td>
                                    <td>{{ $item->budget_type }} - {{ $item->budget_type_code }}</td>
                                    <td>{{ $item->budget_group_acc }} - {{ $item->budget_group_acc_code }}</td>
                                    <td>{{ $item->items }}</td>
                                    <td>{{ $item->total_amount }}</td>
                                    <td><a href="{{ route('proposedannualbudget-inner', ['id' => $item->id]) }}"
                                            style="font-size: 10px" class="btn btn-primary" target="_blank">View Detail
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
    
                        </tbody>
    
                    </table>
                </div>

           
                </div>
                </div>
               
    @endsection


    @section('script')
    <script src="{{ asset('assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script>

    <!-- start - This is for export functionality only -->
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>
    <script>
        $(document).ready(function () {
                // $('#example23').DataTable({
                //                 responsive: true,
                //                 dom: 'Bfrtip',
                //                 buttons: [
                //                     'copy', 'csv', 'excel', 'pdf', 'print'
                //                 ]
                //             });


                            var table2 = $('#example23').DataTable({
                responsive: false,
                scrollY: 'calc(75vh - 200px)',
                scrollX: true,
                fixedHeader: true,
                dom: 'lBfrtip',
                lengthMenu: [
                    [10, 25, 50, -1],
                    [10, 25, 50, 'All']
                ],
                buttons: [{
                    extend: 'excel',
                    text: 'Download In Excel',
                    exportOptions: {
                        columns: ':visible:not(.no-export)'
                    }
                }],
                order: [
                    [1, 'asc']
                ]
            });
        });     
        </script>
    @endsection