@extends('layout.main')
@section('title', 'Paper Management')

<style>
    .bestSellerRgt {
        float: left !important;
        color: #fff !important;
        background: #f5821e !important;
        padding: 0px 20px 0px 4px !important;
        margin-top: 0px !important;
        position: relative !important;
    }

    .bestSellerRgt:after {
        content: '';
        width: 0;
        height: 0;
        top: 0;
        position: absolute;
        right: 0;
        border-right: 13px solid #fff;
        border-top: 13px solid transparent;
        border-bottom: 13px solid transparent;
    }

    .card {
        border: 1px solid #00c282;
        font: message-box;
        box-shadow: 0 0 5px #00c282;
    }

    table td {
        color: #000;
    }
</style>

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

                    @if (count($getOffer_no_with_info) > 1)
                        <!-- Disabled button with SweetAlert alert -->
                        <a href="javascript:void(0)" disabled
                            onclick="showAlert('Paper has already been created. You cannot generate it again.')"
                            class="btn btn-dark m-l-15"
                            title="Button has been disabled because the paper has already been created">
                            <i class="fa fa-plus-circle"></i>&nbsp;&nbsp;Setup Paper
                        </a>
                    @elseif (empty($topics))
                        <a href="javascript:void(0)" disabled
                            onclick="showAlert('There are no topics selected in your question bank; therefore, you cannot setup the paper. Please add topics to the questions first.')"
                            class="btn btn-dark m-l-15"
                            title="Button has been disabled because the paper has already been created">
                            <i class="fa fa-plus-circle"></i>&nbsp;&nbsp;Setup Paper
                        </a>
                    @else
                        <!-- Active button with SweetAlert confirmation -->
                        <a href="javascript:void(0)"
                            onclick="confirmPaperCreation('{{ url('/f-question/paper/create/fop/' . base64_encode($offer_no)) }}')"
                            class="btn btn-info m-l-15">
                            <i class="fa fa-plus-circle"></i>&nbsp;&nbsp;Setup Paper
                        </a>
                    @endif
                    {{-- {{ dd(count($getOffer_no_with_info) ) }} --}}
                </ol>
            </div>
        </div>
    </div>

    <div class="alert alert-info" role="alert">
        <h3 class="font-weight-bold" style="color: red;">Important Notes:</h3>
        <ol style="color: red;">
            <li>
                Before setting up the paper, please go to the <strong>View Questions</strong>
                section to review your <strong>meta data</strong>, ensuring the paper is
                configured correctly.
            </li>
            <li>
                If no questions are available in <strong>Hard</strong>, <strong>Moderate</strong>,
                or <strong>Easy</strong> columns, ensure to keep as <strong>zero</strong>
                in those columns.
            </li>
            <li>
                For <strong>Mid Term</strong> or <strong>Final Term</strong> questions,
                please select at least one. If questions are needed from both,
                kindly select both options.
            </li>
            <li>
                If you encounter an issue where the <strong>Number of Questions</strong>
                column is empty after saving, please contact the <strong>System Department</strong>.
            </li>


        </ol>
    </div>
    <div class="card">
        <div class="card-body">
            {{--            <ol style="text-justify: auto;font-weight: 600;color: #800000"> --}}
            {{--                <li>This page is used to define Courses, its Prerequisite, Course Outlines, Course Learning Outcomes and CLO to PLO Mapping.</li> --}}
            {{--                <li>Every Faculty has their own Courses mapped to Faculty Programs.</li> --}}
            {{--            </ol> --}}
            {{--            <h4 class="card-title">Courses List</h4> --}}
            <div class="table-responsive">
                <table id="example23"
                    class="bg-success text-white display nowrap table table-hover table-striped table-bordered"
                    cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th>S.No</th>
                            <th>Program</th>
                            <th>Faculty</th>
                            <th>Offer No</th>
                            <th>Course Title</th>
                            <th>Offer Type</th>
                            <th>No.Questions</th>
                            <th>Paper Duration</th>
                            <th>Paper Term</th>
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
                                <td><span class="bestSellerRgt">{{ $item->offer_no }}</span></td>
                                <td>{{ $item->courses_course_title }}</td>
                                <td>{{ $item->offer_type }}</td>
                                <td>
                                    {{-- {{ 'Hard: ' . $questionHard }}
                                    {{ 'Moderate: ' . $questionModerate }}
                                    {{ 'Easy: ' . $questionEasy }} --}}
                                    No Of Question:
                                    {{ (float) $questionEasy + (float) $questionModerate + (float) $questionHard }}
                                    Each Marks: {{ $item->per_question_marks }}
                                </td>
                                <td><span
                                        class="badge badge-success">{{ isset($item->paper_time) ? $item->paper_time . ' minutes ' : '0 minutes' }}</span>
                                </td>
                                 <td>{{ isset($item->paper_term) ? $item->paper_term  : 'N/A' }}</td>

                                <td>{{ \Carbon\Carbon::parse($item->created_at)->diffForHumans() }}</td>

                                <td>
                                    <a href="javascript:void(0)" class="btn btn-primary btn-sm " aria-disabled="">Paper
                                        Setup Successfully</a>
                                </td>
                            </tr>
                        @endforeach

                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="row d-flex justify-content-center align-items-center" style="min-height: 20vh;">
                <div class="col-md-12 text-center">
                    <h2 class="mb-4">How to Paper Setup</h2>
                    <div style="border: 5px solid #007BFF; border-radius: 10px; padding: 10px; display: inline-block;">
                        <video width="1400" controls autoplay muted>
                            <source src="{{ asset('public/assets/demo-video/paper_setup_demo.mp4') }}" type="video/mp4">
                        </video>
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

    <script>
        // Show alert for disabled button
        function showAlert(message) {
            Swal.fire({
                icon: 'warning',
                title: 'Alert',
                text: message,
                confirmButtonText: 'OK'
            });
        }

        // Confirmation alert for paper creation
        function confirmPaperCreation(url) {
            Swal.fire({
                title: 'Are you sure?',
                text: 'You can only create this paper once. Please proceed carefully.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, create it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Redirect to the create paper URL
                    window.location.href = url;
                }
            });
        }
    </script>

@endsection
