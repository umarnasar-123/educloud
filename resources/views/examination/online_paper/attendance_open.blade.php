<?php
$userinfo = Session::get('userinfo');
//dd($userinfo->faculty_id);

use Carbon\Carbon;
?>
@extends('layout.main')
@section('title', 'Open Attendance')


<style>
    .nav-link.active {
        background-color: #343a40 !important;
        color: white !important;
        box-shadow: 0 0 0 1px #0076df inset;
        border: 1px solid #343a40;
    }

    .nav-link:hover {
        color: #fff;
        background-color: #343a40;
        border: 1px solid #343a40;
        transition: 2s;
        box-shadow: 0 5px 10px rgb(0 194 146);
    }

    .nav-link {
        background-color: inherit;
        float: left;
        border: none;
        outline: none;
        cursor: pointer;
        padding: 3px 13px;
        transition: 0.3s;
        font-size: 16px;
        font-weight: 500;
        color: #000;
    }
</style>

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">@yield('title')</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item">@yield('title')</li>
                </ol>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            @if (session()->has('success'))
                <div class="alert alert-success">
                    {{ session()->get('success') }}
                </div>
            @endif

            @if (session()->has('errors'))
                <div class="alert alert-danger" style="font-size: 21px;font-weight: 600;">
                    {{ session()->get('errors') }}
                </div>
            @endif
        </div>
    </div>

    <div class="row">

        <div class="col-12">

            <div class="card">
                <div class="card-body" style="background: white;">

                    <ul class="nav nav-pills m-t-30 m-b-30">
                        <li class=" nav-item pr-2">
                            <a href="#navpills-1" class="nav-link active" data-toggle="tab"
                                aria-expanded="false">Project</a>
                        </li>
                        <li class="nav-item pr-2"> <a href="#navpills-2" class="nav-link" data-toggle="tab"
                                aria-expanded="false">Faculty</a>
                        </li>
                        <li class="nav-item pr-2"> <a href="#navpills-3" class="nav-link" data-toggle="tab"
                                aria-expanded="true">Offer Type</a>
                        </li>
                        <li class="nav-item pr-2"> <a href="#navpills-4" class="nav-link" data-toggle="tab"
                                aria-expanded="true">Individual</a>
                        </li>
                    </ul>
                    <div class="tab-content br-n pn">
                        <div id="navpills-1" class="tab-pane active">
                            <div class="row">
                                <a href="{{ route('attendance-open-project') }}" class="btn btn-clr mb-2">Allow Project</a>

                                <div class="table-responsive">
                                    <table class="table color-bordered-table success-bordered-table">
                                        <thead>
                                            <tr>
                                                <th><input type="checkbox" id="checkAll"></th>
                                                <th>Sno</th>
                                                <th>Project Name</th>
                                                <th>No of Back Days</th>
                                                <th>Entry By</th>
                                                <th>Created At</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($project as $key => $p)
                                                <tr>
                                                    <td><input type="checkbox" name="input[{{ $key }}][project_id]"
                                                            value="{{ $p->project_id }}" class="checkItem"></td>
                                                    <td>{{ ++$key }}</td>
                                                    <td>{{ $p->project }}</td>
                                                    <td>{{ $p->no_of_days }}</td>
                                                    <td><span class="badge badge-success">{{ $p->entry_by }}</span></td>
                                                    <td>{{ date('d M, Y', strtotime($p->created_at)) }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div id="navpills-2" class="tab-pane">
                            <div class="row">
                                <a href="{{ route('attendance-open-faculty') }}" class="btn btn-clr mb-2">Allow Faculty</a>

                                <div class="table-responsive">
                                    <table class="table color-bordered-table success-bordered-table">
                                        <thead>
                                            <tr>
                                                <th>Sno</th>
                                                <th>Faculty Name</th>
                                                <th>No of Back Days</th>
                                                <th>Entry By</th>
                                                <th>Created At</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($faculty as $key => $f)
                                                <tr>
                                                    <td>{{ ++$key }}</td>
                                                    <td>{{ $f->faculty }}</td>
                                                    <td>{{ $f->no_of_days }}</td>
                                                    <td><span class="badge badge-success">{{ $f->entry_by }}</span></td>
                                                    <td>{{ date('d M, Y', strtotime($f->created_at)) }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div id="navpills-3" class="tab-pane">
                            <div class="row">
                                <a href="{{ route('attendance-open-offer-type') }}" class="btn btn-clr mb-2">Allow Offer
                                    Type</a>

                                <div class="table-responsive">
                                    <table class="table color-bordered-table success-bordered-table">
                                        <thead>
                                            <tr>
                                                <th>Sno</th>
                                                <th>Offer Type</th>
                                                <th>Faculty Name</th>
                                                <th>No of Back Days</th>
                                                <th>Entry By</th>
                                                <th>Created At</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($offerType as $key => $o)
                                                <tr>
                                                    <td>{{ ++$key }}</td>
                                                    <td>{{ $o->offer_type }}</td>
                                                    <td>{{ $o->faculty }}</td>
                                                    <td>{{ $o->no_of_days }}</td>
                                                    <td><span class="badge badge-success">{{ $o->entry_by }}</span></td>
                                                    <td>{{ date('d M, Y', strtotime($o->created_at)) }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div id="navpills-4" class="tab-pane">
                            <div class="row">
                                <a href="{{ route('attendance-open-individual') }}" class="btn btn-clr mb-2">Allow
                                    Individual</a>

                                <div class="table-responsive">
                                    <table class="table color-bordered-table success-bordered-table">
                                        <thead>
                                            <tr>
                                                <th>Sno</th>
                                                <th>Employee Name</th>
                                                <th>No of Back Days</th>
                                                <th>Entry By</th>
                                                <th>Created At</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($individual as $key => $i)
                                                <tr>
                                                    <td>{{ ++$key }}</td>
                                                    <td>{{ $i->emp_name }}</td>
                                                    <td>{{ $i->no_of_days }}</td>
                                                    <td><span class="badge badge-success">{{ $i->entry_by }}</span></td>
                                                    <td>{{ date('d M, Y', strtotime($i->created_at)) }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

@endsection
@section('script')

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
        $('#loader').hide();
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $(document).ready(function() {
            $('#example23').DataTable({
                responsive: true,
                dom: 'Bfrtip',
                order: [10, 'asc'],
                paging: false,
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass(
                'btn btn-primary mr-1');
        });

        $('#checkAll').click(function() {
            $('.checkItem').prop('checked', this.checked);
        });

        $('.checkItem').click(function() {
            if (!$(this).prop('checked')) {
                $('#checkAll').prop('checked', false);
            }

            if ($('.checkItem:checked').length === $('.checkItem').length) {
                $('#checkAll').prop('checked', true);
            }
        });
    </script>
@endsection
