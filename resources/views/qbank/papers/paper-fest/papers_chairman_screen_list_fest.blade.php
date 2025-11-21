@extends('layout.main')
@section('title', 'Paper Management')

@section('main')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Paper List</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Paper List</li>


                    {{-- {{ dd(count($getOffer_no_with_info) ) }} --}}
                </ol>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            {{--            <ol style="text-justify: auto;font-weight: 600;color: #800000"> --}}
            {{--                <li>This page is used to define Courses, its Prerequisite, Course Outlines, Course Learning Outcomes and CLO to PLO Mapping.</li> --}}
            {{--                <li>Every Faculty has their own Courses mapped to Faculty Programs.</li> --}}
            {{--            </ol> --}}
            {{--            <h4 class="card-title">Courses List</h4> --}}
            <div class="table-responsive">

                <table id="example23" class="display nowrap table table-hover table-striped table-bordered" cellspacing="0"
                    width="100%">
                    <thead>
                        <tr>
                            <th>S.No</th>
                            <th>Program</th>
                            <th>Faculty</th>
                            <th>Teacher</th>
                            <th>Offer No</th>
                            <th>Course Title</th>
                            <th>Offer Type</th>
                            <th>No.Questions</th>

                            <th>Paper Term</th>
                            <th>Paper Duration</th>
                            <th>Created On</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($getOffer_no_with_info as $key => $item)
                            @php
                                $questionHard = DB::table('qb_paper_questions_fest')
                                    ->where('qb_fest_paper_id', $item->id)
                                    ->where('difficulty_index', 'Hard')
                                    ->count();
                                $questionModerate = DB::table('qb_paper_questions_fest')
                                    ->where('qb_fest_paper_id', $item->id)
                                    ->where('difficulty_index', 'Moderate')
                                    ->count();
                                $questionEasy = DB::table('qb_paper_questions_fest')
                                    ->where('qb_fest_paper_id', $item->id)
                                    ->where('difficulty_index', 'Easy')
                                    ->count();

                            @endphp
                            <tr>

                                <td>{{ ++$key }}</td>
                                <td>{{ $item->programs_program_short_name }}</td>
                                <td>{{ $item->faculties_faculty_short_name }}</td>
                                <td>{{ $item->teacher_name }}</td>
                                <td>{{ $item->offer_no }}</td>
                                <td>{{ $item->courses_course_title }}</td>
                                <td>{{ $item->offer_type }}</td>
                                <td>
                                    {{ 'Hard: ' . $questionHard }}
                                    {{ 'Moderate: ' . $questionModerate }}
                                    {{ 'Easy: ' . $questionEasy }}
                                </td>
                                <td>{{ $item->paper_term ?? '' }}</td>
                                <td>{{ isset($item->paper_time) ? $item->paper_time . ' minutes ' : '0 minutes' }}</td>
                                <td>{{ \Carbon\Carbon::parse($item->created_at)->diffForHumans() }}</td>

                                <td>
                                    <a href="javascript:void(0)" class="btn btn-primary btn-sm "  aria-disabled="">Paper Setup Successfully</a>
                                </td>
                            </tr>
                        @endforeach


                    </tbody>
                </table>
            </div>
        </div>
    </div>

@endsection
@section('script')

    <script src="{{ asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script>


    <!-- start - This is for export functionality only -->
    {{--    <script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script> --}}
    {{--    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script> --}}
    {{--    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script> --}}
    {{--    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script> --}}
    {{--    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script> --}}
    {{--    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script> --}}
    {{--    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script> --}}
    <script>
        $(document).ready(function() {

            $('#example23').DataTable({
                dom: 'Bfrtip',
                order: [
                    [0, 'asc']
                ],
                responsive: true,
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
            // $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');
        });
        // $('#myTable').DataTable({
        //     responsive: true
        // });
    </script>


@endsection
