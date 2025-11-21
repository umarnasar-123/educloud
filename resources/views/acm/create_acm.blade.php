@extends('layout.main')
@section('title','Create ACM')

@section('style')
    <link rel="stylesheet" type="text/css" href="{{ asset('public/assets/node_modules/html5-editor/bootstrap-wysihtml5.css') }}">
@endsection

@section('main')
    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Create ACM</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>

                    <li class="breadcrumb-item"><a href="{{route('acm-listing')}}">ACM Listing</a></li>
                </ol>

                <a href="{{ route('create-acm') }}" class="btn btn-success  d-lg-block m-l-15">
                    <i class="fa fa-plus-circle"></i> Create New ACM</a>
                <a href="{{ route('acm-agenda-item-listing') }}" class="btn btn-primary  d-lg-block m-l-15">
                    ACM Agenda Item Listing</a>
                <a href="{{ route('create-acm-agenda-item') }}" class="btn btn-dark  d-lg-block m-l-15">
                    <i class="fa fa-plus-circle"></i> Insert Agenda Item</a>
                <a href="{{ route('bof-agenda-item-listing-fetch') }}" class="btn btn-primary  d-lg-block m-l-15">
                    ACM Minutes of Meeting</a>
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

                                <form class="form pt-3" method="post" enctype="multipart/form-data" action="{{ route('create-acm-store') }}">
                                    @CSRF
                                    <div class="row">

                                        {{--<div class="col-md-3" >
                                            <div class="form-group">
                                                <label class="control-label">Faculty</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" name="faculty" value="{{$userinfo->faculty_short_name}}" readonly>
                                                    <input type="hidden" class="form-control" name="faculty_id" value="{{$userinfo->faculty_id}}">
                                                </div>
                                            </div>
                                        </div>--}}

                                        {{--<div class="col-md-3" >
                                            <div class="form-group">
                                                <label class="control-label">Department</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" name="department" placeholder="Department" value="{{$userinfo->department_short_name}}" readonly>
                                                    <input type="hidden" class="form-control" name="department_id" value="{{$userinfo->department_id}}">
                                                </div>
                                            </div>
                                        </div>--}}

                                        <div class="col-md-3" >
                                            <div class="form-group">
                                                <label class="control-label">ACM No</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" name="acm_no" value="">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-3" >
                                            <div class="form-group">
                                                <label class="control-label">Date of ACM</label>
                                                <div class="input-group mb-3">
                                                    <input type="date" class="form-control" name="acm_date" value="{{date('Y-m-d')}}">
                                                </div>
                                            </div>
                                        </div>


                                    </div> <!-- Row -->


                                    <button id="submitBtn" type="submit" class="btn btn-success mr-2">Create & Insert Agenda Point</button>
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
    <script src="{{ asset('public/assets/node_modules/tinymce/tinymce.min.js') }}"></script>

    <script>
        $(document).ready(function() {

            if ($(".mymce").length > 0) {
                tinymce.init({
                    selector: "textarea.mymce",
                    theme: "modern",
                    height: 300,
                    plugins: [
                        "advlist autolink link image lists charmap print preview hr anchor pagebreak spellchecker",
                        "searchreplace wordcount visualblocks visualchars code fullscreen insertdatetime media nonbreaking",
                        "save table contextmenu directionality emoticons template paste textcolor"
                    ],
                    toolbar: "insertfile undo redo | styleselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | l      ink image | print preview media fullpage | forecolor backcolor emoticons",

                });
            }
        });
    </script>
@endsection
