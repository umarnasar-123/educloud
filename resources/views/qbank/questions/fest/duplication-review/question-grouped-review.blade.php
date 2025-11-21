@extends('layout.main')
@section('title', 'Questions Review Duplicate')

@section('script')
    <style>
        .custom-card {
            transition: transform 0.3s, box-shadow 0.3s ease-in-out;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2), 0px 6px 12px rgba(0, 0, 0, 0.1);
            border: none;
            /* Optional: removes card borders */
        }

        .custom-card:hover {
            transform: translateY(-10px) scale(1.05);
            box-shadow: 0px 12px 24px rgba(0, 0, 0, 0.3), 0px 16px 32px rgba(0, 0, 0, 0.2);
        }

        .custom-card.new {
            border-left: 5px solid #f5f6f7;
            /* Optional: adds a left border for 'new' cards */
        }
    </style>
@section('main')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            {{-- <h4 class="text-themecolor">Questions List By this Offer No {{ $offerno }}
                {{ $data[0]->program_short_name ?? '' }}
                {{ $data[0]->faculty_short_name ?? '' }}

                {{ $data[0]->course_title ?? '' }} Teacher : ({{ $data[0]->emp_name ?? '' }})</h4> --}}
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Duplication Question List</li>
                    {{-- <a type="button" id="delete-selected" class="btn btn-danger m-l-15"><i
                            class="fa fa-plus-circle"></i>&nbsp;&nbsp;Delete Selected</a> --}}
                    {{-- <a type="button" id="delete-selected" class="btn btn-danger m-l-15"><i class="fa fa-plus-circle"></i>&nbsp;&nbsp;Archive Selected</a> --}}
                </ol>
            </div>
        </div>
    </div>

    <div class="alert alert-info" role="alert">
        <h3 class="font-weight-bold" style="color: red;">Important Notes:</h3>
        <ol style="color: red;">

            <li>This screen shows only the duplicated questions,<strong> but for questions with images, you need to manually
                    check them one by one.
                </strong>
            </li>
            <li> The list contains only questions with more than 90% similarity.</li>
            <li>If a duplicate group contains more than one question, it indicates that the questions are duplicates.</li>
            <li> If you want to remove duplication, you can change the status.</li>
            <li>If you want to hide duplicate questions from the question bank, archive all except one question from the
                group.</li>

            <li>
                If you encounter any issues, feel free to contact the <strong>System Department</strong>.
            </li>
        </ol>
    </div>

    @php
        $empget = Auth::user();
        $emp_code = auth()->user()->emp_id;

        // Get faculty secret - optimized query
        $facultySecret =
            DB::table('safaculty_eds')
                ->where('faculty_id', $empget->faculty_id)
                ->where('status', '1')
                ->value('faculty_id') ?? 100000;

        // Get DISTINCT faculty_ids that exist in questions table
        $faculty_ids = DB::table('qb_questions_fest')
            ->where('faculty_id', $facultySecret)
            ->where('status', '=', 'New')
            ->distinct()
            ->pluck('faculty_id')
            ->toArray();

        // Get DISTINCT program_ids that exist in questions table
        $program_ids = DB::table('qb_questions_fest')
            ->where('faculty_id', $facultySecret)
            ->whereNotNull('program_id')
            ->distinct()
            ->pluck('program_id')
            ->toArray();

        // Get DISTINCT course_ids that exist in questions table
        $course_ids = DB::table('qb_questions_fest')
            ->where('faculty_id', $facultySecret)
            ->whereNotNull('course_id')
            ->distinct()
            ->pluck('course_id')
            ->toArray();

        // Fetch related data only if IDs exist
        $faculties = DB::table('faculties')->whereIn('faculty_id', $faculty_ids)->get();
        $programs = DB::table('programs')->whereIn('program_id', $program_ids)->get();
        // dd($programs );

        $courses = DB::table('courses')->whereIn('course_id', $course_ids)->get();
    @endphp

    <div class="">

        <div class="card">
            <div class="card-body">
                <form action="{{ route('fest-questions-groupDuplicate-questions-faculties-all') }}" method="get">
                    @csrf
                    <div class="row">
                        <div class="col-md-2  mr-4">
                            <label>Term</label>
                            <select id="q-type" name="q_type" class="form-control select2">
                                <option value="">Select Term</option>
                                <option value="fin_mid_term" {{ request('q_type') == 'fin_mid_term' ? 'selected' : '' }}>
                                    Both Term</option>
                                <option value="final" {{ request('q_type') == 'final' ? 'selected' : '' }}>FINAL TERM
                                </option>
                                <option value="mid" {{ request('q_type') == 'mid' ? 'selected' : '' }}>MID TERM</option>
                                <option value="annual" {{ request('q_type') == 'annual' ? 'selected' : '' }}>Annual (BDS
                                    Program only)</option>
                            </select>


                        </div>
                        <div class="col-md-3  mr-4">
                            <label>Program</label>
                            <select id="program-filter" name="p" class="form-control select2">
                                <option value="">All Programs</option>
                                @foreach ($programs as $program)
                                    <option value="{{ base64_encode($program->program_id) }}"
                                        {{ request('p') == base64_encode($program->program_id) ? 'selected' : '' }}>
                                        {{ $program->program_short_name }}
                                    </option>
                                @endforeach
                            </select>

                        </div>
                        <div class="col-md-3 mr-4">
                            <label>Course</label>
                            <select id="course-filter" name="c" class="form-control select2">
                                <option value="">All Courses</option>
                                @foreach ($courses as $course)
                                    <option value="{{ base64_encode($course->course_id) }}"
                                        {{ request('c') == base64_encode($course->course_id) ? 'selected' : '' }}>
                                        {{ $course->course_title }}
                                    </option>
                                @endforeach
                            </select>

                        </div>
                        <div class="col-md-2">
                            <button type="submit" id="apply-filter" class="btn btn-primary mt-4">Apply Filter</button>
                            <button type="button" id="reset-filter" class="btn btn-secondary mt-4">Reset</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        @php
            $secret = DB::table('safaculty_eds')->where('faculty_id', $faculty_id)->where('status', '1')->first();

        @endphp
        <h2>Duplicated Questions</h2>
        @if (count($groupedQuestions) > 0)
            @foreach ($groupedQuestions as $index => $group)
                <div class="card">
                    <div class="card-body">
                        {{--            <ol style="text-justify: auto;font-weight: 600;color: #800000"> --}}
                        {{--                <li>This page is used to define Courses, its Prerequisite, Course Outlines, Course Learning Outcomes and CLO to PLO Mapping.</li> --}}
                        {{--                <li>Every Faculty has their own Courses mapped to Faculty Programs.</li> --}}
                        {{--            </ol> --}}
                        {{--            <h4 class="card-title">Courses List</h4> --}}
                        <div class="table-responsive">
                            Duplicate Groupe {{ $index + 1 }}
                        </div>
                        <table class="display  table table-hover table-bordered" cellspacing="0" width="100%">

                            <thead>
                                <tr>

                                    <th>#</th>

                                    <th>Question</th>
                                    <th>Course</th>
                                    <th>Program</th>
                                    <th>Faculty</th>
                                    <th>Teacher</th>
                                    <th>Term</th>
                                    <th>Campus</th>
                                    <th>Status</th>

                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($group as $question)
                                    <tr>




                                        <td>{{ $loop->iteration }} {{ $question->id ?? '' }} </td>

                                        <td>
                                            {!! \App\Helpers\NotificationHelper::customEcrypto($question->question, $secret->faculty_no) ?? '' !!}
                                            {{-- {{ $question->question }} --}}
                                        </td>


                                        <td>
                                            @php
                                                $program = DB::table('courses')
                                                    ->where('course_id', $question->course_id)
                                                    ->first();
                                            @endphp
                                            {{ isset($program) ? $program->course_title : 'N/A' }}
                                        </td>
                                        <td>
                                            @php
                                                $program = DB::table('programs')
                                                    ->where('program_id', $question->program_id)
                                                    ->first();
                                            @endphp
                                            {{ isset($program) ? $program->program_short_name : 'N/A' }}
                                        </td>
                                        <td>
                                            @php
                                                $faculty = DB::table('faculties')
                                                    ->where('faculty_id', $question->faculty_id)
                                                    ->first();
                                            @endphp
                                            {{ isset($faculty) ? $faculty->faculty_short_name : 'N/A' }}
                                        </td>
                                        <td>
                                            @php
                                                $faculty = DB::table('employees')
                                                    ->where('emp_id', $question->user_id)
                                                    ->first();
                                            @endphp
                                            {{ isset($faculty) ? $faculty->emp_name : 'N/A' }}
                                        </td>

                                        <input type="hidden" class="q-class" value="{{ $question->id }}" name="">
                                        <td> {{ $question->q_type_term ?? 'N/A' }} </td>
                                           <td>
                                            @php
                                                $project = DB::table('projects')
                                                    ->where('project_id', $question->project_id)
                                                    ->first();
                                            @endphp
                                            {{ isset($project) ? $project->project : 'N/A' }}
                                        </td>
                                        <td>
                                            {{-- @if ($question->status == 'Approved')
                                                <span
                                                    class=" btn-success ">{{ strtoupper($question->status) ?? '' }}</span>
                                            @elseif ($question->status == 'New') --}}
                                            @if ($question->status == 'New' || $question->status == 'Approved')
                                                <select id="statusDropdown" class="custom-select">
                                                    <option disabled selected>New</option>

                                                    <option class="btn-success" value="Approved"
                                                        {{ $question->status == 'Approved' ? 'selected' : '' }}>Approved
                                                    </option>
                                                    <option value="Duplicated"
                                                        {{ $question->status == 'Duplicated' ? 'selected' : '' }}>Duplicated
                                                    </option>
                                                    <option value="Archived"
                                                        {{ $question->status == 'Archived' ? 'selected' : '' }}>Archived
                                                    </option>
                                                </select>
                                            {{-- @elseif ($question->status == 'Reverted')
                                                <select id="statusDropdown" class="custom-select">
                                                    <option disabled selected> Reverted</option>

                                                    <option value="Approved"
                                                        {{ $question->status == 'Approved' ? 'selected' : '' }}>Approved
                                                    </option>
                                                    <option value="Archived"
                                                        {{ $question->status == 'Archived' ? 'selected' : '' }}>Archived
                                                    </option>
                                                </select>--}}
                                            @endif 
                                        </td>

                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
            @endforeach
        @else
            <p>No Duplicated questions available.</p>
        @endif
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






    <script>
        $(document).ready(function() {

            $('#example23').DataTable({

                dom: 'Bfrtip',
                order: [
                    [0, 'asc']
                ],
                responsive: false,
                paging: false,
                scrollX: true,
                buttons: [

                ]
            });
            $('#top-scroll').on('scroll', function() {
                $('#example_wrapper .dataTables_scrollBody').scrollLeft($(this).scrollLeft());
            });

            // multiple delete option

            $('#select-all').on('click', function() {
                $('.delete-checkbox').prop('checked', this.checked);
            });
            // multiple selected delete
            $('#delete-selected').on('click', function() {
                var selectedIds = [];
                $('.delete-checkbox:checked').each(function() {
                    selectedIds.push($(this).val());
                });
                if (selectedIds.length > 0) {
                    Swal.fire({
                        title: 'Are you sure?',
                        text: "You won't be able to revert this!",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Yes, archive it!'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            $.ajax({
                                url: '{{ route('f-questions-multiple-delete-fest') }}',
                                method: 'POST',
                                data: {
                                    ids: selectedIds,
                                    _token: '{{ csrf_token() }}'
                                },
                                success: function(response) {
                                    Swal.fire(
                                        'Archived!',
                                        'SSelected questions have been archived.',
                                        'success'
                                    ).then(() => {
                                        location
                                            .reload(); // Reload the page to reflect the changes
                                    });
                                },
                                error: function(xhr, status, error) {
                                    Swal.fire(
                                        'Error!',
                                        'An error occurred while deleting the questions.',
                                        'error'
                                    );
                                }
                            });
                        }
                    });
                } else {
                    Swal.fire(
                        'No Selection',
                        'Please select at least one question to delete.',
                        'warning'
                    );
                }
            });


            // status change  question
            $(document).on('change', '#statusDropdown', function() {
                var selectedStatus = $(this).val(); // Get selected status
                var questionId = $(this).closest('tr').find('.q-class')
                    .val(); // Assuming you add checkbox for ID
                console.log(questionId);

                // SweetAlert confirmation before AJAX
                Swal.fire({
                    title: 'Are you sure?',
                    text: "You want to change the status to " + selectedStatus + "?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, change it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // If confirmed, make an AJAX request
                        $.ajax({
                            url: '{{ route('qb-question_update_duplicate_status_Hod_by_status') }}', // Replace with your route for updating status
                            method: 'POST',
                            data: {
                                id: questionId,
                                status: selectedStatus,
                                _token: '{{ csrf_token() }}'
                            },
                            success: function(response) {
                                Swal.fire(
                                    'Updated!',
                                    'Question status has been updated to ' +
                                    selectedStatus + '.',
                                    'success'
                                ).then(() => {
                                    setTimeout(() => {
                                        location
                                            .reload(); // Reload the page to reflect the changes
                                    }, 25000);
                                });
                            },
                            error: function(xhr, status, error) {
                                Swal.fire(
                                    'Error!',
                                    'An error occurred while updating the status.',
                                    'error'
                                );
                            }
                        });
                    }
                });
            });


        });
        // $('#myTable').DataTable({
        //     responsive: true
        // });
    </script>

    {{-- delete ajax --}}
    <script>
        document.getElementById('reset-filter').addEventListener('click', function() {
            // Form ke andar sabhi select fields ko default value pe le aao
            document.getElementById('q-type').value = '';
            document.getElementById('program-filter').value = '';
            document.getElementById('course-filter').value = '';

            // Agar aap Select2 use kar rahe hain to yeh bhi call karein
            $('#q-type').trigger('change');
            $('#program-filter').trigger('change');
            $('#course-filter').trigger('change');
        });
    </script>


@endsection
