@extends('layout.main')
@section('title','Patient Dashboard')

@section('main')

    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Document</title>
        {{--<style>
            .modal-content {
                position: relative;
                display: flex;
                flex-direction: column;
                width: 170%;
                pointer-events: auto;
                background-color: #fff;
                background-clip: padding-box;
                border: 1px solid rgba(0,0,0,.2);
                border-radius: 0.3rem;
                outline: 0;
            }
        </style>--}}
    </head>
    <body>

    </body>
    </html>



    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Patient Dashboard</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('get_ptient_detail')}}">Patient Dashboard</a></li>
                    <li class="breadcrumb-item active">Patient detail</li>


                </ol>
            </div>
        </div>
    </div>

    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12">
                        <div class="row">
                            <h4 class="card-title">Patient detail</h4>
                            <div class="col-md-8"></div>
{{--                        <button type="button" class="btn btn-primary float-right" style="margin:0.5em;">--}}
                            <div class="col-md-1">
                            {{--<a href="{{url('create_patient_treatment')}}/{{$searchpatient}}" type="button" class="btn btn-primary float-right">Add New Treatment</a>--}}
                                <button data-toggle="modal" data-target="#responsive-modal" class="btn btn-primary" >Add New Treatment</button>
                            </div>
{{--                        </button>--}}
                            <div class="col-md-1">
{{--                       &nbsp;&nbsp; <button type="button" class="btn btn-primary float-right" style="margin:0.5em;">--}}
                            <a class="btn btn-primary float-right" href="{{url('create_visit')}}/{{$searchpatient}}" type="button" class="btn btn-primary float-right">Add New Visit</a>
{{--                        </button>--}}
                            </div>
                        </div>
{{--                        <form action="{{url('get_ptient_detail')}}" method="get">--}}
                        <form id="searchPatientform" method="get">
                            <div class="row">



                                <div class="col-md-4">
                                    <label>Patient Id:</label>
                                    <div class='input-group mb-3'>
                                        <input type="text" class="form-control" name="searchpatients" id="searchpatients">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label>Patient Phone No:</label>
                                    <div class='input-group mb-3'>
                                        <input type="number" class="form-control" name="patient_no" id="patient_no">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class='input-group' style="margin-top: 30px;">
                                        {{--                                        <input type="hidden" name="summerizeReport" value="summerizeReport">--}}
                                        <button type="button" id="btn_loading" name="submit" class="btn btn-info mb-2 d-lg-block m-l-15">
                                            Search
                                        </button>
                                    </div>
                                </div>
                                <div class="col-md-12"></div>
{{--                                @foreach( $visit as $key => $val )--}}
                                    <div class="col-md-12" id="patientInfo">
                                        {{--<h3>Patient Visit Schedule</h3>
                                        <h4 style="font-weight: 900;">{{$val->patient_name}}--({{$val->father}})</h4>
                                        <h4 style="font-weight: 900;">{{$val->search_title}}</h4>
                                        <h4 style="font-weight: 900;">{{$val->cell_no}}</h4>
                                        <h4 style="font-weight: 900;">{{$val->label_01}}</h4>
                                        <h4 style="font-weight: 900;">{{$val->label_02}}</h4>
                                        <h4 style="font-weight: 900;">Visit ID: {{$val->value_03}}</h4>
                                        <div class='input-group mb-3'>



                                        </div>--}}
                                    </div>
{{--                                @endforeach--}}

                            </div>

                        </form>

                    </div>

                </div>

            </div>
        </div>
    </div>

    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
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


                            {{-- Waqar Work --}}
                            {{-- Waqar Work --}}

                            <div class="card-body">
                                <h4 class="card-title"></h4>
                                <h6 class="card-subtitle"></h6>
                                <div class="table-responsive m-t-40">
                                    <h1>Paid Treatments</h1>
                                    <form action="{{url('save_std_attendance')}}" method="POST">
                                        @csrf
                                        <input type="hidden" name="searchpatient" value="{{$searchpatient}}">
                                        {{--                                        <input type="hidden" name="searchedclass" value="{{$searchedclass}}">--}}
                                        <table id="example23"
                                               class="display nowrap table table-hover table-striped table-bordered"
                                               cellspacing="0" width="100%">
                                            <thead>

                                            @if( $errors->first('leave_start') )
                                                <div class="text-danger">
                                                    {{ $errors->first('leave_start') }}
                                                </div>
                                    @endif
                                </div>
                            </div>
                            <tr>
                                <th>transaction id </th>
                                <th>transaction date</th>
                                <th>treatment </th>
                                <th>Doctor Name </th>
                                <th>rate_type </th>
                                <th>qty </th>
                                <th>amount</th>
{{--                                <th>total </th>--}}
                                <th>discount </th>
                                <th>balance</th>
{{--                                <th>net </th>--}}
                                <th>paid </th>
{{--                                <th>balance </th>--}}
                                <th>status </th>
                                {{--                                                <th>operations</th>--}}
                            </tr>
                            </thead>

                            <tbody id="paidTreatment">


                            @foreach( $posts as $key => $val )
                                <tr>
                                    <td style="font-weight: 500;">
                                        <a href="{{url('get_transaction_report')}}/{{ $val->transaction_id }}" target="_blank" >{{ $val->transaction_id }}</a>
                                        {{--              <a href="{{url('get_transaction_report')}}" target="_blank">{{ $val->transaction_id }}</a>--}}

                                    </td>
{{--                                    ,nvl(sum(a.QTY*a.AMOUNT),0)-nvl(sum(a.DISCOUNT),0))-nvl(sum(a.PAID),0)--}}
                                    {{--          <button type="button" class="btn btn-primary float-right" data-toggle="modal" data-target="#exampleModal" data-whatever="@mdo">Open modal for @mdo</button>--}}
                                    <td style="font-weight: 500;">{{ $val->transaction_date }}</td>
                                    <td style="font-weight: 500;">{{ $val->treatment_name }}</td>
                                    <td style="font-weight: 500;">{{ $val->doctor_id }}</td>
                                    <td style="font-weight: 500;">{{ $val->rate_type }}</td>
                                    <td style="font-weight: 500;">{{ $val->qty }}</td>
                                    <td style="font-weight: 500;">{{ $val->amount }}</td>
{{--                                    <td>{{ $val->total }}</td>--}}
                                    <td style="font-weight: 500;">{{ $val->discount }}</td>
                                    <td style="font-weight: 500;">{{($val->qty * $val->amount) - $val->discount - $val->paid}}</td>
{{--                                    <td>{{ $val->net }}</td>--}}
                                    <td style="font-weight: 500;">{{ $val->paid }}</td>
{{--                                    <td>{{ $val->balance }}</td>--}}
                                    <td style="font-weight: 500;">{{ $val->status }}</td>

                                    {{--          <td><a href="{{url('edit_treatment')}}/{{$val->transaction_id}}" type="button" class="btn btn-primary float-right" style="align-content: center; text-align: center;"> Cancel </a> &nbsp;&nbsp;--}}
                                    {{--              <a href="{{url('partial_treatment_payment')}}/{{$val->transaction_id}}" type="button" class="btn btn-primary float-right" style="align-content: center; text-align: center;"> Delete </a></td>--}}
                                </tr>
                            @endforeach
                            {{--@endif--}}


                            </tbody>


                            </table>
                            {{--                                        <input type="submit" class="form-group btn btn-primary" value="Save Attendance">--}}
                            </form>
                        </div>

                        {{--                        *******************************Partials Payments******************************************************--}}


                        <div class="table-responsive m-t-40">
                            <h1>Partial Treatments</h1>
                            <form action="{{url('save_std_attendance')}}" method="POST">
                                @csrf
                                <input type="hidden" name="searchpatient" value="{{$searchpatient}}">
                                {{--                                        <input type="hidden" name="searchedclass" value="{{$searchedclass}}">--}}
                                <table id="example24"
                                       class="display nowrap table table-hover table-striped table-bordered"
                                       cellspacing="0" width="100%">
                                    <thead>

                                    @if( $errors->first('leave_start') )
                                        <div class="text-danger">
                                            {{ $errors->first('leave_start') }}
                                        </div>
                            @endif
                        </div>
                    </div>
                    <tr>
                        <th>transaction id </th>
                        <th>transaction date</th>
                        <th>treatment </th>
                        <th>Patient Id </th>
                        <th>rate_type </th>
                        <th>qty </th>
                        <th>balance</th>
                        <th>paid </th>
                        <th>status </th>
                        <th colspan="2" style="text-align: center">operations</th>
                    </tr>
                    </thead>

                    <tbody id="partialTreatment">


                    @foreach( $partials as $key => $val )
                        <tr>
                            <td>
                                <a href="{{url('get_transaction_report')}}/{{ $val->transaction_id }}" target="_blank" >{{ $val->transaction_id }}</a>
                                {{--              <a href="{{url('get_transaction_report')}}" target="_blank">{{ $val->transaction_id }}</a>--}}

                            </td>

                            {{--          <button type="button" class="btn btn-primary float-right" data-toggle="modal" data-target="#exampleModal" data-whatever="@mdo">Open modal for @mdo</button>--}}
                            <td>{{ $val->transaction_date }}</td>
                            <td>{{ $val->treatment_name }}</td>
                            <td>{{ $val->patient_id }}</td>
                            <td>{{ $val->rate_type }}</td>
                            <td>{{ $val->qty }}</td>
                            <td>{{($val->qty * $val->amount) - $val->discount - $val->paid}}</td>
                            <td>{{ $val->paid  }}</td>
                            <td>{{ $val->status }}</td>
                            <td style="text-align: center" ><a href="{{url('edit_treatment')}}/{{$val->transaction_id}}" type="button" class="btn btn-primary " style="align-content: center; text-align: center;"> Cancel </a> &nbsp;&nbsp;
                                <a href="{{url('partial_treatment_payment')}}/{{$val->transaction_id}}" type="button" class="btn btn-primary " style="align-content: center; text-align: center;"> Edit </a></td>
                        </tr>
                    @endforeach
                    {{--@endif--}}


                    </tbody>


                    </table>
                    {{--                                        <input type="submit" class="form-group btn btn-primary" value="Save Attendance">--}}
                    </form>
                </div>
                {{--                        *******************************************************************************--}}

                {{--                        *******************************Unpaid Treatmentss******************************************************--}}

                <div class="table-responsive m-t-40">
                    <h1> Unpaid Treatments</h1>
                    <form action="{{url('pay_now')}}" method="POST">
                        @csrf
                        <input type="hidden" name="searchpatient" value="{{$searchpatient}}">

                        {{--                                        <input type="hidden" name="searchedclass" value="{{$searchedclass}}">--}}
                        <table id="example25"
                               class="display nowrap table table-hover table-striped table-bordered"
                               cellspacing="0" width="100%">
                            <thead>

                            @if( $errors->first('leave_start') )
                                <div class="text-danger">
                                    {{ $errors->first('leave_start') }}
                                </div>
                    @endif
                </div>
            </div>
            <tr>
                <th>transaction id </th>
                <th>transaction date</th>
                <th>Patient Id </th>
                <th>rate_type </th>
                <th>qty </th>
                <th>paid </th>
                <th>Amount</th>
                <th>status </th>
                <th colspan="2" style="text-align: center">operations</th>
            </tr>
            </thead>

            <tbody id="unpaidTreatment">


            @foreach( $unpaids as $key => $val )
                <tr>
                    <td>
                        <a href="{{url('get_transaction_report')}}/{{ $val->transaction_id }}" target="_blank" >{{ $val->transaction_id }}</a>
                        {{--              <a href="{{url('get_transaction_report')}}" target="_blank">{{ $val->transaction_id }}</a>--}}

                    </td>

                    {{--          <button type="button" class="btn btn-primary float-right" data-toggle="modal" data-target="#exampleModal" data-whatever="@mdo">Open modal for @mdo</button>--}}
                    <td>
                        <input type="text" name="transaction_date"   readonly class="form-control"  value="{{ $val->transaction_date }}"></td>
                    <td>
                        <input type="text" name="patient_id"    readonly class="form-control" value="{{ $val->patient_id }}"></td>
                    <input type="hidden" name="transaction_id" value="{{ $val->transaction_id }}">
                    <td>
                        <input type="text" name="rate_type"   readonly class="form-control"  value="{{ $val->rate_type }}"></td>
                    <td>
                        <input type="text" name="qty"   readonly class="form-control"  value="{{ $val->qty }}"></td>
                    <td>
                        <input type="text" name="paid"    readonly class="form-control" value="{{ $val->paid }}"></td>
                    <td>
                        <input type="text" name="amount"   readonly class="form-control"  value="{{ $val->amount }}"></td>
                    <td>
                        <input type="text" name="status"   readonly class="form-control"  value="{{ $val->status }}"></td>
                    <td style="text-align: center" ><a href="{{url('edit_treatment')}}/{{$val->transaction_id}}" type="button" class="btn btn-primary " style="align-content: center; text-align: center;"> Cancel </a> &nbsp;&nbsp;
                        <a href="{{url('partial_treatment_payment')}}/{{$val->transaction_id}}" type="button" class="btn btn-primary " style="align-content: center; text-align: center;"> Edit </a>
                        <a href="{{url('pay_now')}}/{{$val->transaction_id}}" type="button" class="btn btn-primary " style="align-content: center; text-align: center;">Pay Now </a>
                    </td>
                </tr>
            @endforeach
            {{--@endif--}}


            </tbody>


            </table>
            {{--                                        <input type="submit" class="form-group btn btn-primary" value="Save Attendance">--}}
            </form>
        </div>

        {{--                ***********************************************************************************************************--}}
        {{--************************************Cancel Treatments**************************************************************************--}}
        {{--                        *******************************Partials Payments******************************************************--}}


        <div class="table-responsive m-t-40">
            <h1>Cancel Treatments</h1>
            <form action="{{url('save_std_attendance')}}" method="POST">
                @csrf
                <input type="hidden" name="searchpatient" value="{{$searchpatient}}">
                {{--                                        <input type="hidden" name="searchedclass" value="{{$searchedclass}}">--}}
                <table id="example26"
                       class="display nowrap table table-hover table-striped table-bordered"
                       cellspacing="0" width="100%">
                    <thead>

                    @if( $errors->first('leave_start') )
                        <div class="text-danger">
                            {{ $errors->first('leave_start') }}
                        </div>
            @endif
        </div>
    </div>
    <tr>
        <th>transaction id </th>
        <th>transaction date</th>
        <th>Patient Id </th>
        <th>rate_type </th>
        <th>qty </th>
        <th>paid </th>
        <th>Return Amount</th>
        <th>status </th>
        {{--        <th>operations</th>--}}
    </tr>
    </thead>

    <tbody id="cancelTreatment">


    @foreach( $cancel as $key => $val )
        <tr>
            <td>
              <b>  <a href="{{url('get_transaction_report')}}/{{ $val->transaction_id }}" target="_blank" >{{ $val->transaction_id }}</a></b>
                {{--              <a href="{{url('get_transaction_report')}}" target="_blank">{{ $val->transaction_id }}</a>--}}

            </td>

            {{--          <button type="button" class="btn btn-primary float-right" data-toggle="modal" data-target="#exampleModal" data-whatever="@mdo">Open modal for @mdo</button>--}}
            <td>{{ $val->transaction_date }}</td>
            <td>{{ $val->patient_id }}</td>
            <td>{{ $val->rate_type }}</td>
            <td>{{ $val->qty }}</td>
            <td>{{ $val->paid  }}</td>
            <td>{{ $val->return_amount }}</td>
            <td>{{ $val->status }}</td>
            {{--            <td><a href="{{url('edit_treatment')}}/{{$val->transaction_id}}" type="button" class="btn btn-primary float-right" style="align-content: center; text-align: center;"> Cancel </a> &nbsp;&nbsp;--}}
            {{--                <a href="{{url('partial_treatment_payment')}}/{{$val->transaction_id}}" type="button" class="btn btn-primary float-right" style="align-content: center; text-align: center;"> Edit </a></td>--}}
        </tr>
    @endforeach
    {{--@endif--}}


    </tbody>


    </table>
    {{--                                        <input type="submit" class="form-group btn btn-primary" value="Save Attendance">--}}
    </form>
    </div>
    {{--                        *******************************************************************************--}}

    {{--                       ************************************************************************--}}
    </div>

    </div>
    {{--*****************************************************************************************************--}}

    </div>

    </div>
    </div>
    </div>
    </div>









    <!-- sample modal content -->
    <div id="responsive-modal" class="modal bs-example-modal-lg" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" style="display: none;">
        <div class="modal-dialog modal-xl">
            <form action="{{route('store_patient_treatment')}}" id="storePatient" class="validation-wizard wizard-circle" method="post" enctype="multipart/form-data">
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Create Hospital Treatment</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                    </div>
                    <div class="modal-body">

                        <div class="row">
                            <div class="col-md-3">
                                <label for="exampleInputEmail1">TREATMENT DATE </label>
                                <input type="date" class="form-control"   readonly name="treatment_date" id="treatment_date"  value="{{date('Y-m-d', time())}}" />
                                <input type="hidden" class="form-control"  value="" name="patient_id" id="patient_id"  />
                                <input type="hidden" class="form-control"  value="" name="department_id" id="department_id"  />
                                <input type="hidden" class="form-control"  value="" name="entry_user" id="entry_user"  />

                                <div id="searchError" class="alert-danger"></div>
                            </div>
                            <div class="col-md-3">
                                <label for="exampleInputEmail1">TREATMENT NAME </label>
                                <select class=" form-control select2" required id="treatment_ids" name="treatment_ids" onchange="GetAmount(this);" style="width: 100%;">
                                    <option value="">--- Choose ---</option>
                                    @foreach($treatments as $department)
                                        <option value="{{$department->treatment_id}}" >{{$department->treatment_name}}</option>
                                    @endforeach
                                </select>

                                <div id="searchError" class="alert-danger"></div>
                            </div>
                            <div class="col-md-3">
                                <label for="exampleInputEmail1">Select Rate Type</label>
                                <select class="custom-select form-control" required  id="sel_user" name="depart_id">
                                    <option value="">- Select -</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label>Select Doctor Name</label>
                                <select class="custom-select form-control select2" required  name="doctor_name" id="doctor_name" style="width: 100%;">
                                    <option value="">- Select -</option>
                                    @foreach($all_active_emp as $emp)
                                        <option value="{{$emp->emp_id}}">{{$emp->emp_name}}({{$emp->emp_id}}) </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="row">

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">QTY </label>
                                    <input type="text" required class="form-control" name="qty" id="qty" onchange="calculateTotalAmount(this);" />
                                    <div id="searchError" class="alert-danger"></div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">AMOUNT  </label>
                                    <input type="text" required class="form-control" name="amount_db" id="amount"/>
                                    <div id="searchError" class="alert-danger"></div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">TOTAL </label>
                                    <input type="text" required class="form-control" name="t_amountt" id="t_amount"/>
                                    <div id="searchError" class="alert-danger"></div>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">DISCOUNT(%) </label>
                                    <input type="text" required  class="form-control" placeholder="Like 10" name="discount" id="discount" onchange="calculateRowTotal(this);"  />
                                    <div id="searchError" class="alert-danger"></div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">NET </label>
                                    <input type="text" required readonly class="form-control" name="net" id="net"/>
                                    <div id="searchError" class="alert-danger"></div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">PAID </label>
                                    <input type="text" required class="form-control" name="paid" id="paid" onchange="calculateRowTotal(this);" />
                                    <div id="searchError" class="alert-danger"></div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">BALANCE </label>
                                    <input type="text" required class="form-control" name="balance" id="balance"/>
                                    <div id="searchError" class="alert-danger"></div>
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="row">
                        <div class="col-12">
                            <div class="alert alert-success" id="errorMsg" style="display: none;"></div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-default waves-effect" data-dismiss="modal">Close</button>
                        <button id="AddPatient" type="button" class="btn waves-effect waves-light btn-success">Save changes</button>
                    </div>
                </div>
            </form>
        </div>
        <!-- /.modal-dialog -->
    </div>
    <!-- /.modal -->

@endsection

<?php
$startdate = date('Y/m/d', strtotime('-20 days'));
$prevous = date('Y-m-', strtotime("-1 months", strtotime($startdate))) . '-21';
$end = date('Y-m', strtotime("-0 months", strtotime($startdate))) . '-20';



$todate = date("dd-mm-yy");

//dd($todate);
?>
@section('script')
    <script src="{{asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js')}}"></script>
    <script src="{{asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js')}}"></script>
    <script src="{{asset('/public/assets/node_modules/popper/popper.min.js')}}"></script>
    <script src="{{asset('/public/assets/node_modules/bootstrap/dist/js/bootstrap.min.js')}}"></script>


    <script src="{{asset('public/assets/node_modules/popper/popper.min.js')}}"></script>
    <script src="{{asset('public/assets/node_modules/bootstrap/dist/js/bootstrap.min.js')}}"></script>
    <script src="{{asset('public/assets/node_modules/clockpicker/dist/jquery-clockpicker.min.js')}}"></script>

    <script src="{{asset('public/assets/node_modules/icheck/icheck.min.js')}}"></script>
    <script src="{{asset('public/assets/node_modules/icheck/icheck.init.js')}}"></script>

    <script src="{{asset('public/assets/node_modules/moment/moment.js')}}"></script>
    <script
        src="{{asset('public/assets/node_modules/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js')}}"></script>
    <!-- Clock Plugin JavaScript -->
    <script src="{{asset('public/assets/node_modules/clockpicker/dist/jquery-clockpicker.min.js')}}"></script>

    <!-- Date Picker Plugin JavaScript -->
    <script src="{{asset('public/assets/node_modules/bootstrap-datepicker/bootstrap-datepicker.min.js')}}"></script>
    <!-- Date range Plugin JavaScript -->
    <script src="{{asset('public/assets/node_modules/timepicker/bootstrap-timepicker.min.js')}}"></script>
    <script src="{{asset('public/assets/node_modules/bootstrap-daterangepicker/daterangepicker.js')}}"></script>


    <!-- start - This is for export functionality only -->
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>
    <!-- end - This is for export functionality only -->


    <script>

        // MAterial Date picker
        $('#mdate').bootstrapMaterialDatePicker({weekStart: 0, time: false});
        $('#date-format').bootstrapMaterialDatePicker({format: 'dddd DD MMMM YYYY - HH:mm'});
        $('#min-date').bootstrapMaterialDatePicker({format: 'DD/MM/YYYY HH:mm', minDate: new Date()});

        $(document).ready(function () {
            // responsive table

            $('#example23').DataTable({
                responsive: true,
                dom: 'Bfrtip',
                order:[0,'desc'],
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });

            $('#example24').DataTable({
                responsive: true,
                dom: 'Bfrtip',
                order:[0,'desc'],
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });

            $('#example25').DataTable({
                responsive: true,
                dom: 'Bfrtip',
                order:[0,'desc'],
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });

            $('#example26').DataTable({
                responsive: true,
                dom: 'Bfrtip',
                order:[0,'desc'],
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');
        });

        $(document).ready(function () {
            {{--$(".singledate1").datepicker({--}}
            {{--    dateFormat: 'dd-mm-yy',--}}


            {{--}).datepicker("setDate", '<?=$prevous?>');--}}

            {{--$( ".singledate2" ).datepicker({ dateFormat: 'dd-mm-yy' }).datepicker("setDate", '<?=date("d-m-Y")?>');--}}

            $('.singledate1').daterangepicker({

                singleDatePicker: true,
                showDropdowns: true,
                dateFormat: 'mm/dd/yy'

            });


            $('.singledate2').daterangepicker({

                singleDatePicker: true,
                showDropdowns: true
            });


            $('.clockpicker').clockpicker({
                donetext: 'Done',


            }).find('input').change(function () {
                //console.log(this.value);
            });

        });


        $("#AddPatient").on('click',function (){

            $("#errorMsg").hide();

            var balance = $("#balance").val();
            var paid = $("#paid").val();
            var patient_id = $("#searchpatients").val();
            var treatment_ids = $("#treatment_ids").val();
            var treatment_date = $("#treatment_date").val();
            var department_id = $("#department_id").val();
            var sel_user = $("#sel_user").val();
            var doctor_name = $("#doctor_name").val();
            var qty = $("#qty").val();
            var amount = $("#amount").val();
            var t_amount = $("#t_amount").val();
            var discount = $("#discount").val();
            var net = $("#net").val();

            var _token = $('meta[name="csrf-token"]').attr('content');

            if(patient_id == ''){
                    Swal.fire("Please insert Patient Id");
                    return false;
            }


            $('#AddPatient').prop('disabled', true);

            //Ajax Request
            $.ajax({
                url: "{{ route('store_patient_treatment') }}",
                type: "POST",
                data: {_token:_token,
                    balance:balance,
                    paid:paid,
                    patient_id:patient_id,
                    treatment_ids:treatment_ids,
                    treatment_date:treatment_date,
                    department_id:department_id,
                    sel_user:sel_user,
                    doctor_name:doctor_name,
                    qty:qty,
                    amount:amount,
                    t_amount:t_amount,
                    discount:discount,
                    net:net},
                success: function (data) {

                    $("#storePatient")[0].reset();

                    $("#errorMsg").html(data);
                    $("#errorMsg").show();
                    $("#btn_loading").click();
                    $('#AddPatient').prop('disabled', false);
                }
            });
            //Ajax Request
        });


        $("#btn_loading").on('click',function (){

            var searchpatients = $("#searchpatients").val();
            var patient_no = $("#patient_no").val();

            var _token = $('meta[name="csrf-token"]').attr('content');


            $('#btn_loading').prop('disabled', true);

            //Ajax Request
            $.ajax({
                url: "{{ route('get_ptient_detail_waqar') }}",
                type: "POST",
                data: {_token:_token,
                    searchpatients:searchpatients,
                    patient_no:patient_no},
                success: function (data) {

                    $('#example23').DataTable().destroy();
                    $('#example24').DataTable().destroy();
                    $('#example25').DataTable().destroy();
                    $('#example26').DataTable().destroy();

                    $('#btn_loading').prop('disabled', false);

                    $("#patientInfo").html(data[4]);
                    $("#paidTreatment").html(data[0]);
                    $("#partialTreatment").html(data[1]);
                    $("#unpaidTreatment").html(data[2]);
                    $("#cancelTreatment").html(data[3]);

                    $('#example23').DataTable({
                        responsive: true,
                        dom: 'Bfrtip',
                        order:[0,'desc'],
                        buttons: [
                            'copy', 'csv', 'excel', 'pdf', 'print'
                        ]
                    });

                    $('#example24').DataTable({
                        responsive: true,
                        dom: 'Bfrtip',
                        order:[0,'desc'],
                        buttons: [
                            'copy', 'csv', 'excel', 'pdf', 'print'
                        ]
                    });

                    $('#example25').DataTable({
                        responsive: true,
                        dom: 'Bfrtip',
                        order:[0,'desc'],
                        buttons: [
                            'copy', 'csv', 'excel', 'pdf', 'print'
                        ]
                    });

                    $('#example26').DataTable({
                        responsive: true,
                        dom: 'Bfrtip',
                        order:[0,'desc'],
                        buttons: [
                            'copy', 'csv', 'excel', 'pdf', 'print'
                        ]
                    });
                    $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');


                }
            });
            //Ajax Request
        });

        $(document).ready(function() {

            $('#searchPatientform').on('keyup', function() {
                var searchpatientsInput = $('#searchpatients').val();
                var patient_noInput = $('#patient_no').val();

                patientDetails(searchpatientsInput,patient_noInput);
            });



            function patientDetails(searchpatientsInput,patient_noInput) {
                $.ajax({
                    url: '{{route("get_ptient_detail")}}',
                    headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                    type: 'POST',
                    data: {
                        searchpatients: searchpatientsInput,
                        patient_no: patient_noInput
                    },
                    dataType: 'json',
                    success: function(response) {

                        if (response==='exist') {
                            $('#nic_check').text('Already Exist.');
                            $('#nic_check').addClass('alert-danger');
                            // $('input#nic_no').css('border', '3px solid #f44444 !important;');
                            document.getElementById('nic_no').style.setProperty('border', '3px solid #f44444', 'important');


                        } else {
                            $('#nic_check').text('');
                            $('#nic_check').removeClass('alert-danger');
                            document.getElementById('nic_no').style.setProperty('border', '3px solid #87ff87', 'important');

                            // $('#nic_check').addClass('alert-success');
                        }
                    },
                    error: function() {
                        $('#nic_check').text('Error checking NIC uniqueness.');
                    }
                });
            }
        });





        function GetAmount($obj) {
            var treatment_id  =$obj.value;
            $.ajax({
                type: "POST",
                url: '{{route("get_treatment_amount")}}',
                headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                data: {treatment_id:treatment_id},
                success: function (response) {
                    $("#sel_user").empty();
                    $("#sel_user").append("<option value=''>- select -</option>");
                    $.each(response.response.data, function (i,v) {
                       /* console.log(v);
                        console.log('Testing');
                        console.log(v.treatment_id);*/
                        $("#sel_user").append("<option value='Regular' data-num="+v.regular_rate+" >Regular Rate "+v.regular_rate+"</option>");
                        $("#sel_user").append("<option value='Executive' data-num="+v.executive_rate+">Executive Rate "+v.executive_rate+"</option>");
                        $("#sel_user").append("<option value='Fast Track' data-num="+v.fast_track_rate+">Fast Track Rate "+v.fast_track_rate+"</option>");
                        // $('#amount').val(v.regular_rate);
                        $('#rate').val(v.regular_rate);
                        $('#ratees').val(v.regular_rate);
                        $('#exeec').val(v.executive_rate);
                        $('#fasst').val(v.fasst);
                        // $('#rate').val(v.regular_rate);
                        $('#exec').val(v.fast_track_rate);
                        $('#fast').val(v.fast_track_rate);
                        // calculateRowTotal();

                    })

                    /*console.log(response.response.data.regular_rate);
                    console.log(response.response);*/
                }
            });
        }


        $('#sel_user').on('change',function(){

            var amount = $("#sel_user ").find(":selected").attr('data-num');

            $("#amount").val(amount);

        })

        $('#treatment_ids').on('change',function(){

            $("#amount").val('');

        })


        function calculateRateType($obj) {
            var amount = parseInt($('#ratees').val());
            // var percentage = parseInt($('#percentages_' ).val());
            //console.log(amount);
            // var amounts =(amount * percentage)/100;
            // var total=amount - amounts;
            // var total_amount = parseFloat(total);
            $('#amount').val(amount);
            // $('#net').val(amount);
            // calculateTotal()
        }
        function calculateExecutiveRateType($obj) {
            var amount = parseInt($('#exeec').val());
            // var percentage = parseInt($('#percentages_' ).val());
            //console.log(amount);
            // var amounts =(amount * percentage)/100;
            // var total=amount - amounts;
            // var total_amount = parseFloat(total);
            $('#amount').val(amount);
            // $('#net').val(amount);
            // calculateTotal()
        }
        function calculateFatRateType($obj) {
            var amount = parseInt($('#fasst').val());
            // var percentage = parseInt($('#percentages_' ).val());
            // console.log(amount);
            // var amounts =(amount * percentage)/100;
            // var total=amount - amounts;
            // var total_amount = parseFloat(total);
            $('#amount').val(amount);
            // $('#net').val(amount);
            // calculateTotal()
        }

        function calculateRowTotal($obj) {
            var amount = parseInt($('#t_amount').val());
            var percentage = parseInt($('#discount' ).val());
            var paid = parseInt($('#paid').val());
            //console.log(paid);
            var amounts =(amount * percentage)/100;
            var total = amount - amounts;
            var remainings = total - paid;
            //console.log(remainings);
            var total_amount = parseFloat(remainings);
            var t_amount= parseFloat(total);
            $('#net').val(t_amount);
            $('#balance').val(total_amount);
            // calculateTotal()

        }

        function calculateFatRateType($obj) {
            var amount = parseInt($('#fasst').val());
            // var percentage = parseInt($('#percentages_' ).val());
            // console.log(amount);
            // var amounts =(amount * percentage)/100;
            // var total=amount - amounts;
            // var total_amount = parseFloat(total);
            $('#amount').val(amount);

            // calculateTotal()
        }

        function calculateTotalAmount($obj) {
            var amount = parseInt($('#amount').val());
            var qty = parseInt($('#qty' ).val());
            // var paid = parseInt($('#paid').val());
            //console.log(paid);
            var amounts =(amount * qty);
            // var total = amount - amounts;
            // var remainings = total - paid;
            // console.log(amounts);
            var total_amount = parseFloat(amounts);
            $('#t_amount').val(total_amount);
            // calculateTotal()
            // $('#net').val(total_amount);
        }


        // $("#btn_loading").on('click',function (){
        //
        //     alert('loading');
        //     $("#summarize_loding").submit();
        //     $("#loading_2").show();
        //
        // })


    </script>

@endsection
