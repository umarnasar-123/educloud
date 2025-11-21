@extends('layout.main')
@section('title', 'Loan')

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
            transition: all 0.9s ease;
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
    </style>

    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Loan</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    {{-- <li class="breadcrumb-item"><a href="#">Advance Salary</a></li> --}}
                    <li class="breadcrumb-item"><a href="#">Loan</a></li>
                </ol>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12 ">
            @if (session()->has('success'))
                <div class="alert alert-success">
                    {{ session()->get('success') }}
                </div>
            @endif
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Add Loan</h4>

                    <form method="post" enctype="multipart/form-data" action="{{ route('req-for-loan-submit') }}">

                        @CSRF




                        <div class="row align-items-center">

                            <div class="col">
                                <div class="form-group">
                                    <label>RFAS No.</label>
                                    <div class="input-group mb-3">
                                        <span class="badge badge-success p-2 w-25 font-16"> {{ $salary_id }}</span>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group col-md-3">
                                <label>Date</label>
                                <div class="input-group mb-3">
                                    <input type="text" class="form-control" readonly value="{{ date('d-F-Y') }}">
                                </div>
                            </div>
                            @if ($errors->first('date'))
                                <div class="text-danger">
                                    {{ $errors->first('date') }}
                                </div>
                            @endif

                        </div>

                        <div class="row align-items-center">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Employee ID</label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon11"><i class="ti-user"></i></span>
                                        </div>

                                        <select name="emp_id" id="emp_id" class="form-control form_wrapper select2"
                                            required>
                                            <option value="" disabled selected>Select Employee</option>
                                            @foreach ($users as $user)
                                                <option value="{{ $user->emp_id }}">{{ $user->emp_name }} - (
                                                    {{ $user->emp_id }} )
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                @if ($errors->first('emp_id'))
                                    <div class="text-danger">
                                        {{ $errors->first('emp_id') }}
                                    </div>
                                @endif

                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Designation</label>
                                    <div class="input-group mb-3">
                                        <input type="text" class="form-control" id="designation_id_display"
                                            placeholder="Designation" readonly>
                                        <input type="hidden" name="designation_id" id="designation_id">
                                    </div>
                                </div>

                                @if ($errors->first('designation_id'))
                                    <div class="text-danger">
                                        {{ $errors->first('designation_id') }}
                                    </div>
                                @endif

                            </div>

                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>Grade</label>
                                    <div class="input-group mb-3">
                                        <input type="text" class="form-control" name="grade" id="grade"
                                            placeholder="Grade" readonly>
                                    </div>
                                </div>

                                @if ($errors->first('grade'))
                                    <div class="text-danger">
                                        {{ $errors->first('grade') }}
                                    </div>
                                @endif

                            </div>

                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>Job Nature</label>
                                    <div class="input-group mb-3">
                                        <input type="text" class="form-control" id="job_nature_id_display"
                                            placeholder="Job Nature" readonly>
                                        <input type="hidden" name="job_nature_id" id="job_nature_id">

                                    </div>
                                </div>

                                @if ($errors->first('job_nature_id'))
                                    <div class="text-danger">
                                        {{ $errors->first('job_nature_id') }}
                                    </div>
                                @endif

                            </div>

                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>Type</label>
                                    <div class="input-group mb-3">
                                        <select name="advance_type" class="form-control form_wrapper select2"
                                            id="advance_type" required>
                                            <option value="" disabled selected>Select Type</option>
                                            {{-- <option value="S">Advance Salary</option> --}}
                                            <option value="P">PF Loan</option>
                                            <option value="O">Other Loan</option>
                                        </select>

                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="row align-items-center">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Company</label>
                                    <div class="input-group mb-3">
                                        <select name="company" id="check_assign_company"
                                            class="form-control form_wrapper select2" required>
                                            <option value="" disabled selected>Select Company</option>
                                            @foreach ($companies as $company)
                                                <option value="{{ $company->company_code }}">{{ $company->company_name }}
                                                    - ( {{ $company->company_code }} )
                                                </option>
                                            @endforeach
                                        </select>

                                    </div>
                                </div>
                                @if ($errors->first('assign_company'))
                                    <div class="text-danger">
                                        {{ $errors->first('assign_company') }}
                                    </div>
                                @endif
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Institute</label>
                                    <div class="input-group mb-3">
                                        <input type="text" class="form-control" name="institute_id" id="institute_id"
                                            placeholder="Institute" readonly>
                                    </div>
                                </div>

                                @if ($errors->first('institute_id'))
                                    <div class="text-danger">
                                        {{ $errors->first('institute_id') }}
                                    </div>
                                @endif

                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Department</label>
                                    <div class="input-group mb-3">
                                        <input type="text" class="form-control" id="department_display"
                                            placeholder="Department" readonly>
                                        <input type="hidden" name="department_id" id="department_id">
                                    </div>
                                </div>

                                @if ($errors->first('department_id'))
                                    <div class="text-danger">
                                        {{ $errors->first('department_id') }}
                                    </div>
                                @endif

                            </div>

                            <div class="col-md-1">
                                <div class="form-group">
                                    <label>Gross Salary</label>
                                    <div class="input-group mb-3">
                                        <input type="text" class="form-control" name="gross_salary" id="gross_salary"
                                            placeholder="Gross Salary" readonly>
                                    </div>
                                </div>

                                @if ($errors->first('gross_salary'))
                                    <div class="text-danger">
                                        {{ $errors->first('gross_salary') }}
                                    </div>
                                @endif

                            </div>

                            <div class="col-md-1">
                                <div class="form-group">
                                    <label>Net Salary</label>
                                    <div class="input-group mb-3">
                                        <input type="text" class="form-control" name="net_salary" id="net_salary"
                                            placeholder="Net Salary" readonly>
                                    </div>
                                </div>
                                @if ($errors->first('net_salary'))
                                    <div class="text-danger">
                                        {{ $errors->first('net_salary') }}
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="row align-items-center">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Loan Required</label>
                                    <div class="input-group mb-3">
                                        <input type="number" class="form-control" name="adv_salary_req"
                                            id="adv_salary_req" placeholder="Loan Required">
                                    </div>
                                </div>
                                @if ($errors->first('adv_salary_req'))
                                    <div class="text-danger">
                                        {{ $errors->first('adv_salary_req') }}
                                    </div>
                                @endif
                            </div>

                            <div class="col-md-2">
                                <div class="form-group ">
                                    <label>Start Date</label>
                                    <div class="input-group mb-3">
                                        <input type="date" class="form-control" name="start_date" id="start_date"
                                            required class="form-control">
                                    </div>
                                </div>
                                @if ($errors->first('for_the_month'))
                                    <div class="text-danger">
                                        {{ $errors->first('for_the_month') }}
                                    </div>
                                @endif

                            </div>
                            <div class="col-md-2">
                                <div class="form-group ">
                                    <label>End Date</label>
                                    <div class="input-group mb-3">
                                        <input type="date" class="form-control" name="end_date" id="end_date"
                                            required class="form-control" readonly>
                                    </div>
                                </div>
                                @if ($errors->first('for_the_month'))
                                    <div class="text-danger">
                                        {{ $errors->first('for_the_month') }}
                                    </div>
                                @endif

                            </div>

                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>No.of Installment</label>
                                    <div class="input-group mb-2">
                                        <select name="adv_type" class="form-control form_wrapper select2"
                                            id="installment" required>
                                            <option value="" disabled selected>NO Of Installment</option>

                                            @for ($i = 1; $i <= 100; $i++)
                                            <option value="{{ $i }}">{{ $i }}</option>
                                            @endfor

                                        </select>
                                    </div>
                                </div>

                            </div>

                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>Installment Amount</label>
                                    <div class="input-group mb-3">
                                        <input type="text" class="form-control" id="installment_amount"
                                            name="installment_amount" placeholder="Installment Amount">
                                    </div>
                                </div>
                                @if ($errors->first('gross_salary'))
                                    <div class="text-danger">
                                        {{ $errors->first('gross_salary') }}
                                    </div>
                                @endif
                            </div>

                            {{-- <div class="col-md-2">
                                <div class="form-group">
                                    <label>Loan Approved</label>
                                    <div class="input-group mb-3">
                                        <input type="text" class="form-control" name="adv_salary_approved"
                                            id="adv_salary_approved" placeholder="Loan Approved">
                                    </div>
                                </div>
                                @if ($errors->first('adv_salary_approved'))
                                    <div class="text-danger">
                                        {{ $errors->first('adv_salary_approved') }}
                                    </div>
                                @endif
                            </div> --}}


                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>Guranter Code</label>
                                    <div class="input-group mb-3">
                                        <input type="text" class="form-control" name="guranter_code"
                                            id="guranter_code" placeholder="Guranter Code">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row align-items-center">
                            <div class="col">
                                <div class="form-group">
                                    <label>Reasons To Loan Salary</label>
                                    <div class="input-group mb-3">
                                        <textarea class="form-control" name="reason_adv_salary" id="reason_adv_salary" cols="30" rows="10"
                                            placeholder="Loan Salary Reason" style="border: 5px solid green;"></textarea>

                                    </div>
                                </div>
                                @if ($errors->first('reason_adv_salary'))
                                    <div class="text-danger">
                                        {{ $errors->first('reason_adv_salary') }}
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-2 offset-10 text-right">

                                <button type="submit" class="btn btn-dark mr-2">Submit</button>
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



        $("#advance_type").on('change', function() {
            var advance_type = $("#advance_type").val();

            if (advance_type == 'S') {
                $('#installment').attr('disabled', 'disabled');
                $("#start_date").prop('disabled', true);
                $("#end_date").prop('disabled', true);
                $("#installment_amount").prop('disabled', true);
            } else if (advance_type == 'P') {
                $('#installment').removeAttr('disabled');
                $("#start_date").prop('disabled', false);
                $("#end_date").prop('disabled', false);
                $("#installment_amount").prop('disabled', false);
            } else if (advance_type == 'O') {
                $('#installment').removeAttr('disabled');
                $("#start_date").prop('disabled', false);
                $("#end_date").prop('disabled', false);
                $("#installment_amount").prop('disabled', false);
            }
        });


        $("#installment").on('change', function() {
            var installment = $("#installment").val();
            var start_date = $("#start_date").val();
            var no_of_days = 30 * installment;
            var startDate = new Date(start_date);
            var nextDate = new Date(startDate.setDate(startDate.getDate() + no_of_days));

            var adv_salary_req = $("#adv_salary_req").val();
            var inst_amount = adv_salary_req / installment;
            $("#installment_amount").val(Math.round(inst_amount));

            function padNumber(num) {
                return num < 10 ? '0' + num : num;
            }

            var formatted = nextDate.getUTCFullYear() + '-' + padNumber(nextDate.getUTCMonth() + 1) + '-' +
                padNumber(nextDate.getUTCDate());

            $("#end_date").val(formatted);
        });


        $(document).ready(function() {

            var users = @json($users);
            var departments = @json($departments);
            var natures = @json($natures);
            var designations = @json($designations);
            var net_salaries = @json($net_salaries);

            // For User
            $('#emp_id').change(function() {
                var selectedUserCode = $(this).val();

                const foundUser = users.find(item => item.emp_id === selectedUserCode)
                const username = foundUser ? foundUser.emp_name : null;
                const usergrade = foundUser ? foundUser.grade : null;
                const userdesignation = foundUser ? foundUser.designation_id : null;
                const usergrosssalary = foundUser ? foundUser.gross_salary : null;
                const usernetsalary = foundUser ? foundUser.emp_id : null;
                const userinstitute = foundUser ? foundUser.institute_id : null;
                const userdepartment = foundUser ? foundUser.department_id : null;
                const usernature = foundUser ? foundUser.appointment_nature_id : null;
                // console.log(userdesignation)

                $('#grade').val(usergrade)

                $('#department_id').val(userdepartment)
                $('#institute_id').val(userinstitute)
                $('#job_nature_id').val(usernature)
                $('#designation_id').val(userdesignation)

                //Department
                const department = departments.find(dept => dept.old_departments_id1 === userdepartment);
                const departmentCode = department ? department.old_departments_id1 : '';
                const departmentName = department ? department.department_name : '';

                // console.log(`${departmentCode} - ${departmentName}`);

                $('#department_display').val(`${departmentCode} - ${departmentName}`);
                $('#department_id').val(departmentCode);


                //Nature
                const nature = natures.find(nat => nat.appointment_nature_id === usernature);
                const natureCode = nature ? nature.appointment_nature_id : '';
                const natureName = nature ? nature.appointment_nature : '';

                // console.log(`${natureCode} - ${natureName}`);

                $('#job_nature_id_display').val(`${natureCode} - ${natureName}`);
                $('#job_nature_id').val(natureCode);


                //Designation
                const designation = designations.find(desig => desig.designation_id ===
                    userdesignation);
                const designationCode = designation ? designation.designation_id : '';
                const designationName = designation ? designation.designation : '';

                // console.log(`${designationCode} - ${designationName}`);

                $('#designation_id_display').val(`${designationCode} - ${designationName}`);
                $('#designation_id').val(designationCode);


                //Net Salary
                const net_salary = net_salaries.find(salary => salary.emp_id === usernetsalary);

                const net_salaryName = net_salary ? net_salary.gross_pay : '';
                const gross_salary = net_salary ? net_salary.gross : '';

                $('#net_salary').val(net_salaryName);
                $('#gross_salary').val(gross_salary);

            })


            $('#gua_emp_id_1').change(function() {
                var selectedUserCode = $(this).val();

                const foundUser = users.find(item => item.emp_id === selectedUserCode)
                const usernature = foundUser ? foundUser.appointment_nature_id : null;


                $('#job_nature_id_1').val(usernature)

                //Nature
                const nature = natures.find(nat => nat.appointment_nature_id === usernature);
                const natureCode = nature ? nature.appointment_nature_id : '';
                const natureName = nature ? nature.appointment_nature : '';

                $('#job_nature_id_display_1').val(`${natureCode} - ${natureName}`);
                $('#job_nature_id_1').val(natureCode);
            })


            $('#gua_emp_id_2').change(function() {
                var selectedUserCode = $(this).val();

                const foundUser = users.find(item => item.emp_id === selectedUserCode)
                const usernature = foundUser ? foundUser.appointment_nature_id : null;


                $('#job_nature_id_2').val(usernature)

                //Nature
                const nature = natures.find(nat => nat.appointment_nature_id === usernature);
                const natureCode = nature ? nature.appointment_nature_id : 'Unknown Code';
                const natureName = nature ? nature.appointment_nature : 'Unknown Name';

                $('#job_nature_id_display_2').val(`${natureCode} - ${natureName}`);
                $('#job_nature_id_2').val(natureCode);
            })
        });

        $('.date').daterangepicker({
            singleDatePicker: true,
            showDropdowns: true
        });

        $('.month').daterangepicker({
            singleDatePicker: true,
            showDropdowns: true,
            minDate: moment().startOf('year'),
            maxDate: moment().endOf('year'),
            autoUpdateInput: false,
            locale: {
                format: 'MM/YYYY'
            }
        }, function(start, end, label) {
            $('.date').val(start.format('MM/YYYY'));
        });

        $(document).ready(function() {

            setInterval(() => {
                var loan_approved = $('#loan_approved').val();
                if (loan_approved > 0) {
                    var no_of_installment = $('input[name="no_of_installment"]').val();

                    var monthly_installment = loan_approved / no_of_installment;
                    $('#monthly_installment').val(monthly_installment);
                }
            })
        }, 1000);
    </script>

@endsection
