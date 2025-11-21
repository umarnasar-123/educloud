@extends('layout.finance_main')
@section('title','Add Organization')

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
            <h4 class="text-themecolor">Add Organization</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>

                    <li class="breadcrumb-item active">Add Organization</li>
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
                    <h4 class="card-title">Organization Form</h4>

                    <div class="tab-content">
                        <div class="tab-pane active" id="home7" role="tabpanel">
                            <div class="p-20">

                            <form class="form pt-3" method="post" enctype="multipart/form-data" action="{{ route('save-organization') }}">
                                @CSRF
                                <div class="row">

                                <div class="col-md-3" >
                                    <div class="form-group" id="">
                                        <label>Organization Name</label>
                                        <div class="input-group mb-3">

                                            <input type="text" class="form-control" name="oName" placeholder="Organization Name" aria-label="" aria-describedby="basic-addon11" required maxlength="100">
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-3" >
                                    <div class="form-group" id="">
                                        <label>Organization Title</label>
                                        <div class="input-group mb-3">

                                            <input type="text" class="form-control" name="oTitle" placeholder="Organization Title" aria-label="" aria-describedby="basic-addon11" required maxlength="10">
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-3" >
                                    <div class="form-group" id="">
                                        <label>Codes</label>
                                        <div class="input-group mb-3">
                                            <input type="text" class="form-control" name="codes" placeholder="Codes" aria-label="Codes" aria-describedby="basic-addon11" required maxlength="10">
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-3" >
                                    <div class="form-group" id="">
                                        <label>Account Status</label>
                                        <div class="input-group mb-3">
                                            <select id="status" name="status" class="form-control custom-select">
                                                <option value="Y">Y</option>
                                                <option value="N">N</option>
                                            </select>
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
