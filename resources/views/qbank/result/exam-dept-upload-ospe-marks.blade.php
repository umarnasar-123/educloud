@extends('layout.main')
@section('title', $flagForViewUpload == 'view' ? 'View Mark' : 'Upload Mark')

@section('main')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">{{ $flagForViewUpload == 'view' ? 'View' : 'Upload' }} Mark</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Dashboard</a></li>
                                        <li class="breadcrumb-item active">{{ $flagForViewUpload == 'view' ? 'View' : 'Upload' }} Mark</li>
                </ol>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-body">
            @if (($flagForViewUpload == 'view'))

            <button type="submit"  class="btn btn-info mb-2 ml-2 float-right list-approval-btn " data-toggle="modal" data-target=".approved-remarks-modal">Approved</button>

        <!-- Button trigger modal -->

            <button type="submit" class="btn btn-danger mb-2 float-right list-recject-btn" data-toggle="modal" data-target=".rejected-remarks-modal">Rejected</button>
            @else
            <form class="form pt-3" method="POST" action="{{ route('q-bank-exam-dep-result-store') }}">
                @csrf


                @endif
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

                                <th>Theory Total Marks</th>
                                <th> {{ $flagForViewUpload == 'view' ? '' : 'Enter' }} Theory Marks</th>
                                @if ($flagForViewUpload == 'view')
                                <th>Ospe Total Marks</th>
                                <th> Opse Marks</th>
                                <th>I.E Total Marks</th>
                                <th> I.E Marks</th>
                                <th>Total Marks</th>
                                <th> Status</th>
                                @endif

                            </tr>
                        </thead>
                        <tbody>
                            <input type="hidden" id="program_id" name="program_id" value="{{ $programName->program_id ?? '' }}">
                            <input type="hidden" id="module_id" name="module_id" value="{{ $moduleName->id ?? '' }}">
                            <input type="hidden" id="course_id" name="course_id" value="{{ $courseTitle->course_id ?? '' }}">
                            <input type="hidden" id="offer_no" name="offer_no" value="{{ $getStudentbyOfferNo[0]->offerno ?? '' }}">
                            <input type="hidden" id="class_code_id" name="class_code_id" value="{{ $getStudentbyOfferNo[0]->classcodeid ?? '' }}">
                            <input type="hidden"  name="subject_theory_ie_marks_id" value="{{ $getTheoryAndIeMarks->id ?? '' }}">
                            <input type="hidden" name="theory_marks" value="{{ $getTheoryAndIeMarks->theory_marks ?? '' }}">
                            <input type="hidden" id="module_year" name="module_year" value="{{ $module_year ?? '' }}">
                            <input type="hidden" id="sub_subject_id" name="sub_subject_id" value="{{ $getTheoryAndIeMarks->sub_subject_id ?? '' }}">

                            @forelse ($getStudentbyOfferNo as $key => $item)

                                @php
                                    $opseMarks = \Illuminate\Support\Facades\DB::table('qb_results')
                                                        ->where([
                                                            ['student_id', '=', $item->studentid],
                                                            ['course_id', '=', $courseTitle->course_id],
                                                            ['program_id', '=', $programName->program_id],
                                                            ['offer_no', '=', $item->offerno],
                                                            ['module_id', '=', $moduleName->id],
                                                            ['class_code_id', '=', $item->classcodeid],
                                                            ['sub_subject_id', '=', isset($getTheoryAndIeMarks->sub_subject_id) ? $getTheoryAndIeMarks->sub_subject_id : null]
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
                                    <td>{{ $getTheoryAndIeMarks->theory_marks ?? '' }}</td>
                                        <input type="hidden" name="student_ids[{{ $key }}]" value="{{ $item->studentid ?? '' }}">

                                    @if (($flagForViewUpload == 'view'))
                                    <td>{{ $opseMarks->theory_marks  ?? '' }} </td>
                                    <td>{{ $getTheoryAndIeMarks->ospe_marks ?? '' }}</td>
                                    <td>{{ $opseMarks->opse_marks ?? '' }}</td>
                                    <td>{{ $getTheoryAndIeMarks->ie_marks ?? '' }}</td>
                                    <td>{{ $opseMarks->ie_marks ?? '' }}</td>
                                    <td>{{ $opseMarks->total_marks ?? '' }}</td>
                                    <td>{{ $opseMarks->status ?? '' }}</td>

                                    @else
                                        <td>
                                            <input type="number" step="any" class="form-control mb-3 restrict-negative" name="entered_theory_marks[{{ $key }}]" placeholder="Enter Theory Marks"  style="padding: 5px;" min="0" value="{{ $opseMarks->theory_marks ?? '' }}" maxlength="3" max="{{ $getTheoryAndIeMarks->theory_marks ?? 0 }}" oninput="restrictNegative(this)" />
                                        </td>
                                    @endif
                            <input type="hidden" class="result-id" name="resultId[]" value="{{ $opseMarks->id ?? '' }}">
                            <input type="hidden" class="student-id" name="studentid[]" value="{{ $item->studentid ?? '' }}">



                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9">Record not found!</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if (($flagForViewUpload == 'view'))

                @else
                <button type="submit" class="btn btn-success mr-2 float-right">Submit</button>

                @endif
            </form>


        </div>
    </div>


  <!--Approved  Modal -->


  <div class="modal fade approved-remarks-modal" id="exampleModalCenter" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
    <div class="modal-content">
        <form>
            @csrf
        <div class="modal-header">
        <h5 class="modal-title" id="exampleModalCenterTitle">Approval Remarks</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
        </div>
        <div class="modal-body">
            <textarea class="form-control" name="approvalRemarks" id="approvalRemarks" cols="30" rows="5" placeholder="Please Enter Your Remarks" required></textarea>
        </div>
        <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary" id="approvalRemarksModalBtn">Save changes</button>
        </div>
        </form>
    </div>
    </div>
</div>

   <!--Rejected  Modal -->

            <div class="modal fade rejected-remarks-modal" id="exampleModalCenter" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                <div class="modal-content">
                    <form>
                        @csrf
                    <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalCenterTitle">Rejection Remarks</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    </div>
                    <div class="modal-body">
                        <textarea class="form-control" name="rejectedRemarks" id="rejectedRemarks" cols="30" rows="5" placeholder="Please Enter Your Remarks" required></textarea>
                    </div>
                    <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary" id="rejectedRemarksModalBtn">Save changes</button>
                    </div>
                    </form>
                </div>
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
            var CSRF_TOKEN = $('meta[name="csrf-token"]').attr('content');
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            // rejected ajax
            $('#rejectedRemarksModalBtn').on('click', function(event) {
                event.preventDefault();

                var rejectedRemarks = $('#rejectedRemarks').val().trim();
                 var program_id  = $('#program_id').val();
                 var module_id  = $('#module_id').val();
                 var course_id  = $('#course_id').val();
                 var offer_no  = $('#offer_no').val();
                 var class_code_id  = $('#class_code_id').val();
                 var module_year  = $('#module_year').val();
                 var sub_subject_id = $('#sub_subject_id').val();

                var resultIds = [];
                var studentid = [];
                $('.result-id').each(function() {
                    resultIds.push($(this).val());
                });
                $('.student-id').each(function() {
                    studentid.push($(this).val());
                });
                if (rejectedRemarks === '') {
                    alert('Please enter your remarks.');
                } else {


                    // Perform desired actions here, e.g., form submission, AJAX request, etc.
                    // Example:
                    $.ajax({
                        url: '{{route('q-bank-rejection-result-qbank-marks')}}',
                        type: 'POST',
                        data: {
                            rejectedRemarks: rejectedRemarks,
                            resultIds : resultIds,
                            studentids : studentid,
                            program_id : program_id, 
                            module_id : module_id, 
                            course_id : course_id, 
                            offer_no : offer_no, 
                            class_code_id : class_code_id, 
                            module_year : module_year, 
                            sub_subject_id: sub_subject_id 
                        },
                        beforeSend: function() {
                            // Disable the buttons before sending the request
                            $('#rejectedRemarksModalBtn').prop('disabled', true);
                            $('.list-recject-btn').prop('disabled', true);

                        },
                        success: function(response) {
                            // Handle success response
                            console.log('Success:', response);
                            // Optionally close the modal
                            $('.rejected-remarks-modal').modal('hide');

                        },
                        error: function(xhr, status, error) {
                            // Handle error response
                            console.error('Error:', error);
                        },
                        complete: function() {
                            // Enable the buttons after the request is complete
                            $('#rejectedRemarksModalBtn').prop('disabled', false);
                            $('.list-recject-btn').prop('disabled', false);


                        }
                    });

                    // Close the modal programmatically

                }
            });

              // approval ajax
            $('#approvalRemarksModalBtn').on('click', function(event) {
                event.preventDefault();

                var approvalRemarks = $('#approvalRemarks').val().trim();
                var program_id  = $('#program_id').val();
                 var module_id  = $('#module_id').val();
                 var course_id  = $('#course_id').val();
                 var offer_no  = $('#offer_no').val();
                 var class_code_id  = $('#class_code_id').val();
                 var module_year  = $('#module_year').val();
                 var sub_subject_id = $('#sub_subject_id').val();
                var resultIds = [];
                var studentid = [];

                $('.result-id').each(function() {
                    resultIds.push($(this).val());
                });
                $('.student-id').each(function() {
                    studentid.push($(this).val());
                });
                console.log(resultIds);
                if (approvalRemarks === '') {
                    alert('Please enter your remarks.');
                } else {


                    // Perform desired actions here, e.g., form submission, AJAX request, etc.
                    // Example:
                    $.ajax({
                        url: '{{route('q-bank-approval-result-qbank-marks')}}',
                        type: 'POST',
                        data: {
                            approvalRemarks: approvalRemarks,
                            resultIds: resultIds,
                            studentids : studentid,
                            program_id : program_id, 
                            module_id : module_id, 
                            course_id : course_id, 
                            offer_no : offer_no, 
                            class_code_id : class_code_id, 
                            module_year : module_year, 
                            sub_subject_id: sub_subject_id
                        },
                        beforeSend: function() {
                            // Disable the buttons before sending the request
                            $('#approvalRemarksModalBtn').prop('disabled', true);
                            $('.list-approval-btn').prop('disabled', true);

                        },
                        success: function(response) {
                            // Handle success response
                            console.log('Success:', response);
                            // Optionally close the modal
                            $('.approved-remarks-modal').modal('hide');

                        },
                        error: function(xhr, status, error) {
                            // Handle error response
                            console.error('Error:', error);
                        },
                        complete: function() {
                            // Enable the buttons after the request is complete
                            $('#approvalRemarksModalBtn').prop('disabled', false);
                            $('.list-approval-btn').prop('disabled', false);


                        }
                    });

                    // Close the modal programmatically

                }
            });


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
