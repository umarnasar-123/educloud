@extends('layout.main')
@section('title', 'EVENT NOTIFICATION')
@section('main')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <style>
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

        .select-text {
            min-width: 1500px;
            min-height: 20px;
            display: block;
            width: 100%;
            padding: 0.375rem 0.75rem;
            font-size: 1rem;
            line-height: 1.5;
            color: #495057;
            background-color: #fff;
            background-clip: padding-box;
            border: 1px solid #ced4da;
            /* border-radius: 0.25rem; */
            transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
        }

        .select-text:focus {
            border-color: #80bdff;
            outline: 0;
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
        }

        .form-group {
            margin-bottom: 20px;
        }

        .input-group .input-group-text {
            background-color: #f1f1f1;
            border-right: none;
            border-radius: 0.25rem 0 0 0.25rem;
            padding: 10px 15px;
            font-size: 16px;
        }

        #employee-select {
            border-top-left-radius: 0;
            border-bottom-left-radius: 0;
            padding: 10px 15px;
            font-size: 16px;
            height: 50px;
        }

        .select2-container--default .select2-selection--multiple {
            border-color: #ced4da;
            border-radius: 0.25rem;
            padding: 8px;
            height: 50px;
        }

        .select2-container--default .select2-selection--multiple .select2-selection__choice {
            background-color: #17a2b8;
            border: none;
            color: #fff;
            padding: 5px 10px;
            margin: 2px;
        }

        .select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
            color: #fff;
            margin-left: 5px;
        }

        .select2-dropdown {
            border-color: #ced4da;
            border-radius: 0.25rem;
        }

        .text-danger i {
            margin-right: 5px;
            color: #dc3545;
        }

        li.select2-selection__choice {
            display: none;
        }

        .select2 {
            border: 2px solid #80bdff !important;
            border-collapse: 5px !important;
            border-radius: 6px !important;
        }

        .selected-institutes-container {
            margin-top: 15px;
            padding: 10px;
            border: 1px solid #ced4da;
            border-radius: 5px;
            background-color: #f8f9fa;
            max-height: 300px;
            overflow-y: auto;
            transition: max-height 0.3s ease;
        }

        .selected-institutes-item {
            background-color: #608bd8;
            color: #fff;
            padding: 8px 12px;
            margin: 5px 0;
            border-radius: 4px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .selected-employees-container {
            margin-top: 15px;
            padding: 10px;
            border: 1px solid #ced4da;
            border-radius: 5px;
            background-color: #f8f9fa;
            max-height: 300px;
            overflow-y: auto;
            transition: max-height 0.3s ease;
        }

        .selected-employee-item {
            background-color: #17a2b8;
            color: #fff;
            padding: 8px 12px;
            margin: 5px 0;
            border-radius: 4px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        #loader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.7);
            /* Light background to allow some visibility */
            z-index: 1000;
            display: flex;
            justify-content: center;
            align-items: center;
            visibility: hidden;
            /* Start hidden */
        }

        .spinner-border {
            width: 10rem;
            /* Larger size */
            height: 10rem;
            /* Larger size */
            border: .75em solid currentColor;
            color: #03a9f3 !important;
            border-right-color: transparent;
            border-radius: 50%;
            animation: spinner-border 1.7s linear infinite;
        }


        .selected-employee-item .remove-item {
            cursor: pointer;
            margin-left: 10px;
            color: #fff;
        }

        .animated-bell {
            display: inline-block;
            transition: transform 0.2s ease-in-out;
        }

        @keyframes ring {
            0% {
                transform: rotate(0deg);
            }

            25% {
                transform: rotate(15deg);
            }

            50% {
                transform: rotate(-10deg);
            }

            75% {
                transform: rotate(5deg);
            }

            100% {
                transform: rotate(0deg);
            }
        }

        #search-button:hover .animated-bell {
            animation: ring 0.5s ease forwards;
        }

        .custom-textarea {
    border: 1px solid #ced4da;
    border-radius: 8px;
    padding: 12px;
    font-size: 16px;
    box-shadow: none;
    transition: border-color 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
    resize: none; /* Prevents resizing for a cleaner look */
}

.custom-textarea:focus {
    border-color: #17a2b8;
    box-shadow: 0 0 0 0.2rem rgba(23, 162, 184, 0.25);
    outline: none;
}

.form-group label {
    color: #4a4a4a;
    font-size: 18px;
}

.notification-title {
    display: flex;
    align-items: center;
    font-size: 18px;
    color: #4a4a4a;
}

.notification-title i {
    font-size: 24px;
    color: #17a2b8; /* Icon color */
}

.notification-title span {
    font-size: 18px;
    font-weight: bold;
    margin-left: 10px;
}


    </style>
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            {{-- <h4 class="text-themecolor">Event Notification</h4> --}}
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Event Notification</li>
                </ol>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <div class="p-3">
                        <h2 class="text-center title" style="font-weight: 700;">ADMIN CONTROL</h2>
                        <h3 class="text-center title font-weight-bold">Event Notification</h3>
                    </div>

                    {{-- container --}}
                    <form class="form " id="notificationForm">


                        <div class="nav nav-tabs" id="nav-tab" role="tablist"
                            style="gap: 3px; display: grid !important; grid-template-columns: 1fr 1fr 1fr 1fr 1fr 1fr 1fr !important;  border-block-start: 2px solid #343a40; padding-top: 10px; padding-bottom: 2%;">
                            <button class="btn btn-primary" type="button" id="create_form">Create New</button>

                            <button id="search-button" class="btn btn-success mr-2 " onclick="sendNotification()">
                                <i class="fas fa-bell animated-bell"></i> Send Notification
                            </button>
                        </div>
                        @csrf

                        <div class="form-group">
                            <h5 class="card-title" style="margin-top: 12px;font-weight: 600;">Notification Title :</h5>
                            <div class="input-group" style="flex-wrap: nowrap; !important;">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="basic-addon33">
                                        <div class="notification-title">
                                            <i class="fas fa-bell mr-2 text-info"></i>
                                            <span class="font-weight-bold">Notification</span>
                                        </div>
                                    </span>
                                </div>
                                <input type="text" class="expened-text submitted" id="notification-title" name="title"
                                    placeholder="Write your notification title here...">
                            </div>
                            @if ($errors->first('title'))
                                <div class="text-danger">
                                    {{ $errors->first('title') }}
                                </div>
                            @endif
                        </div>

                        <div class="form-group">
                            <h5 class="card-title" style="margin-top: 12px;font-weight: 600;">Notification Message :</h5>
                            <div class="input-group" style="flex-wrap: nowrap; !important;">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="basic-addon33">
                                        <i class="fas fa-envelope" style="font-size: 24px; color: #17a2b8;"></i>
                                    </span>
                                </div>
                                <textarea id="message" name="notification_message" class="form-control submitted custom-textarea" rows="5" placeholder="Write your notification message here..."></textarea>
                            </div>
                            @if ($errors->first('title'))
                                <div class="text-danger">
                                    {{ $errors->first('title') }}
                                </div>
                            @endif
                        </div>

                        <div class="form-group">
                            <h5 class="card-title" style="margin-top: 12px;font-weight: 600;">Select Institute:</h5>
                            <div class="input-group" style="flex-wrap: nowrap;">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="basic-addon33"
                                        style="background-color: #f8f9fa; border-color: #ced4da;">
                                        <i class="fas fa-university" style="color: #17a2b8;"></i>
                                    </span>
                                </div>
                                <select id="institute-select" name="institute_code[]"
                                    class="submitted form-control custom-select select2" multiple
                                    onchange="filterEmployeesByInstitute()">
                                    <option value="">Choose Institute</option>
                                    @foreach ($inst as $row)
                                        <option value="{{ $row->institute_code }}">{{ $row->institute_name }} -
                                            ({{ $row->institute_code }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="selected-institutes-container submitted" id="selected-institutes">

                            </div>
                        </div>

                        <div class="form-group">
                            <h5 class="card-title" style="margin-top: 12px;font-weight: 600;">Search Employee's ID:</h5>
                            <div class="input-group" style="flex-wrap: nowrap;">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="basic-addon33"
                                        style="background-color: #f8f9fa; border-color: #ced4da;">
                                        <i class="fas fa-user-friends" style="color: #17a2b8;"></i>
                                    </span>
                                </div>
                                <select id="employee-select" name="search_emp[]"
                                    class="submitted form-control custom-select select2" required multiple
                                    style="border-color: #ced4da; border-left: 0; box-shadow: none; height: 50px;">
                                    <option value="" disabled>Choose Employee</option>
                                    @foreach ($emp as $row)
                                        <option value="{{ $row->emp_id }}">{{ $row->emp_name }} - ({{ $row->emp_id }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <button type="button" id="select-all-employees" class="btn btn-info submitted"
                                style="margin-top: 10px;">
                                Select All Employees
                            </button>
                            <button type="button" id="unselect-all-employees" class="btn btn-warning submitted"
                                style="margin-top: 10px; margin-left: 10px;">
                                Unselect All Employees
                            </button>
                            <div class="selected-employees-container submitted" id="selected-employees"></div>
                            <div id="employee-count" style="margin-top: 10px;">
                                Count: <span id="employee-count-badge" class="badge badge-info">0</span>
                            </div>
                            <div class="text-danger" id="error-message" style="font-size: 13px;"></div>
                        </div>



                        <div class="col-md-5">
                            <div class="form-group">
                                <h5 class="card-title" style="margin-top: 12px;font-weight: 600;">Notification Priority
                                </h5>
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text" id="basic-addon33"> <i
                                                class="fas fa-flag"></i></span>
                                    </div>
                                    <select class="form-control submitted" required name="priority" id="gender">
                                        <option value="low">Low</option>
                                        <option value="medium">Medium</option>
                                        <option value="high">High</option>
                                        <option value="urgent">Urgent</option>
                                    </select>
                                </div>

                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
    <div id="loader">
        <div class="spinner-border" role="status">
            <span class="sr-only">Loading...</span>
        </div>
    </div>


@endsection

@section('script')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        $('#create_form').click(function() {
            window.location.href = "{{ route('event-notification') }}";
        });

        function sendNotification() {
            var formId = '#notificationForm';
            var formData = new FormData($(formId)[0]);

            var url = "{{ route('event-notification-store') }}";

            $.ajax({
                type: "POST",
                enctype: 'multipart/form-data',
                url: url,
                data: formData,
                processData: false,
                contentType: false,

                beforeSend: function() {
                    $('#loader').css('visibility', 'visible'); // Show loader
                    $("#search-button").prop('disabled', true);
                },

                complete: function() {
                    $('#loader').css('visibility', 'hidden'); // Hide loader
                },
                success: function(response) {
                    console.log(response);
                    if (!response.status) {
                        let errorMessages = Array.isArray(response.message) ? response.message.join('<br>') :
                            response.message;
                        Swal.fire({
                            title: 'Error',
                            html: errorMessages,
                            icon: 'error'
                        });
                        $("#search-button").prop('disabled', false);
                        $('#loader').css('visibility', 'hidden'); // Hide loader
                    }
                    if (response.status == true) {
                        Swal.fire({
                            title: 'Operation Successful',
                            text: response.message,
                            icon: 'success'
                        });

                        $(".submitted").prop('disabled', true);
                        $("#search-button").prop('disabled', true);
                        $('#loader').css('visibility', 'hidden'); // Hide loader
                    }
                },
                error: function(response) {
                    if (response.status === 422) {
                        let errors = response.responseJSON.message;
                        let errorMessages = errors.join('<br>');

                        Swal.fire({
                            title: 'Validation Error!',
                            html: errorMessages,
                            icon: 'error'
                        });
                        $("#search-button").prop('disabled', false);
                        $('#loader').css('visibility', 'hidden'); // Hide loader
                    } else {
                        Swal.fire({
                            title: 'Error!',
                            text: 'An unexpected error occurred.',
                            icon: 'error'
                        });
                        $("#search-button").prop('disabled', false);
                        $('#loader').css('visibility', 'hidden'); // Hide loader
                    }
                }
            });
            return false;
        }

        var emp = @json($emp);
        var inst = @json($inst);

        function disableSelectOptions(selector) {
            var selectElement = $(selector);
            selectElement.empty().append(`<option value="" disabled selected>No data found</option>`);
            selectElement.select2();
        }

        function updateSelectOptions(selector, options, valueKey, textKey) {
            var selectElement = $(selector);
            selectElement.empty().append(`<option value="">Choose Employee</option>`);
            $.each(options, function(index, option) {
                selectElement.append(
                    `<option value="${option[valueKey]}">${option[textKey]} - (${option[valueKey]})</option>`
                );
            });
            selectElement.select2();
        }

        function displaySelectedInstitutes(selectedInstitutes) {
            var container = $('#selected-institutes');
            container.empty();
            if (selectedInstitutes.length > 0) {
                selectedInstitutes.forEach(function(instituteCode) {
                    var institute = inst.find(function(item) {
                        return item.institute_code === instituteCode;
                    });
                    if (institute) {
                        container.append(
                            `<div class="selected-institutes-item submitted" style="display: inline-flex !important; margin-right: 8px;">
                        ${institute.institute_name} - (${institute.institute_code})
                        <span class="remove-inst submitted" data-id="${instituteCode}" style="cursor: pointer; margin-left: 5px;">&times;</span>
                    </div>`
                        );
                    }
                });
            } else {
                container.append(
                    '<h5 class="card-title" style="margin-top: 12px; font-weight: bold; color: #4a4a4a;text-align: center;">No Selected Institute Found!</h5>'
                );
            }
        }

        $(document).on('click', '.remove-inst', function() {
            const instituteCode = $(this).data('id');
            const selectElement = $('#institute-select');

            selectElement.find(`option[value="${instituteCode}"]`).prop('selected', false);

            selectElement.select2('destroy').select2();

            var selectedInstitutes = selectElement.val();
            displaySelectedInstitutes(selectedInstitutes);

            filterEmployeesByInstitute();
        });


        function filterEmployeesByInstitute() {
            var selectedInstitutes = $('#institute-select').val();

            displaySelectedInstitutes(selectedInstitutes);

            if (selectedInstitutes.length === 0) {
                updateSelectOptions('#employee-select', emp, 'emp_id', 'emp_name');
            } else {
                var filteredEmployees = emp.filter(function(employee) {
                    return selectedInstitutes.includes(employee.ums_institute);
                });

                if (filteredEmployees.length > 0) {
                    updateSelectOptions('#employee-select', filteredEmployees, 'emp_id', 'emp_name');
                } else {
                    disableSelectOptions('#employee-select');
                }
            }
        }

        document.getElementById('notification-title').addEventListener('input', function() {
            let value = this.value;

            this.value = value.charAt(0).toUpperCase() + value.slice(1);
        });

        $('#select-all-employees').click(function() {
            const selectElement = $('#employee-select');
            const allOptions = selectElement.find('option'); 

            allOptions.each(function() {
                $(this).prop('selected', true);
            });

            selectElement.select2('destroy').select2();

            updateSelectedEmployees();
        });

        $('#unselect-all-employees').click(function() {
            const selectElement = $('#employee-select');
            const countBadge = $('#employee-count-badge');
            const container = $('#selected-employees');

            selectElement.val(null);

            selectElement.select2('destroy').select2();
        
            updateSelectedEmployees();
            container.append(
                    '<h5 class="card-title" style="margin-top: 12px; font-weight: bold; color: #4a4a4a; text-align: center;">No Employees Selected</h5>'
                    );
            countBadge.text('0'); 
        });

        function updateSelectedEmployees() {
            var container = $('#selected-employees');
            var selectedEmployees = $('#employee-select').val(); 
            var countBadge = $('#employee-count-badge'); 

            container.empty();
            if (selectedEmployees && selectedEmployees.length > 0) {
                selectedEmployees.forEach(function(empId) {
                    var employee = emp.find(function(item) {
                        return item.emp_id === empId;
                    });
                    if (employee) {
                        container.append(
                            `<div class="selected-employee-item" style="display: inline-flex !important; margin-right: 8px;">
                        ${employee.emp_name} - (${employee.emp_id})
                        <span class="remove-item" data-id="${empId}" style="cursor: pointer; margin-left: 5px;">&times;</span>
                    </div>`
                        );
                    }
                });

                countBadge.text(selectedEmployees.length);
            } else {
                container.append(
                    '<h5 class="card-title" style="margin-top: 12px; font-weight: bold; color: #4a4a4a; text-align: center;">No Employees Selected</h5>'
                    );
                countBadge.text('0'); 
            }
        }

        $(document).on('click', '.remove-item', function() {
            const empId = $(this).data('id');
            const selectElement = $('#employee-select');
            const selectedOptions = selectElement.find('option:selected');

            selectedOptions.each(function() {
                if ($(this).val() == empId) {
                    $(this).prop('selected', false);
                }
            });

            selectElement.select2('destroy').select2();
            updateSelectedEmployees();
        });
        $('#employee-select').on('change', function() {
            updateSelectedEmployees();
            $('.select2-search__field').addClass('select-text');

        });

        // $(document).on('click', '.remove-item', function() {
        //     const empId = $(this).data('id');
        //     const selectElement = $('#employee-select');
        //     const selectedOptions = selectElement.find('option:selected');

        //     selectedOptions.each(function() {
        //         if ($(this).val() == empId) {
        //             $(this).prop('selected', false);
        //         }
        //     });
        //     selectElement.select2('destroy').select2();
        //     updateSelectedEmployees();
        //     $('.select2-search__field').addClass('select-text');

        // });

        $('#employee-select').select2({
            placeholder: "Choose Employee",
            allowClear: true,
            width: '100%'
        });

        $('.select2-search__field').addClass('select-text');
        $('.select2-search--inline').css({
            'height': '36px',
            'display': 'inline-flex',
            'position': 'unset',
            'margin-top': '-3px'
        });

        $('#employee-select').select2({
            placeholder: "Select Employee",
            allowClear: true
        });

        $(document).ready(function() {
            $('#institute-select').select2();
            $('#employee-select').select2();

            updateSelectOptions('#employee-select', emp, 'emp_id', 'emp_name');

            displaySelectedInstitutes([]);


            updateSelectedEmployees();

        });
    </script>

@endsection
