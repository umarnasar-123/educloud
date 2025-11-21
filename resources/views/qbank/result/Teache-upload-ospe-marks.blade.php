@extends('layout.main')
@section('title','Upload Mark')

@section('main')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Upload Mark</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Dashboard</a></li>
                                        <li class="breadcrumb-item active">Upload Mark</li>
                </ol>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-body">
            <form class="form pt-3" method="POST" action="{{ route('q-bank-result-store') }}">
                @csrf
                <div class="table-responsive">
                    <table id="example23" class="display nowrap table table-hover table-striped table-bordered" cellspacing="0" width="100%">
                        <thead>
                            <tr>
                                <th>S.No</th>
                                <th>Student Ids</th>
                                <th>Student Names</th>
                                <th>Class Code Ids</th>
                                <th>Program</th>
                                <th>Module Name</th>
                                <th>Course Title</th>
                                <th>Offer No</th>
                                <th>Ospe Total Marks</th>
                                <th>Enter Opse Marks</th>
                                <th>I.E Total Marks</th>
                                <th>Enter I.E Marks</th>
                            </tr>
                        </thead>
                        <tbody>
                            <input type="hidden" name="program_id" value="{{ $programName->program_id ?? '' }}">
                            <input type="hidden" name="module_id" value="{{ $moduleName->id ?? '' }}">
                            <input type="hidden" name="course_id" value="{{ $courseTitle->course_id ?? '' }}">
                            <input type="hidden" name="offer_no" value="{{ $getStudentbyOfferNo[0]->offerno ?? '' }}">
                            <input type="hidden" name="class_code_id" value="{{ $getStudentbyOfferNo[0]->classcodeid ?? '' }}">
                            <input type="hidden" name="subject_ospe_marks_id" value="{{ $getOspeMarks->id ?? '' }}">
                            <input type="hidden" name="ospe_marks" value="{{ $getOspeMarks->ospe_marks ?? '' }}">
                            <input type="hidden" name="ie_marks" value="{{ $getOspeMarks->ie_marks ?? '' }}">
                            <input type="hidden" name="sub_subject_id" value="{{ $getOspeMarks->sub_subject_id ?? '' }}">


                            @forelse ($getStudentbyOfferNo as $key => $item)

                                @php
                                    $opseMarks = \Illuminate\Support\Facades\DB::table('qb_results')
                                                        ->where([
                                                            ['student_id', '=', $item->studentid],
                                                            ['course_id', '=', $courseTitle->course_id],
                                                            ['program_id', '=', $programName->program_id],
                                                            ['offer_no', '=', $item->offerno],
                                                            ['module_id', '=', $moduleName->id],
                                                            ['class_code_id', '=', $item->classcodeid]
                                                        ])
                                                        // ->select('opse_marks')
                                                        ->first();

                                @endphp
                                <tr>
                                    <td>{{ ++$key }}</td>
                                    <td>{{ $item->studentid ?? '' }}</td>
                                    <td>{{ $item->student_name ?? '' }}</td>
                                    <td>{{ $item->classcodeid ?? '' }}</td>
                                    <td>{{ $programName->program_short_name ?? '' }}</td>
                                    <td>{{ $moduleName->module_name ?? '' }}</td>
                                    <td>
                                        {{ $courseTitle->course_title  ?? '' }}
                                    </td>
                                    <td>{{ $item->offerno ?? '' }}</td>
                                    <td>{{ $getOspeMarks->ospe_marks ?? '' }}</td>
                                    <td>
                                        <!-- Hidden fields to include data -->
                                        <input type="hidden" name="student_ids[{{ $key }}]" value="{{ $item->studentid ?? '' }}">
                                        {{-- <input type="hidden" name="student_names[{{ $key }}][{{ $item->student_name }}]" value="{{ $item->student_name ?? '' }}"> --}}


                                        <!-- Input field for user input -->
                                        <input type="number" step="any" class="form-control mb-3 restrict-negative" name="entered_opse_marks[{{ $key }}]" placeholder="Enter Ospe Marks"  style="padding: 5px;" min="0" value="{{ $opseMarks->opse_marks ?? ''}}" max="{{ $getOspeMarks->ospe_marks }}" oninput="restrictNegative(this)" />
                                    </td>
                                    <td>{{ $getOspeMarks->ie_marks ?? '' }}</td>
                                    <td>
                                        <!-- Input field for user input -->
                                        <input type="number" step="any" class="form-control mb-3 restrict-negative" name="entered_ie_marks[{{ $key }}]" placeholder="Enter IE Marks"  style="padding: 5px;" min="0" value="{{ $opseMarks->ie_marks ?? '' }}" max="{{ $getOspeMarks->ie_marks ?? 0 }}" oninput="restrictNegative(this)" />
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9">Record not found!</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <button type="submit" class="btn btn-success mr-2 float-right">Submit</button>
            </form>


        </div>
    </div>

@endsection
@section('script')

    <script src="{{asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js')}}"></script>
    <script src="{{asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js')}}"></script>


            <!-- start - This is for export functionality only -->
        {{--    <script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>--}}
        {{--    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>--}}
        {{--    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>--}}
        {{--    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>--}}
        {{--    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>--}}
        {{--    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>--}}
        {{--    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>--}}
    <script>
        $(document).ready(function() {

            // $('#example23').DataTable({
            //     dom: 'Bfrtip',
            //     order: [[0, 'desc']],
            //     responsive: true,
            //     buttons: [
            //         'copy', 'csv', 'excel', 'pdf', 'print'
            //     ]
            // });
            // $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');
        });
        // $('#myTable').DataTable({
        //     responsive: true
        // });


        document.querySelectorAll('.restrict-negative').forEach(function(element) {
            element.addEventListener('input', function(event) {
                const maxValue = parseFloat(this.getAttribute('max'));
                if (parseFloat(this.value) > maxValue) {
                    this.value = '';
                    alert('Entered value cannot be more than ' + maxValue);
                }
            });

    // Optionally, handle keydown to restrict '-' and '+' keys as well
        element.addEventListener('keydown', function(event) {
            if (event.key === '-' || event.key === '+') {
                event.preventDefault(); // Prevent the default action of entering these characters
            }
        });
    });



        function restrictNegative(input) {
            if (input.value < 0) {
                // Set the value to an empty string or zero
                input.value = '';
                // Optionally, you can also display a message to the user
                alert("Negative numbers are not allowed.");
            }
        }
    </script>

@endsection
