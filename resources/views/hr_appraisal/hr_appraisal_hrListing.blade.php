@extends('layout.main')
@section('title', 'Hr Appraisal Listing')
<?php
// dd($list);
?>
@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">HR Appraisal Listing</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                    <li class="breadcrumb-item active">HR Appraisal Listing</li>
                </ol>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">

            <div class="card">

                <div class="card-body">
                    <h4 class="card-title">HR Appraisal</h4>
                    <h6 class="card-subtitle"></h6>
                    <div class="table-responsive m-t-40">
                        <table id="hrAppraisalListing" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>S.No</th>
                                    <th>Emp ID</th>
                                    <th>Name</th>
                                    <th>Faculty</th>
                                    <th>Category</th>
                                    <th>Level 1 Score</th>
                                    <th>Level 1 Reporting Authority</th>
                                    <th>Level 2 Score</th>
                                    <th>Level 2 Reporting Authority</th>
                                    <th>Auto Applied Increment</th>

                                </tr>
                            </thead>
                            <tbody>
                                @foreach($list as $key => $val)
                                    <tr>
                                        <td>{{++$key}}</td>
                                        <td>
                                            @if($val->emp_category == 'Teaching')
                                                <a href="{{ route('appraisal-teaching-print', $val->id) }}" target="_blank"
                                                    class="btn btn-lg btn-secondary ">{{$val->emp_id}}</a>
                                            @else
                                                <a href="{{ route('appraisal-print', $val->id) }}" target="_blank"
                                                    class="btn btn-lg btn-secondary ">{{$val->emp_id}}</a>
                                            @endif
                                        </td>
                                        <td>{{$val->emp_name}}</td>
                                        <td>{{ $val->faculty_short_name }}</td>
                                        <td>{{ $val->emp_category }}</td>
                                        <td>
                                            <div
                                                class="d-flex flex-column justify-content-center align-items-center text-center">
                                                {{ $val->level_1_normalized_scores }}
                                            </div>
                                        </td>

                                        <td>
                                            <a href="{{ route('hr-appraisal-level1-evaluation-print', $val->id) }}"
                                                target="_blank"
                                                class="btn btn-lg btn-secondary d-flex flex-column justify-content-center align-items-center text-center ">{{ $val->level_1_reporting_authority ? $val->level_1_reporting_authority : 'N/A'}}<br>
                                                {{ $val->level_1_reporting_authority_id ? $val->level_1_reporting_authority_id : 'N/A' }}</a>
                                        </td>
                                        <td>
                                            {{ $val->level_2_normalized_scores ? $val->level_2_normalized_scores : 'N/A' }}
                                        </td>
                                        <td>
                                            @if($val->level_2_reporting_authority_id == null || $val->level_2_reporting_authority_id == '')
                                                {{ $val->level_2_reporting_authority ? $val->level_2_reporting_authority : 'N/A' }}<br>
                                            @else
                                                <a href="{{ route('hr-appraisal-level2-evaluation-print', $val->id) }}"
                                                    target="_blank"
                                                    class="btn btn-lg btn-secondary d-flex flex-column justify-content-center align-items-center text-center ">{{ $val->level_2_reporting_authority ? $val->level_2_reporting_authority : 'N/A'}}<br>
                                                    {{ $val->level_2_reporting_authority_id ? $val->level_2_reporting_authority_id : 'N/A' }}</a>
                                            @endif
                                        </td>
                                        <td></td>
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

            $('#hrAppraisalListing').DataTable({
                dom: 'Blfrtip',
                responsive: true,
                paging: true,
                lengthChange: true, // ✅ enable the "Show entries" dropdown
                pageLength: 10,      // ✅ default number of entries per page
                lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]], // ✅ options in dropdown
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');
        });
    </script>
@endsection