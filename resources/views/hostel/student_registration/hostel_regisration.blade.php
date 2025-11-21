@extends('layout.main')
@section('title', 'Register Student Hostel')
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

            margin-bottom: 0.5rem;

            font-weight: 300;

            color: inherit;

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
        .custom-alert {
            background-color: #ff0000; /* Red background color */
            color: #ffffff; /* White text color */
            /* Add other styles as needed */
        }



        .modalbtnstyle,

        .addrowbtn,

        .applychangesbtn,

        .closebtn {

            background: white;

            color: #2962ff;

            border: none;

        }



        .modalbtnstyle:hover {

            text-decoration: underline;

        }



        .addrowbtn:hover,

        .applychangesbtn:hover,

        .closebtn:hover {

            background-color: #fff;

            box-shadow: 0 0 0 1px rgb(0 0 0 / 15%) inset;

        }



        .modal-content {

            position: relative;

            display: flex;

            flex-direction: column;

            width: 1359px;

            pointer-events: auto;

            background-color: #fff;

            background-clip: padding-box;

            border: 1px solid rgba(0, 0, 0, .2);

            border-radius: 0.3rem;

            outline: 0;

        }



        .modal {

            padding-right: 870px !important;

        }



        .t-Report-cell,

        .t-Report-colHead {

            border: 1px solid #e6e6e6;

            padding: 10px 4px;

            font-size: 0.7rem;

        }



        .t-Report-colHead {

            border: 1px solid #e6e6e6;

            font-weight: 500;

            /* padding: 8px 52px; */

        }



        .t-Report-colHead2 {

            border: 1px solid #e6e6e6;

            padding: 8px 14px;

            font-weight: 500;

        }



        .t-Button {

            background-color: transparent;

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



        .modalbtnstyle,

        .addrowbtn,

        .applychangesbtn,

        .closebtn {

            background: white;

            color: #006ed0;

            border: none;

            font-weight: 600;

            font-size: 0.8rem;

            line-height: 1.6rem;

            padding: 0.8rem 1.2rem;

        }



        .modalbtnstyle:hover {

            text-decoration: underline;

        }



        .selectlist {

            -webkit-appearance: none;

            width: 795px;

            -moz-appearance: none;

            border: none;

            text-indent: 0.1rem;

            background-image: url(data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSI0MDAiIGhlaWdodD0iMjAwIiB2aWV3Qm94PSItOTkuNSAwLjUgNDAwIDIwMCIgZW5hYmxlLWJhY2tncm91bmQ9Im5ldyAtOTkuNSAwLjUgNDAwIDIwMCI+PHBhdGggZmlsbD0iIzQ0NCIgZD0iTTE1Ni4yNSA3My43YzAgMS42LS42MTIgMy4yLTEuODI1IDQuNDI1bC01NC40MjUgNTQuNDI1LTU0LjQyNS01NC40MjVjLTIuNDM4LTIuNDM4LTIuNDM4LTYuNCAwLTguODM3czYuNC0yLjQzOCA4LjgzNyAwbDQ1LjU4OCA0NS41NzQgNDUuNTc1LTQ1LjU3NWMyLjQzOC0yLjQzOCA2LjM5OS0yLjQzOCA4LjgzNyAwIDEuMjI2IDEuMjI2IDEuODM4IDIuODI1IDEuODM4IDQuNDEzeiIvPjwvc3ZnPg==);

            background-repeat: no-repeat;

            background-position: 100% 50%;

            background-size: 3.2rem 1.6rem;

            padding-right: 8.2rem;

            color: #202020;

            background-color: #f9f9f9;

            border-color: #c9c4c4 !important;

        }



        /* Style the tab */

        .tab {

            overflow: hidden;

            /* border: 1px solid #ccc; */

            background-color: #f1f1f1;

        }



        /* Style the buttons inside the tab */

        .tab button {

            background-color: inherit;

            float: left;

            border: none;

            outline: none;

            cursor: pointer;

            padding: 3px 22px;

            transition: 0.3s;

            font-size: 14px;

        }



        /* Change background color of buttons on hover */

        .tab button:hover {

            color: #0076df;

        }



        /* Create an active/current tablink class */

        .tab button.active {

            border-bottom: 2px solid #006ed0;

            background-color: transparent;

            color: #006ed0;

            box-shadow: 0 0 0 1px #0076df inset;

        }



        .tab button.active2 {

            border: none;

            border-bottom: 2px solid #006ed0;

            background-color: transparent;

            color: #006ed0;

        }



        /* Style the tab content */

        .tabcontent {

            display: none;

            padding: 6px 12px;

            border: 1px solid #ccc;

            border-top: none;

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



        table {

            width: 98%;

            margin-left: 14px;

            /* margin-bottom: 22px;

            margin-top: 16px; */

        }



        .t-Button--danger {

            color: #f44336 !important;

        }

        .toptableexam{

            margin-top: 16px;

        }

        .secondtableexam{

            margin-bottom: 22px;

        }



            .color-table.primary-table thead th {
    background-color: #343a40 !important;
    color: #fff !important;
}

table td {
    font-size: 16px;
    font-weight: 500;
}
    </style>

    <div class="container-fluid" style="background-color: white;margin-top: -10px;">

        <div class="row page-titles">

            <div class="col-md-5 align-self-center">

                <h4 class="text-themecolor">Student Hostel Regoistration</h4>

            </div>

            <div class="col-md-7 align-self-center text-right">

                <div class="d-flex justify-content-end align-items-center">

                    <ol class="breadcrumb">

                        <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>

                        <li class="breadcrumb-item"><a href="{{url('get_student_id_wise')}}">Search Student</a></li>

                        <li class="breadcrumb-item">Register Student Hostel</li>

                    </ol>

                    {{--                    <button type="button" class="btn btn-info d-none d-lg-block m-l-15"><i class="fa fa-plus-circle"></i> Create New</button>--}}

                </div>

            </div>

        </div>

    </div>

    {{--********************************new one *******************************************--}}

    {{--****************************************new one************************************************************************                                --}}

    <div class="row" style="margin-top: 2rem;">

        <div class="col-12">

            <div class="card">

                <div class="card-body" style="background:white;">

                    <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">

                        <tbody>

                        <tr style="">

                            <td>

                                <h4 class="card-title heading-blue">Student Hostel Enrollment
                                </h4>

                                <span style="text-align: justify;color: maroon;margin-top: -5px;">This page is used to register new student hostel.</span>



                            </td>

                        </tr>

                        </tbody>

                    </table>

                    {{--                    *******************************************************************--}}

                    <div class="row">

                        <div class="col-12">

                            @if(session()->has('success'))

                                <div class="alert alert-success">

                                    {{ session()->get('success') }}

                                </div>

                            @endif



                            @if(session()->has('errors'))

                                <div class="alert alert-danger">

                                    {{ session()->get('errors') }}

                                </div>

                            @endif

                        </div>

                    </div>

                    {{--        *******************************************************--}}



                    <div class="row">

                        <div class="col-6">



                            <div class="card card-body" style="background-color: white">

                                <h4 class="card-title"></h4>

                                <h6 class="card-subtitle"></h6>







                                {{--************************************Cancel Treatments**************************************************************************--}}

                                <form action="{{url('hostel/student/registrtion')}}" method="POST">

                                    @csrf

                                    <div class="row" style="margin-top: 22px;">







                                        <input type="hidden" name="student_id" value="{{$student_id}}">



                                        <div class="col-md-2">

                                            <div class="form-group">

                                                <label>STUDENT ID</label>

                                                <input type="text" class="form-control" readonly name="student_id" id="student_id" value="{{$student_data[0]->student_id}}">

                                            </div>

                                        </div>



                                        <div class="col-md-2">

                                            <label>STUDENT NAME</label>

                                            <div class="input-group">

                                                <input type="text" class="form-control"  name="student_name" id="student_name" value="{{$student_data[0]->student_name}}" readonly>

                                            </div>

                                        </div>

                                        <div class="col-md-2">

                                            <div class="form-group">

                                                <label>CONTACT NUMBER</label>

                                                <input type="text" class="form-control" readonly name="student_cell_no" id="student_cell_no" value="{{$student_data[0]->student_cell_no}}">

                                            </div>

                                        </div>
                                        <div class="col-md-3">

                                            <div class="form-group">

                                                <label>CLASS</label>

                                                <input type="text" class="form-control" readonly name="class" id="class" value="{{$student_data[0]->semester}}">

                                            </div>

                                        </div>

                                        <div class="col-md-2">

                                            <div class="form-group">

                                                <label>Program</label>

                                                <input type="text" class="form-control" readonly name="program" id="program" value="{{$student_data[0]->program_short_name}}">

                                            </div>

                                        </div>
                                        {{-- <div class="col-md-2">

                                            <div class="form-group">

                                                <label>Room No</label>

                                                <input type="text" class="form-control" name="hostel_room_no" id="hostel_room_no" value="{{$student_data[0]->program_short_name}}">

                                            </div>

                                        </div> --}}

                                        <div class="col-md-3">

                                            <div class="form-group">

                                                <label>Hostel Admission Date</label>

                                                <input type="text" class="form-control" readonly name="hostel_admission_date" id="hostel_admission_date" value="{{date('Y-m-d', time())}}">

                                            </div>

                                        </div>

                                        <div class="col-md-2">

                                            <div class="form-group">

                                                <label>Hostel</label>

                                                <select class="form-control" name="hostel_id" id="hostel_id">

                                                    @foreach($hostels_types as $hostels_type)
                                                        <option value="{{$hostels_type->hostel_id}}" {{($hostels_type->hostel_id == $student_data[0]->hostel_id) ? 'Selected' : ''}}>{{$hostels_type->hostel_name}}</option>
                                                    @endforeach



                                                </select>

                                            </div>

                                        </div>

                                        <div class="col-md-2">

                                            <div class="form-group">

                                                <label>Status</label>

                                                <select class="form-control" name="hostel_status" id="hostel_status">

                                                    <option value="">--- Choose ---</option>

                                                    <option value="Active" {{('Active' == $student_data[0]->hostel_status) ? 'Selected' : ''}}>Active</option>

                                                    <option value="Left" {{('Left' == $student_data[0]->hostel_status) ? 'Selected' : ''}}>Left</option>



                                                </select>

                                            </div>

                                        </div>

                                        <div class="col-md-2" style="margin-top: 2rem;" >

                                            <div class="form-group">

                                                <button type="submit" name="submitbtn" value="submitbtn" class="btn btn-dark"

                                                >submit</button></div>

                                        </div>



                                    </div>

                                </form>

                            </div>



                        </div>

                  
                        <div class="col-md-6">

                            <div class="card">

                                <div class="card-body">
                                    <h4 class="card-title"></h4>
                                    <h6 class="card-subtitle"></h6>

                                    <form action="{{url('hostel/student/fee/package')}}" method='Post'>
                                        @csrf
                                        <div class="form-group col-md-12" style="margin-top: 1rem;">
                                            <h4 class="card-title">Student Hostel Fee Package</h4>
                                            <table class="table color-table primary-table">
                                                <thead style="background-color: black !important;color:white">
                                                <tr>
                                                    <td>Hostel Account</td>
                                                    <td>Amount</td>
                                                </tr>
                                                </thead>
                                                <tbody>

                                                    @if (!empty($hostel_package))
                                                        
                                                    
                                                @foreach($hostel_package as $key => $details)
                                                    <tr id="grid_row_1" data-row_id="1">
                                                        <td>
                                                            <input type="hidden" class="form-control" value="{{$student_data[0]->student_id}}" name="student_id" id="student_id" />
                                                            <input type="hidden" class="form-control" value="{{$details->detail_account_id}}" name="DETAIL_ACCOUNT_ID[]" id="DETAIL_ACCOUNT_ID"/>
                                                            <input type="text" class="form-control fpDecimal" name="detail_account_title[]" id="detail_account_title" readonly value="HOSTEL INCOME"/>
                                                        </td>
                                                        <td>
                                                            <input type="text" class="form-control fpDecimal" name="amount[]" value="{{$details->amount}}"/>
                                                        </td>
                                                    </tr>
                                                @endforeach

                                                @else
                                                <tr id="grid_row_1" data-row_id="1">
                                                    <td>
                                                        <input type="hidden" class="form-control" value="{{$student_data[0]->student_id}}" name="student_id" id="student_id" />
                                                        <input type="hidden" class="form-control" value="" name="detail_account_id" value="22"/>
                                                        <input type="text" class="form-control fpDecimal" name="detail_account_title" id="detail_account_title" readonly value="HOSTEL INCOME"/>
                                                    </td>
                                                    <td>
                                                        <input type="text" class="form-control fpDecimal" name="amount"/>
                                                    </td>
                                                </tr>
                                                @endif
                                                </tbody>
                                            </table>
                                            <button type="submit" id="btn_loading" name="submit" class="btn btn-dark mb-2 d-lg-block m-l-15">
                                                Submit
                                            </button>
                                        </div>
                                    </form>
                                    
                                </div>

                            </div>




                        </div>

                    </div>

{{--*************************************************************************************************************                    --}}
                </div></div>
                <div class="card hidethis">
                    <div class="card-body p-b-0">
                        <!-- Tab panes -->
                        <h2 class="card-title heading-blue">Hostel Previous Drop and Activate History</h2>
                        <hr>
                        <div class="tab-content">
                            <div class="tab-pane active" role="tabpanel">
                                <div class="p-20">
                                    @php
                                        // Get Student Deactivation History
                                        if (isset($student_id)) {
                                            $std_deactivation_history_list = DB::table('std_hostel_drop_and_activate_history')
                                                ->where('student_id', $student_id)
                                                ->get();
                                        }
                                    @endphp
                                   <table class="table color-table primary-table">
                                    <thead>
                                        <tr>
                                            <th style="background:#f8f9fa;color:black;" class="t-Report-colHead" align="left" id="STUDENT_ID">Student ID</th>
                                            <th style="background:#f8f9fa;color:black;" class="t-Report-colHead" align="left" id="STATUS">Status</th>
                                            <th style="background:#f8f9fa;color:black;" class="t-Report-colHead" align="left" id="ADMISSION_DATE">Admission Date</th>
                                            <th style="background:#f8f9fa;color:black;" class="t-Report-colHead" align="left" id="DROP_DATE">Drop Date</th>
                                            <th style="background:#f8f9fa;color:black;" class="t-Report-colHead" align="left" id="REASON">Reason</th>
                                            <th style="background:#f8f9fa;color:black;" class="t-Report-colHead" align="left" id="ENTRY_DATE">Entry Date</th>
                                            <th style="background:#f8f9fa;color:black;" class="t-Report-colHead" align="left" id="ENTRY_BY">Entry By</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if (isset($std_deactivation_history_list))
                                            @forelse ($std_deactivation_history_list as $item)
                                                <tr style="font-size: 12px;">
                                                    <td class="t-Report-cell" headers="STUDENT_ID">{{ $item->student_id }}</td>
                                                    <td class="t-Report-cell" headers="STATUS">{{ $item->status }}</td>
                                                    <td class="t-Report-cell" headers="ADMISSION_DATE">
                                                        {{ $item->hostel_admission_date ? date('d-M-Y', strtotime($item->hostel_admission_date)) : '' }}
                                                    </td>
                                                    <td class="t-Report-cell" headers="DROP_DATE">
                                                        {{ $item->hostel_dropped_date ? date('d-M-Y', strtotime($item->hostel_dropped_date)) : '' }}
                                                    </td>
                                                    <td class="t-Report-cell" headers="REASON">{{ $item->reason }}</td>
                                                    <td class="t-Report-cell" headers="ENTRY_DATE">
                                                        {{ $item->entry_date ? date('d-M-Y', strtotime($item->entry_date)) : '' }}
                                                    </td>
                                                    <td class="t-Report-cell" headers="ENTRY_BY">
                                                        @php
                                                        if (isset($item->entry_user)) {
                                                            $get_emp_info = DB::table('employees')
                                                                ->where('emp_id', $item->entry_user)
                                                                ->first();
                                                            $entry_emp_name = $get_emp_info->emp_name;
                                                        } else {
                                                            $entry_emp_name = '';
                                                        }
                                                        @endphp
                                                        {{ $entry_emp_name }}
                                                    </td>
                                                </tr>
                                            @empty
                                
                                            @endforelse
                                        @endif
                                    </tbody>
                                </table>
                                
                                </div>
                            </div>
    
                        </div>
                    </div>
    
                </div>

            @endsection



            @section('script')

                <script src="{{ asset('public/assets/node_modules/wizard/jquery.steps.min.js') }}"></script>
                <script src="{{ asset('public/assets/node_modules/wizard/jquery.validate.min.js') }}"></script>
                <script src="{{ asset('public/assets/node_modules/sweetalert2/dist/sweetalert2.min.js') }}"></script>
                <script src="{{ asset('public/assets/node_modules/dropify/dist/js/dropify.min.js') }}"></script>

                <script src="{{ asset('public/assets/node_modules/inputmask/dist/min/jquery.inputmask.bundle.min.js') }}"></script>

                <script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>
                <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>
                <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
                <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>
                <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
                <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
                <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>



                <script type="text/javascript" src="js/jquery-1.8.3.js"></script>
                <script type="text/javascript" src="js/jquery-ui-1.9.2.custom.js"></script>


                <script>
                    $(':checkbox[name=selectAll]').click(function() {

                        $(':checkbox[name=record]').prop('checked', this.checked);

                    });

                </script>
                <script>
                    $('#loader').hide();
                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });


                    function getCapacity() {
                        // console.log();
                        $('#program').html('');
                        let transport_id = $('#transport_id').val();
                        let active_std = $('#active_std').val();
                        let capacity = $('#capacity').val();
                        console.log('Project Start');

// console.log(project_id);
                        console.log('Project End');
                        // $option = '<option selected disabled>-- Select Module --</option>';

                        $.ajax({
                            type: "GET",
                            url: '{{route('get-capacity')}}',
                            data: {transport_id: transport_id},
                            success: function (response) {
                                $('#loader').hide();
                                var html = '';
                                // console.log(html);
                                // console.log(response.data.data.emp_id);
                                $("#capacity").empty();
                                // $("#bank_id").append("<option value=''>- select -</option>");
                                $.each(response.response.data, function (i, v) {
                                    // console.log(v.project_id);
                                    console.log(v.active_std);
                                    console.log(v.capacity);
                                    if(v.capacity < v.active_std){
                                        // alert("already paid for this month")
                                        $('#capacity').removeClass('d-none')
                                        $("#capacity").val(v.capacity);
                                        $('#active_std').removeClass('d-none')
                                        $("#active_std").val(v.active_std);
                                        $('#active_std1').removeClass('d-none')
                                        $("#active_std1").val(v.active_std);
                                    }else {

                                        // matchCapacity()
                                        $('#capacity').addClass('d-none')
                                        // $('#capacity').empty()
                                        // $('#active_std').empty()
                                        $('#active_std').addClass('d-none')
                                        $('#active_std1').addClass('d-none')
                                        alert('There is no capacity for new registraton');
                                        // showAlert('This is a custom alert', 'custom-alert');
                                    }

                                })
                            }
                        });
                    }


                </script>
@endsection
