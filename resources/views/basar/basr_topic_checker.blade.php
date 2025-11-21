@extends('layout.main')
@section('title','BASR Topics Checker')

@section('style')
    <link rel="stylesheet" type="text/css" href="{{ asset('public/assets/node_modules/html5-editor/bootstrap-wysihtml5.css') }}">


<style>
    input {
    display: block;
    width: 50vw;
    padding: 0 1.25rem;
    }

    input,
    input::placeholder {
    font: 1.25rem/3 sans-serif;
    }</style>
@endsection

@section('main')
    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">BASR Topics</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>

{{--                    <li class="breadcrumb-item"><a href="{{route('basar-listing')}}">BASR Topics</a></li>--}}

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


            {{--            <div class="card">--}}

            {{--                <div class="card-body p-b-0">--}}
            {{--                    <h4 class="card-title">Search Topics</h4>--}}
            {{--                    <div class="tab-content">--}}
            {{--                        <div class="tab-pane active" id="home7" role="tabpanel">--}}
            {{--                            <div class="p-20">--}}

            {{--                                <form class="form pt-3" method="post" enctype="multipart/form-data">--}}

            {{--                                    <div class="row">--}}

            {{--                                        <div class="col-md-12" >--}}
            {{--                                            <div class="form-group">--}}
            {{--                                                <label class="control-label">BASR Topic</label>--}}
            {{--                                                <div class="input-group mb-3">--}}
            {{--                                                    <input type="text" class="form-control" name="basr_topics" placeholder="BASR Topic" value="" required>--}}
            {{--                                                </div>--}}
            {{--                                            </div>--}}
            {{--                                        </div>--}}

            {{--                                    <button id="sdsd" type="submit" class="btn btn-danger mr-2">Search Topic</button>--}}
            {{--                                </form>--}}
            {{--                            </div>--}}
            {{--                        </div>--}}

            {{--                    </div>--}}
            {{--                </div>--}}

            {{--            </div>--}}


            <div class="card">



                <div class="alert alert-success " style="display: none;" id="success">

                </div>



                <div class="alert alert-danger " style="display: none;" id="danger">

                </div>


                <div class="card-body p-b-0">
                    <h4 class="card-title">BSAR Topics Checker</h4>
                    <div class="tab-content">
                        <div class="tab-pane active" id="home7" role="tabpanel">
                            <div class="p-20">

                                <form class="form pt-3" id="configform" method="post" enctype="multipart/form-data" >

                                    <div class="row">

{{--                                        <div class="col-md-2" >--}}
{{--                                            <div class="form-group">--}}
{{--                                                <label class="control-label">BASR No</label>--}}
{{--                                                <div class="input-group mb-3">--}}
{{--                                                    <input type="text" class="form-control" name="basar_no" id="basar_no" >--}}
{{--                                                </div>--}}
{{--                                            </div>--}}
{{--                                        </div>--}}

{{--                                        <div class="col-md-2">--}}
{{--                                            <div class="form-group">--}}
{{--                                                <label class="control-label">Program</label>--}}
{{--                                                <select class="form-control custom-select select2" id="program" required data-placeholder="Choose a Category" tabindex="1">--}}
{{--                                                    <option value="Masters">Masters</option>--}}
{{--                                                    <option value="M.Phil">M.Phil</option>--}}
{{--                                                    <option value="PHD">PHD</option>--}}
{{--                                                </select>--}}
{{--                                            </div>--}}
{{--                                        </div>--}}

{{--                                        <div class="col-md-3">--}}
{{--                                            <div class="form-group">--}}
{{--                                                <label class="control-label">Faculty</label>--}}
{{--                                                <select class="form-control custom-select select2" name="faculty_id" id="faculty_id" required data-placeholder="Choose a Category" tabindex="1">--}}
{{--                                                    @foreach($faculties as $val)--}}

{{--                                                        <option value="{{$val->faculty_id}}">{{$val->faculty}}</option>--}}

{{--                                                    @endforeach--}}

{{--                                                </select>--}}
{{--                                            </div>--}}
{{--                                        </div>--}}

                                        <div class="col-md-12" >
                                            <div class="form-group">
                                                <label class="control-label">Topic Checker</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" name="title" id="title" style="height: 75px;border-radius: 60px;" placeholder="Title" value="" required>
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
        </div>

    </div>


@endsection


@section('script')
    <script src="{{ asset('public/assets/node_modules/tinymce/tinymce.min.js') }}"></script>

    <script>
        // $(document).ready(function() {
        //
        //     if ($(".mymce").length > 0) {
        //         tinymce.init({
        //             selector: "textarea.mymce",
        //             theme: "modern",
        //             height: 300,
        //             plugins: [
        //                 "advlist autolink link image lists charmap print preview hr anchor pagebreak spellchecker",
        //                 "searchreplace wordcount visualblocks visualchars code fullscreen insertdatetime media nonbreaking",
        //                 "save table contextmenu directionality emoticons template paste textcolor"
        //             ],
        //             toolbar: "insertfile undo redo | styleselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | l      ink image | print preview media fullpage | forecolor backcolor emoticons",
        //
        //         });
        //     }
        // });



        // $('#success').hide();
        $('#submitBtn').on('click',function() {
            var basrId = $('#basar_no').val();
            var programName = $('#program').val();
            var faculty_id = $('#faculty_id').val();
            var title = $('#title').val();

            $.ajax({
                url: "{{ route('basar-topics-post') }}",
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    basrId: basrId,
                    programName: programName,
                    faculty_id: faculty_id,
                    title: title
                },
                success: function(data) {
                    console.log(data);
                    if (data.message == 'Data Insert Successfully') {


                        $('#success').html(data.message);
                        $('#success').show();
                        $('#configform')[0].reset();


                    }else if(data.message == 'Duplicate data found !'){

                        $('#danger').html(data.message);
                        $('#danger').show();

                    }
                    setTimeout(function (){

                        $('#danger').hide();
                        $('#success').hide();
                    }, 3000);
                }
            });
        });


    </script>
@endsection
