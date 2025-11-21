@extends('layout.main')
@section('title', 'Printing Report')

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

        .offerBadge {
            float: left !important;
            color: #fff !important;
            background: #f5821e !important;
            padding: 4px 20px 4px 4px !important;
            margin-top: 0px !important;
            position: relative !important;
            font-size: 14px;
        }

        .offerBadge:after {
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

        .modal {
            display: none;
            position: fixed;
            z-index: 1;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0, 0, 0, 0.4);
        }

        .modal-content {
            background-color: white;
            margin: 15% auto;
            padding: 20px;
            border: 1px solid #888;
            width: 40% !important;
        }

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

        .room p {
            color: red;
        }

        .room h4 {
            font-weight: 700;
        }

        .btn-clr {
            box-shadow: inset 3px 3px 6px rgba(0, 0, 0, 0.3),
                inset -3px -3px 6px rgba(255, 255, 255, 0.2) !important;
            transition: all 0.3s ease-in-out !important;
        }

        .btn-clr:hover {
            box-shadow: inset 5px 5px 10px rgba(0, 0, 0, 0.4),
                inset -5px -5px 10px rgba(255, 255, 255, 0.2) !important;
            background-color: #00c282 !important;
            transition: 2s !important;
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

    {{-- <div id="myModal" class="modal">
        <div class="modal-content card">
            <span class="close-btn">&times;</span>
            <h4>Change Date</h4>
            <form id="examDateForm">
                @csrf
                <div class="row">
                    <div class="col">
                        <label for="exam_id">Exam ID:</label>
                        <input class="form-control" type="text" id="exam_id" name="exam_id" readonly>
                        <input type="hidden" name="session_no" id="session_no">
                        <input type="hidden" name="id" id="id">
                    </div>
                    <div class="col">
                        <label for="exam_date">Exam Date:</label>
                        <input class="form-control" type="date" id="exam_date" name="exam_date">
                    </div>
                    <div class="col">
                        <label for="exam_time">Exam Time:</label>
                        <input class="form-control" type="text" id="exam_time" name="exam_time">
                    </div>
                    <div class="col">
                        <button class="btn btn-clr mt-4" type="submit">Save Changes</button>
                    </div>
                </div>
            </form>
        </div>
    </div> --}}


    {{-- <div class="row room">
        <div class="col-12">
            <h4>Printing Report</h4>
        </div>
    </div> --}}

    {{-- <div class="row mt-4">
        <div class="col-lg-12">
            <div class="card change-exam-date shadow-sm">
                <div class="card-body">
                    <form class="transfer_offer_no" id="transfer_offer_no">
                        <div class="row g-3">
                            <div class="col-md-4 mb-4">
                                <label for="attendance" class="form-label">Attend. %age</label>
                                <input type="text" name="attendance" class="form-control" id="attendance">
                            </div>
                            <div class="col-md-4 mb-4">
                                <label for="offer_id" class="form-label">Offer ID</label>
                                <input type="text" name="offer_id" class="form-control" id="offer_id">
                            </div>
                            <div class="col-md-4 mb-4">
                                <label for="session_no" class="form-label">Session No</label>
                                <input type="text" name="session_no" class="form-control" id="session_no">
                            </div>
                            <div class="col-md-3 mb-4">
                                <label for="batch_id" class="form-label">Batch ID</label>
                                <input type="text" name="batch_id" class="form-control" id="batch_id">
                            </div>
                            <div class="col-md-3 mb-4">
                                <label for="student_id" class="form-label">Student ID</label>
                                <input type="text" name="student_id" class="form-control" id="student_id">
                            </div>
                            <div class="col-md-3 mb-4">
                                <label for="student_id_2" class="form-label">Student ID (Alternate)</label>
                                <input type="text" name="student_id_2" class="form-control" id="student_id_2">
                            </div>
                            <div class="col-md-3 mb-4">
                                <label for="balance_less" class="form-label">Balance Less than :</label>
                                <input type="text" name="balance_less" class="form-control" id="balance_less">
                            </div>
                            <div class="col-md-3 mb-4">
                                <label for="balance_greater" class="form-label">Balance Greater than :</label>
                                <input type="text" name="balance_greater" class="form-control" id="balance_greater">
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div> --}}

    <div class="row mt-4">
        <div class="col-lg-12">
            <div class="btn-group" role="group" aria-label="Exam Reports">
                {{-- <button class="btn btn-clr" data-type="attendance_with_picture">Exam Attendance Sheet With Picture</button>
                <button class="btn btn-clr" data-type="attendance_without_picture">Exam Attendance Sheet Without
                    Picture</button>
                <button class="btn btn-clr" data-type="seating_single_page">Exam Seating Plan Single Page</button>
                <button class="btn btn-clr" data-type="seating_continue">Exam Seating Plan Continue Pages</button>
                <button class="btn btn-clr" data-type="seating_hcmd">Exam Seating Plan Continue Pages (HCMD)</button> --}}
                <a href="{{ url('/exam/batch/report') }}/{{$project}}/{{$faculty}}/{{$offer_types}}/{{$et->exam_id}}/{{$et->offer_ids}}" class="btn btn-clr" target="_blank"
                    data-type="timetable_date_wise">Print Exam Timetable Date Wise</a>
                <a href="{{ route('time-table-exam-report-teacher-wise', $exam_id) }}" class="btn btn-clr"
                    target="_blank" data-type="timetable_teacher_wise">Print Exam Timetable Teacher Wise</a>
                {{-- <button class="btn btn-clr" data-type="timetable_room_wise">Print Exam Timetable Room Wise</button> --}}
            </div>
        </div>
    </div>




@endsection

@section('script')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        document.querySelectorAll(".btn-clr").forEach(button => {
            button.addEventListener("click", function() {
                let reportType = this.getAttribute("data-type");
                console.log(`Generating report: ${reportType}`);
                // You can add AJAX or form submission logic here.
            });
        });

        <
        script >
            $('#examDateForm').submit(function(event) {
                event.preventDefault();

                let examId = $('#exam_id').val();
                let newExamDate = $('#exam_date').val();
                let newExamTime = $('#exam_time').val();
                let sessionNo = $('#session_no').val();

                let formData = {
                    exam_id: examId,
                    exam_date: newExamDate,
                    session_no: sessionNo,
                    exam_time: newExamTime,
                    _token: $('input[name="_token"]').val()
                };

                Swal.fire({
                    title: "Are you sure?",
                    text: "Do you really want to update the exam date?",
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
                                    updatedRow.find("td:eq(2)").text(newExamDate); // Exam Date
                                    updatedRow.find("td:eq(4)").text(newExamTime); // Exam Time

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
    </script>

    <script>
        // Get the modal and button elements
        var modal = document.getElementById("myModal");
        var openModalBtns = document.querySelectorAll("#openModalBtn"); // All buttons with this ID
        var span = document.getElementsByClassName("close-btn")[0];

        // Loop through all buttons and add event listeners
        openModalBtns.forEach(function(button) {
            button.addEventListener("click", function() {
                var examId = button.getAttribute("data-exam-id"); // Get exam_id from the data attribute
                var sessionNo = button.getAttribute(
                    "data-session-id"); // Get session number from data attribute

                // Set the values in the modal form
                document.getElementById("exam_id").value = examId; // Set the exam ID in the modal
                document.getElementById("session_no").value = sessionNo; // Set the exam ID in the modal
                document.getElementById("exam_date").value =
                    ''; // Optionally reset the session date field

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
