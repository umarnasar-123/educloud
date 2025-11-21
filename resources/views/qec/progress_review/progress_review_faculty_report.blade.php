@extends('layout.main')
@section('title','Progress Reviews Report Project & Faculty Wise')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Progress Reviews Report Project & Faculty Wise</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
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
                            <th>Project</th>
                            <th>Faculty</th>
                            <th>Total Attempted Student</th>
                            <th>Total Student</th>
                            <th>Percentage</th>
                        </tr>
                    </thead>
                    <tbody>

                        @foreach($data_list as $row)
                        <tr>
                            <td>{{ $row->project }}</td>
                            <td>{{ $row->faculty }}</td>
                            <td>{{ $row->total_attemp }}</td>
                            <td>{{ $row->total_count }}</td>
                            <td>
                                @if ($row->total_attemp==0)
                                    @php
                                    $total_attemp=null;
                                    @endphp
                                @else
                                @php
                                    $total_attemp=$row->total_attemp;
                                @endphp
                                @endif

                                {{ number_format($total_attemp/$row->total_count*100,2) }} %
                            </td>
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
