@extends('layout.main')
@section('title','BOF Search Agenda Items')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">BOF Search Agenda Items</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                    <li class="breadcrumb-item active">BOF Search Agenda Items</li>
                </ol>
                {{--<a href="{{ route('create-bos-mom-item') }}" class="btn btn-dark  d-lg-block m-l-15">
                    <i class="fa fa-plus-circle"></i> Insert Minute Of Meeting Item</a>--}}
                {{--<a href="#" class="btn btn-dark  d-lg-block m-l-15">
                    <i class="fa fa-plus-circle"></i> Minute Of Meeting Listing</a>--}}

                <a href="{{ route('create-bof') }}" class="btn btn-success  d-lg-block m-l-15">
                    <i class="fa fa-plus-circle"></i> Create New BOF</a>
                <a href="{{ route('bof-agenda-item-listing') }}" class="btn btn-primary  d-lg-block m-l-15">
                    BOF Agenda Item Listing</a>
                <a href="{{ route('create-bof-agenda-item') }}" class="btn btn-dark  d-lg-block m-l-15">
                    <i class="fa fa-plus-circle"></i> Insert Agenda Item</a>
                <a href="{{ route('bof-agenda-item-listing-fetch') }}" class="btn btn-primary  d-lg-block m-l-15">
                    Minutes of Meeting</a>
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
                        <div class="m-t-40">
                            <form method="POST" action="{{route('bof-mom-report')}}" target="_blank">
                                @csrf
                                <div class="row">
                                    <div class="col-md-1">
                                        <div class="form-group">
                                            <label>Agenda No</label>
                                            <select class="custom-select form-control select2" required  name="agenda_no">
                                                <option value="0">- Select -</option>
                                                @foreach($bof_agenda_no as $key => $val)
                                                    <option value="{{$val->bof_no}}">{{$val->bof_no}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">

                                            <button class="btn btn-dark" type="submit">BOF MOM Report</button>
                                        </div>
                                    </div>
                                </div>
                            </form>

                            <div class="row">
                                <div class="col-md-4" >
                                    <div class="form-group">
                                        <label class="control-label">Faculty</label>
                                        <div class="input-group mb-3">
                                            <select id="faculty_id" name="faculty_id" class="form-control custom-select select2">
                                                <option value="">Select Faculty</option>
                                                @foreach($faculty as $fitem)
                                                <option value="{{$fitem->faculty_id}}">{{$fitem->faculty}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                {{--<div class="col-md-4" >
                                    <div class="form-group">
                                        <label class="control-label">Department</label>
                                        <div class="input-group mb-3">
                                            <select id="department_id" name="department_id" class="form-control custom-select select2">
                                                <option value="">Select Department</option>
                                                @foreach($departments as $ditem)
                                                    <option value="{{$ditem->department_id}}">{{$ditem->department_short_name}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>--}}

                                <div class="col-md-4" >
                                    <div class="form-group">
                                        <label class="control-label">BOF No.</label>
                                        <div class="input-group mb-3">
                                            <select id="bof_no" name="bof_no" class="form-control custom-select select2">
                                                <option value="">Select BOF No</option>
                                                @foreach($bof as $bitem)
                                                    <option value="{{$bitem->bof_no}}">{{$bitem->bof_no}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>

                            </div> <!-- Row -->

                            <button id="searchBtn" type="button" class="btn btn-success mr-2">Search</button>
                        </div>
                    </div>

                </div>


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
                                <th>Sno</th>
                                <th>BOF No</th>
                                <th>BOF Agenda Item #</th>
                                <th>Description</th>
                                <th>Created By</th>
                                <th>Created At</th>
                                <th>Document(s)</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody id="content">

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
                responsive: false,
                dom: 'Bfrtip',
                order: true,
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');
        });


        $("#searchBtn").on('click', function () {

            var faculty_id = $("#faculty_id").val();
            //var department_id = $("#department_id").val();
            var bof_no = $("#bof_no").val();
            var _token = $('meta[name="csrf-token"]').attr('content');

            $('#example23').DataTable().destroy();

            $.ajax({
                url: "{{route('bof-agenda-item-search')}}",
                type: "POST",
                data: {_token:_token,
                    faculty_id:faculty_id,
                    bof_no:bof_no},
                success: function (data) {
                    $("#content").html(data);

                    $('#example23').DataTable({
                        responsive: false,
                        dom: 'Bfrtip',
                        order: true,
                        buttons: [
                            'copy', 'csv', 'excel', 'pdf', 'print'
                        ]
                    });
                    $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');
                }
            });
        });

    </script>
@endsection
