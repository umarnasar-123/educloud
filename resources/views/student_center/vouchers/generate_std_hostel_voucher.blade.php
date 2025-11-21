@extends('layout.main')
@section('title',' Student Hostel Voucher')

@section('main')

    <div class="container-fluid" style="background: white;margin-top: -10px;">

        <div class="row page-titles">

            <div class="col-md-5 align-self-center">

                <h4 class="text-themecolor" style="color: darkgreen;" >Generate Student Hostel Voucher</h4>

            </div>

            <div class="col-md-7 align-self-center text-right">

                <div class="d-flex justify-content-end align-items-center">

                    <ol class="breadcrumb">

                        <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{url('studentcenter/vouchers/issuing-transport-vouchers')}}">Issuing Transport Voucher</a></li>
                        <li class="breadcrumb-item active">Generate Student Hostel Voucher</li>

                    </ol>

                </div>

            </div>

        </div>

    </div>

    <div class="row" style="margin-top: 2rem;">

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

    {{--********************************************************************************************--}}
    <div class="row" >
        <div class="col-12">
            {{--                    <h4 class="text-themecolor heading-blue">Student Manual Exam Entry</h4>--}}
            {{--                    <span style="text-align: justify;color: maroon;margin-top: -5px;">This page is used to add student marks--}}
            {{--                        without Offer No. You can not update or delete previous records.<br>--}}
            {{--                        Recent entry in one day time period is available for updation and deletion.<br></span>--}}
            <div class="card">
                <form action="{{route('issuing-hostel-student-voucher')}}" id="empForm"
                      class="validation-wizard wizard-circle"
                      method="post" enctype="multipart/form-data">
                    @csrf()

                    <div class="card-body">
                        {{--             ****************************************************************--}}
                        <div class="row">
                            <div class="col-md-2">
                                <label>Bank Id</label>
                                <select class="custom-select form-control" name="bank_id" required>
                                    {{--                                    <option></option>--}}
                                    @foreach($project_id as $project_ids)
                                        <option value="{{$project_ids->detail_account_id}}">{{$project_ids->detail_account_title}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2"><div class="form-group">
                                    <label>Payment method</label>
                                    <select class=" custom-select form-control " id="paymentMethod" name="payment_method" onchange="" required>

                                        {{--                                        <option value=""></option>--}}
                                        {{--                                    <option value="A">A</option>--}}
                                        <option value="Voucher" selected>Voucher</option>
                                        <option value="Cash">Cash</option>
                                        <option value="Pay Order">Pay Order</option>
                                        <option value="Cheque">Cheque</option>
                                    </select>
                                </div></div>
                            <div class="col-md-2" id="instrumentno">
                                <label id="instrumentno_">Instrument No</label>
                                <div class='input-group mb-3'>
                                    <input type='text' class="form-control" value="" name="instrument_no" id=""/>
                                    <div class="input-group-append">

                                    </div>
                                    {{--                            @if( $errors->first('leave_start') )--}}
                                    {{--                                <div class="text-danger">--}}
                                    {{--                                    {{ $errors->first('leave_start') }}--}}
                                    {{--                                </div>--}}
                                    {{--                            @endif--}}
                                </div>
                            </div>
                            <div class="col-md-2">
                                <label>Instrument Bank</label>
                                <div class='input-group mb-3'>
                                    <input type='text' class="form-control" value="" name="instrument_bank" id="intrument_bank"/>
                                    <div class="input-group-append">

                                    </div>
                                    {{--                            @if( $errors->first('leave_start') )--}}
                                    {{--                                <div class="text-danger">--}}
                                    {{--                                    {{ $errors->first('leave_start') }}--}}
                                    {{--                                </div>--}}
                                    {{--                            @endif--}}
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label>General Remarks</label>
                                <div class='input-group mb-3'>
                                    <input type='text' class="form-control" value="" name="general_remarks"/>
                                    <div class="input-group-append">

                                    </div>
                                    {{--                            @if( $errors->first('leave_start') )--}}
                                    {{--                                <div class="text-danger">--}}
                                    {{--                                    {{ $errors->first('leave_start') }}--}}
                                    {{--                                </div>--}}
                                    {{--                            @endif--}}
                                </div>
                            </div>


                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <label>Entry Date:</label>
                                <div class='input-group mb-3'>
                                    <input type='date' class="form-control" value="{{date('Y-m-d', time())}}" readonly name="entry_date"/>
                                    <div class="input-group-append">

                                    </div>
                                    {{--                            @if( $errors->first('leave_start') )--}}
                                    {{--                                <div class="text-danger">--}}
                                    {{--                                    {{ $errors->first('leave_start') }}--}}
                                    {{--                                </div>--}}
                                    {{--                            @endif--}}
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label>Issued Date:</label>
                                <div class='input-group mb-3'>
                                    <input type='date' class="form-control" value="{{date('Y-m-d', time())}}" readonly name="issued_date"/>
                                    <div class="input-group-append">

                                    </div>
                                    {{--                            @if( $errors->first('leave_start') )--}}
                                    {{--                                <div class="text-danger">--}}
                                    {{--                                    {{ $errors->first('leave_start') }}--}}
                                    {{--                                </div>--}}
                                    {{--                            @endif--}}
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label>Due Date:</label>
                                <div class='input-group mb-3'>
                                    <input type='date' class="form-control" value="{{date('Y-m-d', $date)}}" name="due_date"/>
                                    <div class="input-group-append">

                                    </div>
                                    {{--                            @if( $errors->first('leave_start') )--}}
                                    {{--                                <div class="text-danger">--}}
                                    {{--                                    {{ $errors->first('leave_start') }}--}}
                                    {{--                                </div>--}}
                                    {{--                            @endif--}}
                                </div>
                            </div>
                        </div>
                        {{--             *********************************************************************--}}
                        <h4 class="card-title"></h4>
                        <h6 class="card-subtitle"></h6>
                        {{--                        <div class="table-responsive m-t-0">--}}
                        <input type="hidden" name="student_id1" value="{{$student_id}}">
                        <h3>Generate Student Voucher</h3>


                        {{--                    @csrf--}}
                        {{--                                                            <input type="hidden" name="searchpatient" value="{{$searchpatient}}">--}}
                        {{--                                                            <input type="hidden" name="searchedclass" value="{{$searchedclass}}">--}}
                        <div class="table-responsive">
                            <table class="table color-table primary-table">




                                {{--                            @foreach($semester as $val)--}}

                                <thead>
                                <tr>
                                <tr>
                                    <th>Sno</th>
                                    <th>Student id </th>
                                    <th>Account</th>
                                    <th>Balance</th>
                                    {{--                                    <th>Sno</th>--}}

                                </tr>
                                </tr>
                                </thead>

                                <tbody>


                                @foreach ( $std_balances as $row )
                                    <?php
                                    $detail_account_id = DB::select("select * from detail_chart_of_accounts where detail_account_id='" . $row->detail_account_id . "'");

                                    ?>
                                    @foreach($detail_account_id as $detail_account_ids)
                                        <tr>
                                            <td><input type="checkbox" name="balances[]" value=""></td>
                                            <td><input type="text" class="form-control"  readonly name="student_id[]"  value="{{ $student_id }}"></td>
                                            {{--                                    <td><input type="text" class="form-control"  readonly name="semester_id[]"  value="{{ $row->semester_id }}"></td>--}}
                                            {{--                                    <td><a href="{{url('edit_transport_station')}}/{{$row->transport_station_id}}">edit</a></td>--}}
                                            {{--                                    @if($row->dr != null)--}}
                                            {{--                                    <td><input type="text" class="form-control"   readonly name="amount[]" value="{{$row->dr}}"></td>--}}
                                            {{--                                    @else--}}
                                            {{--                                        <td><input type="text" class="form-control"   readonly name="amount[]" value="{{$row->cr}}"></td>--}}
                                            {{--                                    @endif--}}
                                            <td><input type="text" class="form-control"   readonly name="remarks[]" value="{{$detail_account_ids->detail_account_title}}"></td>
                                            <td><input type="text" class="form-control"   readonly name="for_month[]" value="{{ $row->balance }}"></td>

                                        </tr>
                                    @endforeach
                                @endforeach
                                <br>  <br>
                                &nbsp;&nbsp;&nbsp;&nbsp; <button type="submit" class="form-group btn btn-primary float-right" value="generate voucher" name="generate voucher">Generate Voucher</button>


                                </tbody>

                            </table>
                            {{--                                                                <input type="submit" class="form-group btn btn-primary" value="Save Attendance">--}}
                        </div>
                    </div>

                </form>
            </div>
            {{--************************************Cancel Treatments**************************************************************************--}}
            {{--                        *******************************Partials Payments******************************************************--}}




            {{--                       ************************************************************************--}}
        </div>


    </div>


    {{--    **********************************************************************************--}}


@endsection


@section('script')
    <script src="{{ asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script>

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
        $(document).ready(function() {
            // responsive table

            $('#example23').DataTable({
                responsive: true,
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');
        });
    </script>
    {{--    <script>--}}
    {{--        $("#paymentMethod").on('change',function() {--}}

    {{--            if (this.value == "Voucher") {--}}

    {{--                var title_name = 'Voucher';--}}

    {{--                $('#instrumentno').removeClass('d-none');--}}
    {{--                $('#instrumentno_').removeClass('d-none');--}}
    {{--                $("[name='intrument_no']").attr('required', true);--}}
    {{--                // $("[name='intrument_bank']").attr('required', true);--}}


    {{--                $('input[name=intrument_no]').val('');--}}
    {{--            }--}}
    {{--        });--}}
    {{--    </script>--}}
@endsection
