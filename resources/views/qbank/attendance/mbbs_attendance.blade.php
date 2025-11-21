@extends('layout.main')
@section('title', 'Attendance Report')

@section('main')
    <div class="container-fluid" style="background: white; margin-top: -10px;">
        <div class="row page-titles">
            <div class="col-md-5 align-self-center">
                <h4 class="text-themecolor" style="color: darkgreen;">Attendance Report</h4>
            </div>
            <div class="col-md-7 align-self-center text-right">
                <div class="d-flex justify-content-end align-items-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">Attendance Report</li>
                    </ol>
                </div>
            </div>
        </div>

        <style>
            .loader {
                display: none;
                position: fixed;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
                border: 16px solid #f3f3f3;
                border-top: 16px solid #3498db;
                border-radius: 50%;
                width: 120px;
                height: 120px;
                animation: spin 2s linear infinite;
                z-index: 9999;
            }

            @keyframes spin {
                0% { transform: rotate(0deg); }
                100% { transform: rotate(360deg); }
            }

            .column_filter {
                padding: 10px;
                border: 2px solid black !important;
            }

            .clear-btn {
                cursor: pointer;
                color: red;
                margin-left: 5px;
            }
        </style>

<div class="modal-body">
    <h4>Attendance Search</h4>
    <p style="color:#800000">Use this page to search attendance records.</p>

    <div class="container">
        <h1>Attendance Report</h1>
        <form id="attendanceForm" action="{{ route('attendance.export') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="from_date">From Date</label>
                <input type="date" name="from_date" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="to_date">To Date</label>
                <input type="date" name="to_date" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="semester_id">Year</label>
                <select name="semester_id" class="form-control" required>
                    <option value="">Select Year</option>
                    @foreach($semesters as $semester)
                        <option value="{{ $semester->semester_id }}">{{ $semester->semester_name }}</option>
                    @endforeach
                </select>
            </div> 
            <p style="color: red">Export will take 45 to 90 seconds to download</p>
            <button class="btn btn-primary" type="submit">Export</button>
        </form>

        <!-- Progress Bar -->
        <div id="progressContainer" style="display:none; margin-top: 20px;">
            <div class="progress">
                <div id="progressBar" class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" style="width: 0%;">0%</div>
            </div>
        </div>
    </div>
</div>
<script>
    document.getElementById('attendanceForm').addEventListener('submit', function(event) {
        event.preventDefault(); // Prevent default form submission
    
        var formData = new FormData(this);
        var progressContainer = document.getElementById('progressContainer');
        var progressBar = document.getElementById('progressBar');
    
        // Show progress container
        progressContainer.style.display = 'block';
        progressBar.style.width = '0%';
        progressBar.textContent = '0%';
    
        // Simulate progress (replace with actual progress in a real scenario)
        var progressInterval = setInterval(function() {
            var currentWidth = parseInt(progressBar.style.width);
            if (currentWidth < 100) {
                currentWidth += 3; // Increment progress
                progressBar.style.width = currentWidth + '%';
                progressBar.textContent = currentWidth + '%';
            } else {
                clearInterval(progressInterval);
            }
        }, 1000); // Adjust timing as necessary
    
        // Use fetch API for AJAX request
        fetch(this.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': '{{ csrf_token() }}' // Include CSRF token
            }
        })
        .then(response => {
            if (response.ok) {
                return response.blob(); // Get the response as a Blob
            }
            throw new Error('Network response was not ok.');
        })
        .then(blob => {
            clearInterval(progressInterval); // Stop the progress simulation
            progressContainer.style.display = 'none'; // Hide progress
    
            // Create a URL for the Blob and download it
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = 'attendance_report.xlsx'; // Set the filename
            document.body.appendChild(a);
            a.click();
            a.remove();
            window.URL.revokeObjectURL(url); // Cleanup
        })
        .catch(error => {
            console.error('There was a problem with the fetch operation:', error);
            progressContainer.style.display = 'none'; // Hide progress on error
        });
    });
    </script>
    
    </div>
@endsection

@section('script')
<script src="{{ asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('/public/assets/node_modules/popper/popper.min.js') }}"></script>
<script src="{{ asset('/public/assets/node_modules/bootstrap/dist/js/bootstrap.min.js') }}"></script>

<!-- Include DataTables SearchPanes CSS and JS -->
<link rel="stylesheet" type="text/css"
    href="https://cdn.datatables.net/searchpanes/2.2.0/css/searchPanes.dataTables.min.css" />
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/searchbuilder/1.6.0/css/searchBuilder.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/datetime/1.5.1/css/dataTables.dateTime.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/searchbuilder/1.8.1/css/searchBuilder.dataTables.css">
<link rel="stylesheet" href="https://cdn.datatables.net/searchpanes/2.3.3/css/searchPanes.dataTables.css">
<link rel="stylesheet" href="https://cdn.datatables.net/select/2.1.0/css/select.dataTables.css">

<script type="text/javascript" src="https://cdn.datatables.net/select/1.7.0/js/dataTables.select.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script src="{{ asset('public/assets/node_modules/clockpicker/dist/jquery-clockpicker.min.js') }}"></script>
<script src="{{ asset('public/assets/node_modules/icheck/icheck.min.js') }}"></script>
<script src="{{ asset('public/assets/node_modules/icheck/icheck.init.js') }}"></script>
<script src="{{ asset('public/assets/node_modules/moment/moment.js') }}"></script>
<script
    src="{{ asset('public/assets/node_modules/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js') }}">
</script>
<script src="{{ asset('public/assets/node_modules/bootstrap-datepicker/bootstrap-datepicker.min.js') }}"></script>
<script src="{{ asset('public/assets/node_modules/timepicker/bootstrap-timepicker.min.js') }}"></script>
<script src="{{ asset('public/assets/node_modules/bootstrap-daterangepicker/daterangepicker.js') }}"></script>

<!-- Start - This is for export functionality only -->
<script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>
<script src="https://cdn.datatables.net/searchbuilder/1.6.0/js/dataTables.searchBuilder.min.js"></script>
<script src="https://cdn.datatables.net/datetime/1.5.1/js/dataTables.dateTime.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.colVis.min.js"></script>
<script src="https://cdn.datatables.net/searchpanes/2.3.3/js/dataTables.searchPanes.js"></script>
<script src="https://cdn.datatables.net/searchbuilder/1.8.1/js/dataTables.searchBuilder.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/searchpanes/2.2.0/js/dataTables.searchPanes.min.js">
</script>
<script src="https://cdn.datatables.net/select/2.1.0/js/select.dataTables.js"></script>

  
@endsection
