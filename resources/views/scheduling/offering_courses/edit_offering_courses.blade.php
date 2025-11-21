@extends('layout.main')
@section('title','Course Offering')

@section('main')
    <div class="container-fluid" style="background: white;margin-top: -10px;">
        <div class="row page-titles">
            <div class="col-md-5 align-self-center">
                <h4 class="text-themecolor" style="color: darkgreen;" ><b>Course Offering</b></h4>
            </div>
            <div class="col-md-7 align-self-center text-right">
                <div class="d-flex justify-content-end align-items-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ url('offering/courses') }}">Offering Courses</a></li>
                        <li class="breadcrumb-item active">Course Offering</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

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
    </div>
<br>
            <div class="card">

                <div class="card-body p-b-0">
{{--                    <h4 class="card-title">Leave Apply Form</h4>--}}
<div class="col-md-2 offset-10 text-right">
    <a href="{{ url('/get/offered/courses?offer_type='.$offer_typee.'&project='.$project_id.'&faculty='.$faculty_id.'&dept=') }}" class="btn btn-secondary">Exit</a>
    @php
    $recordExists = DB::table('course_offering_detail')->where('offer_id', $offer_id)->exists();
@endphp
@if (!$recordExists)
<a href="{{ url('/delete/offered/courses/offerid') }}/{{$offer_id}}" 
   class="btn btn-danger" 
   onclick="return confirm('Are you sure you want to delete?');">
   Delete
</a>


@endif
<button id="submitBtn_2212" class="btn btn-success">Apply Changes</button>
</div>
                    <div class="tab-content">
                        <div class="tab-pane active" id="home7" role="tabpanel">
                            <div class="p-20">

                            <form id="updateOfferForm" class="form pt-3" method="post" enctype="multipart/form-data" action="{{route('update-offer-program')}}">
                                @CSRF
                                <input type="hidden" name="offer_typee" value="{{$offer_typee}}">
                                <input type="hidden" name="project_id" value="{{$project_id}}">
                                <input type="hidden" name="faculty_id" value="{{$faculty_id}}">
                                <div class="row">
                                    <input type="hidden" name="offer_id" id="offer_id" value="{{request('id')}}">
                                    <div class="col-md-3" >
                                        <div class="form-group" id="">
                                            <label>Offer ID</label>
                                            <div class="input-group mb-3">
                                                <span style="font-weight: 700">{{$offer_id}}</span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-3" >
                                        <div class="form-group" id="">
                                            <label>Offer Type</label>
                                            <div class="input-group mb-3">
                                                <span style="font-weight: 700">{{ $offer_typee }}</span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-3" >
                                        <div class="form-group">
                                            <label>Project</label>
                                            <div class="input-group mb-3">
                                                <span style="font-weight: 700">{{$getCourse->project}}</span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-3" >
                                        <div class="form-group" id="">
                                            <label>Faculty</label>
                                            <div class="input-group mb-3">
                                                <span style="font-weight: 700">{{$getCourse->faculty}}</span>
                                            </div>
                                        </div>
                                    </div>

                                </div>

                                <div class="row">
                                    <div class="col-md-3" >
                                        <div class="form-group" id="">
                                            <label>Dept</label>
                                            @if($dep_id != null)
                                            <div class="input-group mb-3">
                                                <span style="font-weight: 700">{{$getCourse->department_name}}</span>
                                            </div>
                                            @else
                                                <div class="input-group mb-3">
                                                    <span style="font-weight: 700">-</span>
                                                </div>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="col-md-3" >
                                        <div class="form-group" id="">
                                            <label>Program</label>
                                            <div class="input-group mb-3">
                                                <span style="font-weight: 700">{{$getCourse->program_short_name}}</span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-3" >
                                        <div class="form-group" id="">
                                            <label>Reg Start Date</label>
                                            <div class="input-group mb-3">
                                                <input id="rsd" type="date" class="form-control " name="rsd" value="{{date('Y-m-d',strtotime($getCourse->reg_start_date))}}">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-3" >
                                        <div class="form-group" id="">
                                            <label>Reg End Date</label>
                                            <div class="input-group mb-3">
                                                <input id="red" type="date" class="form-control " name="red" value="{{date('Y-m-d',strtotime($getCourse->reg_end_date))}}">
                                            </div>
                                        </div>
                                    </div>

                                </div>

                                <div class="row">
                                    <div class="col-md-3" >
                                        <div class="form-group" id="">
                                            <label>Add & Drop Date</label>
                                            <div class="input-group mb-3">
                                                <input id="addate" type="date" class="form-control "  name="addate" value="{{date('Y-m-d',strtotime($getCourse->add_and_drop_date))}}">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-3" >
                                        <div class="form-group" id="">
                                            <label>Evaluation Date</label>
                                            <div class="input-group mb-3">
                                                <input id="ed" type="date" class="form-control " name="ed" value="{{date('Y-m-d',strtotime($getCourse->evaluation_date))}}">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-3" >
                                        <div class="form-group" id="">
                                            <label>Activity End Date</label>
                                            <div class="input-group mb-3">
                                                <input id="aed" type="date" class="form-control " name="aed" value="{{date('Y-m-d',strtotime($getCourse->activity_end_date))}}">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3" >
                                        <div class="form-group" id="">
                                            <label>Entry By </label>
                                            <div class="input-group mb-3">
                                                <span style="font-weight: 700">{{$getCourse->emp_name}}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6" >
                                        <div style="background-color:#81BB5F;height: 46px;padding-left: 7.5rem;" >
                                            <h3  class="box-title m-t-40">Applicable for Summer Semester Only</h3>
                                        </div>
                                        <hr>
                                        <div class="row">
                                            <div class="col-md-6" >
                                                <div class="form-group" id="">
                                                    <label>Reg Restriction</label>
                                                    <div class="input-group mb-3">
                                                        <span style="font-weight: 700">Student can not Register Fresh Course</span>
                                                        <input type="hidden" class="form-control " name="srr" id="srr" value="2">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6" >
                                                <div class="form-group" id="">
                                                    <label>CrHrs Limit</label>
                                                    <div class="input-group mb-3">
                                                        <span style="font-weight: 700">8</span>
                                                        <input type="hidden" class="form-control " name="chl" id="chl" value="{{$getCourse->summer_crhr_limit}}">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-4" >
                                                <div class="form-group" id="">
                                                    <label>Per CrHr Fee</label>
                                                    <div class="input-group mb-3">
                                                        <input id="pchf" type="text" class="form-control " name="pchf" value="{{$getCourse->summer_per_crhr_fee}}">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-4" >
                                                <div class="form-group" id="">
                                                    <label>Per Course Fee</label>
                                                    <div class="input-group mb-3">
                                                        <input id="pcf" type="text" class="form-control " name="pcf" value="{{$getCourse->summer_per_paper_fee}}">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-4" >
                                                <div class="form-group" id="">
                                                    <label>Per Course Lab Fee</label>
                                                    <div class="input-group mb-3">
                                                        <input id="pclf" type="text" class="form-control " name="pclf" value="{{$getCourse->summer_per_paper_lab}}">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6" >
                                        <h3 style="background-color:#81BB5F;height: 46px;padding-left: 0.5rem;padding-top: 0.5rem;" class="box-title m-t-40">Help?</h3>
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

                                {{-- <button id="submitBtn" type="submit" class="btn btn-success mr-2">Update</button> --}}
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
        $("#faculty").on('change', function () {
            var id = this.value;
            var _token = $('meta[name="csrf-token"]').attr('content');

            $.ajax({
                url: "{{ route('offering-courses-dept') }}",
                type: "POST",
                data: {_token:_token,
                    id:id},
                success: function (data) {
                    $("#dept").html(data);
                }
            });
        });


        $("#dept").on('change', function () {
            var id = this.value;
            var faculty = $("#faculty").val();
            var project = $("#project").val();
            var _token = $('meta[name="csrf-token"]').attr('content');

            $.ajax({
                url: "{{ route('offer-program') }}",
                type: "POST",
                data: {_token:_token,
                    id:id,
                    faculty:faculty,
                    project:project},
                success: function (data) {
                    $("#program").html(data);
                }
            });
        });


    document.getElementById('submitBtn_2212').addEventListener('click', function () {
        document.getElementById('updateOfferForm').submit();
    });

    </script>
@endsection
