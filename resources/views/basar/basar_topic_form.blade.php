@extends('layout.main')
@section('title','BASR Topics')

@section('style')
    <link rel="stylesheet" type="text/css" href="{{ asset('public/assets/node_modules/html5-editor/bootstrap-wysihtml5.css') }}">
    <style>
        .highlight {
            background-color: yellow;
        }

        .basar_top {
            display: flex;
            gap: 20px;
            align-items: center;
        }

        .basar_top .form-group {
            width: 80%;
        }

        .basar_top button#search_button {
            line-height: 15px !important;
            height: 50px;
            border-radius: 5px;
            background: #00c292;
            padding: 0 40px;
            color: #fff;
            border-color: #00c292;
            margin-top: -13px;
        }

        .basar_top input#search_text {
            height: 50px;
            border-radius: 10px;
        }


    </style>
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

                    <li class="breadcrumb-item"><a href="{{route('basar-listing')}}">BASR Topics</a></li>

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
                    <h4 class="card-title">Search Topics</h4>
                    <div class="tab-content">
                        <div class="tab-pane active" id="home7" role="tabpanel">
                            <div class="p-20">

                                {{-- <form class="form pt-3" method="post" enctype="multipart/form-data"> --}}



                                    <div class="col-md-12 basar_top" >
                                        <div class="form-group">
                                            <label class="control-label">BASR Topic</label>
                                            <div class="input-group mb-3">
                                                <input type="text"   id="search_text" class="form-control" name="basr_topics" placeholder="BASR Topic" value="" required>
                                            </div>
                                        </div>
                                        <button class="" id="search_button">Search</button>
                                    </div>
{{--                                    <input type="text" id="search_text" placeholder="Enter text to search">--}}


                                    {{-- <button id="sdsd" type="submit" class="btn btn-danger mr-2">Search Topic</button> --}}
                                    {{-- </form> --}}
                                </div>
                            </div>

                        </div>
                        <br>
                        <div id="results"></div>
                    </div>

                </div>

                <div class="row">
                    <div class="col-md-12">
                <div class="card">



                    <div class="alert alert-success " style="display: none;" id="success">

                    </div>



                    <div class="alert alert-danger " style="display: none;" id="danger">

                    </div>


                    <div class="card-body p-b-0">
                        <h4 class="card-title">Add New Topics</h4>
                        <div class="tab-content">
                            <div class="tab-pane active" id="home7" role="tabpanel">
                                <div class="p-20">

                                    <form class="form pt-3" id="configform" method="post" enctype="multipart/form-data" >

                                        <div class="row">

                                            <div class="col-md-2" >
                                                <div class="form-group">
                                                    <label class="control-label">BASR No</label>
                                                    <div class="input-group mb-3">
                                                        <input type="text" class="form-control" name="basar_no" id="basar_no" >
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label class="control-label">Program</label>
                                                    <select class="form-control custom-select select2" id="program" required data-placeholder="Choose a Category" tabindex="1">
                                                        <option value="Masters">Masters</option>
                                                        <option value="M.Phil">M.Phil</option>
                                                        <option value="PHD">PHD</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label class="control-label">Faculty</label>
                                                    <select class="form-control custom-select select2" name="faculty_id" id="faculty_id" required data-placeholder="Choose a Category" tabindex="1">
                                                        @foreach($faculties as $val)

                                                            <option value="{{$val->faculty_id}}">{{$val->faculty}}</option>

                                                        @endforeach

                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-md-12" >
                                                <div class="form-group">
                                                    <label class="control-label">Title</label>
                                                    <div class="input-group mb-3">
                                                        <input type="text" class="form-control" name="title" id="title" placeholder="Title" value="" required>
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

            {{-- sa work similarty check --}}
            <script>
                $(document).ready(function() {
                    $('#search_button').on('click', function() {
                        let searchText = $('#search_text').val();

                        $.ajax({
                            url: "{{ route('search-basar-topics') }}",
                            method: 'GET',
                            data: {
                                _token: '{{ csrf_token() }}',
                                search_text: searchText },
                            success: function(data) {
                                $('#results').empty();
                                data.forEach(function(result) {
                                    let highlightedText = result.text.replace(new RegExp(searchText, 'gi'), `<span class='highlight'>${searchText}</span>`);
                                    $('#results').append(`
                            <div class="card" style="background-color:#f6f6f6">
                <div class="card-body">
                    <h2 class="card-title" style="font-size: 30px;font-weight: 700;">Match Percentage: ${result.percent}%</h2>
                    <h4 class="card-text" style="font-size: 15px;font-weight: 700;">${highlightedText}</h4>
                    <h3 class="card-text">Basar No: ${result.Basar_no}</h3>
                    <h3 class="card-text">Program Name: ${result.program_name}</p>
                </div>
            </div>
                            `);
                                });
                            },
                            error: function() {
                                alert('Error occurred while searching.');
                            }
                        });
                    });
                });
            </script>
@endsection
