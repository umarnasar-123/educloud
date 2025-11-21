@extends('layout.main')
@section('title','Create Minute of Meeting Item')

@section('style')
    <link rel="stylesheet" type="text/css" href="{{ asset('public/assets/node_modules/html5-editor/bootstrap-wysihtml5.css') }}">
@endsection

@section('main')
    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Create Minute of Meeting Item</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>

                    <li class="breadcrumb-item"><a href="{{route('bos-mom-item-listing')}}">Minute of Meeting Listing</a></li>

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

                                @php
                                    $data = DB::table('bos_minute_of_meeting')->where('bos_agenda_item_no',$bos_agenda_item_no)->first();
                                @endphp

                                <form class="form pt-3" method="post" enctype="multipart/form-data" action="{{route('create-bos-mom-item-store')}}">
                                    @CSRF
                                    <div class="row">

                                        <div class="col-md-6" >
                                            <div class="form-group">
                                                <label class="control-label"><strong>Agenda Item No</strong></label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" name="agenda_item_no" value="{{$bos_agenda_item_no}}" readonly>
                                                    <input type="hidden" class="form-control" name="bos_no" value="{{$bos_no}}" readonly>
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
                                                <label class="control-label"><strong>Agenda Item Description</strong></label>
                                                <div class="input-group mb-3">
{{--                                                    <textarea name="agenda_item_desc" class="mymce form-control" rows="15">{{$bos_agenda_item_desc}}</textarea>--}}
                                                    <input type="text" class="form-control" name="agenda_item_desc" value="{{$bos_agenda_item_desc}}" readonly>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6" >
                                            <div class="form-group">
                                                <label class="control-label"><strong>Discussion</strong></label>
                                                <div class="input-group mb-3">
                                                    <textarea name="bos_mom_item_discussion" class="mymce form-control" rows="15" placeholder="Enter text ...">{{isset($data->discussion) ? $data->discussion : ''}}</textarea>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-6" >
                                            <div class="form-group">
                                                <label class="control-label"><strong>Resolution</strong></label>
                                                <div class="input-group mb-3">
                                                    <textarea name="bos_mom_item_resolution" class="mymce form-control" rows="15" placeholder="Enter text ...">{{isset($data->resolution) ? $data->resolution : ''}}</textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="form-group">
                                            <label class="control-label"><strong>Send it to BOF</strong></label>
                                            {{-- @if($data->send_to_bof == 'Yes')
                                             <div class="custom-control custom-radio">
                                                 <input type="radio" id="customRadio11" name="send_to_bof" class="custom-control-input" value="Yes" checked>
                                                 <label class="custom-control-label" for="customRadio11">Yes</label>
                                             </div>
                                             <div class="custom-control custom-radio">
                                                 <input type="radio" id="customRadio22" name="send_to_bof" class="custom-control-input" value="No" >
                                                 <label class="custom-control-label" for="customRadio22">No</label>
                                             </div>
                                            @else--}}
                                                <div class="custom-control custom-radio">
                                                    <input type="radio" id="customRadio11" name="send_to_bof" class="custom-control-input" value="Yes">
                                                    <label class="custom-control-label" for="customRadio11">Yes</label>
                                                </div>
                                                <div class="custom-control custom-radio">
                                                    <input type="radio" id="customRadio22" name="send_to_bof" class="custom-control-input" value="No" checked>
                                                    <label class="custom-control-label" for="customRadio22">No</label>
                                                </div>
                                            {{--@endif--}}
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
