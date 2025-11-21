@extends('layout.main')
@section('title','CGPA Limit')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">CGPA Limit</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>

                    <li class="breadcrumb-item active">CGPA Limit</li>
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
{{--                    <h4 class="card-title">Leave Apply Form</h4>--}}
                    <!-- <h6 class="card-subtitle">Use default tab with class <code>customtab</code></h6> -->
                    <p>
                        During student course registration some limits are imposed like the student can not register more credit hours than the limit specified here.
                        Individual student needs special permission to bypass this limit in certain situation, otherwise this limit applied on every one.
                    </p>

                    <div class="row">

                            <form class="form pt-3" method="post" enctype="multipart/form-data" action="{{ route('save-cgpa-limit') }}">
                                @CSRF

                                <div class="col-lg-12">
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="table-responsive">
                                                <table class="table color-table primary-table">
                                                    <thead>
                                                    <tr>
                                                        <th>Project</th>
                                                        <th>Faculty</th>
                                                        <th>CGPA Less Than</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                    @foreach($crl as $row)
                                                    <tr>
                                                        <td>
                                                            <select name="project_id[]" class="form-control custom-select">
                                                                <option value="">Choose Project</option>
                                                                @foreach($project as $pro)
                                                                    <option {{ ($pro->project_id == $row->project_id) ? 'Selected' : '' }} value="{{$pro->project_id}}">{{$pro->project}}</option>
                                                                @endforeach
                                                            </select>
                                                        </td>
                                                        <td>
                                                            <select name="faculty_id[]" class="form-control custom-select">
                                                                <option value="">Choose Faculty</option>
                                                                @foreach($faculty as $fac)
                                                                    <option {{ ($fac->faculty_id == $row->faculty_id) ? 'Selected' : '' }} value="{{$fac->faculty_id}}">{{$fac->faculty}}</option>
                                                                @endforeach
                                                            </select>
                                                        </td>
                                                        <td>
                                                            <input type="text" class="form-control" name="cgpa[]" value="{{$row->cgpa_less_than}}">
                                                        </td>
                                                    </tr>
                                                    @endforeach
                                                    </tbody>
                                                </table>
                                            </div>

                                            <button id="submitBtn" type="submit" class="btn btn-success mr-2">Submit</button>

                                        </div>
                                    </div>
                                </div>


                            </form>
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
