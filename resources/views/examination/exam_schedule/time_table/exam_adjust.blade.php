@extends('layout.main')
@section('title', 'Exam Adjust')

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

        .card h4,
        h3 {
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

        .miss-offer p,
        ul {
            color: red;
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

    <div class="row room">
        <div class="col-12">
            <h3 class="card-title">Generating Exam Time Table (Adjust Offer No)</h3>
            <p>This page is used to generate exam timetable for different offer ids.</p>
            <h5>Exam ID: <span class="badge badge-danger">{{ $exam_id }}</span></h5>
        </div>
    </div>

    <div class="row">

        <form class="transfer_offer_no align-items-end d-flex" id="transfer_offer_no" method="POST"
            action="{{ route('transfer.offer') }}">
            @csrf

            <input type="hidden" name="exam_id" value="{{ $exam_id }}">
            <div class="col">
                <label for="offer_no">Transfer Offer No</label>
                <input type="text" name="offer_no" class="form-control" id="offer_no" value="{{ old('offer_no') }}" required>
            </div>
            <div class="col">
                <label for="session_no">Transfer Session No</label>
                <input type="text" name="session_no" class="form-control" id="session_no" value="{{ old('session_no') }}" required>
            </div>
            <div class="col">
                <button class="btn btn-clr" type="submit">Transfer</button>
            </div>
        </form>

    </div>

    <div class="row mt-4">
        <div class="col-lg-6">
            <div class="card change-exam-date">
                <div class="card-body">
                    <h4>SameTitle In Same Program With Different Schedule</h4>
                    <table class="table mt-5">
                        <thead class="bg-success text-white">
                            <tr>
                                <th>Course Title</th>
                                <th>Count</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($same_courses as $courses)
                                <tr>
                                    <td>{{ $courses->course_title }}</td>
                                    <td>{{ $courses->count }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- <div class="col">
            <label for="">Subject Title</label>
            <input type="text" name="clash_offer_no" class="form-control clash_offer_no"
                id="clash_offer_no">
        </div> --}}

        <div class="col-lg-6">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <h4>Same Title Schedule Detail</h4>
                        <form class="find_session align-items-end d-flex" id="find_session">
                            <div class="row">

                                <div class="col">
                                    <label for="">Offer No</label>
                                    <input type="hidden" value="{{ $exam_id }}" name="exam_id">
                                    <input type="text" name="offer_no" class="form-control offer_no" id="get_offer_no">
                                </div>
                            </div>
                        </form>

                        <div class="mt-4" id="session_result"></div>

                    </div>
                </div>
            </div>

            {{-- <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <h4>Clash Students</h4>
                        <form class="transfer_offer_no align-items-end d-flex" id="transfer_offer_no">
                            <div class="col">
                                <label for="">Clash Offer No</label>
                                <input type="text" name="clash_offer_no" class="form-control clash_offer_no"
                                    id="clash_offer_no">
                            </div>
                            <div class="col">
                                <label for="">With Clash Session No</label>
                                <input type="text" name="clash_session_no" class="form-control clash_session_no"
                                    id="clash_session_no">
                            </div>
                        </form>
                    </div>
                </div>
            </div> --}}
        </div>

    </div>

    <div class="row">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-body">
                    <h4>SameTitle in Different Program with Different Schedule</h4>
                    <table class="table mt-5">
                        <thead class="bg-success text-white">
                            <tr>
                                <th>Course Title</th>
                                <th>Count</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($diff_courses as $course)
                                <tr>
                                    <td>{{ $course->course_title }}</td>
                                    <td>{{ $course->count }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card miss-offer">
                <div class="card-body">
                    <h3>Missing Offer No(s)</h4>
                        <p>Some time due to less no. of sessions provided the system cannot schedule some offer numbers.</p>
                        <p>If you find some missing offer no then you can schedule them as</p>
                        <ul>
                            <li>Put the Missing Offer No into the Transfer From Offer No Box.</li>
                            <li>Put the Session No in the Transfer Session No Box</li>
                            <li>Press the Add Missing Offer No Button</li>
                        </ul>
                        <table class="table mt-5">
                            <thead class="bg-success text-white">
                                <tr>
                                    <th>Offer No</th>
                                    <th>Course Title</th>
                                    <th>Total Students</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($miss_offers as $miss_offer)
                                    <tr>
                                        <td><span class="offerBadge">{{ $miss_offer->offer_no }}</span></td>
                                        <td>{{ $miss_offer->course_title }}</td>
                                        <td>{{ $miss_offer->total_stds }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                </div>
            </div>
        </div>
    </div>

    {{-- <div class="row">
        <div class="col-lg-12">
            <div class="card miss-offer">
                <div class="card-body">
                    <h3>Missing Offer No(s)</h4>
                        <p>Some time due to less no. of sessions provided the system cannot schedule some offer numbers.</p>
                        <p>If you find some missing offer no then you can schedule them as</p>
                        <ul>
                            <li>Put the Missing Offer No into the Transfer From Offer No Box.</li>
                            <li>Put the Session No in the Transfer Session No Box</li>
                            <li>Press the Add Missing Offer No Button</li>
                        </ul>
                        <table class="table mt-5">
                            <thead class="bg-success text-white">
                                <tr>
                                    <th>Offer No</th>
                                    <th>Course Title</th>
                                    <th>Total Students</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($miss_offers as $miss_offer)
                                    <tr>
                                        <td><span class="offerBadge">{{ $miss_offer->offer_no }}</span></td>
                                        <td>{{ $miss_offer->course_title }}</td>
                                        <td>{{ $miss_offer->total_stds }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                </div>
            </div>
        </div>
    </div> --}}

@endsection

@section('script')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        $(document).ready(function() {
            // $('#get_offer_no').on('keypress', function() {
            //     event.preventDefault(); 
            //     var examId = $('input[name="exam_id"]').val();
            //     var offerNo = $(this).val();

            //     $.ajax({
            //         url: "{{ route('examFindSessions') }}",
            //         type: 'get',
            //         data: {
            //             _token: '{{ csrf_token() }}',
            //             exam_id: examId,
            //             offer_no: offerNo
            //         },
            //         success: function(response) {
            //             if (response.status === 'success') {
            //                 let resultData = response.data[0]?.result ||
            //                     'No data found'; // Extract result safely
            //                 $('#session_result').html('<div class="alert alert-success">' +
            //                     resultData + '</div>');
            //             } else {
            //                 $('#session_result').html('<div class="alert alert-danger">' +
            //                     response.message + '</div>');
            //             }
            //         },
            //         error: function() {
            //             $('#session_result').html(
            //                 '<div class="alert alert-danger">Something went wrong.</div>');
            //         }
            //     });
            // });

            $('#get_offer_no').on('keypress', function(event) {
                if (event.which === 13) { // Enter key detection
                    event.preventDefault();

                    var examId = $('input[name="exam_id"]').val();
                    var offerNo = $(this).val();

                    // Loader show karein (styled)
                    $('#session_result').html(`
                    <div class="d-flex justify-content-center align-items-center" style="height: 80px;">
                        <div class="spinner-border text-success" style="width: 3rem; height: 3rem;" role="status">
                            <span class="visually-hidden"></span>
                        </div>
                    </div>
        `);

                    $.ajax({
                        url: "{{ route('examFindSessions') }}",
                        type: 'get',
                        data: {
                            _token: '{{ csrf_token() }}',
                            exam_id: examId,
                            offer_no: offerNo
                        },
                        success: function(response) {
                            if (response.status === 'success') {
                                let resultData = response.data[0]?.result || 'No data found';
                                $('#session_result').html('<div class="alert alert-success">' +
                                    resultData + '</div>');
                            } else {
                                $('#session_result').html('<div class="alert alert-danger">' +
                                    response.message + '</div>');
                            }
                        },
                        error: function() {
                            $('#session_result').html(
                                '<div class="alert alert-danger">Something went wrong.</div>'
                            );
                        }
                    });
                }
            });


        });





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
