@extends('layout.main')
@section('title', 'Total Registered Students')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.dataTables.min.css">
<style>
    .card {
        border: 1px solid #00c282;
        font: message-box;
        box-shadow: 0 0 5px #00c282;
    }

    .programBadge {
        float: left !important;
        color: #fff !important;
        background: #f5821e !important;
        padding: 2px 20px 2px 4px !important;
        margin-top: 0px !important;
        position: relative !important;
    }

    .programBadge:after {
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
</style>

@section('main')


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

    <div class="row">
        <div class="col-md-12">

            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12">

                            <form action="{{ route('total-registered-students-post') }}" id=""
                                class="validation-wizard wizard-circle" method="get" enctype="multipart/form-data">
                                @csrf
                                <div class="row">

                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="exampleInputEmail1">Search Offer Type</label>
                                            <select class="custom-select form-control select2" required id="offer_btn"
                                                name="offer_type">
                                                <option value="">--- Choose Offer Type ---</option>
                                                @foreach ($offer_type as $offer)
                                                    <option value="{{ $offer->r }}"
                                                        @if ($offer->r == $offer_type_input) selected @endif>
                                                        {{ $offer->d }}</option>
                                                @endforeach
                                            </select>
                                            <div id="searchError" class="alert-danger"></div>
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Project</label>
                                            <select class="custom-select form-control select2" required name="project_id"
                                                id="project_id">
                                                <option value="">--- Choose Project ---</option>
                                                @foreach ($projects_list as $project)
                                                    <option value="{{ $project->project_id }}"
                                                        @if ($project->project_id == $project_id_input) selected @endif>
                                                        {{ $project->project }}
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
                                                @foreach ($faculty as $fac)
                                                    <option value="{{ $fac->r }}"
                                                        @if ($fac->r == $faculty_id_input) selected @endif>
                                                        {{ $fac->d }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Program</label>
                                            <select class="custom-select form-control select2" name="program_id"
                                                id="program_data">
                                                <option value="">--- Select Program ---</option>
                                            </select>
                                        </div>
                                    </div>


                                    <div class="col-md-1 m-t-30">
                                        <input type="submit" id="search" value="Search" class="btn btn-clr">
                                    </div>

                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body p-0">
            <ul class="nav nav-tabs nav-bordered mb-3" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active" data-toggle="tab" href="#registered" role="tab">
                        Registered Students
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-toggle="tab" href="#withOutstanding" role="tab">
                        Students With Outstanding
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-toggle="tab" href="#withoutOutstanding" role="tab">
                        Students Without Outstanding
                    </a>
                </li>
            </ul>

            <div class="tab-content">
                {{-- Registered Students Tab --}}
                <div class="tab-pane active" id="registered" role="tabpanel">
                    <div class="table-responsive">
                        <table id="registeredTable" class="display nowrap table table-hover table-striped table-bordered"
                            cellspacing="0" width="100%">
                            <thead class="bg-success text-white">
                                <tr>
                                    <th>Student ID</th>
                                    <th>Gr No</th>
                                    <th>Reg No</th>
                                    <th>Class Code</th>
                                    <th>Offer Type</th>
                                    <th>Semester</th>
                                    <th>Registered Courses</th>
                                    <th>Max Registration Date</th>
                                    <th>Reg End Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if (!empty($studentsWithBalances))
                                @foreach ($studentsWithBalances as $val)
                                    <tr>
                                        <td>{{ $val->student_id }}</td>
                                        <td>{{ $val->gr_no ?? '' }}</td>
                                        <td>{{ $val->reg_no }}</td>
                                        <td><span class="programBadge">{{ $val->class_code }}</span></td>
                                        <td>{{ $val->offer_type }}</td>
                                        <td>{{ $val->semester }}</td>
                                        <td>{{ $val->registerd_courses }}</td>
                                        <td>{{ date('d-M-Y', strtotime($val->max_registration_date)) }}</td>
                                        <td>{{ date('d-M-Y', strtotime($val->reg_end_date)) }}</td>
                                    </tr>
                                @endforeach
                                @endif

                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Students With Outstanding Tab --}}
                <div class="tab-pane" id="withOutstanding" role="tabpanel">
                    <table id="withOutstandingTable" class="display nowrap table table-hover table-striped table-bordered"
                        cellspacing="0" width="100%">
                        <thead class="bg-warning text-white">
                            <tr>
                                <th>Student ID</th>
                                <th>GR No</th>
                                <th>Reg No</th>
                                <th>Class Code</th>
                                <th>Offer Type</th>
                                <th>Semester</th>
                                <th>Registered Courses</th>
                                <th>Outstanding Balance</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (!empty($studentsWithOutstanding))
                            @forelse ($studentsWithOutstanding as $val)
                                <tr>
                                    <td>{{ $val->student_id }}</td>
                                    <td>{{ $val->gr_no ?? '-' }}</td>
                                    <td>{{ $val->reg_no ?? '-' }}</td>
                                    <td><span class="programBadge">{{ $val->class_code }}</span></td>
                                    <td>{{ $val->offer_type }}</td>
                                    <td>{{ $val->semester }}</td>
                                    <td>{{ $val->registerd_courses }}</td>
                                    <td><strong class="text-danger">{{ number_format($val->balance) }}</strong></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center">No students with outstanding balance found.
                                    </td>
                                </tr>
                            @endforelse
                            @endif
                        </tbody>
                    </table>
                </div>

                {{-- Students Without Outstanding Tab --}}
                <div class="tab-pane" id="withoutOutstanding" role="tabpanel">
                    <div class="table-responsive">
                        <table id="withoutOutstandingTable"
                            class="display nowrap table table-hover table-striped table-bordered" cellspacing="0"
                            width="100%">
                            <thead class="bg-warning text-white">
                                <tr>
                                    <th>Student ID</th>
                                    <th>GR No</th>
                                    <th>Reg No</th>
                                    <th>Class Code</th>
                                    <th>Offer Type</th>
                                    <th>Semester</th>
                                    <th>Registered Courses</th>
                                    <th>Outstanding Balance</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if (!empty($studentsWithoutOutstanding))
                                @forelse ($studentsWithoutOutstanding as $val)
                                    <tr>
                                        <td>{{ $val->student_id }}</td>
                                        <td>{{ $val->gr_no ?? '-' }}</td>
                                        <td>{{ $val->reg_no ?? '-' }}</td>
                                        <td><span class="programBadge">{{ $val->class_code }}</span></td>
                                        <td>{{ $val->offer_type }}</td>
                                        <td>{{ $val->semester }}</td>
                                        <td>{{ $val->registerd_courses }}</td>
                                        <td><strong class="text-danger">{{ number_format($val->balance) }}</strong></td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center">No students Without outstanding balance found.
                                        </td>
                                    </tr>
                                @endforelse
                                @endif
                            </tbody>
                        </table>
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

    <script>
        $(document).ready(function() {

             $('.select2').select2({
        placeholder: '--- Select ---',
        allowClear: true,
        width: '100%'
    });

            $('#registeredTable').DataTable({
          dom: '<"row mb-3"<"col-md-6"l><"col-md-6 text-end"B>>' +
     '<"row"<"col-sm-12"tr>>' +
     '<"row mt-2"<"col-md-6"i><"col-md-6 text-end"p>>',
                order: [
                    [0, 'desc']
                ],
                responsive: true,
                buttons: [{
                        extend: 'csv',
                        title: 'Registered_Students'
                    },
                    {
                        extend: 'excel',
                        title: 'Registered_Students'
                    },
                    {
                        extend: 'pdf',
                        title: 'Registered_Students',
                        filename: 'Registered_Students'
                    },
                    {
                        extend: 'print',
                        title: 'Registered_Students',
                        filename: 'Registered_Students'
                    },
                    'copy'
                ]
            });

            $('#withOutstandingTable').DataTable({
        dom: '<"row mb-3"<"col-md-6"l><"col-md-6 text-end"B>>' +
     '<"row"<"col-sm-12"tr>>' +
     '<"row mt-2"<"col-md-6"i><"col-md-6 text-end"p>>',

                order: [
                    [0, 'desc']
                ],
                responsive: true,
                buttons: [{
                        extend: 'csv',
                        title: 'Students_With_Outstanding'
                    },
                    {
                        extend: 'excel',
                        title: 'Students_With_Outstanding'
                    },
                    {
                        extend: 'pdf',
                        title: 'Students_With_Outstanding',
                        filename: 'Students_With_Outstanding'
                    },
                    {
                        extend: 'print',
                        title: 'Students_With_Outstanding',
                        filename: 'Students_With_Outstanding'
                    },
                    'copy'
                ]
            });

            $('#withoutOutstandingTable').DataTable({
            dom: '<"row mb-3"<"col-md-6"l><"col-md-6 text-end"B>>' +
     '<"row"<"col-sm-12"tr>>' +
     '<"row mt-2"<"col-md-6"i><"col-md-6 text-end"p>>',

                order: [
                    [0, 'desc']
                ],
                responsive: true,
                buttons: [{
                        extend: 'csv',
                        title: 'Students_Without_Outstanding'
                    },
                    {
                        extend: 'excel',
                        title: 'Students_Without_Outstanding'
                    },
                    {
                        extend: 'pdf',
                        title: 'Students_Without_Outstanding',
                        filename: 'Students_Without_Outstanding'
                    },
                    {
                        extend: 'print',
                        title: 'Students_Without_Outstanding',
                        filename: 'Students_Without_Outstanding'
                    },
                    'copy'
                ]
            });

            $('.buttons-copy, .buttons-csv, .buttons-excel, .buttons-pdf, .buttons-print')
                .removeClass('dt-button')
                .addClass('btn btn-primary mr-1');

            $('a[data-toggle="tab"]').on('shown.bs.tab', function(e) {
                $.fn.dataTable.tables({
                    visible: true,
                    api: true
                }).columns.adjust();
            });
        });


        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });


        function checkAndFetchData() {
            const project_id = $('#project_id').val()?.trim();
            const offer_btn = $('#offer_btn').val()?.trim();
            const faculty_id = $('#faculty_id').val()?.trim();

            if (project_id && offer_btn && faculty_id) {
                $.ajax({
                    type: "POST",
                    url: '{{ route('get-program-total-registered-students') }}',
                    data: {
                        project_id: project_id,
                        offer_btn: offer_btn,
                        faculty_id: faculty_id,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(data) {
                        $("#program_data").html(data);
                    },
                    error: function() {
                        alert("Something went wrong. Please try again.");
                    }
                });
            } else {
                $("#program_data").html('<option value="">--- Select Program ---</option>');
            }
        }

        $("#project_id, #offer_btn, #faculty_id").on("change", checkAndFetchData);
    </script>

@endsection
