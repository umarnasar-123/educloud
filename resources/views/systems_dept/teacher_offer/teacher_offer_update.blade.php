@extends('layout.main')
@section('title','Systems')

@section('main')

    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Change Teacher Offer </h4>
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
        <div class="col-12">
            @if(session()->has('success'))
                <div class="alert alert-success">
                    {{ session()->get('success') }}
                </div>
            @endif

            @if(session()->has('errors'))
                <div class="alert alert-danger">
                    {{ session()->get('errors') }}
                </div>
            @endif
        </div>
    </div>
    <div class="row">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Teacher Offer Type (Teacher Portal)</h4>
                    <h6>Change this Offer type for teacher schedule for seeing previous attendance in teacher portal</h6>
                    <form class="form pt-3" action="{{route('change-teacher-offer')}}" method="post" >
                        @csrf
                        <div class="form-group">
                            <label>Change Offer Type</label>
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="basic-addon33"><i class="ti-user"></i></span>
                                </div>
                                <select id="search_emp" name="offer_type" class="form-control custom-select select2" required>
                                    <option value="">Choose Offer Type</option>
                                    @foreach($offer as $key => $offers)
                                        <option value="{{$offers->type1}}">{{$offers->type1}}</option>
                                    @endforeach
                                </select>
                                {{--                                <input type="text" class="form-control"  minlength="3" required name="search_emp" placeholder="Search Employee">--}}
                            </div>
                            @if( $errors->first('search_emp') )
                                <div class="text-danger">
                                    {{ $errors->first('search_emp') }}
                                </div>
                            @endif
                        </div>
                        <button type="submit" id="search-button" class="btn btn-success">Search</button>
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
                url: '{{route("emp-search")}}',
                data: $('#search_emp').serialize(),
                success: function(response)
                {
                    var html='';
                    // console.log(html);
                    // console.log(response.data.data.emp_id);
                    $.each(response.response.data,function(i,v){
                        console.log(v.emp_id);
                        console.log(html);
                        //{{--html+= '<a href="{{route('all-notification')}}">';--}}
                        // html+= '<div class="btn btn-success btn-circle"><i class="ti-calendar"></i></div>';
                        // html+= ' <div class="mail-contnet">';
                        // html+= ' <h5>'+v.emp_name+'</h5> <span class="">'+v.emp_name+'</span>  </div></a>';
                        html+= '<input type="text" class="form-control"  required id="emp_id" name="emp_id" value="'+v.emp_id+'"  placeholder="Employe ID"></row>';
                        html+= '<input type="text" class="form-control"  required id="emp_name" name="emp_name" value="'+v.emp_name+'" placeholder="Employe Name">';
                        $('#emp_name').val(v.emp_name);
                        $('#emp_id').val(v.emp_id);
                    })

                    // $('.emp_namee').html(html);
                }
            });
        });


    </script>
@endsection
