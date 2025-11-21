@extends('layout.main')
@section('title', 'Budget Employees Institute')

@section('main')

    <style>
        #walHistoryTable thead tr th {
            border: 1px solid #fff !important;
            color: #fff !important;
            padding: 5px;
            font-weight: 600;
            width: 100%;
        }

        #walHistoryTable tbody tr td {
            border: 1px solid #333F4F !important;
            padding: 5px;
            font-weight: 600;
        }

        #unassignedInstituteTable thead th,
        #assignedInstituteTable thead th {
            border: 1px solid #fff !important;
            color: #fff !important;
            padding: 8px;
            font-weight: 600;
        }

        #unassignedInstituteTable tbody td,
        #assignedInstituteTable tbody td {
            border: 1px solid #dee2e6 !important;
            padding: 6px;
            font-weight: 500;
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
            background-color: #00c292;
            color: #fff;
        }

        .btn-clr:hover {
            color: #00c292;
            background: #fff;
            border: 1px solid #00c292;
            transition: 0.8s;
            box-shadow: 0 5px 10px rgb(0 194 146);
            -webkit-transition-duration: 0.4s;
            transition-duration: 0.4s;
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
            padding: 16px;
            margin: 12px;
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
            font-size: 15px;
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

        table td,
        th {
            font-size: 13px;
        }
    </style>

    <div id="loader"
        style="display:none; position:fixed; top:50%; left:50%; transform:translate(-50%, -50%); z-index:9999;">
        <img src="/path-to-your-loader.gif" alt="Loading..." />
    </div>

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

                    <div class="row mb-4 align-items-start border rounded shadow-sm"
                        style="border-left: 5px solid #343A40;">
                        <div class="col-md-12">

                            <!-- Header Section -->
                            <h6 class="card-title mb-3 py-3 px-3 text-white rounded-top d-flex justify-content-between align-items-center"
                                style="background-color: #343A40;">
                                @yield('title')
                                {{-- <a href="#" target="_blank" class="btn btn-clr btn-sm">
                                    Employee Wise Institute
                                </a> --}}
                            </h6>

                            <div class="row">

                                <!-- Left Column -->
                                <div class="col-md-6 mb-3">
                                    <div class="card">
                                        <div
                                            class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                                            <h5 class="mb-0 font-weight-bold">Institute Not Yet Assigned To Users</h5>
                                            <input type="text" id="searchInstitute"
                                                class="form-control form-control w-50" placeholder="Search Institute...">
                                        </div>

                                        <div class="card-body p-3">
                                            <div class="table-responsive" style="max-height: 300px; overflow-y: auto;">
                                                <table id="unassignedInstituteTable"
                                                    class="table table-hover table-striped table-bordered table-sm">
                                                    <thead class="bg-success text-white sticky-top">
                                                        <tr>
                                                            <th class="text-nowrap">Add</th>
                                                            <th class="text-nowrap">Institute</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="instituteBody">
                                                        <!-- Filled by jQuery -->
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>

                                    </div>
                                </div>

                                <!-- Right Column -->
                                <div class="col-md-6 mb-3">
                                    <div class="card">
                                        <div class="card-header bg-dark text-white">
                                            <h5 class="mb-0 font-weight-bold">Institute Already Assigned To Users</h5>
                                        </div>
                                        <div class="card-body p-3">
                                            <div class="table-responsive" style="max-height: 300px; overflow-y: auto;">
                                                <table id="assignedInstituteTable" class="table table-bordered table-sm">
                                                    <thead class="bg-success text-white sticky-top">
                                                        <tr>
                                                            <th>Delete</th>
                                                            <th>Institute</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="empInstituteBody">
                                                        <!-- Filled by jQuery -->
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div> <!-- End row -->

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
            $(document).ready(function() {
                var users = @json($users);
                var departments = @json($departments);
                var olddepartments = @json($olddepartments);
                var designations = @json($designations);
                var projects = @json($projects);
                var institutes = @json($institutes);
                var emp_institutes = @json($emp_institutes);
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

                    const foundUser = users.find(item => item.emp_id === selectedUserCode)
                    const foundEmp = users.find(item => item.emp_id === selectedUserCode)

                    const userid = foundUser ? foundUser.emp_id : null;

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
                    <h1 style="color: #4cd4b2;font-weight: 500;font-size: 24px;">${titleName  ? titleName : ''}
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

                    // ===== LEFT SIDE: Unassigned Institutes =====
                    let instituteBody = $('#instituteBody');
                    instituteBody.empty();

                    institutes.forEach(function(institute) {
                        let row = `
                    <tr>
                        <td>
                            <button class="btn btn-clr btn-sm btn-add-institute"
                                    data-emp_id="${institute.emp_id}" data-id="${institute.id}" 
                                    data-institute_code="${institute.institute_code}">
                                Add
                            </button>
                        </td>
                        <td>( ${institute.institute_code} ) - ${institute.institute_name}</td>
                    </tr>`;
                        instituteBody.append(row);
                    });

                    // ===== RIGHT SIDE: Assigned Institutes =====
                    let empInstituteBody = $('#empInstituteBody');
                    empInstituteBody.empty();

                    emp_institutes.forEach(function(emp_institute) {
                        if (emp_institute.emp_id == selectedUserCode) {
                            let row = `
                    <tr>
                        <td>
                            <button class="btn btn-dangers btn-sm btn-delete-institute"
                                    data-id="${emp_institute.id}">  <!-- Using the 'id' here -->
                                Delete
                            </button>
                        </td>
                        <td>( ${emp_institute.institute_code} ) - ${emp_institute.institute_name}</td>
                    </tr>`;
                            empInstituteBody.append(row);
                        }
                    });
                })
            });

            function showLoader() {
                $('#loader').show();
            }

            function hideLoader() {
                $('#loader').hide();
            }


            $(document).on('click', '.btn-add-institute', function() {

                let emp_id = $('#emp_id').val();
                let institute_code = $(this).data('institute_code');
                let id = $(this).data('id'); // getting the ID

                showLoader();

                console.log(emp_id, 'emp_id', institute_code, 'institute_code');

                $.ajax({
                    url: "{{ route('proposedannualbudgetempinstitute-assign') }}", // Adjust route if needed
                    type: 'POST',
                    data: {
                        emp_id: emp_id,
                        institute_code: institute_code,
                        id: id,
                        _token: $('meta[name="csrf-token"]').attr('content') // CSRF token
                    },
                    success: function(response) {
                        if (response.success) {
                            // alert('Institute assigned successfully!');
                            refreshInstitutes(emp_id); // Refresh lists
                        } else {
                            // alert(response.message || 'Assignment failed!');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error(xhr.responseText);
                        // alert('An error occurred.');
                    },
                    complete: function() {
                        hideLoader(); // Hide loader regardless of success or error
                    }
                });
            });

            $(document).on('click', '.btn-delete-institute', function() {

                let id = $(this).data('id'); // Use the ID attribute for deletion
                showLoader();
                console.log('Deleting ID:', id);

                $.ajax({
                    url: "{{ route('proposedannualbudgetempinstitute-delete') }}", // Correct route
                    type: 'POST',
                    data: {
                        id: id, // Send the ID for deletion
                        _token: $('meta[name="csrf-token"]').attr('content') // CSRF token
                    },
                    success: function(response) {
                        if (response.success) {
                            // alert('Institute removed successfully!');
                            refreshInstitutes($('#emp_id').val()); // Use selected employee ID
                        } else {
                            // alert('Deletion failed!');
                        }
                    },
                    error: function(xhr) {
                        console.error(xhr.responseText);
                        // alert('An error occurred while deleting.');
                    },
                    complete: function() {
                        hideLoader(); // Hide loader regardless of success or error
                    }
                });
            });


            function refreshInstitutes(emp_id) {
                $.ajax({
                    url: '/acc/proposedannualbudget/get-employee-institutes/' + emp_id,
                    type: 'GET',
                    success: function(data) {
                        // LEFT SIDE (Unassigned)
                        let instituteBody = $('#instituteBody');
                        instituteBody.empty();

                        data.unassigned.forEach(function(institute) {
                            instituteBody.append(`
                        <tr>
                            <td>
                                <button class="btn btn-clrs btn-sm btn-add-institute"
                                        data-emp_id="${emp_id}" data-id="${institute.id}" 
                                        data-institute_code="${institute.institute_code}">
                                    Add
                                </button>
                            </td>
                            <td>( ${institute.institute_code} ) - ${institute.institute_name}</td>
                        </tr>
                         `);
                        });

                        // RIGHT SIDE (Assigned)
                        let empInstituteBody = $('#empInstituteBody');
                        empInstituteBody.empty();

                        data.assigned.forEach(function(emp_institute) {
                            empInstituteBody.append(`
                        <tr>
                            <td>
                                <button class="btn btn-dangers btn-sm btn-delete-institute"
                                        data-id="${emp_institute.id}">
                                    Delete
                                </button>
                            </td>
                            <td>( ${emp_institute.institute_code} ) - ${emp_institute.institute_name}</td>
                        </tr>
                        `);
                        });
                    },
                    error: function() {
                        alert('Failed to refresh institute lists.');
                    }
                });
            }


            $(document).ready(function() {
                $('#searchInstitute').on('keyup', function() {
                    let value = $(this).val().toLowerCase();
                    $('#instituteBody tr').filter(function() {
                        $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
                    });
                });
            });




            $(document).ready(function() {
                // Check if emp_id is in the session
                @if (session('emp_id'))
                    var empId = "{{ session('emp_id') }}";
                    $('#emp_id').val(empId).change(); // Set the value and trigger change event
                @endif

                @if (isset($_GET['emp_id']))
                    var empId = {!! $_GET['emp_id'] !!};
                    $('#emp_id').val(empId).change(); // Set the value and trigger change event
                @endif
            });
        </script>

    @endsection
