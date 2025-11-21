@extends('layout.main')
@section('title', 'Gl Employees Payroll Month History')

@section('main')

    <style>
        #walHistoryTable thead tr th {
            border: 1px solid #fff !important;
            background: #333f4f !important;
            color: #fff !important;
            font-size: 10px !important;
            padding: 5px;
            font-weight: 600;
        }

        #walHistoryTable tbody tr td {
            border: 1px solid #333F4F !important;
            font-size: 9px;
            padding: 5px;
            font-weight: 600;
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

        .excel-button {
            background-color: #4CAF50;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 4px;
        }

        .excel-button:hover {
            background-color: #45a049;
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

                    <div style="place-content: space-evenly;" class="row align-items-center">

                        {{-- <div class="col-md-4">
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
                        </div> --}}

                    </div>

                    <div style="place-content: space-evenly;" class="row align-items-center">

                        <div class="col-md-4">
                            <div class="form-group text-center">
                                <label>Select Month</label>
                                <div class="input-group mb-3">
                                    <input type="text" class="form-control payroll_date" name="payroll_date"
                                        id="payroll_date">
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">

                        </div>

                    </div>

                    <div class="row mb-2 align-items-center border pt-0 py-2 rounded"
                        style="border-bottom: 10px solid #343A40 !important;">
                        <div class="col-md-12">
                            <h6 class="mb-2 border-bottom py-3 px-2 mt-0 text-white rounded-top"
                                style="background-color: #343A40;">@yield('title')</h6>
                            <div class="table-responsive">
                                <table id="walHistoryTable"
                                    class="appendrowtable display nowrap table table-hover table-responsive table-striped table-bordered"
                                    style="width:100%">
                                    <thead
                                        style="color: white;background-color: #16365c; position: sticky !important; top: 0px;">
                                        <tr>
                                            <th class="header_sticky text-nowrap">Emp Id</th>
                                            <th class="header_sticky text-nowrap">Basic</th>
                                            <th class="header_sticky text-nowrap">Medical</th>
                                            <th class="header_sticky text-nowrap">H Rent</th>
                                            <th class="header_sticky text-nowrap">Utility</th>
                                            <th class="header_sticky text-nowrap">Non-Prac</th>
                                            <th class="header_sticky text-nowrap">Orderly</th>
                                            <th class="header_sticky text-nowrap">Enter</th>
                                            <th class="header_sticky text-nowrap">Sr. Post</th>
                                            <th class="header_sticky text-nowrap">Sp .Pay</th>
                                            <th class="header_sticky text-nowrap">PHD</th>
                                            <th class="header_sticky text-nowrap">Dearness</th>
                                            <th class="header_sticky text-nowrap">Opportunity Cost</th>
                                            <th class="header_sticky text-nowrap">Actual Gross</th>

                                            <th class="header_sticky text-nowrap">Convey</th>
                                            <th class="header_sticky text-nowrap">Transport Reimburs</th>
                                            <th class="header_sticky text-nowrap">Comm. Allow.</th>
                                            <th class="header_sticky text-nowrap">Special Allowance</th>
                                            <th class="header_sticky text-nowrap">Additional</th>
                                            <th class="header_sticky text-nowrap">Fixed Other Allow.</th>
                                            <th class="header_sticky text-nowrap">House Rent Reimb.</th>
                                            <th class="header_sticky text-nowrap">M.Phil</th>
                                            <th class="header_sticky text-nowrap">Total Constant Allow</th>
                                            <th class="header_sticky text-nowrap">Total Gross</th>

                                            <th class="header_sticky text-nowrap">Visiting</th>
                                            <th class="header_sticky text-nowrap">Examination</th>
                                            <th class="header_sticky text-nowrap">House Officers</th>
                                            <th class="header_sticky text-nowrap">FCPS</th>
                                            <th class="header_sticky text-nowrap">Trainee</th>
                                            <th class="header_sticky text-nowrap">Daily Wages</th>
                                            <th class="header_sticky text-nowrap">Overtime</th>
                                            <th class="header_sticky text-nowrap">Trans. Allow</th>
                                            <th class="header_sticky text-nowrap">Supp. Sal.</th>
                                            <th class="header_sticky text-nowrap">Increment / Arrears</th>
                                            <th class="header_sticky text-nowrap">Gratuity</th>
                                            <th class="header_sticky text-nowrap">Leave Encashment</th>
                                            <th class="header_sticky text-nowrap">OT Allowances</th>
                                            <th class="header_sticky text-nowrap">Total Salaries Other Remune. &
                                                Allow.</th>
                                            <th class="header_sticky text-nowrap">Total Gross Including Other Remunerations
                                            </th>

                                            <th class="header_sticky text-nowrap">ITax</th>
                                            <th class="header_sticky text-nowrap">PF</th>
                                            <th class="header_sticky text-nowrap">PF Other</th>
                                            <th class="header_sticky text-nowrap">Loan</th>
                                            <th class="header_sticky text-nowrap">Ask Loan</th>
                                            <th class="header_sticky text-nowrap">Other Loan</th>
                                            <th class="header_sticky text-nowrap">Adv Sal</th>
                                            <th class="header_sticky text-nowrap">Other Salary Deduction</th>
                                            <th class="header_sticky text-nowrap">LWOP</th>
                                            <th class="header_sticky text-nowrap">Pick & Drop</th>
                                            <th class="header_sticky text-nowrap">Other</th>
                                            <th class="header_sticky text-nowrap">Medical</th>
                                            <th class="header_sticky text-nowrap">Total Deduction</th>
                                            <th class="header_sticky text-nowrap">Net Salary</th>

                                            {{-- <th clheader_sticky ass="text-nowrap">TR</th> --}}
                                            {{-- <th clheader_sticky ass="text-nowrap">EOBI</th> --}}
                                            <th class="header_sticky text-nowrap">Nature</th>
                                            <th class="header_sticky text-nowrap text-center">Status</th>
                                            <th class="header_sticky text-nowrap">Bank Name</th>
                                            <th class="header_sticky text-nowrap">Account Type</th>
                                            <th class="header_sticky text-nowrap">Account No.</th>
                                            <th class="header_sticky text-nowrap">Remarks</th>
                                            <th class="header_sticky text-nowrap">Faculty</th>
                                            <th class="header_sticky text-nowrap">Department</th>
                                            <th class="header_sticky text-nowrap">Designation</th>
                                            <th class="header_sticky text-nowrap">Grade</th>
                                            {{-- <th clheader_sticky ass="text-nowrap">Expiry Date</th>
                                            <th class="header_sticky text-nowrap">Renewal Date</th>
                                            <th class="header_sticky text-nowrap">Non Teaching</th>
                                            <th class="header_sticky text-nowrap">Study Leave</th>
                                            <th class="header_sticky text-nowrap">Earned Leave</th>
                                            <th class="header_sticky text-nowrap">Leave From Date</th>
                                            <th class="header_sticky text-nowrap">Leave To Date</th>
                                            <th class="header_sticky text-nowrap">Session</th>
                                            <th class="header_sticky text-nowrap">Teaching</th>
                                            <th class="header_sticky text-nowrap">Joining Date</th>
                                            <th class="header_sticky text-nowrap">Address</th>
                                            <th class="header_sticky text-nowrap">NTN No</th> --}}
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <!-- Data will be populated here -->
                                    </tbody>
                                </table>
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
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <!-- jQuery UI -->
        <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
        <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>
        <!-- start - This is for export functionality only -->
        <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
        <script src="http://localhost:8080/public/assets/node_modules/bootstrap-daterangepicker/daterangepicker.js"></script>
        <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11">
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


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


        <script>
            $(document).ready(function() {
                var users = @json($users);
                var departments = @json($departments);
                var olddepartments = @json($olddepartments);
                var natures = @json($natures);
                var designations = @json($designations);
                var projects = @json($projects);
                var name_title = @json($name_title);


                $('#payroll_date').change(function() {

                    var payroll_date = $(this).val();

                    console.log(payroll_date);

                    $.ajax({
                        url: "{{ url('gl-employee-info-month-history/getdata') }}", // Added comma here
                        method: "GET",
                        data: {
                            payroll_date: payroll_date
                        },

                        success: function(response) {
                            // Clear and destroy any existing DataTable instance
                            $('#walHistoryTable').DataTable().clear().destroy();

                            // Populate the table with rows returned from the server
                            $('#walHistoryTable tbody').html(response.append_row);
                            var table2 = $('#walHistoryTable').DataTable({
                                responsive: false,
                                scrollY: 'calc(75vh - 200px)',
                                scrollX: true,
                                fixedHeader: true,
                                paging: true, // Ensure pagination is enabled
                                pageLength: 10, // Set default page length
                                dom: 'lBfrtip',
                                lengthMenu: [
                                    [10, 25, 50, -1],
                                    [10, 25, 50, 'All']
                                ],
                                buttons: [{
                                    extend: 'excel',
                                    text: 'Download In Excel',
                                    className: 'excel-button ml-2', // Add a custom class
                                    exportOptions: {
                                        columns: ':visible:not(.no-export)'
                                    }
                                }],
                                order: [
                                    [1, 'asc']
                                ]
                            });

                        },
                        error: function(xhr, status, error) {
                            console.error("Error fetching data:", error);
                            alert("Error fetching data. Please try again.");
                        }
                    });

                });


                $(".payroll_date").datepicker({
                    dateFormat: "d-M-y",
                    changeMonth: true, // Allow month selection
                    changeYear: true, // Allow year selection
                });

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
