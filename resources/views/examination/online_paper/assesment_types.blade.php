@extends('layout.main')
@section('title', 'Student Exam')

@section('main')
 <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <!-- Toastr CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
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
            --shadow-md: 0 4px 6px rgba(0,0,0,0.1), 0 1px 3px rgba(0,0,0,0.08);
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
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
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
        
        /* Modern Tabs */
        .modern-tabs {
            display: flex;
            border-bottom: 2px solid rgba(0,0,0,0.1);
            margin-bottom: 1.5rem;
        }
        
        .modern-tab {
            background: none;
            border: none;
            padding: 0.8rem 1.5rem;
            font-weight: 600;
            color: var(--gray);
            cursor: pointer;
            transition: var(--transition);
            position: relative;
        }
        
        .modern-tab.active {
            color: var(--primary);
        }
        
        .modern-tab.active::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            right: 0;
            height: 3px;
            background: var(--primary);
            border-radius: 3px 3px 0 0;
        }
        
        .modern-tab:hover {
            color: var(--primary);
            background: rgba(67, 97, 238, 0.05);
        }
        
        .tab-content {
            padding: 1.5rem 0;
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
        
        .table input[type="text"],
        .table input[type="number"],
        .table select {
            border-radius: 6px;
            border: 1px solid #ced4da;
            padding: 0.5rem;
            width: 100%;
            transition: var(--transition);
        }
        
        .table input[type="text"]:focus,
        .table input[type="number"]:focus,
        .table select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 0.2rem rgba(67, 97, 238, 0.25);
            transform: scale(1.02);
        }
        
        .table input[type="checkbox"] {
            transform: scale(1.2);
            cursor: pointer;
        }
        
        /* Button Styles */
        .btn-danger {
            background: linear-gradient(135deg, var(--danger) 0%, #d91a3a 100%);
            border: none;
            border-radius: 8px;
            padding: 0.6rem 1.2rem;
            font-weight: 600;
            transition: var(--transition);
            box-shadow: 0 4px 8px rgba(239, 35, 60, 0.3);
        }
        
        .btn-danger:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(239, 35, 60, 0.4);
        }
        
        .btn-success {
            background: linear-gradient(135deg, var(--success) 0%, #3aafd9 100%);
            border: none;
            border-radius: 8px;
            padding: 0.6rem 1.2rem;
            font-weight: 600;
            transition: var(--transition);
            box-shadow: 0 4px 8px rgba(76, 201, 240, 0.3);
        }
        
        .btn-success:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(76, 201, 240, 0.4);
        }
        
        .total-row {
            background-color: rgba(67, 97, 238, 0.1);
            font-weight: 700;
        }
        
        .total-row td {
            border-top: 2px solid var(--primary);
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
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @keyframes bounceIn {
            0% { opacity: 0; transform: scale(0.3); }
            50% { opacity: 1; transform: scale(1.05); }
            70% { transform: scale(0.9); }
            100% { opacity: 1; transform: scale(1); }
        }
        
        .delay-1 { animation-delay: 0.1s; }
        .delay-2 { animation-delay: 0.2s; }
        .delay-3 { animation-delay: 0.3s; }
        .delay-4 { animation-delay: 0.4s; }
        
        /* Responsive adjustments */
        @media (max-width: 768px) {
            .card-body {
                padding: 1.5rem;
            }
            
            .page-titles {
                padding: 1rem;
            }
            
            .modern-tabs {
                flex-wrap: wrap;
            }
            
            .modern-tab {
                flex: 1;
                min-width: 120px;
                text-align: center;
            }
            
            .table thead th, 
            .table tbody td {
                padding: 0.75rem;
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
                        @php
                            $get_title_marks = DB::select(
                                "select course_code||' '||course_title as v_title,total_marks as v_total_marks from courses
                        where course_id=(select course_id from course_offering_detail where offer_no='" .
                                    $req_offer_no .
                                    "')",
                            );
                        @endphp
                        
                        <h2 class="heading-main">
                            <i class="fas fa-book me-2" style="margin-right: 8px;"></i>{{ isset($get_title_marks[0]->v_title) ? $get_title_marks[0]->v_title : '' }}
                        </h2>
                        
                        <div class="info-text">
                            <i class="fas fa-info-circle me-2"></i>
                            Before Enter student exams subject marks distribution is compulsory that what combination of exam
                            types teacher is going to use.
                            This subject requires <span style="font-weight: 700;">{{ isset($get_title_marks[0]->v_total_marks) ? $get_title_marks[0]->v_total_marks : '' }} Marks</span> Combination.
                        </div>

                        <div class="modern-tabs">
                            <button class="modern-tab active" onclick="openTab(event, 'assessment-tab')">Assessment Types</button>
                            <button class="modern-tab" onclick="openTab(event, 'summary-tab')">View Exam Summary</button>
                            <button class="modern-tab" onclick="openTab(event, 'grading-tab')">CLOs Assessment Mechanism & Grading Policy</button>
                        </div>

                        <div class="tab-content">
                            <!-- Assessment Types Tab -->
                            <div id="assessment-tab" class="tab-pane active animate-slide-up delay-2">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h4 class="text-themecolor">
                                        <i class="fas fa-list-alt me-2" style="margin-right: 8px;"></i>Assessment Types
                                    </h4>
                                    <button class="btn-danger" id="delete-selected">
                                        <i class="fas fa-trash me-2" style="margin-right: 8px;"></i>Delete Selected
                                    </button>
                                </div>

                                <form action="{{ route('assesment_types-post') }}" method="POST">
                                    @csrf
                                    <input type="hidden" id="offer_no" name="offer_no" value="{{ $_POST['offer_no'] }}">

                                    <div class="table-responsive">
                                        <table class="table">
                                            <thead>
                                                <tr>
                                                    <th style="width: 50px;">
                                                        <input type="checkbox" id="checkedAll">
                                                    </th>
                                                    <th style="width: 50px;">Sno</th>
                                                    <th>Exam Type</th>
                                                    <th>Sub Activity</th>
                                                    <th>Marks</th>
                                                    <th>Mapping</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @php $assesment_type_marks_total = 0; @endphp
                                                @if (count($assesment_type))
                                                    @foreach ($assesment_type as $key => $val)
                                                        <tr class="animate-slide-up" style="animation-delay: {{ $key * 0.05 }}s">
                                                            <td>
                                                                <input type="checkbox" class="delete-checkbox checkSingle" value="{{ $val->row_id }}">
                                                                <input type="hidden" class="delete-offer-no" value="{{ $val->offer_no }}">
                                                            </td>
                                                            <td>
                                                                <input type="number" name="sno[]" value="{{ $val->sno }}" style="width: 40px; text-align: center;" readonly>
                                                                <input type="hidden" name="row_id[]" value="{{ $val->row_id }}">
                                                            </td>
                                                            <td>
                                                                @php
                                                                    $sessional_exam_types_list = DB::table('sessional_exam_types')->get();
                                                                @endphp
                                                                <select name="exam_type[]" class="form-select" required>
                                                                    <option value="">Select</option>
                                                                    @forelse ($sessional_exam_types_list as $data)
                                                                        <option value="{{ $data->sessional_exam_id }}" @if ($data->sessional_exam_id == $val->sessional_exam_id) selected @endif>
                                                                            {{ $data->exam_title }}
                                                                        </option>
                                                                    @empty
                                                                    @endforelse
                                                                </select>
                                                            </td>
                                                            <td>
                                                                <input type="text" name="sub_activity[]" class="form-control" value="{{ $val->sub_activity }}" placeholder="Input Unique Value" required>
                                                            </td>
                                                            <td style="width: 100px;">
                                                                <input type="text" name="marks[]" class="form-control assessment-input" value="{{ $val->total_marks }}" style="text-align: center;" required>
                                                            </td>
                                                            <td>
                                                                <select name="mapping[]" class="form-select">
                                                                    <option value=""></option>
                                                                    @foreach ($resultClo as $item)
                                                                        <option value="{{ $item->result }}" {{ $val->co_id_po_id_bt == $item->result ? 'selected' : '' }}>
                                                                            {{ $item->result }}
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                            </td>
                                                            <td>
                                                                <!-- Action buttons if needed -->
                                                            </td>
                                                            @php $assesment_type_marks_total += $val->total_marks; @endphp
                                                        </tr>
                                                    @endforeach
                                                @else
                                                    <tr class="emptyrecordrow">
                                                        <td colspan="7" class="text-center py-4">No Data Found</td>
                                                    </tr>
                                                @endif
                                                <tr class="total-row">
                                                    <td colspan="4" class="text-end fw-bold">Total Marks:</td>
                                                    <td class="fw-bold assesmentexam_type_total">{{ $assesment_type_marks_total }}</td>
                                                    <td colspan="2"></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>

                                    <div class="d-flex justify-content-between mt-4">
                                        <button type="button" class="btn-success add_rowassesmenttype">
                                            <i class="fas fa-plus me-2" style="margin-right: 8px;"></i>Add New Assessment Type
                                        </button>
                                        <div>
                                            <button type="submit" class="btn-success" id="submitButton">
                                                <i class="fas fa-check me-2" style="margin-right: 8px;"></i>Apply Changes
                                            </button>
                                            <input type="hidden" class="rowCount" name="rowCount" value="{{ count($assesment_type) }}">
                                            <input type="hidden" class="courseId" name="courseId" value="{{ $course_id }}">
                                        </div>
                                    </div>
                                </form>
                            </div>

                            <!-- View Exam Summary Tab -->
                            <div id="summary-tab" class="tab-pane animate-slide-up delay-2">
                                <h4 class="text-themecolor mb-4">
                                    <i class="fas fa-chart-bar me-2" style="margin-right: 8px;"></i>View Exam Summary
                                </h4>
                                
                                <div class="table-responsive">
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th>Exam Type</th>
                                                <th style="text-align: right;">Marks</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php
                                                $view_exam_summary_total = 0;
                                            @endphp
                                            @if (count($view_exam_summary))
                                                @foreach ($view_exam_summary as $key => $val)
                                                    <tr class="animate-slide-up" style="animation-delay: {{ $key * 0.05 }}s">
                                                        <td>{{ $val->exam_type }}</td>
                                                        <td align="right">{{ $val->marks }}</td>
                                                        @php
                                                            $view_exam_summary_total += $val->marks;
                                                        @endphp
                                                    </tr>
                                                @endforeach
                                            @else
                                                <tr>
                                                    <td colspan="2" class="text-center py-4">No Data Found</td>
                                                </tr>
                                            @endif
                                            <tr class="total-row">
                                                <td class="text-end fw-bold">Total:</td>
                                                <td align="right" class="fw-bold">{{ $view_exam_summary_total }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <!-- CLOs Assessment Mechanism & Grading Policy Tab -->
                            <div id="grading-tab" class="tab-pane animate-slide-up delay-2">
                                <h4 class="text-themecolor mb-4">
                                    <i class="fas fa-graduation-cap me-2" style="margin-right: 8px;"></i>CLOs Assessment Mechanism & Grading Policy
                                </h4>
                                
                                <div class="table-responsive">
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th>Assessment Method</th>
                                                <th>Marks %</th>
                                                <th>CLO-1 %</th>
                                                <th>CLO-2 %</th>
                                                <th>CLO-3 %</th>
                                                <th>CLO-4 %</th>
                                                <th>CLO-5 %</th>
                                                <th>CLO-6 %</th>
                                                <th>CLO-7 %</th>
                                                <th>CLO-8 %</th>
                                                <th>CLO-9 %</th>
                                                <th>CLO-10 %</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php
                                                $clo_total = 0;
                                            @endphp
                                            @if (count($clo))
                                                @foreach ($clo as $key => $val)
                                                    <tr class="animate-slide-up" style="animation-delay: {{ $key * 0.05 }}s">
                                                        <td>{{ $val->exam_type }}</td>
                                                        <td>{{ $val->total_marks }}</td>
                                                        @php
                                                            $clo_total += $val->total_marks;
                                                        @endphp
                                                        <td>{{ $val->clo1 }}</td>
                                                        <td>{{ $val->clo2 }}</td>
                                                        <td>{{ $val->clo3 }}</td>
                                                        <td>{{ $val->clo4 }}</td>
                                                        <td>{{ $val->clo5 }}</td>
                                                        <td>{{ $val->clo6 }}</td>
                                                        <td>{{ $val->clo7 }}</td>
                                                        <td>{{ $val->clo8 }}</td>
                                                        <td>{{ $val->clo9 }}</td>
                                                        <td>{{ $val->clo10 }}</td>
                                                    </tr>
                                                @endforeach
                                            @else
                                                <tr>
                                                    <td colspan="12" class="text-center py-4">No Data Found</td>
                                                </tr>
                                            @endif

                                            <tr class="total-row">
                                                <td class="fw-bold">Total</td>
                                                <td class="fw-bold">{{ $clo_total }}</td>
                                                <td colspan="10"></td>
                                            </tr>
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
@endsection

@section('script')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Toastr JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    
    <script>
        // Tab functionality
        function openTab(evt, tabName) {
            // Hide all tab content
            const tabPanes = document.querySelectorAll('.tab-pane');
            tabPanes.forEach(tab => tab.classList.remove('active'));
            
            // Remove active class from all tab buttons
            const tabButtons = document.querySelectorAll('.modern-tab');
            tabButtons.forEach(btn => btn.classList.remove('active'));
            
            // Show the current tab and add active class to the button
            document.getElementById(tabName).classList.add('active');
            evt.currentTarget.classList.add('active');
        }
        
        // Initialize the first tab as active
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelector('.modern-tab.active').click();
        });
        
        // Your existing JavaScript code with modern enhancements
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $(document).ready(function() {
            $("#checkedAll").change(function() {
                if (this.checked) {
                    $(".checkSingle").each(function() {
                        this.checked = true;
                    });
                } else {
                    $(".checkSingle").each(function() {
                        this.checked = false;
                    });
                }
            });

            $(".checkSingle").click(function() {
                if ($(this).is(":checked")) {
                    var isAllChecked = 0;

                    $(".checkSingle").each(function() {
                        if (!this.checked)
                            isAllChecked = 1;
                    });

                    if (isAllChecked == 0) {
                        $("#checkedAll").prop("checked", true);
                    }
                } else {
                    $("#checkedAll").prop("checked", false);
                }
            });

            $('#delete-selected').click(function() {
                var selectedItems = [];
                var selectedItemsOffer = [];
                $('.delete-checkbox:checked').each(function() {
                    selectedItems.push($(this).val());
                });

                $('.delete-offer-no').each(function() {
                    selectedItemsOffer.push($(this).val());
                });

                // Perform AJAX request to delete the selected items
                $.ajax({
                    url: "{{ url('/enter/student/exam/assessment-type/delete') }}",
                    type: "GET",
                    data: {
                        'selectedItems': selectedItems,
                        'selectedItemsOffer': selectedItemsOffer,
                    },
                    success: function(response) {
                        if (response.success) {
                            // Perform any necessary actions on success
                            toastr.options = {
                                "showDuration": "300",
                                "hideDuration": "6000",
                                "timeOut": "9000",
                            }
                            toastr.error('Deleted Successfully.');
                            $('.delete-checkbox:checked').closest('tr').remove();
                            // Update the total after deletion
                            updateTotal();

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

            // Function to calculate and update total
            function updateTotal() {
                var total = 0;
                $('.assessment-input').each(function() {
                    total += parseFloat($(this).val()) || 0;
                });
                // Display or use the total value as needed
                $('.assesmentexam_type_total').text(total);
            }

            // Event handler for input changes
            $('.table').on('input', '.assessment-input', function() {
                updateTotal();
            });

            $(".add_rowassesmenttype").click(function() {
                var rowCount = $(".rowCount").val();
                var courseId = $(".courseId").val();
                var offer_no = $("#offer_no").val();

                $.ajax({
                    url: "{{ route('assessment-type-row-get') }}",
                    type: "GET",
                    data: {
                        rowCount: rowCount,
                        courseId: courseId,
                        offer_no: offer_no
                    },
                    success: function(data) {
                        $('.emptyrecordrow').hide();
                        $(".table tbody").find("tr.total-row").before(data.append_row);
                        $(".rowCount").val(data.rowCount);
                        
                        // Add animation to new row
                        $(".table tbody tr:nth-last-child(2)").addClass("animate-slide-up");
                    }
                })
            });
        });

        // Form validation with modern enhancements
        document.addEventListener('DOMContentLoaded', function() {
            const maxMarks = {{ $get_title_marks[0]->v_total_marks }};
            const form = document.querySelector('form');
            const submitButton = document.getElementById('submitButton');
            const totalMarksElement = document.querySelector('.assesmentexam_type_total');

            function validateForm() {
                let totalMarks = 0;
                let valid = true;
                let errorMessage = '';

                // Validate mark inputs and calculate total marks
                const markInputs = document.querySelectorAll('input[name="marks[]"]');
                markInputs.forEach(input => {
                    const marks = parseFloat(input.value) || 0;
                    if (marks > maxMarks) {
                        input.style.borderColor = 'red';
                        valid = false;
                    } else {
                        input.style.borderColor = '';
                    }
                    totalMarks += marks;
                });

                // Validate select fields
                const selectFields = document.querySelectorAll('select[name="exam_type[]"], select[name="mapping[]"]');
                selectFields.forEach(select => {
                    if (select.value === '') {
                        select.style.borderColor = 'red';
                        valid = false;
                    } else {
                        select.style.borderColor = '';
                    }
                });

                // Check if the total marks exceed the maximum allowed
                if (totalMarks > maxMarks) {
                    valid = false;
                    errorMessage = 'The total marks exceed the allowed limit of ' + maxMarks + '. Please correct the input.';
                }

                // Update the total marks display
                if (totalMarksElement) {
                    totalMarksElement.textContent = totalMarks;
                }

                // Enable or disable the submit button based on total marks
                submitButton.disabled = totalMarks > maxMarks;

                // Show alert if there is an error
                if (!valid && errorMessage) {
                    toastr.error(errorMessage);
                }
            }

            // Validate form on input change
            form.addEventListener('input', validateForm);

            // Validate form on submit
            form.addEventListener('submit', function(event) {
                validateForm();
                if (submitButton.disabled) {
                    event.preventDefault();
                }
            });
        });
    </script>

@endsection
