@extends('layout.main')
@section('title','Course Offering')

@section('main')
<div class="container-fluid" style="background: white;margin-top: -10px;">
    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Course Offering</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                    <li class="breadcrumb-item active">Course Offering</li>
                </ol>
            </div>
        </div>
    </div>
</div>
{{-- <br> --}}
    <div class="row">
        <div class="col-md-12">

        @if(session()->has('status'))
            <div class="alert alert-success">
                {{ session()->get('status') }}
            </div>
        @endif

        @if(session()->has('errors'))
            <div class="alert alert-danger">
                {{ session()->get('errors') }}
            </div>
        @endif
    </div>
    <br>
            <div class="card">

                <div class="card-body p-b-0">
{{--                    <h4 class="card-title">Leave Apply Form</h4>--}}
<div class="col-md-2 offset-10 text-right">
    <a href="{{ url('/get/offered/courses?offer_type='.$offer_typee.'&project='.$project_id.'&faculty='.$faculty_id.'&dept=') }}" class="btn btn-secondary">Exit</a>
</div>
                    <div class="tab-content">
                        <div class="tab-pane active" id="home7" role="tabpanel">
                            <div class="p-20">

                            <form class="form pt-3" method="post" enctype="multipart/form-data" action="{{route('save-offer-program')}}">
                                @csrf
                                <input type="hidden" name="offer_typee" value="{{$offer_typee}}">
                                <input type="hidden" name="project_id" value="{{$project_id}}">
                                <input type="hidden" name="faculty_id" value="{{$faculty_id}}">
                                <div class="row">

                                    <div class="col-md-3" >
                                        <div class="form-group" id="">
                                            <label>Offer ID</label>
                                            <div class="input-group mb-3">

                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-3" >
                                        <div class="form-group" id="">
                                            <label>Offer Type</label>
                                            <div class="input-group mb-3">
                                                <select id="offer_type" name="offer_type" class="form-control custom-select" required>
                                                    <option value="">Choose an Offer type</option>
                                                    @foreach ( $offer_type as $ot )
                                                        <option value="{{ $ot->type2 }}">{{ $ot->type2 }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-3" >
                                        <div class="form-group">
                                            <label class="control-label">Project</label>
                                            <select id="project" name="project" class="form-control custom-select" required>
                                            <option value="">Choose a Project</option>
                                                @foreach ( $projects as $pro )
                                                <option value="{{ $pro->project_id }}">{{ $pro->project }}</option>
                                                @endforeach

                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-3" >
                                        <div class="form-group" id="">
                                            <label>Faculty</label>
                                            <div class="input-group mb-3">
                                                <select id="faculty" name="faculty" class="form-control custom-select" onchange="getPrg(this.value)" required>
                                                    <option value="">Choose a Faculty</option>
                                                    @foreach ( $faculties as $fac )
                                                        <option value="{{ $fac->faculty_id }}">{{ $fac->faculty }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                </div>

                                <div class="row">
                                    <div class="col-md-3" >
                                        <div class="form-group" id="">
                                            <label>Dept</label>
                                            <div class="input-group mb-3">
                                                <select id="dept" name="dept" class="form-control custom-select">
                                                    <option value="">Choose a Dept</option>

                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-3" >
                                        <div class="form-group" id="">
                                            <label>Program</label>
                                            <div class="input-group mb-3">
                                                <select id="program" name="program" class="form-control custom-select" required>
                                                    <option value="">Choose a Program</option>

                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-3" >
                                        <div class="form-group" id="">
                                            <label>Reg Start Date</label>
                                            <div class="input-group mb-3">
                                                <input id="rsd" type="date" class="form-control " name="rsd">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-3" >
                                        <div class="form-group" id="">
                                            <label>Reg End Date</label>
                                            <div class="input-group mb-3">
                                                <input id="red" type="date" class="form-control " name="red">
                                            </div>
                                        </div>
                                    </div>

                                </div>

                                <div class="row">
                                    <div class="col-md-3" >
                                        <div class="form-group" id="">
                                            <label>Add & Drop Date</label>
                                            <div class="input-group mb-3">
                                                <input id="addate" type="date" class="form-control "  name="addate">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-3" >
                                        <div class="form-group" id="">
                                            <label>Evaluation Date</label>
                                            <div class="input-group mb-3">
                                                <input id="ed" type="date" class="form-control " name="ed">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-3" >
                                        <div class="form-group" id="">
                                            <label>Activity End Date</label>
                                            <div class="input-group mb-3">
                                                <input id="aed" type="date" class="form-control " name="aed">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6" >
                                        <h3 class="box-title m-t-40">Applicable for Summer Semester Only</h3>
                                        <hr>
                                        <div class="row">
                                            <div class="col-md-6" >
                                                <div class="form-group" id="">
                                                    <label>Reg Restriction</label>
                                                    <div class="input-group mb-3">
                                                        <strong>Student can not Register Fresh Course</strong>
                                                        <input type="hidden" class="form-control " name="srr" id="srr" value="2">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6" >
                                                <div class="form-group" id="">
                                                    <label>CrHrs Limit</label>
                                                    <div class="input-group mb-3">
                                                        <strong>8</strong>
                                                        <input type="hidden" class="form-control " name="chl" id="chl" value="8">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-4" >
                                                <div class="form-group" id="">
                                                    <label>Per CrHr Fee</label>
                                                    <div class="input-group mb-3">
                                                        <input id="pchf" type="text" class="form-control " name="pchf">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-4" >
                                                <div class="form-group" id="">
                                                    <label>Per Course Fee</label>
                                                    <div class="input-group mb-3">
                                                        <input id="pcf" type="text" class="form-control " name="pcf">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-4" >
                                                <div class="form-group" id="">
                                                    <label>Per Course Lab Fee</label>
                                                    <div class="input-group mb-3">
                                                        <input id="pclf" type="text" class="form-control " name="pclf">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6" >
                                        <h3 class="box-title m-t-40">Help?</h3>
                                        <hr>

                                        <div class="row">
                                            <ol>
                                                <li>Students can only register courses from offering belongs to his/her Campus and Program.</li>
                                                <li>Students can register or unregister courses till Reg End Date.</li>
                                                <li>Add & Drop Date must be greater than Reg Start Date and after that student can only drop two courses.</li>
                                                <li>Student can evaluate Teachers and Courses after Evaluation Date.</li>
                                                <li>Teacher can put attendance and exam till Activity End Date.</li>
                                                <li>Student can only registered courses from current program offering but previous offering programs are available for teacher to finalize attendance and exam till activity end date.</li>
                                            </ol>
                                        </div>

                                    </div>
                                </div>

                                <button id="submitBtn" type="submit" class="btn btn-success mr-2">Submit</button>
                            </form>
                            </div>
                        </div>

                    </div>
                </div>

            </div>


        </div>

    </div>


@endsection


@section('script')

    <script>
             let program = document.getElementById('program');
        let dept = document.getElementById('dept');
        let faculty = document.getElementById('faculty');
        let project = document.getElementById('project');
        $("#faculty").on('change', function () {
            var id = this.value;
            var project = $('#project').val();
            var _token = $('meta[name="csrf-token"]').attr('content');

            $.ajax({
                url: "{{ route('offering-courses-dept') }}",
                type: "POST",
                data: {_token:_token,
                    id:id,
                    project:project
                },
                success: function (data) {
                    $("#dept").html(data.departments);
                    $("#program").html(data.programs);
                }
            });
        });


        // $("#dept").on('change', function () {
        //     var id = this.value;
        //     var faculty = $("#faculty").val();
        //     var project = $("#project").val();
        //     var _token = $('meta[name="csrf-token"]').attr('content');

        //     $.ajax({
        //         url: "{{ route('offer-program') }}",
        //         type: "POST",
        //         data: {_token:_token,
        //             id:id,
        //             faculty:faculty,
        //             project:project},
        //         success: function (data) {
        //             $("#program").html(data);
        //         }
        //     });
    //     // });
    //     function getPrg(val) {
    //         let programs;
    //         fetch('{{route('offer-program')}}', {
    //             method: 'post',
    //             body: JSON.stringify({project:Number(project.value), faculty:Number(faculty.value)}),
    //             headers: {
    //                 'Content-Type': 'application/json',
    //                 "X-CSRF-Token": csrfToken
    //             }
    //         })
    //             .then(response => response.json())
    //             .then(data => {
    //             programs = data
    //             program.innerHTML = ''

    //             if(data.length === 0) {
    //                 let option = document.createElement('option');
    //                 option.value = '';
    //                 option.textContent = 'No Record Available';
    //                 program.appendChild(option)
    //             }
    //             }).then(() => {

    //                 let option = document.createElement('option');
    // option.value = '';
    // option.textContent = 'Select Program';
    // program.appendChild(option);
    //             programs.forEach((item) => {

    //                 let option = document.createElement('option');
    //                 option.value = item.program_id;
    //                 option.textContent = item.program_name;
    //                 program.appendChild(option)
    //             })
    //         })
    //             .catch(err => console.error(err));
    //     }

    </script>
@endsection
