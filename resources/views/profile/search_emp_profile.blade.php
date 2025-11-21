@extends('layout.main')
@section('title', 'SEARCH EMPLOYEE PROFILE')

@section('main')
    <style>
        .select2-container {
            width: 100% !important;
        }

        .loader {
            display: none;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            border: 16px solid #f3f3f3;
            border-radius: 50%;
            border-top: 16px solid #3498db;
            width: 120px;
            height: 120px;
            -webkit-animation: spin 2s linear infinite;
            animation: spin 2s linear infinite;
        }

        @-webkit-keyframes spin {
            0% {
                -webkit-transform: rotate(0deg);
            }

            100% {
                -webkit-transform: rotate(360deg);
            }
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }
    </style>
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            {{-- <h4 class="text-themecolor">My Profile</h4> --}}
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active"></li>
                </ol>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Search Employee Profile</h4>
                    <div class="container mt-4">
                        <div class="row">
                            <div class="input-group">
                                <select name="search_emp" class="form-select select2" id="searchEmp">
                                    <option value="">----------Select Employee----------</option>
                                    @foreach ($emp as $item)
                                        <option value="{{ $item->emp_id }}">
                                            {{ $item->emp_name . ' (' . $item->emp_id . ')' }}</option>
                                    @endforeach
                                </select>
                                <div class="input-group-append">
                                    <button class="btn btn-primary" id="searchEmpBtn" type="button">Search</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card show_table">
                        <div class="card-body">
                            <div class="table-responsive scrollitm-t-40">
                                <table id="example23"
                                    class="appendrowtable display nowrap text-center table table-hover table-striped table-bordered"
                                    cellspacing="0" width="100%">
                                    <thead>
                                        <tr>
                                            <th>S.No.</th>
                                            <th>Employee ID</th>
                                            <th>Employee Name</th>
                                            <th>Father Name</th>
                                            <th>Appointment Date</th>
                                            <th>Current Address</th>
                                            <th>Emp Status</th>
                                            <th>Project</th>
                                            <th>Faculty</th>
                                            <th>Department</th>
                                            <th>DOB</th>
                                            <th>Designation</th>
                                            <th>Cell No.</th>


                                            <!-- Add more headers as needed -->
                                        </tr>
                                    </thead>
                                    <tbody>
                                     
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="loader"></div>

@endsection
@section('script')

    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/js/select2.min.js"></script>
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


            $('#searchEmp').select2();

            // Search button click event
            $('#searchEmpBtn').on('click', async function() {
                const empId = $('#searchEmp').val();
                if (!empId) {
                    alert('Please select an employee.');
                    return;
                }

                if (empId) {
                    try {
                        $('.loader').show(); // Show loader before making the AJAX call

                        let response = await $.ajax({
                            url: "{{ route('fetch-emp-profile') }}",
                            type: 'POST',
                            data: {
                                searchemp: empId,
                                _token: $('meta[name="csrf-token"]').attr('content')
                            },
                            dataType: 'json'
                        });

                        $('.loader').hide(); // Hide loader after receiving the response

                        if (response && response.data) {
                            populateTable(response.data);
                        } else {
                            Swal.fire({
                                title: 'Error',
                                text: 'Employee not found',
                                icon: 'error'
                            });
                        }
                    } catch (error) {
                        console.error(error);
                        $('.loader').hide(); // Hide loader if there's an error
                        Swal.fire({
                            title: 'Error',
                            text: 'An unexpected error occurred.',
                            icon: 'error'
                        });
                    }
                } else {
                    Swal.fire({
                        title: 'Warning',
                        text: 'Please select an employee.',
                        icon: 'warning'
                    });
                }
            });

            // Function to populate the table and initialize DataTable
            function populateTable(data) {
                let table = $('#example23').DataTable();
                table.clear().draw();

                let row = `
         <tr>
                        <td>1</td>
                        <td>${data.emp_id}</td>
                        <td>${data.emp_name}</td>
                        <td>${data.father_name}</td>
                        <td>${data.appointment_date}</td>
                        <td>${data.currect_address}</td>
                        <td>${data.emp_status}</td>
                        <td>${data.project}</td>
                        <td>${data.faculty_name}</td>
                        <td>${data.dept_name}</td>
                        <td>${data.dob}</td>
                        <td>${data.designation}</td>
                        <td>${data.cell_no}</td>
                    </tr>
    `;

                table.row.add($(row)).draw();

                $('#example23').DataTable({
                    destroy: true, // To reinitialize the DataTable
                    responsive: true,
                    initComplete: function() {
                        this.api().columns().every(function() {
                            var that = this;
                            $('input', this.footer()).on('keyup change clear', function() {
                                if (that.search() !== this.value) {
                                    that.search(this.value).draw();
                                }
                            });
                        });
                    }
                });
            }

        });
    </script>

@endsection
