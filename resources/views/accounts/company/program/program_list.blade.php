@extends('layout.finance_main')
@section('title','Program Listing')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Program Listing</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                    <li class="breadcrumb-item active"><a href="{{route('program-list')}}">Program Listing </a></li>
                </ol>
                <a href="{{ route('program-form') }}" class="btn btn-success  d-lg-block m-l-15">
                    <i class="fa fa-plus-circle"></i> Create Program</a>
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
                    <h4 class="card-title"></h4>
                    <h6 class="card-subtitle"></h6>
                    <div class="table-responsive m-t-40">
                        <table id="example23"
                               class="display nowrap table table-hover table-striped table-bordered"
                               cellspacing="0" width="100%">
                            <thead>
                            <tr>
                                <th>SNO</th>
                                <th>Company Code</th>
                                <th>Company Name</th>
                                <th>Program Code</th>
                                <th>Program Name</th>
                                <th>Operating Unit Code</th>
                                <th>Operating Unit Name</th>
                                <th>Faculty Code</th>
                                <th>Faculty Name</th>
                                <th>Institute Code</th>
                                <th>Institute Name</th>
                                <th>Department Group Code</th>
                                <th>Department Group Name</th>
                                <th>Department Code</th>
                                <th>Department Name</th>
                                <th>Action</th>

                            </tr>
                            </thead>
                            <tbody>

                            @foreach ( $program_list as $key => $row )
                                <tr>
                                    <td>{{++$key}}</td>
                                    <td>{{$row->company_code}}</td>
                                    <td>{{$row->company_name}}</td>
                                    <td>{{$row->program_code}}</td>
                                    <td>{{$row->program_name}}</td>
                                    <td>{{$row->project_code}}</td>
                                    <td>{{$row->project_name}}</td>
                                    <td>{{$row->faculty_code}}</td>
                                    <td>{{$row->faculty_name}}</td>
                                    <td>{{$row->institute_code}}</td>
                                    <td>{{$row->institute_name}}</td>
                                    <td>{{$row->dept_group_code}}</td>
                                    <td>{{$row->dept_group_name}}</td>
                                    <td>{{$row->department_code}}</td>
                                    <td>{{$row->department_name}}</td>
                                    {{--<td>@if($row->status == 'd') Default @endif</td>--}}
                                    <td><a href="{{route('program-edit')}}?id={{base64_encode($row->id)}}" class="btn btn-primary">Edit</a></td>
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
