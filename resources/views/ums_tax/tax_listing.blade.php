@extends('layout.main')
@section('title','Tax Listing')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Tax Listing</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                    <li class="breadcrumb-item active">Tax Listing</li>
                </ol>
                <a href="{{ route('importExportTaxView') }}" class="btn btn-success  d-lg-block m-l-15">Upload File</a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            @if(session()->has('status'))
                <div class="alert alert-success">
                    {{ session()->get('status') }}
                </div>
            @endif

            @if(session()->has('errors'))
                <div class="alert alert-danger">
                    {{ session()->get('errors') }}
                </div>
            @endif
        <div class="card">

            <div class="card-body">

                <div class="row">
                    <div class="col-md-2" >
                        <div class="form-group" id="">
                            <label>Enter Year</label>
                            <div class="input-group mb-3">
                                <input type="text" class="form-control" name="emp_code" placeholder="Enter Year" >
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2" >
                        <div class="form-group" id="">
                            <label>Select Project</label>
                            <div class="input-group mb-3">
                                <select id="project" name="project" class="form-control custom-select">
                                    <option value="">Select Project</option>
                                    @foreach($project as $p)
                                        <option value="{{$p->project}}">{{$p->project}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3" >
                        <div class="form-group" id="">
                            <label>Select Faculty</label>
                            <div class="input-group mb-3">
                                <select id="faculty" name="faculty" class="form-control custom-select">
                                    <option value="">Select Faculty</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3" >
                        <div class="form-group" id="">
                            <label>Select Department</label>
                            <div class="input-group mb-3">
                                <select id="department" name="department" class="form-control custom-select">
                                    <option value="">Select Department</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2" >
                        <div class="form-group" id="">
                            <label>&nbsp;</label>
                            <div class="input-group mb-3">
                                <input type="submit" class="form-control btn btn-success" name="submit" value="Search">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="table-responsive m-t-40">
                    <table id="example23"
                        class="display nowrap table table-hover table-striped table-bordered"
                        cellspacing="0" width="100%">
                        <thead>
                        <tr>
                            <th>Employee Code</th>
                            <th>Employee Name</th>
                            <th>CNIC</th>
                            <th>Department</th>
                            <th>Designation</th>
                            <th>Tax Salary</th>
                            <th>Tax Code</th>
                            <th>Action</th>
                        </tr>
                        </thead>
                        <tbody>
                            @foreach ( $record as $row )
                                <tr>
                                    <td>{{$row->emp_code}}</td>
                                    <td>{{$row->employee_name}}</td>
                                    <td>{{$row->cnic}}</td>
                                    <td>{{$row->department}}</td>
                                    <td>{{$row->designation}}</td>
                                    <td>{{$row->tax_salary}}</td>
                                    <td>{{$row->tax_code}}</td>
                                    <td>
                                        <a href="{{url('/edit/tax/record/'.$row->id)}}" class="btn btn-primary">Edit</a>
                                        <a href="#" class="btn btn-dark">Delete</a>
                                        <a href="{{url('/view/tax/certificate/'.$row->id)}}" class="btn btn-warning" target="_blank">Create Certificate</a>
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
                order: true,
                "lengthMenu": [[25, "All", 50, 100], [25, "All", 50, 100]],
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');
        });

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $("#project").on('change',function (){
            $('#faculty').html('');
            let project = $('#project').val();
            $.ajax({
                type: "POST",
                url: '{{ route('get-faculty-tax') }}',
                data: {project: project},
                success: function(response) {
                    $('#faculty').html(response);
                }
            });
        });

        $("#faculty").on('change',function (){
            $('#department').html('');
            let faculty = $('#faculty').val();
            $.ajax({
                type: "POST",
                url: '{{ route('get-department-tax') }}',
                data: {faculty: faculty},
                success: function(response) {
                    $('#department').html(response);
                }
            });
        });
    </script>
@endsection
