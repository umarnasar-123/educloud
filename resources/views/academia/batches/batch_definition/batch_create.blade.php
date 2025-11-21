@extends('layout.main')
@section('title','Batch Create')

@section('main')
<style>
    .alert-primary {
        background-color: green;
        color: white;
        position: absolute !important;
        z-index: 1;
        right: 15px !important;
        top: 62px !important;
        border: 2px solid white !important;
        padding: 24px;
    }
</style>
<div class="container-fluid" style="background: white;margin-top: -10px;">
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor" style="color: darkgreen;"><b>Batch Create</b></h4>
            </div>
            <div class="col-md-7 align-self-center text-right">
                <div class="d-flex justify-content-end align-items-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('batch-definition-list') }}">Batches Definition</a>
                    </li>
                    <li class="breadcrumb-item active">Batch Create</li>
                    </ol>
                    </div>
                    </div>
                    </div>
                    </div>
                    <div class="row" style="margin-top: 2rem;">
                        <div class="col-12">
                            @if(session()->has('success'))
                            <div class="alert alert-success">
                                {{ session()->get('success') }}
                            </div>
                            @endif

        @if(session()->has('errors'))
        <div class="alert alert-danger">
            {{ session()->get('errors') }}
        </div>
        @endif
        </div>
        </div>
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <form action="{{route('batch-definition-store')}}" method="POST">
                    @csrf
                    <div class="row">

                        {{-- <div class="col-md-4">--}}
                            {{-- <div class="form-group">--}}
                                {{-- <label for="" class="form-control-label">Degree Name</label>--}}
                                {{-- <input type="text" class="form-control" name="degree_name" placeholder="Degree Name">--}}
                                {{-- </div>--}}
                            {{-- </div>--}}
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="" class="form-control-label">Project</label>
                                <select name="project_id" class="form-control select2" id="project_id">
                                    <option value="" selected disabled>Select Project</option>
                                    @foreach($projects as $item)
                                    <option value="{{$item->project_id}}">{{$item->project}}</option>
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
                                <select name="faculty_id" class="form-control select2" id="faculty_id" onchange="dept_prg(this.value)">
                                    <option value="" selected>Select Facluty</option>
                                    @foreach($faculties as $item)
                                    <option value="{{$item->faculty_id}}">{{$item->faculty}}</option>
                                    @endforeach
                                </select>
                                @if ($errors->has('faculty_id'))
                                <span class="text-danger">{{ $errors->first('faculty_id') }}</span>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="" class="form-control-label">Department</label>
                                <select name="dept_id" class="form-control select2" id="dept_id">
                                    <option selected value="">Select Department</option>
                                </select>
                                @if ($errors->has('dept_id'))
                                <span class="text-danger">{{ $errors->first('dept_id') }}</span>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="" class="form-control-label">Programs</label>
                                <select name="program_id" class="form-control select2" id="program_id" onchange="getSem(this.value)">
                                    <option selected disabled value="">Select Program</option>
                                </select>
                                @if ($errors->has('program_id'))
                                <span class="text-danger">{{ $errors->first('program_id') }}</span>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="" class="form-control-label">Semesters</label>
                                <select name="semester_id" class="form-control select2" id="semester_id">
                                    <option selected disabled value="">Select Semester</option>
                                </select>
                                @if ($errors->has('semester_id'))
                                <span class="text-danger">{{ $errors->first('semester_id') }}</span>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="" class="form-control-label">Class Code</label>
                                <input type="text" class="form-control" name="CLASS_CODE" placeholder="Class Code">
                                @if ($errors->has('CLASS_CODE'))
                                <span class="text-danger">{{ $errors->first('CLASS_CODE') }}</span>
                                @endif
                                @if ($errors->has('match'))
                                <span class="text-danger">{{ $errors->first('match') }}</span>
                                @endif
                            </div>

                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="" class="form-control-label">Batch Enrollment Date</label>
                                <input type="date" class="form-control" name="BATCH_ENROLLMENT_DATE" placeholder="BATCH ENROLLMENT DATE">
                                @if ($errors->has('BATCH_ENROLLMENT_DATE'))
                                <span class="text-danger">{{ $errors->first('BATCH_ENROLLMENT_DATE') }}</span>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="" class="form-control-label">Budgeted Seats</label>
                                <input type="text" class="form-control" name="BUDGETED_SEATS" placeholder="budgeted seats">
                                @if ($errors->has('BUDGETED_SEATS'))
                                <span class="text-danger">{{ $errors->first('BUDGETED_SEATS') }}</span>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="" class="form-control-label">Credit Hours</label>
                                <input type="text" class="form-control" name="CREDIT_HRS" placeholder="budgeted seats">
                                @if ($errors->has('CREDIT_HRS'))
                                <span class="text-danger">{{ $errors->first('CREDIT_HRS') }}</span>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="" class="form-control-label">Class Status</label>
                                <select name="CLASS_STATUS" class="form-control select2" id="">
                                    <option value="Running">Running</option>
                                    <option value="Completed">Completed</option>
                                </select>
                                @if ($errors->has('CLASS_STATUS'))
                                <span class="text-danger">{{ $errors->first('CLASS_STATUS') }}</span>
                                @endif
                            </div>
                        </div>

                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="" class="form-control-label">Sessions</label>
                                <select name="SESSIONS" class="form-control select2" id="">
                                    <option selected disabled value="">Select Sessions</option>
                                    <option value="Fall">Fall</option>
                                    <option value="Spring">Spring</option>
                                </select>
                                @if ($errors->has('SESSIONS'))
                                <span class="text-danger">{{ $errors->first('SESSIONS') }}</span>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-1">
                            <div class="form-group">
                                <label for="" class="form-control-label">Year</label>
                                <input type="text" class="form-control" name="YEARS" placeholder="Year">
                                @if ($errors->has('YEARS'))
                                <span class="text-danger">{{ $errors->first('YEARS') }}</span>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-12 text-right " style="margin-top:10px">
                            <div class="form-group">

                                <a href="{{route('batch-definition-list')}}" class="btn btn-dark mr-2 ml-auto">Exit</a>
                                <button type="submit" class="btn btn-success">Add batch definition</button>
                                </div>
                                </div>


                    </div>
                </form>
                <form action="{" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <div class="d-flex">
                                    {{-- <input type="checkbox" class="form-check-input refresh_check"
                                        style="zoom: 1.3;margin-left: -15px;margin-top: 2px;">--}}
                                    <label for="" class="form-control-label">Refresh Fee Package From Batch ID</label>
                                </div>
                                <input type="text" class="form-control refresh_check_input" name="FEE_PACKAGE_FROM_BATCH_ID"
                                    placeholder="Refresh Fee Package From Batch ID">
                            </div>
                        </div>

                        <div style="margin-top: 1.8rem;" class="col-md-2">
                            <button type="submit" class="btn btn-primary">Submit</button>
                        </div>
                    </div>
                </form>

            </div>
        </div>

    </div>
    </div>
@endsection
@section('script')

<script src="{{asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js')}}"></script>
<script src="{{asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js')}}"></script>
<script>

        const csrfToken = document.head.querySelector("[name~=csrf-token][content]").content;

        // let project = document.getElementById('project_id');
        let departments = document.getElementById('dept_id');
        let program = document.getElementById('program_id');
        let semester = document.getElementById('semester_id');

        function getDept(val) {
            let department;

            // Clear the existing options and append the empty option

            fetch('{{route('getDptList')}}', {
                method: 'post',
                body: JSON.stringify({ faculty_id: val }),
                headers: {
                    'Content-Type': 'application/json',
                    "X-CSRF-Token": csrfToken
                }
            })
                .then(response => response.json())
                .then(data => {
                    department = data;
                    departments.innerHTML = '';
                    if (data.length === 0) {
                    let option = document.createElement('option');
                    option.value = '';
                    option.textContent = 'No Record Available';
                    departments.appendChild(option)
                }
            }).then(() => {

                let option = document.createElement('option');
                option.value = '';
                option.textContent = 'Select Department';
                departments.appendChild(option);

                // Append options based on the retrieved data
                department.forEach((item) => {
                    let option = document.createElement('option');
                    option.value = item.department_id;
                    option.textContent = item.department_short_name;
                    departments.appendChild(option);
                })

            })
                .catch(err => console.error(err));
        }
                            function dept_prg(val) {
                                project_id = $('#project_id').val()
                                getPrg(val, project_id);
                                getDept(val);
                            }
                            function getPrg(val, pro) {
            let programs;
            fetch('{{route('getPrgList')}}', {
                method: 'post',
                body: JSON.stringify({ faculty_id: val, project_id: pro }),
                headers: {
                    'Content-Type': 'application/json',
                    "X-CSRF-Token": csrfToken
                }
            })
                .then(response => response.json())
                .then(data => {
                programs = data
                program.innerHTML = ''
                    console.log(data)
                    if (data.length === 0) {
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

                    let option = document.createElement('option');
                    option.value = item.program_id;
                    option.textContent = item.program_name;
                    program.appendChild(option)
                })
            })
                .catch(err => console.error(err));
        }

        function getSem(val) {

            let semesters;
            fetch('{{route('getSemList')}}', {
                method: 'post',
                body: JSON.stringify({ program_id: val }),
                headers: {
                    'Content-Type': 'application/json',
                    "X-CSRF-Token": csrfToken
                }
            })
                .then(response => response.json())
                .then(data => {
                    semester.innerHTML = ''

                    semesters = data

                    if (data.length === 0) {
                        let option = document.createElement('option');
                        option.value = '';
                        option.textContent = 'No Record Available';
                        semester.appendChild(option)
                    }

                }).then(() => {

                semesters.forEach((item) => {

                    let option = document.createElement('option');
                    option.value = item.semester_id;
                    option.textContent = item.semester_name;
                    semester.appendChild(option)

                })
            })
                                                                                    .catch(err => console.error(err));
                                                                            }
                                                                            //
                                                                            // let ref_batch_input = document.getElementById('ref_batch_input');
                                                                            // ref_batch_input.disabled = 'disabled';
                                                                            let refresh_check_input = document.querySelectorAll(".refresh_check_input");

        let refresh_check = document.querySelectorAll("input[type='checkbox']");

        function disEnableCheck() {

            let mainParent = this.parentNode.parentNode;
            let childNode = mainParent.childNodes[3];

            let value = this.checked ? 1 : 0;
            value === 1 ? childNode.disabled = '' : childNode.disabled = 'disabled';
        }


        refresh_check.forEach((item, index) => {
            refresh_check_input[index].disabled = 'disabled';
            refresh_check[index].addEventListener("click", disEnableCheck);
        })
        if ($('.alert').length) {
        $('.alert').addClass('alert-show');

        // Remove the alert after 5 seconds
        setTimeout(function () {
            $('.alert').fadeOut().hide();
        }, 5000);
    }
</script>

@endsection