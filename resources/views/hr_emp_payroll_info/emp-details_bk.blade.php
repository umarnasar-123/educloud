@extends('layout.main')
@section('title', 'Employee Details')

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
            transform: scale(1.5);
            box-shadow: 0 8px 34px 6px #008000 !important;
            transition: .3s ease-in !important;
        }

        .hod_img:hover {
            transform: scale(1.5);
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
            color: #3b5998 !important;
            background: #fff;
            border: 1px solid #3b5998;
            transition: 0.8s;
            -webkit-transition-duration: 0.4s;
            transition-duration: 0.4s;
            box-shadow: 0 12px 16px 0 #3b5998, 0 17px 50px #3b5998;
        }

        .btn-facebook:hover svg {
            fill: #3B5998;
            transition: fill 0.3s ease;
        }

        .btn-linkedin:hover {
            color: #007bb6 !important;
            background: #fff;
            border: 1px solid #007bb6;
            transition: 0.8s;
            -webkit-transition-duration: 0.4s;
            transition-duration: 0.4s;
            box-shadow: 0 12px 16px 0 #007bb6, 0 17px 50px 0 #007bb6;
        }

        .btn-linkedin:hover svg {
            fill: #007bb6;
            transition: fill 0.3s ease;
        }

        .card1:hover {
            box-shadow: 0 5px 10px rgb(0 194 146);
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
                    <form id="emp_details" class="form pt-3">
                        @CSRF

                        <div style="place-content: space-evenly;" class="row align-items-center">

                            {{-- <div class="col-md-1">
                                <div class="form-group">
                                    <label>Employee ID</label>
                                    <div class="input-group mb-3">
                                        <input style="font-weight: 600;" type="text"
                                            class="form-control bg-success text-secondary font-medium" id="employee_id"
                                            placeholder="Employee ID" readonly>
                                    </div>
                                </div>
                            </div> --}}

                            <div class="col-md-2">
                                <div class="form-group">
                                    <div class="white-box text-center aos-init aos-animate" data-aos="fade-down"
                                        data-aos-easing="linear" data-aos-duration="2000">
                                        <img style="width: 150px;height: 150px;object-fit: cover;object-position: 25% 25%; border: 5px solid #4cd4b2;border-radius: 20px;"
                                            class="emp_img mb-3" id="emp_img" src="/public/profile_images/dummy.jpg">
                                    </div>
                                </div>
                                {{-- <div class="input-group mb-3">
                                    <input style="font-weight: 600;color:#fff;" type="text"
                                        class="btn btn-clr bg-success text-secondary font-medium text-center"
                                        id="employee_id" placeholder="Employee ID" readonly>
                                </div> --}}
                                <div class="input-group mb-3">
                                    <input style="font-weight: 600;color:#fff;" type="text"
                                        class="form-control bg-success text-secondary font-medium text-center"
                                        id="employee_id" placeholder="Employee ID" readonly>
                                </div>
                            </div>

                            {{-- <div class="col-md-4">
                                <div class="form-group">
                                    <label>Employee HOD</label>
                                    <div class="input-group mb-3">
                                        <input style="font-weight: 600;" type="text"
                                            class="form-control bg-success text-secondary font-medium" id="hod_id_display"
                                            placeholder="Employee HOD" readonly>
                                    </div>
                                </div>
                            </div> --}}

                            <div class="col-md-4">
                                <div class="form-group">
                                    <div class="white-box text-center aos-init aos-animate" data-aos="fade-down"
                                        data-aos-easing="linear" data-aos-duration="2000">
                                        <img style="width: 150px;height: 150px;object-fit: cover;object-position: 25% 25%; border: 5px solid #4cd4b2;border-radius: 20px;"
                                            class="hod_img mb-3" id="hod_img" src="/public/profile_images/dummy.jpg">
                                    </div>
                                </div>
                                <div class="input-group mb-3">
                                    <input style="font-weight: 600;color:#fff;" type="text"
                                        class="form-control bg-success text-secondary font-medium text-center"
                                        id="hod_id_display" placeholder="Employee HOD" readonly>
                                </div>
                            </div>

                        </div>

                        <div class="row align-items-center">

                            <div class="col-md-8">
                                <div class="form-group">
                                    <label>Employee ID</label>
                                    <div class="input-group mb-3">
                                        <select name="emp_id" id="emp_id"
                                            class="form-control form_wrapper select2 font-medium" required>
                                            <option disabled selected>Select Employee</option>
                                            @foreach ($users as $user)
                                                <option value="{{ $user->emp_id }}">{{ $user->emp_name }} - (
                                                    {{ $user->emp_id }} ) => ( {{ $user->emp_status }} ) => (
                                                    {{ $user->cell_no }} ) => ( {{ $user->faculty }} -
                                                    {{ $user->faculty_short_name }})
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Father Name</label>
                                    <div class="input-group mb-3">
                                        <input type="text" class="form-control font-medium" id="father_name"
                                            placeholder="Father Name" readonly>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-1">
                                <div class="form-group">
                                    <label>Joining Date</label>
                                    <div class="input-group mb-3">
                                        <input type="text" class="form-control font-medium" id="initial_joining_date"
                                            placeholder="Joining Date" readonly>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <div class="row align-items-center">

                            <div class="col-md-1">
                                <div class="form-group">
                                    <label>DOB</label>
                                    <div class="input-group mb-3">
                                        <input type="text" class="form-control font-medium" id="dob"
                                            placeholder="DOB" readonly>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-1">
                                <div class="form-group">
                                    <label>Age</label>
                                    <div class="input-group mb-3">
                                        <input type="text" class="form-control font-medium" id="calculate_age"
                                            placeholder="Age" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-1">
                                <div class="form-group">
                                    <label>Grade</label>
                                    <div class="input-group mb-3">
                                        <input type="text" class="form-control font-medium" id="grade"
                                            placeholder="Grade" readonly>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-1">
                                <div class="form-group">
                                    <label>Pay Scale</label>
                                    <div class="input-group mb-3">
                                        <input type="text" class="form-control font-medium" id="pay_scale"
                                            placeholder="Pay Scale" readonly>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Office Email</label>
                                    <div class="input-group mb-3">
                                        <input type="text" class="form-control font-medium" id="office_email"
                                            placeholder="Office Email" readonly>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Personal Email</label>
                                    <div class="input-group mb-3">
                                        <input type="text" class="form-control font-medium" id="personal_email"
                                            placeholder="Personal Email" readonly>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-1">
                                <div class="form-group">
                                    <label>Type</label>
                                    <div class="input-group mb-3">
                                        <input type="text" class="form-control font-medium" id="type"
                                            placeholder="Type" readonly>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-1">
                                <div class="form-group">
                                    <label>Gender</label>
                                    <div class="input-group mb-3">
                                        <input type="text" class="form-control font-medium" id="gender"
                                            placeholder="Gender" readonly>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-1">
                                <div class="form-group">
                                    <label>Religion</label>
                                    <div class="input-group mb-3">
                                        <input type="text" class="form-control font-medium" id="religion"
                                            placeholder="Religion" readonly>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-1">
                                <div class="form-group">
                                    <label>Marital Status</label>
                                    <div class="input-group mb-3">
                                        <input type="text" class="form-control font-medium" id="marital_status"
                                            placeholder="Marital Status" readonly>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-1">
                                <div class="form-group">
                                    <label>Blood Group</label>
                                    <div class="input-group mb-3">
                                        <input type="text" class="form-control font-medium"
                                            id="blood_group_id_display" placeholder="Blood Group" readonly>
                                        <input type="hidden" name="blood_group_id" id="blood_group_id">
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>Nationanity</label>
                                    <div class="input-group mb-3">
                                        <input type="text" class="form-control font-medium"
                                            id="nationality_id_display" placeholder="Blood Nationanity" readonly>
                                        <input type="hidden" id="nationality_id">
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-1">
                                <div class="form-group">
                                    <label>Province</label>
                                    <div class="input-group mb-3">
                                        <input type="text" class="form-control font-medium" id="province_id_display"
                                            placeholder="Province" readonly>
                                        <input type="hidden" id="province_id">
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>City</label>
                                    <div class="input-group mb-3">
                                        <input type="text" class="form-control font-medium" id="city_id_display"
                                            placeholder="City" readonly>
                                        <input type="hidden" id="city_id">
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>Category</label>
                                    <div class="input-group mb-3">
                                        <input type="text" class="form-control font-medium" id="category"
                                            placeholder="Category" readonly>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>Job Nature</label>
                                    <div class="input-group mb-3">
                                        <input type="text" class="form-control font-medium" id="job_nature_id_display"
                                            placeholder="Job Nature" readonly>
                                        <input type="hidden" name="job_nature_id" id="job_nature_id">

                                    </div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Faculty</label>
                                    <div class="input-group mb-3">
                                        <input type="text" class="form-control font-medium" id="faculty_id_display"
                                            placeholder="Faculty" readonly>
                                        <input type="hidden" id="faculty_id">
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Designation</label>
                                    <div class="input-group mb-3">
                                        <input type="text" class="form-control font-medium"
                                            id="designation_id_display" placeholder="Designation" readonly>
                                        <input type="hidden" name="designation_id" id="designation_id">
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Department</label>
                                    <div class="input-group mb-3">
                                        <input type="text" class="form-control font-medium" id="department_display"
                                            placeholder="Department" readonly>
                                        <input type="hidden" name="department_id" id="department_id">
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-1">
                                <div class="form-group">
                                    <label>Gross Salary</label>
                                    <div class="input-group mb-3">
                                        <input type="text" class="form-control font-medium" name="gross_salary"
                                            id="gross_salary" placeholder="Gross Salary" readonly>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-1">
                                <div class="form-group">
                                    <label>Net Salary</label>
                                    <div class="input-group mb-3">
                                        <input type="text" class="form-control font-medium" name="net_salary"
                                            id="net_salary" placeholder="Net Salary" readonly>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>Account No</label>
                                    <div class="input-group mb-3">
                                        <input type="text" class="form-control font-medium" id="account_no"
                                            placeholder="Account No" readonly>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-2">
                                <div class="form-group ">
                                    <label>Payment Mode</label>
                                    <div class="input-group mb-3">
                                        <input type="text" id="payment_mode" required class="form-control font-medium"
                                            placeholder="Payment" readonly>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>Cell</label>
                                    <div class="input-group mb-3">
                                        <input type="number" class="form-control font-medium" id="cell"
                                            placeholder="Cell" readonly>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>CNIC</label>
                                    <div class="input-group mb-3">
                                        <input type="text" class="form-control font-medium" id="cnic"
                                            placeholder="Cnic" readonly>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>FaceBook</label>
                                    <div class="input-group mb-3">
                                        <a href="#" style="color:#fff;" class="btn btn-facebook" target="_blank">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18"
                                                fill="#ffff" class="bi bi-facebook" viewBox="0 0 16 16">
                                                <path
                                                    d="M16 8.049c0-4.446-3.582-8.05-8-8.05C3.58 0-.002 3.603-.002 8.05c0 4.017 2.926 7.347 6.75 7.951v-5.625h-2.03V8.05H6.75V6.275c0-2.017 1.195-3.131 3.022-3.131.876 0 1.791.157 1.791.157v1.98h-1.009c-.993 0-1.303.621-1.303 1.258v1.51h2.218l-.354 2.326H9.25V16c3.824-.604 6.75-3.934 6.75-7.951">
                                                </path>
                                            </svg>
                                            FaceBook
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>LinkedIn</label>
                                    <div class="input-group mb-3">
                                        <a href="#" style="color:#fff;" class="btn btn-linkedin" target="_blank">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18"
                                                fill="#fff" class="bi bi-linkedin" viewBox="0 0 16 16">
                                                <path
                                                    d="M0 1.146C0 .513.526 0 1.175 0h13.65C15.474 0 16 .513 16 1.146v13.708c0 .633-.526 1.146-1.175 1.146H1.175C.526 16 0 15.487 0 14.854zm4.943 12.248V6.169H2.542v7.225zm-1.2-8.212c.837 0 1.358-.554 1.358-1.248-.015-.709-.52-1.248-1.342-1.248S2.4 3.226 2.4 3.934c0 .694.521 1.248 1.327 1.248zm4.908 8.212V9.359c0-.216.016-.432.08-.586.173-.431.568-.878 1.232-.878.869 0 1.216.662 1.216 1.634v3.865h2.401V9.25c0-2.22-1.184-3.252-2.764-3.252-1.274 0-1.845.7-2.165 1.193v.025h-.016l.016-.025V6.169h-2.4c.03.678 0 7.225 0 7.225z">
                                                </path>
                                            </svg>
                                            LinkedIn
                                        </a>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <div class="row align-items-center">

                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>Qualification</label>
                                    <div class="input-group mb-3">
                                        <input type="text" class="form-control font-medium" name="qualification"
                                            id="qualification" placeholder="Qualification" readonly>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Institute</label>
                                    <div class="input-group mb-3">
                                        <input type="text" class="form-control font-medium" name="institute"
                                            id="institute" placeholder="Institute" readonly>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-1">
                                <div class="form-group">
                                    <label>GPA</label>
                                    <div class="input-group mb-3">
                                        <input type="text" class="form-control font-medium" name="gpa"
                                            id="gpa" placeholder="GPA" readonly>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <div class="row align-items-center">

                            <div class="col">
                                <div class="form-group">
                                    <label>Permanent Address</label>
                                    <div class="input-group mb-3">
                                        <input type="text" class="form-control font-medium" id="permanent_address"
                                            placeholder="Permanent Address" readonly>
                                    </div>
                                </div>
                            </div>

                            <div class="col">
                                <div class="form-group">
                                    <label>Current Address</label>
                                    <div class="input-group mb-3">
                                        <input type="text" class="form-control font-medium" id="current_address"
                                            placeholder="Permanent Address" readonly>
                                    </div>
                                </div>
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
        $("#save").click(function() {
            // alert(1);
            $('#saved_as').val('active');
            var formData = new FormData($("#emp_details")[0]);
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
            var faculties = @json($faculties);
            var natures = @json($natures);
            var designations = @json($designations);
            var net_salaries = @json($net_salaries);
            var bloods = @json($bloods);
            var nationalities = @json($nationalities);
            var provincies = @json($provinces);
            var cities = @json($cities);

            // For User
            $('#emp_id').change(function() {
                var selectedUserCode = $(this).val();


                const EmpCode = selectedUserCode;
                var imageUrl = "/public/profile_images/" + EmpCode + ".jpg";

                // Set the src attribute of the image and handle error with onerror
                $("#emp_img").attr("src", imageUrl).on("error", function() {
                    $(this).attr("src", "/public/profile_images/dummy.jpg");
                });

                const foundUser = users.find(item => item.emp_id === selectedUserCode)
                const username = foundUser ? foundUser.emp_name : null;
                const userid = foundUser ? foundUser.emp_id : null;
                const userfather = foundUser ? foundUser.father_name : null;
                const userjoiningdate = foundUser ? foundUser.initial_joining_date : null;
                const useraccount = foundUser ? foundUser.account_no : null;
                const userpaymentmode = foundUser ? foundUser.payment_mode : null;
                const usercell = foundUser ? foundUser.cell_no : null;
                const usercnic = foundUser ? foundUser.nic : null;
                const userpayscale = foundUser ? foundUser.payscale : null;
                const userdob = foundUser ? foundUser.dob : null;
                const usergender = foundUser ? foundUser.gender : null;
                const userreligion = foundUser ? foundUser.religion : null;
                const usermarital = foundUser ? foundUser.marital_status : null;
                const usernationality = foundUser ? foundUser.nationality_id : null;
                const userprovince = foundUser ? foundUser.province_id : null;
                const usercity = foundUser ? foundUser.city_id : null;
                const userofficeemail = foundUser ? foundUser.official_email : null;
                const userpersonalemail = foundUser ? foundUser.personal_email : null;
                const usertype = foundUser ? foundUser.type : null;
                const userhod = foundUser ? foundUser.hod : null;
                const usercategory = foundUser ? foundUser.category : null;
                const userblood = foundUser ? foundUser.blood_group_id : null;
                const usercurrentaddress = foundUser ? foundUser.current_address : null;
                const userpermanentaddress = foundUser ? foundUser.permanent_address : null;
                const usergrade = foundUser ? foundUser.grade : null;
                const userdesignation = foundUser ? foundUser.designation_id : null;
                const usergrosssalary = foundUser ? foundUser.gross_salary : null;
                const usernetsalary = foundUser ? foundUser.emp_id : null;
                const userinstitute = foundUser ? foundUser.institute : null;
                const userfaculty = foundUser ? foundUser.faculty_id : null;
                const userqualification = foundUser ? foundUser.last_qualification : null;
                const usergpa = foundUser ? foundUser.gpa_percentage : null;
                const userfacebook = foundUser ? foundUser.facebook : null;
                const userlinkedin = foundUser ? foundUser.linkedin : null;
                const userdepartment = foundUser ? foundUser.department_id : null;
                const usernature = foundUser ? foundUser.appointment_nature_id : null;
                //console.log(userhod)

                let userdobs = userdob.split(" ")[0];
                let userjoiningdates = userjoiningdate.split(" ")[0];

                let calculate_age = calculateAge(userdobs);

                $('#grade').val(usergrade)
                $('#gross_salary').val(usergrosssalary)
                $('#department_id').val(userdepartment)
                $('#institute').val(userinstitute)
                $('#faculty').val(userfaculty)
                $('#qualification').val(userqualification)
                $('#gpa').val(usergpa)

                $('.btn-facebook').attr('href', userfacebook);
                $('.btn-linkedin').attr('href', userlinkedin);
                $('#linkedin').val(userlinkedin)
                $('#job_nature_id').val(usernature)
                $('#designation_id').val(userdesignation)
                $('#father_name').val(userfather)
                $('#initial_joining_date').val(userjoiningdates)
                $('#calculate_age').val(calculate_age)

                $('#employee_id').val(userid)
                $('#account_no').val(useraccount)
                $('#payment_mode').val(userpaymentmode)
                $('#cell').val(usercell)
                $('#cnic').val(usercnic)
                $('#pay_scale').val(userpayscale)
                $('#dob').val(userdobs)
                $('#current_address').val(usercurrentaddress)
                $('#permanent_address').val(userpermanentaddress)
                $('#gender').val(usergender)
                $('#religion').val(userreligion)
                $('#marital_status').val(usermarital)
                $('#blood_group').val(userblood)
                $('#nationality').val(usernationality)
                $('#province').val(userprovince)
                $('#city').val(usercity)
                $('#office_email').val(userofficeemail)
                $('#personal_email').val(userpersonalemail)
                $('#category').val(usercategory)
                $('#type').val(usertype)
                $('#employee_hod').val(userhod)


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

                //Blood Group
                const blood = bloods.find(bloods => bloods.blood_group_id ===
                    userblood);
                const bloodgroupCode = blood ? blood.blood_group_id : '';
                const bloodgroupName = blood ? blood.blood_group : '';

                // console.log(`${designationCode} - ${designationName}`);

                $('#blood_group_id_display').val(`${bloodgroupCode} - ${bloodgroupName}`);
                $('#blood_group_id').val(designationCode);

                //Nationalities
                const nationality = nationalities.find(nationalities => nationalities.nationality_id ===
                    usernationality);
                const nationalityCode = nationality ? nationality.nationality_id : '';
                const nationalityName = nationality ? nationality.nationality : '';

                // console.log(`${designationCode} - ${designationName}`);

                $('#nationality_id_display').val(`${nationalityCode} - ${nationalityName}`);
                $('#nationality_id').val(nationalityCode);

                //Provinces
                const province = provincies.find(provincies => provincies.province_id ===
                    userprovince);
                const provinceCode = province ? province.province_id : '';
                const provinceName = province ? province.province : '';

                // console.log(`${designationCode} - ${designationName}`);

                $('#province_id_display').val(`${provinceCode} - ${provinceName}`);
                $('#province_id').val(provinceCode);

                //City
                const city = cities.find(cities => cities.city_id ===
                    usercity);
                const cityCode = city ? city.city_id : '';
                const cityName = city ? city.city : '';

                // console.log(`${designationCode} - ${designationName}`);

                $('#city_id_display').val(`${cityCode} - ${cityName}`);
                $('#city_id').val(cityCode);


                //Faculty
                const faculty = faculties.find(faculties => faculties.faculty_id ===
                    userfaculty);
                const facultyCode = faculty ? faculty.faculty_id : '';
                const facultyName = faculty ? faculty.faculty : '';

                console.log(`${facultyCode} - ${facultyName}`);
                console.log(facultyCode, 'facultyCode');


                $('#faculty_id_display').val(`${facultyCode} - ${facultyName}`);
                $('#faculty_id').val(facultyCode);

                //HOD
                const hod = users.find(users => users.emp_id ===
                    userhod);
                const hodCode = hod ? hod.emp_id : '';
                const hodName = hod ? hod.emp_name : '';

                console.log(hodCode, hodName);

                $('#hod_id_display').val(`${hodCode} - ${hodName}`);
                //$('#hod_id_display').val(`${hodName}`);
                $('#hod_id').val(hodCode);

                //const HodCode = selectedHodCode;

                var imageUrl = "/public/profile_images/" + hodCode + ".jpg";
                console.log(hodCode, imageUrl);

                // Set the src attribute of the image and handle error with onerror
                $("#hod_img").attr("src", imageUrl).on("error", function() {
                    $(this).attr("src", "/public/profile_images/dummy.jpg");
                });

                $("#hod_img").attr("src", imageUrl);

                //Net Salary
                const net_salary = net_salaries.find(salary => salary.emp_code === usernetsalary);

                const net_salaryName = net_salary ? net_salary.net_salary : '';

                $('#net_salary').val(net_salaryName);
            })


            $('#gua_emp_id_1').change(function() {
                var selectedUserCode = $(this).val();

                const foundUser = users.find(item => item.emp_id === selectedUserCode)
                const usernature = foundUser ? foundUser.appointment_nature_id : null;
                //console.log(usernature)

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
                //console.log(usernature)

                $('#job_nature_id_2').val(usernature)

                //Nature
                const nature = natures.find(nat => nat.appointment_nature_id === usernature);
                const natureCode = nature ? nature.appointment_nature_id : 'Unknown Code';
                const natureName = nature ? nature.appointment_nature : 'Unknown Name';

                $('#job_nature_id_display_2').val(`${natureCode} - ${natureName}`);
                $('#job_nature_id_2').val(natureCode);
            })


            $('#employee_image').change(function() {
                var selectedUserCode = $(this).val();

                const foundUser = users.find(item => item.emp_id === selectedUserCode)
                const usernature = foundUser ? foundUser.appointment_nature_id : null;
                //console.log(usernature)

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

        function calculateAge(dob) {
            // Date of birth ko ek Date object mein convert karen
            const birthDate = new Date(dob);
            const today = new Date();

            // Years ka fark nikaalna
            let age = today.getFullYear() - birthDate.getFullYear();

            // Month aur din check karen taake correct age ho
            const monthDifference = today.getMonth() - birthDate.getMonth();
            if (monthDifference < 0 || (monthDifference === 0 && today.getDate() < birthDate.getDate())) {
                age--; // Agar month ya din abhi nahi aaye toh ek saal kam karen
            }

            return age;
        }
    </script>

@endsection
