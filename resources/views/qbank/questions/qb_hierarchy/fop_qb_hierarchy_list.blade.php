@extends('layout.main')
@section('title', 'Questions FOP Hierarchy')
@section('style')
    <style>
        span.select2 {
            width: 100% !important;
        }
    </style>
@endsection

@section('main')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Hierarchy List</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Hierarchy List</li>

                </ol>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-body">

            <div class="table-responsive">
                <table id="example23" class="display nowrap table table-hover table-striped table-bordered" cellspacing="0"
                    width="100%">
                    <thead>
                        <tr>
                            <th>S.No</th>
                            <th>Course Title</th>
                            <th>Subject Reviewer</th>




                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($get_qb_hierarchy as $key => $item)
                            <tr>

                                <td>{{ ++$key }}</td>
                                <td>{{ $item->course_code ?? '' }} - {{ $item->course_title ?? '' }}</td>
                                <td>
                                    {{ $item->emp_name }}
                                </td>
                            </tr>
                        @endforeach



                    </tbody>
                </table>
                {{-- <div class="d-flex justify-content-center">
                    {{ $get_qb_hierarchy->links() }}
                </div> --}}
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

    </script>

    <script>
        $(document).ready(function() {


            $('#example23').DataTable({
                dom: 'Bfrtip',
                order: [
                    [0, 'desc']
                ],
                responsive: true,
                buttons: [
                    'csv', 'excel'
                ],
                pageLength: 30 // Set page length to 50 records per page
            });

            // $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');
            $('.buttons-csv,.buttons-excel').addClass('btn btn-primary mr-1');





        });
        // $('#myTable').DataTable({
        //     responsive: true
        // });
    </script>

@endsection
