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
                                        class="btn btn-clr bg-success text-secondary font-medium text-center"
                                        id="student_id" placeholder="Student ID" readonly>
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
                                    <label>Student ID</label>
                                    <div class="input-group mb-3">
                                        <select name="student_id" id="student_id"
                                            class="form-control form_wrapper select2 font-medium" required>
                                            <option disabled selected>Select Student</option>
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

            // For Student
            $('#student_id').change(function() {
                var selectedStdCode = $(this).val();

                console.log(selectedStdCode, 'selectedStdCode');

                // const EmpCode = selectedStdCode;
                // var imageUrl = "/public/profile_images/" + EmpCode + ".jpg";

                // // Set the src attribute of the image and handle error with onerror
                // $("#emp_img").attr("src", imageUrl).on("error", function() {
                //     $(this).attr("src", "/public/profile_images/dummy.jpg");
                // });

                // console.log(EmpCode, imageUrl);


                const foundStd = users.find(item => item.student_id === selectedStdCode)
                const stdid = foundUser ? foundUser.student_id : null;
                const stdname = foundStd ? foundStd.student_name : null;
                const stdfather = foundStd ? foundStd.father_name : null;


                // let userdobs = userdob.split(" ")[0];
                // let userjoiningdates = userjoiningdate.split(" ")[0];


                // $('.btn-facebook').attr('href', userfacebook);
                // $('.btn-linkedin').attr('href', userlinkedin);

                $('#student_id').val(stdid)
                $('#student_name').val(stdname)
                $('#father_name').val(stdfather)

                console.log(stdfather, 'stdfather');



                //Department
                const department = departments.find(dept => dept.old_departments_id1 === userdepartment);
                const departmentCode = department ? department.old_departments_id1 : '';
                const departmentName = department ? department.department_name : '';

                // console.log(`${departmentCode} - ${departmentName}`);

                $('#department_display').val(`${departmentCode} - ${departmentName}`);
                $('#department_id').val(departmentCode);
            })
        });
    </script>

@endsection
