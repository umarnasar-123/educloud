@extends('layout.main')
@section('title','Program Create')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Program Create</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{route('program-list')}}">Program List</a></li>
                    <li class="breadcrumb-item active">Program Create</li>
                </ol>

            </div>
        </div>
    </div>


    <div class="card">
        <div class="card-body">
            <form action="{{route('program-store')}}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="" class="form-control-label">Program Name</label>
                            <input type="text" class="form-control" name="program_name" placeholder="Program Name" required>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="" class="form-control-label">Program Short Name</label>
                            <input type="text" class="form-control" name="program_short_name" placeholder="Program Short Name" required>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="" class="form-control-label">Degree Name</label>
                            <input type="text" class="form-control" name="degree_name" placeholder="Degree Name" required>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="" class="form-control-label">Faculty</label>
                            <select name="faculty_id" class="form-control " id="faculty_id" onchange="getDept(this.value)">
                                <option value="" selected disabled>Select Facluty</option>
                                @foreach($faculties as $item)
                                    <option  value="{{$item->faculty_id}}">{{$item->faculty}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="" class="form-control-label">Department</label>
                            <select name="dept_id" class="form-control select2" id="dept_id" onchange="">
                                <option  selected disabled value="">Select Department</option>
                            </select>
                            @if ($errors->has('dept_id'))
                                <span class="text-danger">{{ $errors->first('dept_id') }}</span>
                            @endif
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="" class="form-control-label">Program Type</label>
                            <select name="program_type" class="form-control select2" id="">
                                <option selected disabled value="">Select Program Type</option>
                                <option value="Undergraduate">Undergraduate</option>
                                <option value="Graduate">Graduate</option>
                                <option value="Post-Graduate">Post-Graduate</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="" class="form-control-label">Minimum Duration in Years to complete Degree</label>
                            <input type="text" class="form-control" name="degree_name" placeholder="Minimum Duration in Years" required>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="" class="form-control-label">Maximum Duration in Years to complete Degree</label>
                            <input type="text" class="form-control" name="duration_in_years" placeholder="Maximum Duration in Years" required>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="" class="form-control-label">Minimum CGPA to obtain Degree</label>
                            <input type="text" class="form-control" name="minimum_cgpa_to_obtain_degree" placeholder="Minimum CGPA to obtain Degree" required>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="" class="form-control-label">Minimum Credit Hrs required to obtain Degree</label>
                            <input type="text" class="form-control" name="credit_hrs" placeholder="Minimum Credit Hrs" required>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="" class="form-control-label">Course Plan</label>
                            <select name="course_plan" class="form-control select2" id="">
                                <option selected disabled value="">Course Plan</option>
                                <option value="Course Base Plan">Course Base Plan</option>
                                <option value="Semester Base Plan">Semester Base Plan</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="" class="form-control-label">Program Status</label>
                            <select name="program_status" class="form-control select2" id="">
                                <option value="Active" selected="selected">Active</option>
                                <option value="Obsolete">Obsolete</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="" class="form-control-label">OBE Implementation</label>
                            <select name="obe_implementation" class="form-control select2" id="">
                                <option value="N" selected="selected">N</option>
                                <option value="Y">Y</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="" class="form-control-label">Mapping ID</label>
                            <input type="text" class="form-control" name="mapping_id" placeholder="Mapping ID" >
                        </div>
                    </div>
                    <div class="col-md-12 text-right">
                        <a href="{{route('program-list')}}" class="btn btn-dark mr-2 ml-auto">exit</a>
    <button type="submit" class="btn btn-success mr-2 ml-auto">Add Program</button>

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

                departments.forEach((item) => {

                    let option = document.createElement('option');
                    option.value = item.department_id;
                    option.textContent = item.department_short_name;
                    dept.appendChild(option)
                })
            })
                .catch(err => console.error(err));
        }
    </script>
@endsection
