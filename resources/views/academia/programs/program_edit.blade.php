@extends('layout.main')
@section('title', 'Program Edit')

<style>
    .card {
        border: 1px solid #00c282;
        font: message-box;
        box-shadow: 0 0 5px #00c282;
    }
</style>

@section('main')

    <div class="container-fluid" style="background: white;margin-top: -10px;">
        <div class="row page-titles">
            <div class="col-md-6 align-self-center">
                <h4 class="text-themecolor">@yield('title')</h4>
            </div>
            <div class="col-md-6 align-self-center text-right">
                <div class="d-flex justify-content-end align-items-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('program-list') }}">Program List</a></li>
                        <li class="breadcrumb-item active">@yield('title')</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <br>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('program-update', $data->program_id) }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="" class="form-control-label">Program Name</label>
                            <input type="text" class="form-control" name="program_name" placeholder="Program Name"
                                value="{{ $data->program_name }}">
                            <input type="hidden" class="form-control" name="program_id" value="{{ $data->program_id }}">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="" class="form-control-label">Program Short Name</label>
                            <input type="text" class="form-control" name="program_short_name"
                                placeholder="Program Short Name" value="{{ $data->program_short_name }}">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="" class="form-control-label">Degree Name</label>
                            <input type="text" class="form-control" name="degree_name" placeholder="Degree Name"
                                value="{{ $data->degree_name }}">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="" class="form-control-label">Faculty</label>
                            <select name="faculty_id" class="form-control " id="faculty_id" onchange="getDept(this.value)">
                                <option value="" selected disabled>Select Facluty</option>
                                @foreach ($faculties as $item)
                                    <option value="{{ $item->faculty_id }}"
                                        @if ($item->faculty_id == $data->faculty_id) selected @endif>{{ $item->faculty }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="" class="form-control-label">Department</label>
                            <select name="department_id" class="form-control select2" id="dept_id">
                                <option selected disabled value="">Select Department</option>
                                @foreach ($dept as $item)
                                    <option value="{{ $item->department_id }}"
                                        @if ($item->department_id == $data->department_id) selected @endif>{{ $item->department_name }}
                                    </option>
                                @endforeach
                            </select>
                            @if ($errors->has('department_id'))
                                <span class="text-danger">{{ $errors->first('department_id') }}</span>
                            @endif
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="" class="form-control-label">Program Type</label>
                            <select name="program_type" class="form-control select2" id="">
                                <option selected disabled value="">Select Program Type</option>
                                <option value="Undergraduate" @if ('Undergraduate' == $data->program_type) selected @endif>
                                    Undergraduate</option>
                                <option value="Graduate" @if ('Graduate' == $data->program_type) selected @endif>Graduate</option>
                                <option value="Post-Graduate" @if ('Post-Graduate' == $data->program_type) selected @endif>
                                    Post-Graduate</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="" class="form-control-label">Minimum Duration in Years to complete
                                Degree</label>
                            <input type="text" class="form-control" name="duration_in_years" placeholder="Degree Name"
                                value="{{ $data->duration_in_years }}">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="" class="form-control-label">Maximum Duration in Years to complete
                                Degree</label>
                            <input type="text" class="form-control" name="max_duration_in_years"
                                placeholder="Degree Name" value="{{ $data->max_duration_in_years }}">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="" class="form-control-label">Minimum CGPA to obtain Degree</label>
                            <input type="text" class="form-control" name="minimum_cgpa_to_obtain_degree"
                                placeholder="Degree Name"
                                value="{{ isset($data->minimum_cgpa_to_obtain_degree) ? $data->minimum_cgpa_to_obtain_degree : '' }}">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="" class="form-control-label">Minimum Credit Hrs required to obtain
                                Degree</label>
                            <input type="text" class="form-control" name="credit_hrs" placeholder="Degree Name"
                                value="{{ $data->credit_hrs }}">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="" class="form-control-label">Course Plan</label>
                            <select name="course_plan" class="form-control select2" id="">
                                <option selected disabled value="">Course Plan</option>
                                <option value="Course Base Plan" @if ('Course Base Plan' == $data->course_plan) selected @endif>Course
                                    Base Plan</option>
                                <option value="Semester Base Plan" @if ('Semester Base Plan' == $data->course_plan) selected @endif>
                                    Semester Base Plan</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="" class="form-control-label">Program Status</label>
                            <select name="program_status" class="form-control select2" id="">
                                <option value="Active" @if ('Active' == $data->program_status) selected @endif>Active</option>
                                <option value="Obsolete" @if ('Obsolete' == $data->program_status) selected @endif>Obsolete
                                </option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="" class="form-control-label">OBE Implementation</label>
                            <select name="obe_implementation" class="form-control select2" id="">
                                <option value="N" @if ('N' == $data->obe_implementation) selected @endif>N</option>
                                <option value="Y" @if ('Y' == $data->obe_implementation) selected @endif>Y</option>
                                {{--                                    <option value="S" @if ('S' == $data->obe_implementation) selected @endif>S</option> --}}
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="" class="form-control-label">Mapping ID</label>
                            <input type="text" class="form-control" name="mapping_id" placeholder="Degree Name"
                                value="{{ $data->mapping_id }}">
                        </div>
                    </div>
                    <div class="col-md-12 text-right">
                        <a href="{{ route('program-list') }}" class="btn btn-dark mr-2 ml-auto">Exit</a>
                        <a href="{{ route('program-delete', ['id' => $data->program_id]) }}"
                            class="btn btn-danger mr-2 ml-auto"
                            onclick="return confirm('Are you sure you want to delete this program?')">Delete</a>
                        <button type="submit" class="btn btn-success">Apply Changes</button>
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
            fetch('{{ route('getDptList') }}', {
                    method: 'post',
                    body: JSON.stringify({
                        faculty_id: val
                    }),
                    headers: {
                        'Content-Type': 'application/json',
                        "X-CSRF-Token": csrfToken
                    }
                })
                .then(response => response.json())
                .then(data => {
                    departments = data
                    dept.innerHTML = ''
                    if (data.length === 0) {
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
