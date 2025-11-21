@extends('layout.main')
@section('title','HR Clearance Hierarchy')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">HR Clearance Level Listing</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                    <li class="breadcrumb-item active">HR Clearance Level Listing</li>
                </ol>
                <a href="{{ route('clearance.hr.create') }}" class="btn btn-success d-none d-lg-block m-l-15">
                    <i class="fa fa-plus-circle"></i> Create Hierarchy</a>

                <a href="{{ route('hr-emp-level') }}"  class=" btn btn-info d-none m-l-15">
                    <i class="fa fa-plus-circle"></i> Update Level</a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            @if (session()->has('success'))
                <div class="alert alert-success">
                    {{ session()->get('success') }}
                </div>
            @elseif (session()->has('error'))
                <div class="alert alert-danger">
                    {{ session()->get('error') }}
                </div>
            @endif
            <div class="card">

                <div class="card-body">
                    <h4 class="card-title"></h4>
                    <h6 class="card-subtitle"></h6>
                    <div class="table-responsive m-t-40">
                        <table id="clr-heracy"
                               class="display nowrap table table-hover table-striped table-bordered"
                               cellspacing="0" width="100%">
                            <thead>
                            <tr>
                                <th>S.No</th>
                                <th>Emp Name / ID</th>
                                <th>Report To</th>
                                <th>Hierarchy Level</th>
                                <th>Created Date</th>
                                <th class="d-none">Action</th>
                            </tr>
                            </thead>
                            <tbody>
                            @if(count($data) > 0)
                                @foreach ( $data as $dt )
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $dt->employees->emp_name }} - {{$dt->employees->emp_id}}</td>
                                        <td>{{ $dt->employees_to->emp_name }} - {{$dt->employees_to->emp_id}}</td>
                                        <td>{{ $dt->level_no }}</td>
                                        <td>{{ \Carbon\Carbon::parse($dt->created_at)->format('d-M-y') }}</td>
                                        <td class="d-none"><a class="btn waves-effect waves-light btn-danger" href="{{url('/hr/emp/hierarchy/edit/'.$dt->id)}}">Delete</a> </td>
                                    </tr>
                                @endforeach
                            @endif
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
            $('#clr-heracy').DataTable();

        });
    </script>
@endsection
