@extends('layout.main')
@section('title', 'REQUEST FOR VISITING & PERMANENT FACULTY PAYMENT ')

@section('main')

    <style>
        table thead tr th {
            background: #343a40;
            color: #fff;
            border: 3px solid #fff !important;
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
            /* min-width: 200px; */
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

        #example99 .expened-text {
    display: block;
    width: 100%;
    padding: 0.375rem 0.75rem;
    line-height: 1.5;
    font-size: 16px;
    font-weight: 600;
    color: #000000;
    background-color: #fff;
    background-clip: padding-box;
    border: 1px solid #ced4da;
    border-radius: 0.25rem;
    transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
}

#example99 .expened-text:focus {
    border-color: #80bdff;
    outline: 0;
    box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
}

#example99 .form-control {
    font-size: 16px !important;
    font-weight: 600 !important;
    color: #000000 !important;
}


        /* .Btn {
                                                                        background: #333F4F;
                                                                    } */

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

        .col-md-1 {
            padding-bottom: 6px;
            border-bottom: 1px solid #edf1f5;
        }

        .col-sm-1 {
            padding-bottom: 6px;
            border-bottom: 1px solid #edf1f5;
        }

        .col-md-3 {
            padding-bottom: 4px;
        }

        .col-sm-3 {
            padding-bottom: 4px;
        }

        .col-md-8 {
            margin-left: -9px;
            padding-left: 0px;
            padding-bottom: 4.3px;
        }

        .col-md-5 {
            margin-left: -9px;
            padding-left: 0px;
            padding-bottom: 4.3px;
        }

        .row-with-shadow {
            box-shadow: 6px 12px 6px rgba(0, 0, 0, 0.1);
        }

        .form-input {
            width: 85%;
        }

        .form-control:disabled,
        .form-control[readonly] {
            opacity: 1 !important;
            padding-bottom: 6px !important;
            text-align: left;

        }

        /* Apply this style to change the color when Select2 is disabled */
        .select2-container.select2-disabled .select2-selection--single {
            background-color: #e9ecef !important;
            /* Set a light gray or any color you prefer */
            color: #6c757d !important;
            /* Text color */
            border-color: #ced4da !important;
            cursor: not-allowed !important;
            opacity: 1 !important;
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

        .select2 {
            text-align: center;
            width: 100% !important;
            min-width: 200px;
            max-width: 100% !important;
        }

        /* Button style */
        .btn-load-data {
            position: relative;
            padding: 6px 18px;
            font-size: 15px;
            font-weight: 600;
            color: #fff;
            background-color: #007bff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .btn-load-data:hover {
            background-color: #0056b3;
        }

        .btn-load-data:focus {
            outline: none;
            box-shadow: 0 0 5px rgba(0, 123, 255, 0.6);
        }

        /* Disabled button style */
        .btn-load-data:disabled {
            background-color: #d6d6d6;
            cursor: not-allowed;
        }

        /* Spinner style */
        .custom-spinner {
            display: none;
            border: 3px solid #f3f3f3;
            border-top: 3px solid #ffffff;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            animation: spin 1s linear infinite;
            margin-right: 10px;
        }

        /* Spin animation */
        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        /* Button text transition */
        .button-text {
            transition: opacity 0.3s ease;
        }

        /* On loading, hide text and show spinner */
        .btn-load-data.loading .button-text {
            opacity: 1;
            /* Keep text visible while loading */
        }

        .btn-load-data.loading .custom-spinner {
            display: inline-block;
            /* Show spinner */
        }

        /* Loading button styles */
        .btn-load-data.loading {
            background-color: #28a745;
            /* Green */
            box-shadow: 0 0 8px rgba(40, 167, 69, 0.6);
            /* Green glow */
            transform: scale(1.05);
            /* Slight scaling */
        }

        /* Button text after loading */
        .btn-load-data.loading .button-text::after {
            color: #fff;
        }



        #add_active_filer {
            padding-left: 2px;
            padding-right: 2px;
            background-color: #ff9800;
            color: white;
            border-color: #e68900;
            transition: all 0.3s ease-in-out;
        }

        #add_active_filer:hover,
        #add_active_filer:focus {
            background-color: #e68900;
            color: white;
            border-color: #ff9800;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            /* transform: scale(1.05); */
        }

        /* View Active Filer Button Custom Styling */
        #view_active_filer {
            padding-left: 2px;
            padding-right: 2px;
            background-color: #28a745;
            /* Green color */
            color: white;
            border-color: #218838;
            transition: all 0.3s ease-in-out;
        }

        #view_active_filer:hover,
        #view_active_filer:focus {
            background-color: #218838;
            color: white;
            border-color: #28a745;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            /* transform: scale(1.05); */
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
                    <div class="nav nav-tabs mt-5" id="nav-tab" role="tablist"
                        style="gap: 3px; display: grid !important;
                        grid-template-columns: 1fr 1fr 1fr 1fr 1fr 1fr 1fr !important;
                        border-block-start: 2px solid #343a40; padding-top: 10px; padding-bottom: 2%;">

                        <button type="button" id="create_form" class="btn btn-dark"><i class="fas fa-sync-alt"></i> Create
                            New</button>

                        <button type="submit" class="btn btn-success" id="save" name="submit_type" value="save">
                            <i class="fas fa-save"></i> Save
                        </button>

                        <button type="button" id="print" onclick="print_pdf()" class="btn btn-cyan" disabled>
                            <i class="fas fa-print"></i> Print
                        </button>

                        <button type="button" class="btn btn-info" id="view">
                            <i class="fas fa-list"></i> Listing
                        </button>

                        <a target="_blank" style="padding-left: 2px;padding-right: 2px;" class="btn btn-primary"
                            type="button" id="save" href="https://iris.fbr.gov.pk/#verifications">
                            <i class="fas fa-globe"></i> FBR Online Verification
                        </a>

                        <a target="_blank" class="btn" type="button" id="add_active_filer" href="/upload/fbr/status">
                            <i class="fas fa-user-plus"></i> Add Active Filer
                        </a>

                        <a target="_blank" class="btn" type="button" id="view_active_filer"
                            href="/fbr/srb/activetaxpayerlist">
                            <i class="fas fa-eye"></i> View Active Filer
                        </a>

                    </div>

                    <div class="form">
                        <div class="container mt-5 mb-3 justify-content-center border pt-0 py-2 rounded row-with-shadow"
                            style="border-inline: 9px solid #343A40 !important;">
                            <div class="row justify-content-center align-items-center g-2">
                                <div class="col-md-4">
                                    <div class="form-group">

                                        <label class="mb-0 font-weight-bold">RFVFP ID.</label>

                                        <div class="input-group mb-0 form-input">
                                            <input type="text" class="form-control custom-placeholder"
                                                placeholder="RFVFP ID." id="rfvfp_no" name="rfvfp_no" readonly
                                                id="form-input" {{-- value="{{ $fa_no }}" --}}
                                                style="border: 2px solid #c1c1c1;height: 32px !important;">
                                        </div>

                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class= "form-group">
                                        <label class="mb-0 font-weight-bold">Financial Year</label>
                                        <div class="input-group mb-0 form-input">
                                            <input type="text" class="form-control custom-placeholder"
                                                placeholder="Financial Year" id="financial_year" name="financial_year"
                                                readonly id="form-input" value="{{ $latestBudgetYear->financial_year }}"
                                                style="border: 2px solid #c1c1c1;height: 32px !important;">
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="mb-0 font-weight-bold">Created On :</label>
                                        <div class="input-group mb-0 form-input">
                                            <input type="date" name="posting_date" id="datePicker" class="form-control"
                                                style="height: 32px !important;" readonly>
                                            <div class="input-group-append">
                                                <span class="input-group-text" id="calendar-icon"><i
                                                        class="fas fa-calendar"></i></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-10">
                                <div class="container-fluid p-0 mb-2 align-items-center border pt-2 pb-0 rounded"
                                    style="border-bottom: 10px solid #343A40 !important;border-top: 10px solid #343A40 !important;">
                                    {{-- <div class="col-md-12">
                                    <h6 class="mb-2 border-bottom justify-content-center py-3 px-2 mt-0 text-white rounded-top"
                                        style="background-color: #343A40;text-align: center;font-size: 18px;font-weight: 500;">
                                        Employee Details</h6>
                                </div> --}}

                                    {{-- <div class="row mb-2 pt-2 align-items-center border rounded row-with-shadow"
                                style="border-block: 9px solid #16365c !important;"> --}}
                                    <div class="row">
                                        <div class="col-md-1" style="padding: 11px 0px 0px 21px;margin-left: 9px;">
                                            <h6 class="mb-0 font-weight-bold">Company</h6>
                                        </div>

                                        <div class="col-md-3" style="padding: 0px 10px 0px 0px;">
                                            <select
                                                class="form-select custom-select select2 form-select2 company submitted"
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

                                        <div class="col-md-8" style="">
                                            <input type="text" placeholder="Company Title" id="company_title"
                                                class="form-control" disabled>
                                        </div>
                                    </div>
                                    <div class="row">

                                        <div class="col-sm-1" style="padding: 11px 0px 0px 21px;margin-left: 9px;">
                                            <h6 class="mb-0 font-weight-bold">Institute</h6>
                                        </div>

                                        <div class="col-sm-3" style="padding: 0px 10px 0px 0px;">
                                            <select class="form-select custom-select select2 form-select2 submitted"
                                                onchange="updateProjectValue(this)" id="instituteC"
                                                name="institute_code">
                                                <option value="">--------- Select ---------</option>
                                            </select>
                                        </div>
                                        <div class="d-none">
                                            <input type="text" name="project_code">
                                            <input type="text" name="faculty_code">
                                        </div>

                                        <div class="col-md-8" id="">
                                            <input type="text" placeholder="Institute Title" id="institute_title"
                                                class="form-control" disabled>
                                        </div>
                                    </div>

                                    <div class="row">

                                        <div class="col-sm-1" style="padding: 12px 0px 3px 5px;margin-left: 9px;">
                                            <h6 class="mb-0 font-weight-bold">Visiting Type</h6>
                                        </div>

                                        <div class="col-sm-3" style="padding: 0px 10px 0px 0px;">
                                            <select class="form-select custom-select select2 form-select2 submitted"
                                                id="visitingTeacherType" name="visiting_teacher_type_code">
                                                <option value="">--------- Select ---------</option>

                                            </select>
                                        </div>

                                        <div class="col-md-4" style="padding: 0px;margin-left: -9px;">
                                            <input type="text" placeholder="Visiting Teacher Type Title"
                                                id="visiting_teacher_type_title" class="form-control" disabled>
                                        </div>
                                        <div class="col-lg-1"
                                            style="border-bottom: 1px solid #edf1f5;padding: 7px 2px 3px 7px;">
                                            <h6 class="mb-0 font-weight-bold">Semester Type</h6>
                                        </div>

                                        <div class="col-md-3" style="padding: 1px;" id="" style="">

                                            <div class="input-group mb-0 form-input" style="width: 96.7%;">
                                                <select class="form-select custom-select select2 form-select2 submitted"
                                                    id="offerType" name="offer_type">
                                                    <option value="">------ Select ------</option>

                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    {{-- <div class="row">

                                        <div class="col-md-1" style="padding-top: 11px;margin-left: 8px;">
                                            <h6 class="mb-0 font-weight-bold">Pay From Date</h6>
                                        </div>
                                        <div class="col-md-3 mt-2" style="padding: 1px;" id="" style="">
                                            <div class="input-group mb-0 form-input" style="width: 96.7%;">
                                                <input type="date" name="pay_from_date" id="payFromDate"
                                                    class="form-control" style="height: 32px !important;">
                                                <div class="input-group-append">
                                                    <span class="input-group-text" id="calendar-icon"><i
                                                            class="fas fa-calendar"></i></span>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-1" style="padding-top: 11px;">
                                            <h6 class="mb-0 font-weight-bold">Pay To Date</h6>
                                        </div>
                                        <div class="col-md-3 mt-2" style="padding: 1px;" id="" style="">
                                            <div class="input-group mb-0 form-input" style="width: 96.7%;">
                                                <input type="date" name="pay_to_date" id="payToDate"
                                                    class="form-control" style="height: 32px !important;">
                                                <div class="input-group-append">
                                                    <span class="input-group-text" id="calendar-icon"><i
                                                            class="fas fa-calendar"></i></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div> --}}
                                    <div class="col-md-12 mt-3 py-2"
                                        style="padding-left: 75vh; font-size: 15px; border-top: 3px solid #343A40; padding-top: 8px; background-color: #e1e1e2;">
                                        <button id="loadData" type="button" class="btn-load-data">
                                            <span class="custom-spinner"></span>
                                            <span class="button-text">Load Data</span>
                                        </button>
                                    </div>

                                    {{-- </div> --}}
                                </div>
                            </div>
                            <div class="col-md-2 p-0 mb-2 align-items-center border pt-0 py-2 rounded"
                                style="border-bottom: 10px solid #343A40 !important;border-top: 10px solid #343A40 !important; max-height: 596px; overflow: hidden;">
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
                                                            Approved Rates
                                                        </h5>
                                                    </div>
                                                    <div class="card-body" style="padding-bottom: 7px;">
                                                        <ul id="InvoiceFileList" class="list-unstyled"></ul>
                                                        <div class="row" style="display: inline-block;">
                                                            <span id="addInvoiceFileBtn" disable type="button"
                                                                class="badge badge-primary submitted"
                                                                style="padding: 3px 8px;">
                                                                <i class="fa fa-plus-circle"
                                                                    style="margin-right: 3px;"></i>Add File
                                                            </span>
                                                            <span id="removeInvoiceFilesBtn" disable type="button"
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
                            style="border-bottom: 10px solid #343A40 !important;border-top: 10px solid #343A40 !important;zoom: 70%;">
                            {{-- <div class="col-md-12">
                            <h6 class="mb-2 border-bottom justify-content-center py-3 px-2 mt-0 text-white rounded-top"
                                style="background-color: #343A40; text-align: center; font-size: 19px; font-weight: 500;">
                                Courses Details
                            </h6>
                        </div> --}}
                            <div class="col-md-12">

                                <div class="table-responsive table-height scrollit m-t-30">
                                    <div align="right" class="mb-2">
                                        {{-- <button id="add_new_row" type="button" class="btn btn-primary submitted">
                                            <i class="fa fa-plus"></i> Add Row
                                        </button> --}}

                                        <button type="button" id="deleteSelected"
                                            class="btn btn-dribbble submitted"><svg xmlns="http://www.w3.org/2000/svg"
                                                style="margin-right: 3px;" width="16" height="16"
                                                fill="currentColor" class="bi bi-trash" viewBox="0 0 16 16">
                                                <path
                                                    d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5Zm2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5Zm3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0V6Z" />
                                                <path
                                                    d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1v1ZM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4H4.118ZM2.5 3h11V2h-11v1Z" />
                                            </svg>Delete Row
                                        </button>
                                    </div>
                                    <table id="example99"
                                        class="display nowrap table table-hover table-striped table-bordered"
                                        style="width:100%;">
                                        <thead>
                                            <tr>
                                                <th style="align-content: center;text-align: -webkit-center;"> <input
                                                        type="checkbox" id="SelectAllRow">
                                                </th>
                                                <th style="align-content: center;text-align: -webkit-center;">
                                                    S.No.</th>
                                                <th style="align-content: center;text-align: -webkit-center;">
                                                    Visiting<br>Teacher ID.</th>
                                                <th style="align-content: center;text-align: -webkit-center;">Name Of
                                                    Visiting /<br> Permanent Faculty</th>
                                                <th style="align-content: center;text-align: -webkit-center;">CNIC No.</th>
                                                <th style="align-content: center;text-align: -webkit-center;">Department
                                                </th>
                                                <th style="align-content: center;text-align: -webkit-center;">Degree
                                                    Program</th>
                                                <th style="align-content: center;text-align: -webkit-center;">Course Offer
                                                    No.</th>
                                                <th style="align-content: center;text-align: -webkit-center;">Course</th>
                                                <th style="align-content: center;text-align: -webkit-center;">Per Course
                                                    Fee</th>
                                                <th style="align-content: center;text-align: -webkit-center;">No of
                                                    Visiting<br>Teacher's Visit</th>
                                                <th style="align-content: center;text-align: -webkit-center;">
                                                    Maximum<br>Credit Hours</th>
                                                <th style="align-content: center;text-align: -webkit-center;">
                                                    Maximum<br>Hours</th>
                                                <th style="align-content: center;text-align: -webkit-center;">Per Hour Rate
                                                </th>
                                                <th style="align-content: center;text-align: -webkit-center;">Paid Hours
                                                </th>
                                                <th style="align-content: center;text-align: -webkit-center;">Payable Hours
                                                </th>
                                                <th style="align-content: center;text-align: -webkit-center;">
                                                    Visiting<br>Remuneration</th>
                                                <th style="align-content: center;text-align: -webkit-center;">
                                                    Conveyance<br>Per Visit</th>
                                                <th style="align-content: center;text-align: -webkit-center;">
                                                    Conveyance<br>Amount</th>
                                                <th style="align-content: center;text-align: -webkit-center;">
                                                    Total<br>Remuneration</th>
                                                <th style="align-content: center;text-align: -webkit-center;">No.
                                                    Of<br>Students</th>
                                                <th style="align-content: center;text-align: -webkit-center;">W.H.T Rate
                                                </th>
                                                <th style="align-content: center;text-align: -webkit-center;">W.H.T Amount
                                                </th>
                                                <th style="align-content: center;text-align: -webkit-center;">Net Payable
                                                </th>
                                                <th style="align-content: center;text-align: -webkit-center;">
                                                    IBAN/Bank<br>Account No.</th>
                                                <th style="align-content: center;text-align: -webkit-center;">Tax
                                                    Payer<br>Status</th>
                                                <th style="align-content: center;text-align: -webkit-center;">Upload Tax
                                                    Payer<br>Status</th>
                                                <th style="align-content: center;text-align: -webkit-center;">Student
                                                    Attendance</th>
                                                <th style="align-content: center;text-align: -webkit-center;">Result Sheet
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td colspan="28"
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

                        <button type="submit" class="btn btn-clr" id="save_emp">Save</button>
                    </div>
                </div>
                <div class="card show_table" style="display: none">

                    <div class="card-body">
                        <h4 class="card-title"></h4>
                        <h6 class="card-subtitle"></h6>
                        <div class="table-responsive  scrollitm-t-40">
                            <table id="example23"
                                class="display nowrap text-center table table-hover table-striped table-bordered"
                                cellspacing="0" width="100%">

                                <thead>
                                    <tr>
                                        <th>S.No.</th>
                                        <th>Posting Date</th>
                                        <th>Company</th>
                                        <th>Head Of Taxation</th>
                                        <th>Type of Taxation</th>
                                        <th>Status</th>
                                        <th>View</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    {{-- @foreach ($wtr as $key => $item)
                                        <tr>
                                            <td>
                                                <a href="/withholdingtaxrate/pdf/{{ $item->id }}">
                                                    <i style="color: #3a825f;" class="fas fa-print mr-4"></i>
                                                </a>{{ $loop->iteration }}
                                            </td>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $item->posting_date }}</td>
                                            <td>{{ $item->company_code }} -({{ $item->company_name }})</td>
                                            <td>{{ $item->head_of_taxation_code }} -({{ $item->head_of_taxation_name }})</td>
                                            <td>{{ $item->type_of_taxation_code }} -({{ $item->type_of_taxation_name }})</td>
                                            <td>{{ $item->status }}</td>
                                            <td><a href="{{ route('withholdingtaxrate-inner', ['id' => $item->id]) }}"
                                                    style="font-size: 10px" class="btn btn-primary" target="_blank">Detail
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach --}}

                                </tbody>

                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="loader"></div>
@endsection

@section('script')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0/js/select2.min.js"></script>

    <script>


        //-----------------------------------------------------------------------
        $("#save").click(function() {
            $('#saved_as').val('active');
            var formData = new FormData($("#withholding_tax_rate")[0]);
            var url =
                "{{ route('submit-wtr') }}"; // the script where you handle the form input.

            $.ajax({
                type: "POST",
                enctype: 'multipart/form-data',
                url: url,
                data: formData,
                processData: false, 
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

            return false; 
        });
        //-----------------------------------------------------------------------

        function print_pdf() {

            var wtr_no = $('#wtr_no').val();
            // alert(wtr_no);

            var url = '/withholdingtaxrate/pdf/' + wtr_no;

            console.log(url)
            $.ajax({
                type: "GET",
                url: url,
                xhrFields: {
                    responseType: 'blob' // Set response type to blob
                },

                beforeSend: function() {
                    $('.loader').show();
                },

                complete: function() {
                    $('.loader').hide();
                }, // serializes the form's elements.

                success: function(data) {
                    swal.fire('Withholding Tax Rate Downloaded',
                        data.message, "success");
                    var blob = new Blob([data], {
                        type: 'application/pdf'
                    });
                    var link = document.createElement('a');
                    link.href = window.URL.createObjectURL(blob);
                    link.download = 'wtr.pdf';
                    // Append the link to the document body and trigger the click event to initiate download
                    document.body.appendChild(link);
                    link.click();
                    // Remove the link from the document body
                    document.body.removeChild(link);
                    console.log(data)
                }
            })
        }

        $('#create_form').click(function() {
            window.location.href = "{{ route('request-for-visiting-and-permanent-faculty-payment') }}";
        });



        $("#view").click(function() {
            if ($('#view').text().trim() === 'Form') {
                // Switch to the "Listing" view
                $('.show_table').hide();
                $('#print').show();
                $('#save_as_draft').show();
                $('#save').show();
                $('#create_form').show();
                $('.form').show();

                // Update button to "Listing" with icon
                $('#view').html('<i class="fas fa-list"></i> Listing');
            } else {
                // Switch to the "Form" view
                $('.form').hide();
                $('#print').hide();
                $('#save_as_draft').hide();
                $('#save').hide();
                $('#create_form').hide();
                $('.show_table').show();

                // Update button to "Form" with icon
                $('#view').html('<i class="fas fa-file-alt"></i> Form');
            }
        });


        document.addEventListener('DOMContentLoaded', function() {
            var today = new Date().toISOString().split('T')[0];
            document.getElementById('datePicker').value = today;
        });

        const updateSelectOptions = (selector, data, valueKey, textKey) => {
            const selectElement = $(selector);
            selectElement.empty();
            if (data.length > 0) {
                selectElement.append(`<option value="" selected>------- Select -------</option>`);
                $.each(data, function(index, option) {
                    let text = option[textKey] ? ` -(${option[textKey]})` : '';
                    selectElement.append(
                        `<option value="${option[valueKey]}" data-vendor-name="${option.visiting_teacher_type}" data-company-name="${option.institute_name}">
                    ${option[valueKey]}${text}
                </option>`
                    );
                });
            } else {
                selectElement.append(`<option value="" disabled selected>No data found</option>`);
            }
        };

        const disableSelectOptions = (selector) => {
            const selectElement = $(selector);
            selectElement.empty().append(`<option value="" disabled selected>No data found</option>`);
        };
        var institute = @json($institute);

        function updateProjectValue(selected) {
            const selectedValue = selected.value;
            if (selectedValue) {
                var filteredI = institute.filter(i => i.institute_code === selectedValue);
                console.log(filteredI, "umar")
                const selectInt = $(`[name="project_code"]`);
                const selectFac = $(`[name="faculty_code"]`);
                selectInt.val('');
                selectFac.val('');
                if (filteredI) {
                    selectInt.val(filteredI[0].project_code);
                    selectFac.val(filteredI[0].faculty_code);
                } else {
                    selectInt.val('');
                    selectFac.val('');
                }
            } else {
                selectInt.val('');
                selectFac.val('');
            }
        }

        function adjustWidths() {
            $(".expened-text").each(function() {
                adjustWidth($(this));
            });

            $(".expened-text").on("input", function() {
                adjustWidth($(this));
            });

            function adjustWidth(element) {
                const text = element.val() || element.attr("placeholder");
                const minWidth = 150;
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
                const width = Math.min(Math.max(testElement.width() + 32, minWidth),maxWidth);
                testElement.remove();
                element.css("width", width);
            }
        }


        $(document).ready(function() {
            $('.expened-text').css({
                'max-width': '',
                'min-width': '',
                'width': ''
            });
            adjustWidths();
            checkSelects();
            var companies = @json($companies);
            var institute = @json($institute);
            var visiting_type = @json($visiting_type);
            var institute_department_list = @json($institute_department_list);
            var offer_type = @json($offer_type);

            List = [];

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $('#visitingTeacherType, #instituteC, #offerType')
                .val('')
                .prop('disabled', true)
                .each(function() {
                    $(this).next('.select2-container').addClass('select2-disabled');
                });

            $('#payFromDate, #payToDate').val('').prop('disabled', true).addClass('disabled-input');

            $('#loadData').prop('disabled', true).addClass('disabled-button').attr('title',
                'Please select all required feilds.Then button enable automatically');

            function checkSelects() {
                if ($('#visitingTeacherType').val() && $('#instituteC').val() && $('#offerType').val()) {
                    $('#loadData').prop('disabled', false).removeClass('disabled-button').removeAttr('title');
                } else {
                    $('#loadData').prop('disabled', true).addClass('disabled-button').attr('title',
                        'Please select all required feilds.Then button enable automatically');
                }
            }

            // Attach change event to each select2 element
            $('#visitingTeacherType, #instituteC, #offerType').on('change', checkSelects);
            var selectedCompanyaddrow = [];
            var selectedheadtaxationaddrow = [];


            $('#comp_code').change(function() {
                var selectedCompany = $(this).val();
                selectedCompanyaddrow.push($(this).val());

                if (selectedCompanyaddrow.length > 1) {
                    selectedCompanyaddrow.shift();
                }
                const foundCompany = companies.find(item => item.company_code === selectedCompany);
                const compname = foundCompany ? foundCompany.company_name : null;
                console.log(compname);
                $('#comp_title').text(compname);

                $('#institute_title, #visiting_teacher_type_title').val('');
                $('#visitingTeacherType, #instituteC, #offerType')
                    .val('')
                    .prop('disabled', false)
                    .each(function() {
                        $(this).next('.select2-container').removeClass('select2-disabled');
                    });

                $('#payFromDate, #payToDate').val('').prop('disabled', false).removeClass('disabled-input');
                // $('#loadData').prop('disabled', false).removeClass('disabled-button');

                $('#company_title').val(compname);
                if (selectedCompany) {

                    var filteredVt = visiting_type.filter(vt => vt.company_code === selectedCompany);
                    var filteredI = institute.filter(i => i.company_code === selectedCompany);
                    const selectInt = $(`[name="project_code"]`);
                    const selectFac = $(`[name="faculty_code"]`);

                    // console.log(filteredI);
                    updateSelectOptions('#visitingTeacherType', filteredVt, 'visiting_teacher_type_code',
                        'visiting_teacher_type');
                    updateSelectOptions('#instituteC', filteredI, 'institute_code', 'institute_name');
                    updateSelectOptions('#offerType', offer_type, 'a', '');
                } else {
                    disableSelectOptions('#visitingTeacherType');
                    disableSelectOptions('#instituteC');
                    disableSelectOptions('#offerType');
                    selectInt.val('');
                    selectFac.val('');

                    $('#visitingTeacherType, #instituteC, #offerType')
                        .val('')
                        .prop('disabled', true)
                        .each(function() {
                            $(this).next('.select2-container').addClass('select2-disabled');
                        });

                    $('#payFromDate, #payToDate').val('').prop('disabled', true).addClass('disabled-input');


                    $('#loadData').prop('disabled', true).addClass('disabled-button').attr('title',
                        'Please select all required feilds.Then button enable automatically');

                    $('#institute_title, #visiting_teacher_type_title').prop('disabled', true);
                }

            });

            $(`[name="visiting_teacher_type_code"]`).change(function() {
                var selectedVendorName = $(this).find('option:selected').data('vendor-name');
                $('#visiting_teacher_type_title').val(selectedVendorName);
            });

            $(`[name="institute_code"]`).change(function() {
                var selectedCompName = $(this).find('option:selected').data('company-name');
                $('#institute_title').val(selectedCompName);
            });

            const loadDataButton = $('#loadData');
            const spinnerElement = loadDataButton.find('.custom-spinner');
            const buttonTextElement = loadDataButton.find('.button-text');

            function showLoading() {
                spinnerElement.show();
                loadDataButton.prop('disabled', true)
                    .addClass('loading')
                    .attr('title', 'Please wait, this may take a while');
                buttonTextElement.text('Loading...');
            }

            function hideLoading() {
                spinnerElement.hide();
                loadDataButton.prop('disabled', false)
                    .removeClass('loading')
                    .removeAttr('title');
                buttonTextElement.text('Load Data');
            }


            function loadData() {
                // count = $('#example99 tbody tr').length;
                let count = 1;
                showLoading();

                $.ajax({
                    url: "{{ route('fetchDataForRFVFP') }}",
                    type: 'POST',
                    dataType: 'JSON',
                    data: {
                        comp_code: $('#comp_code').val(),
                        institute_code: $('#instituteC').val(),
                        project_code: $(`[name="project_code"]`).val(),
                        faculty_code: $(`[name="faculty_code"]`).val(),
                        visiting_teacher_type: $('#visitingTeacherType').val(),
                        offer_type: $('#offerType').val(),
                        // pay_from_date: $('#payFromDate').val(),
                        // pay_to_date: $('#payToDate').val(),
                        'count': count
                    },
                    success: function(data) {
                        console.log(data);


                        var visitingTeacherType = $('#visitingTeacherType').val();

                        if (visitingTeacherType === "PVF") {

                            $('.input12, .input13').closest('td').hide();

                            $('.input12').val(0);
                            $('.input13').val(0);

                            var totalRemuneration = $('#input11').val();
                            $('.input14').val(totalRemuneration);

                        } else {
                            $('.input12, .input13').closest('td').show();

                            $('.input12').val('');
                            $('.input13').val('');
                        }


                        $('#example99 tbody').empty().append(data.append_row);
                     
                        $('.expened-text').each(function() {
                            this.style.removeProperty('max-width');
                            this.style.removeProperty('min-width');
                            this.style.removeProperty('width');
                        });
                        adjustWidths();

                        calculateHoursAndRemuneration();
                        calculateConveyanceVisitAmount();
                        hideLoading();
                    },
                    error: function(xhr, status, error) {
                        console.error(error);
                        hideLoading();
                    }
                });
            }

            function calculateHoursAndRemuneration() {
                $('#example99 tbody tr').each(function() {
                    var row = $(this);

                    var maxHours = parseFloat(row.find('.input4').val()) || 0;
                    var paidHours = parseFloat(row.find('.input6').val()) || 0;
                    var perHourRate = parseFloat(row.find('.input5').val()) || 0;
                    var calculatedHours = (paidHours > 0) ? (maxHours - paidHours) : maxHours;
                    var remuneration = calculatedHours * perHourRate;

                    row.find('.input7').val(calculatedHours);

                    row.find('.input8').val(remuneration.toFixed(2));

                    if (isNaN(calculatedHours) || isNaN(remuneration)) {
                        row.find('.input7').val('0');
                        row.find('.input8').val('0');
                    }
                });
            }

            $(document).on('click', '#loadData', function(e) {
                e.preventDefault();
                loadData();
            });

            $(document).on('input', '.input9, .input2, .input8, .input12', function() {
                calculateConveyanceVisitAmount();
            });

            function calculateConveyanceVisitAmount() {
                $('#example99 tbody tr').each(function() {
                    var row = $(this);

                    var conveyancePerDay = parseFloat(row.find('.input9').val()) || 0;
                    var noOfTeacherVisits = parseFloat(row.find('.input2').val()) || 0;
                    var visitingRemuneration = parseFloat(row.find('.input8').val()) || 0;
                    var whtRate = parseFloat(row.find('.input12').val()) || 0;

                    var conveyanceVisitAmount = conveyancePerDay * noOfTeacherVisits;
                    row.find('.input10').val(conveyanceVisitAmount.toFixed(2));

                    if (isNaN(conveyanceVisitAmount)) {
                        row.find('.input10').val('0');
                    }

                    var totalRemuneration = visitingRemuneration + conveyanceVisitAmount;
                    row.find('.input11').val(totalRemuneration.toFixed(2));

                    var whtAmount = (totalRemuneration * whtRate) / 100;
                    row.find('.input13').val(whtAmount.toFixed(2));

                    var netPayable = totalRemuneration - whtAmount;
                    row.find('.input14').val(netPayable.toFixed(2));

                    if (isNaN(whtAmount) || isNaN(netPayable)) {
                        row.find('.input13').val('0');
                        row.find('.input14').val('0');
                    }
                });
            }

            $(document).on('input', '.input5,.input6', function() {
                calculateHoursAndRemuneration();
            });


            $('#example23').DataTable({
                responsive: true,
                // dom: 'Bfrtip',
                // buttons: [
                //     'copy', 'csv', 'excel', 'pdf', 'print'
                // ]
            });

            $('#SelectAllRow').change(function() {
                $('.deleteRowbyCheckbox').prop('checked', $(this).prop('checked'));
                // TotalPrice();
            });

            $('#deleteSelected').on('click', function() {
                const selectedRows = $('.deleteRowbyCheckbox:checked');

                selectedRows.closest('tr').remove();

                $('#SelectAllRow').prop('checked', false);

                // TotalPrice(advanceRowsAppended);

            });
        });
    </script>

@endsection
