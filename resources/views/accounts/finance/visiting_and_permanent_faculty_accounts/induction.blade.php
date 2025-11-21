@extends('layout.main')
@section('title', 'Visiting & Permanent Faculty Induction')

@section('main')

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
                                    <select name="emp_id" id="emp_id" onchange="setValues(this)"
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

                        {{-- <div class="col-md-6">
                                <div id="emp_details" class="emp_details" style="display: grid;">
                                    <div id="employeeCard" class="card1">
                                        <h2 class="badge badge-success">Employee Details</h2>
                                    </div>
                                </div>
                             
                            </div> --}}

                    </div>
                    <div class="container">
                        <div class="row align-items-center m-1  mb-3 justify-content-center border pt-0 py-2 rounded row-with-shadow"
                            style="border: 3px solid;border-inline: 9px solid #343A40 !important;">

                            <div class="col-md-2" style="padding-left: 10px;padding-right: 0;">
                                <h6 class="mb-0 font-weight-bold">Company</h6>
                            </div>

                            <div class="col-md-3">
                                <select class="form-select custom-select select2 form-select2 company submitted"
                                    id="comp_code" name="company_code">
                                    <option value="">--------- Select ---------</option>
                                    @foreach ($companies as $company)
                                        <option value="{{ $company->company_code }}"
                                            data-company-name="{{ $company->company_name }}">
                                            {{ $company->company_code }} -({{ $company->company_name }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-7" style="">
                                <input type="text" style="font-weight: bold;text-align: center"
                                    placeholder="Company Title" id="company_title" class="form-control" disabled>
                            </div>
                            <div class="col-md-2" style="padding-left: 10px;padding-right: 0;">
                                <h6 class="mb-0 font-weight-bold">Visiting Teacher Type</h6>
                            </div>

                            <div class="col-md-3">
                                <select class="form-select custom-select select2 form-select2 company submitted"
                                    id="visitingTeacherType" name="visiting_teacher_type_code">
                                    <option value="">--------- Select ---------</option>

                                </select>
                            </div>

                            <div class="col-md-7">
                                <input type="text" style="font-weight: bold;text-align: center"
                                    placeholder="Visiting Teacher Type Title" id="visiting_teacher_type_title"
                                    class="form-control" disabled>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-10">
                            <div class="container-fluid p-0 mb-2 align-items-center border pt-0 py-2 rounded"
                                style="border-bottom: 10px solid #343A40 !important;">
                                <div class="col-md-12">
                                    <h6 class="mb-2 border-bottom justify-content-center py-3 px-2 mt-0 text-white rounded-top"
                                        style="background-color: #343A40;text-align: center;font-size: 18px;font-weight: 500;">
                                        Employee Details</h6>
                                </div>

                                <div class="col-md-6 text-align-center container-sm">
                                    <label>Employee Name</label>
                                    <div class="input-group mb-3">
                                        <input type="text"
                                            style="font-size: 15px; font-weight: 700; color: #008000; background: #d5d5d5;"
                                            class="form-control constant font-medium" id="emp_name" name="employee_name"
                                            placeholder="Employee Name">
                                    </div>
                                </div>
                                <div class="row align-items-center m-1">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Email</label>
                                            <div class="input-group mb-3">
                                                <input type="text" class="form-control constant font-medium"
                                                    id="email" name="email_address" placeholder="Email">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label>Date of Induction</label>
                                            <div class="input-group mb-3">
                                                <input type="date" class="form-control constant font-medium"
                                                    id="dateOfInduction" name="date_of_induction"
                                                    placeholder="Date of Induction">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label>CNIC No.</label>
                                            <div class="input-group mb-3">
                                                <input type="text" class="form-control constant font-medium"
                                                    id="cnic" name="cnic_no" placeholder="CNIC No.">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label>Contact No.</label>
                                            <div class="input-group mb-3">
                                                <input type="number" class="form-control constant font-medium"
                                                    id="contact" name="contact_no" placeholder="Contact No.">
                                            </div>
                                        </div>
                                    </div>



                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Qualification</label>
                                            <div class="input-group mb-3">
                                                <input type="text" class="form-control constant font-medium"
                                                    id="qualif" name="qualification" placeholder="Qualification">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Permanent Address</label>
                                            <div class="input-group mb-3">
                                                <input type="text" class="form-control constant font-medium"
                                                    id="permanentAddress" name="permanent_address"
                                                    placeholder="Permanent Address">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Current Address</label>
                                            <div class="input-group mb-3">
                                                <input type="text" class="form-control constant font-medium"
                                                    id="currentAddress" name="current_address"
                                                    placeholder="Current Address">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-12 mb-2">
                                        <h6 class="mb-2 py-2 px-1 mt-0 text-white rounded-top"
                                            style="background-color: #343A40;text-align: center;font-size: 16px;font-weight: 500;">
                                            Bank Details</h6>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Title Of Bank Account</label>
                                            <div class="input-group mb-3">
                                                <input type="text" class="form-control constant font-medium"
                                                    id="titleOfBankAcc" name="title_of_bank_account"
                                                    placeholder="Title Of Bank Account">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Title Of Bank</label>
                                            <div class="input-group mb-3">
                                                <input type="text" class="form-control constant font-medium"
                                                    id="titleOfBank" name="title_of_bank" placeholder="Title Of Bank">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Bank Account Type</label>
                                            <div class="input-group mb-3">
                                                <input type="text" class="form-control constant font-medium"
                                                    id="accountType" name="account_type" placeholder="Bank Account Type">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>IBAN No.</label>
                                            <div class="input-group mb-3">
                                                <input type="text" class="form-control constant font-medium"
                                                    id="iban" name="iban_no" placeholder="IBAN No.">
                                            </div>
                                        </div>
                                    </div>
                                    {{-- <div class="col-md-1-5"></div> --}}

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Bank Account No.</label>
                                            <div class="input-group mb-3">
                                                <input type="text" class="form-control constant font-medium"
                                                    id="accountNo" name="bank_account_no" placeholder="Bank Account No.">
                                            </div>
                                        </div>
                                    </div>
                                    {{-- <div class="col-md-1-5"></div> --}}
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Branch Code.</label>
                                            <div class="input-group mb-3">
                                                <input type="number" class="form-control constant font-medium"
                                                    id="bankCode" name="bank_code" placeholder="Branch Code.">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2 p-0 mb-2 align-items-center border pt-0 py-2 rounded"
                            style="border-bottom: 10px solid #343A40 !important; max-height: 596px; overflow: hidden;">
                            <div>
                                <div class="col-md-12">
                                    <h6 class="text-center title border-bottom justify-content-center py-3 px-2 mt-0 text-white rounded-top"
                                        style="background-color: #343A40; text-align: center; font-size: 16px; font-weight: 600;">
                                        Documents Attachment
                                    </h6>
                                </div>

                                <div class="card" style="margin-bottom: 0; max-height: 100%; overflow: auto;">
                                    <div class="card-body" style="padding: 0px;">
                                        <div class="overflow-auto" style="max-height: calc(596px - 79px);">
                                            <!-- CV -->
                                            <div class="card auto-adjust" style="margin-bottom: 0;">
                                                <div class="col-md-12">
                                                    <h5 class="text-center title text-white rounded-top py-1 px-1 mt-0"
                                                        style="margin: 0px; background-color: #343A40; text-align: center; font-size: 15px; font-weight: 600;">
                                                        CV
                                                    </h5>
                                                </div>
                                                <div class="card-body" style="padding-bottom: 7px;">
                                                    <ul id="InvoiceFileList" class="list-unstyled"></ul>
                                                    <div class="row" style="display: inline-block;">
                                                        <span id="addInvoiceFileBtn" type="button"
                                                            class="badge badge-primary submitted"
                                                            style="padding: 3px 8px;">
                                                            <i class="fa fa-plus-circle"
                                                                style="margin-right: 3px;"></i>Add File
                                                        </span>
                                                        <span id="removeInvoiceFilesBtn" type="button"
                                                            class="badge badge-danger submitted"
                                                            style="padding: 3px 8px;">Remove</span>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Last Degree -->
                                            <div class="card auto-adjust" style="margin-bottom: 0;">
                                                <div class="col-md-12">
                                                    <h5 class="text-center title text-white rounded-top py-1 px-1 mt-0"
                                                        style="margin: 0px; background-color: #343A40; text-align: center; font-size: 15px; font-weight: 600;">
                                                        Last Degree
                                                    </h5>
                                                </div>
                                                <div class="card-body" style="padding-bottom: 7px;">
                                                    <ul id="dcFileList" class="list-unstyled"></ul>
                                                    <div class="row" style="display: inline-block;">
                                                        <span id="addDc" type="button"
                                                            class="badge badge-primary submitted"
                                                            style="padding: 3px 8px;">
                                                            <i class="fa fa-plus-circle"
                                                                style="margin-right: 3px;"></i>Add File
                                                        </span>
                                                        <span id="removeDcFilesBtn" type="button"
                                                            class="badge badge-danger submitted"
                                                            style="padding: 3px 8px;">Remove</span>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- CNIC -->
                                            <div class="card auto-adjust" style="margin-bottom: 0;">
                                                <div class="col-md-12">
                                                    <h5 class="text-center title text-white rounded-top py-1 px-1 mt-0"
                                                        style="margin: 0px; background-color: #343A40; text-align: center; font-size: 15px; font-weight: 600;">
                                                        CNIC
                                                    </h5>
                                                </div>
                                                <div class="card-body" style="padding-bottom: 7px;">
                                                    <ul id="cnicList" class="list-unstyled"></ul>
                                                    <div class="row" style="display: inline-block;">
                                                        <span id="addcnicFileBtn" type="button"
                                                            class="badge badge-primary submitted"
                                                            style="padding: 3px 8px;">
                                                            <i class="fa fa-plus-circle"
                                                                style="margin-right: 3px;"></i>Add File
                                                        </span>
                                                        <span id="removecnicFilesBtn" type="button"
                                                            class="badge badge-danger submitted"
                                                            style="padding: 3px 8px;">Remove</span>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Other Doc -->
                                            <div class="card auto-adjust" style="margin-bottom: 0;">
                                                <div class="col-md-12">
                                                    <h5 class="text-center title text-white rounded-top py-1 px-1 mt-0"
                                                        style="margin: 0px; background-color: #343A40; text-align: center; font-size: 15px; font-weight: 600;">
                                                        Other Doc
                                                    </h5>
                                                </div>
                                                <div class="card-body" style="padding-bottom: 7px;">
                                                    <ul id="othrDocList" class="list-unstyled"></ul>
                                                    <div class="row" style="display: inline-block;">
                                                        <span id="addothrdoc" type="button"
                                                            class="badge badge-primary submitted"
                                                            style="padding: 3px 8px;">
                                                            <i class="fa fa-plus-circle"
                                                                style="margin-right: 3px;"></i>Add File
                                                        </span>
                                                        <span id="removeothrFilesBtn" type="button"
                                                            class="badge badge-danger submitted"
                                                            style="padding: 3px 8px;">Remove</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="container-fluid p-0 mb-2 align-items-center border pt-0 py-2 rounded"
                        style="border-bottom: 10px solid #343A40 !important;">
                        <div class="col-md-12">
                            <h6 class="mb-2 border-bottom justify-content-center py-3 px-2 mt-0 text-white rounded-top"
                                style="background-color: #343A40; text-align: center; font-size: 19px; font-weight: 500;">
                                Courses Details
                            </h6>
                        </div>
                        <div class="col-md-12">

                            <div class="table-responsive table-height scrollit m-t-30">
                                <div align="right" class="mb-2">
                                    {{-- <button id="add_new_row" type="button" class="btn btn-primary submitted">
                                        <i class="fa fa-plus"></i> Add Row
                                    </button> --}}

                                    <button type="button" id="deleteSelected" class="btn btn-dribbble submitted"><svg
                                            xmlns="http://www.w3.org/2000/svg" style="margin-right: 3px;" width="16"
                                            height="16" fill="currentColor" class="bi bi-trash" viewBox="0 0 16 16">
                                            <path
                                                d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5Zm2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5Zm3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0V6Z" />
                                            <path
                                                d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1v1ZM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4H4.118ZM2.5 3h11V2h-11v1Z" />
                                        </svg>Delete
                                    </button>
                                </div>
                                <table id="example99"
                                    class="display nowrap table table-hover table-striped table-bordered"
                                    style="width:100%;">
                                    <thead>
                                        <tr>
                                            <th style="text-align:center;"> <input type="checkbox" id="SelectAllRow">
                                            </th>
                                            <th align="center">Institute</th>
                                            <th align="center">Department</th>
                                            <th align="center">Degree Program</th>
                                            <th align="center">Course Offer No.</th>
                                            <th align="center">Course</th>
                                            <th align="center">Per Hour Rate</th>
                                            <th align="center">Conveyance Per Visit</th>
                                            <th align="center">Semester Type</th>
                                            <th align="center">Financial Year</th>
                                            <th align="center">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td colspan="13"
                                                style="text-align: center; color: red; font-weight: bold; padding: 8px;font-size: 15px;">
                                                No Data Found in Table
                                            </td>
                                        </tr>
                                    </tbody>
                                    <tfoot style="line-height: 5px; background: #343a40; color: #fff;">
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
                                            <th></th>
                                            <th></th>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>

                        <div class="d-none">
                            <input type="text" name="total_of_total_purchase_amount" id="totalInput11">
                        </div>
                    </div>


                    {{-- < div class="row mb-2 align-items-center border pt-0 py-2 rounded"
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
                        </> --}}


                    {{-- <div class="row mb-2 align-items-center border pt-0 py-2 rounded"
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
                                            <input type="checkbox" class="form-control deduction font-medium"
                                                id="eobi" name="eobi" placeholder="EOBI">
                                        </div>
                                    </div>
                                </div>

                                <div class="col">
                                    <div class="form-group d-inline-block">
                                        <label>Seesi</label>
                                        <div class="input-group mb-3">
                                            <input type="checkbox" class="form-control deduction font-medium"
                                                id="seesi" name="seesi" placeholder="Seesi">
                                        </div>
                                    </div>
                                </div>

                                <div class="col">
                                    <div class="form-group d-inline-block">
                                        <label>PF</label>
                                        <div class="input-group mb-3">
                                            <input type="checkbox" class="form-control font-medium" id="pf_status"
                                                name="pf_status" value="1" placeholder="PF">
                                            <input type="text" class="form-control deduction font-medium"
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
                        </div> --}}

                    {{-- <div class="row align-items-center m-1">

                            <div class="col">
                                <div class="form-group">
                                    <label>Net Pay</label>
                                    <div class="input-group mb-3">
                                        <span id="net_pay" class="badge badge-success">Total</span>
                                    </div>
                                </div>
                            </div>

                        </div> --}}

                    <button type="submit" class="btn btn-clr" id="save_emp">Save</button>

                </div>

            </div>
        </div>
    </div>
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
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var today = new Date().toISOString().split('T')[0];
            document.getElementById('dateOfInduction').value = today;
            $('#dateOfInduction').prop('readonly', true);
        });

        document.getElementById('emp_name').addEventListener('input', function() {
            let value = this.value;

            // Capitalize first letter of each word
            value = value.split(' ').map(word => {
                if (word) {
                    return word.charAt(0).toUpperCase() + word.slice(1).toLowerCase();
                }
                return word;
            }).join(' ');

            this.value = value;
        });


        function checkFileName(fileInput, prefix) {
            var fileName = fileInput.val().split('\\').pop();
            return fileName.toLowerCase().startsWith(prefix.toLowerCase());
        }

        function removeFileItem(fileItem) {
            var removedFileName = fileItem.find('.fileName').text();
            fileItem.remove();
            $('#deletedFiles').append(`<input type="hidden" name="deletedFiles[]" value="${removedFileName}">`);
        }

        function showAlert(message) {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: message
            });
        }

        function setupAddFileButton(addBtnId, fileListId, fileClass, prefix, documentName) {
            $('#' + addBtnId).on('click', function() {
                var fileInput = $(
                    '<input type="file" name="files[]" accept=".pdf" class="form-control-file submitted mb-2 fileInput ' +
                    fileClass + '">');
                var fileListItem = $(
                    '<li style="padding-bottom: 8px;display: inline-flex;" class="fileItem"></li>'
                );
                var checkbox = $('<input type="checkbox" class="fileCheckbox">');

                fileListItem.append(fileInput);
                fileListItem.append(checkbox);

                $('#' + fileListId).append(fileListItem);
            });

            $('#' + fileListId).on('change', '.fileInput', function() {
                var fileInput = $(this);
                var fileName = fileInput.val().split('\\').pop();
                var isValid = false;

                if (fileInput.hasClass(fileClass)) {
                    isValid = checkFileName(fileInput, prefix);
                }

                if (isValid) {
                    $(this).parent().append('<span class="fileName" style="font-weight: 500;">' +
                        fileName + '</span>');
                    $(this).hide();
                    $(this).siblings('.resources/views/accounts/finance/petty_cash/Approvalofpcv.blade.php').show();
                } else {
                    $(this).parent().find('.fileName').remove(); // Remove previous error message
                    showAlert('Please select a file starting with "' + documentName + '".');
                    $(this).val('');
                }
            });
        }

        function setupRemoveFileButton(removeBtnId, fileListId) {
            $('#' + removeBtnId).on('click', function() {
                $('#' + fileListId).find('.fileItem').each(function() {
                    var checkbox = $(this).find('.fileCheckbox');
                    if (checkbox.prop('checked')) {
                        removeFileItem($(this));
                    }
                });
            });
        }
        // Setup Add File Button for Other Documents
        function setupAddOtherDocumentsButton(addBtnId, fileListId, fileClass) {
            $('#' + addBtnId).on('click', function() {
                var fileInput = $(`
            <input type="file" name="files[]" accept=".pdf" class="form-control-file submitted mb-2 fileInput ${fileClass}">
        `);
                var fileListItem = $(
                    '<li style="padding-bottom: 8px; display: inline-flex;" class="fileItem"></li>');
                var checkbox = $('<input type="checkbox" class="fileCheckbox">');

                fileListItem.append(fileInput);
                fileListItem.append(checkbox);
                $('#' + fileListId).append(fileListItem);
            });

            $('#' + fileListId).on('change', '.fileInput', function() {
                var fileInput = $(this);
                var fileName = fileInput.val().split('\\').pop();

                $(this).parent().append('<span class="fileName" style="font-weight: 500;">' + fileName + '</span>');
                $(this).hide();
            });
        }

        // Call the setup for Other Documents
        setupAddOtherDocumentsButton('addothrdoc', 'othrDocList', 'OtherDocFile');

        // Setup Remove File Buttons

        setupRemoveFileButton('removeDcFilesBtn', 'dcFileList');
        setupRemoveFileButton('removeInvoiceFilesBtn', 'InvoiceFileList');
        setupRemoveFileButton('removeothrFilesBtn', 'othrDocList');
        setupRemoveFileButton('removecnicFilesBtn', 'cnicList');

        // Setup Add File Buttons with SweetAlert2 alerts for each document section
        setupAddFileButton('addDc', 'dcFileList', 'DcFile',
            'last_degree', 'last_degree');
        setupAddFileButton('addInvoiceFileBtn', 'InvoiceFileList', 'InvoiceFile',
            'cv', 'cv');
        setupAddFileButton('addcnicFileBtn', 'cnicList', 'CnicFile',
            'cnic', 'cnic');



        var companies = @json($companies);
        var visiting_type = @json($visiting_type);
        var latestBudgetYear = @json($latestBudgetYear);
        var users = @json($users);
        var gl_users = @json($gl_users);
        var emp_offering = @json($emp_offering);

        function disableSelectOptions(selector) {
            $(selector).empty().append(`<option value="" selected>No data found</option>`);
        }

        function setValues(selected) {
            var selectedValue = selected.value;
            const selectedEmp = $(`[name="emp_id"]`).val();

            if (selectedEmp) {
                var filteredEmpDetail = users.find(user => user.emp_id === selectedEmp);
                var filteredEmpBankDtl = gl_users.find(gl_user => gl_user.emp_id === selectedEmp);

                if (filteredEmpDetail) {
                    setEmpFields(filteredEmpDetail);
                } else {
                    resetEmpFields();
                }

                if (filteredEmpBankDtl) {
                    setEmpBankFields(filteredEmpBankDtl);
                } else {
                    resetEmpBankFields();
                }
            } else {
                resetEmpFields();
                resetEmpBankFields();
            }
        }

        function resetEmpFields() {

            $('#company_title').val('');
            $('#visiting_teacher_type_title').val('');

            $(`[name="employee_name"]`).val('');
            $(`[name="contact_no"]`).val('');
            $(`[name="email_address"]`).val('');
            $(`[name="cnic_no"]`).val('');
            $(`[name="qualification"]`).val('');
            $(`[name="permanent_address"]`).val('');
            $(`[name="current_address"]`).val('');
        }

        function resetEmpBankFields() {
            $(`[name="title_of_bank_account"]`).val('');
            $(`[name="title_of_bank"]`).val('');
            $(`[name="account_type"]`).val('');
            $(`[name="iban_no"]`).val('');
            $(`[name="bank_account_no"]`).val('');
            $(`[name="bank_code"]`).val('');
            $('#company_title').val('');
            $('#visiting_teacher_type_title').val('');
        }



        function setEmpFields(filteredEmpDetail) {
            try {
                $('#company_title').val('');
                $('#visiting_teacher_type_title').val('');
                // Set basic employee details
                $(`[name="employee_name"]`).val(filteredEmpDetail.emp_name || '');
                $(`[name="contact_no"]`).val(filteredEmpDetail.cell_no || '');
                $(`[name="cnic_no"]`).val(filteredEmpDetail.nic || '');
                $(`[name="email_address"]`).val(
                    filteredEmpDetail.official_email || filteredEmpDetail.personal_email || ''
                );
                $(`[name="qualification"]`).val(filteredEmpDetail.qualification || '');
                $(`[name="permanent_address"]`).val(filteredEmpDetail.permanent_address || '');
                $(`[name="current_address"]`).val(filteredEmpDetail.current_address || '');

                // Handle visiting teacher type dropdown
                const selectedVisitingCode = filteredEmpDetail.visiting_teacher_type_code;
                const filteredVisiting = visiting_type.filter(visitingType =>
                    visitingType.visiting_teacher_type_code === selectedVisitingCode
                );

                const selectVisitingElement = $(`[name="visiting_teacher_type_code"]`);
                selectVisitingElement.empty();

                if (filteredVisiting.length === 1) {
                    const vendor = filteredVisiting[0];
                    selectVisitingElement.append(
                        `<option value="${vendor.visiting_teacher_type_code}" selected data-vendor-name="${vendor.visiting_teacher_type}">${vendor.visiting_teacher_type} - (${vendor.visiting_teacher_type_code})</option>`
                    );
                } else {
                    selectVisitingElement.append(`<option value="">--------- Select ---------</option>`);
                    visiting_type.forEach(vendor => {
                        selectVisitingElement.append(
                            `<option value="${vendor.visiting_teacher_type_code}" data-vendor-name="${vendor.visiting_teacher_type}">${vendor.visiting_teacher_type} - (${vendor.visiting_teacher_type_code})</option>`
                        );
                    });
                }

                // Set company dropdown
                if (filteredVisiting.length === 0) {
                    console.error("No visiting type found for the given code:", selectedVisitingCode);
                    throw new Error("Invalid visiting teacher type code.");
                }

                const selectedVCompanyCode = filteredVisiting[0].company_code;
                const filteredComp = companies.filter(comp => comp.company_code === selectedVCompanyCode);

                const selectCompanyElement = $(`[name="company_code"]`);
                selectCompanyElement.empty();

                if (filteredComp.length === 1) {
                    const company = filteredComp[0];
                    selectCompanyElement.append(
                        `<option value="${company.company_code}" selected data-company-name="${company.company_name}">${company.company_name} - (${company.company_code})</option>`
                    );
                } else {
                    selectCompanyElement.append(`<option value="">--------- Select ---------</option>`);
                    companies.forEach(company => {
                        selectCompanyElement.append(
                            `<option value="${company.company_code}" data-company-name="${company.company_name}">${company.company_name} - (${company.company_code})</option>`
                        );
                    });
                }

                // Set additional titles
                const selectedCompName = filteredComp.length === 1 ? filteredComp[0].company_name : '';
                const selectedVendorName = filteredVisiting.length === 1 ? filteredVisiting[0].visiting_teacher_type : '';

                $('#company_title').val(selectedCompName);
                $('#visiting_teacher_type_title').val(selectedVendorName);

            } catch (error) {
                console.error("Error setting employee fields:", error.message);
                // console.error("An error occurred while setting employee details. Please check the console for more information.");
            }
        }

        function setEmpBankFields(filteredEmpBankDtl) {
            console.log(filteredEmpBankDtl);

            // $(`[name="title_of_bank_account"]`).val(filteredEmpBankDtl.title_of_bank_account);
            $(`[name="title_of_bank"]`).val(filteredEmpBankDtl.bank_name);
            $(`[name="account_type"]`).val(filteredEmpBankDtl.account_type);
            // $(`[name="iban_no"]`).val(filteredEmpBankDtl.iban_no);
            $(`[name="bank_account_no"]`).val(filteredEmpBankDtl.account_no);
            // $(`[name="bank_code"]`).val(filteredEmpBankDtl.bank_code); 
        }



        function setEmpOffering(selectedEmpId) {
            console.log(selectedEmpId);
            $('.loader').show();

            setTimeout(() => {
                const filteredOffering = emp_offering.filter(offer =>
                    offer.items && offer.items.some(item => item.emp_id == selectedEmpId)
                );

                console.log(filteredOffering);
                $('#example99 tbody').empty();

                if (filteredOffering.length === 0) {
                    $('#example99 tbody').append(`
                <tr>
                    <td colspan="13" style="text-align: center; color: red; font-weight: bold; padding: 8px; font-size: 15px;">
                        No Data Found in Table
                    </td>
                </tr>
            `);
                    $('.loader').hide();
                    return;
                }

                filteredOffering.forEach(offer => {
                    offer.items.forEach(item => {
                        if (item && item.emp_id == selectedEmpId) {
                            addNewRow(offer, item);
                        }
                    });
                });

                $('.loader').hide();
            }, 100);
        }

        var rowIndex = 0;

        function addNewRow(offer, item) {
            rowIndex++;

            var newRow = `<tr>
        <td style="text-align:center; padding: 18px; border-radius: 8px !important;">
            <input type="checkbox" class="deleteRowbyCheckbox">
        </td>
        <td align="center" style="border-radius: 8px !important;">
            <input type="text" class="expened-text submitted" value="${offer.institute_name}" name="data[${rowIndex}][institute_name]" placeholder="Institute">
            <div class="d-none">
                <input type="text" class="submitted" value="${offer.faculty_code}" name="data[${rowIndex}][faculty_code]" placeholder="Faculty Code">
                <input type="text" class="submitted" value="${offer.project_code}" name="data[${rowIndex}][project_code]" placeholder="Project Code">
                <input type="text" class="submitted" value="${offer.institute_code}" name="data[${rowIndex}][institute_code]" placeholder="Institute Code">
            </div>
        </td>
        <td align="center" style="border-radius: 8px !important;">
            <input type="text" class="expened-text submitted" value="${offer.department_name}" name="data[${rowIndex}][department_name]" placeholder="Department">
            <div class="d-none"><input type="text" class="submitted" value="${offer.department_code}" name="data[${rowIndex}][department_code]" placeholder="Department Code"></div>
        </td>
        <td align="center" style="border-radius: 8px !important;">
            <input type="text" class="expened-text submitted" value="${offer.program_short_name}" name="data[${rowIndex}][degree_program]" placeholder="Degree Program">
            <div class="d-none"><input type="text" class="submitted" value="${offer.program_id}" name="data[${rowIndex}][degree_program_id]" placeholder="Program ID"></div>
        </td>
        <td align="center" style="border-radius: 8px !important;">
            <input type="number" class="expened-text submitted" value="${item.offer_no}" name="data[${rowIndex}][course_offer_no]" placeholder="Course Offer No.">
        </td>
        <td align="center" style="border-radius: 8px !important;">
            <input type="text" class="expened-text submitted" value="${item.course_title}" name="data[${rowIndex}][course_title]" placeholder="Course">
            <div class="d-none"><input type="text" class="submitted" value="${item.course_id}" name="data[${rowIndex}][course_id]" placeholder="Course ID"></div>
        </td>
        <td align="center" style="border-radius: 8px !important;">
            <input type="number" class="expened-text submitted" name="data[${rowIndex}][per_hour_rate]" placeholder="Per Hour Rate">
        </td>
        <td align="center" style="border-radius: 8px !important;">
            <input type="number" class="expened-text submitted" name="data[${rowIndex}][conveyance_per_visit]" placeholder="Conveyance Per Visit">
        </td>
        <td align="center" style="border-radius: 8px !important;">
            <input type="text" class="expened-text submitted" value="${offer.offer_type}" name="data[${rowIndex}][semester_type]" placeholder="Semester Type">
        </td>
        <td align="center" style="border-radius: 8px !important;">
            <input type="text" class="expened-text submitted" value="${latestBudgetYear.financial_year}" name="data[${rowIndex}][financial_year]" placeholder="Financial Year">
        </td>
        <td align="center" style="border-radius: 8px !important;">
            <select class="custom-select" style="min-width:100px !important;" name="data[${rowIndex}][status]">
                <option value="Active" selected>Active</option>
                <option value="Inactive">Inactive</option>
            </select>
        </td>
    </tr>`;

            $('#example99 tbody').append(newRow);
            adjustWidths();
        }

        $('select[name="emp_id"]').change(function() {
            var selectedEmpId = $(this).val();
            if (selectedEmpId) {
                setEmpOffering(selectedEmpId);
            }
        });


        function adjustWidths() {
            $(".expened-text").each(function() {
                adjustWidth($(this));
            });

            $(".expened-text").on("input", function() {
                adjustWidth($(this));
            });

            function adjustWidth(element) {
                const text = element.val() || element.attr("placeholder");
                const minWidth = 200;
                const maxWidth = 600;

                const testElement = $("<span>").text(text).css({
                    position: "absolute",
                    visibility: "hidden",
                    whiteSpace: "nowrap",
                    fontSize: element.css("font-size"),
                    fontFamily: element.css("font-family"),
                    fontWeight: element.css("font-weight"),
                });

                $("body").append(testElement);
                const width = Math.min(Math.max(testElement.width() + 25, minWidth),
                    maxWidth);
                testElement.remove();
                element.css("width", width);
            }
        }

        $(document).ready(function() {
            adjustWidths();

            $(`[name="visiting_teacher_type_code"]`).change(function() {
                var selectedVendorName = $(this).find('option:selected').data('vendor-name');
                $('#visiting_teacher_type_title').val(selectedVendorName);
            });

            $(`[name="company_code"]`).change(function() {
                var selectedCompName = $(this).find('option:selected').data('company-name');
                $('#company_title').val(selectedCompName);
            });

        });

        $('#SelectAllRow').change(function() {
            $('.deleteRowbyCheckbox').prop('checked', $(this).prop('checked'));
            // TotalPrice();
        });

        $('#deleteSelected').on('click', function() {
            const selectedRows = $('.deleteRowbyCheckbox:checked');

            selectedRows.closest('tr').remove();

            $('#SelectAllRow').prop('checked', false);

            TotalPrice(advanceRowsAppended);

        });
    </script>

@endsection
