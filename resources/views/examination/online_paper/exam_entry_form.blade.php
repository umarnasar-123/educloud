@extends('layout.main')
@section('title','Exam Entry Form')

@section('main')
<?php

$offer_no = request('offer_no');

?>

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
        
        .btn-info {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            border: none;
            border-radius: 8px;
            padding: 0.6rem 1.2rem;
            font-weight: 600;
            transition: var(--transition);
            box-shadow: 0 4px 8px rgba(67, 97, 238, 0.3);
        }
        
        .btn-info:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(67, 97, 238, 0.4);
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
        
        .card-title {
            color: var(--primary);
            font-weight: 600;
            margin-bottom: 1.5rem;
            padding-bottom: 0.5rem;
            border-bottom: 1px solid rgba(0,0,0,0.1);
        }
        
        .exam-title {
            font-weight: 700;
            color: var(--danger);
            margin-bottom: 1.5rem;
            padding: 1rem;
            background: rgba(239, 35, 60, 0.05);
            border-radius: 8px;
            border-left: 4px solid var(--danger);
        }
        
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
        
        .table-responsive {
            border-radius: 12px;
            overflow: hidden;
            box-shadow: var(--shadow-md);
            margin: 1.5rem 0;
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
        
        .table input[type="number"] {
            border-radius: 6px;
            border: 1px solid #ced4da;
            padding: 0.5rem;
            width: 100%;
            max-width: 100px;
            transition: var(--transition);
        }
        
        .table input[type="number"]:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 0.2rem rgba(67, 97, 238, 0.25);
            transform: scale(1.05);
        }
        
        .label-danger {
            background: linear-gradient(135deg, var(--danger) 0%, #d91a3a 100%);
            color: white;
            padding: 0.4rem 0.8rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--success) 0%, #3aafd9 100%);
            border: none;
            border-radius: 8px;
            padding: 0.8rem 1.5rem;
            font-weight: 600;
            transition: var(--transition);
            box-shadow: 0 4px 8px rgba(76, 201, 240, 0.3);
            margin-top: 1rem;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(76, 201, 240, 0.4);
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
            
            .table thead th, 
            .table tbody td {
                padding: 0.75rem;
            }
            
            .table input[type="number"] {
                max-width: 80px;
            }
        }
        
        /* SweetAlert customization */
        .swal2-popup {
            border-radius: 12px;
            padding: 2rem;
        }
    </style>

      <div class="container-fluid py-4">
       
        @php
            $get_title_marks=DB::select("select course_code||' '||course_title as v_title,total_marks as v_total_marks from courses
            where course_id=(select course_id from course_offering_detail where offer_no='".request('offer_no')."')");
        @endphp
        
        <h2 class="heading-main animate-fade-in">
            <i class="fas fa-book me-2"></i>{{isset($get_title_marks[0]->v_title) ? $get_title_marks[0]->v_title : ''}}
        </h2>
        
        <div class="sub-heading animate-fade-in delay-1">
            <i class="fas fa-info-circle me-2"></i>
            To Enter New Exam put the Exam Name and Exam Date and press the Record Exam Now Button.<br>
            Click on already enter exam link to view or modify existing Exams.
        </div>

        <div class="card animate-fade-in delay-2">
            <div class="card-body">
                <h4 class="card-title">
                    <i class="fas fa-tasks me-2" style="margin-right: 8px;"></i>Exam Entry Form
                </h4>
                
                <div class="exam-title animate-bounce-in">
                    <i class="fas fa-calendar-alt me-2" style="margin-right: 7px;"></i>{{$exam_type}} on {{$date}}
                </div>
                
                <div class="row animate-fade-in delay-3">
                    <div class="col-md-12">
                        <form method="post" action="{{route('exams-entry-marks-delete')}}">
                            @csrf
                            <input type="hidden" name="offer_no" value="{{request('offer_no')}}">
                            <input type="hidden" name="activity_rowid" value="{{decrypt(request('id'))}}">
                            <button class="btn btn-danger" onclick="return confirm('Are you sure?');">
                                <i class="fas fa-trash me-2" style="margin-right: 8px;"></i>Delete Exam
                            </button>
                            <a href="{{url('/add/student/exam')}}/{{request('offer_no')}}" class="btn btn-info m-l-15">
                        <i class="fa fa-plus-circle me-2"></i>Add New Exam
                    </a>
                        </form>
                    </div>
                </div>

                <div class="table-responsive m-t-40 animate-fade-in delay-4">
                    <form action="{{route('enter-student-marks-obtained')}}" method="post">
                        @csrf
                        <table id="myTable" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Sno</th>
                                    <th>Student ID</th>
                                    <th>Student Name</th>
                                    <th>Gr No</th>
                                    <th>Entry User</th>
                                    <th>Mid Exam Attendance</th>
                                    <th>Total Marks</th>
                                    <th>Obt Marks</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($list as $key => $val)
                                    <?php
                                    $std = $val->student_id;
                                    $with_held = DB::select("select * from students_exams_withheld where student_id = '$std'");
                                    
                                    $std_with = null;
                                    $std_offer_no = null;
                                    if (!empty($with_held)) {
                                        $std_with = $with_held[0]->student_id;
                                        $std_offer_no = $with_held[0]->offer_no;
                                    }
                                    ?>
                                    <tr class="animate-slide-up" style="animation-delay: {{$key * 0.05}}s">
                                        <td>{{$key+1}}</td>
                                        <td>{{$val->student_id}}</td>
                                        <td>{{$val->student_name}}</td>
                                        <td>{{$val->gr_no}}</td>
                                        <td>{{$val->entry_user_display}}</td>
                                        <td>{{$val->mid_attendance}}</td>
                                        <td>{{$val->total_marks}}</td>

                                        @if($std_with == $val->student_id && $std_offer_no == $offer_no)
                                            <td><span class="label label-danger">{{$with_held[0]->reason}}</span></td>
                                        @else
                                            <td>
                                                <input type="hidden" name="offer_no" value="{{ request('offer_no') }}">
                                                <input type="hidden" name="activity_id" value="{{ request('id') }}">
                                                <input type="hidden" name="obtMarks[{{$key}}][std_id]" value="{{ $val->student_id }}">
                                                <input step="any" type="number" name="obtMarks[{{$key}}][marks]" 
                                                       value="{{ $val->obtained_marks_display }}" 
                                                       oninput="validateMaxValue(this, {{ $val->total_marks }})" 
                                                       max="{{ $val->total_marks }}"
                                                       class="marks-input">
                                            </td>
                                        @endif
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2" style="margin-right: 8px;"></i>Apply Changes
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('script')

     <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- SweetAlert -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <script>
        $(document).ready(function() {
            // Add hover effect to table rows
            $('.table tbody tr').hover(
                function() {
                    $(this).css('transform', 'translateX(5px)');
                },
                function() {
                    $(this).css('transform', 'translateX(0)');
                }
            );
            
            // Add focus effect to input fields
            $('.marks-input').focus(function() {
                $(this).css('transform', 'scale(1.05)');
            }).blur(function() {
                $(this).css('transform', 'scale(1)');
            });
        });
        
        function validateMaxValue(element, maxValue) {
            const value = parseFloat(element.value);
            if (value > maxValue) {
                Swal.fire({
                    icon: 'error',
                    title: 'Invalid Marks',
                    text: `Marks cannot exceed ${maxValue}`,
                    confirmButtonColor: '#4361ee',
                    confirmButtonText: 'OK'
                });
                element.value = '';
                element.focus();
            }
        }
    </script>
@endsection

