<?php
// <?php
use Carbon\Carbon;
?>
@extends('layout.main')
@section('title','Dental Hospital Treatment')

@section('main')
    <style>
        .radios {
            display: flex;
            gap: 10px;
            justify-content: center;
            align-items: center;
        }
        .radios label {
            display: flex;
            gap: 6px;
        }
    </style>

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Create Hospital Treatment</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>

                    <li class="breadcrumb-item">Create Hospital Treatment</li>

                </ol>
            </div>
        </div>
    </div>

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

    <div class="row">


        <div class="col-12">

            <div class="card">
                <div class="card-body" style="background: #cccccc9c;">
                    <!-- <h4 class="card-title">Search Studente</h4> -->

                    <form action="{{route('store_patient_treatment')}}" id="" class="validation-wizard wizard-circle" method="post" enctype="multipart/form-data">
                        @csrf

                        <div class="row">


                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">TREATMENT DATE </label>
                                    <input type="date"  style="min-width: 300px;" class="form-control"   readonly name="treatment_date" id="treatment_date"  value="{{date('Y-m-d', time())}}" />
                                     <input type="hidden"     style="min-width: 300px;" class="form-control"  value="{{$ids}}" name="patient_id" id="patient_id"  />
{{--                                     <input type="hidden"     style="min-width: 300px;" class="form-control"  value="{{$hospital_patients->doctor_id}}" name="doctor_id" id="patiennt_id"  />--}}
                                     <input type="hidden"     style="min-width: 300px;" class="form-control"  value="{{$hospital_patients->department_id}}" name="department_id" id="patiennt_id"  />
                                     <input type="hidden"     style="min-width: 300px;" class="form-control"  value="{{$hospital_patients->entry_user}}" name="entry_user" id="patiennt_id"  />


                                    <div id="searchError" class="alert-danger"></div>

                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">TREATMENT NAME </label>
                                    <select class="custom-select form-control select2" required id="search-button" name="treatment_id" onchange="GetAmount(this);">

                                        <option value="">--- Choose ---</option>
                                        @foreach($treatments as $department)
                                            <option value="{{$department->treatment_id}}" >{{$department->treatment_name}}</option>
                                        @endforeach
                                    </select>
{{--                                    <input type="text" style="min-width: 300px;" class="form-control" name="treatment_name" id="treatment_name' + "/>--}}
                                    <div id="searchError" class="alert-danger"></div>
                                </div>
                            </div>
                            <div class="col-md-3">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Select Rate Type</label>
                                <select class="custom-select form-control" required  id="sel_user" name="depart_id">
                                    <option value="">- Select -</option>
                                </select>
                            </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Select Doctor Name</label>
                                    <select class="custom-select form-control select2" required  name="doctor_name">
                                        <option value="">- Select -</option>
                                        @foreach($all_active_emp as $emp)
                                        <option value="{{$emp->emp_id}}">{{$emp->emp_name}}({{$emp->emp_id}}) </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
{{--                            <div class="col-md-4 row">--}}
{{--                                <div class="form-group">--}}
{{--                                    <label for="exampleInputEmail1" style="display: block;">RATE TYPE </label>--}}
{{--                                    <div class="radios">--}}
{{--                                        <label for="html">--}}
{{--                                            <input type="radio" id="ratees" name="amount1" onchange="calculateRateType(this);" ><input type="text" style="width: 72px;" class="form-control" readonly="true" id="rate" onchange="calculateRateType(this);">Regular--}}
{{--                                            <input type="hidden" value="Regular" name="tedd">--}}
{{--                                        </label>--}}
{{--                                        <label for="javascript">--}}
{{--                                            <input type="radio" id="fasst" name="amount1" onchange="calculateFatRateType(this);" ><input type="text" style="width: 72px;" class="form-control" readonly="true" id="fast">--}}
{{--                                            Fast Track <input type="hidden" value="Fast Track" name="tedd">--}}
{{--                                        </label>--}}
{{--                                        <label for="css">--}}
{{--                                            <input type="radio" id="exeec" name="amount1" onchange="calculateExecutiveRateType(this);" ><input type="text" style="width: 72px;" class="form-control" readonly="true" id="exec">Executive--}}
{{--                                            <input type="hidden" value="Regular" name="tedd">--}}
{{--                                        </label>--}}

{{--                                    </div>--}}

{{--                                    <select class="custom-select form-control" required id="search-button"  name="rate_type" >--}}

{{--                                        <option value="">--- Choose ---</option>--}}
{{--                                        <option value="Regular">Regular</option>--}}
{{--                                        <option value="fast track">fast track</option>--}}
{{--                                        <option value="executive">executive</option>--}}
{{--                                    </select>--}}
{{--                                    <input type="text" style="min-width: 300px;" class="form-control" name="rate_type" id="rate_type' "/>--}}
{{--                                    <div id="searchError" class="alert-danger"></div>--}}
                                </div>
                            </div>
                        </div>
                        <div class="row">

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">QTY </label>
                                    <input type="text" required style="min-width: 300px;" class="form-control" name="qty" id="qty" onchange="calculateTotalAmount(this);" />
                                    <div id="searchError" class="alert-danger"></div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">AMOUNT  </label>
                                    <input type="text" required style="min-width: 300px;" class="form-control" name="amount_db" id="amount"/>
                                    <div id="searchError" class="alert-danger"></div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">TOTAL </label>
                                    <input type="text" required style="min-width: 300px;" class="form-control" name="t_amountt" id="t_amount"/>
                                    <div id="searchError" class="alert-danger"></div>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">DISCOUNT(%) </label>
                                    <input type="text" required style="min-width: 300px;"  class="form-control" placeholder="Like 10" name="discount" id="discount" onchange="calculateRowTotal(this);"  />
                                    <div id="searchError" class="alert-danger"></div>
                                </div>
                            </div>
                        </div>
                            <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">NET </label>
                                    <input type="text" required style="min-width: 300px;" readonly class="form-control" name="net" id="net"/>
                                    <div id="searchError" class="alert-danger"></div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">PAID </label>
                                    <input type="text" required style="min-width: 300px;" class="form-control" name="paid" id="paid" onchange="calculateRowTotal(this);" />
                                    <div id="searchError" class="alert-danger"></div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">BALANCE </label>
                                    <input type="text" required style="min-width: 300px;" class="form-control" name="balance" id="balance"/>
                                    <div id="searchError" class="alert-danger"></div>
                                </div>
                            </div>
                            </div>
                            <div class="form-group">
                                <br><br>

                                <input type="submit" class="form-control btn btn-primary" value="submit">
                            </div>

                        </div>

                    </form>

                </div>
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
{{--                            <div class="col-md-1">--}}
{{--                                <a href="{{url('create_patient_treatment')}}/{{$searchpatient}}" type="button" class="btn btn-primary float-right">Add New Treatment</a>--}}
{{--                            </div>--}}
{{--                            --}}{{--                        </button>--}}
{{--                            <div class="col-md-1">--}}
{{--                                --}}{{--                       &nbsp;&nbsp; <button type="button" class="btn btn-primary float-right" style="margin:0.5em;">--}}
{{--                                <a class="btn btn-primary float-right" href="{{url('create_visit')}}/{{$searchpatient}}" type="button" class="btn btn-primary float-right">Add New Visit</a>--}}
{{--                                --}}{{--                        </button>--}}
{{--                            </div>--}}
                        </div>
                        <form action="{{url('get_ptient_detail')}}" method="get">
                            <div class="row">



{{--                                <div class="col-md-4">--}}
{{--                                    <label>Patient Id:</label>--}}
{{--                                    <div class='input-group mb-3'>--}}
{{--                                        <input type="text" class="form-control" name="searchpatients" id="searchpatients">--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                                <div class="col-md-4">--}}
{{--                                    <label>Patient Phone No:</label>--}}
{{--                                    <div class='input-group mb-3'>--}}
{{--                                        <input type="number" class="form-control" name="patient_no" id="patient_no">--}}
{{--                                    </div>--}}
{{--                                </div>--}}

{{--                                <div class="col-md-2"></div>--}}
                                @foreach( $visit as $key => $val )
                                    <div class="col-md-4">
                                        <h3>Patient Visit Schedule</h3>
                                        <h4 style="font-weight: 900;">{{$val->patient_name}}</h4>
                                        <h4 style="font-weight: 900;">{{$val->search_title}}</h4>
                                        <h4 style="font-weight: 900;">{{$val->cell_no}}</h4>
                                        <h4 style="font-weight: 900;">{{$val->label_01}}</h4>
                                        <h4 style="font-weight: 900;">{{$val->label_02}}</h4>
                                        <h4 style="font-weight: 900;">Visit ID: {{$val->value_03}}</h4>

                                        <div class='input-group mb-3'>



                                        </div>
                                    </div>
                                @endforeach

                            </div>
{{--                            <div class="row">--}}

{{--                                <div class="col-md-4">--}}
{{--                                    <div class='input-group' style="margin-top: 30px;">--}}
{{--                                        --}}{{--                                        <input type="hidden" name="summerizeReport" value="summerizeReport">--}}
{{--                                        <button type="submit" id="btn_loading" name="submit" class="btn btn-info mb-2 d-lg-block m-l-15">--}}
{{--                                            <i--}}
{{--                                                class="fa fa-plus-circle"></i>Search--}}
{{--                                        </button>--}}
{{--                                    </div>--}}
{{--                                </div>--}}

{{--                            </div>--}}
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

                            <tbody>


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
                        <th>Patient Id </th>
                        <th>rate_type </th>
                        <th>qty </th>
                        <th>balance</th>
                        <th>paid </th>
                        <th>status </th>
                        <th colspan="2" style="text-align: center">operations</th>
                    </tr>
                    </thead>

                    <tbody>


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
                <th>Patient Id </th>
                <th>rate_type </th>
                <th>qty </th>
                <th>paid </th>
                <th>Amount</th>
                <th>status </th>
                <th colspan="2" style="text-align: center">operations</th>
            </tr>
            </thead>

            <tbody>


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
        <th>Patient Id </th>
        <th>rate_type </th>
        <th>qty </th>
        <th>paid </th>
        <th>Return Amount</th>
        <th>status </th>
        {{--        <th>operations</th>--}}
    </tr>
    </thead>

    <tbody>


    @foreach( $cancel as $key => $val )
        <tr>
            <td>
                <a href="{{url('get_transaction_report')}}/{{ $val->transaction_id }}" target="_blank" >{{ $val->transaction_id }}</a>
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


@endsection
        @section('script')

{{--            <script>--}}

{{--                $(document).on('change', '#search-button', function () {--}}
{{--                    $.ajax({--}}
{{--                        type: "POST",--}}
{{--                        url: '{{route("treatment_get")}}',--}}
{{--                        data: {treatment_id:treatment_id},--}}
{{--                        success: function (response) {--}}
{{--                            var html = '';--}}
{{--                            // console.log(html);--}}
{{--                            // console.log(response.data.data.emp_id);--}}
{{--                            $("#sel_user").empty();--}}
{{--                            $("#sel_user").append("<option value='0'>- select -</option>");--}}
{{--                            $.each(response.response.data, function (i, v) {--}}
{{--                                console.log(v.department_id);--}}
{{--                                console.log(html);--}}
{{--                                $("#sel_user").append("<option value='"+v.department_id+"'>"+v.department_name+"</option>");--}}
{{--                            })--}}
{{--                        }--}}
{{--                    });--}}
{{--                });--}}


{{--            </script>--}}

        <script>
        function GetAmount($obj) {
        // console.log($obj.getAttribute('data-row_id'))
        // var row_id = $obj.getAttribute('data-row_id');
        var treatment_id  =$obj.value;
        //console.log(treatment_id)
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

        $('#search-button').on('change',function(){

            $("#amount").val('');

        })


        </script>
        <script>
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
        console.log(paid);
        var amounts =(amount * qty);
        // var total = amount - amounts;
        // var remainings = total - paid;
        // console.log(amounts);
        var total_amount = parseFloat(amounts);
        $('#t_amount').val(total_amount);
        // calculateTotal()
        // $('#net').val(total_amount);
    }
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
        $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');
    });
</script>
        @endsection
