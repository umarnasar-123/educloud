@extends('layout.main')
@section('title', 'Registered Student Against Transport')

@section('main')
    <div class="container-fluid" style="background: white;margin-top: -10px;">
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
                    {{--                <a href="{{url('create_transport_station')}}" class="btn btn-success  d-lg-block m-l-15"> --}}
                    {{--                    <i class="fa fa-plus-circle"></i> Create New</a> --}}
                </div>
            </div>
        </div>
    </div>
    <br>
    <div class="row">
        <div class="col-md-12">

            <div class="card">

                <div class="card-body">
                    <h4 class="card-title"></h4>
                    <h6 class="card-subtitle"></h6>
                    <div class="table-responsive m-t-40">
                        <table id="example23" class="display nowrap table table-hover table-striped table-bordered"
                            cellspacing="0" width="100%">
                            <thead class="bg-success text-white">
                                <tr>
                                    <th>Transport Id </th>
                                    <th>Transport Name</th>
                                    <th>Capacity </th>
                                    <th>Reg Active Students </th>
                                    <th>Available Seats </th>

                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $t_capacity = 0;
                                $total_capacity = 0;
                                $t_active = 0;
                                $total_active = 0;
                                ?>

                                @foreach ($transport_list as $row)
                                    <tr>
                                        <td>{{ $row->transport_id }}</td>
                                        <td>{{ $row->transport_name }}</td>
                                        <?php
                                        $total_capacity += $row->capacity;
                                        $total_active += $row->reg_active_stds;
                                        $available_seats = $row->capacity - $row->reg_active_stds;
                                        if ($available_seats > 0) {
                                            $t_active += $available_seats;
                                        }
                                        
                                        ?>
                                        <td>{{ $row->capacity }}</td>
                                        <td>{{ $row->reg_active_stds }}</td>
                                        @if ($available_seats > 0)
                                            <td>{{ $row->capacity - $row->reg_active_stds }}</td>
                                        @else
                                            <td>{{ $row->capacity }}</td>
                                        @endif

                                    </tr>
                                @endforeach
                                <tr style="background-color: #aaa;color: white;">
                                    <td>Total</td>
                                    <td></td>
                                    <td>{{ $total_capacity }}</td>
                                    <td>{{ $total_active }}</td>
                                    <td>{{ $t_active }}</td>
                                </tr>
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
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass(
                'btn btn-primary mr-1');
        });
    </script>
@endsection
