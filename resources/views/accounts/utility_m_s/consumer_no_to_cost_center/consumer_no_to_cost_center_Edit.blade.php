@extends('layout.finance_main')
@section('title', 'Edit Assign Consumer Cost Cente')

@section('main')

    <style>
        ::-webkit-scrollbar {
            width: 15px;
        }

        ::-webkit-scrollbar-track {
            box-shadow: inset 0 0 5px grey;
        }

        ::-webkit-scrollbar-thumb {
            background: #333f4f;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #333F4F;
        }

        .form-head {
            background: #333f4f;
            color: #fff;
            padding: 10px;
            border-radius: 10px;
        }

        .form-head h4 {
            font-weight: 500;
            line-height: 1;
        }

        .form-box {
            border: 3px solid #333F4F;
            padding: 15px;
            border-radius: 10px;
        }

        form.form-box.form.pt-3:hover {
            box-shadow: 5px 5px 5px #333F4F;
            transition: all 0.9s ease;
        }

        .white-box {
            border: 2px solid #fff;
            border-radius: 10px;
        }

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

        tr td:nth-child(4) {
            text-align: left;
        }

        .form-box input:hover {
            box-shadow: 0 3px 12px 0 #333F4F;
            transition: all 0.9s ease;
            font-weight: 500;
            background: #fff;
            color: #333F4F;
        }

        .form-box input {
            border: 2px solid #333F4F !important;
            border-radius: 5px !important;
            background: #fff !important;
        }

        .select2-container {
            border: 2px solid #333F4F !important;
            border-radius: 5px !important;
        }

        .select2-container:hover {
            box-shadow: 0 3px 12px 0 #333F4F;
            transition: all 0.9s ease;
            font-weight: 500;
            background: #fff;
            border-radius: 5px;
            color: #333F4F;
        }

        #submitBtn:hover {
            box-shadow: 0 3px 12px 0 #333F4F;
            transition: all 0.9s ease;
            font-weight: 600;
            background: #fff;
            color: #333F4F;
        }

        #submitBtn {
            background: #333F4F;
        }

        .view-btn li:hover {
            border: 1px solid #333f4f;
            box-shadow: 0 3px 12px 0 #333F4F;
            transition: all 0.9s ease;
            font-weight: 600;
            background: #fff;
            color: #333F4F;
        }
    </style>

    <div class="row mt-lg-n5">
        <div class="col-md-12">

            <div class="card">

                <div class="card-body p-b-0">
                    <!-- Tab panes -->
                    <div class="tab-content">
                        <div class="tab-pane active" id="home7" role="tabpanel">
                            <div>

                                <div class="form-head mb-2 text-center">
                                    <div class="white-box p-1">
                                        <h4>Utility Management System</h4>
                                        <h4>Hamdard University</h4>
                                        <h4>@yield('title')</h4>
                                    </div>
                                </div>

                                @if (session()->has('status'))
                                    <div class="alert alert-success">
                                        {{ session()->get('status') }}
                                    </div>
                                @endif

                                @if (session()->has('errors'))
                                    <div class="alert alert-danger">
                                        {{ session()->get('errors') }}
                                    </div>
                                @endif

                                <div class="form-btn">
                                    <ul class="d-flex view-btn justify-content-end">
                                    </ul>
                                </div>

                                <div class="alert alert-danger" role="alert" id="duplicate_error" style="display: none;">
                                    Duplicate Data!
                                </div>

                                <form class="form-box form pt-3" action="{{ route('assignConsumerCostCenter.update') }}"
                                    method="POST" enctype="multipart/form-data">
                                    @csrf

                                    <input type="hidden" name="id" value="{{ base64_encode($data->id) }}">

                                    <div class="row mb-xl-n3">

                                        <div class="col-md-2">
                                            <div class="form-group mt-2" id="">
                                                <label>Company Code</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group" id="">
                                                <select name="assign_company" id="check_assign_company"
                                                    class="form-control form_wrapper select2" required>
                                                    <option disabled selected>Select</option>
                                                    @foreach ($companies as $item)
                                                        <option value="{{ $item->company_code }}"
                                                            @if ($data->assign_company == $item->company_code) selected @endif>
                                                            {{ $item->company_code . ' (' . $item->company_name . ')' }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            @if ($errors->first('assign_company'))
                                                <div class="text-danger">
                                                    {{ $errors->first('assign_company') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-2">
                                            <div class="form-group mt-2" id="">
                                                <label>Company Name</label>
                                            </div>
                                        </div>

                                        @php
                                            $comp = DB::table('acc_companies')
                                                ->select('*')
                                                ->where('company_code', $data->assign_company)
                                                ->first();
                                        @endphp

                                        <div class="col-md-4">
                                            <div class="form-group" id="">
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control company_name_check" readonly
                                                        id="company_title" placeholder="Company Name"
                                                        value="{{ $comp->company_name }}"
                                                        style="border: 2px solid #000000 !important;">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row mb-xl-n3">

                                        <div class="col-md-2">
                                            <div class="form-group mt-2" id="">
                                                <label>Project Code</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group" id="">
                                                <select name="assign_project" id="check_assign_project"
                                                    class="form-control form_wrapper select2" required>
                                                    <option disabled selected>Select</option>
                                                    @php

                                                        $project_dropdown_data = DB::table('acc_operating_units')
                                                            ->select('*')
                                                            ->where('company_code', $data->assign_company)
                                                            ->get();

                                                    @endphp

                                                    @foreach ($project_dropdown_data as $row)
                                                        <option value="{{ $row->project_code }}"
                                                            @if ($data->assign_project == $row->project_code) selected @endif>
                                                            {{ $row->project_code . ' (' . $row->project_name . ')' }}
                                                        </option>
                                                    @endforeach

                                                </select>
                                            </div>

                                            @if ($errors->first('assign_project'))
                                                <div class="text-danger">
                                                    {{ $errors->first('assign_project') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-2">
                                            <div class="form-group mt-2" id="">
                                                <label>Project Name</label>
                                            </div>
                                        </div>

                                        @php

                                            $project = DB::table('acc_operating_units')
                                                ->select('*')
                                                ->where('project_code', $data->assign_project)
                                                ->first();

                                        @endphp

                                        <div class="col-md-4">
                                            <div class="form-group" id="">
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control project_name_check" readonly
                                                        id="project_title" placeholder="Project Name"
                                                        value="{{ $project->project_name }}"
                                                        style="border: 2px solid #000000 !important;">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row mb-xl-n3">

                                        <div class="col-md-2">
                                            <div class="form-group mt-2" id="">
                                                <label>Faculty Code</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group" id="">
                                                <select name="assign_faculty" id="check_assign_faculty"
                                                    class="form-control form_wrapper select2" required>
                                                    <option disabled selected>Select</option>
                                                    @php

                                                        $faculty_dropdown_data = DB::table('acc_faculties')
                                                            ->select('*')
                                                            ->where('company_code', $data->assign_company)
                                                            ->get();

                                                    @endphp

                                                    @foreach ($faculty_dropdown_data as $row)
                                                        <option value="{{ $row->faculty_code }}"
                                                            @if ($data->assign_faculty == $row->faculty_code) selected @endif>
                                                            {{ $row->faculty_code . ' (' . $row->faculty_name . ')' }}
                                                        </option>
                                                    @endforeach

                                                </select>
                                            </div>

                                            @if ($errors->first('assign_faculty'))
                                                <div class="text-danger">
                                                    {{ $errors->first('assign_faculty') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-2">
                                            <div class="form-group mt-2" id="">
                                                <label>Faculty Name</label>
                                            </div>
                                        </div>

                                        @php

                                            $faculty = DB::table('acc_faculties')
                                                ->select('*')
                                                ->where('faculty_code', $data->assign_faculty)
                                                ->first();

                                        @endphp

                                        <div class="col-md-4">
                                            <div class="form-group" id="">
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control faculty_name_check" readonly
                                                        id="faculty_title" placeholder="Faculty Name"
                                                        value="{{ $faculty->faculty_name }}"
                                                        style="border: 2px solid #000000 !important;">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row mb-xl-n3">

                                        <div class="col-md-2">
                                            <div class="form-group mt-2" id="">
                                                <label>Institute Code</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group" id="">
                                                <select name="assign_institute" id="check_assign_institute"
                                                    class="form-control form_wrapper select2" required>
                                                    <option disabled selected>Select</option>
                                                    @php

                                                        $institute_dropdown_data = DB::table('acc_institute')
                                                            ->select('*')
                                                            ->where('company_code', $data->assign_company)
                                                            ->get();

                                                    @endphp

                                                    @foreach ($institute_dropdown_data as $row)
                                                        <option value="{{ $row->institute_code }}"
                                                            @if ($data->assign_institute == $row->institute_code) selected @endif>
                                                            {{ $row->institute_code . ' (' . $row->institute_name . ')' }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            @if ($errors->first('assign_institute'))
                                                <div class="text-danger">
                                                    {{ $errors->first('assign_institute') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-2">
                                            <div class="form-group mt-2" id="">
                                                <label>Institute Name</label>
                                            </div>
                                        </div>

                                        @php

                                            $institute = DB::table('acc_institute')
                                                ->select('*')
                                                ->where('institute_code', $data->assign_institute)
                                                ->first();

                                        @endphp

                                        <div class="col-md-4">
                                            <div class="form-group" id="">
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control institute_name_check"
                                                        readonly id="institute_title" placeholder="Institute Name"
                                                        value="{{ $institute->institute_name }}"
                                                        style="border: 2px solid #000000 !important;">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row mb-xl-n3">

                                        <div class="col-md-2">
                                            <div class="form-group mt-2" id="">
                                                <label>Department Code</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group" id="">
                                                <select name="assign_department" id="check_assign_department"
                                                    class="form-control form_wrapper select2" required>
                                                    <option disabled selected>Select</option>
                                                    @php

                                                        $department_dropdown_data = DB::table('acc_department')
                                                            ->select('*')
                                                            ->where('faculty_code', $data->assign_faculty)
                                                            ->get();

                                                    @endphp

                                                    @foreach ($department_dropdown_data as $row)
                                                        <option value="{{ $row->department_code }}"
                                                            @if ($data->assign_department == $row->department_code) selected @endif>
                                                            {{ $row->department_code . ' (' . $row->department_name . ')' }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            @if ($errors->first('assign_department'))
                                                <div class="text-danger">
                                                    {{ $errors->first('assign_department') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-2">
                                            <div class="form-group mt-2" id="">
                                                <label>Department Name</label>
                                            </div>
                                        </div>

                                        @php

                                            $department = DB::table('acc_department')
                                                ->select('*')
                                                ->where('department_code', $data->assign_department)
                                                ->first();

                                        @endphp

                                        <div class="col-md-4">
                                            <div class="form-group" id="">
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control department_name_check"
                                                        readonly id="department_title" placeholder="Department Name"
                                                        value="{{ $department->department_name }}"
                                                        style="border: 2px solid #000000 !important;">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row mb-xl-n3">

                                        <div class="col-md-2">
                                            <div class="form-group mt-2" id="">
                                                <label>Head Utility Code</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group" id="">
                                                <select name="assign_head_utility" id="check_assign_head_utility"
                                                    class="form-control form_wrapper select2" required>
                                                    <option disabled selected>Select</option>
                                                    @php

                                                        $head_of_utility_dropdown_data = DB::table('um_utility_head')
                                                            ->select('*')
                                                            ->where('assign_company', $data->assign_company)
                                                            ->where('status', 'Active')
                                                            ->get();

                                                    @endphp

                                                    @foreach ($head_of_utility_dropdown_data as $row)
                                                        <option value="{{ $row->hou_code }}"
                                                            @if ($data->assign_head_utility == $row->hou_code) selected @endif>
                                                            {{ $row->hou_code . ' (' . $row->hou_title . ')' }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            @if ($errors->first('assign_head_utility'))
                                                <div class="text-danger">
                                                    {{ $errors->first('assign_head_utility') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-2">
                                            <div class="form-group mt-2" id="">
                                                <label>Head Utility Name</label>
                                            </div>
                                        </div>

                                        @php

                                            $utility_head = DB::table('um_utility_head')
                                                ->select('*')
                                                ->where('hou_code', $data->assign_head_utility)
                                                ->first();

                                        @endphp

                                        <div class="col-md-4">
                                            <div class="form-group" id="">
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control head_utility_name_check"
                                                        readonly id="head_title" placeholder="Head Utility Name"
                                                        value="{{ $utility_head->hou_title }}"
                                                        style="border: 2px solid #000000 !important;">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row mb-xl-n3">

                                        <div class="col-md-2">
                                            <div class="form-group mt-2" id="">
                                                <label>Utility Group Code</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group" id="">
                                                <select name="assign_utility_group" id="check_assign_utility_group"
                                                    class="form-control form_wrapper select2" required>
                                                    <option value="" disabled selected>Select</option>
                                                    @php

                                                        $utility_group_dropdown_data = DB::table('um_utility_group')
                                                            ->select('*')
                                                            ->where('assign_company', $data->assign_company)
                                                            ->where('status', 'Active')
                                                            ->get();

                                                    @endphp

                                                    @foreach ($utility_group_dropdown_data as $row)
                                                        <option value="{{ $row->utility_group_code }}"
                                                            @if ($data->assign_utility_group == $row->utility_group_code) selected @endif>
                                                            {{ $row->utility_group_code . ' (' . $row->utility_group_name . ')' }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            @if ($errors->first('assign_utility_type'))
                                                <div class="text-danger">
                                                    {{ $errors->first('assign_utility_type') }}
                                                </div>
                                            @endif

                                        </div>

                                        <div class="col-md-2">
                                            <div class="form-group mt-2" id="">
                                                <label>Utility Group Name</label>
                                            </div>
                                        </div>

                                        @php

                                            $utility_group = DB::table('um_utility_group')
                                                ->select('*')
                                                ->where('utility_group_code', $data->assign_utility_group)
                                                ->first();

                                        @endphp

                                        <div class="col-md-4">
                                            <div class="form-group" id="">
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" readonly
                                                        id="utility_group_title" placeholder="Utility Group Name"
                                                        value="{{ $utility_group->utility_group_code }}"
                                                        style="border: 2px solid #000000 !important;">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row mb-xl-n3">

                                        <div class="col-md-2">
                                            <div class="form-group mt-2" id="">
                                                <label>Utility Type Code</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group" id="">
                                                <select name="assign_utility_type" id="check_assign_utility_type"
                                                    class="form-control form_wrapper select2" required>
                                                    <option disabled selected>Select</option>
                                                    @php

                                                        $utility_type_dropdown_data = DB::table('um_utility_type')
                                                            ->select('*')
                                                            ->where('assign_company', $data->assign_company)
                                                            ->where('status', 'Active')
                                                            ->get();

                                                    @endphp

                                                    @foreach ($utility_type_dropdown_data as $row)
                                                        <option value="{{ $row->utility_type_code }}"
                                                            @if ($data->assign_utility_type == $row->utility_type_code) selected @endif>
                                                            {{ $row->utility_type_code . ' (' . $row->utility_type_name . ')' }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            @if ($errors->first('assign_utility_type'))
                                                <div class="text-danger">
                                                    {{ $errors->first('assign_utility_type') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-2">
                                            <div class="form-group mt-2" id="">
                                                <label>Utility Type Name</label>
                                            </div>
                                        </div>

                                        @php

                                            $utility_type = DB::table('um_utility_type')
                                                ->select('*')
                                                ->where('utility_type_code', $data->assign_utility_type)
                                                ->first();

                                        @endphp

                                        <div class="col-md-4">
                                            <div class="form-group" id="">
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control utility_type_name" readonly
                                                        id="utility_type_title" placeholder="Utility Type Name"
                                                        value="{{ $utility_type->utility_type_name }}"
                                                        style="border: 2px solid #000000 !important;">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row mb-xl-n3">

                                        <div class="col-md-2">
                                            <div class="form-group mt-2" id="">
                                                <label>Consumer No.</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group" id="">
                                                <select name="assign_consumer" id="check_assign_consumer"
                                                    class="form-control form_wrapper select2" required>
                                                    <option disabled selected>Select</option>
                                                    @php

                                                        $consumer_dropdown_data = DB::table('um_consumer_no')
                                                            ->select('*')
                                                            ->where('assign_company', $data->assign_company)
                                                            ->where('status', 'Active')
                                                            ->get();

                                                    @endphp

                                                    @foreach ($consumer_dropdown_data as $row)
                                                        <option value="{{ $row->consumer_no_code }}"
                                                            @if ($data->assign_consumer == $row->consumer_no_code) selected @endif>
                                                            {{ $row->consumer_no_code . ' (' . $row->consumer_no_title . ')' }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            @if ($errors->first('assign_consumer'))
                                                <div class="text-danger">
                                                    {{ $errors->first('assign_consumer') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-2">
                                            <div class="form-group mt-2">
                                                <label>Account ID</label>
                                            </div>
                                        </div>

                                        @php

                                            $consumer_no = DB::table('um_consumer_no')
                                                ->select('*')
                                                ->where('consumer_no_code', $data->assign_consumer)
                                                ->first();

                                        @endphp

                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control consumer_name_check"
                                                        readonly id="consumer_title" placeholder="Account ID"
                                                        value="{{ $consumer_no->consumer_no_title }}"
                                                        style="border: 2px solid #000000 !important;">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="submit-btn d-flex justify-content-between">
                                        <button id="submitBtn" type="submit" class="btn btn-success mr-2">Update
                                        </button>
                                    </div>

                                </form>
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

    <script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>

    <script>
        $(document).ready(function() {
            // responsive table

            $('#example23').DataTable({
                responsive: true,
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass(
                'btn btn-primary mr-1');
        });


        // $('#check_assign_project').prop('disabled', true);
        // $('#project_title').prop('disabled', true);

        // $('#check_assign_faculty').prop('disabled', true);
        // $('#faculty_title').prop('disabled', true);

        // $('#check_assign_institute').prop('disabled', true);
        // $('#institute_title').prop('disabled', true);

        // $('#check_assign_department').prop('disabled', true);
        // $('#department_title').prop('disabled', true);

        // $('#check_assign_head_utility').prop('disabled', true);
        // $('#head_title').prop('disabled', true);

        // $('#check_assign_utility_group').prop('disabled', true);
        // $('#utility_group_title').prop('disabled', true);

        // $('#check_assign_utility_type').prop('disabled', true);
        // $('#utility_title').prop('disabled', true);

        // $('#check_assign_consumer').prop('disabled', true);
        // $('#consumer_title').prop('disabled', true);



        $("#check_assign_company").change(function(e) {

            e.preventDefault();
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            var assign_company = $('#check_assign_company').val();
            var assign_project = $('#check_assign_project').val();
            var assign_faculty = $('#check_assign_faculty').val();
            var assign_institute = $('#check_assign_institute').val();
            var assign_department = $('#check_assign_department').val();
            var assign_head_utility = $('#check_assign_head_utility').val();
            var assign_utility_group = $('#check_assign_utility_group').val();
            var assign_utility_type = $('#check_assign_utility_type').val();
            var assign_consumer = $('#check_assign_consumer').val();

            $.ajax({
                url: "{{ url('acc/assign-consumer/cost-center/get-companytitlebyid') }}",
                method: "POST",
                data: {
                    'assign_company': assign_company,
                    'assign_project': assign_project,
                    'assign_faculty': assign_faculty,
                    'assign_institute': assign_institute,
                    'assign_department': assign_department,
                    'assign_head_utility': assign_head_utility,
                    'assign_utility_group': assign_utility_group,
                    'assign_utility_type': assign_utility_type,
                    'assign_consumer': assign_consumer,
                },

                success: function(data) {
                    $('#company_title').val(data.response.company_title);

                    $('#check_assign_institute').prop('disabled', false);
                    $('#institute_title').empty();

                    $('#check_assign_project').html(data.response.project_dropdown);
                    $('#check_assign_faculty').html(data.response.faculty_dropdown);
                    $('#check_assign_institute').html(data.response.institute_dropdown);
                    $('#check_assign_department').html(data.response.department_dropdown);
                    $('#check_assign_head_utility').html(data.response.head_of_utility_dropdown);
                    $('#check_assign_utility_group').html(data.response.utility_group_dropdown);
                    $('#check_assign_utility_type').html(data.response.utility_type_dropdown);
                    $('#check_assign_consumer').html(data.response.consumer_dropdown);
                    if (data.response.duplicate_error == 1) {
                        $('#duplicate_error').show();
                        $('#submitBtn').attr('disabled', true);
                    } else {
                        $('#duplicate_error').hide();
                        $('#submitBtn').attr('disabled', false);
                    }
                }
            });
        })


        $("#check_assign_project").change(function(e) {

            e.preventDefault();
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            var assign_company = $('#check_assign_company').val();
            var assign_project = $('#check_assign_project').val();
            var assign_faculty = $('#check_assign_faculty').val();
            var assign_institute = $('#check_assign_institute').val();
            var assign_department = $('#check_assign_department').val();
            var assign_head_utility = $('#check_assign_head_utility').val();
            var assign_utility_group = $('#check_assign_utility_group').val();
            var assign_utility_type = $('#check_assign_utility_type').val();
            var assign_consumer = $('#check_assign_consumer').val();

            $.ajax({
                url: "{{ url('acc/assign-consumer/cost-center/get-projecttitlebyid') }}",
                method: "POST",
                data: {
                    'assign_company': assign_company,
                    'assign_project': assign_project,
                    'assign_faculty': assign_faculty,
                    'assign_institute': assign_institute,
                    'assign_department': assign_department,
                    'assign_head_utility': assign_head_utility,
                    'assign_utility_group': assign_utility_group,
                    'assign_utility_type': assign_utility_type,
                    'assign_consumer': assign_consumer,
                },

                success: function(data) {

                    $('#project_title').val(data.response.project_title);
                    if (data.response.duplicate_error == 1) {
                        $('#duplicate_error').show();
                        $('#submitBtn').attr('disabled', true);
                    } else {
                        $('#duplicate_error').hide();
                        $('#submitBtn').attr('disabled', false);
                    }
                }
            });
        })

        // $('#check_assign_project').on('change', function() {
        //     var projectCode = $(this).val(); // Get the selected project code
        //     if (projectCode) {
        //         $.ajax({
        //             type: 'GET',
        //             url: '/assign-consumer/cost-center/getpackagename/' +
        //                 projectCode, // Replace this URL with your route to fetch project name
        //             success: function(response) {
        //                 if (response.success) {
        //                     $('#project_title').val(response
        //                         .project_name); // Set the project name in the input field
        //                 } else {
        //                     $('#project_title').val(
        //                         ''); // Clear the input field if project name not found
        //                 }
        //             }
        //         });
        //     } else {
        //         $('#project_title').val(''); // Clear the input field if no project code selected
        //     }
        // });


        $("#check_assign_faculty").change(function(e) {

            e.preventDefault();
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            var assign_company = $('#check_assign_company').val();
            var assign_project = $('#check_assign_project').val();
            var assign_faculty = $('#check_assign_faculty').val();
            var assign_institute = $('#check_assign_institute').val();
            var assign_department = $('#check_assign_department').val();
            var assign_head_utility = $('#check_assign_head_utility').val();
            var assign_utility_group = $('#check_assign_utility_group').val();
            var assign_utility_type = $('#check_assign_utility_type').val();
            var assign_consumer = $('#check_assign_consumer').val();

            $.ajax({
                url: "{{ url('acc/assign-consumer/cost-center/get-facultytitlebyid') }}",
                method: "POST",
                data: {
                    'assign_company': assign_company,
                    'assign_project': assign_project,
                    'assign_faculty': assign_faculty,
                    'assign_institute': assign_institute,
                    'assign_department': assign_department,
                    'assign_head_utility': assign_head_utility,
                    'assign_utility_group': assign_utility_group,
                    'assign_utility_type': assign_utility_type,
                    'assign_consumer': assign_consumer,
                },

                success: function(data) {
                    $('#faculty_title').val(data.response.faculty_title);
                    $('#check_assign_department').html(data.response.department_dropdown);
                    $('#department_title').val(data.response.department_title);
                    if (data.response.duplicate_error == 1) {
                        $('#duplicate_error').show();
                        $('#submitBtn').attr('disabled', true);
                    } else {
                        $('#duplicate_error').hide();
                        $('#submitBtn').attr('disabled', false);
                    }
                }
            });
        })


        $("#check_assign_institute").change(function(e) {

            e.preventDefault();
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            var assign_company = $('#check_assign_company').val();
            var assign_project = $('#check_assign_project').val();
            var assign_faculty = $('#check_assign_faculty').val();
            var assign_institute = $('#check_assign_institute').val();
            var assign_department = $('#check_assign_department').val();
            var assign_head_utility = $('#check_assign_head_utility').val();
            var assign_utility_group = $('#check_assign_utility_group').val();
            var assign_utility_type = $('#check_assign_utility_type').val();
            var assign_consumer = $('#check_assign_consumer').val();

            $.ajax({
                url: "{{ url('acc/assign-consumer/cost-center/get-institutetitlebyid') }}",
                method: "POST",
                data: {
                    'assign_company': assign_company,
                    'assign_project': assign_project,
                    'assign_faculty': assign_faculty,
                    'assign_institute': assign_institute,
                    'assign_department': assign_department,
                    'assign_head_utility': assign_head_utility,
                    'assign_utility_group': assign_utility_group,
                    'assign_utility_type': assign_utility_type,
                    'assign_consumer': assign_consumer,
                },

                success: function(data) {

                    $('#institute_title').val(data.response.institute_title);

                    $('#check_assign_project').prop('disabled', false);
                    $('#check_assign_faculty').prop('disabled', false);
                    $('#check_assign_department').prop('disabled', false);
                    $('#check_assign_head_utility').prop('disabled', false);

                    $('#check_assign_project').html(data.response.project_dropdown);
                    $('#project_title').val(data.response.project_title);
                    $('#check_assign_faculty').html(data.response.faculty_dropdown);
                    $('#faculty_title').val(data.response.faculty_title);
                    $('#check_assign_department').html(data.response.department_dropdown);
                    $('#department_title').val(data.response.department_title);

                    if (data.response.duplicate_error == 1) {
                        $('#duplicate_error').show();
                        $('#submitBtn').attr('disabled', true);
                    } else {
                        $('#duplicate_error').hide();
                        $('#submitBtn').attr('disabled', false);
                    }
                }
            });
        })


        $("#check_assign_department").change(function(e) {

            e.preventDefault();
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            var assign_company = $('#check_assign_company').val();
            var assign_project = $('#check_assign_project').val();
            var assign_faculty = $('#check_assign_faculty').val();
            var assign_institute = $('#check_assign_institute').val();
            var assign_department = $('#check_assign_department').val();
            var assign_head_utility = $('#check_assign_head_utility').val();
            var assign_utility_group = $('#check_assign_utility_group').val();
            var assign_utility_type = $('#check_assign_utility_type').val();
            var assign_consumer = $('#check_assign_consumer').val();

            $.ajax({
                url: "{{ url('acc/assign-consumer/cost-center/get-departmenttitlebyid') }}",
                method: "POST",
                data: {
                    'assign_company': assign_company,
                    'assign_project': assign_project,
                    'assign_faculty': assign_faculty,
                    'assign_institute': assign_institute,
                    'assign_department': assign_department,
                    'assign_head_utility': assign_head_utility,
                    'assign_utility_group': assign_utility_group,
                    'assign_utility_type': assign_utility_type,
                    'assign_consumer': assign_consumer,
                },

                success: function(data) {

                    $('#department_title').val(data.response.department_title);

                    if (data.response.duplicate_error == 1) {
                        $('#duplicate_error').show();
                        $('#submitBtn').attr('disabled', true);
                    } else {
                        $('#duplicate_error').hide();
                        $('#submitBtn').attr('disabled', false);
                    }
                }
            });
        })


        $("#check_assign_head_utility").change(function(e) {

            e.preventDefault();
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            var assign_company = $('#check_assign_company').val();
            var assign_project = $('#check_assign_project').val();
            var assign_faculty = $('#check_assign_faculty').val();
            var assign_institute = $('#check_assign_institute').val();
            var assign_department = $('#check_assign_department').val();
            var assign_head_utility = $('#check_assign_head_utility').val();
            var assign_utility_group = $('#check_assign_utility_group').val();
            var assign_utility_type = $('#check_assign_utility_type').val();
            var assign_consumer = $('#check_assign_consumer').val();

            $.ajax({
                url: "{{ url('acc/assign-consumer/cost-center/get-headtitlebyid') }}",
                method: "POST",
                data: {
                    'assign_company': assign_company,
                    'assign_project': assign_project,
                    'assign_faculty': assign_faculty,
                    'assign_institute': assign_institute,
                    'assign_department': assign_department,
                    'assign_head_utility': assign_head_utility,
                    'assign_utility_group': assign_utility_group,
                    'assign_utility_type': assign_utility_type,
                    'assign_consumer': assign_consumer,
                },

                success: function(data) {

                    $('#head_title').val(data.response.head_title);

                    $('#check_assign_utility_group').prop('disabled', false);

                    if (data.response.duplicate_error == 1) {
                        $('#duplicate_error').show();
                        $('#submitBtn').attr('disabled', true);
                    } else {
                        $('#duplicate_error').hide();
                        $('#submitBtn').attr('disabled', false);
                    }
                }
            });
        })


        $("#check_assign_utility_group").change(function(e) {
            e.preventDefault();
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            var assign_company = $('#check_assign_company').val();
            var assign_project = $('#check_assign_project').val();
            var assign_faculty = $('#check_assign_faculty').val();
            var assign_institute = $('#check_assign_institute').val();
            var assign_department = $('#check_assign_department').val();
            var assign_head_utility = $('#check_assign_head_utility').val();
            var assign_utility_group = $('#check_assign_utility_group').val();
            var assign_utility_type = $('#check_assign_utility_type').val();
            var assign_consumer = $('#check_assign_consumer').val();

            $.ajax({
                url: "{{ route('getutilitygroupbyid_for_consumerno_costcenter') }}",
                method: "POST",
                data: {
                    'assign_company': assign_company,
                    'assign_project': assign_project,
                    'assign_faculty': assign_faculty,
                    'assign_institute': assign_institute,
                    'assign_department': assign_department,
                    'assign_head_utility': assign_head_utility,
                    'assign_utility_group': assign_utility_group,
                    'assign_utility_type': assign_utility_type,
                    'assign_consumer': assign_consumer,
                },

                success: function(data) {

                    $('#utility_group_title').val(data.response.utility_group_title);

                    $('#check_assign_utility_type').prop('disabled', false);
                    $('#check_assign_consumer').prop('disabled', false);


                    $('#check_assign_utility_type').html(data.response.utility_type_dropdown);
                    $('#check_assign_consumer').html(data.response.consumer_dropdown);
                    $('#utility_type_title').val(data.response.utility_type_title);

                    if (data.response.duplicate_error == 1) {
                        $('#duplicate_error').show();
                        $('#submitBtn').attr('disabled', true);
                    } else {
                        $('#duplicate_error').hide();
                        $('#submitBtn').attr('disabled', false);
                    }
                }
            });
        })


        $("#check_assign_utility_type").change(function(e) {

            e.preventDefault();
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            var assign_company = $('#check_assign_company').val();
            var assign_project = $('#check_assign_project').val();
            var assign_faculty = $('#check_assign_faculty').val();
            var assign_institute = $('#check_assign_institute').val();
            var assign_department = $('#check_assign_department').val();
            var assign_head_utility = $('#check_assign_head_utility').val();
            var assign_utility_group = $('#check_assign_utility_group').val();
            var assign_utility_type = $('#check_assign_utility_type').val();
            // alert(assign_utility_type);
            var assign_consumer = $('#check_assign_consumer').val();

            $.ajax({
                url: "{{ url('acc/assign-consumer/cost-center/get-utilitytitlebyid') }}",
                method: "POST",
                data: {
                    'assign_company': assign_company,
                    'assign_project': assign_project,
                    'assign_faculty': assign_faculty,
                    'assign_institute': assign_institute,
                    'assign_department': assign_department,
                    'assign_head_utility': assign_head_utility,
                    'assign_utility_group': assign_utility_group,
                    'assign_utility_type': assign_utility_type,
                    'assign_consumer': assign_consumer,
                },

                success: function(data) {

                    $('#utility_type_title').val(data.response.utility_type_title);

                    $('#check_assign_consumer').prop('disabled', false);

                    if (data.response.duplicate_error == 1) {
                        $('#duplicate_error').show();
                        $('#submitBtn').attr('disabled', true);
                    } else {
                        $('#duplicate_error').hide();
                        $('#submitBtn').attr('disabled', false);
                    }
                }
            });
        })


        $("#check_assign_consumer").change(function(e) {

            e.preventDefault();
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            var assign_company = $('#check_assign_company').val();
            var assign_project = $('#check_assign_project').val();
            var assign_faculty = $('#check_assign_faculty').val();
            var assign_institute = $('#check_assign_institute').val();
            var assign_department = $('#check_assign_department').val();
            var assign_head_utility = $('#check_assign_head_utility').val();
            var assign_utility_group = $('#check_assign_utility_group').val();
            var assign_utility_type = $('#check_assign_utility_type').val();
            var assign_consumer = $('#check_assign_consumer').val();

            $.ajax({
                url: "{{ url('acc/assign-consumer/cost-center/get-consumertitlebyid') }}",
                method: "POST",
                data: {
                    'assign_company': assign_company,
                    'assign_project': assign_project,
                    'assign_faculty': assign_faculty,
                    'assign_institute': assign_institute,
                    'assign_department': assign_department,
                    'assign_head_utility': assign_head_utility,
                    'assign_utility_group': assign_utility_group,
                    'assign_utility_type': assign_utility_type,
                    'assign_consumer': assign_consumer,
                },

                success: function(data) {

                    $('#consumer_title').val(data.response.consumer_title);

                    if (data.response.duplicate_error == 1) {
                        $('#duplicate_error').show();
                        $('#submitBtn').attr('disabled', true);
                    } else {
                        $('#duplicate_error').hide();
                        $('#submitBtn').attr('disabled', false);
                    }
                }
            });
        })



        $("#check_assign_consumer").on("keyup", function() {
            checkduplicatedata();
        })

        function checkduplicatedata() {

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            var assign_company = $('#check_assign_company').val();
            var assign_project = $('#check_assign_project').val();
            var assign_faculty = $('#check_assign_faculty').val();
            var assign_institute = $('#check_assign_institute').val();
            var assign_department = $('#check_assign_department').val();
            var assign_head_utility = $('#check_assign_head_utility').val();
            var assign_utility_group = $('#check_assign_utility_group').val();
            var assign_utility_type = $('#check_assign_utility_type').val();
            var assign_consumer = $('#check_assign_consumer').val();

            $.ajax({
                url: "{{ url('/acc/assign-consumer/cost-center/checkduplicatedataassign-consumer') }}",
                method: "POST",
                data: {
                    'assign_company': assign_company,
                    'assign_project': assign_project,
                    'assign_faculty': assign_faculty,
                    'assign_institute': assign_institute,
                    'assign_department': assign_department,
                    'assign_head_utility': assign_head_utility,
                    'assign_utility_group': assign_utility_group,
                    'assign_utility_type': assign_utility_type,
                    'assign_consumer': assign_consumer,
                },

                success: function(data) {
                    if (data.response.duplicate_error == 1) {
                        $('#duplicate_error').show();
                        $('#submitBtn').attr('disabled', true);
                    } else {
                        $('#duplicate_error').hide();
                        $('#submitBtn').attr('disabled', false);
                    }
                }
            });
        }

        $(".alert-success").delay(2000).slideUp(300);
    </script>

@endsection
