@extends('layout.main')
@section('title','Alumini Profile')

@section('main')
    <?php
    $userinfo = Session::get('userinfo');

    $userid=$userinfo->emp_id;
    $user_name=$userinfo->emp_name;
    $gender = $userinfo->gender;
    //dd($userinfo);

    $age=new DateTime($userinfo->initial_joining_date);
    $now=new DateTime();
    $interval=$now->diff($age);
//dd($interval);

    $sysdate = Carbon\Carbon::now();
    $current_date = $sysdate->format('d/m/Y');
    ?>
    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Alumini Profile</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>

                    <li class="breadcrumb-item active">Alumini Profile</li>
                </ol>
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

            <div class="card">

                <div class="card-body p-b-0">
                    <h4 class="card-title">Alumini Profile</h4>


                    <h6 class="card-title">Basic Information</h6>

                    <form>
                    <div class="tab-content">
                        <div class="tab-pane active" id="home7" role="tabpanel">
                            <div class="p-20">

                                <div class="row">
                                    <img id="pp" src="{{asset('/public/profile_images/avatar.png')}}" width="120" height="120" style="border:1px solid black">
                                </div>
                                    <div class="row">
                                        <div class="col-md-4" >
                                            <div class="form-group" id="">
                                                <label>CMS ID  <span id="content"></span></label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" id="std_id" placeholder="CMS ID" name="std_id" required >
                                                    <div class="input-group-append">
                                                        <button class="btn btn-info" id="searchStd" type="button">Go!</button>
                                                    </div>
                                                    {{--<select class="custom-select select2 form-control" required id="std_id" name="std_id">
                                                        <option value="">--- Choose ---</option>
                                                        @foreach($std_enrollment as $item)
                                                            <option value="{{$item->student_id}}">{{$item->student_name}} - {{$item->student_id}}  ({{$item->reg_no}})</option>
                                                        @endforeach
                                                    </select>--}}
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-4" >
                                            <div class="form-group">
                                                <label class="control-label">Student Name</label>
                                                <input type="text" class="form-control" name="std_name" id="std_name" placeholder="Student Name">
                                            </div>
                                        </div>

                                        <div class="col-md-4" >
                                            <div class="form-group">
                                                <label class="control-label">Father Name</label>
                                                <input type="text" class="form-control" name="std_father_name" id="std_father_name" placeholder="Father Name">
                                            </div>
                                        </div>

                                        <div class="col-md-4" >
                                            <div class="form-group">
                                                <label class="control-label">Class Code</label>
                                                <input type="text" class="form-control" name="std_class_code" id="std_class_code" placeholder="Class Code">
                                            </div>
                                        </div>

                                        <div class="col-md-4" >
                                            <div class="form-group">
                                                <label class="control-label">Gender</label>
                                                <input type="text" class="form-control" name="std_gender" id="std_gender" placeholder="Gender">
                                            </div>
                                        </div>

                                        <div class="col-md-4" >
                                            <div class="form-group">
                                                <label class="control-label">Enrollment#</label>
                                                <input type="text" class="form-control" name="std_enrollment" id="std_enrollment" placeholder="Enrollment#">
                                            </div>
                                        </div>

                                        <div class="col-md-4" >
                                            <div class="form-group">
                                                <label class="control-label">Session</label>
                                                <input type="text" class="form-control" name="std_session" id="std_session" placeholder="Session">
                                            </div>
                                        </div>

                                        <div class="col-md-4" >
                                            <div class="form-group">
                                                <label class="control-label">CNIC#</label>
                                                <input type="text" class="form-control" name="std_cnic" id="std_cnic" placeholder="CNIC">
                                            </div>
                                        </div>

                                        <div class="col-md-4" >
                                            <div class="form-group">
                                                <label class="control-label">Contact No</label>
                                                <input type="tel" class="form-control" name="std_contact_no" id="std_contact_no" placeholder="Contact No">
                                            </div>
                                        </div>

                                        <div class="col-md-12" >
                                            <div class="form-group">
                                                <label class="control-label">Address</label>
                                                <input type="text" class="form-control" name="std_address" id="std_address" placeholder="Address">
                                            </div>
                                        </div>
                                    </div> <!-- Row -->

<section>
    <h6 class="card-title">Academic Details</h6>

    <div class="row">
        <div class="col-md-4" >
            <div class="form-group">
                <label class="control-label">Degree Title</label>
                <input type="text" class="form-control" name="std_degree_title" id="std_degree_title" placeholder="Degree Title">
            </div>
        </div>

        <div class="col-md-4" >
            <div class="form-group">
                <label class="control-label">Status</label>
                <input type="text" class="form-control" name="std_status" id="std_status" placeholder="Status">
            </div>
        </div>

        <div class="col-md-4" >
            <div class="form-group">
                <label class="control-label">Convocation Status</label>
                <input type="text" class="form-control" name="std_recipient" id="std_recipient" placeholder="Convocation Status">
            </div>
        </div>

        <div class="col-md-4" >
            <div class="form-group">
                <label class="control-label">Convocation No</label>
                <input type="text" class="form-control" name="std_convocation_no" id="std_convocation_no" placeholder="Convocation No">
            </div>
        </div>

        <div class="col-md-4" >
            <div class="form-group">
                <label class="control-label">Convocation Year</label>
                <input type="text" class="form-control" name="std_convocation_year" id="std_convocation_year" placeholder="Convocation Year">
            </div>
        </div>

        <div class="col-md-4" >
            <div class="form-group">
                <label class="control-label">Held On</label>
                <input type="text" class="form-control" name="std_held_on" id="std_held_on" placeholder="Held On">
            </div>
        </div>

        <div class="col-md-4" >
            <div class="form-group">
                <label class="control-label">Academic Council No</label>
                <input type="text" class="form-control" name="std_academic_council_no" id="std_academic_council_no" placeholder="Academic Council No">
            </div>
        </div>

        <div class="col-md-4" >
            <div class="form-group">
                <label class="control-label">Approval Date</label>
                <input type="text" class="form-control" name="std_approval_date" id="std_approval_date" placeholder="Approval Date">
            </div>
        </div>

        <div class="col-md-4" >
            <div class="form-group">
                <label class="control-label">Agenda Item#</label>
                <input type="text" class="form-control" name="std_agenda_item" id="std_agenda_item" placeholder="Agenda Item#">
            </div>
        </div>


        <div class="col-md-4" >
            <div class="form-group">
                <label class="control-label">Program Start Date</label>
                <input type="text" class="form-control" name="std_program_start" id="std_program_start" placeholder="Program Start Date">
            </div>
        </div>

        <div class="col-md-4" >
            <div class="form-group">
                <label class="control-label">Program End Date</label>
                <input type="text" class="form-control" name="std_program_end" id="std_program_end" placeholder="Program End Date">
            </div>
        </div>

        <div class="col-md-4" >
            <div class="form-group">
                <label class="control-label">Scroll No</label>
                <input type="text" class="form-control" name="scroll_no" id="scroll_no" placeholder="Scroll No">
            </div>
        </div>

    </div>

    <div class="row">
        {{--<div class="col-md-12" >
            <div class="form-group">
                <label class="control-label">Degree (PDF)</label>
                <span id="degree"></span>
            </div>
        </div>

        <div class="col-md-12" >
            <div class="form-group">
                <label class="control-label">Transcript (PDF)</label>
                <span id="transcript"></span>
            </div>
        </div>--}}
        <div class="col-md-12" >
            <div class="form-group">
                <label class="control-label">Attachment(s)</label>
                <span id="attachment"></span>
            </div>
        </div>
    </div>
</section>


                            </div>
                        </div>

                    </div>
                    </form>
                </div>

            </div>
        </div>

    </div>


@endsection


@section('script')

    <script src="{{ asset('public/assets/node_modules/sweetalert2/dist/sweetalert2.all.min.js') }}"></script>

    <script>

        $("#searchStd").on('click', function () {
        //$("#std_id").on('change', function () {
            var std_id = $("#std_id").val();
            var _token = $('meta[name="csrf-token"]').attr('content');

            if(std_id != ''){

                $.ajax({
                    url: "{{ route('view-std-information-form') }}",
                    type: "POST",
                    data: {_token:_token,
                        std_id:std_id},
                    success: function (data) {

                        $("#attachment").html('');

                        $("#pp").attr("src", data[5]);

                        $("#std_name").val(data[0].student_name);
                        $("#std_father_name").val(data[0].father_name);
                        $("#std_class_code").val(data[0].class_code);
                        $("#std_gender").val(data[0].gender);
                        $("#std_enrollment").val(data[0].reg_no);
                        $("#std_cnic").val(data[0].student_nic);
                        $("#std_contact_no").val(data[0].student_cell_no);
                        $("#std_address").val(data[0].current_address);
                        $("#std_status").val(data[0].status);
                        $("#scroll_no").val(data[0].scroll_no);


                        if(data[0].con_attend != null){
                            var conStatus = data[0].con_attend;
                            var cStatus = '';
                            if(conStatus == 'YES'){
                                cStatus = 'Recipients';
                            } else if (conStatus == 'NO'){
                                cStatus = 'Absentia';
                            }

                            $("#std_recipient").val(cStatus);
                        } else {
                            $("#std_recipient").val('');
                        }

                        if(data[0].convocation_id != null){
                            $("#std_convocation_no").val(data[0].convocation_id);
                        } else {
                            $("#std_convocation_no").val('');
                        }

                        if(data[1] != null){
                            $("#std_convocation_year").val(data[1].convocation_year);
                        } else {
                            $("#std_convocation_year").val('');
                        }


                        if(data[4].degree_title != null){
                            $("#std_degree_title").val(data[4].degree_title);
                        } else {
                            $("#std_degree_title").val('');
                        }

                        if(data[4].academic_council_no != null){
                            $("#std_academic_council_no").val(data[4].academic_council_no);
                        } else {
                            $("#std_academic_council_no").val('');
                        }

                        if(data[4].approval_date != null){
                            $("#std_approval_date").val(data[4].approval_date);
                        } else {
                            $("#std_approval_date").val('');
                        }

                        if(data[4].agenda_item_no != null){
                            $("#std_agenda_item").val(data[4].agenda_item_no);
                        } else {
                            $("#std_agenda_item").val('');
                        }




                        if(data[4].program_start != null){
                            $("#std_program_start").val(data[4].program_start);
                        } else {
                            $("#std_program_start").val('');
                        }


                        if(data[4].program_end != null){
                            $("#std_program_end").val(data[4].program_end);
                        } else {
                            $("#std_program_end").val('');
                        }

                        //if(data[3][0].attachment != null){
                            $("#attachment").html(data[3]);
                       // }

                        //$("#std_held_on").val();

                    }
                });
            } else {
                //Auto Close Timer Alert
                Swal.fire({
                    title: "Please insert Student CMS ID",
                    text: "I will close in 2 seconds.",
                    timer: 2000,
                    showConfirmButton: false
                });

            }

        });
    </script>
@endsection
