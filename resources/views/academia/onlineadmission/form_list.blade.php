@extends('layout.main')
@section('title','Admission without Payment')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Admission without Payment</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                    <li class="breadcrumb-item active">Admission without Payment</li>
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
                            <th>App Id</th>
                                <th>Inquiry date</th>
                                <th>Student Name</th>
                                <th>Father name</th>
                                <th>Student Cell No</th>
                                <th>Project Name</th>
                                <th>Faculty Name</th>
                                <th>Program Name</th>
                                <th>Center</th>
                                <th>Offer type</th>
                                <th>Status</th>
                                <th>Print</th>
                                <th>Verification Code</th>
                                <th>Last Updated</th>
                                <th>Student Province </th>

                            </tr>
                            </thead>
                            <tbody>


                            @foreach ( $query as $row )

                                <tr>
                                    <td>{{ $row->applicant_id }}</td>
                                    <td>{{ $row->inquiry_date }}</td>
                                    <td>{{ $row->student_name }}</td>
                                    <td>{{ $row->father_name }}</td>
                                    <td>{{ $row->student_cell_no }}</td>
                                    <td>{{ $row->project }}</td>
                                    <td>{{ $row->faculty }}</td>
                                    <td>{{ $row->program }}</td>
                                    <td>{{ $row->test_center }}</td>
                                    <td>{{ $row->offer_type }}</td>
                                    <td>{{ $row->status }}</td>
                                    <td>{{ $row->print }}</td>
                                    <td>{{ $row->verification_code }}</td>
                                    <td>{{ $row->last_updated }}</td>
                                    <td>{{ $row->student_province }}</td>
                                    <form action="{{url('acdemia/onlineadmission/edit-applicant-info')}}" mehod="GET">
                                        <input type="hidden" name="applicant_id" value="{{$row->applicant_id}}">
                                    <td><input type="submit" name="submit" value="Edit"></td>
                                    </form>
                                </tr>
                            @endforeach

                            </tbody>
                        </table>
                        {{ $query->links() }}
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
