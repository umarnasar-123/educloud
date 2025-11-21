@extends('layout.main')
@section('title','HR All Emp Data')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">HR All Emp Data</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                    <li class="breadcrumb-item active">HR All Emp Data</li>
                </ol>
{{--                <a href="{{ route('add-leave') }}" class="btn btn-success d-none d-lg-block m-l-15">--}}
{{--                    <i class="fa fa-plus-circle"></i> Apply Leave</a>--}}
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">

            <div class="card">

                <div class="card-body">
                    <h4 class="card-title"></h4>
                    <h6 class="card-subtitle"></h6>
                    <div class="table-responsive m-t-40">
                        <table id="example23"
                               class="display nowrap table table-hover table-striped table-bordered"
                               cellspacing="0" width="100%">
                            <thead>
                            <tr>
                                <th>Emp ID</th>
                                <th>Emp Name</th>
                                <th>Father Name</th>
                                <th>Cell No</th>
                                <th>Project Name</th>
                                <th>Faculty Name</th>
                                <th>Department Name</th>
                                <th>Designation</th>
                                <th>Category</th>
                                <th>initial_joining_date</th>
                                <th>Appointment Date</th>
                                <th>Gross Salary</th>
                                <th>Account No</th>
                                <th>Payment Mode</th>
                                <th>Grade</th>
                                <th>Payscale</th>
                                <th>House Phone No</th>
                                <th>Office Phone No</th>
                                <th>CNIC</th>
                                <th>CNIC Expiry Date</th>
                                <th>Permanent Address</th>
                                <th>Current Address</th>
                                <th>DOB</th>
                                <th>Gender</th>
                                <th>Religion</th>
                                <th>Marital Status</th>
                                <th>INSTITUTE</th>
                                <th>gpa_percentage</th>
                                <th>profile_status</th>
                                <th>name_title_id</th>
                                <th>official_email</th>
                                <th>personal_email</th>
                                <th>type</th>
                                <th>appointment_nature_id</th>
                                <th>transport_facility</th>
                                <th>bank_title</th>
                                <th>branch_code</th>
                                <th>basic_salary</th>
                                <th>name_title_id2</th>
                                <th>hod</th>
                                <th>medical</th>
                                <th>vaccine</th>
                                <th>Emp Status</th>
                                {{--<td>s.no</td>

                                <th>qualification_id</th>
                                <th>sub_id</th>


                                <th>marital_status</th>
                                <th>emp_status</th>
                                <th>department_id</th>
                                <th>faculty_id</th>
                                <th>institute_id</th>
                                <th>sub_department_id</th>

                                <th>institute</th>
                                <th>payroll_flag</th>
                                <th>initial_joining_date</th>
                                <th>gpa_percentage</th>
                                <th>profile_status</th>
                                <th>name_title_id</th>
                                <th>official_email</th>
                                <th>personal_email</th>

                                <th>type</th>

                                <th>appointment_nature_id</th>
                                <th>transport_facility</th>
                                <th>bank_title</th>
                                <th>branch_code</th>
                                <th>basic_salary</th>
                                <th>name_title_id2</th>
                                <th>nic_expiry_date</th>
                                <th>hod</th>
                                <th>report_to</th>
                                <th>designation_id</th>
                                <th>medical</th>
                                <th>vaccine</th>
                                --}}

                            </tr>
                            </thead>
                            <tbody>

                            @foreach ( $all_emp_data as $key => $val )
                                <tr>
                                    <td>{{$val->emp_id}}</td>
                                    <td>{{$val->emp_name}}</td>
                                    <td>{{$val->father_name}}</td>
                                    <td>{{$val->cell_no}}</td>
                                    <td>{{$val->project}}</td>
                                    <td>{{$val->faculty}}</td>
                                    <td>{{$val->department_name}}</td>
                                    <td>{{$val->designation}}</td>
                                    <td>{{$val->category}}</td>
                                    <td>{{isset($val->initial_joining_date)?date('d M Y',strtotime($val->initial_joining_date)):'-'}}</td>
                                    <td>{{isset($val->appointment_date)?date('d M Y',strtotime($val->appointment_date)):'-'}}</td>
                                    <td>{{$val->gross_salary}}</td>
                                    <td>{{$val->account_no}}</td>
                                    <td>{{$val->payment_mode}}</td>
                                    <td>{{$val->grade}}</td>
                                    <td>{{$val->payscale}}</td>
                                    <td>{{$val->house_phone_no}}</td>
                                    <td>{{$val->office_phone_no}}</td>
                                    <td>{{$val->nic}}</td>
                                    <td>{{$val->nic_expiry_date}}</td>
                                    <td>{{$val->permanent_address}}</td>
                                    <td>{{$val->current_address}}</td>
                                    <td>{{isset($val->dob)?date('d M Y',strtotime($val->dob)):'-'}}</td>
                                    <td>{{$val->gender}}</td>
                                    <td>{{$val->religion}}</td>
                                    <td>{{$val->marital_status}}</td>
                                    <td>{{$val->institute}}</td>
                                    <td>{{$val->gpa_percentage}}</td>
                                    <td>{{$val->profile_status}}</td>
                                    <td>{{$val->name_title_id}}</td>
                                    <td>{{$val->official_email}}</td>
                                    <td>{{$val->personal_email}}</td>
                                    <td>{{$val->type}}</td>
                                    <td>{{$val->appointment_nature_id}}</td>
                                    <td>{{$val->transport_facility}}</td>
                                    <td>{{$val->bank_title}}</td>
                                    <td>{{$val->branch_code}}</td>
                                    <td>{{$val->basic_salary}}</td>
                                    <td>{{$val->name_title_id2}}</td>
                                    <td>{{$val->hod}}</td>
                                    <td>{{$val->medical}}</td>
                                    <td>{{$val->vaccine}}</td>
                                    <td>{{$val->emp_status}}</td>


                                   {{--<td>{{++$key}}</td>
                                    <td>{{$val->qualification_id}}</td>
                                    <td>{{$val->sub_id}}</td>
                                    <td>{{$val->institute_id}}</td>
                                    <td>{{$val->sub_department_id}}</td>
                                    <td>{{$val->institute}}</td>
                                    <td>{{$val->payroll_flag}}</td>
                                    <td>{{$val->initial_joining_date}}</td>
                                    <td>{{$val->gpa_percentage}}</td>
                                    <td>{{$val->profile_status}}</td>
                                    <td>{{$val->name_title_id}}</td>
                                    <td>{{$val->official_email}}</td>
                                    <td>{{$val->personal_email}}</td>
                                    <td>{{$val->type}}</td>
                                    <td>{{$val->appointment_nature_id}}</td>
                                    <td>{{$val->transport_facility}}</td>
                                    <td>{{$val->bank_title}}</td>
                                    <td>{{$val->branch_code}}</td>
                                    <td>{{$val->basic_salary}}</td>
                                    <td>{{$val->name_title_id2}}</td>
                                    <td>{{$val->hod}}</td>
                                    <td>{{$val->report_to}}</td>
                                    <td>{{$val->designation_id}}</td>
                                    <td>{{$val->medical}}</td>
                                    <td>{{$val->vaccine}}</td>
                                    --}}
                                </tr>
                            @endforeach

                            </tbody>
                            <tfoot>
                                <tr>
                                    <th>Emp ID</th>
                                    <th>Emp Name</th>
                                    <th>Father Name</th>
                                    <th>Cell No</th>
                                    <th>Project Name</th>
                                    <th>Faculty Name</th>
                                    <th>Department Name</th>
                                    <th>Designation</th>
                                    <th>Category</th>
                                    <th>initial_joining_date</th>
                                    <th>Appointment Date</th>
                                    <th>Gross Salary</th>
                                    <th>Account No</th>
                                    <th>Payment Mode</th>
                                    <th>Grade</th>
                                    <th>Payscale</th>
                                    <th>House Phone No</th>
                                    <th>Office Phone No</th>
                                    <th>CNIC</th>
                                    <th>CNIC Expiry Date</th>
                                    <th>Permanent Address</th>
                                    <th>Current Address</th>
                                    <th>DOB</th>
                                    <th>Gender</th>
                                    <th>Religion</th>
                                    <th>Marital Status</th>
                                    <th>INSTITUTE</th>
                                    <th>gpa_percentage</th>
                                    <th>profile_status</th>
                                    <th>name_title_id</th>
                                    <th>official_email</th>
                                    <th>personal_email</th>
                                    <th>type</th>
                                    <th>appointment_nature_id</th>
                                    <th>transport_facility</th>
                                    <th>bank_title</th>
                                    <th>branch_code</th>
                                    <th>basic_salary</th>
                                    <th>name_title_id2</th>
                                    <th>hod</th>
                                    <th>medical</th>
                                    <th>vaccine</th>
                                    <th>Emp Status</th>
                                </tr>
                            </tfoot>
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
    <!-- end - This is for export functionality only -->

    <script>
        $(document).ready(function () {
            // Setup - add a text input to each footer cell
            $('#example23 tfoot th').each(function () {
                var title = $(this).text();
                $(this).html('<input type="text" placeholder="Search ' + title + '" />');
            });

        });


        $(document).ready(function() {
            // responsive table
            $('#config-table').DataTable({
                responsive: true
            });
            $('#example23').DataTable({
                initComplete: function () {
                    // Apply the search
                    this.api()
                        .columns()
                        .every(function () {
                            var that = this;

                            $('input', this.footer()).on('keyup change clear', function () {
                                if (that.search() !== this.value) {
                                    that.search(this.value).draw();
                                }
                            });
                        });
                },
                responsive: true,
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');
        });


    </script>
@endsection
