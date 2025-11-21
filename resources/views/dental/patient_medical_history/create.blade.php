@extends('layout.main')
@section('title', 'DENTAL PATIENT MEDICAL HISTORY')

@section('main')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <style>
        .page-wrapper {
            background: white !important;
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

        .custom-select {
            padding: 10px;
            font-size: 14px;
            border-radius: 5px;
            background-color: #f9f9f9;
            border: 1px solid #ccc;
            transition: all 0.3s ease;
        }

        .custom-select:focus {
            outline: none;
            border-color: #007bff;
            box-shadow: 0 0 5px rgba(0, 123, 255, 0.5);
        }

        .loader {
            display: none;
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            border: 16px solid #f3f3f3;
            border-top: 16px solid #3498db;
            border-radius: 50%;
            width: 120px;
            height: 120px;
            animation: spin 2s linear infinite;
            z-index: 9999;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        .formbold-form-label {
            display: block;
            font-weight: 500;
            font-size: 16px;
            color: #07074d;
            margin-bottom: 6px;
        }


        table input[type="checkbox"] {
            -webkit-appearance: none;
            appearance: none;
            background-color: var(--form-background);
            margin: 0;
            font: inherit;
            color: currentColor;
            width: 1.15em;
            height: 1.15em;
            border: 0.15em solid currentColor;
            border-radius: 0.15em;
            transform: translateY(-0.075em);
            display: inline-grid;
            place-content: center;
        }

        table input[type="checkbox"]::before {
            content: "";
            width: 0.65em;
            height: 0.65em;
            clip-path: polygon(14% 44%, 0 65%, 50% 100%, 100% 16%, 80% 0%, 43% 62%);
            transform: scale(0);
            transform-origin: bottom left;
            transition: 120ms transform ease-in-out;
            box-shadow: inset 1em 1em var(--form-control-color);
            background-color: CanvasText;
        }

        table input[type="checkbox"]:checked::before {
            transform: scale(1);
        }

        table input[type="checkbox"]:focus {
            outline: max(2px, 0.15em) solid currentColor;
            outline-offset: max(2px, 0.15em);
        }

        .habit-section {
            margin-top: 20px;
        }

        .habit-item {
            margin-bottom: 15px;
        }

        .habit-input {
            width: 45%;
            padding: 10px;
            font-size: 14px;
            border-radius: 5px;
            border: 1px solid #ddd;
        }

        .habit-input::placeholder {
            color: #aaa;
        }

        .habit-item label {
            font-weight: 600;
            margin-bottom: 8px;
            font-size: 16px;
            display: block;
            color: #333;
        }

        .d-flex {
            display: flex;
            align-items: center;
        }

        .ml-3 {
            margin-left: 1rem;
        }

        .habit-item input {
            margin-right: 10px;
        }

        .formbold-form-heading {
            margin-right: 40px;
            font-size: 24px;
            font-weight: 600;
            text-align: center;
            color: #07074d;
            margin-bottom: 20px;
            letter-spacing: 1px;
        }

        .formbold-form-heading::after {
            content: '';
            display: block;
            width: 60px;
            height: 3px;
            background-color: #0056b3;
            margin: 10px auto 0;
        }

        .formbold-side-heading {
            font-size: 20px;
            font-weight: 500;
            text-align: center;
            color: #07074d;
            margin-bottom: 15px;
        }

        .formbold-side-heading::after {
            content: '';
            display: block;
            width: 60px;
            height: 3px;
            /* background-color: #0056b3; */
            margin: 10px auto 0;
        }

        .habit-item {
            margin-bottom: 15px;
        }


        .habit-input {
            width: 45%;
            padding: 8px;
            margin-right: 10px;
            font-size: 14px;
        }

        .habit-input:focus {
            border-color: #0056b3;
            outline: none;
        }

        .ml-3 {
            margin-left: 10px;
        }

        .exam-item {
            margin-bottom: 20px;
        }

        .exam-input {
            width: 100%;
            padding: 10px;
            font-size: 14px;
            border-radius: 5px;
            border: 1px solid #ccc;
            transition: all 0.3s ease-in-out;
        }

        .exam-input:focus {
            border-color: #0056b3;
            outline: none;
            box-shadow: 0 0 5px rgba(0, 85, 179, 0.3);
        }

        .exam-item:hover .exam-input {
            background-color: #f9f9f9;
            border-color: #0056b3;
            cursor: pointer;
        }

        .exam-item:hover .formbold-form-label {
            color: #0056b3;
        }




        .custom-form-row {
            margin-bottom: 20px;
        }

        .custom-input {
            border: 1px solid #ccc;
            border-radius: 5px;
            padding: 10px;
            font-size: 14px;
            transition: all 0.3s ease-in-out;
        }

        .custom-input:hover {
            border-color: #007bff;
            box-shadow: 0px 0px 8px rgba(0, 123, 255, 0.3);
        }

        .custom-input:focus {
            border-color: #007bff;
            box-shadow: 0px 0px 8px rgba(0, 123, 255, 0.5);
            outline: none;
        }

        .form-text.text-muted {
            font-size: 12px;
            color: #6c757d;
        }

        @media (max-width: 576px) {
            .custom-form-row .form-group {
                margin-bottom: 15px;
            }

            .formbold-form-label {
                font-size: 13px;
            }

            .custom-input {
                font-size: 13px;
                padding: 8px;
            }
        }

        .actions.clearfix {
            display: none;
        }

        .table-container .table-row {
            display: flex;
            justify-content: space-between;
            gap: 20px;
            flex-wrap: nowrap;
        }

        .table-container table {
            width: 100%;
            border-collapse: collapse;
            text-align: center;
            font-size: 14px;
            border: 1px solid #ddd;
        }

        .table-container th {
            background-color: #f7f7f7;
            color: #555;
            padding: 12px;
            border: 1px solid #ddd;
            word-wrap: break-word;
        }

        .table-container td {
            padding: 12px;
            border: 1px solid #ddd;
            background-color: #f9f9f9;
            transition: background-color 0.3s ease;
            word-wrap: break-word;
        }

        .table-container td:hover {
            background-color: #e0f7fa;
        }

        /* Input Field Styling */
        .table-container .input-field {
            width: 100%;
            padding: 6px;
            font-size: 14px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }

        .table-container .input-field:focus {
            border-color: #4caf50;
        }

        .table-container .code-list {
            margin-top: 20px;
            font-size: 14px;
            list-style-type: none;
        }

        .table-container .code-list li {
            margin: 5px 0;
        }

        .table-container .table-left,
        .table-container .table-cptin,
        .table-container .table-right {
            display: inline-block;
            vertical-align: top;
            margin-bottom: 5px;
        }

        .table-container .table-left,
        .table-container .table-cptin,
        .table-container .table-right {
            /* width: 48%; */
            display: inline-block;
            vertical-align: top;
        }

        .table-container table {
            width: 100%;
            border-collapse: collapse;
            text-align: center;
            font-size: 14px;
        }

        .table-container th,
        .table-container td {
            padding: 12px;
            border: 1px solid #ddd;
        }

        .table-container th {
            background-color: #f7f7f7;
            color: #555;
        }

        .table-container td {
            background-color: #f9f9f9;
            transition: background-color 0.3s ease;
        }

        .table-container td:hover {
            background-color: #e0f7fa;
        }

        .table-container .table-left tbody tr:hover,
        .table-container .table-cptin tbody tr:hover,
        .table-container .table-right tbody tr:hover {
            background-color: #e0f7fa;
        }

        .dataTables_wrapper {
            display: none;
        }

        .dataTables_filter,
        .dataTables_length,
        .dataTables_paginate {
            display: none;
        }

        .code-list {
            font-family: Arial, sans-serif;
            padding: 0;
            margin: 0;
        }

        .code-list ul {
            list-style: none;
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }

        .swal2-icon-content {
            display: none !important;
        }

        .code-list li {
            padding: 8px 0;
        }

        .code-item {
            display: inline-block;
            font-size: 14px;
            color: #333;
            background-color: #f1f1f1;
            transition: all 0.3s ease;
            cursor: pointer;
            position: relative;
            padding: 4px 8px;
            border-radius: 5px;
        }

        .code-item:hover {
            color: #fff;
            background-color: #4CAF50;
            border-radius: 5px;
        }

        .code-item:hover::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.1);
            border-radius: 5px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            transition: all 0.3s ease;
        }

        .table-container {
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            margin: 0 auto;
            padding: 20px;
            width: 100%;
            min-width: 1410px !important;
        }

        #pagination-left,
        #pagination-third,
        #pagination-fourth,
        #pagination-right {
            display: flex;
            align-items: center;
            margin-left: 1px;
        }

        #pagination-left button,
        #pagination-third button,
        #pagination-fourth button,
        #pagination-right button {
            background-color: #fdc4b3;
            color: white;
            border: none;
            padding: 8px 16px;
            margin: 5px 0;
            font-size: 16px;

        }

        #pagination-left button:hover,
        #pagination-third button:hover,
        #pagination-fourth button:hover,
        #pagination-right button:hover {
            background-color: #fba389;
            transform: scale(1.05);
        }

        #pagination-left button.active,
        #pagination-third button:active,
        #pagination-fourth button:active,
        #pagination-right button.active {
            background-color: #2e7d32;
            font-weight: bold;
        }

        #pagination-left button:disabled,
        #pagination-third button:disabled,
        #pagination-fourth button:disabled,
        #pagination-right button:disabled {
            background-color: #ddd;
            cursor: not-allowed;
        }



        .formbold-form-wrapperr {
            margin: 0 auto;
            max-width: 1200px;
            width: 100%;
            background: white;
            padding: 15px;
        }

        .formbold-pt-3 {
            padding-top: 12px;
        }

        /* .formbold-form-label-3 {
                                                                                                            font-weight: 600;
                                                                                                            font-size: 24px;
                                                                                                            margin-bottom: 20px;

                                                                                                        } */
        .formbold-mb-5 {
            margin-bottom: 20px;
        }

        .formbold-form-input {
            width: 100%;
            padding: 12px 24px;
            border-radius: 6px;
            border: 1px solid #e0e0e0;
            background: white;
            font-weight: 500;
            font-size: 16px;
            color: #6b7280;
            outline: none;
            resize: none;
        }

        .formbold-form-input:focus {
            border-color: #6a64f1;
            box-shadow: 0px 3px 8px rgba(0, 0, 0, 0.05);
        }

        .formbold-btn {
            text-align: center;
            font-size: 16px;
            border-radius: 6px;
            padding: 10px 32px;
            border: none;
            font-weight: 600;
            background-color: #6a64f1;
            color: white;
            width: 100%;
            cursor: pointer;
            position: relative;
            /* Needed for absolute positioning of the loader */
        }

        .formbold-btn:disabled {
            background-color: #e0e0e0;
            /* Light gray background */
            color: #b0b0b0;
            /* Gray text */
            cursor: not-allowed;
            /* Disable pointer cursor */
            box-shadow: none;
            /* Remove box shadow */
            border: 1px solid #d3d3d3;
            /* Light border */
        }


        .formbold-btn:hover {
            box-shadow: 0px 3px 8px rgba(0, 0, 0, 0.05);
        }

        .searchBtn.errorbtn {
            background-color: red !important;
            cursor: not-allowed;
            /* Disable pointer cursor */
            color: white;
        }

        .searchBtn.errorbtn:hover {
            box-shadow: none;
        }

        /* Default Revert Button Style */
        #revertButton {
            background-color: #dc3545;
            /* Red color for danger */
            color: white;
            border: none;
            padding: 10px 32px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: bold;
            transition: all 0.3s ease-in-out;
        }

        /* Hover Effect */
        #revertButton:hover {
            background-color: #c82333;
            /* Darker red */
            cursor: pointer;
        }

        /* Disabled State */
        #revertButton:disabled {
            background-color: #f5b3b8;
            cursor: not-allowed;
        }

        /* Button Spacing */
        #revertButton {
            margin-left: 10px;
            /* Space between search and revert button */
        }
    </style>
    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Dental Patient Medical History</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item">Patient Medical History</li>
                </ol>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            @if (session()->has('status'))
                <div class="alert alert-success">
                    {{ session()->get('status') }}
                </div>
            @endif

            @if (session()->has('error'))
                <div class="alert alert-danger">
                    {{ session()->get('error') }}
                </div>
            @endif
        </div>
    </div>

    <div class="row">

        <div class="col-md-12">
            <div class="loader"></div>
            <div class="card wizard-content">
                <div class="card-body" style="background: #dee2e6;">
                    <form id="patient_profile" class="validation-wizard wizard-circle">
                        @csrf()
                        @php
                            use App\Models\User;
                            $userRights_edit_patient_profile = User::userhaspermission(10536);
                            $userRights_edit_patient_medical_history = User::userhaspermission(10537);
                        @endphp
                        @if ($userRights_edit_patient_profile == true)
                            <h6>Patient Medical Profile</h6>

                            <section>
                                <div class="container-sm" style="margin-bottom: 20px;">
                                    <div class="formbold-form-wrapperr">
                                        <label class="formbold-form-label formbold-form-label-3">
                                            Search Patient :
                                        </label>
                                        <div class="row">
                                            <div class="col-md-10">
                                                <div class="formbold-mb-5">
                                                    <select id="patientSelect" name="pat_id"
                                                        style="border-radius: 6px !important;"
                                                        class="formbold-form-input form-select select2"
                                                        style="width: 100%;">
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <button type="button" class="formbold-btn searchBtn" id="searchButton">
                                                    <span>Search</span>
                                                </button>
                                                <button type="button" class="formbold-btn revertBtn d-none"
                                                    id="revertButton">
                                                    <span>Revert</span>
                                                </button>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-2 exam-item">
                                        <div class="form-group">
                                            <label class="formbold-form-label">Record No: <span
                                                    class="text-danger">*</span></label>
                                            <input type="number" class="expened-text" value="{{ $record_no }}"
                                                id="recordNo" name="record_no" placeholder="Record No." readonly>
                                            <div class="d-none">
                                                <input type="text" name="patient_id" id="patientId" readonly>
                                                <input type="text" name="dpp_flag" id="dppFlag" readonly>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                    </div>

                                    <div class="col-md-2 exam-item">
                                        <div class="form-group">
                                            <label class="formbold-form-label">Old No: <span
                                                    class="text-danger">*</span></label>
                                            <input type="number" class="expened-text" id="oldNo" name="old_no"
                                                placeholder="Old No.">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                    </div>
                                    <div class="col-md-2 exam-item">
                                        <div class="form-group">
                                            <label for="name" class="formbold-form-label">Date: <span
                                                    class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <input type="text" name="date" id="dp" class="form-control"
                                                    style="height: 32px !important; opacity: 1;" readonly>
                                                <div class="input-group-append">
                                                    <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-4 exam-item">
                                        <div class="form-group">
                                            <label for="patientName" class="formbold-form-label">
                                                Patient Name: <span class="text-danger">*</span>
                                            </label>
                                            <input type="text" id="patientName" name="patient_name" class="expened-text"
                                                placeholder="Enter patient's full name" minlength="2" maxlength="100">
                                            <small class="form-text text-muted">Please enter the full name of the
                                                patient.</small>
                                        </div>
                                    </div>

                                    <div class="col-md-2 exam-item">
                                        <div class="form-group">
                                            <label for="gender" class="formbold-form-label">
                                                Gender: <span class="text-danger">*</span>
                                            </label>
                                            <select id="gender" name="gender" style="padding: 8px;"
                                                class="form-control custom-select">
                                                <option value="" selected>--- Select Gender ---</option>
                                                <option value="Male">Male</option>
                                                <option value="Female">Female</option>
                                                <option value="Other">Other</option>
                                            </select>
                                            <small class="form-text text-muted">
                                                Please select your gender.
                                            </small>
                                        </div>
                                    </div>

                                    <div class="col-md-2 exam-item">
                                        <div class="form-group">
                                            <label for="maritalStatus" class="formbold-form-label">
                                                Marital Status: <span class="text-danger">*</span>
                                            </label>
                                            <select id="maritalStatus" name="marital_status" style="padding: 8px;"
                                                class="form-control custom-select">
                                                <option value="" selected>- Select Marital Status -</option>
                                                <option value="Single">Single</option>
                                                <option value="Married">Married</option>
                                                <option value="Divorced">Divorced</option>
                                                <option value="Widow">Widow</option>
                                            </select>
                                            <small class="form-text text-muted">Please select patient's marital
                                                status.</small>
                                        </div>
                                    </div>

                                    <div class="col-md-2 exam-item">
                                        <div class="form-group">
                                            <label for="age" class="formbold-form-label">
                                                Age: <span class="text-danger">*</span>
                                            </label>
                                            <div class="input-group">
                                                <input type="number" id="Age" name="age"
                                                    class="expened-text form-control" placeholder="Enter age"
                                                    min="0" max="200" aria-describedby="ageHelp">
                                                <select id="ageUnit" name="age_unit" class="form-control">
                                                    <option value="years" selected>Years</option>
                                                    <option value="months">Months</option>
                                                    <option value="days">Days</option>
                                                </select>
                                            </div>
                                            <small id="ageHelp" class="form-text text-muted">
                                                Please enter a valid age and select a unit.
                                            </small>
                                        </div>
                                    </div>

                                    <div class="col-md-2 exam-item" id="no_Of_Child">
                                        <div class="form-group">
                                            <label for="noOfChildren" class="formbold-form-label">
                                                No of Children:
                                            </label>
                                            <input type="number" class="expened-text" id="noOfChildren"
                                                name="no_of_children" placeholder="Enter No." min="0">
                                            <small class="form-text text-muted">
                                                Enter a non-negative number.
                                            </small>
                                        </div>
                                    </div>

                                    <div class="col-md-2 exam-item">
                                        <div class="form-group">
                                            <label for="cnic" class="formbold-form-label">
                                                CNIC No: <span class="text-danger">*</span>
                                            </label>
                                            <div class="input-group">
                                                <input type="text" class="expened-text cnic" id="cnic"
                                                    name="cnic_no" placeholder="XXXXX-XXXXXXX-X">
                                            </div>
                                            <small class="form-text text-muted">
                                                Format: 12345-1234567-1
                                            </small>
                                        </div>

                                    </div>

                                    <div class="col-md-4 exam-item" id="fatherName">
                                        <div class="form-group">
                                            <label for="fatherName" class="formbold-form-label">
                                                Father Name: <span class="text-danger">*</span>
                                            </label>
                                            <input type="text" name="father_name" class="expened-text" id="father"
                                                placeholder="Enter patient's father name" minlength="2" maxlength="100">
                                            <small class="form-text text-muted">Please enter the father name of the
                                                patient.</small>
                                        </div>
                                    </div>

                                    <div class="col-md-4 exam-item" id="husbandName">
                                        <div class="form-group">
                                            <label for="husbandName" class="formbold-form-label">
                                                Husband Name: <span class="text-danger">*</span>
                                            </label>
                                            <input type="text" name="husband_name" class="expened-text"
                                                placeholder="Enter patient's husband name" minlength="2"
                                                maxlength="100">
                                            <small class="form-text text-muted">Please enter the husband name of the
                                                patient.</small>
                                        </div>
                                    </div>
                                    <div class="col-md-2 exam-item">
                                        <div class="form-group">
                                            <label for="dob_date" class="formbold-form-label">
                                                DOB: <span class="text-danger">*</span>
                                            </label>
                                            <div class="input-group">
                                                <input type="date" class="expened-text" id="dob_date"
                                                    name="dob">
                                            </div>
                                            <small class="form-text text-muted">Please enter the date of birth of the
                                                patient.</small>
                                        </div>
                                    </div>
                                    <div class="col-md-2 exam-item">
                                        <div class="form-group">
                                            <label for="educationalStatus" class="formbold-form-label">
                                                Educational Status: <span class="text-danger">*</span>
                                            </label>
                                            <select class="form-control custom-select" id="educationalStatus"
                                                name="educational_status">
                                                <option value="" selected> Select Educational Status </option>
                                                <option value="Primary">Primary</option>
                                                <option value="Middle">Middle</option>
                                                <option value="Matric">Matric</option>
                                                <option value="Intermediate">Intermediate</option>
                                                <option value="Bachelor">Bachelor</option>
                                                <option value="Master">Master</option>
                                                <option value="PhD">PhD</option>
                                                <option value="Other">Other</option>
                                            </select>
                                            <small class="form-text text-muted">
                                                Choose the highest level of education completed.
                                            </small>
                                        </div>
                                    </div>

                                    <div class="col-md-2 exam-item">
                                        <div class="form-group">
                                            <label for="contactNo" class="formbold-form-label">
                                                Patient Cell No: <span class="text-danger">*</span>
                                            </label>
                                            <div class="input-group">
                                                <input type="text" class="expened-text" id="patientNo"
                                                    name="patient_cell_no" placeholder="+92 ___ _______">
                                            </div>
                                            <small class="form-text text-muted">
                                                Format: +92 300 1234567
                                            </small>
                                        </div>
                                    </div>

                                    <div class="col-md-2 exam-item">
                                        <div class="form-group">
                                            <label for="contactNo" class="formbold-form-label">
                                                Contact No: <span class="text-danger">*</span>
                                            </label>
                                            <div class="input-group">
                                                <input type="text" class="expened-text" id="contactNo"
                                                    name="contact_no" placeholder="+92 ___ _______">
                                            </div>
                                            <small class="form-text text-muted">
                                                Format: +92 300 1234567
                                            </small>
                                        </div>
                                    </div>
                                    <div class="col-md-2 exam-item">
                                        <div class="form-group">
                                            <label for="occupation" class="formbold-form-label">
                                                Occupation: <span class="text-danger">*</span>
                                            </label>
                                            <input type="text" class="form-control" id="occupation" name="occupation"
                                                placeholder="Enter Occupation" maxlength="50">
                                            <small class="form-text text-muted">
                                                Enter your current occupation (e.g., Teacher, Engineer).
                                            </small>
                                        </div>
                                    </div>

                                    <div class="col-md-4 exam-item">
                                        <div class="form-group">
                                            <label for="department" class="formbold-form-label">
                                                Department: <span class="text-danger">*</span>
                                            </label>
                                            <select id="department" name="department_id" style="min-width: 450px"
                                                class="form-select select2">
                                                <option value="" selected>------ Select Department ------</option>
                                                @foreach ($departments as $department)
                                                    <option value="{{ $department->department_id }}">
                                                        {{ $department->department_name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <small class="form-text text-muted">Select the department for this
                                                patient.</small>
                                        </div>
                                    </div>

                                    <div class="col-md-3 exam-item">
                                        <div class="form-group">
                                            <label for="doctor" class="formbold-form-label">
                                                Doctor: <span class="text-danger">*</span>
                                            </label>
                                            <select id="doctor_id" name="doctor_id" style="min-width: 335px"
                                                class="form-select select2">
                                                {{-- <option value="" selected>------ Select Doctor ------</option> --}}
                                            </select>
                                            <small class="form-text text-muted">Select the doctor for this patient.</small>
                                        </div>
                                    </div>

                                    <div class="col-md-3 exam-item">
                                        <div class="form-group">
                                            <label for="referredBy" class="formbold-form-label">
                                                Referred By:
                                            </label>
                                            <div class="input-group">
                                                <input type="text" class="form-control" id="referredBy"
                                                    name="referred_by"
                                                    placeholder="Enter referred by (e.g., Dr. John Doe)" maxlength="50">
                                                <div class="input-group-append">
                                                    <span class="input-group-text">
                                                        <i class="fas fa-user"></i>
                                                    </span>
                                                </div>
                                            </div>
                                            <small class="form-text text-muted">
                                                Please enter the name of the person or organization that referred you.
                                            </small>
                                        </div>
                                    </div>
                                    <div class="col-md-2 exam-item">
                                        <div class="form-group">
                                            <label for="shift" class="formbold-form-label">
                                                Shift: <span class="text-danger">*</span>
                                            </label>
                                            <select id="shift" name="shift" class="form-control custom-select"
                                                style="padding: 7px;">
                                                <option value="">--- Select Shift ---</option>
                                                <option value="Morning" selected>Morning</option>
                                                <option value="Evening">Evening</option>
                                            </select>
                                            <small class="form-text text-muted">
                                                Please select the patient's preferred shift.
                                            </small>
                                        </div>
                                    </div>

                                    <div class="col-md-2 exam-item">
                                        <div class="form-group">
                                            <label for="time" class="formbold-form-label">
                                                Time: <span class="text-danger">*</span>
                                            </label>
                                            <input type="time" name="time" id="time"
                                                class="expened-text timepicker" />
                                            <small class="form-text text-muted">
                                                Please select the current time.
                                            </small>
                                        </div>
                                    </div>


                                    <div class="col-md-2 exam-item">
                                        <div class="form-group">
                                            <label for="rate_type" class="formbold-form-label">
                                                Rate Type: <span class="text-danger">*</span>
                                            </label>
                                            <select id="rate_type" name="rate_type" style="padding: 7px;"
                                                class="form-control custom-select">
                                                <option value="">- Select Rate Type -</option>
                                                <option value="Regular" selected>Regular</option>
                                                <option value="Fast Track">Fast Track</option>
                                                <option value="Executive">Executive</option>
                                            </select>
                                            <small class="form-text text-muted">
                                                Please select the appropriate rate type for the patient.
                                            </small>
                                        </div>
                                    </div>
                                    <div class="col-md-6 exam-item">
                                        <div class="form-group">
                                            <label for="address" class="formbold-form-label">
                                                Address/Area of Residence:
                                                <span class="text-danger">*</span>
                                            </label>
                                            <textarea class="form-control" id="address" name="address" rows="4"
                                                placeholder="Enter your complete address (Street, City, Postal Code)" maxlength="250"></textarea>
                                            <small class="form-text text-muted">
                                                Please include your street, city, and postal code for better
                                                identification.
                                            </small>
                                        </div>
                                    </div>
                                </div>



                            </section>
                            {{-- <div class="container-sm">
                                <div class="formbold-mt-5 formbold-pt-3">
                                    <button class="formbold-btn appoint-btn" id="button" style="padding: 14px 90px;"
                                        value="submit">Save</button>
                                </div>
                            </div> --}}
                        @endif
                        @if ($userRights_edit_patient_medical_history == true)
                            <h6>Patient Medical History and Assessment</h6>
                            <section>
                                @if ($userRights_edit_patient_profile == false && $userRights_edit_patient_medical_history == true)
                                    <div class="container-sm">
                                        <div class="formbold-form-wrapperr">
                                            <label class="formbold-form-label formbold-form-label-3">
                                                Search Patient :
                                            </label>
                                            <div class="row">
                                                <div class="col-md-10">
                                                    <div class="formbold-mb-5">
                                                        <select id="patientSelect" name="pat_id"
                                                            style="border-radius: 6px !important;"
                                                            class="formbold-form-input form-select select2"
                                                            style="width: 100%;">
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-2">
                                                    <button type="button" class="formbold-btn searchBtn"
                                                        id="searchButton">
                                                        <span>Search</span>
                                                    </button>
                                                    <button type="button" class="formbold-btn revertBtn d-none"
                                                        id="revertButton">
                                                        <span>Revert</span>
                                                    </button>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                <div class="row">
                                    <div class="col-md-12 exam-item">
                                        <div class="form-group">
                                            <label for="presenting_complaints" class="formbold-form-label">
                                                Presenting & History of Presenting Complaints:
                                            </label>
                                            <textarea class="form-control" id="presentingComplaints" name="presenting_complaints" rows="4"
                                                placeholder="Provide a detailed description of the presenting complaints and medical history." maxlength="500"></textarea>
                                            <small class="form-text text-muted">
                                                Please describe symptoms, duration, and any relevant history.
                                            </small>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4">
                                        <table class="table table-striped table-hover table-bordered"
                                            style="border-collapse: separate;" id="myTable1">
                                            <thead class="thead-dark">
                                                <tr>
                                                    <th class="text-center" style="font-size: medium;font-weight: 600;">
                                                        CARDIOVASCULAR SYSTEM & BLOOD</th>
                                                    <th class="text-center"><input type="checkbox"
                                                            style="background: white;" data-table="myTable1"
                                                            class="SelectAllRow" /></th>

                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td class="text-left" style="font-size: 15px;font-weight: bolder">
                                                        Shortness of breath on exertion or at rest
                                                    </td>
                                                    <td class="text-center">
                                                        <input type="checkbox" class="deleteRowbyCheckbox"
                                                            name="shortness_of_breath" value="0"
                                                            id="shortnessOfBreath" />
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="text-left" style="font-size: 15px;font-weight: bolder">
                                                        Racing or irregular heart beat
                                                    </td>
                                                    <td class="text-center">
                                                        <input type="checkbox" class="deleteRowbyCheckbox"
                                                            name="racing_or_irregular_heartbeat"
                                                            id="racingOrIrregularHeartbeat" />
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="text-left" style="font-size: 15px;font-weight: bolder">
                                                        Swollen ankles
                                                    </td>
                                                    <td class="text-center">
                                                        <input type="checkbox" class="deleteRowbyCheckbox"
                                                            name="swollen_ankles" id="swollenAnkles" />
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="text-left" style="font-size: 15px;font-weight: bolder">
                                                        Chest pain or angina
                                                    </td>
                                                    <td class="text-center">
                                                        <input type="checkbox" class="deleteRowbyCheckbox"
                                                            name="chest_pain_or_angina" id="chestPainOrAngina" />
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="text-left" style="font-size: 15px;font-weight: bolder">
                                                        High blood pressure
                                                    </td>
                                                    <td class="text-center">
                                                        <input type="checkbox" class="deleteRowbyCheckbox"
                                                            name="high_blood_pressure" id="highBloodPressure" />
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="text-left" style="font-size: 15px;font-weight: bolder">
                                                        Bleeding disorders
                                                    </td>
                                                    <td class="text-center">
                                                        <input type="checkbox" class="deleteRowbyCheckbox"
                                                            name="bleeding_disorders" id="bleedingDisorders" />
                                                    </td>
                                                </tr>

                                            </tbody>
                                            <tfoot class="thead-dark">
                                                <th></th>
                                                <th></th>
                                            </tfoot>
                                        </table>
                                    </div>

                                    <div class="col-md-4">
                                        <table class="table table-striped table-hover table-bordered"
                                            style="border-collapse: separate;" id="myTable2">
                                            <thead class="thead-dark">
                                                <tr>
                                                    <th class="text-center" style="font-size: medium;font-weight: 600;">
                                                        GIT & LIVER</th>
                                                    <th class="text-center"><input type="checkbox"
                                                            style="background: white;" data-table="myTable2"
                                                            class="SelectAllRow" /></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td class="text-left" style="font-size: 15px;font-weight: bolder">
                                                        Hepatitis B or C
                                                    </td>
                                                    <td class="text-center">
                                                        <input type="checkbox" class="deleteRowbyCheckbox"
                                                            name="hepatitis_b_or_c" id="hepatitisBOrC" />
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="text-left" style="font-size: 15px;font-weight: bolder">
                                                        Reflux or heart burn
                                                    </td>
                                                    <td class="text-center">
                                                        <input type="checkbox" class="deleteRowbyCheckbox"
                                                            name="reflux_or_heart_burn" id="refluxOrHeartBurn" />
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="text-left" style="font-size: 15px;font-weight: bolder">
                                                        Indigestion
                                                    </td>
                                                    <td class="text-center">
                                                        <input type="checkbox" class="deleteRowbyCheckbox"
                                                            name="indigestion" id="indigestion" />
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="text-left" style="font-size: 15px;font-weight: bolder">
                                                        Nausea / Vomiting
                                                    </td>
                                                    <td class="text-center">
                                                        <input type="checkbox" class="deleteRowbyCheckbox"
                                                            name="nausea_or_vomiting" id="nauseaOrVomiting" />
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="text-left" style="font-size: 15px;font-weight: bolder">
                                                        Bowel Problems
                                                    </td>
                                                    <td class="text-center">
                                                        <input type="checkbox" class="deleteRowbyCheckbox"
                                                            name="bowel_problems" id="bowelProblems" />
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="text-left" style="font-size: 15px;font-weight: bolder">
                                                        Jaundice
                                                    </td>
                                                    <td class="text-center">
                                                        <input type="checkbox" class="deleteRowbyCheckbox"
                                                            name="jaundice" id="jaundice" />
                                                    </td>
                                                </tr>
                                            </tbody>
                                            <tfoot class="thead-dark">
                                                <th></th>
                                                <th></th>
                                            </tfoot>
                                        </table>
                                    </div>
                                    <div class="col-md-4">
                                        <table class="table table-striped table-hover table-bordered"
                                            style="border-collapse: separate;" id="myTable3">
                                            <thead class="thead-dark">
                                                <tr>
                                                    <th class="text-center" style="font-size: medium;font-weight: 600;">
                                                        GENITOURINARY</th>
                                                    <th class="text-center"><input type="checkbox"
                                                            style="background: white;" data-table="myTable3"
                                                            class="SelectAllRow" /></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td class="text-left" style="font-size: 15px;font-weight: bolder">
                                                        Kidney
                                                    </td>
                                                    <td class="text-center">
                                                        <input type="checkbox" class="deleteRowbyCheckbox" name="kidney"
                                                            id="kidney" />
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="text-left" style="font-size: 15px;font-weight: bolder">
                                                        Prostate
                                                    </td>
                                                    <td class="text-center">
                                                        <input type="checkbox" class="deleteRowbyCheckbox"
                                                            name="prostate" id="prostate" />
                                                    </td>
                                                </tr>
                                            </tbody>
                                            <tfoot class="thead-dark">
                                                <th></th>
                                                <th></th>
                                            </tfoot>
                                        </table>

                                        <table class="table table-striped table-hover table-bordered"
                                            style="border-collapse: separate;" id="myTable4">
                                            <thead class="thead-dark">
                                                <tr>
                                                    <th class="text-center" style="font-size: medium;font-weight: 600;">
                                                        OBSTRETRICS AND GYNAECOLOGY</th>
                                                    <th class="text-center"><input type="checkbox"
                                                            style="background: white;" data-table="myTable4"
                                                            class="SelectAllRow" /></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td class="text-left" style="font-size: 15px;font-weight: bolder">
                                                        Pregnancy
                                                    </td>
                                                    <td class="text-center">
                                                        <input type="checkbox" class="deleteRowbyCheckbox"
                                                            name="pregnancy" id="pregnancy" />
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="text-left" style="font-size: 15px;font-weight: bolder">
                                                        Nursing
                                                    </td>
                                                    <td class="text-center">
                                                        <input type="checkbox" class="deleteRowbyCheckbox" name="nursing"
                                                            id="nursing" />
                                                    </td>
                                                </tr>

                                            </tbody>
                                            <tfoot class="thead-dark">
                                                <th></th>
                                                <th></th>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4">
                                        <table class="table table-striped table-hover table-bordered"
                                            style="border-collapse: separate;" id="myTable5">
                                            <thead class="thead-dark">
                                                <tr>
                                                    <th class="text-center" style="font-size: medium;font-weight: 600;">
                                                        NEUROLOGICAL</th>
                                                    <th class="text-center"><input type="checkbox"
                                                            style="background: white;" data-table="myTable5"
                                                            class="SelectAllRow" /></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td class="text-left" style="font-size: 15px;font-weight: bolder">
                                                        Fainting or Dizzy
                                                    </td>
                                                    <td class="text-center">
                                                        <input type="checkbox" class="deleteRowbyCheckbox"
                                                            name="fainting_or_dizzy" id="faintingOrDizzy" />
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="text-left" style="font-size: 15px;font-weight: bolder">
                                                        Spells
                                                    </td>
                                                    <td class="text-center">
                                                        <input type="checkbox" class="deleteRowbyCheckbox" name="spells"
                                                            id="spells" />
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="text-left" style="font-size: 15px;font-weight: bolder">
                                                        Epilepsy or Seizures
                                                    </td>
                                                    <td class="text-center">
                                                        <input type="checkbox" class="deleteRowbyCheckbox"
                                                            name="epilepsy_or_seizures" id="epilepsyOrSeizures" />
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="text-left" style="font-size: 15px;font-weight: bolder">
                                                        Neuralgia
                                                    </td>
                                                    <td class="text-center">
                                                        <input type="checkbox" class="deleteRowbyCheckbox"
                                                            name="neuralgia" id="neuralgia" />
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="text-left" style="font-size: 15px;font-weight: bolder">
                                                        Stroke or TIA
                                                    </td>
                                                    <td class="text-center">
                                                        <input type="checkbox" class="deleteRowbyCheckbox"
                                                            name="stroke_or_tia" id="strokeOrTIA" />
                                                    </td>
                                                </tr>
                                            </tbody>
                                            <tfoot class="thead-dark">
                                                <th></th>
                                                <th></th>
                                            </tfoot>
                                        </table>
                                    </div>

                                    <div class="col-md-4">
                                        <table class="table table-striped table-hover table-bordered"
                                            style="border-collapse: separate;" id="myTable6">
                                            <thead class="thead-dark">
                                                <tr>
                                                    <th class="text-center" style="font-size: medium;font-weight: 600;">
                                                        RESPIRATORY SYSTEM</th>
                                                    <th class="text-center"><input type="checkbox"
                                                            style="background: white;" data-table="myTable6"
                                                            class="SelectAllRow" /></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td class="text-left" style="font-size: 15px;font-weight: bolder">
                                                        Coughing spells
                                                    </td>
                                                    <td class="text-center">
                                                        <input type="checkbox" class="deleteRowbyCheckbox"
                                                            name="coughing_spells" id="coughingSpells" />
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="text-left" style="font-size: 15px;font-weight: bolder">
                                                        Asthma
                                                    </td>
                                                    <td class="text-center">
                                                        <input type="checkbox" class="deleteRowbyCheckbox" name="asthma"
                                                            id="asthma" />
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="text-left" style="font-size: 15px;font-weight: bolder">
                                                        Tuberculosis
                                                    </td>
                                                    <td class="text-center">
                                                        <input type="checkbox" class="deleteRowbyCheckbox"
                                                            name="tuberculosis" id="tuberculosis" />
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="text-left" style="font-size: 15px;font-weight: bolder">
                                                        Chronic obstructive airway disease
                                                    </td>
                                                    <td class="text-center">
                                                        <input type="checkbox" class="deleteRowbyCheckbox"
                                                            name="chronic_obstructive_airway_disease"
                                                            id="chronicObstructiveAirwayDisease" />
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="text-left"
                                                        style="font-size: 15px;font-weight: bolder;padding: 27px;"></td>
                                                    <td class="text-center"></td>
                                                </tr>

                                            </tbody>
                                            <tfoot class="thead-dark">
                                                <th></th>
                                                <th></th>
                                            </tfoot>
                                        </table>
                                    </div>

                                    <div class="col-md-4">
                                        <table class="table table-striped table-hover table-bordered"
                                            style="border-collapse: separate;" id="myTable7">
                                            <thead class="thead-dark">
                                                <tr>
                                                    <th class="text-center" style="font-size: medium;font-weight: 600;">
                                                        HORMONAL</th>
                                                    <th class="text-center"><input type="checkbox"
                                                            style="background: white;" data-table="myTable7"
                                                            class="SelectAllRow" /></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td class="text-left" style="font-size: 15px;font-weight: bolder">
                                                        Diabetes
                                                    </td>
                                                    <td class="text-center">
                                                        <input type="checkbox" class="deleteRowbyCheckbox"
                                                            name="diabetes" id="diabetes" />
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="text-left" style="font-size: 15px;font-weight: bolder">
                                                        Thyroid Disorders
                                                    </td>
                                                    <td class="text-center">
                                                        <input type="checkbox" class="deleteRowbyCheckbox"
                                                            name="thyroid_disorders" id="thyroidDisorders" />
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="text-left" style="font-size: 15px;font-weight: bolder">
                                                        Adrenal Insufficiency
                                                    </td>
                                                    <td class="text-center">
                                                        <input type="checkbox" class="deleteRowbyCheckbox"
                                                            name="adrenal_insufficiency" id="adrenalInsufficiency" />
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="text-left" style="font-size: 15px;font-weight: bolder">
                                                        Others
                                                    </td>
                                                    <td class="text-center">
                                                        <input type="checkbox" class="deleteRowbyCheckbox" name="others"
                                                            id="others" />
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="text-left"
                                                        style="font-size: 15px;font-weight: bolder;padding: 27px;"></td>
                                                    <td class="text-center"></td>
                                                </tr>


                                            </tbody>
                                            <tfoot class="thead-dark">
                                                <th></th>
                                                <th></th>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12  exam-item">
                                        <div class="form-group">
                                            <label for="allergies" class="formbold-form-label">
                                                Allergies:
                                            </label>
                                            <input type="text" id="allergies" name="allergies" class="expened-text"
                                                placeholder="Enter any known allergies (e.g., medications, foods, etc.)">
                                            <small class="form-text text-muted">
                                                Please specify any known allergies to medications, foods, or other
                                                substances.
                                            </small>
                                        </div>
                                    </div>

                                    <div class="col-md-12  exam-item">
                                        <div class="form-group">
                                            <label for="hospitalization_details" class="formbold-form-label">
                                                Previous Hospitalization, Operations, and Blood Transfusions:
                                            </label>
                                            <textarea id="hospitalizationDetails" name="hospitalization_details" class="form-control" rows="4"
                                                placeholder="Provide details of any previous hospitalizations, surgeries, or blood transfusions"></textarea>
                                            <small class="form-text text-muted">
                                                Include details such as dates, reasons for hospitalization or operations,
                                                and
                                                transfusion history.
                                            </small>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-12 exam-item">
                                        <div class="form-group">
                                            <label for="medications" class="formbold-form-label">
                                                Prescription and Non-Prescription Medications:
                                                <span class="text-danger">*</span>
                                            </label>
                                            <input type="text" id="medications" name="medications"
                                                class="form-control"
                                                placeholder="Enter the name of medication(s) patient is currently taking">
                                            <small class="form-text text-muted">
                                                Please list all prescription and non-prescription medications, including
                                                dosage
                                                if possible.
                                            </small>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div align="right" class="mb-2">
                                            <button id="add_new_row" type="button" class="btn btn-primary submitted">
                                                <i class="fa fa-plus"></i> Add Row
                                            </button>

                                            <button type="button" id="deleteSelected"
                                                class="btn btn-dribbble submitted"><svg xmlns="http://www.w3.org/2000/svg"
                                                    style="margin-right: 3px;" width="16" height="16"
                                                    fill="currentColor" class="bi bi-trash" viewBox="0 0 16 16">
                                                    <path
                                                        d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5Zm2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5Zm3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0V6Z" />
                                                    <path
                                                        d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1v1ZM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4H4.118ZM2.5 3h11V2h-11v1Z" />
                                                </svg>Delete
                                            </button>
                                        </div>
                                        <table class="table table-striped table-hover table-bordered"
                                            style="border-collapse: separate;" id="myTable8">
                                            <thead class="thead-dark">
                                                <tr>
                                                    <th style="text-align:center;"> <input type="checkbox"
                                                            style="background: white;" data-table="myTable8"
                                                            class="SelectAllRow">
                                                    </th>
                                                    <th class="text-center" style="font-size: medium;font-weight: 600;">
                                                        Name of Drug</th>
                                                    <th class="text-center" style="font-size: medium;font-weight: 600;">
                                                        For What Condition</th>
                                                    <th class="text-center" style="font-size: medium;font-weight: 600;">
                                                        Dose and Frequency of Use</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                {{-- <tr class="no-data-row">
                                                <td colspan="4"
                                                    style="font-size: 14px;font-weight: 600;font-style: italic;"
                                                    class="text-center">No Data Found!</td>
                                            </tr> --}}
                                                {{-- <tr>
                                                <td class="text-center">
                                                    <input type="text" class="expened-text" name="name_of_drug[]" />
                                                </td>
                                                <td class="text-center">
                                                    <input type="text" class="expened-text"
                                                        name="for_what_condition[]" />
                                                </td>
                                                <td class="text-center">
                                                    <input type="text" class="expened-text"
                                                        name="dose_and_frequency_of_use[]" />
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="text-center">
                                                    <input type="text" class="expened-text" name="name_of_drug[]" />
                                                </td>
                                                <td class="text-center">
                                                    <input type="text" class="expened-text"
                                                        name="for_what_condition[]" />
                                                </td>
                                                <td class="text-center">
                                                    <input type="text" class="expened-text"
                                                        name="dose_and_frequency_of_use[]" />
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="text-center">
                                                    <input type="text" class="expened-text" name="name_of_drug[]" />
                                                </td>
                                                <td class="text-center">
                                                    <input type="text" class="expened-text"
                                                        name="for_what_condition[]" />
                                                </td>
                                                <td class="text-center">
                                                    <input type="text" class="expened-text"
                                                        name="dose_and_frequency_of_use[]" />
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="text-center">
                                                    <input type="text" class="expened-text" name="name_of_drug[]" />
                                                </td>
                                                <td class="text-center">
                                                    <input type="text" class="expened-text"
                                                        name="for_what_condition[]" />
                                                </td>
                                                <td class="text-center">
                                                    <input type="text" class="expened-text"
                                                        name="dose_and_frequency_of_use[]" />
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="text-center">
                                                    <input type="text" class="expened-text" name="name_of_drug[]" />
                                                </td>
                                                <td class="text-center">
                                                    <input type="text" class="expened-text"
                                                        name="for_what_condition[]" />
                                                </td>
                                                <td class="text-center">
                                                    <input type="text" class="expened-text"
                                                        name="dose_and_frequency_of_use[]" />
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="text-center">
                                                    <input type="text" class="expened-text" name="name_of_drug[]" />
                                                </td>
                                                <td class="text-center">
                                                    <input type="text" class="expened-text"
                                                        name="for_what_condition[]" />
                                                </td>
                                                <td class="text-center">
                                                    <input type="text" class="expened-text"
                                                        name="dose_and_frequency_of_use[]" />
                                                </td>
                                            </tr> --}}
                                            </tbody>
                                            <tfoot class="thead-dark">
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12  exam-item">
                                        <div class="form-group">
                                            <label for="familyMedicalHistory" class="formbold-form-label">
                                                Family (Medical) History:
                                                <span class="text-danger">*</span>
                                            </label>
                                            <textarea id="familyMedicalHistory" name="family_medical_history" class="form-control" rows="4"
                                                placeholder="Enter details about any medical conditions present in the patient's family, including conditions like diabetes, heart disease, cancer, etc."></textarea>
                                            <small class="form-text text-muted">
                                                Include information about any known medical conditions in the patient's
                                                family.
                                            </small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group text-center">
                                        <h3 class="formbold-form-heading">
                                            Habits
                                        </h3>
                                    </div>
                                </div>
                                <div class="row">
                                    <!-- First Column: Left side (Gutka, Smoking, etc.) -->
                                    <div class="col-md-6">
                                        <!-- Gutka -->
                                        <div class="exam-item">
                                            <label for="gutka" class="formbold-form-label">Gutka</label>
                                            <div class="d-flex align-items-center">
                                                <input type="text" class="form-control exam-input"
                                                    name="gutka_duration" placeholder="Duration (e.g., 5 years)"
                                                    maxlength="50">
                                                <input type="text" class="form-control exam-input ml-3"
                                                    name="gutka_frequency" placeholder="Frequency (e.g., 3 times/day)"
                                                    maxlength="50">
                                            </div>
                                        </div>

                                        <!-- Smoking -->
                                        <div class="exam-item">
                                            <label for="smoking" class="formbold-form-label">Smoking</label>
                                            <div class="d-flex align-items-center">
                                                <input type="text" class="form-control exam-input"
                                                    name="smoking_duration" placeholder="Duration (e.g., 5 years)"
                                                    maxlength="50">
                                                <input type="text" class="form-control exam-input ml-3"
                                                    name="smoking_frequency"
                                                    placeholder="Frequency (e.g., 10 cigarettes/day)" maxlength="50">
                                            </div>
                                        </div>

                                        <!-- Tobacco -->
                                        <div class="exam-item">
                                            <label for="tobacco" class="formbold-form-label">Tobacco</label>
                                            <div class="d-flex align-items-center">
                                                <input type="text" class="form-control exam-input"
                                                    name="tobacco_duration" placeholder="Duration (e.g., 3 years)"
                                                    maxlength="50">
                                                <input type="text" class="form-control exam-input ml-3"
                                                    name="tobacco_frequency" placeholder="Frequency (e.g., 5 times/week)"
                                                    maxlength="50">
                                            </div>
                                        </div>


                                    </div>


                                    <!-- Second Column: Right side (Chalia, Naswar, Alcohol) -->
                                    <div class="col-md-6">
                                        <!-- Chalia -->
                                        <div class="exam-item">
                                            <label for="chalia" class="formbold-form-label">Chalia</label>
                                            <div class="d-flex align-items-center">
                                                <input type="text" class="form-control exam-input"
                                                    name="chalia_duration" placeholder="Duration (e.g., 4 years)"
                                                    maxlength="50">
                                                <input type="text" class="form-control exam-input ml-3"
                                                    name="chalia_frequency" placeholder="Frequency (e.g., 1 time/day)"
                                                    maxlength="50">
                                            </div>
                                        </div>

                                        <!-- Naswar -->
                                        <div class="exam-item">
                                            <label for="naswar" class="formbold-form-label">Naswar</label>
                                            <div class="d-flex align-items-center">
                                                <input type="text" class="form-control exam-input"
                                                    name="naswar_duration" placeholder="Duration (e.g., 2 years)"
                                                    maxlength="50">
                                                <input type="text" class="form-control exam-input ml-3"
                                                    name="naswar_frequency" placeholder="Frequency (e.g., 4 times/day)"
                                                    maxlength="50">
                                            </div>
                                        </div>

                                        <!-- Alcohol -->
                                        <div class="exam-item">
                                            <label for="alcohol" class="formbold-form-label">Alcohol</label>
                                            <div class="d-flex align-items-center">
                                                <input type="text" class="form-control exam-input"
                                                    name="alcohol_duration" placeholder="Duration (e.g., 3 years)"
                                                    maxlength="50">
                                                <input type="text" class="form-control exam-input ml-3"
                                                    name="alcohol_frequency" placeholder="Frequency (e.g., 5 times/week)"
                                                    maxlength="50">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="container-sm" style="justify-items: center">
                                    <!-- Pan -->

                                    <div class="col-md-8">
                                        <div class="exam-item">
                                            <label for="pan" class="formbold-form-label">Pan</label>
                                            <div class="d-flex align-items-center">
                                                <input type="text" class="form-control exam-input" name="pan_duration"
                                                    placeholder="Duration (e.g., 10 years)" maxlength="50">
                                                <input type="text" class="form-control exam-input ml-3"
                                                    name="pan_frequency" placeholder="Frequency (e.g., 2 times/day)"
                                                    maxlength="50">
                                            </div>
                                        </div>
                                    </div>
                                </div>



                            </section>
                            <h6>Dental Evaluation & Referrals</h6>
                            <section>


                                <div class="row m-t-30">
                                    <div class="col-md-12">
                                        <div class="form-group text-center">
                                            <h3 class="formbold-form-heading">General Physical Exam (For All Patients)</h3>
                                        </div>
                                    </div>
                                    <!-- General Physical Exam Fields -->
                                    <div class="col-md-3">
                                        <!-- Pulse -->
                                        <div class="exam-item">
                                            <label for="pulse" class="formbold-form-label">Pulse</label>
                                            <input type="text" class="form-control exam-input" id="pulse"
                                                name="pulse" placeholder="Enter Pulse (e.g., 80 bpm)">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <!-- Blood Pressure (B.P.) -->
                                        <div class="exam-item">
                                            <label for="bp" class="formbold-form-label">Blood Pressure
                                                (B.P.)</label>
                                            <input type="text" class="form-control exam-input" id="bp"
                                                name="bp" placeholder="Enter BP (e.g., 120/80 mmHg)">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <!-- Respiratory Rate -->
                                        <div class="exam-item">
                                            <label for="respiratory_rate" class="formbold-form-label">Respiratory
                                                Rate</label>
                                            <input type="text" class="form-control exam-input" id="respiratory_rate"
                                                name="respiratory_rate"
                                                placeholder="Enter Respiratory Rate (e.g., 16 breaths/min)">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <!-- Temperature -->
                                        <div class="exam-item">
                                            <label for="temp" class="formbold-form-label">Temperature</label>
                                            <input type="text" class="form-control exam-input" id="temp"
                                                name="temperature" placeholder="Enter Temperature (e.g., 37°C)">
                                        </div>
                                    </div>
                                </div>



                                <div class="col-md-12 m-t-30">
                                    <div class="form-group text-center">
                                        <h3 class="formbold-form-heading">Intra Oral Exam</h3>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group text-center">
                                            <h4 class="formbold-side-heading">Soft Tissue Examination</h4>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group text-center">
                                            <h4 class="formbold-side-heading">Description</h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="container-fluid" style="margin-bottom: 60px;">
                                    <!-- Oral Submucous Fibrosis -->
                                    <div class="row mb-3 exam-item">
                                        <!-- Label Section -->
                                        <div class="col-md-3">
                                            <label for="osf" class="formbold-form-label"
                                                title="Check if applicable">Oral Submucous Fibrosis:</label>
                                        </div>

                                        <!-- Checkbox Section -->
                                        <div class="col-md-3 d-flex justify-content-center align-items-center">
                                            <input type="checkbox" class="form-control"
                                                name="oral_submucous_fibrosis_flag" title="Mark if applicable">
                                        </div>

                                        <!-- Input Section -->
                                        <div class="col-md-6">
                                            <input type="text" class="form-control exam-input" id="osf"
                                                name="osf_description" placeholder="Enter details (e.g., mild, severe)"
                                                title="Provide a description if applicable">
                                        </div>
                                    </div>

                                    <!-- Oral Ulceration -->
                                    <div class="row mb-3 exam-item">
                                        <!-- Label Section -->
                                        <div class="col-md-3">
                                            <label for="oral_ulceration" class="formbold-form-label"
                                                title="Check if applicable">Oral Ulceration:</label>
                                        </div>

                                        <!-- Checkbox Section -->
                                        <div class="col-md-3 d-flex justify-content-center align-items-center">
                                            <input type="checkbox" class="form-control" name="oral_ulceration_flag"
                                                title="Mark if applicable">
                                        </div>

                                        <!-- Input Section -->
                                        <div class="col-md-6">
                                            <input type="text" class="form-control exam-input" id="oral_ulceration"
                                                name="ou_description" placeholder="Enter details (e.g., recurrent, mild)"
                                                title="Provide a description if applicable">
                                        </div>
                                    </div>

                                    <!-- White Patches -->
                                    <div class="row mb-3 exam-item">
                                        <!-- Label Section -->
                                        <div class="col-md-3">
                                            <label for="white_patches" class="formbold-form-label"
                                                title="Check if applicable">White Patches:</label>
                                        </div>

                                        <!-- Checkbox Section -->
                                        <div class="col-md-3 d-flex justify-content-center align-items-center">
                                            <input type="checkbox" class="form-control" name="white_patches_flag"
                                                title="Mark if applicable">
                                        </div>

                                        <!-- Input Section -->
                                        <div class="col-md-6">
                                            <input type="text" class="form-control exam-input" id="white_patches"
                                                name="wp_description" placeholder="Enter details (e.g., size, location)"
                                                title="Provide a description if applicable">
                                        </div>
                                    </div>
                                </div>

                                <div class="row custom-form-row">
                                    <!-- Name Field -->
                                    <div class="col-md-8 exam-item">
                                        <div class="form-group">
                                            <label for="name" class="formbold-form-label">Name :</label>
                                            <input type="text" id="name" name="name"
                                                class="form-control custom-input" placeholder="Enter your name">
                                            <small class="form-text text-muted">Please provide the full name.</small>
                                        </div>
                                    </div>

                                    <div class="col-md-4 exam-item">
                                        <div class="form-group">
                                            <label for="reg-no" class="formbold-form-label">Reg. No. :</label>
                                            <input type="text" id="reg-no" name="reg_no"
                                                class="form-control custom-input" placeholder="Enter Reg. No.">
                                            <small class="form-text text-muted">Registration number as per records.</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group text-center">
                                        <h3 class="formbold-form-heading">Dental Examination</h3>
                                    </div>
                                </div>
                                <div class="table-container container-fluid" style="padding-bottom: 45px;">
                                    <div class="code-list">
                                        <ul>
                                            <li><span class="code-item"><strong>O</strong> = Occlusal</span></li>
                                            <li><span class="code-item"><strong>D</strong> = Distal</span></li>
                                            <li><span class="code-item"><strong>M</strong> = Mesial</span></li>
                                            <li><span class="code-item"><strong>B</strong> = Buccal</span></li>
                                            <li><span class="code-item"><strong>L</strong> = Lingual</span></li>
                                            <li><span class="code-item"><strong>MO</strong> = Mesio Occlusal</span></li>
                                            <li><span class="code-item"><strong>DO</strong> = Disto Occlusal</span></li>
                                            <li><span class="code-item"><strong>MOD</strong> = Mesio Occlusal
                                                    Distal</span>
                                            </li>
                                            <li><span class="code-item"><strong>RC</strong> = Rampant Caries</span></li>
                                            <li><span class="code-item"><strong>P</strong> = Prosthesis</span></li>
                                            <li><span class="code-item"><strong>BDR</strong> = Broken Down Root</span>
                                            </li>
                                            <li><span class="code-item"><strong>GC</strong> = Grossly Carious</span></li>
                                            <li><span class="code-item"><strong>X</strong> = Missing Teeth</span></li>
                                            <li><span class="code-item"><strong>R</strong> = Retained Teeth</span></li>
                                        </ul>
                                    </div>

                                    <div class="table-row">
                                        <div class="table-right">
                                            <table class="table-right">
                                                <tbody>
                                                    <tr>
                                                        <td style="font-size: 16px;font-weight: 500;">Restoration</td>
                                                        <td><input type="text" class="input-field"
                                                                name="restoration_18" id="capitalized-input"
                                                                placeholder="Enter Restoration Code" />
                                                        </td>
                                                        <td><input type="text" class="input-field"
                                                                name="restoration_17" id="capitalized-input"
                                                                placeholder="Enter Restoration Code" />
                                                        </td>
                                                        <td><input type="text" class="input-field"
                                                                name="restoration_16" id="capitalized-input"
                                                                placeholder="Enter Restoration Code" />
                                                        </td>
                                                        <td><input type="text" class="input-field"
                                                                name="restoration_15" id="capitalized-input"
                                                                placeholder="Enter Restoration Code" />
                                                        </td>
                                                        <td><input type="text" class="input-field"
                                                                name="restoration_14" id="capitalized-input"
                                                                placeholder="Enter Restoration Code" />
                                                        </td>
                                                        <td><input type="text" class="input-field"
                                                                name="restoration_13" id="capitalized-input"
                                                                placeholder="Enter Restoration Code" />
                                                        </td>
                                                        <td><input type="text" class="input-field"
                                                                name="restoration_12" id="capitalized-input"
                                                                placeholder="Enter Restoration Code" />
                                                        </td>
                                                        <td><input type="text" class="input-field"
                                                                name="restoration_11" id="capitalized-input"
                                                                placeholder="Enter Restoration Code" />
                                                        </td>
                                                        <td><input type="text" class="input-field"
                                                                name="restoration_21" id="capitalized-input"
                                                                placeholder="Enter Restoration Code" />
                                                        </td>
                                                        <td><input type="text" class="input-field"
                                                                name="restoration_22" id="capitalized-input"
                                                                placeholder="Enter Restoration Code" />
                                                        </td>
                                                        <td><input type="text" class="input-field"
                                                                name="restoration_23" id="capitalized-input"
                                                                placeholder="Enter Restoration Code" />
                                                        </td>
                                                        <td><input type="text" class="input-field"
                                                                name="restoration_24" id="capitalized-input"
                                                                placeholder="Enter Restoration Code" />
                                                        </td>
                                                        <td><input type="text" class="input-field"
                                                                name="restoration_25" id="capitalized-input"
                                                                placeholder="Enter Restoration Code" />
                                                        </td>
                                                        <td><input type="text" class="input-field"
                                                                name="restoration_26" id="capitalized-input"
                                                                placeholder="Enter Restoration Code" />
                                                        </td>
                                                        <td><input type="text" class="input-field"
                                                                name="restoration_27" id="capitalized-input"
                                                                placeholder="Enter Restoration Code" />
                                                        </td>
                                                        <td><input type="text" class="input-field"
                                                                name="restoration_28" id="capitalized-input"
                                                                placeholder="Enter Restoration Code" />
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td style="font-size: 16px;font-weight: 500;">Dental Decay</td>
                                                        <td><input type="text" class="input-field"
                                                                name="dental_decay_18" id="capitalized-input"
                                                                placeholder="Enter Decay Code" /></td>
                                                        <td><input type="text" class="input-field"
                                                                name="dental_decay_17" id="capitalized-input"
                                                                placeholder="Enter Decay Code" /></td>
                                                        <td><input type="text" class="input-field"
                                                                name="dental_decay_16" id="capitalized-input"
                                                                placeholder="Enter Decay Code" /></td>
                                                        <td><input type="text" class="input-field"
                                                                name="dental_decay_15" id="capitalized-input"
                                                                placeholder="Enter Decay Code" />
                                                        </td>
                                                        <td><input type="text" class="input-field"
                                                                name="dental_decay_14" id="capitalized-input"
                                                                placeholder="Enter Decay Code" /></td>
                                                        <td><input type="text" class="input-field"
                                                                name="dental_decay_13" id="capitalized-input"
                                                                placeholder="Enter Decay Code" /></td>
                                                        <td><input type="text" class="input-field"
                                                                name="dental_decay_12" id="capitalized-input"
                                                                placeholder="Enter Decay Code" /></td>
                                                        <td><input type="text" class="input-field"
                                                                name="dental_decay_11" id="capitalized-input"
                                                                placeholder="Enter Decay Code" /></td>
                                                        <td><input type="text" class="input-field"
                                                                name="dental_decay_21" id="capitalized-input"
                                                                placeholder="Enter Decay Code" /></td>
                                                        <td><input type="text" class="input-field"
                                                                name="dental_decay_22" id="capitalized-input"
                                                                placeholder="Enter Decay Code" /></td>
                                                        <td><input type="text" class="input-field"
                                                                name="dental_decay_23" id="capitalized-input"
                                                                placeholder="Enter Decay Code" /></td>
                                                        <td><input type="text" class="input-field"
                                                                name="dental_decay_24" id="capitalized-input"
                                                                placeholder="Enter Decay Code" /></td>
                                                        <td><input type="text" class="input-field"
                                                                name="dental_decay_25" id="capitalized-input"
                                                                placeholder="Enter Decay Code" /></td>
                                                        <td><input type="text" class="input-field"
                                                                name="dental_decay_26" id="capitalized-input"
                                                                placeholder="Enter Decay Code" />
                                                        </td>
                                                        <td><input type="text" class="input-field"
                                                                name="dental_decay_27" id="capitalized-input"
                                                                placeholder="Enter Decay Code" /></td>
                                                        <td><input type="text" class="input-field"
                                                                name="dental_decay_28" id="capitalized-input"
                                                                placeholder="Enter Decay Code" /></td>
                                                    </tr>
                                                    <tr>
                                                    <tr>
                                                        <td rowspan="2" style="font-size: 16px; font-weight: 500;">
                                                            Tooth No.
                                                        </td>
                                                        <td>18</td>
                                                        <td>17</td>
                                                        <td>16</td>
                                                        <td>15</td>
                                                        <td>14</td>
                                                        <td>13</td>
                                                        <td>12</td>
                                                        <td>11</td>
                                                        <td>21</td>
                                                        <td>22</td>
                                                        <td>23</td>
                                                        <td>24</td>
                                                        <td>25</td>
                                                        <td>26</td>
                                                        <td>27</td>
                                                        <td>28</td>
                                                    </tr>
                                                    <tr>
                                                        <td>48</td>
                                                        <td>47</td>
                                                        <td>46</td>
                                                        <td>45</td>
                                                        <td>44</td>
                                                        <td>43</td>
                                                        <td>42</td>
                                                        <td>41</td>
                                                        <td>31</td>
                                                        <td>32</td>
                                                        <td>33</td>
                                                        <td>34</td>
                                                        <td>35</td>
                                                        <td>36</td>
                                                        <td>37</td>
                                                        <td>38</td>
                                                    </tr>
                                                    </tr>
                                                    <tr>
                                                        <td style="font-size: 16px; font-weight: 500;">Dental Decay</td>
                                                        <td><input type="text" class="input-field"
                                                                id="capitalized-input" name="dental_decay_48"
                                                                placeholder="Enter Decay Code" />
                                                        </td>
                                                        <td><input type="text" class="input-field"
                                                                id="capitalized-input" name="dental_decay_47"
                                                                placeholder="Enter Decay Code" />
                                                        </td>
                                                        <td><input type="text" class="input-field"
                                                                id="capitalized-input" name="dental_decay_46"
                                                                placeholder="Enter Decay Code" />
                                                        </td>
                                                        <td><input type="text" class="input-field"
                                                                id="capitalized-input" name="dental_decay_45"
                                                                placeholder="Enter Decay Code" />
                                                        </td>
                                                        <td><input type="text" class="input-field"
                                                                id="capitalized-input" id="capitalized-input"
                                                                name="dental_decay_44" placeholder="Enter Decay Code" />
                                                        </td>
                                                        <td><input type="text" class="input-field"
                                                                id="capitalized-input" name="dental_decay_43"
                                                                placeholder="Enter Decay Code" />
                                                        </td>
                                                        <td><input type="text" class="input-field"
                                                                id="capitalized-input" name="dental_decay_42"
                                                                placeholder="Enter Decay Code" />
                                                        </td>
                                                        <td><input type="text" class="input-field"
                                                                id="capitalized-input" name="dental_decay_41"
                                                                placeholder="Enter Decay Code" />
                                                        </td>
                                                        <td><input type="text" class="input-field"
                                                                id="capitalized-input" name="dental_decay_31"
                                                                placeholder="Enter Decay Code" />
                                                        </td>
                                                        <td><input type="text" class="input-field"
                                                                id="capitalized-input" name="dental_decay_32"
                                                                placeholder="Enter Decay Code" />
                                                        </td>
                                                        <td><input type="text" class="input-field"
                                                                id="capitalized-input" name="dental_decay_33"
                                                                placeholder="Enter Decay Code" />
                                                        </td>
                                                        <td><input type="text" class="input-field"
                                                                id="capitalized-input" name="dental_decay_34"
                                                                placeholder="Enter Decay Code" />
                                                        </td>
                                                        <td><input type="text" class="input-field"
                                                                id="capitalized-input" name="dental_decay_35"
                                                                placeholder="Enter Decay Code" />
                                                        </td>
                                                        <td><input type="text" class="input-field"
                                                                id="capitalized-input" name="dental_decay_36"
                                                                placeholder="Enter Decay Code" />
                                                        </td>
                                                        <td><input type="text" class="input-field"
                                                                id="capitalized-input" name="dental_decay_37"
                                                                placeholder="Enter Decay Code" />
                                                        </td>
                                                        <td><input type="text" class="input-field"
                                                                id="capitalized-input" name="dental_decay_38"
                                                                placeholder="Enter Decay Code" />
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td style="font-size: 16px; font-weight: 500;">Restoration</td>
                                                        <td><input type="text" class="input-field"
                                                                id="capitalized-input" name="restoration_48"
                                                                placeholder="Enter Restoration Code" /></td>
                                                        <td><input type="text" class="input-field"
                                                                id="capitalized-input" name="restoration_47"
                                                                placeholder="Enter Restoration Code" /></td>
                                                        <td><input type="text" class="input-field"
                                                                id="capitalized-input" name="restoration_46"
                                                                placeholder="Enter Restoration Code" /></td>
                                                        <td><input type="text" class="input-field"
                                                                id="capitalized-input" name="restoration_45"
                                                                placeholder="Enter Restoration Code" /></td>
                                                        <td><input type="text" class="input-field"
                                                                id="capitalized-input" name="restoration_44"
                                                                placeholder="Enter Restoration Code" /></td>
                                                        <td><input type="text" class="input-field"
                                                                id="capitalized-input" name="restoration_43"
                                                                placeholder="Enter Restoration Code" /></td>
                                                        <td><input type="text" class="input-field"
                                                                id="capitalized-input" name="restoration_42"
                                                                placeholder="Enter Restoration Code" /></td>
                                                        <td><input type="text" class="input-field"
                                                                id="capitalized-input" name="restoration_41"
                                                                placeholder="Enter Restoration Code" /></td>
                                                        <td><input type="text" class="input-field"
                                                                id="capitalized-input" name="restoration_31"
                                                                placeholder="Enter Restoration Code" /></td>
                                                        <td><input type="text" class="input-field"
                                                                id="capitalized-input" name="restoration_32"
                                                                placeholder="Enter Restoration Code" /></td>
                                                        <td><input type="text" class="input-field"
                                                                id="capitalized-input" name="restoration_33"
                                                                placeholder="Enter Restoration Code" /></td>
                                                        <td><input type="text" class="input-field"
                                                                id="capitalized-input" name="restoration_34"
                                                                placeholder="Enter Restoration Code" /></td>
                                                        <td><input type="text" class="input-field"
                                                                id="capitalized-input" name="restoration_35"
                                                                placeholder="Enter Restoration Code" /></td>
                                                        <td><input type="text" class="input-field"
                                                                id="capitalized-input" name="restoration_36"
                                                                placeholder="Enter Restoration Code" /></td>
                                                        <td><input type="text" class="input-field"
                                                                id="capitalized-input" name="restoration_37"
                                                                placeholder="Enter Restoration Code" /></td>
                                                        <td><input type="text" class="input-field"
                                                                id="capitalized-input" name="restoration_38"
                                                                placeholder="Enter Restoration Code" /></td>
                                                    </tr>


                                                </tbody>
                                            </table>
                                        </div>

                                    </div>
                                    <div class="container-sm m-t-25">
                                        <table class="table-left">
                                            <tbody>
                                                <tr>
                                                    <td style="font-size: 16px; font-weight: 500;">Restoration</td>
                                                    <td><input type="text" class="input-field"
                                                            name="restoration_55" id="capitalized-input"
                                                            placeholder="Enter Restoration Code" />
                                                    </td>
                                                    <td><input type="text" class="input-field"
                                                            name="restoration_54" id="capitalized-input"
                                                            placeholder="Enter Restoration Code" />
                                                    </td>
                                                    <td><input type="text" class="input-field"
                                                            name="restoration_53" id="capitalized-input"
                                                            placeholder="Enter Restoration Code" />
                                                    </td>
                                                    <td><input type="text" class="input-field"
                                                            name="restoration_52" id="capitalized-input"
                                                            placeholder="Enter Restoration Code" />
                                                    </td>
                                                    <td><input type="text" class="input-field"
                                                            name="restoration_51" id="capitalized-input"
                                                            placeholder="Enter Restoration Code" />
                                                    </td>
                                                    <td><input type="text" class="input-field"
                                                            name="restoration_61" id="capitalized-input"
                                                            placeholder="Enter Restoration Code" />
                                                    </td>
                                                    <td><input type="text" class="input-field"
                                                            name="restoration_62" id="capitalized-input"
                                                            placeholder="Enter Restoration Code" />
                                                    </td>
                                                    <td><input type="text" class="input-field"
                                                            name="restoration_63" id="capitalized-input"
                                                            placeholder="Enter Restoration Code" />
                                                    </td>
                                                    <td><input type="text" class="input-field"
                                                            name="restoration_64" id="capitalized-input"
                                                            placeholder="Enter Restoration Code" />
                                                    </td>
                                                    <td><input type="text" class="input-field"
                                                            name="restoration_65" id="capitalized-input"
                                                            placeholder="Enter Restoration Code" />
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="font-size: 16px; font-weight: 500;">Dental Decay</td>
                                                    <td><input type="text" class="input-field"
                                                            name="dental_decay_55" id="capitalized-input"
                                                            placeholder="Enter Decay Code" /></td>
                                                    <td><input type="text" class="input-field"
                                                            name="dental_decay_54" id="capitalized-input"
                                                            placeholder="Enter Decay Code" /></td>
                                                    <td><input type="text" class="input-field"
                                                            name="dental_decay_53" id="capitalized-input"
                                                            placeholder="Enter Decay Code" /></td>
                                                    <td><input type="text" class="input-field"
                                                            name="dental_decay_52" id="capitalized-input"
                                                            placeholder="Enter Decay Code" /></td>
                                                    <td><input type="text" class="input-field"
                                                            name="dental_decay_51" id="capitalized-input"
                                                            placeholder="Enter Decay Code" /></td>
                                                    <td><input type="text" class="input-field"
                                                            name="dental_decay_61" id="capitalized-input"
                                                            placeholder="Enter Decay Code" /></td>
                                                    <td><input type="text" class="input-field"
                                                            name="dental_decay_62" id="capitalized-input"
                                                            placeholder="Enter Decay Code" /></td>
                                                    <td><input type="text" class="input-field"
                                                            name="dental_decay_63" id="capitalized-input"
                                                            placeholder="Enter Decay Code" /></td>
                                                    <td><input type="text" class="input-field"
                                                            name="dental_decay_64" id="capitalized-input"
                                                            placeholder="Enter Decay Code" /></td>
                                                    <td><input type="text" class="input-field"
                                                            name="dental_decay_65" id="capitalized-input"
                                                            placeholder="Enter Decay Code" /></td>
                                                </tr>

                                                <tr>
                                                <tr>
                                                    <td rowspan="2" style="font-size: 16px; font-weight: 500;">
                                                        Tooth No.
                                                    </td>
                                                    <td>55</td>
                                                    <td>54</td>
                                                    <td>53</td>
                                                    <td>52</td>
                                                    <td>51</td>
                                                    <td>61</td>
                                                    <td>62</td>
                                                    <td>63</td>
                                                    <td>64</td>
                                                    <td>65</td>
                                                </tr>
                                                <tr>
                                                    <td>85</td>
                                                    <td>84</td>
                                                    <td>83</td>
                                                    <td>82</td>
                                                    <td>81</td>
                                                    <td>71</td>
                                                    <td>72</td>
                                                    <td>73</td>
                                                    <td>74</td>
                                                    <td>75</td>
                                                </tr>
                                                </tr>
                                                <tr>
                                                    <td style="font-size: 16px; font-weight: 500;">Dental Decay</td>
                                                    <td><input type="text" class="input-field"
                                                            name="dental_decay_85" id="capitalized-input"
                                                            placeholder="Enter Decay Code" /></td>
                                                    <td><input type="text" class="input-field"
                                                            name="dental_decay_84" id="capitalized-input"
                                                            placeholder="Enter Decay Code" /></td>
                                                    <td><input type="text" class="input-field"
                                                            name="dental_decay_83" id="capitalized-input"
                                                            placeholder="Enter Decay Code" /></td>
                                                    <td><input type="text" class="input-field"
                                                            name="dental_decay_82" id="capitalized-input"
                                                            placeholder="Enter Decay Code" /></td>
                                                    <td><input type="text" class="input-field"
                                                            name="dental_decay_81" id="capitalized-input"
                                                            placeholder="Enter Decay Code" /></td>
                                                    <td><input type="text" class="input-field"
                                                            name="dental_decay_71" id="capitalized-input"
                                                            placeholder="Enter Decay Code" /></td>
                                                    <td><input type="text" class="input-field"
                                                            name="dental_decay_72" id="capitalized-input"
                                                            placeholder="Enter Decay Code" /></td>
                                                    <td><input type="text" class="input-field"
                                                            name="dental_decay_73" id="capitalized-input"
                                                            placeholder="Enter Decay Code" /></td>
                                                    <td><input type="text" class="input-field"
                                                            name="dental_decay_74" id="capitalized-input"
                                                            placeholder="Enter Decay Code" /></td>
                                                    <td><input type="text" class="input-field"
                                                            name="dental_decay_75" id="capitalized-input"
                                                            placeholder="Enter Decay Code" /></td>
                                                </tr>
                                                <tr>
                                                    <td style="font-size: 16px; font-weight: 500;">Restoration</td>
                                                    <td><input type="text" class="input-field"
                                                            name="restoration_85" id="capitalized-input"
                                                            placeholder="Enter Restoration Code" />
                                                    </td>
                                                    <td><input type="text" class="input-field"
                                                            name="restoration_84" id="capitalized-input"
                                                            placeholder="Enter Restoration Code" />
                                                    </td>
                                                    <td><input type="text" class="input-field"
                                                            name="restoration_83" id="capitalized-input"
                                                            placeholder="Enter Restoration Code" />
                                                    </td>
                                                    <td><input type="text" class="input-field"
                                                            name="restoration_82" id="capitalized-input"
                                                            placeholder="Enter Restoration Code" />
                                                    </td>
                                                    <td><input type="text" class="input-field"
                                                            name="restoration_81" id="capitalized-input"
                                                            placeholder="Enter Restoration Code" />
                                                    </td>
                                                    <td><input type="text" class="input-field"
                                                            name="restoration_71" id="capitalized-input"
                                                            placeholder="Enter Restoration Code" />
                                                    </td>
                                                    <td><input type="text" class="input-field"
                                                            name="restoration_72" id="capitalized-input"
                                                            placeholder="Enter Restoration Code" />
                                                    </td>
                                                    <td><input type="text" class="input-field"
                                                            name="restoration_73" id="capitalized-input"
                                                            placeholder="Enter Restoration Code" />
                                                    </td>
                                                    <td><input type="text" class="input-field"
                                                            name="restoration_74" id="capitalized-input"
                                                            placeholder="Enter Restoration Code" />
                                                    </td>
                                                    <td><input type="text" class="input-field"
                                                            name="restoration_75" id="capitalized-input"
                                                            placeholder="Enter Restoration Code" />
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                <div class="col-md-12 m-t-30">
                                    <div class="form-group text-center">
                                        <h3 class="formbold-form-heading">Periodontal Status</h3>
                                    </div>
                                </div>
                                <div class="table-container container-fluid" style="padding-bottom: 45px;">
                                    <div class="col-md-12">
                                        <div class="form-group text-left">
                                            <h3 class="formbold-form-heading">CPITN</h3>
                                        </div>
                                    </div>
                                    <div class="code-list" style="justify-self: center;">
                                        <ul>
                                            <li><span class="code-item"><strong>0</strong> = Healty</span></li>
                                            <li><span class="code-item"><strong>1</strong> = Bleeding</span></li>
                                            <li><span class="code-item"><strong>2</strong> = Calculus</span></li>
                                            <li><span class="code-item"><strong>3</strong> = Black Band Partially
                                                    Visible</span></li>
                                            <li><span class="code-item"><strong>4</strong> = Black Band not Visible</span>
                                            </li>
                                            <li><span class="code-item"><strong>X</strong> = Excluded Sextant</span></li>
                                        </ul>
                                    </div>
                                    <div class=""style="text-align: center;">
                                        <div class="table-cptin">
                                            <table id="table-five" class="table-cptin">
                                                <thead>
                                                    <tr>
                                                        <th style="font-weight: 700;">17/16</th>
                                                        <th style="font-weight: 700;">11</th>
                                                        <th style="font-weight: 700;">26/27</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td><input type="text" id="custom-input"
                                                                class="input-field" name="cpitn_17_16"
                                                                placeholder="Enter Code" /></td>
                                                        <td><input type="text" id="custom-input"
                                                                class="input-field" name="cpitn_11"
                                                                placeholder="Enter Code" /></td>
                                                        <td><input type="text" id="custom-input"
                                                                class="input-field" name="cpitn_26_27"
                                                                placeholder="Enter Code" /></td>
                                                    </tr>
                                                    <tr>
                                                        <td><input type="text" id="custom-input"
                                                                class="input-field" name="cpitn_47_46"
                                                                placeholder="Enter Code" /></td>
                                                        <td><input type="text" id="custom-input"
                                                                class="input-field" name="cpitn_31"
                                                                placeholder="Enter Code" /></td>
                                                        <td><input type="text" id="custom-input"
                                                                class="input-field" name="cpitn_36_37"
                                                                placeholder="Enter Code" /></td>
                                                    </tr>
                                                </tbody>
                                                <tfoot>
                                                    <th style="font-weight: 700;">47/46</th>
                                                    <th style="font-weight: 700;">31</th>
                                                    <th style="font-weight: 700;">36/37</th>
                                                </tfoot>
                                            </table>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-12 m-t-30 m-b-35">
                                    <div class="form-group text-center">
                                        <h3 class="formbold-form-heading">Referrals</h3>
                                    </div>
                                </div>
                                <div class="container-fluid" style="margin-bottom: 60px;">
                                    <div class="row mb-3">
                                        <div class="col-md-6 exam-item d-flex align-items-center">
                                            <label for="restorative_flag" class="formbold-form-label me-2"
                                                title="Check if applicable">
                                                Restorative:
                                            </label>
                                            <input type="checkbox" id="restorative_flag" style="margin-left: 30px;"
                                                class="form-control" name="restorative_flag"
                                                title="Mark if applicable">
                                        </div>

                                        <div class="col-md-6 exam-item d-flex align-items-center">
                                            <label for="oral_surgery_flag" class="formbold-form-label me-2"
                                                title="Check if applicable">
                                                Oral Surgery:
                                            </label>
                                            <input type="checkbox" id="oral_surgery_flag" class="form-control"
                                                style="position: absolute;margin-left: 53px;" name="oral_surgery_flag"
                                                title="Mark if applicable">
                                        </div>

                                        <div class="col-md-6 exam-item d-flex align-items-center">
                                            <label for="crown_bridge_flag" class="formbold-form-label me-2"
                                                title="Check if applicable">
                                                Crown Bridge:
                                            </label>
                                            <input type="checkbox" id="crown_bridge_flag" class="form-control"
                                                style="position: absolute;margin-left: 53px;" name="crown_bridge_flag"
                                                title="Mark if applicable">
                                        </div>

                                        <div class="col-md-6 exam-item d-flex align-items-center">
                                            <label for="periodontology_flag" class="formbold-form-label me-2"
                                                title="Check if applicable">
                                                Periodontology:
                                            </label>
                                            <input type="checkbox" id="periodontology_flag" class="form-control"
                                                name="periodontology_flag" title="Mark if applicable">
                                        </div>

                                        <div class="col-md-6 exam-item d-flex align-items-center">
                                            <label for="prosthodontic_flag" class="formbold-form-label me-2"
                                                title="Check if applicable">
                                                Prosthodontics:
                                            </label>
                                            <input type="checkbox" style="margin-left: 1px;" id="prosthodontic_flag"
                                                class="form-control" name="prosthodontic_flag"
                                                title="Mark if applicable">
                                        </div>

                                        <div class="col-md-6 exam-item d-flex align-items-center">
                                            <label for="orthodontics_flag" class="formbold-form-label me-2"
                                                title="Check if applicable">
                                                Orthodontics:
                                            </label>
                                            <input type="checkbox" id="orthodontics_flag" class="form-control"
                                                style="margin-left: 17px;" name="orthodontics_flag"
                                                title="Mark if applicable">
                                        </div>

                                    </div>
                                </div>
                            </section>
                        @endif
                        {{-- <button type="submit" id="save" class="btn btn-primary">Submit</button> --}}
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('script')
    <script src="{{ asset('public/assets/node_modules/wizard/jquery.steps.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/wizard/jquery.validate.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/sweetalert2/dist/sweetalert2.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/dropify/dist/js/dropify.min.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.inputmask/5.0.8/jquery.inputmask.min.js"></script>
    <script src="{{ asset('public/assets/node_modules/inputmask/dist/min/jquery.inputmask.bundle.min.js') }}"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://unpkg.com/imask"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/clockpicker/0.0.7/bootstrap-clockpicker.min.js"></script>
    <!-- Add this in <head> -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <script>
        $(document).ready(function() {
            function debounce(func, delay) {
                let debounceTimer;
                return function() {
                    const context = this;
                    const args = arguments;
                    clearTimeout(debounceTimer);
                    debounceTimer = setTimeout(() => func.apply(context, args), delay);
                };
            }

            function checkDuplicateDataPatient() {
                var cnic = $('#cnic').val().trim().replace(/-/g, '');

                if (cnic === "") {
                    return;
                }

                $.ajax({
                    url: "/check-patientduplicationdata",
                    method: "POST",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        cnic_no: cnic
                    },
                    success: function(response) {
                        if (response.duplicate_error) {
                            // $('.appoint-btn').prop('disabled', true);
                            $('.actions.clearfix').css('display', 'none').hide();


                            Swal.fire({
                                icon: 'error',
                                title: 'Duplicate CNIC!',
                                text: 'This patient is already exists in the system.',
                                confirmButtonText: 'OK'
                            });

                        } else {
                            // $('.appoint-btn').prop('disabled', false);
                            $('.actions.clearfix').removeClass('d-none').show();

                        }
                    },
                    error: function(xhr) {
                        console.error('Error:', xhr.responseText);
                    }
                });

            }

            // Attach event to CNIC input
            $('#cnic').on('keyup', debounce(checkDuplicateDataPatient, 300));
        });
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var today = new Date();
            var formattedDate = String(today.getDate()).padStart(2, '0') + '-' +
                String(today.getMonth() + 1).padStart(2, '0') + '-' +
                today.getFullYear();
            document.getElementById('dp').value = formattedDate;

            const genderSelect = document.getElementById('gender');
            const maritalStatusSelect = document.getElementById('maritalStatus');
            const fatherNameDiv = document.getElementById('fatherName');
            const husbandNameDiv = document.getElementById('husbandName');
            const noOfChildDiv = document.getElementById('no_Of_Child');

            function toggleFields() {
                const gender = genderSelect.value;
                const maritalStatus = maritalStatusSelect.value;
                fatherNameDiv.style.display = 'block';

                if (gender === 'Female' && maritalStatus === 'Married') {
                    husbandNameDiv.style.display = 'block';
                    fatherNameDiv.style.display = 'none';
                } else {
                    husbandNameDiv.style.display = 'none';
                    fatherNameDiv.style.display = 'block';
                }

                if (['Married', 'Divorced', 'Widow'].includes(maritalStatus)) {
                    noOfChildDiv.style.display = 'block';
                } else {
                    noOfChildDiv.style.display = 'none';
                }
            }

            genderSelect.addEventListener('change', toggleFields);
            maritalStatusSelect.addEventListener('change', toggleFields);

            toggleFields();
            window.toggleFields = toggleFields;

            const noOfChildrenInput = document.getElementById('noOfChildren');
            const age = document.getElementById('Age');

            noOfChildrenInput.addEventListener('input', function() {
                if (this.value < 0) {
                    this.value = '';
                }
            });

            age.addEventListener('input', function() {
                if (this.value < 0) {
                    this.value = '';
                }
            });

            var patientInput = document.getElementById('patientNo');
            var contactInput = document.getElementById('contactNo');

            var maskOptions = {
                mask: '+92 000 0000000',
                lazy: false,
                placeholderChar: '_'
            };

            IMask(contactInput, maskOptions);
            IMask(patientInput, maskOptions);

            var cnicInput = document.getElementById('cnic');

            var maskOptions = {
                mask: '00000-0000000-0',
                lazy: false,
                placeholderChar: '_'
            };

            IMask(cnicInput, maskOptions);

        });

        // $('#patient_profile').on('submit', function(e) {
        //     $('input[type="checkbox"][name]').each(function() {
        //         if ($(this).is(':checked')) {
        //             $(this).val(1);
        //         } else {
        //             $('<input>')
        //                 .attr({
        //                     type: 'hidden',
        //                     name: $(this).attr('name'),
        //                     value: 0
        //                 })
        //                 .appendTo('#patient_profile');
        //         }
        //     });
        // });


        $(document).ready(function() {


            // $('.actions.clearfix').css('display', 'none');
            addNewRow();

            function updateTime() {
                var karachiTime = new Date().toLocaleString("en-US", {
                    timeZone: "Asia/Karachi"
                });
                var currentHour = new Date(karachiTime).getHours().toString().padStart(2, '0');
                var currentMinute = new Date(karachiTime).getMinutes().toString().padStart(2, '0');
                var currentTime = currentHour + ':' + currentMinute;

                $('#time').val(currentTime);

                $('#time').clockpicker({
                    donetext: 'Done',
                    autoclose: true,
                    afterShow: function(input, instance) {
                        var disabledTime = '16:00';

                        var clock = instance.popover.find('.clockpicker-plate');

                        var clockElement = clock.find('[data-time="' + disabledTime + '"]');

                        if (clockElement.length) {
                            clockElement.remove();
                        }
                    }
                });
            }
            var doc = @json($doc);
            var departments = @json($departments);

            updateTime();

            setInterval(updateTime, 30000);

            $(document).on('select2:select', '#department', function() {

                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
                console.log($(this).val());
                $.ajax({
                    type: "POST",
                    url: '{{ route('get-doctor-for-dental-patient') }}',
                    data: {
                        'department_id': $(this).val()
                    },
                    success: function(response) {
                        var html = response;
                        console.log(html);
                        $(document).find("#doctor_id").empty();
                        $(document).find("#doctor_id").append(
                            "<option value=''>------ Select Doctor ------</option>");

                        console.log(response.response.data.length, 'looo');
                        if (response.response.data.length > 0) {
                            $.each(response.response.data, function(i, v) {
                                $(document).find("#doctor_id").append(
                                    "<option value='" + v.emp_id + "'>" + v
                                    .emp_name + "</option>");
                            });
                        } else {

                            Swal.fire({
                                title: 'No Doctors Found',
                                text: 'No doctors available for the selected department.',
                                icon: 'warning',
                                confirmButtonText: 'OK'
                            });

                            let doctorDropdown = $("#doctor_id").empty().append(
                                "<option value=''>------ Select Doctor ------</option>");

                            $.each(doc, (i, v) => {
                                doctorDropdown.append(
                                    `<option value='${v.emp_id}'>${v.emp_name}</option>`
                                );
                            });

                            // $(document).find('#doctor_id').select2().next().hide();
                            // if ($('.doctor-label').parent().find('.doctor_id').length === 0) {
                            //     $('.doctor-label').parent().append(
                            //         '<input type="text" name="doctor_id" placeholder="Enter Doctor Name" id="doctor_name" class="form-control doctor_id">'
                            //         );
                            // }
                            // $(document).find('#doctor_id').prop("disabled", true);

                        }
                    }
                });

            });


            $('#patientSelect').select2({
                placeholder: 'Search for a patient',
                ajax: {
                    url: '/get-patients/for_dentalpatient',
                    type: 'GET',
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        return {
                            q: params.term
                        };
                    },
                    processResults: function(data) {
                        return {
                            results: data.map(patient => ({
                                id: patient.record_no,
                                text: `${patient.patient_name} (${patient.record_no})`
                            }))
                        };
                    },
                    cache: true,
                    error: function(xhr, status, error) {
                        console.error('Error fetching patients:', error);
                    }
                },
                minimumInputLength: 3
            });

            function showError(message) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: message,
                    showConfirmButton: true
                });
            }

            function setSelectedOption(selectId, value) {
                const $select = $(`#${selectId}`);

                if ($select.find(`option[value="${value}"]`).length) {
                    // If the option already exists, select it
                    $select.val(value).trigger('change');
                } else {
                    console.warn(`Value "${value}" not found in #${selectId}`);
                }
            }

            function setSelectedOption1(selectId, value) {
                const $select = $(`#${selectId}`);

                if ($select.find(`option[value="${value}"]`).length) {
                    // If the option already exists, select it
                    $select.val(value).select2().trigger('change');
                } else {
                    console.warn(`Value "${value}" not found in #${selectId}`);
                }
            }


            function formatPhoneNumber(phoneNumber) {
                if (!phoneNumber) return '';

                let cleaned = phoneNumber.toString().replace(/\D/g, '');

                if (cleaned.length === 11 && cleaned.startsWith('03')) {
                    return `+92 ${cleaned.slice(1, 4)} ${cleaned.slice(4)}`;
                }
                return phoneNumber;
            }

            function resetPatientForm() {
                let dpIdValue = $('#dp').length ? $('#dp').val().trim() : '';
                let recordNoValue = $('#recordNo').length ? $('#recordNo').val().trim() : '';


                if (dpIdValue !== '' || recordNoValue !== '') {
                    $('input[type="text"], input[type="number"], input[type="tel"], input[type="email"]')
                        .not('#dp, #recordNo')
                        .val('');
                    $('#dob_date').val('');
                    $('textarea').val('');
                }
                $('input[type="checkbox"]').each(function() {
                    $(this).prop('checked', false).trigger('change');
                    console.log($(this).attr('id'), "unchecked:", $(this).prop('checked'));
                });

                $('select').prop('selectedIndex', 0);
                $('.select2').val(null).trigger('change');

                $('.error-message').text('').hide();

                $('#revertButton').addClass('d-none').hide();

                $("#doctor_id").html("<option value=''>------ Select Doctor ------</option>");
                $("#department").html("<option value=''>------ Select Department ------</option>");

                if (Array.isArray(departments) && departments.length) {
                    $.each(departments, (i, v) => {
                        $("#department").append(
                            `<option value='${v.department_id}'>${v.department_name}</option>`);
                    });
                }
                $('#myTable8 tbody').empty();

                $('#searchButton').removeClass('d-none').show();
                $('.appoint-btn').text('Save');
                toggleFields();
                addNewRow();

            }
            window.resetPatientForm = resetPatientForm;
            window.addNewRow = addNewRow;
            var rowCount = 0;

            function updateRowCount() {
                rowCount = $('#myTable8 tbody tr').length;
                // console.log("Updated row count: ", rowCount);
                return rowCount;
            }

            $('#searchButton').click(function() {
                var patientId = $('[name="pat_id"]').val();
                if (patientId.trim() === '') {
                    console.warn("Patient ID is empty.");
                    return;
                }

                $('#searchButton span').text('Searching...').prop('disable', true);

                $.ajax({
                    url: "{{ route('search-appointment') }}",
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        pat_id: patientId
                    },
                    success: function(data) {
                        resetPatientForm();
                        $('#searchButton span').text('Search').prop('disable', false);

                        if (data.status === 200) {
                            console.log(data);
                            var appointmentData = data.appointmentData;
                            $("#doctor_id").html(data.doctorDropdown);
                            $('#patientId').val(appointmentData.record_no);
                            $('#dppFlag').val(appointmentData.dpp_flag);
                            $('#oldNo').val(appointmentData.old_no ? appointmentData.old_no :
                                '');
                            if (appointmentData.patient_name) {
                                $('#patientName').val(appointmentData.patient_name);
                            }
                            if (appointmentData.gender === 'Female' && appointmentData
                                .marital_status === 'Married') {
                                $('[name="husband_name"]').val(appointmentData.husband_name);
                            } else {
                                $('#father').val(appointmentData.father_name);
                            }
                            if (appointmentData.gender) {
                                setSelectedOption('gender', appointmentData.gender);
                            }
                            if (appointmentData.shift) {
                                setSelectedOption('shift', appointmentData.shift);
                            }
                            if (appointmentData.rate_type) {
                                setSelectedOption('rate_type', appointmentData.rate_type);
                            }
                            if (appointmentData.marital_status) {
                                setSelectedOption('maritalStatus', appointmentData
                                    .marital_status);
                            }
                            if (appointmentData.marital_status === 'Married') {
                                $('#noOfChildren').val(appointmentData.no_of_children || '');
                            } else {
                                $('#noOfChildren').val('');
                            }
                            setSelectedOption('ageUnit', appointmentData.age_unit);
                            setSelectedOption('educationalStatus', appointmentData
                                .educational_status);

                            setTimeout(() => {
                                setSelectedOption1('department', appointmentData
                                    .department_id);
                            }, 100);

                            $('#dob_date').val(appointmentData.dob ? moment(appointmentData.dob,
                                'MM/DD/YYYY').format('YYYY-MM-DD') : '');
                            $('#patientNo').val(formatPhoneNumber(appointmentData
                                .patient_cell_no || ''));
                            $('#contactNo').val(formatPhoneNumber(appointmentData.contact_no ||
                                ''));


                            if (appointmentData.cnic_no) {
                                var formattedCnic = appointmentData.cnic_no.replace(
                                    /^(\d{5})(\d{7})(\d{1})$/, '$1-$2-$3');
                                $('#cnic').val(formattedCnic);
                            }

                            $('#Age').val(appointmentData.age || '');
                            $('#occupation').val(appointmentData.occupation || '');
                            $('#referredBy').val(appointmentData.referred_by || '');

                            $('#address').val(appointmentData.address || '');
                            $('#presentingComplaints').val(appointmentData
                                .presenting_complaints || '');

                            const checkboxMappings = [{
                                    table: '#myTable1',
                                    mappings: [{
                                            id: 'shortnessOfBreath',
                                            key: 'shortness_of_breath'
                                        },
                                        {
                                            id: 'racingOrIrregularHeartbeat',
                                            key: 'racing_or_irregular_heartbeat'
                                        },
                                        {
                                            id: 'swollenAnkles',
                                            key: 'swollen_ankles'
                                        },
                                        {
                                            id: 'chestPainOrAngina',
                                            key: 'chest_pain_or_angina'
                                        },
                                        {
                                            id: 'highBloodPressure',
                                            key: 'high_blood_pressure'
                                        },
                                        {
                                            id: 'bleedingDisorders',
                                            key: 'bleeding_disorders'
                                        }
                                    ]
                                },
                                {
                                    table: '#myTable2',
                                    mappings: [{
                                            id: 'hepatitisBOrC',
                                            key: 'hepatitis_b_or_c'
                                        },
                                        {
                                            id: 'refluxOrHeartBurn',
                                            key: 'reflux_or_heart_burn'
                                        },
                                        {
                                            id: 'indigestion',
                                            key: 'indigestion'
                                        },
                                        {
                                            id: 'nauseaOrVomiting',
                                            key: 'nausea_or_vomiting'
                                        },
                                        {
                                            id: 'bowelProblems',
                                            key: 'bowel_problems'
                                        },
                                        {
                                            id: 'jaundice',
                                            key: 'jaundice'
                                        }
                                    ]
                                },
                                {
                                    table: '#myTable3',
                                    mappings: [{
                                            id: 'kidney',
                                            key: 'kidney'
                                        },
                                        {
                                            id: 'prostate',
                                            key: 'prostate'
                                        }
                                    ]
                                },
                                {
                                    table: '#myTable4',
                                    mappings: [{
                                            id: 'pregnancy',
                                            key: 'pregnancy'
                                        },
                                        {
                                            id: 'nursing',
                                            key: 'nursing'
                                        }
                                    ]
                                },
                                {
                                    table: '#myTable5',
                                    mappings: [{
                                            id: 'faintingOrDizzy',
                                            key: 'fainting_or_dizzy'
                                        },
                                        {
                                            id: 'spells',
                                            key: 'spells'
                                        },
                                        {
                                            id: 'epilepsyOrSeizures',
                                            key: 'epilepsy_or_seizures'
                                        },
                                        {
                                            id: 'neuralgia',
                                            key: 'neuralgia'
                                        },
                                        {
                                            id: 'strokeOrTIA',
                                            key: 'stroke_or_tia'
                                        }
                                    ]
                                },
                                {
                                    table: '#myTable6',
                                    mappings: [{
                                            id: 'coughingSpells',
                                            key: 'coughing_spells'
                                        },
                                        {
                                            id: 'asthma',
                                            key: 'asthma'
                                        },
                                        {
                                            id: 'tuberculosis',
                                            key: 'tuberculosis'
                                        },
                                        {
                                            id: 'chronicObstructiveAirwayDisease',
                                            key: 'chronic_obstructive_airway_disease'
                                        }
                                    ]
                                },
                                {
                                    table: '#myTable7',
                                    mappings: [{
                                            id: 'diabetes',
                                            key: 'diabetes'
                                        },
                                        {
                                            id: 'thyroidDisorders',
                                            key: 'thyroid_disorders'
                                        },
                                        {
                                            id: 'adrenalInsufficiency',
                                            key: 'adrenal_insufficiency'
                                        },
                                        {
                                            id: 'others',
                                            key: 'others'
                                        }
                                    ]
                                }
                            ];

                            checkboxMappings.forEach(mapping => {
                                mapping.mappings.forEach(item => {
                                    const checkboxSelector =
                                        `${mapping.table} tbody #${item.id}`;
                                    const isChecked = appointmentData[item
                                        .key] == 1;
                                    $(checkboxSelector).prop('checked',
                                        isChecked);
                                });
                            });


                            $('#allergies').val(appointmentData.allergies);
                            $('#hospitalizationDetails').val(appointmentData
                                .hospitalization_details);
                            $('#medications').val(appointmentData.medications);
                            $('#familyMedicalHistory').val(appointmentData
                                .family_medical_history);

                            const inputFields = [{
                                    name: 'gutka_duration',
                                    key: 'gutka_duration'
                                },
                                {
                                    name: 'gutka_frequency',
                                    key: 'gutka_frequency'
                                },
                                {
                                    name: 'chalia_duration',
                                    key: 'chalia_duration'
                                },
                                {
                                    name: 'chalia_frequency',
                                    key: 'chalia_frequency'
                                },
                                {
                                    name: 'smoking_duration',
                                    key: 'smoking_duration'
                                },
                                {
                                    name: 'smoking_frequency',
                                    key: 'smoking_frequency'
                                },
                                {
                                    name: 'naswar_duration',
                                    key: 'naswar_duration'
                                },
                                {
                                    name: 'naswar_frequency',
                                    key: 'naswar_frequency'
                                },
                                {
                                    name: 'tobacco_duration',
                                    key: 'tobacco_duration'
                                },
                                {
                                    name: 'tobacco_frequency',
                                    key: 'tobacco_frequency'
                                },
                                {
                                    name: 'alcohol_duration',
                                    key: 'alcohol_duration'
                                },
                                {
                                    name: 'alcohol_frequency',
                                    key: 'alcohol_frequency'
                                },
                                {
                                    name: 'pan_duration',
                                    key: 'pan_duration'
                                },
                                {
                                    name: 'pan_frequency',
                                    key: 'pan_frequency'
                                }
                            ];

                            inputFields.forEach(field => {
                                $('[name="' + field.name + '"]').val(appointmentData[
                                    field.key]);
                            });


                            $('[name="pulse"]').val(appointmentData.pulse);
                            $('[name="bp"]').val(appointmentData.bp);
                            $('[name="respiratory_rate"]').val(appointmentData
                                .respiratory_rate);
                            $('[name="temperature"]').val(appointmentData.temperature);

                            $('[name="oral_submucous_fibrosis_flag"]').prop('checked',
                                appointmentData.oral_submucous_fibrosis_flag == 1);
                            $('[name="oral_ulceration_flag"]').prop('checked', appointmentData
                                .oral_ulceration_flag == 1);
                            $('[name="white_patches_flag"]').prop('checked', appointmentData
                                .white_patches_flag == 1);
                            $('[name="osf_description"]').val(appointmentData.osf_description);
                            $('[name="ou_description"]').val(appointmentData.ou_description);
                            $('[name="wp_description"]').val(appointmentData.wp_description);

                            $('[name="name"]').val(appointmentData.name);
                            $('[name="reg_no"]').val(appointmentData.reg_no);

                            const rightTeethNumbers = [
                                '18', '17', '16', '15', '14', '13', '12', '11', '21', '22',
                                '23', '24', '25', '26', '27', '28',
                                '48', '47', '46', '45', '44', '43', '42', '41', '31', '32',
                                '33', '34', '35', '36', '37', '38'
                            ];

                            const leftTeethNumbers = [
                                '55', '54', '53', '52', '51', '61', '62', '63', '64', '65',
                                '85', '84', '83', '82', '81', '71', '72', '73', '74', '75'
                            ];

                            const updateTeethData = (teethNumbers, tableSelector) => {
                                teethNumbers.forEach(num => {
                                    const restorationValue = appointmentData[
                                        `restoration_${num}`] || '';
                                    const decayValue = appointmentData[
                                        `dental_decay_${num}`] || '';

                                    $(`${tableSelector} tbody [name="restoration_${num}"]`)
                                        .val(restorationValue);
                                    $(`${tableSelector} tbody [name="dental_decay_${num}"]`)
                                        .val(decayValue);
                                });
                            };

                            updateTeethData(rightTeethNumbers, '.table-right');

                            updateTeethData(leftTeethNumbers, '.table-left');
                            const tableDataMapping = [{
                                    inputName: 'cpitn_17_16',
                                    dataKey: 'cpitn_17_16'
                                },
                                {
                                    inputName: 'cpitn_11',
                                    dataKey: 'cpitn_11'
                                },
                                {
                                    inputName: 'cpitn_26_27',
                                    dataKey: 'cpitn_26_27'
                                },
                                {
                                    inputName: 'cpitn_47_46',
                                    dataKey: 'cpitn_47_46'
                                },
                                {
                                    inputName: 'cpitn_31',
                                    dataKey: 'cpitn_31'
                                },
                                {
                                    inputName: 'cpitn_36_37',
                                    dataKey: 'cpitn_36_37'
                                }
                            ];

                            tableDataMapping.forEach(item => {
                                const value = appointmentData[item.dataKey] || '';
                                $(`table#table-five [name="${item.inputName}"]`).val(
                                    value);
                            });

                            const checkboxMapping = [{
                                    checkboxId: 'restorative_flag',
                                    dataKey: 'restorative_flag'
                                },
                                {
                                    checkboxId: 'oral_surgery_flag',
                                    dataKey: 'oral_surgery_flag'
                                },
                                {
                                    checkboxId: 'crown_bridge_flag',
                                    dataKey: 'crown_bridge_flag'
                                },
                                {
                                    checkboxId: 'periodontology_flag',
                                    dataKey: 'periodontology_flag'
                                },
                                {
                                    checkboxId: 'prosthodontic_flag',
                                    dataKey: 'prosthodontic_flag'
                                },
                                {
                                    checkboxId: 'orthodontics_flag',
                                    dataKey: 'orthodontics_flag'
                                }
                            ];

                            checkboxMapping.forEach(item => {
                                const isChecked = appointmentData[item.dataKey] === '1';
                                $(`#${item.checkboxId}`).prop('checked', isChecked);
                            });


                            if (appointmentData.health_condition && appointmentData
                                .health_condition.length > 0) {
                                $('#myTable8 tbody').empty();

                                appointmentData.health_condition.forEach(function(condition,
                                    index) {
                                    var newRow = `
            <tr data-id="${condition.id || ''}">
                <td class="text-center">
                    <input type="checkbox" style="background: white;" class="deleteRowbyCheckbox" data-index="${index}">
                </td>
                <td class="text-center">
                    <input type="text" class="expened-text" name="health_condition[${index}][id]" value="${condition.id || ''}" />
                    <input type="text" class="expened-text" name="health_condition[${index}][name_of_drug]" value="${condition.name_of_drug}" placeholder="Name of Drug" />
                </td>
                <td class="text-center">
                    <input type="text" class="expened-text" name="health_condition[${index}][for_what_condition]" value="${condition.for_what_condition}" placeholder="For What Condition" />
                </td>
                <td class="text-center">
                    <input type="text" class="expened-text" name="health_condition[${index}][dose_and_frequency_of_use]" value="${condition.dose_and_frequency_of_use}" placeholder="Dose & Frequency of Use" />
                </td>
            </tr>`;
                                    $('#myTable8 tbody').append(newRow);
                                });
                            }


                            updateRowCount();

                            $('#revertButton').removeClass('d-none').show();
                            $('#searchButton').addClass('d-none').hide();
                            $('.appoint-btn').text('Update');
                            toggleFields();

                        } else {
                            Swal.fire({
                                title: "Oops!",
                                text: "Patient Not Found!",
                                icon: "error",
                            });

                            $('#revertButton').addClass('d-none').hide();
                            $('.appoint-btn').text('Save');
                            $('#searchButton').removeClass('d-none').show();
                        }
                    },
                    error: function() {
                        $('#searchButton').prop('disabled', true).addClass('errorbtn');
                        $('#searchButton span').text('Error');

                        Swal.fire({
                            title: "Error!",
                            text: "There was an issue with the request. Please try again.",
                            icon: "error",
                        });

                        setTimeout(function() {
                            $('#searchButton').prop('disabled', false).removeClass(
                                'errorbtn');
                            $('#searchButton span').text('Search');
                        }, 6000);

                        $('#revertButton').addClass('d-none').hide();
                        $('#searchButton').removeClass('d-none').show();
                        $('.appoint-btn').text('Save');

                    }
                });
            });


            $('#revertButton').click(function() {
                resetPatientForm();
                Swal.fire("Cleared!", "All fields have been reset.", "success");
            });

            let rowIndex = 0;

            function addNewRow() {
                var rowIndex = rowCount;

                try {
                    var newRow = `
                    <tr>
                        <td class="text-center">
                            <input type="checkbox" style="background: white;" class="deleteRowbyCheckbox">
                        </td>
                        <td class="text-center">
                            <input type="text" class="expened-text" name="health_condition[${rowIndex}][name_of_drug]" placeholder="Name of Drug" />
                        </td>
                        <td class="text-center">
                            <input type="text" class="expened-text" name="health_condition[${rowIndex}][for_what_condition]" placeholder="For What Condition" />
                        </td>
                        <td class="text-center">
                            <input type="text" class="expened-text" name="health_condition[${rowIndex}][dose_and_frequency_of_use]" placeholder="Dose & Frequency of Use" />
                        </td>
                    </tr>`;

                    $('#myTable8 tbody').append(newRow);
                    rowIndex++;
                    updateRowCount();

                } catch (error) {
                    console.error('Error adding new row:', error);
                }
            }
            $('#add_new_row').click(function() {
                addNewRow();
            });

        });

        $(document).on('input', '.table-left #capitalized-input, .table-right #capitalized-input', function() {
            this.value = this.value.toUpperCase().replace(/[^A-Z]/g, '');
        });

        $(document).on('input', '.table-cptin #custom-input', function() {
            this.value = this.value.toUpperCase().replace(/[^01234X]/g, '');
        });

        $(function() {
            $('.SelectAllRow').change(function() {
                const tableId = $(this).data('table');

                $(`#${tableId} .deleteRowbyCheckbox`).prop('checked', $(this).prop('checked'));
            });

            $('.deleteRowbyCheckbox').change(function() {
                const tableId = $(this).closest('table').attr('id');
                const allChecked = $(`#${tableId} .deleteRowbyCheckbox`).length === $(
                    `#${tableId} .deleteRowbyCheckbox:checked`).length;

                $(`#${tableId} .SelectAllRow`).prop('checked', allChecked);
            });
            $('#deleteSelected').on('click', function() {
                const selectedRows = $('.deleteRowbyCheckbox:checked');

                selectedRows.closest('tr').remove();

                $('#SelectAllRow').prop('checked', false);

                const tableRows = $('#myTable8 tbody tr');
                if (tableRows.length === 0) {
                    addNewRow();
                }

            });


        });


        var form = $(".validation-wizard").show();
        var savedSteps = {};
        var sectionDataModified = {};

        function savePatientData(isFinalSubmit = false, stepIndex = null, callback) {
            if (stepIndex !== null && savedSteps[stepIndex]) {
                if (callback) callback(true);
                return;
            }


            var formData = new FormData($("#patient_profile")[0]);
            formData.append("_token", "{{ csrf_token() }}");
            var url = "{{ route('dental-patient-medical-history-post') }}";

            $.ajax({
                type: "POST",
                enctype: 'multipart/form-data',
                url: url,
                data: formData,
                processData: false,
                contentType: false,
                beforeSend: function() {
                    $('.loader').show();
                    $('.actions.clearfix').hide();
                },
                complete: function() {
                    $('.loader').hide();
                    $('.actions.clearfix').show();
                },
                success: function(data) {
                    if (!data.status) {
                        var string = Array.isArray(data.message) ? data.message.join('\n') : data.message;
                        Swal.fire('Error', string, "error");
                        if (callback) callback(false);
                        $('.actions.clearfix').show();

                    } else {
                        Swal.fire('Operation Successful', data.message, "success").then(() => {
                            if (isFinalSubmit) {
                                location.reload();
                                $('.actions.clearfix').hide();

                            } else {
                                // Set the patient_id in the #patientId input field when the data is saved
                                if (data.patient_id) {
                                    $('#patientId').val(data.patient_id);
                                }
                            }
                        });

                        if (stepIndex !== null) {
                            savedSteps[stepIndex] = true;
                        }

                        if (callback) callback(true);
                    }
                },
                error: function(xhr) {
                    console.log(xhr.responseText);
                    Swal.fire('Error', 'Something went wrong!', "error");
                    if (callback) callback(false);
                    $('.actions.clearfix').show();

                }
            });
        }

        $(".validation-wizard").steps({
            headerTag: "h6",
            bodyTag: "section",
            transitionEffect: "fade",
            titleTemplate: '<span class="step">#index#</span> #title#',
            labels: {
                finish: "Submit"
            },
            onStepChanging: function(event, currentIndex, newIndex) {
                var deferred = $.Deferred();

                if (newIndex < currentIndex) {
                    return true;
                }

                if (sectionDataModified[currentIndex]) {
                    savedSteps[currentIndex] = false;
                    sectionDataModified[currentIndex] =
                        false;
                }

                savePatientData(false, currentIndex, function(success) {
                    if (success) {
                        deferred.resolve();
                    } else {
                        deferred.reject();
                    }
                });

                return deferred.promise();
            },
            onFinishing: function(event, currentIndex) {
                return form.validate().settings.ignore = ":disabled", form.valid();
            },
            onFinished: function(event, currentIndex) {
                savePatientData(true);
            }
        });

        $(".validation-wizard").validate({
            ignore: "input[type=hidden]",
            errorClass: "text-danger",
            successClass: "text-success",
            highlight: function(element, errorClass) {
                $(element).removeClass(errorClass);
            },
            unhighlight: function(element, errorClass) {
                $(element).removeClass(errorClass);
            },
            errorPlacement: function(error, element) {
                error.insertAfter(element);
            },
            rules: {
                email: {
                    email: true
                }
            }
        });

        $(".validation-wizard input, .validation-wizard select, .validation-wizard textarea, .validation-wizard .select2")
            .on("change", function() {
                var sectionIndex = $(".validation-wizard").steps("getCurrentIndex");
                sectionDataModified[sectionIndex] = true;
            });

        $(".validation-wizard .select2").on("select2:select", function() {
            var sectionIndex = $(".validation-wizard").steps("getCurrentIndex");
            sectionDataModified[sectionIndex] = true;
        });
    </script>
@endsection
