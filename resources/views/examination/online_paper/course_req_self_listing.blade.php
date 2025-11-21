@extends('layout.main')
@section('title', 'Employee Course Request Listing')

<style>
    .card {
        border: 1px solid #00c282;
        font: message-box;
        box-shadow: 0 0 5px #00c282;
    }
</style>

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Course Request Listing</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active">Self Course Request Listing</li>
                </ol>
                <a href="{{ route('emp-course-request') }}" class="btn btn-success  d-lg-block m-l-15">
                    New Request</a>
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
                        <table id="example23" class="display nowrap table table-hover table-striped table-bordered"
                            cellspacing="0" width="100%">
                            <thead class="bg-success text-white">
                                <tr>
                                    <th>S.No.</th>
                                    <th>Emp ID</th>
                                    <th>Emp Name</th>
                                    <th>Course Title</th>
                                    <th>Course ID</th>
                                    <th>Offer No</th>
                                    <th>Per HR Rate</th>
                                    <th>Created At</th>
                                    <th>Level 1</th>
                                    <th>Level 1 Status</th>
                                    <th>Level 2</th>
                                    <th>Level 2 Status</th>
                                    <th>Level 3</th>
                                    <th>Level 3 Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($data as $key => $row)
                                    <tr>
                                        <td>{{ ++$key }}</td>
                                        <td>{{ $row->emp_id }}</td>
                                        <td>{{ $row->name }}</td>
                                        <td>{{ $row->course_name }}</td>
                                        <td>{{ $row->course_id }}</td>
                                        <td><span class="badge badge-success">{{ $row->offer_no }}</span></td>
                                        <td>{{ $row->per_hr_rate }}</td>
                                        <td>{{ date('d M, Y', strtotime($row->created_at)) }}</td>
                                        <td><span class="badge badge-cyan">{{ $row->level1_emp_id }}</span></td>
                                        <td>{{ $row->level1_status }}</td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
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
            $('#example23').DataTable({
                responsive: true,
                dom: 'Bfrtip',
                order: true,
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });

            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass(
                'btn btn-primary mr-1');
        });
    </script>
@endsection
