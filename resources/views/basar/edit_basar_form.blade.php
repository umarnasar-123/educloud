@extends('layout.main')
@section('title','Edit Item')

@section('style')
    <link rel="stylesheet" type="text/css" href="{{ asset('public/assets/node_modules/html5-editor/bootstrap-wysihtml5.css') }}">
@endsection

@section('main')
    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Edit Item</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>

                    <li class="breadcrumb-item"><a href="{{route('basar-listing')}}">BASR Listing</a></li>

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

                    <div class="tab-content">
                        <div class="tab-pane active" id="home7" role="tabpanel">
                            <div class="p-20">

                                <form class="form pt-3" method="post" enctype="multipart/form-data" action="{{ route('update-basar') }}">
                                    @CSRF
                                    <div class="row">

                                        <div class="col-md-2" >
                                            <div class="form-group">
                                                <label class="control-label">BASR No</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" name="basar_no" value="{{$record->basar_no}}" readonly>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-1" >
                                            <div class="form-group">
                                                <label class="control-label">Item No</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" name="item_no" value="{{str_replace($record->basar_no.'-','',$record->item_no)}}">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-9" >
                                            <div class="form-group">
                                                <label class="control-label">Title</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" name="title" placeholder="Title" value="{{$record->title}}" required>
                                                </div>
                                            </div>
                                        </div>
                                    </div> <!-- Row -->
                                    <div class="row">
                                        <div class="col-md-4" >
                                            <div class="form-group">
                                                <label class="control-label">Description</label>
                                                <div class="input-group mb-3">
                                                    <textarea class="mymce" name="description">{{$record->description}}</textarea>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4" >
                                            <div class="form-group">
                                                <label class="control-label">Discussion</label>
                                                <div class="input-group mb-3">
                                                    <textarea class="mymce" name="discussion">{{$record->discussion}}</textarea>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4" >
                                            <div class="form-group">
                                                <label class="control-label">Resolution</label>
                                                <div class="input-group mb-3">
                                                    <textarea class="mymce" name="resolution">{{$record->resolution}}</textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-12" >
                                            <div class="form-group">
                                                <label class="control-label">Attach Document</label>
                                                <div class="input-group mb-3">
                                                    <input type="file" class="form-control" name="document[]" multiple >
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-12" >
                                            <div class="form-group">
                                                @php
                                                    $document = \DB::select("select * from basar_documents where basar_id = '$record->id'");
                                                @endphp

                                                @foreach($document as $img)
                                                    <a href="{{url('public/basar/'.$img->files)}}" target="_blank">{{$img->files}}</a><br>
                                                @endforeach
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
