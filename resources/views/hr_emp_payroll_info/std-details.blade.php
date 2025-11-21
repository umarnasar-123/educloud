@extends('layout.main')
@section('title', 'Student Details')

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

        .card h4 {
            color: #00c292;
            font-size: 20px;
            font-weight: 500;

        }
    </style>

    <div class="row page-titles">

        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">@yield('title')</h4>
        </div>

        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Student Center</a></li>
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

                            <div class="col-md-4">
                                <div class="form-group">
                                    <div class="white-box text-center aos-init aos-animate" data-aos="fade-down"
                                        data-aos-easing="linear" data-aos-duration="2000">
                                        <img style="width: 150px;height: 150px;object-fit: cover;object-position: 25% 25%; border: 5px solid #4cd4b2;border-radius: 20px;"
                                            class="emp_img mb-3" id="emp_img" src="/public/profile_images/dummy.jpg">
                                    </div>
                                </div>
                                <div class="input-group mb-3">
                                    <input style="font-weight: 600;color:#fff;" type="text"
                                        class="btn btn-clr bg-success text-secondary font-medium text-center" id="std_id"
                                        placeholder="Student ID" readonly>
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

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Student ID</label>
                                    <div class="input-group mb-3">
                                        <select name="student_id" id="student_id"
                                            class="form-control form_wrapper select2 font-medium" required>
                                            <option disabled selected>Select Student ID</option>
                                            @foreach ($students as $student)
                                                <option value="{{ $student->student_id }}">{{ $student->student_name }} - (
                                                    {{ $student->student_id }} ) => (
                                                    {{ $student->student_cell_no }} ) => ( {{ $student->project }} -
                                                    {{ $student->project_short_name }})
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
                                    <label>DOB</label>
                                    <div class="input-group mb-3">
                                        <input type="text" class="form-control font-medium" id="dob"
                                            placeholder="DOB" readonly>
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
                        </div>

                        <div class="row align-items-center">

                            <div class="col-md-2">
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
                                    <label>Nationality</label>
                                    <div class="input-group mb-3">
                                        <input type="text" class="form-control font-medium" id="nationality"
                                            placeholder="Nationality" readonly>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>House Cell</label>
                                    <div class="input-group mb-3">
                                        <input type="text" class="form-control font-medium" id="house_cell"
                                            placeholder="House Cell" readonly>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>Class Code</label>
                                    <div class="input-group mb-3">
                                        <input type="text" class="form-control font-medium" id="class_code"
                                            placeholder="Class Code" readonly>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>Class Offer Type</label>
                                    <div class="input-group mb-3">
                                        <input type="text" class="form-control font-medium" id="class_offer_type"
                                            placeholder="Class Offer Type" readonly>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-1">
                                <div class="form-group">
                                    <label>Year</label>
                                    <div class="input-group mb-3">
                                        <input type="text" class="form-control font-medium" id="year"
                                            placeholder="Year" readonly>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>Semester</label>
                                    <div class="input-group mb-3">
                                        <input type="text" class="form-control font-medium" id="semester"
                                            placeholder="Semester" readonly>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>Project</label>
                                    <div class="input-group mb-3">
                                        <input type="text" class="form-control font-medium" id="project"
                                            placeholder="Project" readonly>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Department</label>
                                    <div class="input-group mb-3">
                                        <input type="text" class="form-control font-medium" id="department"
                                            placeholder="Department" readonly>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Faculty</label>
                                    <div class="input-group mb-3">
                                        <input type="text" class="form-control font-medium" id="faculty"
                                            placeholder="Faculty" readonly>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Institute</label>
                                    <div class="input-group mb-3">
                                        <input type="text" class="form-control font-medium" id="institute"
                                            placeholder="Institute" readonly>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Program</label>
                                    <div class="input-group mb-3">
                                        <input type="text" class="form-control font-medium" id="program"
                                            placeholder="Program" readonly>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Batch Enrollment</label>
                                    <div class="input-group mb-3">
                                        <input type="text" class="form-control font-medium" id="batch_enrollment"
                                            placeholder="Batch Enrollment" readonly>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>REG No.</label>
                                    <div class="input-group mb-3">
                                        <input type="text" class="form-control font-medium" id="reg_no"
                                            placeholder="REG No" readonly>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>GR No.</label>
                                    <div class="input-group mb-3">
                                        <input type="text" class="form-control font-medium" id="gr_no"
                                            placeholder="GR No" readonly>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Admission Date</label>
                                    <div class="input-group mb-3">
                                        <input type="text" class="form-control font-medium" id="admission_dates"
                                            placeholder="Admission Date" readonly>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>Admission Status</label>
                                    <div class="input-group mb-3">
                                        <input type="text" class="form-control font-medium" id="admission_status"
                                            placeholder="Admission Status" readonly>
                                    </div>
                                </div>
                            </div>

                            <div class="col">
                                <div class="form-group">
                                    <label>Transport Status</label>
                                    <div class="input-group mb-3">
                                        <input type="text" class="form-control font-medium" id="transport_status"
                                            placeholder="Transport Status" readonly>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <div class="row align-items-center">

                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>Guardian</label>
                                    <div class="input-group mb-3">
                                        <input type="text" class="form-control font-medium" id="guardian"
                                            placeholder="Guardian" readonly>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>Guardian Relation</label>
                                    <div class="input-group mb-3">
                                        <input type="text" class="form-control font-medium" id="guardian_relation"
                                            placeholder="Guardian Relation" readonly>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>Guardian Cell</label>
                                    <div class="input-group mb-3">
                                        <input type="text" class="form-control font-medium" id="guardian_cell"
                                            placeholder="Guardian Cell" readonly>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>Guardian Email</label>
                                    <div class="input-group mb-3">
                                        <input type="text" class="form-control font-medium" id="guardian_email"
                                            placeholder="Guardian Email" readonly>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>Guardian NIC</label>
                                    <div class="input-group mb-3">
                                        <input type="text" class="form-control font-medium" id="guardian_nic"
                                            placeholder="Guardian NIC" readonly>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <div class="row align-items-center">

                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>Student Cell</label>
                                    <div class="input-group mb-3">
                                        <input type="text" class="form-control font-medium" id="student_cell"
                                            placeholder="Student Cell" readonly>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>Student Email</label>
                                    <div class="input-group mb-3">
                                        <input type="text" class="form-control font-medium" id="student_email"
                                            placeholder="Student Email" readonly>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>Student Status</label>
                                    <div class="input-group mb-3">
                                        <input type="text" class="form-control font-medium" id="student_status"
                                            placeholder="Student Status" readonly>
                                    </div>
                                </div>
                            </div>

                        </div>

                        {{-- <div class="row align-items-center">

                            <div class="col">
                                <div class="form-group">
                                    <label>Transport Status</label>
                                    <div class="input-group mb-3">
                                        <input type="text" class="form-control font-medium" id="transport_status"
                                            placeholder="Transport Status" readonly>
                                    </div>
                                </div>
                            </div>

                        </div> --}}

                        <div class="row align-items-center">

                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>Father Cell</label>
                                    <div class="input-group mb-3">
                                        <input type="text" class="form-control font-medium" id="father_cell"
                                            placeholder="Father Cell" readonly>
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
        $(document).ready(function() {

            var students = @json($students);
            var student_pictures = @json($student_pictures);
            var bloods = @json($bloods);

            // For Student
            $('#student_id').change(function() {
                var selectedStdCode = $(this).val();

                const foundStdPic = students.find(item => item.student_id === selectedStdCode);

                console.log('foundStdPic', foundStdPic);

                if (foundStdPic) {
                    // Update the student image
                    const imgElement = document.getElementById("emp_img");
                    const defaultImage = "/public/profile_images/dummy.jpg";
                    const studentImage = student_pictures[foundStdPic.pic] ?
                        `data:image/jpeg;base64,${student_pictures[foundStdPic.student_id]}` :
                        defaultImage;
                    imgElement.src = studentImage;

                    // Update the student ID input field
                    const idInput = document.getElementById("std_id");
                    idInput.value = foundStdPic.student_id;
                } else {
                    console.error("Student Not Found");
                }

                const foundStd = students.find(item => item.student_id === selectedStdCode);
                const std_id = foundStd ? foundStd.student_id : null;
                const std_name = foundStd ? foundStd.student_name : null;
                const std_father = foundStd ? foundStd.father_name : null;
                const std_admission_status = foundStd ? foundStd.admission_status : null;
                const std_dob = foundStd ? foundStd.dob : null;
                const std_religion = foundStd ? foundStd.religion : null;
                const std_marital_status = foundStd ? foundStd.marital_status : null;
                const std_nationality = foundStd ? foundStd.nationality : null;
                const std_guardian = foundStd ? foundStd.guardian_name : null;
                const std_guardian_relation = foundStd ? foundStd.relation_with_guardian : null;
                const std_guardian_cell = foundStd ? foundStd.guardian_cell_no : null;
                const std_guardian_email = foundStd ? foundStd.guardian_email : null;
                const std_guardian_nic = foundStd ? foundStd.guardian_nic : null;
                const std_gender = foundStd ? foundStd.gender : null;
                const std_transport_status = foundStd ? foundStd.transport_status : null;
                const std_house_cell = foundStd ? foundStd.house_phone_no : null;
                const std_student_cell = foundStd ? foundStd.student_cell_no : null;
                const std_father_cell = foundStd ? foundStd.father_cell_no : null;
                const std_email = foundStd ? foundStd.student_email : null;
                const std_class_code = foundStd ? foundStd.class_code : null;
                const std_class_offer_type = foundStd ? foundStd.class_offer_type : null;
                const std_semester = foundStd ? foundStd.semester : null;
                const std_year = foundStd ? foundStd.year : null;
                const std_project = foundStd ? foundStd.project : null;
                const std_project_name = foundStd ? foundStd.project_short_name : null;
                const std_department = foundStd ? foundStd.department : null;
                const std_department_name = foundStd ? foundStd.department_short_name : null;
                const std_faculty = foundStd ? foundStd.faculty : null;
                const std_faculty_name = foundStd ? foundStd.faculty_short_name : null;
                const std_institute = foundStd ? foundStd.institute : null;
                const std_program = foundStd ? foundStd.faculty : null;
                const std_program_name = foundStd ? foundStd.faculty_program_name : null;
                const std_batch_enrollment = foundStd ? foundStd.batch_enrollment_date : null;
                const std_reg_no = foundStd ? foundStd.reg_no : null;
                const std_gr_no = foundStd ? foundStd.gr_no : null;
                const std_admission_date = foundStd ? foundStd.admission_date : null;
                const student_status = foundStd ? foundStd.status : null;


                let std_dobs = std_dob.split(" ")[0];
                let std_admission_dates = std_admission_date.split(" ")[0];
                let std_batch_enrollments = std_batch_enrollment.split(" ")[0];

                // let userdobs = userdob.split(" ")[0];
                // let userjoiningdates = userjoiningdate.split(" ")[0];


                // $('.btn-facebook').attr('href', userfacebook);
                // $('.btn-linkedin').attr('href', userlinkedin);

                $('#student_id').val(std_id);
                $('#student_name').val(std_name);
                $('#father_name').val(std_father);
                $('#admission_status').val(std_admission_status);
                $('#dob').val(std_dobs);
                $('#gender').val(std_gender);
                $('#religion').val(std_religion);
                $('#marital_status').val(std_marital_status);
                $('#nationality').val(std_nationality);
                $('#guardian').val(std_guardian);
                $('#guardian_relation').val(std_guardian_relation);
                $('#guardian_cell').val(std_guardian_cell);
                $('#guardian_email').val(std_guardian_email);
                $('#guardian_nic').val(std_guardian_nic);
                $('#transport_status').val(std_transport_status);
                $('#student_cell').val(std_student_cell);
                $('#house_cell').val(std_house_cell);
                $('#father_cell').val(std_father_cell);
                $('#class_code').val(std_class_code);
                $('#class_offer_type').val(std_class_offer_type);
                $('#semester').val(std_semester);
                $('#year').val(std_year);
                $('#project').val(`${std_project} - ${std_project_name}`);
                $('#department').val(`${std_department} - ${std_department_name}`);
                $('#faculty').val(`${std_faculty} - ${std_faculty_name}`);
                $('#institute').val(std_institute);
                $('#program').val(`${std_program} - ${std_program_name}`);
                $('#batch_enrollment').val(std_batch_enrollment);
                $('#reg_no').val(std_reg_no);
                $('#gr_no').val(std_gr_no);
                $('#admission_dates').val(std_admission_dates);
                $('#student_status').val(student_status);



            })
        });
    </script>

@endsection
