@extends('layout.main')
@section('title', 'Q-Bank Offern No List')

@section('main')

    <style>
        .requiredstarcolor {
            color: red;
        }

        .buttondisabled {
            pointer-events: none;
            cursor: default;
        }

        .heading-blue {
            border-bottom: 1px solid #CCC;
            padding-bottom: 5px;
            margin-bottom: 5px;
            color: #2370c2;
            font-size: 20px;
            font-weight: 600 !important;
        }

        .wizard-content .wizard>.steps .step {
            background-color: #eee;
            color: #787676;
            display: inline-block;
            position: absolute;
            top: 0;
            left: 50%;
            margin-left: -24px;
            z-index: 10;
            text-align: center;
        }

        .modalbtnstyle,
        .addrowbtn,
        .applychangesbtn,
        .closebtn {
            background: white;
            color: #006ed0;
            border: none;
            font-weight: 600;
            font-size: 0.7rem;
            line-height: 1.6rem;
            padding: 0.8rem 1.2rem;
        }

        .modalbtnstyle:hover {
            text-decoration: underline;
        }

        .addrowbtn:hover,
        .applychangesbtn:hover,
        .closebtn:hover {
            background-color: #fff;
            box-shadow: 0 0 0 1px rgb(0 0 0 / 15%) inset;
        }

        .disabled {
            display: none;
        }

        .modal-content {
            position: relative;
            display: flex;
            flex-direction: column;
            width: 1359px;
            pointer-events: auto;
            background-color: #fff;
            background-clip: padding-box;
            border: 1px solid rgba(0, 0, 0, .2);
            border-radius: 0.3rem;
            outline: 0;
        }

        .modal {
            padding-right: 870px !important;
        }

        .t-Report-cell,
        .t-Report-colHead {
            border: 1px solid #e6e6e6;
            padding: 8px 12px;
            font-size: 0.8rem;
        }

        .t-Report-colHead {
            border: 1px solid #e6e6e6;
            font-weight: 600;
        }

        .t-Report-colHead2 {
            border: 1px solid #e6e6e6;
            padding: 8px 14px;
            font-weight: 500;
        }

        .t-Button {
            background-color: transparent;
            border: none;
            color: #0076df;
            font-size: 12.8px;
            line-height: 1.6rem;
            padding: 0.1rem 0.6rem;
            font-weight: 500;
        }

        .t-Button:hover {
            box-shadow: 0 0 0 1px rgb(0 0 0 / 15%) inset;
            color: #0076df;
            z-index: 100;
            outline: 0 !important;
            border: none;
        }

        Button:focus {
            outline: 0 !important;
        }

        .t-Button--danger {
            color: #f44336 !important;
        }

        .selectlist {
            -webkit-appearance: none;
            width: 795px;
            -moz-appearance: none;
            border: none;
            text-indent: 0.1rem;
            background-image: url(data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSI0MDAiIGhlaWdodD0iMjAwIiB2aWV3Qm94PSItOTkuNSAwLjUgNDAwIDIwMCIgZW5hYmxlLWJhY2tncm91bmQ9Im5ldyAtOTkuNSAwLjUgNDAwIDIwMCI+PHBhdGggZmlsbD0iIzQ0NCIgZD0iTTE1Ni4yNSA3My43YzAgMS42LS42MTIgMy4yLTEuODI1IDQuNDI1bC01NC40MjUgNTQuNDI1LTU0LjQyNS01NC40MjVjLTIuNDM4LTIuNDM4LTIuNDM4LTYuNCAwLTguODM3czYuNC0yLjQzOCA4LjgzNyAwbDQ1LjU4OCA0NS41NzQgNDUuNTc1LTQ1LjU3NWMyLjQzOC0yLjQzOCA2LjM5OS0yLjQzOCA4LjgzNyAwIDEuMjI2IDEuMjI2IDEuODM4IDIuODI1IDEuODM4IDQuNDEzeiIvPjwvc3ZnPg==);
            background-repeat: no-repeat;
            background-position: 100% 50%;
            background-size: 3.2rem 1.6rem;
            padding-right: 8.2rem;
            color: #202020;
            background-color: #f9f9f9;
            border-color: #c9c4c4 !important;
        }

        /* Style the tab */
        .tab {
            overflow: hidden;
            /* border: 1px solid #ccc; */
            background-color: #f1f1f1;
        }

        /* Style the buttons inside the tab */
        .tab button {
            background-color: inherit;
            float: left;
            border: none;
            outline: none;
            cursor: pointer;
            padding: 3px 22px;
            transition: 0.3s;
            font-size: 14px;
        }

        /* Change background color of buttons on hover */
        .tab button:hover {
            color: #0076df;
        }

        /* Create an active/current tablink class */
        .tab button.active {
            border-bottom: 2px solid #006ed0;
            background-color: transparent;
            color: #006ed0;
            box-shadow: 0 0 0 1px #0076df inset;
        }

        .tab button.active2 {
            border: none;
            border-bottom: 2px solid #006ed0;
            background-color: transparent;
            color: #006ed0;
        }

        /* Style the tab content */
        .tabcontent {
            display: none;
            padding: 6px 12px;
            border: 1px solid #ccc;
            border-top: none;
        }

        .t-Region-headerItems--title h2 {
            border-bottom-right-radius: 0 !important;
            border-bottom-left-radius: 0 !important;
            border-bottom: 1px solid rgba(0, 0, 0, .075);
            width: 100%;
            font-size: 1.0rem;
            font-weight: 500;
            line-height: 2.4rem;
            display: flex;
            align-items: center;
        }

        table {
            width: 100%;
        }

        .voucherhistory_transporttable tr:last-child {
            font-weight: 400;
        }

        .studentledgertaxinfo {
            display: block;
            border: 1px solid rgba(0, 0, 0, .1);
            box-shadow: 0 2px 4px -2px rgb(0 0 0 / 8%);
            margin-bottom: 16px;
        }

        .studentledgertaxinfo table {
            width: 99%;
            margin: 11px 8px 26px 9px;
        }

        .card h2 {
            color: #00c282;
            font-weight: 500;
        }

        .bestSellerRgt {
            float: left !important;
            color: #fff !important;
            background: #00b8ff !important;
            padding: 2px 20px 2px 8px !important;
            margin-top: 0px !important;
            position: relative !important;
        }

        .bestSellerRgt:after {
            content: '';
            width: 0;
            height: 0;
            top: 0;
            position: absolute;
            right: 0;
            border-right: 10px solid #fff;
            border-top: 11px solid transparent;
            border-bottom: 10px solid transparent;
        }

        .card {
            border: 1px solid #00c282;
            font: message-box;
            box-shadow: 0 0 5px #00c282;
        }

        #question-scroll {
            overflow: auto;
            height: 600px;
        }

        table#example23 thead {
            position: sticky;
            top: 0;
            z-index: 5;
        }
    </style>

    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Enter Q-Bank Question</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active">Enter Q-bank Question
                </ol>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            @if (session()->has('success'))
                <div class="alert alert-success">
                    {{ session()->get('success') }}
                </div>
            @endif

            @if (session()->has('errors'))
                <div class="alert alert-danger">
                    {{ session()->get('errors') }}
                </div>
            @endif
        </div>
    </div>

    {{-- <form action="" id="empForm" class="validation-wizard wizard-circle" method="post" enctype="multipart/form-data">
        @csrf --}}
    <div class="row">

        <div class="col-12">
            <div class="card">
                <div class="card-body" style="background: white;">
                    <h2>
                        Enter Your Question For Q-Bank
                    </h2>
                    <hr>
                    <h4 style="color: maroon;">
                        Please click on the Add Question option to record Question. This option available to authorized
                        faculty members only.
                    </h4>
                </div>

                <div id="" class="">
                    <div class="t-Region t-Region--hiddenOverflow a-Tabs-panel apex-rds-after apex-rds-element-selected"
                        id="R237340729468374278" role="tabpanel" aria-labelledby="R237340729468374278_tab"
                        aria-live="polite" aria-hidden="false" style="">
                        <div class="t-Region-header">
                            <div class="t-Region-headerItems t-Region-headerItems--title">
                                <span class="t-Region-headerIcon"><span class="t-Icon " aria-hidden="true"></span></span>

                            </div>
                            <div class="t-Region-headerItems t-Region-headerItems--buttons"><span
                                    class="js-maximizeButtonContainer"></span></div>
                        </div>
                        <div class="t-Region-bodyWrap">
                            <div class="t-Region-body">
                                <div id="question-scroll">
                                    <div class="" id="" data-region-id="">
                                        <table id="example23" class="table color-table dark-table" cellspacing="0"
                                            width="100%">
                                            <thead>

                                                @if ($errors->first('leave_start'))
                                                    <div class="text-danger">
                                                        {{ $errors->first('leave_start') }}
                                                    </div>
                                                @endif

                                                <tr>
                                                    <th class="text-nowrap">SR.No</th>
                                                    <th class="text-nowrap">Course Title</th>
                                                    <th class="text-nowrap"> Teacher </th>
                                                    <th class="text-nowrap">Offer No </th>
                                                    <th class="text-nowrap">Program</th>
                                                    <th class="text-nowrap">Faculty </th>
                                                    <th class="text-nowrap">Offer Type</th>
                                                    <th class="text-nowrap">Action</th>
                                                </tr>
                                            </thead>

                                            <tbody>

                                                @foreach ($offer_no_informations as $key => $item)
                                                    <tr>
                                                        <td>{{ ++$key }}</td>
                                                        <td class="text-nowrap">{{ $item->course_title }}</td>
                                                        <td class="text-nowrap">{{ $item->teacher }}</td>


                                                        @php

                                                            // $offer_no_informations = DB::table('active_offerings')
                                                            //     ->where('offer_no', $item->offer_no)
                                                            //     ->first();

                                                            $getQuestionByofferNoCount = DB::table('qb_questions_fest')->where('course_id', $item->course_id)->limit(32)->get();
                                                        @endphp

                                                        <td class="text-nowrap"> <span
                                                                class="bestSellerRgt">{{ $item->offer_no }} <span
                                                                    style="font-size:16px;background-color: rgb(252, 5, 5);color: #ffffff">
                                                                    ({{ ' Semester: ' . $item->semester_name }})
                                                                </span></span></td>
                                                        <td class="text-nowrap">{{ $item->program_short_name }}</td>
                                                        <td class="text-nowrap">{{ $item->faculty_short_name }}</td>
                                                        <td class="text-nowrap">{{ $item->offer_type }}</td>


                                                        {{-- shariq ui start form above this line --}}
                                                        <td class="text-nowrap">
                                                            <a target="_blank"
                                                                href="{{ url('/f-question/create/' . base64_encode($item->offer_no)) }}"
                                                                class="btn btn-outline-success"> Add Question
                                                                {{ $item->offer_no }} </a> &nbsp;&nbsp;

                                                            <a target="_blank"
                                                                href="{{ url('/f-questions/list/by/t/' . base64_encode($item->offer_no)) }}"
                                                                class="btn btn-outline-info"> View All Question
                                                                {{ $item->offer_no }} </a>

                                                            &nbsp;&nbsp;

                                                              @php
                                                                $isExceptionUser = DB::table('qb_exception_emp')->where(
                                                                    'emp_id',
                                                                    auth()->id(),
                                                                )
                                                                    ->where('status', 1)
                                                                    ->exists();
                                                            @endphp
                                                            @if ($item->faculty_id != 4 || $isExceptionUser)
                                                                <a target="_blank"
                                                                    href="{{ url('/f-question/import/f/' . base64_encode($item->offer_no)) }}"
                                                                    class="btn btn-outline-warning"> Import Question
                                                                    {{ $item->offer_no }} </a>
                                                            @endif

                                                            &nbsp;&nbsp;
                                                            @php
                                                                $switch_On_Or_Off = DB::table('table_qb_on_off')->first()->status;
                                                                $faculty_id = DB::table('active_offerings')
                                                                    ->where('offer_no', $item->offer_no)
                                                                    ->first()->faculty_id;
                                                                $program_id = DB::table('active_offerings')
                                                                    ->where('offer_no', $item->offer_no)
                                                                    ->first()->program_id;
                                                            @endphp

                                                            @if (count($getQuestionByofferNoCount) >= 30)
                                                                @if ($switch_On_Or_Off && in_array($faculty_id, [1, 2, 6, 7, 3, 5]) && !in_array($program_id, [15]))
                                                                    <a target="_blank"
                                                                        href="{{ url('/f-question/paper/list/p/' . base64_encode($item->offer_no)) }}"
                                                                        class="btn btn-outline-danger">Objective Paper List
                                                                    </a>
                                                                @endif
                                                                @if ($switch_On_Or_Off && in_array($program_id, [15]))
                                                                    <a target="_blank"
                                                                        href="{{ url('/f-question/paper/list/p/' . base64_encode($item->offer_no)) }}"
                                                                        class="btn btn-outline-danger">Objective Paper List
                                                                    </a>
                                                                @endif
                                                            @else
                                                                <a href="javascript:void(0)"
                                                                    class="btn btn-outline-danger objectivePaperListButton"
                                                                    data-offer_no="{{ $item->offer_no }}"
                                                                    style="cursor: not-allowed;">Objective Paper List</a>
                                                            @endif

                                                            @if ($switch_On_Or_Off && $faculty_id == '4')
                                                                @if (count($getQuestionByofferNoCount) >= 30)
                                                                    <a target="_blank"
                                                                        href="{{ url('/f-question/paper/list/fop/' . base64_encode($item->offer_no)) }}"
                                                                        class="btn btn-outline-danger">Objective Paper List
                                                                    </a>
                                                                @endif
                                                                <a target="_blank"
                                                                    href="{{ url('/f-questions/subjective/list/by/t/' . base64_encode($item->offer_no)) }}"
                                                                    class="btn btn-outline-danger"> Subjective </a>
                                                            @endif


                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- </form> --}}

    <!--Extra Transport Fee Package Modal -->

@endsection

@section('script')
    <script src="{{ asset('public/assets/node_modules/wizard/jquery.steps.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/wizard/jquery.validate.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/sweetalert2/dist/sweetalert2.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/dropify/dist/js/dropify.min.js') }}"></script>

    <script src="{{ asset('public/assets/node_modules/inputmask/dist/min/jquery.inputmask.bundle.min.js') }}"></script>

    <script>
        var form = $(".validation-wizard").show();

        $(".validation-wizard").steps({
            headerTag: "h6",
            bodyTag: "section",
            transitionEffect: "fade",
            titleTemplate: '<span class="step">#index#</span> #title#',
            labels: {
                finish: "Submit"
            },
            onStepChanging: function(event, currentIndex, newIndex) {
                return currentIndex > newIndex || !(3 === newIndex && Number($("#age-2").val()) < 18) && (
                    currentIndex < newIndex && (form.find(".body:eq(" + newIndex + ") label.error")
                        .remove(), form.find(".body:eq(" + newIndex + ") .error").removeClass("error")),
                    form
                    .validate().settings.ignore = ":disabled,:hidden", form.valid())
            },
            onFinishing: function(event, currentIndex) {
                return form.validate().settings.ignore = ":disabled", form.valid()
            },
            onFinished: function(event, currentIndex) {
                //Swal.fire("Form Submitted!", "Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed lorem erat eleifend ex semper, lobortis purus sed.");
                $("#empForm").submit();
            }
        }), $(".validation-wizard").validate({
            ignore: "input[type=hidden]",
            errorClass: "text-danger",
            successClass: "text-success",
            highlight: function(element, errorClass) {
                $(element).removeClass(errorClass)
            },
            unhighlight: function(element, errorClass) {
                $(element).removeClass(errorClass)
            },
            errorPlacement: function(error, element) {
                error.insertAfter(element)
            },
            rules: {
                email: {
                    email: !0
                }
            }
        })

        $("#searchBtn").click(function() {
            var searchInput = $("#search").val();

            if (searchInput.length > 2) {
                $("#searchEmpForm").submit();
            } else {
                $("#searchError").html('Type minimum 3 characters.');
            }
        });
    </script>

    <script></script>
    <script>
        $('#combine_balance_tab').show();

        function openCity(evt, cityName) {
            var i, tabcontent, tablinks;
            tabcontent = document.getElementsByClassName("tabcontent");
            for (i = 0; i < tabcontent.length; i++) {
                tabcontent[i].style.display = "none";
            }
            tablinks = document.getElementsByClassName("tablinks");
            for (i = 0; i < tablinks.length; i++) {
                tablinks[i].className = tablinks[i].className.replace(" active2", "");
                tablinks[i].className = tablinks[i].className.replace(" active", "");
            }
            document.getElementById(cityName).style.display = "block";
            evt.currentTarget.className += " active";
        }
    </script>
    <script>
        // MAterial Date picker
        $('#mdate').bootstrapMaterialDatePicker({
            weekStart: 0,
            time: false
        });
        $('#date-format').bootstrapMaterialDatePicker({
            format: 'dddd DD MMMM YYYY - HH:mm'
        });
        $('#min-date').bootstrapMaterialDatePicker({
            format: 'DD/MM/YYYY HH:mm',
            minDate: new Date()
        });

        $(document).ready(function() {
            // responsive table

            $('#example23').DataTable({
                responsive: true,
                dom: 'Bfrtip',
                paging: false,
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass(
                'btn btn-primary mr-1');
        });
    </script>
    <script>
        document.addEventListener('click', function(event) {
            // Check if the clicked element has the class 'objectivePaperListButton'
            if (event.target.classList.contains('objectivePaperListButton')) {
                // Optional: Retrieve the dynamic ID if needed
                const rowId = event.target.getAttribute('data-offer_no');

                // SweetAlert alert box
                Swal.fire({
                    title: 'Minimum Questions Required!',
                    text: 'Need a minimum of 30 questions to set up the paper',
                    icon: 'warning',
                    confirmButtonText: 'Okay'
                });
            }
        });
    </script>
@endsection
