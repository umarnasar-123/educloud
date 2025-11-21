@extends('layout.main')
@section('title','HR Employee Hierarchy Form')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">HR Employee Hierarchy Form</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>

                    <li class="breadcrumb-item active">HR Employee Hierarchy</li>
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
                        <form method="post" action="{{ route('hr-emp-hierarchy-create') }}">
                            @CSRF
                        <div class="row">
                            <div class="col-sm-4 nopadding">
                                <div class="form-group">
                                    <select class="select2 custom-select form-control required" id="emp_name" name="hierarchy[1][emp_id]">
                                        <option value="">--- Choose Employee Name ---</option>
                                        @foreach( $all_emp_data as $emp )
                                            <option value="{{$emp->emp_id}}">{{$emp->emp_name}} - {{$emp->emp_id}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-4 nopadding">
                                <div class="form-group">
                                    <select class="select2 custom-select form-control required" id="" name="hierarchy[1][level_id]">
                                        <option value="">--- Choose Report To ---</option>
                                        @foreach( $all_emp_data as $emp )
                                            <option value="{{$emp->emp_id}}">{{$emp->emp_name}} - {{$emp->emp_id}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-4 nopadding">
                                <div class="form-group">
                                    <div class="input-group">
                                        <input type="text" class="form-control required" value="1" name="hierarchy[1][level_no]" readonly>
                                        {{--<select class="select2 custom-select form-control required" id="" name="hierarchy[1][level_no]">
                                            <option value="">--- Choose Hierarchy Level ---</option>
                                            <option value="1">1</option>
                                        </select>--}}
                                        <div class="input-group-append">
                                            <button class="btn btn-success" type="button" onclick="education_fields();"><i class="fa fa-plus"></i></button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>

                            <div id="education_fields"></div>
                            <button id="submitBtn" type="submit" class="btn btn-success mr-2">Submit</button>
                        </form>
                    </div>
                </div>






            {{--<div class="card">

                <div class="card-body p-b-0">
                    <h4 class="card-title">HR Employee Hierarchy Form</h4>
                    <div class="tab-content">
                        <div class="tab-pane active" id="home7" role="tabpanel">
                            <div class="p-20">

                                <form method="post" action="{{ route('hr-emp-hierarchy-create') }}">
                                    @CSRF
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="wfirstName2"> Employee Name : </label>
                                                <select class="select2 custom-select form-control required" id="dept" name="emp_id">
                                                    <option value="">--- Choose ---</option>
                                                    @foreach( $all_emp_data as $emp )
                                                        <option value="{{$emp->emp_id}}">{{$emp->emp_name}} - {{$emp->emp_id}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="wfirstName2"> Report To :</label>
                                                <select class="select2 custom-select form-control required" id="" name="level_id">
                                                    <option value="">--- Choose ---</option>
                                                    @foreach( $all_emp_data as $emp )
                                                        <option value="{{$emp->emp_id}}">{{$emp->emp_name}} - {{$emp->emp_id}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="wfirstName2"> Hierarchy Level : </label>
                                                <select class="select2 custom-select form-control required" id="" name="level_no">
                                                    <option value="">--- Choose ---</option>
                                                    <option value="1">1</option>
                                                    <option value="2">2</option>
                                                    <option value="3">3</option>
                                                    <option value="4">4</option>
                                                    <option value="5">5</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>


                                    <button id="submitBtn" type="submit" class="btn btn-success mr-2">Submit</button>
                                    <button type="submit" class="btn btn-dark">Cancel</button>
                                </form>
                            </div>
                        </div>

                    </div>
                </div>

            </div>--}}
        </div>

    </div>


@endsection


@section('script')


    <script>
        var row = 1;

        function education_fields() {

            row++;

            var divtest = document.createElement("div");
            divtest.setAttribute("class", "form-group removeclass" + row);
            var rdiv = 'removeclass' + row;
            var _token = $('meta[name="csrf-token"]').attr('content');
            var empName = $('#emp_name').val();
            //divtest.innerHTML = '<div class="row"><div class="col-sm-3 nopadding"><div class="form-group"> <input type="text" class="form-control" id="Schoolname" name="Schoolname[]" value="" placeholder="School name"></div></div><div class="col-sm-3 nopadding"><div class="form-group"> <input type="text" class="form-control" id="Major" name="Major[]" value="" placeholder="Major"></div></div><div class="col-sm-3 nopadding"><div class="form-group"> <input type="text" class="form-control" id="Degree" name="Degree[]" value="" placeholder="Degree"></div></div><div class="col-sm-3 nopadding"><div class="form-group"><div class="input-group"> <select class="form-control" id="educationDate" name="educationDate[]"><option value="">Date</option><option value="2015">2015</option><option value="2016">2016</option><option value="2017">2017</option><option value="2018">2018</option> </select><div class="input-group-append"> <button class="btn btn-danger" type="button" onclick="remove_education_fields(' + room + ');"> <i class="fa fa-minus"></i> </button></div></div></div></div><div class="clear"></div></row>';

            //Ajax Request
            $.ajax({
                url: "{{ route('add-emp-hierarchy-row') }}",
                type: "POST",
                data: {_token:_token,
                    row:row,
                    empName:empName},
                success: function (data) {
                    $("#education_fields").append(data);
                    $(".select2").select2();

                }
            });
            //Ajax Request

        }

        function remove_education_fields(rid) {
            $('.removeclass' + rid).remove();
        }
    </script>

@endsection
