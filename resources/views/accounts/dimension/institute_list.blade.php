@extends('layout.finance_main')
@section('title','Institutes')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Institutes</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                    <li class="breadcrumb-item active">Institutes</li>
                    <a href="{{route('create-institutes')}}" class="btn btn-info m-l-15"><i class="fa fa-plus-circle"></i>Add New Institute</a>

                </ol>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">

            <div class="card">

                <div class="card-body">

                    <h6 class="card-subtitle"></h6>
                    <div class="table-responsive m-t-40">
                        <table id="example23"
                               class="display nowrap table table-hover table-striped table-bordered"
                               cellspacing="0" width="100%">
                            <thead>
                            <tr>
                                <th>S.No</th>
                                <th>Company Code</th>
                                <th>Company Name</th>
                                <th>Project Code</th>
                                <th>Project Name</th>
                                <th>Faculty Code</th>
                                <th>Faculty Name</th>
                                <th>Institute Code</th>
                                <th>Institute Name</th>
                                <th>Action</th>

                            </tr>
                            </thead>
                            <tbody>
                            @foreach($institute as $key => $val)
                                                        <tr>
                                                            <td>{{++$key}}</td>
                                                            <td>{{$val->company_code}}</td>
                                                            <td>{{$val->company_name}}</td>
                                                            <td>{{$val->project_code}}</td>
                                                            <td>{{$val->project_name}}</td>
                                                            <td>{{$val->faculty_code}}</td>
                                                            <td>{{$val->faculty_name}}</td>
                                                            <td>{{$val->institute_code}}</td>
                                                            <td>{{$val->institute_name}}</td>
                                                            <td><a href="{{route('edit-institutes')}}?id={{base64_encode($val->id)}}" class="btn btn-primary">Edit</a></td>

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
        $(document).ready(function () {
            // responsive table

            $('#example23').DataTable({

                dom: 'Bfrtip',
                responsive: true,
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]

            });
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');


            $('#example231').DataTable({

                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]

            });
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');
        });






    </script>
@endsection
