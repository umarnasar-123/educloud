@extends('layout.main')
@section('title','HU Phone Ext')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">HU Phone Ext</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                    <li class="breadcrumb-item active">HU Phone Ext</li>
                </ol>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">

            <div class="card">

                <div class="card-body">
                    <h4 class="card-title">HU Phone Ext</h4>
                    <h6 class="card-subtitle"></h6>
                    <div class="table-responsive m-t-40">
                        <table id="example23"
                               class="display nowrap table table-hover table-striped table-bordered"
                               cellspacing="0" width="100%">
                            <thead>
                            <tr>
                                <th>S.No</th>
                                <th>Phone Ext</th>
                                <th>Department</th>

                            </tr>
                            </thead>
                            <tbody>
                            <tr>
                            <td>1</td>
                            <td>12701</td>
                            <td>Systems</td>
                            </tr>
                            <tr>
                                <td>1</td>
                                <td>12881</td>
                                <td>Systems - HOD</td>
                            </tr>
{{--                            @foreach ( $user_leaves as $row )--}}
{{--                                <tr>--}}
{{--                                    <td>{{ $row->emp_id }}</td>--}}
{{--                                    <td>{{ Carbon\Carbon::parse($row->start_date)->format('d-m-Y') }}</td>--}}
{{--                                    <td>{{ Carbon\Carbon::parse($row->end_date)->format('d-m-Y') }}</td>--}}
{{--                                    <td>{{ $row->total_days }}</td>--}}
{{--                                    <td>{{ $row->leave_type }}</td>--}}
{{--                                    <td>{{ $row->leave_name }}</td>--}}
{{--                                    <td>{{ $row->reason }}</td>--}}
{{--                                    <td>{{ $row->status }}</td>--}}
{{--                                </tr>--}}
{{--                            @endforeach--}}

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
            $('#config-table').DataTable({
                responsive: true
            });
            $('#example23').DataTable({
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');
        });
    </script>
@endsection
