@extends('layout.main')
@section('title', 'Exam Date Timetable')

@section('main')
    <style>
        .two-sessions table td {
            line-height: 0px;
        }

        .card {
            border: 1px solid #00c282;
            font: message-box;
            box-shadow: 0 0 5px #00c282;
        }

        .card h4 {
            font-weight: 600;
        }

        .programBadge {
            float: left !important;
            color: #fff !important;
            background: #f5821e !important;
            padding: 4px 20px 4px 4px !important;
            margin-top: 0px !important;
            position: relative !important;
            font-size: 14px;
        }

        .programBadge:after {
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

        /* Modal styles */
        .modal {
            display: none;
            /* Hidden by default */
            position: fixed;
            z-index: 1;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0, 0, 0, 0.4);
            /* Black with opacity */
        }

        /* Modal content */
        .modal-content {
            background-color: white;
            margin: 15% auto;
            padding: 20px;
            border: 1px solid #888;
            width: 50% !important;
        }

        /* Close button */
        .close-btn {
            color: #aaa;
            font-size: 28px;
            font-weight: bold;
            position: absolute;
            top: 10px;
            right: 25px;
            cursor: pointer;
        }

        .close-btn:hover,
        .close-btn:focus {
            color: black;
            text-decoration: none;
            cursor: pointer;
        }

        table td {
            font-size: 14px;
        }
    </style>

    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="container-fluid" style="background: white;margin-top: -10px;">
        <div class="row page-titles">
            <div class="col-md-5 align-self-center">
                <h4 class="text-themecolor" style="color: darkgreen;"><b>@yield('title')</b></h4>
            </div>
            <div class="col-md-7 align-self-center text-right">
                <div class="d-flex justify-content-end align-items-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        {{--                        <li class="breadcrumb-item"><a href="{{ url('/timetable/result?offer='.$searchOfferType.'&project='.$searchProjectTerm.'&faculty='.$searchFacultyTerm.'&submit=Search') }}">Timetable List</a></li> --}}
                        <li class="breadcrumb-item"><a href="{{ route('time-table-generate') }}">Timetable List</a></li>
                        <li class="breadcrumb-item active">@yield('title')</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="row" style="margin-top: 2rem;">
        <div class="col-12">
            @if (session()->has('success'))
                <div class="alert alert-success">
                    {{ session()->get('success') }}
                </div>
            @endif

            @if (session()->has('errors'))
                <div class="alert alert-danger">
                    {{ session()->get('errors') }}
                </div>
            @endif
        </div>
    </div>


    <div class="row">
        <div class="col-md-12">
            <div class="card change-exam-date">
                <div class="card-body">
                    <h4>Students Having More Than One Paper In A Day</h4>
                    <button onclick="window.history.back()" class="btn btn-clrs btn-sm">Back</button>
                    <table class="table mt-5 table-bordered">
                        <thead>
                            <tr class="bg-success text-white">
                                <th>Course Title</th>
                                <th>Offer No</th>
                                <th>Exam Date</th>
                                <th>Exam Time</th>
                                <th>Room No</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($clash as $clashes)
                                <tr>
                                    @php
                                        $studentName = DB::table('students_enrollment')
                                            ->where('STUDENT_ID', $clashes->student_id)
                                            ->value('student_name');
                                    @endphp
                                    <td>
                                        <span style="font-size: 18px;" class="badge badge-cyan">{{ $clashes->student_id }} -
                                            {{ $studentName }}
                                        </span>
                                    </td>
                                </tr>

                                @php
                                    $clash_data = collect(
                                        DB::select(
                                            "
                                                SELECT 
                                                    scrr1.STUDENT_ID,
                                                    (SELECT se.student_name FROM students_enrollment se WHERE se.STUDENT_ID = scrr1.STUDENT_ID)
AS student_name,
                                                    scrr1.course_title, 
                                                    scrr1.offer_no, 
                                                    b.EXAM_DATE, 
                                                    b.exam_time, 
                                                    b.room_no
                                                FROM student_course_Reg_report scrr1
                                                JOIN examtimetable b ON scrr1.OFFER_NO = b.OFFER_NO
                                                WHERE scrr1.STUDENT_ID IN (
                                                    SELECT scrr.STUDENT_ID
                                                    FROM student_course_Reg_report scrr
                                                    JOIN examtimetable a ON scrr.OFFER_NO = a.OFFER_NO
                                                    WHERE a.exam_id = ?
                                                    AND a.EXAM_DATE = ?
                                                    GROUP BY scrr.STUDENT_ID
                                                    HAVING COUNT(scrr.STUDENT_ID) >= 2
                                                )
                                                AND b.exam_id = ?
                                                AND b.EXAM_DATE = ?
                                                AND scrr1.STUDENT_ID = ?
                                            ",
                                            [$examId, $examDate, $examId, $examDate, $clashes->student_id],
                                        ),
                                    );
                                @endphp
                                @foreach ($clash_data as $index => $clash)
                                    <tr>
                                        <td>{{ $clash->course_title }}</td>
                                        <td>{{ $clash->offer_no }}</td>
                                        <td>{{ $clash->exam_date }}</td>
                                        <td>{{ $clash->exam_time }}</td>
                                        <td>{{ $clash->room_no }}</td>
                                    </tr>
                                @endforeach
                            @endforeach

                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>


@endsection

@section('script')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        $('#examDateForm1').submit(function(event) {
            event.preventDefault();

            let rowId = $('#row_id').val();
            let examId = $('#exam_id').val();
            let newExamDate = $('#exam_date').val();
            let newExamTime = $('#exam_time').val();
            let sessionNo = $('#session_no').val();

            let formData = {
                row_id: rowId,
                exam_id: examId,
                exam_date: newExamDate,
                exam_time: newExamTime,
                session_no: sessionNo,
                _token: $('input[name="_token"]').val()
            };

            Swal.fire({
                title: "Are you sure?",
                text: "Do you really want to update the Exam Date?",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Yes, update it!"
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: "{{ route('time-table-exam-date-update') }}",
                        type: "POST",
                        data: formData,
                        success: function(response) {
                            if (response.success) {
                                Swal.fire({
                                    title: "Updated!",
                                    text: "Exam date updated successfully.",
                                    icon: "success"
                                });

                                let updatedRow = $('span[data-exam-id="' + examId + '"]')
                                    .closest('tr');
                                updatedRow.find("td:eq(2)").text(newExamDate);
                                updatedRow.find("td:eq(4)").text(newExamTime);

                                $('#examModal').modal('hide');
                            } else {
                                Swal.fire({
                                    title: "Error!",
                                    text: "Error updating exam date.",
                                    icon: "error"
                                });
                            }
                        },
                        error: function(xhr) {
                            Swal.fire({
                                title: "Oops!",
                                text: "Something went wrong!",
                                icon: "error"
                            });
                            console.log(xhr.responseText);
                        }
                    });
                }
            });
        });

        $('#examDateForm').submit(function(event) {
            event.preventDefault();

            let rowId = $('#row_id').val();
            let examId = $('#exam_id').val();
            let newExamDate = $('#exam_date').val();
            let newExamDate_2 = $('#exam_date_2').val();
            let newExamTime_2 = $('#exam_time_2').val();
            let newExamTime = $('#exam_time').val();
            let sessionNo = $('#session_no').val();

            let formData = {
                row_id: rowId,
                exam_id: examId,
                exam_date: newExamDate,
                exam_date_2: newExamDate_2,
                exam_time: newExamTime,
                exam_time_2: newExamTime_2,
                session_no: sessionNo,
                _token: $('input[name="_token"]').val()
            };

            $.ajax({
                url: "{{ route('time-table-exam-date-update') }}",
                type: "POST",
                data: formData,
                success: function(response) {
                    let messageBox = $("#modal-message");
                    if (response.success) {
                        messageBox.removeClass("alert-danger").addClass("alert-success").text(
                            "Exam date updated successfully.").show();

                        // Update the table row with new values
                        let updatedRow = $('span[data-row-id="' + row_id + '"]').closest('tr');
                        updatedRow.find("td:eq(2)").text(newExamDate);
                        updatedRow.find("td:eq(4)").text(newExamTime);
                    } else {
                        messageBox.removeClass("alert-success").addClass("alert-danger").text(
                            "Error updating exam date.").show();
                    }
                    window.location.reload();
                },
                error: function(xhr) {
                    let messageBox = $("#modal-message");
                    messageBox.removeClass("alert-success").addClass("alert-danger").text(
                        "Something went wrong!").show();
                    console.log(xhr.responseText);
                }
            });
        });
    </script>

    <script>
        // Get the modal and button elements
        var modal = document.getElementById("myModal");
        var openModalBtns = document.querySelectorAll(".openModalBtn"); // All buttons with this ID
        var span = document.getElementsByClassName("close-btn")[0];

        // Loop through all buttons and add event listeners
        openModalBtns.forEach(function(button) {
            button.addEventListener("click", function() {
                var rowId = button.getAttribute("data-row-id");
                var examId = button.getAttribute("data-exam-id");
                var examTime = button.getAttribute("data-exam-time");
                var examDate = button.getAttribute("data-exam-date");
                var sessionNo = button.getAttribute(
                    "data-session-id"); //

                var currentDate = new Date().toISOString().split('T')[0];

                if (examDate) {
                    var dateObj = new Date(examDate); // Convert string to Date object
                    var formattedDate = dateObj.toISOString().split('T')[0]; // Format it to YYYY-MM-DD
                    document.getElementById("exam_date").value = formattedDate;
                    document.getElementById("exam_date_2").value = formattedDate;
                } else {
                    // document.getElementById("exam_date").value = ""; // Clear field if no date
                    // document.getElementById("exam_date_2").value = currentDate; // Clear field if no date
                }

                // Set the values in the modal form
                document.getElementById("row_id").value = rowId; // Set the row ID in the modal
                document.getElementById("exam_id").value = examId; // Set the exam ID in the modal
                document.getElementById("session_no").value = sessionNo; // Set the exam ID in the modal
                document.getElementById("exam_time").value = examTime; // Set the exam Time in the modal
                document.getElementById("exam_time_2").value = examTime; // Set the exam Time in the modal
                // document.getElementById("exam_date").value = examDate; // Set the exam Date in the modal

                // Open the modal
                modal.style.display = "block";
            });
        });

        // When the user clicks the close button, close the modal
        span.onclick = function() {
            modal.style.display = "none";
        }

        // When the user clicks anywhere outside the modal, close it
        window.onclick = function(event) {
            if (event.target === modal) {
                modal.style.display = "none";
            }
        }
    </script>

@endsection
