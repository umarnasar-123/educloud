@extends('layout.main')
@section('title','Online Admissions Follow-Up')

@section('main')


    <div class="container-fluid" style="background: white;margin-top: -10px;">
        <div class="row page-titles">
            <div class="col-md-5 align-self-center">
                <h4 class="text-themecolor" style="color: darkgreen;" >Online Admissions Follow-Up</h4>
            </div>
            <div class="col-md-7 align-self-center text-right">
                <div class="d-flex justify-content-end align-items-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">Online Admissions Follow-Up</li>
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
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12">
                        {{--                        <button type="button" class="btn btn-primary float-right" style="margin:0.5em;"><a href="{{url('create_patient_treatment')}}/{{$searchpatient}}" type="button" class="btn btn-primary float-right">Add New Treatment</a></button>--}}
                        {{--                        &nbsp;&nbsp; <button type="button" class="btn btn-primary float-right" style="margin:0.5em;"><a href="{{url('create_visit')}}/{{$searchpatient}}" type="button" class="btn btn-primary float-right">Add New Visit</a></button>--}}
                        <h4 class="card-title">Search By Applicant Id</h4>
{{--                        <h6 style="color: #d22b67;"  class="card-subtitle">This page is used to manage all admissions inquiries.</h6>--}}

                        <form action="{{route('admiission-follow-up')}}" method="GET">

                            <div class="row">
                                <div class="col-md-2">
                                    <input type="text" name="query" placeholder="Search..." class="form-control" value="{{$searchTerm}}">
                                </div>
                                <div class="col-md-2">
                                    <button style="background-color: #015C47;color: white;" type="submit" name="submitbtn" value="search" class="btn">Search</button>
                                    <a href="{{route('admiission-follow-up')}}" style="background-color:#03a9f3;color: white;" type="submit"  class="btn">Empty Filter</a>

                                </div>

                            </div>
                        </form>

                    </div>

                </div>

            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-12">

            <div class="card">

                <div class="card-body">
{{--                    <h4 class="card-title"></h4>--}}
{{--                    <h6 class="card-subtitle"></h6>--}}
                    <h4 class="card-title">Online Admissions Follow-Up
                    </h4>
                    <h6 style="color: #d22b67;"  class="card-subtitle">This page is used to manage all Admissions Follow-Up.

                    </h6>

                    <div class="table-responsive m-t-40">
                        <table id="example23"
                               class="display nowrap table table-hover table-striped table-bordered"
                               cellspacing="0" width="100%">
                            <thead>
                            <tr>
                                <th></th>
                                <th>App Id</th>
                                <th>Student Name</th>
                                <th>Student Cell No</th>
                                <th>Project </th>
                                <th>Faculty </th>
                                <th>Program </th>
                                <th>Follow-Up detail</th>
                                <th>Offer type</th>
                                <th>Status</th>
                                <th>Edit</th>


                            </tr>
                            </thead>
                            <tbody>


                            @foreach ( $query as $row )

                                <tr>
{{--                                    <form action="{{url('acdemia/onlineadmission/edit-follow-up-info')}}" mehod="GET">--}}
                                        <td></td>
                                        <td>{{ $row->applicant_id }}</td>
                                        <td>{{ $row->student_name }}</td>
                                        <td>{{ $row->student_cell_no }}</td>
                                        <td>{{ $row->project }}</td>
                                        <td>{{ $row->faculty }}</td>
                                        <td>{{ $row->program }}</td>
                                        <td>{{ $row->test_center }}</td>
{{--                                        <td>{{ $row->verification_code }}</td>--}}
                                        <td>{{ $row->offer_type }}</td>
{{--                                        <input type="hidden" name="applicant_id" style="background-color:#fb9678; color: whitesmoke " class="btn btn-circle"  value="{{$row->applicant_id}}">--}}
                                        {{--                                        <td><input type="submit" name="submit" value="Edit"></td>--}}
{{--                                        <input type="submit" name="applicant_id" style="background-color:#fb9678; color: whitesmoke;height: 45px;width:65px; " class="btn btn-circle" value="{{ $row->applicant_id }}">--}}

                                        <td>{{ $row->status }}</td>

{{--                                    </form>--}}
                                    <td>
                                        <form action="{{url('acdemia/onlineadmission/edit-follow-up-info')}}" mehod="GET">
                                            <input type="hidden" name="applicant_id" class="btn btn-primary btn-sm" value="{{ $row->applicant_id }}">
                                            <input type="submit" name="edit" class="btn btn-primary btn-sm" value="Edit">
                                        </form>
                                    </td>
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
