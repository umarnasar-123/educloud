@extends('layout.main')
@section('title',
    !empty($data)
    ? 'Edit Visiting Faculty Conveyance Allowance'
    : 'Visiting Faculty Conveyance
    Allowance')
@section('main')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.1/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.3.3/css/buttons.dataTables.min.css">

    <style>
      
      table thead tr th {
            background: #343a40;
            color: #fff;
            border: 2px solid #fff !important;
            position: sticky;
            top: 0;
            z-index: 1;
        }

        tbody tr td {
            border: 2px solid #343a40 !important;
            border-radius: 8px !important;
        }

        .Btn:hover {
            box-shadow: 0 3px 12px 0 #333F4F;
            transition: all 0.9s ease;
            font-weight: 600;
            background: #fff;
            color: #333F4F;
        }

        .loader {
            display: none;
            position: fixed;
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

        .expened-text {
            min-width: 200px;
            display: block;
            width: 100%;
            padding: 0.375rem 0.75rem;
            font-size: 1rem;
            line-height: 1.5;
            color: #495057;
            background-color: #fff;
            background-clip: padding-box;
            border: 1px solid #ced4da;
            border-radius: 0.25rem;
            transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
        }

        .expened-text:focus {
            border-color: #80bdff;
            outline: 0;
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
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
            transform: scale(1.2);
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

        .fileItem {
            display: grid !important;
            grid-template-columns: auto auto !important;
            align-items: center !important;
            border: 1px solid #ccc !important;
            border-radius: 5px !important;
            padding: 5px 10px !important;
            margin-bottom: 5px !important;
        }

        .fileName {
            overflow: hidden !important;
            white-space: normal !important;
            word-wrap: break-word !important;
            margin-right: 10px !important;
        }

        .p-info {
            margin-bottom: 5px !important;
            font-weight: 500 !important;
        }

        .swal2-icon-content {
            display: none !important;
        }

        .col-md-1-5 {
            flex: 0 0 12.5%;
            /* 1.5 columns out of 12 total columns */
            max-width: 12.5%;
        }

        .disabled-input {
            background-color: #e9ecef !important;
            color: #6c757d !important;
            border-color: #ced4da !important;
            cursor: not-allowed !important;
            opacity: 1 !important;
        }

        .disabled-button {
            background-color: #e9ecef !important;
            color: #6c757d !important;
            cursor: not-allowed !important;
            opacity: 0.7 !important;

        }
    </style>

    <div class="row page-titles">

        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor"></h4>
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
    <form method="POST" id="myForm" class="needs-validation" novalidate>

        <input type="hidden" name="id" value="{{ base64_encode($data->id ?? '') }}">
        <div class="row">
            <div class="col-lg-12 ">
                <div class="card">
                    <div class="card-body">
                        @csrf
                        <div class="row">
                            <div class="col-md-12">
                                <div class="container-fluid p-0 mb-2 align-items-center border pt-0 py-2 rounded"
                                    style="border-bottom: 10px solid #343A40 !important;">
                                    <div class="col-md-12">
                                        <h6 class="mb-2 border-bottom justify-content-center py-3 px-2 mt-0 text-white rounded-top"
                                            style="background-color: #343A40;text-align: center;font-size: 18px;font-weight: 500;">
                                            @yield('title')</h6>
                                    </div>
                                    @if (empty($data))
                                        <div class="nav nav-tabs mt-3 mb-3" id="nav-tab" role="tablist"
                                            style="gap: 3px; display: grid !important;
                                            grid-template-columns: 1fr 1fr 1fr 1fr 1fr 1fr 1fr !important;border-block-end: 2px solid #343a40;
                                            border-block-start: 2px solid #343a40; padding-top: 10px; padding-bottom: 11px;">
                                            <button type="button" class="btn btn-info submitted" id="view">
                                                <i class="fas fa-file-alt"></i> Form
                                            </button>
                                        </div>
                                    @endif
                                    <div class="form">
                                        <div class="container mb-3 justify-content-center border pt-0 py-2 rounded row-with-shadow"
                                            style="border-bottom: 9px solid #343A40 !important;border-top: 9px solid #343A40 !important;">
                                            <div class="row justify-content-center align-items-center g-2"
                                                style="gap: 250px;">
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label class="mb-0 font-weight-bold">VFCA ID.</label>
                                                        <div class="input-group mb-0 form-input">
                                                            <input type="text"
                                                                class="form-control custom-placeholder submitted"
                                                                placeholder="VFCA ID." id="vfca_no"
                                                                value="{{ !empty($data) ? $data->vfca_id : $vfca_id }}"
                                                                name="vfca_id" readonly
                                                                style="border: 2px solid #c1c1c1; height: 32px !important;">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label
                                                            class="mb-0 font-weight-bold">{{ !empty($data) ? 'Updated On' : 'Created On' }}</label>
                                                        <div class="input-group mb-0 form-input">
                                                            <input type="text"
                                                                class="form-control custom-placeholder submitted"
                                                                placeholder="Created On" id="dateOfInduction"
                                                                name="created_on" readonly
                                                                style="border: 2px solid #c1c1c1;height: 32px !important;">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        @if (!empty($data))
                                            @php
                                                $company_title = !empty($data)
                                                    ? optional(
                                                        DB::table('acc_companies')
                                                            ->where('company_code', $data->company_code)
                                                            ->first(),
                                                    )->company_name
                                                    : '';
                                                $visiting_teacher_type_title = !empty($data)
                                                    ? optional(
                                                        DB::table('acc_visiting_teacher_type')
                                                            ->where(
                                                                'visiting_teacher_type_code',
                                                                $data->visiting_teacher_type_code,
                                                            )
                                                            ->first(),
                                                    )->visiting_teacher_type
                                                    : '';
                                                $project_title = !empty($data)
                                                    ? optional(
                                                        DB::table('acc_operating_units')
                                                            ->where('project_code', $data->project_code)
                                                            ->first(),
                                                    )->project_name
                                                    : '';
                                                $designation_title = !empty($data)
                                                    ? optional(
                                                        DB::table('emp_designation')
                                                            ->where('designation_id', $data->designation_id)
                                                            ->first(),
                                                    )->designation
                                                    : '';
                                            @endphp
                                        @endif
                                        @php
                                            $isDisabled = !empty($data) && $data->status == 'Inactive';
                                        @endphp
                                        <div class="container-fluid">
                                            <div class="row align-items-center m-1  mb-3 justify-content-center border pt-0 py-2 rounded row-with-shadow"
                                                style="border: 3px solid;border-inline: 9px solid #343A40 !important;">
                                                <div class="col-md-2 pb-2" style="padding-left: 10px;padding-right: 0;">
                                                    <h6 class="mb-0 font-weight-bold">Company</h6>
                                                </div>
                                                <div class="col-md-3 pb-2">
                                                    <select
                                                        class="form-select custom-select select2 form-select2 company submitted"
                                                        id="comp_code" name="company_code" onchange="appendOptions(this)"
                                                        {{ $isDisabled ? 'disabled' : '' }}>
                                                        <option value="">---------------- Select ----------------
                                                        </option>
                                                        @foreach ($companies as $company)
                                                            <option value="{{ $company->company_code }}"
                                                                @if (!empty($data) && $data->company_code == $company->company_code) selected @endif
                                                                data-company-name="{{ $company->company_name }}">
                                                                {{ $company->company_code }} -
                                                                ({{ $company->company_name }})
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                <div class="col-md-7 pb-2">
                                                    <input type="text"
                                                        style="font-weight: bold;text-align: center;opacity: 1"
                                                        placeholder="Company Title" id="company_title"
                                                        @if (!empty($data)) value="{{ $company_title }}" @endif
                                                        class="form-control" disabled>
                                                </div>

                                                <div class="col-md-2 pb-2" style="padding-left: 10px;padding-right: 0;">
                                                    <h6 class="mb-0 font-weight-bold">Visiting Teacher Type</h6>
                                                </div>

                                                <div class="col-md-3 pb-2">
                                                    <select
                                                        class="form-select custom-select select2 form-select2 company submitted"
                                                        id="visitingTeacherType" name="visiting_teacher_type_code"
                                                        {{ $isDisabled ? 'disabled' : '' }}>
                                                        <option value="">---------------- Select ----------------
                                                        </option>
                                                        @if (!empty($data))
                                                            @foreach ($visiting_code as $v)
                                                                <option value="{{ $v->visiting_teacher_type_code }}"
                                                                    @if (!empty($data) && $data->visiting_teacher_type_code == $v->visiting_teacher_type_code) selected @endif>
                                                                    {{ $v->visiting_teacher_type_code }}
                                                                    -({{ $v->visiting_teacher_type }})
                                                                </option>
                                                            @endforeach
                                                        @endif
                                                    </select>
                                                </div>

                                                <div class="col-md-7 pb-2">
                                                    <input type="text"
                                                        style="font-weight: bold;text-align: center;opacity: 1"
                                                        placeholder="Visiting Teacher Type Title"
                                                        @if (!empty($data)) value="{{ $visiting_teacher_type_title }}" @endif
                                                        id="visiting_teacher_type_title" class="form-control" disabled>
                                                </div>

                                                <div class="col-md-2 pb-2" style="padding-left: 10px;padding-right: 0;">
                                                    <h6 class="mb-0 font-weight-bold">Project</h6>
                                                </div>

                                                <div class="col-md-3 pb-2">
                                                    <select
                                                        class="form-select custom-select select2 form-select2 project submitted"
                                                        id="projectCode" name="project_code"
                                                        {{ $isDisabled ? 'disabled' : '' }}>
                                                        <option value="">---------------- Select ----------------
                                                        </option>
                                                        @if (!empty($data))
                                                            @foreach ($project as $p)
                                                                <option value="{{ $p->project_code }}"
                                                                    @if (!empty($data) && $data->project_code == $p->project_code) selected @endif>
                                                                    {{ $p->project_code }} -({{ $p->project_name }})
                                                                </option>
                                                            @endforeach
                                                        @endif
                                                    </select>
                                                </div>

                                                <div class="col-md-7 pb-2">
                                                    <input type="text"
                                                        style="font-weight: bold;text-align: center;opacity: 1"
                                                        placeholder="Project Title" id="project_title"
                                                        @if (!empty($data)) value="{{ $project_title }}" @endif
                                                        class="form-control" disabled>
                                                </div>

                                                <div class="col-md-2 pb-2" style="padding-left: 10px;padding-right: 0;">
                                                    <h6 class="mb-0 font-weight-bold">Designation</h6>
                                                </div>

                                                <div class="col-md-3 pb-2">
                                                    <select
                                                        class="form-select custom-select select2 form-select2 designation submitted"
                                                        id="designation" name="designation_id"
                                                        {{ $isDisabled ? 'disabled' : '' }}>
                                                        <option value="">---------------- Select ----------------
                                                        </option>
                                                        @if (!empty($data))
                                                            @foreach ($designation as $d)
                                                                <option value="{{ $d->designation_id }}"
                                                                    @if (!empty($data) && $data->designation_id == $d->designation_id) selected @endif>
                                                                    {{ $d->designation_id }} -({{ $d->designation }})
                                                                </option>
                                                            @endforeach
                                                        @endif
                                                    </select>
                                                </div>

                                                <div class="col-md-7 pb-2">
                                                    <input type="text"
                                                        style="font-weight: bold;text-align: center;opacity: 1"
                                                        placeholder="Designation Title" id="designation_title"
                                                        class="form-control" disabled
                                                        @if (!empty($data)) value="{{ $designation_title }}" @endif>
                                                </div>
                                                <div class="col-md-2 pb-2" style="padding-left: 10px;padding-right: 0;">
                                                    <h6 class="mb-0 font-weight-bold">Conveyance Allowance</h6>
                                                </div>
                                                <div class="col-md-3 pb-2">
                                                    <input type="number" style="font-weight: bold;"
                                                        placeholder="Enter Conveyance Allowance"
                                                        @if (empty($data)) disabled @endif
                                                        {{ $isDisabled ? 'disabled' : '' }} name="conveyance_allowance"
                                                        id="conveyanceAllowance" class="form-control submitted"
                                                        @if (!empty($data)) value="{{ $data->conveyance_allowance }}" @endif>
                                                </div>
                                                <div class="col-md-7 pb-2" style="text-align: center;">
                                                    @if (!empty($data))
                                                        <button type="button" style="padding: 6px 50px;" name="status"
                                                            class="btn {{ $data->status == 'Active' ? 'btn-dribbble' : 'btn-success' }} submitted"
                                                            id="status"
                                                            value="{{ $data->status == 'Active' ? 'Inactive' : 'Active' }}"
                                                            onclick="approval('{{ $data->status == 'Active' ? 'Inactive' : 'Active' }}', '{{ $data->vfca_id }}')">
                                                            {{ $data->status == 'Active' ? 'Click To Inactive' : 'Click To Active' }}
                                                        </button>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                        <div class="container" style="text-align: center;">
                                            <button type="submit" style="padding: 6px 50px;"
                                                class="btn btn-clr submitted" id="save"
                                                {{ !empty($data) && $data->status == 'Inactive' ? 'disabled' : '' }}>
                                                {{ !empty($data) && $data->status == 'Inactive' ? 'Activate to update' : (!empty($data) ? 'Update' : 'Save') }}
                                            </button>
                                        </div>
                                    </div>
                                    @if (empty($data))
                                        <div class="show_table d-none">
                                            <div class="table-responsive m-t-40">
                                                <table id="example23"
                                                    class="display nowrap table table-hover table-striped table-bordered"
                                                    cellspacing="0" width="100%">
                                                    <thead style="color: white; background: #343A40;">
                                                        <tr>
                                                            <th align="center"
                                                                style="width: 10%;text-align: center;font-size: 14px;">
                                                                S:NO.
                                                            </th>
                                                            <th align="center"
                                                                style="width: 20%;text-align: center;font-size: 14px;">
                                                                Company
                                                            </th>
                                                            <th align="center"
                                                                style="width: 27%;text-align: center;font-size: 14px;">
                                                                Visiting
                                                                Teacher Type</th>
                                                            <th align="center"
                                                                style="width: 27%;text-align: center;font-size: 14px;">
                                                                Project
                                                            </th>
                                                            <th align="center"
                                                                style="width: 20%;text-align: center;font-size: 14px;">
                                                                Designation
                                                            </th>
                                                            <th align="center"
                                                                style="width: 20%;text-align: center;font-size: 14px;">
                                                                Conveyance Allowance
                                                            </th>
                                                            <th align="center"
                                                                style="width: 27%;text-align: center;font-size: 14px;">
                                                                Created
                                                                At
                                                            </th>
                                                            <th align="center"
                                                                style="width: 27%;text-align: center;font-size: 14px;">
                                                                Status
                                                            </th>
                                                            <th align="center"
                                                                style="width: 20%;text-align: center;font-size: 14px;">
                                                                Action
                                                            </th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach ($data_acc as $key => $row)
                                                            <tr>
                                                                <td>
                                                                    <p
                                                                        style="font-size: 12px;font-weight: 500;text-align: center;">
                                                                        {{ ++$key }}</p>
                                                                </td>
                                                                <td>
                                                                    <p
                                                                        style="font-size: 12px;font-weight: 500;text-align: center;">
                                                                        {{ $row->company_code }}
                                                                        ({{ $row->company_name }})
                                                                    </p>
                                                                </td>
                                                                <td>
                                                                    <p
                                                                        style="font-size: 12px;font-weight: 500;text-align: center;">
                                                                        {{ $row->visiting_teacher_type_code }}
                                                                        ({{ $row->visiting_teacher_type_name }})
                                                                    </p>
                                                                </td>
                                                                <td>
                                                                    <p
                                                                        style="font-size: 12px;font-weight: 500;text-align: center;">
                                                                        {{ $row->project_code }}
                                                                        ({{ $row->project_name }})
                                                                    </p>
                                                                </td>
                                                                <td>
                                                                    <p
                                                                        style="font-size: 12px;font-weight: 500;text-align: center;">
                                                                        {{ $row->designation_id }}
                                                                        ({{ $row->designation }})
                                                                    </p>
                                                                </td>
                                                                <td>
                                                                    <p
                                                                        style="font-size: 12px;font-weight: 500;text-align: center;">
                                                                        {{ $row->conveyance_allowance }}</p>
                                                                </td>
                                                                <td>
                                                                    <p
                                                                        style="font-size: 12px;font-weight: 500;text-align: center;">
                                                                        {{ $row->created_on }}</p>
                                                                </td>
                                                                <td>
                                                                    <div id="specificDiv" style="text-align: center;">
                                                                        @if ($row->status == 'Active')
                                                                            <span class="badge bg-success text-light"
                                                                                style="font-weight: 700;font-size: 12px;">{{ $row->status }}</span>
                                                                        @elseif($row->status == 'Inactive')
                                                                            <span class="badge bg-danger text-light"
                                                                                style="font-weight: 700;font-size: 12px;">{{ $row->status }}</span>
                                                                        @else
                                                                            <span class="badge bg-primary text-light"
                                                                                style="font-weight: 700;font-size: 12px;">{{ $row->status }}</span>
                                                                        @endif
                                                                    </div>
                                                                </td>
                                                                <td><a target="_blank"
                                                                        href="{{ route('visiting-conveyance-allowance-create') }}?id={{ base64_encode($row->id) }}"
                                                                        class="btn btn-clr">Edit</a>
                                                                </td>
                                                            </tr>
                                                        @endforeach

                                                    </tbody>
                                                    <tfoot style=" color: white; background: #343A40;">
                                                        <tr>
                                                            <th></th>
                                                            <th></th>
                                                            <th></th>
                                                            <th></th>
                                                            <th></th>
                                                            <th></th>
                                                            <th></th>
                                                            <th></th>
                                                            <th></th>
                                                        </tr>
                                                    </tfoot>
                                                </table>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
    <div class="loader"></div>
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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.min.js"></script>

    <script>
        function approval(action, vfca_id) {
            // Ensure vfca_id is provided
            if (!vfca_id) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'No VFCA ID selected.',
                });
                return;
            }

            Swal.fire({
                title: action === 'Active' ? 'Activate' : 'Deactivate',
                text: `Are you sure you want to ${action}?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, proceed',
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });
                    $('#update').prop('disabled', true);

                    $.ajax({
                        type: 'POST',
                        url: '/vfca/status/update', // Your URL to handle status update
                        data: {
                            vfca_id: vfca_id,
                            status: action, // 'Active' or 'Inactive'
                        },
                        beforeSend: function() {
                            $('.loader').show();
                        },
                        complete: function() {
                            $('.loader').hide();
                        },
                        success: function(data) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Status Updated',
                                text: `VFCA ID : ${vfca_id} has been marked as ${action}.`,
                            });
                            window.location.href =
                                '{{ route('visiting-conveyance-allowance-create') }}';
                        },
                        error: function(xhr, status, error) {
                            $('#update').prop('disabled', false);

                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'Failed to update VFCA status. Please try again.',
                            });
                        }
                    });
                }
            });
        }

        $("#view").click(function() {
            if ($('#view').text().trim() === 'Form') {
                $('.form').show();
                $('.show_table').addClass('d-none').hide();

                $('#view').html('<i class="fas fa-list"></i> Listing');
            } else {
                $('.form').hide();
                $('.show_table').removeClass('d-none').show();

                // Initialize DataTable and apply button styling when .show_table is visible
              
                $('#view').html('<i class="fas fa-file-alt"></i> Form');
            }
        });


        var datadd = @json($data);

        $("#save").on('click', function(e) {
            e.preventDefault();

            $('#saved_as').val('Active');

            var formData = new FormData($("#myForm")[0]);
            var url = "{{ route('visiting-conveyance-allowance-store') }}";

            $.ajax({
                type: "POST",
                enctype: 'multipart/form-data',
                url: url,
                data: formData,
                processData: false,
                contentType: false,
                beforeSend: function() {
                    $('.loader').show();
                    $('#save').prop('disabled', true);
                },
                complete: function() {
                    $('.loader').hide();
                    $('#save').prop('disabled', false);
                },
                success: function(data) {
                    if (!data.status) {
                        handleErrorResponse(data.message);
                    } else {
                        handleSuccessResponse(data);
                    }
                },
                error: function(xhr, status, error) {
                    $('.loader').hide();
                    $('#save').prop('disabled', false);
                    Swal.fire({
                        icon: 'error',
                        title: 'Unexpected Error',
                        text: 'An unexpected error occurred. Please try again.',
                    });
                    console.error("Error: " + error);
                }
            });
        });

        function handleErrorResponse(messages) {
            var errorString = Array.isArray(messages) ? messages.join('<br>') : messages;
            Swal.fire({
                icon: 'error',
                title: 'Error',
                html: errorString,
            });
        }

        function handleSuccessResponse(data) {
            var vfca_no = $('#vfca_no').val();
            $('.loader').hide();
            Swal.fire({
                icon: 'success',
                title: 'Operation Successful',
                text: data.message,
            }).then(() => {
                $('#print').prop('disabled', false);
                if (JSON.stringify(datadd) === '{}' || datadd === '') {
                    // Reset the form fields if data is empty
                    $('#comp_code').val(null).trigger('change');
                    $('#visitingTeacherType').val(null).trigger('change');
                    $('#projectCode').val(null).trigger('change');
                    $('#designation').val(null).trigger('change');
                    $('[name="conveyance_allowance"]').val('');
                    $('[name="conveyance_allowance"]').prop('disabled', false);
                    vfca_no++;
                    $('#vfca_no').val(vfca_no);
                } else {
                    $('.submitted').prop('disabled', true);
                    $('#save').prop('disabled', true);
                    window.location.href = '{{ route('visiting-conveyance-allowance-create') }}';
                }
            });
        }

        document.addEventListener('DOMContentLoaded', function() {
            var today = new Date();
            var formattedDate = [
                String(today.getDate()).padStart(2, '0'),
                String(today.getMonth() + 1).padStart(2, '0'),
                today.getFullYear()
            ].join('-');

            document.getElementById('dateOfInduction').value = formattedDate;
            $('#dateOfInduction').prop('readonly', true);
        });

        var visiting_code = @json($visiting_code);
        var project = @json($project);
        var designation = @json($designation);

        function disableSelectOptions(selector) {
            $(selector).empty().append(`<option value="" selected>No data found</option>`);
        }
        const updateSelectOptions = (selector, data, valueKey, textKey) => {
            const selectElement = $(selector);
            selectElement.empty();
            if (data.length > 0) {
                selectElement.append(`<option value="" selected>---------------- Select ----------------</option>`);
                $.each(data, function(index, option) {
                    let text = option[textKey] ? ` -(${option[textKey]})` : '';
                    selectElement.append(
                        `<option value="${option[valueKey]}">${option[valueKey]}${text}</option>`
                    );
                });
            } else {
                selectElement.append(`<option value="" disabled selected>No data found</option>`);
            }
        };

        function resetTitle() {
            $('#designation_title').val('');
            $('#project_title').val('');
            $('#visiting_teacher_type_title').val('');
        }

        function appendOptions(selected) {
            var selectedValue = selected.value;

            if (selectedValue) {
                resetTitle();
                $(`[name="conveyance_allowance"]`).prop('disabled', false);

                var filteredVisiting = visiting_code.filter(function(v) {
                    return v.company_code === selectedValue;
                });
                var filteredProject = project.filter(function(p) {
                    return p.company_code === selectedValue;
                });

                if (filteredVisiting) {
                    updateSelectOptions(`[name="visiting_teacher_type_code"]`, filteredVisiting,
                        'visiting_teacher_type_code', 'visiting_teacher_type');
                } else {
                    disableSelectOptions(`[name="visiting_teacher_type_code"]`);
                }

                if (filteredProject) {
                    updateSelectOptions(`[name="project_code"]`, filteredProject, 'project_code', 'project_name');
                } else {
                    disableSelectOptions(`[name="project_code"]`);
                }

                if (designation) {
                    updateSelectOptions(`[name="designation_id"]`, designation, 'designation_id', 'designation');
                } else {
                    disableSelectOptions(`[name="designation_id"]`);
                }

            } else {
                disableSelectOptions(`[name="visiting_teacher_type_code"]`);
                disableSelectOptions(`[name="project_code"]`);
                disableSelectOptions(`[name="designation_id"]`);
                $(`[name="conveyance_allowance"]`).prop('disabled', true);
                resetTitle();
            }
        }

        $(document).ready(function() {

            $('#example23').DataTable({
            responsive: true,
            dom: 'Blfrtip',
            buttons: [
                'copy', 'csv', 'excel', 'pdf', 'print'
            ]
        });
        $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');

            if (window.location.href === '{{ route('visiting-conveyance-allowance-create') }}') {
                $('.form').hide(); // Hide the form
                $('.show_table').removeClass('d-none').show(); // Show the table
            }
            $('#visitingTeacherType').on('change', function() {
                const selectedText = $(this).find('option:selected').text();
                const meaningfulText = selectedText.split('-').slice(1).join('-').replace(/[()]/g, '')
                    .trim();
                $('#visiting_teacher_type_title').val(meaningfulText);
            });

            $('#projectCode').on('change', function() {
                const selectedText = $(this).find('option:selected').text();
                const meaningfulText = selectedText.split('-').slice(1).join('-').replace(/[()]/g, '')
                    .trim();
                $('#project_title').val(meaningfulText);
            });

            $('#designation').on('change', function() {
                const selectedText = $(this).find('option:selected').text();
                const meaningfulText = selectedText.split('-').slice(1).join('-').replace(/[()]/g, '')
                    .trim();
                $('#designation_title').val(meaningfulText);
            });
            $(`[name="company_code"]`).change(function() {
                var selectedCompName = $(this).find('option:selected').data('company-name');
                $('#company_title').val(selectedCompName);
            });
        });
    </script>

@endsection
