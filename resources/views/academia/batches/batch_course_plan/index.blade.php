@extends('layout.main')
@section('title', 'Batches Course Plan')

@section('main')

    <div class="container-fluid" style="background: white;margin-top: -10px;" id="text17456">
        <div class="row page-titles">
            <div class="col-md-6 align-self-center">
                <h4 class="text-themecolor">@yield('title')</h4>
            </div>
            <div class="col-md-6 align-self-center text-right">
                <div class="d-flex justify-content-end align-items-center">
                    <ol class="breadcrumb">

                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>

                        <li class="breadcrumb-item active">@yield('title')</li>
                    </ol>
                    {{--                <a type="button" href="{{route('batch-definition-create')}}" class="btn btn-info m-l-15"><i class="fa fa-plus-circle"></i>Add New Batch</a> --}}
                </div>
            </div>
        </div>
    </div>
    <br>
    <div class="row">
        <div class="col-12">
            @if (session()->has('status'))
                <div class="alert alert-success">
                    {{ session()->get('status') }}
                </div>
            @endif

            @if (session()->has('errors'))
                <div class="alert alert-danger">
                    {{ session()->get('errors') }}
                </div>
            @endif
        </div>
    </div>

    <div class="card">
        <div class="card-body">

            <form id="searchForm" action="{{ route('batch-course-plan') }}" method="GET">
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="class_code_id_search" class="form-control-label">Search by Class Code ID</label>
                            <input type="text" class="form-control" name="class_code_id_search" id="class_code_id_search" value="{{ isset($class_code_id1) ? $class_code_id1 : '' }}">
                        </div>
                    </div>
                </div>
            </form>

            <form action="{{ route('batch-course-plan') }}" method="get">
                <div class="row">
                    <div class="col-md-2">
                        <div class="form-group">
                            <label for="" class="form-control-label">Project</label>
                            <select name="project_id" class="form-control select2" id="project_id" required>
                                <option value="" selected>Select Project</option>
                                @foreach ($projects as $item)
                                    {{-- <option  value="{{$item->project_id}}">{{$item->project}}</option> --}}
                                    <option value="{{ $item->project_id }}"
                                        @if ($project_id == $item->project_id) selected @endif>{{ $item->project }}</option>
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
                            <select name="faculty_id" class="form-control select2" id="faculty_id"
                                onchange="getPrg(this.value)" required>
                                <option value="" selected>Select Facluty</option>
                                @foreach ($faculties as $item)
                                    {{-- <option  value="{{$item->faculty_id}}">{{$item->faculty}}</option> --}}
                                    <option value="{{ $item->faculty_id }}"
                                        @if ($faculty_id == $item->faculty_id) selected @endif>{{ $item->faculty }}</option>
                                @endforeach
                            </select>
                            @if ($errors->has('faculty_id'))
                                <span class="text-danger">{{ $errors->first('faculty_id') }}</span>
                            @endif
                        </div>
                    </div>

                    <div class="col-md-2">
                        <div class="form-group">
                            <label for="" class="form-control-label">Programs</label>
                            <select name="program_id" class="form-control select2" id="program_id"
                                onchange="getSem(this.value);getClassCode(this.value);" required>
                                <option selected value="">Select Program</option>
                                @foreach ($programs as $item)
                                    {{-- <option  value="{{$item->faculty_id}}">{{$item->faculty}}</option> --}}
                                    <option value="{{ $item->program_id }}"
                                        @if ($program_id == $item->program_id) selected @endif>{{ $item->program_short_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="" class="form-control-label">Class Code</label>
                            <select name="class_code_id" class="form-control select2" id="class_code_id" required>
                                <option selected>Select Class Code</option>
                                @if (isset($class_code_name))
                                <option value="{{ $class_code_id1 }}" selected>{{ isset($class_code_name) ? $class_code_name : '' }}</option>
                                @endif
                            </select>
                        </div>
                    </div>

                    <div class="col-md-2">
                        <div class="form-group">
                            <label for="" class="form-control-label">Semesters</label>
                            <select name="semester_id" class="form-control select2" id="semester_id">
                                <option selected value="">Select Semester</option>
                                @foreach ($sem_id as $item)
                                    {{-- <option  value="{{$item->faculty_id}}">{{$item->faculty}}</option> --}}
                                    if
                                    <option value="{{ $item->semester_id }}"
                                        @if (isset($_GET['semester_id'])) @if ($_GET['semester_id'] == $item->semester_id) selected @endif @endif>{{ $item->semester_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    
                    <div class="col-md-12 float-right">
                        <button style="margin-right: 1.5rem;margin-top: -4rem;" type="submit"
                            class="btn btn-primary float-right">Submit</button>
                    </div>
                

                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="row">

                <div class="col-md-6">
                    <h3 class="">Assigned Courses</h3>
                    <form action="{{ url('delete/batch/assigned/course') }}" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="table-responsive m-t-40">
                            <table id="" class="table display table-bordered">
                                <thead>
                                    <tr>
                                        {{-- <th></th> --}}
                                        <th><input type="checkbox" id="selectAll"></th>
                                        <th>ID</th>
                                        <th>Course Code</th>
                                        <th>Course Title</th>
                                        <th>Credit Hrs</th>
                                        <th>Semester</th>
                                        <th>Prereq</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $total_cr = 0;
                                    ?>
                                    <?php
                                 if (isset($assigned_courses) && $assigned_courses) {
                                 ?>

                                    @foreach ($assigned_courses as $key => $item)
                                        <tr>
                                            {{-- <td></td> --}}
                                            <td style="width: 63px;">
                                                <input type="checkbox" class="offerCheckbox" name="selectedOfferNumberss[{{ $key }}]"
                                                    value="{{ $item->row_id }}">
                                            </td>
                                            <td>{{ $item->course_id }}</td>
                                            <td>{{ $item->course_code }}</td>
                                            <td>{{ $item->course_title }}</td>
                                            <td>{{ $item->credit_hrs }}</td>
                                            <?php
                                            $total_cr += $item->credit_hrs;
                                            ?>
                                            <td>{{ $item->semester_name }}</td>
                                            <td>

                                                @php
                                                    $results = DB::table('COURSE_PREREQUISITE as a')
                                                        ->select(
                                                            DB::raw('NVL(prerequisite_course_id, NULL) as prereq_id'),
                                                        )
                                                        ->where('course_id', '=', $item->course_id) // if you need to filter based on course_id
                                                        ->get();

                                                    // Extract the 'prereq_id' values and implode them into a comma-separated string
                                                    $commaSeparatedIds = $results->pluck('prereq_id')->implode(',');

                                                @endphp

                                                {{ $commaSeparatedIds }}
                                            </td>
                                        </tr>
                                    @endforeach
                                    <?php
                                     }
                                ?>

                                    <input style="margin-left: 0.5rem;margin-bottom: 0.5rem;" name="delete"
                                        onclick="return confirm('Are you sure?')" class="btn btn-danger" type="submit"
                                        value="delete">
                                </tbody>
                                <tr style="background: #aaa;">
                                    <td><b>Total Credit Hours</b></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td><b>{{ $total_cr }}</b></td>
                                    <td></td>
                                    <td></td>
                                </tr>
                            </table>
                        </div>
                    </form>
                </div>

                <div class="col-md-6">
                    <h3 class="">Courses not yet added to batch</h3>
                    @if (!empty($_GET['semester_id']) || (isset($_GET['semester_id']) && $_GET['semester_id'] == 0))

                    <button style="margin-bottom: 0.5rem;" type="button" id="add_button_courses"
                        class="btn btn-clr btn-sm">Submit</button>
                        @endif
                    <input type="hidden" id="class_code_id_1"
                        value="{{ isset($_GET['class_code_id']) && $_GET['class_code_id'] ? $_GET['class_code_id'] : '' }}">
                        <input type="hidden" id="semester_id_1"
                        value="{{ isset($_GET['semester_id']) && $_GET['semester_id'] !== '' ? $_GET['semester_id'] : '' }}">

                    @php
                       if (isset($_GET['class_code_id']) || isset($_GET['class_code_id_search'])) {
    $class_code_id = $_GET['class_code_id'] ?? $_GET['class_code_id_search'];

    $courses_list = DB::table('courses')
        ->where('faculty_id', $faculty_id)
        ->whereNotIn('course_id', function ($query) use ($class_code_id) {
            $query
                ->select('course_id')
                ->from('CLASS_CODE_SEMESTER_COURSES')
                ->where('class_code_id', $class_code_id);
        })
        ->get();
} else {
    $courses_list = [];
}

                    @endphp

                    <table id="config-table" class="table display table-bordered">
                        <thead>
                            <tr>
                                <th></th>
                                <th>Course ID</th>
                                <th>Course Code</th>
                                <th>Course Title</th>
                                <th>Credit Hrs</th>
                                <th>Prereq</th>
                            </tr>
                        </thead>
                        <tbody>

                            <?php
                             if (isset($courses_list) && $courses_list) {
                             ?>

                            @foreach ($courses_list as $key => $item)
                                {{-- <input type="hidden" id="course_id[]" value="{{ $item->course_id }}"> --}}
                                <tr>
                                    {{-- <td></td> --}}
                                    <td style="width: 63px;">
                                        <input type="checkbox" class="selectedOfferNumberss2233"
                                            value="{{ $item->course_id }}">
                                    </td>
                                    <td>{{ $item->course_id }}</td>
                                    <td>{{ $item->course_code }}</td>
                                    <td>{{ $item->course_title }}</td>
                                    <td>{{ $item->credit_hrs }}</td>

                                    <td>

                                        @php
                                            $results = DB::table('COURSE_PREREQUISITE as a')
                                                ->select(DB::raw('NVL(prerequisite_course_id, NULL) as prereq_id'))
                                                ->where('course_id', '=', $item->course_id) // if you need to filter based on course_id
                                                ->get();

                                            // Extract the 'prereq_id' values and implode them into a comma-separated string
                                            $commaSeparatedIds = $results->pluck('prereq_id')->implode(',');

                                        @endphp

                                        {{ $commaSeparatedIds }}
                                    </td>
                                </tr>
                            @endforeach
                            <?php
                                 }
                            ?>

                        </tbody>
                    </table>

                    {{-- <form action="{{ route('batch-grade-store') }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label for="" class="form-control-label">Course</label>
                           
                            <select name="course_id" class="form-control select2" id="course_id">
                                <option>Select Course</option>
                                @foreach ($courses_list as $item)
                                <option value="{{ $item->course_id }}">{{ $item->course_title }}</option>
                                    
                                @endforeach
                            </select>
                            <input type="hidden" name="class_code_id"
                                value="{{ isset($_GET['class_code_id']) && $_GET['class_code_id'] ? $_GET['class_code_id'] : '' }}">
                            <input type="hidden" name="semester_id"
                                value="{{ isset($_GET['semester_id']) && $_GET['semester_id'] ? $_GET['semester_id'] : '' }}">
                        </div>
                        <button type="submit" class="btn btn-primary float-right">Submit</button>
                    </form> --}}
                </div>
            </div>
        </div>
    </div>

@endsection

@section('script')

    <script src="{{ asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script>
    <script type="text/javascript" src="https://unpkg.com/xlsx@0.15.1/dist/xlsx.full.min.js"></script>
    <script>
        const csrfToken = document.head.querySelector("[name~=csrf-token][content]").content;

        $('#config-table').DataTable({
            // responsive: true,
            'lengthMenu': [
                [10, 25, 50, 100, -1],
                [10, 25, 50, 100, "All"]
            ],
            // 'paging': False,
        });
        $('#config-table2').DataTable({
            // responsive: true,
            'lengthMenu': [
                [10, 25, 50, 100, -1],
                [10, 25, 50, 100, "All"]
            ],
        });

        // let project = document.getElementById('project_id');
        // let departments = document.getElementById('dept_id');
        let program = document.getElementById('program_id');

        let semester = document.getElementById('semester_id');

        function getPrg(val) {
            let programs;
            fetch('{{ route('getPrgList') }}', {
                    method: 'post',
                    body: JSON.stringify({
                        faculty_id: val,
                        project_id: Number(project_id.value)
                    }),
                    headers: {
                        'Content-Type': 'application/json',
                        "X-CSRF-Token": csrfToken
                    }
                })
                .then(response => response.json())
                .then(data => {
                    programs = data
                    program.innerHTML = ''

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
                        option.textContent = item.program_short_name;
                        program.appendChild(option)
                    })
                })
                .catch(err => console.error(err));
        }

        function getSem(val) {

            let semesters;
            fetch('{{ route('getSemList') }}', {
                    method: 'post',
                    body: JSON.stringify({
                        program_id: val
                    }),
                    headers: {
                        'Content-Type': 'application/json',
                        "X-CSRF-Token": csrfToken
                    }
                })
                .then(response => response.json())
                .then(data => {
                    semesters = data
                    semester.innerHTML = ''
                    if (data.length === 0) {
                        let option = document.createElement('option');
                        option.value = '';
                        option.textContent = 'No Record Available';
                        semester.appendChild(option)
                    }

                }).then(() => {
                    let option = document.createElement('option');
                    option.value = '';
                    option.textContent = 'Select Semester';
                    semester.appendChild(option)
                    semesters.forEach((item) => {

                        let option = document.createElement('option');

                        option.value = item.semester_id;
                        option.textContent = item.semester_name;
                        semester.appendChild(option)
                    })
                })
                .catch(err => console.error(err));
        }


        let classCode = document.getElementById('class_code_id');

        function getClassCode(val) {

            let classCodes;
            fetch('{{ route('getClassCode') }}', {
                    method: 'post',
                    body: JSON.stringify({
                        program_id: val,
                        project_id: Number(project_id.value)
                    }),
                    headers: {
                        'Content-Type': 'application/json',
                        "X-CSRF-Token": csrfToken
                    }
                })
                .then(response => response.json())
                .then(data => {
                    classCodes = data
                    classCode.innerHTML = ''
                    if (data.length === 0) {
                        let option = document.createElement('option');
                        option.value = '';
                        option.textContent = 'No Record Available';
                        classCode.appendChild(option)
                    }

                }).then(() => {
                    let option = document.createElement('option');
                    option.value = '';
                    option.textContent = 'Select Class Code';
                    classCode.appendChild(option)
                    classCodes.forEach((item) => {

                        let option = document.createElement('option');

                        option.value = item.class_code_id;
                        option.textContent = item.class_code;
                        classCode.appendChild(option)
                    })
                })
                .catch(err => console.error(err));
        }

        // getSem(document.getElementById('program_id').value);
        // getClassCode(document.getElementById('program_id').value);

        function addCourse(e) {

            fetch('{{ route('batch-course-plan-store') }}', {
                    method: 'post',
                    body: JSON.stringify({
                        course_id: e,
                        semester_id: Number(semester.value),
                        class_code_id: Number(classCode.value)
                    }),
                    headers: {
                        'Content-Type': 'application/json',
                        "X-CSRF-Token": csrfToken
                    }
                })
                .then(response => response.json())
                .then(data => {
                    console.log(data);
                })
                .catch(err => console.error(err));
        }

        function html_table_to_excel4(type) {
            var data = document.getElementById('faculty_wise');

            var file = XLSX.utils.table_to_book(data, {
                sheet: "sheet1"
            });

            XLSX.write(file, {
                bookType: type,
                bookSST: true,
                type: 'base64'
            });

            XLSX.writeFile(file, 'Student Faculty Wise.' + type);
        }

        const export_button4 = document.getElementById('export_button_faculty');

        export_button4.addEventListener('click', () => {
            html_table_to_excel4('xlsx');
        });
    </script>
    <script>
        // Replace this with your actual data
        const data = {!! json_encode($c_code) !!};

        const select = document.getElementById('class_code_id');

        // Function to populate the select with options
        const populateSelect = (data) => {
            data.forEach(item => {
                let class_code_id =
                    {{ isset($_GET['class_code_id']) && $_GET['class_code_id'] ? $_GET['class_code_id'] : '' }};
                const option = document.createElement('option');
                option.value = item.class_code_id;

                if (class_code_id == item.class_code_id) {
                    option.selected = 'selected'
                }

                option.textContent = item.class_code;
                select.appendChild(option);
            });
        };

        // Initial population
        populateSelect(data);

        // Implement client-side search
        select.addEventListener('input', (e) => {
            const searchText = e.target.value.toLowerCase();
            select.innerHTML = '<option>Select Class Code</option>'; // Clear existing options

            const filteredOptions = data.filter(item => item.class_code.toLowerCase().includes(searchText));
            populateSelect(filteredOptions);
        });

        // Get a reference to the select element
        const selectElement = document.getElementById('course_id');

        // Function to append options to the select element
        function appendOptionsToSelect(data) {
            // Iterate over the data array and create options
            data.forEach(course => {
                const option = document.createElement('option');
                option.value = course.course_id;
                option.textContent = course.course_title + '  ----  ' + course
                    .course_id; // You can customize this based on your data structure
                selectElement.appendChild(option);
            });
        }

        // Simulate an asynchronous delay (replace this with an actual AJAX request)
        async function simulateAsyncDataLoad() {
            return new Promise(resolve => {
                setTimeout(() => {
                    const coursesData = {!! json_encode($courses) !!};
                    resolve(coursesData);
                }, 2000); // Simulating a 2-second delay
            });
        }

        // Call the function to simulate asynchronous data load
        simulateAsyncDataLoad()
            .then(data => {
                // Once data is available, call the function to append options
                appendOptionsToSelect(data);
            })
            .catch(error => {
                console.error('Error:', error);
            });

        $(document).ready(function() {
            $('#add_button_courses').click(function() {
                var selectedCourses = [];

                $('.selectedOfferNumberss2233:checked').each(function() {
                    selectedCourses.push($(this).val());
                });

                var classCodeId = $('#class_code_id_1').val();
                var semesterId = $('#semester_id_1').val();

                // Make the AJAX request
                $.ajax({
                    url: '{{ route('batch-grade-store') }}', // Define your route in routes/web.php
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        selected_courses: selectedCourses,
                        class_code_id: classCodeId,
                        semester_id: semesterId
                    },
                    success: function(response) {
                        if (response.success) {
                            alert('Courses saved successfully!');
                            // Optionally, refresh or update the table
                            location.reload();
                        } else {
                            alert('Error Saving Courses!');
                        }
                    },
                    error: function() {
                        alert('An Error Occurred While Saving.');
                    }
                });
            });
        });
    </script>

<script>
    $(document).ready(function() {
        $('#class_code_id_search').on('keypress', function(event) {
            if (event.key === 'Enter') {
                event.preventDefault(); // Prevent the default action
                $('#searchForm').submit(); // Submit the form
            }
        });

        // Toggle all checkboxes when the master checkbox is clicked
        $('#selectAll').on('change', function () {
            $('.offerCheckbox').prop('checked', this.checked);
        });

        // Update the master checkbox based on individual checkbox changes
        $('.offerCheckbox').on('change', function () {
            const allChecked = $('.offerCheckbox').length === $('.offerCheckbox:checked').length;
            $('#selectAll').prop('checked', allChecked);
        });
    });
</script>

@endsection
