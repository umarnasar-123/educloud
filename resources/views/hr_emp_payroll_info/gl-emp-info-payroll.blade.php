@extends('layout.main')
@section('title', 'Gl Employees Information Payroll')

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

        .emp_img:hover {
            transform: scale(1.4);
            box-shadow: 0 8px 34px 6px #008000 !important;
            transition: .3s ease-in !important;
        }

        .hod_img:hover {
            transform: scale(1.4);
            box-shadow: 0 8px 34px 6px #008000 !important;
            transition: .3s ease-in !important;
        }

        label {
            font-weight: 600 !important;
        }

        .btn-clr {
            background-color: #333f4f;
            color: #fff;
        }

        .btn-clr:hover {
            color: #333f4f;
            background: #fff;
            border: 1px solid #333f4f;
            transition: 0.8s;
            -webkit-transition-duration: 0.4s;
            transition-duration: 0.4s;
            box-shadow: 0 12px 16px 0 rgba(0, 0, 0, 0.24), 0 17px 50px 0 rgba(0, 0, 0, 0.19);
        }

        .btn-facebook:hover {
            color: #333f4f;
            background: #fff;
            border: 1px solid rgba(59 89 152);
            transition: 0.8s;
            -webkit-transition-duration: 0.4s;
            transition-duration: 0.4s;
            box-shadow: 0 12px 16px 0 rgba(59 89 152), 0 17px 50px 0 rgba(59 89 152);
        }

        .btn-linkedin:hover {
            color: #333f4f;
            background: #fff;
            border: 1px solid rgba(0 123 182);
            transition: 0.8s;
            -webkit-transition-duration: 0.4s;
            transition-duration: 0.4s;
            box-shadow: 0 12px 16px 0 rgba(0 123 182), 0 17px 50px 0 rgba(0 123 182);
        }

        .badge {
            padding: 5px 25px;
        }

        .card1 {
            border: 1px solid #ccc;
            border-radius: 15px;
            padding: 20px;
            margin: 20px;
            width: 100%;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.6);
            text-align: center;
            text-transform: capitalize;
        }

        .card1 h2 {
            margin: 10px 0;
            font-size: 24px;
        }

        .card1 p {
            margin: 5px 0;
            font-size: 18px;
            color: #555;
        }

        .card1:hover {
            box-shadow: 0 5px 10px rgb(0 194 146);
            transition: 2s;
            background: #343a40;
            color: #fff !important;
        }

        .card1:hover p {
            color: #fff !important;
            transition: 2s;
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
                    <h4 class="card-title">@yield('title')</h4>

                    <form class="form pt-3" action="{{ route('employee.glEmpInfoPayrollUpdate') }}" method="POST">

                        @csrf

                        <div style="place-content: space-evenly;" class="row align-items-center">

                            <div class="col-md-4">
                                <div class="form-group">
                                    <div class="white-box text-center aos-init aos-animate" data-aos="fade-down"
                                        data-aos-easing="linear" data-aos-duration="2000">
                                        <img style="width: 150px;height: 150px;object-fit: cover;object-position: 25% 25%; border: 5px solid #4cd4b2;border-radius: 20px;"
                                            class="emp_img mb-1" id="emp_img" src="/public/profile_images/dummy.jpg">
                                    </div>
                                </div>

                                <div class="form-group text-center">
                                    <label>Employee ID</label>
                                    <div class="input-group mb-3">
                                        <select name="emp_id" id="emp_id"
                                            class="form-control form_wrapper select2 font-medium" required>
                                            <option disabled selected>Select Employee</option>
                                            @foreach ($users as $user)
                                                <option value="{{ $user->emp_id }}">{{ $user->emp_name }} - (
                                                    {{ $user->emp_id }} )
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div id="emp_details" class="emp_details" style="display: grid;">
                                    <div id="employeeCard" class="card1">
                                        <h2 class="badge badge-success">Employee Details</h2>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <div class="row mb-2 align-items-center border pt-0 py-2 rounded"
                            style="border-bottom: 10px solid #343A40 !important;">
                            <div class="col-md-12">
                                <h6 class="mb-2 border-bottom py-3 px-2 mt-0 text-white rounded-top"
                                    style="background-color: #343A40;">Gl Employees Information Payroll</h6>
                            </div>

                            <div class="row align-items-center m-1">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>CNIC</label>
                                        <div class="input-group mb-3">
                                            <input type="text" class="form-control payments font-medium" id="cnic"
                                                name="cnic" placeholder="CNIC">
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Ntn No</label>
                                        <div class="input-group mb-3">
                                            <input type="text" class="form-control payments font-medium" id="ntn_no"
                                                name="ntn_no" placeholder="Ntn No">
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Phone</label>
                                        <div class="input-group mb-3">
                                            <input type="text" class="form-control payments font-medium" id="phone"
                                                name="phone" placeholder="Phone">
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Account No</label>
                                        <div class="input-group mb-3">
                                            <input type="text" class="form-control payments font-medium" id="account_no"
                                                name="account_no" placeholder="Account No">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-5">
                                <div class="form-group">
                                    <label>Email</label>
                                    <div class="input-group mb-3">
                                        <input type="text" class="form-control payments font-medium" id="email"
                                            name="email" placeholder="Email">
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-7">
                                <div class="form-group">
                                    <label>Address</label>
                                    <div class="input-group mb-3">
                                        <input type="text" class="form-control payments font-medium" id="address"
                                            name="address" placeholder="Address">
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group text-center">
                                    <label>Bank Name</label>
                                    <div class="input-group mb-3">
                                        <select name="bank_name" id="bank_name"
                                            class="form-control form_wrapper select2 font-medium">
                                            <option disabled selected>Select Bank Name</option>
                                            <option value="UBL">UBL</option>
                                            <option value="BAH KHI">BAH KHI</option>
                                            <option value="MEEZAN-BANK">MEEZAN-BANK</option>
                                            <option value="ABL">ABL</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group text-center">
                                    <label>Appointment Nature</label>
                                    <div class="input-group mb-3">
                                        <select name="app_nature" id="app_nature"
                                            class="form-control form_wrapper select2 font-medium">
                                            <option disabled selected>Select Nature</option>
                                            @foreach ($appointment_nature as $nature)
                                                <option value="{{ $nature->appointment_nature }}">
                                                    {{ $nature->appointment_nature }} - (
                                                    {{ $nature->shortcode }} )
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group text-center">
                                    <label>Account Type</label>
                                    <div class="input-group mb-3">
                                        <select name="account_type" id="account_type"
                                            class="form-control form_wrapper select2 font-medium">
                                            <option disabled selected>Select Account Type</option>
                                            <option value="Current">Current</option>
                                            <option value="Cheque">Cheque</option>
                                            <option value="Cash">Cash</option>
                                        </select>
                                    </div>
                                </div>
                            </div>


                            <div class="col-md-5">
                                <div class="form-group">
                                    <label>Remarks</label>
                                    <div class="input-group mb-3">
                                        <input type="text" class="form-control payments font-medium" id="remarks"
                                            name="remarks" placeholder="Remarks">
                                    </div>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-clr" id="save_emp">Save</button>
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
        $(document).ready(function() {
            const upperCaseFirstLetter = string =>
                `${string.slice(0, 1).toUpperCase()}${string.slice(1)}`;

            const lowerCaseAllWordsExceptFirstLetters = string =>
                string.replaceAll(/\S*/g, word =>
                    `${word.slice(0, 1)}${word.slice(1).toLowerCase()}`
                );
            var users = @json($users);
            var gl_emp_info_payroll = @json($gl_emp_info_payroll);
            var departments = @json($departments);
            var olddepartments = @json($olddepartments);
            var natures = @json($natures);
            var designations = @json($designations);
            var net_salaries = @json($net_salaries);
            var projects = @json($projects);
            var appointment_nature = @json($appointment_nature);
            var name_title = @json($name_title);

            // For User
            $('#emp_id').change(function() {
                var selectedUserCode = $(this).val();

                const EmpCode = selectedUserCode;
                var imageUrl = "/public/profile_images/" + EmpCode + ".jpg";

                // Set the src attribute of the image and handle error with onerror
                $("#emp_img").attr("src", imageUrl).on("error", function() {
                    $(this).attr("src", "/public/profile_images/dummy.jpg");
                });

                console.log(EmpCode, imageUrl);

                const foundUser = gl_emp_info_payroll.find(item => item.emp_id === selectedUserCode)
                const foundEmp = users.find(item => item.emp_id === selectedUserCode)

                const userid = foundUser ? foundUser.emp_id : null;
                const usercnic = foundUser ? foundUser.cnic : null;
                const userntnno = foundUser ? foundUser.ntn_no : null;
                const userphone = foundUser ? foundUser.phone : null;
                const useremail = foundUser ? foundUser.email : null;
                const userremarks = foundUser ? foundUser.remarks : null;
                const useraddress = foundUser ? foundUser.address : null;
                const useraccountno = foundUser ? foundUser.account_no : null;
                const userappnature = foundUser ? foundUser.app_nature : null;
                const userbankname = foundUser ? foundUser.bank_name : null;
                const useraccounttype = foundUser ? foundUser.account_type : null;
                const userbirthdate = foundUser ? foundUser.birth_date : null;
                const userjoiningdate = foundUser ? foundUser.joining_date : null;
                const userexpirydate = foundUser ? foundUser.expiry_date : null;
                const userrenewaldate = foundUser ? foundUser.renewal_date : null;

                const appnatureOutput = upperCaseFirstLetter(lowerCaseAllWordsExceptFirstLetters(
                    userappnature));

                const banknameOutput = upperCaseFirstLetter(lowerCaseAllWordsExceptFirstLetters(
                    userbankname));

                const accounttypeOutput = upperCaseFirstLetter(lowerCaseAllWordsExceptFirstLetters(
                    useraccounttype));

                //console.log(userbankname.toUpperCase(), 'userbankname');
                //console.log(userbankname, 'userbankname111');

                const empname = foundEmp ? foundEmp.emp_name : null;
                const empfather = foundEmp ? foundEmp.father_name : null;
                const empdesignation = foundEmp ? foundEmp.designation_id : null;
                const empdepartment = foundEmp ? foundEmp.department_id : null;
                const empproject = foundEmp ? foundEmp.project_id : null;
                const empnametitle = foundEmp ? foundEmp.name_title_id : null;

                var departmentName = '';
                var departmentId = foundEmp.department_id;

                var departments = <?php echo json_encode($departments); ?>;
                departments.forEach(dept => {
                    if (dept.old_departments_id1 === departmentId ||
                        dept.old_departments_id2 === departmentId ||
                        dept.old_departments_id3 === departmentId ||
                        dept.old_departments_id4 === departmentId ||
                        dept.old_departments_id5 === departmentId ||
                        dept.old_departments_id6 === departmentId ||
                        dept.old_departments_id7 === departmentId ||
                        dept.old_departments_id8 === departmentId ||
                        dept.old_departments_id9 === departmentId) {
                        departmentName = dept.department_name;
                    }
                });

                const empstatus = foundEmp ? foundEmp.emp_status : null;

                //Name Title
                const title = name_title.find(tit => tit.name_title_id ===
                    empnametitle);
                const titleCode = title ? title.name_title_id : '';
                const titleName = title ? title.name_title : '';

                //Old Department
                const olddepartment = olddepartments.find(de => de.department_id ===
                    empdepartment);
                const olddepartmentCode = olddepartment ? olddepartment.department_id : '';
                const olddepartmentName = olddepartment ? olddepartment.department_name : '';

                $('#designation_id_display').val(`${olddepartmentCode} - ${olddepartmentName}`);

                //Designation
                const designation = designations.find(desig => desig.designation_id ===
                    empdesignation);
                const designationCode = designation ? designation.designation_id : '';
                const designationName = designation ? designation.designation : '';

                $('#designation_id_display').val(`${designationCode} - ${designationName}`);

                //Project
                const project = projects.find(pro => pro.project_id ===
                    empproject);
                const projectCode = project ? project.project_id : '';
                const projectName = project ? project.project : '';

                $('#designation_id_display').val(`${projectCode} - ${projectName}`);
                $('#designation_id').val(projectCode);

                const cardDiv = document.getElementById('employeeCard');

                cardDiv.innerHTML = `
                <h1 style="color: #4cd4b2;font-weight: 500;font-size: 30px;">${titleName  ? titleName : ''}
                    ${empname ? empname : 'Employee Not Found'}
                    <span class="badge badge-success" style="font-size: 35%; color: #fff;">(${empstatus})</span>
                </h1>
                <p>${empfather ? empfather : 'N/A'}</p>
                <p>${designationName ? designationName : 'Designation Not Found'}</p>
                <p>${departmentName ? departmentName : 'Department Not Found'}</p>
                <p>${olddepartmentName ? olddepartmentName : 'Designation Not Found'}</p>
                <p>${projectName ? projectName : 'Project Not Found'}</p>
                `;

                $('#emp_name').val(empname)
                $('#emp_father').val(empfather)
                $('#employee_id').val(userid)
                $('#cnic').val(usercnic)
                $('#ntn_no').val(userntnno)
                $('#phone').val(userphone)
                $('#email').val(useremail)
                $('#remarks').val(userremarks)
                $('#address').val(useraddress)
                $('#account_no').val(useraccountno)
                $('#birth_date').val(userbirthdate);
                $('#joining_date').val(userjoiningdate)
                $('#expiry_date').val(userexpirydate)
                $('#renewal_date').val(userrenewaldate)

                $('#app_nature').val(appnatureOutput).trigger('change');
                $('#bank_name').val(banknameOutput.toUpperCase()).trigger('change');
                $('#account_type').val(accounttypeOutput).trigger('change');

                calculatePaymentTotal();
                calculateConstantTotal();
                calculateDeductionTotal();
                calculateGrossPayTotal();
                calculateNetPayTotal();
                calculateUnpaidTotal();
                calculateUnpaidGrossPayTotal();


                function calculatePaymentTotal() {
                    let total = 0;

                    $('.payments').each(function() {
                        let value = parseFloat($(this).val()) || 0;
                        total += value;
                    });

                    $('#actual_gross_pay').text(total.toFixed(2));
                    $('#actual_gross_pay_1').val(total);
                }

                $('.constant, .payments, .deduction, .unpaid').on('keyup', function() {
                    calculatePaymentTotal();
                });


                function calculateConstantTotal() {
                    let total = 0;

                    $('.constant').each(function() {
                        let value = parseFloat($(this).val()) || 0;
                        total += value;
                    });

                    $('#total_constant').text(total.toFixed(2));
                    $('#total_constant_1').val(total);
                }

                $('.constant, .payments, .deduction, .unpaid').on('keyup', function() {
                    calculateConstantTotal();
                });


                function calculateUnpaidTotal() {
                    let total = 0;

                    $('.unpaid').each(function() {
                        let value = parseFloat($(this).val()) || 0;
                        total += value;
                    });

                    $('#total_unpaid').text(total.toFixed(2));
                }

                $('.constant, .payments, .deduction, .unpaid').on('keyup', function() {
                    calculateUnpaidTotal();
                });


                function calculateDeductionTotal() {
                    let total = 0;

                    $('.deduction').each(function() {
                        let value = parseFloat($(this).val()) || 0;
                        total += value;
                    });

                    $('#total_deduction').text(total.toFixed(2));
                    $('#total_deduction_1').val(total);
                }

                $('.constant, .payments, .deduction, .unpaid').on('keyup', function() {
                    calculateDeductionTotal();
                });


                function calculateGrossPayTotal() {
                    let actual_gross_pay = parseFloat($('#actual_gross_pay').text()) || 0;
                    let total_constant = parseFloat($('#total_constant').text()) || 0;

                    let constant_gross = actual_gross_pay + total_constant;

                    $('#total_gross_pay').text(constant_gross.toFixed(2));
                    $('#total_gross_pay_1').val(constant_gross);
                }

                $('.constant, .payments, .deduction, .unpaid').on('keyup', function() {
                    calculateGrossPayTotal();
                });


                function calculateNetPayTotal() {
                    let total_gross_pay = parseFloat($('#total_gross_pay').text()) || 0;
                    let total_deduction = parseFloat($('#total_deduction').text()) || 0;

                    let net_pay = total_gross_pay - total_deduction;

                    $('#net_pay').text(net_pay.toFixed(2));
                    $('#net_pay_1').val(net_pay);
                }

                $('.constant, .payments, .deduction, .unpaid').on('keyup', function() {
                    calculateNetPayTotal();
                });


                function calculateUnpaidGrossPayTotal() {
                    let total_gross_pay = parseFloat($('#total_gross_pay').text()) || 0;
                    let total_unpaid = parseFloat($('#total_unpaid').text()) || 0;

                    let total_unpaid_gross_pay = total_gross_pay + total_unpaid;

                    $('#total_unpaid_gross').text(total_unpaid_gross_pay.toFixed(2));
                    $('#total_unpaid_gross_1').val(total_unpaid_gross_pay);
                }

                $('.constant, .payments, .deduction, .unpaid').on('keyup', function() {
                    calculateUnpaidGrossPayTotal();
                });
            })

            $('#employee_image').change(function() {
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

        $('.birth_date').daterangepicker({
            singleDatePicker: true,
            showDropdowns: true,
            autoUpdateInput: false, // This prevents the default value from being set
            locale: {
                format: 'YYYY-MM-DD' // Ensure the format matches your date format
            }
        });

        $('.joining_date').daterangepicker({
            singleDatePicker: true,
            showDropdowns: true
        });

        $('.expiry_date').daterangepicker({
            singleDatePicker: true,
            showDropdowns: true
        });

        $('.renewal_date').daterangepicker({
            singleDatePicker: true,
            showDropdowns: true
        });

        $('.leaving_date').daterangepicker({
            singleDatePicker: true,
            showDropdowns: true
        });


        $(document).ready(function() {
            // Check if emp_id is in the session
            @if (session('emp_id'))
                var empId = "{{ session('emp_id') }}";
                $('#emp_id').val(empId).change(); // Set the value and trigger change event
            @endif
        });
    </script>

@endsection
