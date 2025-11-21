@extends('layout.main')
@section('title',' Student Balances List')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Generate Student Voucher </h4>
        </div>
        <!-- Step 1 -->
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{url('studentcenter/vouchers/issuing-transport-vouchers')}}">Issuing Transport Voucher</a></li>
                    <li class="breadcrumb-item active">Generate Student Voucher</li>
                </ol>


                {{--                <a href="{{url('new_student_voucher')}}" type="submit" class="btn btn-success  d-lg-block m-l-15">--}}

                {{--                    <i class="fa fa-plus-circle"></i> Generate Voucher</a>--}}
            </div>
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
                <form action="{{route('new_student_voucher')}}" id="empForm"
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
                                    <th>Semester id </th>
                                    <th>For Month </th>
                                    <th>Amount </th>
                                    <th>Remarks</th>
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
                                            <td><input type="text" class="form-control"  readonly name="student_id[]"  value="{{ $row->student_id }}"></td>
                                            <td><input type="text" class="form-control"  readonly name="semester_id[]"  value="{{ $row->semester_id }}"></td>
                                            <td><input type="text" class="form-control"   readonly name="for_month[]" value="{{ $row->for_month }}"></td>
                                            {{--                                    <td><a href="{{url('edit_transport_station')}}/{{$row->transport_station_id}}">edit</a></td>--}}
                                            <td><input type="text" class="form-control"   readonly name="amount[]" value="{{$row->amount}}"></td>
                                            <td><input type="text" class="form-control"   readonly name="remarks[]" value="{{$detail_account_ids->detail_account_title}}"></td>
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
