@extends('layout.main')

@section('title', 'Register Student Transport')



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
        .btn-primary {
    background-color: #343a40;
    border-color: #343a40;
}

.color-table.primary-table thead th {
    background-color: #343a40;
    color: #fff;
}

.btn-primary.focus, .btn-primary:focus, .btn-primary:hover {
    background-color: #ffffff;
    border-color: #000000;
    color: black !important;
}
    </style>
    <div class="container-fluid" style="background-color: white;margin-top: -10px;">

        <div class="row page-titles">

            <div class="col-md-5 align-self-center">

                <h4 class="text-themecolor">Student Transport Registration</h4>

            </div>

            <div class="col-md-7 align-self-center text-right">

                <div class="d-flex justify-content-end align-items-center">

                    <ol class="breadcrumb">

                        <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>

                        <li class="breadcrumb-item"><a href="{{url('get_student_id_wise')}}">Search Student</a></li>

                        <li class="breadcrumb-item">Register Student Transport</li>
                    </ol>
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

                        <tr>

                            <td>
                                <h4 class="card-title heading-blue">Register Student Transport</h4>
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

                        <div class="col-12">



                            <div class="card card-body" style="background-color: white">

                                <h4 class="card-title"></h4>

                                <h6 class="card-subtitle"></h6>







                                {{--************************************Cancel Treatments**************************************************************************--}}

                                <form action="{{url('register_student_transport')}}" method="POST">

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

                                                <input type="text" class="form-control" readonly name="student_name" id="student_name" value="{{$student_data[0]->student_name}}">

                                            </div>

                                        </div>

                                        <div class="col-md-3">

                                            <div class="form-group">

                                                <label>CLASS</label>

                                                <input type="text" class="form-control" readonly name="class" id="class" value="{{$student_data[0]->class}}">

                                            </div>

                                        </div>



                                        <div class="col-md-2">

                                            <div class="form-group">

                                                <label>CURRENT ADDRESS</label>

                                                <input type="text" class="form-control" readonly name="current_address" id="current_address" value="{{$student_data[0]->current_address}}">

                                            </div>

                                        </div>

                                        <div class="col-md-2">

                                            <div class="form-group">

                                                <label>CONTACT NUMBER</label>

                                                <input type="text" class="form-control" readonly name="student_cell_no" id="student_cell_no" value="{{$student_data[0]->student_cell_no}}">

                                            </div>

                                        </div>

                                        <div class="col-md-2">

                                            <div class="form-group">

                                                <label>Transsport in Which to Enrolled</label>

                                                <select class="form-control" onchange="getCapacity();" name="transport_id" id="transport_id" required>
                                                    <option value="">--- Select ---</option>
                                                    @foreach($transports as $transport)
                                                        <option value="{{$transport->transport_id}}" {{($transport->transport_id == $student_data[0]->transport_id) ? 'Selected' : ''}}>{{$transport->transport_name}}</option>
                                                    @endforeach
                                                </select>
                                            </div>

                                        </div>

                                        <div class="col-md-4">

                                            <div class="form-group">

                                                <label>Station</label>

                                                <select class="form-control" name="transport_station_id" id="transport_station_id" required>
                                                    <option value="">--- Select ---</option>
                                                    @foreach($transport_stations as $transport)
                                                        <option value="{{$transport->transport_station_id}}" {{($transport->transport_station_id == $student_data[0]->transport_station_id) ? 'Selected' : ''}}>{{$transport->transport_station}}</option>
                                                    @endforeach



                                                </select>

                                            </div>

                                        </div>

                                        <div class="col-md-2">

                                            <div class="form-group">

                                                <label>Transport Admission Date</label>

                                                <input type="text" class="form-control" readonly name="transport_admission_date" id="transport_admission_date" value="{{date('d-F-Y')}}">

                                            </div>

                                        </div>

                                        <div class="col-md-2">

                                            <div class="form-group">

                                                <label>Status</label>

                                                <select class="form-control" name="transport_status" id="transport_status" required>

                                                    <option value="">--- Select ---</option>

                                                    <option value="Active" {{('Active' == $student_data[0]->transport_status) ? 'Selected' : ''}}>Active</option>

                                                    <option value="Left" {{('Left' == $student_data[0]->transport_status) ? 'Selected' : ''}}>Left</option>



                                                </select>

                                            </div>

                                        </div>

                                        {{-- <div class="col-md-2">

                                            <div class="form-group">

                                                <label>Registration fee</label>

                                                <input type="text" class="form-control" readonly  value="5000" name="registration_fee" id="registration_fee" >

                                            </div>

                                        </div> --}}
                                        
                                       

                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <label>Capacity</label>
                                                <input type="text" readonly class="form-control capacity"  value="" name="capacity" id="capacity"  >
                                            </div>

                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <label id="active_std1">Registered Student</label>
                                                <input type="text" class="form-control" readonly   name="active_std" id="active_std"  value="">

                                            </div>

                                        </div>
                                        <div class="col-md-1">
                                            <div class="form-group">
                                            <label>Monthly fee</label>
                                            <div class="form-group">
                                                <input type="checkbox"  class="form-control"  name="monthly[]" id="" value="">
                                            </div>
                                            </div>
                                            </div>
                                        <div class="col-md-2" style="margin-top: 2rem;" >

                                            <div class="form-group">

                                                <button type="submit" name="submitbtn" value="submitbtn" class="btn btn-primary"

                                                >submit</button></div>

                                        </div>



                                    </div>

                                </form>

                            </div>



                        </div>

                    </div>

                    <div class="card-body" style="background-color: white;">

                        <h4 class="card-title"></h4>

                        <h6 class="card-subtitle"></h6>

                        <div class="m-t-40">

                            <h4 class="card-title heading-blue">Student Transport Ledger</h4>
                            <table id="example23"
                                   class="table color-table primary-table">

                                <thead>


                        </div>

                    </div>

                    <tr>

                        <th>Sno </th>

                        <th>Trans Date</th>

                        <th>Trans ID </th>

                        <th>PSem/Class </th>

                        <th>Account </th>

                        <th>Narration</th>

                        <th>Dr </th>

                        <th>Cr </th>

                        <th>Balance</th>

                        {{--                <th>Operation</th>--}}

                    </tr>

                    </thead>

                    <tbody>

                    @foreach( $ledgers as $key => $val )

                        <tr>

                            {{--                                    <input type="hidden" name="transverse" value="{{$posts[0]->transaction_id}}">--}}

                            <input type="hidden" class="form-control" name="searchstudents" id="searchstudents">

                            <td>{{$val->rownum}}</td>

                            <td>{{ date('Y-m-d',strtotime($val->transaction_date))}}</td>

                            <td>{{$val->transaction_id}}</td>

                            <td>{{$val->class}}</td>

                            <td>{{$val->account}}</td>

                            <td>{{$val->narration}}</td>

                            <td>{{ number_format($val->dr)}}</td>

                            <td>{{ number_format($val->cr)}}</td>

                            <td>{{number_format($val->balance)}}</td>

                            {{--                    <td><a href="">edit</a></td>--}}



                        </tr>

                    @endforeach

                    </tbody>
                    </table>

                </div></div>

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
