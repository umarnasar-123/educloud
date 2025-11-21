@extends('layout.main')
@section('title','Transport Debit Balances List')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Transport Debit Balances  List</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{url('transport_related')}}">Transport Related</a></li>
                    <li class="breadcrumb-item active">Transport Debit Balances List</li>
                </ol>
                <a href="{{url('create_transport_station')}}" class="btn btn-success  d-lg-block m-l-15">
                    <i class="fa fa-plus-circle"></i> Create New</a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">

            <div class="card">

                <div class="card-body">
                    <h4 class="card-title"></h4>
                    <h6 class="card-subtitle"></h6>
                    <div class="table-responsive m-t-40">

                        <table id="example23"
                               class="display nowrap table table-hover table-striped table-bordered"
                               cellspacing="0" width="100%">
                            {{--                                                            <tr>--}}
                            {{--                                                                <td><label style="font-size:25px;">Transport Total</label></td></tr>--}}
                            <thead>
                            <tr>
                                <th>Student Id</th>
                                <th>Student Name </th>
                                <th>Student Cell No</th>
                                <th>Student  Faculty </th>
                                <th>Student Current Semester</th>
                                <th>Station Name </th>
                                <th>Debit Balance </th>
                                <th>Student Picture</th>
                                {{--                                <th>Transport Total</th>--}}
                            </tr>
                            </thead>
                            <tbody>


                            @foreach ( $transportings as $val )
                                <tr>
                                    <td>{{$val->student_id}}</td>
                                    <td>{{$val->student_name}}</td>
                                    <td>{{$val->student_cell_no}}</td>
                                    <td>{{$val->faculty_short_name}}</td>
                                    <td>{{$val->semester}}</td>
                                    <td>{{$val->transport_station}}</td>
                                    <td>{{$val->total}}</td>
                                    {{--                                    <td ><b>{{$grand_totals}}</b></td>--}}
{{--                                @foreach($transportings as $testinging)--}}
                                    <?php

                                    $image = '';
                                    //if ($val->ticket_owner_type == 'Student'  ){
                                        $image_blob = \Illuminate\Support\Facades\DB::table('students_pictures')
                                            ->where('student_id',$val->student_id)
                                            ->first();

                                        isset($image_blob) ? $image = $image_blob->pic : '';
                                        ?>
                                    <td><img src="data:image/jpg;base64,{{ chunk_split(base64_encode(isset($image) ? $image : '')) }}"></td>
{{--                                    @endforeach--}}
                                </tr>

                            @endforeach

                            </tbody>
                            <div class="form-group">
                                <tr>
{{--                                    <td><label style="font-size:25px;">Transport Total</label></td>--}}
{{--                                    <td> <label style="font-size:27px;"><b>{{$grand_totals}}</b></label></td></tr>--}}
                                    <td><label style="font-size:25px;">Transport Total</label></td>
                                    <td> <label style="font-size:27px;"><b>{{$grand_totals}}</b></label></td></tr>
                                {{--                                <input type="text" value="{{$grand_totals}}">--}}
                            </div>
                        </table>

                    </div>
                </div>

            </div>




        </div>

    </div>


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
@endsection
