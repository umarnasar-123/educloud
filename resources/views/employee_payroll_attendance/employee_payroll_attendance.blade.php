@extends('layout.main')
@section('title', 'Employee Payroll Attendance')

@section('main')

    <style>
        table thead tr th {
            background: #333f4f;
            color: #fff;
            position: sticky;
            top: 0;
            z-index: 1;
        }

        tbody tr td {
            border: 2px solid #333F4F !important;
        }

        .Btn:hover {
            box-shadow: 0 3px 12px 0 #333F4F;
            transition: all 2s ease;
            font-weight: 600;
            background: #fff;
            color: #333F4F;
        }

        .Btn {
            background: #333F4F;
        }

        .formbold-btn:hover {
            box-shadow: 0px 3px 8px rgba(0, 0, 0, 0.05);
        }

        .emp_img:hover {
            transform: scale(1.5);
            box-shadow: 0 8px 34px 6px #008000 !important;
            transition: .3s ease-in !important;
        }

        .hod_img:hover {
            transform: scale(1.5);
            box-shadow: 0 8px 34px 6px #008000 !important;
            transition: .3s ease-in !important;
        }

        label {
            font-weight: 600 !important;
        }

        .btn-clr {
            background-color: #00C292;
            color: #fff;
            transition: all 2s ease;
        }

        .btn-clr:hover {
            color: #333f4f;
            background: #fff;
            border: 1px solid #333f4f;
            transition: all 2s ease;
            -webkit-transition-duration: 0.4s;
            transition-duration: 0.4s;
            box-shadow: 0 12px 16px 0 #00C292, 0 17px 50px 0 #00C292;
        }

        .btn-facebook:hover {
            color: #333f4f;
            background: #fff;
            border: 1px solid rgba(59 89 152);
            transition: 0.8s;
            -webkit-transition-duration: 0.4s;
            transition-duration: 0.4s;
            box-shadow: 0 12px 16px 0 rgba(59 89 152), 0 17px 50px 0 rgba(59 89 152);
        }

        .btn-linkedin:hover {
            color: #333f4f;
            background: #fff;
            border: 1px solid rgba(0 123 182);
            transition: 0.8s;
            -webkit-transition-duration: 0.4s;
            transition-duration: 0.4s;
            box-shadow: 0 12px 16px 0 rgba(0 123 182), 0 17px 50px 0 rgba(0 123 182);
        }

        .card1:hover {
            box-shadow: 0 5px 10px rgb(0 194 146);
            transition: 2s;
        }

        .showloader {
            display: block !important;
        }

        .loader-container2 {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 9999;
        }

        .loader2 {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            border: 10px solid #f3f3f3;
            border-top: 10px solid #00C292;
            border-radius: 50%;
            width: 80px;
            height: 80px;
            animation: spin 2s linear infinite;
            box-shadow: 0 5px 10px rgb(0 194 146);
            transition: 2s;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }
    </style>

    <div id="loader" class="loader-container2">
        <div class="loader2"></div>
    </div>

    <div class="row page-titles">

        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">@yield('title')</h4>
        </div>

        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">HR</a></li>
                    <li class="breadcrumb-item"><a href="#">@yield('title')</a></li>

                </ol>
            </div>
        </div>

    </div>

    <div class="row">

        <div class="col-lg-12 ">
            @if (session()->has('status'))
                <div class="alert alert-success">
                    {{ session()->get('status') }}
                </div>
            @endif

            <div class="card">
                <div class="card-body">
                    <form id="employeePayrollAttendanceForm" method="POST"
                        action="{{ route('employeePayrollAttendanceRun') }}" class="form pt-3" autocomplete="off">
                        @csrf
                        <meta name="csrf-token" content="{{ csrf_token() }}">

                        <div class="row mb-2 align-items-center border pt-0 py-2 rounded"
                            style="border-bottom: 10px solid #343A40 !important;">
                            <div class="col-md-12">
                                <h6 class="mb-2 border-bottom py-3 px-2 mt-0 text-white rounded-top"
                                    style="background-color: #343A40;">@yield('title')</h6>
                            </div>

                            <div class="align-items-sm-baseline m-1 row">
                                <!-- From Date Field -->
                                <div class="col-md-4">
                                    <div class="form-group d-inline-block">
                                        <label for="from_date">From Date</label>
                                        <div class="input-group mb-3">
                                            <input type="text" class="form-control date" name="from_date" id="from_date"
                                                placeholder="YYYY-MM-DD" required>
                                        </div>
                                    </div>
                                </div>

                                <!-- To Date Field -->
                                <div class="col-md-4">
                                    <div class="form-group d-inline-block">
                                        <label for="to_date">To Date</label>
                                        <div class="input-group mb-3">
                                            <input type="text" class="form-control date" name="to_date" id="to_date"
                                                placeholder="YYYY-MM-DD" required>
                                        </div>
                                    </div>
                                </div>

                                <!-- Submit Button -->
                                <div class="col-md-4">
                                    <div class="form-group d-inline-block">
                                        <div class="form-group">
                                            <button type="submit" id="save" class="btn btn-clr">Payroll Run</button>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('script')
    <script src="{{ asset('assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script>

    <!-- start - This is for export functionality only -->
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="http://localhost:8080/public/assets/node_modules/bootstrap-daterangepicker/daterangepicker.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        //-----------------------------------------------------------------------

        $(document).ready(function() {

            // Set Toastr options here
            toastr.options = {
                "closeButton": true,
                "progressBar": true,
                "positionClass": "toast-top-right mt-50",
                "timeOut": "20000"

                // "debug": false,
                // "positionClass": "toast-top-right mt-50",
                // "onclick": null,
                // "fadeIn": 300,
                // "fadeOut": 1000,
                // "timeOut": 10000,
                // "extendedTimeOut": 1000
            };

            $('#employeePayrollAttendanceForm').on('submit', function(event) {
                event.preventDefault();

                // Show a confirmation alert using SweetAlert
                Swal.fire({
                    title: 'Are you sure?',
                    text: "Do you want to Run Employee Payroll Attendance ?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, submit it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Show the loader
                        $('#loader').show();

                        // $.ajaxSetup({
                        //     headers: {
                        //         'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        //     }
                        // });

                        $.ajax({
                            url: $(this).attr('action'),
                            type: 'POST',
                            data: $(this).serialize(),
                            success: function(response) {
                                // Loader ko hide karein
                                $('#loader').hide();

                                // Response success hai to action karein
                                if (response.success) {
                                    Swal.fire('Success!', response.message, 'success');
                                    $('#employeePayrollAttendanceForm')[0].reset();
                                } else {
                                    toastr.error('An error occurred: ' + response
                                        .message);
                                }
                            },
                            error: function(xhr, status, error) {
                                // Loader ko hide karein
                                $('#loader').hide();

                                // Error alert show karein
                                Swal.fire('Error!', 'An error occurred: ' + (xhr
                                    .responseText || error), 'error');
                            }
                        });
                    }
                });
            });


            $(".date").datepicker({
                dateFormat: "d-M-y",
                changeMonth: true, // Allow month selection
                changeYear: true, // Allow year selection
            });
        });
    </script>

@endsection
