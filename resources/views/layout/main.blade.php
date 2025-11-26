

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <!-- Tell the browser to be responsive to screen width -->
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <meta name="description" content="">
    <meta name="author" content="">
    <!-- Favicon icon -->
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 120 120' fill='none'><defs><radialGradient id='cloudGlowLogin' cx='50%' cy='50%' r='60%'><stop offset='0%' stop-color='%234cc9f0' stop-opacity='0.7'/><stop offset='100%' stop-color='%234361ee' stop-opacity='0.2'/></radialGradient><linearGradient id='cloudMainLogin' x1='0' y1='0' x2='120' y2='120' gradientUnits='userSpaceOnUse'><stop stop-color='%234cc9f0'/><stop offset='1' stop-color='%234361ee'/></linearGradient><linearGradient id='cloudAccentLogin' x1='0' y1='60' x2='120' y2='60' gradientUnits='userSpaceOnUse'><stop stop-color='%23f72585'/><stop offset='1' stop-color='%234cc9f0'/></linearGradient></defs><ellipse cx='60' cy='70' rx='48' ry='28' fill='url(%23cloudGlowLogin)'/><path d='M30 80 Q20 60 40 55 Q35 35 60 35 Q80 25 90 50 Q110 50 105 75 Q120 80 100 90 Q90 110 60 100 Q40 110 30 90 Q10 90 30 80 Z' fill='url(%23cloudMainLogin)' stroke='url(%23cloudAccentLogin)' stroke-width='2.5'/><text x='68' y='75' text-anchor='middle' font-family='Orbitron, Arial, sans-serif' font-size='22' font-weight='900' fill='%23fff' letter-spacing='2'>EDU</text><text x='68' y='98' text-anchor='middle' font-family='Orbitron, Arial, sans-serif' font-size='14' font-weight='700' fill='%234cc9f0' letter-spacing='1'>Cloud</text></svg>">

    <title>@yield('title')</title>
    <!-- This page CSS -->
    <!-- chartist CSS -->
    <link href="{{ asset('public/assets/node_modules/morrisjs/morris.css') }}" rel="stylesheet">
    <link rel="stylesheet" type="text/css"
        href="{{ asset('public/assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css') }}">
    <link rel="stylesheet" type="text/css"
        href="{{ asset('public/assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css') }}">

    <link href="{{ asset('public/assets/node_modules/wizard/steps.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('public/assets/node_modules/html5-editor/bootstrap-wysihtml5.css') }}" />
    <link href="{{ asset('public/assets/css/style.css') }}" rel="stylesheet">
    <link href="{{ asset('public/assets/dist/css/pages/form-icheck.css') }}" rel="stylesheet">
    <link href="{{ asset('public/assets/node_modules/icheck/skins/all.css') }}" rel="stylesheet">
    <link href="{{ asset('public/assets/node_modules/bootstrap-daterangepicker/daterangepicker.css') }}"
        rel="stylesheet">
    <link href="{{ asset('public/assets/node_modules/bootstrap-datepicker/bootstrap-datepicker.min.css') }}"
        rel="stylesheet" type="text/css" />
    <link href="{{ asset('public/assets/node_modules/clockpicker/dist/jquery-clockpicker.min.css') }}"
        rel="stylesheet">
    <link href="{{ asset('public/assets/node_modules/sweetalert2/dist/sweetalert2.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
    <!--Toaster Popup message CSS -->
    <link href="{{ asset('public/assets/node_modules/toast-master/css/jquery.toast.css') }}" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="{{ asset('public/assets/dist/css/style.min.css') }}" rel="stylesheet">
    <link href="{{ asset('public/assets/node_modules/select2/dist/css/select2.css') }}" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('public/assets/node_modules/dropify/dist/css/dropify.min.css') }}">
    <link rel="stylesheet" href="{{ asset('path-to-noncritical.css') }}" media="print" onload="this.media='all';">

    <!-- Popup CSS -->
    <link href="{{ asset('public/assets/node_modules/Magnific-Popup-master/dist/magnific-popup.css') }}"
        rel="stylesheet">

    <link href="{{ asset('public/assets/dist/css/pages/user-card.css') }}" rel="stylesheet">

    <link href="{{ asset('public/assets/dist/css/pages/ribbon-page.css') }}" rel="stylesheet">


    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

    <link rel="stylesheet" href="//code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
    <!-- Other head elements -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

    <!-- Dashboard 1 Page CSS -->
    {{--    <link href="{{asset('public/assets/dist/css/pages/dashboard1.css')}}" rel="stylesheet"> --}}
    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>-->
    <!--    <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>-->
    <!--[endif]-->
    <!-- Import Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
<!-- Import Material Icons -->
<link href="https://fonts.googleapis.com/icon?family=Material+Icons+Round" rel="stylesheet">
<!-- Import Animate.css -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
<!-- Import AOS (Animate On Scroll) -->
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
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
        --transition-fast: all 0.15s ease-in-out;
    }

     /* Global Animations */
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.05); }
        100% { transform: scale(1); }
    }

    @keyframes slideInLeft {
        from { transform: translateX(-100px); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }
 body {
        font-family: 'Poppins', sans-serif;
        background-color: #f5f7ff;
        color: var(--dark);
        line-height: 1.6;
    }

        .loader-container2 {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 9999;
        }

        .more-text {
            display: none;
        }

        .more-text-inside {
            display: none;
        }

        span.btnreadmore_dataTb {
            text-wrap: wrap;
        }

        .loader2 {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            border: 4px solid #f3f3f3;
            border-top: 4px solid #3498db;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            animation: spin 2s linear infinite;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }


        @media screen and (max-width:600px) {
            nav.navbar.navbar-expand-lg.navbar-dark.bg-dark {
                position: fixed;
                top: 23px;
                z-index: 999;
                background: transparent !important;
                left: 0px !important;
                padding: 0px !important;
                width: 100%;
            }

            ul.navbar-nav.mr-auto {
                display: flex;
                align-items: center;
            }

            ul.navbar-nav.mr-auto li.nav-item:first-child {
                opacity: 0;
            }

            div#main_nav {
                background: #000;
                padding: 0px 10px;
                margin-top: 17px;
            }

            nav.navbar.navbar-expand-lg.navbar-dark.bg-dark button.navbar-toggler {
                padding: 0 !important;
                border: 0px !important;
                margin-left: 80px;
            }
        }

        .multiple-modals .modal.show {
            display: block !important;
        }

        /* .modal-content {
                width: max-content !important;

            } */

        table.table.table-active {
            height: 330px !important;
            display: block;
            overflow: scroll;
        }

        .modal-dialog.modal-xl {
            margin: 80 auto;
            max-width: 1232px;
        }

        .modal-content {
            /* background-color: white; */
            width: calc(100% - 40px) !important;
            /* Full width minus left and right margins */
            max-height: calc(100vh - 20px) !important;
            /* Full height minus top and bottom margins */
            overflow-y: auto !important;
        }

        .modal-std {
            position: fixed;
            top: 80px;
            /* left: 160px; */
            width: 100% !important;
            margin: 0 auto;
        }

        .modal-std .modal-content {
            height: 630px;
            overflow-y: auto !important;
            /* padding-right: 17px; */
        }

        .btn-clr {
            background-color: #008000;
            color: #ffffff;
            transition: 2s;
            font-size: 14px;
            font-weight: 600;
        }

        .btn-clr:hover {
            transition: 2s;
            color: black;
            background: #fff;
            border: 1px solid #333f4f;
            transition: 2s;
            -webkit-transition-duration: 0.4s;
            transition-duration: 0.4s;
            box-shadow: 0 12px 16px 0 rgba(0, 0, 0, 0.24), 0 17px 50px 0 rgba(0, 0, 0, 0.19);
        }

        .btn-clrs {
            background-color: #00b6ff;
            color: #ffffff;
            transition: 2s;
            font-size: 14px;
            font-weight: 600;
        }


        .btn-clrs:hover {
            transition: 2s;
            color: black;
            background: #fff;
            border: 1px solid #00b6ff;
            transition: 2s;
            -webkit-transition-duration: 0.4s;
            transition-duration: 0.4s;
            box-shadow: 0 12px 16px 0 rgba(0, 0, 0, 0.24), 0 17px 50px 0 rgba(0, 0, 0, 0.19);
        }

        .btn-dangers {
            background-color: #ff0000;
            color: #ffffff;
            transition: 2s;
            font-size: 14px;
            font-weight: 600;
        }

        .btn-dangers:hover {
            transition: 2s;
            color: black;
            background: #fff;
            border: 1px solid #ff0000;
            transition: 2s;
            -webkit-transition-duration: 0.4s;
            transition-duration: 0.4s;
            box-shadow: 0 12px 16px 0 rgba(0, 0, 0, 0.24), 0 17px 50px 0 rgba(0, 0, 0, 0.19);
        }

        .card-box {
            transition: 2s;
            color: #00C292;
            background: #fff;
            border: 1px solid #00C292;
            transition: 2s;
            -webkit-transition-duration: 0.4s;
            transition-duration: 0.4s;
            border-radius: 10px;
            box-shadow: 0 2px 5px 6px rgb(0 0 0 / 2%)
        }

        .card-box:hover {
            /* color: #00C292;
            background: #fff;
            transition: 2s;
            -webkit-transition-duration: 0.4s;
            transition-duration: 0.4s;
            box-shadow: 0 5px 5px 0 #00c292, 0 5px 10px 0 #00c292; */
            box-shadow: 0 5px 10px rgb(0 194 146);
            transition: 2s;
            background: #343a40;
            color: #fff !important;
        }

        .card-box:hover small {
            color: #fff !important;
            transition: 2s;
        }

        .modal {
            padding: 0px !important;
        }


        ul.students-list .students-list-box {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr 1fr;
            gap: 20px;
        }

        ul.students-list .students-list-box .students-list-box-con .card.card-box {
            margin: 0;
        }

        ul.students-list .students-list-box small.text-muted.db {
            width: 197px;
            display: block;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .close {
            color: #aaa;
            background: #16365c;
            float: right;
            font-size: 28px;
            font-weight: bold;
            width: 34px;
            height: 35px;
            margin-bottom: 5px;
            padding: 1px;
            border-radius: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .card {
            border: 1px solid #00c282;
            font: message-box;
            box-shadow: 0 0 5px #00c282;
        }

        .nameBadge {
            float: left !important;
            color: #fff !important;
            background: #f5821e !important;
            padding: 2px 20px 2px 4px !important;
            margin-top: 0px !important;
            position: relative !important;
        }

        .nameBadge:after {
            content: '';
            width: 0;
            height: 0;
            top: 0;
            position: absolute;
            right: 0;
            border-right: 13px solid #fff;
            border-top: 13px solid transparent;
            border-bottom: 13px solid transparent;
        }

        img#emp_picture:hover {
            transform: scale(1.3);
            box-shadow: 0 8px 34px 6px #008000 !important;
            transition: 2s !important;
        }
   /* Footer Variables */
:root {
    --footer-bg: #1a1a2e;
    --footer-text: #f8f9fa;
    --footer-accent: #4361ee;
    --footer-hover: #4895ef;
    --footer-border: rgba(255,255,255,0.1);
    --footer-shadow: 0 -5px 30px rgba(0,0,0,0.2);
}

/* Footer Base Styles */
.footer {
    background: var(--footer-bg);
    color: var(--footer-text);
    padding: 4rem 2rem 2rem;
    position: relative;
    overflow: hidden;
    font-family: 'Poppins', sans-serif;
    box-shadow: var(--footer-shadow);
    border-top: 1px solid var(--footer-border);
    transition: all 0.5s ease;
}

.footer::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: radial-gradient(circle at 75% 50%, rgba(67, 97, 238, 0.1), transparent 70%);
    z-index: 0;
    opacity: 0;
    transition: opacity 0.8s ease;
}

.footer:hover::before {
    opacity: 1;
}

.footer-container {
    max-width: 1200px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 2.5rem;
    position: relative;
    z-index: 1;
}

/* Footer Sections */
.footer-section {
    margin-bottom: 2rem;
    transform: translateY(20px);
    opacity: 0;
    transition: all 0.6s cubic-bezier(0.25, 0.8, 0.25, 1);
}

.footer-section.animated {
    transform: translateY(0);
    opacity: 1;
}

.footer-title {
    color: white;
    font-size: 1.25rem;
    font-weight: 600;
    margin-bottom: 1.5rem;
    position: relative;
    padding-bottom: 0.75rem;
}

.footer-title::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 50px;
    height: 3px;
    background: var(--footer-accent);
    border-radius: 3px;
    transition: width 0.3s ease;
}

.footer-section:hover .footer-title::after {
    width: 80px;
}

/* Footer Links */
.footer-links {
    list-style: none;
    padding: 0;
    margin: 0;
}

.footer-links li {
    margin-bottom: 0.75rem;
}

.footer-links a {
    color: var(--footer-text);
    text-decoration: none;
    font-weight: 400;
    display: flex;
    align-items: center;
    transition: all 0.3s ease;
    opacity: 0.8;
    padding: 0.5rem 0;
    position: relative;
}

.footer-links a::before {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 0;
    height: 1px;
    background: var(--footer-accent);
    transition: width 0.3s ease;
}

.footer-links a:hover {
    color: white;
    opacity: 1;
    transform: translateX(8px);
}

.footer-links a:hover::before {
    width: 20px;
}

.footer-links i {
    margin-right: 10px;
    font-size: 1rem;
    color: var(--footer-accent);
    transition: transform 0.3s ease;
}

.footer-links a:hover i {
    transform: rotate(15deg);
}

/* Contact Info */
.contact-info {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.contact-item {
    display: flex;
    align-items: flex-start;
    margin-bottom: 1rem;
}

.contact-icon {
    background: rgba(67, 97, 238, 0.2);
    width: 36px;
    height: 36px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 1rem;
    flex-shrink: 0;
    transition: all 0.3s ease;
}

.contact-item:hover .contact-icon {
    background: var(--footer-accent);
    transform: rotate(15deg);
}

.contact-icon i {
    color: white;
    font-size: 1rem;
}

.contact-text {
    flex: 1;
}

.contact-text h4 {
    margin: 0 0 0.25rem;
    font-size: 1rem;
    font-weight: 500;
}

.contact-text p, .contact-text a {
    margin: 0;
    color: var(--footer-text);
    opacity: 0.8;
    font-size: 0.9rem;
    transition: all 0.3s ease;
    text-decoration: none;
}

.contact-item:hover .contact-text p,
.contact-item:hover .contact-text a {
    opacity: 1;
    color: white;
}

/* Social Links */
.social-links {
    display: flex;
    gap: 1rem;
    margin-top: 1.5rem;
}

.social-link {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: rgba(255,255,255,0.1);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.1rem;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}

.social-link::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
    transition: 0.5s;
}

.social-link:hover::before {
    left: 100%;
}

.social-link:hover {
    transform: translateY(-5px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.3);
}

.social-link.facebook:hover { background: #3b5998; }
.social-link.twitter:hover { background: #1da1f2; }
.social-link.linkedin:hover { background: #0077b5; }
.social-link.instagram:hover { background: linear-gradient(45deg, #405de6, #5851db, #833ab4, #c13584, #e1306c, #fd1d1d); }
.social-link.youtube:hover { background: #ff0000; }

/* Newsletter */
.newsletter-form {
    margin-top: 1.5rem;
}

.newsletter-input {
    width: 100%;
    padding: 0.75rem 1rem;
    border: none;
    border-radius: 30px;
    background: rgba(255,255,255,0.1);
    color: white;
    font-family: 'Poppins', sans-serif;
    margin-bottom: 1rem;
    transition: all 0.3s ease;
    border: 1px solid rgba(255,255,255,0.1);
}

.newsletter-input:focus {
    outline: none;
    background: rgba(255,255,255,0.2);
    border-color: var(--footer-accent);
    box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.3);
}

.newsletter-btn {
    background: var(--footer-accent);
    color: white;
    border: none;
    padding: 0.75rem 1.5rem;
    border-radius: 30px;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 100%;
}

.newsletter-btn:hover {
    background: var(--footer-hover);
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(67, 97, 238, 0.4);
}

.newsletter-btn i {
    margin-left: 8px;
    transition: transform 0.3s ease;
}

.newsletter-btn:hover i {
    transform: translateX(5px);
}

/* Footer Bottom */
.footer-bottom {
    margin-top: 4rem;
    padding-top: 2rem;
    border-top: 1px solid var(--footer-border);
    text-align: center;
    position: relative;
}

.footer-bottom::before {
    content: '';
    position: absolute;
    top: -1px;
    left: 50%;
    transform: translateX(-50%);
    width: 100px;
    height: 2px;
    background: var(--footer-accent);
}

.copyright {
    font-size: 0.9rem;
    opacity: 0.8;
    margin-bottom: 1rem;
}

.powered-by {
    font-weight: 600;
    color: white;
    transition: all 0.3s ease;
}

.powered-by a {
    color: var(--footer-accent);
    text-decoration: none;
    position: relative;
}

.powered-by a::after {
    content: '';
    position: absolute;
    bottom: -2px;
    left: 0;
    width: 0;
    height: 2px;
    background: var(--footer-accent);
    transition: width 0.3s ease;
}

.powered-by a:hover::after {
    width: 100%;
}

.footer-links-bottom {
    display: flex;
    justify-content: center;
    gap: 1.5rem;
    margin-top: 1rem;
    flex-wrap: wrap;
}

.footer-links-bottom a {
    color: var(--footer-text);
    text-decoration: none;
    font-size: 0.85rem;
    opacity: 0.7;
    transition: all 0.3s ease;
    position: relative;
}

.footer-links-bottom a::after {
    content: '';
    position: absolute;
    bottom: -2px;
    left: 0;
    width: 0;
    height: 1px;
    background: var(--footer-accent);
    transition: width 0.3s ease;
}

.footer-links-bottom a:hover {
    opacity: 1;
    color: white;
}

.footer-links-bottom a:hover::after {
    width: 100%;
}

/* Back to Top Button */
.back-to-top {
    position: fixed;
    bottom: 30px;
    right: 30px;
    width: 50px;
    height: 50px;
    background: var(--footer-accent);
    color: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
    cursor: pointer;
    opacity: 0;
    visibility: hidden;
    transform: translateY(20px);
    transition: all 0.4s ease;
    z-index: 999;
    box-shadow: 0 5px 20px rgba(67, 97, 238, 0.4);
}

.back-to-top.active {
    opacity: 1;
    visibility: visible;
    transform: translateY(0);
}

.back-to-top:hover {
    background: var(--footer-hover);
    transform: translateY(-5px) !important;
}

/* Animations */
@keyframes float {
    0% { transform: translateY(0px); }
    50% { transform: translateY(-10px); }
    100% { transform: translateY(0px); }
}

/* Responsive Design */
@media (max-width: 768px) {
    .footer {
        padding: 3rem 1.5rem 1.5rem;
    }

    .footer-container {
        grid-template-columns: 1fr;
        gap: 2rem;
    }

    .footer-section {
        margin-bottom: 1.5rem;
    }

    .footer-bottom {
        margin-top: 2rem;
        padding-top: 1.5rem;
    }

    .footer-links-bottom {
        flex-direction: column;
        gap: 0.75rem;
    }

    .back-to-top {
        width: 40px;
        height: 40px;
        font-size: 1rem;
        bottom: 20px;
        right: 20px;
    }
}
.page-wrapper{
    margin-top: 70px;
}
#educloud-loader {
    animation: loaderFadeIn 0.7s cubic-bezier(.25,.8,.25,1);
}
@keyframes loaderFadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}
#educloud-loader-bar {
    animation: loaderBarAnim 2.5s cubic-bezier(.785,.135,.15,.86) infinite;
}
@keyframes loaderBarAnim {
    0% { width: 0%; }
    60% { width: 100%; }
    100% { width: 0%; }
}

.toast{
    display: none;
}
.swal2-icon-content{
    display: none !important;
}
    </style>
    @yield('style')

</head>

<body class="horizontal-nav skin-megna fixed-layout">
    <!-- ============================================================== -->
    <!-- Preloader - style you can find in spinners.css -->
    <!-- ============================================================== -->
    <div id="educloud-loader" style="position:fixed;z-index:99999;top:0;left:0;width:100vw;height:100vh;display:flex;flex-direction:column;align-items:center;justify-content:center;background:linear-gradient(120deg,#1a1a2e 0%,#3f37c9 100%);">
    <div style="margin-bottom:32px;">
        <!-- SVG Logo (reuse from your splash) -->
        <svg width="120" height="120" viewBox="0 0 120 120" fill="none">
            <defs>
                <radialGradient id="cloudGlowLoader" cx="50%" cy="50%" r="60%">
                    <stop offset="0%" stop-color="#4cc9f0" stop-opacity="0.7"/>
                    <stop offset="100%" stop-color="#4361ee" stop-opacity="0.2"/>
                </radialGradient>
                <linearGradient id="cloudMainLoader" x1="0" y1="0" x2="120" y2="120">
                    <stop stop-color="#4cc9f0"/>
                    <stop offset="1" stop-color="#4361ee"/>
                </linearGradient>
                <linearGradient id="cloudAccentLoader" x1="0" y1="60" x2="120" y2="60">
                    <stop stop-color="#f72585"/>
                    <stop offset="1" stop-color="#4cc9f0"/>
                </linearGradient>
            </defs>
            <ellipse cx="60" cy="70" rx="48" ry="28" fill="url(#cloudGlowLoader)"/>
            <path d="M30 80 Q20 60 40 55 Q35 35 60 35 Q80 25 90 50 Q110 50 105 75 Q120 80 100 90 Q90 110 60 100 Q40 110 30 90 Q10 90 30 80 Z" fill="url(#cloudMainLoader)" stroke="url(#cloudAccentLoader)" stroke-width="2.5"/>
            <text x="66" y="75" text-anchor="middle" font-family="Orbitron, Arial, sans-serif" font-size="22" font-weight="900" fill="#fff" letter-spacing="2">EDU</text>
            <text x="66" y="98" text-anchor="middle" font-family="Orbitron, Arial, sans-serif" font-size="14" font-weight="700" fill="#fff" letter-spacing="1">Cloud</text>
        </svg>
    </div>
    <div style="font-family:'Orbitron',sans-serif;font-size:2rem;font-weight:900;letter-spacing:2px;color:#fff;text-shadow:0 0 16px #4cc9f0,0 0 32px #4361ee;">EDU Cloud</div>
    <div style="width:240px;height:10px;background:rgba(255,255,255,0.08);border-radius:8px;overflow:hidden;margin-top:32px;box-shadow:0 0 16px #4cc9f0;">
        <div id="educloud-loader-bar" style="height:100%;width:0%;background:linear-gradient(90deg,#4cc9f0,#4361ee,#f72585);box-shadow:0 0 16px #4cc9f0;transition:width 0.3s cubic-bezier(.25,.8,.25,1);"></div>
    </div>
    <div id="educloud-loader-text" style="margin-top:16px;font-family:'Poppins',sans-serif;font-size:1rem;color:#4cc9f0;letter-spacing:1px;">Loading...</div>
</div>
    <!-- ============================================================== -->
    <!-- Main wrapper - style you can find in pages.scss -->
    <!-- ============================================================== -->
    <div id="main-wrapper">
        <!-- ============================================================== -->
        <!-- Topbar header - style you can find in pages.scss -->
        <!-- ============================================================== -->
        @include('components.header')

        <!-- ============================================================== -->
        <!-- End Topbar header -->
        <!-- ============================================================== -->
        <!-- ============================================================== -->
        <!-- Left Sidebar - style you can find in sidebar.scss  -->
        <!-- ============================================================== -->
        @include('components.sidebar')

        <!-- ============================================================== -->
        <!-- End Left Sidebar - style you can find in sidebar.scss  -->
        <!-- ============================================================== -->
        <!-- ============================================================== -->
        <!-- Page wrapper  -->
        <!-- ============================================================== -->
        <div class="page-wrapper">
            <!-- ============================================================== -->
            <!-- Container fluid  -->
            <!-- ============================================================== -->
            <div class="container-fluid">
                <input type="hidden" id="current_page_route_name" class="current_page_route_name"
                    value="{{ Route::currentRouteName() }}">
                <!-- Your other HTML content here -->

                @php
                    use Illuminate\Support\Str;
                    $currentUrl = request()->url();
                @endphp

                @if (Str::contains($currentUrl, 'studentcenter') || Str::contains($currentUrl, 'examination'))
                    <button type="button" class="btn btn-clr" id="btn_search_name_1" style="margin-top: 22px;">Main
                        Search</button>
                @endif

                <!-- Your other HTML content here -->

                @yield('main')

            </div>
            <!-- ============================================================== -->
            <!-- End Container fluid  -->
            <!-- ============================================================== -->
        </div>
        <!-- ============================================================== -->
        <!-- End Page wrapper  -->
        <!-- ============================================================== -->
        <!-- ============================================================== -->
        <!-- footer -->
        <!-- ============================================================== -->
    <footer class="footer">
    <div class="footer-container">
        <div class="footer-section" data-delay="0">
            <h3 class="footer-title">About EDU Cloud</h3>
            <p style="opacity: 0.8; line-height: 1.6; margin-bottom: 1.5rem;">
                EDU Cloud is a comprehensive educational platform developed by Etech Directorate to streamline academic processes and enhance learning experiences.
            </p>
            <div class="social-links">
                <a href="#" class="social-link facebook" title="Facebook"><i class="fab fa-facebook-f"></i></a>
                <a href="#" class="social-link twitter" title="Twitter"><i class="fab fa-twitter"></i></a>
                <a href="#" class="social-link linkedin" title="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                <a href="#" class="social-link instagram" title="Instagram"><i class="fab fa-instagram"></i></a>
                <a href="#" class="social-link youtube" title="YouTube"><i class="fab fa-youtube"></i></a>
            </div>
        </div>

        <div class="footer-section" data-delay="100">
            <h3 class="footer-title">Quick Links</h3>
            <ul class="footer-links">
                <li><a href="#"><i class="fas fa-chevron-right"></i> Home</a></li>
                <li><a href="#"><i class="fas fa-chevron-right"></i> About Us</a></li>
                <li><a href="#"><i class="fas fa-chevron-right"></i> Services</a></li>
                <li><a href="#"><i class="fas fa-chevron-right"></i> Academic Calendar</a></li>
                <li><a href="#"><i class="fas fa-chevron-right"></i> Events</a></li>
                <li><a href="#"><i class="fas fa-chevron-right"></i> News & Updates</a></li>
            </ul>
        </div>

        <div class="footer-section" data-delay="200">
            <h3 class="footer-title">Resources</h3>
            <ul class="footer-links">
                <li><a href="#"><i class="fas fa-chevron-right"></i> Help Center</a></li>
                <li><a href="#"><i class="fas fa-chevron-right"></i> Documentation</a></li>
                <li><a href="#"><i class="fas fa-chevron-right"></i> Tutorials</a></li>
                <li><a href="#"><i class="fas fa-chevron-right"></i> Faculty Portal</a></li>
                <li><a href="#"><i class="fas fa-chevron-right"></i> Student Portal</a></li>
                <li><a href="#"><i class="fas fa-chevron-right"></i> API Documentation</a></li>
            </ul>
        </div>

        <div class="footer-section" data-delay="300">
            <h3 class="footer-title">Contact Us</h3>
            <div class="contact-info">
                <div class="contact-item">
                    <div class="contact-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div class="contact-text">
                        <h4>Address</h4>
                        <p>Etech, Karachi, Pakistan</p>
                    </div>
                </div>
                <div class="contact-item">
                    <div class="contact-icon">
                        <i class="fas fa-phone-alt"></i>
                    </div>
                    <div class="contact-text">
                        <h4>Phone</h4>
                        <a href="tel:+923001234567">+92 300 1234567</a>
                    </div>
                </div>
                <div class="contact-item">
                    <div class="contact-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div class="contact-text">
                        <h4>Email</h4>
                        <a href="mailto:support@educloud.edu.pk">support@educloud.edu.pk</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="footer-section" data-delay="400">
            <h3 class="footer-title">Newsletter</h3>
            <p style="opacity: 0.8; line-height: 1.6; margin-bottom: 1.5rem;">
                Subscribe to our newsletter to receive updates on new features and announcements.
            </p>
            <form class="newsletter-form">
                <input type="email" class="newsletter-input" placeholder="Your email address" required>
                <button type="submit" class="newsletter-btn">
                    Subscribe <i class="fas fa-paper-plane"></i>
                </button>
            </form>
        </div>
    </div>

    <div class="footer-bottom">
        <p class="copyright">
            &copy; 2022 - <?php echo date('Y'); ?> EDU Cloud. All rights reserved.
        </p>
        <p class="powered-by">
            Powered by <strong>Etech Directorate</strong>
        </p>
        <div class="footer-links-bottom">
            <a href="#">Privacy Policy</a>
            <a href="#">Terms of Service</a>
            <a href="#">Cookie Policy</a>
            <a href="#">Sitemap</a>
            <a href="#">Accessibility</a>
        </div>
    </div>
</footer>

<!-- Back to Top Button -->
<div class="back-to-top" id="backToTop">
    <i class="fas fa-arrow-up"></i>
</div>

        <!-- sample modal content NOTICE POPUP -->
        {{-- <div class="modal-container multiple-modals"> --}}
        <div id="page_rights_modal" class="modal bs-example-modal-lg" tabindex="-1" role="dialog"
            aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
            <div class="modal-dialog modal-xl">
                <div class="modal-content card">
                    <div class="modal-header">
                        <h4 style="color: #00c282; font-weight: 600;" class="modal-title">Page Access Rights
                        </h4>
                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                    </div>

                    <div class="modal-body">
                        <div class="container-fluid p-0">
                            <div class="row heading-blue">
                                <h5>Users having Access Rights on Page</h5>
                            </div>
                            <div style="text-align:justify;color:maroon">
                                This page is used to show the users having access rights on the selected page, and you
                                can
                                remove page access right if not needed.<br><br>
                            </div>

                            <table class="table table-active">
                                <thead class="bg-success text-white">
                                    <tr>
                                        <th>Picture</th>
                                        <th>Emp Id</th>
                                        <th>Employee</th>
                                        <th>Project</th>
                                        <th>Faculty</th>
                                        <th>Designation</th>
                                        <th>Assign By</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white" id="page_rights_tbody">

                                </tbody>
                                <thead>
                                    <tr>
                                        <th>Role</th>
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody id="page_rights_role_tbody">

                                </tbody>
                            </table>
                        </div>

                    </div>

                </div>
            </div>
        </div>
        {{-- </div> --}}

        <!-- sample modal content NOTICE POPUP -->
        <div id="role_employees_modal" class="modal bs-example-modal-lg" tabindex="-1" role="dialog"
            aria-labelledby="role_employees_modalLabel" aria-hidden="true" style="display: none;">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header" style="background: green; color: white;">
                        <h4 class="modal-title">Role Employees
                        </h4>
                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                    </div>

                    <div class="modal-body" style="background: #ebe7e7;">
                        <div class="container-fluid p-0">
                            <div class="row heading-blue">
                                <h5>Users having Access Rights on Page</h5>
                            </div>
                            <div style="text-align:justify;color:maroon">
                                This page is used to show the users having access rights on the selected page, and you
                                can
                                remove page access right if not needed.<br><br>
                            </div>

                            <table class="table table-active">
                                <thead>
                                    <tr>
                                        <th>Picture</th>
                                        <th>Emp Id</th>
                                        <th>Employee</th>
                                        <th>Project</th>
                                        <th>Faculty</th>
                                        <th>Designation</th>
                                        <th>Assign By</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody id="role_employees_tbody">

                                </tbody>
                            </table>
                        </div>

                    </div>

                </div>
            </div>
        </div>
        <!-- ============================================================== -->
        <!-- End footer -->
        <!-- ============================================================== -->
    </div>
    <!-- ============================================================== -->
    <!-- End Wrapper -->
    <!-- ============================================================== -->

    <div class="modal modal-std bs-example-modal-lg modal_student_search" tabindex="-1" role="dialog"
        aria-labelledby="myLargeModalLabel" aria-hidden="true" style="display: none;">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="myLargeModalLabel">
                        <b>Student Search ..........</b>
                    </h4>
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×
                    </button>
                </div>

                <div class="modal-body">
                    <h4>Student Searching</h4>
                    <p style="color:#800000">This page is used to search students for related task, and you can search
                        only those students for which you have grant access.</p>

                    <div class="row">
                        <a target="_blank" href="{{ route('all-student-data-search') }}"
                            class="btn btn-clr all_student_report ml-2">Student Report</a>
                        {{--                    <button class="btn btn-primary">Reset</button> --}}

                    </div>

                    <div class="row mt-3 align-items-center">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="control-label">Search Student by Name, Class Code & ID</label>
                                <input type="text" id="code_id_name" name="code_id_name" class="form-control"
                                    placeholder="Search Student by Name, Class Code & ID">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="control-label">Search Student by Father Name</label>
                                <input type="text" id="f_name" class="form-control"
                                    placeholder="Search Student by Father Name">
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="wfirstName2">Student Status </label>
                                <select class="custom-select form-control" id="status" name="country_status">
                                    <option value="" selected="selected">All</option>
                                    <option value="Active">Active</option>
                                    <option value="Inactive">Inactive</option>
                                    <option value="Passout">Passout</option>
                                    <option value="Alumni">Alumni</option>
                                    <option value="Left">Left</option>
                                    <option value="Cancelled">Cancelled</option>
                                    <option value="Transfer">Transfer</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="">
                                <button class="btn btn-clr" id="filter_stud">Search</button>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="studentsContainer" class="bg-light">
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-clr waves-effect text-left"
                        data-dismiss="modal">Close</button>
                </div>

            </div>
        </div>
    </div>

    <!-- ============================================================== -->
    <!-- All Jquery -->
    <!-- ============================================================== -->
    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script>
        AOS.init();
    </script>

    <script src="{{ asset('public/assets/node_modules/jquery/jquery-3.2.1.min.js') }}"></script>

    <!-- Bootstrap popper Core JavaScript -->
    <script src="{{ asset('public/assets/node_modules/popper/popper.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/bootstrap/dist/js/bootstrap.min.js') }}"></script>
    <!-- slimscrollbar scrollbar JavaScript -->
    <script src="{{ asset('public/assets/dist/js/perfect-scrollbar.jquery.min.js') }}"></script>
    <!--Wave Effects -->
    <script src="{{ asset('public/assets/dist/js/waves.js') }}"></script>
    <!--Menu sidebar -->
    <script src="{{ asset('public/assets/dist/js/sidebarmenu.js') }}"></script>
    <!--Custom JavaScript -->
    <script src="{{ asset('public/assets/dist/js/custom.min.js') }}"></script>
    <!-- ============================================================== -->
    <!-- This page plugins -->
    <!-- ============================================================== -->
    <!--morris JavaScript -->
    <script src="{{ asset('public/assets/node_modules/raphael/raphael-min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/morrisjs/morris.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/jquery-sparkline/jquery.sparkline.min.js') }}"></script>
    <link rel="stylesheet" href="{{ asset('public/assets/node_modules/html5-editor/bootstrap-wysihtml5.css') }}" />
    <!-- Popup message jquery -->
    <script src="{{ asset('public/assets/node_modules/toast-master/js/jquery.toast.js') }}"></script>
    <script src="{{ asset('public/assets/moment.js') }}"></script>
    <script src="{{ asset('public/assets/moment-with-locales.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/moment/moment.js') }}"></script>
    <!-- Chart JS -->
    <script src="{{ asset('public/assets/dist/js/dashboard1.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/toast-master/js/jquery.toast.js') }}"></script>
    <script src="{{ asset('public/assets/dist/js/jquery.webticker.min.js') }}"></script>
    <script src="{{ asset('public/assets/dist/js/fastclick.js') }}"></script>
    <script src="{{ asset('public/assets/dist/js/web-ticker.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script>
    {{--    <link href="{{ asset('public/assets/node_modules/select2/dist/js/select2.css') }}" rel="stylesheet"> --}}
    <script src="{{ asset('public/assets/node_modules/select2/dist/js/select2.js') }}"></script>
    <script src="{{ asset('public/assets/js/app.js') }}" defer></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script src="//unpkg.com/alpinejs" defer></script>
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    <script src="{{ asset('public/js/sweetalert.js') }}"></script>

    <script>
// Simulate loading progress (replace with real logic if needed)
let loaderProgress = 0;
const loaderBar = document.getElementById('educloud-loader-bar');
const loaderText = document.getElementById('educloud-loader-text');
const loader = document.getElementById('educloud-loader');

function updateLoader() {
    loaderProgress += Math.random() * 15 + 10;
    if (loaderProgress > 100) loaderProgress = 100;
    loaderBar.style.width = loaderProgress + '%';
    loaderText.textContent = 'Loading... ' + Math.floor(loaderProgress) + '%';
    if (loaderProgress < 100) {
        setTimeout(updateLoader, 200);
    } else {
        setTimeout(() => {
            loader.style.opacity = 0;
            setTimeout(() => loader.style.display = 'none', 500);
        }, 400);
    }
}
document.addEventListener('DOMContentLoaded', updateLoader);
        document.addEventListener('DOMContentLoaded', function() {
    // Animate footer sections on scroll
    const footerSections = document.querySelectorAll('.footer-section');

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const delay = entry.target.getAttribute('data-delay') || 0;
                setTimeout(() => {
                    entry.target.classList.add('animated');
                }, delay);
                observer.unobserve(entry.target);
            }
        });
    }, {
        threshold: 0.1,
        rootMargin: '0px 0px -100px 0px'
    });

    footerSections.forEach(section => {
        observer.observe(section);
    });

    // Back to top button
    const backToTop = document.getElementById('backToTop');

    window.addEventListener('scroll', () => {
        if (window.pageYOffset > 300) {
            backToTop.classList.add('active');
        } else {
            backToTop.classList.remove('active');
        }
    });

    backToTop.addEventListener('click', (e) => {
        e.preventDefault();
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });

    // Add hover effect to footer
    const footer = document.querySelector('.footer');
    footer.addEventListener('mousemove', (e) => {
        const x = e.clientX / window.innerWidth;
        const y = e.clientY / window.innerHeight;
        footer.style.setProperty('--mouse-x', x);
        footer.style.setProperty('--mouse-y', y);
    });
});
        //Inspect element block code

        // let fnPressed = false;
        // let ctrlPressed = false;
        // let altPressed = false;

        // function enableInspectMode() {
        //     return fnPressed && ctrlPressed && altPressed;
        // }

        // function isLiveSite() {
        //     return window.location.hostname.startsWith('ums.hamdard.edu.pk');
        // }

        // function isLocalhost() {
        //     return window.location.hostname.startsWith('localhost');
        // }

        // if (isLiveSite()) {
        //     document.addEventListener('contextmenu', function(event) {
        //         if (!enableInspectMode()) {
        //             event.preventDefault();
        //         }
        //     });

        //     document.addEventListener('keydown', function(event) {
        //         if (event.key === 'Control') ctrlPressed = true;
        //         if (event.key === 'Alt') altPressed = true;

        //         if (event.key === 'F12') {
        //             if (!enableInspectMode()) {
        //                 event.preventDefault();
        //             }
        //         }

        //         if (
        //             (event.ctrlKey && event.shiftKey && event.key === 'I') ||
        //             (event.ctrlKey && event.shiftKey && event.key === 'J') ||
        //             (event.ctrlKey && event.key === 'U')
        //         ) {
        //             if (!enableInspectMode()) {
        //                 event.preventDefault();
        //             }
        //         }
        //     });

        //     document.addEventListener('keyup', function(event) {
        //         if (event.key === 'Control') ctrlPressed = false;
        //         if (event.key === 'Alt') altPressed = false;
        //     });

        //     document.addEventListener('keydown', function(event) {
        //         if (event.key === 'F12' && enableInspectMode()) {
        //             fnPressed = true;
        //         }
        //     });
        // } else if (isLocalhost()) {
        //     console.log('Inspect element is enabled on localhost.');
        // }


        ///////////////////////////////////////////////////////////////////////////////////////



        $(function() {
            $('#chat, #msg, #comment, #todo').perfectScrollbar();
            $('.select2').select2({
                width: 'resolve'
            });
        });

        $(document).ready(function() {
            $.toast({
                heading: 'sdssdsddddddddd',
                text: 'Use the predefined ones, or specify a custom position object.',
                position: 'top-right',
                loaderBg: '#ff6849',
                icon: 'info',
                hideAfter: 3500,
                stack: 6
            });

            $(".btnreadmore_dataTb").hide();

            $(".btnreadmoreTb").click(function() {

                var readmorebtn = $(this).text();
                if (readmorebtn == 'Read more') {
                    $(this).parent().find('span').show();
                    $(this).text('Read less');
                } else {
                    $(this).parent().find('span').hide();
                    $(this).text('Read more');

                }
            });
        });

        /*document.addEventListener('contextmenu', event => event.preventDefault());

         document.onkeydown = function(e) {
             if(event.keyCode == 123) {
                 return false;
             }
             if(e.ctrlKey && e.shiftKey && e.keyCode == 'I'.charCodeAt(0)) {
                 return false;
             }
             if(e.ctrlKey && e.shiftKey && e.keyCode == 'C'.charCodeAt(0)) {
                 return false;
             }
             if(e.ctrlKey && e.shiftKey && e.keyCode == 'J'.charCodeAt(0)) {
                 return false;
             }
             if(e.ctrlKey && e.keyCode == 'U'.charCodeAt(0)) {
                 return false;
             }
         }*/
        var CSRF_TOKEN = $('meta[name="csrf-token"]').attr('content');
        //  Trial Start

        // $("#get_right").click(function () {
        //     var table = $('#rights_to_user_by_permission').DataTable({
        //         processing: true,

        //         serverSide: true,

        //         responsive: true,

        //         ajax: {
        //             url: '/get_page_permission_session'
        //         },
        //         columns: [
        //             {data: 'emp_id', name: 'emp_id'},
        //             {data: 'picture', name: 'picture '},
        //             {data: 'emp_name', name: 'emp_name'},
        //             {data: 'project', name: 'project'},
        //             {data: 'designation', name: 'designation'},
        //             {data: 'action', name: 'action'},

        //         ]
        //     });

        //     $('#permiision-modal').modal('toggle');

        //     /*     $.ajax({
        //              type: "GET",
        //              url: '/get_page_permission_session',
        //              data: {_token: CSRF_TOKEN},
        //              success: function (response) {
        //                  $('#rights_to_user_by_permission').html(response.html);
        //                  $('#permiision-modal').modal('toggle');
        //              }
        //          });*/

        // });

        //  Trial End

        $("#hr_notify").click(function() {
            var html = '';
            $.ajax({
                type: "GET",
                url: '{{ route('notification') }}',
                data: $(this).serialize(),
                success: function(response) {
                    console.log(response);
                    //  var jsonData = JSON.parse(response.data);
                    var html = '';
                    $.each(response.response.data, function(i, v) {
                        console.log(v.note_time)

                        html += '<a href="{{ route('all-notification') }}">';
                        html +=
                            '<div class="btn btn-success btn-circle"><i class="ti-calendar"></i></div>';
                        html += ' <div class="mail-contnet">';
                        html += ' <h5>' + v.title + '</h5> <span class="">' + v.description +
                            '</span> <span class="time">' + moment(v.note_time).format(
                                'MMMM Do YYYY, h:mm:ss a') + '</span>  </div></a>';
                    })
                    $('.message-noti').html(html);
                }
            });
        });

        $(document).ready(function() {

            $('#loginform').submit(function(e) {
                e.preventDefault();
                $.ajax({
                    type: "POST",
                    url: 'login.php',
                    data: $(this).serialize(),
                    success: function(response) {
                        var jsonData = JSON.parse(response);

                        // user is logged in successfully in the back-end
                        // let's redirect
                        if (jsonData.success == "1") {
                            location.href = 'my_profile.php';
                        } else {
                            alert('Invalid Credentials!');
                        }
                    }
                });
            });
        });

        function revokepermission(emp_id, permission_id) {
            swal('Any fool can use a computer')

            if (emp_id != "" && permission_id != "") {

                swal({
                        title: "Are you sure?",
                        text: "Once deleted, user will not be able to view this page!",
                        icon: "warning",
                        buttons: true,
                        dangerMode: true,
                    })
                    .then((willDelete) => {
                        if (willDelete) {

                            $.ajax({
                                type: "POST",
                                url: '/revole/permission',
                                data: {
                                    _token: CSRF_TOKEN,
                                    "emp_id": emp_id,
                                    "permission_id": permission_id
                                },
                                success: function(response) {
                                    console.log(response.status)
                                    if (response.status) {
                                        swal(response.msg, {
                                            icon: "success",
                                        });
                                        $('#permiision-modal').modal('toggle');
                                    }
                                }
                            });
                        } else {
                            swal(response.msg);
                        }
                    });
            }
        }
    </script>

    @yield('script')
</body>

{{-- <script>

    setTimeout(function() {

        jQuery( "ul#sidebarnav li ul.collapse li.ib-hr" ).click(function() {
            if(jQuery('li.ib-hr ul.collapse.in li.ib-hr:has(> ul li)')) {

                    jQuery('li.ib-hr ul.collapse.in li.ib-hr a').removeClass('has-arrow');

                }
        });

    }, 5000);

</script> --}}

{{--
<script type="text/javascript">
    /// some script

    // jquery ready start
    $(document).ready(function() {
        // jQuery code

        //////////////////////// Prevent closing from click inside dropdown
        $(document).on('click', '.dropdown-menu2', function(e) {
            e.stopPropagation();
            // alert("The paragraph was clicked.");
        });

        $('ul.navbar-nav li a a').click();

        // $("ul.navbar-nav li a").click(function(){
        //     alert("The paragraph was clicked.");
        // });

        // make it as accordion for smaller screens
        // if ($(window).width() < 992) {
            $('.dropdown-menu2 a').click(function(e) {
                e.preventDefault();
                if ($(this).next('.submenu2').length) {
                    $(this).next('.submenu2').toggle();
                }
                $('.dropdown2').on('hide.bs.dropdown2', function() {
                    $(this).find('.submenu2').hide();
                })
            });
        // }

    }); // jquery end
</script> --}}


<script type="text/javascript">
    /// some script

    // jquery ready start
    $(document).ready(function() {
        $(document).on('click', '.dropdown-menu', function(e) {
            e.stopPropagation();
        });
        $('.dropdown-menu a').click(function(e) {
            var submenu = $(this).next('.submenu');
            if (submenu.length) {
                e.preventDefault();
                submenu.toggle();
            }
            $('.dropdown').on('hide.bs.dropdown', function() {
                $(this).find('.submenu').hide();
            })
        });
    }); // jquery end
</script>


{{-- GET RIGHTS  --}}

<script>
    $(document).ready(function() {
        $('#get_right_aclon').click(function(e) {
            e.preventDefault();
            $("#loader").show();
            var current_page_route_name = $('#current_page_route_name').val();
            $.ajax({
                url: "{{ route('page-rights-get') }}",
                type: "GET",
                data: {
                    current_page_route_name: current_page_route_name
                },
                success: function(data) {
                    $('#page_rights_tbody').empty().append(data.page_rights_append_row);
                    $('#page_rights_role_tbody').empty().append(data
                        .page_rights_role_tbody);
                    $('#page_rights_modal').modal('show');
                    $("#loader").hide();
                }
            })
        });
    });

    $(document).on('click', '.page_rights_delete', function() {
        var emp_id = $(this).attr('data-emp_id');
        var page_no = $(this).attr('data-page_no');
        // Perform AJAX request to delete the selected items
        $.ajax({
            url: "{{ url('/page/rights/delete') }}",
            type: "GET",
            data: {
                'page_no': page_no,
                'emp_id': emp_id
            },
            success: function(response) {
                if (response.success) {
                    // Perform any necessary actions on success
                    // (e.g., remove the deleted items from the UI)
                    toastr.options = {
                        "showDuration": "300",
                        "hideDuration": "6000",
                        "timeOut": "9000",
                    }
                    toastr.error('Deleted Successfully.');
                    $('#page_rights_delete' + emp_id).remove();
                }
                if (response.error) {
                    toastr.options = {
                        "showDuration": "300",
                        "hideDuration": "6000",
                        "timeOut": "9000",
                    }
                    toastr.error(
                        'Page number not provided. Please provide a valid page number before delete rights.'
                    );
                }
            }
        });
    });


    $(document).on('click', '.page_rights_role_delete', function() {
        var role_id = $(this).attr('data-role_id');
        var page_no = $(this).attr('data-page_no_role');
        // Perform AJAX request to delete the selected items
        $.ajax({
            url: "{{ url('/page/rights/role/delete') }}",
            type: "GET",
            data: {
                'page_no': page_no,
                'role_id': role_id
            },
            success: function(response) {
                if (response.success) {
                    // Perform any necessary actions on success
                    // (e.g., remove the deleted items from the UI)
                    toastr.options = {
                        "showDuration": "300",
                        "hideDuration": "6000",
                        "timeOut": "9000",
                    }
                    toastr.error('Deleted Successfully.');
                    $('#page_rights_role_delete' + role_id).remove();
                }
                if (response.error) {
                    toastr.options = {
                        "showDuration": "300",
                        "hideDuration": "6000",
                        "timeOut": "9000",
                    }
                    toastr.error(
                        'Page number not provided. Please provide a valid page number before delete rights.'
                    );
                }
            }
        });
    });

    // get_role_user
    $(document).on('click', '.get_role_user', function() {
        var role_id = $(this).attr('data-role_id');
        $("#loader").show();

        // Perform AJAX request to delete the selected items
        $.ajax({
            url: "{{ url('/page/rights/get/role/user') }}",
            type: "GET",
            data: {
                'role_id': role_id
            },
            success: function(data) {
                // role_employees_append_row
                $('#role_employees_tbody').empty().append(data.role_employees_append_row);
                $('#role_employees_modal').modal('show');
                $("#loader").hide();
            }
        });
    });



    // ====================================================



    $("#btn_search_name_1").on('click', function() {
        $('.modal_student_search').modal('show');
    })
    $("#btn_search_name_2").on('click', function() {
        $('.modal_student_search').modal('show');
    })

    $("#btn_search_name_2").on('click', function() {
        $('.modal_student_search').modal('show');
    })

    $('#filter_stud').on('click', function(e) {
        // Trigger the initial search on page load or when the search inputs change.
        fetchStudentsall();
    })

    function fetchStudentsall(page = 1) {

        $.ajax({
            url: "{{ route('student-search-name-code-id') }}",
            type: "GET",
            data: {

                data: $('#code_id_name').val(), // Assuming you have an input field with the id "searchInput".
                status: $('#status').val(), // Assuming you have an input field with the id "statusInput".
                f_name: $('#f_name').val(), // Assuming you have an input field with the id "fnameInput".
                pageroute: $("#search_student").closest("form").attr("action"),
                page: page,
                //pageroute:$('.current_page_route_name').val()
            },
            success: function(response) {
                $('#studentsContainer').html(response);
            }
        });
    }

    // Set up event delegation for pagination links.
    $(document).on('click', '#studentsContainer .pagination a', function(e) {
        e.preventDefault();
        let page = $(this).attr('href').split('page=')[1];
        fetchStudentsall(page);
    });
</script>

</html>
