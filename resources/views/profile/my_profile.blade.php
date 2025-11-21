@extends('layout.main')
@section('title', 'Password Update')
<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<!-- Animate.css -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
<style>
    :root {
        /* Color System */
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
        --gray-light: #e9ecef;

        /* Spacing */
        --spacing-xs: 0.25rem;
        --spacing-sm: 0.5rem;
        --spacing-md: 1rem;
        --spacing-lg: 1.5rem;
        --spacing-xl: 2rem;
        --spacing-xxl: 2.5rem;

        /* Border Radius */
        --border-radius-sm: 8px;
        --border-radius: 12px;
        --border-radius-lg: 16px;

        /* Shadows */
        --shadow-sm: 0 1px 3px rgba(0, 0, 0, 0.12), 0 1px 2px rgba(0, 0, 0, 0.24);
        --shadow-md: 0 4px 6px rgba(0, 0, 0, 0.1), 0 1px 3px rgba(0, 0, 0, 0.08);
        --shadow-lg: 0 10px 25px rgba(0, 0, 0, 0.1), 0 5px 10px rgba(0, 0, 0, 0.05);
        --shadow-xl: 0 20px 40px rgba(0, 0, 0, 0.15), 0 10px 10px rgba(0, 0, 0, 0.05);

        /* Transitions */
        --transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        --transition-fast: all 0.15s ease-in-out;
    }

    body {
        font-family: 'Poppins', sans-serif;
        background: #f5f7ff;
        color: var(--dark);
    }

    .page-titles {
        background: white;
        border-radius: 12px;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        box-shadow: var(--shadow-md);
    }

    .text-themecolor {
        color: var(--primary);
        font-weight: 700;
    }

    .breadcrumb-item a {
        color: var(--primary);
        text-decoration: none;
        transition: var(--transition);
    }

    .breadcrumb-item a:hover {
        color: var(--secondary);
        text-decoration: underline;
    }

    .card {
        border: none;
        border-radius: 12px;
        box-shadow: var(--shadow-md);
        transition: var(--transition);
        overflow: hidden;
        border-left: 4px solid var(--success-dark);
        border: 1px solid #4361ee !important;
        box-shadow: 0 0 5px #3f37c9 !important;
        border-radius: var(--border-radius) !important;
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
    }

    .card-body {
        padding: 2rem;

    }

    .card-title {
        color: var(--success-dark);
        font-weight: 600;
        margin-bottom: 1.5rem;
        padding-bottom: 0.5rem;
        border-bottom: 1px solid rgba(0, 0, 0, 0.1);
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .alert {
        border-radius: 8px;
        border: none;
        padding: 1rem 1.5rem;
        margin-bottom: 1.5rem;
        box-shadow: var(--shadow-md);
    }

    .alert-danger {
        background: linear-gradient(90deg, #ffe0e0 60%, #f0e9ff 100%);
        color: var(--danger);
        border-left: 4px solid var(--danger);
    }

    .alert-success {
        background: linear-gradient(90deg, #e0ffe7 60%, #e9f0ff 100%);
        color: var(--success-dark);
        border-left: 4px solid var(--success-dark);
    }

    .form-label {
        font-weight: 600;
        color: var(--dark);
        margin-bottom: 0.7rem;
    }

    .input-group {
        border-radius: 8px;
        overflow: hidden;
        transition: var(--transition);
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
    }

    .input-group:focus-within {
        box-shadow: 0 0 0 0.2rem rgba(67, 97, 238, 0.25);
        transform: translateY(-2px);
    }

    .input-group-text {
        background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
        color: white;
        border: none;
        padding: 0.75rem 1rem;
    }

    .form-control {
        border: 1px solid #ced4da;
        padding: 0.75rem 1rem;
        transition: var(--transition);
    }

    .form-control:focus {
        border-color: var(--primary);
        box-shadow: none;
    }

    .password-toggle {
        background: #f8f9fa;
        border: 1px solid #ced4da;
        border-left: none;
        cursor: pointer;
        transition: var(--transition);
    }

    .password-toggle:hover {
        background: #e9ecef;
    }

    .password-strength {
        height: 5px;
        border-radius: 3px;
        margin-top: 0.5rem;
        background: #eee;
        overflow: hidden;
        position: relative;
    }

    .password-strength-bar {
        height: 100%;
        width: 0;
        border-radius: 3px;
        transition: var(--transition);
    }

    .password-requirements {
        background: #fff9e6;
        border-radius: 8px;
        padding: 1rem 1.5rem 1rem 2.5rem;
        margin-top: 1rem;
        border-left: 4px solid var(--warning);
        font-size: 0.9rem;
    }

    .password-requirements ul {
        margin-bottom: 0;
        list-style-type: none;
        padding-left: 0;
    }

    .password-requirements li {
        position: relative;
        margin-bottom: 0.4rem;
    }

    .password-requirements li:before {
        content: "•";
        color: var(--warning);
        font-weight: bold;
        position: absolute;
        left: -1.2rem;
    }

    .password-requirements li.requirement-met {
        color: var(--success-dark);
    }

    .password-requirements li.requirement-met:before {
        content: "✓";
        color: var(--success-dark);
    }

    .btn-clr {
        background: linear-gradient(135deg, var(--success-dark) 0%, #00a371 100%);
        color: white;
        border: none;
        border-radius: 8px;
        padding: 0.8rem 1.5rem;
        font-weight: 600;
        transition: var(--transition);
        box-shadow: 0 4px 8px rgba(0, 194, 146, 0.3);
    }

    .btn-clr:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 12px rgba(0, 194, 146, 0.4);
    }

    .file-upload {
        position: relative;
        overflow: hidden;
        display: inline-block;
        width: 100%;
    }

    .file-upload-btn {
        background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
        color: white;
        border: none;
        border-radius: 8px;
        padding: 0.8rem 1.5rem;
        font-weight: 600;
        transition: var(--transition);
        box-shadow: 0 4px 8px rgba(67, 97, 238, 0.3);
        width: 100%;
        text-align: center;
        cursor: pointer;
    }

    .file-upload-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 12px rgba(67, 97, 238, 0.4);
    }

    .file-upload-input {
        position: absolute;
        left: 0;
        top: 0;
        opacity: 0;
        width: 100%;
        height: 100%;
        cursor: pointer;
    }

    .file-name {
        margin-top: 0.5rem;
        font-size: 0.9rem;
        color: var(--gray);
    }

    /* Animations */
    .animate-fade-in {
        animation: fadeIn 0.6s ease forwards;
    }

    .animate-slide-up {
        animation: slideUp 0.6s ease forwards;
    }

    .animate-bounce-in {
        animation: bounceIn 0.6s ease forwards;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
        }

        to {
            opacity: 1;
        }
    }

    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes bounceIn {
        0% {
            opacity: 0;
            transform: scale(0.3);
        }

        50% {
            opacity: 1;
            transform: scale(1.05);
        }

        70% {
            transform: scale(0.9);
        }

        100% {
            opacity: 1;
            transform: scale(1);
        }
    }

    .delay-1 {
        animation-delay: 0.1s;
    }

    .delay-2 {
        animation-delay: 0.2s;
    }

    .delay-3 {
        animation-delay: 0.3s;
    }

    /* Validation styles */
    .is-invalid {
        border-color: var(--danger) !important;
    }

    .invalid-feedback {
        color: var(--danger);
        font-size: 0.85rem;
        margin-top: 0.25rem;
        display: block;
    }

    .validation-error {
        animation: shake 0.5s ease-in-out;
    }

    /* Dashboard Header */
    .dashboard-header {
        background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
        color: white;
        padding: var(--spacing-xl);
        border-radius: var(--border-radius);
        margin-bottom: var(--spacing-xl);
        box-shadow: var(--shadow-xl);
        position: relative;
        overflow: hidden;
        z-index: 1;
    }

    .dashboard-header::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: linear-gradient(to bottom right,
                rgba(76, 201, 240, 0.1),
                rgba(67, 97, 238, 0.1),
                rgba(247, 37, 133, 0.1));
        transform: rotate(45deg);
        z-index: -1;
        animation: gradientRotate 15s linear infinite;
    }

    .dashboard-header h1 {
        font-size: 2.2rem;
        font-weight: 700;
        margin-bottom: var(--spacing-sm);
        text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .dashboard-header p {
        font-weight: 400;
        opacity: 0.9;
        max-width: 800px;
        font-size: 1.1rem;
        margin: 0;
    }


    @keyframes shake {

        0%,
        100% {
            transform: translateX(0);
        }

        25% {
            transform: translateX(-5px);
        }

        75% {
            transform: translateX(5px);
        }
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
        .card-body {
            padding: 1.5rem;
        }

        .page-titles {
            padding: 1rem;
        }
    }
</style>

@section('main')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <div class="container-fluid py-4">
        <!-- Dashboard Header -->
        <header class="dashboard-header" role="banner">
            <h1>Employee Password & Profile Picture Update</h1>
            <p>Update your password and upload a new profile picture here. This ensures your security and helps to recognize
                you on internal platforms.</p>
        </header>

        @php
            $sessionData = Session::all();
        @endphp

        <!-- Add the top heading message here in English -->
        @if (isset($sessionData['new_password']) && $sessionData['new_password'] === 1)
            <div class="alert alert-danger animate-bounce-in">
                <i class="fas fa-exclamation-triangle me-2"></i>
                <strong>Important:</strong> Your password is not secure, please change it first, or you will not be able to
                use any functionality.
            </div>
        @endif

        <div class="row">
            <!-- Update Password Card -->
            <div class="col-lg-6 mb-4">
                <div class="card animate-fade-in delay-1">
                    <div class="card-body">
                        <h4 class="card-title">
                            <i class="fas fa-key"></i>Update Password
                        </h4>

                        <form id="form-update-password" class="form pt-3" method="post"
                            action="{{ route('update-password') }}">
                            @csrf

                            <div class="form-group mb-4">
                                @if (session()->has('message'))
                                    <div class="alert alert-success animate-slide-up">
                                        <i class="fas fa-check-circle me-2"></i>{{ session()->get('message') }}
                                    </div>
                                @endif

                                <label class="form-label">Old Password</label>
                                <div class="input-group mb-3">
                                    <span class="input-group-text">
                                        <i class="fas fa-lock"></i>
                                    </span>
                                    <input type="password" class="form-control" minlength="3" required name="old_password"
                                        placeholder="Old Password" aria-label="Old Password" id="oldPassword">
                                    <span class="input-group-text password-toggle" id="togglePassword">
                                        <i class="fa-solid fa-eye" id="eyeIcon"></i>
                                    </span>
                                </div>
                                @if ($errors->first('old_password'))
                                    <div class="text-danger invalid-feedback">
                                        <i class="fas fa-exclamation-circle me-1"></i>{{ $errors->first('old_password') }}
                                    </div>
                                @endif
                                @if ($errors->any())
                                    <div class="text-danger invalid-feedback">
                                        <i class="fas fa-exclamation-circle me-1"></i>{{ $errors->first() }}
                                    </div>
                                @endif
                            </div>

                            <div class="form-group mb-4">
                                <label class="form-label">New Password</label>
                                <div class="input-group mb-3">
                                    <span class="input-group-text">
                                        <i class="fas fa-lock"></i>
                                    </span>
                                    <input type="password" class="form-control" minlength="8" required name="password"
                                        placeholder="New Password" aria-label="New Password" id="newPassword">
                                    <span class="input-group-text password-toggle" id="toggleNewPassword">
                                        <i class="fa-solid fa-eye" id="newEyeIcon"></i>
                                    </span>
                                </div>
                                @if ($errors->first('password'))
                                    <div class="text-danger invalid-feedback">
                                        <i class="fa-solid fa-eye"></i>{{ $errors->first('password') }}
                                    </div>
                                @endif

                                <div class="password-strength">
                                    <div class="password-strength-bar" id="passwordStrengthBar"></div>
                                </div>

                                <div class="password-requirements">
                                    <strong>Password Requirements:</strong>
                                    <ul>
                                        <li id="req-length">At least 8 characters</li>
                                        <li id="req-uppercase">One uppercase letter (A-Z)</li>
                                        <li id="req-lowercase">One lowercase letter (a-z)</li>
                                        <li id="req-number">One number (0-9)</li>
                                        <li id="req-special">One special character (!@#$%^&amp;*)</li>
                                        <li id="req-different">Not match any of your last 3 passwords</li>
                                    </ul>
                                </div>
                            </div>

                            <div class="form-group mb-4">
                                <label class="form-label">Confirm Password</label>
                                <div class="input-group mb-3">
                                    <span class="input-group-text">
                                        <i class="fas fa-lock"></i>
                                    </span>
                                    <input type="password" class="form-control" minlength="8" required name="c_password"
                                        placeholder="Confirm Password" aria-label="Confirm Password" id="confirmPassword">
                                    <span class="input-group-text password-toggle" id="toggleConfirmPassword">
                                        <i class="fa-solid fa-eye" id="confirmEyeIcon"></i>
                                    </span>
                                </div>
                                @if ($errors->first('c_password'))
                                    <div class="text-danger invalid-feedback">
                                        <i class="fa-solid fa-eye"></i>{{ $errors->first('c_password') }}
                                    </div>
                                @endif
                                <div id="passwordMatch" class="invalid-feedback"></div>
                            </div>

                            <div id="errorConfirm"></div>

                            <button type="submit" class="btn btn-clr">
                                <i class="fas fa-sync-alt me-2" style="margin-right: 7px;"></i>Update Password
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Update Profile Picture Card -->
            <div class="col-lg-6 mb-4">
                <div class="card animate-fade-in delay-2">
                    <div class="card-body">
                        <h4 class="card-title">
                            <i class="fas fa-camera"></i>Update Profile Picture
                        </h4>

                        <form class="form pt-3" method="post" action="{{ route('image_update') }}"
                            enctype="multipart/form-data" id="imageUploadForm">
                            @csrf

                            <div class="form-group mb-4">
                                <label class="form-label">Upload Picture</label>
                                <div class="file-upload">
                                    <div class="file-upload-btn">
                                        <i class="fas fa-cloud-upload-alt me-2" style="margin-right: 7px;"></i>Choose
                                        Image
                                    </div>
                                    <input type="file" name="image" class="file-upload-input" id="imageInput"
                                        accept="image/*">
                                </div>
                                <div class="file-name" id="fileName">No file chosen</div>
                                @if ($errors->first('image'))
                                    <div class="text-danger invalid-feedback">
                                        <i class="fas fa-exclamation-circle me-1"></i>{{ $errors->first('image') }}
                                    </div>
                                @endif
                                <div id="imageValidation" class="invalid-feedback"></div>
                            </div>

                            <button type="submit" class="btn btn-clr">
                                <i class="fas fa-sync-alt me-2" style="margin-right: 7px;"></i>Update Picture
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('script')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        $(document).ready(function() {
            // Password visibility toggle
            $("#togglePassword").click(function() {
                var input = $("#oldPassword");
                var icon = $("#eyeIcon");
                togglePasswordVisibility(input, icon);
            });

            $("#toggleNewPassword").click(function() {
                var input = $("#newPassword");
                var icon = $("#newEyeIcon");
                togglePasswordVisibility(input, icon);
            });

            $("#toggleConfirmPassword").click(function() {
                var input = $("#confirmPassword");
                var icon = $("#confirmEyeIcon");
                togglePasswordVisibility(input, icon);
            });

            function togglePasswordVisibility(input, icon) {
                if (input.attr("type") === "password") {
                    input.attr("type", "text");
                    icon.removeClass("fa-eye").addClass("fa-eye-slash");
                } else {
                    input.attr("type", "password");
                    icon.removeClass("fa-eye-slash").addClass("fa-eye");
                }
            }

            // Password strength checker
            $("#newPassword").on("input", function() {
                checkPasswordStrength($(this).val());
                checkPasswordMatch();
            });

            $("#confirmPassword").on("input", function() {
                checkPasswordMatch();
            });

            function checkPasswordStrength(password) {
                // Strength metrics
                let strength = 0;
                let hasUpperCase = /[A-Z]/.test(password);
                let hasLowerCase = /[a-z]/.test(password);
                let hasNumbers = /\d/.test(password);
                let hasSpecial = /[!@#$%^&*]/.test(password);
                let isLongEnough = password.length >= 8;

                // Update requirement indicators
                $("#req-length").toggleClass("requirement-met", isLongEnough);
                $("#req-uppercase").toggleClass("requirement-met", hasUpperCase);
                $("#req-lowercase").toggleClass("requirement-met", hasLowerCase);
                $("#req-number").toggleClass("requirement-met", hasNumbers);
                $("#req-special").toggleClass("requirement-met", hasSpecial);

                // Calculate strength
                if (isLongEnough) strength += 20;
                if (hasUpperCase) strength += 20;
                if (hasLowerCase) strength += 20;
                if (hasNumbers) strength += 20;
                if (hasSpecial) strength += 20;

                // Update strength bar
                let strengthBar = $("#passwordStrengthBar");
                strengthBar.css("width", strength + "%");

                // Update colors based on strength
                if (strength < 40) {
                    strengthBar.css("background-color", "#ef233c"); // Red
                } else if (strength < 80) {
                    strengthBar.css("background-color", "#f8961e"); // Orange
                } else {
                    strengthBar.css("background-color", "#00c282"); // Green
                }
            }

            function checkPasswordMatch() {
                let newPassword = $("#newPassword").val();
                let confirmPassword = $("#confirmPassword").val();
                let matchElement = $("#passwordMatch");

                if (confirmPassword.length > 0) {
                    if (newPassword !== confirmPassword) {
                        matchElement.text("Passwords do not match").show();
                        $("#confirmPassword").addClass("is-invalid");
                    } else {
                        matchElement.text("").hide();
                        $("#confirmPassword").removeClass("is-invalid");
                    }
                } else {
                    matchElement.text("").hide();
                    $("#confirmPassword").removeClass("is-invalid");
                }
            }

            // Form validation
            $("#form-update-password").submit(function(e) {
                let newPassword = $("#newPassword").val();
                let oldPassword = $("#oldPassword").val();
                let confirmPassword = $("#confirmPassword").val();

                // Remove old error if any
                $(".confirm-password-error, .password-same-error").remove();

                let hasError = false;

                // Check if passwords match
                if (newPassword !== confirmPassword) {
                    e.preventDefault();
                    $("#errorConfirm").after(
                        '<div class="alert alert-danger validation-error mt-3">Confirm Password does not match New Password.</div>'
                    );
                    $("#confirmPassword").addClass("is-invalid validation-error");
                    hasError = true;

                    setTimeout(function() {
                        $(".validation-error").remove();
                        $("#confirmPassword").removeClass("validation-error");
                    }, 4000);
                }

                // Check if new password is same as old
                if (newPassword === oldPassword) {
                    e.preventDefault();
                    $("#errorConfirm").after(
                        '<div class="alert alert-danger validation-error mt-3">New password must be different from old password.</div>'
                    );
                    $("#newPassword").addClass("is-invalid validation-error");
                    hasError = true;

                    setTimeout(function() {
                        $(".validation-error").remove();
                        $("#newPassword").removeClass("validation-error");
                    }, 4000);
                }

                // Check password strength
                if (!hasError) {
                    let hasUpperCase = /[A-Z]/.test(newPassword);
                    let hasLowerCase = /[a-z]/.test(newPassword);
                    let hasNumbers = /\d/.test(newPassword);
                    let hasSpecial = /[!@#$%^&*]/.test(newPassword);
                    let isLongEnough = newPassword.length >= 8;

                    if (!(hasUpperCase && hasLowerCase && hasNumbers && hasSpecial && isLongEnough)) {
                        e.preventDefault();
                        $("#errorConfirm").after(
                            '<div class="alert alert-danger validation-error mt-3">Please ensure your password meets all requirements.</div>'
                        );
                        $("#newPassword").addClass("is-invalid validation-error");

                        setTimeout(function() {
                            $(".validation-error").remove();
                            $("#newPassword").removeClass("validation-error");
                        }, 4000);
                    }
                }
            });

            // File input handling
            $("#imageInput").change(function() {
                let fileName = $(this).val().split('\\').pop();
                $("#fileName").text(fileName || "No file chosen");

                // Validate file type
                let file = this.files[0];
                if (file) {
                    if (!file.type.match('image.*')) {
                        $("#imageValidation").text("Please select an image file (JPEG, PNG, GIF, etc.)")
                            .show();
                        $(this).val('');
                        $("#fileName").text("No file chosen");
                    } else if (file.size > 5 * 1024 * 1024) { // 5MB limit
                        $("#imageValidation").text("Image must be less than 5MB").show();
                        $(this).val('');
                        $("#fileName").text("No file chosen");
                    } else {
                        $("#imageValidation").text("").hide();
                    }
                }
            });

            // Image form validation
            $("#imageUploadForm").submit(function(e) {
                let fileInput = $("#imageInput")[0];
                if (fileInput.files.length === 0) {
                    e.preventDefault();
                    $("#imageValidation").text("Please select an image to upload").show();

                    setTimeout(function() {
                        $("#imageValidation").hide();
                    }, 4000);
                }
            });

            // Initialize password strength check
            checkPasswordStrength("");
        });
    </script>
@endsection
