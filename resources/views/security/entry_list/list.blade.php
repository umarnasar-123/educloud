@extends('layout.main')
@section('title','HU Vehicle Entry List')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">HU Vehicle Entry List</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                    <li class="breadcrumb-item active">HU Vehicle Entry List</li>
                    <a href="{{route('gate-entry-create')}}" class="btn btn-info m-l-15"><i class="fa fa-plus-circle"></i>Add New Entry</a>
                </ol>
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
                            <thead>
                            <tr>

                                <th>S.No</th>
                                <th>Name</th>
                                <th>CNIC</th>
                                <th>Mobile NO</th>
                                <th>Department</th>
                                <th>Vehicle NO</th>
                                <th>Time IN</th>
                                <th>Time OUT</th>
                                <th>Purpose of visit</th>
                                <th>Action</th>
                                <th>GatePass</th>
                            </tr>
                            </thead>
                            <tbody>

                            @foreach ( $data as $val )
                                <tr>

                                    <td>{{ $val->gatepass_id }}</td>
                                    <td>{{ $val->name }}</td>
                                    <td>{{ $val->cnic }}</td>
                                    <td>{{ $val->mobile_no }}</td>
                                    <td>{{ $val->department_name }}</td>
                                    <td>{{ $val->vehicle_no }}</td>
                                    <td>{{ $val->time_in }}</td>
                                    <td>{{ $val->time_out }}</td>
                                    <td>{{substr( $val->purp_of_visit,0,20) }}...<span class="btnreadmore_data"> {{substr($val->purp_of_visit,20)}}</span><a href="javascript:;"  class="btnreadmore">Read more</a></td>

                                    <td>

                                        @if($val->time_out == null)
                                        <form action="{{route('gate-entry-edit')}}" method="post">
                                            @csrf
                                            <input type="hidden" name="gatepass_id" value="{{ $val->gatepass_id }}">
                                       <button type="submit" class="btn btn-outline-danger">Time Out</button>
                                    </form>
                                       @else
                                            <button class="btn btn-outline-success">Time Out Successfully</button>
                                            @endif
                                    </td>
                                    <td><a href="{{route('gate-entry-pass-print')}}?id={{ base64_encode($val->gatepass_id) }}" class="btn btn-primary" target="_blank">Print</a></td>
                                </tr>
                            @endforeach

                            </tbody>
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
            // $('#config-table').DataTable({
            //     responsive: true
            // });
            $('#example23').DataTable({
                dom: 'Bfrtip',
                order: [[0, 'desc']],
                responsive: true,
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');
        });

        $(".btnreadmore_data").hide();

        $(".btnreadmore").click(function(){

            var readmorebtn= $(this).text();
            if(readmorebtn=='Read more'){
                $(this).parent().find('span').show();
                $(this).text('Read less');
            } else {
                $(this).parent().find('span').hide();
                $(this).text('Read more');

            }

        })
    </script>
@endsection
