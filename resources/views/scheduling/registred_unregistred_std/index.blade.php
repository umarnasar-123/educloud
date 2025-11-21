@extends('layout.main')
@section('title', 'Registered Unregistered Students')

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

        .container {
            max-width: 1100px;
            margin: 40px auto;
            padding: 0 20px;
        }

        h1 {
            font-size: 28px;
            color: #2c3e50;
            margin-bottom: 24px;
            text-align: center;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 20px;
        }

        .card {
            background-color: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.06);
            padding: 24px;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            cursor: pointer;
            text-decoration: none;
            color: #2c3e50;
            border-left: 5px solid #3498db;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.12);
        }

        .card-title {
            font-size: 18px;
            font-weight: 600;
            margin: 0 0 8px;
        }

        @media (max-width: 600px) {
            h1 {
                font-size: 22px;
            }

            .card-title {
                font-size: 16px;
            }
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
                    <div class="row">
                        <div class="col-md-12">
                            <form action="{{ route('reg-std-list-data-post') }}" id=""
                                class="validation-wizard wizard-circle" method="get" enctype="multipart/form-data">
                                @csrf

                                <div class="row">

                                    <div class="col-md-4">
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

                                    <div class="col-md-4">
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

                                    <div class="col-md-4">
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
                <div class="tab-pane active " id="unregi_std_list" role="tabpanel">
                    <h3 class="p-t-10">@yield('title')</h3>

                    <div class="table-responsive m-t-40" id="faculty_wise">
                        <table id="example23"
                            class="display nowrap table table-hover table-striped table-bordered color-table"
                            cellspacing="0" width="100%">
                            <thead class="bg-success text-white">
                                <tr>
                                    <th>Offer ID</th>
                                    <th>Program</th>
                                    <th>Offer Type</th>
                                    <th>Reg Start Date</th>
                                    <th>Reg End Date</th>
                                    <th>Activity End Date</th>
                                    <th>TStds</th>
                                    <th>Enrolled</th>
                                    <th>Diff</th>
                                </tr>
                            </thead>
                            <tbody id="unregistered_students_list">
                            </tbody>
                            <tfoot class="bg-light font-weight-bold" id="table_totals">
                                <tr>
                                    <td colspan="6" class="text-left">Total</td>
                                    <td id="total_tstds">0</td>
                                    <td id="total_enrolled">0</td>
                                    <td id="total_diff">0</td>
                                </tr>
                            </tfoot>

                        </table>
                    </div>
                </div>
                <div class="container">
                    <h1>Registration Reports</h1>
                    <div class="grid">
                        @foreach ($reports as $type => $label)
                            <form action="{{ route('registered-unregistered-students-reports') }}" method="GET"
                                target="_blank" onsubmit="return setHiddenFields(this, '{{ $type }}')">
                                <input type="hidden" name="type" value="{{ $type }}">
                                <input type="hidden" name="offer_type" id="offer_type_{{ $type }}">
                                <input type="hidden" name="project_id" id="project_id_{{ $type }}">
                                <input type="hidden" name="faculty_id" id="faculty_id_{{ $type }}">

                                <button type="submit" class="card report-card">
                                    <div class="card-title">{{ $label }}</div>
                                </button>
                            </form>
                        @endforeach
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
        function setHiddenFields(form, type) {
            let offer = document.getElementById('offer_type_id').value;
            let project = document.getElementById('project_id').value;
            let faculty = document.getElementById('faculty_id').value;

            if (!offer || !project || !faculty) {
                alert('Please select Offer Type, Project and Faculty.');
                return false;
            }

            document.getElementById('offer_type_' + type).value = offer;
            document.getElementById('project_id_' + type).value = project;
            document.getElementById('faculty_id_' + type).value = faculty;

            return true;
        }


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


        let selectedValues = {
            project_id: null,
            offer_type_id: null,
            faculty_id: null
        };

        function checkAndFetchData() {
            const project_id = $('#project_id').val();
            const offer_type_id = $('#offer_type_id').val();
            const faculty_id = $('#faculty_id').val();

            // Only send request when all three have values
            if (project_id && offer_type_id && faculty_id) {
                $("#loader").show();

                $.ajax({
                    type: "POST",
                    url: '{{ route('registered-unregistered-students-data-post') }}',
                    data: {
                        project_id: project_id,
                        offer_type_id: offer_type_id,
                        faculty_id: faculty_id
                    },
                    success: function(data) {
                        $("#unregistered_students_list").html(data.unreg_std_list);
                        $("#total_tstds").text(data.total_stds_sum);
                        $("#total_enrolled").text(data.enrolled_sum);
                        $("#total_diff").text(data.difference_sum);
                        $("#loader").hide();
                    },
                    error: function() {
                        $("#loader").hide();
                        alert("Something went wrong. Please try again.");
                    }
                });
            } else {
                $("#unregistered_students_list").html('');
                $("#total_tstds").text('0');
                $("#total_enrolled").text('0');
                $("#total_diff").text('0');
                $("#loader").hide();
            }
        }

        $("#project_id, #offer_type_id, #faculty_id").on("change", function() {
            const id = $(this).attr("id");
            selectedValues[id] = $(this).val();

            // Call only if all three values are filled
            if (
                selectedValues.project_id &&
                selectedValues.offer_type_id &&
                selectedValues.faculty_id
            ) {
                checkAndFetchData();
            }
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
