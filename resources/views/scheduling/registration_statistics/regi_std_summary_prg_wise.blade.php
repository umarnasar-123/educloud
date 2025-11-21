@extends('layout.main')
@section('title', 'Registered Students Summary Program Wise')

@section('main')
    <style>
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
            border: 4px solid #f3f3f3;
            border-top: 4px solid #3498db;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            animation: spin 2s linear infinite;
        }

        .card {
            border: 1px solid #00c282;
            font: message-box;
            box-shadow: 0 0 5px #00c282
        }

        .bestSellerRgt {
            float: left !important;
            color: #fff !important;
            background: #f5821e !important;
            padding: 0px 20px 0px 4px !important;
            margin-top: 0px !important;
            position: relative !important;
        }

        .bestSellerRgt:after {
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

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">@yield('title')</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active">@yield('title')</li>
                </ol>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">

            <div class="card">
                <div class="card-body">
                    <ol style="text-justify: auto;font-weight: 600;color: #800000">
                        <li>
                            This page is used to view and download Summary of students registered in particular semester.
                        </li>
                    </ol>
                    <div class="row">

                        <div class="col-md-12">

                            <form action="#" id="" class="validation-wizard wizard-circle" method="post"
                                enctype="multipart/form-data">
                                @csrf

                                <div class="row">

                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label>Search Offer Type</label>
                                            <select class="custom-select form-control select2" id="offer_type_id" required
                                                name="offer_type">
                                                <option value="">--- Choose Offer Type ---</option>
                                                @foreach ($offer_type as $offer)
                                                    <option value="{{ $offer->a }}">{{ $offer->a }}</option>
                                                @endforeach
                                            </select>
                                            <div id="searchError" class="alert-danger"></div>
                                        </div>
                                    </div>

                                    <div class="col-md-3">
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

                                    {{-- <div class="col-md-3"> --}}
                                    {{-- <div class="form-group"> --}}
                                    {{-- <label>Department</label> --}}

                                    {{-- <select class="custom-select form-control select2"  name="dept" id="dept_data"> --}}
                                    {{-- <option value=" ">- Select -</option> --}}
                                    {{-- </select> --}}
                                    {{-- </div> --}}
                                    {{-- </div> --}}

                                    {{-- <div class="col-md-1 m-t-30"> --}}
                                    {{-- <input type="submit" id="search" value="Search" class="btn btn-success"> --}}
                                    {{-- </div> --}}
                                </div>

                                <div class="row">
                                    <div class="col-md-2">
                                        <button type="button" id="export_button"
                                            class="btn btn-success btn-sm buttons-excel">
                                            Export Excel
                                        </button>
                                    </div>

                                    <div class="col-md-2">
                                        <button type="button" id="pdf_button" class="btn btn-info btn-sm buttons-pdf">
                                            Export PDF
                                        </button>
                                    </div>

                                    {{-- <div class="col-md-2">
                                        <button type="button" id="print_button" class="btn btn-success btn-sm">Export
                                            PDF</button>
                                    </div> --}}
                                </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="row" style="background-color: white;">
            <div class="col-md-6">
                <hr>
                <div class="table-responsive m-t-40">
                    <table id="example23" class="display nowrap table table-hover table-striped table-bordered"
                        cellspacing="0" width="100%">
                        <thead>
                            <tr>
                                <th>Faculty</th>
                                <th>No Of Registered</th>
                                <th>Program</th>
                            </tr>
                        </thead>
                        <tbody id="std_summary_table">
                            {{-- <tr> --}}
                            {{-- <td>vv</td> --}}
                            {{-- <td>  vv</td> --}}
                            {{-- <td> vv</td> --}}
                            {{-- </tr> --}}
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="col-md-6">
                <hr>
                <div class="table-responsive m-t-40">
                    <table id="summary" class="display nowrap table table-hover table-striped table-bordered"
                        cellspacing="0" width="100%">
                        <thead>
                            <tr aria-colspan="2">
                                <th style="font-weight: 900;">Registered Students In Last Semester</th>
                            </tr>
                        </thead>
                        <tbody id="last_semester">
                        </tbody>
                    </table>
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
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.4.0/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>


    <script>
        $(document).ready(function() {
            $('#example23').DataTable({
                dom: 'Bfrtip',
                order: [
                    [0, 'desc']
                ],
                responsive: true,
                buttons: [

                ]
            });

            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass(
                'btn btn-primary mr-1');

            $('#summary').DataTable({
                dom: 'Bfrtip',
                order: [
                    [0, 'desc']
                ],
                responsive: true,
                buttons: [

                ]
            });

            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass(
                'btn btn-primary mr-1');

            $('#project_id').prop('disabled', true);
            $('#faculty_id').prop('disabled', true);

        });

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $("#offer_type_id").on('change', function() {
            $('#project_id').prop('disabled', false);
            student_summary();
        });

        $("#project_id").on('change', function() {
            $('#faculty_id').prop('disabled', false);
            student_summary();
        });

        $("#faculty_id").on('change', function() {
            student_summary();
        });

        function student_summary() {
            $('#loader').show();
            let offer_type_id = $('#offer_type_id').val();
            let project_id = $('#project_id').val();
            let faculty_id = $('#faculty_id').val();
            $.ajax({
                type: "POST",
                url: '{{ route('reg-std-summary-post') }}',
                data: {
                    offer_type_id: offer_type_id,
                    project_id: project_id,
                    faculty_id: faculty_id
                },

                success: function(data) {
                    $("#std_summary_table").html(data.data);
                    $("#last_semester").html(data.last_sem_std);
                    $('#loader').hide();
                }
            });
        }

        function html_table_to_excel(type) {
            var data = document.getElementById('example23');

            var file = XLSX.utils.table_to_book(data, {
                sheet: "sheet1"
            });

            XLSX.write(file, {
                bookType: type,
                bookSST: true,
                type: 'base64'
            });

            XLSX.writeFile(file, 'Registered Students Summary Program Wise.' + type);
        }

        const export_button = document.getElementById('export_button');

        export_button.addEventListener('click', () => {
            html_table_to_excel('xlsx');
        });

        function html_table_to_pdf() {
            const {
                jsPDF
            } = window.jspdf;

            html2canvas(document.getElementById('example23')).then((canvas) => {
                const pdf = new jsPDF('p', 'pt', 'a4');
                const imgData = canvas.toDataURL('image/png');
                const pageWidth = pdf.internal.pageSize.getWidth();
                const pageHeight = pdf.internal.pageSize.getHeight();

                pdf.addImage(imgData, 'PNG', 0, 0, pageWidth, canvas.height * pageWidth / canvas.width);
                pdf.save('Registered_Students_Summary_Program_Wise.pdf');
            });
        }

        const pdf_button = document.getElementById('pdf_button');
        pdf_button.addEventListener('click', html_table_to_pdf);
    </script>

@endsection
