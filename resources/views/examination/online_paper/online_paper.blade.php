<?php
// <?php
use Carbon\Carbon;
?>
@extends('layout.main')
@section('title','Online Paper Question Submission')

@section('main')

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

    /* Header Styles */
    .paper-header {
        background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
        color: white;
        padding: 2rem;
        border-radius: 12px;
        margin-bottom: 2rem;
        box-shadow: var(--shadow-xl);
        position: relative;
        overflow: hidden;
        z-index: 1;
        margin-top: 55px;
    }

    .paper-header::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: linear-gradient(
            to bottom right,
            rgba(76, 201, 240, 0.1),
            rgba(67, 97, 238, 0.1),
            rgba(247, 37, 133, 0.1)
        );
        transform: rotate(45deg);
        z-index: -1;
         margin-top: 55px;
        animation: gradientRotate 15s linear infinite;
    }

    @keyframes gradientRotate {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    .paper-header h2 {
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
        text-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    .paper-header h4 {
        font-weight: 400;
        opacity: 0.9;
        max-width: 800px;
    }

    /* Alert Styles */
    .alert-message {
        padding: 1rem;
        border-radius: 8px;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .alert-success {
        background: rgba(76, 201, 240, 0.1);
        border-left: 4px solid var(--success);
        color: var(--success);
        animation: slideIn 0.5s ease-out;
    }

    .alert-danger {
        background: rgba(239, 35, 60, 0.1);
        border-left: 4px solid var(--danger);
        color: var(--danger);
        animation: shake 0.5s ease-out;
    }

    @keyframes slideIn {
        from { opacity: 0; transform: translateX(-20px); }
        to { opacity: 1; transform: translateX(0); }
    }

    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        20%, 60% { transform: translateX(-5px); }
        40%, 80% { transform: translateX(5px); }
    }

    /* Card Grid Layout */
    .paper-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    /* Paper Card Styles */
    .paper-card {
        background: white;
        border-radius: 12px;
        padding: 1.5rem;
        box-shadow: var(--shadow-md);
        transition: var(--transition);
        border-left: 4px solid var(--primary);
        display: flex;
        flex-direction: column;
        height: 100%;
    }

    .paper-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-lg);
    }

    .paper-card-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 1rem;
        border-bottom: 1px solid rgba(0,0,0,0.05);
        padding-bottom: 1rem;
    }

    .paper-card-title {
        font-size: 1.25rem;
        font-weight: 600;
        color: var(--primary);
        margin: 0;
    }

    .paper-badge {
        background: var(--primary);
        color: white;
        padding: 0.25rem 0.75rem;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
    }

    .paper-meta {
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
        margin-bottom: 1rem;
        flex-grow: 1;
    }

    .meta-item {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.9rem;
        color: var(--gray);
    }

    .meta-item i {
        color: var(--primary);
        width: 20px;
        text-align: center;
    }

    .paper-actions {
        display: flex;
        gap: 1rem;
        margin-top: auto;
        padding-top: 1rem;
        border-top: 1px solid rgba(0,0,0,0.05);
    }

    /* Button Styles */
    .btn {
        padding: 0.75rem 1.5rem;
        border-radius: 8px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-size: 0.85rem;
        transition: var(--transition);
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        border: none;
        cursor: pointer;
    }

    .btn-primary {
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
        color: white;
        box-shadow: 0 4px 12px rgba(67, 97, 238, 0.3);
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(67, 97, 238, 0.4);
    }

    .btn-danger {
        background: linear-gradient(135deg, var(--danger) 0%, #d3005f 100%);
        color: white;
    }

    .btn-danger:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(239, 35, 60, 0.3);
    }

    /* Upload Form Styles */
    .upload-card {
        background: white;
        border-radius: 12px;
        padding: 1.5rem;
        box-shadow: var(--shadow-md);
        margin-bottom: 2rem;
    }

    .upload-header {
        background: linear-gradient(135deg, #105B2F 0%, #1e8449 100%);
        color: white;
        padding: 1rem;
        border-radius: 8px;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .upload-header i {
        font-size: 1.25rem;
    }

    .form-group {
        margin-bottom: 1.5rem;
    }

    .form-label {
        display: block;
        margin-bottom: 0.5rem;
        font-weight: 600;
        color: var(--dark);
    }

    .form-control {
        width: 100%;
        padding: 0.75rem 1rem;
        border: 1px solid rgba(0,0,0,0.1);
        border-radius: 8px;
        transition: var(--transition);
    }

    .form-control:focus {
        outline: none;
        border-color: var(--primary);
        box-shadow: 0 0 0 2px rgba(67, 97, 238, 0.2);
    }

    .form-check-inline {
        display: inline-flex;
        align-items: center;
        margin-right: 1rem;
    }

    .form-check-input {
        margin-right: 0.5rem;
    }

    /* Responsive Adjustments */
    @media (max-width: 768px) {
        .paper-grid {
            grid-template-columns: 1fr;
        }
        
        .paper-actions {
            flex-direction: column;
        }
        
        .btn {
            width: 100%;
            justify-content: center;
        }
    }

    /* Animation for empty state */
    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.05); }
        100% { transform: scale(1); }
    }

    .empty-state {
        text-align: center;
        padding: 3rem;
        background: white;
        border-radius: 12px;
        box-shadow: var(--shadow-md);
        animation: pulse 2s infinite;
    }

    .empty-state i {
        font-size: 3rem;
        color: var(--gray);
        margin-bottom: 1rem;
    }
</style>

<div class="container-fluid py-5">
    <!-- Header Section -->
    <div class="paper-header">
        <h2>Online Paper Question Submission</h2>
        <h4>Upload and manage your question papers within the scheduled time period: <strong>{{$v_time_limit}}</strong></h4>
    </div>

    <!-- Success/Error Messages -->
    @if(session()->has('success'))
        <div class="alert-message alert-success">
            <i class="fas fa-check-circle"></i>
            <div>{{ session()->get('success') }}</div>
        </div>
    @endif

    @if(session()->has('errorMsg'))
        <div class="alert-message alert-danger">
            <i class="fas fa-exclamation-circle"></i>
            <div>{{ session()->get('errorMsg') }}</div>
        </div>
    @endif

    @if($errors->has('paper_doc'))
        <div class="alert-message alert-danger">
            <i class="fas fa-exclamation-circle"></i>
            <div>{{ $errors->first('paper_doc') }}</div>
        </div>
    @endif

    <!-- Uploaded Papers Section -->
    <div class="upload-card">
        <div class="upload-header">
            <i class="fas fa-file-alt"></i>
            <h3 style="margin: 0;">Uploaded Question Papers</h3>
        </div>

        @if(count($result))
        <div class="paper-grid">
            @foreach($result as $key => $val)
            <div class="paper-card">
                <div class="paper-card-header">
                    <h3 class="paper-card-title">{{$val->course_title}}</h3>
                    <span class="paper-badge">{{$val->offer_no}}</span>
                </div>
                
                <div class="paper-meta">
                    <div class="meta-item">
                        <i class="fas fa-tag"></i>
                        <span>Offer Type: {{$val->offer_type}}</span>
                    </div>
                    <div class="meta-item">
                        <i class="fas fa-calendar-alt"></i>
                        <span>Activity: {{$val->activity}}</span>
                    </div>
                    <div class="meta-item">
                        <i class="fas fa-file-signature"></i>
                        <span>Paper Type: {{$val->paper_type}}</span>
                    </div>
                </div>

               <div class="paper-actions">
    <form method="post" action="{{route('online-paper-delete')}}" id="deleteForm-{{$val->id}}" class="delete-form">
        @csrf
        <input type="hidden" name="offer_no" value="{{$val->offer_no}}">
        <input type="hidden" name="rowId" value="{{$val->id}}">
        <button type="button" class="btn btn-danger delete-btn" data-id="{{$val->id}}">
            <i class="fas fa-trash-alt"></i> Delete
        </button>
    </form>
</div>
            </div>
            @endforeach
        </div>
        @else
        <div class="empty-state">
            <i class="fas fa-file-excel"></i>
            <h3>No Papers Uploaded Yet</h3>
            <p>Upload your first question paper using the form below</p>
        </div>
        @endif
    </div>

    <!-- Upload Form Section -->
    <div class="upload-card">
        <div class="upload-header">
            <i class="fas fa-cloud-upload-alt"></i>
            <h3 style="margin: 0;">Upload New Question Paper</h3>
        </div>

        <form action="{{route('online-paper-submission')}}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label class="form-label">Offer Type</label>
                <select class="form-control" required id="project_id" name="offer">
                    <option value="">--- Choose Offer Type---</option>
                    @foreach($offer as $key => $ofers)
                    <option value="{{$ofers->type1}}">{{$ofers->type1}}</option>
                    @endforeach
                </select>
                <div id="searchError" class="alert-danger"></div>
            </div>

            <div class="form-group">
                <label class="form-label">Subject</label>
                <select class="form-control" required id="project_id" name="subject">
                    <option value="">--- Choose Subject---</option>
                    @foreach($subject as $key => $subjects)
                    <option value="{{$subjects->offer_no}}">{{$subjects->course_title}} - ({{$subjects->offer_no}})</option>
                    @endforeach
                </select>
                <div id="searchError" class="alert-danger"></div>
            </div>

            <div class="form-group">
                <label class="form-label">Activity</label>
                <select class="form-control" required id="project_id" name="activity">
                    <option value="">Choose Activity</option>
                    <option value="Midterm Exam">Midterm Exam</option>
                    <option value="Final Exam">Final Exam</option>
                    <option value="Annual">Annual</option>
                    <option value="2nd Annual">2nd Annual</option>
                </select>
                <div id="searchError" class="alert-danger"></div>
            </div>

            <div class="form-group">
                <label class="form-label">Subjective Part</label>
                <input type="file" class="form-control" required name="paper_doc" accept=".pdf, .doc, .txt">
                <div id="searchError" class="alert-danger"></div>
            </div>

            <div class="form-group">
                <label class="form-label">Paper Type</label>
                <div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="summarized_type" id="inlineRadio1" checked value="subjective">
                        <label class="form-check-label" for="inlineRadio1">Subjective Type</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="summarized_type" id="inlineRadio2" value="objective">
                        <label class="form-check-label" for="inlineRadio2">Objective Type</label>
                    </div>
                </div>
            </div>

            <button id="submitBtn" type="submit" class="btn btn-primary">
                <i class="fas fa-upload"></i> Upload File Now
            </button>
        </form>
    </div>
</div>
@section('script')

    <!-- start - This is for export functionality only -->
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>
    <!-- end - This is for export functionality only -->
    <script>
document.addEventListener('DOMContentLoaded', function() {
    // Add event listener to all delete buttons
    document.querySelectorAll('.delete-btn').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const formId = this.getAttribute('data-id');
            const form = document.getElementById(`deleteForm-${formId}`);
            
            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
});
 // Add animation to cards when they appear
    document.addEventListener('DOMContentLoaded', function() {
        const cards = document.querySelectorAll('.paper-card');
        cards.forEach((card, index) => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            card.style.transition = 'all 0.5s ease-out';
            
            setTimeout(() => {
                card.style.opacity = '1';
                card.style.transform = 'translateY(0)';
            }, index * 100);
        });
    });

        // new DataTable('#myTable', {
        //     // order: [['desc']],
        // });

        // $('#myTable').DataTable({
        //     order: [['desc']],
        //     paging: true,
        //
        // });
        $('#myTable').DataTable();
         // $('#myTable').DataTable({
         //     order: [['desc']], paging: true,
         // });
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        function getDept() {
            // console.log();
            $('#program').html('');
            let faculty_id = $('#faculty_id').val();

            $option = '<option selected disabled>-- Select Module --</option>';
            $.ajax({
                type: "POST",
                url: '{{route('getexamdept')}}',
                data: {faculty_id: faculty_id},
                success: function (response) {

                    var html = '';
                    // console.log(html);
                    // console.log(response.data.data.emp_id);
                    $("#department").empty();
                    $("#department").append("<option value=''>- select -</option>");
                    $.each(response.response.data, function (i, v) {
                        //console.log(v.offer_id);
                        //console.log(html);
                        $("#department").append("<option value='"+v.department_id+"'>"+v.department_name+"</option>");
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
                url: '{{route('getexamprg')}}',
                data: {department: department},
                success: function (response) {
                    var html = '';
                    // console.log(html);
                    // console.log(response.data.data.emp_id);
                    $("#programs").empty();
                    $("#programs").append("<option value=''>- select -</option>");
                    $.each(response.response.data, function (i, v) {
                        //console.log(v.program_id);
                        //console.log(html);
                        $("#programs").append("<option value='"+v.program_id+"'>"+v.program_short_name+"</option>");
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
                url: '{{route('getfacultyprg')}}',
                data: {faculty_id: faculty_id},
                success: function (response) {
                    var html = '';
                    //console.log(response);
                    // console.log(response.data.data.emp_id);
                    $("#programs").empty();
                    $("#programs").append("<option value=''>- select -</option>");
                    $.each(response.response.data, function (i, v) {
                        //console.log(v.program_id);
                        //console.log(html);
                        $("#programs").append("<option value='"+v.program_id+"'>"+v.program_short_name+"</option>");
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
                url: '{{route('getexambatch')}}',
                data: {program: program,project_id: project_id},
                success: function (response) {
                    var html = '';
                    // console.log(html);
                    // console.log(response.data.data.emp_id);
                    $("#batch").empty();
                    $("#batch").append("<option value=''>- select -</option>");
                    $.each(response.response.data, function (i, v) {
                        //console.log(v.program_id);
                        //console.log(html);
                        $("#batch").append("<option value='"+v.class_code_id+"'>"+v.class_code+"</option>");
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
                url: '{{route('getexamcourse')}}',
                data: {batch: batch},
                success: function (response) {
                    var html = '';
                    // console.log(html);
                    // console.log(response.data.data.emp_id);
                    $("#course").empty();
                    $("#course").append("<option value=''>- select -</option>");
                    $.each(response.response.data, function (i, v) {
                       // console.log(v.program_id);
                        //console.log(html);
                        $("#course").append("<option value='"+v.course_id+"'>"+v.course_title+"</option>");
                    })
                }
            });
        }
        function GetAmount($obj) {
            // console.log($obj.getAttribute('data-row_id'))
            // var row_id = $obj.getAttribute('data-row_id');
            var treatment_id  =$obj.value;
            //console.log(treatment_id)
            $.ajax({
                type: "POST",
                url: '{{route("get_treatment_amount")}}',
                headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                data: {treatment_id:treatment_id},
                success: function (response) {
                    $("#sel_user").empty();
                    $("#sel_user").append("<option value='0'>- select -</option>");
                    $.each(response.response.data, function (i,v) {
                        //console.log(v);
                        //console.log('Testing');
                        //console.log(v.treatment_id);
                        $("#sel_user").append("<option value='Regular' data-num="+v.regular_rate+" >Regular Rate "+v.regular_rate+"</option>");
                        $("#sel_user").append("<option value='Executive' data-num="+v.executive_rate+">Executive Rate "+v.executive_rate+"</option>");
                        $("#sel_user").append("<option value='Fast Track' data-num="+v.fast_track_rate+">Fast Track Rate "+v.fast_track_rate+"</option>");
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
            var percentage = parseInt($('#discount' ).val());
            var paid = parseInt($('#paid').val());
            //console.log(paid);
            var amounts =(amount * percentage)/100;
            var total = amount - amounts;
            var remainings = total - paid;
            //console.log(remainings);
            var total_amount = parseFloat(remainings);
            var t_amount= parseFloat(total);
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
            var qty = parseInt($('#qty' ).val());
            // var paid = parseInt($('#paid').val());
            //console.log(paid);
            var amounts =(amount * qty);
            // var total = amount - amounts;
            // var remainings = total - paid;
            // console.log(amounts);
            var total_amount = parseFloat(amounts);
            $('#t_amount').val(total_amount);
            // calculateTotal()
            // $('#net').val(total_amount);
        }
        $(document).ready(function () {
            // responsive table

             $('#example23').DataTable({
            responsive: true,
            dom: 'Bfrtip',
            order:[10,'asc'],
            paging: false,
            buttons: [
                'copy', 'csv', 'excel', 'pdf', 'print'
            ]
        });
        $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');
        });


        function paperDownload(offer_no,course_title,offer_type,paper_type){

            var href = $("#downloadPaper").attr('data-href');
            var pageName = 'teacher_portal';

            $.ajax({
                type: "POST",
                url: '{{route('online-paper-download')}}',
                data: {href: href,offer_no: offer_no,course_title: course_title,offer_type: offer_type,paper_type: paper_type,pageName: pageName},
                success: function (response) {
                    window.open(response,'_blank');
                }
            });


        }

    </script>
@endsection
