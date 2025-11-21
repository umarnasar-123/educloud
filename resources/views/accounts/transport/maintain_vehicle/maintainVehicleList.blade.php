@extends('layout.finance_main')
@section('title', 'Maintain Vehicle List With Vehicle Details Listing')

@section('main')

    <style>
        table thead tr th {
            background: #333f4f;
            color: #fff;
            position: sticky;
            top: 0;
            z-index: 1;
        }

        tbody tr td {
            border: 2px solid #333F4F !important;
        }

        tr td:nth-child(4) {
            text-align: left;
        }
    </style>

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">@yield('title')</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active">@yield('title')</li>
                </ol>
                <a href="{{ route('maintainVehicle.form') }}" class="btn btn-success  d-lg-block m-l-15">
                    <i class="fa fa-plus-circle"></i>Create @yield('title')</a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            @if (session()->has('status'))
                <div class="alert alert-success">
                    {{ session()->get('status') }}
                </div>
            @endif

            @if (session()->has('errors'))
                <div class="alert alert-danger">
                    {{ session()->get('errors') }}
                </div>
            @endif
            <div class="card">

                <div class="card-body">
                    <h4 class="card-title"></h4>
                    <h6 class="card-subtitle"></h6>
                    <div class="table-responsive  scrollitm-t-40">
                        <table id="example23"
                            class="display nowrap text-center table table-hover table-striped table-bordered"
                            cellspacing="0" width="100%">
                            <thead>
                                <tr>
                                    <th>SNO</th>
                                    <th>Company</th>
                                    <th>Head Of Transport</th>
                                    <th>Tranport Type</th>
                                    <th>Tranport Nature</th>
                                    <th>Route Details</th>
                                    <th>Route Distance KM</th>
                                    <th>Title Of Vehicle</th>
                                    <th>No. Of Seats</th>
                                    <th>Make</th>
                                    <th>Model</th>
                                    <th>Chasis No.</th>
                                    <th>Engine No.</th>
                                    <th>Vehicle No.</th>
                                    <th>Route No.</th>
                                    <th>Seat No. Range From</th>
                                    <th>Seat No. Range To</th>
                                    <th>Created at</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>

                                @foreach ($data_list as $key => $row)
                                    <tr>
                                        <td>{{ ++$key }}</td>
                                        <td>{{ $row->assign_company }}</td>
                                        <td>{{ $row->assign_head_of_transport }} (
                                            {{ $row->head_of_transport_title }} )</td>
                                        <td>{{ $row->assign_transport_type }} (
                                            {{ $row->transport_type_title }} )</td>
                                        <td>{{ $row->assign_transport_nature }} (
                                            {{ $row->transport_nature_title }} )</td>
                                        <td>{{ $row->route_details }}</td>
                                        <td>{{ $row->route_distance_km }}</td>
                                        <td>{{ $row->title_of_vehicle }}</td>
                                        <td>{{ $row->no_of_seats }}</td>
                                        <td>{{ $row->make }}</td>
                                        <td>{{ $row->model }}</td>
                                        <td>{{ $row->chasis_no }}</td>
                                        <td>{{ $row->engine_no }}</td>
                                        <td>{{ $row->vehicle_no }}</td>
                                        <td>{{ $row->assign_route_number }} ( {{ $row->route_title }} )</td>
                                        <td>{{ $row->seat_no_range_from }}</td>
                                        <td>{{ $row->seat_no_range_to }}</td>
                                        <td>{{ $row->created_at }}</td>
                                        <td>{{ $row->status }}</td>
                                        {{-- <td><a href="{{route('chart-edit')}}?id={{base64_encode($row->id)}}" class="btn btn-primary">Edit</a></td> --}}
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

    <script src="{{ asset('assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script>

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
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass(
                'btn btn-primary mr-1');
        });
    </script>


@endsection
