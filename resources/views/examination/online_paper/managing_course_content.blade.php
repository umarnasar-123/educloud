@extends('layout.main')
@section('title', 'Managing Course Contents')

@section('main')

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">

    <style>
        :root {
            --primary: #4361ee;
            --primary-light: #4895ef;
            --secondary: #3f37c9;
            --accent: #f72585;
            --success: #4cc9f0;
            --warning: #f8961e;
            --danger: #ef233c;
            --gray: #6c757d;
            --light: #f8f9fa;
            --dark: #1a1a2e;
            --shadow-md: 0 4px 6px rgba(0, 0, 0, 0.1), 0 1px 3px rgba(0, 0, 0, 0.08);
            --transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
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
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }

        .card-body {
            padding: 2rem;
        }

        .heading-main {
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 1rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid rgba(67, 97, 238, 0.2);
        }

        .info-text {
            color: #800000;
            margin-bottom: 1.5rem;
            line-height: 1.6;
            background: rgba(255, 0, 0, 0.05);
            padding: 1rem;
            border-radius: 8px;
            border-left: 4px solid #800000;
        }

        .section-title {
            font-weight: 700;
            color: var(--dark);
            margin: 1.5rem 0;
            padding-bottom: 0.5rem;
            border-bottom: 1px solid rgba(0, 0, 0, 0.1);
        }

        /* Table Styles */
        .table-responsive {
            border-radius: 12px;
            overflow: hidden;
            box-shadow: var(--shadow-md);
        }

        .table {
            margin-bottom: 0;
            border-collapse: separate;
            border-spacing: 0;
            width: 100%;
        }

        .table thead th {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            border: none;
            padding: 1rem;
            font-weight: 600;
            position: sticky;
            top: 0;
        }

        .table tbody td {
            padding: 1rem;
            border-bottom: 1px solid #eee;
            transition: var(--transition);
            vertical-align: middle;
        }

        .table tbody tr {
            transition: var(--transition);
        }

        .table tbody tr:hover {
            background-color: rgba(67, 97, 238, 0.05);
        }

        .table tbody tr:hover td {
            border-color: var(--primary-light);
            transform: translateX(5px);
        }

        /* Alert Styles */
        .alert {
            border-radius: 8px;
            border: none;
            padding: 1rem 1.5rem;
            margin-bottom: 1.5rem;
            box-shadow: var(--shadow-md);
        }

        .alert-success {
            background: linear-gradient(90deg, #e0ffe7 60%, #e9f0ff 100%);
            color: #00c282;
        }

        .alert-danger {
            background: linear-gradient(90deg, #ffe0e0 60%, #f0e9ff 100%);
            color: #ef233c;
        }

        /* Button Styles */
        .btn {
            border-radius: 8px;
            padding: 0.5rem 1rem;
            font-weight: 600;
            transition: var(--transition);
        }

        .btn-primary {
            background: var(--primary);
            border-color: var(--primary);
        }

        .btn-primary:hover {
            background: var(--secondary);
            border-color: var(--secondary);
            transform: translateY(-2px);
        }

        /* Modal Styles */
        .modal {
            backdrop-filter: blur(5px);
        }

        .modal-content {
            border: none;
            border-radius: 16px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
            overflow: hidden;
            transform: translateY(50px);
            opacity: 0;
            transition: all 0.4s cubic-bezier(0.32, 0.72, 0, 1);
        }

        .modal.show .modal-content {
            transform: translateY(0);
            opacity: 1;
        }

        .modal-header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            border-top-left-radius: 16px;
            border-top-right-radius: 16px;
            padding: 1.5rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .modal-header .close {
            color: white;
            opacity: 0.8;
            transition: var(--transition);
        }

        .modal-header .close:hover {
            opacity: 1;
            transform: rotate(90deg);
        }

        .modal-title {
            font-weight: 700;
        }

        .modal-body {
            padding: 2rem;
        }

        /* Tab Styles */
        .nav-tabs {
            border-bottom: 2px solid #eee;
            margin-bottom: 1.5rem;
        }

        .nav-tabs .nav-item {
            margin-bottom: -2px;
        }

        .nav-tabs .nav-link {
            border: none;
            border-bottom: 3px solid transparent;
            color: var(--gray);
            font-weight: 600;
            padding: 0.75rem 1.5rem;
            transition: var(--transition);
            border-radius: 0;
        }

        .nav-tabs .nav-link:hover {
            color: var(--primary);
            background: rgba(67, 97, 238, 0.05);
        }

        .nav-tabs .nav-link.active {
            color: var(--primary);
            border-bottom-color: var(--primary);
            background: transparent;
        }

        /* Form Styles */
        .form-control {
            border-radius: 8px;
            padding: 0.75rem 1rem;
            border: 1px solid #ddd;
            transition: var(--transition);
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 0.2rem rgba(67, 97, 238, 0.25);
        }

        .textarea_editor {
            min-height: 120px;
            resize: vertical;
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

        .delay-4 {
            animation-delay: 0.4s;
        }

        /* Badge Styles */
        .badge {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: 600;
        }

        .badge-primary {
            background: var(--primary);
            color: white;
        }

        .badge-success {
            background: var(--success);
            color: white;
        }

        .badge-warning {
            background: var(--warning);
            color: white;
        }

        /* Custom Tab Content */
        .tab-content {
            padding: 1.5rem 0;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .card-body {
                padding: 1.5rem;
            }

            .page-titles {
                padding: 1rem;
            }

            .table thead th,
            .table tbody td {
                padding: 0.75rem;
            }

            .modal-body {
                padding: 1.5rem;
            }

            .nav-tabs .nav-link {
                padding: 0.5rem 1rem;
            }
        }
    </style>
    <div class="container-fluid py-4">


        <div class="row animate-fade-in">
            <div class="col-12">
                @if (session()->has('success'))
                    <div class="alert alert-success animate-slide-up">
                        <i class="fas fa-check-circle me-2"></i>{{ session()->get('success') }}
                    </div>
                @endif

                @if (session()->has('errors'))
                    <div class="alert alert-danger animate-slide-up">
                        <i class="fas fa-exclamation-circle me-2"></i>{{ session()->get('errors') }}
                    </div>
                @endif
            </div>
        </div>

        <div class="row animate-fade-in delay-1">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h2 class="heading-main">
                            <i class="fas fa-book me-2" style="margin-right: 10px;"></i>Managing Course Contents
                        </h2>

                        <div class="info-text">
                            <i class="fas fa-info-circle me-2"></i>
                            Teacher can use this page to manage course Objectives, Outlines, Course Learning Outcomes
                            (CLOs), Mapping of CLOs to PLOs etc.
                        </div>

                        <h4 class="section-title">
                            <i class="fas fa-list-alt me-2" style="margin-right: 10px;"></i>Course Contents
                        </h4>

                        <div class="table-responsive animate-slide-up delay-2">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Offer Type</th>
                                        <th>Course Title</th>
                                        <th>Course ID</th>
                                        <th>Offer No</th>
                                        <th>Outlines</th>
                                        <th>CLOs</th>
                                        <th>PLOs</th>
                                        <th>Course Profile</th>
                                        <th>Contents</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if (count($course_content))
                                        @foreach ($course_content as $key => $val)
                                            <tr class="animate-slide-up" style="animation-delay: {{ $key * 0.05 }}s">
                                                <td>{{ $val->offer_type }}</td>
                                                <td>{{ $val->course_title }}</td>
                                                <td>{{ $val->course_id }}</td>
                                                <td><span class="badge badge-primary">{{ $val->offer_no }}</span></td>
                                                <td>{{ $val->weekly_contents }}</td>
                                                <td>{{ $val->clos }}</td>
                                                <td>{{ $val->plos }}</td>
                                                <td><a href="{{ route('course-report-post') }}?id={{ $val->course_id }}"
                                                        target="_blank" class="text-primary"><i class="fas fa-download me-1"
                                                            style="margin-right: 7px;"></i>{{ $val->download_profile }}</a>
                                                </td>
                                                <td>
                                                    <button class="btn btn-primary add-edit"
                                                        data-id="{{ $val->course_id }}" data-clo="{{ $val->clos }}">
                                                        <i class="fas fa-edit me-1"></i>{{ $val->edit_contents }}
                                                    </button>
                                                </td>
                                            </tr>
                                        @endforeach
                                    @else
                                        <tr>
                                            <td colspan="9" class="text-center py-4">
                                                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                                <h4 class="text-muted">No Data Found</h4>
                                                <p class="text-muted">There are no course contents available at this time.
                                                </p>
                                            </td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <!-- sample modal content -->
        <div class="modal bs-example-modal-lg myLargeModalLabel1" tabindex="-1" role="dialog"
            aria-labelledby="myLargeModalLabel" aria-hidden="true" style="display: none;">
            <div class="modal-dialog modal-xl">
                <div class="modal-content">

                    <div class="modal-header">
                        <h4 class="modal-title" id="myLargeModalLabel">Course Content</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                    </div>
                    <div class="modal-body">
                        <div class="card-body">
                            {{--            <h4 class="card-title">Approved List</h4> --}}
                            <ul class="nav nav-tabs customtab2" role="tablist">
                                <li class="nav-item"> <a class="nav-link active" data-toggle="tab" href="#course_objective"
                                        role="tab" aria-selected="true"><span class="hidden-sm-up"></span> <span
                                            class="hidden-xs-down">Course Objective</span></a> </li>
                                <li class="nav-item" id="cloTab" style="display: none"> <a class="nav-link"
                                        data-toggle="tab" href="#course_learning_outcomes" role="tab"
                                        aria-selected="true"><span class="hidden-sm-up"></span> <span
                                            class="hidden-xs-down">Course Learning Outcomes (CLO)</span></a> </li>
                                <li class="nav-item"> <a class="nav-link " data-toggle="tab" href="#course_outline"
                                        role="tab" aria-selected="false"><span class="hidden-sm-up"></span> <span
                                            class="hidden-xs-down">Course Outline</span></a> </li>

                            </ul>
                            <div class="tab-content">

                                <div class="tab-pane active" id="course_objective" role="tabpanel">
                                    <h3>Course Objective</h3>

                                    <h4 class="card-title">Course Objective</h4>
                                    <form method="post" action="{{ route('manage-course-content-post') }}">
                                        @csrf
                                        <input type="hidden" name="course_id" id="form_course_id">
                                        <div class="form-group">
                                            <textarea class="textarea_editor form-control" id="course_objective_textarea" name="course_objective" rows="3"
                                                placeholder="Enter text ..."></textarea>
                                        </div>

                                        <h4 class="card-title">Course Topics / Major Contents</h4>
                                        <div class="form-group">
                                            <textarea class="textarea_editor form-control" id="course_topics_major" name="course_topics_major" rows="3"
                                                placeholder="Enter text ..."></textarea>
                                        </div>

                                        <h4 class="card-title">Recommended Books</h4>

                                        <div class="form-group">
                                            <textarea class="textarea_editor form-control" id="recommended_books" name="recommended_books" rows="3"
                                                placeholder="Enter text ..."></textarea>
                                        </div>

                                        <h4 class="card-title">Delivery Methods</h4>

                                        <div class="form-group">
                                            <textarea class="textarea_editor form-control" id="delivery_methods" name="delivery_methods" rows="3"
                                                placeholder="Enter text ..."></textarea>
                                        </div>

                                        <h4 class="card-title">Assessment Methods</h4>

                                        <div class="form-group">
                                            <textarea class="textarea_editor form-control" id="assessment_methods" name="assessment_methods" rows="3"
                                                placeholder="Enter text ..."></textarea>
                                        </div>
                                        <button class="btn btn-primary">Apply Changes</button>
                                    </form>

                                </div>

                                <div class="tab-pane " id="course_learning_outcomes" role="tabpanel">
                                    <div class="table-responsive form-group col-md-12" style="margin-top: 1rem;">
                                        <table id="tblSaleInvoice" class="table table-striped table-bordered table-sm "
                                            style="text-align: center;">
                                            <thead id="clo_data_head">

                                            </thead>
                                            <tbody id="course_learning_outcomes_data_ajax">
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                <div class="tab-pane " id="course_outline" role="tabpanel" style="min-width: 1086px;">
                                    <div>
                                        <div class="table-responsive" style="margin-top: 1rem;">
                                            <form method="POST" action="{{ route('course-outline-post') }}">
                                                @csrf
                                                <input type="hidden" name="course_id" id="form_course_outline_id">
                                                <table id="tblSaleInvoice" class="table table-striped table-bordered"
                                                    style="text-align: center;">
                                                    <thead>
                                                        <tr align="center">
                                                            <td style="width: 3px;"><a id="btnAddGrid" title="Add"
                                                                    class="btn btn-xs btn-primary"
                                                                    href="javascript:void(0);">Add</a>
                                                            </td>
                                                            <td style="width: 120px;">Week No</td>
                                                            <td style="width: 300px;">Topic</td>
                                                            <td style="width: 120px;">CLOs</td>
                                                            <td style="width: 120px;">Delivery Method</td>
                                                            <td style="width: 120px;">Assessment Method</td>
 <td style="width: 3px;"><a id="btnAddGrid" title="Add"
                                                                    class="btn btn-xs btn-primary"
                                                                    href="javascript:void(0);">Add</a>
                                                            </td>
                                                        </tr>
                                                    </thead>

                                                    <tbody id="course_outline_data_ajax">




                                                        <tr id="grid_row_1" data-row_id="1">
                                                            <td>
                                                                <a onclick="removeRow(this);" title="Remove"
                                                                    style="height:30px" class="btn btn-xs btn-danger"
                                                                    href="javascript:void(0);">Remove</a>
                                                            </td>
                                                            <td>
                                                                <input style="min-width: 100px;" type="number" required
                                                                    class="form-control fpDecimal"
                                                                    name="course_outline[1][week]"
                                                                    placeholder="only number" value="" />
                                                            </td>
                                                            <td>
                                                                <input style="min-width: 300px;" type="text" required
                                                                    class="form-control " name="course_outline[1][topic]"
                                                                    value="" />
                                                            </td>
                                                            <td>
                                                                <input style="min-width: 100px;" type="text" required
                                                                    class="form-control fpDecimal"
                                                                    name="course_outline[1][clos]" id="d_date_1"
                                                                    value="" />
                                                            </td>
                                                            <td>
                                                                <input style="min-width: 100px;" type="text" required
                                                                    class="form-control fpDecimal"
                                                                    name="course_outline[1][delivery]" value="" />
                                                            </td>
                                                            <td>
                                                                <input style="min-width: 100px;" type="text" required
                                                                    class="form-control fpDecimal"
                                                                    name="course_outline[1][assessment]" value="" />
                                                            </td>
<td>
                                                                <a onclick="removeRow(this);" title="Remove"
                                                                    style="height:30px" class="btn btn-xs btn-danger"
                                                                    href="javascript:void(0);">Remove</a>
                                                            </td>
                                                        </tr>

                                                    </tbody>
                                                </table>
                                                <button type="submit" class="btn btn-success mr-2">Submit</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>

                            </div>

                        </div>
                    </div>
                    {{-- <div class="modal-footer">
                                <button type="submit" class="btn btn-success mr-2">Submit</button>
                                <button type="button" class="btn btn-danger waves-effect text-left" data-dismiss="modal">Close</button>
                            </div>
                            </form> --}}
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>
        <!-- /.modal -->




        <!-- Bloom Modal  -->
        <div class="modal bloomModal" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel"
            aria-hidden="true" style="display: none;">
            <div class="modal-dialog modal-xl">
                <div class="modal-content">

                    <div class="modal-header">
                        <h4 class="modal-title" id="myLargeModalLabel">Bloom's Taxonomy</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                    </div>
                    <div class="modal-body">
                        <img src="{{ asset('public/learning_domain.png') }}">

                        @php
                            $bloom_query = \DB::select("select
case
  when substr(domain_id,1,1)='C' then
       'Cognitive (Knowledge and Understanding)'
  when substr(domain_id,1,1)='A' then
       'Affective (Attitudes and Values)'
 when substr(domain_id,1,1)='P' then
       'Psychomotor (skills)'
end Learning_Level,
DOMAIN_ID,
       DOMAIN,
       ATTRIBUTE,
       KEYWORDS,
       EXAMPLE
  from TAXONOMY_DOMAIN
order by sno");

                            $bloom_query_title = \DB::select("SELECT learning_level
FROM (
    SELECT DISTINCT (
        CASE
            WHEN SUBSTR(domain_id, 1, 1) = 'C' THEN 'Cognitive (Knowledge and Understanding)'
            WHEN SUBSTR(domain_id, 1, 1) = 'A' THEN 'Affective (Attitudes and Values)'
            WHEN SUBSTR(domain_id, 1, 1) = 'P' THEN 'Psychomotor (skills)'
        END
    ) AS learning_level
    FROM TAXONOMY_DOMAIN
)
ORDER BY learning_level");

                        @endphp

                        <div class="table-responsive form-group col-md-12" style="margin-top: 1rem;">
                            <table id="tblSaleInvoice" class="table table-striped table-bordered table-sm "
                                style="text-align: center;">
                                <thead>
                                    <tr style="background: black; color: white">
                                        <td>ID</td>
                                        <td>Domain</td>
                                        <td>Attribute</td>
                                        <td>Keywords</td>
                                        <td>Example</td>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($bloom_query_title as $bqt)
                                        <tr>
                                            <td colspan="5" style="text-align: left; color:#00c292">
                                                <strong>{{ $bqt->learning_level }}</strong></td>
                                        </tr>
                                        @foreach ($bloom_query as $bq)
                                            @if ($bq->learning_level == $bqt->learning_level)
                                                <tr>
                                                    <td>{{ $bq->domain_id }}</td>
                                                    <td>{{ $bq->domain }}</td>
                                                    <td style="text-align: left">{{ $bq->attribute }}</td>
                                                    <td style="text-align: left">{{ $bq->keywords }}</td>
                                                    <td style="text-align: left">{{ $bq->example }}</td>
                                                </tr>
                                            @endif
                                        @endforeach
                                    @endforeach
                                    <tr>
                                        <td colspan="5" style="text-align: left; color: #800000;">&nbsp;</td>
                                    </tr>
                                    <tr>
                                        <td colspan="5" style="text-align: left; color: #800000; font-size: 20px;">CLO
                                            to PLO Mapping Guidelines</td>
                                    </tr>
                                    <tr>
                                        <td colspan="5" style="text-align: left; color: #800000;">
                                            Each CLO is allowed to map to more than one PLO. However, one PLO has to address
                                            to one bloom such as P1, C1 or A1.<br>
                                            As a rule of thumb, PLO-1 to PLO-3 only assess the cognitive part and PLO-4 to
                                            PLO-10 assess both aﬀective and psychomotor part.<br>
                                            PLO-1 is mandatory (Core Courses). Each course must have at least three ( 3 )
                                            elements of the PLO including PLO-1.<br>
                                            Overall, the program must meet at least two (2) domains of cognitive domain and
                                            one of psychomotor or affective domain.<br>
                                            To reach a level of psychomotor P5 and above, it is proposed that cognitive
                                            level is at a level at least C5<br>
                                            Taxonomy Level achieved for an advanced course in the same field (example:
                                            Calculus and Calculus Continued) must not be less than level taxonomy previous
                                            courses.
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>
        <!-- Bloom Modal  -->



        <!-- Add / Edit Learning Outcome  -->
        <div class="modal learning_outcome" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel"
            aria-hidden="true" style="display: none;">
            <div class="modal-dialog modal-xl">
                <div class="modal-content">

                    <div class="modal-header">
                        <h4 class="modal-title" id="myLargeModalLabel">Course Outcomes</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                    </div>
                    <div class="modal-body" id="courseOutcomesData">

                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>
        <!-- Add / Edit Learning Outcome  -->



        <!-- clo plo mapping  -->
        <div class="modal cloplomapping" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel"
            aria-hidden="true" style="display: none;">
            <div class="modal-dialog modal-xl">
                <div class="modal-content">

                    <div class="modal-header">
                        <h4 class="modal-title" id="myLargeModalLabel">CO To PO Mapping</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                    </div>
                    <div class="modal-body" id="courseCoPoMappingData">

                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>
        <!-- clo plo mapping  -->

    @endsection
    @section('script')

        <script>
            var $grid_row = size = jQuery('#tbl_posts >tbody >tr').length + 2;

            $(document).on('click', '#btnAddGrid', function() {
                $html = '';
                $html += '<tr id="grid_row_' + $grid_row + '" data-row_id="' + $grid_row + '">';
                $html +=
                    '<td><a onclick="removeRow(this);" title="Remove" class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a></td>';
                $html += '</td>';
                $html += '<td>';
                $html +=
                    '<input style="min-width: 100px;" required type="number" class="form-control fpDecimal"  name="course_outline[' +
                    $grid_row + '][week]" id="week_' + $grid_row + '" value="" />';
                $html += '</td>';
                $html += '<td>';
                $html +=
                    '<input type="text" style="min-width: 300px;" required class="form-control" name="course_outline[' +
                    $grid_row + '][topic]" id="topic_' + $grid_row + '"/>';
                $html += '</td>';
                $html += '<td>';
                $html +=
                    '<input  style="min-width: 100px;" required type="text" class="form-control fPDecimal" name="course_outline[' +
                    $grid_row + '][clos]" id="clos_' + $grid_row + '" value="" />';
                $html += '</td>';
                $html += '<td>';
                $html +=
                    '<input  style="min-width: 100px;" required type="text" class="form-control fPDecimal" name="course_outline[' +
                    $grid_row + '][delivery]" id="delivery_' + $grid_row + '" value="" />';
                $html += '</td>';
                $html += '<td>';
                $html +=
                    '<input  style="min-width: 100px;" required type="text" class="form-control fPDecimal" name="course_outline[' +
                    $grid_row + '][assessment]" id="assessment_' + $grid_row + '" value="" />';
                $html += '</td>';
                $html +=
                    '<td><a onclick="removeRow(this);" title="Remove" class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a></td>';
                $html += '</tr>';

                $('#tblSaleInvoice tbody').append($html);
                // setFieldFormat();
                // $('#student_work_' + $grid_row).select2({width: 'resolve'});
                $grid_row++;
            });


            function removeRow($obj) {
                //console.log($obj);
                var $row_id = $($obj).parent().parent().data('row_id');
                $('#grid_row_' + $row_id).remove();
                // calculateTotal();
            }
            $('#loader').hide();


            $(".add-edit").on('click', function() {

                var course_id = $(this).attr('data-id');
                $('#form_course_id').val(course_id);
                $('#form_course_outline_id').val(course_id);
                //alert(course_id);
                $('.myLargeModalLabel1').modal('show');
            })

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $('.add-edit').on('click', function() {
                // console.log();
                var course_id = $(this).attr('data-id');
                //var data_clo= $(this).attr('data-clo');

                $('#course_learning_outcomes_data_ajax').html('');

                $.ajax({
                    type: "POST",
                    url: '{{ route('course-id-post') }}',
                    data: {
                        course_id: course_id
                    },
                    success: function(response) {

                        $('#course_objective_textarea').val(response[1][0]['course_objectives']);
                        $('#course_topics_major').val(response[1][0]['course_topics']);
                        $('#recommended_books').val(response[1][0]['recomended_books']);
                        $('#delivery_methods').val(response[1][0]['delivery_methods']);
                        $('#assessment_methods').val(response[1][0]['assessment_methods']);

                        $('#clo_data_head').html(response[4]);


                        $('#course_outline_data_ajax').html(response[0]);

                        $('#course_learning_outcomes_data_ajax').html(response[2]);

                        if (response[3] == 'Y') {
                            $("#cloTab").show();
                            //$("#course_learning_outcomes").hide();
                        } else {
                            $("#cloTab").hide();
                            //$("#course_learning_outcomes").hide();
                        }
                    }
                });
            })



            function courseOutcomesData(course_id) {

                var course_id = course_id;
                $("#courseOutcomesData").html('<img src="{{ asset('public/loading_icon/loading_icon.gif') }}" width="10%">');

                $.ajax({
                    type: "POST",
                    url: '{{ route('course-learning-outcomes') }}',
                    data: {
                        course_id: course_id
                    },
                    success: function(response) {
                        $('#courseOutcomesData').html(response);
                    }
                });
            }


            function co_ac() {

                var co_course_id = $("#co_course_id").val();
                var data_rowid = $(".clo_cus").attr('data-rowid');


                var rowidArray = [];
                jQuery('#co_table .clo_cus').each(function() {
                    // Check if the element is an input or select element
                    if (jQuery(this).attr('data-rowid')) {
                        // Get the value of the input or selected option
                        var value = jQuery(this).attr('data-rowid');

                        // Push the value to the array
                        rowidArray.push(value);
                    }
                });


                var valuesArray = [];
                jQuery('#co_table .clo_cus').each(function() {
                    // Check if the element is an input or select element
                    if (jQuery(this).is('input') || jQuery(this).is('select')) {
                        // Get the value of the input or selected option
                        var value = jQuery(this).val() || jQuery(this).find('option:selected').val();

                        // Push the value to the array
                        valuesArray.push(value);
                    }
                });


                var resultArray = [];

                jQuery.each(valuesArray, function(index, value) {
                    if (index % 2 === 0) {
                        // Assuming even indices are keys and odd indices are values
                        var resultObject = {
                            cloDesc: valuesArray[index + 1],
                            cloName: value,
                            keyArrat: rowidArray[index / 2] // Using index / 2 to match the keyArray index
                        };
                        resultArray.push(resultObject);
                    }
                });

                $.ajax({
                    type: "POST",
                    url: '{{ route('course-learning-outcomes-store') }}',
                    data: {
                        formData: resultArray,
                        co_course_id: co_course_id
                    },
                    success: function(response) {
                        $('#courseOutcomesData').html(response[0]);
                        $('#course_learning_outcomes_data_ajax').html(response[1]);
                    }
                });
            }


            function co_addRow() {

                var table = document.getElementById("co_table").getElementsByTagName('tbody')[0];
                var rows = table.getElementsByTagName('tr');

                // Check if there are at least 3 rows
                if (rows.length > 0) {
                    var newRow = table.insertRow(rows.length - 2); // Insert before the 3rd last row

                    // Add cells to the new row (adjust the number of cells based on your columns)
                    var cell1 = newRow.insertCell(0);
                    var cell2 = newRow.insertCell(1);
                    var cell3 = newRow.insertCell(2);

                    // Set cell content (you can customize this as needed)
                    cell1.innerHTML =
                        '<select class="form-control clo_cus" style="width: 100px;">                    <option value=""></option><option value="CLO-1">CLO-1</option><option value="CLO-2">CLO-2</option><option value="CLO-3">CLO-3</option><option value="CLO-4">CLO-4</option><option value="CLO-5">CLO-5</option><option value="CLO-6">CLO-6</option><option value="CLO-7">CLO-7</option><option value="CLO-8">CLO-8</option><option value="CLO-9">CLO-9</option><option value="CLO-10">CLO-10</option><option value="CLO-11">CLO-11</option><option value="CLO-12">CLO-12</option><option value="CLO-13">CLO-13</option><option value="CLO-14">CLO-14</option><option value="CLO-15">CLO-15</option></select>';
                    cell2.innerHTML = '<input type="text" class="form-control clo_cus" data-rowid="0" value="">';
                    cell3.innerHTML =
                        '<a href="javascript:" class="form-control btn-danger" onclick="co_delRow(\'blank\');">Delete</a>';
                } else {
                    var newRow = table.insertRow(); // Insert before the 3rd last row

                    // Add cells to the new row (adjust the number of cells based on your columns)
                    var cell1 = newRow.insertCell(0);
                    var cell2 = newRow.insertCell(1);
                    var cell3 = newRow.insertCell(2);

                    // Set cell content (you can customize this as needed)
                    cell1.innerHTML =
                        '<select class="form-control clo_cus" style="width: 100px;">                    <option value=""></option><option value="CLO-1">CLO-1</option><option value="CLO-2">CLO-2</option><option value="CLO-3">CLO-3</option><option value="CLO-4">CLO-4</option><option value="CLO-5">CLO-5</option><option value="CLO-6">CLO-6</option><option value="CLO-7">CLO-7</option><option value="CLO-8">CLO-8</option><option value="CLO-9">CLO-9</option><option value="CLO-10">CLO-10</option><option value="CLO-11">CLO-11</option><option value="CLO-12">CLO-12</option><option value="CLO-13">CLO-13</option><option value="CLO-14">CLO-14</option><option value="CLO-15">CLO-15</option></select>';
                    cell2.innerHTML = '<input type="text" class="form-control clo_cus" data-rowid="0" value="">';
                    cell3.innerHTML =
                        '<a href="javascript:" class="form-control btn-danger" onclick="co_delRow(\'blank\');">Delete</a>';
                }


            }


            function co_delRow(id) {
                var id = id;
                var co_course_id = $("#co_course_id").val();


                /*var row = $('a.removeButton').closest('tr');

                // Log or perform actions with the row
                console.log("Clicked row:", row);

                row.remove();

                return false;*/

                $('#course_learning_outcomes_data_ajax').html('');

                $.ajax({
                    type: "POST",
                    url: '{{ route('course-learning-outcomes-delete') }}',
                    data: {
                        id: id,
                        co_course_id: co_course_id
                    },
                    success: function(response) {
                        $('#courseOutcomesData').html(response[0]);
                        $('#course_learning_outcomes_data_ajax').html(response[1]);
                    }
                });
            }


            /* Co Po Mapping */
            function courseCoPoMappingData(course_id) {

                var course_id = course_id;
                $("#courseCoPoMappingData").html(
                '<img src="{{ asset('public/loading_icon/loading_icon.gif') }}" width="10%">');

                $.ajax({
                    type: "POST",
                    url: '{{ route('course-copo-mapping') }}',
                    data: {
                        course_id: course_id
                    },
                    success: function(response) {
                        $('#courseCoPoMappingData').html(response);
                    }
                });
            }

            function cloplo_ac() {
                var co_course_id = $("#co_course_id").val();

                var tableData = [];

                // Iterate through each row with class "get_data"
                jQuery('.get_data').each(function() {
                    var cloName = jQuery(this).find('td:first').text();
                    var cloDesc = jQuery(this).find('td:eq(1)').text();
                    var rowid = jQuery(this).find('.clo_plo').data('rowid');

                    // Create an array to store select values
                    var selectValues = [];
                    jQuery(this).find('.clo_plo').each(function() {
                        selectValues.push(jQuery(this).val());
                    });

                    // Create an object for the current row
                    var rowData = {
                        CLO_name: cloName,
                        CLO_Desc: cloDesc,
                        selectValues: selectValues,
                        rowid: rowid
                    };

                    // Push the object to the tableData array
                    tableData.push(rowData);
                });

                $.ajax({
                    type: "POST",
                    url: '{{ route('course-copo-mapping-store') }}',
                    data: {
                        formData: tableData,
                        co_course_id: co_course_id
                    },
                    success: function(response) {
                        $('#courseCoPoMappingData').html(response[0]);
                        $('#course_learning_outcomes_data_ajax').html(response[1]);
                    }
                });
            }
            /* Co Po Mapping */


            function getDept() {
                // console.log();
                $('#program').html('');
                let faculty_id = $('#faculty_id').val();

                $option = '<option selected disabled>-- Select Module --</option>';
                $.ajax({
                    type: "POST",
                    url: '{{ route('getexamdept') }}',
                    data: {
                        faculty_id: faculty_id
                    },
                    success: function(response) {
                        $('#loader').hide();
                        var html = '';
                        // console.log(html);
                        // console.log(response.data.data.emp_id);
                        $("#department").empty();
                        $("#department").append("<option value=''>- select -</option>");
                        $.each(response.response.data, function(i, v) {
                            //console.log(v.offer_id);
                            //console.log(html);
                            $("#department").append("<option value='" + v.department_id + "'>" + v
                                .department_name + "</option>");
                        })
                    }
                });
            }

            function getPrg() {
                // console.log();
                $('#program').html('');
                let department = $('#department').val();
                //console.log(department);
                $option = '<option selected disabled>-- Select Module --</option>';
                $.ajax({
                    type: "POST",
                    url: '{{ route('getexamprg') }}',
                    data: {
                        department: department
                    },
                    success: function(response) {
                        var html = '';
                        // console.log(html);
                        // console.log(response.data.data.emp_id);
                        $("#programs").empty();
                        $("#programs").append("<option value=''>- select -</option>");
                        $.each(response.response.data, function(i, v) {
                            //console.log(v.program_id);
                            //console.log(html);
                            $("#programs").append("<option value='" + v.program_id + "'>" + v
                                .program_short_name + "</option>");
                        })
                    }
                });
            }

            function getFclty() {
                // console.log();
                $('#programs').html('');
                let faculty_id = $('#programs').val();
                //console.log(faculty_id);
                $option = '<option selected disabled>-- Select Module --</option>';
                $.ajax({
                    type: "POST",
                    url: '{{ route('getfacultyprg') }}',
                    data: {
                        faculty_id: faculty_id
                    },
                    success: function(response) {
                        var html = '';
                        //console.log(response);
                        // console.log(response.data.data.emp_id);
                        $("#programs").empty();
                        $("#programs").append("<option value=''>- select -</option>");
                        $.each(response.response.data, function(i, v) {
                            //console.log(v.program_id);
                            //console.log(html);
                            $("#programs").append("<option value='" + v.program_id + "'>" + v
                                .program_short_name + "</option>");
                        })
                    }
                });
            }

            function getexambatch() {
                // console.log();
                let program = $('#programs').val();
                let project_id = $('#project_id').val();
                // console.log(project_id);
                $option = '<option selected disabled>-- Select Module --</option>';
                $.ajax({
                    type: "POST",
                    url: '{{ route('getexambatch') }}',
                    data: {
                        program: program,
                        project_id: project_id
                    },
                    success: function(response) {
                        var html = '';
                        // console.log(html);
                        // console.log(response.data.data.emp_id);
                        $("#batch").empty();
                        $("#batch").append("<option value=''>- select -</option>");
                        $.each(response.response.data, function(i, v) {
                            // console.log(v.program_id);
                            //console.log(html);
                            $("#batch").append("<option value='" + v.class_code_id + "'>" + v.class_code +
                                "</option>");
                        })
                    }
                });
            }

            function getexamcourse() {
                // console.log();
                let batch = $('#batch').val();

                // console.log(project_id);\
                $.ajax({
                    type: "POST",
                    url: '{{ route('getexamcourse') }}',
                    data: {
                        batch: batch
                    },
                    success: function(response) {
                        var html = '';
                        // console.log(html);
                        // console.log(response.data.data.emp_id);
                        $("#course").empty();
                        $("#course").append("<option value=''>- select -</option>");
                        $.each(response.response.data, function(i, v) {
                            //console.log(v.program_id);
                            //console.log(html);
                            $("#course").append("<option value='" + v.course_id + "'>" + v.course_title +
                                "</option>");
                        })
                    }
                });
            }

            function GetAmount($obj) {
                // console.log($obj.getAttribute('data-row_id'))
                // var row_id = $obj.getAttribute('data-row_id');
                var treatment_id = $obj.value;
                //console.log(treatment_id)
                $.ajax({
                    type: "POST",
                    url: '{{ route('get_treatment_amount') }}',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        treatment_id: treatment_id
                    },
                    success: function(response) {
                        $("#sel_user").empty();
                        $("#sel_user").append("<option value='0'>- select -</option>");
                        $.each(response.response.data, function(i, v) {
                            //console.log(v);
                            //console.log('Testing');
                            //console.log(v.treatment_id);
                            $("#sel_user").append("<option value='Regular' data-num=" + v.regular_rate +
                                " >Regular Rate " + v.regular_rate + "</option>");
                            $("#sel_user").append("<option value='Executive' data-num=" + v.executive_rate +
                                ">Executive Rate " + v.executive_rate + "</option>");
                            $("#sel_user").append("<option value='Fast Track' data-num=" + v
                                .fast_track_rate + ">Fast Track Rate " + v.fast_track_rate + "</option>"
                                );
                            // $('#amount').val(v.regular_rate);
                            $('#rate').val(v.regular_rate);
                            $('#ratees').val(v.regular_rate);
                            $('#exeec').val(v.executive_rate);
                            $('#fasst').val(v.fasst);
                            // $('#rate').val(v.regular_rate);
                            $('#exec').val(v.fast_track_rate);
                            $('#fast').val(v.fast_track_rate);
                            // calculateRowTotal();

                        })

                        //console.log(response.response.data.regular_rate);
                        //console.log(response.response);
                    }
                });
            }
        </script>
        <script>
            function calculateRateType($obj) {
                var amount = parseInt($('#ratees').val());
                // var percentage = parseInt($('#percentages_' ).val());
                //console.log(amount);
                // var amounts =(amount * percentage)/100;
                // var total=amount - amounts;
                // var total_amount = parseFloat(total);
                $('#amount').val(amount);
                // $('#net').val(amount);
                // calculateTotal()
            }

            function calculateExecutiveRateType($obj) {
                var amount = parseInt($('#exeec').val());
                // var percentage = parseInt($('#percentages_' ).val());
                //console.log(amount);
                // var amounts =(amount * percentage)/100;
                // var total=amount - amounts;
                // var total_amount = parseFloat(total);
                $('#amount').val(amount);
                // $('#net').val(amount);
                // calculateTotal()
            }

            function calculateFatRateType($obj) {
                var amount = parseInt($('#fasst').val());
                // var percentage = parseInt($('#percentages_' ).val());
                // console.log(amount);
                // var amounts =(amount * percentage)/100;
                // var total=amount - amounts;
                // var total_amount = parseFloat(total);
                $('#amount').val(amount);
                // $('#net').val(amount);
                // calculateTotal()
            }

            function calculateRowTotal($obj) {
                var amount = parseInt($('#t_amount').val());
                var percentage = parseInt($('#discount').val());
                var paid = parseInt($('#paid').val());
                //console.log(paid);
                var amounts = (amount * percentage) / 100;
                var total = amount - amounts;
                var remainings = total - paid;
                //console.log(remainings);
                var total_amount = parseFloat(remainings);
                var t_amount = parseFloat(total);
                $('#net').val(t_amount);
                $('#balance').val(total_amount);
                // calculateTotal()

            }

            function calculateFatRateType($obj) {
                var amount = parseInt($('#fasst').val());
                // var percentage = parseInt($('#percentages_' ).val());
                // console.log(amount);
                // var amounts =(amount * percentage)/100;
                // var total=amount - amounts;
                // var total_amount = parseFloat(total);
                $('#amount').val(amount);

                // calculateTotal()
            }

            function calculateTotalAmount($obj) {
                var amount = parseInt($('#amount').val());
                var qty = parseInt($('#qty').val());
                // var paid = parseInt($('#paid').val());
                //console.log(paid);
                var amounts = (amount * qty);
                // var total = amount - amounts;
                // var remainings = total - paid;
                // console.log(amounts);
                var total_amount = parseFloat(amounts);
                $('#t_amount').val(total_amount);
                // calculateTotal()
                // $('#net').val(total_amount);
            }
            $(document).ready(function() {
                // responsive table

                $('#example23').DataTable({
                    responsive: true,
                    dom: 'Bfrtip',
                    order: [10, 'asc'],
                    paging: false,
                    buttons: [
                        'copy', 'csv', 'excel', 'pdf', 'print'
                    ]
                });
                $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass(
                    'btn btn-primary mr-1');
            });
        </script>
    @endsection
