@extends('layout.main')
@section('title', 'Online Admissions Forms')

@section('main')

    <style>
        .btn-clr {
            background-color: #008000;
            color: #ffffff;
            transition: 2s;
            font-size: 16px;
            font-weight: 600;
        }

        .btn-clr:hover {
            transition: 2s;
            color: #000000 !important;
            background: #fff;
            border: 1px solid #333f4f;
            -webkit-transition-duration: 0.4s;
            transition-duration: 0.4s;
            box-shadow: 0 12px 16px 0 rgba(0, 0, 0, 0.24), 0 17px 50px 0 rgba(0, 0, 0, 0.19);
        }

        table thead tr th {
            background: #00c292;
            color: #fff;
            position: sticky;
            font-weight: 500;
            font-size: 20px;
            top: 0;
            z-index: 1;
        }

        tbody tr td {
            border: 2px solid #333F4F !important;
        }

        /* .table thead tr th {
                    font-size: 12px;
                }

                tbody tr td {
                    font-size: 12px;
                } */
    </style>

    <div class="container-fluid" style="background: white;margin-top: -10px;">
        <div class="row page-titles">
            <div class="col-md-5 align-self-center">
                <h4 class="text-themecolor" style="color: darkgreen;">@yield('title')</h4>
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

    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12">
                        {{-- <button type="button" class="btn btn-primary float-right" style="margin:0.5em;"><a href="{{url('create_patient_treatment')}}/{{$searchpatient}}" type="button" class="btn btn-primary float-right">Add New Treatment</a></button> --}}
                        {{-- &nbsp;&nbsp; <button type="button" class="btn btn-primary float-right" style="margin:0.5em;"><a href="{{url('create_visit')}}/{{$searchpatient}}" type="button" class="btn btn-primary float-right">Add New Visit</a></button> --}}
                        <h4 style="color: #008000; font-weight:600; font-size:30px;" class="card-title">Search Applicant
                        </h4>
                        <h6 style="color: #d22b67;" class="card-subtitle">This page is used to manage all admissions
                            inquiries.</h6>

                        <form action="{{ route('admiission-form-list') }}" method="GET">

                            <div class="row">
                                {{-- <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">Search Applicant by Name, Email, Cell no, Nic &
                                            Inquiry ID</label>
                                        <input type="text" name="searchApplicantByName"
                                            placeholder="Search Applicant by Name, Email, Cell no, Nic & Inquiry ID"
                                            class="form-control" value="{{ $searchApplicantByName }}">
                                    </div>
                                </div> --}}

                                {{-- <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">Search Applicant</label>
                                        <input type="text" name="query" placeholder="Search..." class="form-control"
                                            value="{{ $searchTerm }}">
                                    </div>
                                </div> --}}

                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">Search By Faculty</label>
                                        <select class="custom-select form-control " required onchange="getPrograms();"
                                            name="faculty_id" id="faculty_id">
                                            <option value="0">- Select -</option>
                                            @foreach ($faculty as $faculty)
                                                <option value="{{ $faculty->faculty_id }}"
                                                    @if ($searchFacultyTerm == $faculty->faculty_id) selected @endif>
                                                    {{ $faculty->faculty }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">Search By Program</label>
                                        <select class="custom-select form-control " required name="program_id"
                                            id="program_id">
                                            <option value="0">- Select -</option>
                                            @foreach ($program as $program)
                                                <option value="{{ $program->program_id }}"
                                                    @if ($searchProgramTerm == $program->program_id) selected @endif>
                                                    {{ $program->program }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">Search Offer Type</label>
                                        <select class="custom-select form-control " required name="offer_types"
                                            id="offer_types">
                                            <option value="0">- Select -</option>
                                            @foreach ($offer_type as $offer)
                                                <option value="{{ $offer->a }}"
                                                    @if ($searchOfferType == $offer->a) selected @endif>{{ $offer->a }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <button style="margin-top: 1.5rem;" type="submit" name="submitbtn" value="search"
                                        class="btn btn-clr">Search</button>
                                    <a href="{{ route('admiission-form-list') }}"
                                        style="background-color:#03a9f3;margin-top: 1.5rem;color: white;" type="submit"
                                        class="btn">Empty Filter</a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">

            <div class="card">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-2">
                            <form action="{{ route('search-applicant-form-export') }}" method="GET">
                                <input type="hidden" name="query" placeholder="Search..." class="form-control"
                                    value="{{ $searchTerm }}">
                                <input type="hidden" name="faculty_id" value="{{ $searchFacultyTerm }}">
                                <input type="hidden" name="program_id" value="{{ $searchProgramTerm }}">
                                <input type="hidden" name="offer_types" value="{{ $searchOfferType }}">
                                <button style="color: white;" class="btn btn-clr" type="submit">Export
                                    Filtered</button>
                            </form>
                        </div>

                        <div class="col-md-2">
                            <form action="{{ url('acdemia/onlineadmission/admiission-manual-entry') }}" method="GET">
                                <button style="color: white;" class="btn btn-clr" type="submit" name="submit"
                                    value="">Manual Entry</button>
                            </form>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Search Applicant by Name, Email, Cell no, Nic & Inquiry ID</label>
                                <input class="form-control" type="text" id="searchvalue" name="searchvalue">
                            </div>
                        </div>

                    </div>

                    <div class="table-responsive m-t-40" id="">
                        <table id="" class="display nowrap table table-hover table-striped table-bordered"
                            cellspacing="0" width="100%">
                            <thead>
                                <tr>
                                    <th>App Id</th>
                                    <th>Inquiry date</th>
                                    <th>Student Name</th>
                                    <th>Status</th>
                                    <th>Project </th>
                                    <th>Faculty </th>
                                    <th>Program </th>
                                    <th>Offer type</th>
                                    <th>Cell No</th>
                                    <th>Edit</th>
                                    <th>Offer Letter Amount</th>
                                    <th>Offer Letter</th>
                                    <th>Father name</th>
                                    <th>Student Email</th>
                                    <th>Verification Code</th>
                                    <th>Last Updated</th>
                                    <th>Student Province </th>
                                    <th>Print</th>
                                    {{-- @foreach ($query as $key => $row) --}}
                                    {{-- @if ($row->download_status == null) --}}
                                    {{-- <th>Offer Letter</th> --}}
                                    {{-- <th>operations</th> --}}
                                    {{-- @endif --}}
                                    {{-- @endforeach --}}
                                    <th>Reset Password</th>
                                    {{-- <th>change</th> --}}
                                </tr>
                            </thead>

                            <tbody id="employee_data" class="searchshow">

                                @foreach ($query as $key => $row)
                                    <tr>
                                        {{-- <td>{{++$key}}</td> --}}
                                        <td>{{ $row->applicant_id }}</td>
                                        <td>{{ date('d-M-Y', strtotime($row->inquiry_date)) }}</td>
                                        <td>{{ $row->student_name }}</td>
                                        <td>{{ $row->status }}</td>
                                        <td>{{ $row->project }}</td>
                                        <td>{{ $row->faculty }}</td>
                                        <td>{{ $row->program }}</td>
                                        {{-- <td>{{ $row->test_center }}</td> --}}
                                        <td>{{ $row->offer_type }}</td>
                                        <td>{{ $row->student_cell_no }}</td>
                                        <td>
                                            <form action="{{ url('acdemia/onlineadmission/edit-applicant-info') }}"
                                                mehod="GET">
                                                <input type="hidden" name="applicant_id" class="btn btn-primary btn-sm"
                                                    value="{{ $row->applicant_id }}">
                                                <input type="submit" name="edit" class="btn btn-primary btn-sm"
                                                    value="Edit">
                                            </form>
                                        </td>

                                        <td>
                                            @php
                                                $get_offer_letter_amount = DB::table('programs')
                                                    ->where('program_id', $row->program_id)
                                                    ->first();
                                            @endphp

                                            {{ isset($get_offer_letter_amount->offer_letter_amount) ? number_format($get_offer_letter_amount->offer_letter_amount) : '' }}
                                            <a href="javascript:void(0);" class="offer_letter_amountc"
                                                data-program_id="{{ $row->program_id }}"
                                                data-offer_letter_amount="{{ isset($get_offer_letter_amount->offer_letter_amount) ? $get_offer_letter_amount->offer_letter_amount : '' }}">
                                                &nbsp;&nbsp; <i class="fa fa-edit" style="font-size:17px"></i></a>
                                        </td>

                                        @if (isset($get_offer_letter_amount->offer_letter_amount) && $get_offer_letter_amount->offer_letter_amount != null)
                                            @if ($row->download_status == 'Yes')
                                                <td></td>
                                            @else
                                                <td>
                                                    <form id="offerForm_{{ $row->applicant_id }}"
                                                        action="{{ url('/acdemia/onlineadmission/offer/letter') }}"
                                                        mehod="GET">
                                                        <input type="hidden" name="student_email" class="btn btn-circle"
                                                            value="{{ $row->student_email }}">
                                                        <input type="hidden" name="applicant_id" class="btn btn-circle"
                                                            value="{{ $row->applicant_id }}">
                                                        <input type="submit" name="print"
                                                            class="btn btn-primary btn-sm printButton"
                                                            value="Print Offer Letter">
                                                    </form>
                                                </td>
                                            @endif
                                        @else
                                            <td>
                                                <span class="badge badge-danger">
                                                    First Enter Offer Letter Amount than Print Offer Letter
                                                </span>
                                            </td>
                                        @endif
                                        <td>{{ $row->father_name }}</td>
                                        <td>{{ $row->student_email }}</td>
                                        <td>{{ $row->verification_code }}</td>
                                        <td>{{ date('Y-m-d', strtotime($row->last_updated)) }} <br>
                                            <center>({{ date('H:i', strtotime($row->last_updated)) }})</center>
                                        </td>
                                        <td>{{ $row->student_province }}</td>
                                        <input type="hidden" name="applicant_id"
                                            style="background-color:#fb9678; color: whitesmoke " class="btn btn-circle"
                                            value="{{ $row->applicant_id }}">
                                        {{-- <td><input type="submit" name="submit" value="Edit"></td> --}}

                                        <td>
                                            <form action="{{ url('acdemia/onlineadmission/admiission-form-list-pdf') }}"
                                                mehod="GET">
                                                {{--                                    <td>{{ $row->print }}</td> --}}
                                                <input type="hidden" name="student_email" class="btn btn-circle"
                                                    value="{{ $row->student_email }}">
                                                <input type="hidden" name="applicant_id" class="btn btn-circle"
                                                    value="{{ $row->applicant_id }}">
                                                <input type="submit" name="print" class="btn btn-primary btn-sm"
                                                    value="{{ $row->print }}">
                                            </form>
                                        </td>

                                        <td>
                                            <form
                                                action="{{ url('/acdemia/onlineadmission/edit-applicant-info?applicant_id=' . $row->applicant_id . '&edit=Edit') }}"
                                                mehod="GET">
                                                <input type="hidden" name="student_email" class="btn btn-circle"
                                                    value="{{ $row->student_email }}">
                                                <input type="hidden" name="applicant_id" class="btn btn-circle"
                                                    value="{{ $row->applicant_id }}">
                                                <input type="submit" name="reset_password"
                                                    class="btn btn-primary btn-sm" value="Reset Password">

                                            </form>
                                        </td>
                                        {{-- <td> --}}
                                        {{-- <div class="col-md-3"> --}}
                                        {{-- <button style="margin-left: 9.5rem;" type="button" class="modalbtnstyle" data-toggle="modal" --}}
                                        {{-- data-target="#extrahostelfeepkgModal"> --}}
                                        {{-- <i class="fa fa-plus-circle" aria-hidden="true"></i> Edit Qualification --}}
                                        {{-- </button> --}}
                                        {{-- <input type="submit" name="offer_no" value="{{$row->applicant_id}}" --}}
                                        {{-- class="modalbtnstyle btn btn-circle " align="center"  style="background-color:#fb9678; color: whitesmoke " data-id="{{$row->applicant_id}}" ></td> --}}
                                        {{-- </div> --}}
                                        {{-- </td> --}}

                                    </tr>
                                @endforeach
                                {{-- @endif --}}

                            </tbody>

                        </table>
                       <div class="pagination_show">
                        {{ $query->withQueryString() }}
                       </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>


    {{-- ************Qualification Model************************************************************ --}}
    <div class="modal fade" id="extrahostelfeepkgModal" tabindex="-1" role="dialog"
        aria-labelledby="extrahostelfeepkgModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="extrahostelfeepkgModalLabel"> Reset Apllicant Password</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="card">
                        <div class="card-body" style="background: white">
                            <h4 class="card-title">Change Password</h4>
                            <hr>
                            <form action="{{ url('acdemia/onlineadmission/update-applicant-password') }}" method="POST">
                                @csrf
                                <div class="row">
                                    @foreach ($query as $row)
                                        <input type="hidden" name="student_email" class="btn btn-circle"
                                            value="{{ $row->student_email }}">
                                        <input type="hidden" name="applicant_id" class="btn btn-circle"
                                            value="{{ $row->applicant_id }}">
                                    @endforeach

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Enter New Password
                                            </label>
                                            <input type="password" class="form-control" name="new_password"
                                                id="new_password" value="">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Retype New Password </label>
                                            <input type="password" class="form-control" name="retype_password"
                                                id="retype_password" value="">
                                        </div>
                                    </div>

                                    <div class="col-md-2" style="margin-top: 3.3rem;">
                                        <div class="form-group">
                                            <button type="submit" name="submitbtn" value="submitbtn"
                                                class="btn btn-primary">submit</button>
                                        </div>
                                    </div>
                                </div>

                            </form>
                            <!-- row -->
                        </div>
                    </div>
                </div>

                {{-- <div class="modal-footer">
                  <button type="button" class="addrowbtn delete-row">Delete Checked Row</button>
                  <button type="button" class="addrowbtn add-row">Add Row</button>
                  <div style="margin-left: 890px;">
                  <button type="button" class="closebtn" data-dismiss="modal">Close</button>
                  <button type="button" class="applychangesbtn">Apply changes</button>
              </div>
          </div> --}}
            </div>
        </div>
    </div>

    <!--Offer Letter Amount Modal -->
    <div class="modal fade" id="offer_letter_amountc_modal" tabindex="-1" role="dialog"
        aria-labelledby="offer_letter_amountcTitle" aria-hidden="true" style="margin-left: 390px;">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="offer_letter_amountcTitle">Offer Letter Amount</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div style="text-align:justify;color:maroon">
                        Note!<br>
                        Offer Letter Amount Add/Update.<br><br><br>
                    </div>
                    <form action="{{ route('offer-letter-amount-update') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <label for="">Amount</label>
                                <input type="text" class="form-control" name="offer_letter_amount"
                                    id="offer_letter_amount_m" required>
                                <input type="hidden" name="program_id_m" id="program_id_m">
                            </div>

                            <div class="col-md-6" style="margin-top: 32px;">
                                <button type="submit" class="btn btn-primary">Update</button>
                            </div>

                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script type="text/javascript" src="https://unpkg.com/xlsx@0.15.1/dist/xlsx.full.min.js"></script>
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
    <!-- end - This is for export functionality only -->

    <script>

$(document).on('click', '.offer_letter_amountc', function(e) {
    e.preventDefault();
    let program_id = $(this).attr('data-program_id');
    let offer_letter_amount = $(this).attr('data-offer_letter_amount');
    $('#offer_letter_amount_m').val(offer_letter_amount);
    $('#program_id_m').val(program_id);
    $('#offer_letter_amountc_modal').modal('show');
});

        $(document).ready(function() {
            $('#example23').DataTable({
                responsive: true,
                // dom: 'Bfrtip',
                order: [0, 'desc'],
                searching: false,
                paging: false,
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass(
                'btn btn-primary mr-1');

        


            $('#searchvalue').keypress(function(event) {
                var search = $(this).val();
                if (event.which === 13) { // 13 is the key code for Enter key
                    event.preventDefault(); // Prevent form submission (if the input is inside a form)
                    fetchData(search); // Call your function here
                }
            });

            function fetchData(search) {

                faculty_id=$('#faculty_id').val();
                program_id=$('#program_id').val();
                offer_type=$('#offer_types').val();


                $.ajax({
                    url: "{{ url('/acdemia/onlineadmission/admission-froms-get-search') }}",
                    method: "GET",
                    data: {
                        'search': search,
                        'faculty_id': faculty_id,
                        'program_id': program_id,
                        'offer_type': offer_type
                    },
                    success: function(data) {
                        $('.searchshow').empty();
                        $('.searchshow').html(data.search_data_list);
                        $('.pagination_show').hide();
                    }
                });
            }
        });

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        function getPrograms() {
            // console.log();
            $('#program').html('');
            let offer_btn = $('#offer_btn').val();
            let project_id = $('#project_id').val();
            let faculty_id = $('#faculty_id').val();

            $option = '<option selected disabled>-- Select Module --</option>';
            $.ajax({
                type: "POST",
                url: '{{ route('getexamprogram') }}',
                data: {
                    offer_btn: offer_btn,
                    project_id: project_id,
                    faculty_id: faculty_id
                },
                success: function(response) {
                    var html = '';
                    $("#program").empty();
                    $("#program").append("<option value='0'>- select -</option>");
                    $.each(response.response.data, function(i, v) {
                        console.log(v.offer_id);
                        console.log(html);
                        $("#program").append("<option value='" + v.offer_id + "'>" + v.program +
                            "</option>");
                    })
                }
            });
        }

        $(document).ready(function() {

            $('.modalbtnstyle').click(function(e) {
                e.preventDefault();
                var offer_no = $(this).attr('data-id');
                var student_id = $('#search_student').val();
                $.ajax({
                    url: "{{ route('studentcenter-studentexam-obe-detail') }}",
                    type: "GET",
                    data: {
                        offer_no: offer_no,
                        student_id: student_id
                    },

                    success: function(data) {
                        $('.attendance_detail_body').empty().append(data.obe_detail_list);
                        $('#AttendancedetailModal').modal('show');
                    }
                })
            });
        });

        function html_table_to_excel(type) {
            var data = document.getElementById('employee_data');

            var file = XLSX.utils.table_to_book(data, {
                sheet: "sheet1"
            });

            XLSX.write(file, {
                bookType: type,
                bookSST: true,
                type: 'base64'
            });

            XLSX.writeFile(file, 'Student Admission form List   .' + type);
        }

        const export_button = document.getElementById('export_button');

        export_button.addEventListener('click', () => {
            html_table_to_excel('xlsx');
        });

        // Get all the buttons with the class "printButton"
        const printButtons = document.querySelectorAll('.printButton');

        // Add click event listener to each button
        printButtons.forEach(button => {
            button.addEventListener('click', function(event) {
                event.preventDefault(); // Prevent the default form submission

                // Hide the clicked "Print Offer Letter" button
                this.style.display = 'none';

                // Get the parent form and submit it
                const form = this.closest('form');
                form.submit();
            });
        });
    </script>
@endsection
