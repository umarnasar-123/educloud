@extends('layout.main')
@section('title','Admissions Applications')
<style>
    .container, .container-fluid, .container-lg, .container-md, .container-sm, .container-xl{
        margin-left: 0;
    }

</style>
@section('main')


    <div class="container-fluid" style="background: white;margin-top: -10px;">
        <div class="row page-titles">
            <div class="col-md-5 align-self-center">
                <h4 class="text-themecolor" style="color: darkgreen;" >Admissions Applications</h4>
            </div>
            <div class="col-md-7 align-self-center text-right">
                <div class="d-flex justify-content-end align-items-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">Admissions Applications</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <div class="row" style="margin-top: 2rem;">
        <div class="col-12">
            @if(session()->has('success'))
                <div class="alert alert-success">
                    {{ session()->get('success') }}
                </div>
            @endif

            @if(session()->has('errors'))
                <div class="alert alert-danger">
                    {{ session()->get('errors') }}
                </div>
            @endif
        </div>
    </div>
    <div class="card">
        <div class="card-body">
            <h4 class="card-title">Admissions Applications</h4>
            {{--            <h6 class="card-subtitle">Last 4 Months</h6>--}}
            <h5 style="color: #d22b67;">This page is used to view and download Online Admissions Applications general information.</h5>
            <div style="margin-left: 1rem;margin-right: 1rem;" class="" >
                <div class="row">
                    <div class="m-t-40 table-responsive">
                        <table  class="table table-bordered user_datatable display nowrap
                         table-hover table-striped "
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
                                <th>Test Center</th>
                                <th>Offer Type </th>
                                <th>Voucher Status</th>
                                <th>Program Preference </th>
                                <th>Qualification </th>
{{--                                <th width="100px">Action</th>--}}
                            </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
{{--<title>Laravel 8 Server Side Datatables Tutorial</title>--}}
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.1.3/css/bootstrap.min.css" />
<link href="https://cdn.datatables.net/1.10.16/css/jquery.dataTables.min.css" rel="stylesheet">
<link href="https://cdn.datatables.net/1.10.19/css/dataTables.bootstrap4.min.css" rel="stylesheet">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.0/jquery.validate.js"></script>
<script src="https://cdn.datatables.net/1.10.16/js/jquery.dataTables.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/js/bootstrap.min.js"></script>
<script src="https://cdn.datatables.net/1.10.19/js/dataTables.bootstrap4.min.js"></script>
@section('script')


    <!-- end - This is for export functionality only -->

    <script type="text/javascript">
        $(function () {
            var table = $('.user_datatable').DataTable({
                processing: true,
                serverSide: true,
                order:[ [ 1, 'desc' ]] , //or asc
                // "columnDefs" : [{"targets":2, "type":"date-eu"}],

                ajax: "{{ route('admiission-applicant-list') }}",
                columns: [
                    {data: 'applicant_id', name: 'applicant_id'},
                    {data: 'inquiry_date', name: 'inquiry_date',},
                    {data: 'student_name', name: 'student_name'},
                    {data: 'father_name', name: 'father_name'},
                    {data: 'student_cell_no', name: 'student_cell_no'},
                    {data: 'project', name: 'project'},
                    {data: 'faculty', name: 'faculty'},
                    {data: 'program', name: 'program'},
                    {data: 'test_center', name: 'test_center'},
                    {data: 'offer_type', name: 'offer_type'},
                    {data: 'status', name: 'status'},
                    {data: 'program_preference', name: 'program_preference'},
                    {data: 'qualification', name: 'qualification'},
                    // {data: 'action', name: 'action', orderable: false, searchable: false},
                ]
            });
        });
    </script>
@endsection

