<?php
// <?php
use Carbon\Carbon;
?>
@extends('layout.main')
@section('title','Indivisual Transport Voucher')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Indivisual Transport Voucher</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
{{--                    <li class="breadcrumb-item"><a href="{{route('transport_station_list')}}">Indivisual Transport Voucher</a></li>--}}
                    <li class="breadcrumb-item">Transport Voucher</li>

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
                    <div class="row">
                        <div class="col-md-4"></div>
                        <div class="col-md-6"></div>
                        <div class="col-md-2">

                        </div>
                    </div>

                    <form action="{{url('update_voucher')}}" id="" class="validation-wizard wizard-circle" method="post" enctype="multipart/form-data">
                        @csrf
{{--                        <button type="submit" value="Submit"> Submit</button>--}}
                        <div class="row">

                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Bank ID</label>

                                    <select class=" custom-select form-control select2" required id="bank_id" name="bank_id" >

{{--                                        <option value="">--- Choose ---</option>--}}
                                        @foreach($bank_title as $banks)
                                          <option value="{{$banks->detail_account_id}}" >{{$banks->detail_account_title}}</option>
                                        @endforeach
                                    </select>

                                    <div id="searchError" class="alert-danger"></div>

                                </div>
                            </div>

                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">VOUCHER NUMBER </label>

                                    <input type="text" style="min-width: 300px;" class="form-control" readonly value="{{$bankvoucher->voucher_no}}" name="voucher_no" id="voucher_no"  />
                                    <input type="hidden" style="min-width: 300px;" class="form-control" readonly value="{{$bankvoucher->student_id ?? '' }}" name="student_id" id="student_id"  />

                                    <div id="searchError" class="alert-danger"></div>

                                </div>
                            </div>

{{--                            <div class="col-md-4">--}}
{{--                                <div class="form-group">--}}
{{--                                    <label for="exampleInputEmail1">CLASS </label>--}}

{{--                                    ?<input type="text" style="min-width: 300px;" class="form-control"  value="" name="class" id="class"  />--}}

{{--                                    <div id="searchError" class="alert-danger"></div>--}}

{{--                                </div>--}}
{{--                            </div>--}}
                            <div class="col-md-2">
                                <div class= "form-group">
                                    <label for="exampleInputEmail1">Payment Method</label>

                                    {{--                                    <input type="text" style="min-width: 300px;" class="form-control"  value="" name="current_address" id="current_address"  />--}}
                                    <select class="custom-select form-control select2" required id="payment_method" name="payment_method" >

                                        {{--                                        <option value="">--- Choose ---</option>--}}
                                        <option value="voucher" >Voucher</option>
                                        <option value="Left" >Cash</option>
                                        <option value="Left" >Pay Order</option>
                                        <option value="Left" >Cheque</option>
                                    </select>
                                    <div id="searchError" class="alert-danger"></div>

                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Instrument No</label>

                                    <input type="text" style="min-width: 300px;" class="form-control"  value="" name="instrument_no" id="instrument_no"  />

                                    <div id="searchError" class="alert-danger"></div>

                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Bank </label>
                                    {{--                                    <select class=" custom-select form-control select2" required id="t_name" name="transport_id" >--}}

                                    {{--                                        <option value="">--- Choose ---</option>--}}
                                    <input type="text" style="min-width: 300px;" class="form-control"  value="" name="bank" id="bank"  />
                                    {{--                                    </select>--}}
                                    {{--                                    <input type="text" style="min-width: 300px;" class="form-control"  value="{{$student_data[0]->student_name}}" name="fee_amount" id="fee_amount"  />--}}

                                    <div id="searchError" class="alert-danger"></div>

                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Entry Date</label>

                                    {{--                                    <select class="custom-select form-control select2" required id="transport_status" name="transport_status" >--}}

                                    {{--                                        <option value="">--- Choose ---</option>--}}
                                    {{--                                        <option value="Active" >Active</option>--}}
                                    {{--                                        <option value="Left" >Left</option>--}}
                                    {{--                                    </select>--}}
                                    {{--                                    <input type="text" style="min-width: 300px;" class="form-control"  value="{{$student_data[0]->student_name}}" name="fee_amount" id="fee_amount"  />--}}
                                    <input type="date" style="min-width: 300px;" class="form-control" readonly value="{{date('Y-m-d', time())}}" name="entry_date" id="entry_date"  />
                                    <div id="searchError" class="alert-danger"></div>

                                </div>
                            </div>


                        </div>

                        {{--                         *****************************************************************************************--}}

                        {{--                        ******************************************************************************************--}}





                        {{--                        ***********************************************************************************--}}

                        <div class="row">



                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">General Remarks </label>

{{--                                    <select class=" form-select form-control select2" required id="station" name="transport_station_id" >--}}

{{--                                        <option value="">--- Choose ---</option>--}}
{{--                                        @foreach($transport_stations as $transport)--}}
{{--                                            <option value="{{$transport->transport_station_id}}" >{{$transport->transport_station}}</option>--}}
{{--                                        @endforeach--}}
{{--                                    </select>--}}
                                    <input type="text" style="min-width: 300px;" class="form-control"  value="" name="general_remarks" id="general_remarks"  />

                                    @if( $errors->first('general_remarks') )
                                        <div class="text-danger">
                                            {{ $errors->first('general_remarks') }}
                                        </div>
                                    @endif
                                    <div id="searchError" class="alert-danger"></div>

                                </div>
                            </div>
                            {{--                            <div class="col-md-4">--}}
                            {{--                                <div class="form-group">--}}
                            {{--                                    <label for="exampleInputEmail1">Transport Admission Date </label>--}}

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Issue Date</label>
                                    <input type="date" style="min-width: 300px;" class="form-control"  value="{{date('Y-m-d', time())}}" name="issue_date" id="issue_date"  />
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Due Date </label>

                                    <input type="date" style="min-width: 300px;" class="form-control"  value="{{ date('Y-m-d', $date)}}" name="due_date" id="due_date"  />

                                    <div id="searchError" class="alert-danger"></div>

                                </div>
                            </div>
                        </div>


                        {{--                        ***************************************************************************************--}}
                        {{--                        ***********************************************************************************--}}

{{--                        <div class="row">--}}




{{--                            <div class="col-md-4">--}}
{{--                                <div class="form-group">--}}
{{--                                    <label for="exampleInputEmail1">Dropped Date </label>--}}

{{--                                    <input type="date" style="min-width: 300px;" class="form-control"  value="" name="transport_dropped_date" id="transport_dropped_date"  />--}}

{{--                                    <div id="searchError" class="alert-danger"></div>--}}

{{--                                </div>--}}
{{--                            </div>--}}
{{--                            <div class="form-group">--}}
{{--                                <br>--}}

{{--                                <input type="submit" class="form-control">--}}
{{--                            </div>--}}
{{--                        </div>--}}



                    {{--                        ***************************************************************************************--}}
{{--                    </table>--}}
                    {{--                            **********************************************************************--}}
                    <div class="card-body">
                        <h4 class="card-title"></h4>
                        <h6 class="card-subtitle"></h6>
                        <div class="table-responsive m-t-40">
{{--                            <h2>Student Transport Ledger</h2>--}}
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
                        <th>Account </th>
                        <th>Amount </th>
                         {{--                <th>Operation</th>--}}
                    </tr>
                    </thead>

                    <tbody>


                    @foreach( $voucher as $key => $val )
                        <tr>
{{--                            --}}{{--                                    <input type="hidden" name="transverse" value="{{$posts[0]->transaction_id}}">--}}
{{--                            <input type="hidden" class="form-control" name="searchstudents" id="searchstudents">--}}
{{--                            <td>{{$val->rownum}}</td>--}}
{{--                            <td>{{$val->transaction_date}}</td>--}}
{{--                            <td>{{$val->transaction_id}}</td>--}}
{{--                            <td>{{$val->class}}</td>--}}
                            <td><input type="text" class="form-control" readonly name="account" value="{{$val->account}}"></td>
                            <td><input type="text" class="form-control" name="amount" value="{{$val->amount}}"></td>
{{--                            <td>{{$val->dr}}</td>--}}
{{--                            <td>{{$val->cr}}</td>--}}
{{--                            <td>{{$val->balance}}</td>--}}
{{--                            --}}{{--                    <td><a href="">edit</a></td>--}}

                        </tr>
                    @endforeach
                    {{--@endif--}}


                    </tbody>


                    </table>
{{--                        <button>type</button>--}}
                        <button type="submit" class="btn btn-dark float-right" value="Submit"> Submit</button>
                </div>
                </form>
            </div>
            {{--                        ***********************************************************************************--}}

            {{--                        <div class="row">--}}


            {{--                            <div class="col-md-4">--}}
            {{--                                <div class="form-group">--}}
            {{--                                    <label for="exampleInputEmail1">Station Wise Fee </label>--}}

            {{--                                    <input type="text" style="min-width: 300px;" class="form-control"  value="4200"{ name="fee_amount" id="fee_amount"  />--}}

            {{--                                    <div id="searchError" class="alert-danger"></div>--}}

            {{--                                </div>--}}
            {{--                            </div>--}}

            {{--                            <div class="col-md-4">--}}
            {{--                                <div class="form-group">--}}
            {{--                                    <label for="exampleInputEmail1">Dropped Reason </label>--}}

            {{--                                    <input type="text" style="min-width: 300px;" class="form-control"  value="" name="transport_dropped_reason" id="fee_amount"  />--}}

            {{--                                    <div id="searchError" class="alert-danger"></div>--}}

            {{--                                </div>--}}
            {{--                            </div>--}}
            {{--                            <div class="col-md-4">--}}
            {{--                                <div class="form-group">--}}
            {{--                                    <label for="exampleInputEmail1">Dropped Date </label>--}}

            {{--                                    <input type="date" style="min-width: 300px;" class="form-control"  value="{{date('Y-m-d', time())}}" name="transport_dropped_date" id="fee_amount"  />--}}

            {{--                                    <div id="searchError" class="alert-danger"></div>--}}

            {{--                                </div>--}}
            {{--                            </div>--}}
            {{--                        </div>--}}

            {{--                        ***************************************************************************************--}}


        </div>
    </div>
    </div>


    </div>


@endsection
@section('script')
    <script>
        {{--function GetDoctor($obj) {--}}
        {{--// console.log($obj.getAttribute('data-row_id'))--}}
        {{--// var row_id = $obj.getAttribute('data-row_id');--}}
        {{--var department_id  =$obj.value;--}}
        {{--console.log(department_id)--}}
        {{--$.ajax({--}}
        {{--type: "POST",--}}
        {{--url: '{{route("get_department")}}',--}}
        {{--headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},--}}
        {{--data: {department_id:department_id},--}}
        {{--success: function (response) {--}}
        {{--console.log(response);--}}
        {{--console.log(response.response);--}}
        {{--$('#doctor_id').val(response.response.data.emp_id);--}}

        {{--//--}}
        {{--// })--}}

        {{--}--}}
        {{--});--}}

        {{--}--}}
        $(document).on('change', '#search-button', function () {
            $.ajax({
                type: "POST",
                url: '{{route("get_department")}}',
                data: $('#department_id').serialize(),
                success: function (response) {
                    var html = 'response';
                    console.log(html);
                    // console.log(response.data.data.emp_id);
                    $("#doctor_id").empty();
                    $("#doctor_id").append("<option value='0'>- select -</option>");
                    $.each(response.response.data, function (i, v) {
                        console.log(v.emp_id);
                        console.log(html);
                        $("#doctor_id").append("<option value='"+v.emp_id+"'>"+v.emp_name+"</option>");
                    })
                }
            });
        });

    </script>
@endsection

