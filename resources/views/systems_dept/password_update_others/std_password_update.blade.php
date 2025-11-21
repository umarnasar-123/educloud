@extends('layout.main')
@section('title','Systems')

@section('main')

    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Reset Password</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Dashboard</a></li>
                    <li class="breadcrumb-item active">System's Department</li>
                </ol>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Search Student</h4>

                    <form class="form pt-3" id="search_emp" method="post" action="javascript:void(0)">
                        @csrf
                        <div class="form-group">
                            <label>Search Student's</label>
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="basic-addon33"><i class="ti-user"></i></span>
                                </div>
                                <input type="text" class="form-control"  required id="search_emp" name="search_emp" placeholder="Student ID">

                                {{--                                <input type="text" class="form-control"  minlength="3" required name="search_emp" placeholder="Search Employee">--}}
                            </div>
                            @if( $errors->first('search_emp') )
                                <div class="text-danger">
                                    {{ $errors->first('search_emp') }}
                                </div>
                            @endif
                        </div>
                        <button type="button" id="search-button" class="btn btn-success mr-2">Search</button>
                    </form>
                </div>
            </div>
        </div>




        <div class="col-lg-6">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Reset Password</h4>

                    <form class="form pt-3" method="post" action="{{route('passwordUpdateStudents')}}"
                          enctype="multipart/form-data" >
                        @csrf
                        <div class="form-group">
                            @if(session()->has('message'))
                                <div class="alert alert-success">
                                    {{ session()->get('message') }}
                                </div>
                            @endif
                            <label>Student ID</label>
                            <div id="emp_idd">
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text" id="basic-addon33"><i class="ti-lock"></i></span>
                                    </div>
                                    <input type="text" class="form-control"  required id="emp_id" name="emp_id" placeholder="Student ID">
                                </div>
                                @if( $errors->first('emp_id') )
                                    <div class="text-danger">
                                        {{ $errors->first('emp_id') }}
                                    </div>
                                @endif

                            </div>
                        </div>
                        <div class="form-group">
                            <label>Student Name</label>
                            <div class="emp_namee">
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text" id="basic-addon33"><i class="ti-lock"></i></span>
                                    </div>
                                    <input type="text" class="form-control"  required id="emp_name" name="emp_name" placeholder="Student Name">
                                </div>
                                @if( $errors->first('emp_name') )
                                    <div class="text-danger">
                                        {{ $errors->first('emp_name') }}
                                    </div>
                                @endif

                            </div>
                        </div>

                        <div class="form-group">
                            <label>New Password</label>
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="basic-addon33"><i class="ti-lock"></i></span>
                                </div>
                                <input type="password" class="form-control"  minlength="6" required name="new_password" placeholder="New Password" aria-label="Password" aria-describedby="basic-addon33">
                            </div>
                            @if( $errors->first('password') )
                                <div class="text-danger">
                                    {{ $errors->first('password') }}
                                </div>
                            @endif
                        </div>

                        <button type="submit" class="btn btn-success mr-2">Update</button>

                    </form>
                </div>
            </div>
        </div>

    </div>

@endsection

@section('script')
    <script>


        $("#search-button").click(function() {
            $.ajax({
                type: "POST",
                url: '{{route("std-emp-search")}}',
                data: $('#search_emp').serialize(),
                success: function(response)
                {
                    var html='';
                    // console.log(html);
                    // console.log(response.data.data.emp_id);
                    $.each(response.response.data,function(i,v){
                        console.log(v.student_id);
                        console.log(html);
                        //{{--html+= '<a href="{{route('all-notification')}}">';--}}
                        // html+= '<div class="btn btn-success btn-circle"><i class="ti-calendar"></i></div>';
                        // html+= ' <div class="mail-contnet">';
                        // html+= ' <h5>'+v.emp_name+'</h5> <span class="">'+v.emp_name+'</span>  </div></a>';
                        html+= '<input type="text" class="form-control"  required id="emp_id" name="emp_id" value="'+v.student_id+'"  placeholder="Student ID"></row>';
                        html+= '<input type="text" class="form-control"  required id="emp_name" name="emp_name" value="'+v.student_name+'" placeholder="Student Name">';
                        $('#emp_name').val(v.student_name);
                        $('#emp_id').val(v.student_id);
                    })

                    // $('.emp_namee').html(html);
                }
            });
        });


    </script>
@endsection
