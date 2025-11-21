@extends('layout.main')
@section('title', 'Lock Financial')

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

        /* .button.swal2-confirm.swal2-styled {
                    background-color: #00c292;
                    color: #fff;
                }

                .button.swal2-confirm.swal2-styled:hover {
                    color: #00c292;
                    background: #fff;
                    border: 1px solid #00c292;
                    transition: 2s;
                    box-shadow: 0 5px 10px rgb(0 194 146);
                    -webkit-transition-duration: 0.4s;
                    transition-duration: 0.4s;
                } */

        .btn-clr {
            background-color: #00c292;
            color: #fff;
        }

        .btn-clr:hover {
            color: #00c292;
            background: #fff;
            border: 1px solid #00c292;
            transition: 2s;
            box-shadow: 0 5px 10px rgb(0 194 146);
            -webkit-transition-duration: 0.4s;
            transition-duration: 0.4s;
        }

        .box-shadow {
            box-shadow: 0 20px 20px #fff;
            transition: 2s;
        }

        .box-shadow:hover {
            box-shadow: 0 5px 10px rgb(0 194 146);
            transition: 2s;
        }

        .form-control:hover {
            border: 2px solid #00c292;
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

        .swal2-popup.swal2-modal.swal2-icon-error.swal2-show {
            border: 4px solid #00c292;
            box-shadow: 0 8px 34px 6px #008000 !important;
        }

        .card {
            border: 1px solid #00c282;
            font: message-box;
            box-shadow: 0 0 5px #00c282;
        }
    </style>

    <div class="row page-titles">

        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">@yield('title')</h4>
        </div>

        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Finance</a></li>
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
                    <h4 style="color: #00c292" class="card-title">@yield('title')</h4>

                    <form id="lock_financial_year" class="form pt-3">
                        @CSRF

                        <div class="row " style="align-items: end;">

                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>Lock Date</label>
                                    <div class="input-group mb-3">
                                        {{-- <input type="date" class="form-control font-medium date" name="lock_date"
                                            id="lock_date" placeholder="Lock Date"> --}}
                                        <input type="date" class="form-control" name="lock_date" id="lock_date"
                                            value="{{ date('Y-m-d', strtotime($lockFinancialYearForm->lock_date)) }}">
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-2">
                                <div class="form-group">
                                    <button id="save" type="submit" class="btn btn-clr">Locked</button>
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

    <!-- Include Flatpickr CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

    <!-- Include Flatpickr JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>


    <script>
        $("#save").click(function(e) {
            e.preventDefault();

            // Validate the date input
            let lockDate = $("#lock_date").val();
            if (!lockDate) {
                // Show error message
                swal.fire('Error', 'Select Financial Lock Date', 'error');
                return; // Stop form submission
            }

            let formData = new FormData($("#lock_financial_year")[0]);
            let url = "{{ route('lockFinancialYear.submit') }}";

            $.ajax({
                type: "POST",
                url: url,
                data: formData,
                processData: false,
                contentType: false,
                beforeSend: function() {
                    $('.loader').show();
                },
                complete: function() {
                    $('.loader').hide();
                },
                success: function(data) {
                    if (!data.status) {
                        swal.fire('Error', data.message.join ? data.message.join('\n') : data.message,
                            'error');
                    } else {
                        swal.fire('Success', data.message, 'success');
                    }
                },
                error: function(jqXHR) {
                    let errors = jqXHR.responseJSON?.message || 'An error occurred.';
                    swal.fire('Error', errors, 'error');
                }
            });
        });


        //-----------------------------------------------------------------------
    </script>

@endsection
