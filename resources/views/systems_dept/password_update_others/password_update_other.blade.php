@extends('layout.main')
@section('title', 'Employee Reset Password')

<style>
    .card .card-title {
        font-weight: 500;
        color: #00c282;
        font-size: 18px;
    }

    .employee-item {
        font-size: 14px;
        padding: 5px;
        color: #333;
    }

    .employee-item strong {
        font-weight: bold;
    }

    .employee-item span {
        color: #555;
    }
</style>
@section('main')

    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">@yield('title')</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">System's Department</li>
                </ol>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-6">
            <div class="card">
                <div style="border: 1px solid #00c282;font: message-box;box-shadow: 0 0 5px #00c282;" class="card-body">
                    <div id="dynamic-content" style="display: grid;">
                        <!-- Dynamic content -->
                    </div>
                    <form class="form " id="search_emp" method="get" action="{{ url('/password/update/others') }}">
                        @csrf
                        <div class="form-group">
                            <h6 class="card-title" style="margin-top: 12px;">Search Employee's ID :</h6>
                            <div class="input-group" style="flex-wrap: nowrap;!important">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="basic-addon33"><i class="ti-user"></i></span>
                                </div>
                                <select id="employee-select" name="search_emp" class="form-control custom-select select2"
                                    required>
                                    <option value="" selected disabled>Choose Employee</option>
                                    @foreach ($emp as $row)
                                        <option value="{{ $row->emp_id }}"
                                            data-designation="{{ $row->designation ?? 'N/A' }}"
                                            data-department="{{ $row->department_name ?? 'N/A' }}">{{ $row->emp_name }} -
                                            ({{ $row->emp_id }})
                                        </option>
                                    @endforeach
                                </select>

                            </div>
                            @if ($errors->first('search_emp'))
                                <div class="text-danger">
                                    {{ $errors->first('search_emp') }}
                                </div>
                            @endif
                        </div>
                        <button id="search-button" class="btn btn-clr mr-2">Search</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card">
                <div style="border: 1px solid #00c282;font: message-box;box-shadow: 0 0 5px #00c282;" class="card-body">
                    <h4 class="card-title">Reset Password</h4>
                    <div id="update-message"></div>
                    @if (session()->has('message'))
                        <div class="alert alert-success">
                            {{ session()->get('message') }}
                        </div>
                    @endif

                    @if (session()->has('errors'))
                        <div class="alert alert-danger">
                            {{ session()->get('errors') }}
                        </div>
                    @endif
                    <form class="form pt-2" method="post" action="{{ route('password-update-others') }}"
                        enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" id="emp_id" name="emp_id">
                        <div class="row">
                            {{-- <div class="form-group">
                            @if (session()->has('message'))
                                <div class="alert alert-success">
                                    {{ session()->get('message') }}
                                </div>
                            @endif
                            <label>Employee ID</label>
                                < id="emp_id">
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="basic-addon33"><i class="ti-lock"></i></span>
                                </div>
                                <input type="text" class="form-control" disabled required id="emp_id" name="emp_id" placeholder="Employee ID">
                            </div>
                            @if ($errors->first('emp_id'))
                                <div class="text-danger">
                                    {{ $errors->first('emp_id') }}
                                </div>
                            @endif


                         </div> --}}
                            {{-- <div class="form-group">
                            <label>Employee Name</label>
                            <div class="emp_namee">
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text" id="basic-addon33"><i class="ti-lock"></i></span>
                                    </div>
                                    <input type="text" class="form-control" disabled required id="emp_name" name="emp_name" placeholder="Employee Name">
                                </div>
                                @if ($errors->first('emp_name'))
                                    <div class="text-danger">
                                        {{ $errors->first('emp_name') }}
                                    </div>
                                @endif
                            </div>
                                       </div> --}}
                            <div class="col-md-5">
                                <div class="form-group">
                                    <label>Employee Web Access</label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon33"><i class="ti-lock"></i></span>
                                        </div>
                                        <select class="form-control" required name="web_access" id="gender">
                                            <option value="Y">Yes</option>
                                            <option value="N">No</option>
                                        </select>
                                    </div>
                                    @if ($errors->first('web_access'))
                                        <div class="text-danger">
                                            {{ $errors->first('web_access') }}
                                        </div>
                                    @endif
                                </div>
                            </div>

                            {{-- <div class="col-md-6">
                                <div class="form-group">
                                    <label>Check Web Access</label>
                                    <div class="emp_namee">
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text" id="basic-addon33"><i class="ti-lock"></i></span>
                                            </div>
                                            <input type="text" class="form-control"  required id="webaccess" disabled name="wbacs" placeholder="Employee Web Access">
                                        </div>
                                        @if ($errors->first('emp_name'))
                                            <div class="text-danger">
                                                {{ $errors->first('emp_name') }}
                                            </div>
                                        @endif

                                    </div>
                                </div>
                            </div> --}}
                            <div class="col-md-7">
                                <div class="form-group">
                                    <label>New Password</label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon33"><i class="ti-lock"></i></span>
                                        </div>
                                        <input type="text" class="form-control" minlength="6" required
                                            name="new_password" placeholder="New Password" aria-label="Password"
                                            aria-describedby="basic-addon33">
                                    </div>
                                    @if ($errors->first('new_password'))
                                        <div class="text-danger">
                                            {{ $errors->first('new_password') }}
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-clr mr-2">Update</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card">
                <div style="border: 1px solid #00c282;font: message-box;box-shadow: 0 0 5px #00c282;" class="card-body">
                    <h4 class="card-title">OTP Bypass Status</h4>
                    <h5 class="card-title">
                        If you want to allow OTP, select Yes. If you want to bypass OTP, select No.</h5>
                    <div id="update-message"></div>
                    @if (session()->has('message_otp'))
                        <div class="alert alert-success">
                            {{ session()->get('message_otp') }}
                        </div>
                    @endif

                    @if (session()->has('errors_otp'))
                        <div class="alert alert-danger">
                            {{ session()->get('errors_otp') }}
                        </div>
                    @endif
                    <form class="form pt-2" method="post" action="{{ route('otp-by-pass-post') }}"
                        enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" id="emp_id_otp" name="emp_id">
                        <div class="row">

                            <div class="col-md-5">
                                <div class="form-group">
                                    <label>Employee OTP Bypass Access</label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon33"><i
                                                    class="ti-lock"></i></span>
                                        </div>
                                        <select class="form-control" required name="otp_status" id="gender">

                                            <option value="Y">Yes</option>
                                            <option value="N">No</option>
                                        </select>
                                    </div>

                                </div>
                            </div>

                        </div>
                        <button type="submit" class="btn btn-clr mr-2">Update</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('script')

    <script>
        $("#search-button").click(function() {
            $.ajax({
                type: "POST",
                url: '{{ route('emp-search') }}',
                data: $('#search_emp').serialize(),
                success: function(response) {
                    $('#dynamic-content').html(response.response.content);
                    var html = '';
                    $.each(response.response.data, function(i, v) {
                        console.log(v.emp_id);
                        console.log(html);
                        $('#emp_id').val(v.emp_id);
                        $('#emp_id_otp').val(v.emp_id);
                    })
                }
            });
        });

        $(document).ready(function() {

            $('#employee-select').select2({
                width: '100%',
                templateResult: formatEmployee,
                templateSelection: formatEmployeeSelection
            });

            function formatEmployee(employee) {
                if (!employee.id) {
                    return employee.text;
                }

                var designation = $(employee.element).data('designation') || '';
                var department = $(employee.element).data('department') || '';

                var designationText = designation ? designation + ' - ' : '';
                var departmentText = department ? department : '';

                var $employee = $(
                    '<div class="employee-item">' +
                    '<strong>' + employee.text + '</strong><br>' +
                    '<span>' + designationText + departmentText + '</span>' +
                    '</div>'
                );

                return $employee;
            }


            function formatEmployeeSelection(employee) {
                if (!employee.id) {
                    return employee.text;
                }
                return employee.text;
            }



            $('#search-button').on('click', function(e) {
                e.preventDefault();

                var selectedEmpId = $('#employee-select').val();

                $.ajax({
                    url: '{{ route('password-update-other') }}',
                    type: 'GET',
                    data: {
                        search_emp: selectedEmpId
                    },
                    dataType: 'json',
                    success: function(data) {
                        var dynamicContent = $('<div>').html(data.content);
                        $('#dynamic-content').empty().append(dynamicContent);
                    }
                });
            });
            $('#employee-select').trigger('change');
        });


        $(document).ready(function() {
            $('#search-button').on('click', function(e) {
                e.preventDefault();

                var selectedEmpId = $('#employee-select').val();

                $.ajax({
                    url: '{{ route('password-update-other') }}',
                    type: 'GET',
                    data: {
                        search_emp: selectedEmpId
                    },
                    dataType: 'json',
                    success: function(data) {
                        var dynamicContent = $('<div>').html(data.content);
                        $('#dynamic-content').empty().append(dynamicContent);
                    }
                });
            });
            $('#employee-select').trigger('change');
        });
    </script>

@endsection
