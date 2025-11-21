@extends('layout.main')
@section('title', 'Exam Room Plan')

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

    <div id="loader" style="display: none; text-align: center; padding: 20px;">
        <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">Loading...</span>
        </div>
    </div>

    <div class="row room">
        <div class="col-12">
            <h4>Generating Exam Time Table (Room Plan)</h4>
            <p>This page is used to generate exam timetable for different offer ids.</p>
            <h5>Exam ID: <span class="badge badge-danger" id="exam_id">{{ $exam_id }}</span></h5>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-lg-6">
            <div class="card change-exam-date">
                <div class="card-body">
                    <h4>SameTitle In Same Program With Different Schedule</h4>
                    <table class="table mt-5">
                        <thead class="bg-success text-white">
                            <tr>
                                <th>S.No.</th>
                                <th>Exam Date</th>
                                <th>Day</th>
                                <th>Exam Time</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($room_plan as $plan)
                                <tr>
                                    <td>
                                        <span>
                                            <a class="badge badge-cyan session_no" id="session_no"
                                                data-id="{{ $plan->session_no }}" href="">{{ $plan->session_no }}
                                            </a>
                                        </span>
                                    </td>
                                    <td>{{ \Carbon\Carbon::parse($plan->exam_date)->format('d-M-y') }}</td>
                                    <td>{{ $plan->day }}</td>
                                    <td>{{ $plan->exam_time }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Assign Rooms</h4>

                        <form class="transfer_offer_no align-items-end d-flex" id="transfer_offer_no">
                            <div class="col">
                                <label for="">Offer No</label>
                                <input type="text" name="offer_no" class="form-control offer_no" id="offer_no" required>
                            </div>
                            <div class="col">
                                <label for="">Room No</label>
                                <input type="text" name="student_exam_room" class="form-control student_exam_room"
                                    id="student_exam_room" required>
                            </div>
                            <div class="col">
                                <label for="">No Of Students</label>
                                <input type="text" name="no_of_students" class="form-control no_of_students"
                                    id="no_of_students" required>
                            </div>
                            <div class="col">
                                <button class="btn btn-clr assigned-btn" type="submit">Assign Rooms</button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>

            <div id="exam-render-content">
                @include('examination.exam_schedule.time_table.exam_render')
            </div>

            {{-- @include('examination.exam_schedule.time_table.exam_render') --}}

        </div>
    </div>

@endsection

@section('script')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    {{-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> --}}

    <script>
        $(document).ready(function() {
            $(document).on("click", ".session_no", function(e) {
                e.preventDefault(); // Page reload prevent karein

                var sessionNo = $(this).data("id");
                var examId = $("#exam_id").text();

                console.log("Session:", sessionNo, "Exam:", examId);

                $.ajax({
                    url: "/timetable/exam-room-plan/" + examId,
                    type: "GET",
                    data: {
                        session_no: sessionNo,
                        exam_id: examId
                    },
                    beforeSend: function() {
                        $("#loader").show(); // ✅ Loader ko show karein
                        // $(".already-table").hide(); // ✅ Table temporarily hide karein
                        // $(".card-h4").hide();
                    },
                    success: function(response) {
                        console.log("AJAX Response:", response);
                        if ($.trim(response)) {
                            $(".already-table").html(response)
                                .show(); // ✅ Table wapas dikhayein
                            // $(".card-h4").show();
                        } else {
                            alert("Koi data nahi mila, dobara koshish karein!");
                        }
                    },
                    error: function(xhr, status, error) {
                        console.log("AJAX Error:", error);
                        alert("Kuch ghalat ho gaya, dobara koshish karein!");
                    },
                    complete: function() {
                        $("#loader").hide(); // ✅ Loader ko hide karein
                    }
                });
            });

            // $(document).on("click", ".session_no", function(e) {
            //     e.preventDefault();

            //     var sessionNo = $(this).data("id");
            //     var examId = $("#exam_id").text();

            //     console.log("Session:", sessionNo, "Exam:", examId);

            //     $.ajax({
            //         url: "/timetable/exam-room-plan/" + examId,
            //         type: "GET",
            //         data: {
            //             session_no: sessionNo,
            //             exam_id: examId
            //         },
            //         beforeSend: function() {
            //             $("#loader").show();
            //         },
            //         success: function(response) {
            //             console.log("AJAX Response:", response);
            //             if (response.already_room_plan && response.reaming_room_plan) {
            //                 $(".already-table").html(response.already_room_plan).show();
            //                 $(".remaining-table").html(response.reaming_room_plan).show();
            //             } else {
            //                 alert("Koi data nahi mila, dobara koshish karein!");
            //             }
            //         },
            //         error: function(xhr, status, error) {
            //             console.log("AJAX Error:", error);
            //             alert("Kuch ghalat ho gaya, dobara koshish karein!");
            //         },
            //         complete: function() {
            //             $("#loader").hide();
            //         }
            //     });
            // });

        });

        // $(document).on('click', '.reset-btn', function(e) {
        //     e.preventDefault();

        //     var courseId = $(this).data('id');

        //     if (!courseId) {
        //         Swal.fire({
        //             icon: 'error',
        //             title: 'Invalid Request',
        //             text: 'Offer ID is missing.',
        //             confirmButtonText: 'OK'
        //         });
        //         return;
        //     }

        //     Swal.fire({
        //         title: 'Are you sure?',
        //         text: "This will reset the Student Exam Room!",
        //         icon: 'warning',
        //         showCancelButton: true,
        //         confirmButtonColor: '#3085d6',
        //         cancelButtonColor: '#d33',
        //         confirmButtonText: 'Yes, reset it!'
        //     }).then((result) => {
        //         if (result.isConfirmed) {

        //             $.ajax({
        //                 url: '/timetable/exam-room-plan/reset/' + courseId,
        //                 method: 'POST',
        //                 data: {
        //                     _token: '{{ csrf_token() }}'
        //                 },
        //                 success: function(response) {

        //                     Swal.fire({
        //                         title: "Room Reset!",
        //                         text: response.message ||
        //                             'The room has been successfully reset.',
        //                         icon: "success",
        //                         confirmButtonText: "OK",
        //                         timer: 3000, // 3 seconds
        //                         timerProgressBar: true,
        //                         willClose: () => {
        //                             $('.reset-btn').prop('disabled', false);

        //                             location.reload();
        //                         },
        //                     });

        //                     // Swal.fire({
        //                     //         icon: 'success',
        //                     //         title: 'Room Reset',
        //                     //         text: response.message || 'The room has been successfully reset.',
        //                     //         confirmButtonText: 'OK'
        //                     //     }).then(() => {
        //                     //         location.reload(); // Reload immediately after clicking OK
        //                     //     });

        //                     //     setTimeout(() => {
        //                     //         location.reload(); // Reload again after 5 seconds
        //                     //     }, 5000);

        //                 },
        //                 error: function(xhr) {
        //                     Swal.fire({
        //                         icon: 'error',
        //                         title: 'Oops...',
        //                         text: xhr.responseJSON?.message ||
        //                             'Something went wrong. Please try again later.',
        //                         confirmButtonText: 'OK'
        //                     });
        //                 }
        //             });
        //         }
        //     });
        // });

        $(document).ready(function() {
            var latestSessionNo = $("#session_no").data("id"); // Default session_no

            // Jab bhi session_no span pe click ho, latest value update kar lo
            $(document).on("click", "#session_no", function(e) {
                e.preventDefault();
                latestSessionNo = $(this).data("id");
                console.log("Updated session_no:", latestSessionNo);
            });

            // $(document).on('click', '.reset-btn', function(e) {
            //     e.preventDefault();

            //     var courseId = $(this).data('id');
            //     var examId = $("#exam_id").text();

            //     if (!courseId) {
            //         Swal.fire({
            //             icon: 'error',
            //             title: 'Invalid Request',
            //             text: 'Offer ID is missing.',
            //             confirmButtonText: 'OK'
            //         });
            //         return;
            //     }

            //     Swal.fire({
            //         title: 'Are you sure?',
            //         text: "This will reset the Student Exam Room!",
            //         icon: 'warning',
            //         showCancelButton: true,
            //         confirmButtonColor: '#3085d6',
            //         cancelButtonColor: '#d33',
            //         confirmButtonText: 'Yes, reset it!'
            //     }).then((result) => {
            //         if (result.isConfirmed) {
            //             $('.reset-btn').prop('disabled', true); // Disable button
            //             $('#loader').show(); // Show Loader

            //             $.ajax({
            //                 url: '/timetable/exam-room-plan/reset/' + courseId,
            //                 method: 'POST',
            //                 data: {
            //                     _token: $('meta[name="csrf-token"]').attr(
            //                         'content'), // CSRF token
            //                     session_no: latestSessionNo, // Pass updated session_no
            //                     exam_id: examId // Pass exam_id
            //                 },
            //                 success: function(response) {
            //                     Swal.fire({
            //                         title: "Room Reset!",
            //                         text: response.message ||
            //                             'The room has been successfully reset.',
            //                         icon: "success",
            //                         confirmButtonText: "OK",
            //                         timer: 3000,
            //                         timerProgressBar: true,
            //                         willClose: () => {
            //                             $('.reset-btn').prop('disabled',
            //                                 false);
            //                             $('#loader').hide(); // Hide Loader

            //                             // **Refresh Only the Required Section**
            //                             $("#exam-render-content").html(
            //                                 response.html);
            //                         }
            //                     });
            //                 },
            //                 error: function(xhr) {
            //                     Swal.fire({
            //                         icon: 'error',
            //                         title: 'Oops...',
            //                         text: xhr.responseJSON?.message ||
            //                             'Something went wrong. Please try again later.',
            //                         confirmButtonText: 'OK'
            //                     });

            //                     $('.reset-btn').prop('disabled', false);
            //                     $('#loader').hide(); // Hide Loader
            //                 }
            //             });
            //         }
            //     });
            // });

            $(document).ready(function() {
                // Master select checkbox
                $('.select-all').on('change', function() {
                    $(this).closest('table').find('.select-reset').prop('checked', this.checked);
                });

                // Reset selected button
                $('#reset-selected-btn').on('click', function(e) {
                    e.preventDefault();

                    $('.select-reset:checked').each(function() {
                        const offerId = $(this).data('id');
                        const room = $(this).data('room');
                        const session = $(this).data('session');
                        const exam = $(this).data('exam');

                        $.ajax({
                            url: '{{ route('time-table-exam-room-plan-reset-selected') }}',
                            type: 'POST',
                            data: {
                                offer_no: offerId,
                                room: room,
                                session_no: session,
                                exam_id: exam,
                                _token: '{{ csrf_token() }}'
                            },
                            success: function(response) {
                                console.log('Room reset for Offer No: ' +
                                    offerId);
                            //     location
                            // .reload(); // Optional: or update DOM dynamically
                            },
                            error: function(xhr) {
                                console.error('Failed to reset Offer No: ' +
                                    offerId);
                            }
                        });
                    });
                });
            });

            $(document).on('click', '.reset-btn', function(e) {
                e.preventDefault();

                var courseId = $(this).data('id');
                var room = $(this).data('room');
                var examId = $("#exam_id").text();

                if (!courseId) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Invalid Request',
                        text: 'Offer ID is missing.',
                        confirmButtonText: 'OK'
                    });
                    return;
                }

                $('.reset-btn').prop('disabled', true); // Disable button
                $('#loader').show(); // Show Loader

                $.ajax({
                    url: '/timetable/exam-room-plan/reset/' + courseId,
                    method: 'POST',
                    data: {
                        _token: $('meta[name="csrf-token"]').attr('content'), // CSRF token
                        session_no: latestSessionNo, // Pass updated session_no
                        exam_id: examId, // Pass exam_id
                        room: room // Pass Room
                    },
                    success: function(response) {
                        $('#loader').hide(); // **Hide Loader Immediately**
                        Swal.fire({
                            title: "Room Reset!",
                            text: response.message ||
                                'The Room Has Been Reset Successfully.',
                            icon: "success",
                            // confirmButtonText: "OK",
                            timer: 2000,
                            timerProgressBar: true,
                            willClose: () => {
                                $('.reset-btn').prop('disabled', false);
                                // $('#loader').hide(); // Hide Loader

                                // **Refresh Only the Required Section**
                                $("#exam-render-content").html(response.html);
                            }
                        });
                    },
                    error: function(xhr) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Oops...',
                            text: xhr.responseJSON?.message ||
                                'Something went wrong. Please try again later.',
                            confirmButtonText: 'OK'
                        });

                        $('.reset-btn').prop('disabled', false);
                        $('#loader').hide(); // Hide Loader
                    }
                });
            });

        });


        // $(document).ready(function() {
        //     $('#transfer_offer_no').on('submit', function(e) {
        //         e.preventDefault(); // Default form submission rokna

        //         Swal.fire({
        //             title: "Are you sure?",
        //             text: "Do you want to assign this Room To Students?",
        //             icon: "warning",
        //             showCancelButton: true,
        //             confirmButtonColor: "#3085d6",
        //             cancelButtonColor: "#d33",
        //             confirmButtonText: "Yes, Assign it!"
        //         }).then((result) => {
        //             if (result.isConfirmed) {
        //                 $.ajax({
        //                     url: "{{ route('time-table-exam-assign-student-room') }}",
        //                     type: "POST",
        //                     data: $(this).serialize(), // Form ka data bhejna
        //                     headers: {
        //                         'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
        //                             'content') // CSRF token add karna
        //                     },
        //                     beforeSend: function() {
        //                         // $("#loader").show(); // ✅ Loader ko show karein
        //                         // $(".already-table").hide(); // ✅ Table temporarily hide karein
        //                         // $(".card-h4").hide();
        //                         $('.assigned-btn').prop('disabled', true);

        //                     },
        //                     success: function(response) {
        //                         Swal.fire({
        //                             title: "Room Assigned!",
        //                             text: response.message ||
        //                                 'Student Assigned Successfully.',
        //                             icon: "success",
        //                             confirmButtonText: "OK",
        //                             timer: 3000, // 3 seconds
        //                             timerProgressBar: true,
        //                             willClose: () => {
        //                                 $('.assigned-btn').prop('disabled',
        //                                     false);
        //                                 location.reload();
        //                             },
        //                         });

        //                     },
        //                     error: function(xhr) {
        //                         Swal.fire({
        //                             title: "Error!",
        //                             text: "Something went wrong. Please try again!",
        //                             icon: "error",
        //                             confirmButtonText: "OK"
        //                         });

        //                         $('.assigned-btn').prop('disabled', false);

        //                         console.log(xhr.responseText);
        //                     }
        //                 });
        //             }
        //         });
        //     });
        // });

        $(document).ready(function() {
            var latestSessionNo = $("#session_no").data("id"); // Default session_no

            // Jab bhi session_no span pe click ho, latest value update kar lo
            $(document).on("click", "#session_no", function(e) {
                e.preventDefault();
                latestSessionNo = $(this).data("id");
                console.log("Updated session_no:", latestSessionNo);
            });

            $('#transfer_offer_no').on('submit', function(e) {
                e.preventDefault();

                var examId = $("#exam_id").text();

                $.ajax({
                    url: "{{ route('time-table-exam-assign-student-room') }}",
                    type: "POST",
                    data: $(this).serialize() + "&session_no=" + latestSessionNo + "&exam_id=" +
                        examId,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    beforeSend: function() {
                        $('#loader').show(); // Loader start
                        $('.assigned-btn').prop('disabled', true);
                    },
                    success: function(response) {
                        Swal.fire({
                            title: "Room Assigned!",
                            text: response.message || 'Student Assigned Successfully.',
                            icon: "success",
                            // confirmButtonText: "OK",
                            timer: 2000,
                            timerProgressBar: true,
                            willClose: () => {
                                $('.assigned-btn').prop('disabled', false);
                                $('#loader').hide(); // Hide Loader

                                if (response.html) {
                                    $("#exam-render-content").html(response
                                        .html); // Refresh exam_render view
                                }
                            },
                        });
                    },
                    complete: function() {
                        $('#loader').hide(); // Loader hide after completion
                    },
                    error: function(xhr) {
                        Swal.fire({
                            title: "Error!",
                            text: "Something went wrong. Please try again!",
                            icon: "error",
                            confirmButtonText: "OK"
                        });

                        $('.assigned-btn').prop('disabled', false);
                        $('#loader').hide(); // Loader hide on error
                        console.log(xhr.responseText);
                    }
                });
            });

        });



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
        if (span && modal) {
            span.onclick = function() {
                modal.style.display = "none";
            }
        }

        // When the user clicks anywhere outside the modal, close it
        window.onclick = function(event) {
            if (event.target === modal) {
                modal.style.display = "none";
            }
        }
    </script>

@endsection
