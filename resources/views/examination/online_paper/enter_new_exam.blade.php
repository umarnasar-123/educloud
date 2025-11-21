@extends('layout.main')
@section('title','Enter New Exam')

@section('main')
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
            --shadow-md: 0 4px 6px rgba(0,0,0,0.1), 0 1px 3px rgba(0,0,0,0.08);
            --transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background: #f5f7ff;
            color: var(--dark);
        }
        
        .requiredstarcolor {
            color: var(--danger);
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
            display: inline-block;
        }
        
        .sub-heading {
            color: #800000;
            margin-bottom: 1.5rem;
            line-height: 1.6;
            background: rgba(255, 0, 0, 0.05);
            padding: 1rem;
            border-radius: 8px;
            border-left: 4px solid #800000;
        }
        
        .form-control, .form-select {
            border-radius: 8px;
            padding: 0.5rem 1rem;
            border: 1px solid #ced4da;
            transition: var(--transition);
        }
        
        .form-control:focus, .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 0.2rem rgba(67, 97, 238, 0.25);
        }
        
        .btn-success {
            background: linear-gradient(135deg, var(--success) 0%, #3aafd9 100%);
            border: none;
            border-radius: 8px;
            padding: 0.8rem;
            font-weight: 600;
            transition: var(--transition);
            box-shadow: 0 4px 8px rgba(76, 201, 240, 0.3);
        }
        
        .btn-success:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(76, 201, 240, 0.4);
        }
        
        .table-responsive {
            border-radius: 12px;
            overflow: hidden;
            box-shadow: var(--shadow-md);
            margin-top: 2rem;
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
        }
        
        .table tbody td {
            padding: 1rem;
            border-bottom: 1px solid #eee;
            transition: var(--transition);
        }
        
        .table tbody tr {
            transition: var(--transition);
        }
        
        .table tbody tr:hover {
            background-color: rgba(67, 97, 238, 0.05);
            transform: translateX(5px);
        }
        
        .table tbody tr:hover td {
            border-color: var(--primary-light);
        }
        
        .table tbody tr:last-child {
            font-weight: 700;
            background-color: rgba(67, 97, 238, 0.1);
        }
        
        .table tbody tr:last-child:hover {
            background-color: rgba(67, 97, 238, 0.15);
        }
        
        .table a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
            transition: var(--transition);
            display: inline-block;
        }
        
        .table a:hover {
            color: var(--secondary);
            transform: translateX(3px);
        }
        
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
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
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
            
            .table thead th, 
            .table tbody td {
                padding: 0.75rem;
            }
        }
    </style>

    <div class="container-fluid py-4">
       
        <div class="row animate-fade-in delay-1">
            <div class="col-12">
                @if(session()->has('success'))
                    <div class="alert alert-success animate-slide-up">
                        <i class="fas fa-check-circle me-2"></i>{{ session()->get('success') }}
                    </div>
                @endif

                @if(session()->has('errors'))
                    <div class="alert alert-danger animate-slide-up">
                        <i class="fas fa-exclamation-circle me-2"></i>{{ session()->get('errors') }}
                    </div>
                @endif
            </div>
        </div>

        <div class="row animate-fade-in delay-2">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        @php
                        $get_title_marks=DB::select("select course_code||' '||course_title as v_title,total_marks as v_total_marks from courses
                        where course_id=(select course_id from course_offering_detail where offer_no='".$req_offer_no."')");
                        @endphp
                        
                        <h2 class="heading-main animate-slide-up">
                            <i class="fas fa-book me-2"></i>{{isset($get_title_marks[0]->v_title) ? $get_title_marks[0]->v_title : ''}}
                        </h2>
                        
                        <div class="sub-heading animate-slide-up delay-1">
                            <i class="fas fa-info-circle me-2"></i>
                            To Enter New Exam put the Exam Name and Exam Date and press the Record Exam Now Button.<br>
                            Click on already enter exam link to view or modify existing Exams.
                        </div>

                        <form action="{{route('add-student-exam-marks')}}" method="Post" class="animate-slide-up delay-2">
                            <div class="row">
                                <input type="hidden" name="offer_no" value="{{request('offer_no')}}">
                                @csrf
                                
                                <div class="col-md-5 mb-3" style="display: grid;">
                                    <label class="form-label">Exam Name <span class="requiredstarcolor">*</span></label>
                                    <select class="form-select" name="exam_id" required>
                                        <option value="">--Select Exam--</option>
                                        @foreach($examNameDD as $en)
                                        <option value="{{$en->id}}">{{$en->exam_type}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                
                                <div class="col-md-5 mb-3">
                                    <label class="form-label">Exam Date <span class="requiredstarcolor">*</span></label>
                                    <input type="date" name="exam_date" class="form-control" required>
                                </div>

                                <div class="col-md-2 mb-3 d-flex align-items-end">
                                    <button type="submit" class="btn btn-success w-100">
                                        <i class="fas fa-plus me-2"></i>Add
                                    </button>
                                </div>
                            </div>
                        </form>

                        <div class="table-responsive animate-slide-up delay-3">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Exam Type</th>
                                        <th>Date</th>
                                        <th>Marks</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $tot=0;
                                    @endphp
                                    
                                    @foreach($already_entered as $val)
                                    <tr class="animate-slide-up">
                                        <td>
                                            <a target="_blank" href="{{route('exams-entry-form')}}?id={{encrypt($val->activity_rowid)}}&offer_no={{$req_offer_no}}&exam_type={{encrypt($val->exam_type)}}&date={{date('d-M-Y',strtotime($val->exam_date))}}">
                                                <i class="fas fa-external-link-alt me-2"></i>{{$val->exam_type}}
                                            </a>
                                        </td>
                                        <td>{{isset($val->exam_date)?date('d-M-y',strtotime($val->exam_date)):'-'}}</td>
                                        @php
                                            $tot += $val->total_marks;
                                        @endphp
                                        <td>{{$val->total_marks}}</td>
                                    </tr>
                                    @endforeach

                                    <tr class="animate-slide-up">
                                        <td style="font-weight: 700;">Total Marks</td>
                                        <td></td>
                                        <td style="font-weight: 700;">{{$tot}}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>



@endsection


@section('script')
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js">
 <script>
        $(document).ready(function() {
            // Add animation to table rows
            $('.table tbody tr').each(function(i) {
                $(this).css('animation-delay', (i * 0.1) + 's');
            });
            
            // Add hover effect to form elements
            $('.form-control, .form-select').hover(
                function() {
                    $(this).css('transform', 'translateY(-2px)');
                    $(this).css('box-shadow', '0 4px 8px rgba(0,0,0,0.1)');
                },
                function() {
                    $(this).css('transform', 'translateY(0)');
                    $(this).css('box-shadow', 'none');
                }
            );
        });
    </script>
@endsection
