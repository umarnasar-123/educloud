@extends('layout.main')
@section('title','Apply for Leave')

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
            <h4 class="text-themecolor">Apply Leaves</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>

                    <li class="breadcrumb-item"><a href="{{route('leave-listing')}}">Leaves Listing</a></li>

                    <li class="breadcrumb-item active">Leave Form</li>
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
            <div class="card-body">
                <h4 class="card-title">Leaves</h4>
                <h6 class="card-subtitle">Available Leaves</h6>
                <div class="table-responsive">
                    <table class="table color-bordered-table success-bordered-table">
                        <thead>
                            <tr>
                                <th>Type</th>
                                <th>Total</th>
                                <th>Avail</th>
                                <th>Balance</th>
                                <th style="background: #ff0033">Pending Balance</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Casual</td>
                                <td>{{ $total_casual_leaves }}</td>
                                <td>{{ $emp_casual_leaves }}</td>
                                <td>{{ $total_casual_leaves - $emp_casual_leaves }}</td>
                                <td>{{ $emp_pending_casual_leaves }}</td>
                            </tr>
                            <tr>
                                <td>Earned</td>
                                <td>{{ $total_earned_leaves }}</td>
                                <td>{{ $emp_earned_leaves }}</td>
                                <td>{{ $total_earned_leaves - $emp_earned_leaves }}</td>
                                <td>{{ $emp_pending_earned_leaves }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>



            <div class="card">

                <div class="card-body p-b-0">
                    <h4 class="card-title">Leave Apply Form</h4>
                    <!-- <h6 class="card-subtitle">Use default tab with class <code>customtab</code></h6> -->
                    <!-- Nav tabs -->
                    <!-- <ul class="nav nav-tabs customtab2" role="tablist">
                        <li class="nav-item"> <a class="nav-link active" data-toggle="tab" href="#home7" role="tab" aria-selected="true"><span class="hidden-sm-up"><i class="ti-home"></i></span> <span class="hidden-xs-down">Single Leave Date</span></a> </li>
                        <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#profile7" role="tab" aria-selected="false"><span class="hidden-sm-up"><i class="ti-user"></i></span> <span class="hidden-xs-down">Multiple Leave Dates</span></a> </li>
                    </ul> -->
                    <!-- Tab panes -->
                    <div class="tab-content">
                        <div class="tab-pane active" id="home7" role="tabpanel">
                            <div class="p-20">

                            <form class="form pt-3" method="post" enctype="multipart/form-data" action="{{ route('save-leave') }}">
                                @CSRF
                                <div class="row">

                                    <?php
                                    $casual_leaveB = $total_casual_leaves - $emp_casual_leaves;
                                    $earned_leaveB = $total_earned_leaves - $emp_earned_leaves;

                                    $emp_leaves = DB::table('employee_leaves_entitled')
                                        ->select('*')
                                        ->where('emp_id',$userid)
                                        ->first();
                                    ?>

                                <div class="col-md-4" >
                                    <div class="form-group">
                                        <!-- <label>Leave Type</label> -->
                                        <div class="input-group mb-3">

                                            <div class="btn-group mt-3" data-toggle="buttons" role="group">
                                                <label class="btn btn-outline btn-info btn-dark">
                                                    <div class="custom-control custom-radio">
                                                        <input type="radio" id="customRadio1" name="leave_type" value="Normal" class="custom-control-input" checked>
                                                        <label class="custom-control-label" for="customRadio1"> <i class="ti-check text-active" aria-hidden="true"></i> Normal Leave</label>
                                                    </div>
                                                </label>
                                                @if($casual_leaveB != 0)
                                                <label class="btn btn-outline btn-info btn-dark">
                                                    <div class="custom-control custom-radio">
                                                        <input type="radio" id="customRadio2" name="leave_type" value="Short" class="custom-control-input">
                                                        <label class="custom-control-label" for="customRadio2"> <i class="ti-check text-active" aria-hidden="true"></i> Short Leave</label>
                                                    </div>
                                                </label>
                                                @endif
                                            </div>

                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4" >
                                    <div class="form-group">
                                        <label class="control-label">Leave Category</label>
                                        <select id="leave_category" name="leave_category" class="form-control custom-select" required>
                                        <option value="">Choose a Category</option>
                                            {{--@foreach ( $leave_category as $cat )
                                            <option value="{{ $cat->leave_id }}">{{ $cat->leave_name }}</option>
                                            @endforeach--}}

                                            @if($earned_leaveB == 0)
                                                <option value="6" disabled>Earned Leave</option>
                                            @else
                                                <option value="6">Earned Leave</option>
                                            @endif

                                            @if($casual_leaveB == 0)
                                                <option value="8" disabled>Casual Leave</option>
                                            @else
                                                <option value="8">Casual Leave</option>
                                            @endif

                                            <option value="10">Without Pay</option>

                                            <option value="14">Official Duty</option>

                                            <?php
                                            if($userinfo->gender=='Female' && $interval->y>=3 ){
                                            ?>
                                            <option value="2">Maternity Leave</option>
                                            <?php
                                            }
                                            ?>

                                            <?php
                                            if($alreadyapp_hajj == 0){
                                            if($interval->y>=10 ){
                                            ?>
                                            <option value="3">Hajj Leave(With Pay)</option>
                                            <?php
                                            }
                                            }
                                            ?>

                                            <?php
                                            if($alreadyapp_phd == 0){
                                            if( $userinfo->category=="Teaching" && $userinfo->appointment_nature=="Confirm" && $interval->y>=3 ){
                                            ?>
                                            <option value="12">Study Leave PHD (With Pay)</option>
                                            <?php
                                            }
                                            }
                                            ?>

                                            <?php
                                            if($alreadyapp_master == 0){
                                            if( $userinfo->category=="Teaching" && $userinfo->appointment_nature=="Confirm" && $interval->y>=3 ){
                                            ?>
                                            <option value="11">Study Leave Master's (With Pay)</option>
                                            <?php
                                            }
                                            }
                                            ?>

                                            <?php
                                            if( $userinfo->category=="Non Teaching" && $userinfo->appointment_nature=="Contract" || $userinfo->appointment_nature=="Probation" && $interval->y>=3 ){
                                            ?>
                                            <option value="1">Study Leave (Without Pay)</option>
                                            <?php
                                            }
                                            ?>

                                            <?php
                                            if($emp_leaves->vacation == "Yes"){
                                            ?>
                                            <option value="16">Vacation</option>
                                            <?php
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-4" >
                                    <div class="form-group" id="">
                                        <label>Reason</label>
                                        <div class="input-group mb-3">

                                            <input type="text" class="form-control" name="reason" placeholder="Reason" aria-label="Reason" aria-describedby="basic-addon11" required maxlength="100">
                                        </div>
                                    </div>
                                </div>


                                <div class="col-md-4" >
                                <div class="form-group">
                                    <label>Username</label>
                                    <div class="input-group mb-3">
                                        <input type="text" class="form-control" name="username" placeholder="Username" aria-label="Username" value="{{ $user_profile->emp_name }}" aria-describedby="basic-addon11" readonly>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label>User ID</label>
                                    <div class="input-group mb-3">

                                        <input type="text" class="form-control" name="user_id" placeholder="User ID" aria-label="User ID" value="{{ $user_profile->emp_id }}" aria-describedby="basic-addon33" readonly>
                                    </div>
                                </div>
                                <div class="form-group d-none" id="journalnameinput">
                                        <label id="journalname">Official Duty Document</label>
                                        <input type="file"  class="form-control" required name="official_doc" data-max-file-size="2M" accept="image/apng, image/jpeg" >

                                    </div>
                                {{--<div class="form-group">
                                    <label>Time IN</label>
                                    <div class="input-group mb-3">
                                        <input type="time" class="form-control" name="time_in" placeholder="Time IN" aria-label="Time IN" value="" aria-describedby="basic-addon33" readonly>
                                    </div>
                                </div>--}}

                                </div>
                                <div class="col-md-4" >
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">Department</label>
                                        <div class="input-group mb-3">

                                            <input type="text" class="form-control" name="department" placeholder="Department" aria-label="Department" value="{{ $department->department_name }}" aria-describedby="basic-addon22" readonly>
                                        </div>
                                    </div>

                                    <div class="form-group" id="">
                                        <label>Days</label>
                                        <div class="input-group mb-3">

                                            <input type="text" id="days" class="form-control" name="days" placeholder="Days" aria-label="Days" aria-describedby="basic-addon11" readonly>
                                        </div>
                                    </div>

                                    {{--<div class="form-group">
                                        <label>Time OUT</label>
                                        <div class="input-group mb-3">
                                            <input type="time" class="form-control" name="time_out" placeholder="Time OUT" aria-label="Time OUT" aria-describedby="basic-addon33" readonly>
                                        </div>
                                    </div>--}}
                                </div>

                                <div class="col-md-4" >
                                    {{--<div class="form-group" id="">
                                        <label>Reason</label>
                                        <div class="input-group mb-3">

                                            <input type="text" class="form-control" name="reason" placeholder="Reason" aria-label="Reason" aria-describedby="basic-addon11" required>
                                        </div>
                                    </div>--}}

                                    <div class="form-group">
                                        <label for="exampleInputEmail1">Start Date</label>
                                        <div class="input-group mb-3">

                                            <input type="date" id="startDate" class="form-control" name="start_date" placeholder="Start Date" aria-label="Start Date" aria-describedby="basic-addon22" required>
                                        </div>
                                    </div>

                                    <div class="form-group" id="eDate">
                                        <label for="exampleInputEmail1">End Date</label>
                                        <div class="input-group mb-3">

                                            <input type="date" id="endDate" class="form-control" name="end_date" placeholder="End Date" aria-label="End Date" aria-describedby="basic-addon22">
                                        </div>
                                    </div>


                                </div>

                                </div> <!-- Row -->
                                <!-- <textarea id="mymce" name="area"></textarea> -->

                                <button id="submitBtn" type="submit" class="btn btn-success mr-2">Submit</button>
                                <button type="submit" class="btn btn-dark">Cancel</button>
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
        $(document).ready(function() {

            //Disable previous days
            var dtToday = new Date();

            var month = dtToday.getMonth() + 1;
            var day = dtToday.getDate()-3;
            var year = dtToday.getFullYear();
            if(month < 10)
                month = '0' + month.toString();
            if(day < 10)
                day = '0' + day.toString();

            var maxDate = year + '-' + month + '-' + day;

            //alert(maxDate);
            $('#startDate').attr('min', maxDate);
            $('#endDate').attr('min', maxDate);


            $("#leave_category").on('change',function() {

if(this.value == "14"){
    $('#journalnameinput').removeClass('d-none');
    $("[name='official_doc']").attr('required',true);


    $('input[name=official_doc]').val('');
    $('input[name=start_date]').val('');
}
else {
    $('#journalnameinput').addClass('d-none');
    $("[name='official_doc']").removeAttr('required');

    $('#start_date').removeClass('d-none');
    $("[name='start_date']").attr('required',true);

}


})

        });

        $("#endDate").on('change', function () {

            var fromdate = $("#startDate").val();
            var todate = $("#endDate").val();

             if ((fromdate == "")) {
                 alert("Please enter start date");
                 $('#endDate').val('');
                 return false
             }

            var dt1 = new Date(fromdate);
            var dt2 = new Date(todate);

            var time_difference = dt2.getTime() - dt1.getTime();
            var result = time_difference / (1000 * 60 * 60 * 24) + 1;

            if( result <= 0 ) {
                alert('Please select proper dates.');
                $("#startDate").val('');
                $("#endDate").val('');
                $("#days").val('');

                return false;
            }

            $("#days").val(result);
        });


        $("#startDate").on('change', function () {

            var fromdate = $("#startDate").val();
            var todate = $("#endDate").val();

            if( todate != "" ){
                if ((fromdate == "")) {
                    alert("Please enter start date");
                    $('#endDate').val('');
                    return false
                }

                var dt1 = new Date(fromdate);
                var dt2 = new Date(todate);

                var time_difference = dt2.getTime() - dt1.getTime();
                var result = time_difference / (1000 * 60 * 60 * 24) + 1;

                if( result <= 0 ) {
                    alert('Please select proper dates.');
                    $("#startDate").val('');
                    $("#endDate").val('');
                    $("#days").val('');

                    return false;
                }

                $("#days").val(result);
                }

        });

        $('input:radio[name="leave_type"]').on('change', function(){
            if ($(this).is(':checked') && $(this).val() == 'Normal') {
                $("#eDate").show();
                $('#leave_category').prop('selectedIndex',0);
            } else {
                $("#eDate").hide();
                $('#leave_category' + ' option[value="8"]').prop('selected', true);
            }

        });
    </script>
@endsection
