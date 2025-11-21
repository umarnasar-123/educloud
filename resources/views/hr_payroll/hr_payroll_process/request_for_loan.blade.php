@extends('layout.main')
@section('title', 'Request For Loan')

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
            <h4 class="text-themecolor">@yield('title')</h4>
        </div>

        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">HR</a></li>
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
                    <h4 class="card-title">Add New @yield('title')</h4>
                    <form id="request_for_loan" class="form pt-3">
                        @CSRF

                        <div class="nav nav-tabs" id="nav-tab" role="tablist"
                            style="gap: 3px; display: grid !important; grid-template-columns: 1fr 1fr 1fr 1fr 1fr 1fr 1fr !important;  border-block-start: 2px solid #343a40; padding-top: 10px; padding-bottom: 2%;">
                            <button class="btn Btn btn-tumblr" type="button" id="create_form">Create
                                New</button>
                            <button class="btn Btn btn-tumblr" type="submit" name="submit_type" id="save"
                                value="save">Save</button>
                            <button type="submit" class="btn Btn btn-tumblr" name="submit_type" value="save_as_draft">Save
                                as
                                Draft</button>
                            <button type="button" id="print" class="btn Btn btn-tumblr" disabled>Print</button>
                            <button id="view" class="btn Btn btn-tumblr">Listing</button>
                            <button id="form" class="btn Btn btn-tumblr">Form</button>
                        </div>

                        {{-- <form id="request_for_loan" class="form pt-3" method="POST">
                        @CSRF --}}
                        <div class="row align-items-center">
                            <div class="col">
                                <div class="form-group">
                                    <label>RFL No.</label>
                                    <div class="input-group mb-3">
                                        {{-- <input type="text" class="form-control" name="rfl_no" id="rfl_no"
                                            value="" placeholder="RFL No." aria-label="RFL No."
                                            aria-describedby="basic-addon11" readonly> --}}
                                        <span class="badge badge-success p-2 w-25 font-16"> {{ $loan_id }}</span>
                                    </div>
                                </div>
                            </div>

                            <div class="col">
                                <div class="form-group">
                                    <label>Date</label>
                                    <div class="input-group mb-3">
                                        <input type="text" name="date" id="date" required
                                            class="form-control date" placeholder="Date">
                                    </div>
                                </div>

                                @if ($errors->first('date'))
                                    <div class="text-danger">
                                        {{ $errors->first('date') }}
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="row align-items-center">
                            <div class="col">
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

                            <div class="col">
                                <div class="form-group">
                                    <label>Designation</label>
                                    <div class="input-group mb-3">

                                        <input type="text" class="form-control" id="designation_id_display"
                                            placeholder="Designation" readonly>
                                        <input type="hidden" name="designation_id" id="designation_id">

                                        {{-- <input type="text" class="form-control" name="designation_id" id="designation_id"
                                            placeholder="Designation"> --}}
                                    </div>
                                </div>

                                @if ($errors->first('designation_id'))
                                    <div class="text-danger">
                                        {{ $errors->first('designation_id') }}
                                    </div>
                                @endif

                            </div>

                            <div class="col">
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

                            <div class="col">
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
                        </div>

                        <div class="row align-items-center">
                            <div class="col">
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

                            <div class="col">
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

                            <div class="col">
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

                            <div class="col">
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

                            <div class="col">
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
                            <div class="col">
                                <div class="form-group">
                                    <label>Previous Loan Balance</label>
                                    <div class="input-group mb-3">
                                        <input type="text" class="form-control" name="pre_loan_balance"
                                            id="pre_loan_balance" placeholder="Previous Loan Balance">
                                    </div>
                                </div>
                                @if ($errors->first('pre_loan_balance'))
                                    <div class="text-danger">
                                        {{ $errors->first('pre_loan_balance') }}
                                    </div>
                                @endif
                            </div>

                            <div class="col">
                                <div class="form-group ">
                                    <label>Loan Required</label>
                                    <div class="input-group mb-3">
                                        <input type="number" name="loan_required" id="loan_required" required
                                            class="form-control" placeholder="Loan Required">
                                    </div>
                                </div>
                                @if ($errors->first('loan_required'))
                                    <div class="text-danger">
                                        {{ $errors->first('loan_required') }}
                                    </div>
                                @endif

                            </div>

                            <div class="col">
                                <div class="form-group">
                                    <label>No.of Installments</label>
                                    <div class="input-group mb-3">
                                        <input type="number" class="form-control" name="no_of_installment"
                                            id="no_of_installment" placeholder="No.of Installments">
                                    </div>
                                </div>
                                @if ($errors->first('no_of_installment'))
                                    <div class="text-danger">
                                        {{ $errors->first('no_of_installment') }}
                                    </div>
                                @endif
                            </div>

                            <div class="col">
                                <div class="form-group">
                                    <label>Monthly Installments</label>
                                    <div class="input-group mb-3">
                                        <input type="number" class="form-control" name="monthly_installment"
                                            id="monthly_installment" placeholder="Monthly Installments">
                                    </div>
                                </div>
                                @if ($errors->first('monthly_installment'))
                                    <div class="text-danger">
                                        {{ $errors->first('monthly_installment') }}
                                    </div>
                                @endif
                            </div>

                            <div class="col">
                                <div class="form-group">
                                    <label>Guarantor-1 Employee ID</label>
                                    <div class="input-group mb-3">
                                        <select name="gua_emp_id_1" id="gua_emp_id_1"
                                            class="form-control form_wrapper select2" required>
                                            <option value="" disabled selected>Select Guarantor Employee</option>
                                            @foreach ($users as $user)
                                                <option value="{{ $user->emp_id }}">{{ $user->emp_name }} - (
                                                    {{ $user->emp_id }} )
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                @if ($errors->first('gua_emp_id_1'))
                                    <div class="text-danger">
                                        {{ $errors->first('gua_emp_id_1') }}
                                    </div>
                                @endif
                            </div>

                        </div>

                        <div class="row align-items-center">

                            <div class="col">
                                <div class="form-group">
                                    <label>Job Nature</label>
                                    <div class="input-group mb-3">
                                        <input type="text" class="form-control" id="job_nature_id_display_1"
                                            placeholder="Job Nature" readonly>
                                        <input type="hidden" name="job_nature_id_1" id="job_nature_id_1">
                                    </div>
                                </div>
                            </div>

                            <div class="col">
                                <div class="form-group">
                                    <label>Graduity Balance</label>
                                    <div class="input-group mb-3">
                                        <input type="text" class="form-control" placeholder="Graduity Balance"
                                            name="gra_balance_1" id="gra_balance_1" aria-label="Graduity Balance"
                                            aria-describedby="basic-addon11">
                                    </div>
                                </div>
                            </div>

                            <div class="col">
                                <div class="form-group">
                                    <label>Guarantor-2 Employee ID</label>
                                    <div class="input-group mb-3">

                                        <select name="gua_emp_id_2" id="gua_emp_id_2"
                                            class="form-control form_wrapper select2" required>
                                            <option value="" disabled selected>Select Guarantor Employee</option>
                                            @foreach ($users as $user)
                                                <option value="{{ $user->emp_id }}">{{ $user->emp_name }} - (
                                                    {{ $user->emp_id }} )
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                @if ($errors->first('gua_emp_id_2'))
                                    <div class="text-danger">
                                        {{ $errors->first('gua_emp_id_2') }}
                                    </div>
                                @endif
                            </div>

                            <div class="col">
                                <div class="form-group">
                                    <label>Job Nature</label>
                                    <div class="input-group mb-3">
                                        <input type="text" class="form-control" id="job_nature_id_display_2"
                                            placeholder="Job Nature" readonly>
                                        <input type="hidden" name="job_nature_id_2" id="job_nature_id_2">
                                    </div>
                                </div>
                            </div>

                            <div class="col">
                                <div class="form-group">
                                    <label>Graduity Balance</label>
                                    <div class="input-group mb-3">
                                        <input type="text" class="form-control" name="gra_balance_2" id="gra_balance_2"
                                            placeholder="Graduity Balance" aria-label="Graduity Balance"
                                            aria-describedby="basic-addon11">
                                    </div>
                                </div>
                            </div>

                        </div>

                        <div class="row align-items-center">

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Loan Approved</label>
                                    <div class="input-group mb-3">
                                        <input type="number" class="form-control loan_approved" name="loan_approved"
                                            id="loan_approved" placeholder="Loan Approved" aria-label="Loan Approved"
                                            aria-describedby="basic-addon11">
                                    </div>
                                </div>
                            </div>

                            {{-- <div class="col">
                                <div class="form-group">
                                    <label>Posting Date</label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon11"><i
                                                    class="ti-user"></i></span>
                                        </div>
                                        <input type="text" class="form-control date" placeholder="Posting Date"
                                            name="posting_date" aria-label="Posting Date"
                                            aria-describedby="basic-addon11">
                                    </div>
                                </div>
                            </div> --}}

                        </div>

                        <div class="row align-items-center">

                            <div class="col">
                                <div class="form-group">
                                    <label>Reasons To Apply Loan</label>
                                    <div class="input-group mb-3">
                                        <textarea class="form-control" name="apply_loan" id="apply_loan" cols="30" rows="10"
                                            placeholder="Reasons To Apply Loan"></textarea>

                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- <div class="form-group col-md-2">
                            <button type="button" id="other_remuneration" class="btn btn-success mr-2">Load
                                Data</button>
                        </div> --}}
                </div>
                </form>
            </div>

            <div class="card card-body">
                <div class="card show_table col-md-12">

                    <div class="card-body">
                        <h4 class="card-title"></h4>
                        <h6 class="card-subtitle"></h6>
                        <div class="table-responsive  scrollitm-t-40">
                            <table id="example23"
                                class="display nowrap text-center table table-hover table-striped table-bordered"
                                cellspacing="0" width="100%">

                                <thead>
                                    <tr>
                                        <th>S.No</th>
                                        <th>RFL No</th>
                                        <th>Employee</th>

                                        <th>Loan Amount</th>
                                        <th>Loan Recovery</th>
                                        <th>Loan Balance</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    @php
                                        $count = 1;
                                        // $ttl_of_total_purchase_price = 0;
                                    @endphp

                                    {{-- @foreach ($lists as $key => $item)
                                        @php
                                            // $ttl_of_total_purchase_price += $item->ttl_of_total_purchase_price;
                                        @endphp

                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>
                                                <a href="/request/for/quotation/pdf/{{ $item->id }}">
                                                    <i style="color: #3a825f;" class="fas fa-print mr-4"></i>
                                                </a>{{ $item->id }}
                                            </td>
                                            <td>{{ date('d-m-Y', strtotime($item->date)) }}</td>
                                            <td>{{ $item->company_name }} - {{ $item->company_code }}</td>
                                            <td>{{ $item->gl_acc }} - {{ $item->gl_acc_code }}</td>
                                            <td>{{ $item->description }}</td>
                                            <td>
                                                <span
                                                    class="badge p-2 {{ $item->status == 'Active' ? 'badge-success' : 'badge-danger' }}">
                                                    {{ $item->status }}
                                                </span>
                                            </td>
                                            @php
                                                $count++;
                                            @endphp
                                        </tr>
                                    @endforeach --}}

                                </tbody>

                                {{-- <tfoot style=" color: white; background: #333F4F;">
                                    <tr>
                                        <th colspan="5">Total</th>
                                        <th></th>
                                        <th></th>
                                    </tr>
                                </tfoot> --}}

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
        $("#save").click(function() {
            // alert(1);
            $('#saved_as').val('active');
            var formData = new FormData($("#request_for_loan")[0]);
            var url =
                "{{ route('req-for-loan-submit') }}"; // the script where you handle the form input.

            $.ajax({
                type: "POST",
                enctype: 'multipart/form-data',
                url: url,
                data: formData,
                processData: false, // Important! Prevent jQuery from automatically processing the data
                contentType: false,

                beforeSend: function() {
                    $('.loader').show();
                },

                complete: function() {
                    $('.loader').hide();
                }, // serializes the form's elements.

                success: function(data) {
                    if (!data.status) {
                        if (Array.isArray(data.message)) {
                            var string = data.message.join('\n');

                        } else {
                            var string = data.message
                        }
                        swal.fire('error',
                            string, "error");
                    }

                    if (data.status) {
                        swal.fire('Operation Successful',
                            data.message, "success");
                        $('#save').prop('disabled', true);
                        $('#print').prop('disabled', false);
                        $('.submitted').prop('disabled', true);
                    }
                }
            });

            return false; // avoid to execute the actual submit of the form.
        });
        //-----------------------------------------------------------------------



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
                $('#gross_salary').val(usergrosssalary)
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
                const net_salary = net_salaries.find(salary => salary.emp_code === usernetsalary);

                const net_salaryName = net_salary ? net_salary.net_salary : '';

                $('#net_salary').val(net_salaryName);
            })


            $('#gua_emp_id_1').change(function() {
                var selectedUserCode = $(this).val();

                const foundUser = users.find(item => item.emp_id === selectedUserCode)
                const usernature = foundUser ? foundUser.appointment_nature_id : null;
                console.log(usernature)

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
                console.log(usernature)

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
