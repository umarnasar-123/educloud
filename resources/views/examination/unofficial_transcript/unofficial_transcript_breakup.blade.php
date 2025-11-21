@extends('layout.main')
@section('title', 'Unofficial Transcript')

@section('main')
    <style>
        .tabcontent {
            display: none;
            padding: 6px 12px;
            border: 1px solid #ccc;
            border-top: none;
        }

        .t-Body-title {
            display: none;
            background: white;
            padding-top: 10px;
            padding-bottom: 2px;
            margin-top: 12px;
        }

        .profiledata {
            display: none;
        }

        .modal-dialog {
            width: 70% !important;
            max-width: 70% !important;
            margin: 0 auto;
            position: fixed;
            left: 0;
            right: 0;
            display: block;
            top: 50%;
            transform: translateY(-50%) !important;
        }
    </style>
    <div class="container-fluid" style="background-color: white;margin-top: -10px;">
        <div class="row page-titles">
            <div class="col-md-5 align-self-center">
                <h4 class="text-themecolor">Student Unofficial Transcript</h4>
            </div>
            <div class="col-md-7 align-self-center text-right">
                <div class="d-flex justify-content-end align-items-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">Student Unofficial Transcript</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    {{-- ****************************************new one************************************************************************                                --}}
    <div class="row" style="margin-top: 2rem;">
        <div class="col-12">
            <div class="card">
                <div class="card-body" style="background: #eeeeee;">
                    <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
                        <tbody>
                            <tr style="border-bottom: 1px solid #CCC;">
                                <td>
                                    <h4 class="card-title heading-blue"> Student Unofficial Transcript</h4>
                                    <span style="text-align: justify;color: maroon;margin-top: -5px;">This page is used to
                                        view and print student unofficial transcript.</span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    {{-- Student Info Form --}}
                    <form action="{{ route('examination-unofficial-transcript-breakup-view') }}" method="GET">
                        <div class="row" style="margin-top: 22px;">
                            <div class="col-md-3">
                                <div class="form-group searchstudentclass">
                                    <input type="text" class="form-control inquiry_id_check keyupupperinput"
                                        id="search_student" name="search_student" placeholder="Search Student by ID"
                                        value="{{ isset($student_id) ? $student_id : '' }}" autocomplete="off"
                                        pattern="^[0-9-( )]+$">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <button type="submit" name="submitbtn" value="submitbtn"
                                    class="btn btn-primary">Search</button>
                            </div>

                        </div>
                    </form>
                    {{-- Student Info Form --}}

                    {{-- Student Info --}}
                    @if ($data != null)
                        <div class="t-Body-title" id="t_Body_title" style="top: 88px;">
                            <div class="t-TabsRegion t-TabsRegion-mod--pill apex-tabs-region js-apex-region"
                                id="R1570039132247568055">
                                <table width="100%">
                                    <tbody>
                                        <tr>
                                            <td style="width:10%;">
                                                @php
                                                    if (isset($student_id)) {
                                                        $student_picture = DB::table('students_pictures')
                                                            ->where('student_id', $student_id)
                                                            ->first();
                                                    }
                                                @endphp
                                                @if (isset($student_picture))
                                                    <img src="data:image/png;base64,{{ chunk_split(base64_encode($student_picture->pic)) }}"
                                                        height="100" width="100"
                                                        style="border: 4px solid #CCC;-webkit-border-radius: 50%;">
                                                @else
                                                    <img style="border: 4px solid #CCC; -moz-border-radius: 4px; -webkit-border-radius: 4px;"
                                                        src="http://cms.hamdard.edu.pk:8080/apex/r/erasoft/700/files/static/v40/blankpic.png"
                                                        height="85" width="85" alt="Student picture is missing"
                                                        title="Pic">
                                                @endif
                                            </td>
                                            <td>
                                                <table>
                                                    <tbody>
                                                        <tr>
                                                            <td>
                                                                <div align="left" style="color:darkblue; font-size:25px;">
                                                                    @if (isset($data->student_name))
                                                                        <b>{{ $data->student_name }} S/D O
                                                                            {{ $data->father_name }}</b>
                                                                </div>
                    @endif
                    </td>
                    </tr>
                    <tr>
                        <td style="color:maroon;padding:0px;">
                            @php
                                if (isset($data->class_code_id)) {
                                    $get_class_code_data = DB::table('main_class_codes')
                                        ->where('class_code_id', $data->class_code_id)
                                        ->first();

                                    if (isset($get_class_code_data)) {
                                        $class_code_id = $get_class_code_data->class_code_id;
                                        $class_code = $get_class_code_data->class_code;
                                        $semester_id = $get_class_code_data->semester_id;
                                        $project_id = $get_class_code_data->project_id;
                                    } else {
                                        $class_code = '';
                                        $semester_id = '';
                                        $class_code_id = '';
                                    }
                                    $get_semester = DB::table('semesters')->where('semester_id', $semester_id)->first();
                                    $get_project = DB::table('projects')->where('project_id', $project_id)->first();
                                }
                            @endphp
                            <div align="left">
                                <b>{{ isset($class_code) ? $class_code : '' }}
                                    @if (isset($get_semester))
                                        ({{ $get_semester->semester_name }})
                                    @else
                                    @endif

                                    @php
                                        $get_faculty = DB::table('all_student_active_vl')
                                            ->where('student_id', $student_id)
                                            ->first();
                                        if (isset($get_faculty)) {
                                            $faculty_id = $get_faculty->faculty_id;
                                            $get_faculty_data = DB::table('faculties')
                                                ->where('faculty_id', $faculty_id)
                                                ->first();
                                            $faculty_name = $get_faculty_data->faculty;
                                        } else {
                                            $faculty_name = '';
                                        }

                                    @endphp

                                    - {{ isset($class_code_id) ? $class_code_id : '' }} -
                                    {{ isset($get_project->project) ? $get_project->project : '' }}
                                    - {{ $faculty_name }}
                                </b>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td style="color:maroon;padding:0px;">
                            <div align="left">
                                <b>{{ isset($data->admission_status) ? $data->admission_status : '' }}
                                    ({{ isset($data->status) ? $data->status : '' }})
                                    Hostel
                                    ({{ isset($data->hostel_status) ? $data->hostel_status : '' }}
                                    {{ isset($data->hostel_dropped_date) ? date('d-M-Y', strtotime($data->hostel_dropped_date)) : '' }})
                                    Transport
                                    ({{ isset($data->transport_status) ? $data->transport_status : '' }}
                                    {{ isset($data->transport_dropped_date) ? date('d-M-Y', strtotime($data->transport_dropped_date)) : '' }})</b>
                            </div>
                        </td>
                    </tr>
                    </tbody>
                    </table>
                    </td>
                    </tr>
                    </tbody>
                    </table>

                    <div class="t-TabsRegion-items" style="min-height: 0px;">
                        <div class="apex-rds-slider">
                            <div class="apex-rds-hover left" style="display: none;"><a> <span
                                        class="a-Icon icon-left-chevron"></span> </a></div>
                            <div class="apex-rds-hover right" style="display: none;"><a> <span
                                        class="a-Icon icon-right-chevron"></span> </a></div>
                        </div>
                        <ul class="t-Tabs t-Tabs--pill a-Tabs" role="tablist"
                            style="white-space: nowrap; overflow-x: hidden;"></ul>

                    </div>
                </div>
            </div>
            {{-- Student Info --}}
            @endif
        </div>
    </div>
    </div>
    </div>
    {{-- No Record Error Message --}}
    @if (isset($show_all_view))
        @if ($show_all_view == false && $search_message == false)
            <div class="nostdrecord">
                Student Not Found
            </div>
        @endif
    @endif
    <div class="row profiledata">

        <?php
        
        foreach ($offer_type as $offer) {
            $assessment_detail = DB::select(
                "
        select
        semester_id,
        a.offer_type,
         (select semester_name from semesters where semester_id=a.semester_id) as Semester,
        course_id,
        offer_no,
        (select course_code from courses where course_id=a.course_id) course_Code,
        (select initcap(course_title) from courses where course_id=a.course_id) course_title,
        (select to_number(credit_hrs) from courses where course_id=a.course_id) credit_hrs,
        total_marks,
        case
            when a.offer_type is not null and a.offer_type='" .
                    $offer->offer_type .
                    "'  then
               ''
          else
                to_char(obtained_marks)
        end obtained_marks,
        case
            when a.offer_type is not null and a.offer_type='" .
                    $offer->offer_type .
                    "'  then
                ''
            else
                to_char(grade)
        end grade,
        case
            when a.offer_type is not null and a.offer_type='" .
                    $offer->offer_type .
                    "'  then
                ''
            else
                to_char(gpa)
        end gpa,
        exam_date
        from students_exams_history a
        where a.student_id='" .
                    $student_id .
                    "'
        and offer_type not in (select offer_type from temporary_not_showing_result
                             where (project_id,faculty_id) in (select project_id,faculty_id from students_Enrollment_report where student_id='" .
                    $student_id .
                    "')
                            )",
            );
        
            //dd($assessment_detail);
        }
        
        $offer_types = DB::select(
            " select distinct a.offer_type from students_exams_history a where a.student_id='" .
                $student_id .
                "'
        and offer_type not in (select offer_type from temporary_not_showing_result
                             where (project_id,faculty_id) in (select project_id,faculty_id from students_Enrollment_report where student_id='" .
                $student_id .
                "') )
                              order by a.offer_type asc",
        );
        
        ?>
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Assessment Detail</h4>
                <div class="col-md-12">

                    <div class="card">
                        <div class="card-body">
                            <section>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="table-responsive ">
                                            <table class="table color-table primary-table">

                                                <tbody>
                                                    <?php
                                                    $tot_cr = 0;
                                                    $tot_obt_marks = 0;
                                                    $tot_marks = 0;
                                                    
                                                    ?>
                                                    @foreach ($offer_types as $types)
                                                        <tr style="background: #008300;color: white;">
                                                            <th>Course ID</th>
                                                            <th>Offer No</th>
                                                            <th>Course Title</th>
                                                            <th>Course Code</th>
                                                            <th>CrHrs</th>
                                                            <th>Exam Date</th>
                                                            <th>Obt Marks</th>
                                                            <th>Total Marks</th>
                                                            <th>Grade</th>
                                                            <th>GPA</th>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="10"
                                                                style="background: #8fd271;font-weight: 600;">
                                                                {{ $types->offer_type }}</td>
                                                        </tr>
                                                        <?php
                                                        $indv_cr = 0;
                                                        $indv_obt_marks = 0;
                                                        $total_marks = 0;
                                                        
                                                        ?>
                                                        @foreach ($assessment_detail as $detail)
                                                            @if ($types->offer_type == $detail->offer_type)
                                                                <tr>
                                                                    <td>{{ $detail->course_id }}</td>
                                                                    <td><a href="javascript:void(0);"
                                                                            onclick="getOfferDetails('{{ $detail->offer_no }}');">
                                                                            {{ $detail->offer_no }}
                                                                        </a>
                                                                    </td>
                                                                    <td>{{ $detail->course_title }}</td>
                                                                    <td>{{ $detail->course_code }}</td>
                                                                    <?php $indv_cr += $detail->credit_hrs;
                                                                    $tot_cr += $detail->credit_hrs; ?>
                                                                    <td>{{ $detail->credit_hrs }}</td>
                                                                    <td>{{ date('d-M-y', strtotime($detail->exam_date)) }}
                                                                    </td>
                                                                    <?php $indv_obt_marks += $detail->obtained_marks;
                                                                    $tot_obt_marks += $detail->obtained_marks; ?>
                                                                    <td>{{ $detail->obtained_marks }}</td>
                                                                    <?php $total_marks += $detail->total_marks;
                                                                    $tot_marks += $detail->total_marks; ?>
                                                                    <td>{{ $detail->total_marks }}</td>
                                                                    <td>{{ $detail->grade }}</td>
                                                                    <td>{{ $detail->gpa }}</td>

                                                                </tr>
                                                            @endif
                                                        @endforeach
                                                        <tr>

                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                            <td style="font-weight: 700;">{{ $indv_cr }}</td>
                                                            <td></td>
                                                            <td style="font-weight: 700;">{{ $indv_obt_marks }}</td>
                                                            <td style="font-weight: 700;">{{ $total_marks }}</td>
                                                            <td></td>
                                                            <td></td>
                                                        </tr>
                                                    @endforeach
                                                    <tr>

                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td style="font-weight: 700;">Grand Total</td>
                                                        <td style="font-weight: 700;">{{ $tot_cr }}</td>
                                                        <td></td>
                                                        <td style="font-weight: 700;">{{ $tot_obt_marks }}</td>
                                                        <td style="font-weight: 700;">{{ $tot_marks }}</td>
                                                        <td></td>
                                                        <td></td>
                                                    </tr>

                                                </tbody>
                                            </table>

                                        </div>
                                        <br>
                                    </div>
                                </div>
                            </section>
                        </div>
                    </div>

                </div>

            </div>
        </div>



    </div>
    </div>

    </div>
    </div>
    <!-- row -->





    <!-- row -->
    <!-- ============================================================== -->
    <!-- End PAge Content -->
    <!-- ============================================================== -->
    <!-- ============================================================== -->
    <!-- Right sidebar -->
    <!-- ============================================================== -->
    <!-- .right-sidebar -->
    <div class="right-sidebar">
        <div class="slimscrollright">
            <div class="rpanel-title"> Service Panel <span><i class="ti-close right-side-toggle"></i></span></div>
            <div class="r-panel-body">
                <ul id="themecolors" class="m-t-20">
                    <li><b>With Light sidebar</b></li>
                    <li><a href="javascript:void(0)" data-skin="skin-default" class="default-theme">1</a></li>
                    <li><a href="javascript:void(0)" data-skin="skin-green" class="green-theme">2</a></li>
                    <li><a href="javascript:void(0)" data-skin="skin-red" class="red-theme">3</a></li>
                    <li><a href="javascript:void(0)" data-skin="skin-blue" class="blue-theme working">4</a></li>
                    <li><a href="javascript:void(0)" data-skin="skin-purple" class="purple-theme">5</a></li>
                    <li><a href="javascript:void(0)" data-skin="skin-megna" class="megna-theme">6</a></li>
                    <li class="d-block m-t-30"><b>With Dark sidebar</b></li>
                    <li><a href="javascript:void(0)" data-skin="skin-default-dark" class="default-dark-theme ">7</a>
                    </li>
                    <li><a href="javascript:void(0)" data-skin="skin-green-dark" class="green-dark-theme">8</a></li>
                    <li><a href="javascript:void(0)" data-skin="skin-red-dark" class="red-dark-theme">9</a></li>
                    <li><a href="javascript:void(0)" data-skin="skin-blue-dark" class="blue-dark-theme">10</a></li>
                    <li><a href="javascript:void(0)" data-skin="skin-purple-dark" class="purple-dark-theme">11</a></li>
                    <li><a href="javascript:void(0)" data-skin="skin-megna-dark" class="megna-dark-theme ">12</a></li>
                </ul>
                <ul class="m-t-20 chatonline">
                    <li><b>Chat option</b></li>
                    <li>
                        <a href="javascript:void(0)"><img src="../public/assets/images/users/1.jpg" alt="user-img"
                                class="img-circle"> <span>Varun Dhavan <small
                                    class="text-success">online</small></span></a>
                    </li>
                    <li>
                        <a href="javascript:void(0)"><img src="../public/assets/images/users/2.jpg" alt="user-img"
                                class="img-circle"> <span>Genelia Deshmukh <small
                                    class="text-warning">Away</small></span></a>
                    </li>
                    <li>
                        <a href="javascript:void(0)"><img src="../public/assets/images/users/3.jpg" alt="user-img"
                                class="img-circle"> <span>Ritesh Deshmukh <small
                                    class="text-danger">Busy</small></span></a>
                    </li>
                    <li>
                        <a href="javascript:void(0)"><img src="../public/assets/images/users/4.jpg" alt="user-img"
                                class="img-circle"> <span>Arijit Sinh <small class="text-muted">Offline</small></span></a>
                    </li>
                    <li>
                        <a href="javascript:void(0)"><img src="../public/assets/images/users/5.jpg" alt="user-img"
                                class="img-circle"> <span>Govinda Star <small
                                    class="text-success">online</small></span></a>
                    </li>
                    <li>
                        <a href="javascript:void(0)"><img src="../public/assets/images/users/6.jpg" alt="user-img"
                                class="img-circle"> <span>John Abraham<small
                                    class="text-success">online</small></span></a>
                    </li>
                    <li>
                        <a href="javascript:void(0)"><img src="../public/assets/images/users/7.jpg" alt="user-img"
                                class="img-circle"> <span>Hritik Roshan<small
                                    class="text-success">online</small></span></a>
                    </li>
                    <li>
                        <a href="javascript:void(0)"><img src="../public/assets/images/users/8.jpg" alt="user-img"
                                class="img-circle"> <span>Pwandeep rajan <small
                                    class="text-success">online</small></span></a>
                    </li>
                </ul>
            </div>
        </div>
    </div>


    <!-- Modal HTML -->
    <div class="modal fade" id="offerModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Offer Details</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <!-- Data from AJAX will be loaded here -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>




    <!-- ============================================================== -->
    <!-- End Right sidebar -->
    <!-- ============================================================== -->
    {{--    </div> --}}
    <!-- ============================================================== -->
    <!-- End Container fluid  -->
    <!-- ============================================================== -->
    {{--    </div> --}}
    <script>
        $('#class_schedules').show();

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

    <script src="{{ asset('/public/public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>

    <script src="{{ asset('/public/public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}">
    </script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>
    <script>
        $(function() {
            $('#myTable').DataTable();
            var table = $('#example').DataTable({
                "columnDefs": [{
                    "visible": false,
                    "targets": 2
                }],
                "order": [
                    [2, 'asc']
                ],
                "displayLength": 25,
                "drawCallback": function(settings) {
                    var api = this.api();
                    var rows = api.rows({
                        page: 'current'
                    }).nodes();
                    var last = null;
                    api.column(2, {
                        page: 'current'
                    }).data().each(function(group, i) {
                        if (last !== group) {
                            $(rows).eq(i).before('<tr class="group"><td colspan="5">' + group +
                                '</td></tr>');
                            last = group;
                        }
                    });
                }
            });
            // Order by the grouping
            $('#example tbody').on('click', 'tr.group', function() {
                var currentOrder = table.order()[0];
                if (currentOrder[0] === 2 && currentOrder[1] === 'asc') {
                    table.order([2, 'desc']).draw();
                } else {
                    table.order([2, 'asc']).draw();
                }
            });
            // responsive table
            $('#config-table').DataTable({
                responsive: true
            });
            $('#example23').DataTable({
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass(
                'btn btn-primary mr-1');
        });
    </script>

@endsection

@section('script')

    @if (isset($show_all_view))
        @if ($show_all_view == true)
            <script>
                $('.t-Body-title').show();
                $('.profiledata').show();
            </script>
        @endif
    @endif


    <script>
        function getOfferDetails(offer_no) {

            var student_id = $('#search_student').val();

            $.ajax({
                url: "{{ route('examination-offer-details') }}", // The route that will handle the request
                type: 'GET',
                data: {
                    offer_no: offer_no,
                    student_id: student_id
                },
                success: function(response) {
                    // Populate the modal with the data from the response
                    $('#offerModal .modal-body').html(response);
                    $('#offerModal').modal('show'); // Show the modal
                }
            });
        }
    </script>
@endsection
