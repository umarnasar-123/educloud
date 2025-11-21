@extends('layout.main')
@section('title', 'Paper Management')

<style>
    table thead {
        background: #00c282;
        color: #fff;
        font-weight: 600;
    }

    .card {
        border: 1px solid #00c282;
        font: message-box;
        box-shadow: 0 0 5px #00c282;
    }

    .facBadge {
        /* float: left !important; */
        color: #fff !important;
        background: #00b8ff !important;
        padding: 2px 20px 2px 4px !important;
        margin-top: 0px !important;
        position: relative !important;
    }

    .facBadge:after {
        content: '';
        width: 0;
        height: 0;
        top: 0;
        position: absolute;
        right: 0;
        border-right: 10px solid #fff;
        border-top: 11px solid transparent;
        border-bottom: 10px solid transparent;
    }
</style>

@section('main')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Subjective Paper List</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Subjective Paper List</li>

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
                            onclick="confirmPaperCreation('{{ url('/f-question/paper/create/subjective/f/' . base64_encode($offer_no)) }}')"
                            class="btn btn-info m-l-15">
                            <i class="fa fa-plus-circle"></i>&nbsp;&nbsp;Setup Paper
                        </a>
                    @endif

                    
                </ol>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-body">
            {{-- <ol style="text-justify: auto;font-weight: 600;color: #800000"> --}}
            {{-- <li>This page is used to define Courses, its Prerequisite, Course Outlines, Course Learning Outcomes and CLO to PLO Mapping.</li> --}}
            {{-- <li>Every Faculty has their own Courses mapped to Faculty Programs.</li> --}}
            {{-- </ol> --}}
            {{-- <h4 class="card-title">Courses List</h4> --}}
            <div class="table-responsive">
                <table id="example23" class="display nowrap table table-hover table-striped table-bordered" cellspacing="0"
                    width="100%">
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
                                $questionCount = DB::table('qb_paper_questions_fop_subjectives')
                                    ->where('qb_fest_paper_id', $item->id)
                                    ->count();
                                $totalMarks = DB::table('qb_paper_questions_fop_subjectives')
                                    ->where('qb_fest_paper_id', $item->id)
                                    ->sum('same_question_marks');
                            @endphp
                            <tr>
                                <td>{{ ++$key }}</td>
                                <td>{{ $item->programs_program_short_name }}</td>
                                <td><span class="facBadge">{{ $item->faculties_faculty_short_name }}</span></td>
                                <td><span class="badge badge-success">{{ $item->offer_no }}</span></td>
                                <td>{{ $item->courses_course_title }}</td>
                                <td>{{ $item->offer_type }}</td>
                                <td>
                                    {{-- {{ 'Hard: ' . $questionHard }}
                                    {{ 'Moderate: ' . $questionModerate }}
                                    {{ 'Easy: ' . $questionEasy }} --}}
                                    Total Marks: {{ (float) $totalMarks }}
                                    No Of Question: {{ $questionCount }}
                                </td>
                                <td>{{ isset($item->paper_time) ? $item->paper_time . ' minutes ' : '0 minutes' }}</td>
                                <td>{{ isset($item->paper_term) ? $item->paper_term  : 'N/A' }}</td>
                                <td>{{ \Carbon\Carbon::parse($item->created_at)->diffForHumans() }}</td>
                                <td>
                                    <a href="javascript:void(0)" class="btn btn-primary btn-sm " aria-disabled="">
                                        Paper Setup Successfully
                                    </a>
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
