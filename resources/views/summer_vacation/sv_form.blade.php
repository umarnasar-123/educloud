@extends('layout.main')
@section('title','Vacation Form')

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
            <h4 class="text-themecolor">Add Vacation</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>

                    <li class="breadcrumb-item"><a href="{{route('hr-sv-list')}}">Vacation Listing</a></li>

                    <li class="breadcrumb-item active">Vacation Form</li>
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
                    <h4 class="card-title">Vacation Form</h4>

                    <!-- Tab panes -->
                    <div class="tab-content">
                        <div class="tab-pane active" id="home7" role="tabpanel">
                            <div class="p-20">

                            <form class="form pt-3" method="post" enctype="multipart/form-data" action="{{ route('hr-sv-save') }}">
                                @CSRF
                                <div class="row">

                                    <div class="col-md-3" >
                                        <div class="form-group">
                                            <label class="control-label">Faculty</label>
                                            <select id="sv_faculty" name="sv_faculty" class="form-control custom-select" required>
                                                <option value="">Choose a Faculty</option>
                                                @foreach($faculties as $row)
                                                    <option value="{{$row->faculty_id}}">{{$row->faculty}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>


                                    <div class="col-md-3" >
                                        <div class="form-group">
                                            <label class="control-label">Vacation Type</label>
                                            <select id="sv_type" name="sv_type" class="form-control custom-select" required>
                                                <option value="">Choose a Type</option>
                                                <option value="Summer Vacation">Summer Vacation</option>
                                                <option value="Winter Vacation">Winter Vacation</option>
                                            </select>
                                        </div>
                                    </div>


                                    <div class="col-md-2" >
                                        <div class="form-group">
                                            <label for="exampleInputEmail1">Start Date</label>
                                            <div class="input-group mb-3">

                                                <input type="date" id="startDate" class="form-control" name="start_date" placeholder="Start Date" aria-label="Start Date" aria-describedby="basic-addon22" required>
                                            </div>
                                        </div>
                                    </div>


                                    <div class="col-md-2" >
                                        <div class="form-group" id="eDate">
                                            <label for="exampleInputEmail1">End Date</label>
                                            <div class="input-group mb-3">

                                                <input type="date" id="endDate" class="form-control" name="end_date" placeholder="End Date" aria-label="End Date" aria-describedby="basic-addon22">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-2" >
                                        <div class="form-group" id="">
                                            <label for="exampleInputEmail1">Total Number of Days</label>
                                            <div class="input-group mb-3">

                                                <input type="text" id="noOfDays" class="form-control" name="noOfDays" placeholder="Total Number of Days" aria-describedby="basic-addon22">
                                            </div>
                                        </div>
                                    </div>



                                </div> <!-- Row -->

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
                $("#noOfDays").val('');

                return false;
            }

            $("#noOfDays").val(result);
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
                    $("#noOfDays").val('');

                    return false;
                }

                $("#noOfDays").val(result);
                }

        });

    </script>
@endsection
