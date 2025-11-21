@extends('layout.main')
@section('title','Faculty Wise Session Report')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Faculty Wise Session Report</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                    <li class="breadcrumb-item active">Faculty Wise Session Report</li>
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
                                <h4 class="card-title">Search Criteria</h4>

                            <form class="form pt-3" method="post" enctype="multipart/form-data" >
                                @CSRF
                                <div class="row">

                                    <div class="col-md-3" >
                                        <div class="form-group">
                                            <label>Faculties</label>
                                            <div class="input-group mb-3">
                                                <select id="faculties" name="faculties" class="form-control custom-select">
                                                    <option value="">Choose Faculty</option>
                                                    @foreach( $faculty as $row )
                                                        <option value="{{$row->faculty_id}}">{{$row->faculty}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-3" >
                                        <div class="form-group" id="">
                                            <label>Offer Type</label>
                                            <div class="input-group mb-3">
                                                <select id="offerType" name="offerType" class="form-control custom-select">
                                                    <option value="">Choose Offer Type</option>
                                                    @foreach( $offer_type as $ot )
                                                        <option value="{{$ot->type1}}">{{$ot->type1}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </div>



                                </div>

                                <button id="submitBtn" type="button" class="btn btn-success mr-2">Submit</button>
                            </form>

                                <br>



                            </div>


                        </div>

                    </div>
                </div>

            </div>


            <div class="card">
                <div class="card-body">
{{--                    <h4 class="card-title">Batches</h4>--}}
                    <div class="table-responsive"  id="content">

                    </div>
                </div>
            </div>


        </div>

    </div>


@endsection


@section('script')

    <script>

        $("#submitBtn").on('click', function () {
            var faculties = $("#faculties").val();
            var offerType = $("#offerType").val();
            var _token = $('meta[name="csrf-token"]').attr('content');

            $("#content").html('<img src="{{asset('/public/loading_icon//public/loading_icon.gif')}}" width="30%">');

            $.ajax({
                url: "{{ route('faculty-wise-teacher-session-report') }}",
                type: "POST",
                data: {_token:_token,
                    offerType:offerType,
                    faculties:faculties},
                success: function (data) {
                    $("#content").html(data);
                }
            });
        });


    </script>
@endsection
