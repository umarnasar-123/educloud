@extends('layout.main')
@section('title', 'Semesters Accessible in Programs')

<style>
    .pro-sec strong {
        font-weight: 700;
        font-size: 16px;
    }

    .semester-sec {
        color: #00c282;
        text-transform: uppercase;
    }

    .page-titles h4 {
        font-weight: 600;
    }
</style>

@section('main')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="container-fluid" style="background: white;" id="text17456">
        <div class="row page-titles">
            <div class="col-md-5 align-self-center">
                <h4 class="text-themecolor">@yield('title')</h4>
            </div>
            <div class="col-md-7 align-self-center text-right">
                <div class="d-flex justify-content-end align-items-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item active"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item">@yield('title')</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Basic example section start -->
    <br>
    
    <section class="pro-sec" id="basic-examples">
        <div class="card">
            <div style="border: 1px solid #00c282;font: message-box;box-shadow: 0 0 5px #00c282;" class="card-content">
                <div class="card-body">
                    <div class="form-group">

                        <div class="row">

                            <div class="col-md-4">
                                <label class="control-label text-end"><strong>Faculty</strong></label>
                                <select class="form-control form-select select2" onchange="getDept();" name="faculty_id"
                                    id="faculty_id" required>
                                    <option value="0" disabled selected> Select Faculty </option>
                                    @foreach ($faculties as $key => $item)
                                        <option value="{{ $item->faculty_id }}">{{ $item->faculty }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="exampleInputEmail1"><strong>Department</strong></label>
                                    <select class="custom-select form-control select2" onchange="getPrg();"
                                        name="department" id="department">
                                        <option value=""> Select Department </option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="exampleInputEmail1"><strong>Program</strong></label>
                                    <select class="custom-select form-control select2" onchange="semesterInfo(this.value)"
                                        name="programs" id="programs">
                                        <option value=""> Select Program </option>
                                    </select>
                                </div>
                            </div>

                            {{--                  <div class="col-md-6"> --}}
                            {{--                      <label class="control-label text-end col-md-3">Add Program to campus</label> --}}
                            {{--                      <select class="form-control form-select select2" name="program_id" id="program_id" onchange="addProgramToProject(this);" required> --}}
                            {{--                          <option value="0" disabled selected>Select Program</option> --}}
                            {{--                          @foreach ($programs as $key => $item) --}}
                            {{--                              <option --}}
                            {{--                                  value="{{$item->program_id}}">{{$item->program_name}}</option> --}}
                            {{--                          @endforeach --}}
                            {{--                      </select> --}}
                            {{--                  </div> --}}

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="card semester-sec" id="data-tab">
        <div style="border: 1px solid #00c282;box-shadow: 0 0 5px #00c282;" class="card-content">
            <div class="row">
                <div class="col-md-6" id="assigned_div">
                    <p class="mt-4 p-2" style="font-size: 20px;font-weight: 500;">
                        Semesters Already Assigned To Selected Program</p>
                    <ul id="assigned" class="list-unstyled p-2"
                        style="max-width:100%;height: 500px;overflow: hidden;overflow-y: scroll;">
                    </ul>
                </div>
                <div class="col-md-6" id="not_assigned_div">
                    <p class="mt-4 p-2" style="font-size: 20px;font-weight: 500;">
                        Semesters Not Yet Assigned To Selected Program</p>

                    <ul id="not_assigned" class="list-unstyled p-2"
                        style="max-width:100%;height: 500px;overflow: hidden;overflow-y: scroll;">
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <!-- // Basic example section end -->

@endsection

@section('script')

    {{--    <script src="{{asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js')}}"></script> --}}
    {{--    <script src="{{asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js')}}"></script> --}}
    <script>
        $('#data-tab').css('display', 'none')

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        function getDept() {
            // console.log();
            $('#program').html('');
            $('#department').html('');
            $('#programs').html('');
            $('#assigned').html('');
            $('#not_assigned').html('');
            $("#department").append(new Option("Select Department", ""));
            $("#programs").append(new Option("Select Program", ""));
            $('#data-tab').css('display', 'none')

            let faculty_id = $('#faculty_id').val();

            $option = '<option selected disabled>-- Select Module --</option>';
            $.ajax({
                type: "POST",
                url: '{{ route('getexamdept') }}',
                data: {
                    faculty_id: faculty_id
                },
                success: function(response) {
                    var html = '';
                    // console.log(html);
                    // console.log(response.data.data.emp_id);
                    $("#department").empty();
                    $("#department").append("<option value=''> Select Department </option>");
                    $.each(response.response.data, function(i, v) {
                        // console.log(v.offer_id);
                        // console.log(html);
                        $("#department").append("<option value='" + v.department_id + "'>" + v
                            .department_name + "</option>");
                    })
                }
            });
        }

        function getPrg() {
            $('#programs').html('');
            $("#programs").append(new Option("Select Program", ""));
            $('#assigned').html('');
            $('#not_assigned').html('');
            $('#data-tab').css('display', 'none')

            let department = $('#department').val();
            let faculty_id = $('#faculty_id').val();
            console.log(department);
            $option = '<option selected disabled>-- Select Program --</option>';
            $.ajax({
                type: "POST",
                url: '{{ route('get-semester-program') }}',
                data: {
                    department: department,
                    faculty_id: faculty_id
                },
                success: function(response) {
                    var html = '';
                    // console.log(html);
                    // console.log(response.data.data.emp_id);
                    $("#programs").empty();
                    $("#programs").append("<option value=''> Select Program </option>");
                    $.each(response.response.data, function(i, v) {
                        // console.log(v.program_id);
                        console.log(html);
                        $("#programs").append("<option value='" + v.program_id + "'>" + v.program_name +
                            "</option>");
                    })
                }
            });
        }

        function semesterInfo(e) {

            document.getElementById('assigned').innerHTML = '';
            document.getElementById('not_assigned').innerHTML = '';

            const csrfToken = document.head.querySelector("[name~=csrf-token][content]").content;
            let assigned = document.querySelector('#assigned');
            let not_assigned = document.querySelector('#not_assigned');

            let AssignedSemester;
            let NotAssignedSemester;
            fetch('{{ route('AssignedAndNotSemester') }}', {
                    method: 'post',
                    body: JSON.stringify(e),
                    headers: {
                        'Content-Type': 'application/json',
                        "X-CSRF-Token": csrfToken
                    }
                })
                .then(response => response.json())
                .then(data => {
                    AssignedSemester = data.response.data.AssignedSemester
                    NotAssignedSemester = data.response.data.NotAssignedSemester
                }).then(() => {

                    NotAssignedSemester.forEach((item) => {
                        let li = document.createElement("li");
                        let a = document.createElement("button");
                        a.style.background = 'none';
                        a.style.border = 'none';
                        a.style.fontSize = '16px';
                        a.style.borderBottom = '1px solid #b4b4b4';
                        a.style.width = '100%';
                        a.style.textAlign = 'left';
                        a.style.paddingBottom = '5px';
                        a.style.color = '#454040';
                        a.id = item.semester_id;
                        let t = document.createTextNode(item.semester_name);
                        li.appendChild(a);
                        a.appendChild(t);
                        not_assigned.appendChild(li);
                    })

                    function assign_li() {
                        let status;
                        console.log(this.children[0].id)
                        console.log(e)
                        const postData = {
                            sem_id: this.children[0].id,
                            pr_id: e
                        }

                        fetch('{{ route('assignProgramSemester') }}', {
                                method: 'post',
                                body: JSON.stringify(postData),
                                headers: {
                                    'Content-Type': 'application/json',
                                    "X-CSRF-Token": csrfToken
                                }
                            })
                            .then(response => response.json())
                            .then(data => {
                                status = data.response.data.status
                            }).then(() => {
                                if (status === true) {
                                    refresh_div();
                                }
                            })
                            .catch(err => console.error(err));
                    }
                    let not_ass = not_assigned.querySelectorAll('li');
                    not_ass.forEach(lis => lis.addEventListener('dblclick', assign_li));

                    AssignedSemester.forEach((item) => {

                        //Not Assigned
                        let li = document.createElement("li");
                        let a = document.createElement("button");
                        a.style.background = 'none';
                        a.style.border = 'none';
                        a.style.fontSize = '16px';
                        a.style.borderBottom = '1px solid #b4b4b4';
                        a.style.width = '100%';
                        a.style.textAlign = 'left';
                        a.style.paddingBottom = '5px';
                        a.style.color = '#454040';

                        a.id = item.semester_id;
                        let t = document.createTextNode(item.semester_name);
                        li.appendChild(a);
                        a.appendChild(t);
                        assigned.appendChild(li);
                        $('#data-tab').css('display', 'block')
                    })

                    function delete_li() {
                        console.log(this.children[0].id)
                        console.log(e)

                        let status;
                        console.log(this.children[0].id)
                        console.log(e)
                        const postData = {
                            sem_id: this.children[0].id,
                            pr_id: e
                        }
                        let result = confirm("Do you want to delete?");
                        if (result) {

                            fetch('{{ route('deleteProgramSemester') }}', {
                                    method: 'post',
                                    body: JSON.stringify(postData),
                                    headers: {
                                        'Content-Type': 'application/json',
                                        "X-CSRF-Token": csrfToken
                                    }
                                })
                                .then(response => response.json())
                                .then(data => {
                                    status = data
                                }).then(() => {
                                    if (status === 1) {
                                        refresh_div();
                                    }
                                })
                                .catch(err => console.error(err));
                        }
                    }
                    let ass = assigned.querySelectorAll('li');
                    ass.forEach(lis => lis.addEventListener('dblclick', delete_li));
                })
                .catch(err => console.error(err));
        }

        function refresh_div() {
            let drp = document.getElementById('programs');
            let val = drp.value;
            semesterInfo(val);
        }
    </script>

@endsection
