@extends('layout.main')
@section('title','Batch Grade Criteria Create')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Batch Grade Criteria Create</h4>
        </div>

        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>

                    <li class="breadcrumb-item active">Batch Grade Criteria Create</li>
                </ol>

            </div>
        </div>
    </div>


    <div class="card">
        <div class="card-body">
            <form action="{{route('batch-definition-store')}}" method="POST">
                @csrf
                <div class="row">

{{--                    <div class="col-md-4">--}}
{{--                        <div class="form-group">--}}
{{--                            <label for="" class="form-control-label">Degree Name</label>--}}
{{--                            <input type="text" class="form-control" name="degree_name" placeholder="Degree Name" >--}}
{{--                        </div>--}}
{{--                    </div>--}}

{{--                    <div class="col-md-4">--}}
{{--                        <div class="form-group">--}}
{{--                            <label for="" class="form-control-label">Faculty</label>--}}
{{--                            <select name="faculty_id" class="form-control select2" id="faculty_id" onchange="getDept(this.value)">--}}
{{--                                <option value="" selected disabled>Select Facluty</option>--}}
{{--                                @foreach($faculties as $item)--}}
{{--                                    <option  value="{{$item->faculty_id}}">{{$item->faculty}}</option>--}}
{{--                                @endforeach--}}
{{--                            </select>--}}
{{--                            @if ($errors->has('faculty_id'))--}}
{{--                                <span class="text-danger">{{ $errors->first('faculty_id') }}</span>--}}
{{--                            @endif--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                    <div class="col-md-4">--}}
{{--                        <div class="form-group">--}}
{{--                            <label for="" class="form-control-label">Department</label>--}}
{{--                            <select name="dept_id" class="form-control select2" id="dept_id" onchange="getPrg(this.value)">--}}
{{--                                <option  selected disabled value="">Select Department</option>--}}
{{--                            </select>--}}
{{--                            @if ($errors->has('dept_id'))--}}
{{--                                <span class="text-danger">{{ $errors->first('dept_id') }}</span>--}}
{{--                            @endif--}}
{{--                        </div>--}}
{{--                    </div>--}}

                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="" class="form-control-label">Min Grade</label>
                            <input type="text" class="form-control" name="min_grade" placeholder="Min Grade" >
                        </div>
                    </div>
                     <div class="col-md-4">
                        <div class="form-group">
                            <label for="" class="form-control-label">Max Grade</label>
                            <input type="text" class="form-control" name="max_grade" placeholder="Max Grade" >
                        </div>
                    </div>
                     <div class="col-md-4">
                        <div class="form-group">
                            <label for="" class="form-control-label">Grade</label>
                            <input type="text" class="form-control" name="grade" placeholder="Grade" >
                        </div>
                    </div>
                     <div class="col-md-4">
                        <div class="form-group">
                            <label for="" class="form-control-label">GPA</label>
                            <input type="text" class="form-control" name="gpa" placeholder="GPA" >
                        </div>
                    </div>
                    <div class="col-md-12">
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </div>
                </div>
            </form>

        </div>
    </div>

@endsection
@section('script')

    <script>

        const csrfToken = document.head.querySelector("[name~=csrf-token][content]").content;

        // let project = document.getElementById('project_id');
        let dept = document.getElementById('dept_id');
        let program = document.getElementById('program_id');
        let semester = document.getElementById('semester_id');

        function getDept(val) {

            let departments;
            fetch('{{route('getDptList')}}', {
                        method: 'post',
                        body: JSON.stringify({faculty_id: val}),
                        headers: {
                            'Content-Type': 'application/json',
                            "X-CSRF-Token": csrfToken
                        }
                    })
                        .then(response => response.json())
                        .then(data => {
                            departments = data
                            dept.innerHTML = ''
                            if(data.length === 0) {
                                let option = document.createElement('option');
                                option.value = '';
                                option.textContent = 'No Record Available';
                                dept.appendChild(option)
                            }

                        }).then(() => {
                            let option = document.createElement('option');
    option.value = '';
    option.textContent = 'Select Department';
    dept.appendChild(option);
                        departments.forEach((item) => {

                            let option = document.createElement('option');
                            option.value = item.department_id;
                            option.textContent = item.department_short_name;
                            dept.appendChild(option)
                        })
                    })
                        .catch(err => console.error(err));
        }
        function getPrg(val) {
            let programs;
            fetch('{{route('getPrgList')}}', {
                method: 'post',
                body: JSON.stringify({department_id: val}),
                headers: {
                    'Content-Type': 'application/json',
                    "X-CSRF-Token": csrfToken
                }
            })
                .then(response => response.json())
                .then(data => {
                    program.innerHTML = ''

                programs = data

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
                body: JSON.stringify({program_id: val}),
                headers: {
                    'Content-Type': 'application/json',
                    "X-CSRF-Token": csrfToken
                }
            })
                .then(response => response.json())
                .then(data => {
                    semester.innerHTML = ''

                    semesters = data

                    if(data.length === 0) {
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

            let mainParent  = this.parentNode.parentNode;
            let childNode = mainParent.childNodes[3];

            let value = this.checked ? 1 : 0;
            value === 1 ? childNode.disabled = '' : childNode.disabled = 'disabled';
        }


        refresh_check.forEach((item, index) => {
            refresh_check_input[index].disabled = 'disabled';
            refresh_check[index].addEventListener("click", disEnableCheck);
        })

    </script>

@endsection
