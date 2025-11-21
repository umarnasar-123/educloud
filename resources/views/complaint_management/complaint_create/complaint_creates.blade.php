@extends('layout.main')
@section('title','Add New Complaint Type')

@section('main')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Add New Complaint Type</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="#">  List</a></li>
                    <li class="breadcrumb-item active">Add New Complaint Type</li>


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
        <div class="col-lg-6 ">
            <div class="card" >
                <div class="card-body" >
                    <h4 class="card-title">Add New Complaint Type</h4>
                    <form class="form pt-3" method="POST" id="std_id" action="{{route('complaint-stores')}}">
                        @csrf
                        <div class="form-group">
                            <label>Ticket No</label>
                            <input type="text" class="form-control required" readonly id="last_class" name="ticket_no" value="{{$tesla}}">
                        </div>
                        @if( $errors->first('ticket_no') )
                            <div class="text-danger">
                                {{ $errors->first('ticket_no') }}
                            </div>
                        @endif
                        <div class="form-group">
                            <label>Complaint Piriority</label>
                            <select class="custom-select form-control " required id="" name="complaint_piriority">
                                <option value="">--- Choose ---</option>
                                <option value="All">Low</option>
                                <option value="Student">Medium</option>
                                <option value="Employee">High</option>
                            </select>
                        </div>
                        @if( $errors->first('complaint_piriority') )
                            <div class="text-danger">
                                {{ $errors->first('complaint_for') }}
                            </div>
                        @endif
                        <div class="form-group">
                            <label>Complaint Category</label>
                            <select class="custom-select form-control " required id="search-button" name="complaint_category">
                                <option value="">--- Choose ---</option>
                                @foreach($type as $kes => $types)
                                <option value="{{$types->complaint_category}}">{{$types->complaint_category}}</option>
                                @endforeach
                            </select>
                        </div>
                        @if( $errors->first('complaint_piriority') )
                            <div class="text-danger">
                                {{ $errors->first('complaint_for') }}
                            </div>
                        @endif
                        <div class="form-group">
                            <label for="exampleInputEmail1">Select Complaint Type</label>
                            <select class="custom-select form-control " required  id="sel_user" name="complaint_type">
                                <option value="0">- Select -</option>
                            </select>
                        </div>
                        @if( $errors->first('complaint_piriority') )
                            <div class="text-danger">
                                {{ $errors->first('complaint_for') }}
                            </div>
                        @endif
                        <div class="form-group">
                            <label>Complaint Description (please mention the complete detail about your complaint) (Value Required)</label>
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    {{--                                            <span class="input-group-text" id="basic-addon11"><i class="ti-user"></i></span>--}}
                                </div>
                                <textarea placeholder="Visit of purpose write here..."  rows="4" cols="50" minlength="0" maxlength="150" name="comment" required class="form-control"></textarea>
                                {{--                                        <span class="validity"></span>--}}
                            </div>
                        </div>
                        @if( $errors->first('comment') )
                            <div class="text-danger">
                                {{ $errors->first('comment') }}
                            </div>
                        @endif


                        <button type="submit" class="btn btn-success mr-2">Submit</button>

                    </form>
                </div>
            </div>
        </div>

    </div>

@endsection

@section('script')
    <script src="{{ asset('public/assets/node_modules/wizard/jquery.steps.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/wizard/jquery.validate.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/sweetalert2/dist/sweetalert2.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/dropify/dist/js/dropify.min.js') }}"></script>
    <script type="text/javascript" src="js/jquery-1.8.3.js"></script>
    <script type="text/javascript" src="js/jquery-ui-1.9.2.custom.js"></script>
    <script src="{{ asset('public/assets/node_modules/inputmask/dist/min/jquery.inputmask.bundle.min.js') }}"></script>
    <script>

        $(document).on('change', '#search-button', function () {
            $.ajax({
                type: "POST",
                url: '{{route("complainttypes")}}',
                data: $('#std_id').serialize(),
                success: function (response) {
                    var html = '';
                    // console.log(html);
                    console.log(response);
                    $("#sel_user").empty();
                    $("#sel_user").append("<option value='0'>- select -</option>");
                    $.each(response.response.data, function (i, v) {
                        console.log(v.complaint_type);
                        console.log(html);
                        $("#sel_user").append("<option value='"+v.complaint_type+"'>"+v.complaint_type+"</option>");
                    })
                }
            });
        });


    </script>
@endsection
