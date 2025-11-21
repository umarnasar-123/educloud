@extends('layout.main')
@section('title', 'Online Paper Submission Schedule')

@section('main')

    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->

    <div class="container-fluid" style="background: white;margin-top: -10px;">
        <div class="row page-titles">
            <div class="col-md-5 align-self-center">
                <h4 class="text-themecolor">@yield('title')</h4>
            </div>
            <div class="col-md-7 align-self-center text-right">
                <div class="d-flex justify-content-end align-items-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">@yield('title')</li>
                    </ol>
                    <a href="{{ url('add/new/schedule') }}" class="btn btn-success  d-lg-block m-l-15">
                        <i class="fa fa-plus-circle"></i> Create New</a>
                </div>
            </div>
        </div>
    </div>
    <br>

    <div class="row">
        <div class="col-md-12">
            <div class="row">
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
        </div>
    </div>

    <div class="row">
        <div class="col-12">

            <div class="card card-body">
                <h4 class="card-title">@yield('title')
                </h4>
                <h6 style="color: #9a0c02;">
                    This page is used to schedule online paper submbission for different project & Faculties.

                    <br>If Project is null or Faculty is null then schedule will consier for all Project or Faculty.
                </h6>

                <div class="table-responsive m-t-40">

                    <form id="online_paper_submission">
                        @csrf
                        <table id="example23" class="display nowrap table table-hover table-striped table-bordered"
                            cellspacing="0" width="100%">
                            <thead class="bg-success text-white">
                                <tr>
                                    <th class="text-nowrap">S.No</th>
                                    <th class="text-nowrap">Project</th>
                                    <th class="text-nowrap">Faculty</th>
                                    <th class="text-nowrap">Offer Type</th>
                                    <th class="text-nowrap">Activity</th>
                                    <th class="text-nowrap">Submission Start From Date</th>
                                    <th class="text-nowrap">Submission Due Date</th>
                                    <th class="text-nowrap">Action</th>
                                </tr>
                            </thead>

                            <tbody>
                                {{-- @foreach ($offers as $key => $row)
                                    <tr>
                                        <input type="hidden" name="row_id" value="{{ $row->row_id }}">
                                        <td class="text-nowrap"><input type="text" name="s_no" class="form-control"
                                                value="{{ ++$key }}"></td>
                                        <td class="text-nowrap"><input type="text" name="project" class="form-control"
                                                value="{{ $row->project }}"></td>
                                        <td class="text-nowrap"><input type="text" name="faculty" class="form-control"
                                                value="{{ $row->faculty }}"></td>
                                        <td class="text-nowrap"><input type="text" name="offer_type" class="form-control"
                                                value="{{ $row->offer_type }}"></td>
                                        <td class="text-nowrap"><input type="text" name="activity" class="form-control"
                                                value="{{ $row->activity }}"></td>
                                        <td class="text-nowrap"><input type="text" name="submission_start_from_date"
                                                class="form-control"
                                                value="{{ date('d-M-Y', strtotime($row->submission_start_from_date)) }}">
                                        </td>
                                        <td class="text-nowrap"><input type="text" name="submission_due_date"
                                                class="form-control"
                                                value="{{ date('d-M-Y', strtotime($row->submission_due_date)) }}"></td>
                                        <td class="text-nowrap"><input type="submit" class="btn btn-clr"
                                                id="online_paper_sub" name="submit" value="Update"></td>
                                    </tr>
                                @endforeach --}}
                                @foreach ($offers as $key => $row)
                                    <tr>
                                        <form class="update-form"> {{-- Alag form har row ke liye --}}
                                            @csrf
                                            <input type="hidden" name="row_id" value="{{ $row->row_id }}">
                                            <td class="text-nowrap"><input type="text" name="s_no"
                                                    class="form-control" value="{{ ++$key }}" readonly>

                                                <input type="hidden" name="project" value="{{$row->project_id}}">
                                                <input type="hidden" name="faculty" value="{{$row->faculty_id}}">
                                            </td>
                                            <td class="text-nowrap"><input type="text" name="project_id"
                                                    class="form-control" value="{{ $row->project }}"></td>
                                            <td class="text-nowrap"><input type="text" name="faculty_id"
                                                    class="form-control" value="{{ $row->faculty }}"></td>
                                            <td class="text-nowrap"><input type="text" name="offer_type"
                                                    class="form-control" value="{{ $row->offer_type }}"></td>
                                            <td class="text-nowrap"><input type="text" name="activity"
                                                    class="form-control" value="{{ $row->activity }}"></td>
                                            <td class="text-nowrap"><input type="text" name="submission_start_from_date"
                                                    class="form-control"
                                                    value="{{ date('d-M-Y', strtotime($row->submission_start_from_date)) }}">
                                            </td>
                                            <td class="text-nowrap"><input type="text" name="submission_due_date"
                                                    class="form-control"
                                                    value="{{ date('d-M-Y', strtotime($row->submission_due_date)) }}"></td>
                                            <td class="text-nowrap">
                                                <button type="button" class="btn btn-clr online_paper_sub"
                                                    data-rowid="{{ $row->row_id }}">Update</button>
                                            </td>
                                        </form>
                                    </tr>
                                @endforeach

                            </tbody>
                        </table>
                    </form>

                </div>
            </div>

        </div>

    </div>

@endsection

<?php
$startdate = date('Y/m/d', strtotime('-20 days'));
$prevous = date('Y-m-', strtotime('-1 months', strtotime($startdate))) . '-21';
$end = date('Y-m', strtotime('-0 months', strtotime($startdate))) . '-20';

$todate = date('dd-mm-yy');

?>
@section('script')
    <script src="{{ asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('/public/assets/node_modules/popper/popper.min.js') }}"></script>
    <script src="{{ asset('/public/assets/node_modules/bootstrap/dist/js/bootstrap.min.js') }}"></script>

    <script src="{{ asset('public/assets/node_modules/popper/popper.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/bootstrap/dist/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/clockpicker/dist/jquery-clockpicker.min.js') }}"></script>

    <script src="{{ asset('public/assets/node_modules/icheck/icheck.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/icheck/icheck.init.js') }}"></script>

    <script src="{{ asset('public/assets/node_modules/moment/moment.js') }}"></script>
    <script
        src="{{ asset('public/assets/node_modules/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js') }}">
    </script>
    <!-- Clock Plugin JavaScript -->
    <script src="{{ asset('public/assets/node_modules/clockpicker/dist/jquery-clockpicker.min.js') }}"></script>

    <!-- Date Picker Plugin JavaScript -->
    <script src="{{ asset('public/assets/node_modules/bootstrap-datepicker/bootstrap-datepicker.min.js') }}"></script>
    <!-- Date range Plugin JavaScript -->
    <script src="{{ asset('public/assets/node_modules/timepicker/bootstrap-timepicker.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/bootstrap-daterangepicker/daterangepicker.js') }}"></script>

    <!-- start - This is for export functionality only -->
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>
    <!-- end - This is for export functionality only -->

    <script>
        $(document).ready(function() {
            $(document).on('click', '.online_paper_sub', function(e) {
                e.preventDefault();

                var button = $(this);
                var form = button.closest('tr'); // Sirf usi row ka form select hoga
                //var formData = form.serialize(); // Sirf usi row ka data AJAX ke liye collect hoga
                var formData = form.find('input').serialize();


                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                            'content') // CSRF Token include karna
                    }
                });
                // SweetAlert Confirmation
                Swal.fire({
                    title: "Are you sure?",
                    text: "Do you really want to update this Online Paper Submission Schedule?",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "Yes, update it!"
                }).then((result) => {
                    if (result.isConfirmed) {
                        // AJAX Request
                        $.ajax({
                            url: "{{ route('update-new-schedule') }}",
                            type: "POST",
                            data: formData,
                            success: function(response) {
                                if (response.success) {
                                    Swal.fire({
                                        title: "Updated!",
                                        text: "Schedule updated successfully!",
                                        icon: "success",
                                        timer: 2000,
                                        showConfirmButton: false
                                    }).then(() => {
                                        location
                                            .reload(); // Page reload optional hai
                                    });
                                } else {
                                    Swal.fire("Error!", response.message, "error");
                                }
                            },
                            error: function(xhr) {
                                Swal.fire("Error!", "Something went wrong!", "error");
                                console.log(xhr.responseText);
                            }
                        });
                    }
                });
            });
        });

        // MAterial Date picker
        $('#mdate').bootstrapMaterialDatePicker({
            weekStart: 0,
            time: false
        });

        $('#date-format').bootstrapMaterialDatePicker({
            format: 'dddd DD MMMM YYYY - HH:mm'
        });

        $('#min-date').bootstrapMaterialDatePicker({
            format: 'DD/MM/YYYY HH:mm',
            minDate: new Date()
        });

        $(document).ready(function() {
            $('#example23').DataTable({
                responsive: true,
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });

            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass(
                'btn btn-primary mr-1');
        });

        $(document).ready(function() {
            {{-- $(".singledate1").datepicker({ --}}
            {{--    dateFormat: 'dd-mm-yy', --}}

            {{-- }).datepicker("setDate", '<?= $prevous ?>'); --}}

            {{-- $( ".singledate2" ).datepicker({ dateFormat: 'dd-mm-yy' }).datepicker("setDate", '<?= date('d-m-Y') ?>'); --}}

            $('.singledate1').daterangepicker({
                singleDatePicker: true,
                showDropdowns: true,
                dateFormat: 'mm/dd/yy'
            });

            $('.singledate2').daterangepicker({
                singleDatePicker: true,
                showDropdowns: true
            });

            $('.clockpicker').clockpicker({
                donetext: 'Done',
            }).find('input').change(function() {
                console.log(this.value);
            });

        });

        // $("#btn_loading").on('click',function (){
        //
        //     alert('loading');
        //     $("#summarize_loding").submit();
        //     $("#loading_2").show();
        //
        // })
    </script>

@endsection
