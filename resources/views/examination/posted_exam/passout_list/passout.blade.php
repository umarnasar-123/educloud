@extends('layout.main')
@section('title', 'Passout List')

@section('main')
    <style>
        .table-container {
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        table{
            zoom: 80%;
        }

        .nav-tabs .nav-link {
            color: #0056b3;
        }

        .nav-tabs .nav-link.active {
            background-color: #0056b3;
            color: white;
        }

        th,
        td {
            text-align: center;
            vertical-align: middle;
        }
    </style>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>

    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="container-fluid" style="background: white;margin-top: -10px;">
        <div class="row page-titles">
            <div class="col-md-5 align-self-center">
                <h4 class="text-themecolor" style="color: darkgreen;"><b>Passout List</b></h4>
            </div>
            <div class="col-md-7 align-self-center text-right">
                <div class="d-flex justify-content-end align-items-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">Passout List</li>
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
    <div class="row" style="margin-top: 0.5rem;">
        <div class="col-12">
            <div class="card">
                <div class="card-body" style="background: white; border-radius: 200px">
                    <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
                        <tbody>
                            <tr style="border-bottom: 1px solid #CCC;">
                                <td style="text-align: left;">
                                    <span style="text-align: justify;color: maroon;margin-top: -5px;">This page is used to
                                        view and download Passout List.</span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    {{-- Student Info Form --}}
                    <form action="{{ route('passout-list') }}" method="get">
                        @csrf
                        <div class="row align-items-end mt-3">
                            <div class="col-lg-3 col-md-6">
                                <div class="form-group">
                                    <label>Project <span class="text-danger">*</span></label>
                                    <select class="custom-select form-control select2" required name="project_id"
                                        id="project_id">
                                        <option value="">--- Choose Project ---</option>
                                        @foreach ($projects_list as $projects)
                                            <option value="{{ $projects->project_id }}"
                                                @if ($projects->project_id == $project_id_input) selected @endif>
                                                {{ $projects->project }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <div id="searchError" class="text-danger small mt-1"></div>
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-6">
                                <div class="form-group">
                                    <label>Faculty <span class="text-danger">*</span></label>
                                    <select class="custom-select form-control select2" required name="faculty_id"
                                        id="faculty_id">
                                        <option value="">--- Select Faculty ---</option>
                                        @foreach ($faculty as $faculty)
                                            <option value="{{ $faculty->faculty_id }}"
                                                @if ($faculty->faculty_id == $faculty_id_input) selected @endif>
                                                {{ $faculty->faculty }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-6">
                                <div class="form-group">
                                    <label>Program</label>
                                    <select class="custom-select form-control select2" name="program" id="program_id">
                                        <option value="">--- Select Program ---</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-6">
                                <div class="form-group">
                                    <label>Class Code</label>
                                    <select class="custom-select form-control select2" name="class_code" id="class_code_id">
                                        <option value="">--- Select Semester ---</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-lg-2 col-md-6">
                                <button type="submit" name="submitbtn" value="submitbtn" class="btn btn-primary btn-block">
                                    <i class="fas fa-search"></i> Search
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid p-0 mt-5">
        <div class="table-container">
            <ul class="nav nav-tabs" id="studentTabs">
                <li class="nav-item">
                    <a class="nav-link active" id="passout-tab" data-bs-toggle="tab" href="#passout" role="tab">Passout Students</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="not-passout-tab" data-bs-toggle="tab" href="#not-passout" role="tab">Not Yet Passout</a>
                </li>
            </ul>
    
            <div class="tab-content mt-3">
                <!-- Passout Students Table -->
                <div class="tab-pane fade show active" id="passout" role="tabpanel">
                    <table class="table table-bordered table-striped" id="passoutTable">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Reg No</th>
                                <th>Student Name</th>
                                <th>Father Name</th>
                                <th>Cell No</th>
                                <th>Min CrHrs</th>
                                <th>Pass CrHrs</th>
                                <th>Exam Date</th>
                                <th>No of Subjects</th>
                                <th>Obtained Marks</th>
                                <th>Total Marks</th>
                                <th>CGPA</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($passoutStudents as $student)
                            <tr>
                                <td>{{ $student->student_id }}</td>
                                <td>{{ $student->reg_no }}</td>
                                <td>{{ $student->name }}</td>
                                <td>{{ $student->fname }}</td>
                                <td>{{ $student->cell_no }}</td>
                                <td>{{ $student->min_credit_hrs }}</td>
                                <td>{{ $student->pass_credit_hrs }}</td>
                                <td>{{ $student->exam_date }}</td>
                                <td>{{ $student->no_of_subjects }}</td>
                                <td>{{ $student->obtained_marks }}</td>
                                <td>{{ $student->total_marks }}</td>
                                <td>{{ $student->cgpa }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="table-dark">
                            <tr>
                                <th colspan="12" class="text-start" style="padding: 4px;">
                                    <button class="btn btn-info" onclick="exportToExcel('passoutTable', 'Passout_Students')">Export To Excel</button>
                                </th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
    
                <!-- Not Yet Passout Students Table -->
                <div class="tab-pane fade" id="not-passout" role="tabpanel">
                    <table class="table table-bordered table-striped" id="notPassoutTable">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Reg No</th>
                                <th>Student Name</th>
                                <th>Father Name</th>
                                <th>Cell No</th>
                                <th>Min CrHrs</th>
                                <th>Pass CrHrs</th>
                                <th>Exam Date</th>
                                <th>No of Subjects</th>
                                <th>Obtained Marks</th>
                                <th>Total Marks</th>
                                <th>CGPA</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($NotYetPassoutStudents as $student)
                            <tr>
                                <td>{{ $student->student_id }}</td>
                                <td>{{ $student->reg_no }}</td>
                                <td>{{ $student->name }}</td>
                                <td>{{ $student->fname }}</td>
                                <td>{{ $student->cell_no }}</td>
                                <td>{{ $student->min_credit_hrs }}</td>
                                <td>{{ $student->pass_credit_hrs }}</td>
                                <td>{{ $student->exam_date }}</td>
                                <td>{{ $student->no_of_subjects }}</td>
                                <td>{{ $student->obtained_marks }}</td>
                                <td>{{ $student->total_marks }}</td>
                                <td>{{ $student->cgpa }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="table-dark">
                            <tr>
                                <th colspan="12" class="text-start" style="padding: 4px;">
                                    <button class="btn btn-info" onclick="exportToExcel('notPassoutTable', 'Not_Passout_Students')">Export To Excel</button>
                                </th>
                            </tr>
                        </tfoot>
                    </table>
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

//dd($todate);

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
        function exportToExcel(tableId, fileName) {
            let table = document.getElementById(tableId);
            let wb = XLSX.utils.book_new();
            let ws = XLSX.utils.table_to_sheet(table);
    
            // Set column widths
            let colWidths = [];
            let headers = table.querySelectorAll("thead th");
            headers.forEach((th) => colWidths.push({ wch: th.innerText.length + 5 }));
            ws["!cols"] = colWidths;
    
            XLSX.utils.book_append_sheet(wb, ws, "Sheet1");
            XLSX.writeFile(wb, fileName + ".xlsx");
        }
    </script>
    <script>
        $(document).ready(function() {
            $('.nav-link').on('click', function(e) {
                e.preventDefault();

                $('.nav-link').removeClass('active');

                $(this).addClass('active');

                $('.tab-pane').removeClass('show active');

                var target = $(this).attr('href');
                $(target).addClass('show active');
            });
        });

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        // Fetch departments based on faculty selection
        $("#program_id").on('change', function() {


            let project_id = $('#project_id').val();
            let program_id = $(this).val();

            $.ajax({
                type: "POST",
                url: "{{ route('prn-att-classcode-input') }}",
                data: {
                    // offer_btn: offer_btn,
                    project_id: project_id,
                    program_id: program_id
                },

                success: function(data) {
                    $("#class_code_id").html(data);
                }
            });
        });
        // Fetch programs based on department selection
        $("#faculty_id").on('change', function() {
            let faculty_id = $('#faculty_id').val();
            let passout = "passout";
            // alert(dept_id);
            $.ajax({
                type: "POST",
                url: "{{ route('prn-att-prgm-input') }}",
                data: {
                    faculty_id: faculty_id,
                    passout: passout
                },
                success: function(data) {
                    $("#program_id").html(data);
                }
            });
        });
    </script>
@endsection
