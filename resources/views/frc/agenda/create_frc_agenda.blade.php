@extends('layout.main')
@section('title','Create FRC Agenda Item')

@section('style')
    <link rel="stylesheet" type="text/css" href="{{ asset('public/assets/node_modules/html5-editor/bootstrap-wysihtml5.css') }}">
@endsection

@section('main')
    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Create FRC Agenda Item</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>

                    <li class="breadcrumb-item"><a href="{{route('frc-listing')}}">FRC Listing</a></li>
                </ol>

                <a href="{{ route('create-frc') }}" class="btn btn-success  d-lg-block m-l-15">
                    <i class="fa fa-plus-circle"></i> Create New FRC</a>
                <a href="{{ route('frc-agenda-item-listing') }}" class="btn btn-primary  d-lg-block m-l-15">
                    FRC Agenda Item Listing</a>
                <a href="{{ route('create-frc-agenda-item') }}" class="btn btn-dark  d-lg-block m-l-15">
                    <i class="fa fa-plus-circle"></i> Insert Agenda Item</a>
                <a href="{{ route('frc-agenda-item-listing-fetch') }}" class="btn btn-primary  d-lg-block m-l-15">
                    FRC Minutes of Meeting</a>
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

                                <form class="form pt-3" method="post" enctype="multipart/form-data" action="{{route('create-frc-agenda-item-store')}}">
                                    @CSRF
                                    <div class="row">

                                        <div class="col-md-6" >
                                            <div class="form-group">
                                                <label class="control-label"><strong>Agenda Item No</strong></label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" name="agenda_item_no" value="{{$item_no}}" readonly>
                                                    <input type="hidden" class="form-control" name="frc_no" value="{{$frc_no}}" readonly>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-6" >
                                            <div class="form-group">
                                                <label class="control-label"><strong>Annexure</strong></label>
                                                <div class="input-group mb-3">
                                                    <input type="file" class="form-control" name="agenda_document[]" multiple>
                                                </div>
                                            </div>
                                        </div>

                                    </div> <!-- Row -->

                                    <div class="row">
                                        <div class="col-md-12" >
                                            <div class="form-group">
                                                <label class="control-label"><strong>Description</strong></label>
                                                <div class="input-group mb-3">
                                                    <textarea name="agenda_item_description" class="mymce form-control" rows="15" placeholder="Enter text ..."></textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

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
