@extends('layout.main')
@section('title', 'Employees Payroll Information')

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

                    <form class="form pt-3" action="{{ route('employee.updatePayrollinformation') }}" method="POST">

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
                                {{-- <div id="dynamic-content" style="display: grid;">
                                </div> --}}
                            </div>

                        </div>

                        <div class="row mb-2 align-items-center border pt-0 py-2 rounded"
                            style="border-bottom: 10px solid #343A40 !important;">
                            <div class="col-md-12">
                                <h6 class="mb-2 border-bottom py-3 px-2 mt-0 text-white rounded-top"
                                    style="background-color: #343A40;">Payments</h6>
                            </div>

                            <div class="row align-items-center m-1">
                                <div class="col">
                                    <div class="form-group">
                                        <label>Basic Salary</label>
                                        <div class="input-group mb-3">
                                            <input type="number" class="form-control payments font-medium"
                                                id="basic_salary" name="basic_salary" placeholder="Basic Salary">
                                        </div>
                                    </div>
                                </div>

                                <div class="col">
                                    <div class="form-group">
                                        <label>Non Practising</label>
                                        <div class="input-group mb-3">
                                            <input type="number" class="form-control payments font-medium"
                                                id="non_practising" name="non_practising" placeholder="Non Practising">
                                        </div>
                                    </div>
                                </div>

                                <div class="col">
                                    <div class="form-group">
                                        <label>Special Pay</label>
                                        <div class="input-group mb-3">
                                            <input type="number" class="form-control payments font-medium" id="special_pay"
                                                name="special_pay" placeholder="Special Pay">
                                        </div>
                                    </div>
                                </div>

                                <div class="col">
                                    <div class="form-group">
                                        <label>Medical</label>
                                        <div class="input-group mb-3">
                                            <input type="number" class="form-control payments font-medium" id="medical"
                                                name="medical" placeholder="Medical">
                                        </div>
                                    </div>
                                </div>

                                <div class="col">
                                    <div class="form-group">
                                        <label>Orderly</label>
                                        <div class="input-group mb-3">
                                            <input type="number" class="form-control payments font-medium" id="orderly"
                                                name="orderly" placeholder="Orderly">
                                        </div>
                                    </div>
                                </div>

                                <div class="col">
                                    <div class="form-group">
                                        <label>Phd</label>
                                        <div class="input-group mb-3">
                                            <input type="number" class="form-control payments font-medium" id="phd"
                                                name="phd" placeholder="Phd">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row align-items-center m-1">
                                <div class="col">
                                    <div class="form-group">
                                        <label>House Rent</label>
                                        <div class="input-group mb-3">
                                            <input type="number" class="form-control payments font-medium"
                                                id="house_rent" name="house_rent" placeholder="House Rent">
                                        </div>
                                    </div>
                                </div>

                                <div class="col">
                                    <div class="form-group">
                                        <label>Entertainment</label>
                                        <div class="input-group mb-3">
                                            <input type="number" class="form-control payments font-medium"
                                                id="entertainment" name="entertainment" placeholder="Entertainment">
                                        </div>
                                    </div>
                                </div>

                                <div class="col">
                                    <div class="form-group">
                                        <label>Dearness</label>
                                        <div class="input-group mb-3">
                                            <input type="number" class="form-control payments font-medium"
                                                id="dearness" name="dearness" placeholder="Dearness">
                                        </div>
                                    </div>
                                </div>

                                <div class="col">
                                    <div class="form-group">
                                        <label>Utility</label>
                                        <div class="input-group mb-3">
                                            <input type="number" class="form-control payments font-medium"
                                                id="utility" name="utility" placeholder="Utility">
                                        </div>
                                    </div>
                                </div>

                                <div class="col">
                                    <div class="form-group">
                                        <label>Senior Post</label>
                                        <div class="input-group mb-3">
                                            <input type="number" class="form-control payments font-medium"
                                                id="senior_post" name="senior_post" placeholder="Senior Post">
                                        </div>
                                    </div>
                                </div>

                                <div class="col">
                                    <div class="form-group">
                                        <label>Opportunity</label>
                                        <div class="input-group mb-3">
                                            <input type="number" class="form-control payments font-medium"
                                                id="opportunity" name="opportunity" placeholder="Opportunity">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row align-items-center m-1">
                                <div class="col">
                                    <div class="form-group">
                                        <label>Actual Gross Pay</label>
                                        <div class="input-group mb-3">
                                            <span id="actual_gross_pay" class="badge badge-success">Total</span>
                                            <input type="hidden" name="actual_gross" id="actual_gross_pay_1">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <div class="row mb-2 align-items-center border pt-0 py-2 rounded"
                            style="border-bottom: 10px solid #343A40 !important;">
                            <div class="col-md-12">
                                <h6 class="mb-2 border-bottom py-3 px-2 mt-0 text-white rounded-top"
                                    style="background-color: #343A40;">Other Constant Allowances & Reimbursement</h6>
                            </div>

                            <div class="row align-items-center m-1">
                                <div class="col">
                                    <div class="form-group">
                                        <label>Conveyance</label>
                                        <div class="input-group mb-3">
                                            <input type="number" class="form-control constant font-medium"
                                                id="conveyance" name="conveyance" placeholder="Conveyance">
                                        </div>
                                    </div>
                                </div>

                                <div class="col">
                                    <div class="form-group">
                                        <label>Comm Allow</label>
                                        <div class="input-group mb-3">
                                            <input type="number" class="form-control constant font-medium"
                                                id="comm_allow" name="comm_allow" placeholder="Comm Allow">
                                        </div>
                                    </div>
                                </div>

                                <div class="col">
                                    <div class="form-group">
                                        <label>Additional</label>
                                        <div class="input-group mb-3">
                                            <input type="number" class="form-control constant font-medium"
                                                id="additional" name="additional" placeholder="Additional">
                                        </div>
                                    </div>
                                </div>

                                <div class="col">
                                    <div class="form-group">
                                        <label>House Rent Reimburs</label>
                                        <div class="input-group mb-3">
                                            <input type="number" class="form-control constant font-medium"
                                                id="house_rent_reimburs" name="house_rent_reimburs"
                                                placeholder="House Rent Reimburs">
                                        </div>
                                    </div>
                                </div>

                                <div class="col">
                                    <div class="form-group">
                                        <label>Transport Reimburs</label>
                                        <div class="input-group mb-3">
                                            <input type="number" class="form-control constant font-medium"
                                                id="transport_reimburs" name="transport_reimburs"
                                                placeholder="Transport Reimburs">
                                        </div>
                                    </div>
                                </div>

                                <div class="col">
                                    <div class="form-group">
                                        <label>Special Allow</label>
                                        <div class="input-group mb-3">
                                            <input type="number" class="form-control constant font-medium"
                                                id="special_allow" name="special_allow" placeholder="Special Allow">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row align-items-center m-1">
                                <div class="col">
                                    <div class="form-group">
                                        <label>OT Fixed Allow</label>
                                        <div class="input-group mb-3">
                                            <input type="number" class="form-control constant font-medium"
                                                id="ot_fixed_allow" name="ot_fixed_allow" placeholder="OT Fixed Allow">
                                        </div>
                                    </div>
                                </div>

                                <div class="col">
                                    <div class="form-group">
                                        <label>MPhil</label>
                                        <div class="input-group mb-3">
                                            <input type="number" class="form-control constant font-medium"
                                                id="mphil" name="mphil" placeholder="MPhil">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row align-items-center m-1">
                                <div class="col">
                                    <div class="form-group">
                                        <label>Total Other Constant Allowances & Reimbursement</label>
                                        <div class="input-group mb-3">
                                            <span id="total_constant" class="badge badge-success">Total</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="col">
                                    <div class="form-group">
                                        <label>Gross Pay</label>
                                        <div class="input-group mb-3">
                                            <span id="total_gross_pay" class="badge badge-success">Total</span>
                                            <input type="hidden" name="gross_pay" id="total_gross_pay_1">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <div class="row mb-2 align-items-center border pt-0 py-2 rounded"
                            style="border-bottom: 10px solid #343A40 !important;">
                            <div class="col-md-12">
                                <h6 class="mb-2 border-bottom py-3 px-2 mt-0 text-white rounded-top"
                                    style="background-color: #343A40;">Deductions</h6>
                            </div>

                            <div class="row align-items-center m-1">

                                <div class="col">
                                    <div class="form-group d-inline-block">
                                        <label>EOBI</label>
                                        <div class="input-group mb-3">
                                            <input type="checkbox" class="form-control font-medium"
                                                id="eobi" name="eobi_staus" value="1">
                                        </div>
                                    </div>
                                </div>

                                <div class="col">
                                    <div class="form-group d-inline-block">
                                        <label>Seesi</label>
                                        <div class="input-group mb-3">
                                            <input type="checkbox" class="form-control font-medium"
                                                id="seesi" name="seesi_status" value="1">
                                        </div>
                                    </div>
                                </div>

                                <div class="col">
                                    <div class="form-group d-inline-block">
                                        <label>PF</label>
                                        <div class="input-group mb-3">
                                            <input type="checkbox" class="form-control font-medium" id="pf_status"
                                                name="pf_status" value="1" placeholder="PF">
                                            <input type="text" class="form-control font-medium"
                                                id="pf" name="pf" placeholder="PF">
                                        </div>
                                    </div>
                                </div>

                                <div class="col">
                                    <div class="form-group d-inline-block">
                                        <label>Rebate</label>
                                        <div class="input-group mb-3">
                                            <input type="checkbox" class="form-control font-medium" id="rebate"
                                                name="rebate" value="1">
                                        </div>
                                    </div>
                                </div>

                                <div class="col">
                                    <div class="form-group">
                                        <label>Income Tax</label>
                                        <div class="input-group mb-3">
                                            <input type="number" class="form-control deduction font-medium"
                                                id="income_tax" name="income_tax" placeholder="Income Tax">
                                        </div>
                                    </div>
                                </div>

                                <div class="col">
                                    <div class="form-group">
                                        <label>Medical Insurance</label>
                                        <div class="input-group mb-3">
                                            <input type="number" class="form-control deduction font-medium"
                                                id="medical_insurance" name="medical_insurance"
                                                placeholder="Medical Insurance">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row align-items-center m-1">
                                <div class="col">
                                    <div class="form-group">
                                        <label>Total Deduction</label>
                                        <div class="input-group mb-3">
                                            <span id="total_deduction" class="badge badge-success">Total</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row align-items-center m-1">

                            <div class="col">
                                <div class="form-group">
                                    <label>Net Pay</label>
                                    <div class="input-group mb-3">
                                        <span id="net_pay" class="badge badge-success">Total</span>
                                    </div>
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

            var users = @json($users);
            var emp_payroll_info = @json($emp_payroll_info);
            var departments = @json($departments);
            var olddepartments = @json($olddepartments);
            var natures = @json($natures);
            var designations = @json($designations);
            var net_salaries = @json($net_salaries);
            var bloods = @json($bloods);
            var nationalities = @json($nationalities);
            var projects = @json($projects);
            var provincies = @json($provinces);
            var cities = @json($cities);
            var name_title = @json($name_title);

            // For User
            $('#emp_id').change(function() {
                var selectedUserCode = $(this).val();

                const EmpCode = selectedUserCode;

                $.ajax({
                    type: "POST",
                    url: '{{ route('emp-search') }}',
                    data: {
                        search_emp: EmpCode,
                        _token: '{{ csrf_token() }}' // Include CSRF token
                    },
                    success: function(response) {
                        $('#dynamic-content').html(response.response.content);
                        $('.img-fluid').hide();
                    }
                });

                var imageUrl = "/public/profile_images/" + EmpCode +
                    ".jpg";
                console.log(EmpCode, imageUrl);

                // Set the src attribute of the image
                $("#emp_img").attr("src", imageUrl);


                const foundUser = emp_payroll_info.find(item => item.emp_id === selectedUserCode)
                const foundEmp = users.find(item => item.emp_id === selectedUserCode)

                const userid = foundUser ? foundUser.emp_id : null;
                const userbasicsalary = foundUser ? foundUser.basic_salary : null;
                const usernonpractising = foundUser ? foundUser.non_practising : null;
                const userspecialpay = foundUser ? foundUser.special_pay : null;
                const usermedical = foundUser ? foundUser.medical : null;
                const userorderly = foundUser ? foundUser.orderly : null;
                const userphd = foundUser ? foundUser.phd : null;
                const userhouserent = foundUser ? foundUser.house_rent : null;
                const userentertainment = foundUser ? foundUser.entertainment : null;
                const userdearness = foundUser ? foundUser.dearness : null;
                const userutility = foundUser ? foundUser.utility : null;
                const userseniorpost = foundUser ? foundUser.senior_post : null;
                const useropportunity = foundUser ? foundUser.opportunity : null;
                const userconveyance = foundUser ? foundUser.conveyance : null;
                const usercommallow = foundUser ? foundUser.comm_allow : null;
                const useradditional = foundUser ? foundUser.additional : null;
                const userhouserentreimburs = foundUser ? foundUser.house_rentreimburs : null;
                const usertransportreimburs = foundUser ? foundUser.transport_reimburs : null;
                const userspecialallow = foundUser ? foundUser.special_allow : null;
                const userotfixedallow = foundUser ? foundUser.otfixed_allow : null;
                const usermphil = foundUser ? foundUser.mphil : null;
                const uservisiting = foundUser ? foundUser.visiting : null;
                const userexamination = foundUser ? foundUser.examination : null;
                const userhofficers = foundUser ? foundUser.h_officers : null;
                const userfcps = foundUser ? foundUser.fcps : null;
                const usertrainee = foundUser ? foundUser.trainee : null;
                const userdailywages = foundUser ? foundUser.daily_wages : null;
                const userovertime = foundUser ? foundUser.over_time : null;
                const usertransportallow = foundUser ? foundUser.transp_allow : null;
                const usersupplem = foundUser ? foundUser.supplem : null;
                const userarreas = foundUser ? foundUser.increment_or_arreas : null;
                const usergratuity = foundUser ? foundUser.gratuity : null;
                const userleaveencash = foundUser ? foundUser.leave_encash : null;
                const userotherallowances = foundUser ? foundUser.other_allowances : null;
                const usereobi = foundUser ? foundUser.eobi_status : null;
                const userseesi = foundUser ? foundUser.seesi_status : null;
                const userincometax = foundUser ? foundUser.income_tax : null;
                const userpf = foundUser ? foundUser.pf : null;
                const usermedicalinsurance = foundUser ? foundUser.medical_insurance : null;
                const userpfstatus = foundUser ? foundUser.pf_status : null;
                const userrebate = foundEmp ? foundEmp.rebate : null;

                const pfCheckbox = document.getElementById('pf_status');
                const eobiCheckbox = document.getElementById('eobi');
                const seesiCheckbox = document.getElementById('seesi');
                const rebateCheckbox = document.getElementById('rebate');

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

                        console.log("departmentName: ", departmentName);
                    }
                });

                const empstatus = foundEmp ? foundEmp.emp_status : null;

                //Name Title
                const title = name_title.find(tit => tit.name_title_id ===
                    empnametitle);
                const titleCode = title ? title.name_title_id : '';
                const titleName = title ? title.name_title : '';

                //$('#designation_id_display').val(`${titleCode} - ${titleName}`);
                //$('#designation_id').val(designationCode);

                //Old Department
                const olddepartment = olddepartments.find(de => de.department_id ===
                    empdepartment);
                const olddepartmentCode = olddepartment ? olddepartment.department_id : '';
                const olddepartmentName = olddepartment ? olddepartment.department_name : '';

                $('#designation_id_display').val(`${olddepartmentCode} - ${olddepartmentName}`);

                console.log(olddepartmentName, 'olddepartmentName');

                //$('#designation_id').val(designationCode);

                //Designation
                const designation = designations.find(desig => desig.designation_id ===
                    empdesignation);
                const designationCode = designation ? designation.designation_id : '';
                const designationName = designation ? designation.designation : '';

                $('#designation_id_display').val(`${designationCode} - ${designationName}`);
                //$('#designation_id').val(designationCode);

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

                if (userrebate == "1") {
                    rebateCheckbox.checked = true;
                } else {
                    rebateCheckbox.checked = false;
                    0
                }

                if (userpfstatus == "1") {
                    pfCheckbox.checked = true;
                } else {
                    pfCheckbox.checked = false;
                }

                if (usereobi == "1") {
                    eobiCheckbox.checked = true;
                } else {
                    eobiCheckbox.checked = false;
                }

                if (userseesi == "1") {
                    seesiCheckbox.checked = true;
                } else {
                    seesiCheckbox.checked = false;
                }

                //console.log(empname, empfather, 'empfather')

                $('#employee_id').val(userid)
                $('#basic_salary').val(userbasicsalary)
                $('#non_practising').val(usernonpractising)
                $('#special_pay').val(userspecialpay)
                $('#medical').val(usermedical)
                $('#orderly').val(userorderly)
                $('#phd').val(userphd)
                $('#house_rent').val(userhouserent)
                $('#entertainment').val(userentertainment)
                $('#dearness').val(userdearness)
                $('#utility').val(userutility)
                $('#senior_post').val(userseniorpost)
                $('#opportunity').val(useropportunity)
                $('#conveyance').val(userconveyance)
                $('#comm_allow').val(usercommallow)
                $('#additional').val(useradditional)
                $('#house_rent_reimburs').val(userhouserentreimburs)
                $('#transport_reimburs').val(usertransportreimburs)
                $('#special_allow').val(userspecialallow)
                $('#ot_fixed_allow').val(userotfixedallow)
                $('#mphil').val(usermphil)
                $('#visiting').val(uservisiting)
                $('#examination').val(userexamination)
                $('#h_officers').val(userhofficers)
                $('#userfcps').val(userfcps)
                $('#trainee').val(usertrainee)
                $('#daily_wages').val(userdailywages)
                $('#over_time').val(userovertime)
                $('#transport_allow').val(usertransportallow)
                $('#supplem').val(usersupplem)
                $('#arreas').val(userarreas)
                $('#gratuity').val(usergratuity)
                $('#leave_encash').val(userleaveencash)
                $('#other_allowances').val(userotherallowances)
               // $('#eobi').val(usereobi)
               // $('#sessi').val(userseesi)
                $('#income_tax').val(userincometax)
                $('#pf').val(userpf)
                // $('#rebate').val(userrebate)
                // $('#pf_status').val(userpfstatus)
                $('#medical_insurance').val(usermedicalinsurance)

                $('#emp_name').val(empname)
                $('#emp_father').val(empfather)

                calculatePaymentTotal();
                calculateConstantTotal();
                calculateDeductionTotal();
                calculateGrossPayTotal();
                calculateNetPayTotal();

                function calculatePaymentTotal() {
                    let total = 0;

                    $('.payments').each(function() {
                        let value = parseFloat($(this).val()) || 0;
                        total += value;
                    });

                    $('#actual_gross_pay').text(total.toFixed(2));
                    $('#actual_gross_pay_1').val(total);
                }

                $('.payments').on('keyup', function() {
                    calculatePaymentTotal();
                });


                function calculateConstantTotal() {
                    let total = 0;

                    $('.constant').each(function() {
                        let value = parseFloat($(this).val()) || 0;
                        total += value;
                    });

                    $('#total_constant').text(total.toFixed(2));
                }

                $('.constant').on('keyup', function() {
                    calculateConstantTotal();
                });


                function calculateDeductionTotal() {
                    let total = 0;

                    $('.deduction').each(function() {
                        let value = parseFloat($(this).val()) || 0;
                        total += value;
                    });

                    $('#total_deduction').text(total.toFixed(2));
                }

                $('.deduction').on('keyup', function() {
                    calculateDeductionTotal();
                });


                function calculateGrossPayTotal() {
                    let actual_gross_pay = parseFloat($('#actual_gross_pay').text()) || 0;
                    let total_constant = parseFloat($('#total_constant').text()) || 0;

                    let constant_gross = actual_gross_pay + total_constant;

                    //console.log(constant_gross, 'constant_gross');

                    $('#total_gross_pay').text(constant_gross.toFixed(2));
                    $('#total_gross_pay_1').val(constant_gross);
                }

                $('.constant, .payments').on('keyup', function() {
                    calculateGrossPayTotal();
                });

                function calculateNetPayTotal() {
                    let total_gross_pay = parseFloat($('#total_gross_pay').text()) || 0;
                    let total_deduction = parseFloat($('#total_deduction').text()) || 0;

                    let net_pay = total_gross_pay - total_deduction;

                    //console.log(net_pay, 'net_pay');

                    $('#net_pay').text(net_pay.toFixed(2));
                }

                $('.constant, .payments, .deduction').on('keyup', function() {
                    calculateNetPayTotal();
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

        $('.date').daterangepicker({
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
