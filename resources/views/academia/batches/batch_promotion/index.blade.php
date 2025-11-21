@extends('layout.main')
@section('title','Batch Promotion')

@section('main')
<div class="container-fluid" style="background: white;margin-top: -10px;" id="text17456">
    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Batch Promotion</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>

                    <li class="breadcrumb-item active">Batch Promotion</li>
                </ol>

            </div>
        </div>
    </div>
    </div>
<br>
    <div class="card">
        <div class="card-body">
            <h4 class="card-title heading-blue"> Batch Promotion and Batch Status</h4>
                          <h6 style="color: maroon;"  class="card-subtitle">This page is used to promote the batch to next semester or change the batch status from Running to Completed one.
                            <br>Batches are promoted to next semester regardless of the individual student Pass or Fail result and at last it is going to completed.
                           <br> Before course offering and student course registration batch promotion is a mandatory process.
                            </h6>
                          <hr>
            <form action="{{route('batch-promotion')}}" method="GET">
                <div class="row">
                    <div class="col-md-2">
                        <div class="form-group">
                            <label for="" class="form-control-label">Project</label>
                            <select name="project_id" class="form-control select2" id="project_id" onchange="getDept(this.value)">
                                <option value="" selected >Select Project</option>
                                @foreach($projects as $item)
                                    {{-- <option  value="{{$item->project_id}}">{{$item->project}}</option> --}}
                                    <option value="{{$item->project_id}}" @if( $project_id == $item->project_id ) selected @endif >{{$item->project}}</option>
                                @endforeach
                            </select>
                            @if ($errors->has('project_id'))
                                <span class="text-danger">{{ $errors->first('project_id') }}</span>
                            @endif
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label for="" class="form-control-label">Faculty</label>
                            <select name="faculty_id" class="form-control select2" id="faculty_id" onchange="getPrg(this.value)">
                                <option value="" selected >Select Facluty</option>
                                @foreach($faculties as $item)
                                {{-- <option  value="{{$item->faculty_id}}">{{$item->faculty}}</option> --}}
                                <option value="{{$item->faculty_id}}" @if( $faculty_id == $item->faculty_id ) selected @endif >{{$item->faculty}}</option>
                            @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="" class="form-control-label">Programs</label>
                            <select name="program_id" class="form-control select2" id="program_id">
                                <option  selected  value="">Select Program</option>
                             @foreach($programs as $item)
                                {{-- <option  value="{{$item->faculty_id}}">{{$item->faculty}}</option> --}}
                                <option value="{{$item->program_id}}" @if( $program_id == $item->program_id ) selected @endif >{{$item->program_name}}</option>
                            @endforeach
                            </select>
                            @if ($errors->has('program_id'))
                                <span class="text-danger">{{ $errors->first('program_id') }}</span>
                            @endif
                        </div>
                    </div>

                    <div class="col-md-2">
                        <button style="margin-top: 1.9rem;" type="submit" class="btn btn-primary">Submit</button>
                    </div>
                </div>
            </form>

            <div class="row mt-4">
                <div class="col-md-12">
                    <table class="table" id="table-body">
                        <thead class="thead-dark">
                        <tr><th scope="col">Sno</th>
                            <th scope="col">Class Code ID</th>
                            <th scope="col">Class Code</th>
                            <th scope="col">Batch Enrollment Date</th>
                            <th scope="col">Strength</th>
                            <th scope="col">Semester ID</th>
                            <th scope="col">Class Status</th>
                        </tr>
                        </thead>
                        <tbody>

                            <form action="{{route('updateSemester')}}" method="POST">
                                @csrf
                        <tr>
                        @if(isset($batch_info))
                        @foreach($batch_info as $key=>$item)

                           <tr>
                            <td>{{++$key}}</td>

                            <td>{{$item->class_code_id}}</td>
                            <td>{{$item->class_code}}</td>
                            <td>{{date("Y-m-d",strtotime( $item->batch_enrollment_date))}}</td>
                            <td>{{$item->strength}}</td>
                               <input type="hidden" value="{{$item->class_code_id}}" name="data[{{$key}}][class_code_id]">
                            <td>
                                <select name="data[{{$key}}][semester_id]" id="semester_id" >
                                    @foreach($pr_sem as $pr_item)
                                        <option {{$item->semester_id === $pr_item->semester_id ? 'selected' : ''}} value="{{$pr_item->semester_id}}">{{$pr_item->semester_name}}</option>
                                    @endforeach
                                </select>
{{--                                {{$item->semester_id}}--}}
                            </td>

                            <td>
                                <select name="data[{{$key}}][class_status]" id="class_status">
                                    <option {{$item->class_status === 'Running' ? 'selected' : ''}} value="Running">Running</option>
                                    <option {{$item->class_status === 'Completed' ? 'selected' : ''}} value="Completed">Completed</option>
                                </select>
{{--                                {{$item->class_status}}--}}
                            </td>
                        </tr>

                        @endforeach

                        @endif

                            <tr>
                                <td colspan="7">
                                    <button type="submit" class="btn btn-primary float-right">Submit</button>
                                </td>
                            </tr>

                            </form>
                        </tbody>
{{--                        <tr>--}}
{{--                            <td id="total-row-count" colspan="6"></td>--}}
{{--                        </tr>--}}
                    </table>

                </div>
            </div>
        </div>
    </div>

@endsection
@section('script')
<script src="{{ asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script>

<!-- start - This is for export functionality only -->
<script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>
<script type="text/javascript" src="https://unpkg.com/xlsx@0.15.1/dist/xlsx.full.min.js"></script>
    <script>
        const csrfToken = document.head.querySelector("[name~=csrf-token][content]").content;



// let project = document.getElementById('project_id');
let project_id = document.getElementById('project_id');
let faculty_id = document.getElementById('faculty_id');
let program = document.getElementById('program_id');



function getDept(val) {

let departments;
fetch('{{route('batchpromotion-faculty')}}', {
    method: 'post',
    body: JSON.stringify({project_id: val}),
    headers: {
        'Content-Type': 'application/json',
        "X-CSRF-Token": csrfToken
    }
})
    .then(response => response.json())
    .then(data => {
        departments = data
        faculty_id.innerHTML = ''
        if(data.length === 0) {
            let option = document.createElement('option');
            option.value = '';
            option.textContent = 'No Record Available';
            faculty_id.appendChild(option)
        }

    }).then(() => {
        let option = document.createElement('option');
option.value = '';
option.textContent = 'Select Faculty';
faculty_id.appendChild(option);
    departments.forEach((item) => {

        let option = document.createElement('option');
        option.value = item.faculty_id;
        option.textContent = item.faculty;
        faculty_id.appendChild(option)
    })
})
    .catch(err => console.error(err));
}
function getPrg(val) {
            let programs;
            fetch('{{route('getPrgList')}}', {
                method: 'post',
                body: JSON.stringify({faculty_id: val, project_id:Number(project_id.value)}),
                headers: {
                    'Content-Type': 'application/json',
                    "X-CSRF-Token": csrfToken
                }
            })
                .then(response => response.json())
                .then(data => {
                programs = data
                program.innerHTML = ''

                if(data.length === 0) {
                    let option = document.createElement('option');
                    option.value = '';
                    option.textContent = 'No Record Available';
                    program.appendChild(option)
                }
                }).then(() => {

                    let option = document.createElement('option');
    option.value = '';
    option.textContent = 'Select Program';
    program.appendChild(option);
                programs.forEach((item) => {
console.log(item.program_name);
                    let option = document.createElement('option');
                    option.value = item.program_id;
                    option.textContent = item.program_short_name;
                    // option.textContent = item.program_short_name;
                    program.appendChild(option)
                })
            })
                .catch(err => console.error(err));
        }

 {{--       function updateSemester(semester_id, class_code_id) {--}}
 {{--           // alert(e)--}}
 {{--// Show a confirmation dialog before proceeding--}}
 {{--if (confirm('Are you sure you want to apply changes?')) {--}}
 {{--           fetch('{{route('updateSemester')}}', {--}}
 {{--               method: 'post',--}}
 {{--               body: JSON.stringify({semester_id: semester_id, class_code_id: class_code_id}),--}}
 {{--               headers: {--}}
 {{--                   'Content-Type': 'application/json',--}}
 {{--                   "X-CSRF-Token": csrfToken--}}
 {{--               }--}}
 {{--               })--}}
 {{--               .then(response => response.json())--}}
 {{--               .then(data => {--}}
 {{--                   // console.log(data)--}}
 {{--                   if(data === 1) {--}}
 {{--                       alert('semester updated successfully')--}}
 {{--                   }--}}
 {{--               }).then(() => {--}}

 {{--           })--}}
 {{--               .catch(err => console.error(err));--}}
 {{--           } else {--}}
 {{--       // User clicked Cancel in the confirmation dialog--}}
 {{--       // You can add additional actions or handling here if needed--}}
 {{--       location.reload();--}}

 {{--       // console.log('Changes were not applied.');--}}
 {{--   }--}}
 {{--       }--}}



        function updateClassStatus(class_status,class_code_id) {
            // alert(class_code_id)
            if (confirm('Are you sure you want to apply changes?')) {
            fetch('{{route('updateClassStatus')}}', {
                method: 'post',
                body: JSON.stringify({class_status: class_status,class_code_id: class_code_id}),
                headers: {
                    'Content-Type': 'application/json',
                    "X-CSRF-Token": csrfToken
                }
            })
                .then(response => response.json())
                .then(data => {
                    // console.log(data)
                    if(data === 1) {
                        alert('Class Status updated successfully')
                        location.reload();
                    }
                }).then(() => {

            })
          .catch(err => console.error(err));
        }  else {
        // User clicked Cancel in the confirmation dialog
        // You can add additional actions or handling here if needed
        location.reload();

        // console.log('Changes were not applied.');
    }
        }

    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const tableBody = document.getElementById("table-body");
            const totalRowCountCell = document.getElementById("total-row-count");

            // Calculate and update the total row count
            function updateTotalRowCount() {
                const totalRows = tableBody.getElementsByTagName("tr").length - 3; // Excluding the last "Total Rows" row
                totalRowCountCell.textContent = "Total Rows: " + totalRows;
            }

            // Call the function initially to set the initial total row count
            updateTotalRowCount();
        });
        </script>

@endsection
