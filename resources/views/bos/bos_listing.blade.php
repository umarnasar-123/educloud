@extends('layout.main')
@section('title','BOS Listing')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">BOS Listing</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                    <li class="breadcrumb-item active">BOS Listing</li>
                </ol>
                <a href="{{ route('bos-listing') }}" class="btn btn-success  d-lg-block m-l-15">
                    <i class="fa fa-plus-circle"></i> BOS Listing</a>
                <a href="{{ route('create-bos') }}" class="btn btn-success  d-lg-block m-l-15">
                    <i class="fa fa-plus-circle"></i> Create New BOS</a>
                <a href="{{ route('bos-agenda-item-listing') }}" class="btn btn-primary  d-lg-block m-l-15">
                    BOS Agenda Item Listing</a>
                <a href="{{ route('create-bos-agenda-item') }}" class="btn btn-dark  d-lg-block m-l-15">
                    <i class="fa fa-plus-circle"></i> Insert Agenda Item</a>
                <a href="{{ route('bos-agenda-item-listing-fetch') }}" class="btn btn-primary  d-lg-block m-l-15">
                    BOS Minutes of Meeting</a>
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
                                <th>Sno</th>
                                <th>BOS No</th>
                                <th>Date of BOS</th>
                                <th>Project</th>
                                <th>Faculty</th>
                                <th>Department</th>
                                <th>Created By</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        @foreach($bos as $key => $row)
                            <tr>
                                <td>{{++$key}}</td>
                                <td>{{$row->bos_no}}</td>
                                <td>{{date('d M, Y',strtotime($row->date_of_bos))}}</td>
                                <td>{{$row->project_name}}</td>
                                <td>{{$row->faculty_name}}</td>
                                <td>{{$row->department}}</td>
                                <td>{{$row->emp_name}} - ({{$row->created_by}})</td>
                                <td>
                                    <a href="{{ url('/edit/saved/bos/'.$row->id) }}" class="btn btn-success d-lg-block m-l-15">Edit</a>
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
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');
        });
    </script>
@endsection
