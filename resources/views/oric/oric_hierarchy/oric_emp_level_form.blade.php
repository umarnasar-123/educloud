@extends('layout.main')
@section('title','ORIC Employee Hierarchy Form')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">ORIC Employee Level Form</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>

                    <li class="breadcrumb-item active">ORIC Employee Level</li>
                </ol>
            </div>
        </div>
    </div>

    <form method="post" action="{{ route('hr-emp-level-update') }}">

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

                        @CSRF
                        <div class="row">
                            <div class="col-sm-4 nopadding">
                                <div class="form-group">
                                    <select class="select2 custom-select form-control required" id="currentLevel" name="level_from" required>
                                        <option value="">--- Choose Current Level Employee ---</option>
                                        @foreach( $all_emp_data as $emp )
                                            <option value="{{$emp->emp_id}}">{{$emp->emp_name}} - {{$emp->emp_id}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-4 nopadding">
                                <div class="form-group">
                                    <select class="select2 custom-select form-control required" id="" name="level_to" required>
                                        <option value="">--- Choose New Level Employee ---</option>
                                        @foreach( $all_emp_data as $emp )
                                            <option value="{{$emp->emp_id}}">{{$emp->emp_name}} - {{$emp->emp_id}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-2 nopadding">
                                <div class="form-group">
                                    <select class="select2 custom-select form-control required" id="" name="level_status" required>
                                        <option value="">--- Status ---</option>
                                        <option value="Pr">Permanent</option>
                                        <option value="T">Temporary</option>
                                        <option value="B">Back on Duty</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-2 nopadding">
                                <div class="form-group">
                                    <button id="submitBtn" type="submit" class="btn btn-success mr-2">Submit</button>
                                </div>
                            </div>

                        </div>



                    </div>
                </div>

            </div>

        </div>


        <div class="row">
            <div class="col-md-12">

                <div class="card">

                    <div class="card-body">
                        <h4 class="card-title"></h4>
                        <h6 class="card-subtitle"></h6>
                        <div class="table-responsive m-t-40" id="DataRec"></div>

                        <div class="table-responsive m-t-40" id="DataRec2"></div>
                    </div>

                </div>




            </div>

        </div>

    </form>


@endsection


@section('script')
    <script>
        $("#currentLevel").on('change',function(){
            var currentLevel = $("#currentLevel").val();
            var _token = $('meta[name="csrf-token"]').attr('content');

            //Ajax Request
            $.ajax({
                url: "{{ route('get-emp-hierarchy') }}",
                type: "POST",
                data: {_token:_token,
                    currentLevel:currentLevel},
                success: function (data) {
                    console.log(data);
                    $("#DataRec").html(data);
                }
            });
            //Ajax Request

        });


        function getdeptEmp(){
            var department = $("#department").val();
            var currentLevel = $("#currentLevel").val();
            var _token = $('meta[name="csrf-token"]').attr('content');

            //Ajax Request
            $.ajax({
                url: "{{ route('get-dept-emp') }}",
                type: "POST",
                data: {_token:_token,
                    department:department,
                    currentLevel:currentLevel},
                success: function (data) {
                    console.log(data);
                    $("#DataRec2").html(data);
                }
            });
            //Ajax Request
        }
    </script>

@endsection
