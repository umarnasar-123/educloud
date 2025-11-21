@extends('layout.main')
@section('title', 'Employee Profile')

@section('main')
<!-- Import Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
<!-- Import Material Icons -->
<link href="https://fonts.googleapis.com/icon?family=Material+Icons+Round" rel="stylesheet">
<!-- Import Animate.css -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
<!-- Import AOS (Animate On Scroll) -->
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<!-- SweetAlert2 CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

<style>
    :root {
        --primary: #4361ee;
        --primary-light: #4895ef;
        --secondary: #3f37c9;
        --accent: #f72585;
        --dark: #1a1a2e;
        --light: #f8f9fa;
        --success: #4cc9f0;
        --warning: #f8961e;
        --danger: #ef233c;
        --gray: #6c757d;

        --shadow-sm: 0 1px 3px rgba(0,0,0,0.12), 0 1px 2px rgba(0,0,0,0.24);
        --shadow-md: 0 4px 6px rgba(0,0,0,0.1), 0 1px 3px rgba(0,0,0,0.08);
        --shadow-lg: 0 10px 25px rgba(0,0,0,0.1), 0 5px 10px rgba(0,0,0,0.05);
        --shadow-xl: 0 20px 40px rgba(0,0,0,0.15), 0 10px 10px rgba(0,0,0,0.05);

        --transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
    }

    body {
        font-family: 'Poppins', sans-serif;
        background-color: #f5f7ff;
        color: var(--dark);
        line-height: 1.6;
    }

    .modern-header {
        background: white;
        border-radius: 16px;
        box-shadow: var(--shadow-lg);
        padding: 25px 30px;
        margin-bottom: 30px;
        position: relative;
        overflow: hidden;
    }

    .modern-header::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 6px;
        height: 100%;
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
    }

    .header-content {
        display: flex;
        justify-content: space-between;
        align-items: center;
        position: relative;
        z-index: 2;
    }

    .page-title-section h4 {
        font-size: 1.8rem;
        font-weight: 600;
        color: var(--dark);
        margin: 0 0 8px 0;
    }

    .page-subtitle {
        color: var(--gray);
        font-size: 1rem;
        margin: 0;
    }

    .modern-breadcrumb {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 0.9rem;
    }

    .breadcrumb-item {
        display: flex;
        align-items: center;
        gap: 8px;
        color: var(--gray);
        text-decoration: none;
        transition: var(--transition);
    }

    .breadcrumb-item:hover {
        color: var(--primary);
    }

    .breadcrumb-separator {
        color: var(--gray);
        font-size: 0.8rem;
    }

    .breadcrumb-item.active {
        color: var(--primary);
        font-weight: 500;
    }

    /* Alert Styles */
    .alert-modern {
        border-radius: 12px;
        border: none;
        box-shadow: var(--shadow-sm);
        padding: 15px 20px;
        margin-bottom: 20px;
    }

    .alert-modern.success {
        background: rgba(76, 201, 240, 0.1);
        border-left: 4px solid var(--success);
        color: var(--dark);
    }

    .alert-modern.danger {
        background: rgba(239, 35, 60, 0.1);
        border-left: 4px solid var(--danger);
        color: var(--dark);
    }

    /* Search Card */
    .search-card {
        background: white;
        border-radius: 16px;
        box-shadow: var(--shadow-lg);
        overflow: hidden;
        margin-bottom: 30px;
        border-left: 4px solid var(--primary);
    }

    .card-header-modern {
        background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
        color: white;
        padding: 20px 25px;
        position: relative;
    }

    .card-header-content {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .card-header-icon {
        width: 40px;
        height: 40px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .card-header-icon i {
        font-size: 20px;
        color: white;
    }

    .card-title-modern {
        font-size: 1.4rem;
        font-weight: 600;
        margin: 0;
    }

    .card-subtitle-modern {
        font-size: 0.9rem;
        opacity: 0.9;
        margin: 4px 0 0 0;
    }

    .card-body-modern {
        padding: 30px;
    }

    /* Form Styles */
    .form-group-modern {
        margin-bottom: 25px;
    }

    .form-label-modern {
        font-weight: 500;
        color: var(--dark);
        margin-bottom: 8px;
        display: block;
        font-size: 0.9rem;
    }

    .form-control-modern,
    .form-select-modern {
        border: 2px solid #e9ecef;
        border-radius: 8px;
        padding: 12px 15px;
        transition: var(--transition);
        font-size: 0.9rem;
        width: 100%;
    }

    .form-control-modern:focus,
    .form-select-modern:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.1);
        outline: none;
    }

    .input-group-modern {
        position: relative;
        display: flex;
        gap: 10px;
        align-items: stretch;
    }

    .input-group-prepend-modern {
        display: flex;
        align-items: center;
    }

    .input-group-text-modern {
        background: var(--primary);
        border: 2px solid var(--primary);
        color: white;
        padding: 12px 15px;
        border-radius: 8px 0 0 8px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .btn-modern {
        background: var(--primary);
        border: 2px solid var(--primary);
        color: white;
        padding: 12px 25px;
        border-radius: 8px;
        font-weight: 500;
        transition: var(--transition);
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-modern:hover {
        background: var(--secondary);
        border-color: var(--secondary);
        transform: translateY(-2px);
        box-shadow: var(--shadow-md);
        color: white;
    }

    /* Employee Item Styles */
    .employee-item {
        padding: 12px 15px;
        border-radius: 8px;
        transition: var(--transition);
        cursor: pointer;
    }

    .employee-item:hover {
        background: rgba(67, 97, 238, 0.05);
    }

    .employee-item strong {
        font-weight: 600;
        color: var(--dark);
        display: block;
        margin-bottom: 4px;
    }

    .employee-item .employee-details {
        font-size: 0.85rem;
        color: var(--gray);
        line-height: 1.4;
    }

    .employee-item .employee-designation {
        color: var(--primary);
        font-weight: 500;
    }

    .employee-item .employee-department {
        color: var(--success);
    }

    /* Select2 Customization */
    .select2-container--default .select2-selection--single {
        border: 2px solid #e9ecef;
        border-radius: 8px;
        height: auto;
        padding: 10px;
    }

    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 1.5;
        padding-left: 0;
    }

    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 100%;
        right: 8px;
    }

    .select2-container--default.select2-container--focus .select2-selection--single {
        border-color: var(--primary);
    }

    /* Animation Classes */
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .animate-fade-in {
        animation: fadeIn 0.6s ease-out;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .header-content {
            flex-direction: column;
            align-items: flex-start;
            gap: 15px;
        }

        .card-body-modern {
            padding: 20px;
        }

        .input-group-modern {
            flex-direction: column;
        }

        .input-group-text-modern {
            border-radius: 8px 8px 0 0;
            justify-content: center;
        }

        .btn-modern {
            width: 100%;
            justify-content: center;
        }
    }

    @media (max-width: 576px) {
        .modern-header {
            padding: 20px;
        }

        .card-title-modern {
            font-size: 1.2rem;
        }
    }
</style>

<div class="container-fluid py-4">
    <!-- Modern Header Section -->
    <div class="modern-header" data-aos="fade-down">
        <div class="header-content">
            <div class="page-title-section">
                <h4>Employee Profile</h4>
                <p class="page-subtitle">Search and manage employee profiles</p>
            </div>
            <div class="breadcrumb-section">
                <nav class="modern-breadcrumb">
                    <a href="{{ route('dashboard') }}" class="breadcrumb-item">
                        <i class="material-icons-round">home</i>
                        <span>Home</span>
                    </a>
                    <span class="breadcrumb-separator">/</span>
                    <span class="breadcrumb-item active">Employee Profile</span>
                </nav>
            </div>
        </div>
    </div>

    <!-- Alert Messages -->
    <div class="row">
        <div class="col-12">
            @if(session()->has('status'))
                <div class="alert-modern success animate-fade-in">
                    <i class="material-icons-round" style="vertical-align: middle; margin-right: 8px;">check_circle</i>
                    {{ session()->get('status') }}
                </div>
            @endif

            @if(session()->has('errors'))
                <div class="alert-modern danger animate-fade-in">
                    <i class="material-icons-round" style="vertical-align: middle; margin-right: 8px;">error</i>
                    {{ session()->get('errors') }}
                </div>
            @endif
        </div>
    </div>

    <!-- Search Card -->
    <div class="search-card" data-aos="fade-up">
        <div class="card-header-modern">
            <div class="card-header-content">
                <div class="card-header-icon">
                    <i class="material-icons-round">search</i>
                </div>
                <div>
                    <h3 class="card-title-modern">Search Employee</h3>
                    <p class="card-subtitle-modern">Find employee by name or ID</p>
                </div>
            </div>
        </div>

        <div class="card-body-modern">
            <form id="searchEmpForm" method="post" action="{{ route('search-emp') }}">
                @csrf
                <div class="form-group-modern">
                    <label class="form-label-modern">Select Employee</label>
                    <div class="input-group-modern">
                        <div class="input-group-prepend-modern">
                            <span class="input-group-text-modern">
                                <i class="material-icons-round">person</i>
                            </span>
                        </div>
                        <select id="search" name="search" required class="form-select-modern select2" style="width: 100%;">
                            <option value="" selected disabled>Choose Employee</option>
                            @foreach ($empp as $row)
                                <option value="{{ $row->emp_id }}"
                                        data-designation="{{ $row->designation }}"
                                        data-department="{{ $row->department_name }}"
                                        data-shortcode="{{ $row->shortcode }}">
                                    {{ $row->emp_name }} - ({{ $row->emp_id }} {{ $row->shortcode }})
                                </option>
                            @endforeach
                        </select>
                        <button id="searchBtn" type="button" class="btn-modern">
                            <i class="material-icons-round">search</i>
                            Search
                        </button>
                    </div>
                    <div id="searchError" class="alert-danger" style="color: var(--danger); font-size: 0.8rem; margin-top: 5px;"></div>
                    <small class="form-text text-muted" style="margin-top: 8px;">
                        <i class="material-icons-round" style="font-size: 0.8rem; vertical-align: middle;">info</i>
                        Select an employee from the dropdown to view or edit their profile
                    </small>
                </div>
            </form>
        </div>
    </div>

    <!-- Employee Registration Form (Hidden by default, shown after search) -->
    {{-- <div class="wizard-container" id="employeeFormContainer" style="display: none;" data-aos="fade-up">
        <div class="wizard-header">
            <div class="wizard-title">
                <i class="material-icons-round">person_add</i>
                <h3>Employee Registration Wizard</h3>
            </div>
        </div>

        <div class="wizard-body" style="background: rgba(191, 255, 191, 0.1);">
            <!-- Progress Steps -->
            <div class="wizard-steps">
                <div class="step active" data-step="1">
                    <div class="step-icon">
                        <i class="material-icons-round">person</i>
                    </div>
                    <span class="step-label">Personal Info</span>
                </div>
                <div class="step" data-step="2">
                    <div class="step-icon">
                        <i class="material-icons-round">business</i>
                    </div>
                    <span class="step-label">Campus Info</span>
                </div>
                <div class="step" data-step="3">
                    <div class="step-icon">
                        <i class="material-icons-round">school</i>
                    </div>
                    <span class="step-label">Qualification</span>
                </div>
            </div>

            <!-- Your existing form content would go here -->
            <!-- This is where the multi-step form from your previous code would be placed -->
            <div style="text-align: center; padding: 40px; color: var(--gray);">
                <i class="material-icons-round" style="font-size: 3rem; margin-bottom: 15px;">engineering</i>
                <h4>Employee Form</h4>
                <p>Select an employee to view or edit their details</p>
            </div>
        </div>
    </div> --}}
</div>

<!-- Initialize AOS -->
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        AOS.init({
            duration: 800,
            easing: 'ease-in-out',
            once: true
        });

        // Initialize Select2 with custom formatting
        $('#search').select2({
            width: '100%',
            templateResult: formatEmployee,
            templateSelection: formatEmployeeSelection,
            placeholder: "Choose Employee",
            allowClear: true
        });

        function formatEmployee(employee) {
            if (!employee.id) {
                return employee.text;
            }

            var designation = $(employee.element).data('designation') || '';
            var department = $(employee.element).data('department') || '';
            var shortcode = $(employee.element).data('shortcode') || '';

            var designationText = designation ? '<span class="employee-designation">' + designation + '</span>' : '';
            var departmentText = department ? '<span class="employee-department">' + department + '</span>' : '';
            var shortcodeText = shortcode ? ' (' + shortcode + ')' : '';

            var $employee = $(
                '<div class="employee-item">' +
                '<strong>' + employee.text + shortcodeText + '</strong>' +
                '<div class="employee-details">' + designationText +
                (designationText && departmentText ? ' - ' : '') + departmentText + '</div>' +
                '</div>'
            );

            return $employee;
        }

        function formatEmployeeSelection(employee) {
            if (!employee.id) {
                return employee.text;
            }
            return employee.text.split(' - ')[0]; // Show only name in selection
        }

        // Search button functionality
        document.getElementById('searchBtn').addEventListener('click', function() {
            var searchInput = document.getElementById('search').value;

            if (searchInput) {
                // Show the employee form container
                // document.getElementById('employeeFormContainer').style.display = 'block';

                // Submit the form
                document.getElementById('searchEmpForm').submit();
            } else {
                document.getElementById('searchError').textContent = 'Please select an employee.';

                // Add shake animation to select
                const selectElement = document.getElementById('search');
                selectElement.style.borderColor = 'var(--danger)';
                selectElement.classList.add('animate__animated', 'animate__headShake');
                setTimeout(() => {
                    selectElement.classList.remove('animate__animated', 'animate__headShake');
                    selectElement.style.borderColor = '';
                }, 1000);

                Swal.fire({
                    icon: 'warning',
                    title: 'Selection Required',
                    text: 'Please select an employee from the dropdown.',
                    confirmButtonColor: 'var(--primary)'
                });
            }
        });

        // Clear error when user starts typing
        document.getElementById('search').addEventListener('change', function() {
            document.getElementById('searchError').textContent = '';
            this.style.borderColor = '';
        });

        // Add focus effects
        const selectElement = document.getElementById('search');
        selectElement.addEventListener('focus', function() {
            this.parentElement.style.transform = 'translateY(-2px)';
        });

        selectElement.addEventListener('blur', function() {
            this.parentElement.style.transform = '';
        });
    });
</script>

<!-- Include your existing script files -->
@section('script')
<script src="{{ asset('public/assets/node_modules/wizard/jquery.steps.min.js') }}"></script>
<script src="{{ asset('public/assets/node_modules/wizard/jquery.validate.min.js') }}"></script>
<script src="{{ asset('public/assets/node_modules/sweetalert2/dist/sweetalert2.min.js') }}"></script>
<script src="{{ asset('public/assets/node_modules/dropify/dist/js/dropify.min.js') }}"></script>
<script src="{{ asset('public/assets/node_modules/inputmask/dist/min/jquery.inputmask.bundle.min.js') }}"></script>

<script>
    $(document).ready(function() {
        // Your existing jQuery functionality
        $(".international-inputmask").inputmask("+9(999)999-9999");

        // Basic
        $('.dropify').dropify();

        // Disable previous days
        var dtToday = new Date();
        var month = dtToday.getMonth() + 1;
        var day = dtToday.getDate();
        var year = dtToday.getFullYear();
        if (month < 10)
            month = '0' + month.toString();
        if (day < 10)
            day = '0' + day.toString();

        var maxDate = year + '-' + month + '-' + day;
        $('#startDate').attr('min', maxDate);
        $('#endDate').attr('min', maxDate);

        // Your existing wizard functionality
        var form = $(".validation-wizard").show();

        $(".validation-wizard").steps({
            headerTag: "h6",
            bodyTag: "section",
            transitionEffect: "fade",
            titleTemplate: '<span class="step">#index#</span> #title#',
            labels: {
                finish: "Submit"
            },
            onStepChanging: function (event, currentIndex, newIndex) {
                return currentIndex > newIndex || !(3 === newIndex && Number($("#age-2").val()) < 18) && (currentIndex < newIndex && (form.find(".body:eq(" + newIndex + ") label.error").remove(), form.find(".body:eq(" + newIndex + ") .error").removeClass("error")), form.validate().settings.ignore = ":disabled,:hidden", form.valid())
            },
            onFinishing: function (event, currentIndex) {
                return form.validate().settings.ignore = ":disabled", form.valid()
            },
            onFinished: function (event, currentIndex) {
                $("#empForm").submit();
            }
        }), $(".validation-wizard").validate({
            ignore: "input[type=hidden]",
            errorClass: "text-danger",
            successClass: "text-success",
            highlight: function (element, errorClass) {
                $(element).removeClass(errorClass)
            },
            unhighlight: function (element, errorClass) {
                $(element).removeClass(errorClass)
            },
            errorPlacement: function (error, element) {
                error.insertAfter(element)
            },
            rules: {
                email: {
                    email: !0
                }
            }
        });

        // Faculty change handler
        $("#faculty").change(function () {
            var faculty_id = $("#faculty").val();
            var _token = $('meta[name="csrf-token"]').attr('content');

            $.ajax({
                url: "{{ route('get_emp_institute') }}",
                type: "POST",
                data: {
                    _token: _token,
                    faculty_id: faculty_id
                },
                success: function (data) {
                    $("#institute_id").html(data);
                }
            });
        });

        // Name title change handler
        $("#nameTitle").change(function () {
            var selectedValue = $(this).val();
            var husbandName = 'Husband Name : <span class="danger">*</span>';
            var FatherName = 'Father Name : <span class="danger">*</span>';

            if (selectedValue == 7) {
                $("#fatherName").html(FatherName);
            } else if (selectedValue == 8) {
                $("#fatherName").html(husbandName);
            } else {
                $("#fatherName").html(FatherName);
            }
        });
    });
</script>
@endsection
@endsection
