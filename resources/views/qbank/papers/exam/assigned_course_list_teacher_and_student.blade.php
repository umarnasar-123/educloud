@extends('layout.main')
@section('title', 'Assigned Course List')

@section('main')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Assigned Course  List</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Assigned Course  List</li>




                </ol>
            </div>
        </div>
    </div>
    {{-- <div class="alert alert-info" role="alert">
        <h3 class="font-weight-bold" style="color: red;">Important Notes:</h3>
        <ol  style="color: red;">
            <li>
                Before setting up the paper, please go to the <strong>View Questions</strong>
                section to review your <strong>meta data</strong>, ensuring the paper is
                configured correctly.
            </li>
            <li>
                Before providing the questions, ensure that the metadata for both Mid Term and Final Term is displayed for review. This will help in confirming the term-specific details before proceeding with the questions.
            </li>
            <li>
                If no questions are available in <strong>Hard</strong>, <strong>Moderate</strong>,
                or <strong>Easy</strong> columns, ensure to keep  as <strong>zero</strong>
                in those columns.
            </li>

            <li>
                Please make sure to select one option from the available radio buttons under<strong> 'Select Paper Term Type:'</strong> before proceeding.
            </li>
            <li>
                If you want to include questions from the <strong>Mid Term</strong>  in the <strong>Final Term</strong> paper, you can add a row to include Mid Term questions. Similarly, if you want to use questions from only one term (either <strong>Mid Term or Final Term </strong>), you can select that term for any row, whether it's a single row or multiple rows, based on your preference.
            </li>
            <li>
                If you encounter an issue where the <strong>Number of Questions</strong>
                column is empty after saving, please contact the <strong>System Department</strong>.
            </li>


        </ol>
    </div> --}}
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
                            <th>STUDENT ID </th>
                            <th>TEACHER</th>
                            <th>OFFER NO</th>
                            <th>FACULTY</th>
                            <th>PROGRAM</th>
                            <th>COURSE TITLE</th>
                            <th>Offer Type</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if (count($getAssigned_course_list) > 0  )
                        @foreach ($getAssigned_course_list as $key => $value )

                        <tr>
                            <td>{{ ++$key }}</td>
                            <td>{{ $value->student_id ?? '' }}</td>
                            <td>{{ $value->teacher ?? '' }}</td>
                            <td>{{ $value->offer_no ?? '' }}</td>
                            <td>{{ $value->faculties_faculty_short_name ?? '' }}</td>
                            <td>{{ $value->programs_program_short_name ?? '' }}</td>
                            <td>{{ $value->courses_course_title ?? '' }}</td>
                            <td>{{ $value->active_offerings_offer_type ?? '' }}</td>
                        </tr>

                        @endforeach

                        @endif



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


<script>
     document.addEventListener('DOMContentLoaded', function () {
        // Add event listeners to all buttons with the class "viewButton"
        const buttons = document.querySelectorAll('.viewButton');

        buttons.forEach(function (button) {
            button.addEventListener('click', function () {
                const randomString = generateRandomString(32); // Generate random string
                const rowId = this.getAttribute('data-row-id'); // Get the unique row ID
                const form = document.getElementById(`dynamicForm_${rowId}`); // Access the respective form

                if (form) {
                    // Construct the dynamic URL
                    const actionUrl = "{{ url('fest') }}/" + randomString;
                    form.action = actionUrl;

                    // Submit the form
                    form.submit();
                } else {
                    console.error(`Form not found for row ID: ${rowId}`);
                }
            });
        });
    });

    // Function to generate a random string
    function generateRandomString(length) {
        const characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';

        let result = '';
        for (let i = 0; i < length; i++) {
            result += characters.charAt(Math.floor(Math.random() * characters.length));
        }
        return result;
    }
</script>


@endsection
