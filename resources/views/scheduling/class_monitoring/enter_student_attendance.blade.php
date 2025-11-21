@extends('layout.main')
@section('title','Enter Student Attendance')

@section('main')
<style>
    td {
    font-size: 20px;
    font-weight: 600;
}
</style>
    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Enter Student Attendance</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                    <li class="breadcrumb-item active">Enter Student Attendance</li>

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
                    <div class="tab-content">
                        <div class="tab-pane active" id="home7" role="tabpanel">
                            <div class="p-20">

                            <form class="form pt-3" method="post" enctype="multipart/form-data" action="">
                                @CSRF
                                <div class="row">

                                <div class="col-md-3" >
                                    <div class="form-group" id="">
                                        <label>Attendance Date</label>
                                        <div class="input-group mb-3">
                                            <input class="form-control" type="date" name="att_date" id="att_date">
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-3" >
                                    <div class="form-group" id="">
                                        <label>Offer No</label>
                                        <div class="input-group mb-3">
                                            <input class="form-control" type="text" name="offer_no" id="offer_no">
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-3" >
                                    <div class="form-group">
                                        <label class="control-label">Occurrence</label>
                                        <input class="form-control" type="text" name="occurrence" id="occurrence">
                                    </div>
                                </div>

                                <div class="col-md-3" >
                                    <div class="form-group" id="">
                                        <label>Sessions / Hrs</label>
                                        <div class="input-group mb-3">
                                            <input class="form-control" type="text" name="sessions" id="sessions">
                                        </div>
                                    </div>
                                </div>

                                </div>

                                <button id="submitBtn" type="button" class="btn btn-success mr-2">Submit</button>
                            </form>
                            </div>
                        </div>

                    </div>
                </div>

            </div>


            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Student Attendance Entry</h4>
                    <div class="table-responsive">
                        <div class="row" id="attend_status_btn_bdy">
                            
                        </div>
                        <form class="form pt-3" method="post" enctype="multipart/form-data" action="{{route('update-enter-student-attendance')}}">
                            @CSRF
                        <table id="content" class="table color-table primary-table">

                        </table>

                        <button type="submit" class="btn btn-clr frmsubmitbtnshow" style="
                        font-size: 22px;
                        margin-bottom: 27px;
                    ">Submit</button>
                        </form>
                    </div>
                </div>
            </div>





        </div>

    </div>


@endsection


@section('script')
    <script>
           $(".frmsubmitbtnshow").hide();
        $("#submitBtn").on('click', function () {
            var att_date = $("#att_date").val();
            var offer_no = $("#offer_no").val();
            var occurrence = $("#occurrence").val();
            var sessions = $("#sessions").val();
            var _token = $('meta[name="csrf-token"]').attr('content');

            $.ajax({
                url: "{{ route('show-enter-student-attendance') }}",
                type: "POST",
                data: {_token:_token,
                    att_date:att_date,
                    offer_no:offer_no,
                    occurrence:occurrence,
                    sessions:sessions},
                    success: function (response) {
    $(".frmsubmitbtnshow").hide(); // Initially hide submit button

    if (response.success) { 
        $("#content").html(response.data); // Populate content

        if (response.attend_status_btn === true) {
            let buttons = `
                <div class="col-md-2">
                    <button id="markPresent" class="col-md-8 btn btn-outline-success">Mark All Present</button>
                </div>
                <div class="col-md-2">
                    <button id="markAbsent" class="col-md-8 btn btn-outline-danger">Mark All Absent</button>
                </div>
            `;
            $("#attend_status_btn_bdy").html(buttons); // Use .html() instead of .append() to prevent duplicate buttons
            $(".frmsubmitbtnshow").show(); // Show submit button
        } else {
            $("#attend_status_btn_bdy").empty(); // Clear buttons if condition fails
        }
    } else {
        $("#content").empty(); // Clear content if response is false
        $("#attend_status_btn_bdy").empty(); // Also clear buttons
    }
}

            });
        });

      


        $(document).on("click", "#markPresent", function () {
            $('select').val('P').change();
});

$(document).on("click", "#markAbsent", function () {
    $('select').val('A').change();
});


    </script>
@endsection
