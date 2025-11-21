@extends('layout.main')
@section('title','Transport Station  List')

@section('main')
    <div class="container-fluid" style="background: white;margin-top: -10px;">
        <div class="row page-titles">
            <div class="col-md-5 align-self-center">
                <h4 class="text-themecolor" style="color: darkgreen;" ><b> Transport  Station List</b></h4>
            </div>
            <div class="col-md-7 align-self-center text-right">
                <div class="d-flex justify-content-end align-items-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active"> Transport  Station List</li>
                    </ol>
                    <a href="{{url('create_transport_station')}}" class="btn btn-success  d-lg-block m-l-15">
                        <i class="fa fa-plus-circle"></i> Create New</a>
                </div>
            </div>
        </div>
    </div>
    <BR>

    <div class="row">
        <div class="col-md-12">

            <div class="card">

                <div class="card-body">
                    <h4 class="card-title heading-blue">Transport Stations</h4>
                    <h6 style="color: maroon;"  class="card-subtitle">
                        This page is used to manage different transport stations.</h6>
                    <div class="table-responsive m-t-40">
                        <table id="example23"
                               class="display nowrap table table-hover table-striped table-bordered"
                               cellspacing="0" width="100%">
                            <thead>
                            <tr>
                                <th>transport Station id </th>
                                <th>transport Station</th>
                                <th>Fee Amount </th>
                                <th>Operations </th>

                            </tr>
                            </thead>
                            <tbody>


                            @foreach ( $transport_stations as $row )

                                <tr>
                                    <td>{{ $row->transport_station_id }}</td>
                                    <td>{{ $row->transport_station }}</td>
                                    <td>{{ $row->fee_amount }}</td>
                                    <td><a href="{{url('edit_transport_station')}}/{{$row->transport_station_id}}">edit</a></td>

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
