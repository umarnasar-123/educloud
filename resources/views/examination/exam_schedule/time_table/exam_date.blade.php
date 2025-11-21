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

    {{-- <button id="openModalBtn">Open Modal</button> --}}

    <div id="myModal" class="modal">
        <div class="modal-content card">
            <span class="close-btn">&times;</span>
            <h4>Change Exam Date & Time</h4>
            <div id="modal-message" class="alert" style="display: none;"></div>

            <form class="mt-2" id="examDateForm">
                @csrf
                <div class="row">
                    <div class="col">
                        <label for="exam_id">Exam ID:</label>
                        <input class="form-control" type="text" id="exam_id" name="exam_id" readonly>
                        <input type="hidden" name="session_no" id="session_no">
                        <input type="hidden" name="row_id" id="row_id">
                    </div>
                    <div class="col">
                        <label for="exam_date">Exam Date:</label>
                        <input class="form-control" type="date" id="exam_date" name="exam_date"
                            value="{{ date('Y-m-d') }}">
                        <input class="form-control" type="hidden" id="offer_no_2" name="offer_no_2">
                    </div>
                    <div class="col">
                        <label for="exam_time">Exam Time:</label>
                        <input class="form-control" type="text" id="exam_time" name="exam_time">
                        <input class="form-control" type="hidden" id="exam_time_2" name="exam_time_2">
                    </div>
                    <div class="col">
                        <button class="btn btn-clr mt-4" type="submit">Save Changes</button>
                    </div>
                </div>
            </form>

        </div>
    </div>

    <div class="row">
        <div class="col-lg-6">
            <div class="card change-exam-date">
                <div class="card-body">
                    <h4>Change Exam Dates</h4>
                    <table class="table mt-5">
                        <thead class="bg-success text-white">
                            <tr>
                                <th>Exam ID</th>
                                <th>Session</th>
                                <th>Exam Date</th>
                                <th>Day</th>
                                <th>Exam Time</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($examData as $exam)
                                <tr>
                                    <td><span class="badge badge-success">{{ $exam->exam_id }}</span></td>
                                    <td>
                                        <span id="openModalBtn" class="badge badge-cyan openModalBtn"
                                            style="cursor: pointer;" data-exam-id="{{ $exam->exam_id }}" data-offer-no=""
                                            data-row-id="" data-session-id="{{ $exam->session_no }}">{{ $exam->session_no }}
                                        </span>
                                    </td>
                                    <td>{{ optional($exam)->exam_date ? date('d-M-Y', strtotime($exam->exam_date)) : '' }}
                                    </td>
                                    <td>{{ $exam->day }}</td>
                                    <td>{{ $exam->exam_time }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card">
                <div class="card-body">
                    <h4>Students Having More Than One Paper In A Day</h4>
                    <table class="table mt-5">
                        <thead class="bg-success text-white">
                            <tr>
                                <th>Exam Date</th>
                                <th>Total Students</th>
                                <th>Two Papers</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $total_students = 0;
                                $total_papers = 0;
                            @endphp
                            @foreach ($results as $result)
                                @php
                                    $total_students += $result->total_stds;
                                    $total_papers += $result->two_papers_in_day;
                                @endphp
                                <tr>
                                    <td>{{ \Carbon\Carbon::parse($result->exam_date)->format('d-M-y') }}</td>
                                    <td>{{ $result->total_stds }}</td>
                                    <td>
                                        @if (!empty($result->exam_date))
                                            <a
                                                href="{{ route('clash', ['exam_id' => request('exam_id'), 'exam_date' => urlencode($result->exam_date)]) }}">
                                                {{ $result->two_papers_in_day }}
                                            </a>
                                        @else
                                            <p>No Exam Date Available</p>
                                        @endif

                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot style=" color: white; background: #00c282;">
                            <tr>
                                <th>Totals</th>
                                <th>{{ $total_students }}</th>
                                <th>{{ $total_papers }}</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-2">
            <div class="card two-sessions">
                <div class="card-body">
                    <h4>Best Suit Dates For Two Sessions</h4>

                    {{-- <form id="enter_session">
                        @csrf
                        <div class="row align-items-baseline text-left">
                            <div class="col">
                                <label for="">Enter Session No.</label>
                            </div>
                            <div class="col">
                                <input class="form-control" type="text" name="session_no" >
                            </div>
                        </div>
                    </form> --}}

                    <table class="table mt-5">

                        <thead class="bg-success text-white">
                            <tr>
                                <th>Session No.</th>
                                {{-- <th>Conflicts</th> --}}
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($examTable as $result)
                                <tr>
                                    <td>{{ $result['session_no_2'] }}</td>
                                    {{-- <td>{{ $result['total_conflicts'] }}</td> --}}
                                </tr>
                            @endforeach
                        </tbody>

                    </table>
                </div>
            </div>
        </div>

    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <h4>Change Exam Dates</h4>
                    <table class="table mt-5">
                        <thead class="bg-success text-white">
                            <tr>
                                <th>Session No</th>
                                <th>Exam Date</th>
                                <th>Exam Time</th>
                                <th>Student ID</th>
                                <th>Student Name</th>
                                <th>Program</th>
                                <th>No. Of Papers</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($students as $student)
                                <tr>
                                    <td><span class="badge badge-cyan">{{ $student->session_no }}</span></td>
                                    <td>{{ \Carbon\Carbon::parse($student->exam_date)->format('d-M-y') }}</td>
                                    <td>{{ $student->exam_time }}</td>
                                    <td><span class="badge badge-success">{{ $student->student_id }}</span></td>
                                    <td>{{ $student->student_name }}</td>
                                    <td><span class="programBadge">{{ $student->program }}</span></td>
                                    <td>{{ $student->no_of_papers }}</td>
                                </tr>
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
            let offer_no_2 = $('#offer_no_2').val();
            let newExamTime_2 = $('#exam_time_2').val();
            let newExamTime = $('#exam_time').val();
            let sessionNo = $('#session_no').val();

            let formData = {
                row_id: rowId,
                exam_id: examId,
                exam_date: newExamDate,
                offer_no: offer_no_2,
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
                            "Exam Date Updated Successfully.").show();

                        // Update the table row with new values
                        let updatedRow = $('span[data-row-id="' + row_id + '"]').closest('tr');
                        updatedRow.find("td:eq(2)").text(newExamDate);
                        updatedRow.find("td:eq(4)").text(newExamTime);
                    } else {
                        messageBox.removeClass("alert-success").addClass("alert-danger").text(
                            "Error Updating Exam Date.").show();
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
                var offer_no = button.getAttribute("data-offer-no");
                var sessionNo = button.getAttribute(
                    "data-session-id"); //

                var currentDate = new Date().toISOString().split('T')[0];

                // Set the values in the modal form
                document.getElementById("row_id").value = rowId; // Set the row ID in the modal
                document.getElementById("offer_no_2").value = offer_no; // Set the row ID in the modal
                document.getElementById("exam_id").value = examId; // Set the exam ID in the modal
                document.getElementById("session_no").value = sessionNo; // Set the exam ID in the modal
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
