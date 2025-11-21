@extends('layout.main')
@section('title', 'Unregistered Students List')

@section('main')

    <style>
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
            border-top: 10px solid #00c282;
            border-radius: 50%;
            width: 80px;
            height: 80px;
            animation: spin 2s linear infinite;
        }

        .card {
            border: 1px solid #00c282;
            font: message-box;
            box-shadow: 0 0 5px #00c282;
        }

        .register-list a.nav-link.active {
            border: 1px solid #343a40;
            border-bottom: 2px solid white;
            background-color: #343a40 !important;
            color: white !important;
            padding: 15px !important;
            font-size: 16px;
            font-weight: 900;
            transition: 2s;
        }

        .register-list a.nav-link {
            color: #00c282 !important;
            padding: 15px !important;
            font-size: 16px;
            font-weight: 900;
            transition: 2s;
        }

        .register-list a.nav-link:hover {
            color: #fff;
            background-color: #343a40;
            border: 1px solid #343a40;
            transition: 2s;
            font-size: 16px;
            font-weight: 900;
            box-shadow: 0 5px 10px rgb(0 194 146);
        }

        .semesterBadge {
            float: left !important;
            color: #fff !important;
            background: #f5821e !important;
            padding: 0px 20px 0px 4px !important;
            margin-top: 0px !important;
            position: relative !important;
        }

        .semesterBadge:after {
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

    <div class="container-fluid" style="background: white;margin-top: -10px;">
        <div class="row page-titles">
            <div class="col-md-5 align-self-center">
                <h4 class="text-themecolor" style="color: darkgreen;"><b>@yield('title')</b></h4>
            </div>
            <div class="col-md-7 align-self-center text-right">
                <div class="d-flex justify-content-end align-items-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">@yield('title')</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <br>

    <div class="row">
        <div class="col-md-12">

            <div class="card">
                <div class="card-body">
                    <ol style="text-justify: auto;font-weight: 600;color: #800000">
                        <li>
                            This page is used to view and download list of student not registered yet in particular
                            semester.
                        </li>
                    </ol>

                    <div class="row">

                        <div class="col-md-12">

                            <form action="{{ route('reg-std-list-data-post') }}" id=""
                                class="validation-wizard wizard-circle" method="get" enctype="multipart/form-data">
                                @csrf

                                <div class="row">

                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="exampleInputEmail1">Offer Type</label>
                                            <select class="custom-select form-control select2" required name="offer_type"
                                                id="offer_type_id">
                                                <option value="">--- Choose Offer Type ---</option>
                                                @foreach ($offer_type as $offer)
                                                    <option value="{{ $offer->a }}">{{ $offer->a }}</option>
                                                @endforeach
                                            </select>
                                            <div id="searchError" class="alert-danger"></div>
                                        </div>
                                    </div>

                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label>Project </label>
                                            <select class="custom-select form-control select2" required name="project_id"
                                                id="project_id">
                                                <option value="">--- Choose Project ---</option>
                                                @foreach ($projects_list as $projects)
                                                    <option value="{{ $projects->project_id }}">{{ $projects->project }}
                                                    </option>
                                                @endforeach

                                            </select>
                                            {{--                                    <input type="text" style="min-width: 300px;" class="form-control" name="treatment_name" id="treatment_name' + "/> --}}
                                            <div id="searchError" class="alert-danger"></div>
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="exampleInputEmail1">Faculty</label>
                                            <select class="custom-select form-control select2" required name="faculty_id"
                                                id="faculty_id">
                                                <option value=" ">--- Select Faculty ---</option>
                                                @foreach ($faculty as $faculty)
                                                    <option value="{{ $faculty->faculty_id }}">{{ $faculty->faculty }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Department</label>
                                            <select class="custom-select form-control select2" name="dept"
                                                id="dept_data">
                                                <option value=" ">--- Select Department ---</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label>Offered Programs</label>
                                            <select class="custom-select form-control select2" name="offered_prg"
                                                id="offer_programs_data">
                                                <option value=" ">--- Select Offered Programs ---</option>
                                            </select>
                                        </div>
                                    </div>

                                    {{--                                        <div class="col-md-1 m-t-30"> --}}
                                    {{--                                            <input type="submit" id="search" value="Search" class="btn btn-success"> --}}
                                    {{--                                        </div> --}}
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row-md-12" style="background-color: white;">
        <div class="card register-list">
            <div class="card-body">
                {{--            <h4 class="card-title">Approved List</h4> --}}

                <ul class="nav nav-tabs customtab2" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" data-toggle="tab" href="#unregi_std_list" role="tab"
                            aria-selected="true"><span class="hidden-sm-up"></span> <span
                                class="hidden-xs-down">@yield('title')</span>
                        </a>
                    </li>
                    <li class="nav-item"> <a class="nav-link " data-toggle="tab" href="#unregi_summary" role="tab"
                            aria-selected="false"><span class="hidden-sm-up"></span> <span
                                class="hidden-xs-down">Unregistered
                                Summary</span>
                        </a>
                    </li>
                </ul>

                <div class="tab-content">

                    <div class="tab-pane active " id="unregi_std_list" role="tabpanel">
                        <h3 class="p-t-10">@yield('title')</h3>
                        <div class="col-md-12">
                            <button type="button" id="export_button_faculty" class="btn btn-clr mt-3">
                                Export Unregistered Students List
                            </button>
                        </div>
                        <div class="table-responsive m-t-40" id="faculty_wise">
                            <table id="example23"
                                class="display nowrap table table-hover table-striped table-bordered color-table"
                                cellspacing="0" width="100%">
                                <thead class="bg-success text-white">
                                    <tr>
                                        <th>Class Code</th>
                                        <th>Student Id</th>
                                        <th>Student Name</th>
                                        <th>Freeze Status</th>
                                        <th>Cell No</th>
                                        <th>Phone No</th>
                                    </tr>
                                </thead>
                                <tbody id="unregistered_students_list">
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="tab-pane " id="unregi_summary" role="tabpanel">
                        <div class="p-t-10">
                            <h3>Unregistered Summary</h3>
                            <div class="col-md-2">
                                <button type="button" id="export_button_un_registered_summary" class="btn btn-clr mt-3">
                                    Export Unregistered Summary
                                </button>
                            </div>
                            <div class="table-responsive m-t-40" id="un_registered_summary">
                                <table id="example231"
                                    class="display nowrap table table-hover table-striped table-bordered color-table"
                                    cellspacing="0" width="100%">
                                    <thead class="bg-success text-white">
                                        <tr>
                                            <th>Sem</th>
                                            <th>Class Code</th>
                                            <th>Active In Bath</th>
                                            <th>Registered</th>
                                            <th>Unregistered</th>
                                        </tr>
                                    </thead>
                                    <tbody id="unregistered_summary">
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')

    <script src="{{ asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script>

    <!-- start - This is for export functionality only -->
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>
    <script type="text/javascript" src="https://unpkg.com/xlsx@0.15.1/dist/xlsx.full.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#example23aaaa').DataTable({
                dom: 'Bfrtip',
                order: [
                    [0, 'desc']
                ],
                responsive: true,
                searching: false,
                // paging:true,
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });

            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass(
                'btn btn-primary mr-1');

            $('#example231aaaa').DataTable({
                dom: 'Bfrtip',
                order: [
                    [0, 'desc']
                ],
                responsive: true,
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });

            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass(
                'btn btn-primary mr-1');
        });

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $("#faculty_id").on('change', function() {

            let faculty_id = $('#faculty_id').val();

            $.ajax({
                type: "POST",
                url: '{{ route('unreg-std-list-dept-post') }}',
                data: {
                    faculty_id: faculty_id
                },
                success: function(data) {
                    $("#dept_data").html(data);
                }
            });
        });

        $("#dept_data").on('change', function() {
            let project_id = $('#project_id').val();
            let offer_type_id = $('#offer_type_id').val();

            $.ajax({
                type: "POST",
                url: '{{ route('offer-prg-post') }}',
                data: {
                    project_id: project_id,
                    offer_type_id: offer_type_id,
                },
                success: function(data) {
                    $("#offer_programs_data").html(data);
                }
            });
        });

        $("#offer_programs_data").on('change', function() {
            $("#loader").show();

            let project_id = $('#project_id').val();
            let offer_type_id = $('#offer_type_id').val();
            let offer_prog_id = $('#offer_programs_data').val();

            $.ajax({
                type: "POST",
                url: '{{ route('unreg-std-post') }}',
                data: {
                    project_id: project_id,
                    offer_type_id: offer_type_id,
                    offer_prog_id: offer_prog_id
                },
                success: function(data) {
                    $("#unregistered_students_list").html(data.unreg_std_list);
                    $("#unregistered_summary").html(data.unreg_summary_list);
                    $("#loader").hide();
                }
            });
        });
    </script>

    <script>
        function html_table_to_excel4(type) {
            var data = document.getElementById('faculty_wise');

            var file = XLSX.utils.table_to_book(data, {
                sheet: "sheet1"
            });

            XLSX.write(file, {
                bookType: type,
                bookSST: true,
                type: 'base64'
            });

            XLSX.writeFile(file, 'Unregistered Student List.' + type);
        }

        const export_button4 = document.getElementById('export_button_faculty');

        export_button4.addEventListener('click', () => {
            html_table_to_excel4('xlsx');
        });

        function un_registered_summary(type) {
            var data = document.getElementById('un_registered_summary');

            var file = XLSX.utils.table_to_book(data, {
                sheet: "sheet1"
            });

            XLSX.write(file, {
                bookType: type,
                bookSST: true,
                type: 'base64'
            });

            XLSX.writeFile(file, 'Unregistered Student Summary.' + type);
        }

        const export_button41 = document.getElementById('export_button_un_registered_summary');

        export_button41.addEventListener('click', () => {
            un_registered_summary('xlsx');
        });
    </script>

@endsection
